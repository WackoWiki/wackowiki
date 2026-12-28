<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 */

if ($this->get_user() && $this->page)
{
	$page_id = Ut::integer($this->page['page_id'] ?? 0);
	$user_id = $this->get_user_id();

	if ($this->is_watched)
	{
		$this->clear_watch($user_id, $page_id);
	}
	else
	{
		$this->set_watch($user_id, $page_id);
	}
}

$this->show_must_go_on();
