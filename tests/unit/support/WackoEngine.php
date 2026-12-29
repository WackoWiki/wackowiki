<?php

declare(strict_types=1);

/**
 * A database stub for the WackoWiki unit tests.
 *
 * It implements the small part of the database interface that the tested
 * engine methods use: quoting, single row and multi row reads and the write
 * statements. The reads are answered from the in-memory fixtures.
 *
 * The configuration of the wiki is read the way the wiki reads it: the
 * values that the code asks for and that the stub does not hold come from
 * the defaults of the production (`src/config/config_defaults.php`).
 */
final class unit_test_database implements ArrayAccess, MailConfiguration
{
	/**
	 * The configuration of the wiki.
	 */
	private array $config = [];

	public string $table_prefix = 'w_';
	public bool $multilanguage = false;
	public string $language = 'en';
	public string $reserved_namespaces = 'file|image|js|theme|xml';
	public bool $disable_wikiname = false;
	public int $username_chars_min = 2;
	public int $username_chars_max = 40;
	public bool $disable_bracketslinks = false;
	public bool $disable_wikilinks = false;
	public bool $legacy_inline_code = false;
	public bool $disable_formatters = false;
	public bool $allow_rawhtml = false;
	public bool $disable_safehtml = true;
	public bool $allow_x11colors = false;
	public bool $section_edit = false;
	public bool $typografica = false;
	public bool $show_spaces = true;
	public int $log_level = 0;
	public string $base_url = 'https://example.test/';
	public string $base_path = '/';
	public bool $rewrite_mode = false;
	public bool $ap_mode = false;
	public string $theme = 'default';
	public string $theme_url = '/theme/default/';
	public string $hashid_seed = 'wacko-test-seed';
	public bool $acl_lock = false;
	public string $date_format = 'dd.MM.y';
	public string $time_format = 'HH:mm';
	public string $timezone = 'UTC';
	public string $name_date_macro = '%s (%s)';
	public string $default_read_acl = '*';
	public string $default_write_acl = '$';
	public string $default_comment_acl = '$';
	public string $default_create_acl = '$';
	public string $default_upload_acl = 'Admins';
	public string $standard_handlers = 'addcomment|attachments|categories|claim|clone|csrf|diff|edit|export\.md|export\.xml|filemeta|file|latex|moderate|new|permissions|purge|print|properties|referrers|referrers_sites|remove|rename|restore|review|revisions|revisions\.xml|show|source|upload|watch|watchers|wordprocessor';
	public bool $urls_underscores = false;
	public string $youarehere_text = '';
	public int $link_target = 0;
	public bool $noreferrer = false;
	public bool $nofollow = false;
	public array $aliases = [];
	public array $groups = [];
	public array $existing_users = [];
	public array $existing_pages = [];
	public array $pages = [];
	public array $acls = [];
	public array $queries = [];

	/**
	 * The row of the user of the wiki.
	 */
	public array $user = [];

	public function __construct()
	{
		$this->config = self::default_configuration();
	}

	/**
	 * The default configuration of the wiki.
	 *
	 * The file of the defaults holds the values of the production, the
	 * tests read them from there: a key that the code of the wiki asks for
	 * and that the stub does not hold has the value of the production.
	 */
	private static function default_configuration(): array
	{
		$file = dirname(__DIR__, 3) . '/src/config/config_defaults.php';

		require $file;

		return $wacko_config_defaults ?? [];
	}

	/**
	 * The configuration of the wiki.
	 *
	 * The stub holds the values of the fixtures in its properties, the
	 * values of the configuration are in the array.
	 */
	public function __get(string $name): mixed
	{
		return $this->config[$name] ?? null;
	}

	public function __set(string $name, mixed $value): void
	{
		$this->config[$name] = $value;
	}

	/**
	 * A number of the configuration of the wiki.
	 *
	 * The contract of the settings of the production (src/class/settings.php).
	 *
	 * @param string	$key		The name of the key of the configuration.
	 * @param int		$default	The value when the key holds no number.
	 */
	public function get_int(string $key, int $default = 0): int
	{
		$value = $this->config[$key] ?? $default;

		return is_numeric($value)? (int) $value : $default;
	}

