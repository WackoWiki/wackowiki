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
	Outputs a list of pages that link to this one.

Usage:
	{{backlinks}}

Options:
	[page="PageName"]
	[max=Number]
	[nomark=1]
	[title=0]
EOD;

// set defaults
$help		??= 0;
$max		??= null;
$nomark		??= 0;
$page		??= '';
$params		??= null;	// for $_GET parameters to be passed with the page link
$title		??= '';

if ($help)
{
	$tpl->help	= $this->help($info, 'backlinks');
	return;
}

$page = is_string($page) ? $page : '';
$tag = $page ? $this->unwrap_link($page) : $this->tag;

if (!$nomark)
{
	$tpl->mark		= true;
	$tpl->emark		= true;
}

// The size of the list is the size of the wiki when the visitor does not ask
// for a size of his own.
$max = $max !== null
	? (is_int($max) ? $max : (is_numeric($max) ? (int) $max : null))
	: null;

$linked	= $this->load_pages_linking($tag, '', $max);

if ($linked)
{
	[$pages, $pagination] = $linked;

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

	$anchor = 'a-' . $this->get_page_id($tag);

	// display navigation
	$offset = is_int($pagination['offset'] ?? null) ? $pagination['offset'] : 0;

	$tpl->pagination_text	= $pagination['text'];
	$tpl->offset			= $offset + 1;

	foreach ($pages as $page)
	{
		$page_id_value = $page['page_id'] ?? 0;
		$page_id = is_int($page_id_value)
			? $page_id_value
			: (is_string($page_id_value) && is_numeric($page_id_value) ? (int) $page_id_value : 0);
		$page_tag = is_string($page['tag'] ?? null) ? $page['tag'] : '';
		$page_title = is_string($page['title'] ?? null) ? $page['title'] : '';

		if ($page_tag)
		{
			if (!$this->db->hide_locked || $this->has_access('read', $page_id))
			{
				if ($title)
				{
					$link = $this->link('/' . $page_tag . '#' . $anchor, '', $page_title);
				}
				else
				{
					$link = $this->link('/' . $page_tag . '#' . $anchor, '', $page_tag, $page_title);
				}

				if (mb_strpos($link, 'span class="missingpage"') === false)
				{
					$tpl->l_link = $link;
				}
			}
		}
	}
}
else
{
	$tpl->nobacklinks = true;
}
