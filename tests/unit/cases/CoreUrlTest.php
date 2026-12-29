<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the addresses of the links.
 *
 * The address of a link is the way the visitor walks from one page to
 * another: if one address is wrong, every page of the wiki is wrong. The
 * core builds the address of a link out of the name of the page, out of the
 * method of the page and out of the parameters of the page — the core must
 * not lose any of them, and it must not tell the visitor more than the
 * visitor may see.
 */
final class CoreUrlTest extends CoreTestCase
{
	/**
	 * The ampersand of the addresses of the links: the core escapes it for
	 * the HTML.
	 */
	private const AMP = "\x26amp;";

	/*
	 * The address of a page
	 */

	public function test_address_of_a_page_holds_name_of_page(): void
	{
		$this->show_page('TestPage');

		self::assertSame('/?page=TestPage', $this->engine->href('', 'TestPage'));
	}

	public function test_address_of_a_page_holds_method_of_page(): void
	{
		$this->show_page('TestPage');

		self::assertSame('/?page=TestPage/_edit', $this->engine->href('edit', 'TestPage'));
	}

	public function test_address_of_a_page_holds_parameters_of_page(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			'/?page=TestPage' . self::AMP . 'a=1',
			$this->engine->href('', 'TestPage', ['a' => 1])
		);
	}

	public function test_parameters_of_address_of_a_page_are_encoded(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			'/?page=TestPage' . self::AMP . 'q=x%20y',
			$this->engine->href('', 'TestPage', ['q' => 'x y'])
		);
	}

	public function test_anchor_of_address_of_a_page_is_kept(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			'/?page=TestPage#anchor',
			$this->engine->href('', 'TestPage', ['#' => 'anchor'])
		);
	}

	public function test_absolute_address_of_a_page_holds_address_of_wiki(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			'https://example.test/?page=TestPage',
			$this->engine->href('', 'TestPage', [], false, '', true, true, true)
		);
	}

	public function test_address_of_a_page_in_rewrite_mode_holds_name_of_page(): void
	{
		$this->show_page('TestPage');
		$this->database->rewrite_mode = 1;

		self::assertSame('/TestPage', $this->engine->href('', 'TestPage'));
	}

	public function test_address_of_a_page_in_rewrite_mode_holds_parameters_of_page(): void
	{
		$this->show_page('TestPage');
		$this->database->rewrite_mode = 1;

		self::assertSame('/TestPage?a=1', $this->engine->href('', 'TestPage', ['a' => 1]));
	}

	public function test_address_of_editor_of_a_new_page_asks_for_creation_of_page(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			'/?page=TestPage/_edit' . self::AMP . 'add=1',
			$this->engine->href('edit', 'TestPage', '', true)
		);
	}

	public function test_address_of_page_of_request_is_address_of_request(): void
	{
		$this->show_page('TestPage');

		self::assertSame('/?page=TestPage', $this->engine->href());
	}

	public function test_address_outside_of_a_page_of_request_names_no_page(): void
	{
		// The menu of the wiki and the actions build their addresses outside
		// of a page of the request: there is no page then.
		$this->engine->page = [];
		$this->engine->tag = '';

		self::assertSame('/?page=', $this->engine->href());
	}

	public function test_address_of_admin_panel_holds_module_of_panel(): void
	{
		$this->database->ap_mode = 1;
		$this->engine->module = 'admin.php';

		self::assertSame('/?page=admin.php' . self::AMP . 'mode=admin.php', $this->engine->href());
	}

	/*
	 * The name of a page in the address
	 */

	public function test_name_of_page_in_address_is_name_of_page(): void
	{
		$this->show_page('TestPage');

		self::assertSame('TestPage', $this->engine->mini_href('', 'TestPage'));
	}

	public function test_name_of_page_in_address_holds_method_of_page(): void
	{
		$this->show_page('TestPage');

		self::assertSame('TestPage/_edit', $this->engine->mini_href('edit', 'TestPage'));
	}

	public function test_name_of_page_in_address_is_name_of_page_of_request(): void
	{
		$this->show_page('TestPage');

		self::assertSame('TestPage', $this->engine->mini_href());
	}

	public function test_name_of_page_in_address_outside_of_a_page_of_request_is_empty(): void
	{
		$this->engine->page = [];
		$this->engine->tag = '';

		self::assertSame('', $this->engine->mini_href());
	}

	/*
	 * The underscores of the addresses
	 */

	public function test_underscores_of_wiki_are_in_address(): void
	{
		$this->show_page('TestPage');
		$this->database->urls_underscores = 1;

		self::assertSame('Test_Page', $this->engine->underscore_url('TestPage'));
	}

	public function test_underscores_of_wiki_are_in_address_of_every_page_of_a_cluster(): void
	{
		$this->show_page('TestPage');
		$this->database->urls_underscores = 1;

		self::assertSame('Test_Page/Sub_Page', $this->engine->underscore_url('TestPage/SubPage'));
	}

	public function test_underscores_of_wiki_are_not_in_address_when_wiki_does_not_want_them(): void
	{
		$this->show_page('TestPage');

		self::assertSame('TestPage', $this->engine->underscore_url('TestPage'));
	}

	public function test_address_without_a_name_does_not_warn(): void
	{
		// The core may work outside of a page of the request: there is no
		// name of the page then.
		$this->engine->page = [];
		$this->engine->tag = '';
		$this->database->urls_underscores = 1;

		self::assertSame('', $this->engine->underscore_url(null));
		self::assertSame('/?page=', $this->engine->href());
	}

	/*
	 * The names of the pages of the links
	 */

	public function test_name_of_an_absolute_link_is_name_of_page(): void
	{
		$this->show_page('TestPage/SubPage');

		self::assertSame('TestPage', $this->engine->unwrap_link('/TestPage'));
	}

	public function test_name_of_a_relative_link_is_resolved_in_cluster_of_page(): void
	{
		$this->show_page('TestPage/SubPage');

		self::assertSame('TestPage/SubPage', $this->engine->unwrap_link('SubPage'));
	}

	public function test_name_of_a_link_to_parent_leaves_cluster(): void
	{
		$this->show_page('TestPage/SubPage');

		self::assertSame('TestPage', $this->engine->unwrap_link('../TestPage'));
	}

	public function test_name_of_a_link_to_a_child_of_page(): void
	{
		$this->show_page('TestPage/SubPage');

		self::assertSame('TestPage/SubPage/Child', $this->engine->unwrap_link('!/Child'));
	}

	public function test_name_of_a_link_to_page_of_request(): void
	{
		$this->show_page('TestPage/SubPage');

		self::assertSame('TestPage/SubPage', $this->engine->unwrap_link('!'));
	}

	public function test_name_of_a_link_to_root_of_wiki_is_empty(): void
	{
		$this->show_page('TestPage');

		self::assertSame('', $this->engine->unwrap_link('/'));
	}

	public function test_name_of_a_relative_link_to_root_of_wiki_is_resolved(): void
	{
		// The link "./page" names a page of the root of the wiki, like the
		// link "/page": the core must know the name of the page.
		$this->show_page('TestPage/SubPage');

		self::assertSame('TestPage', $this->engine->unwrap_link('./TestPage'));
	}

	public function test_name_of_a_relative_link_to_root_of_wiki_is_tracked(): void
	{
		// The name of the page of the link table must be a name that a page
		// of the wiki may have.
		$this->show_page('TestPage/SubPage');
		$this->engine->linktable = [];
		$this->engine->start_link_tracking();

		$this->engine->pre_link('./TestPage', 'Test Page');

		self::assertSame(
			[LINK_PAGE => ['TestPage' => 'TestPage']],
			$this->engine->linktable
		);
	}

	/*
	 * The handlers of the pages of the links
	 */

	public function test_handler_of_name_of_a_page_is_found(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			['tag' => 'TestPage', 'handler' => 'edit', 'extra' => ''],
			$this->engine->parse_page_handler('TestPage/_edit')
		);
	}

	public function test_name_of_a_page_without_a_handler_has_no_handler(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			['tag' => 'TestPage', 'handler' => null, 'extra' => ''],
			$this->engine->parse_page_handler('TestPage')
		);
	}

	/*
	 * The helpers of the links
	 */

	public function test_media_parameters_of_a_file_are_parsed(): void
	{
		$this->show_page('TestPage');

		$parameters = $this->engine->parse_media_param('photo.png?200x100&caption&right');

		self::assertSame('photo.png', $parameters['src']);
		self::assertSame('200', $parameters['width']);
		self::assertSame('100', $parameters['height']);
		self::assertSame('right', $parameters['align']);
		self::assertSame('caption', $parameters['caption']);
		self::assertNull($parameters['clear']);
		self::assertSame('meta', $parameters['linking']);
	}

	public function test_image_parameters_of_a_link_are_parsed(): void
	{
		$this->show_page('TestPage');

		[$text, $scale, $class] = $this->engine->parse_img_param('label width=100 height=50 align=center');

		self::assertSame('label', $text);
		self::assertStringContainsString('width: 100px', $scale);
		self::assertStringContainsString('height: 50px', $scale);
		self::assertSame('media-center', $class);
	}

	public function test_spaces_of_a_wiki_word_are_added(): void
	{
		$this->show_page('TestPage');

		self::assertSame('Wiki' . NBSP . 'Word', $this->engine->add_spaces('WikiWord'));
	}

	public function test_address_of_wiki_of_an_interwiki_is_found(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			'https://en.wikipedia.org/wiki/Wiki',
			$this->engine->get_inter_wiki_url('wikipedia', 'Wiki')
		);
	}

	public function test_address_of_an_unknown_wiki_is_empty(): void
	{
		$this->show_page('TestPage');

		self::assertNull($this->engine->get_inter_wiki_url('nosuchwiki', 'Wiki'));
	}

	public function test_link_to_profile_of_a_user_points_to_profile(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			'<a href="/?page=Users' . self::AMP . 'profile=TestUser" class="user-link"><span class="icon"></span>TestUser</a>',
			$this->engine->user_link('TestUser')
		);
	}

	public function test_link_to_guest_is_no_link(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			'<span class="user-link"><span class="icon"></span>Guest</span>',
			$this->engine->user_link('')
		);
	}

	public function test_link_to_profile_of_a_group_points_to_profile(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			'<a href="/?page=Groups' . self::AMP . 'profile=Users" class="group-link"><span class="icon"></span>Users</a>',
			$this->engine->group_link('Users')
		);
	}

	public function test_link_to_no_group_is_no_link(): void
	{
		$this->show_page('TestPage');

		self::assertFalse($this->engine->group_link(''));
	}

	/*
	 * The media of the links
	 */

	public function test_media_link_of_an_image(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->image_link('/src.png', 'media-default', null, 'The title', 'The alt');

		self::assertStringContainsString('<img src="/src.png"', $link);
		self::assertStringContainsString('title="The title"', $link);
		self::assertStringContainsString('alt="The alt"', $link);
	}

	public function test_media_link_of_an_audio_file(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->audio_link('/sound.mp3', 'media-default', null, 'The title');

		self::assertStringContainsString('<audio src="/sound.mp3"', $link);
		self::assertStringContainsString('title="The title"', $link);
	}

	public function test_media_link_of_a_video_file(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->video_link('/movie.mp4', 'media-default', null, 'The title');

		self::assertStringContainsString('<video src="/movie.mp4"', $link);
		self::assertStringContainsString('title="The title"', $link);
	}

	public function test_caption_of_a_media_link_is_in_a_figure(): void
	{
		$this->show_page('TestPage');

		$figure = $this->engine->add_caption('<img>', 'The caption', 'media-default');

		self::assertStringContainsString('<figure class="caption media-default">', $figure);
		self::assertStringContainsString('<figcaption>The caption</figcaption>', $figure);
	}

	public function test_address_of_file_of_a_page_is_address_of_handler_of_file(): void
	{
		$this->show_page('TestPage');

		$file = $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'file ' .
			'WHERE file_id = 1 ' .
			'LIMIT 1'
		);

		$parameters = $this->engine->parse_media_param('photo.png');

		self::assertSame(
			'/?page=TestPage/_file' . self::AMP . 'get=photo.png',
			$this->engine->media_src($file, $parameters, 'TestPage', false)
		);
	}
}
