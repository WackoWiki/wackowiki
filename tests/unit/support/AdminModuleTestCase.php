<?php

declare(strict_types=1);

/**
 * The harness of the tests of the modules of the administration panel.
 *
 * A module of the administration panel is a procedural script: it declares
 * the function `admin_<mode>()` and the wiki calls it with the engine of
 * the wiki. The harness runs the module against the fixture wiki and hands
 * the screen of the module, the redirects and the messages of the administrator
 * to the test.
 *
 * The harness is the boundary of the request: the test gives the module and
 * its parameters, it gets the body of the answer, the redirects that the
 * module asked for and the status of the answer.
 */
abstract class AdminModuleTestCase extends UnitTestCase
{
	use RunsAdminModules;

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
	protected AdminTestEngine $engine;

	/**
	 * The values of the environment of the request before the test.
	 *
	 * @var array<string, mixed>
	 */
	private array $server = [];

	protected function setUp(): void
	{
		parent::setUp();

		// The modules read the request of the administrator from the
		// superglobals of PHP. A test must not see the request of another
		// test.
		$_GET = [];
		$_POST = [];
		$_REQUEST = [];
		$_FILES = [];

		// The panel of the administration shows what the server of the
		// wiki says about itself: the tests stand in for the server.
		$this->server = $_SERVER;

		$_SERVER['REQUEST_URI'] = '/admin.php';
		$_SERVER['REQUEST_METHOD'] = 'GET';
		$_SERVER['SERVER_PORT'] = '443';
		$_SERVER['SERVER_NAME'] = 'example.test';
		$_SERVER['SERVER_SOFTWARE'] = 'the-server-of-the-test';
		$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
		$_SERVER['REMOTE_ADDR'] = '192.0.2.1';

		$this->database = new fixture_database();
		$this->http = new unit_test_http();

		$this->engine = new AdminTestEngine($this->database, $this->http);

		$this->engine->method = 'show';
		$this->engine->user_lang = 'en';
		$this->engine->page_lang = 'en';

		// The panel of the administration has a message set of its own: the
		// engine reads it when the wiki runs in the mode of the panel.
		$this->database->ap_mode = 1;

		// The message set of the panel is read with a relative path: the
		// engine needs the directory of the sources as the working
		// directory.
		$directory = self::source_directory();
		$current = getcwd();

		if ($current === false)
		{
			throw new RuntimeException('Unable to read the working directory.');
		}

		chdir($directory);

		try {
			$this->engine->set_language('en', true);
		}
		finally {
			chdir($current);
		}

		// The session of the administrator: the panel refuses a visitor
		// without it.
		$this->engine->sess->ap_created = time();
		$this->engine->sess->ap_last_activity = time();

		// The file of the attachment of the fixture is on the disk of the
		// wiki: the modules that compare the files of the wiki with the
		// table of the files must see it.
		$this->write_attachment('@2@photo.png', 'The photo of the test.');

		$this->login_as('Admin');
	}

	/**
	 * Write a file of the wiki into the directory of the attachments.
	 *
	 * @param string $name    The name of the file.
	 * @param string $content The content of the file.
	 *
	 * @return string The path of the file.
	 */
	protected function write_attachment(string $name, string $content): string
	{
		$path = UPLOAD_LOCAL_DIR . '/' . $name;

		file_put_contents($path, $content);

		return $path;
	}

