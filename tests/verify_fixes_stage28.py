#!/usr/bin/env python3

"""
Verification of the fixes of stage 28 (structured events and digests).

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
		'name': 'structured metadata does not replace the event label',
		'file': 'src/class/mailqueue.php',
		'fixed': "$context['event_data'] = $message->event->to_array();",
		'broken': "$context['event'] = $message->event->to_array();",
		'test': 'MailDigestTest::test_structured_events_round_trip_through_queue',
	},
	{
		'name': 'immediate candidates exclude digest rows',
		'file': 'src/class/mailqueue.php',
		'fixed': "'AND digest_key IS NULL ' .",
		'broken': '',
		'test': 'MailDigestTest::test_structured_events_round_trip_through_queue',
	},
	{
		'name': 'an active lease in any row blocks the whole digest group',
		'file': 'src/class/mailqueue.php',
		'fixed': "\t\t\t\t'WHERE queue_id = ' . (int) $row['queue_id'] . ' ' .\n\t\t\t\t\t'AND status IN (' . self::PENDING . ', ' . self::RETRY . ', ' . self::LEASED . ') ' .\n\t\t\t\t\t'AND available_at <= ' . $this->db->q($this->db->date($now)) . ' ' .\n\t\t\t\t\t'AND (lease_expires IS NULL OR lease_expires <= ' . $this->db->q($this->db->date($now)) . ') ' .",
		'broken': "\t\t\t\t'WHERE queue_id = ' . (int) $row['queue_id'] . ' ' .\n\t\t\t\t\t'AND status IN (' . self::PENDING . ', ' . self::RETRY . ', ' . self::LEASED . ') ' .\n\t\t\t\t\t'AND available_at <= ' . $this->db->q($this->db->date($now)) . ' ' .\n\t\t\t\t\t'AND 1 = 1 ' .",
		'test': 'MailDigestTest::test_group_claim_does_not_steal_an_active_row',
	},
	{
		'name': 'every event is rechecked before composition',
		'file': 'src/class/mailworker.php',
		'fixed': '$allowed[] = $message;',
		'broken': '$rejected[] = $message;',
		'test': 'MailDigestTest::test_denied_events_are_omitted_from_digest',
	},
	{
		'name': 'an empty digest is suppressed',
		'file': 'src/class/mailworker.php',
		'fixed': 'if ($allowed === [])',
		'broken': 'if (false)',
		'test': 'MailDigestTest::test_an_empty_digest_is_suppressed_without_transport',
	},
	{
		'name': 'large digest groups use bounded batches',
		'file': 'src/class/mailqueue.php',
		'fixed': "array_slice($group['rows'], 0, 100)",
		'broken': "$group['rows']",
		'test': 'MailDigestTest::test_large_digest_groups_are_claimed_in_bounded_batches',
	},
	{
		'name': 'digest delivery uses the composed message',
		'file': 'src/class/mailworker.php',
		'fixed': '$message = $this->composer->compose($allowed, $recipient);',
		'broken': "return $this->finish_digest($rows, MailQueue::DEAD, 'The digest composer is not configured', 'configuration', $now);",
		'test': 'MailDigestTest::test_worker_delivers_one_digest_and_deletes_its_rows',
	},
	{
		'name': 'digest scheduling uses the interval boundary',
		'file': 'src/class/maildispatcher.php',
		'fixed': "$available_at = $message->available_at ?? ($digest\n\t\t\t? (intdiv($now, $this->digest_interval) + 1) * $this->digest_interval\n\t\t\t: $now);",
		'broken': '$available_at = $message->available_at ?? $now;',
		'test': 'MailDigestTest::test_digest_scheduling_uses_next_interval_boundary',
	},
	{
		'name': 'the digest composer caps the event count',
		'file': 'src/class/maildigestcomposer.php',
		'fixed': '$visible = array_slice($events, 0, self::MAX_EVENTS);',
		'broken': '$visible = $events;',
		'test': 'MailDigestTest::test_composer_sorts_caps_and_keeps_a_stable_id',
	},
	{
		'name': 'current recipient locale is resolved',
		'file': 'src/class/wackomaildispatchpolicy.php',
		'fixed': "$message = $message->with_recipient((string) $user['email'], (string) $user['user_name'], (string) ($user['user_lang'] ?? '') ?: null);",
		'broken': "$message = $message->with_recipient((string) $user['email'], (string) $user['user_name']);",
		'test': 'MailDispatchPolicyTest::test_current_recipient_address_is_resolved',
	},
	{
		'name': 'the composer uses the recipient locale',
		'file': 'src/class/maildigestcomposer.php',
		'fixed': '$template = $this->text($event->template, $locale);',
		'broken': "$template = $this->text($event->template, 'en');",
		'test': 'MailDigestTest::test_composer_uses_recipient_locale',
	},
	{
		'name': 'the digest interval can be enabled in settings',
		'file': 'src/admin/module/config_email.php',
		'fixed': "$config['mail_queue_digest_interval']	= max(0, min(31536000, (int) $_POST['mail_queue_digest_interval']));",
		'broken': "$config['mail_queue_digest_interval']	= 0;",
		'test': 'AdminMailQueueTest::test_digest_interval_can_be_enabled',
	},
	{
		'name': 'the moderator producer attaches structured events',
		'file': 'src/class/wacko.php',
		'fixed': 'template: $body[0],',
		'broken': "template: '',",
		'test': 'MailDigestTest::test_moderator_producer_attaches_event_and_digest_key',
	},
	{
		'name': 'the watcher producer attaches structured events',
		'file': 'src/class/wacko.php',
		'fixed': "event: ($metadata['event'] ?? null) instanceof MailEvent ? $metadata['event'] : null,",
		'broken': 'event: null,',
		'test': 'MailDigestTest::test_watcher_producer_attaches_event_and_digest_key',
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

	print(f"Verification of the fixes of stage 28 in {ROOT}")
	failed = sum(not verify(fix) for fix in FIXES)

	if failed:
		print(f"{failed} of {len(FIXES)} fixes are not guarded.")
		return 1

	print(f"All {len(FIXES)} fixes of stage 28 are guarded.")
	return 0


if __name__ == '__main__':
	sys.exit(main())
