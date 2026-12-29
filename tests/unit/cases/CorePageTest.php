<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The life of a page in the core of the wiki.
 *
 * The core of the wiki (src/class/wacko.php) holds the methods that write,
 * read, rename and remove a page. The handlers of the pages call them, the
 * tests of the core call them directly.
 */
final class CorePageTest extends CoreTestCase
{
	/*
	 * Reading a page
	 */

	public function test_page_of_wiki_is_loaded_by_its_name(): void
	{
		$page = $this->engine->load_page('TestPage');

		self::assertNotNull($page, 'The fixture wiki has no page TestPage.');
		self::assertSame('TestPage', $page['tag']);
		self::assertSame('Test Page', $page['title']);
		self::assertSame('The body of the page Test Page.', $page['body']);
	}

	public function test_page_of_wiki_is_loaded_by_its_id(): void
	{
		$page = $this->engine->load_page('', $this->page_id('TestPage'));

		self::assertNotNull($page, 'The fixture wiki has no page TestPage.');
		self::assertSame('TestPage', $page['tag']);
	}

	public function test_page_that_does_not_exist_is_not_loaded(): void
	{
		self::assertNull($this->engine->load_page('NoSuchPage'));
	}

	public function test_deleted_page_is_not_loaded(): void
	{
		self::assertNull($this->engine->load_page('DeletedPage'));
	}

	public function test_deleted_page_is_loaded_when_caller_asks_for_it(): void
	{
		$page = $this->engine->load_page('DeletedPage', 0, null, LOAD_CACHE, LOAD_ALL, true);

		self::assertNotNull($page, 'The fixture wiki has no deleted page.');
		self::assertSame(1, (int) $page['deleted']);
	}

	public function test_old_version_of_page_is_loaded(): void
	{
		$revisions = $this->revisions($this->page_id('TestPage'));

		self::assertNotEmpty($revisions, 'The fixture wiki has no version of TestPage.');

		$page = $this->engine->load_page('TestPage', 0, (int) $revisions[0]['revision_id']);

		self::assertNotNull($page, 'The version of the page is not there.');
		self::assertSame($revisions[0]['body'], $page['body']);
	}

	public function test_metadata_of_page_is_loaded_without_its_body(): void
	{
		$page = $this->engine->load_page('TestPage', 0, null, LOAD_CACHE, LOAD_META);

		self::assertNotNull($page, 'The fixture wiki has no page TestPage.');
		self::assertSame('TestPage', $page['tag']);
		self::assertArrayNotHasKey('body', $page);
	}

	public function test_depth_of_page_of_request_is_number_of_parts_of_its_name(): void
	{
		$page = $this->engine->load_page('TestPage/SubPage');

		self::assertNotNull($page, 'The fixture wiki has no page TestPage/SubPage.');

		$this->engine->set_page($page);

		self::assertSame(2, $this->engine->get_page_depth(''), 'The depth of the page is wrong.');
	}

	/*
	 * Writing a page
	 */

	public function test_new_page_is_saved(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('NewPage', 'the body of the new page', 'The new page');

		$page = $this->page_row('NewPage');

		self::assertNotNull($page, 'The page was not saved.');
		self::assertSame('The new page', $page['title']);
		self::assertSame('the body of the new page', $page['body']);
		self::assertSame(2, (int) $page['owner_id']);
		self::assertSame(2, (int) $page['user_id']);
		self::assertSame(0, (int) $page['deleted']);
	}

	public function test_new_page_without_a_title_takes_title_of_its_name(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('NewPage', 'the body of the new page');

		$page = $this->page_row('NewPage');

		self::assertNotNull($page, 'The page was not saved.');
		self::assertSame('New Page', $page['title']);
	}

	public function test_body_of_new_page_is_compiled(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('NewPage', 'the body of the new page', 'The new page');

		$page = $this->page_row('NewPage');

		self::assertNotNull($page, 'The page was not saved.');
		self::assertStringContainsString('the body of the new page', (string) $page['body_r']);
	}