	protected function tearDown(): void
	{
		$_GET = [];
		$_POST = [];
		$_REQUEST = [];
		$_FILES = [];

		$_SERVER = $this->server;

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
			s.session_length, s.notify_minor_edit, s.notify_page, s.notify_comment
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
	 * Run a module of the administration panel with a request of its own and
	 * return the screen of it.
	 *
	 * @param string               $module The name of the module.
	 * @param array<string, mixed> $params The parameters of the query.
	 */
	protected function request(string $module, array $params = []): string
	{
		return $this->run_module($this->engine, $module, $params);
	}

	/**
	 * Run a module of the administration panel with a form and return the
	 * screen of it.
	 *
	 * @param string               $module The name of the module.
	 * @param array<string, mixed> $params The parameters of the form.
	 * @param array<string, mixed> $get    The parameters of the query.
	 */
	protected function post(string $module, array $params = [], array $get = []): string
	{
		return $this->run_module($this->engine, $module, $get, $params);
	}

	/**
	 * The redirects that the last module asked for.
	 */
	protected function redirects(): array
	{
		return $this->http->redirects;
	}

	/**
	 * The addresses that the last module asked the administrator to go to.
	 *
	 * @return array<int, string>
	 */
	protected function redirect_urls(): array
	{
		return array_column($this->http->redirects, 'url');
	}

	/**
	 * The messages that the last module left for the administrator.
	 *
	 * @return array<int, array{0: string, 1: string}>
	 */
	protected function messages(): array
	{
		return $this->engine->sess->sticky_messages;
	}

	/**
	 * The values of the form with the given name in the answer of a module.
	 *
	 * The administrator fills the form of the screen and sends it back: the
	 * test reads the values of the screen the same way, so the test and the
	 * administrator send the same form.
	 *
	 * @param string               $html  The answer of the module.
	 * @param string               $name  The name of the form.
	 * @param array<string, mixed> $changes The values that the test changes.
	 *
	 * @return array<string, mixed>
	 */
	protected function form_values(string $html, string $name, array $changes = []): array
	{
		$values = [];

		if (!preg_match('#<form\b[^>]*\bname="' . preg_quote($name, '#') . '"[^>]*>(.*?)</form>#s', $html, $matches))
		{
			throw new RuntimeException('The form is not there: ' . $name);
		}

		$body = $matches[1];

		// The fields of the form: the boxes and the fields of text.
		preg_match_all('#<input\b[^>]*>#i', $body, $inputs);

		foreach ($inputs[0] as $input)
		{
			$field = $this->attributes_of($input);

			if (!isset($field['name']))
			{
				continue;
			}

			$type = strtolower($field['type'] ?? 'text');

			// A box that is not ticked sends nothing.
			if (($type === 'checkbox' || $type === 'radio') && !isset($field['checked']))
			{
				continue;
			}

			$this->put_value($values, $field['name'], $field['value'] ?? '');
		}

		// The lists: the option that is marked is the value of the list.
		preg_match_all('#<select\b([^>]*)>(.*?)</select>#s', $body, $selects, PREG_SET_ORDER);

		foreach ($selects as $select)
		{
			$field = $this->attributes_of('<select ' . $select[1] . '>');

			if (!isset($field['name']))
			{
				continue;
			}

			$value = '';

			// The option that is marked is the value of the list. A list
			// without a marked option has the value of its first option.
			preg_match_all('#<option\b([^>]*)>#i', $select[2], $options);

			$chosen = null;

			foreach ($options[1] as $option)
			{
				$option = $this->attributes_of('<option ' . $option . '>');

				if ($chosen === null)
				{
					$chosen = $option;
				}

				if (isset($option['selected']))
				{
					$chosen = $option;

					break;
				}
			}

			if ($chosen !== null)
			{
				$value = $chosen['value'] ?? '';
			}

			$this->put_value($values, $field['name'], $value);
		}

		// The areas of text.
		preg_match_all('#<textarea\b([^>]*)>(.*?)</textarea>#s', $body, $areas, PREG_SET_ORDER);

		foreach ($areas as $area)
		{
			$field = $this->attributes_of('<textarea ' . $area[1] . '>');

			if (!isset($field['name']))
			{
				continue;
			}

			$this->put_value($values, $field['name'], html_entity_decode($area[2], ENT_QUOTES | ENT_HTML5));
		}

		foreach ($changes as $key => $value)
		{
			$this->put_value($values, $key, $value);
		}

		return $values;
	}

	/**
	 * The attributes of the tag of an HTML element.
	 *
	 * The tags of the screens of the panel write the flags of the fields
	 * ("checked", "selected") without a value: the flags are attributes of
	 * their own.
	 *
	 * @return array<string, string>
	 */
	private function attributes_of(string $tag): array
	{
		$attributes = [];

		if (preg_match_all('#([a-zA-Z-]+)\s*=\s*"([^"]*)"#', $tag, $matches, PREG_SET_ORDER))
		{
			foreach ($matches as $match)
			{
				$attributes[strtolower($match[1])] = $match[2];
			}
		}

		// The flags of the fields: the names of the attributes without a
		// value.
		$flags = preg_replace('#\s*[a-zA-Z-]+\s*=\s*"[^"]*"#', '', $tag);

		if (preg_match_all('#\b(checked|selected|disabled|multiple)\b#i', (string) $flags, $matches))
		{
			foreach ($matches[1] as $flag)
			{
				$attributes[strtolower($flag)] = $flag;
			}
		}

		return $attributes;
	}

	/**
	 * Put a value into the values of a form.
	 *
	 * The name of a field can name a part of a list ("allowed_languages[1]").
	 *
	 * @param array<string, mixed> $values The values of the form.
	 * @param string               $name   The name of the field.
	 * @param mixed                $value  The value of the field.
	 */
	private function put_value(array &$values, string $name, mixed $value): void
	{
		if (!preg_match('#^([^\[]+)\[(.+)\]$#', $name, $matches))
		{
			$values[$name] = $value;

			return;
		}

		$key = $matches[2];

		if (!isset($values[$matches[1]]) || !is_array($values[$matches[1]]))
		{
			$values[$matches[1]] = [];
		}

		$values[$matches[1]][$key] = $value;
	}
}
