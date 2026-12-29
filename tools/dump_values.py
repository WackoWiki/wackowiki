#!/usr/bin/env python3

"""
Dump the values of a message set of a language.

The script writes a JSON file with every value of a message set of a language
(the leaves of a nested array):

	python3 tools/dump_values.py wacko ru /tmp/values/wacko.ru.json

The directory of the target has to exist.
"""

import json
import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parent))

from scan_untranslated import SRC, SETS, dump_js, dump_php, flatten


def values_of(name: str, lang: str) -> dict:
	"""The values of a message set of a language."""
	if name == 'js':
		return flatten(dump_js(SRC / f'js/lang/wikiedit.{lang}.js'))

	template, variable = SETS[name]

	return flatten(dump_php(SRC / template.format(lang=lang), variable))


def main() -> int:
	if len(sys.argv) < 4:
		print('Usage: python3 tools/dump_values.py <set> <lang> <target.json>')

		return 1

	name, lang, target = sys.argv[1], sys.argv[2], sys.argv[3]
	values = values_of(name, lang)

	Path(target).write_text(json.dumps(values, ensure_ascii=False, indent=1), encoding='utf-8')
	print(f'{target}: {len(values)} values')

	return 0


if __name__ == '__main__':
	sys.exit(main())
