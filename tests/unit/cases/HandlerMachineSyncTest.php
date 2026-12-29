<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Durable current-document synchronization of the machine export.
 */
final class HandlerMachineSyncTest extends PageHandlerTestCase
{
	private const STREAM = '0123456789abcdef0123456789abcdef';
	private const NEXT_STREAM = 'fedcba9876543210fedcba9876543210';

	protected function setUp(): void
	{
		parent::setUp();
		$this->database->export_handler = 1;
		$this->database->sql_query('DELETE FROM ' . $this->database->table_prefix . 'machine_event');
	}

	public function test_sync_requires_administrator_and_valid_cursor(): void
	{
		[$status] = $this->response(['sync' => 1, 'stream' => self::STREAM]);
		self::assertSame(403, $status);

		$this->login_as('SecondUser');
		[$status] = $this->response(['sync' => 1, 'stream' => self::STREAM]);
		self::assertSame(403, $status);

		$this->login_as('Admin');
		[, $checkpoint] = $this->response(['sync' => 1, 'latest' => 1]);
		self::assertSame(self::STREAM, $checkpoint['sync']['stream']);
		self::assertSame(0, $checkpoint['sync']['cursor']);
		self::assertSame([], $checkpoint['events']);

		[$status, $document] = $this->response(['sync' => 1]);
		self::assertSame(400, $status);
		self::assertSame('invalid_cursor', $document['error']);

		[$status, $document] = $this->response(['sync' => 1, 'stream' => 'invalid']);
		self::assertSame(400, $status);
		self::assertSame('invalid_cursor', $document['error']);

		[$status, $document] = $this->response(['sync' => 1, 'stream' => self::STREAM, 'after' => 1]);
		self::assertSame(409, $status);
		self::assertSame('resync_required', $document['error']);

		[$status, $document] = $this->response(['sync' => 1, 'stream' => str_repeat('a', 32)]);
		self::assertSame(409, $status);
		self::assertSame('resync_required', $document['error']);
	}

	public function test_checkpoint_and_replay_are_idempotent(): void
	{
		$this->login_as('Admin');
		$this->engine->save_page('SyncedPage', 'first body', 'Synced Page');

		[, $feed] = $this->response(['sync' => 1, 'stream' => self::STREAM]);
		self::assertCount(1, $feed['events']);
		self::assertSame('upsert', $feed['events'][0]['change']);
		self::assertSame('SyncedPage', $feed['events'][0]['page']['tag']);
		self::assertFalse($feed['events'][0]['superseded']);
		self::assertSame('first body', $feed['events'][0]['document']['markdown']);
		self::assertSame(1, $feed['events'][0]['document']['page']['version_id']);
		self::assertNull($feed['pagination']['next_after']);

		[, $replayed] = $this->response(['sync' => 1, 'stream' => self::STREAM]);
		self::assertSame($feed, $replayed);

		[, $empty] = $this->response(['sync' => 1, 'stream' => self::STREAM, 'after' => $feed['sync']['cursor']]);
		self::assertSame([], $empty['events']);
		self::assertSame($feed['sync']['cursor'], $empty['sync']['cursor']);
	}

	public function test_updates_supersede_older_upserts_and_bound_batches(): void
	{
		$this->login_as('Admin');
		$this->engine->save_page('SyncedPage', 'first body', 'Synced Page');
		$this->engine->save_page('SyncedPage', 'second body', 'Synced Page');

		[, $feed] = $this->response(['sync' => 1, 'stream' => self::STREAM]);
		self::assertCount(2, $feed['events']);
		self::assertTrue($feed['events'][0]['superseded']);
		self::assertNull($feed['events'][0]['document']);
		self::assertFalse($feed['events'][1]['superseded']);
		self::assertSame('second body', $feed['events'][1]['document']['markdown']);
		self::assertSame(2, $feed['events'][1]['document']['page']['version_id']);

		$first_id = $feed['events'][0]['event_id'];
		$bounded = (new MachineSync($this->engine))->events(0, 10, $first_id);
		self::assertCount(1, $bounded['rows']);
		self::assertSame($first_id, (int) $bounded['rows'][0]['event_id']);

		[, $first] = $this->response(['sync' => 1, 'stream' => self::STREAM, 'limit' => 1]);
		self::assertCount(1, $first['events']);
		self::assertSame($first_id, $first['pagination']['next_after']);
		self::assertSame($feed['sync']['latest'], $first['sync']['latest']);

		[, $second] = $this->response(['sync' => 1, 'stream' => self::STREAM, 'limit' => 1, 'after' => $first_id]);
		self::assertCount(1, $second['events']);
		self::assertSame('second body', $second['events'][0]['document']['markdown']);
		self::assertNull($second['pagination']['next_after']);
	}

