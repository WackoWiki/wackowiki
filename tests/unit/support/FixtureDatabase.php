<?php

declare(strict_types=1);

/**
 * A database of the wiki for the tests of the actions.
 *
 * The actions of the wiki ask the database the questions that they show in
 * their answer. The tests need a wiki that answers them, so the fixture
 * holds the schema of the production (SQLite) and the rows of the fixture.
 *
 * The database lives in the memory of the process: a test cannot change the
 * wiki of the developer and the rows are the same in every test.
 *
 * The fixture stands in for the data layer of the wiki: it answers the low
 * level surface of the data layer the same way the production does, so the
 * callers that work below the level of the rows work with the fixture too.
 */
final class fixture_database implements ArrayAccess, MailQueueDatabase, MailConfiguration
{
	/**
	 * The connection to the database.
	 */
	private SQLite3 $link;

	/**
	 * The configuration of the wiki.
	 */
	private array $config = [];

	public string $table_prefix = 'w_';

	/**
	 * The rows that the last query returned.
	 */
	private array $last_rows = [];

	/**
	 * @param array<string, mixed> $config The values that the test changes.
	 */
	public function __construct(array $config = [])
	{
		$this->config = array_merge(self::default_configuration(), self::fixture_configuration(), $config);

		// The production hashes the seed of the wiki when it reads the
		// configuration of the wiki (src/class/settings.php): the hash is
		// the key of the codes of the wiki (the confirmation of an address,
		// the renewal of a password).
		$this->config['system_seed_hash'] = hash('sha1', (string) ($this->config['system_seed'] ?? ''));

		$this->link = new SQLite3(':memory:');
		$this->link->enableExceptions(true);

		// The news of the wiki asks the database for the pages of the
		// cluster with a regular expression, SQLite has no such function.
		$this->link->createFunction('regexp', static function ($pattern, $value): int {
			return preg_match('@' . $pattern . '@iu', (string) $value) ? 1 : 0;
		}, 2);

		$this->create_schema();
		$this->seed();
	}

	/**
	 * The default configuration of the wiki.
	 *
	 * The file of the defaults holds the values of the production, the
	 * tests read them from there: a key that the code of the wiki asks for
	 * and that the fixture does not hold has the value of the production.
	 */
	private static function default_configuration(): array
	{
		$file = dirname(__DIR__, 3) . '/src/config/config_defaults.php';

		require $file;

		$defaults = $wacko_config_defaults ?? [];

		// The installer writes the values of these keys into the table of
		// the configuration as JSON: the code of the wiki reads them from
		// the database and decodes them.
		foreach (['wikiedit_toolbar'] as $key)
		{
			if (isset($defaults[$key]) && is_array($defaults[$key]))
			{
				$defaults[$key] = json_encode($defaults[$key]);
			}
		}

		return $defaults;
	}

	/**
	 * The configuration of the fixture.
	 *
	 * The values are the ones of a small wiki with one administrator and
	 * one ordinary user.
	 *
	 * @return array<string, mixed>
	 */
	private static function fixture_configuration(): array
	{
		return [
			'site_name'				=> 'MyWikiSite',
			'root_page'				=> 'HomePage',
			'admin_name'				=> 'Admin',
			'admin_email'				=> 'admin@example.test',
			'system_seed'				=> 'the-seed-of-the-fixture-wiki',
			'machine_sync_stream'		=> '0123456789abcdef0123456789abcdef',
			'base_url'				=> 'https://example.test/',
			'base_path'				=> '/',
			'rewrite_mode'			=> 0,
			'language'				=> 'en',
			'multilanguage'			=> 0,
			'theme'					=> 'default',
			'debug'					=> 0,
			'cache'					=> 0,
			'cache_sql'				=> 0,
			'enable_counters'		=> 1,
			'enable_comments'		=> 1,
			'enable_feeds'			=> 1,
			'enable_license'			=> 0,
			'license'				=> '',
			'allow_license_per_page' => 0,
			'allow_registration'	=> 1,
			'captcha_registration'	=> 0,
			'enable_email'			=> 0,
			'registration_delay'	=> 0,
			'hide_locked'			=> 1,
			'list_count'				=> 50,
			'forum_cluster'			=> 'Forum',
			'forum_topics'			=> 50,
			'news_cluster'			=> 'News',
			'news_levels'			=> '/.+',
			'news_structure'		=> '',
			'category_page'			=> 'Category',
			'groups_page'			=> 'Groups',
			'users_page'			=> 'Users',
			'comments_page'			=> 'Comments',
			'changes_page'			=> 'Changes',
			'whatsnew_page'			=> 'WhatsNew',
			'help_page'				=> 'Help',
			'upload'				=> 'admins',
			'upload_max_size'		=> 512000,
			'upload_quota'			=> 0,
			'upload_quota_per_user' => 104857600,
			'date_format'			=> 'dd.MM.y',
			'time_format'			=> 'HH:mm',
			'time_format_seconds'	=> 'HH:mm:ss',
			'timezone'				=> 'UTC',
			'american_date'			=> 1,
			'name_date_macro'		=> '%s (%s)',
			'show_spaces'			=> 1,
			'urls_underscores'		=> 0,
			'link_target'			=> 0,
			'noreferrer'			=> 0,
			'nofollow'				=> 0,
			'form_token_time'		=> 7200,
			'disable_wikiname'		=> 1,
			'system_user_id'		=> 4,
			'hashid_seed'			=> 'wacko-fixture-seed',
			'show_permalink'		=> 1,

			// The referrers of the pages and the review of the pages are
			// the features of the wiki that the handlers of the pages use.
			'enable_referrers'		=> 1,
			'referrers_purge_time'	=> 1,
			'review'				=> 1,

			// The fixture is a SQLite database, the code of the wiki
			// asks the driver which SQL it has to write.
			'db_driver'				=> 'sqlite',
			'is_sqlite'				=> true,
			'db_engine'				=> 'SQLite3',

			// The version of the wiki and the panel of the administration.
			'wacko_version'			=> '6.3.2',
			'ap_mode'				=> 0,
		];
	}

