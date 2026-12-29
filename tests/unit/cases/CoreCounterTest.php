<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the statistics and the counters.
 *
 * The core counts the pages, the versions, the comments and the files of the
 * wiki and of the users. The counters of the rows of the wiki must agree with
 * the numbers that the core counts.
 *
 * The core owns the counters: the handlers and the modules of the
 * administration do not count, they tell the core what has changed and the
 * core counts again.
 */
final class CoreCounterTest extends CoreTestCase
{
	/**
	 * A counter of a user of the fixture wiki.
	 *
	 * @param string $name The name of the user.
	 * @param string $counter The name of the counter.
	 */
	private function counter(string $name, string $counter): int
	{
		$user = $this->database->load_single(
			'SELECT ' . $counter . ' FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_name = ' . $this->database->q($name) . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($user, 'The fixture wiki has no user: ' . $name);

		return (int) ($user[$counter] ?? -1);
	}

	/*
	 * The numbers of the wiki
	 */

	public function test_number_of_pages_of_wiki_is_counted(): void
	{
		// The wiki of the fixture holds fifteen pages: two of them are
		// comments and one of them has been removed.
		self::assertSame(12, $this->engine->count_pages());
	}

	public function test_number_of_pages_of_user_is_counted(): void
	{
		// The user 2 owns six pages of the wiki: the page that has been
		// removed and the comments are not counted.
		self::assertSame(6, $this->engine->count_pages(2));
	}

	public function test_removed_pages_are_not_counted(): void
	{
		self::assertSame(7, $this->engine->count_pages(2, true));
	}

	public function test_number_of_versions_of_page_is_counted(): void
	{
		self::assertSame(2, $this->engine->count_revisions($this->page_id('TestPage')));
		self::assertSame(1, $this->engine->count_revisions($this->page_id('TestPage/SubPage')));
	}

	public function test_number_of_versions_of_user_is_counted(): void
	{
		// The user 2 has written ten versions of the wiki: the versions of
		// the comments and of the removed page belong to it too.
		self::assertSame(10, $this->engine->count_revisions(null, 2));
	}

	public function test_number_of_comments_of_page_is_counted(): void
	{
		self::assertSame(1, $this->engine->count_comments($this->page_id('TestPage')));
		self::assertSame(1, $this->engine->count_comments($this->page_id('TestPage/SubPage')));
		self::assertSame(0, $this->engine->count_comments($this->page_id('LinkingPage')));
	}

	public function test_number_of_comments_of_user_is_counted(): void
	{
		// The user 2 has written the two comments of the fixture.
		self::assertSame(2, $this->engine->count_comments(null, 2));
	}

	public function test_number_of_files_of_page_is_counted(): void
	{
		self::assertSame(1, $this->engine->count_files($this->page_id('TestPage')));
		self::assertSame(0, $this->engine->count_files($this->page_id('TestPage/SubPage')));
	}

	public function test_number_of_files_of_user_is_counted(): void
	{
		self::assertSame(1, $this->engine->count_files(null, 2));
	}

	/*
	 * The counters of the pages
	 */

	public function test_counter_of_versions_of_page_is_updated(): void
	{
		$page_id = $this->page_id('TestPage/SubPage');

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET revisions = 0 ' .
			'WHERE page_id = ' . $page_id
		);

		$this->engine->update_revisions_count($page_id);

		$page = $this->page_row('TestPage/SubPage');

		self::assertSame(1, (int) ($page['revisions'] ?? -1), 'The counter of the versions of the page is wrong.');
	}

	public function test_counter_of_comments_of_page_is_updated(): void
	{
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET comments = 0 ' .
			'WHERE page_id = ' . $this->page_id('TestPage')
		);

		$this->engine->update_comments_count($this->page_id('TestPage'), 0);

		$page = $this->page_row('TestPage');

