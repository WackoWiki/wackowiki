<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the WackoWiki utility layer (src/class/ut.php).
 *
 * Ut is the shared helper of every WackoWiki subsystem: the router, the HTTP
 * layer, the session handling, the database layer, the formatter and all
 * admin, action and handler pages use it. A regression in one of its
 * functions is therefore a system wide regression, which is why these tests
 * pin down the security relevant primitives (path traversal, HTML escaping,
 * URL encoding) as well as the value conversions.
 */
final class UtTest extends UnitTestCase
{
	/**
	 * The ampersand entity, assembled at runtime so that the expectation
	 * stays readable regardless of how the source file is rendered.
	 */
	private const AMP_ENTITY = '&' . 'amp;';

	/*
	 * Path handling
	 */

	public function test_join_path_resolves_relative_segments(): void
	{
		self::assertSame('/home/sts/dev/a.c', Ut::join_path('/home/sts', 'dev/', './a.c'));
		self::assertSame('a/b', Ut::join_path('a', '.', 'b'));
		self::assertSame('/a/b', Ut::join_path('/a//b'));
	}

	public function test_join_path_keeps_absolute_root(): void
	{
		self::assertSame('/', Ut::join_path('/'));
		self::assertSame('/b', Ut::join_path('/a', '..', 'b'));
	}

	public function test_join_path_rejects_traversal_above_root(): void
	{
		self::assertFalse(Ut::join_path('/a/../../b'));
		self::assertFalse(Ut::join_path('/', '..', 'b'));
	}

	public function test_join_path_accepts_an_array_of_segments(): void
	{
		self::assertSame('/x/y', Ut::join_path(['/x', 'y']));
	}

	public function test_join_path_never_emits_a_trailing_slash(): void
	{
		self::assertSame('a/b', Ut::join_path('a', 'b/'));
	}

	public function test_join_path_falls_back_to_current_directory(): void
	{
		self::assertSame('.', Ut::join_path(''));
	}

	/*
	 * HTML escaping
	 */

