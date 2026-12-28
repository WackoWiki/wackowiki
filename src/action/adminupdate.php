<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 */

$info = <<<EOD
Description:
	Upgrade helper routines.

Usage:
	{{adminupdate}}
EOD;

// set defaults
$help		??= 0;

if ($help)
{
	echo $this->help($info, 'adminupdate');
	return;
}

$prefix			= $this->prefix;
$collation		= 'utf8mb4_unicode_520_ci';

echo '<h2>Upgrade Utilities</h2>';

$sys_info = [
	['WackoWiki version', $this->format('**!!(green)' . Ut::text($this->db->wacko_version) . '!!**', 'wacko')],
	['Database charset', Ut::text($this->db->db_charset)],
	['Database collation', Ut::text($this->db->db_collation)],
];

echo '<table style="max-width:800px; border-spacing: 1px; border-collapse: separate; padding: 4px;" class="formation lined">' . "\n";

foreach ($sys_info as $value)
{
	echo '<tr>' .
			'<td class="label"><strong>' . $value[0] . '</strong></td>' .
			'<td> </td>' .
			'<td>' . $value[1] . '</td>' . "\n";
}

echo '</table>' . "\n";

if ($this->is_admin())
{
	echo '<h3>Routines for R6.x</h3>';

	########################################################
	##            Set missing ACL sets                    ##
	########################################################

	echo '<h4>1. Set missing ACL permissions</h4>';

	if (!isset($_POST['set_missing_permissions']))
	{
		echo $this->form_open('set_missing_permissions');
		echo '<button type="submit" class="btn btn-primary" name="set_missing_permissions">' .  $this->_t('UpdateButton') . '</button>';
		echo $this->form_close();
	}
	else
	{
		$pages = $this->db->load_all(
			"SELECT
				p.page_id, p.tag, COUNT(*) AS n
			FROM
				{$prefix}page p
				LEFT JOIN {$prefix}acl a ON (p.page_id = a.page_id)
			GROUP BY p.page_id, p.tag
			HAVING COUNT(p.page_id) < 5
			ORDER BY p.page_id ASC");

		if (!empty($pages))
		{
			echo '<table>
					<tr>
						<th>page_id</th>
						<th>tag</th>
						<th>sets</th>
					</tr>' . "\n";

			foreach ($pages as $page)
			{
				$page_id = Ut::integer($page['page_id'] ?? 0);
				$tag = Ut::text($page['tag'] ?? '');
				$acl_count = Ut::integer($page['n'] ?? 0);
				$acl	= [];
				// load acls
				$acl['read']	= $this->load_acl($page_id, 'read',		true, false);
				$acl['write']	= $this->load_acl($page_id, 'write',	true, false);
				$acl['comment']	= $this->load_acl($page_id, 'comment',	true, false);
				$acl['create']	= $this->load_acl($page_id, 'create',	true, false);
				$acl['upload']	= $this->load_acl($page_id, 'upload',	true, false);

				// saving acls
				$this->save_acl($page_id, 'read',		Ut::text($acl['read']['list'] ?? ''));
				$this->save_acl($page_id, 'write',		Ut::text($acl['write']['list'] ?? ''));
				$this->save_acl($page_id, 'comment',	Ut::text($acl['comment']['list'] ?? ''));
				$this->save_acl($page_id, 'create',		Ut::text($acl['create']['list'] ?? ''));
				$this->save_acl($page_id, 'upload',		Ut::text($acl['upload']['list'] ?? ''));

				echo '<tr>
						<td>' . $page_id . '</td>
						<td>' . $tag . '</td>
						<td>' . $acl_count . '</td>
					</tr>
					<tr>
						<td>create: ' . Ut::text($acl['create']['list'] ?? '') . '</td>
						<td>upload: ' . Ut::text($acl['upload']['list'] ?? '') . '</td>
						<td>' . $acl_count . '</td>
					</tr>' . "\n";
			}

			echo '</table>';
			echo '<br>Missing permissions set.';
		}
		else
		{
			echo 'No pages with missing permissions found.';
		}
	}

	########################################################
	##            Set missing MIME type for files         ##
	########################################################

	echo '<h4>2. Set missing MIME type for legacy records in file table</h4>';

	/* The MIME type was added with R5.5 to the file table
	 *
	 * This only affects wikis that were already in use before R5.5.
	 * This mainly serves the purpose that these MIME types are available for filtering in the files action.
	 */

	// load files list
	$files = $this->db->load_all(
		'SELECT file_id, page_id, user_id, file_size, file_ext, file_name ' .
		'FROM ' . $prefix . 'file ' .
		"WHERE mime_type = '' " .
		'ORDER BY file_name ASC ');

	if ($files)
	{
		echo '<table class="usertable">' . "\n" .
				'<tr class="userrow">
					<th>file_id</th>
					<th>file_name</th>
					<th>file_path</th>
					<th>page_id</th>
					<th>created</th>
					<th>file_ext</th>
					<th>mime_type</th>
				</tr>' . "\n";

		foreach ($files as $file)
		{
			$file_id = Ut::integer($file['file_id'] ?? 0);
			$page_id = Ut::integer($file['page_id'] ?? 0);
			$file_name = Ut::text($file['file_name'] ?? '');
			$file_ext = Ut::text($file['file_ext'] ?? '');
			$file_path = Ut::file_path(
					($page_id ? UPLOAD_LOCAL_DIR : UPLOAD_GLOBAL_DIR),
					($page_id
						? '@' . $page_id . '@'
						: '') .
					$file_name);

			$mime_type = mime_content_type($file_path) ?: '';

			if (isset($_POST['set_mime_type']))
			{
				// update database with MIME type
				$this->db->sql_query(
					'UPDATE ' . $prefix . 'file SET ' .
						'mime_type	= ' . $this->db->q($mime_type) . ' ' .
					'WHERE file_id = ' . $file_id);
			}
			else
			{
				echo
					'<tr class="userrow">
						<td>' . $file_id .	'</td>
						<td>' . $file_name . '</td>
						<td>' . $file_path . '</td>
						<td>' . $page_id . '</td>
						<td>' . $file_ext . '</td>
						<td>' . $mime_type . '</td>
					</tr>' . "\n";
			}
		}

		echo '</table>' . "\n";

		if (!isset($_POST['set_mime_type']))
		{
			echo $this->form_open('set_mime_type');
			echo '<button type="submit" class="btn btn-primary" name="set_mime_type">' . $this->_t('UpdateButton') . '</button>' . "\n";
			echo $this->form_close();
		}
	}
	else
	{
		echo 'All good. No records with missing MIME type found.';
	}

	########################################################
	##            Set missing file hash type for files    ##
	########################################################

	echo '<h4>3. Set missing file hash for legacy records in file table</h4>';

	/* The file hash was added with R6.1 to the file table
	 *
	 * This only affects wikis that were already in use before R6.1.19
	 * This mainly serves the purpose to find dublicates of files.
	 */

	// load files list
	$files = $this->db->load_all(
		'SELECT file_id, page_id, user_id, file_name ' .
		'FROM ' . $prefix . 'file ' .
		"WHERE file_hash = '' " .
		'ORDER BY file_name ASC ');

	if ($files)
	{
		echo '<table class="usertable">' . "\n" .
				'<tr class="userrow">
					<th>file_id</th>
					<th>file_name</th>
					<th>page_id</th>
				</tr>' . "\n";

		foreach ($files as $file)
		{
			$file_id = Ut::integer($file['file_id'] ?? 0);
			$page_id = Ut::integer($file['page_id'] ?? 0);
			$file_name = Ut::text($file['file_name'] ?? '');

			if (isset($_POST['set_file_hash']))
			{
				$file_path = Ut::file_path(
					($page_id ? UPLOAD_LOCAL_DIR : UPLOAD_GLOBAL_DIR),
					($page_id
						? '@' . $page_id . '@'
						: '') .
					$file_name);

				$file_hash = sha1_file($file_path);

				if ($file_hash === false)
				{
					// the file cannot be read: its hash stays as it is
					continue;
				}

				// update database with the new file hash
				$this->db->sql_query(
					'UPDATE ' . $prefix . 'file SET ' .
						'file_hash	= ' . $this->db->q($file_hash) . ' ' .
					'WHERE file_id = ' . $file_id);
			}
			else
			{
				echo
					'<tr class="userrow">
						<td>' . $file_id .	'</td>
						<td>' . $file_name . '</td>
						<td>' . $page_id . '</td>
					</tr>' . "\n";
			}
		}

		echo '</table>' . "\n";

		if (!isset($_POST['set_file_hash']))
		{
			echo $this->form_open('set_file_hash');
			echo '<button type="submit" class="btn btn-primary" name="set_file_hash">' . $this->_t('UpdateButton') . '</button>' . "\n";
			echo $this->form_close();
		}
	}
	else
	{
		echo 'All good. No records with missing file hash found.';
	}

	########################################################
	##   Set missing virtual page_fts table for SQLite    ##
	########################################################
	if ($this->db->is_sqlite)
	{
		echo '<h4>4. Create missing virtual table page_fts for SQLite</h4>';

		/* For converted MySQL database with missing fts5 virtal table
		 *
		 * This is required to use the SQLite full text search using the FTS5 extension.
		 */

		// load files list
		$fts5 = $this->db->load_single(
			"SELECT name " .
			"FROM sqlite_master " .
			"WHERE type='table' " .
			"AND name='{$prefix}page_fts'");

		if (!is_array($fts5))
		{
			if (isset($_POST['set_page_fts']))
			{
				$query = <<<STR
					CREATE VIRTUAL TABLE IF NOT EXISTS "{$prefix}page_fts" USING fts5(
						title,
						body,
						content='{$prefix}page',
						content_rowid='page_id'
				);
				STR;

				$this->db->sql_query($query);
			}

			if (!isset($_POST['set_page_fts']))
			{
				echo $this->form_open('set_page_fts');
				echo '<button type="submit" class="btn btn-primary" name="set_page_fts">' . $this->_t('CreateButton') . '</button>' . "\n";
				echo $this->form_close();
			}
		}
		else
		{
			echo 'All good. SQLite virtuale table ' . $prefix . 'page_fts already exist.';
		}
	}

	########################################################
	##            Set the depth and the parent of pages   ##
	########################################################

	echo '<h4>5. Set the depth and the parent of the pages</h4>';

	/* The parent of a page is the page whose name is the name of the page
	 * without its last part. The core stores that relation in the rows of
	 * the pages (the column `parent_id`) and the depth of a page is the
	 * number of the parts of its name (the column `depth`). The tree of
	 * the wiki reads both of them from there.
	 *
	 * The relation is wrong when a page was created before its parent, when
	 * a cluster was renamed and when a page was removed for good.
	 */

	$wrong_parents = $this->inconsistent_parents();

	if (isset($_POST['set_parents']))
	{
		$changed = $this->set_page_parents();

		echo 'The parents of the pages are set: ' . $changed . ' pages.';
	}
	else
	{
		if ($wrong_parents)
		{
			echo '<table class="usertable">' . "\n" .
					'<tr class="userrow">
						<th>page_id</th>
						<th>tag</th>
						<th>parent_id</th>
						<th>new parent_id</th>
						<th>depth</th>
						<th>new depth</th>
					</tr>' . "\n";

			foreach ($wrong_parents as $page)
			{
				echo '<tr class="userrow">
						<td>' . Ut::integer($page['page_id'] ?? 0) . '</td>
						<td>' . Ut::text($page['tag'] ?? '') . '</td>
						<td>' . Ut::integer($page['parent_id'] ?? 0) . '</td>
						<td>' . Ut::integer($page['new_parent_id'] ?? 0) . '</td>
						<td>' . Ut::integer($page['depth'] ?? 0) . '</td>
						<td>' . Ut::integer($page['new_depth'] ?? 0) . '</td>
					</tr>' . "\n";
			}

			echo '</table>' . "\n";
		}
		else
		{
			echo 'All good. No pages with a wrong parent or a wrong depth found.';
		}

		echo $this->form_open('set_parents');
		echo '<button type="submit" class="btn btn-primary" name="set_parents">' . $this->_t('UpdateButton') . '</button>' . "\n";
		echo $this->form_close();
	}
}

