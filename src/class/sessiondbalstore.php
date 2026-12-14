<?php

class SessionDbalStore extends Session
{
	// config options:
	public string	$cf_dbal_table_name		= 'sessions_pool';
	public int		$cf_dbal_lock_timeout	= 60;

	/**
	 * The data layer of the wiki.
	 *
	 * The store of the sessions talks to the database of the wiki with the
	 * data layer of the wiki: the wiki hands its own settings over.
	 *
	 * @var Dbal
	 */
	private $db;

	private bool	$created	= false;

	/**
	 * The name of the lock of the session in the database.
	 */
	private ?string	$lock		= null;

	/**
	 * The hash of the id of the session: the name of the row of the session.
	 */
	private ?string	$id		= null;

	/**
	 * The store of the sessions in the database.
	 *
	 * @param Dbal	$db	The data layer of the wiki.
	 */
	public function __construct(&$db)
	{
		parent::__construct();
		$this->db = & $db;
	}

	/**
	 * Create the table of the sessions.
	 *
	 * @param string	$prefix	The name of the sessions of the store.
	 */
	protected function store_open(string $prefix): bool
	{
		if (!$this->created)
		{
			$table = $this->cf_dbal_table_name;

			$create_table = match ($this->db->db_driver)
			{
				'pgsql' => "
					CREATE TABLE IF NOT EXISTS {$table} (
						session_id VARCHAR(32) NOT NULL DEFAULT '',
						session_data BYTEA NOT NULL,
						session_expire BIGINT NOT NULL DEFAULT 0,
						PRIMARY KEY (session_id)
					)",
				'sqlite', 'sqlite_pdo' => "
					CREATE TABLE IF NOT EXISTS `{$table}` (
						`session_id` VARCHAR(32) NOT NULL DEFAULT '',
						`session_data` BLOB NOT NULL,
						`session_expire` INT(11) NOT NULL DEFAULT '0',
						PRIMARY KEY (`session_id`)
					)",
				default => "
					CREATE TABLE IF NOT EXISTS `{$table}` (
						`session_id` VARCHAR(32) NOT NULL DEFAULT '',
						`session_data` BLOB NOT NULL,
						`session_expire` INT(11) NOT NULL DEFAULT '0',
						PRIMARY KEY (`session_id`)
					) ENGINE=InnoDB DEFAULT CHARSET=utf8",
			};

			$this->db->sql_query($create_table);

			$this->created = true;
		}

		return true;
	}

	/**
	 * Release the lock of the session.
	 */
	protected function store_close(): bool
	{
		if ($this->lock)
		{
			$this->db->sql_query($this->db->db_driver === 'pgsql'
				? 'SELECT pg_advisory_unlock(' . $this->lock . ')'
				: 'SELECT RELEASE_LOCK(' . $this->lock . ')');
			$this->lock = null;
		}

		$this->id = null;

		return true;
	}

	/**
	 * Destroy the row of the session.
	 */
	protected function store_destroy(): bool
	{
		// The id of the row is the hash of the id of the session, it is
		// known when the session was read or written.
		if ($this->id !== null)
		{
			$this->db->sql_query('DELETE FROM ' . $this->cf_dbal_table_name . ' WHERE session_id = ' . $this->db->q($this->id));
			$this->store_close();
		}
		return true;
	}

