<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The notifications of the core of the wiki: the watchers, the moderators
 * and the mail.
 *
 * The core tells the watchers of a page that the page has changed, it tells
 * the moderators that a page or a file is there and it sends the mails of the
 * wiki. The tests of the slice read the mails that the engine of the tests
 * remembers: the tests must not send a mail to the world outside.
 */
final class CoreNotifyTest extends CoreTestCase
{
	/*
	 * The watchers of a page
	 */

	public function test_watch_of_user_is_set(): void
	{
		$this->engine->set_watch(2, $this->page_id('TestPage'));

		$watch = $this->engine->is_watched(2, $this->page_id('TestPage'));

		self::assertNotNull($watch, 'The watch of the user was not set.');
	}

	public function test_watch_of_user_is_not_set_twice(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->set_watch(2, $page_id);
		$this->engine->set_watch(2, $page_id);

		self::assertCount(1, $this->watches(2, $page_id), 'The user watches the page twice.');
	}

	public function test_a_user_may_not_watch_a_page_that_they_may_not_read(): void
	{
		// The visitor may read the page, the other user may not: the core
		// subscribes the moderators of a page, they are not the visitor.
		$this->login_as('TestUser');

		$this->engine->save_acl($this->page_id('TestPage'), 'read', 'TestUser');

		$this->engine->set_watch(3, $this->page_id('TestPage'));

		self::assertSame(
			[],
			$this->watches(3, $this->page_id('TestPage')),
			'The user watches a page that they may not read.'
		);
	}

	public function test_watch_of_user_is_removed(): void
	{
		$this->engine->clear_watch(2, $this->page_id('WatchedPage'));

		self::assertSame([], $this->watches(2, $this->page_id('WatchedPage')));
	}

	public function test_pending_notification_of_watch_is_set_and_cleared(): void
	{
		$user_id = 2;
		$page_id = $this->page_id('WatchedPage');

		$this->engine->set_watch_pending($user_id, $page_id);

		$watch = $this->engine->is_watched($user_id, $page_id);

		self::assertNotNull($watch, 'The watch of the user is gone.');
		self::assertSame(1, (int) $watch['pending'], 'The pending notification was not set.');

		$this->engine->clear_watch_pending($user_id, $page_id);

		$watch = $this->engine->is_watched($user_id, $page_id);

		self::assertNotNull($watch, 'The watch of the user is gone.');
		self::assertSame(0, (int) $watch['pending'], 'The pending notification was not cleared.');
	}

	public function test_watches_of_a_page_are_removed_with_page(): void
	{
		$this->engine->remove_watches('WatchedPage');

		self::assertSame([], $this->watches(2, $this->page_id('WatchedPage')));
	}

	public function test_watches_of_a_page_are_removed_when_page_is_destroyed(): void
	{
		$page_id = $this->page_id('WatchedPage');

		self::assertCount(1, $this->watches(2, $page_id), 'The user does not watch the page.');

		// The page is gone for good: the rows of the page and of its
		// versions are destroyed. A watch of a page that does not exist any
		// more is a watch of nothing: the row of the watch must not live
		// on without the page that it watches.
		$this->engine->remove_page($page_id, true);

		self::assertSame([], $this->watches(2, $page_id), 'The watch of the page that is gone lives on.');
	}

	/*
	 * The notifications of the moderators
	 */

	public function test_moderators_are_notified_about_a_new_page(): void
	{
		$this->enable_mails();

		$page_id = $this->page_id('TestPage');

		$this->engine->notify_new_page($page_id, 'TestPage', 'Test Page', 2, 'TestUser');

		self::assertCount(1, $this->engine->sent_mails, 'The moderator was not notified.');
		self::assertSame('admin@example.test', $this->engine->sent_mails[0]['to']);
		self::assertStringContainsString('Test Page', $this->engine->sent_mails[0]['subject']);
		self::assertStringContainsString('TestUser', $this->engine->sent_mails[0]['body']);

		// The moderator watches the new page now.
		self::assertNotNull(
			$this->engine->is_watched(1, $page_id),
			'The moderator does not watch the new page.'
		);
	}

