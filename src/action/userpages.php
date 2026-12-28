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
	Displays all user related pages.

Usage:
	{{userpages}}
EOD;

// set defaults
$help		??= 0;

if ($help)
{
	echo $this->help($info, 'userpages');
	return;
}

if ($this->get_user_name())
{
	$mode_selector	= 'mode';
	$requested_mode	= $_GET[$mode_selector] ?? '';
	$mode			= is_string($requested_mode) ? $requested_mode : '';

	// navigation
	$tabs	= [
		''					=> 'UsersPages',
		'mychanges'			=> 'UsersChanges',
		'mywatches'			=> 'UsersSubscription',
		'mychangeswatches'	=> 'UsersWatches',
	];

	if (!array_key_exists($mode, $tabs))
	{
		$mode = '';
	}

	echo $this->tab_menu($tabs, $mode, '', [], $mode_selector);

	// [0] - tab heading
	// [1] - action
	$action = [
		''					=>	['ListMyPages',
								'mypages'
		],
		'mychanges'			=>	['ListMyChanges',
								'mychanges'
		],
		'mywatches'			=>	['ListMyWatches',
								'mywatches'
		],
		'mychangeswatches'	=>	['ListMyChangesWatches',
								'mychangeswatches'
		],
	];

	echo '<h3>' . $this->_t($action[$mode][0]) . '</h3>';

	echo $this->action($action[$mode][1]);

}
else
{
	echo $this->_t('NotLoggedInThusOwned');
}
