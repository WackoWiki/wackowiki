<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The colour scheme of the core of the wiki.
 *
 * The wiki holds a colour scheme of its own: the setting of the visitor when
 * the visitor has one, the setting of the wiki otherwise. The modes are the
 * ones of the settings: 0 = automatic, 1 = light, 2 = dark. The theme of the
 * wiki and the panel of the administration read the scheme from the core.
 */
final class CoreColorSchemeTest extends CoreTestCase
{
	/*
	 * The scheme of the visitor
	 */

	public function test_guest_has_scheme_of_wiki(): void
	{
		// The guest has no profile in the session: the scheme of the wiki is
		// the scheme of the guest.
		$this->engine->db->color_scheme = 2;

		self::assertSame('dark', $this->engine->color_scheme());
	}

	public function test_visitor_has_scheme_of_their_profile(): void
	{
		$this->engine->db->color_scheme = 1;

		$this->login_as('TestUser');
		$this->engine->sess->user_profile['color_scheme'] = 2;

		self::assertSame('dark', $this->engine->color_scheme());
	}

	public function test_scheme_of_visitor_is_known(): void
	{
		$this->login_as('TestUser');

		$this->engine->sess->user_profile['color_scheme'] = 0;
		self::assertSame('auto', $this->engine->color_scheme());

		$this->engine->sess->user_profile['color_scheme'] = 1;
		self::assertSame('light', $this->engine->color_scheme());

		$this->engine->sess->user_profile['color_scheme'] = 2;
		self::assertSame('dark', $this->engine->color_scheme());
	}

	public function test_scheme_of_wiki_is_known(): void
	{
		$this->engine->db->color_scheme = 0;
		self::assertSame('auto', $this->engine->color_scheme());

		$this->engine->db->color_scheme = 1;
		self::assertSame('light', $this->engine->color_scheme());

		$this->engine->db->color_scheme = 2;
		self::assertSame('dark', $this->engine->color_scheme());
	}

	public function test_scheme_of_wiki_is_used_when_visitor_has_none(): void
	{
		$this->engine->db->color_scheme = 2;

		// The visitor is logged in, but the row of their settings is gone:
		// the wiki has no scheme for them.
		$this->engine->sess->user_profile = ['user_name' => 'TestUser'];

		self::assertSame('dark', $this->engine->color_scheme());
	}

	public function test_an_unknown_mode_is_automatic_mode(): void
	{
		$this->engine->db->color_scheme = 7;

		self::assertSame('auto', $this->engine->color_scheme());
	}
}
