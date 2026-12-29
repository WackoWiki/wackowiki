<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the actions of the links and of the related pages.
 *
 * The group holds the actions that show the relation of a page to the
 * other pages: the pages that link to it, the pages that it links to, the
 * files that it uses, the pages that nobody links to, the pages that were
 * deleted and the authors of a page.
 */
final class ActionLinksTest extends ActionTestCase
{
	public function test_backlinks_list_pages_that_link_to_page(): void
	{
		$output = $this->request('backlinks');

		self::assertStringContainsString('Referring pages:', $output);
		self::assertStringContainsString('href="/?page=LinkingPage#a-2"', $output);
		self::assertStringContainsString('href="/?page=TestPage/SubPage#a-2"', $output);
	}

	public function test_backlinks_of_another_page_are_empty(): void
	{
		$this->show_page('HomePage');

		$output = $this->request('backlinks');

		self::assertStringContainsString('There are no referring pages', $output);
	}

	public function test_backlinks_can_be_limited(): void
	{
		$output = $this->request('backlinks', ['max' => 1]);

		self::assertStringContainsString('Referring pages:', $output);
		self::assertStringContainsString('href="/?page=LinkingPage#a-2"', $output);
		self::assertStringNotContainsString('href="/?page=TestPage/SubPage#a-2"', $output);
	}

	public function test_links_of_page_are_listed(): void
	{
		$output = $this->request('pagelinks');

		self::assertStringContainsString('Linked pages:', $output);
		self::assertStringContainsString('href="/?page=LinkingPage"', $output);
	}

	public function test_files_of_page_are_listed(): void
	{
		$output = $this->request('filelinks', ['file_id' => 1]);

		self::assertStringContainsString('href="/?page=TestPage#a-1"', $output);
	}

	public function test_wanted_pages_are_empty_in_fixture(): void
	{
		$output = $this->request('wanted');

		self::assertStringContainsString('No wanted pages. Good.', $output);
	}

	public function test_orphaned_pages_are_listed(): void
	{
		$output = $this->request('orphaned');

		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output);
	}

	public function test_deleted_pages_are_shown_to_administrator(): void
	{
		$this->login_as('Admin');

		$output = $this->request('deleted');

		self::assertStringContainsString('DeletedPage', $output);
	}

	public function test_deleted_pages_are_hidden_from_visitor(): void
	{
		$output = $this->request('deleted');

		self::assertStringNotContainsString('DeletedPage', $output);
	}

	public function test_authors_of_page_are_listed(): void
	{
		$output = $this->request('authors');

		self::assertStringContainsString('©', $output);
		self::assertStringContainsString('2024', $output);
		self::assertStringContainsString('profile=TestUser', $output);
	}

	public function test_most_commented_pages_are_listed(): void
	{
		$output = $this->request('mostcommented');

		self::assertStringContainsString('Most commented pages:', $output);
		self::assertStringContainsString('href="/?page=TestPage"', $output);
		self::assertStringContainsString('href="/?page=CommentedPage"', $output);
	}

	public function test_most_popular_pages_are_listed(): void
	{
		$output = $this->request('mostpopular');

		self::assertStringContainsString('Most popular pages:', $output);
		self::assertStringContainsString('href="/?page=TestPage"', $output);

		// The pages of the system are not the popular pages of the wiki:
		// the home page belongs to the account of the system.
		self::assertStringNotContainsString('href="/?page=HomePage"', $output);

		// The page with the most hits comes first.
		self::assertLessThan(
			strpos($output, 'href="/?page=TestPage"'),
			strpos($output, 'href="/?page=WatchedPage"')
		);
	}
}
