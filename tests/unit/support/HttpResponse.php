<?php

declare(strict_types=1);

/**
 * The doubles of the response layer.
 *
 * The class Http writes its headers with header(), a function that the
 * command line interface of PHP throws away, and it reads its settings from
 * the object of the configuration of the wiki. The doubles below record the
 * headers and the status of the response and they hold the keys of the
 * configuration that the response layer reads.
 */

/**
 * The configuration of the wiki, as far as the response layer sees it.
 */
final class HttpResponseDatabase
{
	public string $cookie_prefix = 'test_';
	public bool $tls = false;
	public bool $tls_implicit = false;
	public string $base_url = 'https://example.test/';
	public ?string $open_url = null;
	public string $reverse_proxy_addresses = '';
	public string $reverse_proxy_header = 'X-Forwarded-For';
	public int $cache_ttl = 600;
	public bool $cache = true;
	public string $language = 'en';
	public bool $multilanguage = false;
	public string $allowed_languages = '';
	public string $table_prefix = 'w_';
	public int $session_store = 1;
	public string $system_seed_hash = 'the-seed-of-the-test';
	public bool $allow_persistent_cookie = false;
	public int $session_length = 0;
	public string $cookie_path = '/';
	public int $csp = 1;
	public int $permissions_policy = 1;
	public int $referrer_policy = 7;
	public bool $enable_security_headers = true;
	public string $csp_nonce = '';
	public bool $rewrite_mode = true;

	/**
	 * The queries that the response layer sent to the database.
	 *
	 * @var list<string>
	 */
	public array $queries = [];

	/**
	 * The rows that the database returns for a query.
	 *
	 * @var list<array<string, mixed>>
	 */
	public array $rows = [];

	public function rebase_url(): void
	{
	}

	public function load_all(string $query): array
	{
		$this->queries[] = $query;

		return $this->rows;
	}

	public function q($value): string
	{
		return "'" . str_replace("'", "''", (string) $value) . "'";
	}

	public function sql_query(string $query): void
	{
		$this->queries[] = $query;
	}

	public function sql_query_nonfatal(string $query): bool
	{
		$this->queries[] = $query;

		return true;
	}

	/**
	 * The time of the database.
	 *
	 * The value is fixed, a test must not depend on the clock.
	 */
	public function utc_dt(): string
	{
		return '2026-01-01 00:00:00';
	}
}

/**
 * The session of the visitor, as far as the response layer sees it.
 *
 * The class Session of the wiki is an ArrayObject, the list of the
 * languages of the wiki is kept in it and not in a property of the class.
 */
final class HttpResponseSession extends ArrayObject
{
	public ?array $user_profile = null;

	public string $cf_cache_limiter = 'none';

	public bool $closed = false;

	/**
	 * The messages that are kept for the next request.
	 *
	 * @var array<string, mixed>
	 */
	public array $flash = [];

	public function __construct()
	{
		parent::__construct([], parent::ARRAY_AS_PROPS);
	}

	public function write_close(): void
	{
		$this->closed = true;
	}

	public function set_flash(string $key, mixed $value): void
	{
		$this->flash[$key] = $value;
	}
}

/**
 * The response layer ended the request.
 *
 * The class Http ends the request with die(), a test cannot let that happen
 * in the process of the test suite.
 */
final class HttpTermination extends RuntimeException
{
}

/**
 * The response layer, with the headers and the status of the response.
 */
final class RecordingHttp extends Http
{
	/**
	 * The last response layer that was built.
	 *
	 * The constructor of the class Http can end the request, the object is
	 * then already there and the test can look at it.
	 */
	public static ?RecordingHttp $last = null;

	/**
	 * The headers of the response, by their name.
	 *
	 * @var array<string, string>
	 */
	public array $headers = [];

	/**
	 * The headers of the response, as the lines that the SAPI keeps.
	 *
	 * @var list<string>
	 */
	public array $header_lines = [];

	/**
	 * The status codes that the response layer set, in the order of the
	 * calls.
	 *
	 * @var list<int>
	 */
	public array $status_codes = [];

	public int $status = 200;

	public string $reason = '';

	/**
	 * Did the response layer end the request?
	 */
	public bool $terminated = false;

	public function terminate(): void
	{
		$this->terminated = true;

		throw new HttpTermination();
	}

	public function __construct(&$db)
	{
		self::$last = $this;

		parent::__construct($db);
	}

	protected function ww_set_response_header(string $name, string $value): void
	{
		$this->headers[$name] = $value;
		$this->set_header_line($name . ': ' . $value, $name);
	}

	protected function ww_add_response_header(string $header, bool $replace = true): void
	{
		$name = strstr($header, ':', true);

		if ($name !== false)
		{
			$this->headers[$name] = trim(substr($header, strlen($name) + 1));
		}

		if ($replace && $name !== false)
		{
			$this->set_header_line($header, $name);

			return;
		}

		$this->header_lines[] = $header;
	}

	protected function ww_response_headers(): array
	{
		return $this->header_lines;
	}

	protected function ww_remove_response_headers(): void
	{
		$this->headers = [];
		$this->header_lines = [];
	}

	protected function ww_set_response_status(int $code, string $reason): void
	{
		$this->status_codes[] = $code;
		$this->status = $code;
		$this->reason = $reason;
	}

	protected function ww_response_code(): int
	{
		return $this->status;
	}

	/**
	 * Put a header line into the list, a header of the same name is
	 * replaced.
	 */
	private function set_header_line(string $line, string $name): void
	{
		$kept = [];

		foreach ($this->header_lines as $existing)
		{
			$existing_name = strstr($existing, ':', true);

			if ($existing_name !== false && strcasecmp($existing_name, $name) === 0)
			{
				continue;
			}

			$kept[] = $existing;
		}

		$kept[] = $line;
		$this->header_lines = $kept;
	}
}
