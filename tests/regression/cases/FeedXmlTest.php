<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

final class feed_xml_database
{
	public string $language = 'en';
	public string $table_prefix = 'w_';
	public string $site_name = 'Site & <Wiki> "Main"';
	public string $theme_url = 'https://example.test/theme/?a=1&b="quoted"';
	public string $base_url = 'https://example.test/base?x=1&amp;y=2&z="quote"';
	public string $base_path = '/wiki/';
	public string $terms_page = 'Terms & <Conditions>';
	public string $site_logo = 'logo & "quoted".png';
	public int $logo_width = 16;
	public int $logo_height = 16;
	public int $hide_locked = 1;
	public string $xml_changes_link = '1';
	public int $default_diff_mode = 0;
	public string $news_cluster = 'News';
	public string $news_levels = '/.+/';
	public string $search_page = 'Search & <Find>';
	public int $xml_sitemap_gz = 0;
	public string $db_driver = 'sqlite';
	public array $pages = [];
	public array $queries = [];

	public function get_string(string $key, string $default = ''): string
	{
		$value = property_exists($this, $key) ? $this->{$key} : $default;

		return is_string($value) ? $value : $default;
	}

	public function get_int(string $key, int $default = 0): int
	{
		$value = property_exists($this, $key) ? $this->{$key} : $default;

		return is_numeric($value) ? (int) $value : $default;
	}

	public function load_all(string $query, bool $docache = false): array
	{
		$this->queries[] = $query;

		return $this->pages;
	}

	public function regexp(string $field, string $pattern): string
	{
		return $field . ' REGEXP ' . $pattern;
	}

	public function binary(): string
	{
		return 'BLOB';
	}
}

final class feed_xml_engine
{
	public feed_xml_database $db;
	public string $tag = 'Root';
	public array $context = [];
	public int $current_context = 0;
	public bool $canonical = false;
	public bool $static_feed = false;
	public bool $allow_access = true;
	public bool $throw_on_load_changed = false;
	public bool $throw_on_format = false;
	public array $time_inputs = [];
	public string $formatted_text = "HTML <b>&</b> ]]> \x01\xF0\x28\x8C\x28 tail";

	public function __construct(feed_xml_database $database)
	{
		$this->db = $database;
	}

	public function set_language(?string $lang, bool $set_translation = false, bool $get_translation = false, bool $update = false): ?string
	{
		return null;
	}

	public function load_changed(): array
	{
		if ($this->throw_on_load_changed)
		{
			throw new RuntimeException('changes failure');
		}

		return [$this->db->pages, null];
	}

	public function has_access(string $privilege, int|string|null $page_id = null, ?string $user_name = '', bool $use_parent = true, string $new_tag = '', bool $follow_comments = true): bool
	{
		return $this->allow_access;
	}

	public function href(string $method = '', ?string $tag = '', array|string|null $params = [], bool $addpage = false, string $anchor = '', bool $alter = true, bool $encode = true, bool $absolute = false): string
	{
		return 'https://example.test/' . ($method !== '' ? $method . '/' : '') . Ut::text($tag) . '?a=1&amp;b=2&c="quoted"';
	}

	public function _t(string $name, string|int $lang = ''): string
	{
		return '[' . $name . '] & <text> "quote"';
	}

	public function sql2time(string $text): int
	{
		$this->time_inputs[] = $text;

		return (int) strtotime($text);
	}

	public function preload_categories(array $object_ids, int $object_type): void
	{
	}

	public function preload_file_links(array $page_ids): void
	{
	}

	public function load_categories(int $object_id, int $object_type, bool $use_cache = true): array
	{
		return [['category' => 'Category & <One> "quote"']];
	}

	public function compile_body(string $body, int $page_id = 0, bool $paragrafica = false, bool $store = false): ?string
	{
		return $body;
	}

	public function format(string $text, string $formatter = 'wiki', array $options = []): string
	{
		if ($this->throw_on_format)
		{
			throw new RuntimeException('format failure');
		}

		return $this->formatted_text;
	}

	public function load_comment_feed_candidates(int $limit = 100, string $tag = '', bool $deleted = false): ?array
	{
		return [[
			'page_id' => 101,
			'comment_on_id' => 2,
			'tag' => 'Comment & <1>',
			'page_tag' => 'Parent & <Page>',
			'title' => 'Comment & <Title> "quote"',
			'created' => '2026-01-02 03:04:05',
			'user_name' => 'User & <Name>',
		]];
	}

