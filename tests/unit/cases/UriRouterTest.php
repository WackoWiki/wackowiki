<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

use Hashids\Hashids;

/**
 * Unit tests for the URI router.
 *
 * The router turns the requested URI into the pair of page and method that
 * the wiki runs. It is the first code that sees a request, so a mistake here
 * is visible on every page of the wiki.
 *
 * The tests use the production configuration src/config/router.conf, because
 * the rules of that file are part of the behaviour of the wiki: the test
 * asserts which URL belongs to which handler.
 */
final class UriRouterTest extends UnitTestCase
{
	use CreatesWackoEngine;

	/**
	 * The seed of the permalinks of the wiki.
	 */
	private const HASHID_SEED = 'wacko-test-seed';

	private array $globals = [];

	protected function setUp(): void
	{
		parent::setUp();

		// The router reads and writes the superglobals, they must not leak
		// into the next test.
		$this->globals = ['_GET' => $_GET, '_POST' => $_POST, '_SERVER' => $_SERVER];

		$_GET = [];
		$_POST = [];
		$_SERVER['REQUEST_METHOD'] = 'GET';

		unset($_SERVER['PATH_INFO']);
	}

	protected function tearDown(): void
	{
		$_GET = $this->globals['_GET'];
		$_POST = $this->globals['_POST'];
		$_SERVER = $this->globals['_SERVER'];

		parent::tearDown();
	}

	public function test_page_url_is_routed_to_show_handler(): void
	{
		$route = $this->route('/SomePage');

		self::assertSame('wacko', $route['route']);
		self::assertSame('show', $route['method']);
		self::assertSame('SomePage', $route['page']);
		self::assertSame(1, $route['_ok']);
	}

	public function test_sub_page_is_kept_in_page_tag(): void
	{
		$route = $this->route('/SomePage/SubPage');

		self::assertSame('show', $route['method']);
		self::assertSame('SomePage/SubPage', $route['page']);
	}

	public function test_method_url_selects_handler(): void
	{
		$route = $this->route('/SomePage/_edit');

		self::assertSame('edit', $route['method']);
		self::assertSame('SomePage', $route['page']);
	}

	public function test_method_url_of_a_sub_page_selects_handler(): void
	{
		$route = $this->route('/SomePage/SubPage/_source');

		self::assertSame('source', $route['method']);
		self::assertSame('SomePage/SubPage', $route['page']);
	}

	public function test_method_name_is_case_insensitive(): void
	{
		$route = $this->route('/SomePage/_EDIT');

		self::assertSame('edit', $route['method']);
		self::assertSame('SomePage', $route['page']);
	}

	public function test_unknown_method_falls_back_to_show_handler(): void
	{
		$route = $this->route('/SomePage/_nosuchmethod');

		self::assertSame('show', $route['method']);
		self::assertSame('SomePage/_nosuchmethod', $route['page']);
	}

	public function test_hashid_of_a_page_selects_handler(): void
	{
		$route = $this->route('/' . $this->hashid(42, 7), ['hashid_seed' => self::HASHID_SEED]);

		self::assertSame('hashid', $route['method']);
		self::assertSame('42x7', $route['page']);
	}

	public function test_a_page_that_is_not_a_hashid_is_shown(): void
	{
		// The checksum of the hashid is wrong, the name is the name of a
		// page and not the name of a permalink.
		$hashid = $this->hashid(42, 7, 0);

		$route = $this->route('/' . $hashid, ['hashid_seed' => self::HASHID_SEED]);

		self::assertSame('show', $route['method']);
		self::assertSame($hashid, $route['page']);
	}

	public function test_file_handler_gets_its_own_session(): void
	{
		$file = $this->route('/SomePage/_file');
		$edit = $this->route('/SomePage/_edit');

		self::assertSame('2', $file['session']);
		self::assertSame('1', $edit['session']);
	}

	public function test_every_handler_of_wiki_has_its_own_url(): void
	{
		foreach ($this->handlers() as $handler)
		{
			$route = $this->route('/SomePage/_' . $handler);

			self::assertSame($handler, $route['method'], 'The handler ' . $handler . ' has no url of its own.');
			self::assertSame('SomePage', $route['page']);
		}
	}

	public function test_static_file_is_served_without_engine(): void
	{
		$route = $this->route('/robots.txt');

		self::assertSame('static', $route['route']);
		self::assertSame('robots.txt', $route['static']);
		self::assertSame('30', $route['age']);
		self::assertArrayNotHasKey('engine', $route);
		self::assertSame(1, $route['_ok']);
	}

	public function test_script_is_served_as_a_static_file(): void
	{
		$route = $this->route('/js/core/utils.js');

		self::assertSame('static', $route['route']);
		self::assertSame('js/core/utils.js', $route['static']);
	}

