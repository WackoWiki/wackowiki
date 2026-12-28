<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	System Log											##
##########################################################

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['system_log'] = [
	'order'	=> 103,
	'cat'	=> 'basics',
	'status'=> !RECOVERY_MODE,
];

##########################################################

function admin_system_log(Wacko $engine, string $module): void
{
	if (isset($_POST['reset']))
	{
		$engine->http->redirect($engine->href());
	}

	# ============================================================
	# 1. ACTIONS
	# ============================================================

	$action = Ut::text($_POST['action'] ?? $_GET['action'] ?? '');

	// Full purge (cross-DB)
	if ($action === 'purge_log')
	{
		if ($engine->db->db_engine === 'SQLite3')
		{
			// SQLite has no TRUNCATE; DELETE is the only way.
			$engine->db->sql_query('DELETE FROM ' . $engine->prefix . 'log');

			// Reset autoincrement counter if the table has one.
			try
			{
				$engine->db->sql_query(
					"DELETE FROM sqlite_sequence WHERE name = " . $engine->db->q($engine->prefix . 'log')
					);
			}
			catch (Throwable $e) {}
		}
		else if (admin_database_is_postgresql($engine))
		{
			// The panel promises a fresh log, including its identity sequence.
			// Do not use MySQL's AUTO_INCREMENT fallback on PostgreSQL.
			$engine->db->sql_query('TRUNCATE TABLE ' . $engine->prefix . 'log RESTART IDENTITY');
		}
		else if (admin_database_is_mysql($engine))
		{
			// MySQL / MariaDB: TRUNCATE drops+recreates, resets AUTO_INCREMENT for free.
			// Wrapped in try/catch in case TRUNCATE is blocked (e.g. by FK constraints in InnoDB).
			try
			{
				$engine->db->sql_query('TRUNCATE TABLE ' . $engine->prefix . 'log');
			}
			catch (Throwable $e)
			{
				// Fallback if TRUNCATE fails (e.g. locked or FK-protected).
				$engine->db->sql_query('DELETE FROM ' . $engine->prefix . 'log');
				try
				{
					$engine->db->sql_query('ALTER TABLE ' . $engine->prefix . 'log AUTO_INCREMENT = 1');
				}
				catch (Throwable $e) {}
			}
		}
		else
		{
			throw new RuntimeException('The database engine is not supported by the log purge.');
		}

		$engine->db->invalidate_sql_cache();
		$engine->set_message($engine->_t('LogPurged'), 'success');
		$engine->http->redirect($engine->href());
	}


	// Purge by filter
	if ($action === 'purge_filtered' && !empty($_POST['confirm_purge']))
	{
		// The helper returns the clause of the query and the description
		// of the filter: the purge needs the clause. A statement that
		// deletes the rows cannot name the table twice, so the clause
		// names the columns without the table.
		$purge_filter = admin_log_filter_input($_POST);
		[$where] = admin_log_build_where($engine, $purge_filter, '');

		$count_row = $engine->db->load_single(
			'SELECT COUNT(*) AS n FROM ' . $engine->prefix . 'log l ' . $where
			);
		$count = Ut::integer($count_row['n'] ?? 0);

		$engine->db->sql_query('DELETE FROM ' . $engine->prefix . 'log ' . $where);
		$engine->db->invalidate_sql_cache();

		$engine->set_message(
			Ut::perc_replace($engine->_t('LogPurgedFiltered'), $count),
			'success'
			);

		$redirect_args = array_intersect_key($_POST, array_flip([
			'level', 'level_mod', 'ip', 'user_id', 'type', 'q',
			'date_from', 'date_to', 'support', 'exact_ip', 'order', 'limit'
		]));
		$engine->http->redirect($engine->href('', '', $redirect_args));
	}

	// Single-row delete
	if ($action === 'delete_log' && !empty($_POST['log_id']))
	{
		$log_id = Ut::integer($_POST['log_id']);
		$engine->db->sql_query(
			'DELETE FROM ' . $engine->prefix . 'log WHERE log_id = ' . $log_id . ' ' .
			$engine->db->limit()
			);
		$engine->db->invalidate_sql_cache();
		$engine->set_message($engine->_t('LogDeleted'), 'success');
		$redirect_args = array_diff_key($_GET, ['action' => 1, 'mark_all' => 1]);
		$engine->http->redirect($engine->href('', '', $redirect_args));
	}

	// Bulk delete selected
	if ($action === 'delete_selected' && !empty($_POST['selected']))
	{
		$selected = $_POST['selected'];
		$selected_values = is_array($selected) ? $selected : [$selected];
		$ids = [];
		foreach ($selected_values as $selected_id)
		{
			$id = Ut::integer($selected_id);
			if ($id !== 0)
			{
				$ids[] = $id;
			}
		}
		if ($ids)
		{
			$engine->db->sql_query(
				'DELETE FROM ' . $engine->prefix . 'log WHERE log_id IN (' . implode(',', $ids) . ')'
				);
			$engine->db->invalidate_sql_cache();
		}
		$engine->set_message(
			Ut::perc_replace($engine->_t('LogDeletedBulk'), count($ids)),
			'success'
			);
		// Strip both 'action' (we just handled it; we don't want it on the URL)
		// and 'mark_all' (the selection state shouldn't survive a bulk action —
		// rows the user just deleted are obviously no longer checked).
		$redirect_args = array_diff_key($_GET, ['action' => 1, 'mark_all' => 1]);
		$engine->http->redirect($engine->href('', '', $redirect_args));
	}

	// Per-row delete triggered by clicking the row's [×] button.
	// The button encodes the log_id in its value as 'delete_row:7', so
	// we parse it here. No hidden input is involved — only the clicked
	// button's name=value pair is submitted, which is why we don't
	// collide with the bulk form's selected[] or with other rows.
	if (str_starts_with($action, 'delete_row:'))
	{
		$row_id = Ut::integer(substr($action, strlen('delete_row:')));
		if ($row_id > 0)
		{
			$engine->db->sql_query(
				'DELETE FROM ' . $engine->prefix . 'log WHERE log_id = ' . $row_id . ' ' .
				$engine->db->limit()
				);
			$engine->db->invalidate_sql_cache();
			$engine->set_message($engine->_t('LogDeleted'), 'success');
		}
		$redirect_args = array_diff_key($_GET, ['action' => 1, 'mark_all' => 1]);
		$engine->http->redirect($engine->href('', '', $redirect_args));
	}

	// Export current view
	// FIX [1]: discard the output buffer that admin/admin.php started via
	// class/init.php's ob_start(). Without this, the <head>/<header>/begin
	// comment chunks stay in the buffer until exit, and our Content-Type
	// header arrives after admin/admin.php's text/html header (which was
	// already accepted by PHP). ob_end_clean() must run *before*
	// admin_log_export() so the export function can set headers cleanly.
	$export_format = $_GET['format'] ?? '';
	if ($action === 'export' && is_string($export_format) && in_array($export_format, ['csv', 'json'], true))
	{
		while (ob_get_level() > 0)
		{
			ob_end_clean();
		}
		admin_log_export($engine, $export_format);
		exit;
	}

	# ============================================================
	# 2. INPUT (GET > POST > defaults)
	# ============================================================

	$_order		= Ut::text(($_GET['order']		?? ($_POST['order']		?? '')));
	$_level		= Ut::integer(($_GET['level']		?? ($_POST['level']		?? 0)));
	$_level_mod	= Ut::integer(($_GET['level_mod']	?? ($_POST['level_mod']	?? 1)));
	$_ip		= Ut::text(($_GET['ip']		?? ($_POST['ip']		?? '')));
	$_user_id	= Ut::integer(($_GET['user_id']	?? ($_POST['user_id']	?? 0)));
	$_type		= Ut::text(($_GET['type']		?? ($_POST['type']		?? '')));
	$_q			= Ut::text(($_GET['q']			?? ($_POST['q']			?? '')));
	$_date_from	= Ut::text(($_GET['date_from']	?? ($_POST['date_from']	?? '')));
	$_date_to	= Ut::text(($_GET['date_to']	?? ($_POST['date_to']	?? '')));
	$_support	= Ut::text(($_GET['support']	?? ($_POST['support']	?? '')));
	$_exact_ip	= isset($_GET['exact_ip']) || isset($_POST['exact_ip']);
	$_expand	= Ut::integer(($_GET['expand']	?? 0));

	// 'mark_all=1' is a render hint: every row checkbox on the current
	// page is rendered checked. Clicking the header # toggles between
	// mark_all=1 and mark_all=0/absent. It is intentionally NOT added to
	// $pagination_args — like the BB module's reveal_* params, it is
	// ephemeral: clicking any other link (sort, chip ×, pagination,
	// per-row delete) drops it, so the selection resets naturally on
	// context change.
	$_mark_all	= ($_GET['mark_all'] ?? '') === '1';

	$_advanced	= !empty($_GET['advanced']) || !empty($_POST['advanced'])
	|| $_user_id || $_q !== '' || $_date_from !== '' || $_date_to !== '' || $_support !== '';

	$default_level	= (int) $engine->db->log_default_show;
	$_level			= $_level ?: $default_level;

	# ============================================================
	# 3. BUILD WHERE CLAUSE
	# ============================================================

	$filter_input = [
		'level'		=> $_level,
		'level_mod'	=> $_level_mod,
		'ip'		=> $_ip,
		'user_id'	=> $_user_id,
		'type'		=> $_type,
		'q'			=> $_q,
		'date_from'	=> $_date_from,
		'date_to'	=> $_date_to,
		'support'	=> $_support,
		'exact_ip'	=> $_exact_ip,
	];

	[$where, $filter_desc] = admin_log_build_where($engine, $filter_input);

	# ============================================================
	# 4. SORTING
	# ============================================================

	$allowed_order = ['time_desc', 'time_asc', 'level_desc', 'level_asc', 'user_asc', 'type_asc', 'id_desc'];
	$_order = in_array($_order, $allowed_order, true) ? $_order : 'time_desc';

	$sort_columns = [
		'time_desc'	=> 'l.log_time DESC',
		'time_asc'	=> 'l.log_time ASC',
		'level_desc'=> 'l.level ASC',
		'level_asc'	=> 'l.level DESC',
		'user_asc'	=> 'u.user_name ASC, l.log_time DESC',
		'type_asc'	=> 'l.log_type ASC, l.log_time DESC',
		'id_desc'	=> 'l.log_id DESC',
	];

	$order_sql = $sort_columns[$_order];

	// FIX [3]: clean two-state toggle matching the legacy pattern.
	// For each column, clicking the header swaps the direction. For columns
	// that only have one defined direction (user, type), the second click
	// returns to the default sort (time_desc) — never bouncing between two
	// states like the previous code did (user_asc → id_desc → user_asc → …).
	$toggle = admin_log_sort_toggles($_order);

	# ============================================================
	# 5. SCHEMA
	# ============================================================

	$available = admin_log_detect_columns($engine);

	# ============================================================
	# 6. COUNT + STATS
	# ============================================================

	$count_row = $engine->db->load_single(
		'SELECT COUNT(*) AS n ' .
		'FROM ' . $engine->prefix . 'log l ' .
		'LEFT JOIN ' . $engine->prefix . 'user u ON (l.user_id = u.user_id) ' .
		$where
		);
	$total = Ut::integer(($count_row['n'] ?? 0));

	$stats_rows = $engine->db->load_all(
		'SELECT l.level, COUNT(*) AS n ' .
		'FROM ' . $engine->prefix . 'log l ' .
		'LEFT JOIN ' . $engine->prefix . 'user u ON (l.user_id = u.user_id) ' .
		$where .
		' GROUP BY l.level'
		);
	$stats_by_level = [];
	foreach ($stats_rows as $s)
	{
		$stats_by_level[Ut::integer($s['level'])] = Ut::integer($s['n']);
	}

	# ============================================================
	# 7. PAGINATION
	# ============================================================

	$limit = Ut::integer(($_GET['limit'] ?? 100));
	if (!in_array($limit, [25, 50, 100, 250, 500], true))
	{
		$limit = 100;
	}

	// Note: 'mark_all' is intentionally absent from this array. It is a
	// one-shot render hint, not a persistent filter — see Change 2 in
	// the BB module's design notes. Pagination, sort, and chip × all
	// build URLs from $pagination_args, so they will all naturally drop
	// mark_all=1 and reset selection on context change.
	$pagination_args = array_filter([
		'mode'		=> $module,
		'order'		=> $_order !== 'time_desc' ? $_order : null,
		'level'		=> $_level !== $default_level ? $_level : null,
		'level_mod'	=> $_level_mod !== 1 ? $_level_mod : null,
		'ip'		=> $_ip ?: null,
		'user_id'	=> $_user_id ?: null,
		'type'		=> $_type ?: null,
		'q'			=> $_q ?: null,
		'date_from'	=> $_date_from ?: null,
		'date_to'	=> $_date_to ?: null,
		'support'	=> $_support ?: null,
		'exact_ip'	=> $_exact_ip ?: null,
		'limit'		=> $limit !== 100 ? $limit : null,
		'expand'	=> $_expand ?: null,
		'advanced'	=> $_advanced ? 1 : null,
	], fn($v) => $v !== null && $v !== '');

	$pagination = $engine->pagination(
		$total, $limit, 'p',
		$pagination_args,
		'', 'admin.php'
		);

	# ============================================================
	# 8. FETCH
	# ============================================================

	$log = $engine->db->load_all(
		admin_log_build_select($engine) .
		'FROM ' . $engine->prefix . 'log l ' .
		'LEFT JOIN ' . $engine->prefix . 'user u ON (l.user_id = u.user_id) ' .
		$where .
		' ORDER BY ' . $order_sql . ' ' .
		$pagination['limit']
		);

	# ============================================================
	# 9. RENDER
	# ============================================================

	echo '<h1>' . Ut::text($engine->_t_set($module)['title']) . '</h1>' . "\n";

	admin_log_render_stats($engine, $stats_by_level, $total);
	admin_log_render_chips($engine, $filter_desc, $pagination_args);
	admin_log_render_filter_form($engine, $module, $filter_input, $available, $_advanced);

	if ($total === 0)
	{
		echo '<p><em>' . $engine->_t('LogNoMatch') . '</em></p>';
		admin_log_render_purge_section($engine, 0, $_POST);
		return;
	}

	$engine->print_pagination($pagination);

	echo $engine->form_open('systemlog', ['form_method' => 'post', 'form_more' => 'id="system-log-form"']);

	admin_log_render_table(
		$engine, $log, $available, $_order, $toggle,
		$pagination_args, $module, $_expand, $_mark_all
		);
	admin_log_render_actions_bar($engine, $pagination_args);

	echo $engine->form_close();

	$engine->print_pagination($pagination);

	admin_log_render_purge_section($engine, $total, $_POST);
}

