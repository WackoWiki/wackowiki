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

// the library of the differences of the wiki
use jblond\ {
	Diff,
	Diff\Renderer\Html\SideBySide,
};

/*
	[A] search & replace form
	[B] target matches selection form
	[C] replace target text with replacement

	TODO:
	- send only one notification per batch replacement, and not for every single page
	- allow also $this->check_acl($user_name, $this->db->rename_global_acl)
	- improve batch processing
*/

$info = <<<EOD
Description:
	Mass edit using regular expressions

	Enter one or more regular expressions (one per line) for matching, and one or more expressions to replace each match with.
	The first match-expression, if successful, will be replaced with the first replace-expression, and so on.
	See the PHP function preg_replace() for details.

Usage:
	{{admin_massregex}}

Options:
	[page="PageName"]
	[options=1]
	[lang="en"]
	[mute=1]
	[max=Number]
EOD;

// functions
$search_text = function (string $tag, int $limit, array $filter = [], bool $deleted = false): array
{
	$category_ids	= Ut::string_array($filter['category_ids'] ?? []);
	$lang			= Ut::nullable_text($filter['lang'] ?? null);
	$comments		= Ut::flag($filter['comments'] ?? false);
	$pages			= Ut::text($filter['pages'] ?? '');
	$prefix			= $this->prefix;
	$match			= '1=1 ';
	$page_ids		= [];

	if ($pages)
	{
		$array_pages		= explode("\n", trim($pages));
		$q_tags_string		= [];

		foreach ($array_pages as $_tag)
		{
			$q_tags_string[] = $this->db->q($_tag);
		}

		$tags_string	= implode(',', $q_tags_string);
		$match			= 'CAST(a.tag AS ' . $this->db->binary() . ') IN (' . $tags_string . ') ';
	}

	// namespace: include tag and tag/%, not tag%
	$selector =
		($category_ids
			? 'LEFT JOIN ' . $prefix . 'category_assignment ca ON (a.page_id = ca.object_id) '
			: '') .
		($tag
			? 'LEFT JOIN ' . $prefix . 'page b ON (a.comment_on_id = b.page_id) '
			: '') .
		'WHERE ' .
			$match .
			($tag
				? 'AND (a.tag = '	. $this->db->q($tag) . ' ' .
				  'OR a.tag LIKE '	. $this->db->q($tag . '/%') . ' ' .
				  'OR b.tag = '		. $this->db->q($tag) . ' ' .
				  'OR b.tag LIKE '	. $this->db->q($tag . '/%') . ') '
				: '') .
			($comments
				? ($pages
					? ''
					: 'AND a.comment_on_id <> 0 ')
				: 'AND a.comment_on_id = 0 ') .
			(!empty($this->sess->replace_unset)
				? 'AND a.page_id NOT IN (' . $this->ids_string($this->sess->replace_unset) . ') '
				: '') .
			($lang
				? 'AND a.page_lang = ' . $this->db->q($lang) . ' '
				: '') .
			($category_ids
				? 'AND ca.category_id IN (' . $this->ids_string($category_ids) . ') ' .
				  'AND ca.object_type_id = ' . (int) OBJECT_PAGE . ' '
				: '') .
			($deleted
				? ''
				: ($tag
					? 'AND (a.deleted <> 1 OR b.deleted <> 1) '
					: 'AND a.deleted <> 1 ')) .
		' ';

	$count = $this->db->load_single(
		'SELECT COUNT(a.page_id) AS n ' .
		'FROM ' . $prefix . 'page a ' .
		$selector, true) ?? [];

	$tcount		= Ut::integer($count['n'] ?? 0);
	$pagination	= $this->pagination($tcount, $limit);

	// load search results
	$results = $this->db->load_all(
		'SELECT a.page_id, a.owner_id, a.user_id, a.tag, a.title, a.created, a.modified, a.body, a.comment_on_id, a.page_lang, a.page_size, a.comments,
			u.user_name, o.user_name as owner_name ' .
		'FROM ' . $prefix . 'page a ' .
			'LEFT JOIN ' . $prefix . 'user u ON (a.user_id = u.user_id) ' .
			'LEFT JOIN ' . $prefix . 'user o ON (a.owner_id = o.user_id) ' .
		$selector .
		'ORDER BY a.tag ' .
		$pagination['limit']);

	foreach ($results as $result)
	{
		$page_id = Ut::integer($result['page_id'] ?? 0);

		$this->cache_page($result, true);
		$page_ids[] = $page_id;
		$this->page_id_cache[Ut::text($result['tag'])] = $page_id;
	}

	if (!empty($page_ids))
	{
		$this->preload_acl($page_ids);
		$this->preload_categories($page_ids);
	}

	return [$results, $pagination, $tcount];
};

