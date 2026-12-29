<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the schema of the installer.
 *
 * The installer knows two databases: MySQL and SQLite. The schema of both
 * has to hold the same tables and the same columns, otherwise the wiki
 * works with one of them and breaks with the other one.
 */
final class InstallerSchemaTest extends UnitTestCase
{
	/**
	 * The prefix of the tables in the test.
	 */
	private const PREFIX = 'wackotest_';

	/**
	 * The tables that only SQLite has.
	 *
	 * The full text search of SQLite is a virtual table, MySQL has no
	 * counterpart for it.
	 */
	private const SQLITE_ONLY = ['page_fts'];

	/*
	 * The tables
	 */

	public function test_both_schemas_hold_same_tables(): void
	{
		$mysql = $this->tables_of($this->schema('mysql'));
		$sqlite = $this->tables_of($this->schema('sqlite'));

		$sqlite_only = array_diff(array_keys($sqlite), array_keys($mysql));
		$mysql_only = array_diff(array_keys($mysql), array_keys($sqlite));

		self::assertSame([], array_values($mysql_only), 'These tables only the MySQL schema holds.');
		self::assertSame(
			array_values(self::SQLITE_ONLY),
			array_values($sqlite_only),
			'These tables only the SQLite schema holds.');
	}

	public function test_every_table_is_created(): void
	{
		foreach (['mysql', 'sqlite', 'pgsql'] as $driver)
		{
			$tables = $this->tables_of($this->schema($driver));

			self::assertGreaterThan(20, count($tables), 'The ' . $driver . ' schema holds too few tables.');
		}
	}

	public function test_every_table_can_be_dropped(): void
	{
		foreach (['mysql', 'sqlite', 'pgsql'] as $driver)
		{
			$schema = $this->schema($driver);
			$tables = $this->tables_of($schema);

			foreach (array_keys($tables) as $table)
			{
				if (in_array($table, self::SQLITE_ONLY, true))
				{
					continue;
				}

				self::assertArrayHasKey(
					'tbl_' . $table . '_drop',
					$schema,
					'The ' . $driver . ' schema cannot drop the table ' . $table . '.');
			}
		}
	}

	/*
	 * The columns
	 */

	public function test_both_schemas_hold_same_columns(): void
	{
		$mysql = $this->columns_of($this->schema('mysql'));
		$sqlite = $this->columns_of($this->schema('sqlite'));

		$broken = [];

		foreach ($mysql as $table => $columns)
		{
			if (in_array($table, self::SQLITE_ONLY, true))
			{
				continue;
			}

			if (!array_key_exists($table, $sqlite))
			{
				$broken[$table] = 'the table is missing in SQLite';

				continue;
			}

			$missing = array_diff($columns, $sqlite[$table]);
			$unknown = array_diff($sqlite[$table], $columns);

			if ($missing !== [] || $unknown !== [])
			{
				$broken[$table] = [
					'missing'  => array_values($missing),
					'unknown'  => array_values($unknown),
				];
			}
		}

		self::assertSame([], $broken, 'The columns of the two schemas are not the same.');
	}

	public function test_every_table_has_a_column(): void
	{
		foreach (['mysql', 'sqlite', 'pgsql'] as $driver)
		{
			foreach ($this->columns_of($this->schema($driver)) as $table => $columns)
			{
				self::assertNotEmpty($columns, 'The table ' . $table . ' of the ' . $driver . ' schema has no column.');
			}
		}
	}

	/**
	 * The table of the pages holds an index of the parent of the pages.
	 *
	 * The tree of the sticky rail looks for the children of a page: it
	 * asks the database for the pages whose parent is a page. The column
	 * of the parent is read on every page of the wiki, it needs an index.
	 */
	public function test_table_of_pages_holds_an_index_of_parent(): void
	{
		foreach (['mysql', 'sqlite', 'pgsql'] as $driver)
		{
			$schema = $this->schema($driver);
			$found = false;

			foreach ($this->statements_of((string) $schema['tbl_page']) as $sql)
			{
				if (preg_match('/(?:KEY|INDEX)[^,;]*\(?\s*"?parent_id"?\s*\)?/i', $sql) === 1)
				{
					$found = true;

					break;
				}
			}

			self::assertTrue(
				$found,
				'The schema of ' . $driver . ' holds no index of the parent of the pages.'
			);
		}
	}