	public function test_html_escapes_markup_and_quotes(): void
	{
		$escaped = Ut::html('<b>');

		self::assertStringNotContainsString('<', $escaped);
		self::assertStringNotContainsString('>', $escaped);
		self::assertSame('<b>', html_entity_decode($escaped, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

		$quotes = Ut::html('"\'&');

		self::assertStringNotContainsString('<', $quotes);
		self::assertStringNotContainsString('>', $quotes);
		self::assertStringNotContainsString('"', $quotes);
		self::assertStringNotContainsString("'", $quotes);
		self::assertSame('"\'&', html_entity_decode($quotes, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
	}

	public function test_html_keeps_an_empty_string_and_zero(): void
	{
		self::assertSame('', Ut::html(''));
		self::assertSame('0', Ut::html('0'));
	}

	public function test_html_can_skip_double_encoding(): void
	{
		self::assertSame(self::AMP_ENTITY, Ut::html('&'));
		self::assertSame(self::AMP_ENTITY . 'amp;', Ut::html(self::AMP_ENTITY));
		self::assertSame(self::AMP_ENTITY, Ut::html(self::AMP_ENTITY, false));
	}

	/*
	 * URL encoding
	 */

	public function test_qencode_encodes_unsafe_characters(): void
	{
		self::assertSame('name=value', Ut::qencode('name', 'value'));
		self::assertSame('name=a%20b', Ut::qencode('name', 'a b'));
		self::assertSame('n%c3%a4me=v%c3%a4', Ut::qencode('näme', 'vä'));
	}

	public function test_urlencode_percent_encodes_non_ascii_bytes(): void
	{
		self::assertSame('%c3%a4', Ut::urlencode('/[^a-z]/', 'ä'));
	}

	public function test_http64_encoding_is_url_safe_and_reversible(): void
	{
		$binary = "\xfb\xff\xfe";
		$encoded = Ut::http64_encode($binary);

		self::assertSame('-__-', $encoded);
		self::assertStringNotContainsString('=', $encoded);
		self::assertStringNotContainsString('+', $encoded);
		self::assertStringNotContainsString('/', $encoded);
		self::assertSame($binary, Ut::http64_decode($encoded));
		self::assertSame('hello world!!', Ut::http64_decode(Ut::http64_encode('hello world!!')));
	}

	public function test_amp_decode_restores_html_entities(): void
	{
		self::assertSame('a&b', Ut::amp_decode('a' . self::AMP_ENTITY . 'b'));
	}

	/*
	 * The escaping of the values of the database
	 */

	public function test_escape_sqlite_escapes_quote(): void
	{
		self::assertSame("O''Brien", Ut::escape_sqlite("O'Brien"));
		self::assertSame("''", Ut::escape_sqlite("'"));
	}

	public function test_escape_sqlite_leaves_backslash(): void
	{
		// The backslash is not a special character in SQLite.
		self::assertSame('back\\slash', Ut::escape_sqlite('back\\slash'));
	}

	public function test_escape_mysql_escapes_quote(): void
	{
		self::assertSame("O\\'Brien", Ut::escape_mysql("O'Brien"));
		self::assertSame('a\\"b', Ut::escape_mysql('a"b'));
	}

	public function test_escape_mysql_escapes_backslash(): void
	{
		self::assertSame('back\\\\slash', Ut::escape_mysql('back\\slash'));
	}

	public function test_escape_mysql_escapes_line_break(): void
	{
		self::assertSame('line\\nbreak', Ut::escape_mysql("line\nbreak"));
		self::assertSame('carriage\\rreturn', Ut::escape_mysql("carriage\rreturn"));
	}

	public function test_escape_mysql_escapes_null_byte(): void
	{
		// The rules of MySQL are the rules of
		// mysqli_real_escape_string(): the null byte is a "\0".
		self::assertSame('\\0', Ut::escape_mysql("\0"));
	}

	public function test_escape_mysql_escapes_end_of_file(): void
	{
		// The rules of MySQL are the rules of
		// mysqli_real_escape_string(): the end of the file is a "\Z".
		self::assertSame('\\Z', Ut::escape_mysql("\x1a"));
	}

	public function test_escape_mysql_keeps_text_around_escaped_value(): void
	{
		self::assertSame('a\\\'b\\\\c', Ut::escape_mysql("a'b\\c"));
	}

	/*
	 * Sanitizing
	 */

	public function test_strip_all_tags_removes_script_and_style_content(): void
	{
		self::assertSame('text', Ut::strip_all_tags('<script>alert(1)</script>text'));
		self::assertSame('text', Ut::strip_all_tags('<style>p{color:red}</style>text'));
		self::assertSame('bold', Ut::strip_all_tags('<b>bold</b>'));
	}

	public function test_strip_all_tags_can_collapse_whitespace(): void
	{
		self::assertSame("a\n\n b", Ut::strip_all_tags("a\n\n b"));
		self::assertSame('a b', Ut::strip_all_tags("a\n\n b", true));
	}

	public function test_strip_spaces_removes_every_whitespace_character(): void
	{
		self::assertSame('abcd', Ut::strip_spaces("a b\tc\nd"));
	}

	public function test_strip_controls_removes_control_characters(): void
	{
		self::assertSame('ab c', Ut::strip_controls("a\x00b\tc"));
	}

	/*
	 * Predicates
	 */

	public function test_is_blank_detects_whitespace_only(): void
	{
		self::assertTrue(Ut::is_blank(' '));
		self::assertTrue(Ut::is_blank("\t\n"));
		self::assertTrue(Ut::is_blank(''));
		self::assertFalse(Ut::is_blank('x'));
	}

	public function test_is_empty_detects_only_empty_values(): void
	{
		self::assertTrue(Ut::is_empty(''));
		self::assertTrue(Ut::is_empty(null));
		self::assertTrue(Ut::is_empty(false));
		self::assertFalse(Ut::is_empty(0));
		self::assertFalse(Ut::is_empty('0'));
	}

	public function test_text_reads_scalar_values(): void
	{
		self::assertSame('value', Ut::text('value'));
		self::assertSame('42', Ut::text(42));
		self::assertSame('1.5', Ut::text(1.5));
		self::assertSame('1', Ut::text(true));
		self::assertSame('fallback', Ut::text([], 'fallback'));
		self::assertSame('fallback', Ut::text(null, 'fallback'));
	}

	public function test_nullable_text_preserves_null(): void
	{
		self::assertSame('value', Ut::nullable_text('value'));
		self::assertSame('42', Ut::nullable_text(42));
		self::assertNull(Ut::nullable_text(null));
		self::assertNull(Ut::nullable_text([]));
	}

	public function test_integer_reads_numeric_values(): void
	{
		self::assertSame(42, Ut::integer(42));
		self::assertSame(42, Ut::integer('42'));
		self::assertSame(42, Ut::integer('42.9'));
		self::assertSame(1, Ut::integer(true));
		self::assertSame(0, Ut::integer(false));
		self::assertSame(7, Ut::integer([], 7));
		self::assertSame(7, Ut::integer(null, 7));
	}

	public function test_flag_reads_boolean_values(): void
	{
		self::assertTrue(Ut::flag(true));
		self::assertTrue(Ut::flag(1));
		self::assertTrue(Ut::flag('yes'));
		self::assertFalse(Ut::flag(false));
		self::assertFalse(Ut::flag(0));
		self::assertFalse(Ut::flag('no'));
		self::assertTrue(Ut::flag([], true));
	}

	public function test_array_reads_array_values(): void
	{
		self::assertSame(['value'], Ut::array(['value']));
		self::assertSame([], Ut::array('value'));
		self::assertSame(['fallback'], Ut::array(null, ['fallback']));
	}

	public function test_string_array_reads_named_values(): void
	{
		self::assertSame(['name' => 'value'], Ut::string_array(['name' => 'value']));
		self::assertSame(['0' => 'value'], Ut::string_array(['value']));
		self::assertSame([], Ut::string_array('value'));
		self::assertSame(['name' => 'value'], Ut::string_array(['name' => 'value', 'number' => 42, 'items' => ['value']]));
	}

	/*
	 * Numeric conversion
	 */

	public function test_intval_accepts_numeric_values(): void
	{
		self::assertSame(42, Ut::intval('42'));
		self::assertSame(42, Ut::intval('42.9'));
		self::assertSame(3, Ut::intval(3.7));
	}

	public function test_intval_rejects_non_numeric_values(): void
	{
		$this->expectException(TypeError::class);

		Ut::intval('abc');
	}

	public function test_intval_fails_open_when_requested(): void
	{
		self::assertSame(0, Ut::intval('abc', true));
	}

	public function test_shorthand_to_int_expands_unit_suffixes(): void
	{
		self::assertSame(1024, Ut::shorthand_to_int('1k'));
		self::assertSame(1048576, Ut::shorthand_to_int('1M'));
		self::assertSame(1073741824, Ut::shorthand_to_int('1g'));
		self::assertSame(1073741824, Ut::shorthand_to_int('1G'));
	}

	public function test_shorthand_to_int_accepts_plain_byte_values(): void
	{
		// PHP reports ini limits such as memory_limit=-1 or 0 without a unit
		// suffix. Such a value must not raise an unhandled match error, the
		// admin system info page and the thumbnail generator read them.
		self::assertSame(100, Ut::shorthand_to_int('100'));
		self::assertSame(0, Ut::shorthand_to_int('0'));
		self::assertSame(-1, Ut::shorthand_to_int('-1'));
	}

	public function test_shorthand_to_int_returns_default_for_empty_input(): void
	{
		self::assertSame(-1, Ut::shorthand_to_int(''));
		self::assertSame(42, Ut::shorthand_to_int('', 42));
		self::assertSame(-1, Ut::shorthand_to_int(null));
	}

	/*
	 * Serialization
	 */

	public function test_stringify_renders_scalars(): void
	{
		self::assertSame('NULL', Ut::stringify(null));
		self::assertSame('true', Ut::stringify(true));
		self::assertSame('false', Ut::stringify(false));
		self::assertSame('42', Ut::stringify(42));
		self::assertSame("'abc'", Ut::stringify('abc'));
	}

	public function test_stringify_renders_arrays(): void
	{
		self::assertSame('[1, 2]', Ut::stringify([1, 2]));
		self::assertSame("['a' => 1]", Ut::stringify(['a' => 1]));
		self::assertSame("[1 => 'x']", Ut::stringify([1 => 'x']));
	}

	public function test_stringify_can_render_compact_arrays(): void
	{
		self::assertSame('[1,2]', Ut::stringify([1, 2], 1));
		self::assertSame("['a'=>1]", Ut::stringify(['a' => 1], 1));
	}

	public function test_stringify_escapes_quotes_and_control_characters(): void
	{
		self::assertSame("'a\\'b'", Ut::stringify("a'b"));
		self::assertSame('"a\\nb"', Ut::stringify("a\nb"));
	}

	public function test_stringify_rejects_unknown_types_when_full_is_disabled(): void
	{
		self::assertFalse(Ut::stringify(new stdClass(), 0, 0));
		self::assertSame('*CLASS:stdClass*', Ut::stringify(new stdClass()));
	}

	public function test_serialize_round_trips_through_json(): void
	{
		$data = ['a' => [1, 2], 'b' => 'x'];

		self::assertSame('{"a":1}', Ut::serialize(['a' => 1]));
		self::assertSame($data, Ut::unserialize(Ut::serialize($data)));
	}

	public function test_unserialize_reads_legacy_php_serialization(): void
	{
		self::assertSame(['x'], Ut::unserialize('a:1:{i:0;s:1:"x";}'));
	}

	public function test_unserialize_returns_null_for_garbage(): void
	{
		self::assertNull(Ut::unserialize('garbage'));
		self::assertNull(Ut::unserialize(''));
	}

	/*
	 * Tokens and randomness
	 */

	public function test_random_token_has_requested_length(): void
	{
		self::assertSame(16, strlen(Ut::random_token(16)));
		self::assertSame(64, strlen(Ut::random_token(64)));
	}

	public function test_random_token_honours_complexity_limit(): void
	{
		$token = Ut::random_token(48, 3);

		self::assertMatchesRegularExpression('/^[a-zA-Z0-9\-_!@#%^&*(){}\[\]|~]+$/', $token);
		self::assertGreaterThanOrEqual(3, $this->count_character_classes($token));
	}

	public function test_random_token_with_zero_complexity_uses_lower_case_letters(): void
	{
		self::assertMatchesRegularExpression('/^[a-z]+$/', Ut::random_token(24, 0));
	}

	public function test_random_token_is_not_repeated(): void
	{
		self::assertNotSame(Ut::random_token(32), Ut::random_token(32));
	}

	public function test_random_bytes_has_requested_length(): void
	{
		self::assertSame(24, strlen(Ut::random_bytes(24)));
		self::assertSame('', Ut::random_bytes(0));
	}

	/*
	 * Dates
	 */

	public function test_http_date_uses_rfc1123_format(): void
	{
		self::assertSame('Thu, 01 Jan 1970 00:00:00 GMT', Ut::http_date(0));
	}

	public function test_http_date_uses_distant_past_for_negative_timestamps(): void
	{
		self::assertSame('Wed, 01 Feb 1984 00:47:24 GMT', Ut::http_date(-1));
	}

	/*
	 * Text helpers
	 */

	public function test_perc_replace_substitutes_positional_placeholders(): void
	{
		self::assertSame(
			'one = 11, three = 33, two = 22',
			Ut::perc_replace('one = %1, three = %3, two = %2', 11, 22, 33)
		);
	}

	public function test_perc_replace_leaves_unknown_placeholders(): void
	{
		self::assertSame('a %1 b', Ut::perc_replace('a %1 b'));
		self::assertSame('%9', Ut::perc_replace('%9', 1));
		self::assertSame('%0', Ut::perc_replace('%0', 1));
	}

	public function test_untag_extracts_element_content(): void
	{
		self::assertSame('Hello', Ut::untag('<title>Hello</title>', 'title'));
	}

	public function test_untag_unwraps_cdata(): void
	{
		self::assertSame('X', Ut::untag('<t><![CDATA[X]]></t>', 't'));
	}

	public function test_untag_returns_an_empty_string_for_missing_elements(): void
	{
		self::assertSame('', Ut::untag('<title>Hello</title>', 'other'));
	}

	public function test_shorten_string_keeps_short_input(): void
	{
		self::assertSame('abc', Ut::shorten_string('abc'));
		self::assertSame(str_repeat('x', 80), Ut::shorten_string(str_repeat('x', 80)));
	}

	public function test_shorten_string_truncates_long_input(): void
	{
		$shortened = Ut::shorten_string(str_repeat('x', 100));

		self::assertSame(30 + 5 + 20, strlen($shortened));
		self::assertStringContainsString('[...]', $shortened);
	}

	public function test_is_utf8_detects_invalid_sequences(): void
	{
		$utf8 = new Ut();

		self::assertTrue($utf8->is_utf8('abc'));
		self::assertTrue($utf8->is_utf8('äöü'));
		self::assertFalse($utf8->is_utf8("\xC3\x28"));
	}

	/*
	 * Random numbers
	 */

	public function test_rand_stays_within_given_range(): void
	{
		self::assertSame(5, Ut::rand(5, 5));

		for ($i = 0; $i < 100; $i++)
		{
			$value = Ut::rand(1, 10);

			self::assertGreaterThanOrEqual(1, $value);
			self::assertLessThanOrEqual(10, $value);
		}
	}

	public function test_rand_rejects_an_inverted_range(): void
	{
		$this->expectException(Error::class);

		Ut::rand(10, 1);
	}

	/*
	 * File system helpers
	 */

	public function test_file_glob_returns_files_only(): void
	{
		$directory = $this->temporary_directory('glob');
		file_put_contents($directory . '/a.txt', 'a');
		mkdir($directory . '/sub');

		$files = array_values(Ut::file_glob($directory, '*'));

		self::assertCount(1, $files);
		self::assertSame($directory . '/a.txt', $files[0]);
	}

	public function test_expand_braces_resolves_alternatives(): void
	{
		$directory = $this->temporary_directory('braces');
		file_put_contents($directory . '/a.txt', 'a');
		file_put_contents($directory . '/b.txt', 'b');

		$files = array_values(Ut::expand_braces($directory . '/{a,b}.txt'));

		self::assertCount(2, $files);
		self::assertContains($directory . '/a.txt', $files);
		self::assertContains($directory . '/b.txt', $files);
	}

	public function test_purge_directory_removes_expired_files_only(): void
	{
		$directory = $this->temporary_directory('purge');
		file_put_contents($directory . '/old.txt', 'old');
		touch($directory . '/old.txt', time() - 3600);
		file_put_contents($directory . '/new.txt', 'new');

		self::assertSame(1, Ut::purge_directory($directory, 60, '*.txt'));
		self::assertFileDoesNotExist($directory . '/old.txt');
		self::assertFileExists($directory . '/new.txt');
	}

	public function test_get_image_dimensions_reads_supported_images(): void
	{
		if (!extension_loaded('gd'))
		{
			self::markTestSkipped('The GD extension is not installed.');
		}

		$directory = $this->temporary_directory('image');
		$image = imagecreatetruecolor(7, 13);
		imagepng($image, $directory . '/sample.png');

		self::assertSame(
			['width' => 7, 'height' => 13, 'type' => IMAGETYPE_PNG],
			Ut::get_image_dimensions($directory . '/sample.png')
		);
	}

	public function test_get_image_dimensions_returns_false_for_missing_files(): void
	{
		self::assertFalse(Ut::get_image_dimensions($this->temporary_directory('image') . '/missing.png'));
	}

	/**
	 * Count how many of the four token character classes are used.
	 */
	private function count_character_classes(string $token): int
	{
		$classes = [
			'/[a-z]/',
			'/[A-Z]/',
			'/[0-9]/',
			'/[^a-zA-Z0-9]/',
		];

		$count = 0;

		foreach ($classes as $class)
		{
			if (preg_match($class, $token))
			{
				++$count;
			}
		}

		return $count;
	}

	/*
	 * Unicode
	 */

	public function test_normalize_composes_characters(): void
	{
		if (!class_exists('Normalizer'))
		{
			self::markTestSkipped('The intl extension is not installed.');
		}

		// The letter a with a combining acute accent is one character in
		// the composed form.
		self::assertSame('á', Ut::normalize("a\xCC\x81"));
		self::assertSame('abc', Ut::normalize('abc'));
	}

	public function test_normalize_keeps_plain_string(): void
	{
		if (!class_exists('Normalizer'))
		{
			self::markTestSkipped('The intl extension is not installed.');
		}

		self::assertSame('Grüße', Ut::normalize('Grüße'));
	}

	public function test_translit_transliterates_to_ascii(): void
	{
		if (!function_exists('transliterator_transliterate'))
		{
			self::markTestSkipped('The intl extension is not installed.');
		}

		self::assertSame('arger', Ut::translit('Ärger'));
		self::assertSame('muller', Ut::translit('Müller'));
		self::assertSame('aeiou', Ut::translit('ÀÉÎÕÜ'));
	}

	public function test_translit_can_keep_case(): void
	{
		if (!function_exists('transliterator_transliterate'))
		{
			self::markTestSkipped('The intl extension is not installed.');
		}

		self::assertSame('Arger', Ut::translit('Ärger', false));
	}

	/*
	 * Diagnostics
	 */

	public function test_backtrace_names_caller_and_its_caller(): void
	{
		$trace = $this->caller_of_backtrace();

		self::assertStringContainsString('caller_of_backtrace', $trace);
		self::assertStringContainsString('test_backtrace_names_caller_and_its_caller', $trace);
	}

	public function test_backtrace_uses_given_trace(): void
	{
		$source = dirname(__DIR__, 3) . '/src/class';

		$trace = Ut::backtrace([
			['file' => $source . '/dbal.php', 'line' => 158, 'function' => 'sql_query', 'class' => 'Dbal'],
			['file' => $source . '/wacko.php', 'line' => 42, 'function' => 'query'],
		]);

		// The frames are listed from the inside to the outside and are
		// joined from the outside to the inside.
		self::assertSame('class/wacko.php:42 -> query -> class/dbal.php:158', $trace);
	}

	public function test_callee_returns_place_of_caller(): void
	{
		// The helper is not used by the wiki any more, it reports the place
		// of the frame that belongs to the given class.
		$callee = Ut::callee('UtTest');

		self::assertMatchesRegularExpression('/^[^:]+:\d+$/', $callee);
	}

	public function test_callee_returns_a_question_mark_for_an_unknown_class(): void
	{
		self::assertSame('?', Ut::callee('ThereIsNoSuchClass'));
	}

	public function test_debug_print_r_writes_value_as_html(): void
	{
		ob_start();
		Ut::debug_print_r(['a' => 1]);
		$output = ob_get_clean();

		self::assertStringStartsWith('<pre>', $output);
		self::assertStringContainsString('[a] => 1', $output);
		self::assertStringEndsWith("</pre>\n", $output);
	}

	public function test_dbg_writes_call_into_debug_file(): void
	{
		$directory = $this->temporary_directory('dbg');

		$cwd = getcwd();

		chdir($directory);

		try
		{
			Ut::dbg('a message', 42);
		}
		finally
		{
			chdir($cwd);
		}

		self::assertFileExists($directory . '/DEBUG');

		$log = (string) file_get_contents($directory . '/DEBUG');

		self::assertStringContainsString('a message 42', $log);
		self::assertStringContainsString('UtTest.php:', $log);
	}

	/**
	 * Call the backtrace from a method of its own, so that the test can
	 * look for the name of the caller.
	 */
	private function caller_of_backtrace(): string
	{
		return Ut::backtrace();
	}
}
