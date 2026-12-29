<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/class/http.php';

if (!defined('CACHE_PAGE_DIR'))
{
	define('CACHE_PAGE_DIR', XML_DIR . '/page-cache');
}

if (!defined('CACHE_CONFIG_DIR'))
{
	define('CACHE_CONFIG_DIR', XML_DIR . '/config-cache');
}

if (!defined('CONFIG_DIR'))
{
	define('CONFIG_DIR', dirname(__DIR__, 3) . '/src/config');
}

if (!defined('CHMOD_SAFE'))
{
	define('CHMOD_SAFE', 0640);
}

if (!is_dir(CACHE_PAGE_DIR))
{
	mkdir(CACHE_PAGE_DIR, 0700, true);
}

if (!is_dir(CACHE_CONFIG_DIR))
{
	mkdir(CACHE_CONFIG_DIR, 0700, true);
}

final class http_test_database
{
	public string $cookie_prefix = 'test_';
	public bool $tls = false;
	public bool $tls_implicit = false;
	public string $base_url = 'https://example.test/';
	public string $reverse_proxy_addresses = '';
	public string $reverse_proxy_header = 'X-Forwarded-For';
	public int $cache_ttl = 600;
	public bool $cache = true;
	public string $language = 'en';
	public bool $multilanguage = false;
	public string $table_prefix = 'w_';
	public array $queries = [];
	public bool $fail_cache_metadata = false;

	public function q($value): string
	{
		return "'" . str_replace("'", "''", (string) $value) . "'";
	}

	public function sql_query(string $query): void
	{
		$this->queries[] = $query;
	}

	public function sql_query_nonfatal(string $query): bool
	{
		$this->queries[] = $query;

		return !$this->fail_cache_metadata;
	}

	public function utc_dt(): string
	{
		return gmdate('Y-m-d H:i:s');
	}
}

final class probe_http extends Http
{
	public array $recorded_headers = [];
	public array $queued_headers = [];
	public bool $use_fake_response_headers = false;
	public bool $force_no_store = false;
	public bool $throw_on_terminate = false;
	public ?string $redirected_to = null;

	protected function ww_set_response_header(string $name, string $value): void
	{
		$this->recorded_headers[$name] = $value;
	}

	protected function ww_response_headers(): array
	{
		return $this->use_fake_response_headers
			? $this->queued_headers
			: parent::ww_response_headers();
	}

	protected function ww_remove_response_headers(): void
	{
		if ($this->use_fake_response_headers)
		{
			$this->queued_headers = [];

			return;
		}

		parent::ww_remove_response_headers();
	}

	protected function ww_add_response_header(string $header, bool $replace = true): void
	{
		if ($this->use_fake_response_headers)
		{
			$this->queued_headers[] = $header;

			return;
		}

		parent::ww_add_response_header($header, $replace);
	}

	public function has_no_store(): bool
	{
		return $this->force_no_store || parent::has_no_store();
	}

	public function status($code): void
	{
		http_response_code((int) $code);
	}

	public function redirect($url, $permanent = false): void
	{
		$this->redirected_to = (string) $url;
		parent::redirect($url, $permanent);
	}

	public function terminate(): void
	{
		if ($this->throw_on_terminate)
		{
			throw new RuntimeException('terminate_called');
		}

		parent::terminate();
	}
}

final class HttpResponseTest extends RegressionTestCase
{
	protected function setUp(): void
	{
		parent::setUp();

		// The response path deliberately suppresses expected cache-miss and
		// TLS probes. Keep those probes from becoming PHPUnit warnings.
		set_error_handler(static fn (): bool => true);
		$this->clear_cache_files();
	}

	protected function tearDown(): void
	{
		restore_error_handler();
		$this->clear_cache_files();

		parent::tearDown();
	}

	private function clear_cache_files(): void
	{
		foreach (glob(CACHE_PAGE_DIR . '/*') ?: [] as $cache_file)
		{
			@unlink($cache_file);
		}
	}

