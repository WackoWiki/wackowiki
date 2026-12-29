<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the handlers of the comments of a page.
 *
 * The group holds the handler that writes a comment and the panel of the
 * comments that the handler of the page shows.
 */
final class HandlerCommentTest extends PageHandlerTestCase
{
	public function test_add_comment_handler_of_a_visitor_without_right_refuses(): void
	{
		$output = $this->request('addcomment');

		self::assertStringContainsString("Sorry, you're not allowed to post comments to this page.", $output);
	}

	public function test_add_comment_handler_without_a_form_redirects_to_page(): void
	{
		$this->login_as('TestUser');

		$this->request('addcomment');

		self::assertCount(1, $this->redirect_urls());
		self::assertStringContainsString('show_comments=1', $this->redirect_urls()[0]);
	}

	public function test_add_comment_handler_writes_comment(): void
	{
		$this->login_as('TestUser');

		$this->post('addcomment', [
			'body'	=> 'The text of the new comment.',
			'title'	=> 'The title of the new comment.',
		]);

		$comment = $this->database->load_single(
			'SELECT body, title FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE comment_on_id = 2 AND title = ' . $this->database->q('The title of the new comment.') . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($comment, 'The comment was not written.');
		self::assertSame('The text of the new comment.', $comment['body']);
		self::assertSame('The title of the new comment.', $comment['title']);
	}

	public function test_add_comment_handler_leaves_a_message_for_visitor(): void
	{
		$this->login_as('TestUser');

		$this->post('addcomment', [
			'body'	=> 'The text of the new comment.',
			'title'	=> 'The title of the new comment.',
		]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('Comment added.', $messages[0][0]);
	}

	public function test_add_comment_handler_refuses_an_empty_comment(): void
	{
		$this->login_as('TestUser');

		$this->post('addcomment', ['body' => '', 'title' => 'Nothing']);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('Comment body was empty - not saved!', $messages[0][0]);
	}

	public function test_panel_of_comments_shows_comment_of_page(): void
	{
		$output = $this->request('show', ['show_comments' => 1]);

		self::assertStringContainsString('<section id="section-comments">', $output);
		self::assertStringContainsString('The body of the page A comment.', $output);
		self::assertStringContainsString('profile=TestUser', $output);
	}

	public function test_panel_of_comments_shows_form_for_visitor_with_right(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('show', ['show_comments' => 1]);

		self::assertStringContainsString('name="add_comment"', $output);
		self::assertStringContainsString('data-toolbar-buttons="[', $output);
	}

	public function test_panel_of_comments_holds_default_toolbar_as_a_json_text(): void
	{
		// The wiki has no toolbar of its own: the panel holds the default
		// toolbar, which is a list of the buttons.
		$this->database->wikiedit_toolbar = '';

		$this->login_as('TestUser');

		$output = $this->request('show', ['show_comments' => 1]);

		self::assertStringContainsString('data-toolbar-buttons="[', $output);
		self::assertStringNotContainsString('data-toolbar-buttons="Array"', $output);
	}

	public function test_panel_of_comments_is_shown_on_every_page(): void
	{
		// The panel of the comments is a part of every page: a request that
		// shows a page after another one must show the panel again.
		$first = $this->request('show', ['show_comments' => 1]);
		$second = $this->request('show', ['show_comments' => 1]);

		self::assertStringContainsString('<section id="section-comments">', $first);
		self::assertStringContainsString('<section id="section-comments">', $second);
	}

	public function test_panel_of_comments_of_a_page_without_comments_offers_form(): void
	{
		$this->login_as('TestUser');
		$this->show_page('LinkingPage');

		$output = $this->request('show');

		self::assertStringContainsString('<section id="section-comments">', $output);
		self::assertStringContainsString('name="add_comment"', $output);
	}

	public function test_panel_of_comments_is_not_shown_to_a_visitor_without_right(): void
	{
		$this->show_page('LinkingPage');

		$output = $this->request('show');

		self::assertStringNotContainsString('<section id="section-comments">', $output);
	}
}
