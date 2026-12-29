<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The referrers of the core of the wiki.
 *
 * A referrer is the address that the visitor came from: the wiki writes it
 * down when the visitor follows a link of another site to a page of the wiki.
 * The panel of the referrers shows them.
 */
final class CoreReferrerTest extends CoreTestCase
{
	public function test_referrers_of_wiki_are_loaded(): void
	{
		$referrers = $this->engine->load_referrers();

		self::assertNotSame([], $referrers, 'The wiki has no referrer.');
		self::assertArrayHasKey('referrer', $referrers[0]);
		self::assertArrayHasKey('num', $referrers[0]);
	}

	public function test_referrers_of_pages_are_loaded(): void
	{
		$referrers = $this->engine->load_referrers([$this->page_id('TestPage')]);

		self::assertCount(2, $referrers, 'The wiki does not know the referrers of the page.');
		self::assertSame('https://example.org/article', $referrers[0]['referrer']);
		self::assertSame($this->page_id('TestPage'), (int) $referrers[0]['page_id']);
	}

	public function test_referrers_of_no_page_are_not_loaded(): void
	{
		// The list of the pages is empty: the core must not ask the
		// database for the pages of no page.
		self::assertSame([], $this->engine->load_referrers([]), 'The wiki loaded the referrers of no page.');
	}

	public function test_list_of_ids_of_wiki_is_never_empty(): void
	{
		// A query with an empty list of the ids ("IN ()") is a syntax
		// error in MySQL: the request of the wiki would end with the
		// error of the database.
		self::assertSame('0', $this->engine->ids_string([]), 'The list of the ids of the wiki is empty.');
	}

	public function test_referrers_of_wiki_are_counted(): void
	{
		$referrers = $this->engine->load_referrers();

		$counts = array_column($referrers, 'num', 'referrer');

		self::assertSame(
			2,
			(int) $counts['https://example.org/article'],
			'The referrers of the wiki are not counted.'
		);
	}

	public function test_referrer_of_visitor_is_written(): void
	{
		$this->show_page('TestPage');

		$_SERVER['HTTP_REFERER'] = 'https://example.net/a-page-of-the-web';

		$this->engine->log_referrer();

		unset($_SERVER['HTTP_REFERER']);

		$referrers = $this->engine->load_referrers([$this->page_id('TestPage')]);

		$names = array_column($referrers, 'referrer');

		self::assertContains(
			'https://example.net/a-page-of-the-web',
			$names,
			'The referrer of the visitor was not written.'
		);
	}

	public function test_referrer_of_wiki_is_not_written(): void
	{
		$this->show_page('TestPage');

		$_SERVER['HTTP_REFERER'] = 'https://example.test/a-page-of-the-wiki';

		$this->engine->log_referrer();

		unset($_SERVER['HTTP_REFERER']);

		$referrers = $this->engine->load_referrers([$this->page_id('TestPage')]);

		$names = array_column($referrers, 'referrer');

		self::assertNotContains(
			'https://example.test/a-page-of-the-wiki',
			$names,
			'The wiki wrote its own address down as a referrer.'
		);
	}

	public function test_referrer_of_visitor_that_is_not_an_address_is_not_written(): void
	{
		$this->show_page('TestPage');

		$_SERVER['HTTP_REFERER'] = 'not an address';

		$this->engine->log_referrer();

		unset($_SERVER['HTTP_REFERER']);

		$referrers = $this->engine->load_referrers([$this->page_id('TestPage')]);

		self::assertCount(2, $referrers, 'The wiki wrote an address that is not an address down.');
	}

	public function test_referrers_of_page_are_removed_with_page(): void
	{
		self::assertCount(2, $this->engine->load_referrers([$this->page_id('TestPage')]));

		self::assertTrue($this->engine->remove_referrers('TestPage'), 'The referrers of the page were not removed.');

		self::assertSame([], $this->engine->load_referrers([$this->page_id('TestPage')]));
	}

	public function test_referrers_of_no_page_are_not_removed(): void
	{
		self::assertFalse($this->engine->remove_referrers(''), 'The core removed the referrers of no page.');
	}
}
