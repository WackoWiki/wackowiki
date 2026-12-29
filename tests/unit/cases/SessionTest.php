<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the session of the wiki.
 *
 * The class Session holds the identity of the visitor: the id of the
 * session, the nonces that protect the forms of the wiki and the messages
 * that survive one request. A session that accepts a forged id or a forged
 * nonce is a hole in the wiki, so the class is tested on its own, with a
 * store that keeps the sessions in memory.
 */
final class SessionTest extends UnitTestCase
{
	/**
	 * The agent of the visitor of the test.
	 */
	private const USER_AGENT = 'the-agent-of-the-test';

	protected function setUp(): void
	{
		parent::setUp();

		$_COOKIE = [];
		$_SERVER['HTTP_USER_AGENT'] = self::USER_AGENT;
		unset($_SERVER['HTTP_REFERER']);
	}

	protected function tearDown(): void
	{
		$_COOKIE = [];

		parent::tearDown();
	}

	/*
	 * The name of the session
	 */

	public function test_session_starts_with_a_name(): void
	{
		$session = $this->make_session();

		self::assertTrue($session->start('Session'));
		self::assertTrue($session->active());
		self::assertSame('Session', $session->name());
	}

	public function test_name_of_session_is_filtered(): void
	{
		$session = $this->make_session();
		$session->start('Ses sion;<>');

		self::assertSame('Session', $session->name());
	}

	public function test_a_name_of_digits_is_not_used(): void
	{
		$session = $this->make_session();
		$session->start('12345');

		self::assertSame('sesid', $session->name());
	}

	public function test_a_session_without_a_name_uses_default_name(): void
	{
		$session = $this->make_session();
		$session->start();

		self::assertSame('sesid', $session->name());
	}

	public function test_name_of_session_survives_start(): void
	{
		$session = $this->make_session();
		$session->start('Session');
		$session->start('Another');

		self::assertSame('Session', $session->name());
	}

	public function test_session_is_not_started_twice(): void
	{
		$session = $this->make_session();
		$session->start('Session');

		$id = $session->id();

		self::assertTrue($session->start('Session'));
		self::assertSame($id, $session->id());
	}

	/*
	 * The id of the session
	 */

	public function test_id_of_session_is_generated(): void
	{
		$session = $this->make_session();
		$session->start('Session');

		self::assertMatchesRegularExpression('/^[a-zA-Z\d]{21}$/', (string) $session->id());
	}

	public function test_session_is_resumed_with_id_of_cookie(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->start('Session');
		$first['the-data'] = 'the value';
		$first->terminator(getcwd());

		$second = $this->make_session($storage);
		$this->send_cookies($first);
		$second->start('Session');

		self::assertSame('the value', $second['the-data']);
		self::assertSame($first->id(), $second->id());
		self::assertNull($second->message());
	}

	public function test_a_forged_id_in_cookie_is_ignored(): void
	{
		$session = $this->make_session();
		$_COOKIE['Session'] = 'AAAAAAAAAAAAAAAAAAAAA';

		$session->start('Session');

		self::assertNotSame('AAAAAAAAAAAAAAAAAAAAA', $session->id());
	}

	public function test_an_id_with_wrong_format_is_ignored(): void
	{
		$session = $this->make_session();
		$_COOKIE['Session'] = 'the-id-of-the-visitor';

		$session->start('Session');

		self::assertNotSame('the-id-of-the-visitor', $session->id());
	}

	public function test_a_cookie_with_an_array_is_ignored(): void
	{
		$session = $this->make_session();
		$_COOKIE['Session'] = ['AAAAAAAAAAAAAAAAAAAAA'];

		// A visitor can send a cookie with an array as its value, the
		// session must not end the request with a fatal error.
		$session->start('Session');

		self::assertNotNull($session->id());
	}

	public function test_a_cookie_with_an_array_is_not_a_value(): void
	{
		$session = $this->make_session();
		$_COOKIE['Session'] = ['the-value'];

		self::assertNull($session->get_cookie('Session'));
	}

	public function test_session_is_not_started_with_an_array_as_id(): void
	{
		$session = $this->make_session();

		// The id of the session can also be given by the caller of the
		// wiki, it must not end the request with a fatal error either.
		$session->start('Session', ['AAAAAAAAAAAAAAAAAAAAA']);

		self::assertNotNull($session->id());
	}

