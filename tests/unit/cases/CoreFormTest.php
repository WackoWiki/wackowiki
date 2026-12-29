<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The forms of the core of the wiki.
 *
 * The forms of the wiki carry the token of the form: a request without the
 * token is not processed. The core builds the forms, the pagination of the
 * lists and the fields that the visitor fills in.
 */
final class CoreFormTest extends CoreTestCase
{
	public function test_form_of_wiki_is_opened(): void
	{
		$html = $this->engine->form_open('edit_page', ['tag' => 'TestPage']);

		self::assertStringContainsString('<form ', $html);
		self::assertStringContainsString('method="post"', $html);
		self::assertStringContainsString('name="edit_page"', $html);
	}

	public function test_form_of_wiki_carries_token_of_form(): void
	{
		$html = $this->engine->form_open('edit_page', ['tag' => 'TestPage']);

		self::assertStringContainsString('<input type="hidden" name="_nonce" value="', $html);
		self::assertStringContainsString('<input type="hidden" name="_action" value="edit_page">', $html);
	}

	public function test_form_of_wiki_is_closed(): void
	{
		self::assertSame("</form>\n", $this->engine->form_close());
	}

	public function test_fields_that_hide_autocomplete_of_browser_are_written(): void
	{
		$html = $this->engine->form_autocomplete_off();

		self::assertStringContainsString('<input type="text" class="verify">', $html);
		self::assertStringContainsString('<input type="password" class="verify">', $html);
	}

	public function test_pagination_of_a_list_is_written(): void
	{
		$pagination = $this->engine->pagination(100, 10);

		self::assertSame(10, $pagination['perpage']);
		self::assertSame(0, $pagination['offset']);
		self::assertStringContainsString('<strong>1</strong>', $pagination['text']);
	}

	public function test_pagination_of_second_page_of_a_list_is_written(): void
	{
		$_GET['p'] = 2;

		$pagination = $this->engine->pagination(100, 10);

		unset($_GET['p']);

		self::assertSame(10, $pagination['offset']);
		self::assertStringContainsString('<strong>2</strong>', $pagination['text']);
	}

	public function test_pagination_of_a_short_list_is_empty(): void
	{
		$pagination = $this->engine->pagination(5, 10);

		self::assertFalse($pagination['text'], 'The pagination of a short list is not empty.');
	}

	public function test_pagination_of_wiki_is_written(): void
	{
		$pagination = $this->engine->pagination(100, 10);

		$this->expectOutputRegex('/<nav class="pagination">/');

		$this->engine->print_pagination($pagination);
	}

	public function test_pagination_of_no_list_is_not_written(): void
	{
		$this->expectOutputString('');

		$this->engine->print_pagination(['text' => false]);
	}

	public function test_captcha_of_wiki_is_not_shown_to_a_registered_visitor(): void
	{
		$this->database->enable_captcha = 1;

		$this->login_as('TestUser');

		self::assertSame('', $this->engine->show_captcha(), 'The wiki asked a registered visitor for a captcha.');
	}

	public function test_captcha_of_wiki_is_shown_to_a_visitor(): void
	{
		$this->database->enable_captcha = 1;

		if (!extension_loaded('gd')) {
			self::markTestSkipped('The wiki needs the library of the images for the captcha.');
		}

		$html = $this->engine->show_captcha();

		self::assertStringContainsString('<input type="text" id="captcha" name="captcha"', $html);
	}

	public function test_solution_of_captcha_is_accepted(): void
	{
		if (!extension_loaded('gd')) {
			self::markTestSkipped('The wiki needs the library of the images for the captcha.');
		}

		// The wiki shows the captcha to the visitor: the solution of the
		// visitor is the word of the picture.
		$this->engine->sess->freecap_shown = 1;
		$this->engine->sess->hash_algo = 'sha1';
		$this->engine->sess->freecap_word_hash = hash('sha1', strtolower('TheWord'));

		$_POST['captcha'] = 'theword';

		$valid = $this->engine->validate_captcha();

		unset($_POST['captcha']);

		self::assertTrue($valid, 'The wiki did not accept the solution of the captcha.');
	}

