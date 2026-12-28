<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The driver of the wiki for the databases of MySQL.
 */
class DbMysqli implements DbInterface
{
	private mysqli $dblink;

	/**
	 * The configuration of the site.
	 *
	 * @var Dbal
	 */
	private $config;

	/**
	 * @param Dbal	$config	The configuration of the site.
	 */
	function __construct(&$config)
	{
		if (!extension_loaded('mysqli'))
		{
			if ($config->debug > 2)
			{
				die('Fatal Error: The MySQLi extension is not installed or enabled in PHP.');
			}
			else
			{
				die('Error loading WackoWiki DBAL: MySQLi extension missing.');
			}
		}

		$this->config = & $config;

		$options = match (DB_ERROR_MODE)
		{
			0	=> MYSQLI_REPORT_OFF,
			1	=> MYSQLI_REPORT_ERROR,
			2	=> MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT,
			// The mode of the site is unknown: the driver reports nothing.
			default	=> MYSQLI_REPORT_OFF,
		};
		mysqli_report($options);

		try
		{
			$this->dblink = new mysqli(
				$config->db_host,
				$config->db_user,
				$config->db_password,
				$config->db_name,
				$config->db_port);

			if ($config->db_charset)
			{
				$this->dblink->set_charset($config->db_charset);
			}
		}
		catch (mysqli_sql_exception $e)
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
			$result = mysqli_query($this->dblink, $query);
		}
		catch (mysqli_sql_exception $e)
		{
			$this->end_request($e->getCode(), $e->getMessage(), $query);
		}

		// The silent mode of the wiki hides the error of the database
		// from PHP, the wiki still has to know that the query was
		// broken.
		if ($result === false)
		{
			$this->end_request(mysqli_errno($this->dblink), mysqli_error($this->dblink), $query);
		}

		return $result;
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
	 * @param string	$query	The query of the database.
	 *
	 * @return mixed	The result of the driver.
	 */
	public function query_nonfatal(string $query): mixed
	{
		return mysqli_query($this->dblink, $query);
	}

	function quote(?string $string): string
	{
		$string ??= '';

		return mysqli_real_escape_string($this->dblink, $string);
	}

	function free_result(mixed $results): void
	{
		if (!$results instanceof mysqli_result)
		{
			throw new TypeError('Expected the result of a MySQLi query');
		}

		// The function of MySQLi does not answer with a value, the siblings
		// of the layer do not answer either.
		mysqli_free_result($results);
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
		if (!$results instanceof mysqli_result)
		{
			throw new TypeError('Expected the result of a MySQLi query');
		}

		$row = mysqli_fetch_assoc($results);

		// The driver answers with null when the result has no more rows.
		return $row === null ? false : $row;
	}

	// $results only required for pdo
	function affected_rows(mixed $results): int
	{
		return (int) mysqli_affected_rows($this->dblink);
	}

}
