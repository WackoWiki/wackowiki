<?php

// TODO:
// + do not store session id in filename or db index - store hash instead!
// - log of IP changes and other possible security alerts
// - allocate internal unique session which lives thru lifetime of uber-session
// - do not delete old sessions, but use them as hijack pointers
// - all sids used later than ~5secs of regenerations is hijacks

/**
 * The session of the visitor.
 *
 * The data of the session lives in the array of the object: the properties of
 * the session are the magic accessors of the array (ArrayObject::ARRAY_AS_PROPS).
 * The store of the session (the store of the files, the store of the database)
 * is the class that extends this one, it holds the methods that this class
 * calls.
 *
 * @property list<array{int, string}|string>	$sticky__log		The log of the regenerations of the session.
 * @property array<string, int>	$sticky__ip		The addresses of the visitor of the session.
 * @property array<string, int>	$sticky__flash	The flash data of the session: the name of the value and its lifetime.
 * @property int		$sticky__created	The time of the creation of the session.
 * @property int		$__expire		The time of the expiry of the old session.
 * @property int		$__regenerated	The time of the last regeneration of the id of the session.
 * @property int		$__updated		The time of the last update of the session.
 * @property int		$__started		The time of the start of the session.
 * @property string	$__user_agent	The user agent of the visitor of the session.
 * @property bool	$__user_tls		The visitor of the session came through TLS.
 * @property string	$__user_ip		The address of the visitor of the session.
 * @property array<string, int|float>	$__nonces		The nonces of the session: the index of the nonce and the time of its expiry.
 * @property list<mixed>	$saved_diag_log	The diagnostics of the wiki that the session carries to the next request.
 * @property array<string, string>	$available_languages	The languages of the wiki.
 * @property array<string, string>	$httpbl		The answers of the lists of the addresses that the library of the bad behaviour reads: the address and the answer.
 * @property array<string, string>	$date_pattern	The patterns of the dates of the wiki, by the language of the visitor.
 * @property array<string, mixed>	$guest_profile	The settings of the guest of the wiki.
 * @property array<string, string>|null	$interwiki_conf	The addresses of the wikis of the interwiki map.
 * @property list<array{string, string}>	$sticky_messages	The messages of the wiki that the visitor has not seen yet.
 * @property int		$sticky_login	The number of the failed attempts to log in.
 * @property int		$admin_it_is	Whether the visitor of the request is an administrator of the wiki.
 * @property string	$sticky_goback	The name of the page that the visitor wants to go back to.
 * @property int		$xml_sitemap_update	Whether the index of the sitemap of the wiki is stale.
 * @property bool	$menu_default	Whether the menu of the visitor is the default menu of the wiki.
 * @property string	$menu_lang	The language of the menu of the visitor.
 * @property list<int>	$menu_page_id	The ids of the pages of the menu of the visitor.
 * @property list<list<mixed>>	$menu	The menu of the visitor.
 * @property array<int, bool|null>	$show_comments	Whether the visitor wants to see the comments of a page.
 * @property array<string, mixed>|null	$user_profile	The profile of the visitor of the request.
 * @property list<array{int, string, string}>	$user_trail	The pages that the visitor has visited.
 * @property int		$ap_created		The time of the creation of the session of the panel of the administration.
 * @property int		$ap_last_activity	The time of the last activity of the session of the panel of the administration.
 * @property int		$ap_failed_login_count	The number of the failed logins of the panel of the administration.
 * @property array<string, array{order: int, cat: string, status: bool}>	$ap_module	The menu of the panel of the administration.
 * @property string	$body		The body of the page that the visitor writes.
 * @property string	$title		The title of the page that the visitor writes.
 * @property string	$preview		The body of the page that the visitor previews.
 * @property int		$comment_delay	The time of the last comment of the visitor.
 * @property string	$freecap_old_title	The title of the comment that the captcha holds.
 * @property string	$freecap_old_comment	The body of the comment that the captcha holds.
 * @property string	$login_username	The name of the user that the visitor wrote in the form of the login.
 * @property int		$login_captcha	Whether the login of the visitor needs the captcha.
 * @property string	$r_user_name	The name of the user that the visitor wrote in the form of the registration.
 * @property string	$r_email		The address of the visitor that wrote in the form of the registration.
 * @property int		$registration_delay	The time of the last registration of the visitor.
 * @property string	$pi_for		The page that the index of the pages shows.
 * @property string	$pi_lang		The language of the index of the pages.
 * @property int		$pi_title		Whether the index of the pages shows the titles of the pages.
 * @property int		$pi_time		The time when the index of the pages may be shown again.
 * @property array<string, mixed>|null	$pi_letters	The letters of the index of the pages.
 * @property list<int>	$replace_set		The pages that the search and replace has chosen.
 * @property list<int>	$replace_unset	The pages that the search and replace has dropped.
 * @property int		$resync_limit	The number of the pages that the resynchronization handles.
 * @property int|null	$resync_batch	The batch of the resynchronization.
 * @property int|null	$resync_counter	The number of the pages that the resynchronization has handled.
 * @property string|null	$resync_links	The log of the resynchronization.
 * @property int		$intercom_delay	The time of the last message of the visitor to another user.
 * @property array<int, bool|null>	$show_files	Whether the visitor wants to see the files of a page.
 * @property int		$php_version	Whether the version of PHP is shown in the header of the wiki.
 * @property int|null	$sticky_login_count	The number of the failed logins of the visitor.
 * @property string	$cf_cache_limiter	The cache limiter of the session of the visitor.
 *
 * @method bool		store_open(string $prefix)
 * @method bool		store_close()
 * @method bool		store_destroy()
 * @method string|false	store_read(string $id, bool $create = false)
 * @method bool		store_write(string $id, string $text)
 * @method int		store_gc()
 *
 * @extends ArrayObject<string, mixed>
 */
