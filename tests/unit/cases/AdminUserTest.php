<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the modules of the administration panel that manage the
 * users of the wiki: the list of the users, the groups of the wiki and the
 * confirmation of the registrations.
 */
final class AdminUserTest extends AdminModuleTestCase
{
	/*
	 * The list of the users
	 */

	public function test_module_lists_users_of_wiki(): void
	{
		$output = $this->request('user_users');

		self::assertStringContainsString('User management', $output);
		self::assertStringContainsString('TestUser', $output);
		self::assertStringContainsString('SecondUser', $output);
		self::assertStringContainsString('Admin', $output);
	}

	public function test_list_of_users_holds_no_system_user(): void
	{
		$output = $this->request('user_users');

		// The system account is not a user of the wiki: the module
		// manages the accounts of the people only.
		self::assertStringNotContainsString('>System<', $output);
	}

	public function test_number_of_pages_of_list_agrees_with_number_of_users(): void
	{
		// The list shows one user per page, so the number of the pages
		// of the list is the number of the users of the wiki.
		$this->engine->set_user_setting('list_count', 1);

		$output = $this->request('user_users');

		// The wiki has four users: the administrator, the two ordinary
		// users and the account that waits for its confirmation. The
		// system account does not belong to them.
		self::assertSame(4, $this->pagination_pages($output));
	}

	public function test_search_for_a_user_narrows_list_down(): void
	{
		$output = $this->request('user_users', ['user' => 'Test']);

		self::assertStringContainsString('TestUser', $output);
		self::assertStringNotContainsString('SecondUser', $output);
	}

	public function test_filters_of_list_are_combined(): void
	{
		// The name of the user and the state of the account are two
		// filters of the same list: they have to work together.
		$output = $this->request('user_users', ['user' => 'Test', 'account_status' => '0']);

		self::assertStringContainsString('TestUser', $output);
		self::assertStringNotContainsString('SecondUser', $output);

		$output = $this->request('user_users', ['user' => 'Test', 'account_status' => '1']);

		self::assertStringNotContainsString('TestUser', $output);
		self::assertStringContainsString('Matching users not found', $output);
	}

	public function test_users_are_sorted_by_their_name(): void
	{
		$output = $this->request('user_users', ['order' => 'user_asc']);

		$first = $this->position_of_user($output, 'Admin');
		$second = $this->position_of_user($output, 'SecondUser');
		$third = $this->position_of_user($output, 'TestUser');

		self::assertNotFalse($first);
		self::assertNotFalse($second);
		self::assertNotFalse($third);
		self::assertLessThan($second, $first);
		self::assertLessThan($third, $second);
	}

	/*
	 * The details of a user
	 */

	public function test_details_of_a_user_are_shown(): void
	{
		$output = $this->request('user_users', ['user_id' => '2']);

		self::assertStringContainsString('TestUser', $output);
		self::assertStringContainsString('tester@example.test', $output);
		self::assertStringContainsString('Test User', $output);
	}

	public function test_details_of_a_missing_user_show_list(): void
	{
		$output = $this->request('user_users', ['user_id' => '9999']);

		// There is no such user: the module falls back to the list of
		// the users of the wiki.
		self::assertStringContainsString('User management', $output);
		self::assertStringContainsString('TestUser', $output);
	}

	public function test_details_of_a_user_show_name_of_every_language(): void
	{
		// The catalogue of the language of the visitor knows every language
		// of the wiki: the name of the language is the name of the visitor.
		$this->database->multilanguage = 1;
		$this->http->languages = ['en' => 'en', 'bn' => 'bn'];
		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'en';

		$output = $this->post('user_users', ['edit' => '1', 'user_id' => '2']);

		self::assertStringContainsString('>Bengalisch (bn)</option>', $output);
	}

	/*
	 * The creation of a user
	 */

	public function test_form_of_new_user_is_shown(): void
	{
		$output = $this->post('user_users', ['create' => '1']);

		self::assertStringContainsString('Add new user', $output);
		self::assertStringContainsString('name="add_user"', $output);
		self::assertStringContainsString('name="user_name"', $output);
	}

