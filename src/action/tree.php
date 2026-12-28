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
	Builds the page tree starting from the current or specified page.

	Use [page="/"] to get the entire root.

Usage:
	{{tree}}

Options:
	[page="PageName"]
	[depth=3]
	[title=1]
	[nomark=0]
	[legend=""]
	[sort="asc|desc"]
	[system=0|1]
		1 - excludes system pages
	[lang="ru"]
		show pages only in specified language
	[select_mode=0]
		show checkboxes for page selection
EOD;

// constants
$limit	= 500;

// set defaults
$depth		??= '';
$help		??= 0;
$lang		??= '';
$legend		??= '';
$nomark		??= 0;
$page		??= '/' . $this->tag;
$sort		??= '';
$system		??= 0;
$title		??= 1;
$select_mode	??= 0;   // option for forms

$depth		= Ut::integer($depth);
$lang		= Ut::text($lang);
$legend		= Ut::text($legend);
$nomark		= Ut::flag($nomark);
$page		= Ut::text($page);
$sort		= Ut::text($sort);
$system		= Ut::flag($system);
$title		= Ut::integer($title);
$select_mode	= Ut::flag($select_mode);

if ($help)
{
	echo $this->help($info, 'tree');
	return;
}

$system
	? $user_id		= $this->db->system_user_id
	: $user_id		= null;

if ($lang && !$this->known_language(Ut::nullable_text($lang)))
{
	$lang = '';
	#$this->set_message($this->_t('FilterLangNotAvailable'));
}

if ($page == '/')		$page	= '';
$tag	= $this->unwrap_link(Ut::text($page));
$root	= $tag . '/';

/*
  TODO:
  - set default depth level via config
  - show missing sublevels
  - add paging
*/
if (!$depth || $depth < 1)
{
	$depth	= 1;
}
else
{
	$depth	= Ut::integer($depth);
}

// collect pages
if ($pages = $this->db->load_all(
	'SELECT page_id, tag, title, page_lang ' .
	'FROM ' . $this->prefix . 'page ' .
	'WHERE comment_on_id = 0 ' .
		($tag
			? 'AND tag LIKE ' . $this->db->q($tag . '/%') . ' '
			: '') .
		($user_id
			? 'AND owner_id <> ' . (int) $user_id . ' '
			: '') .
		($lang
			? 'AND page_lang = ' . $this->db->q(Ut::nullable_text($lang)) . ' '
			: '') .
		'AND deleted <> 1 ' .
	'ORDER BY tag COLLATE ' . $this->db->collate() . ' ' .
		($sort == 'desc'
			? 'DESC'
			: ''), true))
{
	$page_ids = [];

	// pick all subpages up to the desired depth level
	if ($depth > 0)
	{
		// The root of the wiki is a virtual root: the pages of the wiki
		// are the first level of the tree. The root of a cluster is a
		// page of the wiki: the pages below it are the first level of
		// the tree.
		$max_level = mb_substr_count($root, '/') + $depth - ($tag ? 0 : 1);
		reset($pages);
		$_pages = [];

		do
		{
			$k = key($pages);

			if (mb_substr_count(Ut::text($pages[$k]['tag']), '/') < $max_level)
			{
				$_pages[]	= $pages[$k];
				$page_ids[]	= Ut::integer($pages[$k]['page_id']);
			}
		}

		while (false !== next($pages));

		$pages = $_pages;
		unset($_pages);
	}

	// check results for given $depth
	if (!empty($pages))
	{
		// cache links
		if ($links = $this->db->load_all(
			"SELECT {$this->page_meta} " .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE page_id IN (' . $this->ids_string($page_ids) . ')', true))
		{
			foreach ($links as $link)
			{
				$this->page_id_cache[Ut::text($link['tag'])] = Ut::integer($link['page_id']);
				$this->cache_page($link, true);
			}
		}

		// cache acls
		$this->preload_acl($page_ids);

		// header
		if (!$nomark)
		{
			if ($tag)
			{
				if ($legend)
				{
					$legend = $this->format(Ut::text($legend));
				}
				else
				{
					$legend = Ut::perc_replace($this->_t('TreeClusterTitle'), $this->link('/' . $root, '', $tag)) . ':';
				}
			}
			else
			{
				$legend =  $this->_t('TreeSiteTitle');
			}

			echo '<nav class="layout-box"><p><span>' . $legend . "</span></p>\n";
		}

		// tree
		if (count($pages) > $limit)
		{
			echo '<em>' . $this->_t('TreeTooBig') . '</em><br>';
		}
		else
		{
			// begin list
			echo '<ul class="tree">' . "\n";

			$i	= 0;
			$ul	= 0;
			$prev_level = 0;

			foreach ($pages as $page)
			{
				// check read privilege and current page tag
				if ($page['tag'] == $tag
					|| ($this->db->hide_locked && !$this->has_access('read', Ut::integer($page['page_id']))))
				{
					continue;
				}

				// check page level
				$cur_level	= mb_substr_count(Ut::text($page['tag']), '/');

				// indents (sublevels)
				if ($i > 0)
				{
					// levels difference
					$diff = $cur_level - $prev_level;

					if ($diff > 0)
					{
						while ($diff > 0)
						{
							echo "\n<ul>\n";	// open nested list
							$diff--;
							$ul++;
						}
					}
					else if ($diff < 0)
					{
						while ($diff < 0)
						{
							echo "\n</ul>\n</li>\n";	// close nested list
							$diff++;
							$ul--;
						}
					}
					else
					{
						echo "</li>\n";
					}
				}

				// begin element
				echo '<li>';

				// Checkbox support for page selection
				if ($select_mode)
				{
					$checkbox_id = 'sub_' . md5(Ut::text($page['tag']));
					echo '<input type="checkbox" name="selected_subpages[]" id="' . $checkbox_id . '" value="' . htmlspecialchars(Ut::text($page['tag'])) . '"> ';
					echo '<label for="' . $checkbox_id . '">';
				}

				// displaying only the last word of tag OR title
				$position	= mb_strrpos(Ut::text($page['tag']), '/');
				$link_text	= ($title == 0)
					? ($position === false ? $page['tag'] : mb_substr(Ut::text($page['tag']), $position + 1))
					: $page['title'];

				if ($this->tag == $page['tag'])
				{
					// do not link the page to itself
					echo Ut::text($page['title'] ?? $page['tag']);
				}
				else
				{
					echo $this->link('/' . Ut::text($page['tag']), '', Ut::text($link_text), '', false, true, false);
				}

				if ($select_mode)
				{
					echo '</label>';
				}

				// recheck page level
				$prev_level	= mb_substr_count(Ut::text($page['tag']), '/');

				$i++;
			}

			// close all opened <ul> tags
			if ($ul > 0)
			{
				while ($ul > 0)
				{
					echo "</ul>\n</li>\n";
					$ul--;
				}
			}
			else
			{
				echo "</li>\n";
			}

			// end list
			echo "</ul>\n";
		}

		// footer
		if (!$nomark)
		{
			echo "</nav>\n";
		}
	}
	else
	{
		// no results in given level $depth
		$empty_tree = Ut::perc_replace($this->_t('TreeEmptyLevels'), $this->link('/' . $root, '', $tag));
		echo '<em>' . $empty_tree . '</em><br>';
	}
}
else
{
	if (!$nomark)
	{
		$empty_tree = Ut::perc_replace($this->_t('TreeEmpty'), $this->link('/' . $root, '', $tag));
		echo '<em>' . $empty_tree . '</em><br>';
	}
}
