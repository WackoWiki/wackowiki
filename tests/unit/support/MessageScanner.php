<?php

declare(strict_types=1);

use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\ParentConnectingVisitor;
use PhpParser\ParserFactory;
use PhpParser\PrettyPrinter\Standard;

/**
 * Scanner of the message catalogue of the wiki.
 *
 * The wiki looks its messages up with the method _t() of the engine. The key
 * of the message is a string, but it can be built at runtime, so that only
 * the calls with a literal key can be checked against the English message
 * set. The scanner collects the literal keys, the keys that can be resolved
 * from a ternary of literals and the calls that cannot be resolved.
 */
final class MessageScanner
{
	/**
	 * The directory of the wiki sources.
	 */
	public const SOURCE_DIR = __DIR__ . '/../../../src';

	/**
	 * The directories that hold the own sources and not the dependencies.
	 */
	private const SKIP = ['/vendor/'];

	/**
	 * The message keys that the code asks for.
	 *
	 * @var array<string, array<string, bool>> The key, the files that use it.
	 */
	private static array $used = [];

	/**
	 * The message keys that the installer asks for.
	 *
	 * @var array<string, array<string, bool>> The key, the files that use it.
	 */
	private static array $installer = [];

	/**
	 * The message keys that are built at runtime.
	 *
	 * @var array<string, array<string, bool>> The expression, the files that use it.
	 */
	private static array $dynamic = [];

	/**
	 * The message keys that the installer builds at runtime.
	 *
	 * @var array<string, array<string, bool>> The expression, the files that use it.
	 */
	private static array $installer_dynamic = [];

	/**
	 * The number of arguments of the perc_replace() call of a message.
	 *
	 * @var array<string, array<int, bool>> The key, the numbers of arguments.
	 */
	private static array $arguments = [];

	/**
	 * The number of arguments of the perc_replace() call of an installer message.
	 *
	 * @var array<string, array<int, bool>> The key, the numbers of arguments.
	 */
	private static array $installer_arguments = [];

	/**
	 * The message keys that the code asks for.
	 *
	 * @return array<string, array<string, bool>> The key, the files that use it.
	 */
	public static function used_keys(): array
	{
		self::scan();

		return self::$used;
	}

	/**
	 * The message keys that the installer asks for.
	 *
	 * The installer has a message set of its own, its keys do not belong to
	 * the message set of the wiki.
	 *
	 * @return array<string, array<string, bool>> The key, the files that use it.
	 */
	public static function installer_keys(): array
	{
		self::scan();

		return self::$installer;
	}

	/**
	 * The message keys that are built at runtime and cannot be checked.
	 *
	 * @return array<string, array<string, bool>> The expression, the files that use it.
	 */
	public static function dynamic_keys(): array
	{
		self::scan();

		return self::$dynamic;
	}

	/**
	 * The message keys that the installer builds at runtime.
	 *
	 * @return array<string, array<string, bool>> The expression, the files that use it.
	 */
	public static function installer_dynamic_keys(): array
	{
		self::scan();

		return self::$installer_dynamic;
	}

	/**
	 * The number of arguments of the perc_replace() call of a message.
	 *
	 * @return array<string, array<int, bool>> The key, the numbers of arguments.
	 */
	public static function argument_counts(): array
	{
		self::scan();

		return self::$arguments;
	}

	/**
	 * The number of arguments of the perc_replace() call of an installer message.
	 *
	 * @return array<string, array<int, bool>> The key, the numbers of arguments.
	 */
	public static function installer_argument_counts(): array
	{
		self::scan();

		return self::$installer_arguments;
	}

	/**
	 * The messages of the English message set.
	 *
	 * The set is the sum of the wiki messages, of the messages that are the
	 * same in every language and of the messages of the administration panel.
	 *
	 * @return array<string, mixed>
	 */
	public static function english_messages(): array
	{
		return self::load_message_set(self::SOURCE_DIR . '/lang/wacko.en.php', 'wacko_translation')
			+ self::load_message_set(self::SOURCE_DIR . '/lang/wacko.all.php', 'wacko_all_resource')
			+ self::load_message_set(self::SOURCE_DIR . '/admin/lang/ap.en.php', 'ap_translation');
	}

