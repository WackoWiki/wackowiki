<?php

if (!defined('IN_WACKO'))
{
	exit;
}

require_once __DIR__ . '/mailqueuedatabase.php';

/**
 * The data layer of the wiki.
 *
 * The layer needs the configuration of the wiki: the class that extends it
 * (the class of the settings) hands the configuration over with the magic
 * accessors of its own, the configuration keys are the properties of this
 * class.
 *
 * @property string	$db_driver		The driver of the database: mysqli, mysql_pdo, sqlite, sqlite_pdo, pgsql.
 * @property int		$sql_mode		The SQL mode of the server: 0 (the mode of the server), 1 (lax), 2 (strict).
 * @property string	$db_vendor		The vendor of the database: mysql, mariadb, sqlite, postgresql.
 * @property string	$db_collation	The collation of the database.
 * @property bool	$is_sqlite		The database is a SQLite database.
 * @property int		$debug			The level of the diagnostics of the wiki.
 * @property bool	$cache_sql		The queries of the wiki are cached.
 * @property int		$cache_sql_ttl	The lifetime of a cached query in seconds.
 * @property string	$db_host		The host of the database.
 * @property string	$db_user		The user of the database.
 * @property string	$db_password	The password of the user of the database.
 * @property string	$db_sslmode		The TLS mode of PostgreSQL, empty for the default of libpq.
 * @property string	$db_name		The name of the database (the file of the database of SQLite).
 * @property int		$db_port		The port of the database.
 * @property string	$db_charset		The character set of the database.
 * @property string	$table_prefix	The prefix of the tables of the database.
 */
abstract class Dbal implements MailQueueDatabase // need to be extended by Settings to be usable
{
	const SQL_DATE_FORMAT = 'Y-m-d H:i:s';
	const SQL_DATE_NULL = '0000-00-00 00:00:00';

	/**
	 * The configuration of the wiki.
	 *
	 * The keys of the configuration are the properties of the class, the
	 * magic accessor hands them over.
	 *
	 * @var array<string, mixed>
	 */
	protected array $config = [];

	/**
	 * The driver of the database.
	 */
	private ?DbInterface $db = null;

	/**
	 * The file of the cache of the query that is running.
	 */
	private string $sqlfile = '';

	/**
	 * The time of the queries of the request in seconds.
	 */
	public float $query_time = 0;

	/**
	 * The log of the queries of the request.
	 *
	 * Every entry holds the query, the time of the query in seconds, the
	 * number of the rows that the query changed and the trace of the call.
	 *
	 * @var list<array{string, float, int, string}>
	 */
	public array $query_log = [];

	/**
	 * The number of the rows that the last query changed, -1 when the query
	 * failed.
	 */
	public int $affected_rows = 0;

	function __construct()
	{
		if (!$this->db)
		{
			$this->db = match ($this->db_driver)
			{
				'sqlite'							=> new DbSqlite	($this),
				'mysql_pdo', 'sqlite_pdo', 'pgsql'	=> new DbPDO	($this),
				default								=> new DbMysqli	($this),
			};

			// The SQL mode and the connection collation are settings of MySQL
			// and MariaDB. PostgreSQL configures its session in DbPDO.
			if (in_array($this->db_vendor, ['mysql', 'mariadb'], true))
			{
				$sql_modes = match((int) $this->sql_mode) {
					1		=> SQL_MODE_LAX[$this->db_vendor],
					2		=> SQL_MODE_STRICT[$this->db_vendor],
					default	=> 0, // server SQL mode
				};

				if ($sql_modes)
				{
					$this->driver()->query("SET SESSION sql_mode = '$sql_modes'");
				}

				if ($this->db_collation)
				{
					$this->driver()->query("SET collation_connection = '$this->db_collation'");
				}
			}
		}
	}

	/**
	 * Read a key of the configuration of the wiki.
	 *
	 * The layer reads the configuration of the site with the keys of the
	 * configuration as the properties of the class.
	 *
	 * @param string $name	The name of the key of the configuration.
	 */
	public function __get(string $name): mixed
	{
		// Missing config keys must not raise a notice (see e.g. 'csp_nonce')
		return $this->config[$name] ?? null;
	}

	public function driver_name(): string
	{
		return $this->db_driver;
	}

	public function is_sqlite(): bool
	{
		return $this->is_sqlite;
	}

