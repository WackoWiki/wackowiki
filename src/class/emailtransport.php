<?php

require_once __DIR__ . '/email.php';
require_once __DIR__ . '/mailtransport.php';

/**
 * Adapt the existing PHPMailer wrapper to the queue transport contract.
 */
final class EmailTransport implements MailTransport
{
	public function __construct(private Wacko|Settings $engine)
	{
	}

	public function send(MailMessage $message): MailTransportResult
	{
		$engine = $this->engine;
		$settings = $engine instanceof Wacko ? $engine->db : $engine;
		$mail = new Email($engine);

		try
		{
			$ok = $mail->php_mailer(
				$message->email_to,
				$message->name_to,
				$message->email_from ?? $settings->get_string('noreply_email'),
				$message->name_from ?? $settings->get_string('email_from'),
				$message->subject,
				$message->body,
				$message->headers
			);

			return $ok
				? MailTransportResult::sent()
				: MailTransportResult::retry('The mail server did not accept the message', 'transport');
		}
		catch (Throwable $error)
		{
			return MailTransportResult::retry($error->getMessage(), $error::class);
		}
	}
}
