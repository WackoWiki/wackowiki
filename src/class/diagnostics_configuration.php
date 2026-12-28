<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The configuration values that the diagnostics panel reads from the data
 * layer.
 *
 * The settings of the wiki are readable as an array and as properties. The
 * panel needs both views: the values of the configuration and the state of
 * the SQL trace. This contract exposes the state of the trace without
 * exposing the whole implementation of the data layer.
 *
 * @extends ArrayAccess<string, mixed>
 */
interface DiagnosticsConfiguration extends ArrayAccess
{
	/**
	 * The time that the queries of the request took.
	 */
	public function diagnostic_query_time(): float;

	/**
	 * The trace of the queries of the request.
	 *
	 * @return list<array{string, float, int, string}>
	 */
	public function diagnostic_query_log(): array;

	/**
	 * Forget the trace of the queries of the request.
	 */
	public function clear_diagnostic_query_log(): void;
}
