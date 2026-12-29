#!/usr/bin/env python3

"""
Convert the names of the test tree to snake_case.

The names of the functions, the properties and the variables of the tests are
written in camel case. The rule of the repository is snake_case, so the names
are converted.

The names that a framework, an interface or the production code mandates keep
their spelling: the lifecycle of PHPUnit (`setUp()`, `tearDown()`), the methods
of `ArrayAccess` (`offsetGet()` and its siblings) and the methods of the visitor
of the parser (`enterNode()`). The test methods keep the `test` prefix that
PHPUnit requires and their descriptive part is snake_case as well. The article
`the` is omitted from the words of every function name because it adds no
meaning and only makes the names longer.

Usage:

	python3 tools/snake_case_tests.py --check
	python3 tools/snake_case_tests.py
"""

import argparse
import ast
import json
import re
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

TESTS = ROOT / 'tests'

SCAN = ROOT / 'tools' / 'scan_camel_case.php'

# the names that the frameworks, the interfaces or the production code mandate
KEEP = {
	# the lifecycle of PHPUnit
	'setUp',
	'tearDown',
	# the methods of ArrayAccess
	'offsetExists',
	'offsetGet',
	'offsetSet',
	'offsetUnset',
	# the visitor of the parser
	'enterNode',
	'leaveNode',
	# the methods of the production code
	'deleteLocal',
	'setLocal',
	'toArray',
}

CAMEL = re.compile(r'^[a-z][A-Za-z0-9]*[A-Z][A-Za-z0-9]*$')

TEST_REFERENCE = re.compile(
	r'(?<![\w$])(?:test[A-Z][A-Za-z0-9_]*|test_[a-z0-9_]+)(?![\w$])'
)

TEXT_SUFFIXES = {'.json', '.md', '.php', '.py', '.tpl', '.xml'}

# the names that need a different target because a name of the production code
# already occupies the target
FUNCTION_OVERRIDES = {
	# the method of the production code is protected and cannot be overridden
	'setup_the_mailer': 'setup_mailer_for_test',
}

# the collisions that have been looked at and that are harmless
ACCEPTED = {
	# the helper of the test and the key of the configuration live on
	# different objects: the name of the helper may be the same
	('tests/unit/cases/AdminMaintenanceTest.php', 'enableEmail'),
}


def snake_case(name: str) -> str:
	"""Convert a camel case name to snake case."""
	separated = re.sub(r'(.)([A-Z][a-z]+)', r'\1_\2', name)
	separated = re.sub(r'([a-z0-9])([A-Z])', r'\1_\2', separated)

	return re.sub(r'_+', '_', separated).strip('_').lower()


def remove_article(name: str) -> str:
	"""Remove the article "the" from the words of a name."""
	return '_'.join(word for word in name.split('_') if word != 'the')


def snake_case_test(name: str) -> str:
	"""Convert the descriptive part of the name of a test to snake case."""
	converted = 'test_' + snake_case(name[len('test'):])

	# the spellings of the products and of the protocols are words of their own
	converted = converted.replace('_sq_lite', '_sqlite')
	converted = converted.replace('_postgre_sql', '_postgresql')

	return remove_article(converted)


def scan() -> dict:
	"""Ask the scanner of PHP for the names of the test tree."""
	result = subprocess.run(
		['php', str(SCAN), str(TESTS)],
		cwd=ROOT,
		stdout=subprocess.PIPE,
		stderr=subprocess.PIPE,
		check=True,
	)

	return json.loads(result.stdout)


def files() -> list[Path]:
	"""The text files of the test tree."""
	return sorted(
		path for path in TESTS.rglob('*')
		if path.is_file() and path.suffix.lower() in TEXT_SUFFIXES
	)


