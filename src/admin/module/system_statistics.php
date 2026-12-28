<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	System Statistics									##
##########################################################

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['system_statistics'] = [
		'order'	=> 101,
		'cat'	=> 'basics',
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
function admin_system_statistics(Wacko $engine, string $module, array $tables = [], array $directories = []): void
{
?>
	<h1><?php echo Ut::text($engine->_t_set($module)['title']); ?></h1>
	<br>
	<br>
	<?php echo $engine->_t('DbStatSection');?>
	<br>
	<br>
	<?php if ($engine->db->is_sqlite)
	{
	?>
	<table class="db-stats formation lined">
		<tr>
			<th><?php echo $engine->_t('DbTable');?></th>
			<th><?php echo $engine->_t('DbRecords');?></th>
			<th><?php echo $engine->_t('DbSize');?></th>
		</tr>
<?php
	$results	= $engine->db->load_all("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name;", true);
	$trows		= 0;
	$tdata		= 0;
	$db_size	= 0;
	$has_dbstat	= false;

	foreach ($engine->db->load_all("PRAGMA compile_options") as $row)
	{
		if ($row['compile_options'] === 'ENABLE_DBSTAT_VTAB')
		{
			$has_dbstat = true;
			break;
		}
	}

	if (!$has_dbstat)
	{
		if (file_exists($engine->db->db_name))
		{
			$db_size = (int) filesize($engine->db->db_name);
		}
	}

	foreach ($results as $table)
	{
		foreach ($tables as $wtable)
		{
			$table_name = Ut::text($table['name']);

			if ($table_name == $wtable['name'])
			{
				// Escape table name in case of special characters
				$safe_table = '"' . str_replace('"', '""', $table_name) . '"';

				// Count rows in the current table
				$count_rows = $engine->db->load_single("SELECT COUNT(*) AS n FROM $safe_table");
				$rows = Ut::integer($count_rows['n'] ?? 0);
				$size = 0;

				// SQLite compiled with SQLITE_ENABLE_DBSTAT_VTAB
				if ($has_dbstat)
				{
					$size_row = $engine->db->load_single('SELECT SUM("pgsize") AS size FROM "dbstat" WHERE name=' . $safe_table);
					$size = Ut::integer($size_row['size'] ?? 0);
				}

				echo
				'<tr>' .
					'<th class="label"><strong>' . Ut::text($table_name) . '</strong></th>' .
					'<td>' . Ut::text($engine->number_format($rows)) . '</td>' .
					'<td>' . (Ut::text($size ? $engine->factor_multiples($size, 'binary', true, true) : '-')) . '</td>' .
				'</tr>' . "\n";

				$trows	+= $rows;
				$tdata	+= $size;
			}
		}
	}

	echo
		'<tr>' .
			'<td class="label"><strong>' . $engine->_t('DbTotal') . ':</strong></td>' .
			'<td><strong>' . $engine->number_format($trows) . '</strong></td>' .
			'<td><strong>' . $engine->factor_multiples(($tdata ?: $db_size), 'binary', true, true) . '</strong></td>' .
		'</tr>' . "\n";
		?>
	</table>
	<?php
	}
	else if (admin_database_is_postgresql($engine) || admin_database_is_mysql($engine))
	{
	?>
	<table class="db-stats formation lined">
		<tr>
			<th><?php echo $engine->_t('DbTable');?></th>
			<th><?php echo $engine->_t('DbRecords');?></th>
			<th><?php echo $engine->_t('DbSize');?></th>
			<th><?php echo $engine->_t('DbIndex');?></th>
		</tr>
<?php
	if (admin_database_is_postgresql($engine))
	{
		$results = [];

		foreach ($engine->db->load_all(
			'SELECT c.relname AS name, GREATEST(c.reltuples, 0)::bigint AS rows, '
				. 'pg_table_size(c.oid) AS data_size, pg_indexes_size(c.oid) AS index_size '
			. 'FROM pg_catalog.pg_class c '
				. 'JOIN pg_catalog.pg_namespace n ON n.oid = c.relnamespace '
			. "WHERE c.relkind IN ('r', 'p') AND n.nspname = current_schema() "
			. 'ORDER BY c.relname', true) as $table)
		{
			$results[] = [
				'Name'			=> Ut::text($table['name']),
				'Rows'			=> Ut::integer($table['rows']),
				'Data_length'	=> Ut::integer($table['data_size']),
				'Index_length'	=> Ut::integer($table['index_size']),
			];
		}
	}
	else
	{
		$results = $engine->db->load_all("SHOW TABLE STATUS FROM `{$engine->db->db_name}`", true);
	}

	$trows		= 0;
	$tdata		= 0;
	$tindex		= 0;

	foreach ($results as $table)
	{
		foreach ($tables as $wtable)
		{
			$table_name = Ut::text($table['Name']);
			$rows = Ut::integer($table['Rows']);
			$data_length = Ut::integer($table['Data_length']);
			$index_length = Ut::integer($table['Index_length']);

			if ($table_name == $wtable['name'])
			{
				echo
					'<tr>' .
						'<th class="label"><strong>' . Ut::text($table_name) . '</strong></th>' .
						'<td>' . Ut::text($engine->number_format($rows)) . '</td>' .
						'<td>' . Ut::text($engine->factor_multiples($data_length, 'binary', true, true)) . '</td>' .
						'<td>' . Ut::text($engine->factor_multiples($index_length, 'binary', true, true)) . '</td>' .
					'</tr>' . "\n";

				$trows	+= $rows;
				$tdata	+= $data_length;
				$tindex	+= $index_length;
			}
		}
	}

	echo
		'<tr>' .
			'<td class="label"><strong>' . $engine->_t('DbTotal') . ':</strong></td>' .
			'<td><strong>' . $engine->number_format($trows) . '</strong></td>' .
			'<td><strong>' . $engine->factor_multiples($tdata, 'binary', true, true) . '</strong></td>' .
			'<td><strong>' . $engine->factor_multiples($tindex, 'binary', true, true) . '</strong></td>' .
		'</tr>' . "\n";
	?>
	</table>
	<?php
	}
	else
	{
		throw new RuntimeException('The database engine is not supported by the statistics module.');
	}
	?>
	<br>
	<?php echo $engine->_t('FileStatSection');?>
	<br>
	<br>
	<table class="file-stats formation lined">
		<tr>
			<th><?php echo $engine->_t('FileFolder');?></th>
			<th><?php echo $engine->_t('FileFiles');?></th>
			<th><?php echo $engine->_t('FileSize');?></th>
		</tr>
<?php
	clearstatcache();

	$tfiles	= 0;
	$tsize	= 0;

	foreach ($directories as $dir)
	{
		$files	= 0;
		$size	= 0;

		foreach (Ut::file_glob($dir, GLOB_ALL) as $file)
		{
			$size += filesize($file);
			$files++;
		}

		if ($files)
		{
			$tfiles += $files;
			$tsize += $size;

			echo
				'<tr>' .
					'<td class="label"><strong>' . $dir . '</strong></td>' .
					'<td>' . $files . '</td>' .
					'<td>' . $engine->factor_multiples($size, 'binary', true, true) . '</td>' .
				'</tr>' . "\n";
		}
	}
?>
		<tr>
			<td class="label"><strong><?php echo $engine->_t('FileTotal');?>:</strong></td>
			<td><strong><?php echo $tfiles; ?></strong></td>
			<td><strong><?php echo $engine->factor_multiples($tsize, 'binary', true, true); ?></strong></td>
		</tr>
	</table>

<?php

}
