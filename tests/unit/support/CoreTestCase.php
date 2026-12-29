<?php

declare(strict_types=1);

/**
 * The harness of the tests of the core of the wiki.
 *
 * The core of the wiki (src/class/wacko.php) is a class of methods: the
 * handlers, the actions and the modules of the administration call them. The
 * tests of the core call the methods of the engine directly, against the
 * wiki of the fixture of Stage 9.
 *
 * The harness is the boundary of the wiki: the test gives the engine and the
 * visitor, it gets the rows of the wiki of the fixture back.
 */
abstract class CoreTestCase extends UnitTestCase
{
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
	protected CoreTestEngine $engine;

	/**
	 * The wiki of the test.
	 */
	private TestWiki $wiki;

	protected function setUp(): void
	{
		parent::setUp();

		// The core of the wiki reads the request of the visitor from the
		// superglobals of PHP. A test must not see the request of another
		// test.
		$_GET = [];
		$_POST = [];
		$_REQUEST = [];
		$_FILES = [];

		// The factory of the wiki builds the wiki of the test: the database,
		// the HTTP layer and the engine.
		$this->wiki = new TestWiki(CoreTestEngine::class);

		$this->database = $this->wiki->database;
		$this->http = $this->wiki->http;

		$this->engine = $this->wiki->engine;

		$this->engine->method = 'show';
		$this->engine->user_lang = 'en';
		$this->engine->page_lang = 'en';

		// The engine reads the message set of the language of the visitor.
		$this->engine->set_language('en', true);
	}

	protected function tearDown(): void
	{
		$_GET = [];
		$_POST = [];
		$_REQUEST = [];
		$_FILES = [];

		// The wiki of the test is gone: the next test gets a wiki of its own.
		$this->wiki->dispose();

		parent::tearDown();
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
				s.autocomplete, s.wikiedit_toolbar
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
	 * Show a page of the fixture wiki.
	 *
	 * The core reads the page of the request, the name of the page of the
	 * request and the categories of the page of the request.
	 *
	 * @param string $tag The name of the page.
	 */
	protected function show_page(string $tag): void
	{
		// The page of the request is the row of the core: the production
		// loads it with load_page(), the row holds the name of the user
		// that wrote the page and the name of its owner.
		$page = $this->engine->load_page($tag);

		self::assertNotNull($page, 'The fixture wiki has no page: ' . $tag);

		$this->engine->set_page($page);
		$this->engine->tag = $page['tag'];
		$this->engine->context = [1 => $page['tag']];
		$this->engine->current_context = 1;

		// The core collects the categories of the page that it shows, the
		// actions and the themes read them.
		$this->engine->set_page_settings();
	}

	/**
	 * Run a method of the core that sends the visitor away and return the
	 * address that the visitor is sent to.
	 *
	 * @param callable $action The method of the core that redirects.
	 *
	 * @return string The address of the redirect.
	 */
	protected function redirect_url(callable $action): string
	{
		try {
			$action();
		}
		catch (ActionRedirect $redirect) {
			return $redirect->getMessage();
		}

		self::fail('The core did not send the visitor anywhere.');
	}

	/**
	 * The row of a page of the fixture wiki.
	 *
	 * @param string $tag The name of the page.
	 *
	 * @return array<string, mixed>|null The row of the page or null.
	 */
	protected function page_row(string $tag): ?array
	{
		return $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q($tag) . ' ' .
			'LIMIT 1'
		);
	}

	/**
	 * The id of a page of the fixture wiki.
	 *
	 * @param string $tag The name of the page.
	 */
	protected function page_id(string $tag): int
	{
		$page = $this->page_row($tag);

		return (int) ($page['page_id'] ?? 0);
	}

	/**
	 * The number of the pages of the fixture wiki.
	 *
	 * @param string $tag The name of the cluster of the pages.
	 */
	protected function number_of_pages(string $tag = ''): int
	{
		$row = $this->database->load_single(
			'SELECT COUNT(page_id) AS n FROM ' . $this->database->table_prefix . 'page ' .
			($tag !== ''
				? 'WHERE tag = ' . $this->database->q($tag) . ' '
				: '')
		);

		return (int) ($row['n'] ?? 0);
	}

	/**
	 * The rows of the revisions of a page of the fixture wiki.
	 *
	 * @param int $page_id The id of the page.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	protected function revisions(int $page_id): array
	{
		return $this->database->load_all(
			'SELECT * FROM ' . $this->database->table_prefix . 'revision ' .
			'WHERE page_id = ' . $page_id . ' ' .
			'ORDER BY revision_id'
		);
	}

	/**
	 * The rows of the rights of access of a page of the fixture wiki.
	 *
	 * @param int $page_id The id of the page.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	protected function acls(int $page_id): array
	{
		return $this->database->load_all(
			'SELECT * FROM ' . $this->database->table_prefix . 'acl ' .
			'WHERE page_id = ' . $page_id . ' ' .
			'ORDER BY privilege'
		);
	}

	/**
	 * The rights of access of a page of the fixture wiki.
	 *
	 * @param string $tag The name of the page.
	 *
	 * @return array<string, string> The list of the users of every privilege.
	 */
	protected function rights_of(string $tag): array
	{
		$rights = [];

		foreach ($this->acls($this->page_id($tag)) as $acl) {
			$rights[$acl['privilege']] = $acl['list'];
		}

		return $rights;
	}

	/**
	 * The rows of the log of the fixture wiki.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	protected function log(): array
	{
		return $this->database->load_all(
			'SELECT * FROM ' . $this->database->table_prefix . 'log ' .
			'ORDER BY log_id'
		);
	}

	/**
	 * Let the wiki send its mails.
	 *
	 * The fixture of the wiki has the mail of the wiki switched off: the
	 * tests of the notifications switch it on.
	 */
	protected function enable_mails(): void
	{
		$this->engine->db->enable_email = 1;
		$this->engine->db->enable_email_notification = 1;

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user_setting SET send_watchmail = 1'
		);
	}

	/**
	 * The row of a user of the fixture wiki.
	 *
	 * @param string $name The name of the user.
	 *
	 * @return array<string, mixed>
	 */
	protected function user(string $name): array
	{
		$user = $this->database->load_single(
			'SELECT u.*, s.user_lang ' .
			'FROM ' . $this->database->table_prefix . 'user u ' .
			'LEFT JOIN ' . $this->database->table_prefix . 'user_setting s ON (s.user_id = u.user_id) ' .
			'WHERE u.user_name = ' . $this->database->q($name) . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($user, 'The fixture wiki has no user: ' . $name);

		return $user;
	}
}
