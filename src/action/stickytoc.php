<?php
/*
 * The table of contents of the sticky rail (right).
 *
 * Usage:
 * {{stickytoc}}
 * {{stickytoc from="h2" to="h6" min=2}}
 */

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
	Shows the table of the contents of the page that the visitor reads.
	The server draws the table: the visitor sees it even when the browser
	has no script. The script of the browser adds the active state to it
	and the headings of the comments.

Usage:
	{{stickytoc}}

Options:
	[from="h2"]
	[to="h6"]
	[min=0|20]
EOD;

// set defaults
$from	??= 'h2';
$help	??= 0;
$min	??= 2;
$to		??= 'h6';
// the button that opens the table on a small screen: the theme asks for it
$toggle	??= 0;

// the rail of the table of contents
$heading	= trim($this->_t('TocTitle')) ?: 'Contents';
$tpl->heading	= $heading;
$tpl->comments	= $this->_t('Comments');

// A rail without an entry is not shown: the style of the theme hides it.
// The variable is set once: the template draws the rail once.
$empty = ' is-empty';

if ($help)
{
	$tpl->help = $this->help($info, 'stickytoc');
	$tpl->empty = $empty;
	return;
}

// the table of the contents belongs to the page of the request
if (!$this->page || !empty($this->page['comment_on_id']) || $this->method !== 'show')
{
	$tpl->empty = $empty;
	return;
}

$start_depth	= (int) $from[1];
$end_depth		= (int) $to[1];

// the core knows the headings of the body of the page
$toc		= $this->build_toc($this->tag, $start_depth, $end_depth, '');
$entries	= [];

foreach ($toc as $toc_item)
{
	// the paragraphs and the included pages are not headings of the page
	if (!isset($toc_item[2]) || (int) $toc_item[2] >= IS_HEADING)
	{
		continue;
	}

	$entries[] = [
		'href'	=> (string) ($toc_item[3] ?? '') . '#' . (string) $toc_item[0],
		'text'	=> strip_tags((string) $toc_item[1]),
		'level'	=> (int) $toc_item[2],
	];
}

// A table with few headings is not shown: the visitor would see a panel
// with a single link in it.
$shown = (int) ($min ? count($entries) >= (int) $min : 1);

$tpl->empty = $shown ? '' : $empty;

if ($shown)
{
	// The button that opens the table on a small screen: the server draws
	// it, the script of the browser only binds it.
	if ($toggle)
	{
		$tpl->toggle = true;
		$tpl->toggle_title = $heading;
	}

	foreach ($entries as $entry)
	{
		$tpl->toc_href	= $entry['href'];
		$tpl->toc_text	= $entry['text'];
		$tpl->toc_level	= (string) $entry['level'];
	}
}
