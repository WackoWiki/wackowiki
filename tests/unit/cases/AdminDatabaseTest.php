<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__) . '/support/AdminPostgresDatabase.php';

/**
 * Contract tests of the modules of the administration panel that take care of
 * the database of the wiki: the backup, the restore and the repair.
 */
final class AdminDatabaseTest extends AdminModuleTestCase
{
	protected function setUp(): void
	{
		parent::setUp();

		// The directory of the backups is shared by the tests of the
		// process: a test must not see the backups of another test.
		foreach (glob(BACKUP_DIR . '/*') ?: [] as $path) {
			$this->remove($path);
		}
	}

	/*
	 * The backup of the database
	 */

	public function test_module_shows_form_of_backup(): void
	{
		$output = $this->request('db_backup');

		self::assertStringContainsString('Backing up data', $output);
		self::assertStringContainsString('name="backup"', $output);

		// The tables of the wiki are offered to the administrator.
		self::assertStringContainsString('w_page', $output);
		self::assertStringContainsString('name="__str__w_page"', $output);
		self::assertStringContainsString('name="__str__w_word"', $output);
		self::assertStringContainsString('name="__str__w_mail_queue"', $output);
	}

	public function test_module_shows_tables_that_are_not_backed_up(): void
	{
		$output = $this->request('db_backup');

		// The cache, the log and the referrers hold no data of the wiki:
		// the administrator may not back them up.
		self::assertStringNotContainsString('name="__dat__w_cache" value="data" checked', $output);
		self::assertStringNotContainsString('name="__dat__w_log" value="data" checked', $output);
		self::assertStringNotContainsString('name="__dat__w_referrer" value="data" checked', $output);
	}

	public function test_links_of_scheme_hold_every_parameter_once(): void
	{
		$output = $this->request('db_backup');

		// The link that switches the structure off holds the parameter of
		// the structure twice when the scheme of the screen is written as
		// a text and the value of the link is added to it.
		preg_match_all('#href="([^"]*structure=[^"]*)"#', $output, $matches);

		self::assertNotEmpty($matches[1], 'The screen has no link for the structure of the backup.');

		foreach ($matches[1] as $link)
		{
			self::assertSame(
				1,
				substr_count($link, 'structure='),
				'The link of the structure holds the parameter more than once: ' . $link
			);
		}
	}

	public function test_backup_of_database_is_made(): void
	{
		$package = $this->make_backup();

		self::assertDirectoryExists($package);
		self::assertFileExists($package . '/' . BACKUP_FILE_LOG);

		// The backup of a wiki of SQLite holds the file of the database.
		self::assertFileExists($package . '/backup.db');
	}

	public function test_backup_of_database_holds_note_of_administrator(): void
	{
		$package = $this->make_backup('The backup of the test');

		$log = json_decode((string) file_get_contents($package . '/' . BACKUP_FILE_LOG), true);

		self::assertIsArray($log, 'The log of the backup is broken.');
		self::assertSame('The backup of the test', $log['note']);
		self::assertSame('SQLite3', $log['db_engine']);
	}

	public function test_backup_of_database_is_announced(): void
	{
		$this->make_backup();

		self::assertStringContainsString('Backing up and archiving completed', $this->backup_output);
	}

	/*
	 * The restore of the database
	 */

	public function test_module_shows_backups_of_wiki(): void
	{
		$package = $this->make_backup();

		$output = $this->request('db_restore');

		self::assertStringContainsString('Restoring backup data', $output);
		self::assertStringContainsString(basename($package), $output);
	}

	public function test_module_says_so_when_wiki_has_no_backup(): void
	{
		$output = $this->request('db_restore');

		self::assertStringContainsString('No backups available', $output);
	}

	public function test_restore_of_backup_asks_for_confirmation(): void
	{
		$package = $this->make_backup();

		$output = $this->post('db_restore', [
			'restore'		=> '1',
			'backup_id'	=> basename($package),
		]);

		self::assertStringContainsString('name="restore_backup"', $output);
		self::assertStringContainsString(basename($package), $output);
	}

	public function test_backup_of_another_wiki_is_not_restored(): void
	{
		$package = $this->make_backup();

		// The log of the package holds the engine of the database: a
		// package of another wiki may not be restored.
		$file = $package . '/' . BACKUP_FILE_LOG;
		$log = json_decode((string) file_get_contents($file), true);
		$log['db_engine'] = 'InnoDB';
		file_put_contents($file, json_encode($log));

		$output = $this->post('db_restore', [
			'restore'		=> '1',
			'backup_id'	=> basename($package),
		]);

		self::assertStringContainsString('Invalid database engine', $output);
	}

