#!/usr/bin/env python3

"""
Dump the values of a message set as a JSON file that the translator works
with.

The file of the JSON holds the keys of the messages (the path of the message
in the nested arrays of the message set) and the texts of the messages. The
file of a language is the file of the English texts with the texts of the
language: the script `tools/apply_translations.py` writes them into the file
of the message set.

Usage:

	python3 tools/dump_message_set.py --lang sk --out /tmp/wacko-tr/sk
	python3 tools/dump_message_set.py --out /tmp/wacko-tr/sk --english
"""

import json
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT / 'tools'))

from scan_untranslated import dump_js, dump_php, flatten  # noqa: E402

SRC = ROOT / 'src'

SETS = {
	'wacko': ('lang/wacko.{lang}.php', 'wacko_translation'),
	'ap': ('admin/lang/ap.{lang}.php', 'ap_translation'),
	'inserts': ('setup/lang/inserts.{lang}.php', 'insert'),
	'installer': ('setup/lang/installer.{lang}.php', 'lang'),
}

# The name of the file of the batch of every message set.
NAMES = {
	'wacko': 'wacko.{lang}.php',
	'ap': 'ap.{lang}.php',
	'inserts': 'inserts.{lang}.php',
	'installer': 'installer.{lang}.php',
	'js': 'wikiedit.{lang}.js',
}


def values_of(setname: str, language: str) -> dict:
	"""The values of the message set of a language."""
	if setname == 'js':
		return flatten(dump_js(SRC / f'js/lang/wikiedit.{language}.js'))

	template, variable = SETS[setname]

	return flatten(dump_php(SRC / template.format(lang=language), variable))


def main() -> int:
	args = sys.argv[1:]
	language = 'en'
	out = ROOT / 'tools'
	english = False

	index = 0
	while index < len(args):
		arg = args[index]

		if arg == '--lang':
			index += 1
			language = args[index]
		elif arg == '--out':
			index += 1
			out = Path(args[index])
		elif arg == '--english':
			english = True

		index += 1

	out.mkdir(parents=True, exist_ok=True)

	for setname in list(SETS) + ['js']:
		values = values_of(setname, language)
		name = NAMES[setname].format(lang=language)

		if english:
			name = NAMES[setname].format(lang='en')

		path = out / (setname + ('.en.json' if english else '.json'))

		path.write_text(
			json.dumps({name: values}, ensure_ascii=False, indent=1) + '\n',
			encoding='utf-8',
		)

		print(f'{path}: {len(values)} values')

	return 0


if __name__ == '__main__':
	sys.exit(main())
