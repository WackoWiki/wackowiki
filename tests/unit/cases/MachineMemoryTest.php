<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Memory budgets of large machine-export documents and collections.
 */
final class MachineMemoryTest extends UnitTestCase
{
	private const PAGE_BUDGET = 4 * 1024 * 1024;
	private const COLLECTION_BUDGET = 12 * 1024 * 1024;
	private const REAL_COLLECTION_BUDGET = 16 * 1024 * 1024;
	private const RESPONSE_BUDGET = 4 * 1024 * 1024 + 16384;

	public function test_large_machine_page_stays_within_budget(): void
	{
		$measurement = MemoryProcess::measure('machine_page');

		self::assertGreaterThan(0, $measurement['answer']);
		self::assertLessThanOrEqual(self::PAGE_BUDGET, $measurement['growth_used']);
	}

	public function test_large_machine_collections_stay_within_budgets(): void
	{
		foreach (['machine_snapshot', 'machine_search', 'machine_sync'] as $kind)
		{
			$measurement = MemoryProcess::measure($kind);

			self::assertGreaterThan(0, $measurement['answer'], $kind);
			self::assertLessThanOrEqual(
				self::RESPONSE_BUDGET,
				$measurement['answer'],
				$kind . ' exceeds the JSON budget.'
			);
			self::assertLessThanOrEqual(
				self::COLLECTION_BUDGET,
				$measurement['growth_used'],
				$kind . ' exceeds the used-memory budget.'
			);
			self::assertLessThanOrEqual(
				self::REAL_COLLECTION_BUDGET,
				$measurement['growth_real'],
				$kind . ' exceeds the allocator budget.'
			);
		}
	}
}
