<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the links.
 *
 * The link of a page is the heart of the wiki: it is the way the visitor
 * walks from one page to another, the way the menu of the wiki is built and
 * the way the pages of the wiki find each other. The core builds the address
 * of a link — it must lead to the page that the link names, and it must not
 * tell the visitor more than the visitor may see.
 */
final class CoreLinkTest extends CoreTestCase
{
	/*
	 * The links to the pages of the wiki
	 */

	public function test_link_to_a_page_that_exists_points_to_page(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('/TestPage');

		self::assertStringContainsString('href="/?page=TestPage"', $link);
	}

	public function test_link_to_a_page_that_does_not_exist_points_to_editor_of_page(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('/WantedPage');

		self::assertStringContainsString('page=WantedPage/_edit', $link);
		self::assertStringContainsString('add=1', $link);
	}

	public function test_link_to_a_page_of_a_cluster_keeps_name_of_cluster(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('/TestPage/SubPage');

		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $link);
	}

	public function test_relative_link_is_resolved_in_cluster_of_page(): void
	{
		$this->show_page('TestPage/SubPage');

		$link = $this->engine->link('SubPage');

		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $link);
	}

	public function test_absolute_link_is_not_resolved_in_cluster_of_page(): void
	{
		$this->show_page('TestPage/SubPage');

		$link = $this->engine->link('/TestPage');

		self::assertStringContainsString('href="/?page=TestPage"', $link);
	}

	public function test_link_to_parent_of_page_leaves_cluster(): void
	{
		$this->show_page('TestPage/SubPage');

		$link = $this->engine->link('../TestPage');

		self::assertStringContainsString('href="/?page=TestPage"', $link);
	}

	public function test_link_with_a_handler_points_to_handler(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('/TestPage/_edit');

		self::assertStringContainsString('href="/?page=TestPage/_edit"', $link);
	}

	public function test_anchor_of_link_is_kept(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('/TestPage#Section');

		self::assertStringContainsString('href="/?page=TestPage#Section"', $link);
	}

	public function test_text_of_link_is_escaped(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('/TestPage', '', '<script>alert(1)</script>');

		self::assertStringNotContainsString('<script>', $link);
		self::assertStringContainsString('lt;script', $link);
	}

	public function test_title_of_link_is_escaped(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('/TestPage', '', 'Test Page', '"><script>alert(1)</script>');

		self::assertStringNotContainsString('<script>', $link);
	}

	/*
	 * The links to the things that are not pages
	 */

	public function test_external_link_is_an_external_link(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('https://example.org/page');

		self::assertStringContainsString('href="https://example.org/page"', $link);
		self::assertStringContainsString('class="external-link"', $link);
	}

	public function test_link_to_address_of_an_email_is_a_mail_link(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('info@example.org');

		self::assertStringContainsString('href="mailto:info@example.org"', $link);
	}

	public function test_link_to_profile_of_a_user_points_to_profile(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('user:TestUser');

		self::assertStringContainsString('page=Users', $link);
		self::assertStringContainsString('profile=TestUser', $link);
	}

	public function test_link_to_group_of_a_group_points_to_group(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('group:Users');

		self::assertStringContainsString('page=Groups', $link);
		self::assertStringContainsString('profile=Users', $link);
	}

	public function test_link_to_a_user_without_a_name_does_not_warn(): void
	{
		// The name of the user of the link is empty: the core must not read
		// a name that is not there.
		$this->show_page('TestPage');

		$link = $this->engine->link('user:');

		self::assertStringContainsString('profile=', $link);
	}

	public function test_link_to_a_group_without_a_name_does_not_warn(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('group:');

		self::assertStringContainsString('profile=', $link);
	}

	public function test_link_to_another_wiki_points_to_that_wiki(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('wikipedia:Wiki');

		self::assertStringContainsString('href="https://en.wikipedia.org/wiki/Wiki"', $link);
	}

	public function test_link_to_an_anchor_of_page_stays_in_page(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('#Section');

		self::assertStringContainsString('href="#Section"', $link);
	}

	/*
	 * The links and the rights of the visitor
	 */

	public function test_link_to_a_page_that_visitor_may_not_read_is_marked(): void
	{
		// The page may be read by the user TestUser only.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'acl SET ' .
			'list = ' . $this->database->q('TestUser') . ' ' .
			'WHERE page_id = ' . $this->page_id('TestPage') . ' ' .
			'AND privilege = ' . $this->database->q('read')
		);

		$this->show_page('HomePage');

		$link = $this->engine->link('/TestPage');

		self::assertStringContainsString('class="acl-denied"', $link);
	}

	public function test_link_to_a_page_that_visitor_may_read_is_not_marked(): void
	{
		$this->show_page('HomePage');

		$link = $this->engine->link('/TestPage');

		self::assertStringNotContainsString('acl-denied', $link);
	}

	/*
	 * The links outside of a page of the request
	 */

	public function test_link_to_a_file_outside_of_a_page_of_request_does_not_warn(): void
	{
		// The core must not read the page of the request when there is none:
		// the menu of the wiki and the actions build their links outside of
		// a page of the request.
		$this->engine->page = [];
		$this->engine->tag = '';
		$this->engine->context = [];
		$this->engine->current_context = 0;

		$link = $this->engine->link('file:photo.png');

		self::assertStringContainsString('missingpage', $link);
	}

	public function test_link_to_a_file_of_another_page_outside_of_a_page_of_request_does_not_warn(): void
	{
		// The file belongs to the page "TestPage": the core must not read
		// the page of the request to know whether the visitor may see it.
		$this->engine->page = [];
		$this->engine->tag = '';
		$this->engine->context = [];
		$this->engine->current_context = 0;

		$link = $this->engine->link('file:/TestPage/photo.png');

		self::assertStringContainsString('file_id=1', $link);
	}

	public function test_link_to_a_relative_page_outside_of_a_context_does_not_warn(): void
	{
		$this->engine->page = [];
		$this->engine->tag = '';
		$this->engine->context = [];
		$this->engine->current_context = 0;

		$link = $this->engine->link('SubPage');

		self::assertStringContainsString('page=SubPage/_edit', $link);
	}

	public function test_link_to_page_of_request_outside_of_a_context_does_not_warn(): void
	{
		// The core may work outside of a page of the request: there is no
		// context of the page then.
		$this->engine->page = [];
		$this->engine->tag = '';
		$this->engine->context = [];
		$this->engine->current_context = 0;

		$link = $this->engine->link('!');

		self::assertStringContainsString('missingpage', $link);
	}

	public function test_link_to_a_child_of_page_outside_of_a_context_does_not_warn(): void
	{
		$this->engine->page = [];
		$this->engine->tag = '';
		$this->engine->context = [];
		$this->engine->current_context = 0;

		$link = $this->engine->link('!/SubPage');

		self::assertStringContainsString('page=SubPage/_edit', $link);
	}

	public function test_link_to_a_global_file_in_admin_panel_without_a_context_does_not_warn(): void
	{
		// The panel of the administration has no page of the request: the
		// core must not read a context of the page that is not there.
		$this->database->ap_mode = 1;
		$this->engine->module = 'admin.php';
		$this->engine->page = [];
		$this->engine->tag = '';
		$this->engine->context = [];
		$this->engine->current_context = 0;

		$link = $this->engine->link('file:/photo.png');

		self::assertStringContainsString('missingpage', $link);
	}

	public function test_link_is_not_numbered_when_visitor_does_not_want_numbers(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->link('/TestPage');

		self::assertStringNotContainsString('refnum', $link);
	}

	public function test_link_is_numbered_when_visitor_wants_numbers(): void
	{
		$this->show_page('TestPage');
		$this->engine->numerate_links = [];

		$link = $this->engine->link('/TestPage');

		self::assertStringContainsString('refnum', $link);
	}

	/*
	 * The numbers of the links
	 *
	 * The print view of the wiki numbers the links of the page: the core
	 * gives every link of the body its number (`numerate_link()`), the visitor
	 * can then refer to a link of the page ("see the link 3").
	 */

	public function test_links_are_numbered_in_order_of_body(): void
	{
		$this->show_page('TestPage');
		$this->engine->numerate_links = [];

		$first = $this->engine->link('/TestPage');
		$second = $this->engine->link('/LinkingPage');

		self::assertStringContainsString('[link1]', $first);
		self::assertStringContainsString('[link2]', $second);
	}

	public function test_same_link_has_same_number(): void
	{
		$this->show_page('TestPage');
		$this->engine->numerate_links = [];

		$first = $this->engine->link('/TestPage');
		$second = $this->engine->link('/TestPage');

		self::assertStringContainsString('[link1]', $first);
		self::assertStringContainsString('[link1]', $second);
		self::assertCount(
			1,
			$this->engine->numerate_links,
			'The core gave the same link two numbers.'
		);
	}

	/*
	 * The helpers of the links
	 */

	public function test_link_of_a_page_is_built_from_its_name(): void
	{
		$this->show_page('TestPage');

		$link = $this->engine->compose_link_to_page('TestPage');

		self::assertStringContainsString('href="/?page=TestPage"', $link);
	}

	public function test_link_of_a_page_is_not_tracked(): void
	{
		$this->show_page('TestPage');

		$this->engine->start_link_tracking();
		$this->engine->compose_link_to_page('TestPage');

		self::assertSame(
			[],
			$this->engine->linktable ?? [],
			'The core tracks the links of the menu of the wiki.'
		);
	}

	public function test_marker_of_a_link_keeps_name_of_page(): void
	{
		$this->show_page('TestPage');

		$marker = $this->engine->pre_link('/TestPage', 'Test Page');

		self::assertStringContainsString('/TestPage', $marker);
		self::assertStringContainsString('Test Page', $marker);
	}
}
