<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatter that writes a page for an email.
 *
 * The formatter turns the HTML of a page into the plain text of an email:
 * the tags are gone, the links keep their address and the lines are not
 * longer than the width of the text of an email.
 */
final class Html2MailTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public function test_tags_are_removed(): void
	{
		self::assertSame('bold', $this->format('<b>bold</b>'));
	}

	public function test_line_break_becomes_a_line(): void
	{
		self::assertSame("first\nsecond", $this->format('first<br>second'));
	}

	public function test_extra_blank_lines_are_removed(): void
	{
		self::assertSame("first\nsecond", $this->format("first\n\n\nsecond"));
	}

	public function test_indentation_is_removed(): void
	{
		self::assertSame("first\nsecond", $this->format("first\n\tsecond"));
	}

	public function test_entities_are_decoded(): void
	{
		self::assertSame('a & b', $this->format('a & b'));
	}

	public function test_text_is_trimmed(): void
	{
		self::assertSame('text', $this->format('  text  '));
	}

	public function test_empty_text_is_empty(): void
	{
		self::assertSame('', $this->format(''));
	}

	public function test_long_line_is_broken(): void
	{
		$output = $this->format(str_repeat('word ', 30));

		foreach (explode("\n", $output) as $line)
		{
			self::assertLessThanOrEqual(74, mb_strlen($line), 'The line of the email is too long.');
		}
	}

	public function test_link_keeps_its_address(): void
	{
		self::assertSame(
			'the label (http://example.com/page)',
			$this->format(
				'<a href="http://example.com/page" class="">the label</a>',
				['text_html' => true]
			)
		);
	}

	public function test_link_of_date_keeps_its_text(): void
	{
		// The link of a date is the navigation of the calendar, it has no
		// address that a reader of the email could follow.
		self::assertSame(
			'01.02.1990 12:00',
			$this->format(
				'<a href="http://example.com/page" class="">01.02.1990 12:00</a>',
				['text_html' => true]
			)
		);
	}

	/**
	 * Run the formatter on the given source.
	 *
	 * @param array<string, mixed> $options The options of the formatter.
	 */
	private function format(string $source, array $options = []): string
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];
		$engine->method = 'show';

		return $this->run_formatter($engine, 'html2mail', $source, $options);
	}
}