	/**
	 * A text of the configuration of the wiki.
	 *
	 * The contract of the settings of the production (src/class/settings.php).
	 *
	 * @param string	$key		The name of the key of the configuration.
	 * @param string	$default	The value when the key holds no text.
	 */
	public function get_string(string $key, string $default = ''): string
	{
		$value = $this->config[$key] ?? $default;

		return is_string($value)? $value : $default;
	}

	public function __isset(string $name): bool
	{
		return isset($this->config[$name]);
	}

	public function q($value): string
	{
		return "'" . str_replace("'", "''", (string) $value) . "'";
	}

	public function load_single(string $query, bool $any = false)
	{
		// the aggregate of an empty table
		if (preg_match('/SELECT (?:COUNT|SUM)\([^)]*\) AS (\w+)/i', $query, $match))
		{
			return [$match[1] => 0];
		}

		// the address of the user that the administrator confirms
		if (preg_match('/SELECT email_confirm FROM \w+user/', $query))
		{
			return ['email_confirm' => $this->user['email_confirm'] ?? ''];
		}

		if (preg_match("/user_name = '(.*?)'/", $query, $match))
		{
			return in_array($match[1], $this->existing_users, true) ? ['user_id' => 1] : [];
		}

		// the row of the user with the settings of the user
		if (preg_match('/FROM \w+user u .*LEFT JOIN \w+user_setting s/s', $query))
		{
			return $this->user;
		}

		if (preg_match("/FROM \w+acl WHERE page_id = (\d+) AND privilege = '(.*?)'/", $query, $match))
		{
			$list = $this->acls[(int) $match[1]][$match[2]] ?? null;

			return $list === null
				? []
				: ['page_id' => (int) $match[1], 'privilege' => $match[2], 'list' => $list];
		}

		if (preg_match('/SELECT tag FROM \w+page WHERE page_id = (\d+)/', $query, $match))
		{
			$page = $this->pages[(int) $match[1]] ?? null;

			return $page === null ? [] : ['tag' => $page['tag']];
		}

		if (preg_match("/SELECT page_id FROM \w+page WHERE tag = '(.*?)'/", $query, $match))
		{
			foreach ($this->pages as $page_id => $page)
			{
				if ($page['tag'] === $match[1])
				{
					return ['page_id' => $page_id];
				}
			}

			return [];
		}

		return [];
	}

	public function load_all(string $query): array
	{
		return [];
	}

	public function sql_query(string $query): void
	{
		$this->queries[] = $query;
	}

	public function sql_query_nonfatal(string $query): bool
	{
		$this->queries[] = $query;

		return true;
	}

	public function utc_dt(): string
	{
		return gmdate('Y-m-d H:i:s');
	}

	/**
	 * The collation of the strings of the database.
	 *
	 * The stub answers like SQLite does: the strings are compared without
	 * the difference between the letters.
	 */
	public function collate(): string
	{
		return 'NOCASE';
	}

	public function binary(): string
	{
		return 'TEXT';
	}

	public function limit(): string
	{
		return '';
	}

	public function is_null_date($value): bool
	{
		return $value === null || $value === '' || $value === '0000-00-00 00:00:00';
	}

	public function date($value = null): string
	{
		if ($value === null || $value === '')
		{
			$value = time();
		}

		if (is_string($value))
		{
			$value = strtotime($value);
		}

		return gmdate('Y-m-d H:i:s', (int) $value);
	}

	public function date_sub(int $value, string $interval): string
	{
		return match ($interval)
		{
			'days'		=> "datetime('now', '-" . $value . " days')",
			'seconds'	=> "datetime('now', '-" . $value . " seconds')",
		};
	}

	public function invalidate_sql_cache(): void
	{
	}

	/**
	 * The settings of the wiki are read as an array by the templates of
	 * the formatters.
	 */
	public function offsetExists(mixed $offset): bool
	{
		return property_exists($this, (string) $offset) || isset($this->config[$offset]);
	}

	public function offsetGet(mixed $offset): mixed
	{
		return $this->{$offset} ?? null;
	}

	public function offsetSet(mixed $offset, mixed $value): void
	{
		$this->{$offset} = $value;
	}

	public function offsetUnset(mixed $offset): void
	{
		unset($this->{$offset});
	}
}

