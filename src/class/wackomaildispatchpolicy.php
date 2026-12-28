<?php

require_once __DIR__ . '/maildispatchpolicy.php';
require_once __DIR__ . '/mailaccess.php';

/**
 * Revalidate queued recipients, credentials and objects against the live wiki.
 */
final class WackoMailDispatchPolicy implements MailRecipientPolicy
{
	private MailAccess $access;
	private ?MailMessage $resolved = null;

	public function __construct(private MailQueueDatabase&MailConfiguration $db)
	{
		$this->access = new MailAccess($db);
	}

	public function allows(MailMessage $message, int $now): bool
	{
		$this->resolved = $this->prepare($message);

		return $this->resolved !== null;
	}

	public function resolve(MailMessage $message, int $now): MailMessage
	{
		return $this->resolved ?? $message;
	}

	private function prepare(MailMessage $message): ?MailMessage
	{
		if (!$this->db->get_int('enable_email'))
		{
			return null;
		}

		$kind = $message->kind;

		if ($message->recipient_user_id === null)
		{
			return $kind->requires_current_recipient() || $kind->credential() ? null : $message;
		}

		$user = $this->db->load_single(
			'SELECT u.user_id, u.user_name, u.email, u.enabled, u.account_status, u.email_confirm, u.change_password, ' .
				's.user_lang, s.send_watchmail, s.allow_massemail ' .
			'FROM ' . $this->db->table_prefix() . 'user u ' .
				'LEFT JOIN ' . $this->db->table_prefix() . 'user_setting s ON (u.user_id = s.user_id) ' .
			'WHERE u.user_id = ' . $message->recipient_user_id . ' AND u.account_type = 0 LIMIT 1'
		);

		if ($user === null)
		{
			return null;
		}

		if ($kind->requires_current_recipient())
		{
			if (!$this->db->get_int('enable_email_notification')
				|| !Ut::flag($user['enabled'] ?? null)
				|| Ut::integer($user['account_status'] ?? null) !== 0
				|| Ut::text($user['email_confirm'] ?? null) !== ''
				|| trim(Ut::text($user['email'] ?? null)) === '')
			{
				return null;
			}

			if (($kind === MailKind::WATCH || $kind === MailKind::MODERATOR) && !Ut::flag($user['send_watchmail'] ?? null))
			{
				return null;
			}

			if ($kind === MailKind::MASS_MAIL && !Ut::flag($user['allow_massemail'] ?? null))
			{
				return null;
			}

			$message = $message->with_recipient(
				Ut::text($user['email'] ?? null),
				Ut::text($user['user_name'] ?? null),
				Ut::text($user['user_lang'] ?? null) ?: null
			);
		}

		if (!$this->credential_valid($message, $user))
		{
			return null;
		}

		$recipient = [
			'user_id' => Ut::integer($user['user_id'] ?? null),
			'user_name' => Ut::text($user['user_name'] ?? null),
		];

		if ($kind->requires_read_acl() && !$this->objects_allow($message, $recipient))
		{
			return null;
		}

		return $message;
	}

	/**
	 * @param array<string, mixed> $user
	 */
	private function credential_valid(MailMessage $message, array $user): bool
	{
		$kind = $message->kind;

		if (!$kind->credential())
		{
			return true;
		}

		if (mb_strtolower(Ut::text($user['email'] ?? null)) !== mb_strtolower($message->email_to))
		{
			return false;
		}

		$is_reset = $kind === MailKind::PASSWORD_RESET;
		$key = $is_reset ? 'password_reset_hash' : 'email_confirmation_hash';
		$field = $is_reset ? 'change_password' : 'email_confirm';
		$expected = Ut::text($message->context[$key] ?? null);
		$current = Ut::text($user[$field] ?? null);

		return $expected !== '' && $current !== '' && hash_equals($current, $expected);
	}

	/**
	 * @param array{user_id: int, user_name: string} $user
	 */
	private function objects_allow(MailMessage $message, array $user): bool
	{
		if ($message->page_id && !$this->access->can_read($message->page_id, $user))
		{
			return false;
		}

		if (!$message->object_id || $message->object_id === $message->page_id)
		{
			return true;
		}

		$type = Ut::text($message->context['object_type'] ?? null, 'page');

		if ($type === 'file')
		{
			$file = $this->db->load_single(
				'SELECT page_id, deleted FROM ' . $this->db->table_prefix() . 'file WHERE file_id = ' . $message->object_id . ' LIMIT 1'
			);

			return $file !== null
				&& !Ut::flag($file['deleted'] ?? null)
				&& (!$message->page_id || Ut::integer($file['page_id'] ?? null) === $message->page_id);
		}

		return $type === 'page' && $this->access->can_read($message->object_id, $user);
	}
}
