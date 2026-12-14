<?php

if (!defined('IN_WACKO'))
{
	exit;
}

class Diag
{
	/** @var string|null Debug console HTML stored for injection */
	private static ?string $debug_console_html = null;

	/**
	 * The memory of the process before the request of the visitor.
	 *
	 * The memory of a request of the wiki has two parts: the boot of the
	 * wiki (the configuration, the database, the classes of the engine) and
	 * the request itself (the page, the actions, the answer). The boot is
	 * the price of every request of the wiki, the request is the price of
	 * this request. The mark tells the two apart.
	 *
	 * @var array{used: int, peak: int}|null
	 */
	private static ?array $boot_memory = null;

	/**
	 * The log of the diagnostics of the wiki.
	 *
	 * Every entry holds the time of the message, the type of the message,
	 * the text of the message and the place where the message was written.
	 *
	 * NB class http saves/restores log on redirect
	 *
	 * @var array<int, array{float, int, string, string}>
	 */
	public static array $log = [];

	function __construct()
	{
		die('Diag is static');
	}

	/**
	 * Remember the memory of the process before the request of the visitor.
	 *
	 * The caller marks the boot as early as possible: the memory that the
	 * request needs above the boot is the memory of the request.
	 */
	static function mark_boot(): void
	{
		self::$boot_memory = [
			'used'	=> memory_get_usage(false),
			'peak'	=> memory_get_peak_usage(false),
		];
	}

	/**
	 * Forget the mark of the boot.
	 *
	 * The mark belongs to one request. A process that answers more than one
	 * request (the command line tools of the wiki, the tests) marks the boot
	 * again for every request.
	 */
	static function forget_boot(): void
	{
		self::$boot_memory = null;
	}

	/**
	 * The memory that the request of the visitor needed above the boot.
	 *
	 * The answer is null when the boot was not marked: the caller does not
	 * know the memory of the boot and a guess would be worse than nothing.
	 *
	 * @return array{peak: int, current: int}|null
	 */
	static function request_memory(): ?array
	{
		if (!self::$boot_memory)
		{
			return null;
		}

		return [
			'peak'		=> max(0, memory_get_peak_usage(false) - self::$boot_memory['used']),
			'current'	=> max(0, memory_get_usage(false) - self::$boot_memory['used']),
		];
	}

