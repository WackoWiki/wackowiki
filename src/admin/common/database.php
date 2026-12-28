<?php

if (!defined('IN_WACKO'))
{
	exit('No direct script access allowed');
}

/**
 * The panel of the administration runs in the scope of the engine of the
 * wiki.
 *
 * @var Wacko $engine
 */

########################################################
##   Common database backup variables and functions   ##
########################################################

// define db tables
// we really want this up to date
if (!isset($tables, $directories))
{
	$prefix	= $engine->prefix;
	$tables	= [
		$prefix . 'acl' => [
			'name'	=> $prefix . 'acl',
			'where'	=> 'page_id',
			'order'	=> 'page_id',
			'limit'	=> 1000
		],
		$prefix . 'auth_token' => [
			'name'	=> $prefix . 'auth_token',
			'where'	=> false,
			'order'	=> 'user_id',
			'limit'	=> 1000
		],
		$prefix . 'cache' => [
			'name'	=> $prefix . 'cache',
			'where'	=> false,
			'order'	=> 'cache_id',
			'limit'	=> 1000
		],
		$prefix . 'config' => [
			'name'	=> $prefix . 'config',
			'where'	=> false,
			'order'	=> 'config_id',
			'limit'	=> 500
		],
		$prefix . 'category' => [
			'name'	=> $prefix . 'category',
			'where'	=> false,
			'order'	=> 'category_id',
			'limit'	=> 1000
		],
		$prefix . 'category_assignment' => [
			'name'	=> $prefix . 'category_assignment',
			'where'	=> 'assignment_id',
			'order'	=> 'assignment_id',
			'limit'	=> 1000
		],
		$prefix . 'external_link' => [
			'name'	=> $prefix . 'external_link',
			'where'	=> 'page_id',
			'order'	=> 'page_id',
			'limit'	=> 1000
		],
		$prefix . 'file' => [
			'name'	=> $prefix . 'file',
			'where'	=> false,
			'order'	=> 'file_id',
			'limit'	=> 1000
		],
		$prefix . 'file_link' => [
			'name'	=> $prefix . 'file_link',
			'where'	=> 'file_link_id',
			'order'	=> 'file_link_id',
			'limit'	=> 1000
		],
		$prefix . 'log' => [
			'name'	=> $prefix . 'log',
			'where'	=> false,
			'order'	=> 'log_time',
			'limit'	=> 1000
		],
		$prefix . 'machine_event' => [
			'name'	=> $prefix . 'machine_event',
			'where'	=> false,
			'order'	=> 'event_id',
			'limit'	=> 1000
		],
		$prefix . 'mail_queue' => [
			'name'	=> $prefix . 'mail_queue',
			'where'	=> false,
			'order'	=> 'queue_id',
			'limit'	=> 1000
		],
		$prefix . 'mail_worker' => [
			'name'	=> $prefix . 'mail_worker',
			'where'	=> false,
			'order'	=> 'worker_id',
			'limit'	=> 1000
		],
		$prefix . 'menu' => [
			'name'	=> $prefix . 'menu',
			'where'	=> false,
			'order'	=> 'menu_id',
			'limit' => 1000
		],
		$prefix . 'page' => [
			'name'	=> $prefix . 'page',
			'where'	=> true,
			'order'	=> 'tag',
			'limit'	=> 500
		],
		$prefix . 'page_link' => [
			'name'	=> $prefix . 'page_link',
			'where'	=> 'from_page_id',
			'order'	=> 'from_page_id',
			'limit'	=> 1000
		],
		$prefix . 'referrer' => [
			'name'	=> $prefix . 'referrer',
			'where'	=> 'page_id',
			'order'	=> 'page_id',
			'limit'	=> 1000
		],
		$prefix . 'revision' => [
			'name'	=> $prefix . 'revision',
			'where'	=> 'revision_id',
			'order'	=> 'revision_id',
			'limit'	=> 500
		],
		$prefix . 'user' => [
			'name'	=> $prefix . 'user',
			'where'	=> false,
			'order'	=> 'user_id',
			'limit'	=> 1000
		],
		$prefix . 'user_setting' => [
			'name'	=> $prefix . 'user_setting',
			'where'	=> false,
			'order'	=> 'user_id',
			'limit'	=> 1000
		],
		$prefix . 'usergroup' => [
			'name'	=> $prefix . 'usergroup',
			'where'	=> false,
			'order'	=> 'group_id',
			'limit'	=> 1000
		],
		$prefix . 'usergroup_member' => [
			'name'	=> $prefix . 'usergroup_member',
			'where'	=> false,
			'order'	=> 'group_id',
			'limit'	=> 1000
		],
		$prefix . 'watch' => [
			'name'	=> $prefix . 'watch',
			'where'	=> 'page_id',
			'order'	=> 'page_id',
			'limit'	=> 1000
		],
		$prefix . 'word' => [
			'name'	=> $prefix . 'word',
			'where'	=> false,
			'order'	=> 'word_id',
			'limit'	=> 1000
		]
	];

	// define files dirs
	$directories = [
		# CACHE_FEED_DIR,
		# CACHE_PAGE_DIR,
		# CACHE_SQL_DIR,
		# CACHE_TEMPLATE_DIR,
		# THUMB_DIR,
		# THUMB_LOCAL_DIR,
		UPLOAD_GLOBAL_DIR,
		UPLOAD_LOCAL_DIR
	];
}
else
{
	die('Error in admin module "database.php": unable to register ' .
		'common variables: already defined.');
}

/**
 * Keep only scalar values of a system-log filter and normalize them to text.
 *
 * @param array<array-key, mixed> $input
 * @return array<string, string>
 */
function admin_log_filter_input(array $input): array
{
	$filter = [];
	$invalid = false;

	foreach ($input as $key => $value)
	{
		if (is_string($key))
		{
			$filter[$key] = Ut::text($value);
			$invalid = $invalid || (!is_string($value) && !is_int($value) && !is_float($value) && !is_bool($value));
		}
	}

	if ($invalid)
	{
		// An invalid filter must never broaden a filtered purge into a purge
		// of every row. A private-use marker has no match in ordinary messages.
		$filter['q'] = "\u{E000}";
	}

	return $filter;
}

function ensure_dir(string $dir): void
{
	if (!is_dir($dir))
	{
		mkdir($dir);
	}

	@chmod($dir, CHMOD_DIR);
}

/**
 * Normalize a scalar value that came from the database into text.
 *
 * @param mixed  $value   The value of the database.
 * @param string $context The name of the value in an error message.
 */
function admin_database_required_string(mixed $value, string $context): string
{
	if (is_scalar($value))
	{
		return Ut::text($value);
	}

	throw new RuntimeException('Invalid value for ' . $context . '.');
}

/**
 * Normalize a scalar value that came from the database into text.
 *
 * A missing value is empty text, as the values of the database layer are
 * empty strings when the column has no value.
 *
 * @param mixed  $value   The value of the database.
 * @param string $context The name of the value in an error message.
 */
function admin_database_optional_string_value(mixed $value, string $context): string
{
	if ($value === null)
	{
		return '';
	}

	return admin_database_required_string($value, $context);
}

/**
 * Normalize an integer value that came from the database.
 *
 * @param mixed  $value   The value of the database.
 * @param string $context The name of the value in an error message.
 */
function admin_database_integer_value(mixed $value, string $context): int
{
	if (is_int($value))
	{
		return $value;
	}

	if (is_bool($value))
	{
		return Ut::integer($value);
	}

	if (is_float($value) && is_finite($value) && floor($value) === $value)
	{
		return Ut::integer($value);
	}

	if (is_string($value) && preg_match('/^-?[0-9]+$/D', $value) === 1)
	{
		return Ut::integer($value);
	}

	throw new RuntimeException('Invalid integer value for ' . $context . '.');
}

