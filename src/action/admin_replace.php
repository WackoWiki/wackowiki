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
 *
 * @phpstan-type ReplacePage array{
 *     page_id: int,
 *     owner_id: int,
 *     user_id: int,
 *     tag: string,
 *     title: string,
 *     created: string,
 *     modified: string,
 *     body: string,
 *     comment_on_id: int,
 *     page_lang: string,
 *     page_size: int,
 *     comments: int,
 *     user_name: string|null,
 *     owner_name: string|null
 * }
 * @phpstan-type ReplaceFilter array{
 *     category_ids: list<int>,
 *     comments: bool,
 *     lang: string,
 *     pages: bool,
 *     titles: bool
 * }
 * @phpstan-type ReplaceOptions array{
 *     edit_comments: bool,
 *     edit_note: string,
 *     edit_pages: bool,
 *     edit_titles: bool,
 *     filter: ReplaceFilter,
 *     lang: string,
 *     minor_edit: bool,
 *     msg_replacement: string,
 *     msg_target: string,
 *     options: bool,
 *     padding: int,
 *     page: string,
 *     replacement: string,
 *     tag: string,
 *     target: string,
 *     title: bool,
 *     use_regex: bool
 * }
 */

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
	Replace edit allows administrators to do a global string find-and-replace on all the content pages of a wiki.

Usage:
	{{admin_replace}}

Options:
	[page="PageName"]
	[options=1]
	[lang="en"]
	[mute=1]
	[max=Number]
EOD;

/**
 * @param array<string, mixed> $row
 * @return ReplacePage
 */
$action_result_row = static function (array $row): array
{
	return [
		'page_id'		=> Ut::integer($row['page_id'] ?? null),
		'owner_id'		=> Ut::integer($row['owner_id'] ?? null),
		'user_id'		=> Ut::integer($row['user_id'] ?? null),
		'tag'			=> Ut::text($row['tag'] ?? null),
		'title'			=> Ut::text($row['title'] ?? null),
		'created'		=> Ut::text($row['created'] ?? null),
		'modified'		=> Ut::text($row['modified'] ?? null),
		'body'			=> Ut::text($row['body'] ?? null),
		'comment_on_id'	=> Ut::integer($row['comment_on_id'] ?? null),
		'page_lang'		=> Ut::text($row['page_lang'] ?? null),
		'page_size'		=> Ut::integer($row['page_size'] ?? null),
		'comments'		=> Ut::integer($row['comments'] ?? null),
		'user_name'		=> Ut::nullable_text($row['user_name'] ?? null),
		'owner_name'		=> Ut::nullable_text($row['owner_name'] ?? null),
	];
};

$normalize_filter = static function (array $filter): array
{
	$category_ids = [];

	foreach (Ut::array($filter['category_ids'] ?? null) as $category_id)
	{
		$category_ids[] = Ut::integer($category_id);
	}

	return [
		'category_ids'	=> $category_ids,
		'comments'		=> Ut::flag($filter['comments'] ?? null),
		'lang'			=> Ut::text($filter['lang'] ?? null),
		'pages'			=> Ut::flag($filter['pages'] ?? null),
		'titles'		=> Ut::flag($filter['titles'] ?? null),
	];
};

$normalize_options = static function (array $options) use ($normalize_filter): array
{
	return [
		'edit_comments'	=> Ut::flag($options['edit_comments'] ?? null),
		'edit_note'		=> Ut::text($options['edit_note'] ?? null),
		'edit_pages'		=> Ut::flag($options['edit_pages'] ?? null),
		'edit_titles'	=> Ut::flag($options['edit_titles'] ?? null),
		'filter'			=> $normalize_filter(Ut::array($options['filter'] ?? null)),
		'lang'			=> Ut::text($options['lang'] ?? null),
		'minor_edit'		=> Ut::flag($options['minor_edit'] ?? null),
		'msg_replacement'	=> Ut::text($options['msg_replacement'] ?? null),
		'msg_target'		=> Ut::text($options['msg_target'] ?? null),
		'options'		=> Ut::flag($options['options'] ?? null),
		'padding'		=> Ut::integer($options['padding'] ?? null),
		'page'			=> Ut::text($options['page'] ?? null),
		'replacement'	=> Ut::text($options['replacement'] ?? null),
		'tag'			=> Ut::text($options['tag'] ?? null),
		'target'		=> Ut::text($options['target'] ?? null),
		'title'			=> Ut::flag($options['title'] ?? null),
		'use_regex'		=> Ut::flag($options['use_regex'] ?? null),
	];
};

/**
 * @param string			$target
 * @param string			$tag
 * @param bool			$use_regex
 * @param int				$limit
 * @param ReplaceFilter	$filter
 * @param bool			$deleted
 *
 * @return array{0: list<ReplacePage>, 1: array{offset: int, text: string|false, limit: string, perpage: int}, 2: int}
 */
