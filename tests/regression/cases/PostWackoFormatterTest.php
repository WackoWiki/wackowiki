<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname(__DIR__) . '/support/bootstrap.php';

if (!defined('ACTION4DIFF'))
{
	define('ACTION4DIFF', 'anchor, toc');
}

require_once dirname(__DIR__, 3) . '/src/formatter/class/post_wacko.php';

final class post_wacko_probe_engine implements PostWackoHost
{
	public array $calls = [];

	public function link(
		string $tag,
		string $method = '',
		string $text = '',
		string $title = '',
		bool $track = true,
		bool $safe = false,
		bool $anchor_link = true,
		bool $meta_direct = true
	): string {
		$this->calls[] = [
			'kind' => 'link',
			'tag' => $tag,
			'text' => $text,
			'track' => $track,
			'safe' => $safe,
		];

		if (str_starts_with((string) $tag, 'file:'))
		{
			return '<img src="/' . $tag . '"><!--notypo-->file<!--/notypo-->';
		}

		return '<a href="/' . $tag . '">'
			. ($text !== '' ? $text : $tag)
			. '<ignore></ignore></a>';
	}

	public function action(string $action, array $params = [], bool $link_tracking = false): string
	{
		$this->calls[] = [
			'kind' => 'action',
			'action' => $action,
			'params' => $params,
		];

		if ($action === 'split')
		{
			return 'po-->';
		}

		return '<span>' . $action
			. '<!--notypo-->'
			. '<!--link:begin-->Nested==No<!--link:end-->'
			. '<!--/notypo--></span>';
	}

	/**
	 * @return list<string>
	 */
	public function diff_actions(): array
	{
		return explode(', ', ACTION4DIFF);
	}
}

final class PostWackoFormatterTest extends RegressionTestCase
{
	public static function post_wacko_cases(): iterable
	{
		yield 'plain text' => ['plain text', []];
		yield 'basic link' => ['<!--link:begin-->Target Page==Label<!--link:end-->', []];
		yield 'last separator' => ['<!--link:begin-->Target==one==two<!--link:end-->', []];
		yield 'whitespace link' => ['<!--link:begin--> Target Page==Label<!--link:end-->', []];
		yield 'label markers' => ['<!--link:begin-->Target==__Label[[((<!--link:end-->', []];
		yield 'image link' => ['<!--imglink:begin-->Target Page==file:pic 1.png<!--imglink:end-->', []];
		yield 'action parameters' => ['<!--action:begin-->demo name="A B" count=2<!--action:end-->', []];
		yield 'action whitespace' => ['<!--action:begin-->   demo   <!--action:end-->', []];
		yield 'empty action' => ['<!--action:begin--><!--action:end-->', []];
		yield 'multiline action' => ["<!--action:begin-->demo\ncontinued<!--action:end-->", []];
		yield 'generic markers' => ['<!--noinclude-->a<!--/noinclude--><!--notypo-->b<!--/notypo--><ignore>c</ignore>', ['strip_marker' => true]];
		yield 'markers in generated output' => ['<!--link:begin-->Target==Label<!--link:end-->', ['strip_marker' => true]];
		yield 'nested special marker' => ['<!--action:begin-->demo<!--action:end-->', ['strip_marker' => true]];
		yield 'markers preserved' => ['<!--notypo-->text<!--/notypo-->', ['strip_marker' => false]];
		yield 'diff allowed action' => ['<!--action:begin-->anchor<!--action:end-->', ['diff' => true, 'strip_marker' => true]];
		yield 'diff denied action' => ['<!--action:begin-->demo<!--action:end-->', ['diff' => true, 'strip_marker' => true]];
		yield 'split marker' => ['<!--noty<!--action:begin-->split<!--action:end-->', ['strip_marker' => true]];
		yield 'sequential marker exposure' => ['<ig<!--notypo-->nore>', ['strip_marker' => true]];
		yield 'invalid utf8' => ["\xB1\x31", ['strip_marker' => true]];
	}

	private static function legacy_post_format(string $text, array $options, post_wacko_probe_engine $engine): string
	{
		$parser = new PostWacko($engine, $options);
		$text = preg_replace_callback(
			'/(<!--link:begin-->(\S+?)([^\n]*?)==([^\n]*?)<!--link:end-->|' .
			  '<!--imglink:begin-->([^\n]+)==(file:[^\n]+)<!--imglink:end-->|' .
			  '<!--action:begin-->[^\n]+?<!--action:end-->)/usm',
			[&$parser, 'postcallback'],
			($text ?? ''));
		$text ??= '';
		$options['strip_marker'] ??= false;

		if ($options['strip_marker'])
		{
			$text = str_replace(
				[
					'<!--noinclude-->',
					'<!--/noinclude-->',
					'<!--notypo-->',
					'<!--/notypo-->',
					'<ignore>',
					'</ignore>',
				],
				'',
				$text);
		}

		return $text;
	}

	private static function new_post_format(string $text, array $options, post_wacko_probe_engine $engine): string
	{
		$options['strip_marker'] ??= false;
		$parser = new PostWacko($engine, $options);

		return $parser->format(
			$text,
			(bool) $options['strip_marker']
		);
	}

	#[DataProvider('post_wacko_cases')]
	public function test_formatter_matches_legacy_output_and_resolution_calls(string $input, array $options): void
	{
		$old_engine = new post_wacko_probe_engine();
		$new_engine = new post_wacko_probe_engine();
		$old = self::legacy_post_format($input, $options, $old_engine);
		$new = self::new_post_format($input, $options, $new_engine);

		self::assertSame($old, $new);
		self::assertSame($old_engine->calls, $new_engine->calls);
	}

	public function test_special_marker_in_resolved_output_is_not_recursively_processed(): void
	{
		$engine = new post_wacko_probe_engine();
		$output = self::new_post_format(
			'<!--action:begin-->demo<!--action:end-->',
			['strip_marker' => true],
			$engine
		);

		self::assertStringContainsString('<!--link:begin-->Nested==No<!--link:end-->', $output);
		self::assertStringNotContainsString('<!--notypo-->', $output);
	}

	public function test_marker_split_across_original_and_resolved_output_is_stripped(): void
	{
		$engine = new post_wacko_probe_engine();
		$output = self::new_post_format(
			'<!--noty<!--action:begin-->split<!--action:end-->',
			['strip_marker' => true],
			$engine
		);

		self::assertSame('', $output);
	}

	public function test_sequential_marker_removal_semantics_are_preserved(): void
	{
		$engine = new post_wacko_probe_engine();
		$output = self::new_post_format(
			'<ig<!--notypo-->nore>',
			['strip_marker' => true],
			$engine
		);

		self::assertSame('', $output);
	}
}