/**
 * Read and validate the definition of a table of the backup.
 *
 * @param array<string, mixed> $tables The definition of the tables.
 *
 * @return array{name: string, where: string|bool, order: string, limit: int}
 */
function admin_backup_table_definition(array $tables, string $table): array
{
	if (!isset($tables[$table]) || !is_array($tables[$table]))
	{
		throw new RuntimeException('The backup does not know the table ' . $table . '.');
	}

	$definition = $tables[$table];
	$name = admin_database_required_string($definition['name'] ?? null, 'name of table ' . $table);
	$where = $definition['where'] ?? null;

	if (!is_string($where) && !is_bool($where))
	{
		throw new RuntimeException('Invalid filter of table ' . $table . '.');
	}

	$order = admin_database_required_string($definition['order'] ?? null, 'order of table ' . $table);
	$limit = admin_database_integer_value($definition['limit'] ?? null, 'limit of table ' . $table);

	return [
		'name'	=> $name,
		'where'	=> $where,
		'order'	=> $order,
		'limit'	=> $limit,
	];
}

/**
 * Normalize the cells of a database row before they enter a text dump.
 *
 * @param array<string, mixed> $row   The row of the database.
 * @param string                $table The name of the table of the row.
 *
 * @return array<string, string>
 */
function admin_database_row_to_strings(array $row, string $table): array
{
	$strings = [];

	foreach ($row as $name => $value)
	{
		if (is_resource($value))
		{
			$contents = stream_get_contents($value);

			if ($contents === false)
			{
				throw new RuntimeException('A binary column of table ' . $table . ' cannot be read.');
			}

			$value = $contents;
		}

		$strings[$name] = admin_database_optional_string_value($value, 'column ' . $name . ' of table ' . $table);
	}

	return $strings;
}

/**
 * Whether the wiki runs on PostgreSQL.
 *
 * The driver is the authoritative answer. The vendor and the engine are
 * accepted as well so that a settings double and an older configuration can
 * use the administration helpers without pretending to be MySQL.
 */
function admin_database_is_postgresql(Wacko $engine): bool
{
	return $engine->db->db_driver === 'pgsql'
		|| $engine->db->db_vendor === 'postgresql'
		|| $engine->db->db_engine === 'PostgreSQL';
}

/**
 * Whether the wiki runs on MySQL or MariaDB.
 */
function admin_database_is_mysql(Wacko $engine): bool
{
	if ($engine->db->is_sqlite || admin_database_is_postgresql($engine))
	{
		return false;
	}

	return in_array($engine->db->db_driver, ['mysqli', 'mysql_pdo'], true)
		|| in_array($engine->db->db_vendor, ['mysql', 'mariadb'], true)
		|| in_array($engine->db->db_engine, ['InnoDB', 'MyISAM'], true);
}

/**
 * Quote an identifier that comes from the catalog of PostgreSQL.
 */
function admin_postgresql_identifier(string $identifier): string
{
	return '"' . str_replace('"', '""', $identifier) . '"';
}

/**
 * The schema in which the wiki tables live.
 */
function admin_postgresql_schema(Wacko $engine): string
{
	$row = $engine->db->load_single('SELECT current_schema() AS schema_name');
	$schema = admin_database_optional_string_value(
		$row['schema_name'] ?? null,
		'schema name of the PostgreSQL database'
	);

	if ($schema === '')
	{
		throw new RuntimeException('PostgreSQL did not provide the schema of the wiki tables.');
	}

	return $schema;
}

/**
 * A table archive does not contain the custom collation of its name columns.
 * Recreate and verify that collation before a full archive is restored.
 */
function admin_postgresql_ensure_collation(Wacko $engine): void
{
	$engine->db->sql_query(
		'CREATE COLLATION IF NOT EXISTS "wacko_unicode_ci_ai" (' .
			"provider = icu, locale = 'und-u-ks-level1', deterministic = false)"
	);
	$row = $engine->db->load_single(
		'SELECT EXISTS (
			SELECT 1 FROM pg_collation
			WHERE collname = \'wacko_unicode_ci_ai\'
				AND collnamespace = (SELECT oid FROM pg_namespace WHERE nspname = current_schema())
				AND collprovider = \'i\'
				AND colllocale = \'und-u-ks-level1\'
				AND collisdeterministic = false
		) AS valid'
	);

	if (!in_array($row['valid'] ?? null, [true, 1, '1', 't'], true))
	{
		throw new RuntimeException('PostgreSQL could not create the required wacko_unicode_ci_ai collation.');
	}
}

// set backup directory
function set_pack_dir(int $time): string
{
	// check dir name and create if not exists
	$pack	= date('Y_md_His', $time);
	$dir	= Ut::file_path(BACKUP_DIR, $pack);

	clearstatcache();
	ensure_dir($dir);

	return $dir . '/';
}

// TODO: modify and move to Ut class?
// https://stackoverflow.com/a/21409562
function get_directory_size(string $path): int
{
	$bytes_total	= 0;
	$path			= realpath($path);

	if ($path !== false && file_exists($path))
	{
		foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS)) as $object)
		{
			if (!$object instanceof SplFileInfo)
			{
				continue;
			}

			$size = $object->getSize();

			if ($size !== false)
			{
				$bytes_total += $size;
			}
		}
	}

	return $bytes_total;
}

// delete backup pack from the server
function remove_pack(string $pack, Wacko $engine): bool
{
	$pack_dir	= Ut::file_path(BACKUP_DIR, $pack);
	$pack_file	= Ut::file_path(BACKUP_DIR, $pack . '.tar');

	// read log
	$text	= file_get_contents(Ut::file_path($pack_dir, BACKUP_FILE_LOG));
	$log	= Ut::unserialize($text);
	$files	= is_array($log)
		? admin_database_optional_string_value($log['files'] ?? null, 'file list of backup ' . $pack)
		: '';

	// get subdirs list (in reverse order)
	$subdirs = explode(';', $files);
	rsort($subdirs);

	// remove subdirs contents
	foreach ($subdirs as $subdir)
	{
		if ($subdir)
		{
			$dir = Ut::file_path($pack_dir, $subdir);
			Ut::purge_directory($dir, 0, GLOB_ALL);
			rmdir($dir);

			// recursively remove subdirs in path
			while (($i = strrpos($subdir, '/')) !== false)
			{
				$subdir = substr($subdir, 0, $i);
				@rmdir(Ut::file_path($pack_dir, $subdir)); // @ - coz dir can be non-empty
			}
		}
	}

	// remove pack contents and directory
	if (is_dir($pack_dir))
	{
		Ut::purge_directory($pack_dir, 0, GLOB_ALL);
		rmdir($pack_dir);
	}

	if (is_file($pack_file))
	{
		if (@unlink($pack_file))
		{
			clearstatcache();
		}
		else
		{
			$engine->set_message($engine->_t('FileRemovedFromFSError'), 'error');
		}
	}

	return true;
}

function create_archive(string $pack): bool
{
	try
	{
		// make sure the script has enough time to run (300 seconds = 5 minutes)
		ini_set('max_execution_time', '300');
		ini_set('set_time_limit', '0');

		$dir	= Ut::file_path(BACKUP_DIR, $pack);
		$file	= Ut::file_path(BACKUP_DIR, $pack . '.tar');

		$archive = new PharData($file);
		$archive->buildFromDirectory($dir);
		#$archive->compress(Phar::GZ);

		#echo 'Compressing all files done, check your server for the file ' . ' <code>' . Ut::html($file) . '</code>';
	}
	catch (Exception $e)
	{
		echo $e->getMessage();
	}

	return true;
}

