#!/usr/bin/env python3

"""
Verification of the fixes of stage 24 (worker leases and delivery).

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
		'name': 'an expired lease can be reclaimed',
		'file': 'src/class/mailqueue.php',
		'fixed': "'AND status IN (' . self::PENDING . ', ' . self::RETRY . ', ' . self::LEASED . ') ' .",
		'broken': "'AND status IN (' . self::PENDING . ', ' . self::RETRY . ') ' .",
		'test': 'MailWorkerTest::test_a_lease_is_atomic_and_a_stale_lease_can_be_recovered',
	},
	{
		'name': 'completion is fenced by the lease token',
		'file': 'src/class/mailqueue.php',
		'fixed': "\t\t$guard = 'queue_id = ' . $queue_id . ' AND lease_token = ' . $this->db->q($lease_token);",
		'broken': "\t\t$guard = 'queue_id = ' . $queue_id;",
		'test': 'MailWorkerTest::test_a_wrong_completion_token_does_not_change_message',
	},
	{
		'name': 'a permanent failure becomes dead immediately',
		'file': 'src/class/mailworker.php',
		'fixed': "$status = $result->status === MailTransportResult::DEAD || $row['attempts'] >= $this->max_attempts",
		'broken': "$status = $row['attempts'] >= $this->max_attempts",
		'test': 'MailWorkerTest::test_a_permanent_failure_dies_immediately',
	},
	{
		'name': 'the last allowed attempt becomes dead instead of retrying',
		'file': 'src/class/mailworker.php',
		'fixed': "$status = $result->status === MailTransportResult::DEAD || $row['attempts'] >= $this->max_attempts",
		'broken': "$status = $result->status === MailTransportResult::DEAD || $row['attempts'] > $this->max_attempts",
		'test': 'MailWorkerTest::test_a_transient_failure_retries_with_backoff_and_dies_after_last_attempt',
	},
	{
		'name': 'retry backoff is capped at one day',
		'file': 'src/class/mailworker.php',
		'fixed': "\t\t$index = max(0, min(count($delays) - 1, $attempts - 1));",
		'broken': "\t\t$index = max(0, min(count($delays) - 1, $attempts));",
		'test': 'MailWorkerTest::test_retry_backoff_is_capped_at_one_day',
	},
	{
		'name': 'dispatch suppression does not invoke the transport',
		'file': 'src/class/mailworker.php',
		'fixed': "\t\t\t\tif (!$this->policy->allows($message, $now))",
		'broken': "\t\t\t\tif ($this->policy->allows($message, $now))",
		'test': 'MailWorkerTest::test_policy_suppression_does_not_invoke_transport',
	},
	{
		'name': 'terminal rows scrub the sensitive payload',
		'file': 'src/class/mailqueue.php',
		'fixed': "\t\t\t\t\t'recipient_email = \\'\\', recipient_name = \\'\\', ' .\n"
			"\t\t\t\t\t'sender_email = NULL, sender_name = NULL, ' .\n"
			"\t\t\t\t\t'subject = \\'\\', body = \\'\\', headers_json = \\'[]\\', context_json = \\'{}\\', ' .",
		'broken': '',
		'test': 'MailWorkerTest::test_a_transient_failure_retries_with_backoff_and_dies_after_last_attempt',
	},
	{
		'name': 'expired rows enter the terminal expired state',
		'file': 'src/class/mailqueue.php',
		'fixed': "'status = ' . self::EXPIRED . ', ' .",
		'broken': "'status = ' . self::RETRY . ', ' .",
		'test': 'MailWorkerTest::test_an_expired_message_is_not_delivered',
	},
	{
		'name': 'expiry does not steal an active lease',
		'file': 'src/class/mailqueue.php',
		'fixed': "'(status = ' . self::LEASED . ' AND (lease_expires IS NULL OR lease_expires <= ' . $date . ')))'",
		'broken': "'(status = ' . self::LEASED . '))'",
		'test': 'MailWorkerTest::test_expiry_does_not_steal_an_active_lease_but_recovers_an_abandoned_one',
	},
	{
		'name': 'expiry consumes the bounded batch budget',
		'file': 'src/class/mailworker.php',
		'fixed': 'for ($i = count($outcomes); $i < $limit; $i++)',
		'broken': 'for ($i = 0; $i < $limit; $i++)',
		'test': 'MailWorkerTest::test_expiry_consumes_batch_limit',
	},
	{
		'name': 'malformed message metadata becomes a retry',
		'file': 'src/class/mailworker.php',
		'fixed': '''\t\t\ttry
\t\t\t{
\t\t\t\t$message = $this->message($row);

\t\t\t\tif (!$this->policy->allows($message, $now))''',
		'broken': '''\t\t\t$message = $this->message($row);

\t\t\ttry
\t\t\t{
\t\t\t\tif (!$this->policy->allows($message, $now))''',
		'test': 'MailWorkerTest::test_malformed_message_metadata_becomes_a_retry',
	},
	{
		'name': 'queue timestamps are read as UTC',
		'file': 'src/class/mailworker.php',
		'fixed': "$timestamp = strtotime($value . ' UTC');",
		'broken': '$timestamp = strtotime($value);',
		'test': 'MailWorkerTest::test_queue_timestamps_are_read_as_utc',
	},
	{
		'name': 'lease token generation is injected',
		'file': 'src/class/mailqueue.php',
		'fixed': 'return ($this->uuid_factory)();',
		'broken': 'return $this->random_uuid();',
		'test': 'MailWorkerTest::test_a_lease_is_atomic_and_a_stale_lease_can_be_recovered',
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

	print(f"Verification of the fixes of stage 24 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 24 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
