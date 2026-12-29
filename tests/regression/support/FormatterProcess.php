<?php

declare(strict_types=1);

/**
 * Runs the formatters of the wiki in a process of their own.
 *
 * The directory of the formatters is a constant of the wiki: a test that
 * needs a formatter of its own (a customized formatter for example) can
 * only change it before the bootstrap of the wiki is loaded. Such a test
 * therefore runs in a process of its own.
 */
final class FormatterProcess
{
	/**
	 * The directory of the wiki sources.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../..';

	/**
	 * Format a text with a formatter of the given directory.
	 *
	 * @param string $formatter The name of the formatter, without the path.
	 * @param string $text      The text that the formatter formats.
	 * @param string $directory The directory that holds the formatters.
	 * @return array{stdout: string, stderr: string, code: int}
	 */
	public static function format(
		string $formatter,
		string $text,
		string $directory,
		?string $cache = null
	): array {
		$cache ??= $directory . '/template-cache';

		if (!is_dir($cache) && !mkdir($cache, 0700, true) && !is_dir($cache))
		{
			throw new RuntimeException('Unable to create the cache of the templates: ' . $cache);
		}

		$script = $directory . '/formatter-harness.php';

		file_put_contents($script, self::harness());

		$command = [
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			'-d', 'log_errors=0',
			$script,
			$formatter,
			$text,
		];

		$descriptors = [
			0	=> ['pipe', 'r'],
			1	=> ['pipe', 'w'],
			2	=> ['pipe', 'w'],
		];

		$process = proc_open($command, $descriptors, $pipes, $directory);

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the formatters of the wiki.');
		}

		fclose($pipes[0]);

		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);

		fclose($pipes[1]);
		fclose($pipes[2]);

		$status = proc_close($process);

		@unlink($script);

		return [
			'stdout'	=> $stdout,
			'stderr'	=> $stderr,
			'code'		=> $status,
		];
	}

	/**
	 * The script that formats the text.
	 *
	 * The constants of the wiki are defined before the bootstrap is loaded:
	 * the bootstrap keeps the values that are already defined.
	 */
	private static function harness(): string
	{
		return "<?php\n\n"
			. 'define(\'FORMATTER_DIR\', __DIR__);' . "\n"
			. 'define(\'CACHE_TEMPLATE_DIR\', __DIR__ . \'/template-cache\');' . "\n"
			. 'require ' . var_export(self::SOURCE_DIR . '/tests/bootstrap.php', true) . ";\n\n"
			. "final class formatter_process_database\n"
			. "{\n"
			. "\tpublic string \$table_prefix = 'w_';\n"
			. "\tpublic bool \$multilanguage = false;\n"
			. "\tpublic bool \$typografica = false;\n"
			. "}\n\n"
			. "final class formatter_process_http\n"
			. "{\n"
			. "\tpublic object \$sess;\n"
			. "\tpublic function __construct() { \$this->sess = new class { public array \$show_comments = []; }; }\n"
			. "\tpublic function available_languages(bool \$subset = true): array { return ['en' => 'en']; }\n"
			. "}\n\n"
			. "\$database = new formatter_process_database();\n"
			. "\$http = new formatter_process_http();\n"
			. "\$engine = new Wacko(\$database, \$http);\n"
			. "\$engine->resource = ['FormatterNotFound' => 'Formatter not found'];\n"
			. "\$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];\n"
			. "\$engine->method = 'show';\n\n"
			. 'echo $engine->format($argv[2], $argv[1]);' . "\n";
	}
}