abstract class Session extends ArrayObject // for concretization extend by some SessionStoreInterface'd class
{
	/**
	 * The bound of the fuzzy comparison of the user agents of the session.
	 *
	 * The cost of the fuzzy comparison of two texts grows with their length
	 * without a bound, and the user agent of the request is a text that the
	 * visitor chooses: a user agent above the bound is never compared
	 * fuzzily, the exact comparison stays the fast path of the common case.
	 */
	private const USER_AGENT_FUZZY_LIMIT = 256;

	private bool	$active					= false;
	private int		$regenerated			= 0;
	private string	$name					= '';		// NB [0-9a-zA-Z]+ -- should be short and descriptive (i.e. for users with enabled cookie warnings)
	private ?string	$id						= null;		// NB [0-9a-zA-Z,-]+
	private string	$user_agent				= '';
	private ?string	$message				= null;

	public ?string	$cf_ip					= null;		// set by http class... STS must decide on bad coupling between session & http class
	public ?bool	$cf_tls					= null;		// if !isset - must not act on these values (i.e. from freecap)

	public int		$cf_static				= 0;		// for use in e.g. captcha: do no regenerations
	public string	$cf_secret				= 'adyaiD9+255JeiskPybgisby'; // just for lulz. supply from above!
	public int		$cf_nonce_lifetime		= 7200;
	public int		$cf_prevent_replay		= 1;
	public int		$cf_gc_probability		= 2;
	public int		$cf_gc_maxlifetime		= 1440;
	public int		$cf_max_idle			= 1440;
	public int		$cf_max_session			= 7200;		// time to unconditionally destroy active session
	public int		$cf_regen_time			= 500;		// seconds between forced id regen
	public int		$cf_regen_probability	= 2;		// percentile probability of forced id regen
	public string	$cf_cookie_prefix		= '';
	public int|bool	$cf_cookie_persistent	= false;	// false, or the number of days the cookie of the session lives
	public int		$cf_cookie_lifetime		= 0;		// lifetime of the cookie in seconds which is sent to the browser. The value 0 means "until the browser is closed."
	public string	$cf_cookie_path			= '/';		// path to set in the session cookie
	public string	$cf_cookie_domain		= '';		// domain to set in the session cookie. '' for host name of the server which generated the cookie, according to cookies specification
														// .php.net - to make cookies visible on all subdomains
	public bool		$cf_cookie_secure		= false;	// cookie should only be sent over secure connections.
	public bool		$cf_cookie_httponly		= true;		// Marks the cookie as accessible only through the HTTP protocol. This means that the cookie won't be accessible by js and such
	public string	$cf_cookie_samesite		= COOKIE_SAMESITE;	// 'Strict' asserting that a particular cookie should only be sent with requests initiated from the same registrable domain
	public bool		$cf_enable_cookie_prefix = true;	// RFC 6265bis cookie prefixes (__Host-, __Secure-)
	public string	$cf_referer_check		= '';
	public string	$cf_cache_limiter		= 'none';
	public int		$cf_cache_expire		= 180*60;	// ttl for cached session pages in seconds
	public int		$cf_cache_mtime			= 0;		// should be set before start() for cache limiters


