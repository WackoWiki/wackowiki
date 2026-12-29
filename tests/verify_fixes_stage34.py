#!/usr/bin/env python3

"""
Verification of the fixes of stage 34 (live PostgreSQL synchronization).

The restore guard requires the explicit disposable integration DSN. Never run
this script alongside another test process or mutation script.
"""

import os
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'
CONFIG = ROOT / 'phpunit-integration.xml.dist'

FIXES = [
	{
		'name': 'trigger functions are prepared before pg_restore',
		'file': 'src/admin/common/database.php',
		'fixed': 'admin_machine_event_restore_functions($engine);',
		'broken': ';',
		'test': 'PostgresBackupTest::test_a_full_archive_restores_wiki_and_leaves_other_schemas_alone',
		'integration': True,
	},
	{
		'name': 'system-log actions use scalar normalization',
		'file': 'src/admin/common/database.php',
		'fixed': 'function admin_log_string_value(mixed $value): string',
		'broken': 'function admin_log_string_value_missing(mixed $value): string',
		'test': 'AdminSystemTest::test_module_shows_log_of_wiki',
		'integration': False,
	},
	{
		'name': 'invalid log filters cannot broaden a filtered purge',
		'file': 'src/admin/common/database.php',
		'fixed': '$filter[\'q\'] = "\\u{E000}";',
		'broken': '$filter[\'q\'] = \'\';',
		'test': 'AdminLogInputTest::test_array_filter_cannot_broaden_filtered_purge',
		'integration': False,
	},
	{
		'name': 'standalone PDO loads its string helpers',
		'file': 'src/class/dbpdo.php',
		'fixed': "require_once __DIR__ . '/ut.php';",
		'broken': '//',
		'test': 'DbDriversTest::test_driver_of_pdo_ends_request_on_a_broken_query',
		'integration': False,
	},
]


def run_test(fix: dict) -> tuple:
	command = [str(PHPUNIT)]

	if fix['integration']:
		command += ['-c', str(CONFIG)]

	command += ['--filter', fix['test']]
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
		code, output = run_test(fix)
	finally:
		path.write_text(original, encoding='utf-8')

	if code == 0:
		print(f"  FAIL  {fix['name']}: {fix['test']} passes without the fix")
		return False

	print(f"  ok    {fix['name']}: {fix['test']} fails without the fix")
	return True


def main() -> int:
	if not os.environ.get('WACKO_TEST_PGSQL_DSN'):
		print('Set WACKO_TEST_PGSQL_DSN, WACKO_TEST_PGSQL_USER and WACKO_TEST_PGSQL_PASSWORD for the disposable integration database.')
		return 1

	print(f"Verification of the fixes of stage 34 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 34 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
