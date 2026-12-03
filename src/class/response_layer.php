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
}
