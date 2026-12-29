<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/formatter/class/markdown.php';

/**
 * The server-side clean-Markdown export and its diagnostic stream.
 */
final class MarkdownExportTest extends UnitTestCase
{
	private const FIXTURE = __DIR__ . '/../fixtures/markdown-wacko-conversion.json';

	#[DataProvider('clean_export_cases')]
	public function test_clean_export(string $id): void
	{
		$case = self::case($id);
		$converter = new MarkdownConverter($case['config']);

		$result = $converter->convert($case['wacko']);

		self::assertSame($case['clean_markdown'], $result['markdown'], $id . ': Markdown');
		self::assertSame($case['diagnostics'], $result['diagnostics'], $id . ': diagnostics');
	}

	public function test_cases_without_export_source_are_not_applicable(): void
	{
		foreach (self::corpus()['cases'] as $case)
		{
			if ($case['wacko'] === null)
			{
				self::assertSame('not-applicable', $case['php_clean_markdown'], $case['id']);
			}
		}
	}

	public function test_converter_does_not_need_an_engine(): void
	{
		$constructor = new ReflectionMethod(MarkdownConverter::class, '__construct');
		$parameter = $constructor->getParameters()[0];

		self::assertSame('array', (string) $parameter->getType());
		self::assertSame('context', $parameter->getName());
	}

	public static function clean_export_cases(): iterable
	{
		foreach (self::corpus()['cases'] as $case)
		{
			if ($case['php_clean_markdown'] === 'supported')
			{
				yield $case['id'] => [$case['id']];
			}
		}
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
