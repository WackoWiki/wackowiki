<?php

require_once __DIR__ . '/mailqueueapplication.php';

/**
 * Supervise bounded worker batches until a stop signal or test limit arrives.
 */
final class MailQueueLoop
{
	/** @var callable(int): void */
	private $sleeper;
	private bool $terminate = false;

	public function __construct(
		private MailQueueApplication $application,
		?callable $sleeper = null,
		private ?int $max_iterations = null,
	) {
		if ($max_iterations !== null && $max_iterations < 1)
		{
			throw new InvalidArgumentException('The loop iteration limit must be positive.');
		}

		$this->sleeper = $sleeper ?? static function (int $seconds): void
		{
			sleep($seconds);
		};
	}

	/**
	 * @param array{help: bool, once: bool, loop: bool, limit: int, explicit_limit: bool, interval: int, explicit_interval: bool} $options
	 * @return array{worker: string, iterations: int, processed: int, outcomes: list<array{queue_id: int, status: string, error: string|null}>, summary: array<string, int>, purged: int, reason: string}
	 */
	public function run(array $options): array
	{
		$handler = function (): void
		{
			$this->terminate = true;
		};
		$signals = function_exists('pcntl_signal');
		$previous_term = $signals ? pcntl_signal_get_handler(SIGTERM) : null;
		$previous_int = $signals ? pcntl_signal_get_handler(SIGINT) : null;

		if ($signals)
		{
			pcntl_async_signals(true);
			pcntl_signal(SIGTERM, $handler);
			pcntl_signal(SIGINT, $handler);
		}

		$iterations = 0;
		$processed = 0;
		$purged = 0;
		$outcomes = [];
		$summary = [];

		try
		{
			while (!$this->terminate && ($this->max_iterations === null || $iterations < $this->max_iterations))
			{
				$result = $this->application->run($options, true);
				$iterations++;
				$processed += $result['processed'];
				$purged += $result['purged'];
				array_push($outcomes, ...$result['outcomes']);

				foreach ($result['summary'] as $status => $count)
				{
					$summary[$status] = ($summary[$status] ?? 0) + $count;
				}

				if ($this->max_iterations !== null && $iterations >= $this->max_iterations)
				{
					break;
				}

				($this->sleeper)($options['interval']);
			}
		}
		finally
		{
			// A loop that leaves early has a stopped heartbeat even when the
			// current batch failed. Every completed batch already released its
			// own lease; no transport is started during shutdown.
			$this->application->stop();

			if ($signals)
			{
				pcntl_signal(SIGTERM, $previous_term);
				pcntl_signal(SIGINT, $previous_int);
			}
		}

		$reason = $this->terminate || $this->max_iterations === null ? 'signal' : 'iteration_limit';
		ksort($summary);

		return [
			'worker' => $this->worker_id(),
			'iterations' => $iterations,
			'processed' => $processed,
			'outcomes' => $outcomes,
			'summary' => $summary,
			'purged' => $purged,
			'reason' => $reason,
		];
	}

	private function worker_id(): string
	{
		return $this->application->owner();
	}
}