	public function load_comment_body(int $page_id): ?array
	{
		return [
			'page_id' => $page_id,
			'body' => 'raw',
			'body_r' => 'rendered',
			'body_toc' => '',
			'deleted' => 0,
			'parent_deleted' => 0,
		];
	}

	public function cache_page(array $page, bool $metadata_only = false): void
	{
	}

	public function get_favicon(): string
	{
		return 'https://example.test/favicon.ico?a=1&amp;b=2&c=<icon>';
	}
}

final class feed_xml_failing_feed extends Feed
{
	protected function write_chunk($file, string $data): void
	{
		fwrite($file, 'partial');
		throw new RuntimeException('injected write failure');
	}
}

final class FeedXmlTest extends RegressionTestCase
{
	private feed_xml_database $database;
	private feed_xml_engine $engine;
	private Feed $feed;
	private array $files = [];

	protected function setUp(): void
	{
		parent::setUp();

		$this->database = new feed_xml_database();
		$this->database->pages = [[
			'page_id' => 2,
			'owner_id' => 2,
			'user_id' => 2,
			'revision_id' => 7,
			'tag' => 'News/A&B <One> "quote"',
			'title' => 'Title & <One> "quote"',
			'created' => '2026-01-02 03:04:05',
			'modified' => '2026-01-02 03:04:05',
			'body' => 'raw',
			'body_r' => 'rendered',
			'comments' => 2,
			'page_lang' => 'en',
			'user_name' => 'User & <Name>',
			'edit_note' => 'Note ]]> & <tag> "quote"',
		]];

		$this->engine = new feed_xml_engine($this->database);
		$this->feed = new Feed($this->engine);

		foreach (['changes', 'news', 'comments'] as $kind)
		{
			$this->files[] = XML_DIR . '/' . $this->feed->xml_name($kind);
		}

		$this->files[] = XML_DIR . '/' . SITEMAP_XML;
		$this->files[] = XML_DIR . '/opensearch.xml';

		foreach ($this->files as $file)
		{
			@unlink($file);
		}
	}

	protected function tearDown(): void
	{
		foreach ($this->files as $file)
		{
			@unlink($file);

			foreach (glob($file . '.tmp.*') ?: [] as $temporary)
			{
				@unlink($temporary);
			}
		}

		parent::tearDown();
	}

	public function test_feed_header_escapes_configuration_and_translations(): void
	{
		$document = $this->parse_xml($this->feed->feed_header('ChangesXML', 'ChangesXMLTitle') . '</channel></rss>');

		self::assertSame($this->database->site_name . $this->engine->_t('ChangesXMLTitle'), $this->node_text($document, '/rss/channel/title'));
		self::assertSame($this->raw_url($this->database->base_url), $this->node_text($document, '/rss/channel/link'));
		self::assertSame($this->engine->_t('ChangesXML') . $this->database->site_name, $this->node_text($document, '/rss/channel/description'));
		self::assertSame($this->raw_url($this->engine->href('', $this->database->terms_page)), $this->node_text($document, '/rss/channel/copyright'));
		self::assertSame($this->database->site_name . $this->engine->_t('ChangesXMLTitle'), $this->node_text($document, '/rss/channel/image/title'));
		self::assertSame($this->raw_url($this->database->base_url . Ut::file_path(IMAGE_DIR, $this->database->site_logo)), $this->node_text($document, '/rss/channel/image/url'));
	}

	public function test_changes_feed_escapes_page_user_note_and_links(): void
	{
		$this->feed->changes();

		$document = $this->parse_xml_file(XML_DIR . '/' . $this->feed->xml_name('changes'));
		$page = $this->database->pages[0];
		$description = $page['modified'] . ' ' . $this->engine->_t('By') . ' ' . $page['user_name'] . ' [' . $page['edit_note'] . ']';

		self::assertSame($page['tag'], $this->node_text($document, '/rss/channel/item/title'));
		self::assertSame($this->raw_url($this->engine->href('diff', $page['tag'])), $this->node_text($document, '/rss/channel/item/link'));
		self::assertSame($this->raw_url($this->engine->href('', $page['tag'])), $this->node_text($document, '/rss/channel/item/guid'));
		self::assertSame($description, $this->node_text($document, '/rss/channel/item/description'));
		self::assertFalse($this->engine->canonical);
	}

