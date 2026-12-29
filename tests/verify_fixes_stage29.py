#!/usr/bin/env python3

"""
Verification of the fixes of stage 29 (supervised mail queue loop).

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
		'name': 'once and loop are mutually exclusive',
		'file': 'src/class/mailqueueapplication.php',
		'fixed': "if ($options['once'] && $options['loop'])",
		'broken': 'if (false)',
		'test': 'MailQueueLoopTest::test_loop_options_and_validation',
	},
	{
		'name': 'interval requires loop mode',
		'file': 'src/class/mailqueueapplication.php',
		'fixed': "if ($options['explicit_interval'] && !$options['loop'])",
		'broken': 'if (false)',
		'test': 'MailQueueLoopTest::test_loop_options_and_validation',
	},
	{
		'name': 'the iteration bound is honored',
		'file': 'src/class/mailqueueloop.php',
		'fixed': 'while (!$this->terminate && ($this->max_iterations === null || $iterations < $this->max_iterations))',
		'broken': 'while (!$this->terminate && ($this->max_iterations === null || $iterations < 1))',
		'test': 'MailQueueLoopTest::test_loop_runs_bounded_iterations_and_stops_cleanly',
	},
	{
		'name': 'the loop sleeps between batches',
		'file': 'src/class/mailqueueloop.php',
		'fixed': "($this->sleeper)($options['interval']);",
		'broken': ';',
		'test': 'MailQueueLoopTest::test_an_empty_loop_iteration_still_observes_interval',
	},
	{
		'name': 'a running loop keeps a running heartbeat',
		'file': 'src/class/mailqueueapplication.php',
		'fixed': "$this->queue?->finish_worker($this->owner, $this->now, ['summary' => $summary, 'purged' => $purged], $running);",
		'broken': "$this->queue?->finish_worker($this->owner, $this->now, ['summary' => $summary, 'purged' => $purged]);",
		'test': 'MailQueueLoopTest::test_loop_runs_bounded_iterations_and_stops_cleanly',
	},
	{
		'name': 'SIGTERM sets the stop flag',
		'file': 'src/class/mailqueueloop.php',
		'fixed': '$this->terminate = true;',
		'broken': '$this->terminate = false;',
		'test': 'MailQueueLoopTest::test_sigterm_stops_after_current_batch',
	},
	{
		'name': 'the stop reason reflects the final signal state',
		'file': 'src/class/mailqueueloop.php',
		'fixed': "$reason = $this->terminate || $this->max_iterations === null ? 'signal' : 'iteration_limit';",
		'broken': "$reason = 'iteration_limit';",
		'test': 'MailQueueLoopTest::test_sigterm_stops_after_current_batch',
	},
	{
		'name': 'failure also stops the worker heartbeat',
		'file': 'src/class/mailqueueloop.php',
		'fixed': '$this->application->stop();',
		'broken': ';',
		'test': 'MailQueueLoopTest::test_a_failure_still_stops_worker_heartbeat',
	},
	{
		'name': 'previous signal handlers are restored',
		'file': 'src/class/mailqueueloop.php',
		'fixed': 'pcntl_signal(SIGTERM, $previous_term);',
		'broken': 'pcntl_signal(SIGTERM, $handler);',
		'test': 'MailQueueLoopTest::test_previous_signal_handlers_are_restored',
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

	print(f"Verification of the fixes of stage 29 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 29 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