##########################################################
##  HELPER FUNCTIONS
##########################################################

/**
 * Build the clause of the query of the log and the description of the filter.
 *
 * The name of the table is a parameter of the function: a statement that
 * deletes the rows cannot name the table twice ("DELETE FROM log l"), so
 * the clause of such a statement names the columns without the table.
 *
 * @param Wacko                 $engine The engine of the wiki.
 * @param array<string, mixed> $f      The values of the filter.
 * @param string                $prefix The name of the table in the clause.
 *
 * @return array{0: string, 1: array<int, string>} The clause and the description.
 */
function admin_log_build_where(Wacko $engine, array $f, string $prefix = 'l'): array
{
	$where	= [];
	$desc	= [];

	// The name of the columns in the clause of the query.
	$column	= $prefix === '' ? '' : $prefix . '.';

	if (!empty($f['level']))
	{
		$level		= max(1, min(7, Ut::integer($f['level'])));
		$level_mod	= Ut::integer(($f['level_mod'] ?? 1));

		$op = match ($level_mod) {
			2		=> '>=',
			3		=> '=',
			default	=> '<=',
		};

		$where[] = $column . 'level ' . $op . ' ' . $level;

		$label	= $engine->_t_set('LogLevels')[$level] ?? 'Level ' . $level;
		$mod	= match ($op) {
			'<='	=> '≤',
			'>='	=> '≥',
			default	=> '=',
		};
		$desc[] = '<strong>' . $engine->_t('LogLevel') . '</strong> ' . $mod . ' ' . Ut::html($label);
	}

	if (!empty($f['user_id']))
	{
		$where[] = $column . 'user_id = ' . Ut::integer($f['user_id']);
		$desc[] = '<strong>' . $engine->_t('LogUsername') . '</strong> #' . Ut::integer($f['user_id']);
	}

	if (!empty($f['ip']))
	{
		$ip		= trim(Ut::text($f['ip']));
		$exact	= !empty($f['exact_ip']);

		if (!$exact && str_contains($ip, '/')
			&& preg_match('#^(\d+\.\d+\.\d+\.\d+)/(\d+)$#', $ip, $m)
			&& $m[2] >= 16 && $m[2] <= 32)
		{
			$octets			= explode('.', $m[1]);
			$prefix_octets	= match (true) {
				$m[2] >= 24	=> 3,
				$m[2] >= 16	=> 2,
				default		=> 1,
			};
			$like			= implode('.', array_slice($octets, 0, $prefix_octets)) . '.%';
			$where[]		= $column . 'ip LIKE ' . $engine->db->q($like);
		}
		else
		{
			$where[] = $column . 'ip = ' . $engine->db->q($ip);
		}
		$desc[] = '<strong>IP</strong> ' . Ut::html($ip);
	}

	$available = admin_log_detect_columns($engine);
	if (!empty($f['type']) && $available['log_type'])
	{
		$where[] = $column . 'log_type LIKE ' . $engine->db->q('%' . Ut::text($f['type']) . '%');
		$desc[] = '<strong>' . $engine->_t('LogType') . '</strong> ' . Ut::html($f['type']);
	}

	if (!empty($f['q']))
	{
		$where[] = $column . 'message LIKE ' . $engine->db->q('%' . Ut::text($f['q']) . '%');
		$desc[] = '<em>' . Ut::html($f['q']) . '</em>';
	}

	if (!empty($f['support']))
	{
		$like = $engine->db->q('%' . Ut::text($f['support']) . '%');
		$where[] = $column . 'message LIKE ' . $like;
		$desc[] = '<strong>' . $engine->_t('LogSupportKey') . '</strong> <code>' . Ut::html($f['support']) . '</code>';
	}

	if (!empty($f['date_from']) && preg_match('#^\d{4}-\d{2}-\d{2}$#', Ut::text($f['date_from'])))
	{
		$where[] = Ut::text($column . 'log_time >= ') . $engine->db->q(Ut::text($f['date_from']) . ' 00:00:00');
		$desc[] = '<strong>' . $engine->_t('LogFrom') . '</strong> ' . Ut::html($f['date_from']);
	}
	if (!empty($f['date_to']) && preg_match('#^\d{4}-\d{2}-\d{2}$#', Ut::text($f['date_to'])))
	{
		$where[] = Ut::text($column . 'log_time <= ') . $engine->db->q(Ut::text($f['date_to']) . ' 23:59:59');
		$desc[] = '<strong>' . $engine->_t('LogTo') . '</strong> ' . Ut::html($f['date_to']);
	}

	$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
	return [$where_sql, $desc];
}

