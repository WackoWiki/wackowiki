<?php

/**
 * The class loader shared by the web request and the command-line tools.
 */
final class Autoloader
{
	public static function register(string $source_directory, string $config_directory): void
	{
		$source_directory = rtrim($source_directory, '/');
		$config_directory = rtrim($config_directory, '/');
		$autoload_map = null;

		spl_autoload_register(static function (string $name) use (&$autoload_map, $source_directory, $config_directory): void
		{
			$composer = $source_directory . '/vendor/autoload.php';

			if (is_file($composer))
			{
				require_once $composer;
			}

			if ($autoload_map === null)
			{
				$autoload_map = [];
				$autoload = file($config_directory . '/autoload.conf');

				if ($autoload === false)
				{
					return;
				}

				foreach ($autoload as $line)
				{
					$line = trim($line);

					if ($line === '' || !ctype_alpha($line[0]))
					{
						continue;
					}

					$parts = preg_split('/\s+/', $line);

					if ($parts === false)
					{
						continue;
					}

					$file = array_shift($parts);
					$path = $source_directory . '/' . $file;

					if (!is_file($path))
					{
						continue;
					}

					foreach ($parts as $class)
					{
						$autoload_map[$class] = $path;
					}
				}
			}

			if (array_key_exists($name, $autoload_map))
			{
				require_once $autoload_map[$name];
			}
		});
	}
}
