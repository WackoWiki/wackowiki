#!/usr/bin/env python3

"""
Show the value of a key of a message set in every language.

Usage:

	python3 tools/dump_key.py ap Noreferrer
	python3 tools/dump_key.py wacko LicenseArray.7
"""

import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))

from scan_untranslated import languages, values_of  # noqa: E402


def main() -> int:
	if len(sys.argv) < 3:
		print('Usage: python3 tools/dump_key.py <set> <key>')

		return 1

	name = sys.argv[1]
	key = sys.argv[2]

	for lang in languages():
		values = values_of(name, lang)

		if key not in values:
			print(f'{lang:>6} | <the key is not in the file>')

			continue

		print(f'{lang:>6} | {values[key]!r}')

	return 0


if __name__ == '__main__':
	sys.exit(main())
