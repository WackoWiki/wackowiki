<?php

class SessionFileStore extends Session
{
	// config options:
	public string	$cf_file_path		= '/tmp';
	public int		$cf_file_mode		= CHMOD_SAFE;	// should be 0600 in production
	public int		$cf_file_encrypt	= 1;

	/**
	 * The prefix of the files of the sessions.
	 *
	 * The prefix is null until the store is opened: the store is opened
	 * once, the prefix of the files does not change afterwards.
	 */
	private ?string $prefix = null;

	/**
	 * The file of the session that is open.
	 *
	 * @var resource|null
	 */
	private $fd = null;

	/**
	 * The id of the session that the open file belongs to.
	 */
	private ?string $fd_id = null;

	/**
	 * The name of the file of the session that is open.
	 */
	private ?string $fd_name = null;

	/**
	 * The key of the encryption of the files of the sessions.
	 */
	private ?string $cryptokey = null;

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Open the store of the sessions.
	 *
	 * @param string	$prefix	The name of the sessions of the store.
	 */
	protected function store_open(string $prefix): bool
	{
		if ($this->prefix === null && $prefix)
		{
			$dir = $this->cf_file_path;

			if (!is_writable($dir) || is_link($dir) || !is_dir($dir))
			{
				die('SessionFileStore: inaccessible directory "' . $dir . '"');
			}

			if ($this->cf_file_encrypt && extension_loaded('openssl') && extension_loaded('mbstring'))
			{
				$cookie = $prefix . 'Rands';

				$key = Ut::http64_decode((string) $this->get_cookie($cookie));

				if (!is_string($key) || mb_strlen($key, '8bit') != 64)
				{
					$key = Ut::random_bytes(64); // 32 for encryption and 32 for authentication
					$this->send_cookie($cookie, Ut::http64_encode($key));
				}

				$this->cryptokey = $key;
			}

			$this->prefix = $this->cf_cookie_prefix . $prefix;
		}

		return true;
	}

	/**
	 * Close the file of the session.
	 */
	protected function store_close(): bool
	{
		if ($this->fd)
		{
			flock($this->fd, LOCK_UN);
			fclose($this->fd);
			$this->fd = null;
		}

		return true;
	}

	/**
	 * Destroy the file of the session.
	 */
	protected function store_destroy(): bool
	{
		if ($this->fd)
		{
			// ensure no one to use destroyed cache immediately after unlock
			if ($this->fd_name !== null)
			{
				@unlink($this->fd_name);
			}

			$this->store_close();
		}

		return true;
	}

	/**
	 * Read the data of the session.
	 *
	 * @param string	$id		The id of the session.
	 * @param bool	$create	Whether the file of the session is created when
	 *						it does not exist.
	 *
	 * @return string|false	The data of the session, false when the store
	 *						does not hold the session.
	 */
	protected function store_read(string $id, bool $create = false): string|false
	{
		$fd = $this->open_file($id, $create);

		if ($fd !== null)
		{
			$stat = fstat($fd);

			if ($stat === false)
			{
				// The file of the session cannot be read: the session is empty.
				return '';
			}

			$size = $stat['size'];

			if ($size <= 0)
			{
				return '';
			}

			if (($text = fread($fd, $size)) !== false)
			{
				$text = $this->decrypt($text);
				$text && $text = gzinflate($text);
			}

			return $text;
		}
		// error

		return false;
	}

	/**
	 * Write the data of the session.
	 *
	 * @param string	$id		The id of the session.
	 * @param string	$text	The data of the session.
	 */
	protected function store_write(string $id, string $text): bool
	{
		$fd = $this->open_file($id, true);

		if ($fd !== null)
		{
			$compressed = gzdeflate($text, 9);

			if ($compressed === false)
			{
				// The data of the session cannot be compressed: it is not written.
				return false;
			}

			$text = $this->encrypt($compressed);

			$size = strlen($text);

			if (fwrite($fd, $text, $size) == $size
				&& fflush($fd))
			{
				$position = ftell($fd);

				if ($position !== false && $position >= 0 && ftruncate($fd, $position))
				{
					return true;
				}
			}
		}
		// error

		return false;
	}

