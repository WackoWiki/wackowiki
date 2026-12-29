<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the accounts of the visitors.
 *
 * The core knows the accounts of the wiki: it reads them (`load_user()`),
 * it writes the state of the session (`set_user()`, `soft_login()`,
 * `login_user()` and `logout_user()`), it remembers the visitor that comes
 * back with a token (`create_auth_token()`, `check_auth_token()` and
 * `delete_auth_token()`) and it knows the rights of the accounts
 * (`is_visitor()`, `is_admin_by_name()`, `is_owner_by_name()`,
 * `is_moderator()` and `is_reviewer()`).
 *
 * The names of the users are not case-sensitive: the wiki finds a user by
 * their name in any case.
 */
final class CoreAccountTest extends CoreTestCase
{
	/*
	 * The identity of the visitor
	 */

	public function test_name_of_visitor_is_known(): void
	{
		$this->login_as('TestUser');

		self::assertSame('TestUser', $this->engine->get_user_name());
	}

	public function test_name_of_visitor_is_nothing_without_a_user(): void
	{
		self::assertNull($this->engine->get_user_name());
	}

	public function test_address_of_visitor_is_address_of_request(): void
	{
		self::assertSame('192.0.2.1', $this->engine->get_user_ip());
	}

	public function test_address_of_visitor_is_hidden_when_wiki_wants_it(): void
	{
		$this->engine->db->anonymize_ip = 1;

		self::assertSame('0.0.0.0', $this->engine->get_user_ip());
	}

	public function test_user_is_put_into_session(): void
	{
		$user = $this->user('TestUser');

		$this->engine->set_user($user);

		self::assertSame('TestUser', $this->engine->get_user()['user_name'] ?? null);
		self::assertSame('192.0.2.1', $this->engine->get_user_setting('ip'));
	}

	public function test_settings_of_guest_are_nothing(): void
	{
		// Nobody is logged in: the session holds no profile of a visitor.
		// The read of the session must not warn then, the guest of the wiki
		// has no settings of their own.
		self::assertNull($this->engine->get_user());
		self::assertNull($this->engine->get_user_setting('ip'));
		self::assertNull($this->engine->get_user_setting('ip', true));
	}

	public function test_settings_of_guest_stay_settings_of_guest(): void
	{
		$this->engine->set_user_setting('ip', '192.0.2.2', true);

		self::assertSame('192.0.2.2', $this->engine->get_user_setting('ip', true));

		// the settings of the guest are not the settings of a user that
		// logs in later
		self::assertNull($this->engine->get_user_setting('ip'));
	}

	/*
	 * The names and the addresses of the users
	 */

	public function test_name_of_user_exists(): void
	{
		self::assertTrue($this->engine->user_name_exists('TestUser'));
	}

	public function test_name_of_user_that_does_not_exist(): void
	{
		self::assertFalse($this->engine->user_name_exists('NoSuchUser'));
	}

	public function test_empty_name_is_not_name_of_a_user(): void
	{
		self::assertFalse($this->engine->user_name_exists(''));
	}

	public function test_address_of_user_exists(): void
	{
		self::assertTrue($this->engine->email_exists('tester@example.test'));
	}

	public function test_address_of_user_that_does_not_exist(): void
	{
		self::assertFalse($this->engine->email_exists('nosuch@example.test'));
	}

	public function test_number_of_user_is_found_by_their_name(): void
	{
		self::assertSame(2, $this->engine->get_user_id_by_name('TestUser'));
	}

	public function test_number_of_user_is_found_by_their_name_in_any_case(): void
	{
		self::assertSame(2, $this->engine->get_user_id_by_name('testuser'));
	}

	public function test_number_of_user_that_does_not_exist(): void
	{
		self::assertSame(0, $this->engine->get_user_id_by_name('NoSuchUser'));
	}

	public function test_number_of_empty_name_is_no_number(): void
	{
		self::assertSame(0, $this->engine->get_user_id_by_name(''));
	}

