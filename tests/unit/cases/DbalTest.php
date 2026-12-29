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
final class dbal_test_config
{
	public string $db_driver = 'sqlite';
	public string $db_name = '';
	public int $debug = 0;
	public int $sql_mode = 0;
	public string $db_collation = '';
	public string $db_vendor = 'sqlite';
	public bool $is_sqlite = true;
}

/**
 * The data layer of a wiki that uses SQLite.
 */
final class dbal_test_dbal extends Dbal
{
	public string $db_driver = 'sqlite';
	public string $db_name = '';
	public string $db_user = '';
	public string $db_password = '';
	public int $debug = 0;
	public int $sql_mode = 0;
	public string $db_collation = '';
	public string $db_vendor = 'sqlite';
	public bool $is_sqlite = true;
	public bool $cache_sql = false;
	public int $cache_sql_ttl = 60;

	public function __construct(string $database_file)
	{
		$this->db_name = $database_file;

		parent::__construct();
	}
}

/**
 * The data layer of a wiki that uses SQLite through PDO.
 */
final class dbal_test_pdo_dbal extends Dbal
{
	public string $db_driver = 'sqlite_pdo';
	public string $db_name = '';
	public string $db_user = '';
	public string $db_password = '';
	public int $debug = 0;
	public int $sql_mode = 0;
	public string $db_collation = '';
	public string $db_vendor = 'sqlite';
	public bool $is_sqlite = true;
	public bool $cache_sql = false;
	public int $cache_sql_ttl = 60;

	public function __construct(string $database_file)
	{
		$this->db_name = $database_file;

		parent::__construct();
	}
}

/**
 * The data layer of a wiki that uses MySQL.
 *
 * The connection is not opened, only the SQL of the driver is built. A
 * server of MySQL is not available in the environment of the test.
 */
final class dbal_test_mysql_dbal extends Dbal
{
	public string $db_driver = 'mysqli';
	public string $db_name = '';
	public string $db_user = '';
	public string $db_password = '';
	public int $debug = 0;
	public int $sql_mode = 0;
	public string $db_collation = '';
	public string $db_vendor = 'mysql';
	public bool $is_sqlite = false;
	public bool $cache_sql = false;
	public int $cache_sql_ttl = 60;

	public function __construct(string $driver = 'mysqli')
	{
		$this->db_driver = $driver;
	}
}

/**
 * The SQL of PostgreSQL, built without opening a server connection.
 */
final class dbal_test_pgsql_dbal extends Dbal
{
	public string $db_driver = 'pgsql';
	public string $db_name = 'wacko_test';
	public string $db_user = '';
	public string $db_password = '';
	public int $debug = 0;
	public int $sql_mode = 0;
	public string $db_collation = '';
	public string $db_vendor = 'postgresql';
	public bool $is_sqlite = false;
	public bool $cache_sql = false;
	public int $cache_sql_ttl = 60;

	public function __construct()
	{
		// Build the SQL without opening a connection.
	}

	public function quote(?string $string): string
	{
		return Ut::escape_pgsql($string ?? '');
	}
}

/**
 * Unit tests for the data layer.
 *
 * The data layer builds the SQL of the wiki and the four drivers execute
 * it. A wrong quote or a wrong date breaks the wiki in a way that only
 * shows up in production, so the layer is tested against SQLite.
 */
final class DbalTest extends UnitTestCase
{
	/**
	 * The file of the database of the test.
	 */
	private string $database_file = '';

	/**
	 * The data layer of the test.
	 */
	private dbal_test_dbal $dbal;

	protected function setUp(): void
	{
		parent::setUp();

		if (!extension_loaded('sqlite3'))
		{
			self::markTestSkipped('The SQLite3 extension is not installed.');
		}

		$this->database_file = $this->temporary_directory('data') . '/wiki.sqlite';

		// The cache of the SQL is shared by the whole process, every test
		// starts with an empty one.
		foreach (glob(CACHE_SQL_DIR . '/*') ?: [] as $file)
		{
			@unlink($file);
		}

		$database = new SQLite3($this->database_file);
		$database->exec('CREATE TABLE page (page_id INTEGER PRIMARY KEY, tag TEXT NOT NULL, title TEXT NOT NULL)');
		$database->close();

		$this->dbal = new dbal_test_dbal($this->database_file);
	}

	/*
	 * The quoting of the values
	 */

	public function test_a_value_is_quoted(): void
	{
		self::assertSame("'HomePage'", $this->dbal->q('HomePage'));
	}

