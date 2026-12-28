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
	Displays a list of pages you have changed, with sorting options.

Usage:
	{{mychanges}}

Options:
	[max=Number]
	[byname=1]
EOD;

// set defaults
$byname		??= 0;
$help		??= 0;
$max		??= null;
$profile	??= []; // user action
$title		??= 0;

if ($help)
{
	$tpl->help	= $this->help($info, 'mychanges');
	return;
}

$title			= Ut::integer($title);
$max			= $max !== null ? Ut::integer($max) : null;
$profile		= ($profile? ['profile' => $profile] : []);
$profile_mode	= Ut::html(@$_GET['mode']);
$mod_selector	= 's';

$by = function ($by) use ($profile, $mod_selector)
{
	// TODO: mode is optional $_GET['mode']

	return $profile + ['mode' => 'mychanges', $mod_selector => $by, '#' => 'list'];
};

if ($user_id = $this->get_user_id())
{
	$tpl->enter('u_');

	$tabs	= [
				''			=> 'OrderChange',
				'byname'	=> 'OrderABC',
			];
	$mode	= Ut::text($_GET[$mod_selector] ?? '');

	if (!array_key_exists($mode, $tabs))
	{
		$mode = '';
	}

	// print navigation
	$tpl->tabs	= $this->tab_menu($tabs, $mode, '', $profile + ['mode' => $profile_mode, '#' => 'list'], $mod_selector);

	$prefix		= $this->prefix;

	$selector =
		"FROM {$prefix}page " .
		'WHERE user_id = ' . (int) $user_id . ' ' .
			'AND deleted <> 1 ' .
			'AND comment_on_id = 0 ';

	$count	= $this->db->load_single(
		'SELECT COUNT(page_id) AS n ' .
		$selector, true) ?? [];

	if ($mode == 'byname' || $byname)
	{
		$pagination = $this->pagination(Ut::integer($count['n']), $max, 'p', $by('byname'));

		if ($pages = $this->db->load_all(
			'SELECT page_id, owner_id, user_id, tag, title, modified, page_lang ' .
			$selector .
			'ORDER BY tag COLLATE ' . $this->db->collate() . ' ASC, modified DESC ' .
			$pagination['limit'], true))
		{
			$tpl->pagination_text = $pagination['text'];

			$cur_char = '';

			$tpl->enter('page_');

			foreach ($pages as $page)
			{
				$this->cache_page($page, true);

				$first_char = mb_strtoupper(mb_substr(Ut::text($page['tag']), 0, 1));

				if (!preg_match('/' . Wacko::PATTERN['ALPHA'] . '/u', $first_char))
				{
					$first_char = '#';
				}

				if ($first_char !== $cur_char)
				{
					$tpl->char = $cur_char = $first_char;
				}

				$text = $page['tag'];

				// print entry
				$tpl->l_link	= $this->compose_link_to_page(Ut::nullable_text($page['tag']), '', Ut::text($text));
				$tpl->l_t_time	= $this->compose_link_to_page(Ut::nullable_text($page['tag']), 'revisions', $this->sql_time_format(Ut::text($page['modified'])), $this->_t('RevisionTip'));
			}

			$tpl->leave();
		}
		else
		{
			$tpl->nopages = true;
		}
	}
	else
	{
		$pagination = $this->pagination(Ut::integer($count['n']), $max, 'p', $by('date'));

		if ($pages = $this->db->load_all(
			'SELECT page_id, owner_id, user_id, tag, title, modified, edit_note, page_lang ' .
			$selector .
			'ORDER BY modified DESC, tag ASC ' .
			$pagination['limit'], true))
		{
			$tpl->pagination_text = $pagination['text'];

			$cur_day = '';

			$tpl->enter('page_');

			foreach ($pages as $page)
			{
				$this->cache_page($page, true);

				$day = '';
				$time = '';
				$this->sql2datetime(Ut::text($page['modified']), $day, $time);

				if ($day != $cur_day)
				{
					$tpl->day = $cur_day = $day;
				}

				$text = $page['tag'];

				// print entry
				$tpl->l_link	= $this->compose_link_to_page(Ut::nullable_text($page['tag']), '', Ut::text($text));
				$tpl->l_t_time	= $this->compose_link_to_page(Ut::nullable_text($page['tag']), 'revisions', $time, $this->_t('RevisionTip'));

				if ($page['edit_note'])
				{
					$tpl->l_e_note	= $page['edit_note'];
				}
			}

			$tpl->leave(); // page_
		}
		else
		{
			$tpl->nopages = true;
		}
	}

	$tpl->leave();
}
else
{
	$tpl->guest	= true;
}
