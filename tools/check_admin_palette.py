#!/usr/bin/env python3
"""Compare the stylesheets of the admin panel with the version of the
repository.

Every declaration that held a colour must hold the custom property of the
palette of the panel that has the same value in the light scheme: the panel
looks the same as before when the visitor has chosen the light scheme.
"""

import re
import subprocess
import sys

import tinycss2


def rules(text):
	"""The rules of a stylesheet as the browser reads them: the map of the
	selector to the list of the declarations."""
	result = {}

	def walk(nodes, parent):
		for node in nodes:
			if node.type == 'at-rule':
				walk(tinycss2.parse_stylesheet(node.content or ''), parent)
				continue

			if node.type != 'qualified-rule':
				continue

			selector = tinycss2.serialize(node.prelude).strip()
			selector = (parent + ' ' + selector).strip() if parent else selector

			for part in selector.split(','):
				key = part.strip()

				if not key:
					continue

				declarations = result.setdefault(key, [])

				for declaration in tinycss2.parse_blocks_contents(node.content):
					if declaration.type != 'declaration':
						continue

					declarations.append((
						declaration.lower_name,
						tinycss2.serialize(declaration.value).strip(),
					))

			walk(tinycss2.parse_stylesheet(node.content), selector)

	walk(tinycss2.parse_stylesheet(text), '')
	return result


def palette(text):
	"""The values of the light palette of the panel."""
	block = re.search(r':root\s*\{(.*?)\n\}', text, re.S)

	if not block:
		return {}

	return dict(re.findall(r'(--ap-[a-z0-9-]+)\s*:\s*([^;]+);', block.group(1)))


def normalize(color):
	"""The colour in the long form."""
	color = color.strip().lower()

	if len(color) == 4:
		return '#' + ''.join(c * 2 for c in color[1:])

	return color


def main():
	palette_text = open('src/admin/style/backend.css', encoding='utf-8').read()
	values = {}

	for name, value in palette(palette_text).items():
		values.setdefault(normalize(value), []).append(name)

	failed = 0

	for path in sys.argv[1:]:
		text = open(path, encoding='utf-8').read()

		old = subprocess.run(
			['git', 'show', 'HEAD:' + path],
			capture_output=True, text=True, check=True).stdout

		old_rules = rules(old)
		new_rules = rules(text)

		for selector, declarations in old_rules.items():
			for name, value in declarations:
				match = re.fullmatch(r'#[0-9a-fA-F]{3,6}', value.strip())

				if not match:
					continue

				color = normalize(value)

				if color not in values:
					print('%s: %s { %s: %s } — the colour is not in the palette' % (path, selector, name, color))
					failed += 1
					continue

				found = False

				for new_name, new_value in new_rules.get(selector, []):
					if new_name != name:
						continue

					variable = re.fullmatch(r'var\((--ap-[a-z0-9-]+)\)', new_value.strip())

					if variable and variable.group(1) in values[color]:
						found = True
						break

				if not found:
					print('%s: %s { %s: %s } — the rule does not use the palette of the panel any more' % (
						path, selector, name, color))
					failed += 1

	return 1 if failed else 0


if __name__ == '__main__':
	sys.exit(main())
