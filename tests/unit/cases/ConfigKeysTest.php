<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the keys of the configuration of a wiki.
 *
 * The code of the wiki asks for the values of the configuration with
 * `$this->db->key` and with `$this->config->key`. A key that the code reads
 * but that has no default in `src/config/config_defaults.php` is a key whose
 * value is null when the database of the wiki does not have it — the value
 * that the code does not expect.
 *
 * The test walks through the code of the wiki, collects the keys that it
 * reads and compares them with the defaults.
 */
final class ConfigKeysTest extends UnitTestCase
{
	/**
	 * The directory of the sources of the wiki.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	/**
	 * The directories of the code of the wiki.
	 */
	private const CODE_DIRS = ['action', 'admin', 'class', 'config', 'handler'];

	/**
	 * The keys that the code of the wiki sets itself, they are not the
	 * configuration of the wiki.
	 */
	private const RUNTIME_KEYS = [
		'ap_mode',				// the admin panel is in use
		'csp_nonce',			// the nonce of the content security policy
		'custom_menus',			// the menus of a page
		'footer_inside',		// the footer is inside the page
		'open_url',				// the url of the site when the transport is forced
	];

	/**
	 * The keys that the settings of the wiki derive themselves.
	 */
	private const DERIVED_KEYS = [
		'aliases',				// the members of the groups, as a list
		'base_path',			// the path of the site
		'cookie_path',			// the path of the cookie of the session
		'cookie_prefix',		// the prefix of the cookies of the wiki
		'groups',				// the groups of the wiki and their members
		'is_sqlite',			// the database of the wiki is SQLite
		'system_seed_hash',		// the hash of the seed of the system
		'system_user_id',		// the id of the user 'System'
		'theme_url',			// the url of the theme of the wiki
	];

	/**
	 * The keys that the installer writes into the configuration file.
	 *
	 * The version of the wiki is the marker of an installed wiki: a wiki
	 * without it is not installed yet, the key must not have a default.
	 */
	private const FILE_KEYS = [
		'wacko_version',
	];

	/**
	 * The keys that the defaults of the configuration hold.
	 *
	 * @var array<string, bool>
	 */
	private array $defaults = [];

	protected function setUp(): void
	{
		parent::setUp();

		$this->defaults = $this->read_defaults();
	}

	/*\f
	 * The keys of the configuration
	 */

	public function test_every_configuration_key_code_reads_has_a_default(): void
	{
		$missing = [];

		foreach ($this->read_keys() as $key => $files)
		{
			if (isset($this->defaults[$key])
				|| in_array($key, self::RUNTIME_KEYS, true)
				|| in_array($key, self::DERIVED_KEYS, true)
				|| in_array($key, self::FILE_KEYS, true))
			{
				continue;
			}

			$missing[$key] = $files;
		}

		self::assertSame([], $missing, 'These keys are read by the code of the wiki, but they have no default.');
	}

	public function test_every_key_of_installer_has_a_default(): void
	{
		$missing = [];

		foreach ($this->read_installer_keys() as $key)
		{
			if (!isset($this->defaults[$key]))
			{
				$missing[] = $key;
			}
		}

		self::assertSame([], $missing, 'The installer writes these keys into the database, but they have no default.');
	}

	public function test_runtime_keys_are_read_by_code(): void
	{
		$keys = $this->read_keys();

		foreach (self::RUNTIME_KEYS as $key)
		{
			self::assertArrayHasKey($key, $keys, 'This key is not read by the code of the wiki any more.');
		}
	}

	public function test_derived_keys_are_set_by_settings(): void
	{
		$settings = (string) file_get_contents(self::SOURCE_DIR . '/class/settings.php');

		foreach (self::DERIVED_KEYS as $key)
		{
			self::assertStringContainsString(
				$key,
				$settings,
				'This key is not derived by the settings of the wiki any more.'
			);
		}
	}

	/*\f
	 * The handlers of the wiki
	 */

	public function test_list_of_standard_handlers_has_every_handler_of_wiki(): void
	{
		$missing = array_values(array_diff($this->handlers(), $this->listed_handlers()));

		self::assertSame([], $missing, 'These handlers of the wiki are not in the list of the standard handlers.');
	}

	public function test_list_of_standard_handlers_has_no_unknown_handler(): void
	{
		$unknown = array_values(array_diff($this->listed_handlers(), $this->handlers()));

		self::assertSame([], $unknown, 'The list of the standard handlers has names that the wiki does not know.');
	}

	/*\f
	 * The helpers
	 */

	/**
	 * Read the keys of the defaults of the configuration.
	 *
	 * @return array<string, bool>
	 */
	private function read_defaults(): array
	{
		$text = (string) file_get_contents(self::SOURCE_DIR . '/config/config_defaults.php');

		preg_match_all("/'([a-zA-Z_][a-zA-Z0-9_]*)'\s*=>/", $text, $matches);

		$defaults = [];

		foreach ($matches[1] as $key)
		{
			$defaults[$key] = true;
		}

		return $defaults;
	}

