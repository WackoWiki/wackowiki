<?php

/*
 * additional multibyte string functions used throughout wackowiki
 */

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * UTF-8 aware replacement for wordwrap().
 *
 * The text is broken at the given width. Without the cut a word that is
 * longer than the width is moved to the next line, with the cut it is
 * divided. The break is appended to the last line as well.
 *
 * @see https://php.net/wordwrap
 */
function utf8_wordwrap(string $string, int $width = 75, string $break = "\n", bool $cut = false): string
{
	if ($cut)
	{
		// Match anything 1 to $width chars long followed by whitespace or EOS,
		// otherwise match anything $width chars long
		$search		= '/(.{1,' . $width . '})(?:\s|$)|(.{' . $width . '})/uS';
		$replace	= '$1$2' . $break;
	}
	else
	{
		// Anchor the beginning of the pattern with a lookahead
		// to avoid crazy backtracking when words are longer than $width
		$search		= '/(?=\s)(.{1,' . $width . '})(?:\s|$)/uS';
		$replace	= '$1' . $break;
	}

	return preg_replace($search, $replace, $string) ?? $string;
}

/**
 * UTF-8 aware alternative to ucwords().
 *
 * Uppercase the first character of each word in a string. A word is a run of
 * characters that are not whitespace; the whitespace characters are the same
 * ones the native ucwords() uses (form feed, horizontal tab, vertical tab,
 * line feed, carriage return, space).
 *
 * @see https://php.net/ucwords
 */
function utf8_ucwords(string $str): string
{
	return preg_replace_callback('/[^\x0c\x09\x0b\x0a\x0d\x20]+/u', static function (array $matches): string {
		return mb_ucfirst($matches[0]);
	}, $str) ?? $str;
}

/**
 * UTF-8 aware count_chars().
 *
 * The keys of the result hold the character and not its byte value, so that
 * the count of a character can be read directly. A multibyte character is
 * not a byte value and is therefore not counted.
 *
 * @see http://php.net/count_chars
 *
 * @return array<array-key, int>|string	The counts of the characters or the string of the characters.
 */
function utf8_count_chars(string $string, int $mode = 0): array|string
{
	$result = array_combine(range(0, 255), array_fill(0, 256, 0));

	for ($i = 0, $size = mb_strlen($string); $i < $size; $i++)
	{
		$char = mb_substr($string, $i, 1);

		if (strlen($char) > 1)
		{
			continue;
		}

		$code = ord($char);

		$result[$code]++;
	}

	switch ($mode)
	{
		case 1: // same as 0 but only byte-values with a frequency greater than zero are listed.
			foreach ($result as $key => $value)
			{
				if ($value == 0)
				{
					unset($result[$key]);
				}
			}
			break;
		case 2: // same as 0 but only byte-values with a frequency equal to zero are listed.
			foreach ($result as $key => $value)
			{
				if ($value > 0)
				{
					unset($result[$key]);
				}
			}
			break;
		case 3: // a string containing all unique characters is returned.
			$build_string = '';

			foreach ($result as $key => $value)
			{
				if ($value > 0)
				{
					$build_string .= chr($key);
				}
			}

			return $build_string;
		case 4: // a string containing all not used characters is returned.
			$build_string = '';

			foreach ($result as $key => $value)
			{
				if ($value == 0)
				{
					$build_string .= chr($key);
				}
			}

			return $build_string;
	}

	// change key names...
	$chars = [];

	foreach ($result as $key => $value)
	{
		$chars[chr($key)] = $value;
	}

	return $chars;
}

/**
 * UTF-8 aware replacement for str_word_count().
 *
 * Counts the number of words in the UTF-8 string. A word is a run of
 * letters, digits, hyphens and underscores.
 *
 * @see https://php.net/str_word_count
 */
function utf8_word_count(string $string): int
{
	$string	= (string) preg_replace('/[^\p{L}\p{Nd}\-_]+/u', '-', $string);
	$string	= trim($string, '_-');

	if ($string === '')
	{
		return 0;
	}

	return count(explode('-', $string));
}
