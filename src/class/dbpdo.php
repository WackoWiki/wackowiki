<?php

if (!defined('IN_WACKO'))
{
	exit;
}

class DbPDO implements DbInterface
{
	private $config;
	private $dblink;

	function __construct(&$config)
	{
		$this->config = & $config;
		$driver = $config->db_driver;

		if ($driver == 'mysql_pdo')
		{
			$driver = 'mysql';
		}

		$dsn = $driver . ':';

		switch ($driver)
		{
			case 'pgsql': // host=localhost;port=5432;dbname=testdb;user=bruce;password=mypass
				$dsn .= "host=" . $config->db_host . ";port=" . $config->db_port . ";dbname=" . $config->db_name;
				break;
			case 'sqlite':
				$dsn .= $config->db_name;
				break;
			default:
				$dsn .= "host=" . $config->db_host .
					($config->db_port? ";port=" . $config->db_port  : '') .
					";dbname=" . $config->db_name .
					($config->db_charset? ";charset=" . $config->db_charset : '');
				break;
		}

		try
		{
			$this->dblink = new PDO($dsn, $config->db_user, $config->db_password);
		}
		catch (PDOException $e)
		{
			die('PDO DSN Error: ' . $e->getMessage());
		}
	}

	function query($query)
	{
		try
		{
			$result = $this->dblink->query($query);
		}
		catch (PDOException $e)
		{
			$this->end_request((int) $e->getCode(), $e->getMessage(), $query);
		}

		// The silent mode of the wiki hides the error of the database
		// from PHP, the wiki still has to know that the query was
		// broken.
		if ($result === false)
		{
			$error = $this->dblink->errorInfo();

			$this->end_request((int) ($error[0] ?? 0), (string) ($error[2] ?? ''), $query);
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
		if ($string === null)
		{
			$string = '';
		}

		// return $dblink->quote($string);

		// Manually string quoting since pdo::quote is double escaping single quotes which is causing chaos
		// Got this from: http://www.gamedev.net/community/forums/topic.asp?topic_id=448909
		// More reading: http://www.sitepoint.com/forums/showthread.php?t=337881
		if ($this->config->db_driver == 'sqlite_pdo')
		{
			return Ut::escape_sqlite((string) $string);
		}

		return Ut::escape_mysql((string) $string);
	}

	function free_result($results)
	{
		$results->closeCursor();
	}

	function fetch_assoc($results)
	{
		return $results->fetch(PDO::FETCH_ASSOC);
	}

	function affected_rows($results)
	{
		return $results->rowCount();
	}
}
