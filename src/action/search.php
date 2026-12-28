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

// TODO:
// - too much loose ends, read thoroughly and refactor
// - search also for attachments

$info = <<<EOD
Description:
	Searches the content of the Wiki.

	Use [page="/"] to search all clusters.

Usage:
	{{search}}

Options:
	[phrase="Term"]
	[page="PageName"]
	[topic=1]
	[options=1]
	[lang="en"]
	[form=1]
	[hl_simple=1]
	[max=10]	
		overwrites system default value
	[nomark=1]
	[style=one of ("br","ul","ol","comma") ]
	[scope=one of ("pages", "all")]
EOD;

$full_text_search = /**
 * @param string $phrase
 * @param string $tag
 * @param int|null $limit
 * @param bool $scope
 * @param array{category_id: int, lang: string} $filter
 * @param bool $deleted
 * @return array{list<array<string, mixed>>, array, int}
 */
function (string $phrase, string $tag, ?int $limit, bool $scope, array $filter = [], bool $deleted = false)
{
	$prefix			= $this->prefix;

	// The filter of the search holds the category and the language of the
	// visitor: the values of the filter must not be lost.
	$category_id	= Ut::integer(($filter['category_id'] ?? 0));
	$lang			= Ut::text(($filter['lang'] ?? ''));

	// Escape the phrase for FTS5 MATCH: wrap in double quotes and escape internal quotes
	$fts_phrase = '"' . str_replace('"', '""', $phrase) . '"';

	$is_pgsql = $this->db->db_driver === 'pgsql';
	$pg_vector = "to_tsvector('simple', coalesce(a.title, '') || ' ' || coalesce(a.body, ''))";
	$pg_query = "websearch_to_tsquery('simple', " . $this->db->q(Ut::nullable_text($phrase)) . ')';
	$pg_match = $pg_vector . ' @@ ' . $pg_query;
	$pg_score = 'ts_rank(' . $pg_vector . ', ' . $pg_query . ')';

	$selector =
		($category_id
			? 'LEFT JOIN ' . $prefix . 'category_assignment ca ON (a.page_id = ca.object_id) '
			: '') .
		($tag
			? 'LEFT JOIN ' . $prefix . 'page b ON (a.comment_on_id = b.page_id) '
			: '') .
		(!$this->db->is_sqlite
			? 	''
			: 	'LEFT JOIN (
					SELECT rowid
					FROM ' . $prefix . 'page_fts
					WHERE ' . $prefix . 'page_fts MATCH ' . $this->db->q($fts_phrase) . '
				) f ON a.page_id = f.rowid '
		) .
		'WHERE (' .
			($is_pgsql
				? '(' . $pg_match . ' ' .
					'OR lower(a.title) LIKE lower('			. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
					'OR lower(a.tag) LIKE lower('			. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
					'OR lower(a.description) LIKE lower('	. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
					'OR lower(a.keywords) LIKE lower('		. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
					') '
				: (!$this->db->is_sqlite
					? '(MATCH
							(a.body) AGAINST(' . $this->db->q(Ut::nullable_text($phrase)) . ' IN BOOLEAN MODE) ' .
							'OR lower(a.title) LIKE lower('			. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
							'OR lower(a.tag) LIKE lower('			. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
							'OR lower(a.description) LIKE lower('	. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
							'OR lower(a.keywords) LIKE lower('		. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
						') '
					: '(lower(a.title) LIKE lower('			. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
						'OR lower(a.tag) LIKE lower('			. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
						'OR lower(a.description) LIKE lower('	. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
						'OR lower(a.keywords) LIKE lower('		. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
						'OR f.rowid IS NOT NULL ' .
						') '
				)
			) .
			($tag
				? 'AND (a.tag LIKE '	. $this->db->q(Ut::text($tag) . '/%') . ' ' .
				  'OR b.tag LIKE '		. $this->db->q(Ut::text($tag) . '/%') . ') '
				: '') .
			($scope
				? 'AND a.comment_on_id = 0 '
				: '') .
			($lang
				? 'AND a.page_lang = ' . $this->db->q($lang) . ' '
				: '') .
			($category_id
				? 'AND ca.category_id = ' . (int) $category_id . ' '
				: '') .
			($deleted
				? ''
				: 'AND a.deleted <> 1 ' .
					($tag
						? 'AND (b.page_id IS NULL OR b.deleted <> 1) '
						: '')) .
		' )';

	$count = $this->db->load_single(
		'SELECT COUNT(a.page_id) AS n ' .
		'FROM ' . $prefix . 'page a ' .
		$selector, true) ?? [];

	$pagination = $this->pagination(Ut::integer($count['n'] ?? 0), $limit, 'p', ['phrase' => $phrase]
		+ (!empty($lang)			? ['lang'			=> $lang]			: []));

	// load search results
	$results = $this->db->load_all(
		'SELECT a.page_id, a.owner_id, a.user_id, a.tag, a.title, a.created, a.modified, a.body, a.comment_on_id, a.page_lang, a.page_size, a.comments, ' .
			($is_pgsql
				? $pg_score . ' AS score, '
				: (!$this->db->is_sqlite
					? 'MATCH(a.body) AGAINST(' . $this->db->q(Ut::nullable_text($phrase)) . ' IN BOOLEAN MODE) AS score, '
					: ''
				)
			) .
			'u.user_name, o.user_name as owner_name ' .
		'FROM ' . $prefix . 'page a ' .
			'LEFT JOIN ' . $prefix . 'user u ON (a.user_id = u.user_id) ' .
			'LEFT JOIN ' . $prefix . 'user o ON (a.owner_id = o.user_id) ' .
		$selector .
		(!$this->db->is_sqlite
			? 'ORDER BY score DESC '
			: ''
		) .
		$pagination['limit']);

	foreach ($results as $result)
	{
		$this->cache_page($result, true);
		$page_id = Ut::integer($result['page_id']);
		$page_ids[]	= $page_id;
		$this->page_id_cache[Ut::text($result['tag'])] = $page_id;
	}

	if (!empty($page_ids))
	{
		$this->preload_acl($page_ids);
		$this->preload_categories($page_ids);
	}

	return [$results, $pagination, $count['n']];
};

