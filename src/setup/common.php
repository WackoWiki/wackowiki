<?php

// setup header
/**
 * The hidden fields of the configuration of the installer.
 *
 * @param mixed	$config_parameters	The values of the configuration.
 * @param bool	$show				Whether the fields are shown or answered.
 *
 * @return string|null	The fields of the configuration, nothing when they are shown.
 */
function write_config_hidden_nodes(mixed $config_parameters, bool $show = true): ?string
{
	if (!is_array($config_parameters))
	{
		return null;
	}

	$nodes = '';

	foreach ($config_parameters as $key => $value)
	{
		if (is_array($value))
		{
			$value = implode(',', Ut::string_array($value));
		}

		$nodes .= "\t" . '<input type="hidden" name="config[' . Ut::html(Ut::text($key)) . ']" value="' . Ut::html(Ut::text($value)) . '">' . "\n";
	}

	if ($show)
	{
		echo $nodes;

		return null;
	}

	return $nodes;
}

function output_error(string $error_text = ''): void
{
	echo '<ul class="install_error"><li>' . $error_text . '</li></ul>' . "\n";
}

/**
 * The name of the database of the wiki and the version that the wiki needs.
 *
 * The server of the database reports its version with the name of the
 * database in it: a server of MariaDB reports a version like
 * "10.6.17-MariaDB-1:10.6.17+maria~ubu2204". The name of the database
 * decides the version that the wiki needs: the two databases do not have
 * the same history.
 *
 * @param string $version The version that the server of the database reports.
 *
 * @return array{0: string, 1: string}	The name of the database and the version that it needs.
 */
function installer_database_type(string $version): array
{
	$is_mariadb = (bool) preg_match('/MariaDB/', $version);

	return $is_mariadb
		? ['MariaDB', DB_MIN_VERSION['mariadb']]
		: ['MySQL', DB_MIN_VERSION['mysql']];
}

/**
 * The drivers that the database page may offer for this installation.
 *
 * An upgrade stays in the family of its current database. The extension is
 * checked by the page itself, which also makes this list usable by tests on
 * a host without every PDO extension.
 *
 * @param array<string, mixed> $config The configuration of the installer.
 * @return list<array{0: string, 1: string, 2: string}> The extension, the
 *		driver of the configuration and the label of every candidate.
 */
function installer_database_drivers(array $config): array
{
	$pgsql	= ($config['db_driver'] ?? '') === 'pgsql'
		|| ($config['db_vendor'] ?? '') === 'postgresql';
	$sqlite	= !empty($config['is_sqlite'])
		|| in_array($config['db_driver'] ?? '', ['sqlite', 'sqlite_pdo'], true);

	if (empty($config['is_update']))
	{
		return [
			['mysqli',		'mysqli',		'MySQLi (' . _t('Recommended') . ')'],
			['pdo_mysql',	'mysql_pdo',	'PDO MySQL'],
			['pdo_pgsql',	'pgsql',		'PDO PostgreSQL'],
			['pdo_sqlite',	'sqlite_pdo',	'PDO SQLite'],
			['sqlite',		'sqlite',		'SQLite'],
		];
	}

	if ($pgsql)
	{
		return [['pdo_pgsql', 'pgsql', 'PDO PostgreSQL']];
	}

	if ($sqlite)
	{
		return [
			['pdo_sqlite',	'sqlite_pdo',	'PDO SQLite'],
			['sqlite',		'sqlite',		'SQLite'],
		];
	}

	return [
		['mysqli',		'mysqli',		'MySQLi (' . _t('Recommended') . ')'],
		['pdo_mysql',	'mysql_pdo',	'PDO MySQL'],
	];
}

/**
 * Whether PDO can actually open a driver, including builds that compile the
 * driver statically instead of reporting a separate PHP extension.
 */
function installer_pdo_driver_available(string $driver): bool
{
	return extension_loaded('pdo') && in_array($driver, PDO::getAvailableDrivers(), true);
}

/**
 * The data source name of a PDO connection of the installer.
 *
 * @param array<string, mixed> $config The configuration of the installer.
 */