	public function test_soft_delete_restore_and_purge_produce_durable_tombstones(): void
	{
		$this->login_as('Admin');
		$this->engine->save_page('SyncDelete', 'body', 'Sync Delete');
		$page_id = (int) $this->engine->get_page_id('SyncDelete');

		self::assertTrue($this->engine->remove_page($page_id));
		self::assertTrue($this->engine->restore_page($page_id));
		self::assertTrue($this->engine->remove_page($page_id, true));

		[, $feed] = $this->response(['sync' => 1, 'stream' => self::STREAM]);
		self::assertSame(['upsert', 'delete', 'upsert', 'delete'], array_column($feed['events'], 'change'));
		self::assertSame('SyncDelete', $feed['events'][1]['page']['tag']);
		self::assertNull($feed['events'][1]['document']);
		self::assertFalse($feed['events'][1]['superseded']);
		self::assertSame('SyncDelete', $feed['events'][2]['page']['tag']);
		self::assertTrue($feed['events'][2]['superseded']);
		self::assertNull($feed['events'][2]['document']);
		self::assertSame('SyncDelete', $feed['events'][3]['page']['tag']);
		self::assertNull($feed['events'][3]['document']);
		self::assertNull($this->engine->load_page('SyncDelete'));
	}

	public function test_rename_and_attachment_changes_emit_current_document_upserts(): void
	{
		$this->login_as('Admin');
		self::assertTrue($this->engine->rename_page('TestPage', 'RenamedPage'));
		self::assertTrue($this->engine->save_file([
			'page_id' => 2,
			'user_id' => 1,
			'file_name' => 'photo.png',
			'file_lang' => 'en',
			'file_description' => 'replacement',
			'file_size' => 2048,
			'picture_w' => 200,
			'picture_h' => 100,
			'file_ext' => 'png',
			'mime_type' => 'image/png',
			'file_hash' => 'fixed-hash',
		]));
		self::assertTrue($this->engine->remove_file(1));
		self::assertTrue($this->engine->restore_file(1));
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . "file SET file_description = 'direct edit' WHERE file_id = 1"
		);

