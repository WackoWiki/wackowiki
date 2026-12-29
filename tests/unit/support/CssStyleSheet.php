<?php

declare(strict_types=1);

/**
 * The stylesheets of the wiki.
 *
 * The helper reads a stylesheet and tells the rules that the browser sees:
 * the selectors of the rules, the rules of the nested blocks written with the
 * selector of their parent.
 *
 * The colour scheme of the wiki has two faces: the visitor who has chosen a
 * scheme sees the rules of the attribute `data-theme`, the visitor who has
 * chosen the automatic mode sees the rules of the query of the browser. Every
 * rule of the query of the browser needs a twin in the attribute `data-theme`,
 * the visitor who has chosen the dark scheme must see the same as the visitor
 * whose browser prefers the dark scheme.
 */
final class CssStyleSheet
{
	/**
	 * The rules of the stylesheet.
	 *
	 * @var list<array{type: string, prelude: string, children: list<array<string, mixed>>}>
	 */
	private array $rules = [];

	/**
	 * The selectors of the rules of the query of the browser.
	 *
	 * @var list<string>
	 */
	private array $automatic = [];

	/**
	 * The selectors of the rules that the visitor sees in every case.
	 *
	 * @var list<string>
	 */
	private array $explicit = [];

	/**
	 * Read a stylesheet.
	 */
	public static function read(string $path): self
	{
		$sheet = new self();

		$text = file_get_contents($path);

		if ($text === false) {
			throw new RuntimeException('The stylesheet is not there: ' . $path);
		}

		$sheet->rules = self::parse($text);
		$sheet->collect($sheet->rules, '', false);

		return $sheet;
	}

	/**
	 * The selectors of the rules of the query of the browser.
	 *
	 * @return list<string>
	 */
	public function automatic_selectors(): array
	{
		return $this->automatic;
	}

	/**
	 * The selectors of the rules that the visitor sees in every case.
	 *
	 * @return list<string>
	 */
	public function explicit_selectors(): array
	{
		return $this->explicit;
	}

	/**
	 * The rules of the query of the browser that have no twin in the
	 * attribute `data-theme`.
	 *
	 * @return list<string>
	 */
	public function rules_without_twin(): array
	{
		$missing = [];

		foreach ($this->automatic as $selector) {
			$twin = str_replace(
				':root:not([data-theme="light"])',
				':root[data-theme="dark"]',
				$selector
			);

			if (!in_array($twin, $this->explicit, true)) {
				$missing[] = $selector;
			}
		}

		return $missing;
	}

	/**
	 * The rules of a stylesheet.
	 *
	 * @return list<array{type: string, prelude: string, children: list<array<string, mixed>>}>
	 */
	private static function parse(string $text): array
	{
		return self::parse_block($text, 0, strlen($text))[0];
	}

	/**
	 * The rules of a block of a stylesheet.
	 *
	 * @return array{0: list<array<string, mixed>>, 1: int}
	 */
	private static function parse_block(string $text, int $start, int $end): array
	{
		$nodes = [];
		$position = $start;
		$prelude = '';

		while ($position < $end) {
			$char = $text[$position];

			// the comment
			if ($char === '/' && ($text[$position + 1] ?? '') === '*') {
				$close = strpos($text, '*/', $position + 2);
				$position = $close === false ? $end : $close + 2;
				continue;
			}

			// the string
			if ($char === '"' || $char === "'") {
				$stop = self::skip_string($text, $position, $end);
				$prelude .= substr($text, $position, $stop - $position);
				$position = $stop;
				continue;
			}

			if ($char === '{') {
				$block = self::parse_block($text, $position + 1, self::matching_brace($text, $position, $end));
				$prelude = trim($prelude);

				$nodes[] = [
					'type'		=> str_starts_with($prelude, '@') ? 'at' : 'rule',
					'prelude'	=> $prelude,
					'children'	=> $block[0],
				];

				$position = $block[1];
				$prelude = '';
				continue;
			}

			if ($char === '}') {
				return [$nodes, $position + 1];
			}

			if ($char === ';') {
				$prelude = '';
				$position++;
				continue;
			}

			$prelude .= $char;
			$position++;
		}

		return [$nodes, $position];
	}

	/**
	 * The index of the brace that closes the brace at the index.
	 */
	private static function matching_brace(string $text, int $position, int $end): int
	{
		$depth = 1;
		$cursor = $position + 1;

		while ($cursor < $end && $depth > 0) {
			$char = $text[$cursor];

			if ($char === '/' && ($text[$cursor + 1] ?? '') === '*') {
				$close = strpos($text, '*/', $cursor + 2);
				$cursor = $close === false ? $end : $close + 2;
				continue;
			}

			if ($char === '"' || $char === "'") {
				$cursor = self::skip_string($text, $cursor, $end);
				continue;
			}

			if ($char === '{') {
				$depth++;
			}
			elseif ($char === '}') {
				$depth--;
			}

			$cursor++;
		}

		return min($cursor, $end);
	}

	/**
	 * The index behind the string that starts at the index.
	 */
	private static function skip_string(string $text, int $position, int $end): int
	{
		$quote = $text[$position];
		$cursor = $position + 1;

		while ($cursor < $end) {
			if ($text[$cursor] === '\\') {
				$cursor += 2;
				continue;
			}

			if ($text[$cursor] === $quote) {
				return $cursor + 1;
			}

			$cursor++;
		}

		return $end;
	}

	/**
	 * The selectors of the rules of the stylesheet.
	 *
	 * @param list<array<string, mixed>> $nodes      The rules of the block.
	 * @param string                      $parent     The selector of the parent.
	 * @param bool                        $automatic  Whether the rules are in
	 *                                               the query of the browser.
	 */
	private function collect(array $nodes, string $parent, bool $automatic): void
	{
		foreach ($nodes as $node) {
			if ($node['type'] === 'at') {
				$prelude = (string) $node['prelude'];
				$dark = $automatic || str_contains($prelude, 'prefers-color-scheme: dark');

				$this->collect($node['children'], $parent, $dark);
				continue;
			}

			foreach (self::split_selectors((string) $node['prelude']) as $selector) {
				$effective = self::combine($parent, $selector);

				if ($automatic) {
					$this->automatic[] = $effective;
				}
				else {
					$this->explicit[] = $effective;
				}
			}

			$this->collect($node['children'], self::combine($parent, (string) $node['prelude']), $automatic);
		}
	}

	/**
	 * The selectors of a list of selectors.
	 *
	 * @return list<string>
	 */
	private static function split_selectors(string $prelude): array
	{
		$selectors = [];
		$current = '';
		$depth = 0;

		for ($index = 0; $index < strlen($prelude); $index++) {
			$char = $prelude[$index];

			if ($char === '(' || $char === '[') {
				$depth++;
			}
			elseif ($char === ')' || $char === ']') {
				$depth--;
			}

			if ($char === ',' && $depth === 0) {
				$selectors[] = trim($current);
				$current = '';
				continue;
			}

			$current .= $char;
		}

		$selectors[] = trim($current);

		return array_values(array_filter($selectors, static fn (string $selector): bool => $selector !== ''));
	}

	/**
	 * The selector of a rule in the scope of its parent.
	 */
	private static function combine(string $parent, string $selector): string
	{
		$selector = trim($selector);

		if ($parent === '') {
			return $selector;
		}

		if (str_contains($selector, '&')) {
			return trim(str_replace('&', $parent, $selector));
		}

		return $parent . ' ' . $selector;
	}
}
