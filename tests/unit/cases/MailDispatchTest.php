<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Opt-in producer integration, scheduling and durable enqueue behavior.
 */
final class MailDispatchTest extends CoreTestCase
{
	use RunsActions;

	private const NOW = 1700000000;

	public function test_synchronous_delivery_remains_default(): void
	{
		$this->enable_mails();

		$this->engine->send_user_email($this->user('TestUser'), 'The subject', 'The body');

		self::assertCount(1, $this->engine->sent_mails);
		self::assertSame([], $this->queue_rows());
	}

	public function test_queue_mode_enqueues_without_calling_transport(): void
	{
		$this->enable_queue();

		$this->engine->send_user_email(
			$this->user('TestUser'),
			'The subject',
			'The body',
			['Message-ID' => '<message-1@example.test>']
		);

		self::assertSame([], $this->engine->sent_mails);
		$rows = $this->queue_rows();
		self::assertCount(1, $rows);
		$row = $rows[0];
		self::assertSame('generic', $row['kind']);
		self::assertSame(50, (int) $row['priority']);
		self::assertSame(2, (int) $row['recipient_user_id']);
		self::assertSame('en', $row['locale']);
		self::assertSame('2023-11-14 22:13:20', $row['available_at']);
		self::assertSame('2023-11-21 22:13:20', $row['expires_at']);
		self::assertSame(['Message-ID' => '<message-1@example.test>'], json_decode($row['headers_json'], true));
		self::assertStringStartsWith('[MyWikiSite] The subject', $row['subject']);
		self::assertStringContainsString('Hello TestUser', $row['body']);
	}

	public function test_password_mail_uses_token_dedupe_and_credential_expiry(): void
	{
		$this->enable_queue();
		$user = $this->user('TestUser');

		$this->engine->notify_password_reset($user, 'first-code');
		$this->engine->notify_password_reset($user, 'first-code');

		$rows = $this->queue_rows();
		self::assertCount(1, $rows);
		$row = $rows[0];
		$expected_hash = hash_hmac('sha256', 'first-code', $this->database->system_seed_hash);
		$context = json_decode($row['context_json'], true);
		self::assertSame('password_reset', $row['kind']);
		self::assertSame(0, (int) $row['priority']);
		self::assertSame('2023-11-14 23:13:20', $row['expires_at']);
		self::assertSame($expected_hash, $context['password_reset_hash']);
		self::assertSame(hash('sha256', $row['recipient_email'] . "\0" . 'password_reset:2:' . $expected_hash), $row['dedupe_hash']);
		self::assertStringNotContainsString('first-code', $row['context_json']);

		$this->engine->notify_password_reset($user, 'second-code');
		self::assertCount(2, $this->queue_rows());
		self::assertSame([], $this->engine->sent_mails);
	}

