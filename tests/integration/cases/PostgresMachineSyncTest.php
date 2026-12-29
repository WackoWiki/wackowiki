<?php

declare(strict_types=1);

/**
 * Trigger-generated machine synchronization on a real PostgreSQL server.
 */
final class PostgresMachineSyncTest extends PostgresTestCase
{
	private string $site = '';

	protected function setUp(): void
	{
		parent::setUp();

		$this->site = $this->temporary_directory('pgsql-machine-sync');
		$this->prepare_installer($this->site);
	}

	public function test_triggers_capture_page_and_attachment_lifecycle(): void
	{
		$result = $this->install_wiki($this->site);
		self::assertStringNotContainsString('class="cross"', $result['stdout']);

		$database = $this->connection();
		$stream = $database->query("SELECT config_value FROM wacko_config WHERE config_name = 'machine_sync_stream'")->fetchColumn();
		self::assertMatchesRegularExpression('/^[0-9a-f]{32}$/', (string) $stream);

		$database->exec(
			"INSERT INTO wacko_page (tag, title, body, body_r, body_toc, page_lang)
				VALUES ('Sync/Lifecycle', 'Lifecycle', 'first body', '', '', 'en')"
		);
		$page_id = (int) $database->query("SELECT page_id FROM wacko_page WHERE tag = 'Sync/Lifecycle'")->fetchColumn();
		self::assertGreaterThan(0, $page_id);
		$database->exec("UPDATE wacko_page SET title = 'Changed title' WHERE page_id = " . $page_id);
		$database->exec('UPDATE wacko_page SET hits = hits + 100 WHERE page_id = ' . $page_id);
		self::assertSame(2, $this->event_count($page_id));

		$database->exec('INSERT INTO wacko_file (page_id, file_name) VALUES (' . $page_id . ", 'photo.png')");
		self::assertSame(3, $this->event_count($page_id));
		$database->exec("UPDATE wacko_file SET file_description = 'changed description' WHERE page_id = " . $page_id);
		self::assertSame(4, $this->event_count($page_id));

		$database->exec('UPDATE wacko_page SET deleted = 1 WHERE page_id = ' . $page_id);
		$database->exec('UPDATE wacko_page SET deleted = 0 WHERE page_id = ' . $page_id);
		$database->exec('DELETE FROM wacko_page WHERE page_id = ' . $page_id);

		$events = $database->query(
			'SELECT event_id, kind, tag FROM wacko_machine_event WHERE page_id = ' . $page_id . ' ORDER BY event_id'
		)->fetchAll(PDO::FETCH_ASSOC);
		self::assertCount(7, $events);
		self::assertSame(
			['upsert', 'upsert', 'upsert', 'upsert', 'delete', 'upsert', 'delete'],
			array_column($events, 'kind')
		);
		self::assertSame('Sync/Lifecycle', $events[6]['tag']);

		$ids = array_map('intval', array_column($events, 'event_id'));
		$sorted = $ids;
		sort($sorted);
		self::assertSame($sorted, $ids);
		self::assertSame($ids, array_unique($ids));

		$database->exec(
			"INSERT INTO wacko_page (tag, title, body, body_r, body_toc, page_lang)
				VALUES ('Sync/AfterPurge', 'After Purge', '', '', '', 'en')"
		);
		$latest = (int) $database->query('SELECT COALESCE(MAX(event_id), 0) FROM wacko_machine_event')->fetchColumn();
		self::assertGreaterThan($ids[6], $latest);
	}

	private function event_count(int $page_id): int
	{
		return (int) $this->connection()->query(
			'SELECT COUNT(*) FROM wacko_machine_event WHERE page_id = ' . $page_id
		)->fetchColumn();
	}
}
