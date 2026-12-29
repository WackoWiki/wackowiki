<?php

declare(strict_types=1);

/**
 * Boots the settings of a wiki in a process of its own.
 *
 * The settings of the wiki read the configuration file, the database and
 * the cache of the configuration. The paths of the configuration are
 * relative to the site of the wiki and the cache of the configuration
 * lives in the site, so the settings run in a process of its own.
 *
 * The site of the test is a directory with links to the sources of the
 * wiki and with a directory of its own for the configuration and for the
 * cache. Nothing of the live wiki is read or written.
 */
final class SettingsProcess
{
	/**
	 * The directory of the wiki sources.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	/**
	 * The name of the script that boots the settings.
	 */
	private const HARNESS = 'settings-harness.php';

	/**
	 * The file of the database of the wiki.
	 */
	public const DATABASE = 'file/data/.ht.sqlite';

	/**
	 * The file of the cache of the configuration.
	 */
	public const CACHE = '_cache/config/config.php';

	/**
	 * Prepare the site of the wiki.
	 *
	 * @param string $site The directory of the site.
	 */
	public static function prepare(string $site): void
	{
		// The site of the wiki has the same shape as the site of the
		// installer: links to the sources and a directory of its own
		// for the configuration.
		InstallerProcess::prepare($site);

		if (!is_dir($site . '/_cache/config')
			&& !mkdir($site . '/_cache/config', 0700, true)
			&& !is_dir($site . '/_cache/config'))
		{
			throw new RuntimeException('Unable to create the cache directory of the configuration.');
		}

		file_put_contents($site . '/' . self::HARNESS, self::harness());
	}

	/**
	 * Write the configuration file of the wiki.
	 *
	 * @param string $site The directory of the site.
	 * @param array<string, mixed> $config The configuration of the wiki.
	 */
	public static function configuration(string $site, array $config = []): void
	{
		$config = array_merge([
			'db_driver'		=> 'sqlite',
			'db_name'		=> self::DATABASE,
			'db_vendor'		=> 'sqlite',
			'table_prefix'	=> 'wacko_',
			'base_url'		=> 'https://example.org/wiki/',
			'site_name'		=> 'MyWikiSite',
			'site_desc'		=> 'The description of the site.',
			'system_seed'	=> 'a seed of the system of the wiki',
			'wacko_version'	=> self::version(),
		], $config);

		$lines = [];

		foreach ($config as $name => $value)
		{
			$lines[] = "\t'" . $name . "' => " . var_export($value, true) . ',';
		}

		file_put_contents(
			$site . '/config/config.php',
			"<?php\n\n\$wacko_config = [\n" . implode("\n", $lines) . "\n];\n");
	}

	/**
	 * Create the database of the wiki.
	 *
	 * @param string $site The directory of the site.
	 * @param array<string, string> $config The configuration of the wiki in the database.
	 * @param array<string, array<int, string>> $groups The groups of the wiki and their members.
	 */
	public static function database(
		string $site,
		array $config = ['site_name' => 'MyWikiSite'],
		array $groups = ['Admins' => ['Admin']]
	): void {
		$database = new SQLite3($site . '/' . self::DATABASE);
		$database->enableExceptions(true);

		$database->exec(
			'CREATE TABLE "wacko_config" (
				"config_id" INTEGER PRIMARY KEY AUTOINCREMENT,
				"config_name" VARCHAR(100) NOT NULL DEFAULT \'\',
				"config_value" TEXT NULL
			);
			CREATE UNIQUE INDEX "config_idx_config_name" ON "wacko_config" ("config_name");
			CREATE TABLE "wacko_user" (
				"user_id" INTEGER PRIMARY KEY AUTOINCREMENT,
				"user_name" VARCHAR(80) NOT NULL DEFAULT \'\',
				"real_name" VARCHAR(80) NOT NULL DEFAULT \'\',
				"password" VARCHAR(255) NOT NULL DEFAULT \'\',
				"email" VARCHAR(254) NOT NULL DEFAULT \'\',
				"account_type" TINYINT NOT NULL DEFAULT \'0\',
				"enabled" TINYINT NOT NULL DEFAULT \'1\',
				"signup_time" DATETIME NULL
			);
			CREATE UNIQUE INDEX "user_idx_user_name" ON "wacko_user" ("user_name");
			CREATE TABLE "wacko_usergroup" (
				"group_id" INTEGER PRIMARY KEY AUTOINCREMENT,
				"group_name" VARCHAR(100) NOT NULL DEFAULT \'\',
				"description" VARCHAR(255) NOT NULL DEFAULT \'\'
			);
			CREATE UNIQUE INDEX "usergroup_idx_name" ON "wacko_usergroup" ("group_name");
			CREATE TABLE "wacko_usergroup_member" (
				"group_member_id" INTEGER PRIMARY KEY AUTOINCREMENT,
				"group_id" INTEGER NOT NULL DEFAULT \'0\',
				"user_id" INTEGER NOT NULL DEFAULT \'0\'
			);');

		$statement = $database->prepare(
			'INSERT INTO "wacko_config" ("config_name", "config_value") VALUES (:name, :value)');

		foreach ($config as $name => $value)
		{
			$statement->bindValue(':name', $name, SQLITE3_TEXT);
			$statement->bindValue(':value', $value, SQLITE3_TEXT);
			$statement->execute();
		}

		$statement->close();

		// The user 'System' holds the pages of the wiki, the user
		// 'Admin' is the administrator of the wiki.
		$statement = $database->prepare(
			'INSERT INTO "wacko_user" ("user_name", "real_name", "account_type") VALUES (:name, :name, 1)');

		foreach (['System', 'Admin'] as $name)
		{
			$statement->bindValue(':name', $name, SQLITE3_TEXT);
			$statement->execute();
		}

		$statement->close();

		foreach ($groups as $group => $members)
		{
			$database->exec(
				'INSERT INTO "wacko_usergroup" ("group_name") VALUES (\'' .
				$database->escapeString($group) . '\')');

			$group_id = (int) $database->lastInsertRowID();

			foreach ($members as $member)
			{
				$user_id = (int) $database->querySingle(
					'SELECT "user_id" FROM "wacko_user" WHERE "user_name" = \'' .
					$database->escapeString($member) . '\'');

				$database->exec(
					'INSERT INTO "wacko_usergroup_member" ("group_id", "user_id") VALUES (' .
					$group_id . ', ' . $user_id . ')');
			}
		}

		$database->close();
	}

