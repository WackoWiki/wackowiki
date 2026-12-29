<?php

declare(strict_types=1);

/*
 * Runs a module of the administration panel in a process of its own.
 *
 * The script is not a test: the test that uses it runs it in a process of
 * its own, because some modules of the panel end the request with exit()
 * and the tests have to look at the answer of the request.
 */

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once __DIR__ . '/WackoEngine.php';
require_once __DIR__ . '/FixtureDatabase.php';

$mode = (string) getenv('WACKO_TEST_ADMIN_MODULE');
$get = json_decode((string) getenv('WACKO_TEST_ADMIN_GET'), true);
$post = json_decode((string) getenv('WACKO_TEST_ADMIN_POST'), true);

$_GET = is_array($get) ? $get : [];
$_POST = is_array($post) ? $post : [];
$_REQUEST = $_GET + $_POST;

$_SERVER['REQUEST_URI'] = '/admin.php';
$_SERVER['REQUEST_METHOD'] = $_POST === [] ? 'GET' : 'POST';
$_SERVER['SERVER_PORT'] = '443';
$_SERVER['SERVER_NAME'] = 'example.test';
$_SERVER['SERVER_SOFTWARE'] = 'the-server-of-the-test';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
$_SERVER['REMOTE_ADDR'] = '192.0.2.1';

$database = new fixture_database();
$http = new unit_test_http();

$engine = new Wacko($database, $http);

$engine->method = 'show';
$engine->user_lang = 'en';
$engine->page_lang = 'en';

$database->ap_mode = 1;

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

$engine->sess->user_profile = $user;

// The tables and the directories of the backup of the database.
$tables = [];
$directories = [];

unset($tables, $directories);

include 'admin/common/database.php';

include 'admin/module/' . $mode . '.php';

$function = 'admin_' . $mode;

if (!function_exists($function))
{
	fwrite(STDERR, 'The module has no function: ' . $function . "\n");

	exit(1);
}

// The panel of the administration sets the context of the page before it
// calls the module.
$engine->module = $mode;
$engine->tag = 'admin.php&mode=' . $mode;
$engine->context[++$engine->current_context] = $engine->tag;

$function($engine, $mode, $tables, $directories);
