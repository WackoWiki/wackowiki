<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The block quotations of the wiki are nested formatting scopes.
 *
 * Code containers are atomic: quote delimiters inside them are literal text.
 * The tests cover the Wacko pass and its interaction with the formatters that
 * run after it, not only the regular expression which recognizes a quote.
 */
final class FormatterBlockquoteTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	private const PAGE_ID = 42;

	public function test_single_quote_keeps_its_current_output(): void
	{
		self::assertSame("<blockquote>outer</blockquote>\n", $this->format('<[outer]>'));
	}

	public function test_breaks_at_boundary_are_trimmed(): void
	{
		self::assertSame("<blockquote>outer</blockquote>\n", $this->format("<[\nouter\n]>"));
	}

	public function test_an_empty_quote_stays_empty(): void
	{
		self::assertSame("<blockquote></blockquote>\n", $this->format('<[]>'));
	}

	public function test_an_unclosed_quote_is_literal_text(): void
	{
		self::assertSame("&lt;[outer\n", $this->format('<[outer'));
	}

	public function test_an_extra_closing_delimiter_is_literal_text(): void
	{
		self::assertSame("outer]&gt;\n", $this->format('outer]>'));
	}

	public function test_a_quote_can_contain_another_quote(): void
	{
		self::assertSame(
			"<blockquote>outer <blockquote>inner</blockquote> outer</blockquote>\n",
			$this->format('<[outer <[inner]> outer]>')
		);
	}

	public function test_quotes_can_nest_three_levels_deep(): void
	{
		self::assertSame(
			'<blockquote>one ' .
				'<blockquote>two ' .
					'<blockquote>three</blockquote>' .
				' two</blockquote>' .
			" one</blockquote>\n",
			$this->format('<[one <[two <[three]> two]> one]>')
		);
	}

	public function test_adjacent_nested_quotes_close_in_their_own_order(): void
	{
		$output = $this->format('<[outer <[first]> middle <[second]> outer]>');

		self::assertSame(
			'<blockquote>outer ' .
				'<blockquote>first</blockquote> middle ' .
				'<blockquote>second</blockquote> outer' .
			"</blockquote>\n",
			$output
		);
	}

	public function test_a_code_container_is_atomic_inside_a_nested_quote(): void
	{
		$output = $this->format(
			"<[outer <[before\n%%\n<[literal]>\n%%\nafter]> outer]>"
		);

		self::assertSame(2, substr_count($output, '<blockquote>'));
		self::assertSame(2, substr_count($output, '</blockquote>'));
		self::assertStringContainsString('&lt;[literal]&gt;', $output);
		self::assertStringContainsString('<figure class="hl-code">', $output);
	}

	public function test_inline_code_delimiters_do_not_close_quote(): void
	{
		$output = $this->format('<[outer <[##<[literal]>##]> outer]>');

		self::assertSame(
			'<blockquote>outer ' .
				'<blockquote><code><!--notypo-->&lt;[literal]&gt;<!--/notypo--></code></blockquote>' .
			" outer</blockquote>\n",
			$output
		);
	}

	public function test_lists_inside_nested_quotes_use_their_own_scopes(): void
	{
		$output = $this->format(
			"<[outer\n  * one\n<[inner\n  * two\n]>\nouter]>"
		);

		self::assertSame(2, substr_count($output, '<blockquote>'));
		self::assertSame(2, substr_count($output, '</blockquote>'));
		self::assertSame(2, substr_count($output, '<ul class="text-secondary">'));
		self::assertSame(2, substr_count($output, '</ul>'));
		self::assertStringContainsString('<li> one', $output);
		self::assertStringContainsString('<li> two', $output);
	}

	public function test_a_highlighted_code_container_is_atomic_inside_a_nested_quote(): void
	{
		$output = $this->format(
			"<[outer <[\n%%(hl php)\necho '<[x]>';\n%%\n]> outer]>"
		);

		self::assertSame(2, substr_count($output, '<blockquote>'));
		self::assertSame(2, substr_count($output, '</blockquote>'));
		self::assertStringContainsString('language-php', $output);
		self::assertStringContainsString('&lt;[x]&gt;', $output);
	}

	public function test_a_table_inside_a_nested_quote_keeps_its_structure(): void
	{
		$output = $this->format(
			"<[outer <[before\n#||\n|| one | two ||\n|#\nafter]> outer]>"
		);

		self::assertSame(2, substr_count($output, '<blockquote>'));
		self::assertSame(2, substr_count($output, '</blockquote>'));
		self::assertSame(1, substr_count($output, '<table class="dtable">'));
		self::assertSame(1, substr_count($output, '</table>'));
		self::assertStringContainsString('one', $output);
		self::assertStringContainsString('two', $output);
	}

	public function test_a_heading_with_crlf_inside_a_nested_quote_keeps_its_structure(): void
	{
		$output = $this->format("<[outer <[\r\n== Title ==\r\n]> outer]>");

		self::assertSame(2, substr_count($output, '<blockquote>'));
		self::assertSame(2, substr_count($output, '</blockquote>'));
		self::assertSame(1, substr_count($output, '<h1 id="h42-1" class="heading">'));
		self::assertStringContainsString('Title', $output);
	}

	public function test_quote_delimiters_inside_raw_html_are_atomic(): void
	{
		$output = $this->format(
			'<[outer <[<#<span data-x="<[literal]>">#> inner]> outer]>',
			['allow_rawhtml' => true]
		);

		self::assertSame(2, substr_count($output, '<blockquote>'));
		self::assertSame(2, substr_count($output, '</blockquote>'));
		self::assertStringContainsString('<span data-x="<[literal]>">', $output);
	}

	public function test_normalization_does_not_touch_raw_html(): void
	{
		$raw = '<!--blockquote:open--><br><!--blockquote:close-->';
		$output = $this->format(
			'<[outer <[<#' . $raw . '#> inner]> outer]>',
			['allow_rawhtml' => true]
		);

		self::assertSame(2, substr_count($output, '<blockquote>'));
		self::assertSame(2, substr_count($output, '</blockquote>'));
		self::assertStringContainsString($raw, $output);
	}

	public function test_nesting_is_bounded_and_excess_delimiter_is_literal(): void
	{
		$output = $this->format(str_repeat('<[', 17) . 'deep' . str_repeat(']>', 17));

		self::assertSame(16, substr_count($output, '<blockquote>'));
		self::assertSame(16, substr_count($output, '</blockquote>'));
		self::assertStringContainsString('&lt;[', $output);
		self::assertStringContainsString(']&gt;', $output);
	}

	public function test_nested_quotes_and_code_survive_post_processing(): void
	{
		$output = $this->format(
			"<[outer <[before\n%%\n**literal**\n%%\nafter]> outer]>",
			[],
			'wiki',
			['post_wacko' => true]
		);

		self::assertSame(2, substr_count($output, '<blockquote>'));
		self::assertSame(2, substr_count($output, '</blockquote>'));
		self::assertStringContainsString('**literal**', $output);
		self::assertStringNotContainsString('<!--action:', $output);
		self::assertStringNotContainsString('<!--notypo-->', $output);
	}

	public function test_nested_quotes_survive_paragrafica(): void
	{
		$engine = $this->engine();
		$text = $this->run_formatter(
			$engine,
			'wacko',
			'<[outer <[inner]> outer]>'
		);
		$output = $this->run_formatter($engine, 'paragrafica', $text);

		self::assertSame(2, substr_count($output, '<blockquote>'));
		self::assertSame(2, substr_count($output, '</blockquote>'));
		self::assertStringContainsString('inner', $output);
		self::assertStringContainsString('outer', $output);
	}

	/**
	 * Run a formatter on a source with a page context.
	 *
	 * @param array<string, mixed> $config
	 * @param array<string, mixed> $options
	 */
	private function format(string $source, array $config = [], string $formatter = 'wacko', array $options = []): string
	{
		return $this->run_formatter($this->engine($config), $formatter, $source, $options);
	}

	/**
	 * The engine with the page that is being formatted.
	 *
	 * @param array<string, mixed> $config
	 */
	private function engine(array $config = []): Wacko
	{
		$engine = $this->create_engine($config);
		$engine->page = ['page_id' => self::PAGE_ID, 'tag' => 'TestPage'];
		$engine->method = 'show';

		return $engine;
	}
}
