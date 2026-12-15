<?php

require_once __DIR__ . '/mailkind.php';

/**
 * An immutable mail message and its queue/dispatch metadata.
 *
 * Transport headers and structured metadata are plain values. No serialized
 * objects, request state or database handles are accepted here.
 */
final readonly class MailMessage
{
	/**
	 * @param array<array-key, mixed> $headers
	 * @param array<string, mixed> $context
	 */
	public function __construct(
		public MailKind $kind,
		public string $email_to,
		public string $name_to,
		public string $subject,
		public string $body,
		public array $headers = [],
		public ?string $email_from = null,
		public ?string $name_from = null,
		public ?int $recipient_user_id = null,
		public int $page_id = 0,
		public int $object_id = 0,
		public int $revision_id = 0,
		public ?string $locale = null,
		public ?string $dedupe_key = null,
		public ?string $digest_key = null,
		public ?int $available_at = null,
		public ?int $expires_at = null,
		public array $context = [],
	) {
		if (trim($email_to) === '' || trim($subject) === '' || trim($body) === '')
		{
			throw new InvalidArgumentException('A mail message needs a recipient, subject and body.');
		}

		if ($recipient_user_id !== null && $recipient_user_id < 0)
		{
			throw new InvalidArgumentException('The recipient user id cannot be negative.');
		}

		if ($page_id < 0 || $object_id < 0 || $revision_id < 0)
		{
			throw new InvalidArgumentException('The page and object ids cannot be negative.');
		}

		if ($digest_key !== null && !$kind->digest_eligible())
		{
			throw new LogicException('This kind of mail cannot participate in a digest.');
		}

		if ($available_at !== null && $expires_at !== null && $expires_at < $available_at)
		{
			throw new InvalidArgumentException('The message expiry cannot precede its delivery time.');
		}

		foreach ($headers as $name => $value)
		{
			if (!is_string($name) || trim($name) === '' || preg_match('/[\r\n]/', $name))
			{
				throw new InvalidArgumentException('A mail header name is invalid.');
			}

			if (!is_string($value))
			{
				throw new InvalidArgumentException('A mail header value must be a string.');
			}
		}
	}

	/**
	 * Lower values are dispatched first.
	 */
	public function priority(): int
	{
		return $this->kind->priority();
	}

	/**
	 * Whether this message may be included in a digest.
	 */
	public function digest_eligible(): bool
	{
		return $this->kind->digest_eligible() && $this->digest_key !== null;
	}

	/**
	 * Whether the recipient must still have read access at dispatch time.
	 */
	public function requires_read_acl(): bool
	{
		return $this->kind->requires_read_acl();
	}
}
