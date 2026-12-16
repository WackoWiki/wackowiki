<?php

declare(strict_types=1);

/*
 * Bootstrap of the live PostgreSQL integration suite.
 *
 * This suite is deliberately separate from the deterministic unit and
 * regression suites. It runs only when a dedicated test database is named by
 * WACKO_TEST_PGSQL_DSN; it never falls back to a database of the developer.
 */

require_once dirname(__DIR__) . '/unit/support/bootstrap.php';
require_once dirname(__DIR__, 2) . '/src/setup/common.php';
require_once __DIR__ . '/support/PostgresTestCase.php';
require_once __DIR__ . '/support/PostgresRuntimeProcess.php';
