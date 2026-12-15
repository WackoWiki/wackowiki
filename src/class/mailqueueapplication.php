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
	) {
		if (trim($owner) === '')
		{
			throw new InvalidArgumentException('The worker needs a non-empty owner id.');
		}
	}

	/**
	 * @param list<string> $arguments Arguments after the script name.
	 * @return array{help: bool, once: bool, limit: int}
	 */
	public static function options(array $arguments): array
	{
		$options = [
			'help' => false,
			'once' => false,
			'limit' => 50,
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
				continue;
			}

			if (str_starts_with($argument, '--limit='))
			{
				$options['limit'] = self::limit(substr($argument, 8));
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
	 * @param array{help: bool, once: bool, limit: int} $options
	 * @return array{
	 *   worker: string,
	 *   processed: int,
	 *   outcomes: list<array{queue_id: int, status: string, error: string|null}>,
	 *   summary: array<string, int>
	 * }
	 */
	public function run(array $options): array
	{
		$outcomes = $options['help']
			? []
			: $this->worker->run_once($this->owner, $this->now, $options['limit']);
		$summary = array_count_values(array_column($outcomes, 'status'));
		ksort($summary);

		return [
			'worker' => $this->owner,
			'processed' => count($outcomes),
			'outcomes' => $outcomes,
			'summary' => $summary,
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