	private function make_http(
		string $accept_encoding = '',
		string $method = 'GET',
		bool $secure = true,
		?http_test_database $database = null
	): probe_http {
		$database ??= new http_test_database();

		$_GET = [];
		$_SERVER['REQUEST_URI'] = '/Page';
		$_SERVER['REQUEST_METHOD'] = $method;
		$_SERVER['SERVER_PORT'] = $secure ? '443' : '80';
		$_SERVER['HTTPS'] = 'off';
		$_SERVER['REMOTE_ADDR'] = '192.0.2.1';
		$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';

		if ($accept_encoding === '')
		{
			unset($_SERVER['HTTP_ACCEPT_ENCODING']);
		}
		else
		{
			$_SERVER['HTTP_ACCEPT_ENCODING'] = $accept_encoding;
		}

		http_response_code(200);

		// Match class/init.php: the request body is captured in one conventional
		// output buffer before Http is constructed.
		ob_start();
		$http = new probe_http($database);
		$http->sess = new regression_session();
		$http->method = 'show';

		$page = new ReflectionProperty(Http::class, 'page');
		$page->setValue($http, 'Page');

		$query = new ReflectionProperty(Http::class, 'query');
		$query->setValue($http, 'q=1');

		$lang = new ReflectionProperty(Http::class, 'lang');
		$lang->setValue($http, 'en');

		return $http;
	}

	private function capture_output(callable $callback): string
	{
		$callback();
		$content = ob_get_contents();
		ob_clean();

		return $content === false ? '' : $content;
	}

	private function finalize_identity_body(string $body, string $accept_encoding = '', string $method = 'GET'): array
	{
		$http = $this->make_http($accept_encoding, $method);
		$output = $this->capture_output(static function () use ($http, $body): void {
			echo $body;
			$http->finalize_response();
		});

		return [$output, $http->recorded_headers, $http];
	}

	private function publish_cache(string $page = 'CachePage', string $body = 'cache body'): array
	{
		$http = $this->make_http();
		$output = $this->capture_output(static function () use ($http, $page, $body): void {
			$http->check_cache($page, 'show');
			echo $body;
			echo $http->document_end();
			$http->store_cache();
			$http->finalize_response();
		});
		$files = glob(CACHE_PAGE_DIR . '/*') ?: [];

		return [$http, $output, $files];
	}

	public function test_etag_digest_and_public_signatures_remain_stable(): void
	{
		$http = $this->make_http('gzip');
		$identifier = 'Page|show|q=1|en';

		self::assertSame(
			hash('sha1', 'body' . 'gzip' . $identifier),
			$http->etag('body')
		);

		$suffix_etag = new ReflectionMethod(Http::class, 'etag_with_suffix');
		self::assertSame(
			hash('sha1', 'body' . 'suffix' . 'gzip' . $identifier),
			$suffix_etag->invoke($http, 'body', 'suffix')
		);

		$etag_method = new ReflectionMethod(Http::class, 'etag');
		$ensure_tls_method = new ReflectionMethod(Http::class, 'ensure_tls');
		$check_cache_method = new ReflectionMethod(Http::class, 'check_cache');
		self::assertSame(1, $etag_method->getNumberOfParameters());
		self::assertSame(1, $ensure_tls_method->getNumberOfParameters());
		self::assertSame(2, $check_cache_method->getNumberOfParameters());

		self::assertTrue($http->etag_matches('*', 'digest'));
		self::assertTrue($http->etag_matches('W/"digest"', 'digest'));
		self::assertTrue($http->etag_matches('"other", "digest"', 'digest'));
		self::assertFalse($http->etag_matches('"other"', 'digest'));
	}

	public function test_identity_response_remains_byte_identical(): void
	{
		$plain = str_repeat('identity body ', 100);
		[$identity, $headers] = $this->finalize_identity_body($plain);

		self::assertSame($plain, $identity);
		self::assertSame((string) strlen($identity), $headers['Content-Length'] ?? '');
		self::assertArrayHasKey('ETag', $headers);
	}

