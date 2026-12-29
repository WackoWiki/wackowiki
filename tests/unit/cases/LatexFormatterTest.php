<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatter that turns the markup of the wiki into LaTeX.
 *
 * The formatter is used by the handler of the LaTeX export: the page of the
 * wiki is written as a LaTeX document.
 */
final class LatexFormatterTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public function test_bold_text_becomes_latex(): void
	{
		self::assertSame('\textbf{bold}', $this->format('**bold**'));
	}

	public function test_italic_text_becomes_latex(): void
	{
		self::assertSame('\emph{italic}', $this->format('//italic//'));
	}

	public function test_strikethrough_text_becomes_latex(): void
	{
		self::assertSame('\sout{struck}', $this->format('--struck--'));
	}

	public function test_heading_of_first_level_becomes_a_chapter(): void
	{
		self::assertStringContainsString('\chapter{Head }', $this->format('== Head =='));
	}

	public function test_heading_of_second_level_becomes_a_section(): void
	{
		self::assertStringContainsString('\section{Head }', $this->format('=== Head ==='));
	}

	public function test_tags_of_html_are_removed(): void
	{
		self::assertStringNotContainsString('<strong>', $this->format('**bold**'));
	}

	public function test_empty_text_is_empty(): void
	{
		self::assertSame('', $this->format(''));
	}

	/**
	 * Run the formatter on the given source.
	 */
	private function format(string $source): string
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];
		$engine->method = 'show';

		return $this->format_with($engine, 'latex', $source);
	}
}
