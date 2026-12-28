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
	Outputs a list of users watching this page.

Usage:
	{{watchers}}

Options:
	[page="PageName"]
	[nomark=1]
EOD;

// set defaults
$help		??= 0;
$nomark		??= false;
$page		??= '';

if ($help)
{
	$tpl->help	= $this->help($info, 'watchers');
	return;
}

$page = is_string($page) ? $page : '';

if ($page)
{
	$tag		= $this->unwrap_link($page);
	$page_id	= $this->get_page_id($tag);
}
else
{
	$tag		= $this->tag;
	$page_id_value = $this->page['page_id'] ?? 0;
	$page_id = is_int($page_id_value)
		? $page_id_value
		: (is_string($page_id_value) && is_numeric($page_id_value) ? (int) $page_id_value : 0);
}

if ($this->is_owner($page_id) || $this->is_admin())
{
	$watchers = $this->db->load_all(
		'SELECT u.user_name ' .
		'FROM ' . $this->prefix . 'watch w ' .
			'LEFT JOIN ' . $this->prefix . 'user u ON (w.user_id = u.user_id) ' .
		'WHERE w.page_id = ' . (int) $page_id . ' ' .
		'ORDER BY u.user_name ASC');

	if (!$nomark)
	{
		$tpl->mark			= true;
		$tpl->mark_title	= Ut::perc_replace($this->_t('Watchers'), $this->link('/' . $tag, '', $tag));
		$tpl->emark			= true;
	}

	if ($watchers)
	{
		foreach ($watchers as $watcher)
		{
			$user_name = is_string($watcher['user_name'] ?? null) ? $watcher['user_name'] : '';
			$tpl->l_link = $this->user_link($user_name, true, false);
		}
	}
	else
	{
		$tpl->none = Ut::perc_replace($this->_t('NoWatchers'), $this->link('/' . $tag, '', $tag));
	}
}
else
{
	// The message names the page itself, it has no placeholder for the link.
	$tpl->denied = $this->_t('NotOwnerToViewWatchers');
}
