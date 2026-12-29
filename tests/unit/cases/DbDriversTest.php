<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

require_once dirname(__DIR__, 3) . '/src/class/dbinterface.php';
require_once dirname(__DIR__, 3) . '/src/class/dbal.php';
require_once dirname(__DIR__, 3) . '/src/class/dbsqlite.php';
require_once dirname(__DIR__, 3) . '/src/class/dbpdo.php';

/**
 * The configuration of a wiki that uses SQLite.
 */
final class driver_test_config
{
	public string $db_driver = 'sqlite';
	public string $db_name = '';
	public string $db_host = 'localhost';
	public int $db_port = 3306;
	public string $db_user = '';
	public string $db_password = '';
	public string $db_sslmode = '';
	public int $debug = 0;
	public int $sql_mode = 0;
	public string $db_collation = '';
	public string $db_vendor = 'sqlite';
	public bool $is_sqlite = true;
}

/**
 * A PDO connection that records the session statements without a server.
 */
final class driver_test_pdo_connection extends PDO
{
	/** @var list<string> */
	public array $statements = [];

	public function __construct()
	{
	}

	public function exec(string $statement): int
	{
		$this->statements[] = $statement;

		return 0;
	}
}

/**
 * The PDO driver with its connection seam open to the test.
 */
final class driver_test_pdo extends DbPDO
{
	public string $dsn = '';
	public driver_test_pdo_connection $connection;

	protected function connect(string $dsn, ?string $user, ?string $password, array $options): PDO
	{
		$this->dsn = $dsn;
		$this->connection = new driver_test_pdo_connection();

		return $this->connection;
	}
}

/**
 * Unit tests for the drivers of the database.
 *
 * The data layer builds the SQL, the drivers execute it. A driver that
 * escapes a value differently than the others is a hole in the wiki, so
 * every driver is tested on its own.
 */
final class DbDriversTest extends UnitTestCase
{
	/**
	 * The file of the database of the test.
	 */
	private string $database_file = '';

	protected function setUp(): void
	{
		parent::setUp();

		$this->database_file = $this->temporary_directory('data') . '/wiki.sqlite';

		// The file of the database has to exist before a driver opens
		// it, the drivers of the wiki say so when it is missing.
		$database = new SQLite3($this->database_file);
		$database->close();
	}

	/*
	 * The driver of SQLite
	 */

	public function test_driver_of_sqlite_reads_rows(): void
	{
		$driver = $this->sqlite_driver();

		$driver->query('CREATE TABLE page (tag TEXT NOT NULL)');
		$driver->query("INSERT INTO page (tag) VALUES ('HomePage')");

		$result = $driver->query('SELECT tag FROM page');

		self::assertNotNull($result);
		self::assertSame(['tag' => 'HomePage'], $driver->fetch_assoc($result));
	}

	public function test_driver_of_sqlite_counts_changed_rows(): void
	{
		$driver = $this->sqlite_driver();

		$driver->query('CREATE TABLE page (tag TEXT NOT NULL)');
		$driver->query("INSERT INTO page (tag) VALUES ('HomePage')");

		$result = $driver->query("UPDATE page SET tag = 'Home' WHERE tag = 'HomePage'");

		self::assertSame(1, $driver->affected_rows($result));
	}

	public function test_driver_of_sqlite_escapes_quote(): void
	{
		$driver = $this->sqlite_driver();

		self::assertSame("O''Brien", $driver->quote("O'Brien"));
		self::assertSame('', $driver->quote(null));
	}

	public function test_driver_of_sqlite_keeps_value(): void
	{
		$driver = $this->sqlite_driver();

		$driver->query('CREATE TABLE page (tag TEXT NOT NULL)');
		$driver->query("INSERT INTO page (tag) VALUES ('" . $driver->quote("'; DROP TABLE page; --") . "')");

		$result = $driver->query('SELECT tag FROM page');

		self::assertSame(['tag' => "'; DROP TABLE page; --"], $driver->fetch_assoc($result));
	}

	public function test_driver_of_sqlite_reports_a_broken_query(): void
	{
		$driver = $this->sqlite_driver();

		$this->expectException(SQLite3Exception::class);

		$driver->query_nonfatal('SELECT * FROM a_table_that_does_not_exist');
	}

	/*
	 * The driver of PDO
	 */

	public function test_driver_of_pdo_reads_rows(): void
	{
		$driver = $this->pdo_driver();

		$driver->query('CREATE TABLE page (tag TEXT NOT NULL)');
		$driver->query("INSERT INTO page (tag) VALUES ('HomePage')");

		$result = $driver->query('SELECT tag FROM page');

		self::assertNotNull($result);
		self::assertSame(['tag' => 'HomePage'], $driver->fetch_assoc($result));
		self::assertFalse($driver->fetch_assoc($result));
	}

