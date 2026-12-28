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
	List of all pages under the "observation" of this user.

Usage:
	{{mywatches}}
EOD;

// set defaults
$help		??= 0;

if ($help)
{
	$tpl->help	= $this->help($info, 'mywatches');
	return;
}

if ($user_id = $this->get_user_id())
{
	// set defaults
	$current_char	??= '';
	$max			??= null;
	$profile		??= ''; // user action
	$title			??= 0;

	$current_char = is_string($current_char) ? $current_char : '';
	$max = $max !== null
		? (is_int($max) ? $max : (is_numeric($max) ? (int) $max : null))
		: null;
	$profile = is_string($profile) ? $profile : '';
	$title = is_int($title) ? $title : (is_numeric($title) ? (int) $title : 0);

	$profile		= ($profile? ['profile' => $profile] : []);
	$profile_mode	= Ut::html(@$_GET['mode']);
	$mode_selector	= 's';
	$requested_mode	= $_GET[$mode_selector] ?? '';
	$mode			= is_string($requested_mode) ? $requested_mode : '';
	$requested_page	= $_GET['p'] ?? null;
	$requested_page = is_int($requested_page)
		? $requested_page
		: (is_string($requested_page) && is_numeric($requested_page) ? (int) $requested_page : 0);
	$p				= isset($_GET['p']) ? ['p' => $requested_page] : [];
	$prefix			= $this->prefix;

	// navigation
	$tabs	= [
				''			=> 'ViewWatchedPages',
				'unwatched'	=> 'ViewUnwatchedPages',
			];

	if (!array_key_exists($mode, $tabs))
	{
		$mode = '';
	}

	$unwatch = $_GET['unwatch'] ?? null;
	$unwatch = is_int($unwatch)
		? $unwatch
		: (is_string($unwatch) && is_numeric($unwatch) ? (int) $unwatch : 0);
	$setwatch = $_GET['setwatch'] ?? null;
	$setwatch = is_int($setwatch)
		? $setwatch
		: (is_string($setwatch) && is_numeric($setwatch) ? (int) $setwatch : 0);

	if ($unwatch)
	{
		$this->clear_watch($user_id, $unwatch);
	}
	else if ($setwatch)
	{
		$this->set_watch($user_id, $setwatch);
	}

	if ($mode == 'unwatched')
	{
		$info			= $this->_t('UnwatchedPages');
		$none			= $this->_t('NoUnwatchedPages');

		$action_mode	= 'setwatch';
		$tab_mode		= [$mode_selector => 'unwatched'];

		$icon_text		= $this->_t('SetWatch');
		$icon_class		= 'watch-on';

		$selector =
			"FROM {$prefix}page AS p " .
				"LEFT JOIN {$prefix}watch AS w " .
					'ON (p.page_id = w.page_id ' .
						'AND w.user_id = ' . (int) $user_id . ') ' .
			'WHERE p.comment_on_id = 0 ' .
				'AND p.deleted <> 1 ' .
				'AND p.owner_id <> ' . (int) $this->db->system_user_id . ' ' .
				'AND w.user_id IS NULL ';

		$sql_count	=
			'SELECT COUNT(p.page_id) AS n ' .
			$selector;

		$sql =
			'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.title ' .
			$selector .
			'ORDER BY p.tag ASC ';
	}
	else
	{
		$info			= $this->_t('WatchedPages');
		$none			= $this->_t('NoWatchedPages');

		$action_mode	= 'unwatch';
		$tab_mode		= [];

		$icon_text		= $this->_t('RemoveWatch');
		$icon_class		= 'watch-off';

		$selector =
			'WHERE w.user_id = ' . (int) $user_id . ' ';

		// The watches of the pages that are gone for good are removed by the
		// core. A watch that lives on without its page would show a page
		// without a name, so the list joins the pages themselves.
		$sql_count	=
			'SELECT COUNT( DISTINCT w.page_id ) as n ' .
			"FROM {$prefix}watch AS w " .
				"INNER JOIN {$prefix}page AS p " .
					'ON (p.page_id = w.page_id) ' .
			$selector;

		$sql =
			'SELECT MAX(w.page_id) AS page_id, p.owner_id, p.user_id, p.tag, p.title ' .
			"FROM {$prefix}watch AS w " .
				"INNER JOIN {$prefix}page AS p " .
					'ON (p.page_id = w.page_id) ' .
			$selector .
			'GROUP BY p.tag, p.user_id, p.owner_id, p.title, p.page_id ';
	}

	// print tabs
	$tpl->tabs	= $this->tab_menu($tabs, $mode, '', $profile + ['mode' => $profile_mode, '#' => 'list'], $mode_selector);
	$tpl->title	=  $info;

	$count		= $this->db->load_single($sql_count, true) ?? [];
	$total = $count['n'] ?? 0;
	$total = is_int($total)
		? $total
		: (is_string($total) && is_numeric($total) ? (int) $total : 0);
	$pagination	= $this->pagination($total, $max, 'p', $profile + $tab_mode + ['mode' => 'mywatches', '#' => 'list']);
	$pages		= $this->db->load_all($sql . $pagination['limit']);

	$tpl->w_pagination_text = $pagination['text'];

	if (!empty($pages))
	{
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

		$char_changed		= 0;
		$char_show_again	= 0;
		$char_display		= '';
		$n				= 1;
		$skip			= 0;
		$break			= 1;

		$r_count		= count($pages);
		$total			= ceil($r_count / 3);

		$tpl->enter('w_page_');

		foreach ($pages as $page)
		{
			$page_id_value = $page['page_id'] ?? 0;
			$page_id = is_int($page_id_value)
				? $page_id_value
				: (is_string($page_id_value) && is_numeric($page_id_value) ? (int) $page_id_value : 0);
			$page_tag = is_string($page['tag'] ?? null) ? $page['tag'] : '';
			$page_title = is_string($page['title'] ?? null) ? $page['title'] : '';

			if (!$this->db->hide_locked || $this->has_access('read', $page_id))
			{
				$first_char = mb_strtoupper(mb_substr($page_tag, 0, 1));

				if (!preg_match('/' . Wacko::PATTERN['ALPHA'] . '/u', $first_char))
				{
					$first_char = '#';
				}

				if ($first_char != $current_char)
				{
					if (!$break)
					{
						$tpl->e = true;
					}

					$tpl->ch = $current_char = $first_char;

					$break				= 0;
					$char_show_again	= 0;
					$char_changed		= 1;
				}
				else if ($char_show_again)
				{
					$tpl->ch = $first_char; # . '+';

					$break				= 0;
					$char_show_again	= 0;
					$skip				= 0;
				}

				$text	= $page_tag;
				$title	= $page_title;

				$tpl->l_class	= $icon_class;
				$tpl->l_title	= $icon_text;
				$tpl->l_href	= $this->href('', '', $profile + $p + $tab_mode + ['mode' => 'mywatches', $action_mode => $page_id, '#' => 'list']);
				$tpl->l_link	= $this->compose_link_to_page($page_tag, '', $text, $title);
			}

			if ($n < $r_count)
			{
				// modulus operator: every n loop add a break
				if ($n % $total == 0)
				{
					$tpl->l_m = true;

					if ($char_changed)
					{
						$skip			= 1;
					}
					else
					{
						$skip			= 0;
					}

					$break				= 1;
					$char_show_again	= 1;
					$char_changed		= 0;
				}
			}

			$n++;
		}

		$tpl->e = true;

		$tpl->leave();
	}
	else
	{
		$tpl->none_text = $none;
	}
}
else
{
	$tpl->denied = true;
}
