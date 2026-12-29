<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/class/mailworker.php';

/**
 * Worker leases, completion fencing, retries and dispatch policy.
 */
final class MailWorkerTest extends CoreTestCase
{
	private const UUID_1 = '00000000-0000-4000-8000-000000000001';
	private const UUID_2 = '00000000-0000-4000-8000-000000000002';
	private const UUID_3 = '00000000-0000-4000-8000-000000000003';
	private const UUID_4 = '00000000-0000-4000-8000-000000000004';
	private const NOW = 1700000000;

	private MailQueue $queue;

	protected function setUp(): void
	{
		parent::setUp();

		$token = 0;
		$this->queue = new MailQueue($this->database, static function () use (&$token): string
		{
			return '10000000-0000-4000-8000-' . str_pad((string) ++$token, 12, '0', STR_PAD_LEFT);
		});
	}

	public function test_a_lease_is_atomic_and_a_stale_lease_can_be_recovered(): void
	{
		$this->enqueue(self::UUID_1);

		$first = $this->queue->claim(1, 'worker-a', self::NOW, 120);
		self::assertNotNull($first);
		self::assertSame(MailQueue::LEASED, (int) $first['status']);
		self::assertSame(1, (int) $first['attempts']);
		self::assertSame('10000000-0000-4000-8000-000000000001', $first['lease_token']);
		self::assertSame('worker-a', $first['lease_owner']);
		self::assertNull($this->queue->claim(1, 'worker-b', self::NOW, 120));

		$recovered = $this->queue->claim(1, 'worker-b', self::NOW + 121, 120);
		self::assertNotNull($recovered);
		self::assertSame(2, (int) $recovered['attempts']);
		self::assertSame('10000000-0000-4000-8000-000000000003', $recovered['lease_token']);
		self::assertSame('worker-b', $recovered['lease_owner']);
		self::assertNotSame($first['lease_token'], $recovered['lease_token']);

		self::assertFalse($this->queue->complete(1, $first['lease_token'], MailQueue::SENT, null, null, self::NOW + 122));
		self::assertTrue($this->queue->complete(1, $recovered['lease_token'], MailQueue::SENT, null, null, self::NOW + 122));
		self::assertSame([], $this->queue->count_by_status());
	}

	public function test_worker_delivers_and_deletes_a_sent_message(): void
	{
		$this->enqueue(self::UUID_1);
		$transport = new RecordingMailTransport();
		$worker = new MailWorker($this->queue, $transport, new NullMailDispatchPolicy());

		$outcomes = $worker->run_once('worker-a', self::NOW);

		self::assertSame([['queue_id' => 1, 'status' => 'sent', 'error' => null]], $outcomes);
		self::assertCount(1, $transport->messages);
		self::assertSame('The subject', $transport->messages[0]->subject);
		self::assertSame([], $this->queue->count_by_status());
		self::assertNull($this->row(self::UUID_1));
	}

	public function test_a_permanent_failure_dies_immediately(): void
	{
		$this->enqueue(self::UUID_1);
		$transport = new RecordingMailTransport();
		$transport->results = [MailTransportResult::dead('Recipient rejected', 'recipient')];
		$worker = new MailWorker($this->queue, $transport, new NullMailDispatchPolicy());

		$outcome = $worker->run_once('worker-a', self::NOW)[0];
		$row = $this->row(self::UUID_1);

		self::assertSame('dead', $outcome['status']);
		self::assertSame(MailQueue::DEAD, (int) $row['status']);
		self::assertSame(1, (int) $row['attempts']);
		self::assertSame('Recipient rejected', $row['last_error']);
		self::assertSame('recipient', $row['last_error_class']);
		self::assertSame('', $row['body']);
	}

