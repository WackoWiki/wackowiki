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
	Displays a list of the most recent changes in any cluster.

Usage:
	{{changes}}

Options:
	[page="Cluster"]
	[date="YYYY-MM-DD"]
	[max=Number]
	[title=1]
	[noxml=1]
EOD;

// set defaults
$date			??= $_GET['date'] ?? '';
$help			??= 0;
$minor_edit		??= (bool) ($_GET['minor_edit'] ?? true);
$max			??= null;
$noxml			??= 0;
$page			??= '';
$title			??= 0;

if ($help)
{
	$tpl->help	= $this->help($info, 'changes');
	return;
}

$tag	= $this->unwrap_link($page);
$user	= $this->get_user();

// The size of the list is the size of the wiki when the visitor does not ask
// for a size of his own.
$max = $max !== null ? (int) $max : null;

if ($date && !$this->validate_date($date))
{
	$date = '';
}

// process 'mark read'
$this->mark_read($user);

[$pages, $pagination] = $this->load_changed($max, $tag, $date, $minor_edit);

if (!$pages)
{
	$tpl->nopages = true;
}

if ($user)
{
	$tpl->mark_href = $this->href('', '', ['markread' => 1]);
}

if (!$tag && !(int) $noxml)
{
	$tpl->xml_href = $this->get_xml_file('changes');
}

$tpl->pagination_text = $pagination['text'];

$curday = '';

$tpl->enter('page_');

foreach ($pages as $page)
{
	if (!$this->db->hide_locked || $this->has_access('read', $page['page_id']))
	{
		$this->sql2datetime($page['modified'], $day, $time);

		if ($day != $curday)
		{
			$tpl->day = $curday = $day;
		}

		$this->page_id_cache[$page['tag']] = $page['page_id'];

		// print entry
		$tpl->l_revisions =
			(!$this->hide_revisions
				? $this->compose_link_to_page($page['tag'], 'revisions', $time, $this->_t('RevisionTip')) . ' '
				: $time
			);
		$tpl->l_page =
			($title == 1
				? $this->link('/' . $page['tag'], '', $page['title'], '', false, true, false)
				: $this->link('/' . $page['tag'], '', $page['tag'], $page['title'], false, true, false)
			);

		$tpl->l_user = $this->user_link($page['user_name'], true, false);

		if (isset($user['last_mark']) && $user['last_mark']
			&& $page['user_name'] != $user['user_name']
			&& $page['modified'] > $user['last_mark'])
		{
			$tpl->l_viewed = ' class="viewed"';
		}

		// review
		if ($this->db->review && $this->is_reviewer() && !$page['reviewed'])
		{
			$tpl->l_review_href = $this->compose_link_to_page($page['tag'], 'revisions', $this->_t('Review'));
		}

		if ($page['edit_note'])
		{
			$tpl->l_edit_note = $page['edit_note'];
		}

		// page_size change
		# $size_delta = $page['page_size'] - $page['parent_size'];
		# $tpl->l_delta =  $this->delta_formatted($size_delta); // TODO: looks odd here
	}
}

$tpl->leave(); // page_