	public function test_a_backup_is_removed(): void
	{
		$package = $this->make_backup();

		$this->post('db_restore', [
			'delete'		=> '1',
			'backup_id'	=> basename($package),
		]);

		self::assertDirectoryDoesNotExist($package);
	}

	public function test_removal_of_a_backup_asks_for_confirmation(): void
	{
		$package = $this->make_backup();

		$output = $this->request('db_restore', [
			'remove'		=> '1',
			'backup_id'	=> basename($package),
		]);

		self::assertStringContainsString('name="delete_backup"', $output);
		self::assertStringContainsString(basename($package), $output);
	}

	/*
	 * The repair of the database
	 */

	public function test_module_shows_form_of_repair(): void
	{
		$output = $this->request('db_repair');

		self::assertStringContainsString('Repair Database', $output);
		self::assertStringContainsString('name="repair"', $output);
		self::assertStringContainsString('name="optimize_repair"', $output);
	}

	public function test_repair_of_database_checks_every_table(): void
	{
		$output = $this->post('db_repair', [
			'repair'	=> '1',
			'action'	=> '1',
		]);

		self::assertStringContainsString('The <code>w_page</code> table is okay', $output);
		self::assertStringContainsString('The <code>w_user</code> table is okay', $output);
		self::assertStringContainsString('Repairs complete', $output);
	}

	public function test_optimization_of_database_rebuilds_statistics_of_every_table(): void
	{
		$output = $this->post('db_repair', [
			'repair'	=> '1',
			'action'	=> '2',
		]);

		self::assertStringContainsString('Successfully optimized the <code>w_page</code> table', $output);
		self::assertStringContainsString('Successfully optimized the <code>w_user</code> table', $output);
	}

	public function test_helper_of_panel_has_name_of_panel(): void
	{
		// The module of the backup uses the helper of the panel: the run
		// of the module loads the file of the common code of the panel.
		$this->request('db_backup');

		// The installer of the wiki declares a function "output_image"
		// with another signature: a process that holds the installer and
		// the panel would die with "Cannot redeclare function".
		self::assertTrue(
			function_exists('admin_output_image'),
			'The panel of the administration has no helper of its own.'
		);
	}

	/*
	 * PostgreSQL backup, restore and maintenance
	 */

	public function test_postgres_maintenance_analyzes_and_optionally_reindexes(): void
	{
		$this->request('db_backup');

		$database = new AdminPostgresDatabase();
		$database->respond('/pg_catalog\.pg_class/', [
			['name' => 'w_page'],
			['name' => 'w_user'],
		]);
		$engine = $database->make_engine();

		$output = $this->run_module($engine, 'db_repair', [], [
			'repair'	=> '1',
			'action'	=> '2',
			'reindex'	=> '1',
		]);

		self::assertContains('REINDEX TABLE "w_page"', $database->writes);
		self::assertContains('ANALYZE "w_page"', $database->writes);
		self::assertContains('ANALYZE "w_user"', $database->writes);
		self::assertStringContainsString('No MySQL table-repair operation was performed', $output);
		self::assertStringNotContainsString('CHECK TABLE', implode("\n", $database->writes));
		self::assertStringNotContainsString('REPAIR TABLE', implode("\n", $database->writes));
	}

	public function test_an_empty_postgres_cluster_uses_no_empty_in_list(): void
	{
		$this->request('db_backup');

		$database = new AdminPostgresDatabase();
		$engine = $database->make_engine();
		$tables = [
			'w_acl' => [
				'name'	=> 'w_acl',
				'where'	=> 'page_id',
				'order'	=> 'page_id',
				'limit'	=> 1000,
			],
		];

		self::assertSame(0, get_data($engine, $tables, BACKUP_DIR, 'w_acl', 'MissingPostgresCluster'));

		$queries = implode("\n", $database->reads);

		self::assertStringContainsString('page_id IN (0)', $queries);
		self::assertStringNotContainsString('IN ()', $queries);
		self::assertStringContainsString('LIMIT 1000 OFFSET 0', $queries);
		@unlink(BACKUP_DIR . '/w_acl' . BACKUP_FILE_DUMP_SUFFIX);
	}

