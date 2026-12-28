<?php

/**
 * Durable current-document events for machine export synchronization.
 *
 * Row triggers capture page and attachment changes atomically, including direct
 * maintenance and extension writes. The feed is an administration operation:
 * tombstones retain the page name after the page and its ACL rows are purged.
 */
final class MachineSync
{
	public function __construct(private Wacko $engine)
	{
	}

	/**
	 * Read one bounded event batch in durable cursor order.
	 *
	 * @return array{rows: list<array<string, mixed>>, has_more: bool}
	 */
	public function events(int $after, int $limit, ?int $until = null): array
	{
		$rows = $this->engine->db->load_all(
			'SELECT event_id, page_id, kind, tag, version_id, comment_on_id, created ' .
			'FROM ' . $this->engine->prefix . 'machine_event ' .
			'WHERE event_id > ' . $after . ' ' .
				($until !== null ? 'AND event_id <= ' . $until . ' ' : '') .
			'ORDER BY event_id ASC LIMIT ' . ($limit + 1)
		);
		$has_more = count($rows) > $limit;

		return [
			'rows' => array_slice($rows, 0, $limit),
			'has_more' => $has_more,
		];
	}

	/**
	 * The event id a new indexer can checkpoint before taking its snapshot.
	 */
	public function latest(): int
	{
		$row = $this->engine->db->load_single(
			'SELECT COALESCE(MAX(event_id), 0) AS cursor FROM ' . $this->engine->prefix . 'machine_event'
		);

		return Ut::integer($row['cursor'] ?? 0);
	}

	/**
	 * The current stream generation and its latest event id.
	 *
	 * @return array{stream: string, cursor: int}
	 */
	public function state(): array
	{
		$stream = $this->engine->db->get_string('machine_sync_stream');

		return [
			'stream' => preg_match('/^[0-9a-f]{32}$/', $stream) ? $stream : '',
			'cursor' => $this->latest(),
		];
	}

	/**
	 * Rotate the stream after a full restore. Events of the old generation are
	 * removed without resetting the event identity, and every old cursor must
	 * take a new snapshot instead of silently accepting a different history.
	 *
	 * Tests pass a fixed stream id; production generates a cryptographically
	 * random one. Updating the generation first is failure-safe: if deleting
	 * old events fails, the new generation can replay them rather than losing
	 * the old generation's history.
	 */
	public static function reset(Wacko $engine, ?string $stream = null): string
	{
		$stream ??= bin2hex(random_bytes(16));

		if (!preg_match('/^[0-9a-f]{32}$/', $stream))
		{
			throw new InvalidArgumentException('The machine synchronization stream must be 32 lowercase hexadecimal characters.');
		}

		$engine->db->set('machine_sync_stream', $stream);
		$engine->db->sql_query('DELETE FROM ' . $engine->prefix . 'machine_event');

		return $stream;
	}
}
