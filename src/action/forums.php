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
	Shows sub forums list.

Usage:
	{{forums}}

Options:
	[pages="subtag1, subtag2, ..."]
		To create multilevel forums this optional parameter passes
		a comma-delimited list of tag names of pages that must be
		considered sub forums, and not topics. Tags must be absolute (not relative).
		If you define pages, it must be done for all sub forums and topic pages.
EOD;

// set defaults
$help		??= 0;
$pages		??= '';
$noxml		??= 0;

if ($help)
{
	$tpl->help	= $this->help($info, 'forums');
	return;
}

$comment	= null;
$prefix		= $this->prefix;

// ensure that we're executing inside the forum cluster
if (mb_substr($this->tag, 0, mb_strlen($this->db->forum_cluster)) == $this->db->forum_cluster)
{
	$this->forum = false;

	// load user data
	$user = $this->get_user();

	// process 'mark read'
	$this->mark_read($user);

	// parse sub forums list if any
	$subforum = null;

	if (!empty($pages))
	{
		$_subforum	= explode(',', Ut::text($pages));
		$subforum	= array_map('trim', $_subforum);
	}

	// make query
	$sql =	'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.description, p.page_lang ' .
		'FROM ' . $prefix . 'page AS p, ' .
					  $prefix . 'acl AS a ' .
		'WHERE p.page_id = a.page_id ' .
				"AND a.privilege = 'comment' " .
				"AND a.list = '' ";

	if (!isset($subforum))
	{
		$sql .= 'AND p.tag LIKE ' . $this->db->q($this->db->forum_cluster . '/%') . ' ';
	}
	else
	{
		$q_pages = '';

		foreach ($subforum as $num => $page)
		{
			if ($num <> 0)
			{
				$q_pages .= ', ';
			}

			$q_pages	.= $this->db->q(Ut::nullable_text($page));
		}

		$sql .= 'AND p.tag IN (' . $q_pages . ') ';
	}

	$sql .= 'ORDER BY p.created ASC';

	// load sub forums data
	$forums		= $this->db->load_all($sql, true);

	$page_ids	= [];

	foreach ($forums as $forum)
	{
		$page_id = Ut::integer($forum['page_id']);

		$page_ids[]	= $page_id;

		$this->page_id_cache[Ut::text($forum['tag'])] = $page_id;
		$this->cache_page($forum, true);
	}

	$this->preload_acl($page_ids);

	$tpl->enter('forum_');

	// display search
	$tpl->search = $this->action('search', ['page' => '/' . $this->tag, 'nomark' => 0, 'options' => 0]);


	if (isset($_GET['phrase']))
	{
		$tpl->salign = '';
	}
	else
	{
		$tpl->salign = 'search-box-right';

		$tpl->enter('t_');
		$tpl->enter('f_');

		// display list
		foreach ($forums as $forum)
		{
			// show only those forums where user has read access
			if ($this->has_access('read', Ut::integer($forum['page_id'])))
			{
				// count total topics and posts
				$counter = $this->db->load_single(
					'SELECT COUNT(a.page_id) as topics_total, sum(a.comments) as posts_total ' .
					'FROM ' . $prefix . 'page a ' .
					'WHERE a.tag LIKE ' . $this->db->q(Ut::text($forum['tag']) . '/%') . ' ' .
						'AND a.deleted <> 1 ', true);

				// load latest comment
				$comments = $this->db->load_all(
					'SELECT a.page_id, a.owner_id, a.user_id, a.tag, a.title, a.comment_on_id, a.created, a.page_lang, b.tag as comment_on, b.title as topic_title, b.page_lang as topic_lang, u.user_name ' .
					'FROM ' . $prefix . 'page a ' .
						'LEFT JOIN ' . $prefix . 'user u ON (a.user_id = u.user_id) ' .
						'LEFT JOIN ' . $prefix . 'page b ON (a.comment_on_id = b.page_id) ' .
					'WHERE b.tag LIKE ' . $this->db->q(Ut::text($forum['tag']) . '/%') . ' ' .
						'OR a.tag LIKE ' . $this->db->q(Ut::text($forum['tag']) . '/%') . ' ' .
						'AND a.deleted <> 1 ' .
					'ORDER BY a.created DESC ', true);

				$comment = null;

				foreach ($comments as $_comment)
				{
					$comment_page_id = Ut::integer($_comment['page_id']);

					$this->cache_page($_comment, true);
					$this->page_id_cache[Ut::text($_comment['tag'])] = $comment_page_id;
					$this->owner_id_cache[$comment_page_id] = Ut::integer($_comment['owner_id']);

					if ($this->db->hide_locked)
					{
						if ($this->has_access('read', $comment_page_id))
						{
							$comment = $_comment;
							break;
						}
					}
					else
					{
						$comment = $_comment;
						break;
					}
				}

				$forum['description'] = Ut::html($forum['description']); // don't use [ ' description | e ' ]

				$tpl->counter = $counter; // array

				if ($this->has_access('read', Ut::integer($forum['page_id']), GUEST) === false)
				{
					$tpl->closed	= true;
				}

				$tpl->link			= $this->link('/' . Ut::text($forum['tag']), '', Ut::text($forum['title']), '', false);
				$tpl->description	= $forum['description'];

				if ($comment)
				{
					if (isset($user['last_mark'])
						&& $comment['user_name'] != $user['user_name']
						&& $comment['created'] > $user['last_mark'])
					{
						$tpl->updated	= true;
					}

					$tpl->enter('c_');

					$tpl->comment	= $comment;
					$tpl->user		= $this->user_link(Ut::nullable_text($comment['user_name']));

					if ($comment['comment_on_id'])
					{
						$tpl->href	= $this->href('', Ut::nullable_text($comment['comment_on']), ['p' => 'last']) . '#' . Ut::text($comment['tag']);
						$tpl->title	= $comment['topic_title'];
					}
					else
					{
						$tpl->href	= $this->href('', Ut::nullable_text($comment['tag']));
						$tpl->title	= $comment['title'];
					}

					$tpl->leave(); // c_
				}
				else
				{
					$tpl->none = true;
				}
			}
		}

		$tpl->leave(); // f_

		// mark all forums read
		if ($user)
		{
			$tpl->mark_href = $this->href('', '', ['markread' => 1]);
		}

		$tpl->leave(); // t_
	}

	if (!Ut::integer($noxml))
	{
		$tpl->xml_href = $this->get_xml_file('comments');
	}

	$tpl->leave(); // forum_
}
else
{
	// action placed outside forum cluster, show hint
	$message	= (!$this->db->forum_cluster
		? $this->_t('ForumNoClusterDefined')
		: Ut::perc_replace($this->_t('ForumOutsideCluster'), '<code>forums</code>')
	);

	$tpl->message	= $this->show_message($message,'note', false);
}