	/**
	 * Remove the files of the sessions that are too old.
	 */
	protected function store_gc(): int
	{
		$lvl1 = [];
		$prefix = $this->prefix ?? '';
		$preflen = strlen($prefix);

		$files = scandir($this->cf_file_path, SCANDIR_SORT_NONE);

		if ($files === false)
		{
			return 0;
		}

		foreach ($files as $file)
		{
			if (!strncmp($file, $prefix, $preflen) && strlen($file) == $preflen + 1)
			{
				$lvl1[] = $file;
			}
		}

		shuffle($lvl1);

		$lvl2 = [];

		foreach ($lvl1 as $l1)
		{
			$l1p = Ut::join_path($this->cf_file_path, $l1);

			if ($l1p === false)
			{
				continue;
			}

			$files = scandir($l1p, SCANDIR_SORT_NONE);

			if ($files === false)
			{
				continue;
			}

			foreach ($files as $file)
			{
				if (fnmatch('[0-9a-zA-Z][0-9a-zA-Z]', $file))
				{
					$lvl2[] = $l1p . '/' . $file;
				}
			}

			if (count($lvl2) > 500) break;	// TODO magic number
		}

		shuffle($lvl2);

		$nstats = $ndels = 0;
		$past = time() - $this->cf_gc_maxlifetime;

		foreach ($lvl2 as $l2)
		{
			$stats = $dels = 0;

			$files = scandir($l2, SCANDIR_SORT_NONE);

			if ($files === false)
			{
				continue;
			}

			foreach ($files as $file)
			{
				if ($file[0] == '.') continue;
				$full = $l2 . '/' . $file;
				++$stats;
				++$nstats;

				if (filemtime($full) < $past && unlink($full))
				{
					++$dels;
					++$ndels;
				}
			}

			if ($stats == $dels)
			{
				rmdir($l2);
			}

			if ($nstats > 600 || $ndels > 100) break; // TODO magic number
		}

		# Ut::dbg('gc', $nstats, $ndels);

		return $ndels;
	}

	/**
	 * Open the file of the session and lock it.
	 *
	 * @param string	$id		The id of the session.
	 * @param bool	$create	Whether the file of the session is created when
	 *						it does not exist.
	 *
	 * @return resource|null	The file of the session, null when the file
	 *							cannot be opened.
	 */
	private function open_file(string $id, bool $create)
	{
		// check for already opened session file
		if ($this->fd && $this->fd_id === $id)
		{
			rewind($this->fd);

			return $this->fd;
		}

		$this->store_close();

		$id1 = Ut::http64_encode(hash_hmac('sha1', $id, $this->cf_secret, true));
		$fname = Ut::join_path($this->cf_file_path, ($this->prefix ?? '') . substr($id1, 0, 1), substr($id1, 1, 2), substr($id1, 3));

		if ($fname === false)
		{
			return null;
		}

		clearstatcache();

		if (@file_exists($fname))
		{
			// we REQUIRE existent session file to be writable usual file and not symlink
			if (!is_writable($fname) || is_link($fname) || !is_file($fname))
			{
				if (!$create)
				{
					return null;
				}

				// destructive fix attempt
				@unlink($fname) || @rmdir($fname);
				clearstatcache();

				if (@file_exists($fname))
				{
					// to no avail... it's OK, let's try other session id ;)
					return null;
				}
			}
		}
		else
		{
			if (!$create)
			{
				return null;
			}

			$dir = dirname($fname);

			if (@file_exists($dir))
			{
				if (!is_writable($dir) || is_link($dir) || !is_dir($dir))
				{
					// destructive fix attempt
					@unlink($dir) || @rmdir($dir);
					clearstatcache();

					if (@file_exists($dir))
					{
						return null;
					}
				}
			}

			// The directory of the file may be gone: the store creates it.
			$this->make_session_dir($dir);
		}

		// open & lock jar while trying to avoid race condition
		for ($try = 0; $try < 8; ++$try)
		{
			if (!($fd = $this->open_session_file($fname, $create)))
			{
				if (!$create)
				{
					// The file of the session is gone: the visitor gets a new
					// session, the store does not warn about it.
					break;
				}

				// The file of the session may be gone and its directory with
				// it: the store creates the directory and tries again.
				$this->make_session_dir(dirname($fname));

				continue;
			}

			if (!flock($fd, LOCK_EX))
			{
				fclose($fd);
				break;
			}

			// we need to be sure to open and lock one and only session jar
			// this race can be done by unlink/unlock/close in store_destroy
			clearstatcache();

			if (($stat0 = fstat($fd))
				&& ($stat = @stat($fname))
				&& $stat0['ino'] == $stat['ino'])
			{
				$this->fd = $fd;
				$this->fd_name = $fname;
				$this->fd_id = $id;
				@chmod($fname, $this->cf_file_mode);

				return $fd;
			}

			flock($fd, LOCK_UN);
			fclose($fd);
		}

		return null;
	}

