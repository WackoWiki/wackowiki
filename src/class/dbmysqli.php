<?php

if (!defined('IN_WACKO'))
{
	exit;
}

class DbMysqli implements DbInterface
{
	private $dblink;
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

		try
		{
			$this->dblink = mysqli_connect($config->db_host, $config->db_user, $config->db_password, $config->db_name, $config->db_port);
		}
		catch (mysqli_sql_exception $e)
		{
			// PHP 8.1 throws the error of the connection, the older
			// versions of PHP answer with false
			if ($config->debug > 2)
			{
				die('Error opening database: [' . $e->getCode() . '] ' . $e->getMessage());
			}
			else
			{
				die('Error loading WackoWiki DBAL: could not establish database connection.');
			}
		}

		if (!$this->dblink)
		{
			die('Error loading WackoWiki DBAL: could not establish database connection.');
		}

		if ($config->db_charset)
		{
			mysqli_set_charset($this->dblink, $config->db_charset);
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
			// PHP 8.1 throws the error of the query, the older versions
			// of PHP answer with false
			$this->end_request((int) $e->getCode(), $e->getMessage(), $query);
		}

		if (mysqli_connect_errno())
		{
			$this->end_request(mysqli_connect_errno(), mysqli_connect_error(), $query);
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
	private function end_request(int $code, string $message, string $query): void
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

	function quote($string)
	{
		return mysqli_real_escape_string($this->dblink, $string);
	}

	function free_result($results)
	{
		return mysqli_free_result($results);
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