	public function test_news_feed_escapes_fields_and_preserves_cdata(): void
	{
		$this->feed->feed();

		$file = XML_DIR . '/' . $this->feed->xml_name('news');
		$document = $this->parse_xml_file($file);
		$page = $this->database->pages[0];
		$description = $this->node_text($document, '/rss/channel/item/description');

		self::assertSame($page['title'], $this->node_text($document, '/rss/channel/item/title'));
		self::assertSame($this->raw_url($this->engine->href('', $page['tag'])), $this->node_text($document, '/rss/channel/item/link'));
		self::assertSame('Category & <One> "quote"', $this->node_text($document, '/rss/channel/item/category'));
		self::assertSame('2', $this->node_text($document, '/rss/channel/item/slash:comments', ['slash' => 'http://purl.org/rss/1.0/modules/slash/']));
		self::assertStringContainsString('HTML <b>&</b> ]]> ', $description);
		self::assertStringNotContainsString("\x01", $description);
		self::assertStringContainsString(']]]]><![CDATA[>', (string) file_get_contents($file));
		self::assertFalse($this->engine->canonical);
		self::assertFalse($this->engine->static_feed);
		self::assertSame(0, $this->engine->current_context);
	}

	public function test_comment_feed_escapes_fields_and_preserves_cdata(): void
	{
		$this->feed->comments();

		$document = $this->parse_xml_file(XML_DIR . '/' . $this->feed->xml_name('comments'));
		$title = 'Comment & <Title> "quote" ' . $this->engine->_t('From') . ' User & <Name>';
		$description = $this->node_text($document, '/rss/channel/item/description');

		self::assertSame($title, $this->node_text($document, '/rss/channel/item/title'));
		self::assertSame($this->raw_url($this->engine->href('', 'Comment & <1>')), $this->node_text($document, '/rss/channel/item/link'));
		self::assertSame('User & <Name>', $this->node_text($document, '/rss/channel/item/dc:creator', ['dc' => 'http://purl.org/dc/elements/1.1/']));
		self::assertStringContainsString('HTML <b>&</b> ]]> ', $description);
		self::assertStringNotContainsString("\x01", $description);
	}

	public function test_sitemap_and_opensearch_are_well_formed(): void
	{
		$this->feed->site_map();
		$sitemap = $this->parse_xml_file(XML_DIR . '/' . SITEMAP_XML);
		$page = $this->database->pages[0];

		self::assertSame($this->raw_url($this->engine->href('', $page['tag'])), $this->node_text($sitemap, '/sm:urlset/sm:url/sm:loc', ['sm' => 'http://www.sitemaps.org/schemas/sitemap/0.9']));
		self::assertSame('2026-01-02', $this->node_text($sitemap, '/sm:urlset/sm:url/sm:lastmod', ['sm' => 'http://www.sitemaps.org/schemas/sitemap/0.9']));
		self::assertStringContainsString("a.privilege = 'read' AND a.list = '*'", $this->database->queries[0]);
		self::assertStringContainsString('p.deleted <> 1', $this->database->queries[0]);

		$this->feed->open_search();
		$opensearch = $this->parse_xml_file(XML_DIR . '/opensearch.xml');
		$namespaces = ['os' => 'http://a9.com/-/spec/opensearch/1.1/'];
		$template = $this->engine->href('', $this->database->search_page) . '?phrase={searchTerms}';

		self::assertSame($this->database->site_name, $this->node_text($opensearch, '/os:OpenSearchDescription/os:ShortName', $namespaces));
		self::assertSame($this->raw_url($this->engine->get_favicon()), $this->node_text($opensearch, '/os:OpenSearchDescription/os:Image', $namespaces));
		self::assertSame($this->raw_url($template), $this->xpath($opensearch, $namespaces)->evaluate('string(/os:OpenSearchDescription/os:Url/@template)'));
		self::assertFalse($this->engine->canonical);
	}

	public function test_sitemap_uses_postgresql_collation(): void
	{
		$this->database->db_driver = 'pgsql';
		$this->database->pages = [];

		$this->feed->site_map();

		self::assertStringContainsString('p.tag COLLATE "C"', $this->database->queries[0]);
		self::assertStringNotContainsString('CAST(p.tag AS', $this->database->queries[0]);
	}

	public function test_feed_dates_are_read_through_core_clock(): void
	{
		$this->feed->changes();
		$this->feed->feed();
		$this->feed->comments();
		$this->feed->site_map();

		self::assertSame(array_fill(0, 4, '2026-01-02 03:04:05'), $this->engine->time_inputs);
	}