	public function test_name_of_user_is_found_by_their_number(): void
	{
		self::assertSame('TestUser', $this->engine->get_user_name_by_id(2));
	}

	public function test_name_of_user_that_has_no_number(): void
	{
		self::assertSame('', $this->engine->get_user_name_by_id(0));
	}

	/*
	 * The rights of the accounts
	 */

	public function test_visitor_is_visitor(): void
	{
		$this->login_as('TestUser');

		self::assertTrue($this->engine->is_visitor('TestUser'));
	}

	public function test_visitor_is_visitor_in_any_case(): void
	{
		$this->login_as('TestUser');

		self::assertTrue($this->engine->is_visitor('testuser'));
	}

	public function test_other_user_is_not_visitor(): void
	{
		$this->login_as('TestUser');

		self::assertFalse($this->engine->is_visitor('SecondUser'));
	}

	public function test_guest_is_not_visitor(): void
	{
		self::assertFalse($this->engine->is_visitor('TestUser'));
	}

	public function test_administrator_is_an_administrator(): void
	{
		self::assertTrue($this->engine->is_admin_by_name('Admin'));
	}

	public function test_other_user_is_not_an_administrator(): void
	{
		self::assertFalse($this->engine->is_admin_by_name('TestUser'));
	}

	public function test_owner_of_page_is_owner(): void
	{
		self::assertTrue($this->engine->is_owner_by_name($this->page_id('TestPage'), 'TestUser'));
	}

	public function test_other_user_is_not_owner_of_page(): void
	{
		self::assertFalse($this->engine->is_owner_by_name($this->page_id('TestPage'), 'SecondUser'));
	}

	public function test_moderator_is_moderator(): void
	{
		$this->login_as('Admin');

		self::assertTrue($this->engine->is_moderator());
	}

	public function test_other_user_is_not_moderator(): void
	{
		$this->login_as('TestUser');

		self::assertFalse($this->engine->is_moderator());
	}

	public function test_guest_is_not_moderator(): void
	{
		self::assertFalse($this->engine->is_moderator());
	}

	public function test_reviewer_is_reviewer(): void
	{
		$this->login_as('TestUser');

		self::assertTrue($this->engine->is_reviewer());
	}

	public function test_other_user_is_not_reviewer(): void
	{
		$this->login_as('SecondUser');

		self::assertFalse($this->engine->is_reviewer());
	}

	public function test_guest_is_not_reviewer(): void
	{
		self::assertFalse($this->engine->is_reviewer());
	}

	/*
	 * The owner of a page
	 */

	public function test_owner_of_page_of_request_is_known(): void
	{
		$this->show_page('TestPage');

		self::assertSame('TestUser', $this->engine->get_page_owner());
	}

	public function test_owner_of_page_is_known_by_its_name(): void
	{
		self::assertSame('TestUser', $this->engine->get_page_owner('TestPage'));
	}

	public function test_owner_of_page_that_does_not_exist(): void
	{
		self::assertFalse($this->engine->get_page_owner('NoSuchPage'));
	}

	/*
	 * The state of the account
	 */

	public function test_account_is_approved(): void
	{
		$this->engine->set_account_status(6, false);

		$user = $this->user('PendingUser');

		self::assertSame(1, (int) $user['enabled']);
		self::assertSame(0, (int) $user['account_status']);
	}

	public function test_account_is_blocked(): void
	{
		$this->engine->set_account_status(2, 2);

		$user = $this->user('TestUser');

		self::assertSame(0, (int) $user['enabled']);
		self::assertSame(2, (int) $user['account_status']);
	}

	public function test_approved_account_is_notified(): void
	{
		$this->enable_mails();

		$this->engine->approve_user($this->user('PendingUser'), false);

		self::assertCount(1, $this->engine->sent_mails);
		self::assertSame('pending@example.test', $this->engine->sent_mails[0]['to']);
	}

	public function test_blocked_account_is_not_notified(): void
	{
		$this->enable_mails();

		$this->engine->approve_user($this->user('PendingUser'), 2);

		self::assertSame([], $this->engine->sent_mails);
	}

