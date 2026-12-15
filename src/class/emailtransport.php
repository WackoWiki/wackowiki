<?php

require_once __DIR__ . '/email.php';
require_once __DIR__ . '/mailtransport.php';

/**
 * Adapt the existing PHPMailer wrapper to the queue transport contract.
 */
final class EmailTransport implements MailTransport
{
	public function __construct(private Wacko $engine)
	{
	}

	public function send(MailMessage $message): MailTransportResult
	{
		$mail = new Email($this->engine);

		try
		{
			$ok = $mail->php_mailer(
				$message->email_to,
				$message->name_to,
				$message->email_from ?? $this->engine->db->get_string('noreply_email'),
				$message->name_from ?? $this->engine->db->get_string('email_from'),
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