/**
 * FIX [3]: clean per-column two-state toggle. Mirrors the legacy pattern:
 * for each column, the active order is the default; clicking the header
 * flips to the alternative. For columns that only have one defined
 * direction (user, type), the alternative is the default sort
 * (time_desc), so the user always has a way to return to the default
 * without getting stuck in a cycle.
 */
/**
 * The order of the rows that the header of the table links to.
 *
 * @param string $current_order The order that the table shows.
 *
 * @return array<string, string> The order of every column.
 */
function admin_log_sort_toggles(string $current_order): array
{
	$toggle = [];

	// Time: time_desc <-> time_asc
	$toggle['time'] = ($current_order === 'time_asc') ? 'time_desc' : 'time_asc';

	// Level: level_desc <-> level_asc (semantically inverted because lower
	// numbers = higher severity, but the SQL mapping already handles that)
	$toggle['level'] = ($current_order === 'level_asc') ? 'level_desc' : 'level_asc';

	// User: only one defined direction. Clicking from any state goes to
	// user_asc; clicking from user_asc returns to the default (time_desc).
	$toggle['user'] = ($current_order === 'user_asc') ? 'time_desc' : 'user_asc';

	// Type: same shape as user.
	$toggle['type'] = ($current_order === 'type_asc') ? 'time_desc' : 'type_asc';

	// ID: only one defined direction (desc = newest first = default).
	$toggle['id'] = ($current_order === 'id_desc') ? 'time_desc' : 'id_desc';

	return $toggle;
}


