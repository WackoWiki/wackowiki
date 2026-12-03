<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The configuration of the wiki.
 *
 * The configuration lives in the array of the class, the magic accessors of
 * the class hand the keys of the configuration over as the properties of the
 * class. The keys that the class reads itself are the properties below.
 *
 * @property string	$table_prefix		The prefix of the tables of the database.
 * @property string	$base_url			The address of the wiki.
 * @property string	$base_path			The path of the wiki, relative to the address of the server.
 * @property bool	$canonical			The addresses of the wiki are the canonical ones.
 * @property bool	$rewrite_mode		The server rewrites the addresses of the wiki.
 * @property string	$cookie_prefix		The prefix of the cookies of the wiki.
 * @property string	$cookie_path		The path of the cookies of the wiki.
 * @property string	$theme				The theme of the wiki.
 * @property string	$theme_url			The address of the theme of the wiki.
 * @property string	$system_seed		The seed of the wiki: the codes of the wiki are built with it.
 * @property string	$system_seed_hash	The hash of the seed of the wiki.
 * @property string	$wacko_version		The version of the wiki.
 * @property array	$groups				The groups of the wiki: the name of the group and the ids of its members.
 * @property array	$aliases			The aliases of the groups of the wiki: the name of the group and the names of its members.
 */
class Settings extends Dbal implements ArrayAccess
{
	private $config = [];
	private $changed = [];
	private $cachefile;

