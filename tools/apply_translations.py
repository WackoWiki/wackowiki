#!/usr/bin/env python3

"""
Apply translations to the message sets of the wiki.

The script reads a JSON file with the translations:

	{
		"ap.fa.php": {
			"LogCollapse": "بستن",
			...
		}
	}

and writes the values into the files of the message sets. The keys of the
English file are the keys of the language files: a key that is not in the
file is an error.

Usage:

	python3 tools/apply_translations.py translations.json
"""

import json
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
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

	paths = {
		'wacko.': 'lang',
		'ap.': 'admin/lang',
		'inserts.': 'setup/lang',
		'installer.': 'setup/lang',
	}

	for prefix, directory in paths.items():
		if name.startswith(prefix) and name.endswith('.php'):
			return SRC / directory / name

	raise RuntimeError(f'{name}: no file of a message set')


def php_literal(value: str) -> str:
	"""A value of a message set of the wiki as a literal of PHP."""
	if '\n' in value or '\r' in value:
		# A text with a line break: the literal of PHP is a text with the
		# marks of the line break, not a line break itself.
		escaped = value.replace('\\', '\\\\').replace('"', '\\"').replace('$', '\\$')
		escaped = escaped.replace('\r\n', '\\r\\n').replace('\n', '\\n').replace('\r', '\\r')

		return '"' + escaped + '"'

	return "'" + value.replace('\\', '\\\\').replace("'", "\\'") + "'"


def php_array_literal(values: list) -> str:
	"""A list of a message set of the wiki as an array of PHP."""
	items = [php_literal(value) for value in values]

	return '[' + ', '.join(items) + ']'


def js_literal(value: str) -> str:
	"""A value of a message set of the browser as a literal of JavaScript."""
	escaped = value.replace('\\', '\\\\').replace("'", "\\'")
	escaped = escaped.replace('\r\n', '\\r\\n').replace('\n', '\\n').replace('\r', '\\r')

	return "'" + escaped + "'"


def end_of_value(text: str, start: int) -> int:
	"""The end of the value of a key of a message set."""
	depth = 0
	index = start
	quote = None

	while index < len(text):
		character = text[index]

		if quote is not None:
			if character == '\\':
				index += 2
				continue

			if character == quote:
				quote = None
		elif character in ('"', "'"):
			quote = character
		elif character in '([':
			depth += 1
		elif character in ')]':
			depth -= 1
		elif character == ',' and depth == 0:
			return index

		index += 1

	return len(text)


def end_of_array(text: str, start: int) -> int:
	"""The end of the array that starts at the position of its bracket."""
	depth = 0
	index = start
	quote = None

	while index < len(text):
		character = text[index]

		if quote is not None:
			if character == '\\':
				index += 2
				continue

			if character == quote:
				quote = None
		elif character in ('"', "'"):
			quote = character
		elif character == '[':
			depth += 1
		elif character == ']':
			depth -= 1

			if depth == 0:
				return index

		index += 1

	return len(text)


def apply_php(text: str, key: str, value) -> str:
	"""The value of a key in a message set of the wiki."""
	literal = php_array_literal(value) if isinstance(value, list) else php_literal(value)

	pattern = re.compile(r"('" + re.escape(key) + r"'|\"" + re.escape(key) + r"\")(\s*=>\s*)", re.MULTILINE)
	match = pattern.search(text)

	if match is not None:
		start = match.end()
		end = end_of_value(text, start)

		return text[:start] + literal + text[end:]

	if '.' in key:
		parent, child = key.split('.', 1)

		return apply_php_in_array(text, parent, child, literal)

	raise RuntimeError(f'{key}: the key is not in the file')


def apply_php_in_array(text: str, parent: str, child: str, literal: str) -> str:
	"""The value of a key in the array of a key of a message set of the wiki."""
	pattern = re.compile(r"('" + re.escape(parent) + r"'|\"" + re.escape(parent) + r"\")(\s*=>\s*)\[", re.MULTILINE)
	match = pattern.search(text)

	if match is None:
		raise RuntimeError(f'{parent}: the array is not in the file')

	opening = text.index('[', match.end() - 1)
	closing = end_of_array(text, opening)
	block = text[opening:closing]

	inner = re.compile(r"('" + re.escape(child) + r"'|\"" + re.escape(child) + r"\")(\s*=>\s*)", re.MULTILINE)
	inner_match = inner.search(block)

	if inner_match is None:
		raise RuntimeError(f'{parent}.{child}: the key is not in the array')

	start = opening + inner_match.end()
	end = opening + end_of_value(block, inner_match.end())

	return text[:start] + literal + text[end:]


def apply_js(text: str, key: str, value: str) -> str:
	"""The value of a key in a message set of the browser."""
	pattern = re.compile(r"(\b" + re.escape(key) + r"\s*:\s*)", re.MULTILINE)
	match = pattern.search(text)

	if match is None:
		raise RuntimeError(f'{key}: the key is not in the file')

	start = match.end()
	end = end_of_value(text, start)

	return text[:start] + js_literal(value) + text[end:]


def main() -> int:
	if len(sys.argv) < 2:
		print('Usage: python3 tools/apply_translations.py translations.json')

		return 1

	translations = json.loads(Path(sys.argv[1]).read_text(encoding='utf-8'))
	written = 0

	for name, values in translations.items():
		path = path_of(name)
		text = path.read_text(encoding='utf-8')

		for key, value in values.items():
			if name.startswith('wikiedit.'):
				text = apply_js(text, key, value)
			else:
				text = apply_php(text, key, value)

			written += 1

		path.write_text(text, encoding='utf-8')
		print(f'{path}: {len(values)} values')

	print(f'{written} values written')

	return 0


if __name__ == '__main__':
	sys.exit(main())
