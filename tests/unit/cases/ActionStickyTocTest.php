<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the action of the table of contents of the sticky rail.
 *
 * The action shows the table of the contents of the page that the visitor
 * reads. The server draws the table: the visitor sees it even when the
 * browser has no script.
 */
final class ActionStickyTocTest extends ActionTestCase
{
	public function test_table_of_contents_shows_headings_of_page(): void
	{
		$output = $this->request('stickytoc');

		self::assertStringContainsString('ww-sticky-toc', $output);
		self::assertStringContainsString('First heading', $output);
		self::assertStringContainsString('Second heading', $output);
	}

	public function test_table_of_contents_links_to_headings_of_page(): void
	{
		$output = $this->request('stickytoc');

		self::assertStringContainsString('href="#first-heading"', $output);
		self::assertStringContainsString('data-level="2"', $output);
		self::assertStringContainsString('data-level="3"', $output);
	}

	public function test_table_of_contents_holds_no_paragraph(): void
	{
		// a paragraph of the table of the contents is not a heading of the
		// page
		$output = $this->request('stickytoc');

		self::assertStringNotContainsString('first-paragraph', $output);
	}

	public function test_table_of_contents_is_empty_when_page_has_few_headings(): void
	{
		// the panel without an entry is not shown
		$output = $this->request('stickytoc', ['min' => 5]);

		self::assertStringContainsString('is-empty', $output);
		self::assertStringNotContainsString('First heading', $output);
	}
}
