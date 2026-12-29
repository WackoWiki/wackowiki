<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the WackoWiki markup formatter.
 *
 * The formatter turns the source of a page into HTML. The links it produces
 * are markers that the post processor resolves later, therefore the tests
 * assert the output of the formatter itself and not the final HTML of a page.
 *
 * The formatter is the boundary between the wiki and the browser: everything
 * a user types ends up in the HTML of a page. The escaping rules are
 * therefore tested as carefully as the markup rules.
 */
final class WackoFormatterTest extends UnitTestCase
{
	use CreatesWackoEngine;

	private const PAGE_ID = 42;

	public static function inline_formatting_cases(): iterable
	{
		yield 'bold' => ['**bold**', '<strong>bold</strong>'];
		yield 'italic' => ['//italic//', '<em>italic</em>'];
		yield 'underline' => ['__underline__', '<span class="underline">underline</span>'];
		yield 'small' => ['++small++', '<small>small</small>'];
		yield 'cite' => ['!!cite!!', '<span class="cite">cite</span>'];
		yield 'mark' => ['??mark??', '<mark>mark</mark>'];
		yield 'subscript' => [',,sub,,', '<sub>sub</sub>'];
		yield 'superscript' => ['^^super^^', '<sup>super</sup>'];
		yield 'strikethrough' => ['--strike--', '<del>strike</del>'];
	}

	#[DataProvider('inline_formatting_cases')]
	public function test_inline_formatting(string $source, string $expected): void
	{
		self::assertSame($expected . "\n", $this->format($source));
	}

	public function test_plain_text_is_kept(): void
	{
		self::assertSame("plain text\n", $this->format('plain text'));
	}

	public function test_inline_code_is_not_parsed_as_markup(): void
	{
		self::assertSame(
			'<code><!--notypo-->**not bold**<!--/notypo--></code>' . "\n",
			$this->format('##**not bold**##')
		);
	}

	public function test_escaped_text_is_not_parsed_as_markup(): void
	{
		self::assertSame(
			'<!--notypo-->**not bold**<!--/notypo-->' . "\n",
			$this->format('""**not bold**""')
		);
	}

	public function test_an_escaped_action_in_a_cite_after_a_colon(): void
	{
		self::assertSame(
			'Call:<span class="cite"><!--notypo-->{{wanted [page=&quot;PageName&quot;]}}<!--/notypo--></span>' . "\n",
			$this->format('Call:!!""{{wanted [page="PageName"]}}""!!')
		);
	}

	public function test_an_escaped_text_after_a_colon_keeps_its_place(): void
	{
		self::assertSame(
			'<!--link:begin-->Page:Text ==Page:Text<!--link:end--><!--notypo-->a<!--/notypo--> b' . "\n",
			$this->format('Page:Text""a"" b')
		);
	}

	public function test_tilde_escapes_a_wiki_link(): void
	{
		self::assertSame("WikiLink\n", $this->format('~WikiLink'));
	}

	public function test_wiki_link_becomes_a_link_marker(): void
	{
		self::assertSame(
			'<!--link:begin-->WikiLink ==<!--link:end-->' . "\n",
			$this->format('WikiLink')
		);
	}

	public function test_bracket_link_becomes_a_link_marker(): void
	{
		self::assertSame(
			'<!--link:begin-->WikiLink ==WikiLink<!--link:end-->' . "\n",
			$this->format('[[WikiLink]]')
		);
	}

	public function test_bracket_link_keeps_its_label(): void
	{
		self::assertSame(
			'<!--link:begin-->WikiLink ==label text<!--link:end-->' . "\n",
			$this->format('[[Wiki Link|label text]]')
		);
	}

	public function test_parenthesis_link_becomes_a_link_marker(): void
	{
		self::assertSame(
			'<!--link:begin-->WikiLink ==WikiLink<!--link:end-->' . "\n",
			$this->format('((WikiLink))')
		);
	}

	public function test_url_becomes_a_link_marker(): void
	{
		self::assertSame(
			'<!--link:begin-->http://example.com/page ==http://example.com/page<!--link:end-->' . "\n",
			$this->format('http://example.com/page')
		);
	}

