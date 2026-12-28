<?php

/*
 * assorted utility functions used throughout wackowiki
 */

if (!defined('IN_WACKO'))
{
	exit;
}

class Ut
{
	static function untag(string $xml, string $tag): string
	{
		$z = strpos ($xml, '<' . $tag . '>');

		if ($z !== false)
		{
			$z += strlen ($tag) + 2;
			$z2 = strpos ($xml, '</' . $tag . '>');

			if ($z2 !== false)
			{
				$final = substr ($xml, $z, $z2 - $z);

				if (str_starts_with($final, '<![CDATA['))
				{
					$final = substr($final, 9);
					$final = substr($final, 0, strlen($final) - 3);
				}

				return $final;
			}
		}

		return '';
	}

	/*
	 * Escape a value for the SQL of SQLite.
	 *
	 * The rules are the rules of SQLite3::escapeString(): only the quote
	 * is a special character, the backslash is not.
	 */
	static function escape_sqlite(string $string): string
	{
		return strtr($string, [
			"'"	=> "''",
		]);
	}

	/*
	 * Escape a value for a standard-conforming string of PostgreSQL.
	 *
	 * A quote is doubled. Backslashes and line breaks keep their literal
	 * meaning; MySQL's backslash escapes would change the value. PostgreSQL
	 * rejects a null byte in a text value instead of silently changing it.
	 */
	static function escape_pgsql(string $string): string
	{
		return strtr($string, [
			"'"	=> "''",
		]);
	}

	/*
	 * Escape a value for the SQL of MySQL.
	 *
	 * The rules are the rules of mysqli_real_escape_string(): the null
	 * byte is a "\0", the end of the file is a "\Z".
	 */
	static function escape_mysql(string $string): string
	{
		return strtr($string, [
			"\x00"	=> '\0',
			"\n"	=> '\n',
			"\r"	=> '\r',
			'\\'	=> '\\\\',
			"'"		=> "\'",
			'"'		=> '\"',
			"\x1a"	=> '\Z'
		]);
	}

	/*
	 * str_replace('%1', ...) replacer:
	 * e.g. perc_replace('one = %1, three = %3, two = %2', 11, 22, 33)
	 */
	/**
	 * Replace the placeholders of a text with the values of the call.
	 *
	 * @param string	$text		The text that holds the placeholders.
	 * @param mixed	...$values	The values of the placeholders.
	 */
	static function perc_replace(string $text = '', mixed ...$values): string
	{
		// The placeholder is a number (%1 is the first value), the values
		// are a list: the number of the placeholder is the offset of the
		// value.
		$args = array_merge([$text], $values);

		$result = preg_replace_callback(
			'/%[1-9]/',
			function ($x) use ($args)
			{
				$i = $x[0][1];

				return $i < count($args)? self::text($args[(int) $i]) : $x[0];
			},
			$text
		);

		return $result ?? '';
	}

	// Generate random token of defined $length that satisfy the complexity rules:
	// containing n > 0 of uppercase ($uc), lowercase ($lc), digits ($di) and symbols ($sy).
	// The token complexity can be defined in $token_complexity :
	//		$token_complexity = 2 -- token consists of uppercase, lowercase, digits
	//		$token_complexity = 3 -- token consists of uppercase, lowercase, digits and symbols
	// default complexity is safe alphanumeric
	static function random_token(int $length = 10, int $token_complexity = 2): string
	{
		/** @var list<string> $syms */
		static $syms = [
			'abcdefghijklmnopqrstuvwxyz',
			'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
			'0123456789',
			'-_!@#%^&*(){}[]|~',
		];

		if ($token_complexity >= ($n = count($syms)))
		{
			$token_complexity = $n - 1;
		}
		else if ($token_complexity < 0)
		{
			$token_complexity = 0;
		}

		for (;;)
		{
			$used		= [];
			$token		= '';
			$complexity	= 0;

			for ($i = 0; $i < $length; $i++)
			{
				$class = Ut::rand(0, $token_complexity);
				$token .= $syms[$class][Ut::rand(0, strlen($syms[$class]) - 1)];

				if (!isset($used[$class]))
				{
					$used[$class] = 1;
					++$complexity;
				}
			}

			if ($complexity >= $token_complexity)
			{
				return $token;
			}
		}
	}

