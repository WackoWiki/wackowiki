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

// redirect to show method if page don't exist
if (!$this->page)
{
	$this->http->redirect($this->href());
}

if ($this->get_user())
{
	$tpl->link		= $this->compose_link_to_page($this->tag, '', '');
	$tpl->action	= $this->action('watchers', ['nomark' => 1]);
}
