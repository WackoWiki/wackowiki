#!/usr/bin/env python3

"""
Verification of the fixes of stage 36 (read-only MCP sidecar).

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
		'name': 'an omitted tag uses the default search root',
		'file': 'src/class/mcpserver.php',
		'fixed': 'if ($value === null && !$required)',
		'broken': 'if (false)',
		'test': 'McpServerTest::test_search_and_cluster_preserve_acl_filtered_cursors',
	},
	{
		'name': 'resource URIs resolve only their page path',
		'file': 'src/class/mcpserver.php',
		'fixed': "$tag = trim($parts['path'] ?? '', '/');",
		'broken': "$tag = trim($parts['host'] . ($parts['path'] ?? ''), '/');",
		'test': 'McpServerTest::test_resource_templates_and_reads_use_same_documents',
	},
	{
		'name': 'private content becomes an MCP error',
		'file': 'src/class/mcpserver.php',
		'fixed': "'isError' => $result['status'] !== 200,",
		'broken': "'isError' => false,",
		'test': 'McpServerTest::test_private_content_is_an_mcp_error_not_a_document',
	},
	{
		'name': 'unknown methods use the method-not-found code',
		'file': 'src/class/mcpserver.php',
		'fixed': "return $this->error($id, -32601, 'Method not found');",
		'broken': "return $this->error($id, -32600, 'Invalid Request');",
		'test': 'McpServerTest::test_protocol_errors_and_notifications',
	},
	{
		'name': 'disposable sites use an explicit source directory',
		'file': 'src/cli/mcp-server.php',
		'fixed': "$source_directory = getenv('WACKO_MCP_SOURCE') ?: dirname(__DIR__);",
		'broken': '$source_directory = dirname(__DIR__);',
		'test': 'McpProcessTest::test_sidecar_speaks_json_rpc_over_stdio',
	},
	{
		'name': 'help does not open the database',
		'file': 'src/cli/mcp-server.php',
		'fixed': "if ($argument === '--help' || $argument === '-h')",
		'broken': 'if (false)',
		'test': 'McpProcessTest::test_help_does_not_open_configuration_or_database',
	},
	{
		'name': 'a wiki user is required before protocol input',
		'file': 'src/cli/mcp-server.php',
		'fixed': "if ($user === '')",
		'broken': 'if (false)',
		'test': 'McpProcessTest::test_user_option_is_required',
	},
	{
		'name': 'malformed JSON returns a parse error',
		'file': 'src/cli/mcp-server.php',
		'fixed': "\t\t$message = null;",
		'broken': "\t\t$message = [];",
		'test': 'McpProcessTest::test_sidecar_speaks_json_rpc_over_stdio',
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

	print(f"Verification of the fixes of stage 36 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 36 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
