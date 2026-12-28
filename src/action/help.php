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

$info	= Ut::text($info);
$action	= Ut::text($action);

// check for translated version
$lang		= $this->get_user_language();
$lang_file	= Ut::file_path('action/lang', 'help.' . $lang . '.php');
$help		= [];

if (@file_exists($lang_file))
{
	$loaded_help = include $lang_file;

	foreach (is_array($loaded_help) ? $loaded_help : [] as $key => $value)
	{
		if (is_string($key))
		{
			$help[$key] = Ut::text($value);
		}
	}
}

if (isset($help[$action]))
{
	$info = $help[$action];
}

$tpl->help_text = $info;
