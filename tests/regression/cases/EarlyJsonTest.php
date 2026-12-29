<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

final class EarlyJsonTest extends RegressionTestCase
{
	public function test_direct_exit_json_response_replaces_stale_output(): void
	{
		$result = $this->run_php_fixture(dirname(__DIR__) . '/fixtures/early_json_exit.php');

		self::assertSame(0, $result['status'], $result['stderr']);
		self::assertSame('{"ok":true}', $result['stdout']);
		self::assertStringNotContainsString('stale', $result['stdout']);
	}
}