	/**
	 * The upgrade of the wiki creates the index of the parent of the pages.
	 *
	 * The schema of a new wiki holds the index of the parent of the pages:
	 * the tree of the sticky rail looks for the children of a page. The wiki
	 * that is upgraded has to get the index as well.
	 */
	public function test_upgrade_of_wiki_creates_index_of_parent_of_pages(): void
	{
		foreach (['mysql', 'sqlite', 'pgsql'] as $driver)
		{
			$found = false;

			foreach ($this->updates_of($driver) as $statement)
			{
				if (preg_match('/CREATE\s+(?:UNIQUE\s+)?INDEX[^;]*parent_id/i', $statement) === 1)
				{
					$found = true;

					break;
				}
			}

			self::assertTrue(
				$found,
				'The update of ' . $driver . ' does not create the index of the parent of the pages.'
			);
		}

		// The statement has to be registered: the installer only runs the
		// statements that the list of the upgrade knows.
		$text = (string) file_get_contents(dirname(__DIR__, 3) . '/src/setup/_insert_queries.php');

		$registered = false;

		foreach (explode("\n", $text) as $line)
		{
			if (str_contains($line, '$upgrade[') && str_contains($line, '$create_index_page_parent_id_r6_3_10'))
			{
				$registered = true;

				break;
			}
		}

		self::assertTrue(
			$registered,
			'The upgrade of the wiki does not know the statement of the index of the parent of the pages.'
		);
	}

	public function test_mail_queue_upgrade_is_registered_and_idempotent(): void
	{
		foreach (['mysql', 'sqlite', 'pgsql'] as $driver)
		{
			$statement = $this->schema_variable($driver, 'create_mail_queue_r6_3_3', true);

			self::assertNotNull($statement, 'The update of ' . $driver . ' has no mail queue.');
			self::assertStringContainsString('CREATE TABLE IF NOT EXISTS', $statement, $driver);
			$worker_statement = $this->schema_variable($driver, 'create_mail_worker_r6_3_3', true);
			self::assertNotNull($worker_statement, 'The update of ' . $driver . ' has no worker heartbeat.');
			self::assertStringContainsString('CREATE TABLE IF NOT EXISTS', $worker_statement, $driver);

			foreach ($this->statements_of($statement) as $sql)
			{
				if (preg_match('/^CREATE(?: UNIQUE)? INDEX/i', $sql))
				{
					self::assertStringContainsString('IF NOT EXISTS', $sql, $driver . ': ' . $sql);
				}
			}
		}

		$text = (string) file_get_contents(dirname(__DIR__, 3) . '/src/setup/_insert_queries.php');

		self::assertStringContainsString('$upgrade[\'6.3.3\']', $text);
		self::assertStringContainsString('$create_mail_queue_r6_3_3', $text);
		self::assertStringContainsString('$create_mail_worker_r6_3_3', $text);
	}

