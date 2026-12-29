<?php

declare(strict_types=1);

/**
 * Run the read-only MCP sidecar in a disposable fixture wiki.
 */
final class McpProcess
{
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	public static function prepare(string $site): void
	{
		SettingsProcess::prepare($site);

		foreach (['cli', 'vendor', 'formatter'] as $directory)
		{
			if (!@symlink(self::SOURCE_DIR . '/' . $directory, $site . '/' . $directory))
			{
				throw new RuntimeException('Unable to link the ' . $directory . ' directory of the MCP site.');
			}
		}

		copy(self::SOURCE_DIR . '/config/autoload.conf', $site . '/config/autoload.conf');
		SettingsProcess::configuration($site, ['site_name' => 'MCP Wiki', 'table_prefix' => 'w_']);

		$fixture = new fixture_database();
		$fixture->export_database($site . '/' . SettingsProcess::DATABASE);
		$fixture->close();

		$database = new SQLite3($site . '/' . SettingsProcess::DATABASE);
		$database->enableExceptions(true);
		$database->exec("INSERT INTO w_config (config_name, config_value) VALUES ('site_name', 'MCP Wiki'), ('export_handler', '1')");
		$database->close();
	}

	/**
	 * @param list<string> $arguments
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	public static function command(string $site, array $arguments, string $input = ''): array
	{
		$command = array_merge([
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			'-d', 'log_errors=0',
			'cli/mcp-server.php',
		], $arguments);
		$descriptors = [
			0 => ['pipe', 'r'],
			1 => ['pipe', 'w'],
			2 => ['pipe', 'w'],
		];
		$process = proc_open($command, $descriptors, $pipes, $site, array_merge(getenv(), ['WACKO_MCP_SOURCE' => $site]));

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the MCP sidecar.');
		}

		fwrite($pipes[0], $input);
		fclose($pipes[0]);
		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);
		fclose($pipes[1]);
		fclose($pipes[2]);
		$code = proc_close($process);

		return ['stdout' => $stdout, 'stderr' => $stderr, 'code' => $code];
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	public static function messages(string $stdout): array
	{
		$messages = [];

		foreach (explode("\n", trim($stdout)) as $line)
		{
			if ($line !== '')
			{
				$messages[] = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
			}
		}

		return $messages;
	}
}