function extract_archive(string $pack): void
{
	try
	{
		$dir	= Ut::file_path(BACKUP_DIR, $pack);
		$file	= Ut::file_path(BACKUP_DIR, $pack . '.tar');

		$archive = new PharData($file);
		$archive->extractTo($dir);
	}
	catch (Exception $e)
	{
		echo $e->getMessage();
	}
}

// construct sql for table restoration
function get_table(Wacko $engine, string $table, bool $drop = true): string
{
	/***************************************************************************
	*	We will attempt to create a file based backup of all the data in the
	*	users WackoWiki database. The resulting file should be able to be imported by
	*	the db_restore.php function, or by using the mysql command_line
	***************************************************************************/

	$index			= [];
	$schema_create	= '';
	$field_query	= "SHOW FULL COLUMNS FROM $table";
	$key_query		= "SHOW KEYS FROM $table";

	if ($drop)
	{
		$schema_create .= "DROP TABLE IF EXISTS `$table`;\n";
	}

	$schema_create .= "CREATE TABLE IF NOT EXISTS `$table` (\n";

	// get the fields...
	$result = $engine->db->load_all($field_query);

	foreach ($result as $row)
	{
		$schema_create .= '	`' . Ut::text($row['Field']) . '` ' . Ut::text($row['Type']);

		// set collation
		if (!empty($row['Collation']))
		{
			$schema_create .= ' COLLATE ' . Ut::text($row['Collation']);
		}

		if ($row['Null'] != 'YES')
		{
			$schema_create .= ' NOT NULL';
		}

		// provide timestamp with CURRENT_TIMESTAMP without quotes
		if (!empty($row['Default'])
			&& (($row['Type'] == 'timestamp' && ($row['Default'] == 'CURRENT_TIMESTAMP' || $row['Default'] == 'current_timestamp()'))
				|| ($row['Type'] == 'tinyint' && $row['Default'] == 'NULL')))
		{
			$schema_create .= ' DEFAULT ' . Ut::text($row['Default']);
		}
		else if (isset($row['Default']))
		{
			$schema_create .= ' DEFAULT \'' . Ut::text($row['Default']) . '\'';
		}

		if ($row['Extra'] != '')
		{
			$schema_create .= ' ' . Ut::text($row['Extra']);
		}

		$schema_create .= ",\n";
	}

	// drop the last ',\n' off ;)
	$schema_create = preg_replace('/,' . "\n" . '$/', '', $schema_create);

	// get any indexed fields from the database...
	$result = $engine->db->load_all($key_query);

	foreach ($result as $row)
	{
		$kname = Ut::text($row['Key_name']);

		if (($kname != 'PRIMARY') && ($row['Non_unique'] == 0))
		{
			$kname = 'UNIQUE|' . $kname;
		}
		else if ($kname != 'PRIMARY' && $row['Index_type'] == 'FULLTEXT')
		{
			$kname = 'FULLTEXT|' . $kname;
		}

		if (!is_array($index[$kname] ?? null))
		{
			$index[$kname] = [];
		}

		$index[$kname][] = '`' . Ut::text($row['Column_name']) . '`' . ($row['Sub_part'] ? '(' . Ut::text($row['Sub_part']) . ')' : '' );
	}

	foreach ($index as $x => $columns)
	{
		$schema_create .= ", \n";

		if ($x == 'PRIMARY')
		{
			$schema_create .= '	PRIMARY KEY (' . implode(', ', $columns) . ')';
		}
		else if (str_starts_with($x, 'UNIQUE'))
		{
			$schema_create .= '	UNIQUE `' . substr($x,7) . '` (' . implode(', ', $columns) . ')';
		}
		else if (str_starts_with($x, 'FULLTEXT'))
		{
			$schema_create .= '	FULLTEXT KEY `' . substr($x,9) . '` (' . implode(', ', $columns) . ')';
		}
		else
		{
			$schema_create .= "	KEY `$x` (" . implode(', ', $columns) . ')';
		}
	}

	$schema_create .= "\n) " .
		"ENGINE={$engine->db->db_engine} " .
		"CHARSET={$engine->db->db_charset} " .
		"COLLATE={$engine->db->db_collation};";

	return $schema_create;
}

/**
 * Create the trigger functions before a PostgreSQL archive is restored.
 *
 * Prefix-limited pg_dump archives contain the triggers of selected tables but
 * not their functions. Creating the functions first lets pg_restore recreate
 * those triggers even when the public schema was dropped beforehand.
 */
function admin_machine_event_restore_functions(Wacko $engine): void
{
	$config = [
		'table_prefix'	=> $engine->prefix,
		'db_driver'		=> 'pgsql',
		'db_charset'	=> $engine->db->db_charset,
		'db_collation'	=> $engine->db->db_collation,
		'db_engine'		=> $engine->db->db_engine,
	];
	$create_trigger = [];
	$machine_event = require dirname(__DIR__, 2) . '/setup/database/machine_events.php';
	/** @var array{triggers: array<string, string>, drops: array<string, string>, create_trigger: array<string, string>} $machine_event */
	$machine_event_triggers = $machine_event['triggers'];

	foreach (['machine_page_function', 'machine_file_function'] as $name)
	{
		$engine->db->sql_query($machine_event_triggers[$name]);
	}
}

/**
 * Rebuild the row triggers of the machine synchronization stream.
 *
 * Full database restores can drop and recreate the content tables. The backup
 * formats restore their own schema; this final step guarantees that every
 * dialect also has the current capture definitions.
 */
function admin_machine_event_restore_triggers(Wacko $engine): void
{
	$config = [
		'table_prefix'	=> $engine->prefix,
		'db_driver'		=> $engine->db->db_driver,
		'db_charset'	=> $engine->db->db_charset,
		'db_collation'	=> $engine->db->db_collation,
		'db_engine'		=> $engine->db->db_engine,
	];
	$create_trigger = [];
	$machine_event = require dirname(__DIR__, 2) . '/setup/database/machine_events.php';
	/** @var array{triggers: array<string, string>, drops: array<string, string>, create_trigger: array<string, string>} $machine_event */
	$machine_event_triggers = $machine_event['triggers'];
	$machine_event_trigger_drops = $machine_event['drops'];

	foreach ($machine_event_trigger_drops as $statement)
	{
		$engine->db->sql_query($statement);
	}

	foreach ($machine_event_triggers as $statement)
	{
		$engine->db->sql_query($statement);
	}
}

/**
 * The ids of the pages of a cluster.
 *
 * The backup of a cluster keeps the files of the pages of the cluster: the
 * names of the files hold the id of their page. The ids of the pages are read
 * once, the backup of the tables and the backup of the files use them.
 *
 * The state of the backup belongs to the panel of the administration, the
 * engine of the wiki does not know it.
 *
 * @param Wacko  $engine The engine of the wiki.
 * @param string $root   The name of the cluster.
 *
 * @return list<int> The ids of the pages of the cluster.
 */
function admin_cluster_page_ids(Wacko $engine, string $root): array
{
	$cluster_pages = [];

	$pages = $engine->db->load_all(
		'SELECT page_id ' .
		'FROM ' . $engine->prefix . 'page ' .
		'WHERE tag LIKE ' . $engine->db->q($root . '/%') . ' ' .
			'OR tag = ' . $engine->db->q($root) . ' ');

	foreach ($pages as $page)
	{
		$cluster_pages[] = Ut::integer($page['page_id']);
	}

	return $cluster_pages;
}

/**
 * The clause that limits a table of a backup to a cluster.
 *
 * An empty cluster is represented by the id zero, not by an empty IN list:
 * MySQL and PostgreSQL reject IN (), and an empty list must select no rows.
 *
 * @param array<string, array<string, mixed>> $tables The definition of the tables.
 */
