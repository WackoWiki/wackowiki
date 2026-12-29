#!/usr/bin/env python3

"""
Build the file of the fixtures that holds the repairs of the translations:
the messages that were wrong in a language and that are right now.

The file of the fixtures holds the current text of every message and the
text that was there before the repair: the test of the catalogue reads the
current text, the script of the verification of the fixes puts the old text
back into the file of the language.

Usage:

	python3 tools/build_corrections_fixture.py
"""

import json
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

SETS = {
	'wacko': ('lang/wacko.{lang}.php', 'wacko_translation'),
	'ap': ('admin/lang/ap.{lang}.php', 'ap_translation'),
	'inserts': ('setup/lang/inserts.{lang}.php', 'insert'),
	'installer': ('setup/lang/installer.{lang}.php', 'lang'),
}


def flatten(value, prefix: str = '') -> dict:
	"""The leaves of a nested array."""
	leaves = {}

	if isinstance(value, dict):
		for key, item in value.items():
			leaves.update(flatten(item, prefix + '.' + str(key) if prefix else str(key)))
	elif isinstance(value, list):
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
		+ 'include ' + json.dumps(str(ROOT / 'src' / 'config/constants.php')) + ';'
		+ 'include ' + json.dumps(str(path)) + ';'
		+ 'echo json_encode($' + variable + ', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);'
	)

	result = subprocess.run(['php', '-r', code], stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True)

	if result.returncode != 0:
		raise RuntimeError(f'{path}: {result.stderr} {result.stdout}')

	return flatten(json.loads(result.stdout))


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

	return flatten(json.loads(result.stdout))


def values(setname: str, file: Path) -> dict:
	"""The values of a message set of a file."""
	if setname == 'js':
		return dump_js(file)

	_, variable = SETS[setname]

	return dump_php(file, variable)


def languages() -> list:
	"""The languages of the wiki."""
	names = set()

	for path in (ROOT / 'src').glob('lang/wacko.*.php'):
		name = path.name[len('wacko.'):-len('.php')]

		if name != 'all':
			names.add(name)

	return sorted(names)


def main() -> int:
	files = {
		'wacko': [ROOT / 'src/lang' / f'wacko.{lang}.php' for lang in languages()],
		'ap': [ROOT / 'src/admin/lang' / f'ap.{lang}.php' for lang in languages()],
		'js': [ROOT / 'src/js/lang' / f'wikiedit.{lang}.js' for lang in languages()],
		'inserts': [ROOT / 'src/setup/lang' / f'inserts.{lang}.php' for lang in languages()],
		'installer': [ROOT / 'src/setup/lang' / f'installer.{lang}.php' for lang in languages()],
	}

	english_files = {
		'wacko': ROOT / 'src/lang/wacko.en.php',
		'ap': ROOT / 'src/admin/lang/ap.en.php',
		'js': ROOT / 'src/js/lang/wikiedit.en.js',
		'inserts': ROOT / 'src/setup/lang/inserts.en.php',
		'installer': ROOT / 'src/setup/lang/installer.en.php',
	}

	corrections = {}

	for setname, paths in files.items():
		english = values(setname, english_files[setname])

		for path in paths:
			relative = str(path.relative_to(ROOT))

			result = subprocess.run(
				['git', 'show', 'HEAD:' + relative],
				cwd=ROOT, stdout=subprocess.PIPE, stderr=subprocess.PIPE, text=True,
			)

			if result.returncode != 0:
				continue

			before_file = Path('/tmp/head_one' + path.suffix)
			before_file.write_text(result.stdout, encoding='utf-8')
			before = values(setname, before_file)
			now = values(setname, path)

			for key, value in english.items():
				if not isinstance(value, str) or not value.strip():
					continue

				old = before.get(key)
				new = now.get(key)

				# The repair of a translation: the text of the language was
				# the English text.
				if old == value and new != value:
					continue

				# The repair of a wrong translation: the text of the language
				# was another text.
				if old is None or new is None or old == new:
					continue

				corrections.setdefault(relative, {})[key] = {
					'value': new,
					'old': old,
				}

	target = ROOT / 'tests/unit/fixtures/translation_corrections.json'
	target.write_text(
		json.dumps(dict(sorted(corrections.items())), ensure_ascii=False, indent='\t') + '\n',
		encoding='utf-8',
	)

	count = sum(len(messages) for messages in corrections.values())

	print(f'{count} repairs in {len(corrections)} files of the languages')

	return 0


if __name__ == '__main__':
	sys.exit(main())
