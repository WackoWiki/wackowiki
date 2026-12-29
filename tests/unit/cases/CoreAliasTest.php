<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the aliases of the groups.
 *
 * The lists of the rights of the pages may name a group instead of a user.
 * The core replaces the name of the group with the names of its members.
 * The aliases are the legacy of the groups: the members of a group are held
 * in the configuration of the wiki, in one line that is separated by the
 * literal "\n" (see the class of the settings).
 *
 * The groups decide who may read, write, comment, create and upload, so a
 * mistake here shows a page to somebody who must not see it — or keeps the
 * wiki from answering at all.
 */
final class CoreAliasTest extends CoreTestCase
{
	public function test_core_expands_alias_of_a_group(): void
	{
		self::assertSame(
			"TestUser\nSecondUser",
			$this->engine->replace_aliases('Users'),
			'The core does not expand the alias of the group.'
		);
	}

	public function test_core_finds_alias_without_case(): void
	{
		self::assertSame(
			"TestUser\nSecondUser",
			$this->engine->replace_aliases('users'),
			'The core does not find the alias of the group.'
		);
	}

	public function test_core_keeps_other_entries_of_list(): void
	{
		self::assertSame(
			"*\nTestUser\nSecondUser\n\$",
			$this->engine->replace_aliases("*\nUsers\n\$"),
			'The core does not keep the other entries of the list.'
		);
	}

	public function test_core_expands_alias_of_a_group_that_is_a_member_of_another_group(): void
	{
		$this->database->aliases = [
			'Editors'	=> 'Reviewer',
			'Reviewer'	=> 'TestUser',
		];

		self::assertSame(
			'TestUser',
			$this->engine->replace_aliases('Editors'),
			'The core does not expand the alias of the group that is a member of another group.'
		);
	}

	public function test_core_keeps_denial_of_an_alias(): void
	{
		self::assertSame(
			"!TestUser\n!SecondUser",
			$this->engine->replace_aliases('!Users'),
			'The core does not keep the denial of the alias.'
		);
	}

	public function test_core_keeps_list_without_an_alias(): void
	{
		self::assertSame(
			'TestUser',
			$this->engine->replace_aliases('TestUser'),
			'The core does not keep the list without an alias.'
		);
	}

	public function test_core_does_not_expand_an_alias_that_holds_itself(): void
	{
		$this->database->aliases = ['TestUser' => 'TestUser'];

		// The core must not keep the expansion busy for ever.
		$limit = (int) ini_get('max_execution_time');
		set_time_limit(5);

		try {
			self::assertSame(
				'TestUser',
				$this->engine->replace_aliases('TestUser'),
				'The core does not stop the expansion of an alias that holds itself.'
			);
		}
		finally {
			set_time_limit($limit);
		}
	}

	public function test_core_does_not_expand_an_alias_that_holds_another_alias_that_holds_itself(): void
	{
		$this->database->aliases = [
			'Editors'	=> 'Reviewer',
			'Reviewer'	=> 'Reviewer',
		];

		// The core must not keep the expansion busy for ever.
		$limit = (int) ini_get('max_execution_time');
		set_time_limit(5);

		try {
			self::assertSame(
				'Reviewer',
				$this->engine->replace_aliases('Editors'),
				'The core does not stop the expansion of an alias that holds itself.'
			);
		}
		finally {
			set_time_limit($limit);
		}
	}
}