/**
 * @param	list<string>	$target
 * @param	list<string>	$replacement
 * @return	array{string, int}|false
 */
$replace_text = function (array $target, array $replacement, string $text): array|false
{
	$changes = $count = 0;

	foreach ($target as $i => $str_match)
	{
		$str_match			= Ut::text($str_match);
		$str_next_replace	= Ut::text($replacement[$i] ?? '');
		$result				= @preg_replace_callback($str_match,
			static function (array $array_matches) use ($str_next_replace): string
			{
				$array_find		= [];
				$array_replace	= [];

				foreach ($array_matches as $i => $str_match)
				{
					$array_find[]		= '$' . $i;
					$array_replace[]	= $str_match;
				}

				return str_replace($array_find, $array_replace, $str_next_replace);
			},
			$text, -1, $count);

		$changes += $count;

		if ($result !== null)
		{
			$text = $result;
		}
		else
		{
			// replace text failed
			$this->set_message(Ut::perc_replace(
				$this->_t('ReplaceTextEditFailed'),
				#'<code>' . Ut::html(Ut::shorten_string($target)) . '</code>',
				#'<code>' . Ut::html(Ut::shorten_string($replacement)) . '</code>'
			''), 'error');
			// 'masseditregex-badregex'
			//	. ' <b>' . Ut::html( $str_match ) . '</b>' );

			return false;
		}
	}

	return [$text, $changes];
};

/**
 * @return	list<string>
 */
$set_replacement = function (string $replacement): array
{
	$replace = explode("\n", $replacement);

	foreach ($replace as &$str)
	{
		// convert \n into a newline, \\n into \n, \\\n into \<newline>, etc.
		$str = preg_replace(
			[
				'/(^|[^\\\\])((\\\\)*)(\2)\\\\n/',
				'/(^|[^\\\\])((\\\\)*)(\2)n/'
			], [
			"\\1\\2\n",
			"\\1\\2n"
		], $str) ?? $str;
	}

	return $replace;
};

/**
 * @return	list<string>
 */
$set_target = function (string $target): array
{
	return explode("\n", trim($target));
};

$search_form = function (array $o) use ($tpl): void
{
	$filter			= Ut::array($o['filter'] ?? []);
	$category_ids	= array_values(array_map(Ut::integer(...), Ut::array($filter['category_ids'] ?? [])));

	$tpl->enter('search_');

	$tpl->target		= $o['target']			?: '';
	$tpl->replacement	= $o['replacement']		?: '';
	$tpl->pages			= $o['pages']			?: '';
	$tpl->tag			= $o['page'];
	$tpl->editpages		= $o['edit_pages'];
	$tpl->edittitles	= $o['edit_titles'];
	$tpl->editcomments	= $o['edit_comments'];
	$tpl->cancel		= true;

	// edit note
	if ($this->db->edit_summary)
	{
		$tpl->n_note		= $o['edit_note'];
	}

	// minor edit
	if ($this->page && $this->db->minor_edit)
	{
		$tpl->minor			= true;
		$tpl->minor_minor	= $o['minor_edit'];
	}

	if ($o['options'])
	{
		$tpl->options		= true;

		$tpl->enter('options_');

		$tpl->c_categories	= $this->show_category_form($this->page_lang, null, OBJECT_PAGE, false, false, $category_ids);

		if ($this->db->multilanguage)
		{
			$languages			= $this->_t_set('LanguageArray');
			$langs				= $this->http->available_languages();
			$tpl->l_selected	= $o['lang'] ? null : ' selected';

			foreach ($langs as $iso)
			{
				$tpl->l_o_iso	= $iso;
				$tpl->l_o_lang	= $languages[$iso];

				if ($iso == $o['lang'])
				{
					$tpl->l_o_selected	= ' selected';
				}
			}
		}

		$tpl->leave(); // options_
	}

	$tpl->leave(); // search_
};