	public function test_new_page_gets_rights_of_wiki(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('NewPage', 'the body of the new page', 'The new page');

		self::assertEquals(
			['read' => '*', 'write' => '$', 'comment' => '$', 'create' => '$', 'upload' => 'Admins'],
			$this->rights_of('NewPage'),
			'The new page does not have the rights of the wiki.'
		);
	}

	public function test_new_page_of_a_cluster_gets_rights_of_root_of_cluster(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('TestPage/NewSubPage', 'the body of the new page', 'The new page');

		// The page TestPage may not upload a file, the rights of the wiki
		// would allow it.
		self::assertEquals(
			['read' => '*', 'write' => '$', 'comment' => '$', 'create' => '$', 'upload' => ''],
			$this->rights_of('TestPage/NewSubPage'),
			'The new page does not have the rights of the root of its cluster.'
		);
	}

	public function test_new_page_is_written_into_log(): void
	{
		$this->database->log_level = 4;

		$this->login_as('TestUser');

		$this->engine->save_page('NewPage', 'the body of the new page', 'The new page');

		$messages = array_column($this->log(), 'message');

		self::assertNotEmpty($messages, 'The log of the wiki is empty.');
		self::assertStringContainsString('NewPage', (string) $messages[count($messages) - 1]);
	}

	/**
	 * The journal of the wiki answers whether the event was written.
	 */
	public function test_journal_answers_whether_event_was_written(): void
	{
		// The wiki of the fixture does not write the journal (the level of
		// the log is zero), the test switches it on.
		$this->engine->db->log_level = 4;

		$before = count($this->log());

		$written = $this->engine->log(4, 'An event of the test.');

		self::assertTrue($written, 'The journal of the wiki does not answer that the event was written.');
		self::assertCount(
			$before + 1,
			$this->log(),
			'The journal of the wiki does not hold the event that it says it has written.'
		);
	}

	/**
	 * The journal of the wiki does not write an event that the level of the
	 * site does not hold.
	 */
	public function test_journal_does_not_write_an_event_that_level_of_site_does_not_hold(): void
	{
		$this->engine->db->log_level = 4;

		$before = count($this->log());

		$written = $this->engine->log(5, 'An event that the level of the site does not hold.');

		self::assertFalse($written, 'The journal of the wiki writes an event that the level of the site does not hold.');
		self::assertCount(
			$before,
			$this->log(),
			'The journal of the wiki holds an event that the level of the site does not hold.'
		);
	}

	public function test_page_is_not_saved_when_visitor_may_not_create_it_in_cluster_of_its_name(): void
	{
		// The page of the request is a topic of a forum: its author may
		// write it. The topic does not allow anybody to create a page
		// below it.
		$this->login_as('TestUser');

		$this->engine->page = $this->page_row('Forum/Topic');
		$this->engine->tag = 'Forum/Topic';

		$result = $this->engine->save_page(
			'Forum/Topic/SubTopic',
			'the body of the new page',
			'The new page'
		);

		self::assertNull($result, 'The page was saved without the right to create it.');
		self::assertNull(
			$this->page_row('Forum/Topic/SubTopic'),
			'The page was saved without the right to create it.'
		);
	}

	public function test_page_is_not_saved_without_right_to_create_it(): void
	{
		// The visitor is not logged in: only the registered users may
		// create a page.
		$result = $this->engine->save_page('NewPage', 'the body of the new page', 'The new page');

		self::assertNull($result, 'The page was saved without the right to create it.');
		self::assertNull($this->page_row('NewPage'), 'The page was saved without the right to create it.');
	}

	public function test_page_that_core_has_just_created_is_loaded(): void
	{
		$this->login_as('TestUser');

		// The core remembers that the page did not exist.
		self::assertNull($this->engine->load_page('NewPage'));

		$this->engine->save_page('NewPage', 'the body of the new page', 'The new page');

		self::assertNotNull($this->engine->load_page('NewPage'), 'The page that was just created is not there.');
	}

	/*
	 * Changing a page
	 */

	public function test_saved_page_is_changed(): void
	{
		$this->login_as('TestUser');

		$before = (int) ($this->page_row('TestPage')['version_id'] ?? 0);

		$this->engine->save_page('TestPage', 'the new body of the page', 'The new title');

		$page = $this->page_row('TestPage');

		self::assertNotNull($page, 'The page is not there any more.');
		self::assertSame('the new body of the page', $page['body']);
		self::assertSame('The new title', $page['title']);
		self::assertSame($before + 1, (int) $page['version_id'], 'The page does not have a new version.');
	}

