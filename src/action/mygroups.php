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
	Displays the groups you're a member.

Usage:
	{{mygroups}}

Options:
	[nomark=1]
EOD;

// set defaults
$help		??= 0;
$nomark		??= 0;

if ($help)
{
	$tpl->help	= $this->help($info, 'mygroups');
	return;
}

$my_groups = function ($user_id, $groups) use ($tpl)
{
	foreach ($groups as $group_name => $members)
	{
		if (in_array ($user_id, $members))
		{
			$tpl->n_group = $this->group_link($group_name, true, false);
		}
	}
};

if ($user = $this->get_user())
{
	if (!$nomark)
	{
		$tpl->mark			= true;
		$tpl->mark_username	= $user['user_name'];
		$tpl->emark			= true;
	}

	$my_groups($user['user_id'], $this->db->groups);
}
