#!/usr/bin/env python3

"""
Check a batch of translations against the files of the message sets.

The script reads a JSON file with the translations (the same format as the
one that `tools/apply_translations.py` reads), loads the values of the file
of the message set and reports the keys whose value is not the value of the
batch. It is the guard of the work of the translator: a value that landed on
the wrong key is reported.

Usage:

	python3 tools/check_translation_batch.py translations.json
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


def path_of(name: str) -> Path:
	"""The file of a message set of a language."""
	if name.startswith('wikiedit.'):
		return SRC / 'js/lang' / name

	for prefix, (template, _) in SETS.items():
		if name.startswith(prefix + '.'):
			lang = name[len(prefix) + 1: -len('.php')]

			return SRC / template.format(lang=lang)

	raise RuntimeError(f'{name}: no file of a message set')


def values_of(name: str) -> dict:
	"""The values of the file of a message set."""
	if name.startswith('wikiedit.'):
		return flatten(dump_js(path_of(name)))

	for prefix, (_, variable) in SETS.items():
		if name.startswith(prefix + '.'):
			return flatten(dump_php(path_of(name), variable))

	raise RuntimeError(f'{name}: no file of a message set')


def main() -> int:
	args = sys.argv[1:]

	if not args:
		print('Usage: python3 tools/check_translation_batch.py translations.json')

		return 1

	batches = json.loads(Path(args[0]).read_text(encoding='utf-8'))
	wrong = 0
	checked = 0

	for name, values in batches.items():
		file_values = values_of(name)

		for key, value in values.items():
			if isinstance(value, list):
				# An array of a message set: the values of the file are flat.
				for index, item in enumerate(value):
					child = f'{key}.{index}'
					checked += 1

					if child not in file_values:
						print(f'{name}: the key {child} is not in the file')
						wrong += 1
					elif file_values[child] != item:
						print(f'{name}: the key {child} holds {file_values[child]!r}, the batch holds {item!r}')
						wrong += 1

				continue

			checked += 1

			if key not in file_values:
				print(f'{name}: the key {key} is not in the file')
				wrong += 1
			elif file_values[key] != value:
				print(f'{name}: the key {key} holds {file_values[key]!r}, the batch holds {value!r}')
				wrong += 1

	print(f'{checked} values checked, {wrong} wrong')

	return 1 if wrong else 0


if __name__ == '__main__':
	sys.exit(main())