	public function test_moderator_who_wrote_page_is_not_notified(): void
	{
		$this->enable_mails();

		$page_id = $this->page_id('TestPage');

		// The administrator writes the page: the administrator is the
		// moderator of the wiki.
		$this->engine->notify_new_page($page_id, 'TestPage', 'Test Page', 1, 'Admin');

		self::assertSame([], $this->engine->sent_mails, 'The author was notified about their own page.');
	}

	public function test_moderators_are_notified_about_an_upload(): void
	{
		$this->enable_mails();

		$this->engine->notify_upload(
			$this->page_id('TestPage'),
			1,
			'TestPage',
			'photo.png',
			2,
			'TestUser',
			false
		);

		self::assertCount(1, $this->engine->sent_mails, 'The moderator was not notified.');
		self::assertStringContainsString('photo.png', $this->engine->sent_mails[0]['subject']);
		self::assertStringContainsString('photo.png', $this->engine->sent_mails[0]['body']);
	}

	public function test_moderators_are_notified_by_core(): void
	{
		$this->enable_mails();

		// The core notifies the moderators of the wiki: the subject and the
		// body of the notification are the ones that the caller asks for.
		$this->engine->notify_moderator(
			$this->page_id('TestPage'),
			2,
			['NewPageCreatedSubj', 'Test Page'],
			['NewPageCreatedBody', 'TestUser', 'Test Page', 'https://example.test/?page=TestPage']
		);

		self::assertCount(1, $this->engine->sent_mails, 'The moderator was not notified.');
		self::assertSame('admin@example.test', $this->engine->sent_mails[0]['to']);
		self::assertStringContainsString('Test Page', $this->engine->sent_mails[0]['subject']);
		self::assertStringContainsString('TestUser', $this->engine->sent_mails[0]['body']);
	}

	public function test_moderator_is_not_notified_twice(): void
	{
		$this->enable_mails();

		// The moderator is the author of the page: the moderator does not
		// hear about their own page.
		$this->engine->notify_moderator(
			$this->page_id('TestPage'),
			1,
			['NewPageCreatedSubj', 'Test Page'],
			['NewPageCreatedBody', 'Admin', 'Test Page', 'https://example.test/?page=TestPage']
		);

		self::assertSame([], $this->engine->sent_mails, 'The moderator was notified about their own page.');
	}

	/*
	 * The notifications of the watchers
	 */

	public function test_watchers_are_notified_about_change_of_page(): void
	{
		$this->enable_mails();
		$this->watch_page(2, $this->page_id('TestPage'));

		$this->engine->notify_watcher(
			$this->page_id('TestPage'),
			0,
			'TestPage',
			'Test Page',
			null,
			3,
			'SecondUser',
			false
		);

		self::assertCount(1, $this->engine->sent_mails, 'The watcher was not notified.');
		self::assertSame('tester@example.test', $this->engine->sent_mails[0]['to']);
		self::assertStringContainsString('Test Page', $this->engine->sent_mails[0]['subject']);
		self::assertStringContainsString('SecondUser', $this->engine->sent_mails[0]['body']);
	}

	public function test_watcher_who_may_not_read_page_is_unsubscribed(): void
	{
		$this->enable_mails();

		// The page of the fixture belongs to the other user: the watcher is
		// not the owner of the page.
		$page_id = $this->page_id('WatchedPage');

		// The page becomes private: the watcher may not read it any more.
		$this->engine->save_acl($page_id, 'read', 'SecondUser');

		$this->engine->notify_watcher($page_id, 0, 'WatchedPage', 'Watched Page', null, 3, 'SecondUser', false);

		self::assertSame(
			[],
			$this->engine->sent_mails,
			'The watcher was notified about a page that they may not read.'
		);
		self::assertSame([], $this->watches(2, $page_id), 'The watcher was not unsubscribed.');
	}

