<?php

/**
 * Conservative CommonMark/GFM to Wacko import.
 *
 * Only reviewed constructs are converted. Rejected input always returns a null
 * Wacko document so a caller cannot accidentally store a partial conversion.
 * No request, database, ACL, action or HTML-rendering state is read here.
 */
final class MarkdownImporter
{
	private const MAX_BLOCKQUOTE_DEPTH = 16;

	/** @var array<string, string> */
	private array $tokens = [];

	/** @var list<array{code: string, severity: string, policy: string, source: array{start: int, end: int|null}}> */
	private array $diagnostics = [];

	private bool $rejected = false;
	private string $source = '';

	/**
	 * @param array{
	 *	base_url?: string,
	 *	tag?: string,
	 *	interwiki?: array<string, string>,
	 *	allow_rawhtml?: bool,
	 *	max_input_bytes?: int
	 * } $context
	 */
	public function __construct(private array $context = [])
	{
	}

	/**
	 * @return array{
	 *	wacko: string|null,
	 *	diagnostics: list<array{code: string, severity: string, policy: string, source: array{start: int, end: int|null}}>
	 * }
	 */
	public function convert(string $markdown): array
	{
		$this->tokens = [];
		$this->diagnostics = [];
		$this->rejected = false;
		$maximum = (int) ($this->context['max_input_bytes'] ?? 2 * 1024 * 1024);

		if (!mb_check_encoding($markdown, 'UTF-8'))
		{
			$this->reject('invalid-utf8', 'reject');
		}
		else if ($maximum < 1 || strlen($markdown) > $maximum)
		{
			$this->reject('input-too-large', 'maximum-' . $maximum);
		}

		if ($this->rejected)
		{
			return $this->result(null);
		}

		$text = str_replace(["\r\n", "\r"], "\n", $markdown);
		$this->source = $text;
		$text = $this->special_document($text) ?? $this->convert_blocks($text);

		return $this->result($this->rejected ? null : trim($text, "\n"));
	}

	private function special_document(string $text): ?string
	{
		if (preg_match('/^\[(\d+)\]\n\n\[\1\]\s+(.+)$/s', $text, $match))
		{
			$this->diagnose('footnote-normalized', 'info', 'plain-appendix');

			return '[[^ ' . $this->convert_inline(trim($match[2])) . ']]';
		}

		if (preg_match('/^\[([^\]]+)\]\[([^\]]+)\]\n\n\[\2\]:\s*(\S+)(?:\s+.*)?$/s', $text, $match))
		{
			$this->diagnose('reference-normalized', 'info', 'inline-link');

			return $this->convert_link($match[1], $match[3], false);
		}

		return null;
	}

