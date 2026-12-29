<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the access control of the wiki.
 *
 * An access control list is a list of lines. A line holds the name of a
 * user, the name of a group, a star for everybody or a dollar sign for all
 * registered users. A name with an exclamation mark in front denies the
 * access instead of granting it.
 *
 * These rules decide who may read, write, comment, create and upload, so
 * they are security relevant: a mistake here shows a page to somebody who
 * must not see it.
 */
final class AccessControlTest extends UnitTestCase
{
	use CreatesWackoEngine;

	private const PAGE_ID = 42;

	public function test_empty_list_denies_everybody(): void
	{
		$engine = $this->create_engine();

		self::assertFalse($engine->check_acl('JohnDoe', ''));
		self::assertFalse($engine->check_acl('', ''));
		self::assertFalse($engine->check_acl(GUEST, ''));
	}

	public function test_star_grants_access_to_everybody(): void
	{
		$engine = $this->create_engine();

		self::assertTrue($engine->check_acl('JohnDoe', '*'));
		self::assertTrue($engine->check_acl('', '*'));
		self::assertTrue($engine->check_acl(GUEST, '*'));
	}

	public function test_negated_star_denies_everybody(): void
	{
		$engine = $this->create_engine();

		self::assertFalse($engine->check_acl('JohnDoe', '!*'));
		self::assertFalse($engine->check_acl('', '!*'));
		self::assertFalse($engine->check_acl(GUEST, '!*'));
	}

	public function test_dollar_sign_grants_access_to_registered_users_only(): void
	{
		$engine = $this->create_engine();

		self::assertTrue($engine->check_acl('JohnDoe', '$'));
		self::assertFalse($engine->check_acl('', '$'));
		self::assertFalse($engine->check_acl(GUEST, '$'));
	}

	public function test_negated_dollar_sign_denies_registered_users(): void
	{
		$engine = $this->create_engine();

		self::assertFalse($engine->check_acl('JohnDoe', '!$'));
		self::assertFalse($engine->check_acl('', '!$'));
	}

	public function test_user_is_allowed_by_their_own_name(): void
	{
		$engine = $this->create_engine();

		self::assertTrue($engine->check_acl('JohnDoe', 'JohnDoe'));
		self::assertFalse($engine->check_acl('JaneDoe', 'JohnDoe'));
	}

	public function test_user_name_is_matched_without_case(): void
	{
		$engine = $this->create_engine();

		self::assertTrue($engine->check_acl('JohnDoe', 'johndoe'));
		self::assertTrue($engine->check_acl('johndoe', 'JohnDoe'));
	}

	public function test_user_is_denied_by_negated_name(): void
	{
		$engine = $this->create_engine();

		self::assertFalse($engine->check_acl('JohnDoe', '!JohnDoe'));
		self::assertFalse($engine->check_acl('johndoe', '!JohnDoe'));
	}

	public function test_name_has_to_stand_alone_on_its_line(): void
	{
		$engine = $this->create_engine();

		self::assertFalse($engine->check_acl('JohnDoe', 'John'));
		self::assertFalse($engine->check_acl('John', 'JohnDoe'));
	}

	public function test_every_name_of_list_is_considered(): void
	{
		$engine = $this->create_engine();

		$list = "JohnDoe\nJaneDoe";

		self::assertTrue($engine->check_acl('JohnDoe', $list));
		self::assertTrue($engine->check_acl('JaneDoe', $list));
		self::assertFalse($engine->check_acl('JackDoe', $list));
	}

	public function test_spaces_in_list_are_ignored(): void
	{
		$engine = $this->create_engine();

		self::assertTrue($engine->check_acl('JohnDoe', ' John Doe '));
	}

	public function test_first_entry_of_list_decides(): void
	{
		$engine = $this->create_engine();

		// The list is read from the top, the first matching entry wins.
		self::assertTrue($engine->check_acl('', "*\n!*"));
		self::assertFalse($engine->check_acl('', "!*\n*"));
	}

	public function test_group_alias_is_replaced_by_its_members(): void
	{
		// The members of a group are stored in one line, separated by a
		// literal "\n" (see Wacko\Settings).
		$engine = $this->create_engine(['aliases' => ['Editors' => 'JohnDoe\nJaneDoe']]);

		self::assertTrue($engine->check_acl('JohnDoe', 'Editors'));
		self::assertTrue($engine->check_acl('JaneDoe', 'Editors'));
		self::assertFalse($engine->check_acl('JackDoe', 'Editors'));
	}

	public function test_negated_group_alias_denies_its_members(): void
	{
		$engine = $this->create_engine(['aliases' => ['Editors' => 'JohnDoe\nJaneDoe']]);

		self::assertFalse($engine->check_acl('JohnDoe', '!Editors'));
		self::assertFalse($engine->check_acl('JaneDoe', '!Editors'));
	}