	public function test_watcher_is_not_notified_when_visitor_is_owner_of_page(): void
	{
		$this->enable_mails();

		// The visitor is the owner of the page: they may read it. The
		// watcher may not: the rights of the visitor do not belong to the
		// watcher.
		$this->login_as('SecondUser');

		$page_id = $this->page_id('WatchedPage');

		$this->engine->save_acl($page_id, 'read', 'SecondUser');

		$this->engine->notify_watcher($page_id, 0, 'WatchedPage', 'Watched Page', null, 3, 'SecondUser', false);

		self::assertSame(
			[],
			$this->engine->sent_mails,
			'The watcher was notified about a page that they may not read.'
		);
		self::assertSame([], $this->watches(2, $page_id), 'The watcher was not unsubscribed.');
	}

	public function test_watcher_is_not_notified_when_visitor_is_an_administrator(): void
	{
		$this->enable_mails();

		// The visitor is an administrator of the wiki: they may read every
		// page. The watcher may not: the rights of the administrator do not
		// belong to the watcher.
		$this->login_as('Admin');

		$page_id = $this->page_id('WatchedPage');

		$this->engine->save_acl($page_id, 'read', 'SecondUser');

		$this->engine->notify_watcher($page_id, 0, 'WatchedPage', 'Watched Page', null, 3, 'SecondUser', false);

		self::assertSame(
			[],
			$this->engine->sent_mails,
			'The watcher was notified about a page that they may not read.'
		);
		self::assertSame([], $this->watches(2, $page_id), 'The watcher was not unsubscribed.');
	}

	public function test_watcher_is_not_notified_about_a_minor_edit(): void
	{
		$this->enable_mails();

		$page_id = $this->page_id('TestPage');

		$this->watch_page(2, $page_id);

		// The watcher does not want to hear about the minor edits.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user_setting SET notify_minor_edit = 0 ' .
			'WHERE user_id = 2'
		);

		$this->engine->notify_watcher($page_id, 0, 'TestPage', 'Test Page', null, 3, 'SecondUser', true);