	public function test_driver_of_pdo_counts_changed_rows(): void
	{
		$driver = $this->pdo_driver();

		$driver->query('CREATE TABLE page (tag TEXT NOT NULL)');
		$driver->query("INSERT INTO page (tag) VALUES ('HomePage')");

		$result = $driver->query("UPDATE page SET tag = 'Home' WHERE tag = 'HomePage'");

		self::assertSame(1, $driver->affected_rows($result));
	}

	public function test_driver_of_pdo_escapes_quote(): void
	{
		$driver = $this->pdo_driver();

		self::assertSame("O''Brien", $driver->quote("O'Brien"));
		self::assertSame('', $driver->quote(null));
	}

	public function test_driver_of_pdo_keeps_value(): void
	{
		$driver = $this->pdo_driver();

		$driver->query('CREATE TABLE page (tag TEXT NOT NULL)');
		$driver->query("INSERT INTO page (tag) VALUES ('" . $driver->quote("'; DROP TABLE page; --") . "')");

		$result = $driver->query('SELECT tag FROM page');

		self::assertSame(['tag' => "'; DROP TABLE page; --"], $driver->fetch_assoc($result));
	}

	public function test_driver_of_pdo_releases_rows(): void
	{
		$driver = $this->pdo_driver();

		$driver->query('CREATE TABLE page (tag TEXT NOT NULL)');

		$result = $driver->query('SELECT tag FROM page');

		self::assertNull($driver->free_result($result));
	}

	public function test_driver_of_pdo_reports_a_broken_query(): void
	{
		$driver = $this->pdo_driver();

		// The error mode of the wiki is silent, the driver reports the
		// broken query with false and does not end the request.
		self::assertFalse($driver->query_nonfatal('SELECT * FROM a_table_that_does_not_exist'));
	}

	/*
	 * The driver of PostgreSQL
	 */

	public function test_driver_of_pdo_connects_and_configures_postgresql(): void
	{
		$config = new driver_test_config();
		$config->db_driver = 'pgsql';
		$config->db_host = 'postgres.example.test';
		$config->db_port = 5433;
		$config->db_name = 'wacko_test';
		$config->db_sslmode = 'verify-full';
		$driver = new driver_test_pdo($config);

		self::assertSame('pgsql:host=postgres.example.test;port=5433;dbname=wacko_test;sslmode=verify-full', $driver->dsn);
		self::assertSame([
			"SET client_encoding = 'UTF8'",
			"SET TIME ZONE 'UTC'",
			'SET standard_conforming_strings = on',
		], $driver->connection->statements);
		self::assertSame("O''Brien\\path", $driver->quote("O'Brien\\path"));
	}

	/*
	 * The driver of MySQL
	 */

	public function test_driver_of_pdo_escapes_quote_for_sqlite(): void
	{
		self::assertSame("O''Brien", Ut::escape_sqlite("O'Brien"));
	}

	public function test_driver_of_pdo_leaves_backslash_of_sqlite(): void
	{
		// The backslash is not a special character in SQLite.
		self::assertSame('back\\slash', Ut::escape_sqlite('back\\slash'));
	}

	public function test_driver_of_pdo_uses_rules_of_sqlite(): void
	{
		$driver = $this->pdo_driver();

		self::assertSame("O''Brien", $driver->quote("O'Brien"));
		self::assertSame('back\\slash', $driver->quote('back\\slash'));
	}

	public function test_driver_of_mysqli_reports_a_missing_server(): void
	{
		// There is no server of MySQL in the environment of the test, the
		// driver has to say that it cannot connect.
		$output = $this->mysqli('127.0.0.1', 1);

		self::assertStringContainsString('could not establish database connection', $output);
		self::assertStringNotContainsString('connected', $output);
	}

	/*
	 * The helpers
	 */

