<?php

// yaur -- yet another uri router

if (!defined('IN_WACKO'))
{
	exit;
}
// Import the Hashids class into the global namespace
use Hashids\Hashids;

/**
 * The router of the addresses of the wiki.
 *
 * The router turns the address of the request into the pair of page and
 * method that the wiki runs. The rules of the router live in the file
 * src/config/router.conf: they are read once and then cached.
 *
 * @phpstan-type RouterAction array{string, string|int, string, string, string|int}
 * @phpstan-type RouterRule array{?string, list<RouterAction>, int}
 * @phpstan-type RouterConfig list<RouterRule>
 * @phpstan-type RouterEnv array<string, array<string|int, mixed>>
 */
class UriRouter
{
	const CODE_VERSION	= 3; // to not read incompatible cached data
	const GLOBALS		= ['G' => '_GET', 'P' => '_POST', 'S' => '_SERVER'];

	/**
	 * The rules of the router.
	 *
	 * @var RouterConfig
	 */
	private array $config		= [];

	/**
	 * The decoder of the hash identifiers of the wiki.
	 */
	private ?Hashids $hashids = null;

	/**
	 * The configuration of the wiki.
	 *
	 * The property carries no native type: the tests of the wiki put their
	 * own double of the configuration in it.
	 *
	 * @var Settings
	 */
	private $db;

	/**
	 * The response layer of the wiki.
	 *
	 * The property carries no native type: the tests of the wiki put their
	 * own double of the response layer in it.
	 *
	 * @var Http
	 */
	private $http;

	/**
	 * The router of the addresses of the wiki.
	 *
	 * @param Settings	$db		The configuration of the wiki.
	 * @param Http		$http	The response layer of the wiki.
	 */
	public function __construct(&$db, &$http)
	{
		$this->db	= & $db;
		$this->http	= & $http;

		$conf_file	= Ut::file_path(CONFIG_DIR, 'router.conf');
		$cache_file	= Ut::file_path(CACHE_CONFIG_DIR, 'router.conf');

		clearstatcache();

		if (!($conftime = @filemtime($conf_file)))
		{
			$this->aband($conf_file . ' not found');
		}

		$config = $this->cached_config($cache_file, $conftime);

		if ($config === null)
		{
			// gather all method handlers available for {method} macro
			$methods = [];

			foreach (Ut::file_glob(HANDLER_DIR, '*/[!_]*.php') as $method)
			{
				$methods[] = pathinfo($method, PATHINFO_FILENAME);
			}

			# Ut::dbg('methods', $methods);

			$config = $this->read_config($conf_file, ['method' => implode('|', $methods)]);

			// cache to file
			$text = Ut::serialize(array_merge([self::CODE_VERSION], $config));
			// unable to write cache file considered are 'turn config caching off' feature
			@file_put_contents($cache_file, $text);
			@chmod($cache_file, CHMOD_SAFE);
		}

		$this->config = $config;
	}

	/**
	 * The rules of the router, applied to the request.
	 *
	 * The variables of the router are the ones that the rules of the router
	 * build: the rules may change the superglobals of the request, the
	 * changes are written back when the routing succeeds.
	 *
	 * @param array<string, mixed>	$vars	The variables of the router.
	 *
	 * @return array<string, mixed>	The variables of the router.
	 */
	public function run(array $vars = []): array
	{
		// predefined vars
		$vars['_uri']		= explode('?', $this->http->request_uri)[0];
		$vars['_method']	= $_SERVER['REQUEST_METHOD'] ?? '';
		$vars['_rewrite']	= $this->db->rewrite_mode;
		$vars['_tls']		= $this->http->tls_session;
		$vars['_ip']		= $this->http->ip;

		// populate router's environment
		$env = [
			'vars'		=> $vars,
			'_GET'		=> $_GET,
			'_POST'		=> $_POST,
			'_SERVER'	=> $_SERVER,
		];

		# Ut::dbg(array_diff_key($env, ['_SERVER' => 0]));
		$changed = $this->route($env);
		# Ut::dbg('->', array_diff_key($env, ['_SERVER' => 0]));

		// the variables of the router are named: their names are the keys of
		// the environment that holds them
		$vars = [];

		foreach ($env['vars'] as $name => $value)
		{
			$vars[(string) $name] = $value;
		}

		if ($vars['_ok'] ?? false)
		{
			// backpatch changes into http superglobals
			foreach ($changed as $varname => $patch)
			{
				if (in_array($varname, self::GLOBALS, true))
				{
					foreach ($patch as $varidx => $val)
					{
						self::patch_global($varname, $varidx, $val);
					}
				}
			}
			# Ut::dbg('_GET', $_GET);
		}

		return $vars;
	}

