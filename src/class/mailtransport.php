<?php

require_once __DIR__ . '/mailmessage.php';

/**
 * The result of one transport attempt.
 */
final readonly class MailTransportResult
{
	public const SENT = 'sent';
	public const RETRY = 'retry';
	public const DEAD = 'dead';

	private function __construct(
		public string $status,
		public ?string $error,
		public ?string $error_class,
	) {
	}

	public static function sent(): self
	{
		return new self(self::SENT, null, null);
	}

	public static function retry(string $error, string $error_class = 'transport'): self
	{
		return new self(self::RETRY, $error, $error_class);
	}

	public static function dead(string $error, string $error_class = 'message'): self
	{
		return new self(self::DEAD, $error, $error_class);
	}
}

/**
 * The mail transport used by the worker. Implementations must not leak SMTP
 * credentials or write transport errors into a visitor response.
 */
interface MailTransport
{
	public function send(MailMessage $message): MailTransportResult;
}