	public function __construct()
	{
		$this->register_terminator();
		parent::__construct([], parent::ARRAY_AS_PROPS);

		$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

		if (!is_string($ua))
		{
			// The agent of the visitor is a text.
			$ua = '';
		}

		if (str_contains($ua, 'Trident'))
		{
			// microsoft changing ua string anytime
			$ua = 'IE';
		}

		$this->user_agent = $ua;
	}

	/**
	 * The data of the session.
	 *
	 * @return array<string, mixed>	The values of the session, by their name.
	 */
	public function toArray(): array
	{
		return $this->getArrayCopy();
	}

	/**
	 * The value of the session that has the name.
	 *
	 * The data of the session lives in the array of the object: the property
	 * of the session is the accessor of the array. The class declares the
	 * accessors so that the analyser knows the values of the session.
	 *
	 * @param string	$name	The name of the value.
	 */
	public function __get(string $name): mixed
	{
		return $this[$name] ?? null;
	}

	/**
	 * The value of the session that has the name.
	 *
	 * @param string	$name	The name of the value.
	 * @param mixed	$value	The value.
	 */
	public function __set(string $name, mixed $value): void
	{
		$this[$name] = $value;
	}

	/**
	 * Whether the session has a value that has the name.
	 *
	 * @param string	$name	The name of the value.
	 */
	public function __isset(string $name): bool
	{
		return isset($this[$name]);
	}

	/**
	 * Forget the value of the session that has the name.
	 *
	 * @param string	$name	The name of the value.
	 */
	public function __unset(string $name): void
	{
		unset($this[$name]);
	}

	/**
	 * Register the worker that closes the session at the end of the request.
	 *
	 * Kept as a small seam so that the tests can build a session without
	 * leaving a shutdown function behind.
	 */
	protected function register_terminator(): void
	{
		register_shutdown_function([$this, 'terminator'], (string) getcwd());
	}

	// effectively destroy(true) + start()
	// or... regenerate + filter!
	public function restart(): bool
	{
		if (!$this->regenerate_id(true, 'restart'))
		{
			return false;
		}

		$this->clean_vars();
		$this->populate();

		return true;
	}

	// replace the current session id with a newly generated
	// one, create and lock new file, and keep the current session information
	protected function regenerate_id(bool $delete_old = false, string $message = ''): bool
	{
		if (headers_sent($file, $line))
		{
			trigger_error("id regeneration requested after headers flushed at $file:$line", E_USER_WARNING);
			# Ut::dbg("regeneration failed by flush at $file:$line");
		}
		else if ($this->active)
		{
			if ($this->regenerated)
			{
				// single regeneration in one session would be enough
				return true;
			}

			$now = time();
			$this->sticky__log[] = [$now, $message];

			if (count($this->sticky__log) > 15)
			{
				// The first entry of the log is the start of the session,
				// the marker stands for the entries in between and the
				// last ten entries are the recent regenerations.
				$this->sticky__log = array_merge(
					array_slice($this->sticky__log, 0, 1),
					['...'],
					array_slice($this->sticky__log, -10)
				);
			}

			// let old page live for some seconds to gather missing requests (ajax etc.)
			if (!isset($this->__expire))
			{
				$this->__expire = ($delete_old? 0 : $now + 5); // STS magic number
			}

			if ($delete_old)
			{
				// The old session must not be used any more, the data of the
				// visitor must not stay in the store of the wiki.
				$this->store_destroy();
			}
			else
			{
				$this->write_session();
			}

			unset($this->__expire);

			// and pray so it will stop.. ;)
			do
			{
				$id = $this->set_new_id();
			}
			while ($this->store_read($id) !== false);

			// create & lock new jar
			if ($this->store_read($id, true) !== '')
			{
				// error!
			}

			$this->__regenerated = $now;
			$this->regenerated = 1;

			return true;
		}

		return false;
	}

