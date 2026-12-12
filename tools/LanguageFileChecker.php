<?php

declare(strict_types=1);

namespace WackoWiki\Tools;

use PhpParser\ErrorHandler\Collecting;
use PhpParser\Node;
use PhpParser\ParserFactory;

/**
 * The checker of the message sets of the wiki.
 *
 * A message set is a PHP file that holds an array of messages. Two defects
 * of such a file are invisible to the runtime of the wiki until a message is
 * looked up:
 *
 * - a file that does not parse: the wiki loads it and dies with a parse
 *   error, the message set of the language is simply not there;
 * - a key that is written twice: the second value wins, the first one is
 *   lost without a trace.
 *
 * The checker reads the files with the parser of PHP and reports both. It is
 * a development tool, it is autoloaded through the "autoload-dev" section of
 * composer.json and is therefore not part of a production installation.
 */
final class LanguageFileChecker
{
	/**
	 * The directories of the wiki that hold the message sets.
	 *
	 * The message sets of the wiki, of the administration panel and of the
	 * installer live in their own directory, every message set is a file of
	 * its own kind in it.
	 */
	public const MESSAGE_SET_DIRECTORIES = ['/lang', '/admin/lang', '/setup/lang'];

	/**
	 * The message set files of the wiki.
	 *
	 * @param string $source_dir The directory of the sources of the wiki.
	 *
	 * @return array<int, string> The paths of the files, sorted.
	 */
	public static function message_set_files(string $source_dir): array
	{
		$files = [];

		foreach (self::MESSAGE_SET_DIRECTORIES as $directory)
		{
			$path = rtrim($source_dir, '/') . $directory;

			if (!is_dir($path))
			{
				continue;
			}

			foreach (new \DirectoryIterator($path) as $entry)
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
	 * The problems of a message set file.
	 *
	 * @param string $path The path of the file.
	 *
	 * @return array<int, array{file: string, line: int, message: string}> The problems of the file.
	 */
	public static function check_file(string $path): array
	{
		$code = @file_get_contents($path);

		if ($code === false)
		{
			return [['file' => $path, 'line' => 0, 'message' => 'the file cannot be read']];
		}

		$problems = [];

		$parser = (new ParserFactory())->createForNewestSupportedVersion();
		$handler = new Collecting();

		try
		{
			$statements = $parser->parse($code, $handler);
		}
		catch (\Throwable $e)
		{
			$problems[] = [
				'file'		=> $path,
				'line'		=> $e->getLine(),
				'message'	=> $e->getMessage(),
			];

			return $problems;
		}

		foreach ($handler->getErrors() as $error)
		{
			$problems[] = [
				'file'		=> $path,
				'line'		=> $error->getStartLine(),
				'message'	=> $error->getRawMessage(),
			];
		}

		if ($statements === null)
		{
			return $problems;
		}

		foreach ($statements as $statement)
		{
			self::find_duplicate_keys($statement, $path, $problems);
		}

		return $problems;
	}

	/**
	 * The problems of the message sets of the wiki.
	 *
	 * @param string $source_dir The directory of the sources of the wiki.
	 *
	 * @return array<int, array{file: string, line: int, message: string}> The problems of the files.
	 */
	public static function check_message_sets(string $source_dir): array
	{
		$problems = [];

		foreach (self::message_set_files($source_dir) as $file)
		{
			foreach (self::check_file($file) as $problem)
			{
				$problems[] = $problem;
			}
		}

		return $problems;
	}

	/**
	 * The keys that are written twice in the arrays of a node.
	 *
	 * The keys that are built at runtime cannot be checked, they are left
	 * alone. Every array of the file is a level of its own: the same key in
	 * two arrays of the same file is not a duplicate.
	 *
	 * @param Node									$node		The node to read.
	 * @param string								$path		The path of the file.
	 * @param array<int, array{file: string, line: int, message: string}>	$problems	The problems that were found.
	 */
	private static function find_duplicate_keys(Node $node, string $path, array &$problems): void
	{
		if ($node instanceof Node\Expr\Array_)
		{
			$seen = [];

			foreach ($node->items as $item)
			{
				if ($item === null || $item->key === null)
				{
					continue;
				}

				$key = self::key_of($item->key);

				if ($key === null)
				{
					continue;
				}

				if (isset($seen[$key]))
				{
					$problems[] = [
						'file'		=> $path,
						'line'		=> $item->key->getStartLine(),
						'message'	=> 'the key "' . $key . '" is written twice (the first one is on line ' . $seen[$key] . ')',
					];

					continue;
				}

				$seen[$key] = $item->key->getStartLine();
			}
		}

		foreach ($node->getSubNodeNames() as $name)
		{
			$child = $node->$name;

			if ($child instanceof Node)
			{
				self::find_duplicate_keys($child, $path, $problems);

				continue;
			}

			if (!is_array($child))
			{
				continue;
			}

			foreach ($child as $item)
			{
				if ($item instanceof Node)
				{
					self::find_duplicate_keys($item, $path, $problems);
				}
			}
		}
	}

	/**
	 * The name of a key of an array.
	 *
	 * @param Node $key The expression of the key.
	 *
	 * @return string|null The name of the key, null when the key is built at runtime.
	 */
	private static function key_of(Node $key): ?string
	{
		if ($key instanceof Node\Scalar\String_)
		{
			return $key->value;
		}

		if ($key instanceof Node\Scalar\Int_)
		{
			return (string) $key->value;
		}

		return null;
	}
}
