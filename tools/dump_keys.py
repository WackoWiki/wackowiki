#!/usr/bin/env python3

"""
Show the values of a list of keys in every language of a message set.

Usage:

	python3 tools/dump_keys.py <set> <key> [<key> ...]
"""

import json
import subprocess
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


def dump_php(path: Path, variable: str) -> dict:
	code = (
		'define("IN_WACKO", "wacko");'
		+ 'ini_set("display_errors", "stderr");'
		+ 'include ' + json.dumps(str(SRC / 'config/constants.php')) + ';'
		+ 'include ' + json.dumps(str(path)) + ';'
		+ 'echo json_encode($' + variable + ', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);'
	)

	result = subprocess.run(['php', '-r', code], stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True)

	if result.returncode != 0:
		raise RuntimeError(f'{path}: {result.stderr}')

	return json.loads(result.stdout)


def flatten(value, prefix: str = '') -> dict:
	leaves = {}

	if isinstance(value, dict):
		for key, item in value.items():
			leaves.update(flatten(item, prefix + '.' + str(key) if prefix else str(key)))
	else:
		leaves[prefix] = value

	return leaves


def main() -> int:
	name = sys.argv[1]
	keys = sys.argv[2:]

	template, variable = SETS[name]
	prefix = name + '.'
	langs = sorted(
		path.name[len(prefix):-len('.php')]
		for path in (SRC / template.format(lang='*')).parent.glob(prefix + '*.php')
	)

	values = {}

	for lang in langs:
		if lang in ('en', 'all'):
			continue

		values[lang] = flatten(dump_php(SRC / template.format(lang=lang), variable))

	for key in keys:
		print(f'=== {key}')

		for lang in sorted(values):
			if key in values[lang]:
				print(f'    {lang:6s} {values[lang][key]!r}')

	return 0


if __name__ == '__main__':
	sys.exit(main())
