<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Read-only machine export with revisioned clean Markdown and diagnostics.
 */
final class HandlerMachineExportTest extends PageHandlerTestCase
{
	protected function setUp(): void
	{
		parent::setUp();
		$this->database->export_handler = 1;
	}

	public function test_current_page_is_a_revisioned_clean_markdown_document(): void
	{
		[$status, $document] = $this->response();

		self::assertSame(200, $status);
		self::assertSame('1.0', $document['format_version']);
		self::assertSame(2, $document['page']['page_id']);
		self::assertSame('TestPage', $document['page']['tag']);
		self::assertSame('en', $document['page']['language']);
		self::assertSame('2024-01-02 00:00:00', $document['page']['modified']);
		self::assertNull($document['page']['revision_id']);
		self::assertSame(3, $document['page']['version_id']);
		self::assertTrue($document['page']['latest']);
		self::assertSame(0, $document['page']['comment_on_id']);
		self::assertStringContainsString('The body of the page Test Page.', $document['markdown']);
		self::assertSame([], $document['diagnostics']);
		self::assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $document['content_token']);

		[, $repeated] = $this->response();
		self::assertSame($document['content_token'], $repeated['content_token']);

		self::assertCount(1, $document['attachments']);
		$file = $document['attachments'][0];
		self::assertSame('photo.png', $file['name']);
		self::assertSame(1024, $file['size']);
		self::assertSame(100, $file['width']);
		self::assertSame(50, $file['height']);
		self::assertSame('image/png', $file['mime_type']);
		self::assertStringStartsWith('https://example.test/', $file['metadata_url']);
		self::assertStringStartsWith('https://example.test/', $file['download_url']);
		self::assertStringContainsString('file_id=1', $file['metadata_url']);
		self::assertStringContainsString('get=photo.png', $file['download_url']);
		self::assertStringNotContainsString('&amp;', $file['metadata_url']);
		self::assertStringNotContainsString('&amp;', $file['download_url']);
	}

	public function test_an_older_revision_is_exported_without_latest_body(): void
	{
		[$status, $document] = $this->response(['revision_id' => 2]);

		self::assertSame(200, $status);
		self::assertSame(2, $document['page']['revision_id']);
		self::assertSame(1, $document['page']['version_id']);
		self::assertFalse($document['page']['latest']);
		self::assertSame('2024-01-01 00:00:00', $document['page']['modified']);
		self::assertStringContainsString('The first version of the page Test Page.', $document['markdown']);
		self::assertStringNotContainsString('The body of the page Test Page.', $document['markdown']);
	}

	public function test_a_deleted_revision_is_not_exported(): void
	{
		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'revision SET body = ' . $this->database->q('SECRET-TOKEN-123') . ', deleted = 1 WHERE revision_id = 2');

		[$status, $document] = $this->response(['revision_id' => 2]);

		self::assertSame(404, $status);
		self::assertSame('not_found', $document['error']);
		self::assertStringNotContainsString('SECRET-TOKEN-123', json_encode($document, JSON_THROW_ON_ERROR));
	}

	public function test_a_missing_revision_is_not_found(): void
	{
		[$status, $document] = $this->response(['revision_id' => 999]);

		self::assertSame(404, $status);
		self::assertSame('not_found', $document['error']);
	}

	public function test_invalid_revision_options_are_rejected_without_coercion(): void
	{
		foreach ([-1, 0, 'abc', '1.5', [], ['2']] as $value)
		{
			[$status, $document] = $this->response(['revision_id' => $value]);

			self::assertSame(400, $status);
			self::assertSame('invalid_revision', $document['error']);
		}
	}

	public function test_a_deleted_page_is_not_exported(): void
	{
		$this->show_page('DeletedPage');

		[$status, $document] = $this->response();

		self::assertSame(404, $status);
		self::assertSame('not_found', $document['error']);
	}

	public function test_export_mode_requires_registration_when_configured(): void
	{
		$this->database->export_handler = 2;
		[$status, $document] = $this->response();

		self::assertSame(403, $status);
		self::assertSame('forbidden', $document['error']);

		$this->login_as('TestUser');
		[$status] = $this->response();
		self::assertSame(200, $status);

		$this->database->export_handler = 0;
		[$status, $document] = $this->response();
		self::assertSame(403, $status);
		self::assertSame('forbidden', $document['error']);
	}

	public function test_private_content_is_indistinguishable_from_a_missing_page(): void
	{
		$this->engine->save_acl($this->engine->page['page_id'], 'read', 'TestUser');
		$missing = (new MachineExport($this->engine))->page('NoSuchPage');
		[$status, $document] = $this->response();

		self::assertSame(404, $status);
		self::assertSame($missing, ['status' => $status, 'document' => $document]);

		$this->login_as('SecondUser');
		[$status] = $this->response();
		self::assertSame(404, $status);

		$this->login_as('TestUser');
		[$status] = $this->response();
		self::assertSame(200, $status);

		$this->login_as('Admin');
		[$status] = $this->response();
		self::assertSame(200, $status);
	}

	public function test_revision_visibility_follows_existing_policy(): void
	{
		$this->database->hide_revisions = 2;

		[$status] = $this->response(['revision_id' => 2]);
		self::assertSame(404, $status);
		[$status] = $this->response();
		self::assertSame(200, $status);

		$this->login_as('SecondUser');
		[$status] = $this->response(['revision_id' => 2]);
		self::assertSame(404, $status);

		$this->login_as('TestUser');
		[$status] = $this->response(['revision_id' => 2]);
		self::assertSame(200, $status);

		$this->login_as('Admin');
		[$status] = $this->response(['revision_id' => 2]);
		self::assertSame(200, $status);
	}

	public function test_interwiki_names_follow_registry_case_rules(): void
	{
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET body = ' . $this->database->q('WikiPedia:Wiki') . ' WHERE page_id = 2'
		);

		[$status, $document] = $this->response();

		self::assertSame(200, $status);
		self::assertSame('[WikiPedia:Wiki](https://en.wikipedia.org/wiki/Wiki)', $document['markdown']);
		self::assertSame([], $document['diagnostics']);
	}

	public function test_dynamic_content_and_raw_html_are_omitted_with_diagnostics(): void
	{
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET body = ' . $this->database->q('{{include page="SecretPage"}} <#<script>secret-html</script>#> **safe**') . ' WHERE page_id = 2'
		);

		[$status, $document] = $this->response();
		$codes = array_column($document['diagnostics'], 'code');

		self::assertSame(200, $status);
		self::assertContains('dynamic-include-omitted', $codes);
		self::assertContains('raw-html-omitted', $codes);
		self::assertStringNotContainsString('SecretPage', $document['markdown']);
		self::assertStringNotContainsString('secret-html', $document['markdown']);
		self::assertStringNotContainsString('<script>', $document['markdown']);
		self::assertStringContainsString('**safe**', $document['markdown']);
	}

	public function test_content_token_changes_with_body_and_attachments(): void
	{
		[, $original] = $this->response();

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET body = ' . $this->database->q('A changed body.') . ' WHERE page_id = 2'
		);
		[, $changed] = $this->response();
		self::assertNotSame($original['content_token'], $changed['content_token']);

		$this->database->sql_query('UPDATE ' . $this->database->table_prefix . 'file SET deleted = 1 WHERE file_id = 1');
		[, $without_file] = $this->response();
		self::assertSame([], $without_file['attachments']);
		self::assertNotSame($changed['content_token'], $without_file['content_token']);
	}

	public function test_cluster_pagination_is_bounded_stable_and_acl_filtered(): void
	{
		$this->engine->save_acl($this->engine->page['page_id'], 'read', 'TestUser');
		[$status, $document] = $this->response(['cluster' => 1, 'limit' => 1]);

		self::assertSame(200, $status);
		self::assertSame([
			'limit' => 1,
			'after' => 0,
			'returned' => 0,
			'next_after' => 2,
		], $document['pagination']);
		self::assertSame([], $document['items']);

		[$status, $document] = $this->response(['cluster' => 1, 'limit' => 1, 'after' => 2]);
		self::assertSame(200, $status);
		self::assertSame([
			'limit' => 1,
			'after' => 2,
			'returned' => 1,
			'next_after' => null,
		], $document['pagination']);
		self::assertSame(3, $document['items'][0]['page']['page_id']);
		self::assertStringNotContainsString('The body of the page Test Page.', json_encode($document, JSON_THROW_ON_ERROR));
	}

	public function test_cluster_attachment_urls_belong_to_exported_page(): void
	{
		$file = $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'file WHERE file_id = 1'
		);
		self::assertNotNull($file);
		unset($file['file_id']);
		$file['page_id'] = 3;
		$values = array_map(
			fn (mixed $value): string => $value === null ? 'NULL' : $this->database->q((string) $value),
			$file
		);
		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'file (' . implode(', ', array_keys($file)) . ') ' .
			'VALUES (' . implode(', ', $values) . ')'
		);

		[$status, $document] = $this->response(['cluster' => 1, 'limit' => 2]);

		self::assertSame(200, $status);
		self::assertSame([2, 3], array_column(array_column($document['items'], 'page'), 'page_id'));
		self::assertNull($document['pagination']['next_after']);
		$attachment = $document['items'][1]['attachments'][0];
		self::assertStringContainsString('page=TestPage/SubPage/_file&', $attachment['download_url']);
		self::assertStringContainsString('page=TestPage/SubPage/_filemeta&', $attachment['metadata_url']);
	}

	public function test_comments_are_separate_documents_with_their_parent_relation(): void
	{
		$this->show_page('Comment1');
		[$status, $document] = $this->response();

		self::assertSame(200, $status);
		self::assertSame(11, $document['page']['page_id']);
		self::assertSame(2, $document['page']['comment_on_id']);
	}

	public function test_invalid_pagination_is_rejected_without_coercion(): void
	{
		foreach ([['limit' => 0], ['limit' => 101], ['limit' => 'abc'], ['after' => -1], ['after' => []]] as $options)
		{
			[$status, $document] = $this->response(array_merge(['cluster' => 1], $options));

			self::assertSame(400, $status);
			self::assertSame('invalid_pagination', $document['error']);
		}
	}

	/**
	 * @return array{0: int, 1: array<string, mixed>}
	 */
	private function response(array $params = []): array
	{
		$this->request('export.md', $params);
		$response = end($this->http->json_responses);

		return [$response['status'], json_decode($response['json'], true, 512, JSON_THROW_ON_ERROR)];
	}
}
