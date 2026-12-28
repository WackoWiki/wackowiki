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
/** @var array<string, string> $printed */
$printed	= [];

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
$mode			= Ut::text($_GET[$mod_selector] ?? '');

if (!array_key_exists($mode, $tabs))
{
	$mode = 'all';
}

if (!$max || $max > 100) $max = 100;

$max	= Ut::integer($max);

$prefix	= $this->prefix;
$tag	= $this->unwrap_link(Ut::text($page));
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
	$sort_dates = function(array $a, array $b)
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

	if (!Ut::integer($noxml))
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
		$page_id = Ut::integer($page['page_id']);
		$page_tag = Ut::text($page['tag']);
		$page_ctype = Ut::integer($page['ctype']);
		$page_comment_on_id = Ut::integer($page['comment_on_id']);

		if ($page_id)
		{
			$page_ids[] = $page_id;
			$this->page_id_cache[$page_tag] = $page_id;
		}

		// file it is
		if ($page_ctype == 2)
		{
			$file_ids[]		= $page_comment_on_id;

			if ($page_id && !in_array($page_id, $xt_page_ids, true))
			{
				$xt_page_ids[]	= $page_id;
			}
		}
		else
		{
			if ($page_comment_on_id)
			{
				$page_ids[]		= $page_comment_on_id;
				$xt_page_ids[]	= $page_comment_on_id;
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
		if ($tag && mb_substr(Ut::text($page_tag), 0, mb_strlen($tag)) == $tag)
		{
			$page_tag = mb_trim(mb_substr(Ut::text($page_tag), mb_strlen($tag)), '/');
		}

		preg_match('/^[^\/]+/u', Ut::text($page_tag), $sub_tag);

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
		$page_id		= Ut::integer($page['page_id']);
		$page_tag		= Ut::text($page['tag']);
		$page_ctype		= Ut::integer($page['ctype']);
		$page_comment_on_id	= Ut::integer($page['comment_on_id']);
		$page_title		= Ut::text($page['title']);
		$page_date		= Ut::text($page['date']);
		$page_user_name	= Ut::nullable_text($page['user_name']);
		$page_comment_on_page = Ut::nullable_text($page['comment_on_page']);
		$page_title_on_page	= Ut::nullable_text($page['title_on_page']);
		$page_deleted		= Ut::integer($page['deleted']);
		$page_created		= Ut::text($page['created']);
		$page_edit_note	= Ut::nullable_text($page['edit_note']);

		if ($this->db->hide_locked)
		{
			$access = ($page_comment_on_id && $page_ctype != 2
				? $this->has_access('read', $page_comment_on_id)
				: $this->has_access('read', $page_id));
		}
		else
		{
			$access = true;
		}

		// duplicate suppression key: for files the file id (or the file name) has to be
		// part of the key, because several files of the same page can be uploaded
		// within the same second and would be suppressed as duplicates otherwise
		$key = ($page_ctype == 2)
			? Ut::text($page_tag . '/') . (Ut::text($page_comment_on_id ?: $page_title))
			: $page_tag;

		$printed[$key] ??= '';

		if ($access
			&& $printed[$key] != $page_date
			&& ($count++ < $max))
		{
			$printed[$key] = $page_date;	// ignore duplicates

			$day = '';
			$time = '';
			$this->sql2datetime(Ut::text($page_date), $day, $time);

			// day header
			if ($day != $curday)
			{
				$tpl->day = $curday = $day;
			}

			// print entry
			$tpl->enter('l_');

			$tpl->user			= $this->user_link(Ut::nullable_text($page_user_name), true, false);
			$tpl->viewed		= (isset($user['last_mark']) && $user['last_mark']
									&& $page_user_name != $user['user_name']
									&& $page_date > $user['last_mark']
										? ' class="viewed"'
										: '' );
			$tpl->revisions		= ($page_ctype != 2)
									? ($this->hide_revisions || $page_comment_on_id
										? $time
										: $this->compose_link_to_page(Ut::nullable_text($page_tag), 'revisions', $time, $this->_t('RevisionTip')))
									: $this->compose_link_to_page(Ut::nullable_text($page_tag), 'filemeta', $time, $this->_t('FileViewPropertiesTip'), false, ['m' => 'show', 'file_id' => $page_comment_on_id]);

			if ($page_edit_note)
			{
				$tpl->edit_note = $page_edit_note;
			}

			// new file
			if ($page_ctype == 2)
			{
				if ($page_id) // !$global
				{
					$path2				= '_file:/' . Ut::text($page_tag) . '/';
					$tpl->to_link		= $this->link('/' . Ut::text($page_comment_on_page), '', Ut::text($page_title_on_page), '', false, true);
					$tpl->cluster_link	= $get_cluster($page_comment_on_page);
				}
				else
				{
					$path2				= '_file:/';
					$tpl->cluster_link	= $this->_t('UploadGlobal');
				}

				$tpl->i_title		= $page_deleted ? $this->_t('FileDeleted') : $this->_t('NewFileAdded');
				$tpl->i_alt			= 'file';
				$tpl->i_class		= $page_deleted ? 'ico-delete ico-sm' : 'ico-attachment ico-sm';
				$tpl->link			= $this->link($path2 . Ut::text($page_title), '', Ut::shorten_string(Ut::text($page_title)), '', false, true);
			}
			// deleted
			else if ($page_deleted)
			{
				$title = $page_comment_on_page
					? Ut::text($page_tag . ' → ') . Ut::text($page_title_on_page)
					: '';

				$tpl->i_title		= $page_comment_on_page ? $this->_t('CommentDeleted') : $this->_t('PageDeleted');
				$tpl->i_alt			= 'deleted';
				$tpl->i_class		= 'ico-delete ico-sm';
				$tpl->link			= $this->link('/' . Ut::text($page_tag), '', Ut::text($page_title), $title, false, true);
				$tpl->cluster_link	= $get_cluster($page_comment_on_page ?? $page_tag);
			}
			// new comment
			else if ($page_comment_on_id)
			{
				$tpl->i_title		= $this->_t('NewCommentAdded');
				$tpl->i_alt			= 'comment';
				$tpl->i_class		= 'ico-comment ico-sm';
				$tpl->link			= $this->link('/' . Ut::text($page_tag), '', Ut::text($page_title), Ut::text($page_tag . ' → ') . Ut::text($page_title_on_page), false, true);
				$tpl->cluster_link	= $get_cluster($page_comment_on_page);
			}
			// new page
			else if ($page_created == $page_date)
			{
				$tpl->i_title		= $this->_t('NewPageCreated');
				$tpl->i_alt			= 'new';
				$tpl->i_class		= 'ico-add-page ico-sm';
				$tpl->link			= $this->link('/' . Ut::text($page_tag), '', Ut::text($page_title), '', false, true);
				$tpl->cluster_link	= $get_cluster($page_tag);
			}
			// new revision
			else
			{
				$tpl->i_title		= $this->_t('NewRevisionAdded');
				$tpl->i_alt			= 'changed';
				$tpl->i_class		= 'ico-edit ico-sm';
				$tpl->link			= $this->link('/' . Ut::text($page_tag), '', Ut::text($page_title), '', false, true);
				$tpl->cluster_link	= $get_cluster($page_tag);
			}

			$tpl->leave();	// l_
		}
	}

	$tpl->leave();	// page_
}
