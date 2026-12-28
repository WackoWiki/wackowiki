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
 TODO:
 - put target with regex data in session
 - improve search, possibly merge with search action
 - allow binary search only for registered users (?)
 */

$info = <<<EOD
Description:
	binary search allows users to do a string search using exact or regex search

Usage:
	{{search_binary}}

Options:
	[page="PageName"]
	[options=1]
	[lang="en"]
	[max=Number]
EOD;

// functions
$search_text = function (string $target, string $tag, bool $use_regex, int $limit, array $filter = [], bool $deleted = false): array
{
	$category_ids	= Ut::string_array($filter['category_ids'] ?? []);
	$lang			= Ut::nullable_text($filter['lang'] ?? null);
	$comments		= Ut::flag($filter['comments'] ?? false);
	$pages			= Ut::flag($filter['pages'] ?? false);
	$titles			= Ut::flag($filter['titles'] ?? false);
	$prefix			= $this->prefix;
	$match			= '';

	$body = 'CAST(a.body AS ' . $this->db->binary() . ')';
	$title = 'CAST(a.title AS ' . $this->db->binary() . ')';
	$body_match = $use_regex
		? $this->db->regexp($body, $target)
		: $body . ' LIKE ' . $this->db->q('%' . $target . '%');
	$title_match = $use_regex
		? $this->db->regexp($title, $target)
		: $title . ' LIKE ' . $this->db->q('%' . $target . '%');

	// choose match scope
	if (($pages || $comments) && $titles)
	{
		$match = '(' . $body_match . ' OR ' . $title_match . ') ';
	}
	else if ($pages || $comments)
	{
		$match = '(' . $body_match . ') ';
	}
	else if ($titles)
	{
		$match = '(' . $title_match . ') ';
	}
	else
	{
		// no scope: the search does not match anything
		return [[], [], 0];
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
				? 'AND a.page_lang = ' . $this->db->q(Ut::nullable_text($lang)) . ' '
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
	$pagination = $this->pagination($tcount, $limit, 'p',
		#							  ['target'			=> $target]
		#+
		  (!empty($lang)			? ['lang'			=> $lang]			: [])
		+ (!empty($category_ids)	? ['category_id'	=> $category_ids]	: [])
		+ (!empty($comments)		? ['comments'		=> $comments]		: [])
		+ (!empty($lang)			? ['lang'			=> $lang]			: [])
		+ (!empty($titles)			? ['titles'			=> $titles]			: [])
		+ (!empty($pages)			? ['pages'			=> $pages]			: [])
		+ (!empty($use_regex)		? ['use_regex'		=> $use_regex]		: []));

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

	$page_ids = [];

	foreach ($results as $result)
	{
		$this->cache_page($result, true);
		$page_ids[] = Ut::integer($result['page_id'] ?? 0);
	}

	if (!empty($page_ids))
	{
		$this->preload_acl($page_ids);
		$this->preload_categories($page_ids);
	}

	return [$results, $pagination, $tcount];
};

$space_to_nbsp = function (string $message): string
{
	$msg = Ut::html($message);

	$msg = preg_replace('/^ /m',	NBSP . ' ', $msg) ?? $msg;
	$msg = preg_replace('/ $/m',	' ' . NBSP, $msg) ?? $msg;
	$msg = preg_replace('/  /',		NBSP . ' ', $msg) ?? $msg;

	return $msg;
};

/**
 * Remove bytes that represent an incomplete Unicode character
 * at the end of string (e.g. bytes of the char are missing)
 */
$remove_bad_char_last = function (string $string): string
{
	if ($string != '')
	{
		$char	= ord($string[strlen($string) - 1]);
		$match	= [];

		if ($char >= 0xc0)
		{
			// got only the first byte of a multibyte char; remove it
			$string = substr($string, 0, -1);
		}
		else if ($char >= 0x80 &&
			// use the /s modifier so (.*) also matches newlines
			preg_match('/^(.*)(?:[\xe0-\xef][\x80-\xbf]|' .
				'[\xf0-\xf7][\x80-\xbf]{1,2})$/s', $string, $match)
		)
		{
			// chopped in the middle of a character; remove it
			$string = $match[1];
		}
	}

	return $string;
};

/**
 * Remove bytes that represent an incomplete Unicode character
 * at the start of string (e.g. bytes of the char are missing)
 */
$remove_bad_char_first = function (string $string): string
{
	if ($string != '')
	{
		$char = ord($string[0]);

		if ($char >= 0x80 && $char < 0xc0)
		{
			// chopped in the middle of a character; remove the whole thing
			$string = preg_replace('/^[\x80-\xbf]+/', '', $string) ?? $string;
		}
	}

	return $string;
};

/**
 * Truncate a string to a specified length in bytes, appending an optional
 * string (e.g. for ellipsis)
 */
$truncate_string = function (string $string, int $length = 80, string $ellipsis = '...') use ($remove_bad_char_first, $remove_bad_char_last): string
{
	if (strlen($string) <= abs($length))
	{
		return $string;
	}

	if ($length == 0)
	{
		return $ellipsis;
	}

	if ($length > 0)
	{
		$string = substr($string, 0, $length); // text...
		$string = $remove_bad_char_last($string);
		$string = rtrim($string) . $ellipsis;
	}
	else
	{
		$string = substr($string, $length); // ...text
		$string = $remove_bad_char_first($string);
		$string = $ellipsis . ltrim($string);
	}

	return $string;
};

$extract_context = function (string $text, string $target, bool $use_regex = false, int $padding = 40) use ($space_to_nbsp, $truncate_string): string
{
	// get all indexes
	if ($use_regex)
	{
		$target_q	= str_replace('/', "\\/", $target);
		$target_str	= "/$target_q/Uu";
	}
	else
	{
		$target_q	= preg_quote($target, '/');
		$target_str	= "/$target_q/u";
	}

	preg_match_all($target_str, $text, $matches, PREG_OFFSET_CAPTURE);

	$pos	= $matches[0] ?? [];
	$cuts	= [];

	// [0] => matched string, [1] => offset
	for ($i = 0; $i < count($pos); $i++)
	{
		$index	= $pos[$i][1];
		$len	= strlen($pos[$i][0]);

		// merge to the next if possible
		while (isset($pos[$i + 1][1]))
		{
			if ($pos[$i + 1][1] < $index + $len + $padding * 2)
			{
				$len += $pos[$i + 1][1] - $pos[$i][1];
				$i++;
			}
			else
			{
				// can't merge, exit the inner loop
				break;
			}
		}

		$cuts[] = [$index, $len];
	}

	if (!$use_regex)
	{
		$target_q	= preg_quote($space_to_nbsp($target), '/');
		$target_str	= "/$target_q/u";
	}

	$context = '';

	foreach ($cuts as $cut)
	{
		[$index, $len, ]	= $cut;
		$context_before		= substr($text, 0, $index);
		$context_after		= substr($text, $index + $len);

		$context_before		= $truncate_string($context_before, -$padding);
		$context_after		= $truncate_string($context_after, $padding);

		$context			.= $space_to_nbsp($context_before);
		$snippet			=  $space_to_nbsp(substr($text, $index, $len));

		$context			.= preg_replace($target_str, '<code>\0</code>', $snippet) ?? $snippet;
		$context			.= $space_to_nbsp($context_after);
	}

	$context = str_replace("\n", '↵', $context);

	return $context;
};

$search_form = function (array $o) use ($tpl): void
{
	$filter			= Ut::array($o['filter'] ?? []);
	$category_ids	= array_values(array_map(Ut::integer(...), Ut::array($filter['category_ids'] ?? [])));

	$tpl->enter('search_');

	$tpl->target		= $o['target'];
	$tpl->regex			= $o['use_regex'];
	$tpl->tag			= $o['page'];
	$tpl->pages			= $o['pages'];
	$tpl->titles		= $o['titles'];
	$tpl->comments		= $o['comments'];
	$tpl->cancel		= true;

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

$show_matches = function (array $pages, array $pagination, int $tcount, int $max, array $o) use ($tpl, $extract_context): void
{
	$offset			= Ut::integer($pagination['offset'] ?? 0);
	$perpage		= Ut::integer($pagination['perpage'] ?? 0);

	$tpl->enter('matches_');

	if (count($pages) > 5)
	{
		$tpl->invert	= true;
	}

	$tpl->offset			= $offset + 1;
	$tpl->pagination_text	= $pagination['text'];
	$tpl->enter('l_');

	$n			= 0;
	$replace_set	= [];

	foreach ($pages as $p)
	{
		$p = Ut::array($p);
		$page_id = Ut::integer($p['page_id'] ?? 0);

		if (!$this->db->hide_locked || $this->has_access('read', $page_id))
		{
			$preview	= '';

			// generate preview
			if ((Ut::flag($o['pages'] ?? false) || Ut::flag($o['comments'] ?? false)) && $this->has_access('read', $page_id))
			{
				$preview	= $extract_context(
					Ut::text($p['body'] ?? ''),
					Ut::text($o['target'] ?? ''),
					Ut::flag($o['use_regex'] ?? false),
					Ut::integer($o['padding'] ?? 0));
			}

			$replace_set[] = $page_id;

			$tpl->enter('l_');

			$tpl->delim		= $n++;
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

	// the list of the pages that the visitor has chosen
	$this->sess->replace_set = $replace_set;

	if ($n)
	{
		$batch_count	= $tcount > $perpage
			? Ut::text($perpage . ' / ') . $tcount
			: $tcount;

		$tpl->mark_diag		= $this->_t('SearchResults');
		$tpl->mark_phrase	= $o['msg_target'];
		$tpl->mark_count	= $tcount;	// TODO: count only accessible results
		$tpl->emark			= true;
	}

	$tpl->leave(); // matches_
};

// --------------------------------------------------------------------------------

// set defaults
$help			??= 0;
$lang			??= '';
$max			??= 50;	// (10 ... 100)
$options		??= 0;
$padding		??= 40;
$page			??= '/';
$title			??= 1;

if ($help)
{
	$tpl->help	= $this->help($info, 'search_binary');
	return;
}

// allow binary search only for registered users
if (!$this->get_user())
{
	return;
}

$categories		= Ut::text(($_POST['categories']		?? ($_GET['categories']		?? '')));
$comments		= (bool)	($_POST['comments']			?? ($_GET['comments']		?? 0));
$pages			= (bool)	($_POST['pages']			?? ($_GET['pages']			?? 0));
$titles			= (bool)	($_POST['titles']			?? ($_GET['titles']			?? 0));
$lang			= Ut::text(($_POST['lang']				?? ($_GET['lang']			?? $lang)));
$page			= Ut::text(($_POST['page']				?? ($_GET['page']			?? $page)));

$max				= is_numeric($max) ? (int) $max : 50;

#$target			= (string)	trim(($_POST['target']		?? ($_GET['target']			?? '')));

$post_target	= $_POST['target'] ?? null;
$target			= is_string($post_target) ? trim($post_target) : '';
#$phrase || $phrase = trim(($_GET['phrase'] ?? ''));

$use_regex		= (bool)	($_POST['use_regex']		?? ($_GET['use_regex']		?? 0));

$show_search_form	= false;

// remove \r (body contains only \n)
$target				= str_replace("\r\n", "\n", $target);

// visualize line breaks in message sets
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
	'comments'			=> $comments,
	'pages'				=> $pages,
	'titles'			=> $titles,
	'filter' => [
		'category_ids'	=> $category_ids,
		'comments'		=> $comments,
		'lang'			=> $lang,
		'pages'			=> $pages,
		'titles'			=> $titles,
	],
	'lang'				=> $lang,
	'msg_target'		=> $msg_target,
	'options'			=> (bool) $options,
	'padding'			=> Ut::integer($padding),
	'page'				=> $page,
	'tag'				=> $tag,
	'target'			=> $target,
	'title'				=> $title,
	'use_regex'			=> $use_regex,
];

// [B] show search matches
if ($target)
{
	$error = null;

	if (!$pages && !$comments && !$titles)
	{
		$error = ['SearchInNoOption', 'hint'];
	}

	if ($error)
	{
		$tpl->message		= $this->show_message($this->_t($error[0]), $error[1], false);
		$show_search_form	= true;
	}
	else if (mb_strlen($target) >= 3)
	{
		// search for target matches
		[$pages, $pagination, $tcount] = $search_text($target, $tag, $use_regex, Ut::integer($max), $o['filter']);
		$tcount = Ut::integer($tcount);

		if ($pages)
		{
			$show_matches($pages, $pagination, $tcount, Ut::integer($max), $o);
		}
		else
		{
			if ($o['pages'] || $o['comments'])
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

// [A] search form
if ($show_search_form)
{
	$search_form($o);
}
