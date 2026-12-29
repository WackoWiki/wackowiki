<?php

declare(strict_types=1);

/**
 * The engine of the fixture wiki for the tests of the core.
 *
 * The engine of the wiki sends the mails of the notifications through the
 * class `Email`, which needs a mail server of the world outside. The tests
 * must not send mails: the engine of the tests remembers the mails that the
 * wiki would send, so that the test can tell what the notification says.
 */
final class CoreTestEngine extends Wacko
{
	/**
	 * The mails that the wiki would send.
	 *
	 * @var array<int, array{to: string, name: string, subject: string, body: string}>
	 */
	public array $sent_mails = [];

	/**
	 * The fixed time of queued messages in the fixture wiki.
	 */
	public int $mail_now = 1700000000;

	public function mail_time(): int
	{
		return $this->mail_now;
	}

	protected function mail_dispatcher(): MailDispatcher
	{
		return new MailDispatcher(
			$this->db,
			fn (): int => $this->mail_now,
			$this->db->get_int('mail_queue_max_age_days', 7),
			$this->db->get_int('mail_queue_digest_interval', 0)
		);
	}

	/**
	 * Hand the mail of the wiki to the mail server.
	 *
	 * The production hands the mail to the mail server, the tests remember
	 * it. The core builds the mail itself: the salutation, the prefix of
	 * the subject and the foot of the mail are the work of the core.
	 *
	 * @param string               $email_to     The address of the recipient.
	 * @param string               $name_to      The name of the recipient.
	 * @param string               $subject      The subject of the mail.
	 * @param string               $body         The text of the mail.
	 * @param array<string, mixed> $xtra_headers The headers of the mail.
	 */
	protected function deliver_mail(string $email_to, string $name_to, string $subject, string $body, array $xtra_headers = []): void
	{
		$this->sent_mails[] = [
			'to'		=> $email_to,
			'name'		=> $name_to,
			'subject'	=> $subject,
			'body'		=> $body,
		];
	}
}
