<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Structured watcher events, digest composition and grouped worker delivery.
 */
final class MailDigestTest extends CoreTestCase
{
	private const NOW = 1700000000;

	protected function setUp(): void
	{
		parent::setUp();
		$this->enable_mails();
	}

	public function test_structured_events_round_trip_through_queue(): void
	{
		$queue = new MailQueue($this->database);
		$queue->enqueue($this->message(1), $this->uuid(1), self::NOW);

		self::assertSame([], $queue->due(self::NOW + 4000));
		$rows = $queue->claim_next_digest('worker-a', self::NOW + 4000);

		self::assertNotNull($rows);
		$event = json_decode($rows[0]['context_json'], true)['event_data'];
		self::assertSame('SomeoneChangedThisPage', $event['template']);
		self::assertSame('Page 1', $event['title']);
		self::assertSame(1, $event['object_id']);
		self::assertSame(1, $event['revision_id']);
	}

	public function test_composer_sorts_caps_and_keeps_a_stable_id(): void
	{
		$events = [];

		for ($i = 25; $i >= 1; $i--)
		{
			$events[] = $this->message($i, 2, 'SomeoneChangedThisPage', self::NOW + $i);
		}

		$composer = new MailDigestComposer($this->database);
		$first = $composer->compose($events, $events[0]);
		$second = $composer->compose($events, $events[0]);

		self::assertStringContainsString('Page 1', $first->body);
		self::assertStringContainsString('There are 5 more events', $first->body);
		self::assertStringNotContainsString('Page 21', $first->body);
		self::assertStringNotContainsString('Raw body', $first->body);
		self::assertSame($first->headers['Message-ID'], $second->headers['Message-ID']);
		self::assertSame('watch:100', $first->context['digest_key']);
		self::assertLessThanOrEqual(60020, mb_strlen($first->body));
	}

	public function test_composer_uses_recipient_locale(): void
	{
		$message = $this->message(1)->with_recipient('tester@example.test', 'TestUser');
		$message = $message->with_delivery_times($message->available_at, $message->expires_at);
		$message = new MailMessage(
			kind: $message->kind,
			email_to: $message->email_to,
			name_to: $message->name_to,
			subject: $message->subject,
			body: $message->body,
			recipient_user_id: 2,
			page_id: $message->page_id,
			object_id: $message->object_id,
			revision_id: $message->revision_id,
			locale: 'de',
			digest_key: $message->digest_key,
			available_at: $message->available_at,
			expires_at: $message->expires_at,
			event: $message->event,
		);
		$digest = (new MailDigestComposer($this->database))->compose([$message], $message);
		$wacko_translation = [];
		require dirname(__DIR__, 3) . '/src/lang/wacko.de.php';

		self::assertStringContainsString((string) $wacko_translation['SomeoneChangedThisPage'], $digest->body);
		self::assertStringNotContainsString('Here are the latest changes', $digest->body);
	}

	public function test_a_digest_lease_is_shared_and_recoverable(): void
	{
		$queue = new MailQueue($this->database);
		$queue->enqueue($this->message(1), $this->uuid(1), self::NOW);
		$queue->enqueue($this->message(2), $this->uuid(2), self::NOW);

		$first = $queue->claim_next_digest('worker-a', self::NOW + 4000);
		self::assertNotNull($first);
		self::assertSame($first[0]['lease_token'], $first[1]['lease_token']);
		self::assertNull($queue->claim_next_digest('worker-b', self::NOW + 4000));

		$recovered = $queue->claim_next_digest('worker-b', self::NOW + 4121);
		self::assertNotNull($recovered);
		self::assertNotSame($first[0]['lease_token'], $recovered[0]['lease_token']);
		self::assertFalse($queue->complete(1, $first[0]['lease_token'], MailQueue::SENT, null, null, self::NOW + 4122));
		self::assertTrue($queue->complete(1, $recovered[0]['lease_token'], MailQueue::SENT, null, null, self::NOW + 4122));
	}

	public function test_an_active_lease_in_any_group_row_blocks_whole_group(): void
	{
		$queue = new MailQueue($this->database);
		$queue->enqueue($this->message(1), $this->uuid(1), self::NOW);
		$queue->enqueue($this->message(2), $this->uuid(2), self::NOW);
		$queue->claim(1, 'other-worker', self::NOW + 4000, 120);

		self::assertNull($queue->claim_next_digest('worker-a', self::NOW + 4000));
		$row = $queue->find_by_uuid($this->uuid(2));
		self::assertSame(MailQueue::PENDING, (int) $row['status']);
	}

