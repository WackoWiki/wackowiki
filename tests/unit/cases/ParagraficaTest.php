<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatter that builds the paragraphs of a page.
 *
 * The formatter takes the HTML of a page and replaces the line breaks with
 * the paragraphs of the wiki. The text of a page must not end up inside a
 * paragraph that belongs to a block of the HTML: the paragraph of the wiki
 * is a block of its own.
 */
final class ParagraficaTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public function test_text_becomes_a_paragraph(): void
	{
		self::assertSame(
			"\n" . '<p id="p42-1" class="auto">the text</p>' . "\n" . ' ',
			$this->format('the text')
		);
	}

	public function test_number_of_paragraph_counts_up(): void
	{
		// The line breaks of the wiki become the line breaks of the HTML,
		// two of them end the paragraph.
		$output = $this->format('first<br><br>second');

		self::assertStringContainsString('<p id="p42-1" class="auto">first', $output);
		self::assertStringContainsString('<p id="p42-2" class="auto">second', $output);
	}

	public function test_block_of_html_is_not_a_paragraph(): void
	{
		$output = $this->format('<div>block</div>');

		self::assertStringNotContainsString('<p id="p42-1"', $output);
		self::assertStringContainsString('<div>block</div>', $output);
	}

	public function test_paragraph_of_html_is_kept(): void
	{
		$output = $this->format('<p>already</p>');

		self::assertStringNotContainsString('<p id="p42-1"', $output);
		self::assertStringContainsString('<p>already</p>', $output);
	}

	public function test_id_of_paragraph_holds_id_of_page(): void
	{
		$output = $this->format('the text', 99);

		self::assertStringContainsString('<p id="p99-1" class="auto">', $output);
	}

	public function test_empty_text_is_empty(): void
	{
		self::assertSame('', $this->format(''));
	}

	public function test_table_of_contents_holds_paragraphs(): void
	{
		$engine = $this->engine();
		$this->run_formatter($engine, 'paragrafica', 'the text');

		self::assertSame(
			'p42-1<h-item>(p)<h-item>' . IS_PARAGRAPH . '<h-end>' . "\n",
			$engine->body_toc
		);
	}

	/**
	 * Run the formatter on the given source.
	 */
	private function format(string $source, int $page_id = 42): string
	{
		return $this->run_formatter($this->engine($page_id), 'paragrafica', $source);
	}

	/**
	 * The engine of the wiki with a page.
	 */
	private function engine(int $page_id = 42): Wacko
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => $page_id, 'tag' => 'TestPage'];

		return $engine;
	}
}
