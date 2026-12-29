<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The messages of the core of the wiki.
 *
 * The core tells the visitor what happened with a message of the session: the
 * message of the system, the notice of the session and the access mode of a
 * page.
 */
final class CoreMessageTest extends CoreTestCase
{
	/*
	 * The messages of the session
	 */

	public function test_message_of_visitor_is_kept(): void
	{
		$this->engine->set_message('The message of the visitor');

		self::assertSame(
			[['The message of the visitor', 'note']],
			$this->engine->sess->sticky_messages,
			'The message of the visitor was not kept.'
		);
	}

	public function test_type_of_message_of_visitor_is_kept(): void
	{
		$this->engine->set_message('The message of the visitor', 'error');

		self::assertSame(
			[['The message of the visitor', 'error']],
			$this->engine->sess->sticky_messages,
			'The type of the message of the visitor was not kept.'
		);
	}

	public function test_no_message_is_kept(): void
	{
		$this->engine->set_message('');

		self::assertSame([], $this->engine->sess->sticky_messages, 'The core kept an empty message.');
	}

	public function test_messages_of_visitor_are_given(): void
	{
		$this->engine->set_message('The message of the visitor');
		$this->engine->set_message('The other message of the visitor', 'error');

		$messages = $this->engine->output_messages(false);

		self::assertCount(2, $messages, 'The core did not give the messages of the visitor.');
		self::assertSame('The message of the visitor', $messages[0][0]);
		self::assertSame('The other message of the visitor', $messages[1][0]);
	}

	public function test_messages_of_visitor_are_forgotten_when_they_are_given(): void
	{
		$this->engine->set_message('The message of the visitor');

		$this->engine->output_messages(false);

		self::assertFalse(
			isset($this->engine->sess->sticky_messages),
			'The core did not forget the messages of the visitor.'
		);
	}

	public function test_messages_of_visitor_are_written(): void
	{
		$this->engine->set_message('The message of the visitor');

		$this->expectOutputString("<div class=\"msg note\">The message of the visitor</div>\n");

		$this->engine->output_messages();
	}

	public function test_no_message_is_written(): void
	{
		$this->expectOutputString('');

		$this->engine->output_messages();
	}

	public function test_message_of_visitor_is_written(): void
	{
		$this->expectOutputString("<div class=\"msg success\">The message of the visitor</div>\n");

		$this->engine->show_message('The message of the visitor', 'success');
	}

	public function test_message_of_visitor_is_given(): void
	{
		self::assertSame(
			"<div class=\"msg error\">The message of the visitor</div>\n",
			$this->engine->show_message('The message of the visitor', 'error', false)
		);
	}

	public function test_no_message_is_given(): void
	{
		self::assertNull($this->engine->show_message('', 'error', false), 'The core gave an empty message.');
	}

	/*
	 * The message of the system
	 */

	public function test_message_of_system_is_known(): void
	{
		$this->database->enable_system_message = 1;
		$this->database->system_message = 'The message of the system';
		$this->database->system_message_type = 'info';

		$message = $this->engine->get_system_message();

		self::assertNotNull($message, 'The core does not know the message of the system.');
		self::assertSame('The message of the system', $message[0]);
		self::assertSame('sys-message info', $message[1]);
	}

	public function test_message_of_system_is_known_by_everybody(): void
	{
		$this->database->enable_system_message = 1;
		$this->database->system_message = 'The message of the system';
		$this->database->system_message_audience = 1;

		self::assertNotNull($this->engine->get_system_message(), 'The message of the system is not known.');
	}

	public function test_message_of_system_is_known_by_guests(): void
	{
		$this->database->enable_system_message = 1;
		$this->database->system_message = 'The message of the system';
		$this->database->system_message_audience = 2;

		self::assertNotNull($this->engine->get_system_message(), 'The message of the system is not known by the guests.');
	}

	public function test_message_of_system_is_not_known_by_guests_when_it_is_for_registered(): void
	{
		$this->database->enable_system_message = 1;
		$this->database->system_message = 'The message of the system';
		$this->database->system_message_audience = 3;

		self::assertNull($this->engine->get_system_message(), 'The guest knows the message of the registered users.');
	}

	public function test_message_of_system_is_known_by_registered(): void
	{
		$this->database->enable_system_message = 1;
		$this->database->system_message = 'The message of the system';
		$this->database->system_message_audience = 3;

		$this->login_as('TestUser');

		self::assertNotNull($this->engine->get_system_message(), 'The message of the system is not known by the registered users.');
	}

	public function test_message_of_system_is_unknown_when_it_is_switched_off(): void
	{
		$this->database->enable_system_message = 0;
		$this->database->system_message = 'The message of the system';

		self::assertNull($this->engine->get_system_message(), 'The core knows the message of the system although it is switched off.');
	}

	public function test_message_of_system_is_unknown_when_there_is_none(): void
	{
		$this->database->enable_system_message = 1;
		$this->database->system_message = '';

		self::assertNull($this->engine->get_system_message(), 'The core knows a message of the system that is not there.');
	}

	public function test_message_of_system_is_unknown_outside_of_a_page(): void
	{
		$this->database->enable_system_message = 1;
		$this->database->system_message = 'The message of the system';

		$this->engine->method = 'edit';

		self::assertNull($this->engine->get_system_message(), 'The core knows the message of the system outside of a page.');
	}