	/**
	 * Start the session of the visitor.
	 *
	 * The id of the session comes from the caller of the wiki or from the
	 * cookie of the visitor: a visitor can send anything as the value of a
	 * cookie, the id of a session is always a text.
	 *
	 * @param string|null	$name	The name of the session.
	 * @param mixed		$id		The id of the session.
	 */
	public function start(?string $name = null, mixed $id = null): bool
	{
		if ($this->active)
		{
			return true;
		}

		// allow to reuse original session name on session restarts
		if ($name || !$this->name)
		{
			// filter name
			$name = preg_replace('/[^a-zA-Z\d_\-]+/', '', $name ?? '') ?? '';

			if (!$name || ctype_digit($name))
			{
				$name = 'sesid';
			}

			$this->name = $name;
		}

		$id_from_cookie = (!$id && ($id = $this->get_cookie($this->name)));

		if ($id && $this->cf_referer_check
			&& !str_contains(Ut::text($_SERVER['HTTP_REFERER'] ?? null), $this->cf_referer_check))
		{
			$id = null;
		}

		// The id of a session is a text: a visitor can send anything as the
		// value of a cookie.
		if ($id !== null && !is_string($id))
		{
			$id = null;
		}

		if ($id && !$this->store_validate_id($id))
		{
			$id = null;
		}

		$this->store_open($this->name);

		$text = $id ? $this->store_read($id) : false;
		$data = ($text !== false) ? Ut::unserialize($text) : false;

		if (!$id || $text === false || !$data)
		{
			// here we generate new session id for utterly new, or stale/evil id offered by client
			// (or file error, per se)
			$new_id = $this->set_new_id();
			$this->regenerated = 2;

			// create & lock new jar
			if ($this->store_read($new_id, true) !== '')
			{
				// error!
			}

			$data = [];
		}
		else
		{
			// we obtained (from the user or from the cookie) perfectly valid session id..
			$this->id = $id;
			$this->regenerated = 0;

			if (!$id_from_cookie)
			{
				$this->send_cookie($this->name, $id);
			}
		}

		$this->exchangeArray($this->session_data($data));

		$this->active = true;

		$this->cache_limiter(); // TODO - why it is in the session?

		$now = time();

		if (isset($this->__started) && !$this->cf_static)
		{
			$message = '';
			$noreplay = null;

			if ($this->cf_prevent_replay && !($noreplay = $this->verify_nonce('NoReplay', $this->get_cookie($this->name . 'NoReplay'), 3)))
			{
				$message = 'replay';
				$destroy = 2;
			}
			else if (isset($this->__expire) && !$this->__expire)
			{
				$message = 'obsolete';
				$destroy = 2;
			}
			else if (isset($this->__expire) && $now > $this->__expire)
			{
				$message = 'reg_expire';
				$destroy = 2;
			}
			else if ($now - $this->__started > $this->cf_max_session)
			{
				$message = 'max_session';
				$destroy = 2;
			}
			else if ($now - $this->__updated > $this->cf_max_idle)
			{
				$message = 'max_idle';
				$destroy = 2;
			}
			else if (!$this->user_agent_matches(Ut::text($this->__user_agent)))
			{
				$message = 'ua';
				$destroy = 2;
			}
			else if (isset($this->cf_tls) && isset($this->__user_tls) && $this->cf_tls != $this->__user_tls)
			{
				$message = 'tls';
				$destroy = 2;
			}
			else if (isset($this->cf_ip) && isset($this->__user_ip) && $this->cf_ip != $this->__user_ip)
			{
				$message = 'ip';
				$destroy = 1;
				@++$this->sticky__ip[$this->__user_ip]; // strangely it works as intended :)
			}
			else if ($now - $this->__regenerated > $this->cf_regen_time || Ut::rand(0, 99) < $this->cf_regen_probability)
			{
				$destroy = 0;
			}

			// if noreplay nonce was used 2nd time - it is ajax'y fast replay, so leave all active regen stuff till more consistent time
			if ($noreplay === -1)
			{
				$this->cf_prevent_replay = 0;
				$this->regenerated = 3;
			}
			else if (isset($destroy))
			{
				$this->message = $message;
				# Ut::dbg($destroy, $message);
				$this->regenerate_id((bool) $destroy, $message);

				if ($destroy == 2)
				{
					$this->clean_vars(); // full reset
				}
			}
		}

		$this->populate();

		return $this->active;
	}

	/**
	 * The user agent of the request matches the user agent of the session.
	 *
	 * The comparison has an exact fast path (the common case: the visitor
	 * did not change the browser) and a bounded fuzzy comparison: the cost
	 * of the fuzzy comparison of two texts grows with their length without a
	 * bound, so a text above the bound is never compared fuzzily.
	 *
	 * @param string	$previous	The user agent that the session holds.
	 */
	private function user_agent_matches(string $previous): bool
	{
		if ($previous === $this->user_agent)
		{
			return true;
		}

		if (strlen($previous) > self::USER_AGENT_FUZZY_LIMIT
			|| strlen($this->user_agent) > self::USER_AGENT_FUZZY_LIMIT)
		{
			return false;
		}

		similar_text($previous, $this->user_agent, $percent);

		return $percent >= 95;
	}

