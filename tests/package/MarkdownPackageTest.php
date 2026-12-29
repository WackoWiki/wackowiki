<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Independent package contract of clean export and conservative import.
 */
final class MarkdownPackageTest extends TestCase
{
	private const FIXTURE = __DIR__ . '/../unit/fixtures/markdown-wacko-conversion.json';

	#[DataProvider('export_cases')]
	public function test_clean_export_without_wacko(string $id): void
	{
		$case = self::case($id);
		$result = (new MarkdownConverter($case['config']))->convert($case['wacko']);

		self::assertSame($case['clean_markdown'], $result['markdown'], $id);
		self::assertSame($case['diagnostics'], $result['diagnostics'], $id);
	}

	#[DataProvider('import_cases')]
	public function test_conservative_import_without_wacko(string $id): void
	{
		$case = self::case($id);
		$result = (new MarkdownImporter($case['config']))->convert($case['markdown']);

		if ($case['wacko_import']['status'] === 'convert')
		{
			self::assertSame($case['wacko_import']['expected'], $result['wacko'], $id);
		}
		else
		{
			self::assertNull($result['wacko'], $id);
		}

		self::assertSame($case['wacko_import']['diagnostics'], $result['diagnostics'], $id);
	}

	public static function export_cases(): iterable
	{
		foreach (self::corpus()['cases'] as $case)
		{
			if ($case['php_clean_markdown'] === 'supported')
			{
				yield $case['id'] => [$case['id']];
			}
		}
	}

	public static function import_cases(): iterable
	{
		foreach (self::corpus()['cases'] as $case)
		{
			yield $case['id'] => [$case['id']];
		}
	}

	public function test_rejection_never_returns_partial_output(): void
	{
		$result = (new MarkdownImporter())->convert('{{include page="Secret"}}');

		self::assertNull($result['wacko']);
		self::assertSame('dynamic-include-rejected', $result['diagnostics'][0]['code']);
		self::assertSame('error', $result['diagnostics'][0]['severity']);
	}

	public function test_invalid_utf8_is_rejected(): void
	{
		$result = (new MarkdownImporter())->convert("\xB1");

		self::assertNull($result['wacko']);
		self::assertSame('invalid-utf8', $result['diagnostics'][0]['code']);
	}

	public function test_input_limit_is_enforced(): void
	{
		$result = (new MarkdownImporter(['max_input_bytes' => 4]))->convert('plain');

		self::assertNull($result['wacko']);
		self::assertSame('input-too-large', $result['diagnostics'][0]['code']);
	}

	public function test_code_regions_keep_dynamic_and_html_literal(): void
	{
		$result = (new MarkdownImporter())->convert("```\n{{toc}}<script>\n```");

		self::assertSame("%%\n{{toc}}<script>\n%%", $result['wacko']);
		self::assertSame([], $result['diagnostics']);
	}

	public function test_classes_have_only_array_context_constructors(): void
	{
		foreach ([MarkdownConverter::class, MarkdownImporter::class] as $class)
		{
			$parameter = (new ReflectionMethod($class, '__construct'))->getParameters()[0];

			self::assertSame('array', (string) $parameter->getType(), $class);
			self::assertSame('context', $parameter->getName(), $class);
		}

		self::assertFalse(class_exists('Wacko', false), 'The package bootstrapped the Wacko engine.');
	}

	public function test_wacko_adapter_registers_both_classes_without_loading_engine(): void
	{
		$map = (string) file_get_contents(dirname(__DIR__, 2) . '/src/config/autoload.conf');

		self::assertStringContainsString('formatter/class/markdown.php', $map);
		self::assertStringContainsString('formatter/class/markdown_import.php', $map);
		self::assertFalse(class_exists('Wacko', false));
	}

	/**
	 * @return array<string, mixed>
	 */
	private static function corpus(): array
	{
		return json_decode(
			(string) file_get_contents(self::FIXTURE),
			true,
			512,
			JSON_THROW_ON_ERROR
		);
	}

	/**
	 * @return array<string, mixed>
	 */
	private static function case(string $id): array
	{
		foreach (self::corpus()['cases'] as $case)
		{
			if ($case['id'] === $id)
			{
				return $case;
			}
		}

		throw new RuntimeException('Unknown conversion case: ' . $id);
	}
}
