<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the store of the sessions in the database.
 *
 * The store of the wiki keeps the session of the visitor in a row of the
 * table of the sessions. The table, the query that writes the row and the
 * lock of the row must work with the database of the wiki: the wiki runs
 * with SQLite and with MySQL, and the SQL of one of them is not understood
 * by the other.
 */
final class SessionDbalStoreTest extends UnitTestCase
{
	/**
	 * The file of the database of the test.
	 */
	private string $database_file = '';

	/**
	 * The data layer of the test.
	 */
	private SessionTestDbal $dbal;

	protected function setUp(): void
	{
		parent::setUp();

		if (!extension_loaded('sqlite3'))
		{
			self::markTestSkipped('The SQLite3 extension is not installed.');
		}

		$this->database_file = $this->temporary_directory('data') . '/wiki.sqlite';

		$database = new SQLite3($this->database_file);
		$database->close();

		$this->dbal = new SessionTestDbal($this->database_file);

		$_COOKIE = [];
		$_SERVER['HTTP_USER_AGENT'] = 'the-agent-of-the-test';
		unset($_SERVER['HTTP_REFERER']);
	}

	protected function tearDown(): void
	{
		$_COOKIE = [];

		parent::tearDown();
	}

	/*
	 * The table of the sessions
	 */

	public function test_table_of_sessions_is_created(): void
	{
		$store = $this->make_store();

		self::assertTrue($store->open_store('Session'));

		$table = $this->dbal->load_single("SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'w_session'");

		self::assertIsArray($table);
		self::assertSame('w_session', $table['name']);
	}

	public function test_table_of_sessions_is_created_only_once(): void
	{
		$store = $this->make_store();

		$store->open_store('Session');
		$store->open_store('Session');

		$tables = $this->dbal->load_all("SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'w_session'");

		self::assertCount(1, $tables);
	}

	/*
	 * The session of the visitor
	 */

	public function test_session_is_written_to_database(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');

		self::assertTrue($store->write_store($this->id(), 'the data of the session'));

		$row = $this->dbal->load_single('SELECT session_data FROM w_session');

		self::assertIsArray($row);
		self::assertSame('the data of the session', $row['session_data']);
	}

	public function test_session_is_read_back(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');

		self::assertSame('the data of the session', $store->read_store($this->id()));
	}

	public function test_an_unknown_session_is_not_found(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');

		self::assertFalse($store->read_store($this->id()));
	}

	public function test_row_of_session_does_not_hold_id_of_session(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');

		$row = $this->dbal->load_single('SELECT session_id FROM w_session');

		self::assertIsArray($row);
		self::assertNotSame($this->id(), $row['session_id']);
	}

	public function test_session_is_destroyed(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');

		self::assertTrue($store->destroy_store());

		$row = $this->dbal->load_single('SELECT session_id FROM w_session');

		self::assertNull($row);
	}

	public function test_garbage_collector_removes_expired_sessions(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');

		$this->dbal->sql_query(
			'INSERT INTO w_session (session_id, session_data, session_expire) VALUES ("the-id", "the-data", 1)'
		);

		self::assertSame(1, $store->collect_store());

		$row = $this->dbal->load_single('SELECT session_id FROM w_session');

		self::assertNull($row);
	}

	public function test_garbage_collector_keeps_young_sessions(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');

		self::assertSame(0, $store->collect_store());

		$row = $this->dbal->load_single('SELECT session_id FROM w_session');

		self::assertIsArray($row);
	}

	public function test_session_of_visitor_is_written_to_database(): void
	{
		$store = $this->make_store();
		$store->start('Session');
		$store['the-data'] = 'the value';
		$store->write_close();

		$row = $this->dbal->load_single('SELECT session_data FROM w_session');

		self::assertIsArray($row);
		self::assertStringContainsString('the value', (string) $row['session_data']);
	}

	public function test_session_of_visitor_is_read_from_database(): void
	{
		$first = $this->make_store();
		$first->start('Session');
		$first['the-data'] = 'the value';
		$first->write_close();

		$second = $this->make_store();
		$_COOKIE['Session'] = (string) $first->id();
		$second->start('Session');

		self::assertSame('the value', $second['the-data']);
		self::assertSame($first->id(), $second->id());
	}

	/*
	 * The SQL of MySQL
	 */

	public function test_table_of_mysql_is_created_with_engine_of_mysql(): void
	{
		$database = new SessionDbalDatabase();
		$store = $this->make_database_store($database);

		$store->open_store('Session');

		self::assertStringContainsString('ENGINE=InnoDB', $database->queries[0]);
	}