	private function convert_blocks(string $text, int $depth = 0): string
	{
		$lines = $this->lines($text);
		$blocks = [];
		$paragraph = [];

		for ($i = 0, $count = count($lines); $i < $count; $i++)
		{
			$line = $lines[$i]['text'];

			if ($line === '')
			{
				$this->flush_paragraph($paragraph, $blocks);
				$blocks[] = '';
				continue;
			}

			if ($paragraph && preg_match('/^(?:=+|-+)\s*$/', $line))
			{
				$this->reject('multiline-heading-unsupported', 'reject');
				$paragraph = [];
				break;
			}

			if (preg_match('/^\s{0,3}(`{3,}|~{3,})(.*)$/', $line, $match))
			{
				$this->flush_paragraph($paragraph, $blocks);
				$fence = $match[1];
				$character = $fence[0];
				$length = strlen($fence);
				$info = trim($match[2]);
				$content = [];
				$closed = false;

				for ($i++; $i < $count; $i++)
				{
					if (preg_match('/^' . preg_quote($character, '/') . '{' . $length . ',}\s*$/', $lines[$i]['text']))
					{
						$closed = true;
						break;
					}

					$content[] = $lines[$i]['text'];
				}

				if (!$closed)
				{
					$this->reject('code-fence-unclosed', 'reject');
					break;
				}

				$blocks[] = $this->code_block(implode("\n", $content), $info);
				continue;
			}

			if (preg_match('/^\s{0,3}>\s?/', $line))
			{
				$this->flush_paragraph($paragraph, $blocks);
				$quote = [];

				for (; $i < $count && preg_match('/^\s{0,3}>\s?/', $lines[$i]['text']); $i++)
				{
					$quote[] = $lines[$i]['text'];
				}

				$i--;
				$blocks[] = $this->convert_quote($quote, $depth + 1);
				continue;
			}

			if (str_starts_with($line, '|') && isset($lines[$i + 1]) && $this->table_delimiter($lines[$i + 1]['text']))
			{
				$this->flush_paragraph($paragraph, $blocks);
				$table = [$line];
				$delimiter_offset = $lines[$i + 1]['offset'];
				$delimiter_length = strlen($lines[$i + 1]['text']);
				$i++;
				$table[] = $lines[$i]['text'];

				for ($i++; $i < $count && str_starts_with($lines[$i]['text'], '|'); $i++)
				{
					$table[] = $lines[$i]['text'];
				}

				$i--;
				$blocks[] = $this->convert_table($table, $delimiter_offset, $delimiter_length);
				continue;
			}

			if (preg_match('/^(#{1,})\s+(.*)$/', $line, $match))
			{
				$this->flush_paragraph($paragraph, $blocks);
				$level = strlen($match[1]);

				if ($level > 6)
				{
					$this->reject('heading-level-unsupported', 'reject', $lines[$i]['offset'], $lines[$i]['offset'] + 7);
					break;
				}

				$delimiter = str_repeat('=', $level + 1);
				$blocks[] = $delimiter . ' ' . $this->convert_inline($match[2]) . ' ' . $delimiter;
				continue;
			}

			if (preg_match('/^\s{0,3}([*_-])(?:\s*\1){2,}\s*$/', $line))
			{
				$this->flush_paragraph($paragraph, $blocks);
				$blocks[] = '----';
				continue;
			}

			if (preg_match('/^\s{0,3}(?:[-+*]|\d+[.)])\s+/', $line))
			{
				$this->reject('list-unsupported', 'reject', $lines[$i]['offset'], $lines[$i]['offset'] + strlen($line));
				break;
			}

			if (preg_match('/^ {4,}\S/', $line))
			{
				$this->reject('indented-code-unsupported', 'reject', $lines[$i]['offset'], $lines[$i]['offset'] + strlen($line));
				break;
			}

			$paragraph[] = $line;
		}

		$this->flush_paragraph($paragraph, $blocks);

		return implode("\n", $blocks);
	}

	/**
	 * @param list<string> $paragraph
	 * @param list<string> $blocks
	 */
	private function flush_paragraph(array &$paragraph, array &$blocks): void
	{
		if ($paragraph !== [])
		{
			$blocks[] = $this->convert_inline(implode("\n", $paragraph));
			$paragraph = [];
		}
	}

	/**
	 * @param list<string> $lines
	 */
	private function convert_quote(array $lines, int $depth): string
	{
		if ($depth > self::MAX_BLOCKQUOTE_DEPTH)
		{
			$this->reject('nesting-limit', 'maximum-16', 0, $depth * 2);

			return '';
		}

		$inner = array_map(
			static fn (string $line): string => preg_replace('/^\s{0,3}>\s?/', '', $line) ?? $line,
			$lines
		);
		$text = trim($this->convert_blocks(implode("\n", $inner), $depth), "\n");
		$text = preg_replace('/\s*\n\s*(?=<\[)/', ' ', $text) ?? $text;
		$text = preg_replace('/(?<=\]>)\s*\n\s*/', ' ', $text) ?? $text;

		return '<[' . $text . ']>';
	}

	private function code_block(string $content, string $info): string
	{
		// The formatters of the wiki that a fence language names: the fence
		// carries the name of the formatter, not the name of a highlighter.
		// 'mathjax' is an alias of 'math' - the standard fence of the
		// ecosystem (GitHub, GitLab, remark) is 'math'. 'tex' and 'latex'
		// name the LaTeX highlighter, not the math formatter.
		$formatters = ['mermaid' => 'mermaid', 'math' => 'math', 'mathjax' => 'math'];

		$language	= '';
		$formatter	= '';

		if ($info !== '')
		{
			$parts = preg_split('/\s+/', $info) ?: [];
			$name = mb_strtolower((string) array_shift($parts));

			if (isset($formatters[$name]))
			{
				$formatter = $formatters[$name];
			}
			else
			{
				$aliases = [
					'php' => 'php', 'js' => 'javascript', 'javascript' => 'javascript',
					'css' => 'css', 'html' => 'html', 'sql' => 'sql',
					'python' => 'python', 'bash' => 'bash', 'sh' => 'shell',
					'text' => 'text', 'tex' => 'tex', 'latex' => 'latex',
				];

				if (isset($aliases[$name]))
				{
					$language = $aliases[$name];
				}
			}

			if (($formatter === '' && $language === '') || $parts)
			{
				$this->diagnose('highlighter-option-lost', 'info', 'plain-code-fence');
			}
		}

		$fence = str_repeat('%', max(2, $this->longest_run($content, '%') + 1));
		$header = $formatter !== ''
			? '(' . $formatter . ')'
			: ($language !== '' ? '(hl ' . $language . ')' : '');

		return $fence . $header . "\n" . $content . "\n" . $fence;
	}

