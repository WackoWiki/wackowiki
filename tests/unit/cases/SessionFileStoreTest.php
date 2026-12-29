<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the store of the sessions in the files.
 *
 * The store of the wiki keeps the session of the visitor in a file below
 * the directory of the cache, the name of the file is the hash of the id of
 * the session and the data of the session is encrypted. A store that loses
 * the session of the visitor loses the login of the visitor, a store that
 * writes the data of the visitor in the clear leaks it.
 */
final class SessionFileStoreTest extends UnitTestCase
{
	/**
	 * The directory of the sessions of the test.
	 */
	private string $directory = '';

	protected function setUp(): void
	{
		parent::setUp();

		$this->directory = $this->temporary_directory('sessions');

		$_COOKIE = [];
		$_SERVER['HTTP_USER_AGENT'] = 'the-agent-of-the-test';
		unset($_SERVER['HTTP_REFERER']);
	}

	protected function tearDown(): void
	{
		$_COOKIE = [];

		parent::tearDown();
	}

	/*
	 * The files of the sessions
	 */

	public function test_session_is_written_to_a_file(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');

		self::assertTrue($store->write_store($this->id(), 'the data of the session'));
		self::assertCount(1, $this->session_files());
	}

	public function test_data_of_session_is_encrypted(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');

		$files = $this->session_files();

		self::assertCount(1, $files);
		self::assertStringNotContainsString('the data of the session', (string) file_get_contents($files[0]));
	}

	public function test_session_is_read_back(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');

		self::assertSame('the data of the session', $store->read_store($this->id()));
	}

	public function test_tampered_session_file_is_not_read(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');
		$store->close_store();

		$files = $this->session_files();
		self::assertCount(1, $files);
		$data = file_get_contents($files[0]);
		self::assertIsString($data);
		$data[0] = $data[0] ^ "\x01";
		file_put_contents($files[0], $data);

		self::assertFalse($store->read_store($this->id()));
	}

	public function test_truncated_session_file_is_not_read(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');
		$store->close_store();

		$files = $this->session_files();
		self::assertCount(1, $files);
		$data = file_get_contents($files[0]);
		self::assertIsString($data);
		file_put_contents($files[0], substr($data, 0, 20));

		self::assertFalse($store->read_store($this->id()));
	}

	public function test_session_file_from_another_key_is_not_read(): void
	{
		$first = $this->make_store();
		$first->open_store('Session');
		$first->write_store($this->id(), 'the data of the session');
		$first->close_store();

		$_COOKIE = $first->cookies();
		$_COOKIE['SessionRands'] = Ut::http64_encode(str_repeat("\xA5", 64));

		$second = $this->make_store();
		$second->open_store('Session');

		self::assertFalse($second->read_store($this->id()));
	}

	public function test_session_authentication_uses_constant_time_comparison(): void
	{
		$method = new ReflectionMethod(SessionFileStore::class, 'decrypt');
		$lines = file($method->getFileName());
		self::assertIsArray($lines);
		$source = implode('', array_slice($lines, $method->getStartLine() - 1, $method->getEndLine() - $method->getStartLine() + 1));

		self::assertStringContainsString('!hash_equals($hmacNew, $hmac)', $source);
		self::assertStringNotContainsString('$hmac !== $hmacNew', $source);
	}

	public function test_an_unknown_session_is_not_found(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');

		self::assertFalse($store->read_store($this->id()));
	}

	public function test_file_of_session_depends_on_secret(): void
	{
		$first = $this->make_store();
		$first->open_store('Session');
		$first->write_store($this->id(), 'the data of the session');

		$second = $this->make_store();
		$second->cf_secret = 'another-secret-of-the-test';

		// the key of the encryption is the same, only the name of the file
		// is built with the secret of the wiki
		$_COOKIE = $first->cookies();

		$second->open_store('Session');

		self::assertFalse($second->read_store($this->id()));
	}

	public function test_session_is_destroyed(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');

		self::assertCount(1, $this->session_files());

		$store->destroy_store();

		self::assertCount(0, $this->session_files());
	}

	public function test_garbage_collector_removes_old_files(): void
	{
		$store = $this->make_store();
		$store->cf_gc_maxlifetime = 60;
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');

		$files = $this->session_files();

		self::assertCount(1, $files);

		// the file is older than the lifetime of the sessions
		touch($files[0], time() - 3600);

		self::assertSame(1, $store->collect_store());
		self::assertCount(0, $this->session_files());
	}

	public function test_garbage_collector_keeps_young_files(): void
	{
		$store = $this->make_store();
		$store->cf_gc_maxlifetime = 3600;
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');

		self::assertSame(0, $store->collect_store());
		self::assertCount(1, $this->session_files());
	}

	/*
	 * The session of the wiki
	 */

	public function test_session_of_visitor_is_written_to_file(): void
	{
		$store = $this->make_store();
		$store->start('Session');
		$store['the-data'] = 'the value';
		$store->write_close();

		self::assertCount(1, $this->session_files());
	}

	public function test_session_of_visitor_is_read_from_file(): void
	{
		$first = $this->make_store();
		$first->start('Session');
		$first['the-data'] = 'the value';
		$first->write_close();

		$second = $this->make_store();
		$_COOKIE = $first->cookies();
		$second->start('Session');

		self::assertSame('the value', $second['the-data']);
		self::assertSame($first->id(), $second->id());
	}