	public function table_prefix(): string
	{
		return $this->table_prefix;
	}

	public function last_affected_rows(): int
	{
		return $this->affected_rows;
	}

	/**
	 * The driver of the database.
	 *
	 * The driver is built when the wiki boots. A wiki that is not installed
	 * yet has no driver: the methods of the layer answer with an error then.
	 */
	private function driver(): DbInterface
	{
		if (!$this->db)
		{
			throw new RuntimeException('The wiki has no database driver.');
		}

		return $this->db;
	}

	function quote(?string $string): string
	{
		return $this->driver()->quote($string);
	}

	function q(?string $data): string
	{
		return "'" . $this->quote($data) . "'";
	}

	function date(int|string|null $t = null): string
	{
		Ut::is_empty($t) && $t = time();
		is_string($t) && $t = strtotime($t);

		return gmdate(self::SQL_DATE_FORMAT, (int) $t);
	}

	function utc_dt(): string
	{
		return match ($this->db_driver)
		{
			'sqlite', 'sqlite_pdo'	=> "datetime('now')",
			'pgsql'					=> "(CURRENT_TIMESTAMP AT TIME ZONE 'UTC')",
			default					=> "UTC_TIMESTAMP()",
		};
	}

	/**
	 * The SQL expression of a date that lies in the past.
	 *
	 * @param int		$value		The number of the units of the interval.
	 * @param string	$interval	The unit of the interval: 'days' or 'seconds'.
	 */
	function date_sub(int $value, string $interval): string
	{
		if ($this->db_driver === 'pgsql')
		{
			$unit = match ($interval)
			{
				'days'		=> 'days',
				'seconds'	=> 'secs',
				default		=> throw new InvalidArgumentException('The interval of the date is unknown: ' . $interval),
			};

			return "((CURRENT_TIMESTAMP AT TIME ZONE 'UTC') - make_interval({$unit} => " . $value . '))';
		}

		if ($this->is_sqlite)
		{
			return match ($interval)
			{
				'days'		=> "datetime('now', '-" . $value . " days')",
				'seconds'	=> "datetime('now', '-" . $value . " seconds')",
				default		=> throw new InvalidArgumentException('The interval of the date is unknown: ' . $interval),
			};
		}

		return match ($interval)
		{
			'days'		=> 'DATE_SUB(UTC_TIMESTAMP(), INTERVAL ' . $value . ' DAY)',
			'seconds'	=> 'DATE_SUB(UTC_TIMESTAMP(), INTERVAL ' . $value . ' SECOND)',
			default		=> throw new InvalidArgumentException('The interval of the date is unknown: ' . $interval),
		};
	}

	function binary(): string
	{
		return match ($this->db_driver)
		{
			'sqlite', 'sqlite_pdo', 'pgsql'	=> 'TEXT',
			default							=> 'BINARY',
		};
	}

	function collate(): string
	{
		return match ($this->db_driver)
		{
			'sqlite', 'sqlite_pdo'	=> 'NOCASE',
			'pgsql'					=> 'wacko_unicode_ci_ai',
			default					=> 'utf8mb4_unicode_520_ci',
		};
	}

	function limit(): string
	{
		return match ($this->db_driver)
		{
			'sqlite', 'sqlite_pdo', 'pgsql'	=> '',
			default							=> 'LIMIT 1',
		};
	}

	/**
	 * Compare a text with a regular expression of the database.
	 *
	 * MySQL and SQLite name the operator REGEXP. PostgreSQL uses its POSIX
	 * operators: ~ is case-sensitive, ~* ignores the case.
	 *
	 * @param string	$expression		The SQL expression that yields the text.
	 * @param string	$pattern		The regular expression.
	 * @param bool		$case_sensitive	Whether the case matters.
	 */
	function regexp(string $expression, string $pattern, bool $case_sensitive = true): string
	{
		$operator = $this->db_driver === 'pgsql'
			? ($case_sensitive ? '~' : '~*')
			: 'REGEXP';

		return $expression . ' ' . $operator . ' ' . $this->q($pattern);
	}