	/**
	 * @param list<string> $lines
	 */
	private function convert_table(array $lines, int $delimiter_offset, int $delimiter_length): string
	{
		$header = $this->table_cells(array_shift($lines) ?? '');
		$delimiter = array_shift($lines) ?? '';
		$attributes = $this->table_cells($delimiter);

		if (count($attributes) !== count($header))
		{
			$this->reject('table-unsupported', 'reject', $delimiter_offset, $delimiter_offset + $delimiter_length);

			return '';
		}

		if (str_contains($delimiter, ':'))
		{
			$this->diagnose('table-attributes-lost', 'info', 'simple-gfm-table', $delimiter_offset, $delimiter_offset + $delimiter_length);
		}

		$output = ['#||', '*|| ' . implode(' | ', $header) . ' ||*'];

		foreach ($lines as $line)
		{
			$cells = $this->table_cells($line);

			if (count($cells) !== count($header))
			{
				$this->reject('table-unsupported', 'reject', $delimiter_offset, $delimiter_offset + $delimiter_length);

				return '';
			}

			$output[] = '|| ' . implode(' | ', $cells) . ' ||';
		}

		$output[] = '||#';

		return implode("\n", $output);
	}

	private function table_delimiter(string $line): bool
	{
		$cells = $this->table_cells($line, false);

		if ($cells === [])
		{
			return false;
		}

		foreach ($cells as $cell)
		{
			if (!preg_match('/^:?-{3,}:?$/', $cell))
			{
				return false;
			}
		}

		return true;
	}

	/**
	 * @return list<string>
	 */
	private function table_cells(string $line, bool $convert = true): array
	{
		$cells = [];
		$cell = '';
		$code = false;
		$length = strlen($line);

		for ($i = 0; $i < $length; $i++)
		{
			$character = $line[$i];

			if ($character === '\\' && ($line[$i + 1] ?? '') === '|')
			{
				$cell .= "\u{E002}";
				$i++;
				continue;
			}

			if ($character === '`')
			{
				$code = !$code;
			}

			if ($character === '|' && !$code)
			{
				$cells[] = trim($cell);
				$cell = '';
				continue;
			}

			$cell .= $character;
		}

		$cells[] = trim($cell);

		if (count($cells) > 1 && $cells[0] === '')
		{
			array_shift($cells);
		}

		if (count($cells) > 1 && end($cells) === '')
		{
			array_pop($cells);
		}

		if ($convert)
		{
			$cells = array_map(
				fn (string $value): string => str_replace("\u{E002}", '""|""', $this->convert_inline($value)),
				$cells
			);
		}

		return $cells;
	}