def scan_references(paths: list[Path]) -> dict[str, list[str]]:
	"""Find the names of tests and the functions of Python in the test tree."""
	references: dict[str, list[str]] = {}

	for path in paths:
		text = path.read_text(encoding='utf-8')

		for match in TEST_REFERENCE.finditer(text):
			name = match.group(0)
			references.setdefault(name, []).append(f'{path}:{text.count(chr(10), 0, match.start()) + 1}')

		if path.suffix.lower() != '.py':
			continue

		tree = ast.parse(text, filename=str(path))

		for node in ast.walk(tree):
			if isinstance(node, (ast.FunctionDef, ast.AsyncFunctionDef)):
				references.setdefault(node.name, []).append(f'{path}:{node.lineno}')

	return references


def build(names: dict, omit_article: bool = False) -> dict:
	"""The map of the names that are to be converted."""
	converted = {}

	for name in names:
		bare = name.lstrip('$')

		if bare.startswith('test') and len(bare) > len('test') and bare[len('test')].isupper():
			converted[bare] = snake_case_test(bare)
			continue

		if bare in FUNCTION_OVERRIDES:
			converted[bare] = FUNCTION_OVERRIDES[bare]
			continue

		if (bare.startswith('test') and not bare.startswith('test_')) or bare in KEEP:
			continue

		if CAMEL.match(bare):
			new = snake_case(bare)
			converted[bare] = remove_article(new) if omit_article else new
			continue

		if omit_article:
			shortened = remove_article(bare)

			if shortened != bare:
				converted[bare] = shortened

	return converted


def check_collisions(converted: dict, identifiers: dict) -> list[str]:
	"""Look for the names that would collide with a name that already exists.

	The names that live inside a string (the columns of a query for example)
	do not collide: the scanner of PHP does not report them.
	"""
	problems = []

	for file, names in identifiers.items():
		path = Path(file)

		for name, new in converted.items():
			if name == new:
				continue

			if (str(path.relative_to(ROOT)), name) in ACCEPTED:
				continue

			# a variable collides with a variable
			if '$' + new in names['variables'] and '$' + name in names['variables']:
				problems.append(f'{path.relative_to(ROOT)}: ${name} and ${new}')

			# a function or a property collides with a name of the file
			if new in names['strings'] and name in names['strings']:
				problems.append(f'{path.relative_to(ROOT)}: {name} and {new}')

			if new in names['properties'] and name in names['properties']:
				problems.append(f'{path.relative_to(ROOT)}: ->{name} and ->{new}')

	return problems


def convert(path: Path, converted: dict) -> bool:
	"""Convert the names of a file."""
	text = path.read_text(encoding='utf-8')
	original = text

	# the variables
	for name, new in sorted(converted.items(), key=lambda item: -len(item[0])):
		text = re.sub(r'\$' + re.escape(name) + r'(?![\w])', '$' + new, text)

	# the properties
	for name, new in sorted(converted.items(), key=lambda item: -len(item[0])):
		text = re.sub(r'->' + re.escape(name) + r'(?![\w])', '->' + new, text)

	# the functions
	for name, new in sorted(converted.items(), key=lambda item: -len(item[0])):
		text = re.sub(
			r'(?<![\w$])' + re.escape(name) + r'(?![\w$])',
			new,
			text
		)

	if text != original:
		path.write_text(text, encoding='utf-8')

		return True

	return False


def main() -> int:
	parser = argparse.ArgumentParser()
	parser.add_argument('--check', action='store_true')
	arguments = parser.parse_args()

	names = scan()
	paths = files()
	references = scan_references(paths)

	for name, locations in references.items():
		names['functions'].setdefault(name, []).extend(locations)

	converted = {}
	converted.update(build(names['functions'], omit_article=True))
	converted.update(build(names['properties']))
	converted.update(build(names['variables']))

	problems = check_collisions(converted, names['identifiers'])

	if problems:
		print('The names that would collide:')

		for problem in problems:
			print('  ' + problem)

		return 1

	print(f'{len(converted)} names are converted in {len(paths)} files.')

	if arguments.check:
		return 0

	changed = 0

	for path in paths:
		if convert(path, converted):
			changed += 1

	print(f'{changed} files were changed.')

	return 0


if __name__ == '__main__':
	raise SystemExit(main())
