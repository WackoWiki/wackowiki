<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Dispatch-time account, recipient, credential and read-ACL policy.
 */
final class MailDispatchPolicyTest extends CoreTestCase
{
	private const NOW = 1700000000;
	private const UUID_1 = '00000000-0000-4000-8000-000000000001';
	private const UUID_2 = '00000000-0000-4000-8000-000000000002';

	protected function setUp(): void
	{
		parent::setUp();
		$this->enable_mails();
	}

	public function test_current_recipient_address_is_resolved(): void
	{
		$this->set_user_value(2, 'email', 'current@example.test');
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . "user_setting SET user_lang = 'de' WHERE user_id = 2");
		$policy = $this->policy();
		$message = $this->message(MailKind::WATCH);

		self::assertTrue($policy->allows($message, self::NOW));
		self::assertSame('current@example.test', $policy->resolve($message, self::NOW)->email_to);
		self::assertSame('TestUser', $policy->resolve($message, self::NOW)->name_to);
		self::assertSame('de', $policy->resolve($message, self::NOW)->locale);
	}

	public function test_a_disabled_recipient_is_suppressed(): void
	{
		$this->set_user_value(2, 'enabled', 0);

		self::assertFalse($this->policy()->allows($this->message(MailKind::WATCH), self::NOW));
	}

	public function test_a_pending_or_denied_recipient_is_suppressed(): void
	{
		$this->set_user_value(2, 'account_status', 1);

		self::assertFalse($this->policy()->allows($this->message(MailKind::WATCH), self::NOW));
	}

	public function test_an_unconfirmed_recipient_is_suppressed(): void
	{
		$this->set_user_value(2, 'email_confirm', 'pending');

		self::assertFalse($this->policy()->allows($this->message(MailKind::WATCH), self::NOW));
	}

	public function test_a_changed_watch_preference_is_suppressed(): void
	{
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'user_setting SET send_watchmail = 0 WHERE user_id = 2');

		self::assertFalse($this->policy()->allows($this->message(MailKind::WATCH), self::NOW));
	}

	public function test_read_access_revoked_after_enqueue_is_suppressed(): void
	{
		$this->engine->save_acl($this->page_id('TestPage'), 'read', 'TestUser');

		self::assertFalse($this->policy()->allows($this->message(MailKind::WATCH, 3), self::NOW));
		self::assertTrue($this->policy()->allows($this->message(MailKind::WATCH, 2), self::NOW));
	}

	public function test_administrator_of_request_does_not_lend_rights(): void
	{
		$this->login_as('Admin');
		$this->engine->save_acl($this->page_id('TestPage'), 'read', 'TestUser');

		self::assertFalse($this->policy()->allows($this->message(MailKind::WATCH, 3), self::NOW));
	}

	public function test_comment_and_parent_acl_changes_are_honored(): void
	{
		$this->engine->save_acl($this->page_id('Comment1'), 'read', 'TestUser');
		$message = $this->message(MailKind::WATCH, 3, $this->page_id('TestPage'), $this->page_id('Comment1'));

		self::assertFalse($this->policy()->allows($message, self::NOW));

		$this->engine->save_acl($this->page_id('Comment1'), 'read', '*');
		$this->engine->save_acl($this->page_id('TestPage'), 'read', 'TestUser');

		self::assertFalse($this->policy()->allows($message, self::NOW));
		self::assertFalse($this->policy()->allows(
			$this->message(MailKind::WATCH, 3, $this->page_id('Comment1'), $this->page_id('Comment1')),
			self::NOW
		));
	}

	public function test_group_aliases_and_inherited_acls_are_evaluated(): void
	{
		$this->engine->save_acl($this->page_id('HomePage'), 'read', 'Reviewer');
		$access = new MailAccess($this->database);

		self::assertTrue($access->can_read($this->page_id('HomePage'), ['user_id' => 2, 'user_name' => 'TestUser']));
		self::assertFalse($access->can_read($this->page_id('HomePage'), ['user_id' => 3, 'user_name' => 'SecondUser']));

		$this->engine->save_acl($this->page_id('TestPage'), 'read', 'SecondUser');
		$this->database->sql_query(
			'DELETE FROM ' . $this->database->table_prefix . 'acl WHERE page_id = ' . $this->page_id('TestPage/SubPage') . " AND privilege = 'read'"
		);

		self::assertTrue($access->can_read($this->page_id('TestPage/SubPage'), ['user_id' => 3, 'user_name' => 'SecondUser']));
	}

	public function test_deleted_pages_and_comments_are_suppressed(): void
	{
		$page_id = $this->page_id('TestPage');
		$comment_id = $this->page_id('Comment1');
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'page SET deleted = 1 WHERE page_id = ' . $page_id);

		self::assertFalse($this->policy()->allows($this->message(MailKind::WATCH), self::NOW));

		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'page SET deleted = 0 WHERE page_id = ' . $page_id);
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'page SET deleted = 1 WHERE page_id = ' . $comment_id);

		self::assertFalse($this->policy()->allows($this->message(MailKind::WATCH, 2, $page_id, $comment_id), self::NOW));
	}

	public function test_a_deleted_file_is_suppressed(): void
	{
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'file SET deleted = 1 WHERE file_id = 1');
		$message = $this->message(MailKind::MODERATOR, 2, $this->page_id('TestPage'), 1, ['object_type' => 'file']);

		self::assertFalse($this->policy()->allows($message, self::NOW));
	}

	public function test_mass_mail_uses_current_address_and_preference(): void
	{
		$this->set_user_value(2, 'email', 'mass@example.test');
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'user_setting SET allow_massemail = 1 WHERE user_id = 2');
		$policy = $this->policy();
		$message = $this->message(MailKind::MASS_MAIL, 2, 0);

		self::assertTrue($policy->allows($message, self::NOW));
		self::assertSame('mass@example.test', $policy->resolve($message, self::NOW)->email_to);

		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'user_setting SET allow_massemail = 0 WHERE user_id = 2');

		self::assertFalse($this->policy()->allows($message, self::NOW));
	}

	public function test_password_reset_token_revocation_and_address_changes_are_suppressed(): void
	{
		$this->set_user_value(2, 'change_password', 'reset-hash');
		$message = $this->message(MailKind::PASSWORD_RESET, 2, 0, 0, ['password_reset_hash' => 'reset-hash']);

		self::assertTrue($this->policy()->allows($message, self::NOW));

		$this->set_user_value(2, 'change_password', 'new-hash');
		self::assertFalse($this->policy()->allows($message, self::NOW));

		$this->set_user_value(2, 'change_password', 'reset-hash');
		$this->set_user_value(2, 'email', 'changed@example.test');
		self::assertFalse($this->policy()->allows($message, self::NOW));
	}

	public function test_email_confirmation_token_revocation_is_suppressed(): void
	{
		$this->set_user_value(2, 'email_confirm', 'confirm-hash');
		$message = $this->message(MailKind::EMAIL_CONFIRMATION, 2, 0, 0, ['email_confirmation_hash' => 'confirm-hash']);

		self::assertTrue($this->policy()->allows($message, self::NOW));

		$this->set_user_value(2, 'email_confirm', '');
		self::assertFalse($this->policy()->allows($message, self::NOW));
	}

	public function test_generic_account_mail_does_not_inherit_page_acl_rules(): void
	{
		$this->engine->save_acl($this->page_id('TestPage'), 'read', 'TestUser');
		$this->set_user_value(3, 'email', 'new-address@example.test');
		$policy = $this->policy();
		$message = $this->message(MailKind::ACCOUNT, 3);

		self::assertTrue($policy->allows($message, self::NOW));
		self::assertSame('second@example.test', $policy->resolve($message, self::NOW)->email_to);
	}

	public function test_global_mail_switches_are_rechecked(): void
	{
		$this->database->enable_email = 0;
		self::assertFalse($this->policy()->allows($this->message(MailKind::GENERIC), self::NOW));

		$this->database->enable_email = 1;
		$this->database->enable_email_notification = 0;
		self::assertFalse($this->policy()->allows($this->message(MailKind::WATCH), self::NOW));
		self::assertTrue($this->policy()->allows($this->message(MailKind::GENERIC), self::NOW));
	}

	public function test_missing_recipients_and_objects_are_suppressed(): void
	{
		self::assertFalse($this->policy()->allows($this->message(MailKind::WATCH, 99), self::NOW));
		self::assertFalse($this->policy()->allows($this->message(MailKind::WATCH, 2, 999), self::NOW));
	}

	public function test_worker_resolves_recipients_and_suppresses_revoked_access(): void
	{
		$this->engine->save_acl($this->page_id('TestPage'), 'read', 'TestUser');
		$this->set_user_value(2, 'email', 'worker-current@example.test');
		$token = 0;
		$queue = new MailQueue($this->database, static function () use (&$token): string
		{
			return '10000000-0000-4000-8000-' . str_pad((string) ++$token, 12, '0', STR_PAD_LEFT);
		});
		$queue->enqueue($this->message(MailKind::WATCH, 2), self::UUID_1, self::NOW);
		$queue->enqueue($this->message(MailKind::WATCH, 3), self::UUID_2, self::NOW);
		$transport = new RecordingMailTransport();
		$worker = new MailWorker($queue, $transport, $this->policy());

		$outcomes = $worker->run_once('worker-a', self::NOW);

		self::assertSame(['sent', 'suppressed'], array_column($outcomes, 'status'));
		self::assertCount(1, $transport->messages);
		self::assertSame('worker-current@example.test', $transport->messages[0]->email_to);
		self::assertNull($queue->find_by_uuid(self::UUID_1));
		$suppressed = $queue->find_by_uuid(self::UUID_2);
		self::assertSame(MailQueue::SUPPRESSED, (int) $suppressed['status']);
		self::assertSame('', $suppressed['recipient_email']);
		self::assertSame('', $suppressed['body']);
	}

	public function test_a_page_save_queues_without_transport_and_worker_delivers_afterwards(): void
	{
		$page_id = $this->page_id('TestPage');
		$this->database->mail_queue_enabled = 1;
		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'watch (user_id, page_id, watch_time) VALUES (2, ' . $page_id . ", '2024-01-02 00:00:00')"
		);
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'user_setting SET notify_page = 1 WHERE user_id = 2');
		$this->login_as('SecondUser');

		$this->engine->save_page('TestPage', 'The asynchronously changed body.', 'The asynchronous title');

		self::assertSame([], $this->engine->sent_mails);
		$queue = new MailQueue($this->database);
		$rows = $queue->due(self::NOW);
		self::assertCount(1, $rows);
		self::assertSame('watch', $rows[0]['kind']);
		self::assertSame(4, (int) $rows[0]['revision_id']);

		$transport = new RecordingMailTransport();
		$worker = new MailWorker($queue, $transport, $this->policy());
		$outcomes = $worker->run_once('worker-a', self::NOW);

		self::assertSame(['sent'], array_column($outcomes, 'status'));
		self::assertCount(1, $transport->messages);
		self::assertSame([], $queue->count_by_status());
		self::assertSame([], $this->engine->sent_mails);
	}

	private function policy(): WackoMailDispatchPolicy
	{
		return new WackoMailDispatchPolicy($this->database);
	}

	/**
	 * @param array<string, mixed> $context
	 */
	private function message(MailKind $kind, int $recipient = 2, int $page_id = 2, int $object_id = 0, array $context = []): MailMessage
	{
		$addresses = [
			2 => 'tester@example.test',
			3 => 'second@example.test',
			99 => 'missing@example.test',
		];
		$names = [2 => 'TestUser', 3 => 'SecondUser', 99 => 'Missing'];

		return new MailMessage(
			kind: $kind,
			email_to: $addresses[$recipient],
			name_to: $names[$recipient],
			subject: 'The subject',
			body: 'The body',
			recipient_user_id: $recipient,
			page_id: $page_id,
			object_id: $object_id ?: $page_id,
			context: $context + ['object_type' => 'page'],
		);
	}

	private function set_user_value(int $user_id, string $field, string|int $value): void
	{
		$allowed = ['email', 'enabled', 'account_status', 'email_confirm', 'change_password'];

		if (!in_array($field, $allowed, true))
		{
			throw new InvalidArgumentException('Unknown user field in the fixture.');
		}

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user SET ' . $field . ' = ' . $this->database->q((string) $value) . ' WHERE user_id = ' . $user_id
		);
	}
}