	public function __construct()
	{
		$this->cachefile = Ut::join_path(CACHE_CONFIG_DIR, 'config.php');

		// retrieve and unserialize cached settings data
		clearstatcache();

		// do not read invalidated (by x-bits) or non-writable cachefile
		if (!((@fileperms($this->cachefile) & 0111)
			&& is_writable($this->cachefile)
			&& ($text = file_get_contents($this->cachefile))
			&& ($this->config = Ut::unserialize($text))))
		{
			// for config_defaults
			$found_rewrite_extension = ((function_exists('apache_get_modules') && in_array('mod_rewrite', apache_get_modules()))
										|| ((getenv('HTTP_MOD_ENV') === 'on') && (getenv('HTTP_MOD_REWRITE') === 'on')));

			require CONFIG_DEFAULTS;

			// A wiki that is not installed yet has no configuration file.
			if (!file_exists(CONFIG_FILE) || filesize(CONFIG_FILE) <= 0)
			{
				$this->config = $wacko_config_defaults;
				return; // ready for installer
			}

			require CONFIG_FILE; // TODO: check for array
			$this->config = array_merge($wacko_config_defaults, $wacko_config);

			if (!isset($this->config['wacko_version']))
			{
				return; // ready for installer
			}

			if ($this->wacko_version != WACKO_VERSION && (!$this->system_seed || strlen($this->system_seed) < 20))
			{
				die('WackoWiki fatal error: system_seed in config.php is empty or too short. Please, use 20+ *random* characters to define this variable.');
			}

			$this->system_seed_hash	= hash('sha1', $this->system_seed);
			$this->is_sqlite		= in_array($this->db_driver, ['sqlite', 'sqlite_pdo']);

			if (!RECOVERY_MODE)
			{
				// connecting to db
				parent::__construct();

				// retrieving configuration data from db
				if (!($result = $this->load_all(
					"SELECT config_name, config_value FROM {$this->table_prefix}config")))
				{
					die('Error loading WackoWiki config data: database `config` table is empty.');
				}

				foreach ($result as $row)
				{
					$this->config[$row['config_name']] = $row['config_value'];
				}

				// retrieving system user ID from db
				if (!($result = $this->load_single(
					"SELECT user_id FROM {$this->table_prefix}user WHERE user_name = 'System' LIMIT 1")))
				{
					die("Error loading WackoWiki config data: User 'System' is missing in `user` table.");
				}

				$this->config['system_user_id'] = $result['user_id'];

				// retrieving usergroups data from db
				if (!($result = $this->load_all(
						"SELECT
							g.group_name,
							u.user_id,
							u.user_name
						FROM
							{$this->table_prefix}usergroup_member gm
								INNER JOIN {$this->table_prefix}user u ON (gm.user_id = u.user_id)
								INNER JOIN {$this->table_prefix}usergroup g ON (gm.group_id = g.group_id)")))
				{
					die('Error loading WackoWiki usergroups data: database `usergroup` table is empty.');
				}

				$this->groups	= [];
				$ug				= [];

				foreach ($result as $row)
				{
					// groups array
					$this->config['groups'][$row['group_name']][] = $row['user_id'];

					$ug[$row['group_name']][] = $row['user_name'];
				}

				// legacy for ACL list
				$this->aliases = [];

				foreach ($ug as $group => $members)
				{
					$this->config['aliases'][$group] = implode('\n', $members);
				}

				$prefix = '';

				// The url of the site can be empty or malformed, the host
				// of it is then unknown.
				$host = (string) parse_url((string) $this->base_url, PHP_URL_HOST);

				foreach (explode('.', $host) as $part)
				{
					$prefix .= ucfirst(strtolower($part));
				}

				$prefix .= substr(base64_encode(hash('sha1', $this->base_url . $this->system_seed_hash, true)), 1, 6);

				$this->cookie_prefix		= preg_replace('/[^a-z\d]+/i', '', $prefix);
				$this->config['base_path']	= $this->get_base_url($this->canonical);

				// cache to file
				if ($this->wacko_version == WACKO_VERSION)
				{
					ksort($this->config, SORT_STRING);
					$text = Ut::serialize($this->config, JSON_PRETTY_PRINT);
					// unable to write cache file considered are 'turn config caching off' feature
					@file_put_contents($this->cachefile, $text);
					// mark cache as valid - set x-bits by copying r-bits in them, see fileperms() above
					@chmod($this->cachefile, CHMOD_SAFE | ((CHMOD_SAFE >> 2) & 0111));
				}
			}
		}

		parent::__construct(); // open db

		$this->rebase_url();

		// if .htaccess tell us actual info on mod_rewrite status - use it
		if (getenv('HTTP_MOD_ENV') === 'on' && AUTO_REWRITE)
		{
			$this->rewrite_mode = (getenv('HTTP_MOD_REWRITE') === 'on');
		}
	}

	// for setup/ only
	public function steal_config()
	{
		return $this->config;
	}

	public function rebase_url()
	{
		$this->theme_url	= $this->base_path . Ut::join_path(THEME_DIR, $this->theme) . '/';
		$this->cookie_path	= preg_replace('|https?://[^/]+|i', '', $this->base_url);
	}

	// { $config['ttt'] = 1; } === { $config->ttt = 1; }
	// furthermore: all [] and -> accesses - get/set/isset/unset - are identical

	#[\Override]
	public function offsetSet($i, $value): void
	{
		$this->__set($i, $value);
	}

	#[\Override]
	public function offsetExists($i): bool
	{
		return $this->__isset($i);
	}

	#[\Override]
	public function offsetUnset($i): void
	{
		$this->__unset($i);
	}

	#[\Override]
	public function offsetGet($i): mixed
	{
		return $this->__get($i);
	}

	public function __get($i)
	{
		// missing config keys must not raise a notice (see e.g. 'csp_nonce')
		return $this->config[$i] ?? null;
	}

	public function __set($i, $value)
	{
		if (!isset($this->config[$i]) || $this->config[$i] !== $value)
		{
			$this->changed[$i] = 1;
		}

		$this->config[$i] = $value;
	}

	public function __isset($i)
	{
		//return array_key_exists($i, $this->config);
		return isset($this->config[$i]);
	}

	public function __unset($i)
	{
		unset($this->config[$i]);
	}

	function invalidate_config_cache()
	{
		// we load cache only if x bits set, so clearing 0111 bits will invalidate
		// cachefile may be missing, it's perfectly normal
		@chmod($this->cachefile, CHMOD_SAFE);
	}

	function set($name, $value, $delete_cache = true)
	{
		$config[$name] = $value;
		$this->_set($config, $delete_cache);
	}

	function _set($config, $delete_cache = true)
	{
		$values = [];

		foreach ($config as $name => $value)
		{
			if (!isset($this->config[$name]) || $this->config[$name] != $value || isset($this->changed[$name]))
			{
				// The id of the row is given by the database. SQLite keeps
				// the id that is written, a row of the configuration with
				// the id 0 would break the next row with a new key.
				$values[]				= "(" . $this->q($name) . ", " . $this->q($value) . ")";
				$this->config[$name]	= $value;

				unset($this->changed[$name]);
			}
		}

		// to update existing values we use INSERT ... ON DUPLICATE KEY UPDATE
		// https://dev.mysql.com/doc/refman/8.0/en/insert-on-duplicate.html
		if ($values)
		{
			$this->sql_query(
				"INSERT INTO {$this->table_prefix}config (config_name, config_value)
					VALUES " .
						implode(', ', $values) . " " .
					(!$this->is_sqlite
						? "ON DUPLICATE KEY UPDATE
							config_name		= VALUES(config_name),
							config_value	= VALUES(config_value)"
						: "ON CONFLICT(config_name) DO UPDATE SET
							config_name		= excluded.config_name,
							config_value	= excluded.config_value"
					)
				);

			if ($delete_cache)
			{
				$this->invalidate_config_cache();
			}
		}
	}

	// CHECK WEBSITE LOCKING
	function is_locked($file = SITE_LOCK)
	{
		return str_starts_with(@file_get_contents($file), '1');
	}

	// lock the site
	// writes value to lock file
	//		file	= lock file in config folder
	function lock($file = SITE_LOCK)
	{
		$this->set_locked($file, true);
	}

	// unlock the site
	// writes value to lock file
	//		file	= lock file in config folder
	function unlock($file = SITE_LOCK)
	{
		$this->set_locked($file, false);
	}

	// lock or unlock the site
	// the state of the lock is written, it is not toggled
	function set_locked($file = SITE_LOCK, $locked = true)
	{
		@file_put_contents($file, ($locked? '1' : '0'));
	}

	// lock or unlock the site, the state of the lock is toggled
	function toggle_lock($file = SITE_LOCK)
	{
		$this->set_locked($file, !$this->is_locked($file));
	}

	// returns the full absolute or relative URL to the directory where WackoWiki is installed
	function get_base_url($absolute = null)
	{
		// The webserver of a wiki always has these values. The wiki runs
		// outside a web request too (the tools of the administrator), the
		// values are optional there.
		$server_port	= (string) ($_SERVER['SERVER_PORT'] ?? '');
		$server_name	= (string) ($_SERVER['SERVER_NAME'] ?? '');
		$script_name	= (string) ($_SERVER['SCRIPT_NAME'] ?? '');

		$base_url = ($server_port == 443
				? 'https'
				: 'http'
			) . '://' .
			$server_name .
			($server_port !== '' && !in_array($server_port, [80, 443])
				? ':' . $server_port
				: ''
			);
		$base_path = (($path = str_replace('//', '/', trim(strtr(dirname($script_name), '\\', '/'), '/')))
				? '/' . $path
				: ''
			) . '/';

		return ($absolute ? $base_url : '') . $base_path;
	}

}
