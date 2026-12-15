<?php

/**
 * The kinds of mail the wiki produces and their delivery policy.
 */
enum MailKind: string
{
	case ACCOUNT = 'account';
	case PASSWORD_RESET = 'password_reset';
	case EMAIL_CONFIRMATION = 'email_confirmation';
	case PRIVATE_MESSAGE = 'private_message';
	case WATCH = 'watch';
	case MODERATOR = 'moderator';
	case MASS_MAIL = 'mass_mail';
	case GENERIC = 'generic';
	case TEST = 'test';

	/**
	 * Lower values are dispatched first.
	 */
	public function priority(): int
	{
		return match ($this)
		{
			self::PASSWORD_RESET, self::EMAIL_CONFIRMATION => 0,
			self::ACCOUNT, self::PRIVATE_MESSAGE, self::GENERIC, self::TEST => 50,
			self::WATCH, self::MODERATOR => 75,
			self::MASS_MAIL => 100,
		};
	}

	/**
	 * Whether this kind may participate in a digest when it has structured
	 * event data and an explicit digest key.
	 */
	public function digest_eligible(): bool
	{
		return match ($this)
		{
			self::WATCH, self::MODERATOR => true,
			default => false,
		};
	}

	/**
	 * Whether the recipient must still have read access at dispatch time.
	 */
	public function requires_read_acl(): bool
	{
		return match ($this)
		{
			self::WATCH, self::MODERATOR => true,
			default => false,
		};
	}

	/**
	 * Whether dispatch must use the recipient's current account and address.
	 */
	public function requires_current_recipient(): bool
	{
		return match ($this)
		{
			self::WATCH, self::MODERATOR, self::MASS_MAIL => true,
			default => false,
		};
	}

	/**
	 * Whether this message carries a revocable account credential.
	 */
	public function credential(): bool
	{
		return match ($this)
		{
			self::PASSWORD_RESET, self::EMAIL_CONFIRMATION => true,
			default => false,
		};
	}

	/**
	 * Default lifetime in seconds when the producer supplies no expiry.
	 */
	public function default_ttl(int $max_age_days): int
	{
		$general = $max_age_days * DAYSECS;

		return $this->credential() ? min(3600, $general) : $general;
	}
}
