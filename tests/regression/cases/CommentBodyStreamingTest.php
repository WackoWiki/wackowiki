<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

final class comment_query_database
{
	public string $table_prefix = 'w_';
	public array $queries = [];

	public function load_all(string $query, bool $docache = false): array
	{
		$this->queries[] = $query;

		return [];
	}

	public function limit(): string
	{
		return '';
	}
}

final class comment_query_engine extends Wacko
{
	public comment_query_database $database;

	public function __construct(comment_query_database $database)
	{
		$this->database = $database;
		$this->db = $database;
		$this->prefix = $database->table_prefix;
	}
}

final class comment_stream_database
{
	public int $comments_count = 10;
	public int $paragrafica = 1;
	public int $remove_onlyadmins = 0;
	public int $owners_can_remove_comments = 0;
	public int $source_handler = 0;
	public int $section_edit = 0;
}

final class comment_stream_engine extends Wacko
{
	public comment_stream_database $database;
	public regression_session $session;
	public array $events = [];
	public array $cached_comments = [];
	public array $metadata = [];
	public array $deleted_bodies = [];
	public int $format_exception_id = 0;
	public ?int $formatter_context = null;
	public ?int $restored_formatter_context = null;

	public function __construct()
	{
		$this->database = new comment_stream_database();
		$this->db = $this->database;
		$this->sess = $this->session = new regression_session();
		$this->sess->show_comments[7] = true;
		$this->page = [
			'page_id' => 7,
			'comments' => 3,
			'tag' => 'Parent',
		];
	}

	public function get_user_setting(string $setting, bool $guest = false): mixed
	{
		return match ($setting)
		{
			'comments_offset' => 0,
			'sorting_comments' => 0,
			'noid_protect' => false,
			default => null,
		};
	}

	public function _t(string $name, string|int $lang = ''): string
	{
		return $name;
	}

	public function get_user(): ?array
	{
		return null;
	}

	public function has_access(string $privilege, int|string|null $page_id = null, ?string $user_name = '', bool $use_parent = true, string $new_tag = '', bool $follow_comments = true): bool
	{
		return $privilege === 'read';
	}

	public function pagination(int|string|null $total, ?int $perpage = 10, string $_name = 'p', array|string|null $params = '', string $method = '', string $tag = ''): array
	{
		return ['offset' => 0, 'text' => ''];
	}

	public function load_comments(int $page_id, int $limit = 0, int $count = 30, int $sort = 0, bool $metadata_only = false, bool $deleted = false): ?array
	{
		$this->events[] = 'list:' . ($metadata_only ? 'metadata' : 'full');

		$this->metadata = [
			[
				'page_id' => 201,
				'owner_id' => 1,
				'user_id' => 1,
				'tag' => 'Comment/201',
				'title' => 'First',
				'created' => '2026-01-01 00:00:01',
				'modified' => '2026-01-01 00:00:01',
				'page_lang' => 'en',
				'user_name' => 'tester',
				'owner_name' => 'tester',
			],
			[
				'page_id' => 202,
				'owner_id' => 1,
				'user_id' => 1,
				'tag' => 'Comment/202',
				'title' => 'Second',
				'created' => '2026-01-01 00:00:02',
				'modified' => '2026-01-01 00:00:02',
				'page_lang' => 'en',
				'user_name' => 'tester',
				'owner_name' => 'tester',
			],
			[
				'page_id' => 203,
				'owner_id' => 1,
				'user_id' => 1,
				'tag' => 'Comment/203',
				'title' => 'Third',
				'created' => '2026-01-01 00:00:03',
				'modified' => '2026-01-01 00:00:03',
				'page_lang' => 'en',
				'user_name' => 'tester',
				'owner_name' => 'tester',
			],
		];

		return $this->metadata;
	}

	public function load_comment_body(int $page_id): ?array
	{
		$this->events[] = 'body:' . $page_id;

		return [
			'page_id' => $page_id,
			'body' => 'raw ' . $page_id,
			'body_r' => 'rendered ' . $page_id,
			'body_toc' => 'toc',
			'deleted' => in_array($page_id, $this->deleted_bodies, true) ? 1 : 0,
			'parent_deleted' => 0,
		];
	}