	public function test_id_of_cookie_is_ignored_when_referer_does_not_match(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->cf_referer_check = 'example.test';
		$first->start('Session');
		$first->terminator(getcwd());

		$second = $this->make_session($storage);
		$second->cf_referer_check = 'example.test';
		$this->send_cookies($first);
		$_SERVER['HTTP_REFERER'] = 'https://evil.test/';
		$second->start('Session');

		self::assertNotSame($first->id(), $second->id());
	}

	public function test_id_of_cookie_is_used_when_referer_matches(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->cf_referer_check = 'example.test';
		$first->start('Session');
		$first->terminator(getcwd());

		$second = $this->make_session($storage);
		$second->cf_referer_check = 'example.test';
		$this->send_cookies($first);
		$_SERVER['HTTP_REFERER'] = 'https://example.test/wiki/Start';
		$second->start('Session');

		self::assertSame($first->id(), $second->id());
	}

	public function test_session_without_a_referer_is_not_broken(): void
	{
		$session = $this->make_session();
		$session->cf_referer_check = 'example.test';
		$_COOKIE['Session'] = 'AAAAAAAAAAAAAAAAAAAAA';

		// The visitor did not send a referer, the wiki must not warn about
		// the missing header.
		unset($_SERVER['HTTP_REFERER']);

		$session->start('Session');

		self::assertNotNull($session->id());
	}

	/*
	 * The state machine of the session
	 */

	public function test_session_is_regenerated_when_user_agent_changes(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->terminator(getcwd());

		$_SERVER['HTTP_USER_AGENT'] = 'another agent';

		$second = $this->make_session($storage);
		$this->send_cookies($first);
		$second->start('Session');

		self::assertNotSame($first->id(), $second->id());
		self::assertSame('ua', $second->message());
	}

	public function test_session_is_kept_when_user_agent_is_similar_enough(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->terminator(getcwd());

		// One changed character in this short agent still scores above 95%.
		$_SERVER['HTTP_USER_AGENT'] = substr(self::USER_AGENT, 0, -1) . 'X';

		$second = $this->make_session($storage);
		$this->send_cookies($first);
		$second->start('Session');

		self::assertSame($first->id(), $second->id());
		self::assertNull($second->message());
	}

	public function test_identical_long_user_agent_is_kept(): void
	{
		$storage = new SessionStorage();
		$_SERVER['HTTP_USER_AGENT'] = str_repeat('a', 300);

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->terminator(getcwd());

		$second = $this->make_session($storage);
		$this->send_cookies($first);
		$second->start('Session');

		self::assertSame($first->id(), $second->id());
		self::assertNull($second->message());
	}

	public function test_long_near_user_agent_is_rejected_without_fuzzy_comparison(): void
	{
		$storage = new SessionStorage();
		$_SERVER['HTTP_USER_AGENT'] = str_repeat('a', 300);

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->terminator(getcwd());

		// A fuzzy comparison would accept this near-match, but its cost is not
		// bounded. The conservative result is a new session instead of CPU work.
		$_SERVER['HTTP_USER_AGENT'] = str_repeat('a', 299) . 'b';

		$second = $this->make_session($storage);
		$this->send_cookies($first);
		$second->start('Session');

		self::assertNotSame($first->id(), $second->id());
		self::assertSame('ua', $second->message());
	}

	public function test_user_agent_comparison_has_exact_fast_path_and_bound(): void
	{
		$method = new ReflectionMethod(Session::class, 'user_agent_matches');
		$lines = file($method->getFileName());
		self::assertIsArray($lines);
		$source = implode('', array_slice($lines, $method->getStartLine() - 1, $method->getEndLine() - $method->getStartLine() + 1));
		$exact = strpos($source, 'if ($previous === $this->user_agent)');
		$limit = strpos($source, 'USER_AGENT_FUZZY_LIMIT');
		$fuzzy = strpos($source, 'similar_text(');

		self::assertNotFalse($exact);
		self::assertNotFalse($limit);
		self::assertNotFalse($fuzzy);
		self::assertLessThan($fuzzy, $exact);
		self::assertLessThan($fuzzy, $limit);
		self::assertStringContainsString('return $percent >= 95;', $source);
	}

	public function test_session_is_regenerated_when_address_of_visitor_changes(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->cf_ip = '10.0.0.1';
		$first->start('Session');
		$first->terminator(getcwd());

		$second = $this->make_session($storage);
		$second->cf_ip = '10.0.0.2';
		$this->send_cookies($first);
		$second->start('Session');

		self::assertNotSame($first->id(), $second->id());
		self::assertSame('ip', $second->message());
	}

