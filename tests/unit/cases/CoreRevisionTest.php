<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The revisions and the history of a page in the core of the wiki.
 *
 * The core of the wiki (src/class/wacko.php) holds the methods that write,
 * read, count and remove the versions of a page. The handlers of the history
 * call them, the tests of the core call them directly.
 */
final class CoreRevisionTest extends CoreTestCase
{
	/*
	 * The list of the versions of a page
	 */

	public function test_versions_of_page_are_loaded(): void
	{
		[$revisions, ] = $this->engine->load_revisions($this->page_id('TestPage'));

		self::assertCount(3, $revisions, 'The page does not have its versions.');
		self::assertSame(0, (int) $revisions[0]['revision_id'], 'The current version of the page is not the first one.');
		self::assertSame(3, (int) $revisions[1]['revision_id']);
		self::assertSame(2, (int) $revisions[2]['revision_id']);
	}

	public function test_current_version_of_page_is_first_one(): void
	{
		[$revisions, ] = $this->engine->load_revisions($this->page_id('TestPage'));

		$page = $this->page_row('TestPage');

		self::assertSame(
			(int) ($page['version_id'] ?? 0),
			(int) $revisions[0]['version_id'],
			'The current version of the page is wrong.'
		);
		self::assertSame('TestPage', $revisions[0]['tag']);
		self::assertSame('Test Page', $revisions[0]['title']);
	}

	public function test_versions_of_other_pages_are_not_in_list(): void
	{
		[$revisions, ] = $this->engine->load_revisions($this->page_id('TestPage'));

		foreach ($revisions as $revision) {
			self::assertSame(
				$this->page_id('TestPage'),
				(int) $revision['page_id'],
				'The list holds a version of another page.'
			);
		}
	}

	public function test_versions_are_sorted_by_moment_of_their_change(): void
	{
		[$revisions, ] = $this->engine->load_revisions($this->page_id('TestPage'));

		$modified = array_column($revisions, 'modified');

		$sorted = $modified;
		rsort($sorted);

		self::assertSame($sorted, $modified, 'The versions are not sorted by the moment of their change.');
	}

	public function test_versions_of_page_that_has_no_version_are_current_one(): void
	{
		[$revisions, ] = $this->engine->load_revisions($this->page_id('LinkingPage'));

		self::assertCount(2, $revisions, 'The page does not have its versions.');
		self::assertSame(0, (int) $revisions[0]['revision_id']);
	}

	public function test_minor_edits_are_not_in_list_when_caller_asks_for_them(): void
	{
		$page_id = $this->page_id('TestPage');

		// The first version of the page is a minor edit.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'revision SET minor_edit = 1 ' .
			'WHERE revision_id = 2'
		);

		[$revisions, ] = $this->engine->load_revisions($page_id, false);

