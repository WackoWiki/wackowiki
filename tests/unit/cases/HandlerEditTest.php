<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the handlers that change a page.
 *
 * The group holds the handlers that write a page: the editor, the form of a
 * new page, the clone, the rename, the removal, the restore, the purge and
 * the forms of the properties and of the rights.
 */
final class HandlerEditTest extends PageHandlerTestCase
{
	public function test_edit_handler_shows_form_of_editor(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('edit');

		self::assertStringContainsString('name="edit_page"', $output);
		self::assertStringContainsString('The body of the page Test Page.', $output);
	}

	public function test_edit_handler_of_a_visitor_without_right_refuses(): void
	{
		$output = $this->request('edit');

		self::assertStringContainsString("You don't have write access to this page.", $output);
		self::assertStringNotContainsString('name="edit_page"', $output);
	}

	public function test_editor_holds_default_toolbar_as_a_json_text(): void
	{
		// The wiki has no toolbar of its own: the editor holds the default
		// toolbar, which is a list of the buttons.
		$this->database->wikiedit_toolbar = '';

		$this->login_as('TestUser');

		$output = $this->request('edit');

		self::assertStringContainsString('data-toolbar-buttons="[', $output);
		self::assertStringNotContainsString('data-toolbar-buttons="Array"', $output);
	}

	public function test_new_handler_shows_form_of_a_new_page(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('new');

		self::assertStringContainsString('Create a new page', $output);
		self::assertStringContainsString('name="sub_page"', $output);
	}

	public function test_new_handler_of_a_visitor_without_right_refuses(): void
	{
		$output = $this->request('new');

		self::assertStringContainsString('You do not have the necessary access rights.', $output);
	}

	public function test_new_handler_opens_editor_of_new_page(): void
	{
		$this->login_as('TestUser');

		$this->post('new', ['tag' => 'BrandNewPage']);

		self::assertNotSame([], $this->redirect_urls());
		self::assertStringContainsString('BrandNewPage', $this->redirect_urls()[0]);
	}

	public function test_new_handler_creates_page_in_parent_cluster(): void
	{
		$this->login_as('TestUser');
		$this->show_page('TestPage/SubPage');

		$this->post('new', ['tag' => 'BrandNewPage', 'option' => 2]);

		self::assertStringContainsString('page=TestPage/BrandNewPage', $this->redirect_urls()[0]);
	}

	public function test_new_handler_creates_page_of_root_cluster(): void
	{
		// The page of the request is a page of the root of the wiki: it
		// has no cluster of its own and the new page is a page of the
		// wiki.
		$this->login_as('TestUser');
		$this->show_page('TestPage');

		$this->post('new', ['tag' => 'BrandNewPage', 'option' => 2]);

		self::assertStringContainsString('page=BrandNewPage', $this->redirect_urls()[0]);
		self::assertStringNotContainsString('page=T/', $this->redirect_urls()[0]);
	}

	public function test_new_handler_of_a_page_that_exists_refuses(): void
	{
		$this->login_as('TestUser');

		$this->post('new', ['tag' => 'TestPage']);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('already exists', $messages[0][0]);
	}

	public function test_new_handler_refuses_a_name_that_is_too_long(): void
	{
		// The name of a page is the name of the address of the page: a
		// name that is too long makes an address that the servers and the
		// browsers cannot handle.
		$this->database->max_tag_length_hard = 10;

		$this->login_as('TestUser');

		$this->post('new', ['tag' => 'BrandNewPageThatIsTooLong']);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('The name of the page is too long', $messages[0][0]);
		self::assertSame([], $this->redirect_urls());
	}

	public function test_new_handler_warns_about_a_name_that_is_long(): void
	{
		// The name of the page is created, the visitor gets a warning
		// about the name and about the address of the page.
		$this->database->max_tag_length = 10;

		$this->login_as('TestUser');

		$this->post('new', ['tag' => 'BrandNewPageThatIsLong']);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('The name of the page is long', $messages[0][0]);
		self::assertNotSame([], $this->redirect_urls());
	}

	public function test_clone_handler_shows_form_of_clone(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('clone');

		self::assertStringContainsString('Clone page', $output);
		self::assertStringContainsString('name="clone_name"', $output);
	}

	public function test_rename_handler_shows_form_of_owner(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('rename');

		self::assertStringContainsString('Rename page', $output);
		self::assertStringContainsString('name="new_tag"', $output);
	}

