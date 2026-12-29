<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The budget of the memory of the wiki.
 *
 * The memory of a request of the wiki is measured in a process of its own
 * (the class MemoryProcess): the counters of PHP are the counters of the
 * process, a request cannot be measured from the outside.
 *
 * The budget has two parts:
 *
 * - The budget of every kind of request: the memory that the request needs
 *   above the boot of the wiki must stay below a fixed number of megabytes.
 * - The value of the last release: the measurement of the last release is
 *   kept in a file of the suite, a change that doubles the memory use of the
 *   wiki is visible.
 */
final class MemoryBudgetTest extends UnitTestCase
{
	/**
	 * The budget of every kind of request, in bytes.
	 *
	 * The budget is the memory that the request needs above the boot of the
	 * wiki: the price of the boot (the compilation of the sources, the seed
	 * of the database) is the price of every request and is not the subject
	 * of this test.
	 *
	 * The budgets leave room for the differences between the versions of PHP
	 * and for the extensions of the process: a small growth is not a defect,
	 * a doubling is (the test of the baseline of the last release).
	 */
	private const BUDGETS = [
		'page'		=> 2097152,
		'page_body'	=> 8388608,
		'handler'	=> 2097152,
		'action'		=> 1048576,
	];

	/**
	 * The file that holds the measurement of the last release.
	 */
	private const BASELINE = __DIR__ . '/../../baselines/memory.json';

	/**
	 * The factor that the memory use may grow before the test complains.
	 *
	 * The measurement depends on the version of PHP and on the extensions of
	 * the process: a small growth is not a defect, a doubling is.
	 */
	private const GROWTH = 2.0;

	/**
	 * The release that the baseline of the memory was measured on.
	 */
	private const RELEASE = '6.3.2 (the commit 9e17111de)';

	public function test_budget_of_every_kind_of_request_is_kept(): void
	{
		foreach (self::BUDGETS as $kind => $budget) {
			$measurement = MemoryProcess::measure($kind);

			self::assertGreaterThan(
				0,
				$measurement['answer'],
				'The request of the kind ' . $kind . ' has answered nothing.'
			);

			self::assertLessThanOrEqual(
				$budget,
				$measurement['growth_used'],
				'The request of the kind ' . $kind . ' needs ' .
					round($measurement['growth_used'] / 1048576, 2) . ' MiB above the boot of the wiki, ' .
					'the budget is ' . round($budget / 1048576, 2) . ' MiB.'
			);
		}
	}

	public function test_memory_use_does_not_double(): void
	{
		$baseline = $this->baseline();

		self::assertNotEmpty($baseline, 'The baseline of the memory is empty.');

		foreach ($baseline as $kind => $value) {
			self::assertArrayHasKey($kind, self::BUDGETS, 'The baseline knows an unknown kind of request: ' . $kind);

			$measurement = MemoryProcess::measure($kind);

			self::assertLessThanOrEqual(
				(int) round($value * self::GROWTH),
				$measurement['growth_used'],
				'The request of the kind ' . $kind . ' needs ' .
					round($measurement['growth_used'] / 1048576, 2) . ' MiB above the boot of the wiki, ' .
					'the last release (' . self::RELEASE . ') needed ' . round($value / 1048576, 2) . ' MiB.'
			);
		}
	}

	/**
	 * The baseline knows every kind of request that the budget knows.
	 */
	public function test_baseline_knows_every_kind_of_request(): void
	{
		$baseline = $this->baseline();

		foreach (array_keys(self::BUDGETS) as $kind) {
			self::assertArrayHasKey($kind, $baseline, 'The baseline of the memory does not know the kind: ' . $kind);
		}
	}

	/**
	 * The measurement of the last release.
	 *
	 * @return array<string, int>
	 */
	private function baseline(): array
	{
		if (!is_file(self::BASELINE))
		{
			return [];
		}

		$values = json_decode((string) file_get_contents(self::BASELINE), true);

		if (!is_array($values))
		{
			return [];
		}

		$baseline = [];

		foreach ($values as $kind => $value) {
			$baseline[(string) $kind] = (int) ($value['growth_used'] ?? 0);
		}

		return $baseline;
	}
}