	/**
	 * The messages of the English message set of the installer.
	 *
	 * @return array<string, mixed>
	 */
	public static function installer_messages(): array
	{
		return self::load_message_set(self::SOURCE_DIR . '/setup/lang/installer.en.php', 'lang')
			+ self::load_message_set(self::SOURCE_DIR . '/setup/lang/installer.all.php', 'lang_all');
	}

	/**
	 * The message files of the wiki and of the administration panel.
	 *
	 * @return array<string, string> The name of the file, the path of the file.
	 */
	public static function message_files(): array
	{
		$files = [];

		foreach (glob(self::SOURCE_DIR . '/lang/wacko.*.php') ?: [] as $file)
		{
			$files[basename($file)] = $file;
		}

		foreach (glob(self::SOURCE_DIR . '/admin/lang/ap.*.php') ?: [] as $file)
		{
			$files[basename($file)] = $file;
		}

		return $files;
	}

	/**
	 * The message files of the installer.
	 *
	 * @return array<string, string> The name of the file, the path of the file.
	 */
	public static function installer_message_files(): array
	{
		$files = [];

		foreach (glob(self::SOURCE_DIR . '/setup/lang/installer.*.php') ?: [] as $file)
		{
			$files[basename($file)] = $file;
		}

		return $files;
	}

	/**
	 * The message files of the seeded pages.
	 *
	 * @return array<string, string> The name of the file, the path of the file.
	 */
	public static function insert_message_files(): array
	{
		$files = [];

		foreach (glob(self::SOURCE_DIR . '/setup/lang/inserts.*.php') ?: [] as $file)
		{
			$files[basename($file)] = $file;
		}

		return $files;
	}

	/**
	 * Read a message file.
	 *
	 * @return array<string, mixed>
	 */
	public static function load_message_set(string $file, string $variable): array
	{
		$messages = [];

		if (is_file($file))
		{
			include $file;
		}

		return ${$variable};
	}

	/**
	 * The message files of the browser.
	 *
	 * @return array<string, string> The name of the file, the path of the file.
	 */
	public static function javascript_message_files(): array
	{
		$files = [];

		foreach (glob(self::SOURCE_DIR . '/js/lang/wikiedit.*.js') ?: [] as $file)
		{
			$files[basename($file)] = $file;
		}

		return $files;
	}

	/**
	 * Read a message file of the browser.
	 *
	 * The message set of the browser is a list of the pairs of a key and a
	 * text: the file is read line by line, the text of a key is a literal of
	 * JavaScript.
	 *
	 * @return array<string, string>
	 */
	public static function load_javascript_message_set(string $file): array
	{
		$messages = [];
		$text = is_file($file) ? file_get_contents($file) : '';

		if ($text === false)
		{
			return $messages;
		}

		preg_match_all("/^\\s*([A-Za-z0-9_]+)\\s*:\\s*'((?:[^'\\\\]|\\\\.)*)'/m", $text, $matches, PREG_SET_ORDER);

		foreach ($matches as $match)
		{
			$messages[$match[1]] = self::unescape_javascript($match[2]);
		}

		return $messages;
	}

	/**
	 * The text of a literal of JavaScript without the marks of the escape.
	 */
	private static function unescape_javascript(string $text): string
	{
		return preg_replace_callback(
			'/\\\\(.)/s',
			static fn (array $match): string => match ($match[1]) {
				'n' => "\n",
				'r' => "\r",
				't' => "\t",
				default => $match[1],
			},
			$text
		) ?? $text;
	}

	/**
	 * The leaves of a message set: the nested arrays are flattened and the
	 * keys of the leaves are joined with a dot.
	 *
	 * @param array<string, mixed>	$messages	The messages of a message set.
	 * @param string				$prefix	The key of the array of the messages.
	 *
	 * @return array<string, mixed>
	 */
	public static function flatten_messages(array $messages, string $prefix = ''): array
	{
		$leaves = [];

		foreach ($messages as $key => $value)
		{
			$name = $prefix === '' ? (string) $key : $prefix . '.' . $key;

			if (is_array($value))
			{
				$leaves += self::flatten_messages($value, $name);
			}
			else
			{
				$leaves[$name] = $value;
			}
		}

		return $leaves;
	}

