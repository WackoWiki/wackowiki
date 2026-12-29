<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the cache.
 *
 * The core keeps the pages that it has read in caches of its own, it
 * publishes the pages of the wiki in the cache of the web server and it
 * tells the visitor when a page has changed last.
 *
 * The core owns its caches: a page that the core has changed must not be
 * served from a cache any more, and the handlers do not reach into the
 * caches of the core.
 */
final class CoreCacheTest extends CoreTestCase
{
	/*
	 * The cache of the names of the pages
	 */

	public function test_core_remembers_name_of_page(): void
	{
		self::assertSame('TestPage', $this->engine->get_page_tag($this->page_id('TestPage')));
	}

	public function test_core_forgets_name_of_page_that_it_has_renamed(): void
	{
		$page_id = $this->page_id('TestPage');

		// The core reads the name of the page: it keeps it in its cache.
		self::assertSame('TestPage', $this->engine->get_page_tag($page_id));

		$this->engine->rename_page('TestPage', 'RenamedPage');

		self::assertSame(
			'RenamedPage',
			$this->engine->get_page_tag($page_id),
			'The core serves the old name of the page.'
		);
	}

	public function test_core_forgets_page_that_was_wanted_under_new_name(): void
	{
		// The visitor asks for a page that does not exist: the core
		// remembers that the page was wanted.
		self::assertNull($this->engine->load_page('RenamedPage'));

		$this->engine->rename_page('TestPage', 'RenamedPage');

		self::assertNotNull(
			$this->engine->load_page('RenamedPage'),
			'The core does not serve the page under its new name.'
		);
	}

	public function test_core_forgets_name_of_page_that_it_has_removed(): void
	{
		// The rows of the removed pages are gone: the name of a page that is
		// gone is not known any more.
		$this->database->store_deleted_pages = 0;

		$page_id = $this->page_id('TestPage');

		// The core reads the name of the page: it keeps it in its cache.
		self::assertSame('TestPage', $this->engine->get_page_tag($page_id));

		$this->engine->remove_page($page_id);

		self::assertNull(
			$this->engine->get_page_tag($page_id),
			'The core serves the name of the page that it has removed.'
		);
	}

	public function test_core_creates_page_when_name_was_used_before(): void
	{
		$this->login_as('TestUser');

		// The visitor removes the page: the row of the page stays in the
		// table of the pages, it is marked as removed.
		$this->engine->remove_page($this->page_id('TestPage'));

		// The visitor creates a page with the same name.
		$this->engine->save_page('TestPage', 'the body of the new page', 'The new page');

		$page = $this->page_row('TestPage');

		self::assertNotNull($page, 'The new page is not there.');
		self::assertSame(0, (int) $page['deleted'], 'The new page is marked as removed.');
		self::assertSame('the body of the new page', $page['body'], 'The body of the new page is wrong.');
	}

	public function test_core_serves_page_that_was_created_after_its_removal(): void
	{
		$this->login_as('TestUser');

		$this->engine->remove_page($this->page_id('TestPage'));

		$this->engine->save_page('TestPage', 'the body of the new page', 'The new page');

		$page = $this->engine->load_page('TestPage');

		self::assertNotNull($page, 'The core does not serve the page that was created again.');
		self::assertSame('the body of the new page', $page['body'], 'The body of the page is wrong.');
	}

	/*
	 * The cache of the owners of the pages
	 */

	public function test_core_forgets_owner_of_page_whose_owner_has_changed(): void
	{
		$page_id = $this->page_id('TestPage');

		// The actions of the wiki remember the owner of the pages that they
		// show: the core must not serve the old owner of a page whose owner
		// has changed.
		$this->engine->owner_id_cache[$page_id] = 2;

		$this->engine->set_page_owner($page_id, 3);

		self::assertSame(
			3,
			$this->engine->get_page_owner_id($page_id),
			'The core serves the old owner of the page.'
		);
	}

	/*
	 * The publication of the cache: the cache of the web server
	 */

	public function test_cache_of_web_server_is_invalidated_when_page_is_removed(): void
	{
		$this->database->cache = 1;

		$this->login_as('TestUser');

		$this->engine->remove_page($this->page_id('TestPage'));

		self::assertContains(
			'TestPage',
			$this->http->invalidated_pages,
			'The cache of the removed page has not been invalidated.'
		);
	}

	public function test_cache_of_web_server_is_invalidated_when_page_is_restored(): void
	{
		$this->database->cache = 1;

		$this->login_as('TestUser');

		$this->engine->remove_page($this->page_id('TestPage'));

		// The removal has invalidated the cache of the page, the restoring
		// must invalidate it again.
		$this->http->invalidated_pages = [];

		$this->engine->restore_page($this->page_id('TestPage'));

		self::assertContains(
			'TestPage',
			$this->http->invalidated_pages,
			'The cache of the restored page has not been invalidated.'
		);
	}

	public function test_cache_of_web_server_is_invalidated_when_page_is_renamed(): void
	{
		$this->database->cache = 1;

		$this->engine->rename_page('TestPage', 'RenamedPage');

		self::assertContains(
			'TestPage',
			$this->http->invalidated_pages,
			'The cache of the old name of the page has not been invalidated.'
		);

		self::assertContains(
			'RenamedPage',
			$this->http->invalidated_pages,
			'The cache of the new name of the page has not been invalidated.'
		);
	}

	/*
	 * The validator of the page
	 */

	public function test_validator_of_page_is_time_of_page_in_timezone_of_wiki(): void
	{
		$timezone = date_default_timezone_get();

		// The server of the wiki may be in another timezone than the wiki:
		// the time of the page is the time of the wiki (UTC).
		date_default_timezone_set('Europe/Berlin');

		try {
			$this->show_page('TestPage');

			self::assertSame(
				strtotime('2024-01-02 00:00:00 UTC') + 120,
				$this->engine->publish_page_validator(),
				'The validator of the page is not the time of the page.'
			);
		}
		finally {
			date_default_timezone_set($timezone);
		}
	}

	public function test_core_publishes_validator_of_page_through_response_layer(): void
	{
		$this->show_page('TestPage');

		$this->engine->publish_page_validator();

		self::assertSame(
			[strtotime('2024-01-02 00:00:00 UTC') + 120],
			$this->http->last_modified,
			'The core has not asked the response layer for the validator of the page.'
		);
	}

	public function test_page_without_a_time_has_no_validator(): void
	{
		self::assertSame(0, $this->engine->publish_page_validator(), 'The page has a validator.');
		self::assertSame([], $this->http->last_modified, 'The core has published a validator.');
	}

	public function test_core_does_not_write_headers_of_answer_itself(): void
	{
		$source = file_get_contents(dirname(__DIR__, 3) . '/src/class/wacko.php');

		self::assertIsString($source, 'The source of the core is not there.');

		// The response layer writes the headers of the answer: the core
		// asks it, the core does not write the headers itself.
		self::assertDoesNotMatchRegularExpression(
			'/(?<![\w_])header\s*\(/',
			$source,
			'The core writes a header of the answer itself.'
		);
	}

}
