<?php

declare(strict_types=1);

// The shared bootstrap provides the constants, the Composer autoloader and
// the shared WackoWiki classes that both test suites rely on.
require_once dirname(__DIR__, 2) . '/bootstrap.php';

if (!defined('XML_DIR'))
{
	// Keep each test process isolated and remove its disposable directory at
	// shutdown. Never write to the wiki's XML feed directory.
	$test_tmp = wacko_test_root('regression');

	if (!is_dir($test_tmp) && !@mkdir($test_tmp, 0700, true) && !is_dir($test_tmp))
	{
		throw new RuntimeException('Unable to create the regression test directory: ' . $test_tmp);
	}

	define('XML_DIR', rtrim($test_tmp, '/') . '/xml');

	register_shutdown_function(static function () use ($test_tmp): void {
		regression_remove_directory(XML_DIR);

		regression_remove_directory($test_tmp);
		@rmdir($test_tmp);
	});
}

if (!is_dir(XML_DIR) && !@mkdir(XML_DIR, 0700, true) && !is_dir(XML_DIR))
{
	throw new RuntimeException('Unable to create the regression XML directory: ' . XML_DIR);
}

// Keep expected feed-generation failures out of the test runner's output.
ini_set('error_log', XML_DIR . '/errors.log');

function regression_remove_directory(string $directory): void
{
	if (!is_dir($directory))
	{
		return;
	}

	foreach (scandir($directory) ?: [] as $entry)
	{
		if ($entry === '.' || $entry === '..')
		{
			continue;
		}

		$path = $directory . '/' . $entry;

		if (is_dir($path) && !is_link($path))
		{
			regression_remove_directory($path);
		}
		else
		{
			@unlink($path);
		}
	}

	@rmdir($directory);
}

require_once dirname(__DIR__, 3) . '/src/class/feed.php';
require_once __DIR__ . '/RegressionTestCase.php';

final class regression_session
{
	public array $show_comments = [];
	public ?array $user_profile = null;
	public ?string $cf_cache_limiter = null;
	public bool $closed = false;

	public function write_close(): void
	{
		$this->closed = true;
	}
}

final class regression_template
{
	public array $entered = [];
	public array $values = [];
	public array $committed_repeated = [];

	public function enter(string $name): void
	{
		$this->entered[] = $name;
	}

	public function leave(): void
	{
	}

	public function commit_repeated(?string $path = null): bool
	{
		$this->committed_repeated[] = $path;

		return true;
	}

	public function __set(string $name, mixed $value): void
	{
		$this->values[$name] = $value;
	}
}
