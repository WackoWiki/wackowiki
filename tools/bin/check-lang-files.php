<?php

declare(strict_types=1);

/*
 * The checker of the message sets of the wiki.
 *
 * The script reads every message set of the wiki, reports the files that do
 * not parse and the keys that are written twice, and ends with the exit code
 * 1 when it found something.
 *
 * Usage:
 *
 * 	php tools/bin/check-lang-files.php [directory of the sources]
 */

use WackoWiki\Tools\LanguageFileChecker;

require_once dirname(__DIR__, 2) . '/src/vendor/autoload.php';

$source_dir = $argv[1] ?? dirname(__DIR__, 2) . '/src';

if (!is_dir($source_dir))
{
	fwrite(STDERR, 'The directory of the sources does not exist: ' . $source_dir . "\n");

	exit(2);
}

$files = LanguageFileChecker::message_set_files($source_dir);
$problems = LanguageFileChecker::check_message_sets($source_dir);

foreach ($problems as $problem)
{
	$file = $problem['file'];

	if (str_starts_with($file, $source_dir))
	{
		$file = substr($file, strlen($source_dir));
	}

	fwrite(STDOUT, $file . ':' . $problem['line'] . ': ' . $problem['message'] . "\n");
}

if ($problems !== [])
{
	fwrite(STDOUT, count($problems) . ' problem(s) in the message sets of the wiki.' . "\n");

	exit(1);
}

fwrite(STDOUT, count($files) . ' message set files of the wiki are valid.' . "\n");

exit(0);
