<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the actions of the page and of the wiki.
 *
 * The group holds the actions that a page uses to show its own parts: the
 * anchor, the link to the editor, the table of the contents, the tree of
 * the cluster, the index of the pages and the last change of the page.
 */
final class ActionMiscTest extends ActionTestCase
{
	public function test_anchor_makes_a_link_to_itself(): void
	{
		$output = $this->request('anchor', ['href' => 'top', 'text' => 'Top']);

		self::assertStringContainsString('<a id="top" href="#top"', $output);
		self::assertStringContainsString('Top', $output);
	}

	public function test_anchor_without_a_name_says_nothing(): void
	{
		$output = $this->request('anchor');

		self::assertSame('', $output);
	}

	public function test_changes_list_pages_of_wiki(): void
	{
		$output = $this->request('changes');

		self::assertStringContainsString('href="/?page=TestPage"', $output);
		self::assertStringContainsString('href="/?page=LinkingPage"', $output);
		self::assertStringContainsString('profile=TestUser', $output);
	}

	public function test_changes_offer_feed_of_changes(): void
	{
		$output = $this->request('changes');

		self::assertStringContainsString('changes_mywikisite.xml', $output);
	}

	public function test_edit_action_makes_a_link_to_editor(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('edit');

		self::assertStringContainsString('Edit this page.', $output);
		self::assertStringContainsString('TestPage', $output);
	}

	public function test_edit_action_is_silent_for_visitor(): void
	{
		$output = $this->request('edit');

		self::assertSame('', $output);
	}

	public function test_edit_section_makes_a_link_to_editor(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('editsection', ['section' => 2]);

		self::assertStringContainsString('section=2', $output);
		self::assertStringContainsString('Edit section 2', $output);
	}

	public function test_edit_section_is_silent_for_visitor(): void
	{
		$output = $this->request('editsection', ['section' => 2]);

		self::assertSame('', $output);
	}

	public function test_hashid_makes_a_link_to_version(): void
	{
		$output = $this->request('hashid');

		self::assertStringContainsString('Permanent link to this revision of the page', $output);
		self::assertStringContainsString('rel="nofollow"', $output);
	}

	public function test_hashid_can_make_a_link_to_page(): void
	{
		$output = $this->request('hashid', ['version' => 0]);

		self::assertStringContainsString('Permanent link to this page', $output);
	}

	public function test_help_of_an_action_is_shown(): void
	{
		$output = $this->request('help');

		self::assertStringContainsString('No help text available.', $output);
	}

	public function test_hits_of_page_are_shown(): void
	{
		$output = $this->request('hits');

		self::assertSame('7', $output);
	}

	public function test_import_form_is_shown_to_administrator(): void
	{
		$this->login_as('Admin');

		$output = $this->request('import');

		self::assertStringContainsString('name="import_xml"', $output);
		self::assertStringContainsString('name="_to"', $output);
		self::assertStringContainsString('name="_import"', $output);
	}

	public function test_import_form_is_not_shown_to_visitor(): void
	{
		$output = $this->request('import');

		self::assertStringNotContainsString('name="import_xml"', $output);
	}

	public function test_include_shows_page_of_cluster(): void
	{
		$output = $this->request('include', ['page' => 'LinkingPage']);

		self::assertStringContainsString('The body of the page Linking Page.', $output);
		self::assertStringContainsString('href="/?page=LinkingPage"', $output);
	}

	public function test_include_of_a_page_that_was_not_rendered_is_compiled(): void
	{
		// The page was not rendered yet: the action has to compile the
		// body of the page itself.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page ' .
			'SET body_r = ' . $this->database->q('') . ' ' .
			'WHERE tag = ' . $this->database->q('LinkingPage')
		);

		$output = $this->request('include', ['page' => 'LinkingPage']);

		self::assertStringContainsString('The body of the page Linking Page.', $output);
	}

	public function test_include_of_page_itself_is_silent(): void
	{
		$output = $this->request('include', ['page' => 'TestPage']);

		self::assertSame('', $output);
	}

	public function test_list_of_interwiki_links_is_shown(): void
	{
		$output = $this->request('interwikilist');

		self::assertStringContainsString('WikiPedia', $output);
		self::assertStringContainsString('https://en.wikipedia.org/wiki/', $output);
	}

	public function test_last_editor_of_page_is_shown(): void
	{
		$output = $this->request('lastedited');

		self::assertStringContainsString('Last edited by:', $output);
		self::assertStringContainsString('profile=TestUser', $output);
		self::assertStringContainsString('01/02/2024 00:00', $output);
	}

	public function test_license_of_page_is_shown(): void
	{
		$output = $this->request('license', ['license' => 'CC-BY-SA']);

		self::assertStringContainsString('Material is distributed under', $output);
		self::assertStringContainsString('creativecommons.org/licenses/by-sa/4.0/', $output);
	}

	public function test_license_of_wiki_is_shown(): void
	{
		// The wiki has a license for every page: the action must show it
		// when the visitor does not name one.
		$this->database->enable_license = 1;
		$this->database->license = 4;

		$output = $this->request('license');

		self::assertStringContainsString('Material is distributed under', $output);
		self::assertStringContainsString('creativecommons.org/licenses/by-sa/4.0/', $output);
	}

	public function test_license_without_a_license_says_nothing(): void
	{
		$output = $this->request('license');

		self::assertSame('', $output);
	}

	public function test_navigation_shows_way_to_root(): void
	{
		$output = $this->request('navigation');

		self::assertStringContainsString('<nav class="nav-chapter no-print">', $output);
		self::assertStringContainsString('Overview', $output);
	}

	public function test_page_break_is_written(): void
	{
		$output = $this->request('pagebreak');

		self::assertStringContainsString('page-break-after: always;', $output);
	}

	public function test_index_of_pages_is_shown(): void
	{
		$output = $this->request('pageindex');

		self::assertStringContainsString('<ul class="ul-letters">', $output);
		self::assertStringContainsString('letter=T', $output);
		self::assertStringContainsString('href="/?page=TestPage"', $output);
	}

	public function test_paragraphs_prepare_numbering_of_page(): void
	{
		$output = $this->request('paragraphs');

		self::assertSame('', $output);
		self::assertSame('before', $this->engine->post_wacko_action['p'] ?? null);
		self::assertSame(1, $this->engine->post_wacko_maxp);
	}

	public function test_table_of_contents_is_shown(): void
	{
		$output = $this->request('toc');

		self::assertStringContainsString('<ul id="toc">', $output);
		self::assertStringContainsString('First heading', $output);
		self::assertStringContainsString('Second heading', $output);
		self::assertStringContainsString('href="#first-heading"', $output);
	}

	public function test_tree_of_cluster_is_shown(): void
	{
		$output = $this->request('tree');

		self::assertStringContainsString('<ul class="tree">', $output);
		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output);
	}

	public function test_whats_new_shows_changes_of_wiki(): void
	{
		$output = $this->request('whatsnew');

		self::assertStringContainsString('href="/?page=TestPage"', $output);
		self::assertStringContainsString('Changed&#x20;page', $output);
	}

	public function test_whats_new_can_show_comments(): void
	{
		$output = $this->request('whatsnew', ['mode' => 'comments']);

		self::assertStringContainsString('Added&#x20;new&#x20;comment', $output);
	}
}
