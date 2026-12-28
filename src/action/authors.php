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
*/

$info = <<<EOD
Description:
	Print page and revisions authors.

Usage:
	{{authors}}

Options:
	[add="2009 Ivan Ivanov[;2010 John Smith[;...]]"]
		semicolon-separated list of original authors (for reprinted work or such),
		or any appropriate text. wiki-formatting applies.
		note: every semicolon-separated block is printed on the new line
	[add_only=1]
		takes only authors from add= parameter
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
	[cluster=1]
		consider all cluster subpages (if = 1) or current page only (0, default)
EOD;

// set defaults
$add		??= '';
$add_only	??= 0;
$cluster	??= 0;
$help		??= 0;
$license	??= '';
$license_id	??= null;

if ($help)
{
	$tpl->help	= $this->help($info, 'authors');
	return;
}

$copysign	= '©';
$output		= null;

// check for license_id
if (empty($license) && !isset($license_id))
{
	$license_id	= $this->db->allow_license_per_page
		? ($this->page['license_id'] ?: ($this->db->license ?? ''))
		: ($this->db->license ?? '');
}

if (!$this->page && !$add && !$license)
{
	// we don't have any input, displaying stub instead until the page is saved for the first time
	$tpl->hint = true;
}
else
{
	// process added strings, trivial
	if ($add)
	{
		// FYI: in principle, new-lines can be separated with wiki-syntax triple-dash: ---
		$add = explode(';', Ut::text($add));

		foreach ($add as $i => $str)
		{
			$output[$i] = $copysign . ' ' . $this->format($this->format($str, 'wacko'), 'post_wacko');
		}
	}

	// search and process co-authors
	if ($this->page && !$add_only)
	{
		$prefix		= $this->prefix;
		$authors	= [];

		// load overall authors data from revision and page table
		if ($_authors = $this->db->load_all(
		'SELECT u.user_name AS name, ' . $this->db->year('r.modified') . ' AS year ' .
		'FROM ' . $prefix . 'revision r ' .
			'INNER JOIN ' . $prefix . 'user u ON (r.user_id = u.user_id) ' .
		'WHERE r.tag = ' . $this->db->q($this->tag) . ' ' .
			($cluster
				? 'OR r.tag LIKE ' . $this->db->q($this->tag . '/%') . ' '
				: '') .
		'GROUP BY u.user_name, year ' .
		'UNION ' .
		'SELECT u.user_name AS name, ' . $this->db->year('p.modified') . ' AS year ' .
		'FROM ' . $prefix . 'page p ' .
			'LEFT JOIN ' . $prefix . 'user u ON (p.user_id = u.user_id) ' .
		'WHERE p.tag = ' . $this->db->q($this->tag) . ' ' .
			($cluster
				? 'OR p.tag LIKE ' . $this->db->q($this->tag . '/%') . ' '
				: '') .
		'GROUP BY u.user_name, year ' .
		'ORDER BY name ASC, year ASC', true))
		{
			// rewriting results
			foreach ($_authors as $author)
			{
				$name	= Ut::text($author['name'] ?? '');
				$year	= Ut::integer($author['year'] ?? 0);

				// defining or modifying?
				if (!isset($authors[$name]))
				{
					// new entry
					$authors[$name] = [
						'name'	=> $name,
						'years'	=> Ut::text($year),
						'total'	=> 1
					];
				}
				else
				{
					// existing entry
					// are revision years consequent?..
					if (Ut::integer(substr($authors[$name]['years'], -4)) === $year - 1)
					{
						// ...consequent, this will be a years range
						if (substr($authors[$name]['years'], -5, 1) != '-')
						{
							// print range for the first time
							$authors[$name]['years'] .= '-' . $year;
						}
						else
						{
							// we already have years range, let's rewrite a second year in the range
							$authors[$name]['years'] = substr($authors[$name]['years'], 0, -4) . $year;
						}
					}
					else
					{
						// ...not consequent, this will be a list of years instead of a range
						$authors[$name]['years'] .= ', ' . $year;
					}

					$authors[$name]['total']++;
				}
			}

			// okey, we've got data, it's time to sort it by working years
			$sort = function(array $a, array $b): int
			{
				if ($a['total'] == $b['total'])
				{
					return ($a['name'] < $b['name'] ? -1 : 1);
				}
				else
				{
					return ($a['total'] < $b['total'] ? 1 : -1);
				}
			};

			usort($authors, $sort);
			unset($_authors, $sort);

			// writing output author strings. while we're doing so
			// let's place guest entry at the bottom of the list
			$all_authors = [];

			foreach ($authors as $i => $author)
			{
				if ($author['name'] != GUEST)
				{
					if (!isset($all_authors[Ut::text($author['years'])]))
					{
						$all_authors[Ut::text($author['years'])] = $copysign . ' ' . Ut::text($author['years']) . ' ';
					}
					else
					{
						$all_authors[Ut::text($author['years'])] .= ', ';
					}

					$all_authors[Ut::text($author['years'])] .= $this->user_link(Ut::nullable_text($author['name']), true, false);
				}
				else
				{
					$guest_authors = $copysign . ' ' . Ut::text($author['years']) . ' ' . Ut::text($this->_t('AnonymousUsers'));
					unset($authors[$i]);
				}
			}

			if (isset($guest_authors))
			{
				$all_authors[] = $guest_authors;
			}

			$output[] = implode('<br>', array_filter($all_authors, 'is_string'));
		}
	}

	// add a license
	if ($license || $license_id)
	{
		$tpl->license_text = $this->action('license', ['license_id' => $license_id, 'license' => $license, 'icon' => 1]);
	}

	// print results
	if ($output)
	{
		$tpl->authors = implode('<br>', $output);
	}
}
