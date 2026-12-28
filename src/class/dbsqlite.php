<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The driver of the wiki for the databases of SQLite.
 */
class DbSqlite implements DbInterface
{
	private SQLite3 $dblink;

	/**
	 * The configuration of the site.
	 *
	 * @var Dbal
	 */
	private $config;

	/**
	 * The result of the query that is running.
	 */
	private mixed $result = null;

	/**
	 * @param Dbal	$config	The configuration of the site.
	 */
	function __construct(&$config)
	{
		$this->config = & $config;

		// Check if the file exists before trying to open it
		if (!file_exists($config->db_name))
		{
			die('Error: Database file ' . $config->db_name . ' does not exist.');
		}

		if (!is_readable($config->db_name) || !is_writeable($config->db_name))
		{
			die('Error: SQLite database file ' . $config->db_name . ' is not writable.');
		}

		try
		{
			$this->dblink = new \SQLite3($config->db_name);

			// Define the regexp function
			$this->dblink->createFunction('regexp', function(string $pattern, string $value): int {
				return preg_match("@$pattern@iu", $value) ? 1 : 0;
			});

			$this->dblink->enableExceptions(true);
		}
		catch (Exception $e)
		{
			if ($this->config->debug > 2)
			{
				die('Error opening database: [' . $e->getCode() . '] ' . $e->getMessage());
			}
			else
			{
				die('Error loading WackoWiki DBAL: could not establish database connection.');
			}
		}
	}

	/**
	 * Run a query of the database.
	 *
	 * @param string	$query	The query of the database.
	 *
	 * @return mixed	The result of the driver.
	 */
	function query(string $query): mixed
	{
		try
		{
			$this->result = $this->dblink->query($query);
		}
		catch (Exception $e)
		{
			$this->end_request($e->getCode(), $e->getMessage(), $query);
		}

		return $this->result;
	}

	/**
	 * End the request when a query is broken.
	 *
	 * Every driver of the wiki ends the request when a query is broken,
	 * the mode of the errors of the wiki decides how much of the error
	 * is written.
	 */
	private function end_request(int $code, string $message, string $query): never
	{
		// The buffer of the response is thrown away, the error of the
		// database replaces the response of the wiki.
		if (ob_get_level() > 0)
		{
			ob_end_clean();
		}

		if ($this->config->debug > 2)
		{
			# $e->getTraceAsString()
			die('Query failed: [' . $code . '] ' . $message . ' -> ' . $query);
		}
		else
		{
			die('DBAL error: SQL query failed.');
		}
	}

	/**
	 * Execute a query and let the caller handle database errors.
	 *
	 * Unlike query(), this method never terminates the request. It is used
	 * for optional cache metadata after a response has already been built.
	 *
	 * @param string	$query	The query of the database.
	 *
	 * @return mixed	The result of the driver.
	 */
	public function query_nonfatal(string $query): mixed
	{
		return $this->dblink->query($query);
	}

	function quote(?string $string): string
	{
		$string ??= '';

		return $this->dblink->escapeString($string);
	}

	function free_result(mixed $results): void
	{
		#$this->result->finalize(); // FIXME: fetchArray() The SQLite3Result object has not been correctly initialised or is already closed
	}

	/**
	 * Read the next row of the result of a query.
	 *
	 * @param mixed	$results	The result of a query.
	 *
	 * @return array<string, mixed>|false	The row, false when the result has no more rows.
	 */
	function fetch_assoc(mixed $results): array|false
	{
		if (!$results instanceof SQLite3Result)
		{
			throw new TypeError('Expected the result of an SQLite query');
		}

		$row = $results->fetchArray(SQLITE3_ASSOC);

		if (!is_array($row))
		{
			return false;
		}

		$normalized = [];

		foreach ($row as $column => $value)
		{
			$normalized[(string) $column] = $value;
		}

		return $normalized;
	}

	// $results only required for pdo
	function affected_rows(mixed $results): int
	{
		return $this->dblink->changes();
	}

}
