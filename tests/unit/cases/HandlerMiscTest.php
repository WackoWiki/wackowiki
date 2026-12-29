<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the handlers that do not write a page.
 *
 * The group holds the handlers of the categories, of the ownership, of the
 * watches, of the referrers, of the moderation, of the review and the two
 * handlers that answer with JSON.
 */
final class HandlerMiscTest extends PageHandlerTestCase
{
	public function test_categories_handler_shows_categories_of_page(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('categories');

		self::assertStringContainsString('Categories for', $output);
		self::assertStringContainsString('name="assign_categories"', $output);
	}

	public function test_categories_handler_of_a_visitor_without_right_refuses(): void
	{
		$output = $this->request('categories');

		self::assertStringContainsString('You are not the owner of this page.', $output);
	}

	public function test_categories_handler_shows_name_of_language_of_page(): void
	{
		// The catalogue of the language of the visitor knows every language
		// of the wiki: the name of the language of the page is the name of
		// the visitor.
		$this->database->multilanguage = 1;

		$this->login_as('TestUser');

		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'bn';

		$output = $this->request('categories');

		self::assertStringContainsString('title="Bengalisch"', $output);
	}

	public function test_categories_handler_adds_a_category(): void
	{
		$this->login_as('Admin');

		$this->post('categories', [
			'_action'		=> 'add_category',
			'category'		=> 'A new category',
		]);

		$category = $this->database->load_single(
			'SELECT category_id FROM ' . $this->database->table_prefix . 'category ' .
			'WHERE category = ' . $this->database->q('A new category') . ' LIMIT 1'
		);

		self::assertNotNull($category, 'The category was not added.');
	}

	public function test_claim_handler_gives_ownership_of_page(): void
	{
		// A page that a visitor without an account has created has no
		// owner: a registered user may claim it.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET owner_id = 0 ' .
			'WHERE page_id = 1'
		);

		$this->login_as('TestUser');
		$this->show_page('HomePage');

		$this->request('claim');

		$page = $this->database->load_single(
			'SELECT owner_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 1 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame(2, (int) $page['owner_id'], 'The user did not get the ownership of the page.');
	}

	public function test_claim_handler_of_a_page_of_system_keeps_owner(): void
	{
		// The page belongs to the account of the system: nobody may claim
		// it.
		$this->login_as('TestUser');
		$this->show_page('HomePage');

		$this->request('claim');

		$page = $this->database->load_single(
			'SELECT owner_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 1 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame(4, (int) $page['owner_id'], 'The owner of the page changed.');
	}

	public function test_claim_handler_of_a_page_with_an_owner_keeps_owner(): void
	{
		$this->login_as('SecondUser');

		$this->request('claim');

		$page = $this->database->load_single(
			'SELECT owner_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame(2, (int) $page['owner_id'], 'The owner of the page changed.');
	}

	public function test_watch_handler_watches_page(): void
	{
		$this->login_as('TestUser');

		$this->request('watch');

		$watch = $this->database->load_single(
			'SELECT watch_id FROM ' . $this->database->table_prefix . 'watch ' .
			'WHERE user_id = 2 AND page_id = 2 LIMIT 1'
		);

		self::assertNotNull($watch, 'The page is not watched.');
	}

	public function test_watch_handler_removes_watch_of_page(): void
	{
		$this->login_as('TestUser');
		$this->show_page('WatchedPage');

		$this->request('watch');

		$watch = $this->database->load_single(
			'SELECT watch_id FROM ' . $this->database->table_prefix . 'watch ' .
			'WHERE user_id = 2 AND page_id = 12 LIMIT 1'
		);

		self::assertNull($watch, 'The page is still watched.');
	}

	public function test_watchers_handler_lists_watchers_of_page(): void
	{
		// The list of the watchers is a secret of the page: only the owner
		// of the page and the administrator may see it.
		$this->login_as('SecondUser');
		$this->show_page('WatchedPage');

		$output = $this->request('watchers');

		self::assertStringContainsString('Watchers for', $output);
		self::assertStringContainsString('TestUser', $output);
	}

	public function test_referrers_handler_shows_referring_pages(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('referrers');

		self::assertStringContainsString('Referring pages:', $output);
		self::assertStringContainsString('LinkingPage', $output);
	}

	public function test_referrers_handler_of_a_visitor_without_right_shows_backlinks(): void
	{
		$output = $this->request('referrers');

		self::assertStringContainsString('Referring pages:', $output);
		self::assertStringNotContainsString('example.org', $output);
	}

	public function test_referrers_sites_handler_shows_sites_of_referrers(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('referrers_sites');

		self::assertStringContainsString('Domains/sites pages linking to', $output);
		self::assertStringContainsString('example.org', $output);
	}

	public function test_moderate_handler_shows_form_of_moderation(): void
	{
		$this->login_as('Admin');

		$output = $this->request('moderate');

		self::assertStringContainsString('Moderation section', $output);
		self::assertStringContainsString('name="moderate_topic"', $output);
	}

	public function test_moderate_handler_of_another_user_redirects(): void
	{
		$this->login_as('TestUser');

		$this->request('moderate');

		self::assertNotSame([], $this->redirect_urls());
	}

	public function test_review_handler_marks_page_as_reviewed(): void
	{
		$this->login_as('TestUser');

		$this->request('review');

		$page = $this->database->load_single(
			'SELECT reviewed, reviewer_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame(1, (int) $page['reviewed'], 'The page was not marked as reviewed.');
		self::assertSame(2, (int) $page['reviewer_id']);
	}

	public function test_review_handler_of_a_user_that_is_no_reviewer_keeps_page(): void
	{
		$this->login_as('SecondUser');

		$this->request('review');

		$page = $this->database->load_single(
			'SELECT reviewed FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page);
		self::assertSame(0, (int) $page['reviewed'], 'The page was marked as reviewed.');
	}

	public function test_csrf_handler_answers_with_a_nonce(): void
	{
		$this->login_as('TestUser');

		$this->request('csrf', ['_csrf' => '1', 'token_name' => 'edit_page']);

		self::assertCount(1, $this->http->json_responses);
		self::assertSame('ok', $this->http->json_responses[0]['data']['status']);
		self::assertSame('test-nonce', $this->http->json_responses[0]['data']['new_nonce']);
	}

	public function test_csrf_handler_of_an_invalid_request_answers_with_an_error(): void
	{
		$this->login_as('TestUser');

		$this->request('csrf');

		self::assertCount(1, $this->http->json_responses);
		self::assertSame('error', $this->http->json_responses[0]['data']['status']);
		self::assertSame(400, $this->http->json_responses[0]['status']);
	}

	public function test_autocomplete_handler_answers_with_heartbeat(): void
	{
		$this->login_as('TestUser');

		$this->request('_autocomplete', ['_autocomplete' => '1']);

		self::assertCount(1, $this->http->json_responses);
		self::assertTrue($this->http->json_responses[0]['data']['ok']);
	}

	public function test_autocomplete_handler_answers_with_pages(): void
	{
		$this->login_as('TestUser');

		$this->request('_autocomplete', ['_autocomplete' => '1', 'q' => 'Test', 'ta_id' => 'test']);

		$data = $this->http->json_responses[0]['data'];

		self::assertSame('test', $data['ta_id']);
		self::assertSame('TestPage', $data['best_match']['tag']);
	}
}
