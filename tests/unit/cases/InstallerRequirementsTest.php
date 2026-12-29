<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/setup/common.php';

/**
 * Unit tests for the requirements of the server.
 *
 * The installer asks the server for the things that a wiki needs before it
 * installs anything: the version of PHP, the extensions of PHP and the
 * rights of the directories of the wiki. A check that does not work hides
 * a wiki that does not work.
 */
final class InstallerRequirementsTest extends UnitTestCase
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
	 * The requirements of the server
	 */

	public function test_requirements_of_server_are_shown(): void
	{
		$result = $this->check();

		self::assertSame('', $result['stderr'], 'The installer has written an error.');
		self::assertStringContainsString('Your server must meet the requirements', $result['stdout']);
		self::assertStringContainsString('PHP Version', $result['stdout']);
		self::assertStringContainsString('Permissions', $result['stdout']);
	}

	public function test_version_of_php_is_checked(): void
	{
		$result = $this->check();

		self::assertStringContainsString('Detected PHP ' . PHP_VERSION, $result['stdout']);

		// The version of the server is high enough, the check has to
		// show that.
		self::assertStringNotContainsString('ErrorMinPhpVersion', $result['stdout']);
		self::assertStringNotContainsString('at least PHP', $result['stdout']);
	}

	public function test_extensions_of_php_are_checked(): void
	{
		$result = $this->check();

		foreach (['bcmath', 'ctype', 'fileinfo', 'gd', 'iconv', 'intl', 'mbstring', 'openssl', 'zlib'] as $extension)
		{
			self::assertStringContainsString($extension, $result['stdout']);
		}
	}

	public function test_database_of_server_is_checked(): void
	{
		$result = $this->check();

		self::assertStringContainsString('MySQLi', $result['stdout']);
		self::assertStringContainsString('PDO', $result['stdout']);
		self::assertStringContainsString('PDO PostgreSQL', $result['stdout']);
		self::assertStringContainsString('SQLite', $result['stdout']);
	}

	public function test_postgres_requirements_are_explicit(): void
	{
		$constants = (string) file_get_contents(dirname(__DIR__, 3) . '/src/config/constants.php');
		$version_check = (string) file_get_contents(dirname(__DIR__, 3) . '/src/setup/version-check.php');

		self::assertMatchesRegularExpression("/'pgsql'\\s*=>\\s*'15'/", $constants);
		self::assertStringContainsString("SHOW server_version", $version_check);
		self::assertStringContainsString("installer_pdo_driver_available('pgsql')", $version_check);
	}

	public function test_installer_knows_version_of_maria_db(): void
	{
		// The server of MariaDB reports its name in its version: the
		// installer has to know that the database is MariaDB and not
		// MySQL, the two databases have different versions.
		[$type, $minimum] = installer_database_type('10.6.17-MariaDB-1:10.6.17+maria~ubu2204');

		self::assertSame('MariaDB', $type);
		self::assertSame(DB_MIN_VERSION['mariadb'], $minimum);

		// The server of MySQL reports its version without a name.
		[$type, $minimum] = installer_database_type('8.0.36');

		self::assertSame('MySQL', $type);
		self::assertSame(DB_MIN_VERSION['mysql'], $minimum);
	}

	public function test_directories_of_wiki_are_checked(): void
	{
		$result = $this->check();

		self::assertStringContainsString('_cache/config', $result['stdout']);
		self::assertStringContainsString('config/config.php', $result['stdout']);
		self::assertStringContainsString('file/data', $result['stdout']);
	}

	/*
	 * The helpers
	 */

	/**
	 * Run the installer until it shows the requirements of the server.
	 *
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	private function check(): array
	{
		$token = generate_secure_token(self::PASSWORD);

		return InstallerProcess::run($this->site, ['installAction' => 'version-check'], [
			'config' => ['auth' => $token],
		], [
			'base_url'	=> 'https://example.org/wiki/',
			'tls'		=> false,
			'language'	=> 'en',
			'is_update'	=> '0',
		]);
	}
}