		self::assertSame(1, (int) ($page['comments'] ?? -1), 'The counter of the comments of the page is wrong.');
	}

	public function test_counter_of_files_of_page_is_updated(): void
	{
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET files = 0 ' .
			'WHERE page_id = ' . $this->page_id('TestPage')
		);

		$this->engine->update_files_count($this->page_id('TestPage'), 0);

		$page = $this->page_row('TestPage');

		self::assertSame(1, (int) ($page['files'] ?? -1), 'The counter of the files of the page is wrong.');
	}

	/*
	 * The counters of the users
	 */

	public function test_counter_of_pages_of_user_is_updated_when_page_is_created(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('NewPage', 'the body of the new page', 'The new page');

		self::assertSame(7, $this->counter('TestUser', 'total_pages'), 'The counter of the pages of the user is wrong.');
	}

	public function test_counter_of_pages_of_user_is_updated_when_page_is_removed(): void
	{
		$this->login_as('TestUser');

		// The counter of the fixture is not the number of the pages of
		// the user: the core must set it when it removes a page.
		$this->engine->remove_page($this->page_id('TestPage'));

		self::assertSame(5, $this->counter('TestUser', 'total_pages'), 'The counter of the pages of the user is wrong.');
	}

	public function test_counter_of_pages_of_user_is_updated_when_page_is_restored(): void
	{
		$this->login_as('TestUser');

		$this->engine->remove_page($this->page_id('TestPage'));
		$this->engine->restore_page($this->page_id('TestPage'));

		self::assertSame(6, $this->counter('TestUser', 'total_pages'), 'The counter of the pages of the user is wrong.');
	}

	public function test_counter_of_pages_of_old_owner_is_updated_when_owner_changes(): void
	{
		$this->login_as('TestUser');

		$this->engine->set_page_owner($this->page_id('TestPage'), 3);

		self::assertSame(5, $this->counter('TestUser', 'total_pages'), 'The counter of the pages of the old owner is wrong.');
		self::assertSame(3, $this->counter('SecondUser', 'total_pages'), 'The counter of the pages of the new owner is wrong.');
	}

	public function test_counter_of_pages_of_user_is_updated_when_cluster_is_removed(): void
	{
		$this->login_as('TestUser');

		// The pages of the cluster are removed one after the other, the
		// counter of the owner must know about every page that is gone.
		foreach ($this->database->load_all(
			'SELECT page_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('TestPage') . ' ' .
				'OR tag LIKE ' . $this->database->q('TestPage/%') . ' '
		) as $page) {
			$this->engine->remove_page((int) $page['page_id']);
		}

		self::assertSame(4, $this->counter('TestUser', 'total_pages'), 'The counter of the pages of the user is wrong.');
	}

	public function test_counter_of_comments_of_user_is_updated_when_comment_is_created(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('Comment3', 'The text of the new comment.', 'The title of the new comment.', '', false, 0, 2);

		self::assertSame(3, $this->counter('TestUser', 'total_comments'), 'The counter of the comments of the user is wrong.');
	}

	public function test_counter_of_comments_of_user_is_updated_when_comment_is_removed(): void
	{
		$this->login_as('TestUser');

		$this->engine->remove_page($this->page_id('Comment1'));

		self::assertSame(1, $this->counter('TestUser', 'total_comments'), 'The counter of the comments of the user is wrong.');
	}

	public function test_counter_of_versions_of_user_is_updated_when_version_is_saved(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('TestPage', 'the new body of the page', 'The new title');

		$page = $this->page_row('TestPage');

		self::assertSame(3, (int) ($page['revisions'] ?? -1), 'The counter of the versions of the page is wrong.');
		self::assertSame(11, $this->counter('TestUser', 'total_revisions'), 'The counter of the versions of the user is wrong.');
	}

	public function test_counter_of_versions_of_user_is_updated_when_version_is_removed(): void
	{
		$this->login_as('TestUser');

		// The second version of the page belongs to the user 2.
		$this->engine->remove_revision($this->page_id('TestPage'), 2);

		$page = $this->page_row('TestPage');

		self::assertSame(1, (int) ($page['revisions'] ?? -1), 'The counter of the versions of the page is wrong.');
		self::assertSame(9, $this->counter('TestUser', 'total_revisions'), 'The counter of the versions of the user is wrong.');
	}

	public function test_counter_of_files_of_user_is_updated_when_file_is_saved(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_file([
			'page_id'			=> 2,
			'user_id'			=> 2,
			'file_name'			=> 'other.png',
			'file_lang'			=> 'en',
			'file_description'	=> 'Another photo of the test',
			'file_size'			=> 2048,
			'file_ext'			=> 'png',
			'mime_type'			=> 'image/png',
			'file_hash'			=> '1234567890abcdef1234567890abcdef12345678',
		]);

		$page = $this->page_row('TestPage');

		self::assertSame(2, (int) ($page['files'] ?? -1), 'The counter of the files of the page is wrong.');
		self::assertSame(2, $this->counter('TestUser', 'total_uploads'), 'The counter of the files of the user is wrong.');
	}

	public function test_counter_of_files_of_user_is_updated_when_file_is_removed(): void
	{
		$this->login_as('TestUser');

		$this->engine->remove_file(1);

		$page = $this->page_row('TestPage');

		self::assertSame(0, (int) ($page['files'] ?? -1), 'The counter of the files of the page is wrong.');
		self::assertSame(0, $this->counter('TestUser', 'total_uploads'), 'The counter of the files of the user is wrong.');
	}

	/*
	 * The counters of the rows that the core destroys
	 */

	public function test_counter_of_pages_of_user_is_updated_when_page_is_destroyed(): void
	{
		$this->login_as('TestUser');

		// The page is not kept: the rows of the page and of its versions
		// are gone, the counters must know about it.
		$this->engine->remove_page($this->page_id('TestPage'), true);

		self::assertSame(5, $this->counter('TestUser', 'total_pages'), 'The counter of the pages of the user is wrong.');
		self::assertSame(8, $this->counter('TestUser', 'total_revisions'), 'The counter of the versions of the user is wrong.');
	}

	public function test_core_does_not_break_when_it_destroys_no_page(): void
	{
		$this->engine->delete_pages([]);

		self::assertSame(12, $this->engine->count_pages(), 'The core counted the pages of the wiki wrong.');
	}
}
