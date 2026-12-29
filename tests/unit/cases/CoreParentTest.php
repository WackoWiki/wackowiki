<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The relation between a page and its parent in the core of the wiki.
 *
 * The parent of a page is the page whose name is the name of the page
 * without its last part. The core stores that relation in the rows of the
 * pages (the column `parent_id`) and the depth of a page is the number of
 * the parts of its name (the column `depth`). The tree of the wiki reads
 * both of them from there.
 *
 * The helpers that the core keeps to itself (`pages_of_cluster()` and
 * `parent_id_of_name()`) are reached through the public methods
 * `inconsistent_parents()` and `set_page_parents()`: the tests below call
 * them the way the panels of the administration call them.
 */
final class CoreParentTest extends CoreTestCase
{
	/*
	 * The parent of a page that is created
	 */

	public function test_parent_of_a_new_page_is_page_that_holds_its_name(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('TestPage/NewChild', 'The body of the new child.');

		$page = $this->page_row('TestPage/NewChild');

		self::assertNotNull($page, 'The page was not saved.');
		self::assertSame(
			$this->page_id('TestPage'),
			(int) $page['parent_id'],
			'The new page does not know its parent.'
		);
		self::assertSame(2, (int) $page['depth'], 'The depth of the new page is wrong.');
	}

	public function test_child_of_a_page_that_is_created_later_knows_its_parent(): void
	{
		$this->login_as('TestUser');

		// The child comes first: its parent does not exist yet.
		$this->engine->save_page('Late/Child', 'The body of the child.');

		$child = $this->page_row('Late/Child');

		self::assertNotNull($child, 'The page was not saved.');
		self::assertSame(0, (int) $child['parent_id'], 'The child of a page that does not exist has a parent.');

		// The parent comes later.
		$this->engine->save_page('Late', 'The body of the parent.');

		$child = $this->page_row('Late/Child');

		self::assertSame(
			$this->page_id('Late'),
			(int) $child['parent_id'],
			'The child does not know the parent that was created later.'
		);
	}

	public function test_grandchild_of_a_page_that_is_created_later_knows_its_parent(): void
	{
		$this->login_as('TestUser');

		// The grandchild comes first: its parent does not exist yet.
		$this->engine->save_page('Late/Child/GrandChild', 'The body of the grandchild.');

		$this->engine->save_page('Late/Child', 'The body of the child.');

		$grandchild = $this->page_row('Late/Child/GrandChild');

		self::assertSame(
			$this->page_id('Late/Child'),
			(int) $grandchild['parent_id'],
			'The grandchild does not know the parent that was created later.'
		);
	}

	/*
	 * The parent of a page that is renamed
	 */

	public function test_renamed_page_knows_its_parent(): void
	{
		$this->login_as('TestUser');

		$this->engine->rename_page('TestPage/SubPage', 'TestPage/RenamedSubPage');

		$page = $this->page_row('TestPage/RenamedSubPage');

		self::assertNotNull($page, 'The page does not have its new name.');
		self::assertSame($this->page_id('TestPage'), (int) $page['parent_id']);
	}

	public function test_pages_of_a_renamed_cluster_know_their_parents(): void
	{
		$this->login_as('TestUser');

		// The pages of a cluster are renamed one after the other: the child
		// is renamed before its parent, the parent of the child does not
		// exist under its new name yet.
		$this->engine->rename_page('TestPage/SubPage', 'NewRoot/SubPage');

		$child = $this->page_row('NewRoot/SubPage');

		self::assertSame(
			0,
			(int) $child['parent_id'],
			'The renamed child knows a parent that does not exist.'
		);

		$this->engine->rename_page('TestPage', 'NewRoot');

		$child = $this->page_row('NewRoot/SubPage');

		self::assertSame(
			$this->page_id('NewRoot'),
			(int) $child['parent_id'],
			'The renamed child does not know its new parent.'
		);
	}

	public function test_children_of_a_renamed_page_forget_parent_that_is_not_there_any_more(): void
	{
		$this->login_as('TestUser');

		$this->engine->rename_page('TestPage', 'RenamedPage');

		$child = $this->page_row('TestPage/SubPage');

		self::assertSame(
			0,
			(int) $child['parent_id'],
			'The child of a renamed page still knows the parent that is not there any more.'
		);
	}

