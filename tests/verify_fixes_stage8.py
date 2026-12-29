#!/usr/bin/env python3

"""
Verification of the fixes of the stage 8 of the plan of the tests.

The script takes every fix of the stage one after the other, undoes it in
the working tree, runs the test that guards it and expects the test to fail.
A fix whose test still passes guards nothing.

The files of the working tree are restored in every case, also when the
test fails in an unexpected way.

Usage:

	python3 tests/verify_fixes_stage8.py
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the slashes of an address survive the cleanup of the markup',
		'file': 'src/formatter/cleanwacko.php',
		'fixed': "$text = preg_replace('/(?<!:)\\/\\//u', '', $text) ?? $text;",
		'broken': "$text = str_replace('//', '', $text);",
		'test': 'CleanWackoTest::test_address_in_text_is_not_broken',
	},
	{
		'name': 'the link without a label keeps its address',
		'file': 'src/formatter/cleanwacko.php',
		'fixed': "\t\tif (isset($m[3]) && $m[3]) {\n\t\t\t// Simple link: [[url]] or ((url))\n\t\t\treturn $m[3];\n\t\t}",
		'broken': "\t\tif (isset($m[4]) && $m[4]) {\n\t\t\t// Simple link: [[url]] or ((url))\n\t\t\treturn $m[4];\n\t\t}",
		'test': 'CleanWackoTest::test_link_without_a_label_keeps_its_address',
	},
	{
		'name': 'the marker of the headline of the first level is removed',
		'file': 'src/formatter/cleanwacko.php',
		'fixed': "'=======', '======', '=====', '====', '===', '==',",
		'broken': "'=======', '======', '=====', '====', '===',",
		'test': 'CleanWackoTest::test_headline_of_first_level_is_removed',
	},
	{
		'name': 'the language of the resynced page is a property of the engine',
		'file': 'src/class/wacko.php',
		'fixed': "\tpublic ?string $resync_page_lang\t\t= null;\t\t// the language of the page that is resynced\n",
		'broken': '',
		'test': 'TypograficaTest::test_language_of_resynced_page_is_used',
	},
	{
		'name': 'the context of the formatter stays a property of the engine',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t// The property is declared, it must not be removed: the action\n"
				"\t\t\t// of the table of contents reads it without a check.\n"
				"\t\t\t$this->formatter_page_id = null;\n",
		'broken': "\t\t\tunset($this->formatter_page_id);\n",
		'test': 'FormatterContextTest::test_context_of_formatter_is_not_removed',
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


def verify(fix: dict) -> bool:
	"""Undo a fix, run its test and restore the file."""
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
		print(f"  FAIL  {fix['name']}: {fix['test']} passes without the fix")

		return False

	print(f"  ok    {fix['name']}: {fix['test']} fails without the fix")

	return True


def main() -> int:
	if not PHPUNIT.exists():
		print(f"PHPUnit is not installed: {PHPUNIT}")

		return 1

	print(f"Verification of the fixes of the stage 8 in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded by their test.")

		return 1

	print(f"All {len(FIXES)} fixes of the stage 8 are guarded by their test.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
