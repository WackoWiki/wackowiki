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
 * A policy that can also replace a stale recipient with the current account.
 */
interface MailRecipientPolicy extends MailDispatchPolicy
{
	public function resolve(MailMessage $message, int $now): MailMessage;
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
