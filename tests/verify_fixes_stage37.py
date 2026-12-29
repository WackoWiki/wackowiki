#!/usr/bin/env python3

"""
Verification of the fixes of stage 37 (feed XML correctness and state safety).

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
		'name': 'XML text nodes escape markup and entities exactly once',
		'file': 'src/class/feed.php',
		'fixed': "return htmlspecialchars($this->xml_characters($text), ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');",
		'broken': 'return $text;',
		'test': 'FeedXmlTest::test_feed_header_escapes_configuration_and_translations',
	},
	{
		'name': 'XML attributes escape quotes and markup',
		'file': 'src/class/feed.php',
		'fixed': "return htmlspecialchars($this->xml_characters($text), ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');",
		'broken': 'return $text;',
		'test': 'FeedXmlTest::test_sitemap_and_opensearch_are_well_formed',
	},
	{
		'name': 'invalid Unicode and XML-forbidden controls are removed',
		'file': 'src/class/feed.php',
		'fixed': "\t\t$text = mb_scrub($text, 'UTF-8');\n\n\t\treturn preg_replace(\n\t\t\t'/[^\\x{9}\\x{A}\\x{D}\\x{20}-\\x{D7FF}\\x{E000}-\\x{FFFD}\\x{10000}-\\x{10FFFF}]/u',\n\t\t\t'',\n\t\t\t$text\n\t\t) ?? '';",
		'broken': '\t\treturn $text;',
		'test': 'FeedXmlTest::test_news_feed_escapes_fields_and_preserves_cdata',
	},
	{
		'name': 'HTML query separators are normalized before XML escaping',
		'file': 'src/class/feed.php',
		'fixed': "$url = str_replace('&amp;', '&', $url);",
		'broken': '$url = $url;',
		'test': 'FeedXmlTest::test_feed_header_escapes_configuration_and_translations',
	},
	{
		'name': 'CDATA closing delimiters preserve the rendered text',
		'file': 'src/class/feed.php',
		'fixed': "return str_replace(']]>', ']]]]><![CDATA[>', $this->xml_characters($text));",
		'broken': "return str_replace(']]>', ']]&gt;', $this->xml_characters($text));",
		'test': 'FeedXmlTest::test_news_feed_escapes_fields_and_preserves_cdata',
	},
	{
		'name': 'whole feeds are published through a complete temporary write',
		'file': 'src/class/feed.php',
		'fixed': '\t\t\t$this->write_chunk($file, $body);',
		'broken': "\t\t\t@file_put_contents($file_name, $body);\n\t\t\treturn;",
		'test': 'FeedXmlTest::test_failed_atomic_write_preserves_previous_feed',
	},
	{
		'name': 'feed timestamps cross the core UTC clock boundary',
		'file': 'src/class/feed.php',
		'fixed': '$this->engine->sql2time(',
		'broken': 'strtotime(',
		'test': 'FeedXmlTest::test_feed_dates_are_read_through_core_clock',
	},
	{
		'name': 'a changes-feed failure cannot escape into the page request',
		'file': 'src/class/feed.php',
		'fixed': "error_log('[Feed] Unable to publish the changes feed: ' . $e->getMessage());",
		'broken': 'throw $e;',
		'test': 'FeedXmlTest::test_failed_changes_feed_preserves_publication_and_caller_state',
	},
	{
		'name': 'changes generation restores the previous canonical flag',
		'file': 'src/class/feed.php',
		'fixed': '\t\t\t$this->engine->canonical = $reset_canonical;',
		'broken': '\t\t\t$this->engine->canonical = false;',
		'test': 'FeedXmlTest::test_failed_changes_feed_preserves_publication_and_caller_state',
	},
	{
		'name': 'a news-feed failure cannot escape into the page request',
		'file': 'src/class/feed.php',
		'fixed': "error_log('[Feed] Unable to publish the news feed: ' . $e->getMessage());",
		'broken': 'throw $e;',
		'test': 'FeedXmlTest::test_failed_news_feed_preserves_publication_and_caller_state',
	},
	{
		'name': 'news generation removes its temporary context entries',
		'file': 'src/class/feed.php',
		'fixed': '\t\t\t\tunset($this->engine->context[$i]);',
		'broken': '\t\t\t\t// Keep the leaked context entry for this mutation.',
		'test': 'FeedXmlTest::test_failed_news_feed_preserves_publication_and_caller_state',
	},
	{
		'name': 'news generation restores the previous feed flags',
		'file': 'src/class/feed.php',
		'fixed': '\t\t\t$this->engine->current_context\t= $reset_context;\n\t\t\t$this->engine->canonical\t= $reset_canonical;\n\t\t\t$this->engine->static_feed\t= $reset_static_feed;',
		'broken': '\t\t\t$this->engine->current_context\t= $reset_context;\n\t\t\t$this->engine->canonical\t= false;\n\t\t\t$this->engine->static_feed\t= false;',
		'test': 'FeedXmlTest::test_failed_news_feed_preserves_publication_and_caller_state',
	},
	{
		'name': 'comment generation restores the pre-existing feed flags',
		'file': 'src/class/feed.php',
		'fixed': '\t\t\t$this->engine->tag\t\t\t= $reset_tag;\n\t\t\t$this->engine->canonical\t= $reset_canonical;\n\t\t\t$this->engine->static_feed\t= $reset_static_feed;',
		'broken': '\t\t\t$this->engine->tag\t\t\t= $reset_tag;\n\t\t\t$this->engine->canonical\t= false;\n\t\t\t$this->engine->static_feed\t= false;',
		'test': 'FeedXmlTest::test_failed_comment_feed_restores_preexisting_flags',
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

	print(f"Verification of the fixes of stage 37 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 37 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
