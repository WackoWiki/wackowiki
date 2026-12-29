<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the modules of the administration panel that show the
 * content of the wiki: the welcome screen of the panel, the default menu of
 * the wiki and the objects that have been deleted.
 */
final class AdminContentTest extends AdminModuleTestCase
{
	/*
	 * The welcome screen of the panel
	 */

	public function test_module_shows_state_of_wiki(): void
	{
		$output = $this->request('main');

		self::assertStringContainsString('The site is open', $output);
		self::assertStringContainsString('name="lock"', $output);
	}

	public function test_closed_wiki_is_shown_as_closed(): void
	{
		$this->database->lock();

		$output = $this->request('main');

		self::assertStringContainsString('The site is closed', $output);
	}

	public function test_wiki_is_closed_by_administrator(): void
	{
		$this->post('main', ['_action' => 'lock']);

		self::assertTrue($this->database->is_locked(), 'The wiki was not closed.');

		// The administrator is sent back to the screen of the panel.
		self::assertNotSame([], $this->redirect_urls());
	}

	public function test_closed_wiki_is_opened_by_administrator(): void
	{
		$this->database->lock();

		$this->post('main', ['_action' => 'lock']);

		self::assertFalse($this->database->is_locked(), 'The wiki was not opened.');
	}

	public function test_sessions_are_purged(): void
	{
		$output = $this->post('main', ['_action' => 'purge_sessions']);

		self::assertStringContainsString('Sessions successfully purged', $output);
		self::assertContains(AUTH_TOKEN, $this->engine->sess->deleted_cookies);
	}

	public function test_screen_of_panel_offers_purge_of_cache(): void
	{
		$output = $this->request('main');

		self::assertStringContainsString('name="purge_cache"', $output);
		self::assertStringContainsString('name="clear_cache"', $output);
	}

	/*
	 * The default menu of the wiki
	 */

	public function test_module_shows_default_menu_of_wiki(): void
	{
		$output = $this->request('content_menu');

		self::assertStringContainsString('Add, edit or remove default menu items', $output);
		self::assertStringContainsString('name="edit_bookmarks"', $output);

		// The item of the default menu of the fixture.
		self::assertStringContainsString('Default Page', $output);
	}

	public function test_default_menu_of_wiki_is_renamed(): void
	{
		$this->post('content_menu', [
			'_user_menu'	=> 'yes',
			'update_menu'	=> '1',
			'pos_2'			=> '1',
			'title_2'		=> 'The page of the wiki',
		]);

		$menu = $this->database->load_single(
			'SELECT menu_title FROM ' . $this->database->table_prefix . 'menu ' .
			'WHERE menu_id = 2 LIMIT 1'
		);

		self::assertNotNull($menu, 'The default menu of the wiki is gone.');
		self::assertSame('The page of the wiki', $menu['menu_title']);
	}

	public function test_an_item_is_added_to_default_menu_of_wiki(): void
	{
		$this->post('content_menu', [
			'_user_menu'		=> 'yes',
			'add_menu_item'	=> '1',
			'tag'				=> 'LinkingPage',
			'lang_new'			=> 'en',
		]);

		$menu = $this->database->load_single(
			'SELECT menu_id FROM ' . $this->database->table_prefix . 'menu ' .
			'WHERE user_id = 4 AND page_id = 4 LIMIT 1'
		);

		self::assertNotNull($menu, 'The item was not added to the default menu of the wiki.');
	}

	public function test_an_item_is_removed_from_default_menu_of_wiki(): void
	{
		$this->post('content_menu', [
			'_user_menu'		=> 'yes',
			'delete_menu_item'	=> '1',
			'delete_2'			=> '1',
		]);

		$menu = $this->database->load_single(
			'SELECT menu_id FROM ' . $this->database->table_prefix . 'menu ' .
			'WHERE menu_id = 2 LIMIT 1'
		);

		self::assertNull($menu, 'The item is still in the default menu of the wiki.');
	}

	/*
	 * The objects that have been deleted
	 */

	public function test_module_counts_deleted_pages(): void
	{
		$output = $this->request('content_deleted');

		self::assertStringContainsString('Newly deleted content', $output);

		// The fixture has one deleted page.
		self::assertStringContainsString('<td class="label">1</td>', $output);
	}

	public function test_list_of_deleted_pages_is_shown(): void
	{
		$output = $this->request('content_deleted', ['type' => (string) OBJECT_PAGE]);

		self::assertStringContainsString('Deleted Page', $output);
		self::assertStringContainsString('action=restore', $output);
		self::assertStringContainsString('action=delete', $output);
	}

	public function test_list_of_deleted_pages_is_empty_when_there_is_none(): void
	{
		$output = $this->request('content_deleted', ['type' => (string) OBJECT_REVISION]);

		self::assertStringContainsString('No deleted revisions', $output);
	}

	public function test_a_deleted_page_is_restored(): void
	{
		$this->request('content_deleted', [
			'type'		=> (string) OBJECT_PAGE,
			'action'	=> 'restore',
			'page_id'	=> '10',
		]);

		$page = $this->database->load_single(
			'SELECT deleted FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 10 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame(0, (int) $page['deleted'], 'The page was not restored.');
	}

	public function test_a_deleted_page_is_removed(): void
	{
		$this->request('content_deleted', [
			'type'		=> (string) OBJECT_PAGE,
			'action'	=> 'delete',
			'page_id'	=> '10',
		]);

		$page = $this->database->load_single(
			'SELECT page_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 10 LIMIT 1'
		);

		self::assertNull($page, 'The page was not removed.');
	}
}