/**
 * A session stub for the WackoWiki unit tests.
 *
 * The session of the wiki holds the data of the visitor in the entries of an
 * `ArrayObject`, the code of the wiki reaches them like properties. The
 * stub does the same, the code of the wiki writes its cache of the patterns
 * of the dates and of the index of the pages into the session.
 *
 * The stub keeps the data of the visitor in the entries of the array, like
 * the production: the profile of the visitor is not an entry of the session
 * when nobody is logged in, and reading it warns then. The stub must not
 * hide such a defect of the core.
 */
final class unit_test_session extends ArrayObject
{
	public array $show_comments = [];
	public array $sticky_messages = [];
	public ?int $admin_it_is = null;
	public ?string $cf_cache_limiter = null;
	public int $cf_gc_maxlifetime = 1440;
	public bool $closed = false;
	public string $user_name = '';

	/**
	 * The cookies that the code of the wiki deleted.
	 */
	public array $deleted_cookies = [];

	/**
	 * The cookies that the code of the wiki sent to the visitor.
	 */
	public array $cookies = [];

	public function __construct()
	{
		parent::__construct([], parent::ARRAY_AS_PROPS);
	}

	/**
	 * The name of the session of the visitor.
	 */
	public function id(): string
	{
		return 'unit-test-session';
	}

	/**
	 * The data of the session of the visitor.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(): array
	{
		return $this->getArrayCopy();
	}

	public function write_close(): void
	{
		$this->closed = true;
	}

	/**
	 * Restart the session of the visitor.
	 *
	 * The production forgets the data of the session that is not sticky (the
	 * name of the visitor, the body of a comment that he is writing) and
	 * keeps the sticky data. The stub forgets the data that is not sticky
	 * too: the profile of the visitor is one of them.
	 */
	public function restart(): bool
	{
		foreach (array_keys($this->getArrayCopy()) as $var) {
			if (strncmp((string) $var, 'sticky_', 7)) {
				unset($this[$var]);
			}
		}

		return true;
	}

	/**
	 * The nonce of an action.
	 *
	 * The nonce of the production is random, the tests need a value that
	 * they can pin.
	 */
	public function create_nonce($action, $expires = null): string
	{
		return 'test-nonce';
	}

	/**
	 * Check the nonce of a form.
	 *
	 * The stub hands out one nonce for every form, it accepts that nonce and
	 * nothing else.
	 *
	 * @param string $action The name of the action of the form.
	 * @param string $code   The nonce of the form.
	 * @param int    $protect The number of the uses of the nonce.
	 */
	public function verify_nonce($action, $code, $protect = 0)
	{
		return $code === 'test-nonce';
	}

	/**
	 * Send a cookie to the visitor.
	 *
	 * @param string      $name  The name of the cookie.
	 * @param string|null $value The value of the cookie.
	 */
	public function set_cookie($name, $value = null): void
	{
		$this->cookies[$name] = $value;
	}

	/**
	 * The value of a cookie of the visitor.
	 *
	 * @param string $name The name of the cookie.
	 */
	public function get_cookie($name): ?string
	{
		return $this->cookies[$name] ?? null;
	}

	/**
	 * Delete a cookie of the visitor.
	 *
	 * @param string $name The name of the cookie.
	 */
	public function unsetcookie($name): void
	{
		unset($this->cookies[$name]);

		$this->delete_cookie($name);
	}

	/**
	 * Delete a cookie of the visitor.
	 *
	 * The production sends the cookie to the browser with an expiry in the
	 * past, the stub remembers the name of the cookie.
	 */
	public function delete_cookie($name): void
	{
		$this->deleted_cookies[] = $name;
	}
}

/**
 * The signal of a redirect.
 *
 * The production ends the request with the redirect: the code that follows
 * the redirect never runs. The stub of the HTTP layer throws this exception
 * instead of letting the request run on.
 */
final class ActionRedirect extends RuntimeException
{
}

/**
 * The signal of a JSON answer.
 *
 * The production writes the JSON answer and ends the request. The stub of
 * the HTTP layer remembers the answer and throws this exception instead of
 * letting the request run on.
 */
final class ActionJsonResponse extends RuntimeException
{
}