	/*
	 * The groups of the wiki
	 */

	public function test_group_is_loaded_by_its_name(): void
	{
		$group = $this->engine->load_usergroup('Users');

		self::assertNotNull($group, 'The core did not find the group of the wiki.');
		self::assertSame(3, (int) $group['group_id']);
		self::assertSame('Users', $group['group_name']);
		self::assertSame('Admin', $group['moderator']);
	}

	public function test_group_is_loaded_by_its_number(): void
	{
		$group = $this->engine->load_usergroup('', 3);

		self::assertNotNull($group, 'The core did not find the group of the wiki.');
		self::assertSame('Users', $group['group_name']);
	}

	public function test_group_that_does_not_exist(): void
	{
		self::assertNull($this->engine->load_usergroup('NoSuchGroup'));
	}

	/*
	 * The list of the users
	 */

	public function test_enabled_users_are_listed(): void
	{
		$users = $this->engine->load_users();

		self::assertIsArray($users, 'The core did not list the users of the wiki.');
		self::assertSame(
			['Admin', 'Deleted', 'SecondUser', 'System', 'TestUser'],
			array_column($users, 'user_name')
		);
	}

	public function test_disabled_users_are_listed_too(): void
	{
		$users = $this->engine->load_users(false);

		self::assertIsArray($users, 'The core did not list the users of the wiki.');
		self::assertContains('PendingUser', array_column($users, 'user_name'));
	}

	/*
	 * The mark of the visitor
	 */

	public function test_mark_of_visitor_is_written(): void
	{
		$this->login_as('TestUser');

		$user = $this->user('TestUser');

		$this->engine->update_last_mark($user);

		$row = $this->database->load_single(
			'SELECT last_mark FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertNotSame(
			'2024-01-02 00:00:00',
			$row['last_mark'],
			'The core did not write the mark of the visitor.'
		);
	}

	public function test_mark_of_visitor_is_only_written_when_visitor_asks_for_it(): void
	{
		$this->login_as('TestUser');

		$user = $this->user('TestUser');

		$this->engine->mark_read($user);

		$row = $this->database->load_single(
			'SELECT last_mark FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertSame(
			'2024-01-02 00:00:00',
			$row['last_mark'],
			'The core wrote the mark of the visitor although the visitor did not ask for it.'
		);
	}

	public function test_mark_of_visitor_is_written_when_visitor_asks_for_it(): void
	{
		$this->login_as('TestUser');

		$_GET['markread'] = '1';

		$user = $this->user('TestUser');

		$this->engine->mark_read($user);

		self::assertNotSame(
			'',
			$this->engine->get_user_setting('last_mark'),
			'The core did not mark the session of the visitor.'
		);
	}

	/*
	 * The token of the visitor that comes back
	 */

	public function test_token_is_created(): void
	{
		$this->engine->create_auth_token($this->user('TestUser'));

		$tokens = $this->database->load_all(
			'SELECT selector, token, user_id FROM ' . $this->database->table_prefix . 'auth_token'
		);

		self::assertCount(1, $tokens, 'The core did not create the token of the visitor.');
		self::assertSame(2, (int) $tokens[0]['user_id']);
		self::assertNotSame('', $this->engine->sess->get_cookie(AUTH_TOKEN));
	}

	public function test_token_logs_visitor_in(): void
	{
		$this->engine->create_auth_token($this->user('TestUser'));

		$user = $this->engine->check_auth_token();

		self::assertIsArray($user, 'The core did not log the visitor in with the token.');
		self::assertSame('TestUser', $user['user_name']);
	}

	public function test_token_of_visitor_is_renewed(): void
	{
		$this->engine->create_auth_token($this->user('TestUser'));

		$before = $this->engine->sess->get_cookie(AUTH_TOKEN);

		$this->engine->check_auth_token();

		self::assertNotSame(
			$before,
			$this->engine->sess->get_cookie(AUTH_TOKEN),
			'The core did not renew the token of the visitor.'
		);
	}

