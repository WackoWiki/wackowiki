<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The end-to-end path of the wiki.
 *
 * The test walks through the wiki as a visitor does: it registers, it logs
 * in, it writes a page, it comments on it, it renames it and it removes it
 * again. Every step pins the state that the step leaves behind.
 */
final class EndToEndTest extends EndToEndTestCase
{
	public function test_visitor_registers_and_logs_in(): void
	{
		// The form of the registration.
		$html = $this->action('registration');

		self::assertStringContainsString('name="register"', $html);

		$fields = $this->form_fields($html, 'register');

		self::assertSame('test-nonce', $fields['_nonce'] ?? '');
		self::assertSame('register', $fields['_action'] ?? '');

		$fields['user_name'] = 'NewUser';
		$fields['email'] = 'new@example.test';
		$fields['password'] = 'a-long-password';
		$fields['conf_password'] = 'a-long-password';

		$this->post_action('registration', $fields);

		// The user is in the wiki.
		$user = $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_name = ' . $this->database->q('NewUser') . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($user, 'The user was not registered.');
		self::assertSame('new@example.test', $user['email']);
		self::assertSame(1, (int) $user['enabled']);

		// The page of the user is in the wiki too.
		self::assertNotNull(
			$this->page_row('Users/NewUser'),
			'The page of the new user is not there.'
		);

		// The form of the login.
		$html = $this->action('login');

		self::assertStringContainsString('name="login"', $html);

		$fields = $this->form_fields($html, 'login');

		self::assertSame('test-nonce', $fields['_nonce'] ?? '');
		self::assertSame('login', $fields['_action'] ?? '');

		$fields['user_name'] = 'NewUser';
		$fields['password'] = 'a-long-password';

		$this->post_action('login', $fields);

		// The visitor is logged in.
		self::assertNotNull($this->engine->get_user(), 'The user is not logged in.');
		self::assertSame('NewUser', $this->engine->get_user()['user_name']);
	}

	public function test_visitor_writes_a_page(): void
	{
		$this->register_and_login();

		// The editor of a page that does not exist yet.
		$html = $this->visit('NewPage', 'edit');

		self::assertStringContainsString('name="edit_page"', $html);

		$fields = $this->form_fields($html, 'edit_page');

		self::assertSame('test-nonce', $fields['_nonce'] ?? '');
		self::assertSame('edit_page', $fields['_action'] ?? '');

		$fields['title'] = 'The New Page';
		$fields['body'] = 'The body of the new page.';
		$fields['save'] = '1';
		$fields['edit_note'] = 'The first version of the page.';

		$this->submit('NewPage', 'edit', $fields);

		// The page is in the wiki.
		$page = $this->page_row('NewPage');

		self::assertNotNull($page, 'The page was not written.');
		self::assertSame('The body of the new page.', $page['body']);
		self::assertSame('The New Page', $page['title']);
		self::assertSame('NewUser', $page['user_name']);
		self::assertSame('NewUser', $page['owner_name']);

		// The page has no version in the table of the revisions: the current
		// version of a page lives in the row of the page, the table holds the
		// versions that are not the current one any more.
		self::assertSame(0, (int) $page['revisions']);

		$revision = $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'revision ' .
			'WHERE page_id = ' . (int) $page['page_id'] . ' ' .
			'LIMIT 1'
		);

		self::assertNull($revision, 'The page has a version in the table of the revisions.');

		// The page is in the index of the wiki: the search finds it.
		$html = $this->action('search', ['phrase' => 'body of the new page']);

