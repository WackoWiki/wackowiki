<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the response layer.
 *
 * The class Http decides what the visitor receives: the URL of the request,
 * the headers of the response, the language of the page, the validator of
 * the body and the files of the wiki. The tests use a double that records
 * the headers and the status of the response, the command line interface of
 * PHP throws them away.
 */
final class HttpTest extends UnitTestCase
{
	/**
	 * The server variables of the request, as they were before the test.
	 *
	 * @var array<string, mixed>
	 */
	private array $server = [];

	/**
	 * The parameters of the query string, as they were before the test.
	 *
	 * @var array<string, mixed>
	 */
	private array $get = [];

	/**
	 * The cookies of the request, as they were before the test.
	 *
	 * @var array<string, mixed>
	 */
	private array $cookie = [];

	protected function setUp(): void
	{
		parent::setUp();

		$this->server = $_SERVER;
		$this->get = $_GET;
		$this->cookie = $_COOKIE;

		$_GET = [];
		$_COOKIE = [];

		$_SERVER['REQUEST_URI'] = '/Page';
		$_SERVER['REQUEST_METHOD'] = 'GET';
		$_SERVER['SERVER_PORT'] = '80';
		$_SERVER['SERVER_NAME'] = 'example.test';
		$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
		$_SERVER['REMOTE_ADDR'] = '192.0.2.1';

		unset(
			$_SERVER['HTTPS'],
			$_SERVER['HTTP_ACCEPT_ENCODING'],
			$_SERVER['HTTP_ACCEPT_LANGUAGE'],
			$_SERVER['HTTP_IF_MODIFIED_SINCE'],
			$_SERVER['HTTP_IF_NONE_MATCH'],
			$_SERVER['HTTP_RANGE'],
			$_SERVER['HTTP_X_FORWARDED_FOR'],
			$_SERVER['HTTP_X_FORWARDED_PORT'],
			$_SERVER['HTTP_X_FORWARDED_PROTO'],
			$_SERVER['HTTP_X_FORWARDED_SSL']
		);

		$this->clear_cache();
	}

	protected function tearDown(): void
	{
		$this->clear_cache();

		$_SERVER = $this->server;
		$_GET = $this->get;
		$_COOKIE = $this->cookie;

		parent::tearDown();
	}

	/*
	 * The URL of the request
	 */

	public function test_request_uri_is_normalized(): void
	{
		$http = $this->make_http([], ['REQUEST_URI' => '/My Page/../Other%20Page?a=1']);

		self::assertSame('MyPage/OtherPage?a=1', $http->request_uri);
	}

	public function test_path_of_base_url_is_cut_from_request_uri(): void
	{
		$http = $this->make_http(['base_url' => 'https://example.test/wiki/'], ['REQUEST_URI' => '/wiki/Page']);

		self::assertSame('Page', $http->request_uri);
	}

	public function test_request_uri_of_a_wiki_in_root_of_its_host_has_no_path_of_base_url(): void
	{
		// A wiki that is installed in the root of its host has no path in
		// the URL of the site.
		$http = $this->make_http(['base_url' => 'https://example.test'], ['REQUEST_URI' => '/Page']);

		self::assertSame('Page', $http->request_uri);
	}

	public function test_request_uri_of_a_wiki_in_root_of_its_host_keeps_query_string(): void
	{
		$http = $this->make_http(['base_url' => 'https://example.test'], ['REQUEST_URI' => '/Page?a=1&b=2']);

		self::assertSame('Page?a=1&b=2', $http->request_uri);
	}

	/*
	 * The key of the cache of the response
	 */

