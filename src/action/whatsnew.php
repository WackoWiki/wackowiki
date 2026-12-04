<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var \Templatest\TemplatestUser $tpl
 */

/*
 What's New Action

 TODO: table layout may suite visual orientation better, RSS feed
*/

$info = <<<EOD
Description:
	Displays a list of all new, deleted, or changed pages, new attachments, and comments.

Usage:
	{{whatsnew}}

Options:
	[page="Cluster"]
	[max=Number]
	[noxml=1]
EOD;

// set defaults
$help		??= 0;
$max		??= null;
$noxml		??= 0;
$page		??= '';
$printed	??= [];

if ($help)
{
	$tpl->help	= $this->help($info, 'whatsnew');
	return;
}

$mod_selector	= 'mode';
$tabs			= [
	'all'		=> 'Any',
	'pages'		=> 'UsersPages',
	'comments'	=> 'Comments',
	'files'		=> 'Files'
];
$mode			= $_GET[$mod_selector] ?? '';

if (!array_key_exists($mode, $tabs))
{
	$mode = 'all';
}

if (!$max || $max > 100) $max = 100;

$prefix	= $this->prefix;
$tag	= $this->unwrap_link($page);
$user	= $this->get_user();

// process 'mark read'
$this->mark_read($user);

$pages1		= [];
$pages2		= [];
$comments	= [];
$files		= [];

if ($mode == 'pages' || $mode == 'all')
{
	// loading new pages/comments
	$pages1 = $this->db->load_all(
		'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.created, p.modified, p.title, p.comment_on_id, p.ip, p.created AS date, p.edit_note, p.page_lang, NULL AS cf_lang, NULL AS comment_on_page, NULL AS title_on_page, u.user_name, 1 AS ctype, p.deleted ' .
		'FROM ' . $prefix . 'page p ' .
			'LEFT JOIN ' . $prefix . 'user u ON (p.owner_id = u.user_id) ' .
		'WHERE (u.account_type = 0 OR p.user_id = 0) ' .
		'AND p.comment_on_id = 0 ' .
		($tag
			? 'AND p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
			: '') .
		'ORDER BY p.created DESC ' .
		'LIMIT ' . ($max * 2), true);

	// loading revisions
	$pages2 = $this->db->load_all(
		'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.created, p.modified, p.title, p.comment_on_id, p.ip, p.modified AS date, p.edit_note, p.page_lang, NULL AS cf_lang, NULL AS comment_on_page, NULL AS title_on_page, u.user_name, 1 AS ctype, p.deleted ' .
		'FROM ' . $prefix . 'page p ' .
			'LEFT JOIN ' . $prefix . 'user u ON (p.user_id = u.user_id) ' .
		'WHERE p.comment_on_id = 0 ' .
			($tag
				? 'AND p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
				: '') .
			'AND p.deleted = 0 ' .
			'AND (u.account_type = 0 OR p.user_id = 0) ' .
		'ORDER BY p.modified DESC ' .
		'LIMIT ' . ($max * 2), true);
}

if ($mode == 'comments' || $mode == 'all')
{
	$comments = $this->db->load_all(
		'SELECT c.page_id, c.owner_id, c.user_id, c.tag, c.created, c.modified, c.title, c.comment_on_id, c.ip, c.modified AS date, c.edit_note, c.page_lang, p.page_lang AS cf_lang, p.tag AS comment_on_page, p.title AS title_on_page, u.user_name, 1 AS ctype, c.deleted ' .
		'FROM ' . $prefix . 'page c ' .
			'INNER JOIN ' . $prefix . 'page p ON (c.comment_on_id = p.page_id) ' .
			'LEFT JOIN ' . $prefix . 'user u ON (c.owner_id = u.user_id) ' .
		'WHERE (u.account_type = 0 OR c.user_id = 0) ' .
		'AND c.comment_on_id <> 0 ' .
		($tag
			? 'AND p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
			: '') .
		'ORDER BY c.modified DESC ' .
		'LIMIT ' . ($max * 2), true);
}

if ($mode == 'files' || $mode == 'all')
{
	// loading uploads
	$files = $this->db->load_all(
		'SELECT f.page_id, p.owner_id, p.user_id, p.tag, f.created, f.modified, f.file_name AS title, f.file_id AS comment_on_id, 0 AS ip, f.created AS date, f.file_description AS edit_note, p.page_lang, f.file_lang AS cf_lang, p.tag AS comment_on_page, p.title AS title_on_page, u.user_name, 2 AS ctype, f.deleted ' .
		'FROM ' . $prefix . 'file f ' .
			'LEFT JOIN ' . $prefix . 'page p ON (f.page_id = p.page_id) ' .
			'LEFT JOIN ' . $prefix . 'user u ON (f.user_id = u.user_id) ' .
		'WHERE u.account_type = 0 ' .
		($tag
			? 'AND p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
			: '') .
		'AND f.deleted = 0 ' .
		'ORDER BY f.created DESC ' .
		'LIMIT ' . ($max * 2), true);
}

