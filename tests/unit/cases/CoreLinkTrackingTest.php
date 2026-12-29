<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the tracking of the links.
 *
 * The wiki knows which page links to which page: the tables of the links are
 * the memory of the wiki about itself. They answer the questions of the
 * visitors ("which pages link to this page?") and of the wiki itself (the
 * pages that are wanted, the pages of the menu, the files that a page uses).
 *
 * The core owns the tables of the links: it writes them when a page is
 * saved, it forgets them when a page is gone and it follows the pages that
 * change their name.
 */
final class CoreLinkTrackingTest extends CoreTestCase
{
	/*
	 * The writing of the tables of the links
	 */

	public function test_link_to_a_page_is_written_into_table_of_links(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((TestPage))');

		$link = $this->page_link('LinkingPage', 'TestPage');

		self::assertNotNull($link, 'The core did not write the link of the page.');
		self::assertSame($this->page_id('TestPage'), (int) $link['to_page_id']);
	}

	public function test_link_to_a_page_that_does_not_exist_is_written_with_name_of_page(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((WantedPage))');

		$link = $this->page_link('LinkingPage', 'WantedPage');

		self::assertNotNull($link, 'The core did not write the link of the wanted page.');
		self::assertSame(0, (int) $link['to_page_id']);
		self::assertSame('WantedPage', $link['to_tag']);
	}

	public function test_old_link_of_page_is_gone_when_page_is_saved_again(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((TestPage))');
		$this->write_links($this->page_id('LinkingPage'), '((CommentedPage))');

		self::assertNull(
			$this->page_link('LinkingPage', 'TestPage'),
			'The core kept the link that the page does not have any more.'
		);
		self::assertNotNull(
			$this->page_link('LinkingPage', 'CommentedPage'),
			'The core did not write the new link of the page.'
		);
	}

