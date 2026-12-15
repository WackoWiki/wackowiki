<?php

require_once __DIR__ . '/mailmessage.php';

/**
 * Durable storage and enqueue deduplication for the mail queue.
 *
 * Worker leasing and transport delivery are deliberately outside this class:
 * Q1 owns the schema, idempotent enqueue and due-candidate reads only.
 */
final class MailQueue
{
	public const PENDING = 0;
	public const LEASED = 1;
	public const RETRY = 2;
	public const DEAD = 3;
	public const EXPIRED = 4;
	public const SUPPRESSED = 5;
	public function __construct(private MailQueueDatabase $db)
	{
	}

	/**
	 * Insert a message or return the row already inserted for the same
	 * recipient/dedupe key. A unique index closes the race between competing
	 * enqueue calls on every supported database.
	 *
	 * @return array<string, mixed>
	 */
	public function enqueue(MailMessage $message, ?string $message_uuid = null, ?int $now = null): array
	{
		$now ??= time();
		$message_uuid ??= $this->uuid();
		$dedupe_hash = $message->dedupe_key !== null
			? hash('sha256', $message->email_to . "\0" . $message->dedupe_key)
			: null;

		$values = [
			'message_uuid' => $message_uuid,
			'dedupe_hash' => $dedupe_hash,
			'kind' => $message->kind->value,
			'priority' => $message->priority(),
			'status' => self::PENDING,
			'digest_key' => $message->digest_key,
			'recipient_email' => $message->email_to,
			'recipient_name' => $message->name_to,
			'recipient_user_id' => $message->recipient_user_id ?? 0,
			'sender_email' => $message->email_from,
			'sender_name' => $message->name_from,
			'subject' => $message->subject,
			'body' => $message->body,
			'headers_json' => json_encode($message->headers, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
			'context_json' => json_encode($message->context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
			'locale' => $message->locale,
			'page_id' => $message->page_id,
			'object_id' => $message->object_id,
			'revision_id' => $message->revision_id,
			'created' => $this->db->date($now),
			'available_at' => $this->db->date($message->available_at ?? $now),
			'expires_at' => $message->expires_at !== null ? $this->db->date($message->expires_at) : null,
			'sent_at' => null,
			'lease_token' => null,
			'lease_owner' => null,
			'lease_expires' => null,
			'attempts' => 0,
			'last_error' => null,
			'last_error_class' => null,
			'last_attempt_at' => null,
		];

		$sql = 'INSERT INTO ' . $this->table() . ' (' . implode(', ', array_keys($values)) . ') VALUES (' .
			implode(', ', array_map(fn (mixed $value): string => $this->value($value), array_values($values))) . ')';

		if ($this->db->driver_name() === 'pgsql')
		{
			$sql .= ' ON CONFLICT (dedupe_hash) DO NOTHING';
		}
		else if ($this->db->is_sqlite())
		{
			$sql .= ' ON CONFLICT (dedupe_hash) DO NOTHING';
		}
		else
		{
			$sql .= ' ON DUPLICATE KEY UPDATE queue_id = LAST_INSERT_ID(queue_id)';
		}

		$this->db->sql_query($sql);

		$row = $dedupe_hash !== null
			? $this->find_by_dedupe($dedupe_hash)
			: $this->find_by_uuid($message_uuid);

		return $row ?? throw new RuntimeException('The queued message could not be read back.');
	}

	/**
	 * @return array<string, mixed>|null
	 */
	public function find_by_uuid(string $message_uuid): ?array
	{
		return $this->db->load_single(
			'SELECT * FROM ' . $this->table() . ' WHERE message_uuid = ' . $this->db->q($message_uuid) . ' LIMIT 1'
		);
	}

	/**
	 * Return due messages in dispatch order. Leased rows are never candidates.
	 *
	 * @return list<array<string, mixed>>
	 */
	public function due(int $now, int $limit = 50): array
	{
		$limit = max(1, min(100, $limit));

		return $this->db->load_all(
			'SELECT * FROM ' . $this->table() . ' ' .
			'WHERE status IN (' . self::PENDING . ', ' . self::RETRY . ') ' .
				'AND available_at <= ' . $this->db->q($this->db->date($now)) . ' ' .
				'AND (expires_at IS NULL OR expires_at > ' . $this->db->q($this->db->date($now)) . ') ' .
			'ORDER BY priority ASC, created ASC, queue_id ASC ' .
			'LIMIT ' . $limit
		);
	}

	/**
	 * @return array<int, int>
	 */
	public function count_by_status(): array
	{
		$counts = [];

		foreach ($this->db->load_all('SELECT status, COUNT(*) AS n FROM ' . $this->table() . ' GROUP BY status') as $row)
		{
			$counts[(int) $row['status']] = (int) $row['n'];
		}

		return $counts;
	}

	/**
	 * @return array<string, mixed>|null
	 */
	private function find_by_dedupe(string $dedupe_hash): ?array
	{
		return $this->db->load_single(
			'SELECT * FROM ' . $this->table() . ' WHERE dedupe_hash = ' . $this->db->q($dedupe_hash) . ' LIMIT 1'
		);
	}

	private function table(): string
	{
		return $this->db->table_prefix() . 'mail_queue';
	}

	private function value(mixed $value): string
	{
		if ($value === null)
		{
			return 'NULL';
		}

		if (is_int($value) || is_float($value))
		{
			return (string) $value;
		}

		return $this->db->q((string) $value);
	}

	private function uuid(): string
	{
		$bytes = Ut::random_bytes(16);
		$bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
		$bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
		$hex = bin2hex($bytes);

		return implode('-', [
			substr($hex, 0, 8),
			substr($hex, 8, 4),
			substr($hex, 12, 4),
			substr($hex, 16, 4),
			substr($hex, 20, 12),
		]);
	}
}
