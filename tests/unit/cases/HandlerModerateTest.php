<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the handler of the moderation.
 *
 * The moderator of a forum deletes the comments of a topic, splits a topic
 * and turns a comment into a page. The counters of the comments of the pages
 * belong to the core: the handler tells the core what has changed, the core
 * counts the comments again.
 */
final class HandlerModerateTest extends PageHandlerTestCase
{
	public function test_moderator_turns_a_comment_into_a_page(): void
	{
		$this->login_as('Admin');

		$this->post('moderate', [
			'posts_convert'	=> 'posts_convert',
			'ids'			=> '11',
			'accept'		=> '1',
			'new_tag'		=> 'ConvertedComment',
		]);

		$page = $this->database->load_single(
			'SELECT page_id, body, comments FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('ConvertedComment') . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($page, 'The comment was not turned into a page.');
		self::assertSame('The body of the page A comment.', $page['body'], 'The body of the page is wrong.');

		// The comment that was turned into a page is gone: the wiki keeps
		// the row of a removed comment, the comment itself is not there any
		// more.
		$comment = $this->database->load_single(
			'SELECT page_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('Comment1') . ' ' .
				'AND deleted <> 1 ' .
			'LIMIT 1'
		);

		self::assertNull($comment, 'The comment is still there.');
	}

	public function test_counter_of_comments_of_new_page_is_set(): void
	{
		// The second comment of the page: it follows the comment that is
		// turned into a page.
		$this->insert_comment(20, 2, 'CommentNew', '2024-02-01 00:00:00');

		$this->login_as('Admin');

		$this->post('moderate', [
			'posts_convert'		=> 'posts_convert',
			'ids'				=> '11',
			'accept'			=> '1',
			'new_tag'			=> 'ConvertedComment',
			'reassign_following'	=> '1',
		]);

		$page = $this->database->load_single(
			'SELECT page_id, comments FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('ConvertedComment') . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($page, 'The comment was not turned into a page.');

		// The comment that follows the converted comment belongs to the new
		// page now: the counter of the new page has to know about it.
		$comments = $this->database->load_single(
			'SELECT COUNT(page_id) AS n FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE comment_on_id = ' . (int) $page['page_id'] . ' ' .
				'AND deleted <> 1'
		);

		self::assertSame(1, (int) $comments['n'], 'The comment was not moved to the new page.');
		self::assertSame(
			1,
			(int) $page['comments'],
			'The counter of the comments of the new page is wrong.'
		);
	}

	public function test_counter_of_comments_of_old_page_is_set(): void
	{
		$this->insert_comment(20, 2, 'CommentNew', '2024-02-01 00:00:00');

		$this->login_as('Admin');

		$this->post('moderate', [
			'posts_convert'		=> 'posts_convert',
			'ids'				=> '11',
			'accept'			=> '1',
			'new_tag'			=> 'ConvertedComment',
			'reassign_following'	=> '1',
		]);

		$page = $this->database->load_single(
			'SELECT comments FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page, 'The page of the fixture is gone.');
		self::assertSame(
			0,
			(int) $page['comments'],
			'The counter of the comments of the old page is wrong.'
		);
	}

	public function test_moderator_splits_comments_of_a_topic_of_a_forum(): void
	{
		$this->login_as('Admin');

		// The section of the forum and the topic of the forum.
		$this->engine->save_page(
			'Forum/Section',
			'The body of the section.',
			'The section',
			'',
			false,
			0,
			0,
			0,
			'en',
			true
		);

		$this->engine->save_page(
			'Forum/Section/Topic',
			'The body of the topic.',
			'The topic',
			'',
			false,
			0,
			0,
			0,
			'en',
			true
		);

		$topic = $this->database->load_single(
			'SELECT page_id FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('Forum/Section/Topic') . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($topic, 'The topic of the forum was not written.');

		$topic_id = (int) $topic['page_id'];

		$this->insert_comment(30, $topic_id, 'TopicComment1', '2024-01-01 00:00:00');
		$this->insert_comment(31, $topic_id, 'TopicComment2', '2024-02-01 00:00:00');

		$this->show_page('Forum/Section/Topic');

		// The engine knows that the page of the request is a topic of a
		// forum: the handler of the moderation moderates the topic itself.
		$this->engine->forum = true;

		$this->post('moderate', [
			'posts_split'	=> 'posts_split',
			'ids'			=> '30',
			'accept'		=> '1',
			'new_tag'		=> 'SplitTopic',
			'scheme'		=> 'after',
		]);

		$page = $this->database->load_single(
			'SELECT page_id, comments FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('Forum/Section/SplitTopic') . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($page, 'The topic was not split.');

		// The comment that follows the first one belongs to the new topic
		// now: the counter of the new topic has to know about it.
		$comments = $this->database->load_single(
			'SELECT COUNT(page_id) AS n FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE comment_on_id = ' . (int) $page['page_id'] . ' ' .
				'AND deleted <> 1'
		);

		self::assertSame(1, (int) $comments['n'], 'The comment was not moved to the new topic.');
		self::assertSame(
			1,
			(int) $page['comments'],
			'The counter of the comments of the new topic is wrong.'
		);
	}

	public function test_moderator_renames_a_topic_of_a_forum(): void
	{
		$this->login_as('Admin');

		// The moderator moderates the forum itself, not a topic of it.
		$this->show_page('Forum');

		$this->post('moderate', [
			'rename'	=> 'rename',
			'ids'		=> '7',
			'accept'	=> '1',
			'new_tag'	=> 'RenamedTopic',
		]);

		$page = $this->database->load_single(
			'SELECT page_id, title FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE tag = ' . $this->database->q('Forum/RenamedTopic') . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($page, 'The topic of the forum was not renamed.');
		self::assertSame('RenamedTopic', $page['title'], 'The title of the topic is wrong.');
	}

	public function test_moderator_moves_comments_of_a_page_to_another_page(): void
	{
		$this->insert_comment(20, 2, 'CommentNew', '2024-02-01 00:00:00');

		$this->login_as('Admin');

		$this->post('moderate', [
			'posts_split'	=> 'posts_split',
			'ids'			=> '11',
			'accept'		=> '1',
			'new_tag'		=> 'LinkingPage',
			'scheme'		=> 'selected',
		]);

		// The counter of the page that received the comment.
		$page = $this->database->load_single(
			'SELECT comments FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 4 LIMIT 1'
		);

		self::assertNotNull($page, 'The page of the fixture is gone.');
		self::assertSame(
			1,
			(int) $page['comments'],
			'The counter of the comments of the page that received the comment is wrong.'
		);

		// The counter of the page that lost the comment.
		$page = $this->database->load_single(
			'SELECT comments FROM ' . $this->database->table_prefix . 'page ' .
			'WHERE page_id = 2 LIMIT 1'
		);

		self::assertNotNull($page, 'The page of the fixture is gone.');
		self::assertSame(
			1,
			(int) $page['comments'],
			'The counter of the comments of the page that lost the comment is wrong.'
		);
	}

	//
	// The helpers
	//

	/**
	 * Write a comment into the wiki of the fixture.
	 *
	 * @param int    $page_id       The id of the comment.
	 * @param int    $comment_on_id The id of the page that the comment comments.
	 * @param string $tag           The name of the comment.
	 * @param string $created       The moment of the comment.
	 * @param int    $deleted       Whether the comment was removed.
	 * @param int    $owner_id      The owner of the comment.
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
