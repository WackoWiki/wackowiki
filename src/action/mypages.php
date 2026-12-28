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
	Displays a list of pages that belong to you, sortable by alphabet or modification date.

Usage:
	{{mypages}}

Options:
	[max=Number]
	[bychange=1]
	[bycreation=1]
EOD;

// set defaults
$bychange		??= 0;
$bycreation		??= 0;
$help			??= 0;
$max			??= null;
$profile		??= ''; // user action
$title			??= 0;

if ($help)
{
	$tpl->help	= $this->help($info, 'mypages');
	return;
}

$current_char	= '';
$title			= Ut::integer($title);
$max = $max !== null ? Ut::integer($max) : null;
$profile = is_string($profile) ? $profile : '';

$profile		= ($profile? ['profile' => $profile] : []);
$profile_mode	= Ut::html(@$_GET['mode']);
$mod_selector	= 's';

$by = function ($by) use ($profile, $mod_selector)
{
	// TODO: mode is optional $_GET['mode']

	return $profile + ['mode' => 'mypages', $mod_selector => $by, '#' => 'list'];
};

// navigation
$tabs	= [
			''				=> 'OrderABC',
			'bycreation'	=> 'OrderCreation',
			'bychange'		=> 'OrderChange',
		];
$mode	= Ut::text($_GET[$mod_selector] ?? '');

if (!array_key_exists($mode, $tabs))
{
	$mode = '';
}

if ($user_id = $this->get_user_id())
{
	$tpl->enter('u_');

	// print navigation
	$tpl->tabs	= $this->tab_menu($tabs, $mode, '', $profile + ['mode' => $profile_mode, '#' => 'list'], $mod_selector);

	$prefix		= $this->prefix;

	if ($mode == 'bycreation' || $bycreation)
	{
		$selector =
			"FROM {$prefix}page " .
			'WHERE owner_id = ' . (int) $user_id . ' ' .
				'AND deleted <> 1 ' .
				'AND comment_on_id = 0 ';

		$count	= $this->db->load_single(
			'SELECT COUNT(page_id) AS n ' .
			$selector, true) ?? [];

		$pagination = $this->pagination(Ut::integer($count['n']), $max, 'p', $by('bycreation'));

		if ($pages = $this->db->load_all(
			'SELECT page_id, owner_id, user_id, tag, title, created, page_lang ' .
			$selector .
			'ORDER BY created DESC, tag ASC ' .
			$pagination['limit'], true))
		{
			$tpl->pagination_text = $pagination['text'];

			$current_day = '';

			$tpl->enter('page_');

			foreach ($pages as $page)
			{
				$this->cache_page($page, true);

				$day = '';
				$time = '';
				$this->sql2datetime(Ut::text($page['created']), $day, $time);

				if ($day != $current_day)
				{
					$tpl->day = $current_day = $day;
				}

				$text = $page['tag'];

				// print entry
				$tpl->l_link	= $this->compose_link_to_page(Ut::nullable_text($page['tag']), '', Ut::text($text));
				$tpl->l_t_time	= $this->compose_link_to_page(Ut::nullable_text($page['tag']), 'revisions', $time, $this->_t('RevisionTip'));
			}

			$tpl->leave();
		}
		else
		{
			$tpl->nopages = true;
		}
	}
	else if ($mode == 'bychange' || $bychange)
	{
		$selector =
			"FROM {$prefix}page AS p " .
				"LEFT JOIN {$prefix}revision AS r " .
					'ON (p.page_id = r.page_id ' .
						'AND p.owner_id = ' . (int) $user_id . ') ' .
			'WHERE p.comment_on_id = 0 ' .
			'AND p.deleted <> 1 ' .
			'AND r.comment_on_id = 0 ';

		$count	= $this->db->load_single(
			'SELECT COUNT( DISTINCT p.tag ) AS n ' .
			$selector, true) ?? [];

		$pagination = $this->pagination(Ut::integer($count['n']), $max, 'p', $by('bychange'));

		if ($pages = $this->db->load_all(
			'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.modified, p.page_lang ' .
			$selector .
			'GROUP BY p.tag, p.page_id, p.owner_id, p.user_id, p.title, p.modified, p.page_lang ' .
			'ORDER BY p.modified DESC, p.tag ASC ' .
			$pagination['limit'], true))
		{
			$tpl->pagination_text = $pagination['text'];

			$current_day = '';

			$tpl->enter('page_');

			foreach ($pages as $page)
			{
				$this->cache_page($page, true);

				$day = '';
				$time = '';
				$this->sql2datetime(Ut::text($page['modified']), $day, $time);

				if ($day != $current_day)
				{
					$tpl->day = $current_day = $day;
				}

				$text = $page['tag'];

				// print entry
				$tpl->l_link	= $this->compose_link_to_page(Ut::nullable_text($page['tag']), '', Ut::text($text));
				$tpl->l_t_time	= $this->compose_link_to_page(Ut::nullable_text($page['tag']), 'revisions', $time, $this->_t('RevisionTip'));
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
		$selector =
			"FROM {$prefix}page " .
			'WHERE owner_id = ' . (int) $user_id . ' ' .
				'AND deleted <> 1 ' .
				'AND comment_on_id = 0 ';

		$count	= $this->db->load_single(
			'SELECT COUNT(tag) AS n ' .
			$selector, true) ?? [];

		$pagination = $this->pagination(Ut::integer($count['n']), $max, 'p', $by(''));

		if ($pages = $this->db->load_all(
			'SELECT page_id, owner_id, user_id, tag, title, modified, page_lang ' .
			$selector .
			'ORDER BY tag COLLATE ' . $this->db->collate() . ' ASC ' .
			$pagination['limit'], true))
		{
			$tpl->pagination_text = $pagination['text'];

			$tpl->enter('page_');

			foreach ($pages as $page)
			{
				$this->cache_page($page, true);

				$first_char = mb_strtoupper(mb_substr(Ut::text($page['tag']), 0, 1));

				if (!preg_match('/' . Wacko::PATTERN['ALPHA'] . '/u', $first_char))
				{
					$first_char = '#';
				}

				if ($first_char != $current_char)
				{
					$tpl->char = $current_char = $first_char;
				}

				$text = $page['tag'];

				$tpl->l_link	= $this->compose_link_to_page(Ut::nullable_text($page['tag']), '', Ut::text($text));
			}

			$tpl->leave();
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
