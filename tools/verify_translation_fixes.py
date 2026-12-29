#!/usr/bin/env python3

"""
Run the entries of the verification script of the stage 16 that belong to the
translation of the message sets (the entries that a test of the suite
guards).

Usage:

	python3 tools/verify_translation_fixes.py
"""

import importlib.util
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

spec = importlib.util.spec_from_file_location(
	'verify_fixes_stage16',
	ROOT / 'tests/verify_fixes_stage16.py',
)
module = importlib.util.module_from_spec(spec)
spec.loader.exec_module(module)


def main() -> int:
	failed = 0
	entries = [
		fix for fix in module.FIXES
		if 'corrections' in fix or 'js_values' in fix or 'values' in fix
	]

	for fix in entries:
		if not module.verify(fix):
			failed += 1

	if failed:
		print(f'{failed} of {len(entries)} fixes are not guarded.')

		return 1

	print(f'All {len(entries)} fixes of the translation are guarded.')

	return 0


if __name__ == '__main__':
	sys.exit(main())