$select_form = function (array $pages, array $pagination, int $tcount, int $max, array $o) use ($tpl, $replace_text, $set_replacement, $set_target): void
{
	$filter			= Ut::array($o['filter'] ?? []);
	$offset			= Ut::integer($pagination['offset'] ?? 0);
	$perpage		= Ut::integer($pagination['perpage'] ?? 0);

	$tpl->enter('select_');

	$tpl->replace		= true;
	$tpl->cancel		= true;

	if (count($pages) > 5)
	{
		$tpl->invert	= true;
	}

	$hidden = [
		'categories'		=> implode(',', Ut::string_array($filter['category_ids'] ?? [])),
		'edit_comments'		=> $o['edit_comments'],
		'edit_note'			=> $o['edit_note'],
		'edit_pages'		=> $o['edit_pages'],
		'edit_titles'		=> $o['edit_titles'],
		'lang'				=> $o['lang'],
		'minor_edit'		=> $o['minor_edit'],
		'pages'				=> $o['pages'],
		'replacement'		=> $o['replacement'],
		'tag'				=> $o['page'],
		'target'			=> $o['target'],
	];

	foreach ($hidden as $key => $value)
	{
		$tpl->hidden_name	= $key;
		$tpl->hidden_value	= $value;
	}

	if (trim(Ut::text($o['replacement'])) === '')
	{
		$tpl->warning_msg = $this->_t('ReplaceTextBlankWarning');
	}

	$this->add_html('header', '<link rel="stylesheet" href="' . $this->db->theme_url . 'css/diff.css">');
	$tpl->offset		= $offset + 1;
	$n_diff				= 0;
	$n					= 0;
	$delim				= 0;

	$tpl->enter('l_');

	foreach ($pages as $p)
	{
		$p		 = Ut::array($p);
		$page_id = Ut::integer($p['page_id'] ?? 0);
		$body	 = Ut::text($p['body'] ?? '');

		if (!$this->db->hide_locked || $this->has_access('read', $page_id))
		{
			$preview			= '';
			$array_replacement	= $set_replacement(Ut::text($o['replacement']));
			$array_target		= $set_target(Ut::text($o['target']));

			// generate preview
			if (($o['edit_pages'] || $o['edit_comments']) && $this->has_access('read', $page_id))
			{
				$replaced = $replace_text($array_target, $array_replacement, $body);

				// the replacement failed: the expression of the visitor is broken
				if ($replaced === false)
				{
					continue;
				}

				[$text, $changes] = $replaced;

				// using lib/php-diff library
				$diff = new Diff(explode("\n", $body), explode("\n", $text));

				// the compared versions are identical
				if ($diff->isIdentical())
				{
					continue;
				}

				$renderer	= new SideBySide();
				$preview	= $diff->render($renderer);
			}

			$n_diff++;
			$n++;
			$tpl->delim = $delim++;
			$this->sess->replace_set[] = $page_id;

			$tpl->enter('l_');

			$tpl->pageid	= $page_id;
			$tpl->link		= $this->link('/' . Ut::text($p['tag']), '', Ut::text(($o['title'] ? $p['title'] : $p['tag'])), '', false);
			$tpl->userlink	= $this->user_link(Ut::nullable_text($p['user_name']), false, false);
			$tpl->mtime		= $p['modified'];
			$tpl->psize		= $this->factor_multiples(Ut::text($p['page_size']), 'binary', true, true);

			if ($this->db->multilanguage)
			{
				$tpl->lang	= '- ' . Ut::text($p['page_lang']);
			}

			$tpl->category	= $this->get_categories($page_id, OBJECT_PAGE);
			$tpl->preview	= $preview;

			if ($p['comments'])
			{
				$tpl->comments_n	= $p['comments'];
			}

			$tpl->leave(); // l_
		}
	}

	unset($p);
	$tpl->leave(); // l_

	if ($n)
	{
		$batch_count	= $tcount > $perpage
			? Ut::text($perpage . ' / ') . $tcount
			: $tcount;

		$tpl->mark_diag	= Ut::perc_replace(
			$this->_t(($o['edit_pages'] || $o['edit_comments'] ? 'ReplaceTextPagesEdit' : 'ReplaceTextTitlesEdit')),
			'<code>' . Ut::html($o['msg_target']) . '</code>',
			'<code>' . Ut::html($o['msg_replacement']) . '</code>',
			'<strong>' . $n_diff . '</strong>');
		$tpl->emark		= true;
	}

	$tpl->leave(); // select_
};

