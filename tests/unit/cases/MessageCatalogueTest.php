<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the message catalogue of the wiki.
 *
 * The wiki looks its messages up with the method _t() of the engine. A key
 * that the English message set does not know leaves an empty label in the
 * interface, and a placeholder that the call site does not fill leaves the
 * raw "%2" in the text. The tests below find both.
 */
final class MessageCatalogueTest extends UnitTestCase
{
	/**
	 * The English message set.
	 *
	 * @var array<string, mixed>
	 */
	private array $english = [];

	protected function setUp(): void
	{
		parent::setUp();

		$this->english = MessageScanner::english_messages();
	}

	/*
	 * The keys of the code
	 */

	public function test_every_message_key_of_code_exists(): void
	{
		$missing = [];

		foreach (MessageScanner::used_keys() as $key => $files)
		{
			if (!array_key_exists($key, $this->english))
			{
				$missing[$key] = array_keys($files);
			}
		}

		self::assertSame([], $missing, 'These message keys are not part of the English message set.');
	}

	public function test_code_asks_for_messages(): void
	{
		// The scanner has to see the calls of the code, otherwise the test
		// above would pass without checking anything.
		self::assertGreaterThan(1000, count(MessageScanner::used_keys()));
	}

	public function test_keys_that_are_built_at_runtime_are_few(): void
	{
		// A key that is built at runtime cannot be checked against the
		// English message set. A lot of them would mean that the scanner
		// has become blind.
		self::assertLessThan(100, count(MessageScanner::dynamic_keys()));
	}

	/*
	 * The placeholders of the messages
	 */

