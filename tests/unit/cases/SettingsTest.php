<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the settings of a wiki.
 *
 * The settings of the wiki are the configuration of the wiki: they are read
 * from the configuration file and from the database, they are the values
 * that the rest of the code asks for, and they are written back when the
 * administrator changes them.
 *
 * The settings open the database and they read the files of the site, so
 * they run in a process of their own (see SettingsProcess).
 */
final class SettingsTest extends UnitTestCase
{
	/**
	 * The directory of the site of the wiki.
	 */
	private string $site = '';

	protected function setUp(): void
	{
		parent::setUp();

		$this->site = $this->temporary_directory('wiki');

		SettingsProcess::prepare($this->site);
		SettingsProcess::configuration($this->site);
		SettingsProcess::database($this->site);
	}

	/*\f
	 * The accessors of the configuration
	 */

	public function test_configuration_is_read_with_array_access(): void
	{
		$result = $this->boot('offsetGet', ['site_name']);

		self::assertSame('MyWikiSite', $result['result']);
	}

	public function test_configuration_is_written_with_array_access(): void
	{
		$result = $this->boot('offsetSet', ['site_name', 'Another name of the site']);

		self::assertSame('Another name of the site', $result['config']['site_name']);
	}

	public function test_configuration_is_checked_with_array_access(): void
	{
		$result = $this->boot('offsetExists', ['site_name']);

		self::assertTrue($result['result']);
	}

	public function test_configuration_is_removed_with_array_access(): void
	{
		$result = $this->boot('offsetUnset', ['site_name']);

		self::assertArrayNotHasKey('site_name', $result['config']);
	}

	public function test_configuration_is_read_with_magic_accessor(): void
	{
		$result = $this->boot('__get', ['site_name']);

		self::assertSame('MyWikiSite', $result['result']);
	}

	public function test_configuration_is_written_with_magic_accessor(): void
	{
		$result = $this->boot('__set', ['site_name', 'Another name of the site']);

		self::assertSame('Another name of the site', $result['config']['site_name']);
	}

	public function test_a_missing_key_is_null(): void
	{
		$result = $this->boot('__get', ['the_key_that_is_not_there']);

		self::assertNull($result['result']);
	}

	public function test_a_missing_key_is_not_set(): void
	{
		$result = $this->boot('__isset', ['the_key_that_is_not_there']);

		self::assertFalse($result['result']);
	}

	public function test_a_key_with_value_null_is_not_set(): void
	{
		$result = $this->boot('sequence', [
			['offsetSet', ['the_key_that_is_null', null]],
			['offsetExists', ['the_key_that_is_null']],
		]);

		self::assertFalse($result['result'][1]);
	}

	/*\f
	 * The url of the site
	 */

	public function test_base_url_is_path_of_script(): void
	{
		$result = $this->boot('get_base_url');

		self::assertSame('/', $result['result']);
	}

	public function test_absolute_base_url_has_host_of_server(): void
	{
		$result = $this->boot('get_base_url', [true]);

		self::assertSame('https://example.org/', $result['result']);
	}

	public function test_base_url_has_port_of_server(): void
	{
		$result = $this->boot('get_base_url', [true], ['SERVER_PORT' => '8080']);

		self::assertSame('http://example.org:8080/', $result['result']);
	}

	public function test_base_url_of_a_wiki_in_a_directory(): void
	{
		$result = $this->boot('get_base_url', [true], ['SCRIPT_NAME' => '/wiki/index.php']);

		self::assertSame('https://example.org/wiki/', $result['result']);
	}

	public function test_settings_do_not_warn_without_server_variables(): void
	{
		// The wiki runs outside a web request too (the tools of the
		// administrator, the tests), the server variables are not there
		// then.
		$result = $this->boot('get_base_url', [true], [
			'SERVER_PORT'	=> null,
			'SERVER_NAME'	=> null,
			'SCRIPT_NAME'	=> null,
		]);

		self::assertSame('', $result['stderr'], 'The settings of the wiki have written an error.');
	}

	public function test_settings_do_not_warn_without_a_configuration_file(): void
	{
		// A wiki that is not installed yet has no configuration file, the
		// settings must not warn about it.
		unlink($this->site . '/config/config.php');

		$result = $this->boot();

		self::assertSame('', $result['stderr'], 'The settings of the wiki have written an error.');
		self::assertArrayHasKey('site_name', $result['config']);
	}

	public function test_configuration_of_a_wiki_without_a_url_is_read(): void
	{
		SettingsProcess::configuration($this->site, [
			'base_url' => '',
		]);

		$result = $this->boot();

		self::assertSame('', $result['stderr'], 'The settings of the wiki have written an error.');
		self::assertNotSame('', $result['config']['cookie_prefix']);
	}

	/*\f
	 * The paths of the site
	 */

	public function test_theme_url_is_path_of_theme(): void
	{
		$result = $this->boot('rebase_url');

		self::assertSame('/theme/default/', $result['config']['theme_url']);
	}

	public function test_cookie_path_is_path_of_site(): void
	{
		$result = $this->boot('rebase_url');

		self::assertSame('/wiki/', $result['config']['cookie_path']);
	}

