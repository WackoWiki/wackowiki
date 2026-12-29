#!/usr/bin/env python3

"""
Build the baseline of the fragments of the wiki.

The fragments of the wiki (the handlers, the actions, the modules of the
administration, the pages of the installer, the templates of the theme) and
the fragments of the community folder (the actions, the handlers and the
formatters of the extensions) are not units of their own: they are parts of
a method of the core of the wiki and they use the variables of the scope that
includes them. The analyser reads every file on its own, it does not know the
scope of the fragment, and it reports every variable of the scope as
undefined. Every fragment of the wiki declares its scope in a docblock of the
file, the analyser knows the scope then.

The baseline of the fragments holds the findings of that pattern, grouped by
the message of the finding: one entry for every family of the findings and
every directory of the fragments. The count of the entry is the number of the
findings of the family, the analyser checks it: a new finding of the family
(or a finding that is gone) breaks the analysis.

The fragments are analysed on their own when they stop being fragments (the
refactor of the core of the wiki), until then the baseline holds their
findings.

The script runs the analyser over the whole code of the wiki with the config
that has no baseline ("phpstan-baseline-free.neon"): the class of the core is
the class that the fragments belong to, the analyser has to know it. Only the
findings of the directories of the fragments are written to the baseline.

Usage:

	python3 tools/build_fragments_baseline.py
"""

import json
import re
import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPSTAN = ROOT / 'src' / 'vendor' / 'bin' / 'phpstan'

CONFIG = ROOT / 'phpstan-baseline-free.neon'

BASELINE = ROOT / 'phpstan-baseline-fragments.neon'

# The directories of the fragments. The class layer is not a part of them:
# the classes of the wiki are units of their own.
AREAS = [
	'src/action',
	'src/admin',
	'src/formatter',
	'src/handler',
	'src/setup',
	'src/theme',
	'community/action',
	'community/formatter',
	'community/handler',
	'community/devel',
]

HEADER = """# The baseline of the fragments of the wiki.
#
# The fragments of the wiki (the handlers, the actions, the modules of the
# administration, the pages of the installer, the templates of the theme) and
# the fragments of the community folder (the actions, the handlers and the
# formatters of the extensions) are parts of a method of the core of the
# wiki: they use the variables of the scope that includes them and the
# analyser reads every file on its own. Every fragment declares its scope in
# a docblock of the file (the engine of the wiki and the template of the
# page), the analyser knows the scope then.
#
# The findings of that pattern live in this file, grouped by the family of the
# finding and by the directory of the fragments.
#
# The count of every entry is the number of the findings of the family: the
# analyser checks it, a new finding of the family (or a finding that is gone)
# breaks the analysis. The fragments are analysed on their own when they stop
# being fragments.

parameters:
\tignoreErrors:
"""

EMPTY_HEADER = """# The baseline of the fragments of the wiki.
#
# The fragments of the wiki (the handlers, the actions, the modules of the
# administration, the pages of the installer, the templates of the theme) and
# the fragments of the community folder (the actions, the handlers and the
# formatters of the extensions) are parts of a method of the core of the
# wiki: they use the variables of the scope that includes them and the
# analyser reads every file on its own. Every fragment declares its scope in
# a docblock of the file (the engine of the wiki and the template of the
# page), the analyser knows the scope then.
#
# The baseline is empty: the fragments have no finding that is known and not
# fixed yet. Every entry that appears here is a finding that the analyser does
# not report any more (the analyser checks the count of every entry) or a
# finding that somebody has decided to park. The script
# "tools/build_fragments_baseline.py" writes the file.

parameters:
\tignoreErrors: []
"""


def normalise(message: str) -> str:
	"""The pattern of a message: the names of the variables are the same."""
	message = re.sub(r'\$[A-Za-z_][A-Za-z0-9_]*', r'\$[A-Za-z_][A-Za-z0-9_]*', message)
	message = re.sub(r'\b\d+\b', r'\d+', message)
	message = re.sub(r'<h\d>', r'<h\\d>', message)

	return message


def escape(message: str) -> str:
	"""The pattern of a message as a regular expression of the baseline."""
	return message.replace('\\', '\\\\').replace('#', '\\#')


def run_analyser() -> dict:
	"""Run the analyser over the code of the wiki and answer with its findings."""
	command = [
		str(PHPSTAN), 'analyse', '-c', '../phpstan-baseline-free.neon', '--no-progress',
		'--error-format=json', '--memory-limit=2G',
	]

	result = subprocess.run(
		command,
		cwd=ROOT / 'src',
		stdout=subprocess.PIPE,
		stderr=subprocess.DEVNULL,
		text=True,
		timeout=1800,
	)

	return json.loads(result.stdout)


def main() -> int:
	if not PHPSTAN.exists():
		print(f"PHPStan is not installed: {PHPSTAN}")

		return 1

	findings = run_analyser()

	groups = {}

	for path, file_findings in findings.get('files', {}).items():
		relative = path.replace(str(ROOT) + '/', '')

		area = '/'.join(relative.split('/')[:2])

		if area not in AREAS:
			continue

		for finding in file_findings['messages']:
			key = (area, finding.get('identifier'), normalise(finding['message']))
			groups[key] = groups.get(key, 0) + 1

	lines = [HEADER]

	for (area, identifier, message), count in sorted(groups.items()):
		lines.append('\t\t-\n')
		lines.append(f"\t\t\tmessage: '#^{escape(message)}$#'\n")
		lines.append(f'\t\t\tidentifier: {identifier}\n')
		lines.append(f'\t\t\tcount: {count}\n')
		lines.append(f'\t\t\tpath: {area}\n')
		lines.append('\n')

	if not groups:
		lines = [EMPTY_HEADER]

	BASELINE.write_text(''.join(lines), encoding='utf-8')

	print(f"The baseline of the fragments holds {sum(groups.values())} findings "
		f"in {len(groups)} families: {BASELINE}")

	return 0


if __name__ == '__main__':
	sys.exit(main())