/**
 * The signal of the end of the request.
 *
 * The production stops the request with `die`, the stub of the HTTP layer
 * throws this exception instead of stopping the process.
 */
final class ActionTerminate extends RuntimeException
{
}

/**
 * An HTTP stub for the WackoWiki unit tests.
 */
final class unit_test_http
{
	public string $ip = '192.0.2.1';
	public string $request_uri = '/';
	public bool $tls_session = false;
	public unit_test_session $sess;

	/**
	 * The redirects that the code of the wiki asked for.
	 */
	public array $redirects = [];

	/**
	 * The addresses that the code of the wiki wanted to reach with TLS.
	 */
	public array $secured = [];

	/**
	 * The status codes that the code of the wiki asked for.
	 */
	public array $statuses = [];

	/**
	 * The JSON answers that the code of the wiki wrote.
	 */
	public array $json_responses = [];

	/**
	 * The files that the code of the wiki sent to the visitor.
	 */
	public array $sent_files = [];

	public function __construct()
	{
		$this->sess = new unit_test_session();
	}

	/**
	 * The languages of the wiki.
	 *
	 * The production holds the code of the language as the key and as the
	 * value of the list, the name of the language is in the message set.
	 */
	public array $languages = ['en' => 'en'];

	public function available_languages(bool $subset = true): array
	{
		return $this->languages;
	}

	public function no_cache(bool $client_only = true): void
	{
	}

	public function user_agent_language(): string
	{
		return 'en';
	}

	/**
	 * The code of the wiki asks for a redirect: the request ends in the
	 * production, the stub remembers the address and ends the request too.
	 */
	public function redirect($url, $permanent = false): void
	{
		$this->redirects[] = [
			'url'		=> $url,
			'permanent'	=> $permanent,
		];

		throw new ActionRedirect((string) $url);
	}

	public function ensure_tls($url): void
	{
		$this->secured[] = $url;
	}

	/**
	 * The code of the wiki asks for the status of the answer.
	 *
	 * The production writes the status into the answer of the web server,
	 * the stub remembers it.
	 */
	public function status($code): void
	{
		$this->statuses[] = (int) $code;
	}

	/**
	 * The code of the wiki writes a JSON answer and ends the request.
	 *
	 * @param mixed $data   The data of the answer.
	 * @param int   $status The status of the answer.
	 */
	public function json_response(mixed $data, int $status = 200, int $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES): void
	{
		$this->json_responses[] = [
			'data'		=> $data,
			'status'	=> $status,
			'json'		=> json_encode($data, $flags),
		];

		throw new ActionJsonResponse((string) $status);
	}

	public array $invalidated_pages = [];

	/**
	 * The validators of the body that the core has published.
	 *
	 * @var array<int, int>
	 */
	public array $last_modified = [];

	/**
	 * The core of the wiki publishes the validator of the page.
	 *
	 * The production writes the header into the answer of the web server, the
	 * stub remembers the time that the core has published.
	 *
	 * @param int $timestamp The time of the last change, in seconds.
	 */
	public function last_modified(int $timestamp): void
	{
		$this->last_modified[] = $timestamp;
	}

	/**
	 * The number of the files of the cache that the stub reports as stale.
	 *
	 * The production touches the files of the cache of the page and returns
	 * the number of the files that are stale. The stub has no files: the
	 * tests tell the stub how many files it has.
	 */
	public int $stale_files = 0;

	public function invalidate_page($page): int
	{
		$this->invalidated_pages[] = $page;

		return $this->stale_files;
	}

	/**
	 * Whether the whole cache of the pages has been invalidated.
	 *
	 * The production touches the files of the cache of every page and returns
	 * the number of the files that are stale. The stub has no files: the
	 * tests tell the stub how many files it has.
	 */
	public bool $all_invalidated = false;

	public function invalidate_all(): int
	{
		$this->all_invalidated = true;

		return $this->stale_files;
	}

