<?php

/**
 * Read-only machine export with revisioned clean Markdown and diagnostics.
 */
final class MachineExport
{
	private const FORMAT_VERSION = '1.0';
	private const COLLECTION_BYTE_BUDGET = 4 * 1024 * 1024;

	/** @var array<string, string>|null */
	private ?array $interwiki = null;

	public function __construct(private Wacko $engine)
	{
	}

	/**
	 * @return array{status: int, document: array<string, mixed>}
	 */
	public function page(string $tag, int $page_id = 0, ?int $revision_id = null): array
	{
		if ($revision_id !== null && $revision_id < 1)
		{
			return self::failure(400, 'invalid_revision');
		}

		if (!$this->mode_allowed())
		{
			return self::failure(403, 'forbidden');
		}

		$page = $this->engine->load_page($tag, $page_id, $revision_id, LOAD_NOCACHE, LOAD_ALL, false);

		// A private page and a page that does not exist have the same answer:
		// the export must not reveal the name of a page the visitor cannot read.
		if (!$page || !$this->page_available($page) || !$this->engine->has_access('read', Ut::integer($page['page_id'])))
		{
			return self::failure(404, 'not_found');
		}

		if ($revision_id !== null && !$this->revision_allowed(Ut::integer($page['page_id'])))
		{
			return self::failure(404, 'not_found');
		}

		return [
			'status' => 200,
			'document' => $this->document($page, $revision_id === null),
		];
	}

	/**
	 * Export one bounded slice of a cluster. The cursor follows the stable page
	 * ids of the underlying scan; inaccessible rows never become documents.
	 *
	 * @return array{status: int, document: array<string, mixed>}
	 */
	public function cluster(string $tag, int $limit = 50, int $after = 0): array
	{
		return $this->listing($tag, false, $limit, $after);
	}

	/**
	 * Take a full current-document snapshot, including readable comments.
	 *
	 * @return array{status: int, document: array<string, mixed>}
	 */
	public function snapshot(int $limit = 50, int $after = 0): array
	{
		return $this->listing(null, true, $limit, $after);
	}

	/**
	 * Search current pages and comments with the wiki's native full-text dialect.
	 * Results use stable page-id order rather than unstable relevance ordering.
	 *
	 * @return array{status: int, document: array<string, mixed>}
	 */
	public function search(string $query, string $scope, string $tag, int $limit = 50, int $after = 0): array
	{
		$query = trim($query);

		if ($limit < 1 || $limit > 100 || $after < 0)
		{
			return self::failure(400, 'invalid_pagination');
		}

		if ($query === '' || mb_strlen($query) > 200 || !in_array($scope, ['all', 'cluster'], true))
		{
			return self::failure(400, 'invalid_search');
		}

		if (!$this->mode_allowed())
		{
			return self::failure(403, 'forbidden');
		}

		$prefix = $this->engine->prefix;
		$fts_phrase = '"' . str_replace('"', '""', $query) . '"';
		$is_pgsql = $this->engine->db->db_driver === 'pgsql';
		$pg_vector = "to_tsvector('simple', coalesce(a.title, '') || ' ' || coalesce(a.body, ''))";
		$pg_query = 'websearch_to_tsquery(\'simple\', ' . $this->engine->db->q($query) . ')';
		$metadata =
			'lower(a.title) LIKE lower(' . $this->engine->db->q('%' . $query . '%') . ') ' .
			'OR lower(a.tag) LIKE lower(' . $this->engine->db->q('%' . $query . '%') . ') ' .
			'OR lower(a.description) LIKE lower(' . $this->engine->db->q('%' . $query . '%') . ') ' .
			'OR lower(a.keywords) LIKE lower(' . $this->engine->db->q('%' . $query . '%') . ')';
		$match = $is_pgsql
			? $pg_vector . ' @@ ' . $pg_query . ' OR ' . $metadata
			: ($this->engine->db->is_sqlite
				? $metadata . ' OR f.rowid IS NOT NULL'
				: 'MATCH (a.body) AGAINST (' . $this->engine->db->q($query) . ' IN BOOLEAN MODE) OR ' . $metadata);
		$selector =
			'FROM ' . $prefix . 'page a ' .
			'LEFT JOIN ' . $prefix . 'page b ON a.comment_on_id = b.page_id ' .
			($this->engine->db->is_sqlite
				? 'LEFT JOIN (SELECT rowid FROM ' . $prefix . 'page_fts WHERE ' . $prefix . 'page_fts MATCH ' .
					$this->engine->db->q($fts_phrase) . ') f ON a.page_id = f.rowid '
				: '') .
			'WHERE (' . $match . ') ' .
				'AND a.deleted <> 1 ' .
				'AND (a.comment_on_id = 0 OR (b.page_id IS NOT NULL AND b.deleted <> 1)) ' .
				($scope === 'cluster'
					? 'AND (a.tag = ' . $this->engine->db->q($tag) . ' ' .
						'OR a.tag LIKE ' . $this->engine->db->q($tag . '/%') . ' ' .
						'OR b.tag = ' . $this->engine->db->q($tag) . ' ' .
						'OR b.tag LIKE ' . $this->engine->db->q($tag . '/%') . ') '
					: '') .
				'AND a.page_id > ' . $after . ' ';
		$rows = $this->engine->db->load_all(
			'SELECT a.page_id ' . $selector . 'ORDER BY a.page_id ASC LIMIT ' . ($limit + 1)
		);

		return $this->collection($rows, $limit, $after, ['search' => $query, 'scope' => $scope]);
	}

