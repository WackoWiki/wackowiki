<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the memory of the render path of the wiki.
 *
 * The render path copies the answer of the wiki several times: every copy
 * of a page of a megabyte costs a megabyte of the peak of the request. The
 * formatters of the wiki build their result in memory and return it: the
 * output buffer of the engine would only copy the result a second time.
 */
final class RenderMemoryTest extends UnitTestCase
{
	/**
	 * The directory of the fixtures of the tests.
	 */
	private const FIXTURES = __DIR__ . '/../fixtures';

	/**
	 * The engine of the wiki.
	 */
	private function engine(): Wacko
	{
		$database = new fixture_database();
		$http = new unit_test_http();
		$engine = new Wacko($database, $http);
		$engine->set_language('en', true);
		$engine->user_lang = 'en';
		$engine->page_lang = 'en';
		$engine->page = [];

		return $engine;
	}

	/**
	 * The script that returns its result is read without the buffer of the
	 * engine.
	 */
	public function test_a_script_that_returns_its_result_does_not_use_buffer(): void
	{
		$engine = $this->engine();

		self::assertSame(
			'the result of the script',
			$engine->include_buffered('returns_result.php', '', '', self::FIXTURES)
		);
	}

	/**
	 * A script that writes into the buffer of the engine is read from the
	 * buffer: a site may write such a script.
	 */
	public function test_a_script_that_writes_into_buffer_is_read_from_buffer(): void
	{
		$engine = $this->engine();

		self::assertSame(
			'the output of the script',
			$engine->include_buffered('writes_output.php', '', '', self::FIXTURES)
		);
	}

	/**
	 * A script that writes into the buffer of the engine is in charge of its
	 * output, even when it returns a string as well.
	 */
	public function test_a_script_that_writes_and_returns_is_read_from_buffer(): void
	{
		$engine = $this->engine();

		self::assertSame(
			'the output of the script',
			$engine->include_buffered('writes_output_and_returns.php', '', '', self::FIXTURES)
		);
	}

	/**
	 * The formatters of the wiki return their result: they do not write it
	 * into the output buffer of the engine.
	 */
	public function test_formatters_return_their_result(): void
	{
		$formatters = [
			'wacko'						=> '**bold**',
			'paragrafica'				=> '**bold**',
			'typografica'				=> '"hello"',
			'pre_wacko'					=> '**bold**',
			'safehtml'					=> '<b>bold</b>',
			'cleanwacko'				=> '**bold**',
			'html2mail'					=> '**bold**',
			'wordprocessor'				=> '**bold**',
			'post_wacko'				=> 'WikiWord',
			'source'					=> '**bold**',
			'highlight/wacko'			=> '**bold**',
			'highlight/typografica'		=> '"hello"',
			'highlight/noautolinks'		=> 'WikiWord',
			'highlight/noinclude'		=> '**bold**',
			'highlight/notypo'			=> '**bold**',
		];

		$engine = $this->engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];

		foreach ($formatters as $formatter => $text) {
			$file = Ut::join_path(FORMATTER_DIR, $formatter . '.php');

			self::assertFileExists($file, 'The formatter ' . $formatter . ' of the wiki does not exist.');

			[$returned, $written] = $this->run_script($engine, $file, $text);

			self::assertIsString(
				$returned,
				'The formatter ' . $formatter . ' does not return its result.'
			);
			self::assertSame(
				'',
				$written,
				'The formatter ' . $formatter . ' writes its result into the output buffer of the engine.'
			);
		}
	}

	/**
	 * The formatter of the wiki returns the same result as the script that
	 * the engine reads.
	 */
	public function test_formatter_of_engine_returns_result_of_script(): void
	{
		$engine = $this->engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];

		[$returned, $written] = $this->run_script(
			$engine,
			Ut::join_path(FORMATTER_DIR, 'wacko.php'),
			'**bold**'
		);

		self::assertIsString($returned);
		self::assertSame('', $written);
		self::assertSame(
			$returned,
			$engine->format('**bold**', 'wacko'),
			'The engine does not return the result of the formatter.'
		);
	}

	/**
	 * Run a script of a formatter and tell what it returned and what it
	 * wrote into the output buffer.
	 *
	 * @param Wacko  $engine The engine of the wiki.
	 * @param string $file   The script of the formatter.
	 * @param string $text   The text that the formatter formats.
	 *
	 * @return array{0: mixed, 1: string} The result of the script and its output.
	 */
	private function run_script(Wacko $engine, string $file, string $text): array
	{
		$runner = function (string $text, array $options) use ($file): array {
			ob_start();

			try {
				$returned = include $file;
				$written = (string) ob_get_contents();
			}
			finally {
				ob_end_clean();
			}

			return [$returned, $written];
		};

		return $runner->call($engine, $text, []);
	}
}
