#!/usr/bin/env python3

"""
Verification of the fixes of stage 21 (server-side clean-Markdown export).

Every entry undoes one production behavior, runs its guarding test and expects
that test to fail. The working tree is restored after every check. Never run
this script at the same time as PHPUnit: it deliberately breaks one behavior
at a time.
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'nested quotations are converted recursively',
		'file': 'src/formatter/class/markdown.php',
		'fixed': '\t\t$body = $this->convert_segment($quote[\'body\']);\n',
		'broken': '\t\t$body = $quote[\'body\'];\n',
		'test': 'MarkdownExportTest::test_clean_export@blockquote-nested',
	},
	{
		'name': 'a fenced code block starts its content on the next line',
		'file': 'src/formatter/class/markdown.php',
		'fixed': '\t\treturn $this->token($fence . $language . "\\n" . $content . "\\n" . $fence);\n',
		'broken': '\t\treturn $this->token($fence . $language . $content . "\\n" . $fence);\n',
		'test': 'MarkdownExportTest::test_clean_export@code-fence',
	},
	{
		'name': 'dynamic actions are omitted with a diagnostic',
		'file': 'src/formatter/class/markdown.php',
		'fixed': '\t\treturn $this->token(\'\');\n\t}\n\n\tprivate function convert_segment',
		'broken': '\t\treturn $this->token($action);\n\t}\n\n\tprivate function convert_segment',
		'test': 'MarkdownExportTest::test_clean_export@action-omitted',
	},
	{
		'name': 'table header delimiters do not create empty cells',
		'file': 'src/formatter/class/markdown.php',
		'fixed': "\t\t\t\t$line = preg_replace('/^\\*\\|\\|?/', '', $line) ?? $line;",
		'broken': "\t\t\t\t$line = preg_replace('/^\\*\\|?/', '', $line) ?? $line;",
		'test': 'MarkdownExportTest::test_clean_export@table-simple',
	},
	{
		'name': 'blank lines are preserved in ordinary paragraphs',
		'file': 'src/formatter/class/markdown.php',
		'fixed': '\t\treturn implode("\\n", $output);',
		'broken': '\t\treturn implode("\\n", array_filter($output, static fn (string $line): bool => $line !== \'\'));',
		'test': 'MarkdownExportTest::test_clean_export@paragraph-blank-lines',
	},
	{
		'name': 'adjacent strong spans with a hard break become one multiline span',
		'file': 'src/formatter/class/markdown.php',
		'fixed': '\t\t$text = preg_replace_callback(\n'
			'\t\t\t\'/\\*\\*([^\\n]+?)\\*\\* {2}\\n\\*\\*([^\\n]+?)\\*\\*/u\',\n'
			'\t\t\tfn (array $match): string => \'**\' . $match[1] . "\\n" . $match[2] . \'**\',\n'
			'\t\t\t$text\n'
			'\t\t) ?? $text;\n\n\t\t$lines = explode("\\n", $text);',
		'broken': '\t\t$lines = explode("\\n", $text);',
		'test': 'MarkdownExportTest::test_clean_export@strong-multiline-import-split',
	},
	{
		'name': 'literal regions escape Markdown punctuation',
		'file': 'src/formatter/class/markdown.php',
		'fixed': '\t\treturn preg_replace(\'/([\\\\\\\\*_\\[\\]{}#+.!|>~-])/\', \'\\\\\\\\$1\', $content) ?? $content;',
		'broken': '\t\treturn $content;',
		'test': 'MarkdownExportTest::test_clean_export@literal-region-escaped',
	},
]


def run_test(test: str) -> tuple:
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test], cwd=ROOT,
			stdout=subprocess.PIPE, stderr=subprocess.STDOUT,
			text=True, timeout=900,
		)
	except subprocess.TimeoutExpired:
		return 1, 'the test did not end'

	return result.returncode, result.stdout


def verify(fix: dict) -> bool:
	path = ROOT / fix['file']
	original = path.read_text(encoding='utf-8')

	if fix['fixed'] not in original:
		print(f"  SKIP  {fix['name']}: the fix is not in {fix['file']}")
		return False

	path.write_text(original.replace(fix['fixed'], fix['broken'], 1), encoding='utf-8')

	try:
		code, output = run_test(fix['test'])
	finally:
		path.write_text(original, encoding='utf-8')

	if code == 0:
		print(f"  FAIL  {fix['name']}: {fix['test']} passes without the fix")
		return False

	print(f"  ok    {fix['name']}: {fix['test']} fails without the fix")
	return True


def main() -> int:
	if not PHPUNIT.exists():
		print(f"PHPUnit is not installed: {PHPUNIT}")
		return 1

	print(f"Verification of the fixes of stage 21 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 21 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