		self::assertStringContainsString('Search results for', $html);
		self::assertStringContainsString('href="/?page=NewPage"', $html);
	}

	/**
	 * The complete life of a page: it is written, changed, commented on,
	 * searched for, renamed, restored, removed and restored again.
	 */
	public function test_complete_life_of_a_page(): void
	{
		$this->register_and_login();

		// The visitor writes the page.
		$this->write_page();

		$page_id = $this->page_id('NewPage');

		self::assertGreaterThan(0, $page_id, 'The page was not written.');

		// The visitor changes the page: the old version of the page is in the
		// table of the revisions, the current one is in the row of the page.
		$this->change_page();

		$page = $this->page_row('NewPage');

		self::assertSame('The new body of the page.', $page['body']);
		self::assertSame(2, (int) $page['version_id']);
		self::assertSame(1, (int) $page['revisions']);

		$revision = $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'revision ' .
			'WHERE page_id = ' . $page_id . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($revision, 'The old version of the page is not there.');
		self::assertSame('The body of the new page.', $revision['body']);

		// The visitor comments on the page.
		$this->comment_on_page();

		$comment = $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE comment_on_id = ' . $page_id . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($comment, 'The comment was not written.');
		self::assertSame('The text of the new comment.', $comment['body']);
		self::assertSame('The title of the new comment.', $comment['title']);

		// The counter of the comments of the page knows the comment.
		self::assertSame(1, (int) $this->page_row('NewPage')['comments']);

		// The search finds the page and the comment.
		$html = $this->action('search', ['phrase' => 'new comment']);

		self::assertStringContainsString('href="/?page=' . $comment['tag'] . '"', $html);

		// The visitor renames the page: the comment keeps the page that it
		// comments.
		$this->rename_page();

		self::assertNull($this->page_row('NewPage'), 'The page still has its old name.');
		self::assertNotNull($this->page_row('RenamedPage'), 'The page does not have its new name.');
		self::assertSame(
			$page_id,
			(int) $this->page_row('RenamedPage')['page_id'],
			'The rename has made a new page of the old one.'
		);
		self::assertSame(
			$page_id,
			(int) $this->page_row($comment['tag'])['comment_on_id'],
			'The comment does not comment the page any more.'
		);

		// The search finds the page under its new name.
		$html = $this->action('search', ['phrase' => 'new body of the page']);

		self::assertStringContainsString('href="/?page=RenamedPage"', $html, 'The search does not find the renamed page.');
		self::assertStringNotContainsString('href="/?page=NewPage"', $html, 'The search finds the page under its old name.');

		// The feed of the changes knows the new name of the page: the old
		// name leads to a page that does not exist any more.
		$feed = (string) file_get_contents(XML_DIR . '/changes_mywikisite.xml');

		self::assertStringContainsString('<title>RenamedPage</title>', $feed, 'The feed does not know the new name of the page.');
		self::assertStringNotContainsString('<title>NewPage</title>', $feed, 'The feed knows the old name of the page.');

		// The administrator removes the old version of the page and restores
		// it: the version is in the list of the deleted versions in between.
		$revision_id = (int) $revision['revision_id'];

		$this->remove_version($revision_id);

		self::assertSame(
			1,
			(int) $this->database->load_single(
				'SELECT deleted FROM ' . $this->database->table_prefix . 'revision ' .
				'WHERE revision_id = ' . $revision_id . ' ' .
				'LIMIT 1'
			)['deleted'],
			'The version of the page is not marked as deleted.'
		);

		$this->restore_version($revision_id);

		self::assertSame(
			0,
			(int) $this->database->load_single(
				'SELECT deleted FROM ' . $this->database->table_prefix . 'revision ' .
				'WHERE revision_id = ' . $revision_id . ' ' .
				'LIMIT 1'
			)['deleted'],
			'The version of the page is still marked as deleted.'
		);

		// The visitor removes the page: the page is gone, the version of the
		// page is in the table of the revisions.
		$this->remove_page('RenamedPage');

		self::assertSame(
			1,
			(int) $this->page_row('RenamedPage')['deleted'],
			'The page is not marked as deleted.'
		);

		// The search does not find the page any more: it is gone.
		$html = $this->action('search', ['phrase' => 'new body of the page']);

		self::assertStringNotContainsString('href="/?page=RenamedPage"', $html, 'The search finds the removed page.');

		// The feed of the changes does not hold the page any more: it is
		// gone.
		$feed = (string) file_get_contents(XML_DIR . '/changes_mywikisite.xml');

		self::assertStringNotContainsString('<title>RenamedPage</title>', $feed, 'The feed holds the removed page.');

		// The administrator restores the page.
		$this->login_as('Admin');

		$fields = $this->form_fields($this->visit('RenamedPage', 'show'), 'restore_page');

		self::assertSame('test-nonce', $fields['_nonce'] ?? '');

		$this->submit('RenamedPage', 'restore', $fields);

		self::assertSame(
			0,
			(int) $this->page_row('RenamedPage')['deleted'],
			'The page was not restored.'
		);

		// The page of the wiki shows the body of the page again: the core
		// does not serve the copy that it had cached.
		$html = $this->visit('RenamedPage', 'show');

		self::assertStringContainsString('The new body of the page.', $html);
	}

	/**
	 * The wiki forgets the copy of the page that it has published.
	 */
	public function test_wiki_invalidates_published_cache_of_page(): void
	{
		$this->register_and_login();

		// The wiki publishes the pages through the cache of the web server.
		$this->database->cache = 1;

		$this->write_page();

		self::assertContains(
			'NewPage',
			$this->http->invalidated_pages,
			'The published cache of the new page was not invalidated.'
		);

		// The page is changed: the cache of the page is stale again.
		$before = count($this->http->invalidated_pages);

		$this->change_page();

		self::assertGreaterThan(
			$before,
			count($this->http->invalidated_pages),
			'The published cache of the changed page was not invalidated.'
		);

		self::assertContains(
			'NewPage',
			$this->http->invalidated_pages,
			'The published cache of the changed page was not invalidated.'
		);

		// The page is removed: the cache of the page is stale again.
		$before = count($this->http->invalidated_pages);

		$this->remove_page('NewPage');

		self::assertGreaterThan(
			$before,
			count($this->http->invalidated_pages),
			'The published cache of the removed page was not invalidated.'
		);

		self::assertContains(
			'NewPage',
			$this->http->invalidated_pages,
			'The published cache of the removed page was not invalidated.'
		);
	}

	/**
	 * The wiki writes the feed of the changes.
	 */
	public function test_wiki_writes_feed_of_changes(): void
	{
		$this->register_and_login();

		$file = XML_DIR . '/changes_mywikisite.xml';

		// The feed of the test does not speak about the page of another
		// test: the file of the feed is gone before the test writes it.
		@unlink($file);

		$this->write_page();
		$this->change_page();

		self::assertFileExists($file, 'The wiki did not write the feed of the changes.');

		$feed = (string) file_get_contents($file);

		self::assertStringContainsString('<title>NewPage</title>', $feed, 'The feed does not hold the page.');
	}

	/**
	 * Register a user and log him in.
	 */
	private function register_and_login(): void
	{
		$fields = $this->form_fields($this->action('registration'), 'register');

		$fields['user_name'] = 'NewUser';
		$fields['email'] = 'new@example.test';
		$fields['password'] = 'a-long-password';
		$fields['conf_password'] = 'a-long-password';

		$this->post_action('registration', $fields);

		$fields = $this->form_fields($this->action('login'), 'login');

		$fields['user_name'] = 'NewUser';
		$fields['password'] = 'a-long-password';

		$this->post_action('login', $fields);

		self::assertNotNull($this->engine->get_user(), 'The user is not logged in.');
	}

	/**
	 * Write a page of the wiki.
	 */
	private function write_page(): void
	{
		$fields = $this->form_fields($this->visit('NewPage', 'edit'), 'edit_page');

		$fields['title'] = 'The New Page';
		$fields['body'] = 'The body of the new page.';
		$fields['save'] = '1';
		$fields['edit_note'] = 'The first version of the page.';

		$this->submit('NewPage', 'edit', $fields);
	}

	/**
	 * Change the body of the page.
	 */
	private function change_page(): void
	{
		$fields = $this->form_fields($this->visit('NewPage', 'edit'), 'edit_page');

		$fields['body'] = 'The new body of the page.';
		$fields['save'] = '1';
		$fields['edit_note'] = 'The second version of the page.';

		$this->submit('NewPage', 'edit', $fields);
	}

	/**
	 * Comment on the page.
	 */
	private function comment_on_page(): void
	{
		$fields = $this->form_fields(
			$this->visit('NewPage', 'show', ['show_comments' => 1]),
			'add_comment'
		);

		$fields['title'] = 'The title of the new comment.';
		$fields['body'] = 'The text of the new comment.';

		$this->submit('NewPage', 'addcomment', $fields);
	}

	/**
	 * Rename the page.
	 */
	private function rename_page(): void
	{
		$fields = $this->form_fields($this->visit('NewPage', 'rename'), 'rename_page');

		$fields['new_tag'] = 'RenamedPage';

		$this->submit('NewPage', 'rename', $fields);
	}

	/**
	 * Remove a version of the page.
	 *
	 * @param int $revision_id The id of the version.
	 */
	private function remove_version(int $revision_id): void
	{
		$fields = $this->form_fields(
			$this->visit('RenamedPage', 'remove', ['revision_id' => $revision_id]),
			'remove_revision'
		);

		$fields['revision_id'] = $revision_id;
		$fields['_action'] = 'remove_revision';

		$this->submit('RenamedPage', 'remove', $fields);
	}

	/**
	 * Restore a version of the page.
	 *
	 * @param int $revision_id The id of the version.
	 */
	private function restore_version(int $revision_id): void
	{
		$this->login_as('Admin');

		// The page of the removed version shows the form that restores it.
		$fields = $this->form_fields(
			$this->visit('RenamedPage', 'show', ['revision_id' => $revision_id]),
			'restore_page'
		);

		self::assertSame('test-nonce', $fields['_nonce'] ?? '');
		self::assertSame((string) $revision_id, $fields['revision_id'] ?? '');

		$this->submit('RenamedPage', 'restore', $fields);
	}

	/**
	 * Remove the page.
	 *
	 * @param string $tag The name of the page.
	 */
	private function remove_page(string $tag): void
	{
		$fields = $this->form_fields($this->visit($tag, 'remove'), 'remove_page');

		$fields['_action'] = 'remove_page';

		$this->submit($tag, 'remove', $fields);
	}
}
