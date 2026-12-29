#!/usr/bin/env python3

"""
Verification of the fixes of stage 32 (machine-export memory bounds).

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
		'name': 'JSON size is measured before applying the collection budget',
		'file': 'src/class/machineexport.php',
		'fixed': "\t\treturn strlen(json_encode(\n\t\t\t$value,",
		'broken': "\t\t$value = [];\n\t\treturn strlen(json_encode(\n\t\t\t$value,",
		'test': 'HandlerMachineSearchTest::test_snapshot_byte_budget_preserves_cursor_progress',
	},
	{
		'name': 'document collections stop at the byte budget',
		'file': 'src/class/machineexport.php',
		'fixed': 'if ($items && $bytes + $size > self::COLLECTION_BYTE_BUDGET)',
		'broken': 'if (false)',
		'test': 'HandlerMachineSearchTest::test_snapshot_byte_budget_preserves_cursor_progress',
	},
	{
		'name': 'an oversized document is emitted alone',
		'file': 'src/class/machineexport.php',
		'fixed': 'if ($items && $bytes + $size > self::COLLECTION_BYTE_BUDGET)',
		'broken': 'if ($bytes + $size > self::COLLECTION_BYTE_BUDGET)',
		'test': 'HandlerMachineSearchTest::test_oversized_document_is_emitted_alone_without_stalling',
	},
	{
		'name': 'sync events stop at the byte budget',
		'file': 'src/class/machineexport.php',
		'fixed': 'if ($events && $bytes + $size > self::COLLECTION_BYTE_BUDGET)',
		'broken': 'if (false)',
		'test': 'HandlerMachineSyncTest::test_sync_byte_budget_preserves_event_progress',
	},
	{
		'name': 'an oversized sync event is emitted alone',
		'file': 'src/class/machineexport.php',
		'fixed': 'if ($events && $bytes + $size > self::COLLECTION_BYTE_BUDGET)',
		'broken': 'if ($bytes + $size > self::COLLECTION_BYTE_BUDGET)',
		'test': 'HandlerMachineSyncTest::test_oversized_sync_event_is_emitted_alone_without_stalling',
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

	print(f"Verification of the fixes of stage 32 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 32 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
