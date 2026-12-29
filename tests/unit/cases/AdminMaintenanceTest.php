<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__) . '/support/AdminPostgresDatabase.php';

/**
 * Contract tests of the modules of the administration panel that keep the
 * wiki in shape: the check of the inconsistencies, the resynchronization of
 * the statistics, the mail to many users and the tool of the bad behaviour.
 */
final class AdminMaintenanceTest extends AdminModuleTestCase
{
	/*
	 * The inconsistencies of the wiki
	 */

	public function test_module_offers_check_of_database_and_of_files(): void
	{
		$output = $this->request('maint_inconsistencies');

		self::assertStringContainsString('Checks for record inconsistencies', $output);
		self::assertStringContainsString('Checks for abandoned files', $output);
		self::assertStringContainsString('name="db_check"', $output);
		self::assertStringContainsString('name="file_check"', $output);
	}

	public function test_check_of_database_finds_no_inconsistency_in_a_healthy_wiki(): void
	{
		$output = $this->post('maint_inconsistencies', [
			'db_check'	=> '1',
			'db_action'	=> 'check_inconsistencies',
		]);

		self::assertStringContainsString('No Data Inconsistencies found', $output);
	}

	public function test_check_of_database_finds_an_inconsistency(): void
	{
		$this->add_member_without_user();

		$output = $this->post('maint_inconsistencies', [
			'db_check'	=> '1',
			'db_action'	=> 'check_inconsistencies',
		]);

		self::assertStringContainsString('usergroup_member without user', $output);
		self::assertStringContainsString('name="db_solve"', $output);
	}

	public function test_inconsistency_of_database_is_solved(): void
	{
		$this->add_member_without_user();

		$output = $this->post('maint_inconsistencies', [
			'db_solve'	=> '1',
			'db_action'	=> 'check_inconsistencies',
		]);

		self::assertStringContainsString('Data Inconsistencies solved', $output);
		self::assertFalse($this->is_member_without_user(), 'The inconsistent row is still there.');
	}

	public function test_check_of_database_finds_a_page_with_a_wrong_parent(): void
	{
		$this->break_parent_of_a_page();

		$output = $this->post('maint_inconsistencies', [
			'db_check'	=> '1',
			'db_action'	=> 'check_inconsistencies',
		]);

		self::assertStringContainsString('page with a wrong parent or a wrong depth', $output);
		self::assertStringContainsString('name="db_solve"', $output);
	}

	public function test_wrong_parent_of_page_is_solved(): void
	{
		$this->break_parent_of_a_page();

		$output = $this->post('maint_inconsistencies', [
			'db_solve'	=> '1',
			'db_action'	=> 'check_inconsistencies',
		]);

		self::assertStringContainsString('Data Inconsistencies solved', $output);
		self::assertSame(2, $this->parent_of_page(), 'The parent of the page is still wrong.');
	}

	public function test_check_of_files_finds_no_abandoned_file(): void
	{
		$output = $this->post('maint_inconsistencies', [
			'file_check'	=> '1',
			'file_action'	=> 'check_inconsistencies',
		]);

		self::assertStringContainsString('No Data Inconsistencies found', $output);
	}

	public function test_check_of_files_finds_an_abandoned_file(): void
	{
		$this->write_attachment('@2@abandoned.png', 'The file that nobody knows.');

		$output = $this->post('maint_inconsistencies', [
			'file_check'	=> '1',
			'file_action'	=> 'check_inconsistencies',
		]);

		self::assertStringContainsString('abandoned.png', $output);
		self::assertStringContainsString('name="file_solve"', $output);
	}

	public function test_abandoned_file_is_removed(): void
	{
		$this->write_attachment('@2@abandoned.png', 'The file that nobody knows.');

		$output = $this->post('maint_inconsistencies', [
			'file_solve'	=> '1',
			'file_action'	=> 'check_inconsistencies',
		]);

		self::assertStringContainsString('Data Inconsistencies solved', $output);
		self::assertFileDoesNotExist(UPLOAD_LOCAL_DIR . '/@2@abandoned.png');
	}

