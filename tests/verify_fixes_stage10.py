#!/usr/bin/env python3

"""
Verification of the fixes of the stage 10 of the plan of the tests.

The script takes every fix of the stage one after the other, undoes it in
the working tree, runs the test that guards it and expects the test to fail.
A fix whose test still passes guards nothing.

The files of the working tree are restored in every case, also when the
test fails in an unexpected way.

Usage:

	python3 tests/verify_fixes_stage10.py
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the purge collects its notices in a list',
		'file': 'src/handler/page/purge.php',
		'fixed': "\t// The list of the notices of the purge: the page may have no comment,\n"
				"\t// no file and no revision, and the cache of the page may be empty.\n"
				"\t$message = [];\n\n",
		'broken': '',
		'test': 'HandlerEditTest::test_purge_handler_of_a_page_without_comments_and_files_has_no_notice',
	},
	{
		'name': 'the helpers of the rename are declared only once per process',
		'file': 'src/handler/page/rename.php',
		'pairs': [
			(
				"if (!function_exists('recursive_move'))\n"
				"{\n"
				"\t/**\n"
				"\t * The move of the pages of a cluster.\n"
				"\t *\n"
				"\t * @param Wacko\t$engine\tThe engine of the wiki.\n"
				"\t * @param string|null\t$root\t\tThe name of the cluster.\n"
				"\t * @param string\t\t$new_root\tThe new name of the cluster.\n"
				"\t * @param mixed\t\t$log\t\tThe log of the rename.\n"
				"\t */\n"
				"\tfunction recursive_move(Wacko &$engine, ?string $root, string $new_root, mixed $log): void\n"
				"\t{\n",
				"\t/**\n"
				"\t * The move of the pages of a cluster.\n"
				"\t *\n"
				"\t * @param Wacko\t$engine\tThe engine of the wiki.\n"
				"\t * @param string|null\t$root\t\tThe name of the cluster.\n"
				"\t * @param string\t\t$new_root\tThe new name of the cluster.\n"
				"\t * @param mixed\t\t$log\t\tThe log of the rename.\n"
				"\t */\n"
				"\tfunction recursive_move(Wacko &$engine, ?string $root, string $new_root, mixed $log): void\n"
				"\t{\n",
			),
			(
				"\t\t\tmove($engine, $page, $new_tag, $log);\n"
				"\t\t}\n"
				"\t}\n"
				"}\n"
				"\n"
				"if (!function_exists('move'))\n"
				"{\n"
				"\t/**\n"
				"\t * The move of a page.\n"
				"\t *\n"
				"\t * @param Wacko\t\t\t\t\t$engine\tThe engine of the wiki.\n"
				"\t * @param array<string, mixed>\t$old_page\tThe row of the page that is moved.\n"
				"\t * @param string\t\t\t\t\t$new_tag\tThe new name of the page.\n"
				"\t * @param mixed\t\t\t\t\t$log\t\tThe log of the rename.\n"
				"\t */\n"
				"\tfunction move(Wacko &$engine, array $old_page, string $new_tag, mixed $log): void\n"
				"\t{\n",
				"\t\t\tmove($engine, $page, $new_tag, $log);\n"
				"\t\t}\n"
				"\t}\n"
				"\n"
				"\t/**\n"
				"\t * The move of a page.\n"
				"\t *\n"
				"\t * @param Wacko\t\t\t\t\t$engine\tThe engine of the wiki.\n"
				"\t * @param array<string, mixed>\t$old_page\tThe row of the page that is moved.\n"
				"\t * @param string\t\t\t\t\t$new_tag\tThe new name of the page.\n"
				"\t * @param mixed\t\t\t\t\t$log\t\tThe log of the rename.\n"
				"\t */\n"
				"\tfunction move(Wacko &$engine, array $old_page, string $new_tag, mixed $log): void\n"
				"\t{\n",
			),
			(
				"\t\t\t\t\t($need_redirect? $engine->_t('LogRenamedPage2', SYSTEM_LANG) : ''));\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t}\n"
				"\t}\n"
				"}\n",
				"\t\t\t\t\t($need_redirect? $engine->_t('LogRenamedPage2', SYSTEM_LANG) : ''));\n"
				"\t\t\t\t}\n"
				"\t\t\t}\n"
				"\t\t}\n"
				"\t}\n",
			),
		],
		'test': 'HandlerEditTest::test_rename_handler_runs_twice_in_same_process',
	},
	{
		'name': 'the toolbar of the editor is a JSON text',
		'file': 'src/handler/page/edit.php',
		'fixed': "\t// The editor of the browser reads the list of the buttons of the\n"
				"\t// toolbar as JSON: the default of the toolbar is a list, the toolbar of\n"
				"\t// the user and the toolbar of the wiki are already a JSON text.\n"
				"\t$toolbar = is_string($toolbar) ? $toolbar : json_encode($toolbar);\n\n",
		'broken': '',
		'test': 'HandlerEditTest::test_editor_holds_default_toolbar_as_a_json_text',
	},
	{
		'name': 'the toolbar of the comment is a JSON text',
		'file': 'src/handler/page/_comments.php',
		'fixed': "\t\t\t// The editor of the browser reads the list of the buttons of the\n"
				"\t\t\t// toolbar as JSON: the default of the toolbar is a list, the\n"
				"\t\t\t// toolbar of the user and the toolbar of the wiki are already a\n"
				"\t\t\t// JSON text.\n"
				"\t\t\t$toolbar = is_string($toolbar) ? $toolbar : json_encode($toolbar);\n\n",
		'broken': '',
		'test': 'HandlerCommentTest::test_panel_of_comments_holds_default_toolbar_as_a_json_text',
	},
	{
		'name': 'the panel of the files is a part of every page',
		'file': 'src/handler/page/show.php',
		'fixed': "\t\t\tinclude Ut::file_path(HANDLER_DIR, 'page/_files.php');\n",
		'broken': "\t\t\trequire_once Ut::file_path(HANDLER_DIR, 'page/_files.php');\n",
		'test': 'HandlerFileTest::test_panel_of_files_is_shown_on_every_page',
	},
	{
		'name': 'the panel of the comments is a part of every page',
		'file': 'src/handler/page/show.php',
		'fixed': "\t\t\tinclude Ut::file_path(HANDLER_DIR, 'page/_comments.php');\n",
		'broken': "\t\t\trequire_once Ut::file_path(HANDLER_DIR, 'page/_comments.php');\n",
		'test': 'HandlerCommentTest::test_panel_of_comments_is_shown_on_every_page',
	},
	{
		'name': 'the name of the file closes its headline only once',
		'file': 'src/handler/page/filemeta.php',
		'fixed': "$tpl->link\t\t= $this->link($file_tag, '', Ut::shorten_string($file['file_name']));\n",
		'broken': "$tpl->link\t\t= $this->link($file_tag, '', Ut::shorten_string($file['file_name'])) . '</h4>';\n",
		'test': 'HandlerFileTest::test_file_meta_handler_shows_form_of_properties',
	},
	{
		'name': 'the upload asks for the type of the answer only when it is there',
		'file': 'src/handler/page/upload.php',
		'fixed': "isset($_POST['upload']) && !empty($_SERVER['HTTP_ACCEPT'])",
		'broken': "isset($_POST['upload']) && $_SERVER['HTTP_ACCEPT']",
		'test': 'HandlerFileTest::test_upload_handler_of_a_form_without_a_file_says_so',
	},
	{
		'name': 'the comments of the page follow the page',
		'file': 'src/handler/page/permissions.php',
		'pairs': [
			(
				"\t\t// Change permissions for all comments on this page\n"
				"\t\t// TODO: need to rethink/redo\n"
				"\t\t//\n"
				"\t\t// The comments of the page follow the page: the rights of a comment\n"
				"\t\t// are a copy of the rights of the page at the time the comment was\n"
				"\t\t// written. Every comment of the page gets the new right to read,\n"
				"\t\t// also the comments that other users have written.\n"
				"\t\t$comments = $this->db->load_all(\n"
				"\t\t\t'SELECT page_id ' .\n"
				"\t\t\t'FROM ' . $prefix . 'page ' .\n"
				"\t\t\t'WHERE comment_on_id = ' . (int) $page_id);\n",
				"\t\t// Change permissions for all comments on this page\n"
				"\t\t// TODO: need to rethink/redo\n"
				"\t\t$comments = $this->db->load_all(\n"
				"\t\t\t'SELECT page_id ' .\n"
				"\t\t\t'FROM ' . $prefix . 'page ' .\n"
				"\t\t\t'WHERE comment_on_id = ' . (int) $page_id . ' ' .\n"
				"\t\t\t\t'AND owner_id = ' . (int) $user_id); // STS ?? for admin too?\n",
			),
			(
				"\t$update_page_acls = function ($page) use (&$new_owner, $prefix, $upload_allowed)\n",
				"\t$update_page_acls = function ($page) use (&$new_owner, $prefix, $upload_allowed, $user_id)\n",
			),
		],
		'test': 'HandlerEditTest::test_permissions_handler_changes_rights_of_comments_of_other_users',
	},
	{
		'name': 'the counter of the comments of the new page is set when a comment is turned into a page',
		'file': 'src/handler/page/moderate.php',
		'fixed': "\t// The comments that were moved to the new page belong to it now, the\n"
				"\t// comments that the old page has lost are gone: the core counts the\n"
				"\t// comments of both pages again.\n"
				"\t$this->update_comments_count($new_page_id, 0, true);\n"
				"\t$this->update_comments_count((int) $page['comment_on_id'], 0, true);\n\n",
		'broken': '',
		'test': 'HandlerModerateTest::test_counter_of_comments_of_new_page_is_set',
	},
	{
		'name': 'the handler of the difference does not show a version that has been removed',
		'file': 'src/handler/page/diff.php',
		'fixed': "\t\t// The core knows which versions of a page may be shown: a version\n"
				"\t\t// that has been removed is hidden from everybody but the\n"
				"\t\t// administrators. The core also knows that the version belongs to\n"
				"\t\t// the page of the request.\n"
				"\t\treturn $this->load_page(\n"
				"\t\t\t'', $page_id, $revision_id, LOAD_NOCACHE, LOAD_ALL, $this->is_admin()\n"
				"\t\t);\n",
		'broken': "\t\treturn $this->db->load_single(\n"
				"\t\t\t'SELECT r.page_id, r.version_id, r.revision_id, r.modified, r.body, r.edit_note, r.minor_edit, r.page_size, r.page_lang, u.user_name ' .\n"
				"\t\t\t'FROM ' . $this->prefix . 'revision r ' .\n"
				"\t\t\t\t'LEFT JOIN ' . $this->prefix . 'user u ON (r.user_id = u.user_id) ' .\n"
				"\t\t\t'WHERE r.revision_id = ' . (int) $revision_id . ' ' .\n"
				"\t\t\t'LIMIT 1');\n",
		'test': 'HandlerHistoryTest::test_diff_handler_does_not_show_a_version_that_has_been_removed',
	},
	{
		'name': "the editor shows the name of the language of the page",
		'file': "src/handler/page/edit.php",
		'fixed': "\t\t$tpl->l_language\t= $this->language_name($this->page_lang);\n",
		'broken': "\t\t$languages\t\t\t= $this->_t_set('LanguageArray');\n\n\t\t$tpl->l_language\t= $languages[$this->page_lang];\n",
		'test': "HandlerEditTest::test_edit_handler_shows_name_of_language_of_page",
	},
	{
		'name': "the rename shows the name of the language of the page",
		'file': "src/handler/page/rename.php",
		'fixed': "\t\t\t\t$tpl->l_language\t= $this->language_name($this->page_lang);\n",
		'broken': "\t\t\t\t$languages\t\t\t= $this->_t_set('LanguageArray');\n\n\t\t\t\t$tpl->l_language\t= $languages[$this->page_lang];\n",
		'test': "HandlerEditTest::test_rename_handler_shows_name_of_language_of_page",
	},
	{
		'name': "the categories show the name of the language of the page",
		'file': "src/handler/page/categories.php",
		'fixed': "\t\t$tpl->l_language\t= $this->language_name($this->page_lang);\n",
		'broken': "\t\t$languages\t\t\t= $this->_t_set('LanguageArray');\n\n\t\t$tpl->l_language\t= $languages[$this->page_lang];\n",
		'test': "HandlerMiscTest::test_categories_handler_shows_name_of_language_of_page",
	},
	{
		'name': "the properties show the name of every language",
		'file': "src/handler/page/properties.php",
		'pairs': [
			(
				"\t\tforeach ($langs as $lang)\n\t\t{\n\t\t\t$tpl->o_lang\t= $lang;\n\t\t\t$tpl->o_name\t= $this->language_name($lang);\n",
				"\t\t$languages = $this->_t_set('LanguageArray');\n\n\t\tforeach ($langs as $lang)\n\t\t{\n\t\t\t$tpl->o_lang\t= $lang;\n\t\t\t$tpl->o_name\t= $languages[$lang];\n",
			),
		],
		'test': "HandlerEditTest::test_properties_handler_shows_name_of_every_language",
	},
	{
		'name': "the form of a new page refuses a name that is too long",
		'file': "src/handler/page/new.php",
		'fixed': "\t// the name of the page is too long\n\telse if ($error = $this->check_page_tag_length($prefix . $new_tag))\n\t{\n\t\t$this->set_message($error, 'error');\n\t}\n",
		'broken': "",
		'test': "HandlerEditTest::test_new_handler_refuses_a_name_that_is_too_long",
	},
	{
		'name': "the form of a new page warns about a name that is long",
		'file': "src/handler/page/new.php",
		'fixed': "\t\t\t// The name of the page is long: the page is created, the\n\t\t\t// visitor gets a warning about the name and about the\n\t\t\t// address of the page.\n\t\t\tif ($warning = $this->check_page_tag_length_warning($prefix . $new_tag))\n\t\t\t{\n\t\t\t\t$this->set_message($warning, 'note');\n\t\t\t}\n\n",
		'broken': "",
		'test': "HandlerEditTest::test_new_handler_warns_about_a_name_that_is_long",
	},
	{
		'name': "the rename refuses a name of a sub-page that is too long",
		'file': "src/handler/page/rename.php",
		'fixed': "\t\t\telse if ($error = $engine->check_page_tag_length($new_tag))\n\t\t\t{\n\t\t\t\t// The name of the page is too long: the page keeps its\n\t\t\t\t// name.\n\t\t\t\t$log->log_n_l_message = $error;\n\t\t\t}\n",
		'broken': "",
		'test': "HandlerEditTest::test_rename_handler_refuses_name_of_a_sub_page_that_is_too_long",
	},
	{
		'name': "the rename warns about a name that is long",
		'file': "src/handler/page/rename.php",
		'fixed': "\t\t\t// The name of the page is long: the page is renamed, the\n\t\t\t// visitor gets a warning about the name and about the address\n\t\t\t// of the page.\n\t\t\tif ($warning = $this->check_page_tag_length_warning($new_tag))\n\t\t\t{\n\t\t\t\t$this->set_message($warning, 'note');\n\t\t\t}\n\n",
		'broken': "",
		'test': "HandlerEditTest::test_rename_handler_warns_about_a_name_that_is_long",
	},
	{
		'name': "the clone of a page warns about a name that is long",
		'file': "src/handler/page/clone.php",
		'fixed': "\t// The name of the page is long: the page is cloned, the visitor gets\n\t// a warning about the name and about the address of the page.\n\tif ($warning = $this->check_page_tag_length_warning($to))\n\t{\n\t\t$this->set_message($warning, 'note');\n\t}\n",
		'broken': "",
		'test': "HandlerEditTest::test_clone_handler_warns_about_a_name_that_is_long",
	},
]


def run_test(test: str) -> int:
	"""Run a single test and return the exit code of PHPUnit."""
	result = subprocess.run(
		[str(PHPUNIT), '--filter', test],
		cwd=ROOT,
		stdout=subprocess.PIPE,
		stderr=subprocess.STDOUT,
		text=True,
	)

	return result.returncode


def replacements(fix: dict) -> list:
	"""The pairs of texts that undo the fix."""
	if 'pairs' in fix:
		return fix['pairs']

	return [(fix['fixed'], fix['broken'])]


def undo(original: str, fix: dict) -> str:
	"""Undo the fix in the text of the file."""
	for fixed, broken in replacements(fix):
		original = original.replace(fixed, broken, 1)

	return original


def verify(fix: dict) -> bool:
	"""Undo a fix, run its test and restore the file."""
	path = ROOT / fix['file']
	original = path.read_text(encoding='utf-8')

	for fixed, _ in replacements(fix):
		if fixed not in original:
			print(f"  SKIP  {fix['name']}: the fix is not in {fix['file']}")

			return False

	path.write_text(undo(original, fix), encoding='utf-8')

	try:
		code = run_test(fix['test'])
	finally:
		path.write_text(original, encoding='utf-8')

	if code == 0:
		print(f"  FAIL  {fix['name']}: {fix['test']} passes without the fix")

		return False

	print(f"  ok    {fix['name']}: {fix['test']} fails without the fix")

	return True


def main() -> int:
	if not PHPUNIT.exists():
		print(f"PHPUnit is not installed: {PHPUNIT}")

		return 1

	print(f"Verification of the fixes of the stage 10 in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded by their test.")

		return 1

	print(f"All {len(FIXES)} fixes of the stage 10 are guarded by their test.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
