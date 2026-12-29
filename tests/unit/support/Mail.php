<?php

declare(strict_types=1);

/*
 * The doubles of the mailer of the wiki.
 *
 * The class `Email` of the wiki hands the mail of the wiki to the mail
 * server of the world outside. The tests must not send a mail: the double
 * below sets the mailer up and lets the test look at it, the double makes
 * the mailer fail when the test wants to see what the wiki does with the
 * failure of the mail server.
 */

require_once dirname(__DIR__, 3) . '/src/class/ut.php';
require_once dirname(__DIR__, 3) . '/src/class/email.php';
require_once dirname(__DIR__, 3) . '/src/class/mailworker.php';

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * The mailer of the wiki, with the doors of the class open.
 *
 * The methods of the class `Email` are protected, the test needs them.
 */
final class EmailProbe extends Email
{
	/**
	 * The failure that the mailer of the test reports.
	 *
	 * The mailer of the test does not send a mail: it fails with the
	 * failure of the test, so that the test can see what the wiki does
	 * with the failure of the mail server.
	 */
	public ?MailException $failure = null;

	/**
	 * Set the mailer up for the way the wiki sends its mail.
	 *
	 * @param PHPMailer	$mail	The mailer of the wiki.
	 */
	public function setup_mailer_for_test(PHPMailer $mail): void
	{
		$this->setup_mailer($mail);
	}

	/**
	 * Hand the mail to the mail server.
	 *
	 * @param PHPMailer	$mail	The mailer of the wiki.
	 */
	protected function deliver_to_server(PHPMailer $mail): void
	{
		if ($this->failure !== null)
		{
			throw $this->failure;
		}

		parent::deliver_to_server($mail);
	}
}

/**
 * A deterministic transport double. It records messages and returns scripted
 * results (or throws a scripted failure) without a network.
 */
final class RecordingMailTransport implements MailTransport
{
	/** @var list<MailMessage> */
	public array $messages = [];

	/** @var list<MailTransportResult> */
	public array $results = [];

	public ?Throwable $failure = null;

	public function send(MailMessage $message): MailTransportResult
	{
		$this->messages[] = $message;

		if ($this->failure !== null)
		{
			throw $this->failure;
		}

		return array_shift($this->results) ?? MailTransportResult::sent();
	}
}

/**
 * A dispatch policy backed by a deterministic callback.
 */
final class CallbackMailDispatchPolicy implements MailDispatchPolicy
{
	/** @var callable */
	private $callback;

	public function __construct(callable $callback)
	{
		$this->callback = $callback;
	}

	public function allows(MailMessage $message, int $now): bool
	{
		return ($this->callback)($message, $now);
	}
}