	public function test_a_transient_failure_retries_with_backoff_and_dies_after_last_attempt(): void
	{
		$this->enqueue(self::UUID_1);
		$transport = new RecordingMailTransport();
		$transport->results = [
			MailTransportResult::retry('SMTP unavailable', 'smtp'),
			MailTransportResult::retry('SMTP still unavailable', 'smtp'),
		];
		$worker = new MailWorker($this->queue, $transport, new NullMailDispatchPolicy(), 2);

		$first = $worker->run_once('worker-a', self::NOW);
		$row = $this->row(self::UUID_1);

		self::assertSame('retry', $first[0]['status']);
		self::assertSame(MailQueue::RETRY, (int) $row['status']);
		self::assertSame('2023-11-14 22:14:20', $row['available_at']);
		self::assertSame('SMTP unavailable', $row['last_error']);
		self::assertSame('smtp', $row['last_error_class']);

		$second = $worker->run_once('worker-a', self::NOW + 61);
		$row = $this->row(self::UUID_1);

		self::assertSame('dead', $second[0]['status']);
		self::assertSame(MailQueue::DEAD, (int) $row['status']);
		self::assertSame(2, (int) $row['attempts']);
		self::assertSame('', $row['recipient_email']);
		self::assertSame('', $row['subject']);
		self::assertSame('', $row['body']);
		self::assertSame('[]', $row['headers_json']);
		self::assertSame('{}', $row['context_json']);
		self::assertSame('SMTP still unavailable', $row['last_error']);
		self::assertNull($row['lease_token']);
	}

	public function test_a_transport_exception_becomes_a_retry(): void
	{
		$this->enqueue(self::UUID_1);
		$transport = new RecordingMailTransport();
		$transport->failure = new RuntimeException('SMTP down');
		$worker = new MailWorker($this->queue, $transport, new NullMailDispatchPolicy());

		$outcome = $worker->run_once('worker-a', self::NOW)[0];
		$row = $this->row(self::UUID_1);

		self::assertSame('retry', $outcome['status']);
		self::assertSame('SMTP down', $row['last_error']);
		self::assertSame('RuntimeException', $row['last_error_class']);
	}

	public function test_policy_suppression_does_not_invoke_transport(): void
	{
		$this->enqueue(self::UUID_1);
		$transport = new RecordingMailTransport();
		$worker = new MailWorker(
			$this->queue,
			$transport,
			new CallbackMailDispatchPolicy(static fn (): bool => false)
		);

		$outcome = $worker->run_once('worker-a', self::NOW)[0];
		$row = $this->row(self::UUID_1);

		self::assertSame('suppressed', $outcome['status']);
		self::assertSame([], $transport->messages);
		self::assertSame(MailQueue::SUPPRESSED, (int) $row['status']);
		self::assertSame('', $row['body']);
		self::assertSame('policy', $row['last_error_class']);
	}

	public function test_a_wrong_completion_token_does_not_change_message(): void
	{
		$this->enqueue(self::UUID_1);
		$claimed = $this->queue->claim(1, 'worker-a', self::NOW);

		self::assertFalse($this->queue->complete(1, 'not-the-lease-token', MailQueue::DEAD, 'wrong worker', 'test', self::NOW));
		$row = $this->row(self::UUID_1);
		self::assertSame($claimed['lease_token'], $row['lease_token']);
		self::assertSame('The body', $row['body']);

		self::assertTrue($this->queue->complete(1, $claimed['lease_token'], MailQueue::DEAD, 'wrong worker', 'test', self::NOW));
	}

	public function test_worker_honors_batch_limit(): void
	{
		$this->enqueue(self::UUID_1);
		$this->enqueue(self::UUID_2);
		$worker = new MailWorker($this->queue, new RecordingMailTransport(), new NullMailDispatchPolicy());

		$outcomes = $worker->run_once('worker-a', self::NOW, 1);

		self::assertCount(1, $outcomes);
		self::assertSame([MailQueue::PENDING => 1], $this->queue->count_by_status());
	}

	public function test_claim_next_returns_nothing_when_another_worker_owns_lease(): void
	{
		$this->enqueue(self::UUID_1);
		$this->queue->claim(1, 'worker-a', self::NOW);

		self::assertNull($this->queue->claim_next('worker-b', self::NOW));
	}

	public function test_an_expired_message_is_not_delivered(): void
	{
		$this->queue->enqueue($this->message(MailKind::GENERIC, ['expires_at' => self::NOW - 1]), self::UUID_1, self::NOW);
		$transport = new RecordingMailTransport();
		$worker = new MailWorker($this->queue, $transport, new NullMailDispatchPolicy());

		$outcome = $worker->run_once('worker-a', self::NOW)[0];
		$row = $this->row(self::UUID_1);

		self::assertSame('expired', $outcome['status']);
		self::assertSame([], $transport->messages);
		self::assertSame(MailQueue::EXPIRED, (int) $row['status']);
		self::assertSame('', $row['recipient_email']);
		self::assertSame('', $row['body']);
		self::assertSame(MailQueue::EXPIRY_ERROR, $row['last_error']);
		self::assertSame('expiry', $row['last_error_class']);
		self::assertNull($row['lease_token']);
	}

