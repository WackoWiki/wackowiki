<?php

/**
 * The operations of the host that Paragrafica calls.
 *
 * The formatter reads the identity of the rendered page and resolves included
 * page targets through the host instead of the wiki engine.
 */
interface ParagraficaHost
{
	/**
	 * The id of the page that the paragraphs are built for.
	 */
	public function page_id(): string;

	/**
	 * Resolve the target of a link against the context of the page.
	 */
	public function unwrap_link(string $tag): string;

	/**
	 * The current timestamp of the host.
	 */
	public function current_time(): int;
}
