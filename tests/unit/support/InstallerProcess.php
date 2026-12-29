<?php

declare(strict_types=1);

/**
 * Runs the installer in a process of its own.
 *
 * The installer of src/setup/ is a state machine: it reads the request,
 * the lock file and the message set, it writes the configuration file and
 * it ends the request with exit(). A test can only look at the result of
 * that, so the installer runs in a process of its own.
 *
 * The site of the test is a directory with links to the sources of the
 * wiki and with a directory of its own for the configuration. Nothing of
 * the live wiki is read or written.
 */
final class InstallerProcess
{
	/**
	 * The directory of the wiki sources.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	/**
	 * The name of the script that runs the installer.
	 */
	private const HARNESS = 'installer-harness.php';

	/**
	 * Prepare the site of the installer.
	 *
	 * @param string $site The directory of the site.
	 */
	public static function prepare(string $site): void
	{
		if (!is_dir($site) && !mkdir($site, 0700, true) && !is_dir($site))
		{
			throw new RuntimeException('Unable to create the site of the installer: ' . $site);
		}

		// The sources of the wiki are only read, a link keeps them in one
		// place and makes sure that the test never writes into them.
		foreach (['setup', 'class', 'lib', 'lang'] as $directory)
		{
			if (!@symlink(self::SOURCE_DIR . '/' . $directory, $site . '/' . $directory))
			{
				throw new RuntimeException('Unable to link the directory ' . $directory . ' of the installer.');
			}
		}

		// The configuration of the site is its own, the installer writes
		// the configuration file and the lock file into it.
		if (!is_dir($site . '/config') && !mkdir($site . '/config', 0700, true) && !is_dir($site . '/config'))
		{
			throw new RuntimeException('Unable to create the configuration directory of the installer.');
		}

		copy(self::SOURCE_DIR . '/config/constants.php', $site . '/config/constants.php');
		copy(self::SOURCE_DIR . '/config/config_defaults.php', $site . '/config/config_defaults.php');

		// The directory of the database of SQLite belongs to the site.
		if (!is_dir($site . '/file/data') && !mkdir($site . '/file/data', 0700, true) && !is_dir($site . '/file/data'))
		{
			throw new RuntimeException('Unable to create the data directory of the installer.');
		}

		file_put_contents($site . '/' . self::HARNESS, self::harness());
	}

	/**
	 * Write the lock file of the installer.
	 *
	 * @param string $site The directory of the site.
	 * @param string $password The password of the lock file.
	 */
	public static function lock(string $site, string $password): void
	{
		file_put_contents($site . '/config/lock_setup', $password . "\n");
	}

	/**
	 * Replace the link to the setup directory with a directory of links.
	 *
	 * A test can then remove a single file of the installer and see what
	 * the installer does when a step of it is missing.
	 *
	 * @param string $site The directory of the site.
	 */
	public static function own_setup(string $site): void
	{
		$setup = $site . '/setup';

		if (is_link($setup))
		{
			unlink($setup);
		}

		if (!is_dir($setup) && !mkdir($setup, 0700, true) && !is_dir($setup))
		{
			throw new RuntimeException('Unable to create the setup directory of the installer.');
		}

		foreach (scandir(self::SOURCE_DIR . '/setup') ?: [] as $entry)
		{
			if ($entry === '.' || $entry === '..')
			{
				continue;
			}

			if (!@symlink(self::SOURCE_DIR . '/setup/' . $entry, $setup . '/' . $entry))
			{
				throw new RuntimeException('Unable to link the file ' . $entry . ' of the installer.');
			}
		}
	}

	/**
	 * Run the installer and return what it has written.
	 *
	 * @param string $site The directory of the site.
	 * @param array<string, mixed> $get The content of $_GET.
	 * @param array<string, mixed> $post The content of $_POST.
	 * @param array<string, mixed> $config The configuration of the wiki.
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	public static function run(
		string $site,
		array $get = [],
		array $post = [],
		array $config = []
	): array {
		$config = array_merge([
			'base_url'	=> 'https://example.org/wiki/',
			'tls'		=> false,
			'language'	=> 'en',
		], $config);

		$command = [
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			'-d', 'log_errors=0',
			self::HARNESS,
		];

		$environment = array_merge(getenv(), [
			'WACKO_TEST_GET'		=> (string) json_encode($get),
			'WACKO_TEST_POST'		=> (string) json_encode($post),
			'WACKO_TEST_CONFIG'		=> (string) json_encode($config),
		]);

		$descriptors = [
			0	=> ['pipe', 'r'],
			1	=> ['pipe', 'w'],
			2	=> ['pipe', 'w'],
		];

		$process = proc_open($command, $descriptors, $pipes, $site, $environment);

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the installer.');
		}

		fclose($pipes[0]);

		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);

		fclose($pipes[1]);
		fclose($pipes[2]);

		$code = proc_close($process);

		return [
			'stdout'	=> $stdout,
			'stderr'	=> $stderr,
			'code'		=> $code,
		];
	}

	/**
	 * The script that runs the installer.
	 */
	private static function harness(): string
	{
		return <<<'PHP'
		<?php

		define('IN_WACKO', 'wacko');

		require 'lib/mb_extends/mb_extends.php';
		require 'config/constants.php';
		require 'class/ut.php';
		require 'class/installer.php';

		final class InstallerHarnessDatabase
		{
			public function steal_config(): array
			{
				$config = json_decode((string) getenv('WACKO_TEST_CONFIG'), true);
				$config = is_array($config) ? $config : [];

				// A wiki that is not installed yet has the defaults of
				// the configuration, the same as the class of the
				// settings of the wiki.
				$wacko_config_defaults = [];

				require 'config/config_defaults.php';

				return array_merge($wacko_config_defaults, $config);
			}

			public function get_base_url(): string
			{
				return '';
			}
		}

		$get = json_decode((string) getenv('WACKO_TEST_GET'), true);
		$post = json_decode((string) getenv('WACKO_TEST_POST'), true);

		$_GET = is_array($get) ? $get : [];
		$_POST = is_array($post) ? $post : [];
		$_REQUEST = array_merge($_GET, $_POST);
		$_SERVER['REQUEST_METHOD'] = 'POST';

		// The webserver of a wiki always has these values, the installer
		// and the defaults of the configuration read them.
		$_SERVER['DOCUMENT_ROOT'] = '/var/www/html';
		$_SERVER['SERVER_PORT'] = 443;
		$_SERVER['SERVER_NAME'] = 'example.org';
		$_SERVER['SCRIPT_NAME'] = '/index.php';

		$database = new InstallerHarnessDatabase();

		Installer::run($database);
		PHP;
	}
}