	public function test_trailing_punctuation_stays_outside_of_link(): void
	{
		self::assertSame(
			'<!--link:begin-->http://example.com/page ==http://example.com/page<!--link:end-->.' . "\n",
			$this->format('http://example.com/page.')
		);
	}

	public function test_mail_address_becomes_a_link_marker(): void
	{
		self::assertSame(
			'<!--link:begin-->mailto:user@example.com ==mailto:user@example.com<!--link:end-->' . "\n",
			$this->format('mailto:user@example.com')
		);
	}

	public function test_interwiki_link_becomes_a_link_marker(): void
	{
		self::assertSame(
			'<!--link:begin-->wikipedia:Wiki ==wikipedia:Wiki<!--link:end-->' . "\n",
			$this->format('wikipedia:Wiki')
		);
	}

	public function test_a_cite_after_a_colon_is_not_an_interwiki_link(): void
	{
		self::assertSame(
			'Call:<span class="cite">text</span>' . "\n",
			$this->format('Call:!!text!!')
		);
	}

	public static function word_colon_target_cases(): iterable
	{
		yield 'a page name'			=> ['wikipedia:Wiki', 'wikipedia:Wiki', 'wikipedia:Wiki'];
		yield 'a fragment'			=> ['wikipedia:Main_Page#Section', 'wikipedia:Main_Page#Section', 'wikipedia:Main_Page#Section'];
		yield 'a text fragment'		=> ['wikipedia:Foo#:~:text=hello%20world', 'wikipedia:Foo#:~:text=hello%20world', 'wikipedia:Foo'];
		yield 'a query'				=> ['Google:search?q=hello+world', 'Google:search?q=hello+world', 'Google:search?q=hello+world'];
		yield 'an identifier'		=> ['Worldcat:isbn:0123456789', 'Worldcat:isbn:0123456789', 'Worldcat:isbn:0123456789'];
		yield 'a parenthesis'		=> ['wikipedia:Foo_(bar)', 'wikipedia:Foo_(bar)', 'wikipedia:Foo_(bar)'];
		yield 'a telephone number'	=> ['tel:+123456', 'tel:+123456', 'tel:+123456'];
		yield 'a position'			=> ['geo:52.52,13.40', 'geo:52.52,13.40', 'geo:52.52,13.40'];
	}

	#[DataProvider('word_colon_target_cases')]
	public function test_word_colon_targets_keep_their_shapes(string $source, string $token, string $label): void
	{
		self::assertSame(
			'<!--link:begin-->' . $token . ' ==' . $label . '<!--link:end-->' . "\n",
			$this->format($source)
		);
	}

	public function test_file_link_becomes_a_link_marker(): void
	{
		self::assertSame(
			'<!--link:begin-->file:pic.png ==<!--link:end-->' . "\n",
			$this->format('file:pic.png')
		);
	}

	public function test_raw_html_is_escaped_by_default(): void
	{
		$output = $this->format('<b>raw</b>');

		self::assertStringNotContainsString('<b>', $output);
		self::assertStringNotContainsString('</b>', $output);
		self::assertSame(self::escaped('<b>raw</b>') . "\n", $output);
	}

	public function test_raw_html_fence_is_escaped_by_default(): void
	{
		$output = $this->format('<#<b>raw</b>#>');

		self::assertStringNotContainsString('<b>', $output);
		self::assertSame(self::escaped('<#<b>raw</b>#>') . "\n", $output);
	}

	public function test_script_tag_is_escaped_by_default(): void
	{
		$output = $this->format('<script>alert(1)</script>');

		self::assertStringNotContainsString('<script>', $output);
		self::assertStringNotContainsString('</script>', $output);
		self::assertSame(self::escaped('<script>alert(1)</script>') . "\n", $output);
	}

	public function test_markup_characters_are_escaped(): void
	{
		self::assertSame(self::escaped('a < b > c') . "\n", $this->format('a < b > c'));
	}

	public function test_raw_html_is_kept_when_it_is_allowed(): void
	{
		self::assertSame(
			'<!--notypo--><b>raw</b><!--/notypo-->' . "\n",
			$this->format('<#<b>raw</b>#>', ['allow_rawhtml' => true])
		);
	}

