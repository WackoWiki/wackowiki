<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__) . '/support/FormatterProcess.php';

final class FormatterFallbackTest extends RegressionTestCase
{
	private string $formatter_dir = '';
	private string $template_cache_dir = '';

	protected function setUp(): void
	{
		parent::setUp();

		$this->formatter_dir = rtrim(sys_get_temp_dir(), '/') . '/wackowiki-formatter-fallback-' . getmypid();
		$this->template_cache_dir = $this->formatter_dir . '/template-cache';

		if (!is_dir($this->formatter_dir) && !mkdir($this->formatter_dir, 0700, true) && !is_dir($this->formatter_dir))
		{
			self::fail('Unable to create the formatter fallback directory.');
		}

		if (!is_dir($this->template_cache_dir) && !mkdir($this->template_cache_dir, 0700, true) && !is_dir($this->template_cache_dir))
		{
			self::fail('Unable to create the formatter template cache directory.');
		}

		file_put_contents(
			$this->formatter_dir . '/post_wacko.php',
			"<?php echo 'legacy:' . (\$text ?? '');\n"
		);
	}

	protected function tearDown(): void
	{
		foreach (glob($this->template_cache_dir . '/*') ?: [] as $file)
		{
			if (is_file($file))
			{
				@unlink($file);
			}
		}

		@rmdir($this->template_cache_dir);

		foreach (glob($this->formatter_dir . '/*') ?: [] as $file)
		{
			if (is_file($file))
			{
				@unlink($file);
			}
		}

		@rmdir($this->formatter_dir);

		parent::tearDown();
	}

	public function test_customized_formatter_retains_legacy_include_path(): void
	{
		// The directory of the formatters is a constant of the wiki: the
		// site with the customized formatter runs in a process of its own.
		$result = FormatterProcess::format('post_wacko', 'custom body', $this->formatter_dir);

		self::assertSame(0, $result['code'], $result['stderr']);
		self::assertSame('legacy:custom body', $result['stdout']);
	}
}
