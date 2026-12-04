<?php

// not a class, just bootstrap code for index.php

if (!defined('IN_WACKO'))
{
	exit;
}

define('WACKO_STARTED', microtime(true));

require_once 'config/constants.php';

// setting PHP error reporting
$mode = match(PHP_ERROR_REPORTING) {
	0		=> 0,
	1		=> E_ERROR | E_WARNING | E_PARSE,
	2		=> E_ERROR | E_WARNING | E_PARSE | E_NOTICE,
	3		=> E_ALL ^ (E_NOTICE | E_WARNING),
	4		=> E_ALL ^ E_NOTICE,
	5		=> E_ALL,
	6		=> -1, // uber all
	default	=> E_ALL,
};

error_reporting($mode);

// set the timezone to whatever date_default_timezone_get() returns.
date_default_timezone_set(@date_default_timezone_get());

ini_set('default_charset', 'UTF-8');

// will compress manually to produce correct Content-Length header
ini_set('zlib.output_compression', 'Off');
ob_start();

// don't let cookies ever interfere with request vars
$_REQUEST = array_merge($_GET, $_POST);

// install php class autoloader
$autoload_map = null;

spl_autoload_register(function(string $name) use (&$autoload_map)
{
	// Composer Autoloader
	if (file_exists(__DIR__ . '/../vendor/autoload.php'))
	{
		require_once __DIR__ . '/../vendor/autoload.php';
	}

	if ($autoload_map === null)
	{
		$autoload_map = [];

		$autoload = file(CONFIG_DIR . '/autoload.conf');

		// The wiki has no map of the classes: the classes of the wiki
		// cannot be loaded.
		if ($autoload === false)
		{
			return;
		}

		foreach ($autoload as $line)
		{
			if (($line = trim($line)) && ctype_alpha($line[0]))
			{
				$parts = preg_split('/\s+/', $line);

				if ($parts === false)
				{
					continue;
				}

				$file = array_shift($parts);

				if (!file_exists($file))
				{
					continue;
				}

				foreach ($parts as $class)
				{
					$autoload_map[$class] = $file;
				}
			}
		}
	}

	if (array_key_exists($name, $autoload_map))
	{
		require_once $autoload_map[$name];
	}
});
