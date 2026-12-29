<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/**
 * Shared isolation for the WackoWiki unit tests.
 *
 * Unit tests must not touch the live wiki: every file they create lives in a
 * disposable directory below the system temporary directory and is removed
 * when the test finishes.
 */
abstract class UnitTestCase extends TestCase
{
	private ?string $temporary_root = null;

	protected function setUp(): void
	{
		parent::setUp();

		$this->temporary_root = null;
	}

	protected function tearDown(): void
	{
		if ($this->temporary_root !== null)
		{
			$this->remove_directory($this->temporary_root);
			$this->temporary_root = null;
		}

		parent::tearDown();
	}

	/**
	 * Create an empty directory that is removed when the test finishes.
	 *
	 * @param string $name A readable name for the directory.
	 */
	protected function temporary_directory(string $name = 'case'): string
	{
		if ($this->temporary_root === null)
		{
			$root = wacko_test_root('unit');

			if (!is_dir($root) && !@mkdir($root, 0700, true) && !is_dir($root))
			{
				self::fail('Unable to create the unit test directory: ' . $root);
			}

			$this->temporary_root = $root;
		}

		$directory = $this->temporary_root . '/' . $name;

		if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory))
		{
			self::fail('Unable to create the unit test directory: ' . $directory);
		}

		return $directory;
	}

	protected function remove_directory(string $directory): void
	{
		if (!is_dir($directory))
		{
			return;
		}

		foreach (scandir($directory) ?: [] as $entry)
		{
			if ($entry === '.' || $entry === '..')
			{
				continue;
			}

			$path = $directory . '/' . $entry;

			if (is_dir($path) && !is_link($path))
			{
				$this->remove_directory($path);
			}
			else
			{
				@unlink($path);
			}
		}

		@rmdir($directory);
	}
}
