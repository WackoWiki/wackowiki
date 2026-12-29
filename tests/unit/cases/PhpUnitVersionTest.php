<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The version of the test runner guards the test tree of the wiki.
 *
 * PHPUnit 13 requires PHP 8.4, the base version of the wiki, and the tree
 * is written for the API of PHPUnit 13: the suite runs on PHPUnit 13 or a
 * newer version of the same line, and this test fails when the wiki runs
 * the suite with an older runner.
 */
final class PhpUnitVersionTest extends UnitTestCase
{
	public function test_the_suite_runs_on_phpunit_13_or_newer(): void
	{
		$series = PHPUnit\Runner\Version::series();

		self::assertMatchesRegularExpression('/^\d+\.\d+$/', $series);

		$major = (int) strtok($series, '.');

		self::assertGreaterThanOrEqual(13, $major);
	}
}