<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The response layer of the tests of the diagnostics panel.
 *
 * The panel of the diagnostics asks the response layer whether the answer
 * may be cached and which method the visitor asked for.
 */
final class DiagTestHttp implements ResponseLayer
{
	public string $method = 'show';

	public bool $cacheable = false;

	public string $ip = '192.0.2.1';

	public function is_cacheable_response(): bool
	{
		return $this->cacheable;
	}

	public function user_agent_language(): string
	{
		return 'en';
	}

	public function request_method(): ?string
	{
		return $this->method;
	}

	public function client_ip(): string
	{
		return $this->ip;
	}

	public function document_end(): string
	{
		return '';
	}

	public function store_cache(): void
	{
	}

	public function finalize_response(): void
	{
	}

	public function is_xml_response(): bool
	{
		return false;
	}
}

/**
 * The configuration of the wiki for the tests of the diagnostics panel.
 *
 * The panel of the diagnostics reads the configuration as an array and as
 * the properties of the configuration, the same way the production does.
 */
final class DiagTestConfig implements DiagnosticsConfiguration
{
	public float $query_time = 0.0;

	/**
	 * @var array<int, array{0: string, 1: float, 2: int, 3: string}>
	 */
	public array $query_log = [];

	/**
	 * @param array<string, mixed> $values The values of the configuration.
	 */
	public function __construct(private array $values = [])
	{
	}

	public function offsetExists(mixed $offset): bool
	{
		return isset($this->values[$offset]);
	}

	public function offsetGet(mixed $offset): mixed
	{
		return $this->values[$offset] ?? null;
	}

	public function offsetSet(mixed $offset, mixed $value): void
	{
		$this->values[$offset] = $value;
	}

	public function offsetUnset(mixed $offset): void
	{
		unset($this->values[$offset]);
	}

	public function diagnostic_query_time(): float
	{
		return $this->query_time;
	}

	public function diagnostic_query_log(): array
	{
		return $this->query_log;
	}

	public function clear_diagnostic_query_log(): void
	{
		$this->query_log = [];
	}
}

/**
 * Unit tests for the panel of the diagnostics.
 *
 * The panel reports the memory of the request. The figures of PHP answer
 * three different questions and the panel must name them, otherwise the
 * high-water mark of the allocator is mistaken for a leak.
 */
final class DiagTest extends UnitTestCase
{
	protected function setUp(): void
	{
		parent::setUp();

		// The mark of the boot belongs to one request: the tests must not
		// see the mark of another test.
		Diag::forget_boot();

		// The panel of the diagnostics reports the environment of the
		// request.
		$_SERVER['SERVER_PORT'] = '443';
	}

	protected function tearDown(): void
	{
		Diag::forget_boot();

		unset($_SERVER['SERVER_PORT']);

		parent::tearDown();
	}

	/**
	 * The configuration of the wiki for the panel.
	 *
	 * @param int $debug The level of the diagnostics.
	 */
	private function config(int $debug = 1): DiagTestConfig
	{
		return new DiagTestConfig([
			'debug'					=> $debug,
			'debug_admin_only'		=> false,
			'debug_sql_threshold'	=> 0,
			'multilanguage'			=> 0,
			'language'				=> 'en',
			'is_sqlite'				=> true,
			'base_url'				=> 'https://example.test/',
			'base_path'				=> '/',
			'cache'					=> 0,
			'cache_sql'				=> 0,
			'rewrite_mode'			=> 0,
			'cookie_path'			=> '/',
			'tls'					=> 0,
			'tls_implicit'			=> 0,
		]);
	}

	/**
	 * The engine of the panel.
	 */
	private function engine(): Wacko
	{
		$database = new fixture_database();
		$http = new unit_test_http();
		$engine = new Wacko($database, $http);
		$engine->set_language('en', true);
		$engine->user_lang = 'en';
		$engine->page_lang = 'en';
		$engine->page = [];

		return $engine;
	}

	/**
	 * The panel of the diagnostics.
	 *
	 * @param int $debug The level of the diagnostics.
	 */
	private function panel(int $debug = 1): string
	{
		$engine = $this->engine();
		$http = new DiagTestHttp();

		ob_start();

		try {
			Diag::full_disclosure($this->config($debug), $http, $engine, (string) getcwd());

			return (string) ob_get_contents();
		}
		finally {
			ob_end_clean();
		}
	}

	/**
	 * The panel names the three figures of the memory.
	 *
	 * The old name "Memory allocated" was the high-water mark of the
	 * allocator of PHP: it does not say what the request holds at the same
	 * time and it is therefore mistaken for a leak.
	 */
	public function test_panel_names_figures_of_memory(): void
	{
		$panel = $this->panel();

		self::assertStringContainsString('Memory reserved (peak):', $panel);
		self::assertStringContainsString('Memory used (peak):', $panel);
		self::assertStringNotContainsString('Memory allocated:', $panel);
	}

	/**
	 * The panel shows the memory of the request above the boot of the wiki.
	 */
	public function test_panel_shows_memory_of_request(): void
	{
		Diag::mark_boot();

		$panel = $this->panel(3);

		self::assertStringContainsString('Memory used by the request:', $panel);
		self::assertStringContainsString('Output buffer size:', $panel);
	}

	/**
	 * The panel does not explain the difference between the figures: the
	 * explanation belongs to the source of the panel, not to the answer of
	 * the wiki.
	 */
	public function test_panel_does_not_explain_high_water_mark(): void
	{
		$panel = $this->panel(3);

		self::assertStringNotContainsString('high-water mark of the allocator', $panel);
	}

	/**
	 * The panel does not invent the memory of the request when the boot of
	 * the wiki was not marked.
	 */
	public function test_panel_does_not_invent_memory_of_request(): void
	{
		$panel = $this->panel(3);

		self::assertStringNotContainsString(
			'Memory used by the request:',
			$panel,
			'The panel shows the memory of the request without knowing the boot of the wiki.'
		);
	}

	/**
	 * The entry point of the wiki marks the boot of the wiki.
	 *
	 * The memory of the request is the memory above the boot: the boot is
	 * the price of every request of the wiki and the request is the price of
	 * this request. The mark belongs to the place where the engine of the
	 * wiki is built.
	 */
	public function test_entry_point_marks_boot(): void
	{
		$source = (string) file_get_contents(dirname(__DIR__, 3) . '/src/index.php');

		self::assertStringContainsString('Diag::mark_boot();', $source);
	}
}