	/*
	 * The resynchronization of the wiki
	 */

	public function test_module_offers_resynchronization_of_wiki(): void
	{
		$output = $this->request('maint_resync');

		self::assertStringContainsString('name="usersupdate"', $output);
		self::assertStringContainsString('name="pageupdate"', $output);
		self::assertStringContainsString('name="attachments"', $output);
		self::assertStringContainsString('name="feedupdate"', $output);
		self::assertStringContainsString('name="reparse_body"', $output);
		self::assertStringContainsString('name="linksupdate"', $output);
	}

	public function test_statistics_of_users_are_counted_again(): void
	{
		$output = $this->post('maint_resync', [
			'start'	=> '1',
			'action'	=> 'userstats',
		]);

		self::assertStringContainsString('User Statistics synchronized', $output);

		$user = $this->database->load_single(
			'SELECT total_pages, total_revisions, total_comments, total_uploads FROM ' .
			$this->database->table_prefix . 'user WHERE user_id = 2 LIMIT 1'
		);

		self::assertNotNull($user);

		// The user owns the pages 2, 3, 4, 5, 7 and 9: the page 10 is
		// deleted and the pages 11 and 15 are comments of other pages.
		self::assertSame(6, (int) $user['total_pages'], 'The number of the pages of the user is wrong.');
		self::assertSame(2, (int) $user['total_comments'], 'The number of the comments of the user is wrong.');

		// Every page has one revision, the page 2 has a second one: the
		// deleted page 10 and the comments 11 and 15 have their versions
		// too, the user has written them all.
		self::assertSame(10, (int) $user['total_revisions'], 'The number of the revisions of the user is wrong.');
		self::assertSame(1, (int) $user['total_uploads'], 'The number of the files of the user is wrong.');
	}

	public function test_number_of_versions_of_user_is_counted_by_resync(): void
	{
		// The version of the page 2 belongs to the user 3 but the page
		// belongs to the user 2: the number of the versions of a user is
		// the number of the versions that the user has written.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'revision SET owner_id = 2, user_id = 3 ' .
			'WHERE revision_id = 2'
		);

		$this->post('maint_resync', [
			'start'	=> '1',
			'action'	=> 'userstats',
		]);

		$user = $this->database->load_single(
			'SELECT total_revisions FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 3 LIMIT 1'
		);

		self::assertNotNull($user);