	public function test_placeholders_of_a_message_are_contiguous(): void
	{
		// A message that skips a placeholder would show the raw "%2" in
		// the interface as soon as the call site fills only one value.
		// Three messages do it on purpose, they are on the allowlist.
		$known = [
			// The first value is a dummy user name that the call site
			// fills with a zero, the message uses the second one only.
			'NameTooShort',
			'NameTooLong',
			// The same, the first value is the name of the user.
			'LogFileUploadedGlobal',
		];

		$broken = [];

		foreach ($this->english as $key => $message)
		{
			$placeholders = MessageScanner::placeholders($message);

			if ($placeholders === [] || in_array($key, $known, true))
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

		foreach (MessageScanner::argument_counts() as $key => $counts)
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
		// A message without a placeholder must not be given to perc_replace()
		// with arguments, the arguments would be lost.
		$broken = [];

		foreach (MessageScanner::argument_counts() as $key => $counts)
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
		// The tests above are only worth something when the scanner finds
		// the calls of perc_replace().
		self::assertGreaterThan(200, count(MessageScanner::argument_counts()));
	}

	/*
	 * The message files
	 */

	/**
	 * Every language file has to hold the same keys as the English file of
	 * its message set.
	 */
	public function test_every_language_file_has_same_keys_as_english_file(): void
	{
		$reference = [
			'wacko.en.php' => MessageScanner::load_message_set(
				MessageScanner::SOURCE_DIR . '/lang/wacko.en.php', 'wacko_translation'),
			'ap.en.php' => MessageScanner::load_message_set(
				MessageScanner::SOURCE_DIR . '/admin/lang/ap.en.php', 'ap_translation'),
		];

		$broken = [];

		foreach (MessageScanner::message_files() as $name => $path)
		{
			if ($name === 'wacko.en.php' || $name === 'wacko.all.php')
			{
				continue;
			}

			$variable = str_starts_with($name, 'wacko.') ? 'wacko_translation' : 'ap_translation';

			$messages = MessageScanner::load_message_set($path, $variable);

			$english = $reference[str_starts_with($name, 'wacko.') ? 'wacko.en.php' : 'ap.en.php'];

			$missing = array_diff(array_keys($english), array_keys($messages));
			$unknown = array_diff(array_keys($messages), array_keys($english));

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
		$read = array_keys(MessageScanner::message_files());

		sort($read);

		self::assertSame(
			$this->language_files_on_disk(),
			$read
		);
	}

	/**
	 * The names of the message files that the wiki has.
	 *
	 * @return array<int, string>
	 */
	private function language_files_on_disk(): array
	{
		$files = [];

		foreach (['/lang', '/admin/lang'] as $directory)
		{
			$path = MessageScanner::SOURCE_DIR . $directory;

			foreach (new DirectoryIterator($path) as $entry)
			{
				if ($entry->isFile() && $entry->getExtension() === 'php')
				{
					$files[] = $entry->getFilename();
				}
			}
		}

		sort($files);

		return $files;
	}

	/**
	 * The languages that the wiki offers.
	 *
	 * @return array<int, string>
	 */
	private function languages_of_catalogue(): array
	{
		$english = MessageScanner::load_message_set(
			MessageScanner::SOURCE_DIR . '/lang/wacko.en.php', 'wacko_translation');

		$names = $english['LanguageArray'] ?? [];

		if (!is_array($names))
		{
			return [];
		}

		$languages = [];

		foreach (array_keys($names) as $language)
		{
			$languages[] = (string) $language;
		}

		return $languages;
	}

	/**
	 * The names of the languages of the English message set.
	 *
	 * @return array<int, string>
	 */
	private function names_of_languages(): array
	{
		$english = MessageScanner::load_message_set(
			MessageScanner::SOURCE_DIR . '/lang/wacko.en.php', 'wacko_translation');

		$names = $english['LanguageArray'] ?? [];

		if (!is_array($names))
		{
			return [];
		}

		return array_map('strval', array_keys($names));
	}

	/**
	 * Every language of the wiki has to know the name of every language of
	 * the wiki: the array of the names of the languages is the list that the
	 * visitor chooses the language from.
	 */
	public function test_every_language_has_names_of_every_language(): void
	{
		$reference = $this->names_of_languages();
		$broken = [];

		foreach (MessageScanner::message_files() as $name => $path)
		{
			if (!str_starts_with($name, 'wacko.') || $name === 'wacko.all.php')
			{
				continue;
			}

			$messages = MessageScanner::load_message_set($path, 'wacko_translation');
			$names = $messages['LanguageArray'] ?? [];
			$keys = is_array($names) ? array_map('strval', array_keys($names)) : [];
			$missing = array_diff($reference, $keys);

			if ($missing !== [])
			{
				$broken[$name] = array_values($missing);
			}
		}

		self::assertSame([], $broken, 'These language files do not know every language of the wiki.');
	}

	/**
	 * The scheme of a language holds the English name of the language and the
	 * name of the language in the language itself.
	 *
	 * The English name is the name that everybody can read: the fonts of
	 * English are everywhere and a visitor reads it in every language. The
	 * endonym is the name that the visitor of the language recognizes.
	 */
	public function test_scheme_of_every_language_holds_english_name_and_endonym(): void
	{
		$english = $this->english_names_of_languages();
		$endonyms = $this->endonyms_of_languages();
		$broken = [];

		foreach (MessageScanner::message_files() as $name => $path)
		{
			if (!str_starts_with($name, 'wacko.') || $name === 'wacko.all.php')
			{
				continue;
			}

			$messages = MessageScanner::load_message_set($path, 'wacko_translation');
			$scheme = $messages['lang_scheme'] ?? [];

			if (!is_array($scheme))
			{
				$broken[$name]['lang_scheme'] = $scheme;

				continue;
			}

			$code = (string) ($scheme['code'] ?? '');

			if (($scheme['name'] ?? null) !== ($english[$code] ?? null))
			{
				$broken[$name]['name'] = $scheme['name'] ?? null;
			}

			if (($scheme['endonym'] ?? null) !== ($endonyms[$code] ?? null))
			{
				$broken[$name]['endonym'] = $scheme['endonym'] ?? null;
			}
		}

		self::assertSame([], $broken, 'The scheme of a language does not hold the English name and the endonym of the language.');
	}

	/**
	 * The English names of the languages of the wiki.
	 *
	 * @return array<string, string>
	 */
	private function english_names_of_languages(): array
	{
		$english = MessageScanner::load_message_set(
			MessageScanner::SOURCE_DIR . '/lang/wacko.en.php', 'wacko_translation');

		$names = $english['LanguageArray'] ?? [];

		return is_array($names) ? array_map('strval', $names) : [];
	}

	/**
	 * The endonyms of the languages of the wiki: the names of the languages in
	 * the language itself.
	 *
	 * @return array<string, string>
	 */
	private function endonyms_of_languages(): array
	{
		$installer = MessageScanner::load_message_set(
			MessageScanner::SOURCE_DIR . '/setup/lang/installer.all.php', 'lang_all');

		$names = $installer['LanguageArray'] ?? [];

		return is_array($names) ? array_map('strval', $names) : [];
	}

	/**
	 * Every language of the catalogue has to have every message set: the
	 * visitor of a language that has no message set reads the English text.
	 * A file of a message set that the catalogue does not know is a language
	 * that the visitor cannot choose.
	 */
	public function test_every_language_of_catalogue_has_every_message_set(): void
	{
		$languages = $this->languages_of_catalogue();
		$broken = [];

		foreach ($languages as $language)
		{
			$sets = [
				'/lang/wacko.' . $language . '.php',
				'/admin/lang/ap.' . $language . '.php',
				'/js/lang/wikiedit.' . $language . '.js',
				'/setup/lang/inserts.' . $language . '.php',
				'/setup/lang/installer.' . $language . '.php',
			];

			foreach ($sets as $set)
			{
				if (!is_file(MessageScanner::SOURCE_DIR . $set))
				{
					$broken['missing'][] = $set;
				}
			}
		}

		$known = array_flip($languages);
		$files = array_merge(
			array_keys(MessageScanner::message_files()),
			array_keys(MessageScanner::javascript_message_files()),
			array_keys(MessageScanner::insert_message_files()),
			array_keys(MessageScanner::installer_message_files()),
		);

		foreach ($files as $name)
		{
			$language = $this->language_of_a_file((string) $name);

			if ($language === '' || $language === 'all' || isset($known[$language]))
			{
				continue;
			}

			$broken['unknown'][] = $name;
		}

		self::assertSame([], $broken, 'These languages do not have every message set.');
	}

	/**
	 * The language of a file of a message set.
	 */
	private function language_of_a_file(string $name): string
	{
		$language = preg_replace('/^(wacko|ap|wikiedit|inserts|installer)\./', '', $name);

		if ($language === null)
		{
			return '';
		}

		$language = preg_replace('/\.(php|js)$/', '', $language);

		return $language ?? '';
	}

	public function test_messages_of_english_file_are_complete(): void
	{
		// The English message set is the fallback of every language, so a
		// message of the set has to have a text. A few messages are empty
		// on purpose: their text is filled at runtime by a theme or they
		// are only a placeholder.
		$known = [
			'FileLink',
			'PageOwnershipInfo',
			'FeedXMLTip',
			'Icon.Equal',
			'BasicSettingsInfo',
			'MessageSubjectInfo',
			'SystemMessageInfo',
			'BackupDeleteInfo',
		];

		$empty = [];

		foreach ($this->english as $key => $message)
		{
			if (is_string($message) && trim($message) === '' && !in_array($key, $known, true))
			{
				$empty[] = $key;
			}
		}

		self::assertSame([], $empty, 'These messages of the English set are empty.');
	}

	public function test_empty_messages_are_empty_in_every_language(): void
	{
		// A message that is empty on purpose has to be empty in every
		// language, otherwise the interface depends on the language.
		$known = [
			'FileLink',
			'PageOwnershipInfo',
			'FeedXMLTip',
			'Icon.Equal',
			'BasicSettingsInfo',
			'MessageSubjectInfo',
			'SystemMessageInfo',
			'BackupDeleteInfo',
		];

		$broken = [];

		foreach (MessageScanner::message_files() as $name => $path)
		{
			if ($name === 'wacko.en.php' || $name === 'wacko.all.php')
			{
				continue;
			}

			$variable = str_starts_with($name, 'wacko.') ? 'wacko_translation' : 'ap_translation';

			$messages = MessageScanner::load_message_set($path, $variable);

			foreach ($known as $key)
			{
				if (!array_key_exists($key, $messages))
				{
					continue;
				}

				if (is_string($messages[$key]) && trim($messages[$key]) !== '')
				{
					$broken[$name][$key] = $messages[$key];
				}
			}
		}

		self::assertSame([], $broken, 'These messages are empty in English but not in the language.');
	}

	/*
	 * The messages of the panels of the sticky rail
	 */

	/**
	 * The messages of the panels of the sticky rail in the message set of the
	 * wiki.
	 */
	private const PANEL_MESSAGES = [
		'UserSettingsNavigation',
		'StickyRails',
		'StickyRailsEnable',
		'StickyRailMode',
		'StickyRailModeAuto',
		'StickyRailModeOutside',
		'StickyRailModeInside',
		'StickyToc',
		'StickyTocEnable',
		'StickyTocComments',
		'StickyTocNeighbours',
		'StickyTocNeighboursTip',
		'StickyTree',
		'StickyTreeEnable',
		'StickyTreeParent',
		'StickyTreeSiblings',
		'StickyTreeChildren',
		'StickyTreeAncestors',
	];

	/**
	 * The messages of the panels of the sticky rail in the message set of the
	 * administration panel.
	 */
	private const PANEL_MESSAGES_ADMIN = [
		'ColorScheme',
		'ColorSchemeInfo',
		'ColorSchemeAuto',
		'ColorSchemeLight',
		'ColorSchemeDark',
		'StickyRails',
		'StickyRailsInfo',
		'StickyRailMode',
		'StickyRailModeInfo',
		'StickyRailModeAuto',
		'StickyRailModeOutside',
		'StickyRailModeInside',
		'StickyRailWidth',
		'StickyRailWidthInfo',
		'StickyToc',
		'StickyTocInfo',
		'StickyTocEnable',
		'StickyTocComments',
		'StickyTocNeighbours',
		'StickyTocNeighboursTip',
		'StickyTocMin',
		'StickyTree',
		'StickyTreeInfo',
		'StickyTreeEnable',
		'StickyTreeParent',
		'StickyTreeSiblings',
		'StickyTreeChildren',
		'StickyTreeAncestors',
		'StickyTreeDepth',
	];

	public function test_messages_of_panels_are_translated_in_every_language(): void
	{
		// The messages of the panels were added with the English text in
		// every language: the visitor of the other languages read English.
		//
		// A few words are the same in every language: they are on the
		// allowlist.
		$known = [
			'UserSettingsNavigation' => ['da', 'de', 'fr'],
		];

		$broken = $this->untranslated_messages(self::PANEL_MESSAGES, self::PANEL_MESSAGES_ADMIN, $known);

		self::assertSame([], $broken, 'These messages of the panels are not translated.');
	}

	/*
	 * The messages of the length of the name of a page
	 */

	/**
	 * The messages of the length of the name of a page in the message set of
	 * the wiki.
	 */
	private const PAGE_TAG_MESSAGES = [
		'PageTagTooLong',
		'PageTagUrlTooLong',
		'PageTagTooLongError',
	];

	public function test_messages_of_length_of_a_name_are_translated_in_every_language(): void
	{
		// The messages of the length of the name of a page were added with
		// the English text in every language: the visitor of the other
		// languages read English.
		$broken = $this->untranslated_messages(self::PAGE_TAG_MESSAGES, []);

		self::assertSame([], $broken, 'These messages of the length of a name are not translated.');
	}

	/**
	 * The messages that hold the English text in a language of the wiki.
	 *
	 * @param list<string>				$wiki_keys	The keys of the message set of the wiki.
	 * @param list<string>				$admin_keys	The keys of the message set of the administration panel.
	 * @param array<string, list<string>>	$known		The languages that use the English text on purpose.
	 *
	 * @return array<string, array<string, string>>	The file of the language, the key of the message, the English text.
	 */
	private function untranslated_messages(array $wiki_keys, array $admin_keys, array $known = []): array
	{
		$broken = [];

		foreach (MessageScanner::message_files() as $name => $path)
		{
			if ($name === 'wacko.en.php' || $name === 'wacko.all.php' || $name === 'ap.en.php')
			{
				continue;
			}

			$is_wiki = str_starts_with($name, 'wacko.');

			$variable = $is_wiki ? 'wacko_translation' : 'ap_translation';
			$english_file = $is_wiki
				? MessageScanner::SOURCE_DIR . '/lang/wacko.en.php'
				: MessageScanner::SOURCE_DIR . '/admin/lang/ap.en.php';

			$messages = MessageScanner::load_message_set($path, $variable);
			$english = MessageScanner::load_message_set($english_file, $variable);
			$keys = $is_wiki ? $wiki_keys : $admin_keys;

			$language = str_replace(['wacko.', 'ap.', '.php'], '', $name);

			foreach ($keys as $key)
			{
				if (!array_key_exists($key, $messages) || !array_key_exists($key, $english))
				{
					continue;
				}

				if ($messages[$key] === $english[$key] && !in_array($language, $known[$key] ?? [], true))
				{
					$broken[$name][$key] = $messages[$key];
				}
			}
		}

		return $broken;
	}

	/*
	 * The translation of the message sets
	 */

	public function test_messages_are_translated_in_every_language(): void
	{
		// Every message of the wiki has to be translated in every language:
		// the visitor of a language reads the interface in that language.
		//
		// A few values are the same in every language by their nature (the
		// name of a format, the name of a protocol, the name of a product)
		// and a few keys hold the English text in a language on purpose (the
		// word of that language is the English word). They live in the file
		// of the fixtures.
		$exceptions = $this->translation_exceptions();
		$broken = [];

		foreach ($this->message_sets() as $setname => $set)
		{
			$english = $set['english'];
			$known = $exceptions['identical'][$setname] ?? [];

			foreach ($set['languages'] as $language => $file)
			{
				$messages = $set['read']($file);

				foreach ($english as $key => $value)
				{
					if (!is_string($value) || trim($value) === '' || !array_key_exists($key, $messages))
					{
						continue;
					}

					if ($messages[$key] !== $value || $this->is_technical($key, $value, $language, $exceptions))
					{
						continue;
					}

					if (in_array($language, $known[$key] ?? [], true))
					{
						continue;
					}

					$broken[$setname][$language][$key] = $value;
				}
			}
		}

		self::assertSame([], $broken, 'These messages are still English in a language.');
	}

	/**
	 * A message that holds the marks of a line break ("\n") shows them in
	 * the interface instead of the line break itself: the visitor reads a
	 * text with a backslash and an "n" in it.
	 */
	public function test_messages_do_not_hold_marks_of_a_line_break(): void
	{
		$broken = [];

		foreach ($this->message_sets() as $setname => $set)
		{
			foreach ($set['languages'] as $language => $file)
			{
				$messages = $set['read']($file);

				foreach ($messages as $key => $value)
				{
					if (!is_string($value) || (!str_contains($value, '\\n') && !str_contains($value, '\\t')))
					{
						continue;
					}

					$broken[$setname][$language][$key] = $value;
				}
			}
		}

		self::assertSame([], $broken, 'These messages hold the marks of a line break instead of the line break.');
	}

	public function test_symbols_of_units_are_same_in_every_language(): void
	{
		// The symbols of the units (the byte, the kilobyte, the pixel) are
		// the same in every language: a letter of the alphabet is not a word
		// that can be translated. The languages that use another convention
		// (the letters of the Cyrillic alphabet, the Finnish convention) are
		// on the allowlist.
		$exceptions = $this->translation_exceptions();
		$set = $this->message_sets()['wacko'];
		$symbols = $this->unit_symbols($set['english']);
		$broken = [];

		foreach ($set['languages'] as $language => $file)
		{
			$messages = MessageScanner::flatten_messages(
				MessageScanner::load_message_set($file, 'wacko_translation')
			);
			$known = $exceptions['symbols'][$language] ?? [];

			foreach ($symbols as $key => $value)
			{
				$parent = explode('.', $key)[0];

				if (in_array($parent, $known, true))
				{
					continue;
				}

				if (($messages[$key] ?? null) !== $value)
				{
					$broken[$language][$key] = $messages[$key] ?? null;
				}
			}
		}

		self::assertSame([], $broken, 'These symbols of the units are not the symbols of the English message set.');
	}

	/*
	 * The repairs of the translations
	 */

	public function test_repairs_of_translations_are_still_there(): void
	{
		// The messages that a language held in a wrong text (the text of
		// another machine, a token that another machine had mangled) hold the
		// text that the repair has put there. The file of the fixtures holds
		// the text of the repair and the text that was there before it: the
		// script of the verification of the fixes puts the old text back.
		$broken = [];
		$root = dirname(MessageScanner::SOURCE_DIR);

		foreach ($this->translation_corrections() as $file => $messages)
		{
			$set = $this->read_messages($root . '/' . $file);

			foreach ($messages as $key => $repair)
			{
				if (($set[$key] ?? null) !== $repair['value'])
				{
					$broken[$file][$key] = $set[$key] ?? null;
				}
			}
		}

		self::assertSame([], $broken, 'These translations are not the ones of the repair.');
	}

	/**
	 * The exceptions of the translation of the message sets.
	 *
	 * @return array<string, mixed>
	 */
	private function translation_exceptions(): array
	{
		$file = dirname(__DIR__) . '/fixtures/translation_exceptions.json';
		$exceptions = json_decode((string) file_get_contents($file), true);

		self::assertIsArray($exceptions, 'The file of the exceptions of the translation is not valid.');

		return $exceptions;
	}

	/**
	 * The repairs of the translations: the messages that a language held in
	 * a wrong text and that hold the text of the repair now.
	 *
	 * @return array<string, array<string, array<string, string>>>
	 */
	private function translation_corrections(): array
	{
		$file = dirname(__DIR__) . '/fixtures/translation_corrections.json';
		$corrections = json_decode((string) file_get_contents($file), true);

		self::assertIsArray($corrections, 'The file of the repairs of the translations is not valid.');

		return $corrections;
	}

	/**
	 * The messages of a file of a language.
	 *
	 * @return array<string, mixed>
	 */
	private function read_messages(string $file): array
	{
		if (str_ends_with($file, '.js'))
		{
			return MessageScanner::load_javascript_message_set($file);
		}

		if (str_contains($file, '/admin/lang/'))
		{
			$variable = 'ap_translation';
		}
		elseif (str_contains($file, '/setup/lang/inserts.'))
		{
			$variable = 'insert';
		}
		elseif (str_contains($file, '/setup/lang/installer.'))
		{
			$variable = 'lang';
		}
		else
		{
			$variable = 'wacko_translation';
		}

		return MessageScanner::flatten_messages(MessageScanner::load_message_set($file, $variable));
	}

	/**
	 * Whether a value is the same in every language by its nature.
	 *
	 * @param array<string, mixed>	$exceptions	The exceptions of the translation.
	 */
	private function is_technical(string $key, string $value, string $language, array $exceptions): bool
	{
		if (in_array($value, $exceptions['technical'], true))
		{
			return true;
		}

		foreach ($exceptions['same_keys'] as $prefix => $languages)
		{
			if (str_starts_with($key, $prefix) && ($languages === [] || in_array($language, $languages, true)))
			{
				return true;
			}
		}

		return in_array($key, $exceptions['same_values'], true);
	}

	/**
	 * The symbols of the units of the message set of the wiki.
	 *
	 * @param array<string, mixed>	$english	The messages of the English message set.
	 *
	 * @return array<string, string>	The key of the symbol, the symbol of the English message set.
	 */
	private function unit_symbols(array $english): array
	{
		$symbols = [];

		foreach ($english as $key => $value)
		{
			$is_symbol = str_starts_with($key, 'ByteDecimalShort.')
				|| str_starts_with($key, 'ByteBinaryShort.')
				|| str_starts_with($key, 'PixelDecimalShort.')
				|| (str_starts_with($key, 'PixelDecimalLong.') && $key !== 'PixelDecimalLong.0');

			if ($is_symbol)
			{
				$symbols[$key] = $value;
			}
		}

		return $symbols;
	}

	/**
	 * The message sets of the wiki with the languages of every set.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	private function message_sets(): array
	{
		$source = MessageScanner::SOURCE_DIR;

		$php_sets = [
			'wacko' => [$source . '/lang/wacko.en.php', 'wacko_translation', $source . '/lang/wacko.', 'wacko_translation'],
			'ap' => [$source . '/admin/lang/ap.en.php', 'ap_translation', $source . '/admin/lang/ap.', 'ap_translation'],
			'inserts' => [$source . '/setup/lang/inserts.en.php', 'insert', $source . '/setup/lang/inserts.', 'insert'],
			'installer' => [$source . '/setup/lang/installer.en.php', 'lang', $source . '/setup/lang/installer.', 'lang'],
		];

		$sets = [];

		foreach ($php_sets as $name => [$english_file, $english_variable, $prefix, $variable])
		{
			$sets[$name] = [
				'english' => MessageScanner::flatten_messages(
					MessageScanner::load_message_set($english_file, $english_variable)
				),
				'languages' => $this->language_files($prefix, '.php', [$name . '.en.php']),
				'read' => static fn (string $file): array => MessageScanner::flatten_messages(
					MessageScanner::load_message_set($file, $variable)
				),
			];
		}

		$sets['js'] = [
			'english' => MessageScanner::load_javascript_message_set($source . '/js/lang/wikiedit.en.js'),
			'languages' => $this->language_files($source . '/js/lang/wikiedit.', '.js', ['wikiedit.en.js']),
			'read' => static fn (string $file): array => MessageScanner::load_javascript_message_set($file),
		];

		return $sets;
	}

	/**
	 * The files of the languages of a message set.
	 *
	 * The English file holds the reference of the message set and the file of
	 * the resources holds the messages that are the same in every language:
	 * they are no language of the set.
	 *
	 * @return array<string, string>	The code of the language, the path of the file.
	 */
	private function language_files(string $prefix, string $suffix, array $skip): array
	{
		$files = [];
		$name = basename($prefix);

		foreach (glob($prefix . '*' . $suffix) ?: [] as $file)
		{
			$basename = basename($file);

			if (in_array($basename, $skip, true))
			{
				continue;
			}

			$language = substr($basename, strlen($name), -strlen($suffix));

			if ($language === 'en' || $language === 'all')
			{
				continue;
			}

			$files[$language] = $file;
		}

		return $files;
	}
}
