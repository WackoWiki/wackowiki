#!/usr/bin/env python3

"""
Verification of the fixes of stage 33 (conservative Markdown import).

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
		'name': 'rejection never returns partial Wacko output',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': "return $this->result($this->rejected ? null : trim($text, \"\\n\"));",
		'broken': "return $this->result(trim($text, \"\\n\"));",
		'test': 'MarkdownImportTest::test_rejection_returns_no_wacko_output',
	},
	{
		'name': 'multiline emphasis is split with hard line breaks',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': 'return implode("  \\n", $parts);',
		'broken': 'return $delimiter . $content . $delimiter;',
		'test': 'MarkdownImportTest::test_conservative_import_matches_corpus@strong-multiline-import-split',
	},
	{
		'name': 'inline-code line endings are normalized with their source span',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': "$this->diagnose('code-line-endings-normalized', 'info', 'space', $offset + $newline[0][1], $offset + $newline[0][1] + 1);",
		'broken': ';',
		'test': 'MarkdownImportTest::test_conservative_import_matches_corpus@inline-code-multiline',
	},
	{
		'name': 'code-block trailing whitespace is preserved',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': "\t\t$fence = str_repeat('%', max(2, $this->longest_run($content, '%') + 1));",
		'broken': "\t\t$content = trim($content);\n\t\t$fence = str_repeat('%', max(2, $this->longest_run($content, '%') + 1));",
		'test': 'MarkdownImportTest::test_conservative_import_matches_corpus@code-fence-trailing-whitespace',
	},
	{
		'name': 'raw HTML is rejected instead of widening trust',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': "if (preg_match('/<\\/?[a-z][^>]*>/i', $text))",
		'broken': 'if (false)',
		'test': 'MarkdownImportTest::test_conservative_import_matches_corpus@raw-html-omitted',
	},
	{
		'name': 'dynamic actions and includes are rejected',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': "$this->reject($include ? 'dynamic-include-rejected' : 'dynamic-action-rejected', 'reject');",
		'broken': ';',
		'test': 'MarkdownImportTest::test_rejection_returns_no_wacko_output',
	},
	{
		'name': 'heading levels outside the Wacko range are rejected',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': 'if ($level > 6)',
		'broken': 'if (false)',
		'test': 'MarkdownImportTest::test_conservative_import_matches_corpus@heading-level-seven-reject',
	},
	{
		'name': 'blockquote nesting is bounded',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': 'if ($depth > self::MAX_BLOCKQUOTE_DEPTH)',
		'broken': 'if (false)',
		'test': 'MarkdownImportTest::test_conservative_import_matches_corpus@blockquote-over-depth-reject',
	},
	{
		'name': 'link titles have an explicit loss diagnostic',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': '$title = $parts[2] . $parts[3] . $parts[2];',
		'broken': '$title = null;',
		'test': 'MarkdownImportTest::test_conservative_import_matches_corpus@link-title-loss',
	},
	{
		'name': 'literal table pipes do not split cells',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': 'str_replace("\\u{E002}", \'""|""\', $this->convert_inline($value))',
		'broken': 'str_replace("\\u{E002}", \'|\', $this->convert_inline($value))',
		'test': 'MarkdownImportTest::test_conservative_import_matches_corpus@table-literal-pipe',
	},
	{
		'name': 'GFM alignment attributes are reported',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': "if (str_contains($delimiter, ':'))",
		'broken': 'if (false)',
		'test': 'MarkdownImportTest::test_conservative_import_matches_corpus@table-attributes-loss',
	},
	{
		'name': 'reference links are normalized with a diagnostic',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': "$this->diagnose('reference-normalized', 'info', 'inline-link');",
		'broken': ';',
		'test': 'MarkdownImportTest::test_conservative_import_matches_corpus@reference-link-normalized',
	},
	{
		'name': 'escaped markup becomes one literal region',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': 'return $escaped ? $literal : null;',
		'broken': 'return null;',
		'test': 'MarkdownImportTest::test_conservative_import_matches_corpus@literal-region-escaped',
	},
	{
		'name': 'diagnostic spans are Unicode codepoints',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': "return mb_strlen(substr($this->source, 0, $bytes), 'UTF-8');",
		'broken': 'return $bytes;',
		'test': 'MarkdownImportTest::test_diagnostic_spans_use_unicode_codepoints',
	},
	{
		'name': 'invalid UTF-8 is rejected',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': "if (!mb_check_encoding($markdown, 'UTF-8'))",
		'broken': 'if (false)',
		'test': 'MarkdownImportTest::test_invalid_utf8_is_rejected',
	},
	{
		'name': 'input size is bounded',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': 'else if ($maximum < 1 || strlen($markdown) > $maximum)',
		'broken': 'else if (false)',
		'test': 'MarkdownImportTest::test_input_limit_is_enforced',
	},
	{
		'name': 'unreviewed list blocks are rejected',
		'file': 'src/formatter/class/markdown_import.php',
		'fixed': "if (preg_match('/^\\s{0,3}(?:[-+*]|\\d+[.)])\\s+/', $line))",
		'broken': 'if (false)',
		'test': 'MarkdownImportTest::test_unreviewed_constructs_are_rejected',
	},
]


def run_test(test: str) -> tuple:
	try:
		result = subprocess.run(
			[str(PHPUNIT), '--filter', test], cwd=ROOT,
			stdout=subprocess.PIPE, stderr=subprocess.STDOUT,
			text=True, errors='replace', timeout=900,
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

	print(f"Verification of the fixes of stage 33 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 33 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
