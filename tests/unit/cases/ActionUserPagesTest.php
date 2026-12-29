<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the actions of the pages of the user.
 *
 * The group holds the actions that show what belongs to a user: the pages
 * that they wrote, the changes that they made, the pages that they watch,
 * their groups, their bookmarks, the groups of the wiki and the list of its
 * users.
 */
final class ActionUserPagesTest extends ActionTestCase
{
	public function test_pages_of_user_are_listed(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('mypages');

		self::assertStringContainsString('href="/?page=TestPage"', $output);
		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output);
		self::assertStringContainsString('href="/?page=LinkingPage"', $output);
	}

	public function test_pages_of_visitor_are_not_listed(): void
	{
		$output = $this->request('mypages');

		self::assertStringContainsString('You\'re not logged in', $output);
	}

	public function test_changes_of_user_are_listed(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('mychanges');

		self::assertStringContainsString('href="/?page=TestPage"', $output);
		self::assertStringContainsString('href="/?page=TestPage/_revisions"', $output);
	}

	public function test_changes_of_visitor_are_not_listed(): void
	{
		$output = $this->request('mychanges');

		self::assertStringContainsString('You are not logged in', $output);
	}

	public function test_watched_pages_of_user_are_listed(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('mywatches');

		self::assertStringContainsString('List of all pages you follow for changes', $output);
		self::assertStringContainsString('href="/?page=WatchedPage"', $output);
	}

	public function test_watched_pages_of_user_are_listed_when_a_watch_has_no_page(): void
	{
		$this->login_as('TestUser');

		// The row of a watch may live on without the page that it watches:
		// the pages of the wiki may have been destroyed for good before the
		// watch was cleaned up. The list of the watched pages shows the
		// pages of the wiki, it must not break because of such a watch.
		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'watch (user_id, page_id, watch_time) ' .
			'VALUES (2, 999, \'2024-01-02 00:00:00\')'
		);

		$output = $this->request('mywatches');

		self::assertStringContainsString('href="/?page=WatchedPage"', $output);
		self::assertStringNotContainsString('page_id=999', $output);
	}

	public function test_groups_of_user_are_listed(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('mygroups');

		self::assertStringContainsString('TestUser: Group Associations', $output);
		self::assertStringContainsString('profile=Users', $output);
	}

	public function test_watched_pages_that_others_changed_are_listed(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('mychangeswatches');

		self::assertStringContainsString('List of all pages you watched that were edited by others', $output);
	}

	public function test_pages_of_user_hold_modes(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('userpages');

		self::assertStringContainsString('List your pages', $output);
		self::assertStringContainsString('mode=mychanges', $output);
		self::assertStringContainsString('mode=mywatches', $output);
		self::assertStringContainsString('mode=mychangeswatches', $output);
	}

	public function test_groups_of_users_are_listed(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('usergroups');

		self::assertStringContainsString('Groups of users:', $output);
		self::assertStringContainsString('profile=Users', $output);
		self::assertStringContainsString('>TestUser</a>', $output);
	}

	public function test_groups_of_users_are_all_listed_to_administrator(): void
	{
		$this->login_as('Admin');

		$output = $this->request('usergroups');

		self::assertStringContainsString('profile=Admins', $output);
		self::assertStringContainsString('profile=Users', $output);
		self::assertStringContainsString('profile=Moderator', $output);
	}

	public function test_watchers_of_page_are_listed(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('watchers');

		self::assertStringContainsString('List of watchers for', $output);
	}

	public function test_watchers_of_page_are_hidden_from_visitor(): void
	{
		$output = $this->request('watchers');

		self::assertStringContainsString('You are not the owner of this page', $output);
	}

	public function test_bookmarks_of_user_are_listed(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('menu');

		self::assertStringContainsString('name="edit_bookmarks"', $output);
		self::assertStringContainsString('Test Page', $output);
		self::assertStringContainsString('TestPage', $output);
	}

	public function test_bookmarks_of_visitor_are_empty(): void
	{
		$output = $this->request('menu');

		self::assertStringNotContainsString('name="edit_bookmarks"', $output);
	}

	public function test_groups_of_profile_of_user_are_listed(): void
	{
		$this->login_as('TestUser');

		// The user 2 is a member of the groups "Users" and "Reviewer".
		$output = $this->request('users', ['profile' => 'TestUser']);

		self::assertStringContainsString('profile=Users', $output);
		self::assertStringContainsString('profile=Reviewer', $output);
	}

	public function test_groups_of_wiki_are_listed(): void
	{
		$output = $this->request('groups');

		self::assertStringContainsString('profile=Admins', $output);
		self::assertStringContainsString('profile=Users', $output);
		self::assertStringContainsString('profile=Moderator', $output);
	}

	public function test_groups_without_members_are_not_listed(): void
	{
		$this->login_as('TestUser');

		// The wiki knows the groups, but none of them has a member. The
		// action must not walk through a list of groups that is not there.
		$this->database->sql_query(
			'DELETE FROM ' . $this->database->table_prefix . 'usergroup_member'
		);

		$output = $this->request('usergroups');

		self::assertStringNotContainsString('profile=Users', $output);
		self::assertStringNotContainsString('profile=Admins', $output);
		self::assertStringNotContainsString('profile=Moderator', $output);
	}

	public function test_users_of_wiki_are_listed(): void
	{
		$output = $this->request('users');

		self::assertStringContainsString('profile=Admin"', $output);
		self::assertStringContainsString('profile=TestUser"', $output);
		self::assertStringContainsString('profile=SecondUser"', $output);
	}
}