// --------------------------------------------------------------------------------

// set defaults
$help			??= 0;
$lang			??= '';
$max			??= 50;	// (10 ... 100) overwritten by user settings
$options		??= 0;
$padding		??= 40;
$page			??= '/';
$title			??= 1;
$mute			??= 1;

if ($help)
{
	$tpl->help	= $this->help($info, 'admin_massregex');
	return;
}

if (!$this->is_admin())
{
	return;
}

$action			= Ut::text(($_POST['_action']			?? ''));
$categories		= Ut::text(($_POST['categories']		?? ''));
$edit_comments	= (bool)	($_POST['edit_comments']	?? 0);
$edit_pages		= (bool)	($_POST['edit_pages']		?? 1);
$edit_titles	= (bool)	($_POST['edit_titles']		?? 0);
$lang			= Ut::text(($_POST['lang']				?? $lang));
$page			= Ut::text(($_POST['page']				?? $page));
$pages			= (string)	trim(Ut::text(($_POST['pages']		?? '')));
$replacement	= (string)	trim(Ut::text(($_POST['replacement']	?? '')));
$target			= (string)	trim(Ut::text(($_POST['target']		?? '')));
$edit_note		= (string)	trim(Ut::text(($_POST['edit_note']	?? '')));
$minor_edit		= (bool)	($_POST['minor_edit']		?? 0);

$edit_note			= $this->sanitize_text_field($edit_note, true);
$max				= Ut::integer($max);

$show_search_form	= false;

// remove \r (body contains only \n)
$pages				= str_replace("\r\n", "\n", $pages);
$replacement		= str_replace("\r\n", "\n", $replacement);
$target				= str_replace("\r\n", "\n", $target);

$array_replacement	= $set_replacement($replacement);
$array_target		= $set_target($target);

// visualize line breaks in message sets
$msg_replacement	= str_replace("\n", '↵', $replacement);
$msg_target			= str_replace("\n", '↵', $target);

if ($lang && !$this->known_language($lang))
{
	$lang = '';
	$this->set_message($this->_t('FilterLangNotAvailable'));
}

// empty page parameter, use root not page context
$page			= $page ?: '/';
$tag			= $this->unwrap_link($page);

// category filter
$category_ids	= [];

if ($categories)
{
	$category_ids = explode(',', $categories);
}

foreach ($_POST as $key => $val)
{
	if (preg_match('/^category(\d+)$/', $key, $ids) && $val == 'set')
	{
		$category_ids[] = $ids[1];
	}
}

$o = [
	'edit_comments'		=> $edit_comments,
	'edit_note'			=> $edit_note,
	'edit_pages'		=> $edit_pages,
	'edit_titles'		=> $edit_titles,
	'filter' => [
		'category_ids'	=> $category_ids,
		'comments'		=> $edit_comments,
		'lang'			=> $lang,
		'pages'			=> $pages,
		'titles'		=> $edit_titles,
	],
	'lang'				=> $lang,
	'minor_edit'		=> $minor_edit,
	'msg_replacement'	=> $msg_replacement,
	'msg_target'		=> $msg_target,
	'options'			=> (bool) $options,
	'padding'			=> Ut::integer($padding),
	'page'				=> $page,
	'pages'				=> $pages,
	'replacement'		=> $replacement,
	'tag'				=> $tag,
	'target'			=> $target,
	'title'				=> $title,
];

$tpl->header = true;

