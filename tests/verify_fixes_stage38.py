#!/usr/bin/env python3

"""
Verification of the fixes of stage 38 (session-file HMAC verification).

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
		'name': 'session authentication uses a constant-time comparison',
		'file': 'src/class/sessionfilestore.php',
		'fixed': 'if (!hash_equals($hmacNew, $hmac))',
		'broken': 'if ($hmac !== $hmacNew)',
		'test': 'SessionFileStoreTest::test_session_authentication_uses_constant_time_comparison',
	},
	{
		'name': 'a changed session authenticator is rejected',
		'file': 'src/class/sessionfilestore.php',
		'fixed': 'if (!hash_equals($hmacNew, $hmac))',
		'broken': 'if (false)',
		'test': 'SessionFileStoreTest::test_tampered_session_file_is_not_read',
	},
]


def run_test(test: str) -> tuple:
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test], cwd=ROOT,
			stdout=subprocess.PIPE, stderr=subprocess.STDOUT,
			text=True, errors='replace', timeout=900,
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

	print(f"Verification of the fixes of stage 38 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 38 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