/**
 * The columns of the table of the log.
 *
 * @param Wacko $engine The engine of the wiki.
 *
 * @return array<string, bool> The columns that the table of the log holds.
 */
function admin_log_detect_columns(Wacko $engine): array
{
	return [
		'log_type'		=> false,
		'context'		=> false,
		'target_id'		=> false,
		'user_agent'	=> false,
		'referer'		=> false,
	];
}

/**
 * The columns of the query of the log.
 *
 * @param Wacko $engine The engine of the wiki.
 */
function admin_log_build_select(Wacko $engine): string
{
	return 'SELECT '
		. 'l.log_id, '
		. 'l.log_time, '
			. 'l.level, '
				. 'l.user_id, '
					. 'l.ip, '
						. 'l.message, '
							. 'u.user_name ';
}

/**
 * The statistics of the log.
 *
 * @param Wacko              $engine        The engine of the wiki.
 * @param array<int, int>    $stats_by_level The number of the rows of every level.
 * @param int                $total         The number of the rows of the log.
 */
function admin_log_render_stats(Wacko $engine, array $stats_by_level, int $total): void
{
	$labels	= $engine->_t_set('LogLevels');
	$icons	= [
		1 => 'icon-error',
		2 => 'icon-error',
		3 => 'icon-warning',
		4 => 'icon-warning',
		5 => 'icon-info',
		6 => 'icon-info',
		7 => 'icon-debug',
	];

	echo '<div class="syslog-stats">' . "\n";

	foreach ($labels as $lvl => $label)
	{
		$count	= $stats_by_level[(int) $lvl] ?? 0;
		$icon	= $icons[(int) $lvl] ?? 'icon-info';
		$pct	= $total > 0 ? round(($count / $total) * 100) : 0;

		echo
		'<a class="stat-card level-' . (int) $lvl . '" ' .
		'href="' . $engine->href('', '', ['level' => $lvl, 'level_mod' => 3]) . '">' .
		'<span class="stat-icon ' . $icon . '"></span>' .
		'<span class="stat-count">' . $count . '</span>' .
		'<span class="stat-label">' . Ut::html($label) . '</span>' .
		'<span class="stat-pct">' . $pct . '%</span>' .
		'</a>' . "\n";
	}

	echo
	'<div class="stat-card total">' .
	'<span class="stat-icon icon-list"></span>' .
	'<span class="stat-count">' . $total . '</span>' .
	'<span class="stat-label">' . $engine->_t('LogTotal') . '</span>' .
	'</div>' . "\n";

	echo '</div>' . "\n";
}

