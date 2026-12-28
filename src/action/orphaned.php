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

$info = <<<EOD
Description:
	Outputs a list of lost pages (those pages that do not have any links to them) for some cluster.

	By default it is equal to the current page. To display it for all namespaces, use root page="/".

Usage:
	{{orphaned}}

Options:
	[page="Cluster"]
	[max=Number]
EOD;

$load_orphaned_pages = function (string $tag, ?int $limit, bool $deleted = false)
{
	$pagination	= $this->pagination(0, $limit);
	$orphaned	= [];
	$pref		= $this->prefix;

	$selector =
		'FROM ' . $pref . 'page p ' .
			'LEFT JOIN ' . $pref . 'page_link l ON ' .
			'(l.to_tag = p.tag) ' .
		'WHERE ' .
			($tag
				? 'p.tag LIKE ' . $this->db->q($tag . '/%') . ' AND '
				: '') .
			'l.to_page_id IS NULL ' .
			($deleted
				? ''
				: 'AND p.deleted <> 1 ') .
			'AND p.comment_on_id = 0 ';

	// count pages
	if ($count = $this->db->load_single(
		'SELECT DISTINCT COUNT(page_id) AS n ' .
		$selector
		, true))
	{
		$total = $count['n'] ?? 0;
		$total = is_int($total)
			? $total
			: (is_string($total) && is_numeric($total) ? (int) $total : 0);
		$pagination = $this->pagination($total, $limit);

		$orphaned = $this->db->load_all(
			'SELECT DISTINCT page_id, owner_id, tag, title ' .
			$selector .
			'ORDER BY tag COLLATE ' . $this->db->collate() . ' ' .
			$pagination['limit']);
	}

	return [$orphaned, $pagination];
};

// set defaults
$help	??= 0;
$max	??= null;
$page	??= '';

if ($help)
{
	$tpl->help	= $this->help($info, 'orphaned');
	return;
}

$page = is_string($page) ? $page : '';
$max = $max !== null
	? (is_int($max) ? $max : (is_numeric($max) ? (int) $max : null))
	: null;
$tag	= $page ? $this->unwrap_link($page) : $this->tag;

$user	= $this->get_user();

[$pages, $pagination] = $load_orphaned_pages($tag, $max);

if ($pages)
{
	$page_ids = [];

	foreach ($pages as $page)
	{
		$page_id_value = $page['page_id'] ?? 0;
		$page_id = is_int($page_id_value)
			? $page_id_value
			: (is_string($page_id_value) && is_numeric($page_id_value) ? (int) $page_id_value : 0);
		$page_tag = is_string($page['tag'] ?? null) ? $page['tag'] : '';

		$page_ids[] = $page_id;

		$this->page_id_cache[$page_tag] = $page_id;
		$this->cache_page($page, true);
	}

	// cache acls
	$this->preload_acl($page_ids);

	$tpl->pagination_text	= $pagination['text'];
	$tpl->offset			= ($pagination['offset'] + 1);

	foreach ($pages as $page)
	{
		$page_id_value = $page['page_id'] ?? 0;
		$page_id = is_int($page_id_value)
			? $page_id_value
			: (is_string($page_id_value) && is_numeric($page_id_value) ? (int) $page_id_value : 0);
		$page_tag = is_string($page['tag'] ?? null) ? $page['tag'] : '';

		if (!$this->db->hide_locked || $this->has_access('read', $page_id))
		{
			$tpl->l_link = $this->link('/' . $page_tag, '', '', '', false);
		}
	}
}
else
{
	$tpl->none = true;
}