	public function test_token_that_is_not_known_is_ignored(): void
	{
		$this->engine->sess->set_cookie(AUTH_TOKEN, 'nosuchtokenvalue');

		self::assertFalse($this->engine->check_auth_token());
		self::assertContains(AUTH_TOKEN, $this->engine->sess->deleted_cookies);
	}

	public function test_tokens_of_user_are_deleted(): void
	{
		$this->engine->create_auth_token($this->user('TestUser'));
		$this->engine->create_auth_token($this->user('TestUser'));

		$this->engine->delete_auth_token(2);

		$tokens = $this->database->load_all(
			'SELECT auth_token_id FROM ' . $this->database->table_prefix . 'auth_token'
		);

		self::assertSame([], $tokens, 'The core did not delete the tokens of the user.');
	}

	/*
	 * The login and the logout
	 */

	public function test_login_puts_visitor_into_session(): void
	{
		$this->engine->login_user($this->user('TestUser'));

		self::assertSame('TestUser', $this->engine->get_user()['user_name'] ?? null);
		self::assertSame(1, $this->engine->sess->sticky_login);
	}

	public function test_login_counts_visit(): void
	{
		$this->engine->login_user($this->user('TestUser'));

		$user = $this->user('TestUser');

		self::assertSame(2, (int) $user['login_count']);
		self::assertSame(0, (int) $user['failed_login_count']);
	}

	public function test_login_forgets_failed_logins(): void
	{
		$this->engine->set_failed_login_count(2);

		$this->engine->login_user($this->user('TestUser'));

		$user = $this->user('TestUser');

		self::assertSame(0, (int) $user['failed_login_count']);
	}

	public function test_failed_login_is_counted(): void
	{
		$this->engine->set_failed_login_count(2);

		$user = $this->user('TestUser');

		self::assertSame(1, (int) $user['failed_login_count']);
	}

	public function test_login_with_remember_me_creates_token(): void
	{
		$this->engine->login_user($this->user('TestUser'), true);

		$tokens = $this->database->load_all(
			'SELECT auth_token_id FROM ' . $this->database->table_prefix . 'auth_token'
		);

		self::assertCount(1, $tokens, 'The core did not create the token of the visitor.');
	}

	public function test_login_without_remember_me_creates_no_token(): void
	{
		$this->engine->login_user($this->user('TestUser'));

		$tokens = $this->database->load_all(
			'SELECT auth_token_id FROM ' . $this->database->table_prefix . 'auth_token'
		);

		self::assertSame([], $tokens, 'The core created the token of the visitor.');
	}

	public function test_soft_login_does_not_count_visit(): void
	{
		$this->engine->soft_login($this->user('TestUser'));

		$user = $this->user('TestUser');

		self::assertSame('TestUser', $this->engine->get_user()['user_name'] ?? null);
		self::assertSame(1, (int) $user['login_count']);
	}

	public function test_visitor_is_authenticated_by_session(): void
	{
		$this->login_as('TestUser');

		$user = $this->engine->authenticate();

		self::assertIsArray($user, 'The core did not know the visitor of the request.');
		self::assertSame('TestUser', $user['user_name']);
	}

	public function test_visitor_is_authenticated_by_token(): void
	{
		$this->engine->create_auth_token($this->user('TestUser'));

		$user = $this->engine->authenticate();

		self::assertIsArray($user, 'The core did not log the visitor in with the token.');
		self::assertSame('TestUser', $user['user_name']);
	}

	public function test_guest_is_not_authenticated(): void
	{
		self::assertFalse($this->engine->authenticate());
	}

	public function test_logout_ends_session(): void
	{
		$this->login_as('TestUser');

		$this->engine->logout_user();

		self::assertNull($this->engine->get_user());
		self::assertSame(0, $this->engine->sess->sticky_login);
	}

