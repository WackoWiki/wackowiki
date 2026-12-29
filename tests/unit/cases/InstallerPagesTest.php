<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the pages that every new wiki starts with.
 *
 * The installer of src/setup/ creates the pages of a new wiki, their
 * rights and their entries in the menu. A wiki whose pages are missing
 * or whose rights are wrong is broken from the very first minute, so the
 * seeding is tested against a real SQLite database.
 */
final class InstallerPagesTest extends SetupTestCase
{
	/**
	 * The prefix of the tables in the test.
	 */
	private const PREFIX = 'wackotest_';

	/**
	 * The configuration of a new wiki.
	 *
	 * @return array<string, mixed>
	 */
	private function wiki_config(): array
	{
		return [
			'language'				=> 'en',
			'is_update'				=> '0',
			'multilanguage'			=> 0,
			'allowed_languages'		=> '',
			'admin_name'			=> 'Admin',
			'root_page'				=> 'HomePage',
			'users_page'				=> 'Users',
			'tools_page'				=> 'Tools',
			'category_page'			=> 'Category',
			'groups_page'				=> 'Groups',
			'registration_page'		=> 'Registration',
			'password_page'			=> 'Password',
			'search_page'				=> 'Search',
			'login_page'				=> 'Login',
			'account_page'				=> 'Account',
			'changes_page'				=> 'Changes',
			'comments_page'			=> 'Comments',
			'whatsnew_page'			=> 'WhatsNew',
			'index_page'				=> 'Index',
			'random_page'				=> 'Random',
			'default_read_acl'		=> '*',
		];
	}

	/*
	 * The pages of a new wiki
	 */

	public function test_pages_of_a_new_wiki_are_created(): void
	{
		$database = $this->seeded_database($this->wiki_config());

		foreach ([
			'HomePage',
			'Users',
			'Users/Admin',
			'Users/Admin/Tools',
			'Category',
			'Groups',
			'Registration',
			'Password',
			'Search',
			'Login',
			'Account',
			'Changes',
			'Comments',
			'WhatsNew',
			'Index',
			'Random',
		] as $tag)
		{
			self::assertNotNull(
				$this->page($database, $tag),
				'The page ' . $tag . ' of a new wiki is missing.');
		}
	}

	public function test_pages_of_a_new_wiki_hold_their_title(): void
	{
		$database = $this->seeded_database($this->wiki_config());

		self::assertSame('Home Page', $this->page($database, 'HomePage')['title']);
		self::assertSame('Login', $this->page($database, 'Login')['title']);
		self::assertSame('Admin tools', $this->page($database, 'Users/Admin/Tools')['title']);
	}

	public function test_pages_of_a_new_wiki_hold_their_language(): void
	{
		$database = $this->seeded_database($this->wiki_config());

		self::assertSame('en', $this->page($database, 'HomePage')['page_lang']);
	}

	public function test_home_page_of_a_new_wiki_holds_welcome_text(): void
	{
		$database = $this->seeded_database($this->wiki_config());

		$page = $this->page($database, 'HomePage');

		self::assertStringContainsString('Welcome to your', (string) $page['body']);
		self::assertStringContainsString('wacko_logo.png', (string) $page['body']);
	}

	/*
	 * The rights of the pages
	 */

	public function test_public_pages_can_be_read_by_everybody(): void
	{
		$database = $this->seeded_database($this->wiki_config());

		foreach (['Login', 'Password', 'Registration'] as $tag)
		{
			self::assertSame(
				'*',
				$this->rights($database, $tag, 'read'),
				'The page ' . $tag . ' is not public.');
		}
	}

	public function test_other_pages_can_only_be_written_by_administrators(): void
	{
		$database = $this->seeded_database($this->wiki_config());

		foreach (['HomePage', 'Users', 'Search'] as $tag)
		{
			self::assertSame(
				'Admins',
				$this->rights($database, $tag, 'write'),
				'The page ' . $tag . ' can be written by everybody.');
		}
	}

	public function test_every_page_can_be_read_by_administrators(): void
	{
		$database = $this->seeded_database($this->wiki_config());

		self::assertSame('*', $this->rights($database, 'HomePage', 'read'));
	}

