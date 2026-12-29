#!/usr/bin/env python3

"""
Verification of the fixes of stage 25 (minimal mail-queue CLI).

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
		'name': 'the command requires an explicit bounded run',
		'file': 'src/class/mailqueueapplication.php',
		'fixed': "if (!$options['help'] && !$options['once'] && !$options['loop'])",
		'broken': 'if (false)',
		'test': 'MailQueueCliTest::test_command_requires_once_mode',
	},
	{
		'name': 'the batch limit is validated',
		'file': 'src/class/mailqueueapplication.php',
		'fixed': "if ($value === '' || !ctype_digit($value) || (int) $value < 1 || (int) $value > 100)",
		'broken': 'if (false)',
		'test': 'MailQueueCliTest::test_command_rejects_an_invalid_limit',
	},
	{
		'name': 'the application honors the bounded batch limit',
		'file': 'src/class/mailqueueapplication.php',
		'fixed': "$outcomes = $this->worker->run_once($this->owner, $this->now, $limit);",
		'broken': "$outcomes = $this->worker->run_once($this->owner, $this->now, 100);",
		'test': 'MailQueueCliTest::test_application_delivers_only_bounded_batch',
	},
	{
		'name': 'help is answered before configuration and database boot',
		'file': 'src/cli/mail-queue.php',
		'fixed': "\tif ($options['help'])",
		'broken': '\tif (false)',
		'test': 'MailQueueCliTest::test_help_runs_through_real_command',
	},
	{
		'name': 'the CLI bootstrap starts no output buffer',
		'file': 'src/class/cli_bootstrap.php',
		'fixed': "\t\tini_set('default_charset', 'UTF-8');\n\t\tdate_default_timezone_set('UTC');",
		'broken': "\t\tob_start();\n\t\tini_set('default_charset', 'UTF-8');\n\t\tdate_default_timezone_set('UTC');",
		'test': 'MailQueueCliTest::test_worker_bootstrap_has_no_web_request_state',
	},
	{
		'name': 'the production transport accepts Settings without an engine',
		'file': 'src/class/emailtransport.php',
		'fixed': 'public function __construct(private Wacko|Settings $engine)',
		'broken': 'public function __construct(private Wacko $engine)',
		'test': 'MailQueueCliTest::test_worker_bootstrap_has_no_web_request_state',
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

	print(f"Verification of the fixes of stage 25 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 25 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
