<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatter that removes the dangerous HTML.
 *
 * The formatter is the last barrier between the text of a user and the
 * browser of a reader: the scripts and the events of the HTML must be gone.
 */
final class SafeHtmlTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public function test_plain_text_is_kept(): void
	{
		self::assertSame('plain text', $this->format('plain text'));
	}

	public function test_harmless_tags_are_kept(): void
	{
		self::assertSame('<b>bold</b>', $this->format('<b>bold</b>'));
	}

	public function test_script_is_removed(): void
	{
		$output = $this->format('<script>alert(1)</script>');

		self::assertStringNotContainsString('<script', $output);
		self::assertStringNotContainsString('alert(1)', $output);
	}

	public function test_event_of_tag_is_removed(): void
	{
		$output = $this->format('<b onclick="alert(1)">bold</b>');

		self::assertStringNotContainsString('onclick', $output);
	}

	public function test_link_with_javascript_is_removed(): void
	{
		$output = $this->format('<a href="javascript:alert(1)">the label</a>');

		self::assertStringNotContainsString('javascript:', $output);
	}

	public function test_empty_text_is_empty(): void
	{
		self::assertSame('', $this->format(''));
	}

	/**
	 * Run the formatter on the given source.
	 */
	private function format(string $source): string
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];
		$engine->method = 'show';

		return $this->run_formatter($engine, 'safehtml', $source);
	}
}
