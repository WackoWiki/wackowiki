<?php

declare(strict_types=1);

/**
 * Shared isolation for the tests of the installer.
 *
 * The installer of src/setup/ runs before the wiki exists. It works with
 * global variables, with relative paths and with its own message set, so the
 * tests have to prepare all of it: the working directory is the src
 * directory, the globals of the installer are set and they are restored
 * when the test finishes.
 */
abstract class SetupTestCase extends UnitTestCase
{
	/**
	 * The directory of the wiki sources.
	 */
	protected const SOURCE_DIR = __DIR__ . '/../../../src';

	/**
	 * The working directory before the test changed it.
	 */
	private string $previous_directory = '';

	/**
	 * The globals of the installer before the test changed them.
	 *
	 * @var array<string, mixed>
	 */
	private array $previous_globals = [];

	/**
	 * The globals of the installer.
	 *
	 * @var array<int, string>
	 */
	private const INSTALLER_GLOBALS = [
		'config',
		'translation',
		'config_global',
		'dblink_global',
		'base_path',
		'fatal_error',
		'install_failure_reported',
		'install_step',
	];

	protected function setUp(): void
	{
		parent::setUp();

		// The constants of the installer. The paths are the ones of the
		// production, they are relative to the src directory and the test
		// works in that directory.
		if (!defined('DATA_DIR'))
		{
			define('DATA_DIR', 'file/data');
		}

		if (!defined('CONFIG_FILE'))
		{
			define('CONFIG_FILE', 'config/config.php');
		}

		if (!defined('CONFIG_DEFAULTS'))
		{
			define('CONFIG_DEFAULTS', 'config/config_defaults.php');
		}

		if (!defined('SITE_LOCK'))
		{
			define('SITE_LOCK', 'config/lock');
		}

		if (!defined('AP_LOCK'))
		{
			define('AP_LOCK', 'config/lock_ap');
		}

		// The constants of the installer class.
		require_once self::SOURCE_DIR . '/class/installer.php';

		// The helpers of the installer.
		require_once self::SOURCE_DIR . '/setup/common.php';

		$this->previous_directory = (string) getcwd();

		if (!chdir(self::SOURCE_DIR))
		{
			self::fail('Unable to change into the source directory: ' . self::SOURCE_DIR);
		}

		$this->previous_globals = [];

		foreach (self::INSTALLER_GLOBALS as $name)
		{
			$this->previous_globals[$name] = $GLOBALS[$name] ?? null;

			unset($GLOBALS[$name]);
		}

		$GLOBALS['config'] = [
			'language' => 'en',
			'db_driver' => 'sqlite',
		];
		$GLOBALS['translation'] = [];
		$GLOBALS['config_global'] = ['db_driver' => 'sqlite'];
		$GLOBALS['dblink_global'] = null;
		$GLOBALS['base_path'] = '';
		$GLOBALS['fatal_error'] = false;
		$GLOBALS['install_failure_reported'] = false;
		$GLOBALS['install_step'] = '';
	}

	protected function tearDown(): void
	{
		foreach ($this->previous_globals as $name => $value)
		{
			if ($value === null)
			{
				unset($GLOBALS[$name]);
			}
			else
			{
				$GLOBALS[$name] = $value;
			}
		}

		$this->previous_globals = [];

		if ($this->previous_directory !== '')
		{
			chdir($this->previous_directory);
			$this->previous_directory = '';
		}

		parent::tearDown();
	}

	/**
	 * The message set of the installer in the given language.
	 *
	 * @return array<string, mixed>
	 */
	protected function installer_translation(string $language = 'en'): array
	{
		$translation = set_language($language);

		$GLOBALS['translation'] = $translation;
		$GLOBALS['config']['language'] = $language;

		return $translation;
	}
}
