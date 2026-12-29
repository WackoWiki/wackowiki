#!/usr/bin/env python3

"""Guards for regressions exposed while integrating Stage 36."""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'structured digest events survive queue hydration',
		'file': 'src/class/mailworker.php',
		'fixed': '$context = $this->string_keyed_map(json_decode(',
		'broken': '$context = Ut::string_array(json_decode(',
		'test': 'MailDigestTest::test_worker_delivers_one_digest_and_deletes_its_rows',
	},
	{
		'name': 'Templatest is rendered with its direct string cast',
		'file': 'src/class/wacko.php',
		'fixed': '$output = $tpl->__toString();',
		'broken': '$output = Ut::text($tpl);',
		'test': 'ActionCalendarTest::test_calendar_shows_month_that_is_asked_for',
	},
	{
		'name': 'numeric calendar highlights remain meaningful',
		'file': 'src/action/calendar.php',
		'fixed': '$highlight = Ut::text($highlight);',
		'broken': "$highlight = is_string($highlight) ? $highlight : '';",
		'test': 'ActionCalendarTest::test_calendar_marks_day_that_is_highlighted',
	},
	{
		'name': 'admin tag sanitizers receive variables by reference',
		'file': 'src/admin/module/config_pages.php',
		'fixed': "\t\t$tag = Ut::text($tag);\n\t\t$engine->sanitize_page_tag($tag);",
		'broken': "\t\t$engine->sanitize_page_tag(Ut::text($tag));",
		'test': 'AdminConfigTest::test_form_of_settings_saves_value#pages',
	},
	{
		'name': 'moderation tag sanitizers receive variables by reference',
		'file': 'src/handler/page/moderate.php',
		'fixed': "\t$new_tag = Ut::text($new_tag);\n\n\tif ($error = $this->sanitize_new_page_tag($new_tag)) {",
		'broken': "\tif ($error = $this->sanitize_new_page_tag(Ut::text($new_tag))) {",
		'test': 'HandlerModerateTest::test_counter_of_comments_of_new_page_is_set',
	},
	{
		'name': 'the no-template fixture exposes the caller template value',
		'file': 'tests/regression/fixtures/include_scope/no_template.php',
		'fixed': "echo '|tpl=' . (is_object($tpl) ? 'object' : ($tpl ?? 'missing'));",
		'broken': "// The caller template value is not emitted.",
		'test': 'LegacyResponseTest::test_extracted_template_does_not_replace_real_companion_template',
	},
	{
		'name': 'the fuzzy user agent comparison stays bounded',
		'file': 'src/class/session.php',
		'fixed': 'private const USER_AGENT_FUZZY_LIMIT = 256;',
		'broken': 'private const USER_AGENT_FUZZY_LIMIT = 100000;',
		'test': 'SessionTest::test_long_near_user_agent_is_rejected_without_fuzzy_comparison',
	},
	{
		'name': 'the user agent comparison keeps its exact fast path',
		'file': 'src/class/session.php',
		'fixed': "if ($previous === $this->user_agent)\n\t\t{\n\t\t\treturn true;\n\t\t}",
		'broken': "if ($previous === '')\n\t\t{\n\t\t\treturn true;\n\t\t}",
		'test': 'SessionTest::test_identical_long_user_agent_is_kept',
	},
	{
		'name': 'escaped regions are reinserted at their place',
		'file': 'src/formatter/wacko.php',
		'fixed': "\t$wtext = $wtext . WackoFormatter::ESCAPED_REGION_MARK . $texts[$i];",
		'broken': "\t$wtext = $wtext . \"\\u{00FE}\\u{00A6}\" . $texts[$i];",
		'test': 'WackoFormatterTest::test_an_escaped_action_in_a_cite_after_a_colon',
	},
	{
		'name': 'an interwiki target does not contain the cite delimiters',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': "PATTERN['ALPHANUM_P'] . '\\.][' . $object::PATTERN['ALPHANUM_P'] . '\\.\\~\\$",
		'broken': "PATTERN['ALPHANUM_P'] . '\\!\\.][' . $object::PATTERN['ALPHANUM_P'] . '\\.\\~\\!\\$",
		'test': 'WackoFormatterTest::test_a_cite_after_a_colon_is_not_an_interwiki_link',
	},
]


def run_test(test: str) -> tuple:
	result = subprocess.run(
		[str(PHPUNIT), '--filter', test], cwd=ROOT,
		stdout=subprocess.PIPE, stderr=subprocess.STDOUT,
		text=True, errors='replace', timeout=900,
	)

	return result.returncode, result.stdout


def verify(fix: dict) -> bool:
	path = ROOT / fix['file']
	original = path.read_text(encoding='utf-8')

	if fix['fixed'] not in original:
		print(f"  SKIP  {fix['name']}: the fix is not in {fix['file']}")
		return False

	path.write_text(original.replace(fix['fixed'], fix['broken'], 1), encoding='utf-8')

	try:
		code, output = run_test(fix['test'])
	finally:
		path.write_text(original, encoding='utf-8')

	if code == 0:
		print(f"  FAIL  {fix['name']}: {fix['test']} passes without the fix")
		return False

	print(f"  ok    {fix['name']}: {fix['test']} fails without the fix")
	return True


def main() -> int:
	print(f"Verification of regression fixes in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} regression fixes are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
