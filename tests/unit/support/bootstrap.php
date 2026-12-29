<?php

declare(strict_types=1);

/*
 * Bootstrap of the WackoWiki unit suite.
 *
 * The unit suite covers self-contained WackoWiki classes: no database, no
 * HTTP request and no live wiki cache is required. Everything the suite
 * writes goes into a disposable directory below the system temporary
 * directory.
 */

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once __DIR__ . '/UnitTestCase.php';
require_once __DIR__ . '/WackoEngine.php';
require_once __DIR__ . '/MessageScanner.php';
require_once __DIR__ . '/MessageVisitor.php';
require_once __DIR__ . '/SetupTestCase.php';
require_once __DIR__ . '/InstallerProcess.php';
require_once __DIR__ . '/SettingsProcess.php';
require_once __DIR__ . '/HttpResponse.php';
require_once __DIR__ . '/HttpProcess.php';
require_once __DIR__ . '/MemoryProcess.php';
require_once __DIR__ . '/SessionStore.php';
require_once __DIR__ . '/Mail.php';
require_once __DIR__ . '/MailQueueProcess.php';
require_once __DIR__ . '/McpProcess.php';
require_once __DIR__ . '/RunsFormatters.php';
require_once __DIR__ . '/SourceDirectory.php';
require_once __DIR__ . '/RunsActions.php';
require_once __DIR__ . '/RunsHandlers.php';
require_once __DIR__ . '/RunsThemes.php';
require_once __DIR__ . '/FeedProcess.php';
require_once __DIR__ . '/FixtureDatabase.php';
require_once __DIR__ . '/TestWiki.php';
require_once __DIR__ . '/ActionTestCase.php';
require_once __DIR__ . '/PageHandlerTestCase.php';
require_once __DIR__ . '/RunsAdminModules.php';
require_once __DIR__ . '/AdminTestEngine.php';
require_once __DIR__ . '/AdminModuleTestCase.php';
require_once __DIR__ . '/AdminModuleProcess.php';
require_once __DIR__ . '/CoreTestEngine.php';
require_once __DIR__ . '/LegacyIncludeEngine.php';
require_once __DIR__ . '/CoreTestCase.php';
require_once __DIR__ . '/EndToEndTestCase.php';
