<?php

declare(strict_types=1);

/*
 * Shared PHPUnit bootstrap.
 *
 * Both the regression suite and the unit suite bootstrap through this file so
 * that the constants, the Composer autoloader and the shared WackoWiki classes
 * are set up exactly once, independent of the suite that PHPUnit loads first.
 *
 * The constants mirror src/config/constants.php. That file cannot be loaded
 * directly because it hardcodes the paths relative to the src directory and
 * because the tests have to redirect XML_DIR into a temporary directory.
 */

if (!defined('IN_WACKO'))
{
	define('IN_WACKO', 'wacko-test');
}

// The memory of the process of the tests. The suite reads every message set
// of the wiki and of the administration panel (the message sets hold more
// than a hundred thousand lines), the default of the command line of PHP
// (128 MB) is not enough for it: the process died in the middle of the suite
// with "Allowed memory size of 134217728 bytes exhausted".
if (ini_get('memory_limit') !== '-1')
{
	ini_set('memory_limit', '512M');
}

// The start of the request. The production defines it in src/class/init.php,
// the core reads it when it delays a login (login_delay()).
if (!defined('WACKO_STARTED'))
{
	define('WACKO_STARTED', microtime(true));
}

if (!defined('HTML_ENTITIES_CHARSET'))
{
	define('HTML_ENTITIES_CHARSET', 'UTF-8');
}

if (!defined('NBSP'))
{
	// The value of src/config/constants.php: a no-break space (U+00A0).
	define('NBSP', "\u{00A0}");
}

if (!defined('DAYSECS'))
{
	define('DAYSECS', 86400);
}

if (!defined('SYSTEM_LANG'))
{
	define('SYSTEM_LANG', -1);
}

if (!defined('GUEST'))
{
	define('GUEST', 'guest@wacko');
}

if (!defined('CHMOD_FILE'))
{
	define('CHMOD_FILE', 0644);
}

if (!defined('CHMOD_SAFE'))
{
	define('CHMOD_SAFE', 0640);
}

// The value of src/config/constants.php: the mode of the cookies of the
// session.
if (!defined('COOKIE_SAMESITE'))
{
	define('COOKIE_SAMESITE', 'Lax');
}

if (!defined('CHMOD_DIR'))
{
	define('CHMOD_DIR', 0755);
}

if (!defined('IMAGE_DIR'))
{
	define('IMAGE_DIR', 'image');
}

// The directories of the files of the wiki. The production values are
// relative to the src directory, the tests use absolute paths: a test must
// not write into the wiki of the developer.
//
// The modules of the administration panel write the backups of the database
// and the files of the wiki into these directories: the tests get copies of
// their own, the files of the wiki of the developer stay untouched.
if (!defined('BACKUP_DIR'))
{
	define('BACKUP_DIR', wacko_test_directory('backup'));
}

if (!defined('DATA_DIR'))
{
	define('DATA_DIR', dirname(__DIR__) . '/src/file/data');
}

if (!defined('THUMB_DIR'))
{
	define('THUMB_DIR', wacko_test_directory('thumb'));
}

if (!defined('THUMB_LOCAL_DIR'))
{
	define('THUMB_LOCAL_DIR', wacko_test_directory('thumb_local'));
}

// The directories of the attachments of the wiki hold the files of the
// developer: a test must not see them. The tests that need a file write it
// into the directory of their own.
if (!defined('UPLOAD_GLOBAL_DIR'))
{
	define('UPLOAD_GLOBAL_DIR', wacko_test_directory('global'));
}

if (!defined('UPLOAD_LOCAL_DIR'))
{
	define('UPLOAD_LOCAL_DIR', wacko_test_directory('perpage'));
}

/**
 * The name of a disposable directory of the tests.
 *
 * The tests write into disposable directories: the wiki of the developer stays
 * untouched. The root of these directories is the environment variable
 * `WACKO_TEST_TMP`, the directory of the system temporary directory when the
 * variable is not set. Every directory belongs to the process: the tests of
 * two processes do not see each other.
 *
 * @param string $name The name of the directory.
 */
