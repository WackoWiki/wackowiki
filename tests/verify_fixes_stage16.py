#!/usr/bin/env python3

"""
Verification of the fixes of the stage 16 of the plan of the tests.

The stage 16 is the stage of the strict analysis: the analyser of PHP reaches
the whole wiki (src) with the level 8, the level that knows the types of the
values that live in the arrays and the types of the arguments that the
methods receive. Every finding of the analyser is therefore a fix of the
stage, and every fix of the stage is guarded by the analyser itself: the
script takes every fix one after the other, undoes it in the working tree,
runs the analyser on the files of the fix and expects it to report the
defect again. A fix whose defect is not reported any more guards nothing.

A few fixes are not defects of the analyser but defects of the contract of
a method and of the behaviour of the wiki: they are guarded by a test of the
suite. The script undoes them in the same way and expects the test of the
fix to fail.

The files of the working tree are restored in every case, also when the
analyser fails in an unexpected way.

Usage:

	python3 tests/verify_fixes_stage16.py
"""

import json
import re
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPSTAN = ROOT / 'src' / 'vendor' / 'bin' / 'phpstan'
PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'


def message_files(directory: str, prefix: str, suffix: str = '.php') -> list:
	"""The message files of the languages of a message set (without English)."""
	files = []

	for path in sorted((ROOT / directory).glob(prefix + '.*' + suffix)):
		# The English file holds the keys of the message set, the file of the
		# resources holds the messages that are the same in every language.
		if path.name in (prefix + '.en' + suffix, prefix + '.all' + suffix):
			continue

		files.append(str(path.relative_to(ROOT)))

	return files


# The languages that the wiki speaks now: they were added to the wiki with
# their own message sets.
NEW_LANGUAGES = [
	'be', 'ka', 'kk', 'sk', 'sl',
	'uz', 'az', 'kn', 'ms', 'ml', 'si', 'te', 'mr', 'mg',
	'af', 'ca', 'gl',
	'sq', 'lt', 'lv', 'mk', 'is', 'eu', 'km', 'ku',
]


def new_language_files(directory: str, prefix: str, suffix: str = '.php') -> list:
	"""The message files of the languages that the wiki speaks now."""
	return [
		str((ROOT / directory / (prefix + '.' + language + suffix)).relative_to(ROOT))
		for language in NEW_LANGUAGES
	]


def language_name_files(reference: bool = True) -> list:
	"""The files that hold the names of the languages of the wiki.

	The English file is the reference of the names: a fix that is undone in
	the reference file alone shortens the list of the languages and hides the
	defect. The parameter tells whether the reference belongs to the list.
	"""
	files = []

	for path in sorted((ROOT / 'src/lang').glob('wacko.*.php')):
		# The file of the resources holds the messages that are the same in
		# every language, it has no name of a language.
		if path.name == 'wacko.all.php':
			continue

		if not reference and path.name == 'wacko.en.php':
			continue

		files.append(str(path.relative_to(ROOT)))

	# The installer holds the names of the languages in the language itself.
	files.append('src/setup/lang/installer.all.php')

	return files


def language_files_of_wiki() -> list:
	"""The files of the message set of the wiki of every language of the wiki."""
	files = []

	for path in sorted((ROOT / 'src/lang').glob('wacko.*.php')):
		# The file of the resources holds the messages that are the same in
		# every language, it has no scheme of a language.
		if path.name == 'wacko.all.php':
			continue

		files.append(str(path.relative_to(ROOT)))

	return files


def english_values(file: str, keys: list) -> dict:
	"""The English texts of the messages of a message set."""
	text = (ROOT / file).read_text(encoding='utf-8')
	values = {}

	for key in keys:
		match = re.search(r"('" + re.escape(key) + r"'\s*=>\s*)('(?:[^'\\]|\\.)*')", text)

		if match is None:
			raise ValueError(f'the message set {file} holds no message {key}')

		values[key] = match.group(2)

	return values


def replace_values(text: str, values: dict) -> str:
	"""Replace the texts of the messages with the English texts."""
	for key, value in values.items():
		text, count = re.subn(
			r"('" + re.escape(key) + r"'\s*=>\s*)('(?:[^'\\]|\\.)*')",
			lambda match: match.group(1) + value,
			text,
			count=1,
		)

	return text


def javascript_values(file: str, keys: list) -> dict:
	"""The English texts of the messages of the message set of the browser."""
	text = (ROOT / file).read_text(encoding='utf-8')
	values = {}

	for key in keys:
		match = re.search(
			r"^\s*" + re.escape(key) + r"\s*:\s*('(?:[^'\\]|\\.)*')",
			text,
			re.MULTILINE,
		)

		if match is None:
			raise ValueError(f'the message set {file} holds no message {key}')

		values[key] = match.group(1)

	return values


def replace_javascript_values(text: str, values: dict) -> str:
	"""Replace the texts of the messages of the browser with the English texts."""
	for key, value in values.items():
		text, count = re.subn(
			r"^(\s*" + re.escape(key) + r"\s*:\s*)('(?:[^'\\]|\\.)*')",
			lambda match: match.group(1) + value,
			text,
			count=1,
			flags=re.MULTILINE,
		)

	return text


def literal(value: str) -> str:
	"""The text of a message as a literal of PHP or of JavaScript."""
	return "'" + value.replace('\\', '\\\\').replace("'", "\\'") + "'"


def marks_of_line_breaks(file: str, keys: list) -> list:
	"""The pairs of texts that put the marks of a line break back into a file.

	A message that holds the marks of a line break ("\\n") shows them in the
	interface instead of the line break itself. The pairs hold the text of the
	message as it is now (the text with the line break) and the text of the
	message as it was before the repair (the text with the marks).
	"""
	text = (ROOT / file).read_text(encoding='utf-8')
	pairs = []

	for key in keys:
		match = re.search(
			r"('" + re.escape(key) + r"'\s*=>\s*)(" + VALUE + ")",
			text,
			re.MULTILINE,
		)

		if match is None:
			raise ValueError(f'the file {file} holds no message {key}')

		marks = decode_value(match.group(2)).replace('\n', '\\n').replace('\t', '\\t')

		pairs.append((match.group(0), match.group(1) + literal(marks)))

	return pairs


def marks_of_line_breaks_javascript(file: str, keys: list) -> list:
	"""The pairs of texts that put the marks of a line break back into a file of the browser."""
	text = (ROOT / file).read_text(encoding='utf-8')
	pairs = []

	for key in keys:
		match = re.search(
			r"^(\s*" + re.escape(key) + r"\s*:\s*)('(?:[^'\\]|\\.)*')",
			text,
			re.MULTILINE,
		)

		if match is None:
			raise ValueError(f'the file {file} holds no message {key}')

		marks = match.group(2).replace('\\n', '\\\\n').replace('\\t', '\\\\t')

		pairs.append((match.group(0), match.group(1) + marks))

	return pairs


def message_of_a_file(file: str, key: str, broken: str) -> list:
	"""The pair of texts that put a message with the marks of a line break back into a file.

	The parameter "broken" is the text of the message as it was before the
	repair: the marks of the line break are the two characters "\\n".
	"""
	text = (ROOT / file).read_text(encoding='utf-8')
	match = re.search(
		r"^.*('" + re.escape(key) + r"'\s*=>\s*)(" + VALUE + r")(,?)$",
		text,
		re.MULTILINE,
	)

	if match is None:
		raise ValueError(f'the file {file} holds no message {key}')

	return [(match.group(0), match.group(1) + broken + match.group(3))]


# The text of a message: a literal of PHP or of JavaScript, or a text of
# literals that the language joins with a dot.
VALUE = r"(?:'(?:[^'\\]|\\.)*'|\"(?:[^\"\\]|\\.)*\")(?:\s*\.\s*(?:'(?:[^'\\]|\\.)*'|\"(?:[^\"\\]|\\.)*\"))?"

# The escape sequences of a literal of PHP with double quotes.
ESCAPES = {
	'n': '\n',
	't': '\t',
	'r': '\r',
	'v': '\v',
	'f': '\f',
	'\\': '\\',
	'$': '$',
	'"': '"',
}


def decode_literal(text: str) -> str:
	"""The text of a literal of PHP or of JavaScript."""
	if text.startswith("'"):
		return re.sub(r"\\(['\\])", r"\1", text[1:-1])

	body = text[1:-1]
	decoded = []
	index = 0

	while index < len(body):
		character = body[index]

		if character == '\\' and index + 1 < len(body):
			next_character = body[index + 1]

			if next_character in ESCAPES:
				decoded.append(ESCAPES[next_character])
				index += 2

				continue

		decoded.append(character)
		index += 1

	return ''.join(decoded)


def decode_value(expression: str) -> str:
	"""The text of the expression of a message."""
	parts = re.findall(r"'(?:[^'\\]|\\.)*'|\"(?:[^\"\\]|\\.)*\"", expression)

	return ''.join(decode_literal(part) for part in parts)


def element_spans(text: str) -> list:
	"""The places of the elements of a list of literals."""
	spans = []
	start = 0
	in_string = False
	escaped = False

	for index, character in enumerate(text):
		if in_string:
			if escaped:
				escaped = False
			elif character == '\\':
				escaped = True
			elif character == "'":
				in_string = False

			continue

		if character == "'":
			in_string = True

			continue

		if character == ',':
			spans.append((start, index))
			start = index + 1

	spans.append((start, len(text)))

	return spans


def replace_list_element(text: str, parent: str, index: int, repair: dict) -> str:
	"""Put the text that was there before the repair back into a list."""
	match = re.search(r"('" + re.escape(parent) + r"'\s*=>\s*\[)([^\[\]]*)\]", text)

	if match is None:
		raise ValueError(f'the file holds no list {parent}')

	content = match.group(2)
	spans = element_spans(content)
	keyed_pattern = r"^((?:'|\")?" + str(index) + r"(?:'|\")?\s*=>\s*)(" + VALUE + r")$"
	found = None

	for position, (start, end) in enumerate(spans):
		trimmed = content[start:end].strip()
		keyed = re.match(keyed_pattern, trimmed)

		if keyed is not None:
			found = (position, start, end, keyed)

			break

	if found is None:
		# A list without keys: the number of the element is its place.
		if index >= len(spans):
			raise ValueError(f'the list {parent} holds no element {index}')

		position = index
		start, end = spans[position]
		trimmed = content[start:end].strip()
		keyed = None
	else:
		position, start, end, keyed = found

	if keyed is not None:
		if decode_value(keyed.group(2)) != repair['value']:
			raise ValueError(f'the list {parent} holds no element {index} with the text of the repair')

		replacement = keyed.group(1) + literal(repair['old'])
	elif decode_value(trimmed) == repair['value']:
		replacement = literal(repair['old'])
	else:
		raise ValueError(f'the list {parent} holds no element {index} with the text of the repair')

	offset = start + (len(content[start:end]) - len(content[start:end].lstrip()))
	content = content[:offset] + replacement + content[offset + len(trimmed):]

	return text[:match.start()] + match.group(1) + content + ']' + text[match.end():]