	public function test_old_version_of_page_is_stored_when_page_is_saved(): void
	{
		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage');

		$before = count($this->revisions($page_id));

		$this->engine->save_page('TestPage', 'the new body of the page', 'The new title');

		$revisions = $this->revisions($page_id);

		self::assertCount($before + 1, $revisions, 'The old version of the page is not there.');
		self::assertSame('The body of the page Test Page.', $revisions[count($revisions) - 1]['body']);
	}

	public function test_page_is_not_changed_when_body_is_same(): void
	{
		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage');

		$before = count($this->revisions($page_id));
		$version = (int) ($this->page_row('TestPage')['version_id'] ?? 0);

		$this->engine->save_page('TestPage', 'The body of the page Test Page.', 'Test Page');

		self::assertCount($before, $this->revisions($page_id), 'The page has a new version although nothing changed.');
		self::assertSame(
			$version,
			(int) ($this->page_row('TestPage')['version_id'] ?? 0),
			'The page has a new version although nothing changed.'
		);
	}

	public function test_owner_of_page_is_kept_when_another_user_saves_it(): void
	{
		$this->login_as('SecondUser');

		$this->engine->save_page('TestPage', 'the new body of the page', 'The new title');

		$page = $this->page_row('TestPage');

		self::assertNotNull($page, 'The page is not there any more.');
		self::assertSame(2, (int) $page['owner_id'], 'The owner of the page has changed.');
		self::assertSame(3, (int) $page['user_id'], 'The user of the page has not changed.');
	}

	public function test_page_is_loaded_with_its_new_body_after_save(): void
	{
		$this->login_as('TestUser');

		// The core knows the page: it keeps it in its cache.
		self::assertNotNull($this->engine->load_page('TestPage'));

		// The save without the notification of the watchers: the
		// notification reads the page again and would hide the copy that
		// the core has cached.
		$this->engine->save_page(
			'TestPage',
			'the new body of the page',
			'The new title',
			'',
			false,
			0,
			0,
			0,
			'',
			true
		);

		$page = $this->engine->load_page('TestPage');

		self::assertNotNull($page, 'The page is not there any more.');
		self::assertSame('the new body of the page', $page['body'], 'The core serves the old body of the page.');
	}

	public function test_core_does_not_send_visitor_away_when_it_saves_a_page(): void
	{
		$this->login_as('TestUser');

		// The core saves the page outside of the request of a page: the
		// notification of the watchers must not send the visitor away.
		$result = $this->engine->save_page('TestPage', 'the new body of the page', 'The new title');

		self::assertIsString($result, 'The core did not save the page.');
		self::assertStringContainsString('the new body of the page', $result);
	}

	public function test_cache_of_saved_page_is_invalidated(): void
	{
		$this->database->cache = 1;

		$this->login_as('TestUser');

		$this->engine->save_page('TestPage', 'the new body of the page', 'The new title');

		self::assertContains(
			'TestPage',
			$this->http->invalidated_pages,
			'The cache of the saved page has not been invalidated.'
		);
	}

	/*
	 * Renaming a page
	 */

	public function test_page_is_renamed(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->rename_page('TestPage', 'RenamedPage');

		self::assertNull($this->page_row('TestPage'), 'The page has its old name.');
		self::assertNotNull($this->page_row('RenamedPage'), 'The page does not have its new name.');
		self::assertSame($page_id, $this->page_id('RenamedPage'));
	}

	public function test_versions_of_renamed_page_are_renamed_too(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->rename_page('TestPage', 'RenamedPage');

		foreach ($this->revisions($page_id) as $revision) {
			self::assertSame('RenamedPage', $revision['tag']);
		}
	}

	public function test_renamed_page_knows_its_parent(): void
	{
		$this->engine->rename_page('TestPage/SubPage', 'TestPage/RenamedSubPage');

		$page = $this->page_row('TestPage/RenamedSubPage');

		self::assertNotNull($page, 'The page does not have its new name.');
		self::assertSame($this->page_id('TestPage'), (int) $page['parent_id']);
		self::assertSame(2, (int) $page['depth']);
	}