function admin_backup_table_where(Wacko $engine, array $tables, string $table, string $root): string
{
	$definition = admin_backup_table_definition($tables, $table);

	if (!$root || !$definition['where'])
	{
		return '';
	}

	$page_ids = admin_cluster_page_ids($engine, $root);
	$ids = $page_ids ? implode(', ', $page_ids) : '0';

	if ($table != $engine->prefix . 'page')
	{
		return 'WHERE ' . Ut::text($definition['where']) . ' IN (' . $ids . ') ';
	}

	return 'WHERE tag LIKE ' . $engine->db->q($root . '/%') . ' '
		. 'OR tag = ' . $engine->db->q($root) . ' '
		. 'OR comment_on_id IN (' . $ids . ') ';
}

/**
 * Extract and compress table dump into the out file.
 *
 * @param Wacko                               $engine The engine of the wiki.
 * @param array<string, array<string, mixed>> $tables The definition of the tables.
 * @param string                              $pack   The name of the pack of the backup.
 * @param string                              $table  The name of the table.
 * @param string                              $root   The name of the cluster of the table.
 */
function get_data(Wacko $engine, array $tables, string $pack, string $table, string $root = ''): int
{
	$where = '';
	$tweak = '';

	$definition = admin_backup_table_definition($tables, $table);
	$where = admin_backup_table_where($engine, $tables, $table, $root);

	$order = 'ORDER BY ' . $definition['order'] . ' ';
	$limit = (admin_database_is_postgresql($engine)
		? 'LIMIT ' . $definition['limit'] . ' OFFSET %1 '
		: 'LIMIT %1, ' . $definition['limit'] . ' ');

	// tweak
	if ($table == $engine->prefix . 'page')
	{
		$tweak = true;
	}

	// check file existence
	clearstatcache();
	$file_name = Ut::file_path($pack, $table . BACKUP_FILE_DUMP_SUFFIX);

	if (file_exists($file_name) === true)
	{
		unlink($file_name);
	}

	// open file with write access
	$file = gzopen($file_name, 'ab' . BACKUP_COMPRESSION_RATE);

	if ($file === false)
	{
		throw new RuntimeException('The dump of the table cannot be opened: ' . $file_name);
	}

	// read table data until it's exhausted
	$r = 0;
	$t = 0;

	while (true == $data = $engine->db->load_all(
	"SELECT * FROM $table " .
	($where ?: '') .
	$order .
	Ut::perc_replace($limit, $r)))
	{
		foreach ($data as $row)
		{
			$r++;	// count rows for LIMIT clause

			// storage optimization tweak: don't save `body_r`
			// and `body_toc` fields for `page` table
			if ($tweak === true)
			{
				$row['body_r']		= '';
				$row['body_toc']	= '';
			}

			// escape divider chars
			$row = admin_database_row_to_strings($row, $table);
			$row = str_replace("\\", '\\\\', $row);
			$row = str_replace("\n", '\\n',  $row);
			$row = str_replace("\t", '\\t',  $row);

//			// prepare data
//			foreach ($row as $name => $cell)
//			{
//				$row[$name] = ( $cell == '' ? 'null' : $cell );
//			}

			// construct output
			$contents = implode("\t", $row) . "\n";

			// write data to the compressed file
			gzwrite($file, $contents);
			$t++;	// total rows processed
		}
	}

	// save and close file
	gzclose($file);
	chmod($file_name, CHMOD_FILE);

	return $t;
}

/**
 * Store compressed WackoWiki data files into the backup pack.
 *
 * @param Wacko       $engine      The engine of the wiki.
 * @param list<string> $directories The directories of the files of the wiki.
 * @param string      $pack        The name of the pack of the backup.
 * @param string      $dir         The name of the directory.
 * @param string      $root        The name of the cluster of the directory.
 */
function get_files(Wacko $engine, array $directories, string $pack, string $dir, string $root): int|false
{
	$cluster	= '';
	$error		= '';
	$matches	= [];

	// process only allowed directories
	if (!in_array($dir, $directories))
	{
		return false;
	}

	// set file mask for cluster backup
	if ($root && $dir == UPLOAD_LOCAL_DIR)
	{
		$cluster = true;
	}

	// create write (backup) subdir or restore path recursively if needed
	$offset = 0;

	while (($offlen = strpos($dir, '/', $offset)) !== false)
	{
		$offset = $offlen + 1;
		ensure_dir(Ut::file_path($pack, substr($dir, 0, $offlen)));
	}

	ensure_dir(Ut::file_path($pack, $dir));

	// The ids of the pages of the cluster: the query runs once, the loop
	// below reads every file of the directory.
	$cluster_page_ids = $cluster ? admin_cluster_page_ids($engine, $root) : [];

	// open read (data) dir and run through all files
	$t = 0;

	if ($dh = opendir($dir))
	{
		while (false !== ($file_name = readdir($dh)))
		{
			// for cluster backup process only affected cluster files
			if ($root && $cluster
				&& (preg_match('/@((d*\d)+)@/sm', $file_name, $matches)
					&& !in_array($matches[1], $cluster_page_ids))
			)
			{
				continue;
			}

			// subdirs skipped
			$fullname = Ut::file_path($dir, $file_name);

			if (!is_dir($fullname))
			{
				if (is_readable($fullname))
				{
					// open input and output files
					$filep		= fopen($fullname, 'rb');
					$packname	= Ut::file_path($pack, $dir, $file_name . BACKUP_FILE_GZIP_SUFFIX);
					$filez		= gzopen($packname, 'ab' . BACKUP_COMPRESSION_RATE);
					$r			= 0; // round number

					if ($filep === false || $filez === false)
					{
						if ($filep !== false)
						{
							fclose($filep);
						}

						if ($filez !== false)
						{
							gzclose($filez);
						}

						throw new RuntimeException('The file of the backup cannot be opened: ' . $fullname);
					}

					// compress and write data
					while ($data = fread($filep, BACKUP_MEMORY_STEP))
					{
						gzwrite($filez, $data);
						fseek($filep, (++$r) * BACKUP_MEMORY_STEP);
					}

					// close files
					gzclose($filez);
					fclose($filep);
					chmod($packname, CHMOD_FILE);
					$t++;	// total files processed
				}
				else
				{
					// show warning
					$error .= Ut::perc_replace(
							$engine->_t('CantReadFile'),
							'<code>' . $fullname . '</code>') .
						'<br>';
				}
			}
		}

		closedir($dh);

		if ($error)
		{
			$engine->show_message($error, 'error') ;
		}

		return $t;
	}

	return false;
}

// restore tables structure
function put_table(Wacko $engine, string $pack): int
{
	// read sql data
	$file	= Ut::file_path(BACKUP_DIR, $pack, BACKUP_FILE_STRUCTURE);
	$text	= file_get_contents($file);

	if ($text === false)
	{
		throw new RuntimeException('The structure of the backup cannot be read: ' . $file);
	}

	$sql	= explode(';', $text);

	array_pop($sql);

	// perform
	$t		= 0;

	foreach ($sql as $instruction)
	{
		$engine->db->sql_query($instruction);
		$t++;
	}

	return $t;
}

