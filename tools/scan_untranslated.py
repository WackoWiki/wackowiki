#!/usr/bin/env python3

"""
Count the placeholders of the message sets of the wiki: the values that are
still English and that are not a technical token.

The exceptions (the values that are the same in every language by their
nature and the keys whose English text is the right text in a language) live
in the file of the fixtures of the test suite, the test of the catalogue
reads the same file.

Usage:

	python3 tools/scan_untranslated.py --count
"""

import json
import subprocess
import sys
from functools import lru_cache
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / 'src'
EXCEPTIONS = ROOT / 'tests' / 'unit' / 'fixtures' / 'translation_exceptions.json'

SETS = {
	'wacko': ('lang/wacko.{lang}.php', 'wacko_translation'),
	'ap': ('admin/lang/ap.{lang}.php', 'ap_translation'),
	'inserts': ('setup/lang/inserts.{lang}.php', 'insert'),
	'installer': ('setup/lang/installer.{lang}.php', 'lang'),
}

# The formats of the dates and the direction of the text are the same in
# every language. The names of the languages are translated: the languages
# that use the name of the language itself keep it (the exceptions of the
# file of the fixtures).


def exceptions() -> dict:
	"""The exceptions of the translation."""
	return json.loads(EXCEPTIONS.read_text(encoding='utf-8'))


def flatten(value, prefix: str = '') -> dict:
	"""The leaves of a nested array."""
	leaves = {}

	if isinstance(value, dict):
		for key, item in value.items():
			leaves.update(flatten(item, prefix + '.' + str(key) if prefix else str(key)))
	elif isinstance(value, list):
		# The keys of the numbers of PHP are the numbers themselves.
		for index, item in enumerate(value):
			leaves.update(flatten(item, prefix + '.' + str(index) if prefix else str(index)))
	else:
		leaves[prefix] = value

	return leaves


def dump_php(path: Path, variable: str) -> dict:
	"""The values of a message set of the wiki."""
	code = (
		'define("IN_WACKO", "wacko");'
		+ 'ini_set("display_errors", "stderr");'
		+ 'include ' + json.dumps(str(SRC / 'config/constants.php')) + ';'
		+ 'include ' + json.dumps(str(path)) + ';'
		+ 'echo json_encode($' + variable + ', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);'
	)

	result = subprocess.run(['php', '-r', code], stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True)

	if result.returncode != 0:
		raise RuntimeError(f'{path}: {result.stderr} {result.stdout}')

	return json.loads(result.stdout)


def dump_js(path: Path) -> dict:
	"""The values of a message set of the browser."""
	code = (
		'const fs = require("fs");'
		+ 'const src = fs.readFileSync(process.argv[1], "utf8");'
		+ 'const lang = eval("(" + src.replace(/^\\s*lang\\s*=\\s*/, "").replace(/;\\s*$/, "") + ")");'
		+ 'console.log(JSON.stringify(lang));'
	)

	result = subprocess.run(['node', '-e', code, str(path)], stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True)

	if result.returncode != 0:
		raise RuntimeError(f'{path}: {result.stderr}')

	return json.loads(result.stdout)


@lru_cache(maxsize=None)
def values_of(name: str, lang: str) -> dict:
	"""The values of a message set of a language."""
	if name == 'js':
		return flatten(dump_js(SRC / f'js/lang/wikiedit.{lang}.js'))

	template, variable = SETS[name]

	return flatten(dump_php(SRC / template.format(lang=lang), variable))


def languages() -> list:
	"""The languages of the wiki."""
	names = set()

	for path in SRC.glob('lang/wacko.*.php'):
		name = path.name[len('wacko.'):-len('.php')]

		if name != 'all':
			names.add(name)

	return sorted(names)


def is_technical(key: str, value, data: dict, language: str = '') -> bool:
	"""Whether a value is the same in every language."""
	if not isinstance(value, str) or value.strip() == '':
		return True

	if value in data['technical']:
		return True

	# A value without a letter is a number, a mark or a format.
	if not any(character.isalpha() for character in value):
		return True

	# The formats of the dates and the direction of the text are the same in
	# every language. The names of the units are the same in the languages
	# that use the international names.
	for prefix, languages in data['same_keys'].items():
		if key.startswith(prefix) and (not languages or language in languages):
			return True

	return key in data['same_values']


def main() -> int:
	args = sys.argv[1:]
	sets = ['wacko', 'ap', 'js', 'inserts', 'installer']
	# The English file is the reference of the message sets: it holds the
	# English text on purpose.
	langs = [lang for lang in languages() if lang != 'en']
	show = False

	index = 0
	while index < len(args):
		arg = args[index]

		if arg == '--set':
			index += 1
			sets = [args[index]]
		elif arg == '--lang':
			index += 1
			langs = [args[index]]
		elif arg == '--show':
			show = True
		index += 1

	data = exceptions()
	identical = data['identical']

	grand_total = 0

	for name in sets:
		english = values_of(name, 'en')
		print(f'== {name}')
		total = 0

		for lang in langs:
			values = values_of(name, lang)
			known = identical.get(name, {})
			same = [
				key for key, value in english.items()
				if key in values and values[key] == value and not is_technical(key, value, data, lang)
				and lang not in known.get(key, [])
			]
			total += len(same)

			print(f'   {lang:6s} {len(same):4d}')

			if show:
				for key in same:
					print(f'        {key} = {english[key]!r}')

		print(f'   ---- {total}')
		grand_total += total

	print(f'grand total: {grand_total}')

	return 0


if __name__ == '__main__':
	sys.exit(main())
