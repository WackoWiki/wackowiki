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
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': "$wtext = $wtext . self::ESCAPED_REGION_MARK . $texts[$i];",
		'broken': "$wtext = $wtext . \"\\u{00FE}\\u{00A6}\" . $texts[$i];",
		'test': 'WackoFormatterTest::test_an_escaped_action_in_a_cite_after_a_colon',
	},
	{
		'name': 'an interwiki target does not contain the cite delimiters',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': "'\\.][' . $this->patterns['ALPHANUM_P'] . '\\.\\~\\$",
		'broken': "'\\!\\.][' . $this->patterns['ALPHANUM_P'] . '\\.\\~\\!\\$",
		'test': 'WackoFormatterTest::test_a_cite_after_a_colon_is_not_an_interwiki_link',
	},
	{
		'name': 'the formatter accepts a host instead of the wiki engine',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': 'function __construct(FormatterHost $host, FormatterContext $context)',
		'broken': 'function __construct(Wacko $host, FormatterContext $context)',
		'test': 'FormatterHostBoundaryTest::test_formatter_has_no_engine_type_dependency',
	},
	{
		'name': 'media links reach the host callback with their caption flag',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': "return $this->host->pre_link($thing, '', true, $caption);",
		'broken': "return $this->host->pre_link($thing);",
		'test': 'FormatterHostBoundaryTest::test_host_receives_safe_html_highlight_media_and_footnote_callbacks',
	},
	{
		'name': 'the footnote label is translated by the host',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': "$this->host->translate('Footnotes')",
		'broken': "'Footnotes'",
		'test': 'FormatterHostBoundaryTest::test_host_receives_safe_html_highlight_media_and_footnote_callbacks',
	},
	{
		'name': 'the formatter adapter reads the section edit flag of the engine',
		'file': 'src/formatter/class/wackoformatterhost.php',
		'fixed': 'section_edit: (bool) $wacko->db->section_edit,',
		'broken': 'section_edit: false,',
		'test': 'FormatterHostBoundaryTest::test_wacko_host_supplies_engine_context_and_counters',
	},
	{
		'name': 'heading counters stay on the host',
		'file': 'src/formatter/class/wackoformatterhost.php',
		'fixed': 'return ++$this->wacko->header_count;',
		'broken': 'return 1;',
		'test': 'FormatterHostBoundaryTest::test_wacko_host_supplies_engine_context_and_counters',
	},
	{
		'name': 'paragraphs accept a host instead of the wiki engine',
		'file': 'src/formatter/class/paragrafica.php',
		'fixed': 'function __construct(ParagraficaHost $host)',
		'broken': 'function __construct(Wacko $host)',
		'test': 'FormatterHostBoundaryTest::test_remaining_formatters_have_no_engine_type_dependency',
	},
	{
		'name': 'preformatter accepts a host instead of the wiki engine',
		'file': 'src/formatter/class/pre_wacko.php',
		'fixed': 'function __construct(PreFormatterHost $host)',
		'broken': 'function __construct(Wacko $host)',
		'test': 'FormatterHostBoundaryTest::test_remaining_formatters_have_no_engine_type_dependency',
	},
	{
		'name': 'post processor accepts a host instead of the wiki engine',
		'file': 'src/formatter/class/post_wacko.php',
		'fixed': 'function __construct(PostWackoHost $host, array &$options)',
		'broken': 'function __construct(Wacko $host, array &$options)',
		'test': 'FormatterHostBoundaryTest::test_remaining_formatters_have_no_engine_type_dependency',
	},
	{
		'name': 'typography receives the base path as a string',
		'file': 'src/formatter/class/typografica.php',
		'fixed': 'function __construct(string $base_path, array &$options)',
		'broken': 'function __construct(Wacko $base_path, array &$options)',
		'test': 'FormatterHostBoundaryTest::test_remaining_formatters_have_no_engine_type_dependency',
	},
	{
		'name': 'typography keeps the base path of the wiki',
		'file': 'src/formatter/class/typografica.php',
		'fixed': "'<img src=\"' . $base_path . $this->indent1;",
		'broken': "'<img src=\"' . $this->indent1;",
		'test': 'FormatterHostBoundaryTest::test_typografica_uses_explicit_base_path_without_engine',
	},
	{
		'name': 'paragraph host keeps the id of the rendered page',
		'file': 'src/formatter/class/wackoformatterhost.php',
		'fixed': "return Ut::text(\n\t\t\t$this->wacko->formatter_page_id\n\t\t\t\t?? ($this->wacko->page['page_id'] ?? '')\n\t\t);",
		'broken': "return '';",
		'test': 'FormatterHostBoundaryTest::test_wacko_host_supplies_engine_context_and_counters',
	},
	{
		'name': 'preformatter expands the user macro through the host',
		'file': 'src/formatter/class/pre_wacko.php',
		'fixed': '$user_name = $this->host->user_name();',
		'broken': "$user_name = 'nobody';",
		'test': 'FormatterHostBoundaryTest::test_preformatter_resolves_macros_through_host',
	},
	{
		'name': 'the live typography pass accepts missing formatter options',
		'file': 'src/formatter/typografica.php',
		'fixed': '$options ??= [];',
		'broken': '// The formatter options are not normalized.',
		'test': 'FormatterHostBoundaryTest::test_typografica_live_pass_accepts_missing_formatter_options',
	},
	{
		'name': 'the paragraph clock comes from the host',
		'file': 'src/formatter/class/paragrafica.php',
		'fixed': '$this->host->current_time()',
		'broken': 'time()',
		'test': 'FormatterHostBoundaryTest::test_paragrafica_uses_host_clock_for_a_new_page',
	},
	{
		'name': 'the parser clock comes from the host',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': '$this->host->current_time()',
		'broken': 'time()',
		'test': 'FormatterHostBoundaryTest::test_wacko_formatter_uses_host_clock_for_a_new_page',
	},
	{
		'name': 'the preformatter clock comes from the host',
		'file': 'src/formatter/class/pre_wacko.php',
		'fixed': '$this->host->current_time()',
		'broken': 'time()',
		'test': 'FormatterHostBoundaryTest::test_preformatter_resolves_macros_through_host',
	},
	{
		'name': 'the diff actions come from the host',
		'file': 'src/formatter/class/post_wacko.php',
		'fixed': '$this->host->diff_actions()',
		'broken': "explode(', ', ACTION4DIFF)",
		'test': 'FormatterHostBoundaryTest::test_post_wacko_reads_diff_actions_from_host',
	},
	{
		'name': 'the parser escapes with the package helper',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': 'FormatterText::html($content)',
		'broken': 'Ut::html($content)',
		'config': 'phpunit-formatter.xml.dist',
		'test': 'FormatterPackageTest::test_full_pipeline_runs_with_a_fake_host',
	},
	{
		'name': 'the table of contents markers are owned by the package',
		'file': 'src/formatter/class/paragrafica.php',
		'fixed': 'self::TOC_INCLUDE',
		'broken': '(string) IS_INCLUDE',
		'config': 'phpunit-formatter.xml.dist',
		'test': 'FormatterPackageTest::test_paragrafica_resolves_included_toc_entries_through_the_host',
	},
]


def run_test(test: str, config: str = '') -> tuple:
	command = [str(PHPUNIT)]

	if config:
		command += ['-c', config]

	command += ['--filter', test]
	result = subprocess.run(
		command, cwd=ROOT,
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
		code, output = run_test(fix['test'], fix.get('config', ''))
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
