<?php

declare(strict_types=1);

/**
 * The memory instrumentation of the wiki code.
 *
 * The file is loaded by the Composer autoloader ("autoload-dev.files"), so
 * that a measurement in the wiki code is a single call:
 *
 *     mem_trace('edit: before body');
 *     mem_budget('edit: before body', 8.0);
 *
 * The implementation lives in tools/MemTrace.php, the profiler that reads
 * the log file in tools/bin/mem-profile.php. See tools/README.md.
 */

use WackoWiki\Tools\MemTrace;

if (!function_exists('mem_trace'))
{
	/**
	 * Write one event into the log file of the instrumentation.
	 *
	 * @param string $label The place in the code that is measured.
	 * @param string $stage The phase of the request, e.g. "render" or "cache".
	 */
	function mem_trace(string $label, string $stage = ''): void
	{
		MemTrace::trace($label, $stage);
	}

	/**
	 * Report a request that uses more memory than expected.
	 *
	 * @param string $label The place in the code that is measured.
	 * @param float  $max_mb The expected maximum in megabytes.
	 */
	function mem_budget(string $label, float $max_mb): void
	{
		MemTrace::budget($label, $max_mb);
	}

	/**
	 * The identifier of the running request.
	 */
	function mem_req_id(): string
	{
		return MemTrace::request_id();
	}
}
