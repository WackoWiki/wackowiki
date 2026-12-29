<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the table of the status codes of the response.
 *
 * The status line of the response is built from a table of the reason
 * phrases. A code that is not in the table ends the request of the wiki, so
 * the table has to hold every code that the wiki can ask for.
 */
final class HttpStatusTest extends UnitTestCase
{
	public function test_every_code_of_table_has_a_reason_phrase(): void
	{
		foreach (Http::STATUS_TEXT as $code => $reason)
		{
			self::assertIsInt($code);
			self::assertGreaterThanOrEqual(100, $code);
			self::assertLessThan(600, $code);
			self::assertNotSame('', trim($reason));
		}
	}

	public function test_table_holds_codes_of_responses_of_wiki(): void
	{
		foreach ([200, 206, 301, 302, 304, 400, 401, 403, 404, 405, 409, 410, 416, 500, 501, 503] as $code)
		{
			self::assertArrayHasKey($code, Http::STATUS_TEXT);
		}
	}

	public function test_table_holds_codes_that_standard_of_http_defines(): void
	{
		// A handler of the wiki can ask for any of these codes, the
		// request must not end with a fatal error.
		foreach ([201, 202, 204, 303, 307, 308, 412, 422, 429, 451, 502, 504] as $code)
		{
			self::assertArrayHasKey($code, Http::STATUS_TEXT);
		}
	}

	public function test_every_status_code_that_wiki_uses_is_in_table(): void
	{
		$codes = self::used_status_codes();

		self::assertNotSame([], $codes);

		foreach ($codes as $code => $files)
		{
			self::assertArrayHasKey(
				$code,
				Http::STATUS_TEXT,
				'The status code ' . $code . ' of ' . implode(', ', array_unique($files)) . ' is not in the table.'
			);
		}
	}

	/**
	 * The status codes that the code of the wiki asks for.
	 *
	 * @return array<int, list<string>>
	 */
	private static function used_status_codes(): array
	{
		$codes = [];

		foreach (MessageScanner::source_files() as $file)
		{
			$content = (string) file_get_contents($file);

			if (!preg_match_all('/->status\(\s*(\d+)/', $content, $matches))
			{
				continue;
			}

			foreach ($matches[1] as $code)
			{
				$codes[(int) $code][] = $file;
			}
		}

		ksort($codes);

		return $codes;
	}
}
