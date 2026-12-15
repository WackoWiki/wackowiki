<?php

/**
 * The database surface needed by the durable mail queue.
 */
interface MailQueueDatabase
{
	public function driver_name(): string;

	public function is_sqlite(): bool;

	public function table_prefix(): string;

	/**
	 * @return array<string, mixed>|null
	 */
	public function load_single(string $query, bool $docache = false): ?array;

	/**
	 * @return list<array<string, mixed>>
	 */
	public function load_all(string $query, bool $docache = false): array;

	public function sql_query(string $query, int $debug = 0): mixed;

	public function last_affected_rows(): int;

	public function q(?string $data): string;

	public function date(int|string|null $t = null): string;
}
