<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The tests of the header of the theme: the panels of the visitor follow
 * the settings of the visitor, the settings of the wiki when the visitor
 * has none of them.
 *
 * The panels are drawn by the server and they are children of the column of
 * the content: the style of the theme gives them their place, the script of
 * the browser never moves them.
 */
final class ThemeHeaderTest extends ActionTestCase
{
	use RunsThemes;

	public function test_panels_follow_settings_of_wiki_for_a_guest(): void
	{
		// the wiki enables the panels
		$this->engine->db->sticky_rails = 1;
		$this->engine->db->sticky_rail_mode = 2;
		$this->engine->db->sticky_toc_neighbours = 9;

		$output = $this->run_theme($this->engine, 'header');

		self::assertStringContainsString('ww-rails-inside', $output);
		self::assertStringContainsString('data-sticky-toc-neighbours="9"', $output);
	}

	public function test_panels_follow_settings_of_visitor(): void
	{
		$this->login_as('TestUser');
		$this->store_settings_of_visitor([
			'sticky_rails'			=> 1,
			'sticky_rail_mode'		=> 2,
			'sticky_tree'			=> 1,
			'sticky_toc'			=> 1,
			'sticky_toc_neighbours'	=> 7,
			'sticky_toc_comments'	=> 0,
		]);

		$output = $this->run_theme($this->engine, 'header');

		self::assertStringContainsString('ww-rails-inside', $output);
		self::assertStringContainsString('data-sticky-toc-neighbours="7"', $output);
		self::assertStringContainsString('data-sticky-toc-comments="0"', $output);
		self::assertStringContainsString('id="ww-sticky-tree"', $output);
		self::assertStringContainsString('js/components/sticky-toc.js', $output);

		// the theme loads the style and the script of the panels in one
		// place only
		self::assertSame(1, substr_count($output, 'css/sticky-rails.css'));
		self::assertSame(1, substr_count($output, 'js/components/sticky-toc.js'));
	}

	public function test_script_of_browser_reads_settings_of_table_of_contents(): void
	{
		$script = file_get_contents(self::source_directory() . '/js/components/sticky-toc.js');

		self::assertIsString($script);
		self::assertStringContainsString('stickyTocNeighbours', $script);
		self::assertStringContainsString('stickyTocMin', $script);
		self::assertStringContainsString('stickyTocComments', $script);
	}

	public function test_settings_of_visitor_win_over_settings_of_wiki(): void
	{
		// the wiki enables the panels, the visitor switches them off
		$this->engine->db->sticky_rails = 1;
		$this->engine->db->sticky_tree = 1;

		$this->login_as('TestUser');
		$this->store_settings_of_visitor([
			'sticky_rails'	=> 0,
			'sticky_tree'	=> 0,
		]);

		$output = $this->run_theme($this->engine, 'header');

		self::assertStringContainsString('class=""', $output);
		self::assertStringNotContainsString('id="ww-sticky-tree"', $output);
		self::assertStringNotContainsString('js/components/sticky-toc.js', $output);
	}

	public function test_tree_is_not_rendered_when_visitor_does_not_want_it(): void
	{
		$this->login_as('TestUser');
		$this->store_settings_of_visitor([
			'sticky_rails'	=> 1,
			'sticky_tree'	=> 0,
		]);

		$output = $this->run_theme($this->engine, 'header');

		self::assertStringContainsString('ww-rails-outside', $output);
		self::assertStringNotContainsString('id="ww-sticky-tree"', $output);
	}

	public function test_table_of_contents_is_not_loaded_when_visitor_does_not_want_it(): void
	{
		$this->login_as('TestUser');
		$this->store_settings_of_visitor([
			'sticky_rails'	=> 1,
			'sticky_toc'	=> 0,
		]);

		$output = $this->run_theme($this->engine, 'header');

		self::assertStringNotContainsString('js/components/sticky-toc.js', $output);
	}

	/*
	 * The place of the panels
	 */