function installer_database_dsn(array $config): string
{
	$driver = Ut::text($config['db_driver'] ?? '');
	$port	= trim(Ut::text($config['db_port'] ?? ''));
	$host	= Ut::text($config['db_host'] ?? '');
	$name	= Ut::text($config['db_name'] ?? '');
	$charset = Ut::text($config['db_charset'] ?? '');
	$sslmode = Ut::text($config['db_sslmode'] ?? '');

	if ($driver === 'pgsql' && $port === '')
	{
		$port = '5432';
	}

	return match ($driver)
	{
		'mysql_pdo'		=> 'mysql:host=' . $host
			. ($port !== '' ? ';port=' . $port : '')
			. ';dbname=' . $name
			. ($charset !== '' ? ';charset=' . $charset : ''),
		'pgsql'			=> 'pgsql:host=' . $host
			. ';port=' . $port
			. ';dbname=' . $name
			. (in_array($sslmode, ['disable', 'allow', 'prefer', 'require', 'verify-ca', 'verify-full'], true)
				? ';sslmode=' . $sslmode
				: ''),
		'sqlite_pdo'	=> 'sqlite:' . $name,
		default			=> '',
	};
}

/**
 * PostgreSQL folds unquoted identifiers to lower case. Keeping the prefix
 * lower-case ASCII also makes it safe in the catalogue queries of the
 * installer. Twenty-five bytes leave room for the longest prefixed index
 * name within PostgreSQL's 63-byte identifier limit.
 */
function check_pgsql_table_prefix(mixed $prefix): bool
{
	return is_string($prefix) && preg_match('/\A[a-z0-9_]{1,25}\z/', $prefix) === 1;
}

/**
 * The session guarantees of a database connection of the installer.
 *
 * @return list<string>
 */
function installer_session_statements(string $driver): array
{
	if ($driver !== 'pgsql')
	{
		return [];
	}

	return [
		"SET client_encoding = 'UTF8'",
		"SET TIME ZONE 'UTC'",
		'SET standard_conforming_strings = on',
	];
}

/**
 * Normalize the values that have no meaning as MySQL settings on
 * PostgreSQL. The connection itself sets the UTF-8 client encoding.
 *
 * @param array<string, mixed> $config The configuration of the installer.
 * @return array<string, mixed>
 */
function normalize_pgsql_config(array $config): array
{
	$config['db_port']		= trim(Ut::text($config['db_port'] ?? '')) ?: '5432';
	$config['db_charset']	= '';
	$config['db_collation']	= '';
	$config['db_engine']	= 'PostgreSQL';
	$config['db_vendor']	= 'postgresql';
	$config['sql_mode']		= 0;
	$config['db_sslmode']	= in_array(Ut::text($config['db_sslmode'] ?? ''), ['disable', 'allow', 'prefer', 'require', 'verify-ca', 'verify-full'], true)
		? Ut::text($config['db_sslmode'] ?? '')
		: '';

	return $config;
}

// Draws a tick or cross next to a result
function output_image(bool $ok): string
{
	global $base_path;

	$text = $ok ? _t('OK') : _t('Problem');

	return '<img src="' . Ut::html(Ut::text($base_path)) . 'image/spacer.png" width="20" height="20" alt="' . Ut::html($text) . '" title="' . Ut::html($text) . '" class="tickcross ' . ($ok ? 'tick' : 'cross') . '">';
}

