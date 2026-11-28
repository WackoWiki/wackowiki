<?php

if (!defined('IN_WACKO'))
{
	exit;
}

class DbPDO implements DbInterface
{
	private $config;
	private PDO $dblink;

	function __construct(&$config)
	{
		$this->config = & $config;

		$driver = match ($config->db_driver)
		{
			'mysql_pdo'		=> 'mysql',
			'sqlite_pdo'	=> 'sqlite',
		};

		$dsn = $driver . ':';

		$dsn .= match ($driver)
		{
			'pgsql'			=> 'host=' . $config->db_host . ';port=' . $config->db_port . ';dbname=' . $config->db_name,
			'sqlite'		=> $config->db_name,
			default			=> 'host=' . $config->db_host .
							($config->db_port
								? ';port=' . $config->db_port
								: '') .
							';dbname=' . $config->db_name .
							($config->db_charset
								? ';charset=' . $config->db_charset
								: ''),
		};

		$options = match (DB_ERROR_MODE)
		{
			0	=> [PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT],
			1	=> [PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING],
			2	=> [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
		};

		try
		{
			$this->dblink = new PDO(
				$dsn,
				$config->db_user,
				$config->db_password,
				$options);

			if ($driver == 'sqlite')
			{
				// PHP 8.4 replaced the method PDO::sqliteCreateFunction()
				// with the method createFunction() of the class Pdo\Sqlite,
				// PHP 8.5 removed the old one. A driver without the class
				// has no function REGEXP, the queries that use it fail,
				// the rest of the wiki works.
				if (method_exists($this->dblink, 'createFunction'))
				{
					$this->dblink->createFunction('regexp', function($pattern, $value) {
						return preg_match("@$pattern@iu", $value) ? 1 : 0;
					});
				}
				else if (method_exists($this->dblink, 'sqliteCreateFunction'))
				{
					$this->dblink->sqliteCreateFunction('regexp', function($pattern, $value) {
						return preg_match("@$pattern@iu", $value) ? 1 : 0;
					});
				}
			}

		}
		catch (PDOException $e)
		{
			if ($this->config->debug > 2)
			{
				die('PDO DSN Error: [' . $e->getCode() . '] ' . $e->getMessage());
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
			$result = $this->dblink->query($query);
		}
		catch (PDOException $e)
		{
			$this->end_request($e->getCode(), $e->getMessage(), $query);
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
	private function end_request(int $code, string $message, string $query): never
	{
		if (ob_get_level() > 0)
		{
			ob_end_clean();
		}

		if ($this->config->debug > 2)
		{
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
		return $this->dblink->query($query);
	}

	function quote($string): string
	{
		$string ??= '';

		// return $dblink->quote($string);

		// Manually string quoting since pdo::quote is double escaping single quotes which is causing chaos
		// Got this from: http://www.gamedev.net/community/forums/topic.asp?topic_id=448909
		// More reading: http://www.sitepoint.com/forums/showthread.php?t=337881
		return match ($this->config->db_driver) {
			'sqlite_pdo'	=> Ut::escape_sqlite((string) $string),
			default			=> Ut::escape_mysql((string) $string)
		};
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
