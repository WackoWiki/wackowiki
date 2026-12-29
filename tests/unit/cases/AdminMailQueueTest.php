<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The mail queue health screen and queue-aware administration messages.
 */
final class AdminMailQueueTest extends AdminModuleTestCase
{
	private const NOW = 1700000000;

	protected function setUp(): void
	{
		parent::setUp();
		$this->database->enable_email = 1;
		$this->database->enable_email_notification = 1;
		$this->database->mail_queue_enabled = 1;
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'user_setting SET allow_massemail = 1, send_watchmail = 1');
	}

	public function test_health_screen_shows_operational_state_without_sensitive_payload(): void
	{
		$this->enqueue(1, MailQueue::RETRY);
		$queue = new MailQueue($this->database);
		$queue->start_worker('worker-a', 'cli-host', 42, self::NOW - 1000);
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . "mail_queue SET last_error = 'SMTP secret', last_error_class = 'smtp' WHERE queue_id = 1"
		);

		$output = $this->request('tool_mailqueue');

		self::assertStringContainsString('Mail queue health', $output);
		self::assertStringContainsString('worker-a', $output);
		self::assertStringContainsString('stale', $output);
		self::assertStringContainsString('retry', $output);
		self::assertStringContainsString('smtp', $output);
		self::assertStringNotContainsString('SMTP secret', $output);
		self::assertStringNotContainsString('user1@example.test', $output);
		self::assertStringNotContainsString('The body', $output);
		self::assertStringContainsString('name="mail_queue_retry"', $output);
	}

	public function test_retry_form_requeues_but_does_not_send(): void
	{
		$this->enqueue(1, MailQueue::RETRY);
		$output = $this->request('tool_mailqueue');
		$values = $this->form_values($output, 'mail_queue_retry');

		$this->post('tool_mailqueue', $values);

		$row = $this->database->load_single('SELECT * FROM ' . $this->database->table_prefix . 'mail_queue WHERE queue_id = 1');
		self::assertSame(MailQueue::PENDING, (int) $row['status']);
		self::assertSame(0, (int) $row['attempts']);
		self::assertSame('The body', $row['body']);
		self::assertSame([], $this->engine->sent_mails);
		self::assertStringContainsString('No mail was sent from the administration panel', implode(' ', array_column($this->messages(), 0)));
	}

	public function test_purge_form_deletes_only_terminal_metadata(): void
	{
		$this->enqueue(1, MailQueue::DEAD);
		$output = $this->request('tool_mailqueue');
		$values = $this->form_values($output, 'mail_queue_delete');

		$this->post('tool_mailqueue', $values);

		self::assertNull($this->database->load_single('SELECT queue_id FROM ' . $this->database->table_prefix . 'mail_queue WHERE queue_id = 1'));
		self::assertStringContainsString('metadata was purged', implode(' ', array_column($this->messages(), 0)));
	}

	public function test_test_mail_message_distinguishes_queued_from_sent(): void
	{
		$this->post('config_email', ['send_test_email' => '1']);

		self::assertStringContainsString('The test email has been queued', implode(' ', array_column($this->messages(), 0)));
		$row = $this->database->load_single('SELECT kind FROM ' . $this->database->table_prefix . 'mail_queue LIMIT 1');
		self::assertSame('test', $row['kind']);
		self::assertSame([], $this->engine->sent_mails);

		$this->database->mail_queue_enabled = 0;
		$this->post('config_email', ['send_test_email' => '1']);

		self::assertStringContainsString('The test email has been sent', implode(' ', array_column($this->messages(), 0)));
		self::assertCount(1, $this->engine->sent_mails);
	}

	public function test_mass_mail_is_queued_and_deduplicated(): void
	{
		$post = [
			'_action' => 'massemail',
			'group_id' => '3',
			'mail_subject' => 'Campaign',
			'mail_body' => 'The body',
		];

		$this->post('massemail', $post);
		$this->post('massemail', $post);

		$rows = $this->database->load_all('SELECT * FROM ' . $this->database->table_prefix . 'mail_queue ORDER BY queue_id');
		self::assertCount(2, $rows);
		self::assertSame(['mass_mail', 'mass_mail'], array_column($rows, 'kind'));
		self::assertSame([], $this->engine->sent_mails);
		self::assertStringContainsString('Mass email queued', implode(' ', array_column($this->messages(), 0)));
	}

	public function test_email_settings_can_disable_new_enqueueing(): void
	{
		$output = $this->request('config_email');
		$values = $this->form_values($output, 'email', ['mail_queue_enabled' => 0]);

		$this->post('config_email', $values);

		self::assertSame(0, $this->database->mail_queue_enabled);
		self::assertStringContainsString('name="mail_queue_enabled"', $output);
	}

	public function test_digest_interval_can_be_enabled(): void
	{
		$output = $this->request('config_email');
		$values = $this->form_values($output, 'email', ['mail_queue_digest_interval' => 3600]);

		$this->post('config_email', $values);

		self::assertSame(3600, $this->database->mail_queue_digest_interval);
		self::assertStringContainsString('name="mail_queue_digest_interval"', $output);
	}

	private function enqueue(int $number, int $status): void
	{
		$queue = new MailQueue($this->database);
		$queue->enqueue(new MailMessage(
			kind: MailKind::GENERIC,
			email_to: 'user' . $number . '@example.test',
			name_to: 'User ' . $number,
			subject: 'The subject',
			body: 'The body',
		), '00000000-0000-4000-8000-' . str_pad((string) $number, 12, '0', STR_PAD_LEFT), self::NOW);
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'mail_queue SET status = ' . $status . ', attempts = 2 WHERE queue_id = ' . $number
		);
	}
}