	public function test_a_new_user_with_different_passwords_is_not_created(): void
	{
		$output = $this->post('user_users', [
			'_action'		=> 'add_user',
			'user_name'	=> 'NewUser',
			'email'		=> 'new@example.test',
			'password'	=> 'the-password-of-the-user',
			'conf_password'	=> 'another-password',
		]);

		self::assertStringContainsString('Passwords didn\'t match', $output);
		self::assertNull($this->user_named('NewUser'));
	}

	public function test_a_new_user_with_an_invalid_name_is_not_created(): void
	{
		$output = $this->post('user_users', [
			'_action'		=> 'add_user',
			'user_name'	=> 'a',
			'email'		=> 'new@example.test',
			'password'	=> 'the-password-of-the-user',
			'conf_password'	=> 'the-password-of-the-user',
		]);

		self::assertStringNotContainsString('User added', $output);
		self::assertNull($this->user_named('a'));
	}

	public function test_a_new_user_is_created(): void
	{
		$output = $this->post('user_users', [
			'_action'		=> 'add_user',
			'user_name'	=> 'NewUser',
			'email'		=> 'new@example.test',
			'password'	=> 'the-password-of-the-user',
			'conf_password'	=> 'the-password-of-the-user',
			'user_lang'	=> 'en',
			'enabled'	=> '1',
		]);

		$user = $this->user_named('NewUser');

		self::assertNotNull($user, 'The user has not been created.');
		self::assertSame('new@example.test', $user['email']);
		self::assertSame(1, (int) $user['enabled']);

		// The administrator is sent to the page of the new user.
		self::assertStringContainsString('user_id=' . $user['user_id'], implode(' ', $this->redirect_urls()));
	}

	public function test_a_new_user_gets_settings_of_panels_of_wiki(): void
	{
		// the wiki has its own settings of the panels
		$this->engine->db->sticky_rails = 1;
		$this->engine->db->sticky_toc_neighbours = 9;
		$this->engine->db->color_scheme = 1;

		$this->post('user_users', [
			'_action'		=> 'add_user',
			'user_name'	=> 'NewUser',
			'email'		=> 'new@example.test',
			'password'	=> 'the-password-of-the-user',
			'conf_password'	=> 'the-password-of-the-user',
			'user_lang'	=> 'en',
			'enabled'	=> '1',
		]);

		$settings = $this->database->load_single(
			'SELECT s.sticky_rails, s.sticky_toc_neighbours, s.color_scheme ' .
			'FROM ' . $this->database->table_prefix . 'user_setting s ' .
			'JOIN ' . $this->database->table_prefix . 'user u ON (u.user_id = s.user_id) ' .
			'WHERE u.user_name = ' . $this->database->q('NewUser')
		);

		self::assertNotNull($settings, 'The user has not been created.');
		self::assertSame(1, (int) $settings['sticky_rails'], 'The rails of the new user are not the rails of the wiki.');
		self::assertSame(9, (int) $settings['sticky_toc_neighbours'], 'The neighbours of the table of contents of the new user are not the ones of the wiki.');
		self::assertSame(1, (int) $settings['color_scheme'], 'The color scheme of the new user is not the scheme of the wiki.');
	}

	/*
	 * The password of a user
	 */

	public function test_form_of_new_password_is_shown(): void
	{
		$output = $this->post('user_users', ['user_id' => '2', 'reset_password' => '1']);

		self::assertStringContainsString('Change password', $output);
		self::assertStringContainsString('name="reset_password"', $output);
	}

	public function test_password_of_a_user_is_changed(): void
	{
		$before = $this->user_named('TestUser');

		$this->post('user_users', [
			'_action'		=> 'reset_password',
			'user_id'	=> '2',
			'password'	=> 'the-new-password-of-the-user',
			'conf_password'	=> 'the-new-password-of-the-user',
		]);

		$after = $this->user_named('TestUser');

		self::assertNotSame($before['password'], $after['password']);
		self::assertNotSame('', $after['password']);
	}

