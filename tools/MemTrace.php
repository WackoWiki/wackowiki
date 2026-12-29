<?php

declare(strict_types=1);

namespace WackoWiki\Tools;

/**
 * Memory usage instrumentation of a wiki request.
 *
 * The class writes one JSON line per event into a log file. The log is read
 * by the profiler in tools/bin/mem-profile.php, which turns it into a table
 * of the requests, their memory usage and the places where the memory was
 * allocated.
 *
 * This is a development tool. It is autoloaded through the "autoload-dev"
 * section of composer.json and is therefore not part of a production
 * installation. See tools/README.md for the workflow.
 */
final class MemTrace
{
	/**
	 * The log file that is used when nothing else is configured.
	 */
	public const DEFAULT_LOG = '/tmp/wacko-mem-trace.jsonl';

	/**
	 * The number of the event inside the request.
	 */
	private static int $sequence = 0;

	/**
	 * The identifier of the running request.
	 */
	private static ?string $request_id = null;

	/**
	 * Whether the end of the request is already reported.
	 */
	private static bool $shutdown_registered = false;

	/**
	 * Write one event into the log file.
	 *
	 * @param string $label The place in the code that is measured.
	 * @param string $stage The phase of the request, e.g. "render" or "cache".
	 */
	public static function trace(string $label, string $stage = ''): void
	{
		self::write(self::log_file(), self::event($label, $stage));

		self::register_shutdown_handler();
	}

	/**
	 * Report a request that uses more memory than expected.
	 *
	 * @param string $label The place in the code that is measured.
	 * @param float  $max_mb The expected maximum in megabytes.
	 */
	public static function budget(string $label, float $max_mb): void
	{
		$used = memory_get_usage(false) / 1048576;

		if ($used > $max_mb)
		{
			error_log(sprintf('[MEM-BUDGET] %-22s %.3f MB > %.3f MB  uri=%s',
				$label, $used, $max_mb, $_SERVER['REQUEST_URI'] ?? ''));
		}
	}

	/**
	 * The identifier of the running request.
	 */
	public static function request_id(): string
	{
		if (self::$request_id === null)
		{
			// mod_php sets REQUEST_ID; nginx can pass $request_id via fastcgi_param;
			// FPM alone does not -> generate one.
			$id = $_SERVER['REQUEST_ID'] ?? '';

			if ($id === '')
			{
				$id = sprintf('%d-%s', getmypid(), bin2hex(random_bytes(4)));
			}

			self::$request_id = $id;
		}

		return self::$request_id;
	}

	/**
	 * The file the events are written to.
	 *
	 * The constant WACKO_MEM_TRACE_LOG wins over the environment variable of
	 * the same name, which wins over the default file.
	 */
	public static function log_file(): string
	{
		if (defined('WACKO_MEM_TRACE_LOG'))
		{
			return WACKO_MEM_TRACE_LOG;
		}

		$log = getenv('WACKO_MEM_TRACE_LOG');

		return ($log !== false && $log !== '')? $log : self::DEFAULT_LOG;
	}

	/**
	 * One event of the request.
	 *
	 * @return array<string, mixed>
	 */
	private static function event(string $label, string $stage): array
	{
		return [
			'req'   => self::request_id(),
			'pid'   => getmypid(),
			'seq'   => ++self::$sequence,
			'ts'    => microtime(true),
			'uri'   => $_SERVER['REQUEST_URI'] ?? '',
			'label' => $label,
			'stage' => $stage,
			'used'  => memory_get_usage(false),
			'real'  => memory_get_usage(true),
			'peak'  => memory_get_peak_usage(false),
			'buf'   => (int) ob_get_length(),
		];
	}

	/**
	 * Write one event into the log file.
	 *
	 * @param string               $file  The file the event is written to.
	 * @param array<string, mixed> $event
	 */
	private static function write(string $file, array $event): void
	{
		@file_put_contents($file, json_encode($event) . "\n", FILE_APPEND | LOCK_EX);
	}

	/**
	 * Report the end of the request.
	 *
	 * The handler is registered with the first event, so that a request
	 * without any measurement does not leave a log file behind. It writes
	 * into the file of the request, even when the configuration changed in
	 * the meantime.
	 */
	private static function register_shutdown_handler(): void
	{
		if (self::$shutdown_registered)
		{
			return;
		}

		self::$shutdown_registered = true;

		$file = self::log_file();

		register_shutdown_function(static function () use ($file): void {
			self::write($file, self::event('shutdown: end of request', 'shutdown'));
		});
	}
}