	/**
	 * Read the administrator-only update/deletion stream.
	 *
	 * @return array{status: int, document: array<string, mixed>}
	 */
	public function sync(int $after, int $limit, bool $checkpoint, ?string $stream): array
	{
		if ($limit < 1 || $limit > 100 || $after < 0)
		{
			return self::failure(400, 'invalid_pagination');
		}

		if (!$this->mode_allowed() || !$this->engine->is_admin())
		{
			return self::failure(403, 'forbidden');
		}

		$repository = new MachineSync($this->engine);
		$state = $repository->state();

		if ($state['stream'] === '')
		{
			return self::failure(503, 'sync_unavailable');
		}

		if ($checkpoint)
		{
			return [
				'status' => 200,
				'document' => [
					'format_version' => self::FORMAT_VERSION,
					'sync' => $state + ['latest' => $state['cursor']],
					'events' => [],
				],
			];
		}

		if ($stream === null || !hash_equals($state['stream'], $stream) || $after > $state['cursor'])
		{
			return [
				'status' => 409,
				'document' => [
					'format_version' => self::FORMAT_VERSION,
					'error' => 'resync_required',
					'sync' => $state + ['latest' => $state['cursor']],
				],
			];
		}

		$batch = $repository->events($after, $limit, $state['cursor']);
		$rows = $batch['rows'];
		$events = [];
		$cursor = $after;
		$bytes = 0;
		$truncated = false;

		foreach ($rows as $row)
		{
			$event_id = Ut::integer($row['event_id']);
			$change = Ut::text($row['kind']);
			$event = [
				'event_id' => $event_id,
				'change' => $change,
				'page' => [
					'page_id' => Ut::integer($row['page_id']),
					'tag' => Ut::text($row['tag']),
					'version_id' => Ut::integer($row['version_id']),
					'comment_on_id' => Ut::integer($row['comment_on_id']),
				],
				'created' => Ut::text($row['created']),
				'superseded' => false,
				'document' => null,
			];

			if ($change === 'upsert')
			{
				$result = $this->page('', Ut::integer($row['page_id']));
				$document = $result['status'] === 200 ? $result['document'] : null;
				$document_page = is_array($document) ? Ut::array($document['page'] ?? []) : [];
				$event['superseded'] = true;

				if (is_array($document)
					&& Ut::text($document_page['tag'] ?? '') === Ut::text($row['tag'])
					&& Ut::integer($document_page['version_id'] ?? null) === Ut::integer($row['version_id']))
				{
					$event['superseded'] = false;
					$event['document'] = $document;
				}
			}

			$size = $this->response_size($event);

			if ($events && $bytes + $size > self::COLLECTION_BYTE_BUDGET)
			{
				$truncated = true;
				break;
			}

			$events[] = $event;
			$bytes += $size;
			$cursor = $event_id;

			if ($bytes > self::COLLECTION_BYTE_BUDGET)
			{
				$truncated = true;
				break;
			}
		}

		$next_after = ($truncated || $batch['has_more']) && $cursor > $after ? $cursor : null;

		return [
			'status' => 200,
			'document' => [
				'format_version' => self::FORMAT_VERSION,
				'sync' => [
					'stream' => $state['stream'],
					'cursor' => $cursor,
					'latest' => $state['cursor'],
				],
				'pagination' => [
					'limit' => $limit,
					'after' => $after,
					'returned' => count($events),
					'next_after' => $next_after,
				],
				'events' => $events,
			],
		];
	}

