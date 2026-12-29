<?php

declare(strict_types=1);

/**
 * A PostgreSQL settings and query double for the administration tests.
 *
 * The fixture supplies the ordinary configuration and helper methods. Catalog
 * queries never fall through to its SQLite connection: the test registers the
 * answer of every PostgreSQL query that matters and can inspect every SQL
 * statement that the module writes. No live database is involved.
 */
final class AdminPostgresDatabase implements ArrayAccess
{
	public string $table_prefix = 'w_';
	public int $affected_rows = 0;
	public float $query_time = 0.0;

	/** @var list<array{string, float, int, string}> */
	public array $query_log = [];

	/** @var list<string> */
	public array $reads = [];

	/** @var list<string> */
	public array $writes = [];

	private fixture_database $fixture;

	/**
	 * @var list<array{pattern: string, rows: list<array<string, mixed>>, once: bool}>
	 */
	private array $responses = [];

	/**
	 * @param array<string, mixed> $config The connection and wiki settings.
	 */
	public function __construct(array $config = [])
	{
		$this->fixture = new fixture_database(array_merge([
			'db_driver'		=> 'pgsql',
			'db_vendor'		=> 'postgresql',
			'db_engine'		=> 'PostgreSQL',
			'is_sqlite'		=> false,
			'db_host'		=> 'postgres.test',
			'db_port'		=> 5432,
			'db_name'		=> 'wacko_test',
			'db_user'		=> 'wacko',
			'db_password'	=> 'secret-password',
		], $config));
		$this->respond('/SELECT current_schema\(\) AS schema_name/', [[
			'schema_name' => 'public',
		]]);
		$this->respond('/FROM pg_collation/', [[
			'valid' => true,
		]]);
	}

	/**
	 * Register a catalog answer. The pattern is a regular expression.
	 *
	 * @param list<array<string, mixed>> $rows The rows to return.
	 */
	public function respond(string $pattern, array $rows, bool $once = false): void
	{
		$this->responses[] = [
			'pattern'	=> $pattern,
			'rows'		=> $rows,
			'once'		=> $once,
		];
	}

	public function load_all(string $query, bool $docache = false): array
	{
		$this->reads[] = $query;

		foreach ($this->responses as $key => $response)
		{
			if (preg_match($response['pattern'], $query))
			{
				if ($response['once'])
				{
					unset($this->responses[$key]);
				}

				return $response['rows'];
			}
		}

		return [];
	}

	public function load_single(string $query, bool $docache = false): ?array
	{
		$rows = $this->load_all($query, $docache);

		return $rows[0] ?? null;
	}

	public function sql_query(string $query, int $debug = 0): bool
	{
		$this->writes[] = $query;
		$this->affected_rows = 1;

		return true;
	}

	public function invalidate_sql_cache(): void
	{
	}

	public function q(mixed $value): string
	{
		return $this->fixture->q($value);
	}

	public function get_string(string $key, string $default = ''): string
	{
		return $this->fixture->get_string($key, $default);
	}

	public function get_int(string $key, int $default = 0): int
	{
		return $this->fixture->get_int($key, $default);
	}

	public function collate(): string
	{
		return '"C"';
	}

	public function binary(): string
	{
		return 'BYTEA';
	}

	public function limit(): string
	{
		return 'LIMIT 1';
	}

	public function utc_dt(): string
	{
		return "(CURRENT_TIMESTAMP AT TIME ZONE 'UTC')";
	}

	/**
	 * Build an engine whose database reference belongs to this double.
	 *
	 * Replacing the db property of an engine that was built with the typed
	 * fixture would also replace that fixture through the reference. A fresh
	 * engine keeps the two request contexts separate.
	 */
	public function make_engine(): Wacko
	{
		$http = new unit_test_http();
		$engine = new Wacko($this, $http);
		$engine->method = 'show';
		$engine->user_lang = 'en';
		$engine->page_lang = 'en';
		$this->ap_mode = 1;

		$directory = dirname(__DIR__, 3) . '/src';
		$current = getcwd();

		if ($current === false)
		{
			throw new RuntimeException('Unable to read the working directory.');
		}

		chdir($directory);

		try {
			$engine->set_language('en', true);
		}
		finally {
			chdir($current);
		}

		return $engine;
	}

	public function close(): void
	{
		$this->fixture->close();
	}

	public function __get(string $name): mixed
	{
		return $this->fixture->{$name};
	}

	public function __set(string $name, mixed $value): void
	{
		$this->fixture->{$name} = $value;
	}

	public function __isset(string $name): bool
	{
		return isset($this->fixture->{$name});
	}

	/**
	 * Delegate a configuration helper that has no SQL behavior of its own.
	 */
	public function __call(string $name, array $arguments): mixed
	{
		return $this->fixture->{$name}(...$arguments);
	}

	public function offsetExists(mixed $offset): bool
	{
		return isset($this->fixture[$offset]);
	}

	public function offsetGet(mixed $offset): mixed
	{
		return $this->fixture[$offset];
	}

	public function offsetSet(mixed $offset, mixed $value): void
	{
		$this->fixture[$offset] = $value;
	}

	public function offsetUnset(mixed $offset): void
	{
		unset($this->fixture[$offset]);
	}
}
