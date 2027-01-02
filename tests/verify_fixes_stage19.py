#!/usr/bin/env python3

"""
Verification of the fixes of stage 19 (balanced block quotations).

Every entry undoes one production fix, runs its guarding test and expects that
test to fail. The working tree is restored after every check. Never run this
script at the same time as PHPUnit: it deliberately breaks one file at a time.
"""

import subprocess
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
PHPUNIT = ROOT / 'src' / 'vendor' / 'bin' / 'phpunit'

FIXES = [
	{
		'name': 'blockquote delimiters are recognized separately',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': '\t\t\t"<\\[|\\]>|" .\n',
		'broken': '\t\t\t"<\\[.*?\\]>|" .\n',
		'test': 'FormatterBlockquoteTest::test_a_quote_can_contain_another_quote',
	},
	{
		'name': 'unbalanced quote delimiters stay literal',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': '$wtext\t= $this->prepare_blockquotes($wtext);\n',
		'broken': '',
		'test': 'FormatterBlockquoteTest::test_an_unclosed_quote_is_literal_text',
	},
	{
		'name': 'blockquote nesting is bounded',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': '\t\t\t\t$valid = count($stack) < self::MAX_BLOCKQUOTE_DEPTH\n',
		'broken': '\t\t\t\t$valid = true\n',
		'test': 'FormatterBlockquoteTest::test_nesting_is_bounded_and_excess_delimiter_is_literal',
	},
	{
		'name': 'generated quote markers and boundary breaks are normalized',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': '$wtext\t= $this->normalize_blockquotes($wtext);\n',
		'broken': '',
		'test': 'FormatterBlockquoteTest::test_single_quote_keeps_its_current_output',
	},
	{
		'name': 'normalization runs before protected regions are reinserted',
		'file': 'src/formatter/class/wackoformatter.php',
		'fixed': '''\t\t$wtext\t= $this->normalize_blockquotes($wtext);
\t\t$wtexts\t= explode(self::ESCAPED_REGION_MARK, $wtext);
\t\t$text\t= '';

\t\tfor ($i = 0; $i < count($wtexts); $i++)
\t\t{
\t\t\t$text = $text .
\t\t\t\t\t$wtexts[$i] .
\t\t\t\t\t($texts[2 * $i + 1]\t\t?? '');
\t\t}

\t\t$text\t= str_replace("\\u{2592}" . "<br>\\n", '', $text);''',
		'broken': '''\t\t$wtexts\t= explode(self::ESCAPED_REGION_MARK, $wtext);
\t\t$text\t= '';

\t\tfor ($i = 0; $i < count($wtexts); $i++)
\t\t{
\t\t\t$text = $text .
\t\t\t\t\t$wtexts[$i] .
\t\t\t\t\t($texts[2 * $i + 1]\t\t?? '');
\t\t}

\t\t$text\t= $this->normalize_blockquotes($text);
\t\t$text\t= str_replace("\\u{2592}" . "<br>\\n", '', $text);''',
		'test': 'FormatterBlockquoteTest::test_normalization_does_not_touch_raw_html',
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

	print(f"Verification of the fixes of stage 19 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 19 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
