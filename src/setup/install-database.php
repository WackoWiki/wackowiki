<?php
/**
 * The installer hands the configuration of the wiki and the path of the wiki
 * over to the files that it includes.
 *
 * @var array<string, mixed>	$config
 * @var array<string, mixed>	$config_parameters
 * @var string					$base_path
 * @var mixed					$dblink
 */

@set_time_limit(0);
@ignore_user_abort(true);

// test configuration
echo '<h2>' . _t('TestingConfiguration') . '</h2>' . "\n";
install_stream();
install_guard();

/** @var list<array{string, string}> $delete_table */
/** @var array<string, string> $create_trigger */
/** @var list<array{string, string}> $create_table */
/** @var list<array{string, string, string}> $insert_records */
/** @var array<string, list<array{string, string, string}>> $upgrade */
/** @var string $create_collation */
/** @var string $verify_collation */
/** @var list<string> $sync_identity_sequences */

$upgrade_msg = [
	'alter' => [
		'ok'		=> _t('AlterTable'),
		'error'		=> _t('ErrorAlterTable')
	],

	'create' => [
		'ok'		=> _t('CreatingTable'),
		'error'		=> _t('ErrorCreatingTable')
	],

	'delete' => [
		'ok'		=> _t('DeletingTable'),
		'error'		=> _t('ErrorDeletingTable')
	],

	'insert' => [
		'ok'		=> _t('InsertRecord'),
		'error'		=> _t('ErrorInsertRecord')
	],

	'rename' => [
		'ok'		=> _t('RenameTable'),
		'error'		=> _t('ErrorRenameTable')
	],

	'update' => [
		'ok'		=> _t('UpdateTable'),
		'error'		=> _t('ErrorUpdatingTable')
	]
];

/** @var string $insert_config */
/** @var string $insert_logo_image */

// set back theme to default, just a precaution
$config['theme'] = 'default';

$config['allowed_languages']	??= '';
$config['multilanguage']		??= 0;
$config['rewrite_mode']			??= 0;
$config['wacko_version']		??= '';

if (empty($config['noreply_email']))
{
	$config['noreply_email'] = $config['admin_email'];
}

// check for language related default values
if (!$config['is_update'])
{
	$config = array_merge($config, _t_set('ConfigDefaults'));
}

if (!$config['is_update'])
{
	if (in_array($config['db_driver'], ['sqlite', 'sqlite_pdo']))
	{
		$sqlite_paths	= select_sqlite_db_path();
		$sqlite_index	= Ut::integer(($config['sqlite_db_path'] ?? 0));

		// the index comes from the form - never trust it
		if (!isset($sqlite_paths[$sqlite_index]))
		{
			$sqlite_index = 0;
		}

		$config['db_name']			= $sqlite_paths[$sqlite_index];
		$config['table_prefix']		= '';
	}
}

// update config values
if ($config['is_update'])
{
	if (version_compare(Ut::text($config['wacko_version']), '6.2.0', '<'))
	{
		if ($config['db_driver'] == 'mysqli_legacy')
		{
			$config['db_driver'] = 'mysqli';
		}
	}

	if (version_compare(Ut::text($config['wacko_version']), '6.3.2', '<'))
	{
			$config['legacy_inline_code'] = 1;
	}
}

/*
 Set up the tables depending on which database we selected

 mysqli which is the default clause or pdo
 */

if ($config['db_driver'] === 'pgsql')
{
	$config = normalize_pgsql_config($config);
}

$port			= trim(Ut::text(($config['db_port'] ?? '')));
$fatal_error	= false;

if ($config['db_driver'] === 'pgsql' && !check_pgsql_table_prefix($config['table_prefix'] ?? null))
{
	output_error(_t('ErrorDbConnection') . '<br>' . _t('PrefixDesc'));
	$fatal_error = true;
}

// check WackoWiki version
if (!$version = trim(Ut::text($config['wacko_version'])))
{
	$version = '0';
}

if (isset($config['wacko_version']))
{
	if (trim(Ut::text($config['wacko_version'])))
	{
		$version = trim(Ut::text($config['wacko_version']));
	}
}