	public function test_user_of_a_session_is_accepted_as_array(): void
	{
		$engine = $this->create_engine();

		self::assertTrue($engine->check_acl(['user_name' => 'JohnDoe'], 'JohnDoe'));
		self::assertFalse($engine->check_acl(['user_name' => 'JaneDoe'], 'JohnDoe'));
	}

	public function test_access_is_taken_from_list_of_page(): void
	{
		$engine = $this->create_engine();
		$this->database->acls[self::PAGE_ID]['read'] = 'JohnDoe';

		self::assertTrue($engine->has_access('read', self::PAGE_ID, 'JohnDoe'));
		self::assertFalse($engine->has_access('read', self::PAGE_ID, 'JaneDoe'));
	}

	public function test_every_privilege_has_its_own_list(): void
	{
		$engine = $this->create_engine();
		$this->database->acls[self::PAGE_ID]['read'] = '*';
		$this->database->acls[self::PAGE_ID]['write'] = 'JohnDoe';

		self::assertTrue($engine->has_access('read', self::PAGE_ID, 'JaneDoe'));
		self::assertFalse($engine->has_access('write', self::PAGE_ID, 'JaneDoe'));
		self::assertTrue($engine->has_access('write', self::PAGE_ID, 'JohnDoe'));
	}

	public function test_guest_is_denied_by_default_of_wiki(): void
	{
		$engine = $this->create_engine();
		$this->database->pages[self::PAGE_ID] = ['tag' => 'SomePage'];

		// The default of the wiki is "*" for reading and "$" for writing.
		self::assertTrue($engine->has_access('read', self::PAGE_ID, ''));
		self::assertFalse($engine->has_access('write', self::PAGE_ID, ''));
	}

	public function test_locked_wiki_only_allows_reading(): void
	{
		$engine = $this->create_engine(['acl_lock' => true]);
		$this->database->acls[self::PAGE_ID]['read'] = '*';
		$this->database->acls[self::PAGE_ID]['write'] = '*';

		self::assertTrue($engine->has_access('read', self::PAGE_ID, 'JohnDoe'));
		self::assertFalse($engine->has_access('write', self::PAGE_ID, 'JohnDoe'));
	}

	public function test_admin_is_allowed_to_do_everything(): void
	{
		$engine = $this->create_engine(['groups' => ['Admins' => [7]]]);
		$this->http->sess->user_profile = ['user_id' => 7, 'user_name' => 'AdminUser'];
		$this->database->acls[self::PAGE_ID]['write'] = 'JohnDoe';

		self::assertTrue($engine->has_access('write', self::PAGE_ID, 'AdminUser'));
	}

	public function test_admin_is_not_allowed_to_read_a_locked_wiki(): void
	{
		$engine = $this->create_engine(['acl_lock' => true, 'groups' => ['Admins' => [7]]]);
		$this->http->sess->user_profile = ['user_id' => 7, 'user_name' => 'AdminUser'];
		$this->database->acls[self::PAGE_ID]['write'] = '*';

		self::assertFalse($engine->has_access('write', self::PAGE_ID, 'AdminUser'));
	}

	public function test_user_names_of_list_are_sanitized(): void
	{
		$engine = $this->create_engine();

		self::assertSame(
			"JohnDoe\n!JaneDoe\n*",
			$engine->sanitize_acl_syntax("John Doe\n!Jane Doe\n*")
		);
	}

	public function test_sanitizing_keeps_structure_of_list(): void
	{
		$engine = $this->create_engine();

		self::assertSame(
			"JohnDoe\n\nJaneDoe",
			$engine->sanitize_acl_syntax("John Doe\n\nJane Doe")
		);
	}

	public function test_valid_list_is_accepted(): void
	{
		$engine = $this->create_engine();

		self::assertTrue($engine->validate_acl_syntax("JohnDoe\nJaneDoe", 'read'));
		self::assertTrue($engine->validate_acl_syntax("*\n\$", 'read'));
		self::assertTrue($engine->validate_acl_syntax("!*\n!$", 'read'));
		self::assertSame([], $engine->http->sess->sticky_messages);
	}

	public function test_list_with_a_space_is_rejected(): void
	{
		$engine = $this->create_engine();

		self::assertFalse($engine->validate_acl_syntax("John Doe", 'read'));
		self::assertCount(1, $engine->http->sess->sticky_messages);
	}

	public function test_rejected_list_is_reported(): void
	{
		$engine = $this->create_engine();

		$engine->validate_acl_syntax("John Doe", 'read');

		[$message, $type] = $engine->http->sess->sticky_messages[0];

		self::assertSame('error', $type);
		self::assertStringContainsString('John Doe', $message);
		self::assertStringContainsString('read', $message);
	}
}