def replace_corrections(text: str, corrections: dict, javascript: bool) -> str:
	"""Put the texts that were there before the repair back into a file."""
	for key, repair in corrections.items():
		name = key.split('.')[-1]
		parent = key.split('.')[0] if '.' in key else ''

		if parent != '' and name.isdigit():
			text = replace_list_element(text, parent, int(name), repair)

			continue

		if javascript:
			pattern = r"^(\s*" + re.escape(name) + r"\s*:\s*)(" + VALUE + ")"
		else:
			pattern = r"('" + re.escape(name) + r"'\s*=>\s*)(" + VALUE + ")"

		matched = False

		for match in re.finditer(pattern, text, re.MULTILINE):
			if decode_value(match.group(2)) != repair['value']:
				continue

			text = text[:match.start()] + match.group(1) + literal(repair['old']) + text[match.end():]
			matched = True

			break

		if not matched:
			raise ValueError(f'the file holds no message {key} with the text of the repair')

	return text


def corrections_of(setname: str) -> dict:
	"""The repairs of the translations of a message set."""
	corrections = json.loads(
		(ROOT / 'tests/unit/fixtures/translation_corrections.json').read_text(encoding='utf-8')
	)
	files = {
		'wacko': 'src/lang/',
		'ap': 'src/admin/lang/',
		'js': 'src/js/lang/',
		'inserts': 'src/setup/lang/inserts.',
		'installer': 'src/setup/lang/installer.',
	}
	known = {}

	for file, messages in corrections.items():
		if setname == 'wacko' and file.startswith(files['wacko']) and 'admin' not in file:
			known[file] = messages
		elif setname == 'ap' and file.startswith(files['ap']):
			known[file] = messages
		elif setname == 'js' and file.startswith(files['js']):
			known[file] = messages
		elif setname == 'inserts' and file.startswith(files['inserts']):
			known[file] = messages
		elif setname == 'installer' and file.startswith(files['installer']):
			known[file] = messages

	return known


