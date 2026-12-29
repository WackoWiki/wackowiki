<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the comments and their rights.
 *
 * A comment is a page that knows the page it comments: it lives in the
 * table of the pages, it has the rights of the page it comments and it is
 * counted in the counters of the page and of its author.
 *
 * The rights of access decide who may read, write, comment, create and
 * upload. A mistake here shows a page to somebody who must not see it, so
 * the tests of this file pin the way the core reads, writes and forgets the
 * rights.
 */
final class CoreCommentTest extends CoreTestCase
{
	//
	// The list of the comments
	//

	public function test_comments_of_page_are_loaded(): void
	{
		$comments = $this->engine->load_comments($this->page_id('TestPage'));

		self::assertCount(1, $comments, 'The comment of the page is missing.');
		self::assertSame('Comment1', $comments[0]['tag'], 'The wrong comment was loaded.');
		self::assertSame('The body of the page A comment.', $comments[0]['body'], 'The body of the comment is wrong.');
	}

	public function test_comments_of_a_page_that_does_not_exist_are_not_loaded(): void
	{
		self::assertNull($this->engine->load_comments(0), 'The core loaded comments of a page that does not exist.');
	}

	public function test_comments_are_loaded_without_their_body(): void
	{
		$comments = $this->engine->load_comments($this->page_id('TestPage'), 0, 30, 0, true);

		self::assertCount(1, $comments, 'The comment of the page is missing.');
		self::assertArrayNotHasKey('body', $comments[0], 'The body of the comment was loaded.');
		self::assertArrayHasKey('title', $comments[0], 'The title of the comment is missing.');
	}

	public function test_comments_are_sorted_from_newest_to_oldest(): void
	{
		$this->insert_comment(20, 2, 'CommentOld', '2024-01-01 00:00:00');
		$this->insert_comment(21, 2, 'CommentNew', '2024-02-01 00:00:00');

		$comments = $this->engine->load_comments(2, 0, 30, 1);

		$ids = array_map('intval', array_column($comments, 'page_id'));

		self::assertSame([21, 20, 11], $ids, 'The comments are not sorted from the newest to the oldest.');
	}

	public function test_deleted_comments_are_not_loaded(): void
	{
		$this->insert_comment(20, 2, 'CommentDeleted', '2024-01-01 00:00:00', 1);

		$comments = $this->engine->load_comments(2);

		$ids = array_map('intval', array_column($comments, 'page_id'));

		self::assertSame([11], $ids, 'The core loaded a comment that was removed.');
	}

	public function test_deleted_comments_are_loaded_when_they_are_asked_for(): void
	{
		$this->insert_comment(20, 2, 'CommentDeleted', '2024-01-01 00:00:00', 1);

		$comments = $this->engine->load_comments(2, 0, 30, 0, false, true);

		$ids = array_map('intval', array_column($comments, 'page_id'));

		self::assertSame([11, 20], $ids, 'The core did not load the comment that was removed.');
	}

	public function test_list_of_comments_holds_asked_number_of_them(): void
	{
		$this->insert_comment(20, 2, 'CommentSecond', '2024-01-03 00:00:00');
		$this->insert_comment(21, 2, 'CommentThird', '2024-01-04 00:00:00');

		$comments = $this->engine->load_comments(2, 0, 2);

		self::assertCount(2, $comments, 'The list of the comments does not hold the asked number of them.');
	}

	public function test_list_of_comments_starts_at_asked_place(): void
	{
		$this->insert_comment(20, 2, 'CommentSecond', '2024-01-03 00:00:00');
		$this->insert_comment(21, 2, 'CommentThird', '2024-01-04 00:00:00');

		$comments = $this->engine->load_comments(2, 1, 2);

		$ids = array_map('intval', array_column($comments, 'page_id'));

		self::assertSame([20, 21], $ids, 'The list of the comments does not start at the asked place.');
	}

	//
	// The counters of the comments
	//

	public function test_number_of_comments_of_page_is_counted(): void
	{
		self::assertSame(1, $this->engine->count_comments(2), 'The number of the comments of the page is wrong.');
	}

	public function test_number_of_comments_of_user_is_counted(): void
	{
		// The user 2 has written the two comments of the fixture.
		self::assertSame(2, $this->engine->count_comments(null, 2), 'The number of the comments of the user is wrong.');
	}

