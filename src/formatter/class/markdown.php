<?php

/**
 * Convert Wacko markup into the clean CommonMark/GFM profile.
 *
 * The converter is deliberately independent of the Wacko engine. Dynamic
 * actions and raw HTML are omitted with diagnostics, link context is supplied
 * by the caller and no request, database or ACL state is read here.
 */
final class MarkdownConverter
{
	private const MAX_BLOCKQUOTE_DEPTH = 16;

	/** @var array<string, string> */
	private array $tokens = [];

	/** @var list<string> */
	private array $footnotes = [];

	/** @var list<array{code: string, severity: string, policy: string, source: array{start: int, end: int|null}}> */
	private array $diagnostics = [];

	/**
	 * @param array{
	 *	base_url?: string,
	 *	tag?: string,
	 *	interwiki?: array<string, string>,
	 *	allow_rawhtml?: bool
	 * } $context
	 */
	public function __construct(private array $context = [])
	{
	}

	/**
	 * @return array{
	 *	markdown: string,
	 *	diagnostics: list<array{code: string, severity: string, policy: string, source: array{start: int, end: int|null}}>
	 * }
	 */
	public function convert(string $wacko): array
	{
		$this->tokens = [];
		$this->footnotes = [];
		$this->diagnostics = [];

		$text = str_replace(["\r\n", "\r"], "\n", $wacko);
		$text = $this->protect($text);
		$text = $this->convert_segment($text);
		$text = $this->restore_tokens($text);

		if ($this->footnotes)
		{
			$text .= "\n\n" . implode("\n", $this->footnotes);
		}

		$text = preg_replace('/^\n+|\n+$/', '', $text) ?? $text;

		return [
			'markdown' => $text,
			'diagnostics' => $this->diagnostics,
		];
	}

	/**
	 * Protect regions which have no CommonMark equivalent or whose contents
	 * must remain atomic. Tokens never contain markup delimiters.
	 */
	private function protect(string $text): string
	{
		if (($this->context['allow_rawhtml'] ?? false) && str_contains($text, '<#'))
		{
			$text = preg_replace_callback('/<#.*?#>/us', function (): string {
				$this->diagnose('raw-html-omitted', 'warning', 'omit');

				return $this->token('');
			}, $text) ?? $text;
		}

		$text = preg_replace_callback(
			'/(?<!`)(?<bt>`{2,})(?!`).*?(?<!`)(?P=bt)(?!`)|(?<!%)(?<pct>%{2,})(?!%).*?(?<!%)(?P=pct)(?!%)/us',
			fn (array $match): string => $this->protect_code_block($match[0]),
			$text
		) ?? $text;

		$text = preg_replace_callback(
			'/(?<!#)(?<delim>#{2,})(?!#)(?<content>[^\n]*?)(?<!#)(?P=delim)(?!#)/u',
			fn (array $match): string => $this->token($this->inline_code($match['content'])),
			$text
		) ?? $text;

		$text = preg_replace_callback(
			'/""(.*?)""/us',
			fn (array $match): string => $this->token($this->literal($match[1])),
			$text
		) ?? $text;

		$text = preg_replace_callback(
			'/\[\[\^(.*?)\]\]/us',
			fn (array $match): string => $this->protect_footnote($match[1]),
			$text
		) ?? $text;

		$text = preg_replace_callback(
			'/\{\{(.*?)\}\}/us',
			fn (array $match): string => $this->protect_action($match[1]),
			$text
		) ?? $text;

		return $text;
	}