	public function test_watcher_metadata_and_dedupe_use_changed_version(): void
	{
		$this->enable_queue();
		$page_id = $this->page_id('TestPage');
		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'watch (user_id, page_id, watch_time) VALUES (2, ' . $page_id . ", '2024-01-02 00:00:00')"
		);
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'user_setting SET notify_page = 1 WHERE user_id = 2');

		for ($i = 0; $i < 2; $i++)
		{
			$this->engine->notify_watcher($page_id, 0, 'TestPage', 'Test Page', null, 3, 'SecondUser', false);
		}

		$rows = $this->queue_rows();
		self::assertCount(1, $rows);
		$row = $rows[0];
		$context = json_decode($row['context_json'], true);
		self::assertSame('watch', $row['kind']);
		self::assertSame($page_id, (int) $row['page_id']);
		self::assertSame($page_id, (int) $row['object_id']);
		self::assertSame(3, (int) $row['revision_id']);
		self::assertSame('page', $context['object_type']);
		self::assertSame('page', $context['event']);
		self::assertSame('notify_watcher', $context['producer']);
		self::assertSame([], $this->engine->sent_mails);
	}

	public function test_mass_mail_uses_a_stable_recipient_scoped_campaign(): void
	{
		$this->enable_queue();
		$metadata = [
			'dedupe_key' => 'massemail:campaign-1',
			'context' => ['producer' => 'admin_massemail', 'campaign_id' => 'campaign-1'],
		];

		foreach (['TestUser', 'SecondUser', 'TestUser', 'SecondUser'] as $name)
		{
			$this->engine->send_user_message($this->user($name), 'Campaign', 'The body', [], MailKind::MASS_MAIL, $metadata);
		}

		$rows = $this->queue_rows();
		self::assertCount(2, $rows);
		self::assertSame(['mass_mail', 'mass_mail'], array_column($rows, 'kind'));
		self::assertSame(['campaign-1', 'campaign-1'], array_map(
			static fn (array $row): string => json_decode($row['context_json'], true)['campaign_id'],
			$rows
		));
	}

	public function test_signup_confirmation_uses_token_hash_for_dedupe(): void
	{
		$this->enable_queue();
		$user = $this->user('TestUser');

		$this->engine->notify_user_signup($user, true);
		$this->engine->notify_user_signup($user, true);

		$rows = $this->queue_rows();
		self::assertCount(2, $rows);
		$first = json_decode($rows[0]['context_json'], true);
		$second = json_decode($rows[1]['context_json'], true);
		self::assertNotSame($first['email_confirmation_hash'], $second['email_confirmation_hash']);
		self::assertSame($second['email_confirmation_hash'], $this->user('TestUser')['email_confirm']);
		self::assertSame('email_confirmation', $rows[0]['kind']);
		self::assertSame('2023-11-14 23:13:20', $rows[0]['expires_at']);
	}

	public function test_raw_messages_keep_their_content_in_both_modes(): void
	{
		$this->enable_mails();
		$message = new MailMessage(
			kind: MailKind::GENERIC,
			email_to: 'reader@example.test',
			name_to: 'Reader',
			subject: 'Raw subject',
			body: 'Raw body',
			context: ['producer' => 'community_sendpage'],
		);

		$this->engine->send_mail_message($message);

		self::assertSame('Raw subject', $this->engine->sent_mails[0]['subject']);
		self::assertSame('Raw body', $this->engine->sent_mails[0]['body']);

		$this->database->mail_queue_enabled = 1;
		$this->engine->send_mail_message($message);
		$row = $this->queue_rows()[0];

		self::assertCount(1, $this->engine->sent_mails);
		self::assertSame('Raw subject', $row['subject']);
		self::assertSame('Raw body', $row['body']);
		self::assertSame('community_sendpage', json_decode($row['context_json'], true)['producer']);
	}

	public function test_an_enqueue_failure_does_not_fall_back_to_smtp(): void
	{
		$this->enable_queue();
		$this->database->sql_query('DROP TABLE ' . $this->database->table_prefix . 'mail_queue');

		try
		{
			$this->engine->send_user_email($this->user('TestUser'), 'The subject', 'The body');
			self::fail('The enqueue failure was hidden.');
		}
		catch (RuntimeException $error)
		{
			self::assertStringContainsString('mail_queue', $error->getMessage());
		}

		self::assertSame([], $this->engine->sent_mails);
	}

	public function test_password_recovery_action_says_code_is_queued(): void
	{
		$this->enable_queue();
		$_POST = ['_action' => 'forgot_password', 'user_name' => 'TestUser', 'email' => 'tester@example.test'];
		$_REQUEST = $_POST;

		$output = $this->run_action($this->engine, 'changepassword');

		self::assertSame('', $output);
		self::assertStringContainsString('queued for delivery by email', implode(' ', array_column($this->engine->sess->sticky_messages, 0)));
		$rows = $this->queue_rows();
		self::assertCount(1, $rows);
		self::assertSame('password_reset', $rows[0]['kind']);
		self::assertSame([], $this->engine->sent_mails);
	}

	public function test_confirmation_screen_says_code_is_queued(): void
	{
		$this->enable_queue();

		$this->engine->notify_email_confirm($this->user('TestUser'));

		self::assertStringContainsString('queued for delivery to your address', implode(' ', array_column($this->engine->sess->sticky_messages, 0)));
		self::assertCount(1, $this->queue_rows());
		self::assertSame([], $this->engine->sent_mails);
	}

	private function enable_queue(): void
	{
		$this->enable_mails();
		$this->database->mail_queue_enabled = 1;
		$this->database->mail_queue_max_age_days = 7;
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	private function queue_rows(): array
	{
		return $this->database->load_all('SELECT * FROM ' . $this->database->table_prefix . 'mail_queue ORDER BY queue_id');
	}
}
