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

// {{filelinks [page="PageName"] [max=Number] [nomark=1] [title=0]}}

$info = <<<EOD
Description:
	Outputs a list of files that this page links to.

Usage:
	{{filelinks}}

Options:
	[page="PageName"]
	[max=Number]
	[nomark=1]
	[title=0]
EOD;

// set defaults
$file_id	??= null;
$help		??= 0;
$max		??= null;
$nomark		??= 0;
$params		??= null;	// for $_GET parameters to be passed with the page link
$title		??= '';

if ($help)
{
	$tpl->help	= $this->help($info, 'filelinks');
	return;
}

if ($file_id)
{
	if (!$nomark)
	{
		$tpl->mark		= true;
		$tpl->emark		= true;
	}

	$max = $max !== null ? Ut::integer($max) : null;
	$link_params = [];

	if (is_string($params))
	{
		$link_params = $params;
	}
	elseif (is_array($params))
	{
		foreach ($params as $key => $value)
		{
			if (is_string($key))
			{
				$link_params[$key] = $value;
			}
		}
	}

	$linked	= $this->load_file_links(Ut::integer($file_id), null, $max, $link_params);

	if ($linked)
	{
		[$pages, $pagination] = $linked;

		$page_ids = [];

		foreach ($pages as $page)
		{
			$page_id = Ut::integer($page['page_id']);

			$page_ids[] = $page_id;

			$this->page_id_cache[Ut::text($page['tag'])] = $page_id;
			$this->cache_page($page, true);
		}

		// cache acls
		$this->preload_acl($page_ids);

		$anchor = 'a-' . Ut::text($file_id);

		// display navigation
		$tpl->pagination_text	= $pagination['text'];
		$tpl->offset			= Ut::integer($pagination['offset']) + 1;

		foreach ($pages as $page)
		{
			if ($page['tag'])
			{
				if ($this->db->hide_locked)
				{
					$access = $this->has_access('read', Ut::integer($page['page_id']));
				}
				else
				{
					$access = true;
				}

				if ($access)
				{
					if ($title == 1)
					{
						$link = $this->link('/' . Ut::text($page['tag']) . '#' . Ut::text($anchor), '', Ut::text($page['title']));
					}
					else
					{
						$link = $this->link('/' . Ut::text($page['tag']) . '#' . Ut::text($anchor), '', Ut::text($page['tag']), Ut::text($page['title']));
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
}