	public function test_machine_event_schema_and_upgrade_are_complete(): void
	{
		foreach (['mysql', 'sqlite', 'pgsql'] as $driver)
		{
			$variables = $this->schema_variables($driver);
			self::assertArrayHasKey('tbl_machine_event', $variables, $driver);
			self::assertArrayHasKey('tbl_machine_event_drop', $variables, $driver);

			$triggers = $variables['machine_event_triggers'];
			self::assertCount($driver === 'pgsql' ? 8 : 6, $triggers, $driver);

			foreach (['machine_page_ai', 'machine_page_ad', 'machine_page_au', 'machine_file_ai', 'machine_file_ad', 'machine_file_au'] as $name)
			{
				self::assertArrayHasKey($name, $triggers, $driver);
			}

			$create = $this->schema_variable($driver, 'create_machine_event_r6_3_5', true);
			self::assertStringContainsString('CREATE TABLE IF NOT EXISTS', $create, $driver);
			self::assertNotEmpty($this->schema_variable($driver, 'create_machine_sync_stream_r6_3_5', true), $driver);

			$updates = $this->schema_variables($driver . '_updates');
			self::assertArrayHasKey('machine_event_triggers', $updates, $driver);
			self::assertArrayHasKey('machine_event_trigger_drops', $updates, $driver);
		}

		$queries = (string) file_get_contents(dirname(__DIR__, 3) . '/src/setup/_insert_queries.php');
		self::assertStringContainsString('$upgrade[\'6.3.5\']', $queries);
		self::assertStringContainsString('$machine_event_triggers', $queries);
		self::assertStringContainsString('$create_machine_sync_stream_r6_3_5', $queries);

		$backup = (string) file_get_contents(dirname(__DIR__, 3) . '/src/admin/common/database.php');
		self::assertStringContainsString("'machine_event'", $backup);
		self::assertStringContainsString('admin_machine_event_restore_triggers', $backup);

		$restore = (string) file_get_contents(dirname(__DIR__, 3) . '/src/admin/module/db_restore.php');
		self::assertStringContainsString('admin_machine_event_restore_triggers($engine)', $restore);
		self::assertStringContainsString('MachineSync::reset($engine)', $restore);
	}

	/*
	 * The updates of the schemas
	 */

	/**
	 * The update statements of SQLite have to be the statements of SQLite.
	 *
	 * The installer runs the update statements of the database that it
	 * upgrades: a statement of MySQL in the file of SQLite ends the update
	 * of the wiki with an error (SQLite knows neither `UNSIGNED` nor the
	 * `AFTER` of a column).
	 */
	public function test_update_statements_of_sqlite_are_statements_of_sqlite(): void
	{
		$statements = $this->updates_of('sqlite');

		self::assertNotEmpty($statements, 'The file of the updates of SQLite holds no statement.');

		$broken = [];

		foreach ($statements as $name => $statement)
		{
			// The statement has to be understood by SQLite: the parser of
			// SQLite answers with a syntax error when it does not. The
			// errors that depend on the state of the database (a column
			// that is already there, a column that is not there yet) are
			// no defects of the statement.
			$database = new SQLite3(':memory:');
			$database->exec('CREATE TABLE test (id INTEGER)');

			// SQLite reads the table of a statement before it reads the
			// statement itself: the table has to be there, else the parser
			// does not reach the syntax of the statement.
			if (preg_match('/ALTER\s+TABLE\s+"?([A-Za-z_][A-Za-z0-9_]*)"?/i', $statement, $matches) === 1)
			{
				$database->exec('CREATE TABLE IF NOT EXISTS "' . $matches[1] . '" (id INTEGER)');
			}

			$prepared = @$database->prepare($statement);

			if ($prepared === false && str_contains($database->lastErrorMsg(), 'syntax error'))
			{
				$broken[$name] = $database->lastErrorMsg();
			}

			$database->close();
		}

		self::assertSame([], $broken, 'These update statements of SQLite are not the statements of SQLite.');
	}

	/**
	 * The update statements of SQLite have to add the columns that the
	 * schema of SQLite holds.
	 *
	 * A wiki that is upgraded receives the columns of the schema of the
	 * release that it upgrades to: a column that the update does not add is
	 * a column that the old wiki does not have.
	 */
	public function test_update_statements_of_sqlite_add_columns_of_schema(): void
	{
		$columns = $this->columns_of($this->schema('sqlite'));

		$added = [];

		foreach ($this->updates_of('sqlite') as $statement)
		{
			if (preg_match('/ADD\s+(?:COLUMN\s+)?([A-Za-z_][A-Za-z0-9_]*)/i', $statement, $matches) === 1)
			{
				$added[] = $matches[1];
			}
		}

		$missing = [];

		foreach ($added as $column)
		{
			if (!in_array($column, $columns['user_setting'] ?? [], true))
			{
				$missing[] = $column;
			}
		}

		self::assertSame([], $missing, 'These columns are added by an update but not by the schema of SQLite.');
	}

