<?php

/**
 * The operations of the host that PreFormatter calls.
 */
interface PreFormatterHost
{
	/**
	 * Whether inline code uses the legacy single-delimiter syntax.
	 */
	public function legacy_inline_code(): bool;

	/**
	 * The template of the macro that combines a user and a date.
	 */
	public function name_date_macro(): string;

	/**
	 * The name of the user that the user macro expands to.
	 */
	public function user_name(): string;

	/**
	 * The date and time pattern of the wiki.
	 */
	public function date_time_pattern(): string;

	/**
	 * Format a UNIX timestamp with a pattern of the wiki.
	 */
	public function format_date(int $time, string $pattern): string;

	/**
	 * The current timestamp of the host.
	 */
	public function current_time(): int;
}