	public function test_external_link_of_page_is_written_into_table_of_external_links(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((https://example.org/page))');

		$links = $this->database->load_all(
			'SELECT * FROM ' . $this->database->table_prefix . 'external_link ' .
			'WHERE page_id = ' . $this->page_id('LinkingPage')
		);

		self::assertCount(1, $links, 'The core did not write the external link of the page.');
		self::assertSame('https://example.org/page', $links[0]['link']);
	}

	public function test_old_external_link_of_page_is_gone_when_page_is_saved_again(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((https://example.org/page))');
		$this->write_links($this->page_id('LinkingPage'), '((https://example.org/other))');

		$links = $this->database->load_all(
			'SELECT * FROM ' . $this->database->table_prefix . 'external_link ' .
			'WHERE page_id = ' . $this->page_id('LinkingPage')
		);

		self::assertCount(1, $links, 'The core kept the external link that the page does not have any more.');
		self::assertSame('https://example.org/other', $links[0]['link']);
	}

	public function test_file_of_page_is_written_into_table_of_files(): void
	{
		// The file "photo.png" belongs to the page "TestPage": the link to
		// the file is relative to the page of the request.
		$this->show_page('TestPage');
		$this->write_links($this->page_id('TestPage'), '((file:photo.png))');

		$links = $this->database->load_all(
			'SELECT * FROM ' . $this->database->table_prefix . 'file_link ' .
			'WHERE page_id = ' . $this->page_id('TestPage') . ' ' .
			'AND file_id = 1'
		);

		self::assertCount(1, $links, 'The core did not write the link of the file of the page.');
	}

	public function test_links_of_page_are_not_forgotten_when_body_was_not_rendered(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((TestPage))');

		// The page could not be saved: the core does not know the links of
		// the page and must not forget the links that it knows.
		$this->engine->update_link_table($this->page_id('LinkingPage'), null);

		self::assertNotNull(
			$this->page_link('LinkingPage', 'TestPage'),
			'The core forgot the links of the page.'
		);
	}

	public function test_core_does_not_write_table_of_links_twice(): void
	{
		// The core is asked to write the links of a body while it is
		// already writing the links of another body: the table of the links
		// belongs to the body that is written first.
		$this->engine->start_link_tracking();

		$this->engine->update_link_table($this->page_id('LinkingPage'), '((TestPage))');

		self::assertSame(
			[],
			$this->database->load_all(
				'SELECT * FROM ' . $this->database->table_prefix . 'page_link ' .
				'WHERE from_page_id = ' . $this->page_id('LinkingPage') . ' ' .
				'AND to_tag = ' . $this->database->q('TestPage')
			),
			'The core wrote the table of the links while it was writing it.'
		);
	}

	public function test_links_of_a_page_are_written_outside_of_a_page_of_request(): void
	{
		// The core may write the links of a page outside of a page of the
		// request: there is no name of the page then.
		$this->engine->page = [];
		$this->engine->tag = '';

		$this->write_links($this->page_id('LinkingPage'), '((TestPage))');

		self::assertNotNull(
			$this->page_link('LinkingPage', 'TestPage'),
			'The core did not write the link of the page.'
		);
	}

	/*
	 * The reading of the tables of the links
	 */

	public function test_pages_that_link_to_page_are_found(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((TestPage))');

		[$pages] = $this->engine->load_pages_linking('TestPage');

		self::assertNotNull($pages, 'The core did not find the pages that link to the page.');
		self::assertSame(['LinkingPage', 'TestPage/SubPage'], array_column($pages, 'tag'));
	}

	public function test_pages_that_page_links_to_are_found(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((TestPage))');

		[$pages] = $this->engine->load_page_links('LinkingPage');

		self::assertNotNull($pages, 'The core did not find the pages that the page links to.');
		self::assertSame(['TestPage'], array_column($pages, 'tag'));
	}

	public function test_external_links_of_page_are_found(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((https://example.org/page))');

		$links = $this->engine->load_external_links([$this->page_id('LinkingPage')]);

		self::assertNotNull($links, 'The core did not find the external links of the page.');
		self::assertSame('https://example.org/page', $links[0]['link']);
	}

	public function test_pages_that_use_file_are_found(): void
	{
		[$pages] = $this->engine->load_file_links(1);

		self::assertNotNull($pages, 'The core did not find the pages that use the file.');
		self::assertSame(['TestPage', 'TestPage/SubPage'], array_column($pages, 'tag'));
	}

	/*
	 * The tables of the links and the life of the pages
	 */

	public function test_referrers_of_renamed_page_are_found(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((TestPage))');

		$this->engine->rename_page('TestPage', 'RenamedPage');

		[$pages] = $this->engine->load_pages_linking('RenamedPage');

		self::assertNotNull($pages, 'The core did not find the pages that link to the renamed page.');
		self::assertSame(['LinkingPage', 'TestPage/SubPage'], array_column($pages, 'tag'));
	}

	public function test_link_of_a_page_that_is_created_later_is_found(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((WantedPage))');

		// The page that was wanted is created now: the core must know that
		// the link of the page leads to a page that exists.
		$this->login_as('TestUser');
		$this->engine->page = [];
		$this->engine->tag = '';
		$this->engine->save_page('WantedPage', 'the body of the new page', 'The wanted page');

		[$pages] = $this->engine->load_page_links('LinkingPage');

		self::assertNotNull($pages, 'The core did not find the pages that the page links to.');
		self::assertSame(['WantedPage'], array_column($pages, 'tag'));
	}

	public function test_links_of_removed_page_are_gone(): void
	{
		$this->write_links($this->page_id('LinkingPage'), '((TestPage))');

		$this->engine->remove_links('LinkingPage');

		self::assertNull(
			$this->page_link('LinkingPage', 'TestPage'),
			'The core kept the links of the page that is gone.'
		);
	}

	public function test_links_of_cluster_of_removed_page_are_gone(): void
	{
		$this->write_links($this->page_id('TestPage/SubPage'), '((TestPage))');

		$this->engine->remove_links('TestPage', true);

		self::assertNull(
			$this->page_link('TestPage/SubPage', 'TestPage'),
			'The core kept the links of the pages of the cluster that is gone.'
		);
	}

	/*
	 * The cache of the links
	 */

	public function test_pages_of_links_are_cached(): void
	{
		// The core reads the pages of the links of a page at once: the page
		// and the pages that it links to.
		$this->engine->preload_links([$this->page_id('TestPage')]);

		self::assertSame(
			$this->page_id('TestPage'),
			$this->engine->page_id_cache['TestPage'] ?? null,
			'The core did not cache the page.'
		);
		self::assertSame(
			$this->page_id('LinkingPage'),
			$this->engine->page_id_cache['LinkingPage'] ?? null,
			'The core did not cache the page that the page links to.'
		);
	}

	public function test_pages_of_menu_are_cached(): void
	{
		$this->engine->preload_links([], true);

		self::assertSame(
			$this->page_id('TestPage'),
			$this->engine->page_id_cache['TestPage'] ?? null,
			'The core did not cache the page of the menu.'
		);
	}

	public function test_pages_that_wiki_does_not_have_are_wanted(): void
	{
		$this->engine->preload_links([], true);

		self::assertSame(
			1,
			$this->engine->wanted_cache['tag']['Category'] ?? null,
			'The core did not remember the page that the wiki wants.'
		);
	}

	public function test_nothing_is_cached_without_pages_and_without_defaults(): void
	{
		$this->engine->preload_links([], false);

		self::assertSame(
			[],
			$this->engine->page_id_cache,
			'The core cached the pages although it was asked for nothing.'
		);
	}

	/*
	 * The helpers of the tests
	 */

	/**
	 * Write the links of a body into the table of the links of a page.
	 *
	 * @param int    $page_id The id of the page.
	 * @param string $body    The body of the page.
	 */
	private function write_links(int $page_id, string $body): void
	{
		$body_r = $this->engine->compile_body($body, $page_id);

		$this->engine->update_link_table($page_id, $body_r);
	}

	/**
	 * The row of the link of a page to another page.
	 *
	 * @param string $from The name of the page that links.
	 * @param string $to   The name of the page that is linked.
	 *
	 * @return array<string, mixed>|null The row of the link or null.
	 */
	private function page_link(string $from, string $to): ?array
	{
		return $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'page_link ' .
			'WHERE from_page_id = ' . $this->page_id($from) . ' ' .
			'AND to_tag = ' . $this->database->q($to) . ' ' .
			'LIMIT 1'
		);
	}
}
