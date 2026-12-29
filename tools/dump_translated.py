#!/usr/bin/env python3

"""
Compare the message sets of the working tree with the message sets of the
commit of the repository: the keys that were English before and that are
translated now.

Usage:

	python3 tools/dump_translated.py [set]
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


def files_of(setname: str) -> list:
	"""The files of the languages of a message set."""
	if setname == 'js':
		return [ROOT / 'src/js/lang' / f'wikiedit.{lang}.js' for lang in languages()]

	template = SETS[setname][0]

	return [ROOT / 'src' / template.format(lang=lang) for lang in languages()]


def english_file_of(setname: str) -> Path:
	"""The English file of a message set."""
	if setname == 'js':
		return ROOT / 'src/js/lang/wikiedit.en.js'

	template = SETS[setname][0]

	return ROOT / 'src' / template.format(lang='en')


def main() -> int:
	args = sys.argv[1:]
	sets = [args[0]] if args else ['wacko', 'ap', 'js', 'inserts', 'installer']

	for setname in sets:
		english = values(setname, english_file_of(setname))
		translated = {}

		for path in files_of(setname):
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

				if before.get(key) == value and now.get(key) != value:
					translated.setdefault(key, []).append(path.name)

		print(f'== {setname}: {len(translated)} keys')

		for key, files in sorted(translated.items()):
			print(f'   {key:44s} {len(files):2d}  {" ".join(files)}')

	return 0


if __name__ == '__main__':
	sys.exit(main())
