<?php

declare(strict_types=1);

/*
 * Runs the panel of the administration in a process of its own.
 *
 * The script is not a test: the test that uses it runs it in a process of its
 * own, because the panel of the administration ends the request with exit()
 * and the tests have to look at the answer of the request.
 */

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once __DIR__ . '/WackoEngine.php';
require_once __DIR__ . '/FixtureDatabase.php';

// The constants of the panel of the administration (src/config/constants.php).
if (!defined('RECOVERY_MODE')) {
	define('RECOVERY_MODE', 0);
}

if (!defined('AP_DEV_NOLOGIN')) {
	define('AP_DEV_NOLOGIN', 0);
}

$scheme = (string) getenv('WACKO_TEST_ADMIN_SCHEME');
$user_scheme = getenv('WACKO_TEST_ADMIN_USER_SCHEME');

$_GET = [];
$_POST = [];
$_REQUEST = [];

$_SERVER['REQUEST_URI'] = '/admin.php';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SERVER_PORT'] = '443';
$_SERVER['SERVER_NAME'] = 'example.test';
$_SERVER['SERVER_SOFTWARE'] = 'the-server-of-the-test';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
$_SERVER['REMOTE_ADDR'] = '192.0.2.1';

$database = new fixture_database();
$http = new unit_test_http();

$engine = new Wacko($database, $http);

// The panel of the administration reads the data layer of the wiki from the
// scope of the request (src/index.php builds it there).
$db = $database;

$engine->method = 'show';
$engine->user_lang = 'en';
$engine->page_lang = 'en';

$database->ap_mode = 1;
$database->recovery_password = password_hash('the-password-of-the-panel', PASSWORD_DEFAULT);

if ($scheme !== '') {
	$database->color_scheme = (int) $scheme;
}

// The message set of the panel is read with a relative path: the engine
// needs the directory of the sources as the working directory.
chdir(dirname(__DIR__, 3) . '/src');

$engine->set_language('en', true);

// The session of the administrator: the panel refuses a visitor without it.
$engine->sess->ap_created = time();
$engine->sess->ap_last_activity = time();

$user = $database->load_single(
	'SELECT u.*, s.theme, s.user_lang, s.list_count, s.menu_items, s.show_comments,
		s.show_spaces, s.numerate_links, s.diff_mode, s.color_scheme, s.timezone,
		s.date_preference, s.sorting_comments, s.comments_offset, s.hide_lastsession,
		s.validate_ip, s.dont_redirect, s.send_watchmail, s.show_files, s.allow_intercom,
		s.allow_massemail, s.doubleclick_edit, s.editor_height, s.autosave_draft,
		s.syntax_highlighting, s.live_preview, s.zenmode, s.widescreen_mode, s.noid_pubs,
		s.session_length, s.notify_minor_edit, s.notify_page, s.notify_comment
	FROM ' . $database->table_prefix . 'user u
	LEFT JOIN ' . $database->table_prefix . 'user_setting s ON (s.user_id = u.user_id)
	WHERE u.user_name = ' . $database->q('Admin') . '
	LIMIT 1'
);

if ($user_scheme !== false && $user_scheme !== '') {
	$user['color_scheme'] = $user_scheme === 'none' ? null : (int) $user_scheme;
}

$engine->sess->user_profile = $user;

include 'admin/admin.php';