// negotiate language with user's browser
function user_agent_language(): string
{
	global $config;
	$lang = Ut::text(Ut::array($config)['language'] ?? 'en');

	if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE']))
	{
		$lang_list = available_languages();

		// https://www.rfc-editor.org/rfc/rfc9110.html#section-12.5.4
		preg_match_all('/([[:alpha:]]{1,8})(-([[:alpha:]|-]{1,8}))?' .
			'(\s*;\s*q\s*=\s*(1\.0{0,3}|0\.\d{0,3}))?\s*(,|$)/',
			strtolower(Ut::text($_SERVER['HTTP_ACCEPT_LANGUAGE'])),
			$matches, PREG_SET_ORDER);

		$best = 0;

		foreach ($matches as $i)
		{
			$want1 = $want2 = $i[1];

			if ($i[3])
			{
				$want2 = $want1 . '-' . $i[3];
			}

			$q = ($i[5] !== '')? (float)$i[5] : 1;

			if (in_array($want2, $lang_list) && $q > $best)
			{
				$lang = $want2;
				$best = $q;
			}
			else if (in_array($want1, $lang_list) && $q * 0.9 > $best)
			{
				$lang = $want1;
				$best = $q * 0.9;
			}
		}
	}

	return $lang;
}

// TODO: similar function in Http class
// site config
/**
 * The languages of the wiki.
 *
 * @return list<string>	The names of the languages.
 */
function available_languages(): array
{
	$lang_list = [];

	if ($handle = opendir('lang'))
	{
		while (false !== ($file = readdir($handle)))
		{
			if (   $file != '.'
				&& $file != '..'
				&& $file != 'wacko.all.php'
				&& !is_dir('lang/' . $file)
				&& 1 == preg_match('/^wacko\.(.*?)\.php$/', $file, $match))
			{
				$lang_list[] = $match[1];
			}
		}

		closedir($handle);
	}

	sort($lang_list, SORT_STRING);

	return $lang_list;
}

/**
 * Normalize one message set of the installer.
 *
 * @return array<string, mixed>	The messages with named keys.
 */
function installer_message_set(mixed $messages): array
{
	$set = [];

	foreach (Ut::array($messages) as $name => $message)
	{
		$set[Ut::text($name)] = $message;
	}

	return $set;
}

/**
 * The messages of the installer in the language of the visitor.
 *
 * @param mixed	$iso	The name of the language.
 *
 * @return array<string, array<string, mixed>>	The messages of the languages.
 */
function set_language(mixed $iso): array
{
	// The message files are read into the scope of this function, every
	// call gets its own copy. A second call has to return the messages of
	// the language that was asked for and not the ones of the first call.
	$lang_all = [];
	$x = [];

	require 'setup/lang/installer.all.php';

	$lang_all = installer_message_set($lang_all);

	// The language file name is built from $iso - never allow path separators
	// or any other unexpected characters here.
	if (!is_string($iso) || !preg_match('/^[a-z]{2}(-[a-z]{2})?$/', $iso))
	{
		$iso = 'en';
	}

	$lang = [];

	require 'setup/lang/installer.' . $iso . '.php';

	$x[$iso] = installer_message_set(array_merge($lang, $lang_all));

	if ($iso != 'en')
	{
		$lang = [];

		require 'setup/lang/installer.en.php';

		$x['en'] = installer_message_set(array_merge($lang, $lang_all));
	}

	return $x;
}

/**
 * The message of the installer in the language of the visitor.
 *
 * The message sets of the installer (the list of the languages, the default
 * pages of the wiki) are not messages: they are read with _t_set().
 *
 * @param string $name The name of the message.
 *
 * @return string The message of the installer, an empty string when the
 *                installer knows no message of that name.
 */
function _t(string $name): string
{
	global $config, $translation;

	$config = Ut::array($config);
	$translation = Ut::array($translation);
	$lang = Ut::text($config['language'] ?? 'en');
	$messages = Ut::array($translation[$lang] ?? null);

	if (isset($messages[$name]))
	{
		$text = $messages[$name];

		return is_string($text) ? $text : '';
	}

	// fall back to English
	if ($lang != 'en')
	{
		$messages = Ut::array($translation['en'] ?? null);

		if (isset($messages[$name]))
		{
			$text = $messages[$name];

			return is_string($text) ? $text : '';
		}
	}

	return '';
}

/**
 * The message set of the installer in the language of the visitor.
 *
 * @param string $name The name of the message set.
 *
 * @return array<string, mixed> The message set of the installer, an empty
 *                             array when the installer knows no message set
 *                             of that name.
 */
