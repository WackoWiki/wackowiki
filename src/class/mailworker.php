<?php

require_once __DIR__ . '/mailqueue.php';
require_once __DIR__ . '/mailtransport.php';
require_once __DIR__ . '/maildispatchpolicy.php';
require_once __DIR__ . '/maildigestcomposer.php';

/**
 * Claim and deliver queued messages with at-least-once semantics.
 */
final class MailWorker
{
	public function __construct(
		private MailQueue $queue,
		private MailTransport $transport,
		private MailDispatchPolicy $policy,
		private int $max_attempts = 8,
		private int $lease_seconds = 120,
		private ?MailDigestComposer $composer = null,
	) {
		if ($max_attempts < 1 || $lease_seconds < 1)
		{
			throw new InvalidArgumentException('The worker limits must be positive.');
		}
	}

	/**
	 * Process one bounded batch and return the outcome of every claim.
	 *
	 * @return list<array{queue_id: int, status: string, error: string|null}>
	 */
	public function run_once(string $owner, int $now, int $limit = 50): array
	{
		$limit = max(1, min(100, $limit));
		$outcomes = [];

		foreach ($this->queue->expire_due($now, $limit) as $queue_id)
		{
			$outcomes[] = [
				'queue_id' => $queue_id,
				'status' => 'expired',
				'error' => MailQueue::EXPIRY_ERROR,
			];
		}

		for ($i = count($outcomes); $i < $limit; $i++)
		{
			$row = $this->queue->claim_next($owner, $now, $this->lease_seconds);

			if ($row === null)
			{
				$group = $this->queue->claim_next_digest($owner, $now, $this->lease_seconds);

				if ($group === null)
				{
					break;
				}

				$outcomes[] = $this->deliver_digest($group, $now);
				continue;
			}

			try
			{
				$message = $this->message($row);

				if (!$this->policy->allows($message, $now))
				{
					$outcomes[] = $this->finish($row, MailQueue::SUPPRESSED, 'Dispatch policy suppressed the message', 'policy', $now);
					continue;
				}

				if ($this->policy instanceof MailRecipientPolicy)
				{
					$message = $this->policy->resolve($message, $now);
				}

				$result = $this->transport->send($message);
			}
			catch (Throwable $error)
			{
				$result = MailTransportResult::retry($error->getMessage(), $error::class);
			}

			if ($result->status === MailTransportResult::SENT)
			{
				$outcomes[] = $this->finish($row, MailQueue::SENT, null, null, $now);
				continue;
			}

			$status = $result->status === MailTransportResult::DEAD || Ut::integer($row['attempts'] ?? null) >= $this->max_attempts
				? MailQueue::DEAD
				: MailQueue::RETRY;
			$outcomes[] = $this->finish($row, $status, $result->error, $result->error_class, $now);
		}

		return $outcomes;
	}

	/**
	 * Backoff in seconds, capped at one day.
	 */
	public static function retry_delay(int $attempts): int
	{
		$delays = [60, 300, 900, 3600, 14400, 43200, 86400];
		$index = max(0, min(count($delays) - 1, $attempts - 1));

		return $delays[$index];
	}

	/**
	 * @param list<array<string, mixed>> $rows
	 * @return array{queue_id: int, status: string, error: string|null}
	 */
	private function deliver_digest(array $rows, int $now): array
	{
		$allowed = [];
		$recipient = null;

		try
		{
			foreach ($rows as $row)
			{
				$message = $this->message($row);
				$recipient ??= $message;

				if ($this->policy->allows($message, $now))
				{
					$allowed[] = $message;
				}
			}

			if ($allowed === [])
			{
				return $this->finish_digest($rows, MailQueue::SUPPRESSED, 'No eligible digest events', 'policy', $now);
			}

			if ($this->composer === null)
			{
				return $this->finish_digest($rows, MailQueue::DEAD, 'The digest composer is not configured', 'configuration', $now);
			}

			if ($this->policy instanceof MailRecipientPolicy)
			{
				$recipient = $this->policy->resolve($allowed[0], $now);
			}
			else
			{
				$recipient = $allowed[0];
			}

			$message = $this->composer->compose($allowed, $recipient);
			$result = $this->transport->send($message);
		}
		catch (Throwable $error)
		{
			$result = MailTransportResult::retry($error->getMessage(), $error::class);
		}

		if ($result->status === MailTransportResult::SENT)
		{
			return $this->finish_digest($rows, MailQueue::SENT, null, null, $now);
		}

		$status = $result->status === MailTransportResult::DEAD || Ut::integer($rows[0]['attempts'] ?? null) >= $this->max_attempts
			? MailQueue::DEAD
			: MailQueue::RETRY;

		return $this->finish_digest($rows, $status, $result->error, $result->error_class, $now);
	}

