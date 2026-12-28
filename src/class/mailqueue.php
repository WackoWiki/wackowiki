<?php

require_once __DIR__ . '/mailmessage.php';

/**
 * Durable storage, enqueue deduplication, worker leases and terminal
 * transitions for the mail queue. Transport delivery lives in MailWorker.
 */
final class MailQueue
{
	public const PENDING = 0;
	public const LEASED = 1;
	public const RETRY = 2;
	public const DEAD = 3;
	public const EXPIRED = 4;
	public const SUPPRESSED = 5;
	public const SENT = 6;
	public const EXPIRY_ERROR = 'Message expired before delivery';

	/** @var callable(): string */
	private $uuid_factory;

	public function __construct(private MailQueueDatabase $db, ?callable $uuid_factory = null)
	{
		$this->uuid_factory = $uuid_factory ?? fn (): string => $this->random_uuid();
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
		$context = $message->context;

		if ($message->event !== null)
		{
			$context['event_data'] = $message->event->to_array();
		}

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
			'context_json' => json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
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
	 * Claim one due row atomically. An unexpired lease owned by another worker
	 * cannot be claimed; an expired lease can be reclaimed safely.
	 *
	 * @return array<string, mixed>|null
	 */
	public function claim(int $queue_id, string $lease_owner, int $now, int $lease_seconds = 120): ?array
	{
		$lease_token = $this->uuid();
		$this->db->sql_query(
			'UPDATE ' . $this->table() . ' SET ' .
				'status = ' . self::LEASED . ', ' .
				'lease_token = ' . $this->db->q($lease_token) . ', ' .
				'lease_owner = ' . $this->db->q($lease_owner) . ', ' .
				'lease_expires = ' . $this->db->q($this->db->date($now + $lease_seconds)) . ', ' .
				'attempts = attempts + 1 ' .
			'WHERE queue_id = ' . $queue_id . ' ' .
				'AND status IN (' . self::PENDING . ', ' . self::RETRY . ', ' . self::LEASED . ') ' .
				'AND available_at <= ' . $this->db->q($this->db->date($now)) . ' ' .
				'AND (lease_expires IS NULL OR lease_expires <= ' . $this->db->q($this->db->date($now)) . ') ' .
				'AND (expires_at IS NULL OR expires_at > ' . $this->db->q($this->db->date($now)) . ')'
		);

		if ($this->db->last_affected_rows() !== 1)
		{
			return null;
		}

		return $this->db->load_single(
			'SELECT * FROM ' . $this->table() . ' WHERE queue_id = ' . $queue_id .
				' AND lease_token = ' . $this->db->q($lease_token) . ' LIMIT 1'
		);
	}

	/**
	 * Claim the next due row, skipping candidates another worker claimed first.
	 *
	 * @return array<string, mixed>|null
	 */
	public function claim_next(string $lease_owner, int $now, int $lease_seconds = 120, int $limit = 50): ?array
	{
		foreach ($this->due($now, $limit) as $candidate)
		{
			$claimed = $this->claim(Ut::integer($candidate['queue_id'] ?? null), $lease_owner, $now, $lease_seconds);

			if ($claimed !== null)
			{
				return $claimed;
			}
		}

		return null;
	}

	/**
	 * Claim the next bounded digest batch with one shared lease token.
	 * A batch with an active lease, a future row or an expired row is skipped.
	 * If a competing worker wins any row, this call releases its partial claim.
	 *
	 * @return list<array<string, mixed>>|null
	 */
	public function claim_next_digest(string $lease_owner, int $now, int $lease_seconds = 120): ?array
	{
		$rows = $this->db->load_all(
			'SELECT * FROM ' . $this->table() . ' ' .
			'WHERE digest_key IS NOT NULL AND status IN (' . self::PENDING . ', ' . self::RETRY . ', ' . self::LEASED . ') ' .
			'ORDER BY priority ASC, created ASC, queue_id ASC LIMIT 200'
		);
		$groups = [];

		foreach ($rows as $row)
		{
			$key = Ut::text($row['recipient_email'] ?? null) . "\0" .
				Ut::text($row['digest_key'] ?? null) . "\0" .
				Ut::text($row['kind'] ?? null) . "\0" .
				Ut::text($row['locale'] ?? null);

			if (!isset($groups[$key]))
			{
				$groups[$key] = ['rows' => [], 'eligible' => true];
			}

			$position = count($groups[$key]['rows']);
			$eligible = in_array(Ut::integer($row['status'] ?? null), [self::PENDING, self::RETRY, self::LEASED], true)
				&& $row['available_at'] <= $this->db->date($now)
				&& ($row['lease_expires'] === null || $row['lease_expires'] <= $this->db->date($now))
				&& ($row['expires_at'] === null || $row['expires_at'] > $this->db->date($now));
			$groups[$key]['rows'][] = $row;

			if ($position < 100)
			{
				$groups[$key]['eligible'] = $groups[$key]['eligible'] && $eligible;
			}
		}

		foreach ($groups as $group)
		{
			if (!$group['eligible'])
			{
				continue;
			}

			$claimed = $this->claim_digest(array_slice($group['rows'], 0, 100), $lease_owner, $now, $lease_seconds);

			if ($claimed !== null)
			{
				return $claimed;
			}
		}

		return null;
	}

	/**
	 * @param list<array<string, mixed>> $rows
	 * @return list<array<string, mixed>>|null
	 */
	public function claim_digest(array $rows, string $lease_owner, int $now, int $lease_seconds): ?array
	{
		$lease_token = $this->uuid();

		foreach ($rows as $row)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->table() . ' SET ' .
					'status = ' . self::LEASED . ', ' .
					'lease_token = ' . $this->db->q($lease_token) . ', ' .
					'lease_owner = ' . $this->db->q($lease_owner) . ', ' .
					'lease_expires = ' . $this->db->q($this->db->date($now + $lease_seconds)) . ', ' .
					'attempts = attempts + 1 ' .
				'WHERE queue_id = ' . Ut::integer($row['queue_id'] ?? null) . ' ' .
					'AND status IN (' . self::PENDING . ', ' . self::RETRY . ', ' . self::LEASED . ') ' .
					'AND available_at <= ' . $this->db->q($this->db->date($now)) . ' ' .
					'AND (lease_expires IS NULL OR lease_expires <= ' . $this->db->q($this->db->date($now)) . ') ' .
					'AND (expires_at IS NULL OR expires_at > ' . $this->db->q($this->db->date($now)) . ')'
			);

			if ($this->db->last_affected_rows() !== 1)
			{
				$this->db->sql_query(
					'UPDATE ' . $this->table() . ' SET ' .
						'status = ' . self::RETRY . ', ' .
						'available_at = ' . $this->db->q($this->db->date($now + 60)) . ', ' .
						'lease_token = NULL, lease_owner = NULL, lease_expires = NULL, attempts = attempts - 1 ' .
					'WHERE lease_token = ' . $this->db->q($lease_token)
				);

				return null;
			}
		}