	public function test_heading_level_follows_number_of_equal_signs(): void
	{
		self::assertSame(
			'<h1 id="h42-1" class="heading"> Header <a class="self-link" href="#h42-1"></a></h1>' . "\n",
			$this->format('== Header ==')
		);

		self::assertSame(
			'<h3 id="h42-1" class="heading"> Deep <a class="self-link" href="#h42-1"></a></h3>' . "\n",
			$this->format('==== Deep ====')
		);

		self::assertSame(
			'<h6 id="h42-1" class="heading"> Deepest <a class="self-link" href="#h42-1"></a></h6>' . "\n",
			$this->format('======= Deepest =======')
		);
	}

	public function test_heading_anchor_is_numbered(): void
	{
		self::assertSame(
			'<h1 id="h42-1" class="heading"> One <a class="self-link" href="#h42-1"></a></h1>' . "\n" .
			'<h1 id="h42-2" class="heading"> Two <a class="self-link" href="#h42-2"></a></h1>' . "\n",
			$this->format("== One ==\n\n== Two ==")
		);
	}

	public function test_heading_contains_formatted_text(): void
	{
		self::assertSame(
			'<h1 id="h42-1" class="heading"> <strong>bold</strong> <a class="self-link" href="#h42-1"></a></h1>' . "\n",
			$this->format('== **bold** ==')
		);
	}

	public function test_separator_becomes_a_horizontal_rule(): void
	{
		self::assertSame("<hr>\n\n", $this->format('----'));
	}

	public function test_quoted_line_becomes_a_quote(): void
	{
		self::assertSame(
			'<div class="email1 email-odd">' . self::escaped('> quoted') . '</div>' . "\n",
			$this->format("\n> quoted")
		);
	}

	public function test_colored_text_uses_wiki_colors(): void
	{
		self::assertSame(
			'<span class="cl-blue">blue text</span>' . "\n",
			$this->format('!!(blue)blue text!!')
		);
	}

	public function test_x11_color_is_rejected_by_default(): void
	{
		self::assertSame(
			'<span class="cite">(aliceblue)blue text</span>' . "\n",
			$this->format('!!(aliceblue)blue text!!')
		);
	}

	public function test_x11_color_is_accepted_when_it_is_allowed(): void
	{
		self::assertSame(
			'<span class="cl-aliceblue">blue text</span>' . "\n",
			$this->format('!!(aliceblue)blue text!!', ['allow_x11colors' => true])
		);
	}

	public function test_wiki_links_can_be_disabled(): void
	{
		self::assertSame("WikiLink\n", $this->format('WikiLink', ['disable_wikilinks' => true]));
	}

	public function test_bracket_links_can_be_disabled(): void
	{
		self::assertSame(
			'[[' . '<!--link:begin-->WikiLink ==<!--link:end-->' . ']]' . "\n",
			$this->format('[[WikiLink]]', ['disable_bracketslinks' => true])
		);
	}

	public function test_legacy_inline_code_keeps_markup_inside(): void
	{
		self::assertSame(
			'<code>code</code>' . "\n",
			$this->format('##code##', ['legacy_inline_code' => true])
		);
	}

	/**
	 * Run the wacko formatter on the given source.
	 *
	 * @param array<string, mixed> $config Overrides of the database stub.
	 */
	private function format(string $source, array $config = []): string
	{
		$engine = $this->create_engine($config);
		$engine->page = ['page_id' => self::PAGE_ID, 'tag' => 'TestPage'];
		$engine->method = 'show';

		// The formatter wrapper is a script that expects the engine as $this
		// and the source in $text, the same way Wacko::include_buffered()
		// includes it. The formatter returns its result: the output buffer
		// is only read when the formatter wrote something of its own.
		$formatter = function (string $text): string {
			ob_start();
			$buffer_level = ob_get_level();

			try {
				$returned = include dirname(__DIR__, 3) . '/src/formatter/wacko.php';

				if (ob_get_level() === $buffer_level
					&& ob_get_length() === 0
					&& is_string($returned))
				{
					return $returned;
				}

				return (string) ob_get_contents();
			}
			finally {
				ob_end_clean();
			}
		};

		return $formatter->call($engine, $source);
	}

	/**
	 * The escaped form of a text.
	 */
	private static function escaped(string $text): string
	{
		return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
	}
}
