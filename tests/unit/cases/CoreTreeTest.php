<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the navigation of the wiki: the path of a page (the
 * breadcrumbs) and the tree of the pages.
 *
 * The path of a page shows the way from the root of the wiki to the page. The
 * tree of the wiki shows the pages of the wiki and the pages of the cluster of
 * a page.
 *
 * The group holds the path of a page, the parent and the depth of a page, the
 * breadcrumbs that the core tracks and the action of the tree.
 */
final class CoreTreeTest extends CoreTestCase
{
	use RunsActions;

	/**
	 * The action of the tree with the parameters of a request.
	 *
	 * @param array<string, mixed> $params The parameters of the request.
	 */
	private function tree_action(array $params): string
	{
		$_GET = $params;
		$_REQUEST = $params;

		return $this->run_action($this->engine, 'tree', $params);
	}

	/*
	 * The path of a page
	 */

	public function test_path_of_page_of_request_holds_parts_of_its_name(): void
	{
		$this->show_page('TestPage/SubPage');

		$path = $this->engine->get_page_path();

		self::assertStringContainsString('Test' . "\u{00A0}" . 'Page', $path, 'The path of the page does not hold the root of the cluster.');
		self::assertStringContainsString('Sub' . "\u{00A0}" . 'Page', $path, 'The path of the page does not hold the name of the page.');
	}

	public function test_path_of_page_is_empty_without_a_page(): void
	{
		// The core may work outside of a page request: there is no page
		// then and the path of the page is empty.
		self::assertSame('', $this->engine->get_page_path());
	}

	public function test_path_of_another_page_does_not_depend_on_page_of_request(): void
	{
		// The visitor is on the root page of the wiki: the path of
		// another page is the path of that page.
		$this->show_page('HomePage');

		$path = $this->engine->get_page_path('TestPage/SubPage');

		self::assertStringContainsString('Test' . "\u{00A0}" . 'Page', $path, 'The path of the page does not hold the root of the cluster.');
		self::assertStringContainsString('Sub' . "\u{00A0}" . 'Page', $path, 'The path of the page does not hold the name of the page.');
	}

	public function test_path_of_root_page_holds_root_page(): void
	{
		$this->show_page('HomePage');

		$path = $this->engine->get_page_path('HomePage');

		self::assertStringContainsString('HomePage', $path, 'The path of the root page does not hold the root page.');
		self::assertStringNotContainsString('TestPage', $path, 'The path of the root page holds the path of another page.');
	}

	public function test_path_of_page_holds_titles_of_pages(): void
	{
		$this->show_page('TestPage/SubPage');

		$path = $this->engine->get_page_path(null, true);

		self::assertStringContainsString('Test Page', $path, 'The path of the page does not hold the title of the page.');
		self::assertStringContainsString('Sub Page', $path, 'The path of the page does not hold the title of the page.');
	}

	public function test_path_of_page_links_parent_pages(): void
	{
		$this->show_page('TestPage/SubPage');

		$path = $this->engine->get_page_path();

		self::assertStringContainsString('href="/' . '?page=TestPage"', $path, 'The path of the page does not link the parent of the page.');
	}

	public function test_path_of_page_does_not_link_page_itself(): void
	{
		$this->show_page('TestPage/SubPage');

		$path = $this->engine->get_page_path();

		self::assertStringNotContainsString('href="/' . '?page=TestPage/SubPage"', $path, 'The path of the page links the page itself.');
	}

	public function test_path_of_page_holds_no_links_without_them(): void
	{
		$this->show_page('TestPage/SubPage');

		$path = $this->engine->get_page_path(null, false, '/', false);

		self::assertStringNotContainsString('<a href', $path, 'The path of the page holds links.');
		self::assertStringContainsString('Sub' . "\u{00A0}" . 'Page', $path, 'The path of the page does not hold the name of the page.');
	}

	public function test_path_of_page_uses_separator(): void
	{
		$this->show_page('TestPage/SubPage');

		$path = $this->engine->get_page_path(null, false, ' > ');

		self::assertStringContainsString(' > ', $path, 'The path of the page does not use the separator.');
	}

	public function test_path_of_page_with_root_page_holds_root_page_only_once(): void
	{
		$this->show_page('TestPage/SubPage');

		$path = $this->engine->get_page_path(null, false, '/', true, true);

		self::assertSame(1, substr_count($path, 'HomePage'), 'The path of the page holds the root page more than once.');
	}

	/*
	 * The title of a page
	 */

	public function test_title_of_page_is_title_of_wiki(): void
	{
		self::assertSame('Test Page', $this->engine->get_page_title('TestPage'));
	}

	public function test_title_of_a_page_that_is_not_there_is_its_name(): void
	{
		self::assertSame('Unknown Page', $this->engine->get_page_title('UnknownPage'));
	}

	public function test_title_of_page_without_a_page_of_request(): void
	{
		// The core may work outside of a page request: there is no page
		// then and the title of the page is empty.
		self::assertSame('', $this->engine->get_page_title());
	}

	/*
	 * The depth and the parent of a page
	 */

	public function test_depth_of_page_is_number_of_parts_of_its_name(): void
	{
		self::assertSame(2, $this->engine->get_page_depth('TestPage/SubPage'));
		self::assertSame(1, $this->engine->get_page_depth('TestPage'));
	}