	// DEBUG INFO
	/**
	 * The panel of the diagnostics of the wiki.
	 *
	 * The panel reads the configuration of the wiki as an array (the keys of
	 * the configuration) and as the properties of the configuration (the log
	 * of the queries and the time that the queries took). The response layer
	 * and the engine of the wiki are handed over as they are: the worker of
	 * the end of the request knows the contract of the response layer and
	 * not the classes of the wiki.
	 *
	 * @param ArrayAccess<string, mixed>&object{query_time: float, query_log: list<array{string, float, int, string}>}	$config	The configuration of the wiki.
	 * @param mixed	$http		The response layer of the wiki.
	 * @param mixed	$engine	The engine of the wiki.
	 * @param string	$cwd		The working directory of the request.
	 */
	static function full_disclosure($config, $http, $engine, string $cwd): void
	{
		chdir($cwd);

		if ($config['debug'] >= 1
			&& !$http->is_cacheable_response()
			&& (!(isset($http->method) && str_contains($http->method, '.xml')))
			&& $http->method != 'print'
			&& $http->method != 'wordprocessor')
		{
			if (($config['debug_admin_only'] && $engine->is_admin()) || !$config['debug_admin_only'])
			{
				// [A] Program execution statistics

				$overall_time = microtime(true) - WACKO_STARTED;

				echo '<div id="debug">' .
					 '<p class="debug">Program execution statistics</p>' . "\n<ul>\n";

				// get memory usage
				//
				// The three figures answer three different questions and
				// they must not be mixed up:
				//
				// - The reserved memory is the high-water mark of the
				//   allocator of PHP: the memory that PHP has taken from the
				//   system and that it does not give back during the request.
				//   It moves in steps (2 MiB on a 64 bit system) and it is
				//   not a leak: it is the high-water mark, not the memory
				//   that the request holds at the same time.
				// - The peak of the memory that is used is the largest amount
				//   of memory that the program held at the same time.
				// - The current memory is the memory that the program holds
				//   now.
				$execmem		= memory_get_peak_usage(true);
				$execmem_used	= memory_get_peak_usage(false);
				$execmem_now	= memory_get_usage(false);
				$execbuf		= ob_get_length();

				echo "\t<li>Memory reserved (peak): "	. $engine->factor_multiples($execmem, 'binary', true, true) . "</li>\n";
				echo "\t<li>Memory used (peak): "			. $engine->factor_multiples($execmem_used, 'binary', true, true) . "</li>\n";

				// The memory of the request above the boot of the wiki:
				// the boot (the configuration, the database, the classes
				// of the engine) is the price of every request and it is
				// not the price of this request.
				if (($request_memory = Diag::request_memory()) !== null)
				{
					echo "\t<li>Memory used by the request: "	. $engine->factor_multiples($request_memory['peak'], 'binary', true, true) . "</li>\n";
				}

				if ($config['debug'] >= 3)
				{
					echo "\t<li>Memory used (current): "		. $engine->factor_multiples($execmem_now, 'binary', true, true) . "</li>\n";
					echo "\t<li>Output buffer size: "	. $engine->factor_multiples($execbuf, 'binary', true, true) . "</li>\n";
				}

				#echo "<li>UTC: " . gmdate('Y-m-d H:i:s', time()) . "</li>\n";
				echo "\t<li>Overall time taken: " . $engine->number_format($overall_time, 3) . " sec. </li>\n";

				if ($config['debug'] >= 2)
				{
					echo "\t<li>Execution time: " . $engine->number_format($overall_time - $config->query_time, 3) . " sec.</li>\n";
					echo "\t<li>SQL time: " . $engine->number_format($config->query_time, 3) . " sec.</li>\n";
				}

				if ($config['debug'] >= 3)
				{
					echo "\t<li>SQL queries: " . $engine->number_format(count($config->query_log)) . "</li>\n";
					echo "\t<li>SQL queries dump follows" .
							($config['debug_sql_threshold'] > 0
								? ' (&gt;' . $config['debug_sql_threshold'] . ' sec.)'
								: '') .
						":\n\t\t<ol>\n";

					foreach ($config->query_log as $one)
					{
						[$query, $time, $affected_rows, $backtrace] = $one;

						if ($time < $config['debug_sql_threshold'])
						{
							continue;
						}

						$bt = explode(' -> ', $backtrace);

						foreach ($bt as $i => &$frame)
						{
							if (preg_match('/load_single|load_all|sql_query/', $frame))
							{
								$bt = array_slice($bt, 0, $i);
								break;
							}
						}

						$bt = array_reverse($bt);

						if (count($bt) & 1)
						{
							$bt[] = '';
						}

						$btext = '';

						foreach (array_chunk($bt, 2) as &$chunk)
						{
							$fname = $chunk[0];
							$func = $chunk[1] ?? '';

							$btext .= '<tr><td>' . $func . NBSP . '</td><td>' . NBSP . $fname . '</td></tr>';
						}

						echo "\t";
						echo '<li class="sqllog">';
						echo str_replace(['<', '>'], ['&lt;', '&gt;'], $query) . '<br>';
						echo '[' . $engine->number_format($time, 4) . ' sec., ' . $affected_rows . ' rows';
						echo '<div class="backtrace">';
						echo '<table>' . $btext . '</table>';
						echo "</div>]</li>\n";
					}

					echo "\t\t</ol>\n\t</li>\n";
				}

				echo "</ul>\n";

				if ($config['debug'] >= 2)
				{
					// [B] Language data

					$user		= $engine->get_user();
					$lang_data	= [
						'Multilanguage: ' . 				($config['multilanguage'] == 1 ? 'true' : 'false'),
						'HTTP_ACCEPT_LANGUAGE set: ' .		(isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? 'true' : 'false'),
						'HTTP_ACCEPT_LANGUAGE value: ' .	($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''),
						'User agent language: ' .			$http->user_agent_language(),
						'User language set: ' .				(isset($user['user_lang']) ? 'true' : 'false'),
						'User language value: ' .			($user['user_lang'] ?? ''),
						'Local: ' .							$engine->lang['locale'],
						'Page language: ' .					($engine->page['page_lang'] ?? ''),
						'Config language: ' .				$config['language'],
						'User selected language: ' .		($engine->user_lang ?? ''),
					];

					echo '<p class="debug">Language data</p>' . "\n<ul>\n";

					foreach ($lang_data as $lang_item)
					{
						echo "\t<li>" . $lang_item . "</li>\n";
					}

					echo "</ul>\n";
				}

				if ($config['debug'] >= 3)
				{
					// [C] Database session

					if ($config['db_driver'] === 'pgsql' || $config['db_vendor'] === 'postgresql')
					{
						$query = "SELECT current_setting('server_encoding') AS server_encoding, "
							. "current_setting('lc_collate') AS lc_collate, "
							. "current_setting('TimeZone') AS timezone";

						if ($row = $engine->db->load_single($query, true))
						{
							echo "<p class=\"debug\">PostgreSQL session</p>\n<ul>\n";
							echo "\t<li>server_encoding: " . ($row['server_encoding'] ?? '') . "</li>\n";
							echo "\t<li>lc_collate: " . ($row['lc_collate'] ?? '') . "</li>\n";
							echo "\t<li>TimeZone: " . ($row['timezone'] ?? '') . "</li>\n";
							echo "</ul>\n";
						}
					}
					else if (!$config['is_sqlite']
						&& (in_array($config['db_driver'], ['mysqli', 'mysql_pdo'], true)
							|| in_array($config['db_vendor'], ['mysql', 'mariadb'], true)))
					{
						$query = "SHOW VARIABLES WHERE Variable_name LIKE 'character\_set\_%' OR Variable_name LIKE 'collation\_connection';";

						if ($r = $engine->db->load_all($query, true))
						{
							echo "<p class=\"debug\">MySQL character set</p>\n<ul>\n";

							foreach ($r as $charset_item)
							{
								echo "\t<li>" . $charset_item['Variable_name'] . ': ' . $charset_item['Value'] . "</li>\n";
							}

							echo "</ul>\n";
						}

						$query = 'SELECT @@GLOBAL.sql_mode, @@SESSION.sql_mode;';

						if ($r = $engine->db->load_single($query, true))
						{
							echo "<p class=\"debug\">SQL mode set</p>\n<ul>\n";
							echo "\t<li>" . 'GLOBAL' . ': ' . $r['@@GLOBAL.sql_mode'] . "</li>\n";
							echo "\t<li>" . 'SESSION' . ': ' . $r['@@SESSION.sql_mode'] . "</li>\n";
							echo "</ul>\n";
						}
					}

					// [D] Environment data

					$env_data	= [
						'session_id(): ' .		$engine->sess->id(),
						'Base URL: ' .			$config['base_url'],
						'Base Path: ' .			$config['base_path'],
						'Page cache: ' .		($config['cache']			? 'on' : 'off'),
						'SQL cache: ' .			($config['cache_sql']		? 'on' : 'off'),
						'Rewrite Mode: ' .		($config['rewrite_mode']	? 'on' : 'off'),
						'HTTP_MOD_ENV: ' .		((getenv('HTTP_MOD_ENV')		=== 'on') ? 'on' : 'off'),
						'HTTP_MOD_REWRITE: ' .	((getenv('HTTP_MOD_REWRITE')	=== 'on') ? 'on' : 'off'),
						'HTTPS: ' .				($_SERVER['HTTPS'] ?? 'off'),
						'IP-address: ' .		$http->ip,
						'SERVER_PORT: ' .		$_SERVER['SERVER_PORT'],
						'TLS: ' .				(isset($config['tls'])		? 'on' : 'off'),
						'TLS implicit: ' .		($config['tls_implicit']	? 'on' : 'off'),
						'Cookie path: ' .		$config['cookie_path'],
						# 'GZIP: ' .			(@extension_loaded('zlib') ? 'On' : 'Off'),
					];

					echo '<p class="debug">Environment data</p>' . "\n<ul>\n";

					foreach ($env_data as $env_item)
					{
						echo "\t<li>" . $env_item . "</li>\n";
					}

					echo "</ul>\n";

					// [E] Session data

					$session = $engine->sess->toArray();
					unset($session['user_profile']['password']);

					echo '<p class="debug">Session data</p>' . "\n";
					Ut::debug_print_r($session);
					Ut::debug_print_r($engine->context);

					if ($engine->is_admin())
					{
						# Ut::debug_print_r($_SERVER);
						# Ut::debug_print_r($config);
					}

					# Ut::debug_print_r($engine->page);
				}

				echo "</div >\n";
			}
		}

		self::dbg_console($engine, $config['debug'], !$http->is_cacheable_response());
	}

