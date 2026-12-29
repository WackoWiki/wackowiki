<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the cache of the configuration of a wiki.
 *
 * The settings of the wiki read the configuration file and the database,
 * they write the result into the cache of the configuration and they lock
 * the cache with the execute bits of the file. A wiki that reads a stale
 * configuration does not show what the administrator has changed, so the
 * cache is tested on its own.
 */
final class SettingsCacheTest extends UnitTestCase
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
	 * The configuration of the wiki
	 */

	public function test_configuration_of_wiki_is_read(): void
	{
		$result = $this->boot();

		self::assertSame('', $result['stderr'], 'The settings of the wiki have written an error.');
		self::assertSame('sqlite', $result['config']['db_driver']);
		self::assertSame('wacko_', $result['config']['table_prefix']);
	}

	public function test_configuration_of_database_wins_over_file(): void
	{
		$result = $this->boot();

		self::assertSame('MyWikiSite', $result['config']['site_name']);
	}

	public function test_groups_of_wiki_are_read(): void
	{
		$result = $this->boot();

		self::assertArrayHasKey('groups', $result['config']);
		self::assertArrayHasKey('Admins', $result['config']['groups']);
	}

	/*\f
	 * The cache of the configuration
	 */

	public function test_cache_of_configuration_is_written(): void
	{
		$this->boot();

		self::assertFileExists($this->site . '/' . SettingsProcess::CACHE);
	}

	public function test_cache_of_configuration_is_locked(): void
	{
		$this->boot();

		$cache = $this->site . '/' . SettingsProcess::CACHE;

		// The lock of the cache are the execute bits of the file.
		self::assertNotSame(0, fileperms($cache) & 0111);
	}

	public function test_locked_cache_of_configuration_is_used(): void
	{
		$this->boot();

		// The description is only in the configuration file, the change
		// of the file is only seen when the cache is not used.
		SettingsProcess::configuration($this->site, [
			'site_desc' => 'Another description of the site.',
		]);

		$result = $this->boot();

		self::assertSame('The description of the site.', $result['config']['site_desc']);
	}

	public function test_unlocked_cache_of_configuration_is_ignored(): void
	{
		$this->boot();

		$cache = $this->site . '/' . SettingsProcess::CACHE;

		// The lock of the cache is gone, the cache is not valid.
		chmod($cache, CHMOD_SAFE);

		SettingsProcess::configuration($this->site, [
			'site_desc' => 'Another description of the site.',
		]);

		$result = $this->boot();

		self::assertSame('Another description of the site.', $result['config']['site_desc']);
	}

	public function test_broken_cache_of_configuration_is_ignored(): void
	{
		$this->boot();

		$cache = $this->site . '/' . SettingsProcess::CACHE;

		// The file of the cache is broken, the wiki reads the
		// configuration file and the database again.
		file_put_contents($cache, 'not a cache');

		$result = $this->boot();

		self::assertSame('', $result['stderr'], 'The settings of the wiki have written an error.');
		self::assertSame('MyWikiSite', $result['config']['site_name']);
	}

	public function test_cache_of_configuration_is_unlocked_when_it_changes(): void
	{
		$this->boot();

		$cache = $this->site . '/' . SettingsProcess::CACHE;

		self::assertNotSame(0, fileperms($cache) & 0111);

		$result = $this->boot('set', ['site_name', 'The new name of the site']);

		self::assertSame('', $result['stderr'], 'The settings of the wiki have written an error.');
		self::assertSame('The new name of the site', $result['config']['site_name']);

		// The cache is unlocked, the next request reads the
		// configuration of the wiki again.
		self::assertSame(0, fileperms($cache) & 0111);
	}

	public function test_changed_configuration_is_in_database(): void
	{
		$this->boot('set', ['site_name', 'The new name of the site']);

		$database = new SQLite3($this->site . '/' . SettingsProcess::DATABASE);

		$name = $database->querySingle(
			'SELECT "config_value" FROM "wacko_config" WHERE "config_name" = \'site_name\'');

		$database->close();

		self::assertSame('The new name of the site', (string) $name);
	}

	/*\f
	 * The helpers
	 */

	/**
	 * Boot the settings of the wiki.
	 *
	 * @param string $action The action of the settings.
	 * @param array<int, mixed> $arguments The arguments of the action.
	 *
	 * @return array{config: array<string, mixed>, result: mixed, stderr: string, code: int}
	 */
	private function boot(string $action = 'boot', array $arguments = []): array
	{
		return SettingsProcess::boot($this->site, $action, $arguments);
	}
}