	public function test_gzip_response_round_trips_exactly(): void
	{
		$plain = str_repeat('response body ', 100);
		[$compressed, $headers] = $this->finalize_identity_body($plain, 'gzip');

		self::assertSame(gzencode($plain, 4), $compressed);
		self::assertSame($plain, gzdecode($compressed));
		self::assertSame('gzip', $headers['Content-Encoding'] ?? '');
		self::assertSame((string) strlen($compressed), $headers['Content-Length'] ?? '');
	}

	public function test_gzip_thresholds_remain_unchanged(): void
	{
		foreach ([
			859 => false,
			860 => true,
			(1 << 20) => true,
			(1 << 20) + 1 => false,
		] as $total_length => $expects_gzip)
		{
			$body = str_repeat('x', $total_length);
			[$output, $headers] = $this->finalize_identity_body($body, 'gzip');

			self::assertSame($expects_gzip, isset($headers['Content-Encoding']));
			$expected_length = $expects_gzip
				? strlen(gzencode($body, 4))
				: $total_length;
			self::assertSame($expected_length, strlen($output));
		}
	}

	public function test_xgzip_keeps_precedence_over_gzip(): void
	{
		[, $headers] = $this->finalize_identity_body(str_repeat('x', 1000), 'gzip, x-gzip');

		self::assertSame('x-gzip', $headers['Content-Encoding'] ?? '');
	}

	public function test_head_uses_get_representation_headers_without_sending_a_body(): void
	{
		$plain = str_repeat('head body ', 100);
		[$output, $headers] = $this->finalize_identity_body($plain, 'gzip', 'HEAD');

		self::assertSame('', $output);
		self::assertSame('gzip', $headers['Content-Encoding'] ?? '');
		self::assertSame(
			(string) strlen(gzencode($plain, 4)),
			$headers['Content-Length'] ?? ''
		);
	}

	public function test_empty_xml_response_has_no_body_or_etag(): void
	{
		$http = $this->make_http();
		$http->method = 'feed.xml';
		$output = $this->capture_output(static function () use ($http): void {
			$http->finalize_response();
		});

		self::assertSame('', $output);
		self::assertSame('0', $http->recorded_headers['Content-Length'] ?? '');
		self::assertArrayNotHasKey('ETag', $http->recorded_headers);
	}

	public function test_nested_output_buffers_are_drained(): void
	{
		$http = $this->make_http();
		$output = $this->capture_output(static function () use ($http): void {
			ob_start();
			echo 'nested response';
			$http->finalize_response();
		});

		self::assertSame('nested response', $output);
	}

	public function test_finalizer_cannot_send_response_twice(): void
	{
		$http = $this->make_http();
		$output = $this->capture_output(static function () use ($http): void {
			echo 'once';
			$http->finalize_response();
			$http->finalize_response();
		});

		self::assertSame('once', $output);
	}

	public function test_cache_miss_and_hit_use_identical_representation_and_validator(): void
	{
		$cache_body = str_repeat('cache body ', 100);
		$miss_http = $this->make_http();
		$miss_output = $this->capture_output(static function () use ($miss_http, $cache_body): void {
			$miss_http->check_cache('CachePage', 'show');
			echo $cache_body;
			echo $miss_http->document_end();
			$miss_http->store_cache();
			$miss_http->finalize_response();
		});

		$hit_http = $this->make_http();
		$hit_output = $this->capture_output(static function () use ($hit_http): void {
			$hit_http->check_cache('CachePage', 'show');
			echo $hit_http->document_end();
			$hit_http->finalize_response();
		});

		self::assertTrue($hit_http->is_cache_hit());
		self::assertSame($miss_output, $hit_output);
		self::assertSame(
			$miss_http->recorded_headers['ETag'] ?? '',
			$hit_http->recorded_headers['ETag'] ?? ''
		);

		$cache_files = glob(CACHE_PAGE_DIR . '/*') ?: [];
		self::assertCount(1, $cache_files);
		self::assertSame(
			$cache_body . Http::DOCUMENT_END,
			file_get_contents($cache_files[0])
		);
	}