	public function test_a_quote_in_a_value_is_escaped(): void
	{
		$quoted = $this->dbal->q("O'Brien");

		self::assertSame("'O''Brien'", $quoted);
	}

	public function test_a_value_with_a_semicolon_stays_a_value(): void
	{
		$value = "'; DROP TABLE page; --";

		$this->insert($value, 'The title');

		// The value is a value and not a statement, the table is still
		// there and the value is the one that was asked for.
		$row = $this->dbal->load_single('SELECT tag FROM page');

		self::assertIsArray($row);
		self::assertSame($value, $row['tag']);
		self::assertSame(1, (int) $this->dbal->load_single('SELECT COUNT(*) AS count FROM page')['count']);
	}

	public function test_an_empty_value_is_quoted(): void
	{
		self::assertSame("''", $this->dbal->q(''));
		self::assertSame("''", $this->dbal->q(null));
	}

	/*
	 * The dates
	 */

	public function test_date_of_wiki_is_in_utc(): void
	{
		// The time of the wiki is in UTC, the offset of the server is
		// not part of the date.
		self::assertSame('2026-11-28 10:34:56', $this->dbal->date('2026-11-28 12:34:56 +02:00'));
		self::assertSame('2026-11-28 12:34:56', $this->dbal->date('2026-11-28 12:34:56 UTC'));
	}

	public function test_timestamp_of_database_depends_on_driver(): void
	{
		self::assertSame("datetime('now')", $this->dbal->utc_dt());
	}

	public function test_date_in_past_depends_on_driver(): void
	{
		self::assertSame("datetime('now', '-7 days')", $this->dbal->date_sub(7, 'days'));
		self::assertSame("datetime('now', '-30 seconds')", $this->dbal->date_sub(30, 'seconds'));
	}

	public function test_an_empty_date_is_no_date(): void
	{
		self::assertTrue($this->dbal->is_null_date(null));
		self::assertTrue($this->dbal->is_null_date(''));
		self::assertTrue($this->dbal->is_null_date('0000-00-00 00:00:00'));
		self::assertFalse($this->dbal->is_null_date('2026-11-28 12:34:56'));
	}

	/*
	 * The queries
	 */

	public function test_rows_of_a_query_are_read(): void
	{
		$this->insert('HomePage', 'Home Page');
		$this->insert('Login', 'Login');

		$rows = $this->dbal->load_all('SELECT tag, title FROM page ORDER BY tag');

		self::assertCount(2, $rows);
		self::assertSame('HomePage', $rows[0]['tag']);
		self::assertSame('Login', $rows[1]['tag']);
	}

	public function test_first_row_of_a_query_is_read(): void
	{
		$this->insert('HomePage', 'Home Page');

		$row = $this->dbal->load_single('SELECT tag, title FROM page');

		self::assertIsArray($row);
		self::assertSame('HomePage', $row['tag']);
	}

	public function test_an_empty_query_has_no_row(): void
	{
		self::assertNull($this->dbal->load_single('SELECT tag, title FROM page'));
		self::assertSame([], $this->dbal->load_all('SELECT tag, title FROM page'));
	}

	public function test_number_of_changed_rows_is_reported(): void
	{
		$this->insert('HomePage', 'Home Page');
		$this->insert('Login', 'Login');

		$this->dbal->sql_query('UPDATE page SET title = \'Home\' WHERE tag = \'HomePage\'');

		self::assertSame(1, $this->dbal->affected_rows);
	}

	public function test_a_query_that_changes_nothing_changes_no_row(): void
	{
		$this->dbal->sql_query('UPDATE page SET title = \'Home\' WHERE tag = \'Nothing\'');

		self::assertSame(0, $this->dbal->affected_rows);
	}

	public function test_rows_of_a_query_are_released(): void
	{
		$this->insert('HomePage', 'Home Page');

		$result = $this->dbal->sql_query('SELECT tag FROM page');

		self::assertNotNull($result);
		self::assertNull($this->dbal->free_result($result));
	}

	/*
	 * The SQL of the drivers
	 */

	public function test_binary_type_depends_on_driver(): void
	{
		self::assertSame('TEXT', $this->dbal->binary());
	}

	public function test_collation_depends_on_driver(): void
	{
		self::assertSame('NOCASE', $this->dbal->collate());
	}

	public function test_limit_depends_on_driver(): void
	{
		self::assertSame('', $this->dbal->limit());
	}