		[, $feed] = $this->response(['sync' => 1, 'stream' => self::STREAM]);
		self::assertCount(5, $feed['events']);
		self::assertSame(['upsert', 'upsert', 'upsert', 'upsert', 'upsert'], array_column($feed['events'], 'change'));
		self::assertSame([2, 2, 2, 2, 2], array_map('intval', array_column(array_column($feed['events'], 'page'), 'page_id')));
		self::assertSame('RenamedPage', $feed['events'][0]['page']['tag']);
		self::assertSame('RenamedPage', $feed['events'][0]['document']['page']['tag']);
		self::assertSame('direct edit', $feed['events'][4]['document']['attachments'][0]['description']);
	}

	public function test_sync_byte_budget_preserves_event_progress(): void
	{
		$this->enlarge_pages();
		$this->login_as('Admin');
		$seen = [];
		$pages = [];
		$after = 0;
		$truncated = false;

		for ($iteration = 0; $iteration < 10; $iteration++)
		{
			[, $document] = $this->response(['sync' => 1, 'stream' => self::STREAM, 'limit' => 100, 'after' => $after]);
			self::assertLessThanOrEqual(
				4 * 1024 * 1024 + 16384,
				strlen(json_encode($document, JSON_THROW_ON_ERROR))
			);
			$seen = array_merge($seen, array_column($document['events'], 'event_id'));
			$pages = array_merge($pages, array_map('intval', array_column(array_column($document['events'], 'page'), 'page_id')));
			$after = $document['pagination']['next_after'];

			if ($after === null)
			{
				break;
			}

			$truncated = true;
		}

		self::assertTrue($truncated, 'A row-only limit did not exercise the byte budget.');
		self::assertCount(12, $seen);
		self::assertSame($seen, array_unique($seen));
		self::assertSame(range(1, 12), $pages);
	}

	public function test_oversized_sync_event_is_emitted_alone_without_stalling(): void
	{
		$prefix = $this->database->table_prefix;
		$this->database->sql_query("UPDATE {$prefix}page SET title = 'small event' WHERE page_id = 1");
		$this->database->sql_query(
			'UPDATE ' . $prefix . 'page SET body = ' .
			$this->database->q(str_repeat('x', 4 * 1024 * 1024 + 262144)) . ' WHERE page_id = 2'
		);
		$this->login_as('Admin');

		[, $first] = $this->response(['sync' => 1, 'stream' => self::STREAM, 'limit' => 100]);
		self::assertSame([1], array_map('intval', array_column(array_column($first['events'], 'page'), 'page_id')));
		$first_id = $first['pagination']['next_after'];
		self::assertNotNull($first_id);

		[, $second] = $this->response(['sync' => 1, 'stream' => self::STREAM, 'limit' => 100, 'after' => $first_id]);
		self::assertSame(2, $second['events'][0]['page']['page_id']);
		self::assertCount(1, $second['events']);
		$second_id = $second['pagination']['next_after'];
		self::assertNotNull($second_id);

		[, $last] = $this->response(['sync' => 1, 'stream' => self::STREAM, 'limit' => 100, 'after' => $second_id]);
		self::assertSame([], $last['events']);
		self::assertNull($last['pagination']['next_after']);
	}

	public function test_irrelevant_updates_and_revision_cleanup_emit_no_events(): void
	{
		$prefix = $this->database->table_prefix;
		$this->database->sql_query("UPDATE {$prefix}page SET hits = hits + 1, comments = comments + 1, files = files + 1 WHERE page_id = 2");
		$this->database->sql_query("UPDATE {$prefix}revision SET deleted = 1 WHERE revision_id = 2");

		$this->login_as('Admin');
		[, $checkpoint] = $this->response(['sync' => 1, 'latest' => 1]);
		self::assertSame(0, $checkpoint['sync']['cursor']);

		$this->database->sql_query("UPDATE {$prefix}page SET title = 'Relevant edit' WHERE page_id = 2");
		[, $checkpoint] = $this->response(['sync' => 1, 'latest' => 1]);
		self::assertGreaterThan(0, $checkpoint['sync']['cursor']);
		self::assertCount(1, (new MachineSync($this->engine))->events(0, 10)['rows']);
	}

	public function test_reset_rotates_stream_without_reusing_event_ids(): void
	{
		$this->login_as('Admin');
		$this->engine->save_page('BeforeReset', 'before', 'Before Reset');
		$previous = (new MachineSync($this->engine))->latest();
		self::assertGreaterThan(0, $previous);

		self::assertSame(self::NEXT_STREAM, MachineSync::reset($this->engine, self::NEXT_STREAM));
		self::assertSame(0, (new MachineSync($this->engine))->latest());

		[$status, $document] = $this->response(['sync' => 1, 'stream' => self::STREAM]);
		self::assertSame(409, $status);
		self::assertSame('resync_required', $document['error']);
		self::assertSame(self::NEXT_STREAM, $document['sync']['stream']);

		$this->engine->save_page('AfterReset', 'after', 'After Reset');
		self::assertGreaterThan($previous, (new MachineSync($this->engine))->latest());
		[, $feed] = $this->response(['sync' => 1, 'stream' => self::NEXT_STREAM]);
		self::assertSame('AfterReset', $feed['events'][0]['page']['tag']);
	}

	public function test_missing_or_invalid_stream_generation_is_unavailable(): void
	{
		$this->login_as('Admin');

		foreach (['', 'invalid'] as $stream)
		{
			$this->database->machine_sync_stream = $stream;
			[$status, $document] = $this->response(['sync' => 1, 'latest' => 1]);

			self::assertSame(503, $status);
			self::assertSame('sync_unavailable', $document['error']);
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
}