	/*
	 * The parent of a page that is removed for good
	 */

	public function test_children_of_a_page_that_is_removed_for_good_forget_their_parent(): void
	{
		$this->login_as('TestUser');

		// The page is removed for good: its row is gone.
		$this->engine->remove_page($this->page_id('TestPage'), true);

		$child = $this->page_row('TestPage/SubPage');

		self::assertNotNull($child, 'The child of the page is gone too.');
		self::assertSame(
			0,
			(int) $child['parent_id'],
			'The child of a page that is gone still knows its parent.'
		);
	}

	public function test_children_of_a_removed_page_keep_their_parent(): void
	{
		$this->login_as('TestUser');

		// The page is removed but kept: its row is still there.
		$this->engine->remove_page($this->page_id('TestPage'));

		$child = $this->page_row('TestPage/SubPage');

		self::assertSame(
			$this->page_id('TestPage'),
			(int) $child['parent_id'],
			'The child of a removed page does not know its parent any more.'
		);
	}

	/*
	 * The check of the relation and its repair
	 */

	public function test_core_finds_pages_with_a_wrong_parent(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('TestPage/NewChild', 'The body of the new child.');

		// The parent of the page is wrong: the page says that it belongs
		// to another page.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET parent_id = 9999 ' .
			'WHERE tag = ' . $this->database->q('TestPage/NewChild')
		);

		$wrong = $this->engine->inconsistent_parents();

		$names = array_column($wrong, 'tag');

		self::assertContains('TestPage/NewChild', $names, 'The core does not find the page with the wrong parent.');
	}

	public function test_core_finds_pages_with_a_wrong_depth(): void
	{
		$this->login_as('TestUser');

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET depth = 7 ' .
			'WHERE tag = ' . $this->database->q('TestPage/SubPage')
		);

		$wrong = $this->engine->inconsistent_parents();

		$names = array_column($wrong, 'tag');

		self::assertContains('TestPage/SubPage', $names, 'The core does not find the page with the wrong depth.');
	}

	public function test_core_finds_no_wrong_parent_in_a_healthy_wiki(): void
	{
		self::assertSame([], $this->engine->inconsistent_parents());
	}

	public function test_core_sets_parent_of_pages(): void
	{
		$this->login_as('TestUser');

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET parent_id = 9999, depth = 7 ' .
			'WHERE tag = ' . $this->database->q('TestPage/SubPage')
		);

		$changed = $this->engine->set_page_parents();

		self::assertSame(1, $changed, 'The core did not change the page with the wrong parent.');

		$page = $this->page_row('TestPage/SubPage');

		self::assertSame($this->page_id('TestPage'), (int) $page['parent_id']);
		self::assertSame(2, (int) $page['depth']);
	}

	public function test_core_sets_parent_of_pages_of_a_cluster_only(): void
	{
		$this->login_as('TestUser');

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET parent_id = 9999, depth = 7 ' .
			'WHERE tag = ' . $this->database->q('TestPage/SubPage')
		);
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET parent_id = 9999, depth = 7 ' .
			'WHERE tag = ' . $this->database->q('CommentedPage')
		);

		$this->engine->set_page_parents('TestPage');

		$page = $this->page_row('TestPage/SubPage');

		self::assertSame($this->page_id('TestPage'), (int) $page['parent_id']);

		$other = $this->page_row('CommentedPage');

		self::assertSame(9999, (int) $other['parent_id'], 'The core touched a page of another cluster.');
	}

	public function test_comments_are_not_pages_of_tree(): void
	{
		// The comment of the fixture knows the page that it comments: the
		// comments are not a part of the tree of the wiki.
		$comment = $this->page_row('Comment1');

		self::assertNotNull($comment, 'The fixture wiki has no comment.');
		self::assertSame(2, (int) $comment['comment_on_id']);

		$wrong = $this->engine->inconsistent_parents();

		$names = array_column($wrong, 'tag');

		self::assertNotContains('Comment1', $names, 'The core took a comment for a page of the tree.');
	}
}
