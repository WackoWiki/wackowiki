<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the search of the wiki and of the index of its pages.
 *
 * The wiki searches the pages of the visitor with the index of the pages: the
 * index holds the title and the body of every page of the wiki and the core
 * keeps it up to date when it writes, changes, removes and restores a page.
 *
 * The group holds the index of the pages, the search itself, the keywords of
 * a page, the flag that keeps a page out of the index of the search engines
 * and the pagination of the results.
 */
final class CoreSearchTest extends CoreTestCase
{
	use RunsActions;

	/**
	 * The ids of the pages that the index of the wiki holds for a phrase.
	 *
	 * @param string $phrase The phrase of the search.
	 *
	 * @return array<int, int>
	 */
	private function indexed_pages(string $phrase): array
	{
		$prefix = $this->database->table_prefix;

		$rows = $this->database->load_all(
			'SELECT rowid FROM ' . $prefix . 'page_fts ' .
			'WHERE ' . $prefix . 'page_fts MATCH ' .
				$this->database->q('"' . str_replace('"', '""', $phrase) . '"')
		);

		return array_map('intval', array_column($rows, 'rowid'));
	}

	/**
	 * Whether the index of the wiki holds a page for a phrase.
	 *
	 * @param int    $page_id The id of the page.
	 * @param string $phrase  The phrase of the search.
	 */
	private function is_indexed(int $page_id, string $phrase): bool
	{
		return in_array($page_id, $this->indexed_pages($phrase), true);
	}

	/**
	 * The search of the wiki for a phrase.
	 *
	 * @param string               $phrase The phrase of the search.
	 * @param array<string, mixed> $params The other parameters of the search.
	 */
	private function search(string $phrase, array $params = []): string
	{
		$_GET = ['phrase' => $phrase] + $params;
		$_REQUEST = $_GET;

		return $this->run_action($this->engine, 'search', $_GET);
	}

	/*
	 * The index of the pages
	 */

	public function test_index_of_wiki_holds_pages(): void
	{
		self::assertTrue(
			$this->is_indexed($this->page_id('TestPage'), 'body'),
			'The index of the wiki does not hold the pages of the wiki.'
		);
	}

	public function test_index_of_wiki_holds_title_of_page(): void
	{
		self::assertTrue(
			$this->is_indexed($this->page_id('TestPage'), 'Test'),
			'The index of the wiki does not hold the title of the page.'
		);
	}

	public function test_new_page_is_in_index_of_wiki(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('IndexedPage', 'the body of the indexed page', 'The indexed page');

		self::assertTrue(
			$this->is_indexed($this->page_id('IndexedPage'), 'indexed'),
			'The new page is not in the index of the wiki.'
		);
	}

	public function test_changed_page_is_in_index_with_its_new_text(): void
	{
		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage');

		$this->engine->save_page('TestPage', 'the new text of the page', 'Test Page');

		self::assertTrue(
			$this->is_indexed($page_id, 'new'),
			'The changed page is not in the index of the wiki with its new text.'
		);
	}

	public function test_changed_page_is_not_in_index_with_its_old_text(): void
	{
		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage');

		$this->engine->save_page('TestPage', 'the new text of the page', 'Test Page');

		self::assertFalse(
			$this->is_indexed($page_id, 'body'),
			'The index of the wiki holds the old text of the changed page.'
		);
	}

	public function test_removed_page_is_not_in_index_of_wiki(): void
	{
		$this->database->store_deleted_pages = 0;

		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_page($page_id);

		self::assertFalse(
			$this->is_indexed($page_id, 'body'),
			'The removed page is still in the index of the wiki.'
		);
	}

	public function test_restored_page_is_in_index_of_wiki(): void
	{
		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage');

		$this->engine->remove_page($page_id);
		$this->engine->restore_page($page_id);

		self::assertTrue(
			$this->is_indexed($page_id, 'body'),
			'The restored page is not in the index of the wiki.'
		);
	}

	/*
	 * The search of the wiki
	 */

	public function test_search_finds_page_by_its_body(): void
	{
		$output = $this->search('body');

		self::assertStringContainsString('href="/?page=TestPage"', $output);
	}