$tag_search = /**
 * @param string $phrase
 * @param string $tag
 * @param int|null $limit
 * @param bool $scope
 * @param array{category_id: int, lang: string} $filter
 * @param bool $deleted
 * @return array{list<array<string, mixed>>, array, int}
 */
function (string $phrase, string $tag, ?int $limit, bool $scope, array $filter = [], bool $deleted = false)
{
	$prefix			= $this->prefix;

	// The filter of the search holds the category and the language of the
	// visitor: the values of the filter must not be lost.
	$category_id	= Ut::integer(($filter['category_id'] ?? 0));
	$lang			= Ut::text(($filter['lang'] ?? ''));

	$selector =
		($category_id
			? 'LEFT JOIN ' . $prefix . 'category_assignment ca ON (a.page_id = ca.object_id) '
			: '') .
		($tag
			? 'LEFT JOIN ' . $prefix . 'page b ON (a.comment_on_id = b.page_id) '
			: '') .
		'WHERE ( lower(a.tag) LIKE lower('	. $this->db->q('%' . Ut::text($phrase) . '%') . ') ' .
			'OR lower(a.title) LIKE lower('			. $this->db->q('%' . Ut::text($phrase) . '%') . ')) ' .
		($tag
			? 'AND (a.tag LIKE '	. $this->db->q(Ut::text($tag) . '/%') . ' ' .
			  'OR b.tag LIKE '		. $this->db->q(Ut::text($tag) . '/%') . ') '
			: '') .
		($scope
			? 'AND a.comment_on_id = 0 '
			: '') .
		($lang
			? 'AND a.page_lang = ' . $this->db->q($lang) . ' '
			: '') .
		($category_id
			? 'AND ca.category_id = ' . (int) $category_id . ' '
			: '') .
		($deleted
			? ''
			: 'AND a.deleted <> 1 ' .
				($tag
					? 'AND (b.page_id IS NULL OR b.deleted <> 1) '
					: ''));

	$count = $this->db->load_single(
		'SELECT COUNT(a.page_id) AS n ' .
		'FROM ' . $prefix . 'page a ' .
		$selector, true) ?? [];

	$pagination = $this->pagination(Ut::integer($count['n'] ?? 0), $limit, 'p', ['phrase' => $phrase, 'topic' => 'on', 'lang' => $lang]);

	// load search results
	$results = $this->db->load_all(
		'SELECT a.page_id, a.owner_id, a.user_id, a.tag, a.title, a.created, a.modified, a.comment_on_id, a.page_lang, a.page_size, a.comments,
			u.user_name, o.user_name as owner_name ' .
		'FROM ' . $prefix . 'page a ' .
			'LEFT JOIN ' . $prefix . 'user u ON (a.user_id = u.user_id) ' .
			'LEFT JOIN ' . $prefix . 'user o ON (a.owner_id = o.user_id) ' .
		$selector .
		'ORDER BY a.tag COLLATE ' . $this->db->collate() . ' ' .
		$pagination['limit']);

	return [$results, $pagination, $count['n']];
};

