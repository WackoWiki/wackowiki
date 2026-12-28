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
	Shows the number of hits for a page.

Usage:
	{{hits}}

Options:
	[page="PageName"]
EOD;

// set defaults
$help		??= 0;
$page		??= '';

if ($help)
{
	echo $this->help($info, 'hits');
	return;
}

$result		= 0;
$page = is_string($page) ? $page : '';

if ($page)
{
	$tag = $this->unwrap_link($page);

	$rs = $this->db->load_single(
		'SELECT hits ' .
		'FROM ' . $this->prefix . 'page ' .
		'WHERE tag = ' . $this->db->q($tag) . ' ' .
		'LIMIT 1');

	if (isset($rs['hits']))
	{
		$result = $rs['hits'];
	}
}
else
{
	$result = $this->page['hits'] ?? 0;
}

if (is_string($result) && is_numeric($result))
{
	$result = (int) $result;
}
elseif (!is_int($result) && !is_float($result))
{
	$result = 0;
}

echo $this->number_format($result);