	/**
	 * The data of the session, as the store of the wiki holds it.
	 *
	 * The data of a session is a map of texts: the name of a value and the
	 * value itself. A store that holds something else does not hold a
	 * session.
	 *
	 * @param mixed	$data	The data of the session.
	 *
	 * @return array<string, mixed>	The data of the session.
	 */
	private function session_data(mixed $data): array
	{
		if (!is_array($data))
		{
			return [];
		}

		$session = [];

		foreach ($data as $key => $value)
		{
			if (is_string($key))
			{
				$session[$key] = $value;
			}
		}

		return $session;
	}

	private function populate(): void
	{
		$this->prevent_replay();

		if (!isset($this->__started))
		{
			$now = time();
			isset($this->sticky__created)  ||  $this->sticky__created = $now;

			$this->__started =
			$this->__regenerated = $now;
			$this->__user_agent = $this->user_agent;
			isset($this->cf_tls)  &&  $this->__user_tls = $this->cf_tls;
			isset($this->cf_ip)   &&  $this->__user_ip  = $this->cf_ip;
		}
	}

	/**
	 * The message of the session: why the session was regenerated.
	 */
	public function message(): ?string
	{
		return $this->message;
	}

	public function active(): bool
	{
		return $this->active;
	}

	/**
	 * The id of the session.
	 *
	 * The session has no id before it is started.
	 */
	public function id(): ?string
	{
		return $this->id;
	}

	public function name(): string
	{
		return $this->name;
	}

	private function write_session(): void
	{
		$this->__updated = time();

		if ($this->id !== null)
		{
			$this->store_write($this->id, Ut::serialize($this->toArray()));
		}
	}

	// write session data, end session
	/**
	 * Write the data of the session and end the session.
	 *
	 * The method has no return type: a class that extends the session may
	 * override it (the worker of the end of the request does).
	 *
	 * @return void
	 */
	public function write_close()
	{
		if ($this->active)
		{
			$this->write_session();
			// check error!
			$this->store_close();
			$this->active = false;
		}
	}

	// our little flash data toolkit
	// set variable which can be available in this and NEXT session(s)
	// and then automagically purged
	/**
	 * Put a value into the session, the value is gone in the next request.
	 *
	 * @param string	$name		The name of the value.
	 * @param mixed	$value		The value.
	 * @param int		$lifetime	The number of the requests the value lives.
	 */
	public function set_flash(string $name, mixed $value, int $lifetime = 2): void
	{
		$this[$name] = $value;
		$this->sticky__flash[$name] = $lifetime;
	}

	// shutdown-registered worker
	/**
	 * The worker that closes the session at the end of the request.
	 *
	 * @param string	$cwd	The directory of the wiki.
	 */
	public function terminator(string $cwd): void
	{
		// expire flashdata
		if (isset($this->sticky__flash))
		{
			foreach ($this->sticky__flash as $var => $age)
			{
				if (!isset($this[$var]))
				{
					unset($this->sticky__flash[$var]);
				}
				else if (--$age <= 0)
				{
					unset($this[$var]);
					unset($this->sticky__flash[$var]);
				}
				else
				{
					$this->sticky__flash[$var] = $age;
				}
			}
		}

		// shutdown functions called with cwd == /
		// this is for Ut::dbg etc.
		chdir($cwd);

		$this->write_close();

		if (Ut::rand(0, 99) < $this->cf_gc_probability)
		{
			$this->store_gc();
			// "purged $returned expired session objects"
		}
	}

	private function prevent_replay(): void
	{
		if ($this->cf_prevent_replay)
		{
			$this->send_cookie($this->name . 'NoReplay',
				$this->create_nonce('NoReplay', $this->cf_max_session));
		}
	}

	/**
	 * The index of a nonce of the session.
	 *
	 * @param string		$action	The action the nonce belongs to.
	 * @param string|null	$code	The code of the nonce.
	 */
	private static function nonce_index(string $action, ?string $code): string
	{
		return $action . '.' . substr(base64_encode(hash('sha1', (string) $code, true)), 1, 11);
	}