	public function test_postgres_backup_uses_an_array_command_and_secure_environment(): void
	{
		$this->request('db_backup');

		$log = BACKUP_DIR . '/dump.jsonl';
		@unlink($log);
		$database = new AdminPostgresDatabase([
			'pg_dump_binary' => $this->fake_pg_client('pg_dump'),
		]);
		$database->respond('/pg_catalog\.pg_class/', [
			['sequence_name' => 'w_page_page_id_seq'],
		]);
		$engine = $database->make_engine();
		$pack = set_pack_dir(1700000000);
		putenv('WACKO_FAKE_PG_LOG=' . $log);

		try {
			$archive = admin_postgresql_backup(
				$engine,
				[
					'w_page'	=> ['name' => 'w_page'],
					'w_log'		=> ['name' => 'w_log'],
				],
				$pack,
				['w_page', 'w_log', 'unrelated_table'],
				['w_page']
			);
		}
		finally {
			putenv('WACKO_FAKE_PG_LOG');
		}

		self::assertFileExists($archive);
		self::assertFileExists(dirname($archive) . '/data.pg');
		$calls = $this->client_calls($log);
		self::assertCount(2, $calls);
		$structure_arguments = $calls[0]['arguments'];
		$data_arguments = $calls[1]['arguments'];

		self::assertContains('--format=custom', $structure_arguments);
		self::assertContains('--schema-only', $structure_arguments);
		self::assertContains('--table="public"."w_log"', $structure_arguments);
		self::assertContains('--data-only', $data_arguments);
		self::assertContains('--table="public"."w_page"', $data_arguments);
		self::assertContains('--table="public"."w_page_page_id_seq"', $data_arguments);
		self::assertNotContains('--table="public"."w_log"', $data_arguments);
		self::assertNotContains('--table="public"."unrelated_table"', $structure_arguments);
		self::assertStringNotContainsString('secret-password', implode(' ', array_merge($structure_arguments, $data_arguments)));
		self::assertSame('secret-password', $calls[0]['environment']['PGPASSWORD']);
		self::assertSame('wacko_test', $calls[0]['environment']['PGDATABASE']);
	}

	public function test_postgres_backup_reports_an_unavailable_client_clearly(): void
	{
		$this->request('db_backup');

		$database = new AdminPostgresDatabase([
			'pg_dump_binary' => '/missing/postgresql-client/pg_dump',
		]);
		$engine = $database->make_engine();
		$pack = set_pack_dir(1700000004);

		$this->expectException(RuntimeException::class);
		$this->expectExceptionMessage('PostgreSQL client is not executable');

		admin_postgresql_backup(
			$engine,
			['w_page' => ['name' => 'w_page']],
			$pack,
			['w_page'],
			['w_page']
		);
	}

	public function test_postgres_full_restore_cleans_only_objects_of_archive(): void
	{
		$this->request('db_backup');

		$log_file = BACKUP_DIR . '/restore.jsonl';
		@unlink($log_file);
		$database = new AdminPostgresDatabase([
			'pg_restore_binary' => $this->fake_pg_client('pg_restore'),
		]);
		$engine = $database->make_engine();
		$directory = set_pack_dir(1700000001);
		$pack = basename(trim($directory, '/'));
		file_put_contents($directory . '/backup.pg', 'custom-archive');
		$log = [
			'cluster'		=> '',
			'structure'		=> 'w_page',
			'data'			=> 'w_page',
			'backup_format'	=> 'postgresql-custom-v1',
		];
		putenv('WACKO_FAKE_PG_LOG=' . $log_file);

		try {
			admin_postgresql_restore($engine, $pack, $log, false, ['w_page' => ['name' => 'w_page']]);
		}
		finally {
			putenv('WACKO_FAKE_PG_LOG');
		}

		$calls = $this->client_calls($log_file);
		self::assertCount(1, $calls);
		$arguments = $calls[0]['arguments'];

		self::assertContains('--clean', $arguments);
		self::assertContains('--if-exists', $arguments);
		self::assertContains('--single-transaction', $arguments);
		self::assertContains('--dbname=wacko_test', $arguments);
		self::assertContains(rtrim($directory, '/') . '/backup.pg', $arguments);
		// The custom archive has table triggers but not their functions. Both
		// functions are prepared before pg_restore recreates the triggers.
		self::assertCount(3, $database->writes);
		self::assertStringContainsString('CREATE COLLATION IF NOT EXISTS "wacko_unicode_ci_ai"', $database->writes[0]);
		self::assertStringContainsString('machine_page_event', $database->writes[1]);
		self::assertStringContainsString('machine_file_event', $database->writes[2]);
		self::assertStringNotContainsString('secret-password', implode(' ', $arguments));
		self::assertTrue(admin_backup_same_engine($engine, 'PostgreSQL'));
		self::assertFalse(admin_backup_same_engine($engine, 'InnoDB'));
	}

