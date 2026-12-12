<?php

class SessionDbalStore extends Session
{
	// config options:
	public string	$cf_dbal_table_name		= 'sessions_pool';
	public int		$cf_dbal_lock_timeout	= 60;

	private 		$db;
	private bool	$created	= false;
	private 		$lock		= null;
	private 		$id;

	public function __construct(&$db)
	{
		parent::__construct();
		$this->db = & $db;
	}

	protected function store_open($prefix): bool
	{
		if (!$this->created)
		{
			$table = $this->cf_dbal_table_name;

			// SQLite does not know the options of the table of MySQL.
			$this->db->sql_query($this->db->is_sqlite
				? "
					CREATE TABLE IF NOT EXISTS `{$table}` (
						`session_id` VARCHAR(32) NOT NULL DEFAULT '',
						`session_data` BLOB NOT NULL,
						`session_expire` INT(11) NOT NULL DEFAULT '0',
						PRIMARY KEY (`session_id`)
					)"
				: "
					CREATE TABLE IF NOT EXISTS `{$table}` (
						`session_id` VARCHAR(32) NOT NULL DEFAULT '',
						`session_data` BLOB NOT NULL,
						`session_expire` INT(11) NOT NULL DEFAULT '0',
						PRIMARY KEY (`session_id`)
					) ENGINE=InnoDB DEFAULT CHARSET=utf8");

			$this->created = true;
		}

		return true;
	}

	protected function store_close(): bool
	{
		if ($this->lock)
		{
			$this->db->sql_query('SELECT RELEASE_LOCK(' . $this->lock . ')');
			$this->lock = null;
		}

		$this->id = null;

		return true;
	}

	protected function store_destroy(): bool
	{
		// The id of the row is the hash of the id of the session, it is
		// known when the session was read or written.
		if ($this->id !== null)
		{
			$this->db->sql_query('DELETE FROM ' . $this->cf_dbal_table_name . ' WHERE session_id = "' . $this->id . '"');
			$this->store_close();
		}
		return true;
	}

	protected function store_read($id, $create = false)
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
				session_id = "' . $id . '" AND
				session_expire > "' . time() . '"
			LIMIT 1
		');

		return $res? $res['session_data'] : ($create? '' : false);
	}

	protected function store_write($id, $text): bool
	{
		if (!$this->lock($id))
		{
			return false;
		}

		$table = $this->cf_dbal_table_name;

		// SQLite does not know the "ON DUPLICATE KEY UPDATE" of MySQL.
		$this->db->sql_query($this->db->is_sqlite
			? '
				INSERT OR REPLACE INTO
					' . $table . ' (
						session_id,
						session_data,
						session_expire
					)
				VALUES (
					"' . $id . '",
					' . $this->db->q($text) . ',
					"' . (time() + $this->cf_gc_maxlifetime) . '"
				)
			'
			: '
				INSERT INTO
					' . $table . ' (
						session_id,
						session_data,
						session_expire
					)
				VALUES (
					"' . $id . '",
					' . $this->db->q($text) . ',
					"' . (time() + $this->cf_gc_maxlifetime) . '"
				)
				ON DUPLICATE KEY UPDATE
					session_data = VALUES(session_data),
					session_expire = VALUES(session_expire)
			');

		// $this->db->affected_rows - 2 on update, 1 on insert

		return true;
	}

	protected function store_gc()
	{
		$this->db->sql_query('
			DELETE FROM
				' . $this->cf_dbal_table_name . '
			WHERE
				session_expire < "' . time() . '"
		');

		# Ut::dbg('gc', $this->db->affected_rows);

		return $this->db->affected_rows;
	}

	private function lock(&$id): bool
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

		$lock = '"session_' . $id . '"';

		$res = $this->db->load_single('SELECT GET_LOCK(' . $lock . ', ' . $this->cf_dbal_lock_timeout . ') AS q');

		if (@$res['q'] == 1)
		{
			$this->lock	= $lock;
			$this->id	= $id;

			return true;
		}

		return false;
	}
}