	/*
	 * The contract of PostgreSQL
	 */

	public function test_postgresql_holds_same_tables_and_columns_as_mysql(): void
	{
		$mysql_tables = $this->tables_of($this->schema('mysql'));
		$pgsql_tables = $this->tables_of($this->schema('pgsql'));

		self::assertSame(array_keys($mysql_tables), array_keys($pgsql_tables));
		self::assertCount(24, $pgsql_tables);

		$mysql = $this->columns_of($this->schema('mysql'));
		$pgsql = $this->columns_of($this->schema('pgsql'));

		foreach ($mysql as $table => $columns)
		{
			self::assertSame($columns, $pgsql[$table] ?? null, 'The PostgreSQL columns of ' . $table . ' differ.');
		}
	}

	public function test_postgresql_uses_identity_columns_and_right_integer_widths(): void
	{
		$schema = $this->schema('pgsql');
		$tables = $this->tables_of($schema);

		foreach ($tables as $table => $statement)
		{
			if ($table === 'mail_worker')
			{
				// A worker is identified by its stable owner id, not by an
				// auto-generated numeric identity.
				self::assertStringContainsString('PRIMARY KEY ("worker_id")', $statement);
				continue;
			}

			self::assertStringContainsString(
				'GENERATED BY DEFAULT AS IDENTITY',
				$statement,
				'The primary key of ' . $table . ' is not an identity column.');
		}

		// MySQL INT UNSIGNED needs PostgreSQL BIGINT for its full range.
		// SMALLINT UNSIGNED needs INTEGER; the one-byte flags fit SMALLINT.
		self::assertMatchesRegularExpression('/"page_id" BIGINT GENERATED BY DEFAULT AS IDENTITY/', (string) $schema['tbl_page']);
		self::assertMatchesRegularExpression('/"menu_position" INTEGER NOT NULL/', (string) $schema['tbl_menu']);
		self::assertMatchesRegularExpression('/"word_id" INTEGER GENERATED BY DEFAULT AS IDENTITY/', (string) $schema['tbl_word']);
		self::assertMatchesRegularExpression('/"minor_edit" SMALLINT/', (string) $schema['tbl_page']);
		self::assertMatchesRegularExpression('/"sticky_rail_mode" SMALLINT/', (string) $schema['tbl_user_setting']);

		$sql = implode("\n", $schema);

		foreach (['AUTO_INCREMENT', 'UNSIGNED', 'TINYINT', 'MEDIUMINT', 'MEDIUMTEXT', 'DATETIME', '0000-00-00'] as $mysql_only)
		{
			self::assertStringNotContainsString($mysql_only, $sql);
		}
	}

	public function test_postgresql_uses_utc_compatible_timestamps_and_text(): void
	{
		$schema = $this->schema('pgsql');

		foreach (['tbl_file', 'tbl_page', 'tbl_revision', 'tbl_user'] as $table)
		{
			self::assertStringContainsString('TIMESTAMP WITHOUT TIME ZONE', (string) $schema[$table]);
		}

		self::assertMatchesRegularExpression('/"body" TEXT NOT NULL/', (string) $schema['tbl_page']);
		self::assertMatchesRegularExpression('/"body_r" TEXT NOT NULL/', (string) $schema['tbl_page']);
		self::assertMatchesRegularExpression('/"signup_time" TIMESTAMP WITHOUT TIME ZONE NULL DEFAULT NULL/', (string) $schema['tbl_user']);
	}