	public function test_postgres_data_only_restore_empties_only_selected_tables(): void
	{
		$this->request('db_backup');

		$log_file = BACKUP_DIR . '/data-only-restore.jsonl';
		$database = new AdminPostgresDatabase([
			'pg_restore_binary' => $this->fake_pg_client('pg_restore'),
		]);
		$engine = $database->make_engine();
		$directory = set_pack_dir(1700000003);
		$pack = basename(trim($directory, '/'));
		file_put_contents($directory . '/data.pg', 'custom-archive');
		$log = [
			'cluster'		=> '',
			'structure'		=> '',
			'data'			=> 'w_page',
			'backup_format'	=> 'postgresql-custom-v1',
		];
		putenv('WACKO_FAKE_PG_LOG=' . $log_file);

		try {
			admin_postgresql_restore($engine, $pack, $log, false, ['w_page' => ['name' => 'w_page']]);
		}
		finally {
			putenv('WACKO_FAKE_PG_LOG');
		}

		self::assertCount(2, $database->writes);
		self::assertStringContainsString('CREATE COLLATION IF NOT EXISTS "wacko_unicode_ci_ai"', $database->writes[0]);
		self::assertSame('TRUNCATE TABLE "w_page" RESTART IDENTITY', $database->writes[1]);
		$calls = $this->client_calls($log_file);
		self::assertCount(1, $calls);
		self::assertContains('--data-only', $calls[0]['arguments']);
		self::assertNotContains('--clean', $calls[0]['arguments']);
	}

	public function test_postgres_cluster_restore_uses_conflict_rules_and_preserves_types(): void
	{
		$this->request('db_backup');

		$database = new AdminPostgresDatabase();
		$database->respond('/SELECT a\.attname.*pg_catalog\.pg_attribute/s', [[
			'column_name'		=> 'page_id',
			'data_type'			=> 'integer',
			'identity'			=> 'a',
			'generated'			=> '',
			'column_default'	=> '',
		], [
			'column_name'		=> 'body',
			'data_type'			=> 'text',
			'identity'			=> '',
			'generated'			=> '',
			'column_default'	=> '',
		], [
			'column_name'		=> 'payload',
			'data_type'			=> 'bytea',
			'identity'			=> '',
			'generated'			=> '',
			'column_default'	=> '',
		], [
			'column_name'		=> 'search_vector',
			'data_type'			=> 'tsvector',
			'identity'			=> '',
			'generated'			=> 's',
			'column_default'	=> '',
		]]);
		$database->respond('/SELECT i\.indexrelid.*pg_catalog\.pg_index/s', [[
			'index_id'		=> '12345',
			'is_primary'	=> true,
			'column_name'	=> 'page_id',
		]]);
		$engine = $database->make_engine();
		$directory = set_pack_dir(1700000002);
		$pack = basename(trim($directory, '/'));
		$file = gzopen($directory . '/w_page' . BACKUP_FILE_DUMP_SUFFIX, 'wb');
		self::assertIsResource($file);
		gzwrite($file, json_encode([
			'page_id'	=> 42,
			'body'		=> '',
			'payload'	=> ['__wacko_binary' => base64_encode("\x00\xFF")],
		], JSON_THROW_ON_ERROR) . "\n");
		gzclose($file);

		self::assertSame(1, admin_postgresql_put_data($engine, $pack, 'w_page', false));

		$replace = $database->writes[0];
		self::assertStringContainsString('OVERRIDING SYSTEM VALUE', $replace);
		self::assertStringContainsString('ON CONFLICT ("page_id") DO UPDATE', $replace);
		self::assertStringContainsString('"body" = EXCLUDED."body"', $replace);
		self::assertStringContainsString('::bytea', $replace);
		self::assertStringContainsString('00ff', $replace);
		self::assertStringNotContainsString('search_vector', $replace);
		self::assertStringNotContainsString('REPLACE INTO', $replace);
		self::assertStringContainsString('SELECT setval(', implode("\n", $database->writes));

		$database->writes = [];
		self::assertSame(1, admin_postgresql_put_data($engine, $pack, 'w_page', true));
		self::assertStringContainsString('ON CONFLICT DO NOTHING', $database->writes[0]);
		self::assertStringNotContainsString('INSERT IGNORE', $database->writes[0]);
	}

