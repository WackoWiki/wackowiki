<?php

require_once __DIR__ . '/mailworker.php';

/**
 * The bounded mail-queue command, independent of the web response path.
 */
final class MailQueueApplication
{
	public function __construct(
		private MailWorker $worker,
		private string $owner,
		private int $now,
		private ?MailQueue $queue = null,
		private string $host = '',
		private int $pid = 0,
		private int $default_limit = 50,
		private int $retention_days = 30,
	) {
		if (trim($owner) === '')
		{
			throw new InvalidArgumentException('The worker needs a non-empty owner id.');
		}

		if ($default_limit < 1 || $default_limit > 100 || $retention_days < 1)
		{
			throw new InvalidArgumentException('The worker batch or retention limit is invalid.');
		}
	}

	/**
	 * @param list<string> $arguments Arguments after the script name.
	 * @return array{help: bool, once: bool, limit: int, explicit_limit: bool}
	 */
	public static function options(array $arguments): array
	{
		$options = [
			'help' => false,
			'once' => false,
			'limit' => 50,
			'explicit_limit' => false,
		];

		for ($i = 0; $i < count($arguments); $i++)
		{
			$argument = $arguments[$i];

			if ($argument === '--help' || $argument === '-h')
			{
				$options['help'] = true;
				continue;
			}

			if ($argument === '--once')
			{
				$options['once'] = true;
				continue;
			}

			if ($argument === '--limit')
			{
				$i++;

				if (!array_key_exists($i, $arguments))
				{
					throw new InvalidArgumentException('The --limit option needs a number.');
				}

				$options['limit'] = self::limit($arguments[$i]);
				$options['explicit_limit'] = true;
				continue;
			}

			if (str_starts_with($argument, '--limit='))
			{
				$options['limit'] = self::limit(substr($argument, 8));
				$options['explicit_limit'] = true;
				continue;
			}

			throw new InvalidArgumentException('Unknown option: ' . $argument);
		}

		if (!$options['help'] && !$options['once'])
		{
			throw new InvalidArgumentException('Use --once; the supervised loop belongs to a later stage.');
		}

		return $options;
	}

	public static function usage(): string
	{
		return "Usage: php src/cli/mail-queue.php --once [--limit=50]\n" .
			"  --once       Process one bounded batch and exit.\n" .
			"  --limit=N    Process at most N messages (1..100, default 50).\n" .
			"  --help, -h   Show this help without opening the database.\n";
	}

	/**
	 * @param array{help: bool, once: bool, limit: int, explicit_limit: bool} $options
	 * @return array{
	 *   worker: string,
	 *   processed: int,
	 *   outcomes: list<array{queue_id: int, status: string, error: string|null}>,
	 *   summary: array<string, int>,
	 *   purged: int
	 * }
	 */
	public function run(array $options): array
	{
		if ($options['help'])
		{
			$outcomes = [];
			$purged = 0;
		}
		else
		{
			$limit = $options['explicit_limit'] ? $options['limit'] : $this->default_limit;
			$this->queue?->start_worker($this->owner, $this->host, $this->pid, $this->now);

			try
			{
				$outcomes = $this->worker->run_once($this->owner, $this->now, $limit);
				$purged = $this->queue?->purge_terminal($this->now, $this->retention_days) ?? 0;
			}
			catch (Throwable $error)
			{
				$this->queue?->finish_worker($this->owner, $this->now, ['error' => $error::class]);
				throw $error;
			}
		}

		$summary = array_count_values(array_column($outcomes, 'status'));
		ksort($summary);

		if (!$options['help'])
		{
			$this->queue?->finish_worker($this->owner, $this->now, ['summary' => $summary, 'purged' => $purged]);
		}

		return [
			'worker' => $this->owner,
			'processed' => count($outcomes),
			'outcomes' => $outcomes,
			'summary' => $summary,
			'purged' => $purged,
		];
	}

	private static function limit(string $value): int
	{
		if ($value === '' || !ctype_digit($value) || (int) $value < 1 || (int) $value > 100)
		{
			throw new InvalidArgumentException('The --limit option must be an integer from 1 to 100.');
		}

		return (int) $value;
	}
}