	/**
	 * Open the file of the session.
	 *
	 * The method is a seam: the tests of the store simulate the race that
	 * the garbage collector of the store makes with the request of the
	 * visitor. The file of the session may be gone when the store opens it:
	 * the store must not warn about it, the visitor gets a new session.
	 *
	 * @param string	$fname	The name of the file of the session.
	 * @param bool	$create	Whether the file of the session is created when
	 *						it does not exist.
	 *
	 * @return resource|false	The file of the session, false when the file
	 *						cannot be opened.
	 */
	protected function open_session_file(string $fname, bool $create)
	{
		return @fopen($fname, ($create? 'c+b' : 'r+b'));
	}

	/**
	 * Create the directory of the files of the sessions.
	 *
	 * The directory of the file of a session may be gone: the garbage
	 * collector of the store removes the directories that are empty, the
	 * hand of the administrator may remove them too. The store creates the
	 * directory again, so that the session of the visitor is not lost.
	 *
	 * @param string	$dir		The directory of the files of the sessions.
	 *
	 * @return bool	Whether the store created the directory.
	 */
	private function make_session_dir(string $dir): bool
	{
		if (@file_exists($dir))
		{
			// The directory is there: the file of the session is the problem.
			return false;
		}

		$mode = ((($this->cf_file_mode >> 2) & 0111) | $this->cf_file_mode);

		if (@mkdir($dir, $mode, true))
		{
			return true;
		}

		// Another request may have created the directory in the meantime.
		return is_dir($dir);
	}

	// session store encryption	  ====================================================
	// done by Enrico Zimuel (https://github.com/ezimuel/PHP-Secure-Session)
	/**
	 * Encrypt the data of the session.
	 *
	 * @param string	$data	The data of the session.
	 */
	private function encrypt(string $data): string
	{
		if ($this->cryptokey)
		{
			$iv = Ut::random_bytes(16); // AES block size in CBC mode
			// Encryption
			$ciphertext = openssl_encrypt(
				$data,
				'AES-256-CBC',
				mb_substr($this->cryptokey, 0, 32, '8bit'),
				OPENSSL_RAW_DATA,
				$iv
			);
			// Authentication
			$hmac = hash_hmac(
				'SHA256',
				$iv . $ciphertext,
				mb_substr($this->cryptokey, 32, null, '8bit'),
				true
			);

			$data = $hmac . $iv . $ciphertext;
		}

		return $data;
	}

	/**
	 * Decrypt the data of the session.
	 *
	 * @param string	$data	The data of the session.
	 *
	 * @return string|false	The data of the session, false when the
	 *						authentication of the data failed.
	 */
	private function decrypt(string $data): string|false
	{
		if ($this->cryptokey)
		{
			$hmac		= mb_substr($data, 0, 32, '8bit');
			$iv			= mb_substr($data, 32, 16, '8bit');
			$ciphertext = mb_substr($data, 48, null, '8bit');
			// Authentication
			$hmacNew = hash_hmac(
				'SHA256',
				$iv . $ciphertext,
				mb_substr($this->cryptokey, 32, null, '8bit'),
				true
			);

			// Compare the calculated authenticator with the supplied one in
			// constant time. The calculated value is the known string.
			if (!hash_equals($hmacNew, $hmac))
			{
				return false; // authentication failed
			}

			// Decrypt
			$data = openssl_decrypt(
				$ciphertext,
				'AES-256-CBC',
				mb_substr($this->cryptokey, 0, 32, '8bit'),
				OPENSSL_RAW_DATA,
				$iv
			);
		}

		return $data;
	}
}
