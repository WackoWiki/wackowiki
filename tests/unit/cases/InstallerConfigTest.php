<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/setup/common.php';

/**
 * Unit tests for the configuration file that the installer writes.
 *
 * The configuration file is the first thing that a wiki has and the last
 * thing that the installer writes: a value that is lost or a value that
 * is written in the wrong place breaks the whole wiki.
 */
final class InstallerConfigTest extends UnitTestCase
{
	/**
	 * The password of the lock file of the installer.
	 */
	private const PASSWORD = 'the password';

	/**
	 * The directory of the site of the installer.
	 */
	private string $site = '';

	protected function setUp(): void
	{
		parent::setUp();

		$this->site = $this->temporary_directory('installer');

		InstallerProcess::prepare($this->site);
		InstallerProcess::lock($this->site, self::PASSWORD);
	}

	/*
	 * The configuration file
	 */

	public function test_configuration_file_is_written(): void
	{
		$result = $this->write();

		self::assertSame('', $result['stderr'], 'The installer has written an error.');
		self::assertFileExists($this->site . '/config/config.php');
		self::assertStringContainsString('Installation Complete', $result['stdout']);
	}

	public function test_configuration_file_is_valid_php(): void
	{
		$this->write();

		$config = $this->read_config();

		self::assertIsArray($config);
		self::assertSame('https://example.org/wiki/', $config['base_url']);
		self::assertSame('sqlite', $config['db_driver']);
		self::assertSame(0, $config['sql_mode']);
	}

	public function test_configuration_file_holds_secrets(): void
	{
		$this->write();

		$config = $this->read_config();

		self::assertSame('the system seed', $config['system_seed']);
		self::assertSame('the hashid seed', $config['hashid_seed']);
		self::assertSame('the recovery password', $config['recovery_password']);
	}

	public function test_configuration_file_holds_version_of_wiki(): void
	{
		$this->write();

		$config = $this->read_config();

		self::assertArrayHasKey('wacko_version', $config);
		self::assertNotSame('', $config['wacko_version']);
	}

	public function test_configuration_file_has_safe_permissions(): void
	{
		$this->write();

		$file = $this->site . '/config/config.php';

		self::assertFileExists($file);
		self::assertSame(CHMOD_SAFE, fileperms($file) & 0777);
	}

	public function test_write_privilege_of_configuration_file_is_reported(): void
	{
		// The file keeps the rights of the group, so the webserver can
		// still write it. The installer has to say so.
		$result = $this->write();

		self::assertStringContainsString('Removing Write Privilege', $result['stdout']);
		self::assertStringContainsString('security risk', $result['stdout']);
	}

	public function test_configuration_file_is_reported_when_it_cannot_be_written(): void
	{
		// The directory of the configuration cannot be written, the
		// installer has to show the file instead of writing it.
		chmod($this->site . '/config', 0500);

		$result = $this->write_new();

		chmod($this->site . '/config', 0700);

		self::assertSame('', $result['stderr'], 'The installer has written an error.');
		self::assertFileDoesNotExist($this->site . '/config/config.php');
		self::assertStringContainsString('could not be written', $result['stdout']);
		self::assertStringContainsString('config_code', $result['stdout']);
	}

	/*
	 * The helpers
	 */

	public function test_postgres_configuration_keeps_its_family_and_normalized_settings(): void
	{
		$result = $this->install([
			'base_url'			=> 'https://example.org/wiki/',
			'tls'				=> false,
			'language'			=> 'en',
			'is_update'			=> '1',
			'wacko_version'		=> '6.3.2',
			'db_driver'			=> 'pgsql',
			'db_charset'		=> 'utf8mb4',
			'db_collation'		=> 'utf8mb4_unicode_520_ci',
			'db_engine'			=> 'InnoDB',
			'db_vendor'			=> 'mysql',
			'db_host'			=> 'db.example.org',
			'db_port'			=> '',
			'db_name'			=> 'wacko',
			'db_user'			=> 'wiki',
			'db_password'		=> 'secret',
			'sql_mode'			=> 2,
			'table_prefix'		=> 'wacko_',
			'system_seed'		=> 'the system seed',
			'hashid_seed'		=> 'the hashid seed',
			'recovery_password'	=> 'the recovery password',
		]);

		self::assertSame('', $result['stderr'], 'The installer has written an error.');

		$config = $this->read_config();

		self::assertSame('pgsql', $config['db_driver']);
		self::assertSame('postgresql', $config['db_vendor']);
		self::assertSame('PostgreSQL', $config['db_engine']);
		self::assertSame('5432', $config['db_port']);
		self::assertSame('db.example.org', $config['db_host']);
		self::assertSame('wacko', $config['db_name']);
		self::assertSame('wiki', $config['db_user']);
		self::assertSame('secret', $config['db_password']);
		self::assertSame('wacko_', $config['table_prefix']);
		self::assertSame('', $config['db_charset']);
		self::assertSame('', $config['db_collation']);
		self::assertSame(0, $config['sql_mode']);
	}

	/**
	 * Run the installer until it writes the configuration file.
	 *
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	private function write(): array
	{
		return $this->install([
			'base_url'			=> 'https://example.org/wiki/',
			'tls'				=> false,
			'language'			=> 'en',
			'is_update'			=> '1',
			'wacko_version'		=> '6.3.2',
			'db_driver'			=> 'sqlite',
			'db_charset'		=> '',
			'db_collation'		=> '',
			'db_engine'			=> 'SQLite3',
			'db_vendor'			=> '',
			'db_host'			=> '',
			'db_port'			=> '',
			'db_name'			=> 'file/data/wiki.sqlite',
			'db_user'			=> '',
			'db_password'		=> '',
			'sql_mode'			=> 0,
			'table_prefix'		=> '',
			'system_seed'		=> 'the system seed',
			'hashid_seed'		=> 'the hashid seed',
			'recovery_password'	=> 'the recovery password',
		]);
	}

	/**
	 * Run the installer until it writes the configuration file of a wiki
	 * that is installed for the first time.
	 *
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	private function write_new(): array
	{
		return $this->install([
			'base_url'			=> 'https://example.org/wiki/',
			'tls'				=> false,
			'language'			=> 'en',
			'is_update'			=> '0',
			'db_driver'			=> 'sqlite',
			'db_charset'		=> '',
			'db_collation'		=> '',
			'db_engine'			=> 'SQLite3',
			'db_vendor'			=> '',
			'db_host'			=> '',
			'db_port'			=> '',
			'db_name'			=> 'file/data/wiki.sqlite',
			'sqlite_db_path'		=> 0,
			'db_user'			=> '',
			'db_password'		=> '',
			'sql_mode'			=> 0,
			'table_prefix'		=> '',
			'system_seed'		=> 'the system seed',
			'hashid_seed'		=> 'the hashid seed',
			'recovery_password'	=> 'the recovery password',
		]);
	}

	/**
	 * Run the installer until it writes the configuration file.
	 *
	 * @param array<string, mixed> $config The configuration of the wiki.
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	private function install(array $config): array
	{
		// The password of the lock file sends the installer back to its
		// first step, the token of the session does not.
		$token = generate_secure_token(self::PASSWORD);

		return InstallerProcess::run($this->site, ['installAction' => 'write-config'], [
			'config' => ['auth' => $token],
		], $config);
	}

	/**
	 * The configuration of the wiki that was written.
	 *
	 * @return array<string, mixed>
	 */
	private function read_config(): array
	{
		$wacko_config = [];

		require $this->site . '/config/config.php';

		return $wacko_config;
	}
}
