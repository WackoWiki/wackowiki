<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the actions of the news and of the forum.
 *
 * The group holds the actions that show the articles of the cluster of the
 * news, the blog of a cluster and the topics of a forum.
 */
final class ActionNewsTest extends ActionTestCase
{
	public function test_news_shows_articles_of_cluster(): void
	{
		$output = $this->request('news');

		self::assertStringContainsString('<section class="news">', $output);
		self::assertStringContainsString('href="/?page=News/2024/01/FirstPost"', $output);
		self::assertStringContainsString('href="/?page=News/2024/01/SecondPost"', $output);
	}

	public function test_news_shows_body_of_article(): void
	{
		$output = $this->request('news');

		self::assertStringContainsString('The body of the page First Post.', $output);
	}

	public function test_news_shows_author_of_article(): void
	{
		$output = $this->request('news');

		self::assertStringContainsString('profile=TestUser', $output);
		self::assertStringContainsString('profile=SecondUser', $output);
	}

	public function test_news_offers_feed_of_cluster(): void
	{
		$output = $this->request('news');

		self::assertStringContainsString('news_mywikisite.xml', $output);
	}

	public function test_news_without_cluster_says_so(): void
	{
		$this->database->news_cluster = '';

		$output = $this->request('news');

		self::assertStringNotContainsString('<section class="news">', $output);
	}

	public function test_news_of_an_unknown_mode_shows_latest_articles(): void
	{
		// The mode of the list is the choice of the visitor: a mode that the
		// wiki does not know shows the latest list.
		$output = $this->request('news', ['mode' => 'nosuchmode']);

		self::assertStringContainsString('<section class="news">', $output);
		self::assertStringContainsString('href="/?page=News/2024/01/FirstPost"', $output);
		self::assertStringContainsString('href="/?page=News/2024/01/SecondPost"', $output);
	}

	public function test_blog_shows_pages_below_cluster(): void
	{
		$output = $this->request('blog', ['page' => 'TestPage']);

		self::assertStringContainsString('<section class="news">', $output);
		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output);
		self::assertStringNotContainsString('href="/?page=LinkingPage"', $output);
	}

	public function test_blog_without_a_cluster_shows_blog_of_page(): void
	{
		$output = $this->request('blog');

		self::assertStringContainsString('<section class="news">', $output);
		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output);
	}

	public function test_blog_of_an_unknown_mode_shows_latest_pages(): void
	{
		$output = $this->request('blog', ['page' => 'TestPage', 'mode' => 'nosuchmode']);

		self::assertStringContainsString('<section class="news">', $output);
		self::assertStringContainsString('href="/?page=TestPage/SubPage"', $output);
	}

	public function test_forum_without_a_topic_is_listed(): void
	{
		$this->login_as('Admin');

		// A forum of the wiki: the page below the cluster of the forum
		// that nobody may comment on.
		$this->engine->save_page(
			'Forum/Empty',
			'The body of the forum.',
			'The empty forum',
			'',
			false,
			0,
			0,
			0,
			'en',
			true
		);

		$forum_id = (int) $this->engine->get_page_id('Forum/Empty');

		// The action of the forums looks for the pages that nobody may
		// comment on: the forum of the wiki is one of them.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'acl ' .
			'SET list = ' . $this->database->q('') . ' ' .
			'WHERE page_id = ' . $forum_id . ' ' .
			'AND privilege = ' . $this->database->q('comment')
		);

		$this->show_page('Forum');

		$output = $this->request('forums');

		self::assertStringContainsString('The empty forum', $output);
	}

	public function test_topics_of_forum_are_listed(): void
	{
		$this->show_page('Forum');

		$output = $this->request('topics');

		self::assertStringContainsString('<table class="topics">', $output);
		self::assertStringContainsString('href="/?page=Forum/Topic"', $output);
		self::assertStringContainsString('A Topic', $output);
	}

	public function test_topics_outside_forum_say_so(): void
	{
		$output = $this->request('topics');

		self::assertStringContainsString('Ensure that the <code>topics</code> action is located inside the forum cluster.', $output);
	}

	public function test_forum_shows_topics_and_feed(): void
	{
		$this->show_page('Forum');

		$output = $this->request('forums');

		self::assertStringContainsString('comments_mywikisite.xml', $output);
	}

	public function test_forum_outside_cluster_says_so(): void
	{
		$output = $this->request('forums');

		self::assertStringContainsString('Ensure that the <code>forums</code> action is located inside the forum cluster.', $output);
	}
}
