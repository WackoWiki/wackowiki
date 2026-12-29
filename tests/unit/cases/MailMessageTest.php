<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/class/mailmessage.php';

/**
 * The immutable message and its delivery metadata.
 */
final class MailMessageTest extends UnitTestCase
{
	public function test_message_carries_its_complete_metadata(): void
	{
		$message = $this->message(MailKind::WATCH, [
			'headers' => ['Message-ID' => '<message-1@example.test>'],
			'email_from' => 'noreply@example.test',
			'name_from' => 'Example Wiki',
			'recipient_user_id' => 2,
			'page_id' => 4,
			'object_id' => 6,
			'revision_id' => 8,
			'locale' => 'en',
			'dedupe_key' => 'watch:2:4:6',
			'digest_key' => 'watch:2:daily',
			'available_at' => 100,
			'expires_at' => 200,
			'context' => ['revision_id' => 8],
		]);

		self::assertSame('tester@example.test', $message->email_to);
		self::assertSame('Test User', $message->name_to);
		self::assertSame('The subject', $message->subject);
		self::assertSame('The body', $message->body);
		self::assertSame(['Message-ID' => '<message-1@example.test>'], $message->headers);
		self::assertSame('noreply@example.test', $message->email_from);
		self::assertSame('Example Wiki', $message->name_from);
		self::assertSame(2, $message->recipient_user_id);
		self::assertSame(4, $message->page_id);
		self::assertSame(6, $message->object_id);
		self::assertSame(8, $message->revision_id);
		self::assertSame('en', $message->locale);
		self::assertSame('watch:2:4:6', $message->dedupe_key);
		self::assertSame('watch:2:daily', $message->digest_key);
		self::assertSame(100, $message->available_at);
		self::assertSame(200, $message->expires_at);
		self::assertSame(['revision_id' => 8], $message->context);
		self::assertSame(75, $message->priority());
		self::assertTrue($message->digest_eligible());
		self::assertTrue($message->requires_read_acl());
	}

	public function test_every_kind_has_a_priority_and_dispatch_policy(): void
	{
		$priorities = [
			MailKind::PASSWORD_RESET->value => 0,
			MailKind::EMAIL_CONFIRMATION->value => 0,
			MailKind::ACCOUNT->value => 50,
			MailKind::PRIVATE_MESSAGE->value => 50,
			MailKind::GENERIC->value => 50,
			MailKind::TEST->value => 50,
			MailKind::WATCH->value => 75,
			MailKind::MODERATOR->value => 75,
			MailKind::MASS_MAIL->value => 100,
		];

		foreach (MailKind::cases() as $kind)
		{
			self::assertSame($priorities[$kind->value], $kind->priority(), $kind->value);
			self::assertIsBool($kind->digest_eligible(), $kind->value);
			self::assertIsBool($kind->requires_read_acl(), $kind->value);
		}

		self::assertTrue(MailKind::WATCH->digest_eligible());
		self::assertTrue(MailKind::MODERATOR->digest_eligible());
		self::assertTrue(MailKind::WATCH->requires_read_acl());
		self::assertTrue(MailKind::MODERATOR->requires_read_acl());
		self::assertFalse(MailKind::PASSWORD_RESET->digest_eligible());
		self::assertFalse(MailKind::ACCOUNT->digest_eligible());
	}

	public function test_a_digest_needs_an_eligible_kind_and_an_explicit_key(): void
	{
		self::assertTrue($this->message(MailKind::WATCH, ['digest_key' => 'daily'])->digest_eligible());
		self::assertFalse($this->message(MailKind::WATCH)->digest_eligible());
		self::assertFalse($this->message(MailKind::ACCOUNT)->digest_eligible());
		$this->expectException(LogicException::class);
		$this->message(MailKind::ACCOUNT, ['digest_key' => 'daily']);
	}

	public function test_recipient_subject_and_body_are_required(): void
	{
		$this->expectException(InvalidArgumentException::class);
		$this->message(MailKind::GENERIC, ['email_to' => ' ']);
	}

	public function test_a_header_name_cannot_contain_a_line_break(): void
	{
		$this->expectException(InvalidArgumentException::class);
		$this->message(MailKind::GENERIC, ['headers' => ["Bad\nHeader" => 'value']]);
	}

	public function test_a_header_value_must_be_a_text(): void
	{
		$this->expectException(InvalidArgumentException::class);
		$this->message(MailKind::GENERIC, ['headers' => ['X-Test' => 42]]);
	}

	public function test_expiry_cannot_precede_delivery_time(): void
	{
		$this->expectException(InvalidArgumentException::class);
		$this->message(MailKind::GENERIC, ['available_at' => 200, 'expires_at' => 100]);
	}

	public function test_ids_cannot_be_negative(): void
	{
		$this->expectException(InvalidArgumentException::class);
		$this->message(MailKind::GENERIC, ['page_id' => -1]);
	}

	/**
	 * @param array<string, mixed> $overrides
	 */
	private function message(MailKind $kind, array $overrides = []): MailMessage
	{
		$values = array_merge([
			'kind' => $kind,
			'email_to' => 'tester@example.test',
			'name_to' => 'Test User',
			'subject' => 'The subject',
			'body' => 'The body',
		], $overrides);

		return new MailMessage(...$values);
	}
}