	/**
	 * Boot the settings of the wiki.
	 *
	 * @param string $site The directory of the site.
	 * @param string $action The action of the settings: 'boot', 'set' or the name of a method.
	 * @param array<int, mixed> $arguments The arguments of the method of the action.
	 * @param array<string, mixed> $server The server variables of the request, null unsets a variable.
	 * @return array{config: array<string, mixed>, result: mixed, stderr: string, code: int}
	 */
	public static function boot(
		string $site,
		string $action = 'boot',
		array $arguments = [],
		array $server = []
	): array {
		$command = [
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			'-d', 'log_errors=0',
			self::HARNESS,
		];

		$environment = array_merge(getenv(), [
			'WACKO_TEST_ACTION'		=> $action,
			'WACKO_TEST_ARGUMENTS'	=> json_encode($arguments),
			'WACKO_TEST_SERVER'		=> json_encode($server),
		]);

		$descriptors = [
			0	=> ['pipe', 'r'],
			1	=> ['pipe', 'w'],
			2	=> ['pipe', 'w'],
		];

		$process = proc_open($command, $descriptors, $pipes, $site, $environment);

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the settings of the wiki.');
		}

		fclose($pipes[0]);

		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);

		fclose($pipes[1]);
		fclose($pipes[2]);

		$code = proc_close($process);

		$output = json_decode($stdout, true);

		return [
			'config'	=> is_array($output) && is_array($output['config'] ?? null) ? $output['config'] : [],
			'result'	=> is_array($output) ? ($output['result'] ?? null) : null,
			'stderr'	=> $stderr,
			'code'		=> $code,
		];
	}

	/**
	 * The version of the wiki.
	 */
	private static function version(): string
	{
		$constants = (string) file_get_contents(self::SOURCE_DIR . '/config/constants.php');

		if (!preg_match("/const WACKO_VERSION\s*=\s*'([^']+)'/", $constants, $matches))
		{
			throw new RuntimeException('Unable to read the version of the wiki.');
		}

		return $matches[1];
	}

	/**
	 * The script that boots the settings.
	 */
	private static function harness(): string
	{
		return <<<'PHP'
		<?php

		define('IN_WACKO', 'wacko');

		require 'lib/mb_extends/mb_extends.php';
		require 'config/constants.php';
		require 'class/ut.php';
		require 'class/dbinterface.php';
		require 'class/dbal.php';
		require 'class/dbsqlite.php';
		require 'class/dbpdo.php';
		require 'class/diagnostics_configuration.php';
		require 'class/settings.php';

		// The webserver of a wiki always has these values, the defaults
		// of the configuration read them.
		$_SERVER['SERVER_PORT'] = 443;
		$_SERVER['SERVER_NAME'] = 'example.org';
		$_SERVER['SCRIPT_NAME'] = '/index.php';

		// The test can change the server variables of the request, a
		// variable with the value null is not there at all.
		$server = json_decode((string) getenv('WACKO_TEST_SERVER'), true);

		if (is_array($server))
		{
			foreach ($server as $name => $value)
			{
				if ($value === null)
				{
					unset($_SERVER[$name]);
				}
				else
				{
					$_SERVER[$name] = $value;
				}
			}
		}

		$settings = new Settings();

		$result = null;
		$action = (string) getenv('WACKO_TEST_ACTION');
		$arguments = json_decode((string) getenv('WACKO_TEST_ARGUMENTS'), true);
		$arguments = is_array($arguments) ? $arguments : [];

		if ($action === 'sequence')
		{
			// The steps are pairs of the name of a method and of its
			// arguments, the result is the list of the results.
			foreach ($arguments as $step)
			{
				$result[] = $settings->{$step[0]}(...($step[1] ?? []));
			}
		}
		else if ($action !== 'boot')
		{
			// Every other action is the name of a method of the settings.
			$result = $settings->$action(...$arguments);
		}

		echo json_encode([
			'config'	=> $settings->steal_config(),
			'result'	=> $result,
		], JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_UNESCAPED_SLASHES);
		PHP;
	}
}
