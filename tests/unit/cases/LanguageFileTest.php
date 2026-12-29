<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

use WackoWiki\Tools\LanguageFileChecker;

/**
 * Unit tests for the checker of the message sets of the wiki.
 *
 * A message set is a PHP file that holds an array of messages. Two defects
 * of such a file are invisible until a message is looked up: a file that
 * does not parse and a key that is written twice. The checker of the tools
 * finds both, the tests below prove that it finds them and that the message
 * sets of the wiki are free of them.
 */
final class LanguageFileTest extends UnitTestCase
{
	/**
	 * The directory of the sources of the wiki.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	public function test_every_message_set_of_wiki_is_valid(): void
	{
		$problems = LanguageFileChecker::check_message_sets(self::SOURCE_DIR);

		self::assertSame([], $problems, 'These message sets of the wiki have defects.');
	}

	public function test_checker_reads_every_message_set(): void
	{
		// The test above is only worth something when the checker reads every
		// message set of the wiki. The files are counted on the disk, not
		// with the pattern of the checker.
		$read = LanguageFileChecker::message_set_files(self::SOURCE_DIR);

		self::assertSame($this->message_set_files_on_disk(), $read);
	}

	public function test_wiki_has_message_sets_in_every_directory(): void
	{
		// The message sets of the wiki, of the administration panel and of
		// the installer live in three directories. A checker that forgets one
		// of them would not see a part of the messages of the wiki.
		foreach (LanguageFileChecker::MESSAGE_SET_DIRECTORIES as $directory)
		{
			$files = LanguageFileChecker::message_set_files(self::SOURCE_DIR);
			$found = 0;

			foreach ($files as $file)
			{
				if (str_contains($file, $directory . '/'))
				{
					$found++;
				}
			}

			self::assertGreaterThan(0, $found, 'The directory ' . $directory . ' holds no message set.');
		}
	}

	public function test_checker_finds_a_duplicate_key(): void
	{
		$file = $this->message_set([
			'$wacko_translation = [',
			"	'alpha'		=> 'one',",
			"	'beta'		=> 'two',",
			"	'alpha'		=> 'three',",
			'];',
		]);

		$problems = LanguageFileChecker::check_file($file);

		self::assertCount(1, $problems);
		self::assertSame(6, $problems[0]['line']);
		self::assertStringContainsString('"alpha" is written twice', $problems[0]['message']);
		self::assertStringContainsString('first one is on line 4', $problems[0]['message']);
	}

	public function test_checker_finds_a_duplicate_key_in_a_nested_array(): void
	{
		$file = $this->message_set([
			'$wacko_translation = [',
			"	'alpha'		=> [",
			"		'beta'		=> 'one',",
			"		'gamma'	=> 'two',",
			"		'beta'		=> 'three',",
			'	],',
			'];',
		]);

		$problems = LanguageFileChecker::check_file($file);

		self::assertCount(1, $problems);
		self::assertSame(7, $problems[0]['line']);
		self::assertStringContainsString('"beta" is written twice', $problems[0]['message']);
	}

	public function test_checker_accepts_same_key_in_two_arrays(): void
	{
		// The same key in two arrays of the same file is not a duplicate: the
		// second array replaces the first one as a whole.
		$file = $this->message_set([
			'$wacko_translation = [',
			"	'alpha'		=> [",
			"		'beta'		=> 'one',",
			'	],',
			"	'gamma'		=> [",
			"		'beta'		=> 'two',",
			'	],',
			'];',
		]);

		$problems = LanguageFileChecker::check_file($file);

		self::assertSame([], $problems);
	}

	public function test_checker_accepts_a_key_that_is_built_at_runtime(): void
	{
		// A key that is built at runtime cannot be checked, the checker has
		// to leave it alone instead of reporting a false defect.
		$file = $this->message_set([
			'$wacko_translation = [',
			"	'alpha'		=> 'one',",
			"	\$name . 'beta'	=> 'two',",
			'];',
		]);

		$problems = LanguageFileChecker::check_file($file);

		self::assertSame([], $problems);
	}

	public function test_checker_finds_a_syntax_error(): void
	{
		$file = $this->message_set([
			'$wacko_translation = [',
			"	'alpha'		=> 'one',",
		]);

		$problems = LanguageFileChecker::check_file($file);

		self::assertNotSame([], $problems);
		self::assertStringContainsString('Syntax error', $problems[0]['message']);
	}

	public function test_checker_reports_a_missing_file(): void
	{
		$problems = LanguageFileChecker::check_file($this->temporary_directory('lang') . '/missing.php');

		self::assertCount(1, $problems);
		self::assertStringContainsString('cannot be read', $problems[0]['message']);
	}

	/**
	 * The message set files that the wiki has.
	 *
	 * @return array<int, string>
	 */
	private function message_set_files_on_disk(): array
	{
		$files = [];

		foreach (LanguageFileChecker::MESSAGE_SET_DIRECTORIES as $directory)
		{
			$path = self::SOURCE_DIR . $directory;

			foreach (new DirectoryIterator($path) as $entry)
			{
				if ($entry->isFile() && $entry->getExtension() === 'php')
				{
					$files[] = $entry->getPathname();
				}
			}
		}

		sort($files);

		return $files;
	}

	/**
	 * Write a message set into a disposable directory.
	 *
	 * @param array<int, string> $lines The lines of the file.
	 *
	 * @return string The path of the file.
	 */
	private function message_set(array $lines): string
	{
		$directory = $this->temporary_directory('lang');

		if (!is_dir($directory . '/lang') && !mkdir($directory . '/lang', 0700, true))
		{
			self::fail('Unable to create the language directory of the test.');
		}

		$path = $directory . '/lang/wacko.en.php';

		file_put_contents($path, "<?php\n\n" . implode("\n", $lines) . "\n");

		return $path;
	}
}