	public function test_postgresql_has_an_expression_gin_index_and_no_fts_table(): void
	{
		$schema = $this->schema('pgsql');
		$page = (string) preg_replace('/\s+/', ' ', (string) $schema['tbl_page']);

		self::assertStringContainsString(
			'USING GIN ( to_tsvector(\'simple\', coalesce(title, \'\') || \' \' || coalesce(body, \'\')) )',
			$page);
		self::assertArrayNotHasKey('page_fts', $this->tables_of($schema));
		self::assertArrayHasKey('tbl_page_fts_drop', $schema);
		self::assertStringContainsString('DROP INDEX IF EXISTS', (string) $schema['tbl_page_fts_drop']);

		$updates = (string) preg_replace(
			'/\s+/',
			' ',
			(string) $this->schema_variable('pgsql', 'create_index_page_fts_r6_3_10', true));
		self::assertStringContainsString('CREATE INDEX IF NOT EXISTS', $updates);
		self::assertStringContainsString("to_tsvector('simple', coalesce(title, '') || ' ' || coalesce(body, ''))", $updates);

		$queries = (string) file_get_contents(dirname(__DIR__, 3) . '/src/setup/_insert_queries.php');
		self::assertStringContainsString('$create_index_page_fts_r6_3_10', $queries);
	}

	public function test_postgresql_index_names_are_prefixed_unique_and_short_enough(): void
	{
		// The longest suffix is 38 bytes, so a valid 25-byte prefix also
		// exercises PostgreSQL's exact 63-byte boundary.
		$prefix = str_repeat('p', 24) . '_';
		$schema = $this->schema('pgsql', $prefix);
		$names = [];

		foreach ($schema as $statement)
		{
			preg_match_all('/CREATE\s+(?:UNIQUE\s+)?INDEX\s+"([^"]+)"/i', $statement, $matches);

			foreach ($matches[1] as $name)
			{
				self::assertStringStartsWith($prefix, $name);
				self::assertLessThanOrEqual(63, strlen($name), $name . ' is too long for PostgreSQL.');
				$names[] = $name;
			}
		}

		self::assertGreaterThan(50, count($names));
		self::assertSame($names, array_unique($names), 'Index names share a schema in PostgreSQL and must be unique.');
	}

	public function test_postgresql_creates_and_verifies_icu_collation(): void
	{
		$create = (string) $this->schema_variable('pgsql', 'create_collation');
		$verify = (string) $this->schema_variable('pgsql', 'verify_collation');

		foreach ([
			'CREATE COLLATION IF NOT EXISTS "wacko_unicode_ci_ai"',
			'provider = icu',
			"locale = 'und-u-ks-level1'",
			'deterministic = false',
		] as $part)
		{
			self::assertStringContainsString($part, $create);
		}

		foreach (['pg_collation', "collprovider = 'i'", "colllocale = 'und-u-ks-level1'", 'collisdeterministic = false'] as $part)
		{
			self::assertStringContainsString($part, $verify);
		}
	}

	public function test_postgresql_applies_collation_only_to_insensitive_names(): void
	{
		$schema = $this->schema('pgsql');

		foreach ([
			'tbl_user' => 'user_name',
			'tbl_usergroup' => 'group_name',
			'tbl_category' => 'category',
			'tbl_config' => 'config_name',
			'tbl_file' => 'file_name',
		] as $table => $column)
		{
			self::assertMatchesRegularExpression(
				'/^\\s*"' . $column . '" VARCHAR\\([0-9]+\\) COLLATE "wacko_unicode_ci_ai"/m',
				(string) $schema[$table],
				$column . ' does not use the shared Unicode collation.');
		}

		// MySQL declares page and link tags BINARY. They stay case-sensitive.
		foreach (['tbl_page', 'tbl_revision', 'tbl_page_link'] as $table)
		{
			self::assertStringNotContainsString('COLLATE', (string) $schema[$table]);
		}
	}