	public function test_old_name_of_renamed_page_is_gone(): void
	{
		// The core remembers the old name of the page.
		$page_id = $this->engine->get_page_id('TestPage');

		$this->engine->rename_page('TestPage', 'RenamedPage');

		self::assertSame(0, $this->engine->get_page_id('TestPage'), 'The old name of the page is still known.');
		self::assertSame($page_id, $this->engine->get_page_id('RenamedPage'));
	}

	/*
	 * Removing a page
	 */

	public function test_removed_page_is_marked_as_deleted(): void
	{
		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage');

		self::assertTrue($this->engine->remove_page($page_id));

		$page = $this->page_row('TestPage');

		self::assertNotNull($page, 'The page is gone.');
		self::assertSame(1, (int) $page['deleted']);
	}

	public function test_removed_page_is_not_loaded_any_more(): void
	{
		$this->login_as('TestUser');

		$this->engine->remove_page($this->page_id('TestPage'));

		self::assertNull($this->engine->load_page('TestPage'), 'The core serves the removed page.');
	}

	public function test_removed_page_is_kept_in_versions(): void
	{
		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage');

		$before = count($this->revisions($page_id));

		$this->engine->remove_page($page_id);

		self::assertCount($before + 1, $this->revisions($page_id), 'The removed page is not in the versions.');
	}

	public function test_removed_page_is_gone_when_wiki_does_not_keep_it(): void
	{
		$this->database->store_deleted_pages = 0;

		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage');

		self::assertTrue($this->engine->remove_page($page_id));

		self::assertNull($this->page_row('TestPage'), 'The page is still there.');
		self::assertSame([], $this->revisions($page_id), 'The versions of the page are still there.');
	}

	public function test_watches_of_a_page_that_is_gone_are_deleted(): void
	{
		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage');

		// The visitor watches the page: the watch is a row of the database.
		$this->engine->set_watch(2, $page_id);

		self::assertNotNull(
			$this->watch_of($page_id),
			'The watch of the visitor is missing.'
		);

		// The page is gone for good: a watch of a page that does not exist
		// any more is a watch of nothing.
		$this->engine->remove_page($page_id, true);

		self::assertNull(
			$this->watch_of($page_id),
			'The watch of the page that is gone is still there.'
		);
	}

	/*
	 * Restoring a page
	 */

	public function test_restored_page_is_loaded_again(): void
	{
		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_page($page_id);

		// The core remembers that the page did not exist.
		self::assertNull($this->engine->load_page('TestPage'));

		self::assertTrue($this->engine->restore_page($page_id));

		self::assertNotNull($this->engine->load_page('TestPage'), 'The page is not there any more.');
	}

	/*
	 * Cloning a page
	 */

	public function test_page_is_cloned(): void
	{
		$this->login_as('TestUser');

		$this->engine->clone_page('TestPage', 'ClonedPage');

		$page = $this->page_row('ClonedPage');

		self::assertNotNull($page, 'The page was not cloned.');
		self::assertSame('The body of the page Test Page.', $page['body']);
		self::assertSame('Test Page', $page['title']);
	}

	public function test_cloned_page_is_a_new_page(): void
	{
		$this->login_as('TestUser');

		$this->engine->clone_page('TestPage', 'ClonedPage');

		self::assertNotSame($this->page_id('TestPage'), $this->page_id('ClonedPage'));
		self::assertSame(2, (int) ($this->page_row('ClonedPage')['owner_id'] ?? 0));
	}

	/*
	 * The helpers of the tests
	 */

	/**
	 * The watch of the page with the given id.
	 *
	 * @param int $page_id The id of the page.
	 *
	 * @return array<string, mixed>|null The row of the watch, null when the
	 *									page is not watched any more.
	 */
	private function watch_of(int $page_id): ?array
	{
		return $this->database->load_single(
			'SELECT watch_id FROM ' . $this->database->table_prefix . 'watch ' .
			'WHERE page_id = ' . (int) $page_id
		);
	}
}
