<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the actions of the account of the visitor.
 *
 * The group holds the actions that a visitor uses to get an account, to
 * enter the wiki, to change the password, to change the settings and to
 * leave a page for another one.
 */
final class ActionAccountTest extends ActionTestCase
{
	public function test_registration_form_is_shown_to_visitor(): void
	{
		$output = $this->request('registration');

		self::assertStringContainsString('<form action="/?page=TestPage" method="post" name="register">', $output);
		self::assertStringContainsString('name="user_name"', $output);
		self::assertStringContainsString('name="password"', $output);
		self::assertStringContainsString('name="conf_password"', $output);
		self::assertStringContainsString('name="email"', $output);
	}

	public function test_registration_is_closed_for_visitor(): void
	{
		$this->database->allow_registration = 0;

		$output = $this->request('registration');

		self::assertStringContainsString('Registration is not available here.', $output);
		self::assertStringNotContainsString('name="register"', $output);
	}

	public function test_registration_form_shows_name_of_every_language(): void
	{
		// The catalogue of the language of the visitor knows every language
		// of the wiki: the name of the language is the name of the visitor.
		$this->database->multilanguage = 1;
		$this->http->languages = ['en' => 'en', 'bn' => 'bn'];
		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'en';

		$output = $this->request('registration');

		self::assertStringContainsString('>Bengalisch (bn)</option>', $output);
	}

	public function test_registration_creates_user(): void
	{
		$output = $this->post('registration', [
			'_action'		=> 'register',
			'user_name'		=> 'NewUser',
			'email'			=> 'new@example.test',
			'password'		=> 'a-long-password',
			'conf_password'	=> 'a-long-password',
		]);

		$user = $this->database->load_single(
			'SELECT user_name, email FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_name = ' . $this->database->q('NewUser')
		);

		self::assertNotNull($user, 'The registration did not create the user.');
		self::assertSame('new@example.test', $user['email']);
	}

	public function test_registration_gives_new_user_settings_of_panels_of_wiki(): void
	{
		// the wiki has its own settings of the panels
		$this->engine->db->sticky_rails = 1;
		$this->engine->db->sticky_rail_mode = 2;
		$this->engine->db->sticky_toc_neighbours = 9;
		$this->engine->db->color_scheme = 2;

		$this->post('registration', [
			'_action'		=> 'register',
			'user_name'		=> 'NewUser',
			'email'			=> 'new@example.test',
			'password'		=> 'a-long-password',
			'conf_password'	=> 'a-long-password',
		]);

		$settings = $this->database->load_single(
			'SELECT s.sticky_rails, s.sticky_rail_mode, s.sticky_toc_neighbours, s.color_scheme ' .
			'FROM ' . $this->database->table_prefix . 'user_setting s ' .
			'JOIN ' . $this->database->table_prefix . 'user u ON (u.user_id = s.user_id) ' .
			'WHERE u.user_name = ' . $this->database->q('NewUser')
		);

		self::assertNotNull($settings, 'The registration did not create the settings of the user.');
		self::assertSame(1, (int) $settings['sticky_rails'], 'The rails of the new user are not the rails of the wiki.');
		self::assertSame(2, (int) $settings['sticky_rail_mode'], 'The mode of the rails of the new user is not the mode of the wiki.');
		self::assertSame(9, (int) $settings['sticky_toc_neighbours'], 'The neighbours of the table of contents of the new user are not the ones of the wiki.');
		self::assertSame(2, (int) $settings['color_scheme'], 'The color scheme of the new user is not the scheme of the wiki.');
	}

	public function test_registration_refuses_short_password(): void
	{
		$output = $this->post('registration', [
			'_action'		=> 'register',
			'user_name'		=> 'NewUser',
			'email'			=> 'new@example.test',
			'password'		=> 'short',
			'conf_password'	=> 'short',
		]);

		$user = $this->database->load_single(
			'SELECT user_name FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_name = ' . $this->database->q('NewUser')
		);

		self::assertNull($user, 'The registration created the user with a short password.');

		$messages = implode(' ', array_column($this->messages(), 0));

		self::assertStringContainsString('password', strtolower($messages));
	}

	public function test_login_form_is_shown_to_visitor(): void
	{
		$output = $this->request('login');

		self::assertStringContainsString('<form action="/?page=TestPage" method="post" name="login">', $output);
		self::assertStringContainsString('name="user_name"', $output);
		self::assertStringContainsString('name="password"', $output);
	}

	public function test_login_of_visitor_shows_welcome(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('login');

		self::assertStringContainsString('Hello,', $output);
		self::assertStringContainsString('TestUser', $output);
		self::assertStringContainsString('action=logout', $output);
	}

	public function test_login_refuses_wrong_password(): void
	{
		$output = $this->post('login', [
			'_action'		=> 'login',
			'user_name'		=> 'TestUser',
			'password'		=> 'the wrong password',
		]);

		self::assertSame('', $output);
		self::assertCount(1, $this->redirect_urls());
		self::assertStringContainsString('page=Login', $this->redirect_urls()[0]);

		$messages = implode(' ', array_column($this->messages(), 0));

		self::assertStringContainsString('The username or password you have entered is invalid.', $messages);
	}

	public function test_form_of_lost_password_is_shown(): void
	{
		$output = $this->request('changepassword');

		self::assertStringContainsString('name="forgot_password"', $output);
		self::assertStringContainsString('name="user_name"', $output);
		self::assertStringContainsString('name="email"', $output);
	}

