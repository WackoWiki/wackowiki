<?php

if (!defined('IN_WACKO'))
{
	exit;
}

require_once __DIR__ . '/ut.php';

/**
 * The driver of the wiki for the databases of PDO.
 */
class DbPDO implements DbInterface
{
	private PDO $dblink;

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
		$this->config = & $config;

		$driver = match ($config->db_driver)
		{
			'mysql_pdo'		=> 'mysql',
			'sqlite_pdo'	=> 'sqlite',
			'pgsql'			=> 'pgsql',
			// The driver of the site is unknown: the class of the driver
			// cannot be built.
			default			=> die('Error loading WackoWiki DBAL: unknown database driver "' . $config->db_driver . '".'),
		};

		$dsn = $driver . ':';

		$dsn .= match ($driver)
		{
			'sqlite'		=> $config->db_name,
			'pgsql'			=> 'host=' . $config->db_host .
							($config->db_port
								? ';port=' . $config->db_port
								: '') .
							';dbname=' . $config->db_name .
							(in_array($config->db_sslmode ?? '', ['disable', 'allow', 'prefer', 'require', 'verify-ca', 'verify-full'], true)
								? ';sslmode=' . $config->db_sslmode
								: ''),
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
			// The mode of the site is unknown: the driver reports nothing.
			default	=> [PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT],
		};

		try
		{
			$this->dblink = $this->connect($dsn, $config->db_user, $config->db_password, $options);

			if ($driver == 'sqlite')
			{
				// PHP 8.4 replaced the method PDO::sqliteCreateFunction()
				// with the method createFunction() of the class Pdo\Sqlite,
				// PHP 8.5 deprecated the old one. A driver without the class
				// has no function REGEXP, the queries that use it fail,
				// the rest of the wiki works.
				if ($this->dblink instanceof Pdo\Sqlite)
				{
					$this->dblink->createFunction('regexp', function (mixed $pattern, mixed $value): int {
						$expression = '~' . str_replace('~', '\\~', Ut::text($pattern)) . '~iu';

						return preg_match($expression, Ut::text($value)) === 1 ? 1 : 0;
					});
				}
			}
			else if ($driver === 'pgsql')
			{
				// The wiki stores timestamps in UTC and quotes strings according
				// to the SQL standard. These settings are part of the connection
				// contract, not settings of the server of the site.
				$this->dblink->exec("SET client_encoding = 'UTF8'");
				$this->dblink->exec("SET TIME ZONE 'UTC'");
				$this->dblink->exec('SET standard_conforming_strings = on');
			}

		}
		catch (PDOException $e)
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
	 * The connection to the database.
	 *
	 * The driver of the database may answer with a subclass of PDO (the
	 * class Pdo\Sqlite of PHP 8.4 for example): the method that registers
	 * a function of the driver lives in that class.
	 *
	 * @param string		$dsn		The data source name of the database.
	 * @param string|null	$user		The user of the database.
	 * @param string|null	$password	The password of the user.
	 * @param array<int, mixed>	$options	The options of the connection.
	 */
	protected function connect(string $dsn, ?string $user, ?string $password, array $options): PDO
	{
		return new PDO($dsn, $user, $password, $options);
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

			$this->end_request(Ut::integer($error[0] ?? null), Ut::text($error[2] ?? null), $query);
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
		return $this->dblink->query($query);
	}

	function quote(?string $string): string
	{
		$string ??= '';

		// return $dblink->quote($string);

		// Manually string quoting since pdo::quote is double escaping single quotes which is causing chaos
		// Got this from: http://www.gamedev.net/community/forums/topic.asp?topic_id=448909
		// More reading: http://www.sitepoint.com/forums/showthread.php?t=337881
		return match ($this->config->db_driver) {
			'sqlite_pdo'	=> Ut::escape_sqlite((string) $string),
			'pgsql'			=> Ut::escape_pgsql((string) $string),
			default			=> Ut::escape_mysql((string) $string)
		};
	}

	function free_result(mixed $results): void
	{
		if (!$results instanceof PDOStatement)
		{
			throw new TypeError('Expected the result of a PDO query');
		}

		$results->closeCursor();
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
		if (!$results instanceof PDOStatement)
		{
			throw new TypeError('Expected the result of a PDO query');
		}

		$row = $results->fetch(PDO::FETCH_ASSOC);

		if (!is_array($row))
		{
			return false;
		}

		$normalized = [];

		foreach ($row as $column => $value)
		{
			if ($this->config->db_driver === 'pgsql' && is_resource($value))
			{
				// PDO PostgreSQL can return a BYTEA value as a stream. The
				// data layer promises strings, just like the other drivers.
				$value = stream_get_contents($value);
			}

			$normalized[(string) $column] = $value;
		}

		return $normalized;
	}

	function affected_rows(mixed $results): int
	{
		if (!$results instanceof PDOStatement)
		{
			throw new TypeError('Expected the result of a PDO query');
		}

		return $results->rowCount();
	}
}
