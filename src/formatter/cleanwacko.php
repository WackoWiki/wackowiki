<?php

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var string                    $text
 * @var array<string, mixed>      $options
 */

if (!defined('IN_WACKO'))
{
	exit;
}

// Removes all the basic wiki-markup, giving a simple text.
// Formatter is most suitable for the purification of the text after
// replace the bbcode on wacko-syntax.

// TODO: add new and extended syntax

if ($text == '')
{
	return;
}

// The two slashes are the marker of the italic text, they are also the
// separator of the protocol of an address: the slashes of an address are
// not markup and they must survive the cleanup of the markup.
$text = preg_replace('/(?<!:)\/\//u', '', $text) ?? $text;

$text = str_replace(
	[
		'**', '__', '----', '---', '##', '++', '??', '""', '~',
		'%%', '``',
		'=======', '======', '=====', '====', '===', '==',
		'<[', ']>', '#||', '||#', '#|', '|#',
		'||', '*|', '|*',
	],
	[
		'', '', '', '', '', '', '', '', '',
		'', '',
		'', '', '', '', '', '',
		'"', '"', '"', '"', '"', '"',
		'', '', '',
	],
	$text
	);

// ---- Complex layout cleanup ----
$text = preg_replace('/!!(?:\\([\\w]+?\\))*(.+?)!!/u',		'\\1',	$text) ?? $text; // !!(color)text!!
$text = preg_replace('/\\^\\^(\S+?)\\^\\^/u',				'^\\1',	$text) ?? $text; // ^^123^^
$text = preg_replace('/{{.+?}}[\s]*/u',						'',		$text) ?? $text; // {{action}}
$text = preg_replace('/[\n]{2,}/u',							"\n\n",	$text) ?? $text; // more than two transfers
$text = preg_replace('/\\n[ ]{1}/u',						'',		$text) ?? $text; // gap at beginning of line
$text = preg_replace('/--([^ ])/u',							'[\\1',	$text) ?? $text; // strikethrough left
$text = preg_replace('/([^ ])--/u',							'\\1]',	$text) ?? $text; // strikethrough right

// ---- Links ----
$text = preg_replace_callback(
	'/
		(?:\[\[|\(\()
		(\S+?)
		\s+
		(.*?)
		(?:]]|\)\))
	|
		(?:\[\[|\(\()
		(\S+?)
		(?:]]|\)\))
	/ux',
	function ($m) {
		if ($m[1] && $m[2]) {
			// Complex link: [[url desc]] or ((url desc))
			return $m[2] . ' (' . $m[1] . ')';
		}
		if (isset($m[3]) && $m[3]) {
			// Simple link: [[url]] or ((url))
			return $m[3];
		}
		return $m[0];
	},
	$text
	) ?? $text;

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return $text;