// insert table dump into the database
// $mode - sql instruction to be used (i.e. INSERT or REPLACE)
function put_data(Wacko $engine, string $pack, string $table, string $mode): int
{
	$point		= 0;

	// open table dump file with read access
	$file_name	= Ut::file_path(BACKUP_DIR, $pack, $table . BACKUP_FILE_DUMP_SUFFIX);
	$file		= gzopen($file_name, 'rb');

	if ($file === false)
	{
		throw new RuntimeException('The dump of the table cannot be opened: ' . $file_name);
	}

	// read and process file in iterations to the end
	$t			= 0;

	while (true == $data = gzread($file, BACKUP_MEMORY_STEP))
	{
		// determine length of the uncut data block
		// and sum it to all bytes read previously
		$clean = strrpos($data, "\n");

		if ($clean === false)
		{
			// the block of the file does not hold a cut row: it is the end
			// of the dump, the rows of the block are read as they are
			$clean = strlen($data);
			$point += $clean;
		}
		else
		{
			$point += $clean + 1;
		}

		// okay, this is it
		$data	= substr($data, 0, $clean);
		$data	= explode("\n", $data);
		$i		= 0;

		// setting the SQL Mode, disable possible Strict SQL Mode
		$engine->db->sql_query("SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION';");

		// processing...
		foreach ($data as $row)
		{
			// wipe current data row to stay in low memory boundaries
			$data[$i++] = '';

			$row = explode("\t", $row);

			// unescape divider chars
			foreach($row as &$rstr)
			{
				$rstr = strtr($rstr, [
					"\\\\"	=> "\\",
					'\\n'	=> "\n",
					'\\t'	=> "\t"
					]);
			}

			// prepare data
			$j = 0;

			foreach ($row as $cell)
			{
				// DEFAULT (NULL, '', etc.)
				if ($cell == '')
				{
					$row[$j++] = 'DEFAULT';
				}
				else
				{
					$row[$j++] = $engine->db->q($cell);
				}
			}

			// run and count sql query
			$engine->db->sql_query("$mode INTO $table VALUES ( " . implode(', ', $row) . ' )');
			$t++;	// rows processed
		}

		// set read pointer to the beginning of the next slack row
		gzseek($file, $point);
	}

	// close file
	gzclose($file);

	return $t;
}

/**
 * The columns of a table of PostgreSQL, in the order in which they are stored.
 *
 * Generated columns are reported but are never inserted explicitly. This is
 * what keeps a generated full-text-search column under the control of its
 * expression during a partial restore.
 *
 * @return list<array<string, string>>
 */
function admin_postgresql_columns(Wacko $engine, string $table): array
{
	$rows = $engine->db->load_all(
		'SELECT a.attname AS column_name, '
			. 'format_type(a.atttypid, a.atttypmod) AS data_type, '
			. 'a.attidentity AS identity, a.attgenerated AS generated, '
			. "COALESCE(pg_get_expr(d.adbin, d.adrelid), '') AS column_default "
		. 'FROM pg_catalog.pg_attribute a '
			. 'LEFT JOIN pg_catalog.pg_attrdef d '
				. 'ON d.adrelid = a.attrelid AND d.adnum = a.attnum '
		. 'WHERE a.attrelid = to_regclass(' . $engine->db->q($table) . ') '
			. 'AND a.attnum > 0 AND NOT a.attisdropped '
		. 'ORDER BY a.attnum'
	);
	$columns = [];

	foreach ($rows as $row)
	{
		$columns[] = [
			'column_name'	=> Ut::text(($row['column_name'] ?? '')),
			'data_type'		=> Ut::text(($row['data_type'] ?? '')),
			'identity'		=> Ut::text(($row['identity'] ?? '')),
			'generated'		=> Ut::text(($row['generated'] ?? '')),
			'column_default'	=> Ut::text(($row['column_default'] ?? '')),
		];
	}

	if (!$columns)
	{
		throw new RuntimeException('PostgreSQL table metadata is unavailable for ' . $table . '.');
	}

	return $columns;
}

/**
 * Write a cluster table as JSON rows without losing SQL types.
 *
 * PostgreSQL uses this format only for partial backups. A full site backup is
 * a custom pg_dump archive. Strings that are not UTF-8 (and streams returned
 * for bytea values) are base64 encoded, so binary data survives the trip.
 *
 * @param array<string, array<string, mixed>> $tables The definition of the tables.
 */
function admin_postgresql_get_data(Wacko $engine, array $tables, string $pack, string $table, string $root): int
{
	$columns = admin_postgresql_columns($engine, $table);
	$insertable = array_values(array_filter(
		$columns,
		static fn(array $column): bool => $column['generated'] === ''
	));
	$names = array_map(
		static fn(array $column): string => admin_postgresql_identifier($column['column_name']),
		$insertable
	);

	if (!$names)
	{
		throw new RuntimeException('PostgreSQL table has no restorable columns: ' . $table);
	}

	$definition = admin_backup_table_definition($tables, $table);
	$where = admin_backup_table_where($engine, $tables, $table, $root);
	$file_name = Ut::file_path($pack, $table . BACKUP_FILE_DUMP_SUFFIX);
	$file = gzopen($file_name, 'wb' . BACKUP_COMPRESSION_RATE);

	if ($file === false)
	{
		throw new RuntimeException('The dump of the table cannot be opened: ' . $file_name);
	}

	$offset = 0;
	$total = 0;

	try
	{
		while ($data = $engine->db->load_all(
			'SELECT ' . implode(', ', $names) . ' FROM ' . admin_postgresql_identifier($table) . ' '
				. $where
				. 'ORDER BY ' . $definition['order'] . ' '
				. 'LIMIT ' . $definition['limit'] . ' OFFSET ' . $offset
		))
		{
			foreach ($data as $row)
			{
				$offset++;

				if ($table == $engine->prefix . 'page')
				{
					$row['body_r'] = '';
					$row['body_toc'] = '';
				}

				foreach ($row as $name => $value)
				{
					if (is_resource($value))
					{
						$value = stream_get_contents($value);

						if ($value === false)
						{
							throw new RuntimeException('A binary column of ' . $table . ' cannot be read.');
						}
					}

					if (is_string($value)
						&& (!mb_check_encoding($value, 'UTF-8') || str_contains($value, "\0")))
					{
						$row[$name] = ['__wacko_binary' => base64_encode($value)];
					}
				}

				$json = json_encode(
					$row,
					JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION
				);
				gzwrite($file, $json . "\n");
				$total++;
			}
		}
	}
	finally
	{
		gzclose($file);
	}

	chmod($file_name, CHMOD_FILE);

	return $total;
}

/**
 * The columns of the first unique key that PostgreSQL can use for a conflict.
 *
 * The primary key wins. A plain unique index is the fallback for a table that
 * has no primary key; expression and partial indexes are not conflict targets.
 *
 * @return list<string>
 */
function admin_postgresql_conflict_columns(Wacko $engine, string $table): array
{
	$rows = $engine->db->load_all(
		'SELECT i.indexrelid::text AS index_id, i.indisprimary AS is_primary, '
			. 'a.attname AS column_name '
		. 'FROM pg_catalog.pg_index i '
			. 'JOIN pg_catalog.pg_attribute a '
				. 'ON a.attrelid = i.indrelid AND a.attnum = ANY (i.indkey) '
		. 'WHERE i.indrelid = to_regclass(' . $engine->db->q($table) . ') '
			. 'AND (i.indisprimary OR i.indisunique) '
			. 'AND i.indpred IS NULL AND i.indexprs IS NULL '
		. 'ORDER BY i.indisprimary DESC, i.indexrelid, a.attnum'
	);

	if (!$rows)
	{
		return [];
	}

	$index_id = Ut::text(($rows[0]['index_id'] ?? ''));
	$columns = [];

	foreach ($rows as $row)
	{
		if (Ut::text(($row['index_id'] ?? '')) !== $index_id)
		{
			break;
		}

		$columns[] = Ut::text($row['column_name']);
	}

	return $columns;
}

