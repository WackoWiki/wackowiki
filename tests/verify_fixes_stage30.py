#!/usr/bin/env python3

"""
Verification of the fixes of stage 30 (read-only machine export).

Every entry undoes one production behavior, runs its guarding test and expects
that test to fail. The working tree is restored after every check. Never run
this script at the same time as PHPUnit: it deliberately breaks one behavior
at a time.
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the requested historical revision is loaded',
		'file': 'src/class/machineexport.php',
		'fixed': '$this->engine->load_page($tag, $page_id, $revision_id, LOAD_NOCACHE, LOAD_ALL, false)',
		'broken': '$this->engine->load_page($tag, $page_id, null, LOAD_NOCACHE, LOAD_ALL, false)',
		'test': 'HandlerMachineExportTest::test_an_older_revision_is_exported_without_latest_body',
	},
	{
		'name': 'deleted pages and revisions stay invisible',
		'file': 'src/class/machineexport.php',
		'fixed': '$this->engine->load_page($tag, $page_id, $revision_id, LOAD_NOCACHE, LOAD_ALL, false)',
		'broken': '$this->engine->load_page($tag, $page_id, $revision_id, LOAD_NOCACHE, LOAD_ALL, true)',
		'test': 'HandlerMachineExportTest::test_a_deleted',
	},
	{
		'name': 'read access is checked for the actual page',
		'file': 'src/class/machineexport.php',
		'fixed': "if (!$page || !$this->page_available($page) || !$this->engine->has_access('read', (int) $page['page_id']))",
		'broken': "if (!$page || !$this->page_available($page))",
		'test': 'HandlerMachineExportTest::test_private_content_is_indistinguishable_from_a_missing_page',
	},
	{
		'name': 'historical revisions follow the visibility policy',
		'file': 'src/class/machineexport.php',
		'fixed': "if ($revision_id !== null && !$this->revision_allowed((int) $page['page_id']))",
		'broken': 'if (false)',
		'test': 'HandlerMachineExportTest::test_revision_visibility_follows_existing_policy',
	},
	{
		'name': 'interwiki registry names are normalized like the core',
		'file': 'src/class/machineexport.php',
		'fixed': '$this->interwiki[mb_strtolower($parts[0])] = $parts[1];',
		'broken': '$this->interwiki[$parts[0]] = $parts[1];',
		'test': 'HandlerMachineExportTest::test_interwiki_names_follow_registry_case_rules',
	},
	{
		'name': 'raw HTML is omitted with a diagnostic',
		'file': 'src/class/machineexport.php',
		'fixed': "'allow_rawhtml' => true,",
		'broken': "'allow_rawhtml' => false,",
		'test': 'HandlerMachineExportTest::test_dynamic_content_and_raw_html_are_omitted_with_diagnostics',
	},
	{
		'name': 'the content token covers the exported document',
		'file': 'src/class/machineexport.php',
		'fixed': "$document['content_token'] = hash('sha256', $json);",
		'broken': "$document['content_token'] = hash('sha256', 'constant');",
		'test': 'HandlerMachineExportTest::test_content_token_changes_with_body_and_attachments',
	},
	{
		'name': 'deleted attachments are omitted',
		'file': 'src/class/machineexport.php',
		'fixed': "'WHERE page_id = ' . $page_id . ' AND deleted <> 1 ORDER BY file_id ASC'",
		'broken': "'WHERE page_id = ' . $page_id . ' ORDER BY file_id ASC'",
		'test': 'HandlerMachineExportTest::test_content_token_changes_with_body_and_attachments',
	},
	{
		'name': 'attachment links use the exported page context',
		'file': 'src/class/machineexport.php',
		'fixed': "'file', $tag, ['get' => $file['file_name']]",
		'broken': "'file', '', ['get' => $file['file_name']]",
		'test': 'HandlerMachineExportTest::test_cluster_attachment_urls_belong_to_exported_page',
	},
	{
		'name': 'attachment links are JSON URLs rather than HTML attributes',
		'file': 'src/class/machineexport.php',
		'fixed': "'metadata_url' => Ut::amp_decode($this->engine->href(",
		'broken': "'metadata_url' => ($this->engine->href(",
		'test': 'HandlerMachineExportTest::test_current_page_is_a_revisioned_clean_markdown_document',
	},
	{
		'name': 'cluster cursors resume after the last scanned page id',
		'file': 'src/class/machineexport.php',
		'fixed': "'WHERE page_id > ' . $after . ' AND deleted <> 1 '",
		'broken': "'WHERE deleted <> 1 '",
		'test': 'HandlerMachineExportTest::test_cluster_pagination_is_bounded_stable_and_acl_filtered',
	},
	{
		'name': 'cluster pagination has a bounded look-ahead',
		'file': 'src/class/machineexport.php',
		'fixed': "'ORDER BY page_id ASC LIMIT ' . ($limit + 1)",
		'broken': "'ORDER BY page_id ASC LIMIT ' . $limit",
		'test': 'HandlerMachineExportTest::test_cluster_pagination_is_bounded_stable_and_acl_filtered',
	},
	{
		'name': 'request integers are validated before coercion',
		'file': 'src/handler/page/export.md.php',
		'fixed': 'if ((!is_string($value) && !is_int($value)) || !ctype_digit((string) $value))',
		'broken': 'if (false)',
		'test': 'HandlerMachineExportTest::test_invalid',
	},
	{
		'name': 'the configured export access mode is enforced',
		'file': 'src/class/machineexport.php',
		'fixed': 'return $mode === 1 || ($mode === 2 && $this->engine->get_user());',
		'broken': 'return true;',
		'test': 'HandlerMachineExportTest::test_export_mode_requires_registration_when_configured',
	},
	{
		'name': 'comments retain their parent relation',
		'file': 'src/class/machineexport.php',
		'fixed': "'comment_on_id' => (int) $page['comment_on_id'],",
		'broken': "'comment_on_id' => 0,",
		'test': 'HandlerMachineExportTest::test_comments_are_separate_documents_with_their_parent_relation',
	},
]


def run_test(test: str) -> tuple:
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test], cwd=ROOT,
			stdout=subprocess.PIPE, stderr=subprocess.STDOUT,
			text=True, timeout=900,
		)
	except subprocess.TimeoutExpired:
		return 1, 'the test did not end'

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
	if not PHPUNIT.exists():
		print(f"PHPUnit is not installed: {PHPUNIT}")
		return 1

	print(f"Verification of the fixes of stage 30 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 30 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
