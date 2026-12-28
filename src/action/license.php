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
	https://creativecommons.org/choose/
	https://en.wikipedia.org/wiki/Creative_Commons_license
	https://creativecommons.org/about/downloads - icons
*/

$info = <<<EOD
Description:
	Prints page or file license.

Usage:
	{{license}}

Options:
	[license="CC-BY-SA"]
		some free-form text (wiki-formatting applies) or one of predefined constants:
			- CC-BY-ND			(CreativeCommons-Attribution-NoDerivatives)
			- CC-BY-NC-SA		(CreativeCommons-Attribution-NonCommercial-ShareAlike)
			- CC-BY-NC-ND		(CreativeCommons-Attribution-Non-Commercial No Derivatives)
			- CC-BY-SA			(CreativeCommons-Attribution-ShareAlike)
			- CC-BY-NC			(CreativeCommons-Attribution Non-Commercial)
			- CC-BY				(CreativeCommons-Attribution)
			- CC-Zero			(CreativeCommons-Zero / public domain)
			- GNU-FDL			(GNU Free Documentation License)
			- PD				(Public Domain)
			- CR				(All Rights Reserved)
	[license_id=ID]
		assigned db value
	[icon=0|1]
		show license icons
	[intro=0|1]
		show intro text
EOD;

// set defaults
$help		??= 0;
$icon		??= 0;
$intro		??= 1;
$license	??= '';
// The id of the license is null when the visitor does not name one: the
// check below asks for the license of the page with isset().
$license_id	??= null;

$icon		= Ut::flag($icon);
$intro		= Ut::flag($intro);
$license	= Ut::text($license);
$license_id	= $license_id !== null ? Ut::text($license_id) : null;

if ($help)
{
	$tpl->help	= $this->help($info, 'license');
	return;
}

// check for license_id
if (empty($license) && !isset($license_id) && $this->db->enable_license)
{
	$license_id	= $this->db->allow_license_per_page
					? ($this->page['license_id'] ?: ($this->db->license ?? ''))
					: ($this->db->license ?? '');
}

if ($license || $license_id)
{
	// id => [abbrivation, meta_id, url]
	$licenses = [];

	foreach ($this->_t_set('LicenseIds') as $id => $license_data)
	{
		if (!is_array($license_data))
		{
			continue;
		}

		$abbreviation = $license_data[0] ?? null;
		$meta_id = $license_data[1] ?? null;
		$url = $license_data[2] ?? null;

		if (!is_string($abbreviation)
			|| (!is_int($meta_id) && !is_string($meta_id))
			|| !is_string($url))
		{
			continue;
		}

		$licenses[Ut::text($id)] = [
			$abbreviation,
			Ut::text($meta_id),
			$url,
		];
	}

	// get translation arrays
	$meta = [];
	$text = [];

	foreach ($this->_t_set('LicenseMeta') as $id => $value)
	{
		if (is_string($value))
		{
			$meta[Ut::text($id)] = $value;
		}
	}

	foreach ($this->_t_set('LicenseArray') as $id => $value)
	{
		if (is_string($value))
		{
			$text[Ut::text($id)] = $value;
		}
	}

	$tpl->enter('l_');

	if ($intro)
	{
		$tpl->intro		= true;
	}

	if (empty($license_id))
	{
		$found_license = array_search($license, array_combine(array_keys($licenses), array_column($licenses, 0)));

		if ($found_license !== false)
		{
			$license_id = $found_license;
		}
	}

	if (isset($licenses[Ut::text($license_id)]))
	{
		if (!empty($licenses[Ut::text($license_id)][2]))
		{
			$lang = '';

			if (preg_match('/https:\/\/creativecommons\.org\//', Ut::text($licenses[Ut::text($license_id)][2])))
			{
				$lang = 'deed.' . (Ut::text($this->get_user()['user_lang'] ?? $this->http->user_agent_language()));
			}

			$tpl->a_href	= $licenses[Ut::text($license_id)][2] . $lang;
			$tpl->ea		= true;
		}

		if ($icon)
		{
			$tpl->i_abbr	= $licenses[Ut::text($license_id)][0];
			$tpl->i_text	= $text[Ut::text($license_id)] ?? '';
		}

		$tpl->text	= $text[Ut::text($license_id)] ?? '';
		$tpl->meta	= $meta[$licenses[Ut::text($license_id)][1]] ?? '';

		// TODO: rel="license"
		#$this->link($licenses[$license][1], '', $text[$license]) . '<br>' .
	}
	else
	{
		// free-form text
		$tpl->text	= $this->format($this->format($license, 'wacko'), 'post_wacko');
	}

	$tpl->leave();
}