	/**
	 * Write a changed value into the superglobal that the router changed.
	 *
	 * @param string		$varname	The name of the superglobal.
	 * @param string|int	$varidx		The name of the parameter.
	 * @param mixed		$value		The value of the parameter, null removes it.
	 */
	private static function patch_global(string $varname, string|int $varidx, mixed $value): void
	{
		if ($varname === '_GET')
		{
			if ($value === null)
			{
				unset($_GET[$varidx]);
			}
			else
			{
				$_GET[$varidx] = $value;
			}

			return;
		}

		if ($varname === '_POST')
		{
			if ($value === null)
			{
				unset($_POST[$varidx]);
			}
			else
			{
				$_POST[$varidx] = $value;
			}

			return;
		}

		if ($value === null)
		{
			unset($_SERVER[$varidx]);
		}
		else
		{
			$_SERVER[$varidx] = $value;
		}
	}

	/**
	 * The rules of the router, as they were cached.
	 *
	 * The file of the cache is a file of the disk: its content is not
	 * trusted, it is checked before it is used.
	 *
	 * @param string	$cache_file	The file of the cache of the rules.
	 * @param int		$conftime		The time of the file of the configuration.
	 *
	 * @return RouterConfig|null	The rules of the router, null when the cache cannot be used.
	 */
	private function cached_config(string $cache_file, int $conftime): ?array
	{
		// do not read stale or non-writable cachefile
		if (@filemtime($cache_file) < $conftime
			|| !is_writable($cache_file)
			|| !($text = file_get_contents($cache_file)))
		{
			return null;
		}

		$cached = Ut::unserialize($text);

		if (!is_array($cached))
		{
			return null;
		}

		$version = array_shift($cached);

		if ($version != self::CODE_VERSION)
		{
			return null;
		}

		return self::valid_config($cached);
	}

	/**
	 * The rules of the router, as they were read from the cache.
	 *
	 * @param array<mixed>	$cached	The rules of the cache.
	 *
	 * @return RouterConfig|null	The rules of the router, null when the cache does not hold rules.
	 */
	private static function valid_config(array $cached): ?array
	{
		$config = [];

		foreach ($cached as $rule)
		{
			if (!is_array($rule) || count($rule) !== 3)
			{
				return null;
			}

			$regex		= $rule[0] ?? null;
			$actions	= $rule[1] ?? null;
			$lineno		= $rule[2] ?? null;

			if ($regex !== null && !is_string($regex))
			{
				return null;
			}

			if (!is_int($lineno) || !is_array($actions))
			{
				return null;
			}

			$list = [];

			foreach ($actions as $action)
			{
				if (!is_array($action) || count($action) !== 5)
				{
					return null;
				}

				$varname	= $action[0] ?? null;
				$varidx		= $action[1] ?? null;
				$func		= $action[2] ?? null;
				$op			= $action[3] ?? null;
				$val		= $action[4] ?? null;

				if (!is_string($varname) || !is_string($func) || !is_string($op)
					|| !(is_int($varidx) || is_string($varidx))
					|| !(is_int($val) || is_string($val)))
				{
					return null;
				}

				$list[] = [$varname, $varidx, $func, $op, $val];
			}

			$config[] = [$regex, $list, $lineno];
		}

		return $config;
	}

