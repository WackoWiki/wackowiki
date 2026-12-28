<?php

require_once __DIR__ . '/mailqueuedatabase.php';
require_once __DIR__ . '/mailconfiguration.php';

/**
 * Session-free read-access checks for queued notification recipients.
 */
final class MailAccess
{
	public function __construct(private MailQueueDatabase&MailConfiguration $db)
	{
	}

	/**
	 * @param array{user_id: int, user_name: string} $user
	 * @param array<int, true> $seen
	 */
	public function can_read(int $page_id, array $user, array $seen = []): bool
	{
		if ($page_id < 1 || isset($seen[$page_id]))
		{
			return false;
		}

		$seen[$page_id] = true;
		$page = $this->db->load_single(
			'SELECT page_id, owner_id, parent_id, comment_on_id, deleted FROM ' . $this->db->table_prefix() . 'page ' .
			'WHERE page_id = ' . $page_id . ' LIMIT 1'
		);

		if ($page === null || Ut::integer($page['deleted'] ?? null) === 1)
		{
			return false;
		}

		$comment_on_id = Ut::integer($page['comment_on_id'] ?? null);

		if ($comment_on_id && !$this->can_read($comment_on_id, $user, $seen))
		{
			return false;
		}

		if (Ut::integer($page['owner_id'] ?? null) === $user['user_id'] || $this->is_admin($user['user_id']))
		{
			return true;
		}

		return $this->check_list($this->read_list($page_id), $user['user_name']);
	}

	private function is_admin(int $user_id): bool
	{
		$admins = $this->db->groups['Admins'] ?? [];

		return in_array($user_id, array_map(static fn (mixed $id): int => Ut::integer($id), $admins), true);
	}

	/**
	 * @param array<int, true> $seen
	 */
	private function read_list(int $page_id, array $seen = []): string
	{
		if (isset($seen[$page_id]))
		{
			return '';
		}

		$seen[$page_id] = true;
		$acl = $this->db->load_single(
			'SELECT list FROM ' . $this->db->table_prefix() . 'acl ' .
			"WHERE page_id = " . $page_id . " AND privilege = 'read' LIMIT 1"
		);

		if ($acl !== null)
		{
			return Ut::text($acl['list'] ?? null);
		}

		$page = $this->db->load_single(
			'SELECT parent_id FROM ' . $this->db->table_prefix() . 'page WHERE page_id = ' . $page_id . ' LIMIT 1'
		);
		$parent_id = Ut::integer($page['parent_id'] ?? null);

		if ($parent_id && $parent_id !== $page_id)
		{
			return $this->read_list($parent_id, $seen);
		}

		return Ut::text($this->db->default_read_acl ?? null);
	}

	private function check_list(string $list, string $user_name): bool
	{
		$user_name = mb_strtolower($user_name);
		$list = str_replace(' ', '', mb_strtolower($this->replace_aliases($list)));
		$acls = "\n" . $list . "\n";
		$user_pos = mb_strpos($acls, "\n" . $user_name . "\n");
		$deny_user_pos = mb_strpos($acls, "\n!" . $user_name . "\n");
		$everybody_pos = mb_strpos($acls, '*');
		$registered_pos = mb_strpos($acls, '$');

		if ($deny_user_pos !== false)
		{
			return false;
		}

		if ($user_pos !== false)
		{
			return true;
		}

		if ($everybody_pos !== false)
		{
			return $acls[$everybody_pos - 1] !== '!';
		}

		if ($registered_pos !== false)
		{
			return $acls[$registered_pos - 1] !== '!';
		}

		return false;
	}

	private function replace_aliases(string $list): string
	{
		$aliases = [];

		foreach ($this->db->aliases as $name => $members)
		{
			$aliases[mb_strtolower($name)] = $members;
		}

		$lines = [];

		foreach (explode("\n", $list) as $line)
		{
			$lines[] = $this->expand_alias($line, $aliases, []);
		}

		return implode("\n", $lines);
	}

	/**
	 * @param array<string, string> $aliases
	 * @param array<string, true> $seen
	 */
	private function expand_alias(string $line, array $aliases, array $seen): string
	{
		$negated = str_starts_with($line, '!');
		$name = $negated ? substr($line, 1) : $line;
		$name = mb_strtolower(trim($name));

		if (!isset($aliases[$name]) || isset($seen[$name]))
		{
			return $line;
		}

		$seen[$name] = true;
		$members = [];

		foreach (explode("\\n", $aliases[$name]) as $member)
		{
			$member = trim($member);
			$members[] = $this->expand_alias(($negated ? '!' : '') . $member, $aliases, $seen);
		}

		return implode("\n", $members);
	}
}
