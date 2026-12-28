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
	Sets a link to the comments of a page.

Usage:
	{{comment}}

Options:
	[page="PageName"]
	[text="your text"]
EOD;

// set defaults
$help	??= 0;
$page	??= '';
$text	??= '';

if ($help)
{
	$tpl->help	= $this->help($info, 'comment');
	return;
}

$page	= Ut::text($page);
$tag	= $page ? $this->unwrap_link($page) : $this->tag;

$tpl->href	= $this->href('', $tag, ['show_comments' => 1, '#' => 'header-comments']);

if (!$text)
{
	$tpl->text	= $this->_t('ShowComments');
}
else
{
	$tpl->text	= $text;
}
