<?php

require_once __DIR__ . '/mailkind.php';
require_once __DIR__ . '/mailevent.php';

/**
 * An immutable mail message and its queue/dispatch metadata.
 *
 * Transport headers and structured metadata are plain values. No serialized
 * objects, request state or database handles are accepted here.
 */
final readonly class MailMessage
{
	/**
	 * The transport headers of the message.
	 *
	 * @var array<string, string>
	 */
	public array $headers;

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
		array $headers = [],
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
		public ?MailEvent $event = null,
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

		$validated_headers = [];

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

			$validated_headers[$name] = $value;
		}

		$this->headers = $validated_headers;
	}

	/**
	 * Return the same message with explicit delivery and expiry times.
	 */
	public function with_delivery_times(?int $available_at, ?int $expires_at): self
	{
		return new self(
			kind: $this->kind,
			email_to: $this->email_to,
			name_to: $this->name_to,
			subject: $this->subject,
			body: $this->body,
			headers: $this->headers,
			email_from: $this->email_from,
			name_from: $this->name_from,
			recipient_user_id: $this->recipient_user_id,
			page_id: $this->page_id,
			object_id: $this->object_id,
			revision_id: $this->revision_id,
			locale: $this->locale,
			dedupe_key: $this->dedupe_key,
			digest_key: $this->digest_key,
			available_at: $available_at,
			expires_at: $expires_at,
			context: $this->context,
			event: $this->event,
		);
	}

	/**
	 * Return the same message for the recipient's current account address.
	 */
	public function with_recipient(string $email_to, string $name_to, ?string $locale = null): self
	{
		return new self(
			kind: $this->kind,
			email_to: $email_to,
			name_to: $name_to,
			subject: $this->subject,
			body: $this->body,
			headers: $this->headers,
			email_from: $this->email_from,
			name_from: $this->name_from,
			recipient_user_id: $this->recipient_user_id,
			page_id: $this->page_id,
			object_id: $this->object_id,
			revision_id: $this->revision_id,
			locale: $locale ?? $this->locale,
			dedupe_key: $this->dedupe_key,
			digest_key: $this->digest_key,
			available_at: $this->available_at,
			expires_at: $this->expires_at,
			context: $this->context,
			event: $this->event,
		);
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
