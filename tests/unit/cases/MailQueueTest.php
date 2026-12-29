<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/class/mailqueue.php';

/**
 * The durable queue schema, idempotent enqueue and due-candidate reads.
 */
final class MailQueueTest extends CoreTestCase
{
	private const UUID_1 = '00000000-0000-4000-8000-000000000001';
	private const UUID_2 = '00000000-0000-4000-8000-000000000002';
	private const UUID_3 = '00000000-0000-4000-8000-000000000003';
	private const UUID_4 = '00000000-0000-4000-8000-000000000004';
	private const UUID_5 = '00000000-0000-4000-8000-000000000005';
	private const UUID_6 = '00000000-0000-4000-8000-000000000006';
	private const NOW = 1700000000;

	private MailQueue $queue;

	protected function setUp(): void
	{
		parent::setUp();

		$this->queue = new MailQueue($this->database);
	}

	public function test_schema_holds_queue_and_its_indexes(): void
	{
		$tables = $this->database->load_all(
			"SELECT name FROM sqlite_master WHERE type = 'table' AND name = 'w_mail_queue'"
		);
		$indexes = array_column(
			$this->database->load_all(
				"SELECT name FROM sqlite_master WHERE type = 'index' AND tbl_name = 'w_mail_queue'"
			),
			'name'
		);

		self::assertCount(1, $tables);
		self::assertContains('mail_queue_idx_message_uuid', $indexes);
		self::assertContains('mail_queue_idx_dedupe_hash', $indexes);
		self::assertContains('mail_queue_idx_due', $indexes);
		self::assertContains('mail_queue_idx_lease', $indexes);
		self::assertContains('mail_queue_idx_recipient_user', $indexes);
		self::assertContains('mail_queue_idx_page', $indexes);
	}

	public function test_enqueue_stores_message_and_its_metadata(): void
	{
		$row = $this->queue->enqueue($this->message(MailKind::WATCH, [
			'headers' => ['Message-ID' => '<message-1@example.test>'],
			'email_from' => 'noreply@example.test',
			'name_from' => 'Example Wiki',
			'recipient_user_id' => 2,
			'page_id' => 4,
			'object_id' => 6,
			'revision_id' => 8,
			'locale' => 'en',
			'dedupe_key' => 'watch:2:4:6',
			'digest_key' => 'watch:2:daily',
			'available_at' => self::NOW + 10,
			'expires_at' => self::NOW + 100,
			'context' => ['source' => 'test', 'path' => '/Cluster/Page'],
		]), self::UUID_1, self::NOW);

		self::assertSame(self::UUID_1, $row['message_uuid']);
		self::assertSame('watch', $row['kind']);
		self::assertSame(75, (int) $row['priority']);
		self::assertSame(MailQueue::PENDING, (int) $row['status']);
		self::assertSame('watch:2:daily', $row['digest_key']);
		self::assertSame('tester@example.test', $row['recipient_email']);
		self::assertSame('Test User', $row['recipient_name']);
		self::assertSame(2, (int) $row['recipient_user_id']);
		self::assertSame('noreply@example.test', $row['sender_email']);
		self::assertSame('Example Wiki', $row['sender_name']);
		self::assertSame('The subject', $row['subject']);
		self::assertSame('The body', $row['body']);
		self::assertSame(['Message-ID' => '<message-1@example.test>'], json_decode($row['headers_json'], true));
		self::assertSame(['source' => 'test', 'path' => '/Cluster/Page'], json_decode($row['context_json'], true));
		self::assertSame('en', $row['locale']);
		self::assertSame(4, (int) $row['page_id']);
		self::assertSame(6, (int) $row['object_id']);
		self::assertSame(8, (int) $row['revision_id']);
		self::assertSame('2023-11-14 22:13:20', $row['created']);
		self::assertSame('2023-11-14 22:13:30', $row['available_at']);
		self::assertSame('2023-11-14 22:15:00', $row['expires_at']);
		self::assertSame(0, (int) $row['attempts']);
		self::assertSame(
			hash('sha256', 'tester@example.test' . "\0" . 'watch:2:4:6'),
			$row['dedupe_hash']
		);
		self::assertSame([MailQueue::PENDING => 1], $this->queue->count_by_status());
	}