	public function test_settings_of_user_are_shown(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('usersettings');

		self::assertStringContainsString('name="user_settings_general"', $output);
		self::assertStringContainsString('value="Test&#x20;User"', $output);
		self::assertStringContainsString('value="tester&#x40;example.test"', $output);
	}

	public function test_settings_of_visitor_ask_for_login(): void
	{
		$output = $this->request('usersettings');

		self::assertSame('', $output);
		self::assertCount(1, $this->redirect_urls());
		self::assertStringContainsString('page=Login', $this->redirect_urls()[0]);
	}

	public function test_settings_of_visitor_are_stored_without_language_of_form(): void
	{
		$this->login_as('TestUser');

		// The tab of the notifications does not carry the language of the
		// visitor: the message of the wiki is shown in the language of the
		// visitor.
		$output = $this->post('usersettings', [
			'_action'			=> 'user_settings_notifications',
			'send_watchmail'	=> '1',
			'allow_intercom'	=> '0',
			'notify_minor_edit'	=> '0',
			'notify_page'		=> '0',
			'notify_comment'	=> '0',
			'allow_massemail'	=> '0',
		]);

		$messages = implode(' ', array_column($this->messages(), 0));

		self::assertStringContainsString('User settings saved.', $messages);
	}

	public function test_settings_of_navigation_are_stored(): void
	{
		$this->login_as('TestUser');

		// The form of the navigation sends the fields that are checked only:
		// a field that is not sent is a field that is switched off.
		$this->post('usersettings', [
			'_action'				=> 'user_settings_navigation',
			'sticky_rails'			=> '1',
			'sticky_rail_mode'		=> 'inside',
			'sticky_tree'			=> '1',
			'sticky_toc_neighbours'	=> '7',
			'sticky_tree_children'	=> '1',
			'sticky_tree_ancestors'	=> '1',
		]);

		$user = $this->engine->load_user('', $this->engine->get_user_id());

		self::assertNotNull($user, 'The user of the fixture is gone.');
		self::assertSame(1, (int) $user['sticky_rails'], 'The rails of the visitor are not stored.');
		self::assertSame(2, (int) $user['sticky_rail_mode'], 'The mode of the rails of the visitor is not stored.');
		self::assertSame(1, (int) $user['sticky_tree'], 'The tree of the visitor is not stored.');
		self::assertSame(7, (int) $user['sticky_toc_neighbours'], 'The neighbours of the table of contents are not stored.');
		self::assertSame(1, (int) $user['sticky_tree_children'], 'The children of the tree of the visitor are not stored.');
		self::assertSame(1, (int) $user['sticky_tree_ancestors'], 'The ancestors of the tree of the visitor are not stored.');
		self::assertSame(0, (int) $user['sticky_toc'], 'The table of contents of the visitor is not stored.');
		self::assertSame(0, (int) $user['sticky_tree_parent'], 'The parent of the tree of the visitor is not stored.');
	}

	public function test_form_of_navigation_shows_settings_of_wiki_when_visitor_has_none(): void
	{
		// the wiki changes the settings of the panels
		$this->engine->db->sticky_toc_neighbours = 9;

		$this->login_as('TestUser');

		// the visitor has no row of their own settings
		$this->database->sql_query(
			'DELETE FROM ' . $this->database->table_prefix . 'user_setting ' .
			'WHERE user_id = ' . (int) $this->engine->sess->user_profile['user_id']
		);

		$output = $this->request('usersettings', ['o' => 'navigation']);

		self::assertMatchesRegularExpression('/name="sticky_toc_neighbours"[^>]*value="9"/s', $output);
	}

	public function test_form_of_navigation_shows_settings_of_visitor(): void
	{
		// the wiki has its own settings
		$this->engine->db->sticky_toc_neighbours = 9;

		$this->login_as('TestUser');

		// the visitor has their own settings
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user_setting ' .
			'SET sticky_toc_neighbours = 7 ' .
			'WHERE user_id = ' . (int) $this->engine->sess->user_profile['user_id']
		);

		$output = $this->request('usersettings', ['o' => 'navigation']);

		self::assertMatchesRegularExpression('/name="sticky_toc_neighbours"[^>]*value="7"/s', $output);
	}

	public function test_redirect_sends_visitor_to_page(): void
	{
		$output = $this->request('redirect', ['to' => 'LinkingPage']);

		self::assertSame('', $output);
		self::assertCount(1, $this->redirect_urls());
		self::assertStringContainsString('page=LinkingPage', $this->redirect_urls()[0]);
	}

	public function test_redirect_to_a_missing_page_says_so(): void
	{
		$output = $this->request('redirect', ['to' => 'NoSuchPage']);

		self::assertStringContainsString('Cannot redirect because of wrong redirect parameter', $output);
		self::assertCount(0, $this->redirect_urls());
	}

	public function test_random_page_chooses_a_page_of_cluster(): void
	{
		$output = $this->request('randompage', ['page' => 'TestPage', 'test' => 1]);

		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output);
	}

	public function test_random_page_sends_visitor_to_page(): void
	{
		$output = $this->request('randompage', ['page' => 'TestPage']);

		self::assertSame('', $output);
		self::assertCount(1, $this->redirect_urls());
		self::assertStringContainsString('page=TestPage/SubPage', $this->redirect_urls()[0]);
	}

	public function test_random_phrase_shows_a_line_of_page(): void
	{
		$output = $this->request('randomphrase');

		self::assertStringContainsString('The body of the page Test Page.', $output);
	}

	public function test_random_phrase_of_a_missing_page_says_so(): void
	{
		$output = $this->request('randomphrase', ['page' => 'NoSuchPage']);

		self::assertStringContainsString('NoSuchPage', $output);
	}
}