	/**
	 * @return array{status: int, document: array<string, mixed>}
	 */
	private function listing(?string $tag, bool $comments, int $limit, int $after): array
	{
		if ($limit < 1 || $limit > 100 || $after < 0)
		{
			return self::failure(400, 'invalid_pagination');
		}

		if (!$this->mode_allowed())
		{
			return self::failure(403, 'forbidden');
		}

		$prefix = $this->engine->prefix;
		$rows = $this->engine->db->load_all(
			'SELECT page_id FROM ' . $prefix . 'page ' .
			'WHERE page_id > ' . $after . ' AND deleted <> 1 ' .
				($comments ? '' : 'AND comment_on_id = 0 ') .
				($tag !== null
					? 'AND (tag = ' . $this->engine->db->q($tag) . ' OR tag LIKE ' . $this->engine->db->q($tag . '/%') . ') '
					: '') .
			'ORDER BY page_id ASC LIMIT ' . ($limit + 1)
		);

		return $this->collection($rows, $limit, $after);
	}

	/**
	 * Convert one bounded row slice into documents without exposing a count of
	 * inaccessible rows. The continuation follows scanned ids, not visible ones.
	 *
	 * @param list<array<string, mixed>> $rows
	 * @param array<string, mixed> $metadata
	 * @return array{status: int, document: array<string, mixed>}
	 */
	private function collection(array $rows, int $limit, int $after, array $metadata = []): array
	{
		$has_more = count($rows) > $limit;
		$rows = array_slice($rows, 0, $limit);
		$items = [];
		$bytes = 0;
		$cursor = $after;
		$truncated = false;

		foreach ($rows as $row)
		{
			$result = $this->page('', Ut::integer($row['page_id']));

			if ($result['status'] !== 200)
			{
				$cursor = Ut::integer($row['page_id']);
				continue;
			}

			$size = $this->response_size($result['document']);

			if ($items && $bytes + $size > self::COLLECTION_BYTE_BUDGET)
			{
				$truncated = true;
				break;
			}

			$items[] = $result['document'];
			$bytes += $size;
			$cursor = Ut::integer($row['page_id']);

			if ($bytes > self::COLLECTION_BYTE_BUDGET)
			{
				$truncated = true;
				break;
			}
		}

		$next_after = ($truncated || $has_more) && $cursor > $after ? $cursor : null;

		return [
			'status' => 200,
			'document' => array_merge(
				['format_version' => self::FORMAT_VERSION],
				$metadata,
				[
					'pagination' => [
						'limit' => $limit,
						'after' => $after,
						'returned' => count($items),
						'next_after' => $next_after,
					],
					'items' => $items,
				]
			),
		];
	}

	/**
	 * Measure the JSON representation used by the HTTP response.
	 *
	 * @param array<string, mixed> $value
	 */
	private function response_size(array $value): int
	{
		return strlen(json_encode(
			$value,
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
		));
	}

	/**
	 * @return array{status: int, document: array{format_version: string, error: string}}
	 */
	public static function failure(int $status, string $reason): array
	{
		return [
			'status' => $status,
			'document' => [
				'format_version' => self::FORMAT_VERSION,
				'error' => $reason,
			],
		];
	}

