<?php

/**
 * Read-only machine export with revisioned clean Markdown and diagnostics.
 */
final class MachineExport
{
	private const FORMAT_VERSION = '1.0';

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
		if (!$page || !$this->engine->has_access('read', (int) $page['page_id']))
		{
			return self::failure(404, 'not_found');
		}

		if ($revision_id !== null && !$this->revision_allowed((int) $page['page_id']))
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
			'WHERE (tag = ' . $this->engine->db->q($tag) . ' OR tag LIKE ' . $this->engine->db->q($tag . '/%') . ') ' .
				'AND comment_on_id = 0 AND deleted <> 1 AND page_id > ' . $after . ' ' .
			'ORDER BY page_id ASC LIMIT ' . ($limit + 1)
		);
		$has_more = count($rows) > $limit;
		$rows = array_slice($rows, 0, $limit);
		$items = [];

		foreach ($rows as $row)
		{
			$result = $this->page('', (int) $row['page_id']);

			if ($result['status'] === 200)
			{
				$items[] = $result['document'];
			}
		}

		$next_after = null;

		if ($has_more && $rows)
		{
			$next_after = (int) $rows[array_key_last($rows)]['page_id'];
		}

		return [
			'status' => 200,
			'document' => [
				'format_version' => self::FORMAT_VERSION,
				'pagination' => [
					'limit' => $limit,
					'after' => $after,
					'returned' => count($items),
					'next_after' => $next_after,
				],
				'items' => $items,
			],
		];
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
			'tag' => $page['tag'],
			'interwiki' => $this->interwiki(),
			// The converter recognizes raw HTML only in this mode. It omits the
			// region and records the loss; the machine profile never renders it.
			'allow_rawhtml' => true,
		]))->convert((string) $page['body']);

		$document = [
			'format_version' => self::FORMAT_VERSION,
			'page' => [
				'page_id' => (int) $page['page_id'],
				'tag' => (string) $page['tag'],
				'title' => (string) $page['title'],
				'language' => (string) ($page['page_lang'] ?? ''),
				'created' => (string) $page['created'],
				'modified' => (string) $page['modified'],
				'revision_id' => isset($page['revision_id']) ? (int) $page['revision_id'] : null,
				'version_id' => (int) $page['version_id'],
				'latest' => $latest,
				'comment_on_id' => (int) $page['comment_on_id'],
			],
			'markdown' => $converted['markdown'],
			'diagnostics' => $converted['diagnostics'],
			'attachments' => $this->attachments((int) $page['page_id'], (string) $page['tag']),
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
				'file_id' => (int) $file['file_id'],
				'page_id' => (int) $file['page_id'],
				'name' => (string) $file['file_name'],
				'extension' => (string) $file['file_ext'],
				'language' => (string) $file['file_lang'],
				'description' => (string) $file['file_description'],
				'mime_type' => (string) $file['mime_type'],
				'size' => (int) $file['file_size'],
				'width' => (int) $file['picture_w'],
				'height' => (int) $file['picture_h'],
				'created' => (string) $file['created'],
				'modified' => (string) $file['modified'],
				'metadata_url' => Ut::amp_decode($this->engine->href(
					'filemeta', $tag, ['m' => 'show', 'file_id' => (int) $file['file_id']], false, '', true, true, true
				)),
				'download_url' => Ut::amp_decode($this->engine->href(
					'file', $tag, ['get' => $file['file_name']], false, '', true, true, true
				)),
			];
		}

		return $attachments;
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