	public function test_rename_handler_of_another_user_refuses(): void
	{
		$this->login_as('SecondUser');

		$output = $this->request('rename');

		self::assertStringContainsString("You aren't owner of this page and hence can't rename it", $output);
		self::assertStringNotContainsString('name="new_tag"', $output);
	}

	public function test_rename_handler_runs_twice_in_same_process(): void
	{
		// The handler declares its two helpers in the global scope: a
		// process that answers more than one request must not declare
		// them a second time.
		$this->login_as('TestUser');

		$this->request('rename');
		$output = $this->request('rename');

		self::assertStringContainsString('Rename page', $output);
	}

	public function test_remove_handler_of_a_version_that_does_not_exist_refuses(): void
	{
		$this->login_as('TestUser');

		$this->request('remove', ['revision_id' => 999]);

		self::assertNotSame([], $this->redirect_urls(), 'The handler did not send the visitor away.');
	}

	public function test_remove_handler_shows_form_of_owner(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('remove');

		self::assertStringContainsString('Remove page', $output);
	}

	public function test_remove_handler_of_another_user_refuses(): void
	{
		$this->login_as('SecondUser');

		$output = $this->request('remove');

		self::assertStringContainsString("You aren't owner of this page and can't delete it", $output);
	}

	public function test_remove_handler_removes_page(): void
	{
		$this->login_as('TestUser');

		$output = $this->post('remove', ['_action' => 'remove_page']);

		self::assertStringContainsString('Page removed.', $output);

		$page = $this->database->load_single(
			'SELECT deleted FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame(1, (int) $page['deleted'], 'The page was not marked as deleted.');
	}

	public function test_remove_handler_updates_counters_of_owner(): void
	{
		$this->login_as('TestUser');

		$this->post('remove', ['_action' => 'remove_page']);

		$user = $this->database->load_single(
			'SELECT total_pages, total_comments, total_uploads FROM ' .
			$this->database->table_prefix . 'user WHERE user_id = 2 LIMIT 1'
		);

		self::assertNotNull($user);

		// The page 2, its comment and its file are gone: the counters of
		// the user must know about them.
		self::assertSame(5, (int) $user['total_pages'], 'The counter of the pages of the user is wrong.');
		self::assertSame(1, (int) $user['total_comments'], 'The counter of the comments of the user is wrong.');
		self::assertSame(0, (int) $user['total_uploads'], 'The counter of the files of the user is wrong.');
	}

	public function test_remove_handler_of_comment_updates_counter_of_user(): void
	{
		$this->login_as('TestUser');

		// The user 2 has written the two comments of the fixture.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user SET total_comments = 2 ' .
			'WHERE user_id = 2'
		);

		$this->show_page('Comment1');

		$this->post('remove', ['_action' => 'remove_page']);

		$user = $this->database->load_single(
			'SELECT total_comments FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertNotNull($user);
		self::assertSame(
			1,
			(int) $user['total_comments'],
			'The counter of the comments of the user is wrong: the comment was counted twice.'
		);
	}

	public function test_remove_handler_removes_categories_of_cluster(): void
	{
		$this->login_as('Admin');

		// The page 2 of the fixture holds the category 1.
		$this->post('remove', ['_action' => 'remove_page', 'cluster' => 1]);

		$assignment = $this->database->load_single(
			'SELECT assignment_id FROM ' . $this->database->table_prefix . 'category_assignment ' .
			'WHERE object_type_id = ' . OBJECT_PAGE . ' AND object_id = 2 LIMIT 1'
		);

		self::assertNull($assignment, 'The category of the removed cluster lives on.');
	}

	public function test_restore_handler_of_a_version_that_does_not_exist_leaves_no_message(): void
	{
		$this->login_as('Admin');

		$this->post('restore', ['revision_id' => 999]);

		self::assertSame(
			[],
			$this->messages(),
			'The handler says that it restored a version that does not exist.'
		);
	}

	public function test_restore_handler_restores_deleted_page(): void
	{
		$this->login_as('Admin');
		$this->show_page('DeletedPage');

		$this->request('restore');

		$page = $this->database->load_single(
			'SELECT deleted FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 10 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame(0, (int) $page['deleted'], 'The deleted page was not restored.');
	}

	public function test_restore_handler_of_a_user_that_is_no_admin_keeps_page_deleted(): void
	{
		$this->login_as('SecondUser');
		$this->show_page('DeletedPage');

		$this->request('restore');

		$page = $this->database->load_single(
			'SELECT deleted FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 10 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame(1, (int) $page['deleted'], 'The deleted page was restored.');
	}

	public function test_purge_handler_shows_form_of_owner(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('purge');

		self::assertStringContainsString('Purge page', $output);
		self::assertStringContainsString('name="purge_data"', $output);
	}

	public function test_purge_handler_of_another_user_redirects(): void
	{
		$this->login_as('SecondUser');

		$this->request('purge');

		self::assertNotSame([], $this->redirect_urls());
	}

	public function test_purge_handler_of_a_page_without_comments_and_files_has_no_notice(): void
	{
		$this->login_as('TestUser');

		$output = $this->post('purge', ['_action' => 'purge_data']);

		self::assertStringNotContainsString('All comments were deleted.', $output);
	}

	public function test_purge_handler_removes_comments_of_page(): void
	{
		$this->login_as('TestUser');

		$output = $this->post('purge', ['_action' => 'purge_data', 'comments' => '1']);

		self::assertStringContainsString('All comments were deleted.', $output);
	}

	public function test_properties_handler_shows_form_of_owner(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('properties');

		self::assertStringContainsString('Page properties for', $output);
		self::assertStringContainsString('name="title"', $output);
	}

	/*
	 * The name of the language of the page
	 */

	public function test_edit_handler_shows_name_of_language_of_page(): void
	{
		// The catalogue of the language of the visitor knows every language
		// of the wiki: the name of the language of the page is the name of
		// the visitor.
		$this->database->multilanguage = 1;

		$this->login_as('TestUser');

		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'bn';

		$output = $this->request('edit');

		self::assertStringContainsString('title="Bengalisch"', $output);
	}

	public function test_rename_handler_shows_name_of_language_of_page(): void
	{
		$this->database->multilanguage = 1;

		$this->login_as('TestUser');

		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'bn';

		$output = $this->request('rename');

		self::assertStringContainsString('title="Bengalisch"', $output);
	}

	public function test_properties_handler_shows_name_of_every_language(): void
	{
		$this->database->multilanguage = 1;
		$this->http->languages = ['en' => 'en', 'bn' => 'bn'];

		$this->login_as('TestUser');

		$this->engine->user_lang = 'de';

		$output = $this->request('properties');

		self::assertStringContainsString('>Bengalisch (bn)</option>', $output);
	}

	public function test_properties_handler_changes_title_of_page(): void
	{
		$this->login_as('TestUser');

		$this->post('properties', [
			'_action'		=> 'general_properties',
			'title'			=> 'A new title',
			'page_lang'		=> 'en',
			'theme'			=> '',
			'keywords'		=> '',
			'description'	=> '',
		]);

		$page = $this->database->load_single(
			'SELECT title FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame('A new title', $page['title']);
	}

	public function test_permissions_handler_shows_form_of_owner(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('permissions');

		self::assertStringContainsString('Access Control Lists for', $output);
		self::assertStringContainsString('name="set_permissions"', $output);
	}

	public function test_permissions_handler_of_another_user_redirects(): void
	{
		$this->login_as('SecondUser');

		$this->request('permissions');

		self::assertNotSame([], $this->redirect_urls());
	}

	public function test_edit_handler_saves_page(): void
	{
		$this->login_as('TestUser');

		$this->post('edit', [
			'save'		=> '1',
			'body'		=> 'The new body of the page.',
			'title'		=> 'Test Page',
			'previous'	=> '2024-01-02 00:00:00',
			'edit_note'	=> 'The note of the edit',
		]);

		$page = $this->database->load_single(
			'SELECT body, title FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame('The new body of the page.', $page['body']);
		self::assertSame('Test Page', $page['title']);
	}

	public function test_page_is_loaded_after_edit_handler_has_saved_it(): void
	{
		$this->login_as('TestUser');

		$this->post('edit', [
			'save'		=> '1',
			'body'		=> 'The new body of the page.',
			'title'		=> 'Test Page',
			'previous'	=> '2024-01-02 00:00:00',
			'edit_note'	=> 'The note of the edit',
		]);

		// The handler has saved the page: the core must not serve the copy
		// of the page that it has cached.
		$page = $this->engine->load_page('TestPage');

		self::assertNotNull($page, 'The page is not there any more.');
		self::assertSame('The new body of the page.', $page['body'], 'The core serves the old body of the page.');
	}

	public function test_edit_handler_of_a_page_that_changed_since_refuses_save(): void
	{
		$this->login_as('TestUser');

		$this->post('edit', [
			'save'		=> '1',
			'body'		=> 'The new body of the page.',
			'title'		=> 'Test Page',
			'previous'	=> '2023-12-31 00:00:00',
			'edit_note'	=> 'The note of the edit',
		]);

		$page = $this->database->load_single(
			'SELECT body FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame('The body of the page Test Page.', $page['body']);
		self::assertContains(409, $this->http->statuses);
	}

	public function test_edit_handler_of_an_empty_body_refuses_save(): void
	{
		$this->login_as('TestUser');

		$this->post('edit', [
			'save'		=> '1',
			'body'		=> '',
			'title'		=> 'Test Page',
			'previous'	=> '2024-01-02 00:00:00',
		]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('Page body was empty', $messages[0][0]);
	}

	public function test_clone_handler_copies_page(): void
	{
		$this->login_as('TestUser');

		$this->post('clone', [
			'_action'		=> 'clone_page',
			'clone_name'	=> 'ClonedPage',
		]);

		$page = $this->database->load_single(
			'SELECT body, title FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('ClonedPage') . ' LIMIT 1'
		);

		self::assertNotNull($page, 'The page was not cloned.');
		self::assertSame('The body of the page Test Page.', $page['body']);
	}

	public function test_clone_handler_refuses_a_name_that_is_too_long(): void
	{
		// The name of a page is the name of the address of the page: a
		// name that is too long makes an address that the servers and the
		// browsers cannot handle.
		$this->database->max_tag_length_hard = 10;

		$this->login_as('TestUser');

		$this->post('clone', [
			'_action'		=> 'clone_page',
			'clone_name'	=> 'ClonedPageThatIsTooLong',
		]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('The name of the page is too long', $messages[0][0]);

		$page = $this->database->load_single(
			'SELECT tag FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('ClonedPageThatIsTooLong') . ' LIMIT 1'
		);

		self::assertNull($page, 'The page was cloned nevertheless.');
	}

	public function test_clone_handler_warns_about_a_name_that_is_long(): void
	{
		// The name of the page is cloned, the visitor gets a warning about
		// the name and about the address of the page.
		$this->database->max_tag_length = 10;

		$this->login_as('TestUser');

		$this->post('clone', [
			'_action'		=> 'clone_page',
			'clone_name'	=> 'ClonedPageThatIsLong',
		]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('The name of the page is long', $messages[0][0]);

		$page = $this->database->load_single(
			'SELECT tag FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('ClonedPageThatIsLong') . ' LIMIT 1'
		);

		self::assertNotNull($page, 'The page was not cloned.');
	}

	public function test_mass_clone_handler_keeps_note_of_edit(): void
	{
		$this->login_as('TestUser');

		// The clone of a cluster copies every page of the cluster: the note
		// of the edit belongs to every copy.
		$this->post('clone', [
			'_action'		=> 'clone_page',
			'clone_name'	=> 'ClonedPage',
			'edit_note'	=> 'The note of the clone',
			'massclone'		=> '1',
		]);

		foreach (['ClonedPage', 'ClonedPage/SubPage'] as $tag) {
			$page = $this->database->load_single(
				'SELECT body, title, edit_note FROM ' . $this->database->table_prefix . 'page ' .
				'WHERE tag = ' . $this->database->q($tag) . ' LIMIT 1'
			);

			self::assertNotNull($page, 'The page was not cloned: ' . $tag);
			self::assertSame('The note of the clone', $page['edit_note'], 'The note of the clone is gone: ' . $tag);
		}
	}

	public function test_rename_handler_renames_page(): void
	{
		$this->login_as('TestUser');

		$this->post('rename', [
			'_action'	=> 'rename_page',
			'new_tag'	=> 'RenamedPage',
		]);

		$page = $this->database->load_single(
			'SELECT tag FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame('RenamedPage', $page['tag']);
	}

	public function test_rename_handler_leaves_an_alias_of_page_behind(): void
	{
		$this->login_as('TestUser');

		$this->post('rename', [
			'_action'	=> 'rename_page',
			'new_tag'	=> 'RenamedPage',
			'redirect'	=> 'on',
		]);

		// The old name of the page is an alias of the new name: it sends
		// the visitor to the page that has the new name.
		$this->show_page('TestPage');

		$this->request('show');

		$redirects = $this->redirects();
		$alias = end($redirects);

		self::assertStringContainsString('page=RenamedPage', $alias['url']);
		self::assertSame(1, (int) $alias['permanent'], 'The alias of the page is not a permanent redirect.');
	}

	public function test_rename_handler_refuses_a_name_that_is_too_long(): void
	{
		// The name of a page is the name of the address of the page: a
		// name that is too long makes an address that the servers and the
		// browsers cannot handle.
		$this->database->max_tag_length_hard = 10;

		$this->login_as('TestUser');

		$this->post('rename', [
			'_action'	=> 'rename_page',
			'new_tag'	=> 'RenamedPageThatIsTooLong',
		]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('The name of the page is too long', $messages[0][0]);

		$page = $this->database->load_single(
			'SELECT tag FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame('TestPage', $page['tag'], 'The page was renamed nevertheless.');
	}

	public function test_rename_handler_warns_about_a_name_that_is_long(): void
	{
		// The name of the page is changed, the visitor gets a warning
		// about the name and about the address of the page.
		$this->database->max_tag_length = 10;

		$this->login_as('TestUser');

		$this->post('rename', [
			'_action'	=> 'rename_page',
			'new_tag'	=> 'RenamedPageThatIsLong',
		]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('The name of the page is long', $messages[0][0]);

		$page = $this->database->load_single(
			'SELECT tag FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame('RenamedPageThatIsLong', $page['tag']);
	}

	public function test_rename_handler_refuses_name_of_a_sub_page_that_is_too_long(): void
	{
		// The name of a sub-page is the name of the address of the
		// sub-page: the rename of a sub-page that is too long is refused
		// as well.
		$this->database->max_tag_length_hard = 10;

		$this->login_as('TestUser');

		$this->post('rename', [
			'_action'			=> 'rename_page',
			'new_tag'			=> 'RenamedPageThatIsTooLong',
			'selectiverename'	=> '1',
			'selected_subpages'	=> ['TestPage/SubPage'],
		]);

		$page = $this->database->load_single(
			'SELECT tag FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('TestPage/SubPage') . ' LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame('TestPage/SubPage', $page['tag'], 'The sub-page was renamed nevertheless.');
	}

	public function test_permissions_handler_updates_counters_of_owners(): void
	{
		$this->login_as('TestUser');

		$this->post('permissions', [
			'_action'		=> 'set_permissions',
			'new_owner_id'	=> '3',
			'read_acl'		=> '*',
			'write_acl'		=> 'TestUser',
			'comment_acl'	=> '$',
			'create_acl'	=> '$',
			'upload_acl'	=> '',
		]);

		$old_owner = $this->database->load_single(
			'SELECT total_pages FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		$new_owner = $this->database->load_single(
			'SELECT total_pages FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 3 LIMIT 1'
		);

		self::assertNotNull($old_owner);
		self::assertNotNull($new_owner);

		// The page 2 belongs to the user 3 now: the counters of the owners
		// must know about it.
		self::assertSame(5, (int) $old_owner['total_pages'], 'The counter of the pages of the old owner is wrong.');
		self::assertSame(3, (int) $new_owner['total_pages'], 'The counter of the pages of the new owner is wrong.');
	}

	public function test_permissions_handler_changes_rights_of_page(): void
	{
		$this->login_as('TestUser');

		$this->post('permissions', [
			'_action'		=> 'set_permissions',
			'new_owner_id'	=> '',
			'read_acl'		=> '*',
			'write_acl'		=> 'TestUser',
			'comment_acl'	=> '$',
			'create_acl'	=> '$',
			'upload_acl'	=> '',
		]);

		$acl = $this->database->load_single(
			'SELECT list FROM ' . $this->database->table_prefix . 'acl ' .
			'WHERE page_id = 2 AND privilege = ' . $this->database->q('write') . ' LIMIT 1'
		);

		self::assertNotNull($acl);
		self::assertSame('TestUser', $acl['list']);
	}

	public function test_permissions_handler_changes_rights_of_comments_of_other_users(): void
	{
		// The comment 11 belongs to the user 3 now, the page of the request
		// belongs to the user 2.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET owner_id = 3 ' .
			'WHERE page_id = 11'
		);

		$this->login_as('TestUser');

		$this->post('permissions', [
			'_action'		=> 'set_permissions',
			'new_owner_id'	=> '',
			'read_acl'		=> 'TestUser',
			'write_acl'		=> 'TestUser',
			'comment_acl'	=> '$',
			'create_acl'	=> '$',
			'upload_acl'	=> '',
		]);

		$acl = $this->database->load_single(
			'SELECT list FROM ' . $this->database->table_prefix . 'acl ' .
			'WHERE page_id = 11 AND privilege = ' . $this->database->q('read') . ' LIMIT 1'
		);

		self::assertNotNull($acl);

		// The comments of the page follow the page: the comment of another
		// user gets the new right to read as well.
		self::assertSame('TestUser', $acl['list'], 'The right to read the comment of another user is wrong.');
	}
}
