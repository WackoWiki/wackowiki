<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the classes of the wiki.
 *
 * A class of the wiki that cannot be declared ends the request with a
 * fatal error. The check of the syntax of a file does not see it, the
 * class has to be declared to see it. The classes are loaded in a
 * process of their own, a fatal error there does not end the suite.
 */
final class ClassLoadTest extends UnitTestCase
{
	/**
	 * The directory of the wiki sources.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	public function test_every_class_of_wiki_can_be_loaded(): void
	{
		$classes = $this->classes();

		self::assertNotEmpty($classes, 'The wiki has no classes.');

		$result = $this->load($classes);

		self::assertSame('', $result['stderr'], 'A class of the wiki cannot be declared.');
		self::assertSame(0, $result['code'], 'A class of the wiki cannot be declared.');
		self::assertSame(array_keys($classes), $result['classes'], 'Not every class of the wiki was loaded.');
	}

	public function test_every_class_of_wiki_has_a_file(): void
	{
		foreach ($this->classes() as $class => $file)
		{
			self::assertFileExists(self::SOURCE_DIR . '/' . $file, 'The file of the class ' . $class . ' is missing.');
		}
	}

	/*\f
	 * The helpers
	 */

	/**
	 * The classes of the wiki and the files of the classes.
	 *
	 * @return array<string, string>
	 */
	private function classes(): array
	{
		$classes = [];

		foreach (file(self::SOURCE_DIR . '/config/autoload.conf') ?: [] as $line)
		{
			$line = trim($line);

			if ($line === '' || !ctype_alpha($line[0]))
			{
				continue;
			}

			$parts = preg_split('/\s+/', $line);

			$file = (string) array_shift($parts);

			foreach ($parts as $class)
			{
				$classes[$class] = $file;
			}
		}

		return $classes;
	}

	/**
	 * Load the classes of the wiki in a process of their own.
	 *
	 * @param array<string, string> $classes The classes of the wiki.
	 * @return array{classes: array<int, string>, stderr: string, code: int}
	 */
	private function load(array $classes): array
	{
		$script = <<<'PHP'
		<?php

		require getenv('WACKO_TEST_BOOTSTRAP');

		$classes = json_decode((string) getenv('WACKO_TEST_CLASSES'), true);
		$classes = is_array($classes) ? array_keys($classes) : [];

		$loaded = [];

		foreach ($classes as $class)
		{
			if (!class_exists($class) && !interface_exists($class) && !trait_exists($class) && !enum_exists($class))
			{
				fwrite(STDERR, 'The class ' . $class . ' does not exist.' . PHP_EOL);
				exit(1);
			}

			$loaded[] = $class;
		}

		echo json_encode($loaded);
		PHP;

		$file = $this->temporary_directory('classes') . '/load.php';

		file_put_contents($file, $script);

		$command = [
			PHP_BINARY,
			'-d', 'display_errors=stderr',
			'-d', 'error_reporting=E_ALL',
			'-d', 'log_errors=0',
			$file,
		];

		$environment = array_merge(getenv(), [
			'WACKO_TEST_BOOTSTRAP'	=> dirname(__DIR__, 2) . '/bootstrap.php',
			'WACKO_TEST_CLASSES'	=> (string) json_encode($classes),
		]);

		$descriptors = [
			0	=> ['pipe', 'r'],
			1	=> ['pipe', 'w'],
			2	=> ['pipe', 'w'],
		];

		$process = proc_open($command, $descriptors, $pipes, null, $environment);

		self::assertIsResource($process);

		fclose($pipes[0]);

		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);

		fclose($pipes[1]);
		fclose($pipes[2]);

		$code = proc_close($process);

		$loaded = json_decode($stdout, true);

		return [
			'classes'	=> is_array($loaded) ? $loaded : [],
			'stderr'	=> $stderr,
			'code'		=> $code,
		];
	}
}
