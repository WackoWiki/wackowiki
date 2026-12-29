<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the categories of the wiki.
 *
 * A category is a label of a language: the visitor assigns the categories to
 * the pages and to the files, the core keeps the assignments, counts the
 * pages of every category and shows the categories of the page of the
 * request.
 *
 * The group holds the categories of an object, the list of the categories of
 * a language, the form of the categories, the saving and the removal of the
 * assignments and the action of the categories.
 */
final class CoreCategoryTest extends CoreTestCase
{
	use RunsActions;

	/**
	 * The rows of the assignments of the categories of an object.
	 *
	 * @param int $object_id The id of the object.
	 * @param int $type_id   The type of the object.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function assignments(int $object_id, int $type_id): array
	{
		return $this->database->load_all(
			'SELECT * FROM ' . $this->database->table_prefix . 'category_assignment ' .
			'WHERE object_id = ' . $object_id . ' ' .
				'AND object_type_id = ' . $type_id . ' ' .
			'ORDER BY assignment_id'
		);
	}

	/**
	 * The names of the categories of an object.
	 *
	 * @param int $object_id The id of the object.
	 * @param int $type_id   The type of the object.
	 *
	 * @return array<int, string>
	 */
	private function category_names(int $object_id, int $type_id): array
	{
		return array_map('strval', array_column($this->assignments($object_id, $type_id), 'category'));
	}

	/**
	 * Add a category to the wiki of the fixture.
	 *
	 * @param string $name      The name of the category.
	 * @param string $lang      The language of the category.
	 * @param int    $parent_id The id of the category of the parent.
	 */
	private function add_category(string $name, string $lang = 'en', int $parent_id = 0): int
	{
		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'category ' .
				'(parent_id, category_lang, category, category_description) ' .
			'VALUES (' . $parent_id . ', ' . $this->database->q($lang) . ', ' .
				$this->database->q($name) . ', ' . $this->database->q('The category ' . $name) . ')'
		);

		$row = $this->database->load_single(
			'SELECT category_id FROM ' . $this->database->table_prefix . 'category ' .
			'WHERE category = ' . $this->database->q($name) . ' ' .
				'AND category_lang = ' . $this->database->q($lang) . ' ' .
			'LIMIT 1'
		);

