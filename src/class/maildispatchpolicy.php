<?php

require_once __DIR__ . '/mailmessage.php';

/**
 * Decide whether a queued message may still be delivered at dispatch time.
 */
interface MailDispatchPolicy
{
	public function allows(MailMessage $message, int $now): bool;
}

/**
 * The default policy for account and integration messages without a page ACL.
 */
final class NullMailDispatchPolicy implements MailDispatchPolicy
{
	public function allows(MailMessage $message, int $now): bool
	{
		return true;
	}
}
