<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

final class feed_query_database
{
	public string $table_prefix = 'w_';
	public int $list_count = 50;
	public array $queries = [];

	public function load_all(string $query, bool $docache = false): array
	{
		$this->queries[] = $query;

		return [];
	}

	public function load_single(string $query, bool $docache = false): ?array
	{
		$this->queries[] = $query;

		return [
			'page_id' => 42,
			'body' => 'raw',
			'body_r' => 'rendered',
			'body_toc' => '',
			'deleted' => 0,
			'parent_deleted' => 0,
		];
	}

	public function limit(): string
	{
		return '';
	}
}

final class feed_query_engine extends Wacko
{
	public feed_query_database $database;

	public function __construct(feed_query_database $database)
	{
		$this->database = $database;
		$this->db = $database;
		$this->prefix = $database->table_prefix;
	}

	public function get_user_setting(string $setting, bool $guest = false): mixed
	{
		return null;
	}

	public function cache_page(array $page, bool $metadata_only = false): void
	{
	}

	public function preload_acl(array $page_ids, ?array $privileges = ['read']): void
	{
	}
}

final class feed_test_database
{
	public string $language = 'en';
	public string $table_prefix = 'w_';
	public string $site_name = 'Test Site';
	public string $theme_url = '/theme/';
	public string $base_url = 'https://example.test/';
	public string $terms_page = '';
	public string $site_logo = '';
	public int $logo_width = 0;
	public int $logo_height = 0;

	/**
	 * A text of the configuration of the wiki.
	 *
	 * The contract of the settings of the production (src/class/settings.php).
	 *
	 * @param string	$key		The name of the key of the configuration.
	 * @param string	$default	The value when the key holds no text.
	 */
	public function get_string(string $key, string $default = ''): string
	{
		$value = property_exists($this, $key)? $this->{$key} : $default;

		return is_string($value)? $value : $default;
	}

	/**
	 * A number of the configuration of the wiki.
	 *
	 * The contract of the settings of the production (src/class/settings.php).
	 *
	 * @param string	$key		The name of the key of the configuration.
	 * @param int		$default	The value when the key holds no number.
	 */
	public function get_int(string $key, int $default = 0): int
	{
		$value = property_exists($this, $key)? $this->{$key} : $default;

		return is_numeric($value)? (int) $value : $default;
	}
}

final class feed_test_engine
{
	public feed_test_database $db;
	public string $tag = 'root';
	public array $context = [];
	public int $current_context = 0;
	public bool $canonical = false;
	public bool $static_feed = false;
	public array $body_loads = [];
	public int $compile_calls = 0;
	public int $throw_on_format_id = 0;

	public function __construct()
	{
		$this->db = new feed_test_database();
	}

	public function set_language(?string $lang, bool $set_translation = false, bool $get_translation = false, bool $update = false): ?string
	{
		return null;
	}

	public function load_comment_feed_candidates(int $limit = 100, string $tag = '', bool $deleted = false): ?array
	{
		$comments = [];

		for ($id = 1; $id <= 25; ++$id)
		{
			$comments[] = [
				'page_id' => $id,
				'comment_on_id' => $id,
				'tag' => 'Comment' . $id,
				'page_tag' => 'Parent',
				'title' => 'Comment ' . $id,
				'created' => '2026-01-01 00:00:' . str_pad((string) $id, 2, '0', STR_PAD_LEFT),
				'user_name' => 'tester',
			];
		}

		return $comments;
	}

	public function has_access(string $privilege, int|string|null $page_id = null, ?string $user_name = '', bool $use_parent = true, string $new_tag = '', bool $follow_comments = true): bool
	{
		return $page_id != 1;
	}

	public function load_comment_body(int $page_id): ?array
	{
		$this->body_loads[] = $page_id;

		return [
			'page_id' => $page_id,
			'body' => 'raw ' . $page_id,
			'body_r' => 'rendered ' . $page_id,
			'body_toc' => '',
			'deleted' => 0,
			'parent_deleted' => 0,
		];
	}

	public function compile_body(string $body, int $page_id = 0, bool $paragrafica = false, bool $store = false): ?string
	{
		$this->compile_calls++;

		return 'compiled ' . $body;
	}

