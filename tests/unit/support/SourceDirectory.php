<?php

declare(strict_types=1);

/**
 * The directory of the sources of the wiki.
 *
 * The wiki runs its actions and its handlers with the directory of the
 * sources as the working directory: a script includes its language files and
 * its template by a relative path. The tests change the working directory
 * for the time of the call and restore it afterwards.
 */
trait SourceDirectory
{
	/**
	 * The directory of the sources of the wiki.
	 */
	private static ?string $source_directory = null;

	/**
	 * The directory of the sources of the wiki.
	 */
	private static function source_directory(): string
	{
		if (self::$source_directory === null)
		{
			self::$source_directory = dirname(__DIR__, 3) . '/src';
		}

		return self::$source_directory;
	}
}