	/**
	 * Create a nonce that protects a form of the wiki.
	 *
	 * @param string	$action	The action the nonce belongs to.
	 * @param int|null	$expires	The time of the expiry of the nonce, the
	 *							lifetime of the nonces of the wiki when it is
	 *							not known.
	 */
	public function create_nonce(string $action, ?int $expires = null): string
	{
		$code = Ut::random_token(11);
		$this->__nonces[self::nonce_index($action, $code)] = time() + ($expires ?: $this->cf_nonce_lifetime);
		# Ut::dbg('+++', $action, $code);
		return $code;
	}

	/**
	 * Check a nonce of the wiki.
	 *
	 * The answer is false when the nonce is unknown or expired, true when
	 * the nonce was accepted and -1 when a protected nonce was used twice.
	 *
	 * @param string		$action	The action the nonce belongs to.
	 * @param string|null	$code	The code of the nonce.
	 * @param int			$protect	The number of the seconds a protected
	 *								nonce lives.
	 *
	 * @return bool|int	The answer of the check.
	 */
	public function verify_nonce(string $action, ?string $code, int $protect = 0): bool|int
	{
		# Ut::dbg('???', $action, $code);
		if (!isset($this->__nonces) || !($nonces = $this->__nonces))
		{
			return false;
		}

		$now = time();

		foreach ($nonces as $index => $expires)
		{
			if ($expires <= $now)
			{
				unset($nonces[$index]);
			}
		}

		$index = self::nonce_index($action, $code);

		if ($ret = isset($nonces[$index]))
		{
			if ($protect)
			{
				if ((int) $nonces[$index] == $nonces[$index])
				{
					$nonces[$index] = time() + $protect + 0.01;
				}
				else
				{
					$ret = -1; // repeated usage of protected nonce
				}
			}
			else
			{
				unset($nonces[$index]);
			}
		}

		$this->__nonces = $nonces;

		return $ret;
	}

	// those two are for possible override in store methods
	protected function store_generate_id(): string
	{
		return Ut::random_token(21);
	}

	/**
	 * Check the id of a session.
	 *
	 * A visitor can send a cookie with an array as its value, the id of
	 * a session is always a string.
	 *
	 * @param mixed	$id	The id of the session.
	 */
	protected function store_validate_id(mixed $id): bool
	{
		// A visitor can send a cookie with an array as its value, the id of
		// a session is always a string.
		return is_string($id) && preg_match('/^[a-zA-Z\d]{21}$/', $id) === 1;
	}

	// clean vars on hard reset, leave sticky_ vars in place
	private function clean_vars(): void
	{
		foreach ($this->toArray() as $var => $val) // do not optimize toArray - php likes it this way
		{
			if (strncmp($var, 'sticky_', 7))
			{
				unset($this[$var]);
			}
		}
	}

	private function cache_limiter(): void
	{
		if (!headers_sent())
		{
			$age = $this->cf_cache_expire;

			switch ($this->cf_cache_limiter)
			{
				case 'public':
					// NEVER 'public' for session bearing pages: the response is
					// personalized and must not be stored by a shared cache
					$this->ww_set_response_header('Cache-Control', 'private, no-cache, max-age=0, must-revalidate');
					break;

				case 'private':
					$this->ww_set_response_header('Cache-Control', 'private, no-cache, max-age=0, must-revalidate');
					break;

				case 'private_no_expire':
					// no multi hour freshness lifetime for HTML: that is what
					// caused stale pages after login and after an edit
					$this->ww_set_response_header('Cache-Control', 'private, no-cache, max-age=0, must-revalidate');
					break;

				case 'nocache':
					$this->ww_set_response_header('Cache-Control', 'no-store, max-age=0, must-revalidate');
					return; // suppress last-modified

				default:
				case 'none':
					return;
			}

			if ($this->cf_cache_mtime > 0)
			{
				$this->ww_set_response_header('Last-Modified', Ut::http_date($this->cf_cache_mtime));
			}
		}
	}

	/**
	 * Give the session a new id.
	 *
	 * @return string	The new id of the session.
	 */
	private function set_new_id(): string
	{
		$id = $this->store_generate_id();

		$this->id = $id;
		$this->send_cookie($this->name, $id);

		return $id;
	}

