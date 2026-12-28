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
	Shows forum topics list.

Usage:
	{{topics}}

Options:
	[pages="subtag1, subtag2, ..."]
		When creating multilevel forums this optional parameter passes
		a comma-delimited list of tag names of pages that must be
		considered sub forums, so topics under these cluster subpages
		will not be displayed. Tags must be absolute.
EOD;

// set defaults
$help		??= 0;
$pages		??= '';

if ($help)
{
	$tpl->help	= $this->help($info, 'topics');
	return;
}

$prefix		= $this->prefix;
$pages = is_string($pages) ? $pages : '';

// ensure that we're executing inside the forum cluster
if (mb_substr($this->tag, 0, mb_strlen($this->db->forum_cluster)) == $this->db->forum_cluster)
{
	// count slashes in the tag
	$i = $off = 0;

	while (($off = mb_strpos($this->tag, '/', $off)) !== false)
	{
		++$i;
		++$off;
	}

	$this->forum = (bool) ($i - 1);

	// load user data
	$user = $this->get_user();

	// process 'mark read'
	$this->mark_read($user);

	// check privilege
	$create_access = $this->has_access('create');

	// checking new topic input if any
	if (@$_POST['_action'] === 'add_topic' && $create_access)
	{
		$error	= '';

		$topic_name	= '';
		$page_title	= '';

		$requested_title = $_POST['title'] ?? null;

		if (is_string($requested_title))
		{
			$topic_name		= mb_trim($requested_title, ". \t");
			$page_title		= $topic_name;
			$topic_name		= utf8_ucwords($topic_name);
			$this->sanitize_page_tag($topic_name);
			$sanitized_topic_name = preg_replace('/[^-.\\w]/u', '', $topic_name);
			$topic_name = is_string($sanitized_topic_name) ? $sanitized_topic_name : '';

			if (!$topic_name)
			{
				$error = $this->_t('ForumNoTopicName');
			}
		}
		else
		{
			$error = $this->_t('ForumNoTopicName');
		}

		// display error or continue
		if ($error)
		{
			$this->set_message($error, 'error');
			$this->http->redirect($this->href());
		}
		else
		{
			// redirecting to the edit form
			$this->sess->title	= $page_title;
			$this->http->redirect($this->href('edit', $this->tag . '/' . $topic_name, '', true));
		}
	}

	// check admin privilege
	$admin = $this->is_admin();

	// parse sub forums list if any
	if ($pages)
	{
		$pages = explode(',', $pages);

		foreach ($pages as &$page)
		{
			$page = mb_trim($page, '/ ');
		}
	}

	// filter categories
	$category_id = Ut::integer($_GET['category_id'] ?? null);

	$selector =
		($category_id
			? 'INNER JOIN ' . $prefix . 'category_assignment AS k ON (k.object_id = p.page_id) '
			: '') . ', ' .
			$prefix . 'acl AS a ' .
		'WHERE p.page_id = a.page_id ' .
			'AND p.deleted <> 1 ' .
			"AND a.privilege = 'create' AND a.list = '' " .
			"AND p.tag LIKE {$this->db->q($this->tag . '/%')} ";

	if ($pages)
	{
		foreach ($pages as $page)
		{
			$selector .= 'AND tag NOT LIKE ' . $this->db->q($page . '/%') . ' ';
		}
	}

	if ($category_id)
	{
		$selector .=
			'AND k.category_id IN ( ' . (int) $category_id . ' ) ' .
			'AND k.object_type_id = ' . OBJECT_PAGE . ' ';
	}

	// make counter query
	$sql =
		'SELECT COUNT(p.page_id) AS n ' .
		'FROM ' . $prefix . 'page AS p ' .
		$selector;

	// count topics and make pagination
	$count		= $this->db->load_single($sql) ?? [];
	$total = Ut::integer($count['n'] ?? 0);
	$pagination	= $this->pagination($total, $this->db->forum_topics);

	// make collector query
	$sql =
		'SELECT p.page_id, p.user_id, p.owner_id, p.tag, p.title, p.ip, p.comments, p.hits, p.created, p.commented, p.description, p.page_lang, u.user_name, o.user_name as owner_name ' .
		'FROM ' . $prefix . 'page AS p ' .
			'LEFT JOIN ' . $prefix . 'user u ON (p.user_id = u.user_id) ' .
			'LEFT JOIN ' . $prefix . 'user o ON (p.owner_id = o.user_id) ' .
		$selector .
		'ORDER BY p.commented DESC ' .
		$pagination['limit'];

	// load topics data
	if ($topics = $this->db->load_all($sql))
	{
		$page_ids = [];

		foreach ($topics as $page)
		{
			$page_ids[]	= Ut::integer($page['page_id'] ?? 0);
			$this->cache_page($page, true);
		}

		// cache acls and categories
		$this->preload_acl($page_ids, ['read', 'comment']);
		$this->preload_categories($page_ids);

		// load latest topic comment
		$sql_comments =
			'SELECT p.tag, p.ip, p.created, p.comment_on_id, p.user_id, p.owner_id, u.user_name, o.user_name AS owner_name ' .
			'FROM ' . $prefix . 'page p ' .
				'LEFT JOIN ' . $prefix . 'page p2 ON (p.comment_on_id = p2.comment_on_id AND p.created < p2.created) ' .
				'LEFT JOIN ' . $prefix . 'user u ON (p.user_id = u.user_id) ' .
				'LEFT JOIN ' . $prefix . 'user o ON (p.owner_id = o.user_id) ' .
			'WHERE p.comment_on_id IN (' . $this->ids_string($page_ids) . ') ' .
				'AND p2.page_id IS NULL ' .
				'AND p.comment_on_id <> 0 ' .
				'AND p.deleted <> 1';

		$comments = $this->db->load_all($sql_comments);

		$topic_comments = [];

		foreach ($comments as $comment)
		{
			$topic_comments[Ut::integer($comment['comment_on_id'] ?? 0)] = $comment;
		}
	}

	$tpl->enter('topics_');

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

		// display list
		if ($create_access)
		{
			$tpl->create = true;
		}

		if ($topics)
		{
			$tpl->pagination_text = $pagination['text'];

			$tpl->enter('f_r_');

			foreach ($topics as $topic)
			{
				$topic_page_id = Ut::integer($topic['page_id'] ?? 0);
				$comment_count = Ut::integer($topic['comments'] ?? 0);
				$topic_created = Ut::text($topic['created'] ?? '');
				$topic_owner_name = Ut::text($topic['owner_name'] ?? '');
				$topic_tag = Ut::text($topic['tag'] ?? '');
				$topic_title = Ut::text($topic['title'] ?? '');
				$topic_ip = Ut::text($topic['ip'] ?? '');
				$description = Ut::html(Ut::text($topic['description'] ?? ''));

				if (!$this->db->hide_locked || $this->has_access('read', $topic_page_id))
				{
					// load latest comment
					$comment = $comment_count > 0 ? ($topic_comments[$topic_page_id] ?? null) : null;

					// check new comments
					$updated = (isset($user['last_mark'])
								&& ((isset($comment['user_name'])
										&& $comment['user_name'] != $user['user_name']
										&& $comment['created'] > $user['last_mark'])
									|| ($topic_owner_name != $user['user_name']
										&& $topic_created > $user['last_mark']) ));

					$topic['description'] = $description; // replaces -> [ ' topic.description | e ' ]

					// load related categories
					$category		= $this->get_categories($topic_page_id, OBJECT_PAGE);
					$tpl->category	= !empty($category) ? '<br>' . $category : '';

					// print
					if ($user && !$this->has_access('comment', $topic_page_id))
					{
						$tpl->closed	= true;
					}

					if ($updated)
					{
						$tpl->updated	= true;
					}

					$tpl->topic		= $topic;
					$tpl->title		= $this->compose_link_to_page($topic_tag, '', $topic_title, '', true);
					$tpl->ip		= $admin ? $topic_ip : '';
					$tpl->owner		= $this->user_link($topic_owner_name);

					if ($comment)
					{
						$comment_tag = Ut::text($comment['tag'] ?? '');
						$comment_created = Ut::text($comment['created'] ?? '');
						$comment_ip = Ut::text($comment['ip'] ?? '');
						$comment_user_name = Ut::text($comment['user_name'] ?? '');

						$tpl->enter('c_');

						$tpl->style		= $updated ? ' style="font-weight: 600;"' : '';
						$tpl->ip		= $admin ? $comment_ip : '';
						$tpl->user		= $this->user_link($comment_user_name);
						$tpl->href		= $this->href('', $topic_tag, ['p' => 'last', '#' => $comment_tag]);
						$tpl->created	= $comment_created;

						$tpl->leave(); // c_
					}
					else
					{
						$tpl->none_created = $topic_created;
					}
				}
			}

			$tpl->leave(); // r_

			// mark all topics read
			if ($user)
			{
				$tpl->mark_href = $this->href('', '', ['markread' => 1]);
			}
		}
		else
		{
			$tpl->notopics = true;
		}

		// display new topic form when applicable
		if ($create_access)
		{
			$tpl->form_href = $this->href();
		}

		$tpl->leave(); // t_
	}

	$tpl->leave(); // topics_
}
else
{
	// wrong placed show hint
	$message = (!$this->db->forum_cluster
		? $this->_t('ForumNoClusterDefined')
		: Ut::perc_replace($this->_t('ForumOutsideCluster'), '<code>topics</code>')
	);

	$tpl->message = $this->show_message($message,'note', false);
}

