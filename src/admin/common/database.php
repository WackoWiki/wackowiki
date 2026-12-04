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

function ensure_dir(string $dir): void
{
	if (!is_dir($dir))
	{
		mkdir($dir);
	}

	@chmod($dir, CHMOD_DIR);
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
			$bytes_total += $object->getSize();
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

	// get subdirs list (in reverse order)
	$subdirs = explode(';', @$log['files']);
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
		$schema_create .= '	`' . $row['Field'] . '` ' . $row['Type'];

		// set collation
		if (!empty($row['Collation']))
		{
			$schema_create .= ' COLLATE ' . $row['Collation'];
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
			$schema_create .= ' DEFAULT ' . $row['Default'];
		}
		else if (isset($row['Default']))
		{
			$schema_create .= ' DEFAULT \'' . $row['Default'] . '\'';
		}

		if ($row['Extra'] != '')
		{
			$schema_create .= ' ' . $row['Extra'];
		}

		$schema_create .= ",\n";
	}

	// drop the last ',\n' off ;)
	$schema_create = preg_replace('/,' . "\n" . '$/', '', $schema_create);

	// get any indexed fields from the database...
	$result = $engine->db->load_all($key_query);

	foreach ($result as $row)
	{
		$kname = $row['Key_name'];

		if (($kname != 'PRIMARY') && ($row['Non_unique'] == 0))
		{
			$kname = "UNIQUE|$kname";
		}
		else if ($kname != 'PRIMARY' && $row['Index_type'] == 'FULLTEXT')
		{
			$kname = "FULLTEXT|$kname";
		}

		if (!is_array($index[$kname] ?? null))
		{
			$index[$kname] = [];
		}

		$index[$kname][] = '`' . $row['Column_name'] . '`' . ($row['Sub_part'] ? '(' . $row['Sub_part'] . ')' : '' );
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
	static $cluster_pages = [];

	if (!isset($cluster_pages[$root]))
	{
		$cluster_pages[$root] = [];

		$pages = $engine->db->load_all(
			'SELECT page_id ' .
			'FROM ' . $engine->prefix . 'page ' .
			'WHERE tag LIKE ' . $engine->db->q($root . '/%') . ' ' .
				'OR tag = ' . $engine->db->q($root) . ' ');

		foreach ($pages as $page)
		{
			$cluster_pages[$root][] = (int) $page['page_id'];
		}
	}

	return $cluster_pages[$root];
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
	$result = '';

	// sql clauses
	if ($root && $tables[$table]['where'])
	{
		// all cluster related page_id's
		$page_ids = admin_cluster_page_ids($engine, $root);

		// the ids of the pages of the cluster, quoted for the statement
		$result = implode(', ', array_map(
			static function (int $page_id): string {
				return "'" . $page_id . "'";
			},
			$page_ids
		));

		if ($table != $engine->prefix . 'page')	// not page table
		{
			$where = "WHERE {$tables[$table]['where']} IN (" . $result . ') ';
		}
		else
		{
			$where = 'WHERE tag LIKE ' . $engine->db->q($root . '/%') . ' ' .
						'OR tag = ' . $engine->db->q($root) . ' ' .
						'OR comment_on_id IN (' . $result . ') ';
		}
	}

	$order = "ORDER BY {$tables[$table]['order']} ";
	$limit = "LIMIT %1, {$tables[$table]['limit']} ";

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

	// open read (data) dir and run through all files
	$t = 0;

	if ($dh = opendir($dir))
	{
		while (false !== ($file_name = readdir($dh)))
		{
			// for cluster backup process only affected cluster files
			if ($root && $cluster
				&& (preg_match('/@((d*\d)+)@/sm', $file_name, $matches)
					&& !in_array($matches[1], admin_cluster_page_ids($engine, $root)))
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