	private function protect_code_block(string $source): string
	{
		$delimiter = $source[0];
		$run = strspn($source, $delimiter);
		$content = substr($source, $run, -$run);
		$language = '';

		if (preg_match('/^\(([^)]*)\)(.*)$/us', $content, $match))
		{
			$content = $match[2];

			// The formatters of the wiki that a fence names directly:
			// %%(mermaid) and %%(math) export as the mermaid and math
			// fences of the ecosystem - 'math' is the standard fence of
			// the math formatter (GitHub, GitLab, remark).
			$options = preg_split('/\s+/', trim($match[1])) ?: [];
			$name = mb_strtolower((string) ($options[0] ?? ''));

			if ($name === 'mermaid' || $name === 'math')
			{
				$language = $name;

				if (count($options) > 1)
				{
					$this->diagnose('highlighter-option-lost', 'info', 'plain-code-fence');
				}
			}
			else if (preg_match('/\bhl\s+([a-z][a-z\d+_-]*)/i', $match[1], $hl))
			{
				$aliases = [
					'php' => 'php', 'js' => 'javascript', 'javascript' => 'javascript',
					'css' => 'css', 'html' => 'html', 'sql' => 'sql',
					'python' => 'python', 'bash' => 'bash', 'sh' => 'shell',
					'text' => 'text',
				];
				$name = mb_strtolower($hl[1]);

				if (isset($aliases[$name]))
				{
					$language = $aliases[$name];
				}
				else
				{
					$this->diagnose('highlighter-option-lost', 'info', 'plain-code-fence');
				}
			}
		}

		if (str_starts_with($content, "\n"))
		{
			$content = substr($content, 1);
		}

		if (str_ends_with($content, "\n"))
		{
			$content = substr($content, 0, -1);
		}

		$fence = str_repeat('`', max(3, $this->longest_run($content, '`') + 1));

		return $this->token($fence . $language . "\n" . $content . "\n" . $fence);
	}

	private function protect_footnote(string $content): string
	{
		$number = count($this->footnotes) + 1;
		$this->footnotes[] = '[' . $number . '] ' . trim($content);
		$this->diagnose('footnote-normalized', 'info', 'plain-appendix');

		return $this->token('[' . $number . ']');
	}

	private function protect_action(string $action): string
	{
		$include = (bool) preg_match('/^include(?:\s|$)/i', trim($action));
		$this->diagnose(
			$include ? 'dynamic-include-omitted' : 'dynamic-action-omitted',
			'warning',
			'omit'
		);

		return $this->token('');
	}

	private function convert_segment(string $text): string
	{
		$quote = $this->find_blockquote($text);

		if ($quote === null)
		{
			return $this->convert_regular($text);
		}

		$before = rtrim($this->convert_regular($quote['before']));
		$body = $this->convert_segment($quote['body']);
		$body = $this->restore_tokens($body);
		$body = preg_replace('/^\n+|\n+$/', '', $body) ?? $body;
		$body = preg_replace('/^/m', '> ', $body) ?? $body;
		$after = ltrim($this->convert_segment($quote['after']));

		return $this->join_blocks($before, $body, $after);
	}

	/**
	 * @return array{before: string, body: string, after: string}|null
	 */
	private function find_blockquote(string $text): ?array
	{
		$start = strpos($text, '<[');

		if ($start === false)
		{
			return null;
		}

		preg_match_all('/<\[|\]>/', $text, $matches, PREG_OFFSET_CAPTURE);
		$stack = [];

		foreach ($matches[0] as $match)
		{
			$delimiter = $match[0];
			$position = $match[1];

			if ($delimiter === '<[')
			{
				$stack[] = $position;

				if (count($stack) > self::MAX_BLOCKQUOTE_DEPTH)
				{
					return null;
				}
			}
			else if ($stack)
			{
				$open = array_pop($stack);

				if ($stack === [])
				{
					return [
						'before' => substr($text, 0, $open),
						'body' => substr($text, $open + 2, $position - $open - 2),
						'after' => substr($text, $position + 2),
					];
				}
			}
		}

		return null;
	}

