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
	Loads a random page.

Usage:
	{{randompage}}

Options:
	[page="PageName"]
		page name to start from in the page hierarchy
	[test]
		show, don't redirect
EOD;

// set defaults
$help	??= 0;
$page	??= '';

if ($help)
{
	echo $this->help($info, 'randompage');
	return;
}

// do not cache random page
$this->http->no_cache(false);

// action args:
$page = is_string($page) ? $page : '';
$tag	= $this->unwrap_link($page);
$user	= $this->get_user();
$current_page_id = $this->page['page_id'] ?? 0;
$current_page_id = is_int($current_page_id)
	? $current_page_id
	: (is_string($current_page_id) && is_numeric($current_page_id) ? (int) $current_page_id : 0);

$query =
	'FROM ' . $this->prefix . 'page p, ' . $this->prefix . 'acl a ' .
	'WHERE p.owner_id <> ' . (int) $this->db->system_user_id . ' ' .
		($tag
			? 'AND p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
			: ''
		) .
		'AND p.comment_on_id = 0 ' .
		'AND p.page_id <> ' . $current_page_id . ' ' .
		"AND a.privilege = 'read' " .
		'AND ' .
		($user
			? "(a.list = '*' OR a.list = '$') "
			: "a.list = '*' "
		) .
		'AND p.page_id = a.page_id ';

$result = null;
$count = $this->db->load_single(
	'SELECT COUNT(p.tag) AS n ' .
	$query, true) ?? [];
$total = $count['n'] ?? 0;
$total = is_int($total)
	? $total
	: (is_string($total) && is_numeric($total) ? (int) $total : 0);

if ($total > 0)
{
	$result = $this->db->load_single(
		'SELECT p.tag ' .
		$query .
		'LIMIT 1 OFFSET ' . Ut::rand(0, $total - 1)
		, true) ?? [];
}

if (empty($result))
{
	$result = ['tag' => $this->db->root_page];
}

$result_tag_value = $result['tag'] ?? null;
$result_tag = is_string($result_tag_value) ? $result_tag_value : $this->db->root_page;

if (isset($test) || $this->get_user_setting('dont_redirect') || @$_POST['redirect'] == 'no')
{
	echo $this->compose_link_to_page($result_tag);
}
else
{
	$this->http->redirect($this->href('', $result_tag));
}
