<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	Menu												##
##########################################################

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['content_menu'] = [
		'order'	=> 300,
		'cat'	=> 'content',
		'status'=> !RECOVERY_MODE,
	];

##########################################################

function admin_content_menu(Wacko $engine, string $module): void
{
?>
	<h1><?php echo Ut::text($engine->_t_set($module)['title'] ?? ''); ?></h1>
	<br>
<?php
	echo $engine->action('menu', ['system' => 1]);
}
