<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the actions of the administration.
 *
 * The group holds the actions that the administrator of the wiki uses to
 * keep the wiki in shape: the caches, the recovery of the password, the
 * replacement of a text and the routines of the upgrade.
 */
final class ActionAdminTest extends ActionTestCase
{
	public function test_cache_is_purged_by_administrator(): void
	{
		$this->login_as('Admin');

		$output = $this->request('admincache');

		self::assertStringContainsString('name="purge_cache"', $output);
		self::assertStringContainsString('name="config_cache"', $output);
		self::assertStringContainsString('name="pages_cache"', $output);
		self::assertStringContainsString('name="sql_cache"', $output);
		self::assertStringContainsString('name="feed_cache"', $output);
		self::assertStringContainsString('name="template_cache"', $output);
		self::assertStringContainsString('name="thumb_cache"', $output);
	}

	public function test_cache_is_not_purged_by_visitor(): void
	{
		$output = $this->request('admincache');

		self::assertStringNotContainsString('name="purge_cache"', $output);
	}

	public function test_recovery_of_password_is_shown_to_administrator(): void
	{
		$this->login_as('Admin');

		$output = $this->request('admin_recovery');

		self::assertStringContainsString('Generate the password hash', $output);
		self::assertStringContainsString('name="recovery_password"', $output);
		self::assertStringContainsString('name="confpassword"', $output);
	}

	public function test_recovery_of_password_is_not_shown_to_visitor(): void
	{
		$output = $this->request('admin_recovery');

		self::assertStringNotContainsString('name="recovery_password"', $output);
	}

	public function test_replacement_of_a_text_is_shown_to_administrator(): void
	{
		$this->login_as('Admin');

		$output = $this->request('admin_replace');

		self::assertStringContainsString('Replace text', $output);
		self::assertStringContainsString('name="target"', $output);
		self::assertStringContainsString('name="replacement"', $output);
		self::assertStringContainsString('name="use_regex"', $output);
	}

	public function test_replacement_of_a_text_is_not_shown_to_visitor(): void
	{
		$output = $this->request('admin_replace');

		self::assertStringNotContainsString('name="target"', $output);
	}

	public function test_replacement_of_a_text_shows_name_of_every_language(): void
	{
		// The catalogue of the language of the visitor knows every language
		// of the wiki: the name of the language is the name of the visitor.
		$this->database->multilanguage = 1;
		$this->http->languages = ['en' => 'en', 'bn' => 'bn'];

		$this->login_as('Admin');

		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'en';

		$output = $this->request('admin_replace', ['options' => 1]);

		self::assertStringContainsString('>Bengalisch (bn)</option>', $output);
	}

	public function test_routines_of_upgrade_are_shown(): void
	{
		$output = $this->request('adminupdate');

		self::assertStringContainsString('Upgrade Utilities', $output);
		self::assertStringContainsString('WackoWiki version', $output);
		self::assertStringContainsString('Database charset', $output);
	}

	public function test_routines_of_upgrade_are_for_administrator(): void
	{
		$this->login_as('Admin');

		$output = $this->request('adminupdate');

		self::assertStringContainsString('Upgrade Utilities', $output);
		self::assertStringContainsString('Routines for R6.x', $output);
		self::assertStringContainsString('name="set_missing_permissions"', $output);
	}

	public function test_routine_of_parents_is_shown_to_administrator(): void
	{
		$this->login_as('Admin');

		$output = $this->request('adminupdate');

		self::assertStringContainsString('Set the depth and the parent of the pages', $output);
		self::assertStringContainsString('name="set_parents"', $output);
	}

	public function test_routine_of_parents_is_not_shown_to_visitor(): void
	{
		$output = $this->request('adminupdate');

		self::assertStringNotContainsString('name="set_parents"', $output);
	}

	public function test_routine_of_parents_finds_pages_with_a_wrong_parent(): void
	{
		$this->login_as('Admin');

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET parent_id = 9999 ' .
			'WHERE tag = ' . $this->database->q('TestPage/SubPage')
		);

		$output = $this->request('adminupdate');

		self::assertStringContainsString('TestPage/SubPage', $output);
		self::assertStringContainsString('9999', $output);
	}

	public function test_routine_of_parents_sets_parent_of_pages(): void
	{
		$this->login_as('Admin');

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET parent_id = 9999 ' .
			'WHERE tag = ' . $this->database->q('TestPage/SubPage')
		);

		$output = $this->post('adminupdate', [
			'set_parents' => '1',
		]);

		self::assertStringContainsString('The parents of the pages are set', $output);

		$row = $this->database->load_single(
			'SELECT parent_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('TestPage/SubPage') . ' LIMIT 1'
		);

		self::assertNotNull($row);
		self::assertSame(2, (int) $row['parent_id'], 'The parent of the page is still wrong.');
	}
}
