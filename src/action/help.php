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

// set defaults
$info	??= 'No help text available.';
$action	??= 'help';

// check for translated version
$lang		= $this->get_user_language();
$help		= [];
$lang_file	= Ut::file_path('action/lang', 'help.' . $lang . '.php');

if (@file_exists($lang_file))
{
	include $lang_file;
}

/** @var array<string, string> $help */
if (isset($help[$action]))
{
	$info = $help[$action];
}

$tpl->help_text = $info;
