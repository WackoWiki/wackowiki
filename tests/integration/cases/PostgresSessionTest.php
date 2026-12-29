<?php

declare(strict_types=1);

/**
 * Database sessions, binary values and advisory locks on PostgreSQL.
 */
final class PostgresSessionTest extends PostgresTestCase
{
	public function test_binary_session_data_round_trips_through_two_connections(): void
	{
		$first_db = $this->dbal();
		$first = $this->store($first_db);
		$text = "user_profile|s:4:\"Zoë\";binary\\data\x00'O'Brien";

		$first->open_store('Session');
		self::assertTrue($first->write_store('AAAAAAAAAAAAAAAAAAAAA', $text));
		self::assertSame($text, $first->read_store('AAAAAAAAAAAAAAAAAAAAA'));
		$first->close_store();

		$second_db = $this->dbal();
		$second = $this->store($second_db);
		$second->open_store('Session');

		self::assertSame($text, $second->read_store('AAAAAAAAAAAAAAAAAAAAA'));
		self::assertTrue($second->destroy_store());
	}

	public function test_an_advisory_lock_is_held_once_and_released(): void
	{
		$db = $this->dbal();
		$store = $this->store($db);
		$store->open_store('Session');

		$store->read_store('AAAAAAAAAAAAAAAAAAAAA');
		$store->read_store('AAAAAAAAAAAAAAAAAAAAA');

		$locks = (int) $db->load_single('SELECT COUNT(*) AS n FROM pg_locks WHERE locktype = \'advisory\' AND pid = pg_backend_pid()')['n'];
		self::assertSame(1, $locks);

		$store->close_store();

		$locks = (int) $db->load_single('SELECT COUNT(*) AS n FROM pg_locks WHERE locktype = \'advisory\' AND pid = pg_backend_pid()')['n'];
		self::assertSame(0, $locks);
	}

	private function store(Dbal &$db): SessionDbalStoreProbe
	{
		$store = new SessionDbalStoreProbe($db);
		$store->cf_dbal_table_name = 'wacko_session';
		$store->cf_secret = 'the-secret-of-the-integration-test';
		$store->cf_cookie_prefix = '';
		$store->cf_prevent_replay = 0;
		$store->cf_regen_probability = 0;
		$store->cf_gc_probability = 0;
		$store->cf_dbal_lock_timeout = 1;

		return $store;
	}
}
