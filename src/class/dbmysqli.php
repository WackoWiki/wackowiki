<?php

if (!defined('IN_WACKO'))
{
	exit;
}

class DbMysqli implements DbInterface
{
	private mysqli $dblink;
	private $config;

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

	function query($query)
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
	 */
	public function query_nonfatal($query)
	{
		return mysqli_query($this->dblink, $query);
	}

	function quote($string): string
	{
		$string ??= '';

		return mysqli_real_escape_string($this->dblink, $string);
	}

	function free_result($results)
	{
		// The function of MySQLi does not answer with a value, the siblings
		// of the layer do not answer either.
		mysqli_free_result($results);
	}

	function fetch_assoc($results)
	{
		return mysqli_fetch_assoc($results);
	}

	// $results only required for pdo
	function affected_rows($results)
	{
		return mysqli_affected_rows($this->dblink);
	}

}
