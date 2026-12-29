<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the helpers of the core.
 *
 * The core of the wiki is bigger than the life of a page: it holds the
 * helpers that the life of a page is built of (the caches of the pages, the
 * files, the rights and the wanted pages, the tables of the links, the
 * counters, the feeds) and the helpers of the names of the pages (the title
 * of a page, the names that the wiki reserves, the aliases of the groups).
 *
 * The helpers that the core keeps to itself (`insert_new_page()`,
 * `update_existing_page()`, `save_revision()`, `resolve_user()`,
 * `generate_description()`, `get_default_title()` and `expand_alias()`) are
 * reached through the life of a page (`save_page()`) and through the rights
 * of the pages (`replace_aliases()`): the tests below call them the way the
 * handlers of the wiki call them.
 */
final class CorePageHelperTest extends CoreTestCase
{
	/*
	 * The loader of the pages
	 *
	 * The core reads the pages of the wiki with the private helper
	 * _load_page(): the public method load_page() is the door to it. The
	 * tests below reach the helper through the door.
	 */

	public function test_page_is_loaded_by_its_number(): void
	{
		$page = $this->engine->load_page('', $this->page_id('TestPage'));

		self::assertNotNull($page, 'The fixture wiki has no page TestPage.');
		self::assertSame('TestPage', $page['tag']);
		self::assertSame(
			'TestUser',
			$page['owner_name'],
			'The core did not read the name of the owner of the page.'
		);
	}

	public function test_metadata_of_page_is_loaded_without_its_body(): void
	{
		$page = $this->engine->load_page('TestPage', 0, null, LOAD_CACHE, LOAD_META);

		self::assertNotNull($page, 'The fixture wiki has no page TestPage.');
		self::assertSame('TestPage', $page['tag']);
		self::assertArrayNotHasKey(
			'body',
			$page,
			'The core read the body of the page although the caller asked for the metadata only.'
		);
	}

	public function test_version_of_page_is_loaded(): void
	{
		// The second version of the page "TestPage" of the fixture wiki.
		$page = $this->engine->load_page('TestPage', 0, 3);

		self::assertNotNull($page, 'The fixture wiki has no version of the page TestPage.');
		self::assertSame('TestPage', $page['tag']);
		self::assertSame(
			'The second version of the page Test Page.',
			$page['body'],
			'The core did not read the body of the version of the page.'
		);
	}

	public function test_version_that_does_not_exist_is_not_loaded(): void
	{
		self::assertNull(
			$this->engine->load_page('TestPage', 0, 9999),
			'The core loaded a version of the page that does not exist.'
		);
	}

	/*
	 * The caches of the pages
	 */

	public function test_copy_of_page_is_forgotten(): void
	{
		$page_id = $this->page_id('TestPage');

		// The core reads the page: it keeps a copy of it.
		$page = $this->engine->load_page('TestPage');

		self::assertNotNull($page, 'The fixture wiki has no page TestPage.');

		// The body of the page changes behind the back of the core.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET body = ' .
			$this->database->q('the new body of the page') . ' ' .
			'WHERE page_id = ' . $page_id
		);

		self::assertSame(
			'The body of the page Test Page.',
			$this->engine->load_page('TestPage')['body'],
			'The core does not serve the copy of the page.'
		);

		$this->engine->clear_page_cache($page_id, 'TestPage');

