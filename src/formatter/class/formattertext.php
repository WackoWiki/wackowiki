<?php

/**
 * Text normalization and HTML escaping of the formatter package.
 *
 * The formatter classes use these helpers instead of the wiki utility class so
 * the parser keeps the same escaping contract in a standalone host.
 */
final class FormatterText
{
	/**
	 * Escape a value for an HTML text node or attribute.
	 *
	 * @param mixed	$value			The value that is escaped.
	 * @param bool	$double_encode	Whether existing entities are encoded again.
	 * @param string	$charset		The encoding of the text.
	 */
	public static function html(mixed $value, bool $double_encode = true, string $charset = 'UTF-8'): string
	{
		if (empty($value) && $value !== '0')
		{
			return '';
		}

		return htmlspecialchars(
			self::text($value),
			ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5,
			$charset,
			$double_encode
		);
	}

	/**
	 * Read a scalar value as text.
	 *
	 * @param mixed		$value		The value to read.
	 * @param string	$default	The value to use for a non-scalar input.
	 */
	public static function text(mixed $value, string $default = ''): string
	{
		if (is_string($value))
		{
			return $value;
		}

		if (is_int($value) || is_float($value) || is_bool($value))
		{
			return (string) $value;
		}

		return $default;
	}
}