// return context around first keyword match
$get_context = /**
 * @param string $phrase
 * @param string $string
 * @param int $position
 * @param int $padding
 * @param bool $hellip
 * @return string
 */
function(string $phrase, string $string, int $position, int $padding, bool $hellip = true)
{
	$clength	= mb_strlen(Ut::text($string));

	// get start point
	$_start		= $position - $padding;
	$start		= $_start < 0
					? 0
					: mb_strpos(Ut::text($string), ' ', $_start);

	if ($start === false)
	{
		// there is no space after the phrase: the context starts at the
		// beginning of the text
		$start = 0;
	}

	$_length	= (mb_strlen(Ut::text($phrase)) + $padding * 2);

	// get endpoint
	$_end		= $start + $_length;
	$end		= $_end > $clength
					? $clength
					: mb_strpos(Ut::text($string), ' ', $_end);

	if ($end === false)
	{
		// there is no space after the context: the context ends with the text
		$end = $clength;
	}

	$length		= $end - $start;
	$context	= mb_substr(Ut::text($string), $start, $length);
	$_hellip	= $hellip ? ($_end < $clength ? ' ... ' : '') : '';

	return $context . $_hellip;
};

// returns only the first $position match as intended
$strpos_array = function($content, $keywords, $offset = 0)
{
	if(!is_array($keywords)) $keywords = [$keywords];

	foreach ($keywords as $keyword)
	{
		if (($position = mb_stripos(Ut::text($content), Ut::text($keyword), Ut::integer($offset))) !== false)
		{
			return $position; // stop on first true result
		}
	}

	return false;
};

// return the part of the content where the keyword was matched
$get_line_with_phrase = function (string $content, string $phrase, int $padding = 75, bool $insensitive = true) use ($get_context, $strpos_array)
{
	$keywords	= explode(' ', Ut::text($phrase));
	$lines		= explode("\n", Ut::text($content));
	$result		= '';
	$matches	= 0;

	// get a first taste, skip the rest
	foreach ($lines as $string)
	{
		if ($matches > 3) break; // enough berries, go home!

		if (($position	= $strpos_array($string, $keywords)) !== false)
		{
			$result .= $get_context($phrase, $string, $position, $padding);

			$matches++;
		}
	}

	return $result;
};

// TODO: cut new line at the end without present keyword, e.g. ... stump text
$preview_text = function ($text, $limit, $hellip = true)
{
	$text = trim(Ut::text($text));

	// if mb_strlen is smaller than limit return
	if (mb_strlen($text) < $limit)
	{
		return $text;
	}
	else
	{
		$length		= mb_strpos($text, ' ', Ut::integer($limit));
		$cut		= $length === false;

		if ($cut)
		{
			// there is no space after the limit: the text is cut at its end
			$length = mb_strlen($text);
		}

		$_hellip	= $hellip ? ($cut ? ' ... ' : '') : '';

		return mb_substr($text, 0, $length) . $_hellip;
	}
};

// highlight only full words
$highlight_terms = function ($text, $words)
{
	$boundaries		= '[\\p{Z}\\p{P}\\p{C}]';
	$text			= Ut::html($text);
	$words			= trim(Ut::text($words));
	$words_array	= array_values(array_filter(explode(' ', $words), fn ($word) => $word !== ''));

	if ($words_array)
	{
		$pat_pre		= "(^|{$boundaries})";
		$pat_post		= "({$boundaries}|$)";

		foreach ($words_array as $word)
		{
			// escape bad regex characters
			$word	= preg_quote($word, '/');

			$pattern	= "/$pat_pre(" . $word . ")$pat_post/ui";
			$text		= preg_replace($pattern, "\\1<mark class='highlight'>\\2</mark>\\3", $text) ?? $text;
		}
	}

	return $text;
};

$highlight_simple = function ($text, $words)
{
	$hl_words		= [];
	$text			= Ut::html($text);
	$words			= trim(Ut::text($words));
	$words_array	= array_values(array_filter(explode(' ', $words), fn ($word) => $word !== ''));

	if ($words_array)
	{
		foreach ($words_array as $word)
		{
			// escape bad regex characters
			$hl_words[] = preg_quote($word, '/');
		}

		$pattern	= implode('|', $hl_words);
		$text	= preg_replace('/(' . $pattern . ')/ui', '<mark class="highlight">$1</mark>', $text);
	}

	return $text;
};

// --------------------------------------------------------------------------------

// set defaults
$help		??= 0;
$hl_simple	??= 0;
$lang		??= '';
$max		??= 10;	// (null) 50 -> 10 overwrites system default value!
$max	= Ut::integer($max);
$nomark		??= 0;
$options	??= 1;
$padding	??= 75;
$padding	= Ut::integer($padding);
$page		??= '';
$phrase		??= '';
$scope		??= '';
$style		??= '';
$title		??= 1;
$topic		??= 0;

