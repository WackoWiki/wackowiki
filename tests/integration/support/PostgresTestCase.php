<?php

declare(strict_types=1);

/**
 * The data layer of the dedicated PostgreSQL wiki of the integration tests.
 */
final class postgres_integration_dbal extends Dbal
{
	public string $db_driver = 'pgsql';
	public string $db_host = '';
	public string $db_name = '';
	public string $db_user = '';
	public string $db_password = '';
	public int|string $db_port = 5432;
	public string $db_charset = 'UTF8';
	public string $db_collation = '';
	public string $db_vendor = 'postgresql';
	public string $table_prefix = 'wacko_';
	public int $debug = 0;
	public int $sql_mode = 0;
	public bool $is_sqlite = false;
	public bool $cache_sql = false;
	public int $cache_sql_ttl = 60;

	/** @param array<string, mixed> $config */
	public function __construct(array $config)
	{
		foreach (['db_host', 'db_name', 'db_user', 'db_password', 'db_port'] as $key)
		{
			$this->$key = $config[$key] ?? $this->$key;
		}

		parent::__construct();
	}

	public function get_string(string $name, string $default = ''): string
	{
		return $default;
	}
}

/**
 * Base class for tests that run against a dedicated live PostgreSQL database.
 */
abstract class PostgresTestCase extends UnitTestCase
{
	private const PASSWORD = 'the password';

	/** @var array<string, string> */
	private array $dsn_parts = [];

	protected function setUp(): void
	{
		parent::setUp();

		$this->dsn_parts = $this->parse_dsn();
		$this->reset_integration_database(true);
	}

	protected function connection(): PDO
	{
		$connection = new PDO(
			(string) getenv('WACKO_TEST_PGSQL_DSN'),
			(string) getenv('WACKO_TEST_PGSQL_USER'),
			(string) getenv('WACKO_TEST_PGSQL_PASSWORD'),
			[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
		);
		$connection->exec("SET client_encoding = 'UTF8'");
		$connection->exec("SET TIME ZONE 'UTC'");
		$connection->exec('SET standard_conforming_strings = on');

		return $connection;
	}

	protected function dbal(): postgres_integration_dbal
	{
		return new postgres_integration_dbal([
			'db_host'		=> $this->dsn_parts['host'] ?? 'localhost',
			'db_port'		=> $this->dsn_parts['port'] ?? '5432',
			'db_name'		=> $this->dsn_parts['dbname'],
			'db_user'		=> (string) getenv('WACKO_TEST_PGSQL_USER'),
			'db_password'	=> (string) getenv('WACKO_TEST_PGSQL_PASSWORD'),
		]);
	}

	/** @return array<string, string> */
	protected function database_connection_config(): array
	{
		return [
			'db_driver'		=> 'pgsql',
			'db_host'		=> $this->dsn_parts['host'] ?? 'localhost',
			'db_port'		=> $this->dsn_parts['port'] ?? '5432',
			'db_name'		=> $this->dsn_parts['dbname'],
			'db_user'		=> (string) getenv('WACKO_TEST_PGSQL_USER'),
			'db_password'	=> (string) getenv('WACKO_TEST_PGSQL_PASSWORD'),
			'db_vendor'		=> 'postgresql',
			'db_engine'		=> 'PostgreSQL',
			'db_charset'	=> '',
			'db_collation'	=> '',
			'sql_mode'		=> '0',
			'table_prefix'	=> 'wacko_',
		];
	}

	/**
	 * Run the production installer with the connection of the test database.
	 *
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	protected function install_wiki(string $site): array
	{
		$token = generate_secure_token(self::PASSWORD);

		return InstallerProcess::run($site, ['installAction' => 'install-database'], [
			'config'	=> ['auth' => $token],
			'password'	=> 'the password of the administrator',
		], [
			'base_url'		=> 'https://example.org/wiki/',
			'tls'			=> false,
			'language'		=> 'en',
			'is_update'		=> '0',
			'db_driver'		=> 'pgsql',
			'db_host'		=> $this->dsn_parts['host'] ?? 'localhost',
			'db_port'		=> $this->dsn_parts['port'] ?? '5432',
			'db_name'		=> $this->dsn_parts['dbname'],
			'db_user'		=> (string) getenv('WACKO_TEST_PGSQL_USER'),
			'db_password'	=> (string) getenv('WACKO_TEST_PGSQL_PASSWORD'),
			'table_prefix'	=> 'wacko_',
			'admin_name'	=> 'Admin',
			'admin_email'	=> 'admin@example.org',
		]);
	}

	protected function prepare_installer(string $site): void
	{
		InstallerProcess::prepare($site);
		InstallerProcess::lock($site, self::PASSWORD);
	}

	protected function reset_integration_database(bool $reset_other_application = false): void
	{
		$database = $this->connection();

		if ($reset_other_application)
		{
			$database->exec('DROP SCHEMA IF EXISTS other_application CASCADE');
		}

		$database->exec('DROP SCHEMA public CASCADE');
		$database->exec('CREATE SCHEMA public');
	}

	/** @return array<string, string> */
	private function parse_dsn(): array
	{
		$dsn = (string) getenv('WACKO_TEST_PGSQL_DSN');

		if (!str_starts_with($dsn, 'pgsql:'))
		{
			throw new RuntimeException('Set WACKO_TEST_PGSQL_DSN to a pgsql DSN for the dedicated integration database.');
		}

		$parts = [];

		foreach (explode(';', substr($dsn, 6)) as $pair)
		{
			if ($pair === '')
			{
				continue;
			}

			[$key, $value] = array_pad(explode('=', $pair, 2), 2, '');
			$parts[$key] = $value;
		}

		$name = $parts['dbname'] ?? '';

		if (!preg_match('/^wacko_test(?:_[a-z0-9_]+)?$/', $name))
		{
			throw new RuntimeException('The PostgreSQL integration database must be named wacko_test or wacko_test_<worker>; refusing to reset ' . ($name === '' ? '(unnamed database)' : $name) . '.');
		}

		return $parts;
	}
}