/**
 * The chips that name the filter of the log.
 *
 * @param Wacko                 $engine      The engine of the wiki.
 * @param array<int, string>    $filter_desc The description of the filter.
 * @param array<string, mixed>  $base_args   The arguments of the addresses.
 */
function admin_log_render_chips(Wacko $engine, array $filter_desc, array $base_args): void
{
	if (!$filter_desc)
	{
		return;
	}

	$clear_args = array_intersect_key($base_args, array_flip(['mode', 'order', 'limit']));

	echo '<div class="syslog-chips">' .
		'<span class="chip-label">' . $engine->_t('LogFilteredBy') . ':</span> ';

	foreach ($filter_desc as $part)
	{
		echo '<span class="chip">' . $part . '</span> ';
	}

	// FIX: missing closing </div> caused the chips container to swallow
	// subsequent siblings, contributing to the cramped layout downstream.
	echo '</div>' . "\n";

	echo
	'<a class="chip chip-clear" href="' . $engine->href('', '', $clear_args) . '">' .
	'<span class="icon-cancel"></span> ' . $engine->_t('LogClearFilter') .
	'</a>' . "\n";
}

/**
 * The form of the filter of the log.
 *
 * @param Wacko                $engine    The engine of the wiki.
 * @param string               $module    The name of the module of the panel.
 * @param array<string, mixed> $f         The values of the filter.
 * @param array<string, bool>  $available The columns of the table of the log.
 * @param bool                 $advanced  Whether the filter is shown in full.
 */
function admin_log_render_filter_form(Wacko $engine, string $module, array $f, array $available, bool $advanced = false): void
{
	$log_filters	= $engine->_t_set('LogLevelFilters');
	$log_levels		= $engine->_t_set('LogLevels');

	echo '<div class="syslog-filter">' . "\n";
	echo $engine->form_open('logfilter', [
		'form_method'	=> 'get',
		'form_more'		=> 'id="log-filter-form" class="syslog-filter"',
	]);
	echo '<input type="hidden" name="mode" value="' . Ut::html($module) . '">';

	echo '<h4>' . $engine->_t('LogFilterTip') . '</h4>';
	echo '<div class="filter-row">';

	echo '<label>' . $engine->_t('LogLevel') . '</label>';
	echo '<select name="level_mod">';
	foreach ($log_filters as $mode => $log_filter)
	{
		$selected = (Ut::integer($f['level_mod']) === Ut::integer($mode)) ? ' selected' : '';
		echo '<option value="' . (int) $mode . '"' . $selected . '>' . Ut::html($log_filter) . '</option>';
	}
	echo '</select> ';

	echo '<select name="level">';
	foreach ($log_levels as $lvl => $log_level)
	{
		$selected = (Ut::integer($f['level']) === Ut::integer($lvl)) ? ' selected' : '';
		echo '<option value="' . (int) $lvl . '"' . $selected . '>' . (int) $lvl . ': ' . Ut::html($log_level) . '</option>';
	}
	echo '</select> ';

	echo '<label>IP</label>';
	echo '<input type="text" name="ip" value="' . Ut::html($f['ip']) . '" placeholder="192.168.0.1 or 10.0.0.0/24"> ';
	echo '<label class="checkbox"><input type="checkbox" name="exact_ip" value="1"' . ($f['exact_ip'] ? ' checked' : '') . '> ' . $engine->_t('LogExactMatch') . '</label> ';

	echo '</div>' . "\n";

	echo '<details class="syslog-filter-advanced"' . ($advanced ? ' open' : '') . '>';
	echo '<summary>' . Ut::html($engine->_t('LogAdvancedFilter')) . '</summary>';
	echo '<div class="filter-row">';

	echo '<label>' . $engine->_t('LogUserId') . '</label>';
	echo '<input type="number" name="user_id" value="' . Ut::integer($f['user_id']) . '" min="0"> ';

	if ($available['log_type'])
	{
		echo '<label>' . $engine->_t('LogType') . '</label>';
		echo '<input type="text" name="type" value="' . Ut::html($f['type']) . '" placeholder="security, edit, ..."> ';
	}

	echo '<label>' . $engine->_t('LogSearch') . '</label>';
	echo '<input type="text" name="q" value="' . Ut::html($f['q']) . '" placeholder="' . Ut::html($engine->_t('LogSearchPlaceholder')) . '"> ';

	echo '</div>' . "\n";

	echo '<div class="filter-row">';

	echo '<label>' . $engine->_t('LogFrom') . '</label>';
	echo '<input type="date" name="date_from" value="' . Ut::html($f['date_from']) . '"> ';
	echo '<label>' . $engine->_t('LogTo') . '</label>';
	echo '<input type="date" name="date_to" value="' . Ut::html($f['date_to']) . '"> ';

	echo '<label>' . $engine->_t('LogSupportKey') . '</label>';
	echo '<input type="text" name="support" value="' . Ut::html($f['support']) . '" placeholder="e.g. 8f3a..."> ';

	echo '</div>' . "\n";
	echo '</details>';
	echo "</div>\n";

	echo '<div class="filter-actions">';
	echo '<button type="submit" class="btn">' . $engine->_t('UpdateButton') . '</button>';
	echo '<button type="submit" name="reset" value="1" class="btn">' . $engine->_t('ResetButton') . '</button>';
	echo '</div>';

	echo $engine->form_close();
}

