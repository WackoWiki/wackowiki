<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/class/installer.php';
require_once dirname(__DIR__, 3) . '/src/setup/common.php';

/**
 * Unit tests for the state machine of the installer.
 *
 * The installer of src/setup/ is protected by a password and it decides
 * which page it shows: the step that was asked for, the login of a locked
 * wiki or the first step of a wiki whose lock file is missing. The
 * decision is the only thing that stands between a visitor and the
 * installation of a wiki, so it is tested here.
 */
final class InstallerStateTest extends UnitTestCase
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
	}

	/*
	 * The constants of the installer
	 */

	public function test_steps_of_installer_are_known(): void
	{
		self::assertSame([
			'lang',
			'version-check',
			'config-site',
			'config-database',
			'install-database',
			'write-config',
		], ACTIONS);
	}

	public function test_every_step_of_installer_has_its_file(): void
	{
		foreach (ACTIONS as $action)
		{
			self::assertFileExists(
				dirname(__DIR__, 3) . '/src/setup/' . $action . '.php',
				'The step ' . $action . ' of the installer has no file.');
		}
	}

	public function test_lock_of_installer_is_outside_of_cache(): void
	{
		// The lock of the installer is in the directory of the
		// configuration, a wiki that is not installed has no cache.
		self::assertSame('config/lock_setup', SETUP_LOCK);
		self::assertStringStartsNotWith('_cache', SETUP_LOCK);
	}

	public function test_database_of_sqlite_is_outside_of_public_directory(): void
	{
		self::assertNotSame('', SQLITE_DB_FILE);
		self::assertStringStartsNotWith('/', SQLITE_DB_FILE);
	}

	/*
	 * The lock of the installer
	 */

	public function test_an_installer_without_a_lock_file_is_locked(): void
	{
		// The password of the installer is mandatory. A wiki without a
		// lock file cannot be installed, the installer has to say so.
		$result = InstallerProcess::run($this->site, ['installAction' => 'lang']);

		self::assertSame('', $result['stderr'], 'The installer of an open wiki has written an error.');
		self::assertStringNotContainsString('name="set_language"', $result['stdout']);
		self::assertStringContainsString('Missing or empty', $result['stdout']);
		self::assertStringContainsString('config/lock_setup', $result['stdout']);
	}

	public function test_a_locked_installer_asks_for_password(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);

		$result = InstallerProcess::run($this->site, ['installAction' => 'lang']);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringNotContainsString('name="set_language"', $result['stdout']);
		self::assertStringContainsString('name="installer_auth"', $result['stdout']);
	}

	public function test_a_locked_installer_with_right_password_continues(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);

		$result = InstallerProcess::run($this->site, ['installAction' => 'lang'], [
			'setup_auth'	=> '1',
			'password'		=> self::PASSWORD,
		]);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringContainsString('name="set_language"', $result['stdout']);
	}

	public function test_a_locked_installer_with_wrong_password_stays_locked(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);

		$result = InstallerProcess::run($this->site, ['installAction' => 'lang'], [
			'setup_auth'	=> '1',
			'password'		=> 'a wrong password',
		]);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringNotContainsString('name="set_language"', $result['stdout']);
		self::assertStringContainsString('name="installer_auth"', $result['stdout']);
		self::assertStringContainsString('Invalid password.', $result['stdout']);
	}

	public function test_a_locked_installer_with_a_valid_token_continues(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);

		$token = generate_secure_token(self::PASSWORD);

		$result = InstallerProcess::run($this->site, ['installAction' => 'lang'], [
			'config' => ['auth' => $token],
		]);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringContainsString('name="set_language"', $result['stdout']);
	}

	public function test_a_locked_installer_with_a_foreign_token_stays_locked(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);

		$token = generate_secure_token('another password');

		$result = InstallerProcess::run($this->site, ['installAction' => 'lang'], [
			'config' => ['auth' => $token],
		]);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringNotContainsString('name="set_language"', $result['stdout']);
		self::assertStringContainsString('name="installer_auth"', $result['stdout']);
	}

	public function test_a_locked_installer_with_a_tampered_token_stays_locked(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);

		$token = generate_secure_token(self::PASSWORD);
		$token = substr($token, 0, -4) . 'AAAA';

		$result = InstallerProcess::run($this->site, ['installAction' => 'lang'], [
			'config' => ['auth' => $token],
		]);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringNotContainsString('name="set_language"', $result['stdout']);
		self::assertStringContainsString('name="installer_auth"', $result['stdout']);
	}

	public function test_a_locked_installer_with_an_empty_token_stays_locked(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);

		$result = InstallerProcess::run($this->site, ['installAction' => 'lang'], [
			'config' => ['auth' => ''],
		]);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringNotContainsString('name="set_language"', $result['stdout']);
		self::assertStringContainsString('name="installer_auth"', $result['stdout']);
	}

	/*
	 * The step of the installer
	 */

	public function test_first_step_of_installer_is_language(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);

		$result = $this->run_locked(['installAction' => 'lang']);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringContainsString('name="set_language"', $result['stdout']);
		self::assertStringContainsString('Language Configuration', $result['stdout']);
	}

	public function test_an_unknown_step_falls_back_to_language(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);

		$result = $this->run_locked(['installAction' => 'no-such-step']);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringContainsString('name="set_language"', $result['stdout']);
		self::assertStringContainsString('Language Configuration', $result['stdout']);
	}

	public function test_an_empty_step_falls_back_to_language(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);

		$result = $this->run_locked(['installAction' => '']);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringContainsString('name="set_language"', $result['stdout']);
		self::assertStringContainsString('Language Configuration', $result['stdout']);
	}

	public function test_step_of_installer_is_shown(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);

		$result = $this->run_locked(['installAction' => 'lang']);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringContainsString('<li class="current">', $result['stdout']);
	}

	public function test_a_missing_step_of_installer_is_reported(): void
	{
		InstallerProcess::lock($this->site, self::PASSWORD);
		InstallerProcess::own_setup($this->site);

		unlink($this->site . '/setup/lang.php');

		$result = $this->run_locked(['installAction' => 'lang']);

		self::assertSame('', $result['stderr'], 'The installer of a locked wiki has written an error.');
		self::assertStringContainsString('Invalid action', $result['stdout']);
	}

	/*
	 * The helpers
	 */

	/**
	 * Run the installer with the password of the lock file.
	 *
	 * @param array<string, mixed> $get The content of $_GET.
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	private function run_locked(array $get): array
	{
		return InstallerProcess::run($this->site, $get, [
			'setup_auth'	=> '1',
			'password'		=> self::PASSWORD,
		]);
	}
}
