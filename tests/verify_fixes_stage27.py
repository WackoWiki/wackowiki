#!/usr/bin/env python3

"""
Verification of the fixes of stage 27 (queue operation and rollout).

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
		'name': 'worker heartbeat is an upsert',
		'file': 'src/class/mailqueue.php',
		'fixed': "$sql .= ' ON CONFLICT (worker_id) DO UPDATE SET ' .\n\t\t\t\t'host = EXCLUDED.host, pid = EXCLUDED.pid, started = EXCLUDED.started, ' .\n\t\t\t\t'heartbeat = EXCLUDED.heartbeat, stopped = NULL, last_result = EXCLUDED.last_result';",
		'broken': '',
		'test': 'MailQueueOperationTest::test_worker_heartbeat_is_upserted_and_finished',
	},
	{
		'name': 'metrics use the oldest pending delivery time',
		'file': 'src/class/mailqueue.php',
		'fixed': 'SELECT MIN(available_at) AS oldest FROM',
		'broken': 'SELECT MAX(available_at) AS oldest FROM',
		'test': 'MailQueueOperationTest::test_metrics_include_queue_depth_age_and_workers',
	},
	{
		'name': 'only retry rows can be requeued',
		'file': 'src/class/mailqueue.php',
		'fixed': "'WHERE queue_id = ' . $queue_id . ' AND status = ' . self::RETRY",
		'broken': "'WHERE queue_id = ' . $queue_id . ' AND status = ' . self::DEAD",
		'test': 'MailQueueOperationTest::test_only_an_intact_retry_row_can_be_requeued',
	},
	{
		'name': 'retention deletes only terminal rows',
		'file': 'src/class/mailqueue.php',
		'fixed': "'DELETE FROM ' . $this->table() . ' WHERE last_attempt_at <= ' . $cutoff .\n\t\t\t\t' AND status IN (' . self::DEAD . ', ' . self::EXPIRED . ', ' . self::SUPPRESSED . ')'",
		'broken': "'DELETE FROM ' . $this->table() . ' WHERE last_attempt_at <= ' . $cutoff .\n\t\t\t\t' AND status = ' . self::PENDING",
		'test': 'MailQueueOperationTest::test_retention_purges_only_old_terminal_rows',
	},
	{
		'name': 'the configured default batch is used without an explicit limit',
		'file': 'src/class/mailqueueapplication.php',
		'fixed': "$limit = $options['explicit_limit'] ? $options['limit'] : $this->default_limit;",
		'broken': "$limit = $options['limit'];",
		'test': 'MailQueueOperationTest::test_application_uses_configured_limits_and_writes_health',
	},
	{
		'name': 'an old unfinished worker is stale',
		'file': 'src/class/mailqueue.php',
		'fixed': 'if ($heartbeat === false || $heartbeat <= $now - max(1, $lease_seconds) * 2)',
		'broken': 'if (false)',
		'test': 'MailQueueOperationTest::test_worker_health_distinguishes_running_stale_and_stopped',
	},
	{
		'name': 'help writes no worker heartbeat',
		'file': 'src/class/mailqueueapplication.php',
		'fixed': "if ($options['help'])",
		'broken': 'if (false)',
		'test': 'MailQueueOperationTest::test_help_writes_no_heartbeat',
	},
	{
		'name': 'the health screen does not expose the raw transport error',
		'file': 'src/admin/module/tool_mailqueue.php',
		'fixed': "Ut::html($row['last_error_class'] ?? '—')",
		'broken': "Ut::html($row['last_error'] ?? '—')",
		'test': 'AdminMailQueueTest::test_health_screen_shows_operational_state_without_sensitive_payload',
	},
	{
		'name': 'test mail distinguishes queued delivery',
		'file': 'src/admin/module/config_email.php',
		'fixed': "$engine->_t($engine->db->mail_queue_enabled ? 'TestEmailQueued' : 'TestEmailMessage')",
		'broken': "$engine->_t('TestEmailMessage')",
		'test': 'AdminMailQueueTest::test_test_mail_message_distinguishes_queued_from_sent',
	},
	{
		'name': 'mass mail distinguishes queued delivery',
		'file': 'src/admin/module/massemail.php',
		'fixed': "$engine->_t($engine->db->mail_queue_enabled ? 'MassemailQueued' : 'MassemailSend')",
		'broken': "$engine->_t('MassemailSend')",
		'test': 'AdminMailQueueTest::test_mass_mail_is_queued_and_deduplicated',
	},
	{
		'name': 'password recovery distinguishes queued delivery',
		'file': 'src/action/changepassword.php',
		'fixed': "$this->_t($this->db->mail_queue_enabled ? 'CodeWasQueued' : 'CodeWasSent')",
		'broken': "$this->_t('CodeWasSent')",
		'test': 'MailDispatchTest::test_password_recovery_action_says_code_is_queued',
	},
	{
		'name': 'the worker heartbeat upgrade is idempotent',
		'file': 'src/setup/database/sqlite_updates.php',
		'fixed': "$create_mail_worker_r6_3_3 = str_replace(\n\t['CREATE TABLE', 'CREATE INDEX'],",
		'broken': "$create_mail_worker_r6_3_3 = str_replace(\n\t['CREATE TABLE IF NOT EXISTS', 'CREATE INDEX'],",
		'test': 'InstallerSchemaTest::test_mail_queue_upgrade_is_registered_and_idempotent',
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

	print(f"Verification of the fixes of stage 27 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 27 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