	public function test_postgresql_synchronizes_every_identity_sequence(): void
	{
		$queries = $this->schema_variable('pgsql', 'sync_identity_sequences');

		self::assertIsArray($queries);
		self::assertCount(23, $queries);

		foreach ($queries as $query)
		{
			self::assertIsString($query);
			self::assertStringContainsString('SELECT setval(', $query);
			self::assertStringContainsString('pg_get_serial_sequence(', $query);
			self::assertStringContainsString('COALESCE((SELECT MAX(', $query);
			self::assertStringEndsWith('false)', $query);
		}
	}

	public function test_postgresql_updates_are_idempotent_and_use_postgresql_syntax(): void
	{
		foreach ($this->updates_of('pgsql') as $name => $statement)
		{
			if (preg_match('/ALTER\s+TABLE.*\bADD\s+COLUMN\b/i', $statement) === 1)
			{
				self::assertStringContainsString('ADD COLUMN IF NOT EXISTS', $statement, $name);
			}

			if (preg_match('/^\s*CREATE\s+INDEX\b/i', $statement) === 1)
			{
				self::assertStringContainsString('CREATE INDEX IF NOT EXISTS', $statement, $name);
			}

			foreach (['UNSIGNED', 'TINYINT', ' ON DUPLICATE KEY ', ' AFTER ', 'UTC_TIMESTAMP()'] as $mysql_only)
			{
				self::assertStringNotContainsString($mysql_only, $statement, $name);
			}
		}

		$rename = $this->updates_of('pgsql')['alter_user_setting_r6_2_9'];
		self::assertStringContainsString('information_schema.columns', $rename);
		self::assertStringContainsString('AND NOT EXISTS', $rename);
		self::assertStringContainsString('END;', $rename);
	}

	/*
	 * The helpers
	 */

	/**
	 * The update statements of a driver.
	 *
	 * @return array<string, string> The name of the statement, the statement.
	 */
	private function updates_of(string $driver): array	{
		$config = [
			'table_prefix' => self::PREFIX,
			'db_charset' => 'utf8mb4',
			'db_collation' => 'utf8mb4_unicode_520_ci',
			'db_engine' => 'InnoDB',
		];

		$file = dirname(__DIR__, 3) . '/src/setup/database/' . $driver . '_updates.php';

		include $file;

		$statements = [];

		foreach (get_defined_vars() as $name => $value)
		{
			if (!is_string($value) || !is_string($name))
			{
				continue;
			}

			if (!str_starts_with($name, 'alter_') && !str_starts_with($name, 'update_') && !str_starts_with($name, 'delete_') && !str_starts_with($name, 'create_'))
			{
				continue;
			}

			$statements[$name] = $value;
		}

		return $statements;
	}

	/**
	 * The variables of a schema file.
	 *
	 * @return array<string, mixed>
	 */
	private function schema(string $driver, string $prefix = self::PREFIX): array
	{
		$schema = [];

		foreach ($this->schema_variables($driver, $prefix) as $name => $value)
		{
			if (!is_string($value) || !str_starts_with((string) $name, 'tbl_'))
			{
				continue;
			}

			$schema[(string) $name] = $value;
		}

		return $schema;
	}

	/**
	 * All variables of a schema file.
	 *
	 * @return array<string, mixed>
	 */
	private function schema_variables(string $driver, string $prefix = self::PREFIX): array
	{
		$config = [
			'table_prefix' => $prefix,
			'db_charset' => 'utf8mb4',
			'db_collation' => 'utf8mb4_unicode_520_ci',
			'db_engine' => 'InnoDB',
		];

		$file = dirname(__DIR__, 3) . '/src/setup/database/' . $driver . '.php';

		include $file;

		return get_defined_vars();
	}

	/**
	 * One variable of a schema or update file.
	 */
	private function schema_variable(string $driver, string $name, bool $updates = false): mixed
	{
		$variables = $this->schema_variables($driver . ($updates ? '_updates' : ''));

		return $variables[$name] ?? null;
	}

