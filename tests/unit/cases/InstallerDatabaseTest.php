<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/setup/common.php';

/**
 * Unit tests for the installation of the database.
 *
 * The installer creates the schema of the wiki, its configuration and its
 * default pages. A wiki with a broken database does not start at all, so
 * the installation is tested against a real SQLite database.
 */
final class InstallerDatabaseTest extends UnitTestCase
{
	/**
	 * The password of the lock file of the installer.
	 */
	private const PASSWORD = 'the password';

	/**
	 * The file of the database of the wiki.
	 */
	private const DATABASE = 'file/data/.ht.sqlite';

	/**
	 * The directory of the site of the installer.
	 */
	private string $site = '';

	protected function setUp(): void
	{
		parent::setUp();

		$this->site = $this->temporary_directory('installer');

		InstallerProcess::prepare($this->site);
		InstallerProcess::lock($this->site, self::PASSWORD);
	}

	/*
	 * The database of a new wiki
	 */

	public function test_database_of_a_new_wiki_is_created(): void
	{
		$result = $this->install();

		self::assertSame('', $result['stderr'], 'The installer has written an error.');
		self::assertFileExists($this->site . '/' . self::DATABASE);
	}

	public function test_database_of_a_new_wiki_has_tables_of_wiki(): void
	{
		$this->install();

		$database = $this->database();

		foreach (['page', 'user', 'acl', 'menu', 'config', 'revision', 'file'] as $table)
		{
			self::assertContains(
				$table,
				$this->tables($database),
				'The table ' . $table . ' is missing in the database of the wiki.');
		}
	}

	public function test_database_of_a_new_wiki_has_mail_queue(): void
	{
		$this->install();

		self::assertContains('mail_queue', $this->tables($this->database()));
	}

	public function test_database_of_a_new_wiki_has_users_of_wiki(): void
	{
		$this->install();

		$database = $this->database();

		$users = $this->names($database, 'user');

		self::assertContains('System', $users);
		self::assertContains('Deleted', $users);
		self::assertContains('Admin', $users);
	}

	public function test_database_of_a_new_wiki_has_groups_of_wiki(): void
	{
		$this->install();

		$database = $this->database();

		$groups = $this->names($database, 'usergroup', 'group_name');

		self::assertContains('Admins', $groups);
		self::assertContains('Moderator', $groups);
		self::assertContains('Reviewer', $groups);
	}

	public function test_administrator_is_a_member_of_administrators(): void
	{
		$this->install();

		$database = $this->database();

		$members = $database->querySingle(
			'SELECT COUNT(*) FROM usergroup_member AS m
				JOIN usergroup AS g ON g.group_id = m.group_id
				JOIN user AS u ON u.user_id = m.user_id
				WHERE g.group_name = \'Admins\' AND u.user_name = \'Admin\'');

		self::assertSame(1, (int) $members);
	}

	public function test_database_of_a_new_wiki_has_configuration_of_wiki(): void
	{
		$this->install();

		$database = $this->database();

		$statement = $database->prepare('SELECT config_value FROM config WHERE config_name = :name');
		$statement->bindValue(':name', 'site_name', SQLITE3_TEXT);

		$result = $statement->execute();
		$row = $result->fetchArray(SQLITE3_ASSOC);

		$result->finalize();
		$statement->close();

		self::assertNotNull($row, 'The configuration of the wiki is missing in the database.');
		self::assertSame('MyWikiSite', (string) $row['config_value']);
	}

	public function test_database_of_a_new_wiki_has_pages_of_wiki(): void
	{
		$this->install();

		$database = $this->database();

		$pages = $this->names($database, 'page', 'tag');

		self::assertContains('HomePage', $pages);
		self::assertContains('Login', $pages);
		self::assertContains('Users/Admin', $pages);
	}

	public function test_database_of_a_new_wiki_has_rights_of_wiki(): void
	{
		$this->install();

		$database = $this->database();

		$rights = $database->querySingle(
			'SELECT COUNT(*) FROM acl AS a
				JOIN page AS p ON p.page_id = a.page_id
				WHERE p.tag = \'Login\' AND a.privilege = \'read\' AND a.list = \'*\'');

		self::assertSame(1, (int) $rights);
	}

	public function test_installation_of_database_reports_no_error(): void
	{
		$result = $this->install();

		self::assertStringNotContainsString('class="cross"', $result['stdout'], 'The installer has reported an error.');
	}

	/*
	 * The helpers
	 */

	/**
	 * Run the installer until it installs the database.
	 *
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	private function install(): array
	{
		$token = generate_secure_token(self::PASSWORD);

		return InstallerProcess::run($this->site, ['installAction' => 'install-database'], [
			'config'	=> ['auth' => $token],
			'password'	=> 'the password of the administrator',
		], [
			'base_url'		=> 'https://example.org/wiki/',
			'tls'			=> false,
			'language'		=> 'en',
			'is_update'		=> '0',
			'db_driver'		=> 'sqlite',
			'sqlite_db_path'	=> 0,
			'admin_name'	=> 'Admin',
			'admin_email'	=> 'admin@example.org',
		]);
	}

	/**
	 * The database of the wiki.
	 */
	private function database(): SQLite3
	{
		$database = new SQLite3($this->site . '/' . self::DATABASE);
		$database->enableExceptions(true);

		return $database;
	}

	/**
	 * The tables of the database.
	 *
	 * @return array<int, string>
	 */
	private function tables(SQLite3 $database): array
	{
		$tables = [];

		$result = $database->query(
			'SELECT name FROM sqlite_master WHERE type = \'table\' AND name NOT LIKE \'sqlite_%\'');

		while ($row = $result->fetchArray(SQLITE3_ASSOC))
		{
			$tables[] = (string) $row['name'];
		}

		$result->finalize();

		return $tables;
	}

	/**
	 * The names in a table of the database.
	 *
	 * @return array<int, string>
	 */
	private function names(SQLite3 $database, string $table, string $column = 'user_name'): array
	{
		$names = [];

		$result = $database->query('SELECT ' . $column . ' FROM ' . $table);

		while ($row = $result->fetchArray(SQLITE3_ASSOC))
		{
			$names[] = (string) $row[$column];
		}

		$result->finalize();

		return $names;
	}
}