		return (int) ($row['category_id'] ?? 0);
	}

	/**
	 * Assign a category to an object of the wiki of the fixture.
	 *
	 * @param int $category_id The id of the category.
	 * @param int $object_id   The id of the object.
	 * @param int $type_id     The type of the object.
	 */
	private function assign(int $category_id, int $object_id, int $type_id): void
	{
		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'category_assignment ' .
				'(category_id, object_id, object_type_id) ' .
			'VALUES (' . $category_id . ', ' . $object_id . ', ' . $type_id . ')'
		);
	}

	/*
	 * The categories of an object
	 */

	public function test_core_loads_categories_of_page(): void
	{
		$categories = $this->engine->load_categories($this->page_id('TestPage'), OBJECT_PAGE);

		self::assertCount(1, $categories, 'The core did not load the category of the page.');
		self::assertSame('Test', (string) $categories[0]['category']);
	}

	public function test_core_loads_no_categories_for_page_without_them(): void
	{
		$categories = $this->engine->load_categories($this->page_id('LinkingPage'), OBJECT_PAGE);

		self::assertSame([], $categories, 'The core loaded categories for a page without them.');
	}

	public function test_core_keeps_categories_of_page_and_of_file_apart(): void
	{
		// The file 1 and the page 1 have the same id: the core must not
		// show the categories of the file for the page.
		$this->assign(1, 1, OBJECT_FILE);

		$categories = $this->engine->load_categories(1, OBJECT_PAGE);

		self::assertSame([], $categories, 'The core loaded the categories of the file for the page.');
	}

	public function test_core_loads_categories_of_file(): void
	{
		$this->assign(1, 1, OBJECT_FILE);

		$categories = $this->engine->load_categories(1, OBJECT_FILE);

		self::assertCount(1, $categories, 'The core did not load the category of the file.');
		self::assertSame('Test', (string) $categories[0]['category']);
	}

	public function test_core_loads_categories_of_every_type_of_object(): void
	{
		// A type of 0 asks for the categories of the object, whatever the
		// type of the object is.
		$this->assign(1, 1, OBJECT_FILE);

		$categories = $this->engine->load_categories(1, 0);

		self::assertCount(1, $categories, 'The core did not load the categories of the object.');
	}

	/*
	 * The cache of the categories
	 */

	public function test_core_keeps_categories_of_pages_in_its_cache(): void
	{
		$this->engine->preload_categories([$this->page_id('TestPage'), $this->page_id('LinkingPage')]);

		$categories = $this->engine->load_categories($this->page_id('TestPage'), OBJECT_PAGE);

		self::assertCount(1, $categories, 'The cache of the core does not hold the categories of the page.');
	}

	public function test_core_keeps_no_categories_in_its_cache_for_page_without_them(): void
	{
		$this->engine->preload_categories([$this->page_id('LinkingPage')]);

		$categories = $this->engine->load_categories($this->page_id('LinkingPage'), OBJECT_PAGE);

		self::assertSame([], $categories, 'The cache of the core holds categories for a page without them.');
	}

	public function test_core_loads_categories_of_pages_only_once(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->preload_categories([$page_id]);
		$this->engine->preload_categories([$page_id]);

		$categories = $this->engine->load_categories($page_id, OBJECT_PAGE);

		self::assertCount(1, $categories, 'The core holds the categories of the page twice.');
	}

	public function test_core_does_nothing_when_it_preloads_no_pages(): void
	{
		$this->engine->preload_categories([]);

		self::assertSame([], $this->engine->category_cache, 'The core cached the categories of no page.');
	}

	/*
	 * The categories of the page of the request
	 */

	public function test_core_collects_categories_of_page_that_it_shows(): void
	{
		$this->show_page('TestPage');

		self::assertArrayHasKey(OBJECT_PAGE, $this->engine->categories, 'The core did not collect the categories of the page.');
		self::assertSame(['Test'], array_values($this->engine->categories[OBJECT_PAGE]));
	}

	public function test_core_collects_no_categories_for_page_without_them(): void
	{
		$this->show_page('LinkingPage');

		self::assertSame([], $this->engine->categories[OBJECT_PAGE] ?? [], 'The core collected categories for a page without them.');
	}

	/*
	 * The names of the categories
	 */

	public function test_core_names_categories_of_page(): void
	{
		$out = $this->engine->get_categories($this->page_id('TestPage'), OBJECT_PAGE);

		self::assertIsString($out, 'The core did not name the categories of the page.');
		self::assertStringContainsString('>Test</a>', $out, 'The core did not name the category of the page.');
	}

	public function test_core_names_no_categories_for_page_without_them(): void
	{
		$out = $this->engine->get_categories($this->page_id('LinkingPage'), OBJECT_PAGE);

		self::assertFalse($out, 'The core named categories for a page without them.');
	}

	public function test_core_names_selected_category_without_a_link(): void
	{
		$_GET = ['category_id' => 1];

		$out = $this->engine->get_categories($this->page_id('TestPage'), OBJECT_PAGE);

		self::assertIsString($out, 'The core did not name the categories of the page.');
		self::assertStringContainsString('<span class="tag" rel="tag">Test</span>', $out, 'The core named the selected category with a link.');
	}

	/*
	 * The list of the categories of a language
	 */

	public function test_core_lists_categories_of_language(): void
	{
		$categories = $this->engine->get_categories_list('en');

		self::assertIsArray($categories, 'The core did not list the categories of the language.');
		self::assertArrayHasKey(1, $categories, 'The list of the categories does not hold the category of the fixture.');
		self::assertSame('Test', $categories[1]['category']);
	}

	public function test_core_lists_no_categories_of_another_language(): void
	{
		$categories = $this->engine->get_categories_list('de');

		self::assertFalse($categories, 'The core listed the categories of another language.');
	}

	public function test_core_counts_pages_of_category(): void
	{
		$categories = $this->engine->get_categories_list('en', false, '');

		self::assertIsArray($categories, 'The core did not list the categories of the language.');
		self::assertSame(1, (int) $categories[1]['n'], 'The core did not count the pages of the category.');
	}

	public function test_core_does_not_count_removed_pages_of_category(): void
	{
		// The page "DeletedPage" has the category of the fixture as well.
		$this->assign(1, $this->page_id('DeletedPage'), OBJECT_PAGE);

		$categories = $this->engine->get_categories_list('en', false, '');

		self::assertIsArray($categories, 'The core did not list the categories of the language.');
		self::assertSame(1, (int) $categories[1]['n'], 'The core counted the pages that have been removed.');
	}

	public function test_core_counts_pages_of_category_of_cluster(): void
	{
		// The page "TestPage/SubPage" gets the category of the fixture: the
		// cluster of the root holds the root itself and the page below it.
		$this->assign(1, $this->page_id('TestPage/SubPage'), OBJECT_PAGE);

		$categories = $this->engine->get_categories_list('en', false, 'TestPage');

		self::assertIsArray($categories, 'The core did not list the categories of the language.');
		self::assertSame(2, (int) $categories[1]['n'], 'The core did not count the pages of the cluster.');
	}

	public function test_core_counts_pages_of_category_of_other_clusters(): void
	{
		// The page "LinkingPage" gets the category of the fixture: it does
		// not belong to the cluster of the root.
		$this->assign(1, $this->page_id('LinkingPage'), OBJECT_PAGE);

		$categories = $this->engine->get_categories_list('en', false, 'TestPage');

		self::assertIsArray($categories, 'The core did not list the categories of the language.');
		self::assertSame(1, (int) $categories[1]['n'], 'The core counted the pages of another cluster.');
	}

	public function test_core_groups_categories_under_their_parent(): void
	{
		$child_id = $this->add_category('Child', 'en', 1);

		$categories = $this->engine->get_categories_list('en');

		self::assertIsArray($categories, 'The core did not list the categories of the language.');
		self::assertArrayNotHasKey($child_id, $categories, 'The core did not group the category under its parent.');
		self::assertArrayHasKey($child_id, $categories[1]['child'] ?? [], 'The core did not group the category under its parent.');
	}

	/*
	 * The form of the categories
	 */

	public function test_form_of_categories_holds_categories_of_language(): void
	{
		$out = $this->engine->show_category_form('en');

		self::assertStringContainsString('name="category1"', $out, 'The form of the categories does not hold the category of the fixture.');
		self::assertStringContainsString('>Test</strong>', $out, 'The form of the categories does not name the category of the fixture.');
	}

	public function test_form_of_categories_holds_no_categories_of_another_language(): void
	{
		$out = $this->engine->show_category_form('de');

		self::assertStringNotContainsString('name="category1"', $out, 'The form of the categories holds the categories of another language.');
	}

	public function test_form_of_categories_checks_categories_of_page(): void
	{
		$out = $this->engine->show_category_form('en', $this->page_id('TestPage'), OBJECT_PAGE);

		self::assertStringContainsString('name="category1" value="set" checked', $out, 'The form of the categories does not check the category of the page.');
	}

	public function test_form_of_categories_checks_no_categories_of_other_page(): void
	{
		$out = $this->engine->show_category_form('en', $this->page_id('LinkingPage'), OBJECT_PAGE);

		self::assertStringNotContainsString('checked', $out, 'The form of the categories checks the category of another page.');
	}

	public function test_form_of_categories_checks_pre_selected_categories(): void
	{
		$out = $this->engine->show_category_form('en', null, null, false, true, [1]);

		self::assertStringContainsString('name="category1" value="set" checked', $out, 'The form of the categories does not check the pre-selected category.');
	}

	/*
	 * The saving of the categories
	 */

	public function test_core_saves_selected_categories(): void
	{
		$_POST = ['category1' => 'set'];

		$saved = $this->engine->save_categories_list($this->page_id('LinkingPage'), OBJECT_PAGE);

		self::assertTrue($saved, 'The core did not save the selected category.');
		self::assertCount(1, $this->assignments($this->page_id('LinkingPage'), OBJECT_PAGE));
	}

	public function test_core_saves_no_categories_without_a_selection(): void
	{
		$_POST = [];

		$saved = $this->engine->save_categories_list($this->page_id('LinkingPage'), OBJECT_PAGE);

		self::assertFalse($saved, 'The core saved categories without a selection.');
		self::assertSame([], $this->assignments($this->page_id('LinkingPage'), OBJECT_PAGE));
	}

	public function test_core_saves_no_categories_of_another_object(): void
	{
		$_POST = ['category1' => 'set'];

		$this->engine->save_categories_list($this->page_id('LinkingPage'), OBJECT_PAGE);

		self::assertCount(1, $this->assignments($this->page_id('LinkingPage'), OBJECT_PAGE), 'The core did not save the category of the page.');
		self::assertSame([], $this->assignments($this->page_id('TestPage/SubPage'), OBJECT_PAGE), 'The core saved the category of another page.');
	}

	public function test_core_saves_no_categories_in_dry_run(): void
	{
		$_POST = ['category1' => 'set'];

		$saved = $this->engine->save_categories_list($this->page_id('LinkingPage'), OBJECT_PAGE, true);

		self::assertTrue($saved, 'The core did not accept the selection of the dry run.');
		self::assertSame([], $this->assignments($this->page_id('LinkingPage'), OBJECT_PAGE), 'The core saved the categories in the dry run.');
	}

	public function test_core_saves_categories_of_type_of_object(): void
	{
		$_POST = ['category1' => 'set'];

		$this->engine->save_categories_list(1, OBJECT_FILE);

		self::assertCount(1, $this->assignments(1, OBJECT_FILE), 'The core did not save the category of the file.');
		self::assertSame([], $this->assignments(1, OBJECT_PAGE), 'The core saved the category of the file for the page.');
	}

	/*
	 * The removal of the categories
	 */

	public function test_core_removes_categories_of_object(): void
	{
		$removed = $this->engine->remove_category_assignments($this->page_id('TestPage'), OBJECT_PAGE);

		self::assertTrue($removed, 'The core did not remove the categories of the page.');
		self::assertSame([], $this->assignments($this->page_id('TestPage'), OBJECT_PAGE));
	}

	public function test_core_keeps_categories_of_other_objects(): void
	{
		// The file 1 gets the category of the fixture as well.
		$this->assign(1, 1, OBJECT_FILE);

		$this->engine->remove_category_assignments($this->page_id('TestPage'), OBJECT_PAGE);

		self::assertCount(1, $this->assignments(1, OBJECT_FILE), 'The core removed the categories of another object.');
	}

	public function test_core_keeps_categories_of_file_with_same_id(): void
	{
		// The file 2 and the page "TestPage" have the same id.
		$this->assign(1, 2, OBJECT_FILE);

		$this->engine->remove_category_assignments($this->page_id('TestPage'), OBJECT_PAGE);

		self::assertCount(1, $this->assignments(2, OBJECT_FILE), 'The core removed the categories of the file with the same id.');
	}

	public function test_core_removes_categories_of_page(): void
	{
		$removed = $this->engine->remove_page_categories('TestPage');

		self::assertTrue($removed, 'The core did not remove the categories of the page.');
		self::assertSame([], $this->assignments($this->page_id('TestPage'), OBJECT_PAGE));
	}

	public function test_core_removes_categories_of_cluster(): void
	{
		$this->assign(1, $this->page_id('TestPage/SubPage'), OBJECT_PAGE);

		$this->engine->remove_page_categories('TestPage', true);

		self::assertSame([], $this->assignments($this->page_id('TestPage'), OBJECT_PAGE), 'The core did not remove the categories of the page.');
		self::assertSame([], $this->assignments($this->page_id('TestPage/SubPage'), OBJECT_PAGE), 'The core did not remove the categories of the pages below the root.');
	}

	public function test_core_keeps_categories_of_other_clusters(): void
	{
		// The page "LinkingPage" gets the category of the fixture as well.
		$this->assign(1, $this->page_id('LinkingPage'), OBJECT_PAGE);

		$this->engine->remove_page_categories('TestPage', true);

		self::assertCount(1, $this->assignments($this->page_id('LinkingPage'), OBJECT_PAGE), 'The core removed the categories of another cluster.');
	}

	public function test_core_keeps_categories_of_file_with_same_id_of_page(): void
	{
		// The file 2 and the page "TestPage" have the same id.
		$this->assign(1, 2, OBJECT_FILE);

		$this->engine->remove_page_categories('TestPage');

		self::assertCount(1, $this->assignments(2, OBJECT_FILE), 'The core removed the categories of the file with the same id.');
	}

	public function test_core_removes_no_categories_without_a_page(): void
	{
		$removed = $this->engine->remove_page_categories('');

		self::assertFalse($removed, 'The core removed the categories of no page.');
	}

	/*
	 * The action of the categories
	 */

	/**
	 * The action of the categories with the parameters of a request.
	 *
	 * @param array<string, mixed> $params The parameters of the request.
	 */
	private function category_action(array $params): string
	{
		$_GET = $params;
		$_REQUEST = $params;

		return $this->run_action($this->engine, 'category', $params);
	}

	public function test_action_of_categories_lists_categories(): void
	{
		$this->show_page('TestPage');

		$output = $this->category_action(['lang' => 'en']);

		self::assertStringContainsString('Test', $output, 'The action of the categories does not list the categories.');
	}

	public function test_action_of_categories_shows_pages_of_category(): void
	{
		$this->show_page('TestPage');

		$output = $this->category_action(['category_id' => 1]);

		self::assertStringContainsString('Test Page', $output, 'The action of the categories does not show the pages of the category.');
	}

	public function test_action_of_categories_keeps_type_of_object(): void
	{
		$this->show_page('TestPage');

		// The visitor looks at the files of the wiki in the cluster of the
		// page: the action must not change the type of the object to the
		// pages. The list of the categories holds the second category of
		// the page, its link keeps the type of the object.
		$another = $this->add_category('Another');

		$this->assign($another, $this->page_id('TestPage'), OBJECT_PAGE);

		$output = $this->category_action([
			'category_id'	=> 1,
			'type_id'		=> OBJECT_FILE,
			'tag'			=> 'TestPage',
		]);

		self::assertStringContainsString('type_id=2', $output, 'The action of the categories changed the type of the object.');
	}

	public function test_action_of_categories_without_a_page_of_request(): void
	{
		// The action of the categories may run without a page of the
		// request: the language of the visitor is the language of the
		// categories.
		$output = $this->category_action([]);

		self::assertStringContainsString('Test', $output, 'The action of the categories does not list the categories.');
	}
}