	/**
	 * Read the data of the session.
	 *
	 * @param string	$id		The id of the session.
	 * @param bool	$create	Whether the row of the session is answered when
	 *						the store does not hold the session.
	 *
	 * @return string|false	The data of the session, false when the store
	 *						does not hold the session.
	 */
	protected function store_read(string $id, bool $create = false): string|false
	{
		if (!$this->lock($id))
		{
			return false;
		}

		$res = $this->db->load_single('
			SELECT
				session_data
			FROM
				' . $this->cf_dbal_table_name . '
			WHERE
				session_id = ' . $this->db->q($id) . ' AND
				session_expire > ' . time() . '
			LIMIT 1
		');

		if (!$res)
		{
			return $create? '' : false;
		}

		$data = $res['session_data'] ?? null;

		return is_string($data)? $data : ($create? '' : false);
	}

	/**
	 * Write the data of the session.
	 *
	 * @param string	$id		The id of the session.
	 * @param string	$text	The data of the session.
	 */
	protected function store_write(string $id, string $text): bool
	{
		if (!$this->lock($id))
		{
			return false;
		}

		$table = $this->cf_dbal_table_name;

		$values = '
				VALUES (
					' . $this->db->q($id) . ',
					' . ($this->db->db_driver === 'pgsql'
						// Hexadecimal BYTEA input preserves every byte, including
						// backslashes and null bytes, with standard SQL strings.
						? 'decode(' . $this->db->q(bin2hex($text)) . ", 'hex')"
						: $this->db->q($text)) . ',
					' . (time() + $this->cf_gc_maxlifetime) . '
				)';

		$this->db->sql_query(match ($this->db->db_driver)
		{
			'pgsql' => '
				INSERT INTO ' . $table . ' (
					session_id,
					session_data,
					session_expire
				)' . $values . '
				ON CONFLICT(session_id) DO UPDATE SET
					session_data = excluded.session_data,
					session_expire = excluded.session_expire',
			'sqlite', 'sqlite_pdo' => '
				INSERT OR REPLACE INTO ' . $table . ' (
					session_id,
					session_data,
					session_expire
				)' . $values,
			default => '
				INSERT INTO ' . $table . ' (
					session_id,
					session_data,
					session_expire
				)' . $values . '
				ON DUPLICATE KEY UPDATE
					session_data = VALUES(session_data),
					session_expire = VALUES(session_expire)',
		});

		// $this->db->affected_rows - 2 on update, 1 on insert

		return true;
	}

	/**
	 * Remove the rows of the sessions that are too old.
	 */
	protected function store_gc(): int
	{
		$this->db->sql_query('
			DELETE FROM
				' . $this->cf_dbal_table_name . '
			WHERE
				session_expire < ' . time());

		# Ut::dbg('gc', $this->db->affected_rows);

		return $this->db->affected_rows;
	}

	/**
	 * Lock the row of the session.
	 *
	 * The name of the row of the session is the hash of the id of the
	 * session: the caller gets the name of the row instead of the id of the
	 * session.
	 *
	 * @param string	$id	The id of the session, the name of the row of
	 *						the session when the row is locked.
	 */
	private function lock(string &$id): bool
	{
		// The row of the session is the hash of the id of the session, the
		// secret of the wiki is not part of the name of the row.
		$hash = Ut::http64_encode(hash_hmac('sha1', $id, $this->cf_secret, true));

		if ($this->id === $hash)
		{
			// The session is already locked, the lock is held until the
			// session is closed.
			$id = $hash;

			return true;
		}

		$this->store_close();

		$id = $hash;

		if ($this->db->is_sqlite)
		{
			// SQLite has no lock of the name, the database locks the table
			// of the sessions by itself.
			$this->id = $id;

			return true;
		}

		if ($this->db->db_driver === 'pgsql')
		{
			// A session-level advisory lock spans the request without needing a
			// database transaction. Sixty bits fit in a signed PHP integer and
			// in the BIGINT argument of the PostgreSQL locking functions.
			$lock = (string) hexdec(substr(hash('sha256', $id), 0, 15));
			$started = microtime(true);

			while (true)
			{
				$res = $this->db->load_single('SELECT pg_try_advisory_lock(' . $lock . ') AS q');

				if ($res && in_array($res['q'] ?? null, [true, 1, '1', 't'], true))
				{
					$this->lock	= $lock;
					$this->id	= $id;

					return true;
				}

				if (microtime(true) - $started >= $this->cf_dbal_lock_timeout)
				{
					return false;
				}

				usleep(50000);
			}
		}

		$lock = $this->db->q('session_' . $id);
		$res = $this->db->load_single('SELECT GET_LOCK(' . $lock . ', ' . $this->cf_dbal_lock_timeout . ') AS q');

		if ($res && @$res['q'] == 1)
		{
			$this->lock	= $lock;
			$this->id	= $id;

			return true;
		}

		return false;
	}
}
