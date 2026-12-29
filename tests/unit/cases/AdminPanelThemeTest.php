<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__) . '/support/AdminPanelProcess.php';

/**
 * The colour scheme of the panel of the administration.
 *
 * The panel of the administration has the colour scheme of the visitor: the
 * setting of the visitor when the visitor has one, the setting of the wiki
 * otherwise. The panel declares the scheme in the attribute of the element
 * of the document, the stylesheet of the panel reads it.
 */
final class AdminPanelThemeTest extends UnitTestCase
{
	public function test_panel_has_scheme_of_wiki(): void
	{
		// The administrator has no scheme of their own: the scheme of the
		// wiki is the scheme of the panel.
		self::assertSame('auto', AdminPanelProcess::scheme_of(0, null));
		self::assertSame('light', AdminPanelProcess::scheme_of(1, null));
		self::assertSame('dark', AdminPanelProcess::scheme_of(2, null));
	}

	public function test_panel_has_scheme_of_administrator(): void
	{
		// The administrator has chosen the dark scheme, the wiki has chosen
		// the light one: the panel follows the administrator.
		self::assertSame('dark', AdminPanelProcess::scheme_of(1, 2));
		self::assertSame('light', AdminPanelProcess::scheme_of(2, 1));
		self::assertSame('auto', AdminPanelProcess::scheme_of(2, 0));
	}

	public function test_panel_declares_scheme_in_every_answer(): void
	{
		$answer = AdminPanelProcess::run(2, null);

		self::assertSame(0, $answer['code'], 'The panel of the administration failed: ' . $answer['stderr']);

		// Every answer of the panel declares the scheme: the page of the
		// authorization, the page of the password of the recovery and the
		// panel itself.
		$count = preg_match_all('/<html[^>]*\sdata-theme="dark"/', $answer['stdout']);

		self::assertGreaterThan(0, $count, 'The panel of the administration declares no colour scheme.');
	}
}
