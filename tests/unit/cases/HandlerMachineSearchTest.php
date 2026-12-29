<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Reader-scoped search and snapshot contracts of the machine export.
 */
final class HandlerMachineSearchTest extends PageHandlerTestCase
{
	protected function setUp(): void
	{
		parent::setUp();
		$this->database->export_handler = 1;
	}

	public function test_search_returns_readable_documents_in_page_order(): void
	{
		[$status, $document] = $this->response(['search' => 'body', 'limit' => 2]);

		self::assertSame(200, $status);
		self::assertSame('body', $document['search']);
		self::assertSame('all', $document['scope']);
		self::assertSame(2, $document['pagination']['returned']);
		self::assertSame(2, $document['pagination']['next_after']);
		self::assertSame([1, 2], $this->page_ids($document['items']));
		self::assertArrayHasKey('content_token', $document['items'][0]);

		[, $next] = $this->response(['search' => 'body', 'limit' => 2, 'after' => 2]);
		self::assertSame([3, 4], $this->page_ids($next['items']));
	}

	public function test_cluster_search_limits_scope_and_includes_comments(): void
	{
		[$status, $document] = $this->response(['search' => 'comment', 'scope' => 'cluster']);
		$tags = array_column(array_column($document['items'], 'page'), 'tag');

		self::assertSame(200, $status);
		self::assertSame('cluster', $document['scope']);
		self::assertContains('Comment1', $tags);
		self::assertContains('Comment2', $tags);
		self::assertNotContains('CommentedPage', $tags);
		self::assertNotContains('WatchedPage', $tags);
	}

	public function test_search_cursor_continues_past_private_rows(): void
	{
		$this->engine->save_acl(2, 'read', 'TestUser');

		[, $first] = $this->response(['search' => 'body', 'limit' => 1]);
		self::assertSame([1], $this->page_ids($first['items']));
		self::assertSame(1, $first['pagination']['next_after']);

		[, $private] = $this->response(['search' => 'body', 'limit' => 1, 'after' => 1]);
		self::assertSame([], $private['items']);
		self::assertSame(0, $private['pagination']['returned']);
		self::assertSame(2, $private['pagination']['next_after']);

		[, $public] = $this->response(['search' => 'body', 'limit' => 1, 'after' => 2]);
		self::assertSame([3], $this->page_ids($public['items']));
	}

	public function test_deleted_parents_hide_comments_from_search_snapshot_and_page(): void
	{
		$this->login_as('TestUser');
		self::assertTrue($this->engine->remove_page(2));

		[, $search] = $this->response(['search' => 'comment']);
		self::assertNotContains(11, $this->page_ids($search['items']));

		[, $snapshot] = $this->response(['snapshot' => 1]);
		self::assertNotContains(11, $this->page_ids($snapshot['items']));
		self::assertNotContains(2, $this->page_ids($snapshot['items']));

		$this->show_page('Comment1');
		[$status, $document] = $this->response();
		self::assertSame(404, $status);
		self::assertSame('not_found', $document['error']);
	}

	public function test_snapshot_has_stable_cursors_and_includes_comments(): void
	{
		[, $first] = $this->response(['snapshot' => 1, 'limit' => 5]);
		self::assertSame([1, 2, 3, 4, 5], $this->page_ids($first['items']));
		self::assertSame(5, $first['pagination']['next_after']);

		[, $second] = $this->response(['snapshot' => 1, 'limit' => 5, 'after' => 5]);
		self::assertSame([6, 7, 8, 9, 11], $this->page_ids($second['items']));
		self::assertSame(11, $second['pagination']['next_after']);

		[, $last] = $this->response(['snapshot' => 1, 'limit' => 5, 'after' => 11]);
		self::assertSame([12, 13, 14, 15], $this->page_ids($last['items']));
		self::assertNull($last['pagination']['next_after']);
		self::assertContains(11, $this->page_ids($second['items']));
		self::assertContains(15, $this->page_ids($last['items']));
	}