$sql_modes = in_array($config['db_vendor'], ['mysql', 'mariadb'], true)
	? match(Ut::integer($config['sql_mode']))
	{
		1		=> SQL_MODE_LAX[$config['db_vendor']],
		2		=> SQL_MODE_STRICT[$config['db_vendor']],
		default	=> 0, // server SQL mode
	}
	: 0;

try
{
switch ($config['db_driver'])
{
	/*
	 ############################################################################################
	 # MySQLi driver																			#
	 ############################################################################################

	 [mysqli]	:  MySQL
	 */
	case 'mysqli':

		$config['db_port']								??= '3306';
		if (!$port = trim(Ut::text($config['db_port'])))	$port	  = '3306';

		echo '<ul>' . "\n";

		global $dblink;

		// Do the initial database connection test separately as it is a special case.
		try
		{
			mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

			$dblink = new mysqli(
				Ut::nullable_text($config['db_host']),
				Ut::nullable_text($config['db_user']),
				Ut::nullable_text($config['db_password']),
				Ut::nullable_text($config['db_name']),
				(int) $port);

			test(
				_t('TestConnectionString'),
				true,
				_t('ErrorDbConnection')
			);
		}
		catch (mysqli_sql_exception $e)
		{
			// There was a problem with the connection string
			test(
				_t('TestConnectionString'),
				false,
				_t('ErrorDbConnection') . '<br>' . 'MySQLi Error: ' . Ut::html($e->getMessage()) . ' ' . Ut::html((string) $e->getCode())
			);

			$fatal_error = true;
		}

		if (!$fatal_error)
		{
			/*
			 The connection string and the database name are ok, proceed
			 */

			// set charset
			mysqli_set_charset($dblink, Ut::text($config['db_charset']));

			// set SESSION sql_mode
			if ($sql_modes && $config['debug'] >= 3)
			{
				mysqli_query($dblink, "SET SESSION sql_mode='$sql_modes'");
			}

			// check min database version
			$_db_version	= mysqli_query($dblink, "SELECT version()");
			$_db_version	= $_db_version instanceof mysqli_result
				? mysqli_fetch_assoc($_db_version)
				: false;
			$db_version		= (string) ($_db_version['version()'] ?? '');

			$config['db_vendor'] = preg_match('/MariaDB/', $db_version, $matches)
				? 'mariadb'
				: 'mysql';

			$min_db_version		= preg_match('/MariaDB/', $db_version, $matches)
				? DB_MIN_VERSION['mariadb']
				: DB_MIN_VERSION['mysql'];
			$valid_db_version	= (bool) version_compare($db_version, $min_db_version, '>=');

			echo '<li>' . ($valid_db_version
				? _t('TestDatabaseVersion') . ' ' . output_image($valid_db_version)
				: Ut::perc_replace(
					_t('ErrorDatabaseVersion'),
					'<code>' . Ut::html((string) $db_version) . '</code>',
					'<code>' . Ut::html((string) $min_db_version) . '</code>') . ' ' .
					output_image($valid_db_version)
				) . '</li>';

			$fatal_error = !$valid_db_version;
		}

		echo '</ul>' . "\n";
		echo '<br>' . "\n";
		install_flush();

		if (!$fatal_error)
		{
			install_step(_t('InstallTables'));
			install_fail_fast_locks();
			install_flush();

			// mariadb / mysql only
			require_once __DIR__ . '/_insert_config.php';
			require_once __DIR__ . '/_insert_default.php';
			require_once __DIR__ . '/database/mysql.php';
			require_once __DIR__ . '/database/mysql_updates.php';
			require_once __DIR__ . '/_insert_queries.php';

			if (isset($config['DeleteTables']) && $config['DeleteTables'] == 'on')
			{
				echo '<h2>' . _t('DeletingTables') . '</h2>' . "\n";
				echo '<ol>' . "\n";

				foreach ($delete_table as $value)
				{
					test_mysqli(
						Ut::perc_replace(_t('DeletingTable'), '<code>' . $value[0] . '</code>'),
						$value[1],
						Ut::perc_replace(_t('ErrorDeletingTable'), '<code>' . $value[0] . '</code>')
					);
				}

				echo '<li>' . _t('DeletingTablesEnd') . '</li>' . "\n";
				echo '</ol>' . "\n";
				echo '<br>' . "\n";

				$version = 0;
			}

			// new installation
			if ($version == '0')
			{
				echo '<h2>' . _t('InstallTables') . '</h2>' . "\n";
				echo '<ol>' . "\n";

				foreach ($create_table as $value)
				{
					test_mysqli(
						Ut::perc_replace(_t('CreatingTable'), '<code>' . $value[0] . '</code>'),
						$value[1],
						Ut::perc_replace(_t('ErrorCreatingTable'), '<code>' . $value[0] . '</code>')
					);
				}

				foreach ($create_trigger as $n => $value)
				{
					test_mysqli(
						Ut::perc_replace(_t('CreatingTrigger'), '<code>' . $n . '</code>'),
						$value,
						Ut::perc_replace(_t('ErrorCreatingTrigger'), '<code>' . $n . '</code>')
					);
				}

				foreach ($insert_records as $value)
				{
					test_mysqli(
						$value[0],
						$value[1],
						Ut::perc_replace(_t('ErrorAlreadyExists'), '<code>' . Ut::html((string) $value[2]) . '</code>')
					);
				}

				test_mysqli(
					_t('InstallLogoImage'),
					$insert_logo_image,
					Ut::perc_replace(_t('ErrorAlreadyExists'), _t('LogoImage'))
				);

				echo '</ol>' . "\n";
			}
			else
			{
				// The funny upgrading stuff. Make sure these are in order!
				uksort($upgrade, function($a, $b) {
					return version_compare ($a, $b);
				});

				foreach (array_keys($upgrade) as $to_version) // index == value, BTW
				{
					if (version_compare($version, $to_version, '<='))
					{
						echo '<h2>Wacko ' . $to_version . ' ' . _t('To') . ' ' . WACKO_VERSION . '</h2>' . "\n";
						echo '<ol>' . "\n";

						foreach ($upgrade[$to_version] as $value)
						{
							test_mysqli(
								Ut::perc_replace($upgrade_msg[$value[0]]['ok'], '<code>' . $value[1] . '</code>'),
								$value[2],
								Ut::perc_replace($upgrade_msg[$value[0]]['error'], '<code>' . $value[1] . '</code>')
							);
						}

						echo '</ol>' . "\n";
					}
				}
			}

			echo '<br>' . "\n";
			echo '<h2>' . _t('InstallDefaultData') . '</h2>' . "\n";
			echo '<ul>' . "\n";

			// inserting config values
			test_mysqli(
				_t('InstallConfigValues'),
				$insert_config,
				Ut::perc_replace(_t('ErrorAlreadyExists'), _t('ConfigValues'))
			);

					echo '<li>' . _t('InstallPagesBegin');
			install_step(strip_tags(_t('InstallPagesBegin')));
			install_flush();
			require_once __DIR__ . '/insert_pages.php';
			echo '</li>' . "\n";
			echo '<li>' . _t('InstallPagesEnd') . '</li>' . "\n";
			echo '</ul>' . "\n";
		}

		break;

	/*
	 ############################################################################################
	 # SQLite3 driver																			#
	 ############################################################################################

	 [sqlite]	:  SQLite
	 */
	case 'sqlite':

		echo '<ul>' . "\n";

		global $dblink;

		if (!check_sqlite_name($config['db_name']))
		{
			test(
				_t('TestConnectionString'),
				false,
				_t('ErrorDbConnection') . '<br>' . _t('SqliteFileExtensionError')
			);

			$fatal_error = true;
		}

		$db_path = dirname(Ut::text($config['db_name']));

		// create data dir and db file
		[$ok, $message] = check_data_dir($db_path);

		if ($ok)
		{
			[$ok, $message] = create_data_dir($db_path);

			if ($ok)
			{
				#Ut::join_path($db_path, $db_name)
				[$ok, $message] = create_db_file(Ut::text($config['db_name']));
			}
		}

		if (!$ok)
		{
			test(
				_t('TestConnectionString'),
				false,
				$message
			);

			$fatal_error = true;
		}

		if (!$fatal_error)
		{
			// Do the initial database connection test separately as it is a special case.
			try
			{
				$dblink = new \SQLite3(Ut::text($config['db_name']));

				test(
					_t('TestConnectionString'),
					true,
					_t('ErrorDbConnection')
				);

				$dblink->enableExceptions(true);
				$dblink->busyTimeout(5000);
			}
			catch (Exception $e)
			{
				// There was a problem with the connection string
				test(
					_t('TestConnectionString'),
					false,
					_t('ErrorDbConnection') . '<br>' . 'SQLlite Error: ' . Ut::html($e->getMessage()) . ' ' . Ut::html($e->getCode())
				);

				$fatal_error = true;
			}
		}

		if (!$fatal_error)
		{
			/*
			 The connection string and the database name are ok, proceed
			 */

			// check min database version
			$db_version		= $dblink->querySingle("SELECT sqlite_version() AS version");
			$db_version		= is_scalar($db_version) ? (string) $db_version : '';

			$min_db_version		= DB_MIN_VERSION['sqlite'];
			$valid_db_version	= (bool) version_compare($db_version, $min_db_version, '>=');

			echo '<li>' . ($valid_db_version
				? _t('TestDatabaseVersion') . ' ' . output_image($valid_db_version)
				: Ut::perc_replace(
					_t('ErrorDatabaseVersion'),
					'<code>' . Ut::html((string) $db_version) . '</code>',
					'<code>' . Ut::html((string) $min_db_version) . '</code>') . ' ' .
					output_image($valid_db_version)
				) . '</li>';

				$fatal_error = !$valid_db_version;
		}

		echo '</ul>' . "\n";
		echo '<br>' . "\n";
		install_flush();

		if (!$fatal_error)
		{
			install_step(_t('InstallTables'));
			install_fail_fast_locks();
			install_flush();

			require_once __DIR__ . '/_insert_config.php';
			require_once __DIR__ . '/_insert_default.php';
			require_once __DIR__ . '/database/sqlite.php';
			require_once __DIR__ . '/database/sqlite_updates.php';
			require_once __DIR__ . '/_insert_queries.php';

			if (isset($config['DeleteTables']) && $config['DeleteTables'] == 'on')
			{
				echo '<h2>' . _t('DeletingTables') . '</h2>' . "\n";
				echo '<ol>' . "\n";

				foreach ($delete_table as $value)
				{
					test_sqlite(
						Ut::perc_replace(_t('DeletingTable'), '<code>' . $value[0] . '</code>'),
						$value[1],
						Ut::perc_replace(_t('ErrorDeletingTable'), '<code>' . $value[0] . '</code>')
					);
				}

				echo '<li>' . _t('DeletingTablesEnd') . '</li>' . "\n";
				echo '</ol>' . "\n";
				echo '<br>' . "\n";

				$version = 0;
			}

			// new installation
			if ($version == '0')
			{
				echo '<h2>' . _t('InstallTables') . '</h2>' . "\n";
				echo '<ol>' . "\n";

				foreach ($create_table as $value)
				{
					test_sqlite(
						Ut::perc_replace(_t('CreatingTable'), '<code>' . $value[0] . '</code>'),
						$value[1],
						Ut::perc_replace(_t('ErrorCreatingTable'), '<code>' . $value[0] . '</code>')
						);
				}

				$dblink->query("PRAGMA journal_mode=WAL");

				foreach ($create_trigger as $n => $value)
				{
					test_sqlite(
						Ut::perc_replace(_t('CreatingTrigger'), '<code>' . $n . '</code>'),
						$value,
						Ut::perc_replace(_t('ErrorCreatingTrigger'), '<code>' . $n . '</code>')
					);
				}

				foreach ($insert_records as $value)
				{
					test_sqlite(
						$value[0],
						$value[1],
						Ut::perc_replace(_t('ErrorAlreadyExists'), '<code>' . Ut::html((string) $value[2]) . '</code>')
					);
				}

				test_sqlite(
					_t('InstallLogoImage'),
					$insert_logo_image,
					Ut::perc_replace(_t('ErrorAlreadyExists'), _t('LogoImage'))
				);

				echo '</ol>' . "\n";
			}
			else
			{
				// The funny upgrading stuff. Make sure these are in order!
				uksort($upgrade, function($a, $b) {
					return version_compare ($a, $b);
				});

					foreach (array_keys($upgrade) as $to_version) // index == value, BTW
					{
						if (version_compare($version, $to_version, '<='))
						{
							echo '<h2>Wacko ' . $to_version . ' ' . _t('To') . ' ' . WACKO_VERSION . '</h2>' . "\n";
							echo '<ol>' . "\n";

							foreach ($upgrade[$to_version] as $value)
							{
								test_sqlite(
									Ut::perc_replace($upgrade_msg[$value[0]]['ok'], '<code>' . $value[1] . '</code>'),
									$value[2],
									Ut::perc_replace($upgrade_msg[$value[0]]['error'], '<code>' . $value[1] . '</code>')
								);
							}

							echo '</ol>' . "\n";
						}
					}
			}

			echo '<br>' . "\n";
			echo '<h2>' . _t('InstallDefaultData') . '</h2>' . "\n";
			echo '<ul>' . "\n";

			// inserting config values
			test_sqlite(
				_t('InstallConfigValues'),
				$insert_config,
				Ut::perc_replace(_t('ErrorAlreadyExists'), _t('ConfigValues'))
			);

			echo '<li>' . _t('InstallPagesBegin');
			install_step(strip_tags(_t('InstallPagesBegin')));
			install_flush();
			require_once __DIR__ . '/insert_pages.php';
			echo '</li>' . "\n";
			echo '<li>' . _t('InstallPagesEnd') . '</li>' . "\n";
			echo '</ul>' . "\n";
		}

		break;

	/*
	 ############################################################################################
	 # PDO driver																				#
	 ############################################################################################

	 [mysql_pdo]	:  MySQL
	 [sqlite_pdo]	:  SQLite
	 [pgsql]		:  PostgreSQL
	 */
	default:
		$dsn = installer_database_dsn($config);

		echo '<ul>' . "\n";

		global $dblink;

		if ($config['db_driver'] == 'sqlite_pdo')
		{
			if (!check_sqlite_name($config['db_name']))
			{
				test(
					_t('TestConnectionString'),
					false,
					_t('ErrorDbConnection') . '<br>' . _t('SqliteFileExtensionError')
				);

				$fatal_error = true;
			}

			$db_path = dirname(Ut::text($config['db_name']));

			// create data dir and db file
			[$ok, $message] = check_data_dir($db_path);

			if ($ok)
			{
				[$ok, $message] = create_data_dir($db_path);

				if ($ok)
				{
					#Ut::join_path($db_path, $db_name)
					[$ok, $message] = create_db_file(Ut::text($config['db_name']));
				}
			}

			if (!$ok)
			{
				test(
					_t('TestConnectionString'),
					false,
					$message
					);

				$fatal_error = true;
			}
		}

		if (!$fatal_error)
		{
			// Do the initial database connection test separately as it is a special case.
			try
			{
				$dblink = @new PDO(
					$dsn,
					Ut::nullable_text($config['db_user'] ?? null),
					Ut::nullable_text($config['db_password'] ?? null));

				$dblink->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

				foreach (installer_session_statements(Ut::text($config['db_driver'])) as $statement)
				{
					$dblink->exec($statement);
				}

				test(
					_t('TestConnectionString'),
					true,
					_t('ErrorDbConnection')
				);
			}
			catch (PDOException $e)
			{
				test(
					_t('TestConnectionString'),
					false,
					_t('ErrorDbConnection') . '<br>' . 'PDO Error: ' . Ut::html($e->getMessage()) . ' ' . Ut::html($e->getCode())
				);

				$fatal_error = true;
			}
		}

		if (!$fatal_error)
		{
			// set SESSION sql_mode
			if ($sql_modes && $config['debug'] >= 3)
			{
				$dblink->query("SET SESSION sql_mode='$sql_modes'");
			}

			// check min database version
			if ($config['db_driver'] === 'pgsql')
			{
				$_db_version	= $dblink->query('SHOW server_version');
				$db_version		= $_db_version instanceof PDOStatement
					? (string) $_db_version->fetchColumn()
					: '';
				$min_db_version	= DB_MIN_VERSION['pgsql'];
				$config			= normalize_pgsql_config($config);
			}
			else if ($config['db_driver'] == 'sqlite_pdo')
			{
				$_db_version	= $dblink->query("SELECT sqlite_version() AS version");
				$db_version		= $_db_version instanceof PDOStatement
					? (string) $_db_version->fetchColumn()
					: '';
				$min_db_version	= DB_MIN_VERSION['sqlite'];
			}
			else
			{
				$_db_version	= $dblink->query("SELECT version()");
				$_db_version	= $_db_version instanceof PDOStatement
					? $_db_version->fetch(PDO::FETCH_ASSOC)
					: false;
				$db_version		= Ut::text(($_db_version['version()'] ?? ''));

				$config['db_vendor'] = preg_match('/MariaDB/', $db_version, $matches)
					? 'mariadb'
					: 'mysql';

				$min_db_version		= preg_match('/MariaDB/', $db_version, $matches)
					? DB_MIN_VERSION['mariadb']
					: DB_MIN_VERSION['mysql'];
			}

			$valid_db_version	= (bool) version_compare($db_version, $min_db_version, '>=');

			echo '<li>' . ($valid_db_version
				? _t('TestDatabaseVersion') . ' ' . output_image($valid_db_version)
				: Ut::perc_replace(
					_t('ErrorDatabaseVersion'),
					'<code>' . Ut::html((string) $db_version) . '</code>',
					'<code>' . Ut::html((string) $min_db_version) . '</code>') . ' ' .
					output_image($valid_db_version)
				) . '</li>';

				$fatal_error = !$valid_db_version;
		}

		echo '</ul>' . "\n";
		echo '<br>' . "\n";
		install_flush();

		if (!$fatal_error)
		{
			install_step(_t('InstallTables'));
			install_fail_fast_locks();
			install_flush();

			require_once __DIR__ . '/_insert_config.php';
			require_once __DIR__ . '/_insert_default.php';

			if ($config['db_driver'] === 'pgsql')
			{
				require_once __DIR__ . '/database/pgsql.php';
				require_once __DIR__ . '/database/pgsql_updates.php';
			}
			else if ($config['db_driver'] == 'sqlite_pdo')
			{
				require_once __DIR__ . '/database/sqlite.php';
				require_once __DIR__ . '/database/sqlite_updates.php';
			}
			else
			{
				require_once __DIR__ . '/database/mysql.php';
				require_once __DIR__ . '/database/mysql_updates.php';
			}

			require_once __DIR__ . '/_insert_queries.php';

			if ($config['db_driver'] === 'pgsql')
			{
				// The name columns rely on this ICU collation. Creating it is a
				// hard requirement: never substitute the database default.
				$collation_created = test_pdo(
					'PostgreSQL / ICU',
					$create_collation,
					_t('ErrorDbConnection')
				);

				if ($collation_created)
				{
					$collation_result	= $dblink->query($verify_collation);
					$collation_ok		= $collation_result instanceof PDOStatement
						&& in_array($collation_result->fetchColumn(), [true, 1, '1', 't'], true);

					test(
						'PostgreSQL / ICU',
						$collation_ok,
						_t('ErrorDbConnection')
					);
					$fatal_error = !$collation_ok;
				}
				else
				{
					$fatal_error = true;
				}

				if ($fatal_error)
				{
					break;
				}
			}

			if (isset($config['DeleteTables']) && $config['DeleteTables'] == 'on')
			{
				echo '<h2>' . _t('DeletingTables') . '</h2>' . "\n";
				echo '<ol>' . "\n";

				foreach ($delete_table as $value)
				{
					test_pdo(
						Ut::perc_replace(_t('DeletingTable'), '<code>' . $value[0] . '</code>'),
						$value[1],
						Ut::perc_replace(_t('ErrorDeletingTable'), '<code>' . $value[0] . '</code>')
					);
				}

				echo '<li>' . _t('DeletingTablesEnd') . '</li>' . "\n";
				echo '</ol>' . "\n";
				echo '<br>' . "\n";

				$version = 0;
			}

			// new installation
			if ($version == '0')
			{
				echo '<h2>' . _t('InstallTables') . '</h2>' . "\n";
				echo '<ol>' . "\n";

				foreach ($create_table as $value)
				{
					test_pdo(
						Ut::perc_replace(_t('CreatingTable'), '<code>' . $value[0] . '</code>'),
						$value[1],
						Ut::perc_replace(_t('ErrorCreatingTable'), '<code>' . $value[0] . '</code>')
					);
				}

				if ($config['db_driver'] == 'sqlite_pdo')
				{
					$dblink->query("PRAGMA journal_mode=WAL");
				}

				foreach ($create_trigger as $n => $value)
				{
					test_pdo(
						Ut::perc_replace(_t('CreatingTrigger'), '<code>' . $n . '</code>'),
						$value,
						Ut::perc_replace(_t('ErrorCreatingTrigger'), '<code>' . $n . '</code>')
					);
				}

				foreach ($insert_records as $value)
				{
					test_pdo(
						$value[0],
						$value[1],
						Ut::perc_replace(_t('ErrorAlreadyExists'), '<code>' . Ut::html((string) $value[2]) . '</code>')
					);
				}

				test_pdo(
					_t('InstallLogoImage'),
					$insert_logo_image,
					Ut::perc_replace(_t('ErrorAlreadyExists'), _t('LogoImage'))
				);

				echo '</ol>' . "\n";
			}
			else
			{
				// The funny upgrading stuff. Make sure these are in order!
				uksort($upgrade, function($a, $b) {
					return version_compare ($a, $b);
				});

				foreach (array_keys($upgrade) as $to_version) // index == value, BTW
				{
					if (version_compare($version, $to_version, '<='))
					{
						echo '<h2>Wacko ' . $to_version . ' ' . _t('To') . ' ' . WACKO_VERSION . '</h2>' . "\n";
						echo '<ol>' . "\n";

						foreach ($upgrade[$to_version] as $value)
						{
							test_pdo(
								Ut::perc_replace($upgrade_msg[$value[0]]['ok'], '<code>' . $value[1] . '</code>'),
								$value[2],
								Ut::perc_replace($upgrade_msg[$value[0]]['error'], '<code>' . $value[1] . '</code>')
							);
						}

						echo '</ol>' . "\n";
					}
				}
			}

			echo '<br>' . "\n";
			echo '<h2>' . _t('InstallDefaultData') . '</h2>' . "\n";
			echo '<ul>' . "\n";

			// inserting config values
			test_pdo(
				_t('InstallConfigValues'),
				$insert_config,
				Ut::perc_replace(_t('ErrorAlreadyExists'), _t('ConfigValues'))
			);

			echo '<li>' . _t('InstallPagesBegin');
			install_step(strip_tags(_t('InstallPagesBegin')));
			install_flush();
			require_once __DIR__ . '/insert_pages.php';
			echo '</li>' . "\n";

			if ($config['db_driver'] === 'pgsql')
			{
				foreach ($sync_identity_sequences as $sequence_query)
				{
					test_pdo(
						Ut::perc_replace(_t('UpdateTable'), '<code>identity</code>'),
						$sequence_query,
						Ut::perc_replace(_t('ErrorUpdatingTable'), '<code>identity</code>')
					);
				}
			}

			echo '<li>' . _t('InstallPagesEnd') . '</li>' . "\n";
			echo '</ul>' . "\n";
		}

		break;
}
}
catch (Throwable $e)
{
	install_report($e->getMessage()
		. ($e->getCode() ? ' (' . $e->getCode() . ')' : '')
		. ' in ' . $e->getFile() . ':' . $e->getLine());
}

if (!$fatal_error)
{
?>
<p><?php echo Ut::perc_replace(_t('NextStep'), '<code>' . CONFIG_FILE . '</code>');?></p>
<form action="<?php echo Ut::html((string) $base_path); ?>?installAction=write-config" method="post" name="install_database">
<?php
	// Persist the detected vendor and the normalized connection settings.
	// In particular, a blank PostgreSQL port becomes its actual default.
	foreach ([
		'db_driver', 'db_host', 'db_port', 'db_name', 'db_user', 'db_password',
		'db_charset', 'db_collation', 'db_engine', 'db_vendor', 'sql_mode',
		'table_prefix',
	] as $key)
	{
		$config_parameters[$key] = $config[$key];
	}

	write_config_hidden_nodes($config_parameters);
?>
	<button type="submit" class="next"><?php echo _t('Continue');?></button>
</form>
<?php
}
else
{
?>
<button type="button" class="next" data-action="back"><?php echo _t('Back');?></button>
<button type="button" class="next" data-action="reload"><?php echo _t('TryAgain');?></button>
<?php
}
?>