		self::assertSame(
			'the new body of the page',
			$this->engine->load_page('TestPage')['body'],
			'The core serves the copy of the page that it has forgotten.'
		);
	}

	public function test_name_of_page_is_forgotten(): void
	{
		$page_id = $this->page_id('TestPage');

		// The core reads the name of the page: it keeps it in its cache.
		self::assertSame('TestPage', $this->engine->get_page_tag($page_id));

		// The name of the page changes behind the back of the core.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET tag = ' .
			$this->database->q('RenamedPage') . ' ' .
			'WHERE page_id = ' . $page_id
		);

		self::assertSame(
			'TestPage',
			$this->engine->get_page_tag($page_id),
			'The core does not serve the copy of the name of the page.'
		);

		$this->engine->clear_page_cache($page_id, 'TestPage');

		self::assertSame(
			'RenamedPage',
			$this->engine->get_page_tag($page_id),
			'The core serves the name of the page that it has forgotten.'
		);
		self::assertArrayNotHasKey(
			'TestPage',
			$this->engine->page_id_cache,
			'The core serves the id of the name of the page that it has forgotten.'
		);
	}

	public function test_page_that_visitor_wants_is_remembered(): void
	{
		// The visitor asks for a page that does not exist: the core
		// remembers that the page was wanted.
		self::assertNull($this->engine->load_page('NoSuchPage'));

		self::assertSame(
			1,
			$this->engine->get_cached_wanted_page('NoSuchPage'),
			'The core does not remember the page that the visitor wanted.'
		);
	}

	public function test_page_that_visitor_wanted_is_forgotten(): void
	{
		$this->engine->load_page('NoSuchPage');

		$this->engine->clear_cache_wanted_page('NoSuchPage');

		self::assertSame(
			0,
			$this->engine->get_cached_wanted_page('NoSuchPage'),
			'The core remembers the page that the visitor wanted.'
		);
	}

	public function test_page_that_visitor_wants_is_remembered_by_its_number(): void
	{
		$this->engine->cache_wanted_page('', 4242);

		self::assertSame(
			1,
			$this->engine->get_cached_wanted_page('', 4242),
			'The core does not remember the page that the visitor wanted.'
		);

		$this->engine->clear_cache_wanted_page('', 4242);

		self::assertSame(
			0,
			$this->engine->get_cached_wanted_page('', 4242),
			'The core remembers the page that the visitor wanted.'
		);
	}

	/*
	 * The cache of the files
	 */

	public function test_copy_of_file_is_forgotten(): void
	{
		$page_id = $this->page_id('TestPage');

		// The core reads the file: it keeps a copy of it.
		$file = $this->engine->check_file_record('photo.png', $page_id);

		self::assertIsArray($file, 'The fixture wiki has no file photo.png.');

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'file SET file_description = ' .
			$this->database->q('the new description of the file') . ' ' .
			'WHERE page_id = ' . $page_id
		);

		self::assertSame(
			'A photo of the test',
			$this->engine->check_file_record('photo.png', $page_id)['file_description'],
			'The core does not serve the copy of the file.'
		);

		$this->engine->clear_file_cache($page_id, 'photo.png');

		self::assertSame(
			'the new description of the file',
			$this->engine->check_file_record('photo.png', $page_id)['file_description'],
			'The core serves the copy of the file that it has forgotten.'
		);
	}

	/*
	 * The cache of the rights
	 */

	public function test_rights_of_page_are_cached(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->cache_acl($page_id, 'read', true, ['list' => '*']);

		self::assertSame(
			['list' => '*'],
			$this->engine->get_cached_acl($page_id, 'read', true),
			'The core does not serve the rights that it has cached.'
		);
	}

	public function test_rights_of_page_are_forgotten(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->cache_acl($page_id, 'read', true, ['list' => '*']);
		$this->engine->cache_acl($page_id, 'write', true, ['list' => '$']);

		$this->engine->clear_acl_cache($page_id, 'read');

		self::assertSame(
			[],
			$this->engine->get_cached_acl($page_id, 'read', true),
			'The core serves the rights that it has forgotten.'
		);
		self::assertSame(
			['list' => '$'],
			$this->engine->get_cached_acl($page_id, 'write', true),
			'The core forgot the rights that it should keep.'
		);
	}

	public function test_all_rights_of_page_are_forgotten(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->cache_acl($page_id, 'read', true, ['list' => '*']);
		$this->engine->cache_acl($page_id, 'write', true, ['list' => '$']);

		$this->engine->clear_acl_cache($page_id);

		self::assertSame([], $this->engine->get_cached_acl($page_id, 'read', true));
		self::assertSame([], $this->engine->get_cached_acl($page_id, 'write', true));
	}

	public function test_rights_of_page_are_gone(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->delete_acls([$page_id], true);

		self::assertSame([], $this->acls($page_id), 'The core did not remove the rights of the page.');
	}

	public function test_rights_of_page_stay_when_core_is_told_to_keep_them(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->delete_acls([$page_id]);

		self::assertNotSame([], $this->acls($page_id), 'The core removed the rights of the page.');
	}

	/*
	 * The cache of the web server
	 */

	public function test_cache_of_web_server_is_invalidated(): void
	{
		$this->database->cache = 1;

		// The web server tells the core how many files of its cache are
		// stale.
		$this->http->stale_files = 3;

		$n = $this->engine->invalidate_published_cache('TestPage');

		self::assertContains(
			'TestPage',
			$this->http->invalidated_pages,
			'The cache of the web server has not been invalidated.'
		);
		self::assertSame(
			3,
			$n,
			'The core did not tell how many files of the cache of the web server are stale.'
		);
	}

	public function test_cache_of_web_server_is_not_invalidated_without_a_cache(): void
	{
		$this->database->cache = 0;

		self::assertSame(0, $this->engine->invalidate_published_cache('TestPage'));
		self::assertSame([], $this->http->invalidated_pages);
	}

	public function test_whole_cache_of_web_server_is_invalidated(): void
	{
		$this->database->cache = 1;

		// The web server tells the core how many files of its cache are
		// stale.
		$this->http->stale_files = 5;

		$n = $this->engine->invalidate_published_cache_all();

		self::assertTrue(
			$this->http->all_invalidated,
			'The whole cache of the web server has not been invalidated.'
		);
		self::assertSame(
			5,
			$n,
			'The core did not tell how many files of the cache of the web server are stale.'
		);
	}

	public function test_whole_cache_of_web_server_is_not_invalidated_without_a_cache(): void
	{
		$this->database->cache = 0;

		self::assertSame(0, $this->engine->invalidate_published_cache_all());
		self::assertFalse($this->http->all_invalidated);
	}

	/*
	 * The tables of the links
	 */

	public function test_links_of_body_are_collected(): void
	{
		$this->engine->linktable = [];

		$this->engine->track_link('TestPage', LINK_PAGE);

		self::assertSame(
			['TestPage'],
			array_values($this->engine->linktable[LINK_PAGE]),
			'The core did not collect the link of the body.'
		);
	}

	public function test_links_are_not_collected_without_a_table(): void
	{
		$this->engine->linktable = null;

		$this->engine->track_link('TestPage', LINK_PAGE);

		self::assertNull($this->engine->linktable, 'The core collected a link although it does not track them.');
	}

	public function test_core_tracks_links_when_it_is_told_to(): void
	{
		self::assertFalse($this->engine->link_tracking());

		$this->engine->start_link_tracking();

		self::assertTrue($this->engine->link_tracking());

		$this->engine->stop_link_tracking();

		self::assertFalse($this->engine->link_tracking());
	}

	public function test_links_of_page_are_written(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->linktable = [];

		$this->engine->track_link('LinkingPage', LINK_PAGE);
		$this->engine->write_link_table($page_id);

		$links = $this->database->load_all(
			'SELECT from_page_id, to_page_id, to_tag FROM ' . $this->database->table_prefix . 'page_link ' .
			'WHERE from_page_id = ' . $page_id
		);

		self::assertCount(1, $links, 'The core did not write the links of the page.');
		self::assertSame('LinkingPage', $links[0]['to_tag']);
		self::assertSame($this->page_id('LinkingPage'), (int) $links[0]['to_page_id']);
	}

	public function test_links_of_page_are_forgotten_when_body_has_no_links(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->linktable = [];

		$this->engine->track_link('LinkingPage', LINK_PAGE);
		$this->engine->write_link_table($page_id);

		// The body of the page does not hold the link any more.
		$this->engine->linktable = [];

		$this->engine->write_link_table($page_id);

		$links = $this->database->load_all(
			'SELECT from_page_id FROM ' . $this->database->table_prefix . 'page_link ' .
			'WHERE from_page_id = ' . $page_id
		);

		self::assertSame([], $links, 'The core did not forget the links of the page.');
	}

	/*
	 * The comments
	 */

	public function test_page_that_comment_comments_is_known(): void
	{
		self::assertSame(
			2,
			$this->engine->get_comment_on_id($this->page_id('Comment1')),
			'The core does not know the page that the comment comments.'
		);
	}

	public function test_page_that_is_not_a_comment_comments_no_page(): void
	{
		self::assertSame(
			0,
			$this->engine->get_comment_on_id($this->page_id('TestPage')),
			'The core thinks that the page is a comment.'
		);
	}

	public function test_page_that_holds_comment_is_known(): void
	{
		self::assertSame(
			2,
			$this->engine->get_parent_of_comment($this->page_id('Comment1')),
			'The core does not know the page that holds the comment.'
		);
	}

	public function test_page_that_holds_no_comment_is_known(): void
	{
		self::assertSame(
			0,
			$this->engine->get_parent_of_comment($this->page_id('TestPage')),
			'The core thinks that the page holds a comment.'
		);
	}

	/*
	 * The names of the pages
	 */

	public function test_title_of_page_is_built_from_its_name(): void
	{
		self::assertSame('Test Page', $this->engine->create_title_from_tag('TestPage'));
	}

	public function test_title_of_page_of_a_cluster_is_built_from_its_name(): void
	{
		self::assertSame('Sub Page', $this->engine->create_title_from_tag('TestPage/SubPage'));
	}

	public function test_page_that_looks_like_page_of_wiki_is_found(): void
	{
		$pages = $this->engine->similar_page_exists('testpage');

		self::assertNotSame([], $pages, 'The core did not find the page that looks like the page of the wiki.');
		self::assertSame('TestPage', $pages[0]['tag']);
	}

	public function test_page_that_looks_like_no_page_is_not_found(): void
	{
		self::assertSame([], $this->engine->similar_page_exists('nosuchpage'));
	}

	public function test_name_of_namespace_that_wiki_reserves_is_refused(): void
	{
		$error = $this->engine->validate_namespace('file/photo.png');

		self::assertIsString($error, 'The core accepted a name of a namespace that the wiki reserves.');
		self::assertStringContainsString('file', $error);
	}

	public function test_name_of_namespace_that_wiki_does_not_reserve_is_accepted(): void
	{
		self::assertFalse($this->engine->validate_namespace('TestPage'));
	}

	public function test_name_of_comment_is_refused(): void
	{
		$this->show_page('TestPage');

		$error = $this->engine->validate_reserved_words('Comment1');

		self::assertIsString($error, 'The core accepted the name of a comment.');
	}

	public function test_name_that_wiki_does_not_reserve_is_accepted(): void
	{
		self::assertFalse($this->engine->validate_reserved_words('TestPage'));
	}

	public function test_text_of_page_is_cleaned(): void
	{
		self::assertSame(
			'bold text',
			$this->engine->sanitize_text_field('<b>bold</b> text'),
			'The core did not clean the text of the page.'
		);
	}

	public function test_lines_of_text_are_removed(): void
	{
		// The flag of the core removes the lines of the text: the fields
		// of the wiki (the title, the keywords, the description) hold one
		// line only.
		self::assertSame(
			'the first line the second line',
			$this->engine->sanitize_text_field("the first line\nthe second line", true)
		);
	}

	public function test_spam_of_body_is_found(): void
	{
		$error = $this->engine->bad_words('the text of the page honigkuchenpferd');

		self::assertIsString($error, 'The core did not find the spam of the body.');
		self::assertStringContainsString('honigkuchenpferd', $error);
	}

	public function test_body_without_spam_is_accepted(): void
	{
		self::assertNull($this->engine->bad_words('the text of the page'));
	}

	/*
	 * The life of a page: the helpers that the core keeps to itself
	 */

	public function test_page_is_written_by_visitor(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('NewPage', 'the body of the new page', 'The new page');

		$page = $this->page_row('NewPage');

		self::assertNotNull($page, 'The page was not saved.');
		self::assertSame(2, (int) $page['owner_id'], 'The core did not resolve the user of the page.');
		self::assertSame(2, (int) $page['user_id']);
	}

	public function test_page_is_written_by_user_that_caller_names_in_another_case(): void
	{
		$this->login_as('TestUser');

		// The name of a user is not case-sensitive: the core finds the
		// user by their name in any case.
		$this->engine->save_page(
			'NewPage',
			'the body of the new page',
			'The new page',
			'',
			false,
			0,
			0,
			0,
			'',
			false,
			'testuser'
		);

		$page = $this->page_row('NewPage');

		self::assertNotNull($page, 'The page was not saved.');
		self::assertSame(
			2,
			(int) $page['user_id'],
			'The core did not find the user by their name in any case.'
		);
	}

	public function test_page_is_written_by_visitor_when_name_is_unknown(): void
	{
		$this->login_as('TestUser');

		// The name that the caller names does not belong to a user of the
		// wiki: the page belongs to the visitor, not to nobody.
		$this->engine->save_page(
			'NewPage',
			'the body of the new page',
			'The new page',
			'',
			false,
			0,
			0,
			0,
			'',
			false,
			'NoSuchUser'
		);

		$page = $this->page_row('NewPage');

		self::assertNotNull($page, 'The page was not saved.');
		self::assertSame(
			2,
			(int) $page['user_id'],
			'The core wrote the page in the name of a user that does not exist.'
		);
	}

	public function test_page_is_written_by_user_that_caller_names(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page(
			'NewPage',
			'the body of the new page',
			'The new page',
			'',
			false,
			0,
			0,
			0,
			'',
			false,
			'SecondUser'
		);

		$page = $this->page_row('NewPage');

		self::assertNotNull($page, 'The page was not saved.');
		self::assertSame(3, (int) $page['owner_id'], 'The core did not resolve the user that the caller names.');
		self::assertSame(3, (int) $page['user_id']);
	}

	public function test_page_without_a_title_takes_title_of_its_name(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('NewPage', 'the body of the new page');

		$page = $this->page_row('NewPage');

		self::assertNotNull($page, 'The page was not saved.');
		self::assertSame('New Page', $page['title']);
	}

	public function test_description_of_topic_of_forum_is_built(): void
	{
		$this->login_as('TestUser');

		$this->engine->forum = true;

		$this->engine->save_page('Forum/NewTopic', 'the body of the new topic', 'The new topic');

		$page = $this->page_row('Forum/NewTopic');

		self::assertNotNull($page, 'The topic was not saved.');
		self::assertSame(
			'the body of the new topic',
			$page['description'],
			'The core did not build the description of the topic.'
		);
	}

	public function test_page_without_a_description_has_no_description(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('NewPage', 'the body of the new page', 'The new page');

		$page = $this->page_row('NewPage');

		self::assertNotNull($page, 'The page was not saved.');
		self::assertSame('', $page['description']);
	}

	public function test_version_of_page_is_kept(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('TestPage', 'the new body of the page', 'Test Page');

		$page = $this->page_row('TestPage');

		self::assertSame(
			'the new body of the page',
			$page['body'],
			'The core did not save the body of the page.'
		);

		$revisions = $this->revisions($this->page_id('TestPage'));

		self::assertNotSame([], $revisions, 'The core did not keep the version of the page.');
		self::assertSame(
			'The body of the page Test Page.',
			$revisions[count($revisions) - 1]['body'],
			'The core did not keep the old body of the version.'
		);
	}

	public function test_page_of_user_is_created(): void
	{
		$this->login_as('TestUser');

		$this->engine->add_user_page('TestUser');

		$page = $this->page_row('Users/TestUser');

		self::assertNotNull($page, 'The core did not create the page of the user.');
		self::assertStringContainsString('TestUser', $page['body']);
	}

	/*
	 * The aliases of the groups
	 */

	public function test_alias_of_group_is_expanded(): void
	{
		$this->engine->db->aliases = [
			'Users'		=> 'TestUser\nSecondUser',
			'AllUsers'	=> 'Users\nTestUser',
		];

		$list = $this->engine->replace_aliases('AllUsers');

		self::assertStringContainsString('TestUser', $list);
		self::assertStringContainsString('SecondUser', $list);
	}

	public function test_group_that_holds_itself_is_not_expanded_for_ever(): void
	{
		$this->engine->db->aliases = [
			'Loop'		=> 'Loop\nTestUser',
		];

		$list = $this->engine->replace_aliases('Loop');

		self::assertStringContainsString('TestUser', $list);
		self::assertStringContainsString('Loop', $list);
	}

	/*
	 * The sizes of the files
	 */

	public function test_size_of_file_is_a_whole_number(): void
	{
		self::assertSame(
			'1.50' . NBSP . 'kB',
			$this->engine->factor_multiples(1500),
			'The core did not build the size of the file.'
		);
	}

	public function test_size_of_file_without_suffix_is_a_whole_number(): void
	{
		self::assertSame('1.50', $this->engine->factor_multiples(1500, 'decimal', true, false, false));
	}

	public function test_size_of_file_is_rounded(): void
	{
		self::assertSame(
			'1.5' . NBSP . 'kB',
			$this->engine->factor_multiples(1500, 'decimal', true, true),
			'The core did not round the size of the file.'
		);
	}

	public function test_size_that_is_not_a_number_has_no_factor(): void
	{
		// The size is not a number: the core has no factor for it, the
		// request must not end with an error.
		self::assertSame(0, $this->engine->multiples_factor('not a number'));
	}

	public function test_factor_of_size_is_known(): void
	{
		self::assertSame(1, $this->engine->multiples_factor(1500));
		self::assertSame(0, $this->engine->multiples_factor(999));
		self::assertSame(1, $this->engine->multiples_factor(1500, 'binary'));
	}

	public function test_difference_of_sizes_is_known(): void
	{
		self::assertSame(
			'<span class="diff-pos">+5</span>',
			$this->engine->delta_formatted(5)
		);
		self::assertSame(
			'<span class="diff-neg">-5</span>',
			$this->engine->delta_formatted(-5)
		);
		self::assertSame(
			'<span class="diff-zero">±0</span>',
			$this->engine->delta_formatted(0)
		);
	}

	/*
	 * The changes and the counters
	 *
	 * The core updates the counters of the pages and of their owners with
	 * the private helper update_counters_of_page(): the public methods
	 * remove_page() and restore_page() are the doors to it.
	 */

	public function test_pages_that_have_changed_are_known(): void
	{
		$changed = $this->engine->load_changed();

		self::assertIsArray($changed, 'The core did not list the pages that have changed.');
		self::assertNotSame([], $changed[0], 'The core did not list the pages that have changed.');
	}

	public function test_pages_that_have_changed_are_known_in_a_cluster(): void
	{
		$changed = $this->engine->load_changed(100, 'News');

		self::assertIsArray($changed, 'The core did not list the pages that have changed.');
		self::assertNotSame([], $changed[0], 'The core did not list the pages that have changed.');

		foreach ($changed[0] as $page) {
			self::assertStringStartsWith('News/', $page['tag']);
		}
	}

	public function test_pages_that_have_not_changed_are_known(): void
	{
		// The core answers with the list of the pages that have changed and
		// with the pagination, also when the list is empty.
		$changed = $this->engine->load_changed(100, '', '2000-01-01');

		self::assertIsArray($changed, 'The core did not answer with the list of the pages.');
		self::assertSame([], $changed[0], 'The core listed the pages that have not changed.');
	}

	public function test_pages_that_are_removed_are_known(): void
	{
		$deleted = $this->engine->load_deleted_pages();

		self::assertIsArray($deleted, 'The core did not list the pages that are removed.');
		self::assertNotSame([], $deleted[0], 'The core did not list the pages that are removed.');
	}

	public function test_counter_of_pages_of_user_is_known(): void
	{
		$this->engine->update_pages_count(3);

		$user = $this->user('SecondUser');

		self::assertSame(
			(int) $this->engine->count_pages(3),
			(int) $user['total_pages'],
			'The core did not count the pages of the user.'
		);
	}

	public function test_counter_of_pages_of_user_knows_about_new_page(): void
	{
		$this->login_as('SecondUser');

		$this->engine->save_page('PageOfSecondUser', 'the body of the new page', 'The new page');

		$user = $this->user('SecondUser');

		self::assertSame(
			(int) $this->engine->count_pages(3),
			(int) $user['total_pages'],
			'The core did not count the new page of the user.'
		);
	}

	public function test_counter_of_pages_of_user_knows_about_removed_page(): void
	{
		$this->login_as('TestUser');

		$this->engine->remove_page($this->page_id('TestPage'));

		$user = $this->user('TestUser');

		self::assertSame(
			(int) $this->engine->count_pages(2),
			(int) $user['total_pages'],
			'The core did not count the removed page of the user.'
		);
	}

	/*
	 * The feeds of the wiki
	 */

	public function test_feed_of_changes_is_written(): void
	{
		$this->engine->write_feeds(false, 0, 'TestPage');

		self::assertFileExists(
			XML_DIR . '/changes_mywikisite.xml',
			'The core did not write the feed of the changes.'
		);
	}

	public function test_feed_of_changes_is_not_written_when_wiki_is_muted(): void
	{
		$file = XML_DIR . '/changes_mywikisite.xml';

		if (file_exists($file)) {
			unlink($file);
		}

		$this->engine->write_feeds(true, 0, 'TestPage');

		self::assertFileDoesNotExist(
			$file,
			'The core wrote the feed of the changes although the wiki is muted.'
		);
	}

	public function test_feed_of_news_knows_page_that_has_been_saved(): void
	{
		$file = XML_DIR . '/news_mywikisite.xml';

		if (file_exists($file)) {
			unlink($file);
		}

		// The core saves a page that is not the page of the request: the
		// feed of the news knows the page that has been saved, not the page
		// of the request.
		$this->login_as('TestUser');

		$this->engine->save_page('News/2024/01/ThirdPost', 'the body of the third post', 'The third post');

		self::assertFileExists(
			$file,
			'The core did not write the feed of the news of the cluster of the page that has been saved.'
		);
	}
}
