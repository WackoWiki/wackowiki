<?php

/**
 * The WackoWiki host of WackoFormatter.
 *
 * The adapter reads the configuration and the render context of the engine
 * once and hands the formatter an explicit context. The counters of headings
 * and sections remain on the engine because the actions of the wiki read
 * them after the body is compiled.
 */
final class WackoFormatterHost implements FormatterHost
{
	public function __construct(private Wacko $wacko)
	{
	}

	/**
	 * The configuration and render context of the engine.
	 */
	public function context(): FormatterContext
	{
		$wacko		= $this->wacko;
		$page_id	= null;

		if (isset($wacko->formatter_page_id))
		{
			$page_id = $wacko->formatter_page_id;
		}
		else if (isset($wacko->page['page_id']))
		{
			$candidate = $wacko->page['page_id'];

			if (is_int($candidate) || (is_string($candidate) && ctype_digit($candidate)))
			{
				$page_id = $candidate;
			}
		}

		$comment_on_id	= $wacko->page['comment_on_id'] ?? null;
		$section_tag	= $wacko->section_tag
			?? ($comment_on_id ? Ut::text($wacko->page['tag'] ?? '') : '');

		return new FormatterContext(
			allow_rawhtml: (bool) $wacko->db->allow_rawhtml,
			disable_safehtml: (bool) $wacko->db->disable_safehtml,
			disable_bracketslinks: (bool) $wacko->db->disable_bracketslinks,
			legacy_inline_code: (bool) $wacko->db->legacy_inline_code,
			disable_wikilinks: (bool) $wacko->db->disable_wikilinks,
			disable_formatters: (bool) $wacko->db->disable_formatters,
			allow_x11colors: (bool) $wacko->db->allow_x11colors,
			section_edit: (bool) $wacko->db->section_edit,
			ap_mode: (bool) $wacko->db->ap_mode,
			page_id: $page_id,
			new_comment: $wacko->new_comment,
			noautolinks: $wacko->noautolinks,
			method: $wacko->method,
			section_tag: Ut::text($section_tag),
			preview: isset($_POST['preview']),
		);
	}

	/**
	 * @return array<string, string>
	 */
	public function patterns(): array
	{
		return Wacko::PATTERN;
	}

	/**
	 * @param array<int|string, mixed>	$options	The options of the formatter.
	 */
	public function format(string $text, string $formatter, array $options = []): string
	{
		return $this->wacko->_format($text, $formatter, $options);
	}

	public function pre_link(string $tag, string $text = '', bool $track = true, int $media_url = 0): string
	{
		return $this->wacko->pre_link($tag, $text, $track, $media_url);
	}

	public function translate(string $key): string
	{
		return $this->wacko->_t($key);
	}

	public function next_header_number(): int
	{
		return ++$this->wacko->header_count;
	}

	public function next_section_number(): int
	{
		return ++$this->wacko->section_count;
	}
}
