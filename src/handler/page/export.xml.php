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

header('Content-type: text/xml; charset=utf-8');

$tpl->tag		= $this->tag;
$tpl->date		= date('r');
$tpl->lang		= $this->page_lang;

if ($this->has_access('read')
	&& ((	$this->db->export_handler == 2 && $this->get_user())
		||	$this->db->export_handler == 1)
)
{
	$num_slashes = mb_substr_count($this->tag, '/');

	$pages = $this->db->load_all(
		'SELECT p.page_id, p.owner_id, p.tag, p.title, p.created, p.body, u.user_name ' .
		'FROM ' . $this->prefix . 'page p ' .
			'LEFT JOIN ' . $this->prefix . 'user u ON (p.owner_id = u.user_id) ' .
		'WHERE (tag = ' . $this->db->q($this->tag) . ' ' .
			'OR tag LIKE ' . $this->db->q($this->tag . '/%') . ') ' .
			'AND comment_on_id = 0');

	$tpl->enter('p_');

	foreach ($pages as $num => $page)
	{
		$page_id	= Ut::integer($page['page_id'] ?? 0);

		// check ACLS
		if (!$this->has_access('read', $page_id))
		{
			continue;
		}

		// output page
		$tag = Ut::text($page['tag'] ?? '');

		if ($num_slashes == mb_substr_count($tag, '/'))
		{
			$tag	= '';
		}
		else
		{
			$_tag	= explode('/', $tag);
			$tag	= '';

			for ($i = 0; $i < count($_tag); $i++)
			{
				if ($i > $num_slashes)
				{
					$tag .= $_tag[$i] . '/';
				}
			}
		}

		$tpl->tag		= mb_rtrim($tag, '/');
		$tpl->title		= Ut::html(Ut::text($page['title'] ?? ''));
		$tpl->ptag		= Ut::text($page['tag'] ?? '');
		$tpl->body		= str_replace(']]>', ']]&gt;', Ut::text($page['body'] ?? ''));
		$tpl->owner		= Ut::nullable_text($page['user_name'] ?? null);
		$tpl->date		= Ut::http_date(strtotime(Ut::text($page['created'] ?? '')));
	}

	$tpl->leave();
}
else
{
	$tpl->denied = true;
}
