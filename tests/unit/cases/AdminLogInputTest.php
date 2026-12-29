<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Regression coverage of scalar system-log input normalization.
 */
final class AdminLogInputTest extends AdminModuleTestCase
{
	public function test_array_action_does_not_purge_log(): void
	{
		$this->post('system_log', ['action' => ['purge_log']]);

		self::assertSame(1, $this->log_entries());
	}

	public function test_array_log_id_does_not_delete_row(): void
	{
		$this->post('system_log', ['action' => 'delete_log', 'log_id' => ['1']]);

		self::assertSame(1, $this->log_entries());
	}

	public function test_array_filter_cannot_broaden_filtered_purge(): void
	{
		$filter = admin_log_filter_input(['q' => ['TestPage']]);

		self::assertSame("\u{E000}", $filter['q']);
		self::assertSame(1, $this->log_entries());
	}

	private function log_entries(): int
	{
		$row = $this->database->load_single(
			'SELECT COUNT(log_id) AS n FROM ' . $this->database->table_prefix . 'log'
		);

		return (int) ($row['n'] ?? 0);
	}
}
