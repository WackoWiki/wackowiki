<?php

declare(strict_types=1);

/**
 * Runs the action of the feed with the stub of the library of the feeds.
 *
 * The action tells the library of the feeds where its cache lives. The
 * library writes the cache only when the address of the feed has a scheme:
 * the tests of the suite read a file of the local disk, the cache stays
 * empty and the directory cannot be seen in the answer of the action.
 *
 * The stub of the library has the name of the library itself, so the action
 * runs in a process of its own: the process that runs the tests has already
 * loaded the real library.
 */
final class FeedProcess
{
	/**
	 * The name of the script that runs the action.
	 */
	private const HARNESS = __DIR__ . '/feed-harness.php';

	/**
	 * Run the action of the feed and return the calls that it made to the
	 * library of the feeds.
	 *
	 * @param array<string, mixed> $params The parameters of the action.
	 * @return array<string, array<int, array<int, mixed>>> The calls of the action.
	 */
	public static function calls(array $params = []): array
	{
		$command = [
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			'-d', 'log_errors=0',
			self::HARNESS,
		];

		$environment = array_merge(getenv(), [
			'WACKO_TEST_FEED_CACHE'	=> CACHE_FEED_DIR,
			'WACKO_TEST_PARAMS'		=> json_encode($params),
		]);

		$descriptors = [
			0	=> ['pipe', 'r'],
			1	=> ['pipe', 'w'],
			2	=> ['pipe', 'w'],
		];

		$process = proc_open($command, $descriptors, $pipes, dirname(__DIR__, 3), $environment);

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the action of the feed.');
		}

		fclose($pipes[0]);

		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);

		fclose($pipes[1]);
		fclose($pipes[2]);

		$code = proc_close($process);

		if ($code !== 0)
		{
			throw new RuntimeException('The action of the feed failed: ' . $stderr);
		}

		$calls = json_decode($stdout, true);

		return is_array($calls) ? $calls : [];
	}
}
