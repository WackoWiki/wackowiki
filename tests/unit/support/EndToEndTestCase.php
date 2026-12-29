<?php

declare(strict_types=1);

/**
 * The harness of the tests of the end-to-end path.
 *
 * The tests of the other stages reach one layer of the wiki at a time: the
 * core, an action, a handler. The test of this stage walks through the wiki
 * as a visitor does: it registers, it logs in, it writes a page, it comments
 * on it, it renames it and it removes it again.
 *
 * The harness is the browser of the test: it holds the request of the
 * visitor (`$_GET`, `$_POST`, `$_REQUEST`), it hands the request to the
 * engine and it keeps the answer (the body of the page, the redirects, the
 * messages and the status).
 *
 * The engine of the harness prepares every request the way the production
 * does: it loads the page of the request, it sets the page, the menu, the
 * settings and the watch of the visitor. The test does not repeat the work
 * of the production: it asks the wiki and it looks at the answer.
 */
abstract class EndToEndTestCase extends UnitTestCase
{
	use RunsActions;
	use RunsHandlers;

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

	/**
	 * The wiki of the test.
	 */
	private TestWiki $wiki;

	protected function setUp(): void
	{
		parent::setUp();

		// The wiki reads the request of the visitor from the superglobals of
		// PHP. A test must not see the request of another test.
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
	 * Visit a page of the wiki.
	 *
	 * @param string               $page  The name of the page.
	 * @param string               $method The method of the page.
	 * @param array<string, mixed> $query The parameters of the query.
	 */
	protected function visit(string $page, string $method = 'show', array $query = []): string
	{
		$_GET = $query;
		$_REQUEST = $query;
		$_POST = [];

		return $this->answer($page, $method);
	}

	/**
	 * Send a form to a page of the wiki.
	 *
	 * @param string               $page   The name of the page.
	 * @param string               $method The method of the page.
	 * @param array<string, mixed> $form   The fields of the form.
	 */
	protected function submit(string $page, string $method, array $form = []): string
	{
		$_GET = [];
		$_POST = $form;
		$_REQUEST = $form;

		return $this->answer($page, $method);
	}

	/**
	 * Run an action of the wiki.
	 *
	 * @param string               $action The name of the action.
	 * @param array<string, mixed> $query  The parameters of the query.
	 */
	protected function action(string $action, array $query = []): string
	{
		$_GET = $query;
		$_REQUEST = $query;
		$_POST = [];

		$this->engine->validate_post_token();

		return $this->run_action($this->engine, $action, $query);
	}

	/**
	 * Send a form to an action of the wiki.
	 *
	 * @param string               $action The name of the action.
	 * @param array<string, mixed> $form   The fields of the form.
	 */
	protected function post_action(string $action, array $form = []): string
	{
		$_GET = [];
		$_POST = $form;
		$_REQUEST = $form;

		$this->engine->validate_post_token();

		return $this->run_action($this->engine, $action, $form);
	}

	/**
	 * Answer a request of a page of the wiki.
	 *
	 * The engine prepares the request the way the production does: it loads
	 * the page of the request, it sets the page, the menu, the settings and
	 * the watch of the visitor.
	 *
	 * @param string $page   The name of the page.
	 * @param string $method The method of the page.
	 */
	private function answer(string $page, string $method): string
	{
		// The production checks the token of the form before it does
		// anything else: a form without a valid token is not processed.
		$this->engine->validate_post_token($page);

		$row = $this->engine->get_page($page, $method);

		$this->engine->set_page($row);
		$this->engine->set_menu();
		$this->engine->set_page_settings();

		// The engine reads the watch of the visitor when it loads the page.
		$user = $this->engine->get_user();

		if ($user && isset($this->engine->page['page_id'])) {
			$this->engine->watch = $this->engine->is_watched(
				(int) $user['user_id'],
				(int) $this->engine->page['page_id']
			);
		}

		$this->engine->is_watched = (bool) ($this->engine->watch['watch_id'] ?? false);

		return $this->run_handler($this->engine, $this->engine->method);
	}

	/**
	 * Log a user into the wiki.
	 *
	 * The test uses it when the flow of the wiki needs another visitor than
	 * the one that the flow has registered: the administrator of the wiki
	 * restores the page that the visitor has removed.
	 *
	 * @param string $name The name of the user.
	 */
	protected function login_as(string $name): void
	{
		$user = $this->engine->load_user($name);

		self::assertNotNull($user, 'The fixture wiki has no user: ' . $name);

		$this->engine->sess->user_profile = $user;

		// The core remembers whether the visitor is an administrator: the
		// answer belongs to the visitor that has just logged in.
		$this->engine->sess->admin_it_is = null;

		$this->engine->user_lang = $user['user_lang'] ?: 'en';
	}

	/**
	 * The fields of a form of an answer.
	 *
	 * The test reads the form of the answer of the wiki and sends it back
	 * with the fields that it fills in: the visitor of the wiki does the
	 * same. The hidden fields of the form (the token of the form among them)
	 * are part of the answer of the form.
	 *
	 * @param string $html The body of the answer.
	 * @param string $name The name of the form.
	 *
	 * @return array<string, string> The fields of the form.
	 */
	protected function form_fields(string $html, string $name): array
	{
		$fields = [];

		if (!preg_match(
			'#<form\b[^>]*\bname="' . preg_quote($name, '#') . '"[^>]*>(.*?)</form>#si',
			$html,
			$match
		)) {
			return [];
		}

		$form = $match[1];

		// The fields of the form that the browser sends.
		if (preg_match_all('#<input\b[^>]*>#i', $form, $inputs)) {
			foreach ($inputs[0] as $input) {
				if (!preg_match('#\bname="([^"]+)"#i', $input, $name_match)) {
					continue;
				}

				$type = preg_match('#\btype="([^"]+)"#i', $input, $type_match)
					? mb_strtolower($type_match[1])
					: 'text';

				if (in_array($type, ['submit', 'button', 'reset', 'file', 'image'], true)) {
					continue;
				}

				if (in_array($type, ['checkbox', 'radio'], true)
					&& !preg_match('#\bchecked\b#i', $input)
				) {
					// The browser does not send the field that is not checked.
					continue;
				}

				$value = preg_match('#\bvalue="([^"]*)"#i', $input, $value_match)
					? $value_match[1]
					: '';

				$fields[$name_match[1]] = html_entity_decode($value, ENT_QUOTES);
			}
		}

		// The text of the textareas.
		if (preg_match_all(
			'#<textarea\b[^>]*\bname="([^"]+)"[^>]*>(.*?)</textarea>#si',
			$form,
			$textareas,
			PREG_SET_ORDER
		)) {
			foreach ($textareas as $textarea) {
				$fields[$textarea[1]] = html_entity_decode($textarea[2], ENT_QUOTES);
			}
		}

		// The choice of the lists: the option that is selected, the first
		// one when the list has no selected option.
		if (preg_match_all(
			'#<select\b[^>]*\bname="([^"]+)"[^>]*>(.*?)</select>#si',
			$form,
			$selects,
			PREG_SET_ORDER
		)) {
			foreach ($selects as $select) {
				$options = [];

				if (preg_match_all(
					'#<option\b([^>]*)>(.*?)</option>#si',
					$select[2],
					$choices,
					PREG_SET_ORDER
				)) {
					foreach ($choices as $choice) {
						$options[] = [
							'value'		=> preg_match('#\bvalue="([^"]*)"#i', $choice[1], $value_match)
								? html_entity_decode($value_match[1], ENT_QUOTES)
								: html_entity_decode(trim(strip_tags($choice[2])), ENT_QUOTES),
							'selected'	=> (bool) preg_match('#\bselected\b#i', $choice[1]),
						];
					}
				}

				foreach ($options as $option) {
					if ($option['selected']) {
						$fields[$select[1]] = $option['value'];

						break;
					}
				}

				if (!isset($fields[$select[1]]) && $options) {
					$fields[$select[1]] = $options[0]['value'];
				}
			}
		}

		return $fields;
	}

	/**
	 * The redirects that the last request asked for.
	 */
	protected function redirects(): array
	{
		return $this->http->redirects;
	}

	/**
	 * The addresses that the last request asked the visitor to go to.
	 *
	 * @return array<int, string>
	 */
	protected function redirect_urls(): array
	{
		return array_column($this->http->redirects, 'url');
	}

	/**
	 * The messages that the last request left for the visitor.
	 *
	 * @return array<int, array{0: string, 1: string}>
	 */
	protected function messages(): array
	{
		return $this->engine->sess->sticky_messages;
	}

	/**
	 * The row of a page of the wiki.
	 *
	 * @param string $tag The name of the page.
	 *
	 * @return array<string, mixed>|null The row of the page or null.
	 */
	protected function page_row(string $tag): ?array
	{
		$prefix = $this->database->table_prefix;

		return $this->database->load_single(
			'SELECT p.*, u.user_name, o.user_name AS owner_name ' .
			'FROM ' . $prefix . 'page p ' .
				'LEFT JOIN ' . $prefix . 'user o ON (p.owner_id = o.user_id) ' .
				'LEFT JOIN ' . $prefix . 'user u ON (p.user_id = u.user_id) ' .
			'WHERE p.tag = ' . $this->database->q($tag) . ' ' .
			'LIMIT 1'
		);
	}

	/**
	 * The id of a page of the wiki.
	 *
	 * @param string $tag The name of the page.
	 */
	protected function page_id(string $tag): int
	{
		return (int) ($this->page_row($tag)['page_id'] ?? 0);
	}
}
