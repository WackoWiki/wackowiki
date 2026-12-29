<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the redirects.
 *
 * The core sends the visitor away: to the page that a comment comments, to
 * the page of the request, to the login page and to the page that the
 * visitor came from. The address that the core builds must lead to the page
 * that it names — a visitor that is sent to an address that does not exist
 * sees an empty wiki.
 */
final class CoreRedirectTest extends CoreTestCase
{
	public function test_visitor_is_sent_to_page_of_request(): void
	{
		$this->show_page('TestPage');

		$url = $this->redirect_url(fn () => $this->engine->show_must_go_on());

		self::assertStringContainsString('page=TestPage', $url);
	}

	public function test_visitor_is_sent_to_page_of_request_with_method_of_request(): void
	{
		$this->show_page('TestPage');
		$this->engine->method = 'edit';

		$url = $this->redirect_url(fn () => $this->engine->reload_me());

		self::assertStringContainsString('page=TestPage/_edit', $url);
	}

	public function test_visitor_is_sent_to_login_page(): void
	{
		$url = $this->redirect_url(fn () => $this->engine->login_page());

		self::assertStringContainsString('page=Login', $url);
	}

	public function test_visitor_is_sent_to_page_that_visitor_came_from(): void
	{
		$this->engine->sess->sticky_goback = 'TestPage';

		$url = $this->redirect_url(fn () => $this->engine->go_back('HomePage'));

		self::assertStringContainsString('page=TestPage', $url);
	}

	public function test_go_back_forgets_page_that_visitor_came_from(): void
	{
		$this->engine->sess->sticky_goback = 'TestPage';

		$this->redirect_url(fn () => $this->engine->go_back('HomePage'));

		self::assertFalse(
			isset($this->engine->sess->sticky_goback),
			'The core remembers the page that the visitor goes back to.'
		);
	}

	public function test_name_of_page_is_not_changed_twice(): void
	{
		// The wiki writes the names of the pages with an underscore when the
		// option is on: the core must not change the name of the page again
		// when it builds the address of the page.
		$this->database->urls_underscores = 1;

		$this->show_page('TestPage');
		$this->engine->remember_go_back();

		$url = $this->redirect_url(fn () => $this->engine->go_back('HomePage'));

		self::assertStringContainsString('page=Test_Page', $url);
		self::assertStringNotContainsString(
			'Test__Page',
			$url,
			'The core has changed the name of the page twice.'
		);
	}

	public function test_root_page_is_not_page_that_visitor_goes_back_to(): void
	{
		$this->show_page('HomePage');
		$this->engine->remember_go_back();

		self::assertFalse(
			isset($this->engine->sess->sticky_goback),
			'The core remembers the root page as the page that the visitor goes back to.'
		);
	}

	public function test_visitor_is_sent_to_page_that_comment_comments(): void
	{
		// The comment 1 is a comment on the page 2 (TestPage).
		$this->show_page('Comment1');

		$url = $this->redirect_url(fn () => $this->engine->ensure_page());

		self::assertStringContainsString('page=TestPage', $url);
		self::assertStringContainsString('show_comments=1', $url);
	}

	public function test_visitor_sees_comment_that_visitor_asked_for(): void
	{
		$this->show_page('Comment1');

		$url = $this->redirect_url(fn () => $this->engine->ensure_page());

		// The core must tell the visitor on which page of the comments the
		// comment is: the comment is not on the first page of the comments
		// when the page has many comments.
		self::assertStringContainsString(
			'p=1',
			$url,
			'The core does not tell the visitor on which page of the comments the comment is.'
		);
	}
}