	/**
	 * The code of the wiki sends a file to the visitor.
	 *
	 * The production writes the file into the answer of the web server, the
	 * stub remembers the path of the file and the name that the visitor gets.
	 * A number is the status of the answer: the wiki asks for the picture of
	 * the "not found" or of the "forbidden" with it.
	 *
	 * @param mixed       $path     The path of the file or the status of the answer.
	 * @param string|null $filename The name of the file for the visitor.
	 * @param int|null    $age      The number of the days that the file is cached.
	 */
	public function sendfile($path, $filename = null, $age = null): void
	{
		if (is_numeric($path)) {
			$code = (int) $path;

			$this->status($code);

			$this->sent_files[] = [
				'status'	=> $code,
				'path'		=> defined('HTTP_' . $code) ? constant('HTTP_' . $code) : null,
				'filename'	=> $filename,
				'age'		=> $age,
			];

			return;
		}

		$this->sent_files[] = [
			'status'	=> null,
			'path'		=> (string) $path,
			'filename'	=> $filename,
			'age'		=> $age,
		];
	}

	/**
	 * The code of the wiki ends the request.
	 */
	public function terminate(): void
	{
		throw new ActionTerminate();
	}

	/**
	 * The types of the files of the wiki.
	 *
	 * The file of the configuration of the production is the source, the
	 * stub reads it: the upload of the tests needs the types of the files.
	 */
	public function mime_types(): array
	{
		if ($this->mime_types === null)
		{
			$this->mime_types = [];

			$file = dirname(__DIR__, 3) . '/src/config/mime.types';

			foreach (file($file) ?: [] as $line) {
				$parts = preg_split('/\s+/', $line, -1, PREG_SPLIT_NO_EMPTY);

				if (count($parts) > 1 && ctype_alpha($parts[0][0])) {
					$type = array_shift($parts);

					foreach ($parts as $extension) {
						$this->mime_types[$extension] = $type;
					}
				}
			}
		}

		return $this->mime_types;
	}

	/**
	 * The type of a file of the wiki.
	 */
	public function mime_type($path): string
	{
		$extension = pathinfo($path, PATHINFO_EXTENSION);

		return $this->mime_types()[$extension] ?? 'application/octet-stream';
	}

	/**
	 * The types of the files of the wiki.
	 *
	 * @var array<string, string>|null
	 */
	private ?array $mime_types = null;
}

/**
 * Builds a Wacko engine that is backed by the stubs above.
 *
 * The engine does not get a message set of its own: when a message is
 * missing, Wacko::_t() loads the real English message set from
 * src/lang/wacko.en.php. That way the tests assert what a user actually
 * reads and they notice when a translation and the code disagree about the
 * placeholder of a message.
 */
trait CreatesWackoEngine
{
	protected unit_test_database $database;
	protected unit_test_http $http;

	/**
	 * @param array<string, mixed> $config   Overrides of the database stub.
	 * @param array<string, string> $messages Optional message set of the engine.
	 */
	protected function create_engine(array $config = [], array $messages = []): Wacko
	{
		$this->database = new unit_test_database();

		foreach ($config as $name => $value)
		{
			$this->database->{$name} = $value;
		}

		$this->http = new unit_test_http();

		$engine = new Wacko($this->database, $this->http);
		$engine->resource = $messages;

		return $engine;
	}

	/**
	 * The row of a page of the wiki.
	 *
	 * The row holds the fields of the table of the pages, the code of the
	 * wiki reads the fields of the page that is shown and of the page that
	 * is compiled.
	 *
	 * @param array<string, mixed> $overrides The fields that the test changes.
	 */
	protected static function page(array $overrides = []): array
	{
		return array_merge([
			'page_id'		=> 42,
			'version_id'	=> 1,
			'owner_id'		=> 1,
			'user_id'		=> 1,
			'tag'			=> 'TestPage',
			'title'			=> 'Test Page',
			'menu_tag'		=> 'TestPage',
			'depth'			=> 0,
			'parent_id'		=> 0,
			'created'		=> '2024-01-01 00:00:00',
			'modified'		=> '2024-01-02 00:00:00',
			'body'			=> 'the body of the page',
			'body_r'		=> '<p>the body of the page</p>',
			'body_toc'		=> '',
			'formatting'	=> 'wacko',
			'edit_note'		=> '',
			'minor_edit'	=> 0,
			'page_size'		=> 21,
			'license_id'	=> 0,
			'reviewed'		=> 0,
			'reviewed_time'	=> null,
			'reviewer_id'	=> 0,
			'ip'			=> '192.0.2.1',
			'latest'		=> 1,
			'handler'		=> 'page',
			'comment_on_id'	=> 0,
			'comments'		=> 0,
			'files'			=> 0,
			'revisions'		=> 1,
			'hits'			=> 7,
			'theme'			=> 'default',
			'page_lang'		=> 'en',
			'commented'		=> null,
			'description'	=> '',
			'keywords'		=> '',
			'footer_comments' => 1,
			'footer_files'	=> 1,
			'hide_toc'		=> 0,
			'hide_index'		=> 0,
			'tree_level'		=> 0,
			'show_menu_tag'	=> 0,
			'allow_rawhtml'	=> 0,
			'disable_safehtml' => 0,
			'typografica'	=> 0,
			'noindex'		=> 0,
			'deleted'		=> 0,
			'owner_name'	=> 'TestUser',
			'user_name'		=> 'TestUser',
		], $overrides);
	}

