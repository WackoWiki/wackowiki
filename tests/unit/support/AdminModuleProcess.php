<?php

declare(strict_types=1);

/**
 * Runs a module of the administration panel in a process of its own.
 *
 * Some modules of the panel end the request with exit(): the export of the
 * log writes its answer and stops the request. A test can only look at the
 * result of that, so these modules run in a process of its own.
 */
final class AdminModuleProcess
{
	/**
	 * The name of the script that runs the module.
	 */
	private const HARNESS = __DIR__ . '/admin-module-harness.php';

	/**
	 * Run a module of the administration panel in a process of its own.
	 *
	 * @param string               $mode The name of the module.
	 * @param array<string, mixed> $get  The parameters of the query.
	 * @param array<string, mixed> $post The parameters of the form.
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	public static function run(string $mode, array $get = [], array $post = []): array
	{
		$command = [
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			'-d', 'log_errors=0',
			self::HARNESS,
		];

		$environment = array_merge(getenv(), [
			'WACKO_TEST_ADMIN_MODULE'	=> $mode,
			'WACKO_TEST_ADMIN_GET'		=> json_encode($get),
			'WACKO_TEST_ADMIN_POST'	=> json_encode($post),
		]);

		$descriptors = [
			0	=> ['pipe', 'r'],
			1	=> ['pipe', 'w'],
			2	=> ['pipe', 'w'],
		];

		$process = proc_open($command, $descriptors, $pipes, dirname(__DIR__, 3), $environment);

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the module of the panel: ' . $mode);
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
}
