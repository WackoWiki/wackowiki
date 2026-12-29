<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the handlers that show the text of a page.
 *
 * The group holds the handlers that show the page as it is written: the
 * source of the markup, the print view, the source for the editor and the
 * source for the formula editor.
 */
final class HandlerSourceTest extends PageHandlerTestCase
{
	public function test_source_handler_shows_text_of_page(): void
	{
		$output = $this->request('source');

		self::assertStringContainsString('View source for', $output);
		self::assertStringContainsString('The body of the page Test Page.', $output);
	}

	public function test_source_handler_shows_source_in_a_pre_block(): void
	{
		$output = $this->request('source');

		self::assertStringContainsString('<pre id="cb-', $output);
		self::assertStringContainsString('class="code source-handler"', $output);
	}

	public function test_source_handler_of_a_page_that_does_not_exist_redirects(): void
	{
		$this->engine->page = [];
		$this->engine->tag = 'NoSuchPage';

		$this->request('source');

		self::assertContains(404, $this->http->statuses);
		self::assertNotSame([], $this->redirect_urls());
	}

	public function test_source_handler_of_a_comment_shows_comment(): void
	{
		$this->show_page('Comment1');

		$output = $this->request('source');

		self::assertStringContainsString('The body of the page A comment.', $output);
	}

	public function test_print_handler_shows_page_without_panels(): void
	{
		$output = $this->request('print');

		self::assertStringContainsString('<h1>Test Page</h1>', $output);
		self::assertStringContainsString('The body of the page Test Page.', $output);
		self::assertStringNotContainsString('section-comments', $output);
		self::assertStringNotContainsString('section-files', $output);
	}

	public function test_latex_handler_shows_source_for_formula_editor(): void
	{
		$output = $this->request('latex');

		self::assertStringContainsString('<pre class="code">', $output);
		self::assertStringContainsString('The body of the page Test Page.', $output);
	}

	public function test_word_processor_handler_shows_page_for_editor(): void
	{
		$output = $this->request('wordprocessor');

		self::assertStringContainsString('<h1>Test Page</h1>', $output);
		self::assertStringContainsString('The body of the page Test Page.', $output);
	}
}