	/**
	 * @param array<string, mixed> $page
	 * @return array<string, mixed>
	 */
	private function document(array $page, bool $latest): array
	{
		$converted = (new MarkdownConverter([
			'base_url' => $this->engine->db->base_url,
			'tag' => Ut::text($page['tag']),
			'interwiki' => $this->interwiki(),
			// The converter recognizes raw HTML only in this mode. It omits the
			// region and records the loss; the machine profile never renders it.
			'allow_rawhtml' => true,
		]))->convert(Ut::text($page['body']));

		$document = [
			'format_version' => self::FORMAT_VERSION,
			'page' => [
				'page_id' => Ut::integer($page['page_id']),
				'tag' => Ut::text($page['tag']),
				'title' => Ut::text($page['title']),
				'language' => Ut::text(($page['page_lang'] ?? '')),
				'created' => Ut::text($page['created']),
				'modified' => Ut::text($page['modified']),
				'revision_id' => isset($page['revision_id']) ? Ut::integer($page['revision_id']) : null,
				'version_id' => Ut::integer($page['version_id']),
				'latest' => $latest,
				'comment_on_id' => Ut::integer($page['comment_on_id']),
			],
			'markdown' => $converted['markdown'],
			'diagnostics' => $converted['diagnostics'],
			'attachments' => $this->attachments(Ut::integer($page['page_id']), Ut::text($page['tag'])),
		];
		$json = json_encode(
			$document,
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
		);
		$document['content_token'] = hash('sha256', $json);

		return $document;
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	private function attachments(int $page_id, string $tag): array
	{
		$rows = $this->engine->db->load_all(
			'SELECT file_id, page_id, file_name, file_ext, file_lang, file_description, ' .
				'created, modified, file_size, picture_w, picture_h, mime_type ' .
			'FROM ' . $this->engine->prefix . 'file ' .
			'WHERE page_id = ' . $page_id . ' AND deleted <> 1 ORDER BY file_id ASC'
		);
		$attachments = [];

		foreach ($rows as $file)
		{
			$attachments[] = [
				'file_id' => Ut::integer($file['file_id']),
				'page_id' => Ut::integer($file['page_id']),
				'name' => Ut::text($file['file_name']),
				'extension' => Ut::text($file['file_ext']),
				'language' => Ut::text($file['file_lang']),
				'description' => Ut::text($file['file_description']),
				'mime_type' => Ut::text($file['mime_type']),
				'size' => Ut::integer($file['file_size']),
				'width' => Ut::integer($file['picture_w']),
				'height' => Ut::integer($file['picture_h']),
				'created' => Ut::text($file['created']),
				'modified' => Ut::text($file['modified']),
				'metadata_url' => Ut::amp_decode($this->engine->href(
					'filemeta', $tag, ['m' => 'show', 'file_id' => Ut::integer($file['file_id'])], false, '', true, true, true
				)),
				'download_url' => Ut::amp_decode($this->engine->href(
					'file', $tag, ['get' => $file['file_name']], false, '', true, true, true
				)),
			];
		}

		return $attachments;
	}

	/**
	 * A comment is unavailable when any page in its parent chain is missing,
	 * deleted or cyclic. Read ACL inheritance alone cannot answer this after a
	 * parent row has been removed.
	 *
	 * @param array<string, mixed> $page
	 */
	private function page_available(array $page): bool
	{
		$parent_id = Ut::integer(($page['comment_on_id'] ?? 0));
		$seen = [];

		while ($parent_id > 0)
		{
			if (isset($seen[$parent_id]))
			{
				return false;
			}

			$seen[$parent_id] = true;
			$parent = $this->engine->db->load_single(
				'SELECT page_id, comment_on_id, deleted FROM ' . $this->engine->prefix . 'page ' .
				'WHERE page_id = ' . $parent_id . ' LIMIT 1'
			);

			if (!$parent || Ut::integer($parent['deleted']) === 1)
			{
				return false;
			}

			$parent_id = Ut::integer($parent['comment_on_id']);
		}

		return true;
	}

	private function revision_allowed(int $page_id): bool
	{
		if ($this->engine->is_admin())
		{
			return true;
		}

		$mode = (int) $this->engine->db->hide_revisions;

		return !($mode === 1 && !$this->engine->get_user())
			&& !($mode === 2 && !$this->engine->is_owner($page_id));
	}

	private function mode_allowed(): bool
	{
		$mode = (int) $this->engine->db->export_handler;

		return $mode === 1 || ($mode === 2 && $this->engine->get_user());
	}

	/**
	 * @return array<string, string>
	 */
	private function interwiki(): array
	{
		if ($this->interwiki !== null)
		{
			return $this->interwiki;
		}

		$path = Ut::file_path(CONFIG_DIR, 'interwiki.conf');
		$lines = is_file($path) ? file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : false;
		$this->interwiki = [];

		foreach ($lines ?: [] as $line)
		{
			$line = trim($line);

			if ($line === '' || ctype_punct($line[0]))
			{
				continue;
			}

			$parts = preg_split('/\s+/', $line, 2);

			if (is_array($parts) && count($parts) === 2)
			{
				$this->interwiki[mb_strtolower($parts[0])] = $parts[1];
			}
		}

		return $this->interwiki;
	}
}
