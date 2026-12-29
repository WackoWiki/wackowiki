<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the multibyte string helpers.
 *
 * The helpers of src/lib/mb_extends/mb_extends.php extend the native
 * multibyte string functions of PHP. For plain ASCII the result has to be
 * the result of the native function, which makes the native function the
 * reference for the tests. The helpers that the native functions of PHP
 * 8.4 provide (mb_trim(), mb_str_pad(), mb_ucfirst(), …) are used directly
 * and are not tested here.
 */
final class MbExtendsTest extends UnitTestCase
{
	/*
	 * utf8_ucwords()
	 */

	public function test_ucwords_capitalizes_every_word_like_native_function(): void
	{
		foreach (['hello world', 'HELLO WORLD', "hello\tworld", "hello\nworld", '', 'a b  c'] as $string)
		{
			self::assertSame(ucwords($string), utf8_ucwords($string));
		}
	}

	public function test_ucwords_capitalizes_a_multibyte_character(): void
	{
		self::assertSame('Äbc Öbc', utf8_ucwords('äbc öbc'));
	}

	/*
	 * utf8_count_chars()
	 */

	public function test_count_chars_counts_every_byte_value(): void
	{
		$counts = utf8_count_chars('aab', 0);

		self::assertSame(2, $counts['a']);
		self::assertSame(1, $counts['b']);
		self::assertSame(0, $counts['c']);
	}

	public function test_count_chars_uses_character_as_key(): void
	{
		// The helper names the keys after the character, so that the count of
		// a character can be read directly.
		self::assertSame(['/' => 2], array_intersect_key(utf8_count_chars('a//b', 1), ['/' => 0]));
	}

	public function test_count_chars_skips_multibyte_characters(): void
	{
		// A multibyte character is not a byte value, it is not counted.
		$counts = utf8_count_chars('äa', 0);

		self::assertSame(1, $counts['a']);
		self::assertSame(0, $counts["\xC3"]);
	}

	public function test_count_chars_returns_used_characters_in_mode_three(): void
	{
		self::assertSame(count_chars('abc', 3), utf8_count_chars('abc', 3));
	}

	public function test_count_chars_returns_unused_characters_in_mode_four(): void
	{
		self::assertSame(count_chars('abc', 4), utf8_count_chars('abc', 4));
	}

	/*
	 * utf8_word_count()
	 */

	public function test_word_count_counts_words_like_native_function(): void
	{
		foreach (['hello world', 'hello, world', 'one', 'a-b_c'] as $string)
		{
			self::assertSame(str_word_count($string), utf8_word_count($string));
		}
	}

	public function test_word_count_is_zero_for_a_string_without_a_word(): void
	{
		self::assertSame(0, utf8_word_count(''));
		self::assertSame(0, utf8_word_count('   '));
		self::assertSame(0, utf8_word_count('-'));
		self::assertSame(0, utf8_word_count('_'));
	}

	public function test_word_count_counts_multibyte_words_and_numbers(): void
	{
		self::assertSame(2, utf8_word_count('Ärger über'));
		self::assertSame(2, utf8_word_count('123 456'));
	}

	/*
	 * utf8_wordwrap()
	 */

	public function test_wordwrap_breaks_text_at_given_width(): void
	{
		self::assertSame(
			"The quick brown fox\njumps over the lazy\ndog\n",
			utf8_wordwrap('The quick brown fox jumps over the lazy dog', 20, "\n", true)
		);
	}

	public function test_wordwrap_keeps_words_whole_without_cut(): void
	{
		// Without the cut a word that is longer than the width is moved to
		// the next line instead of being divided.
		self::assertSame(
			"supercalifragilisticexpialidocious",
			utf8_wordwrap('supercalifragilisticexpialidocious', 10)
		);
	}

	public function test_wordwrap_cuts_a_long_word_when_it_is_asked_to(): void
	{
		self::assertSame(
			"supercalif\nragilistic\nexpialidoc\nious\n",
			utf8_wordwrap('supercalifragilisticexpialidocious', 10, "\n", true)
		);
	}

	public function test_wordwrap_counts_characters_and_not_bytes(): void
	{
		$result = utf8_wordwrap('Ärger über Bäume und Wörter', 10, "\n", true);

		self::assertSame("Ärger über\nBäume und\nWörter\n", $result);

		foreach (explode("\n", trim($result)) as $line)
		{
			self::assertLessThanOrEqual(10, mb_strlen($line));
		}
	}

	public function test_wordwrap_uses_given_break(): void
	{
		self::assertSame(
			"supercalif|ragilistic|expialidoc|ious|",
			utf8_wordwrap('supercalifragilisticexpialidocious', 10, '|', true)
		);
	}

	public function test_wordwrap_keeps_a_text_that_is_shorter_than_width(): void
	{
		self::assertSame('short', utf8_wordwrap('short', 20));
		self::assertSame('', utf8_wordwrap('', 20));
	}
}
