<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatter that resolves the macros of a page.
 *
 * The formatter runs before a page is saved: it replaces the macros of the
 * wiki with the text that they stand for.
 */
final class PreWackoFormatterTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public function test_macro_of_user_is_resolved(): void
	{
		self::assertSame('((user:TestUser TestUser))', $this->format('::::'));
	}

	public function test_macro_of_user_with_colon_is_resolved(): void
	{
		self::assertSame('((user:TestUser TestUser)):', $this->format(':::::'));
	}

	public function test_macro_of_date_is_resolved(): void
	{
		// The macro holds the moment of the saving of the page, the test
		// cannot know it: it checks the shape of the text.
		$output = $this->format('::+::');

		self::assertMatchesRegularExpression('/^\d{2}\.\d{2}\.\d{4} \d{2}:\d{2}$/', $output);
	}

	public function test_macro_of_user_with_date_is_resolved(): void
	{
		$output = $this->format('::@::');

		self::assertMatchesRegularExpression(
			'/^\(\(user:TestUser TestUser\)\) \(\d{2}\.\d{2}\.\d{4} \d{2}:\d{2}\)$/',
			$output
		);
	}

	public function test_text_is_kept(): void
	{
		self::assertSame('the text', $this->format('the text'));
	}

	public function test_code_is_kept(): void
	{
		self::assertSame('##code##', $this->format('##code##'));
	}

	/**
	 * Run the formatter on the given source.
	 */
	private function format(string $source): string
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];
		$engine->method = 'show';
		$engine->sess->user_profile = ['user_name' => 'TestUser'];

		return $this->format_with($engine, 'pre_wacko', $source);
	}
}
