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

/*
	Hidden Content Wrapper

	Version 1.4
	David Millington aka Tann San

	https://wackowiki.org/doc/Dev/PatchesHacks/HiddenContent
*/

$info = <<<EOD
Description:
	Shows hidden content based on user group or user name.

Usage:
	{{hiddencontent}}

Options:
	[username	= <comma deliminated list of user names>] - optional - username="TannSan,BillyBob"
	[usergroup	= a single user group name] - optional - usergroup="Admins"
	[text		= text to display if user meets login requirements]
	[alt		= alternative text to display to users who do not meet the login requirements] - optional
EOD;

// set defaults
$alt		= Ut::text($alt ?? null);
$help		= Ut::flag($help ?? null);
$text		= Ut::text($text ?? null);
$usergroup	= Ut::text($usergroup ?? null);
$username	= Ut::text($username ?? null);

if ($help)
{
	$tpl->help	= $this->help($info, 'hiddencontent');
	return;
}

if ($usergroup !== '' || $username !== '')
{
	$show_content = false;
	$visitor		= mb_strtolower($this->get_user_name() ?? '');

	// Check if user is the named user
	foreach (explode(',', $username) as $name)
	{
		if (mb_strtolower(trim($name)) === $visitor)
		{
			$show_content = true;
			break;
		}
	}

	// Check if current user is in the specified $usergroup
	// don't bother if we already identified the user as having access
	if (!$show_content)
	{
		// the members of a group are separated by the literal two characters \n
		$members = Ut::text($this->db->aliases[$usergroup] ?? null);

		foreach (explode('\n', $members) as $member)
		{
			if (mb_strtolower(trim($member)) === $visitor)
			{
				$show_content = true;
				break;
			}
		}
	}

	if ($show_content)
	{
		$tpl->text = $this->format($text);
	}
}
else if ($alt !== '')
{
	$tpl->text = $this->format($alt);
}