	public function test_deleted_comments_are_not_counted(): void
	{
		$this->insert_comment(20, 2, 'CommentDeleted', '2024-01-01 00:00:00', 1);

		self::assertSame(1, $this->engine->count_comments(2), 'The core counted a comment that was removed.');
		self::assertSame(2, $this->engine->count_comments(null, 2), 'The core counted a comment of the user that was removed.');
	}

	public function test_counter_of_comments_of_page_is_updated(): void
	{
		$this->engine->update_comments_count(2, 2);

		$page = $this->page_row('TestPage');

		self::assertSame(1, (int) $page['comments'], 'The counter of the comments of the page is wrong.');
	}

	public function test_date_of_last_comment_is_updated(): void
	{
		$this->engine->update_comments_count(2, 2);

		$page = $this->page_row('TestPage');

		self::assertNotNull($page['commented'], 'The date of the last comment of the page is missing.');
	}

	public function test_counter_of_comments_of_user_is_updated(): void
	{
		$this->engine->update_comments_count(2, 2);

		$user = $this->database->load_single(
			'SELECT total_comments FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertSame(2, (int) ($user['total_comments'] ?? 0), 'The counter of the comments of the user is wrong.');
	}

	public function test_removed_comment_is_not_counted_any_more(): void
	{
		// The comment 11 belongs to the user 2.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user SET total_comments = 2 ' .
			'WHERE user_id = 2'
		);

		// The core knows that the page 11 is a comment of the page 2: the
		// caller does not have to tell it.
		self::assertTrue($this->engine->remove_page(11), 'The comment was not removed.');

		$user = $this->database->load_single(
			'SELECT total_comments FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertSame(
			1,
			(int) ($user['total_comments'] ?? 0),
			'The counter of the comments of the user still holds the comment that was removed.'
		);
	}

	public function test_removed_comments_are_not_counted_any_more(): void
	{
		// The comments 11 and 15 belong to the user 2.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user SET total_comments = 2 ' .
			'WHERE user_id = 2'
		);

		self::assertTrue($this->engine->remove_comments('TestPage', true), 'The comments were not removed.');

