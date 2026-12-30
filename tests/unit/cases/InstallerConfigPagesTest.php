<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/setup/common.php';

/**
 * Unit tests for the pages of the configuration of the installer.
 *
 * The installer asks for the name of the site and for the database before
 * it writes anything. A page that does not ask for a value the wiki needs
 * breaks the installation later, so both pages are tested against the
 * installer itself. The head of the pages is tested as well: the installer
 * is always in the automatic colour scheme.
 */
final class InstallerConfigPagesTest extends UnitTestCase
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

	/*\f
	 * The page of the site
	 */

	public function test_page_of_site_asks_for_name_of_site(): void
	{
		$result = $this->step('config-site');

		self::assertSame('', $result['stderr'], 'The installer has written an error.');
		self::assertStringContainsString('name="config[site_name]"', $result['stdout']);
		self::assertStringContainsString('name="config[root_page]"', $result['stdout']);
		self::assertStringContainsString('name="config[base_url]"', $result['stdout']);
	}

	public function test_page_of_site_asks_for_administrator(): void
	{
		$result = $this->step('config-site');

		self::assertStringContainsString('name="config[admin_name]"', $result['stdout']);
		self::assertStringContainsString('name="config[admin_email]"', $result['stdout']);
		self::assertStringContainsString('name="password"', $result['stdout']);
		self::assertStringContainsString('name="password2"', $result['stdout']);
	}

	public function test_page_of_site_continues_with_database(): void
	{
		$result = $this->step('config-site');

		self::assertStringContainsString('installAction=config-database', $result['stdout']);
	}

	/*\f
	 * The page of the database
	 */

	public function test_page_of_database_asks_for_driver(): void
	{
		$result = $this->step('config-database');

		self::assertSame('', $result['stderr'], 'The installer has written an error.');
		self::assertStringContainsString('name="config[db_driver]"', $result['stdout']);
	}

	public function test_page_of_database_asks_for_name_of_database(): void
	{
		$result = $this->step('config-database', 'mysqli');

		self::assertStringContainsString('name="config[db_name]"', $result['stdout']);
		self::assertStringContainsString('name="config[db_host]"', $result['stdout']);
		self::assertStringContainsString('name="config[db_user]"', $result['stdout']);
		self::assertStringContainsString('name="config[db_password]"', $result['stdout']);
		self::assertStringContainsString('name="config[table_prefix]"', $result['stdout']);
	}

	public function test_page_of_database_asks_for_file_of_sqlite(): void
	{
		$result = $this->step('config-database', 'sqlite');

		// SQLite needs the file of the database, it has no prefix.
		self::assertStringContainsString('name="config[sqlite_db_path]"', $result['stdout']);
		self::assertStringContainsString('name="config[table_prefix]"', $result['stdout']);
	}

	public function test_page_of_database_continues_with_installation(): void
	{
		$result = $this->step('config-database');

		self::assertStringContainsString('installAction=install-database', $result['stdout']);
	}

	public function test_page_of_database_uses_postgres_defaults(): void
	{
		$result = $this->step('config-database', 'pgsql');

		self::assertSame('', $result['stderr'], 'The installer has written an error.');
		self::assertStringContainsString('name="config[db_host]"', $result['stdout']);
		self::assertStringContainsString('name="config[db_name]"', $result['stdout']);
		self::assertStringContainsString('id="db_port" name="config[db_port]" value="5432"', $result['stdout']);
		self::assertStringContainsString('maxlength="25" id="table_prefix"', $result['stdout']);
		self::assertStringContainsString('value="wacko_" pattern="[a-z0-9_]+"', $result['stdout']);
		self::assertMatchesRegularExpression('/name="config\[table_prefix\]"[^>]*required/', $result['stdout']);
	}

	public function test_page_of_database_hides_mysql_only_controls_for_postgres(): void
	{
		$result = $this->step('config-database', 'pgsql');

		foreach (['sql_mode', 'db_vendor', 'db_charset', 'db_engine'] as $field)
		{
			self::assertStringNotContainsString('id="' . $field . '"', $result['stdout']);
		}

		self::assertStringNotContainsString('InnoDB (', $result['stdout']);
		self::assertStringNotContainsString('utf8mb4 (', $result['stdout']);
	}

	/*\f
	 * The page of the installer
	 */

	public function test_page_of_installer_uses_automatic_colour_scheme(): void
	{
		$result = $this->step('config-site');

		self::assertSame('', $result['stderr'], 'The installer has written an error.');

		// The installer has no session and no setting of the wiki: it is
		// always in the automatic colour scheme and follows the browser.
		// The stylesheet of the installer holds the dark face of it.
		self::assertStringContainsString('data-theme="auto"', $result['stdout']);
	}

	/*\f
	 * The helpers
	 */

	/**
	 * Run the installer to a step of the installation.
	 *
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	private function step(string $step, string $driver = 'sqlite'): array
	{
		$token = generate_secure_token(self::PASSWORD);

		return InstallerProcess::run($this->site, ['installAction' => $step], [
			'config'	=> ['auth' => $token],
			'password'	=> 'the password of the administrator',
		], [
			'base_url'		=> 'https://example.org/wiki/',
			'tls'			=> false,
			'language'		=> 'en',
			'is_update'		=> '0',
			'db_driver'		=> $driver,
			'sqlite_db_path'	=> 0,
			'admin_name'	=> 'Admin',
			'admin_email'	=> 'admin@example.org',
		]);
	}
}
