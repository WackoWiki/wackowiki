<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Worker health, queue metrics, retention and safe administration actions.
 */
final class MailQueueOperationTest extends CoreTestCase
{
	private const NOW = 1700000000;

	private MailQueue $queue;

	protected function setUp(): void
	{
		parent::setUp();
		$this->queue = new MailQueue($this->database);
	}

	public function test_worker_heartbeat_is_upserted_and_finished(): void
	{
		$this->queue->start_worker('worker-a', 'first-host', 100, self::NOW);
		$this->queue->start_worker('worker-a', 'second-host', 200, self::NOW + 10);
		$this->queue->finish_worker('worker-a', self::NOW + 20, ['summary' => ['sent' => 2], 'purged' => 0]);

		$workers = $this->queue->workers();
		self::assertCount(1, $workers);
		$worker = $workers[0];
		self::assertSame('second-host', $worker['host']);
		self::assertSame(200, (int) $worker['pid']);
		self::assertSame('2023-11-14 22:13:30', $worker['started']);
		self::assertSame('2023-11-14 22:13:40', $worker['heartbeat']);
		self::assertSame('2023-11-14 22:13:40', $worker['stopped']);
		self::assertSame(['summary' => ['sent' => 2], 'purged' => 0], json_decode($worker['last_result'], true));
	}

	public function test_metrics_include_queue_depth_age_and_workers(): void
	{
		$this->enqueue(1, self::NOW + 100);
		$this->enqueue(2, self::NOW + 50);
		$this->queue->start_worker('worker-a', 'cli-host', 42, self::NOW);

		$metrics = $this->queue->metrics();

		self::assertSame([MailQueue::PENDING => 2], $metrics['counts']);
		self::assertSame('2023-11-14 22:14:10', $metrics['oldest_pending']);
		self::assertSame('worker-a', $metrics['workers'][0]['worker_id']);
	}

	public function test_only_an_intact_retry_row_can_be_requeued(): void
	{
		$this->enqueue(1);
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'mail_queue SET status = ' . MailQueue::RETRY . ', attempts = 2 WHERE queue_id = 1');

		self::assertTrue($this->queue->retry(1, self::NOW));
		$row = $this->queue->find_by_uuid($this->uuid(1));
		self::assertSame(MailQueue::PENDING, (int) $row['status']);
		self::assertSame(0, (int) $row['attempts']);
		self::assertSame('The body', $row['body']);
		self::assertFalse($this->queue->retry(1, self::NOW));

		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'mail_queue SET status = ' . MailQueue::DEAD . ' WHERE queue_id = 1');
		self::assertFalse($this->queue->retry(1, self::NOW));
		self::assertTrue($this->queue->delete_terminal(1));
		self::assertNull($this->queue->find_by_uuid($this->uuid(1)));
	}

	public function test_retention_purges_only_old_terminal_rows(): void
	{
		$this->enqueue(1);
		$this->enqueue(2);
		$this->enqueue(3);
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'mail_queue SET status = ' . MailQueue::DEAD . ', ' .
			"last_attempt_at = '2023-10-01 00:00:00' WHERE queue_id = 1"
		);
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'mail_queue SET status = ' . MailQueue::SUPPRESSED . ', ' .
			"last_attempt_at = '2023-11-14 00:00:00' WHERE queue_id = 2"
		);

		self::assertSame(1, $this->queue->purge_terminal(self::NOW, 30));
		self::assertNull($this->queue->find_by_uuid($this->uuid(1)));
		self::assertNotNull($this->queue->find_by_uuid($this->uuid(2)));
		self::assertNotNull($this->queue->find_by_uuid($this->uuid(3)));
	}

	public function test_application_uses_configured_limits_and_writes_health(): void
	{
		$this->enqueue(1);
		$this->enqueue(2);
		$this->enqueue(3);
		$application = new MailQueueApplication(
			new MailWorker($this->queue, new RecordingMailTransport(), new NullMailDispatchPolicy()),
			'worker-a',
			self::NOW,
			$this->queue,
			'cli-host',
			42,
			2,
			30
		);

		$result = $application->run(MailQueueApplication::options(['--once']));

		self::assertSame(2, $result['processed']);
		self::assertSame(0, $result['purged']);
		self::assertSame([MailQueue::PENDING => 1], $this->queue->count_by_status());
		$worker = $this->queue->workers()[0];
		self::assertSame('cli-host', $worker['host']);
		self::assertSame(42, (int) $worker['pid']);
		self::assertSame(['summary' => ['sent' => 2], 'purged' => 0], json_decode($worker['last_result'], true));

		$result = $application->run(MailQueueApplication::options(['--once', '--limit=1']));
		self::assertSame(1, $result['processed']);
		self::assertSame([], $this->queue->count_by_status());
	}

	public function test_worker_health_distinguishes_running_stale_and_stopped(): void
	{
		$this->queue->start_worker('worker-running', 'cli-host', 1, self::NOW);
		$this->queue->start_worker('worker-stale', 'cli-host', 2, self::NOW - 1000);
		$this->queue->finish_worker('worker-running', self::NOW + 10, ['summary' => []]);
		$workers = array_column($this->queue->workers(), null, 'worker_id');

		self::assertSame('stopped', MailQueue::worker_state($workers['worker-running'], self::NOW, 120));
		self::assertSame('stale', MailQueue::worker_state($workers['worker-stale'], self::NOW, 120));

		$this->queue->start_worker('worker-running', 'cli-host', 1, self::NOW + 20);
		$workers = array_column($this->queue->workers(), null, 'worker_id');
		self::assertSame('running', MailQueue::worker_state($workers['worker-running'], self::NOW + 20, 120));
	}

	public function test_help_writes_no_heartbeat(): void
	{
		$application = new MailQueueApplication(
			new MailWorker($this->queue, new RecordingMailTransport(), new NullMailDispatchPolicy()),
			'worker-a',
			self::NOW,
			$this->queue
		);

		$result = $application->run(MailQueueApplication::options(['--help']));

		self::assertSame(0, $result['processed']);
		self::assertSame([], $this->queue->workers());
	}

	private function enqueue(int $number, ?int $available_at = null): void
	{
		$this->queue->enqueue(new MailMessage(
			kind: MailKind::GENERIC,
			email_to: 'user' . $number . '@example.test',
			name_to: 'User ' . $number,
			subject: 'The subject',
			body: 'The body',
			available_at: $available_at,
		), $this->uuid($number), self::NOW);
	}

	private function uuid(int $number): string
	{
		return '00000000-0000-4000-8000-' . str_pad((string) $number, 12, '0', STR_PAD_LEFT);
	}
}
