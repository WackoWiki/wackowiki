<?php

declare(strict_types=1);

/**
 * Runs the mail-queue command and its minimal bootstrap in disposable sites.
 */
final class MailQueueProcess
{
	private const SOURCE_DIR = __DIR__ . '/../../../src';
	private const HARNESS = 'mail-queue-harness.php';
	private const NOW = 1700000000;

	public static function prepare(string $site): void
	{
		SettingsProcess::prepare($site);

		foreach (['cli', 'vendor'] as $directory)
		{
			if (!@symlink(self::SOURCE_DIR . '/' . $directory, $site . '/' . $directory))
			{
				throw new RuntimeException('Unable to link the ' . $directory . ' directory of the queue site.');
			}
		}

		copy(self::SOURCE_DIR . '/config/autoload.conf', $site . '/config/autoload.conf');

		$mail_config = [
			'phpmailer_method' => 'smtp',
			'smtp_host' => 'mail.example.test',
			'noreply_email' => 'noreply@example.test',
			'email_from' => 'Queue Wiki',
		];
		SettingsProcess::configuration($site, $mail_config);
		SettingsProcess::database($site, array_merge(['site_name' => 'Queue Wiki'], $mail_config));

		$config = ['table_prefix' => 'wacko_'];
		require self::SOURCE_DIR . '/setup/database/sqlite.php';
		$database = new SQLite3($site . '/' . SettingsProcess::DATABASE);
		$database->enableExceptions(true);
		$database->exec($tbl_mail_queue);
		$database->exec($tbl_mail_worker);
		$database->close();

		file_put_contents($site . '/' . self::HARNESS, self::harness());
	}

	/**
	 * Run the bounded worker with a fake transport and real Settings persistence.
	 *
	 * @return array{result: array<string, mixed>, stdout: string, stderr: string, code: int}
	 */
	public static function run(string $site): array
	{
		$response = self::process($site, [self::HARNESS]);
		$result = json_decode($response['stdout'], true);

		return [
			'result' => is_array($result) ? $result : [],
			'stdout' => $response['stdout'],
			'stderr' => $response['stderr'],
			'code' => $response['code'],
		];
	}

	/**
	 * Run the real command-line entry point.
	 *
	 * @param list<string> $arguments
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	public static function command(string $site, array $arguments): array
	{
		return self::process($site, array_merge(['cli/mail-queue.php'], $arguments));
	}

	/**
	 * @param list<string> $arguments
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	private static function process(string $site, array $arguments): array
	{
		$command = array_merge([
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			'-d', 'log_errors=0',
		], $arguments);
		$descriptors = [
			0 => ['pipe', 'r'],
			1 => ['pipe', 'w'],
			2 => ['pipe', 'w'],
		];
		$process = proc_open($command, $descriptors, $pipes, $site, array_merge(getenv(), ['WACKO_TEST_SITE' => $site]));

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the mail-queue process.');
		}

		fclose($pipes[0]);
		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);
		fclose($pipes[1]);
		fclose($pipes[2]);
		$code = proc_close($process);

		return ['stdout' => $stdout, 'stderr' => $stderr, 'code' => $code];
	}

	private static function harness(): string
	{
		return <<<'PHP'
		<?php

		$site = (string) getenv('WACKO_TEST_SITE');

		require $site . '/class/cli_bootstrap.php';
		CliBootstrap::initialize($site);

		$db = new Settings();
		$token = 0;
		$queue = new MailQueue($db, static function () use (&$token): string
		{
			return '10000000-0000-4000-8000-' . str_pad((string) ++$token, 12, '0', STR_PAD_LEFT);
		});

		for ($i = 1; $i <= 3; $i++)
		{
			$message = new MailMessage(
				kind: MailKind::GENERIC,
				email_to: 'user' . $i . '@example.test',
				name_to: 'User ' . $i,
				subject: 'Subject ' . $i,
				body: 'Body ' . $i,
			);
			$queue->enqueue(
				$message,
				'00000000-0000-4000-8000-' . str_pad((string) $i, 12, '0', STR_PAD_LEFT),
				1700000000
			);
		}

		$transport = new class implements MailTransport {
			public array $messages = [];

			public function send(MailMessage $message): MailTransportResult
			{
				$this->messages[] = $message->email_to;

				return MailTransportResult::sent();
			}
		};
		$worker = new MailWorker($queue, $transport, new NullMailDispatchPolicy());
		$application = new MailQueueApplication($worker, 'cli-test', 1700000000, $queue, 'cli-host', 4242, 2, 30);
		$options = MailQueueApplication::options(['--once', '--limit=2']);
		$result = $application->run($options);

		// The production transport also accepts Settings without constructing an
		// engine. Configuring PHPMailer does not open an SMTP connection.
		$settings_transport = new EmailTransport($db);
		$email = new class($db) extends Email {
			public function configure(PHPMailer\PHPMailer\PHPMailer $mail): void
			{
				$this->setup_mailer($mail);
			}
		};
		$mail = new PHPMailer\PHPMailer\PHPMailer(true);
		$email->configure($mail);

		echo json_encode([
			'result' => $result,
			'remaining' => $queue->count_by_status(),
			'workers' => $queue->workers(),
			'recipients' => $transport->messages,
			'settings_transport' => $settings_transport instanceof MailTransport,
			'mailer' => ['method' => $mail->Mailer, 'host' => $mail->Host],
			'classes' => [
				'Wacko' => class_exists('Wacko', false),
				'Http' => class_exists('Http', false),
				'Session' => class_exists('Session', false),
				'ResponseFinalizer' => class_exists('ResponseFinalizer', false),
			],
			'session_status' => session_status(),
			'ob_level' => ob_get_level(),
			'page_cache' => is_dir($site . '/_cache/page'),
		], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
		PHP;
	}
}
