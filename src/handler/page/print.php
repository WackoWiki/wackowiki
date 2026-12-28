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

$this->ensure_page();

if (!$this->has_access('read'))
{
	// redirect to show handler
	$this->show_must_go_on();
}

if (!$this->page['latest'])
{
	$tpl->rev_text = Ut::perc_replace($this->_t('RevisionHint'),
		$this->href(),
		$this->tag,
			$this->sql_time_format(Ut::text($this->page['modified'] ?? '')),
		$this->user_link(Ut::nullable_text($this->page['user_name'] ?? null), true, false));
}

if (($user = $this->get_user())? $user['numerate_links'] : $this->db->numerate_links)
{
	// start enumerating links
	$this->numerate_links = [];
}

// set absolute URL
$this->canonical = true;

// build html body
#$this->context[++$this->current_context] = $this->tag;
$data = $this->format(Ut::text($this->page['body'] ?? ''), 'wiki', ['post_wacko' => true]);

// display page
$tpl->body	= $this->numerate_toc($data); //  numerate toc if needed
#$this->current_context--;

// display page title (action & theme wacko.all options)
if (!$this->hide_article_header)
{
	$tpl->h_title	= Ut::text($this->page['title'] ?? '');
}

// display comments
$page_id = Ut::integer($this->page['page_id'] ?? 0);

if (@$this->sess->show_comments[$page_id] || $this->forum)
{
	$tpl->enter('c_cmt_');

	foreach ($this->load_comments($page_id) ?? [] as $comment)
	{
		if (!$comment['body_r'])
		{
			$comment['body_r'] = $this->format(Ut::text($comment['body'] ?? ''));
		}

		$tpl->user		= $this->user_link(Ut::nullable_text($comment['user_name'] ?? null));
		$tpl->created	= $comment['created'];
		$comment['modified'] == $comment['created'] || $tpl->edit_time = $comment['modified'];

		// When formatting the comment body, ensure that nested actions
		// (e.g. {{toc}}) operate in the context of the comment's page,
		// not the parent page (which is the currently active page).
		$restore_page_id = $this->set_formatter_context(Ut::integer($comment['page_id'] ?? 0));
		$tpl->body		= $this->format(Ut::text($comment['body_r']), 'post_wacko');
		$this->reset_formatter_context($restore_page_id);
	}

	$tpl->leave();
}

$this->canonical = false;

// numerated links
if ($this->numerate_links)
{
	$tpl->enter('n_link_');

	foreach ($this->numerate_links as $l => $n)
	{
		$tpl->n = $n;
		$tpl->l = $l;
	}

	$tpl->leave();
}