/**
 * Restore a JSON cluster dump with PostgreSQL conflict semantics.
 *
 * The replace option is ON CONFLICT DO UPDATE, never MySQL REPLACE. The
 * ignore option is ON CONFLICT DO NOTHING, never INSERT IGNORE. Explicit
 * identities use OVERRIDING SYSTEM VALUE and the owned sequences are moved
 * forward afterwards, without moving a sequence backwards.
 */
function admin_postgresql_put_data(Wacko $engine, string $pack, string $table, bool $ignore_duplicates): int
{
	$columns = admin_postgresql_columns($engine, $table);
	$insertable = array_values(array_filter(
		$columns,
		static fn(array $column): bool => $column['generated'] === ''
	));
	$quoted_table = admin_postgresql_identifier($table);
	$column_names = array_map(
		static fn(array $column): string => admin_postgresql_identifier($column['column_name']),
		$insertable
	);
	$override = array_filter(
		$insertable,
		static fn(array $column): bool => $column['identity'] === 'a'
	) ? ' OVERRIDING SYSTEM VALUE' : '';
	$conflict = $ignore_duplicates ? [] : admin_postgresql_conflict_columns($engine, $table);
	$quoted_conflict = array_map('admin_postgresql_identifier', $conflict);
	$file_name = Ut::file_path(BACKUP_DIR, $pack, $table . BACKUP_FILE_DUMP_SUFFIX);
	$file = gzopen($file_name, 'rb');

	if ($file === false)
	{
		throw new RuntimeException('The dump of the table cannot be opened: ' . $file_name);
	}

	$total = 0;

	try
	{
		while (($line = gzgets($file)) !== false)
		{
			if (trim($line) === '')
			{
				continue;
			}

			try
			{
				$row = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
			}
			catch (JsonException $error)
			{
				throw new RuntimeException(
					'The PostgreSQL cluster dump is not a JSON row dump: ' . $file_name,
					0,
					$error
				);
			}

			if (!is_array($row))
			{
				throw new RuntimeException('The PostgreSQL cluster dump has a broken row: ' . $file_name);
			}

			$values = [];

			foreach ($insertable as $column)
			{
				$name = $column['column_name'];

				if (!array_key_exists($name, $row))
				{
					throw new RuntimeException('The PostgreSQL cluster dump has no column ' . $name . ' for ' . $table . '.');
				}

				$value = $row[$name];

				if (is_array($value) && isset($value['__wacko_binary']))
				{
					$value = base64_decode(Ut::text($value['__wacko_binary']), true);

					if ($value === false)
					{
						throw new RuntimeException('The PostgreSQL cluster dump has broken binary data for ' . $table . '.');
					}
				}

				if ($value === null)
				{
					$values[] = 'NULL';
				}
				else if ($column['data_type'] === 'bytea')
				{
					$value = Ut::text($value);
					$hex = str_starts_with($value, '\\x') && ctype_xdigit(substr($value, 2))
						? substr($value, 2)
						: bin2hex($value);
					$values[] = $engine->db->q('\\x' . $hex) . '::bytea';
				}
				else if (is_bool($value))
				{
					$values[] = $value ? 'TRUE' : 'FALSE';
				}
				else if (is_int($value) || is_float($value))
				{
					$values[] = (string) $value;
				}
				else
				{
					$values[] = $engine->db->q(Ut::text($value));
				}
			}

			$sql = 'INSERT INTO ' . $quoted_table
				. ' (' . implode(', ', $column_names) . ')' . $override
				. ' VALUES (' . implode(', ', $values) . ')';

			if ($ignore_duplicates)
			{
				$sql .= ' ON CONFLICT DO NOTHING';
			}
			else
			{
				if (!$conflict)
				{
					throw new RuntimeException('PostgreSQL cannot replace rows of ' . $table . ': the table has no usable unique key.');
				}

				$updates = [];

				foreach ($insertable as $column)
				{
					$name = $column['column_name'];

					if (!in_array($name, $conflict, true))
					{
						$quoted = admin_postgresql_identifier($name);
						$updates[] = $quoted . ' = EXCLUDED.' . $quoted;
					}
				}

				$sql .= ' ON CONFLICT (' . implode(', ', $quoted_conflict) . ') '
					. ($updates ? 'DO UPDATE SET ' . implode(', ', $updates) : 'DO NOTHING');
			}

			$engine->db->sql_query($sql);
			$total++;
		}
	}
	finally
	{
		gzclose($file);
	}

	// Explicit ids do not advance an owned sequence. Move it only forward;
	// an empty table with an unused sequence still starts at its first value.
	foreach ($insertable as $column)
	{
		if ($column['identity'] === '' && !str_contains($column['column_default'], 'nextval('))
		{
			continue;
		}

		$sequence = 'pg_get_serial_sequence(' . $engine->db->q($table) . ', '
			. $engine->db->q($column['column_name']) . ')';
		$max = '(SELECT MAX(' . admin_postgresql_identifier($column['column_name'])
			. ') FROM ' . $quoted_table . ')';
		$engine->db->sql_query(
			'SELECT setval(' . $sequence . ', '
				. 'GREATEST(COALESCE(' . $max . ', 1), COALESCE(pg_sequence_last_value(' . $sequence . '), 1)), '
				. '(' . $max . ' IS NOT NULL OR pg_sequence_last_value(' . $sequence . ') IS NOT NULL))'
		);
	}

	return $total;
}

function sqlite_backup(string $source_db_path, string $backup_dir): string
{
	// Validate source database
	if (!file_exists($source_db_path))
	{
		throw new RuntimeException('Source database not found: ' . $source_db_path);
	}

	// Ensure backup directory exists
	ensure_dir($backup_dir);

	$backup_file = Ut::file_path($backup_dir, 'backup.db');

	// Check if backup file already exists (shouldn't due to timestamp)
	if (file_exists($backup_file))
	{
		throw new RuntimeException('Backup file already exists: ' . $backup_file);
	}

	// Open connection to source database
	// the constructor throws when the file cannot be opened
	$db = new SQLite3($source_db_path, SQLITE3_OPEN_READONLY);

	// Execute VACUUM INTO command
	$sql	= "VACUUM INTO '$backup_file'";
	$result	= $db->exec($sql);

	$db->close();

	if (!$result)
	{
		$error = $db->lastErrorMsg();
		throw new RuntimeException('Backup failed: ' . $error);
	}

	return $backup_file;
}

function sqlite_restore(string $pack, string $target_db_path): string
{
	$backup_file = Ut::file_path(BACKUP_DIR, $pack, 'backup.db');

	if (!file_exists($backup_file))
	{
		throw new RuntimeException('Backup file not found: ' . $backup_file);
	}

	// Optionally, back up current DB before overwriting
	/* if (file_exists($target_db_path))
	{
		$restore_backup = $target_db_path . '.restore_backup_' . date('Y-m-d_H-i-s');
		copy($target_db_path, $restore_backup);

		echo 'Existing database backed up to: ' . $restore_backup . "\n";
	} */

	// Perform restore
	if (!copy($backup_file, $target_db_path))
	{
		throw new RuntimeException('Failed to restore database to: ' . $target_db_path);
	}

	return $backup_file;
}

/**
 * Whether a backup belongs to the database engine of the running wiki.
 */
function admin_backup_same_engine(Wacko $engine, string $backup_engine): bool
{
	if (admin_database_is_postgresql($engine))
	{
		return in_array($backup_engine, ['PostgreSQL', 'pgsql', 'postgresql'], true);
	}

	if ($engine->db->is_sqlite)
	{
		return $backup_engine === 'SQLite3';
	}

	if (admin_database_is_mysql($engine))
	{
		return in_array($backup_engine, ['InnoDB', 'MyISAM'], true);
	}

	return false;
}