function wacko_test_root(string $name): string
{
	$root = getenv('WACKO_TEST_TMP');
	$root = ($root !== false && $root !== '')
		? rtrim($root, '/')
		: rtrim(sys_get_temp_dir(), '/');

	return $root . '/wackowiki-' . $name . '-' . getmypid();
}

/**
 * Create a directory of its own for a test and remove it when the process
 * ends.
 *
 * @param string      $name   The name of the directory.
 * @param string|null $source The directory of the wiki that the copy holds.
 */
function wacko_test_directory(string $name, ?string $source = null): string
{
	$root = wacko_test_root($name);

	if (!is_dir($root) && !mkdir($root, 0700, true) && !is_dir($root))
	{
		throw new RuntimeException('Unable to create the test directory: ' . $root);
	}

	if ($source !== null)
	{
		foreach (scandir($source) ?: [] as $entry)
		{
			if ($entry === '.' || $entry === '..')
			{
				continue;
			}

			$path = $source . '/' . $entry;

			if (is_file($path))
			{
				copy($path, $root . '/' . $entry);
			}
		}
	}

	register_shutdown_function(static function () use ($root): void {
		$remove = static function (string $directory) use (&$remove): void {
			foreach (scandir($directory) ?: [] as $entry)
			{
				if ($entry === '.' || $entry === '..')
				{
					continue;
				}

				$path = $directory . '/' . $entry;

				if (is_dir($path) && !is_link($path))
				{
					$remove($path);
				}
				else
				{
					@unlink($path);
				}
			}

			@rmdir($directory);
		};

		$remove($root);
	});

	return $root;
}

// The sitemap of the wiki.
if (!defined('SITEMAP_XML'))
{
	define('SITEMAP_XML', 'sitemap.xml');
}

// The kinds of the menus of the wiki.
if (!defined('MENU_AUTO'))
{
	define('MENU_AUTO', 0);
}

if (!defined('MENU_USER'))
{
	define('MENU_USER', 1);
}

if (!defined('MENU_DEFAULT'))
{
	define('MENU_DEFAULT', 2);
}

// The token of the authentication of the wiki.
if (!defined('AUTH_TOKEN'))
{
	define('AUTH_TOKEN', 'Auth');
}

// The engine reads the message sets from these directories when a message is
// not part of the message set of the engine. The production values are
// relative to the src directory, the tests use absolute paths.
if (!defined('LANG_DIR'))
{
	define('LANG_DIR', dirname(__DIR__) . '/src/lang');
}

if (!defined('THEME_DIR'))
{
	define('THEME_DIR', dirname(__DIR__) . '/src/theme');
}

// The router and the HTTP layer read their configuration from these
// directories. The production values are relative to the src directory, the
// tests use absolute paths.
//
// The modules of the administration panel write into the directory of the
// configuration: the tests get a copy of their own, so the files of the
// wiki of the developer stay untouched.
if (!defined('CONFIG_DIR'))
{
	$wacko_test_config_dir = wacko_test_root('config');

	$wacko_test_config_source = dirname(__DIR__) . '/src/config';

	if (!is_dir($wacko_test_config_dir) && !mkdir($wacko_test_config_dir, 0700, true) && !is_dir($wacko_test_config_dir))
	{
		throw new RuntimeException('Unable to create the test configuration directory: ' . $wacko_test_config_dir);
	}

	foreach (scandir($wacko_test_config_source) ?: [] as $entry)
	{
		if ($entry === '.' || $entry === '..')
		{
			continue;
		}

		$path = $wacko_test_config_source . '/' . $entry;

		if (is_file($path))
		{
			copy($path, $wacko_test_config_dir . '/' . $entry);
		}
	}

	define('CONFIG_DIR', $wacko_test_config_dir);

	register_shutdown_function(static function () use ($wacko_test_config_dir): void {
		foreach (glob($wacko_test_config_dir . '/*') ?: [] as $file)
		{
			if (is_file($file))
			{
				@unlink($file);
			}
		}

		@rmdir($wacko_test_config_dir);
	});
}