	private function convert_inline(string $text): string
	{
		$text = $this->replace_offsets('/(`+)(?!`)(.+?)(?<!`)\1(?!`)/s', function (array $match): string {
			$content = $match[2][0];
			$offset = $match[0][1] + strlen($match[1][0]);
			$content = $this->replace_offsets('/\n/', function (array $newline) use ($offset): string {
				$this->diagnose('code-line-endings-normalized', 'info', 'space', $offset + $newline[0][1], $offset + $newline[0][1] + 1);

				return ' ';
			}, $content);

			if (strlen($content) > 1 && $content[0] === ' ' && str_ends_with($content, ' ') && trim($content) !== '')
			{
				$content = substr($content, 1, -1);
			}

			$fence = str_repeat('#', max(2, $this->longest_run($content, '#') + 1));

			if (str_starts_with($content, '#') || str_ends_with($content, '#'))
			{
				$content = ' ' . $content . ' ';
			}

			return $this->token($fence . $content . $fence);
		}, $text);

		$text = $this->replace_offsets('/(!?)\[([^\]\n]+)\]\(([^)\n]+)\)/', function (array $match): string {
			$inside = trim($match[3][0]);
			$target = $inside;
			$title = null;

			if (preg_match('/^(\S+)(?:\s+(["\'])(.*?)\2\s*)?$/s', $inside, $parts))
			{
				$target = $parts[1];

				if (isset($parts[2], $parts[3]))
				{
					$title = $parts[2] . $parts[3] . $parts[2];
				}
			}

			if ($title !== null)
			{
				$start = $match[0][1] + strpos($match[0][0], $title);
				$this->diagnose('link-title-lost', 'info', 'plain-link', $start, $start + strlen($title));
			}

			return $this->token($this->convert_link($match[2][0], $target, $match[1][0] === '!'));
		}, $text);

		$literal = $this->escaped_literal($text);

		if ($literal !== null)
		{
			return '""' . $literal . '""';
		}

		$text = preg_replace_callback('/<((?:https?|ftp):[^ >]+)>/i', function (array $match): string {
			return $this->token('((' . $match[1] . '))');
		}, $text) ?? $text;

		$html = [
			'small' => ['++', 'wacko-small'],
			'u' => ['__', 'wacko-underline'],
			'mark' => ['??', 'wacko-mark'],
		];

		foreach ($html as $tag => [$delimiter, $policy])
		{
			$text = preg_replace_callback('/<' . $tag . '>(.*?)<\/' . $tag . '>/s', function (array $match) use ($delimiter, $policy): string {
				$this->diagnose('html-normalized', 'info', $policy);

				return $this->token($delimiter . $this->convert_inline($match[1]) . $delimiter);
			}, $text) ?? $text;
		}

		$text = preg_replace_callback('/<span class="cite">(.*?)<\/span>/s', function (array $match): string {
			$this->diagnose('html-normalized', 'info', 'wacko-cite');

			return $this->token('!!' . $this->convert_inline($match[1]) . '!!');
		}, $text) ?? $text;

		$text = preg_replace_callback('/\{\{(include\b[^}]*|[^}]+)\}\}/i', function (array $match): string {
			$include = mb_strtolower((string) $match[1]) === 'include' || preg_match('/^include\b/i', trim($match[1]));
			$this->reject($include ? 'dynamic-include-rejected' : 'dynamic-action-rejected', 'reject');

			return '';
		}, $text) ?? $text;

		if (preg_match('/<\/?[a-z][^>]*>/i', $text))
		{
			$this->reject('raw-html-rejected', 'reject');
		}

		$text = $this->replace_emphasis('/\*\*(.+?)\*\*/s', '**', $text);
		$text = $this->replace_emphasis('/__(.+?)__/s', '**', $text);
		$text = $this->replace_emphasis('/~~(.+?)~~/s', '--', $text);
		$text = $this->replace_emphasis('/(?<!\*)\*([^*]+?)\*(?!\*)/s', '//', $text);
		$text = $this->replace_emphasis('/(?<!_)_([^_]+?)_(?!_)/s', '//', $text);

		$text = preg_replace('/\\\\([\\\\`*_\[\]{}#+.!|>~-])/', '$1', $text) ?? $text;

		return $this->restore_tokens($text);
	}

	/**
	 * Read a document made only of Markdown escape pairs as one Wacko literal.
	 */
	private function escaped_literal(string $text): ?string
	{
		$literal = '';
		$escaped = false;
		$length = strlen($text);

		for ($i = 0; $i < $length; $i++)
		{
			if ($text[$i] === '\\' && isset($text[$i + 1]))
			{
				$escaped = true;
				$literal .= $text[++$i];
				continue;
			}

			$literal .= $text[$i];
		}

		return $escaped ? $literal : null;
	}

	/**
	 * @param callable(list<array{0: string, 1: int}>): string $callback
	 */
	private function replace_offsets(string $pattern, callable $callback, string $text): string
	{
		$normalize = static function (array $match) use ($callback): string {
			$normalized = [];

			foreach ($match as $value)
			{
				if (is_array($value)
					&& array_key_exists(0, $value)
					&& array_key_exists(1, $value)
					&& is_string($value[0])
					&& is_int($value[1]))
				{
					$normalized[] = [$value[0], $value[1]];
				}
				else
				{
					$normalized[] = ['', -1];
				}
			}

			return $callback($normalized);
		};
		$count = null;

		return preg_replace_callback($pattern, $normalize, $text, -1, $count, PREG_OFFSET_CAPTURE) ?? $text;
	}