	public function test_password_of_a_user_is_not_changed_when_passwords_differ(): void
	{
		$before = $this->user_named('TestUser');

		$output = $this->post('user_users', [
			'_action'		=> 'reset_password',
			'user_id'	=> '2',
			'password'	=> 'the-new-password-of-the-user',
			'conf_password'	=> 'another-password',
		]);

		$after = $this->user_named('TestUser');

		self::assertStringContainsString('Passwords didn\'t match', $output);
		self::assertSame($before['password'], $after['password']);
	}

	/*
	 * The removal of a user
	 */

	public function test_form_of_removal_of_a_user_is_shown(): void
	{
		$output = $this->post('user_users', ['user_id' => '2', 'remove' => '1']);

		self::assertStringContainsString('Are you sure you want to remove user', $output);
		self::assertStringContainsString('TestUser', $output);
		self::assertStringContainsString('name="delete_user"', $output);
	}

	public function test_a_user_is_removed(): void
	{
		$this->post('user_users', [
			'_action'	=> 'delete_user',
			'user_id'	=> '2',
			'ids'		=> '2',
			'remove'	=> '1',
		]);

		self::assertNull($this->user_named('TestUser'));
	}

	public function test_categories_of_pages_of_user_are_removed(): void
	{
		// The page of the user has the category of the fixture: the
		// categories of the pages of the user belong to the user and go
		// with him.
		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'page ' .
				'(page_id, version_id, owner_id, user_id, tag, title, depth, parent_id, created, modified, ' .
				'body, body_r, body_toc, formatting, edit_note, minor_edit, page_size, license_id, ' .
				'reviewed, reviewed_time, reviewer_id, ip, latest, handler, comment_on_id, comments, files, ' .
				'revisions, hits, theme, page_lang, footer_comments, footer_files, hide_toc, hide_index, ' .
				'tree_level, show_menu_tag, allow_rawhtml, disable_safehtml, typografica, noindex, deleted) ' .
			'VALUES (100, 1, 2, 2, ' . $this->database->q('Users/TestUser') . ', ' .
				$this->database->q('The page of the user') . ', 2, 0, ' .
				$this->database->q('2024-01-01 00:00:00') . ', ' . $this->database->q('2024-01-01 00:00:00') . ', ' .
				$this->database->q('The body of the page of the user') . ', ' .
				$this->database->q('<p>The body of the page of the user.</p>') . ', ' .
				$this->database->q('') . ', ' . $this->database->q('wacko') . ', ' . $this->database->q('') . ', ' .
				'0, 29, 0, 0, 0, 0, ' . $this->database->q('192.0.2.1') . ', 1, ' . $this->database->q('page') . ', ' .
				'0, 0, 0, 1, 0, 0, ' . $this->database->q('default') . ', ' . $this->database->q('en') . ', ' .
				'1, 1, 0, 0, 0, 0, 0, 0, 0, 0)'
		);

		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'category_assignment ' .
				'(category_id, object_id, object_type_id) ' .
			'VALUES (1, 100, 1)'
		);

		$this->post('user_users', [
			'_action'	=> 'delete_user',
			'user_id'	=> '2',
			'ids'		=> '2',
			'remove'	=> '1',
		]);

		$assignments = $this->database->load_all(
			'SELECT * FROM ' . $this->database->table_prefix . 'category_assignment ' .
			'WHERE object_id = 100'
		);

		self::assertSame([], $assignments, 'The categories of the pages of the user are still there.');
	}

	public function test_no_user_is_removed_without_a_selection(): void
	{
		$output = $this->post('user_users', ['_action' => 'delete_user']);

		self::assertStringContainsString('Please select at least one item', $output);
		self::assertNotNull($this->user_named('TestUser'));
	}

	/*
	 * The groups of the wiki
	 */

	public function test_module_lists_groups_of_wiki(): void
	{
		$output = $this->request('user_groups');

		self::assertStringContainsString('Group management', $output);
		self::assertStringContainsString('Admins', $output);
		self::assertStringContainsString('Moderator', $output);
		self::assertStringContainsString('Users', $output);
		self::assertStringContainsString('Reviewer', $output);
	}

	public function test_members_of_a_group_are_shown(): void
	{
		$output = $this->request('user_groups', ['group_id' => '3']);

		self::assertStringContainsString('Members for Group', $output);
		self::assertStringContainsString('TestUser', $output);
		self::assertStringContainsString('SecondUser', $output);
		self::assertStringNotContainsString('>Admin<', $output);
	}

	public function test_a_member_is_added_to_a_group(): void
	{
		$this->post('user_groups', [
			'_action'	=> 'add_group_member',
			'group_id'	=> '3',
			'member_id'	=> '1',
			'add_member'	=> '1',
		]);

		self::assertTrue($this->is_member_of_group(3, 1));
	}

	public function test_a_member_is_removed_from_a_group(): void
	{
		$this->post('user_groups', [
			'_action'	=> 'remove_group_member',
			'group_id'	=> '3',
			'member_id'	=> '2',
			'remove_member'	=> '1',
		]);

		self::assertFalse($this->is_member_of_group(3, 2));
	}

	public function test_group_of_list_is_edited(): void
	{
		// The administrator chooses the group with the radio button of the
		// list of the groups and asks for the form of the group.
		$output = $this->post('user_groups', [
			'_action'		=> 'edit_group',
			'change_id'		=> '3',
			'edit_group'	=> '1',
		]);

		self::assertStringContainsString('Edit Group', $output);
		self::assertStringContainsString('name="group_id" value="3"', $output);
	}

	public function test_a_group_with_an_existing_name_is_not_created(): void
	{
		$output = $this->post('user_groups', [
			'_action'		=> 'add_group',
			'new_group_name'	=> 'Users',
			'description'	=> 'The users of the wiki',
		]);

		self::assertStringContainsString('This group already exists', $output);
		self::assertSame(4, $this->number_of_groups());
	}

	public function test_a_group_is_created(): void
	{
		$this->post('user_groups', [
			'_action'		=> 'add_group',
			'new_group_name'	=> 'NewGroup',
			'description'	=> 'The new group of the wiki',
			'moderator_id'	=> '1',
			'active'	=> '1',
		]);

		$group = $this->database->load_single(
			'SELECT group_id, group_name, description, moderator_id FROM ' .
			$this->database->table_prefix . 'usergroup WHERE group_name = ' .
			$this->database->q('NewGroup') . ' LIMIT 1'
		);

		self::assertNotNull($group, 'The group has not been created.');
		self::assertSame('The new group of the wiki', $group['description']);
		self::assertSame(1, (int) $group['moderator_id']);
	}

	public function test_form_of_removal_of_a_group_is_shown(): void
	{
		$output = $this->post('user_groups', [
			'delete_group'	=> '1',
			'change_id'		=> '3',
		]);

		self::assertStringContainsString('Are you sure you want to remove group', $output);
		self::assertStringContainsString('Users', $output);
		self::assertStringContainsString('name="delete_group"', $output);
	}

	public function test_a_system_group_is_not_removed(): void
	{
		$output = $this->post('user_groups', [
			'delete_group'	=> '1',
			'change_id'		=> '1',
		]);

		self::assertStringContainsString('belongs to the system', $output);
		self::assertSame(4, $this->number_of_groups());
	}

	public function test_a_system_group_survives_deletion(): void
	{
		// The module refuses to delete a group of the system, even when
		// the request asks for it directly.
		$this->post('user_groups', [
			'_action'	=> 'delete_group',
			'group_id'	=> '1',
		]);

		self::assertSame(4, $this->number_of_groups());
	}

	public function test_a_group_is_deleted(): void
	{
		$this->post('user_groups', [
			'_action'	=> 'delete_group',
			'group_id'	=> '3',
		]);

		self::assertSame(3, $this->number_of_groups());
		self::assertFalse($this->is_member_of_group(3, 2));
	}

	public function test_list_of_groups_is_shown_after_deletion(): void
	{
		// The group is gone: the module shows the list of the groups and
		// not the members of the group that has been deleted.
		$output = $this->post('user_groups', [
			'_action'	=> 'delete_group',
			'group_id'	=> '3',
		]);

		self::assertStringContainsString('Group management', $output);
		self::assertStringNotContainsString('Members for Group', $output);
	}

	public function test_members_of_a_missing_group_are_not_shown(): void
	{
		$output = $this->request('user_groups', ['group_id' => '9999']);

		self::assertStringContainsString('Matching groups not found', $output);
		self::assertStringNotContainsString('Members for Group', $output);
	}

	/*
	 * The confirmation of the registrations
	 */

	public function test_module_lists_accounts_that_wait_for_their_confirmation(): void
	{
		$output = $this->request('user_approve');

		self::assertStringContainsString('Approve new users', $output);
		self::assertStringContainsString('PendingUser', $output);

		// The accounts that are already confirmed are not in the list.
		self::assertStringNotContainsString('TestUser', $output);
	}

	public function test_module_lists_confirmed_accounts_when_administrator_asks_for_them(): void
	{
		$output = $this->request('user_approve', ['account_status' => '0']);

		self::assertStringContainsString('TestUser', $output);
		self::assertStringNotContainsString('PendingUser', $output);
	}

	public function test_module_lists_denied_accounts_when_administrator_asks_for_them(): void
	{
		$output = $this->request('user_approve', ['account_status' => '2']);

		self::assertStringContainsString('No users that meet the criteria', $output);
	}

	public function test_number_of_accounts_of_every_state_is_shown(): void
	{
		$output = $this->request('user_approve');

		// The wiki has one account that waits for its confirmation and
		// two confirmed accounts (the administrator is not among them).
		$text = $this->text_of($output);

		self::assertStringContainsString('Pending (1)', $text);
		self::assertStringContainsString('Approved (2)', $text);
		self::assertStringContainsString('Denied (0)', $text);
	}

	public function test_a_pending_account_is_approved(): void
	{
		$output = $this->request('user_approve', [
			'approve'	=> '1',
			'user_id'	=> '6',
		]);

		self::assertStringContainsString('Registration Approved', $output);

		$user = $this->user_named('PendingUser');

		self::assertNotNull($user);
		self::assertSame(0, (int) $user['account_status'], 'The account was not approved.');
		self::assertSame(1, (int) $user['enabled'], 'The account was not enabled.');
	}

	public function test_a_pending_account_is_denied(): void
	{
		$output = $this->request('user_approve', [
			'approve'	=> '2',
			'user_id'	=> '6',
		]);

		self::assertStringContainsString('Registration Denied', $output);

		$user = $this->user_named('PendingUser');

		self::assertNotNull($user);
		self::assertSame(2, (int) $user['account_status'], 'The account was not denied.');
		self::assertSame(0, (int) $user['enabled'], 'The denied account is still enabled.');
	}

	public function test_approved_account_gets_its_page(): void
	{
		$this->request('user_approve', [
			'approve'	=> '1',
			'user_id'	=> '6',
		]);

		$page = $this->database->load_single(
			'SELECT page_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('Users/PendingUser') . ' LIMIT 1'
		);

		self::assertNotNull($page, 'The page of the approved account is missing.');
	}

	public function test_denial_of_an_account_leaves_it_without_its_page(): void
	{
		$this->request('user_approve', [
			'approve'	=> '2',
			'user_id'	=> '6',
		]);

		$page = $this->database->load_single(
			'SELECT page_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('Users/PendingUser') . ' LIMIT 1'
		);

		self::assertNull($page, 'The denied account has a page.');
	}

	public function test_selected_accounts_are_approved(): void
	{
		$output = $this->post('user_approve', [
			'approve'	=> '1',
			'id'		=> ['6'],
		]);

		self::assertStringContainsString('Registration Approved', $output);

		$user = $this->user_named('PendingUser');

		self::assertNotNull($user);
		self::assertSame(0, (int) $user['account_status']);
	}

	public function test_selected_accounts_are_denied(): void
	{
		$output = $this->post('user_approve', [
			'approve'	=> '2',
			'id'		=> ['6'],
		]);

		self::assertStringContainsString('Registration Denied', $output);

		$user = $this->user_named('PendingUser');

		self::assertNotNull($user);
		self::assertSame(2, (int) $user['account_status']);
	}

	public function test_no_account_is_approved_without_a_selection(): void
	{
		$output = $this->post('user_approve', ['approve' => '1']);

		self::assertStringContainsString('Please select at least one user', $output);

		$user = $this->user_named('PendingUser');

		self::assertNotNull($user);
		self::assertSame(1, (int) $user['account_status'], 'The account was approved without a selection.');
	}

	public function test_a_missing_account_is_not_approved(): void
	{
		$output = $this->request('user_approve', [
			'approve'	=> '1',
			'user_id'	=> '9999',
		]);

		// The module must not fall over an account that is not there.
		self::assertStringContainsString('No users that meet the criteria', $output);
	}

	public function test_accounts_are_sorted_by_their_name(): void
	{
		$output = $this->request('user_approve', [
			'account_status'	=> '0',
			'order'				=> 'user_asc',
		]);

		$first = $this->position_of_user($output, 'SecondUser');
		$second = $this->position_of_user($output, 'TestUser');

		self::assertNotFalse($first);
		self::assertNotFalse($second);
		self::assertLessThan($second, $first);
	}

	/*
	 * The helpers of the tests
	 */

	/**
	 * The row of the user with the given name.
	 *
	 * @return array<string, mixed>|null
	 */
	private function user_named(string $name): ?array
	{
		return $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'user WHERE user_name = ' .
			$this->database->q($name) . ' LIMIT 1'
		);
	}

	/**
	 * The number of the groups of the wiki.
	 */
	private function number_of_groups(): int
	{
		$row = $this->database->load_single(
			'SELECT COUNT(group_id) AS n FROM ' . $this->database->table_prefix . 'usergroup'
		);

		return (int) ($row['n'] ?? 0);
	}

	/**
	 * The number of the pages of the list.
	 */
	private function pagination_pages(string $output): int
	{
		preg_match('#<nav class="pagination">(.*?)</nav>#s', $output, $matches);

		preg_match_all('#<strong>(\d+)</strong>|<a [^>]*>(\d+)</a>#', $matches[1] ?? '', $pages);

		return count($pages[0]);
	}

	/**
	 * The number of the links of the pages of the list.
	 */
	private function pagination_links(string $output): int
	{
		preg_match('#<nav class="pagination">(.*?)</nav>#s', $output, $matches);

		return substr_count($matches[1] ?? '', '<a ');
	}

	/**
	 * The text of a screen without the markup of the tags.
	 */
	private function text_of(string $html): string
	{
		$text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5);

		return trim((string) preg_replace('/\s+/', ' ', $text));
	}

	/**
	 * The place of the name of a user in the list.
	 */
	private function position_of_user(string $output, string $name): int|false
	{
		preg_match('#>\s*' . preg_quote($name, '#') . '\s*</a>#', $output, $matches, PREG_OFFSET_CAPTURE);

		return $matches[0][1] ?? false;
	}

	/**
	 * The membership of a user in a group.
	 */
	private function is_member_of_group(int $group, int $user): bool
	{
		$row = $this->database->load_single(
			'SELECT COUNT(user_id) AS n FROM ' . $this->database->table_prefix . 'usergroup_member ' .
			'WHERE group_id = ' . $group . ' AND user_id = ' . $user
		);

		return (int) ($row['n'] ?? 0) > 0;
	}
}
