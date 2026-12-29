<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatter that turns the markup of the wiki into HTML.
 *
 * The formatter is the wrapper around the parser of the wiki: it holds the
 * links of the page back as markers, the post processor resolves them
 * later. The formatter itself must not resolve them.
 */
final class WikiFormatterTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public function test_text_becomes_html_of_page(): void
	{
		self::assertSame("<strong>bold</strong>\n", $this->format('**bold**'));
	}

	public function test_link_stays_a_marker(): void
	{
		self::assertSame(
			"<!--link:begin-->WikiLink ==<!--link:end-->\n",
			$this->format('WikiLink')
		);
	}

	public function test_heading_holds_id_of_page(): void
	{
		self::assertSame(
			'<h1 id="h42-1" class="heading"> Head <a class="self-link" href="#h42-1"></a></h1>' . "\n",
			$this->format('== Head ==')
		);
	}

	public function test_raw_html_is_escaped(): void
	{
		self::assertStringNotContainsString('<b>', $this->format('<b>raw</b>'));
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

		return $this->format_with($engine, 'wiki', $source);
	}
}
