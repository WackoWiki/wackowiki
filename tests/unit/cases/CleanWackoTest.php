<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatter that removes the markup of the wiki.
 *
 * The formatter builds the excerpt of a page: the search results, the queue
 * of the moderation and the preview of the deletion show its output. The
 * excerpt is a plain text, the markup of the wiki must be gone and the
 * links must survive: a reader of the excerpt has to be able to follow the
 * link of the page.
 */
final class CleanWackoTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public static function markup_cases(): iterable
	{
		yield 'bold' => ['**bold**', 'bold'];
		yield 'italic' => ['//italic//', 'italic'];
		yield 'underline' => ['__underline__', 'underline'];
		yield 'small' => ['++small++', 'small'];
		yield 'mark' => ['??mark??', 'mark'];
		yield 'escaped' => ['""escaped""', 'escaped'];
		yield 'inline code' => ['##code##', 'code'];
		yield 'superscript' => ['^^super^^', '^super'];
		yield 'colored' => ['!!(blue)blue text!!', 'blue text'];
		yield 'action' => ['{{toc}}', ''];
		yield 'separator' => ['----', ''];
	}

	#[DataProvider('markup_cases')]
	public function test_markup_of_wiki_is_removed(string $source, string $expected): void
	{
		self::assertSame($expected, $this->format($source));
	}

	public function test_text_is_kept(): void
	{
		self::assertSame('plain text', $this->format('plain text'));
	}

	public function test_empty_text_is_empty(): void
	{
		self::assertSame('', $this->format(''));
	}

	public function test_strikethrough_is_kept_as_text(): void
	{
		self::assertSame('[strike]', $this->format('--strike--'));
	}

	public function test_headline_of_first_level_is_removed(): void
	{
		// The markers of the other levels of the headline are removed as
		// well, the first level must not be an exception.
		self::assertSame(' Headline ', $this->format('== Headline =='));
		self::assertSame(' Headline ', $this->format('=== Headline ==='));
	}

	public function test_link_with_a_label_keeps_its_address(): void
	{
		self::assertSame(
			'the label (http://example.com/page)',
			$this->format('[[http://example.com/page the label]]')
		);
	}

	public function test_link_with_a_label_in_parentheses_keeps_its_address(): void
	{
		self::assertSame(
			'the label (http://example.com/page)',
			$this->format('((http://example.com/page the label))')
		);
	}

	public function test_link_without_a_label_keeps_its_address(): void
	{
		self::assertSame(
			'http://example.com/page',
			$this->format('[[http://example.com/page]]')
		);
	}

	public function test_link_without_a_label_in_parentheses_keeps_its_address(): void
	{
		self::assertSame(
			'http://example.com/page',
			$this->format('((http://example.com/page))')
		);
	}

	public function test_address_of_a_link_is_not_broken(): void
	{
		// The slashes of the address are the marker of the italic text, the
		// address of a link must not lose them.
		$output = $this->format('[[http://example.com/page the label]]');

		self::assertStringContainsString('http://example.com/page', $output);
		self::assertStringNotContainsString('http:example.com', $output);
	}

	public function test_address_in_text_is_not_broken(): void
	{
		self::assertSame('http://example.com/page', $this->format('http://example.com/page'));
	}

	/**
	 * Run the formatter on the given source.
	 */
	private function format(string $source): string
	{
		$engine = $this->create_engine();

		return $this->run_formatter($engine, 'cleanwacko', $source);
	}
}
