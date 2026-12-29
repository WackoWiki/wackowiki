<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The menus of the core of the wiki.
 *
 * The menu of the wiki is the list of the pages that the visitor sees at the
 * top of every page: the menu of the visitor (their bookmarks) or the menu of
 * the wiki (the menu of the system). The trail of the visitor is the list of
 * the pages that they have visited.
 */
final class CoreMenuTest extends CoreTestCase
{
	public function test_default_menu_of_wiki_is_menu_of_system(): void
	{
		$menu = $this->engine->get_default_menu('en');

		self::assertNotSame([], $menu, 'The wiki has no default menu.');
	}

	public function test_menu_of_wiki_holds_name_and_title_of_its_pages(): void
	{
		$menu = $this->engine->get_default_menu('en');

		$item = $menu[0];

		self::assertCount(4, $item, 'The item of the menu does not hold the four values of the menu.');
		self::assertIsInt($item[0], 'The item of the menu does not hold the id of the page.');
		self::assertNotSame('', $item[1], 'The item of the menu does not hold the title of the page.');
		self::assertStringContainsString('((', $item[2], 'The item of the menu does not hold the markup of the wiki.');
	}

	public function test_menu_of_visitor_is_bookmarks_of_visitor(): void
	{
		$this->login_as('TestUser');

		$menu = $this->engine->get_user_menu(2);

		self::assertCount(1, $menu, 'The menu of the visitor does not hold the bookmark of the visitor.');
		self::assertSame('Test Page', $menu[0][1]);
	}

	public function test_menu_of_visitor_is_empty_when_visitor_has_no_bookmarks(): void
	{
		// The visitor is the administrator of the wiki: the administrator
		// has no bookmarks of their own.
		$this->login_as('Admin');

		self::assertSame([], $this->engine->get_user_menu($this->engine->get_user_id()));
	}

	public function test_menu_of_visitor_is_built(): void
	{
		$this->login_as('TestUser');

		$this->engine->set_menu(MENU_USER);

		$menu = $this->engine->get_menu();

		self::assertNotSame([], $menu, 'The menu of the visitor is empty.');
		self::assertIsArray($this->engine->get_menu_links());
		self::assertFalse($this->engine->get_menu_default(), 'The menu of the visitor is the default menu.');
	}

	public function test_menu_of_visitor_is_default_menu_when_visitor_has_no_bookmarks(): void
	{
		$this->login_as('Admin');

		$this->engine->set_menu(MENU_USER);

		self::assertTrue($this->engine->get_menu_default(), 'The menu of the visitor is not the default menu.');
	}

	public function test_bookmarks_of_visitor_are_removed_with_page(): void
	{
		$this->login_as('TestUser');

		self::assertCount(1, $this->engine->get_user_menu(2));

		self::assertTrue($this->engine->remove_menu_items('TestPage'), 'The bookmarks of the page were not removed.');

		self::assertSame([], $this->engine->get_user_menu(2));
	}

	public function test_bookmarks_of_cluster_of_page_are_removed_with_page(): void
	{
		$this->login_as('TestUser');

		$page_id = $this->page_id('TestPage/SubPage');

		$this->engine->db->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'menu (user_id, page_id, menu_title, menu_lang, menu_position) ' .
			'VALUES (2, ' . $page_id . ", 'The bookmark of the visitor', 'en', 1)"
		);

		self::assertTrue(
			$this->engine->remove_menu_items('TestPage', true),
			'The bookmarks of the cluster of the page were not removed.'
		);

		self::assertSame([], $this->engine->get_user_menu(2));
	}

	public function test_bookmarks_of_no_page_are_not_removed(): void
	{
		self::assertFalse($this->engine->remove_menu_items(''), 'The core removed the bookmarks of no page.');
	}

	public function test_trail_of_visitor_holds_page_that_they_visit(): void
	{
		$this->show_page('TestPage');

		$this->engine->set_user_trail();

		$trail = $this->engine->sess->user_trail;

		self::assertCount(1, $trail, 'The trail of the visitor is empty.');
		self::assertSame('TestPage', $trail[0][1]);
	}

	public function test_trail_of_visitor_holds_pages_that_they_visit(): void
	{
		$this->show_page('TestPage');
		$this->engine->set_user_trail();

		$this->show_page('TestPage/SubPage');
		$this->engine->set_user_trail();

		$trail = $this->engine->sess->user_trail;

		self::assertCount(2, $trail, 'The trail of the visitor does not hold the pages that the visitor has visited.');
		self::assertSame('TestPage/SubPage', $trail[1][1]);
	}

	public function test_trail_of_visitor_holds_no_page_twice(): void
	{
		$this->show_page('TestPage');
		$this->engine->set_user_trail();

		$this->show_page('TestPage/SubPage');
		$this->engine->set_user_trail();

		$this->show_page('TestPage');
		$this->engine->set_user_trail();

		$trail = $this->engine->sess->user_trail;

		self::assertCount(2, $trail, 'The trail of the visitor holds a page twice.');
		self::assertSame('TestPage', $trail[1][1]);
	}

	public function test_trail_of_visitor_is_built_when_it_is_empty(): void
	{
		$this->show_page('TestPage');

		// The trail of the visitor is there, but it is empty: the core
		// must build it again.
		$this->engine->sess->user_trail = [];

		$this->engine->set_user_trail();

		$trail = $this->engine->sess->user_trail;

		self::assertCount(1, $trail, 'The core did not build the trail of the visitor.');
		self::assertSame('TestPage', $trail[0][1]);
	}

	public function test_trail_of_visitor_is_written(): void
	{
		$this->show_page('TestPage');

		// The size of the trail is the size that the theme asks for.
		$trail = $this->engine->get_user_trail(false, ' > ', true, 5);

		self::assertStringContainsString('TestPage', $trail);
	}

	public function test_trail_of_visitor_is_written_without_title(): void
	{
		$this->show_page('TestPage');

		$trail = $this->engine->get_user_trail(true, ' > ', true, 5);

		self::assertStringContainsString('Test Page', $trail);
	}

	public function test_trail_of_a_visitor_that_has_visited_nothing_is_empty(): void
	{
		// The visitor has not visited a page: the trail of the visitor is
		// empty, the core does not end the request with a type error.
		self::assertSame('', $this->engine->get_user_trail(false, ' > ', true, 5));
	}

	public function test_menu_of_modes_is_written(): void
	{
		$menu = $this->engine->tab_menu(['One', 'Two'], 1);

		self::assertStringContainsString('<ul class="menu">', $menu);
		self::assertStringContainsString('<li class="active">', $menu);
		self::assertStringContainsString('<a href="', $menu);
	}

	public function test_menu_of_no_modes_is_empty(): void
	{
		self::assertFalse($this->engine->tab_menu([], 0), 'The menu of no modes is not empty.');
	}
}