	private function convert_regular(string $text): string
	{
		$text = preg_replace_callback(
			'/\*\*([^\n]+?)\*\* {2}\n\*\*([^\n]+?)\*\*/u',
			fn (array $match): string => '**' . $match[1] . "\n" . $match[2] . '**',
			$text
		) ?? $text;

		$lines = explode("\n", $text);
		$output = [];

		for ($i = 0, $count = count($lines); $i < $count; $i++)
		{
			$line = $lines[$i];

			if (str_starts_with($line, '#|'))
			{
				$table = [$line];

				for ($i++; $i < $count; $i++)
				{
					$table[] = $lines[$i];

					if ($lines[$i] === '|#' || $lines[$i] === '||#')
					{
						break;
					}
				}

				$output[] = $this->convert_table($table);
				continue;
			}

			if (preg_match('/^(={2,7})\s*(.*?)\s*={2,}$/', $line, $match))
			{
				$output[] = str_repeat('#', strlen($match[1]) - 1) . ' ' . $match[2];
				continue;
			}

			if (preg_match('/^-{4,}$/', $line))
			{
				$output[] = '---';
				continue;
			}

			$output[] = $this->convert_inline($line);
		}

		return implode("\n", $output);
	}

	/**
	 * @param list<string> $lines
	 */
	private function convert_table(array $lines): string
	{
		$rows = [];
		$header = null;
		$opening = array_shift($lines) ?? '';

		if (preg_match('/^#\|(\([^)]*\))/', $opening, $match))
		{
			$this->diagnose('table-attributes-lost', 'info', 'simple-gfm-table', 2, 2 + strlen($match[1]));
		}

		foreach ($lines as $line)
		{
			if ($line === '|#' || $line === '||#')
			{
				continue;
			}

			$is_header = str_starts_with($line, '*|');

			if ($is_header)
			{
				$line = preg_replace('/^\*\|\|?/', '', $line) ?? $line;
				$line = preg_replace('/\|\|\*$/', '', $line) ?? $line;
			}
			else
			{
				$line = preg_replace('/^\|?\|/', '', $line) ?? $line;
				$line = preg_replace('/\|\|?$/', '', $line) ?? $line;
			}

			$cells = array_map(
				fn (string $cell): string => $this->convert_inline(trim($cell)),
				explode('|', $line)
			);
			$row = '| ' . implode(' | ', $cells) . ' |';

			if ($is_header && $header === null)
			{
				$header = $row;
				$rows[] = '| ' . implode(' | ', array_fill(0, count($cells), '---')) . ' |';
			}
			else
			{
				$rows[] = $row;
			}
		}

		if ($header !== null)
		{
			array_unshift($rows, $header);
		}

		return implode("\n", $rows);
	}