	public function test_group_claim_does_not_steal_an_active_row(): void
	{
		$queue = new MailQueue($this->database);
		$queue->enqueue($this->message(1), $this->uuid(1), self::NOW);
		$queue->enqueue($this->message(2), $this->uuid(2), self::NOW);
		$queue->claim(1, 'other-worker', self::NOW + 4000, 120);
		$rows = $this->database->load_all('SELECT * FROM ' . $this->database->table_prefix . 'mail_queue ORDER BY queue_id');

		self::assertNull($queue->claim_digest($rows, 'worker-a', self::NOW + 4000, 120));
		$row = $queue->find_by_uuid($this->uuid(2));
		self::assertSame(MailQueue::PENDING, (int) $row['status']);
	}

	public function test_large_digest_groups_are_claimed_in_bounded_batches(): void
	{
		$queue = new MailQueue($this->database);

		for ($i = 1; $i <= 101; $i++)
		{
			$queue->enqueue($this->message($i), $this->uuid($i), self::NOW);
		}

		$rows = $queue->claim_next_digest('worker-a', self::NOW + 4000);

		self::assertNotNull($rows);
		self::assertCount(100, $rows);
		self::assertSame([MailQueue::PENDING => 1, MailQueue::LEASED => 100], $queue->count_by_status());
	}

	public function test_worker_delivers_one_digest_and_deletes_its_rows(): void
	{
		$queue = new MailQueue($this->database);
		$queue->enqueue($this->message(1), $this->uuid(1), self::NOW);
		$queue->enqueue($this->message(2), $this->uuid(2), self::NOW);
		$queue->enqueue($this->message(3), $this->uuid(3), self::NOW);
		$transport = new RecordingMailTransport();
		$worker = new MailWorker($queue, $transport, new WackoMailDispatchPolicy($this->database), 8, 120, new MailDigestComposer($this->database));

		$outcomes = $worker->run_once('worker-a', self::NOW + 4000);

		self::assertSame(['sent'], array_column($outcomes, 'status'));
		self::assertCount(1, $transport->messages);
		self::assertStringContainsString('Page 1', $transport->messages[0]->body);
		self::assertStringContainsString('Page 2', $transport->messages[0]->body);
		self::assertStringContainsString('Page 3', $transport->messages[0]->body);
		self::assertSame([], $queue->count_by_status());
	}

	public function test_denied_events_are_omitted_from_digest(): void
	{
		$this->engine->save_acl($this->page_id('HomePage'), 'read', 'TestUser');
		$queue = new MailQueue($this->database);
		$queue->enqueue($this->message(1, 3, 'SomeoneChangedThisPage', self::NOW, $this->page_id('HomePage')), $this->uuid(1), self::NOW);
		$queue->enqueue($this->message(2, 3, 'SomeoneChangedThisPage', self::NOW, $this->page_id('TestPage')), $this->uuid(2), self::NOW);
		$transport = new RecordingMailTransport();
		$worker = new MailWorker($queue, $transport, new WackoMailDispatchPolicy($this->database), 8, 120, new MailDigestComposer($this->database));

		$outcomes = $worker->run_once('worker-a', self::NOW + 4000);

		self::assertSame(['sent'], array_column($outcomes, 'status'));
		self::assertStringNotContainsString('Home Page', $transport->messages[0]->body);
		self::assertStringContainsString('Test Page', $transport->messages[0]->body);
	}

	public function test_an_empty_digest_is_suppressed_without_transport(): void
	{
		$this->engine->save_acl($this->page_id('TestPage'), 'read', 'TestUser');
		$queue = new MailQueue($this->database);
		$queue->enqueue($this->message(1, 3), $this->uuid(1), self::NOW);
		$queue->enqueue($this->message(2, 3), $this->uuid(2), self::NOW);
		$transport = new RecordingMailTransport();
		$worker = new MailWorker($queue, $transport, new WackoMailDispatchPolicy($this->database), 8, 120, new MailDigestComposer($this->database));

		$outcomes = $worker->run_once('worker-a', self::NOW + 4000);

		self::assertSame(['suppressed'], array_column($outcomes, 'status'));
		self::assertSame([], $transport->messages);
		self::assertSame([MailQueue::SUPPRESSED => 2], $queue->count_by_status());
	}

