#!/usr/bin/env python3

"""
Merge the exceptions of the translation of the languages into the file of the
fixtures of the test suite.

The translator writes the exceptions of its language into a JSON file of the
format:

	{"wacko": {"Version": ["sk"]}, "ap": {"Filter": ["sk"]}}

The script reads the files of the languages and writes the exceptions into
`tests/unit/fixtures/translation_exceptions.json`: the languages of a key are
in the list of the key, the list is sorted and holds every language once.

Usage:

	python3 tools/merge_translation_exceptions.py /tmp/wacko-tr/sk/exceptions.json ...
"""

import json
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
FIXTURE = ROOT / 'tests' / 'unit' / 'fixtures' / 'translation_exceptions.json'


def main() -> int:
	args = sys.argv[1:]

	if not args:
		print('Usage: python3 tools/merge_translation_exceptions.py <exceptions.json> ...')

		return 1

	data = json.loads(FIXTURE.read_text(encoding='utf-8'))
	identical = data['identical']

	for name in args:
		batch = json.loads(Path(name).read_text(encoding='utf-8'))

		for setname, keys in batch.items():
			known = identical.setdefault(setname, {})

			for key, languages in keys.items():
				merged = list(known.get(key, []))

				for language in languages:
					if language not in merged:
						merged.append(language)

				known[key] = sorted(merged)

	FIXTURE.write_text(json.dumps(data, ensure_ascii=False, indent='\t') + '\n', encoding='utf-8')

	print(f'{FIXTURE}: {sum(len(keys) for keys in identical.values())} exceptions')

	return 0


if __name__ == '__main__':
	sys.exit(main())
