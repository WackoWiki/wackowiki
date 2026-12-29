<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the message catalogue of the installer.
 *
 * The installer has a message set of its own: a file with the messages
 * of the installation for every language of the wiki and a file with the
 * messages of the pages that every new wiki starts with. The rules of the
 * message catalogue of the wiki apply to them as well.
 */
final class InstallerMessagesTest extends UnitTestCase
{
	/**
	 * The English message set of the installer.
	 *
	 * @var array<string, mixed>
	 */
	private array $english = [];

	protected function setUp(): void
	{
		parent::setUp();

		$this->english = MessageScanner::installer_messages();
	}

	/*
	 * The keys of the installer
	 */

	public function test_every_message_key_of_installer_exists(): void
	{
		$missing = [];

		foreach (MessageScanner::installer_keys() as $key => $files)
		{
			if (!array_key_exists($key, $this->english))
			{
				$missing[$key] = array_keys($files);
			}
		}

		self::assertSame([], $missing, 'These message keys are not part of the message set of the installer.');
	}

	public function test_installer_asks_for_messages(): void
	{
		// The scanner has to see the calls of the installer, otherwise the
		// test above would pass without checking anything.
		self::assertGreaterThan(100, count(MessageScanner::installer_keys()));
	}

	public function test_keys_that_are_built_at_runtime_are_few(): void
	{
		self::assertLessThan(20, count(MessageScanner::installer_dynamic_keys()));
	}

	/*
	 * The placeholders of the messages
	 */

	public function test_placeholders_of_a_message_are_contiguous(): void
	{
		$broken = [];

		foreach ($this->english as $key => $message)
		{
			$placeholders = MessageScanner::placeholders($message);

			if ($placeholders === [])
			{
				continue;
			}

			if ($placeholders !== range(1, max($placeholders)))
			{
				$broken[$key] = $placeholders;
			}
		}

		self::assertSame([], $broken, 'These messages skip a placeholder.');
	}

	public function test_placeholders_of_a_message_are_filled_by_call_site(): void
	{
		$broken = [];

		foreach (MessageScanner::installer_argument_counts() as $key => $counts)
		{
			$highest = MessageScanner::highest_placeholder($this->english[$key] ?? null);

			if ($highest === 0)
			{
				continue;
			}

			foreach (array_keys($counts) as $count)
			{
				// The first argument of perc_replace() is the message
				// itself, the placeholders start at the second argument.
				if ($highest > $count - 1)
				{
					$broken[$key][] = $count;
				}
			}
		}

		self::assertSame([], $broken, 'These messages ask for more placeholders than the call site fills.');
	}

	public function test_a_message_without_a_placeholder_is_not_filled(): void
	{
		$broken = [];

		foreach (MessageScanner::installer_argument_counts() as $key => $counts)
		{
			if (MessageScanner::highest_placeholder($this->english[$key] ?? null) !== 0)
			{
				continue;
			}

			foreach (array_keys($counts) as $count)
			{
				if ($count > 1)
				{
					$broken[$key][] = $count;
				}
			}
		}

		self::assertSame([], $broken, 'These messages are filled with arguments but have no placeholder.');
	}

	public function test_call_sites_of_messages_are_found(): void
	{
		self::assertGreaterThan(20, count(MessageScanner::installer_argument_counts()));
	}

	/*
	 * The message files of the installer
	 */

	public function test_every_language_file_has_same_keys_as_english_file(): void
	{
		$reference = MessageScanner::load_message_set(
			MessageScanner::SOURCE_DIR . '/setup/lang/installer.en.php', 'lang');

		$broken = [];

		foreach (MessageScanner::installer_message_files() as $name => $path)
		{
			// The file with the messages that are the same in every
			// language holds the names of the languages, nothing else.
			if ($name === 'installer.en.php' || $name === 'installer.all.php')
			{
				continue;
			}

			$messages = MessageScanner::load_message_set($path, 'lang');

			$missing = array_diff(array_keys($reference), array_keys($messages));
			$unknown = array_diff(array_keys($messages), array_keys($reference));

			if ($missing !== [] || $unknown !== [])
			{
				$broken[$name] = [
					'missing'  => array_values($missing),
					'unknown'  => array_values($unknown),
				];
			}
		}

		self::assertSame([], $broken, 'These message files do not have the keys of the English file.');
	}

