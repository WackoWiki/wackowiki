<?php

/**
 * The operations of the host that the formatter calls.
 *
 * Syntax parsing stays in the formatter. Links, highlighting, safe HTML and
 * the counters of the rendered page belong to the host; WackoFormatterHost
 * binds them to WackoWiki, and an embedded formatter supplies its own host.
 */
interface FormatterHost
{
	/**
	 * The syntax patterns of the formatter.
	 *
	 * @return array<string, string>
	 */
	public function patterns(): array;

	/**
	 * Render a text with another formatter of the host.
	 *
	 * @param array<int|string, mixed>	$options	The options of the formatter.
	 */
	public function format(string $text, string $formatter, array $options = []): string;

	/**
	 * Prepare a link for the post processor.
	 */
	public function pre_link(string $tag, string $text = '', bool $track = true, int $media_url = 0): string;

	/**
	 * Translate a message of the host.
	 */
	public function translate(string $key): string;

	/**
	 * Take the next number of a heading of the rendered page.
	 */
	public function next_header_number(): int;

	/**
	 * Take the next number of an editable section of the rendered page.
	 */
	public function next_section_number(): int;

	/**
	 * The current timestamp of the host.
	 */
	public function current_time(): int;
}