function _t_set(string $name): array
{
	global $config, $translation;

	$config = Ut::array($config);
	$translation = Ut::array($translation);
	$lang = Ut::text($config['language'] ?? 'en');
	$messages = Ut::array($translation[$lang] ?? null);

	if (isset($messages[$name]) && is_array($messages[$name]))
	{
		return installer_message_set($messages[$name]);
	}

	// fall back to English
	if ($lang != 'en')
	{
		$messages = Ut::array($translation['en'] ?? null);

		if (isset($messages[$name]) && is_array($messages[$name]))
		{
			return installer_message_set($messages[$name]);
		}
	}

	return [];
}

// TODO: same function as in wacko class
function sanitize_page_tag(string &$tag, bool $normalize = false): void
{
	if (!$tag)
	{
		return;
	}

	// normalizing tag name
	$normalized	= Ut::normalize($tag);
	$tag			= $normalized === false ? '' : $normalized;

	// remove invalid characters
	$tag = (string) preg_replace('/[^\p{L}\p{M}\p{Nd}\.\-\/]/u', '', $tag);

	// remove starting/trailing slashes, spaces, and minimize multi-slashes
	$tag = (string) preg_replace_callback('#^/+|/+$|(/{2,})|\s+#u',
		function (array $x): string
		{
			// The group of the match holds the slashes that are in the
			// middle of the name: they become one slash. The other
			// matches (the slashes at the beginning, at the end and
			// the spaces) disappear.
			return isset($x[1])? '/' : '';
		}, $tag);

	$cluster = [];

	// parent-tags (cluster recursive)
	foreach (explode('/', $tag) as $string)
	{
		// strip full stop and hyphen-minus from the beginning and end of the string
		$string = mb_trim($string, '.-');

		// remove multi full stop and hyphen-minus
		$string = (string) preg_replace('/(-{2,})/u', '-', $string);
		$string = (string) preg_replace('/(\.{2,})/u', '.', $string);

		// remove consecutive occurences (.- / -.)
		$string = str_replace(['.-', '-.'], '', $string);

		if ($string)
		{
			$cluster[] = $string;
		}
	}

	$tag = implode('/', $cluster);
}

// database install

// Send installer output immediately. The request buffer otherwise holds
// every line until the script ends, so a hung statement looks like a stall
// on the previous successful check.
function install_stream(): void
{
	@ini_set('zlib.output_compression', '0');
	@ini_set('implicit_flush', '1');
	ob_implicit_flush(true);

	while (ob_get_level() > 0)
	{
		@ob_end_flush();
	}

	// Pad past common proxy / SAPI buffers so the first lines are delivered.
	echo "\n<!--" . str_repeat(' ', 4096) . "-->\n";
	@flush();
}

function install_flush(): void
{
	@flush();
}

function install_step(string $label): void
{
	$GLOBALS['install_step'] = $label;
}

function install_escape(string $text): string
{
	return Ut::html($text);
}

function install_label(string $key, string $fallback): string
{
	$text = _t($key);

	return $text !== '' ? $text : $fallback;
}

function install_sql_excerpt(string $query): string
{
	$query = preg_replace('/\s+/', ' ', trim($query)) ?? '';

	if (strlen($query) > 300)
	{
		$query = substr($query, 0, 300) . '...';
	}

	return install_escape($query);
}

// Text of the last driver error, or '' when the driver has nothing to say.
function install_driver_detail(): string
{
	global $config, $dblink;

	if (!isset($dblink) || !$dblink)
	{
		return '';
	}

	$raw = '';
	$driver = Ut::text(Ut::array($config)['db_driver'] ?? '');

	switch ($driver)
	{
		case 'mysqli':
			if (!$dblink instanceof mysqli)
			{
				break;
			}

			if (mysqli_errno($dblink))
			{
				$raw = mysqli_errno($dblink) . ': ' . mysqli_error($dblink);
			}
			break;

		case 'sqlite':
			if (!$dblink instanceof SQLite3)
			{
				break;
			}

			if ($dblink->lastErrorCode())
			{
				$raw = $dblink->lastErrorCode() . ': ' . $dblink->lastErrorMsg();
			}
			break;

		default:
			if (!$dblink instanceof PDO)
			{
				break;
			}

			$info = $dblink->errorInfo();

			if (($info[0] ?? '') !== '00000' && ($info[0] ?? '') !== '')
			{
				$raw = trim(Ut::text($info[0]) . ' ' . Ut::text($info[1] ?? '') . ' ' . Ut::text($info[2] ?? ''));
			}
			break;
	}

	return $raw === '' ? '' : install_escape($raw);
}

