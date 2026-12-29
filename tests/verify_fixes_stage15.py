#!/usr/bin/env python3

"""
Verification of the fixes of the stage 15 of the plan of the tests.

The stage 15 is the stage of the memory budget: the memory of a request of
the wiki is measured, the budget is compared against the measurement of the
last release and the panel of the diagnostics names the figures of the
memory. Every fix of the stage is guarded by a test of the suite: the script
takes every fix one after the other, undoes it in the working tree, runs the
test of the fix and expects it to fail.

The files of the working tree are restored in every case, also when the test
fails in an unexpected way.

Usage:

	python3 tests/verify_fixes_stage15.py
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'the panel of the diagnostics names the high-water mark of the allocator',
		'file': 'src/class/diag.php',
		'fixed': 'echo "\\t<li>Memory reserved (peak): "\t. $engine->factor_multiples($execmem, \'binary\', true, true) . "</li>\\n";\n',
		'broken': 'echo "\\t<li>Memory allocated: "\t\t. $engine->factor_multiples($execmem, \'binary\', true, true) . "</li>\\n";\n',
		'test': 'DiagTest::test_panel_names_figures_of_memory',
	},
	{
		'name': 'the panel of the diagnostics shows the memory of the request above the boot',
		'file': 'src/class/diag.php',
		'fixed': "\t\t\t\t// The memory of the request above the boot of the wiki:\n"
				"\t\t\t\t// the boot (the configuration, the database, the classes\n"
				"\t\t\t\t// of the engine) is the price of every request and it is\n"
				"\t\t\t\t// not the price of this request.\n"
				"\t\t\t\tif (($request_memory = Diag::request_memory()) !== null)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\techo \"\\t<li>Memory used by the request: \"\t. $engine->factor_multiples($request_memory['peak'], 'binary', true, true) . \"</li>\\n\";\n"
				"\t\t\t\t}\n",
		'broken': "\t\t\t\t// The memory of the request above the boot of the wiki is\n"
				"\t\t\t\t// not shown.\n",
		'test': 'DiagTest::test_panel_shows_memory_of_request',
	},
	{
		'name': 'the entry point of the wiki marks the boot of the wiki',
		'file': 'src/index.php',
		'fixed': "\n// The boot of the wiki is done: the configuration, the database and the\n"
				"// classes of the engine are loaded. The memory that the request of the\n"
				"// visitor needs above this point is the memory of the request. The panel\n"
				"// of the diagnostics shows it next to the memory of the allocator.\n"
				"Diag::mark_boot();\n",
		'broken': "\n",
		'test': 'DiagTest::test_entry_point_marks_boot',
	},
	{
		'name': 'the helper of the engine reads the result of a script that returns a string',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t\t\t\t\tif (ob_get_level() === $buffer_level\n"
				"\t\t\t\t\t\t\t&& ob_get_length() === 0\n"
				"\t\t\t\t\t\t\t&& is_string($returned))\n"
				"\t\t\t\t\t\t{\n"
				"\t\t\t\t\t\t\t$output = $returned;\n"
				"\t\t\t\t\t\t}\n"
				"\t\t\t\t\t\telse\n"
				"\t\t\t\t\t\t{\n"
				"\t\t\t\t\t\t\t$output = ob_get_contents();\n"
				"\t\t\t\t\t\t}\n",
		'broken': "\t\t\t\t\t\t$output = ob_get_contents();\n",
		'test': 'RenderMemoryTest::test_a_script_that_returns_its_result_does_not_use_buffer',
	},
	{
		'name': 'the formatter of the wiki returns its result',
		'file': 'src/formatter/wacko.php',
		'fixed': "// The result is returned, it is not written into the output buffer of the\n"
				"// engine: a string that is already in memory must not be copied a second\n"
				"// time through the buffer.\n"
				"return $text;",
		'broken': "echo $text;",
		'test': 'RenderMemoryTest::test_formatters_return_their_result',
	},
	{
		'name': 'the formatter of the paragraphs returns its result',
		'file': 'src/formatter/paragrafica.php',
		'fixed': "// The result is returned, it is not written into the output buffer of the\n"
				"// engine: a string that is already in memory must not be copied a second\n"
				"// time through the buffer.\n"
				"return $result;",
		'broken': "echo $result;",
		'test': 'RenderMemoryTest::test_formatters_return_their_result',
	},
	{
		'name': 'the wrapper of the formatter of the typography returns its result',
		'file': 'src/formatter/highlight/typografica.php',
		'fixed': "return include Ut::file_path(FORMATTER_DIR, 'typografica.php');",
		'broken': "include Ut::file_path(FORMATTER_DIR, 'typografica.php');",
		'test': 'RenderMemoryTest::test_formatters_return_their_result',
	},
	{
		'name': 'the wrapper of the formatter that suppresses the links returns its result',
		'file': 'src/formatter/highlight/noautolinks.php',
		'fixed': "$result = include Ut::file_path(FORMATTER_DIR, 'wiki.php');\n",
		'broken': "include Ut::file_path(FORMATTER_DIR, 'wiki.php');\n",
		'test': 'RenderMemoryTest::test_formatters_return_their_result',
	},
	{
		'name': 'the formatter of the source returns its result',
		'file': 'src/formatter/source.php',
		'fixed': "\t\t$output .= $text;\n",
		'broken': "\t\techo $text;\n",
		'test': 'RenderMemoryTest::test_formatters_return_their_result',
	},
]


def run_test(test: str) -> tuple:
	"""Run a test of the suite and return its exit code and its answer."""
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test],
			cwd=ROOT,
			stdout=subprocess.PIPE,
			stderr=subprocess.STDOUT,
			text=True,
			timeout=900,
		)
	except subprocess.TimeoutExpired:
		# The test does not end: it does not pass.
		return 1, 'the test did not end'

	return result.returncode, result.stdout


def verify(fix: dict) -> bool:
	"""Undo a fix, run the test of the fix and restore the file."""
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
		print(f"  FAIL  {fix['name']}: the test {fix['test']} passes without the fix")

		return False

	print(f"  ok    {fix['name']}: the test {fix['test']} fails without the fix")

	return True


def main() -> int:
	if not PHPUNIT.exists():
		print(f"PHPUnit is not installed: {PHPUNIT}")

		return 1

	print(f"Verification of the fixes of the stage 15 in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")

		return 1

	print(f"All {len(FIXES)} fixes of the stage 15 are guarded.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
