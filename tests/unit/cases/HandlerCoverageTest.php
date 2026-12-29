<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The contract tests of the handlers must reach every handler of the wiki.
 *
 * A handler of a page is a file of `src/handler/page/`: the wiki runs it when
 * the visitor asks for a page with a method. A file that no request of the
 * tests reaches is a file that the suite does not know.
 *
 * The files that begin with an underscore are the parts of the handler of the
 * page: the panel of the files and the panel of the comments. The handler of
 * the page includes them, the request of the handler of the page reaches them.
 */
final class HandlerCoverageTest extends UnitTestCase
{
	/**
	 * The directory of the sources of the wiki.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	public function test_every_handler_of_wiki_is_reached_by_a_request_of_tests(): void
	{
		$requests = $this->requests();

		$missing = [];

		foreach (glob(self::SOURCE_DIR . '/handler/page/*.php') ?: [] as $file) {
			$name = basename($file, '.php');

			// The panels are the parts of the handler of the page: the
			// request of the handler of the page reaches them.
			if (str_starts_with($name, '_') && $name !== '_autocomplete') {
				if (!in_array('show', $requests, true)) {
					$missing[] = $name;
				}

				continue;
			}

			if (!in_array($name, $requests, true)) {
				$missing[] = $name;
			}
		}

		sort($missing);

		self::assertSame([], $missing, 'These handlers of the wiki are not reached by a test.');
	}

	/**
	 * The handlers that the tests of the handlers run.
	 *
	 * @return array<int, string>
	 */
	private function requests(): array
	{
		$requests = [];

		foreach (glob(__DIR__ . '/Handler*Test.php') ?: [] as $file) {
			// The test that reads the tests does not run a handler itself.
			if (basename($file) === basename(__FILE__)) {
				continue;
			}

			$text = (string) file_get_contents($file);

			if (preg_match_all("/\\\$this->(?:request|post)\('([^']+)'/", $text, $matches)) {
				$requests = array_merge($requests, $matches[1]);
			}
		}

		return $requests;
	}
}