// [C] replace target text with replacement
if ($action == 'replace_text')
{
	// return to form
	if (isset($_POST['back']))
	{
		$show_search_form = true;
	}
	else if (isset($_POST['replace']))
	{
		$mute = (bool) $mute; // TODO: add option to send only one email per batch if true

		// TODO: Is this realy useful for large strings?
		$edit_note = $edit_note ?: $this->sanitize_text_field(
			Ut::perc_replace(
				$this->_t('ReplaceTextEditSummary'),
				'' . Ut::shorten_string($msg_target) . '',
				'' . Ut::shorten_string($msg_replacement) . ''
			),
		true);

		$set = [];

		// keep currently selected list items
		if (isset($_POST['id']) && is_array($_POST['id']))
		{
			foreach ($_POST['id'] as $key => $val)
			{
				if (!in_array($val, $set) && !empty($val))
				{
					$set[] = Ut::integer($val);
				}
			}

			unset($key, $val);
		}

		// for next batch, keep excluded ids and ignore them (does not scale)
		$this->sess->replace_unset	= array_values(array_unique(array_diff($this->sess->replace_set, $set)));

		if ($count = count($set))
		{
			foreach ($set as $page_id)
			{
				$p = $this->load_page('', $page_id) ?? [];

				// the page is gone: the visitor cannot change it any more
				if (!$p)
				{
					continue;
				}

				// TODO: add error message if replace_text returns false and continue if neighter page nor title is true, default
				if ($edit_pages || $edit_comments)
				{
					$replaced = $replace_text($array_target, $array_replacement, Ut::text($p['body']));

					if ($replaced !== false)
					{
						$p['body'] = $replaced[0];
					}
				}

				// discards anything beyond 250 bytes (title field)
				if ($edit_titles)
				{
					$replaced = $replace_text($array_target, $array_replacement, Ut::text($p['title']));

					if ($replaced !== false)
					{
						$p['title'] = $replaced[0];
					}
				}

				// mark as processed (prevents possible re-match via regex)
				$this->sess->replace_unset[] = Ut::integer($p['page_id']);

				$this->save_page(Ut::text($p['tag']), Ut::text($p['body']), Ut::text($p['title']), $edit_note, $minor_edit, 0, Ut::integer($p['comment_on_id']), 0, Ut::text($p['page_lang']), $mute);
			}

			sort($this->sess->replace_unset);
			unset($p, $this->sess->replace_set);

			$this->set_message(
				Ut::perc_replace(
					$this->_t('ReplaceTextSuccess'),
					'<code>' . Ut::html($msg_target) . '</code>',
					'<code>' . Ut::html($msg_replacement) . '</code>',
					$count),
				'success');
		}

		// reload selection form with remaining matches, use cancel button to reset form
		$action = 'replace_text';
	}
}

// [B] show target matches for replacement selection
if ($action == 'select_pages')
{
	$error = null;

	if (!$edit_pages && !$edit_comments && !$edit_titles)
	{
		$error = ['ReplaceTextNoOption', 'hint'];
	}
	else if ($target == $replacement)
	{
		$error = ['ReplaceTextNoDifference', 'hint'];
	}
	else if ($edit_titles && max(strlen($target), strlen($replacement)) > 200)
	{
		$error = ['ReplaceTextTitleTooBig', 'error'];
	}

	if ($error)
	{
		$tpl->message		= $this->show_message($this->_t($error[0]), $error[1], false);
		$show_search_form	= true;
	}
	else if (mb_strlen($target) >= 3)
	{
		// search for target matches
		[$pages, $pagination, $tcount] = $search_text($tag, Ut::integer($max), $o['filter']);
		$tcount = Ut::integer($tcount);

		if ($pages)
		{
			$select_form($pages, $pagination, $tcount, Ut::integer($max), $o);
		}
		else
		{
			if ($edit_pages || $edit_comments)
			{
				$msg = 'ReplaceTextNoMatch';
			}
			else
			{
				$msg = 'ReplaceTextNoTitleMatch';
			}

			$tpl->message = $this->show_message(
				Ut::perc_replace(
					$this->_t($msg),
					'<code>' . Ut::html($msg_target) . '</code>'),
				'note', false);

			$show_search_form = true;
		}
	}
}
else
{
	$show_search_form = true;
}

// [A] search & replace form
if ($show_search_form)
{
	unset(
		$this->sess->replace_set,
		$this->sess->replace_unset);

	$search_form($o);
}