$search_text = function (string $target, string $tag, bool $use_regex, int $limit, array $filter = [], bool $deleted = false) use ($action_result_row, $normalize_filter)
{
	$filter			= $normalize_filter($filter);
	$category_ids	= $filter['category_ids'];
	$lang			= $filter['lang'];
	$comments		= $filter['comments'];
	$pages			= $filter['pages'];
	$titles			= $filter['titles'];
	$prefix			= $this->prefix;
	$match			= '';

	// choose match scope
	if (($pages || $comments) && $titles)
	{
		$match =
			($use_regex
				? '(' . $this->db->regexp('CAST(a.body AS ' . $this->db->binary() . ')', $target) . ' ' .
				  'OR ' . $this->db->regexp('CAST(a.title AS ' . $this->db->binary() . ')', $target) . ') '
				: '(CAST(a.body AS '	. $this->db->binary() . ') LIKE '	. $this->db->q('%' . $target . '%') . ' ' .
				  'OR CAST(a.title AS '	. $this->db->binary() . ') LIKE '	. $this->db->q('%' . $target . '%') . ') '
		);
	}
	else if ($pages || $comments)
	{
		$match =
			($use_regex
				? '(' . $this->db->regexp('CAST(a.body AS ' . $this->db->binary() . ')', $target) . ') '
				: '(CAST(a.body AS ' . $this->db->binary() . ') LIKE '	. $this->db->q('%' . $target . '%') . ') '
			);
	}
	else if ($titles)
	{
		$match =
			($use_regex
				? '(' . $this->db->regexp('CAST(a.title AS ' . $this->db->binary() . ')', $target) . ') '
				: '(CAST(a.title AS ' . $this->db->binary() . ') LIKE '	. $this->db->q('%' . $target . '%') . ') '
		);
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

	$count_row = $this->db->load_single(
		'SELECT COUNT(a.page_id) AS n ' .
		'FROM ' . $prefix . 'page a ' .
		$selector, true) ?? [];
	$count = Ut::integer($count_row['n'] ?? 0);

	$pagination = $this->pagination($count, $limit);

	// load search results
	$result_rows = $this->db->load_all(
		'SELECT a.page_id, a.owner_id, a.user_id, a.tag, a.title, a.created, a.modified, a.body, a.comment_on_id, a.page_lang, a.page_size, a.comments,
			u.user_name, o.user_name as owner_name ' .
		'FROM ' . $prefix . 'page a ' .
			'LEFT JOIN ' . $prefix . 'user u ON (a.user_id = u.user_id) ' .
			'LEFT JOIN ' . $prefix . 'user o ON (a.owner_id = o.user_id) ' .
		$selector .
		'ORDER BY a.tag ' .
		$pagination['limit']);
	$results = [];
	$page_ids = [];

	foreach ($result_rows as $result)
	{
		$page = $action_result_row($result);
		$results[] = $page;
		$this->cache_page($page, true);
		$page_ids[] = $page['page_id'];
		$this->page_id_cache[$page['tag']] = $page['page_id'];
	}

	if (!empty($page_ids))
	{
		$this->preload_acl($page_ids);
		$this->preload_categories($page_ids);
	}

	return [$results, $pagination, $count];
};

$replace_text = function (string $target, string $replacement, string $text, bool $use_regex): string|false
{
	if ($use_regex)
	{
		$new_text =  preg_replace('/' . $target . '/Uu', "$replacement", $text, -1, $num_matches);
	}
	else
	{
		$new_text = str_replace($target, $replacement, $text, $num_matches);
	}

	if ($new_text !== null && $num_matches > 0)
	{
		return $new_text;
	}
	else
	{
		// replace text failed
		$this->set_message($this->_t('ReplaceTextEditFailed') . ': ' .
			Ut::perc_replace(
				$this->_t('ReplaceTextEditSummary'),
				'<code>' . Ut::html(Ut::shorten_string($target)) . '</code>',
				'<code>' . Ut::html(Ut::shorten_string($replacement)) . '</code>'), 'error');
	}

	return false;
};

$space_to_nbsp = function (string $message): string
{
	$msg = Ut::html($message);

	$msg = preg_replace('/^ /m',	NBSP . ' ', $msg) ?? $msg;
	$msg = preg_replace('/ $/m',	' ' . NBSP, $msg) ?? $msg;
	$msg = preg_replace('/ {2}/',	NBSP . ' ', $msg) ?? $msg;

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

		$context			.= preg_replace($target_str, '<code>\0</code>', $snippet) ?? '';
		$context			.= $space_to_nbsp($context_after);
	}

	$context = str_replace("\n", '↵', $context);

	return $context;
};