	public function test_depth_of_page_of_request(): void
	{
		$this->show_page('TestPage/SubPage');

		self::assertSame(2, $this->engine->get_page_depth());
	}

	public function test_depth_of_page_without_a_page_of_request(): void
	{
		self::assertSame(0, $this->engine->get_page_depth());
	}

	public function test_parent_of_page_is_page_above_it(): void
	{
		self::assertSame($this->page_id('TestPage'), $this->engine->get_parent_id('TestPage/SubPage'));
	}

	public function test_parent_of_root_of_cluster_is_nobody(): void
	{
		self::assertSame(0, $this->engine->get_parent_id('TestPage'));
	}

	public function test_parent_of_page_of_request(): void
	{
		$this->show_page('TestPage/SubPage');

		self::assertSame($this->page_id('TestPage'), $this->engine->get_parent_id());
	}

	public function test_parent_of_page_without_a_page_of_request(): void
	{
		self::assertSame(0, $this->engine->get_parent_id());
	}

	/*
	 * The breadcrumbs that the core tracks
	 */

	public function test_breadcrumbs_of_page_hold_parents_of_page(): void
	{
		$this->engine->linktable = [];

		$this->engine->track_breadcrumbs('TestPage/SubPage');

		self::assertArrayHasKey('TestPage', $this->engine->linktable[LINK_PAGE], 'The breadcrumbs of the page do not hold the parent of the page.');
		self::assertArrayNotHasKey('TestPage/SubPage', $this->engine->linktable[LINK_PAGE], 'The breadcrumbs of the page hold the page itself.');
	}

	public function test_breadcrumbs_of_root_of_cluster_hold_nobody(): void
	{
		$this->engine->linktable = [];

		$this->engine->track_breadcrumbs('TestPage');

		self::assertArrayNotHasKey('TestPage', $this->engine->linktable[LINK_PAGE] ?? [], 'The breadcrumbs of the root of the cluster hold the page itself.');
	}

	/*
	 * The tree of the pages
	 */

	public function test_tree_of_wiki_holds_pages_of_wiki(): void
	{
		$output = $this->tree_action([]);

		self::assertStringContainsString('href="/?page=TestPage"', $output, 'The tree of the wiki does not hold the pages of the wiki.');
	}

	public function test_tree_of_wiki_does_not_hold_removed_pages(): void
	{
		$output = $this->tree_action([]);

		self::assertStringNotContainsString('href="/?page=DeletedPage"', $output, 'The tree of the wiki holds the pages that have been removed.');
	}

	public function test_tree_of_wiki_does_not_hold_comments(): void
	{
		$output = $this->tree_action([]);

		self::assertStringNotContainsString('href="/?page=Comment1"', $output, 'The tree of the wiki holds the comments of the pages.');
	}

	public function test_tree_of_cluster_holds_pages_below_root(): void
	{
		$output = $this->tree_action(['page' => 'TestPage']);

		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output, 'The tree of the cluster does not hold the pages below the root.');
	}

	public function test_tree_of_cluster_does_not_hold_root_of_cluster(): void
	{
		$output = $this->tree_action(['page' => 'TestPage']);

		// The legend of the tree names the root of the cluster, the list
		// of the tree holds the pages below the root.
		$list = substr($output, (int) strpos($output, '<ul class="tree">'));

		self::assertStringNotContainsString('href="/?page=TestPage"', $list, 'The tree of the cluster holds the root of the cluster.');
	}

	public function test_tree_of_wiki_without_system_pages_does_not_hold_pages_of_system(): void
	{
		// The pages of the system account are the pages of the wiki
		// itself: the root page, the root of the forum and the root of
		// the news.
		$output = $this->tree_action(['system' => 1]);

		self::assertStringNotContainsString('href="/?page=HomePage"', $output, 'The tree of the wiki holds the pages of the system.');
		self::assertStringContainsString('href="/?page=TestPage"', $output, 'The tree of the wiki does not hold the pages of the visitors.');
	}

	public function test_depth_of_tree_limits_pages(): void
	{
		// The depth of the tree is the number of the levels of the tree
		// below its root: the pages of the wiki are the first level of
		// the tree of the wiki.
		$output = $this->tree_action(['depth' => 1]);

		self::assertStringContainsString('href="/?page=TestPage"', $output, 'The tree of the wiki does not hold the pages of the wiki.');
		self::assertStringNotContainsString('href="/?page=TestPage/SubPage"', $output, 'The tree of the wiki holds the pages below the depth.');
	}

	public function test_deeper_tree_of_wiki_holds_pages_below_root(): void
	{
		$output = $this->tree_action(['depth' => 2]);

		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output, 'The tree of the wiki does not hold the pages below the root.');
	}

	public function test_tree_of_page_of_request_holds_pages_below_it(): void
	{
		$this->show_page('TestPage');

		$output = $this->tree_action([]);

		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output, 'The tree of the page does not hold the pages below it.');
	}

	public function test_tree_of_wiki_holds_names_of_pages(): void
	{
		$output = $this->tree_action(['title' => 0, 'depth' => 2]);

		// The pages of the root of the wiki have no slash in their name.
		self::assertStringContainsString('>CommentedPage</a>', $output, 'The tree of the wiki does not hold the names of the pages.');
		self::assertStringContainsString('>SubPage</a>', $output, 'The tree of the wiki does not hold the names of the pages.');
	}
}
