#!/usr/bin/env python3

"""
Verification of the fixes of the community folder of the stage 16.

The stage 16 is the stage of the strict analysis: the analyser of PHP reaches
the whole wiki (src) with the level 8. The community folder holds the
extensions of the wiki (the actions, the handlers, the formatters, the
classes and the scripts of the developers): the analyser reaches them too,
with the same level.

Every finding of the analyser in the community folder is therefore a fix of
the stage, and every fix of the stage is guarded by the analyser itself: the
script takes every fix one after the other, undoes it in the working tree,
runs the analyser on the file of the fix and expects it to report the
defect again. A fix whose defect is not reported any more guards nothing.

A few fixes are not visible to the analyser: it infers the types of the
closures of the actions (the types of the arguments of a closure that the
wiki calls are known), and it does not read the formatting of the code. The
guard of such a fix is the text of the fix itself: the script expects the
fix to be in the working tree (`'guard': 'text'`).

A few fixes are defects of the behaviour of the extension and not only
findings of the analyser: the guard of such a fix is a test of the suite
(`'test': …`), the script undoes the fix and expects the test to fail.

The analyser words a finding of the same defect differently from one version
to the next (the types that it infers are more precise): the guard of a
finding accepts every wording that the script knows (`'finding': [ … ]`).

The files of the working tree are restored in every case, also when the
analyser fails in an unexpected way.

Usage:

	python3 tests/verify_fixes_stage16_community.py
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPSTAN = ROOT / 'src' / 'vendor' / 'bin' / 'phpstan'
PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'community/action/admin_massregex.php (-5,13 +5,17): exit;',
		'file': 'community/action/admin_massregex.php',
		'finding': 'Undefined variable: $this [identifier=variable.undefined]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" */\n"
				"\n"
				"// the library of the differences of the wiki\n"
				"use jblond\\ {\n"
				"\tDiff,\n"
				"\tDiff\\Renderer\\Html\\SideBySide,\n"
				"};\n"
				"\n"
				"/*\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"use PHPDiff\\ {\n"
				"\tDiff,\n"
				"\tDiff\\Renderer\\Html\\Merged,\n"
				"\tDiff\\Renderer\\Html\\SideBySide,\n"
				"\tDiff\\Renderer\\Html\\Unified,\n"
				"\tDiff\\Renderer\\Text\\Context,\n"
				"\tDiff\\Renderer\\Text\\Unified as TextUnified,\n"
				"};\n"
				"\n"
				"/*\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-45,19 +49,24): EOD;',
		'file': 'community/action/admin_massregex.php',
		'finding': 'If condition is always false. [identifier=if.alwaysFalse]',
		'pairs': [
			(
				"EOD;\n"
				"\n"
				"// functions\n"
				"$search_text = function (string $tag, int $limit, array $filter = [], bool $deleted = false): array\n"
				"{\n"
				"\t/**\n"
				"\t * @var array{category_ids?: list<string>, comments?: bool, lang?: string, pages?: string, titles?: bool} $filter\n"
				"\t */\n"
				"\t$category_ids\t= $filter['category_ids'] ?? null;\n"
				"\t$lang\t\t\t= $filter['lang'] ?? null;\n"
				"\t$comments\t\t= $filter['comments'] ?? null;\n"
				"\t$pages\t\t\t= $filter['pages'] ?? null;\n"
				"\t$titles\t\t\t= $filter['titles'] ?? null;\n"
				"\t$prefix\t\t\t= $this->prefix;\n"
				"\t$match\t\t\t= '1=1 ';\n"
				"\t$page_ids\t\t= [];\n"
				"\n"
				"\tif ($pages)\n"
				"\t{\n"
				"\t\t$array_pages\t\t= explode(\"\\n\", trim($pages));\n"
				"\t\t$q_tags_string\t\t= [];\n"
				"\n"
				"\t\tforeach ($array_pages as $_tag)\n"
				"\t\t{\n"
			,
				"EOD;\n"
				"\n"
				"// functions\n"
				"$search_text = function ($target, $tag, $limit, $filter = [], $deleted = false)\n"
				"{\n"
				"\t$category_ids\t= null;\n"
				"\t$lang\t\t\t= null;\n"
				"\t$comments\t\t= null;\n"
				"\t$pages\t\t\t= null;\n"
				"\t$titles\t\t\t= null;\n"
				"\t$prefix\t\t\t= $this->prefix;\n"
				"\textract($filter, EXTR_IF_EXISTS);\n"
				"\n"
				"\tif ($pages)\n"
				"\t{\n"
				"\t\t$array_pages = explode(\"\\n\", trim($pages));\n"
				"\n"
				"\t\tforeach ($array_pages as $_tag)\n"
				"\t\t{\n"
			),
		],
	},
	{
		'name': "community/action/admin_massregex.php (-77,7 +86,7): ? 'LEFT JOIN ' . $prefix . 'page b ON (a.comment_on_id = b.page_id) '",
		'file': 'community/action/admin_massregex.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t? 'LEFT JOIN ' . $prefix . 'page b ON (a.comment_on_id = b.page_id) '\n"
				"\t\t\t: '') .\n"
				"\t\t'WHERE ' .\n"
				"\t\t\t$match .\n"
				"\t\t\t($tag\n"
				"\t\t\t\t? 'AND (a.tag = '\t. $this->db->q($tag) . ' ' .\n"
				"\t\t\t\t  'OR a.tag LIKE '\t. $this->db->q($tag . '/%') . ' ' .\n"
			,
				"\t\t\t? 'LEFT JOIN ' . $prefix . 'page b ON (a.comment_on_id = b.page_id) '\n"
				"\t\t\t: '') .\n"
				"\t\t'WHERE ' .\n"
				"\t\t\t($pages ? $match : '1=1 ') .\n"
				"\t\t\t($tag\n"
				"\t\t\t\t? 'AND (a.tag = '\t. $this->db->q($tag) . ' ' .\n"
				"\t\t\t\t  'OR a.tag LIKE '\t. $this->db->q($tag . '/%') . ' ' .\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-109,9 +118,9): $count = $this->db->load_single(',
		'file': 'community/action/admin_massregex.php',
		'finding': "Offset 'n' might not exist on array<string, mixed>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\t$count = $this->db->load_single(\n"
				"\t\t'SELECT COUNT(a.page_id) AS n ' .\n"
				"\t\t'FROM ' . $prefix . 'page a ' .\n"
				"\t\t$selector, true) ?? [];\n"
				"\n"
				"\t$pagination = $this->pagination($count['n'] ?? 0, $limit);\n"
				"\n"
				"\t// load search results\n"
				"\t$results = $this->db->load_all(\n"
			,
				"\t$count = $this->db->load_single(\n"
				"\t\t'SELECT COUNT(a.page_id) AS n ' .\n"
				"\t\t'FROM ' . $prefix . 'page a ' .\n"
				"\t\t$selector, true);\n"
				"\n"
				"\t$pagination = $this->pagination($count['n'], $limit);\n"
				"\n"
				"\t// load search results\n"
				"\t$results = $this->db->load_all(\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-137,18 +146,18): $this->preload_categories($page_ids);',
		'file': 'community/action/admin_massregex.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t$this->preload_categories($page_ids);\n"
				"\t}\n"
				"\n"
				"\treturn [$results, $pagination, $count['n'] ?? 0];\n"
				"};\n"
				"\n"
				"$replace_text = function (array $target, array $replacement, string $text): array|false\n"
				"{\n"
				"\t$changes = $count = 0;\n"
				"\n"
				"\tforeach ($target as $i => $str_match)\n"
				"\t{\n"
				"\t\t$str_next_replace\t= $replacement[$i] ?? '';\n"
				"\t\t$result\t\t\t\t= @preg_replace_callback($str_match,\n"
				"\t\t\tstatic function (array $array_matches) use ($str_next_replace): string\n"
				"\t\t\t{\n"
				"\t\t\t\t$array_find\t\t= [];\n"
				"\t\t\t\t$array_replace\t= [];\n"
			,
				"\t\t$this->preload_categories($page_ids);\n"
				"\t}\n"
				"\n"
				"\treturn [$results, $pagination, $count['n']];\n"
				"};\n"
				"\n"
				"$replace_text = function ($target, $replacement, $text)\n"
				"{\n"
				"\t$changes = $count = 0;\n"
				"\n"
				"\tforeach ($target as $i => $str_match)\n"
				"\t{\n"
				"\t\t$str_next_replace\t= $replacement[$i];\n"
				"\t\t$result\t\t\t\t= @preg_replace_callback($str_match,\n"
				"\t\t\tstatic function ($array_matches) use ($str_next_replace)\n"
				"\t\t\t{\n"
				"\t\t\t\t$array_find\t\t= [];\n"
				"\t\t\t\t$array_replace\t= [];\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-187,7 +196,7): return [$text, $changes];',
		'file': 'community/action/admin_massregex.php',
		'guard': 'text',
		'pairs': [
			(
				"\treturn [$text, $changes];\n"
				"};\n"
				"\n"
				"$set_replacement = function (string $replacement): array\n"
				"{\n"
				"\t$replace = explode(\"\\n\", $replacement);\n"
			,
				"\treturn [$text, $changes];\n"
				"};\n"
				"\n"
				"$set_replacement = function ($replacement)\n"
				"{\n"
				"\t$replace = explode(\"\\n\", $replacement);\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-201,18 +210,18): ], [',
		'file': 'community/action/admin_massregex.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t], [\n"
				"\t\t\t\"\\\\1\\\\2\\n\",\n"
				"\t\t\t\"\\\\1\\\\2n\"\n"
				"\t\t], $str) ?? $str;\n"
				"\t}\n"
				"\n"
				"\treturn $replace;\n"
				"};\n"
				"\n"
				"$set_target = function (string $target): array\n"
				"{\n"
				"\treturn explode(\"\\n\", trim($target));\n"
				"};\n"
				"\n"
				"$search_form = function (array $o) use ($tpl): void\n"
				"{\n"
				"\t$category_ids\t\t= $o['filter']['category_ids'];\n"
			,
				"\t\t\t], [\n"
				"\t\t\t\"\\\\1\\\\2\\n\",\n"
				"\t\t\t\"\\\\1\\\\2n\"\n"
				"\t\t], $str);\n"
				"\t}\n"
				"\n"
				"\treturn $replace;\n"
				"};\n"
				"\n"
				"$set_target = function ($target)\n"
				"{\n"
				"\treturn explode(\"\\n\", trim($target));\n"
				"};\n"
				"\n"
				"$search_form = function (array $o) use ($tpl)\n"
				"{\n"
				"\t$category_ids\t\t= $o['filter']['category_ids'];\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-250,7 +259,7): if ($this->db->multilanguage)',
		'file': 'community/action/admin_massregex.php',
		'finding': 'Offset string does not exist on string. [identifier=offsetAccess.notFound]',
		'pairs': [
			(
				"\n"
				"\t\tif ($this->db->multilanguage)\n"
				"\t\t{\n"
				"\t\t\t$languages\t\t\t= $this->_t_set('LanguageArray');\n"
				"\t\t\t$langs\t\t\t\t= $this->http->available_languages();\n"
				"\t\t\t$tpl->l_selected\t= $o['lang'] ? null : ' selected';\n"
			,
				"\n"
				"\t\tif ($this->db->multilanguage)\n"
				"\t\t{\n"
				"\t\t\t$languages\t\t\t= $this->_t('LanguageArray');\n"
				"\t\t\t$langs\t\t\t\t= $this->http->available_languages();\n"
				"\t\t\t$tpl->l_selected\t= $o['lang'] ? null : ' selected';\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-272,7 +281,7): $tpl->leave(); // search_',
		'file': 'community/action/admin_massregex.php',
		'finding': 'Anonymous function has an unused use $search_text. [identifier=closure.unusedUse]',
		'pairs': [
			(
				"\t$tpl->leave(); // search_\n"
				"};\n"
				"\n"
				"$select_form = function (array $pages, array $pagination, int $tcount, int $max, array $o) use ($tpl, $replace_text, $set_replacement, $set_target): void\n"
				"{\n"
				"\t$tpl->enter('select_');\n"
			,
				"\t$tpl->leave(); // search_\n"
				"};\n"
				"\n"
				"$select_form = function ($pages, $pagination, $tcount, $max, array $o) use ($tpl, $search_text, $replace_text, $set_replacement, $set_target)\n"
				"{\n"
				"\t$tpl->enter('select_');\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-312,10 +321,12): $this->add_html(\'header\', \'<link rel="stylesheet" href="\' . $this->...',
		'file': 'community/action/admin_massregex.php',
		'finding': 'Variable $delim might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\t$this->add_html('header', '<link rel=\"stylesheet\" href=\"' . $this->db->theme_url . 'css/diff.css\">');\n"
				"\t$tpl->offset\t\t= $pagination['offset'] + 1;\n"
				"\t$n_diff\t\t\t\t= 0;\n"
				"\t$n\t\t\t\t\t= 0;\n"
				"\t$delim\t\t\t\t= 0;\n"
				"\n"
				"\t$tpl->enter('l_');\n"
				"\n"
				"\tforeach ($pages as $p)\n"
				"\t{\n"
				"\t\tif (!$this->db->hide_locked || $this->has_access('read', $p['page_id']))\n"
				"\t\t{\n"
			,
				"\t$this->add_html('header', '<link rel=\"stylesheet\" href=\"' . $this->db->theme_url . 'css/diff.css\">');\n"
				"\t$tpl->offset\t\t= $pagination['offset'] + 1;\n"
				"\t$n_diff\t\t\t\t= 0;\n"
				"\n"
				"\t$tpl->enter('l_');\n"
				"\n"
				"\tforeach ($pages as $n => $p)\n"
				"\t{\n"
				"\t\tif (!$this->db->hide_locked || $this->has_access('read', $p['page_id']))\n"
				"\t\t{\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-326,7 +337,15): // generate preview',
		'file': 'community/action/admin_massregex.php',
		'finding': 'Cannot use array destructuring on list<int|string>|false. [identifier=offsetAccess.nonArray]',
		'pairs': [
			(
				"\t\t\t// generate preview\n"
				"\t\t\tif (($o['edit_pages'] || $o['edit_comments']) && $this->has_access('read', $p['page_id']))\n"
				"\t\t\t{\n"
				"\t\t\t\t$replaced = $replace_text($array_target, $array_replacement, $p['body']);\n"
				"\n"
				"\t\t\t\t// the replacement failed: the expression of the visitor is broken\n"
				"\t\t\t\tif ($replaced === false)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\tcontinue;\n"
				"\t\t\t\t}\n"
				"\n"
				"\t\t\t\t[$text, $changes] = $replaced;\n"
				"\n"
				"\t\t\t\t// using lib/php-diff library\n"
				"\t\t\t\t$diff = new Diff(explode(\"\\n\", $p['body']), explode(\"\\n\", $text));\n"
			,
				"\t\t\t// generate preview\n"
				"\t\t\tif (($o['edit_pages'] || $o['edit_comments']) && $this->has_access('read', $p['page_id']))\n"
				"\t\t\t{\n"
				"\t\t\t\t[$text, $changes] = $replace_text($array_target, $array_replacement, $p['body']);\n"
				"\n"
				"\t\t\t\t// using lib/php-diff library\n"
				"\t\t\t\t$diff = new Diff(explode(\"\\n\", $p['body']), explode(\"\\n\", $text));\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-342,7 +361,8): }',
		'file': 'community/action/admin_massregex.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t}\n"
				"\n"
				"\t\t\t$n_diff++;\n"
				"\t\t\t$n++;\n"
				"\t\t\t$tpl->delim = $delim++;\n"
				"\t\t\t$this->sess->replace_set[] = $p['page_id'];\n"
				"\n"
				"\t\t\t$tpl->enter('l_');\n"
			,
				"\t\t\t}\n"
				"\n"
				"\t\t\t$n_diff++;\n"
				"\t\t\t$tpl->delim = $n++;\n"
				"\t\t\t$this->sess->replace_set[] = $p['page_id'];\n"
				"\n"
				"\t\t\t$tpl->enter('l_');\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-413,7 +433,7): return;',
		'file': 'community/action/admin_massregex.php',
		'guard': 'text',
		'pairs': [
			(
				"\treturn;\n"
				"}\n"
				"\n"
				"$action\t\t\t= (string)\t($_POST['_action']\t\t\t?? '');\n"
				"$categories\t\t= (string)\t($_POST['categories']\t\t?? '');\n"
				"$edit_comments\t= (bool)\t($_POST['edit_comments']\t?? 0);\n"
				"$edit_pages\t\t= (bool)\t($_POST['edit_pages']\t\t?? 1);\n"
			,
				"\treturn;\n"
				"}\n"
				"\n"
				"$action\t\t\t= (string)\t($_POST['_action']\t\t\t?? null);\n"
				"$categories\t\t= (string)\t($_POST['categories']\t\t?? '');\n"
				"$edit_comments\t= (bool)\t($_POST['edit_comments']\t?? 0);\n"
				"$edit_pages\t\t= (bool)\t($_POST['edit_pages']\t\t?? 1);\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-519,7 +539,7): $set = [];',
		'file': 'community/action/admin_massregex.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t$set = [];\n"
				"\n"
				"\t\t// keep currently selected list items\n"
				"\t\tif (isset($_POST['id']) && is_array($_POST['id']))\n"
				"\t\t{\n"
				"\t\t\tforeach ($_POST['id'] as $key => $val)\n"
				"\t\t\t{\n"
			,
				"\t\t$set = [];\n"
				"\n"
				"\t\t// keep currently selected list items\n"
				"\t\tif (isset($_POST['id']))\n"
				"\t\t{\n"
				"\t\t\tforeach ($_POST['id'] as $key => $val)\n"
				"\t\t\t{\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-533,24 +553,40): }',
		'file': 'community/action/admin_massregex.php',
		'finding': 'Property Session::$replace_unset (list<int>) does not accept array<int<0, max>, int>. [identifier=assign.propertyType]',
		'pairs': [
			(
				"\t\t}\n"
				"\n"
				"\t\t// for next batch, keep excluded ids and ignore them (does not scale)\n"
				"\t\t$this->sess->replace_unset\t= array_values(array_unique(array_diff($this->sess->replace_set, $set)));\n"
				"\n"
				"\t\tif ($count = count($set))\n"
				"\t\t{\n"
				"\t\t\tforeach ($set as $page_id)\n"
				"\t\t\t{\n"
				"\t\t\t\t$p = $this->load_page('', $page_id) ?? [];\n"
				"\n"
				"\t\t\t\t// the page is gone: the visitor cannot change it any more\n"
				"\t\t\t\tif (!$p)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\tcontinue;\n"
				"\t\t\t\t}\n"
				"\n"
				"\t\t\t\t// TODO: add error message if replace_text returns false and continue if neighter page nor title is true, default\n"
				"\t\t\t\tif ($edit_pages || $edit_comments)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$replaced = $replace_text($array_target, $array_replacement, $p['body']);\n"
				"\n"
				"\t\t\t\t\tif ($replaced !== false)\n"
				"\t\t\t\t\t{\n"
				"\t\t\t\t\t\t$p['body'] = $replaced[0];\n"
				"\t\t\t\t\t}\n"
				"\t\t\t\t}\n"
				"\n"
				"\t\t\t\t// discards anything beyond 250 bytes (title field)\n"
				"\t\t\t\tif ($edit_titles)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$replaced = $replace_text($array_target, $array_replacement, $p['title']);\n"
				"\n"
				"\t\t\t\t\tif ($replaced !== false)\n"
				"\t\t\t\t\t{\n"
				"\t\t\t\t\t\t$p['title'] = $replaced[0];\n"
				"\t\t\t\t\t}\n"
				"\t\t\t\t}\n"
				"\n"
				"\t\t\t\t// mark as processed (prevents possible re-match via regex)\n"
			,
				"\t\t}\n"
				"\n"
				"\t\t// for next batch, keep excluded ids and ignore them (does not scale)\n"
				"\t\t$this->sess->replace_unset\t= array_unique(array_diff($this->sess->replace_set, $set));\n"
				"\n"
				"\t\tif ($count = count($set))\n"
				"\t\t{\n"
				"\t\t\tforeach ($set as $page_id)\n"
				"\t\t\t{\n"
				"\t\t\t\t$p = $this->load_page('', $page_id);\n"
				"\n"
				"\t\t\t\t// TODO: add error message if replace_text returns false and continue if neighter page nor title is true, default\n"
				"\t\t\t\tif ($edit_pages || $edit_comments)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t[$p['body'], ] = $replace_text($array_target, $array_replacement, $p['body']) ?: $p['body'];\n"
				"\t\t\t\t}\n"
				"\n"
				"\t\t\t\t// discards anything beyond 250 bytes (title field)\n"
				"\t\t\t\tif ($edit_titles)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t[$p['title'], ] = $replace_text($array_target, $array_replacement, $p['title']) ?: $p['title'];\n"
				"\t\t\t\t}\n"
				"\n"
				"\t\t\t\t// mark as processed (prevents possible re-match via regex)\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-602,7 +638,7): else if (mb_strlen($target) >= 3)',
		'file': 'community/action/admin_massregex.php',
		'finding': 'Parameter #2 $limit of closure expects int, string given. [identifier=argument.type]',
		'pairs': [
			(
				"\telse if (mb_strlen($target) >= 3)\n"
				"\t{\n"
				"\t\t// search for target matches\n"
				"\t\t[$pages, $pagination, $tcount] = $search_text($tag, $max, $o['filter']);\n"
				"\n"
				"\t\tif ($pages)\n"
				"\t\t{\n"
			,
				"\telse if (mb_strlen($target) >= 3)\n"
				"\t{\n"
				"\t\t// search for target matches\n"
				"\t\t[$pages, $pagination, $tcount] = $search_text($target, $tag, $max, $o['filter']);\n"
				"\n"
				"\t\tif ($pages)\n"
				"\t\t{\n"
			),
		],
	},
	{
		'name': 'community/action/admin_massregex.php (-610,8 +646,7): }',
		'file': 'community/action/admin_massregex.php',
		'finding': 'Left side of || is always false. [identifier=booleanOr.leftAlwaysFalse]',
		'pairs': [
			(
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\tif ($edit_pages || $edit_comments)\n"
				"\t\t\t{\n"
				"\t\t\t\t$msg = 'ReplaceTextNoMatch';\n"
				"\t\t\t}\n"
			,
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\tif (  (($edit_pages || $edit_comments)\n"
				"\t\t\t\t|| ($edit_pages || $edit_comments) && $edit_titles))\n"
				"\t\t\t{\n"
				"\t\t\t\t$msg = 'ReplaceTextNoMatch';\n"
				"\t\t\t}\n"
			),
		],
	},
	{
		'name': 'community/action/colorbox.php (-5,6 +5,13): exit;',
		'file': 'community/action/colorbox.php',
		'finding': 'Variable $this might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" */\n"
				"\n"
				"$info = <<<EOD\n"
				"Description:\n"
				"\tVisualizes color sets as boxes.\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"$info = <<<EOD\n"
				"Description:\n"
				"\tVisualizes color sets as boxes.\n"
			),
		],
	},
	{
		'name': "community/action/colorbox.php (-28,7 +35,7): $border_width\t\t??= '1px';",
		'file': 'community/action/colorbox.php',
		'guard': 'text',
		'pairs': [
			(
				"$border_width\t\t??= '1px';\n"
				"$help\t\t\t\t??= 0;\n"
				"$spec\t\t\t\t??= 1;\n"
				"$text\t\t\t\t??= '';\n"
				"$text_color\t\t\t??= '#000';\n"
				"$width\t\t\t\t??= '200px';\n"
			,
				"$border_width\t\t??= '1px';\n"
				"$help\t\t\t\t??= 0;\n"
				"$spec\t\t\t\t??= 1;\n"
				"$text\t\t\t\t??= null;\n"
				"$text_color\t\t\t??= '#000';\n"
				"$width\t\t\t\t??= '200px';\n"
			),
		],
	},
	{
		'name': 'community/action/colorbox.php (-38,8 +45,13): return;',
		'file': 'community/action/colorbox.php',
		'guard': 'text',
		'pairs': [
			(
				"\treturn;\n"
				"}\n"
				"\n"
				"$sanitize = function (mixed $value, string $filter): ?string\n"
				"{\n"
				"\tif (!is_string($value))\n"
				"\t{\n"
				"\t\treturn null;\n"
				"\t}\n"
				"\n"
				"\tswitch ($filter)\n"
				"\t{\n"
				"\t\tcase 'color':\n"
			,
				"\treturn;\n"
				"}\n"
				"\n"
				"$sanitize = function($value, $filter)\n"
				"{\n"
				"\tswitch ($filter)\n"
				"\t{\n"
				"\t\tcase 'color':\n"
			),
		],
	},
	{
		'name': 'community/action/colorbox.php (-56,6 +68,7): {',
		'file': 'community/action/colorbox.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t{\n"
				"\t\t\t\treturn $value;\n"
				"\t\t\t}\n"
				"\t\t\tbreak;\n"
				"\t\tcase 'class':\n"
				"\t\t\tif (preg_match('/[^A-Za-z0-9_-]/', $value))\n"
				"\t\t\t{\n"
			,
				"\t\t\t{\n"
				"\t\t\t\treturn $value;\n"
				"\t\t\t}\n"
				"\t\tcase 'class':\n"
				"\t\t\tif (preg_match('/[^A-Za-z0-9_-]/', $value))\n"
				"\t\t\t{\n"
			),
		],
	},
	{
		'name': 'community/action/colorbox.php (-63,16 +76,21): }',
		'file': 'community/action/colorbox.php',
		'finding': 'Anonymous function should return string|null but return statement is missing. [identifier=return.missing]',
		'pairs': [
			(
				"\t\t\t}\n"
				"\t\t\tbreak;\n"
				"\t}\n"
				"\n"
				"\treturn null;\n"
				"};\n"
				"\n"
				"$bgcolor\t\t\t= $sanitize($bg_color, 'color');\n"
				"$bdcolor\t\t\t= $sanitize($border_color, 'color');\n"
				"$bdwidth\t\t\t= $sanitize($border_width, 'width');\n"
				"$width\t\t\t\t= $sanitize($width, 'width');\n"
				"$color\t\t\t\t= $sanitize($text_color, 'color');\n"
				"\n"
				"$tpl->s_bgcolor\t\t= $bgcolor;\n"
				"$tpl->s_bdwidth\t\t= $bdwidth;\n"
				"$tpl->s_bdcolor\t\t= $bdcolor;\n"
				"$tpl->s_width\t\t= $width;\n"
				"$tpl->s_color\t\t= $color;\n"
				"$tpl->text\t\t\t= $this->format($text);\n"
				"\n"
				"if ($spec)\n"
			,
				"\t\t\t}\n"
				"\t\t\tbreak;\n"
				"\t}\n"
				"};\n"
				"\n"
				"$bgcolor\t\t\t=\n"
				"$tpl->s_bgcolor\t\t= $sanitize($bg_color, 'color');\n"
				"$tpl->s_bdwidth\t\t= $sanitize($border_width, 'width');\n"
				"$bdcolor\t\t\t=\n"
				"$tpl->s_bdcolor\t\t= $sanitize($border_color, 'color');\n"
				"$tpl->s_width\t\t= $sanitize($width, 'width');\n"
				"$color\t\t\t\t=\n"
				"$tpl->s_color\t\t= $sanitize($text_color, 'color');\n"
				"$tpl->text\t\t\t= $this->format($text);\n"
				"\n"
				"if ($spec)\n"
			),
		],
	},
	{
		'name': 'community/action/hiddencontent.php (-5,6 +5,13): exit;',
		'file': 'community/action/hiddencontent.php',
		'finding': 'Variable $this might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" */\n"
				"\n"
				"/*\n"
				"\tHidden Content Wrapper\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"/*\n"
				"\tHidden Content Wrapper\n"
			),
		],
	},
	{
		'name': "community/action/hiddencontent.php (-44,25 +51,31): if ($usergroup !== '' || $username !== '')",
		'file': 'community/action/hiddencontent.php',
		'finding': 'Call to function is_array() with array<string, string> will always evaluate to true. [identifier=function.alreadyNarrowedType]',
		'pairs': [
			(
				"if ($usergroup !== '' || $username !== '')\n"
				"{\n"
				"\t$show_content = false;\n"
				"\t$visitor\t\t= mb_strtolower($this->get_user_name() ?? '');\n"
				"\n"
				"\t// Check if user is the named user\n"
				"\tforeach (explode(',', $username) as $name)\n"
				"\t{\n"
				"\t\tif (mb_strtolower(trim($name)) === $visitor)\n"
				"\t\t{\n"
				"\t\t\t$show_content = true;\n"
				"\t\t\tbreak;\n"
				"\t\t}\n"
				"\t}\n"
				"\n"
				"\t// Check if current user is in the specified $usergroup\n"
				"\t// don't bother if we already identified the user as having access\n"
				"\tif (!$show_content)\n"
				"\t{\n"
				"\t\t// the members of a group are separated by the literal two characters \\n\n"
				"\t\t$members = $this->db->aliases[$usergroup] ?? '';\n"
				"\n"
				"\t\tforeach (explode('\\n', $members) as $member)\n"
				"\t\t{\n"
				"\t\t\tif (mb_strtolower(trim($member)) === $visitor)\n"
				"\t\t\t{\n"
				"\t\t\t\t$show_content = true;\n"
				"\t\t\t\tbreak;\n"
				"\t\t\t}\n"
				"\t\t}\n"
				"\t}\n"
			,
				"if ($usergroup !== '' || $username !== '')\n"
				"{\n"
				"\t$show_content = false;\n"
				"\n"
				"\t// Check if user is the named user\n"
				"\tif (in_array($this->get_user_name(), explode(',', $username)))\n"
				"\t{\n"
				"\t\t$show_content = true;\n"
				"\t}\n"
				"\telse if (is_array($this->db->aliases))\n"
				"\t{\n"
				"\t\t// Check if current user is in the specified $usergroup\n"
				"\t\t// don't bother if we already identified the user as having access\n"
				"\t\tforeach ($this->db->aliases as $group => $members)\n"
				"\t\t{\n"
				"\t\t\tif ($group === $usergroup)\n"
				"\t\t\t{\n"
				"\t\t\t\tif (in_array($this->get_user_name(), explode(',', $members)))\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$show_content = true;\n"
				"\t\t\t\t\tbreak;\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t}\n"
				"\t}\n"
			),
		],
	},
	{
		'name': 'community/action/hljs.php (-5,6 +5,12): exit;',
		'file': 'community/action/hljs.php',
		'finding': 'Variable $this might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" */\n"
				"\n"
				"// chose your favorite style (e.g. stackoverflow-dark.min.css)\n"
				"$hljs_css\t\t= 'default.min.css';\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"// chose your favorite style (e.g. stackoverflow-dark.min.css)\n"
				"$hljs_css\t\t= 'default.min.css';\n"
			),
		],
	},
	{
		'name': 'community/action/imageslider.php (-5,6 +5,13): exit;',
		'file': 'community/action/imageslider.php',
		'finding': 'Variable $this might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" */\n"
				"\n"
				"/*\n"
				"\timages as slider\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"/*\n"
				"\timages as slider\n"
			),
		],
	},
	{
		'name': 'community/action/imageslider.php (-28,6 +35,7): [owner="UserName"]',
		'file': 'community/action/imageslider.php',
		'guard': 'text',
		'pairs': [
			(
				"\t[owner=\"UserName\"]\n"
				"\t[media=1]\n"
				"\t[max=number]\n"
				"\t[direction=\"left|right\"]\n"
				"EOD;\n"
				"\n"
				"// set defaults\n"
			,
				"\t[owner=\"UserName\"]\n"
				"\t[media=1]\n"
				"\t[max=number]\n"
				"EOD;\n"
				"\n"
				"// set defaults\n"
			),
		],
	},
	{
		'name': "community/action/imageslider.php (-39,6 +47,7): $owner\t\t??= '';",
		'file': 'community/action/imageslider.php',
		'finding': 'Variable $direction might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"$owner\t\t??= '';\n"
				"$page\t\t??= '';\n"
				"$track\t\t??= 0;\n"
				"$direction\t??= 'left';\n"
				"\n"
				"if ($help)\n"
				"{\n"
			,
				"$owner\t\t??= '';\n"
				"$page\t\t??= '';\n"
				"$track\t\t??= 0;\n"
				"\n"
				"if ($help)\n"
				"{\n"
			),
		],
	},
	{
		'name': 'community/action/imageslider.php (-46,14 +55,7): return;',
		'file': 'community/action/imageslider.php',
		'guard': 'text',
		'pairs': [
			(
				"\treturn;\n"
				"}\n"
				"\n"
				"$limit = (is_numeric($max) && (int) $max > 0) ? (int) $max : 50;\n"
				"\n"
				"$order_by\t\t= match($order) {\n"
				"\t'ext'\t\t\t=> 'file_ext ASC',\n"
			,
				"\treturn;\n"
				"}\n"
				"\n"
				"if ($max)\n"
				"{\n"
				"\t$limit = $max;\n"
				"}\n"
				"else\n"
				"{\n"
				"\t$limit\t= 50;\n"
				"}\n"
				"\n"
				"$order_by\t\t= match($order) {\n"
				"\t'ext'\t\t\t=> 'file_ext ASC',\n"
			),
		],
	},
	{
		'name': 'community/action/imageslider.php (-73,7 +75,7): $time_on_slide\t\t\t= 6;',
		'file': 'community/action/imageslider.php',
		'finding': "Loose comparison using == between 'left' and 'right' will always evaluate to false. [identifier=equal.alwaysFalse]",
		'pairs': [
			(
				"$time_on_slide\t\t\t= 6;\n"
				"$time_between_slides\t= 1;\n"
				"$animation_timing\t\t= 'ease';\n"
				"$slidy_direction\t\t= $direction === 'right' ? 'right' : 'left';\n"
				"$css_animation_name\t\t= 'slidy';\n"
				"\n"
				"// options: data-caption, alt, none\n"
			,
				"$time_on_slide\t\t\t= 6;\n"
				"$time_between_slides\t= 1;\n"
				"$animation_timing\t\t= 'ease';\n"
				"$slidy_direction\t\t= 'left';\n"
				"$css_animation_name\t\t= 'slidy';\n"
				"\n"
				"// options: data-caption, alt, none\n"
			),
		],
	},
	{
		'name': 'community/action/imageslider.php (-145,9 +147,9): $count = $this->db->load_single(',
		'file': 'community/action/imageslider.php',
		'finding': "Offset 'n' might not exist on array<string, mixed>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\n"
				"\t$count = $this->db->load_single(\n"
				"\t\t\"SELECT COUNT(f.file_id) AS n \" .\n"
				"\t\t$selector, true) ?? [];\n"
				"\n"
				"\t$pagination = $this->pagination($count['n'] ?? 0, $limit, 'f');\n"
				"\n"
				"\t// load files list\n"
				"\t$files = $this->db->load_all(\n"
			,
				"\n"
				"\t$count = $this->db->load_single(\n"
				"\t\t\"SELECT COUNT(f.file_id) AS n \" .\n"
				"\t\t$selector, true);\n"
				"\n"
				"\t$pagination = $this->pagination($count['n'], $limit, 'f');\n"
				"\n"
				"\t// load files list\n"
				"\t$files = $this->db->load_all(\n"
			),
		],
	},
	{
		'name': 'community/action/imageslider.php (-309,7 +311,7): {',
		'file': 'community/action/imageslider.php',
		'finding': 'Access to private property Wacko::$file_cache. [identifier=property.private]',
		'pairs': [
			(
				"\t\t\t{\n"
				"\t\t\t\t$n++;\n"
				"\n"
				"\t\t\t\t$this->cache_file($file);\n"
				"\n"
				"\t\t\t\t$desc\t\t= $this->format($file['file_description'], 'typografica', ['lang' => $file['file_lang']]);\n"
			,
				"\t\t\t{\n"
				"\t\t\t\t$n++;\n"
				"\n"
				"\t\t\t\t$this->file_cache[$file['page_id']][$file['file_name']] = $file;\n"
				"\n"
				"\t\t\t\t$desc\t\t= $this->format($file['file_description'], 'typografica', ['lang' => $file['file_lang']]);\n"
			),
		],
	},
	{
		'name': "community/action/imageslider.php (-323,7 +325,7): $tpl->image\t\t= $this->link($path2 . $file_name, '', $text, '', $tra...",
		'file': 'community/action/imageslider.php',
		'guard': 'text',
		'pairs': [
			(
				"\n"
				"\t\t\t\t$tpl->image\t\t= $this->link($path2 . $file_name, '', $text, '', $track);\n"
				"\t\t\t\t$tpl->n\t\t\t= $n;\n"
				"\t\t\t\t$tpl->count\t\t= $count['n'] ?? 0;\n"
				"\t\t\t\t$tpl->desc\t\t= $desc;\n"
				"\t\t\t}\n"
				"\t\t}\n"
			,
				"\n"
				"\t\t\t\t$tpl->image\t\t= $this->link($path2 . $file_name, '', $text, '', $track);\n"
				"\t\t\t\t$tpl->n\t\t\t= $n;\n"
				"\t\t\t\t$tpl->count\t\t= $count['n'];\n"
				"\t\t\t\t$tpl->desc\t\t= $desc;\n"
				"\t\t\t}\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-5,6 +5,13): exit;',
		'file': 'community/action/messenger.php',
		'finding': 'Variable $this might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" */\n"
				"\n"
				"/*\n"
				" * messenger action:\n"
				" * https://wackowiki.org/doc/Dev/PatchesHacks/WikiMessenger\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"/*\n"
				" * messenger action:\n"
				" * https://wackowiki.org/doc/Dev/PatchesHacks/WikiMessenger\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-19,7 +26,7): $prefix = $this->prefix;',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\n"
				"$prefix = $this->prefix;\n"
				"\n"
				"$create_table = function() use ($prefix): void\n"
				"{\n"
				"\t$this->db->sql_query(\n"
				"\t\t\"CREATE TABLE IF NOT EXISTS {$prefix}messenger (\n"
			,
				"\n"
				"$prefix = $this->prefix;\n"
				"\n"
				"$create_table = function() use ($prefix)\n"
				"{\n"
				"\t$this->db->sql_query(\n"
				"\t\t\"CREATE TABLE IF NOT EXISTS {$prefix}messenger (\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-51,7 +58,7): );");',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t);\");\n"
				"};\n"
				"\n"
				"$select_user = function(int $user_id, int $to) use ($prefix, &$tpl): void\n"
				"{\n"
				"\t$users = $this->db->load_all(\n"
				"\t\t\"SELECT user_id, user_name\n"
			,
				"\t);\");\n"
				"};\n"
				"\n"
				"$select_user = function($user_id, $to) use ($prefix, &$tpl)\n"
				"{\n"
				"\t$users = $this->db->load_all(\n"
				"\t\t\"SELECT user_id, user_name\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-76,7 +83,7): }',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t}\n"
				"};\n"
				"\n"
				"$select_folder = function(int $user_id, string $folder = '') use ($prefix, &$tpl): void\n"
				"{\n"
				"\t$result = $this->db->load_all(\n"
				"\t\t\"SELECT DISTINCT info\n"
			,
				"\t}\n"
				"};\n"
				"\n"
				"$select_folder = function($user_id, $folder = '') use ($prefix, &$tpl)\n"
				"{\n"
				"\t$result = $this->db->load_all(\n"
				"\t\t\"SELECT DISTINCT info\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-96,7 +103,7): }',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t}\n"
				"};\n"
				"\n"
				"$get_message = function(int $user_id, int $message_id) use ($prefix): ?array\n"
				"{\n"
				"\treturn $this->db->load_single(\n"
				"\t\t\"SELECT *\n"
			,
				"\t}\n"
				"};\n"
				"\n"
				"$get_message = function($user_id, $message_id) use ($prefix)\n"
				"{\n"
				"\treturn $this->db->load_single(\n"
				"\t\t\"SELECT *\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-105,7 +112,7): AND message_id = " . (int) $message_id);',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\tAND message_id = \" . (int) $message_id);\n"
				"};\n"
				"\n"
				"$get_contacts = function(int $user_id) use ($prefix): array\n"
				"{\n"
				"\treturn $this->db->load_all(\n"
				"\t\t\"SELECT i.info, u.user_name\n"
			,
				"\t\t\tAND message_id = \" . (int) $message_id);\n"
				"};\n"
				"\n"
				"$get_contacts = function($user_id) use ($prefix)\n"
				"{\n"
				"\treturn $this->db->load_all(\n"
				"\t\t\"SELECT i.info, u.user_name\n"
			),
		],
	},
	{
		'name': "community/action/messenger.php (-125,13 +132,18): $folder\t\t\t= (string)\t($_GET['folder']\t\t\t?? '');",
		'file': 'community/action/messenger.php',
		'finding': 'Variable $nav_folder might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\n"
				"\t$folder\t\t\t= (string)\t($_GET['folder']\t\t\t?? '');\n"
				"\t$r_msg_folder\t= (string)\t($_REQUEST['msg_folder']\t?? '');\n"
				"\t$message_id\t\t= (int)\t\t($_GET['message_id']\t\t?? 0);\n"
				"\t$move2folder\t= (string)\t($_REQUEST['move2folder']\t?? '');\n"
				"\t$action\t\t\t= (string)\t($_GET['action']\t\t\t?? '');\n"
				"\t$to\t\t\t\t= (int)\t\t($_GET['to']\t\t\t\t?? 0);\n"
				"\n"
				"\tif (!$folder) {$folder = $r_msg_folder;}\n"
				"\n"
				"\t// the folder that the message of the request belongs to\n"
				"\t$msg_folder\t\t= '';\n"
				"\t// the title of the page of the messages\n"
				"\t$nav_folder\t\t= '';\n"
				"\n"
				"\t$tpl->style_n\t= true;\n"
				"\t$tpl->enter('x_');\n"
			,
				"\n"
				"\t$folder\t\t\t= (string)\t($_GET['folder']\t\t\t?? '');\n"
				"\t$r_msg_folder\t= (string)\t($_REQUEST['msg_folder']\t?? '');\n"
				"\t$message_id\t\t= (int)\t\t($_GET['message_id']\t\t?? null);\n"
				"\t$move2folder\t= (string)\t($_REQUEST['move2folder']\t?? '');\n"
				"\t$action\t\t\t= (string)\t($_GET['action']\t\t\t?? '');\n"
				"\t$to\t\t\t\t= (int)\t\t($_GET['to']\t\t\t\t?? null);\n"
				"\n"
				"\tif (!$folder) {$folder = $r_msg_folder;}\n"
				"\n"
				"\t$tpl->style_n\t= true;\n"
				"\t$tpl->enter('x_');\n"
			),
		],
	},
	{
		'name': "community/action/messenger.php (-145,7 +157,7): #'users'\t\t=> 'Users',",
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t#'users'\t\t=> 'Users',\n"
				"\t\t#'help'\t\t=> 'Help',\n"
				"\t];\n"
				"\t$mode\t\t\t= is_string($_GET[$mod_selector] ?? null) ? $_GET[$mod_selector] : '';\n"
				"\n"
				"\tif (!array_key_exists($mode, $modes))\n"
				"\t{\n"
			,
				"\t\t#'users'\t\t=> 'Users',\n"
				"\t\t#'help'\t\t=> 'Help',\n"
				"\t];\n"
				"\t$mode\t\t\t= @$_GET[$mod_selector];\n"
				"\n"
				"\tif (!array_key_exists($mode, $modes))\n"
				"\t{\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-197,7 +209,7): // IDs PROCESSING (COMMON PROCEDURES)',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t// IDs PROCESSING (COMMON PROCEDURES)\n"
				"\t$set = [];\n"
				"\n"
				"\tif (isset($_POST['id']) && is_array($_POST['id']))\n"
				"\t{\n"
				"\t\t// keep currently selected list items\n"
				"\t\tforeach ($_POST['id'] as $key => $val)\n"
			,
				"\t// IDs PROCESSING (COMMON PROCEDURES)\n"
				"\t$set = [];\n"
				"\n"
				"\tif (isset($_POST['id']))\n"
				"\t{\n"
				"\t\t// keep currently selected list items\n"
				"\t\tforeach ($_POST['id'] as $key => $val)\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-245,9 +257,9): $count = $this->db->load_single(',
		'file': 'community/action/messenger.php',
		'finding': "Offset 'n' might not exist on array<string, mixed>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\t\t$count = $this->db->load_single(\n"
				"\t\t\t\"SELECT COUNT(message_id) AS n \" .\n"
				"\t\t\t$selector\n"
				"\t\t\t, true) ?? [];\n"
				"\n"
				"\t\t$pagination = $this->pagination($count['n'] ?? 0, $limit, 'm' , ['action' => 'inbox']);\n"
				"\n"
				"\t\t$result = $this->db->load_all(\n"
				"\t\t\t\"SELECT m.*, u.user_name \" .\n"
			,
				"\t\t$count = $this->db->load_single(\n"
				"\t\t\t\"SELECT COUNT(message_id) AS n \" .\n"
				"\t\t\t$selector\n"
				"\t\t\t, true);\n"
				"\n"
				"\t\t$pagination = $this->pagination($count['n'], $limit, 'm' , ['action' => 'inbox']);\n"
				"\n"
				"\t\t$result = $this->db->load_all(\n"
				"\t\t\t\"SELECT m.*, u.user_name \" .\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-298,7 +310,7): $select_folder($user_id);',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t$select_folder($user_id);\n"
				"\t\t$tpl->leave(); // d_\n"
				"\n"
				"\t\tif (($count['n'] ?? 0) == 0)\n"
				"\t\t{\n"
				"\t\t\t$tpl->none = true;\n"
				"\t\t}\n"
			,
				"\t\t$select_folder($user_id);\n"
				"\t\t$tpl->leave(); // d_\n"
				"\n"
				"\t\tif ($count['n'] == 0)\n"
				"\t\t{\n"
				"\t\t\t$tpl->none = true;\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-330,39 +342,39): // [D] Send reply to the sender of a message',
		'file': 'community/action/messenger.php',
		'finding': "Offset 'subject' might not exist on array<string, mixed>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\t// [D] Send reply to the sender of a message\n"
				"\telse if ($action == 'reply')\n"
				"\t{\n"
				"\t\t$row = $get_message($user_id, $message_id) ?? [];\n"
				"\n"
				"\t\t$user = $this->db->load_single(\n"
				"\t\t\t\"SELECT user_id, user_name\n"
				"\t\t\tFROM {$prefix}user\n"
				"\t\t\tWHERE user_id = \" . (int) $to . \"\n"
				"\t\t\t\tLIMIT 1\") ?? [];\n"
				"\n"
				"\t\t$tpl->enter('d_');\n"
				"\n"
				"\t\t$tpl->subject\t\t\t= $this->_t('Re') . ' ' . ($row['subject'] ?? '');\n"
				"\t\t$tpl->userid\t\t\t= $user['user_id'] ?? 0;\n"
				"\t\t$tpl->username\t\t\t= $user['user_name'] ?? '';\n"
				"\t\t$tpl->hrefform\t\t\t= $this->href('', '', ['action' => 'store', 'replyto' => $message_id]);\n"
				"\t\t$tpl->textarea_origmsg\t=\t\"\\n\\n-------- \" . $this->_t('OriginalMessage') . \" --------\\n\" .\n"
				"\t\t\t\t\t\t\t\t\tstrip_tags($row['message'] ?? '') .\n"
				"\t\t\t\t\t\t\t\t\t\"\\n--------------------------------\\n\";\n"
				"\n"
				"\t\t$tpl->leave(); // d_\n"
				"\t}\n"
				"\n"
				"\t// [E] Forward message\n"
				"\telse if ($action == 'forward' && $message_id != 0)\n"
				"\t{\n"
				"\t\t$row = $get_message($user_id, $message_id) ?? [];\n"
				"\n"
				"\t\t$tpl->enter('e_');\n"
				"\n"
				"\t\t$tpl->subject\t\t\t= $this->_t('Fwd') . ' ' . ($row['subject'] ?? '');\n"
				"\t\t$tpl->hrefusers\t\t\t= $this->href('', '', ['action' => 'users']);\n"
				"\t\t$tpl->hrefform\t\t\t= $this->href('', '', ['action' => 'store']);\n"
				"\t\t$tpl->textarea_origmsg\t=\t\"\\n\\n-------- \" . $this->_t('ForwardedMessage') . \" --------\\n\" .\n"
				"\t\t\t\t\t\t\t\t\tstrip_tags($row['message'] ?? '') .\n"
				"\t\t\t\t\t\t\t\t\t\"\\n--------------------------------\\n\";\n"
				"\n"
				"\t\t$select_user($user_id, $to);\n"
			,
				"\t// [D] Send reply to the sender of a message\n"
				"\telse if ($action == 'reply')\n"
				"\t{\n"
				"\t\t$row = $get_message($user_id, $message_id);\n"
				"\n"
				"\t\t$user = $this->db->load_single(\n"
				"\t\t\t\"SELECT user_id, user_name\n"
				"\t\t\tFROM {$prefix}user\n"
				"\t\t\tWHERE user_id = \" . (int) $to . \"\n"
				"\t\t\t\tLIMIT 1\");\n"
				"\n"
				"\t\t$tpl->enter('d_');\n"
				"\n"
				"\t\t$tpl->subject\t\t\t= $this->_t('Re') . ' ' . $row['subject'];\n"
				"\t\t$tpl->userid\t\t\t= $user['user_id'];\n"
				"\t\t$tpl->username\t\t\t= $user['user_name'];\n"
				"\t\t$tpl->hrefform\t\t\t= $this->href('', '', ['action' => 'store', 'replyto' => $message_id]);\n"
				"\t\t$tpl->textarea_origmsg\t=\t\"\\n\\n-------- \" . $this->_t('OriginalMessage') . \" --------\\n\" .\n"
				"\t\t\t\t\t\t\t\t\tstrip_tags($row['message']) .\n"
				"\t\t\t\t\t\t\t\t\t\"\\n--------------------------------\\n\";\n"
				"\n"
				"\t\t$tpl->leave(); // d_\n"
				"\t}\n"
				"\n"
				"\t// [E] Forward message\n"
				"\telse if ($action == 'forward' && $message_id != '')\n"
				"\t{\n"
				"\t\t$row = $get_message($user_id, $message_id);\n"
				"\n"
				"\t\t$tpl->enter('e_');\n"
				"\n"
				"\t\t$tpl->subject\t\t\t= $this->_t('Fwd') . ' ' . $row['subject'];\n"
				"\t\t$tpl->hrefusers\t\t\t= $this->href('', '', ['action' => 'users']);\n"
				"\t\t$tpl->hrefform\t\t\t= $this->href('', '', ['action' => 'store']);\n"
				"\t\t$tpl->textarea_origmsg\t=\t\"\\n\\n-------- \" . $this->_t('ForwardedMessage') . \" --------\\n\" .\n"
				"\t\t\t\t\t\t\t\t\tstrip_tags($row['message']) .\n"
				"\t\t\t\t\t\t\t\t\t\"\\n--------------------------------\\n\";\n"
				"\n"
				"\t\t$select_user($user_id, $to);\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-381,9 +393,9): // [F] writes sent messages (original/forwarded) to the database',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t// [F] writes sent messages (original/forwarded) to the database\n"
				"\tif ($action == 'store')\n"
				"\t{\n"
				"\t\t$urgent\t\t= (int)\t\t($_POST['urgent']\t?? 0);\n"
				"\t\t$to\t\t\t= (int)\t\t($_POST['to']\t\t?? 0);\n"
				"\t\t$replyto\t= (int)\t\t($_GET['replyto']\t?? 0);\n"
				"\t\t$subject\t= (string)\t($_POST['subject']\t?? '');\n"
				"\t\t$message\t= (string)\t($_POST['message']\t?? '');\n"
			,
				"\t// [F] writes sent messages (original/forwarded) to the database\n"
				"\tif ($action == 'store')\n"
				"\t{\n"
				"\t\t$urgent\t\t= (int)\t\t($_POST['urgent']\t?? null);\n"
				"\t\t$to\t\t\t= (int)\t\t($_POST['to']\t\t?? null);\n"
				"\t\t$replyto\t= (int)\t\t($_GET['replyto']\t?? null);\n"
				"\t\t$subject\t= (string)\t($_POST['subject']\t?? '');\n"
				"\t\t$message\t= (string)\t($_POST['message']\t?? '');\n"
			),
		],
	},
	{
		'name': "community/action/messenger.php (-394,7 +406,7): $tpl->enter('f_');",
		'file': 'community/action/messenger.php',
		'finding': "Loose comparison using == between int and '' will always evaluate to false. [identifier=equal.alwaysFalse]",
		'pairs': [
			(
				"\t\t$tpl->enter('f_');\n"
				"\n"
				"\t\t// checks if the user exists and sends the message\n"
				"\t\tif ($subject == '' || $message == '' || $to == 0)\n"
				"\t\t{\n"
				"\t\t\t$tpl->x_hrefcompose\t= $this->href('', '', ['action' => 'compose']);\n"
				"\t\t}\n"
			,
				"\t\t$tpl->enter('f_');\n"
				"\n"
				"\t\t// checks if the user exists and sends the message\n"
				"\t\tif ($subject == '' || $message == '' || $to == '')\n"
				"\t\t{\n"
				"\t\t\t$tpl->x_hrefcompose\t= $this->href('', '', ['action' => 'compose']);\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-406,7 +418,7): "SELECT user_id, user_name',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t\t\t\"SELECT user_id, user_name\n"
				"\t\t\t\t\tFROM {$prefix}user\n"
				"\t\t\t\t\tWHERE user_id = \" . (int) $to . \"\n"
				"\t\t\t\t\tLIMIT 1\") ?? [];\n"
				"\n"
				"\t\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t\t\"INSERT INTO {$prefix}messenger (\n"
			,
				"\t\t\t\t\t\"SELECT user_id, user_name\n"
				"\t\t\t\t\tFROM {$prefix}user\n"
				"\t\t\t\t\tWHERE user_id = \" . (int) $to . \"\n"
				"\t\t\t\t\tLIMIT 1\");\n"
				"\n"
				"\t\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t\t\"INSERT INTO {$prefix}messenger (\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-430,7 +442,7): (int) $urgent . "',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t\t\t\t(int) $urgent . \"\n"
				"\t\t\t\t\t)\");\n"
				"\n"
				"\t\t\t\t$tpl->sendto\t= Ut::perc_replace($this->_t('MessageSentTo'), $user['user_name'] ?? '');\n"
				"\n"
				"\t\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t\t\"UPDATE {$prefix}messenger SET\n"
			,
				"\t\t\t\t\t\t(int) $urgent . \"\n"
				"\t\t\t\t\t)\");\n"
				"\n"
				"\t\t\t\t$tpl->sendto\t= Ut::perc_replace($this->_t('MessageSentTo'), $user['user_name']);\n"
				"\n"
				"\t\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t\t\"UPDATE {$prefix}messenger SET\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-458,9 +470,9): $count = $this->db->load_single(',
		'file': 'community/action/messenger.php',
		'finding': "Offset 'n' might not exist on array<string, mixed>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\t\t$count = $this->db->load_single(\n"
				"\t\t\t\"SELECT COUNT(message_id) AS n \" .\n"
				"\t\t\t$selector\n"
				"\t\t\t, true) ?? [];\n"
				"\n"
				"\t\t$pagination = $this->pagination($count['n'] ?? 0, $limit, 'm' , ['action' => 'sent']);\n"
				"\n"
				"\t\t$result = $this->db->load_all(\n"
				"\t\t\t\"SELECT m.*, u.user_name \" .\n"
			,
				"\t\t$count = $this->db->load_single(\n"
				"\t\t\t\"SELECT COUNT(message_id) AS n \" .\n"
				"\t\t\t$selector\n"
				"\t\t\t, true);\n"
				"\n"
				"\t\t$pagination = $this->pagination($count['n'], $limit, 'm' , ['action' => 'sent']);\n"
				"\n"
				"\t\t$result = $this->db->load_all(\n"
				"\t\t\t\"SELECT m.*, u.user_name \" .\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-468,6 +480,9): "ORDER BY m.datesent DESC " .',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t\"ORDER BY m.datesent DESC \" .\n"
				"\t\t\t$pagination['limit']);\n"
				"\n"
				"\t\t// the states of the messages: the site may add its own names to them\n"
				"\t\t$message_status = $this->_t_set('MessageStatus');\n"
				"\n"
				"\t\t$tpl->enter('g_');\n"
				"\n"
				"\t\t$tpl->pagination_text = $pagination['text'];\n"
			,
				"\t\t\t\"ORDER BY m.datesent DESC \" .\n"
				"\t\t\t$pagination['limit']);\n"
				"\n"
				"\t\t$tpl->enter('g_');\n"
				"\n"
				"\t\t$tpl->pagination_text = $pagination['text'];\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-477,7 +492,7): foreach ($result as $row)',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\tforeach ($result as $row)\n"
				"\t\t{\n"
				"\t\t\t$tpl->time\t\t\t= $row['datesent'];\n"
				"\t\t\t$tpl->status\t\t= $message_status[$row['status']] ?? (string) $row['status'];\n"
				"\t\t\t$tpl->subject\t\t= strip_tags($row['subject']);\n"
				"\t\t\t$tpl->username\t\t= $this->user_link($row['user_name'], true, false);\n"
				"\t\t\t$tpl->hrefview\t\t= $this->href('', '', ['action' => 'view_sent', 'message_id' => $row['message_id']]);\n"
			,
				"\t\tforeach ($result as $row)\n"
				"\t\t{\n"
				"\t\t\t$tpl->time\t\t\t= $row['datesent'];\n"
				"\t\t\t$tpl->status\t\t= $this->_t('MessageStatus')[$row['status']];\n"
				"\t\t\t$tpl->subject\t\t= strip_tags($row['subject']);\n"
				"\t\t\t$tpl->username\t\t= $this->user_link($row['user_name'], true, false);\n"
				"\t\t\t$tpl->hrefview\t\t= $this->href('', '', ['action' => 'view_sent', 'message_id' => $row['message_id']]);\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-512,9 +527,9): $count = $this->db->load_single(',
		'file': 'community/action/messenger.php',
		'finding': "Offset 'n' might not exist on array<string, mixed>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\t\t$count = $this->db->load_single(\n"
				"\t\t\t\"SELECT COUNT(message_id) AS n \" .\n"
				"\t\t\t$selector\n"
				"\t\t\t, true) ?? [];\n"
				"\n"
				"\t\t$pagination = $this->pagination($count['n'] ?? 0, $limit, 'm' , ['action' => 'message_folder', 'msg_folder' => $show_folder]);\n"
				"\n"
				"\t\t$result = $this->db->load_all(\n"
				"\t\t\t\"SELECT m.*, u.user_name \" .\n"
			,
				"\t\t$count = $this->db->load_single(\n"
				"\t\t\t\"SELECT COUNT(message_id) AS n \" .\n"
				"\t\t\t$selector\n"
				"\t\t\t, true);\n"
				"\n"
				"\t\t$pagination = $this->pagination($count['n'], $limit, 'm' , ['action' => 'message_folder', 'msg_folder' => $show_folder]);\n"
				"\n"
				"\t\t$result = $this->db->load_all(\n"
				"\t\t\t\"SELECT m.*, u.user_name \" .\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-564,7 +579,7): $select_folder($user_id);',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t$select_folder($user_id);\n"
				"\t\t$tpl->leave(); // d_\n"
				"\n"
				"\t\tif (($count['n'] ?? 0) == 0)\n"
				"\t\t{\n"
				"\t\t\t$tpl->nomessages = '<br>' . $this->_t('NoMessagesFolder') . '<br><br>';\n"
				"\t\t}\n"
			,
				"\t\t$select_folder($user_id);\n"
				"\t\t$tpl->leave(); // d_\n"
				"\n"
				"\t\tif ($count['n'] == 0)\n"
				"\t\t{\n"
				"\t\t\t$tpl->nomessages = '<br>' . $this->_t('NoMessagesFolder') . '<br><br>';\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-579,16 +594,16): FROM {$prefix}messenger m',
		'file': 'community/action/messenger.php',
		'finding': "Offset 'repliedto' might not exist on array<string, mixed>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\t\t\tFROM {$prefix}messenger m\n"
				"\t\t\t\tLEFT JOIN {$prefix}user u ON (m.user_from_id = u.user_id)\n"
				"\t\t\tWHERE m.user_to_id = \" . (int) $user_id . \"\n"
				"\t\t\t\tAND m.message_id = \" . (int) $message_id) ?? [];\n"
				"\n"
				"\t\tif ($row['repliedto'] ?? false)\n"
				"\t\t{\n"
				"\t\t\t$tpl->replied = '<span title=\"' . $this->_t('MessageReplied') . '\"> <small>' . $this->_t('RepliedTo') . '</small></span>';\n"
				"\t\t}\n"
				"\n"
				"\t\t$tpl->enter('i_');\n"
				"\n"
				"\t\tif (($row['user_to_id'] ?? 0) == $user_id)\n"
				"\t\t{\n"
				"\t\t\t$tpl->time\t\t\t= $row['datesent'];\n"
				"\t\t\t$tpl->subject\t\t= strip_tags($row['subject']);\n"
			,
				"\t\t\tFROM {$prefix}messenger m\n"
				"\t\t\t\tLEFT JOIN {$prefix}user u ON (m.user_from_id = u.user_id)\n"
				"\t\t\tWHERE m.user_to_id = \" . (int) $user_id . \"\n"
				"\t\t\t\tAND m.message_id = \" . (int) $message_id);\n"
				"\n"
				"\t\tif ($row['repliedto'])\n"
				"\t\t{\n"
				"\t\t\t$tpl->replied = '<span title=\"' . $this->_t('MessageReplied') . '\"> <small>' . $this->_t('RepliedTo') . '</small></span>';\n"
				"\t\t}\n"
				"\n"
				"\t\t$tpl->enter('i_');\n"
				"\n"
				"\t\tif ($row['user_to_id'] == $user_id)\n"
				"\t\t{\n"
				"\t\t\t$tpl->time\t\t\t= $row['datesent'];\n"
				"\t\t\t$tpl->subject\t\t= strip_tags($row['subject']);\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-621,14 +636,17): FROM {$prefix}messenger m',
		'file': 'community/action/messenger.php',
		'finding': "Offset 'user_from_id' might not exist on array<string, mixed>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\t\t\tFROM {$prefix}messenger m\n"
				"\t\t\t\tLEFT JOIN {$prefix}user u ON (m.user_to_id = u.user_id)\n"
				"\t\t\tWHERE m.user_from_id = \" . (int) $user_id . \"\n"
				"\t\t\t\tAND m.message_id = \" . (int) $message_id) ?? [];\n"
				"\n"
				"\t\t// the states of the messages: the site may add its own names to them\n"
				"\t\t$message_status = $this->_t_set('MessageStatus');\n"
				"\n"
				"\t\t$tpl->enter('j_');\n"
				"\n"
				"\t\tif (($row['user_from_id'] ?? 0) == $user_id)\n"
				"\t\t{\n"
				"\t\t\t$tpl->time\t\t\t= $row['datesent'];\n"
				"\t\t\t$tpl->status\t\t= $message_status[$row['status']] ?? (string) $row['status'];\n"
				"\t\t\t$tpl->subject\t\t= strip_tags($row['subject']);\n"
				"\t\t\t$tpl->username\t\t= $this->user_link($row['user_name'], true, false);\n"
				"\t\t\t$tpl->message\t\t= strip_tags($row['message']);\n"
			,
				"\t\t\tFROM {$prefix}messenger m\n"
				"\t\t\t\tLEFT JOIN {$prefix}user u ON (m.user_to_id = u.user_id)\n"
				"\t\t\tWHERE m.user_from_id = \" . (int) $user_id . \"\n"
				"\t\t\t\tAND m.message_id = \" . (int) $message_id);\n"
				"\n"
				"\t\t$tpl->enter('j_');\n"
				"\n"
				"\t\tif ($row['user_from_id'] == $user_id)\n"
				"\t\t{\n"
				"\t\t\t$tpl->time\t\t\t= $row['datesent'];\n"
				"\t\t\t$tpl->status\t\t= $this->_t('MessageStatus')[$row['status']];\n"
				"\t\t\t$tpl->subject\t\t= strip_tags($row['subject']);\n"
				"\t\t\t$tpl->username\t\t= $this->user_link($row['user_name'], true, false);\n"
				"\t\t\t$tpl->message\t\t= strip_tags($row['message']);\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-641,7 +659,7): // [K] Delete messages',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t// [K] Delete messages\n"
				"\telse if ($action == 'delete')\n"
				"\t{\n"
				"\t\tif (($_POST['_action'] ?? '') == 'delete_message')\n"
				"\t\t{\n"
				"\t\t\t$rs = $this->db->sql_query(\n"
				"\t\t\t\t\"DELETE FROM {$prefix}messenger\n"
			,
				"\t// [K] Delete messages\n"
				"\telse if ($action == 'delete')\n"
				"\t{\n"
				"\t\tif ($_POST['_action'] == 'delete_message')\n"
				"\t\t{\n"
				"\t\t\t$rs = $this->db->sql_query(\n"
				"\t\t\t\t\"DELETE FROM {$prefix}messenger\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-662,8 +680,8): // [L] Manage contacts list',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t// [L] Manage contacts list\n"
				"\telse if ($action == 'contacts')\n"
				"\t{\n"
				"\t\t$add_contact\t= (int)\t\t($_GET['contact']\t\t\t?? 0);\n"
				"\t\t$delete_contact\t= (int)\t\t($_GET['delete_contact']\t?? 0);\n"
				"\t\t$field1_value\t= (string)\t($_POST['field1_value']\t\t?? '');\n"
				"\t\t$field2_value\t= (string)\t($_POST['field2_value']\t\t?? '');\n"
			,
				"\t// [L] Manage contacts list\n"
				"\telse if ($action == 'contacts')\n"
				"\t{\n"
				"\t\t$add_contact\t= (int)\t\t($_GET['contact']\t\t\t?? null);\n"
				"\t\t$delete_contact\t= (int)\t\t($_GET['delete_contact']\t?? null);\n"
				"\t\t$field1_value\t= (string)\t($_POST['field1_value']\t\t?? '');\n"
				"\t\t$field2_value\t= (string)\t($_POST['field2_value']\t\t?? '');\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-673,7 +691,8): if ($insert)',
		'file': 'community/action/messenger.php',
		'finding': 'Parameter #2 $user_id of method Wacko::load_user() expects int, string given. [identifier=argument.type]',
		'pairs': [
			(
				"\n"
				"\t\tif ($insert)\n"
				"\t\t{\n"
				"\t\t\t// the contact is the name of a user of the wiki\n"
				"\t\t\tif ($this->load_user($field1_value))\n"
				"\t\t\t{\n"
				"\t\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t\t\"INSERT INTO {$prefix}messenger_info (\n"
			,
				"\n"
				"\t\tif ($insert)\n"
				"\t\t{\n"
				"\t\t\tif ($this->load_user('', $field1_value))\n"
				"\t\t\t{\n"
				"\t\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t\t\"INSERT INTO {$prefix}messenger_info (\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-746,7 +765,7): // [M] Manage folders',
		'file': 'community/action/messenger.php',
		'guard': 'text',
		'pairs': [
			(
				"\t// [M] Manage folders\n"
				"\telse if ($action == 'folders')\n"
				"\t{\n"
				"\t\t$delete_folder\t= (int)\t\t($_GET['delete_folder']\t\t?? 0);\n"
				"\t\t$folder\t\t\t= (string)\t($_GET['folder']\t\t\t?? '');\n"
				"\t\t$field1_value\t= (string)\t($_POST['field1_value']\t\t?? '');\n"
				"\t\t$field2_value\t= (string)\t($_POST['field2_value']\t\t?? '');\n"
			,
				"\t// [M] Manage folders\n"
				"\telse if ($action == 'folders')\n"
				"\t{\n"
				"\t\t$delete_folder\t= (int)\t\t($_GET['delete_folder']\t\t?? null);\n"
				"\t\t$folder\t\t\t= (string)\t($_GET['folder']\t\t\t?? '');\n"
				"\t\t$field1_value\t= (string)\t($_POST['field1_value']\t\t?? '');\n"
				"\t\t$field2_value\t= (string)\t($_POST['field2_value']\t\t?? '');\n"
			),
		],
	},
	{
		'name': 'community/action/messenger.php (-822,9 +841,9): $count = $this->db->load_single(',
		'file': 'community/action/messenger.php',
		'finding': "Offset 'n' might not exist on array<string, mixed>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\t\t$count = $this->db->load_single(\n"
				"\t\t\t\"SELECT COUNT(u.user_name) AS n \" .\n"
				"\t\t\t\"FROM {$prefix}user u \" .\n"
				"\t\t\t$sql_where, true) ?? [];\n"
				"\n"
				"\t\t$pagination = $this->pagination($count['n'] ?? 0, null, 'u', ['action' => 'users']);\n"
				"\t\t$tpl->pagination_text = $pagination['text'];\n"
				"\n"
				"\t\t$users = $this->db->load_all(\n"
			,
				"\t\t$count = $this->db->load_single(\n"
				"\t\t\t\"SELECT COUNT(u.user_name) AS n \" .\n"
				"\t\t\t\"FROM {$prefix}user u \" .\n"
				"\t\t\t$sql_where, true);\n"
				"\n"
				"\t\t$pagination = $this->pagination($count['n'], null, 'u', ['action' => 'users']);\n"
				"\t\t$tpl->pagination_text = $pagination['text'];\n"
				"\n"
				"\t\t$users = $this->db->load_all(\n"
			),
		],
	},
	{
		'name': 'community/action/scheduler.php (-5,6 +5,13): exit;',
		'file': 'community/action/scheduler.php',
		'finding': 'Variable $this might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" */\n"
				"\n"
				"/*\n"
				" * scheduler action:\n"
				" * https://wackowiki.org/doc/Dev/PatchesHacks/Scheduler\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"/*\n"
				" * scheduler action:\n"
				" * https://wackowiki.org/doc/Dev/PatchesHacks/Scheduler\n"
			),
		],
	},
	{
		'name': 'community/action/scheduler.php (-18,7 +25,7): $prefix = $this->prefix;',
		'file': 'community/action/scheduler.php',
		'guard': 'text',
		'pairs': [
			(
				"\n"
				"$prefix = $this->prefix;\n"
				"\n"
				"$create_table = function() use ($prefix): void\n"
				"{\n"
				"\t$this->db->sql_query(\n"
				"\t\t\"CREATE TABLE IF NOT EXISTS {$prefix}scheduler (\n"
			,
				"\n"
				"$prefix = $this->prefix;\n"
				"\n"
				"$create_table = function() use ($prefix)\n"
				"{\n"
				"\t$this->db->sql_query(\n"
				"\t\t\"CREATE TABLE IF NOT EXISTS {$prefix}scheduler (\n"
			),
		],
	},
	{
		'name': 'community/action/scheduler.php (-34,19 +41,21): };',
		'file': 'community/action/scheduler.php',
		'finding': "Offset 'locale' might not exist on array<string, string>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"};\n"
				"\n"
				"// FIXME: leading zero patch\n"
				"$zero_prefix = function(int|string $string): string\n"
				"{\n"
				"\t$number = (int) $string;\n"
				"\n"
				"\treturn\n"
				"\t\t(in_array($number, range(1, 9), true)\n"
				"\t\t\t? '0'\n"
				"\t\t\t: '') .\n"
				"\t\t$number;\n"
				"};\n"
				"\n"
				"$weekdays = function(string $pattern = 'EEEE'): array\n"
				"{\n"
				"\t$formatter = new IntlDateFormatter(\n"
				"\t\t$this->get_user()['user_lang'] ?? $this->lang['locale'] ?? 'en',\n"
				"\t\tIntlDateFormatter::NONE,\n"
				"\t\tIntlDateFormatter::NONE,\n"
				"\t\t'UTC',\n"
			,
				"};\n"
				"\n"
				"// FIXME: leading zero patch\n"
				"$zero_prefix = function($string)\n"
				"{\n"
				"\treturn\n"
				"\t\t(in_array($string, range(1, 9))\n"
				"\t\t\t? '0'\n"
				"\t\t\t: '') .\n"
				"\t\t$string;\n"
				"};\n"
				"\n"
				"$weekdays = function($pattern = 'EEEE'): array\n"
				"{\n"
				"\t$formatter = new IntlDateFormatter(\n"
				"\t\t$this->get_user()['user_lang'] ?? $this->lang['locale'],\n"
				"\t\tIntlDateFormatter::NONE,\n"
				"\t\tIntlDateFormatter::NONE,\n"
				"\t\t'UTC',\n"
			),
		],
	},
	{
		'name': 'community/action/scheduler.php (-55,17 +64,17): );',
		'file': 'community/action/scheduler.php',
		'finding': "Offset 'locale' might not exist on array<string, string>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\t);\n"
				"\n"
				"\treturn array_map(\n"
				"\t\tfunction(int $dow) use ($formatter): string {\n"
				"\t\t\treturn (string) $formatter->format((int) strtotime('next Sunday +' . $dow . ' days'));\n"
				"\t\t},\n"
				"\t\t[2, 3, 4, 5, 6, 7, 1] #range(1, 7)\n"
				"\t);\n"
				"};\n"
				"\n"
				"$months = function(string $pattern = 'MMMM'): array\n"
				"{\n"
				"\t$formatter = IntlDateFormatter::create(\n"
				"\t\t$this->get_user()['user_lang'] ?? $this->lang['locale'] ?? 'en',\n"
				"\t\tIntlDateFormatter::LONG,\n"
				"\t\tIntlDateFormatter::NONE,\n"
				"\t\t'UTC',\n"
			,
				"\t);\n"
				"\n"
				"\treturn array_map(\n"
				"\t\tfunction($dow) use ($formatter) {\n"
				"\t\t\treturn $formatter->format(strtotime('next Sunday +' . $dow . ' days'));\n"
				"\t\t},\n"
				"\t\t[2, 3, 4, 5, 6, 7, 1] #range(1, 7)\n"
				"\t);\n"
				"};\n"
				"\n"
				"$months = function($pattern = 'MMMM'): array\n"
				"{\n"
				"\t$formatter = IntlDateFormatter::create(\n"
				"\t\t$this->get_user()['user_lang'] ?? $this->lang['locale'],\n"
				"\t\tIntlDateFormatter::LONG,\n"
				"\t\tIntlDateFormatter::NONE,\n"
				"\t\t'UTC',\n"
			),
		],
	},
	{
		'name': 'community/action/scheduler.php (-73,22 +82,33): $pattern',
		'file': 'community/action/scheduler.php',
		'finding': 'Cannot call method format() on IntlDateFormatter|null. [identifier=method.nonObject]',
		'pairs': [
			(
				"\t\t$pattern\n"
				"\t);\n"
				"\n"
				"\t// the formatter could not be built: the wiki has no name of the locale\n"
				"\tif ($formatter === null)\n"
				"\t{\n"
				"\t\treturn [];\n"
				"\t}\n"
				"\n"
				"\treturn array_map(\n"
				"\t\tfunction(int $m) use ($formatter): string {\n"
				"\t\t\treturn (string) $formatter->format((int) mktime(0, 0, 0, $m, 2, 1970));\n"
				"\t\t},\n"
				"\t\trange(1, 12)\n"
				"\t);\n"
				"};\n"
				"\n"
				"// get the last day of the month\n"
				"$get_last_day_of_month\t= function (int $mon, int $year): int\n"
				"{\n"
				"\t$tday = 28;\n"
				"\n"
				"\tfor (; $tday <= 31; $tday++)\n"
				"\t{\n"
				"\t\t$tdate = getdate((int) mktime(0, 0, 0, $mon, $tday, $year));\n"
				"\n"
				"\t\tif ($tdate['mon'] != $mon)\n"
				"\t\t{\n"
				"\t\t\tbreak;\n"
				"\t\t}\n"
				"\t}\n"
				"\n"
				"\t$tday--;\n"
			,
				"\t\t$pattern\n"
				"\t);\n"
				"\n"
				"\treturn array_map(\n"
				"\t\tfunction($m) use ($formatter){\n"
				"\t\t\treturn $formatter->format(mktime(0, 0, 0, $m, 2, 1970));\n"
				"\t\t},\n"
				"\t\trange(1, 12)\n"
				"\t);\n"
				"};\n"
				"\n"
				"// get the last day of the month\n"
				"$get_last_day_of_month\t= function ($mon, $year)\n"
				"{\n"
				"\tfor ($tday = 28; $tday <= 31; $tday++)\n"
				"\t{\n"
				"\t\t$tdate = getdate(mktime(0, 0, 0, $mon, $tday, $year));\n"
				"\n"
				"\t\tif ($tdate['mon'] != $mon) break;\n"
				"\t}\n"
				"\n"
				"\t$tday--;\n"
			),
		],
	},
	{
		'name': "community/action/scheduler.php (-101,15 +121,15): $mod_selector\t= 'mode';",
		'file': 'community/action/scheduler.php',
		'finding': 'Parameter #1 $mon of closure expects int, string given. [identifier=argument.type]',
		'pairs': [
			(
				"$mod_selector\t= 'mode';\n"
				"$today_date\t\t= date('Y-m-d', time());\n"
				"\n"
				"$mode\t\t\t= is_string($_GET[$mod_selector] ?? null) ? $_GET[$mod_selector] : $mode_default;\n"
				"$date\t\t\t= is_string($_GET['date'] ?? null) ? $_GET['date'] : date('Y-m-d', time());\n"
				"\n"
				"if ($date && !$this->validate_date($date))\n"
				"{\n"
				"\t$date = date('Y-m-d', time());\n"
				"}\n"
				"\n"
				"[$year, $month, $day] = array_map('intval', explode('-', $date));\n"
				"\n"
				"// check for table\n"
				"# $create_table();\n"
			,
				"$mod_selector\t= 'mode';\n"
				"$today_date\t\t= date('Y-m-d', time());\n"
				"\n"
				"$mode\t\t\t= $_GET[$mod_selector]\t?? $mode_default;\n"
				"$date\t\t\t= $_GET['date']\t\t\t?? date('Y-m-d', time());\n"
				"\n"
				"if ($date && !$this->validate_date($date))\n"
				"{\n"
				"\t$date = date('Y-m-d', time());\n"
				"}\n"
				"\n"
				"[$year, $month, $day] = explode('-', $date);\n"
				"\n"
				"// check for table\n"
				"# $create_table();\n"
			),
		],
	},
	{
		'name': 'community/action/scheduler.php (-124,7 +144,7): if (!array_key_exists($mode, $tabs))',
		'file': 'community/action/scheduler.php',
		'finding': "Offset ''|'day'|'default'|'month'|'week' might not exist on array{default: 'SchedMonthlyView', day: 'SchedDailyView', week: 'SchedWeeklyView', month: 'SchedMonthlyCalendar'}. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\n"
				"if (!array_key_exists($mode, $tabs))\n"
				"{\n"
				"\t$mode = $mode_default;\n"
				"}\n"
				"\n"
				"// print navigation\n"
			,
				"\n"
				"if (!array_key_exists($mode, $tabs))\n"
				"{\n"
				"\t$mode = '';\n"
				"}\n"
				"\n"
				"// print navigation\n"
			),
		],
	},
	{
		'name': 'community/action/scheduler.php (-135,19 +155,19): // $month_name = $month;',
		'file': 'community/action/scheduler.php',
		'finding': 'Parameter #1 $timestamp of function getdate expects int|null, int|false given. [identifier=argument.type]',
		'pairs': [
			(
				"\n"
				"// $month_name = $month;\n"
				"$last_day\t\t= $get_last_day_of_month($month, $year);\n"
				"$tmp_date\t\t= getdate((int) mktime(0, 0, 0, $month, 1, $year));\n"
				"#$month_name\t= $tmp_date['month'];\n"
				"$firstw_day\t\t= (int) $tmp_date['wday'];\n"
				"\n"
				"$month_loc\t\t= $months();\n"
				"$month_name\t\t= $month_loc[$month - 1] ?? '';\n"
				"\n"
				"$display_date\t= $day . '. ' . $month_name . ' ' . $year . ':';\n"
				"\n"
				"$user_name\t\t= $this->get_user_name() ?? '';\n"
				"$user_id\t\t= $this->get_user_id();\n"
				"\n"
				"$schedule\t\t= is_string($_POST['schedule'] ?? null) ? $_POST['schedule'] : '';\n"
				"\n"
				"if (isset($_POST['save']))\n"
				"{\n"
			,
				"\n"
				"// $month_name = $month;\n"
				"$last_day\t\t= $get_last_day_of_month($month, $year);\n"
				"$tmp_date\t\t= getdate(mktime(0, 0, 0, $month, 1, $year));\n"
				"#$month_name\t= $tmp_date['month'];\n"
				"$firstw_day\t\t= $tmp_date['wday'];\n"
				"\n"
				"$month_loc\t\t= $months();\n"
				"$month_name\t\t= $month_loc[(int) $month - 1];\n"
				"\n"
				"$display_date\t= $day . '. ' . $month_name . ' ' . $year . ':';\n"
				"\n"
				"$user_name\t\t= $this->get_user_name();\n"
				"$user_id\t\t= $this->get_user_id();\n"
				"\n"
				"$schedule\t\t= $_POST['schedule'] ?? '';\n"
				"\n"
				"if (isset($_POST['save']))\n"
				"{\n"
			),
		],
	},
	{
		'name': 'community/action/scheduler.php (-184,17 +204,17): AND date\t= " . $this->db->q($date) . "',
		'file': 'community/action/scheduler.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\tAND date\t= \" . $this->db->q($date) . \"\n"
				"\tLIMIT 1\");\n"
				"\n"
				"$schedule\t= (string) ($result['schedule'] ?? '');\n"
				"\n"
				"// dates\n"
				"$prev_day\t\t= $year . '-' . $month . '-' . $zero_prefix((($day - 1) < 1) ? $last_day : $day - 1);\n"
				"$next_day\t\t= $year . '-' . $month . '-' . $zero_prefix((($day + 1) > $last_day) ? 1 : $day + 1);\n"
				"\n"
				"$prev_week\t\t= $year . '-' . $month . '-' . $zero_prefix((($day - 1) < 1) ? $last_day : $day - 7);\n"
				"$next_week\t\t= $year . '-' . $month . '-' . $zero_prefix((($day + 1) > $last_day) ? 1 : $day + 7);\n"
				"\n"
				"$prev_month\t\t= ((($month - 1) <  1) ? $year - 1 : $year) . '-' . $zero_prefix((($month - 1) <  1) ? 12 : $month - 1) . '-' . $day;\n"
				"$next_month\t\t= ((($month + 1) > 12) ? $year + 1 : $year) . '-' . $zero_prefix((($month + 1) > 12) ?  1 : $month + 1) . '-' . $day;\n"
				"\n"
				"// href\n"
				"$href_prev_day\t\t= $this->href('', '', ['mode' => $mode, 'date' => $prev_day]);\n"
			,
				"\t\tAND date\t= \" . $this->db->q($date) . \"\n"
				"\tLIMIT 1\");\n"
				"\n"
				"$schedule\t= $result['schedule'] ?? '';\n"
				"\n"
				"// dates\n"
				"$prev_day\t\t= $year . '-' . $month . '-' . $zero_prefix(((($day - 1) < 1) ? $last_day : $day - 1));\n"
				"$next_day\t\t= $year . '-' . $month . '-' . $zero_prefix(((($day + 1) > $last_day) ? 1 : $day + 1));\n"
				"\n"
				"$prev_week\t\t= $year . '-' . $month . '-' . $zero_prefix(((($day - 1) < 1) ? $last_day : $day - 7));\n"
				"$next_week\t\t= $year . '-' . $month . '-' . $zero_prefix(((($day + 1) > $last_day) ? 1 : $day + 7));\n"
				"\n"
				"$prev_month\t\t= ((($month - 1) <  1) ? $year - 1 : $year) . '-' . $zero_prefix(((($month - 1) <  1) ? 12 : $month - 1)) . '-' . $day;\n"
				"$next_month\t\t= ((($month + 1) > 12) ? $year + 1 : $year) . '-' . $zero_prefix(((($month + 1) > 12) ?  1 : $month + 1)) . '-' . $day;\n"
				"\n"
				"// href\n"
				"$href_prev_day\t\t= $this->href('', '', ['mode' => $mode, 'date' => $prev_day]);\n"
			),
		],
	},
	{
		'name': 'community/action/scheduler.php (-214,14 +234,14): {',
		'file': 'community/action/scheduler.php',
		'guard': 'text',
		'pairs': [
			(
				"{\n"
				"\t$tpl->enter('day_');\n"
				"\t$printout\t\t= str_replace(\"\\r\", '', $schedule);\n"
				"\t$printout\t\t= preg_replace(\"/(\\n){1,}/\", '</p><hr><p>', $printout) ?? $printout;\n"
				"\t$print_owner\t= $user_name . ' ' . $this->_t('SchedLabel');\n"
				"\n"
				"\t$tpl->nav2_prevday\t= $href_prev_day;\n"
				"\t$tpl->nav2_nextday\t= $href_next_day;\n"
				"\t$tpl->nav2_label\t= $print_owner . ' ' . $display_date;\n"
				"\n"
				"\tif ($this->get_user())\n"
				"\t{\n"
				"\t\t$tpl->tasks = $printout ?: $this->_t('SchedNoEntries');\n"
				"\t}\n"
			,
				"{\n"
				"\t$tpl->enter('day_');\n"
				"\t$printout\t\t= str_replace(\"\\r\", '', $schedule);\n"
				"\t$printout\t\t= preg_replace(\"/(\\n){1,}/\", '</p><hr><p>', $printout);\n"
				"\t$print_owner\t= $user_name . ' ' . $this->_t('SchedLabel');\n"
				"\n"
				"\t$tpl->nav2_prevday\t= $href_prev_day;\n"
				"\t$tpl->nav2_nextday\t= $href_next_day;\n"
				"\t$tpl->nav2_label\t= $print_owner . ' ' . $display_date;\n"
				"\n"
				"\tif ($user = $this->get_user())\n"
				"\t{\n"
				"\t\t$tpl->tasks = $printout ?: $this->_t('SchedNoEntries');\n"
				"\t}\n"
			),
		],
	},
	{
		'name': 'community/action/scheduler.php (-263,9 +283,12): AND date\t>= " . $this->db->q($year . \'-\' . $month .     \'-\' . \'01\')...',
		'file': 'community/action/scheduler.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\tAND date\t>= \" . $this->db->q($year . '-' . $month .     '-' . '01') . \"\n"
				"\t\t\tAND date\t<  \" . $this->db->q($year . '-' . $zero_prefix($month + 1) . '-' . '01'));\n"
				"\n"
				"\t// the schedules of the days of the month: the name of the day and its text\n"
				"\t$schedule_map = [];\n"
				"\n"
				"\tforeach ($results as $record)\n"
				"\t{\n"
				"\t\t$schedule_map[(string) $record['date']] = (string) $record['schedule'];\n"
				"\t}\n"
				"\n"
				"\t$tpl->enter('d_');\n"
			,
				"\t\t\tAND date\t>= \" . $this->db->q($year . '-' . $month .     '-' . '01') . \"\n"
				"\t\t\tAND date\t<  \" . $this->db->q($year . '-' . $zero_prefix($month + 1) . '-' . '01'));\n"
				"\n"
				"\tforeach ($results as $record)\n"
				"\t{\n"
				"\t\t$result[$record['date']] = $record['schedule'];\n"
				"\t}\n"
				"\n"
				"\t$tpl->enter('d_');\n"
			),
		],
	},
	{
		'name': 'community/action/scheduler.php (-303,24 +326,22): $token\t= false;',
		'file': 'community/action/scheduler.php',
		'finding': 'Parameter #3 $subject of function preg_replace expects array<float|int|string>|string, array<string>|string|null given. [identifier=argument.type]',
		'pairs': [
			(
				"\t\t\t$token\t= false;\n"
				"\t\t}\n"
				"\n"
				"\t\t$day_output\t= $schedule_map[$_date] ?? '';\n"
				"\t\t$day_output\t= str_replace(\"\\r\", '', $day_output);\n"
				"\t\t// replace <some text>@...\\n with <some text> \\n\n"
				"\t\t#$day_output\t= preg_replace(\"/(.*?\\w+?.*?)@(.*?)\\n+?/\", \"$1\\n\", $day_output); // fails: debug!\n"
				"\t\t// replace @...\\n with nothing\n"
				"\t\t$day_output\t= preg_replace(\"/(.*?)@(.*?)\\n/\", '', $day_output) ?? $day_output;\n"
				"\t\t$day_output\t= preg_replace(\"/(.*?)@(.*)/\", \"$1\", $day_output) ?? $day_output;\n"
				"\t\t// replace <newline> with <br>\n"
				"\t\t$day_output\t= str_replace(\"\\n\", '<br>', $day_output);\n"
				"\n"
				"\t\t$printme\t= '';\n"
				"\n"
				"\t\tif ($token)\n"
				"\t\t{\n"
				"\t\t\t#$printme = ' <a href=\"' . $this->href('', '', ['mode' => $mode_day, 'date' => $_date, '#' => 'entry-box']) . '\"><small>[Print Day]</small></a>';\n"
				"\t\t}\n"
				"\n"
				"\t\t$tpl->href\t\t\t= $this->href('', '', ['date' => $_date, '#' => 'entry-box']);\n"
				"\t\t#$tpl->href2\t\t\t= $this->href('', '', ['mode' => $mode_month, 'date' => $_date, '#' => 'entry-box']);\n"
			,
				"\t\t\t$token\t= false;\n"
				"\t\t}\n"
				"\n"
				"\t\t$day_output\t= $result[$_date] ?? '';\n"
				"\t\t$day_output\t= str_replace(\"\\r\", '', $day_output);\n"
				"\t\t// replace <some text>@...\\n with <some text> \\n\n"
				"\t\t#$day_output\t= preg_replace(\"/(.*?\\w+?.*?)@(.*?)\\n+?/\", \"$1\\n\", $day_output); // fails: debug!\n"
				"\t\t// replace @...\\n with nothing\n"
				"\t\t$day_output\t= preg_replace(\"/(.*?)@(.*?)\\n/\", '', $day_output);\n"
				"\t\t$day_output\t= preg_replace(\"/(.*?)@(.*)/\", \"$1\", $day_output);\n"
				"\t\t// replace <newline> with <br>\n"
				"\t\t$day_output\t= str_replace(\"\\n\", '<br>', $day_output);\n"
				"\n"
				"\t\tif ($token)\n"
				"\t\t{\n"
				"\t\t\t#$printme = ' <a href=\"' . $this->href('', '', ['mode' => $mode_day, 'date' => $_date, '#' => 'entry-box']) . '\"><small>[Print Day]</small></a>';\n"
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t$printme = '';\n"
				"\t\t}\n"
				"\n"
				"\t\t$tpl->href\t\t\t= $this->href('', '', ['date' => $_date, '#' => 'entry-box']);\n"
				"\t\t#$tpl->href2\t\t\t= $this->href('', '', ['mode' => $mode_month, 'date' => $_date, '#' => 'entry-box']);\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-5,6 +5,13): exit;',
		'file': 'community/action/search_binary.php',
		'finding': 'Undefined variable: $this [identifier=variable.undefined]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" */\n"
				"\n"
				"/*\n"
				" TODO:\n"
				" - put target with regex data in session\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"/*\n"
				" TODO:\n"
				" - put target with regex data in session\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-27,15 +34,15): EOD;',
		'file': 'community/action/search_binary.php',
		'finding': 'Left side of || is always false. [identifier=booleanOr.leftAlwaysFalse]',
		'pairs': [
			(
				"EOD;\n"
				"\n"
				"// functions\n"
				"$search_text = function (string $target, string $tag, bool $use_regex, int $limit, array $filter = [], bool $deleted = false): array\n"
				"{\n"
				"\t$category_ids\t= $filter['category_ids'] ?? null;\n"
				"\t$lang\t\t\t= $filter['lang'] ?? null;\n"
				"\t$comments\t\t= $filter['comments'] ?? null;\n"
				"\t$pages\t\t\t= $filter['pages'] ?? null;\n"
				"\t$titles\t\t\t= $filter['titles'] ?? null;\n"
				"\t$prefix\t\t\t= $this->prefix;\n"
				"\t$match\t\t\t= '';\n"
				"\n"
				"\t// choose match scope\n"
				"\tif (($pages || $comments) && $titles)\n"
			,
				"EOD;\n"
				"\n"
				"// functions\n"
				"$search_text = function ($target, $tag, $use_regex, $limit, $filter = [], $deleted = false)\n"
				"{\n"
				"\t$category_ids\t= null;\n"
				"\t$lang\t\t\t= null;\n"
				"\t$comments\t\t= null;\n"
				"\t$pages\t\t\t= null;\n"
				"\t$titles\t\t\t= null;\n"
				"\t$prefix\t\t\t= $this->prefix;\n"
				"\textract($filter, EXTR_IF_EXISTS);\n"
				"\n"
				"\t// choose match scope\n"
				"\tif (($pages || $comments) && $titles)\n"
			),
		],
	},
	{
		'name': "community/action/search_binary.php (-64,6 +71,11): : '(CAST(a.title AS ' . $this->db->binary() . ') LIKE '\t\t. $this->d...",
		'file': 'community/action/search_binary.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t\t: '(CAST(a.title AS ' . $this->db->binary() . ') LIKE '\t\t. $this->db->q('%' . $target . '%') . ') '\n"
				"\t\t);\n"
				"\t}\n"
				"\telse\n"
				"\t{\n"
				"\t\t// no scope: the search does not match anything\n"
				"\t\treturn [[], [], 0];\n"
				"\t}\n"
				"\n"
				"\t// namespace: include tag and tag/%, not tag%\n"
				"\t$selector =\n"
			,
				"\t\t\t\t: '(CAST(a.title AS ' . $this->db->binary() . ') LIKE '\t\t. $this->db->q('%' . $target . '%') . ') '\n"
				"\t\t);\n"
				"\t}\n"
				"\n"
				"\t// namespace: include tag and tag/%, not tag%\n"
				"\t$selector =\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-106,9 +118,9): $count = $this->db->load_single(',
		'file': 'community/action/search_binary.php',
		'finding': "Offset 'n' might not exist on array<string, mixed>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\t$count = $this->db->load_single(\n"
				"\t\t'SELECT COUNT(a.page_id) AS n ' .\n"
				"\t\t'FROM ' . $prefix . 'page a ' .\n"
				"\t\t$selector, true) ?? [];\n"
				"\n"
				"\t$pagination = $this->pagination($count['n'] ?? 0, $limit, 'p',\n"
				"\t\t#\t\t\t\t\t\t\t  ['target'\t\t\t=> $target]\n"
				"\t\t#+\n"
				"\t\t  (!empty($lang)\t\t\t? ['lang'\t\t\t=> $lang]\t\t\t: [])\n"
			,
				"\t$count = $this->db->load_single(\n"
				"\t\t'SELECT COUNT(a.page_id) AS n ' .\n"
				"\t\t'FROM ' . $prefix . 'page a ' .\n"
				"\t\t$selector, true);\n"
				"\n"
				"\t$pagination = $this->pagination($count['n'], $limit, 'p',\n"
				"\t\t#\t\t\t\t\t\t\t  ['target'\t\t\t=> $target]\n"
				"\t\t#+\n"
				"\t\t  (!empty($lang)\t\t\t? ['lang'\t\t\t=> $lang]\t\t\t: [])\n"
			),
		],
	},
	{
		'name': "community/action/search_binary.php (-130,11 +142,12): 'ORDER BY a.tag ' .",
		'file': 'community/action/search_binary.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t'ORDER BY a.tag ' .\n"
				"\t\t$pagination['limit']);\n"
				"\n"
				"\t$page_ids = [];\n"
				"\n"
				"\tforeach ($results as $result)\n"
				"\t{\n"
				"\t\t$this->cache_page($result, true);\n"
				"\t\t$page_ids[] = $result['page_id'];\n"
				"\t}\n"
				"\n"
				"\tif (!empty($page_ids))\n"
			,
				"\t\t'ORDER BY a.tag ' .\n"
				"\t\t$pagination['limit']);\n"
				"\n"
				"\tforeach ($results as $result)\n"
				"\t{\n"
				"\t\t$this->cache_page($result, true);\n"
				"\t\t$page_ids[] = $result['page_id'];\n"
				"\t\t$this->page_id_cache[$result['tag']] = $result['page_id'];\n"
				"\t}\n"
				"\n"
				"\tif (!empty($page_ids))\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-143,16 +156,16): $this->preload_categories($page_ids);',
		'file': 'community/action/search_binary.php',
		'finding': 'Parameter #3 $subject of function preg_replace expects array<float|int|string>|string, string|null given. [identifier=argument.type]',
		'pairs': [
			(
				"\t\t$this->preload_categories($page_ids);\n"
				"\t}\n"
				"\n"
				"\treturn [$results, $pagination, $count['n'] ?? 0];\n"
				"};\n"
				"\n"
				"$space_to_nbsp = function (string $message): string\n"
				"{\n"
				"\t$msg = Ut::html($message);\n"
				"\n"
				"\t$msg = preg_replace('/^ /m',\tNBSP . ' ', $msg) ?? $msg;\n"
				"\t$msg = preg_replace('/ $/m',\t' ' . NBSP, $msg) ?? $msg;\n"
				"\t$msg = preg_replace('/  /',\t\tNBSP . ' ', $msg) ?? $msg;\n"
				"\n"
				"\treturn $msg;\n"
				"};\n"
			,
				"\t\t$this->preload_categories($page_ids);\n"
				"\t}\n"
				"\n"
				"\treturn [$results, $pagination, $count['n']];\n"
				"};\n"
				"\n"
				"$space_to_nbsp = function ($message)\n"
				"{\n"
				"\t$msg = Ut::html($message);\n"
				"\n"
				"\t$msg = preg_replace('/^ /m',\tNBSP . ' ', $msg);\n"
				"\t$msg = preg_replace('/ $/m',\t' ' . NBSP, $msg);\n"
				"\t$msg = preg_replace('/  /',\t\tNBSP . ' ', $msg);\n"
				"\n"
				"\treturn $msg;\n"
				"};\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-161,7 +174,7): * Remove bytes that represent an incomplete Unicode character',
		'file': 'community/action/search_binary.php',
		'guard': 'text',
		'pairs': [
			(
				" * Remove bytes that represent an incomplete Unicode character\n"
				" * at the end of string (e.g. bytes of the char are missing)\n"
				" */\n"
				"$remove_bad_char_last = function (string $string): string\n"
				"{\n"
				"\tif ($string != '')\n"
				"\t{\n"
			,
				" * Remove bytes that represent an incomplete Unicode character\n"
				" * at the end of string (e.g. bytes of the char are missing)\n"
				" */\n"
				"$remove_bad_char_last = function ($string)\n"
				"{\n"
				"\tif ($string != '')\n"
				"\t{\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-191,7 +204,7): * Remove bytes that represent an incomplete Unicode character',
		'file': 'community/action/search_binary.php',
		'guard': 'text',
		'pairs': [
			(
				" * Remove bytes that represent an incomplete Unicode character\n"
				" * at the start of string (e.g. bytes of the char are missing)\n"
				" */\n"
				"$remove_bad_char_first = function (string $string): string\n"
				"{\n"
				"\tif ($string != '')\n"
				"\t{\n"
			,
				" * Remove bytes that represent an incomplete Unicode character\n"
				" * at the start of string (e.g. bytes of the char are missing)\n"
				" */\n"
				"$remove_bad_char_first = function ($string)\n"
				"{\n"
				"\tif ($string != '')\n"
				"\t{\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-200,7 +213,7): if ($char >= 0x80 && $char < 0xc0)',
		'file': 'community/action/search_binary.php',
		'finding': 'Anonymous function should return string but returns string|null. [identifier=return.type]',
		'pairs': [
			(
				"\t\tif ($char >= 0x80 && $char < 0xc0)\n"
				"\t\t{\n"
				"\t\t\t// chopped in the middle of a character; remove the whole thing\n"
				"\t\t\t$string = preg_replace('/^[\\x80-\\xbf]+/', '', $string) ?? $string;\n"
				"\t\t}\n"
				"\t}\n"
			,
				"\t\tif ($char >= 0x80 && $char < 0xc0)\n"
				"\t\t{\n"
				"\t\t\t// chopped in the middle of a character; remove the whole thing\n"
				"\t\t\t$string = preg_replace('/^[\\x80-\\xbf]+/', '', $string);\n"
				"\t\t}\n"
				"\t}\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-211,7 +224,7): * Truncate a string to a specified length in bytes, appending an op...',
		'file': 'community/action/search_binary.php',
		'guard': 'text',
		'pairs': [
			(
				" * Truncate a string to a specified length in bytes, appending an optional\n"
				" * string (e.g. for ellipsis)\n"
				" */\n"
				"$truncate_string = function (string $string, int $length = 80, string $ellipsis = '...') use ($remove_bad_char_first, $remove_bad_char_last): string\n"
				"{\n"
				"\tif (strlen($string) <= abs($length))\n"
				"\t{\n"
			,
				" * Truncate a string to a specified length in bytes, appending an optional\n"
				" * string (e.g. for ellipsis)\n"
				" */\n"
				"$truncate_string = function ($string, $length = 80, $ellipsis = '...') use ($remove_bad_char_first, $remove_bad_char_last)\n"
				"{\n"
				"\tif (strlen($string) <= abs($length))\n"
				"\t{\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-239,7 +252,7): return $string;',
		'file': 'community/action/search_binary.php',
		'finding': 'Parameter #2 $length of closure expects int, float|int given. [identifier=argument.type]',
		'pairs': [
			(
				"\treturn $string;\n"
				"};\n"
				"\n"
				"$extract_context = function (string $text, string $target, bool $use_regex = false, int $padding = 40) use ($space_to_nbsp, $truncate_string): string\n"
				"{\n"
				"\t// get all indexes\n"
				"\tif ($use_regex)\n"
			,
				"\treturn $string;\n"
				"};\n"
				"\n"
				"$extract_context = function ($text, $target, $use_regex = false, $padding = 40) use ($space_to_nbsp, $truncate_string)\n"
				"{\n"
				"\t// get all indexes\n"
				"\tif ($use_regex)\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-302,7 +315,7): $context\t\t\t.= $space_to_nbsp($context_before);',
		'file': 'community/action/search_binary.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t$context\t\t\t.= $space_to_nbsp($context_before);\n"
				"\t\t$snippet\t\t\t=  $space_to_nbsp(substr($text, $index, $len));\n"
				"\n"
				"\t\t$context\t\t\t.= preg_replace($target_str, '<code>\\0</code>', $snippet) ?? $snippet;\n"
				"\t\t$context\t\t\t.= $space_to_nbsp($context_after);\n"
				"\t}\n"
			,
				"\t\t$context\t\t\t.= $space_to_nbsp($context_before);\n"
				"\t\t$snippet\t\t\t=  $space_to_nbsp(substr($text, $index, $len));\n"
				"\n"
				"\t\t$context\t\t\t.= preg_replace($target_str, '<code>\\0</code>', $snippet);\n"
				"\t\t$context\t\t\t.= $space_to_nbsp($context_after);\n"
				"\t}\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-311,7 +324,7): return $context;',
		'file': 'community/action/search_binary.php',
		'guard': 'text',
		'pairs': [
			(
				"\treturn $context;\n"
				"};\n"
				"\n"
				"$search_form = function (array $o) use ($tpl): void\n"
				"{\n"
				"\t$category_ids\t\t= $o['filter']['category_ids'];\n"
			,
				"\treturn $context;\n"
				"};\n"
				"\n"
				"$search_form = function (array $o) use ($tpl)\n"
				"{\n"
				"\t$category_ids\t\t= $o['filter']['category_ids'];\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-335,7 +348,7): if ($this->db->multilanguage)',
		'file': 'community/action/search_binary.php',
		'finding': 'Offset string does not exist on string. [identifier=offsetAccess.notFound]',
		'pairs': [
			(
				"\n"
				"\t\tif ($this->db->multilanguage)\n"
				"\t\t{\n"
				"\t\t\t$languages\t\t\t= $this->_t_set('LanguageArray');\n"
				"\t\t\t$langs\t\t\t\t= $this->http->available_languages();\n"
				"\t\t\t$tpl->l_selected\t= $o['lang'] ? null : ' selected';\n"
			,
				"\n"
				"\t\tif ($this->db->multilanguage)\n"
				"\t\t{\n"
				"\t\t\t$languages\t\t\t= $this->_t('LanguageArray');\n"
				"\t\t\t$langs\t\t\t\t= $this->http->available_languages();\n"
				"\t\t\t$tpl->l_selected\t= $o['lang'] ? null : ' selected';\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-357,7 +370,7): $tpl->leave(); // search_',
		'file': 'community/action/search_binary.php',
		'finding': 'Anonymous function has an unused use $search_text. [identifier=closure.unusedUse]',
		'pairs': [
			(
				"\t$tpl->leave(); // search_\n"
				"};\n"
				"\n"
				"$show_matches = function (array $pages, array $pagination, int $tcount, int $max, array $o) use ($tpl, $extract_context): void\n"
				"{\n"
				"\t$tpl->enter('matches_');\n"
			,
				"\t$tpl->leave(); // search_\n"
				"};\n"
				"\n"
				"$show_matches = function ($pages, $pagination, $tcount, $max, array $o) use ($tpl, $search_text, $extract_context)\n"
				"{\n"
				"\t$tpl->enter('matches_');\n"
			),
		],
	},
	{
		'name': "community/action/search_binary.php (-370,12 +383,13): $tpl->pagination_text\t= $pagination['text'];",
		'file': 'community/action/search_binary.php',
		'finding': 'Variable $replace_set might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\t$tpl->pagination_text\t= $pagination['text'];\n"
				"\t$tpl->enter('l_');\n"
				"\n"
				"\t$n\t\t\t= 0;\n"
				"\t$replace_set\t= [];\n"
				"\n"
				"\tforeach ($pages as $p)\n"
				"\t{\n"
				"\t\tif (!$this->db->hide_locked || $this->has_access('read', $p['page_id']))\n"
				"\t\t{\n"
				"\t\t\t$preview\t= '';\n"
				"\n"
				"\t\t\t// generate preview\n"
			,
				"\t$tpl->pagination_text\t= $pagination['text'];\n"
				"\t$tpl->enter('l_');\n"
				"\n"
				"\tforeach ($pages as $n => $p)\n"
				"\t{\n"
				"\t\tif (!$this->db->hide_locked || $this->has_access('read', $p['page_id']))\n"
				"\t\t{\n"
				"\t\t\t$tpl->delim = $n++;\n"
				"\n"
				"\t\t\t$preview\t= '';\n"
				"\n"
				"\t\t\t// generate preview\n"
			),
		],
	},
	{
		'name': "community/action/search_binary.php (-384,10 +398,11): $preview\t= $extract_context($p['body'], $o['target'], $o['use_regex...",
		'file': 'community/action/search_binary.php',
		'finding': 'If condition is always false. [identifier=if.alwaysFalse]',
		'pairs': [
			(
				"\t\t\t\t$preview\t= $extract_context($p['body'], $o['target'], $o['use_regex'], $o['padding']);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$replace_set[] = $p['page_id'];\n"
				"\n"
				"\t\t\t$tpl->enter('l_');\n"
				"\n"
				"\t\t\t$tpl->delim\t\t= $n++;\n"
				"\t\t\t$tpl->link\t\t= $this->link('/' . $p['tag'], '', ($o['title'] ? $p['title'] : $p['tag']), '', false);\n"
				"\t\t\t$tpl->userlink\t= $this->user_link($p['user_name'], false, false);\n"
				"\t\t\t$tpl->mtime\t\t= $p['modified'];\n"
			,
				"\t\t\t\t$preview\t= $extract_context($p['body'], $o['target'], $o['use_regex'], $o['padding']);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$this->sess->replace_set[] = $p['page_id'];\n"
				"\n"
				"\t\t\t$tpl->enter('l_');\n"
				"\n"
				"\t\t\t$tpl->link\t\t= $this->link('/' . $p['tag'], '', ($o['title'] ? $p['title'] : $p['tag']), '', false);\n"
				"\t\t\t$tpl->userlink\t= $this->user_link($p['user_name'], false, false);\n"
				"\t\t\t$tpl->mtime\t\t= $p['modified'];\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-413,6 +428,9): unset($p);',
		'file': 'community/action/search_binary.php',
		'guard': 'text',
		'pairs': [
			(
				"\tunset($p);\n"
				"\t$tpl->leave(); // l_\n"
				"\n"
				"\t// the list of the pages that the visitor has chosen\n"
				"\t$this->sess->replace_set = $replace_set;\n"
				"\n"
				"\tif ($n)\n"
				"\t{\n"
				"\t\t$batch_count\t= $tcount > $pagination['perpage']\n"
			,
				"\tunset($p);\n"
				"\t$tpl->leave(); // l_\n"
				"\n"
				"\tif ($n)\n"
				"\t{\n"
				"\t\t$batch_count\t= $tcount > $pagination['perpage']\n"
			),
		],
	},
	{
		'name': "community/action/search_binary.php (-458,19 +476,17): $lang\t\t\t= (string)\t($_POST['lang']\t\t\t\t?? ($_GET['lang']\t\t\t?? $lang));",
		'file': 'community/action/search_binary.php',
		'finding': 'Access to an undefined property Session::$bin_target. [identifier=property.notFound]',
		'pairs': [
			(
				"$lang\t\t\t= (string)\t($_POST['lang']\t\t\t\t?? ($_GET['lang']\t\t\t?? $lang));\n"
				"$page\t\t\t= (string)\t($_POST['page']\t\t\t\t?? ($_GET['page']\t\t\t?? $page));\n"
				"\n"
				"$max\t\t\t\t= is_numeric($max) ? (int) $max : 50;\n"
				"\n"
				"#$target\t\t\t= (string)\ttrim(($_POST['target']\t\t?? ($_GET['target']\t\t\t?? '')));\n"
				"\n"
				"$post_target\t= $_POST['target'] ?? null;\n"
				"$target\t\t\t= is_string($post_target) ? trim($post_target) : '';\n"
				"#$phrase || $phrase = trim(($_GET['phrase'] ?? ''));\n"
				"\n"
				"$use_regex\t\t= (bool)\t($_POST['use_regex']\t\t?? ($_GET['use_regex']\t\t?? 0));\n"
				"\n"
				"$show_search_form\t= false;\n"
				"\n"
				"// remove \\r (body contains only \\n)\n"
				"$target\t\t\t\t= str_replace(\"\\r\\n\", \"\\n\", $target);\n"
			,
				"$lang\t\t\t= (string)\t($_POST['lang']\t\t\t\t?? ($_GET['lang']\t\t\t?? $lang));\n"
				"$page\t\t\t= (string)\t($_POST['page']\t\t\t\t?? ($_GET['page']\t\t\t?? $page));\n"
				"\n"
				"#$target\t\t\t= (string)\ttrim(($_POST['target']\t\t?? ($_GET['target']\t\t\t?? '')));\n"
				"\n"
				"$target\t\t\t= (string)\ttrim(($_POST['target']\t\t?? ($this->sess->bin_target\t\t?? '')));\n"
				"\n"
				"if ($_POST['target'])\n"
				"{\n"
				"\t$this->sess->bin_target = (string) trim(($_POST['target']\t\t?? ''));\n"
				"}\n"
				"#$phrase || $phrase = trim(($_GET['phrase'] ?? ''));\n"
				"\n"
				"$use_regex\t\t= (bool)\t($_POST['use_regex']\t\t?? ($_GET['use_regex']\t\t?? 0));\n"
				"\n"
				"$show_search_form\t= true;\n"
				"\n"
				"// remove \\r (body contains only \\n)\n"
				"$target\t\t\t\t= str_replace(\"\\r\\n\", \"\\n\", $target);\n"
			),
		],
	},
	{
		'name': "community/action/search_binary.php (-513,7 +529,7): 'comments'\t\t=> $comments,",
		'file': 'community/action/search_binary.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t'comments'\t\t=> $comments,\n"
				"\t\t'lang'\t\t\t=> $lang,\n"
				"\t\t'pages'\t\t\t=> $pages,\n"
				"\t\t'titles'\t\t\t=> $titles,\n"
				"\t],\n"
				"\t'lang'\t\t\t\t=> $lang,\n"
				"\t'msg_target'\t\t=> $msg_target,\n"
			,
				"\t\t'comments'\t\t=> $comments,\n"
				"\t\t'lang'\t\t\t=> $lang,\n"
				"\t\t'pages'\t\t\t=> $pages,\n"
				"\t\t'titles'\t\t=> $titles,\n"
				"\t],\n"
				"\t'lang'\t\t\t\t=> $lang,\n"
				"\t'msg_target'\t\t=> $msg_target,\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-533,7 +549,6): if (!$pages && !$comments && !$titles)',
		'file': 'community/action/search_binary.php',
		'guard': 'text',
		'pairs': [
			(
				"\n"
				"\tif (!$pages && !$comments && !$titles)\n"
				"\t{\n"
				"\t\t$error = ['SearchInNoOption', 'hint'];\n"
				"\t}\n"
			,
				"\n"
				"\tif (!$pages && !$comments && !$titles)\n"
				"\t{\n"
				"\t\tunset($this->sess->bin_target);\n"
				"\t\t$error = ['SearchInNoOption', 'hint'];\n"
				"\t}\n"
			),
		],
	},
	{
		'name': 'community/action/search_binary.php (-553,8 +568,7): }',
		'file': 'community/action/search_binary.php',
		'finding': 'Left side of || is always false. [identifier=booleanOr.leftAlwaysFalse]',
		'pairs': [
			(
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\tif ($o['pages'] || $o['comments'])\n"
				"\t\t\t{\n"
				"\t\t\t\t$msg = 'ReplaceTextNoMatch';\n"
				"\t\t\t}\n"
			,
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\tif (  (($pages || $comments)\n"
				"\t\t\t\t|| ($pages || $comments) && $titles))\n"
				"\t\t\t{\n"
				"\t\t\t\t$msg = 'ReplaceTextNoMatch';\n"
				"\t\t\t}\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-22,36 +22,50): class GPG',
		'file': 'community/class/gpg.php',
		'finding': 'Property GPG::$engine has no type specified. [identifier=missingType.property]',
		'pairs': [
			(
				"\n"
				"class GPG\n"
				"{\n"
				"\t// the name of the file of the status codes of gpg\n"
				"\tpublic const STATUS_NAME\t\t= 'gpg_status';\n"
				"\t// the name of the file of the errors of gpg\n"
				"\tpublic const STDERR_NAME\t\t= 'gpg_stderr';\n"
				"\t// the name of the temporary keyring of the session\n"
				"\tpublic const TEMP_RING_NAME\t= 'gpg_temp_ring';\n"
				"\t// the beginning of the line of a status code of gpg\n"
				"\tpublic const STATUS_LINE\t\t= '[GNUPG:]';\n"
				"\t// the message of the wiki when gpg fails without a message of its own\n"
				"\tpublic const GENERAL_ERROR\t= 'WackoWiki-GPG: general error.';\n"
				"\t// the oldest version of gpg that the integration supports\n"
				"\tpublic const VERSION_MIN\t\t= '1.4';\n"
				"\n"
				"\t// VARIABLES\n"
				"\tpublic Wacko $engine;\n"
				"\tpublic ?string $UID\t\t\t= null;\t\t// pubkey user ID\n"
				"\tpublic ?string $key_id\t\t= null;\t\t// pubkey ID\n"
				"\tpublic ?string $finger\t\t= null;\t\t// pubkey fingerprint\n"
				"\tpublic string $secret\t\t= '';\t\t// secret protection value\n"
				"\tpublic string $context\t\t= '';\t\t// keyring context\n"
				"\tpublic string $override\t\t= '';\t\t// override global command line and config parameters\n"
				"\tpublic string $baseurl\t\t= '';\t\t// server ip with a proper protocol\n"
				"\tpublic string $homedir\t\t= '';\t\t// gpg homedir\n"
				"\tpublic string $tempdir\t\t= '';\t\t// temporary data dir\n"
				"\tpublic string $sessdir\t\t= '';\t\t// user session dir\n"
				"\tpublic string $stfile\t\t= '';\t\t// gpg status file\n"
				"\tpublic string $srfile\t\t= '';\t\t// gpg stderr file\n"
				"\tpublic string $sid\t\t\t= '';\t\t// session id\n"
				"\tpublic string $wrapper\t\t= '';\t\t// the script of the CGI wrapper of gpg\n"
				"\n"
				"\t// CONSTRUCTOR\n"
				"\tpublic function __construct(Wacko &$engine)\n"
				"\t{\n"
				"\t\t// defining main object properties\n"
				"\t\t$this->engine\t= $engine;\n"
				"\t\t$this->secret\t= hash('sha1', (string) $this->engine->db->system_seed . 'GPG_SECRET');\n"
				"\t\t$this->baseurl\t= \"https://\" . ($_SERVER['SERVER_NAME'] ?? '') . \"/\";\n"
				"\t\t$this->homedir\t= rtrim($this->engine->db->get_string('gpg_home'), '/');\n"
				"\t\t$this->tempdir\t= rtrim($this->engine->db->get_string('gpg_temp'), '/');\n"
				"\t\t$this->wrapper\t= trim($this->engine->db->get_string('gpg_wrapper'), '/');\n"
				"\t\t$this->sid\t\t= (string) $engine->sess->id();\n"
				"\t\t$this->sessdir\t= $this->tempdir . '/' . $this->sid;\n"
				"\t\t$this->stfile\t= $this->sessdir . '/' . self::STATUS_NAME;\n"
				"\t\t$this->srfile\t= $this->sessdir . '/' . self::STDERR_NAME;\n"
				"\n"
				"\t\t// creating user session directory\n"
				"\t\tif (false === mkdir($this->sessdir))\n"
			,
				"\n"
				"class GPG\n"
				"{\n"
				"\t// VARIABLES\n"
				"\tpublic $engine;\n"
				"\tpublic $UID\t\t\t= null;\t\t// pubkey user ID\n"
				"\tpublic $key_id\t\t= null;\t\t// pubkey ID\n"
				"\tpublic $finger\t\t= null;\t\t// pubkey fingerprint\n"
				"\tpublic $secret\t\t= '';\t\t// secret protection value\n"
				"\tpublic $context\t\t= '';\t\t// keyring context\n"
				"\tpublic $override\t= '';\t\t// override global command line and config parameters\n"
				"\tpublic $baseurl;\t\t\t\t// server ip with a proper protocol\n"
				"\tpublic $homedir;\t\t\t\t// gpg homedir\n"
				"\tpublic $tempdir;\t\t\t\t// temporary data dir\n"
				"\tpublic $sessdir;\t\t\t\t// user session dir\n"
				"\tpublic $stfile;\t\t\t\t\t// gpg status file\n"
				"\tpublic $srfile;\t\t\t\t\t// gpg stderr file\n"
				"\tpublic $sid;\t\t\t\t\t// session id\n"
				"\n"
				"\t// CONSTRUCTOR\n"
				"\tfunction __construct(&$engine)\n"
				"\t{\n"
				"\t\t// defining main object properties\n"
				"\t\t$this->engine\t= & $engine;\n"
				"\t\t$this->secret\t= hash('sha1', $this->engine->db->system_seed . 'GPG_SECRET');\n"
				"\t\t$this->baseurl\t= \"https://{$_SERVER['SERVER_NAME']}/\";\n"
				"\t\t$this->homedir\t= rtrim($this->engine->db->gpg_home, '/');\n"
				"\t\t$this->tempdir\t= rtrim($this->engine->db->gpg_temp, '/');\n"
				"\t\t$this->wrapper\t= trim($this->engine->db->gpg_wrapper, '/');\n"
				"\t\t$this->sid\t\t= $engine->sess->id();\n"
				"\t\t$this->sessdir\t= $this->tempdir . '/' . $this->sid;\n"
				"\t\t$this->stfile\t= $this->sessdir . '/' . GPG_STATUS_NAME;\n"
				"\t\t$this->srfile\t= $this->sessdir . '/' . GPG_STDERR_NAME;\n"
				"\n"
				"\t\t// creating user session directory\n"
				"\t\tif (false === mkdir($this->sessdir))\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-61,8 +75,20): else',
		'file': 'community/class/gpg.php',
		'finding': 'Parameter #1 $stream of function fclose expects resource, resource|false given. [identifier=argument.type]',
		'pairs': [
			(
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t// creating session files and setting appropriate privileges\n"
				"\t\t\t$file = @fopen($this->stfile, 'w');\n"
				"\n"
				"\t\t\tif ($file !== false)\n"
				"\t\t\t{\n"
				"\t\t\t\tfclose($file);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$file = @fopen($this->srfile, 'w');\n"
				"\n"
				"\t\t\tif ($file !== false)\n"
				"\t\t\t{\n"
				"\t\t\t\tfclose($file);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\tchmod($this->sessdir, 0777);\n"
				"\t\t\tchmod($this->stfile, 0777);\n"
				"\t\t\tchmod($this->srfile, 0777);\n"
			,
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t// creating session files and setting appropriate privileges\n"
				"\t\t\t$file = @fopen($this->stfile, 'w');\t\t@fclose($file);\n"
				"\t\t\t$file = @fopen($this->srfile, 'w');\t\t@fclose($file);\n"
				"\t\t\tchmod($this->sessdir, 0777);\n"
				"\t\t\tchmod($this->stfile, 0777);\n"
				"\t\t\tchmod($this->srfile, 0777);\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-83,10 +109,13): //\t$input\t\t- any data that is needed to be passed to',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::call() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t//\t$input\t\t- any data that is needed to be passed to\n"
				"\t//\t\t\t\t  gpg in STDIN for processing (with\n"
				"\t//\t\t\t\t  $method = 'post' only)\n"
				"\tpublic function call(string $request, string $method = 'get', string $input = ''): string\n"
				"\t{\n"
				"\t\t// defining http method\n"
				"\t\tif ($method != 'get' && $method != 'post')\n"
				"\t\t{\n"
				"\t\t\t$method = 'get';\n"
				"\t\t}\n"
				"\n"
				"\t\t// preparing stdin data\n"
				"\t\tif ($method != 'post')\n"
			,
				"\t//\t$input\t\t- any data that is needed to be passed to\n"
				"\t//\t\t\t\t  gpg in STDIN for processing (with\n"
				"\t//\t\t\t\t  $method = 'post' only)\n"
				"\tfunction call($request, $method = 'get', $input = '')\n"
				"\t{\n"
				"\t\t// defining http method\n"
				"\t\tif ($method != 'get' && $method != 'post') $method = 'get';\n"
				"\n"
				"\t\t// preparing stdin data\n"
				"\t\tif ($method != 'post')\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-123,10 +152,12): }',
		'file': 'community/class/gpg.php',
		'finding': 'Variable $result might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t$result = '';\n"
				"\n"
				"\t\t\t// reading output till the end\n"
				"\t\t\twhile (false === feof($script))\n"
				"\t\t\t{\n"
				"\t\t\t\t$result .= (string) fgets($script, 1024);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\tfclose($script);\n"
			,
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t// reading output till the end\n"
				"\t\t\twhile (false === feof($script))\n"
				"\t\t\t{\n"
				"\t\t\t\t$result .= fgets($script, 1024);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\tfclose($script);\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-139,11 +170,22): // sanitize user input string and prepare it for',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::prepare_input() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t// sanitize user input string and prepare it for\n"
				"\t// use in gpg command line variables. we don't want\n"
				"\t// to allow arbitrary commands execution, right?\n"
				"\tpublic function prepare_input(string $str, int $len = 255): string\n"
				"\t{\n"
				"\t\t$str = trim(html_entity_decode($str, ENT_COMPAT | ENT_HTML5, HTML_ENTITIES_CHARSET), ' -');\n"
				"\n"
				"\t\tif (!$str)\n"
				"\t\t{\n"
				"\t\t\treturn '';\n"
				"\t\t}\n"
				"\t\telse if (strpos($str, \"\\n\"))\n"
				"\t\t{\n"
				"\t\t\treturn '';\n"
				"\t\t}\n"
				"\t\telse if ($sp = strpos($str, ' '))\n"
				"\t\t{\n"
				"\t\t\t$str = substr($str, 0, $sp);\n"
				"\t\t}\n"
				"\n"
				"\t\treturn substr($str, 0, $len);\n"
				"\t}\n"
			,
				"\t// sanitize user input string and prepare it for\n"
				"\t// use in gpg command line variables. we don't want\n"
				"\t// to allow arbitrary commands execution, right?\n"
				"\tfunction prepare_input($str, $len = 255)\n"
				"\t{\n"
				"\t\tif (!$str = trim(html_entity_decode($str, ENT_COMPAT | ENT_HTML5, HTML_ENTITIES_CHARSET), ' -')) return '';\n"
				"\t\telse if (strpos($str, \"\\n\")) return '';\n"
				"\t\telse if ($sp = strpos($str, ' ')) $str = substr($str, 0, $sp);\n"
				"\n"
				"\t\treturn substr($str, 0, $len);\n"
				"\t}\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-153,11 +195,22): // out by the object destructor. anything else is a keyring',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::set_context() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t// out by the object destructor. anything else is a keyring\n"
				"\t// filename under gpg_home dir (be careful not to point out\n"
				"\t// to any existing file)\n"
				"\tpublic function set_context(string $new = ''): string\n"
				"\t{\n"
				"\t\tif ($new == '')\n"
				"\t\t{\n"
				"\t\t\t$this->context = '';\n"
				"\t\t}\n"
				"\t\telse if ($new == 'temp')\n"
				"\t\t{\n"
				"\t\t\t$this->context = \"--no-default-keyring --keyring {$this->sessdir}/\" . self::TEMP_RING_NAME;\n"
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t$this->context = \"--no-default-keyring --keyring {$this->homedir}/\" . $new;\n"
				"\t\t}\n"
				"\n"
				"\t\treturn $this->context;\n"
				"\t}\n"
				"\n"
				"\t// generate a unique challenge token C as follows:\n"
			,
				"\t// out by the object destructor. anything else is a keyring\n"
				"\t// filename under gpg_home dir (be careful not to point out\n"
				"\t// to any existing file)\n"
				"\tfunction set_context($new = '')\n"
				"\t{\n"
				"\t\tif\t\t($new == '')\t\treturn $this->context = '';\n"
				"\t\telse if\t($new == 'temp')\treturn $this->context = \"--no-default-keyring --keyring {$this->sessdir}/\".GPG_TEMP_RING_NAME;\n"
				"\t\telse\t\t\t\t\t\treturn $this->context = \"--no-default-keyring --keyring {$this->homedir}/\" . $new;\n"
				"\t}\n"
				"\n"
				"\t// generate a unique challenge token C as follows:\n"
			),
		],
	},
	{
		'name': "community/class/gpg.php (-180,13 +233,13): //\t'delete_pk'\t\t- removing a key from the profile",
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::create_token() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t//\t'delete_pk'\t\t- removing a key from the profile\n"
				"\t//\t'changepwd'\t\t- changing password for logged-in user\n"
				"\t//\t'changemail'\t- changing email address\n"
				"\tpublic function create_token(string $procedure): string\n"
				"\t{\n"
				"\t\t$time = time();\n"
				"\t\t// in the clear part we use value separator for better\n"
				"\t\t// handling in the token validation method (see below).\n"
				"\t\t// hash context goes as single concatenated string\n"
				"\t\treturn $token = \"$time|$procedure\\n\" . hash('sha1', (string) $this->engine->db->system_seed . $this->sid . $time . $procedure);\n"
				"\t}\n"
				"\n"
				"\t// check whether challenge token is correct and did not\n"
			,
				"\t//\t'delete_pk'\t\t- removing a key from the profile\n"
				"\t//\t'changepwd'\t\t- changing password for logged-in user\n"
				"\t//\t'changemail'\t- changing email address\n"
				"\tfunction create_token($procedure)\n"
				"\t{\n"
				"\t\t$time = time();\n"
				"\t\t// in the clear part we use value separator for better\n"
				"\t\t// handling in the token validation method (see below).\n"
				"\t\t// hash context goes as single concatenated string\n"
				"\t\treturn $token = \"$time|$procedure\\n\".hash('sha1', $this->engine->db->system_seed . $this->sid . $time . $procedure);\n"
				"\t}\n"
				"\n"
				"\t// check whether challenge token is correct and did not\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-198,27 +251,27): // produced by create_token() method (e.g. without any pgp',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::validate_token() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t// produced by create_token() method (e.g. without any pgp\n"
				"\t// boilerplates). signature verification is beyond the\n"
				"\t// scope of this function\n"
				"\tpublic function validate_token(string $token, string $procedure, int $expiry = 5): bool\n"
				"\t{\n"
				"\t\t// parsing passed token, checking proper syntax\n"
				"\t\t$strings = explode(\"\\n\", $token);\n"
				"\n"
				"\t\tif (!isset($strings[1]))\n"
				"\t\t{\n"
				"\t\t\treturn false;\n"
				"\t\t}\n"
				"\n"
				"\t\t[$token_time, $token_proc] = explode('|', $strings[0]);\n"
				"\t\t$token_mac = $strings[1];\n"
				"\n"
				"\t\t// something's wrong with the input\n"
				"\t\tif (!$token_time || !$token_proc || !$token_mac)\n"
				"\t\t{\n"
				"\t\t\treturn false;\n"
				"\t\t}\n"
				"\n"
				"\t\t// recalculating MAC\n"
				"\t\t$new_mac = hash('sha1', (string) $this->engine->db->system_seed . $this->sid . $token_time . $token_proc);\n"
				"\n"
				"\t\t// validating conditions. exact order is crucial!\n"
				"\t\tif ($token_mac !== $new_mac)\n"
			,
				"\t// produced by create_token() method (e.g. without any pgp\n"
				"\t// boilerplates). signature verification is beyond the\n"
				"\t// scope of this function\n"
				"\tfunction validate_token($token, $procedure, $expiry = 5)\n"
				"\t{\n"
				"\t\t// parsing passed token, checking proper syntax\n"
				"\t\tif (is_array($strings = explode(\"\\n\", $token)))\n"
				"\t\t{\n"
				"\t\t\t[$token_time, $token_proc] = explode('|', $strings[0]);\n"
				"\t\t\t$token_mac = $strings[1];\n"
				"\n"
				"\t\t\t// something's wrong with the input\n"
				"\t\t\tif (!$token_time || !$token_proc || !$token_mac)\n"
				"\t\t\t{\n"
				"\t\t\t\treturn false;\n"
				"\t\t\t}\n"
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\treturn false;\n"
				"\t\t}\n"
				"\n"
				"\t\t// recalculating MAC\n"
				"\t\t$new_mac = hash('sha1', $this->engine->db->system_seed . $this->sid . $token_time . $token_proc);\n"
				"\n"
				"\t\t// validating conditions. exact order is crucial!\n"
				"\t\tif ($token_mac !== $new_mac)\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-231,7 +284,7): // procedure mismatch',
		'file': 'community/class/gpg.php',
		'finding': 'Binary operation "+" between int and non-falsy-string results in an error. [identifier=binaryOp.invalid]',
		'pairs': [
			(
				"\t\t\t// procedure mismatch\n"
				"\t\t\treturn false;\n"
				"\t\t}\n"
				"\t\telse if (time() > ($expiry * 60 + (int) $token_time))\n"
				"\t\t{\n"
				"\t\t\t// token expired\n"
				"\t\t\treturn false;\n"
			,
				"\t\t\t// procedure mismatch\n"
				"\t\t\treturn false;\n"
				"\t\t}\n"
				"\t\telse if (time() > ($expiry * 60 + $token_time))\n"
				"\t\t{\n"
				"\t\t\t// token expired\n"
				"\t\t\treturn false;\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-244,7 +297,10): // get gpg status codes of the last operation. returns',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::get_status() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\n"
				"\t// get gpg status codes of the last operation. returns\n"
				"\t// multidimensional array with [GNUPG:] string thrown out\n"
				"\t/**\n"
				"\t * @return list<list<string>>|false\tThe status codes of gpg.\n"
				"\t */\n"
				"\tpublic function get_status(): array|false\n"
				"\t{\n"
				"\t\t$statusfile = @fopen($this->stfile, 'r');\n"
			,
				"\n"
				"\t// get gpg status codes of the last operation. returns\n"
				"\t// multidimensional array with [GNUPG:] string thrown out\n"
				"\tfunction get_status()\n"
				"\t{\n"
				"\t\t$statusfile = @fopen($this->stfile, 'r');\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-255,9 +311,11): }',
		'file': 'community/class/gpg.php',
		'finding': 'Variable $statuscodes might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t$statuscodes = '';\n"
				"\n"
				"\t\t\twhile (false === feof($statusfile))\n"
				"\t\t\t{\n"
				"\t\t\t\t$statuscodes .= (string) fread($statusfile, 1024);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\tfclose($statusfile);\n"
			,
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\twhile (false === feof($statusfile))\n"
				"\t\t\t{\n"
				"\t\t\t\t$statuscodes .= fread($statusfile, 1024);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\tfclose($statusfile);\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-265,12 +323,13): if ($statuscodes)',
		'file': 'community/class/gpg.php',
		'finding': 'Constant GPG_STATUS_LINE not found. [identifier=constant.notFound]',
		'pairs': [
			(
				"\n"
				"\t\tif ($statuscodes)\n"
				"\t\t{\n"
				"\t\t\t$len\t= strlen(self::STATUS_LINE);\n"
				"\t\t\t$rows\t= explode(\"\\n\", str_replace(\"\\r\", '', $statuscodes));\n"
				"\t\t\t$matrix\t= [];\n"
				"\n"
				"\t\t\tforeach ($rows as $row)\n"
				"\t\t\t{\n"
				"\t\t\t\tif (substr($row, 0, $len) == self::STATUS_LINE)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$matrix[] = explode(' ', substr($row, $len));\n"
				"\t\t\t\t}\n"
			,
				"\n"
				"\t\tif ($statuscodes)\n"
				"\t\t{\n"
				"\t\t\t$len\t= strlen(GPG_STATUS_LINE);\n"
				"\t\t\t$rows\t= explode(\"\\n\", str_replace(\"\\r\", '', $statuscodes));\n"
				"\n"
				"\t\t\tforeach ($rows as $row)\n"
				"\t\t\t{\n"
				"\t\t\t\tif (substr($row, 0, $len) == GPG_STATUS_LINE)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$matrix[] = explode(' ', substr($row, $len));\n"
				"\t\t\t\t}\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-286,7 +345,7): // in debug mode returns gpg STDERR contents (stub string',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::get_error() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\n"
				"\t// in debug mode returns gpg STDERR contents (stub string\n"
				"\t// otherwise) of false if no gpg error\n"
				"\tpublic function get_error(): string|false\n"
				"\t{\n"
				"\t\t$errorfile = @fopen($this->srfile, 'r');\n"
			,
				"\n"
				"\t// in debug mode returns gpg STDERR contents (stub string\n"
				"\t// otherwise) of false if no gpg error\n"
				"\tfunction get_error()\n"
				"\t{\n"
				"\t\t$errorfile = @fopen($this->srfile, 'r');\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-297,9 +356,11): }',
		'file': 'community/class/gpg.php',
		'finding': 'Variable $errorcodes might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t$errorcodes = '';\n"
				"\n"
				"\t\t\twhile (false === feof($errorfile))\n"
				"\t\t\t{\n"
				"\t\t\t\t$errorcodes .= (string) fread($errorfile, 1024);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\tfclose($errorfile);\n"
			,
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\twhile (false === feof($errorfile))\n"
				"\t\t\t{\n"
				"\t\t\t\t$errorcodes .= fread($errorfile, 1024);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\tfclose($errorfile);\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-307,14 +368,14): if ($errorcodes)',
		'file': 'community/class/gpg.php',
		'finding': 'Access to an undefined property Settings::$gpg_debug. [identifier=property.notFound]',
		'pairs': [
			(
				"\n"
				"\t\tif ($errorcodes)\n"
				"\t\t{\n"
				"\t\t\tif ($this->engine->db->get_int('gpg_debug'))\n"
				"\t\t\t{\n"
				"\t\t\t\treturn nl2br(\"WackoWiki-GPG terminated, error output follows:\\n------\\n\" .\n"
				"\t\t\t\tstr_replace(\"\\r\", '', $errorcodes));\n"
				"\t\t\t}\n"
				"\t\t\telse\n"
				"\t\t\t{\n"
				"\t\t\t\treturn self::GENERAL_ERROR;\n"
				"\t\t\t}\n"
				"\t\t}\n"
				"\t\telse\n"
			,
				"\n"
				"\t\tif ($errorcodes)\n"
				"\t\t{\n"
				"\t\t\tif ($this->engine->db->gpg_debug)\n"
				"\t\t\t{\n"
				"\t\t\t\treturn nl2br(\"WackoWiki-GPG terminated, error output follows:\\n------\\n\" .\n"
				"\t\t\t\tstr_replace(\"\\r\", '', $errorcodes));\n"
				"\t\t\t}\n"
				"\t\t\telse\n"
				"\t\t\t{\n"
				"\t\t\t\treturn GPG_GENERAL_ERROR;\n"
				"\t\t\t}\n"
				"\t\t}\n"
				"\t\telse\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-326,17 +387,27): // get parseable key details listing. returns multidimensional',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::get_list() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t// get parseable key details listing. returns multidimensional\n"
				"\t// array with 'tru' (trustdb) values excepted (empty array if\n"
				"\t// selected key is absent).\n"
				"\t/**\n"
				"\t * @return list<list<string>>|false\tThe listing of the key.\n"
				"\t */\n"
				"\tpublic function get_list(string $key_id = ''): array|false\n"
				"\t{\n"
				"\t\t$key_id = $this->prepare_input($key_id, 42);\n"
				"\n"
				"\t\tif (!$key_id)\n"
				"\t\t{\n"
				"\t\t\t$key_id = $this->finger ? '0x' . $this->finger : (string) $this->key_id;\n"
				"\t\t}\n"
				"\n"
				"\t\tif (!$key_id)\n"
				"\t\t{\n"
				"\t\t\treturn false;\n"
				"\t\t}\n"
				"\n"
				"\t\tif ($list = $this->call(\"{$this->context} --list-public-keys $key_id\"))\n"
				"\t\t{\n"
				"\t\t\t$rows = explode(\"\\n\", $list);\n"
				"\t\t\t$matrix = [];\n"
				"\n"
				"\t\t\tforeach ($rows as $row)\n"
				"\t\t\t{\n"
			,
				"\t// get parseable key details listing. returns multidimensional\n"
				"\t// array with 'tru' (trustdb) values excepted (empty array if\n"
				"\t// selected key is absent).\n"
				"\tfunction get_list($key_id = '')\n"
				"\t{\n"
				"\t\t$key_id = $this->prepare_input($key_id, 42);\n"
				"\n"
				"\t\tif (!$key_id) $key_id = '0x' . $this->finger;\n"
				"\t\tif (!$key_id) $key_id = $this->key_id;\n"
				"\t\tif (!$key_id) return false;\n"
				"\n"
				"\t\tif ($list = $this->call(\"{$this->context} --list-public-keys $key_id\"))\n"
				"\t\t{\n"
				"\t\t\t$rows = explode(\"\\n\", $list);\n"
				"\n"
				"\t\t\tforeach ($rows as $row)\n"
				"\t\t\t{\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-357,15 +428,18): // define pubkey-related object properties from gpg status',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::define_key() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t// define pubkey-related object properties from gpg status\n"
				"\t// codes ('status') or key listing ('list').\n"
				"\t// $key_id is required only for $source = 'list'\n"
				"\tpublic function define_key(string $source, string $key_id = ''): bool\n"
				"\t{\n"
				"\t\tif ($source == 'status')\n"
				"\t\t{\n"
				"\t\t\t$status = $this->get_status();\n"
				"\n"
				"\t\t\tif ($status === false)\n"
				"\t\t\t{\n"
				"\t\t\t\treturn false;\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\tforeach ($status as $code)\n"
				"\t\t\t{\n"
				"\t\t\t\tif ($code[0] == 'IMPORTED')\n"
				"\t\t\t\t{\n"
			,
				"\t// define pubkey-related object properties from gpg status\n"
				"\t// codes ('status') or key listing ('list').\n"
				"\t// $key_id is required only for $source = 'list'\n"
				"\tfunction define_key($source, $key_id = '')\n"
				"\t{\n"
				"\t\tif ($source == 'status')\n"
				"\t\t{\n"
				"\t\t\tif (false === $status = $this->get_status())\n"
				"\t\t\t{\n"
				"\t\t\t\treturn false;\n"
				"\t\t\t}\n"
				"\t\t\telse foreach ($status as $code)\n"
				"\t\t\t{\n"
				"\t\t\t\tif ($code[0] == 'IMPORTED')\n"
				"\t\t\t\t{\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-381,15 +455,21): $this->finger\t= $code[2];',
		'file': 'community/class/gpg.php',
		'finding': 'Negated boolean expression is always false. [identifier=booleanNot.alwaysFalse]',
		'pairs': [
			(
				"\t\t\t\t\t$this->finger\t= $code[2];\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\treturn true;\n"
				"\t\t}\n"
				"\t\telse if ($source == 'list')\n"
				"\t\t{\n"
				"\t\t\t$list = $this->get_list($key_id);\n"
				"\n"
				"\t\t\tif ($list === false)\n"
				"\t\t\t{\n"
				"\t\t\t\treturn false;\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$definedUID = false;\n"
				"\n"
				"\t\t\tforeach ($list as $row)\n"
				"\t\t\t{\n"
				"\t\t\t\tif ($row[0] == 'pub')\n"
				"\t\t\t\t{\n"
			,
				"\t\t\t\t\t$this->finger\t= $code[2];\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t\treturn true;\n"
				"\t\t}\n"
				"\t\telse if ($source == 'list')\n"
				"\t\t{\n"
				"\t\t\tif (false === $list = $this->get_list($key_id))\n"
				"\t\t\t{\n"
				"\t\t\t\treturn false;\n"
				"\t\t\t}\n"
				"\t\t\telse foreach ($list as $row)\n"
				"\t\t\t{\n"
				"\t\t\t\tif ($row[0] == 'pub')\n"
				"\t\t\t\t{\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-408,6 +488,8): return true;',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::define_key() should return bool but return statement is missing. [identifier=return.missing]',
		'pairs': [
			(
				"\n"
				"\t\t\treturn true;\n"
				"\t\t}\n"
				"\n"
				"\t\treturn false;\n"
				"\t}\n"
				"\n"
				"\t########################################################\n"
			,
				"\n"
				"\t\t\treturn true;\n"
				"\t\t}\n"
				"\t}\n"
				"\n"
				"\t########################################################\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-420,31 +502,25): //\t1 - no output from the cgi backend',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::self_check() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t//\t1 - no output from the cgi backend\n"
				"\t//\t2 - no gpg version string returned\n"
				"\t//\t3 - gpg detected but of an older version than is required\n"
				"\tpublic function self_check(): int\n"
				"\t{\n"
				"\t\tif ($gpg = $this->call('--list-config'))\n"
				"\t\t{\n"
				"\t\t\t$gpg = explode(\"\\n\", $gpg);\n"
				"\t\t\t$sub = explode(':', $gpg[0]);\n"
				"\n"
				"\t\t\t// no gpg version string in the wrapper output\n"
				"\t\t\tif ($sub[0] == 'cfg' && $sub[1] == 'version')\n"
				"\t\t\t{\n"
				"\t\t\t\t// version number requirement is not met\n"
				"\t\t\t\tif (version_compare($sub[2], self::VERSION_MIN, '<'))\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\treturn 3;\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t\telse\n"
				"\t\t\t{\n"
				"\t\t\t\treturn 2;\n"
				"\t\t\t}\n"
				"\t\t}\n"
				"\t\telse\n"
			,
				"\t//\t1 - no output from the cgi backend\n"
				"\t//\t2 - no gpg version string returned\n"
				"\t//\t3 - gpg detected but of an older version than is required\n"
				"\tfunction self_check()\n"
				"\t{\n"
				"\t\tif ($gpg = $this->call('--list-config'))\n"
				"\t\t{\n"
				"\t\t\t$gpg = explode(\"\\n\", $gpg);\n"
				"\n"
				"\t\t\t// no gpg version string in the wrapper output\n"
				"\t\t\tif (is_array($gpg) === false || false === is_array($sub = explode(':', $gpg[0])))\n"
				"\t\t\t{\n"
				"\t\t\t\t return 2;\n"
				"\t\t\t}\n"
				"\t\t\telse\n"
				"\t\t\t{\n"
				"\t\t\t\tif ($sub[0] == 'cfg' && $sub[1] == 'version')\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t// version number requirement is not met\n"
				"\t\t\t\t\tif ($sub[2] < GPG_VERSION_MIN)\n"
				"\t\t\t\t\t{\n"
				"\t\t\t\t\t\treturn 3;\n"
				"\t\t\t\t\t}\n"
				"\t\t\t\t}\n"
				"\t\t\t\telse\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\treturn 2;\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t}\n"
				"\t\telse\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-467,17 +543,19): //\t    absent, expired or revoked)',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::check_pk() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t//\t    absent, expired or revoked)\n"
				"\t//\t2 - pubkey is unusable (expired or revoked)\n"
				"\t//\t3 - no key found in get_list() output\n"
				"\tpublic function check_pk(string $key_id): int\n"
				"\t{\n"
				"\t\t$pubkey = false;\n"
				"\t\t$subkey = false;\n"
				"\t\t$list = $this->get_list($key_id);\n"
				"\n"
				"\t\tif ($list === false)\n"
				"\t\t{\n"
				"\t\t\t// no key found\n"
				"\t\t\treturn 3;\n"
				"\t\t}\n"
				"\n"
				"\t\tforeach ($list as $row)\n"
				"\t\t{\n"
				"\t\t\t// check for base key usability\n"
				"\t\t\tif ($row[0] == 'pub')\n"
			,
				"\t//\t    absent, expired or revoked)\n"
				"\t//\t2 - pubkey is unusable (expired or revoked)\n"
				"\t//\t3 - no key found in get_list() output\n"
				"\tfunction check_pk($key_id)\n"
				"\t{\n"
				"\t\t$pubkey = false;\n"
				"\t\t$subkey = false;\n"
				"\n"
				"\t\tif (false == $list = $this->get_list($key_id))\n"
				"\t\t{\n"
				"\t\t\t// no key found\n"
				"\t\t\treturn 3;\n"
				"\t\t}\n"
				"\t\telse foreach ($list as $row)\n"
				"\t\t{\n"
				"\t\t\t// check for base key usability\n"
				"\t\t\tif ($row[0] == 'pub')\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-511,14 +589,16): // later processing. be warned that imported key must',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::upload_pk() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t// later processing. be warned that imported key must\n"
				"\t// be processed in the current cycle before object destructor\n"
				"\t// cleans things up\n"
				"\tpublic function upload_pk(string $keyblock): bool\n"
				"\t{\n"
				"\t\t// import key\n"
				"\t\t$_context = $this->context;\n"
				"\t\t$this->call($this->set_context('temp') . \" --import\", 'post', $keyblock);\n"
				"\t\t$this->context = $_context;\n"
				"\n"
				"\t\t$error = $this->get_error();\n"
				"\n"
				"\t\tif ($error === false)\n"
				"\t\t{\n"
				"\t\t\treturn true;\n"
				"\t\t}\n"
			,
				"\t// later processing. be warned that imported key must\n"
				"\t// be processed in the current cycle before object destructor\n"
				"\t// cleans things up\n"
				"\tfunction upload_pk($keyblock)\n"
				"\t{\n"
				"\t\t// import key\n"
				"\t\t$_context = $this->context;\n"
				"\t\t$this->call($this->set_context('temp') . \" --import\", 'post', $keyblock);\n"
				"\t\t$this->context = $_context;\n"
				"\n"
				"\t\tif (false === $error = $this->get_error())\n"
				"\t\t{\n"
				"\t\t\treturn true;\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-538,12 +618,17): //\t\t\t  found; of no use currently :-(',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::recieve_pk() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t//\t\t\t  found; of no use currently :-(\n"
				"\t//\t\t\t[0] - username\n"
				"\t//\t\t\t[1] - fingerprint\n"
				"\t/**\n"
				"\t * @return array<int, array<int, string>>|bool\tThe keys of the keyserver.\n"
				"\t */\n"
				"\tpublic function recieve_pk(string $key_id, string $keyserver = ''): array|bool\n"
				"\t{\n"
				"\t\t// sanitizing user input\n"
				"\t\t$keyserver = $this->prepare_input($keyserver);\n"
				"\n"
				"\t\tif (!$keyserver)\n"
				"\t\t{\n"
				"\t\t\t$keyserver = $this->engine->db->get_string('gpg_server');\n"
				"\t\t}\n"
				"\n"
				"\t\t$key_id = $this->prepare_input($key_id, 42);\n"
			,
				"\t//\t\t\t  found; of no use currently :-(\n"
				"\t//\t\t\t[0] - username\n"
				"\t//\t\t\t[1] - fingerprint\n"
				"\tfunction recieve_pk($key_id, $keyserver = '')\n"
				"\t{\n"
				"\t\t// sanitizing user input\n"
				"\t\tif (!$keyserver = $this->prepare_input($keyserver))\n"
				"\t\t{\n"
				"\t\t\t$keyserver = $this->engine->db->gpg_server;\n"
				"\t\t}\n"
				"\n"
				"\t\t$key_id = $this->prepare_input($key_id, 42);\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-554,11 +639,18): $this->context = $_context;',
		'file': 'community/class/gpg.php',
		'finding': 'Variable $i might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\t\t$this->context = $_context;\n"
				"\n"
				"\t\t// loading gpg status codes\n"
				"\t\t$status = $this->get_status();\n"
				"\n"
				"\t\tif ($status === false)\n"
				"\t\t{\n"
				"\t\t\treturn false;\n"
				"\t\t}\n"
				"\n"
				"\t\t$i = 0;\n"
				"\t\t$output = [];\n"
				"\t\t$result = false;\n"
				"\n"
				"\t\tforeach ($status as $index => $code)\n"
				"\t\t{\n"
				"\t\t\tif ($code[0] == 'IMPORTED')\n"
				"\t\t\t{\n"
			,
				"\t\t$this->context = $_context;\n"
				"\n"
				"\t\t// loading gpg status codes\n"
				"\t\tif (false === $status = $this->get_status())\n"
				"\t\t{\n"
				"\t\t\treturn false;\n"
				"\t\t}\n"
				"\t\telse foreach ($status as $index => $code)\n"
				"\t\t{\n"
				"\t\t\tif ($code[0] == 'IMPORTED')\n"
				"\t\t\t{\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-572,13 +664,14): // defining second output array element: fingerprint.',
		'file': 'community/class/gpg.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t\t// defining second output array element: fingerprint.\n"
				"\t\t\t\t// however in case of import error we need to clear\n"
				"\t\t\t\t// output set in the current cycle.\n"
				"\t\t\t\tif (isset($status[$index + 1]) && $status[$index + 1][0] == 'IMPORT_OK')\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$output[$i][1] = $status[$index + 1][2];\n"
				"\t\t\t\t}\n"
				"\t\t\t\telse\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\tunset($output[$i]);\n"
				"\t\t\t\t\t$i--;\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t\telse if ($code[0] == 'IMPORT_RES')\n"
			,
				"\t\t\t\t// defining second output array element: fingerprint.\n"
				"\t\t\t\t// however in case of import error we need to clear\n"
				"\t\t\t\t// output set in the current cycle.\n"
				"\t\t\t\tif ($status[$index + 1][0] == 'IMPORT_OK')\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$output[$i][1] = $status[$index + 1][2];\n"
				"\t\t\t\t}\n"
				"\t\t\t\telse\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\tunset($output[$i--]);\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t\telse if ($code[0] == 'IMPORT_RES')\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-597,7 +690,7): // move selected key from a temp keyring to the main keyring.',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::accept_pk() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t// move selected key from a temp keyring to the main keyring.\n"
				"\t// $key_id variable is necessary to not allow passing of multiple\n"
				"\t// uploaded keys\n"
				"\tpublic function accept_pk(string $key_id): bool\n"
				"\t{\n"
				"\t\t$_context\t\t= $this->context;\n"
				"\t\t$key_id\t\t\t= $this->prepare_input($key_id, 42);\n"
			,
				"\t// move selected key from a temp keyring to the main keyring.\n"
				"\t// $key_id variable is necessary to not allow passing of multiple\n"
				"\t// uploaded keys\n"
				"\tfunction accept_pk($key_id)\n"
				"\t{\n"
				"\t\t$_context\t\t= $this->context;\n"
				"\t\t$key_id\t\t\t= $this->prepare_input($key_id, 42);\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-605,7 +698,9): $this->context\t= $_context;',
		'file': 'community/class/gpg.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t$this->context\t= $_context;\n"
				"\t\t$this->call(\"{$this->context} --import\", 'post', $pack);\n"
				"\n"
				"\t\t$error = $this->get_error();\n"
				"\n"
				"\t\tif ($error === false)\n"
				"\t\t{\n"
				"\t\t\treturn true;\n"
				"\t\t}\n"
			,
				"\t\t$this->context\t= $_context;\n"
				"\t\t$this->call(\"{$this->context} --import\", 'post', $pack);\n"
				"\n"
				"\t\tif (false === $error = $this->get_error())\n"
				"\t\t{\n"
				"\t\t\treturn true;\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-618,16 +713,20): // remove selected public key from the main keyring.',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::delete_pk() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t// remove selected public key from the main keyring.\n"
				"\t// in order to avoid ambiguity passing key fingerprint\n"
				"\t// is needed.\n"
				"\tpublic function delete_pk(string $fingerprint): bool\n"
				"\t{\n"
				"\t\t$fingerprint = $this->prepare_input($fingerprint, 42);\n"
				"\n"
				"\t\tif (strlen($fingerprint) < 42)\n"
				"\t\t{\n"
				"\t\t\treturn false;\n"
				"\t\t}\n"
				"\n"
				"\t\t$this->call(\"{$this->context} --delete-key $fingerprint\");\n"
				"\n"
				"\t\t$error = $this->get_error();\n"
				"\n"
				"\t\tif ($error === false)\n"
				"\t\t{\n"
				"\t\t\treturn true;\n"
				"\t\t}\n"
			,
				"\t// remove selected public key from the main keyring.\n"
				"\t// in order to avoid ambiguity passing key fingerprint\n"
				"\t// is needed.\n"
				"\tfunction delete_pk($fingerprint)\n"
				"\t{\n"
				"\t\tif (strlen($fingerprint = $this->prepare_input($fingerprint, 42)) < 42)\n"
				"\t\t{\n"
				"\t\t\treturn false;\n"
				"\t\t}\n"
				"\n"
				"\t\t$this->call(\"{$this->context} --delete-key $fingerprint\");\n"
				"\n"
				"\t\tif (false === $error = $this->get_error())\n"
				"\t\t{\n"
				"\t\t\treturn true;\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-638,12 +737,13): }',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::get_pk() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t}\n"
				"\n"
				"\t// extract selected public key from the keyring\n"
				"\tpublic function get_pk(string $key_id): string\n"
				"\t{\n"
				"\t\t$key_id\t= $this->prepare_input($key_id, 42);\n"
				"\t\t$key\t= $this->call(\"{$this->context} --export $key_id\");\n"
				"\t\t$error\t= $this->get_error();\n"
				"\n"
				"\t\tif ($error === false)\n"
				"\t\t{\n"
				"\t\t\treturn $key;\n"
				"\t\t}\n"
			,
				"\t}\n"
				"\n"
				"\t// extract selected public key from the keyring\n"
				"\tfunction get_pk($key_id)\n"
				"\t{\n"
				"\t\t$key_id\t= $this->prepare_input($key_id, 42);\n"
				"\t\t$key\t= $this->call(\"{$this->context} --export $key_id\");\n"
				"\n"
				"\t\tif (false === $error = $this->get_error())\n"
				"\t\t{\n"
				"\t\t\treturn $key;\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-654,12 +754,13): }',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::encrypt_msg() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t}\n"
				"\n"
				"\t// encrypt passed plaintext data with selected public key\n"
				"\tpublic function encrypt_msg(string $plaintext, string $key_id): string\n"
				"\t{\n"
				"\t\t$key_id\t\t= $this->prepare_input($key_id, 42);\n"
				"\t\t$ciphertext\t= $this->call(\"{$this->context} --recipient $key_id --encrypt\", 'post', $plaintext);\n"
				"\t\t$error\t\t= $this->get_error();\n"
				"\n"
				"\t\tif ($error === false)\n"
				"\t\t{\n"
				"\t\t\treturn $ciphertext;\n"
				"\t\t}\n"
			,
				"\t}\n"
				"\n"
				"\t// encrypt passed plaintext data with selected public key\n"
				"\tfunction encrypt_msg($plaintext, $key_id)\n"
				"\t{\n"
				"\t\t$key_id\t\t= $this->prepare_input($key_id, 42);\n"
				"\t\t$ciphertext\t= $this->call(\"{$this->context} --recipient $key_id --encrypt\", 'post', $plaintext);\n"
				"\n"
				"\t\tif (false === $error = $this->get_error())\n"
				"\t\t{\n"
				"\t\t\treturn $ciphertext;\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-681,7 +782,10): //\t\t\t2 = expired signature',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::verify_msg() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t//\t\t\t2 = expired signature\n"
				"\t//\t\t\t3 = revoked key\n"
				"\t// elements [1]-[3] may be null if input error encountered\n"
				"\t/**\n"
				"\t * @return array<int, bool|int|string|null>\tThe result of the verification.\n"
				"\t */\n"
				"\tpublic function verify_msg(string $data): array\n"
				"\t{\n"
				"\t\t// we are using '-v' specifically to catch clear message\n"
				"\t\t// after signature verification is complete\n"
			,
				"\t//\t\t\t2 = expired signature\n"
				"\t//\t\t\t3 = revoked key\n"
				"\t// elements [1]-[3] may be null if input error encountered\n"
				"\tfunction verify_msg($data)\n"
				"\t{\n"
				"\t\t// we are using '-v' specifically to catch clear message\n"
				"\t\t// after signature verification is complete\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-697,13 +801,16): ];',
		'file': 'community/class/gpg.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t];\n"
				"\n"
				"\t\t// checking status codes of the verification operation\n"
				"\t\t$status = $this->get_status();\n"
				"\n"
				"\t\tif ($status === false)\n"
				"\t\t{\n"
				"\t\t\t// something's wrong, aborting\n"
				"\t\t\t$results[0] = null;\n"
				"\t\t\treturn $results;\n"
				"\t\t}\n"
				"\n"
				"\t\tforeach ($status as $code)\n"
				"\t\t{\n"
				"\t\t\tif ($code[0] == 'VALIDSIG')\n"
				"\t\t\t{\n"
			,
				"\t\t];\n"
				"\n"
				"\t\t// checking status codes of the verification operation\n"
				"\t\tif (false === $status = $this->get_status())\n"
				"\t\t{\n"
				"\t\t\t// something's wrong, aborting\n"
				"\t\t\t$results[0] = null;\n"
				"\t\t\treturn $results;\n"
				"\t\t}\n"
				"\t\telse foreach ($status as $code)\n"
				"\t\t{\n"
				"\t\t\tif ($code[0] == 'VALIDSIG')\n"
				"\t\t\t{\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-761,18 +868,18): // print packets listing for the given data',
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::decode_packets() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t// print packets listing for the given data\n"
				"\t// which may be passed as a plain text or a\n"
				"\t// binary object\n"
				"\tpublic function decode_packets(string $data): string\n"
				"\t{\n"
				"\t\treturn $this->call('--list-packets', 'post', $data);\n"
				"\t}\n"
				"\n"
				"\t// send the given key to the keyserver\n"
				"\tpublic function send_pk(string $key_id, string $keyserver = ''): bool\n"
				"\t{\n"
				"\t\t// defining keyserver\n"
				"\t\tif (!$keyserver)\n"
				"\t\t{\n"
				"\t\t\t$keyserver = $this->engine->db->get_string('gpg_server');\n"
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
			,
				"\t// print packets listing for the given data\n"
				"\t// which may be passed as a plain text or a\n"
				"\t// binary object\n"
				"\tfunction decode_packets($data)\n"
				"\t{\n"
				"\t\treturn $this->call('--list-packets', 'post', $data);\n"
				"\t}\n"
				"\n"
				"\t// send the given key to the keyserver\n"
				"\tfunction send_pk($key_id, $keyserver = '')\n"
				"\t{\n"
				"\t\t// defining keyserver\n"
				"\t\tif (!$keyserver)\n"
				"\t\t{\n"
				"\t\t\t$keyserver = $this->engine->db->gpg_server;\n"
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
			),
		],
	},
	{
		'name': "community/class/gpg.php (-795,19 +902,26): //\t\t\t'r' - revoked",
		'file': 'community/class/gpg.php',
		'finding': 'Method GPG::search_pk() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\t//\t\t\t'r' - revoked\n"
				"\t//\t[4] - (array):\n"
				"\t//\t\t\t(str) UID => (int) UID creation timestamp\n"
				"\t/**\n"
				"\t * @return array<string, array<int, mixed>>|false\tThe keys of the keyserver.\n"
				"\t */\n"
				"\tpublic function search_pk(string $string, string $keyserver = ''): array|false\n"
				"\t{\n"
				"\t\t// matches limit\n"
				"\t\t$max = 50;\n"
				"\n"
				"\t\t// defining keyserver\n"
				"\t\t$keyserver = $this->prepare_input($keyserver);\n"
				"\n"
				"\t\tif (!$keyserver)\n"
				"\t\t{\n"
				"\t\t\t$keyserver = $this->engine->db->get_string('gpg_server');\n"
				"\t\t}\n"
				"\n"
				"\t\t// correcting search string\n"
				"\t\t$string = trim($string);\n"
				"\n"
				"\t\tif (str_starts_with($string, '0x'))\n"
				"\t\t{\n"
				"\t\t\t$string = '=' . $string;\n"
				"\t\t}\n"
			,
				"\t//\t\t\t'r' - revoked\n"
				"\t//\t[4] - (array):\n"
				"\t//\t\t\t(str) UID => (int) UID creation timestamp\n"
				"\tfunction search_pk($string, $keyserver = '')\n"
				"\t{\n"
				"\t\t// matches limit\n"
				"\t\t$max = 50;\n"
				"\n"
				"\t\t// defining keyserver\n"
				"\t\tif (!$keyserver = $this->prepare_input($keyserver))\n"
				"\t\t{\n"
				"\t\t\t$keyserver = $this->engine->db->gpg_server;\n"
				"\t\t}\n"
				"\n"
				"\t\t// correcting search string\n"
				"\t\tif (str_starts_with($string = trim($string), '0x'))\n"
				"\t\t{\n"
				"\t\t\t$string = '=' . $string;\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-817,9 +931,10): {',
		'file': 'community/class/gpg.php',
		'finding': 'If condition is always true. [identifier=if.alwaysTrue]',
		'pairs': [
			(
				"\t\t{\n"
				"\t\t\t$n = 0;\n"
				"\t\t\t$results = [];\n"
				"\t\t\t$key_id = '';\n"
				"\n"
				"\t\t\t// filling results array\n"
				"\t\t\tforeach (explode(\"\\n\", $list) as $row)\n"
				"\t\t\t{\n"
				"\t\t\t\t$cells = explode(':', $row);\n"
			,
				"\t\t{\n"
				"\t\t\t$n = 0;\n"
				"\t\t\t$results = [];\n"
				"\n"
				"\t\t\t// filling results array\n"
				"\t\t\tif ($rows = explode(\"\\n\", $list)) foreach ($rows as $row)\n"
				"\t\t\t{\n"
				"\t\t\t\t$cells = explode(':', $row);\n"
			),
		],
	},
	{
		'name': "community/class/gpg.php (-836,7 +951,8): default\t=> 'Undefined',",
		'file': 'community/class/gpg.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t\t\t\tdefault\t=> 'Undefined',\n"
				"\t\t\t\t\t};\n"
				"\n"
				"\t\t\t\t\t$key_id = $cells[1];\n"
				"\t\t\t\t\t$results[$key_id] = [\n"
				"\t\t\t\t\t\t0 => $type,\n"
				"\t\t\t\t\t\t1 => (int) $cells[3],\n"
				"\t\t\t\t\t\t2 => (int) $cells[4],\n"
			,
				"\t\t\t\t\t\tdefault\t=> 'Undefined',\n"
				"\t\t\t\t\t};\n"
				"\n"
				"\t\t\t\t\t$results[$key_id = $cells[1]] = [\n"
				"\t\t\t\t\t\t0 => $type,\n"
				"\t\t\t\t\t\t1 => (int) $cells[3],\n"
				"\t\t\t\t\t\t2 => (int) $cells[4],\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-845,7 +961,7): ];',
		'file': 'community/class/gpg.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t\t\t];\n"
				"\t\t\t\t}\n"
				"\t\t\t\t// uid for the current pubkey element\n"
				"\t\t\t\telse if ($cells[0] == 'uid' && isset($results[$key_id]))\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$results[$key_id][4][$cells[1]] = (int) $cells[2];\n"
				"\t\t\t\t}\n"
			,
				"\t\t\t\t\t];\n"
				"\t\t\t\t}\n"
				"\t\t\t\t// uid for the current pubkey element\n"
				"\t\t\t\telse if ($cells[0] == 'uid')\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$results[$key_id][4][$cells[1]] = (int) $cells[2];\n"
				"\t\t\t\t}\n"
			),
		],
	},
	{
		'name': 'community/class/gpg.php (-859,7 +975,7): }',
		'file': 'community/class/gpg.php',
		'guard': 'text',
		'pairs': [
			(
				"\t}\n"
				"\n"
				"\t// DESTRUCTOR\n"
				"\tpublic function __destruct()\n"
				"\t{\n"
				"\t\t// flush session dir in the end of script execution\n"
				"\t\tif ($dh = opendir($this->sessdir))\n"
			,
				"\t}\n"
				"\n"
				"\t// DESTRUCTOR\n"
				"\tfunction __destruct()\n"
				"\t{\n"
				"\t\t// flush session dir in the end of script execution\n"
				"\t\tif ($dh = opendir($this->sessdir))\n"
			),
		],
	},
	{
		'name': 'community/devel/relang.php (-1,10 +1,15): #!/usr/local/bin/php',
		'file': 'community/devel/relang.php',
		'finding': 'Variable $argv might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"#!/usr/local/bin/php\n"
				"<?php\n"
				"\n"
				"/**\n"
				" * The script synchronises the language files of the wiki.\n"
				" *\n"
				" * @var list<string>\t$argv\t\tThe arguments of the command line.\n"
				" * @var string\t\t\t$contents\tThe contents of the language file that is read.\n"
				" */\n"
				"\n"
				"// the library of the differences of the wiki\n"
				"use jblond\\Diff;\n"
				"\n"
				"/*\n"
				" * ./relang.php wacko.en.php wacko.bg.php wacko.da.php wacko.de.php wacko.el.php wacko.es.php wacko.et.php wacko.fr.php wacko.hu.php \\\n"
			,
				"#!/usr/local/bin/php\n"
				"<?php\n"
				"\n"
				"// Import the PHPDiff class into the global namespace\n"
				"use PHPDiff\\ {\n"
				"\tDiff,\n"
				"};\n"
				"\n"
				"/*\n"
				" * ./relang.php wacko.en.php wacko.bg.php wacko.da.php wacko.de.php wacko.el.php wacko.es.php wacko.et.php wacko.fr.php wacko.hu.php \\\n"
			),
		],
	},
	{
		'name': "community/devel/relang.php (-39,21 +44,42): $wacko = __DIR__ . '/../../src/'; // <---- up yours!",
		'file': 'community/devel/relang.php',
		'finding': 'Function v() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\n"
				"$wacko = __DIR__ . '/../../src/'; // <---- up yours!\n"
				"\n"
				"if (count($argv) < 3)\n"
				"{\n"
				"\tdie(\"usage: relang.php parent.lang.php other.lang.php [....]\\n\");\n"
				"}\n"
				"\n"
				"const IN_WACKO = 1;\n"
				"require_once $wacko . 'vendor/autoload.php';\n"
				"require_once $wacko . 'class/ut.php';\n"
				"\n"
				"/**\n"
				" * Print a value of the script.\n"
				" *\n"
				" * @param mixed\t$x\tThe value.\n"
				" */\n"
				"function v(mixed $x): void\n"
				"{\n"
				"\techo Ut::stringify($x) . \"\\n\";\n"
				"}\n"
				"\n"
				"require_once $wacko . 'config/constants.php';\n"
				"\n"
				"/**\n"
				" * The names of the messages that the script renames.\n"
				" *\n"
				" * @var array<string, string> $renames\n"
				" */\n"
				"$renames = [];\n"
				"\n"
				"/**\n"
				" * Read the messages of a language file.\n"
				" *\n"
				" * @param string\t$fname\tThe name of the file of the language.\n"
				" *\n"
				" * @return array<string, string>\tThe messages of the file and their text.\n"
				" */\n"
				"function parse(string $fname): array\n"
				"{\n"
				"\tglobal $contents;\n"
				"\tstatic $defvar = false;\n"
			,
				"\n"
				"$wacko = __DIR__ . '/../../src/'; // <---- up yours!\n"
				"\n"
				"if (count(@$argv) < 3)\n"
				"{\n"
				"\tdie(\"usage: relang.php parent.lang.php other.lang.php [....]\\n\");\n"
				"}\n"
				"\n"
				"const IN_WACKO = 1;\n"
				"require_once $wacko . 'class/ut.php';\n"
				"function v($x) { echo Ut::stringify($x) . \"\\n\"; }\n"
				"\n"
				"require_once $wacko . 'config/constants.php';\n"
				"require_once $wacko . 'lib/php-diff/Diff.php';\n"
				"\n"
				"$renames = [];\n"
				"\n"
				"function parse($fname)\n"
				"{\n"
				"\tglobal $contents;\n"
				"\tstatic $defvar = false;\n"
			),
		],
	},
	{
		'name': 'community/devel/relang.php (-65,6 +91,7): $contents\t= trim($contents);',
		'file': 'community/devel/relang.php',
		'finding': 'Variable $data might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\n"
				"\t$contents\t= trim($contents);\n"
				"\t$parent\t\t= 0;\n"
				"\t$data\t\t= [];\n"
				"\n"
				"\tif (!preg_match('/\\$([\\w_]+)\\s*=\\s*\\[/', $contents, $match))\n"
				"\t{\n"
			,
				"\n"
				"\t$contents\t= trim($contents);\n"
				"\t$parent\t\t= 0;\n"
				"\n"
				"\tif (!preg_match('/\\$([\\w_]+)\\s*=\\s*\\[/', $contents, $match))\n"
				"\t{\n"
			),
		],
	},
	{
		'name': 'community/devel/relang.php (-154,7 +181,7): if (is_string($cur) && !$block)',
		'file': 'community/devel/relang.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\tif (is_string($cur) && !$block)\n"
				"\t\t{\n"
				"\t\t\t$clean = rtrim(preg_replace_callback('#\\'(\\\\\\\\\\'|\\\\\\\\\\\\\\\\|[^\\'])*\\'|\"(\\\\\\\\\"|\\\\\\\\\\\\\\\\|[^\"])*\"|//.*$#',\n"
				"\t\t\t\tfunction (array $x): string\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\tif ($x[0][0] == '\"' || $x[0][0] == \"'\")\n"
				"\t\t\t\t\t{\n"
			,
				"\t\tif (is_string($cur) && !$block)\n"
				"\t\t{\n"
				"\t\t\t$clean = rtrim(preg_replace_callback('#\\'(\\\\\\\\\\'|\\\\\\\\\\\\\\\\|[^\\'])*\\'|\"(\\\\\\\\\"|\\\\\\\\\\\\\\\\|[^\"])*\"|//.*$#',\n"
				"\t\t\t\tfunction ($x)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\tif ($x[0][0] == '\"' || $x[0][0] == \"'\")\n"
				"\t\t\t\t\t{\n"
			),
		],
	},
	{
		'name': 'community/devel/relang.php (-162,7 +189,7): }',
		'file': 'community/devel/relang.php',
		'finding': 'Parameter #1 $string of function rtrim expects string, string|null given. [identifier=argument.type]',
		'pairs': [
			(
				"\t\t\t\t\t}\n"
				"\n"
				"\t\t\t\t\treturn '';\n"
				"\t\t\t}, $line) ?? '');\n"
				"\n"
				"\t\t\tif (str_ends_with($clean, ','))\n"
				"\t\t\t{\n"
			,
				"\t\t\t\t\t}\n"
				"\n"
				"\t\t\t\t\treturn '';\n"
				"\t\t\t}, $line));\n"
				"\n"
				"\t\t\tif (str_ends_with($clean, ','))\n"
				"\t\t\t{\n"
			),
		],
	},
	{
		'name': 'community/devel/relang.php (-198,7 +225,16): return $data;',
		'file': 'community/devel/relang.php',
		'finding': 'Function renamer() has no return type specified. [identifier=missingType.return]',
		'pairs': [
			(
				"\treturn $data;\n"
				"}\n"
				"\n"
				"/**\n"
				" * Rename a message of a line of a language file.\n"
				" *\n"
				" * @param string\t$line\tThe line of the language file.\n"
				" * @param string\t$from\tThe old name of the message.\n"
				" * @param string\t$to\t\tThe new name of the message.\n"
				" *\n"
				" * @return string\tThe line with the new name of the message.\n"
				" */\n"
				"function renamer(string $line, string $from, string $to): string\n"
				"{\n"
				"\tif (!preg_match('/^(\\s*[\"\\'])([^\"\\']+)([\\'\"]\\s*=>.*$)/Ds', $line, $match) || $match[2] !== $from)\n"
				"\t{\n"
			,
				"\treturn $data;\n"
				"}\n"
				"\n"
				"function renamer($line, $from, $to)\n"
				"{\n"
				"\tif (!preg_match('/^(\\s*[\"\\'])([^\"\\']+)([\\'\"]\\s*=>.*$)/Ds', $line, $match) || $match[2] !== $from)\n"
				"\t{\n"
			),
		],
	},
	{
		'name': 'community/devel/relang.php (-227,6 +263,11): }',
		'file': 'community/devel/relang.php',
		'guard': 'text',
		'pairs': [
			(
				"\t}\n"
				"}\n"
				"\n"
				"/**\n"
				" * The comments of the parent file: the hash of the comment and its text.\n"
				" *\n"
				" * @var array<string, string> $cache1\n"
				" */\n"
				"$cache1\t= [];\n"
				"$a\t\t= [];\n"
			,
				"\t}\n"
				"}\n"
				"\n"
				"$cache1\t= [];\n"
				"$a\t\t= [];\n"
			),
		],
	},
	{
		'name': 'community/devel/relang.php (-252,6 +293,7): {',
		'file': 'community/devel/relang.php',
		'guard': 'text',
		'pairs': [
			(
				"{\n"
				"\t$b1\t\t= parse($argv[$arg]);\n"
				"\n"
				"\t/** @var array<string, string> $cache */\n"
				"\t$cache\t= $cache1;\n"
				"\t$b\t\t= [];\n"
			,
				"{\n"
				"\t$b1\t\t= parse($argv[$arg]);\n"
				"\n"
				"\t$cache\t= $cache1;\n"
				"\t$b\t\t= [];\n"
			),
		],
	},
	{
		'name': "community/devel/relang.php (-283,7 +325,7): $diff\t\t= new Diff($b, $a, ['context' => 1000000]);",
		'file': 'community/devel/relang.php',
		'guard': 'text',
		'pairs': [
			(
				"\t$diff\t\t= new Diff($b, $a, ['context' => 1000000]);\n"
				"\t$version2\t= $diff->getVersion2();\n"
				"\n"
				"\tif ($edits = $diff->getGroupedOpCodes())\n"
				"\t{\n"
				"\t\t$output = '';\n"
			,
				"\t$diff\t\t= new Diff($b, $a, ['context' => 1000000]);\n"
				"\t$version2\t= $diff->getVersion2();\n"
				"\n"
				"\tif ($edits = $diff->getGroupedOpcodes())\n"
				"\t{\n"
				"\t\t$output = '';\n"
			),
		],
	},
	{
		'name': 'community/formatter/bbcode.php (-5,8 +5,13): exit;',
		'file': 'community/formatter/bbcode.php',
		'finding': 'Class BbCode constructor invoked with 1 parameter, 0 required. [identifier=arguments.count]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var string                    $text\n"
				" */\n"
				"\n"
				"$parser = new BbCode();\n"
				"\n"
				"echo $parser->rewrite($text);\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"$parser = new BbCode($this);\n"
				"\n"
				"$text\t= preg_replace_callback($parser->template, [&$parser, 'wrapper'], $text);\n"
				"\n"
				"echo $text;\n"
			),
		],
	},
	{
		'name': 'community/formatter/class/bbcode.php (-4,32 +4,48): class BbCode',
		'file': 'community/formatter/class/bbcode.php',
		'finding': 'Property BbCode::$object has no type specified. [identifier=missingType.property]',
		'pairs': [
			(
				"\n"
				"class BbCode\n"
				"{\n"
				"\tprotected string $template;\n"
				"\n"
				"\tpublic function __construct()\n"
				"\t{\n"
				"\t\t// this template is equally applicable to the \"raw\" bbcode\n"
				"\t\t// markup (as it's stored in the phpBB DB) as to the \"user\" markup\n"
				"\t\t$this->template\t= '/(' .\n"
				"\t\t\t\t\t\t  '\\\"\\\".*?\\\"\\\"|' .\n"
				"\t\t\t\t\t\t  '\\\\[b(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\\\/b(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[i(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\\\/i(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[u(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\\\/u(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[quote(?:\\:[\\\\w]+?)??(?:=\"[\\\\w]+?\")*\\\\]|\\\\[\\\\/quote(?:\\:[\\\\w]+?)??\\\\][\\n\\r]*|' .\n"
				"\t\t\t\t\t\t  '\\\\[url(?:=.+?)*\\\\].+?\\\\[\\\\/url\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[img(?:\\:[\\\\w]+?)??\\\\].+?\\\\[\\\\/img(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[code(?:\\:[:\\\\w]+?)??\\\\].*?\\\\[\\\\/code(?:\\:[:\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[size\\=[\\\\d]+?(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\\\/size(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[color\\=[\\\\#]??[\\\\w]+?(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\\\/color(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[list(?:\\=\\\\w)??(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\\\/list(?:\\:[:\\\\w]+?)??\\\\][\\n\\r]*' .\n"
				"\t\t\t\t\t\t  ')/sm';\n"
				"\t}\n"
				"\n"
				"\t/**\n"
				"\t * Rewrites the BBCode markup of the text.\n"
				"\t *\n"
				"\t * @param string $text\n"
				"\t *\n"
				"\t * @return string\n"
				"\t */\n"
				"\tpublic function rewrite(string $text): string\n"
				"\t{\n"
				"\t\treturn preg_replace_callback($this->template, [$this, 'wrapper'], $text) ?? $text;\n"
				"\t}\n"
				"\n"
				"\t/**\n"
				"\t * Rewrites the BBCode markup of a match of the template.\n"
				"\t *\n"
				"\t * @param array<int|string, string> $input\n"
				"\t *\n"
				"\t * @return string\n"
				"\t */\n"
				"\tpublic function wrapper(array $input): string\n"
				"\t{\n"
				"\t\t$string\t\t= $input[1];\n"
				"\n"
				"\t\t// ignore\n"
			,
				"\n"
				"class BbCode\n"
				"{\n"
				"\tprotected $object;\n"
				"\n"
				"\tfunction __construct(&$object)\n"
				"\t{\n"
				"\t\t$this->object\t= &$object;\n"
				"\t\t// this template is equally applicable to the \"raw\" bbcode\n"
				"\t\t// markup (as it's stored in the phpBB DB) as to the \"user\" markup\n"
				"\t\t$this->template\t= '/(' .\n"
				"\t\t\t\t\t\t  '\\\"\\\".*?\\\"\\\"|' .\n"
				"\t\t\t\t\t\t  '\\\\[b(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\/b(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[i(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\/i(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[u(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\/u(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[quote(?:\\:[\\\\w]+?)??(?:=\"[\\\\w]+?\")*\\\\]|\\\\[\\/quote(?:\\:[\\\\w]+?)??\\\\][\\n\\r]*|' .\n"
				"\t\t\t\t\t\t  '\\\\[url(?:=.+?)*\\\\].+?\\\\[\\/url\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[img(?:\\:[\\\\w]+?)??\\\\].+?\\\\[\\/img(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[code(?:\\:[:\\\\w]+?)??\\\\].*?\\\\[\\/code(?:\\:[:\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[size\\=[\\\\d]+?(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\/size(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[color\\=[\\\\#]??[\\\\w]+?(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\/color(?:\\:[\\\\w]+?)??\\\\]|' .\n"
				"\t\t\t\t\t\t  '\\\\[list(?:\\=\\\\w)??(?:\\:[\\\\w]+?)??\\\\].*?\\\\[\\/list(?:\\:[:\\\\w]+?)??\\\\][\\n\\r]*' .\n"
				"\t\t\t\t\t\t  ')/sm';\n"
				"\t}\n"
				"\n"
				"\tfunction wrapper($input)\n"
				"\t{\n"
				"\t\t$engine\t\t= &$this->object;\n"
				"\t\t$rewrite\t= [&$this, 'wrapper'];\n"
				"\t\t$string\t\t= $input[1];\n"
				"\n"
				"\t\t// ignore\n"
			),
		],
	},
	{
		'name': 'community/formatter/class/bbcode.php (-40,27 +56,27): // bold',
		'file': 'community/formatter/class/bbcode.php',
		'finding': 'Parameter #3 $subject of function str_replace expects array<string>|string, string|null given. [identifier=argument.type]',
		'pairs': [
			(
				"\t\t// bold\n"
				"\t\tif (preg_match('/^\\\\[b(?:\\:[\\\\w]+?)??\\\\](.*)\\\\[\\/b(?:\\:[\\\\w]+?)??\\\\]$/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn '**' . str_replace('**', '\"\"**\"\"', $this->rewrite($substring[1])) . '**';\n"
				"\t\t}\n"
				"\t\t// italic\n"
				"\t\tif (preg_match('/^\\\\[i(?:\\:[\\\\w]+?)??\\\\](.*)\\\\[\\/i(?:\\:[\\\\w]+?)??\\\\]$/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn '//' . str_replace('//', '\"\"//\"\"', $this->rewrite($substring[1])) . '//';\n"
				"\t\t}\n"
				"\t\t// underline\n"
				"\t\tif (preg_match('/^\\\\[u(?:\\:[\\\\w]+?)??\\\\](.*)\\\\[\\/u(?:\\:[\\\\w]+?)??\\\\]$/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn '__' . str_replace('__', '\"\"__\"\"', $this->rewrite($substring[1])) . '__';\n"
				"\t\t}\n"
				"\t\t// superscript\n"
				"\t\tif (preg_match('/^\\\\[sup\\\\](.*)\\\\[\\/sup\\\\]$/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn '^^' . str_replace('^^', '\"\"^^\"\"', $this->rewrite($substring[1])) . '^^';\n"
				"\t\t}\n"
				"\t\t// subscript\n"
				"\t\tif (preg_match('/^\\\\[sub\\\\](.*)\\\\[\\/sub\\\\]$/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn 'vv' . str_replace('vv', '\"\"vv\"\"', $this->rewrite($substring[1])) . 'vv';\n"
				"\t\t}\n"
				"\t\t// code\n"
				"\t\tif (preg_match('/^\\\\[code(?:\\:[:\\\\w]+?)??\\\\](.*)\\\\[\\/code(?:\\:[:\\\\w]+?)??\\\\]$/s', $string, $substring))\n"
			,
				"\t\t// bold\n"
				"\t\tif (preg_match('/^\\\\[b(?:\\:[\\\\w]+?)??\\\\](.*)\\\\[\\/b(?:\\:[\\\\w]+?)??\\\\]$/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn '**' . str_replace('**', '\"\"**\"\"', preg_replace_callback($this->template, $rewrite, $substring[1])) . '**';\n"
				"\t\t}\n"
				"\t\t// italic\n"
				"\t\tif (preg_match('/^\\\\[i(?:\\:[\\\\w]+?)??\\\\](.*)\\\\[\\/i(?:\\:[\\\\w]+?)??\\\\]$/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn '//' . str_replace('//', '\"\"//\"\"', preg_replace_callback($this->template, $rewrite, $substring[1])) . '//';\n"
				"\t\t}\n"
				"\t\t// underline\n"
				"\t\tif (preg_match('/^\\\\[u(?:\\:[\\\\w]+?)??\\\\](.*)\\\\[\\/u(?:\\:[\\\\w]+?)??\\\\]$/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn '__' . str_replace('__', '\"\"__\"\"', preg_replace_callback($this->template, $rewrite, $substring[1])) . '__';\n"
				"\t\t}\n"
				"\t\t// superscript\n"
				"\t\tif (preg_match('/^\\\\[sup\\\\](.*)\\\\[\\/sup\\\\]$/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn '^^' . str_replace('^^', '\"\"^^\"\"', preg_replace_callback($this->template, $rewrite, $substring[1])) . '^^';\n"
				"\t\t}\n"
				"\t\t// subscript\n"
				"\t\tif (preg_match('/^\\\\[sub\\\\](.*)\\\\[\\/sub\\\\]$/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn 'vv' . str_replace('vv', '\"\"vv\"\"', preg_replace_callback($this->template, $rewrite, $substring[1])) . 'vv';\n"
				"\t\t}\n"
				"\t\t// code\n"
				"\t\tif (preg_match('/^\\\\[code(?:\\:[:\\\\w]+?)??\\\\](.*)\\\\[\\/code(?:\\:[:\\\\w]+?)??\\\\]$/s', $string, $substring))\n"
			),
		],
	},
	{
		'name': 'community/formatter/class/bbcode.php (-70,7 +86,7): // open quote',
		'file': 'community/formatter/class/bbcode.php',
		'finding': 'Offset 1 might not exist on array{0: non-falsy-string, 1?: non-empty-string}. [identifier=offsetAccess.notFound]',
		'pairs': [
			(
				"\t\t// open quote\n"
				"\t\telse if (preg_match('/\\\\[quote(?:\\:[\\\\w]+?)??(?:=\"([\\\\w]+?)\")??\\\\]/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn '<[ ' . (($substring[1] ?? '') ? '**//' . $substring[1] . \"://**\\n\" : '');\n"
				"\t\t}\n"
				"\t\t// close quote\n"
				"\t\telse if (preg_match('/\\\\[\\/quote(?:\\:[\\\\w]+?)??\\\\][\\n\\r]*/s', $string, $substring))\n"
			,
				"\t\t// open quote\n"
				"\t\telse if (preg_match('/\\\\[quote(?:\\:[\\\\w]+?)??(?:=\"([\\\\w]+?)\")??\\\\]/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\treturn '<[ ' . ($substring[1] ? '**//' . $substring[1] . \"://**\\n\" : '');\n"
				"\t\t}\n"
				"\t\t// close quote\n"
				"\t\telse if (preg_match('/\\\\[\\/quote(?:\\:[\\\\w]+?)??\\\\][\\n\\r]*/s', $string, $substring))\n"
			),
		],
	},
	{
		'name': "community/formatter/class/bbcode.php (-85,9 +101,9): else if ($substring[1] == 'A')\t\t$mark = '  a. ';",
		'file': 'community/formatter/class/bbcode.php',
		'finding': 'Parameter #3 $subject of function preg_replace_callback expects array<float|int|string>|string, string|null given. [identifier=argument.type]',
		'pairs': [
			(
				"\t\t\telse if ($substring[1] == 'A')\t\t$mark = '  a. ';\n"
				"\t\t\telse\t\t\t\t\t\t\t\t$mark = '  * ';\n"
				"\n"
				"\t\t\t$list = preg_replace('/\\\\[\\\\*(?:\\:[\\\\w]+?)??\\\\]/', $mark, $substring[2]) ?? $substring[2];\n"
				"\n"
				"\t\t\treturn $this->rewrite($list) . \"\\n\";\n"
				"\t\t}\n"
				"\t\t// simple url or image\n"
				"\t\telse if (preg_match('/\\\\[(?:url|img)(?:\\:[\\\\w]+?)??\\\\](http:\\/\\/|https:\\/\\/|ftp:\\/\\/|nntp:\\/\\/)+(.+?)\\\\[\\/(?:url|img)(?:\\:[\\\\w]+?)??\\\\]/s', $string, $substring))\n"
			,
				"\t\t\telse if ($substring[1] == 'A')\t\t$mark = '  a. ';\n"
				"\t\t\telse\t\t\t\t\t\t\t\t$mark = '  * ';\n"
				"\n"
				"\t\t\t$substring[2] = preg_replace('/\\\\[\\\\*(?:\\:[\\\\w]+?)??\\\\]/', $mark, $substring[2]);\n"
				"\n"
				"\t\t\treturn preg_replace_callback($this->template, $rewrite, $substring[2]) . \"\\n\";\n"
				"\t\t}\n"
				"\t\t// simple url or image\n"
				"\t\telse if (preg_match('/\\\\[(?:url|img)(?:\\:[\\\\w]+?)??\\\\](http:\\/\\/|https:\\/\\/|ftp:\\/\\/|nntp:\\/\\/)+(.+?)\\\\[\\/(?:url|img)(?:\\:[\\\\w]+?)??\\\\]/s', $string, $substring))\n"
			),
		],
	},
	{
		'name': 'community/formatter/class/bbcode.php (-102,8 +118,8): // font size',
		'file': 'community/formatter/class/bbcode.php',
		'finding': 'Parameter #3 $subject of function str_replace expects array<string>|string, string|null given. [identifier=argument.type]',
		'pairs': [
			(
				"\t\t// font size\n"
				"\t\telse if (preg_match('/\\\\[size\\=([\\\\d]+?)(?:\\:[\\\\w]+?)??\\\\](.*?)\\\\[\\/size(?:\\:[\\\\w]+?)??\\\\]/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\tif\t\t($substring[1] < 13)\treturn '++' . str_replace('++', '', $this->rewrite($substring[2])) . '++';\n"
				"\t\t\telse if ($substring[1] > 15)\treturn '**' . str_replace(['**', '[b]', '[/b]'], '', $this->rewrite($substring[2])) . '**';\n"
				"\t\t\telse\t\t\t\t\t\t\treturn\t\t$substring[2];\n"
				"\t\t}\n"
				"\t\t// font color\n"
			,
				"\t\t// font size\n"
				"\t\telse if (preg_match('/\\\\[size\\=([\\\\d]+?)(?:\\:[\\\\w]+?)??\\\\](.*?)\\\\[\\/size(?:\\:[\\\\w]+?)??\\\\]/s', $string, $substring))\n"
				"\t\t{\n"
				"\t\t\tif\t\t($substring[1] < 13)\treturn '++' . str_replace('++', '', preg_replace_callback($this->template, $rewrite, $substring[2])) . '++';\n"
				"\t\t\telse if ($substring[1] > 15)\treturn '**' . str_replace(['**', '[b]', '[/b]'], '', preg_replace_callback($this->template, $rewrite, $substring[2])) . '**';\n"
				"\t\t\telse\t\t\t\t\t\t\treturn\t\t$substring[2];\n"
				"\t\t}\n"
				"\t\t// font color\n"
			),
		],
	},
	{
		'name': 'community/formatter/class/bbcode.php (-111,24 +127,24): {',
		'file': 'community/formatter/class/bbcode.php',
		'finding': 'Undefined variable: $rewrite [identifier=variable.undefined]',
		'pairs': [
			(
				"\t\t{\n"
				"\t\t\tif (!$substring[1])\n"
				"\t\t\t{\n"
				"\t\t\t\tif\t\t(stristr($substring[2], 'red'))\t\treturn '!!' . $this->rewrite($substring[3]) . '!!';\n"
				"\t\t\t\telse if\t(stristr($substring[2], 'green'))\treturn '!!(green)' . $this->rewrite($substring[3]) . '!!';\n"
				"\t\t\t\telse if\t(stristr($substring[2], 'blue'))\treturn '!!(blue)' . $this->rewrite($substring[3]) . '!!';\n"
				"\t\t\t\telse if\t(stristr($substring[2], 'grey'))\treturn '!!(grey)' . $this->rewrite($substring[3]) . '!!';\n"
				"\t\t\t}\n"
				"\t\t\telse if (preg_match('/^([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i', $substring[2], $color))\n"
				"\t\t\t{\n"
				"\t\t\t\t$r = hexdec($color[1]);\n"
				"\t\t\t\t$g = hexdec($color[2]);\n"
				"\t\t\t\t$b = hexdec($color[3]);\n"
				"\n"
				"\t\t\t\tif\t\t($r == $g && $r == $b)\treturn '!!(grey)' . $this->rewrite($substring[3]) . '!!';\n"
				"\t\t\t\telse if\t($r >= $g && $r >= $b)\treturn '!!' . $this->rewrite($substring[3]) . '!!';\n"
				"\t\t\t\telse if\t($g >= $r && $g >= $b)\treturn '!!(green)' . $this->rewrite($substring[3]) . '!!';\n"
				"\t\t\t\telse if\t($b >= $r && $b >= $g)\treturn '!!(blue)' . $this->rewrite($substring[3]) . '!!';\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\treturn $this->rewrite($substring[3]);\n"
				"\t\t}\n"
				"\n"
				"\t\treturn $string;\n"
			,
				"\t\t{\n"
				"\t\t\tif (!$substring[1])\n"
				"\t\t\t{\n"
				"\t\t\t\tif\t\t(stristr($substring[2], 'red'))\t\treturn '!!' . preg_replace_callback($this->template, $rewrite, $substring[3]) . '!!';\n"
				"\t\t\t\telse if\t(stristr($substring[2], 'green'))\treturn '!!(green)' . preg_replace_callback($this->template, $rewrite, $substring[3]) . '!!';\n"
				"\t\t\t\telse if\t(stristr($substring[2], 'blue'))\treturn '!!(blue)' . preg_replace_callback($this->template, $rewrite, $substring[3]) . '!!';\n"
				"\t\t\t\telse if\t(stristr($substring[2], 'grey'))\treturn '!!(grey)' . preg_replace_callback($this->template, $rewrite, $substring[3]) . '!!';\n"
				"\t\t\t}\n"
				"\t\t\telse if (preg_match('/^([:xdigit:]{2})([:xdigit:]{2})([:xdigit:]{2})$/', $substring[2], $color))\n"
				"\t\t\t{\n"
				"\t\t\t\t$r = hexdec($color[1]);\n"
				"\t\t\t\t$g = hexdec($color[2]);\n"
				"\t\t\t\t$b = hexdec($color[3]);\n"
				"\n"
				"\t\t\t\tif\t\t($r == $g && $r == $b)\treturn '!!(grey)' . preg_replace_callback($this->template, $rewrite, $substring[3]) . '!!';\n"
				"\t\t\t\telse if\t($r >= $g && $r >= $b)\treturn '!!' . preg_replace_callback($this->template, $rewrite, $substring[3]) . '!!';\n"
				"\t\t\t\telse if\t($g >= $r && $g >= $b)\treturn '!!(green)' . preg_replace_callback($this->template, $rewrite, $substring[3]) . '!!';\n"
				"\t\t\t\telse if\t($b >= $r && $b >= $g)\treturn '!!(blue)' . preg_replace_callback($this->template, $rewrite, $substring[3]) . '!!';\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\treturn preg_replace_callback($this->template, $rewrite, $substring[3]);\n"
				"\t\t}\n"
				"\n"
				"\t\treturn $string;\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/colorbox.php (-5,6 +5,15): exit;',
		'file': 'community/formatter/highlight/colorbox.php',
		'finding': 'Variable $tpl might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" * @var string                    $text\n"
				" * @var array<string, mixed>      $options\n"
				" */\n"
				"\n"
				"/*\n"
				"\n"
				"visualize color sets as boxes\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"/*\n"
				"\n"
				"visualize color sets as boxes\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/colorbox.php (-20,7 +29,6): */',
		'file': 'community/formatter/highlight/colorbox.php',
		'finding': 'PHPDoc tag @var with type string is not subtype of native type null. [identifier=varTag.nativeType]',
		'pairs': [
			(
				"*/\n"
				"\n"
				"// set defaults\n"
				"$options['border_width']\t??= '1px';\n"
				"$options['bg_color']\t\t??= '#ffa';\n"
				"$options['border_color']\t??= '#000000';\n"
			,
				"*/\n"
				"\n"
				"// set defaults\n"
				"$text\t\t\t\t\t\t??= null;\n"
				"$options['border_width']\t??= '1px';\n"
				"$options['bg_color']\t\t??= '#ffa';\n"
				"$options['border_color']\t??= '#000000';\n"
			),
		],
	},
	{
		'name': "community/formatter/highlight/colorbox.php (-28,8 +36,13): $options['width']\t\t\t??= '200px';",
		'file': 'community/formatter/highlight/colorbox.php',
		'guard': 'text',
		'pairs': [
			(
				"$options['width']\t\t\t??= '200px';\n"
				"$options['spec']\t\t\t??= 1;\n"
				"\n"
				"$sanitize = function (mixed $value, string $filter): ?string\n"
				"{\n"
				"\tif (!is_string($value))\n"
				"\t{\n"
				"\t\treturn null;\n"
				"\t}\n"
				"\n"
				"\tswitch ($filter)\n"
				"\t{\n"
				"\t\tcase 'color':\n"
			,
				"$options['width']\t\t\t??= '200px';\n"
				"$options['spec']\t\t\t??= 1;\n"
				"\n"
				"$sanitize = function($value, $filter)\n"
				"{\n"
				"\tswitch ($filter)\n"
				"\t{\n"
				"\t\tcase 'color':\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/colorbox.php (-46,6 +59,7): {',
		'file': 'community/formatter/highlight/colorbox.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t{\n"
				"\t\t\t\treturn $value;\n"
				"\t\t\t}\n"
				"\t\t\tbreak;\n"
				"\t\tcase 'class':\n"
				"\t\t\tif (preg_match('/[^A-Za-z0-9_-]/', $value))\n"
				"\t\t\t{\n"
			,
				"\t\t\t{\n"
				"\t\t\t\treturn $value;\n"
				"\t\t\t}\n"
				"\t\tcase 'class':\n"
				"\t\t\tif (preg_match('/[^A-Za-z0-9_-]/', $value))\n"
				"\t\t\t{\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/colorbox.php (-53,16 +67,21): }',
		'file': 'community/formatter/highlight/colorbox.php',
		'finding': 'Anonymous function should return string|null but return statement is missing. [identifier=return.missing]',
		'pairs': [
			(
				"\t\t\t}\n"
				"\t\t\tbreak;\n"
				"\t}\n"
				"\n"
				"\treturn null;\n"
				"};\n"
				"\n"
				"$bgcolor\t\t\t= $sanitize((string) $options['bg_color'], 'color');\n"
				"$bdcolor\t\t\t= $sanitize((string) $options['border_color'], 'color');\n"
				"$bdwidth\t\t\t= $sanitize((string) $options['border_width'], 'width');\n"
				"$width\t\t\t\t= $sanitize((string) $options['width'], 'width');\n"
				"$color\t\t\t\t= $sanitize((string) $options['text_color'], 'color');\n"
				"\n"
				"$tpl->s_bgcolor\t\t= $bgcolor;\n"
				"$tpl->s_bdwidth\t\t= $bdwidth;\n"
				"$tpl->s_bdcolor\t\t= $bdcolor;\n"
				"$tpl->s_width\t\t= $width;\n"
				"$tpl->s_color\t\t= $color;\n"
				"$tpl->text\t\t\t= $this->format($text);\n"
				"\n"
				"if ($options['spec'])\n"
			,
				"\t\t\t}\n"
				"\t\t\tbreak;\n"
				"\t}\n"
				"};\n"
				"\n"
				"$bgcolor\t\t\t=\n"
				"$tpl->s_bgcolor\t\t= $sanitize($options['bg_color'], 'color');\n"
				"$tpl->s_bdwidth\t\t= $sanitize($options['border_width'], 'width');\n"
				"$bdcolor\t\t\t=\n"
				"$tpl->s_bdcolor\t\t= $sanitize($options['border_color'], 'color');\n"
				"$tpl->s_width\t\t= $sanitize($options['width'], 'width');\n"
				"$color\t\t\t\t=\n"
				"$tpl->s_color\t\t= $sanitize($options['text_color'], 'color');\n"
				"$tpl->text\t\t\t= $this->format($text);\n"
				"\n"
				"if ($options['spec'])\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/csv.php (-1,5 +1,19): <?php',
		'file': 'community/formatter/highlight/csv.php',
		'finding': 'Variable $text might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"<?php\n"
				"\n"
				"if (!defined('IN_WACKO'))\n"
				"{\n"
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" * @var string                    $text\n"
				" * @var array<string, mixed>      $options\n"
				" */\n"
				"\n"
				"/*\n"
				"\tconverts inline csv data into a table\n"
			,
				"<?php\n"
				"\n"
				"/*\n"
				"\tconverts inline csv data into a table\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/csv.php (-20,7 +34,9): };',
		'file': 'community/formatter/highlight/csv.php',
		'finding': 'Argument of an invalid type list<string>|false supplied for foreach, only iterables are supported. [identifier=foreach.nonIterable]',
		'pairs': [
			(
				"};\n"
				"\n"
				"$blanks\t\t= 0;\n"
				"$csv_lines\t= preg_split('/[\\n]/', $text) ?: [];\n"
				"$class\t\t= [];\n"
				"$title\t\t= [];\n"
				"\n"
				"// asserts what precedes the ; is not a backslash \\\\\\\\, doesn't account for \\\\; (escaped backslash semicolon)\n"
				"// https://stackoverflow.com/questions/40479546/how-to-split-on-white-spaces-not-between-quotes\n"
			,
				"};\n"
				"\n"
				"$blanks\t\t= 0;\n"
				"$csv_lines\t= preg_split('/[\\n]/', $text);\n"
				"\n"
				"// asserts what precedes the ; is not a backslash \\\\\\\\, doesn't account for \\\\; (escaped backslash semicolon)\n"
				"// https://stackoverflow.com/questions/40479546/how-to-split-on-white-spaces-not-between-quotes\n"
			),
		],
	},
	{
		'name': "community/formatter/highlight/csv.php (-43,7 +59,7): $tpl->enter('c_');",
		'file': 'community/formatter/highlight/csv.php',
		'finding': 'Argument of an invalid type list<string>|false supplied for foreach, only iterables are supported. [identifier=foreach.nonIterable]',
		'pairs': [
			(
				"\n"
				"\t$tpl->enter('c_');\n"
				"\n"
				"\tforeach (preg_split($regex_split, $line) ?: [] as $r => $field)\n"
				"\t{\n"
				"\t\t$tpl->commit = true; // alternation hack\n"
			,
				"\n"
				"\t$tpl->enter('c_');\n"
				"\n"
				"\tforeach (preg_split($regex_split, $line) as $r => $field)\n"
				"\t{\n"
				"\t\t$tpl->commit = true; // alternation hack\n"
			),
		],
	},
	{
		'name': "community/formatter/highlight/csv.php (-58,7 +74,7): if (preg_match('/([\\/\\\\\\\\|])(.*)\\\\1$/', $title[$r], $align))",
		'file': 'community/formatter/highlight/csv.php',
		'guard': 'text',
		'pairs': [
			(
				"\n"
				"\t\t\tif (preg_match('/([\\/\\\\\\\\|])(.*)\\\\1$/', $title[$r], $align))\n"
				"\t\t\t{\n"
				"\t\t\t\t$class[$r] = ($class[$r] ?? '') . match($align[1]) {\n"
				"\t\t\t\t\t'/'\t\t=> 't-right',\n"
				"\t\t\t\t\t'\\\\'\t=> 't-left',\n"
				"\t\t\t\t\t'|'\t\t=> 't-center',\n"
			,
				"\n"
				"\t\t\tif (preg_match('/([\\/\\\\\\\\|])(.*)\\\\1$/', $title[$r], $align))\n"
				"\t\t\t{\n"
				"\t\t\t\t$class[$r] .= match($align[1]) {\n"
				"\t\t\t\t\t'/'\t\t=> 't-right',\n"
				"\t\t\t\t\t'\\\\'\t=> 't-left',\n"
				"\t\t\t\t\t'|'\t\t=> 't-center',\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/csv.php (-67,7 +83,7): $title[$r] = $align[2];',
		'file': 'community/formatter/highlight/csv.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t\t$title[$r] = $align[2];\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$tpl->h_class\t= $class[$r] ?? '';\n"
				"\t\t\t$tpl->h_title\t= $title[$r];\n"
				"\t\t\tcontinue;\n"
				"\t\t}\n"
			,
				"\t\t\t\t$title[$r] = $align[2];\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$tpl->h_class\t= $class[$r];\n"
				"\t\t\t$tpl->h_title\t= $title[$r];\n"
				"\t\t\tcontinue;\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/csv.php (-75,12 +91,12): // if a cell is blank, echo NBSP',
		'file': 'community/formatter/highlight/csv.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t// if a cell is blank, echo NBSP\n"
				"\t\tif (preg_match('/^\\s*$/', $field))\n"
				"\t\t{\n"
				"\t\t\t$tpl->t_class\t= $class[$r] ?? '';\n"
				"\t\t\t$tpl->t_cell\t= \"\\u{00A0}\";\n"
				"\t\t\tcontinue;\n"
				"\t\t}\n"
				"\t\t// extract the cell out of it's quotes\n"
				"\t\telse if (preg_match('/^\\s*(\"?)(.*?)\\\\1\\s*$/', $field, $matches))\n"
				"\t\t{\n"
				"\t\t\tif ($matches[1] == '\"')\n"
				"\t\t\t{\n"
			,
				"\t\t// if a cell is blank, echo NBSP\n"
				"\t\tif (preg_match('/^\\s*$/', $field))\n"
				"\t\t{\n"
				"\t\t\t$tpl->t_class\t= $class[$r];\n"
				"\t\t\t$tpl->t_cell\t= \"\\u{00A0}\";\n"
				"\t\t\tcontinue;\n"
				"\t\t}\n"
				"\t\t// extract the cell out of it's quotes\n"
				"\t\telse if (preg_match('/^\\s*(\\\"?)(.*?)\\\\1\\s*$/', $field, $matches))\n"
				"\t\t{\n"
				"\t\t\tif ($matches[1] == '\"')\n"
				"\t\t\t{\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/csv.php (-89,7 +105,7): }',
		'file': 'community/formatter/highlight/csv.php',
		'finding': 'Parameter #2 $subject of function preg_match_all expects string, string|null given. [identifier=argument.type]',
		'pairs': [
			(
				"\t\t\t}\n"
				"\t\t\telse\n"
				"\t\t\t{\n"
				"\t\t\t\t$cell\t\t= preg_replace($regex_escaped, $delim, $matches[2]) ?? $matches[2];\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t// [[wiki link]]\n"
			,
				"\t\t\t}\n"
				"\t\t\telse\n"
				"\t\t\t{\n"
				"\t\t\t\t$cell\t\t= preg_replace($regex_escaped, $delim, $matches[2]);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t// [[wiki link]]\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/csv.php (-99,7 +115,7): foreach ($all_links[1] as $camel_link)',
		'file': 'community/formatter/highlight/csv.php',
		'finding': 'Parameter #3 $subject of function preg_replace expects array<float|int|string>|string, string|null given. [identifier=argument.type]',
		'pairs': [
			(
				"\n"
				"\t\t\t\tforeach ($all_links[1] as $camel_link)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$linked = preg_replace('/\\[\\[' . $camel_link . '\\]\\]/', $this->link($camel_link), $linked) ?? $linked;\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t\t// [[url label]]\n"
			,
				"\n"
				"\t\t\t\tforeach ($all_links[1] as $camel_link)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$linked = preg_replace('/\\[\\[' . $camel_link . '\\]\\]/', $this->link($camel_link), $linked);\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t\t// [[url label]]\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/csv.php (-111,9 +127,9): {',
		'file': 'community/formatter/highlight/csv.php',
		# The analyser infers the type of the third group of the regular
		# expression more precisely since the version 2.4.0: the guard knows
		# every wording of the defect.
		'finding': [
			'Offset 1 on list{0: non-empty-string, 1: non-empty-string, 2?: string, 3?: non-empty-string} on left side of ?? always exists and is not nullable. [identifier=nullCoalesce.offset]',
			"Offset 1 on list{0: non-empty-string, 1: non-empty-string, 2?: ''|non-falsy-string, 3?: non-empty-string} on left side of ?? always exists and is not nullable. [identifier=nullCoalesce.offset]",
		],
		'pairs': [
			(
				"\t\t\t\t{\n"
				"\t\t\t\t\tif(preg_match('/^(\\S+)(\\s+(.+))?$/us', $url_link, $matches))\n"
				"\t\t\t\t\t{\n"
				"\t\t\t\t\t\t$url\t\t\t= $matches[1];\n"
				"\t\t\t\t\t\t$link_text\t\t= $matches[3] ?? '';\n"
				"\t\t\t\t\t\t$linked\t\t= preg_replace('#\\[\\[' . $matches[0] . '\\]\\]#', $this->link($url, '', $link_text), $linked) ?? $linked;\n"
				"\t\t\t\t\t}\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
			,
				"\t\t\t\t{\n"
				"\t\t\t\t\tif(preg_match('/^(\\S+)(\\s+(.+))?$/us', $url_link, $matches))\n"
				"\t\t\t\t\t{\n"
				"\t\t\t\t\t\t$url\t= $matches[1] ?? '';\n"
				"\t\t\t\t\t\t$text\t= $matches[3] ?? '';\n"
				"\t\t\t\t\t\t$linked\t= preg_replace('#\\[\\[' . $matches[0] . '\\]\\]#', $this->link($url, '', $text), $linked);\n"
				"\t\t\t\t\t}\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/csv.php (-122,16 +138,16): $linked = Ut::html($cell);',
		'file': 'community/formatter/highlight/csv.php',
		'guard': 'text',
		'pairs': [
			(
				"\t\t\t\t$linked = Ut::html($cell);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$tpl->t_class\t= $class[$r] ?? '';\n"
				"\t\t\t$tpl->t_cell\t= $linked;\n"
				"\t\t\tcontinue;\n"
				"\t\t}\n"
				"\n"
				"\t\t$tpl->t_class\t= $class[$r] ?? '';\n"
				"\t\t$tpl->t_cell\t= 'ERROR!';\n"
				"\t}\n"
				"\n"
				"\t$tpl->leave();\t// c_\n"
				"}\n"
				"\n"
				"$tpl->leave();\t// r_\n"
			,
				"\t\t\t\t$linked = Ut::html($cell);\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$tpl->t_class\t= $class[$r];\n"
				"\t\t\t$tpl->t_cell\t= $linked;\n"
				"\t\t\tcontinue;\n"
				"\t\t}\n"
				"\n"
				"\t\t$tpl->t_class\t= $class[$r];\n"
				"\t\t$tpl->t_cell\t= 'ERROR!';\n"
				"\t}\n"
				"\n"
				"\t$tpl->leave();\t// c_\n"
				"}\n"
				"\n"
				"$tpl->leave();\t// r_\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/graphviz.php (-1,5 +1,18): <?php',
		'file': 'community/formatter/highlight/graphviz.php',
		'finding': 'Variable $options might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"<?php\n"
				"\n"
				"if (!defined('IN_WACKO'))\n"
				"{\n"
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var string                    $text\n"
				" * @var array<string, mixed>      $options\n"
				" */\n"
				"\n"
				"// WackoWiki Formatter to display graphviz-graphs\n"
				"// https://wackowiki.org/doc/Dev/PatchesHacks/GraphvizVisualisation\n"
			,
				"<?php\n"
				"\n"
				"// WackoWiki Formatter to display graphviz-graphs\n"
				"// https://wackowiki.org/doc/Dev/PatchesHacks/GraphvizVisualisation\n"
			),
		],
	},
	{
		'name': "community/formatter/highlight/graphviz.php (-24,12 +37,27): $gv_settings['bin'] = $gv_settings['bindir'] . $bin;",
		'file': 'community/formatter/highlight/graphviz.php',
		'finding': 'Parameter #1 $stream of function fwrite expects resource, resource|false given. [identifier=argument.type]',
		'pairs': [
			(
				"$gv_settings['bin'] = $gv_settings['bindir'] . $bin;\n"
				"\n"
				"// write graphviz code to temporary text-file\n"
				"$tmpname\t= tempnam($gv_settings['filedir'], 'temp');\n"
				"\n"
				"if ($tmpname === false)\n"
				"{\n"
				"\techo $this->_t('UploadForbidden');\n"
				"\n"
				"\treturn;\n"
				"}\n"
				"\n"
				"$tmpfile\t= fopen($tmpname, 'w');\n"
				"\n"
				"if ($tmpfile === false)\n"
				"{\n"
				"\tunlink($tmpname);\n"
				"\techo $this->_t('UploadForbidden');\n"
				"\n"
				"\treturn;\n"
				"}\n"
				"\n"
				"fwrite($tmpfile, $text);\n"
				"fclose($tmpfile);\n"
				"\n"
				"// check who u are, can u upload?\n"
				"if ($user = $this->get_user())\n"
			,
				"$gv_settings['bin'] = $gv_settings['bindir'] . $bin;\n"
				"\n"
				"// write graphviz code to temporary text-file\n"
				"$tmpname\t= tempnam ($gv_settings['filedir'], 'temp');\n"
				"$tmpfile\t= fopen($tmpname, 'w');\n"
				"\n"
				"fwrite($tmpfile, $text);\n"
				"fclose($tmpfile);\n"
				"#$mime_type\t= mime_content_type($src);\n"
				"\n"
				"// check who u are, can u upload?\n"
				"if ($user = $this->get_user())\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/graphviz.php (-52,7 +80,7): // step 1: convert the source-code to generated source code',
		'file': 'community/formatter/highlight/graphviz.php',
		'finding': 'Backtick operator is deprecated in PHP 8.5. Use shell_exec() function call instead. [identifier=backtick.deprecated]',
		'pairs': [
			(
				"\n"
				"\t// step 1: convert the source-code to generated source code\n"
				"\t$cmd\t= $gv_settings['bin'] . \" -Tdot -o$tmpname.dot $tmpname 2>&1\";\n"
				"\t$cmdOut\t= shell_exec($cmd) ?: '';\n"
				"\n"
				"\tif ($cmdOut != '')\n"
				"\t{\n"
			,
				"\n"
				"\t// step 1: convert the source-code to generated source code\n"
				"\t$cmd\t= $gv_settings['bin'] . \" -Tdot -o$tmpname.dot $tmpname 2>&1\";\n"
				"\t$cmdOut\t= `{$cmd}`;\n"
				"\n"
				"\tif ($cmdOut != '')\n"
				"\t{\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/graphviz.php (-62,22 +90,34): else',
		'file': 'community/formatter/highlight/graphviz.php',
		'finding': 'Cannot access offset 0 on list<string>|false. [identifier=offsetAccess.nonOffsetAccessible]',
		'pairs': [
			(
				"\telse\n"
				"\t{\n"
				"\t\t// extract the name of the graph (second string in first line)\n"
				"\t\t$gname_lines\t= file($tmpname . '.dot');\n"
				"\n"
				"\t\tif ($gname_lines === false || !isset($gname_lines[0]))\n"
				"\t\t{\n"
				"\t\t\techo '<i>' . $cmdOut . '</i><br/>';\n"
				"\t\t\tunlink($tmpname);\n"
				"\t\t\tunlink($tmpname . '.dot');\n"
				"\n"
				"\t\t\treturn;\n"
				"\t\t}\n"
				"\n"
				"\t\t$gname\t\t= explode(' ', $gname_lines[0]);\n"
				"\t\t$gname\t\t= strtolower($gname[1] ?? '');\n"
				"\t\t// the basename is generated in the same way as the upload-handler do this\n"
				"\t\t$fname\t\t= $gv_settings['filedir'] . '/@' . $this->get_page_id() . '@' . $gname;\n"
				"\n"
				"\t\t// step 2: prepare and run the image command and put the image in the upload dir and database\n"
				"\t\t$imagecmd\t= $gv_settings['bin'] . ' -Tpng -o $fname.png $tmpname.dot';\n"
				"\t\t$cmdOut\t\t= shell_exec($imagecmd) ?: '';\n"
				"\n"
				"\t\t// delete duplicate images\n"
				"\t\t$existing = $this->db->load_single(\n"
				"\t\t\t\"SELECT upload_id \" .\n"
				"\t\t\t\"FROM \" . $this->prefix . \"file \" .\n"
				"\t\t\t\"WHERE page_id\t\t= \" . (int) $this->get_page_id() . \" \" .\n"
				"\t\t\t\"AND file_name\t\t= \" . $this->db->q($gname . '.png'));\n"
				"\n"
				"\t\tif ($existing)\n"
				"\t\t{\n"
				"\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t\"DELETE FROM \" . $this->prefix . \"file \" .\n"
			,
				"\telse\n"
				"\t{\n"
				"\t\t// extract the name of the graph (second string in first line)\n"
				"\t\t$gname\t\t= file (\"$tmpname.dot\");\n"
				"\t\t$gname\t\t= explode(' ', $gname[0]);\n"
				"\t\t$gname\t\t= strtolower($gname[1]);\n"
				"\t\t// the basename is generated in the same way as the upload-handler do this\n"
				"\t\t$fname\t\t= $gv_settings['filedir'] . '/@' . $this->get_page_id() . '@' . $gname;\n"
				"\n"
				"\t\t// step 2: prepare and run the image command and put the image in the upload dir and database\n"
				"\t\t$imagecmd\t= $gv_settings['bin'] . ' -Tpng -o $fname.png $tmpname.dot';\n"
				"\t\t$cmdOut\t\t= `{$imagecmd}`;\n"
				"\n"
				"\t\t// delelte dublicate images\n"
				"\t\tif (count($this->db->load_single(\n"
				"\t\t\t\"SELECT upload_id \" .\n"
				"\t\t\t\"FROM \" . $this->prefix . \"file \" .\n"
				"\t\t\t\"WHERE page_id\t\t= \" . (int) $this->get_page_id() . \" \" .\n"
				"\t\t\t\"AND file_name\t\t= \" . $this->db->q($gname . '.png') . \"\")) > 0)\n"
				"\t\t{\n"
				"\t\t\t$this->db->sql_query(\n"
				"\t\t\t\t\"DELETE FROM \" . $this->prefix . \"file \" .\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/graphviz.php (-86,30 +126,39): }',
		'file': 'community/formatter/highlight/graphviz.php',
		'finding': 'Cannot access offset 0 on array{0: int<0, max>, 1: int<0, max>, 2: int, 3: string, mime: string, channels?: int, bits?: int}|false. [identifier=offsetAccess.nonOffsetAccessible]',
		'pairs': [
			(
				"\t\t}\n"
				"\n"
				"\t\t$imgurl\t\t= $this->db->base_path . $this->page['tag'] . '/file?get=' . $gname . '.png';\n"
				"\t\t$imagesize\t= getimagesize($fname . '.png');\n"
				"\n"
				"\t\tif ($imagesize === false)\n"
				"\t\t{\n"
				"\t\t\techo '<i>' . $cmdOut . '</i><br/>';\n"
				"\t\t\tunlink($tmpname);\n"
				"\t\t\tunlink($tmpname . '.dot');\n"
				"\n"
				"\t\t\treturn;\n"
				"\t\t}\n"
				"\n"
				"\t\t$this->db->sql_query(\n"
				"\t\t\t\"INSERT INTO \" . $this->prefix . \"file SET \" .\n"
				"\t\t\t\t\"page_id\t\t\t= \" . (int) $this->get_page_id() . \", \" .\n"
				"\t\t\t\t\"user_id\t\t\t= \" . (int) $user_id . \", \" .\n"
				"\t\t\t\t\"file_name\t\t\t= \" . $this->db->q($gname . '.png') . \", \" .\n"
				"\t\t\t\t\"file_lang\t\t\t= \" . $this->db->q($this->page_lang) . \", \" .\n"
				"\t\t\t\t\"file_description\t= \" . $this->db->q($bin . 'created image (' . date('Y-m-d H:i:s') . ' ' . $imagesize[0] . 'x' . $imagesize[1] . ')' ) . \", \" .\n"
				"\t\t\t\t\"file_size\t\t\t= \" . (int) filesize($fname . '.png') . \", \" .\n"
				"\t\t\t\t\"picture_w\t\t\t= \" . (int) $imagesize[0] . \", \" .\n"
				"\t\t\t\t\"picture_h\t\t\t= \" . (int) $imagesize[1] . \", \" .\n"
				"\t\t\t\t\"file_ext\t\t\t= \" . $this->db->q('png') . \", \" .\n"
				"\t\t\t\t\"mime_type\t\t\t= \" . $this->db->q('image/png') . \", \" .\n"
				"\t\t\t\t\"created\t\t\t= UTC_TIMESTAMP(), \" .\n"
				"\t\t\t\t\"modified\t\t\t= UTC_TIMESTAMP()\");\n"
				"\n"
				"\t\t// step 3: prepare and run the map command\n"
				"\t\t$mapcmd\t\t= $gv_settings['bin'] . \" -Tcmap $tmpname.dot\";\n"
				"\t\t$map\t\t= shell_exec($mapcmd) ?: '';\n"
				"\n"
				"\t\tif ($map != '')\n"
				"\t\t{\n"
				"\t\t\t$map = iconv('utf-8', $this->get_charset(), $map) ?: '';\n"
				"\n"
				"\t\t\t// output with image map\n"
				"\t\t\techo '<map name=\"' . $gname . '\">' . $map . '</map>';\n"
			,
				"\t\t}\n"
				"\n"
				"\t\t$imgurl\t\t= $this->db->base_path . $this->page['tag'] . '/file?get=' . $gname . '.png';\n"
				"\t\t$imagesize\t= getimagesize ($fname . '.png');\n"
				"\n"
				"\t\t$this->db->sql_query(\n"
				"\t\t\t\"INSERT INTO \" . $this->prefix . \"file SET \" .\n"
				"\t\t\t\t\"page_id\t\t\t= \" . (int) $this->get_page_id() . \", \" .\n"
				"\t\t\t\t\"user_id\t\t\t= \" . (int) $user_id . \", \" .\n"
				"\t\t\t\t\"file_name\t\t\t= \" . $this->db->q($gname . '.png') .\"', \" .\n"
				"\t\t\t\t\"file_lang\t\t\t= \" . $this->db->q($this->page_lang) . \", \" .\n"
				"\t\t\t\t\"file_description\t= \" . $this->db->q($bin . 'created image (' . date('Y-m-d H:i:s') . ' ' . $imagesize[0] . 'x' . $imagesize[1] . ')' ) . \", \" .\n"
				"\t\t\t\t\"file_size\t\t\t= \" . (int) filesize($fname . '.png') . \", \" .\n"
				"\t\t\t\t\"picture_w\t\t\t= \" . (int) $imagesize[0] . \", \" .\n"
				"\t\t\t\t\"picture_h\t\t\t= \" . (int) $imagesize[1] . \", \" .\n"
				"\t\t\t\t\"file_ext\t\t\t= \" . $this->db->q('png') . \", \".\n"
				"\t\t\t\t\"mime_type\t\t\t= \" . $this->db->q($mime_type) . \",\" .\n"
				"\t\t\t\t\"created\t\t\t= UTC_TIMESTAMP(), \" .\n"
				"\t\t\t\t\"modified\t\t\t= UTC_TIMESTAMP()\");\n"
				"\n"
				"\t\t// step 3: prepare and run the map command\n"
				"\t\t$mapcmd\t\t= $gv_settings['bin'] . \" -Tcmap $tmpname.dot\";\n"
				"\t\t$map\t\t= `{$mapcmd}`;\n"
				"\n"
				"\t\tif ($map != '')\n"
				"\t\t{\n"
				"\t\t\t$map = iconv('utf-8', $this->get_charset(), $map);\n"
				"\n"
				"\t\t\t// output with image map\n"
				"\t\t\techo '<map name=\"' . $gname . '\">' . $map . '</map>';\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/hljs.php (-1,5 +1,19): <?php',
		'file': 'community/formatter/highlight/hljs.php',
		'finding': 'Variable $tpl might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"<?php\n"
				"\n"
				"if (!defined('IN_WACKO'))\n"
				"{\n"
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" * @var string                    $text\n"
				" * @var array<string, mixed>      $options\n"
				" */\n"
				"\n"
				"// WackoWiki Wrapper for Highlight.js\n"
				"// https://wackowiki.org/doc/Dev/PatchesHacks/Highlight.js\n"
			,
				"<?php\n"
				"\n"
				"// WackoWiki Wrapper for Highlight.js\n"
				"// https://wackowiki.org/doc/Dev/PatchesHacks/Highlight.js\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/hljs.php (-12,30 +26,21): The Highlight.js script must be loaded once either via the {{hljs}}...',
		'file': 'community/formatter/highlight/hljs.php',
		'finding': 'Access to an undefined property Wacko::$hljs. [identifier=property.notFound]',
		'pairs': [
			(
				"\tThe Highlight.js script must be loaded once either via the {{hljs}} action or the theme header.\n"
				"*/\n"
				"\n"
				"// comment this out when you've set the script statically in the theme header\n"
				"$tpl->action_name\t= 'hljs';\n"
				"\n"
				"// the language of the code block\n"
				"$language = $options['_default'] ?? '';\n"
				"\n"
				"if (is_string($language) && $language !== '')\n"
				"{\n"
				"\t$class = match ($language)\n"
				"\t{\n"
				"\t\t'nohighlight'\t\t=> 'nohighlight',\n"
				"\t\tdefault\t\t\t\t=> 'language-' . $language\n"
				"\t};\n"
				"\n"
				"\t$tpl->class = ' class=\"' . $class . '\"';\n"
				"}\n"
				"\n"
				"$tpl->text = Ut::html($text);\n"
			,
				"\tThe Highlight.js script must be loaded once either via the {{hljs}} action or the theme header.\n"
				"*/\n"
				"\n"
				"// comment this out when you've set this statically in the theme header\n"
				"if (!isset($this->hljs))\n"
				"{\n"
				"\t$this->hljs\t\t\t= true;\n"
				"\t$tpl->action_name\t= 'hljs';\n"
				"}\n"
				"\n"
				"if ($options['_default'])\n"
				"{\n"
				"\t$language\t= $options['_default'];\n"
				"\n"
				"\tif (!empty($language))\n"
				"\t{\n"
				"\t\t$class = match ($language)\n"
				"\t\t{\n"
				"\t\t\t'nohighlight'\t\t=> 'nohighlight',\n"
				"\t\t\tdefault\t\t\t\t=> 'language-' . $language\n"
				"\t\t};\n"
				"\t}\n"
				"\n"
				"\tif ($class)\n"
				"\t{\n"
				"\t\t$tpl->class = ' class=\"' . $class . '\"';\n"
				"\t}\n"
				"}\n"
				"\n"
				"$tpl->text = Ut::html($text);\n"
			),
		],
	},
	{
		'name': 'community/formatter/highlight/timeline.php (-1,5 +1,19): <?php',
		'file': 'community/formatter/highlight/timeline.php',
		'finding': 'Variable $tpl might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"<?php\n"
				"\n"
				"if (!defined('IN_WACKO'))\n"
				"{\n"
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" * @var string                    $text\n"
				" * @var array<string, mixed>      $options\n"
				" */\n"
				"\n"
				"/*\n"
				"\tconverts inline data into a timeline\n"
			,
				"<?php\n"
				"\n"
				"/*\n"
				"\tconverts inline data into a timeline\n"
			),
		],
	},
	{
		'name': "community/formatter/highlight/timeline.php (-31,15 +45,11): default\t\t=> '|',",
		'file': 'community/formatter/highlight/timeline.php',
		'finding': 'Access to an undefined property Wacko::$timline. [identifier=property.notFound]',
		'pairs': [
			(
				"\tdefault\t\t=> '|',\n"
				"};\n"
				"\n"
				"// set the CSS styles of the timeline\n"
				"$tpl->style_n\t= true;\n"
				"\n"
				"// get data\n"
				"$lines\t= preg_split('/[\\n]/u', $text) ?: [];\n"
				"\n"
				"if ($options['order'] == 'desc')\n"
				"{\n"
			,
				"\tdefault\t\t=> '|',\n"
				"};\n"
				"\n"
				"// set CSS styles once\n"
				"if (!isset($this->timline))\n"
				"{\n"
				"\t$this->timline\t= true;\n"
				"\t$tpl->style_n\t= true;\n"
				"}\n"
				"\n"
				"// get data\n"
				"$lines\t= preg_split('/[\\n]/u', $text);\n"
				"\n"
				"if ($options['order'] == 'desc')\n"
				"{\n"
			),
		],
	},
	{
		'name': 'community/handler/sendpage.php (-5,6 +5,13): exit;',
		'file': 'community/handler/sendpage.php',
		'finding': 'Variable $this might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" */\n"
				"\n"
				"if (!$this->page)\n"
				"{\n"
				"\t$this->http->redirect($this->href());\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"if (!$this->page)\n"
				"{\n"
				"\t$this->http->redirect($this->href());\n"
			),
		],
	},
	{
		'name': 'community/handler/sendpage.php (-14,7 +21,7): {',
		'file': 'community/handler/sendpage.php',
		'guard': 'text',
		'pairs': [
			(
				"{\n"
				"\tif (!empty($_POST['email']))\n"
				"\t{\n"
				"\t\t$email_to = is_string($_POST['email']) ? $_POST['email'] : '';\n"
				"\n"
				"\t\tif (!$this->validate_email_address($email_to))\n"
				"\t\t{\n"
			,
				"{\n"
				"\tif (!empty($_POST['email']))\n"
				"\t{\n"
				"\t\t$email_to\t\t= $_POST['email'];\n"
				"\n"
				"\t\tif (!$this->validate_email_address($email_to))\n"
				"\t\t{\n"
			),
		],
	},
	{
		'name': 'community/handler/sendpage.php (-22,15 +29,15): }',
		'file': 'community/handler/sendpage.php',
		'finding': "Offset 'user_name' might not exist on array<string, mixed>|null. [identifier=offsetAccess.notFound]",
		'pairs': [
			(
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t$subject\t= (string) $this->page['title'];\n"
				"\t\t\t$user\t\t= $this->get_user();\n"
				"\t\t\t$message\t=\n"
				"\t\t\t\t\t\t\t$this->_t('EmailSubject') . ($user['user_name'] ?? '') . ' - ' . /* $user['email']  .*/ \"\\n\\n\" .\n"
				"\n"
				"\t\t\t\t\t\t\t$this->href('', $this->tag, [], false, '', true, true, true) . \"\\n\\n\" .\n"
				"\t\t\t\t\t\t\t$subject . \"\\n\" .\n"
				"\t\t\t\t\t\t\t\"----------------------------------------------------------------------\\n\\n\" .\n"
				"\t\t\t\t\t\t\tUt::amp_decode((string) $this->page['body']) . \"\\n\\n\" .\n"
				"\t\t\t\t\t\t\t\"----------------------------------------------------------------------\\n\\n\" .\n"
				"\n"
				"\t\t\t\t\t\t\t$this->_t('EmailDoNotReply') . \"\\n\\n\" .\n"
			,
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t$subject\t= $this->page['title'];\n"
				"\t\t\t$user\t\t= $this->get_user();\n"
				"\t\t\t$message\t=\n"
				"\t\t\t\t\t\t\t$this->_t('EmailSubject') . $user['user_name'] . ' - ' . /* $user['email']  .*/ \"\\n\\n\" .\n"
				"\n"
				"\t\t\t\t\t\t\t$this->href('', $tag, null, null, null, null, true, true) . \"\\n\\n\" .\n"
				"\t\t\t\t\t\t\t$this->page['title'] . \"\\n\" .\n"
				"\t\t\t\t\t\t\t\"----------------------------------------------------------------------\\n\\n\" .\n"
				"\t\t\t\t\t\t\tUt::amp_decode($this->page['body']) . \"\\n\\n\" .\n"
				"\t\t\t\t\t\t\t\"----------------------------------------------------------------------\\n\\n\" .\n"
				"\n"
				"\t\t\t\t\t\t\t$this->_t('EmailDoNotReply') . \"\\n\\n\" .\n"
			),
		],
	},
	{
		'name': 'community/handler/sendpage.php (-48,7 +55,7): else',
		'file': 'community/handler/sendpage.php',
		'guard': 'text',
		'pairs': [
			(
				"\telse\n"
				"\t{\n"
				"\t\t#$tpl->data = $this->format($this->page['body'], 'wiki');\n"
				"\t\t$tpl->data = $this->format((string) $this->page['body'], 'source'); // -> [ ' data | pre ' ]\n"
				"\t}\n"
				"}\n"
				"else\n"
			,
				"\telse\n"
				"\t{\n"
				"\t\t#$tpl->data = $this->format($this->page['body'], 'wiki');\n"
				"\t\t$tpl->data = $this->format($this->page['body'], 'source'); // -> [ ' data | pre ' ]\n"
				"\t}\n"
				"}\n"
				"else\n"
			),
		],
	},
	{
		'name': 'community/handler/slideshow.xml.php (-9,6 +9,13): exit;',
		'file': 'community/handler/slideshow.xml.php',
		'finding': 'Variable $this might not be defined. [identifier=variable.undefined]',
		'pairs': [
			(
				"\texit;\n"
				"}\n"
				"\n"
				"/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" */\n"
				"\n"
				"// redirect to show method if page don't exist\n"
				"if (!$this->page)\n"
				"{\n"
			,
				"\texit;\n"
				"}\n"
				"\n"
				"// redirect to show method if page don't exist\n"
				"if (!$this->page)\n"
				"{\n"
			),
		],
	},
	{
		'name': 'community/handler/slideshow.xml.php (-19,7 +26,7): {',
		'file': 'community/handler/slideshow.xml.php',
		'guard': 'text',
		'pairs': [
			(
				"{\n"
				"\t// TODO: define more options for splitting the page body, e.g. smallest splitting header\n"
				"\t// split the page\n"
				"\t$this->context[++$this->current_context] = (string) $this->page['tag'];\n"
				"\n"
				"\t#$body_f\t= $this->format($this->page['body'], 'wiki', ['post_wacko' => true]);\n"
				"\t$body_f\t= $this->format($this->page['body'], 'wordprocessor');\n"
			,
				"{\n"
				"\t// TODO: define more options for splitting the page body, e.g. smallest splitting header\n"
				"\t// split the page\n"
				"\t$this->context[++$this->current_context] = $this->page['tag'];\n"
				"\n"
				"\t#$body_f\t= $this->format($this->page['body'], 'wiki', ['post_wacko' => true]);\n"
				"\t$body_f\t= $this->format($this->page['body'], 'wordprocessor');\n"
			),
		],
	},
	{
		'name': "community/handler/slideshow.xml.php (-61,7 +68,7): !Ut::is_empty($tpl->title = @$this->page['title']) || $tpl->tag = $...",
		'file': 'community/handler/slideshow.xml.php',
		'finding': 'Parameter #1 $filename of function file_exists expects string, string|false given. [identifier=argument.type]',
		'pairs': [
			(
				"\t\t!Ut::is_empty($tpl->title = @$this->page['title']) || $tpl->tag = $this->add_spaces($this->tag);\n"
				"\t\t$tpl->favicon\t= $this->get_favicon();\n"
				"\n"
				"\t\tif (!file_exists(Ut::file_path(THEME_DIR, $this->db->theme . 'css/slideshow.css')))\n"
				"\t\t{\n"
				"\t\t\t$tpl->css\t= true;\n"
				"\t\t}\n"
			,
				"\t\t!Ut::is_empty($tpl->title = @$this->page['title']) || $tpl->tag = $this->add_spaces($this->tag);\n"
				"\t\t$tpl->favicon\t= $this->get_favicon();\n"
				"\n"
				"\t\tif (!file_exists(Ut::join_path(THEME_DIR, $this->db->theme . 'css/slideshow.css')))\n"
				"\t\t{\n"
				"\t\t\t$tpl->css\t= true;\n"
				"\t\t}\n"
			),
		],
	},
	{
		'name': 'community/formatter/class/bbcode.php: the colour of the markup is known',
		'file': 'community/formatter/class/bbcode.php',
		'test': 'CommunityBbCodeTest::test_colour_of_bbcode_becomes_colour_of_wiki',
		'pairs': [
			(
				"\t\t\telse if (preg_match('/^([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i', $substring[2], $color))\n"
			,
				"\t\t\telse if (preg_match('/^([:xdigit:]{2})([:xdigit:]{2})([:xdigit:]{2})$/', $substring[2], $color))\n"
			),
		],
	},
]



def run_analyser(paths: list) -> tuple:
	"""Run the analyser of the wiki on the given files and return its exit code and its answer."""
	try:
		result = subprocess.run(
			[str(PHPSTAN), 'analyse', '-c', '../phpstan.neon.dist', '--no-progress',
				'--error-format=raw', '--memory-limit=1G'] + paths,
			cwd=ROOT / 'src',
			stdout=subprocess.PIPE,
			stderr=subprocess.STDOUT,
			text=True,
			timeout=900,
		)
	except subprocess.TimeoutExpired:
		# The analyser does not end: it does not pass.
		return 1, 'the analyser did not end'

	return result.returncode, result.stdout


def run_test(test: str) -> tuple:
	"""Run a test of the suite and return its exit code and its answer."""
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test],
			cwd=ROOT,
			stdout=subprocess.PIPE,
			stderr=subprocess.STDOUT,
			text=True,
			timeout=900,
		)
	except subprocess.TimeoutExpired:
		# The test does not end: it does not pass.
		return 1, 'the test did not end'

	return result.returncode, result.stdout


def paths_of(fix: dict) -> list:
	"""The files that the analyser has to read to find the defect of the fix."""
	file = fix['file']

	# The path of the file of the fix, relative to the directory of the
	# sources: the analyser stands in that directory.
	if file.startswith('src/'):
		return [file[len('src/'):]]

	# The community folder is beside the sources: the path of the community
	# starts with a dot when the analyser stands in the sources.
	return ['../' + file]


def findings_of_fix(fix: dict) -> list:
	"""The wordings of the finding that the analyser may report.

	The analyser words a finding of the same defect differently from one
	version to the next (the types that it infers are more precise): the
	guard accepts every wording that the script knows.
	"""
	if isinstance(fix['finding'], list):
		return fix['finding']

	return [fix['finding']]


def findings_of(output: str, file: str) -> list:
	"""The findings of the analyser that belong to the file of the fix."""
	found = []

	for line in output.split('\n'):
		if not line.startswith('/'):
			continue

		path, _, message = line.partition(':')

		if path.endswith('/' + file):
			found.append(message.strip())

	return found


def verify(fix: dict) -> bool:
	"""Undo a fix, run the analyser (or the test) and restore the file."""
	path = ROOT / fix['file']
	original = path.read_text(encoding='utf-8')
	pairs = fix['pairs']

	for fixed, _ in pairs:
		if fixed not in original:
			print(f"  FAIL  {fix['name']}: the fix is not in {fix['file']}")

			return False

	# The analyser does not see every fix: it infers the types of the
	# closures of the actions and it does not read the formatting of the
	# code. The guard of such a fix is the text of the fix itself: the fix
	# has to be in the working tree.
	if fix.get('guard') == 'text':
		print(f"  ok    {fix['name']}: the fix is in the working tree")

		return True

	broken = original

	for fixed, undo in pairs:
		broken = broken.replace(fixed, undo, 1)

	path.write_text(broken, encoding='utf-8')

	try:
		if 'test' in fix:
			# The guard of the fix is a test of the suite: the test has to
			# fail without the fix.
			code, output = run_test(fix['test'])
		else:
			code, output = run_analyser(paths_of(fix))
	finally:
		path.write_text(original, encoding='utf-8')

	if 'test' in fix:
		if code == 0:
			print(f"  FAIL  {fix['name']}: the test passes without the fix")

			return False

		print(f"  ok    {fix['name']}: the test fails without the fix")

		return True

	found = findings_of(output, fix['file'])

	if not found:
		print(f"  FAIL  {fix['name']}: the analyser reports no defect without the fix")
		print('        ' + output.replace('\n', '\n        ').rstrip())

		return False

	if 'finding' in fix and not any(wanted in text for text in found for wanted in findings_of_fix(fix)):
		print(f"  FAIL  {fix['name']}: the analyser does not report {findings_of_fix(fix)}")
		print('        ' + '\n        '.join(found))

		return False

	print(f"  ok    {fix['name']}: the analyser reports the defect without the fix")

	return True


def main() -> int:
	if not PHPSTAN.exists():
		print(f"PHPStan is not installed: {PHPSTAN}")

		return 1

	print(f"Verification of the fixes of the community folder in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")

		return 1

	print(f"All {len(FIXES)} fixes of the community folder are guarded.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
