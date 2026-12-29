#!/usr/bin/env python3

"""
Verification of the fixes of stage 26 (queue integration and dispatch policy).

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
		'name': 'synchronous delivery remains the default',
		'file': 'src/config/config_defaults.php',
		'fixed': "'mail_queue_enabled'\t\t\t=> 0,",
		'broken': "'mail_queue_enabled'\t\t\t=> 1,",
		'test': 'MailDispatchTest::test_synchronous_delivery_remains_default',
	},
	{
		'name': 'opt-in queue mode does not call the synchronous transport',
		'file': 'src/class/wacko.php',
		'fixed': "if ($this->db->get_int('mail_queue_enabled'))",
		'broken': 'if (false)',
		'test': 'MailDispatchTest::test_queue_mode_enqueues_without_calling_transport',
	},
	{
		'name': 'credential mail has a short default expiry',
		'file': 'src/class/mailkind.php',
		'fixed': 'return $this->credential() ? min(3600, $general) : $general;',
		'broken': 'return $general;',
		'test': 'MailDispatchTest::test_password_mail_uses_token_dedupe_and_credential_expiry',
	},
	{
		'name': 'credential dedupe includes the token hash',
		'file': 'src/class/wacko.php',
		'fixed': "'dedupe_key' => 'password_reset:' . (int) $user['user_id'] . ':' . $token_hash,",
		'broken': "'dedupe_key' => 'password_reset:' . (int) $user['user_id'],",
		'test': 'MailDispatchTest::test_password_mail_uses_token_dedupe_and_credential_expiry',
	},
	{
		'name': 'current recipients are resolved at dispatch',
		'file': 'src/class/wackomaildispatchpolicy.php',
		'fixed': "$message = $message->with_recipient((string) $user['email'], (string) $user['user_name']);",
		'broken': '$message = $message;',
		'test': 'MailDispatchPolicyTest::test_current_recipient_address_is_resolved',
	},
	{
		'name': 'pending and denied accounts are suppressed',
		'file': 'src/class/wackomaildispatchpolicy.php',
		'fixed': "|| (int) $user['account_status'] !== 0",
		'broken': '|| false',
		'test': 'MailDispatchPolicyTest::test_a_pending_or_denied_recipient_is_suppressed',
	},
	{
		'name': 'changed or consumed credentials are suppressed',
		'file': 'src/class/wackomaildispatchpolicy.php',
		'fixed': "return $expected !== '' && $current !== '' && hash_equals($current, $expected);",
		'broken': "return $expected !== '' && $current !== '';",
		'test': 'MailDispatchPolicyTest::test_password_reset_token_revocation_and_address_changes_are_suppressed',
	},
	{
		'name': 'read access is rechecked at dispatch',
		'file': 'src/class/wackomaildispatchpolicy.php',
		'fixed': "if ($kind->requires_read_acl() && !$this->objects_allow($message, $recipient))",
		'broken': 'if (false)',
		'test': 'MailDispatchPolicyTest::test_read_access_revoked_after_enqueue_is_suppressed',
	},
	{
		'name': 'comment parent access is rechecked',
		'file': 'src/class/mailaccess.php',
		'fixed': 'if ($comment_on_id && !$this->can_read($comment_on_id, $user, $seen))',
		'broken': 'if (false)',
		'test': 'MailDispatchPolicyTest::test_comment_and_parent_acl_changes_are_honored',
	},
	{
		'name': 'deleted pages are suppressed',
		'file': 'src/class/mailaccess.php',
		'fixed': "if ($page === null || (int) $page['deleted'] === 1)",
		'broken': 'if ($page === null)',
		'test': 'MailDispatchPolicyTest::test_deleted_pages_and_comments_are_suppressed',
	},
	{
		'name': 'missing ACLs inherit from the parent page',
		'file': 'src/class/mailaccess.php',
		'fixed': 'return $this->read_list($parent_id, $seen);',
		'broken': "return '';",
		'test': 'MailDispatchPolicyTest::test_group_aliases_and_inherited_acls_are_evaluated',
	},
	{
		'name': 'deleted files are suppressed',
		'file': 'src/class/wackomaildispatchpolicy.php',
		'fixed': "&& !(int) $file['deleted']",
		'broken': '&& true',
		'test': 'MailDispatchPolicyTest::test_a_deleted_file_is_suppressed',
	},
	{
		'name': 'the worker uses the resolved recipient',
		'file': 'src/class/mailworker.php',
		'fixed': 'if ($this->policy instanceof MailRecipientPolicy)',
		'broken': 'if (false)',
		'test': 'MailDispatchPolicyTest::test_worker_resolves_recipients_and_suppresses_revoked_access',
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

	print(f"Verification of the fixes of stage 26 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 26 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