	/**
	 * The configuration of the wiki.
	 */
	/**
	 * Close the connection to the database of the fixture.
	 *
	 * The database of the fixture lives in the memory of the process: the
	 * wiki of the test is gone when the connection is closed.
	 */
	public function close(): void
	{
		$this->link->close();
	}

	/**
	 * The name of the file of the database of the fixture.
	 *
	 * The database of the fixture lives in the memory of the process: it has
	 * no file, the tests do not change the wiki of the developer.
	 */
	public function database_file(): string
	{
		$rows = $this->link->query('PRAGMA database_list')->fetchAll(SQLITE3_NUM);

		return (string) ($rows[0][2] ?? '');
	}

	public function __get(string $name): mixed
	{
		return $this->config[$name] ?? null;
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

	public function __set(string $name, mixed $value): void
	{
		$this->config[$name] = $value;
	}

	public function __isset(string $name): bool
	{
		return isset($this->config[$name]);
	}

	/**
	 * The settings of the wiki are read as an array by the templates of
	 * the actions.
	 */
	public function offsetExists(mixed $offset): bool
	{
		return isset($this->config[$offset]);
	}

	public function offsetGet(mixed $offset): mixed
	{
		return $this->config[$offset] ?? null;
	}

	public function offsetSet(mixed $offset, mixed $value): void
	{
		$this->config[$offset] = $value;
	}

	public function offsetUnset(mixed $offset): void
	{
		unset($this->config[$offset]);
	}

	/**
	 * The quoted value of a field of the database.
	 */
	public function q($value): string
	{
		return "'" . str_replace("'", "''", (string) $value) . "'";
	}

	public function driver_name(): string
	{
		return $this->db_driver;
	}

	public function is_sqlite(): bool
	{
		return $this->is_sqlite;
	}

	public function table_prefix(): string
	{
		return $this->table_prefix;
	}

	public function last_affected_rows(): int
	{
		return $this->affected_rows;
	}

	/**
	 * The rows of a query.
	 */
	public function load_all($query, $docache = false): array
	{
		$this->last_rows = $this->run($query);

		return $this->last_rows;
	}

	/**
	 * The first row of a query.
	 */
	public function load_single($query, $docache = false): ?array
	{
		$rows = $this->load_all($query, $docache);

		return $rows[0] ?? null;
	}

	/**
	 * Run a statement of the database.
	 */
	public function sql_query($query, $debug = 0): mixed
	{
		$this->run($query);

		return true;
	}

	/**
	 * Run a statement of the database and return its result.
	 *
	 * The library of the bad behaviour uses the low level interface of the
	 * database: the fixture answers it the same way.
	 *
	 * @param string $query The statement of the database.
	 *
	 * @return mixed The result of the statement.
	 */
	public function ll_query(string $query): mixed
	{
		// The rows of the statement are the result of the statement: the
		// caller reads them with fetch_assoc(), one after the other.
		$this->ll_rows = $this->run($query);

		return $this->ll_rows;
	}

	/**
	 * Read the next row of the result of the last statement.
	 *
	 * @param mixed $results The result of a statement.
	 *
	 * @return array<string, mixed>|false The row, false when the result has no more rows.
	 */
	public function fetch_assoc(mixed $results): array|false
	{
		$row = array_shift($this->ll_rows);

		return $row === null ? false : $row;
	}

	/**
	 * The rows of the last statement of the low level interface.
	 *
	 * @var list<array<string, mixed>>
	 */
	private array $ll_rows = [];

	/**
	 * The number of rows that the last statement changed.
	 */
	public int $affected_rows = 0;

	/**
	 * The number of the rows that the last query changed.
	 *
	 * @param mixed $results The result of a query.
	 */
	public function affected_rows(mixed $results): int
	{
		return $this->affected_rows;
	}

	/**
	 * Run a statement of the database and return its rows.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function run(string $query): array
	{
		try {
			$result = $this->link->query($query);
		}
		catch (SQLite3Exception $e) {
			throw new RuntimeException(
				'Query failed: ' . $e->getMessage() . ' -> ' . $query,
				0,
				$e
			);
		}

		$this->affected_rows = $this->link->changes();

		$rows = [];

		// A statement that returns no rows (an insert, an update, a
		// delete) must not be read: the extension of SQLite runs such a
		// statement again when the result is read.
		if ($result->numColumns() > 0) {
			while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
				$rows[] = $row;
			}
		}

		$result->finalize();

		return $rows;
	}

	/**
	 * The date of the database.
	 */
	public function date($value = null): string
	{
		if ($value === null || $value === '') {
			$value = time();
		}

		if (is_string($value)) {
			$value = strtotime($value);
		}

		return gmdate('Y-m-d H:i:s', (int) $value);
	}

	/**
	 * The moment of the database.
	 */
	public function utc_dt(): string
	{
		return "datetime('now')";
	}

	/**
	 * The subtraction of a time from the moment of the database.
	 */
	public function date_sub(int $value, string $interval): string
	{
		return match ($interval) {
			'days'		=> "datetime('now', '-" . $value . " days')",
			'seconds'	=> "datetime('now', '-" . $value . " seconds')",
		};
	}

	/**
	 * The collation of the strings of the database.
	 */
	public function collate(): string
	{
		return 'NOCASE';
	}

	/**
	 * The comparison of the strings of the database.
	 */
	public function binary(): string
	{
		return 'TEXT';
	}

	/**
	 * Compare a text with a regular expression of the fixture.
	 */
	public function regexp(string $expression, string $pattern, bool $case_sensitive = true): string
	{
		return $expression . ' REGEXP ' . $this->q($pattern);
	}

	/**
	 * The limit of the rows of a query.
	 *
	 * SQLite has no limit in the query of the wiki: the engine takes the
	 * rows that it needs from the result.
	 */
	public function limit(): string
	{
		return '';
	}

	/**
	 * The year of a date of the database.
	 */
	public function year(string $column): string
	{
		return "CAST(strftime('%Y', " . $column . ") AS INTEGER)";
	}

	/**
	 * The date that the database holds for nothing.
	 */
	public function is_null_date($value): bool
	{
		return $value === null || $value === '' || $value === '0000-00-00 00:00:00';
	}

	/**
	 * The cache of the queries of the database.
	 *
	 * The fixture has no cache: every query reads the database.
	 */
	public function invalidate_sql_cache(): void
	{
	}

	/**
	 * The cache of the configuration of the wiki.
	 *
	 * The fixture has no cache: the configuration is read from the memory of
	 * the process.
	 */
	public function invalidate_config_cache(): void
	{
	}

	/**
	 * Write the values of the configuration into the database.
	 *
	 * The modules of the administration panel collect the values of the
	 * screen in an array and write them with this method.
	 *
	 * @param array<string, mixed> $config The values of the configuration.
	 */
	public function _set(array $config, bool $delete_cache = true): void
	{
		foreach ($config as $name => $value)
		{
			$this->config[$name] = $value;

			$this->run(
				'INSERT INTO ' . $this->table_prefix . 'config (config_name, config_value) ' .
				'VALUES (' . $this->q($name) . ', ' . $this->q($value) . ') ' .
				'ON CONFLICT(config_name) DO UPDATE SET ' .
				'config_name = excluded.config_name, ' .
				'config_value = excluded.config_value'
			);
		}
	}

	/**
	 * Write a value of the configuration into the database.
	 *
	 * @param string $name         The name of the value.
	 * @param mixed  $value        The value.
	 * @param bool   $delete_cache The cache of the configuration is dropped.
	 */
	public function set(string $name, mixed $value, bool $delete_cache = true): void
	{
		$this->_set([$name => $value], $delete_cache);
	}

	/**
	 * The state of the lock of the wiki.
	 *
	 * The production keeps the state of the lock in a file of the
	 * configuration of the wiki. The fixture keeps it in the memory of the
	 * process: a test must not lock the wiki of the developer.
	 */
	private bool $locked = false;

	/**
	 * The state of the lock of the wiki.
	 */
	public function is_locked($file = null): bool
	{
		return $this->locked;
	}

	/**
	 * Lock the wiki.
	 */
	public function lock($file = null): void
	{
		$this->set_locked($file, true);
	}

	/**
	 * Unlock the wiki.
	 */
	public function unlock($file = null): void
	{
		$this->set_locked($file, false);
	}

	/**
	 * Lock or unlock the wiki, the state of the lock is written.
	 */
	public function set_locked($file = null, bool $locked = true): void
	{
		$this->locked = $locked;
	}

	/**
	 * Lock or unlock the wiki, the state of the lock is toggled.
	 */
	public function toggle_lock($file = null): void
	{
		$this->set_locked($file, !$this->is_locked($file));
	}

	/**
	 * The rows that the last query returned.
	 */
	public function last_rows(): array
	{
		return $this->last_rows;
	}

	/**
	 * Write the database of the fixture into a file.
	 *
	 * The backup of the database of a wiki of SQLite copies the file of the
	 * database: a test of the backup needs a file to copy.
	 *
	 * @param string $path The path of the file of the database.
	 */
	public function export_database(string $path): void
	{
		if (file_exists($path))
		{
			unlink($path);
		}

		$this->link->exec('VACUUM INTO ' . $this->q($path));
	}

	/**
	 * Create the tables of the wiki.
	 *
	 * The schema of the production is the source: the fixture does not
	 * have a second version of the tables.
	 */
	private function create_schema(): void
	{
		$file = dirname(__DIR__, 3) . '/src/setup/database/sqlite.php';
		$config = ['table_prefix' => $this->table_prefix];

		require $file;

		$tables = [
			'acl', 'auth_token', 'cache', 'category', 'category_assignment',
			'config', 'external_link', 'file', 'file_link', 'log', 'machine_event', 'mail_queue', 'mail_worker', 'menu',
			'page', 'page_link', 'referrer', 'revision', 'user', 'user_setting',
			'usergroup', 'usergroup_member', 'watch', 'word',
		];

		foreach ($tables as $table) {
			$variable = 'tbl_' . $table;

			if (!isset($$variable)) {
				throw new RuntimeException('The schema of the wiki has no table: ' . $table);
			}

			$this->link->exec($$variable);
		}

		// The triggers of the production keep the index of the pages up to
		// date: the fixture creates them as well, the search of the wiki
		// looks into the index of the pages.
		foreach ($create_trigger ?? [] as $trigger) {
			$this->link->exec($trigger);
		}
	}

	/**
	 * Fill the tables of the wiki with the rows of the fixture.
	 */
	private function seed(): void
	{
		$this->seed_users();
		$this->seed_groups();
		$this->seed_pages();
		$this->seed_revisions();
		$this->seed_acl();
		$this->seed_links();
		$this->seed_files();
		$this->seed_categories();
		$this->seed_watches();
		$this->seed_referrers();
		$this->seed_menus();
		$this->seed_log();
	}

	/**
	 * Write a row into a table of the wiki.
	 *
	 * The helper takes the names of the fields and their values, a row of
	 * the fixture cannot get out of step with the table.
	 *
	 * @param string               $table The name of the table.
	 * @param array<string, mixed> $row   The fields of the row.
	 */
	private function insert(string $table, array $row): void
	{
		$fields = array_keys($row);
		$values = [];

		foreach ($row as $value) {
			$values[] = $value === null ? 'NULL' : $this->q($value);
		}

		$this->link->exec(
			'INSERT INTO ' . $this->table_prefix . $table . ' (' . implode(', ', $fields) . ') VALUES (' . implode(', ', $values) . ')'
		);
	}

	/**
	 * The users of the fixture.
	 */
	private function seed_users(): void
	{
		$users = [
			// id, name, email, account type, account status, enabled
			//
			// The account of the system has a number of its own: the code
			// of the wiki reads the number of the system account from the
			// table of the users, the number zero means "no account".
			//
			// The account of the deleted users holds the pages and the
			// files of the users that the administrator has deleted.
			//
			// The last account waits for the confirmation of the
			// administrator: the module of the confirmations lists it.
			[4, 'System', '', 1, 0, 1],
			[5, 'Deleted', '', 1, 0, 1],
			[1, 'Admin', 'admin@example.test', 0, 0, 1],
			[2, 'TestUser', 'tester@example.test', 0, 0, 1],
			[3, 'SecondUser', 'second@example.test', 0, 0, 1],
			[6, 'PendingUser', 'pending@example.test', 0, 1, 0],
		];

		foreach ($users as [$id, $name, $email, $type, $status, $enabled]) {
			$this->insert('user', [
				'user_id'					=> $id,
				'user_name'					=> $name,
				'real_name'					=> $name === 'TestUser' ? 'Test User' : $name,
				'password'					=> '',
				'email'						=> $email,
				'account_status'			=> $status,
				'account_type'				=> $type,
				'enabled'					=> $enabled,
				'signup_time'				=> '2024-01-01 00:00:00',
				'change_password'			=> '',
				'user_ip'					=> '192.0.2.1',
				'email_confirm'				=> '',
				'last_visit'				=> '2024-01-02 00:00:00',
				'last_mark'					=> '2024-01-02 00:00:00',
				'login_count'				=> 1,
				'password_request_count'	=> 0,
				'failed_login_count'		=> 0,
				'total_pages'				=> 0,
				'total_revisions'			=> 0,
				'total_comments'			=> 0,
				'total_uploads'				=> 0,
			]);
		}

		// The settings of the users.
		foreach ([1, 2, 3, 6] as $id) {
			$this->insert('user_setting', [
				'user_id'					=> $id,
				'theme'						=> 'default',
				'user_lang'					=> 'en',
				'list_count'					=> 50,
				'menu_items'					=> 5,
				'dont_redirect'				=> 0,
				'send_watchmail'				=> 0,
				'show_files'					=> 1,
				'show_comments'				=> 1,
				'doubleclick_edit'			=> 1,
				'show_spaces'					=> 1,
				'autocomplete'				=> 0,
				'numerate_links'				=> 1,
				'diff_mode'					=> 3,
				'notify_minor_edit'			=> 1,
				'notify_page'				=> 2,
				'notify_comment'			=> 1,
				'allow_intercom'			=> 0,
				'allow_massemail'			=> 0,
				'hide_lastsession'			=> 0,
				'validate_ip'				=> 0,
				'wikiedit_toolbar'			=> '',
				'editor_height'				=> 400,
				'autosave_draft'				=> 0,
				'color_scheme'				=> 0,
				'syntax_highlighting'		=> 1,
				'live_preview'				=> 0,
				'zenmode'					=> 0,
				'widescreen_mode'			=> 0,
				'noid_pubs'					=> 0,
				'session_length'				=> 0,
				'timezone'					=> 'UTC',
				'date_preference'			=> 'default',
				'sorting_comments'			=> 0,
				'comments_offset'			=> 0,
			]);
		}
	}

	/**
	 * The groups of the fixture.
	 */
	private function seed_groups(): void
	{
		$groups = [
			[1, 'Admins', 'The administrators of the wiki', 1],
			[2, 'Moderator', 'The moderators of the wiki', 1],
			[3, 'Users', 'The users of the wiki', 0],
			[4, 'Reviewer', 'The reviewers of the wiki', 1],
		];

		foreach ($groups as [$id, $name, $description, $system]) {
			$this->insert('usergroup', [
				'group_id'		=> $id,
				'group_name'	=> $name,
				'description'	=> $description,
				'moderator_id'	=> 1,
				'created'		=> '2024-01-01 00:00:00',
				'is_system'		=> $system,
				'open'			=> 0,
				'active'		=> 1,
			]);
		}

		$members = [
			[1, 1],
			[2, 1],
			[3, 2],
			[3, 3],
			[4, 2],
		];

		foreach ($members as [$group, $user]) {
			$this->insert('usergroup_member', [
				'group_id'	=> $group,
				'user_id'	=> $user,
			]);
		}

		// The configuration holds the groups of the wiki and the aliases of
		// the groups, the rights of the pages name them.
		$this->config['groups'] = [
			'Admins'		=> [1],
			'Moderator'	=> [1],
			'Users'		=> [2, 3],
			'Reviewer'	=> [2],
		];

		// The members of a group are separated by the two characters "\n":
		// the settings of the production write them that way (see the
		// class of the settings) and the code of the wiki splits them
		// there.
		$this->config['aliases'] = [
			'Admins'		=> 'Admin',
			'Moderator'	=> 'Admin',
			'Users'		=> 'TestUser\nSecondUser',
			'Reviewer'	=> 'TestUser',
		];
	}

	/**
	 * The pages of the fixture.
	 */
	private function seed_pages(): void
	{
		$pages = [
			// id, tag, title, owner, user, cluster, deleted, comments, files, hits
			[1, 'HomePage', 'Home Page', 4, 4, '', 0, 0, 0, 10],
			[2, 'TestPage', 'Test Page', 2, 2, '', 0, 1, 1, 7],
			[3, 'TestPage/SubPage', 'Sub Page', 2, 2, '', 0, 0, 0, 3],
			[4, 'LinkingPage', 'Linking Page', 2, 2, '', 0, 0, 0, 5],
			[5, 'News/2024/01/FirstPost', 'First Post', 2, 2, 'News', 0, 0, 0, 4],
			[6, 'News/2024/01/SecondPost', 'Second Post', 3, 3, 'News', 0, 0, 0, 2],
			[7, 'Forum/Topic', 'A Topic', 2, 2, 'Forum', 0, 0, 0, 6],
			[8, 'Category/Test', 'Test', 4, 4, 'Category', 0, 0, 0, 0],
			[9, 'CommentedPage', 'Commented Page', 2, 2, '', 0, 1, 0, 1],
			[10, 'DeletedPage', 'Deleted Page', 2, 2, '', 1, 0, 0, 0],
			[11, 'Comment1', 'A comment', 2, 2, '', 0, 0, 0, 0],
			[12, 'WatchedPage', 'Watched Page', 3, 3, '', 0, 0, 0, 8],
			[13, 'News', 'News', 4, 4, '', 0, 0, 0, 0],
			[14, 'Forum', 'Forum', 4, 4, '', 0, 0, 0, 0],
			[15, 'Comment2', 'A comment of the sub page', 2, 2, '', 0, 0, 0, 0],
		];

		// The comments of the fixture: a comment knows the page that it
		// belongs to. The production names the comments of the wiki
		// "Comment<number>".
		$comment_on = [
			11	=> 2,
			15	=> 3,
		];

		foreach ($pages as [$id, $tag, $title, $owner, $user, $cluster, $deleted, $comments, $files, $hits]) {
			// The depth of a page is the number of the parts of its name,
			// the same way as the core counts them.
			$depth = count(explode('/', $tag));
			$parent = 0;

			if ($depth > 1) {
				$parts = explode('/', $tag);
				array_pop($parts);
				$parent_tag = implode('/', $parts);

				$parent_row = $this->load_single(
					'SELECT page_id FROM ' . $this->table_prefix . 'page WHERE tag = ' . $this->q($parent_tag)
				);

				$parent = $parent_row ? (int) $parent_row['page_id'] : 0;
			}

			// A comment lives in the cluster of the page that it comments.
			if (isset($comment_on[$id])) {
				$depth = 1;
				$parent = $comment_on[$id];
			}

			$body = 'The body of the page ' . $title . '.';

			// The table of the contents of the page: the formatter of the
			// wiki writes the entries of the table separated by <h-end>.
			$body_toc = '';

			if ($id === 2) {
				$body_toc =
					'first-heading<h-item>First heading<h-item>2<h-item>' . "<h-end>\n" .
					'second-heading<h-item>Second heading<h-item>3<h-item>' . "<h-end>\n" .
					'first-paragraph<h-item>(p)<h-item>' . IS_PARAGRAPH . '<h-item>' . "<h-end>\n";
			}

			$this->insert('page', [
				'page_id'			=> $id,
				// The number of the current version of the page. Every page of
				// the fixture was changed at least once: the versions that are
				// not the current one any more live in the table of the
				// revisions, the current one lives in the row of the page.
				// The page "TestPage" was changed twice.
				'version_id'		=> $id === 2 ? 3 : 2,
				'owner_id'			=> $owner,
				'user_id'			=> $user,
				'tag'				=> $tag,
				'title'				=> $title,
				'menu_tag'			=> $cluster === '' ? $tag : $cluster,
				'depth'				=> $depth,
				'parent_id'			=> $parent,
				'created'			=> '2024-01-01 00:00:00',
				'modified'			=> '2024-01-02 00:00:00',
				'body'				=> $body,
				'body_r'			=> '<p>' . $body . '</p>',
				'body_toc'			=> $body_toc,
				'formatting'		=> 'wacko',
				'edit_note'		=> '',
				'minor_edit'		=> 0,
				'page_size'		=> strlen($body),
				'license_id'		=> 0,
				'reviewed'			=> 0,
				'reviewed_time'	=> null,
				'reviewer_id'		=> 0,
				'ip'				=> '192.0.2.1',
				// The page was changed: the flag of the page says so.
				'latest'			=> 2,
				'handler'			=> 'page',
				'comment_on_id'	=> $comment_on[$id] ?? 0,
				'comments'			=> $comments,
				'files'				=> $files,
				// The counter of the versions of the page: the number of the
				// versions that the table of the revisions holds. The page
				// "TestPage" has two of them, the other pages have one.
				'revisions'		=> $id === 2 ? 2 : 1,
				'hits'				=> $hits,
				'theme'				=> 'default',
				'page_lang'			=> 'en',
				'commented'			=> $id === 9 ? '2024-01-03 00:00:00' : null,
				'description'		=> '',
				'keywords'			=> '',
				'footer_comments'	=> 1,
				'footer_files'		=> 1,
				'hide_toc'			=> 0,
				'hide_index'		=> 0,
				'tree_level'		=> 0,
				'show_menu_tag'		=> 0,
				'allow_rawhtml'		=> 0,
				'disable_safehtml'	=> 0,
				'typografica'		=> 0,
				'noindex'			=> 0,
				'deleted'			=> $deleted,
			]);
		}

		// The parents of the pages: the parent of a page is the page whose
		// name is the name of the page without its last part. The pages are
		// not written in the order of the tree of the wiki (the topic of the
		// forum comes before the forum itself), the parents are set after
		// every page is there.
		$this->seed_page_parents();
	}

	/**
	 * The parents of the pages of the fixture.
	 *
	 * The relation between a page and its parent is the relation of the
	 * core of the wiki (see Wacko::set_page_parents()): the fixture holds
	 * a wiki whose tree is in shape.
	 */
	private function seed_page_parents(): void
	{
		$pages = $this->load_all(
			'SELECT page_id, tag FROM ' . $this->table_prefix . 'page'
		);

		$ids = [];

		foreach ($pages as $page) {
			$ids[(string) $page['tag']] = (int) $page['page_id'];
		}

		foreach ($pages as $page) {
			$tag = (string) $page['tag'];
			$position = mb_strrpos($tag, '/');
			$parent_id = 0;

			if ($position !== false) {
				$parent_tag = mb_substr($tag, 0, $position);
				$parent_id = $ids[$parent_tag] ?? 0;
			}

			if ($parent_id !== (int) $this->parent_id_of((int) $page['page_id'])) {
				$this->sql_query(
					'UPDATE ' . $this->table_prefix . 'page SET parent_id = ' . $parent_id .
					' WHERE page_id = ' . (int) $page['page_id']
				);
			}
		}
	}

	/**
	 * The parent of a page of the fixture.
	 *
	 * @param int $page_id The id of the page.
	 *
	 * @return int The id of the parent of the page.
	 */
	private function parent_id_of(int $page_id): int
	{
		$row = $this->load_single(
			'SELECT parent_id FROM ' . $this->table_prefix . 'page ' .
			'WHERE page_id = ' . $page_id . ' LIMIT 1'
		);

		return (int) ($row['parent_id'] ?? 0);
	}

	/**
	 * The revisions of the pages of the fixture.
	 *
	 * The current version of a page lives in the row of the page: the table
	 * of the revisions holds the versions that are not the current one any
	 * more. The production writes a version into the table when the page
	 * changes, every page of the fixture was changed at least once.
	 *
	 * The page "TestPage" has a second version: the handler of the
	 * difference of two versions needs two versions to compare.
	 */
	private function seed_revisions(): void
	{
		$pages = $this->load_all(
			'SELECT * FROM ' . $this->table_prefix . 'page'
		);

		$revision_id = 0;

		foreach ($pages as $page) {
			$revision_id++;

			// The page "TestPage" has a second version: the handler of the
			// difference of two versions needs two versions to compare.
			if ((int) $page['page_id'] === 2) {
				$this->insert_revision($revision_id, $page, 1, '2024-01-01 00:00:00', 'The first version of the page Test Page.');
				$revision_id++;

				$this->insert_revision($revision_id, $page, 2, '2024-01-02 00:00:00', 'The second version of the page Test Page.');

				continue;
			}

			$this->insert_revision($revision_id, $page, 1, $page['modified'], $page['body']);
		}
	}

	/**
	 * Write a row into the table of the revisions of the wiki.
	 *
	 * @param int                  $revision_id The id of the revision.
	 * @param array<string, mixed> $page       The row of the page.
	 * @param int                  $version_id  The number of the version.
	 * @param string               $modified   The moment of the version.
	 * @param string               $body       The text of the version.
	 */
	private function insert_revision(int $revision_id, array $page, int $version_id, string $modified, string $body): void
	{
		$this->insert('revision', [
			'revision_id'		=> $revision_id,
			'page_id'			=> (int) $page['page_id'],
			'version_id'		=> $version_id,
			'owner_id'			=> (int) $page['owner_id'],
			'user_id'			=> (int) $page['user_id'],
			'tag'				=> $page['tag'],
			'title'				=> $page['title'],
			'menu_tag'			=> $page['menu_tag'],
			'created'			=> $page['created'],
			'modified'			=> $modified,
			'body'				=> $body,
			'body_r'			=> '<p>' . $body . '</p>',
			'formatting'		=> $page['formatting'],
			'edit_note'		=> $page['edit_note'],
			'minor_edit'		=> 0,
			'page_size'		=> strlen($body),
			'reviewed'			=> 0,
			'reviewed_time'		=> null,
			'reviewer_id'		=> 0,
			// The version is not the current one of the page any more.
			'latest'			=> 0,
			'ip'				=> $page['ip'],
			'handler'			=> $page['handler'],
			'comment_on_id'		=> (int) $page['comment_on_id'],
			'page_lang'		=> $page['page_lang'],
			'description'		=> $page['description'],
			'keywords'			=> $page['keywords'],
			'deleted'			=> 0,
		]);
	}

	/**
	 * The rights of the pages of the fixture.
	 *
	 * The production writes the rights of a page when the page is created
	 * (see get_acl_defaults() in the class of the engine). The topics of a
	 * forum are the exception: they get an empty list of the users that may
	 * create them, the action of the forum looks for that empty list.
	 *
	 * A comment is a page as well: it may be read by everybody who may
	 * read the page it comments and nobody else may write it.
	 */
	private function seed_acl(): void
	{
		$pages = $this->load_all(
			'SELECT page_id, tag, user_id, comment_on_id FROM ' . $this->table_prefix . 'page'
		);

		$names = $this->load_all(
			'SELECT user_id, user_name FROM ' . $this->table_prefix . 'user'
		);

		foreach ($pages as $page) {
			$topic = str_starts_with($page['tag'], $this->config['forum_cluster'] . '/');
			$comment = (int) $page['comment_on_id'] !== 0;

			foreach (['read' => '*', 'write' => '$', 'comment' => '$', 'create' => '$', 'upload' => ''] as $privilege => $list) {
				if ($comment && $privilege !== 'read') {
					// The comment may only be read.
					$list = '';
				}

				if ($topic && $privilege === 'create') {
					$list = '';
				}

				if ($topic && $privilege === 'write') {
					$list = $this->user_name($names, (int) $page['user_id']);
				}

				$this->insert('acl', [
					'page_id'		=> (int) $page['page_id'],
					'privilege'	=> $privilege,
					'list'			=> $list,
				]);
			}
		}
	}

	/**
	 * The name of a user of the fixture.
	 *
	 * @param array<int, array<string, mixed>> $users The rows of the users.
	 */
	private function user_name(array $users, int $user_id): string
	{
		foreach ($users as $user) {
			if ((int) $user['user_id'] === $user_id) {
				return (string) $user['user_name'];
			}
		}

		return '';
	}

	/**
	 * The links between the pages of the fixture.
	 */
	private function seed_links(): void
	{
		$links = [
			// from, to
			[2, 4],
			[4, 2],
			[3, 2],
		];

		foreach ($links as [$from, $to]) {
			$row = $this->load_single(
				'SELECT tag FROM ' . $this->table_prefix . 'page WHERE page_id = ' . (int) $to
			);
			$tag = (string) ($row['tag'] ?? '');

			$this->insert('page_link', [
				'from_page_id'	=> $from,
				'to_page_id'	=> $to,
				'to_tag'		=> $tag,
			]);
		}
	}

	/**
	 * The files of the fixture.
	 */
	private function seed_files(): void
	{
		$this->insert('file', [
			'file_id'			=> 1,
			'page_id'			=> 2,
			'user_id'			=> 2,
			'file_name'			=> 'photo.png',
			'file_lang'			=> 'en',
			'file_description'	=> 'A photo of the test',
			'caption'			=> '',
			'author'				=> 'TestUser',
			'source'				=> '',
			'source_url'			=> '',
			'license_id'			=> 0,
			'created'				=> '2024-01-01 00:00:00',
			'modified'			=> '2024-01-01 00:00:00',
			'file_size'			=> 1024,
			'picture_w'			=> 100,
			'picture_h'			=> 50,
			'file_ext'			=> 'png',
			'mime_type'			=> 'image/png',
			'file_hash'			=> '0123456789abcdef0123456789abcdef01234567',
			'deleted'				=> 0,
		]);

		// The file of the page "TestPage" is used by the page itself and by
		// the sub page of its cluster.
		$this->insert('file_link', [
			'file_link_id'	=> 1,
			'page_id'		=> 2,
			'file_id'		=> 1,
		]);

		$this->insert('file_link', [
			'file_link_id'	=> 2,
			'page_id'		=> 3,
			'file_id'		=> 1,
		]);
	}

	/**
	 * The categories of the fixture.
	 */
	private function seed_categories(): void
	{
		$this->insert('category', [
			'category_id'			=> 1,
			'parent_id'				=> 0,
			'category_lang'			=> 'en',
			'category'				=> 'Test',
			'category_description'	=> 'The category of the test',
		]);

		$this->insert('category_assignment', [
			'assignment_id'	=> 1,
			'category_id'		=> 1,
			'object_type_id'	=> OBJECT_PAGE,
			'object_id'		=> 2,
		]);
	}

	/**
	 * The watches of the fixture.
	 */
	private function seed_watches(): void
	{
		$this->insert('watch', [
			'watch_id'		=> 1,
			'user_id'		=> 2,
			'page_id'		=> 12,
			'comment_id'	=> 0,
			'pending'		=> 0,
			'watch_time'	=> '2024-01-02 00:00:00',
		]);
	}

	/**
	 * The referrers of the fixture.
	 *
	 * The pages of the fixture have two referrers: one of them is a page of
	 * the wiki, the other one is a site of the web.
	 */
	private function seed_referrers(): void
	{
		$referrers = [
			[1, 2, 'https://example.org/article', '2024-01-02 00:00:00'],
			[2, 2, 'https://www.example.net/other', '2024-01-03 00:00:00'],
			[3, 4, 'https://example.org/article', '2024-01-03 00:00:00'],
		];

		foreach ($referrers as [$id, $page, $referrer, $time]) {
			$this->insert('referrer', [
				'referrer_id'	=> $id,
				'page_id'		=> $page,
				'referrer'		=> $referrer,
				'referrer_time'	=> $time,
				'ip'			=> '192.0.2.1',
				'user_agent'	=> 'Mozilla/5.0',
			]);
		}
	}

	/**
	 * The bookmarks of the fixture.
	 */
	private function seed_menus(): void
	{
		// The bookmark of the user.
		$this->insert('menu', [
			'menu_id'		=> 1,
			'user_id'		=> 2,
			'page_id'		=> 2,
			'menu_lang'		=> 'en',
			'menu_title'	=> 'Test Page',
			'menu_position'	=> 1,
		]);

		// The bookmark of the wiki: the system user holds the bookmarks
		// that the wiki offers to everybody.
		$this->insert('menu', [
			'menu_id'		=> 2,
			'user_id'		=> 4,
			'page_id'		=> 2,
			'menu_lang'		=> 'en',
			'menu_title'	=> 'Default Page',
			'menu_position'	=> 1,
		]);
	}

	/**
	 * The log of the fixture.
	 */
	private function seed_log(): void
	{
		$this->insert('log', [
			'log_id'	=> 1,
			'log_time'	=> '2024-01-02 00:00:00',
			'level'		=> 0,
			'user_id'	=> 2,
			'ip'			=> '192.0.2.1',
			'message'	=> 'The page TestPage was created.',
		]);
	}
}
