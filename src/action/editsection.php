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
	Displays a section edit link.

Usage:
	{{editsection}}

Options:
	[page="PageName"]
	[section=Number]
	[text="your text"]
EOD;

// set defaults
$help		??= 0;
$page		??= '/' . $this->context[$this->current_context];
$section	??= 0;
$text		??= '';

if ($help)
{
	$tpl->help	= $this->help($info, 'editsection');
	return;
}

// ignore static feeds
if ($this->static_feed)
{
	return;
}

if (   ($this->has_access('write') && !isset($this->comment_id))
	|| $this->is_admin()
	|| (isset($this->comment_id) && $this->is_owner($this->comment_id)))
{
	$section	= Ut::integer($section);
	$page		= Ut::text($page);
	$tag		= $page ? $this->unwrap_link($page) : $this->tag;
	$href		= $this->href('edit', $tag, ['section' => $section]);

	if (!$text)
	{
		$text = $this->_t('EditText');
	}

	$tpl->l_href	= $href;
	$tpl->l_title	= Ut::perc_replace($this->_t('EditSection'), $section);
	$tpl->l_text	= $text;
}