	public function test_logout_deletes_tokens_of_visitor(): void
	{
		$this->login_as('TestUser');

		$this->engine->create_auth_token($this->user('TestUser'));

		$this->engine->logout_user();

		$tokens = $this->database->load_all(
			'SELECT auth_token_id FROM ' . $this->database->table_prefix . 'auth_token'
		);

		self::assertSame([], $tokens, 'The core did not delete the tokens of the visitor.');
		self::assertContains(AUTH_TOKEN, $this->engine->sess->deleted_cookies);
	}

	public function test_logout_of_guest_does_not_break_request(): void
	{
		$this->engine->logout_user();

		self::assertNull($this->engine->get_user());
	}

	public function test_delay_of_login_does_not_break_request(): void
	{
		$limit = ini_get('max_execution_time');

		$this->engine->login_delay(0);

		self::assertSame(
			$limit,
			ini_get('max_execution_time'),
			'The core did not restore the limit of the execution of the request.'
		);
	}

	/*
	 * The addresses of the users
	 */

	public function test_address_of_user_is_valid(): void
	{
		self::assertNull($this->engine->validate_email('new@example.test'));
	}

	public function test_address_of_user_is_not_given(): void
	{
		self::assertNotNull($this->engine->validate_email(''));
	}

	public function test_address_of_user_is_not_valid(): void
	{
		self::assertNotNull($this->engine->validate_email('not-an-address'));
	}

	public function test_address_of_user_is_already_known(): void
	{
		self::assertNotNull($this->engine->validate_email('tester@example.test'));
	}

	public function test_known_address_is_accepted_when_wiki_allows_it(): void
	{
		self::assertNull(
			$this->engine->validate_email('tester@example.test', false),
			'The core refused an address that the wiki allows.'
		);
	}

	public function test_address_of_user_is_valid_for_wiki(): void
	{
		self::assertTrue($this->engine->validate_email_address('new@example.test'));
		self::assertFalse($this->engine->validate_email_address('not-an-address'));
	}

	public function test_domain_of_address_is_in_list(): void
	{
		self::assertTrue(
			$this->engine->validate_email_domain('new@example.test', 'example.test, other.test')
		);
	}

	public function test_domain_of_address_is_not_in_list(): void
	{
		self::assertFalse(
			$this->engine->validate_email_domain('new@nosuchdomain.test', 'example.test')
		);
	}

	public function test_domain_of_forbidden_list_is_in_list_too(): void
	{
		// The list is a list of domains: the caller knows whether the list
		// holds the domains that the wiki allows or the domains that it
		// forbids. The core answers the same in both cases.
		self::assertTrue(
			$this->engine->validate_email_domain('new@example.test', 'example.test', false)
		);
	}

	public function test_address_of_domain_that_is_not_allowed_is_logged(): void
	{
		// The wiki of the fixture does not write the log (the level of the
		// log is zero), the test switches it on.
		$this->engine->db->log_level = 7;

		$before = count($this->log());

		$this->engine->validate_email_domain('new@nosuchdomain.test', 'example.test');

		self::assertCount(
			$before + 1,
			$this->log(),
			'The core did not log the address that the wiki does not allow.'
		);
	}

	public function test_address_of_forbidden_domain_is_not_logged(): void
	{
		$this->engine->db->log_level = 7;

		$before = count($this->log());

		$this->engine->validate_email_domain('new@nosuchdomain.test', 'example.test', false);

		self::assertCount(
			$before,
			$this->log(),
			'The core logged the address that the wiki does not allow.'
		);
	}

	public function test_address_without_domains_is_not_checked(): void
	{
		self::assertNull(
			$this->engine->validate_email_domain('new@example.test', ''),
			'The core checked the domain of an address although the wiki names no domain.'
		);
	}

	public function test_address_of_forbidden_domain_is_refused(): void
	{
		$this->engine->db->forbidden_email_domains = 'example.test';

		self::assertNotNull($this->engine->validate_email('new@example.test'));
	}

	public function test_address_of_allowed_domain_is_accepted(): void
	{
		$this->engine->db->allowed_email_domains = 'example.test';

		self::assertNull($this->engine->validate_email('new@example.test'));
	}
}
