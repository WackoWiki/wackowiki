#!/usr/bin/env python3

"""
Write the placeholders of the message sets of the wiki that the scanner counts
(the values that are still English and that are not a technical token) into
JSON files: the English text of every value that is still English in a
language file.

Usage:

	python3 tools/dump_pending.py /tmp/pending
"""

import json
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))

from scan_untranslated import exceptions, is_technical, languages, values_of  # noqa: E402

SETS = ['wacko', 'ap', 'js', 'inserts', 'installer']


def main() -> int:
	target = Path(sys.argv[1] if len(sys.argv) > 1 else '/tmp/pending')
	target.mkdir(parents=True, exist_ok=True)

	data = exceptions()
	identical = data['identical']

	for name in SETS:
		english = values_of(name, 'en')

		for lang in languages():
			# The English file is the reference of the message sets: it holds
			# the English text on purpose.
			if lang == 'en':
				continue

			values = values_of(name, lang)
			known = identical.get(name, {})
			placeholders = {
				key: english[key]
				for key, value in english.items()
				if key in values and values[key] == value and value != ''
				and not is_technical(key, value, data, lang)
				and lang not in known.get(key, [])
			}

			if not placeholders:
				continue

			path = target / f'{name}.{lang}.json'
			path.write_text(json.dumps(placeholders, ensure_ascii=False, indent=1), encoding='utf-8')
			print(f'{path}: {len(placeholders)}')

	return 0


if __name__ == '__main__':
	sys.exit(main())
