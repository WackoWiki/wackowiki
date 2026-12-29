<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__, 3) . '/src/formatter/class/markdown_import.php';

/**
 * Conservative Markdown to Wacko import with explicit loss and rejection.
 */
final class MarkdownImportTest extends UnitTestCase
{
	private const FIXTURE = __DIR__ . '/../fixtures/markdown-wacko-conversion.json';

	#[DataProvider('corpus_cases')]
	public function test_conservative_import_matches_corpus(string $id): void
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

	public static function corpus_cases(): iterable
	{
		foreach (self::corpus()['cases'] as $case)
		{
			yield $case['id'] => [$case['id']];
		}
	}

	public function test_rejection_returns_no_wacko_output(): void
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

	public function test_unreviewed_constructs_are_rejected(): void
	{
		$cases = [
			'- item' => 'list-unsupported',
			'    code' => 'indented-code-unsupported',
			'![alt](https://example.test/image.png)' => 'image-unsupported',
		];

		foreach ($cases as $markdown => $code)
		{
			$result = (new MarkdownImporter())->convert($markdown);

			self::assertNull($result['wacko'], $code);
			self::assertSame($code, $result['diagnostics'][0]['code']);
		}
	}

	public function test_code_regions_keep_dynamic_and_html_literal(): void
	{
		$result = (new MarkdownImporter())->convert("```\n{{toc}}<script>\n```");

		self::assertSame("%%\n{{toc}}<script>\n%%", $result['wacko']);
		self::assertSame([], $result['diagnostics']);
	}

	public function test_diagnostic_spans_use_unicode_codepoints(): void
	{
		$result = (new MarkdownImporter())->convert("é`one\ntwo`");

		self::assertSame('é##one two##', $result['wacko']);
		self::assertSame(5, $result['diagnostics'][0]['source']['start']);
		self::assertSame(6, $result['diagnostics'][0]['source']['end']);
	}

	public function test_converter_has_no_engine_dependency(): void
	{
		$constructor = new ReflectionMethod(MarkdownImporter::class, '__construct');
		$parameter = $constructor->getParameters()[0];

		self::assertSame('array', (string) $parameter->getType());
		self::assertSame('context', $parameter->getName());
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