	public function test_panels_are_children_of_column_of_content(): void
	{
		$this->engine->db->sticky_rails = 1;
		$this->engine->db->sticky_tree = 1;
		$this->engine->db->sticky_toc = 1;

		$output = $this->run_theme($this->engine, 'header');

		// the column of the content holds the panels: they are drawn inside
		// of it, they never lie over the text of the page
		$wrapper = strpos($output, '<div id="mainwrapper">');
		$tree = strpos($output, 'id="ww-sticky-tree"');
		$toc = strpos($output, 'id="ww-sticky-toc"');
		$main = strpos($output, '<main>');

		self::assertIsInt($wrapper);
		self::assertIsInt($tree);
		self::assertIsInt($toc);
		self::assertIsInt($main);

		self::assertGreaterThan($wrapper, $tree, 'The tree of the pages is not inside the column of the content.');
		self::assertGreaterThan($tree, $toc, 'The table of contents is not beside the tree of the pages.');
		self::assertGreaterThan($toc, $main, 'The table of contents is not before the content of the page.');
	}

	public function test_body_tells_style_which_panels_are_shown(): void
	{
		$this->engine->db->sticky_rails = 1;
		$this->engine->db->sticky_rail_mode = 2;
		$this->engine->db->sticky_tree = 1;
		$this->engine->db->sticky_toc = 1;

		$output = $this->run_theme($this->engine, 'header');

		self::assertStringContainsString('ww-rails-inside', $output);
		self::assertStringContainsString('ww-rails-tree', $output);
		self::assertStringContainsString('ww-rails-toc', $output);
	}

	public function test_body_does_not_tell_style_that_a_panel_is_not_shown(): void
	{
		$this->engine->db->sticky_rails = 1;
		$this->engine->db->sticky_rail_mode = 2;
		$this->engine->db->sticky_tree = 0;
		$this->engine->db->sticky_toc = 1;

		$output = $this->run_theme($this->engine, 'header');

		self::assertStringContainsString('ww-rails-toc', $output);
		self::assertStringNotContainsString('ww-rails-tree', $output);
	}

	public function test_table_of_contents_is_drawn_by_server(): void
	{
		$this->engine->db->sticky_rails = 1;
		$this->engine->db->sticky_toc = 1;

		$output = $this->run_theme($this->engine, 'header');

		// the panel and its table are in the answer of the server: the
		// visitor reads them without a script
		self::assertStringContainsString('id="ww-sticky-toc"', $output);
		self::assertStringContainsString('id="ww-sticky-toc-list"', $output);
		self::assertStringContainsString('First heading', $output);
	}

	public function test_script_of_browser_does_not_move_panel(): void
	{
		$script = file_get_contents(self::source_directory() . '/js/components/sticky-toc.js');

		self::assertIsString($script);

		// the script does not create a panel and does not move one: the
		// place of the panel is the business of the template
		self::assertStringNotContainsString('ensureShell', $script);
		self::assertStringNotContainsString('insertBefore', $script);
		self::assertStringNotContainsString('ww-layout-with-toc', $script);
	}

	public function test_style_of_inside_mode_places_panels_in_column_of_content(): void
	{
		$style = file_get_contents(self::source_directory() . '/theme/default/css/sticky-rails.css');

		self::assertIsString($style);

		// the column of the content is a grid: the panels are its columns,
		// the text of the page is its middle column, the header and the
		// footer enclose the panels
		self::assertStringContainsString('body.ww-rails-inside #mainwrapper', $style);
		self::assertStringContainsString('grid-template-areas', $style);
		self::assertStringContainsString('grid-area: tree', $style);
		self::assertStringContainsString('grid-area: toc', $style);
		self::assertStringContainsString('"header header header"', $style);
		self::assertStringContainsString('"tree   main   toc"', $style);
		self::assertStringContainsString('"footer footer footer"', $style);
	}

	public function test_style_of_outside_mode_keeps_panels_out_of_column_of_content(): void
	{
		$style = file_get_contents(self::source_directory() . '/theme/default/css/sticky-rails.css');

		self::assertIsString($style);

		// the panels float outside of the column of the content: the
		// column of the content keeps its place, it is not squeezed
		self::assertStringContainsString('body.ww-rails-outside #ww-sticky-tree', $style);
		self::assertStringContainsString('body.ww-rails-outside #ww-sticky-toc', $style);
		self::assertStringContainsString('position: fixed', $style);
		self::assertStringNotContainsString('body.ww-rails-outside #mainwrapper', $style);
	}

