<?php

declare(strict_types=1);

/**
 * Runs a request of the wiki in a process of its own and measures its memory.
 *
 * The memory of a process cannot be measured from the outside: the counters of
 * PHP are the counters of the process itself. A request of the wiki is
 * therefore run in a process of its own, the process writes the numbers of
 * its memory into a file and the test reads them.
 *
 * The measurement of a request has two parts:
 *
 * - The boot: the wiki of the fixture is built. The classes of the wiki are
 *   compiled and declared, the database of the fixture is seeded. The memory
 *   of the boot is the price of every request of the wiki.
 * - The request: the page is rendered (or the handler, or the action). The
 *   memory that the request needs *above* the boot is the price of the
 *   request itself.
 *
 * The peak of the process is the high-water mark of the allocator: it never
 * goes down. The growth (the peak of the request minus the peak of the boot)
 * is therefore the number that says something about the request.
 */
final class MemoryProcess
{
	/**
	 * The directory of the wiki sources.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../..';

	/**
	 * The kinds of request that the harness knows.
	 *
	 * - page: the render of a page of the fixture wiki.
	 * - page_body: the render of a page whose body is big.
	 * - handler: a handler of a page that does not render the body.
	 * - action: an action of the wiki.
	 */
	public const KINDS = ['page', 'page_body', 'handler', 'action', 'machine_page', 'machine_snapshot', 'machine_search', 'machine_sync'];

	/**
	 * The size of the body of the page of the "page_body" kind, in bytes.
	 */
	public const BIG_BODY = 262144;

	/**
	 * The size and number of large documents of the machine requests.
	 */
	public const MACHINE_BODY = 262144;
	public const MACHINE_PAGES = 12;

