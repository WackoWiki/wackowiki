<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The contract tests of the actions must reach every action of the wiki.
 *
 * An action is a file of `src/action/`: the wiki runs it when the markup of
 * a page holds its name. A file that no request of the tests reaches is a
 * file that the suite does not know.
 */
final class ActionCoverageTest extends UnitTestCase
{
	/**
	 * The directory of the sources of the wiki.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	public function test_every_action_of_wiki_is_reached_by_a_request_of_tests(): void
	{
		$requests = $this->requests();

		$missing = [];

		foreach (glob(self::SOURCE_DIR . '/action/*.php') ?: [] as $file) {
			$name = basename($file, '.php');

			if (!in_array($name, $requests, true)) {
				$missing[] = $name;
			}
		}

		sort($missing);

		self::assertSame([], $missing, 'These actions of the wiki are not reached by a test.');
	}

	/**
	 * The actions that the tests of the actions run.
	 *
	 * @return array<int, string>
	 */
	private function requests(): array
	{
		$requests = [];

		foreach (glob(__DIR__ . '/Action*Test.php') ?: [] as $file) {
			// The test that reads the tests does not run an action itself.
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
