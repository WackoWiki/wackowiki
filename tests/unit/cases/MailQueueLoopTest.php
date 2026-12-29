<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Supervised queue batches, interval handling and graceful shutdown.
 */
final class MailQueueLoopTest extends CoreTestCase
{
	private const NOW = 1700000000;

	private MailQueue $queue;
	private RecordingMailTransport $transport;

	protected function setUp(): void
	{
		parent::setUp();
		$this->queue = new MailQueue($this->database);
		$this->transport = new RecordingMailTransport();
	}

	public function test_loop_options_and_validation(): void
	{
		$options = MailQueueApplication::options(['--loop', '--interval=5', '--limit=2']);

		self::assertTrue($options['loop']);
		self::assertSame(5, $options['interval']);
		self::assertTrue($options['explicit_interval']);
		self::assertSame(2, $options['limit']);
		self::assertTrue($options['explicit_limit']);

		foreach ([['--once', '--loop'], ['--once', '--interval=2']] as $arguments)
		{
			try
			{
				MailQueueApplication::options($arguments);
				self::fail('The invalid option combination was accepted.');
			}
			catch (InvalidArgumentException $error)
			{
				self::assertNotSame('', $error->getMessage());
			}
		}

		$this->expectException(InvalidArgumentException::class);
		MailQueueApplication::options(['--loop', '--interval=0']);
	}

	public function test_loop_runs_bounded_iterations_and_stops_cleanly(): void
	{
		$this->enqueue(1);
		$this->enqueue(2);
		$this->enqueue(3);
		$application = $this->application(2);
		$sleeps = [];
		$running_during_loop = null;
		$loop = new MailQueueLoop($application, function (int $seconds) use (&$sleeps, &$running_during_loop): void
		{
			$sleeps[] = $seconds;
			$running_during_loop = $this->queue->workers()[0]['stopped'] === null;
		}, 2);

		$result = $loop->run(MailQueueApplication::options(['--loop']));

		self::assertSame('loop-test', $result['worker']);
		self::assertSame(2, $result['iterations']);
		self::assertSame(3, $result['processed']);
		self::assertSame(['sent' => 3], $result['summary']);
		self::assertSame('iteration_limit', $result['reason']);
		self::assertSame([60], $sleeps);
		self::assertTrue($running_during_loop);
		self::assertNotNull($this->queue->workers()[0]['stopped']);
		self::assertSame([], $this->queue->count_by_status());
	}

	public function test_sigterm_stops_after_current_batch(): void
	{
		if (!function_exists('pcntl_signal') || !function_exists('posix_kill'))
		{
			self::markTestSkipped('The pcntl extension is required for the signal test.');
		}

		$this->enqueue(1);
		$this->enqueue(2);
		$this->enqueue(3);
		$loop = new MailQueueLoop($this->application(1), static function (): void
		{
			posix_kill(getmypid(), SIGTERM);
			pcntl_signal_dispatch();
		}, 2);

		$result = $loop->run(MailQueueApplication::options(['--loop']));

		self::assertSame(1, $result['iterations']);
		self::assertSame(1, $result['processed']);
		self::assertSame('signal', $result['reason']);
		self::assertSame([MailQueue::PENDING => 2], $this->queue->count_by_status());
		self::assertNotNull($this->queue->workers()[0]['stopped']);
	}

	public function test_an_empty_loop_iteration_still_observes_interval(): void
	{
		$sleeps = [];
		$loop = new MailQueueLoop($this->application(50), function (int $seconds) use (&$sleeps): void
		{
			$sleeps[] = $seconds;
		}, 2);

		$result = $loop->run(MailQueueApplication::options(['--loop', '--interval=7']));

		self::assertSame(2, $result['iterations']);
		self::assertSame(0, $result['processed']);
		self::assertSame([7], $sleeps);
		self::assertSame([], $this->transport->messages);
	}

	public function test_previous_signal_handlers_are_restored(): void
	{
		if (!function_exists('pcntl_signal'))
		{
			self::markTestSkipped('The pcntl extension is required for the signal test.');
		}

		$previous = pcntl_signal_get_handler(SIGTERM);
		$marker = static fn (): null => null;
		pcntl_signal(SIGTERM, $marker);

		try
		{
			$loop = new MailQueueLoop($this->application(1), null, 1);
			$loop->run(MailQueueApplication::options(['--loop']));

			self::assertSame($marker, pcntl_signal_get_handler(SIGTERM));
		}
		finally
		{
			pcntl_signal(SIGTERM, $previous);
		}
	}

	public function test_a_failure_still_stops_worker_heartbeat(): void
	{
		$this->enqueue(1);
		$transport = $this->transport;
		$database = $this->database;
		$failing_transport = new class($database) implements MailTransport {
			public function __construct(private fixture_database $db)
			{
			}

			public function send(MailMessage $message): MailTransportResult
			{
				$this->db->sql_query('DROP TABLE ' . $this->db->table_prefix . 'mail_queue');

				return MailTransportResult::sent();
			}
		};
		$worker = new MailWorker($this->queue, $failing_transport, new NullMailDispatchPolicy());
		$application = new MailQueueApplication($worker, 'loop-test', self::NOW, $this->queue, 'loop-host', 1234, 1, 30);
		$loop = new MailQueueLoop($application, null, 1);

		try
		{
			$loop->run(MailQueueApplication::options(['--loop']));
			self::fail('The queue failure did not stop the loop.');
		}
		catch (RuntimeException $error)
		{
			self::assertStringContainsString('mail_queue', $error->getMessage());
		}

		self::assertNotNull($this->queue->workers()[0]['stopped']);
		self::assertSame([], $transport->messages);
	}

	private function application(int $limit): MailQueueApplication
	{
		return new MailQueueApplication(
			new MailWorker($this->queue, $this->transport, new NullMailDispatchPolicy()),
			'loop-test',
			self::NOW,
			$this->queue,
			'loop-host',
			1234,
			$limit,
			30
		);
	}

	private function enqueue(int $number): void
	{
		$this->queue->enqueue(new MailMessage(
			kind: MailKind::GENERIC,
			email_to: 'user' . $number . '@example.test',
			name_to: 'User ' . $number,
			subject: 'The subject',
			body: 'The body',
		), '00000000-0000-4000-8000-' . str_pad((string) $number, 12, '0', STR_PAD_LEFT), self::NOW);
	}
}