	public function test_session_is_regenerated_when_session_is_too_long(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->terminator(getcwd());

		$this->age_session($storage, $first->id(), ['__started' => time() - 8000]);

		$second = $this->make_session($storage);
		$this->send_cookies($first);
		$second->start('Session');

		self::assertNotSame($first->id(), $second->id());
		self::assertSame('max_session', $second->message());
	}

	public function test_session_is_regenerated_when_visitor_was_idle_for_too_long(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->terminator(getcwd());

		$this->age_session($storage, $first->id(), ['__updated' => time() - 2000]);

		$second = $this->make_session($storage);
		$this->send_cookies($first);
		$second->start('Session');

		self::assertNotSame($first->id(), $second->id());
		self::assertSame('max_idle', $second->message());
	}

	public function test_session_is_kept_when_it_is_young(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->terminator(getcwd());

		$second = $this->make_session($storage);
		$this->send_cookies($first);
		$second->start('Session');

		self::assertSame($first->id(), $second->id());
		self::assertNull($second->message());
	}

	public function test_replay_of_session_is_detected(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->terminator(getcwd());

		$second = $this->make_session($storage);
		$this->send_cookies($first);

		// the browser does not send the nonce of the replay protection
		unset($_COOKIE['SessionNoReplay']);

		$second->start('Session');

		self::assertSame('replay', $second->message());
		self::assertNotSame($first->id(), $second->id());
	}

	public function test_data_of_session_is_written_when_it_is_closed(): void
	{
		$storage = new SessionStorage();

		$session = $this->make_session($storage);
		$session->start('Session');
		$session['the-data'] = 'the value';
		$session->write_close();

		self::assertArrayHasKey((string) $session->id(), $storage->sessions);

		$data = Ut::unserialize($storage->sessions[$session->id()]);

		self::assertSame('the value', $data['the-data']);
		self::assertFalse($session->active());
	}

	public function test_restart_removes_data_of_visitor(): void
	{
		$storage = new SessionStorage();

		$session = $this->make_session($storage);
		$session->start('Session');
		$session['the-data'] = 'the value';

		self::assertTrue($session->restart());
		self::assertFalse(isset($session['the-data']));
	}

	public function test_restart_destroys_old_session(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->terminator(getcwd());

		$second = $this->make_session($storage);
		$this->send_cookies($first);
		$second->start('Session');
		$second['the-data'] = 'the value';

		$old = $second->id();

		self::assertTrue($second->restart());
		self::assertNotSame($old, $second->id());
		self::assertArrayNotHasKey((string) $old, $storage->sessions);
	}

	public function test_log_of_regenerations_is_shortened(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->terminator(getcwd());

		// a session that was regenerated many times
		$log = [];

		for ($i = 0; $i < 15; ++$i)
		{
			$log[] = [time() - 100 + $i, 'the regeneration'];
		}

		$this->age_session($storage, $first->id(), [
			'sticky__log'	=> $log,
			'__regenerated'	=> time() - 10,
		]);

		$second = $this->make_session($storage);
		$second->cf_regen_time = 0;
		$this->send_cookies($first);
		$second->start('Session');

		$shortened = $second['sticky__log'];

		self::assertCount(12, $shortened);
		self::assertSame($log[0], $shortened[0]);
		self::assertSame('...', $shortened[1]);
		self::assertSame($log[14], $shortened[10]);
		self::assertSame([time(), ''], $shortened[11]);
	}

	/*
	 * The nonces
	 */

	public function test_a_nonce_is_accepted(): void
	{
		$session = $this->make_session();
		$session->start('Session');

		$code = $session->create_nonce('TheAction');

		self::assertTrue($session->verify_nonce('TheAction', $code));
	}

	public function test_a_nonce_is_accepted_only_once(): void
	{
		$session = $this->make_session();
		$session->start('Session');

		$code = $session->create_nonce('TheAction');

		self::assertTrue($session->verify_nonce('TheAction', $code));
		self::assertFalse($session->verify_nonce('TheAction', $code));
	}

	public function test_a_forged_nonce_is_rejected(): void
	{
		$session = $this->make_session();
		$session->start('Session');

		self::assertFalse($session->verify_nonce('TheAction', 'forged'));
	}