	public function test_style_hides_tree_on_a_small_screen(): void
	{
		$style = file_get_contents(self::source_directory() . '/theme/default/css/sticky-rails.css');

		self::assertIsString($style);

		// the room beside the column of the content is gone on a small
		// screen: the tree of the pages is not shown then
		self::assertStringContainsString('@media (max-width: 1459px)', $style);
		self::assertStringContainsString(
			'body.ww-rails-tree #ww-sticky-tree {' . "\n" . "\t" . "\t" . 'display: none;',
			$style
		);
	}

	public function test_table_of_contents_is_a_drawer_on_a_small_screen(): void
	{
		$style = file_get_contents(self::source_directory() . '/theme/default/css/sticky-toc.css');

		self::assertIsString($style);

		// the table of the contents lies at the bottom of the screen, the
		// button that opens it floats above the text of the page
		self::assertStringContainsString('@media (max-width: 1459px)', $style);
		self::assertStringContainsString('.ww-sticky-toc.is-open', $style);
		self::assertStringContainsString('.ww-sticky-toc-toggle', $style);
	}

	public function test_button_that_opens_table_is_drawn_by_server(): void
	{
		$this->engine->db->sticky_rails = 1;
		$this->engine->db->sticky_toc = 1;

		$output = $this->run_theme($this->engine, 'header');

		// the button is drawn by the server: the browser only binds it
		self::assertStringContainsString('id="ww-sticky-toc-toggle"', $output);
		self::assertStringContainsString('aria-controls="ww-sticky-toc"', $output);
		self::assertStringContainsString('title="Contents"', $output);
	}

	public function test_script_of_browser_opens_drawer_of_table(): void
	{
		$script = file_get_contents(self::source_directory() . '/js/components/sticky-toc.js');

		self::assertIsString($script);

		// the script opens the table at the bottom of the screen and
		// closes it when the visitor chooses a link
		self::assertStringContainsString('bindMobileToggle', $script);
		self::assertStringContainsString("classList.toggle('is-open')", $script);
	}

	public function test_style_hides_a_panel_without_an_entry(): void
	{
		$style = file_get_contents(self::source_directory() . '/theme/default/css/sticky-rails.css');

		self::assertIsString($style);

		// a panel without an entry takes no place in the layout: its column
		// of the grid collapses
		self::assertStringContainsString('.ww-sticky-rail.is-empty', $style);
		self::assertStringContainsString('display: none', $style);
	}

	public function test_width_of_panels_is_width_of_wiki(): void
	{
		// the width of the panels is a setting of the wiki: the style of the
		// theme reads it from the attribute of the body
		$this->engine->db->sticky_rail_width = 300;

		$output = $this->run_theme($this->engine, 'header');

		self::assertStringContainsString('--ww-rail-width: 300px', $output);
	}

	/*
	 * The color scheme of the page
	 */

	public function test_color_scheme_of_guest_is_scheme_of_wiki(): void
	{
		$this->engine->db->color_scheme = 2;

		$output = $this->run_theme($this->engine, 'header');

		self::assertStringContainsString('data-theme="dark"', $output);
	}

	public function test_color_scheme_of_visitor_is_their_own(): void
	{
		// the wiki asks for the dark scheme, the visitor asks for the light
		// one
		$this->engine->db->color_scheme = 2;

		$this->login_as('TestUser');
		$this->store_settings_of_visitor([
			'color_scheme'	=> 1,
		]);

		$output = $this->run_theme($this->engine, 'header');

		self::assertStringContainsString('data-theme="light"', $output);
	}

	/**
	 * Store the settings of the visitor of the request and read them again.
	 *
	 * @param array<string, int> $settings The settings of the visitor.
	 */
	private function store_settings_of_visitor(array $settings): void
	{
		$prefix = $this->database->table_prefix;
		$user_id = (int) $this->engine->sess->user_profile['user_id'];

		foreach ($settings as $key => $value)
		{
			$this->database->sql_query(
				'UPDATE ' . $prefix . 'user_setting SET ' . $key . ' = ' . (int) $value . ' ' .
				'WHERE user_id = ' . $user_id
			);
		}

		// the visitor reads their settings again
		$this->login_as('TestUser');
	}
}
