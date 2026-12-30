<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The shared semantic corpus for Wacko markup and CommonMark/GFM.
 *
 * A conversion case may be supported by the current editor or still pending.
 * Pending cases are requirements, not permission to keep a defect. Supported
 * cases are executed by the JavaScript checker as well, so the two consumers
 * cannot drift without being noticed.
 */
final class MarkdownWackoConversionTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	private const FIXTURE = __DIR__ . '/../fixtures/markdown-wacko-conversion.json';
	private const PAGE_ID = 42;

	public function test_markdown_baseline_and_every_decision_are_declared(): void
	{
		$corpus = self::corpus();

		self::assertSame(1, $corpus['schema']);
		self::assertSame('0.31.2', $corpus['markdown']['commonmark']);
		self::assertSame(['tables', 'strikethrough'], $corpus['markdown']['gfm']);

		for ($number = 1; $number <= 16; $number++)
		{
			$id = sprintf('C%02d', $number);

			self::assertArrayHasKey($id, $corpus['decisions']);
			self::assertSame('decided', $corpus['decisions'][$id]['status'], $id);
			self::assertNotSame('', $corpus['decisions'][$id]['choice'], $id);
		}
	}

	public function test_every_case_has_a_unique_id_and_a_complete_conversion_policy(): void
	{
		$ids = [];

		foreach (self::corpus()['cases'] as $case)
		{
			$id = $case['id'];

			self::assertNotSame('', $id);
			self::assertArrayNotHasKey($id, $ids, 'The case id is used twice: ' . $id);
			$ids[$id] = true;

			self::assertNotSame('', $case['category'], $id);
			self::assertTrue(is_string($case['wacko']) || $case['wacko'] === null, $id);
			self::assertIsString($case['markdown'], $id);
			self::assertIsString($case['clean_markdown'], $id);
			self::assertContains($case['wacko_import']['status'], ['convert', 'reject'], $id);
			self::assertIsArray($case['diagnostics'], $id);
			self::assertIsArray($case['config'], $id);
			self::assertContains($case['php_clean_markdown'], ['supported', 'pending', 'not-applicable'], $id);

			if ($case['php_clean_markdown'] === 'supported')
			{
				self::assertIsString($case['wacko'], $id);
			}

			if ($case['wacko_import']['status'] === 'convert')
			{
				// A declared loss may make the imported Wacko source differ from
				// the original export source. It must still be explicit.
				self::assertIsString($case['wacko_import']['expected'], $id);
			}
			else
			{
				// A rejected import may still have original Wacko source for the
				// independent export direction.
				self::assertNotSame([], $case['wacko_import']['diagnostics'], $id);
			}

			foreach (['wacko_to_markdown', 'markdown_to_wacko'] as $direction)
			{
				self::assertContains($case['javascript'][$direction], ['supported', 'pending'], $id . ': ' . $direction);
			}
		}

		self::assertGreaterThanOrEqual(30, count($ids), 'The corpus must cover the conceptual matrix, not a few examples.');
	}

	public function test_every_diagnostic_has_a_code_severity_policy_and_source_span(): void
	{
		$count = 0;

		foreach (self::corpus()['cases'] as $case)
		{
			$diagnostics = [
				...$case['diagnostics'],
				...$case['wacko_import']['diagnostics'],
			];

			foreach ($diagnostics as $diagnostic)
			{
				$count++;
				$label = $case['id'] . ': ' . $diagnostic['code'];

				self::assertMatchesRegularExpression('/^[a-z][a-z\d]*(?:-[a-z\d]+)*$/', $diagnostic['code'], $label);
				self::assertContains($diagnostic['severity'], ['info', 'warning', 'error'], $label);
				self::assertNotSame('', $diagnostic['policy'], $label);
				self::assertIsInt($diagnostic['source']['start'], $label);
				self::assertGreaterThanOrEqual(0, $diagnostic['source']['start'], $label);

				if ($diagnostic['source']['end'] !== null)
				{
					self::assertIsInt($diagnostic['source']['end'], $label);
					self::assertGreaterThanOrEqual($diagnostic['source']['start'], $diagnostic['source']['end'], $label);
				}
			}
		}

		self::assertGreaterThanOrEqual(15, $count, 'Loss and rejection policies must be visible in the corpus.');
	}

	public function test_server_side_export_covers_every_applicable_case(): void
	{
		$states = ['supported' => 0, 'pending' => 0, 'not-applicable' => 0];

		foreach (self::corpus()['cases'] as $case)
		{
			$states[$case['php_clean_markdown']]++;
		}

		// The latex case is pending on the PHP export: the clean export of
		// the (hl tex) block is not reviewed there yet - the JavaScript
		// side exports it, the PHP side does not.
		self::assertSame(39, $states['supported']);
		self::assertSame(1, $states['pending']);
		self::assertSame(3, $states['not-applicable']);
	}

	public function test_corpus_has_supported_and_pending_implementations(): void
	{
		$states = ['supported' => 0, 'pending' => 0];

		foreach (self::corpus()['cases'] as $case)
		{
			foreach ($case['javascript'] as $state)
			{
				$states[$state]++;
			}
		}

		self::assertGreaterThan(0, $states['supported'], 'The checker must prove that it executes real cases.');
		self::assertGreaterThan(0, $states['pending'], 'The conceptual gaps must remain visible as pending work.');
	}

	public function test_corpus_covers_every_construct_category(): void
	{
		$categories = [];

		foreach (self::corpus()['cases'] as $case)
		{
			$categories[$case['category']] = true;
		}

		$categories = array_keys($categories);
		sort($categories);

		self::assertSame(
			['block', 'code', 'container', 'dynamic', 'footnote', 'inline', 'link', 'media', 'security', 'table'],
			$categories
		);
	}

	/**
	 * The current Wacko renderer must meet the baseline of every case which
	 * declares expected intermediate HTML.
	 */
	#[DataProvider('wacko_html_cases')]
	public function test_wacko_baseline_html(string $id): void
	{
		$case = self::case($id);
		$engine = $this->create_engine($case['config']);
		$engine->page = ['page_id' => self::PAGE_ID, 'tag' => $case['config']['tag'] ?? 'TestPage'];
		$engine->method = 'show';

		self::assertSame(
			$case['wacko_html'],
			$this->run_formatter($engine, 'wacko', $case['wacko']),
			$id
		);
	}

	public static function wacko_html_cases(): iterable
	{
		foreach (self::corpus()['cases'] as $case)
		{
			if ($case['wacko_html'] !== null)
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
		static $corpus = null;

		if ($corpus === null)
		{
			$corpus = json_decode(
				(string) file_get_contents(self::FIXTURE),
				true,
				512,
				JSON_THROW_ON_ERROR
			);
		}

		return $corpus;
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
