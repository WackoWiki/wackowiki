<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

use PHPUnit\Framework\Attributes\IgnoreDeprecations;

/**
 * Contract tests of the actions of the feeds.
 *
 * The group holds the actions that bring the content of another site into a
 * page: the feed of the news and the embedded application.
 */
final class ActionFeedTest extends ActionTestCase
{
	/**
	 * The file of the feed that the tests read.
	 */
	private static function feed_file(): string
	{
		return dirname(__DIR__) . '/fixtures/feed.xml';
	}

	public function test_feed_without_an_address_says_so(): void
	{
		$output = $this->request('feed');

		self::assertStringContainsString('Please specify a Feed with the Parameter URL.', $output);
	}

	public function test_feed_keeps_directory_of_cache(): void
	{
		// The library of the feeds writes its cache only when the address
		// of the feed has a scheme: the directory that the action gives to
		// the library is the only thing that a test can see.
		$calls = FeedProcess::calls(['url' => 'https://example.test/feed.xml']);

		self::assertArrayHasKey('set_cache_location', $calls);
		self::assertSame(CACHE_FEED_DIR, $calls['set_cache_location'][0][0]);
	}

	/**
	 * The library of the feeds is old: PHP 8.5 reports that it uses a null
	 * as the offset of an array when it reads a file of the local disk. The
	 * notice comes from the library and not from the code of the wiki, so
	 * the test hides it.
	 */
	#[IgnoreDeprecations]
	public function test_feed_shows_items_of_feed(): void
	{
		$output = $this->request('feed', ['url' => self::feed_file()]);

		self::assertStringContainsString('The feed of the test', $output);
		self::assertStringContainsString('The first item of the feed', $output);
		self::assertStringContainsString('The second item of the feed', $output);
	}

	#[IgnoreDeprecations]
	public function test_feed_shows_body_of_items(): void
	{
		$output = $this->request('feed', ['url' => self::feed_file()]);

		self::assertStringContainsString('The body of the first item of the feed.', $output);
	}

	#[IgnoreDeprecations]
	public function test_feed_can_show_title_of_reader(): void
	{
		$output = $this->request('feed', ['url' => self::feed_file(), 'title' => 'The news of the test']);

		self::assertStringContainsString('The news of the test', $output);
	}

	#[IgnoreDeprecations]
	public function test_feed_can_limit_items(): void
	{
		$output = $this->request('feed', ['url' => self::feed_file(), 'max' => 1]);

		self::assertStringContainsString('The second item of the feed', $output);
		self::assertStringNotContainsString('The first item of the feed', $output);
	}

	public function test_embed_without_an_address_says_so(): void
	{
		$output = $this->request('embed');

		self::assertStringContainsString('Please specify a address of the resource with the Parameter URL.', $output);
	}

	public function test_embed_shows_resource(): void
	{
		$output = $this->request('embed', ['url' => 'https://example.test/embed/video.mp4']);

		// The address of the resource is written as an attribute of the
		// element, the template escapes it.
		self::assertStringContainsString('<embed src="https&#x3A;&#x2F;&#x2F;example.test&#x2F;embed&#x2F;video.mp4"', $output);
		self::assertStringContainsString('width="640"', $output);
		self::assertStringContainsString('height="385"', $output);
	}

	public function test_embed_can_change_size(): void
	{
		$output = $this->request('embed', [
			'url'		=> 'https://example.test/embed/video.mp4',
			'width'		=> 400,
			'height'	=> 300,
		]);

		self::assertStringContainsString('width="400"', $output);
		self::assertStringContainsString('height="300"', $output);
	}

	public function test_embed_can_be_aligned(): void
	{
		$output = $this->request('embed', [
			'url'		=> 'https://example.test/embed/video.mp4',
			'align'		=> 'left',
		]);

		self::assertStringContainsString('class="media-left"', $output);
	}
}
