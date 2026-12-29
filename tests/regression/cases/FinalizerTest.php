<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

final class FinalizerTest extends RegressionTestCase
{
	public function test_diagnostic_failure_still_finalizes_response(): void
	{
		$marker = XML_DIR . '/finalizer-' . getmypid() . '.marker';

		try {
			$result = $this->run_php_fixture(
				dirname(__DIR__) . '/fixtures/finalizer_diagnostic_failure.php',
				['WACKO_FINALIZER_MARKER' => $marker]
			);

			self::assertNotSame(0, $result['status']);
			self::assertFileExists($marker);
			self::assertSame('finalized', file_get_contents($marker));
			self::assertStringNotContainsString('finalized', $result['stdout']);
		}
		finally {
			@unlink($marker);
		}
	}

	public function test_cache_and_response_finalizer_receive_identical_completed_bytes(): void
	{
		$marker = XML_DIR . '/finalizer-success-' . getmypid() . '.marker';

		try {
			$result = $this->run_php_fixture(
				dirname(__DIR__) . '/fixtures/finalizer_success.php',
				['WACKO_FINALIZER_MARKER' => $marker]
			);
			$expected_body = 'response body' . "\n</body>\n</html>";

			self::assertSame(0, $result['status'], $result['stderr']);
			self::assertSame($expected_body, $result['stdout']);
			self::assertSame($expected_body, (string) @file_get_contents($marker . '.cache'));
			self::assertSame($expected_body, (string) @file_get_contents($marker . '.final'));
		}
		finally {
			@unlink($marker . '.cache');
			@unlink($marker . '.final');
		}
	}

	public function test_worker_uses_objects_that_caller_hands_over(): void
	{
		// The worker of the end of the request must not reach into the scope
		// of the wiki: it uses the objects that the caller hands over. The
		// fixture keeps the objects of the request in the scope of a function,
		// the global scope of the process holds another response layer.
		$marker = XML_DIR . '/finalizer-injection-' . getmypid() . '.marker';

		try {
			$result = $this->run_php_fixture(
				dirname(__DIR__) . '/fixtures/finalizer_injection.php',
				['WACKO_FINALIZER_MARKER' => $marker]
			);

			self::assertSame(0, $result['status'], $result['stderr']);
			self::assertSame('response body' . "\n</body>\n</html>", $result['stdout']);
			self::assertFileExists($marker . '.cache');
			self::assertFileExists($marker . '.final');
			self::assertFileDoesNotExist($marker . '.global');
			self::assertFileDoesNotExist($marker . '.global-final');
		}
		finally {
			@unlink($marker . '.cache');
			@unlink($marker . '.final');
			@unlink($marker . '.global');
			@unlink($marker . '.global-final');
		}
	}

	public function test_session_terminator_runs_before_response_finalizer(): void
	{
		$marker = XML_DIR . '/finalizer-order-' . getmypid() . '.marker';

		try {
			$result = $this->run_php_fixture(
				dirname(__DIR__) . '/fixtures/finalizer_session_order.php',
				['WACKO_FINALIZER_MARKER' => $marker]
			);

			self::assertSame(0, $result['status'], $result['stderr']);
			self::assertSame(
				"session\ndiagnostic\nconsole\ncache\nfinal\n",
				(string) @file_get_contents($marker)
			);
			self::assertSame(
				'response body' . "\n</body>\n</html>",
				$result['stdout']
			);
		}
		finally {
			@unlink($marker);
		}
	}
}