function install_report(string $message): void
{
	$GLOBALS['fatal_error']		= true;
	$GLOBALS['install_failure_reported'] = true;

	$step	= trim(strip_tags(Ut::text($GLOBALS['install_step'] ?? '')));
	$where	= $step !== '' ? '<br>' . install_escape($step) : '';

	output_error(
		'<strong>' . install_label('InstallAborted', 'Installation stopped because of an unexpected error.') . '</strong><br>'
		. nl2br(install_escape($message), false)
		. $where
	);
	install_flush();
}

function install_guard(): void
{
	register_shutdown_function(static function () {
		if (!empty($GLOBALS['install_failure_reported']))
		{
			return;
		}

		$err = error_get_last();

		if (!$err)
		{
			return;
		}

		$fatal = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR, E_RECOVERABLE_ERROR];

		if (!in_array($err['type'], $fatal, true))
		{
			return;
		}

		install_report($err['message'] . ' in ' . $err['file'] . ':' . $err['line']);
		echo '<button type="button" class="next" data-action="back">' . _t('Back') . '</button>' . "\n";
		echo '<button type="button" class="next" data-action="reload">' . _t('TryAgain') . '</button>' . "\n";
		install_flush();
	});
}

// Metadata locks default to about a year. A stuck DDL then hangs this page
// with no further output. Fail the statement instead and let the caller print why.
function install_fail_fast_locks(): void
{
	global $config, $dblink;

	$driver = Ut::text(Ut::array($config)['db_driver'] ?? '');

	if ($driver === 'pgsql')
	{
		if ($dblink instanceof PDO)
		{
			$dblink->exec("SET lock_timeout = '15s'");
		}

		return;
	}

	if (in_array($driver, ['sqlite', 'sqlite_pdo'], true))
	{
		if ($driver === 'sqlite' && $dblink instanceof SQLite3)
		{
			$dblink->busyTimeout(15000);
		}
		else if ($dblink instanceof PDO)
		{
			$dblink->setAttribute(PDO::ATTR_TIMEOUT, 15);
		}

		return;
	}

	foreach ([
		'SET SESSION lock_wait_timeout = 15',
		'SET SESSION innodb_lock_wait_timeout = 15',
	] as $sql)
	{
		try
		{
			if ($driver === 'mysqli' && $dblink instanceof mysqli)
			{
				mysqli_query($dblink, $sql);
			}
			else if ($dblink instanceof PDO)
			{
				$dblink->query($sql);
			}
		}
		catch (Throwable $e)
		{
			// This server has no such session variable. The statement that
			// actually fails is still reported to the user.
		}
	}
}

function test(string $text, bool $condition, string $error_text = ''): bool
{
	install_step(trim(strip_tags((string) $text)));
	echo '<li>' . $text . '   ' . output_image($condition);

	if (!$condition)
	{
		if ($error_text)
		{
			$detail = install_driver_detail();
			output_error($error_text . ($detail !== '' ? '<br>' . $detail : ''));
		}

		echo '</li>' . "\n";
		install_flush();
		return false;
	}

	echo '</li>' . "\n";
	install_flush();
	return true;
}

