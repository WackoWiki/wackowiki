<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the handler that shows a page.
 *
 * The handler "show" is the heart of the wiki: it shows the body of the
 * page, the panel of the comments and the panel of the files.
 */
final class HandlerShowTest extends PageHandlerTestCase
{
	public function test_handler_shows_body_of_page(): void
	{
		$output = $this->request('show');

		self::assertStringContainsString('<h1>Test Page</h1>', $output);
		self::assertStringContainsString('The body of the page Test Page.', $output);
	}

	public function test_handler_shows_title_of_page(): void
	{
		$output = $this->request('show');

		self::assertStringContainsString('title="Comments"', $output);
	}

	public function test_handler_of_a_page_that_does_not_exist_answers_with_status404(): void
	{
		$this->engine->page = [];
		$this->engine->tag = 'NoSuchPage';

		$output = $this->request('show');

		self::assertContains(404, $this->http->statuses);
		self::assertStringContainsString("This page doesn't exist.", $output);
	}

	public function test_handler_of_a_page_that_visitor_may_not_read_answers_with_status403(): void
	{
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'acl ' .
				'SET list = \'\' ' .
			'WHERE page_id = 2 AND privilege = \'read\''
		);

		$output = $this->request('show');

		self::assertContains(403, $this->http->statuses);
		self::assertStringContainsString("You aren't allowed to read this page.", $output);
	}

	public function test_handler_of_a_deleted_page_answers_with_status410(): void
	{
		$this->show_page('DeletedPage');

		$output = $this->request('show');

		self::assertContains(410, $this->http->statuses);
	}

	public function test_handler_of_a_comment_redirects_to_page_of_comment(): void
	{
		$this->show_page('Comment1');

		$this->request('show');

		$urls = $this->redirect_urls();

		self::assertCount(1, $urls);
		self::assertStringContainsString('page=TestPage', $urls[0]);
		self::assertStringContainsString('show_comments=1', $urls[0]);
		self::assertStringContainsString('p=1', $urls[0]);
		self::assertStringContainsString('#Comment1', $urls[0]);
	}
}
