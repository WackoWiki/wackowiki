<?php

declare(strict_types=1);

/**
 * Full and cluster backups against a real PostgreSQL server and its clients.
 */
final class PostgresBackupTest extends PostgresTestCase
{
	private Wacko $engine;

	/** @var array<string, array<string, mixed>> */
	private array $tables = [];

	private string $site = '';

	protected function setUp(): void
	{
		parent::setUp();

		$this->site = $this->temporary_directory('pgsql-backup-installer');
		$this->prepare_installer($this->site);
		$result = $this->install_wiki($this->site);
		self::assertStringNotContainsString('class="cross"', $result['stdout']);

		$db = $this->dbal();
		$http = new unit_test_http();
		$this->engine = new Wacko($db, $http);

		$engine = $this->engine;
		$tables = null;
		$directories = null;
		require_once dirname(__DIR__, 3) . '/src/admin/common/database.php';

		if (isset($tables))
		{
			$GLOBALS['postgres_integration_tables'] = $tables;
		}

		$this->tables = $GLOBALS['postgres_integration_tables'] ?? [];
		self::assertNotEmpty($this->tables);
	}

	public function test_a_full_archive_restores_wiki_and_leaves_other_schemas_alone(): void
	{
		$selected = array_keys($this->tables);
		$pack = $this->prepare_pack('postgresql-full');
		$archive = admin_postgresql_backup($this->engine, $this->tables, $pack, $selected, $selected);

		self::assertFileExists($archive);

		$database = $this->connection();
		$database->exec('CREATE SCHEMA other_application');
		$database->exec('CREATE TABLE other_application.keep_me (value TEXT)');
		$database->exec("INSERT INTO other_application.keep_me VALUES ('untouched')");

		// Recreate only the public schema. The archive must restore its custom
		// collation as well as the tables; the other application must survive.
		$this->reset_integration_database();

		admin_postgresql_restore($this->engine, basename($pack), [
			'cluster'		=> '',
			'structure'		=> implode(';', $selected),
			'data'			=> implode(';', $selected),
			'backup_format'	=> 'postgresql-custom-v1',
		], false, $this->tables);

		self::assertSame('untouched', $database->query('SELECT value FROM other_application.keep_me')->fetchColumn());
		self::assertSame('Admin', $database->query("SELECT user_name FROM wacko_user WHERE user_name = 'admin'")->fetchColumn());
		self::assertContains('HomePage', $database->query('SELECT tag FROM wacko_page')->fetchAll(PDO::FETCH_COLUMN));
		self::assertContains('wacko_word', $database->query(
			"SELECT table_name FROM information_schema.tables WHERE table_schema = current_schema()"
		)->fetchAll(PDO::FETCH_COLUMN));

		$database->exec(
			"INSERT INTO wacko_page (tag, title, body, body_r, body_toc, page_lang)
				VALUES ('AfterRestore', 'After Restore', '', '', '', 'en')"
		);
		self::assertGreaterThan(0, (int) $database->query("SELECT page_id FROM wacko_page WHERE tag = 'AfterRestore'")->fetchColumn());
		self::assertSame('upsert', $database->query("SELECT kind FROM wacko_machine_event WHERE tag = 'AfterRestore'")->fetchColumn());
	}

	public function test_a_cluster_archive_uses_conflict_modes_and_handles_no_pages(): void
	{
		$selected = array_keys($this->tables);
		$pack = $this->prepare_pack('postgresql-empty-cluster');
		$log = [
			'cluster'		=> 'NoSuchCluster',
			'structure'		=> implode(';', $selected),
			'data'			=> implode(';', $selected),
			'backup_format'	=> 'postgresql-json-v1',
		];

		foreach ($selected as $table)
		{
			admin_postgresql_get_data($this->engine, $this->tables, $pack, $table, 'NoSuchCluster');
		}

		admin_postgresql_restore($this->engine, basename($pack), $log, false, $this->tables);
		admin_postgresql_restore($this->engine, basename($pack), $log, true, $this->tables);

		$database = $this->connection();
		self::assertGreaterThan(0, (int) $database->query('SELECT COUNT(*) FROM wacko_user')->fetchColumn());
		self::assertSame(0, (int) $database->query("SELECT COUNT(*) FROM wacko_page WHERE tag LIKE 'NoSuchCluster/%'")->fetchColumn());
	}

	private function prepare_pack(string $name): string
	{
		$directory = Ut::file_path(BACKUP_DIR, $name);

		if (is_dir($directory))
		{
			Ut::purge_directory($directory);
		}
		else if (!mkdir($directory, 0700, true) && !is_dir($directory))
		{
			throw new RuntimeException('Unable to create the PostgreSQL backup test directory.');
		}

		return $directory;
	}
}