	public function test_wrong_solution_of_captcha_is_rejected(): void
	{
		if (!extension_loaded('gd')) {
			self::markTestSkipped('The wiki needs the library of the images for the captcha.');
		}

		$this->engine->sess->freecap_shown = 1;
		$this->engine->sess->hash_algo = 'sha1';
		$this->engine->sess->freecap_word_hash = hash('sha1', strtolower('TheWord'));

		$_POST['captcha'] = 'anotherword';

		$valid = $this->engine->validate_captcha();

		unset($_POST['captcha']);

		self::assertFalse($valid, 'The wiki accepted a wrong solution of the captcha.');
	}

	public function test_captcha_that_was_not_shown_is_not_checked(): void
	{
		// The wiki shows the captcha to the visitor: a visitor that has not
		// seen the captcha has not to solve it.
		self::assertTrue($this->engine->validate_captcha(), 'The wiki asked a visitor that has not seen the captcha to solve it.');
	}

	public function test_select_of_license_of_wiki_is_written(): void
	{
		$html = $this->engine->show_select_license('license', 0);

		self::assertStringContainsString('<select id="license" name="license">', $html);
		self::assertStringContainsString('<option value="">--</option>', $html);
	}

	public function test_select_of_license_of_wiki_has_name_that_caller_asks_for(): void
	{
		// The name of the field is the name that the caller asks for: the
		// form of the file asks for the field "file_license".
		$html = $this->engine->show_select_license('file_license', 0);

		self::assertStringContainsString('<select id="file_license" name="file_license">', $html);
	}

	public function test_select_of_license_of_wiki_is_labelled(): void
	{
		$html = $this->engine->show_select_license('file_license', 0, true);

		self::assertStringContainsString('<label for="file_license">', $html);
	}

	public function test_password_of_visitor_is_checked(): void
	{
		$user = ['user_name' => 'TestUser'];

		$user['password'] = $this->engine->password_hash($user, 'a-long-password');

		self::assertNotSame('', $user['password']);
		self::assertTrue($this->engine->password_verify($user, 'a-long-password'));
		self::assertFalse($this->engine->password_verify($user, 'another-password'));
	}

	public function test_password_of_visitor_is_not_password_of_another_visitor(): void
	{
		$user = ['user_name' => 'TestUser'];

		$user['password'] = $this->engine->password_hash($user, 'a-long-password');

		self::assertFalse(
			$this->engine->password_verify(['user_name' => 'SecondUser', 'password' => $user['password']], 'a-long-password'),
			'The password of a visitor is the password of another visitor.'
		);
		self::assertNotSame($user['password'], $this->engine->password_hash($user, 'a-long-password'), 'The hash of the password is not salted.');
	}

	public function test_complexity_of_password_of_visitor_is_checked(): void
	{
		$this->database->pwd_min_chars = 8;
		$this->database->pwd_unlike_login = 1;
		$this->database->pwd_char_classes = 0;

		self::assertSame('', $this->engine->password_complexity('TestUser', 'a-long-password'), 'The password of the visitor is not good enough.');
	}

	public function test_short_password_of_visitor_is_not_good_enough(): void
	{
		$this->database->pwd_min_chars = 8;
		$this->database->pwd_unlike_login = 1;
		$this->database->pwd_char_classes = 0;

		self::assertNotSame('', $this->engine->password_complexity('TestUser', 'short'), 'The short password of the visitor is good enough.');
	}

	public function test_password_of_visitor_that_is_name_of_visitor_is_not_good_enough(): void
	{
		$this->database->pwd_min_chars = 1;
		$this->database->pwd_unlike_login = 1;
		$this->database->pwd_char_classes = 0;

		self::assertNotSame('', $this->engine->password_complexity('TestUser', 'TestUser'), 'The password of the visitor is good enough.');
	}

	public function test_rules_of_password_of_visitor_are_written(): void
	{
		$this->database->pwd_min_chars = 8;
		$this->database->pwd_unlike_login = 1;
		$this->database->pwd_char_classes = 1;

		$text = $this->engine->show_password_complexity();

		self::assertStringContainsString('8', $text, 'The rules of the password do not hold the number of the characters.');
	}
}