	/**
	 * The highest placeholder of a message.
	 *
	 * @return int The number of the placeholder, zero when the message has none.
	 */
	public static function highest_placeholder(mixed $message): int
	{
		$placeholders = self::placeholders($message);

		if ($placeholders === [])
		{
			return 0;
		}

		return max($placeholders);
	}

	/**
	 * The placeholders of a message.
	 *
	 * @return array<int, int> The numbers of the placeholders, sorted.
	 */
	public static function placeholders(mixed $message): array
	{
		if (!is_string($message))
		{
			return [];
		}

		preg_match_all('/%(\d+)/', $message, $matches);

		$placeholders = array_unique(array_map('intval', $matches[1]));

		sort($placeholders);

		return array_values($placeholders);
	}

	/**
	 * The source files of the wiki.
	 *
	 * @return array<int, string>
	 */
	public static function source_files(): array
	{
		$files = [];

		$directory = new RecursiveDirectoryIterator(self::SOURCE_DIR, FilesystemIterator::SKIP_DOTS);
		$iterator = new RecursiveIteratorIterator($directory);

		foreach ($iterator as $file)
		{
			if (!$file->isFile() || $file->getExtension() !== 'php')
			{
				continue;
			}

			$path = $file->getPathname();

			foreach (self::SKIP as $needle)
			{
				if (str_contains($path, $needle))
				{
					continue 2;
				}
			}

			$files[] = $path;
		}

		sort($files);

		return $files;
	}

	/**
	 * Walk over the sources and collect the message keys.
	 */
	private static function scan(): void
	{
		if (self::$used !== [] || self::$dynamic !== [])
		{
			return;
		}

		$parser = (new ParserFactory())->createForNewestSupportedVersion();
		$printer = new Standard();

		$used = [];
		$installer = [];
		$dynamic = [];
		$installer_dynamic = [];
		$arguments = [];
		$installer_arguments = [];

		foreach (self::source_files() as $path)
		{
			$ast = $parser->parse((string) file_get_contents($path));

			if ($ast === null)
			{
				continue;
			}

			$relative = str_replace(self::SOURCE_DIR . '/', '', $path);

			// The installer has a message set of its own. Its class lives
			// outside of the directory of the installer, but it belongs
			// to it.
			$is_installer = str_starts_with($relative, 'setup/')
				|| $relative === 'class/installer.php';

			$visitor = new MessageVisitor($printer);

			$traverser = new NodeTraverser();
			$traverser->addVisitor(new ParentConnectingVisitor());
			$traverser->addVisitor($visitor);

			$traverser->traverse($ast);

			foreach ($visitor->used as $key => $files)
			{
				if ($is_installer)
				{
					$installer[$key][$relative] = true;
				}
				else
				{
					$used[$key][$relative] = true;
				}
			}

			foreach ($visitor->dynamic as $expression => $files)
			{
				if ($is_installer)
				{
					$installer_dynamic[$expression][$relative] = true;
				}
				else
				{
					$dynamic[$expression][$relative] = true;
				}
			}

			foreach ($visitor->arguments as $key => $counts)
			{
				foreach (array_keys($counts) as $count)
				{
					if ($is_installer)
					{
						$installer_arguments[$key][$count] = true;
					}
					else
					{
						$arguments[$key][$count] = true;
					}
				}
			}
		}

		self::$used = $used;
		self::$installer = $installer;
		self::$dynamic = $dynamic;
		self::$installer_dynamic = $installer_dynamic;
		self::$arguments = $arguments;
		self::$installer_arguments = $installer_arguments;

		ksort(self::$used);
		ksort(self::$installer);
		ksort(self::$dynamic);
		ksort(self::$installer_dynamic);
		ksort(self::$arguments);
		ksort(self::$installer_arguments);
	}
}
