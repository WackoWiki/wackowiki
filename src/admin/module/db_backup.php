<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	DB Backup											##
##########################################################

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['db_backup'] = [
		'order'	=> 500,
		'cat'	=> 'database',
		'status'=> true,
	];

##########################################################

/**
 * The backup of the database of the wiki.
 *
 * @param Wacko                            $engine      The engine of the wiki.
 * @param string                           $module      The name of the module of the panel.
 * @param array<string, array<string, mixed>> $tables   The definition of the tables.
 * @param list<string>                     $directories The directories of the files of the wiki.
 */
function admin_db_backup(Wacko $engine, string $module, array $tables = [], array $directories = []): void
{
	$scheme			= [];

	// backup scheme
	if (   !isset($_GET['structure'])
		&& !isset($_GET['data'])
		&& !isset($_GET['files']))
	{
		$scheme['structure']	= 1;
		$scheme['data']			= 1;
	}

	if (isset($_GET['structure'])	&& $_GET['structure']	== 1)	{$scheme['structure']	= 1;}
	if (isset($_GET['data'])		&& $_GET['data']		== 1)	{$scheme['data']		= 1;}
	if (isset($_GET['files'])		&& $_GET['files']		== 1)	{$scheme['files']		= 1;}
?>
	<h1><?php echo Ut::text($engine->_t_set($module)['title'] ?? ''); ?></h1>
	<br>
<?php
	if (isset($_POST['start']))
	{
		@set_time_limit(1800);

		$time		= time();				// backup time (unix format)
		$pack		= set_pack_dir($time);	// backup directory
		$note		= Ut::text($_POST['log_note'] ?? '');
		$note		= $engine->sanitize_text_field($note, true);
		$root		= Ut::text($_POST['root'] ?? '');
		$engine->sanitize_page_tag($root);
		$data		= [];
		$structure	= [];
		$files		= [];
		$sql		= '';

		foreach ($_POST as $val => $key)
		{
			$val = Ut::text($val);
			$key = Ut::text($key);

			// strip prefix
			$val = substr($val, 7);

			// collect table names for sql recreation query
			if ($key == 'structure' && $val && isset($tables[$val]))
			{
				$structure[] = $val;
			}
			// extract table data
			else if ($key == 'data' && $val && isset($tables[$val]))
			{
				$data[] = $val;

				if (admin_database_is_mysql($engine))
				{
					get_data($engine, $tables, $pack, $val, $root);
				}
				else if (admin_database_is_postgresql($engine) && $root)
				{
					// A full PostgreSQL backup is a custom pg_dump archive.
					// Only a cluster needs the row-limited JSON representation.
					admin_postgresql_get_data($engine, $tables, $pack, $val, $root);
				}
			}
			// compress files
			else if ($key == 'files' && $val)
			{
				$files[] = $val;
				get_files($engine, $directories, $pack, $val, $root);
			}
		}

		if ($engine->db->db_engine == 'SQLite3')
		{
			try
			{
				sqlite_backup($engine->db->db_name, $pack);
			}
			catch (Exception $e)
			{
				echo 'Restore failed: ' . $e->getMessage() . "\n";
			}

		}
		else if (admin_database_is_postgresql($engine))
		{
			try
			{
				admin_postgresql_backup($engine, $tables, $pack, $structure, $data, $root);
			}
			catch (Throwable $error)
			{
				$engine->show_message('PostgreSQL backup failed: ' . Ut::html($error->getMessage()), 'error');

				return;
			}
		}
		else if (admin_database_is_mysql($engine))
		{
			// write sql for recreating selected tables
			if ($structure)
			{
				foreach ($structure as $table)
				{
					// check whether table data was backed up
					if (in_array($table, $data) && !$root)
					{
						$drop = true;
					}
					else
					{
						$drop = false;
					}

					// force drop for tables w/o WHERE clause
					if (in_array($table, $data)
						&& $tables[$table]['where'] === false)
					{
						$drop = true;
					}

					// ...and for these specific tables
					if ($table == $engine->prefix . 'cache'
					||  $table == $engine->prefix . 'log'
					||  $table == $engine->prefix . 'referrer')
					{
						$drop = true;
					}

					$sql .= get_table($engine, $table, $drop) . "\n";
				}
			}

			// save sql to the disk
			if ($sql)
			{
				// check file existence
				clearstatcache();
				$file_name = Ut::file_path($pack, BACKUP_FILE_STRUCTURE);

				if (file_exists($file_name) === true)
				{
					unlink($file_name);
				}

				// open file with write access
				$file = fopen($file_name, 'w');

				if ($file === false)
				{
					throw new RuntimeException('The structure of the backup cannot be opened: ' . $file_name);
				}

				// write data (strip last semicolon off the sql)
				// and close file
				fwrite($file, $sql); // see array_pop($sql); on database.php
				fclose($file);
				chmod($file_name, CHMOD_FILE);
			}
		}
		else
		{
			throw new RuntimeException('The database engine is not supported by the backup module.');
		}

		// save backup log
		clearstatcache();
		$file_name = Ut::file_path($pack, BACKUP_FILE_LOG);

		if (file_exists($file_name) === true)
		{
			unlink($file_name);
		}

		// log contents
		$contents = [
			'time'			=> $time,
			'cluster'		=> $root,
			'structure'		=> implode(';', $structure),
			'data'			=> implode(';', $data),
			'files'			=> implode(';', $files),
			'wacko_version'	=> WACKO_VERSION,
			'db_engine'		=> admin_database_is_postgresql($engine) ? 'PostgreSQL' : $engine->db->db_engine,
			'backup_format'	=> (admin_database_is_postgresql($engine)
				? ($root ? 'postgresql-json-v1' : 'postgresql-custom-v1')
				: null),
			'size'			=> get_directory_size($pack),
			'note'			=> $note,
			// TODO: add metadata to avoid conflicts
			// unique_instance_key	-> warn / show user if he restores data from another deployment or
			// hash
		];

		ksort($contents, SORT_STRING);
		$text = Ut::serialize($contents, JSON_PRETTY_PRINT);

		// write log file
		file_put_contents($file_name, $text);
		chmod($file_name, CHMOD_FILE);

		$engine->log(1, Ut::perc_replace($engine->_t('LogSavedBackup', SYSTEM_LANG), trim($pack, '/')));

		$message = '<p>' .
			Ut::perc_replace(
				$engine->_t('BackupCompleted'),
				'<code>' . $pack . '</code>',
				$engine->href('', '', ['mode' => 'db_restore'])) .
			'</p>';

		$engine->show_message($message, 'success');
	}
	else
	{
		if (!is_writable(BACKUP_DIR . '/'))
		{
			echo admin_output_image($engine, false) .
				'<strong class="red">' .
					Ut::perc_replace($engine->_t('DirNotWritable'), '<code>' . BACKUP_DIR . '</code>') .
				'</strong><br>' . "\n";
		}
		else
		{
?>
		<p>
			<?php if (admin_database_is_mysql($engine) || admin_database_is_postgresql($engine)) {echo $engine->_t('BackupSettings');} ?>
		</p>
		<br>

<?php
		$disabled = $engine->db->db_engine === 'SQLite3' ? ' disabled' : '';

		echo $engine->form_open('backup');
?>
			<table class="backup formation lined">
				<tr>
					<th class="label"><label for="root"><?php echo $engine->_t('BackupCluster'); ?></label></th>
					<td colspan="2"><input type="text" id="root" name="root" size="30" value=""<?php echo $disabled; ?>></td>
				</tr>
				<tr><td colspan="3"><br></td></tr>
				<tr>
					<th><?php echo $engine->_t('BackupTable'); ?></th>
					<th><a href="<?php echo admin_backup_scheme_link($engine, $scheme, 'structure'); ?>"><?php echo $engine->_t('BackupStructure'); ?></a></th>
					<th><a href="<?php echo admin_backup_scheme_link($engine, $scheme, 'data'); ?>"><?php echo $engine->_t('BackupData'); ?></a></th>
				</tr>
<?php
			foreach ($tables as $table)
			{
				$table_name = Ut::text($table['name'] ?? '');
				$check = false;

				if (   $table['name'] != $engine->prefix . 'cache'
					&& $table['name'] != $engine->prefix . 'log'
					&& $table['name'] != $engine->prefix . 'referrer')
				{
					$check = true;
				}

				echo '<tr>' .
						'<td class="label">' . $table_name . '</td>' .
						'<td class="t-center">
							<input type="checkbox" name="__str__' . $table_name . '" value="structure"' . ( isset($scheme['structure']) ? ' checked' : '') . $disabled . '>
						</td>' .
						'<td class="t-center">
							<input type="checkbox" name="__dat__' . $table_name . '" value="data"' . ( $check && isset($scheme['data']) ? ' checked' : '') . $disabled . '>
						</td>' .
					'</tr>' . "\n";
			}
?>
				<tr><td colspan="3"><br></td></tr>
				<tr>
					<th><?php echo $engine->_t('BackupFolder'); ?></th>
					<th colspan="2"><a href="<?php echo admin_backup_scheme_link($engine, $scheme, 'files'); ?>"><?php echo $engine->_t('BackupFiles'); ?></a></th>
				</tr>
<?php
			$i = 0;

			foreach ($directories as $dir)
			{
				$i++;

				$dir = rtrim($dir, '/');

				echo '<tr>' .
						'<td class="label">' .
							'<label for="dir_' . $i . '">' . $dir . '</label>' .
						'</td>' .
						'<td colspan="2" class="t-center">  ' .
							'<input type="checkbox" id="dir_' . $i . '" name="__dir__' . $dir . '" value="files"' . ( isset($scheme['files']) ? ' checked' : '') . '>' .
						'</td>' .
					'</tr>' . "\n";
			}
?>
				<tr><td colspan="3"><br></td></tr>
				<tr>
					<th class="label"><label for="log_note"><?php echo $engine->_t('BackupNote'); ?></label></th>
					<td colspan="3">
						<input type="text" id="log_note" name="log_note" maxlength="200" value="" size="30">
					</td>
				</tr>
			</table>
			<br>
			<button type="submit" name="start" id="submit"><?php echo $engine->_t('Backup'); ?></button>
<?php
			echo $engine->form_close();
		}
	}
}

/**
 * The link that toggles one part of the scheme of the backup.
 *
 * Every parameter of the scheme stands once in the link: the toggled one
 * holds the value that the administrator asks for. A link with the same
 * parameter twice is a link that the browser and the caches of the proxies
 * read in two ways.
 *
 * The helper of the wiki writes a parameter with the value "0" as an
 * empty value, the query of the screen is written here.
 *
 * @param Wacko                $engine The engine of the wiki.
 * @param array<string, mixed> $scheme The scheme of the backup.
 * @param string               $key    The part of the scheme that the link toggles.
 *
 * @return string The link of the screen.
 */
function admin_backup_scheme_link($engine, array $scheme, string $key): string
{
	$args = [];

	foreach ($scheme as $name => $value)
	{
		$args[$name] = $value == 1 ? 1 : 0;
	}

	$args[$key] = (isset($scheme[$key]) && $scheme[$key] == 1) ? 0 : 1;

	$query = [];

	foreach ($args as $name => $value)
	{
		$query[] = $name . '=' . $value;
	}

	return $engine->href('', '') . '&' . implode('&', $query);
}
