#!/usr/bin/env python3

"""
Verification of the fixes of stage 31 (machine search and synchronization).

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
		'name': 'native full-text body matches are preserved',
		'file': 'src/class/machineexport.php',
		'fixed': "$metadata . ' OR f.rowid IS NOT NULL'",
		'broken': "$metadata . ' OR 0'",
		'test': 'HandlerMachineSearchTest::test_search_returns_readable_documents_in_page_order',
	},
	{
		'name': 'search cursors resume after the scanned page id',
		'file': 'src/class/machineexport.php',
		'fixed': "'AND a.page_id > ' . $after . ' ';",
		'broken': "'';",
		'test': 'HandlerMachineSearchTest::test_search_returns_readable_documents_in_page_order',
	},
	{
		'name': 'cluster search limits pages and comment parents',
		'file': 'src/class/machineexport.php',
		'fixed': "($scope === 'cluster'",
		'broken': "($scope === 'never'",
		'test': 'HandlerMachineSearchTest::test_cluster_search_limits_scope_and_includes_comments',
	},
	{
		'name': 'snapshots include readable comments',
		'file': 'src/class/machineexport.php',
		'fixed': "($comments ? '' : 'AND comment_on_id = 0 ')",
		'broken': "('AND comment_on_id = 0 ')",
		'test': 'HandlerMachineSearchTest::test_snapshot_has_stable_cursors_and_includes_comments',
	},
	{
		'name': 'snapshots exclude deleted rows',
		'file': 'src/class/machineexport.php',
		'fixed': "'WHERE page_id > ' . $after . ' AND deleted <> 1 '",
		'broken': "'WHERE page_id > ' . $after . ' '",
		'test': 'HandlerMachineSearchTest::test_snapshot_has_stable_cursors_and_includes_comments',
	},
	{
		'name': 'deleted comment parents make the comment unavailable',
		'file': 'src/class/machineexport.php',
		'fixed': "if (!$parent || (int) $parent['deleted'] === 1)",
		'broken': 'if (false)',
		'test': 'HandlerMachineSearchTest::test_deleted_parents_hide_comments_from_search_snapshot_and_page',
	},
	{
		'name': 'reader modes are exclusive',
		'file': 'src/handler/page/export.md.php',
		'fixed': 'if ($modes > 1 || ($checkpoint && !$sync))',
		'broken': 'if (false)',
		'test': 'HandlerMachineSearchTest::test_search_rejects_invalid_input_and_conflicting_modes',
	},
	{
		'name': 'sync requires an administrator',
		'file': 'src/class/machineexport.php',
		'fixed': "if (!$this->mode_allowed() || !$this->engine->is_admin())",
		'broken': "if (!$this->mode_allowed())",
		'test': 'HandlerMachineSyncTest::test_sync_requires_administrator_and_valid_cursor',
	},
	{
		'name': 'sync stream options are validated before replay',
		'file': 'src/handler/page/export.md.php',
		'fixed': "else if (!$checkpoint && (!is_string($stream) || !preg_match('/^[0-9a-f]{32}$/', $stream)))",
		'broken': 'else if (false)',
		'test': 'HandlerMachineSyncTest::test_sync_requires_administrator_and_valid_cursor',
	},
	{
		'name': 'stream mismatches and future cursors require resynchronization',
		'file': 'src/class/machineexport.php',
		'fixed': "if ($stream === null || !hash_equals($state['stream'], $stream) || $after > $state['cursor'])",
		'broken': 'if (false)',
		'test': 'HandlerMachineSyncTest::test_sync_requires_administrator_and_valid_cursor',
	},
	{
		'name': 'event batches stop at the requested high-water mark',
		'file': 'src/class/machinesync.php',
		'fixed': "($until !== null ? 'AND event_id <= ' . $until . ' ' : '')",
		'broken': "''",
		'test': 'HandlerMachineSyncTest::test_updates_supersede_older_upserts_and_bound_batches',
	},
	{
		'name': 'older page versions are marked superseded',
		'file': 'src/class/machineexport.php',
		'fixed': "&& $document['page']['version_id'] === (int) $row['version_id'])",
		'broken': '&& true)',
		'test': 'HandlerMachineSyncTest::test_updates_supersede_older_upserts_and_bound_batches',
	},
	{
		'name': 'stream reset removes the old generation events',
		'file': 'src/class/machinesync.php',
		'fixed': "$engine->db->sql_query('DELETE FROM ' . $engine->prefix . 'machine_event');",
		'broken': ';',
		'test': 'HandlerMachineSyncTest::test_reset_rotates_stream_without_reusing_event_ids',
	},
	{
		'name': 'an absent stream generation is unavailable',
		'file': 'src/class/machineexport.php',
		'fixed': "if ($state['stream'] === '')",
		'broken': 'if (false)',
		'test': 'HandlerMachineSyncTest::test_missing_or_invalid_stream_generation_is_unavailable',
	},
	{
		'name': 'counter-only page updates do not emit events',
		'file': 'src/setup/database/machine_events.php',
		'fixed': "'tag', 'title', 'page_lang', 'created', 'modified', 'version_id',",
		'broken': "'tag', 'page_lang', 'created', 'modified', 'version_id',",
		'test': 'HandlerMachineSyncTest::test_irrelevant_updates_and_revision_cleanup_emit_no_events',
	},
	{
		'name': 'deleted page rows create tombstones',
		'file': 'src/setup/database/machine_events.php',
		'fixed': "VALUES (old.page_id, 'delete', old.tag, old.version_id, old.comment_on_id, datetime('now'));",
		'broken': "VALUES (old.page_id, 'upsert', old.tag, old.version_id, old.comment_on_id, datetime('now'));",
		'test': 'HandlerMachineSyncTest::test_soft_delete_restore_and_purge_produce_durable_tombstones',
	},
	{
		'name': 'direct attachment metadata edits emit parent upserts',
		'file': 'src/setup/database/machine_events.php',
		'fixed': "'page_id', 'file_name', 'file_lang', 'file_description', 'file_size',",
		'broken': "'page_id', 'file_name', 'file_lang', 'file_size',",
		'test': 'HandlerMachineSyncTest::test_rename_and_attachment_changes_emit_current_document_upserts',
	},
	{
		'name': 'the event table is present in every schema',
		'file': 'src/setup/database/mysql.php',
		'fixed': '$tbl_machine_event =',
		'broken': '$tbl_machine_event_missing =',
		'test': 'InstallerSchemaTest::test_machine_event_schema_and_upgrade_are_complete',
	},
	{
		'name': 'PostgreSQL synchronizes the event identity sequence',
		'file': 'src/setup/database/pgsql.php',
		'fixed': "\t'machine_event'\t\t\t=> 'event_id',\n",
		'broken': '',
		'test': 'InstallerSchemaTest::test_postgresql_synchronizes_every_identity_sequence',
	},
	{
		'name': 'full restore rotates the synchronization stream',
		'file': 'src/admin/module/db_restore.php',
		'fixed': 'MachineSync::reset($engine);',
		'broken': ';',
		'test': 'InstallerSchemaTest::test_machine_event_schema_and_upgrade_are_complete',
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

	print(f"Verification of the fixes of stage 31 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 31 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
