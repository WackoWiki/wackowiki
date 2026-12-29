#!/usr/bin/env python3

"""
Verification of the fixes of the stage 6 of the plan of the tests.

The script takes every fix of the stage one after the other, undoes it in
the working tree, runs the test that guards it and expects the test to fail.
A fix whose test still passes guards nothing.

The files of the working tree are restored in every case, also when the
test fails in an unexpected way.

The stage 6 is the stage of the sessions and of their authentication: the
store of the sessions in the files must not warn about the files that are
gone and it must create the directory of a session that is gone again. The
visitor gets a new session, the request of the visitor does not stall.

Usage:

	python3 tests/verify_fixes_stage6.py
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the store of the sessions does not warn when the file of the session is gone',
		'file': 'src/class/sessionfilestore.php',
		'fixed': "\tprotected function open_session_file(string $fname, bool $create)\n"
				"\t{\n"
				"\t\treturn @fopen($fname, ($create? 'c+b' : 'r+b'));\n"
				"\t}\n",
		'broken': "\tprotected function open_session_file(string $fname, bool $create)\n"
				"\t{\n"
				"\t\treturn fopen($fname, ($create? 'c+b' : 'r+b'));\n"
				"\t}\n",
		'test': 'SessionFileStoreTest::test_store_does_not_warn_when_file_of_session_is_gone',
	},
	{
		'name': 'the store of the sessions does not warn when the file of the session is removed while it is open',
		'file': 'src/class/sessionfilestore.php',
		'fixed': "\t\t\tif (($stat0 = fstat($fd))\n"
				"\t\t\t\t&& ($stat = @stat($fname))\n",
		'broken': "\t\t\tif (($stat0 = fstat($fd))\n"
				"\t\t\t\t&& ($stat = stat($fname))\n",
		'test': 'SessionFileStoreTest::test_store_does_not_warn_when_file_of_session_is_removed_while_it_is_open',
	},
	{
		'name': 'the store of the sessions creates the directory of the session again',
		'file': 'src/class/sessionfilestore.php',
		'fixed': "\t\t\t\t// The file of the session may be gone and its directory with\n"
				"\t\t\t\t// it: the store creates the directory and tries again.\n"
				"\t\t\t\t$this->make_session_dir(dirname($fname));\n"
				"\n"
				"\t\t\t\tcontinue;\n",
		'broken': "\t\t\t\tbreak;\n",
		'test': 'SessionFileStoreTest::test_store_does_not_warn_when_directory_of_session_is_gone',
	},
]


def run_test(test: str) -> int:
	"""Run a single test and return the exit code of PHPUnit."""
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test],
			cwd=ROOT,
			stdout=subprocess.PIPE,
			stderr=subprocess.STDOUT,
			text=True,
			timeout=120,
		)
	except subprocess.TimeoutExpired:
		# The test does not end: it does not pass.
		return 1

	return result.returncode


def verify(fix: dict) -> bool:
	"""Undo a fix, run the test of the fix and restore the file."""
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
		print(f"  FAIL  {fix['name']}: the test {fix['test']} passes without the fix")

		return False

	print(f"  ok    {fix['name']}: the test {fix['test']} fails without the fix")

	return True


def main() -> int:
	if not PHPUNIT.exists():
		print(f"PHPUnit is not installed: {PHPUNIT}")

		return 1

	print(f"Verification of the fixes of the stage 6 in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded by their test.")

		return 1

	print(f"All {len(FIXES)} fixes of the stage 6 are guarded by their test.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
