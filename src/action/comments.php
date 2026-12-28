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
	Displays a list of recent comments.

Usage:
	{{comments}}

Options:
	[page="Cluster"]
	[max=Number]
	[title=1]
	[noxml=1]
EOD;

$load_recent_comments = function (string $tag, ?int $limit, bool $deleted = false): array
{
	$pagination	= $this->pagination(0, $limit);
	$comments	= [];
	$prefix		= $this->prefix;

	$selector =
		'WHERE ' .
			($tag
				? 'b.tag LIKE ' . $this->db->q(Ut::text($tag) . '/%') . ' '
				: 'a.comment_on_id <> 0 ') .
			($deleted
				? ''
				: 'AND a.deleted <> 1 ');

	// count pages
	$count = $this->db->load_single(
		'SELECT COUNT(a.page_id) AS n ' .
		'FROM ' . $prefix . 'page a ' .
			'INNER JOIN ' . $prefix . 'page b ON (a.comment_on_id = b.page_id) ' .
		$selector
		, true) ?? [];

	if (Ut::integer($count['n']))
	{
		$pagination = $this->pagination(Ut::integer($count['n']), $limit);

		$comments = $this->db->load_all(
			'SELECT a.page_id, a.owner_id, a.user_id, a.tag, b.tag AS comment_on_tag, b.title AS page_title, b.page_lang,
				a.title AS comment_title, u.user_name AS comment_user, a.modified AS comment_time, a.comment_on_id, b.owner_id AS page_owner_id ' .
			'FROM ' . $prefix . 'page a ' .
				'INNER JOIN ' . $prefix . 'page b ON (a.comment_on_id = b.page_id) ' .
				'LEFT JOIN ' . $prefix . 'user u ON (a.user_id = u.user_id) ' .
			$selector .
			'ORDER BY a.modified DESC ' .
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
	$tpl->help	= $this->help($info, 'comments');
	return;
}

$tag	= $this->unwrap_link(Ut::text($page));
$user	= $this->get_user();
$max	= $max !== null ? Ut::integer($max) : null;

if ($this->user_allowed_comments())
{
	[$comments, $pagination] = $load_recent_comments($tag, $max);

	if ($comments)
	{
		$page_ids	= [];

		foreach ($comments as $page)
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

		// process 'mark read'
		$this->mark_read($user);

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

		foreach ($comments as $page)
		{
			if ((!$this->db->hide_locked || $this->has_access('read', Ut::integer($page['comment_on_id']))) && $this->user_allowed_comments())
			{
				$day = '';
				$time = '';
				$this->sql2datetime(Ut::text($page['comment_time']), $day, $time);

				if ($day != $curday)
				{
					$tpl->day = $curday = $day;
				}

				$tpl->l_viewed	= (isset($user['last_mark'])
									&& $page['comment_user'] != $user['user_name']
									&& $page['comment_time'] > $user['last_mark'] ? ' class="viewed"' : '');

				// print entry
				$tpl->l_time = $time;
				$tpl->l_page = ($title
					? $this->link('/' . Ut::text($page['tag']), '', Ut::text($page['page_title']), Ut::text($page['comment_title']), false, true, false)
					: $this->link('/' . Ut::text($page['tag']), '', Ut::text($page['comment_title']), Ut::text($page['page_title']), false, true, false)
				);

				$tpl->l_user = $this->user_link(Ut::nullable_text($page['comment_user']), true, false);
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
