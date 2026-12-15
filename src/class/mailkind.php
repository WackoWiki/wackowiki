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
}