	public function test_driver_of_sqlite_ends_request_on_a_broken_query(): void
	{
		// The driver ends the request when a query is broken, the
		// driver runs in a process of its own.
		$result = $this->sqlite_script('
			$driver->query(\'SELECT * FROM a_table_that_does_not_exist\');
			echo \'the request continues\';');

		self::assertSame('', $result['stderr'], 'The driver of SQLite has written an error.');
		self::assertStringContainsString('DBAL error: SQL query failed.', $result['stdout']);
		self::assertStringNotContainsString('the request continues', $result['stdout']);
	}

	public function test_driver_of_pdo_ends_request_on_a_broken_query(): void
	{
		$result = $this->pdo_script('
			$driver->query(\'SELECT * FROM a_table_that_does_not_exist\');
			echo \'the request continues\';');

		self::assertSame('', $result['stderr'], 'The driver of PDO has written an error.');
		self::assertStringContainsString('DBAL error: SQL query failed.', $result['stdout']);
		self::assertStringNotContainsString('the request continues', $result['stdout']);
	}

	/**
	 * The driver of SQLite.
	 */
	private function sqlite_driver(): DbSqlite
	{
		$database = new SQLite3($this->database_file);
		$database->close();

		$config = new driver_test_config();
		$config->db_name = $this->database_file;

		return new DbSqlite($config);
	}

	/**
	 * The driver of PDO.
	 */
	private function pdo_driver(): DbPDO
	{
		$config = new driver_test_config();
		$config->db_driver = 'sqlite_pdo';
		$config->db_name = $this->database_file;

		return new DbPDO($config);
	}

	/**
	 * Run the driver of SQLite in a process of its own.
	 *
	 * @param string $body The code that runs with the driver.
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	private function sqlite_script(string $body): array
	{
		$script = <<<PHP
		<?php

		define('IN_WACKO', 'wacko');

		define('DB_ERROR_MODE', 0);

		require getenv('WACKO_TEST_DBINTERFACE');
		require getenv('WACKO_TEST_DBSQLITE');

		final class sqlite_script_config
		{
			public string \$db_driver = 'sqlite';
			public string \$db_name = '';
			public int \$debug = 0;
		}

		\$config = new sqlite_script_config();
		\$config->db_name = getenv('WACKO_TEST_DATABASE');

		\$driver = new DbSqlite(\$config);

		$body
		PHP;

		return $this->script($script, [
			'WACKO_TEST_DBSQLITE'	=> dirname(__DIR__, 3) . '/src/class/dbsqlite.php',
			'WACKO_TEST_DATABASE'	=> $this->database_file,
		]);
	}

	/**
	 * Run the driver of PDO in a process of its own.
	 *
	 * @param string $body The code that runs with the driver.
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	private function pdo_script(string $body): array
	{
		$script = <<<PHP
		<?php

		define('IN_WACKO', 'wacko');

		define('DB_ERROR_MODE', 0);

		require getenv('WACKO_TEST_DBINTERFACE');
		require getenv('WACKO_TEST_DBPDO');

		final class pdo_script_config
		{
			public string \$db_driver = 'sqlite_pdo';
			public string \$db_name = '';
			public string \$db_user = '';
			public string \$db_password = '';
			public int \$debug = 0;
		}

		\$config = new pdo_script_config();
		\$config->db_name = getenv('WACKO_TEST_DATABASE');

		\$driver = new DbPDO(\$config);

		$body
		PHP;

		return $this->script($script, [
			'WACKO_TEST_DBPDO'		=> dirname(__DIR__, 3) . '/src/class/dbpdo.php',
			'WACKO_TEST_DATABASE'	=> $this->database_file,
		]);
	}

	/**
	 * Run a script in a process of its own.
	 *
	 * @param string $script The script that runs.
	 * @param array<string, string> $environment The environment of the script.
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	private function script(string $script, array $environment): array
	{
		$file = $this->temporary_directory('data') . '/script.php';

		file_put_contents($file, $script);

		$command = [
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			$file,
		];

		$environment = array_merge(getenv(), [
			'WACKO_TEST_DBINTERFACE'	=> dirname(__DIR__, 3) . '/src/class/dbinterface.php',
		], $environment);

		$descriptors = [
			0	=> ['pipe', 'r'],
			1	=> ['pipe', 'w'],
			2	=> ['pipe', 'w'],
		];

		$process = proc_open($command, $descriptors, $pipes, null, $environment);

		self::assertIsResource($process);

		fclose($pipes[0]);

		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);

		fclose($pipes[1]);
		fclose($pipes[2]);

		$code = proc_close($process);

		return [
			'stdout'	=> $stdout,
			'stderr'	=> $stderr,
			'code'		=> $code,
		];
	}

	/**
	 * Run the driver of MySQL against a server that is not there.
	 */
	private function mysqli(string $host, int $port): string
	{
		$script = <<<'PHP'
		<?php

		define('IN_WACKO', 'wacko');

		define('DB_ERROR_MODE', 2);

		require getenv('WACKO_TEST_DBINTERFACE');
		require getenv('WACKO_TEST_MYSQLI');

		final class mysqli_test_config
		{
			public string $db_driver = 'mysqli';
			public string $db_host = '127.0.0.1';
			public int $db_port = 1;
			public string $db_name = 'wacko';
			public string $db_user = 'wacko';
			public string $db_password = '';
			public int $debug = 0;
		}

		$config = new mysqli_test_config();

		$driver = new DbMysqli($config);

		echo 'connected';
		PHP;

		$file = $this->temporary_directory('data') . '/mysqli.php';

		file_put_contents($file, $script);

		$command = [
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			$file,
		];

		$environment = array_merge(getenv(), [
			'WACKO_TEST_MYSQLI'		=> dirname(__DIR__, 3) . '/src/class/dbmysqli.php',
			'WACKO_TEST_DBINTERFACE'	=> dirname(__DIR__, 3) . '/src/class/dbinterface.php',
		]);

		$descriptors = [
			0	=> ['pipe', 'r'],
			1	=> ['pipe', 'w'],
			2	=> ['pipe', 'w'],
		];

		$process = proc_open($command, $descriptors, $pipes, null, $environment);

		self::assertIsResource($process);

		fclose($pipes[0]);

		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);

		fclose($pipes[1]);
		fclose($pipes[2]);

		proc_close($process);

		return $stdout . $stderr;
	}
}