function install_run_statement(string $text, string $query, string $error_text, callable $run): bool
{
	global $config;

	install_step(trim(strip_tags($text)));
	echo '<li>' . $text . '   ';
	install_flush();
	$ok = false;

	try
	{
		// PDO::exec() returns 0 when a statement succeeds without changing rows.
		// Only an actual false is a failure.
		$ok = $run() !== false;
		echo output_image($ok);

		if (!$ok && $error_text)
		{
			$detail = install_driver_detail();
			output_error($error_text
				. ($detail !== '' ? '<br>' . $detail : '')
				. '<br><code>' . install_sql_excerpt($query) . '</code>');
		}
	}
	catch (Throwable $e)
	{
		$ok = false;
		echo output_image(false);
		output_error($error_text
			. '<br>' . install_escape($e->getMessage() . ($e->getCode() ? ' (' . $e->getCode() . ')' : ''))
			. '<br><code>' . install_sql_excerpt($query) . '</code>');
	}

	// The version is advanced by the next step. A failed PostgreSQL schema
	// change must never offer that step: PostgreSQL upgrades are resumable,
	// so the administrator can correct the error and run the installer again.
	if (!$ok && Ut::text(Ut::array($config)['db_driver'] ?? '') === 'pgsql')
	{
		$GLOBALS['fatal_error'] = true;
	}

	echo '</li>' . "\n";
	install_flush();

	return $ok;
}

function test_mysqli(string $text, string $query, string $error_text = ''): bool
{
	global $dblink;

	if (!$dblink instanceof mysqli)
	{
		throw new RuntimeException('The MySQLi connection of the installer is not available.');
	}

	$connection = $dblink;

	return install_run_statement($text, $query, $error_text,
		static fn () => mysqli_query($connection, $query));
}

function test_sqlite(string $text, string $query, string $error_text = ''): bool
{
	global $dblink;

	if (!$dblink instanceof SQLite3)
	{
		throw new RuntimeException('The SQLite connection of the installer is not available.');
	}

	$connection = $dblink;

	return install_run_statement($text, $query, $error_text,
		static fn () => $connection->exec($query));
}

function test_pdo(string $text, string $query, string $error_text = ''): bool
{
	global $dblink;

	if (!$dblink instanceof PDO)
	{
		throw new RuntimeException('The PDO connection of the installer is not available.');
	}

	$connection = $dblink;

	return install_run_statement($text, $query, $error_text,
		static fn () => $connection->exec($query));
}

// default: mysql_pdo -> Manually string quoting since pdo::quote is double escaping single quotes which is causing chaos
function _q(?string $string): string
{
	$string ??= '';
	global $config_global, $dblink_global;

	$driver = Ut::text(Ut::array($config_global)['db_driver'] ?? '');

	return match ($driver) {
		'mysqli'		=> $dblink_global instanceof mysqli
			? mysqli_real_escape_string($dblink_global, $string)
			: Ut::escape_mysql($string),
		'sqlite'		=> $dblink_global instanceof SQLite3
			? $dblink_global->escapeString($string)
			: Ut::escape_sqlite($string),
		'sqlite_pdo'	=> Ut::escape_sqlite($string),
		// PostgreSQL runs with standard_conforming_strings = on: only a
		// single quote is special, a backslash stays a literal backslash.
		'pgsql'			=> str_replace("'", "''", $string),
		default			=> Ut::escape_mysql($string)
	};
}

// write config
/**
 * The text of the configuration file of the wiki.
 *
 * @param array<string|int, mixed>	$arr	The values of the configuration.
 * @param string						$name	The name of the group of the values.
 */
function array_to_str(array $arr, string $name = ''): string
{
	// The nested array keeps the path of its parents, otherwise the value
	// of a deeply nested array ends up in the wrong place of the
	// configuration.
	$write = function (array $arr, array $path) use (&$write): string {
		$entries	= '';
		$arrays		= '';

		$str = '$wacko_config';

		foreach ($path as $key)
		{
			$str .= '[' . var_export(Ut::text($key), true) . ']';
		}

		$str .= " = [\n";

		foreach ($arr as $k => $v)
		{
			if (is_array($v))
			{
				$arrays .= $write($v, [...$path, (string) $k]);
			}
			else
			{
				if (is_object($v) || is_resource($v))
				{
					throw new InvalidArgumentException('Unsupported config value type: ' . gettype($v));
				}

				$exported = match (true) {
					$v === null		=> 'NULL',
					is_bool($v)		=> $v ? 'true' : 'false',
					default			=> var_export($v, true),
				};

				$entries .= "\t" . var_export(Ut::text($k), true) .
							' => ' . $exported . ",\n";
			}
		}

		$str .= $entries . "];\n";
		$str .= $arrays;

		return $str;
	};

	return $write($arr, $name !== '' ? [$name] : []);
}