/**
 * The table of the rows of the log.
 *
 * @param Wacko                $engine        The engine of the wiki.
 * @param list<array<string, mixed>> $log      The rows of the log.
 * @param array<string, bool>  $available     The columns of the table of the log.
 * @param string               $_order        The order that the table shows.
 * @param array<string, string> $toggle       The order of every column.
 * @param array<string, mixed> $base_args     The arguments of the addresses.
 * @param string               $module        The name of the module of the panel.
 * @param int                  $current_expand The row that is shown in full.
 * @param bool                 $mark_all      Whether every row is checked.
 */
function admin_log_render_table(Wacko $engine, array $log, array $available, string $_order, array $toggle, array $base_args, string $module, int $current_expand, bool $mark_all = false): void
{
	echo '<table class="syslog formation lined">' . "\n";
	echo '<thead><tr>';

	// Toggle-all link. Adds mark_all=1 to (or removes it from) the current
	// URL, preserving mode, order, level, ip, user_id, type, q, dates,
	// support, exact_ip, limit, expand, advanced, and p. When mark_all=1
	// every row's checkbox below renders as checked; the link scrolls to
	// #system-log-form so the user can immediately click the bulk action.
	// Because mark_all is NOT in $pagination_args, clicking any other link
	// (sort header, chip ×, pagination, per-row delete) drops it — the
	// selection resets naturally on context change, matching the BB
	// module's reveal_* pattern.
	$toggle_args = $base_args;

	if ($mark_all)
	{
		$toggle_args['mark_all'] = '0';
		$toggle_label = '☐';
		$toggle_title = $engine->_t('LogMarkNone');
	}
	else
	{
		$toggle_args['mark_all'] = '1';
		$toggle_label = '☑';
		$toggle_title = $engine->_t('LogMarkAll');
	}

	echo '<th class="col-check"><a href="' . $engine->href('', '', $toggle_args) . '#system-log-form" '
		. 'title="' . Ut::html($toggle_title) . '" '
			. 'aria-label="' . Ut::html($toggle_title) . '">'
				. $toggle_label . '</a></th>';

				$sort_link = function (string $col, string $label) use ($engine, $base_args, $toggle, $_order): string {
					$current = match ($col) {
						'time'	=> in_array($_order, ['time_asc', 'time_desc'], true) ? $_order : null,
						'level'	=> in_array($_order, ['level_asc', 'level_desc'], true) ? $_order : null,
						'user'	=> $_order === 'user_asc' ? $_order : null,
						'type'	=> $_order === 'type_asc' ? $_order : null,
						'id'	=> $_order === 'id_desc' ? $_order : null,
						default	=> null,
					};
					$indicator = '';
					if ($current)
					{
						$indicator = str_ends_with($current, '_asc') ? ' ▲' : ' ▼';
					}
					return '<a href="' . $engine->href('', '', $base_args + ['order' => $toggle[$col]]) . '">' . $label . $indicator . '</a>';
				};

				echo '<th class="col-id">' . $sort_link('id', 'ID') . '</th>';
				echo '<th class="col-time">' . $sort_link('time', $engine->_t('LogDate')) . '</th>';
				echo '<th class="col-level">' . $sort_link('level', $engine->_t('LogLevel')) . '</th>';

				if ($available['log_type'])
				{
					echo '<th class="col-type">' . $sort_link('type', $engine->_t('LogType')) . '</th>';
				}

				echo '<th class="col-event">' . $engine->_t('LogEvent') . '</th>';
				echo '<th class="col-user">' . $sort_link('user', $engine->_t('LogUsername')) . '</th>';
				echo '<th class="col-actions">' . $engine->_t('LogActions') . '</th>';
				echo '</tr></thead>' . "\n";
				echo '<tbody>' . "\n";

				if (!$log)
				{
					$colspan = 7 + ($available['log_type'] ? 1 : 0);
					echo '<tr><td colspan="' . $colspan . '"><br><em>' . $engine->_t('LogNoMatch') . '</em></td></tr>';
					echo '</tbody></table>' . "\n";
					return;
				}

				foreach ($log as $row)
				{
					$lvl		= Ut::integer($row['level']);
					$time_tz	= $engine->sql2precisetime(Ut::text($row['log_time']));
					$ts			= strtotime(Ut::text($row['log_time']));
					$iso		= $ts ? date('c', $ts) : '';

					$level_html = match ($lvl) {
						1		=> '<strong class="log-level badge-critical">' . Ut::html($engine->_t_set('LogLevels')[1]) . '</strong>',
						2		=> '<span class="log-level badge-high">' . Ut::html($engine->_t_set('LogLevels')[2]) . '</span>',
						3		=> '<strong class="log-level badge-warning">' . Ut::html($engine->_t_set('LogLevels')[3]) . '</strong>',
						4		=> '<span class="log-level badge-notice">' . Ut::html($engine->_t_set('LogLevels')[4]) . '</span>',
						5		=> '<small class="log-level badge-info">' . Ut::html($engine->_t_set('LogLevels')[5]) . '</small>',
						6		=> '<small class="log-level badge-debug">' . Ut::html($engine->_t_set('LogLevels')[6]) . '</small>',
						7		=> '<small class="log-level badge-trace grey">' . Ut::html($engine->_t_set('LogLevels')[7]) . '</small>',
						default	=> '<small>' . Ut::html($engine->_t_set('LogLevels')[$lvl] ?? '?') . '</small>',
					};

					$type_html = '';
					if ($available['log_type'] && !empty($row['log_type']))
					{
						$type_html = '<span class="log-type-badge">' . Ut::html($row['log_type']) . '</span>';
					}

					$message = Ut::text($row['message']);
					try
					{
						$message_short = $engine->format($message, 'post_wacko');
					}
					catch (Throwable $e)
					{
						$message_short = Ut::html($message);
					}

					$support_key = '';
					if (preg_match('/[0-9a-f]{20,}/i', $message, $m))
					{
						$support_key = $m[0];
					}

					$is_expanded = $current_expand === Ut::integer($row['log_id']);
					$has_details	= $support_key
					|| ($available['context'] && !empty($row['context']))
					|| ($available['target_id'] && !empty($row['target_id']))
					|| ($available['user_agent'] && !empty($row['user_agent']))
					|| ($available['referer'] && !empty($row['referer']));

					$details_html = '';
					if ($has_details)
					{
						$expand_args = $is_expanded
						? array_diff_key($base_args, ['expand' => 1])
						: ($base_args + ['expand' => Ut::integer($row['log_id'])]);
						$expand_label = $is_expanded
						? '[' . $engine->_t('LogCollapse') . ']'
							: '[' . $engine->_t('LogExpand') . ']';

							if ($is_expanded)
							{
								$details_html .= '<div class="log-detail" id="log-detail-' . Ut::integer($row['log_id']) . '">';
							}

							$details_html .= '<dl>';

							if ($support_key)
							{
								$details_html .= '<dt>' . $engine->_t('LogSupportKey') . '</dt>';
								$details_html .= '<dd><code>' . Ut::html($support_key) . '</code> ';
								$details_html .= '<a href="' . $engine->href('', '', ['support' => $support_key]) . '">';
								$details_html .= '<span class="icon-search"></span> ' . $engine->_t('LogFindRelated');
								$details_html .= '</a></dd>';
							}

							if ($available['context'] && !empty($row['context']))
							{
								$details_html .= '<dt>' . $engine->_t('LogContext') . '</dt>';
								$details_html .= '<dd><code>' . Ut::html($row['context']) . '</code></dd>';
							}

							if ($available['target_id'] && !empty($row['target_id']))
							{
								$details_html .= '<dt>' . $engine->_t('LogTarget') . '</dt>';
								$details_html .= '<dd>#' . Ut::integer($row['target_id']) . '</dd>';
							}

							if ($available['user_agent'] && !empty($row['user_agent']))
							{
								$details_html .= '<dt>' . $engine->_t('LogUserAgent') . '</dt>';
								$details_html .= '<dd><small>' . Ut::html($row['user_agent']) . '</small></dd>';
							}

							if ($available['referer'] && !empty($row['referer']))
							{
								$details_html .= '<dt>' . $engine->_t('LogReferer') . '</dt>';
								$details_html .= '<dd><small><a href="' . Ut::html($row['referer']) . '" rel="nofollow noreferrer noopener">' . Ut::html($row['referer']) . '</a></small></dd>';
							}

							$details_html .= '</dl>';

							if ($is_expanded)
							{
								$details_html .= '</div>';
							}
					}

					$expand_link = $has_details
					? ' <a class="log-expand-link" href="' . $engine->href('', '', $expand_args) . '">' . $expand_label . '</a>'
						: '';

						$user_link = Ut::integer($row['user_id']) == 0
						? '<em>' . $engine->_t('Guest') . '</em>'
							: '<a href="' . $engine->href('', '', ['user_id' => Ut::integer($row['user_id'])]) . '">' . Ut::html($row['user_name'] ?? '') . '</a>';

							$ip_link = '<a href="' . $engine->href('', '', ['ip' => $row['ip'], 'exact_ip' => 1]) . '">' . Ut::html($row['ip']) . '</a>';

							// Honor the mark_all=1 render hint by pre-checking every row.
							// PHP only reads the actual checked state at submit time, so
							// the user can still manually uncheck individual rows before
							// clicking the bulk-action button — checked here just sets
							// the initial DOM state.
							$checkbox = '<input type="checkbox" name="selected[]" value="' . Ut::integer($row['log_id']) . '"'
								. ' aria-label="' . Ut::html($engine->_t('LogSelectRow')) . ' #' . Ut::integer($row['log_id']) . '"'
									. ($mark_all ? ' checked' : '')
									. '>';

									$delete_btn = '<button type="submit" name="action" value="delete_row:' . Ut::integer($row['log_id']) . '" class="btn-inline" '
										. 'title="' . Ut::html($engine->_t('LogDelete')) . '">'
										. '[×]</button>';

												echo '<tr class="log-row log-level-' . $lvl . '">' . "\n";
												echo '<td class="col-check">' . $checkbox . '</td>';
												echo '<td class="col-id"><small>' . Ut::integer($row['log_id']) . '</small></td>';
												echo '<td class="col-time"><small title="' . Ut::html($iso) . '">' . Ut::html($time_tz) . '</small></td>';
												echo '<td class="col-level">' . $level_html . '</td>';

												if ($available['log_type'])
												{
													echo '<td class="col-type">' . $type_html . '</td>';
												}

												echo '<td class="col-event">';
												echo '<div class="log-message">' . $message_short . $expand_link . '</div>';
												echo $details_html;
												echo '</td>';

												echo '<td class="col-user"><small>' . $user_link . '<br>' . $ip_link . '</small></td>';
												echo '<td class="col-actions">' . $delete_btn . '</td>';
												echo '</tr>' . "\n";
				}

				echo '</tbody></table>' . "\n";
}

