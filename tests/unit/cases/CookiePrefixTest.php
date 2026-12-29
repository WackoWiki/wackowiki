<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the cookie prefix handler.
 *
 * The prefixes of RFC 6265bis tell the browser that a cookie belongs to the
 * host and not to a sibling of it. The class derives the prefix from the
 * attributes of the cookie, adds it to the name, reads the cookie back and
 * checks that a name matches the prefix that is expected.
 */
final class CookiePrefixTest extends UnitTestCase
{
	/**
	 * The cookies of the request, as they were before the test.
	 *
	 * @var array<string, mixed>
	 */
	private array $cookies = [];

	protected function setUp(): void
	{
		parent::setUp();

		$this->cookies = $_COOKIE;
		$_COOKIE = [];
	}

	protected function tearDown(): void
	{
		$_COOKIE = $this->cookies;

		parent::tearDown();
	}

	/*
	 * determine()
	 */

	public function test_host_prefix_is_used_on_secure_root_cookies_without_domain(): void
	{
		self::assertSame('__Host-', CookiePrefix::determine(true, '/'));
	}

	public function test_secure_prefix_is_used_on_secure_cookies_below_root(): void
	{
		self::assertSame('__Secure-', CookiePrefix::determine(true, '/wiki/'));
	}

	public function test_secure_prefix_is_used_on_secure_cookies_with_a_domain(): void
	{
		// The __Host- prefix forbids a domain attribute.
		self::assertSame('__Secure-', CookiePrefix::determine(true, '/', 'example.org'));
	}

	public function test_no_prefix_is_used_without_https(): void
	{
		self::assertSame('', CookiePrefix::determine(false, '/'));
		self::assertSame('', CookiePrefix::determine(false, '/wiki/'));
	}

	/*
	 * strip()
	 */

	public function test_strip_removes_host_prefix(): void
	{
		self::assertSame('session', CookiePrefix::strip('__Host-session'));
	}

	public function test_strip_removes_secure_prefix(): void
	{
		self::assertSame('session', CookiePrefix::strip('__Secure-session'));
	}

	public function test_strip_keeps_a_name_without_a_prefix(): void
	{
		self::assertSame('session', CookiePrefix::strip('session'));
	}

	public function test_strip_removes_only_one_prefix(): void
	{
		self::assertSame('__Secure-session', CookiePrefix::strip('__Host-__Secure-session'));
	}

	/*
	 * apply()
	 */

	public function test_apply_adds_expected_prefix(): void
	{
		self::assertSame('__Host-session', CookiePrefix::apply('session', true, '/'));
		self::assertSame('__Secure-session', CookiePrefix::apply('session', true, '/wiki/'));
		self::assertSame('session', CookiePrefix::apply('session', false, '/'));
	}

	public function test_apply_is_idempotent(): void
	{
		// The prefix must not be doubled when the name already carries one.
		self::assertSame('__Host-session', CookiePrefix::apply('__Host-session', true, '/'));
		self::assertSame('__Host-session', CookiePrefix::apply('__Secure-session', true, '/'));
	}

	/*
	 * get()
	 */

	public function test_get_reads_cookie_with_expected_prefix(): void
	{
		$_COOKIE['__Host-session'] = 'value';

		self::assertSame('value', CookiePrefix::get('session', true, '/'));
	}

	public function test_get_reads_cookie_without_a_prefix(): void
	{
		$_COOKIE['session'] = 'value';

		self::assertSame('value', CookiePrefix::get('session', false, '/'));
	}

	public function test_get_falls_back_to_cookie_without_a_prefix(): void
	{
		// A wiki that was visited before the prefixes were introduced has
		// cookies without a prefix.
		$_COOKIE['session'] = 'value';

		self::assertSame('value', CookiePrefix::get('session', true, '/'));
	}

	public function test_get_falls_back_to_other_prefix_during_a_migration(): void
	{
		$_COOKIE['__Secure-session'] = 'value';

		self::assertSame('value', CookiePrefix::get('session', true, '/'));
	}

	public function test_get_prefers_expected_prefix_over_fallbacks(): void
	{
		$_COOKIE['__Host-session'] = 'current';
		$_COOKIE['__Secure-session'] = 'older';
		$_COOKIE['session'] = 'oldest';

		self::assertSame('current', CookiePrefix::get('session', true, '/'));
	}

	public function test_get_returns_null_when_cookie_is_missing(): void
	{
		self::assertNull(CookiePrefix::get('session', true, '/'));
		self::assertNull(CookiePrefix::get('session', false, '/'));
	}

	/*
	 * setLocal()
	 */

	public function test_set_local_writes_cookie_with_prefix(): void
	{
		CookiePrefix::setLocal('session', 'value', true, '/');

		self::assertSame('value', $_COOKIE['__Host-session']);
	}

	public function test_set_local_writes_cookie_without_a_prefix_on_plain_http(): void
	{
		CookiePrefix::setLocal('session', 'value', false, '/');

		self::assertSame('value', $_COOKIE['session']);
		self::assertArrayNotHasKey('__Host-session', $_COOKIE);
	}

	public function test_set_local_also_writes_cookie_without_a_prefix(): void
	{
		// The request that sets the cookie still has to find it.
		CookiePrefix::setLocal('session', 'value', true, '/');

		self::assertSame('value', $_COOKIE['session']);
	}

	/*
	 * deleteLocal()
	 */

	public function test_delete_local_removes_every_variant_of_cookie(): void
	{
		$_COOKIE['session'] = 'value';
		$_COOKIE['__Host-session'] = 'value';
		$_COOKIE['__Secure-session'] = 'value';

		CookiePrefix::deleteLocal('session', true, '/');

		self::assertArrayNotHasKey('session', $_COOKIE);
		self::assertArrayNotHasKey('__Host-session', $_COOKIE);
		self::assertArrayNotHasKey('__Secure-session', $_COOKIE);
	}

	/*
	 * validate()
	 */

	public function test_validate_accepts_expected_prefix(): void
	{
		$result = CookiePrefix::validate('__Host-session', true, '/');

		self::assertTrue($result['valid']);
		self::assertSame('Cookie prefix is valid', $result['message']);
	}

	public function test_validate_accepts_a_cookie_without_a_prefix_on_plain_http(): void
	{
		$result = CookiePrefix::validate('session', false, '/');

		self::assertTrue($result['valid']);
		self::assertSame('No prefix required or used', $result['message']);
	}

	public function test_validate_rejects_wrong_prefix(): void
	{
		$result = CookiePrefix::validate('__Secure-session', true, '/');

		self::assertFalse($result['valid']);
		self::assertStringContainsString('__Host-', $result['message']);
	}

	public function test_validate_rejects_a_missing_prefix(): void
	{
		$result = CookiePrefix::validate('session', true, '/');

		self::assertFalse($result['valid']);
		self::assertStringContainsString('__Host-', $result['message']);
	}

	public function test_validate_rejects_a_prefix_on_plain_http(): void
	{
		$result = CookiePrefix::validate('__Host-session', false, '/');

		self::assertFalse($result['valid']);
		self::assertStringContainsString('not allowed', $result['message']);
	}
}
