#!/usr/bin/env python3

"""
Verification of the fixes of stage 23 (durable mail queue and deduplication).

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
		'name': 'dedupe inserts are atomic on SQLite',
		'file': 'src/class/mailqueue.php',
		'fixed': "\t\telse if ($this->db->is_sqlite())\n\t\t{\n\t\t\t$sql .= ' ON CONFLICT (dedupe_hash) DO NOTHING';",
		'broken': "\t\telse if ($this->db->is_sqlite())\n\t\t{",
		'test': 'MailQueueTest::test_enqueue_with_same_dedupe_key_returns_existing_row',
	},
	{
		'name': 'dedupe is scoped by recipient',
		'file': 'src/class/mailqueue.php',
		'fixed': "hash('sha256', $message->email_to . \"\\0\" . $message->dedupe_key)",
		'broken': "hash('sha256', $message->dedupe_key)",
		'test': 'MailQueueTest::test_dedupe_is_scoped_by_recipient',
	},
	{
		'name': 'retry rows are due candidates but leased rows are not',
		'file': 'src/class/mailqueue.php',
		'fixed': "'WHERE status IN (' . self::PENDING . ', ' . self::RETRY . ') ' .",
		'broken': "'WHERE status IN (' . self::PENDING . ') ' .",
		'test': 'MailQueueTest::test_due_orders_by_priority_and_excludes_ineligible_rows',
	},
	{
		'name': 'expired messages are not due',
		'file': 'src/class/mailqueue.php',
		'fixed': "\t\t\t\t'AND (expires_at IS NULL OR expires_at > ' . $this->db->q($this->db->date($now)) . ') ' .",
		'broken': '',
		'test': 'MailQueueTest::test_due_orders_by_priority_and_excludes_ineligible_rows',
	},
	{
		'name': 'due messages are ordered by priority and creation',
		'file': 'src/class/mailqueue.php',
		'fixed': "'ORDER BY priority ASC, created ASC, queue_id ASC ' .",
		'broken': "'ORDER BY created ASC, queue_id ASC ' .",
		'test': 'MailQueueTest::test_due_orders_by_priority_and_excludes_ineligible_rows',
	},
	{
		'name': 'structured message context is stored as JSON',
		'file': 'src/class/mailqueue.php',
		'fixed': "'context_json' => json_encode($message->context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),",
		'broken': "'context_json' => '{}',",
		'test': 'MailQueueTest::test_enqueue_stores_message_and_its_metadata',
	},
	{
		'name': 'the queue upgrade is idempotent',
		'file': 'src/setup/database/sqlite_updates.php',
		'fixed': "\t['CREATE TABLE IF NOT EXISTS', 'CREATE UNIQUE INDEX IF NOT EXISTS', 'CREATE INDEX IF NOT EXISTS'],",
		'broken': "\t['CREATE TABLE', 'CREATE UNIQUE INDEX', 'CREATE INDEX'],",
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

	print(f"Verification of the fixes of stage 23 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 23 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