	/**
	 * Measure a request of the wiki.
	 *
	 * @param string $kind The kind of the request.
	 *
	 * @return array{
	 *     boot_peak_used: int,
	 *     boot_peak_real: int,
	 *     peak_used: int,
	 *     peak_real: int,
	 *     growth_used: int,
	 *     growth_real: int,
	 *     current: int,
	 *     answer: int
	 * }
	 */
	public static function measure(string $kind): array
	{
		if (!in_array($kind, self::KINDS, true))
		{
			throw new RuntimeException('Unknown kind of request: ' . $kind);
		}

		$directory = sys_get_temp_dir() . '/wackowiki-memory-' . getmypid() . '-' . bin2hex(random_bytes(4));

		if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory))
		{
			throw new RuntimeException('Unable to create the directory of the measurement: ' . $directory);
		}

		$script = $directory . '/memory-harness.php';
		$report = $directory . '/memory-report.json';

		file_put_contents($script, self::code($kind));

		$command = [
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			'-d', 'log_errors=0',
			'-d', 'opcache.enable_cli=0',
			$script,
		];

		$descriptors = [
			0	=> ['pipe', 'r'],
			1	=> ['pipe', 'w'],
			2	=> ['pipe', 'w'],
		];

		$process = proc_open($command, $descriptors, $pipes, $directory, array_merge(getenv(), ['WACKO_MEMORY_REPORT' => $report]));

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the measurement.');
		}

		fclose($pipes[0]);

		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);

		fclose($pipes[1]);
		fclose($pipes[2]);

		$status = proc_close($process);

		$measurement = @file_get_contents($report);

		foreach (glob($directory . '/*') ?: [] as $file)
		{
			@unlink($file);
		}

		@rmdir($directory);

		if ($status !== 0 || $measurement === false)
		{
			throw new RuntimeException(
				'The measurement of the request failed (code ' . $status . '): ' . $stdout . $stderr
			);
		}

		$values = json_decode($measurement, true);

		if (!is_array($values))
		{
			throw new RuntimeException('The measurement of the request is not readable: ' . $measurement);
		}

		return $values;
	}

	/**
	 * The code of the measurement.
	 *
	 * @param string $kind The kind of the request.
	 */
	private static function code(string $kind): string
	{
		return "<?php\n\n"
			. 'require ' . var_export(self::SOURCE_DIR . '/tests/unit/support/bootstrap.php', true) . ";\n\n"
			. "final class MemoryHarness\n"
			. "{\n"
			. "\tuse RunsActions;\n"
			. "\tuse RunsHandlers;\n\n"
			. "\tpublic function render(Wacko \$engine, string \$handler): string\n"
			. "\t{\n"
			. "\t\treturn \$this->run_handler(\$engine, \$handler);\n"
			. "\t}\n\n"
			. "\tpublic function run(Wacko \$engine, string \$action, array \$query): string\n"
			. "\t{\n"
			. "\t\treturn \$this->run_action(\$engine, \$action, \$query);\n"
			. "\t}\n"
			. "}\n\n"
			. "/**\n"
			. " * The numbers of the memory of the process.\n"
			. " */\n"
			. "function memory_measurement(): array\n"
			. "{\n"
			. "\treturn [\n"
			. "\t\t'used'\t\t=> memory_get_usage(false),\n"
			. "\t\t'real'\t\t=> memory_get_usage(true),\n"
			. "\t\t'peak_used'\t=> memory_get_peak_usage(false),\n"
			. "\t\t'peak_real'\t=> memory_get_peak_usage(true),\n"
			. "\t];\n"
			. "}\n\n"
			. self::request($kind)
			. "\n";
	}

	/**
	 * The code of the request of the measurement.
	 *
	 * @param string $kind The kind of the request.
	 */
	private static function request(string $kind): string
	{
		$initialize = <<<'PHP'
		$_GET = [];
		$_POST = [];
		$_REQUEST = [];
		$_SERVER['REQUEST_METHOD'] = 'GET';
		$_SERVER['REQUEST_URI'] = '/TestPage';

		$wiki = new TestWiki(CoreTestEngine::class);
		$engine = $wiki->engine;

		$engine->method = 'show';
		$engine->user_lang = 'en';
		$engine->page_lang = 'en';
		$engine->set_language('en', true);

		PHP;

		$boot = $initialize . <<<'PHP'
		// The memory of the boot: the price of every request of the wiki.
		$boot = memory_measurement();

		PHP;

		$body = <<<'PHP'
		// The page of the request is big: the body of the page has the size
		// that the budget of the stage names.
		$paragraph = "Some text with a [[WikiWord]] and a *bold* word and a link to " .
			"[[AnotherPage]] that the formatter has to resolve.\n\n";
		$text = str_repeat($paragraph, (int) ceil((MemoryProcess::BIG_BODY) / strlen($paragraph)));

		$wiki->database->sql_query(
			'UPDATE ' . $wiki->database->table_prefix . 'page SET body = ' . $wiki->database->q($text) .
			", body_r = '' WHERE tag = 'TestPage'"
		);

		unset($text);

		PHP;

		$page = <<<'PHP'
		$row = $engine->get_page('TestPage', 'show');

		$engine->set_page($row);
		$engine->set_menu();
		$engine->set_page_settings();

		$user = $engine->get_user();

		if ($user && isset($engine->page['page_id'])) {
			$engine->watch = $engine->is_watched(
				(int) $user['user_id'],
				(int) $engine->page['page_id']
			);
		}

		$engine->is_watched = (bool) ($engine->watch['watch_id'] ?? false);

		PHP;

		$machine_collection = <<<'PHP'
		$paragraph = "Some text with a [[WikiWord]] and a *bold* word and a link to " .
			"[[AnotherPage]] that the formatter has to resolve.\n\n";
		$text = str_repeat($paragraph, (int) ceil((MemoryProcess::MACHINE_BODY) / strlen($paragraph)));
		$wiki->database->sql_query('DELETE FROM ' . $wiki->database->table_prefix . 'machine_event');

		for ($page_id = 1; $page_id <= MemoryProcess::MACHINE_PAGES; $page_id++)
		{
			$wiki->database->sql_query(
				'UPDATE ' . $wiki->database->table_prefix . 'page SET body = ' . $wiki->database->q($text) .
				", body_r = '' WHERE page_id = " . $page_id
			);
		}

		unset($text);

		PHP;

		$machine_config = <<<'PHP'
		$wiki->database->export_handler = 1;
		$boot = memory_measurement();

		PHP;

		$machine_admin = <<<'PHP'
		$engine->sess->user_profile = $wiki->database->load_single(
			'SELECT * FROM ' . $wiki->database->table_prefix . 'user WHERE user_id = 1'
		);
		$engine->sess->admin_it_is = null;

		PHP;

		$machine_request = <<<'PHP'
		$_REQUEST = $_GET;
		$answer = (new MemoryHarness())->render($engine, 'export.md');
		$response = end($wiki->http->json_responses);
		$answer = (string) ($response['json'] ?? '');

		PHP;

		$request = match ($kind) {
			'page' => $boot . $page . <<<'PHP'
			$answer = (new MemoryHarness())->render($engine, 'show');
			PHP,
			'page_body' => $boot . $body . $page . <<<'PHP'
			$answer = (new MemoryHarness())->render($engine, 'show');
			PHP,
			'handler' => $boot . $page . <<<'PHP'
			$answer = (new MemoryHarness())->render($engine, 'revisions');
			PHP,
			'action' => $boot . <<<'PHP'
			$answer = (new MemoryHarness())->run($engine, 'changes', []);
			PHP,
			'machine_page' => $initialize . $body . $page . $machine_config . <<<'PHP'
			PHP
				. $machine_request,
			'machine_snapshot' => $initialize . $machine_collection . $page . $machine_config . <<<'PHP'
			$_GET = ['snapshot' => 1, 'limit' => 100];
			PHP
				. $machine_request,
			'machine_search' => $initialize . $machine_collection . $page . $machine_config . <<<'PHP'
			$_GET = ['search' => 'Some text', 'scope' => 'all', 'limit' => 100];
			PHP
				. $machine_request,
			'machine_sync' => $initialize . $machine_collection . $page . $machine_admin . $machine_config . <<<'PHP'
			$_GET = ['sync' => 1, 'stream' => '0123456789abcdef0123456789abcdef', 'after' => 0, 'limit' => 100];
			PHP
				. $machine_request,
		};

		return $request . <<<'PHP'

		// The memory of the request.
		$measurement = memory_measurement();

		$report = [
			'boot_peak_used'	=> $boot['peak_used'],
			'boot_peak_real'	=> $boot['peak_real'],
			'peak_used'		=> $measurement['peak_used'],
			'peak_real'		=> $measurement['peak_real'],
			'growth_used'		=> max(0, $measurement['peak_used'] - $boot['peak_used']),
			'growth_real'		=> max(0, $measurement['peak_real'] - $boot['peak_real']),
			'current'			=> $measurement['used'],
			'answer'			=> strlen((string) $answer),
		];

		file_put_contents((string) getenv('WACKO_MEMORY_REPORT'), json_encode($report));
		PHP;
	}
}