	// add some debug output to DEBUG file and popup-window in browser
	static function dbg(): void
	{
		static $code = [
			'BLACK'		=> 0,
			'BLUE'		=> 1,
			'GOLD'		=> 2,
			'ORANGE'	=> 3,
			'RED'		=> 4,
			'GREEN'		=> 5,
			'CYAN'		=> 6,
			'YELLOW'	=> 7,
			'PURPLE'	=> 8,
		];

		if ($args = func_get_args())
		{
			// The caller of the caller: the trace of the debugger itself is
			// not interesting for the visitor.
			$trace	= debug_backtrace();
			$frame	= (($trace[0]['file'] ?? null) === __FILE__) ? ($trace[1] ?? $trace[0]) : $trace[0];

			$dir	= dirname(__FILE__, 2) . '/';
			$callee	= str_replace($dir, '', $frame['file'] ?? '') . ':' . ($frame['line'] ?? 0);

			$type = (is_string($args[0]) && isset($code[$args[0]]))? $code[array_shift($args)] : 0;

			foreach ($args as &$arg)
			{
				if (!is_string($arg) || $arg === '' || preg_match('/[\x00-\x1f\x7f]/', $arg))
				{
					$arg = Ut::stringify($arg);
				}
			}

			static::$log[] = [
				microtime(true),
				$type,
				implode(' ', $args),
				$callee,
			];
		}
	}

