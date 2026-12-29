<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the actions of the search and of the tags.
 *
 * The group holds the actions that a visitor uses to find a page: the
 * search itself, the cloud of the tags, the categories of the wiki and the
 * browser of the categories.
 */
final class ActionSearchTest extends ActionTestCase
{
	public function test_search_without_a_phrase_shows_form(): void
	{
		$output = $this->request('search');

		self::assertStringContainsString('<form action="/?page=TestPage" method="get" name="search">', $output);
		self::assertStringContainsString('name="phrase"', $output);
		self::assertStringContainsString('Search for:', $output);
	}

	public function test_search_form_shows_name_of_every_language(): void
	{
		// The catalogue of the language of the visitor knows every language
		// of the wiki: the name of the language is the name of the visitor.
		$this->database->multilanguage = 1;
		$this->http->languages = ['en' => 'en', 'bn' => 'bn'];
		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'en';

		$output = $this->request('search');

		self::assertStringContainsString('>Bengalisch (bn)</option>', $output);
	}

	public function test_search_finds_pages_of_phrase(): void
	{
		$output = $this->request('search', ['phrase' => 'test']);

		self::assertStringContainsString('Search results for', $output);
		self::assertStringContainsString('<strong>test</strong>', $output);

		// The page of the fixture and its sub page hold the phrase.
		self::assertStringContainsString('href="/?page=TestPage"', $output);
		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output);
	}

	public function test_search_finds_comment_of_page(): void
	{
		// The comments of the wiki are named "Comment<number>", the search
		// finds them by their title and by their body.
		$output = $this->request('search', ['phrase' => 'comment']);

		self::assertStringContainsString('href="/?page=Comment1"', $output);
	}

	public function test_search_marks_phrase_in_body(): void
	{
		$output = $this->request('search', ['phrase' => 'test']);

		self::assertStringContainsString('<mark class=\'highlight\'>Test</mark>', $output);
	}

	public function test_search_of_titles_finds_page(): void
	{
		$output = $this->request('search', ['phrase' => 'Linking', 'topic' => 1]);

		self::assertStringContainsString('href="/?page=LinkingPage"', $output);
		self::assertStringNotContainsString('href="/?page=Comment1"', $output);
	}

	public function test_search_without_a_result_says_so(): void
	{
		$output = $this->request('search', ['phrase' => 'nothingmatchesthis']);

		self::assertStringNotContainsString('Search results for', $output);
	}

	public function test_search_of_categories_shows_category_of_page(): void
	{
		$output = $this->request('search', ['phrase' => 'test']);

		self::assertStringContainsString('class="tag" rel="tag">Test</a>', $output);
		self::assertStringContainsString('category_id=1', $output);
	}

	public function test_cloud_of_tags_shows_category_of_fixture(): void
	{
		$output = $this->request('tagcloud');

		self::assertStringContainsString('Tag Cloud', $output);
		self::assertStringContainsString('>Test</a>', $output);
		self::assertStringContainsString('title="1 pages tagged with Test"', $output);
	}

	public function test_categories_of_page_are_listed(): void
	{
		$output = $this->request('categories');

		self::assertStringContainsString('>Test</a>', $output);
		self::assertStringContainsString('category_id=1', $output);
	}

	public function test_categories_of_page_can_be_listed_as_a_list(): void
	{
		$output = $this->request('categories', ['list' => 1]);

		self::assertStringContainsString('>Test</a>', $output);
		self::assertStringContainsString('category_id=1', $output);
	}

	public function test_browser_of_categories_shows_pages_of_category(): void
	{
		$output = $this->request('category', ['category_id' => 1]);

		self::assertStringContainsString('Categories', $output);
		self::assertStringContainsString('Test', $output);
	}
}
