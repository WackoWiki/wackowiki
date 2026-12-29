<?php

declare(strict_types=1);

/*
 * Runs the action of the feed with the stub of the library of the feeds.
 *
 * The script is not a test: the test that uses it runs it in a process of
 * its own, because the stub of the library has the name of the library
 * itself and the library can be loaded only once in a process.
 */

// The stub of the library must be loaded before the autoloader of the
// composer can load the real library.
require_once __DIR__ . '/SimplePieStub.php';

// The directory of the cache of the feeds comes from the process of the test:
// the test and the script must use the same directory.
define('CACHE_FEED_DIR', (string) getenv('WACKO_TEST_FEED_CACHE'));

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once __DIR__ . '/WackoEngine.php';
require_once __DIR__ . '/FixtureDatabase.php';

$params = json_decode((string) getenv('WACKO_TEST_PARAMS'), true);
$params = is_array($params) ? $params : [];

$database = new fixture_database();
$http = new unit_test_http();

$engine = new Wacko($database, $http);
$engine->method = 'show';
$engine->user_lang = 'en';
$engine->page_lang = 'en';

// The engine reads the message set of the language of the visitor.
$engine->set_language('en', true);

// The page that the action shows.
$page = $database->load_single(
	'SELECT p.*, u.user_name, o.user_name AS owner_name ' .
	'FROM ' . $database->table_prefix . 'page p ' .
		'LEFT JOIN ' . $database->table_prefix . 'user o ON (p.owner_id = o.user_id) ' .
		'LEFT JOIN ' . $database->table_prefix . 'user u ON (p.user_id = u.user_id) ' .
	'WHERE p.tag = ' . $database->q('TestPage') . ' ' .
	'LIMIT 1'
);

$engine->page = $page;
$engine->tag = $page['tag'];
$engine->context = [1 => $page['tag']];
$engine->current_context = 1;

// The wiki runs its actions with the directory of the sources as the working
// directory: the action includes its language files and its template by a
// relative path.
chdir(dirname(__DIR__, 3) . '/src');

$_GET = $params;
$_REQUEST = $params;

$engine->action('feed', $params);

echo json_encode(SimplePie\SimplePie::$calls);
