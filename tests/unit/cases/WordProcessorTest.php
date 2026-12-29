<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatter that writes a page for a word processor.
 *
 * The formatter resolves the links of the page and replaces the line breaks
 * with the paragraphs of the word processor.
 */
final class WordProcessorTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public function test_text_becomes_html_of_page(): void
	{
		self::assertSame("<strong>bold</strong>\n", $this->format('**bold**'));
	}

	public function test_line_break_becomes_a_paragraph(): void
	{
		self::assertSame("first</p><p>\nsecond\n", $this->format("first\nsecond"));
	}

	public function test_empty_text_is_a_line_break(): void
	{
		self::assertSame("\n", $this->format(''));
	}

	/**
	 * Run the formatter on the given source.
	 */
	private function format(string $source): string
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];
		$engine->method = 'show';

		return $this->format_with($engine, 'wordprocessor', $source);
	}
}