	/**
	 * The year of a date of the database.
	 *
	 * The drivers of the wiki name the function of the year differently:
	 * MySQL has YEAR(), SQLite has strftime(). The expression is the same
	 * for both: the number of the year of the date of the column.
	 *
	 * @param string $column The column with the date.
	 */
	function year(string $column): string
	{
		return match ($this->db_driver)
		{
			'sqlite', 'sqlite_pdo'	=> "CAST(strftime('%Y', " . $column . ") AS INTEGER)",
			'pgsql'					=> 'CAST(EXTRACT(YEAR FROM ' . $column . ') AS INTEGER)',
			default					=> 'YEAR(' . $column . ')',
		};
	}

	function is_null_date(mixed $t): bool
	{
		return Ut::is_empty($t) || !$t || $t === self::SQL_DATE_NULL;
	}

	/**
	 * Run a query of the database.
	 *
	 * @param string	$query	The query of the database.
	 * @param int		$debug	Whether the query is written into the answer.
	 *
	 * @return mixed	The result of the driver.
	 */
	function sql_query(string $query, int $debug = 0): mixed
	{
		if ($debug)
		{
			echo "(QUERY: $query)";
		}

		// The timer of the query is only read when the diagnostics are on.
		$start = $this->debug >= 2 ? microtime(true) : 0;

		$result = $this->driver()->query($query);

		$this->affected_rows = ($result !== false)? $this->driver()->affected_rows($result) : -1;

		if ($this->debug >= 2)
		{
			$time = microtime(true) - $start;
			$this->query_time += $time;

			if ($this->debug >= 3)
			{
				$this->query_log[] = [
					$query,
					$time,
					$this->affected_rows,
					Ut::backtrace(),
				];
			}
		}

		return $result;
	}

	/**
	 * Execute a query without terminating the request on a database error.
	 *
	 * SQLite normally terminates from DbSqlite::query() when the database is
	 * locked. Response-cache metadata is written after the response body is
	 * complete, so a transient lock must be reported to the caller instead
	 * of replacing that completed response with a database error.
	 *
	 * @param string	$query	The query of the database.
	 * @param int		$debug	Whether the query is written into the answer.
	 *
	 * @return mixed	The result of the driver.
	 */
	function sql_query_nonfatal(string $query, int $debug = 0): mixed
	{
		try {
			if ($debug)
			{
				echo "(QUERY: $query)";
			}

			// The timer of the query is only read when the diagnostics are on.
			$start = $this->debug >= 2 ? microtime(true) : 0;

			$driver = $this->driver();

			$result = method_exists($driver, 'query_nonfatal')
				? $driver->query_nonfatal($query)
				: $driver->query($query);

			if ($result === false)
			{
				throw new RuntimeException('Database query failed.');
			}

			$this->affected_rows = $this->driver()->affected_rows($result);

			if ($this->debug >= 2)
			{
				$time = microtime(true) - $start;
				$this->query_time += $time;

				if ($this->debug >= 3)
				{
					$this->query_log[] = [
						$query,
						$time,
						$this->affected_rows,
						Ut::backtrace(),
					];
				}
			}

			return $result;
		}
		catch (Throwable $e) {
			throw new RuntimeException(
				'Non-fatal database query failed: ' . $e->getMessage(),
				(int) $e->getCode(),
				$e
			);
		}
	}

	/**
	 * The rows of a query of the database.
	 *
	 * @param string	$query	The query of the database.
	 * @param bool	$docache	Whether the rows are read from the cache.
	 *
	 * @return list<array<string, mixed>>	The rows of the query.
	 */
	function load_all(string $query, bool $docache = false): array
	{
		// retrieving from cache
		if ($this->cache_sql && $docache)
		{
			// An empty result is a result too, only the absence of the
			// file of the cache is a miss of the cache.
			$data = $this->get_cache($query);

			if ($data !== false)
			{
				return $data;
			}
		}

		$data = [];

		// retrieving from db
		if ($result = $this->sql_query($query))
		{
			while ($row = $this->driver()->fetch_assoc($result))
			{
				$data[] = $row;
			}

			$this->driver()->free_result($result);
		}

		// saving to cache
		if ($this->cache_sql && $docache)
		{
			$this->put_cache($data);
		}

		return $data;
	}

	/**
	 * The first row of a query of the database.
	 *
	 * @param string	$query	The query of the database.
	 * @param bool	$docache	Whether the row is read from the cache.
	 *
	 * @return array<string, mixed>|null	The row, null when the query has no rows.
	 */
	function load_single(string $query, bool $docache = false): ?array
	{
		if ($data = $this->load_all($query, $docache))
		{
			return $data[0];
		}

		return null;
	}