	/**
	 * Get cookie value with RFC 6265bis prefix support
	 *
	 * Implements fallback chain for maximum compatibility:
	 * 1. Try with determined prefix (if feature enabled)
	 * 2. Try unprefixed (backward compatibility)
	 * 3. Try alternative prefixes (migration scenarios)
	 *
	 * @param string $name Cookie name (without prefix)
	 * @return string|null Cookie value or null
	 */
	public function get_cookie(string $name): ?string
	{
		$base_name = $this->cf_cookie_prefix . $name;

		if (!$this->cf_enable_cookie_prefix)
		{
			// Feature disabled: only look for unprefixed
			return $this->cookie_value($_COOKIE[$base_name] ?? null);
		}

		// Feature enabled: use CookiePrefix to find cookie with all fallbacks
		return $this->cookie_value(CookiePrefix::get(
			$base_name,
			(bool) $this->cf_cookie_secure,
			$this->cf_cookie_path,
			$this->cf_cookie_domain
			));
	}

	/**
	 * The value of a cookie of the wiki.
	 *
	 * A visitor can send a cookie with an array as its value, the value of a
	 * cookie of the wiki is always a string.
	 *
	 * @param mixed	$value	The value of the cookie of the visitor.
	 *
	 * @return string|null	The value of the cookie, null when the visitor
	 *						sent no cookie or a cookie that is not a text.
	 */
	private function cookie_value(mixed $value): ?string
	{
		return is_scalar($value)? (string) $value : null;
	}

	// persistent: false, or number of days (0 for config default's days)
	/**
	 * Put a cookie into the answer of the wiki.
	 *
	 * @param string		$name		The name of the cookie.
	 * @param string		$value		The value of the cookie.
	 * @param int|bool	$persistent	False, or the number of the days the
	 *									cookie of the session lives.
	 */
	public function set_cookie(string $name, string $value, int|bool $persistent = false): void
	{
		$name = $this->cf_cookie_prefix . $name;
		$expires = (($persistent !== false && $this->cf_cookie_persistent !== false)? ($persistent ?: $this->cf_cookie_persistent) * DAYSECS + time() : 0);

		$this->setcookie($name, $value, $expires);

		// Update $_COOKIE array for this request
		if ($this->cf_enable_cookie_prefix)
		{
			CookiePrefix::setLocal(
				$name,
				$value,
				(bool) $this->cf_cookie_secure,
				$this->cf_cookie_path,
				$this->cf_cookie_domain
				);
		}
		else
		{
			$_COOKIE[$name] = $value;
		}
	}

	/**
	 * Remove a cookie of the wiki from the answer.
	 *
	 * @param string	$name	The name of the cookie.
	 */
	public function delete_cookie(string $name): void
	{
		$name = $this->cf_cookie_prefix . $name;

		if ($this->cf_enable_cookie_prefix)
		{
			CookiePrefix::deleteLocal(
				$name,
				(bool) $this->cf_cookie_secure,
				$this->cf_cookie_path,
				$this->cf_cookie_domain
				);
		}
		else
		{
			unset($_COOKIE[$name]);
		}

		$this->unsetcookie($name);
	}

	/**
	 * Send a cookie of the wiki to the visitor.
	 *
	 * @param string	$name	The name of the cookie.
	 * @param string	$value	The value of the cookie.
	 */
	protected function send_cookie(string $name, string $value): void
	{
		$expires = ($this->cf_cookie_lifetime > 0? time() + $this->cf_cookie_lifetime : 0);
		$this->setcookie($this->cf_cookie_prefix . $name, $value, $expires);
	}

	// just sugar
	/**
	 * Remove a cookie of the wiki from the browser of the visitor.
	 *
	 * @param string	$name	The name of the cookie.
	 */
	public function unsetcookie(string $name): void
	{
		$this->setcookie($name);
	}