if (!defined('HANDLER_DIR'))
{
	define('HANDLER_DIR', dirname(__DIR__) . '/src/handler');
}

// The actions of the wiki live in this directory. The production value is
// relative to the src directory, the engine of the wiki passes it to the
// include of the action.
if (!defined('ACTION_DIR'))
{
	define('ACTION_DIR', 'action');
}

// The formatters of the wiki live in this directory. A harness that needs a
// formatter of its own (a customized formatter for example) defines the
// constant before it loads this bootstrap.
if (!defined('FORMATTER_DIR'))
{
	define('FORMATTER_DIR', dirname(__DIR__) . '/src/formatter');
}

// The cache of the templates of the formatters lives in a disposable
// directory below the system temporary directory.
if (!defined('CACHE_TEMPLATE_DIR'))
{
	$wacko_test_template_cache = wacko_test_root('template-cache');

	if (!is_dir($wacko_test_template_cache) && !mkdir($wacko_test_template_cache, 0700, true) && !is_dir($wacko_test_template_cache))
	{
		throw new RuntimeException('Unable to create the test template cache directory: ' . $wacko_test_template_cache);
	}

	define('CACHE_TEMPLATE_DIR', $wacko_test_template_cache);

	register_shutdown_function(static function () use ($wacko_test_template_cache): void {
		$remove = static function (string $directory) use (&$remove): void {
			foreach (scandir($directory) ?: [] as $entry)
			{
				if ($entry === '.' || $entry === '..')
				{
					continue;
				}

				$path = $directory . '/' . $entry;

				if (is_dir($path) && !is_link($path))
				{
					$remove($path);
				}
				else
				{
					@unlink($path);
				}
			}

			@rmdir($directory);
		};

		$remove($wacko_test_template_cache);
	});
}

// The configuration cache is written by the router and by the HTTP layer.
// It lives in a disposable directory below the system temporary directory.
if (!defined('CACHE_CONFIG_DIR'))
{
	$wacko_test_cache = wacko_test_root('cache');

	if (!is_dir($wacko_test_cache) && !@mkdir($wacko_test_cache, 0700, true) && !is_dir($wacko_test_cache))
	{
		throw new RuntimeException('Unable to create the test cache directory: ' . $wacko_test_cache);
	}

	define('CACHE_CONFIG_DIR', $wacko_test_cache);

	register_shutdown_function(static function () use ($wacko_test_cache): void {
		foreach (glob($wacko_test_cache . '/*') ?: [] as $file)
		{
			if (is_file($file))
			{
				@unlink($file);
			}
		}

		@rmdir($wacko_test_cache);
	});
}

// The cache of the pages of the response layer lives in a directory of its
// own, the directory of the configuration holds other files.
if (!defined('CACHE_PAGE_DIR'))
{
	$wacko_test_page_cache = wacko_test_root('page-cache');

	if (!is_dir($wacko_test_page_cache) && !@mkdir($wacko_test_page_cache, 0700, true) && !is_dir($wacko_test_page_cache))
	{
		throw new RuntimeException('Unable to create the test page cache directory: ' . $wacko_test_page_cache);
	}

	define('CACHE_PAGE_DIR', $wacko_test_page_cache);

	register_shutdown_function(static function () use ($wacko_test_page_cache): void {
		foreach (glob($wacko_test_page_cache . '/*') ?: [] as $file)
		{
			if (is_file($file))
			{
				@unlink($file);
			}
		}

		@rmdir($wacko_test_page_cache);
	});
}