	public function test_a_nonce_of_another_action_is_rejected(): void
	{
		$session = $this->make_session();
		$session->start('Session');

		$code = $session->create_nonce('TheAction');

		self::assertFalse($session->verify_nonce('AnotherAction', $code));
	}

	public function test_an_expired_nonce_is_rejected(): void
	{
		$session = $this->make_session();
		$session->start('Session');

		$code = $session->create_nonce('TheAction', 1);

		// the nonce is one second old
		$this->wait_for_next_second();

		self::assertFalse($session->verify_nonce('TheAction', $code));
	}

	public function test_a_protected_nonce_is_rejected_when_it_is_used_twice(): void
	{
		$session = $this->make_session();
		$session->start('Session');

		$code = $session->create_nonce('TheAction');

		self::assertTrue($session->verify_nonce('TheAction', $code, 3));
		self::assertSame(-1, $session->verify_nonce('TheAction', $code, 3));
	}

	public function test_a_nonce_is_rejected_when_session_has_none(): void
	{
		$session = $this->make_session();

		self::assertFalse($session->verify_nonce('TheAction', 'the-code'));
	}

	/*
	 * The flash messages
	 */

	public function test_flash_message_is_kept_for_next_request(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->set_flash('the-message', 'the value');
		$first->terminator(getcwd());

		$second = $this->make_session($storage);
		$this->send_cookies($first);
		$second->start('Session');

		self::assertSame('the value', $second['the-message']);
	}

	public function test_flash_message_is_removed_after_its_lifetime(): void
	{
		$storage = new SessionStorage();

		$first = $this->make_session($storage);
		$first->start('Session');
		$first->set_flash('the-message', 'the value');
		$first->terminator(getcwd());

		$second = $this->make_session($storage);
		$this->send_cookies($first);
		$second->start('Session');
		$second->terminator(getcwd());

		$third = $this->make_session($storage);
		$this->send_cookies($second);
		$third->start('Session');

		self::assertFalse(isset($third['the-message']));
	}

	/*
	 * The cookies
	 */

	public function test_cookie_of_session_has_configured_flags(): void
	{
		$session = $this->make_session();
		$session->cf_cookie_path = '/wiki';
		$session->cf_cookie_domain = 'example.test';
		$session->cf_cookie_secure = true;
		$session->cf_cookie_httponly = true;
		$session->cf_cookie_samesite = 'Strict';

		$session->setcookie('the-name', 'the value');

		$line = $session->cookie_lines('__Secure-the-name')[0] ?? '';

		self::assertStringContainsString('; path=/wiki', $line);
		self::assertStringContainsString('; domain=example.test', $line);
		self::assertStringContainsString('; secure', $line);
		self::assertStringContainsString('; httponly', $line);
		self::assertStringContainsString('; SameSite=Strict', $line);
	}

	public function test_cookie_of_session_has_no_flags_without_a_configuration(): void
	{
		$session = $this->make_session();
		$session->cf_cookie_httponly = false;
		$session->cf_cookie_samesite = '';

		$session->setcookie('the-name', 'the value');

		$line = $session->cookie_lines('the-name')[0] ?? '';

		self::assertStringNotContainsString('; secure', $line);
		self::assertStringNotContainsString('; httponly', $line);
		self::assertStringNotContainsString('; SameSite=', $line);
	}

	public function test_cookie_of_session_uses_prefix_of_wiki(): void
	{
		$session = $this->make_session();
		$session->cf_cookie_prefix = 'wiki_';

		$session->set_cookie('the-name', 'the-value');

		self::assertNotNull($session->cookie('wiki_the-name'));
	}

	public function test_cookie_of_session_uses_prefix_of_standard(): void
	{
		$session = $this->make_session();
		$session->cf_cookie_secure = true;
		$session->cf_cookie_path = '/';

		$session->setcookie('the-name', 'the value');

		self::assertNotNull($session->cookie('__Host-the-name'));
	}

	public function test_a_cookie_is_sent_only_once_when_it_is_set_again(): void
	{
		$session = $this->make_session();

		$session->setcookie('the-name', 'the-first');
		$session->setcookie('the-name', 'the-second');

		self::assertCount(1, $session->cookie_lines('the-name'));
		self::assertSame('the-second', $session->cookie('the-name'));
	}

