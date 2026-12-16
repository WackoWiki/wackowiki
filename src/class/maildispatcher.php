<?php

require_once __DIR__ . '/mailqueue.php';

/**
 * Apply the default delivery schedule and durably enqueue a message.
 */
final class MailDispatcher
{
	/** @var callable(): int */
	private $clock;

	public function __construct(
		private MailQueueDatabase $db,
		?callable $clock = null,
		private int $max_age_days = 7,
		private int $digest_interval = 0,
	) {
		if ($max_age_days < 1 || $digest_interval < 0)
		{
			throw new InvalidArgumentException('The queue lifetime or digest interval is invalid.');
		}

		$this->clock = $clock ?? static fn (): int => time();
	}

	/**
	 * @return array<string, mixed> The inserted or deduplicated queue row.
	 */
	public function enqueue(MailMessage $message): array
	{
		$now = ($this->clock)();
		$digest = $message->digest_key !== null && $this->digest_interval > 0;
		$available_at = $message->available_at ?? ($digest
			? (intdiv($now, $this->digest_interval) + 1) * $this->digest_interval
			: $now);
		$expires_at = $message->expires_at ?? $available_at + $message->kind->default_ttl($this->max_age_days);
		$message = $message->with_delivery_times($available_at, $expires_at);
		$queue = new MailQueue($this->db);

		return $queue->enqueue($message, null, $now);
	}
}
