<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatter that applies the typography of the wiki.
 *
 * The formatter replaces the characters of the plain text with the
 * characters of the typography: the quotes, the dashes, the special signs.
 * The text that the formatter must not touch is marked with the comments
 * `notypo`.
 */
final class TypograficaTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public static function special_character_cases(): iterable
	{
		yield 'copyright' => ['(c)', '©'];
		yield 'registered' => ['(r)', '<sup>®</sup>'];
		yield 'trademark' => ['(tm)', '™'];
		yield 'paragraph' => ['(p)', '§'];
		yield 'plus minus' => ['+-', '±'];
		yield 'degrees' => ['12^C', '12°C'];
	}

	#[DataProvider('special_character_cases')]
	public function test_special_characters_are_replaced(string $source, string $expected): void
	{
		self::assertSame($expected, $this->format($source));
	}

	public function test_english_quotes_are_used(): void
	{
		self::assertSame("He\u{00A0}said “hello”", $this->format('He said "hello"'));
	}

	public function test_dash_is_replaced(): void
	{
		self::assertSame("a\u{00A0}– b", $this->format('a - b'));
	}

	public function test_long_dash_is_replaced(): void
	{
		self::assertSame("a\u{00A0}— b", $this->format('a -- b'));
	}

	public function test_short_word_is_glued_to_next_word(): void
	{
		// The word of one or two letters is glued to the next word with a
		// space that does not break: the line must not break there.
		self::assertSame("a\u{00A0}b c", $this->format('a b c'));
	}

	public function test_word_of_three_letters_is_glued_to_next_word(): void
	{
		self::assertSame("word one\u{00A0}two", $this->format('word one two'));
	}

	public function test_text_of_marker_is_not_touched(): void
	{
		$text = '<!--notypo-->He said "hello"<!--/notypo-->';

		self::assertSame($text, $this->format($text));
	}

	public function test_tags_of_html_are_kept(): void
	{
		self::assertSame('<b>bold</b>', $this->format('<b>bold</b>'));
	}

	public function test_empty_text_is_empty(): void
	{
		self::assertSame('', $this->format(''));
	}

	public function test_text_is_trimmed(): void
	{
		self::assertSame('text', $this->format('  text  '));
	}

	public function test_words_with_a_dash_are_not_glued(): void
	{
		// The formatter of the wiki turns the glue of the dashes off: the
		// text of the wiki must not change because of it.
		self::assertSame('some-long-word here', $this->format('some-long-word here'));
	}

	public function test_language_of_page_decides_quotes(): void
	{
		// The page has a language of its own: the rules of the language
		// of the page are used.
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage', 'page_lang' => 'de'];
		$engine->user_lang = 'en';

		self::assertSame(
			"He\u{00A0}said «hello»",
			$this->run_formatter($engine, 'typografica', 'He said "hello"')
		);
	}

	public function test_language_of_resynced_page_is_used(): void
	{
		// The maintenance of the wiki compiles the pages without a page
		// of their own: the language of the resynced page decides the
		// rules of the typography.
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];
		$engine->resync_page_lang = 'de';
		$engine->user_lang = 'en';

		self::assertSame(
			"He\u{00A0}said «hello»",
			$this->run_formatter($engine, 'typografica', 'He said "hello"')
		);
	}

	/**
	 * Run the formatter on the given source.
	 */
	private function format(string $source): string
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage', 'page_lang' => 'en'];
		$engine->user_lang = 'en';

		return $this->run_formatter($engine, 'typografica', $source);
	}
}
