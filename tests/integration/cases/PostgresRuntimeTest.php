<?php

declare(strict_types=1);

/**
 * The production settings and the core page lifecycle on PostgreSQL.
 */
final class PostgresRuntimeTest extends PostgresTestCase
{
	private string $site = '';

	protected function setUp(): void
	{
		parent::setUp();

		$this->site = $this->temporary_directory('pgsql-runtime');
		PostgresRuntimeProcess::prepare($this->site);
		InstallerProcess::lock($this->site, 'the password');
		$result = $this->install_wiki($this->site);
		self::assertStringNotContainsString('class="cross"', $result['stdout']);

		SettingsProcess::configuration($this->site, $this->database_connection_config());
	}

	public function testTheProductionWikiWalksThroughThePageLifecycle(): void
	{
		$result = PostgresRuntimeProcess::run($this->site);

		self::assertSame('', $result['stderr'], 'The runtime wrote an error: ' . $result['stdout']);
		self::assertSame(0, $result['code'], 'The runtime stopped unexpectedly: ' . $result['stdout']);
		self::assertGreaterThan(0, (int) ($result['result']['page_id'] ?? 0));
		self::assertGreaterThanOrEqual(2, (int) ($result['result']['revisions'] ?? 0));
		self::assertSame(1, (int) ($result['result']['comments'] ?? 0));
		self::assertTrue((bool) ($result['result']['search_found'] ?? false));
		self::assertTrue((bool) ($result['result']['restored'] ?? false));
	}
}