	// convert any php value to string
	// can be safely used json-alike:
	//		$str = stringify($some, 1, 0); // $full set to 0 to return false if non-serializable data found
	//		if ($str === false) error, some non-serializable types found
	//		$some = eval("return $str;")
	static function stringify(mixed $x, int $compact = 0, int $full = 1): string|false
	{
		if (is_null($x))				return 'NULL';
		if (is_bool($x))				return $x? 'true' : 'false';
		if (is_int($x) || is_float($x)) return (string) $x;
		if (is_array($x))
		{
			$array = [];
			$i = 0;

			foreach ($x as $k => $v)
			{
				if (($v = Ut::stringify($v, $compact, $full)) === false)
				{
					return false;
				}

				// BTW in php array keys can be of integer or string type ONLY
				if (is_int($k))
				{
					if ($i == $k)
					{
						++$i;
						$array[] = $v;
						continue;
					}

					if ($k > $i)
					{
						$i = $k + 1;
					}
				}
				else
				{
					// The key of an array is a string here: the helper
					// answers with a text.
					$key = Ut::stringify($k);
					$k = $key === false? '' : $key;
				}

				$array[] = $k . ($compact? '=>' : ' => ') . $v;
			}

			return '[' . implode(($compact? ',' : ', '), $array) . ']';
		}

		if (is_string($x))
		{
			if (preg_match('/[\x00-\x1f\x7f]/', $x))
			{
				return '"' . addcslashes($x, "\0..\37\"\\$") . '"';
			}
			else
			{
				return "'" . preg_replace('/\\\\(?=[\\\\\'])|\\\\$|\'/', '\\\\\\0', $x) . "'";
			}
		}

		if (!$full)						return false;
		if (is_object($x))				return '*CLASS:' . get_class($x) . '*';
		if (is_resource($x))			return '*RESOURCE:' . get_resource_type($x) . '*';

		return '*UNKNOWN*';
	}

	// legacy from wacko class
	static function debug_print_r(mixed $array): void
	{
		echo '<pre>';
		print_r($array);
		echo '</pre>' . "\n";
	}

	/**
	 * Write the values of the call into the debug file of the wiki.
	 *
	 * @param mixed	...$args	The values that the caller wants to see.
	 */
	static function dbg(mixed ...$args): void
	{
		static $running = 1;

		if ($running)
		{
			$trace	= debug_backtrace();
			$callee	= (isset($trace[0]['file']) && str_contains($trace[0]['file'], 'class/ut.php'))
						? ($trace[1] ?? $trace[0])
						: $trace[0];
			$dir	= dirname(__FILE__, 2) . '/';
			$file	= $callee['file'] ?? '';
			$line	= $callee['line'] ?? 0;
			$tag	= str_replace($dir, '', $file) . ':' . $line . ': ';

			$values	= [];

			foreach ($args as $arg)
			{
				if (!is_string($arg) || $arg === '' || preg_match('/[\x00-\x1f\x7f]/', $arg))
				{
					// The helper knows every kind of value: the text of
					// an argument is never false here.
					$text = Ut::stringify($arg);
					$arg = $text === false? '' : $text;
				}

				$values[] = $arg;
			}

			$running = @file_put_contents('DEBUG', date('ymdHis ') . $tag . implode(' ', $values) . "\n", FILE_APPEND);
		}
	}

	/**
	 * The trace of the call as a text.
	 *
	 * @param list<array<string, mixed>>|null	$trace	The frames of the trace.
	 */
	static function backtrace(?array $trace = null): string
	{
		$trace ??= debug_backtrace();

		$list = [];
		$dir = dirname(__FILE__, 2) . '/';

		foreach ($trace as $i => $frame)
		{
			$function	= $frame['function'] ?? null;
			$class		= $frame['class'] ?? null;
			$file		= $frame['file'] ?? null;
			$line		= $frame['line'] ?? null;

			if (is_string($function) && $i)
			{
				$list[] = (is_string($class)? $class . '::' : '') . $function;
			}

			if (is_string($file))
			{
				$list[] = str_replace($dir, '', $file) . ':' . (is_int($line)? $line : 0);
			}
		}

		return implode(' -> ', array_reverse($list));
	}

	// helper for error diags in classes: return file:line from where class method called from out of class
	static function callee(string $class_filter): string
	{
		$bt		= debug_backtrace();
		$dir	= dirname(__FILE__, 2) . '/';
		$res	= '?';

		foreach ($bt as $frame)
		{
			if (fnmatch($class_filter, (string) ($frame['class'] ?? '')) && isset($frame['file']))
			{
				$res = str_replace($dir, '', $frame['file']) . ':' . ($frame['line'] ?? 0);
			}
		}

		return $res;
	}