if ($help)
{
	$tpl->help	= $this->help($info, 'search');
	return;
}

$lang		= Ut::text(($_GET['lang'] ?? $lang));

if ($lang && !$this->known_language($lang))
{
	$lang = '';
	$this->set_message($this->_t('FilterLangNotAvailable'));
}

$tag			= $this->unwrap_link(Ut::text($page));
$category_id	= Ut::integer(($_GET['category_id'] ?? 0));
$mode			= ($topic || isset($_GET['topic']))? 'topic' : 'full';

$filter = [
	'category_id'	=> $category_id,
	'lang'			=> $lang,
];

if (!in_array($style, ['br', 'ul', 'ol', 'comma']))
{
	$style = 'ol';
}

if ($scope != 'pages')
{
	$scope = 'all';
}

if (!empty($phrase))
{
	$form	= 0;
}
else
{
	$form	= 1;
}

$phrase || $phrase = trim(Ut::text(($_GET['phrase'] ?? '')));
$phrase	= Ut::text($phrase);

if ($form)
{
	$tpl->enter('form_');
	$tpl->href		= $this->href();
	$tpl->phrase	= $phrase;

	if ($options)
	{
		$tpl->options		= true;
		$tpl->options_topic	= ($mode == 'topic');

		if ($this->db->multilanguage)
		{
			$langs		= $this->http->available_languages();
			$tpl->options_l_selected = $lang ? null : ' selected';

			foreach ($langs as $iso)
			{
				$tpl->options_l_o_iso	= $iso;
				$tpl->options_l_o_lang	= $this->language_name($iso);

				if ($iso == $lang)
				{
					$tpl->options_l_o_selected	= ' selected';
				}
			}
		}
	}

	$tpl->leave(); // form_
}

$n = 0;

if (mb_strlen(Ut::text($phrase)) >= 3)
{
	if ($mode == 'topic')
	{
		$results = $tag_search($phrase, $tag, $max, ($scope != 'all'), $filter);
	}
	else
	{
		$results = $full_text_search($phrase, $tag, $max, ($scope != 'all'), $filter);
	}

	[$pages, $pagination, $tcount] = $results;

	if ($pages)
	{
		$tpl->s_pagination_text	= $pagination['text'];
		$tpl->s_ol_offset		= $pagination['offset'] + 1;

		$tpl->enter('s_' . Ut::text($style) . '_l_');

		foreach ($pages as $page)
		{
			$page_id = Ut::integer($page['page_id']);
			if (!$this->db->hide_locked || $this->has_access('read', $page_id))
			{
				// Don't show it if it's a comment, and we're hiding comments from this user
				if (!$page['comment_on_id'] || $this->user_allowed_comments())
				{
					$tpl->delim = $n++;

					$context	= '';

					// generate preview
					if ($mode !== 'topic' && $this->has_access('read', $page_id))
					{
						$body		= $this->format(Ut::text($page['body']), 'cleanwacko');

						$context	= $get_line_with_phrase($body, $phrase, $padding);
						$context	= $preview_text($context, 500, 0);
						$context	= $hl_simple ? $highlight_simple($context, $phrase) : $highlight_terms($context, $phrase);
					}

					$tpl->l_link		= $this->link('/' . Ut::text($page['tag']), '', Ut::text(($title ? $page['title'] : $page['tag'])), '', false);
					$tpl->l_userlink	= $this->user_link(Ut::nullable_text($page['user_name']), false, false);
					$tpl->l_mtime		= $page['modified'];
					$tpl->l_psize		= $this->factor_multiples(Ut::text($page['page_size']), 'binary', true, true);

					if ($this->db->multilanguage)
					{
						$tpl->l_lang		= '- ' . Ut::text($page['page_lang']);
					}

					if ($page['comments'])
					{
						$tpl->l_comments_n	= $page['comments'];
					}

					$tpl->l_category	= $this->get_categories(Ut::integer($page['page_id']), OBJECT_PAGE, '', '', ['phrase' => $phrase]);

					if ($mode != 'topic')
					{
						$tpl->l_preview		= $context;
					}
				}
			}
		}

		$tpl->leave();

		if (!$nomark && $n)
		{
			$tpl->s_mark_diag	= $this->_t(($mode == 'topic' ? 'Topic' : '') . 'SearchResults');
			$tpl->s_mark_phrase	= $phrase;
			$tpl->s_mark_count	= $tcount;	// TODO: count only accessible results
			$tpl->s_emark		= true;
		}
	}

	$nomark || $n || $tpl->none_phrase = $phrase;
}
