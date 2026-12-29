<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the mailer of the wiki.
 *
 * The mail of the wiki is sent while the request of the visitor runs: a
 * mail server that does not answer must not stall the wiki, and the
 * failure of the mail server must not become a part of the page of the
 * visitor. The tests do not send a mail: they look at the mailer that the
 * wiki sets up and at what the wiki does with the failure of the mail
 * server.
 */
final class EmailTest extends UnitTestCase
{
	use CreatesWackoEngine;

	public function test_mailer_waits_for_mail_server_only_for_a_while(): void
	{
		$email = $this->make_mailer(['phpmailer_method' => 'smtp']);
		$mail = new PHPMailer(true);

		$email->setup_mailer_for_test($mail);

		// The default of the mailer is five minutes: a mail server that
		// does not answer must not hold the request of the visitor.
		self::assertSame(10, $mail->Timeout);
	}

	public function test_time_that_mail_server_has_is_time_of_wiki(): void
	{
		$email = $this->make_mailer(['phpmailer_method' => 'smtp']);
		$email->timeout = 3;
		$mail = new PHPMailer(true);

		$email->setup_mailer_for_test($mail);

		self::assertSame(3, $mail->Timeout);
	}

	public function test_mailer_uses_method_of_configuration(): void
	{
		$email = $this->make_mailer(['phpmailer_method' => 'mail']);
		$mail = new PHPMailer(true);

		$email->setup_mailer_for_test($mail);

		self::assertSame('mail', $mail->Mailer);
	}

	public function test_mailer_uses_server_of_configuration(): void
	{
		$email = $this->make_mailer([
			'phpmailer_method'			=> 'smtp',
			'smtp_host'					=> 'mail.example.test',
			'smtp_port'					=> 2525,
			'smtp_username'				=> 'the-user',
			'smtp_password'				=> 'the-password',
			'smtp_connection_mode'		=> 'tls',
			'smtp_auto_tls'				=> 1,
		]);
		$mail = new PHPMailer(true);

		$email->setup_mailer_for_test($mail);

		self::assertSame('smtp', $mail->Mailer);
		self::assertSame('mail.example.test', $mail->Host);
		self::assertSame(2525, $mail->Port);
		self::assertTrue($mail->SMTPAuth);
		self::assertSame('the-user', $mail->Username);
		self::assertSame('the-password', $mail->Password);
		self::assertSame('tls', $mail->SMTPSecure);
		self::assertTrue($mail->SMTPAutoTLS);
	}

	public function test_failure_of_mail_server_does_not_become_a_part_of_page(): void
	{
		$email = $this->make_mailer(['phpmailer_method' => 'smtp']);
		$email->failure = new MailException('the mail server is not there');

		$log = $this->temporary_directory('mail') . '/error.log';
		$old = ini_get('error_log');

		ini_set('error_log', $log);

		ob_start();

		try
		{
			$sent = $email->php_mailer(
				'the-recipient@example.test',
				'The Recipient',
				'the-sender@example.test',
				'The Sender',
				'the subject of the mail',
				'the body of the mail'
			);
		}
		finally
		{
			$output = ob_get_clean();

			if ($old === false)
			{
				ini_restore('error_log');
			}
			else
			{
				ini_set('error_log', $old);
			}
		}

		// The mail is not sent, the page of the visitor does not hold the
		// error of the mail server, the error is in the log of the server.
		self::assertFalse($sent);
		self::assertSame('', (string) $output);
		self::assertStringContainsString('the mail server is not there', (string) file_get_contents($log));
	}

	/*
	 * The helpers of the test
	 */

	/**
	 * The mailer of the wiki.
	 *
	 * @param array<string, mixed>	$config	The configuration of the wiki.
	 */
	private function make_mailer(array $config = []): EmailProbe
	{
		$engine = $this->create_engine($config);

		return new EmailProbe($engine);
	}
}