// The cache of the sessions lives in a directory of its own, the store of
// the sessions in the files writes the session of the visitor below it.
if (!defined('CACHE_SESSION_DIR'))
{
	$wacko_test_session_cache = wacko_test_root('session-cache');

	if (!is_dir($wacko_test_session_cache) && !@mkdir($wacko_test_session_cache, 0700, true) && !is_dir($wacko_test_session_cache))
	{
		throw new RuntimeException('Unable to create the test session directory: ' . $wacko_test_session_cache);
	}

	define('CACHE_SESSION_DIR', $wacko_test_session_cache);

	register_shutdown_function(static function () use ($wacko_test_session_cache): void {
		// The store of the sessions writes them below the directory, in
		// three levels of directories.
		$remove = static function (string $directory) use (&$remove): void {
			foreach (scandir($directory) ?: [] as $entry)
			{
				if ($entry === '.' || $entry === '..')
				{
					continue;
				}

				$path = $directory . '/' . $entry;

				if (is_dir($path) && !is_link($path))
				{
					$remove($path);
				}
				else
				{
					@unlink($path);
				}
			}

			@rmdir($directory);
		};

		$remove($wacko_test_session_cache);
	});
}

// The cache of the SQL queries lives in a directory of its own, the data
// layer writes it and invalidates it.
if (!defined('CACHE_SQL_DIR'))
{
	$wacko_test_sql_cache = wacko_test_root('sql-cache');

	if (!is_dir($wacko_test_sql_cache) && !@mkdir($wacko_test_sql_cache, 0700, true) && !is_dir($wacko_test_sql_cache))
	{
		throw new RuntimeException('Unable to create the test SQL cache directory: ' . $wacko_test_sql_cache);
	}

	define('CACHE_SQL_DIR', $wacko_test_sql_cache);

	register_shutdown_function(static function () use ($wacko_test_sql_cache): void {
		foreach (glob($wacko_test_sql_cache . '/*') ?: [] as $file)
		{
			if (is_file($file))
			{
				@unlink($file);
			}
		}

		@rmdir($wacko_test_sql_cache);
	});
}

// The cache of the feeds of the wiki. The production value is relative to
// the src directory, the tests use a disposable directory: a test must not
// write into the wiki of the developer.
if (!defined('CACHE_FEED_DIR'))
{
	$wacko_test_feed_cache = wacko_test_root('feed-cache');

	if (!is_dir($wacko_test_feed_cache) && !@mkdir($wacko_test_feed_cache, 0700, true) && !is_dir($wacko_test_feed_cache))
	{
		throw new RuntimeException('Unable to create the test feed cache directory: ' . $wacko_test_feed_cache);
	}

	define('CACHE_FEED_DIR', $wacko_test_feed_cache);

	register_shutdown_function(static function () use ($wacko_test_feed_cache): void {
		foreach (glob($wacko_test_feed_cache . '/*') ?: [] as $file)
		{
			if (is_file($file))
			{
				@unlink($file);
			}
		}

		@rmdir($wacko_test_feed_cache);
	});
}

// The cache of the library of the bad behaviour lives in a directory of its
// own: the library writes its counters and its profiles into it.
if (!defined('CACHE_DIR'))
{
	define('CACHE_DIR', wacko_test_directory('badbehaviour'));
}

// The error mode of the drivers of the database.
if (!defined('DB_ERROR_MODE'))
{
	define('DB_ERROR_MODE', 0);
}

// The directory of the feeds of the wiki. The production value is relative
// to the src directory, the tests use a disposable directory: a test must
// not write into the wiki of the developer.
if (!defined('XML_DIR'))
{
	$wacko_test_xml = wacko_test_root('xml');

	if (!is_dir($wacko_test_xml) && !mkdir($wacko_test_xml, 0700, true) && !is_dir($wacko_test_xml))
	{
		throw new RuntimeException('Unable to create the test feed directory: ' . $wacko_test_xml);
	}

	define('XML_DIR', $wacko_test_xml);

	register_shutdown_function(static function () use ($wacko_test_xml): void {
		foreach (glob($wacko_test_xml . '/*') ?: [] as $file)
		{
			if (is_file($file))
			{
				@unlink($file);
			}
		}

		@rmdir($wacko_test_xml);
	});
}