/**
 * The bar of the actions of the table of the log.
 *
 * @param Wacko               $engine    The engine of the wiki.
 * @param array<string, mixed> $base_args The arguments of the addresses.
 */
function admin_log_render_actions_bar(Wacko $engine, array $base_args): void
{
	echo '<div class="syslog-actions">' . "\n";

	echo '<button type="submit" name="action" value="delete_selected" class="btn" '
		. 'title="' . Ut::html($engine->_t('LogDeleteSelected')) . '">'
			. '[—] ' . $engine->_t('LogDeleteSelected')
			. '</button> ';

			$export_args = array_diff_key($base_args, ['mode' => 1]) + ['action' => 'export'];

			echo '<a class="btn" href="' . $engine->href('', '', $export_args + ['format' => 'csv']) . '">'
				. '[↓] ' . $engine->_t('LogExportCSV')
				. '</a> ';

				echo '<a class="btn" href="' . $engine->href('', '', $export_args + ['format' => 'json']) . '">'
					. '[↓] ' . $engine->_t('LogExportJSON')
					. '</a> ';

					echo '</div>' . "\n";
}

/**
 * The section that purges the log.
 *
 * @param Wacko               $engine         The engine of the wiki.
 * @param int                 $total          The number of the rows of the log.
 * @param array<array-key, mixed> $preserve_post The values of the request.
 */
