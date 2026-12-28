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
	Displays a list of the most recently commented pages.

Usage:
	{{commented}}

Options:
	[page="Cluster"]
	[max=Number]
	[title=1]
	[noxml=1]
EOD;

$load_commented = function (string $tag, ?int $limit, bool $deleted = false): array
{
	$comments	= [];
	$pagination	= $this->pagination(0, $limit);
	$prefix		= $this->prefix;

	// going around the limitations of GROUP BY when used along with ORDER BY
	// https://dev.mysql.com/doc/refman/8.0/en/example-maximum-column-group-row.html
	$page_ids = $this->db->load_all(
		'SELECT a.page_id ' .
		'FROM ' . $prefix . 'page a ' .
			'LEFT JOIN ' . $prefix . 'page a2 ON (a.comment_on_id = a2.comment_on_id AND a.created < a2.created) ' .
		($tag
			?	'INNER JOIN ' . $prefix . 'page b ON (a.comment_on_id = b.page_id) '
			:	'') .
		'WHERE ' .
		($tag
			?	'a2.page_id IS NULL AND b.tag LIKE ' . $this->db->q(Ut::text($tag) . '/%') . ' '
			:	'a2.page_id IS NULL AND a.comment_on_id <> 0 ') .
		($deleted
			? ''
			: 'AND a.deleted <> 1 ') .
		'ORDER BY a.created DESC'
		, true);

	if ($page_ids)
	{
		$ids = [];

		foreach ($page_ids as $row)
		{
			$ids[] = Ut::integer($row['page_id']);
		}

		$pagination = $this->pagination(count($ids), $limit);

		// load complete comments
		$comments = $this->db->load_all(
			'SELECT a.page_id, a.owner_id, a.user_id, a.tag, b.tag AS comment_on_tag, b.title AS page_title, b.page_lang, a.comment_on_id,
				a.tag AS comment_tag, a.title AS comment_title, a.page_lang AS comment_lang, b.owner_id AS page_owner_id,
				u.user_name AS comment_user_name, o.user_name AS comment_owner_name, a.created AS comment_time ' .
			'FROM ' . $prefix . 'page a ' .
				'INNER JOIN ' . $prefix . 'page b ON (a.comment_on_id = b.page_id) ' .
				'LEFT JOIN ' . $prefix . 'user u ON (a.user_id = u.user_id) ' .
				'LEFT JOIN ' . $prefix . 'user o ON (a.owner_id = o.user_id) ' .
			'WHERE a.page_id IN (' . $this->ids_string($ids) . ') ' .
			'ORDER BY comment_time DESC ' .
			$pagination['limit']);
	}

	return [$comments, $pagination];
};

// set defaults
$help	??= 0;
$max	??= null;
$noxml	??= 0;
$page	??= '';
$title	??= 0;

if ($help)
{
	$tpl->help	= $this->help($info, 'commented');
	return;
}

$tag	= $this->unwrap_link(Ut::text($page));
$user	= $this->get_user();
$max	= $max !== null ? Ut::integer($max) : null;

if ($this->user_allowed_comments())
{
	// process 'mark read'
	$this->mark_read($user);

	[$pages, $pagination] = $load_commented($tag, $max);

	if ($pages)
	{
		$page_ids	= [];

		foreach ($pages as $page)
		{
			$page_id = Ut::integer($page['page_id']);
			$comment_on_id = Ut::integer($page['comment_on_id']);

			$page_ids[]	= $page_id;
			$page_ids[]	= $comment_on_id;
			$this->cache_page($page, true);
			$this->page_id_cache[Ut::text($page['tag'])] = $page_id;
			$this->owner_id_cache[$comment_on_id] = Ut::integer($page['page_owner_id']);
		}

		$this->preload_acl($page_ids);

		if ($user)
		{
			$tpl->mark_href =  $this->href('', '', ['markread' => 1]);
		}

		if ($tag == '' && !Ut::integer($noxml))
		{
			$tpl->xml_href = $this->get_xml_file('comments');
		}

		$tpl->pagination_text = $pagination['text'];

		$curday = '';

		$tpl->enter('page_');

		foreach ($pages as $page)
		{
			if ($this->db->hide_locked)
			{
				$access = $this->has_access('read', Ut::integer($page['comment_on_id']));
			}
			else
			{
				$access = true;
			}

			if ($access)
			{
				$day = '';
				$time = '';
				$this->sql2datetime(Ut::text($page['comment_time']), $day, $time);

				if ($day != $curday)
				{
					$tpl->day = $curday = $day;
				}

				$tpl->l_viewed	= (isset($user['last_mark'])
									&& $page['comment_user_name'] != $user['user_name']
									&& $page['comment_time'] > $user['last_mark'] ? ' class="viewed"' : '');

				// print entry
				$tpl->l_time = $time;
				$tpl->l_page = ($title
					? $this->link('/' . Ut::text($page['comment_tag']), '', Ut::text($page['page_title']), '', false, true, false)
					: $this->link('/' . Ut::text($page['comment_tag']), '', Ut::text($page['comment_title']), Ut::text($page['comment_on_tag']), false, false)
				);

				$tpl->l_user = $this->user_link(Ut::nullable_text($page['comment_owner_name']), true, false);
			}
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
	$tpl->message =  $this->_t('CommentsDisabled');
}