/**
 * Run a PostgreSQL client without a shell and without credentials in argv.
 *
 * The connection values travel in the environment understood by libpq. The
 * command itself is an array, so a table pattern, a space in a path or a
 * character special to a shell is one literal argument.
 *
 * @param list<string> $arguments The arguments after the name of the client.
 */
function admin_postgresql_run_client(Wacko $engine, string $client, array $arguments, string $working_directory): string
{
	if (!function_exists('proc_open'))
	{
		throw new RuntimeException('PostgreSQL backup requires proc_open; no database was changed.');
	}

	$binary = $engine->db->get_string($client . '_binary', $client);
	$binary = $binary !== '' ? $binary : $client;

	if ((str_contains($binary, '/') || str_contains($binary, '\\')) && !is_executable($binary))
	{
		throw new RuntimeException('PostgreSQL client is not executable: ' . $binary);
	}

	$environment = getenv();
	$connection = [
		'PGHOST'		=> (string) ($engine->db->db_host ?? ''),
		'PGPORT'		=> (string) ($engine->db->db_port ?? ''),
		'PGUSER'		=> (string) ($engine->db->db_user ?? ''),
		'PGPASSWORD'	=> (string) ($engine->db->db_password ?? ''),
		'PGDATABASE'	=> (string) ($engine->db->db_name ?? ''),
		'PGCONNECT_TIMEOUT'	=> '10',
	];

	if (($ssl_mode = (string) ($engine->db->db_sslmode ?? '')) !== '')
	{
		$connection['PGSSLMODE'] = $ssl_mode;
	}

	foreach ($connection as $name => $value)
	{
		if ($value !== '' || $name === 'PGPASSWORD')
		{
			$environment[$name] = $value;
		}
	}

	$stdout_file = tempnam($working_directory, '.pg-stdout-');
	$stderr_file = tempnam($working_directory, '.pg-stderr-');

	if ($stdout_file === false || $stderr_file === false)
	{
		if ($stdout_file !== false)
		{
			@unlink($stdout_file);
		}

		if ($stderr_file !== false)
		{
			@unlink($stderr_file);
		}

		throw new RuntimeException('Unable to create the PostgreSQL client log files.');
	}

	$descriptors = [
		0	=> ['pipe', 'r'],
		1	=> ['file', $stdout_file, 'w'],
		2	=> ['file', $stderr_file, 'w'],
	];
	$command = array_merge([$binary], $arguments);
	$process = null;

	try
	{
		$process = proc_open($command, $descriptors, $pipes, $working_directory, $environment);

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the PostgreSQL client ' . $client . '.');
		}

		// The clients need no standard input. Closing it also lets psql or a
		// client wrapper finish instead of waiting for more input.
		fclose($pipes[0]);
		$status = proc_close($process);
		$process = null;
		$stdout = (string) file_get_contents($stdout_file);
		$stderr = (string) file_get_contents($stderr_file);

		if ($status !== 0)
		{
			$detail = trim($stderr !== '' ? $stderr : $stdout);
			throw new RuntimeException(
				'PostgreSQL client ' . $client . ' failed with status ' . $status
					. ($detail !== '' ? ': ' . $detail : '.')
					. ' Check that the PostgreSQL 15+ client tools are installed and can connect.'
			);
		}

		return $stdout . $stderr;
	}
	finally
	{
		if (is_resource($process))
		{
			proc_terminate($process);
			proc_close($process);
		}

		@unlink($stdout_file);
		@unlink($stderr_file);
	}
}

/**
 * The owned sequences that belong to the selected tables.
 *
 * @param list<string> $tables The tables whose identity state is dumped.
 * @return list<string> The names of the sequences.
 */
function admin_postgresql_sequences(Wacko $engine, array $tables): array
{
	if (!$tables)
	{
		return [];
	}

	$quoted = array_map(static fn(string $table): string => $engine->db->q($table), $tables);
	$rows = $engine->db->load_all(
		'SELECT DISTINCT s.relname AS sequence_name '
		. 'FROM pg_catalog.pg_class s '
			. 'JOIN pg_catalog.pg_namespace n ON n.oid = s.relnamespace '
			. 'JOIN pg_catalog.pg_depend d ON d.objid = s.oid '
				. "AND d.classid = 'pg_class'::regclass AND d.refclassid = 'pg_class'::regclass "
				. "AND d.deptype IN ('a', 'i') "
			. 'JOIN pg_catalog.pg_class t ON t.oid = d.refobjid '
		. "WHERE s.relkind = 'S' AND n.nspname = current_schema() "
			. 'AND starts_with(s.relname, ' . $engine->db->q($engine->prefix) . ') '
			. 'AND t.relname IN (' . implode(', ', $quoted) . ') '
		. 'ORDER BY s.relname'
	);

	return array_map(
		static fn(array $row): string => Ut::text($row['sequence_name']),
		$rows
	);
}

/**
 * Make prefix-limited custom archives of the wiki with pg_dump.
 *
 * Only the selected wiki tables and their owned sequences enter an archive.
 * Extensions, other applications and every other schema object stay outside
 * it. The custom format keeps identities, bytea values, indexes and full-text-
 * search definitions exactly as PostgreSQL wrote them. Independent structure
 * and data selections become two archives so that a structure-only table never
 * contributes rows that the administrator did not select.
 *
 * @param array<string, array<string, mixed>> $tables The tables known to the wiki.
 * @param list<string>                       $structure The selected structures.
 * @param list<string>                       $data The selected table data.
 * @param string                             $root The cluster, or an empty full backup.
 */
function admin_postgresql_backup(Wacko $engine, array $tables, string $pack, array $structure, array $data, string $root = ''): string
{
	$known = array_keys($tables);
	$structure = array_values(array_intersect($structure, $known));
	$data = array_values(array_intersect($data, $known));
	$jobs = [];

	if ($root)
	{
		// The rows of a cluster are already in their JSON table dumps. This
		// archive is informational schema only and is never used to drop a
		// partially restored table.
		if ($structure)
		{
			$jobs[] = ['file' => 'structure.pg', 'objects' => $structure, 'option' => '--schema-only'];
		}
	}
	else if ($structure && $data && !array_diff($structure, $data) && !array_diff($data, $structure))
	{
		$jobs[] = ['file' => 'backup.pg', 'objects' => $structure, 'option' => ''];
	}
	else
	{
		if ($structure)
		{
			$jobs[] = ['file' => 'structure.pg', 'objects' => $structure, 'option' => '--schema-only'];
		}

		if ($data)
		{
			$jobs[] = ['file' => 'data.pg', 'objects' => $data, 'option' => '--data-only'];
		}
	}

	$created = [];
	$schema = $jobs ? admin_postgresql_identifier(admin_postgresql_schema($engine)) : '';

	foreach ($jobs as $job)
	{
		$archive = Ut::file_path($pack, $job['file']);
		$arguments = [
			'--format=custom',
			'--file=' . $archive,
			'--no-owner',
			'--no-privileges',
		];

		if ($job['option'] !== '')
		{
			$arguments[] = $job['option'];
		}

		foreach ($job['objects'] as $table)
		{
			$arguments[] = '--table=' . $schema . '.' . admin_postgresql_identifier($table);
		}

		// A table selector does not guarantee that the owned sequence and its
		// current value are dumped. Name every owned sequence explicitly, but
		// never a sequence of an unselected table.
		foreach (admin_postgresql_sequences($engine, $job['objects']) as $sequence)
		{
			$arguments[] = '--table=' . $schema . '.' . admin_postgresql_identifier($sequence);
		}

		admin_postgresql_run_client($engine, 'pg_dump', $arguments, $pack);

		if (!is_file($archive))
		{
			throw new RuntimeException('pg_dump completed without creating the archive: ' . $archive);
		}

		chmod($archive, CHMOD_FILE);
		$created[] = $archive;
	}

	return $created[0] ?? '';
}

