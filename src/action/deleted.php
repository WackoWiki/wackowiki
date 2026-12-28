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
	Displays a list of deleted pages and comments.

Usage:
	{{deleted}}

Options:
	[max=Number]
EOD;

// set defaults
$help	??= 0;
$max	??= null;

if ($help)
{
	$tpl->help	= $this->help($info, 'deleted');
	return;
}

if ($this->is_admin())
{
	if (!isset($max) || $max > 1000) $max = 1000;

	[$pages, $pagination] = $this->load_deleted_pages(Ut::integer($max), false);

	if ($pages)
	{
		$page_ids	= [];

		foreach ($pages as $page)
		{
			$page_id = Ut::integer($page['page_id']);

			$page_ids[]	= $page_id;
			$this->cache_page($page, true);
			$this->page_id_cache[Ut::text($page['tag'])] = $page_id;
		}

		$this->preload_acl($page_ids);

		$tpl->pagination_text = $pagination['text'];

		$curday = '';

		$tpl->enter('page_');

		foreach ($pages as $page)
		{
			if (!$this->db->hide_locked || $this->has_access('read', Ut::integer($page['page_id'])))
			{
				$day = '';
				$time = '';
				$this->sql2datetime(Ut::text($page['modified']), $day, $time);

				// day header
				if ($day != $curday)
				{
					$tpl->day = $curday = $day;
				}

				if ($page['edit_note'])
				{
					$tpl->l_n_text = $page['edit_note'];
				}

				// print entry
				$tpl->l_time = $page['comment_on_id'] ? $time : $this->compose_link_to_page(Ut::nullable_text($page['tag']), 'revisions', $time);
				$tpl->l_page = $this->compose_link_to_page(Ut::nullable_text($page['tag']), '', '');
				$tpl->l_user = $this->user_link(Ut::nullable_text($page['user_name']), true, false);
				$tpl->l_icon = true;
			}
		}

		$tpl->leave();
	}
	else
	{
		$tpl->nopages = true;
	}
}
