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

$info = <<<EOD
Description:
	Displays all available Interwiki addresses.

Usage:
	{{interwikilist}}
EOD;

// set defaults
$help		??= 0;

if ($help)
{
	echo $this->help($info, 'interwikilist');
	return;
}

$file = file_get_contents(Ut::file_path(CONFIG_DIR, 'interwiki.conf'));
echo $this->format('%%' . $file . '%%');