	public function test_every_language_file_is_read(): void
	{
		// The test above is only worth something when it reads every file.
		// The files are counted on the disk, not with the pattern of the
		// scanner: a scanner that misses a file breaks the test.
		self::assertSame(
			$this->files_of_installer('installer.'),
			$this->names_of(MessageScanner::installer_message_files())
		);
	}

	public function test_shared_messages_are_same_in_every_language(): void
	{
		$reference = MessageScanner::load_message_set(
			MessageScanner::SOURCE_DIR . '/setup/lang/installer.all.php', 'lang_all');

		self::assertArrayHasKey('LanguageArray', $reference);
		// The number of the languages is the number of the language files of
		// the wiki: the test does not pin it, a new language does not break
		// the suite.
		self::assertCount($this->languages_of_wiki(), $reference['LanguageArray']);
		self::assertArrayHasKey('en', $reference['LanguageArray']);
		self::assertArrayHasKey('de', $reference['LanguageArray']);
	}

	/**
	 * The number of the languages of the wiki.
	 *
	 * @return int The number of the language files without the file of the
	 *				messages that are the same in every language.
	 */
	private function languages_of_wiki(): int
	{
		$files = glob(MessageScanner::SOURCE_DIR . '/lang/wacko.*.php') ?: [];

		$languages = array_filter(
			$files,
			static fn (string $file): bool => basename($file) !== 'wacko.all.php'
		);

		return count($languages);
	}

	/*
	 * The messages of the seeded pages
	 */

	public function test_every_insert_file_has_same_keys_as_english_file(): void
	{
		$reference = MessageScanner::load_message_set(
			MessageScanner::SOURCE_DIR . '/setup/lang/inserts.en.php', 'insert');

		$broken = [];

		foreach (MessageScanner::insert_message_files() as $name => $path)
		{
			if ($name === 'inserts.en.php')
			{
				continue;
			}

			$messages = MessageScanner::load_message_set($path, 'insert');

			$missing = array_diff(array_keys($reference), array_keys($messages));
			$unknown = array_diff(array_keys($messages), array_keys($reference));

			if ($missing !== [] || $unknown !== [])
			{
				$broken[$name] = [
					'missing'  => array_values($missing),
					'unknown'  => array_values($unknown),
				];
			}
		}

		self::assertSame([], $broken, 'These message files do not have the keys of the English file.');
	}

	public function test_every_insert_file_is_read(): void
	{
		// The test above is only worth something when it reads every file.
		self::assertSame(
			$this->files_of_installer('inserts.'),
			$this->names_of(MessageScanner::insert_message_files())
		);
	}

	/**
	 * The names of the message files that the installer has.
	 *
	 * @param string $prefix The prefix of the name of the files.
	 *
	 * @return array<int, string>
	 */
	private function files_of_installer(string $prefix): array
	{
		$files = [];

		foreach (new DirectoryIterator(MessageScanner::SOURCE_DIR . '/setup/lang') as $entry) {
			if ($entry->isFile()
				&& $entry->getExtension() === 'php'
				&& str_starts_with($entry->getFilename(), $prefix))
			{
				$files[] = $entry->getFilename();
			}
		}

		sort($files);

		return $files;
	}

	/**
	 * The names of the message files that the scanner has read.
	 *
	 * @param array<string, string> $files The files of the scanner.
	 *
	 * @return array<int, string>
	 */
	private function names_of(array $files): array
	{
		$names = array_keys($files);

		sort($names);

		return $names;
	}

	public function test_pages_of_installation_are_named(): void
	{
		$messages = MessageScanner::load_message_set(
			MessageScanner::SOURCE_DIR . '/setup/lang/inserts.en.php', 'insert');

		// The names of the pages of the installer have to be there, the
		// wiki creates them when the installation is finished.
		foreach ([
			'home_page_body',
			'root_page',
			'tools_page',
			'category_page',
			'groups_page',
			'users_page',
			'registration_page',
			'password_page',
			'search_page',
			'login_page',
			'account_page',
			'whatsnew_page',
			'changes_page',
			'comments_page',
			'index_page',
			'random_page',
		] as $key)
		{
			self::assertArrayHasKey($key, $messages);
			self::assertNotSame('', trim((string) $messages[$key]));
		}
	}
}
