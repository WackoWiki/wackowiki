<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 3) . '/src/vendor/autoload.php';

/**
 * Shared isolation for the WackoWiki regression tests.
 */
abstract class RegressionTestCase extends TestCase
{
	private array $server_backup = [];
	private array $get_backup = [];
	private array $post_backup = [];
	private array $cookie_backup = [];
	private array $files_backup = [];
	private int $output_buffer_level = 0;

	protected function setUp(): void
	{
		parent::setUp();

		$this->server_backup = $_SERVER;
		$this->get_backup = $_GET;
		$this->post_backup = $_POST;
		$this->cookie_backup = $_COOKIE;
		$this->files_backup = $_FILES;
		$this->output_buffer_level = ob_get_level();

		http_response_code(200);
		header_remove();
	}

	protected function tearDown(): void
	{
		while (ob_get_level() > $this->output_buffer_level)
		{
			@ob_end_clean();
		}

		$_SERVER = $this->server_backup;
		$_GET = $this->get_backup;
		$_POST = $this->post_backup;
		$_COOKIE = $this->cookie_backup;
		$_FILES = $this->files_backup;

		http_response_code(200);
		header_remove();

		parent::tearDown();
	}

	/**
	 * Run a PHP fixture in an isolated process and capture its result.
	 *
	 * @return array{status: int, stdout: string, stderr: string}
	 */
	protected function run_php_fixture(string $fixture, array $environment = []): array
	{
		$descriptors = [
			0 => ['pipe', 'r'],
			1 => ['pipe', 'w'],
			2 => ['pipe', 'w'],
		];
		$process = proc_open(
			[PHP_BINARY, $fixture],
			$descriptors,
			$pipes,
			null,
			array_merge($_ENV, $environment)
		);

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the PHP fixture: ' . $fixture);
		}

		fclose($pipes[0]);
		$stdout = stream_get_contents($pipes[1]);
		$stderr = stream_get_contents($pipes[2]);
		fclose($pipes[1]);
		fclose($pipes[2]);
		$status = proc_close($process);

		return [
			'status' => $status,
			'stdout' => $stdout === false ? '' : $stdout,
			'stderr' => $stderr === false ? '' : $stderr,
		];
	}
}
