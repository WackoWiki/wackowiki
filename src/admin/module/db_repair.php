<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	Database Repair and Optimization Script				##
##########################################################

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['db_repair'] = [
		'order'	=> 502,
		'cat'	=> 'database',
		'status'=> true,
];

##########################################################

/**
 * The repair of the database of the wiki.
 *
 * @param Wacko                            $engine The engine of the wiki.
 * @param string                           $module The name of the module of the panel.
 * @param array<string, array<string, mixed>> $tables The definition of the tables.
 */
function admin_db_repair(Wacko $engine, string $module, array $tables = []): void
{
	$check = '';
?>
	<h1><?php echo Ut::text(admin_database_is_postgresql($engine) ? 'PostgreSQL maintenance' : $engine->_t_set($module)['title']); ?></h1>
	<br>
<?php
	if ($engine->db->is_sqlite)
	{
		// The database of SQLite knows no command to repair a table: the
		// script checks every table and rebuilds the indexes of the tables
		// that are broken.
		if (isset($_POST['repair']))
		{
			$optimize	= 2 == $_POST['action'];
			$okay		= true;
			$problems	= [];

			// The tables that the database really holds: the list of the
			// tables of the wiki may name a table that the database of the
			// wiki does not have.
			$existing	= [];

			foreach ($engine->db->load_all("SELECT name FROM sqlite_master WHERE type = 'table'") as $row)
			{
				$existing[] = Ut::text($row['name']);
			}

			echo '<ol>';

			// Loop over the tables, checking and repairing as needed.
			foreach ($tables as $table)
			{
				$name = $table['name'];

				if (!in_array($name, $existing, true))
				{
					continue;
				}

				$check = $engine->db->load_single('PRAGMA integrity_check("' . $name . '")');
				$message = Ut::text(($check['integrity_check'] ?? ''));

				if ('ok' == $message)
				{
					echo '<li>' . Ut::perc_replace($engine->_t('TableOk'), '<code>' . $name . '</code>') . '</li>';
				}
				else
				{
					echo '<li>' . Ut::perc_replace($engine->_t('TableNotOk'), '<code>' . $name . '</code>', '<code>' . $message . '</code>') . '</li>';

					// SQLite rebuilds the indexes of a table with REINDEX.
					$engine->db->sql_query('REINDEX "' . $name . '"');

					$check = $engine->db->load_single('PRAGMA integrity_check("' . $name . '")');
					$message = Ut::text(($check['integrity_check'] ?? ''));

					if ('ok' == $message)
					{
						echo '<li>' . Ut::perc_replace($engine->_t('TableRepaired'), '<code>' . $name . '</code>') . '</li>';
					}
					else
					{
						echo '<li>' . Ut::perc_replace($engine->_t('TableRepairFailed'), '<code>' . $name . '</code>', '<code>' . $message . '</code>') . '</li>';

						$problems[$name]	= $message;
						$okay				= false;
					}
				}

				if ($okay && $optimize)
				{
					echo '<ul>';

					// SQLite rebuilds the statistics of a table with ANALYZE.
					$engine->db->sql_query('ANALYZE "' . $name . '"');

					echo '<li>' . Ut::perc_replace($engine->_t('TableOptimized'), '<code>' . $name . '</code>') . '</li>';

					echo '</ul>';
				}
			}

			echo '</ol>';

			if ($problems)
			{
				echo '<p>' . $engine->_t('TableNotRepaired') . '</p>';
				$problem_output = '';

				foreach ($problems as $table => $problem)
				{
					$problem_output .= "$table: $problem\n";
				}

				echo '<p><textarea name="errors" id="errors" rows="20" cols="60">' . $problem_output . '</textarea></p>';
			}
			else
			{
				echo '<br><p>' . $engine->_t('RepairsComplete') . '</p>';
			}
		}
		else
		{
			echo '<h2>' . $engine->_t('DbRepairSection') . '</h2>';

			echo '<p>' . $engine->_t('DbRepairInfo') . '</p>';

			echo $engine->form_open('repair');
			?>
			<br>
			<input type="hidden" name="action" value="1">
			<button type="submit" name="repair" id="submit"><?php echo $engine->_t('DbRepair');?></button>
			<?php	echo $engine->form_close();?>
			<br>

			<h2><?php echo $engine->_t('DbOptimizeRepairSection');?></h2>
			<p><?php echo $engine->_t('DbOptimizeRepairInfo'); ?></p>
			<br>
			<?php
			echo $engine->form_open('optimize_repair');
			?>
			<input type="hidden" name="action" value="2">
			<button type="submit" name="repair" id="submit"><?php echo $engine->_t('DbOptimizeRepair');?></button>
			<?php	echo $engine->form_close();
		}
	}
	else if (admin_database_is_postgresql($engine))
	{
		// PostgreSQL has no CHECK TABLE / REPAIR TABLE counterpart. ANALYZE
		// refreshes planner statistics; REINDEX is an explicit, optional index
		// rebuild and is never presented as proof that a table was repaired.
		if (isset($_POST['repair']))
		{
			$optimize = 2 == ($_POST['action'] ?? 1);
			$reindex = $optimize && !empty($_POST['reindex']);
			$existing = [];

			foreach ($engine->db->load_all(
				'SELECT c.relname AS name FROM pg_catalog.pg_class c '
					. 'JOIN pg_catalog.pg_namespace n ON n.oid = c.relnamespace '
					. "WHERE c.relkind IN ('r', 'p') AND n.nspname = current_schema()"
			) as $row)
			{
				$existing[] = Ut::text($row['name']);
			}

			echo '<ol>';

			foreach ($tables as $table)
			{
				$name = $table['name'];

				if (!in_array($name, $existing, true))
				{
					continue;
				}

				$quoted = admin_postgresql_identifier($name);

				if ($reindex)
				{
					$engine->db->sql_query('REINDEX TABLE ' . $quoted);
					echo '<li>PostgreSQL rebuilt the indexes of <code>' . $name . '</code> (REINDEX).</li>';
				}

				$engine->db->sql_query('ANALYZE ' . $quoted);
				echo '<li>PostgreSQL updated the planner statistics of <code>' . $name . '</code> (ANALYZE).</li>';
			}

			echo '</ol><br><p>PostgreSQL maintenance complete. No MySQL table-repair operation was performed.</p>';
		}
		else
		{
			echo '<h2>PostgreSQL maintenance</h2>';
			echo '<p>ANALYZE updates the planner statistics. REINDEX optionally rebuilds indexes; neither operation claims MySQL table-repair semantics.</p>';

			echo $engine->form_open('repair');
			?>
			<br>
			<input type="hidden" name="action" value="1">
			<button type="submit" name="repair" id="submit">ANALYZE</button>
			<?php echo $engine->form_close(); ?>
			<br>
			<?php
			echo $engine->form_open('optimize_repair');
			?>
			<input type="hidden" name="action" value="2">
			<label><input type="checkbox" name="reindex" value="1"> REINDEX TABLE before ANALYZE</label><br><br>
			<button type="submit" name="repair" id="submit">ANALYZE (optional REINDEX)</button>
			<?php echo $engine->form_close();
		}
	}
	else if (admin_database_is_mysql($engine))
	{
		if (isset($_POST['repair']))
		{
			$optimize	= 2 == $_POST['action'];
			$okay		= true;
			$problems	= [];

			echo '<ol>';

			// Loop over the tables, checking and repairing as needed.
			foreach ($tables as $table)
			{
				$table_name = Ut::text($table['name']);
				$check = $engine->db->load_single("CHECK TABLE {$table_name}");
				$check_text = Ut::text(($check['Msg_text'] ?? ''));

				if ('OK' == $check_text)
				{
					echo '<li>' . Ut::perc_replace($engine->_t('TableOk'), '<code>' . Ut::text($table['name']) . '</code>') . '</li>';
				}
				else
				{
					echo '<li>' . Ut::perc_replace($engine->_t('TableNotOk'), '<code>' . Ut::text($table['name']) . '</code>', '<code>' . Ut::text($check_text) . '</code>') . '</li>';

					$check = $engine->db->load_single("REPAIR TABLE {$table_name}");
					$check_text = Ut::text(($check['Msg_text'] ?? ''));

					if ('OK' == $check_text)
					{
						echo '<li>' . Ut::perc_replace($engine->_t('TableRepaired'), '<code>' . Ut::text($table['name']) . '</code>') . '</li>';
					}
					else
					{
						echo '<li>' . Ut::perc_replace($engine->_t('TableRepairFailed'), '<code>' . Ut::text($table['name']) . '</code>', '<code>' . Ut::text($check_text) . '</code>') . '</li>';

						$problems[Ut::text($table['name'])]	= $check_text;
						$okay						= false;
					}
				}

				if ($okay && $optimize)
				{
					echo '<ul>';

					$check = $engine->db->load_single("ANALYZE TABLE {$table_name}");
					$check_text = Ut::text(($check['Msg_text'] ?? ''));

					if ('Table is already up to date' == $check_text)
					{
						echo '<li>' . Ut::perc_replace($engine->_t('TableAlreadyOptimized'), '<code>' . Ut::text($table['name']) . '</code>') . '</li>';
					}
					else
					{
						$check = $engine->db->load_single("OPTIMIZE TABLE {$table_name}");
						$check_text = Ut::text(($check['Msg_text'] ?? ''));

						if ('OK' == $check_text || 'Table is already up to date' == $check_text)
						{
							echo '<li>' . Ut::perc_replace($engine->_t('TableOptimized'), '<code>' . Ut::text($table['name']) . '</code>') . '</li>';
						}
						else
						{
							echo '<li>' . Ut::perc_replace($engine->_t('TableOptimizeFailed'), '<code>' . Ut::text($table['name']) . '</code>', '<code>' . Ut::text($check_text) . '</code>') . '</li>';
						}
					}

					echo '</ul>';
				}
			}

			echo '</ol>';

			if ($problems)
			{
				echo '<p>' . $engine->_t('TableNotRepaired') . '</p>';
				$problem_output = '';

				foreach ($problems as $table => $problem)
				{
					$problem_output .= "$table: $problem\n";
				}

				echo '<p><textarea name="errors" id="errors" rows="20" cols="60">' . $problem_output . '</textarea></p>';
			}
			else
			{
				echo '<br><p>' . $engine->_t('RepairsComplete') . '</p>';
			}
		}
		else
		{
			echo '<h2>' . $engine->_t('DbRepairSection') . '</h2>';

			echo '<p>' . $engine->_t('DbRepairInfo') . '</p>';

			echo $engine->form_open('repair');
			?>
			<br>
			<input type="hidden" name="action" value="1">
			<button type="submit" name="repair" id="submit"><?php echo $engine->_t('DbRepair');?></button>
			<?php	echo $engine->form_close();?>
			<br>

			<h2><?php echo $engine->_t('DbOptimizeRepairSection');?></h2>
			<p><?php echo $engine->_t('DbOptimizeRepairInfo'); ?></p>
			<br>
			<?php
			echo $engine->form_open('optimize_repair');
			?>
			<input type="hidden" name="action" value="2">
			<button type="submit" name="repair" id="submit"><?php echo $engine->_t('DbOptimizeRepair');?></button>
			<?php	echo $engine->form_close();
		}
	}
	else
	{
		throw new RuntimeException('The database engine is not supported by the maintenance module.');
	}
}
