<?php

declare(strict_types=1);

/**
 * The engine of the fixture wiki for the tests of the administration panel.
 *
 * The engine of the wiki sends the mails of the administrator through the
 * class `Email`, which needs a mail server of the world outside. The tests
 * must not send mails: the engine of the tests remembers the mails that the
 * wiki would send, so that the test can tell which recipients the module of
 * the panel has chosen.
 */
final class AdminTestEngine extends Wacko
{
	/**
	 * The mails that the wiki would send.
	 *
	 * @var array<int, array{to: string, name: string, subject: string, body: string}>
	 */
	public array $sent_mails = [];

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
	 * Send a mail to a user of the wiki.
	 *
	 * The production hands the mail to the mail server, the tests remember
	 * it.
	 *
	 * @param array<string, mixed>|string $user        The row of the recipient.
	 * @param string                      $subject     The subject of the mail.
	 * @param string                      $body        The text of the mail.
	 * @param array<string, mixed>        $xtra_headers The headers of the mail.
	 */
	public function send_user_email(array|string $user, string $subject, string $body, array $xtra_headers = []): void
	{
		if ($this->db->get_int('mail_queue_enabled'))
		{
			parent::send_user_email($user, $subject, $body, $xtra_headers);
			return;
		}

		$this->sent_mails[] = [
			'to'		=> (string) ($user['email'] ?? ''),
			'name'		=> (string) ($user['user_name'] ?? ''),
			'subject'	=> (string) $subject,
			'body'		=> (string) $body,
		];
	}

	public function send_user_message(array|string $user, string $subject, string $body, array $xtra_headers, MailKind $kind, array $metadata = []): void
	{
		if ($this->db->get_int('mail_queue_enabled'))
		{
			parent::send_user_message($user, $subject, $body, $xtra_headers, $kind, $metadata);
			return;
		}

		$this->send_user_email($user, $subject, $body, $xtra_headers);
	}
}