		foreach ($revisions as $revision) {
			self::assertSame(0, (int) $revision['minor_edit'], 'The list holds a minor edit.');
		}
	}

	public function test_deleted_versions_are_not_in_list(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'revision SET deleted = 1 ' .
			'WHERE revision_id = 3'
		);

		[$revisions, ] = $this->engine->load_revisions($page_id);

		foreach ($revisions as $revision) {
			self::assertSame(0, (int) $revision['deleted'], 'The list holds a deleted version.');
		}
	}

	public function test_deleted_versions_are_in_list_when_caller_asks_for_them(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'revision SET deleted = 1 ' .
			'WHERE revision_id = 3'
		);

		[$revisions, ] = $this->engine->load_revisions($page_id, true, true);

		$ids = array_map('intval', array_column($revisions, 'revision_id'));

		self::assertContains(3, $ids, 'The list does not hold the deleted version.');
	}

	public function test_list_of_versions_is_broken_into_pages(): void
	{
		// The second page of the list of the versions.
		$_GET['p'] = 2;

		[$revisions, $pagination] = $this->engine->load_revisions($this->page_id('TestPage'), true, false, 1);

		self::assertSame(1, (int) $pagination['offset'], 'The list of the versions is not broken into pages.');

		$ids = array_map('intval', array_column($revisions, 'revision_id'));

		self::assertSame([2], $ids, 'The list of the versions does not hold the right versions.');
	}

	/*
	 * The difference of the size of the versions
	 */

	public function test_difference_of_size_of_versions_is_known(): void
	{
		[$revisions, ] = $this->engine->load_revisions($this->page_id('TestPage'));

		$deltas = $this->engine->revision_deltas($revisions);

		// The page "TestPage" was changed twice: the first version holds 40
		// characters, the second one 41 and the current one 31.
		self::assertSame(40, $deltas[2], 'The difference of the size of the first version is wrong.');
		self::assertSame(1, $deltas[3], 'The difference of the size of the second version is wrong.');
		self::assertSame(-10, $deltas[0], 'The difference of the size of the current version is wrong.');
	}

	public function test_difference_of_size_of_versions_of_a_page_that_has_one_version_is_its_size(): void
	{
		[$revisions, ] = $this->engine->load_revisions($this->page_id('LinkingPage'));

		$deltas = $this->engine->revision_deltas($revisions);

		self::assertCount(2, $deltas, 'The list of the differences does not hold every version.');
		self::assertSame(0, $deltas[0], 'The difference of the size of the current version is wrong.');
		self::assertSame(
			strlen('The body of the page Linking Page.'),
			$deltas[(int) $revisions[1]['revision_id']],
			'The difference of the size of the first version is wrong.'
		);
	}

	/*
	 * The count of the versions
	 */

	public function test_number_of_versions_of_page_is_counted(): void
	{
		self::assertSame(
			2,
			$this->engine->count_revisions($this->page_id('TestPage')),
			'The versions of the page are not counted.'
		);
	}

	public function test_number_of_versions_of_user_is_counted(): void
	{
		// The user 2 has written the versions of nine pages, the page
		// "TestPage" has two versions.
		self::assertSame(
			10,
			$this->engine->count_revisions(null, 2),
			'The versions of the user are not counted.'
		);
	}

	public function test_deleted_versions_are_not_counted(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'revision SET deleted = 1 ' .
			'WHERE revision_id = 3'
		);

		self::assertSame(1, $this->engine->count_revisions($page_id), 'The deleted version is counted.');
		self::assertSame(2, $this->engine->count_revisions($page_id, null, true, true), 'The deleted version is not counted.');
	}

	/*
	 * The counters of the versions
	 */

	public function test_counter_of_versions_of_page_is_updated(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->update_revisions_count($page_id);

		self::assertSame(
			2,
			(int) ($this->page_row('TestPage')['revisions'] ?? 0),
			'The counter of the versions of the page is wrong.'
		);
	}

	public function test_counter_of_versions_of_user_is_updated(): void
	{
		$this->engine->update_revisions_count($this->page_id('TestPage'), 2);

		$user = $this->database->load_single(
			'SELECT total_revisions FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertSame(10, (int) ($user['total_revisions'] ?? 0), 'The counter of the versions of the user is wrong.');
	}

	public function test_counter_of_versions_of_author_is_updated_when_page_is_saved(): void
	{
		$this->login_as('SecondUser');

		// The version that the core stores belongs to the user that has
		// written the page before (TestUser), not to the user that changes
		// the page now (SecondUser).
		$this->engine->save_page('TestPage', 'the new body of the page', 'The new title');

		$author = $this->database->load_single(
			'SELECT total_revisions FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertSame(
			11,
			(int) ($author['total_revisions'] ?? 0),
			'The counter of the versions of the author of the page is wrong.'
		);
	}

	/*
	 * Removing a version
	 */

	public function test_version_is_removed(): void
	{
		$page_id = $this->page_id('TestPage');

		self::assertTrue($this->engine->remove_revision($page_id, 3));

		self::assertCount(2, $this->revisions($page_id), 'The version is still there.');
	}

	public function test_version_is_not_removed_without_page(): void
	{
		self::assertFalse($this->engine->remove_revision(0, 3));
	}

	public function test_version_that_does_not_exist_is_not_removed(): void
	{
		self::assertFalse($this->engine->remove_revision($this->page_id('TestPage'), 999));
	}

	public function test_removed_version_is_kept_when_wiki_keeps_deleted_pages(): void
	{
		$this->database->store_deleted_pages = 1;

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_revision($page_id, 3);

		$revisions = $this->revisions($page_id);

		self::assertCount(2, $revisions, 'The removed version is gone.');
		self::assertSame(1, (int) $revisions[1]['deleted'], 'The removed version is not marked as deleted.');
	}

	public function test_removed_version_is_gone_when_wiki_does_not_keep_it(): void
	{
		$this->database->store_deleted_pages = 0;

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_revision($page_id, 3);

		self::assertCount(1, $this->revisions($page_id), 'The removed version is still there.');
	}

	public function test_removed_version_is_not_in_list_of_versions(): void
	{
		$this->database->store_deleted_pages = 1;

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_revision($page_id, 3);

		[$revisions, ] = $this->engine->load_revisions($page_id);

		$ids = array_map('intval', array_column($revisions, 'revision_id'));

		self::assertNotContains(3, $ids, 'The list of the versions holds the removed version.');
	}

	public function test_counter_of_versions_of_page_is_updated_when_a_version_is_removed(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->remove_revision($page_id, 3);

		self::assertSame(
			1,
			(int) ($this->page_row('TestPage')['revisions'] ?? 0),
			'The counter of the versions of the page is wrong.'
		);
	}

	/*
	 * Removing all the versions of a page
	 */

	public function test_versions_of_page_are_removed(): void
	{
		$page_id = $this->page_id('TestPage');

		self::assertTrue($this->engine->remove_revisions('TestPage'));

		foreach ($this->revisions($page_id) as $revision) {
			self::assertSame(1, (int) $revision['deleted'], 'The version is not marked as deleted.');
		}
	}

	public function test_versions_of_page_are_gone_when_wiki_does_not_keep_them(): void
	{
		$this->database->store_deleted_pages = 0;

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_revisions('TestPage');

		self::assertSame([], $this->revisions($page_id), 'The versions of the page are still there.');
	}

	public function test_versions_are_not_removed_without_name_of_page(): void
	{
		self::assertFalse($this->engine->remove_revisions(''));
	}

	public function test_versions_of_pages_of_cluster_are_removed(): void
	{
		$this->engine->remove_revisions('TestPage', true);

		foreach ($this->revisions($this->page_id('TestPage')) as $revision) {
			self::assertSame(1, (int) $revision['deleted'], 'The version of the page is not marked as deleted.');
		}

		foreach ($this->revisions($this->page_id('TestPage/SubPage')) as $revision) {
			self::assertSame(1, (int) $revision['deleted'], 'The version of the page of the cluster is not marked as deleted.');
		}
	}

	public function test_versions_of_other_pages_of_cluster_are_kept(): void
	{
		$this->engine->remove_revisions('TestPage');

		self::assertNotSame(
			[],
			$this->revisions($this->page_id('TestPage/SubPage')),
			'The versions of the page of the cluster are gone.'
		);
	}

	public function test_counter_of_versions_of_page_is_updated_when_they_are_removed(): void
	{
		$this->engine->remove_revisions('TestPage');

		self::assertSame(
			0,
			(int) ($this->page_row('TestPage')['revisions'] ?? -1),
			'The counter of the versions of the page is wrong.'
		);
	}

	/*
	 * Restoring a version
	 */

	public function test_removed_version_is_restored(): void
	{
		$this->database->store_deleted_pages = 1;

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_revision($page_id, 3);

		self::assertTrue($this->engine->restore_revision($page_id, 3));

		$revisions = $this->revisions($page_id);

		self::assertSame(0, (int) $revisions[1]['deleted'], 'The restored version is still marked as deleted.');
	}

	public function test_version_is_not_restored_without_page(): void
	{
		self::assertFalse($this->engine->restore_revision(0, 3));
	}

	public function test_version_that_does_not_exist_is_not_restored(): void
	{
		self::assertFalse($this->engine->restore_revision($this->page_id('TestPage'), 999));
	}

	public function test_restored_version_is_in_list_of_versions_again(): void
	{
		$this->database->store_deleted_pages = 1;

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_revision($page_id, 3);
		$this->engine->restore_revision($page_id, 3);

		[$revisions, ] = $this->engine->load_revisions($page_id);

		$ids = array_map('intval', array_column($revisions, 'revision_id'));

		self::assertContains(3, $ids, 'The list of the versions does not hold the restored version.');
	}

	public function test_counter_of_versions_of_page_is_updated_when_a_version_is_restored(): void
	{
		$this->database->store_deleted_pages = 1;

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_revision($page_id, 3);

		self::assertSame(
			1,
			(int) ($this->page_row('TestPage')['revisions'] ?? 0),
			'The counter of the versions of the page is wrong.'
		);

		$this->engine->restore_revision($page_id, 3);

		self::assertSame(
			2,
			(int) ($this->page_row('TestPage')['revisions'] ?? 0),
			'The counter of the versions of the page is wrong.'
		);
	}

	/*
	 * The list of the deleted versions
	 */

	public function test_removed_versions_are_in_list_of_deleted_versions(): void
	{
		$this->database->store_deleted_pages = 1;

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_revision($page_id, 3);

		[$deleted, ] = $this->engine->load_deleted_revisions(50, false);

		$ids = array_map('intval', array_column($deleted, 'revision_id'));

		self::assertContains(3, $ids, 'The list of the deleted versions does not hold the removed version.');
	}

	public function test_list_of_deleted_versions_is_empty_when_there_is_no_removed_version(): void
	{
		[$deleted, ] = $this->engine->load_deleted_revisions(50, false);

		self::assertSame([], $deleted, 'The list of the deleted versions is not empty.');
	}

	/*
	 * Reading an old version of a page
	 */

	public function test_old_version_of_page_is_read(): void
	{
		$page = $this->engine->load_page('TestPage', 0, 2);

		self::assertNotNull($page, 'The old version of the page is not there.');
		self::assertSame('The first version of the page Test Page.', $page['body']);
		self::assertSame(1, (int) $page['version_id']);
	}

	public function test_removed_version_is_not_read(): void
	{
		$this->database->store_deleted_pages = 1;

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_revision($page_id, 3);

		self::assertNull($this->engine->load_page('TestPage', 0, 3), 'The removed version of the page is there.');
	}

	public function test_version_that_does_not_exist_is_not_read(): void
	{
		self::assertNull($this->engine->load_page('TestPage', 0, 999), 'The version of the page is there.');
	}

	public function test_page_is_still_there_after_a_version_that_does_not_exist_was_asked_for(): void
	{
		self::assertNull($this->engine->load_page('TestPage', 0, 999), 'The version of the page is there.');

		self::assertNotNull(
			$this->engine->load_page('TestPage'),
			'The core forgot the page because its version does not exist.'
		);
	}

	public function test_removed_version_is_read_when_caller_asks_for_it(): void
	{
		$this->database->store_deleted_pages = 1;

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_revision($page_id, 3);

		$page = $this->engine->load_page('TestPage', 0, 3, LOAD_NOCACHE, LOAD_ALL, true);

		self::assertNotNull($page, 'The removed version of the page is not there.');
		self::assertSame(1, (int) $page['deleted']);
	}
}
