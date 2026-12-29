<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the actions of the comments.
 *
 * The group holds the actions that show the comments of the wiki: the link
 * to the comments of a page, the list of the recent comments and the pages
 * that were commented last.
 */
final class ActionCommentTest extends ActionTestCase
{
	public function test_comment_action_makes_a_link_to_comments(): void
	{
		$output = $this->request('comment');

		self::assertStringContainsString('show_comments&#x3D;1', $output);
		self::assertStringContainsString('Display comments / form', $output);
	}

	public function test_comment_action_can_name_page(): void
	{
		$output = $this->request('comment', ['page' => 'LinkingPage']);

		self::assertStringContainsString('page&#x3D;LinkingPage', $output);
	}

	public function test_comments_show_recent_comments(): void
	{
		$output = $this->request('comments');

		self::assertStringContainsString('href="/?page=Comment1"', $output);
		self::assertStringContainsString('A comment', $output);
		self::assertStringContainsString('profile=TestUser', $output);
	}

	public function test_comments_offer_feed_of_comments(): void
	{
		$output = $this->request('comments');

		self::assertStringContainsString('comments_mywikisite.xml', $output);
	}

	public function test_comments_of_a_cluster_are_listed(): void
	{
		$output = $this->request('comments', ['page' => 'TestPage']);

		self::assertStringContainsString('href="/?page=Comment2"', $output);
		self::assertStringNotContainsString('href="/?page=Comment1"', $output);
	}

	public function test_comments_of_another_cluster_are_empty(): void
	{
		$output = $this->request('comments', ['page' => 'Forum']);

		self::assertStringNotContainsString('href="/?page=Comment1"', $output);
	}

	public function test_commented_pages_are_listed(): void
	{
		$output = $this->request('commented');

		self::assertStringContainsString('href="/?page=Comment1"', $output);
		self::assertStringContainsString('latest comment by', $output);
		self::assertStringContainsString('profile=TestUser', $output);
	}

	public function test_commented_pages_offer_feed_of_comments(): void
	{
		$output = $this->request('commented');

		self::assertStringContainsString('comments_mywikisite.xml', $output);
	}
}