	public function test_postgres_moderation_reads_next_id_from_owned_sequence(): void
	{
		$database = new AdminPostgresDatabase();
		$database->respond('/pg_sequence_last_value/', [['next_id' => 77]]);
		$engine = $database->make_engine();
		$runner = function (string $file): void {
			include $file;
		};
		$redirected = false;

		try {
			// There is no page in this request: the handler declares its helper
			// and redirects, which lets the test call the helper without a forum.
			$runner->call($engine, dirname(__DIR__, 3) . '/src/handler/page/moderate.php');
		}
		catch (ActionRedirect $redirect) {
			$redirected = true;
		}

		self::assertTrue($redirected);
		self::assertSame(77, moderate_next_page_id($engine));

		$query = implode("\n", $database->reads);
		self::assertStringContainsString('pg_get_serial_sequence', $query);
		self::assertStringContainsString('pg_sequence_last_value', $query);
		self::assertStringContainsString('MAX(page_id)', $query);
		self::assertStringNotContainsString('SHOW TABLE STATUS', $query);
	}

	/*
	 * The helpers of the tests
	 */

	/**
	 * The answer of the module that made the last backup.
	 */
	private string $backup_output = '';

	/**
	 * Create a client that records its arguments and libpq environment.
	 */
	private function fake_pg_client(string $name): string
	{
		$directory = BACKUP_DIR . '/.pg-tools';

		if (!is_dir($directory))
		{
			mkdir($directory, 0700, true);
		}

		$file = $directory . '/' . $name . '.php';
		$script = <<<'PHP'
#!/usr/bin/env php
<?php

$record = [
	'arguments' => array_slice($argv, 1),
	'environment' => [
		'PGHOST' => getenv('PGHOST'),
		'PGPORT' => getenv('PGPORT'),
		'PGUSER' => getenv('PGUSER'),
		'PGPASSWORD' => getenv('PGPASSWORD'),
		'PGDATABASE' => getenv('PGDATABASE'),
	],
];
file_put_contents(
	getenv('WACKO_FAKE_PG_LOG'),
	json_encode($record, JSON_THROW_ON_ERROR) . "\n",
	FILE_APPEND
);

foreach ($argv as $argument)
{
	if (str_starts_with($argument, '--file='))
	{
		file_put_contents(substr($argument, 7), 'custom-archive');
	}
}
PHP;

		file_put_contents($file, $script);
		chmod($file, 0700);

		return $file;
	}

	/**
	 * Read the calls of the fake PostgreSQL clients.
	 *
	 * @return list<array{arguments: list<string>, environment: array<string, string>}>
	 */
	private function client_calls(string $file): array
	{
		$calls = [];

		foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line)
		{
			$calls[] = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
		}

		return $calls;
	}

	/**
	 * Make a backup of the database of the fixture and return the path of
	 * the package of the backup.
	 *
	 * @param string $note The note of the administrator.
	 */
	private function make_backup(string $note = ''): string
	{
		// The backup of a wiki of SQLite copies the file of the database.
		$file = $this->database_file();

		$this->database->export_database($file);
		$this->database->db_name = $file;

		$this->backup_output = $this->post('db_backup', [
			'start'		=> '1',
			'log_note'	=> $note,
		]);

		$packages = glob(BACKUP_DIR . '/*', GLOB_ONLYDIR) ?: [];

		self::assertCount(1, $packages, 'The backup of the database was not made.');

		return $packages[0];
	}

	/**
	 * The path of the file of the database of the fixture.
	 */
	private function database_file(): string
	{
		return wacko_test_root('database') . '.sqlite';
	}

	/**
	 * Remove a file or a directory with its content.
	 */
	private function remove(string $path): void
	{
		if (!is_dir($path))
		{
			unlink($path);

			return;
		}

		foreach (scandir($path) ?: [] as $entry) {
			if ($entry === '.' || $entry === '..') {
				continue;
			}

			$this->remove($path . '/' . $entry);
		}

		rmdir($path);
	}
}
