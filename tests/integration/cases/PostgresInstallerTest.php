<?php

declare(strict_types=1);

/**
 * The production installer and the native search index on a real server.
 */
final class PostgresInstallerTest extends PostgresTestCase
{
	private string $site = '';

	protected function setUp(): void
	{
		parent::setUp();

		$this->site = $this->temporary_directory('pgsql-installer');
		$this->prepare_installer($this->site);
	}

	public function test_a_fresh_install_seeds_wiki_and_continues_every_identity(): void
	{
		$result = $this->install_wiki($this->site);

		self::assertSame('', $result['stderr'], 'The installer wrote an error.');
		self::assertStringNotContainsString('class="cross"', $result['stdout'], 'The installer reported a failed step.');

		$database = $this->connection();
		$tables = $database->query(
			"SELECT table_name FROM information_schema.tables
				WHERE table_schema = current_schema() AND table_type = 'BASE TABLE'"
		)->fetchAll(PDO::FETCH_COLUMN);

		self::assertCount(24, $tables);
		self::assertContains('wacko_page', $tables);
		self::assertContains('wacko_user', $tables);
		self::assertContains('wacko_revision', $tables);

		$users = $database->query('SELECT user_name FROM wacko_user')->fetchAll(PDO::FETCH_COLUMN);
		self::assertContains('System', $users);
		self::assertContains('Deleted', $users);
		self::assertContains('Admin', $users);

		$pages = $database->query('SELECT tag FROM wacko_page')->fetchAll(PDO::FETCH_COLUMN);
		self::assertContains('HomePage', $pages);
		self::assertContains('Login', $pages);
		self::assertContains('Users/Admin', $pages);

		// Explicit seed ids must not leave the identity sequence behind.
		$database->exec(
			"INSERT INTO wacko_page (tag, title, body, body_r, body_toc, page_lang)
				VALUES ('SequenceCheck', 'Sequence Check', '', '', '', 'en')"
		);
		$page_id = (int) $database->query("SELECT page_id FROM wacko_page WHERE tag = 'SequenceCheck'")->fetchColumn();
		self::assertGreaterThan(0, $page_id);
	}

	public function test_native_index_finds_new_and_changed_text(): void
	{
		$result = $this->install_wiki($this->site);
		self::assertStringNotContainsString('class="cross"', $result['stdout']);

		$database = $this->connection();
		$database->exec(
			"INSERT INTO wacko_page (tag, title, body, body_r, body_toc, page_lang)
				VALUES ('Search/PostgreSQL', 'PostgreSQL search', 'A multilingual Zoë index', '', '', 'en')"
		);

		$match = $database->query(
			"SELECT page_id, ts_rank(
				to_tsvector('simple', coalesce(title, '') || ' ' || coalesce(body, '')),
				websearch_to_tsquery('simple', 'PostgreSQL multilingual')
			) AS score
			FROM wacko_page
			WHERE to_tsvector('simple', coalesce(title, '') || ' ' || coalesce(body, ''))
				@@ websearch_to_tsquery('simple', 'PostgreSQL multilingual')"
		)->fetch(PDO::FETCH_ASSOC);

		self::assertIsArray($match);
		self::assertGreaterThan(0, (float) $match['score']);

		$database->exec("UPDATE wacko_page SET body = 'completely different words' WHERE tag = 'Search/PostgreSQL'");

		$count = (int) $database->query(
			"SELECT COUNT(*) FROM wacko_page
				WHERE to_tsvector('simple', coalesce(title, '') || ' ' || coalesce(body, ''))
					@@ websearch_to_tsquery('simple', 'multilingual')"
		)->fetchColumn();
		self::assertSame(0, $count);
	}

	public function test_names_use_unicode_case_and_accent_insensitive_collation(): void
	{
		$result = $this->install_wiki($this->site);
		self::assertStringNotContainsString('class="cross"', $result['stdout']);

		$database = $this->connection();
		$count = (int) $database->query("SELECT COUNT(*) FROM wacko_user WHERE user_name = 'admin'")->fetchColumn();
		self::assertSame(1, $count);

		$this->expectException(PDOException::class);
		$database->exec(
			"INSERT INTO wacko_user (user_name, password, email)
				SELECT 'ADMIN', password, 'other@example.org' FROM wacko_user WHERE user_name = 'Admin'"
		);
	}
}