	/*
	 * The menu of a new wiki
	 */

	public function test_menu_of_a_new_wiki_has_entries_of_pages(): void
	{
		$database = $this->seeded_database($this->wiki_config());

		$titles = $this->menu_titles($database);

		self::assertContains('Changes', $titles);
		self::assertContains('Index', $titles);
		self::assertContains('Random', $titles);
	}

	public function test_menu_of_a_new_wiki_has_no_entry_without_a_page(): void
	{
		$database = $this->seeded_database($this->wiki_config());

		// Every entry of the menu has to point at a page that exists.
		$orphans = $database->querySingle(
			'SELECT COUNT(*) FROM ' . self::PREFIX . 'menu AS m
				LEFT JOIN ' . self::PREFIX . 'page AS p ON p.page_id = m.page_id
				WHERE p.page_id IS NULL');

		self::assertSame(0, (int) $orphans);
	}

	/*
	 * The pages of a wiki that is not new
	 */

	public function test_pages_are_not_created_twice(): void
	{
		$config = $this->wiki_config();

		$database = $this->seeded_database($config);

		$before = (int) $database->querySingle('SELECT COUNT(*) FROM ' . self::PREFIX . 'page');

		ob_start();
		$this->seed($database, $config);
		$output = (string) ob_get_clean();

		$after = (int) $database->querySingle('SELECT COUNT(*) FROM ' . self::PREFIX . 'page');

		self::assertSame($before, $after, 'The pages of a wiki have been created twice.');

		// The critical pages of a wiki that exists have to be reported,
		// otherwise a wiki with a broken home page goes unnoticed.
		self::assertStringContainsString('already exists', $output);
		self::assertStringContainsString('HomePage', $output);
	}

	/*
	 * A wiki with more than one language
	 */

	public function test_pages_of_other_languages_have_only_bookmarks(): void
	{
		$config = $this->wiki_config();
		$config['multilanguage'] = 1;
		$config['allowed_languages'] = 'en,de';

		$database = $this->empty_database();

		$this->seed_all($database, $config);

		// The pages of the language of the wiki are created, the other
		// language only gets the entries of the menu.
		self::assertNotNull($this->page($database, 'HomePage'));
		self::assertNull($this->page($database, 'Startseite'));

		// The menu has an entry for the language of the wiki and for the
		// other one.
		$languages = $this->menu_languages($database);

		self::assertContains('en', $languages);
		self::assertContains('de', $languages);
	}

	/*
	 * The helpers
	 */

	/**
	 * Seed a new wiki and return its database.
	 *
	 * @param array<string, mixed> $config The configuration of the wiki.
	 */
	private function seeded_database(array $config): SQLite3
	{
		$database = $this->empty_database();

		$this->seed($database, $config);

		return $database;
	}

	/**
	 * Create an empty database with the schema of the installer.
	 */
	private function empty_database(): SQLite3
	{
		$database = new SQLite3(':memory:');
		$database->enableExceptions(true);

		// The schema of the installer reads the prefix of the tables from
		// the configuration of the wiki.
		$config = [
			'table_prefix'	=> self::PREFIX,
			'db_charset'	=> '',
			'db_collation'	=> '',
			'db_engine'		=> 'SQLite3',
		];

		include dirname(__DIR__, 3) . '/src/setup/database/sqlite.php';

		foreach (get_defined_vars() as $name => $statement)
		{
			if (!is_string($statement) || !str_starts_with((string) $name, 'tbl_'))
			{
				continue;
			}

			if (str_ends_with((string) $name, '_drop'))
			{
				continue;
			}

			$database->exec($statement);
		}

		// The system user owns the pages of a new wiki, the administrator
		// owns the entries of the menu.
		$database->exec(
			'INSERT INTO ' . self::PREFIX . 'user (user_name, real_name) VALUES (\'System\', \'System\')');
		$database->exec(
			'INSERT INTO ' . self::PREFIX . 'user (user_name, real_name) VALUES (\'Admin\', \'Admin\')');

		return $database;
	}

	/**
	 * Seed the pages of a wiki.
	 *
	 * @param array<string, mixed> $config The configuration of the wiki.
	 */
	private function seed(SQLite3 $database, array $config): void
	{
		$GLOBALS['config_global'] = [
			'db_driver'		=> 'sqlite',
			'table_prefix'	=> self::PREFIX,
		];
		$GLOBALS['dblink_global'] = $database;
		$GLOBALS['config'] = $config;

		// The messages of the installer are needed to report a page that
		// exists already.
		$GLOBALS['translation'] = set_language($config['language']);

		$insert = $this->messages('en');

		if (!function_exists('insert_pages'))
		{
			// The file of the installer creates the pages of the wiki
			// when it is read. The language of the configuration is
			// unknown here, so nothing is created by reading it.
			$language = $config['language'];
			$config['language'] = 'xx';

			require dirname(__DIR__, 3) . '/src/setup/insert_pages.php';

			$config['language'] = $language;
		}

		insert_pages($insert, $config);
	}

	/**
	 * Seed the pages of a wiki the way the installer does it.
	 *
	 * @param array<string, mixed> $config The configuration of the wiki.
	 */
	private function seed_all(SQLite3 $database, array $config): void
	{
		$GLOBALS['config_global'] = [
			'db_driver'		=> 'sqlite',
			'table_prefix'	=> self::PREFIX,
		];
		$GLOBALS['dblink_global'] = $database;
		$GLOBALS['config'] = $config;
		$GLOBALS['translation'] = set_language($config['language']);

		if (!function_exists('insert_all_pages'))
		{
			$language = $config['language'];
			$config['language'] = 'xx';

			require dirname(__DIR__, 3) . '/src/setup/insert_pages.php';

			$config['language'] = $language;
		}

		insert_all_pages($config);
	}

	/**
	 * The messages of the pages of a language.
	 *
	 * @return array<string, mixed>
	 */
	private function messages(string $language): array
	{
		$insert = [];

		include dirname(__DIR__, 3) . '/src/setup/lang/inserts.' . $language . '.php';

		return $insert;
	}

	/**
	 * A page of the database.
	 *
	 * @return array<string, mixed>|null
	 */
	private function page(SQLite3 $database, string $tag): ?array
	{
		$statement = $database->prepare(
			'SELECT * FROM ' . self::PREFIX . 'page WHERE tag = :tag');

		$statement->bindValue(':tag', $tag, SQLITE3_TEXT);

		$result = $statement->execute();
		$row = $result->fetchArray(SQLITE3_ASSOC);

		$result->finalize();
		$statement->close();

		return $row === false ? null : $row;
	}

	/**
	 * The list that has the right of a page.
	 */
	private function rights(SQLite3 $database, string $tag, string $privilege): ?string
	{
		$statement = $database->prepare(
			'SELECT a.list FROM ' . self::PREFIX . 'acl AS a
				JOIN ' . self::PREFIX . 'page AS p ON p.page_id = a.page_id
				WHERE p.tag = :tag AND a.privilege = :privilege');

		$statement->bindValue(':tag', $tag, SQLITE3_TEXT);
		$statement->bindValue(':privilege', $privilege, SQLITE3_TEXT);

		$result = $statement->execute();
		$row = $result->fetchArray(SQLITE3_ASSOC);

		$result->finalize();
		$statement->close();

		return $row === false ? null : (string) $row['list'];
	}

	/**
	 * The titles of the menu of the wiki.
	 *
	 * @return array<int, string>
	 */
	private function menu_titles(SQLite3 $database): array
	{
		$titles = [];

		$result = $database->query('SELECT menu_title FROM ' . self::PREFIX . 'menu');

		while ($row = $result->fetchArray(SQLITE3_ASSOC))
		{
			$titles[] = (string) $row['menu_title'];
		}

		$result->finalize();

		return $titles;
	}

	/**
	 * The languages of the menu of the wiki.
	 *
	 * @return array<int, string>
	 */
	private function menu_languages(SQLite3 $database): array
	{
		$languages = [];

		$result = $database->query('SELECT DISTINCT menu_lang FROM ' . self::PREFIX . 'menu');

		while ($row = $result->fetchArray(SQLITE3_ASSOC))
		{
			$languages[] = (string) $row['menu_lang'];
		}

		$result->finalize();

		return $languages;
	}
}