	public function test_key_of_encryption_is_sent_to_visitor(): void
	{
		$store = $this->make_store();
		$store->start('Session');

		self::assertNotNull($store->cookie('SessionRands'));
	}

	/*
	 * The files of the sessions that are gone
	 */

	public function test_session_of_visitor_is_new_when_file_of_session_is_gone(): void
	{
		$first = $this->make_store();
		$first->start('Session');
		$first['the-data'] = 'the value';
		$first->write_close();

		// The file of the session is gone: the garbage collector of the
		// store or the hand of the administrator removed it.
		$this->remove_session_files();

		$second = $this->make_store();
		$_COOKIE = $first->cookies();
		$second->start('Session');

		// The visitor gets a new session, the wiki does not stall.
		self::assertNotSame($first->id(), $second->id());
		self::assertFalse(isset($second['the-data']));
		self::assertCount(1, $this->session_files());
	}

	public function test_directory_of_session_is_created_again(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');
		$store->close_store();

		// The file of the session and the directory that holds it are gone.
		$this->remove_session_files();

		self::assertTrue($store->write_store($this->id(), 'the data of the session'));
		self::assertCount(1, $this->session_files());
		self::assertSame('the data of the session', $store->read_store($this->id()));
	}

	public function test_store_does_not_warn_when_directory_of_session_is_gone(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');
		$store->close_store();

		// The garbage collector of the store removes the directory of the
		// file of the session while the request of the visitor holds it.
		$store->remove_dir_before_open = true;

		$warnings = $this->collect_warnings(function () use ($store): void
		{
			self::assertTrue($store->write_store($this->id(), 'the data of the session'));
		});

		self::assertSame([], $warnings);
		self::assertCount(1, $this->session_files());
	}

	public function test_store_does_not_warn_when_file_of_session_is_gone(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');
		$store->close_store();

		// The garbage collector of the store removes the file of the
		// session while the request of the visitor holds it.
		$store->remove_file_before_open = true;

		$warnings = $this->collect_warnings(function () use ($store): void
		{
			// The file of the session is gone: the store holds no session.
			self::assertFalse($store->read_store($this->id()));
		});

		self::assertSame([], $warnings);
	}

	public function test_store_does_not_warn_when_file_of_session_is_removed_while_it_is_open(): void
	{
		$store = $this->make_store();
		$store->open_store('Session');
		$store->write_store($this->id(), 'the data of the session');
		$store->close_store();

		// The garbage collector of the store removes the file of the
		// session after the store has opened it.
		$store->remove_file_after_open = true;

		$warnings = $this->collect_warnings(function () use ($store): void
		{
			// The file of the session is gone: the store holds no session.
			self::assertFalse($store->read_store($this->id()));
		});

		self::assertSame([], $warnings);
	}

	/*
	 * The helpers of the test
	 */

	/**
	 * A store of the sessions of the test.
	 */
	private function make_store(): SessionFileStoreProbe
	{
		$store = new SessionFileStoreProbe();

		$this->prepare_store($store);

		return $store;
	}

	/**
	 * Prepare a store of the sessions of the test.
	 */
	private function prepare_store(SessionFileStore $store): void
	{
		$store->cf_file_path = $this->directory;
		$store->cf_secret = 'the-secret-of-the-test';
		$store->cf_cookie_prefix = '';
		$store->cf_file_encrypt = 1;
		$store->cf_prevent_replay = 0;
		$store->cf_regen_probability = 0;
		$store->cf_gc_probability = 0;
	}

	/**
	 * The warnings that the code of the test raises.
	 *
	 * The handler of the test leaves the warnings alone that the code of
	 * the wiki suppresses with the `@` operator: a suppressed warning does
	 * not reach the log of the server of PHP. The test raises the level of
	 * the reports of the errors, the runner of the suite lowers it.
	 *
	 * @param callable	$callback	The code of the test.
	 *
	 * @return list<string>
	 */
	private function collect_warnings(callable $callback): array
	{
		$warnings = [];
		$level = error_reporting(E_ALL);

		set_error_handler(static function (int $number, string $message) use (&$warnings): bool
		{
			if (!(error_reporting() & $number))
			{
				// The code of the wiki suppresses the warning.
				return true;
			}

			$warnings[] = $message;

			return true;
		});

		try
		{
			$callback();
		}
		finally
		{
			restore_error_handler();
			error_reporting($level);
		}

		return $warnings;
	}

	/**
	 * Remove the files and the directories of the sessions of the test.
	 */
	private function remove_session_files(): void
	{
		foreach (glob($this->directory . '/*/*/*') ?: [] as $file)
		{
			unlink($file);
		}

		foreach (glob($this->directory . '/*/*') ?: [] as $dir)
		{
			rmdir($dir);
		}

		foreach (glob($this->directory . '/*') ?: [] as $dir)
		{
			rmdir($dir);
		}
	}

	/**
	 * The id of a session of the test.
	 */
	private function id(): string
	{
		return 'AAAAAAAAAAAAAAAAAAAAA';
	}

	/**
	 * The files of the sessions below the directory of the test.
	 *
	 * @return list<string>
	 */
	private function session_files(): array
	{
		$files = [];

		foreach (glob($this->directory . '/*/*/*') ?: [] as $file)
		{
			if (is_file($file))
			{
				$files[] = $file;
			}
		}

		return $files;
	}
}