	public function test_cache_validator_is_published_only_during_finalization(): void
	{
		$http = $this->make_http();
		$this->capture_output(static function () use ($http): void {
			$http->check_cache('CachePage', 'show');
		});

		self::assertArrayNotHasKey('ETag', $http->recorded_headers);
	}

	public function test_non_get_request_does_not_consume_cached_representation(): void
	{
		$this->publish_cache();

		$http = $this->make_http('', 'PUT');
		$this->capture_output(static function () use ($http): void {
			$http->check_cache('CachePage', 'show');
		});

		self::assertFalse($http->is_cache_hit());
		self::assertSame('MISS', $http->recorded_headers['X-Cache'] ?? '');
	}

	public function test_matching_cache_validator_produces_bodyless304_response(): void
	{
		[$publisher] = $this->publish_cache();
		$cache_etag = $publisher->recorded_headers['ETag'] ?? '';
		$_SERVER['HTTP_IF_NONE_MATCH'] = $cache_etag;

		$http = $this->make_http();
		$output = $this->capture_output(static function () use ($http): void {
			$http->check_cache('CachePage', 'show');
			$http->finalize_response();
		});

		self::assertTrue($http->is_cache_hit());
		self::assertSame(304, http_response_code());
		self::assertSame('', $output);
		self::assertArrayNotHasKey('Content-Length', $http->recorded_headers);
	}

	public function test_dynamic_conditional_response_produces_bodyless304_response(): void
	{
		$body = str_repeat('dynamic body ', 100);
		$http = $this->make_http();
		$this->capture_output(static function () use ($http, $body): void {
			echo $body;
			$http->finalize_response();
		});
		$etag = $http->recorded_headers['ETag'] ?? '';

		$_SERVER['HTTP_IF_NONE_MATCH'] = $etag;
		$conditional_http = $this->make_http();
		$output = $this->capture_output(static function () use ($conditional_http, $body): void {
			echo $body;
			$conditional_http->finalize_response();
		});

		self::assertSame('', $output);
		self::assertSame(304, http_response_code());
		self::assertSame($etag, $conditional_http->recorded_headers['ETag'] ?? '');
	}

	public function test_empty_and_legacy_zero_cache_files_are_misses(): void
	{
		[, , $cache_files] = $this->publish_cache();
		self::assertCount(1, $cache_files);

		foreach (['', '0'] as $legacy_body)
		{
			file_put_contents($cache_files[0], $legacy_body);
			$http = $this->make_http();
			$this->capture_output(static function () use ($http): void {
				$http->check_cache('CachePage', 'show');
			});

			self::assertFalse($http->is_cache_hit());
		}
	}

	public function test_legacy_cache_artifact_without_document_suffix_remains_readable(): void
	{
		[, , $cache_files] = $this->publish_cache();
		self::assertCount(1, $cache_files);
		$legacy_body = 'legacy cache body';
		file_put_contents($cache_files[0], $legacy_body);

		$http = $this->make_http();
		$output = $this->capture_output(static function () use ($http): void {
			$http->check_cache('CachePage', 'show');
			echo $http->document_end();
			$http->finalize_response();
		});
		$expected = $legacy_body . Http::DOCUMENT_END;

		self::assertSame($expected, $output);
		self::assertSame(
			'"' . $http->etag($expected) . '"',
			$http->recorded_headers['ETag'] ?? ''
		);
	}