	public function test_year_of_a_column_depends_on_driver(): void
	{
		// MySQL and SQLite name the function of the year differently, the
		// wiki must not write the SQL of one of them for the other.
		self::assertSame("CAST(strftime('%Y', modified) AS INTEGER)", $this->dbal->year('modified'));
		self::assertSame('YEAR(modified)', $this->mysql()->year('modified'));
	}

	/*\f
	 * The SQL of MySQL
	 */

	public function test_timestamp_of_mysql_depends_on_driver(): void
	{
		self::assertSame('UTC_TIMESTAMP()', $this->mysql()->utc_dt());
	}

	public function test_binary_type_of_mysql_depends_on_driver(): void
	{
		self::assertSame('BINARY', $this->mysql()->binary());
	}

	public function test_collation_of_mysql_depends_on_driver(): void
	{
		self::assertSame('utf8mb4_unicode_520_ci', $this->mysql()->collate());
	}

	public function test_limit_of_mysql_depends_on_driver(): void
	{
		self::assertSame('LIMIT 1', $this->mysql()->limit());
	}

	public function test_date_in_past_of_mysql_depends_on_driver(): void
	{
		$dbal = $this->mysql();

		self::assertSame('DATE_SUB(UTC_TIMESTAMP(), INTERVAL 7 DAY)', $dbal->date_sub(7, 'days'));
		self::assertSame('DATE_SUB(UTC_TIMESTAMP(), INTERVAL 30 SECOND)', $dbal->date_sub(30, 'seconds'));
	}

	public function test_driver_of_pdo_builds_same_sql_for_mysql(): void
	{
		$dbal = $this->mysql('mysql_pdo');

		self::assertSame('UTC_TIMESTAMP()', $dbal->utc_dt());
		self::assertSame('BINARY', $dbal->binary());
		self::assertSame('utf8mb4_unicode_520_ci', $dbal->collate());
		self::assertSame('LIMIT 1', $dbal->limit());
		self::assertSame('DATE_SUB(UTC_TIMESTAMP(), INTERVAL 7 DAY)', $dbal->date_sub(7, 'days'));
	}

	public function test_driver_of_pdo_builds_sql_of_sqlite(): void
	{
		$dbal = new dbal_test_pdo_dbal($this->database_file);

		self::assertSame("datetime('now')", $dbal->utc_dt());
		self::assertSame('TEXT', $dbal->binary());
		self::assertSame('NOCASE', $dbal->collate());
		self::assertSame('', $dbal->limit());
		self::assertSame("datetime('now', '-7 days')", $dbal->date_sub(7, 'days'));
	}

	public function test_driver_of_pdo_builds_sql_of_postgresql(): void
	{
		$dbal = new dbal_test_pgsql_dbal();

		self::assertSame("(CURRENT_TIMESTAMP AT TIME ZONE 'UTC')", $dbal->utc_dt());
		self::assertSame("((CURRENT_TIMESTAMP AT TIME ZONE 'UTC') - make_interval(days => 7))", $dbal->date_sub(7, 'days'));
		self::assertSame("((CURRENT_TIMESTAMP AT TIME ZONE 'UTC') - make_interval(secs => 30))", $dbal->date_sub(30, 'seconds'));
		self::assertSame('TEXT', $dbal->binary());
		self::assertSame('wacko_unicode_ci_ai', $dbal->collate());
		self::assertSame('', $dbal->limit());
		self::assertSame('CAST(EXTRACT(YEAR FROM modified) AS INTEGER)', $dbal->year('modified'));
		self::assertSame("p.tag ~ 'News/.+'", $dbal->regexp('p.tag', 'News/.+'));
		self::assertSame("p.tag ~* 'News/.+'", $dbal->regexp('p.tag', 'News/.+', false));
	}

	public function test_postgresql_quoting_uses_standard_conforming_strings(): void
	{
		$dbal = new dbal_test_pgsql_dbal();
		$value = "back\\slash\nO'Brien";

		self::assertSame("'back\\slash\nO''Brien'", $dbal->q($value));
		self::assertSame("back\\slash\nO''Brien", Ut::escape_pgsql($value));
	}

	/*\f
	 * The low level of the layer
	 */

	public function test_value_is_escaped_without_quotes(): void
	{
		self::assertSame("O''Brien", $this->dbal->quote("O'Brien"));
	}

	public function test_low_level_query_is_executed(): void
	{
		$this->insert('HomePage', 'Home Page');

		$result = $this->dbal->ll_query('SELECT tag FROM page');

		self::assertNotNull($result);
		self::assertSame(['tag' => 'HomePage'], $this->dbal->fetch_assoc($result));
	}

