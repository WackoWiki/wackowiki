<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The foundation of the suite: the wiki of the tests.
 *
 * Every stage of the plan that needs a wiki builds it the same way: the
 * factory of the wiki (`TestWiki`) creates the database of the wiki (SQLite in
 * the memory of the process, the schema of the production and the rows of the
 * fixture), the HTTP layer of the tests and the engine of the wiki.
 *
 * The tests of this file pin the exit criterion of the stage 0 of the plan:
 * a test boots a wiki against SQLite in memory with three lines of code.
 */
final class FoundationTest extends UnitTestCase
{
	public function test_a_wiki_boots_against_sqlite_in_memory_with_three_lines_of_code(): void
	{
		// The three lines of the exit criterion of the stage 0.
		$database = new fixture_database();
		$http = new unit_test_http();
		$engine = new Wacko($database, $http);

		// The wiki answers: the engine asks the database for the page.
		$page = $engine->load_page('TestPage');

		self::assertNotNull($page, 'The wiki of the test has no page.');
		self::assertSame('TestPage', $page['tag']);
		// The database of the wiki has no file: it lives in the memory of
		// the process.
		self::assertSame('', $database->database_file(), 'The database of the wiki is not in the memory.');
	}

	public function test_factory_of_wiki_builds_a_wiki_with_its_users_groups_and_pages(): void
	{
		$wiki = new TestWiki();

		// The users of the wiki.
		$user = $wiki->database->load_single(
			'SELECT * FROM ' . $wiki->database->table_prefix . 'user ' .
			'WHERE user_name = ' . $wiki->database->q('TestUser') . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($user, 'The wiki of the test has no user.');
		self::assertSame('tester@example.test', $user['email']);

		// The groups of the wiki.
		$group = $wiki->database->load_single(
			'SELECT * FROM ' . $wiki->database->table_prefix . 'usergroup ' .
			'WHERE group_name = ' . $wiki->database->q('Users') . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($group, 'The wiki of the test has no group.');

		// The pages of the wiki.
		self::assertNotNull($wiki->page_row('TestPage'), 'The wiki of the test has no page.');
		self::assertGreaterThan(0, $wiki->page_id('TestPage'));

		// The rights of the pages of the wiki.
		$rights = $wiki->database->load_all(
			'SELECT privilege, list FROM ' . $wiki->database->table_prefix . 'acl ' .
			'WHERE page_id = ' . $wiki->page_id('TestPage')
		);

		self::assertNotSame([], $rights, 'The pages of the wiki have no rights.');
	}

	public function test_factory_of_wiki_removes_wiki_again(): void
	{
		$wiki = new TestWiki();

		$database = $wiki->database;

		self::assertNotNull($database->load_single(
			'SELECT * FROM ' . $database->table_prefix . 'page LIMIT 1'
		));

		$wiki->dispose();

		// The database of the wiki is closed: it does not answer any more.
		$this->expectException(Error::class);

		$database->load_single('SELECT * FROM ' . $database->table_prefix . 'page LIMIT 1');
	}

	public function test_factory_of_wiki_removes_files_of_attachments(): void
	{
		$wiki = new TestWiki();

		$file = UPLOAD_LOCAL_DIR . '/the-file-of-the-test.txt';

		file_put_contents($file, 'the content of the file');

		self::assertFileExists($file);

		$wiki->dispose();

		self::assertFileDoesNotExist($file, 'The file of the test is still there.');
	}

	/**
	 * The wiki of the tests holds the versions of the pages the way the
	 * production does: the current version of a page lives in the row of the
	 * page, the versions that are not the current one any more live in the
	 * table of the revisions.
	 *
	 * The fixture is the base of every test of the suite: a fixture that
	 * does not know the shape of the production hides the defects of the
	 * core behind wrong rows.
	 */
	public function test_wiki_of_tests_holds_versions_of_pages_like_production(): void
	{
		$wiki = new TestWiki();

		$page = $wiki->page_row('TestPage');

		self::assertNotNull($page, 'The wiki of the test has no page.');

		// The current version of the page: the page was changed twice.
		self::assertSame(3, (int) $page['version_id'], 'The current version of the page is wrong.');
		self::assertSame(2, (int) $page['latest'], 'The flag of the current version of the page is wrong.');

		// The versions that are not the current one any more: they are older
		// than the current version and they are not the current one.
		$versions = $wiki->database->load_all(
			'SELECT version_id, latest FROM ' . $wiki->database->table_prefix . 'revision ' .
			'WHERE page_id = ' . $wiki->page_id('TestPage') . ' ' .
			'ORDER BY version_id ASC'
		);

		self::assertCount(2, $versions, 'The page does not have its versions.');
		self::assertSame(1, (int) $versions[0]['version_id'], 'The first version of the page is wrong.');
		self::assertSame(2, (int) $versions[1]['version_id'], 'The second version of the page is wrong.');
		self::assertSame(0, (int) $versions[0]['latest'], 'A version of the page is the current one.');
		self::assertSame(0, (int) $versions[1]['latest'], 'A version of the page is the current one.');

		// The counter of the versions of the page is the number of the
		// versions that the table of the revisions holds.
		self::assertSame(
			count($versions),
			(int) $page['revisions'],
			'The counter of the versions of the page is wrong.'
		);
	}
}