// print navigation
$tpl->h_tabs	= $this->tab_menu($tabs, $mode, '', [], $mod_selector);

if ($pages = array_merge($pages1, $pages2, $comments, $files))
{
	// sort by dates
	$sort_dates = function($a, $b)
	{
		if ($a['date'] == $b['date'])
		{
			return 0;
		}

		return ($a['date'] < $b['date'] ? 1 : -1);
	};

	usort($pages, $sort_dates);

	$count	= 0;

	if ($user)
	{
		$tpl->mark_href = $this->href('', '', ['markread' => 1]);
	}

	if (!(int) $noxml)
	{
		$tpl->xml_href = $this->get_xml_file('changes');
	}

	$pagination	= $this->pagination(count($pages), $max, 'n', [$mod_selector => $mode], '');
	$pages		= array_slice($pages, $pagination['offset'], $pagination['perpage']);

	$curday			= '';
	$file_ids		= [];
	$page_ids		= [];
	$xt_page_ids	= [];

	// preload and cache
	foreach ($pages as $page)
	{
		if ($page['page_id'])
		{
			$page_ids[] = $page['page_id'];
			$this->page_id_cache[$page['tag']] = $page['page_id'];
		}

		// file it is
		if ($page['ctype'] == 2)
		{
			$file_ids[]		= $page['comment_on_id'];

			if ($page['page_id'] && !in_array($page['page_id'], $xt_page_ids))
			{
				$xt_page_ids[]	= $page['page_id'];
			}
		}
		else
		{
			if ($page['comment_on_id'])
			{
				$page_ids[]		= $page['comment_on_id'];
				$xt_page_ids[]	= $page['comment_on_id'];
			}

			$this->cache_page($page, true);
		}
	}

	// cache acls
	$this->preload_acl($page_ids);

	if (!empty($file_ids))
	{
		if ($files = $this->db->load_all(
			'SELECT f.file_id, f.page_id, f.user_id, f.file_size, f.picture_w, f.picture_h, f.file_ext, f.file_lang, f.file_name, f.file_description, f.created, 0 AS hits, p.tag, u.user_name ' .
			'FROM ' . $prefix . 'file f ' .
				'LEFT JOIN  ' . $prefix . 'page p ON (f.page_id = p.page_id) ' .
				'INNER JOIN ' . $prefix . 'user u ON (f.user_id = u.user_id) ' .
			'WHERE f.file_id IN (' . $this->ids_string($file_ids) . ') '
			))
		{
			foreach ($files as $file)
			{
				$this->cache_file($file);
			}
		}
	}

	if (!empty($xt_page_ids))
	{
		if ($xt_pages = $this->db->load_all(
			'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.created, p.modified, p.version_id, p.formatting, p.edit_note, p.minor_edit, p.page_size, p.reviewed, p.latest, p.handler, p.comment_on_id, p.page_lang, p.keywords, p.description, p.allow_rawhtml, p.disable_safehtml, p.typografica, p.noindex, p.deleted, u.user_name, o.user_name AS owner_name ' .
			'FROM ' . $prefix . 'page p ' .
				'LEFT JOIN ' . $prefix . 'user o ON (p.owner_id = o.user_id) ' .
				'LEFT JOIN ' . $prefix . 'user u ON (p.user_id = u.user_id) ' .
			'WHERE p.page_id IN (' . $this->ids_string($xt_page_ids) . ') '
			))
		{
			foreach ($xt_pages as $xt_page)
			{
				$this->cache_page($xt_page, true);
			}
		}
	}

	// get cluster the tag resides in
	$get_cluster = function ($page_tag) use ($tag)
	{
		// adapt base to cluster context
		if ($tag && mb_substr($page_tag, 0, mb_strlen($tag)) == $tag)
		{
			$page_tag = utf8_trim(mb_substr($page_tag, mb_strlen($tag)), '/');
		}

		preg_match('/^[^\/]+/u', $page_tag, $sub_tag);

		$cluster = $sub_tag[0] ?? '';

		if ($cluster != $page_tag)
		{
			return $cluster;
		}
	};

	$tpl->pagination_text = $pagination['text'];

	$tpl->enter('page_');

	foreach ($pages as $page)
	{
		// avoid null as an array offset (global file)
		$page['tag'] ??= '';

		if ($this->db->hide_locked)
		{
			$access = ($page['comment_on_id'] && $page['ctype'] != 2
				? $this->has_access('read', $page['comment_on_id'])
				: $this->has_access('read', $page['page_id']));
		}
		else
		{
			$access = true;
		}

		// duplicate suppression key: for files the file id (or the file name) has to be
		// part of the key, because several files of the same page can be uploaded
		// within the same second and would be suppressed as duplicates otherwise
		$key = ($page['ctype'] == 2)
			? $page['tag'] . '/' . ($page['comment_on_id'] ?: $page['title'])
			: $page['tag'];

		$printed[$key] ??= '';

		if ($access
			&& $printed[$key] != $page['date']
			&& ($count++ < $max))
		{
			$printed[$key] = $page['date'];	// ignore duplicates

			$this->sql2datetime($page['date'], $day, $time);

			// day header
			if ($day != $curday)
			{
				$tpl->day = $curday = $day;
			}

			// print entry
			$tpl->enter('l_');

			$tpl->user			= $this->user_link($page['user_name'], true, false);
			$tpl->viewed		= (isset($user['last_mark']) && $user['last_mark']
									&& $page['user_name'] != $user['user_name']
									&& $page['date'] > $user['last_mark']
										? ' class="viewed"'
										: '' );
			$tpl->revisions		= ($page['ctype'] != 2)
									? ($this->hide_revisions || $page['comment_on_id']
										? $time
										: $this->compose_link_to_page($page['tag'], 'revisions', $time, $this->_t('RevisionTip')))
									: $this->compose_link_to_page($page['tag'], 'filemeta', $time, $this->_t('FileViewPropertiesTip'), false, ['m' => 'show', 'file_id' => $page['comment_on_id']]);

			if ($page['edit_note'])
			{
				$tpl->edit_note = $page['edit_note'];
			}

			// new file
			if ($page['ctype'] == 2)
			{
				if ($page['page_id']) // !$global
				{
					$path2				= '_file:/' . $page['tag'] . '/';
					$tpl->to_link		= $this->link('/' . $page['comment_on_page'], '', $page['title_on_page'], '', false, true);
					$tpl->cluster_link	= $get_cluster($page['comment_on_page']);
				}
				else
				{
					$path2				= '_file:/';
					$tpl->cluster_link	= $this->_t('UploadGlobal');
				}

				$tpl->i_title		= $page['deleted'] ? $this->_t('FileDeleted') : $this->_t('NewFileAdded');
				$tpl->i_alt			= 'file';
				$tpl->i_class		= $page['deleted'] ? 'ico-delete ico-sm' : 'ico-attachment ico-sm';
				$tpl->link			= $this->link($path2 . $page['title'], '', Ut::shorten_string($page['title']), '', false, true);
			}
			// deleted
			else if ($page['deleted'])
			{
				$title = $page['comment_on_page']
					? $page['tag'] . ' → ' . $page['title_on_page']
					: '';

				$tpl->i_title		= $page['comment_on_page'] ? $this->_t('CommentDeleted') : $this->_t('PageDeleted');
				$tpl->i_alt			= 'deleted';
				$tpl->i_class		= 'ico-delete ico-sm';
				$tpl->link			= $this->link('/' . $page['tag'], '', $page['title'], $title, false, true);
				$tpl->cluster_link	= $get_cluster($page['comment_on_page'] ?? $page['tag']);
			}
			// new comment
			else if ($page['comment_on_id'])
			{
				$tpl->i_title		= $this->_t('NewCommentAdded');
				$tpl->i_alt			= 'comment';
				$tpl->i_class		= 'ico-comment ico-sm';
				$tpl->link			= $this->link('/' . $page['tag'], '', $page['title'], $page['tag'] . ' → ' . $page['title_on_page'], false, true);
				$tpl->cluster_link	= $get_cluster($page['comment_on_page']);
			}
			// new page
			else if ($page['created'] == $page['date'])
			{
				$tpl->i_title		= $this->_t('NewPageCreated');
				$tpl->i_alt			= 'new';
				$tpl->i_class		= 'ico-add-page ico-sm';
				$tpl->link			= $this->link('/' . $page['tag'], '', $page['title'], '', false, true);
				$tpl->cluster_link	= $get_cluster($page['tag']);
			}
			// new revision
			else
			{
				$tpl->i_title		= $this->_t('NewRevisionAdded');
				$tpl->i_alt			= 'changed';
				$tpl->i_class		= 'ico-edit ico-sm';
				$tpl->link			= $this->link('/' . $page['tag'], '', $page['title'], '', false, true);
				$tpl->cluster_link	= $get_cluster($page['tag']);
			}

			$tpl->leave();	// l_
		}
	}

	$tpl->leave();	// page_
}