	private function replace_emphasis(string $pattern, string $delimiter, string $text): string
	{
		return $this->replace_offsets($pattern, function (array $match) use ($delimiter): string {
			return $this->wrap_emphasis($match[1][0], $delimiter, $match[1][1]);
		}, $text);
	}

	private function wrap_emphasis(string $content, string $delimiter, int $offset): string
	{
		$content = $this->convert_inline($content);

		if (!str_contains($content, "\n"))
		{
			return $delimiter . $content . $delimiter;
		}

		$parts = explode("\n", $content);
		$cursor = 0;
		$last = count($parts) - 1;

		foreach ($parts as $index => $part)
		{
			$parts[$index] = $part === '' ? '' : $delimiter . $part . $delimiter;

			if ($index !== $last)
			{
				$position = $cursor + strlen($part);
				$this->diagnose('inline-split', 'info', 'hard-line-break', $offset + $position, $offset + $position + 1);
				$cursor = $position + 1;
			}
		}

		return implode("  \n", $parts);
	}

	private function convert_link(string $label, string $target, bool $image): string
	{
		$base = (string) ($this->context['base_url'] ?? '');

		if ($image)
		{
			if ($base !== '' && str_starts_with($target, $base . 'file/'))
			{
				return 'file:' . basename($target);
			}

			$this->reject('image-unsupported', 'reject');

			return '';
		}

		foreach (($this->context['interwiki'] ?? []) as $prefix => $url)
		{
			$marker = $prefix . ':';

			if (str_starts_with($target, $url) && mb_strtolower(substr($label, 0, strlen($marker))) === $marker)
			{
				$rest = substr($label, strlen($marker));

				if ($target === $url . $rest)
				{
					return $label;
				}
			}
		}

		if ($base !== '' && str_starts_with($target, $base))
		{
			$path = substr($target, strlen($base));

			if ($label === $path && preg_match('/^[A-Z][a-z]+(?:[A-Z\d][A-Za-z\d]*)$/', $path))
			{
				return $path;
			}

			return '((/' . $path . ' ' . $label . '))';
		}

		if ($target === '')
		{
			$this->reject('link-unsupported', 'reject');

			return '';
		}

		return '((' . $target . ' ' . $label . '))';
	}

	/**
	 * @return list<array{text: string, offset: int}>
	 */
	private function lines(string $text): array
	{
		$lines = explode("\n", $text);
		$result = [];
		$offset = 0;

		foreach ($lines as $line)
		{
			$result[] = ['text' => $line, 'offset' => $offset];
			$offset += strlen($line) + 1;
		}

		return $result;
	}

	/**
	 * @return array{
	 *	wacko: string|null,
	 *	diagnostics: list<array{code: string, severity: string, policy: string, source: array{start: int, end: int|null}}>
	 * }
	 */
	private function result(?string $wacko): array
	{
		return ['wacko' => $wacko, 'diagnostics' => $this->diagnostics];
	}

	private function restore_tokens(string $text): string
	{
		return strtr($text, $this->tokens);
	}

	private function token(string $replacement): string
	{
		$key = "\u{E000}" . count($this->tokens) . "\u{E001}";
		$this->tokens[$key] = $replacement;

		return $key;
	}

	private function reject(string $code, string $policy, int $start = 0, ?int $end = null): void
	{
		$this->rejected = true;
		$this->diagnose($code, 'error', $policy, $start, $end);
	}

	private function diagnose(string $code, string $severity, string $policy, int $start = 0, ?int $end = null): void
	{
		$this->diagnostics[] = [
			'code' => $code,
			'severity' => $severity,
			'policy' => $policy,
			'source' => [
				'start' => $this->codepoint_offset($start),
				'end' => $end === null ? null : $this->codepoint_offset($end),
			],
		];
	}

	private function codepoint_offset(int $bytes): int
	{
		$bytes = max(0, min(strlen($this->source), $bytes));

		return mb_strlen(substr($this->source, 0, $bytes), 'UTF-8');
	}

	private function longest_run(string $text, string $character): int
	{
		preg_match_all('/' . preg_quote($character, '/') . '+/', $text, $matches);
		$length = 0;

		foreach ($matches[0] as $match)
		{
			$length = max($length, strlen($match));
		}

		return $length;
	}
}