// The SQL modes of the servers of MySQL.
if (!defined('SQL_MODE_STRICT'))
{
	define('SQL_MODE_STRICT', [
		'mariadb'	=> 'TRADITIONAL,NO_ENGINE_SUBSTITUTION,ONLY_FULL_GROUP_BY',
		'mysql'		=> 'TRADITIONAL,NO_ENGINE_SUBSTITUTION,ONLY_FULL_GROUP_BY',
	]);
}

if (!defined('SQL_MODE_LAX'))
{
	define('SQL_MODE_LAX', [
		'mariadb'	=> 'NO_ENGINE_SUBSTITUTION,NO_AUTO_CREATE_USER',
		'mysql'		=> 'NO_ENGINE_SUBSTITUTION',
	]);
}

// The English message set reports the supported PHP versions.
if (!defined('PHP_MIN_VERSION'))
{
	define('PHP_MIN_VERSION', '8.4');
}

if (!defined('PHP_MAX_VERSION'))
{
	define('PHP_MAX_VERSION', '8.6');
}

if (!defined('LOAD_NOCACHE'))
{
	define('LOAD_NOCACHE', false);
}

if (!defined('LOAD_CACHE'))
{
	define('LOAD_CACHE', true);
}

if (!defined('LOAD_ALL'))
{
	define('LOAD_ALL', false);
}

if (!defined('LOAD_META'))
{
	define('LOAD_META', true);
}

// The kinds of the entries of the table of contents.
if (!defined('IS_HEADING'))
{
	define('IS_HEADING', 66666);
}

if (!defined('IS_PARAGRAPH'))
{
	define('IS_PARAGRAPH', 77777);
}

if (!defined('IS_INCLUDE'))
{
	define('IS_INCLUDE', 99999);
}

// The actions that the difference of two versions of a page may show.
if (!defined('ACTION4DIFF'))
{
	define('ACTION4DIFF', 'anchor, toc');
}

// The kinds of the links that the wiki tracks.
if (!defined('LINK_PAGE'))
{
	define('LINK_PAGE', 0);
}

if (!defined('LINK_FILE'))
{
	define('LINK_FILE', 1);
}

if (!defined('LINK_EXTERNAL'))
{
	define('LINK_EXTERNAL', 2);
}

// The kinds of the objects that the wiki stores.
if (!defined('OBJECT_PAGE'))
{
	define('OBJECT_PAGE', 1);
}

if (!defined('OBJECT_FILE'))
{
	define('OBJECT_FILE', 2);
}

if (!defined('OBJECT_REVISION'))
{
	define('OBJECT_REVISION', 3);
}

// The marker of the answer of a handler that must not be wrapped into the
// div of the page.
if (!defined('ADD_NO_DIV'))
{
	define('ADD_NO_DIV', '*');
}

// The pattern of glob() that holds the hidden files too.
if (!defined('GLOB_ALL'))
{
	define('GLOB_ALL', '{,.}*');
}

// The pictures that the wiki answers with when a file is not there or when
// the visitor may not have it. The production values are relative to the src
// directory, the tests use absolute paths.
if (!defined('HTTP_403'))
{
	define('HTTP_403', dirname(__DIR__) . '/src/image/upload403.svg');
}

if (!defined('HTTP_404'))
{
	define('HTTP_404', dirname(__DIR__) . '/src/image/upload404.svg');
}

// The size of the biggest comment of the intercom of the wiki.
if (!defined('INTERCOM_MAX_SIZE'))
{
	define('INTERCOM_MAX_SIZE', 262144);
}