	public function test_cache_metadata_failure_does_not_replace_completed_response(): void
	{
		$database = new http_test_database();
		$database->fail_cache_metadata = true;
		$http = $this->make_http('', 'GET', true, $database);
		$body = 'completed response after cache lock';
		$output = $this->capture_output(static function () use ($http, $body): void {
			$http->check_cache('CacheFailurePage', 'show');
			echo $body;
			echo $http->document_end();
			$http->store_cache();
			$http->finalize_response();
		});

		self::assertSame($body . Http::DOCUMENT_END, $output);
		self::assertSame([], glob(CACHE_PAGE_DIR . '/*') ?: []);
	}

	public function test_authenticated_response_does_not_receive_etag(): void
	{
		$http = $this->make_http();
		$http->sess->user_profile = ['user_id' => 1, 'user_name' => 'tester'];
		$this->capture_output(static function () use ($http): void {
			echo 'authenticated';
			$http->finalize_response();
		});

		self::assertArrayNotHasKey('ETag', $http->recorded_headers);
	}

	public function test_server_no_store_response_does_not_receive_etag(): void
	{
		$http = $this->make_http();
		$http->force_no_store = true;
		$this->capture_output(static function () use ($http): void {
			echo 'no store';
			$http->finalize_response();
		});

		self::assertArrayNotHasKey('ETag', $http->recorded_headers);
	}

	public function test_client_only_no_store_still_uses_server_cache(): void
	{
		$body = 'client no store';
		$miss_http = $this->make_http();
		$miss_output = $this->capture_output(static function () use ($miss_http, $body): void {
			$miss_http->check_cache('ClientNoStorePage', 'show');
			$miss_http->no_cache();
			echo $body;
			echo $miss_http->document_end();
			$miss_http->store_cache();
			$miss_http->finalize_response();
		});
		$cache_control = $miss_http->recorded_headers['Cache-Control'] ?? '';

		self::assertStringContainsStringIgnoringCase('no-store', $cache_control);
		self::assertArrayHasKey('ETag', $miss_http->recorded_headers);

		$hit_http = $this->make_http();
		$hit_output = $this->capture_output(static function () use ($hit_http): void {
			$hit_http->check_cache('ClientNoStorePage', 'show');
			$hit_http->finalize_response();
		});

		self::assertTrue($hit_http->is_cache_hit());
		self::assertSame($miss_output, $hit_output);
		self::assertSame(
			$miss_http->recorded_headers['ETag'] ?? '',
			$hit_http->recorded_headers['ETag'] ?? ''
		);
	}

	public function test_disabling_server_cache_disables_response_validator(): void
	{
		$http = $this->make_http();
		$this->capture_output(static function () use ($http): void {
			$http->check_cache('ServerNoStorePage', 'show');
			echo 'server no store';
			$http->no_cache(false);
			$http->finalize_response();
		});

		self::assertArrayNotHasKey('ETag', $http->recorded_headers);
	}

	public function test_cache_hit_keeps_opened_snapshot_when_file_is_replaced(): void
	{
		[$seed_http, $seed_output, $cache_files] = $this->publish_cache('ReplacementPage', 'replacement snapshot body');
		self::assertCount(1, $cache_files);
		$cache_file = $cache_files[0];
		$replacement_file = $cache_file . '.replacement';
		file_put_contents($replacement_file, 'replacement cache body');

		$http = $this->make_http();
		$output = $this->capture_output(static function () use ($http, $cache_file, $replacement_file): void {
			$http->check_cache('ReplacementPage', 'show');
			self::assertTrue($http->is_cache_hit());

			if (!@rename($replacement_file, $cache_file))
			{
				throw new RuntimeException('Unable to replace the cache file');
			}

			echo $http->document_end();
			$http->finalize_response();
		});

		self::assertSame($seed_output, $output);
		self::assertSame(
			$seed_http->recorded_headers['ETag'] ?? '',
			$http->recorded_headers['ETag'] ?? ''
		);
	}

