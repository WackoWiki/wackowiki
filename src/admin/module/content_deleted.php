<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	Recently deleted pages controls						##
##########################################################

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['content_deleted'] = [
		'order'	=> 301,
		'cat'	=> 'content',
		'status'=> !RECOVERY_MODE,
	];

##########################################################

function admin_content_deleted(Wacko $engine, string $module): void
{
?>
	<h1><?php echo Ut::text($engine->_t_set($module)['title'] ?? ''); ?></h1>
	<br>
	<p>
		<?php echo $engine->_t('DeletedObjectsInfo');?>
	</p>
	<?php

	$mode_selector	= 'type';
	$mode			= Ut::text($_GET[$mode_selector] ?? '');

	// navigation
	$tabs	= [
		''		=> 'BbSummary',
		'1'		=> 'UsersPages',
		'3'		=> 'UsersRevisions',
		'2'		=> 'Files',
	];

	if (!array_key_exists($mode, $tabs))
	{
		$mode = '';
	}

	echo '<h2>' . $engine->_t($tabs[$mode]) . '</h2>';
	echo '<p>' . $engine->tab_menu($tabs, $mode, '', [], $mode_selector) . '</p><br>';

	$type			= Ut::integer($_GET['type'] ?? 0);
	$action			= Ut::text($_GET['action'] ?? '');
	$page_id		= Ut::integer($_GET['page_id'] ?? 0);
	$revision_id	= Ut::integer($_GET['revision_id'] ?? 0);
	$file_id		= Ut::integer($_GET['file_id'] ?? 0);

	if ($type == OBJECT_PAGE && $page_id)
	{
		if ($action == 'delete')
		{
			$engine->delete_pages([$page_id]);
			$engine->delete_acls([$page_id], true);
			// page_id -> tag -> page_id (really)
			$tag = (string) $engine->get_page_tag($page_id);
			$engine->remove_revisions($tag, false, true);
			$engine->remove_files_perpage($tag, false, true);
		}
		else if ($action == 'restore')
		{
			$engine->restore_page($page_id);
			$engine->restore_files_perpage($page_id);
		}
	}
	else if ($type == OBJECT_REVISION && $revision_id)
	{
		if ($action == 'delete')
		{
			$engine->remove_revision($page_id, $revision_id, true);
		}
		else if ($action == 'restore')
		{
			$engine->restore_revision($page_id, $revision_id);
		}
	}
	else if ($type == OBJECT_FILE && $file_id)
	{
		if ($action == 'delete')
		{
			$engine->remove_file($file_id, true);
		}
		else if ($action == 'restore')
		{
			$engine->restore_file($file_id);
		}
	}

	$pages		= [];
	$files		= [];
	$revisions	= [];
	$pagination	= [];

	if ($type == OBJECT_FILE)
	{
		[$files, $pagination]		= $engine->load_deleted_files(50, false);
	}
	else if  ($type == OBJECT_REVISION)
	{
		[$revisions, $pagination]	= $engine->load_deleted_revisions(50, false);
	}
	else if ($type == OBJECT_PAGE)
	{
		[$pages, $pagination]		= $engine->load_deleted_pages(50, false);
	}

	// show summary
	if ($type == 0)
	{
		$count_pages = $engine->db->load_single(
			'SELECT COUNT(page_id) AS n ' .
			'FROM ' . $engine->prefix . 'page ' .
			'WHERE deleted = 1 LIMIT 1');

		$count_revisions = $engine->db->load_single(
			'SELECT COUNT(revision_id) AS n ' .
			'FROM ' . $engine->prefix . 'revision ' .
			'WHERE deleted = 1 LIMIT 1');

		$count_files = $engine->db->load_single(
			'SELECT COUNT(file_id) AS n ' .
			'FROM ' . $engine->prefix . 'file ' .
			'WHERE deleted = 1 LIMIT 1');

		$results[] = [$engine->href('', '', ['type' => OBJECT_PAGE]),		$engine->_t('UsersPages'),		Ut::integer($count_pages['n'] ?? 0)];
		$results[] = [$engine->href('', '', ['type' => OBJECT_REVISION]),	$engine->_t('UsersRevisions'),	Ut::integer($count_revisions['n'] ?? 0)];
		$results[] = [$engine->href('', '', ['type' => OBJECT_FILE]),		$engine->_t('Files'),			Ut::integer($count_files['n'] ?? 0)];
		?>
		<table class="formation">
			<colgroup>
				<col span="1" style="width: 5%;">
				<col span="1">
			</colgroup>
			<thead>
				<tr>
					<th scope="col"><?php echo $engine->_t('Number');?></th>
					<th scope="col"><?php echo $engine->_t('Category'); ?></th>
				</tr>
			</thead>
			<tbody>
			<?php
				foreach ($results as $result)
				{
					echo '<tr class="lined">' . "\n";
					echo '<td class="label">' . $result[2] . '</td>' . "\n";
					echo '<td>' . '<a href="' . $result[0] . '">' . $result[1] . '</a>' . '</td>' . "\n";
					echo '</tr>' . "\n";
				}
			?>
			</tbody>
		</table>
	<?php
	}

	if (!empty($pages))
	{
		$engine->print_pagination($pagination);

		echo '<table>';

		$curday	= '';

		foreach ($pages as $page)
		{
			$page_id = Ut::integer($page['page_id'] ?? 0);
			$comment_on_id = Ut::integer($page['comment_on_id'] ?? 0);
			$tag = Ut::text($page['tag'] ?? '');
			$title = Ut::text($page['title'] ?? '');

			// day header
			$engine->sql2datetime(Ut::text($page['modified'] ?? ''), $day, $time);
			$day = Ut::text($day);
			$time = Ut::text($time);

			if ($day != $curday)
			{
				if ($curday)
				{
					echo "\n";
				}

				echo '<tr><td colspan="2"><br><strong>' . $day . ":</strong></td></tr>\n";
				$curday = $day;
			}

			// print entry
			echo '<tr>' .
					'<td class="lined">' .
						'<small>' . $time . ' - ' .
						' [ <a href="' . $engine->href('', '', ['action' => 'delete', 'page_id' => $page_id, 'type' => OBJECT_PAGE]) . '">' . $engine->_t('DeleteButton') . '</a> ]' .
						# ' [ <a href="' . $engine->href('', '', ['action' => 'archive', 'page_id' => $page_id, 'type' => OBJECT_PAGE]) . '">' . $engine->_t('ArchiveButton') . '</a> ]' .
						' [ <a href="' . $engine->href('', '', ['action' => 'restore', 'page_id' => $page_id, 'type' => OBJECT_PAGE]) . '">' . $engine->_t('RestoreButton') . '</a> ]</small> ' .
						$engine->compose_link_to_page($tag, ($comment_on_id ? '' : 'revisions'), '', $title) .
					'</td>' .
				"</tr>\n";
		}

		echo '</table>';

		$engine->print_pagination($pagination);
	}
	else if (!empty($revisions))
	{
		$engine->print_pagination($pagination);

		echo '<table>';

		$curday	= '';

		foreach ($revisions as $revision)
		{
			$revision_page_id = Ut::integer($revision['page_id'] ?? 0);
			$revision_id = Ut::integer($revision['revision_id'] ?? 0);
			$version_id = Ut::integer($revision['version_id'] ?? 0);
			$tag = Ut::text($revision['tag'] ?? '');
			$title = Ut::text($revision['title'] ?? '');

			// day header
			$engine->sql2datetime(Ut::text($revision['modified'] ?? ''), $day, $time);
			$day = Ut::text($day);
			$time = Ut::text($time);

			if ($day != $curday)
			{
				if ($curday)
				{
					echo "\n";
				}

				echo '<tr><td colspan="2"><br><strong>' . $day . ":</strong></td></tr>\n";
				$curday = $day;
			}

			// print entry
			echo '<tr>' .
					'<td class="lined">' .
						'<small>' . $time . ' - ' .
						' [ <a href="' . $engine->href('', '', ['action' => 'delete', 'page_id' => $revision_page_id, 'revision_id' => $revision_id, 'type' => OBJECT_REVISION]) . '">' . $engine->_t('DeleteButton') . '</a> ]' .
						# ' [ <a href="' . $engine->href('', '', ['action' => 'archive', 'page_id' => $revision_page_id, 'revision_id' => $revision_id, 'type' => OBJECT_REVISION]) . '">' . $engine->_t('ArchiveButton') . '</a> ]' .
						' [ <a href="' . $engine->href('', '', ['action' => 'restore', 'page_id' => $revision_page_id, 'revision_id' => $revision_id, 'type' => OBJECT_REVISION]) . '">' . $engine->_t('RestoreButton') . '</a> ]</small> ' .
						$engine->compose_link_to_page($tag, '', '', $title, false, ['revision_id' => $revision_id]) . ' (' . $engine->_t('Version') . ' <strong>' . $version_id . '</strong>)' .
					'</td>' .
				"</tr>\n";
		}

		echo '</table>';

		$engine->print_pagination($pagination);
	}
	else if (!empty($files))
	{
		$engine->print_pagination($pagination);

		echo '<table>';

		$curday	= '';

		foreach ($files as $file)
		{
			$file_id = Ut::integer($file['file_id'] ?? 0);
			$file_description = Ut::text($file['file_description'] ?? '');
			$file_name = Ut::text($file['file_name'] ?? '');

			// day header
			$engine->sql2datetime(Ut::text($file['modified'] ?? ''), $day, $time);
			$day = Ut::text($day);
			$time = Ut::text($time);

			if ($day != $curday)
			{
				if ($curday)
				{
					echo "\n";
				}

				echo '<tr><td colspan="2"><br><strong>' . $day . ":</strong></td></tr>\n";
				$curday = $day;
			}

			// print entry
			echo '<tr>' .
					'<td class="lined">' .
						'<small>' . $time . ' - ' .
						' [ <a href="' . $engine->href('', '', ['action' => 'delete', 'file_id' => $file_id, 'type' => OBJECT_FILE]) . '">' . $engine->_t('DeleteButton') . '</a> ]' .
						# ' [ <a href="' . $engine->href('', '', ['action' => 'archive', 'file_id' => $file_id, 'type' => OBJECT_FILE]) . '">' . $engine->_t('ArchiveButton') . '</a> ]' .
						' [ <a href="' . $engine->href('', '', ['action' => 'restore', 'file_id' => $file_id, 'type' => OBJECT_FILE]) . '">' . $engine->_t('RestoreButton') . '</a> ]</small> ' .
						'<span title="' . $file_description . '">' . $file_name . '</span>' .
					'</td>' .
				"</tr>\n";
		}

		echo '</table>';

		$engine->print_pagination($pagination);
	}
	else
	{
		if ($type == OBJECT_PAGE)
		{
			echo '<br><p>' . $engine->_t('NoDeletedPages') . '</p>';
		}
		else if ($type == OBJECT_REVISION)
		{
			echo '<br><p>' . $engine->_t('NoDeletedRevisions') . '</p>';
		}
		else if ($type == OBJECT_FILE)
		{
			echo '<br><p>' . $engine->_t('NoDeletedFiles') . '</p>';
		}
	}
}