// TODO: same functions as in dbpdo class
function utc_dt(): string
{
	global $config_global;

	return match (Ut::text(Ut::array($config_global)['db_driver'] ?? ''))
	{
		'sqlite', 'sqlite_pdo'	=> "datetime('now')",
		'pgsql'					=> "(CURRENT_TIMESTAMP AT TIME ZONE 'UTC')",
		default					=> "UTC_TIMESTAMP()",
	};
}

/**
 * SQLite functions
 */

function check_sqlite_name(mixed $name): bool
{
	if (!is_string($name) || !preg_match('~\A[^\x00]*\.(?:db|sdb|sqlite)\z~', $name))
	{
		return false;
	}

	return true;
}

/**
 * The directory of the database of SQLite.
 *
 * @param string	$dir	The name of the directory.
 *
 * @return array{0: bool, 1: string}	Whether the directory may be used and the reason when it may not.
 */
function check_data_dir(string $dir): array
{
	if (is_dir($dir))
	{
		if (!is_readable($dir) || !is_writable($dir))
		{
			return [false, Ut::perc_replace(_t('SqliteDirUnwritable'), Ut::html($dir))];
		}
	}
	else if (!is_writable(dirname($dir)))
	{
		// Check the parent directory if $dir not exists
		$webserver_group = get_webserver_primary_group();

		if ($webserver_group !== null)
		{
			return [false, Ut::perc_replace(
				_t('SqliteParentUnwritableGroup'),
				Ut::html($dir),
				Ut::html(dirname($dir)),
				Ut::html(basename($dir)),
				Ut::html($webserver_group))];
		}

		return [false, Ut::perc_replace(
			_t('SqliteParentUnwritableNogroup'),
			Ut::html($dir),
			Ut::html(dirname($dir)),
			Ut::html(basename($dir)))];
	}

	return [true, ''];
}

/**
 * The file of the database of SQLite.
 *
 * @param string	$file	The name of the file.
 *
 * @return array{0: bool, 1: string}	Whether the file may be used and the reason when it may not.
 */
function create_db_file(string $file): array
{
	if (file_exists($file))
	{
		if (!is_writable($file))
		{
			return [false, Ut::perc_replace(_t('SqliteReadonly'), Ut::html($file))];
		}

		return [true, ''];
	}

	$old_mask = umask(0177);

	if (file_put_contents($file, '') === false)
	{
		umask($old_mask);

		return [false, Ut::perc_replace(_t('SqliteCantCreateDb'), Ut::html($file))];
	}

	umask($old_mask);

	return [true, ''];
}

/**
 * The directory of the data of the wiki.
 *
 * @param string	$dir	The name of the directory.
 *
 * @return array{0: bool, 1: string}	Whether the directory may be used and the reason when it may not.
 */
function create_data_dir(string $dir): array
{
	if (!is_dir($dir))
	{
		$ok = @mkdir($dir, 0700, true);

		if (!$ok)
		{
			return [false, Ut::perc_replace(_t('SqliteMkdirError'), Ut::html($dir))];
		}
	}

	// put a .htaccess file
	file_put_contents("$dir/.htaccess",
		"Require all denied\n" .
		"Satisfy All\n");

	return [true, ''];
}

// On POSIX systems return the primary group of the webserver the program is running under.
function get_webserver_primary_group(): ?string
{
	if (!function_exists('posix_getegid') || !function_exists('posix_getpwuid'))
	{
		return null;
	}

	$gid = posix_getegid();

	return posix_getpwuid($gid)['name'] ?? null;
}