	/**
	 * The tables of a schema.
	 *
	 * @param array<string, mixed> $schema
	 * @return array<string, string> The name of the table, the statement.
	 */
	private function tables_of(array $schema): array
	{
		$tables = [];

		foreach ($schema as $name => $statement)
		{
			if (str_ends_with($name, '_drop'))
			{
				continue;
			}

			foreach ($this->statements_of($statement) as $sql)
			{
				$table = $this->table_of($sql);

				if ($table !== null)
				{
					$tables[$table] = $sql;
				}
			}
		}

		return $tables;
	}

	/**
	 * The columns of a schema.
	 *
	 * @param array<string, mixed> $schema
	 * @return array<string, array<int, string>> The name of the table, the columns.
	 */
	private function columns_of(array $schema): array
	{
		$columns = [];

		foreach ($this->tables_of($schema) as $table => $sql)
		{
			$columns[$table] = $this->columns_of_statement($sql);
		}

		return $columns;
	}

	/**
	 * The statements of a schema entry.
	 *
	 * @return array<int, string>
	 */
	private function statements_of(string $entry): array
	{
		$statements = [];

		foreach (explode(';', $entry) as $statement)
		{
			$statement = trim($statement);

			if ($statement !== '')
			{
				$statements[] = $statement;
			}
		}

		return $statements;
	}

	/**
	 * The name of the table of a statement.
	 */
	private function table_of(string $sql): ?string
	{
		// A virtual table of SQLite has no list of columns behind its
		// name, the columns follow behind the name of the module.
		if (!preg_match('/CREATE\s+(?:VIRTUAL\s+)?TABLE\s+(?:"([^"]+)"|([^\s(]+))/i', $sql, $matches))
		{
			return null;
		}

		$name = $matches[1] !== '' ? $matches[1] : $matches[2];

		if (!str_starts_with($name, self::PREFIX))
		{
			return null;
		}

		return substr($name, strlen(self::PREFIX));
	}

	/**
	 * The columns of a statement.
	 *
	 * @return array<int, string>
	 */
	private function columns_of_statement(string $sql): array
	{
		$start = strpos($sql, '(');

		if ($start === false)
		{
			return [];
		}

		$depth = 0;
		$body = '';

		for ($i = $start, $length = strlen($sql); $i < $length; $i++)
		{
			$character = $sql[$i];

			if ($character === '(')
			{
				$depth++;

				if ($depth === 1)
				{
					continue;
				}
			}
			else if ($character === ')')
			{
				$depth--;

				if ($depth === 0)
				{
					break;
				}
			}

			$body .= $character;
		}

		$columns = [];

		foreach ($this->split_of($body) as $part)
		{
			$part = trim($part);

			if ($part === '')
			{
				continue;
			}

			if (!preg_match('/^"?([A-Za-z_][A-Za-z0-9_]*)"?/', $part, $matches))
			{
				continue;
			}

			$column = $matches[1];

			// The keys of a table are not columns.
			if (in_array(strtoupper($column), ['PRIMARY', 'UNIQUE', 'KEY', 'INDEX', 'CONSTRAINT', 'FOREIGN', 'CHECK', 'FULLTEXT', 'SPATIAL'], true))
			{
				continue;
			}

			$columns[] = $column;
		}

		return $columns;
	}

	/**
	 * Split a list of definitions at the commas that are not nested.
	 *
	 * @return array<int, string>
	 */
	private function split_of(string $body): array
	{
		$parts = [];
		$current = '';
		$depth = 0;

		for ($i = 0, $length = strlen($body); $i < $length; $i++)
		{
			$character = $body[$i];

			if ($character === '(')
			{
				$depth++;
			}
			else if ($character === ')')
			{
				$depth--;
			}
			else if ($character === ',' && $depth === 0)
			{
				$parts[] = $current;
				$current = '';

				continue;
			}

			$current .= $character;
		}

		$parts[] = $current;

		return $parts;
	}
}
