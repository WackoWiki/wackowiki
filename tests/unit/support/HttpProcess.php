<?php

declare(strict_types=1);

/**
 * Runs the response layer in a process of its own.
 *
 * Some paths of the response layer end the request: a redirect ends it, a
 * status code that the wiki does not know ends it. A test can only look at
 * the result of that, so these paths run in a process of its own.
 */
final class HttpProcess
{
	/**
	 * The directory of the wiki sources.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../..';

	/**
	 * Run a snippet of code in a process of its own.
	 *
	 * The bootstrap of the tests and the doubles of the response layer are
	 * loaded before the code runs, the class Http is available.
	 *
	 * @param string $code The code to run.
	 * @param array<string, string> $environment The environment of the process.
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	public static function run(string $code, array $environment = []): array
	{
		$directory = sys_get_temp_dir() . '/wackowiki-http-' . getmypid() . '-' . bin2hex(random_bytes(4));

		if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory))
		{
			throw new RuntimeException('Unable to create the directory of the response layer: ' . $directory);
		}

		$script = $directory . '/http-harness.php';

		file_put_contents($script, self::harness($code));

		$command = [
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			'-d', 'log_errors=0',
			$script,
		];

		$descriptors = [
			0	=> ['pipe', 'r'],
			1	=> ['pipe', 'w'],
			2	=> ['pipe', 'w'],
		];

		$process = proc_open($command, $descriptors, $pipes, $directory, array_merge(getenv(), $environment));

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the response layer.');
		}

		fclose($pipes[0]);

		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);

		fclose($pipes[1]);
		fclose($pipes[2]);

		$status = proc_close($process);

		foreach (glob($directory . '/*') ?: [] as $file)
		{
			@unlink($file);
		}

		@rmdir($directory);

		return [
			'stdout'	=> $stdout,
			'stderr'	=> $stderr,
			'code'		=> $status,
		];
	}

	/**
	 * The script that runs the code.
	 */
	private static function harness(string $code): string
	{
		return "<?php\n\n"
			. 'require ' . var_export(self::SOURCE_DIR . '/tests/bootstrap.php', true) . ";\n"
			. 'require ' . var_export(__DIR__ . '/HttpResponse.php', true) . ";\n\n"
			. "\$_SERVER['REQUEST_URI'] = '/Page';\n"
			. "\$_SERVER['REQUEST_METHOD'] = 'GET';\n"
			. "\$_SERVER['SERVER_PORT'] = '80';\n"
			. "\$_SERVER['SERVER_NAME'] = 'example.test';\n"
			. "\$_SERVER['REMOTE_ADDR'] = '192.0.2.1';\n\n"
			. $code . "\n";
	}
}