	public function test_key_of_cache_holds_sorted_parameters_of_query_string(): void
	{
		$_GET = ['b' => 'two', 'a' => 'one'];
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->check_cache('Page', 'show');
		});

		self::assertSame('a=one&b=two&', $this->private_property($http, 'query'));
	}

	public function test_key_of_cache_holds_session_of_tls(): void
	{
		$http = $this->make_http([], ['SERVER_PORT' => '443']);

		$this->capture(static function () use ($http): void {
			$http->check_cache('Page', 'show');
		});

		self::assertSame('TLS&', $this->private_property($http, 'query'));
	}

	public function test_an_array_parameter_of_query_string_does_not_end_request(): void
	{
		// A parameter of the request can be an array, the wiki must not
		// answer such a request with a fatal error.
		$_GET = ['a' => ['one', 'two']];
		$http = $this->make_http();

		$output = $this->capture(static function () use ($http): void {
			$http->check_cache('Page', 'show');
		});

		self::assertSame('', $output);
		self::assertSame('a=%5Bone%2Ctwo%5D&', $this->private_property($http, 'query'));
	}

	public function test_an_array_parameter_of_query_string_is_not_same_as_a_scalar_one(): void
	{
		$_GET = ['a' => ['one']];
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->check_cache('Page', 'show');
		});

		self::assertNotSame('a=one&', $this->private_property($http, 'query'));
	}

	/*
	 * The status of the response
	 */

	public function test_status_of_response_is_set(): void
	{
		$http = $this->make_http();

		$http->status(404);

		self::assertSame(404, $http->status);
		self::assertSame('Not Found', $http->reason);
		self::assertSame([404], $http->status_codes);
	}

	public function test_status_of_a_redirect_is_status_of_redirect(): void
	{
		$http = $this->make_http();

		$http->status(301);

		self::assertSame(301, $http->status);
		self::assertSame('Moved Permanently', $http->reason);
	}

	public function test_status_of_a_code_that_wiki_does_not_know_ends_request(): void
	{
		$result = HttpProcess::run(<<<'PHP'
		$database = new HttpResponseDatabase();
		$http = new Http($database);
		$http->status(418);
		echo "the request goes on\n";
		PHP);

		self::assertStringContainsString('unknown http status code "418"', $result['stdout']);
		self::assertStringNotContainsString('the request goes on', $result['stdout']);
		self::assertSame('', $result['stderr']);
	}

	/*
	 * The redirect
	 */

	public function test_redirect_sets_location_and_discards_output(): void
	{
		$http = $this->make_http();

		$output = $this->capture(static function () use ($http): void {
			echo 'the output of the page';
			$http->redirect('/target');
		});

		self::assertSame('', $output);
		self::assertSame('/target', $http->headers['Location'] ?? '');
		self::assertSame('0', $http->headers['Content-Length'] ?? '');
		self::assertSame(302, $http->status);
		self::assertTrue($http->terminated);
	}

	public function test_redirect_decodes_entities_of_url(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->redirect('/target?a=1&b=2');
		});

		self::assertSame('/target?a=1&b=2', $http->headers['Location'] ?? '');
	}

	public function test_permanent_redirect_is_a_moved_permanently(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->redirect('/target', true);
		});

		self::assertSame(301, $http->status);
		self::assertSame('Moved Permanently', $http->reason);
	}

	public function test_redirect_ends_request(): void
	{
		$result = HttpProcess::run(<<<'PHP'
		$database = new HttpResponseDatabase();
		$http = new Http($database);
		$http->redirect('/target');
		echo "the request goes on\n";
		PHP);

		self::assertStringNotContainsString('the request goes on', $result['stdout']);
		self::assertSame('', $result['stderr']);
	}

	/*
	 * The validator of the body
	 */

	public function test_etag_is_digest_of_body_and_of_context(): void
	{
		$http = $this->make_http();

		$this->private_property($http, 'page', 'Page');
		$this->private_property($http, 'method', 'show');
		$this->private_property($http, 'query', 'q=1');
		$this->private_property($http, 'lang', 'en');

		self::assertSame(hash('sha1', 'body' . 'Page|show|q=1|en'), $http->etag('body'));
	}

	public function test_etag_is_different_for_every_representation(): void
	{
		$http = $this->make_http();

		$this->private_property($http, 'page', 'Page');
		$this->private_property($http, 'method', 'show');
		$this->private_property($http, 'query', 'q=1');
		$this->private_property($http, 'lang', 'en');

		$etag = $http->etag('body');

		$this->private_property($http, 'query', 'q=2');
		self::assertNotSame($etag, $http->etag('body'));

		$this->private_property($http, 'query', 'q=1');
		$_SERVER['HTTP_ACCEPT_ENCODING'] = 'gzip';
		self::assertNotSame($etag, $http->etag('body'));
	}

	public function test_etag_matches_validators_of_client(): void
	{
		$http = $this->make_http();

		self::assertTrue($http->etag_matches('*', 'digest'));
		self::assertTrue($http->etag_matches('"digest"', 'digest'));
		self::assertTrue($http->etag_matches('W/"digest"', 'digest'));
		self::assertTrue($http->etag_matches('"other", "digest"', 'digest'));
		self::assertTrue($http->etag_matches(' "digest" ', 'digest'));
		self::assertFalse($http->etag_matches('"other"', 'digest'));
		self::assertFalse($http->etag_matches(null, 'digest'));
		self::assertFalse($http->etag_matches('', 'digest'));
	}

	public function test_etag_is_not_published_for_a_logged_in_visitor(): void
	{
		$http = $this->make_http();
		$http->sess->user_profile = ['user_id' => 1, 'user_name' => 'tester'];

		$this->capture(static function () use ($http): void {
			echo 'the body of the page';
			$http->finalize_response();
		});

		self::assertArrayNotHasKey('ETag', $http->headers);
	}

	public function test_validator_is_published_for_an_anonymous_visitor(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			echo 'the body of the page';
			$http->finalize_response();
		});

		self::assertSame('"' . $http->etag('the body of the page') . '"', $http->headers['ETag'] ?? '');
		self::assertSame('20', $http->headers['Content-Length'] ?? '');
	}

	/*
	 * The representation of the body
	 */

	public function test_gzip_is_only_used_for_bodies_of_established_size(): void
	{
		foreach ([859 => false, 860 => true] as $length => $expects_gzip)
		{
			$http = $this->make_http([], ['HTTP_ACCEPT_ENCODING' => 'gzip']);

			$output = $this->capture(static function () use ($http, $length): void {
				echo str_repeat('x', $length);
				$http->finalize_response();
			});

			self::assertSame($expects_gzip, isset($http->headers['Content-Encoding']));
			self::assertSame(
				$expects_gzip ? strlen(gzencode(str_repeat('x', $length), 4)) : $length,
				strlen($output)
			);
		}
	}

	public function test_gzip_keeps_precedence_of_xgzip(): void
	{
		$http = $this->make_http([], ['HTTP_ACCEPT_ENCODING' => 'gzip, x-gzip']);

		$this->capture(static function () use ($http): void {
			echo str_repeat('x', 1000);
			$http->finalize_response();
		});

		self::assertSame('x-gzip', $http->headers['Content-Encoding'] ?? '');
	}

	public function test_gzip_needs_accept_encoding_of_client(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			echo str_repeat('x', 1000);
			$http->finalize_response();
		});

		self::assertArrayNotHasKey('Content-Encoding', $http->headers);
		self::assertSame('1000', $http->headers['Content-Length'] ?? '');
	}

	public function test_head_request_sends_no_body(): void
	{
		$http = $this->make_http([], ['REQUEST_METHOD' => 'HEAD']);

		$output = $this->capture(static function () use ($http): void {
			echo 'the body of the page';
			$http->finalize_response();
		});

		self::assertSame('', $output);
		self::assertSame('20', $http->headers['Content-Length'] ?? '');
	}

	public function test_gzip_without_a_buffer_does_not_send_an_empty_length(): void
	{
		// Without a buffer there is no body that could be measured, a
		// length of zero would tell the browser that the response is
		// complete.
		$result = HttpProcess::run(<<<'PHP'
		$database = new HttpResponseDatabase();
		$http = new RecordingHttp($database);
		$http->gzip();
		echo json_encode((object) $http->headers);
		PHP);

		self::assertSame('{}', trim($result['stdout']));
		self::assertSame('', $result['stderr']);
	}

	public function test_status_of_a_response_without_a_body_discards_body(): void
	{
		$http = $this->make_http();
		$http->status(304);

		$output = $this->capture(static function () use ($http): void {
			echo 'the body of the page';
			$http->finalize_response();
		});

		self::assertSame('', $output);
		self::assertArrayNotHasKey('Content-Length', $http->headers);
	}

	/*
	 * The language of the page
	 */

	public function test_language_of_browser_is_used_when_wiki_has_more_than_one(): void
	{
		$http = $this->make_http(
			['multilanguage' => true, 'language' => 'en'],
			['HTTP_ACCEPT_LANGUAGE' => 'de-de,de;q=0.9,en;q=0.8']
		);

		self::assertSame('de', $http->user_agent_language());
	}

	public function test_language_of_wiki_is_used_when_wiki_has_one_language_only(): void
	{
		$http = $this->make_http(
			['multilanguage' => false, 'language' => 'en'],
			['HTTP_ACCEPT_LANGUAGE' => 'de-de,de;q=0.9,en;q=0.8']
		);

		self::assertSame('en', $http->user_agent_language());
	}

	public function test_language_of_wiki_is_used_when_browser_asks_for_an_unknown_language(): void
	{
		$http = $this->make_http(
			['multilanguage' => true, 'language' => 'en'],
			['HTTP_ACCEPT_LANGUAGE' => 'xx-xx,xx;q=0.9']
		);

		self::assertSame('en', $http->user_agent_language());
	}

	public function test_available_languages_are_read_from_files_of_directory(): void
	{
		// The directory of the languages can be anywhere, the code of the
		// language is the name of the file and not a part of the path.
		$http = $this->make_http();

		$languages = $http->available_languages(false);

		self::assertArrayHasKey('en', $languages);
		self::assertSame('en', $languages['en']);
		self::assertArrayHasKey('de', $languages);
		self::assertSame('de', $languages['de']);
		self::assertSame([], array_diff(array_keys($languages), array_keys($languages)));
	}

	public function test_list_of_languages_is_kept_in_session(): void
	{
		$http = $this->make_http();

		$first = $http->available_languages(false);
		$second = $http->available_languages(false);

		self::assertSame($first, $second);
		self::assertNotSame([], $http->sess->available_languages);
	}

	public function test_list_of_languages_holds_languages_that_wiki_allows(): void
	{
		$http = $this->make_http(['allowed_languages' => 'en, de']);

		self::assertSame(['de' => 'de', 'en' => 'en'], $http->available_languages());
	}

	public function test_language_of_wiki_is_always_allowed(): void
	{
		$http = $this->make_http(['allowed_languages' => 'de', 'language' => 'en']);

		self::assertSame(['de' => 'de', 'en' => 'en'], $http->available_languages());
	}

	/*
	 * The address of the visitor
	 */

	public function test_real_ip_is_first_public_address(): void
	{
		// The first address of the list can be a private one, the address
		// of the visitor is the first address that is not private.
		$http = $this->make_http([], ['HTTP_X_FORWARDED_FOR' => '10.0.0.1, 203.0.113.5']);

		self::assertSame('203.0.113.5', $http->ip);
	}

	public function test_real_ip_ignores_addresses_of_proxies(): void
	{
		$http = $this->make_http(
			['reverse_proxy_addresses' => '203.0.113.5'],
			['HTTP_X_FORWARDED_FOR' => '203.0.113.5, 198.51.100.7']
		);

		self::assertSame('198.51.100.7', $http->ip);
	}

	public function test_real_ip_is_unknown_without_an_address(): void
	{
		$http = $this->make_http([], ['REMOTE_ADDR' => '']);

		self::assertSame('0.0.0.0', $http->ip);
	}

	/*
	 * The session of the visitor
	 */

	public function test_session_of_visitor_is_built_with_configuration_of_wiki(): void
	{
		$http = $this->make_http([
			'cookie_prefix'				=> 'wiki_',
			'cookie_path'				=> '/wiki',
			'allow_persistent_cookie'	=> true,
			'session_length'			=> 30,
		]);

		$http->session(0);

		$session = $http->sess;

		self::assertInstanceOf(SessionFileStore::class, $session);
		self::assertSame('wiki_', $session->cf_cookie_prefix);
		self::assertSame('/wiki', $session->cf_cookie_path);
		self::assertSame(30, $session->cf_cookie_persistent);
		self::assertTrue($session->active());
		self::assertSame('Session', $session->name());

		$this->close_session($session);
	}

	public function test_session_of_visitor_is_static_for_static_routes(): void
	{
		$http = $this->make_http();

		// the route 2 is the route of the files of the wiki
		$http->session(2);

		$session = $http->sess;

		self::assertSame(1, $session->cf_static);
		self::assertSame(0, $session->cf_prevent_replay);

		$this->close_session($session);
	}

	public function test_session_of_visitor_is_not_static_for_other_routes(): void
	{
		$http = $this->make_http();

		$http->session(0);

		$session = $http->sess;

		self::assertSame(0, $session->cf_static);
		self::assertSame(1, $session->cf_prevent_replay);

		$this->close_session($session);
	}

	/*
	 * The transport of the request
	 */

	public function test_tls_session_is_detected(): void
	{
		$http = $this->make_http([], ['HTTPS' => 'on']);

		self::assertTrue($http->tls_session);
	}
	public function test_tls_session_is_detected_by_port_of_server(): void
	{
		$http = $this->make_http([], ['SERVER_PORT' => '443']);

		self::assertTrue($http->tls_session);
	}

	public function test_visitor_of_a_wiki_that_needs_tls_is_sent_to_secure_url(): void
	{
		// The wiki knows that the visitor had a secure session before, the
		// request has to go on with the secure url.
		$_COOKIE['test_TLS'] = 'on';

		$http = $this->make_http(['tls' => true, 'base_url' => 'http://example.test/']);

		self::assertTrue($http->terminated);
		self::assertSame(301, $http->status);
		self::assertSame('https://example.test/Page', $http->headers['Location'] ?? '');
	}

	public function test_mandatory_tls_redirects_to_secure_url(): void
	{
		$http = $this->make_http(['tls_implicit' => true]);

		$this->capture(static function () use ($http): void {
			$http->ensure_tls('/Page');
		});

		self::assertSame('https://example.test/Page', $http->headers['Location'] ?? '');
		self::assertSame(302, $http->status);
	}

	public function test_mandatory_tls_keeps_url_that_is_already_secure(): void
	{
		$http = $this->make_http(['tls_implicit' => true]);

		$this->capture(static function () use ($http): void {
			$http->ensure_tls('http://example.test/Page');
		});

		self::assertSame('https://example.test/Page', $http->headers['Location'] ?? '');
	}

	public function test_mandatory_tls_does_nothing_in_a_secure_session(): void
	{
		$http = $this->make_http(['tls_implicit' => true], ['SERVER_PORT' => '443']);

		$this->capture(static function () use ($http): void {
			$http->ensure_tls('/Page');
		});

		self::assertArrayNotHasKey('Location', $http->headers);
	}

	public function test_forwarded_tls_needs_a_trusted_proxy(): void
	{
		$untrusted = $this->make_http([], ['HTTP_X_FORWARDED_PROTO' => 'https']);

		self::assertFalse($untrusted->tls_session);
	}

	public function test_forwarded_tls_of_a_trusted_proxy_is_used(): void
	{
		$trusted = $this->make_http(
			['reverse_proxy_addresses' => '192.0.2.1'],
			['HTTP_X_FORWARDED_PROTO' => 'https']
		);

		self::assertTrue($trusted->tls_session);
	}

	/*
	 * The types of the files
	 */

	public function test_mime_type_is_read_from_table_of_configuration(): void
	{
		$http = $this->make_http();

		self::assertSame('image/png', $http->mime_type('picture.png'));
		self::assertSame('text/plain', $http->mime_type('notes.txt'));

		// The module scripts of the wiki (the external JavaScript libraries
		// of the ESM builds) need a JavaScript type: a browser refuses a
		// module that is served as a binary type.
		self::assertSame('application/javascript', $http->mime_type('library.js'));
		self::assertSame('application/javascript', $http->mime_type('library.mjs'));
	}

	public function test_mime_type_of_an_unknown_extension_is_binary_type(): void
	{
		$http = $this->make_http();

		self::assertSame('application/octet-stream', $http->mime_type('archive.unknown-extension'));
		self::assertSame('application/octet-stream', $http->mime_type('archive'));
	}

	/*
	 * The query string of the request
	 */

	public function test_query_string_is_parsed_without_magic_of_keys(): void
	{
		$http = $this->make_http();

		$parsed = $http->parse_str('a.b=1&c%20d=2&e[]=3&e[]=4');

		self::assertSame('1', $parsed['a.b'] ?? '');
		self::assertSame('2', $parsed['c d'] ?? '');
		self::assertSame(['3', '4'], $parsed['e'] ?? []);
	}

	public function test_an_empty_query_string_is_parsed_to_an_empty_list(): void
	{
		$http = $this->make_http();

		self::assertSame([], $http->parse_str(''));
	}

	/*
	 * The security headers
	 */

	public function test_security_headers_are_sent_only_once(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->http_security_headers();
			$http->http_security_headers();
		});

		self::assertSame('SAMEORIGIN', $http->headers['X-Frame-Options'] ?? '');
		self::assertSame('nosniff', $http->headers['X-Content-Type-Options'] ?? '');
		self::assertSame('strict-origin-when-cross-origin', $http->headers['Referrer-Policy'] ?? '');
		self::assertCount(
			1,
			array_filter($http->header_lines, static fn (string $line): bool => str_starts_with($line, 'X-Frame-Options:'))
		);
	}

	public function test_strict_transport_security_is_only_sent_over_tls(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->http_security_headers();
		});

		self::assertArrayNotHasKey('Strict-Transport-Security', $http->headers);
	}

	public function test_strict_transport_security_is_sent_over_tls(): void
	{
		$http = $this->make_http([], ['SERVER_PORT' => '443']);

		$this->capture(static function () use ($http): void {
			$http->http_security_headers();
		});

		self::assertSame('max-age=7776000', $http->headers['Strict-Transport-Security'] ?? '');
	}

	public function test_csp_of_an_unknown_mode_does_not_end_request(): void
	{
		// A mode of the policy that the wiki does not know must not end
		// the request with a fatal error.
		$http = $this->make_http(['csp' => 3]);

		$output = $this->capture(static function () use ($http): void {
			$http->http_security_headers();
		});

		self::assertSame('', $output);
		self::assertArrayHasKey('Content-Security-Policy', $http->headers);
	}

	public function test_csp_of_an_anonymous_visitor_has_no_nonce(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->http_security_headers();
		});

		$policy = $http->headers['Content-Security-Policy'] ?? '';

		self::assertStringNotContainsString('nonce-', $policy);
		self::assertStringNotContainsString('strict-dynamic', $policy);
	}

	public function test_csp_of_a_personalized_response_has_a_nonce(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->no_cache(false);
			$http->http_security_headers();
		});

		$policy = $http->headers['Content-Security-Policy'] ?? '';

		// The nonce is a random value in the alphabet of the base64url.
		self::assertMatchesRegularExpression('/nonce-[A-Za-z0-9_-]+/', $policy);
		self::assertStringContainsString('strict-dynamic', $policy);
	}

	public function test_permissions_policy_of_an_unknown_mode_does_not_end_request(): void
	{
		$http = $this->make_http(['permissions_policy' => 3]);

		$output = $this->capture(static function () use ($http): void {
			$http->http_security_headers();
		});

		self::assertSame('', $output);
		self::assertArrayHasKey('Permissions-Policy', $http->headers);
	}

	public function test_header_configuration_is_read_as_one_line(): void
	{
		$http = $this->make_http();

		$header = $http->get_header_conf('csp.conf');

		self::assertStringContainsString('Content-Security-Policy:', $header);
		self::assertStringNotContainsString("\n", $header);
		self::assertStringNotContainsString("\t", $header);
	}

	public function test_header_configuration_that_is_not_there_is_empty(): void
	{
		// A configuration file that the administrator has removed must not
		// end the request with a warning of PHP.
		$http = $this->make_http();

		self::assertSame('', $http->get_header_conf('does-not-exist.conf'));
	}

	/*
	 * The policy of the cache
	 */

	public function test_cache_policy_of_an_anonymous_visitor_asks_for_a_revalidation(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->cache_policy();
		});

		self::assertSame('private, no-cache, max-age=0, must-revalidate', $http->headers['Cache-Control'] ?? '');
		self::assertSame('Accept-Encoding', $http->headers['Vary'] ?? '');
	}

	public function test_cache_policy_of_a_logged_in_visitor_asks_for_no_store(): void
	{
		$http = $this->make_http();
		$http->sess->user_profile = ['user_id' => 1, 'user_name' => 'tester'];

		$this->capture(static function () use ($http): void {
			$http->cache_policy();
		});

		self::assertSame('private, no-store, max-age=0, must-revalidate', $http->headers['Cache-Control'] ?? '');
	}

	public function test_cache_policy_of_a_request_that_changes_wiki_asks_for_no_store(): void
	{
		$http = $this->make_http([], ['REQUEST_METHOD' => 'POST']);

		$this->capture(static function () use ($http): void {
			$http->cache_policy();
		});

		self::assertSame('private, no-store, max-age=0, must-revalidate', $http->headers['Cache-Control'] ?? '');
	}

	public function test_no_store_of_client_is_not_overridden(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->no_cache(false);
			$http->cache_policy();
		});

		self::assertSame('no-store, max-age=0, must-revalidate', $http->headers['Cache-Control'] ?? '');
	}

	public function test_vary_header_gathers_tokens(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->add_vary('Accept-Encoding');
			$http->add_vary('Cookie');
			$http->add_vary('Accept-Encoding');
		});

		self::assertSame('Accept-Encoding, Cookie', $http->headers['Vary'] ?? '');
	}

	/*
	 * The files of the wiki
	 */

	public function test_static_file_is_sent_with_its_type(): void
	{
		$directory = $this->temporary_directory('static');
		$file = $directory . '/notes.txt';
		file_put_contents($file, 'the content of the file');

		$http = $this->make_http();

		$output = $this->capture(static function () use ($http, $file): void {
			$http->sendfile($file);
		});

		self::assertSame('the content of the file', $output);
		self::assertSame('text/plain', $http->headers['Content-Type'] ?? '');
		self::assertSame('23', $http->headers['Content-Length'] ?? '');
		self::assertSame('sendfile', $http->headers['X-Served-By'] ?? '');
		self::assertTrue($http->sess->closed);
	}

	public function test_rewrite_fallback_cannot_turn_page_query_into_a_file_read(): void
	{
		$source = dirname(__DIR__, 3) . '/src';
		$previous = getcwd();

		if ($previous === false || !chdir($source))
		{
			self::fail('Unable to enter the source directory of the wiki.');
		}

		try
		{
			$payloads = [
				'js/core/../../config/config_defaults.php'	=> 'rewrite_mode',
				'js/core/../../../composer.json'				=> 'composer',
			];

			foreach ($payloads as $payload => $secret)
			{
				$_GET = ['page' => $payload];
				$http = $this->make_http();
				$http->request_uri = '/index.php';
				$database = new HttpResponseDatabase();
				$database->rewrite_mode = false;
				$router = new UriRouter($database, $http);
				$route = $router->run(['_install' => 0]);

				$output = $this->capture(static function () use ($http, $route): void {
					$http->sendfile(
						$route['static'],
						null,
						(int) $route['age'],
						$route['static_dir'] ?? ''
					);
				});

				self::assertSame('static', $route['route'], $payload);
				self::assertArrayNotHasKey('static_dir', $route, $payload);
				self::assertSame(404, $http->status, $payload);
				self::assertStringNotContainsString($secret, $output, $payload);
			}
		}
		finally
		{
			chdir($previous);
		}
	}

	public function test_a_static_route_cannot_escape_its_public_directory(): void
	{
		$directory = $this->temporary_directory('static');
		mkdir($directory . '/js/core', 0700, true);
		mkdir($directory . '/config', 0700, true);
		file_put_contents($directory . '/config/config.php', 'the application secret');

		$http = $this->make_http();
		$path = $directory . '/js/core/../../config/config.php';

		$output = $this->capture(static function () use ($http, $path, $directory): void {
			$http->sendfile($path, null, 30, $directory . '/js');
		});

		self::assertSame(404, $http->status);
		self::assertStringNotContainsString('the application secret', $output);
	}

	public function test_a_static_route_cannot_read_a_file_outside_installation(): void
	{
		$directory = $this->temporary_directory('static');
		mkdir($directory . '/js/core', 0700, true);
		file_put_contents($directory . '/outside.txt', 'the operating system secret');

		$http = $this->make_http();
		$path = $directory . '/js/core/../../outside.txt';

		$output = $this->capture(static function () use ($http, $path, $directory): void {
			$http->sendfile($path, null, 30, $directory . '/js');
		});

		self::assertSame(404, $http->status);
		self::assertStringNotContainsString('the operating system secret', $output);
	}

	public function test_public_directory_check_honours_directory_boundary(): void
	{
		$directory = $this->temporary_directory('static');
		mkdir($directory . '/assets', 0700, true);
		mkdir($directory . '/assets-private', 0700, true);
		file_put_contents($directory . '/assets-private/secret.txt', 'the sibling secret');

		$http = $this->make_http();
		$path = $directory . '/assets-private/secret.txt';

		$output = $this->capture(static function () use ($http, $path, $directory): void {
			$http->sendfile($path, null, 30, $directory . '/assets');
		});

		self::assertSame(404, $http->status);
		self::assertStringNotContainsString('the sibling secret', $output);
	}

	public function test_a_static_route_rejects_dot_segments_even_when_they_stay_inside_public_directory(): void
	{
		$directory = $this->temporary_directory('static');
		mkdir($directory . '/js/core', 0700, true);
		file_put_contents($directory . '/js/core/utils.js', 'the public script');

		$http = $this->make_http();
		$path = $directory . '/js/core/../core/utils.js';

		$output = $this->capture(static function () use ($http, $path, $directory): void {
			$http->sendfile($path, null, 30, $directory . '/js');
		});

		self::assertSame(404, $http->status);
		self::assertStringNotContainsString('the public script', $output);
	}

	public function test_a_static_route_without_a_public_directory_fails_closed(): void
	{
		$directory = $this->temporary_directory('static');
		$file = $directory . '/notes.txt';
		file_put_contents($file, 'the file must not be public');

		$http = $this->make_http();

		$output = $this->capture(static function () use ($http, $file): void {
			$http->sendfile($file, null, 30, '');
		});

		self::assertSame(404, $http->status);
		self::assertStringNotContainsString('the file must not be public', $output);
	}

	public function test_a_static_route_does_not_follow_a_symlink_out_of_its_public_directory(): void
	{
		$directory = $this->temporary_directory('static');
		mkdir($directory . '/js', 0700, true);
		file_put_contents($directory . '/secret.txt', 'the symlink secret');

		if (!@symlink($directory . '/secret.txt', $directory . '/js/link.js'))
		{
			self::markTestSkipped('The test system cannot create a symbolic link.');
		}

		$http = $this->make_http();

		$output = $this->capture(static function () use ($http, $directory): void {
			$http->sendfile($directory . '/js/link.js', null, 30, $directory . '/js');
		});

		self::assertSame(404, $http->status);
		self::assertStringNotContainsString('the symlink secret', $output);
	}

	public function test_a_static_file_inside_its_public_directory_is_still_sent(): void
	{
		$directory = $this->temporary_directory('static');
		mkdir($directory . '/js/core', 0700, true);
		$file = $directory . '/js/core/utils.js';
		file_put_contents($file, 'the public script');

		$http = $this->make_http();

		$output = $this->capture(static function () use ($http, $file, $directory): void {
			$http->sendfile($file, null, 30, $directory . '/js');
		});

		self::assertSame('the public script', $output);
		self::assertSame(200, $http->status);
	}

	public function test_static_file_of_zero_bytes_is_not_forbidden(): void
	{
		// A file of zero bytes is a file, it is not a file that the
		// visitor is not allowed to read.
		$directory = $this->temporary_directory('static');
		$file = $directory . '/empty.txt';
		file_put_contents($file, '');

		$http = $this->make_http();

		$output = $this->capture(static function () use ($http, $file): void {
			$http->sendfile($file);
		});

		self::assertSame('', $output);
		self::assertSame(200, $http->status);
		self::assertSame('0', $http->headers['Content-Length'] ?? '');
	}

	public function test_static_file_that_is_not_there_is_not_found(): void
	{
		$directory = $this->temporary_directory('static');
		$http = $this->make_http();

		$output = $this->capture(static function () use ($http, $directory): void {
			$http->sendfile($directory . '/not-there.txt');
		});

		// The wiki answers with the picture of the "not found" (the
		// constant HTTP_404) and the status of the file that is not there.
		self::assertStringContainsString('<svg', $output);
		self::assertSame(404, $http->status);
	}

	public function test_range_of_a_static_file_is_sent_as_a_partial_response(): void
	{
		$directory = $this->temporary_directory('static');
		$file = $directory . '/notes.txt';
		file_put_contents($file, 'the content of the file');

		$http = $this->make_http([], ['HTTP_RANGE' => 'bytes=4-8']);

		$output = $this->capture(static function () use ($http, $file): void {
			$http->sendfile($file);
		});

		self::assertSame('conte', $output);
		self::assertSame(206, $http->status);
		self::assertSame('bytes 4-8/23', $http->headers['Content-Range'] ?? '');
		self::assertSame('5', $http->headers['Content-Length'] ?? '');
	}

	public function test_range_that_is_not_satisfiable_is_rejected(): void
	{
		$directory = $this->temporary_directory('static');
		$file = $directory . '/notes.txt';
		file_put_contents($file, 'the content of the file');

		$http = $this->make_http([], ['HTTP_RANGE' => 'bytes=100-200']);

		$output = $this->capture(static function () use ($http, $file): void {
			$http->sendfile($file);
		});

		self::assertSame('', $output);
		self::assertSame(416, $http->status);
		self::assertSame('bytes */23', $http->headers['Content-Range'] ?? '');
	}

	public function test_range_at_end_of_a_static_file_is_sent(): void
	{
		$directory = $this->temporary_directory('static');
		$file = $directory . '/notes.txt';
		file_put_contents($file, 'the content of the file');

		$http = $this->make_http([], ['HTTP_RANGE' => 'bytes=-5']);

		$output = $this->capture(static function () use ($http, $file): void {
			$http->sendfile($file);
		});

		self::assertSame(' file', $output);
		self::assertSame(206, $http->status);
		self::assertSame('bytes 18-22/23', $http->headers['Content-Range'] ?? '');
	}

	public function test_static_file_that_was_not_changed_is_not_sent_again(): void
	{
		$directory = $this->temporary_directory('static');
		$file = $directory . '/notes.txt';
		file_put_contents($file, 'the content of the file');

		$http = $this->make_http([], [
			'HTTP_IF_MODIFIED_SINCE' => gmdate('D, d M Y H:i:s', filemtime($file)) . ' GMT',
		]);

		$output = $this->capture(static function () use ($http, $file): void {
			$http->sendfile($file);
		});

		self::assertSame('', $output);
		self::assertSame(304, $http->status);
	}

	/*
	 * The cache of the response
	 */

	public function test_cache_of_response_is_written_and_read(): void
	{
		$http = $this->make_http();

		$written = $this->capture(static function () use ($http): void {
			$http->check_cache('CachePage', 'show');
			echo 'the body of the page';
			echo $http->document_end();
			$http->store_cache();
		});

		$files = glob(CACHE_PAGE_DIR . '/*') ?: [];
		self::assertCount(1, $files);
		self::assertSame($written, file_get_contents($files[0]));

		$reader = $this->make_http();
		$read = $this->capture(static function () use ($reader): void {
			$reader->check_cache('CachePage', 'show');
		});

		self::assertTrue($reader->is_cache_hit());
		self::assertSame($written, $read);
		self::assertSame('HIT', $reader->headers['X-Cache'] ?? '');
	}

	public function test_cache_of_an_expired_file_is_a_miss(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->check_cache('CachePage', 'show');
			echo 'the body of the page';
			$http->store_cache();
		});

		$files = glob(CACHE_PAGE_DIR . '/*') ?: [];
		self::assertCount(1, $files);
		touch($files[0], time() - 3600);

		$reader = $this->make_http();
		$this->capture(static function () use ($reader): void {
			$reader->check_cache('CachePage', 'show');
		});

		self::assertFalse($reader->is_cache_hit());
		self::assertSame('MISS', $reader->headers['X-Cache'] ?? '');
	}

	public function test_cache_is_not_used_for_a_logged_in_visitor(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->check_cache('CachePage', 'show');
			echo 'the body of the page';
			$http->store_cache();
		});

		$reader = $this->make_http();
		$reader->sess->user_profile = ['user_id' => 1, 'user_name' => 'tester'];

		$this->capture(static function () use ($reader): void {
			$reader->check_cache('CachePage', 'show');
		});

		self::assertFalse($reader->is_cache_hit());
		self::assertSame('BYPASS', $reader->headers['X-Cache'] ?? '');
	}

	public function test_cache_is_not_used_for_a_request_that_changes_wiki(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->check_cache('CachePage', 'show');
			echo 'the body of the page';
			$http->store_cache();
		});

		$reader = $this->make_http([], ['REQUEST_METHOD' => 'POST']);
		$this->capture(static function () use ($reader): void {
			$reader->check_cache('CachePage', 'show');
		});

		self::assertFalse($reader->is_cache_hit());
		self::assertSame('BYPASS', $reader->headers['X-Cache'] ?? '');
	}

	public function test_cache_of_a_page_is_invalidated_when_page_is_changed(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->check_cache('CachePage', 'show');
			echo 'the body of the page';
			$http->store_cache();
		});

		$files = glob(CACHE_PAGE_DIR . '/*') ?: [];
		self::assertCount(1, $files);

		$database = new HttpResponseDatabase();
		$database->rows = [[
			'method'		=> 'show',
			'query'			=> '',
			'cache_lang'	=> 'en',
		]];

		$invalidator = new RecordingHttp($database);
		$invalidator->sess = new HttpResponseSession();

		self::assertSame(1, $invalidator->invalidate_page('CachePage'));
		self::assertLessThan(time(), filemtime($files[0]));
	}

	public function test_whole_cache_of_pages_is_invalidated(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->check_cache('CachePage', 'show');
			echo 'the body of the page';
			$http->store_cache();
		});

		$files = glob(CACHE_PAGE_DIR . '/*') ?: [];
		self::assertCount(1, $files);

		// The look of the wiki is in every answer of the cache: the whole
		// cache is stale when the look of the wiki changes.
		$invalidator = $this->make_http();

		self::assertSame(1, $invalidator->invalidate_all());
		self::assertLessThan(time(), filemtime($files[0]));
	}

	public function test_whole_cache_of_pages_is_not_invalidated_without_a_cache(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->check_cache('CachePage', 'show');
			echo 'the body of the page';
			$http->store_cache();
		});

		$files = glob(CACHE_PAGE_DIR . '/*') ?: [];
		self::assertCount(1, $files);

		// A wiki without a cache of the web server has no answers to
		// invalidate.
		$mtime = filemtime($files[0]);
		$invalidator = $this->make_http(['cache' => false]);

		self::assertSame(0, $invalidator->invalidate_all());
		self::assertSame($mtime, filemtime($files[0]), 'The file of the cache has been touched.');
	}

	/*
	 * The early answer of the handlers
	 */

	public function test_document_end_is_end_of_html_document(): void
	{
		$http = $this->make_http();

		self::assertSame("\n</body>\n</html>", $http->document_end());
	}

	public function test_document_end_is_empty_for_xml(): void
	{
		$http = $this->make_http();
		$http->method = 'feed.xml';

		self::assertSame('', $http->document_end());
	}

	public function test_answer_is_xml_when_method_of_request_is_xml(): void
	{
		$http = $this->make_http();

		self::assertFalse($http->is_xml_response());

		$http->method = 'feed.xml';

		self::assertTrue($http->is_xml_response());
	}

	public function test_json_response_throws_output_of_handler_away(): void
	{
		$http = $this->make_http();

		$output = $this->capture(static function () use ($http): void {
			echo 'the output of the handler';
			$http->json_response(['ok' => true]);
		});

		self::assertSame('{"ok":true}', $output);
		self::assertSame('application/json; charset=utf-8', $http->headers['Content-Type'] ?? '');
		self::assertSame('11', $http->headers['Content-Length'] ?? '');
		self::assertSame('nosniff', $http->headers['X-Content-Type-Options'] ?? '');
		self::assertSame(200, $http->status);
	}

	public function test_json_response_is_not_stored_in_cache(): void
	{
		$http = $this->make_http();

		$this->capture(static function () use ($http): void {
			$http->check_cache('JsonPage', 'show');
			$http->json_response(['ok' => true]);
			$http->store_cache();
		});

		self::assertSame([], glob(CACHE_PAGE_DIR . '/*') ?: []);
	}

	/*
	 * The helpers
	 */

	/**
	 * Build the response layer with a configuration and a request.
	 *
	 * @param array<string, mixed> $config The configuration of the wiki.
	 * @param array<string, mixed> $server The server variables of the request.
	 */
	private function make_http(array $config = [], array $server = []): RecordingHttp
	{
		$database = new HttpResponseDatabase();

		foreach ($config as $key => $value)
		{
			$database->$key = $value;
		}

		foreach ($server as $key => $value)
		{
			$_SERVER[$key] = $value;
		}

		RecordingHttp::$last = null;

		try {
			$http = new RecordingHttp($database);
		}
		catch (HttpTermination) {
			// The constructor of the response layer ended the request, the
			// object is already there.
			$http = RecordingHttp::$last;
		}

		$http->sess = new HttpResponseSession();

		return $http;
	}

	/**
	 * Run a piece of code and return what it has written.
	 *
	 * The response layer can throw away the buffer of the response, the
	 * helper copes with a buffer that is not there any more. A request that
	 * the response layer ends is not an error of the test.
	 */
	private function capture(callable $callback): string
	{
		$level = ob_get_level();

		ob_start();

		try {
			$callback();
		}
		catch (HttpTermination) {
			// The response layer ended the request, as it should.
		}
		finally {
			$content = '';

			while (ob_get_level() > $level)
			{
				$chunk = ob_get_contents();
				$content = ($chunk === false || $chunk === '') ? $content : $chunk;
				ob_end_clean();
			}

			$chunk = ob_get_contents();
			$content = ($chunk === false || $chunk === '') ? $content : $chunk;
			ob_clean();
		}

		return $content;
	}

	/**
	 * Read a private property of the response layer.
	 */
	private function private_property(RecordingHttp $http, string $name, mixed $value = null): mixed
	{
		$property = new ReflectionProperty(Http::class, $name);

		if (func_num_args() > 2)
		{
			$property->setValue($http, $value);

			return null;
		}

		return $property->getValue($http);
	}

	/**
	 * Remove the files of the cache of the response.
	 */
	private function clear_cache(): void
	{
		foreach (glob(CACHE_PAGE_DIR . '/*') ?: [] as $file)
		{
			@unlink($file);
		}
	}

	/**
	 * Close the session of the visitor.
	 *
	 * The session of the wiki closes itself at the end of the request, the
	 * test closes it right away so that the files of the session do not
	 * outlive the test.
	 */
	private function close_session(Session $session): void
	{
		$session->cf_gc_probability = 0;
		$session->write_close();
	}
}
