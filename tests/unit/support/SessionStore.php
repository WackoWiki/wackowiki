<?php

declare(strict_types=1);

/*
 * The doubles of the session layer.
 *
 * The class Session of the wiki stores the sessions in a file or in the
 * database and it writes the headers of the response with header(), a
 * function that the command line interface of PHP throws away. The doubles
 * below keep the sessions in memory and record the headers of the response.
 */

require_once dirname(__DIR__, 3) . '/src/class/ut.php';
require_once dirname(__DIR__, 3) . '/src/class/cookieprefix.php';
require_once dirname(__DIR__, 3) . '/src/class/session.php';
require_once dirname(__DIR__, 3) . '/src/class/sessionfilestore.php';
require_once dirname(__DIR__, 3) . '/src/class/sessiondbalstore.php';
require_once dirname(__DIR__, 3) . '/src/class/dbinterface.php';
require_once dirname(__DIR__, 3) . '/src/class/dbal.php';
require_once dirname(__DIR__, 3) . '/src/class/dbsqlite.php';

/**
 * Records the headers of the response.
 *
 * The class Session writes the headers of the response with header(), a
 * function that the command line interface of PHP throws away. The trait
 * below records them in their place.
 */
trait SessionResponseRecorder
{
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

	protected function ww_remove_response_header(string $name): void
	{
		$kept = [];

		foreach ($this->header_lines as $line)
		{
			$existing = strstr($line, ':', true);

			if ($existing !== false && strcasecmp($existing, $name) === 0)
			{
				continue;
			}

			$kept[] = $line;
		}

		$this->header_lines = $kept;

		foreach (array_keys($this->headers) as $existing)
		{
			if (strcasecmp($existing, $name) === 0)
			{
				unset($this->headers[$existing]);
			}
		}
	}

	/**
	 * The value of a cookie of the response.
	 *
	 * The lines of the headers of the response hold the name of the cookie
	 * and its value.
	 */
	public function cookie(string $name): ?string
	{
		$lines = $this->cookie_lines($name);

		if ($lines === [])
		{
			return null;
		}

		$value = trim(substr($lines[0], strlen('Set-Cookie:')));
		$value = trim(explode(';', $value)[0]);
		$position = strpos($value, '=');

		if ($position === false)
		{
			return null;
		}

		return substr($value, $position + 1);
	}

	/**
	 * The cookies of the response, by their name.
	 *
	 * @return array<string, string>
	 */
	public function cookies(): array
	{
		$cookies = [];

		foreach ($this->header_lines as $line)
		{
			if (stripos($line, 'Set-Cookie:') !== 0)
			{
				continue;
			}

			$value = trim(explode(';', trim(substr($line, strlen('Set-Cookie:'))))[0]);
			$position = strpos($value, '=');

			if ($position === false)
			{
				continue;
			}

			$cookies[substr($value, 0, $position)] = substr($value, $position + 1);
		}

		return $cookies;
	}

