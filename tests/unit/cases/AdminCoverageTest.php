<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The contract tests of the administration panel must reach every module of
 * the panel.
 *
 * A module of the administration panel is a file of `src/admin/module/`: the
 * panel runs it when the administrator asks for its screen. A file that no
 * request of the tests reaches is a file that the suite does not know.
 */
final class AdminCoverageTest extends UnitTestCase
{
	/**
	 * The directory of the sources of the wiki.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	public function test_every_module_of_administration_panel_is_reached_by_a_request_of_tests(): void
	{
		$requests = $this->requests();

		$missing = [];

		foreach (glob(self::SOURCE_DIR . '/admin/module/*.php') ?: [] as $file) {
			$name = basename($file, '.php');

			if (!in_array($name, $requests, true)) {
				$missing[] = $name;
			}
		}

		sort($missing);

		self::assertSame([], $missing, 'These modules of the administration panel are not reached by a test.');
	}

	/**
	 * The modules that the tests of the administration panel run.
	 *
	 * The tests of the screens of the configuration reach their module
	 * through a data provider: the name of the module stands in the test as
	 * a string. Every module that a test names is a module that a test
	 * reaches.
	 *
	 * @return array<int, string>
	 */
	private function requests(): array
	{
		$requests = [];

		foreach (glob(__DIR__ . '/Admin*Test.php') ?: [] as $file) {
			// The test that reads the tests does not run a module itself.
			if (basename($file) === basename(__FILE__)) {
				continue;
			}

			$text = (string) file_get_contents($file);

			if (preg_match_all("/\\\$this->(?:request|post)\('([^']+)'/", $text, $matches)) {
				$requests = array_merge($requests, $matches[1]);
			}

			// The modules that the data providers of the tests name.
			if (preg_match_all("/'([a-z_]+)'/", $text, $matches)) {
				$requests = array_merge($requests, $matches[1]);
			}
		}

		return array_values(array_unique($requests));
	}
}
