<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatter that shows the source of a page.
 *
 * The formatter shows the markup of the wiki as it is: the reader of the
 * page must be able to copy it and to paste it into the editor.
 */
final class SourceFormatterTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	public function test_source_is_shown_as_code(): void
	{
		$output = $this->format('**bold**');

		self::assertMatchesRegularExpression(
			'#^<!--notypo--><pre id="cb-[A-Za-z0-9]{7}" class="code source-handler">.*</pre><!--/notypo-->$#s',
			$output
		);
	}

	public function test_markup_of_wiki_is_not_escaped(): void
	{
		// The source is the markup of the wiki, it must stay readable.
		self::assertStringContainsString('**bold**', $this->format('**bold**'));
	}

	public function test_dangerous_text_is_escaped(): void
	{
		$output = $this->format('<script>');

		self::assertStringContainsString(
			htmlspecialchars('<script>', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
			$output
		);
		self::assertStringNotContainsString('<script>', $output);
	}

	public function test_comments_are_removed(): void
	{
		self::assertStringNotContainsString('a comment', $this->format('%%(comment)a comment%%'));
	}

	public function test_indentation_is_kept(): void
	{
		self::assertStringContainsString('&nbsp;', $this->format('    indented'));
	}

	public function test_empty_text_is_an_empty_block(): void
	{
		self::assertMatchesRegularExpression(
			'#^<!--notypo--><pre id="cb-[A-Za-z0-9]{7}" class="code source-handler"></pre><!--/notypo-->$#',
			$this->format('')
		);
	}

	/**
	 * Run the formatter on the given source.
	 */
	private function format(string $source): string
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage'];
		$engine->method = 'show';

		return $this->run_formatter($engine, 'source', $source);
	}
}
