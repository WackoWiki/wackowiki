<?php

declare(strict_types=1);

/**
 * The harness of the tests of the actions.
 *
 * An action of the wiki is a procedural script: it reads the request, asks
 * the engine and writes the answer. The harness runs the action against the
 * fixture wiki and hands the answer to the test.
 *
 * The harness is the boundary of the request: the test gives the action and
 * its parameters, it gets the body of the answer, the redirects that the
 * action asked for and the status of the answer.
 */
abstract class ActionTestCase extends UnitTestCase
{
	use RunsActions;

	/**
	 * The database of the fixture wiki.
	 */
	protected fixture_database $database;

	/**
	 * The HTTP layer of the fixture wiki.
	 */
	protected unit_test_http $http;

	/**
	 * The engine of the fixture wiki.
	 */
	protected Wacko $engine;

	protected function setUp(): void
	{
		parent::setUp();

		// The actions read the request of the visitor from the superglobals
		// of PHP. A test must not see the request of another test.
		$_GET = [];
		$_POST = [];
		$_REQUEST = [];

		$this->database = new fixture_database();
		$this->http = new unit_test_http();

		$this->engine = new Wacko($this->database, $this->http);

		$this->engine->method = 'show';
		$this->engine->user_lang = 'en';
		$this->engine->page_lang = 'en';

		// The engine reads the message set of the language of the visitor.
		$this->engine->set_language('en', true);

		$this->show_page('TestPage');
	}

	protected function tearDown(): void
	{
		$_GET = [];
		$_POST = [];
		$_REQUEST = [];

		parent::tearDown();
	}

	/**
	 * Show a page of the fixture wiki.
	 *
	 * @param string $tag The name of the page.
	 */
	protected function show_page(string $tag): void
	{
		$prefix = $this->database->table_prefix;

		$page = $this->database->load_single(
			'SELECT p.*, u.user_name, o.user_name AS owner_name ' .
			'FROM ' . $prefix . 'page p ' .
				'LEFT JOIN ' . $prefix . 'user o ON (p.owner_id = o.user_id) ' .
				'LEFT JOIN ' . $prefix . 'user u ON (p.user_id = u.user_id) ' .
			'WHERE p.tag = ' . $this->database->q($tag) . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($page, 'The fixture wiki has no page: ' . $tag);

		$this->engine->page = $page;
		$this->engine->tag = $page['tag'];
		$this->engine->context = [1 => $page['tag']];
		$this->engine->current_context = 1;

		// The engine collects the categories of the page that it shows,
		// the actions read them.
		foreach ($this->engine->load_categories((int) $page['page_id']) as $category) {
			$this->engine->categories[OBJECT_PAGE][$category['category_id']] = $category['category'];
		}
	}

	/**
	 * Log a user into the wiki.
	 *
	 * @param string $name The name of the user.
	 */
	protected function login_as(string $name): void
	{
		$user = $this->database->load_single(
			'SELECT u.*, s.theme, s.user_lang, s.list_count, s.menu_items, s.show_comments,
				s.show_spaces, s.numerate_links, s.diff_mode, s.color_scheme, s.timezone,
				s.date_preference, s.sorting_comments, s.comments_offset, s.hide_lastsession,
				s.validate_ip, s.dont_redirect, s.send_watchmail, s.show_files, s.allow_intercom,
				s.allow_massemail, s.doubleclick_edit, s.editor_height, s.autosave_draft,
				s.syntax_highlighting, s.live_preview, s.zenmode, s.widescreen_mode, s.noid_pubs,
				s.session_length, s.notify_minor_edit, s.notify_page, s.notify_comment,
				s.sticky_rails, s.sticky_rail_mode, s.sticky_toc, s.sticky_tree,
				s.sticky_toc_neighbours, s.sticky_toc_comments, s.sticky_tree_parent,
				s.sticky_tree_siblings, s.sticky_tree_children, s.sticky_tree_ancestors
			FROM ' . $this->database->table_prefix . 'user u
			LEFT JOIN ' . $this->database->table_prefix . 'user_setting s ON (s.user_id = u.user_id)
			WHERE u.user_name = ' . $this->database->q($name) . '
			LIMIT 1'
		);

		self::assertNotNull($user, 'The fixture wiki has no user: ' . $name);

		$this->engine->sess->user_profile = $user;
		$this->engine->user_lang = $user['user_lang'] ?: 'en';
	}

	/**
	 * Run an action and return the body of its answer.
	 *
	 * The parameters of the action are the parameters of the request: the
	 * action reads them as variables of their own name and as the query of
	 * the request.
	 *
	 * @param string               $action The name of the action.
	 * @param array<string, mixed> $params The parameters of the action.
	 */
	protected function request(string $action, array $params = []): string
	{
		$_GET = $params;
		$_REQUEST = $params;

		return $this->run_action($this->engine, $action, $params);
	}

	/**
	 * Run an action with a request of its own and return the body of its
	 * answer.
	 *
	 * @param string               $action The name of the action.
	 * @param array<string, mixed> $params The parameters of the request.
	 */
	protected function post(string $action, array $params = []): string
	{
		$_GET = [];
		$_POST = $params;
		$_REQUEST = $params;

		return $this->run_action($this->engine, $action, $params);
	}

	/**
	 * The redirects that the last action asked for.
	 */
	protected function redirects(): array
	{
		return $this->http->redirects;
	}

	/**
	 * The addresses that the last action asked the visitor to go to.
	 *
	 * @return array<int, string>
	 */
	protected function redirect_urls(): array
	{
		return array_column($this->http->redirects, 'url');
	}

	/**
	 * The messages that the last action left for the visitor.
	 *
	 * @return array<int, array{0: string, 1: string}>
	 */
	protected function messages(): array
	{
		return $this->engine->sess->sticky_messages;
	}
}