	public function test_every_static_route_declares_its_public_directory(): void
	{
		$routes = [
			'/robots.txt'						=> '.',
			'/theme/default/css/style.css'		=> 'theme',
			'/admin/style/backend.css'			=> 'admin/style',
			'/image/upload403.svg'				=> 'image',
			'/theme/default/icon/light/wiki.svg'	=> 'theme',
			'/js/core/utils.js'					=> 'js',
			'/file/global/photo.png'				=> 'file/global',
			'/file/thumb/photo.png'				=> 'file/thumb',
			'/xml/rss.xml'						=> 'xml',
			'/setup/css/installer.css'			=> 'setup',
		];

		foreach ($routes as $uri => $directory)
		{
			$route = $this->route($uri);

			self::assertSame('static', $route['route'], $uri);
			self::assertSame($directory, $route['static_dir'] ?? null, $uri);
		}
	}

	public function test_opensearch_is_served_from_xml_directory_with_default_age(): void
	{
		$route = $this->route('/xml/opensearch.xml');

		self::assertSame('static', $route['route']);
		self::assertSame('xml', $route['static_dir']);
		// The opensearch document keeps the default static age; the feeds of
		// the next rule are served without caching (age=0).
		self::assertSame('30', $route['age']);
	}

	public function test_wikiedit_icon_variants_are_served_from_image_directory(): void
	{
		$uris = [
			'image/wikiedit/light/edit.svg',
			'image/wikiedit/dark/edit.svg',
			'image/wikiedit/edit.svg',
		];

		foreach ($uris as $uri)
		{
			$route = $this->route('/' . $uri);

			self::assertSame('static', $route['route'], $uri);
			self::assertSame('image', $route['static_dir'], $uri);
		}
	}

	public function test_js_asset_subdirectories_are_served_from_js_directory(): void
	{
		foreach (['editor', 'components', 'utils', 'lang', 'external'] as $dir)
		{
			$route = $this->route('/js/' . $dir . '/file.js');

			self::assertSame('static', $route['route'], $dir);
			self::assertSame('js', $route['static_dir'], $dir);
		}
	}

	public function test_admin_style_and_setup_assets_carry_unlock_flag(): void
	{
		$admin	= $this->route('/admin/style/backend.css');
		$setup	= $this->route('/setup/css/installer.css');

		self::assertSame('1', $admin['unlock']);
		self::assertSame('admin/style', $admin['static_dir']);
		self::assertSame('1', $setup['unlock']);
		self::assertSame('setup', $setup['static_dir']);
	}

	public function test_dot_segments_never_become_an_accepted_static_asset(): void
	{
		$payloads = [
			'js/core/../../config/config.php',
			'js/core/./../core/utils.js',
			'js/core/../../../../../../../../etc/passwd',
		];

		foreach ($payloads as $payload)
		{
			$_GET['page'] = $payload;
			$route = $this->route('/index.php', ['rewrite_mode' => false]);

			self::assertSame('static', $route['route'], $payload);
			self::assertArrayNotHasKey('static_dir', $route, $payload);
		}
	}

	public function test_encoded_and_mixed_separator_traversal_is_rejected_after_query_decoding(): void
	{
		$payloads = [
			'js/core/%2e%2e/%2e%2e/config/config.php',
			'js/core/%2e%2e%2f%2e%2e%2fconfig%2fconfig.php',
			'js/core/..%5c..%5cconfig%5cconfig.php',
			'js/core/.%2e/%2e./config/config.php',
		];

		foreach ($payloads as $payload)
		{
			// The SAPI decodes the query string before PHP populates $_GET.
			$_GET['page'] = rawurldecode($payload);
			$route = $this->route('/index.php', ['rewrite_mode' => false]);

			self::assertSame('static', $route['route'], $payload);
			self::assertArrayNotHasKey('static_dir', $route, $payload);
		}
	}

	public function test_dot_segments_are_rejected_without_rewrite_fallback(): void
	{
		$route = $this->route('/js/core/../../config/config.php');

		self::assertSame('static', $route['route']);
		self::assertArrayNotHasKey('static_dir', $route);
	}

	public function test_dot_segments_from_path_info_are_rejected(): void
	{
		$_SERVER['PATH_INFO'] = '/js/core/../../config/config.php';
		$_GET['page'] = 'js/core/utils.js';

		$route = $this->route('/index.php', ['rewrite_mode' => false]);

		self::assertSame('static', $route['route']);
		self::assertArrayNotHasKey('static_dir', $route);
	}

	public function test_direct_sensitive_files_have_no_public_directory(): void
	{
		foreach (['config/config.php', '.env', '.git/config', '.htaccess'] as $payload)
		{
			$_GET['page'] = $payload;
			$route = $this->route('/index.php', ['rewrite_mode' => false]);

			self::assertSame('static', $route['route'], $payload);
			self::assertArrayNotHasKey('static_dir', $route, $payload);
		}
	}

	public function test_dots_inside_an_asset_name_are_still_allowed(): void
	{
		$route = $this->route('/js/core/utils.min.js');

		self::assertSame('static', $route['route']);
		self::assertSame('js', $route['static_dir']);
	}