	public function test_a_transient_failure_retries_whole_group(): void
	{
		$queue = new MailQueue($this->database);
		$queue->enqueue($this->message(1), $this->uuid(1), self::NOW);
		$queue->enqueue($this->message(2), $this->uuid(2), self::NOW);
		$transport = new RecordingMailTransport();
		$transport->results = [MailTransportResult::retry('SMTP down', 'smtp')];
		$worker = new MailWorker($queue, $transport, new WackoMailDispatchPolicy($this->database), 8, 120, new MailDigestComposer($this->database));

		$outcomes = $worker->run_once('worker-a', self::NOW + 4000);

		self::assertSame(['retry'], array_column($outcomes, 'status'));
		self::assertSame([MailQueue::RETRY => 2], $queue->count_by_status());
		self::assertSame(['Raw body', 'Raw body'], array_column($this->database->load_all('SELECT body FROM ' . $this->database->table_prefix . 'mail_queue ORDER BY queue_id'), 'body'));
	}

	public function test_digest_scheduling_uses_next_interval_boundary(): void
	{
		$dispatcher = new MailDispatcher($this->database, static fn (): int => self::NOW, 7, 3600);
		$message = $this->message(1)->with_delivery_times(null, null);
		$row = $dispatcher->enqueue($message);

		self::assertSame('2023-11-14 23:00:00', $row['available_at']);
		self::assertSame('2023-11-21 23:00:00', $row['expires_at']);
	}

	public function test_watcher_producer_attaches_event_and_digest_key(): void
	{
		$this->enable_mails();
		$this->database->mail_queue_enabled = 1;
		$this->database->mail_queue_digest_interval = 3600;
		$page_id = $this->page_id('TestPage');
		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'watch (user_id, page_id, watch_time) VALUES (2, ' . $page_id . ", '2024-01-02 00:00:00')"
		);
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'user_setting SET notify_page = 1 WHERE user_id = 2');

		$this->engine->notify_watcher($page_id, 0, 'TestPage', 'Test Page', null, 3, 'SecondUser', false);

		$row = $this->database->load_single('SELECT * FROM ' . $this->database->table_prefix . 'mail_queue');
		$context = json_decode($row['context_json'], true);
		self::assertSame('watch:472222', $row['digest_key']);
		self::assertSame('SomeoneChangedThisPage', $context['event_data']['template']);
		self::assertSame('Test Page', $context['event_data']['title']);
		self::assertSame(3, $context['event_data']['revision_id']);
		self::assertSame('2023-11-14 23:00:00', $row['available_at']);
		self::assertSame([], $this->engine->sent_mails);
	}

	public function test_moderator_producer_attaches_event_and_digest_key(): void
	{
		$this->enable_mails();
		$this->database->mail_queue_enabled = 1;
		$this->database->mail_queue_digest_interval = 3600;
		$page_id = $this->page_id('TestPage');

		$this->engine->notify_new_page($page_id, 'TestPage', 'Test Page', 2, 'TestUser');

		$row = $this->database->load_single('SELECT * FROM ' . $this->database->table_prefix . 'mail_queue');
		$context = json_decode($row['context_json'], true);
		self::assertSame('moderator', $row['kind']);
		self::assertSame('moderator:472222', $row['digest_key']);
		self::assertSame('NewPageCreatedBody', $context['event_data']['template']);
		self::assertSame('Test Page', $context['event_data']['title']);
		self::assertSame('2023-11-14 23:00:00', $row['available_at']);
		self::assertSame([], $this->engine->sent_mails);
	}

	/**
	 * @return array<string, mixed>
	 */
	private function message(int $number, int $recipient = 2, string $template = 'SomeoneChangedThisPage', ?int $occurred_at = null, ?int $page_id = null): MailMessage
	{
		$title = $page_id === null ? 'Page ' . $number : ($page_id === 1 ? 'Home Page' : 'Test Page');

		return new MailMessage(
			kind: MailKind::WATCH,
			email_to: $recipient === 2 ? 'tester@example.test' : 'second@example.test',
			name_to: $recipient === 2 ? 'TestUser' : 'SecondUser',
			subject: 'Immediate subject',
			body: 'Raw body',
			recipient_user_id: $recipient,
			page_id: $page_id ?? $this->page_id('TestPage'),
			object_id: $number,
			revision_id: $number,
			locale: 'en',
			dedupe_key: 'event:' . $number,
			digest_key: 'watch:100',
			available_at: self::NOW + 3600,
			expires_at: self::NOW + 7200,
			context: ['object_type' => 'page'],
			event: new MailEvent(
				template: $template,
				actor: 'Actor',
				title: $title,
				link: 'https://example.test/Page' . $number,
				details: 'Details ' . $number,
				occurred_at: $occurred_at ?? self::NOW,
				page_id: $page_id ?? $this->page_id('TestPage'),
				object_id: $number,
				revision_id: $number,
			),
		);
	}

	private function uuid(int $number): string
	{
		return '00000000-0000-4000-8000-' . str_pad((string) $number, 12, '0', STR_PAD_LEFT);
	}
}