	public function test_number_of_changed_rows_is_reported_by_driver(): void
	{
		$this->insert('HomePage', 'Home Page');

		$result = $this->dbal->ll_query("UPDATE page SET title = 'Home' WHERE tag = 'HomePage'");

		self::assertSame(1, $this->dbal->affected_rows($result));
	}

	/*\f
	 * The instrumentation of the queries
	 */

	public function test_queries_are_not_measured_without_debug(): void
	{
		$this->dbal->sql_query('SELECT tag FROM page');

		self::assertSame(0.0, $this->dbal->query_time);
		self::assertSame([], $this->dbal->query_log);
	}

	public function test_time_of_queries_is_measured_with_debug(): void
	{
		$this->dbal->debug = 2;

		$this->dbal->sql_query('SELECT tag FROM page');
		$this->dbal->sql_query('SELECT tag FROM page');
		$this->dbal->sql_query('SELECT tag FROM page');

		self::assertGreaterThan(0, $this->dbal->query_time);
	}

	public function test_queries_are_logged_with_debug(): void
	{
		$this->dbal->debug = 3;

		$this->insert('HomePage', 'Home Page');

		self::assertCount(1, $this->dbal->query_log);
		self::assertStringContainsString('INSERT INTO page', $this->dbal->query_log[0][0]);
		self::assertSame(1, $this->dbal->query_log[0][2]);
		self::assertIsString($this->dbal->query_log[0][3]);
	}

	public function test_query_is_shown_when_debug_asks_for_it(): void
	{
		ob_start();
		$this->dbal->sql_query('SELECT tag FROM page', 1);
		$output = ob_get_clean();

		self::assertSame('(QUERY: SELECT tag FROM page)', $output);
	}

	/*
	 * The cache of the SQL
	 */

	public function test_result_of_a_query_is_cached(): void
	{
		$this->dbal->cache_sql = true;

		$this->insert('HomePage', 'Home Page');

		$rows = $this->dbal->load_all('SELECT tag FROM page', true);

		self::assertCount(1, $rows);

		// The page is gone, the cache still knows it.
		$this->dbal->sql_query('DELETE FROM page');

		$cached = $this->dbal->load_all('SELECT tag FROM page', true);

		self::assertCount(1, $cached);
		self::assertSame('HomePage', $cached[0]['tag']);
	}

	public function test_cache_of_sql_is_written(): void
	{
		$this->dbal->cache_sql = true;

		$this->insert('HomePage', 'Home Page');

		$this->dbal->load_all('SELECT tag FROM page', true);

		self::assertNotEmpty(glob(CACHE_SQL_DIR . '/*') ?: []);
	}

	public function test_cache_of_sql_is_invalidated(): void
	{
		$this->dbal->cache_sql = true;

		$this->insert('HomePage', 'Home Page');

		$this->dbal->load_all('SELECT tag FROM page', true);

		$this->dbal->invalidate_sql_cache();

		$this->dbal->sql_query('DELETE FROM page');

		self::assertSame([], $this->dbal->load_all('SELECT tag FROM page', true));
	}

	public function test_queries_with_same_text_share_cache(): void
	{
		$this->dbal->cache_sql = true;

		$this->insert('HomePage', 'Home Page');

		$this->dbal->load_all("SELECT tag FROM page WHERE title = 'Home Page'", true);

		$files = glob(CACHE_SQL_DIR . '/*') ?: [];

		self::assertCount(1, $files);

		$this->dbal->load_all("SELECT  tag\n\tFROM page WHERE title = 'Home Page'", true);

		self::assertCount(1, glob(CACHE_SQL_DIR . '/*') ?: []);
	}

	public function test_queries_with_a_different_text_have_their_own_cache(): void
	{
		$this->dbal->cache_sql = true;

		$this->insert('HomePage', 'Home Page');

		$this->dbal->load_all('SELECT tag FROM page', true);
		$this->dbal->load_all('SELECT title FROM page', true);

		self::assertCount(2, glob(CACHE_SQL_DIR . '/*') ?: []);
	}

	public function test_queries_with_a_different_text_in_a_string_have_their_own_cache(): void
	{
		$this->dbal->cache_sql = true;

		// The space in the text of the query does not matter, the space
		// in the text of the value does.
		$this->dbal->load_all("SELECT tag FROM page WHERE title = 'Home  Page'", true);
		$this->dbal->load_all("SELECT tag FROM page WHERE title = 'Home Page'", true);

		self::assertCount(2, glob(CACHE_SQL_DIR . '/*') ?: []);
	}

