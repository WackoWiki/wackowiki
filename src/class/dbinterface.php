<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The data layer of the wiki.
 *
 * The layer of the wiki knows three drivers (SQLite, MySQLi and PDO): they
 * answer with the same methods, the core of the wiki does not know the driver
 * that it uses.
 */
interface DbInterface
{
	/**
	 * @param Dbal	$config	The configuration of the site.
	 */
	public function __construct(&$config);

	/**
	 * Run a query and answer with its result.
	 *
	 * @param string	$query	The query of the database.
	 *
	 * @return mixed	The result of the driver: the rows of a query, the
	 *					number of the rows that a query changed, false when
	 *					the query failed.
	 */
	public function query(string $query): mixed;

	/**
	 * Quote a value for the database.
	 *
	 * @param string	$string	The value of the database.
	 *
	 * @return string	The value, quoted for the driver.
	 */
	public function quote(?string $string): string;

	/**
	 * Free the memory of the result of a query.
	 *
	 * @param mixed	$results	The result of a query.
	 */
	public function free_result($results): void;

	/**
	 * Read the next row of the result of a query.
	 *
	 * @param mixed	$results	The result of a query.
	 *
	 * @return array<string, mixed>|false	The row, false when the result has no more rows.
	 */
	public function fetch_assoc($results): array|false;

	/**
	 * The number of the rows that the last query changed.
	 *
	 * @param mixed	$results	The result of a query.
	 *
	 * @return int	The number of the rows.
	 */
	public function affected_rows($results): int;
}
