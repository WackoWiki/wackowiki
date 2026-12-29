<?php

declare(strict_types=1);

/**
 * The factory of the wiki of the tests.
 *
 * A test asks the factory for a wiki: the factory creates the database of the
 * wiki (SQLite in the memory of the process, the schema of the production and
 * the rows of the fixture), the HTTP layer of the tests and the engine of the
 * wiki. When the test is done, the factory removes the wiki again.
 *
 * The factory is the heart of the foundation of the suite: every stage that
 * needs a wiki builds it here, so that the stages speak the same language.
 */
final class TestWiki
{
	/**
	 * The database of the wiki.
	 */
	public fixture_database $database;

	/**
	 * The HTTP layer of the wiki.
	 */
	public unit_test_http $http;

	/**
	 * The engine of the wiki.
	 */
	public Wacko $engine;

	/**
	 * @param class-string<Wacko> $engine_class The class of the engine of the wiki.
	 * @param array<string, mixed> $config      The values that the test changes in the configuration.
	 */
	public function __construct(string $engine_class = Wacko::class, array $config = [])
	{
		$this->database = new fixture_database($config);
		$this->http = new unit_test_http();
		$this->engine = new $engine_class($this->database, $this->http);
	}

	/**
	 * The name of a page of the wiki.
	 *
	 * @param string $tag The name of the page.
	 */
	public function page_id(string $tag): int
	{
		$page = $this->database->load_single(
			'SELECT page_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q($tag) . ' ' .
			'LIMIT 1'
		);

		return (int) ($page['page_id'] ?? 0);
	}

	/**
	 * The row of a page of the wiki.
	 *
	 * @param string $tag The name of the page.
	 *
	 * @return array<string, mixed>|null The row of the page or null.
	 */
	public function page_row(string $tag): ?array
	{
		return $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q($tag) . ' ' .
			'LIMIT 1'
		);
	}

	/**
	 * Remove the wiki of the test.
	 *
	 * The database of the wiki lives in the memory of the process: closing
	 * the connection removes it. The files that the test has written into
	 * the directories of the attachments are removed too, the next test must
	 * not see them.
	 */
	public function dispose(): void
	{
		$this->remove_files(UPLOAD_GLOBAL_DIR);
		$this->remove_files(UPLOAD_LOCAL_DIR);

		$this->database->close();
	}

	/**
	 * Remove the files of a directory, the subdirectories too.
	 *
	 * @param string $directory The name of the directory.
	 */
	private function remove_files(string $directory): void
	{
		if (!is_dir($directory))
		{
			return;
		}

		$remove = static function (string $path) use (&$remove): void {
			foreach (scandir($path) ?: [] as $entry) {
				if ($entry === '.' || $entry === '..')
				{
					continue;
				}

				$child = $path . '/' . $entry;

				if (is_dir($child) && !is_link($child))
				{
					$remove($child);

					@rmdir($child);
				}
				else
				{
					@unlink($child);
				}
			}
		};

		$remove($directory);
	}
}
