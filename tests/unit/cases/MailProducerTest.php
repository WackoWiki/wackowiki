<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/class/mailkind.php';

/**
 * Every producer of mail in the source has an explicit queue policy.
 */
final class MailProducerTest extends UnitTestCase
{
	private const REGISTRY = __DIR__ . '/../../../src/config/mail_producers.php';

	public function test_every_registered_producer_has_valid_metadata(): void
	{
		foreach (self::producers() as $id => $producer)
		{
			$kind = MailKind::from($producer['kind']);

			self::assertFileExists($producer['file'], $id);
			self::assertContains($producer['recipient'], ['current', 'snapshot'], $id);
			self::assertSame($kind->digest_eligible(), $producer['digest'], $id);
			self::assertSame($kind->requires_read_acl(), $producer['acl'] === 'read', $id);
			self::assertIsArray($producer['context'], $id);

			if (isset($producer['kind_when']))
			{
				self::assertSame(['verify'], array_keys($producer['kind_when']), $id);

				foreach ($producer['kind_when']['verify'] as $variant)
				{
					self::assertContains($variant, array_column(MailKind::cases(), 'value'), $id);
				}
			}

			foreach ($producer['context'] as $name)
			{
				self::assertMatchesRegularExpression('/^[a-z][a-z\d_]*$/', $name, $id);
			}

			if ($producer['method'] !== '')
			{
				self::assertStringContainsString(
					'function ' . $producer['method'] . '(',
					(string) file_get_contents($producer['file']),
					$id
				);
			}
		}
	}

	public function test_signup_mail_changes_its_kind_with_verification(): void
	{
		$producer = self::producers()['notify_user_signup'];

		self::assertSame('email_confirmation', $producer['kind']);
		self::assertSame(['verify' => ['email_confirmation', 'account']], $producer['kind_when']);
	}

	public function test_every_producer_in_source_is_registered_exactly_once(): void
	{
		$expected = [];

		foreach (self::producers() as $id => $producer)
		{
			self::assertArrayNotHasKey($id, $expected, 'The producer is registered twice: ' . $id);
			$expected[$id] = $producer['file'];
		}

		$expected_calls = array_count_values($expected);
		ksort($expected_calls);
		$actual_calls = [];

		foreach ($this->source_files() as $file)
		{
			$source = (string) file_get_contents($file);
			$count = preg_match_all('/->(?:send_user_email|send_user_message|send_mail_message)\s*\(/', $source, $unused);

			// These two files are the transport boundary, not message producers.
			if (!in_array($file, ['src/class/wacko.php', 'src/class/emailtransport.php'], true))
			{
				$count += preg_match_all('/\bnew\s+Email\s*\(/', $source, $unused);
			}

			if ($file === 'src/class/wacko.php')
			{
				// The generic compatibility wrapper and the raw-message dispatch
				// are forwarding calls inside the boundary, not producers.
				$count -= 2;
			}

			if ($count)
			{
				$actual_calls[$file] = $count;
			}
		}

		ksort($actual_calls);
		self::assertSame($expected_calls, $actual_calls, 'The mail producers and the registry differ.');
	}

	public function test_registry_has_no_missing_kind(): void
	{
		$registered = [];

		foreach (self::producers() as $producer)
		{
			$registered[$producer['kind']] = true;
		}

		$registered = array_keys($registered);
		sort($registered);

		self::assertSame(
			[
				MailKind::ACCOUNT->value,
				MailKind::EMAIL_CONFIRMATION->value,
				MailKind::GENERIC->value,
				MailKind::MASS_MAIL->value,
				MailKind::MODERATOR->value,
				MailKind::PASSWORD_RESET->value,
				MailKind::PRIVATE_MESSAGE->value,
				MailKind::TEST->value,
				MailKind::WATCH->value,
			],
			$registered
		);
	}

	/**
	 * @return array<string, array{kind: string, method: string, file: string, recipient: string, acl: string, digest: bool, context: list<string>}>
	 */
	private static function producers(): array
	{
		static $producers = null;

		if ($producers === null)
		{
			$producers = require self::REGISTRY;
		}

		return $producers;
	}

	/**
	 * @return list<string>
	 */
	private function source_files(): array
	{
		$files = [];

		foreach (['src', 'community'] as $root)
		{
			$iterator = new RecursiveIteratorIterator(
				new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
			);

			foreach ($iterator as $file)
			{
				if (!$file->isFile() || $file->getExtension() !== 'php')
				{
					continue;
				}

				$path = $file->getPathname();

				if (str_starts_with($path, 'src/vendor/'))
				{
					continue;
				}

				$files[] = $path;
			}
		}

		sort($files);

		return $files;
	}
}