	/**
	 * Put a cookie into the answer of the wiki.
	 *
	 * @param string		$name		The name of the cookie.
	 * @param string|null	$value		The value of the cookie, null removes
	 *									the cookie.
	 * @param int			$expires	The time of the expiry of the cookie.
	 * @param string|null	$path		The path of the cookie.
	 * @param string|null	$domain	The domain of the cookie.
	 * @param bool|null	$secure	Whether the cookie is sent over a secure
	 *								connection only.
	 * @param bool|null	$httponly	Whether the cookie is accessible
	 *								through the HTTP protocol only.
	 * @param string|null	$samesite	The policy of the cross site requests.
	 *
	 * @return bool	Whether the cookie was put into the answer.
	 */
	public function setcookie(string $name, ?string $value = null, int $expires = 0, ?string $path = null, ?string $domain = null, ?bool $secure = null, ?bool $httponly = null, ?string $samesite = null): bool
	{
		if (headers_sent($file, $line))
		{
			trigger_error("cannot place session cookie $name=$value due to $file:$line", E_USER_WARNING);
			# Ut::dbg("session setcookie $name failed by $file:$line");
			return false;
		}

		$path		= $path		?? $this->cf_cookie_path;
		$domain		= $domain	?? $this->cf_cookie_domain;
		$secure		= $secure	?? $this->cf_cookie_secure;
		$httponly	= $httponly	?? $this->cf_cookie_httponly;
		$samesite	= $samesite	?? $this->cf_cookie_samesite;

		// Apply RFC 6265bis cookie prefixes if feature enabled
		// This is the single point where prefixes are applied to outgoing cookies
		if ($this->cf_enable_cookie_prefix)
		{
			$name = CookiePrefix::apply($name, (bool) $secure, $path, $domain);
		}

		// Validate prefix compliance
		if ($this->cf_enable_cookie_prefix)
		{
			$validation = CookiePrefix::validate($name, (bool) $secure, $path, $domain);
			if (!$validation['valid'])
			{
				trigger_error("Cookie configuration issue for '$name': {$validation['message']}", E_USER_WARNING);
			}
		}

		// cookie name must be rfc2616 2.2 token:
		$name = Ut::urlencode('/[\x7F\x00-\x1F\s()<>@,;:\\\\"\/\[\]?={}%]/', $name);

		$this->remove_cookie($name);

		if (Ut::is_empty($value))
		{
			$expires	= 1;
			$value		= 'deleted';
		}

		// rfc6265 4.1.1 cookie-octet
		$value = Ut::urlencode('/[\x7F-\xFF\x00-\x1F\s",;%\\\\]/', $value);

		$cookie = 'Set-Cookie: '. $name . '=' . $value;

		if ($expires > 0)
		{
			$expires = (int) $expires;
			$cookie .= '; expires=' . Ut::http_date($expires);

			// max-age cannot start with 0, as per rfc6265 4.1.1
			if (($expires -= time()) > 0)
			{
				$cookie .= '; Max-Age=' . $expires;
			}
		}

		$path		&& $cookie .= '; path=' . $path;
		$domain		&& $cookie .= '; domain=' . $domain;
		$secure		&& $cookie .= '; secure';
		$httponly	&& $cookie .= '; httponly';
		$samesite	&& $cookie .= '; SameSite=' . $samesite;

		$this->ww_add_response_header($cookie, false); // false -- add, not replace

		return true;
	}

	/**
	 * Remove the header of a cookie that is set again.
	 *
	 * The list of the headers of the response is a list of lines, not a
	 * list of names and values.
	 *
	 * @param string	$cookie	The name of the cookie.
	 */
	private function remove_cookie(string $cookie): void
	{
		if (headers_sent())
		{
			return;
		}

		$set	= 'Set-Cookie';
		$clen	= strlen($cookie);
		$found	= 0;
		$readd	= [];

		foreach ($this->ww_response_headers() as $line)
		{
			if (stripos($line, $set . ':') !== 0)
			{
				continue;
			}

			$value = trim(substr($line, strlen($set) + 1));

			if (!strncmp($value, $cookie, $clen) && substr($value, $clen, 1) == '=')
			{
				++$found;
			}
			else
			{
				$readd[] = $value;
			}
		}

		if ($found)
		{
			$this->ww_remove_response_header($set);

			foreach ($readd as $value)
			{
				$this->ww_add_response_header($set . ': ' . $value, false);
			}
		}
	}

	/**
	 * Set a response header.
	 *
	 * Kept as a small seam so that the tests of the session can record the
	 * headers without relying on a web SAPI.
	 */
	protected function ww_set_response_header(string $name, string $value): void
	{
		if (!headers_sent())
		{
			header($name . ': ' . $value, true);
		}
	}

	/**
	 * Add one complete response header line.
	 */
	protected function ww_add_response_header(string $header, bool $replace = true): void
	{
		if (!headers_sent())
		{
			header($header, $replace);
		}
	}

	/**
	 * The headers of the response.
	 *
	 * @return list<string>	The lines of the headers of the response.
	 */
	protected function ww_response_headers(): array
	{
		return headers_list();
	}

	/**
	 * Remove the headers of the response with the given name.
	 */
	protected function ww_remove_response_header(string $name): void
	{
		if (!headers_sent())
		{
			header_remove($name);
		}
	}
}
