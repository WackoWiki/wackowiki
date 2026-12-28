<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The response layer of the wiki.
 *
 * The layer knows how to publish the answer of the request: the closing tags
 * of the answer, the cache of the answer and the validator of the answer.
 * The worker of the end of the request (`ResponseFinalizer`) knows this
 * contract and not the class of the layer: the layer is handed over to the
 * worker, the worker does not reach into the scope of the wiki.
 */
interface ResponseLayer
{
	/**
	 * The closing tags of the answer.
	 *
	 * An answer without closing tags (a feed of the wiki, for example) gets
	 * nothing.
	 */
	public function document_end(): string;

	/**
	 * Write the answer into the cache of the web server.
	 */
	public function store_cache(): void;

	/**
	 * Publish the validator of the answer and negotiate its representation.
	 */
	public function finalize_response(): void;

	/**
	 * The answer is an XML document.
	 *
	 * The method of the request decides it: the feeds of the wiki answer
	 * with an XML document.
	 */
	public function is_xml_response(): bool;

	/**
	 * The answer may be stored in the cache of the web server.
	 */
	public function is_cacheable_response(): bool;

	/**
	 * The language that the browser of the visitor prefers.
	 */
	public function user_agent_language(): string;

	/**
	 * The method of the request, null when the request has none.
	 */
	public function request_method(): ?string;

	/**
	 * The address of the visitor.
	 */
	public function client_ip(): string;
}