	public function test_empty_result_is_served_from_cache(): void
	{
		$this->dbal->cache_sql = true;
		$this->dbal->debug = 3;

		self::assertSame([], $this->dbal->load_all('SELECT tag FROM page', true));
		self::assertSame([], $this->dbal->load_all('SELECT tag FROM page', true));

		// The second query was answered by the cache.
		self::assertCount(1, $this->dbal->query_log);
	}

	public function test_a_broken_cache_is_a_miss_of_cache(): void
	{
		$this->dbal->cache_sql = true;
		$this->dbal->debug = 3;

		$this->dbal->load_all('SELECT tag FROM page', true);

		foreach (glob(CACHE_SQL_DIR . '/*') ?: [] as $file)
		{
			file_put_contents($file, 'not a cache');
		}

		$this->dbal->load_all('SELECT tag FROM page', true);

		// The file of the cache was broken, the query ran again.
		self::assertCount(2, $this->dbal->query_log);
	}

	public function test_cache_of_sql_is_dropped_when_it_is_too_old(): void
	{		$this->dbal->cache_sql = true;
		$this->dbal->debug = 3;

		$this->dbal->load_all('SELECT tag FROM page', true);

		foreach (glob(CACHE_SQL_DIR . '/*') ?: [] as $file)
		{
			// The file of the cache is from the beginning of the time,
			// it is older than every lifetime of the cache.
			touch($file, 1);
		}

		$this->dbal->load_all('SELECT tag FROM page', true);

		// The cache was too old, the query ran again.
		self::assertCount(2, $this->dbal->query_log);
	}

	public function test_cache_of_sql_is_not_written_without_cache(): void
	{
		$this->dbal->load_all('SELECT tag FROM page', true);

		self::assertSame([], glob(CACHE_SQL_DIR . '/*') ?: []);
	}

	public function test_file_of_cache_is_not_readable_by_others(): void
	{
		$this->dbal->cache_sql = true;

		$this->dbal->load_all('SELECT tag FROM page', true);

		$files = glob(CACHE_SQL_DIR . '/*') ?: [];

		self::assertCount(1, $files);
		self::assertSame(CHMOD_SAFE, fileperms($files[0]) & 0777);
	}

	/*
	 * A broken query
	 */

	public function test_a_broken_query_is_reported_without_ending_request(): void
	{
		// The response of the wiki is already complete when the cache of
		// the query is written, a broken query must not replace it with
		// an error of the database.
		$this->expectException(RuntimeException::class);

		$this->dbal->sql_query_nonfatal('SELECT * FROM a_table_that_does_not_exist');
	}

	public function test_a_broken_query_keeps_request_alive(): void
	{
		try {
			$this->dbal->sql_query_nonfatal('SELECT * FROM a_table_that_does_not_exist');
		}
		catch (RuntimeException) {
			// The error is reported to the caller.
		}

		// The data layer still works after the broken query.
		$this->insert('HomePage', 'Home Page');

		self::assertCount(1, $this->dbal->load_all('SELECT tag FROM page'));
	}

	/*
	 * The driver of PDO
	 */

	public function test_data_layer_works_with_driver_of_pdo(): void
	{
		$dbal = new dbal_test_pdo_dbal($this->database_file);

		$dbal->sql_query('INSERT INTO page (tag, title) VALUES (\'HomePage\', \'Home Page\')');

		$rows = $dbal->load_all('SELECT tag FROM page');

		self::assertCount(1, $rows);
		self::assertSame('HomePage', $rows[0]['tag']);
	}

	public function test_data_layer_quotes_values_of_driver_of_pdo(): void
	{
		$dbal = new dbal_test_pdo_dbal($this->database_file);

		self::assertSame("'O''Brien'", $dbal->q("O'Brien"));
	}

	/*
	 * The helpers
	 */

	/**
	 * The data layer of a wiki that uses MySQL.
	 */
	private function mysql(string $driver = 'mysqli'): dbal_test_mysql_dbal
	{
		return new dbal_test_mysql_dbal($driver);
	}

	/**
	 * Insert a page into the database of the test.
	 */
	private function insert(string $tag, string $title): void
	{
		$this->dbal->sql_query(
			'INSERT INTO page (tag, title) VALUES (' . $this->dbal->q($tag) . ', ' . $this->dbal->q($title) . ')');
	}
}