	/**
	 * The console of the diagnostics of the wiki.
	 *
	 * The console is written into the DEBUG file of the wiki and, when the
	 * request asks for it, into the answer of the wiki.
	 *
	 * @param mixed	$engine	The engine of the wiki.
	 * @param mixed	$debug	The level of the diagnostics of the wiki.
	 * @param bool	$include_console	Whether the console is a part of the answer.
	 */
	private static function dbg_console(mixed $engine, mixed $debug, bool $include_console = true): void
	{
		if (!($log = static::$log))
		{
			return;
		}

		$show_console = $include_console
			&& ($debug === true || (is_numeric($debug) && (int)$debug > 0));

		// Always write to file
		$output = '';
		foreach ($log as $one)
		{
			$time = (int) $one[0];
			$output .= date('ymdHis', $time) . sprintf('.%04d ', ($one[0] - $time) * 10000)
			. $one[3] . ': ' . $one[2] . "\n";
		}
		@file_put_contents('DEBUG', $output, FILE_APPEND);

		if (!$show_console)
		{
			return;
		}

		$log_data = [];
		foreach ($log as $one)
		{
			$log_data[] = [
				'type' => (int) $one[1],
				'time' => number_format($one[0] - WACKO_STARTED, 4),
				'label' => $one[3],
				'message' => $one[2]
			];
		}

		$json_data = json_encode($log_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

		// Build complete HTML block including CSS and scripts
		$html = '<!-- Debug Console Data Present: ' . count($log_data) . ' entries -->' . "\n";
		$html .= '<div id="debug-console-data" data-log="' . Ut::html($json_data === false ? '' : $json_data) . '"></div>' . "\n";

		if (isset($engine))
		{
			// Add debug console CSS
			$html .= '<link rel="stylesheet" href="' . $engine->db->theme_url . 'css/debug-console.css"' . $engine->db->csp_nonce . '>' . "\n";

			// Add debug console JavaScript
			$html .= '<script src="' . $engine->db->base_path . 'js/core/helpers.js"' . $engine->db->csp_nonce . ' defer></script>' . "\n";
			$html .= '<script src="' . $engine->db->base_path . 'js/core/init-diag.js"' . $engine->db->csp_nonce . ' defer></script>' . "\n";
		}

		// Store in static property for later injection by the worker of the
		// end of the request
		self::$debug_console_html = $html;
	}


	/**
	 * Get debug console HTML for injection into page
	 * Called by the worker of the end of the request during shutdown
	 * @return string
	 */
	static function get_debug_console_html(): string
	{
		$html = self::$debug_console_html ?? '';
		self::$debug_console_html = null; // Clear after retrieval
		self::$log = [];

		return $html;
	}
}
