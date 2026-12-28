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
	Creates a tag cloud.

Usage:
	{{tagcloud}}

Options:
	[page="Cluster"]
		where to start counting from (defaults to current tag)
	[lang='fi']
		categories language if necessary (defaults to current page lang)
	[owner="UserName"]
		page owner
	[sort="abc|number"]
		order categories alphabetically or by number ('abc'| 'number')
	[nomark=1]
		display header and fieldset (1) or 0 (default))
EOD;

$print_tag_cloud = function (array $tags, string $method = '', string $cluster = '') use (&$tpl)
{
	// TODO: add name space 'category'
	$tag = $this->db->category_page;

	$max_size = 32; // max font size in pixels
	$min_size = 12; // min font size in pixels

	$qty = [];

	foreach ($tags as $value)
	{
		if (!is_array($value))
		{
			continue;
		}

		$qty[] = Ut::integer($value['number'] ?? 0);
	}

	// largest and smallest array values
	$max_qty = $qty? max($qty) : 0;
	$min_qty = $qty? min($qty) : 0;

	// find the range of values
	$spread = $max_qty - $min_qty;

	if ($spread == 0)
	{
		// we don't want to divide by zero
		$spread = 1;
	}

	// set the font-size increment
	$step = ($max_size - $min_size) / ($spread);

	// context
	$c_tag = $cluster ? ['tag' => $cluster] : [];

	// loop through the tag array
	foreach ($tags as $key => $value)
	{
		if (!is_array($value))
		{
			continue;
		}

		// calculate font-size
		// find the $value in excess of $min_qty
		// multiply by the font-size increment ($size)
		// and add the $min_size set above

		$tpl->a_href		= $this->href(Ut::text($method), $tag, ['category_id' => $key] + $c_tag);
		$tpl->a_size		= round($min_size + ((Ut::integer($value['number'] ?? 0) - $min_qty) * $step));
		$tpl->a_title		= Ut::perc_replace($this->_t('PagesTaggedWith'), Ut::integer($value['number'] ?? 0), $value['category']);
		$tpl->a_category	= $value['category'];
	}
};

// set defaults
$help		??= 0;
$lang		??= $this->page['page_lang'];
$nomark		??= 0;
$owner		??= '';
$page		??= '/';
$sort		??= 'abc';

if ($help)
{
	$tpl->help	= $this->help($info, 'tagcloud');
	return;
}

$tag = $this->unwrap_link(Ut::text($page));

$order = match($sort) {
	'number'	=> 'number DESC',
	default		=> 'c.category ASC',
};

$sql = 'SELECT
			c.category_id,
			c.category_lang,
			c.category,
			COUNT(c.category_id) AS number
		FROM
			' . $this->prefix . 'category c
			INNER JOIN ' . $this->prefix . 'category_assignment ca ON (c.category_id = ca.category_id)
			INNER JOIN ' . $this->prefix . 'page p ON (ca.object_id = p.page_id) ' .
			($owner
				? 'INNER JOIN ' . $this->prefix . 'user u ON (p.user_id = u.user_id) '
				: '' ) .
		'WHERE c.category_lang = ' . $this->db->q(Ut::nullable_text($lang)) . ' ' .
			'AND ca.object_type_id = 1 ' .
			'AND p.deleted <> 1 ' .
			($tag
				? 'AND ( p.tag = ' . $this->db->q($tag) . ' OR p.tag LIKE ' . $this->db->q($tag . '/%') . ' ) '
				: '' ) .
			($owner
				? 'AND u.user_name = ' . $this->db->q(Ut::nullable_text($owner)) . ' '
				: '' ) .
		"GROUP BY
			c.category, c.category_id, c.category_lang
		ORDER BY {$order}";

$tags = $this->db->load_all($sql, true);

if ($tags)
{
	if (!$nomark)
	{
		$tpl->mark		= true;
		$tpl->emark		= true;

		if ($tag)
		{
			$tpl->mark_link		= $this->link('/' . $tag, '', '', '', false);
			$tpl->mark_cluster	= $this->_t('CategoriesOfCluster');
		}
	}

	$cloud = [];

	foreach ($tags as $cat)
	{
		$cloud[Ut::integer($cat['category_id'] ?? 0)] = [
			'category'	=> $cat['category'],
			'number'	=> Ut::integer($cat['number'] ?? 0)
		];
	}

	$print_tag_cloud($cloud, '', $tag);
	unset ($cloud);
}
else
{
	$tpl->notaggedpages = true;
}