function admin_log_render_purge_section(Wacko $engine, int $total, array $preserve_post): void
{
	$warning = Ut::perc_replace($engine->_t('LogPurgeWarning'), $total);

	echo '<details class="syslog-purge"><summary>' . $engine->_t('LogPurgeSection') . '</summary>';
	echo '<div class="syslog-purge-body">';
	echo '<p class="warning"><span class="icon-warning"></span> ' . $warning . '</p>';

	echo $engine->form_open('logpurge', ['form_method' => 'post', 'form_more' => 'id="log-purge-form"']);

	foreach (['level', 'level_mod', 'ip', 'user_id', 'type', 'q', 'date_from', 'date_to'] as $key)
	{
		$val = $_GET[$key] ?? $preserve_post[$key] ?? '';
		echo '<input type="hidden" name="' . $key . '" value="' . Ut::html($val) . '">';
	}

	echo '<label><input type="checkbox" name="confirm_purge" value="1" required> ';
	echo $engine->_t('LogPurgeConfirm') . '</label> ';

	echo '<button type="submit" name="action" value="purge_filtered" class="btn btn-danger">';
	echo '[×] ' . $engine->_t('LogPurgeFiltered');
	echo '</button> ';

	echo '<button type="submit" name="action" value="purge_log" class="btn btn-danger">';
	echo '[×] ' . $engine->_t('LogPurgeAll');
	echo '</button>';

	$engine->form_close();
	echo '</div></details>' . "\n";
}

/**
 * The export of the rows of the log.
 *
 * @param Wacko  $engine The engine of the wiki.
 * @param string $format The format of the export: 'csv' or 'json'.
 */
function admin_log_export(Wacko $engine, string $format): void
{
	$filter_input = [
		'level'		=> Ut::integer(($_GET['level'] ?? 0)),
		'level_mod'	=> Ut::integer(($_GET['level_mod'] ?? 1)),
		'ip'		=> Ut::text(($_GET['ip'] ?? '')),
		'user_id'	=> Ut::integer(($_GET['user_id'] ?? 0)),
		'type'		=> Ut::text(($_GET['type'] ?? '')),
		'q'			=> Ut::text(($_GET['q'] ?? '')),
		'date_from'	=> Ut::text(($_GET['date_from'] ?? '')),
		'date_to'	=> Ut::text(($_GET['date_to'] ?? '')),
		'support'	=> Ut::text(($_GET['support'] ?? '')),
		'exact_ip'	=> isset($_GET['exact_ip']),
	];

	[$where] = admin_log_build_where($engine, $filter_input);

	$rows = $engine->db->load_all(
		admin_log_build_select($engine) .
		'FROM ' . $engine->prefix . 'log l ' .
		'LEFT JOIN ' . $engine->prefix . 'user u ON (l.user_id = u.user_id) ' .
		$where .
		' ORDER BY l.log_time DESC LIMIT 10000'
		);

	$filename = 'system-log-' . date('Ymd-His') . ($format === 'json' ? '.json' : '.csv');

	// FIX [1]: these header() calls now succeed because the output buffer
	// was cleaned at the action-dispatch site (see comment there). The
	// text/html Content-Type set by admin/admin.php earlier never reached
	// the client, so these are the first headers PHP sees.
	header('Content-Type: ' . ($format === 'json' ? 'application/json' : 'text/csv') . '; charset=utf-8');
	header('Content-Disposition: attachment; filename="' . $filename . '"');
	header('X-Content-Type-Options: nosniff');
	header('Cache-Control: no-store, no-cache, must-revalidate');

	if ($format === 'json')
	{
		$out = array_map(function ($r) use ($engine) {
			$r['level_label']	= $engine->_t_set('LogLevels')[Ut::integer($r['level'])] ?? '';
			$r['message']		= strip_tags(Ut::text($r['message']));
			return $r;
		}, $rows);

			echo json_encode(
				['exported_at' => date('c'), 'count' => count($out), 'rows' => $out],
				JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
				);
			return;
	}

	$out = fopen('php://output', 'w');

	if ($out === false)
	{
		// The output of the request cannot be written: the export ends here.
		return;
	}

	fwrite($out, "\xEF\xBB\xBF");

	$headers = ['log_id', 'log_time', 'level', 'level_label', 'user_id', 'user_name', 'ip', 'message'];
	fputcsv($out, $headers);

	foreach ($rows as $r)
	{
		$line = [
			Ut::text($r['log_id']),
			Ut::text($r['log_time']),
			Ut::text($r['level']),
			Ut::text($engine->_t_set('LogLevels')[Ut::integer($r['level'])] ?? ''),
			Ut::text($r['user_id']),
			Ut::text($r['user_name'] ?? ''),
			Ut::text($r['ip']),
			strip_tags(Ut::text($r['message'])),
		];
		fputcsv($out, $line);
	}

	fclose($out);
}