	public function test_search_of_cluster_finds_pages_below_it(): void
	{
		// The page "TestPage" is the root of its cluster: the search of the
		// cluster looks for the pages below the root.
		$output = $this->search('body', ['page' => 'TestPage']);

		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output);
		self::assertStringNotContainsString('href="/?page=TestPage"', $output);
	}

	public function test_search_of_cluster_finds_only_pages_of_cluster(): void
	{
		// The phrase "comment" is in the title of the page "CommentedPage"
		// and in the title of the comments: the search of the cluster must
		// not find the pages of the other clusters.
		$output = $this->search('comment', ['page' => 'TestPage']);

		self::assertStringNotContainsString('href="/?page=CommentedPage"', $output);
		self::assertStringNotContainsString('href="/?page=Comment1"', $output);
		self::assertStringContainsString('href="/?page=Comment2"', $output);
	}

	public function test_search_does_not_find_removed_page(): void
	{
		$this->login_as('TestUser');

		// The title of the page "CommentedPage" holds the phrase.
		$this->engine->remove_page($this->page_id('CommentedPage'));

		$output = $this->search('commented');

		self::assertStringNotContainsString('href="/?page=CommentedPage"', $output);
	}

	public function test_search_of_language_finds_only_pages_of_language(): void
	{
		// The page "CommentedPage" is written in the language "de".
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET page_lang = ' .
			$this->database->q('de') . ' ' .
			'WHERE page_id = ' . $this->page_id('CommentedPage')
		);

		$output = $this->search('commented', ['lang' => 'en']);

		self::assertStringNotContainsString('href="/?page=CommentedPage"', $output);
	}

	public function test_search_of_category_finds_only_pages_of_category(): void
	{
		// The category "Test" belongs to the page "TestPage" only.
		$output = $this->search('page', ['category_id' => 1]);

		self::assertStringContainsString('href="/?page=TestPage"', $output);
		self::assertStringNotContainsString('href="/?page=LinkingPage"', $output);
	}

	public function test_search_does_not_find_removed_comment(): void
	{
		$this->login_as('TestUser');

		// The comment "Comment2" belongs to the page "TestPage/SubPage".
		$this->engine->remove_page($this->page_id('Comment2'));

		$output = $this->search('comment', ['page' => 'TestPage']);

		self::assertStringNotContainsString('href="/?page=Comment2"', $output);
	}

	public function test_search_of_topics_of_cluster_works(): void
	{
		$output = $this->search('comment', ['page' => 'TestPage', 'topic' => 1]);

		self::assertStringContainsString('href="/?page=Comment2"', $output);
	}

	public function test_search_of_topics_does_not_find_removed_comment(): void
	{
		$this->login_as('TestUser');

		// The comment "Comment2" belongs to the page "TestPage/SubPage".
		$this->engine->remove_page($this->page_id('Comment2'));

		$output = $this->search('comment', ['page' => 'TestPage', 'topic' => 1]);

		self::assertStringNotContainsString('A comment of the sub page', $output);
	}

	public function test_search_does_not_find_comment_of_removed_page(): void
	{
		$this->login_as('TestUser');

		// The comment "Comment2" belongs to the page "TestPage/SubPage".
		$this->engine->remove_page($this->page_id('TestPage/SubPage'));

		$output = $this->search('comment', ['page' => 'TestPage']);

		self::assertStringNotContainsString('href="/?page=Comment2"', $output);
	}

	public function test_search_does_not_find_page_of_another_cluster(): void
	{
		$output = $this->search('body', ['page' => 'News']);

		self::assertStringNotContainsString('href="/?page=TestPage"', $output);
	}

	/*
	 * The keywords of a page
	 */

	public function test_keywords_of_page_are_empty_without_a_page(): void
	{
		self::assertSame('', $this->engine->get_keywords());
	}

	public function test_keywords_of_page_are_its_own_keywords(): void
	{
		// The page "LinkingPage" has no category of its own.
		$this->show_page('LinkingPage');

		$this->engine->page['keywords'] = 'alpha, beta';

		self::assertSame('alpha, beta', $this->engine->get_keywords());
	}

	public function test_keywords_of_page_hold_its_categories(): void
	{
		$this->show_page('TestPage');

		self::assertSame('test', $this->engine->get_keywords());
	}

	public function test_keywords_of_page_hold_its_keywords_and_its_categories(): void
	{
		$this->show_page('TestPage');

		$this->engine->page['keywords'] = 'alpha';

		self::assertSame('alpha, test', $this->engine->get_keywords());
	}

	public function test_keywords_of_page_do_not_hold_categories_of_other_page(): void
	{
		// The page "TestPage" has the category "Test", the page
		// "LinkingPage" has none.
		$this->show_page('TestPage');
		$this->show_page('LinkingPage');

		self::assertSame('', $this->engine->get_keywords());
	}

	/*
	 * The flag that keeps a page out of the index of the search engines
	 */

	public function test_page_is_kept_out_of_index_of_search_engines(): void
	{
		$this->engine->set_noindex($this->page_id('TestPage'));

		$page = $this->page_row('TestPage');

		self::assertSame(1, (int) $page['noindex'], 'The page is still indexed by the search engines.');
	}

	public function test_other_pages_stay_in_index_of_search_engines(): void
	{
		$this->engine->set_noindex($this->page_id('TestPage'));

		$page = $this->page_row('LinkingPage');

		self::assertSame(0, (int) $page['noindex'], 'The core kept another page out of the index of the search engines.');
	}

	public function test_copy_of_page_is_forgotten_when_page_is_kept_out_of_index(): void
	{
		$page_id = $this->page_id('TestPage');

		// The core reads the page and remembers it.
		$page = $this->engine->load_page('TestPage');

		self::assertNotNull($page, 'The core did not read the page.');

		$this->engine->set_noindex($page_id);

		self::assertFalse(
			(bool) $this->engine->get_cached_page('TestPage'),
			'The core serves the copy of the page that it has changed.'
		);
	}

	/*
	 * The pagination of the results
	 */

	public function test_pagination_of_few_results_has_no_pages(): void
	{
		$pagination = $this->engine->pagination(5, 10, 'p', ['phrase' => 'test']);

		self::assertFalse($pagination['text'], 'The pagination of few results has pages.');
		self::assertSame('', $pagination['limit'], 'The pagination of few results limits the results.');
		self::assertSame(0, $pagination['offset'], 'The pagination of few results skips results.');
	}

	public function test_pagination_of_many_results_has_pages(): void
	{
		$pagination = $this->engine->pagination(25, 10, 'p', ['phrase' => 'test']);

		self::assertStringContainsString('p=2', $pagination['text'], 'The pagination has no link to the second page.');
		self::assertStringContainsString('p=3', $pagination['text'], 'The pagination has no link to the third page.');
		self::assertSame('LIMIT 10 OFFSET 0', $pagination['limit'], 'The pagination does not limit the results.');
		self::assertSame(0, $pagination['offset'], 'The pagination of the first page skips results.');
	}

	public function test_pagination_of_second_page_skips_results_of_first_page(): void
	{
		$_GET = ['p' => '2'];

		$pagination = $this->engine->pagination(25, 10, 'p', ['phrase' => 'test']);

		self::assertSame(10, $pagination['offset'], 'The pagination of the second page does not skip the results of the first page.');
		self::assertSame('LIMIT 10 OFFSET 10', $pagination['limit'], 'The pagination of the second page does not limit the results.');
	}

	public function test_pagination_of_last_page(): void
	{
		$_GET = ['p' => 'last'];

		$pagination = $this->engine->pagination(25, 10, 'p', ['phrase' => 'test']);

		self::assertSame(20, $pagination['offset'], 'The pagination of the last page does not skip the results of the other pages.');
	}

	public function test_pagination_of_a_page_that_does_not_exist_is_first_page(): void
	{
		$_GET = ['p' => '99'];

		$pagination = $this->engine->pagination(25, 10, 'p', ['phrase' => 'test']);

		self::assertSame(0, $pagination['offset'], 'The pagination of a page that does not exist is not the first page.');
	}

	public function test_number_of_results_of_page_is_limited(): void
	{
		// The wiki shows fifty results of a page at most.
		self::assertSame(50, $this->engine->get_list_count(100), 'The number of the results is not limited.');
		self::assertSame(5, $this->engine->get_list_count(5), 'The number of the results is not kept.');
		self::assertSame(50, $this->engine->get_list_count(0), 'The number of the results is not limited.');
	}
}