	/**
	 * The row of a user of the wiki.
	 *
	 * The row holds the fields of the table of the users and the fields of
	 * the table of the settings of the users.
	 *
	 * @param array<string, mixed> $overrides The fields that the test changes.
	 */
	protected static function user(array $overrides = []): array
	{
		return array_merge([
			'user_id'		=> 1,
			'user_name'	=> 'TestUser',
			'real_name'	=> 'Test User',
			'password'		=> '',
			'email'		=> 'tester@example.test',
			'account_status' => 0,
			'account_type' => 0,
			'enabled'		=> 1,
			'signup_time'	=> '2024-01-01 00:00:00',
			'change_password' => '',
			'user_ip'		=> '192.0.2.1',
			'email_confirm' => '',
			'last_visit'	=> '2024-01-02 00:00:00',
			'last_mark'	=> '2024-01-02 00:00:00',
			'login_count'	=> 1,
			'password_request_count' => 0,
			'failed_login_count' => 0,
			'total_pages'	=> 1,
			'total_revisions' => 1,
			'total_comments' => 0,
			'total_uploads' => 0,
			'doubleclick_edit' => 1,
			'show_comments' => 1,
			'list_count'	=> 50,
			'menu_items'	=> 5,
			'user_lang'	=> 'en',
			'show_spaces'	=> 1,
			'theme'		=> 'default',
			'autocomplete'	=> 0,
			'numerate_links' => 1,
			'diff_mode'	=> 3,
			'notify_minor_edit' => 1,
			'notify_page'	=> 2,
			'notify_comment' => 1,
			'dont_redirect' => 0,
			'send_watchmail' => 0,
			'show_files'	=> 1,
			'allow_intercom' => 0,
			'allow_massemail' => 0,
			'hide_lastsession' => 0,
			'validate_ip'	=> 0,
			'wikiedit_toolbar' => '',
			'editor_height' => 400,
			'autosave_draft' => 0,
			'color_scheme'	=> 0,
			'syntax_highlighting' => 1,
			'live_preview'	=> 0,
			'zenmode'		=> 0,
			'widescreen_mode' => 0,
			'noid_pubs'	=> 0,
			'session_length' => 0,
			'timezone'		=> 'UTC',
			'date_preference' => 'default',
			'sorting_comments' => 'asc',
			'comments_offset' => 0,
		], $overrides);
	}

	/**
	 * The engine of the wiki with a page and a visitor.
	 *
	 * @param array<string, mixed> $config Overrides of the database stub.
	 * @param array<string, mixed> $page   Overrides of the row of the page.
	 */
	protected function create_page_engine(array $config = [], array $page = []): Wacko
	{
		$engine = $this->create_engine($config);

		$this->database->user = self::user();

		$engine->page = self::page($page);
		$engine->tag = $engine->page['tag'];
		$engine->method = 'show';
		$engine->user_lang = 'en';

		// The context of the engine holds the path of the page that is
		// shown, the actions read it.
		$engine->context = [1 => $engine->tag];
		$engine->current_context = 1;

		// The visitor is logged in, the session holds the profile of the
		// user.
		$engine->sess->user_profile = $this->database->user;

		return $engine;
	}
}