	public function test_failed_changes_feed_preserves_publication_and_caller_state(): void
	{
		$file = XML_DIR . '/' . $this->feed->xml_name('changes');
		file_put_contents($file, 'previous-valid-feed');
		$this->engine->throw_on_load_changed = true;
		$this->engine->canonical = true;

		$this->without_feed_error_output(fn() => $this->feed->changes());

		self::assertSame('previous-valid-feed', file_get_contents($file));
		self::assertTrue($this->engine->canonical);
		self::assertSame([], glob($file . '.tmp.*') ?: []);
	}

	public function test_failed_news_feed_preserves_publication_and_caller_state(): void
	{
		$file = XML_DIR . '/' . $this->feed->xml_name('news');
		file_put_contents($file, 'previous-valid-feed');
		$this->engine->throw_on_format = true;
		$this->engine->canonical = true;
		$this->engine->static_feed = false;
		$this->engine->current_context = 2;
		$this->engine->context = [1 => 'one', 2 => 'two'];

		$this->without_feed_error_output(fn() => $this->feed->feed());

		self::assertSame('previous-valid-feed', file_get_contents($file));
		self::assertTrue($this->engine->canonical);
		self::assertFalse($this->engine->static_feed);
		self::assertSame(2, $this->engine->current_context);
		self::assertSame([1 => 'one', 2 => 'two'], $this->engine->context);
		self::assertSame([], glob($file . '.tmp.*') ?: []);
	}

	public function test_failed_comment_feed_restores_preexisting_flags(): void
	{
		$file = XML_DIR . '/' . $this->feed->xml_name('comments');
		file_put_contents($file, 'previous-valid-feed');
		$this->engine->throw_on_format = true;
		$this->engine->canonical = true;
		$this->engine->static_feed = true;
		$this->engine->current_context = 2;
		$this->engine->context = [1 => 'one', 2 => 'two'];

		$this->without_feed_error_output(fn() => $this->feed->comments());

		self::assertSame('previous-valid-feed', file_get_contents($file));
		self::assertTrue($this->engine->canonical);
		self::assertTrue($this->engine->static_feed);
		self::assertSame('Root', $this->engine->tag);
		self::assertSame(2, $this->engine->current_context);
		self::assertSame([1 => 'one', 2 => 'two'], $this->engine->context);
	}

	public function test_failed_atomic_write_preserves_previous_feed(): void
	{
		$feed = new feed_xml_failing_feed($this->engine);
		$name = $feed->xml_name('changes');
		$file = XML_DIR . '/' . $name;
		file_put_contents($file, 'previous-valid-feed');

		$this->without_feed_error_output(fn() => $feed->write_file($name, 'replacement'));

		self::assertSame('previous-valid-feed', file_get_contents($file));
		self::assertSame([], glob($file . '.tmp.*') ?: []);
	}

	private function without_feed_error_output(callable $call): void
	{
		$previous = ini_get('error_log');
		$log = XML_DIR . '/feed-xml-errors-' . getmypid() . '.log';
		ini_set('error_log', $log);

		try
		{
			$call();
		}
		finally
		{
			ini_set('error_log', $previous === false ? '' : $previous);
			@unlink($log);
		}
	}

	private function parse_xml_file(string $file): DOMDocument
	{
		self::assertFileExists($file);
		$xml = file_get_contents($file);
		self::assertIsString($xml);

		return $this->parse_xml($xml);
	}

	private function parse_xml(string $xml): DOMDocument
	{
		self::assertTrue(mb_check_encoding($xml, 'UTF-8'), 'The feed is not valid UTF-8.');

		$previous = libxml_use_internal_errors(true);
		libxml_clear_errors();
		$document = new DOMDocument();

		try
		{
			$loaded = $document->loadXML($xml, LIBXML_NONET);
			$errors = libxml_get_errors();
		}
		finally
		{
			libxml_clear_errors();
			libxml_use_internal_errors($previous);
		}

		$messages = array_map(static fn($error) => trim($error->message), $errors);
		self::assertTrue($loaded, implode('; ', $messages));

		return $document;
	}

	private function node_text(DOMDocument $document, string $query, array $namespaces = []): string
	{
		$nodes = $this->xpath($document, $namespaces)->query($query);
		self::assertNotFalse($nodes);
		self::assertSame(1, $nodes->length, 'The XML path does not name exactly one node: ' . $query);

		return $nodes->item(0)?->textContent ?? '';
	}

	private function xpath(DOMDocument $document, array $namespaces): DOMXPath
	{
		$xpath = new DOMXPath($document);

		foreach ($namespaces as $prefix => $namespace)
		{
			$xpath->registerNamespace($prefix, $namespace);
		}

		return $xpath;
	}

	private function raw_url(string $url): string
	{
		return str_replace('&amp;', '&', $url);
	}
}
