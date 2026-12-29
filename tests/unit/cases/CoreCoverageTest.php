<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The contract tests of the core of the wiki must reach every method of the core.
 *
 * The core of the wiki (`src/class/wacko.php`) is the biggest class of the
 * wiki: it holds the life of a page, the rights of the pages, the caches, the
 * notifications, the menus, the accounts, the languages and the formatting. The
 * other coverage tests of the suite (`ActionCoverageTest`,
 * `HandlerCoverageTest`, `AdminCoverageTest`) walk the files of the wiki; this
 * one walks the *methods* of the core.
 *
 * A method of the core that no test of the suite mentions is a method that the
 * suite does not know: it may hold a defect that no test will ever find. The
 * test therefore holds a **baseline**: the list of the methods that the suite
 * does not reach yet. The baseline is not a list of excuses — it is the work
 * list of the slices of the stage 12, and it shrinks with every slice:
 *
 * - a slice that reaches a method removes it from the baseline,
 * - a method that is added to the core breaks the test until the baseline
 *   knows it.
 *
 * The test reads the names of the methods of the core and the names that the
 * test tree mentions. The name is a proxy for the call: the behaviour tests
 * pin the behaviour, this test makes sure that the tree does not forget a
 * method.
 */
final class CoreCoverageTest extends UnitTestCase
{
	/**
	 * The directory of the sources of the wiki.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	/**
	 * The file of the core of the wiki.
	 */
	private const CORE_FILE = self::SOURCE_DIR . '/class/wacko.php';

	/**
	 * The directory of the test tree.
	 */
	private const TEST_DIR = __DIR__ . '/../..';

	/**
	 * The methods of the core that the test tree does not reach yet.
	 *
	 * Every entry is a method of `src/class/wacko.php` that no test of the
	 * suite mentions. The list is grouped by the cluster of the core that the
	 * method belongs to: the slice that takes the cluster apart takes the
	 * methods of the cluster out of the list.
	 *
	 * @var array<string, array<int, string>>
	 */
	private const NOT_REACHED = [
		// The accounts of the core: the slice 12o took every method of the
		// cluster out of the list.
		'accounts' => [
		],
		// The rendering of the core: the slice 12n took every method of the
		// cluster out of the list.
		'rendering' => [
		],
		// The pages of the core: the slice 12p took every method of the
		// cluster out of the list.
		'pages' => [
		],
	];

	public function test_every_method_of_core_is_reached_by_test_tree(): void
	{
		$methods = $this->methods_of_core();
		$mentioned = $this->methods_mentioned_by_test_tree();

		$not_reached = [];

		foreach ($methods as $method) {
			if (!isset($mentioned[$method])) {
				$not_reached[] = $method;
			}
		}

		sort($not_reached);

		$baseline = $this->baseline();

		sort($baseline);

		self::assertSame(
			$baseline,
			$not_reached,
			"The methods of the core that the test tree does not reach have changed.\n" .
			"The baseline of the test lists the methods that no slice has taken yet:\n" .
			"a slice that reaches a method takes it out of the baseline,\n" .
			"a new method of the core must be added to the baseline."
		);
	}

	/**
	 * The methods of the core of the wiki.
	 *
	 * @return array<int, string>
	 */
	private function methods_of_core(): array
	{
		$source = (string) file_get_contents(self::CORE_FILE);

		self::assertNotSame('', $source, 'The core of the wiki is not there.');

		$methods = [];

		if (preg_match_all(
			'#^\t(?:public |protected |private |static |abstract |final )*function\s+([a-zA-Z_][a-zA-Z0-9_]*)\s*\(#m',
			$source,
			$matches
		)) {
			$methods = $matches[1];
		}

		self::assertNotSame([], $methods, 'The core of the wiki holds no method.');

		return $methods;
	}

	/**
	 * The methods of the core that the test tree mentions.
	 *
	 * @return array<string, bool>
	 */
	private function methods_mentioned_by_test_tree(): array
	{
		$mentioned = [];

		foreach ($this->files_of_test_tree() as $file) {
			$text = (string) file_get_contents($file);

			foreach ($this->methods_of_core() as $method) {
				if (preg_match('/\b' . preg_quote($method, '/') . '\b/', $text)) {
					$mentioned[$method] = true;
				}
			}
		}

		return $mentioned;
	}

	/**
	 * The files of the test tree.
	 *
	 * @return array<int, string>
	 */
	private function files_of_test_tree(): array
	{
		$files = [];

		$iterator = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator(self::TEST_DIR, FilesystemIterator::SKIP_DOTS)
		);

		foreach ($iterator as $file) {
			if (!$file->isFile() || $file->getExtension() !== 'php') {
				continue;
			}

			// The test that reads the tests does not reach the core itself:
			// the baseline of the test holds the names of the methods that
			// the tree does not reach.
			if (realpath($file->getPathname()) === realpath(__FILE__)) {
				continue;
			}

			$files[] = $file->getPathname();
		}

		sort($files);

		return $files;
	}

	/**
	 * The baseline of the methods that the test tree does not reach.
	 *
	 * @return array<int, string>
	 */
	private function baseline(): array
	{
		$baseline = [];

		foreach (self::NOT_REACHED as $cluster => $methods) {
			foreach ($methods as $method) {
				$baseline[] = $method;
			}
		}

		return $baseline;
	}
}
