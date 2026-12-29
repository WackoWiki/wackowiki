<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the action of the tree of the sticky rail.
 *
 * The action shows the neighbourhood of the page that the visitor reads:
 * its parent, its siblings and its children.
 */
final class ActionStickyTreeTest extends ActionTestCase
{
	public function test_tree_of_page_shows_its_siblings(): void
	{
		$output = $this->request('stickytree');

		self::assertStringContainsString('ww-sticky-tree', $output);
		self::assertStringContainsString('href="/?page=LinkingPage"', $output);
		self::assertStringContainsString('Linking Page', $output);
	}

	public function test_tree_of_page_shows_page_that_visitor_reads(): void
	{
		$output = $this->request('stickytree');

		self::assertStringContainsString('ww-sticky-tree__current', $output);
		self::assertStringContainsString('Test Page', $output);
	}

	public function test_tree_of_page_shows_its_children(): void
	{
		$output = $this->request('stickytree');

		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output);
		self::assertStringContainsString('Sub Page', $output);
	}

	public function test_tree_of_page_shows_its_parent(): void
	{
		// The page "TestPage/SubPage" lives below the page "TestPage":
		// the tree shows the parent of the page.
		$this->show_page('TestPage/SubPage');

		$output = $this->request('stickytree');

		self::assertStringContainsString('ww-sticky-tree__parent', $output);
		self::assertStringContainsString('href="/?page=TestPage"', $output);
	}

	public function test_tree_of_page_knows_its_help(): void
	{
		$output = $this->request('stickytree', ['help' => 1]);

		self::assertStringContainsString('stickytree', $output);
		self::assertStringContainsString('parent=0|1', $output);
	}

	public function test_tree_with_an_entry_is_shown(): void
	{
		$output = $this->request('stickytree');

		// the rail has entries: the style of the theme shows it
		self::assertStringNotContainsString('is-empty', $output);
	}

	public function test_tree_without_an_entry_is_hidden(): void
	{
		// the tree of the pages does not belong to a comment: the rail of
		// the comment is empty, the style of the theme hides it
		$this->show_page('Comment1');

		$output = $this->request('stickytree');

		self::assertStringContainsString('is-empty', $output);
	}
}