	public function test_enqueue_with_same_dedupe_key_returns_existing_row(): void
	{
		$first = $this->queue->enqueue($this->message(MailKind::WATCH, [
			'dedupe_key' => 'same-event',
		]), self::UUID_1, self::NOW);
		$second = $this->queue->enqueue($this->message(MailKind::WATCH, [
			'dedupe_key' => 'same-event',
		]), self::UUID_2, self::NOW + 1);

		self::assertSame($first['queue_id'], $second['queue_id']);
		self::assertSame($first['message_uuid'], $second['message_uuid']);
		self::assertSame([MailQueue::PENDING => 1], $this->queue->count_by_status());
	}

	public function test_dedupe_is_scoped_by_recipient(): void
	{
		$this->queue->enqueue($this->message(MailKind::WATCH, [
			'dedupe_key' => 'same-event',
		]), self::UUID_1, self::NOW);
		$this->queue->enqueue($this->message(MailKind::WATCH, [
			'email_to' => 'other@example.test',
			'dedupe_key' => 'same-event',
		]), self::UUID_2, self::NOW);

		self::assertSame([MailQueue::PENDING => 2], $this->queue->count_by_status());
	}

	public function test_enqueue_without_a_dedupe_key_allows_same_content_twice(): void
	{
		$this->queue->enqueue($this->message(MailKind::GENERIC), self::UUID_1, self::NOW);
		$this->queue->enqueue($this->message(MailKind::GENERIC), self::UUID_2, self::NOW);

		self::assertSame([MailQueue::PENDING => 2], $this->queue->count_by_status());
	}

	public function test_due_orders_by_priority_and_excludes_ineligible_rows(): void
	{
		$this->queue->enqueue($this->message(MailKind::MASS_MAIL), self::UUID_3, self::NOW);
		$this->queue->enqueue($this->message(MailKind::WATCH), self::UUID_1, self::NOW);
		$this->queue->enqueue($this->message(MailKind::PASSWORD_RESET), self::UUID_2, self::NOW);
		$this->queue->enqueue($this->message(MailKind::GENERIC, [
			'available_at' => self::NOW + 100,
		]), self::UUID_4, self::NOW);
		$this->queue->enqueue($this->message(MailKind::GENERIC, [
			'expires_at' => self::NOW - 1,
		]), self::UUID_5, self::NOW);
		$this->queue->enqueue($this->message(MailKind::WATCH), self::UUID_6, self::NOW + 1);
		$this->database->sql_query('UPDATE w_mail_queue SET status = ' . MailQueue::LEASED . ' WHERE message_uuid = ' . $this->database->q(self::UUID_6));
		$this->database->sql_query('UPDATE w_mail_queue SET status = ' . MailQueue::RETRY . ' WHERE message_uuid = ' . $this->database->q(self::UUID_3));

		$due = array_column($this->queue->due(self::NOW + 2), 'message_uuid');

		self::assertSame([self::UUID_2, self::UUID_1, self::UUID_3], $due);
	}

	public function test_due_honors_limit(): void
	{
		$this->queue->enqueue($this->message(MailKind::WATCH), self::UUID_1, self::NOW);
		$this->queue->enqueue($this->message(MailKind::PASSWORD_RESET), self::UUID_2, self::NOW + 1);

		self::assertSame([self::UUID_2], array_column($this->queue->due(self::NOW + 2, 1), 'message_uuid'));
	}

	public function test_default_delivery_time_is_creation_time_and_there_is_no_expiry(): void
	{
		$row = $this->queue->enqueue($this->message(MailKind::GENERIC), self::UUID_1, self::NOW);

		self::assertSame($row['created'], $row['available_at']);
		self::assertNull($row['expires_at']);
	}

	/**
	 * @param array<string, mixed> $overrides
	 */
	private function message(MailKind $kind, array $overrides = []): MailMessage
	{
		$values = array_merge([
			'kind' => $kind,
			'email_to' => 'tester@example.test',
			'name_to' => 'Test User',
			'subject' => 'The subject',
			'body' => 'The body',
		], $overrides);

		return new MailMessage(...$values);
	}
}