FIXES = [
	{
		'name': 'the message of the wiki is a text',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\tfunction _t(string $name, string|int $lang = ''): string\n",
				"\tfunction _t($name, $lang = '')\n",
			),
			(
				"\t * @param string\t\t\t$name\tName of the message\n"
					"\t * @param string|int\t\t$lang\tLanguage code, SYSTEM_LANG for the language of the system\n",
				'',
			),
			(
				"\t * @return string\tThe message of the wiki, an empty string when the\n"
					"\t *\t\t\t\t\twiki knows no message of that name\n",
				'',
			),
		],
		'finding': 'Method Wacko::_t() has parameter $name with no type specified.',
	},
	{
		'name': 'the message set of the wiki is a set',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\tfunction _t_set(string $name, string|int $lang = ''): array\n",
				"\tfunction _t_set($name, $lang = '')\n",
			),
			(
				"\t * @param string\t\t\t$name\tName of the message set\n"
					"\t * @param string|int\t\t$lang\tLanguage code, SYSTEM_LANG for the language of the system\n",
				'',
			),
			(
				"\t * @return array<mixed>\tThe message set of the wiki, an empty array when the\n"
					"\t *\t\t\t\t\t\twiki knows no message set of that name\n",
				'',
			),
		],
		'finding': 'Method Wacko::_t_set() has parameter $name with no type specified.',
	},
	{
		'name': 'the administrator of the wiki is a yes or a no',
		'file': 'src/class/wacko.php',
		'fixed': "\tfunction is_admin(): bool\n"
				"\t{\n"
				"\t\tif (isset($this->sess->admin_it_is))\n"
				"\t\t{\n"
				"\t\t\treturn (bool) $this->sess->admin_it_is;\n"
				"\t\t}\n",
		'broken': "\tfunction is_admin(): int\n"
				"\t{\n"
				"\t\tif (isset($this->sess->admin_it_is))\n"
				"\t\t{\n"
				"\t\t\treturn (bool) $this->sess->admin_it_is;\n"
				"\t\t}\n",
		'finding': 'Method Wacko::is_admin() should return int but returns bool.',
	},
	{
		'name': 'the page of the request is a row of the pages',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\t/**\n"
					"\t * The page of the request.\n"
					"\t *\n"
					"\t * The row of the page is empty when the request has no page: the\n"
					"\t * core works outside of a page request as well (the menu of the wiki,\n"
					"\t * the actions and the panel of the administration).\n"
					"\t *\n"
					"\t * @var array<string, mixed>\n"
					"\t */\n"
					"\tpublic array $page = [];\t\t\t\t\t\t// requested page\n",
				"\t/**\n"
					"\t * The page of the request.\n"
					"\t *\n"
					"\t * The row of the page is empty when the request has no page: the\n"
					"\t * core works outside of a page request as well (the menu of the wiki,\n"
					"\t * the actions and the panel of the administration).\n"
					"\t *\n"
					"\t */\n"
					"\tpublic $page = [];\t\t\t\t\t\t// requested page\n",
			),
		],
		'finding': 'Property Wacko::$page has no type specified.',
	},
	{
		'name': 'the name of the page of the request is a text',
		'file': 'src/class/wacko.php',
		'fixed': "\tpublic string $tag = '';\n",
		'broken': "\tpublic $tag = '';\n",
		'finding': 'Property Wacko::$tag has no type specified.',
	},
	{
		'name': 'the page of the wiki knows the flags of its cache',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\tfunction load_page(string $tag, ?int $page_id = 0, ?int $revision_id = null, "
					"?bool $cache = LOAD_CACHE, ?bool $metadata_only = LOAD_ALL, bool $deleted = false): ?array\n",
				"\tfunction load_page($tag, $page_id = 0, $revision_id = null, "
					"$cache = LOAD_CACHE, $metadata_only = LOAD_ALL, $deleted = false): ?array\n",
			),
			(
				"\t* @param string\t\t$tag\t\t\tPage tag\n"
					"\t* @param int\t\t\t$page_id\n"
					"\t* @param int\t\t\t$revision_id\n"
					"\t* @param bool\t\t$cache\t\t\tIf LOAD_CACHE then tries to load page from cache, if LOAD_NOCACHE - then doesn't.\n"
					"\t* @param bool\t\t$metadata_only\tIf LOAD_ALL loads all page fields including page body, if LOAD_META - only page_meta fields.\n"
					"\t* @param bool\t\t$deleted\n",
				'',
			),
			(
				"\t* @return array<string, mixed>|null\tLoaded page\n",
				'',
			),
		],
		'finding': 'Method Wacko::load_page() has parameter $tag with no type specified.',
	},
	{
		'name': 'the rights of the pages are preloaded with or without a privilege',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\tfunction preload_acl(array $page_ids, ?array $privileges = ['read']): void\n",
				"\tfunction preload_acl($page_ids, $privileges = ['read']): void\n",
			),
			(
				"\t * @param list<int>\t\t$page_ids\n"
					"\t * @param list<string>|null\t$privileges\tThe privileges to preload, null for all of them\n",
				'',
			),
		],
		'finding': 'Method Wacko::preload_acl() has parameter $page_ids with no type specified.',
	},
	{
		'name': 'the section that the body does not have is nothing',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\tfunction get_section(string $body, int $section_id): ?array\n",
				"\tfunction get_section($body, $section_id): ?array\n",
			),
			(
				"\t * @param string\t$body\t\t\tWikitext to look in\n"
					"\t * @param int\t\t$section_id\t\tSection identifier\n",
				'',
			),
			(
				"\t * @return array{h: int|string, title: string, close?: string, body: string}|null\t"
					"The section with [level, title, body] of the requested section.\n",
				'',
			),
		],
		'finding': 'Method Wacko::get_section() has parameter $body with no type specified.',
	},
	{
		'name': 'the core remembers the record of a file',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\tfunction cache_file(array $file): void\n",
				"\tfunction cache_file($file): void\n",
			),
			(
				"\t * @param array<string, mixed>\t$file\tThe record of the file.\n",
				'',
			),
		],
		'finding': 'Method Wacko::cache_file() has parameter $file with no type specified.',
	},
	{
		'name': 'the core knows the difference of the size of the versions',
		'file': 'src/class/wacko.php',
		'pairs': [
			(
				"\tfunction revision_deltas(array $revisions): array\n",
				"\tfunction revision_deltas($revisions): array\n",
			),
			(
				"\t * @param list<array<string, mixed>>\t$revisions\tThe versions of the page, the newest one first.\n",
				'',
			),
			(
				"\t * @return array<int, int>\t\t\t\t\t\t\tThe difference of the size of every version.\n",
				'',
			),
		],
		'finding': 'Method Wacko::revision_deltas() has parameter $revisions with no type specified.',
	},
	{
		'name': 'the messages of the wiki know whether they are shown',
		'file': 'src/class/wacko.php',
		'fixed': "\t * @return ($show is true ? null : list<array{string, string}>)",
		'broken': "\t * @return null|list<array{string, string}>",
		# The caller reads the messages of the wiki: the defect shows itself
		# there.
		'paths': ['theme/default/appearance/header.php'],
		'finding': 'Argument of an invalid type list<array<int, string>>|null supplied for foreach',
	},
	{
		'name': 'the date of the wiki hands the day and the time back',
		'file': 'src/class/wacko.php',
		'fixed': "\t * @param-out string $date\tThe date of the timestamp.\n"
				"\t * @param-out string $time\tThe time of the timestamp.\n",
		'broken': "\t * @param-out string $date\tThe date of the timestamp.\n",
		# The caller reads the time of the timestamp: the defect shows itself
		# there.
		'paths': ['action/changes.php'],
		'finding': 'Parameter #3 $text of method Wacko::compose_link_to_page() expects string, string|null given.',
	},

	#
	# The data layer knows the types of its answers
	#

	{
		'name': 'the data layer knows the row that it reads',
		'file': 'src/class/dbal.php',
		'pairs': [
			(
				"\tfunction load_single(string $query, bool $docache = false): ?array\n",
				"\tfunction load_single(string $query, bool $docache = false)\n",
			),
			(
				"\t * @return array<string, mixed>|null\tThe row, null when the query has no rows.\n",
				'',
			),
		],
		# The data layer names the type of the row that it answers: the
		# analyser reports the missing type of the method when the fix is
		# undone. The interface of the queue of the mails names the type too:
		# the analyser words the defect of the covariance then.
		'finding': [
			'Method Dbal::load_single() has no return type specified.',
			'Return type mixed of method Dbal::load_single() is not covariant',
		],
	},
	{
		'name': 'the data layer knows the list that it reads',
		'file': 'src/class/dbal.php',
		'pairs': [
			(
				"\tfunction load_all(string $query, bool $docache = false): array\n",
				"\tfunction load_all(string $query, bool $docache = false)\n",
			),
			(
				"\t * @return list<array<string, mixed>>\tThe rows of the query.\n",
				'',
			),
		],
		# The data layer names the type of the rows that it answers: the
		# analyser reports the missing type of the method when the fix is
		# undone. The interface of the queue of the mails names the type too:
		# the analyser words the defect of the covariance then.
		'finding': [
			'Method Dbal::load_all() has no return type specified.',
			'Return type mixed of method Dbal::load_all() is not covariant',
		],
	},
	{
		'name': 'the data layer owns the configuration of the wiki',
		'file': 'src/class/dbal.php',
		'pairs': [
			(
				"\tprotected array $config = [];\n",
				"\tprotected $config = [];\n",
			),
			(
				"\t * @var array<string, mixed>\n",
				'',
			),
		],
		'finding': 'Property Dbal::$config has no type specified.',
	},

	#
	# The helpers of the wiki know the types of their answers
	#

	{
		'name': 'the path of a file of the wiki is a text',
		'file': 'src/class/ut.php',
		'pairs': [
			(
				"\tstatic function file_path(string|array $first = [], string ...$rest): string\n",
				"\tstatic function file_path($first = [], ...$rest)\n",
			),
			(
				"\t * @param string|list<string>\t$first\t\tThe first part of the path (or the list of the parts).\n"
					"\t * @param string\t\t\t\t...$rest\tThe other parts of the path.\n",
				'',
			),
		],
		'finding': 'Method Ut::file_path() has parameter $first with no type specified.',
	},
	{
		'name': 'the path of the parts of the wiki knows that it may fail',
		'file': 'src/class/ut.php',
		'pairs': [
			(
				"\tstatic function join_path(string|array|false $first = [], string|false ...$rest): string|false\n",
				"\tstatic function join_path($first = [], ...$rest)\n",
			),
			(
				"\t * @param string|list<string>|false\t$first\t\tThe first part of the path (or the list of the parts).\n"
					"\t * @param string|false\t\t\t\t...$rest\tThe other parts of the path.\n",
				'',
			),
		],
		'finding': 'Method Ut::join_path() has parameter $first with no type specified.',
	},
	{
		'name': 'the size of a picture knows the shape of its answer',
		'file': 'src/class/ut.php',
		'pairs': [
			(
				"\tstatic function get_image_dimensions(string $path): array|false\n",
				"\tstatic function get_image_dimensions($path)\n",
			),
			(
				"\t * @param string\t$path\tThe name of the file of the image.\n",
				'',
			),
			(
				"\t * @return array{width: int, height: int, type: int|string}|false\t"
					"The size of the image, false when the file is not an image.\n",
				'',
			),
		],
		'finding': 'Method Ut::get_image_dimensions() has parameter $path with no type specified.',
	},
	{
		'name': 'the replacement of the placeholders knows the types of its values',
		'file': 'src/class/ut.php',
		'pairs': [
			(
				"\tstatic function perc_replace(string $text = '', mixed ...$values): string\n",
				"\tstatic function perc_replace($text = '', ...$values)\n",
			),
			(
				"\t * @param string\t$text\t\tThe text that holds the placeholders.\n"
					"\t * @param mixed\t...$values\tThe values of the placeholders.\n",
				'',
			),
		],
		'finding': 'Method Ut::perc_replace() has no return type specified.',
	},
	{
		'name': 'the random number knows when the range of the bounds overflows',
		'file': 'src/class/ut.php',
		'fixed': "\t\t// The range between the two bounds is too big for the integer of\n"
				"\t\t// PHP when the subtraction of the bounds overflows: every byte of\n"
				"\t\t// the integer is random then.\n"
				"\t\tif ($min < 0 && $max > PHP_INT_MAX + $min)\n"
				"\t\t{\n"
				"\t\t\t$bytes = PHP_INT_SIZE;\n"
				"\t\t\t$mask = ~0;\n"
				"\t\t\t$valueShift = 0;\n"
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t$range = $max - $min;\n"
				"\n"
				"\t\t\tif ($range == 0)\n"
				"\t\t\t{\n"
				"\t\t\t\treturn $min;\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t$bits = $bytes = $mask = 0;\n",
		'broken': "\t\t$range = $max - $min;\n"
				"\n"
				"\t\tif ($range == 0)\n"
				"\t\t{\n"
				"\t\t\treturn $min;\n"
				"\t\t}\n"
				"\n"
				"\t\tif (!is_int($range))\n"
				"\t\t{\n"
				"\t\t\t$bytes = PHP_INT_SIZE;\n"
				"\t\t\t$mask = ~0;\n"
				"\t\t\t$valueShift = 0;\n"
				"\t\t}\n"
				"\t\telse\n"
				"\t\t{\n"
				"\t\t\t$bits = $bytes = $mask = 0;\n",
		'finding': 'Call to function is_int() with int',
	},
	{
		'name': 'the parts of a path are texts',
		'file': 'src/class/ut.php',
		'fixed': "\t\t\telse if (!($part === '' || $part === '.'))\n",
		'broken': "\t\t\telse if (!($part === '' || $part === '.' || $part === null || $part === false))\n",
		'finding': 'Strict comparison using === between non-empty-string and false will always evaluate to false',
	},

	#
	# The session and the settings of the wiki know their values
	#

	{
		'name': 'the session of the visitor is a bag of values',
		'file': 'src/class/session.php',
		'fixed': "abstract class Session extends ArrayObject",
		'broken': "abstract class Session",
		'finding': 'Class Session has @extends tag, but does not extend any class.',
	},
	{
		'name': 'the settings of the wiki know their text',
		'file': 'src/class/settings.php',
		'pairs': [
			(
				"\tpublic function get_string(string $key, string $default = ''): string\n",
				"\tpublic function get_string($key, $default = '')\n",
			),
			(
				"\t * @param string\t$key\t\tThe name of the key of the configuration.\n"
					"\t * @param string\t$default\tThe value when the key holds no text.\n",
				'',
			),
			(
				"\t * @return string\tThe text of the key.\n",
				'',
			),
		],
		'finding': 'Method Settings::get_string() has parameter $key with no type specified.',
	},
	{
		'name': 'the settings of the wiki know their number',
		'file': 'src/class/settings.php',
		'pairs': [
			(
				"\tpublic function get_int(string $key, int $default = 0): int\n",
				"\tpublic function get_int($key, $default = 0)\n",
			),
			(
				"\t * @param string\t$key\t\tThe name of the key of the configuration.\n"
					"\t * @param int\t\t$default\tThe value when the key holds no number.\n",
				'',
			),
			(
				"\t * @return int\tThe number of the key.\n",
				'',
			),
		],
		'finding': 'Method Settings::get_int() has parameter $key with no type specified.',
	},
	{
		'name': 'the mail of the wiki reads the settings of the wiki',
		'file': 'src/class/email.php',
		'fixed': "\t\t\t$email_from = $this->engine->db->get_string('noreply_email');\n",
		'broken': "\t\t\t$email_from = $this->engine->db->config_value('noreply_email');\n",
		'finding': 'Call to an undefined method Settings::config_value().',
	},

	#
	# The fragments of the wiki declare the scope that they run in
	#

	{
		'name': 'an action of the wiki knows the engine that it runs in',
		'file': 'src/action/news.php',
		'fixed': "/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" */\n",
		'broken': "/**\n"
				" * The fragment runs in the scope of the engine of the wiki.\n"
				" *\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n"
				" */\n",
		'finding': 'Call to an undefined method object::_t().',
	},
	{
		'name': 'the tree of the sticky rail knows the engine that it runs in',
		'file': 'src/action/stickytree.php',
		'fixed': " * @var Wacko                      $this\n"
				" * @var \\Templatest\\TemplatestUser $tpl\n",
		'broken': " * @var \\Templatest\\TemplatestUser $tpl\n",
		'finding': 'Variable $this might not be defined.',
	},
	{
		'name': 'a formatter of the wiki knows the engine that it runs in',
		'file': 'src/formatter/wacko.php',
		'fixed': " * @var Wacko                      $this\n"
				" * @var string                    $text\n"
				" * @var array<string, mixed>      $options\n",
		'broken': " * @var string                    $text\n"
				" * @var array<string, mixed>      $options\n",
		'finding': 'Variable $this might not be defined.',
	},
	{
		'name': 'the panel of the administration knows the engine that it runs in',
		'file': 'src/admin/admin.php',
		'fixed': " * @var Wacko    $engine\n",
		'broken': " * @var Settings $db\n",
		'finding': 'Variable $engine might not be defined.',
	},

	#
	# The defects that the analyser found in the fragments of the wiki
	#

	{
		'name': 'the hash of a file that cannot be read is not written',
		'file': 'src/action/adminupdate.php',
		'fixed': "\t\t\t\t$file_hash = sha1_file($file_path);\n"
				"\n"
				"\t\t\t\tif ($file_hash === false)\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t// the file cannot be read: its hash stays as it is\n"
				"\t\t\t\t\tcontinue;\n"
				"\t\t\t\t}\n",
		'broken': "\t\t\t\t$file_hash = sha1_file($file_path);\n",
		'finding': 'Parameter #1 $data of method Dbal::q() expects string|null, string|false given.',
	},
	{
		'name': 'the import of a file that cannot be read does not end the request',
		'file': 'src/action/import.php',
		'fixed': "\t\t\t$size = filesize($_FILES['_import']['tmp_name']);\n"
				"\n"
				"\t\t\tif ($size === false || $size < 1)\n"
				"\t\t\t{\n"
				"\t\t\t\tfclose($fd);\n"
				"\n"
				"\t\t\t\treturn false;\n"
				"\t\t\t}\n"
				"\n"
				"\t\t\t// check for false and empty strings\n"
				"\t\t\t$contents = fread($fd, $size);\n"
				"\n"
				"\t\t\tif ($contents === false || $contents === '')\n"
				"\t\t\t{\n"
				"\t\t\t\tfclose($fd);\n"
				"\n"
				"\t\t\t\treturn false;\n"
				"\t\t\t}\n",
		'broken': "\t\t\t// check for false and empty strings\n"
				"\t\t\tif (($contents = fread($fd, filesize($_FILES['_import']['tmp_name']))) === '')\n"
				"\t\t\t{\n"
				"\t\t\t\treturn false;\n"
				"\t\t\t}\n",
		'finding': 'Parameter #2 $string of function explode expects string, string|false given.',
	},
	{
		'name': 'the cloud of the tags knows the tags that it has',
		'file': 'src/action/tagcloud.php',
		'fixed': "\t$max_qty = $qty? max($qty) : 0;\n"
				"\t$min_qty = $qty? min($qty) : 0;\n",
		'broken': "\t$max_qty = max(array_values($qty));\n"
				"\t$min_qty = min(array_values($qty));\n",
		'finding': 'Parameter #1 ...$arg1 of function max expects non-empty-array, list given.',
	},
	{
		'name': 'the tree of the wiki knows the pages that it has',
		'file': 'src/action/tree.php',
		'fixed': "\t$page_ids = [];\n",
		'broken': '',
		'finding': 'Variable $page_ids might not be defined.',
	},
	{
		'name': 'the redirect of the wiki is permanent or not',
		'file': 'src/action/redirect.php',
		'fixed': "$permanent = !$temporary;\n",
		'broken': "$permanent = $temporary ? 0 : 1;\n",
		'finding': 'Parameter #2 $permanent of method Http::redirect() expects bool, int given.',
	},
	{
		'name': 'the hash of a page knows its numbers',
		'file': 'src/action/hashid.php',
		'fixed': "\t$page_id\t= (int) $this->page['page_id'];\n"
				"\t$version_id\t= (int) $version_id;\n"
				"\t$hash\t\t= 0;\n"
				"\n"
				"\tsscanf(hash('sha1', $page_id . $this->db->hashid_seed . $version_id), '%7x', $hash);\n"
				"\n"
				"\t$id = $hashids->encode([$page_id, $version_id, (int) $hash]);\n",
		'broken': "\t$ids = [$this->page['page_id'], $version_id];\n"
				"\tsscanf(hash('sha1', $ids[0] . $this->db->hashid_seed . $ids[1]), '%7x', $ids[2]);\n"
				"\n"
				"\t$id = $hashids->encode($ids);\n",
		'finding': 'Parameter #1 ...$numbers of method Hashids\\Hashids::encode() expects '
			'array<int, int|string>|int|string, array<int, mixed> given.',
	},
	{
		'name': 'the calendar of the wiki knows the first day of its month',
		'file': 'src/action/calendar.php',
		'fixed': "\t$first_of_month = gmmktime(0, 0, 0, $month, 1, $year) ?: 0;\n",
		'broken': "\t$first_of_month = gmmktime(0, 0, 0, $month, 1, $year);\n",
		'finding': 'Parameter #1 $unix_time of method Wacko::date_format() expects int, int|false given.',
	},
	{
		'name': 'the list of the authors knows its list',
		'file': 'src/action/authors.php',
		'fixed': "\t\t\t$all_authors = [];\n",
		'broken': '',
		'finding': 'Variable $all_authors might not be defined.',
	},
	{
		'name': 'the list of the revisions knows the version that it shows',
		'file': 'src/handler/page/show.php',
		'fixed': "\t\t\t\t$key\t\t\t= $key === false? 0 : (int) $key;\n",
		'broken': '',
		'finding': 'Parameter #1 $key of function array_key_exists expects int|string, int<0, max>|false given.',
	},
	{
		'name': 'the feed of the wiki knows the address of its items',
		'file': 'src/action/feed.php',
		'fixed': "\t\t\t$tpl->link\t\t= $this->link($item->get_permalink() ?? '', '', "
				"$item->get_title() ?? '', '', false, true);\n",
		'broken': "\t\t\t$tpl->link\t\t= $this->link($item->get_permalink(), '', "
				"$item->get_title(), '', false, true);\n",
		'finding': 'Parameter #1 $tag of method Wacko::link() expects string, string|null given.',
	},
	{
		'name': 'the difference of the versions knows its numbers',
		'file': 'src/handler/page/diff.php',
		'fixed': "\t\t\t\t\t\t\t$resync_left\t= (int) $argument[0];\n"
				"\t\t\t\t\t\t\t$resync_right\t= (int) $argument[2] - 1;\n",
		'broken': "\t\t\t\t\t\t\t$resync_left\t= $argument[0];\n"
				"\t\t\t\t\t\t\t$resync_right\t= $argument[2] - 1;\n",
		'finding': 'Binary operation "-" between int|string and 1 results in an error.',
	},
	{
		'name': 'the feed of the revisions knows its difference',
		'file': 'src/handler/page/revisions.xml.php',
		'fixed': "\t\t\t\t$diff\t\t\t= (string) $this->include_buffered('page/diff.php', 'oops', '', HANDLER_DIR);\n",
		'broken': "\t\t\t\t$diff\t\t\t= $this->include_buffered('page/diff.php', 'oops', '', HANDLER_DIR);\n",
		'finding': 'Parameter #3 $subject of function preg_replace expects '
			'array<float|int|string>|string, string|false given.',
	},
	{
		'name': 'the upload of a file knows the type of the file',
		'file': 'src/handler/page/upload.php',
		'fixed': "\t\t\t$mime_type\t= mime_content_type($tmp_name) ?: '';\n",
		'broken': "\t\t\t$mime_type\t= mime_content_type($tmp_name);\n",
		'finding': 'Parameter #1 $mime of method Wacko::verify_extension() expects string, string|false given.',
	},
	{
		'name': 'the core of the wiki knows the colour of the visitor',
		'file': 'src/class/wacko.php',
		# The theme knows the colour scheme of the visitor and the colour
		# scheme of the wiki: the guest sees the scheme of the wiki. The core
		# owns the scheme: the theme and the panel of the administration ask
		# the core for it.
		'pairs': [
			(
				"\t\t$color_scheme = (int) ($this->get_user_setting('color_scheme') ?? $this->db->color_scheme ?? 0);\n",
				"\t\t$color_scheme = (int) ($this->get_user_setting('color_scheme') ?? 0);\n",
			),
		],
		'test': 'CoreColorSchemeTest::test_guest_has_scheme_of_wiki',
	},
	{
		'name': 'the header of the theme knows the name of the visitor',
		'file': 'src/theme/default/appearance/header.php',
		'fixed': "\t$user_name\t\t\t\t= $this->get_user_name() ?? '';\n",
		'broken': "\t$user_name\t\t\t\t= $this->get_user_name();\n",
		'finding': 'Parameter #3 $text of method Wacko::link() expects string, string|null given.',
	},
	{
		'name': 'the theme of the wiki knows that it hides the revisions',
		'file': 'src/theme/default/appearance/header.php',
		'fixed': "\t\t$this->hide_revisions = true;\n",
		'broken': "\t\t$this->hide_revisions = -1;\n",
		'finding': 'Property Wacko::$hide_revisions (bool) does not accept int.',
	},

	#
	# The defects of the behaviour of the wiki
	#

	{
		'name': 'the watches of a page that is gone are deleted',
		'file': 'src/class/wacko.php',
		'fixed': "\t\t// The watches of the pages that are gone: a watch of a page that\n"
				"\t\t// does not exist any more is a watch of nothing. The rows of the\n"
				"\t\t// watches would live on without the page that they watch, and the\n"
				"\t\t// list of the watched pages would show a page without a name.\n"
				"\t\t$this->db->sql_query(\n"
				"\t\t\t'DELETE ' .\n"
				"\t\t\t'FROM ' . $this->prefix . 'watch ' .\n"
				"\t\t\t'WHERE page_id IN (' . $this->ids_string($page_ids) . ')');\n",
		'broken': '',
		'test': 'CorePageTest::test_watches_of_a_page_that_is_gone_are_deleted',
	},
	{
		'name': 'the clone of a cluster keeps the note of the edit',
		'file': 'src/handler/page/clone.php',
		'fixed': "\t\t\t$this->clone_page($src, $dst, $edit_note);\n",
		'broken': "\t\t\t$this->clone_page($src, $dst, '', $edit_note);\n",
		'test': 'HandlerEditTest::test_mass_clone_handler_keeps_note_of_edit',
	},
	{
		'name': 'the removal of a cluster removes the categories of its pages',
		'file': 'src/handler/page/remove.php',
		'fixed': "\t\t\t$this->remove_page_categories\t\t($this->tag, true);\n",
		'broken': "\t\t\t$this->remove_category_assignments\t($this->tag, true);\n",
		'test': 'HandlerEditTest::test_remove_handler_removes_categories_of_cluster',
	},
	{
		'name': 'the properties of a file drop an address that is not an address',
		'file': 'src/handler/page/filemeta.php',
		'fixed': "\t\t\t$source_url\t\t= filter_var($_POST['source_url'], FILTER_VALIDATE_URL) ?: '';\n",
		'broken': "\t\t\t$source_url\t\t= filter_var($_POST['source_url'], FILTER_VALIDATE_URL);\n",
		'finding': 'Parameter #1 $data of method Dbal::q() expects string|null, string|false given.',
	},
	{
		'name': 'the caption of a file may be empty',
		'file': 'src/handler/page/filemeta.php',
		'fixed': "$format_desc = function (?string $text, ?string $lang): string\n"
				"{\n"
				"\t// The caption of a file may be empty: the column of the database holds\n"
				"\t// nothing then. The formatter of the wiki renders a text.\n"
				"\treturn $this->format((string) $text, 'typografica', ['lang' => (string) $lang]);\n"
				"};\n",
		'broken': "$format_desc = function($text, $lang)\n"
				"{\n"
				"\treturn $this->format($text, 'typografica', ['lang' => $lang]);\n"
				"};\n",
		'test': 'HandlerFileTest::test_file_meta_handler_shows_properties_of_a_file_without_a_caption',
	},
	{
		'name': 'the news of an unknown mode shows the latest articles',
		'file': 'src/action/news.php',
		'fixed': "\t// The mode of the list: an unknown mode and a mode without its date\n"
				"\t// are the latest list.\n"
				"\tif ($mode != 'category' && $mode != 'week' && !($mode == 'from' && $date))\n"
				"\t{\n"
				"\t\t$mode\t= 'latest';\n"
				"\t}\n",
		'broken': "\tif ($mode == 'latest')\n",
		'test': 'ActionNewsTest::test_news_of_an_unknown_mode_shows_latest_articles',
	},
	{
		'name': 'the blog of an unknown mode shows the latest pages',
		'file': 'src/action/blog.php',
		'fixed': "\t// The mode of the list: an unknown mode and a mode without its date\n"
				"\t// are the latest list.\n"
				"\tif ($mode != 'category' && $mode != 'week' && !($mode == 'from' && $date))\n"
				"\t{\n"
				"\t\t$mode\t= 'latest';\n"
				"\t}\n",
		'broken': "\tif ($mode == 'latest')\n",
		'test': 'ActionNewsTest::test_blog_of_an_unknown_mode_shows_latest_pages',
	},
	{
		'name': 'the grammar of a block of code is known',
		'file': 'src/formatter/highlight/hl.php',
		'fixed': "\t'cmake'\t\t\t\t\t=> Grammar::Cmake,\n",
		'broken': "\t'cmake'\t\t\t\t\t=> Grammar::CMake,\n",
		'test': 'HighlightFormatterTest::test_grammar_of_blocks_is_known',
	},
	{
		'name': 'the editor of a page knows its section',
		'file': 'src/handler/page/edit.php',
		'fixed': "$_body\t\t\t= '';\n$section_id\t\t= 0;\n",
		'broken': "",
		'test': 'HandlerEditTest::test_edit_handler_shows_form_of_editor',
	},
	{
		'name': 'the include of a page that was not rendered compiles its body',
		'file': 'src/action/include.php',
		'fixed': "\t\t\t$body = $this->compile_body((string) $inc_page['body'], 0, false, false) ?? '';\n",
		'broken': "\t\t\t$body = $this->compile_body($inc_page['body'], null, false, false) ?? '';\n",
		'test': 'ActionMiscTest::test_include_of_a_page_that_was_not_rendered_is_compiled',
	},
	{
		'name': 'the forum of the wiki that has no topic is listed',
		'file': 'src/action/forums.php',
		'fixed': "\t\t\t\t$forum['description'] = Ut::html($forum['description']); // don't use [ ' description | e ' ]\n",
		'broken': "\t\t\t\t$this->cache_page($comment, true);\n\n"
				"\t\t\t\t$forum['description'] = Ut::html($forum['description']); // don't use [ ' description | e ' ]\n",
		'test': 'ActionNewsTest::test_forum_without_a_topic_is_listed',
	},
	{
		'name': 'the moderator renames a topic of a forum',
		'file': 'src/handler/page/moderate.php',
		'fixed': "\t\t$this->save_page($new_tag, $page['body'], $title, '', false, 0, 0, 0, '', true, '');\n",
		'broken': "\t\t$this->save_page($new_tag, $page['body'], $title, '', null, null, 0, null, '', true, false);\n",
		'test': 'HandlerModerateTest::test_moderator_renames_a_topic_of_a_forum',
	},
	{
		'name': 'the picture of the wiki knows its width and its height',
		'file': 'src/admin/module/config_appearance.php',
		'fixed': "\t\t\t\telse if ($file == 'favicon'\n"
				"\t\t\t\t\t&& ($size['width'] > 64 || $size['height'] > 64))\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$error = $engine->_t('SiteFaviconTooBig') . ' <code>' . (int) $size['width'] . ' × ' . (int) $size['height'] . $engine->_t('UnitPixel') . '</code>';\n"
				"\t\t\t\t}\n",
		'broken': "\t\t\t\telse if ($file == 'favicon'\n"
				"\t\t\t\t\t&& ($size[0] > 64 || $size[1] > 64))\n"
				"\t\t\t\t{\n"
				"\t\t\t\t\t$error = $engine->_t('SiteFaviconTooBig') . ' <code>' . (int) $size[0] . ' × ' . (int) $size[1] . $engine->_t('UnitPixel') . '</code>';\n"
				"\t\t\t\t}\n",
		'finding': 'Offset 0 does not exist on array',
	},
	{
		'name': 'the backup of the wiki knows the pages of a cluster',
		'file': 'src/admin/common/database.php',
		'fixed': "\t\t\t$cluster_pages[$root][] = (int) $page['page_id'];\n",
		'broken': "\t\t\t$engine->cluster_pages[$root][] = $page['page_id'];\n",
		'finding': 'Access to an undefined property Wacko::$cluster_pages.',
	},
	{
		'name': 'the installer knows the version of MariaDB',
		'file': 'src/setup/common.php',
		'fixed': "\t$is_mariadb = (bool) preg_match('/MariaDB/', $version);\n"
				"\n"
				"\treturn $is_mariadb\n"
				"\t\t? ['MariaDB', DB_MIN_VERSION['mariadb']]\n"
				"\t\t: ['MySQL', DB_MIN_VERSION['mysql']];\n",
		'broken': "\t$is_mariadb = (bool) preg_match('/MariaDB/', $version);\n"
				"\n"
				"\treturn $is_mariadb\n"
				"\t\t? ['MariaDB ', DB_MIN_VERSION['mysql']]\n"
				"\t\t: ['MySQL ', DB_MIN_VERSION['mysql']];\n",
		'test': 'InstallerRequirementsTest::test_installer_knows_version_of_maria_db',
	},
	{
		'name': 'the list of the watched pages knows the pages that are gone',
		'file': 'src/action/mywatches.php',
		# The list joins the pages themselves twice: the query that counts
		# the watches and the query that lists them.
		'pairs': [
			(
				"\t\t\t\t\"INNER JOIN {$prefix}page AS p \" .\n",
				"\t\t\t\t\"LEFT JOIN {$prefix}page AS p \" .\n",
			),
			(
				"\t\t\t\t\"INNER JOIN {$prefix}page AS p \" .\n",
				"\t\t\t\t\"LEFT JOIN {$prefix}page AS p \" .\n",
			),
		],
		'test': 'ActionUserPagesTest::test_watched_pages_of_user_are_listed_when_a_watch_has_no_page',
	},
	{
		'name': 'the updates of SQLite are the statements of SQLite',
		'file': 'src/setup/database/sqlite_updates.php',
		# The file of the updates of SQLite held the statements of MySQL:
		# SQLite knows neither `UNSIGNED` nor the `AFTER` of a column, the
		# update of a wiki with SQLite ended with an error.
		'pairs': [
			(
				"$alter_user_setting_r6_3_0 = \"ALTER TABLE {$pref}user_setting "
					"ADD COLUMN sticky_rails TINYINT NOT NULL DEFAULT 0\";\n",
				"$alter_user_setting_r6_3_0 = \"ALTER TABLE {$pref}user_setting "
					"ADD sticky_rails TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER comments_offset\";\n",
			),
		],
		'test': 'InstallerSchemaTest::test_update_statements_of_sqlite_are_statements_of_sqlite',
	},
	{
		'name': 'the schema of SQLite holds the columns of the schema of MySQL',
		'file': 'src/setup/database/sqlite.php',
		'pairs': [
			(
				"\t\t\"sticky_rails\" TINYINT NOT NULL DEFAULT '0' ,\n"
					"\t\t\"sticky_rail_mode\" TINYINT NOT NULL DEFAULT '0' ,\n"
					"\t\t\"sticky_toc\" TINYINT NOT NULL DEFAULT '1' ,\n"
					"\t\t\"sticky_tree\" TINYINT NOT NULL DEFAULT '1' ,\n"
					"\t\t\"sticky_toc_neighbours\" TINYINT NOT NULL DEFAULT '5' ,\n"
					"\t\t\"sticky_toc_comments\" TINYINT NOT NULL DEFAULT '1' ,\n"
					"\t\t\"sticky_tree_parent\" TINYINT NOT NULL DEFAULT '1' ,\n"
					"\t\t\"sticky_tree_siblings\" TINYINT NOT NULL DEFAULT '1' ,\n"
					"\t\t\"sticky_tree_children\" TINYINT NOT NULL DEFAULT '1' ,\n"
					"\t\t\"sticky_tree_ancestors\" TINYINT NOT NULL DEFAULT '0'\n",
				'',
			),
		],
		'test': 'InstallerSchemaTest::test_both_schemas_hold_same_columns',
	},
	{
		'name': 'every language file of the wiki holds the keys of the sticky rails',
		# The work of the sticky rails needs the keys of its messages in every
		# language of the wiki: a language that does not know a key shows an
		# empty label in the interface.
		'files': message_files('src/lang', 'wacko'),
		'keys': [
			'StickyRails',
			'StickyRailsEnable',
			'StickyRailMode',
			'StickyRailModeAuto',
			'StickyRailModeOutside',
			'StickyRailModeInside',
			'StickyToc',
			'StickyTocEnable',
			'StickyTocComments',
			'StickyTocNeighbours',
			'StickyTocNeighboursTip',
			'StickyTree',
			'StickyTreeEnable',
			'StickyTreeParent',
			'StickyTreeSiblings',
			'StickyTreeChildren',
			'StickyTreeAncestors',
		],
		'test': 'MessageCatalogueTest::test_every_language_file_has_same_keys_as_english_file',
	},
	{
		'name': 'every language file of the administration holds the keys of the sticky rails',
		'files': message_files('src/admin/lang', 'ap'),
		'keys': [
			'StickyRails',
			'StickyRailsInfo',
			'StickyRailMode',
			'StickyRailModeInfo',
			'StickyRailModeAuto',
			'StickyRailModeOutside',
			'StickyRailModeInside',
			'StickyRailWidth',
			'StickyRailWidthInfo',
			'StickyToc',
			'StickyTocInfo',
			'StickyTocEnable',
			'StickyTocComments',
			'StickyTocNeighbours',
			'StickyTocNeighboursTip',
			'StickyTocMin',
			'StickyTree',
			'StickyTreeInfo',
			'StickyTreeEnable',
			'StickyTreeParent',
			'StickyTreeSiblings',
			'StickyTreeChildren',
			'StickyTreeAncestors',
			'StickyTreeDepth',
		],
		'test': 'MessageCatalogueTest::test_every_language_file_has_same_keys_as_english_file',
	},
	{
		'name': 'the message set of the administration writes the key of the navigation once',
		'file': 'src/admin/lang/ap.en.php',
		# The block of the sticky rails held the key of the navigation a
		# second time: the checker of the message sets does not accept a key
		# that is written twice.
		'pairs': [
			(
				"\t'ThemesPerPageInfo'\t\t\t=> 'Allow themes per page, which the page owner can choose via page properties.',\n"
					"\n"
					"\n"
					"\t'StickyRails'\t\t\t\t=> 'Sticky side panels:',\n",
				"\t'ThemesPerPageInfo'\t\t\t=> 'Allow themes per page, which the page owner can choose via page properties.',\n"
					"\n"
					"\n"
					"\t'NavigationSection'\t\t\t=> 'Navigation',\n"
					"\n"
					"\t'StickyRails'\t\t\t\t=> 'Sticky side panels:',\n",
			),
		],
		'test': 'LanguageFileTest::test_every_message_set_of_wiki_is_valid',
	},
	{
		'name': 'the module of the appearance asks for the key of the unit that exists',
		'file': 'src/admin/module/config_appearance.php',
		# The key 'Pixel' is not a key of the message set of the wiki, the key
		# of the unit of the size is 'UnitPixel'.
		'pairs': [
			(
				"<?php echo $engine->_t('UnitPixel');?>",
				"<?php echo $engine->_t('Pixel');?>",
			),
		],
		'test': 'MessageCatalogueTest::test_every_message_key_of_code_exists',
	},
	{
		'name': 'the trail of the visitor does not compare the page twice',
		'file': 'src/class/wacko.php',
		# The trail of the visitor does not compare the page of the request
		# with the page of the trail twice: the second comparison is always
		# true, the first one has already answered it.
		'pairs': [
			(
				'\t\t\t\t\tif ($linking\n'
				'\t\t\t\t\t\t&& (\t$page_id != $link[0]\n'
				"\t\t\t\t\t\t\t|| $this->method != 'show'))",
				'\t\t\t\t\tif ($linking\n'
				'\t\t\t\t\t\t&& (\t$page_id != $link[0]\n'
				"\t\t\t\t\t\t\t|| ($page_id == $link[0]) && $this->method != 'show'))",
			),
		],
		'finding': 'Loose comparison using == between int and int will always evaluate to true.',
	},
	{
		'name': 'the router reads the first part of the line',
		'file': 'src/class/urirouter.php',
		# The line of the rule holds at least one part: the router reads the
		# first one without looking for a part that is not there.
		'pairs': [
			(
				'\t\t\t\t\t}, $line[0]);',
				"\t\t\t\t\t}, $line[0] ?? '');",
			),
		],
		'finding': 'Offset 0 on non-empty-list<string> on left side of ?? always exists and is not nullable.',
	},
	{
		'name': 'the gallery does not ask for a key that is there',
		'file': 'src/action/gallery.php',
		# The file and its key are set together: the key is not null when the
		# file is there, the gallery does not ask for it twice.
		'pairs': [
			(
				'\t\t// The file and its key are set together: the key is not null\n'
				'\t\t// when the file is there.\n'
				'\t\tif ($file)',
				'\t\tif ($file && $key !== null)',
			),
		],
		'finding': 'Strict comparison using !== between int<0, max> and null will always evaluate to true.',
	},
	{
		'name': 'the handler of the rename does not compare the name twice',
		'file': 'src/handler/page/rename.php',
		# The name of the page is known to be another one: the handler of the
		# rename does not compare it again.
		'pairs': [
			(
				'\t\t\t\tif ($engine->load_page($new_tag, 0, null, LOAD_CACHE, LOAD_META))',
				'\t\t\t\tif ($old_tag != $new_tag && $engine->load_page($new_tag, 0, null, LOAD_CACHE, LOAD_META))',
			),
			(
				'\t\t\t\t\tif ($need_redirect)',
				'\t\t\t\t\tif ($need_redirect && ($old_tag != $new_tag))',
			),
		],
		'finding': 'Loose comparison using != between string and string will always evaluate to true.',
	},
	{
		'name': 'the settings of the wiki know the key of the color scheme',
		# The key of the color scheme is a key of the configuration of the
		# wiki: the code of the wiki reads it.
		'files': [
			'src/class/settings.php',
		],
		'paths': [
			'class/settings.php',
			'action/registration.php',
			'admin/module/user_users.php',
		],
		'pairs': [
			(
				" * @property int\t\t$color_scheme                  The value of the configuration.\n",
				'',
			),
		],
		'finding': 'Access to an undefined property Settings::$color_scheme.',
	},

	{
		'name': 'the messages of the panels of the wiki are translated in every language',
		# The messages of the panels of the sticky rail were added with the
		# English text in every language: the visitor of the other languages
		# read English.
		'files': message_files('src/lang', 'wacko'),
		'values': english_values('src/lang/wacko.en.php', [
			'UserSettingsNavigation',
			'StickyRails',
			'StickyRailsEnable',
			'StickyRailMode',
			'StickyRailModeAuto',
			'StickyRailModeOutside',
			'StickyRailModeInside',
			'StickyToc',
			'StickyTocEnable',
			'StickyTocComments',
			'StickyTocNeighbours',
			'StickyTocNeighboursTip',
			'StickyTree',
			'StickyTreeEnable',
			'StickyTreeParent',
			'StickyTreeSiblings',
			'StickyTreeChildren',
			'StickyTreeAncestors',
		]),
		'test': 'MessageCatalogueTest::test_messages_of_panels_are_translated_in_every_language',
	},
	{
		'name': 'the messages of the panels of the administration are translated in every language',
		# The messages of the panels of the administration panel were added
		# with the English text in every language: the administrator of the
		# other languages read English.
		'files': message_files('src/admin/lang', 'ap'),
		'values': english_values('src/admin/lang/ap.en.php', [
			'ColorScheme',
			'ColorSchemeInfo',
			'ColorSchemeAuto',
			'ColorSchemeLight',
			'ColorSchemeDark',
			'StickyRails',
			'StickyRailsInfo',
			'StickyRailMode',
			'StickyRailModeInfo',
			'StickyRailModeAuto',
			'StickyRailModeOutside',
			'StickyRailModeInside',
			'StickyRailWidth',
			'StickyRailWidthInfo',
			'StickyToc',
			'StickyTocInfo',
			'StickyTocEnable',
			'StickyTocComments',
			'StickyTocNeighbours',
			'StickyTocNeighboursTip',
			'StickyTocMin',
			'StickyTree',
			'StickyTreeInfo',
			'StickyTreeEnable',
			'StickyTreeParent',
			'StickyTreeSiblings',
			'StickyTreeChildren',
			'StickyTreeAncestors',
			'StickyTreeDepth',
		]),
		'test': 'MessageCatalogueTest::test_messages_of_panels_are_translated_in_every_language',
	},
	{
		'name': 'the messages of the length of the name of a page are translated in every language',
		# The messages of the length of the name of a page were added with the
		# English text in every language: the visitor of the other languages
		# read English.
		'files': message_files('src/lang', 'wacko'),
		'values': english_values('src/lang/wacko.en.php', [
			'PageTagTooLong',
			'PageTagUrlTooLong',
			'PageTagTooLongError',
		]),
		'test': 'MessageCatalogueTest::test_messages_of_length_of_a_name_are_translated_in_every_language',
	},
	#
	# The translation of the message sets
	#
	{
		'name': 'the messages of the wiki are translated in every language',
		# The message set of the wiki held the English text in the languages
		# that had no translation of the message: the visitor of those
		# languages read English.
		'files': message_files('src/lang', 'wacko'),
		'values': english_values('src/lang/wacko.en.php', [
			'ResetButton',
			'SettingsPurge',
			'FeedMulti',
			'AdminText',
			'ArchiveButton',
			'SetButton',
			'ConvertButton',
			'Number',
			'At',
			'Timezone',
			'Hello',
			'PurgePage',
			'PurgeButton',
			'ThumbCache',
			'UsersNA2',
			'LogCommentConvertedToPage',
			'SimpleDiffAdditions',
			'CreateSubPage',
			'SomeoneChangedThisPage',
			'AcceptTermsOfUse',
			'CommentTitleRe',
			'WikieditAutocomplete',
		]),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	{
		'name': 'the messages of the administration panel are translated in every language',
		# The message set of the administration panel held the English text in
		# the languages that had no translation of the message: the
		# administrator of those languages read English.
		'files': message_files('src/admin/lang', 'ap'),
		'values': english_values('src/admin/lang/ap.en.php', [
			'Mandatory',
			'PurgeSessions',
			'NavigationSection',
			'HandlerSection',
			'Synchronize',
			'Thumbnails',
			'BbSummary',
			'BbLogVerbose',
			'BbLogModeVerbose',
			'BbPresetNoAi',
			'BbPresetNoSeo',
			'None',
			'LogTarget',
			'BbChipMethod',
			'LogUserId',
			'LogFrom',
			'BbDateFrom',
			'LogTo',
			'BbDateTo',
			'LogUserAgent',
			'BbUserAgent',
			'UsersDeleteInfo',
			'TextHandlerSection',
			'BbAdvFingerprints',
			'BbLogRetentionMinInterval',
			'BbLogRetentionMinIntervalInfo',
		]),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	{
		'name': 'the messages of the browser are translated in every language',
		# The message set of the browser held the English text in the
		# languages that had no translation of the message: the visitor of
		# those languages read English.
		'files': message_files('src/js/lang', 'wikiedit', '.js'),
		'js_values': javascript_values('src/js/lang/wikiedit.en.js', [
			'ZenMode',
			'Link',
			'AcReset',
			'Bold',
			'Italic',
			'Insert',
			'Close',
			'HorizontalRule',
			'AutoList',
			'WeCacheCleared',
			'ToolbarConfigUpdated',
			'ToolbarResetToDefault',
			'Space',
			'Footnote',
			'Quote',
			'CodeWrapper',
			'Underline',
			'Strikethrough',
			'Subscript',
			'Small',
			'MatchCase',
			'Outdent',
			'Indent',
			'Undo',
			'Redo',
			'HeadingLevels',
			'DaysAgo',
			'JustNow',
			'Yesterday',
			'Action',
			'Header',
			'MarkedText',
		]),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	{
		'name': 'the messages of the pages of the installer are translated in every language',
		# The message set of the pages of the installer held the English text
		# in the languages that had no translation of the message.
		'files': message_files('src/setup/lang', 'inserts'),
		'values': english_values('src/setup/lang/inserts.en.php', [
			'whatsnew_page',
			'index_page',
			'random_page_bm',
			'comments_page',
			'login_page',
			'category_page',
			'changes_page',
			'groups_page',
			'help_page',
			'home_page_body',
			'privacy_page',
			'random_page',
			'registration_page',
			'terms_page',
			'users_page',
			'root_page',
			'account_page',
			'password_page',
			'search_page',
			'tools_page',
		]),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	{
		'name': 'the messages of the installer are translated in every language',
		# The message set of the installer held the English text in the
		# languages that had no translation of the message.
		'files': message_files('src/setup/lang', 'installer'),
		'values': english_values('src/setup/lang/installer.en.php', [
			'Problem',
			'DbCharset',
			'index_page',
			'whatsnew_page',
			'changes_page',
			'comments_page',
			'random_page',
			'category_page',
			'groups_page',
			'login_page',
			'registration_page',
			'users_page',
			'tools_page',
			'account_page',
			'password_page',
			'search_page',
			'HomePageDefault',
			'Base',
			'InstallDeletedAccount',
			'TitleInstallation',
			'AdminDesc',
			'DbEngine',
			'ErrorGivePrivileges',
			'HomePageDesc',
		]),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	{
		'name': 'the repairs of the translations of the wiki are still there',
		# The messages of the wiki held a wrong text in a few languages (the
		# text of another machine, a token that another machine had mangled):
		# the repair put the right text there.
		'corrections': corrections_of('wacko'),
		'test': 'MessageCatalogueTest::test_repairs_of_translations_are_still_there',
	},
	{
		'name': 'the scheme of every language holds the endonym of the language',
		# The scheme of a language holds the English name of the language and
		# the name of the language in the language itself. The endonym was
		# missing: the visitor of the language could not read the name of his
		# language in his language.
		'files': language_files_of_wiki(),
		'keys': ['endonym'],
		'test': 'MessageCatalogueTest::test_scheme_of_every_language_holds_english_name_and_endonym',
	},
	{
		'name': 'the repairs of the translations of the administration panel are still there',
		'corrections': corrections_of('ap'),
		'test': 'MessageCatalogueTest::test_repairs_of_translations_are_still_there',
	},
	{
		'name': 'the repairs of the translations of the browser are still there',
		'corrections': corrections_of('js'),
		'test': 'MessageCatalogueTest::test_repairs_of_translations_are_still_there',
	},
	{
		'name': 'the repairs of the translations of the pages of the installer are still there',
		'corrections': corrections_of('inserts'),
		'test': 'MessageCatalogueTest::test_repairs_of_translations_are_still_there',
	},
	{
		'name': 'the repairs of the translations of the installer are still there',
		'corrections': corrections_of('installer'),
		'test': 'MessageCatalogueTest::test_repairs_of_translations_are_still_there',
	},
	#
	# The new languages of the wiki
	#
	{
		'name': 'every language knows the name of every language of the wiki',
		# The new languages were added to the array of the names of the
		# languages: a language that the array does not know cannot be chosen
		# by the visitor of the wiki. The English file is the reference of the
		# names: it keeps them, every other file loses them.
		'files': language_name_files(reference=False),
		'keys': NEW_LANGUAGES,
		'test': 'MessageCatalogueTest::test_every_language_has_names_of_every_language',
	},
	{
		'name': 'every language of the catalogue has every message set',
		# The new languages have every message set: the visitor of a language
		# that has no message set reads the English text. The catalogue of the
		# languages is the array of the names of the English file: it loses the
		# new languages, the files of their message sets become files of a
		# language that the catalogue does not know.
		'files': language_name_files(),
		'keys': NEW_LANGUAGES,
		'test': 'MessageCatalogueTest::test_every_language_of_catalogue_has_every_message_set',
	},
	{
		'name': 'the messages of the wiki are translated in the new languages',
		# The new languages held the English text of the message set of the
		# wiki: the visitor of those languages read English.
		'files': new_language_files('src/lang', 'wacko'),
		'values': english_values('src/lang/wacko.en.php', [
			'AddButton',
			'ArchiveButton',
			'CancelButton',
			'ContinueButton',
			'ConvertButton',
			'CreateButton',
			'DeleteButton',
			'RemoveButton',
			'RenameButton',
			'ResetButton',
			'RestoreButton',
			'SaveButton',
			'SearchButton',
			'SetButton',
			'SubmitButton',
			'UpdateButton',
			'FormInvalid',
			'Number',
			'AccountTip',
			'AdminText',
			'AdminTip',
			'LogoutLink',
			'LogoutButton',
			'LogoutAreYouSure',
			'RegistrationWelcome',
			'RegistrationButton',
			'UserNameOwned',
			'SiteRegistered',
			'RegistrationEmailInfo',
			'EmailConfirmHint',
		]),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	{
		'name': 'the messages of the administration panel are translated in the new languages',
		'files': new_language_files('src/admin/lang', 'ap'),
		'values': english_values('src/admin/lang/ap.en.php', [
			'AdminPanel',
			'RecoveryMode',
			'Authorization',
			'AuthorizationTip',
			'NoRecoveryPassword',
			'NoRecoveryPasswordTip',
			'ApDevNologinBlocked',
			'ApDevNologinBlockedLog',
			'ErrorLoadingModule',
			'ApHomePage',
			'ApHomePageTip',
			'ApLogOut',
			'ApLogOutTip',
			'TimeLeft',
			'TimeLeftInfinity',
			'SiteOpened',
			'SiteOpenedTip',
			'SiteClose',
			'SiteClosed',
			'SiteClosedTip',
			'Cancel',
			'Add',
			'Edit',
			'Remove',
			'Enabled',
			'Disabled',
			'None',
			'Mandatory',
			'MiscellaneousSection',
			'MainSection',
		]),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	{
		'name': 'the messages of the browser are translated in the new languages',
		'files': new_language_files('src/js/lang', 'wikiedit', '.js'),
		'js_values': javascript_values('src/js/lang/wikiedit.en.js', [
			'ReallySave',
			'ModifiedHint',
			'NotSavedWarning',
			'SessionExpiredEditor',
			'HelpAbout',
			'HelpFormatting',
			'HelpFormattingTip',
			'Heading1',
			'Heading2',
			'Heading3',
			'Heading4',
			'Heading5',
			'Heading6',
			'Bold',
			'Italic',
			'Underline',
			'Strikethrough',
			'Small',
			'Code',
			'Superscript',
			'Subscript',
			'List',
			'NumberedList',
			'Left',
			'Center',
			'Right',
			'Justify',
			'Outdent',
			'Indent',
			'CodeWrapper',
		]),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	{
		'name': 'the pages of a new wiki are translated in the new languages',
		'files': new_language_files('src/setup/lang', 'inserts'),
		'values': english_values('src/setup/lang/inserts.en.php', [
			'root_page',
			'tools_page',
			'category_page',
			'groups_page',
			'users_page',
			'help_page',
			'terms_page',
			'privacy_page',
			'registration_page',
			'search_page',
			'login_page',
			'account_page',
			'whatsnew_page',
			'changes_page',
			'comments_page',
			'index_page',
			'random_page',
			'tools_page_bm',
			'whatsnew_page_bm',
			'changes_page_bm',
			'comments_page_bm',
			'random_page_bm',
		]),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	{
		'name': 'the messages of the installer are translated in the new languages',
		'files': new_language_files('src/setup/lang', 'installer'),
		'values': english_values('src/setup/lang/installer.en.php', [
			'TitleInstallation',
			'TitleUpdate',
			'Continue',
			'Back',
			'Recommended',
			'InvalidAction',
			'LockAuthorization',
			'LockAuthorizationInfo',
			'LockPassword',
			'LockPasswordInvalid',
			'LockedTryLater',
			'EmptyAuthFile',
			'PleaseUpgradeToR6',
			'UpgradeFromWacko',
			'FreshInstall',
			'PleaseBackup',
			'LangDesc',
			'version-check',
			'PhpVersion',
			'PhpDetected',
			'ModRewrite',
			'ModRewriteInstalled',
			'PhpExtensions',
			'Permissions',
			'ReadyToInstall',
			'Requirements',
		]),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	{
		'name': 'the name of the Belarusian language is translated in Swahili',
		# The name of the Belarusian language was added to the array of the
		# names of the languages with the English text: the visitor of the
		# Swahili wiki read "Belarusian" in the list of the languages.
		'files': ['src/lang/wacko.sw.php'],
		'values': english_values('src/lang/wacko.en.php', ['be']),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	{
		'name': 'the names of the languages are translated in the languages of the fourth wave',
		# The file of a new language was a copy of the English one: the array
		# of the names of the languages held the English names. The visitor of
		# the language read "German" in the list of the languages.
		'files': [
			'src/lang/wacko.' + language + '.php'
			for language in ('sq', 'lt', 'lv', 'mk', 'is', 'eu', 'km', 'ku')
		],
		'values': english_values('src/lang/wacko.en.php', ['de', 'ru', 'fr']),
		'test': 'MessageCatalogueTest::test_messages_are_translated_in_every_language',
	},
	#
	# The line breaks of the messages
	#
	{
		'name': 'the messages of the wiki of Malagasy hold their line breaks',
		# The messages of the wiki that hold a line break held the marks of
		# the line break ("\n") instead of the line break itself: the visitor
		# read a backslash and an "n" in the text.
		'files': ['src/lang/wacko.mg.php'],
		'pairs': marks_of_line_breaks('src/lang/wacko.mg.php', [
			'EmailRegistered',
			'EmailVerify',
			'EmailReverify',
			'EmailForgotMessage',
		]),
		'test': 'MessageCatalogueTest::test_messages_do_not_hold_marks_of_a_line_break',
	},
	{
		'name': 'the message of the administration panel of Malagasy holds its line break',
		'files': ['src/admin/lang/ap.mg.php'],
		'pairs': marks_of_line_breaks('src/admin/lang/ap.mg.php', ['DeletedObjectsInfo']),
		'test': 'MessageCatalogueTest::test_messages_do_not_hold_marks_of_a_line_break',
	},
	{
		'name': 'the message of the browser of Malagasy holds its line break',
		'files': ['src/js/lang/wikiedit.mg.js'],
		'pairs': marks_of_line_breaks_javascript('src/js/lang/wikiedit.mg.js', ['SessionExpiredEditor']),
		'test': 'MessageCatalogueTest::test_messages_do_not_hold_marks_of_a_line_break',
	},
	{
		'name': 'the message of the pages of the installer of Malagasy holds its line break',
		'files': ['src/setup/lang/inserts.mg.php'],
		'pairs': marks_of_line_breaks('src/setup/lang/inserts.mg.php', ['home_page_body']),
		'test': 'MessageCatalogueTest::test_messages_do_not_hold_marks_of_a_line_break',
	},
	{
		'name': 'the message of the pages of the installer of Dutch holds its line break',
		# The body of the first page of a new wiki held the marks of the line
		# break ("\n") instead of the line break itself.
		'files': ['src/setup/lang/inserts.nl.php'],
		'pairs': marks_of_line_breaks('src/setup/lang/inserts.nl.php', ['home_page_body']),
		'test': 'MessageCatalogueTest::test_messages_do_not_hold_marks_of_a_line_break',
	},
	{
		'name': 'the messages of the installer of Hindi hold their line breaks',
		# The messages of the installer held the marks of the line break
		# ("\n") instead of the line break itself and lost the markup of the
		# English message set.
		'files': ['src/setup/lang/installer.hi.php'],
		'pairs': [
			*message_of_a_file(
				'src/setup/lang/installer.hi.php',
				'SqliteMkdirError',
				"'डेटा डायरेक्टरी\n%1\n बनाते समय त्रुटि हुई।\\nस्थान की जाँच करके पुनः प्रयास करें।'",
			),
			*message_of_a_file(
				'src/setup/lang/installer.hi.php',
				'SqliteDirUnwritable',
				"'डायरेक्टरी\n%1\n में लिखा नहीं जा सका।\\nइसकी अनुमतियाँ बदलें ताकि वेब-सर्वर इसमें लिख सके, और पुनः प्रयास करें।'",
			),
		],
		'test': 'MessageCatalogueTest::test_messages_do_not_hold_marks_of_a_line_break',
	},
	{
		'name': 'the message of the installer of Chinese (traditional) holds its line break',
		'files': ['src/setup/lang/installer.zh-tw.php'],
		'pairs': [
			*message_of_a_file(
				'src/setup/lang/installer.zh-tw.php',
				'SqliteMkdirError',
				"'建立資料目錄 <code>%1</code> 時發生錯誤。\\n請檢查路徑後再試一次。'",
			),
		],
		'test': 'MessageCatalogueTest::test_messages_do_not_hold_marks_of_a_line_break',
	},
	#
	# The core of the wiki knows the types of its values
	#
	{
		'name': 'the analyser reads the constructor of the library of the bad behaviour from the stub file',
		# The library documents a contract of the database of the wiki that the
		# data layer of the wiki does not implement: the wiki hands its own
		# data layer over to the library, the stub file tells the analyser the
		# signature of the constructor of the library.
		'file': 'phpstan.neon.dist',
		'pairs': [
			(
				"\t# The adapter of the library of the bad behaviour takes any object: the\n"
					"\t# wiki hands its own data layer over to the library. The analyser reads\n"
					"\t# the signature of the constructor from the stub file, not from the\n"
					"\t# documentation of the library (the documentation names the interface of\n"
					"\t# the library, the data layer of the wiki does not implement it).\n"
					"\tstubFiles:\n"
					"\t\t- phpstan-stubs.php\n",
				'',
			),
		],
		'paths': ['index.php', 'admin/module/tool_badbehaviour.php'],
		'finding': 'Parameter #1 $db of class BadBehaviour\\Adapter\\WackoWikiAdapter constructor expects '
				'BadBehaviour\\Adapter\\WackoWikiDatabaseInterface, Settings given.',
	},
]


def run_analyser(paths: list) -> tuple:
	"""Run the analyser of the wiki on the given files and return its exit code and its answer."""
	try:
		result = subprocess.run(
			[str(PHPSTAN), 'analyse', '-c', '../phpstan.neon.dist', '--no-progress',
			 '--error-format=raw', '--memory-limit=1G'] + paths,
			cwd=ROOT / 'src',
			stdout=subprocess.PIPE,
			stderr=subprocess.STDOUT,
			text=True,
			timeout=900,
		)
	except subprocess.TimeoutExpired:
		# The analyser does not end: it does not pass.
		return 1, 'the analyser did not end'

	return result.returncode, result.stdout


def run_test(test: str) -> tuple:
	"""Run a test of the suite and return its exit code and its answer."""
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test],
			cwd=ROOT,
			stdout=subprocess.PIPE,
			stderr=subprocess.STDOUT,
			text=True,
			timeout=900,
		)
	except subprocess.TimeoutExpired:
		# The test does not end: it does not pass.
		return 1, 'the test did not end'

	return result.returncode, result.stdout


def replacements(fix: dict) -> list:
	"""The pairs of texts that undo the fix."""
	if 'pairs' in fix:
		return fix['pairs']

	return [(fix['fixed'], fix['broken'])]


def findings(fix: dict) -> list:
	"""The texts that the answer of the analyser has to hold."""
	if isinstance(fix['finding'], list):
		return fix['finding']

	return [fix['finding']]


def paths_of(fix: dict) -> list:
	"""The files that the analyser has to read to find the defect of the fix."""
	if 'paths' in fix:
		return fix['paths']

	# The path of the file of the fix, relative to the directory of the
	# sources: the analyser stands in that directory.
	return [name[len('src/'):] for name in files_of(fix)]


def files_of(fix: dict) -> list:
	"""The files that the fix touches."""
	if 'files' in fix:
		return fix['files']

	if 'corrections' in fix:
		return list(fix['corrections'].keys())

	return [fix['file']]


def undo(fix: dict, text: str, file: str = '') -> str:
	"""Undo the fix in the text of a file."""
	if 'values' in fix:
		# The fix translated the messages: the English texts are put back.
		return replace_values(text, fix['values'])

	if 'js_values' in fix:
		# The fix translated the messages of the browser: the English texts
		# are put back.
		return replace_javascript_values(text, fix['js_values'])

	if 'corrections' in fix:
		# The fix repaired the wrong translations: the texts that were there
		# before the repair are put back.
		return replace_corrections(text, fix['corrections'][file], file.endswith('.js'))

	if 'keys' in fix:
		# The fix added the lines of the keys to the file: they are taken
		# away again.
		lines = []

		for line in text.split('\n'):
			if any(line.lstrip().startswith("'" + key + "'") for key in fix['keys']):
				continue

			lines.append(line)

		return '\n'.join(lines)

	broken = text

	for fixed, replacement in replacements(fix):
		broken = broken.replace(fixed, replacement, 1)

	return broken


def verify(fix: dict) -> bool:
	"""Undo a fix, run the analyser (or the test) and restore the files."""
	paths = [ROOT / name for name in files_of(fix)]
	originals = {path: path.read_text(encoding='utf-8') for path in paths}
	broken = {}

	for path in paths:
		text = originals[path]
		name = str(path.relative_to(ROOT))

		if 'keys' not in fix and 'values' not in fix and 'js_values' not in fix and 'corrections' not in fix:
			for fixed, _ in replacements(fix):
				if fixed not in text:
					print(f"  SKIP  {fix['name']}: the fix is not in {name}")

					return False

		try:
			broken[path] = undo(fix, text, name)
		except ValueError as error:
			print(f"  SKIP  {fix['name']}: {error}")

			return False

		if 'corrections' in fix and broken[path] == text:
			print(f"  SKIP  {fix['name']}: the fix is not in {name}")

			return False

	for path in paths:
		path.write_text(broken[path], encoding='utf-8')

	try:
		if 'test' in fix:
			# The fix is guarded by a test of the suite: the test has to fail
			# without the fix.
			code, output = run_test(fix['test'])
			guard = f"the test {fix['test']}"
		else:
			code, output = run_analyser(paths_of(fix))
			guard = 'the analyser'
	finally:
		for path in paths:
			path.write_text(originals[path], encoding='utf-8')

	if code == 0:
		print(f"  FAIL  {fix['name']}: {guard} passes without the fix")

		return False

	if 'test' not in fix:
		if not any(finding in output for finding in findings(fix)):
			print(f"  FAIL  {fix['name']}: the analyser does not report {findings(fix)}")
			print('        ' + output.replace('\n', '\n        ').rstrip())

			return False

		print(f"  ok    {fix['name']}: the analyser reports the defect without the fix")

		return True

	print(f"  ok    {fix['name']}: the test fails without the fix")

	return True


def main() -> int:
	if not PHPSTAN.exists():
		print(f"PHPStan is not installed: {PHPSTAN}")

		return 1

	print(f"Verification of the fixes of the stage 16 in {ROOT}")

	failed = 0

	for fix in FIXES:
		if not verify(fix):
			failed += 1

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")

		return 1

	print(f"All {len(FIXES)} fixes of the stage 16 are guarded.")

	return 0


if __name__ == '__main__':
	sys.exit(main())