/**
 * @param ReplaceOptions $o
 */
$search_form = function (array $o) use ($tpl, $normalize_options)
{
	$o					= $normalize_options($o);
	$category_ids		= $o['filter']['category_ids'];

	$tpl->enter('search_');

	$tpl->target		= $o['target'];
	$tpl->replacement	= $o['replacement'];
	$tpl->regex			= $o['use_regex'];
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
			$langs				= $this->http->available_languages();
			$tpl->l_selected	= $o['lang'] ? null : ' selected';

			foreach ($langs as $iso)
			{
				$tpl->l_o_iso	= $iso;
				$tpl->l_o_lang	= $this->language_name($iso);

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

/**
 * @param list<ReplacePage> $pages
 * @param array{offset: int, text: string|false, limit: string, perpage: int} $pagination
 * @param int $tcount
 * @param int $max
 * @param ReplaceOptions $o
 */
$select_form = function (array $pages, array $pagination, int $tcount, int $max, array $o) use ($tpl, $search_text, $extract_context, $normalize_options, $action_result_row)
{
	$o					= $normalize_options($o);
	$pagination			= [
		'offset'	=> Ut::integer($pagination['offset'] ?? null),
		'text'		=> Ut::nullable_text($pagination['text'] ?? null),
		'limit'		=> Ut::text($pagination['limit'] ?? null),
		'perpage'	=> Ut::integer($pagination['perpage'] ?? null),
	];

	$tpl->enter('select_');

	$tpl->replace		= true;
	$tpl->cancel		= true;

	if (count($pages) > 5)
	{
		$tpl->invert	= true;
	}

	$hidden = [
		'categories'		=> implode(',', $o['filter']['category_ids']),
		'edit_comments'		=> $o['edit_comments'],
		'edit_note'			=> $o['edit_note'],
		'edit_pages'		=> $o['edit_pages'],
		'edit_titles'		=> $o['edit_titles'],
		'lang'				=> $o['lang'],
		'minor_edit'		=> $o['minor_edit'],
		'replacement'		=> $o['replacement'],
		'tag'				=> $o['page'],
		'target'			=> $o['target'],
		'use_regex'			=> $o['use_regex'],
	];

	foreach ($hidden as $key => $value)
	{
		$tpl->hidden_name	= $key;
		$tpl->hidden_value	= $value;
	}

	if (trim($o['replacement']) === '')
	{
		$tpl->warning_msg = $this->_t('ReplaceTextBlankWarning');
	}
	else
	{
		[, , $rcount] = $search_text($o['replacement'], $o['tag'], $o['use_regex'], $max, $o['filter']);

		if ($rcount > 0)
		{
			$tpl->warning_msg = Ut::perc_replace(
				$this->_t('ReplaceTextWarning'),
				$rcount,
				'<code>' . Ut::html($o['msg_replacement']) . '</code>');
		}
	}

	$tpl->offset		= $pagination['offset'] + 1;

	$tpl->enter('l_');

	$n	= 0;

	foreach (Ut::array($pages) as $n => $raw_page)
	{
		if (!is_array($raw_page))
		{
			continue;
		}

		$p = $action_result_row(Ut::string_array($raw_page));

		if (!$this->db->hide_locked || $this->has_access('read', $p['page_id']))
		{
			$tpl->delim = $n++;

			$preview	= '';

			// generate preview
			if (($o['edit_pages'] || $o['edit_comments']) && $this->has_access('read', $p['page_id']))
			{
				$preview	= $extract_context($p['body'], $o['target'], $o['use_regex'], $o['padding']);
			}

			$this->sess->replace_set ??= [];
			$this->sess->replace_set[] = $p['page_id'];

			$tpl->enter('l_');

			$tpl->pageid	= $p['page_id'];
			$tpl->link		= $this->link('/' . $p['tag'], '', ($o['title'] ? $p['title'] : $p['tag']), '', false);
			$tpl->userlink	= $this->user_link($p['user_name'], false, false);
			$tpl->mtime		= $p['modified'];
			$tpl->psize		= $this->factor_multiples($p['page_size'], 'binary', true, true);

			if ($this->db->multilanguage)
			{
				$tpl->lang	= '- ' . $p['page_lang'];
			}

			$tpl->category	= $this->get_categories($p['page_id'], OBJECT_PAGE);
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
		$batch_count	= $tcount > $pagination['perpage']
			? $pagination['perpage'] . ' / ' . $tcount
			: $tcount;

		$tpl->mark_diag	= Ut::perc_replace(
			$this->_t(($o['edit_pages'] || $o['edit_comments'] ? 'ReplaceTextPagesEdit' : 'ReplaceTextTitlesEdit')),
			'<code>' . Ut::html($o['msg_target']) . '</code>',
			'<code>' . Ut::html($o['msg_replacement']) . '</code>',
			'<strong>' . $batch_count . '</strong>');
		$tpl->emark		= true;
	}

	$tpl->leave(); // select_
};

// --------------------------------------------------------------------------------

// set defaults
$help			??= 0;
$lang			= Ut::text($lang ?? '');
$max			= Ut::integer($max ?? 50);	// (10 ... 100)
$options		= Ut::flag($options ?? 0);
$padding		= Ut::integer($padding ?? 40);
$page			= Ut::text($page ?? '/');
$title			= Ut::flag($title ?? 1);
$mute			= Ut::flag($mute ?? 1);

if ($help)
{
	$tpl->help	= $this->help($info, 'admin_replace');
	return;
}

if (!$this->is_admin())
{
	return;
}

$action			= Ut::text($_POST['_action'] ?? '');
$categories		= Ut::text($_POST['categories'] ?? '');
$edit_comments	= Ut::flag($_POST['edit_comments'] ?? 0);
$edit_pages		= Ut::flag($_POST['edit_pages'] ?? 0);
$edit_titles	= Ut::flag($_POST['edit_titles'] ?? 0);
$lang			= Ut::text($_POST['lang'] ?? $lang);
$page			= Ut::text($_POST['page'] ?? $page);
$replacement	= trim(Ut::text($_POST['replacement'] ?? ''));
$target			= trim(Ut::text($_POST['target'] ?? ''));
$use_regex		= Ut::flag($_POST['use_regex'] ?? 0);
$edit_note		= trim(Ut::text($_POST['edit_note'] ?? ''));
$minor_edit		= Ut::flag($_POST['minor_edit'] ?? 0);

$edit_note			= $this->sanitize_text_field($edit_note, true);
$show_search_form	= false;

// remove \r (body contains only \n)
$replacement		= str_replace("\r\n", "\n", $replacement);
$target				= str_replace("\r\n", "\n", $target);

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
	$category_ids = array_map(static fn (string $id): int => Ut::integer($id), explode(',', $categories));
}

foreach ($_POST as $key => $val)
{
	if (preg_match('/^category(\d+)$/', $key, $ids) && $val == 'set')
	{
		$category_ids[] = Ut::integer($ids[1]);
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
		'pages'			=> $edit_pages,
		'titles'		=> $edit_titles,
	],
	'lang'				=> $lang,
	'minor_edit'		=> $minor_edit,
	'msg_replacement'	=> $msg_replacement,
	'msg_target'		=> $msg_target,
	'options'			=> (bool) $options,
	'padding'			=> (int) $padding,
	'page'				=> $page,
	'replacement'		=> $replacement,
	'tag'				=> $tag,
	'target'			=> $target,
	'title'				=> $title,
	'use_regex'			=> $use_regex,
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
		$post_ids = $_POST['id'] ?? [];

		if (is_array($post_ids))
		{
			foreach ($post_ids as $val)
			{
				$page_id = Ut::integer($val);

				if (!in_array($page_id, $set, true) && $page_id !== 0)
				{
					$set[] = $page_id;
				}
			}
		}

		// for next batch, keep excluded ids and ignore them (does not scale)
		$replace_set = $this->sess->replace_set ?? [];
		$this->sess->replace_unset	= array_values(array_unique(array_diff($replace_set, $set)));

		if ($count = count($set))
		{
			foreach ($set as $page_id)
			{
				$p = $action_result_row($this->load_page('', $page_id) ?? []);

				// TODO: add error message if replace_text returns false and continue if neighter page nor title is true, default
				if ($edit_pages || $edit_comments)
				{
					$p['body'] = $replace_text($target, $replacement, $p['body'], $use_regex) ?: $p['body'];
				}

				// discards anything beyond 250 bytes (title field)
				if ($edit_titles)
				{
					$p['title'] = $replace_text($target, $replacement, $p['title'], $use_regex) ?: $p['title'];
				}

				// mark as processed (prevents possible re-match via regex)
				if ($use_regex)
				{
					$this->sess->replace_unset[] = $p['page_id'];
				}

				$this->save_page($p['tag'], $p['body'], $p['title'], $edit_note, $minor_edit, 0, $p['comment_on_id'], 0, $p['page_lang'], $mute);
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

	$edit_something	= $edit_pages || $edit_comments || $edit_titles;

	if (!$edit_something)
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
		[$pages, $pagination, $tcount] = $search_text($target, $tag, $use_regex, $max, $o['filter']);

		if ($pages)
		{
			$select_form($pages, $pagination, $tcount, $max, $o);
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