		// The user 3 has written the version of the page 2 and the versions
		// of the pages 6 and 12.
		self::assertSame(3, (int) $user['total_revisions'], 'The number of the revisions of the user is wrong.');
	}

	public function test_statistics_of_pages_are_counted_again(): void
	{
		$output = $this->post('maint_resync', [
			'start'	=> '1',
			'action'	=> 'pagestats',
		]);

		self::assertStringContainsString('Page Statistics synchronized', $output);

		$page = $this->database->load_single(
			'SELECT comments, files, revisions FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame(1, (int) $page['comments'], 'The number of the comments of the page is wrong.');
		self::assertSame(1, (int) $page['files'], 'The number of the files of the page is wrong.');
		self::assertSame(2, (int) $page['revisions'], 'The number of the revisions of the page is wrong.');
	}

	public function test_resynchronization_sets_counters_of_users_to_numbers_of_core(): void
	{
		// The counters of the user are wrong: the resynchronization must
		// set them to the numbers that the core counts.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user SET ' .
				'total_pages = 99, total_revisions = 99, total_comments = 99, total_uploads = 99 ' .
			'WHERE user_id = 2'
		);

		$this->post('maint_resync', [
			'start'	=> '1',
			'action'	=> 'userstats',
		]);

		$user = $this->database->load_single(
			'SELECT total_pages, total_revisions, total_comments, total_uploads FROM ' .
			$this->database->table_prefix . 'user WHERE user_id = 2 LIMIT 1'
		);

		self::assertNotNull($user);

		self::assertSame(
			$this->engine->count_pages(2),
			(int) $user['total_pages'],
			'The counter of the pages of the user is not the number of the pages that the core counts.'
		);

		self::assertSame(
			$this->engine->count_revisions(null, 2),
			(int) $user['total_revisions'],
			'The counter of the versions of the user is not the number of the versions that the core counts.'
		);

		self::assertSame(
			$this->engine->count_comments(null, 2),
			(int) $user['total_comments'],
			'The counter of the comments of the user is not the number of the comments that the core counts.'
		);

		self::assertSame(
			$this->engine->count_files(null, 2),
			(int) $user['total_uploads'],
			'The counter of the files of the user is not the number of the files that the core counts.'
		);
	}

	public function test_resynchronization_sets_counters_of_pages_to_numbers_of_core(): void
	{
		// A file and a version of the page are gone: the counters of the
		// page must not count them.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'file SET deleted = 1 WHERE file_id = 1'
		);

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'revision SET deleted = 1 WHERE revision_id = 2'
		);

		$this->post('maint_resync', [
			'start'	=> '1',
			'action'	=> 'pagestats',
		]);

		$page = $this->database->load_single(
			'SELECT comments, files, revisions FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);

		self::assertSame(
			$this->engine->count_comments(2),
			(int) $page['comments'],
			'The counter of the comments of the page is not the number of the comments that the core counts.'
		);

		self::assertSame(
			$this->engine->count_files(2),
			(int) $page['files'],
			'The counter of the files of the page is not the number of the files that the core counts.'
		);

		self::assertSame(
			$this->engine->count_revisions(2),
			(int) $page['revisions'],
			'The counter of the versions of the page is not the number of the versions that the core counts.'
		);
	}

	public function test_hashes_of_attachments_are_counted_again(): void
	{
		$output = $this->post('maint_resync', [
			'start'	=> '1',
			'action'	=> 'attachments',
		]);

		self::assertStringContainsString('Re-hashed all file attachments', $output);

		$file = $this->database->load_single(
			'SELECT file_hash FROM ' . $this->database->table_prefix . 'file WHERE file_id = 1 LIMIT 1'
		);

		self::assertNotNull($file);
		self::assertSame(
			sha1_file(UPLOAD_LOCAL_DIR . '/@2@photo.png'),
			$file['file_hash'],
			'The hash of the file is wrong.'
		);
	}

	public function test_body_of_pages_is_purged_for_reparsing(): void
	{
		$output = $this->post('maint_resync', [
			'start'	=> '1',
			'action'	=> 'reparse_body',
		]);

		self::assertStringContainsString('Emptied', $output);

		$page = $this->database->load_single(
			'SELECT body_r FROM ' . $this->database->table_prefix . 'page WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame('', (string) $page['body_r'], 'The body of the page was not purged.');
	}

	public function test_feeds_of_wiki_are_written_again(): void
	{
		$output = $this->post('maint_resync', [
			'start'	=> '1',
			'action'	=> 'rssfeeds',
		]);

		self::assertStringContainsString('RSS-feeds updated', $output);
	}

	public function test_site_map_of_wiki_is_created(): void
	{
		$this->database->xml_sitemap = 1;

		$output = $this->post('maint_resync', [
			'start'	=> '1',
			'action'	=> 'xml_sitemap',
		]);

		self::assertStringContainsString('site map created successfully', $output);
		self::assertFileExists(XML_DIR . '/sitemap.xml', 'The site map of the wiki has not been written.');
	}

	public function test_links_of_pages_are_restored(): void
	{
		// The page links to another page: the resync of the links must
		// find the link in the text of the page.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET body = ' . $this->database->q(
				'The body of the page Linking Page. It links to [[TestPage]].'
			) . ' WHERE page_id = 4'
		);

		// The first batch of the pages: the module empties the tables of
		// the links and compiles the pages again.
		$this->post('maint_resync', [
			'start'			=> '1',
			'action'		=> 'wikilinks',
			'recompile_page'	=> '1',
		]);

		// The second batch: the wiki has no page left.
		$output = $this->post('maint_resync', [
			'start'	=> '1',
			'action'	=> 'wikilinks',
			'i'		=> '1',
		]);

		self::assertStringContainsString('Wiki-links restored', $output);

		$links = $this->database->load_all(
			'SELECT from_page_id, to_page_id FROM ' . $this->database->table_prefix . 'page_link'
		);

		// The links that the fixture holds are gone: the wiki has built
		// the links of the pages again.
		self::assertSame([['from_page_id' => 4, 'to_page_id' => 2]], $links);
	}

	/*
	 * PostgreSQL maintenance
	 */

	public function test_postgres_statistics_use_update_from_instead_of_mysql_joins(): void
	{
		$database = new AdminPostgresDatabase();
		$engine = $database->make_engine();

		$this->run_module($engine, 'maint_resync', [], [
			'start'		=> '1',
			'action'	=> 'userstats',
		]);
		$this->run_module($engine, 'maint_resync', [], [
			'start'		=> '1',
			'action'	=> 'pagestats',
		]);

		$queries = implode("\n", $database->writes);

		self::assertStringContainsString('UPDATE w_user AS u SET', $queries);
		self::assertStringContainsString('UPDATE w_page AS p SET', $queries);
		self::assertStringContainsString('FROM (SELECT', $queries);
		self::assertStringNotContainsString('UPDATE w_user u,', $queries);
		self::assertStringNotContainsString('UPDATE w_page p,', $queries);
	}

	public function test_postgres_link_cache_purge_restarts_identity_sequences(): void
	{
		$database = new AdminPostgresDatabase();
		$engine = $database->make_engine();

		$this->run_module($engine, 'maint_resync', [], [
			'start'		=> '1',
			'action'	=> 'wikilinks',
		]);

		self::assertContains('TRUNCATE TABLE w_page_link RESTART IDENTITY', $database->writes);
		self::assertContains('TRUNCATE TABLE w_file_link RESTART IDENTITY', $database->writes);
	}

	public function test_inconsistency_check_compares_numeric_ids_as_numbers(): void
	{
		$database = new AdminPostgresDatabase();
		$engine = $database->make_engine();

		$this->run_module($engine, 'maint_inconsistencies', [], [
			'db_check'	=> '1',
			'db_action'	=> 'check_inconsistencies',
		]);

		$queries = implode("\n", $database->reads);

		self::assertStringContainsString('f.page_id <> 0', $queries);
		self::assertStringNotContainsString('f.page_id NOT LIKE 0', $queries);
	}

	/*
	 * The mail to many users
	 */

	public function test_module_shows_form_of_mail(): void
	{
		$output = $this->request('massemail');

		self::assertStringContainsString('name="massemail"', $output);
		self::assertStringContainsString('name="mail_subject"', $output);
		self::assertStringContainsString('name="mail_body"', $output);
		self::assertStringContainsString('Users', $output);
	}

	public function test_mail_is_not_sent_without_a_recipient(): void
	{
		$this->post('massemail', [
			'_action'		=> 'massemail',
			'mail_subject'	=> 'The subject of the test',
			'mail_body'		=> 'The text of the test',
		]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('You must specify at least one user or user group', $messages[0][0]);
		self::assertSame([], $this->engine->sent_mails);
	}

	public function test_mail_is_not_sent_without_a_subject(): void
	{
		$this->post('massemail', [
			'_action'		=> 'massemail',
			'group_id'		=> '3',
			'mail_subject'	=> '',
			'mail_body'		=> 'The text of the test',
		]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('You must specify a subject', $messages[0][0]);
		self::assertSame([], $this->engine->sent_mails);
	}

	public function test_mail_is_not_sent_without_a_text(): void
	{
		$this->post('massemail', [
			'_action'		=> 'massemail',
			'group_id'		=> '3',
			'mail_subject'	=> 'The subject of the test',
			'mail_body'		=> '',
		]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('You must enter a message', $messages[0][0]);
		self::assertSame([], $this->engine->sent_mails);
	}

	public function test_mail_goes_to_members_of_group(): void
	{
		$this->enable_email();

		$this->post('massemail', [
			'_action'		=> 'massemail',
			'group_id'		=> '3',
			'mail_subject'	=> 'The subject of the test',
			'mail_body'		=> 'The text of the test',
		]);

		$names = array_column($this->engine->sent_mails, 'name');

		self::assertContains('TestUser', $names);
		self::assertContains('SecondUser', $names);
		self::assertNotContains('Admin', $names, 'The administrator is not a member of the group.');
	}

	public function test_mail_goes_to_a_user_that_belongs_to_no_group(): void
	{
		$this->enable_email();

		// The administrator has approved the account of the user: only
		// then the user may receive the mail of the wiki.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user SET enabled = 1 WHERE user_id = 6'
		);

		$this->post('massemail', [
			'_action'		=> 'massemail',
			'user_id'		=> ['6'],
			'mail_subject'	=> 'The subject of the test',
			'mail_body'		=> 'The text of the test',
		]);

		$names = array_column($this->engine->sent_mails, 'name');

		self::assertSame(['PendingUser'], $names);
	}

	public function test_mail_goes_to_nobody_when_recipients_are_unknown(): void
	{
		$this->enable_email();

		$this->post('massemail', [
			'_action'		=> 'massemail',
			'user_id'		=> ['9999'],
			'mail_subject'	=> 'The subject of the test',
			'mail_body'		=> 'The text of the test',
		]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('No users that meet the criteria', $messages[0][0]);
		self::assertSame([], $this->engine->sent_mails);
	}

	public function test_placeholder_of_list_of_users_is_no_recipient(): void
	{
		$this->enable_email();

		$this->post('massemail', [
			'_action'		=> 'massemail',
			'user_id'		=> [''],
			'mail_subject'	=> 'The subject of the test',
			'mail_body'		=> 'The text of the test',
		]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('You must specify at least one user or user group', $messages[0][0]);
		self::assertSame([], $this->engine->sent_mails);
	}

	/*
	 * The helpers of the tests
	 */

	/**
	 * A member of a group whose user is not in the wiki.
	 */
	private function add_member_without_user(): void
	{
		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'usergroup_member (group_id, user_id) ' .
			'VALUES (3, 999)'
		);
	}

	/**
	 * Let the page of the fixture hold a parent that is not its parent.
	 */
	private function break_parent_of_a_page(): void
	{
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET parent_id = 9999 ' .
			'WHERE tag = ' . $this->database->q('TestPage/SubPage')
		);
	}

	/**
	 * The parent of the page of the fixture.
	 */
	private function parent_of_page(): int
	{
		$row = $this->database->load_single(
			'SELECT parent_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('TestPage/SubPage') . ' LIMIT 1'
		);

		return (int) ($row['parent_id'] ?? 0);
	}

	/**
	 * The member of a group whose user is not in the wiki.
	 */
	private function is_member_without_user(): bool
	{
		$row = $this->database->load_single(
			'SELECT COUNT(group_member_id) AS n FROM ' . $this->database->table_prefix . 'usergroup_member ' .
			'WHERE user_id = 999'
		);

		return (int) ($row['n'] ?? 0) > 0;
	}

	/**
	 * Let the wiki send the mails of the administrator.
	 *
	 * The users of the fixture do not want to receive the mail of the
	 * administrator: the test lets them have it.
	 */
	private function enable_email(): void
	{
		$this->database->enable_email = 1;
		$this->database->enable_email_notification = 1;

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user_setting SET allow_massemail = 1'
		);
	}
}
