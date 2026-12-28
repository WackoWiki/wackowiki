<?php
/*
 Neighborhood tree for the sticky left rail (parent, siblings, children).

 Usage:
 {{stickytree}}
 {{stickytree parent=1 siblings=1 children=1 title=1 system=0}}
 */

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
	Neighborhood page tree for the sticky left rail (parent, siblings, children).
	
Usage:
	{{stickytree}}
	
Options:
	[parent=0|1]
	[siblings=0|1]
	[children=0|1]
	[ancestors=0|1]
	[title=0|1]
	[system=0|1]
	[sort="asc|desc"]
EOD;

// set defaults
$ancestors	??= 0;
$children	??= 1;
$help		??= 0;
$parent		??= 1;
$siblings	??= 1;
$sort		??= 'asc';
$system		??= 0;
$title		??= 1;

// the rail of the tree of the pages
$tpl->heading	= $this->_t('Cluster') ?: 'Nearby';

// A rail without an entry is not shown: the style of the theme hides it.
// The variable is set once: the template draws the rail once.
$empty = ' is-empty';

if ($help)
{
	$tpl->help = $this->help($info, 'stickytree');
	$tpl->empty = $empty;
	return;
}

if (!$this->page || !empty($this->page['comment_on_id']) || $this->method !== 'show')
{
	$tpl->empty = $empty;
	return;
}

$sort_sql		= ($sort === 'desc') ? 'DESC' : 'ASC';
$current_id		= Ut::integer($this->page['page_id']);
$current_tag	= $this->page['tag'];
$parent_id		= Ut::integer(($this->page['parent_id'] ?? 0));
$exclude_system	= !$system;
$system_uid		= (int) $this->db->system_user_id;

$load_by_parent = function (int $pid) use ($exclude_system, $system_uid, $sort_sql)
{
	return $this->db->load_all(
		'SELECT p.page_id, p.tag, p.title, p.parent_id, p.page_lang ' .
		'FROM ' . $this->prefix . 'page p ' .
		'WHERE p.parent_id = ' . (int) $pid . ' ' .
		'AND p.comment_on_id = 0 ' .
		'AND p.deleted <> 1 ' .
		($exclude_system
			? 'AND p.owner_id <> ' . $system_uid . ' '
			: '') .
		'ORDER BY p.tag COLLATE ' . $this->db->collate() . ' ' . $sort_sql,
		true
	) ?: [];
};

$label = function (array $page) use ($title)
{
	if ($title && !Ut::is_empty($page['title'] ?? null))
	{
		return $page['title'];
	}

	$pos = mb_strrpos(Ut::text($page['tag']), '/');

	return ($pos === false) ? $page['tag'] : mb_substr(Ut::text($page['tag']), $pos + 1);
};

$prepare = function (array $pages)
{
	if (!$pages)
	{
		return [];
	}

	$ids = [];

	foreach ($pages as $p)
	{
		$page_row = [];

		foreach (Ut::array($p) as $key => $value)
		{
			$page_row[Ut::text($key)] = $value;
		}

		$page_id = Ut::integer($page_row['page_id'] ?? 0);
		$ids[] = $page_id;
		$this->page_id_cache[Ut::text($page_row['tag'] ?? '')] = $page_id;
		$this->cache_page($page_row, true);
	}

	$this->preload_acl($ids, ['read']);

	$out = [];

	foreach ($pages as $p)
	{
		$page_row = [];

		foreach (Ut::array($p) as $key => $value)
		{
			$page_row[Ut::text($key)] = $value;
		}

		if ($this->db->hide_locked && !$this->has_access('read', Ut::integer($page_row['page_id'] ?? 0)))
		{
			continue;
		}

		$out[] = $page_row;
	}

	return $out;
};

// ---- data ----
// Load the parent first: it is used to detect (and suppress) the duplicate
// entry that would otherwise appear at the end of the ancestor list.
$parent_row = null;

if ($parent && $parent_id)
{
	if ($row = $this->load_page('', $parent_id, null, LOAD_META))
	{
		$prepared	= $prepare([$row]);
		$parent_row	= $prepared[0] ?? null;
	}
}

$ancestor_rows = [];

if ($ancestors && $parent_id)
{
	$tag = $current_tag;

	while (($pos = mb_strrpos(Ut::text($tag), '/')) !== false)
	{
		$tag = mb_substr(Ut::text($tag), 0, $pos);

		if ($tag === '')
		{
			break;
		}

		if ($page = $this->load_page($tag, 0, null, LOAD_META))
		{
			// The direct parent is already shown in the parent section - do not repeat it.
			if ($parent_row && Ut::integer($page['page_id']) === Ut::integer($parent_row['page_id']))
			{
				continue;
			}

			$ancestor_rows[] = $page;
		}
	}

	$ancestor_rows = $prepare(array_reverse($ancestor_rows));
}

$sibling_rows	= $siblings ? $prepare($load_by_parent($parent_id)) : [];
$child_rows		= $children ? $prepare($load_by_parent($current_id)) : [];

if (!$ancestor_rows && !$parent_row && !$sibling_rows && !$child_rows)
{
	$tpl->empty = $empty;
	return;
}

// ---- template assignment ----
// Paths must match names declared in stickytree.tpl.
// enter()/leave() only prefix $tpl->__set names (TemplatestUser::enter).
// Repeating a variable on the same pattern auto-commits the previous item.

// the tree has entries: the rail is shown
$tpl->empty = '';

foreach ($ancestor_rows as $row)
{
	$tpl->a_href	= $this->href('', Ut::nullable_text($row['tag']));
	$tpl->a_text	= $label($row);
	$tpl->a_tag		= $row['tag'];
}

if ($parent_row)
{
	$tpl->p_href	= $this->href('', Ut::nullable_text($parent_row['tag']));
	$tpl->p_text	= $label($parent_row);
	$tpl->p_tag		= $parent_row['tag'];
}

if ($sibling_rows)
{
	foreach ($sibling_rows as $row)
	{
		if (Ut::integer($row['page_id']) === $current_id)
		{
			$tpl->s_class		= ' is-current';
			$tpl->s_cur_text	= $label($row);
			$tpl->s_cur_tag		= $row['tag'];

			foreach ($child_rows as $child)
			{
				$tpl->s_c_href	= $this->href('', Ut::nullable_text($child['tag']));
				$tpl->s_c_text	= $label($child);
				$tpl->s_c_tag	= $child['tag'];
			}
		}
		else
		{
			$tpl->s_class		= '';
			$tpl->s_link_href	= $this->href('', Ut::nullable_text($row['tag']));
			$tpl->s_link_text	= $label($row);
			$tpl->s_link_tag	= $row['tag'];
		}
	}
}
else
{
	foreach ($child_rows as $child)
	{
		$tpl->co_href	= $this->href('', Ut::nullable_text($child['tag']));
		$tpl->co_text	= $label($child);
		$tpl->co_tag	= $child['tag'];
	}
}