	/**
	 * Read the keys of the configuration that the code of the wiki reads.
	 *
	 * @return array<string, array<int, string>> The files that read the key.
	 */
	private function read_keys(): array
	{
		$members = $this->read_members();
		$keys = [];

		foreach ($this->code_files() as $file)
		{
			$text = $this->code((string) file_get_contents($file));
			$name = $this->file_name($file);

			// The settings of the wiki are reached with `$this->db`, with
			// `$engine->db` and with `$db`.
			$patterns = [
				'/->config->([a-zA-Z_][a-zA-Z0-9_]*)/',
				'/\$config->([a-zA-Z_][a-zA-Z0-9_]*)/',
			];

			// The class of the data layer talks to the driver of the
			// database with `$this->db`, not to the settings.
			if ($name !== 'class/dbal.php')
			{
				$patterns[] = '/->db->([a-zA-Z_][a-zA-Z0-9_]*)/';
			}

			// The tool of the database of the admin panel talks to the
			// database itself with `$db`.
			if ($name !== 'admin/common/database.php')
			{
				$patterns[] = '/\$db->([a-zA-Z_][a-zA-Z0-9_]*)/';
			}

			// The classes of the data layer read the configuration with
			// the magic accessors, with `$this->key`.
			if ($name === 'class/dbal.php' || $name === 'class/settings.php')
			{
				$patterns[] = '/\$this->([a-zA-Z_][a-zA-Z0-9_]*)/';
			}

			foreach ($patterns as $pattern)
			{
				if (!preg_match_all($pattern, $text, $matches))
				{
					continue;
				}

				foreach ($matches[1] as $key)
				{
					// The members of the classes of the data layer are
					// not the keys of the configuration.
					if (isset($members[$key]))
					{
						continue;
					}

					$keys[$key][] = $name;
				}
			}
		}

		foreach ($keys as $key => $files)
		{
			$keys[$key] = array_values(array_unique($files));
		}

		ksort($keys);

		return $keys;
	}

	/**
	 * Read the keys that the installer writes into the database.
	 *
	 * @return array<int, string>
	 */
	private function read_installer_keys(): array
	{
		$text = (string) file_get_contents(self::SOURCE_DIR . '/setup/_insert_config.php');

		preg_match_all("/\\\$config_db\['([a-zA-Z_][a-zA-Z0-9_]*)'\]/", $text, $matches);

		$keys = array_values(array_unique($matches[1]));

		sort($keys);

		return $keys;
	}

	/**
	 * Read the members of the classes of the data layer.
	 *
	 * The methods and the properties of the classes of the data layer are
	 * not the keys of the configuration.
	 *
	 * @return array<string, bool>
	 */
	private function read_members(): array
	{
		$members = [];

		foreach (['dbinterface.php', 'dbal.php', 'settings.php'] as $file)
		{
			$text = (string) file_get_contents(self::SOURCE_DIR . '/class/' . $file);

			if (preg_match_all('/function\s+([a-zA-Z_][a-zA-Z0-9_]*)\s*\(/', $text, $matches))
			{
				foreach ($matches[1] as $name)
				{
					$members[$name] = true;
				}
			}

			if (preg_match_all('/(?:public|private|protected)\s+(?:[a-zA-Z_\\\\|?]+\s+)?\$([a-zA-Z_][a-zA-Z0-9_]*)/', $text, $matches))
			{
				foreach ($matches[1] as $name)
				{
					$members[$name] = true;
				}
			}
		}

		return $members;
	}

	/**
	 * The files of the code of the wiki.
	 *
	 * @return array<int, string>
	 */
	private function code_files(): array
	{
		$files = [self::SOURCE_DIR . '/index.php'];

		foreach (self::CODE_DIRS as $dir)
		{
			$iterator = new RecursiveIteratorIterator(
				new RecursiveDirectoryIterator(self::SOURCE_DIR . '/' . $dir, FilesystemIterator::SKIP_DOTS));

			foreach ($iterator as $file)
			{
				if ($file->isFile() && $file->getExtension() === 'php')
				{
					$files[] = $file->getPathname();
				}
			}
		}

		return $files;
	}

	/**
	 * The handlers of the wiki.
	 *
	 * The handlers that begin with an underscore are the helpers of the
	 * wiki, they are not part of the url of a page.
	 *
	 * @return array<int, string>
	 */
	private function handlers(): array
	{
		$handlers = [];

		foreach (glob(self::SOURCE_DIR . '/handler/page/*.php') ?: [] as $file)
		{
			$name = basename($file, '.php');

			if (str_starts_with($name, '_'))
			{
				continue;
			}

			$handlers[] = $name;
		}

		sort($handlers);

		return $handlers;
	}

	/**
	 * The names in the list of the standard handlers.
	 *
	 * @return array<int, string>
	 */
	private function listed_handlers(): array
	{
		$text = (string) file_get_contents(self::SOURCE_DIR . '/config/config_defaults.php');

		if (!preg_match("/'standard_handlers'\s*=>\s*'([^']*)'/", $text, $matches))
		{
			return [];
		}

		$handlers = array_map(
			static fn (string $name): string => str_replace('\.', '.', $name),
			explode('|', $matches[1])
		);

		sort($handlers);

		return $handlers;
	}

	/**
	 * The code of a file, without its comments.
	 *
	 * The comments of the code of the wiki talk about the configuration
	 * too, they do not read it.
	 */
	private function code(string $text): string
	{
		$code = '';

		foreach (token_get_all($text) as $token)
		{
			if (is_array($token))
			{
				if ($token[0] === T_COMMENT || $token[0] === T_DOC_COMMENT)
				{
					continue;
				}

				$code .= $token[1];
			}
			else
			{
				$code .= $token;
			}
		}

		return $code;
	}

	/**
	 * The name of a file of the code of the wiki.
	 */
	private function file_name(string $file): string
	{
		return str_replace(self::SOURCE_DIR . '/', '', $file);
	}
}