	public function test_session_of_mysql_is_written_with_upsert_of_mysql(): void
	{
		$database = new SessionDbalDatabase();
		$store = $this->make_database_store($database);

		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');

		$queries = implode("\n", $database->queries);

		self::assertStringContainsString('ON DUPLICATE KEY UPDATE', $queries);
	}
	public function test_session_of_mysql_is_locked_with_lock_of_mysql(): void
	{
		$database = new SessionDbalDatabase();
		$store = $this->make_database_store($database);

		$store->open_store('Session');
		$store->read_store($this->id());

		$queries = implode("\n", $database->queries);

		self::assertStringContainsString('GET_LOCK', $queries);
	}

	public function test_lock_of_mysql_is_held_until_session_is_closed(): void
	{
		$database = new SessionDbalDatabase();
		$store = $this->make_database_store($database);

		$store->open_store('Session');
		$store->read_store($this->id());
		$store->read_store($this->id());

		$locks = substr_count(implode("\n", $database->queries), 'GET_LOCK');

		self::assertSame(1, $locks);
	}

	public function test_session_of_sqlite_does_not_use_lock_of_mysql(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->read_store($this->id());

		$queries = implode("\n", $this->dbal->query_log);

		self::assertStringNotContainsString('GET_LOCK', $queries);
	}

	public function test_table_of_postgresql_stores_binary_data(): void
	{
		$database = new SessionDbalDatabase();
		$database->db_driver = 'pgsql';
		$store = $this->make_database_store($database);

		$store->open_store('Session');

		self::assertStringContainsString('session_data BYTEA NOT NULL', $database->queries[0]);
		self::assertStringContainsString('session_expire BIGINT NOT NULL', $database->queries[0]);
		self::assertStringNotContainsString('ENGINE=', $database->queries[0]);
	}

	public function test_session_of_postgresql_is_written_with_an_upsert_and_hexadecimal_bytes(): void
	{
		$database = new SessionDbalDatabase();
		$database->db_driver = 'pgsql';
		$store = $this->make_database_store($database);
		$text = "binary\\data\x00'O'Brien";

		$store->open_store('Session');
		$store->write_store($this->id(), $text);

		$queries = implode("\n", $database->queries);

		self::assertStringContainsString('ON CONFLICT(session_id) DO UPDATE SET', $queries);
		self::assertStringContainsString("decode('" . bin2hex($text) . "', 'hex')", $queries);
		self::assertStringNotContainsString('ON DUPLICATE KEY UPDATE', $queries);
	}

	public function test_lock_of_postgresql_is_held_once_and_released(): void
	{
		$database = new SessionDbalDatabase();
		$database->db_driver = 'pgsql';
		$store = $this->make_database_store($database);

		$store->open_store('Session');
		$store->read_store($this->id());
		$store->read_store($this->id());
		$store->close_store();

		$queries = implode("\n", $database->queries);

		self::assertSame(1, substr_count($queries, 'pg_try_advisory_lock'));
		self::assertSame(1, substr_count($queries, 'pg_advisory_unlock'));
		self::assertStringNotContainsString('GET_LOCK', $queries);
	}

	public function test_lock_of_postgresql_honours_timeout(): void
	{
		$database = new SessionDbalDatabase();
		$database->db_driver = 'pgsql';
		$database->grant_pgsql_lock = false;
		$store = $this->make_database_store($database);
		$store->cf_dbal_lock_timeout = 0;

		$store->open_store('Session');

		self::assertFalse($store->read_store($this->id()));
		self::assertSame(1, substr_count(implode("\n", $database->queries), 'pg_try_advisory_lock'));
	}

	/*
	 * The helpers of the test
	 */

	/**
	 * A store of the sessions of the test.
	 */
	private function make_store(): SessionDbalStoreProbe
	{
		$db = $this->dbal;
		$store = new SessionDbalStoreProbe($db);

		$store->cf_dbal_table_name = 'w_session';
		$store->cf_secret = 'the-secret-of-the-test';
		$store->cf_cookie_prefix = '';
		$store->cf_prevent_replay = 0;
		$store->cf_regen_probability = 0;
		$store->cf_gc_probability = 0;

		return $store;
	}

	/**
	 * A store of the sessions that talks to the double of the database.
	 */
	private function make_database_store(SessionDbalDatabase $database): SessionDbalStoreProbe
	{
		$store = new SessionDbalStoreProbe($database);

		$store->cf_dbal_table_name = 'w_session';
		$store->cf_secret = 'the-secret-of-the-test';
		$store->cf_cookie_prefix = '';
		$store->cf_prevent_replay = 0;

		return $store;
	}

	/**
	 * The id of a session of the test.
	 */
	private function id(): string
	{
		return 'AAAAAAAAAAAAAAAAAAAAA';
	}
}