	/**
	 * The rules of the router, applied to the environment of the request.
	 *
	 * The rules are applied one after the other: the rule that matches and
	 * that does not fail wins. A rule that fails leaves the environment of
	 * the request as it was before the rule.
	 *
	 * @param RouterEnv	$env	The environment of the request.
	 *
	 * @return array<string, array<string|int, mixed>> The changes of the superglobals of the request.
	 */
	private function route(array &$env): array
	{
		$match = 0;
		$changed = [];

		foreach ($this->config as $line)
		{
			[$regex, $actions, $lineno] = $line;

			$err = -1;

			if ($regex? ($err = preg_match($regex, self::request_uri($env), $match)) : $match)
			{
				if ($err == 1)
				{
					$env['match'] = $match;
				}

				$backtrack = $env;
				$backtrack_changed = $changed;
				$env['sub'] = [];
				$failed = false;

				foreach ($env['match'] ?? [] as $var => $val)
				{
					if (preg_match('#\D#', (string) $var))
					{
						[$varname, $varidx] = $this->parse_var((string) $var);
						$env[$varname][$varidx] = $val;
						$changed[$varname][$varidx] = $val;
					}
				}

				$env['vars']['_line'] = $lineno;

				foreach ($actions as $action)
				{
					[$varname, $varidx, $func, $op, $val] = $action;

					if ($op == '?=' && isset($env[$varname][$varidx])) // assign if unset
					{
						continue;
					}

					if ($op == '-') // unset
					{
						unset($env[$varname][$varidx]);
						$changed[$varname][$varidx] = null;
						continue;
					}

					// substitute vars into value
					if (str_contains((string) $val, '$'))
					{
						$value = preg_replace_callback('#@?(\$[a-j\d])|@?\$\{([\w&]+)\}|\$\$|\$\@#',
							function ($x) use (&$env, &$failed)
							{
								if ($x[0] == '$$' || $x[0] == '$@')
								{
									return $x[0][1];
								}

								$first = $x[1] ?? '';
								$name = ($first !== '')? $first : ($x[2] ?? '');

								[$varname, $varidx] = $this->parse_var($name);

								$value = self::env_text($env, $varname, $varidx);

								if ($value !== null)
								{
									return $value;
								}

								if ($x[0][0] == '@')
								{
									return '';
								}

								$failed = true;

								return '';
							}, (string) $val);

						if ($failed)
						{
							break; // substitution failed - unset var used
						}

						$val = $value ?? '';
					}

					// assignments
					if ($op == '!' || $op == '?=' || $op == '=')
					{
						if ($varname == 'vars' && $varidx == 'dbg')
						{
							Diag::dbg('urirouter:', $lineno, $val);
							continue;
						}

						$val = match ($func)
						{
							'tolower'	=> strtolower((string) $val),
							'toupper'	=> strtoupper((string) $val),
							'int'		=> (int)$val,
							default		=> $val,
						};

						$env[$varname][$varidx] = $val;
						$changed[$varname][$varidx] = $val;
						continue;
					}

					// read var for comparison
					if (isset($env[$varname][$varidx]))
					{
						$var = $env[$varname][$varidx];
					}
					else
					{
						$failed = true;
						break;	// fail - unset var
					}

					// pre-comparison func
					switch ($func)
					{
						case 'int':
							$var = Ut::integer($var);
							$val = Ut::integer($val);
							break;
					}

					$ok = 0;
					switch ($op)
					{
						case '?': // isset
							$ok = 1;
							break;

						case '~':
						case '!~':
							$exp = explode(':', (string) $val, 2);
							$match2 = [];

							if ($exp[0] == 'hashid')
							{
								$seed = $this->config('hashid_seed');
								$seed = is_string($seed) ? $seed : '';

								if ($this->hashids === null)
								{
									$this->hashids = new Hashids($seed);
								}

								$decoded = $this->hashids->decode(preg_replace('#[^a-zA-Z\d]+#', '', Ut::text($var)) ?? '');
								$ids = array_map(static fn (int $id): string => (string) $id, $decoded);

								if (($n = count($ids)) == Ut::integer($exp[1] ?? null) + 1)
								{
									$match2 = array_slice($ids, 0, $n - 1);
									$hash = ($n == 2)? $ids[0] . $seed : implode($seed, $match2);
									$cksum = 0;
									sscanf(hash('sha1', $hash), '%7x', $cksum);

									if ($ids[$n - 1] == $cksum)
									{
										$ok = 1;
									}
								}
							}
							else
							{
								$ok = preg_match(Ut::text($val), Ut::text($var), $match2);
							}

							if ($ok && $op == '~')
							{
								$env['sub'] = $match2;
							}

							$ok = ((bool) $ok) === ($op == '~');
							break;

						case '==':
							$ok = ($var == $val);
							break;

						case '!=':
							$ok = ($var != $val);
							break;

						case '<':
							$ok = ($var < $val);
							break;

						case '>':
							$ok = ($var > $val);
							break;

						case '>=':
							$ok = ($var >= $val);
							break;

						case '<=':
							$ok = ($var <= $val);
							break;
					}

					if (!$ok)
					{
						$failed = true;
						break;
					}
				}

				if ($failed)
				{
					$env = $backtrack; // failed rule
					$changed = $backtrack_changed;
				}
				else if ($env['vars']['_ok'] ?? false)
				{
					return $changed;
				}
				else if ($env['vars']['_next'] ?? false)
				{
					$env['vars']['_next'] = 0;
					$match = 0;
				}
			}
			else if ($err === false)
			{
				$this->aband('regex match failed: ' . $regex);
			}
			else
			{
				$match = 0;
			}
		}

		$env['vars']['_ok'] = false;

		return $changed;
	}

	/**
	 * The address of the request that the rules of the router match.
	 *
	 * @param RouterEnv	$env	The environment of the request.
	 *
	 * @return string	The address of the request.
	 */
	private static function request_uri(array $env): string
	{
		$uri = $env['vars']['_uri'] ?? '';

		return is_string($uri) ? $uri : '';
	}

	/**
	 * The value of a key of the configuration of the wiki.
	 *
	 * The keys of the configuration that the list of the properties of the
	 * settings of the wiki does not hold are read by their name.
	 *
	 * @param string	$key	The name of the key.
	 *
	 * @return mixed	The value of the key.
	 */
	private function config(string $key): mixed
	{
		return $this->db->{$key};
	}

