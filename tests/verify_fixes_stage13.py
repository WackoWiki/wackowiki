#!/usr/bin/env python3

"""
Verification of the fixes of the stage 13 of the plan of the tests.

The script takes every fix of the stage one after the other, undoes it in
the working tree, runs the test that guards it and expects the test to fail.
A fix whose test still passes guards nothing.

The files of the working tree are restored in every case, also when the
test fails in an unexpected way.

Usage:

	python3 tests/verify_fixes_stage13.py
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the current version of a page lives in the row of the page',
		'file': 'tests/unit/support/FixtureDatabase.php',
		'fixed': "\t\t\t\t// The number of the current version of the page. Every page of\n"
				"\t\t\t\t// the fixture was changed at least once: the versions that are\n"
				"\t\t\t\t// not the current one any more live in the table of the\n"
				"\t\t\t\t// revisions, the current one lives in the row of the page.\n"
				"\t\t\t\t// The page \"TestPage\" was changed twice.\n"
				"\t\t\t\t'version_id'\t\t=> $id === 2 ? 3 : 2,\n",
		'broken': "\t\t\t\t// The number of the current version of the page. Every page of\n"
				"\t\t\t\t// the fixture was changed at least once: the versions that are\n"
				"\t\t\t\t// not the current one any more live in the table of the\n"
				"\t\t\t\t// revisions, the current one lives in the row of the page.\n"
				"\t\t\t\t// The page \"TestPage\" was changed twice.\n"
				"\t\t\t\t'version_id'\t\t=> $id === 2 ? 2 : 1,\n",
		'test': 'FoundationTest::test_wiki_of_tests_holds_versions_of_pages_like_production',
	},
	{
		'name': 'the page that was changed is the current version of the page',
		'file': 'tests/unit/support/FixtureDatabase.php',
		'fixed': "\t\t\t\t// The page was changed: the flag of the page says so.\n"
				"\t\t\t\t'latest'\t\t\t=> 2,\n",
		'broken': "\t\t\t\t// The page was changed: the flag of the page says so.\n"
				"\t\t\t\t'latest'\t\t\t=> 1,\n",
		'test': 'FoundationTest::test_wiki_of_tests_holds_versions_of_pages_like_production',
	},
	{
		'name': 'a version that is not the current one any more is not the current version',
		'file': 'tests/unit/support/FixtureDatabase.php',
		'fixed': "\t\t\t// The version is not the current one of the page any more.\n"
				"\t\t\t'latest'\t\t\t=> 0,\n",
		'broken': "\t\t\t// The version is not the current one of the page any more.\n"
				"\t\t\t'latest'\t\t\t=> 1,\n",
		'test': 'FoundationTest::test_wiki_of_tests_holds_versions_of_pages_like_production',
	},
	{
		'name': 'the feed of the changes knows the new name of the renamed page',
		'file': 'src/handler/page/rename.php',
		'fixed': "\t\t\t// The name of the page is in the feed of the changes: the feed\n"
				"\t\t\t// must know the new name of the page, the old name leads to a\n"
				"\t\t\t// page that does not exist any more.\n"
				"\t\t\t$this->write_feeds(false, 0, $new_tag);\n\n",
		'broken': "",
		'test': 'EndToEndTest::test_complete_life_of_a_page',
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

	print(f"Verification of the fixes of the stage 13 in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded by their test.")

		return 1

	print(f"All {len(FIXES)} fixes of the stage 13 are guarded by their test.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