	public function cache_page(array $page, bool $metadata_only = false): void
	{
		$this->cached_comments[] = $page;
	}

	public function compile_body(string $body, int $page_id = 0, bool $paragrafica = false, bool $store = false): ?string
	{
		$this->events[] = 'compile:' . $page_id;

		return 'compiled';
	}

	public function format(string $text, string $formatter = 'wiki', array $options = []): string
	{
		$page_id = (int) str_replace('rendered ', '', $text);
		$this->events[] = 'format:' . $page_id;

		if ($page_id === $this->format_exception_id)
		{
			throw new RuntimeException('formatter failure');
		}

		return '<p>' . $text . '</p>';
	}

	public function set_formatter_context(?int $page_id): ?int
	{
		$previous = $this->formatter_context;
		$this->formatter_context = $page_id;

		return $previous;
	}

	public function reset_formatter_context(?int $page_id): void
	{
		$this->restored_formatter_context = $page_id;
		$this->formatter_context = $page_id;
	}

	public function href(string $method = '', ?string $tag = '', array|string|null $params = [], bool $addpage = false, string $anchor = '', bool $alter = true, bool $encode = true, bool $absolute = false): string
	{
		return '/' . $tag;
	}

	public function user_link(?string $user_name, bool $linking = true, bool $add_icon = true): string
	{
		return (string) $user_name;
	}

	public function is_admin(): bool
	{
		return false;
	}

	public function is_owner($page_id = null): bool
	{
		return false;
	}

	public function render_comments(regression_template $tpl): void
	{
		require dirname(__DIR__, 3) . '/src/handler/page/_comments.php';
	}
}

final class CommentBodyStreamingTest extends RegressionTestCase
{
	public function test_comment_list_query_omits_complete_bodies(): void
	{
		$database = new comment_query_database();
		$engine = new comment_query_engine($database);
		$engine->load_comments(7, 0, 10, 0, true);
		$query = $database->queries[0];

		self::assertStringNotContainsString('p.body,', $query);
		self::assertStringNotContainsString('p.body_r', $query);
		self::assertStringContainsString('p.page_id', $query);
		self::assertStringContainsString('LIMIT 10 OFFSET 0', $query);
	}

	public function test_comment_bodies_are_loaded_and_rendered_one_at_a_time(): void
	{
		$engine = new comment_stream_engine();
		$template = new regression_template();

		$engine->render_comments($template);

		self::assertSame(
			['list:metadata', 'body:201', 'format:201', 'body:202', 'format:202', 'body:203', 'format:203'],
			$engine->events
		);
		self::assertCount(3, $engine->cached_comments);
		self::assertArrayNotHasKey('body', $engine->cached_comments[0]);
		self::assertArrayNotHasKey('body_r', $engine->cached_comments[0]);
		self::assertArrayNotHasKey('body', $engine->metadata[0]);
		self::assertSame([], $template->committed_repeated);
	}

	public function test_deleted_comment_is_not_formatted_and_does_not_leave_stale_values(): void
	{
		$engine = new comment_stream_engine();
		$engine->deleted_bodies = [202];
		$template = new regression_template();

		$engine->render_comments($template);

		self::assertSame(
			['list:metadata', 'body:201', 'format:201', 'body:202', 'body:203', 'format:203'],
			$engine->events
		);
		self::assertNotContains('format:202', $engine->events);
		self::assertSame('Comment/203', $template->values['tag'] ?? null);
		self::assertSame([], $template->committed_repeated);
	}

	public function test_formatter_failure_restores_previous_context(): void
	{
		$engine = new comment_stream_engine();
		$engine->format_exception_id = 202;
		$engine->formatter_context = 55;
		$template = new regression_template();

		try {
			$engine->render_comments($template);
			self::fail('The formatter failure was not propagated.');
		}
		catch (RuntimeException $exception) {
			self::assertSame('formatter failure', $exception->getMessage());
		}

		self::assertSame(55, $engine->formatter_context);
		self::assertSame(55, $engine->restored_formatter_context);
	}
}