	// join_path('/home/sts', 'dev/', './a.c')  ==> '/home/sts/dev/a.c'
	// removes .. from path - if .. is a first element in result - return FALSE
	// never emits trailing /
	/**
	 * Join the parts of a path.
	 *
	 * A part of the path that is not there (the environment of the system
	 * does not answer) is the empty text.
	 *
	 * @param string|list<string>|false	$first		The first part of the path (or the list of the parts).
	 * @param string|false				...$rest	The other parts of the path.
	 */
	static function join_path(string|array|false $first = [], string|false ...$rest): string|false
	{
		$args = is_array($first)? $first : array_merge([$first], $rest);

		$parts		= [];
		$absolute	= -1;

		foreach ($args as $arg)
		{
			$arg = $arg === false? '' : $arg;

			if ($absolute === -1 && $arg !== '')
			{
				$absolute = ($arg[0] == '/');
			}

			$parts = array_merge($parts, explode('/', $arg));
		}

		$n = count($parts);

		for ($from = $to = 0; $from < $n;)
		{
			if (($part = $parts[$from++]) == '..')
			{
				if (--$to < 0)
				{
					return false;
				}
			}
			else if (!($part === '' || $part === '.'))
			{
				$parts[$to++] = $part;
			}
		}

		$path = implode('/', array_slice($parts, 0, $to));

		if ($absolute === true)
		{
			$path = '/' . $path;
		}
		else if ($path === '')
		{
			$path = '.';
		}

		return $path;
	}

	/**
	 * The path of a file of the wiki.
	 *
	 * The path of a file of the wiki never leaves the root of the wiki: the
	 * parts of the path that would leave it are dropped. The path of a file
	 * that leaves the root is an empty text: there is no such file.
	 *
	 * @param string|list<string>	$first		The first part of the path (or the list of the parts).
	 * @param string				...$rest	The other parts of the path.
	 */
	static function file_path(string|array $first = [], string ...$rest): string
	{
		$path = Ut::join_path($first, ...$rest);

		return $path === false ? '' : $path;
	}

	// file_glob($directory, '{,.}*') --> returns list of all files (not directories)
	/**
	 * The files of a directory.
	 *
	 * @param string		$directory	The directory of the files.
	 * @param string|null	$mask		The mask of the names of the files.
	 *
	 * @return array<int, string>	The names of the files.
	 */
	static function file_glob(string $directory, ?string $mask = null): array
	{
		$path = $mask === null? Ut::join_path($directory) : Ut::join_path($directory, $mask);

		if ($path === false)
		{
			return [];
		}

		return array_filter(Ut::expand_braces($path),
			function ($x)
			{
				return !str_ends_with($x, '/');
			});
	}

	/**
	 * The names that the braces of a pattern stand for.
	 *
	 * @param string	$text	The pattern with the braces.
	 *
	 * @return list<string>	The names of the files.
	 */
	static function expand_braces(string $text): array
	{
		if (preg_match('/^(.*?)\{([^{}]*)\}(.*)$/', $text, $match))
		{
			$res = [];

			foreach (explode(',', $match[2]) as $part)
			{
				$res = array_merge($res, Ut::expand_braces($match[1] . $part . $match[3]));
			}

			return $res;
		}

		$files = glob($text, GLOB_MARK | GLOB_NOSORT);

		return $files === false? [] : $files;
	}

	// delete all (or older than $ttl seconds) files in directory
	static function purge_directory(string $directory, int $ttl = 0, string $mask = '*'): int
	{
		$n		= 0;
		$past	= time() - $ttl;

		clearstatcache();

		foreach (Ut::file_glob($directory, $mask) as $file)
		{
			if ((!$ttl || filemtime($file) < $past) && unlink($file))
			{
				++$n;
			}
		}

		return $n;
	}

	/**
	 * The text of a value, safe to show in a html page.
	 *
	 * The wiki shows the values of the request and of the database: they
	 * are not always a text.
	 *
	 * @param mixed		$string			The value that the wiki wants to show.
	 * @param bool		$double_encode	Whether the entities of the text are encoded again.
	 * @param string		$charset		The character set of the text.
	 */
	static function html(mixed $string, bool $double_encode = true, string $charset = HTML_ENTITIES_CHARSET): string
	{
		if (empty($string) && $string !== '0')
		{
			return '';
		}

		return htmlspecialchars(self::text($string), ENT_QUOTES  | ENT_SUBSTITUTE | ENT_HTML5, $charset, $double_encode);
	}