	/**
	 * The lines of the headers of the response that belong to a cookie.
	 *
	 * @return list<string>
	 */
	public function cookie_lines(string $name): array
	{
		$lines = [];

		foreach ($this->header_lines as $line)
		{
			if (stripos($line, 'Set-Cookie:') !== 0)
			{
				continue;
			}

			$value = trim(substr($line, strlen('Set-Cookie:')));

			if (strncmp($value, $name . '=', strlen($name) + 1) === 0)
			{
				$lines[] = $line;
			}
		}

		return $lines;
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

/**
 * The place where the sessions of the test are kept.
 *
 * Every request of the test builds its own session, the sessions of the
 * requests share this place.
 */
final class SessionStorage
{
	/**
	 * The sessions, by their id.
	 *
	 * @var array<string, string>
	 */
	public array $sessions = [];
}

/**
 * A session store that keeps the sessions in memory.
 *
 * The double records the calls of the store and the headers of the response,
 * so that the tests of the session can look at both of them.
 */
final class SessionMemoryStore extends Session
{
	use SessionResponseRecorder;

	/**
	 * The place where the sessions are kept.
	 */
	public SessionStorage $storage;

	/**
	 * The calls of the store, in the order of the calls.
	 *
	 * @var list<string>
	 */
	public array $operations = [];

	/**
	 * The number of the garbage collections.
	 */
	public int $collections = 0;

	/**
	 * The id of the session that was destroyed.
	 */
	public ?string $destroyed = null;

	public function __construct(?SessionStorage $storage = null)
	{
		$this->storage = $storage ?? new SessionStorage();

		parent::__construct();
	}

	protected function register_terminator(): void
	{
		// The tests close the session themselves, a shutdown function for
		// every session of the test would only collect garbage that is
		// already gone.
	}

	protected function store_open($prefix)
	{
		$this->operations[] = 'open:' . $prefix;
	}

	protected function store_close()
	{
		$this->operations[] = 'close';
	}

	protected function store_destroy()
	{
		$this->operations[] = 'destroy:' . $this->id();
		$this->destroyed = $this->id();

		unset($this->storage->sessions[$this->id()]);
	}

	protected function store_read($id, $create = false)
	{
		$this->operations[] = 'read:' . $id . ($create? ':create' : '');

		if (isset($this->storage->sessions[$id]))
		{
			return $this->storage->sessions[$id];
		}

		return $create? '' : false;
	}

	protected function store_write($id, $text): bool
	{
		$this->operations[] = 'write:' . $id;
		$this->storage->sessions[$id] = $text;

		return true;
	}

	protected function store_gc(): int
	{
		++$this->collections;

		return 0;
	}
}

/**
 * The store of the sessions in the files, with the doors of the store open.
 *
 * The methods of the store of the wiki are protected, the test needs them.
 *
 * The double can also play the race that the garbage collector of the store
 * makes with the request of the visitor: the collector removes the file of
 * a session (and the directory that holds it) while the request holds it.
 */
final class SessionFileStoreProbe extends SessionFileStore
{
	use SessionResponseRecorder;

	/**
	 * Whether the double removes the file of the session before the store
	 * opens it.
	 */
	public bool $remove_file_before_open = false;

	/**
	 * Whether the double removes the file of the session after the store
	 * has opened it.
	 */
	public bool $remove_file_after_open = false;

	/**
	 * Whether the double removes the directory of the file of the session
	 * before the store opens it.
	 */
	public bool $remove_dir_before_open = false;

	protected function register_terminator(): void
	{
		// The tests close the session themselves.
	}

	public function open_store(string $prefix): void
	{
		$this->store_open($prefix);
	}

	public function read_store(string $id, bool $create = false)
	{
		return $this->store_read($id, $create);
	}

	public function write_store(string $id, string $text): bool
	{
		return $this->store_write($id, $text);
	}

	public function destroy_store(): void
	{
		$this->store_destroy();
	}

	public function close_store(): bool
	{
		return $this->store_close();
	}

	public function collect_store(): int
	{
		return $this->store_gc();
	}

	/**
	 * Open the file of the session, like the garbage collector of the
	 * store does with the file of a session that is too old.
	 *
	 * @param string	$fname	The name of the file of the session.
	 * @param bool	$create	Whether the file of the session is created when
	 *						it does not exist.
	 *
	 * @return resource|false	The file of the session.
	 */
	protected function open_session_file(string $fname, bool $create)
	{
		if ($this->remove_dir_before_open)
		{
			$this->remove_dir_before_open = false;

			// The collector removes the directory of the file of the
			// session when it is empty.
			$dir = dirname($fname);

			foreach (glob($dir . '/*') ?: [] as $file)
			{
				@unlink($file);
			}

			@rmdir($dir);
		}

		if ($this->remove_file_before_open)
		{
			$this->remove_file_before_open = false;

			@unlink($fname);
		}

		$fd = parent::open_session_file($fname, $create);

		if ($this->remove_file_after_open && $fd !== false)
		{
			$this->remove_file_after_open = false;

			@unlink($fname);
		}

		return $fd;
	}
}

/**
 * The store of the sessions in the database, with the doors of the store
 * open.
 *
 * The methods of the store of the wiki are protected, the test needs them.
 */
final class SessionDbalStoreProbe extends SessionDbalStore
{
	protected function register_terminator(): void
	{
		// The tests close the session themselves.
	}

	public function open_store(string $prefix): bool
	{
		return $this->store_open($prefix);
	}

	public function read_store(string $id, bool $create = false)
	{
		return $this->store_read($id, $create);
	}

	public function write_store(string $id, string $text): bool
	{
		return $this->store_write($id, $text);
	}

	public function destroy_store(): bool
	{
		return $this->store_destroy();
	}

	public function collect_store()
	{
		return $this->store_gc();
	}

	public function close_store(): bool
	{
		return $this->store_close();
	}
}

/**
 * The database of a wiki that keeps its sessions in the database.
 *
 * The double records the queries and answers with the rows of the test, it
 * stands in for the server of MySQL that the environment of the test does
 * not have.
 */
final class SessionDbalDatabase
{
	public string $db_driver = 'mysqli';
	public bool $is_sqlite = false;

	/**
	 * The queries that the store sent to the database.
	 *
	 * @var list<string>
	 */
	public array $queries = [];

	/**
	 * The row that the database returns for a query.
	 */
	public ?array $row = null;

	public int $affected_rows = 0;

	public bool $grant_pgsql_lock = true;

	public function sql_query(string $query): void
	{
		$this->queries[] = $query;
	}

	public function load_single(string $query)
	{
		$this->queries[] = $query;

		if (str_contains($query, 'GET_LOCK'))
		{
			// the lock of the session is always granted
			return ['q' => 1];
		}

		if (str_contains($query, 'pg_try_advisory_lock'))
		{
			return ['q' => $this->grant_pgsql_lock];
		}

		return $this->row;
	}

	public function q($value): string
	{
		return "'" . str_replace("'", "''", (string) $value) . "'";
	}
}

/**
 * The data layer of a wiki that uses SQLite.
 */
final class SessionTestDbal extends Dbal
{
	public string $db_driver = 'sqlite';
	public string $db_name = '';
	public string $db_user = '';
	public string $db_password = '';
	public int $debug = 0;
	public int $sql_mode = 0;
	public string $db_collation = '';
	public string $db_vendor = 'sqlite';
	public bool $is_sqlite = true;
	public bool $cache_sql = false;
	public int $cache_sql_ttl = 60;

	public function __construct(string $database_file)
	{
		$this->db_name = $database_file;

		parent::__construct();
	}
}
