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

$my_groups = function (int $user_id, mixed $groups) use ($tpl)
{
	if (!is_array($groups))
	{
		return;
	}

	foreach ($groups as $group_name => $members)
	{
		if (is_string($group_name) && is_array($members) && in_array($user_id, $members, true))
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

	$user_id = is_int($user['user_id'] ?? null)
		? $user['user_id']
		: (is_string($user['user_id'] ?? null) && is_numeric($user['user_id']) ? (int) $user['user_id'] : 0);
	$my_groups($user_id, $this->db->groups);
}
