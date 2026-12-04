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
		$this->sql_time_format($this->page['modified']),
		$this->user_link($this->page['user_name'], true, false));
}

$tpl->title	= $this->page['title'];

// build html body
$this->context[++$this->current_context] = $this->tag;
$data = $this->format($this->page['body'], 'wordprocessor');

// display page
$tpl->body	= $this->numerate_toc($data); //  numerate toc if needed

$this->current_context--;

// display comments
if (@$this->sess->show_comments[$this->page['page_id']] || $this->forum)
{
	$tpl->enter('c_cmt_');

	foreach ($this->load_comments($this->page['page_id']) ?? [] as $comment)
	{
		if (!$comment['body_r'])
		{
			$comment['body_r'] = $this->format($comment['body']);
		}

		$tpl->user		= $this->user_link($comment['user_name']);
		$tpl->created	= $comment['created'];
		$comment['modified'] == $comment['created'] || $tpl->edit_time = $comment['modified'];

		$restore_page_id = $this->set_formatter_context($comment['page_id']);
		$tpl->body		= $this->format($comment['body_r'], 'post_wacko');
		$this->reset_formatter_context($restore_page_id);
	}

	$tpl->leave();
}
