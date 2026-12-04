<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	Menu												##
##########################################################

$module['content_menu'] = [
		'order'	=> 300,
		'cat'	=> 'content',
		'status'=> !RECOVERY_MODE,
	];

##########################################################

function admin_content_menu(Wacko $engine, string $module): void
{
?>
	<h1><?php echo $engine->_t_set($module)['title']; ?></h1>
	<br>
<?php
	echo $engine->action('menu', ['system' => 1]);
}