	/**
	 * The text of a value.
	 *
	 * @param mixed	$data	The value that the caller wants to store.
	 * @param int		$options	The options of the encoder of JSON.
	 */
	static function serialize(mixed $data, int $options = 0): string
	{
		if (!($text = json_encode($data, $options | JSON_UNESCAPED_SLASHES)))
		{
			// json_encode can fail due to utf8 miscoding, so fallback..
			$text = serialize($data);
		}

		return $text;
	}

	/**
	 * The value of a text.
	 *
	 * @param string|false	$text	The text that the caller wants to read.
	 *
	 * @return mixed	The value of the text.
	 */
	static function unserialize(string|false $text): mixed
	{
		if ($text === false)
		{
			return null;
		}

		return
			(substr($text, 1, 1) === ':' && ctype_lower($text[0] ?? ''))
				? unserialize($text)
				: json_decode($text, true);
	}

	static function random_bytes(int $length): string
	{
		if ($length <= 0)
		{
			return '';
		}

		if (function_exists('random_bytes'))
		{
			$bytes = @random_bytes($length); // we can live with bad randomness source exception

			if ($bytes)
			{
				return $bytes;
			}
		}

		$sha = '';

		if (function_exists('openssl_random_pseudo_bytes'))
		{
			$strong = false;
			$bytes = openssl_random_pseudo_bytes($length, $strong);

			if ($bytes && $strong)
			{
				return $bytes;
			}

			$sha = $bytes;
		}

		if ($fp = @fopen('/dev/urandom', 'rb'))
		{
			$sha .= fread($fp, $length);
			fclose($fp);
		}

		$sha .= microtime(true);

		$rnd = '';
		for ($i = 0; $i < $length; $i++)
		{
			$sha  = hash('sha256', $sha . mt_rand());
			// The hash holds hexadecimal characters: two of them are the
			// code point of a byte of the random text.
			$codepoint = (int) hexdec(substr($sha, mt_rand(0, 62), 2));

			if ($codepoint >= 0 && $codepoint <= 255)
			{
				$rnd .= chr($codepoint);
			}
		}

		return $rnd;
	}

	// checks if the parameter is an empty string or a string containing only whitespace
	static function is_blank(?string $str): bool
	{
		return $str !== null && (ctype_space($str) || $str === '');
	}

	static function is_empty(mixed $val): bool
	{
		return $val === '' || $val === null || $val === false;
	}

	/**
	 * Read a scalar value as text.
	 *
	 * @param mixed		$value		The value to read.
	 * @param string	$default	The value to use for a non-scalar input.
	 */
	static function text(mixed $value, string $default = ''): string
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

	/**
	 * Read a scalar value as text, preserving null.
	 *
	 * @param mixed $value The value to read.
	 */
	static function nullable_text(mixed $value): ?string
	{
		if ($value === null)
		{
			return null;
		}

		if (is_string($value))
		{
			return $value;
		}

		if (is_int($value) || is_float($value) || is_bool($value))
		{
			return (string) $value;
		}

		return null;
	}

	/**
	 * Read a numeric value as an integer.
	 *
	 * @param mixed	$value		The value to read.
	 * @param int		$default	The value to use for a non-numeric input.
	 */
	static function integer(mixed $value, int $default = 0): int
	{
		if (is_int($value))
		{
			return $value;
		}

		if (is_bool($value))
		{
			return $value ? 1 : 0;
		}

		if (is_float($value) && is_finite($value))
		{
			return (int) $value;
		}

		if (is_string($value) && is_numeric($value))
		{
			return (int) $value;
		}

		return $default;
	}

	/**
	 * Read a value as a boolean.
	 *
	 * @param mixed	$value		The value to read.
	 * @param bool	$default	The value to use for an unsupported input.
	 */
	static function flag(mixed $value, bool $default = false): bool
	{
		if (is_bool($value))
		{
			return $value;
		}

		if (is_int($value) || is_float($value))
		{
			return $value != 0;
		}

		if (is_string($value))
		{
			$flag = filter_var($value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);

			return $flag ?? $default;
		}

		return $default;
	}

