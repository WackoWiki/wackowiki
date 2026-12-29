#!/usr/bin/env python3

"""
Report the findings of the analyser of the wiki.

The script runs the analyser and prints the findings of every file, grouped
by the file and by the family of the finding. It is a tool of the work on
the stages, it does not belong to the wiki.

The script runs the analyser with the config `phpstan-baseline-free.neon`
(the parameters of the wiki without the baselines): the report holds every
finding of the wiki, not only the findings that are not parked in a
baseline.

Usage:

	python3 tools/phpstan_report.py [paths...] [--all]
"""

import json
import subprocess
import sys
from collections import Counter
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PHPSTAN = ROOT / 'src' / 'vendor' / 'bin' / 'phpstan'


def main() -> int:
	paths = [arg for arg in sys.argv[1:] if not arg.startswith('--')]

	command = [
		str(PHPSTAN), 'analyse', '-c', '../phpstan-baseline-free.neon', '--no-progress',
		'--error-format=json', '--memory-limit=2G',
	] + (paths or [])

	result = subprocess.run(
		command,
		cwd=ROOT / 'src',
		stdout=subprocess.PIPE,
		stderr=subprocess.DEVNULL,
		text=True,
		timeout=3600,
	)

	text = result.stdout
	start = text.find('{')

	if start < 0:
		print(text)

		return 1

	data = json.loads(text[start:])

	print('total:', data['totals'])

	by_file = Counter()
	by_identifier = Counter()

	for path, findings in data.get('files', {}).items():
		by_file[path.replace(str(ROOT) + '/', '')] = len(findings['messages'])

		for message in findings['messages']:
			by_identifier[message.get('identifier', '?')] += 1

	print('--- files ---')

	for name, count in by_file.most_common():
		print(f'{count:5d} {name}')

	print('--- identifiers ---')

	for name, count in by_identifier.most_common():
		print(f'{count:5d} {name}')

	print('--- findings ---')

	for path, findings in sorted(data.get('files', {}).items()):
		name = path.replace(str(ROOT) + '/', '')

		for message in findings['messages']:
			print(f"{name}:{message['line']}: {message['message']} [{message.get('identifier')}]")

	return 0


if __name__ == '__main__':
	sys.exit(main())