	/**
	 * The rules of the router, as they are written in the file of the configuration.
	 *
	 * @param string					$file		The file of the configuration of the router.
	 * @param array<string, string>	$re_place	The macros of the rules.
	 *
	 * @return RouterConfig	The rules of the router.
	 */
	private function read_config(string $file, array $re_place): array
	{
		$lineno = 0;
		$config = [];

		foreach (file($file) ?: [] as $line)
		{
			$prefix = $file . ':' . ++$lineno . ': ';

			// define {} macros
			if (preg_match('/^\s*define\s*\{([^}\s]*)\}\s*(\S+)/', $line, $match))
			{
				$re_place[$match[1]] = $match[2];
				continue;
			}

			$line = preg_split('/[\s]+/', $line) ?: [];

			// remove //-comments
			$nf = count($line);
			foreach ($line as $i => $one)
			{
				if (!strncmp($one, '//', 2))
				{
					$nf = $i;
					break;
				}
			}

			// remove trailing empty field
			while ($nf && !($line[$nf - 1] ?? ''))
			{
				--$nf;
			}

			if ($nf)
			{
				// replace {...} tags
				$regex = preg_replace_callback('#\{((\w+?)[:=])?([^}\d]*)\}#',
					function ($x) use (&$re_place)
					{
						$key = strtolower($x[3]);
						$repl = isset($re_place[$key])? $re_place[$key] : '';

						if ($repl !== '')
						{
							return '(' . (empty($x[2])? '' : '?P<' . $x[2] . '>') . $repl . ')';
						}

						return $x[0];
					}, $line[0]);

				// check main regex for validity
				if ($regex && @preg_match($regex, '') === false)
				{
					$this->aband($prefix . 'invalid regex ' . $regex);
				}

				// compile
				$actions = [];
				foreach (array_slice($line, 1, $nf - 1) as &$one)
				{
					if (!preg_match('#^(\$[a-j\d]|[\w&]+)(:(\w+))?(\?=?|==?|![~=]?|[<>]=|[-=~<>])(.*)$#', $one, $match))
					{
						$this->aband($prefix . 'invalid action "' . $one . '"');
					}

					$var = $match[1];
					$func = $match[3];
					$op = $match[4];
					$val = $match[5];

					// the operators that ask for the absence of a variable do not
					// take a function
					if ($match[2] == '!' || $match[2] == '-' || $match[2] == '?')
					{
						if ($match[3] !== '')
						{
							$this->aband($prefix . 'invalid action "' . $one . '"');
						}
					}

					if (($op == '~' || $op == '!~')
						&& !(preg_match('/^(hashid:[1-9])$/', $val) || @preg_match($val, '') !== false))
					{
						$this->aband($prefix . 'invalid pattern ' . $val);
					}

					if ($op == '!')
					{
						$val = 1;
					}

					[$varname, $varidx] = $this->parse_var($var);

					$actions[] = [$varname, $varidx, $func, $op, $val];
				}
				unset($one);

				$config[] = [$regex, $actions, $lineno];
			}
		}

		if (!$config)
		{
			$this->aband($file . ': empty config');
		}

		if (!$config[0][0])
		{
			$this->aband($file . ':' . $config[0][2] . ': first rule must have regex');
		}

		return $config;
	}

	/**
	 * The text of a value of the environment of the router.
	 *
	 * @param RouterEnv		$env		The environment of the request.
	 * @param string			$varname	The name of the variable.
	 * @param string|int		$varidx		The name of the parameter.
	 */
	private static function env_text(array $env, string $varname, string|int $varidx): ?string
	{
		$container = $env[$varname] ?? null;

		if (!is_array($container) || !isset($container[$varidx]))
		{
			return null;
		}

		return Ut::text($container[$varidx]);
	}

	/**
	 * The name of the variable of a rule and the name of its key.
	 *
	 * @param string	$var	The name of the variable, as it is written in the rule.
	 *
	 * @return array{string, string|int}	The name of the variable and the name of its key.
	 */
	private function parse_var(string $var): array
	{
		$first = $var[0] ?? '';
		$second = $var[1] ?? '';

		if ($first == '$' && ctype_digit($second))
		{
			$varidx = (int) $second;
			$varname = 'match';
		}
		else if ($first == '$')
		{
			$varidx = ord($second) - ord('a');
			$varname = 'sub'; // submatch
		}
		else if (isset(self::GLOBALS[$first]))
		{
			$varname = self::GLOBALS[$first];
			$varidx = substr($var, 1);	 // _GET/etc vars
		}
		else
		{
			$varidx = $var;
			$varname = 'vars';
		}

		return [$varname, $varidx];
	}

	/**
	 * Give up: the router cannot work without a rule.
	 *
	 * @param string $str The reason of the failure.
	 */
	private function aband(string $str): never
	{
		die('urirouter: ' . $str . "\n");
	}
}