	/**
	 * Read a value as an array.
	 *
	 * @param mixed				$value		The value to read.
	 * @param array<array-key, mixed>	$default	The value to use for a non-array input.
	 *
	 * @return array<array-key, mixed>
	 */
	static function array(mixed $value, array $default = []): array
	{
		return is_array($value) ? $value : $default;
	}

	/**
	 * Read a value as an array with named text values.
	 *
	 * Values that are not texts are not part of the result. The helper is a
	 * boundary between an untyped document or request and the code that needs
	 * a map of names to texts.
	 *
	 * @param mixed $value The value to read.
	 *
	 * @return array<string, string>
	 */
	static function string_array(mixed $value): array
	{
		if (!is_array($value))
		{
			return [];
		}

		$array = [];

		foreach ($value as $key => $item)
		{
			if (is_string($item))
			{
				$array[(string) $key] = $item;
			}
		}

		return $array;
	}

	static function intval(mixed $number, bool $fail_open = false): int
	{
		if (is_numeric($number))
		{
			$number += 0;
		}

		if (is_float($number) && $number > ~PHP_INT_MAX && $number < PHP_INT_MAX)
		{
			$number = (int) $number;
		}

		if (is_int($number))
		{
			return $number;
		}

		if ($fail_open)
		{
			return 0;
		}

		throw new TypeError('Expected an integer');
	}

	// check whether the string is in UTF-8
	function is_utf8(?string $string): bool
	{
		if ($string === null)
		{
			return false;
		}

		return preg_match('~~u', $string) === 1;
	}

	// from Random_* Compatibility Library
	// Copyright (c) 2015 Paragon Initiative Enterprises
	static function rand(int $min, int $max): int
	{
		$min = Ut::intval($min);
		$max = Ut::intval($max);

		if ($min > $max)
		{
			throw new Error('Minimum value must be less than or equal to the maximum value');
		}

		// The range between the two bounds is too big for the integer of
		// PHP when the subtraction of the bounds overflows: every byte of
		// the integer is random then.
		if ($min < 0 && $max > PHP_INT_MAX + $min)
		{
			$bytes = PHP_INT_SIZE;
			$mask = ~0;
			$valueShift = 0;
		}
		else
		{
			$range = $max - $min;

			if ($range == 0)
			{
				return $min;
			}

			$bits = $bytes = $mask = 0;

			while ($range > 0)
			{
				if ($bits % 8 === 0)
				{
					++$bytes;
				}

				++$bits;
				$range >>= 1;
				$mask = ($mask << 1) | 1;
			}

			$valueShift = $min;
		}

		$attempts = 0;

		do
		{
			if ($attempts++ > 128)
			{
				throw new Exception('RNG is broken - too many rejections');
			}

			$randomByteString = Ut::random_bytes($bytes);

			$val = 0;

			for ($i = 0; $i < $bytes; ++$i)
			{
				$val |= ($val << 8) ^ ord($randomByteString[$i]);
			}

			$val &= $mask;
			$val += $valueShift;

		}
		while ($val > $max || $val < $min);

		return $val;
	}

	// rfc822/rfc1123 UTC date format used everywhere in http
	// current time by default, or looong ago date for -1
	static function http_date(int|string|false|null $time = null): string
	{
		return gmdate('D, d M Y H:i:s',
			Ut::is_empty($time)? time() : ($time < 0? 444444444 : (int) $time)) . ' GMT';
	}

	static function http64_encode(string|false $data): string
	{
		return strtr(rtrim(base64_encode($data === false? '' : $data), '='), '+/', '-_');
	}

	static function http64_decode(string $data): string|false
	{
		return base64_decode(strtr($data, '-_', '+/'));
	}

	// demangle href()-built links for use out of html context (e.g. plain text emails)
	static function amp_decode(string $text): string
	{
		return str_replace('&amp;', '&', $text);
	}

	static function strip_all_tags(?string $string, bool $remove_nl = false): string
	{
		$text = preg_replace('@<(script|style)[^>]*?>.*?</\\1>@usi', '', $string ?? '');

		if (!is_string($text))
		{
			$text = $string ?? '';
		}

		$text = strip_tags($text);

		if ($remove_nl)
		{
			$collapsed = preg_replace('/[\r\n\t ]+/u', ' ', $text);

			if (is_string($collapsed))
			{
				$text = $collapsed;
			}
		}

		return trim($text);
	}

	static function strip_spaces(mixed $text): string
	{
		return str_replace([' ', "\t", "\r", "\n", "\x0b", "\0"], '', self::text($text));
	}