/**
 * Restore a PostgreSQL backup and return its processing log.
 *
 * A full restore cleans only objects listed in the prefix-limited archive;
 * unrelated database objects are not dropped. A cluster restore never drops
 * a table: it uses the installed schema and applies its conflict option to
 * the rows of the cluster only.
 *
 * @param array<string, mixed>              $log The metadata of the backup.
 * @param array<string, array<string, mixed>> $tables The tables known to the wiki.
 */
function admin_postgresql_restore(Wacko $engine, string $pack, array $log, bool $ignore_duplicates, array $tables = []): string
{
	$cluster = Ut::text(($log['cluster'] ?? ''));
	$structure = array_values(array_filter(explode(';', Ut::text(($log['structure'] ?? '')))));
	$data = array_values(array_filter(explode(';', Ut::text(($log['data'] ?? '')))));

	if ($tables)
	{
		$known = array_keys($tables);
		$structure = array_values(array_intersect($structure, $known));
		$data = array_values(array_intersect($data, $known));
	}
	$directory = Ut::file_path(BACKUP_DIR, $pack);
	$output = [];

	if (!$cluster)
	{
		if (($log['backup_format'] ?? '') !== 'postgresql-custom-v1')
		{
			throw new RuntimeException('This package is not a PostgreSQL custom archive; restoring it with MySQL SQL is not supported.');
		}

		admin_postgresql_ensure_collation($engine);

		if ($structure)
		{
			admin_machine_event_restore_functions($engine);
		}

		$jobs = [];
		$combined = Ut::file_path($directory, 'backup.pg');
		$structure_archive = Ut::file_path($directory, 'structure.pg');
		$data_archive = Ut::file_path($directory, 'data.pg');

		if (is_file($combined))
		{
			$jobs[] = ['archive' => $combined, 'option' => '', 'clean' => true];
		}
		else
		{
			if ($structure)
			{
				if (!is_file($structure_archive))
				{
					throw new RuntimeException('PostgreSQL structure archive not found: ' . $structure_archive);
				}

				$jobs[] = ['archive' => $structure_archive, 'option' => '--schema-only', 'clean' => true];
			}

			if ($data)
			{
				if (!is_file($data_archive))
				{
					throw new RuntimeException('PostgreSQL data archive not found: ' . $data_archive);
				}

				$jobs[] = ['archive' => $data_archive, 'option' => '--data-only', 'clean' => false];
			}
		}

		if (!$jobs)
		{
			throw new RuntimeException('PostgreSQL backup archive not found in ' . $directory);
		}

		foreach ($jobs as $job)
		{
			$arguments = [
				'--format=custom',
				'--exit-on-error',
				'--single-transaction',
				'--no-owner',
				'--no-privileges',
				'--dbname=' . (string) $engine->db->db_name,
			];

			if ($job['clean'])
			{
				// pg_restore cleans only objects listed in this archive. No
				// database-wide drop and no unrelated object is involved.
				$arguments[] = '--clean';
				$arguments[] = '--if-exists';
			}
			else if ($replace = array_diff($data, $structure))
			{
				// A data-only archive has no schema objects to clean. Empty
				// exactly those tables whose schema is not being restored;
				// truncating them again after a schema restore is unnecessary.
				$quoted = array_map('admin_postgresql_identifier', array_values($replace));
				$engine->db->sql_query(
					'TRUNCATE TABLE ' . implode(', ', $quoted) . ' RESTART IDENTITY'
				);
			}

			if ($job['option'] !== '')
			{
				$arguments[] = $job['option'];
			}

			$arguments[] = $job['archive'];
			$output[] = admin_postgresql_run_client($engine, 'pg_restore', $arguments, $directory);
		}

		$output[] = 'PostgreSQL custom archive restored; objects outside the archive were left alone.';
	}
	else
	{
		if (($log['backup_format'] ?? '') !== 'postgresql-json-v1')
		{
			throw new RuntimeException('This package is not a PostgreSQL JSON cluster backup.');
		}

		if ($structure)
		{
			$output[] = 'PostgreSQL cluster restore kept the installed table structures; no table was dropped.';
		}

		foreach ($data as $table)
		{
			$total = admin_postgresql_put_data($engine, $pack, $table, $ignore_duplicates);
			$output[] = $table . ': ' . $total . ' records ('
				. ($ignore_duplicates ? 'ON CONFLICT DO NOTHING' : 'ON CONFLICT DO UPDATE') . ').';
		}
	}

	return implode("\n", array_filter($output));
}

/**
 * Decompress files and restore them into the filesystem.
 *
 * @param string $pack The name of the pack of the backup.
 * @param string $dir  The name of the directory.
 * @param bool   $keep Whether the files that are there are kept.
 *
 * @return array{0: int, 1: int}|false The number of the files that were restored
 *                                  and the number of the files that were kept.
 */
function put_files(string $pack, string $dir, bool $keep = false): array|false
{
	$total		= [];
	$total[0]	= 0;
	$total[1]	= 0;

	$pack_dir = Ut::file_path(BACKUP_DIR, $pack, $dir);

	// restore files subdir or full path recursively if needed
	$offset		= 0;

	while (($offlen = strpos($dir, '/', $offset)) !== false)
	{
		$offset = $offlen + 1;
		ensure_dir(substr($dir, 0, $offlen));
	}

	ensure_dir($dir);

	// open backup dir and run through all files
	if ($dh = opendir($pack_dir))
	{
		while (false !== ($file_name = readdir($dh)))
		{
			$plainfile = mb_substr($file_name, 0, - (mb_strlen(BACKUP_FILE_GZIP_SUFFIX)));

			// skip subdirs
			if (!is_dir(Ut::file_path($pack_dir, $file_name)))
			{
				$fullname = Ut::file_path($dir, $plainfile);

				// handle duplicates in target dir
				if (file_exists($fullname))
				{
					if ($keep)
					{
						// ignore
						$total[1]++;
						continue;
					}
					else
					{
						// replace
						unlink($fullname);
					}
				}

				// open input and output files
				$filez	= gzopen(Ut::file_path($pack_dir, $file_name), 'rb');
				$filep	= fopen($fullname, 'wb');
				$r		= 0; // round number

				if ($filez === false || $filep === false)
				{
					if ($filez !== false)
					{
						gzclose($filez);
					}

					if ($filep !== false)
					{
						fclose($filep);
					}

					throw new RuntimeException('The file of the backup cannot be opened: ' . $fullname);
				}

				// decompress and write data
				while ($data = gzread($filez, BACKUP_MEMORY_STEP))
				{
					fwrite($filep, $data);
					gzseek($filez, (++$r) * BACKUP_MEMORY_STEP);
				}

				// close files
				fclose($filep);
				gzclose($filez);
				chmod($fullname, CHMOD_FILE);
				$total[0]++;
			}
		}

		closedir($dh);

		return $total;
	}

	return false;
}

// draws a tick or cross next to a result
// the name of the function has the prefix of the panel: the installer of the
// wiki has a function of the same name with another signature
function admin_output_image(Wacko $engine, bool $ok): string
{
	$text = $ok ? 'OK' : 'Problem';

	return
		'<img
			src="' . $engine->db->base_path . Ut::file_path(IMAGE_DIR, 'spacer.png') . '"
			width="20"
			height="20"
			alt="' . $text . '"
			title="' . $text . '"
			class="tickcross ' . ($ok ? 'tick' : 'cross') .
		'">' . ' ';
}