	public function test_expiry_does_not_steal_an_active_lease_but_recovers_an_abandoned_one(): void
	{
		$this->queue->enqueue($this->message(MailKind::GENERIC, ['expires_at' => self::NOW + 50]), self::UUID_1, self::NOW);
		$claimed = $this->queue->claim(1, 'worker-a', self::NOW, 120);
		$transport = new RecordingMailTransport();
		$worker = new MailWorker($this->queue, $transport, new NullMailDispatchPolicy());

		self::assertSame([], $worker->run_once('worker-b', self::NOW + 51));
		self::assertSame(MailQueue::LEASED, (int) $this->row(self::UUID_1)['status']);
		self::assertSame('The body', $this->row(self::UUID_1)['body']);

		$outcome = $worker->run_once('worker-b', self::NOW + 121)[0];

		self::assertSame('expired', $outcome['status']);
		self::assertSame(MailQueue::EXPIRED, (int) $this->row(self::UUID_1)['status']);
		self::assertSame('', $this->row(self::UUID_1)['body']);
		self::assertFalse($this->queue->complete(1, $claimed['lease_token'], MailQueue::SENT, null, null, self::NOW + 122));
		self::assertSame([], $transport->messages);
	}

	public function test_malformed_message_metadata_becomes_a_retry(): void
	{
		$this->enqueue(self::UUID_1);
		$this->database->sql_query("UPDATE w_mail_queue SET headers_json = '{' WHERE queue_id = 1");
		$transport = new RecordingMailTransport();
		$worker = new MailWorker($this->queue, $transport, new NullMailDispatchPolicy());

		$outcome = $worker->run_once('worker-a', self::NOW)[0];
		$row = $this->row(self::UUID_1);

		self::assertSame('retry', $outcome['status']);
		self::assertSame(MailQueue::RETRY, (int) $row['status']);
		self::assertSame('JsonException', $row['last_error_class']);
		self::assertSame([], $transport->messages);
	}

	public function test_queue_timestamps_are_read_as_utc(): void
	{
		$this->enqueue(self::UUID_1);
		$transport = new RecordingMailTransport();
		$worker = new MailWorker($this->queue, $transport, new NullMailDispatchPolicy());
		$timezone = date_default_timezone_get();
		date_default_timezone_set('Pacific/Honolulu');

		try
		{
			$worker->run_once('worker-a', self::NOW);
		}
		finally
		{
			date_default_timezone_set($timezone);
		}

		self::assertSame(self::NOW, $transport->messages[0]->available_at);
		self::assertNull($transport->messages[0]->expires_at);
	}

	public function test_expiry_consumes_batch_limit(): void
	{
		$this->queue->enqueue($this->message(MailKind::GENERIC, ['expires_at' => self::NOW - 1]), self::UUID_1, self::NOW);
		$this->enqueue(self::UUID_2);
		$worker = new MailWorker($this->queue, new RecordingMailTransport(), new NullMailDispatchPolicy());

		$outcomes = $worker->run_once('worker-a', self::NOW, 1);

		self::assertSame([['queue_id' => 1, 'status' => 'expired', 'error' => MailQueue::EXPIRY_ERROR]], $outcomes);
		self::assertSame(MailQueue::PENDING, (int) $this->row(self::UUID_2)['status']);
	}

	public function test_retry_backoff_is_capped_at_one_day(): void
	{
		self::assertSame(60, MailWorker::retry_delay(1));
		self::assertSame(300, MailWorker::retry_delay(2));
		self::assertSame(900, MailWorker::retry_delay(3));
		self::assertSame(3600, MailWorker::retry_delay(4));
		self::assertSame(14400, MailWorker::retry_delay(5));
		self::assertSame(43200, MailWorker::retry_delay(6));
		self::assertSame(86400, MailWorker::retry_delay(7));
		self::assertSame(86400, MailWorker::retry_delay(99));
	}

	/**
	 * @return array<string, mixed>|null
	 */
	private function row(string $uuid): ?array
	{
		return $this->queue->find_by_uuid($uuid);
	}

	private function enqueue(string $uuid): void
	{
		$this->queue->enqueue($this->message(MailKind::GENERIC), $uuid, self::NOW);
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