	public function test_other_cookies_survive_a_cookie_that_is_set_again(): void
	{
		$session = $this->make_session();

		$session->setcookie('the-first', 'the-value');
		$session->setcookie('the-second', 'the-value');
		$session->setcookie('the-first', 'the-other-value');

		self::assertCount(1, $session->cookie_lines('the-first'));
		self::assertCount(1, $session->cookie_lines('the-second'));
		self::assertSame('the-other-value', $session->cookie('the-first'));
	}

	public function test_a_cookie_is_deleted_with_an_expiry_in_past(): void
	{
		$session = $this->make_session();

		$session->delete_cookie('the-name');

		$line = $session->cookie_lines('the-name')[0] ?? '';

		self::assertStringContainsString('the-name=deleted', $line);
		self::assertStringContainsString('expires=Thu, 01 Jan 1970', $line);
	}

	public function test_cookie_of_session_is_sent_with_id(): void
	{
		$session = $this->make_session();
		$session->start('Session');

		self::assertSame($session->id(), $session->cookie('Session'));
	}

	public function test_persistent_cookie_lives_as_long_as_configuration_says(): void
	{
		$session = $this->make_session();
		$session->cf_cookie_persistent = 30;

		// the lifetime of the cookie is the number of days of the
		// configuration of the wiki
		$session->set_cookie('the-name', 'the-value', 0);

		$line = $session->cookie_lines('the-name')[0] ?? '';

		self::assertSame(1, preg_match('/Max-Age=(\d+)/', $line, $matches));

		$age = (int) $matches[1];

		self::assertGreaterThanOrEqual(30 * DAYSECS - 2, $age);
		self::assertLessThanOrEqual(30 * DAYSECS, $age);
	}

	public function test_cookie_of_session_is_not_persistent_without_a_configuration(): void
	{
		$session = $this->make_session();

		$session->set_cookie('the-name', 'the-value');

		$line = $session->cookie_lines('the-name')[0] ?? '';

		self::assertStringNotContainsString('Max-Age', $line);
	}

	/*
	 * The cache of the response
	 */

	public function test_cache_limiter_sets_header_of_cache(): void
	{
		$session = $this->make_session();
		$session->cf_cache_limiter = 'private';
		$session->cf_cache_mtime = 1600000000;

		$session->start('Session');

		self::assertSame('private, no-cache, max-age=0, must-revalidate', $session->headers['Cache-Control'] ?? '');
		self::assertArrayHasKey('Last-Modified', $session->headers);
	}

	public function test_cache_limiter_of_session_keeps_response_private(): void
	{
		$session = $this->make_session();
		$session->cf_cache_limiter = 'public';

		$session->start('Session');

		self::assertStringStartsWith('private', $session->headers['Cache-Control'] ?? '');
	}

	public function test_cache_limiter_without_a_limiter_sets_no_header(): void
	{
		$session = $this->make_session();
		$session->cf_cache_limiter = 'none';

		$session->start('Session');

		self::assertArrayNotHasKey('Cache-Control', $session->headers);
	}

	/*
	 * The helpers of the test
	 */

	/**
	 * A session of the test.
	 */
	private function make_session(?SessionStorage $storage = null): SessionMemoryStore
	{
		$session = new SessionMemoryStore($storage);

		$session->cf_secret = 'the-secret-of-the-test';
		$session->cf_referer_check = '';
		$session->cf_prevent_replay = 1;
		$session->cf_regen_probability = 0;
		$session->cf_gc_probability = 0;
		$session->cf_max_idle = 1440;
		$session->cf_max_session = 7200;
		$session->cf_regen_time = 500;

		return $session;
	}

	/**
	 * The browser of the visitor sends the cookies of the response back.
	 */
	private function send_cookies(SessionMemoryStore $session): void
	{
		foreach ($session->cookies() as $name => $value)
		{
			$_COOKIE[$name] = $value;
		}
	}

	/**
	 * Make the session of the store older.
	 */
	private function age_session(SessionStorage $storage, string $id, array $values): void
	{
		$data = Ut::unserialize($storage->sessions[$id]);

		$storage->sessions[$id] = Ut::serialize(array_merge($data, $values));
	}

	/**
	 * Wait for the next second.
	 *
	 * The nonce of the session is compared with the clock of the server.
	 */
	private function wait_for_next_second(): void
	{
		$now = time();

		while (time() === $now)
		{
			usleep(1000);
		}
	}
}