	public function test_snapshot_byte_budget_preserves_cursor_progress(): void
	{
		$this->enlarge_pages();
		$expected = [1, 2, 3, 4, 5, 6, 7, 8, 9, 11, 12, 13, 14, 15];
		$seen = [];
		$after = 0;
		$truncated = false;

		for ($iteration = 0; $iteration < 10; $iteration++)
		{
			[, $document] = $this->response(['snapshot' => 1, 'limit' => 100, 'after' => $after]);
			self::assertLessThanOrEqual(
				4 * 1024 * 1024 + 16384,
				strlen(json_encode($document, JSON_THROW_ON_ERROR))
			);
			$seen = array_merge($seen, $this->page_ids($document['items']));
			$after = $document['pagination']['next_after'];

			if ($after === null)
			{
				break;
			}

			$truncated = true;
		}

		self::assertTrue($truncated, 'A row-only limit did not exercise the byte budget.');
		self::assertSame($expected, $seen);
		self::assertSame($seen, array_unique($seen));
	}

	public function test_oversized_document_is_emitted_alone_without_stalling(): void
	{
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'page SET body = ' .
			$this->database->q(str_repeat('x', 4 * 1024 * 1024 + 262144)) . ' WHERE page_id = 2'
		);

		[, $first] = $this->response(['snapshot' => 1, 'limit' => 100]);
		self::assertSame([1], $this->page_ids($first['items']));
		self::assertSame(1, $first['pagination']['next_after']);

		[, $second] = $this->response(['snapshot' => 1, 'limit' => 100, 'after' => 1]);
		self::assertSame(2, $this->page_ids($second['items'])[0]);
		self::assertSame(2, $second['pagination']['next_after']);
		self::assertGreaterThan(4 * 1024 * 1024, strlen($second['items'][0]['markdown']));

		[, $remaining] = $this->response(['snapshot' => 1, 'limit' => 100, 'after' => 2]);
		self::assertNotContains(2, $this->page_ids($remaining['items']));
		self::assertNull($remaining['pagination']['next_after']);
	}

	public function test_native_search_accepts_metacharacters_without_sql_errors(): void
	{
		foreach (['"', '%', "' OR 1=1 --"] as $query)
		{
			[$status, $document] = $this->response(['search' => $query, 'limit' => 1]);

			self::assertSame(200, $status);
			self::assertSame($query, $document['search']);
		}
	}

	public function test_search_and_snapshot_honor_export_mode(): void
	{
		$this->database->export_handler = 2;
		[$status] = $this->response(['search' => 'body']);
		self::assertSame(403, $status);

		$this->login_as('TestUser');
		[$status] = $this->response(['search' => 'body']);
		self::assertSame(200, $status);

		$this->database->export_handler = 0;
		[$status] = $this->response(['snapshot' => 1]);
		self::assertSame(403, $status);
	}

	public function test_search_rejects_invalid_input_and_conflicting_modes(): void
	{
		$cases = [
			[['search' => ''], 'invalid_search'],
			[['search' => []], 'invalid_search'],
			[['search' => str_repeat('x', 201)], 'invalid_search'],
			[['search' => 'body', 'scope' => 'invalid'], 'invalid_search'],
			[['search' => 'body', 'limit' => 0], 'invalid_pagination'],
			[['search' => 'body', 'after' => -1], 'invalid_pagination'],
			[['search' => 'body', 'cluster' => 1], 'invalid_request'],
			[['latest' => 1], 'invalid_request'],
		];

		foreach ($cases as [$params, $error])
		{
			[$status, $document] = $this->response($params);

			self::assertSame(400, $status);
			self::assertSame($error, $document['error']);
		}
	}

	private function enlarge_pages(): void
	{
		$text = str_repeat('Some text with a [[WikiWord]] and a *bold* word. ', 8000);

		foreach (range(1, 12) as $page_id)
		{
			$this->database->sql_query(
				'UPDATE ' . $this->database->table_prefix . 'page SET body = ' . $this->database->q($text) .
				" WHERE page_id = " . $page_id
			);
		}
	}

	/**
	 * @param array<string, mixed> $params
	 * @return array{0: int, 1: array<string, mixed>}
	 */
	private function response(array $params = []): array
	{
		$this->request('export.md', $params);
		$response = end($this->http->json_responses);

		return [$response['status'], json_decode($response['json'], true, 512, JSON_THROW_ON_ERROR)];
	}

	/**
	 * @param list<array<string, mixed>> $items
	 * @return list<int>
	 */
	private function page_ids(array $items): array
	{
		return array_map(
			static fn (array $item): int => (int) $item['page']['page_id'],
			$items
		);
	}
}
