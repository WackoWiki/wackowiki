<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatter that resolves the markers of a page.
 *
 * The formatter of the wiki holds the links of a page back as markers, the
 * post processor resolves them: it builds the links of the pages, the links
 * of the files and the actions of the wiki.
 */
final class PostProcessorTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public function test_link_of_page_is_resolved(): void
	{
		$output = $this->format('<!--link:begin-->WikiLink ==<!--link:end-->');

		self::assertStringContainsString('class="missingpage"', $output);
		self::assertStringContainsString('href="/?page=WikiLink/_edit', $output);
		self::assertStringContainsString('add=1"', $output);

		// The address of the link is escaped: the ampersand of the query
		// must not end the attribute of the tag.
		self::assertStringNotContainsString('_edit&add', $output);
	}

	public function test_text_of_link_is_kept(): void
	{
		$output = $this->format('<!--link:begin-->WikiLink ==the text<!--link:end-->');

		self::assertStringContainsString('the text', $output);
	}

	public function test_link_of_address_is_resolved(): void
	{
		$output = $this->format('<!--link:begin-->http://example.com/page ==the text<!--link:end-->');

		self::assertStringContainsString('<a href="http://example.com/page"', $output);
		self::assertStringContainsString('class="external-link"', $output);
		self::assertStringContainsString('the text', $output);
	}

	public function test_unknown_action_shows_message(): void
	{
		$output = $this->format('<!--action:begin-->nosuchaction<!--action:end-->');

		self::assertStringContainsString('Unknown action', $output);
		self::assertStringContainsString('<code>nosuchaction</code>', $output);
	}

	public function test_action_of_difference_is_shown_as_text(): void
	{
		// The difference of two versions of a page shows the actions as
		// text: the action would not belong to the page.
		$output = $this->format(
			'<!--action:begin-->nosuchaction<!--action:end-->',
			['diff' => true]
		);

		self::assertSame('{{nosuchaction}}', $output);
	}

	public function test_markers_are_kept(): void
	{
		self::assertSame(
			'<!--notypo-->text<!--/notypo-->',
			$this->format('<!--notypo-->text<!--/notypo-->')
		);
	}

	public function test_markers_are_removed(): void
	{
		self::assertSame(
			'text',
			$this->format('<!--notypo-->text<!--/notypo-->', ['strip_marker' => true])
		);
	}

	public function test_wiki_formatter_holds_links_back(): void
	{
		$engine = $this->engine();

		self::assertStringContainsString(
			'<!--link:begin-->',
			$this->format_with($engine, 'wiki', 'WikiLink')
		);
	}

	public function test_wiki_formatter_resolves_links(): void
	{
		$engine = $this->engine();

		$output = $this->format_with($engine, 'wiki', 'WikiLink', ['post_wacko' => true]);

		self::assertStringContainsString('class="missingpage"', $output);
		self::assertStringNotContainsString('<!--link:begin-->', $output);
	}

	/**
	 * Run the formatter on the given source.
	 *
	 * @param array<string, mixed> $options The options of the formatter.
	 */
	private function format(string $source, array $options = []): string
	{
		return $this->format_with($this->engine(), 'post_wacko', $source, $options);
	}

	/**
	 * The engine of the wiki with a page.
	 */
	private function engine(): Wacko
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];
		$engine->tag = 'TestPage';
		$engine->method = 'show';

		return $engine;
	}
}