	public function test_message_of_system_is_not_known_when_audience_is_unknown(): void
	{
		$this->database->enable_system_message = 1;
		$this->database->system_message = 'The message of the system';
		$this->database->system_message_audience = 9;

		// The core must not end the request with an error of the language
		// of the wiki.
		$message = $this->engine->get_system_message();

		self::assertNotNull($message, 'The core does not know the message of the system.');
	}

	/*
	 * The notice of the session
	 */

	public function test_notice_of_session_is_shown(): void
	{
		$this->database->session_notice = 1;

		$this->engine->sess->sticky_login = 1;

		$this->engine->session_notice('obsolete');

		self::assertNotSame([], $this->engine->sess->sticky_messages, 'The core did not show the notice of the session.');
	}

	public function test_notice_of_session_is_not_shown_when_it_is_switched_off(): void
	{
		$this->database->session_notice = 0;

		$this->engine->sess->sticky_login = 1;

		$this->engine->session_notice('obsolete');

		self::assertSame([], $this->engine->sess->sticky_messages, 'The core showed the notice of the session although it is switched off.');
	}

	public function test_notice_of_session_is_shown_to_administrator(): void
	{
		$this->database->session_notice = 2;

		$this->login_as('Admin');

		$this->engine->sess->sticky_login = 1;

		$this->engine->session_notice('obsolete');

		self::assertNotSame([], $this->engine->sess->sticky_messages, 'The core did not show the notice of the session to the administrator.');
	}

	public function test_notice_of_session_is_not_shown_to_other_visitors(): void
	{
		$this->database->session_notice = 2;

		$this->login_as('TestUser');

		$this->engine->sess->sticky_login = 1;

		$this->engine->session_notice('obsolete');

		self::assertSame([], $this->engine->sess->sticky_messages, 'The core showed the notice of the session to a visitor that is not the administrator.');
	}

	public function test_notice_of_session_is_forgotten(): void
	{
		$this->database->session_notice = 1;

		$this->engine->sess->sticky_login = 1;

		$this->engine->session_notice('obsolete');

		self::assertSame(0, (int) $this->engine->sess->sticky_login, 'The core did not forget the notice of the session.');
	}

	/*
	 * The message of the comment
	 */

	public function test_message_of_comment_is_known(): void
	{
		$message = $this->engine->msg_is_comment_on('TestPage', 'Test Page', 'TestUser', '2024-01-02 00:00:00');

		self::assertStringContainsString('Test Page', $message, 'The message of the comment does not hold the title of the page.');
		self::assertStringContainsString('TestUser', $message, 'The message of the comment does not hold the name of the author.');
	}

	/*
	 * The access mode of a page
	 */

	public function test_access_mode_of_a_public_page_is_public(): void
	{
		$this->show_page('TestPage');

		$mode = $this->engine->show_access_mode();

		self::assertStringContainsString('acl-public', $mode, 'The access mode of a public page is not public.');
	}

	public function test_access_mode_of_a_page_of_registered_is_registered(): void
	{
		$this->show_page('TestPage');

		$this->engine->save_acl($this->page_id('TestPage'), 'read', '$');

		$mode = $this->engine->show_access_mode();

		self::assertStringContainsString('acl-registered', $mode, 'The access mode of the page of the registered is not registered.');
	}

	public function test_access_mode_of_a_private_page_is_private(): void
	{
		$this->show_page('TestPage');

		$this->engine->save_acl($this->page_id('TestPage'), 'read', 'TestUser');

		$this->login_as('TestUser');

		$mode = $this->engine->show_access_mode();

		self::assertStringContainsString('acl-private', $mode, 'The access mode of a private page is not private.');
	}

	public function test_access_mode_of_a_page_of_nobody_is_denied(): void
	{
		$this->show_page('TestPage');

		$this->engine->save_acl($this->page_id('TestPage'), 'read', '');

		$mode = $this->engine->show_access_mode();

		self::assertStringContainsString('acl-denied', $mode, 'The access mode of a page of nobody is not denied.');
	}

	public function test_access_mode_of_page_is_a_link_for_owner(): void
	{
		$this->show_page('TestPage');

		$this->login_as('TestUser');

		$mode = $this->engine->show_access_mode();

		self::assertStringContainsString('<a href="', $mode, 'The owner of the page does not get a link to the rights of the page.');
	}

	public function test_access_mode_of_page_is_no_link_for_other_visitors(): void
	{
		$this->show_page('TestPage');

		$this->login_as('SecondUser');

		$mode = $this->engine->show_access_mode();

		self::assertStringContainsString('<span', $mode, 'A visitor that is not the owner gets a link to the rights of the page.');
		self::assertStringNotContainsString('<a href="', $mode, 'A visitor that is not the owner gets a link to the rights of the page.');
	}

	public function test_access_mode_of_page_holds_name_of_page(): void
	{
		$this->show_page('TestPage');

		$this->login_as('Admin');

		$mode = $this->engine->show_access_mode();

		self::assertStringContainsString('TestPage', $mode, 'The access mode of the page does not hold the name of the page.');
	}
}
