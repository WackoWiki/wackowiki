<?php

declare(strict_types=1);

use WackoWiki\Tools\MemTrace;

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the memory instrumentation.
 *
 * The instrumentation is a development tool: it measures the memory usage of
 * the running request and writes it into a log file. The profiler in
 * tools/bin/mem-profile.php reads that file, so both sides have to agree
 * about the format of an event.
 */
final class MemTraceTest extends UnitTestCase
{
	private string $log_file = '';

	protected function setUp(): void
	{
		parent::setUp();

		$this->log_file = $this->temporary_directory('mem-trace') . '/trace.jsonl';

		putenv('WACKO_MEM_TRACE_LOG=' . $this->log_file);

		$this->reset();
	}

	protected function tearDown(): void
	{
		putenv('WACKO_MEM_TRACE_LOG');

		parent::tearDown();
	}

	public function test_default_log_file_is_used_when_nothing_is_configured(): void
	{
		putenv('WACKO_MEM_TRACE_LOG');

		self::assertSame('/tmp/wacko-mem-trace.jsonl', MemTrace::log_file());
	}

	public function test_environment_variable_selects_log_file(): void
	{
		putenv('WACKO_MEM_TRACE_LOG=/tmp/other.jsonl');

		self::assertSame('/tmp/other.jsonl', MemTrace::log_file());
	}

	public function test_an_empty_environment_variable_keeps_default(): void
	{
		putenv('WACKO_MEM_TRACE_LOG=');

		self::assertSame('/tmp/wacko-mem-trace.jsonl', MemTrace::log_file());
	}

	public function test_an_event_holds_memory_usage_of_request(): void
	{
		$_SERVER['REQUEST_URI'] = '/SomePage';

		MemTrace::trace('edit: before body', 'render');

		$event = $this->last_event();

		self::assertSame('edit: before body', $event['label']);
		self::assertSame('render', $event['stage']);
		self::assertSame('/SomePage', $event['uri']);
		self::assertSame(getmypid(), $event['pid']);
		self::assertGreaterThan(0, $event['used']);
		self::assertGreaterThan(0, $event['real']);
		self::assertGreaterThan(0, $event['peak']);
		self::assertIsInt($event['buf']);
		self::assertEqualsWithDelta(microtime(true), $event['ts'], 5.0);
	}

	public function test_events_of_a_request_share_their_identifier(): void
	{
		MemTrace::trace('first');
		MemTrace::trace('second');

		$events = $this->events();

		self::assertCount(2, $events);
		self::assertSame($events[0]['req'], $events[1]['req']);
		self::assertNotSame('', $events[0]['req']);
	}

	public function test_sequence_counts_events_of_request(): void
	{
		MemTrace::trace('first');
		MemTrace::trace('second');

		$events = $this->events();

		self::assertSame($events[0]['seq'] + 1, $events[1]['seq']);
	}

	public function test_every_event_is_one_line_of_json(): void
	{
		MemTrace::trace('first');
		MemTrace::trace('second');

		$lines = file($this->log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];

		self::assertCount(2, $lines);

		foreach ($lines as $line)
		{
			self::assertIsArray(json_decode($line, true));
		}
	}

	public function test_budget_is_reported_when_request_uses_too_much_memory(): void
	{
		$output = $this->budget(0.000001);

		self::assertStringContainsString('[MEM-BUDGET]', $output);
		self::assertStringContainsString('edit: before body', $output);
	}

	public function test_budget_is_not_reported_when_request_stays_below(): void
	{
		self::assertSame('', $this->budget(1024.0));
	}

	public function test_profiler_reads_log_file(): void
	{
		$_SERVER['REQUEST_URI'] = '/SomePage';

		MemTrace::trace('edit: before body', 'render');
		MemTrace::trace('edit: after body', 'render');

		$output = $this->profile();

		self::assertStringContainsString('=== by kind ===', $output);
		self::assertStringContainsString('=== top single allocations ===', $output);
		self::assertStringContainsString('edit: after body', $output);
		self::assertStringContainsString('/SomePage', $output);
	}

	public function test_profiler_reports_a_missing_log_file(): void
	{
		$output = $this->profile('/does/not/exist.jsonl');

		self::assertStringContainsString('no such log file', $output);
	}

	/**
	 * The events of the log file.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function events(): array
	{
		$events = [];

		foreach (file($this->log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line)
		{
			$events[] = json_decode($line, true);
		}

		return $events;
	}

	/**
	 * The last event of the log file.
	 *
	 * @return array<string, mixed>
	 */
	private function last_event(): array
	{
		$events = $this->events();

		return $events[count($events) - 1];
	}

	/**
	 * Run the profiler on the log file of the test.
	 */
	private function profile(string $file = ''): string
	{
		$command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(dirname(__DIR__, 3) . '/tools/bin/mem-profile.php');

		if ($file !== '')
		{
			$command .= ' ' . escapeshellarg($file);
		}
		else
		{
			$command .= ' ' . escapeshellarg($this->log_file);
		}

		return (string) shell_exec($command . ' 2>&1');
	}

	/**
	 * Report a budget in a separate process and return its output.
	 *
	 * The report of a budget goes to the error log of the process, so it can
	 * only be read from the outside.
	 */
	private function budget(float $max_mb): string
	{
		$script = 'ini_set("error_log", "php://stderr");'
			. 'require ' . var_export(dirname(__DIR__, 3) . '/src/vendor/autoload.php', true) . ';'
			. ' \WackoWiki\Tools\MemTrace::budget("edit: before body", ' . $max_mb . ');';

		return (string) shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($script) . ' 2>&1');
	}

	/**
	 * Forget the state of the instrumentation.
	 */
	private function reset(): void
	{
		$reflection = new ReflectionClass(MemTrace::class);

		$values = ['sequence' => 0, 'request_id' => null, 'shutdown_registered' => false];

		foreach ($values as $name => $value)
		{
			$property = $reflection->getProperty($name);
			$property->setValue(null, $value);
		}
	}
}
