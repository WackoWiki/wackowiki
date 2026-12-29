#!/usr/bin/env python3

"""
Verification of the fixes of the stage 9 of the plan of the tests.

The script takes every fix of the stage one after the other, undoes it in
the working tree, runs the test that guards it and expects the test to fail.
A fix whose test still passes guards nothing.

The files of the working tree are restored in every case, also when the
test fails in an unexpected way.

Usage:

	python3 tests/verify_fixes_stage9.py
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the license of a page has an id of its own',
		'file': 'src/action/license.php',
		'fixed': "$license\t??= '';\n"
				"// The id of the license is null when the visitor does not name one: the\n"
				"// check below asks for the license of the page with isset().\n"
				"$license_id\t??= null;\n",
		'broken': "$license\t??= '';\n",
		'test': 'ActionMiscTest::test_license_without_a_license_says_nothing',
	},
	{
		'name': 'the license of the wiki is shown when the visitor names none',
		'file': 'src/action/license.php',
		'fixed': "$license_id\t??= null;\n",
		'broken': "$license_id\t??= '';\n",
		'test': 'ActionMiscTest::test_license_of_wiki_is_shown',
	},
	{
		'name': 'the navigation collects the pages that it asks for',
		'file': 'src/action/navigation.php',
		'fixed': "$pages\t= [$_prev, $_main, $_next];\n$q_spages\t= [];\n",
		'broken': "$pages\t= [$_prev, $_main, $_next];\n",
		'test': 'ActionMiscTest::test_navigation_shows_way_to_root',
	},
	{
		'name': 'the navigation collects the ids of the pages that it shows',
		'file': 'src/action/navigation.php',
		'fixed': "$__prev\t= null;\n$page_ids\t= [];\n",
		'broken': "$__prev\t= null;\n",
		'test': 'ActionMiscTest::test_navigation_shows_way_to_root',
	},
	{
		'name': 'the list of the groups starts empty',
		'file': 'src/action/usergroups.php',
		'fixed': "\t$ug = [];\n\t$ug_ids = [];\n",
		'broken': "\t$ug_ids = [];\n",
		'test': 'ActionUserPagesTest::test_groups_without_members_are_not_listed',
	},
	{
		'name': 'the membership of a group is checked with the ids of its members',
		'file': 'src/action/usergroups.php',
		'fixed': "\t\tif ($this->is_admin() || in_array((int) $user['user_id'], $ug_ids[$group_name]))\n",
		'broken': "\t\t\tif ($this->is_admin() || in_array($user['user_id'], $group_members))\n",
		'test': 'ActionUserPagesTest::test_groups_of_users_are_listed',
	},
	{
		'name': 'the bookmarks of a visitor have no owner',
		'file': 'src/action/menu.php',
		'fixed': "$_user_id\t= (int) ($user['user_id'] ?? 0);\n",
		'broken': "$_user_id\t= $user['user_id'];\n",
		'test': 'ActionUserPagesTest::test_bookmarks_of_visitor_are_empty',
	},
	{
		'name': 'the authors of a page are read with the year of the driver',
		'file': 'src/action/authors.php',
		'fixed': "\t\t'SELECT u.user_name AS name, ' . $this->db->year('r.modified') . ' AS year ' .\n"
				"\t\t'FROM ' . $prefix . 'revision r ' .\n"
				"\t\t\t'INNER JOIN ' . $prefix . 'user u ON (r.user_id = u.user_id) ' .\n"
				"\t\t'WHERE r.tag = ' . $this->db->q($this->tag) . ' ' .\n"
				"\t\t\t($cluster\n"
				"\t\t\t\t? 'OR r.tag LIKE ' . $this->db->q($this->tag . '/%') . ' '\n"
				"\t\t\t\t: '') .\n"
				"\t\t'GROUP BY u.user_name, year ' .\n"
				"\t\t'UNION ' .\n"
				"\t\t'SELECT u.user_name AS name, ' . $this->db->year('p.modified') . ' AS year ' .\n"
				"\t\t'FROM ' . $prefix . 'page p ' .\n"
				"\t\t\t'LEFT JOIN ' . $prefix . 'user u ON (p.user_id = u.user_id) ' .\n"
				"\t\t'WHERE p.tag = ' . $this->db->q($this->tag) . ' ' .\n"
				"\t\t\t($cluster\n"
				"\t\t\t\t? 'OR p.tag LIKE ' . $this->db->q($this->tag . '/%') . ' '\n"
				"\t\t\t\t: '') .\n"
				"\t\t'GROUP BY u.user_name, year ' .\n"
				"\t\t'ORDER BY name ASC, year ASC', true))\n",
		'broken': "\t\t'(SELECT u.user_name AS name, YEAR(r.modified) AS year ' .\n"
				"\t\t'FROM ' . $prefix . 'revision r ' .\n"
				"\t\t\t'INNER JOIN ' . $prefix . 'user u ON (r.user_id = u.user_id) ' .\n"
				"\t\t'WHERE r.tag = ' . $this->db->q($this->tag) . ' ' .\n"
				"\t\t\t($cluster\n"
				"\t\t\t\t? 'OR r.tag LIKE ' . $this->db->q($this->tag . '/%') . ' '\n"
				"\t\t\t\t: '') .\n"
				"\t\t'GROUP BY u.user_name, year ) ' .\n"
				"\t\t'UNION ' .\n"
				"\t\t'(SELECT u.user_name AS name, YEAR(p.modified) AS year ' .\n"
				"\t\t'FROM ' . $prefix . 'page p ' .\n"
				"\t\t\t'LEFT JOIN ' . $prefix . 'user u ON (p.user_id = u.user_id) ' .\n"
				"\t\t'WHERE p.tag = ' . $this->db->q($this->tag) . ' ' .\n"
				"\t\t\t($cluster\n"
				"\t\t\t\t? 'OR p.tag LIKE ' . $this->db->q($this->tag . '/%') . ' '\n"
				"\t\t\t\t: '') .\n"
				"\t\t'GROUP BY u.user_name, year ) ' .\n"
				"\t\t'ORDER BY name ASC, year ASC', true))\n",
		'test': 'ActionLinksTest::test_authors_of_page_are_listed',
	},
	{
		'name': 'the data layer knows the year of a column',
		'file': 'src/class/dbal.php',
		'fixed': "\t/**\n"
				"\t * The year of a date of the database.\n"
				"\t *\n"
				"\t * The drivers of the wiki name the function of the year differently:\n"
				"\t * MySQL has YEAR(), SQLite has strftime(). The expression is the same\n"
				"\t * for both: the number of the year of the date of the column.\n"
				"\t *\n"
				"\t * @param string $column The column with the date.\n"
				"\t */\n"
				"\tfunction year(string $column): string\n"
				"\t{\n"
				"\t\treturn $this->is_sqlite\n"
				"\t\t\t? \"CAST(strftime('%Y', \" . $column . \") AS INTEGER)\"\n"
				"\t\t\t: 'YEAR(' . $column . ')';\n"
				"\t}\n\n",
		'broken': '',
		'test': 'DbalTest::test_year_of_a_column_depends_on_driver',
	},
	{
		'name': 'the calendar marks the day in the month that it shows',
		'file': 'src/action/calendar.php',
		'fixed': "\t// set highlight context. The day \"today\" belongs to the month of the\n"
				"\t// calendar of the visitor, a day that the visitor names belongs to\n"
				"\t// the month that the calendar shows.\n"
				"\t$_days = ($highlight == 'today' && ($month != $current_month || $year != $current_year))\n"
				"\t\t\t\t? []\n"
				"\t\t\t\t: $days;\n",
		'broken': "\t// set highlight context\n"
				"\t$_days = ($month == $current_month\n"
				"\t\t\t? ($highlight == 'today'\n"
				"\t\t\t\t? ($year == $current_year\n"
				"\t\t\t\t\t? $days\n"
				"\t\t\t\t\t: [])\n"
				"\t\t\t\t: $days)\n"
				"\t\t\t: []);\n",
		'test': 'ActionCalendarTest::test_calendar_marks_day_that_is_highlighted',
	},
	{
		'name': 'the cache of the feed keeps an absolute directory',
		'file': 'src/action/feed.php',
		'fixed': "\t$feed->set_cache_location(Ut::file_path(CACHE_FEED_DIR));\n",
		'broken': "\t$feed->set_cache_location('./' . CACHE_FEED_DIR);\n",
		'test': 'ActionFeedTest::test_feed_keeps_directory_of_cache',
	},
	{
		'name': 'the login asks for the captcha only when the wiki wants one',
		'file': 'src/action/login.php',
		'fixed': "\t\tif (($this->sess->login_captcha ?? 0) && !$this->validate_captcha())\n",
		'broken': "\t\tif ($this->sess->login_captcha && !$this->validate_captcha())\n",
		'test': 'ActionAccountTest::test_login_refuses_wrong_password',
	},
	{
		'name': 'the random page chooses a page when there is only one',
		'file': 'src/action/randompage.php',
		'fixed': "if ($count['n'] > 0)\n",
		'broken': "if ($count['n'] > 1)\n",
		'test': 'ActionAccountTest::test_random_page_sends_visitor_to_page',
	},
	{
		'name': 'the tab of JavaScript has its own radio for the place of the file',
		'file': 'src/action/template/upload.tpl',
		# The two tabs of the form have a radio of their own for the place of
		# the file: the radio of the classic tab is the last one of the form,
		# the radio of the tab of JavaScript would not be selected at all.
		'fixed': '<input type="radio" name="upload_to_ajax" id="upload_global_ajax" value="global">',
		'broken': '<input type="radio" name="upload_to" id="upload_global_ajax" value="global">',
		'test': 'HandlerFileTest::test_upload_handler_shows_place_of_file_in_tab_of_java_script',
	},
	{
		'name': 'the tab of JavaScript has its own option to overwrite a file',
		'file': 'src/action/template/upload.tpl',
		# The visitor may not overwrite a file with the tab of JavaScript: the
		# option to overwrite was in the classic tab only.
		'fixed': '<label class="radio-line"><input type="checkbox" name="file_overwrite" id="upload_overwrite_ajax" value="1">',
		'broken': '<label class="radio-line"><input type="checkbox" name="file_overwrite_none" id="upload_overwrite_ajax" value="1">',
		'test': 'HandlerFileTest::test_upload_handler_offers_overwrite_option_in_tab_of_java_script',
	},
	{
		'name': 'the script of the browser reads the place of the file from the tab of JavaScript',
		'file': 'src/js/components/upload.js',
		# The script uploads the file into the place that the visitor has
		# chosen in the tab that he looks at.
		'fixed': "        const uploadTo = tabAjax.querySelector('input[name=\"upload_to_ajax\"]:checked')\n"
			"          || form.querySelector('input[name=\"upload_to_ajax\"]:checked');\n",
		'broken': "        const uploadTo = form.querySelector('input[name=\"upload_to\"]:checked');\n",
		'test': 'HandlerFileTest::test_script_of_browser_reads_options_of_tab_of_java_script',
	},
	{
		'name': 'the script of the browser reads the option to overwrite from the tab of JavaScript',
		'file': 'src/js/components/upload.js',
		# The option to overwrite belongs to the tab that the visitor sees: the
		# classic tab has an option of its own.
		'fixed': "        const overwrite = tabAjax.querySelector('input[name=\"file_overwrite\"]')\n"
			"          || form.querySelector('input[name=\"file_overwrite\"]');\n",
		'broken': "        const overwrite = form.querySelector('input[name=\"file_overwrite\"]');\n",
		'test': 'HandlerFileTest::test_script_of_browser_reads_options_of_tab_of_java_script',
	},
	{
		'name': "the registration shows the name of every language",
		'file': "src/action/registration.php",
		'fixed': "\t\t\t$tpl->multi_l_name\t\t= $this->language_name($lang);\n",
		'broken': "\t\t\t$tpl->multi_l_name\t\t= $languages[$lang];\n",
		'test': "ActionAccountTest::test_registration_form_shows_name_of_every_language",
	},
	{
		'name': "the files show the name of every language",
		'file': "src/action/files.php",
		'fixed': "\t\t\t\t\t$tpl->lang_o_name\t= $this->language_name($_lang);\n",
		'broken': "\t\t\t\t\t$tpl->lang_o_name\t= $languages[$_lang];\n",
		'test': "ActionFilesTest::test_files_of_page_show_name_of_every_language",
	},
	{
		'name': "the search shows the name of every language",
		'file': "src/action/search.php",
		'fixed': "\t\t\t\t$tpl->options_l_o_lang\t= $this->language_name($iso);\n",
		'broken': "\t\t\t\t$tpl->options_l_o_lang\t= $languages[$iso];\n",
		'test': "ActionSearchTest::test_search_form_shows_name_of_every_language",
	},
	{
		'name': "the replacement of a text shows the name of every language",
		'file': "src/action/admin_replace.php",
		'fixed': "\t\t\t\t$tpl->l_o_lang\t= $this->language_name($iso);\n",
		'broken': "\t\t\t\t$tpl->l_o_lang\t= $languages[$iso];\n",
		'test': "ActionAdminTest::test_replacement_of_a_text_shows_name_of_every_language",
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


def verify(fix: dict) -> bool:
	"""Undo a fix, run its test and restore the file."""
	path = ROOT / fix['file']
	original = path.read_text(encoding='utf-8')

	if fix['fixed'] not in original:
		print(f"  SKIP  {fix['name']}: the fix is not in {fix['file']}")

		return False

	path.write_text(original.replace(fix['fixed'], fix['broken'], 1), encoding='utf-8')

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

	print(f"Verification of the fixes of the stage 9 in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded by their test.")

		return 1

	print(f"All {len(FIXES)} fixes of the stage 9 are guarded by their test.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
