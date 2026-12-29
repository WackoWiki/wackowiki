<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the handlers of the history of a page.
 *
 * The group holds the handlers that show the versions of a page: the list of
 * the versions, the difference of two versions and the export of the history
 * of the page and of its cluster.
 */
final class HandlerHistoryTest extends PageHandlerTestCase
{
	public function test_revisions_handler_lists_versions_of_page(): void
	{
		$output = $this->request('revisions');

		self::assertStringContainsString('Revisions for', $output);
		self::assertStringContainsString('revision_id=2', $output);
		self::assertStringContainsString('revision_id=3', $output);
	}

	public function test_revisions_handler_offers_modes_of_difference(): void
	{
		$output = $this->request('revisions');

		self::assertStringContainsString('name="diffmode" value="0"', $output);
		self::assertStringContainsString('name="diffmode" value="5"', $output);
	}

	public function test_diff_handler_without_versions_redirects(): void
	{
		$this->request('diff');

		self::assertNotSame([], $this->redirect_urls());
	}

	public function test_diff_handler_of_same_version_shows_no_difference(): void
	{
		$output = $this->request('diff', ['a' => 2, 'b' => 2]);

		self::assertStringContainsString('No differences.', $output);
	}

	public function test_diff_handler_shows_difference_of_two_versions(): void
	{
		$output = $this->request('diff', ['a' => 2, 'b' => 3]);

		self::assertStringContainsString('Difference between revisions for', $output);
		self::assertStringContainsString('<del class="diff">first</del>', $output);
		self::assertStringContainsString('<ins class="diff">second</ins>', $output);
	}

	public function test_diff_handler_offers_other_modes(): void
	{
		$output = $this->request('diff', ['a' => 2, 'b' => 3]);

		self::assertStringContainsString('diffmode=1', $output);
		self::assertStringContainsString('diffmode=5', $output);
	}

	public function test_diff_handler_does_not_show_a_version_that_has_been_removed(): void
	{
		$this->remove_second_version();

		$output = $this->request('diff', ['a' => 2, 'b' => 3]);

		self::assertStringNotContainsString(
			'SECRET-TOKEN-123',
			$output,
			'The visitor may read a version of the page that has been removed.'
		);
		self::assertStringContainsString('You aren\'t allowed to read this page.', $output);
	}

	public function test_diff_handler_shows_a_version_that_has_been_removed_to_administrator(): void
	{
		$this->remove_second_version();

		$this->login_as('Admin');

		$output = $this->request('diff', ['a' => 2, 'b' => 3]);

		self::assertStringContainsString(
			'SECRET-TOKEN-123',
			$output,
			'The administrator may not read a version of the page that has been removed.'
		);
	}

	/**
	 * Remove the second version of the page of the fixture.
	 *
	 * The version is kept in the database and marked as removed: the wiki
	 * keeps the versions that the visitors have seen.
	 */
	private function remove_second_version(): void
	{
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'revision ' .
			'SET body = ' . $this->database->q('SECRET-TOKEN-123') . ', deleted = 1 ' .
			'WHERE revision_id = 2'
		);
	}

	public function test_export_handler_writes_cluster_of_page_as_xml(): void
	{
		$output = $this->request('export.xml');

		self::assertStringStartsWith('<?xml version="1.0" encoding="utf-8"?>', $output);
		self::assertStringContainsString('<title>TestPage</title>', $output);
		self::assertStringContainsString('Export of entire cluster of', $output);
	}

	public function test_revisions_xml_handler_writes_history_of_page_as_xml(): void
	{
		$output = $this->request('revisions.xml');

		self::assertStringStartsWith('<?xml version="1.0" encoding="utf-8"?>', $output);
		self::assertStringContainsString('Revisions of', $output);
		self::assertStringContainsString('TestPage', $output);
	}
}
