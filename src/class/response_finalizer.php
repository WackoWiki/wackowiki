<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The worker of the end of the request.
 *
 * The worker publishes the answer of the request: it closes the document,
 * writes the cache of the response and publishes the validator of the answer.
 * It runs when the request ends, also when the request died.
 *
 * The worker gets the objects of the request from the caller, it does not
 * reach into the scope of the wiki. The caller hands the engine over and
 * forgets it: the worker owns the engine and releases it before it measures
 * the answer.
 */
final class ResponseFinalizer
{
	/**
	 * The configuration of the wiki.
	 *
	 * The configuration of the wiki is a `Settings` in the wiki itself. The
	 * worker does not know more of it than the log of the queries and the
	 * diagnostics.
	 *
	 * @var ArrayAccess<string, mixed>|array<string, mixed>
	 */
	private ArrayAccess|array $db;

	/**
	 * The response layer of the wiki.
	 */
	private ResponseLayer $http;

	/**
	 * The engine of the wiki, null when the request did not build one.
	 */
	private ?object $engine;

	/**
	 * The working directory of the request.
	 */
	private string $cwd;

	/**
	 * @param ArrayAccess<string, mixed>|array<string, mixed>	$db		The configuration of the wiki.
	 * @param ResponseLayer	$http	The response layer of the wiki.
	 * @param object|null	$engine	The engine of the wiki, null when the request did not build one.
	 * @param string			$cwd		The working directory of the request.
	 */
	public function __construct(ArrayAccess|array $db, ResponseLayer $http, ?object $engine, string $cwd)
	{
		$this->db = $db;
		$this->http = $http;
		$this->engine = $engine;
		$this->cwd = $cwd;
	}

	/**
	 * Publish the answer of the request.
	 */
	public function finalize(): void
	{
		$complete = false;

		try {
			// Preserve the historical diagnostic order: full disclosure first,
			// then the compact debug console.
			if ($this->engine !== null)
			{
				Diag::full_disclosure($this->db, $this->http, $this->engine, $this->cwd);
			}

			// Full disclosure has rendered the SQL trace. The trace is no longer
			// needed and can retain substantial backtrace data.
			if ($this->db instanceof DiagnosticsConfiguration)
			{
				$this->db->clear_diagnostic_query_log();
			}

			// Inject debug console data before the closing tags.
			if (!$this->http->is_xml_response())
			{
				echo Diag::get_debug_console_html();
			}

			$complete = true;
		}
		finally {
			try {
				// The cached and dynamic responses use the same document suffix.
				// A diagnostic failure must not turn a partial page into a valid
				// representation, so the suffix is added only after diagnostics
				// completed successfully.
				if ($complete && !$this->http->is_xml_response())
				{
					echo $this->http->document_end();
				}

				if ($complete)
				{
					// Publish the exact completed representation. Cache writes are
					// atomic and only anonymous cache-eligible responses are stored.
					try {
						$this->http->store_cache();
					}
					catch (Throwable $e) {
						error_log('[Cache] Unable to store the response cache: ' . $e->getMessage());
					}
				}
			}
			finally {
				// The rendered page is complete. Release the engine and its
				// template/formatter graph before measuring and finalizing the
				// response so the request buffer is not accompanied by a second
				// retained representation.
				$this->engine = null;
				gc_collect_cycles();

				// Publish the validator for the completed response body and
				// negotiate its representation even if diagnostic rendering failed.
				$this->http->finalize_response();
			}
		}
	}
}
