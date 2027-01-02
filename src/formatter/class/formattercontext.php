<?php

/**
 * The explicit configuration and render state of a formatter.
 *
 * The formatter reads the flags of the wiki and the context of the rendered
 * page from this value instead of the engine, the database or the request.
 * The WackoWiki adapter supplies the values; another host supplies its own.
 */
final class FormatterContext
{
	public function __construct(
		public readonly bool $allow_rawhtml = false,
		public readonly bool $disable_safehtml = true,
		public readonly bool $disable_bracketslinks = false,
		public readonly bool $legacy_inline_code = false,
		public readonly bool $disable_wikilinks = false,
		public readonly bool $disable_formatters = false,
		public readonly bool $allow_x11colors = false,
		public readonly bool $section_edit = false,
		public readonly bool $ap_mode = false,
		public readonly int|string|null $page_id = null,
		public readonly bool $new_comment = false,
		public readonly ?bool $noautolinks = null,
		public readonly string $method = '',
		public readonly ?string $section_tag = null,
		public readonly bool $preview = false,
	) {
	}
}