	public function format(string $text, string $formatter = 'wiki', array $options = []): string
	{
		if ($this->throw_on_format_id && str_contains($text, (string) $this->throw_on_format_id))
		{
			throw new RuntimeException('format failure');
		}

		return 'formatted ' . $text;
	}

	public function href(string $method = '', ?string $tag = '', array|string|null $params = [], bool $addpage = false, string $anchor = '', bool $alter = true, bool $encode = true, bool $absolute = false): string
	{
		return '/Comment/' . $tag;
	}

	public function _t(string $name, string|int $lang = ''): string
	{
		return $name;
	}

	public function sql2time(string $text): int
	{
		return (int) strtotime($text);
	}
}

final class CommentFeedTest extends RegressionTestCase
{
	private ?string $feed_file = null;

	protected function tearDown(): void
	{
		if ($this->feed_file !== null)
		{
			@unlink($this->feed_file);
		}

		parent::tearDown();
	}

	public function test_feed_queries_separate_candidates_from_bodies(): void
	{
		$database = new feed_query_database();
		$engine = new feed_query_engine($database);
		$engine->load_comment_feed();
		$engine->load_comment_feed_candidates();
		$engine->load_comment_body(42);

		self::assertCount(3, $database->queries);
		$public_feed_query = $database->queries[0];
		$candidate_query = $database->queries[1];
		$body_query = $database->queries[2];

		self::assertStringContainsString('c.body, c.body_r', $public_feed_query);
		self::assertStringNotContainsString('c.body,', $candidate_query);
		self::assertStringNotContainsString('c.body_r', $candidate_query);
		self::assertStringContainsString('ORDER BY c.created DESC', $candidate_query);
		self::assertStringContainsString('LIMIT 50', $candidate_query);
		self::assertStringContainsString('c.body, c.body_r, c.body_toc', $body_query);
		self::assertStringContainsString('c.page_id = 42', $body_query);
		self::assertStringContainsString('p.deleted AS parent_deleted', $body_query);
	}

	public function test_feed_loads_only_accessible_bodies_and_restores_context(): void
	{
		$engine = new feed_test_engine();
		$feed = new Feed($engine);
		$this->feed_file = XML_DIR . '/' . $feed->xml_name('comments');
		@unlink($this->feed_file);

		$feed->comments();
		$xml = file_get_contents($this->feed_file);

		self::assertNotFalse($xml);
		self::assertSame(20, substr_count($xml, '<item>'));
		self::assertCount(20, $feed->engine->body_loads);
		self::assertNotContains(1, $feed->engine->body_loads);
		self::assertSame(range(2, 21), $feed->engine->body_loads);
		self::assertFalse($feed->engine->canonical);
		self::assertFalse($feed->engine->static_feed);
		self::assertSame('root', $feed->engine->tag);
		self::assertSame(0, $feed->engine->current_context);
		self::assertSame([], glob(XML_DIR . '/*.tmp.*') ?: []);
	}

	public function test_failed_feed_generation_preserves_published_feed_and_restores_context(): void
	{
		$engine = new feed_test_engine();
		$feed = new Feed($engine);
		$this->feed_file = XML_DIR . '/' . $feed->xml_name('comments');
		@unlink($this->feed_file);
		file_put_contents($this->feed_file, 'previous-valid-feed');

		$feed->engine->body_loads = [];
		$feed->engine->throw_on_format_id = 3;
		$feed->engine->tag = 'root';
		$feed->engine->current_context = 2;
		$feed->engine->context = [1 => 'one', 2 => 'two'];
		$previous_error_log = ini_get('error_log');
		$error_log = XML_DIR . '/feed-errors-' . getmypid() . '.log';
		ini_set('error_log', $error_log);

		try {
			$feed->comments();
		}
		finally {
			ini_set('error_log', $previous_error_log === false ? '' : $previous_error_log);
			@unlink($error_log);
		}

		self::assertSame('previous-valid-feed', file_get_contents($this->feed_file));
		self::assertSame('root', $feed->engine->tag);
		self::assertSame(2, $feed->engine->current_context);
		self::assertSame([1 => 'one', 2 => 'two'], $feed->engine->context);
		self::assertSame([], glob(XML_DIR . '/*.tmp.*') ?: []);
	}
}