	// sql cache:

	// retrieve and unserialize cached sql data if available
	/**
	 * The rows of a query in the cache of the wiki.
	 *
	 * @param string	$query	The query of the database.
	 *
	 * @return list<array<string, mixed>>|false	The rows, false when the cache does not
	 *											hold the query.
	 */
	private function get_cache(string $query): array|false
	{
		// store data for oncoming put_cache
		$this->sqlfile = $this->sql_cache_id($query);

		clearstatcache();

		if ($timestamp = @filemtime($this->sqlfile))
		{
			if (time() - $timestamp <= $this->cache_sql_ttl)
			{
				if ($text = file_get_contents($this->sqlfile))
				{
					$data = Ut::unserialize($text);

					// A file of the cache that cannot be read is a
					// miss of the cache, the query runs again.
					if (is_array($data))
					{
						// re @: if unserialize fails - it's OK and need not propagate further
						$this->affected_rows = Ut::integer($data['affected_rows'] ?? null);
						unset($data['affected_rows']);

						// The cache holds the rows that the wiki has written: the
						// name of every column of a row is the name of the column.
						/** @var list<array<string, mixed>> $rows */
						$rows = $data;

						return $rows;
					}
				}
			}
		}

		return false;
	}

	// save serialized sql results
	/**
	 * Write the rows of a query into the cache of the wiki.
	 *
	 * @param list<array<string, mixed>>	$data	The rows of the query.
	 */
	private function put_cache(array $data): void
	{
		$data['affected_rows'] = $this->affected_rows;
		file_put_contents($this->sqlfile, Ut::serialize($data));
		chmod($this->sqlfile, CHMOD_SAFE);
	}

	// Invalidate the SQL cache
	function invalidate_sql_cache(): void
	{
		if ($this->cache_sql)
		{
			$past = time() - $this->cache_sql_ttl - 1;

			foreach (Ut::file_glob(CACHE_SQL_DIR, '*') as $file)
			{
				touch($file, $past); // touching is faster than unlinking
			}
		}
	}

	/**
	 * The name of the file of the cache of a query.
	 *
	 * @param string	$query	The query of the database.
	 */
	private function sql_cache_id(string $query): string
	{
		// Remove extra whitespace while protecting quoted data
		$query = preg_replace_callback('/(\s+)|(^[\s;]+|[\s;]+$)|\'(\\\\\'|\\\\\\\\|[^\'])*\'|"(\\\\"|\\\\\\\\|[^"])*"/',
			function ($x)
			{
				if (!empty($x[1]))
				{
					return ' ';
				}

				if (!empty($x[2]))
				{
					return '';
				}

				return $x[0];
			}, $query) ?? $query;

		$path = Ut::join_path(CACHE_SQL_DIR, Ut::http64_encode(hash('sha1', $query, true)));

		// The name of the file is a hash: the path never leaves the root of
		// the cache of the queries.
		return $path === false ? CACHE_SQL_DIR : $path;
	}

	// low level stuff:
	// used (exclusively, as of 20160705) by lib/bad_behaviour/bad-behaviour-wackowiki.php
	/**
	 * Run a query of the database without the cache and without the timer.
	 *
	 * @param string	$query	The query of the database.
	 *
	 * @return mixed	The result of the driver.
	 */
	function ll_query(string $query): mixed
	{
		return $this->driver()->query($query);
	}

	/**
	 * Free the memory of the result of a query.
	 *
	 * @param mixed	$results	The result of a query.
	 */
	function free_result(mixed $results): void
	{
		$this->driver()->free_result($results);
	}

	/**
	 * Read the next row of the result of a query.
	 *
	 * @param mixed	$results	The result of a query.
	 *
	 * @return array<mixed>|false	The row, false when the result has no more rows.
	 */
	function fetch_assoc(mixed $results): array|false
	{
		return $this->driver()->fetch_assoc($results);
	}

	/**
	 * The number of the rows that the last query changed.
	 *
	 * @param mixed	$results	The result of a query.
	 */
	function affected_rows(mixed $results): int
	{
		return $this->driver()->affected_rows($results);
	}

}
