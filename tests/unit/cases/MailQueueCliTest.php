<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The bounded mail-queue CLI and its session-free bootstrap.
 */
final class MailQueueCliTest extends CoreTestCase
{
	private const NOW = 1700000000;

	public function test_options_define_one_bounded_run(): void
	{
		self::assertSame(
			['help' => false, 'once' => true, 'loop' => false, 'limit' => 50, 'explicit_limit' => false, 'interval' => 60, 'explicit_interval' => false],
			MailQueueApplication::options(['--once'])
		);
		self::assertSame(
			['help' => false, 'once' => true, 'loop' => false, 'limit' => 7, 'explicit_limit' => true, 'interval' => 60, 'explicit_interval' => false],
			MailQueueApplication::options(['--limit=7', '--once'])
		);
		self::assertSame(
			['help' => false, 'once' => true, 'loop' => false, 'limit' => 9, 'explicit_limit' => true, 'interval' => 60, 'explicit_interval' => false],
			MailQueueApplication::options(['--once', '--limit', '9'])
		);
		self::assertSame(
			['help' => true, 'once' => false, 'loop' => false, 'limit' => 50, 'explicit_limit' => false, 'interval' => 60, 'explicit_interval' => false],
			MailQueueApplication::options(['--help'])
		);
	}

	public function test_command_requires_once_mode(): void
	{
		$this->expectException(InvalidArgumentException::class);
		$this->expectExceptionMessage('Use --once');

		MailQueueApplication::options(['--limit=2']);
	}

	public function test_command_rejects_unknown_options(): void
	{
		$this->expectException(InvalidArgumentException::class);
		$this->expectExceptionMessage('Unknown option: --forever');

		MailQueueApplication::options(['--once', '--forever']);
	}

	public function test_command_rejects_an_invalid_limit(): void
	{
		foreach (['0', '101', '-1', 'abc', ''] as $limit)
		{
			try
			{
				MailQueueApplication::options(['--once', '--limit=' . $limit]);
				self::fail('The invalid limit was accepted: ' . $limit);
			}
			catch (InvalidArgumentException $error)
			{
				self::assertStringContainsString('1 to 100', $error->getMessage());
			}
		}
	}

	public function test_application_delivers_only_bounded_batch(): void
	{
		$token = 0;
		$queue = new MailQueue($this->database, static function () use (&$token): string
		{
			return '10000000-0000-4000-8000-' . str_pad((string) ++$token, 12, '0', STR_PAD_LEFT);
		});

		for ($i = 1; $i <= 3; $i++)
		{
			$queue->enqueue($this->message($i), '00000000-0000-4000-8000-' . str_pad((string) $i, 12, '0', STR_PAD_LEFT), self::NOW);
		}

		$transport = new RecordingMailTransport();
		$application = new MailQueueApplication(
			new MailWorker($queue, $transport, new NullMailDispatchPolicy()),
			'cli-test',
			self::NOW
		);
		$result = $application->run(MailQueueApplication::options(['--once', '--limit=2']));

		self::assertSame('cli-test', $result['worker']);
		self::assertSame(2, $result['processed']);
		self::assertSame(['sent' => 2], $result['summary']);
		self::assertSame([1, 2], array_column($result['outcomes'], 'queue_id'));
		self::assertCount(2, $transport->messages);
		self::assertSame([MailQueue::PENDING => 1], $queue->count_by_status());
		self::assertSame(
			'00000000-0000-4000-8000-000000000003',
			$queue->due(self::NOW)[0]['message_uuid']
		);
	}

	public function test_help_runs_through_real_command(): void
	{
		$site = $this->temporary_directory('cli-help');
		MailQueueProcess::prepare($site);
		self::assertTrue(rename($site . '/config/config.php', $site . '/config/config.php.disabled'));
		self::assertTrue(rename($site . '/config/config_defaults.php', $site . '/config/config_defaults.php.disabled'));

		$response = MailQueueProcess::command($site, ['--help']);

		self::assertSame(0, $response['code'], $response['stdout'] . $response['stderr']);
		self::assertSame('', $response['stderr']);
		self::assertStringContainsString('Usage: php src/cli/mail-queue.php --once', $response['stdout']);
		self::assertStringContainsString('without opening the database', $response['stdout']);
	}

	public function test_an_invalid_option_fails_before_database_runs(): void
	{
		$site = $this->temporary_directory('cli-invalid');
		MailQueueProcess::prepare($site);
		self::assertTrue(rename($site . '/config/config.php', $site . '/config/config.php.disabled'));
		self::assertTrue(rename($site . '/config/config_defaults.php', $site . '/config/config_defaults.php.disabled'));

		$response = MailQueueProcess::command($site, ['--once', '--limit=0']);

		self::assertSame(2, $response['code'], $response['stdout'] . $response['stderr']);
		self::assertSame('', $response['stdout']);
		self::assertStringContainsString('1 to 100', $response['stderr']);
		self::assertStringContainsString('Usage:', $response['stderr']);
	}

	public function test_worker_bootstrap_has_no_web_request_state(): void
	{
		$site = $this->temporary_directory('cli-worker');
		MailQueueProcess::prepare($site);

		$response = MailQueueProcess::run($site);
		self::assertSame(0, $response['code'], $response['stdout'] . $response['stderr']);
		self::assertSame('', $response['stderr']);
		$result = $response['result'];

		self::assertSame('cli-test', $result['result']['worker']);
		self::assertSame(2, $result['result']['processed']);
		self::assertSame(['sent' => 2], $result['result']['summary']);
		self::assertSame([MailQueue::PENDING => 1], $result['remaining']);
		self::assertSame(['user1@example.test', 'user2@example.test'], $result['recipients']);
		self::assertTrue($result['settings_transport']);
		self::assertSame(['method' => 'smtp', 'host' => 'mail.example.test'], $result['mailer']);
		self::assertSame(
			['Wacko' => false, 'Http' => false, 'Session' => false, 'ResponseFinalizer' => false],
			$result['classes']
		);
		self::assertSame(PHP_SESSION_NONE, $result['session_status']);
		self::assertSame(0, $result['ob_level']);
		self::assertFalse($result['page_cache']);
		self::assertSame('cli-host', $result['workers'][0]['host']);
		self::assertSame(4242, (int) $result['workers'][0]['pid']);
		self::assertNotNull($result['workers'][0]['stopped']);
		self::assertSame(['summary' => ['sent' => 2], 'purged' => 0], json_decode($result['workers'][0]['last_result'], true));
	}

	private function message(int $number): MailMessage
	{
		return new MailMessage(
			kind: MailKind::GENERIC,
			email_to: 'user' . $number . '@example.test',
			name_to: 'User ' . $number,
			subject: 'Subject ' . $number,
			body: 'Body ' . $number,
		);
	}
}