		return $this->db->load_all(
			'SELECT * FROM ' . $this->table() . ' WHERE lease_token = ' . $this->db->q($lease_token) . ' ORDER BY queue_id ASC'
		);
	}

	/**
	 * Complete a leased attempt only when its lease token still matches.
	 */
	public function complete(int $queue_id, string $lease_token, int $status, ?string $error, ?string $error_class, int $now, ?int $next_attempt_at = null): bool
	{
		if (!in_array($status, [self::SENT, self::RETRY, self::DEAD, self::EXPIRED, self::SUPPRESSED], true))
		{
			throw new InvalidArgumentException('The queue completion status is invalid.');
		}

		$guard = 'queue_id = ' . $queue_id . ' AND lease_token = ' . $this->db->q($lease_token);

		if ($status === self::SENT)
		{
			$this->db->sql_query('DELETE FROM ' . $this->table() . ' WHERE ' . $guard);

			return $this->db->last_affected_rows() === 1;
		}

		$error = $error !== null && $error !== '' ? mb_substr($error, 0, 2000) : null;
		$lease_reset = 'lease_token = NULL, lease_owner = NULL, lease_expires = NULL, last_attempt_at = ' . $this->db->q($this->db->date($now));

		if ($status === self::RETRY)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->table() . ' SET ' .
					'status = ' . self::RETRY . ', ' .
					'available_at = ' . $this->db->q($this->db->date($next_attempt_at ?? $now)) . ', ' .
					'last_error = ' . $this->value($error) . ', ' .
					'last_error_class = ' . $this->value($error_class) . ', ' .
					$lease_reset . ' WHERE ' . $guard
			);
		}
		else
		{
			// Terminal rows retain only non-sensitive audit metadata.
			$this->db->sql_query(
				'UPDATE ' . $this->table() . ' SET ' .
					'status = ' . $status . ', ' .
					'recipient_email = \'\', recipient_name = \'\', ' .
					'sender_email = NULL, sender_name = NULL, ' .
					'subject = \'\', body = \'\', headers_json = \'[]\', context_json = \'{}\', ' .
					'last_error = ' . $this->value($error) . ', ' .
					'last_error_class = ' . $this->value($error_class) . ', ' .
					$lease_reset . ' WHERE ' . $guard
			);
		}

		return $this->db->last_affected_rows() === 1;
	}

	/**
	 * Expire a bounded set of rows whose delivery deadline has passed. An
	 * active lease is left alone; an abandoned lease can be expired safely.
	 * Every transition is conditional, so a concurrent claim cannot be stolen.
	 *
	 * @return list<int> The ids of the rows this call expired.
	 */
	public function expire_due(int $now, int $limit = 50): array
	{
		$limit = max(1, min(100, $limit));
		$date = $this->db->q($this->db->date($now));
		$eligible = '(status IN (' . self::PENDING . ', ' . self::RETRY . ') OR ' .
			'(status = ' . self::LEASED . ' AND (lease_expires IS NULL OR lease_expires <= ' . $date . ')))';
		$candidates = $this->db->load_all(
			'SELECT queue_id FROM ' . $this->table() . ' ' .
			'WHERE expires_at <= ' . $date . ' AND ' . $eligible . ' ' .
			'ORDER BY priority ASC, created ASC, queue_id ASC LIMIT ' . $limit
		);
		$expired = [];

		foreach ($candidates as $candidate)
		{
			$queue_id = Ut::integer($candidate['queue_id'] ?? null);
			$this->db->sql_query(
				'UPDATE ' . $this->table() . ' SET ' .
					'status = ' . self::EXPIRED . ', ' .
					'recipient_email = \'\', recipient_name = \'\', ' .
					'sender_email = NULL, sender_name = NULL, ' .
					'subject = \'\', body = \'\', headers_json = \'[]\', context_json = \'{}\', ' .
					'last_error = ' . $this->db->q(self::EXPIRY_ERROR) . ', ' .
					'last_error_class = \'expiry\', ' .
					'lease_token = NULL, lease_owner = NULL, lease_expires = NULL, ' .
					'last_attempt_at = ' . $date . ' ' .
				'WHERE queue_id = ' . $queue_id . ' AND expires_at <= ' . $date . ' AND ' . $eligible
			);

			if ($this->db->last_affected_rows() === 1)
			{
				$expired[] = $queue_id;
			}
		}

		return $expired;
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
				'AND digest_key IS NULL ' .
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
			$counts[Ut::integer($row['status'] ?? null)] = Ut::integer($row['n'] ?? null);
		}

		return $counts;
	}

	/**
	 * Record the start of a worker run without keeping a transaction open.
	 */
	public function start_worker(string $worker_id, string $host, int $pid, int $now): void
	{
		$worker_id = mb_substr($worker_id, 0, 128);
		$host = mb_substr($host, 0, 255);
		$values = [
			'worker_id' => $this->db->q($worker_id),
			'host' => $this->db->q($host),
			'pid' => max(0, $pid),
			'started' => $this->db->q($this->db->date($now)),
			'heartbeat' => $this->db->q($this->db->date($now)),
			'stopped' => 'NULL',
			'last_result' => $this->db->q('{}'),
		];
		$sql = 'INSERT INTO ' . $this->db->table_prefix() . 'mail_worker (' . implode(', ', array_keys($values)) . ') VALUES (' .
			implode(', ', $values) . ')';

		if ($this->db->driver_name() === 'pgsql' || $this->db->is_sqlite())
		{
			$sql .= ' ON CONFLICT (worker_id) DO UPDATE SET ' .
				'host = EXCLUDED.host, pid = EXCLUDED.pid, started = EXCLUDED.started, ' .
				'heartbeat = EXCLUDED.heartbeat, stopped = NULL, last_result = EXCLUDED.last_result';
		}
		else
		{
			$sql .= ' ON DUPLICATE KEY UPDATE ' .
				'host = VALUES(host), pid = VALUES(pid), started = VALUES(started), ' .
				'heartbeat = VALUES(heartbeat), stopped = NULL, last_result = VALUES(last_result)';
		}

		$this->db->sql_query($sql);
	}

	/**
	 * @param array<string, mixed> $result
	 */
	public function finish_worker(string $worker_id, int $now, array $result, bool $running = false): void
	{
		$stopped = $running ? 'stopped' : $this->db->q($this->db->date($now));
		$this->db->sql_query(
			'UPDATE ' . $this->db->table_prefix() . 'mail_worker SET ' .
				'heartbeat = ' . $this->db->q($this->db->date($now)) . ', ' .
				'stopped = ' . $stopped . ', ' .
				'last_result = ' . $this->db->q(json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)) . ' ' .
			'WHERE worker_id = ' . $this->db->q(mb_substr($worker_id, 0, 128))
		);
	}

	/**
	 * Classify a worker against the current time and lease duration.
	 *
	 * @param array<string, mixed> $worker
	 */
	public static function worker_state(array $worker, int $now, int $lease_seconds): string
	{
		if ($worker['stopped'] !== null)
		{
			return 'stopped';
		}

		$heartbeat = isset($worker['heartbeat']) ? strtotime(Ut::text($worker['heartbeat']) . ' UTC') : false;

		if ($heartbeat === false || $heartbeat <= $now - max(1, $lease_seconds) * 2)
		{
			return 'stale';
		}

		return 'running';
	}

	/**
	 * Mark the supervised worker as stopped without changing its last result.
	 */
	public function stop_worker(string $worker_id, int $now): void
	{
		$this->db->sql_query(
			'UPDATE ' . $this->db->table_prefix() . 'mail_worker SET stopped = ' . $this->db->q($this->db->date($now)) . ' ' .
			'WHERE worker_id = ' . $this->db->q(mb_substr($worker_id, 0, 128))
		);
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	public function workers(): array
	{
		return $this->db->load_all(
			'SELECT * FROM ' . $this->db->table_prefix() . 'mail_worker ORDER BY heartbeat DESC, worker_id ASC LIMIT 100'
		);
	}

	/**
	 * Return a bounded, non-sensitive administration view of the queue.
	 *
	 * @return list<array<string, mixed>>
	 */
	public function recent(int $limit = 100): array
	{
		$limit = max(1, min(100, $limit));

		return $this->db->load_all(
			'SELECT queue_id, kind, status, attempts, last_error_class, available_at, last_attempt_at ' .
			'FROM ' . $this->table() . ' ORDER BY status ASC, available_at ASC, queue_id ASC LIMIT ' . $limit
		);
	}

	/**
	 * @return array{counts: array<int, int>, oldest_pending: string|null, workers: list<array<string, mixed>>}
	 */
	public function metrics(): array
	{
		$oldest = $this->db->load_single(
			'SELECT MIN(available_at) AS oldest FROM ' . $this->table() . ' ' .
			'WHERE status IN (' . self::PENDING . ', ' . self::RETRY . ')'
		);

		return [
			'counts' => $this->count_by_status(),
			'oldest_pending' => Ut::nullable_text($oldest['oldest'] ?? null),
			'workers' => $this->workers(),
		];
	}

	/**
	 * Requeue a retry row whose payload is still intact. Terminal rows have
	 * already been scrubbed and deliberately cannot be resurrected.
	 */
	public function retry(int $queue_id, int $now): bool
	{
		$this->db->sql_query(
			'UPDATE ' . $this->table() . ' SET ' .
				'status = ' . self::PENDING . ', ' .
				'available_at = ' . $this->db->q($this->db->date($now)) . ', ' .
				'attempts = 0, last_error = NULL, last_error_class = NULL, last_attempt_at = NULL, ' .
				'lease_token = NULL, lease_owner = NULL, lease_expires = NULL ' .
			'WHERE queue_id = ' . $queue_id . ' AND status = ' . self::RETRY
		);

		return $this->db->last_affected_rows() === 1;
	}

	public function delete_terminal(int $queue_id): bool
	{
		$this->db->sql_query(
			'DELETE FROM ' . $this->table() . ' WHERE queue_id = ' . $queue_id .
				' AND status IN (' . self::DEAD . ', ' . self::EXPIRED . ', ' . self::SUPPRESSED . ')'
		);

		return $this->db->last_affected_rows() === 1;
	}

	public function purge_terminal(int $now, int $retention_days): int
	{
		if ($retention_days < 1)
		{
			throw new InvalidArgumentException('The terminal retention must be positive.');
		}

		$cutoff = $this->db->q($this->db->date($now - $retention_days * DAYSECS));
		$this->db->sql_query(
			'DELETE FROM ' . $this->table() . ' WHERE last_attempt_at <= ' . $cutoff .
				' AND status IN (' . self::DEAD . ', ' . self::EXPIRED . ', ' . self::SUPPRESSED . ')'
		);

		return $this->db->last_affected_rows();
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

		return $this->db->q(Ut::text($value));
	}

	private function uuid(): string
	{
		return ($this->uuid_factory)();
	}

	private function random_uuid(): string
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