/**
 * The paths of the database of SQLite that the installer offers.
 *
 * @return list<string>	The paths of the database.
 */
function select_sqlite_db_path(): array
{
	/*
	 Suggest alternative SQLite data directory locations

	 [0]   :  custom data directory (DATA_DIR)
	 [1]   :  web root parent/data/
	 [2]   :  OS-specific safe fallbacks outside project
	 [3]   :  non-public directory inside project (but not in web root)
	 [4]   :  fallback parent directory
	 */

	// [0] set default for SQLite
	$db_path[] = (string) Ut::join_path(DATA_DIR, SQLITE_DB_FILE);

	$document_root = Ut::text($_SERVER['DOCUMENT_ROOT'] ?? '');

	if ($document_root !== '')
	{
		// [1] web root parent/data/
		$db_path[] = (string) Ut::join_path(dirname($document_root), 'data', SQLITE_DB_FILE);
	}

	// [2] OS-specific safe fallbacks outside project
	$db_path[] = (string) match (PHP_OS_FAMILY)
	{
		'Windows'	=> Ut::join_path((string) getenv('APPDATA'),	APP_NAME,SQLITE_DB_FILE),
		'Linux'		=> Ut::join_path('/var/lib',		APP_NAME,SQLITE_DB_FILE),
		'Darwin'	=> Ut::join_path('/Users/Shared',	APP_NAME,SQLITE_DB_FILE),
		default		=> Ut::join_path('/var/lib',		APP_NAME,SQLITE_DB_FILE),
	};

	$web_roots		= ['public', 'public_html', 'www', 'web', 'htdocs'];
	$root_basename	= basename(__DIR__);

	// [3] real project root (one level above web root)
	if (in_array($root_basename, $web_roots))
	{
		$parent_dir	= dirname(__DIR__);
		$db_path[]	= (string) Ut::join_path($parent_dir, 'data', SQLITE_DB_FILE);
	}

	// [4] fallback parent directory
	$db_path[] = (string) Ut::join_path(dirname(__DIR__, 2), 'data', SQLITE_DB_FILE);

	return $db_path;
}

function generate_secure_token(#[\SensitiveParameter] string $secret): string
{
	$expires_in		= 600;
	$time			= time();
	$expires		= $time + $expires_in;
	$token			= bin2hex(random_bytes(32));

	// Create payload: time|expires|token
	$payload = "$time|$expires|$token";

	// Create HMAC signature to prevent tampering
	$hmac = hash_hmac('sha256', $payload, $secret);

	// Combine payload and signature
	return base64_encode($payload . '|' . $hmac);
}

/**
 * The token of the installer, when it is the token that the installer made.
 *
 * @param string	$value	The token of the visitor.
 * @param string	$secret	The secret of the wiki.
 *
 * @return array{issued_at: int, expires_at: int, token: string}|false	The token of the installer.
 */
function validate_token(#[\SensitiveParameter] string $value, #[\SensitiveParameter] string $secret): array|false
{
	$data = base64_decode((string) $value, true);

	if ($data === false || $data === '')
	{
		return false;
	}

	$parts = explode('|', $data);

	if (count($parts) !== 4)
	{
		return false;
	}

	[$time, $expires, $token, $received_hmac] = $parts;

	// Re-calculate HMAC
	$expected_payload	= "$time|$expires|$token";
	$expected_hmac		= hash_hmac('sha256', $expected_payload, $secret);

	// Use hash_equals for timing attack resistance
	if (!hash_equals($expected_hmac, $received_hmac))
	{
		return false; // Tampering detected
	}

	// Check expiration
	if (time() > (int) $expires)
	{
		return false; // Token expired
	}

	return [
		'issued_at'		=> (int) $time,
		'expires_at'	=> (int) $expires,
		'token'			=> $token
	];
}

function empty_file(string $file_name): bool
{
	if (file_exists($file_name))
	{
		$content = trim((string) file_get_contents($file_name));

		if (empty($content))
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	else
	{
		return true;
	}
}