// The buttons of the toolbar of the editor of the wiki.
if (!defined('TB_DEFAULT'))
{
	define('TB_DEFAULT', [
		'h2', 'h3', 'h4', 'h5', 'h6', 'separator',
		'bold', 'italic', 'underline', 'strike', 'small', 'code', 'separator',
		'ul', 'ol', 'separator',
		'center', 'right', 'justify', 'separator',
		'outdent', 'indent', 'separator',
		'quote', 'source', 'action', 'textred', 'highlight', 'separator',
		'hr', 'signature', 'createlink', 'footnote', 'createtable',
		'upload-media', 'separator',
		'wacko2md', 'md2wacko', 'separator',
		'dark-toggle', 'syntax', 'livepreview', 'zenmode', 'fullscreen', 'separator',
		'shrink', 'enlarge', 'separator',
		'undo', 'redo', 'separator', 'search', 'about',
		'dropdown'
	]);
}

// The mode of the recovery of the wiki after a crash.
if (!defined('RECOVERY_MODE'))
{
	define('RECOVERY_MODE', 0);
}

// The rewrite of the urls of the wiki.
if (!defined('AUTO_REWRITE'))
{
	define('AUTO_REWRITE', 1);
}

// The version of the wiki and the environment it runs in.
if (!defined('WACKO_VERSION'))
{
	define('WACKO_VERSION', '6.3.2');
}

if (!defined('WACKO_ENV'))
{
	define('WACKO_ENV', 4);
}

// The versions of the databases that the wiki supports.
if (!defined('DB_MIN_VERSION'))
{
	define('DB_MIN_VERSION', ['mariadb' => '10.6', 'mysql' => '8.0', 'sqlite' => '3.33']);
}

// The mode of the reporting of the errors of PHP.
if (!defined('PHP_ERROR_REPORTING'))
{
	define('PHP_ERROR_REPORTING', 0);
}

// The backup of the database of the wiki.
if (!defined('BACKUP_COMPRESSION_RATE'))
{
	define('BACKUP_COMPRESSION_RATE', 9);
}

if (!defined('BACKUP_MEMORY_STEP'))
{
	define('BACKUP_MEMORY_STEP', 1048576);
}

if (!defined('BACKUP_FILE_LOG'))
{
	define('BACKUP_FILE_LOG', 'backup.log');
}

if (!defined('BACKUP_FILE_STRUCTURE'))
{
	define('BACKUP_FILE_STRUCTURE', 'structure.sql');
}

if (!defined('BACKUP_FILE_DUMP_SUFFIX'))
{
	define('BACKUP_FILE_DUMP_SUFFIX', '.dat.gz');
}

if (!defined('BACKUP_FILE_GZIP_SUFFIX'))
{
	define('BACKUP_FILE_GZIP_SUFFIX', '.gz');
}

// The live deployment may load the optional memory tracer. Keep standalone
// tests independent of that instrumentation.
if (!function_exists('mem_trace'))
{
	function mem_trace(string $label, string $stage = ''): void
	{
	}
}

require_once dirname(__DIR__) . '/src/vendor/autoload.php';

// Class autoloader of the WackoWiki classes, driven by
// src/config/autoload.conf. The paths of that file are relative to the src
// directory, the tests resolve them against the repository.
spl_autoload_register(static function (string $name): void {
	static $map;

	if ($map === null)
	{
		$map = [];

		foreach (file(dirname(__DIR__) . '/src/config/autoload.conf') ?: [] as $line)
		{
			$line = trim($line);

			if ($line === '' || !ctype_alpha($line[0]))
			{
				continue;
			}

			$parts = preg_split('/\s+/', $line);
			$file = array_shift($parts);

			foreach ($parts as $class)
			{
				$map[$class] = dirname(__DIR__) . '/src/' . $file;
			}
		}
	}

	if (isset($map[$name]))
	{
		require_once $map[$name];
	}
});

require_once dirname(__DIR__) . '/src/class/ut.php';
require_once dirname(__DIR__) . '/src/lib/mb_extends/mb_extends.php';
require_once dirname(__DIR__) . '/src/class/wacko.php';
