#!/usr/bin/env python3

"""
Verification of the fixes of the stage 11 of the plan of the tests.

The script takes every fix of the stage one after the other, undoes it in
the working tree, runs the test that guards it and expects the test to fail.
A fix whose test still passes guards nothing.

The files of the working tree are restored in every case, also when the
test fails in an unexpected way.

Usage:

	python3 tests/verify_fixes_stage11.py
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the helper of the panel has the name of the panel',
		'file': 'src/admin/common/database.php',
		'fixed': "function admin_output_image(Wacko $engine, bool $ok): string\n",
		'broken': "function output_image(Wacko $engine, bool $ok): string\n",
		'test': 'AdminDatabaseTest::test_helper_of_panel_has_name_of_panel',
	},
	{
		'name': 'the list of the users counts the accounts of the wiki only',
		'file': 'src/admin/module/user_users.php',
		'fixed': "\t\t\t. ($where !== '' ? $where . 'AND ' : 'WHERE ')\n"
				"\t\t\t. 'u.account_type = ' . self::ACCOUNT_TYPE_USER . ' '\n"
				"\t\t);\n",
		'broken': "\t\t\t. ($where !== '' ? $where . 'AND ' : 'WHERE ')\n"
				 "\t\t);\n",
		'test': 'AdminUserTest::test_number_of_pages_of_list_agrees_with_number_of_users',
	},
	{
		'name': 'the filters of the list of the users are combined with AND',
		'file': 'src/admin/module/user_users.php',
		'fixed': "\t\t$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) . ' ' : '';\n",
		'broken': "\t\t$where = $conditions ? 'WHERE ' . implode(' OR ', $conditions) . ' ' : '';\n",
		'test': 'AdminUserTest::test_filters_of_list_are_combined',
	},
	{
		'name': 'the list of the users is sorted by the name of the user',
		'file': 'src/admin/module/user_users.php',
		'fixed': "\t\t'user_asc'             => 'u.user_name ASC',\n"
				"\t\t'user_desc'            => 'u.user_name DESC',\n",
		'broken': "\t\t'user_asc'             => 'u.user_name DESC',\n"
				 "\t\t'user_desc'            => 'u.user_name ASC',\n",
		'test': 'AdminUserTest::test_users_are_sorted_by_their_name',
	},
	{
		'name': 'the list of the groups has its condition',
		'file': 'src/admin/module/user_groups.php',
		'fixed': "\t// The condition of the list of the groups: the list shows every group\n"
				"\t// until the administrator asks for the groups of a moderator.\n"
				"\t$where			= '';\n\n",
		'broken': "",
		'test': 'AdminUserTest::test_module_lists_groups_of_wiki',
	},
	{
		'name': 'the form of the group names the group of the change',
		'file': 'src/admin/module/user_groups.php',
		'fixed': "\t$change_id		= (int) ($_POST['change_id'] ?? $_POST['group_id'] ?? 0);\n",
		'broken': "\t$change_id		= (int) ($_POST['group_id'] ?? 0);\n",
		'test': 'AdminUserTest::test_group_of_list_is_edited',
	},
	{
		'name': 'the form of the filter of the log is a form of the query',
		'file': 'src/admin/module/system_log.php',
		'fixed': "\techo $engine->form_open('logfilter', [\n"
				"\t\t'form_method'	=> 'get',\n"
				"\t\t'form_more'		=> 'id=\"log-filter-form\" class=\"syslog-filter\"',\n",
		'broken': "\techo $engine->form_open('logfilter', ['method' => 'get', 'id' => 'log-filter-form', 'class' => 'syslog-filter']);\n",
		'test': 'AdminSystemTest::test_form_of_filter_is_a_form_of_query',
	},
	{
		'name': 'the size of the attachments is a number before it is multiplied',
		'file': 'src/admin/module/config_upload.php',
		'fixed': "$config['upload_max_size']			= (int) ((float) $_POST['upload_max_size']",
		'broken': "$config['upload_max_size']			= (int) ($_POST['upload_max_size']",
		'test': 'AdminConfigTest::test_size_of_attachments_is_saved_when_administrator_clears_field',
	},
	{
		'name': 'the description of the search belongs to the wiki as long as the search is on',
		'file': 'src/admin/module/config_syndication.php',
		'fixed': "if ($config['opensearch'] && $engine->db->source_handler)\n",
		'broken': "if ($engine->db->opensearch == 0 && $config['source_handler'])\n",
		'test': 'AdminConfigTest::test_description_of_search_is_written_when_it_is_switched_on',
	},
	{
		'name': 'the approval of a missing account does not end the request',
		'file': 'src/admin/module/user_approve.php',
		'fixed': "\t\tif (!$user)\n"
				"\t\t{\n"
				"\t\t\t$engine->show_message($engine->_t('NoMatchingUser'), 'error');\n"
				"\t\t}\n"
				"\t\telse if ($_GET['approve'] == 1)\n",
		'broken': "\t\tif ($_GET['approve'] == 1)\n",
		'test': 'AdminUserTest::test_a_missing_account_is_not_approved',
	},
	{
		'name': 'the accounts that the administrator has chosen are approved',
		'file': 'src/admin/module/user_approve.php',
		'fixed': "\telse if (isset($_POST['approve']))\n",
		'broken': "\telse if (isset($_POST['approve']) && ($user_id || $set))\n",
		'test': 'AdminUserTest::test_no_account_is_approved_without_a_selection',
	},
	{
		'name': 'the approval of the accounts really approves them',
		'file': 'src/admin/module/user_approve.php',
		'fixed': "\t\t\t\t\t\t$engine->approve_user($user, false);\n"
				"\t\t\t\t\t\t$engine->add_user_page($user['user_name'], $user['user_lang']);\n",
		'broken': "\t\t\t\t\t\t// the account is not approved\n",
		'test': 'AdminUserTest::test_selected_accounts_are_approved',
	},
	{
		'name': 'the repair of the database knows SQLite',
		'file': 'src/admin/module/db_repair.php',
		'fixed': "\tif ($engine->db->is_sqlite)\n",
		'broken': "\tif (false)\n",
		'test': 'AdminDatabaseTest::test_repair_of_database_checks_every_table',
	},
	{
		'name': 'the mail reaches the users that belong to no group',
		'file': 'src/admin/module/massemail.php',
		'fixed': "\t\t\t\t\t' . ($group_id\n",
		'broken': "\t\t\t\t\t'INNER JOIN ' . $prefix . 'usergroup_member gm\n"
					"\t\t\t\t\t\tON (u.user_id = gm.user_id)\n"
					"\t\t\t\t\t' . ($group_id\n",
		'test': 'AdminMaintenanceTest::test_mail_goes_to_a_user_that_belongs_to_no_group',
	},
	{
		'name': 'the placeholder of the list of the users is no recipient',
		'file': 'src/admin/module/massemail.php',
		'fixed': "\t\t\t\tif ($user_id > 0 && !in_array($user_id, $user_ids, true))\n",
		'broken': "\t\t\t\tif (true)\n",
		'test': 'AdminMaintenanceTest::test_placeholder_of_list_of_users_is_no_recipient',
	},
	{
		'name': 'the mail to nobody is told to the administrator',
		'file': 'src/admin/module/massemail.php',
		'fixed': "\t\t\t$engine->set_message($engine->_t('NoMatchingUser'), 'error');\n"
				"\t\t\t$engine->http->redirect($engine->href());\n",
		'broken': "\t\t\t// nothing to say to the administrator\n",
		'test': 'AdminMaintenanceTest::test_mail_goes_to_nobody_when_recipients_are_unknown',
	},
	{
		'name': 'the switch of the bad behaviour has no parameter in the tag of its form',
		'file': 'src/admin/module/tool_badbehaviour.php',
		'fixed': "\t\techo $engine->form_open('bb_options_enable', [\n"
				"\t\t\t'href_param' => ['setting' => 'bb_options_enable', 'mode' => 'tool_badbehaviour'],\n"
				"\t\t]);\n"
				"\t\techo '<input type=\"hidden\" name=\"setting\" value=\"bb_options_enable\">';\n"
				"\t\techo '<input type=\"hidden\" name=\"mode\" value=\"tool_badbehaviour\">';\n",
		'broken': "\t\techo $engine->form_open('bb_options_enable', [\n"
					"\t\t\t'form_more' => 'setting=bb_options_enable',\n"
					"\t\t]);\n",
		'test': 'AdminBadBehaviourTest::test_form_of_switch_has_no_parameter_in_its_tag',
	},
	{
		'name': 'the purge of the log of the bad behaviour knows SQLite',
		'file': 'src/admin/module/tool_badbehaviour.php',
		'fixed': "\t\t\t$sql = ($engine->db->is_sqlite ? 'DELETE FROM ' : 'TRUNCATE ') . $engine->prefix . 'bad_behaviour';\n",
		'broken': "\t\t\t$sql = 'TRUNCATE ' . $engine->prefix . 'bad_behaviour';\n",
		'test': 'AdminBadBehaviourTest::test_log_of_bad_behaviour_is_purged',
	},
	{
		'name': 'the table of the log of the bad behaviour exists before it is read',
		'file': 'src/admin/module/tool_badbehaviour.php',
		'fixed': "\t\tbb_ensure_log_table($engine);\n\n"
				"\t\tif (isset($_GET['setting']) && $_GET['setting'] == 'bb_options')\t\tbb_options($engine);\n",
		'broken': "\t\tif (isset($_GET['setting']) && $_GET['setting'] == 'bb_options')\t\tbb_options($engine);\n",
		'test': 'AdminBadBehaviourTest::test_summary_of_bad_behaviour_works_without_a_log',
	},
	{
		'name': 'the whitelist of the bad behaviour is written into the file of the configuration',
		'file': 'src/admin/module/tool_badbehaviour.php',
		'fixed': "\t\tbb_write_whitelist($engine, $whitelists);\n",
		'broken': "\t\t// the whitelist is not written\n",
		'test': 'AdminBadBehaviourTest::test_addresses_are_written_into_whitelist',
	},
	{
		'name': 'the screen of the whitelist knows every list',
		'file': 'src/admin/module/tool_badbehaviour.php',
		'fixed': "\tforeach (['ip', 'url', 'useragent'] as $list)\n"
				"\t{\n"
				"\t\tif (!isset($whitelists[$list]) || !is_array($whitelists[$list]))\n"
				"\t\t{\n"
				"\t\t\t$whitelists[$list] = [];\n"
				"\t\t}\n"
				"\t}\n",
		'broken': "\tif (empty($whitelists))\n"
				  "\t{\n"
				  "\t\t$whitelists = ['ip' => [], 'url' => [], 'useragent' => []];\n"
				  "\t}\n",
		'test': 'AdminBadBehaviourTest::test_addresses_of_whitelist_are_shown_again',
	},
	{
		'name': 'the text of a status code of the library is the text of the code',
		'file': 'src/admin/module/tool_badbehaviour.php',
		'fixed': "\t\t\t? ($code->get_message() ?? '')\n",
		'broken': "\t\t\t? ($code->getMessage() ?? '')\n",
		'test': 'AdminBadBehaviourTest::test_every_status_code_of_library_has_an_explanation',
	},
	{
		'name': 'a status code of the library that the wiki knows no text for has the text of the library',
		'file': 'src/admin/module/tool_badbehaviour.php',
		'fixed': "\t\t$explanation = ($translated === '')\n",
		'broken': "\t\t$explanation = ($translated === $localized_key)\n",
		'test': 'AdminBadBehaviourTest::test_every_status_code_of_library_has_an_explanation',
	},
	{
		'name': 'the links of the pages are restored in batches',
		'file': 'src/admin/module/maint_resync.php',
		'fixed': "\t\t\t$limit							= (int) ($engine->sess->resync_limit ?? 30);\n",
		'broken': "\t\t\t$limit							= $engine->sess->resync_limit;\n",
		'test': 'AdminMaintenanceTest::test_links_of_pages_are_restored',
	},
	{
		'name': 'the site map of the wiki is written when the administrator asks for it',
		'file': 'src/admin/module/maint_resync.php',
		'fixed': "\t\t\t$xml = new Feed($engine);\n"
				"\t\t\t$xml->site_map();\n",
		'broken': "\t\t\t$engine->write_sitemap(true, false);\n",
		'test': 'AdminMaintenanceTest::test_site_map_of_wiki_is_created',
	},
	{
		'name': 'the links of the scheme of the backup hold every parameter once',
		'file': 'src/admin/module/db_backup.php',
		'pairs': [
			(
				"\t$args[$key] = (isset($scheme[$key]) && $scheme[$key] == 1) ? 0 : 1;\n"
				"\n"
				"\t$query = [];\n"
				"\n"
				"\tforeach ($args as $name => $value)\n"
				"\t{\n"
				"\t\t$query[] = $name . '=' . $value;\n"
				"\t}\n"
				"\n"
				"\treturn $engine->href('', '') . '&' . implode('&', $query);\n",
				"\treturn $engine->href('', '', $args);\n",
			),
			(
				"admin_backup_scheme_link($engine, $scheme, 'structure')",
				"$engine->href('', '') . $getstr . (isset($scheme['structure']) && $scheme['structure'] == 1 ? '&structure=0' : '&structure=1')",
			),
			(
				"admin_backup_scheme_link($engine, $scheme, 'data')",
				"$engine->href('', '') . $getstr . (isset($scheme['data']) && $scheme['data'] == 1 ? '&data=0' : '&data=1')",
			),
			(
				"admin_backup_scheme_link($engine, $scheme, 'files')",
				"$engine->href('', '') . $getstr . (isset($scheme['files']) && $scheme['files'] == 1 ? '&files=0' : '&files=1')",
			),
		],
		'test': 'AdminDatabaseTest::test_links_of_scheme_hold_every_parameter_once',
	},
	{
		'name': "the screen of the basic settings shows the name of every language",
		'file': "src/admin/module/config_basic.php",
		'pairs': [
			(
				"\t\t\t\t\t\t$langs\t\t= $engine->http->available_languages();\n",
				"\t\t\t\t\t\t$languages\t= $engine->_t_set('LanguageArray');\n\t\t\t\t\t\t$langs\t\t= $engine->http->available_languages();\n",
			),
			(
				">' . $engine->language_name($lang) . ' (' . $lang . ')</option>'",
				">' . $languages[$lang] . ' (' . $lang . ')</option>'",
			),
			(
				"\t\t\t\t\t$n = 1;\n",
				"\t\t\t\t\t$languages = $engine->_t_set('LanguageArray');\n\t\t\t\t\t$n = 1;\n",
			),
			(
				">' . $engine->language_name($lang) . ' (' . $lang . ')</label>'",
				">' . $languages[$lang] . ' (' . $lang . ')</label>'",
			),
		],
		'test': "AdminConfigTest::test_screen_of_basic_settings_shows_name_of_every_language",
	},
	{
		'name': "the details of a user show the name of every language",
		'file': "src/admin/module/user_users.php",
		'pairs': [
			(
				"\t\t$langs     = (array) $engine->http->available_languages();\n",
				"\t\t$languages = (array) $engine->_t_set('LanguageArray');\n\t\t$langs     = (array) $engine->http->available_languages();\n",
			),
			(
				"Ut::html($engine->language_name($lang))",
				"Ut::html($languages[$lang])",
			),
		],
		'test': "AdminUserTest::test_details_of_a_user_show_name_of_every_language",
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

	print(f"Verification of the fixes of the stage 11 in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded by their test.")

		return 1

	print(f"All {len(FIXES)} fixes of the stage 11 are guarded by their test.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