		$user = $this->database->load_single(
			'SELECT total_comments FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertSame(
			0,
			(int) ($user['total_comments'] ?? -1),
			'The counter of the comments of the user still holds the comments that were removed.'
		);
	}

	//
	// The life of a comment
	//

	public function test_comment_raises_counter_of_page(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('Comment3', 'The text of the new comment.', 'The title of the new comment.', '', false, 0, 2);

		$page = $this->page_row('TestPage');

		self::assertSame(2, (int) $page['comments'], 'The counter of the comments of the page is wrong.');
	}

	public function test_comment_raises_counter_of_user(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('Comment3', 'The text of the new comment.', 'The title of the new comment.', '', false, 0, 2);

		$user = $this->database->load_single(
			'SELECT total_comments FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = 2 LIMIT 1'
		);

		self::assertSame(3, (int) ($user['total_comments'] ?? 0), 'The counter of the comments of the user is wrong.');
	}

	public function test_comments_of_page_are_removed(): void
	{
		self::assertTrue($this->engine->remove_comments('TestPage'), 'The comments were not removed.');

		self::assertSame([], $this->engine->load_comments(2), 'The comment of the page is still there.');
	}

	public function test_comments_of_cluster_are_removed(): void
	{
		// The comment 15 belongs to the page "TestPage/SubPage".
		self::assertTrue($this->engine->remove_comments('TestPage', true), 'The comments were not removed.');

		self::assertSame([], $this->engine->load_comments(2), 'The comment of the page is still there.');
		self::assertSame([], $this->engine->load_comments(3), 'The comment of the page of the cluster is still there.');
	}

	public function test_counter_of_comments_of_page_is_reset_after_removal(): void
	{
		$this->engine->remove_comments('TestPage', true);

		$page = $this->page_row('TestPage');

		self::assertSame(0, (int) $page['comments'], 'The counter of the comments of the page is wrong.');
	}

	public function test_body_of_comment_is_loaded(): void
	{
		$body = $this->engine->load_comment_body(11);

		self::assertNotNull($body, 'The body of the comment is missing.');
		self::assertSame('The body of the page A comment.', $body['body'], 'The body of the comment is wrong.');
		self::assertSame(0, (int) $body['deleted'], 'The comment is removed.');
		self::assertSame(0, (int) $body['parent_deleted'], 'The page of the comment is removed.');
	}

	public function test_body_of_a_page_that_is_not_a_comment_is_not_loaded(): void
	{
		self::assertNull($this->engine->load_comment_body(2), 'The core loaded the body of a page that is not a comment.');
	}

	public function test_page_of_comment_is_known(): void
	{
		$comment = $this->page_row('Comment1');

		self::assertSame(2, (int) $comment['comment_on_id'], 'The comment does not know its page.');
	}

	public function test_page_of_comment_is_counted_from_oldest_comment(): void
	{
		// The page holds eleven comments: the comment of the fixture is
		// the oldest one, the other ten are newer.
		for ($i = 1; $i <= 10; $i++) {
			$this->insert_comment(20 + $i, 2, 'CommentNew' . $i, sprintf('2024-02-%02d 00:00:00', $i));
		}

		$this->login_as('TestUser');

		self::assertSame(
			1,
			$this->engine->get_comment_page(2, '2024-01-01 00:00:00', 11),
			'The page of the oldest comment is wrong.'
		);
	}

	public function test_page_of_comment_is_counted_from_newest_comment_when_visitor_wants_it(): void
	{
		// The page holds eleven comments: the comment of the fixture is
		// the oldest one, the other ten are newer.
		for ($i = 1; $i <= 10; $i++) {
			$this->insert_comment(20 + $i, 2, 'CommentNew' . $i, sprintf('2024-02-%02d 00:00:00', $i));
		}

		$this->login_as('TestUser');
		$this->engine->set_user_setting('sorting_comments', 1);

		self::assertSame(
			2,
			$this->engine->get_comment_page(2, '2024-01-01 00:00:00', 11),
			'The page of the oldest comment is wrong: the visitor wants to see the newest comments first.'
		);
	}

	public function test_feed_of_comments_holds_comments(): void
	{
		$feed = $this->engine->load_comment_feed();

		$tags = array_column($feed, 'tag');

		self::assertContains('Comment1', $tags, 'The feed of the comments does not hold the comment.');
		self::assertContains('Comment2', $tags, 'The feed of the comments does not hold the comment.');
	}

	public function test_feed_of_comments_holds_page_of_comment(): void
	{
		$feed = $this->engine->load_comment_feed();

		$page_tags = array_column($feed, 'page_tag');

		self::assertContains('TestPage', $page_tags, 'The feed of the comments does not hold the page of the comment.');
	}

	public function test_feed_of_comments_holds_no_removed_comment(): void
	{
		$this->insert_comment(20, 2, 'CommentDeleted', '2024-01-01 00:00:00', 1);

		$feed = $this->engine->load_comment_feed();

		$tags = array_column($feed, 'tag');

		self::assertNotContains('CommentDeleted', $tags, 'The feed of the comments holds a comment that was removed.');
	}

	//
	// The rights of access
	//

	public function test_rights_of_page_are_loaded(): void
	{
		$acl = $this->engine->load_acl(2, 'read');

		self::assertSame('*', $acl['list'], 'The rights of the page are wrong.');
	}

	public function test_rights_of_page_are_rights_of_its_parent(): void
	{
		// The page "TestPage/SubPage" has no rights of its own: it has the
		// rights of its parent "TestPage".
		$this->database->sql_query(
			'DELETE FROM ' . $this->database->table_prefix . 'acl ' .
			'WHERE page_id = 3 ' .
			'AND privilege = ' . $this->database->q('read')
		);

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'acl ' .
			'SET list = ' . $this->database->q('SecondUser') . ' ' .
			'WHERE page_id = 2 ' .
			'AND privilege = ' . $this->database->q('read')
		);

		$acl = $this->engine->load_acl(3, 'read');

		self::assertSame('SecondUser', $acl['list'], 'The page did not get the rights of its parent.');
	}

	public function test_rights_of_page_are_rights_of_wiki_when_page_has_none(): void
	{
		$this->database->sql_query(
			'DELETE FROM ' . $this->database->table_prefix . 'acl ' .
			'WHERE page_id = 2 ' .
			'AND privilege = ' . $this->database->q('upload')
		);

		$acl = $this->engine->load_acl(2, 'upload');

		self::assertSame(
			$this->database->default_upload_acl,
			$acl['list'],
			'The page did not get the rights of the wiki.'
		);
	}

	public function test_rights_of_page_are_not_rights_of_its_parent_when_caller_asks_for_it(): void
	{
		// The right to write a page is not inherited from the parent.
		$this->database->sql_query(
			'DELETE FROM ' . $this->database->table_prefix . 'acl ' .
			'WHERE page_id = 3 ' .
			'AND privilege = ' . $this->database->q('write')
		);

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'acl ' .
			'SET list = ' . $this->database->q('SecondUser') . ' ' .
			'WHERE page_id = 2 ' .
			'AND privilege = ' . $this->database->q('write')
		);

		$acl = $this->engine->load_acl(3, 'write', true, true, false);

		self::assertSame(
			$this->database->default_write_acl,
			$acl['list'],
			'The page got the right to write from its parent.'
		);
	}

	public function test_rights_of_page_that_is_to_be_created_are_rights_of_its_cluster(): void
	{
		// The page of the request must not decide the rights of the page
		// that is to be created.
		$this->engine->page = ['page_id' => $this->page_id('LinkingPage')];

		// Nobody may create a page in the cluster of "LinkingPage".
		$this->engine->save_acl($this->page_id('LinkingPage'), 'create', '');

		// Every registered user may create a page in the cluster of
		// "TestPage".
		$this->engine->save_acl($this->page_id('TestPage'), 'create', '$');

		self::assertTrue(
			$this->engine->has_access('create', 0, 'TestUser', true, 'TestPage/NewPage'),
			'The rights of the page of the request decided the rights of the page that is to be created.'
		);
	}

	public function test_owner_of_page_of_request_may_not_create_every_page(): void
	{
		// The visitor owns the page of the request.
		$this->login_as('TestUser');
		$this->engine->page = ['page_id' => $this->page_id('TestPage')];

		// Only another user may create a page in the cluster of "TestPage".
		$this->engine->save_acl($this->page_id('TestPage'), 'create', 'SecondUser');

		self::assertFalse(
			$this->engine->has_access('create', 0, 'TestUser', true, 'TestPage/NewPage'),
			'The owner of the page of the request may create a page of every cluster.'
		);
	}

	public function test_rights_are_written(): void
	{
		$this->engine->save_acl(2, 'read', 'SecondUser');

		$acl = $this->database->load_single(
			'SELECT list FROM ' . $this->database->table_prefix . 'acl ' .
			'WHERE page_id = 2 ' .
			'AND privilege = ' . $this->database->q('read') . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($acl, 'The rights were not written.');
		self::assertSame('SecondUser', $acl['list'], 'The rights that were written are wrong.');
	}

	public function test_rights_that_are_written_are_not_served_from_cache(): void
	{
		// The core reads the rights of the page and remembers them.
		$before = $this->engine->load_acl(2, 'read');

		self::assertSame('*', $before['list'], 'The rights of the page are wrong.');

		$this->engine->save_acl(2, 'read', 'SecondUser');

		$after = $this->engine->load_acl(2, 'read');

		self::assertSame('SecondUser', $after['list'], 'The core serves the old rights of the page.');
	}

	public function test_rights_that_are_removed_are_not_served_from_cache(): void
	{
		// The core reads the rights of the page and remembers them.
		$this->engine->save_acl(3, 'read', 'SecondUser');

		$before = $this->engine->load_acl(3, 'read');

		self::assertSame('SecondUser', $before['list'], 'The rights of the page are wrong.');

		$this->engine->remove_acls('TestPage/SubPage');

		$after = $this->engine->load_acl(3, 'read');

		self::assertSame(
			$this->database->default_read_acl,
			$after['list'],
			'The core serves the rights of the page that were removed.'
		);
	}

	public function test_rights_of_page_are_not_served_from_cache_when_caller_asks_for_them(): void
	{
		// The core reads the rights of the page and remembers them.
		$before = $this->engine->load_acl(2, 'read');

		self::assertSame('*', $before['list'], 'The rights of the page are wrong.');

		// The table holds other rights than the cache.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'acl ' .
			'SET list = ' . $this->database->q('SecondUser') . ' ' .
			'WHERE page_id = 2 ' .
			'AND privilege = ' . $this->database->q('read')
		);

		$after = $this->engine->load_acl(2, 'read', true, false);

		self::assertSame('SecondUser', $after['list'], 'The core serves the rights of the page from its cache.');
	}

	public function test_rights_with_a_syntax_error_are_not_written(): void
	{
		$this->engine->save_acl(2, 'read', 'TestUser and $');

		$acl = $this->database->load_single(
			'SELECT list FROM ' . $this->database->table_prefix . 'acl ' .
			'WHERE page_id = 2 ' .
			'AND privilege = ' . $this->database->q('read') . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($acl, 'The rights were removed.');
		self::assertSame('*', $acl['list'], 'The rights with the syntax error were written.');
	}

	public function test_rights_of_page_are_removed(): void
	{
		self::assertTrue($this->engine->remove_acls('TestPage'), 'The rights were not removed.');

		self::assertSame([], $this->acls(2), 'The rights of the page are still there.');
	}

	public function test_rights_of_cluster_are_removed(): void
	{
		self::assertTrue($this->engine->remove_acls('TestPage', true), 'The rights were not removed.');

		self::assertSame([], $this->acls(2), 'The rights of the page are still there.');
		self::assertSame([], $this->acls(3), 'The rights of the page of the cluster are still there.');
	}

	public function test_rights_of_page_are_not_removed_without_its_name(): void
	{
		self::assertFalse($this->engine->remove_acls(''), 'The core removed the rights of the wiki.');

		self::assertNotSame([], $this->acls(2), 'The rights of the page are gone.');
	}

	public function test_visitor_has_right_to_read_page(): void
	{
		self::assertTrue($this->engine->has_access('read', 2, 'TestUser'), 'The visitor may not read the page.');
	}

	public function test_visitor_has_no_right_to_read_page(): void
	{
		// The page of the fixture belongs to the other user: the visitor is
		// not the owner of the page, the rights of the page decide.
		$this->engine->save_acl(12, 'read', 'SecondUser');

		self::assertFalse($this->engine->has_access('read', 12, 'TestUser'), 'The visitor may read the page.');
	}

	public function test_owner_of_page_has_right_to_read_it(): void
	{
		// The owner of a page may do anything on their page, whoever asks
		// about their rights.
		$this->engine->save_acl(12, 'read', 'SecondUser');

		self::assertTrue(
			$this->engine->has_access('read', 12, 'SecondUser'),
			'The owner of the page may not read it.'
		);
	}

	public function test_owner_has_right_to_write_page(): void
	{
		$this->login_as('TestUser');

		// The owner of the page may write it even when the list of the
		// right to write does not hold his name.
		$this->engine->save_acl(2, 'write', 'SecondUser');

		self::assertTrue($this->engine->has_access('write', 2, 'TestUser'), 'The owner of the page may not write it.');
	}

	public function test_admin_has_every_right(): void
	{
		$this->login_as('Admin');

		$this->engine->save_acl(2, 'read', 'SecondUser');

		self::assertTrue($this->engine->has_access('read', 2, 'Admin'), 'The administrator may not read the page.');
	}

	public function test_group_of_user_gives_right(): void
	{
		// The user 2 is a member of the group "Users".
		self::assertTrue($this->engine->check_acl('TestUser', 'Users'), 'The group did not give the right.');
		self::assertFalse($this->engine->check_acl('Nobody', 'Users'), 'The group gave the right to a stranger.');
	}

	public function test_denied_user_has_no_right(): void
	{
		self::assertFalse($this->engine->check_acl('TestUser', '!TestUser'), 'The denied user has the right.');
	}

	public function test_rights_of_comment_are_rights_of_page(): void
	{
		// A comment may be read by everybody who may read the page it
		// comments.
		$acl = $this->engine->get_acl_defaults('TestUser', 2, 'Comment3');

		self::assertSame('*', $acl['read'], 'The comment did not get the right to read of the page.');
		self::assertSame('', $acl['write'], 'The comment got the right to write.');
		self::assertSame('', $acl['comment'], 'The comment got the right to comment.');
		self::assertSame('', $acl['create'], 'The comment got the right to create.');
		self::assertSame('', $acl['upload'], 'The comment got the right to upload.');
	}

	public function test_comment_is_not_more_readable_than_page_it_comments(): void
	{
		// The page of the fixture is public: everybody may read its
		// comments.
		self::assertTrue(
			$this->engine->has_access('read', 11, GUEST),
			'The visitor may not read the comment of a public page.'
		);

		// The page becomes private: the comment follows the page. The
		// rights of the comment are a copy of the rights of the page at
		// the time the comment was written.
		$this->engine->save_acl(2, 'read', 'TestUser');

		self::assertFalse(
			$this->engine->has_access('read', 11, GUEST),
			'The visitor may read the comment of a private page.'
		);
	}

	public function test_owner_of_page_may_still_read_its_comment(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_acl(2, 'read', 'TestUser');

		self::assertTrue(
			$this->engine->has_access('read', 11, 'TestUser'),
			'The owner of the page may not read the comment of their page.'
		);
	}

	public function test_administrator_may_still_read_comment_of_a_private_page(): void
	{
		$this->login_as('Admin');

		$this->engine->save_acl(2, 'read', 'TestUser');

		self::assertTrue(
			$this->engine->has_access('read', 11, 'Admin'),
			'The administrator may not read the comment of a private page.'
		);
	}

	public function test_rights_of_comment_of_fixture_are_rights_of_production(): void
	{
		// The comment may be read by everybody who may read the page it
		// comments and by nobody else it may be changed.
		$rights = $this->rights_of('Comment1');

		self::assertSame('*', $rights['read'] ?? '', 'The right to read the comment is wrong.');
		self::assertSame('', $rights['write'] ?? '', 'The right to write the comment is wrong.');
		self::assertSame('', $rights['comment'] ?? '', 'The right to comment the comment is wrong.');
		self::assertSame('', $rights['create'] ?? '', 'The right to create the comment is wrong.');
		self::assertSame('', $rights['upload'] ?? '', 'The right to upload to the comment is wrong.');
	}

	public function test_visitor_may_not_write_comment_of_another_user(): void
	{
		$this->login_as('SecondUser');

		self::assertFalse(
			$this->engine->has_access('write', 11, 'SecondUser'),
			'The visitor may write the comment of another user.'
		);
	}

	public function test_owner_may_write_their_comment(): void
	{
		$this->login_as('TestUser');

		self::assertTrue(
			$this->engine->has_access('write', 11, 'TestUser'),
			'The owner of the comment may not write it.'
		);
	}

	public function test_names_of_users_of_rights_are_cleaned(): void
	{
		$list = $this->engine->sanitize_acl_syntax("TestUser\r\nSecondUser");

		self::assertSame("TestUser\nSecondUser", $list, 'The names of the users of the rights are not clean.');
	}

	public function test_syntax_of_rights_is_checked(): void
	{
		self::assertTrue($this->engine->validate_acl_syntax("TestUser\nSecondUser", 'read'), 'The rights are wrong.');
		self::assertFalse($this->engine->validate_acl_syntax("TestUser and \$", 'read'), 'The rights are right.');
	}

	//
	// The helpers
	//

	/**
	 * Write a comment into the wiki of the fixture.
	 *
	 * @param int    $page_id      The id of the comment.
	 * @param int    $comment_on_id The id of the page that the comment comments.
	 * @param string $tag         The name of the comment.
	 * @param string $created     The moment of the comment.
	 * @param int    $deleted     Whether the comment was removed.
	 * @param int    $owner_id     The owner of the comment.
	 */
	private function insert_comment(
		int $page_id,
		int $comment_on_id,
		string $tag,
		string $created,
		int $deleted = 0,
		int $owner_id = 2
	): void {
		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'page (' .
				'page_id, version_id, owner_id, user_id, tag, title, menu_tag, depth, parent_id, ' .
				'created, modified, body, body_r, body_toc, formatting, edit_note, minor_edit, ' .
				'page_size, license_id, reviewed, reviewed_time, reviewer_id, ip, latest, handler, ' .
				'comment_on_id, comments, files, revisions, hits, theme, page_lang, commented, ' .
				'description, keywords, footer_comments, footer_files, hide_toc, hide_index, ' .
				'tree_level, show_menu_tag, allow_rawhtml, disable_safehtml, typografica, noindex, deleted' .
			') VALUES (' .
				(int) $page_id . ', 1, ' . (int) $owner_id . ', ' . (int) $owner_id . ', ' .
				$this->database->q($tag) . ', ' . $this->database->q('A comment of the test') . ', ' .
				$this->database->q('TestPage') . ', 1, ' . (int) $comment_on_id . ', ' .
				$this->database->q($created) . ', ' . $this->database->q($created) . ', ' .
				$this->database->q('The body of the comment.') . ', ' .
				$this->database->q('<p>The body of the comment.</p>') . ', ' .
				$this->database->q('') . ', ' . $this->database->q('wacko') . ', ' .
				$this->database->q('') . ', 0, 24, 0, 0, NULL, 0, ' .
				$this->database->q('192.0.2.1') . ', 1, ' . $this->database->q('page') . ', ' .
				(int) $comment_on_id . ', 0, 0, 0, 0, ' . $this->database->q('default') . ', ' .
				$this->database->q('en') . ', NULL, ' .
				$this->database->q('') . ', ' . $this->database->q('') . ', 1, 1, 0, 0, ' .
				'0, 0, 0, 0, 0, 0, ' . (int) $deleted .
			')'
		);
	}
}