	static function strip_controls(mixed $text): string
	{
		$text = preg_replace('/[\x00-\x1F\x7F]/', '', str_replace("\t", ' ', self::text($text)));

		return $text ?? '';
	}

	// TODO not utf8 compatible! :)
	static function urlencode(string $regex, mixed $text): string
	{
		if (empty($text))
		{
			return '';
		}

		// The callback of PHP answers with the match. The match is a string,
		// or an array with the match when the match is a single non-ascii
		// char, i.e. russian letter (the first index of the array is the
		// match, the first index of the string is its first byte).
		$result = preg_replace_callback(
			$regex,
			function ($ch)
			{
				$match = $ch[0];

				if (strlen($match) == 1)
				{
					return '%' . bin2hex($match);
				}

				return '';
			},
			self::text($text));

		return $result ?? '';
	}

	// query uri part assignment encoder, strictly on rfc3986 3.4 charset, without = and & and + (possible space) and ' (possible quote:)
	static function qencode(string $name, mixed $value): string
	{
		/** @var string $rfc3986 */
		static $rfc3986 = '#[^a-zA-Z\d._~/?:@!$()*,;-]#';
		return static::urlencode($rfc3986, $name) . '=' . static::urlencode($rfc3986, $value);
	}

	static function shorten_string(string $string, int $maxlen = 80): string
	{
		return (mb_strlen($string) > $maxlen)?  mb_substr($string, 0, 30) . '[...]' . mb_substr($string, -20) : $string;
	}

	// converts shorthand byte notation to integer form
	static function shorthand_to_int(?string $string = '', int $default = -1 ): int
	{
		$string = trim($string ?? '');

		if ($string === '')
		{
			return $default;
		}

		$last	= $string[strlen($string ) - 1];
		$val	= intval($string);

		return match($last) {
			'g', 'G' => $val *= 1024 * 1024 * 1024,
			'm', 'M' => $val *= 1024 * 1024,
			'k', 'K' => $val *= 1024,
			// a plain byte value, e.g. "0" or "-1" as reported by php.ini
			default => $val,
		};
	}

	static function normalize(string $string, int $form = Normalizer::FORM_C): string|false
	{
		return normalizer_normalize($string, $form);
	}

	static function translit(?string $string, bool $case_folding = true): string|false
	{
		$lower = $case_folding ? 'Lower()' : '';

		return transliterator_transliterate(
			"Any-Latin;
			Latin-ASCII;
			[\u0100-\u7fff] remove;
			$lower",
			$string ?? '');
	}

	/**
	 * The size of an image.
	 *
	 * @param string	$path	The name of the file of the image.
	 *
	 * @return array{width: int, height: int, type: int|string}|false	The size of the image, false when the file is not an image.
	 */
	static function get_image_dimensions(string $path): array|false
	{
		// 1. Fast path — GD supports most formats
		$info = @getimagesize($path);

		if ($info !== false)
		{
			return ['width' => $info[0], 'height' => $info[1], 'type' => $info[2]];
		}

		// 2. Detect JXL via magic bytes. A missing or unreadable file must
		// return false: fread() on a failed fopen() is a TypeError, and the
		// installer calls this while building the database and would die
		// with no message after the version check.
		$fh = @fopen($path, 'rb');

		if ($fh === false)
		{
			return false;
		}

		$header = fread($fh, 12);
		fclose($fh);

		if (!is_string($header) || $header === '')
		{
			return false;
		}

		$is_jxl =
			   str_starts_with($header, "\xFF\x0A")
			|| str_starts_with($header, "\x00\x00\x00\x0C\x4A\x58\x4C\x20\x0D\x0A\x87\x0A");

		if (!$is_jxl)
		{
			return false;
		}

		// 3. JXL detected — need Imagick
		if (!extension_loaded('imagick'))
		{
			error_log("JXL detected but imagick extension not loaded: $path");

			return false;
		}

		// 4. Use Imagick (pingImage = header-only, no full decode)
		try
		{
			$im = new Imagick();
			$im->pingImage($path);
			$w = $im->getImageWidth();
			$h = $im->getImageHeight();
			$im->clear();

			return ['width' => $w, 'height' => $h, 'type' => 'jxl'];
		}
		catch (ImagickException $e)
		{
			error_log("Imagick JXL failure for $path: " . $e->getMessage());

			return false;
		}
	}
}
