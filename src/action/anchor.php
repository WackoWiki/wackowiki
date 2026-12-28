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
	Creates an anchor to which you can link from any page.

Usage:
	{{anchor href="anchor"}}

Options:
	[text="Index"]
	[title="Title"]
EOD;

$name		??= ''; // deprecated, legacy support
if ($name)	$href	= $name;

// set defaults
$help		??= 0;
$text		??= '';
$title		??= '';

if ($help)
{
	$tpl->help	= $this->help($info, 'anchor');
	return;
}

// Param name
if (isset($href))
{
	$href		= Ut::text($href);
	$text		= Ut::text($text);
	$title		= Ut::text($title);
	$text		= str_replace('~', $href, $text);

	$tpl->href	= $href;
	$tpl->text	= $text;
	$tpl->title	= $title;
}