	public function test_feed_is_served_without_caching(): void
	{
		$route = $this->route('/xml/rss.xml');

		self::assertSame('static', $route['route']);
		self::assertSame('0', $route['age']);
	}

	public function test_admin_page_is_routed_to_admin_module(): void
	{
		$route = $this->route('/admin.php');

		self::assertSame('admin', $route['route']);
		self::assertSame('1', $route['session']);
		self::assertSame('1', $route['engine']);
	}

	public function test_captcha_has_its_own_route(): void
	{
		$route = $this->route('/.freecap');

		self::assertSame('freecap', $route['route']);
		self::assertSame('2', $route['session']);
		self::assertArrayNotHasKey('engine', $route);
	}

	public function test_installer_is_routed_to_setup(): void
	{
		$route = $this->route('/SomePage', [], ['_install' => 1]);

		self::assertSame('install', $route['route']);
		self::assertSame('1', $route['unlock']);
		self::assertArrayNotHasKey('engine', $route);
	}

	public function test_installed_wiki_is_not_routed_to_setup(): void
	{
		$route = $this->route('/SomePage', [], ['_install' => 0]);

		self::assertSame('wacko', $route['route']);
		self::assertArrayNotHasKey('unlock', $route);
	}

	public function test_query_string_is_not_part_of_path(): void
	{
		$route = $this->route('/SomePage?action=edit');

		self::assertSame('SomePage', $route['page']);
		self::assertSame('SomePage', $route['_uri']);
	}

	public function test_request_method_is_reported(): void
	{
		$_SERVER['REQUEST_METHOD'] = 'POST';

		$route = $this->route('/SomePage');

		self::assertSame('POST', $route['_method']);
	}

	public function test_predefined_variables_are_provided(): void
	{
		$route = $this->route('/SomePage', [], [], ['ip' => '203.0.113.7', 'tls_session' => true]);

		self::assertSame('203.0.113.7', $route['_ip']);
		self::assertSame(true, $route['_tls']);
		self::assertSame(true, $route['_rewrite']);
	}

	public function test_rewrite_mode_off_takes_page_from_query(): void
	{
		$_GET['page'] = 'SomePage';

		$route = $this->route('/index.php', ['rewrite_mode' => false]);

		self::assertSame('SomePage', $route['page']);
		self::assertSame('show', $route['method']);
	}

	public function test_rewrite_mode_off_removes_page_from_query(): void
	{
		$_GET['page'] = 'SomePage';

		$this->route('/index.php', ['rewrite_mode' => false]);

		self::assertArrayNotHasKey('page', $_GET);
	}

	public function test_path_info_has_priority_over_query(): void
	{
		$_GET['page'] = 'FromQuery';
		$_SERVER['PATH_INFO'] = '/FromPathInfo';

		$route = $this->route('/index.php', ['rewrite_mode' => false]);

		self::assertSame('FromPathInfo', $route['page']);
	}

	public function test_parsed_configuration_is_cached(): void
	{
		$cache = CACHE_CONFIG_DIR . '/router.conf';

		@unlink($cache);

		$this->route('/SomePage');

		self::assertFileExists($cache);
	}

	/**
	 * Run the router on the given URI.
	 *
	 * @param array<string, mixed> $config Overrides of the database stub.
	 * @param array<string, mixed> $vars  Predefined variables of the router.
	 * @param array<string, mixed> $http  Overrides of the HTTP stub.
	 *
	 * @return array<string, mixed>
	 */
	private function route(string $uri, array $config = [], array $vars = [], array $http = []): array
	{
		$this->create_engine($config + ['rewrite_mode' => true]);
		$this->http->request_uri = $uri;

		foreach ($http as $name => $value)
		{
			$this->http->{$name} = $value;
		}

		$router = new UriRouter($this->database, $this->http);

		return $router->run($vars);
	}

	/**
	 * The handlers of the wiki.
	 *
	 * The handlers that begin with an underscore are the helpers of the
	 * wiki, they are not part of the url of a page.
	 *
	 * @return array<int, string>
	 */
	private function handlers(): array
	{
		$handlers = [];

		foreach (glob(dirname(__DIR__, 3) . '/src/handler/page/*.php') ?: [] as $file)
		{
			$name = basename($file, '.php');

			if (str_starts_with($name, '_'))
			{
				continue;
			}

			$handlers[] = $name;
		}

		sort($handlers);

		return $handlers;
	}

	/**
	 * Build the permalink of a version of a page.
	 *
	 * The permalink holds the id of the page, the id of the version and the
	 * checksum of the two, the checksum is the beginning of the hash of the
	 * id of the page, of the seed of the wiki and of the id of the version.
	 */
	private function hashid(int $page_id, int $version_id, ?int $checksum = null): string
	{
		$seed = self::HASHID_SEED;

		if ($checksum === null)
		{
			sscanf(hash('sha1', $page_id . $seed . $version_id), '%7x', $checksum);
		}

		return (new Hashids($seed))->encode([$page_id, $version_id, $checksum]);
	}
}