	public function test_bodyless_statuses_do_not_receive_content_length(): void
	{
		foreach ([100, 204, 205, 304] as $status)
		{
			$http = $this->make_http();
			http_response_code($status);
			$this->capture_output(static function () use ($http): void {
				echo 'discarded body';
				$http->finalize_response();
			});

			self::assertArrayNotHasKey('Content-Length', $http->recorded_headers);
		}
	}

	public function test_redirect_discards_stale_output(): void
	{
		$http = $this->make_http();
		$http->throw_on_terminate = true;
		$thrown = false;
		$output = $this->capture_output(static function () use ($http, &$thrown): void {
			echo 'discarded redirect body';

			try {
				$http->redirect('/target');
			}
			catch (RuntimeException $exception) {
				$thrown = $exception->getMessage() === 'terminate_called';
			}
		});

		self::assertTrue($thrown);
		self::assertSame('', $output);
		self::assertSame('0', $http->recorded_headers['Content-Length'] ?? '');
	}

	public function test_mandatory_tls_redirect_is_independent_of_optional_tls(): void
	{
		$database = new http_test_database();
		$database->tls_implicit = true;
		$http = $this->make_http('', 'GET', false, $database);
		$http->throw_on_terminate = true;
		$thrown = false;

		try {
			$http->ensure_tls('http://example.test/Page');
		}
		catch (RuntimeException $exception) {
			$thrown = $exception->getMessage() === 'terminate_called';
		}

		self::assertTrue($thrown);
		self::assertSame('https://example.test/Page', $http->redirected_to);
	}

	public function test_forwarded_tls_requires_trusted_immediate_proxy(): void
	{
		$_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
		$untrusted_http = $this->make_http('', 'GET', false);
		self::assertFalse($untrusted_http->tls_session);

		$database = new http_test_database();
		$database->reverse_proxy_addresses = '192.0.2.1';
		$trusted_http = $this->make_http('', 'GET', false, $database);
		self::assertTrue($trusted_http->tls_session);
	}

	public function test_early_json_response_discards_stale_nested_output(): void
	{
		$http = $this->make_http('gzip');
		$output = $this->capture_output(static function () use ($http): void {
			echo 'stale handler output';
			ob_start();
			echo 'stale nested output';
			$http->json_response(['ok' => true]);
		});

		self::assertSame('{"ok":true}', $output);
		self::assertSame('11', $http->recorded_headers['Content-Length'] ?? '');
		self::assertArrayNotHasKey('Content-Encoding', $http->recorded_headers);
	}

	public function test_static_response_preserves_only_session_cookie_headers(): void
	{
		$static_file = XML_DIR . '/static-response-' . getmypid() . '.txt';
		file_put_contents($static_file, str_repeat('static body ', 100));

		try {
			$http = $this->make_http();
			$http->use_fake_response_headers = true;
			$http->queued_headers = [
				'Set-Cookie: session=test-cookie; Path=/',
				'X-Replace-Me: old',
			];
			$output = $this->capture_output(static function () use ($http, $static_file): void {
				$http->sendfile($static_file);
			});

			self::assertSame(str_repeat('static body ', 100), $output);
			self::assertSame(
				['Set-Cookie: session=test-cookie; Path=/'],
				$http->queued_headers
			);
		}
		finally {
			@unlink($static_file);
		}
	}

	public function test_static_head_describes_negotiated_gzip_representation(): void
	{
		$static_file = XML_DIR . '/static-response-' . getmypid() . '.txt';
		$static_body = str_repeat('static body ', 100);
		file_put_contents($static_file, $static_body);

		try {
			$http = $this->make_http('gzip', 'HEAD');
			$output = $this->capture_output(static function () use ($http, $static_file): void {
				$http->sendfile($static_file);
			});

			self::assertSame('', $output);
			self::assertSame('gzip', $http->recorded_headers['Content-Encoding'] ?? '');
			self::assertSame(
				(string) strlen(gzencode($static_body, 4)),
				$http->recorded_headers['Content-Length'] ?? ''
			);
		}
		finally {
			@unlink($static_file);
		}
	}
}
