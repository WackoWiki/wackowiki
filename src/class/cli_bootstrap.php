<?php

/**
 * Minimal bootstrap for command-line tools.
 *
 * It deliberately starts no output buffer, visitor session, HTTP layer,
 * engine, theme or response finalizer.
 */
final class CliBootstrap
{
	public static function initialize(string $source_directory): void
	{
		if (PHP_SAPI !== 'cli')
		{
			throw new RuntimeException('The command-line bootstrap requires PHP CLI.');
		}

		if (!defined('IN_WACKO'))
		{
			define('IN_WACKO', 'wacko');
		}

		if (!chdir($source_directory))
		{
			throw new RuntimeException('The wiki source directory is not readable.');
		}

		ini_set('default_charset', 'UTF-8');
		date_default_timezone_set('UTC');

		require_once $source_directory . '/lib/mb_extends/mb_extends.php';
		require_once $source_directory . '/config/constants.php';
		require_once $source_directory . '/class/autoloader.php';

		Autoloader::register($source_directory, CONFIG_DIR);
	}
}