	/**
	 * @param list<array<string, mixed>> $rows
	 * @return array{queue_id: int, status: string, error: string|null}
	 */
	private function finish_digest(array $rows, int $status, ?string $error, ?string $error_class, int $now): array
	{
		$complete = true;

		foreach ($rows as $row)
		{
			$next_attempt_at = $status === MailQueue::RETRY
				? $now + self::retry_delay(Ut::integer($row['attempts'] ?? null))
				: null;
			$complete = $this->queue->complete(
				Ut::integer($row['queue_id'] ?? null),
				Ut::text($row['lease_token'] ?? null),
				$status,
				$error,
				$error_class,
				$now,
				$next_attempt_at
			) && $complete;
		}

		$names = [
			MailQueue::SENT => 'sent',
			MailQueue::RETRY => 'retry',
			MailQueue::DEAD => 'dead',
			MailQueue::EXPIRED => 'expired',
			MailQueue::SUPPRESSED => 'suppressed',
		];

		return [
			'queue_id' => Ut::integer($rows[0]['queue_id'] ?? null),
			'status' => $complete ? $names[$status] : 'stale',
			'error' => $error,
		];
	}

	/**
	 * @param array<string, mixed> $row
	 * @return array{queue_id: int, status: string, error: string|null}
	 */
	private function finish(array $row, int $status, ?string $error, ?string $error_class, int $now): array
	{
		$next_attempt_at = $status === MailQueue::RETRY
			? $now + self::retry_delay(Ut::integer($row['attempts'] ?? null))
			: null;
		$complete = $this->queue->complete(
			Ut::integer($row['queue_id'] ?? null),
			Ut::text($row['lease_token'] ?? null),
			$status,
			$error,
			$error_class,
			$now,
			$next_attempt_at
		);
		$names = [
			MailQueue::SENT => 'sent',
			MailQueue::RETRY => 'retry',
			MailQueue::DEAD => 'dead',
			MailQueue::EXPIRED => 'expired',
			MailQueue::SUPPRESSED => 'suppressed',
		];

		return [
			'queue_id' => Ut::integer($row['queue_id'] ?? null),
			'status' => $complete ? $names[$status] : 'stale',
			'error' => $error,
		];
	}

	/**
	 * @param array<string, mixed> $row
	 */
	private function message(array $row): MailMessage
	{
		$context = $this->string_keyed_map(json_decode(
			Ut::text($row['context_json'] ?? null),
			true,
			512,
			JSON_THROW_ON_ERROR
		));
		$event_data = $context['event_data'] ?? null;
		$event = is_array($event_data)
			? MailEvent::from_array($this->string_keyed_map($event_data))
			: null;
		unset($context['event_data']);

		$headers = Ut::array(json_decode(
			Ut::text($row['headers_json'] ?? null),
			true,
			512,
			JSON_THROW_ON_ERROR
		));
		$recipient_user_id = Ut::integer($row['recipient_user_id'] ?? null);

		return new MailMessage(
			kind: MailKind::from(Ut::text($row['kind'] ?? null)),
			email_to: Ut::text($row['recipient_email'] ?? null),
			name_to: Ut::text($row['recipient_name'] ?? null),
			subject: Ut::text($row['subject'] ?? null),
			body: Ut::text($row['body'] ?? null),
			headers: $headers,
			email_from: Ut::nullable_text($row['sender_email'] ?? null),
			name_from: Ut::nullable_text($row['sender_name'] ?? null),
			recipient_user_id: $recipient_user_id ?: null,
			page_id: Ut::integer($row['page_id'] ?? null),
			object_id: Ut::integer($row['object_id'] ?? null),
			revision_id: Ut::integer($row['revision_id'] ?? null),
			locale: Ut::nullable_text($row['locale'] ?? null),
			dedupe_key: Ut::nullable_text($row['dedupe_hash'] ?? null),
			digest_key: Ut::nullable_text($row['digest_key'] ?? null),
			available_at: $this->timestamp($row['available_at'] ?? null),
			expires_at: $this->timestamp($row['expires_at'] ?? null),
			context: $context,
			event: $event,
		);
	}

	/**
	 * Read a decoded JSON object as a map with named entries.
	 *
	 * @return array<string, mixed>
	 */
	private function string_keyed_map(mixed $value): array
	{
		$map = [];

		foreach (Ut::array($value) as $key => $item)
		{
			if (is_string($key))
			{
				$map[$key] = $item;
			}
		}

		return $map;
	}

	private function timestamp(mixed $value): ?int
	{
		$text = Ut::nullable_text($value);

		if ($text === null)
		{
			return null;
		}

		$timestamp = strtotime($text . ' UTC');

		if ($timestamp === false)
		{
			throw new RuntimeException('The queue holds an invalid timestamp.');
		}

		return $timestamp;
	}
}