	public function test_cookie_path_of_a_site_in_root_of_its_host(): void
	{
		SettingsProcess::configuration($this->site, [
			'base_url' => 'https://example.org/',
		]);

		$result = $this->boot('rebase_url');

		self::assertSame('/', $result['config']['cookie_path']);
	}

	/*\f
	 * The lock of the site
	 */

	public function test_site_is_not_locked_by_default(): void
	{
		$result = $this->boot('is_locked');

		self::assertFalse($result['result']);
	}

	public function test_site_is_locked_after_lock(): void
	{
		$this->boot('lock');

		$result = $this->boot('is_locked');

		self::assertTrue($result['result']);
	}

	public function test_site_stays_locked_when_it_is_locked_again(): void
	{
		// The admin panel locks itself when the login fails too often,
		// the lock of the panel must not be toggled there: the second
		// series of failed logins would open the panel again.
		$this->boot('lock');
		$this->boot('lock');

		$result = $this->boot('is_locked');

		self::assertTrue($result['result']);
	}

	public function test_site_is_unlocked_after_unlock(): void
	{
		$this->boot('lock');
		$this->boot('unlock');

		$result = $this->boot('is_locked');

		self::assertFalse($result['result']);
	}

	public function test_site_stays_unlocked_when_it_is_unlocked_again(): void
	{
		$this->boot('unlock');
		$this->boot('unlock');

		$result = $this->boot('is_locked');

		self::assertFalse($result['result']);
	}

	public function test_state_of_lock_is_toggled(): void
	{
		$this->boot('toggle_lock');

		$result = $this->boot('is_locked');

		self::assertTrue($result['result']);

		$this->boot('toggle_lock');

		$result = $this->boot('is_locked');

		self::assertFalse($result['result']);
	}

	public function test_lock_of_admin_panel_is_its_own(): void
	{
		$this->boot('lock', ['config/lock_ap']);

		$result = $this->boot('is_locked', ['config/lock']);

		self::assertFalse($result['result']);
	}

	/*\f
	 * The changes of the configuration
	 */

	public function test_a_new_key_is_written_to_database(): void
	{
		$this->boot('set', ['the_new_key', 'the new value']);

		$database = new SQLite3($this->site . '/' . SettingsProcess::DATABASE);

		$value = $database->querySingle(
			'SELECT "config_value" FROM "wacko_config" WHERE "config_name" = \'the_new_key\'');

		$database->close();

		self::assertSame('the new value', (string) $value);
	}

	public function test_two_new_keys_are_written_to_database(): void
	{
		// The settings write the keys of the configuration in one query,
		// the database must give every row its own id.
		$this->boot('_set', [
			[
				'the_first_new_key'	=> 'the first value',
				'the_second_new_key'	=> 'the second value',
			],
		]);

		$database = new SQLite3($this->site . '/' . SettingsProcess::DATABASE);

		$values = [];

		if ($result = $database->query('SELECT "config_value" FROM "wacko_config"'))
		{
			while ($row = $result->fetchArray(SQLITE3_ASSOC))
			{
				$values[] = $row['config_value'];
			}

			$result->finalize();
		}

		$database->close();

		self::assertContains('the first value', $values);
		self::assertContains('the second value', $values);
	}

	public function test_ids_of_new_keys_are_different(): void
	{
		$this->boot('_set', [
			[
				'the_first_new_key'	=> 'the first value',
				'the_second_new_key'	=> 'the second value',
			],
		]);

		$database = new SQLite3($this->site . '/' . SettingsProcess::DATABASE);

		$ids = [];

		if ($result = $database->query(
			'SELECT "config_id" FROM "wacko_config" WHERE "config_name" LIKE \'the_%_new_key\''))
		{
			while ($row = $result->fetchArray(SQLITE3_ASSOC))
			{
				$ids[] = $row['config_id'];
			}

			$result->finalize();
		}

		$database->close();

		self::assertCount(2, $ids);
		self::assertNotSame($ids[0], $ids[1]);
	}

	public function test_changed_value_is_in_database(): void
	{
		$this->boot('set', ['site_name', 'The new name of the site']);

		$database = new SQLite3($this->site . '/' . SettingsProcess::DATABASE);

		$value = $database->querySingle(
			'SELECT "config_value" FROM "wacko_config" WHERE "config_name" = \'site_name\'');

		$database->close();

		self::assertSame('The new name of the site', (string) $value);
	}

	public function test_cache_is_invalidated_when_configuration_changes(): void
	{
		$this->boot();

		$cache = $this->site . '/' . SettingsProcess::CACHE;

		self::assertNotSame(0, fileperms($cache) & 0111);

		$this->boot('set', ['site_name', 'The new name of the site']);

		self::assertSame(0, fileperms($cache) & 0111);
	}

	/*\f
	 * The helpers
	 */

	/**
	 * Boot the settings of the wiki.
	 *
	 * @param string $action The action of the settings.
	 * @param array<int, mixed> $arguments The arguments of the action.
	 * @param array<string, mixed> $server The server variables of the request.
	 *
	 * @return array{config: array<string, mixed>, result: mixed, stderr: string, code: int}
	 */
	private function boot(string $action = 'boot', array $arguments = [], array $server = []): array
	{
		return SettingsProcess::boot($this->site, $action, $arguments, $server);
	}
}
