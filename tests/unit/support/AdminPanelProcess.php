<?php

declare(strict_types=1);

/**
 * Runs the panel of the administration in a process of its own.
 *
 * The panel of the administration ends the request with exit(): a test can
 * only look at the result of that, so the panel runs in a process of its own.
 */
final class AdminPanelProcess
{
	/**
	 * The name of the script that runs the panel.
	 */
	private const HARNESS = __DIR__ . '/admin-panel-harness.php';

	/**
	 * Run the panel of the administration in a process of its own.
	 *
	 * @param int      $scheme       The colour scheme of the wiki (0 = automatic,
	 *                               1 = light, 2 = dark).
	 * @param int|null $user_scheme  The colour scheme of the administrator
	 *                               (null when the administrator has none).
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	public static function run(int $scheme = 0, ?int $user_scheme = null): array
	{
		$command = [
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			'-d', 'log_errors=0',
			self::HARNESS,
		];

		$environment = array_merge(getenv(), [
			'WACKO_TEST_ADMIN_SCHEME'		=> (string) $scheme,
			'WACKO_TEST_ADMIN_USER_SCHEME'	=> $user_scheme === null ? 'none' : (string) $user_scheme,
		]);

		$descriptors = [
			0	=> ['pipe', 'r'],
			1	=> ['pipe', 'w'],
			2	=> ['pipe', 'w'],
		];

		$process = proc_open($command, $descriptors, $pipes, dirname(__DIR__, 3), $environment);

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the panel of the administration.');
		}

		fclose($pipes[0]);

		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);

		fclose($pipes[1]);
		fclose($pipes[2]);

		$code = proc_close($process);

		return [
			'stdout'	=> $stdout,
			'stderr'	=> $stderr,
			'code'		=> $code,
		];
	}

	/**
	 * The colour scheme that the panel of the administration declares.
	 *
	 * @param int      $scheme       The colour scheme of the wiki.
	 * @param int|null $user_scheme  The colour scheme of the administrator.
	 *
	 * @return string The mode: 'auto', 'light' or 'dark'.
	 */
	public static function scheme_of(int $scheme = 0, ?int $user_scheme = null): string
	{
		$answer = self::run($scheme, $user_scheme);

		if (preg_match('/<html[^>]*\sdata-theme="([^"]*)"/', $answer['stdout'], $match) !== 1) {
			throw new RuntimeException(
				'The panel of the administration declares no colour scheme: ' . $answer['stderr']
			);
		}

		return $match[1];
	}
}