		self::assertSame([], $this->engine->sent_mails, 'The watcher was notified about a minor edit.');
	}

	public function test_watcher_is_notified_about_comment_of_page(): void
	{
		$this->enable_mails();

		$page_id = $this->page_id('TestPage');

		$this->watch_page(2, $page_id);

		$this->engine->notify_watcher(
			$this->page_id('Comment1'),
			$page_id,
			'Comment1',
			'A comment',
			'The body of the comment.',
			3,
			'SecondUser',
			false
		);

		self::assertCount(1, $this->engine->sent_mails, 'The watcher was not notified about the comment.');

		// The subject of the notification names the page that is commented,
		// the body of the mail holds the comment.
		self::assertStringContainsString('Test Page', $this->engine->sent_mails[0]['subject']);
		self::assertStringContainsString('A comment', $this->engine->sent_mails[0]['body']);
		self::assertStringContainsString('The body of the comment.', $this->engine->sent_mails[0]['body']);
	}

	public function test_watcher_is_not_notified_twice_while_notification_is_pending(): void
	{
		$this->enable_mails();

		$page_id = $this->page_id('TestPage');

		$this->watch_page(2, $page_id);

		$this->engine->notify_watcher($page_id, 0, 'TestPage', 'Test Page', null, 3, 'SecondUser', false);

		self::assertCount(1, $this->engine->sent_mails, 'The watcher was not notified.');

		$watch = $this->engine->is_watched(2, $page_id);

		self::assertNotNull($watch, 'The watch of the watcher is gone.');
		self::assertSame(1, (int) $watch['pending'], 'The pending notification of the watch was not set.');

		// The watcher has not visited the page yet: they do not hear about
		// the next change.
		$this->engine->notify_watcher($page_id, 0, 'TestPage', 'Test Page', null, 3, 'SecondUser', false);

		self::assertCount(1, $this->engine->sent_mails, 'The watcher was notified twice.');
	}

	/*
	 * The notifications of the accounts
	 */

	public function test_approved_account_is_notified(): void
	{
		$this->enable_mails();

		$this->engine->notify_approved_account($this->user('TestUser'));

		self::assertCount(1, $this->engine->sent_mails, 'The account was not notified.');
		self::assertSame('tester@example.test', $this->engine->sent_mails[0]['to']);
		self::assertStringContainsString('Registration Approved', $this->engine->sent_mails[0]['subject']);
		self::assertStringContainsString('MyWikiSite', $this->engine->sent_mails[0]['body']);
	}

	public function test_administrator_is_notified_about_a_new_account(): void
	{
		$this->enable_mails();

		$this->engine->notify_new_account($this->user('TestUser'));

		self::assertCount(1, $this->engine->sent_mails, 'The administrator was not notified.');
		self::assertSame('admin@example.test', $this->engine->sent_mails[0]['to']);
		self::assertStringContainsString('TestUser', $this->engine->sent_mails[0]['body']);
		self::assertStringContainsString('tester@example.test', $this->engine->sent_mails[0]['body']);
	}

	public function test_administrator_is_told_that_account_needs_approval(): void
	{
		$this->enable_mails();

		$this->engine->db->approve_new_user = 1;

		$this->engine->notify_new_account($this->user('TestUser'));

		self::assertCount(1, $this->engine->sent_mails, 'The administrator was not notified.');
		self::assertStringContainsString(
			'To approve or deny',
			$this->engine->sent_mails[0]['body'],
			'The administrator does not know that the account needs approval.'
		);
	}

	public function test_new_owner_of_page_is_notified(): void
	{
		$this->enable_mails();

		$this->login_as('Admin');

		$owner = $this->user('TestUser');
		$owner['owned_page'] = 'TestPage';

		$this->engine->notify_new_owner($owner);

		self::assertCount(1, $this->engine->sent_mails, 'The new owner was not notified.');
		self::assertSame('tester@example.test', $this->engine->sent_mails[0]['to']);
		self::assertStringContainsString('TestPage', $this->engine->sent_mails[0]['body']);
		self::assertStringContainsString('Admin', $this->engine->sent_mails[0]['body']);
	}

	public function test_new_account_is_notified(): void
	{
		$this->enable_mails();

		$this->engine->notify_user_signup($this->user('TestUser'), false);

		self::assertCount(1, $this->engine->sent_mails, 'The new account was not notified.');
		self::assertSame('tester@example.test', $this->engine->sent_mails[0]['to']);
		self::assertStringContainsString('TestUser', $this->engine->sent_mails[0]['body']);
	}

	public function test_new_account_is_asked_to_confirm_its_address(): void
	{
		$this->enable_mails();

		$this->engine->notify_user_signup($this->user('TestUser'), true);

		self::assertCount(1, $this->engine->sent_mails, 'The new account was not notified.');
		self::assertStringContainsString(
			'verify your email address',
			$this->engine->sent_mails[0]['body'],
			'The new account is not asked to confirm its address.'
		);
	}

	public function test_address_of_new_account_is_stored_when_it_is_asked_to_confirm_it(): void
	{
		$this->enable_mails();

		$this->engine->notify_user_signup($this->user('TestUser'), true);

		$user = $this->database->load_single(
			'SELECT email_confirm FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertNotSame('', (string) ($user['email_confirm'] ?? ''), 'The address of the new account was not stored.');
	}

	public function test_visitor_that_forgot_their_password_is_notified(): void
	{
		$this->enable_mails();

		$this->engine->notify_password_reset($this->user('TestUser'), 'the-code-of-the-reset');

		self::assertCount(1, $this->engine->sent_mails, 'The visitor was not notified.');
		self::assertSame('tester@example.test', $this->engine->sent_mails[0]['to']);
		self::assertStringContainsString('TestUser', $this->engine->sent_mails[0]['subject']);
		self::assertStringContainsString('the-code-of-the-reset', $this->engine->sent_mails[0]['body']);
	}

	public function test_receiver_of_private_message_is_notified(): void
	{
		$this->enable_mails();

		$this->login_as('Admin');

		$this->engine->notify_pm(
			$this->user('TestUser'),
			'The subject of the message',
			'The body of the message.',
			[],
			42
		);

		self::assertCount(1, $this->engine->sent_mails, 'The receiver of the message was not notified.');
		self::assertSame('tester@example.test', $this->engine->sent_mails[0]['to']);
		self::assertStringContainsString('The subject of the message', $this->engine->sent_mails[0]['subject']);
		self::assertStringContainsString('The body of the message.', $this->engine->sent_mails[0]['body']);
		self::assertStringContainsString('Admin', $this->engine->sent_mails[0]['body']);
	}

	public function test_sender_of_private_message_gets_a_copy(): void
	{
		$this->enable_mails();

		$this->login_as('Admin');

		$this->engine->notify_pm_cc(
			$this->user('TestUser'),
			'The subject of the message',
			'The body of the message.',
			[],
			42
		);

		self::assertCount(1, $this->engine->sent_mails, 'The sender of the message did not get a copy.');
		self::assertSame('admin@example.test', $this->engine->sent_mails[0]['to']);
		self::assertStringContainsString('TestUser', $this->engine->sent_mails[0]['body']);
		self::assertStringContainsString('The body of the message.', $this->engine->sent_mails[0]['body']);
	}

	public function test_visitor_that_has_no_address_is_not_sent_a_confirmation(): void
	{
		$this->enable_mails();

		$user = $this->user('PendingUser');
		$user['email'] = '';

		$this->engine->notify_email_confirm($user);

		self::assertSame([], $this->engine->sent_mails, 'The wiki sent a confirmation to a visitor that has no address.');
		self::assertNotSame([], $this->engine->sess->sticky_messages, 'The visitor does not know that the confirmation was not sent.');
	}

	public function test_visitor_is_sent_a_confirmation_of_their_address(): void
	{
		$this->enable_mails();

		$this->engine->notify_email_confirm($this->user('TestUser'));

		self::assertCount(1, $this->engine->sent_mails, 'The confirmation was not sent.');
		self::assertSame('tester@example.test', $this->engine->sent_mails[0]['to']);
		self::assertStringContainsString('approve your email', $this->engine->sent_mails[0]['body']);
	}

	public function test_address_of_visitor_is_confirmed(): void
	{
		$this->enable_mails();

		$url = $this->engine->user_email_confirm(2);

		self::assertStringContainsString('confirm=', $url, 'The address of the confirmation is not known.');

		$token = $this->token_of_confirmation($url);

		self::assertNotSame('', $token, 'The code of the confirmation is not known.');

		$this->engine->user_email_confirm_check($token);

		$user = $this->database->load_single(
			'SELECT email_confirm FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertSame('', (string) ($user['email_confirm'] ?? ''), 'The address of the visitor was not confirmed.');
	}

	public function test_address_of_visitor_is_not_confirmed_with_a_wrong_code(): void
	{
		$this->enable_mails();

		$this->engine->user_email_confirm_check('a-code-that-is-not-the-code-of-the-visitor');

		$user = $this->database->load_single(
			'SELECT email_confirm FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertSame('', (string) ($user['email_confirm'] ?? ''), 'The address of the visitor was confirmed with a wrong code.');
		self::assertNotSame([], $this->engine->sess->sticky_messages, 'The visitor does not know that the code was wrong.');
	}

	/*
	 * The mail of the wiki
	 */

	public function test_mail_of_system_account_goes_to_administrator(): void
	{
		$this->enable_mails();

		$this->engine->send_user_email('System', 'The subject of the mail', 'The body of the mail.');

		self::assertCount(1, $this->engine->sent_mails, 'The mail was not sent.');
		self::assertSame('admin@example.test', $this->engine->sent_mails[0]['to']);
		self::assertSame('Admin', $this->engine->sent_mails[0]['name']);
		self::assertStringContainsString('The subject of the mail', $this->engine->sent_mails[0]['subject']);
		self::assertStringContainsString('The body of the mail.', $this->engine->sent_mails[0]['body']);
	}

	public function test_mail_of_wiki_holds_salutation_and_footer(): void
	{
		$this->enable_mails();

		$this->engine->send_user_email(
			['user_name' => 'TestUser', 'email' => 'tester@example.test', 'user_lang' => 'en'],
			'The subject of the mail',
			'The body of the mail.'
		);

		self::assertCount(1, $this->engine->sent_mails, 'The mail was not sent.');
		self::assertStringContainsString('TestUser', $this->engine->sent_mails[0]['body']);
		self::assertStringContainsString('The body of the mail.', $this->engine->sent_mails[0]['body']);
		self::assertStringContainsString('Do not reply', $this->engine->sent_mails[0]['body']);
		self::assertStringContainsString('https://example.test/', $this->engine->sent_mails[0]['body']);
	}

	public function test_subject_of_mail_holds_name_of_wiki(): void
	{
		$this->enable_mails();

		$this->engine->send_user_email(
			['user_name' => 'TestUser', 'email' => 'tester@example.test', 'user_lang' => 'en'],
			'The subject of the mail',
			'The body of the mail.'
		);

		self::assertCount(1, $this->engine->sent_mails, 'The mail was not sent.');
		self::assertStringStartsWith('[MyWikiSite] ', $this->engine->sent_mails[0]['subject']);
		self::assertStringContainsString('The subject of the mail', $this->engine->sent_mails[0]['subject']);
	}

	public function test_wiki_does_not_send_a_mail_when_mail_of_wiki_is_off(): void
	{
		$this->engine->db->enable_email = 0;

		$this->engine->send_user_email(
			['user_name' => 'TestUser', 'email' => 'tester@example.test', 'user_lang' => 'en'],
			'The subject of the mail',
			'The body of the mail.'
		);

		self::assertSame([], $this->engine->sent_mails, 'The wiki sent a mail without the mail of the wiki.');
	}

	/*
	 * The review of a page
	 */

	public function test_review_of_page_is_set(): void
	{
		$page_id = $this->page_id('TestPage');

		$this->engine->set_review(1, $page_id);

		$page = $this->page_row('TestPage');

		self::assertNotNull($page, 'The page of the fixture is gone.');
		self::assertSame(1, (int) $page['reviewed'], 'The page was not reviewed.');
		self::assertSame(1, (int) $page['reviewer_id'], 'The reviewer of the page is wrong.');
	}

	//
	// The helpers
	//

	/**
	 * Make a user watch a page.
	 *
	 * @param int $user_id The id of the user.
	 * @param int $page_id The id of the page.
	 */
	private function watch_page(int $user_id, int $page_id): void
	{
		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'watch (user_id, page_id, watch_time) ' .
			'VALUES (' . (int) $user_id . ', ' . (int) $page_id . ', \'2024-01-02 00:00:00\')'
		);
	}

	/**
	 * The rows of the watch of a user for a page.
	 *
	 * @param int $user_id The id of the user.
	 * @param int $page_id The id of the page.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function watches(int $user_id, int $page_id): array
	{
		return $this->database->load_all(
			'SELECT * FROM ' . $this->database->table_prefix . 'watch ' .
			'WHERE user_id = ' . (int) $user_id . ' ' .
				'AND page_id = ' . (int) $page_id
		);
	}

	/**
	 * The code of the confirmation of the address of a visitor.
	 *
	 * @param string $url The address of the confirmation.
	 */
	private function token_of_confirmation(string $url): string
	{
		// The address of the wiki escapes the ampersand of the query.
		$query = parse_url(html_entity_decode($url), PHP_URL_QUERY) ?: '';
		parse_str($query, $parameters);

		return (string) ($parameters['confirm'] ?? '');
	}
}
