<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

require_once dirname(__DIR__, 3) . '/src/class/dbinterface.php';
require_once dirname(__DIR__, 3) . '/src/class/dbal.php';
require_once dirname(__DIR__, 3) . '/src/class/dbsqlite.php';

final class sqlite_cache_lock_config
{
	public string $db_driver = 'sqlite';
	public string $db_name = '';
	public int $debug = 0;
	public int $sql_mode = 0;
	public string $db_collation = '';
}

final class sqlite_cache_lock_dbal extends Dbal
{
	public string $db_driver = 'sqlite';
	public string $db_name = '';
	public int $debug = 0;
	public int $sql_mode = 0;
	public string $db_collation = '';
	public string $db_vendor = 'sqlite';
	public bool $is_sqlite = true;

	public function __construct(string $database_file)
	{
		$this->db_name = $database_file;
		parent::__construct();
	}
}

final class SqliteCacheLockTest extends RegressionTestCase
{
	public function test_locked_cache_metadata_write_reports_an_error(): void
	{
		if (!extension_loaded('sqlite3'))
		{
			self::markTestSkipped('The SQLite3 extension is not installed.');
		}

		$database_file = XML_DIR . '/sqlite-cache-lock-' . getmypid() . '.sqlite';
		$setup = new SQLite3($database_file);
		$setup->exec('CREATE TABLE cache_test (value TEXT NOT NULL)');
		$setup->close();

		$dbal = new sqlite_cache_lock_dbal($database_file);
		$config = new sqlite_cache_lock_config();
		$config->db_name = $database_file;
		$holder = new DbSqlite($config);

		try {
			$holder->query_nonfatal('BEGIN EXCLUSIVE');
			$failed = false;
			$message = '';

			try {
				$dbal->sql_query_nonfatal("INSERT INTO cache_test (value) VALUES ('locked')");
			}
			catch (RuntimeException $exception) {
				$failed = true;
				$message = $exception->getMessage();
			}

			self::assertTrue($failed);
			self::assertStringContainsString('locked', $message);
		}
		finally {
			try {
				$holder->query_nonfatal('ROLLBACK');
			}
			catch (Throwable) {
				// The disposable test database releases the lock when the
				// transaction reaches this point.
			}

			foreach ([$database_file, $database_file . '-journal', $database_file . '-wal', $database_file . '-shm'] as $file)
			{
				@unlink($file);
			}
		}
	}
}