	private function convert_inline(string $text): string
	{
		$text = preg_replace_callback(
			'/(?<!:)\/\/([^\n]+?)\/\//u',
			fn (array $match): string => '*' . $match[1] . '*',
			$text
		) ?? $text;

		$text = preg_replace_callback('/__([^\n]+?)__/u', function (array $match): string {
			$this->diagnose('presentation-lost', 'info', 'plain-text');

			return $match[1];
		}, $text) ?? $text;

		$text = preg_replace_callback('/\+\+([^\n]+?)\+\+/u', function (array $match): string {
			$this->diagnose('presentation-lost', 'info', 'plain-text');

			return $match[1];
		}, $text) ?? $text;

		$text = preg_replace_callback('/\?\?([^\n]+?)\?\?/u', function (array $match): string {
			$this->diagnose('presentation-lost', 'info', 'plain-text');

			return $match[1];
		}, $text) ?? $text;

		$text = preg_replace_callback('/!!(?:\(\S*?\))?([^\n]+?)!!/u', function (array $match): string {
			$this->diagnose('presentation-lost', 'info', 'plain-text');

			return $match[1];
		}, $text) ?? $text;

		$text = preg_replace_callback(
			'/--([^\n]+?)--/u',
			fn (array $match): string => '~~' . $match[1] . '~~',
			$text
		) ?? $text;

		$text = preg_replace_callback('/\^\^([^\n]+?)\^\^/u', function (array $match): string {
			$this->diagnose('presentation-lost', 'info', 'plain-text');

			return $match[1];
		}, $text) ?? $text;

		$text = preg_replace_callback('/,,([^\n]+?),,/u', function (array $match): string {
			$this->diagnose('presentation-lost', 'info', 'plain-text');

			return $match[1];
		}, $text) ?? $text;

		$text = preg_replace_callback('/(?:\[\[|\(\()(.*?)(?:\]\]|\)\))/us', function (array $match): string {
			return $this->token($this->forced_link($match[1]));
		}, $text) ?? $text;

		$text = preg_replace_callback('/\bfile:([\p{L}\p{N}\/._-]+)/u', function (array $match): string {
			$path = $match[1];
			$name = basename($path);

			return $this->token('![' . $name . '](' . $this->resolve_link('file/' . $path) . ')');
		}, $text) ?? $text;

		$text = preg_replace_callback('/\b([a-z][a-z\d]*):([^\s\[\]()]+)/i', function (array $match): string {
			$prefix = mb_strtolower($match[1]);

			if (in_array($prefix, ['http', 'https', 'ftp', 'ftps', 'mailto', 'xmpp', 'geo', 'tel', 'file'], true))
			{
				return $match[0];
			}

			if (!isset($this->context['interwiki'][$prefix]))
			{
				return $match[0];
			}

			$label = $match[1] . ':' . $match[2];
			$url = $this->context['interwiki'][$prefix] . $match[2];

			return $this->token('[' . $label . '](' . $url . ')');
		}, $text) ?? $text;

		return preg_replace_callback('/\b[A-Z][a-z]+(?:[A-Z\d][A-Za-z\d]*)\b/', function (array $match): string {
			return $this->token('[' . $match[0] . '](' . $this->resolve_link($match[0]) . ')');
		}, $text) ?? $text;
	}

	private function forced_link(string $content): string
	{
		if (str_contains($content, '=='))
		{
			[$target, $label] = explode('==', $content, 2);
		}
		else if (str_contains($content, '|'))
		{
			[$target, $label] = explode('|', $content, 2);
		}
		else
		{
			$parts = preg_split('/\s+/', trim($content), 2) ?: [];
			$target = $parts[0];
			$label = $parts[1] ?? $target;
		}

		$target = str_replace(' ', '', $target);

		return '[' . $label . '](' . $this->resolve_link($target) . ')';
	}

	private function resolve_link(string $target): string
	{
		$base = $this->context['base_url'] ?? '';

		if (str_starts_with($target, '/') && $base !== '')
		{
			return $base . ltrim($target, '/');
		}

		if ($base !== '' && !preg_match('/^[a-z][a-z\d+.-]*:/i', $target))
		{
			return $base . $target;
		}

		return $target;
	}

	private function inline_code(string $content): string
	{
		if (strlen($content) > 1 && $content[0] === ' ' && str_ends_with($content, ' ') && trim($content) !== '')
		{
			$content = substr($content, 1, -1);
		}

		$fence = str_repeat('`', max(1, $this->longest_run($content, '`') + 1));

		if (str_starts_with($content, '`') || str_ends_with($content, '`'))
		{
			$content = ' ' . $content . ' ';
		}

		return $fence . $content . $fence;
	}

	private function literal(string $content): string
	{
		return preg_replace('/([\\\\*_\[\]{}#+.!|>~-])/', '\\\\$1', $content) ?? $content;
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

	private function diagnose(string $code, string $severity, string $policy, int $start = 0, ?int $end = null): void
	{
		$this->diagnostics[] = [
			'code' => $code,
			'severity' => $severity,
			'policy' => $policy,
			'source' => ['start' => $start, 'end' => $end],
		];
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

	/**
	 * @param string ...$blocks
	 */
	private function join_blocks(string ...$blocks): string
	{
		$blocks = array_values(array_filter($blocks, static fn (string $block): bool => $block !== ''));

		return implode("\n", $blocks);
	}
}
