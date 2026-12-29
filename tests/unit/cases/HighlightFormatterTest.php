<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the formatters of the blocks of the wiki.
 *
 * The formatters of the directory `highlight` build the blocks that the
 * markup of the wiki holds: the block of the code, the box of the note,
 * the wrapper of the text and the log of the chat. Every formatter has a
 * template of its own, the template builds the HTML of the block.
 */
final class HighlightFormatterTest extends UnitTestCase
{
	use CreatesWackoEngine;
	use RunsFormatters;

	/*\f
	 * The block of the code
	 */

	public function test_code_is_shown_as_code(): void
	{
		$output = $this->format('highlight/code', '$total = 1;');

		self::assertStringContainsString('<figure class="hl-code">', $output);
		self::assertStringContainsString('<pre id="cb-', $output);
		self::assertStringContainsString('class="code"', $output);
		self::assertStringContainsString('$total = 1;', $output);
	}

	public function test_code_is_escaped(): void
	{
		$output = $this->format('highlight/code', '<script>');

		self::assertStringNotContainsString('<script>', $output);
	}

	/*\f
	 * The block of the class
	 */

	public function test_class_is_shown_as_code(): void
	{
		$output = $this->format('highlight/cl', '$total = 1;');

		self::assertStringContainsString('<pre class="cl">', $output);
		self::assertStringContainsString('$total = 1;', $output);
	}

	/*\f
	 * The box of the note
	 */

	public function test_note_is_a_wrapper(): void
	{
		$output = $this->format('highlight/info', 'the text');

		self::assertStringContainsString('<div class="info type-default">', $output);
		self::assertStringContainsString('the text', $output);
	}

	public function test_type_of_note_is_used(): void
	{
		$output = $this->format('highlight/info', 'the text', ['type' => 'warning']);

		self::assertStringContainsString('<div class="info type-warning">', $output);
	}

	public function test_unknown_type_of_note_is_ignored(): void
	{
		$output = $this->format('highlight/info', 'the text', ['type' => 'nonsense']);

		self::assertStringContainsString('<div class="info">', $output);
	}

	/*\f
	 * The block of the details
	 */

	public function test_details_are_a_closed_block(): void
	{
		$output = $this->format('highlight/details', 'the text');

		self::assertStringContainsString('<details>', $output);
		self::assertStringContainsString('<summary>', $output);
		self::assertStringContainsString('the text', $output);
	}

	public function test_open_details_have_attribute(): void
	{
		$output = $this->format('highlight/details', 'the text', ['open' => 1]);

		self::assertStringContainsString('<details open>', $output);
	}

	/*\f
	 * The quote of the email
	 */

	public function test_quote_of_email_is_marked(): void
	{
		$output = $this->format('highlight/email', '> the text');

		self::assertStringContainsString('<span class="email1">', $output);
		self::assertStringContainsString('the text', $output);
	}

	public function test_address_in_quote_becomes_a_link(): void
	{
		$output = $this->format('highlight/email', 'see http://example.com/page');

		self::assertStringContainsString('<a href=\'http://example.com/page\'>', $output);
	}

	/*\f
	 * The wrappers
	 */

	public function test_box_is_a_wrapper(): void
	{
		$output = $this->format('highlight/wrapper_box', 'the text');

		self::assertStringContainsString('<aside class="wrapper', $output);
		self::assertStringContainsString('the text', $output);
	}

	public function test_width_of_box_is_used(): void
	{
		$output = $this->format('highlight/wrapper_box', 'the text', ['wrapper_width' => '50%']);

		self::assertStringContainsString('style="width: 50%;"', $output);
	}

	public function test_width_without_unit_becomes_pixels(): void
	{
		$output = $this->format('highlight/wrapper_box', 'the text', ['wrapper_width' => '300']);

		self::assertStringContainsString('style="width: 300px;"', $output);
	}

	public function test_shade_is_a_wrapper(): void
	{
		$output = $this->format('highlight/wrapper_shade', 'the text');

		self::assertStringContainsString('<div class="wrapper', $output);
		self::assertStringContainsString('the text', $output);
	}

	public function test_text_is_a_wrapper(): void
	{
		$output = $this->format('highlight/wrapper_text', 'the text');

		self::assertStringContainsString('class="wrapper-left"', $output);
		self::assertStringContainsString('style="text-align: left;"', $output);
	}

	public function test_page_is_a_wrapper(): void
	{
		$output = $this->format('highlight/wrapper_page', 'the text');

		self::assertStringContainsString('style="width: 800px;"', $output);
		self::assertStringContainsString('the text', $output);
	}

	/*\f
	 * The log of the chat
	 */

	public function test_chat_is_a_list(): void
	{
		$output = $this->format('highlight/chat', "[12:04:34 01.05.2010] User: the message");

		self::assertStringContainsString('<div class="chat">', $output);
		self::assertStringContainsString('12:04:34 01.05.2010', $output);
		self::assertStringContainsString('User', $output);
		self::assertStringContainsString('the message', $output);
	}

	public function test_chat_of_a_table_is_a_table(): void
	{
		$output = $this->format('highlight/chat', "[12:04:34 01.05.2010] User: the message", ['type' => 'table']);

		self::assertStringContainsString('<table class="chat">', $output);
	}

	/*\f
	 * The formatters of the wiki
	 */

	public function test_wiki_text_is_formatted(): void
	{
		self::assertStringContainsString('<strong>bold</strong>', $this->format('highlight/wacko', '**bold**'));
	}

	public function test_typography_is_applied(): void
	{
		self::assertStringContainsString('“hello”', $this->format('highlight/typografica', '"hello"'));
	}

	/*\f
	 * The formatters that change the text of the wiki
	 */

	public function test_links_are_not_detected(): void
	{
		$output = $this->format('highlight/noautolinks', 'WikiLink');

		self::assertStringNotContainsString('<!--link:begin-->', $output);
		self::assertStringContainsString('WikiLink', $output);
	}

	public function test_include_is_marked(): void
	{
		$output = $this->format('highlight/noinclude', 'the text');

		self::assertStringContainsString('<!--noinclude-->', $output);
		self::assertStringContainsString('<!--/noinclude-->', $output);
	}

	public function test_typography_is_turned_off(): void
	{
		$output = $this->format('highlight/notypo', '"hello"');

		self::assertStringContainsString('<!--notypo-->', $output);
		self::assertStringContainsString('"hello"', $output);
	}

	public function test_comment_is_empty(): void
	{
		self::assertSame('', $this->format('highlight/comment', 'a comment'));
	}

	/*\f
	 * The block of the PHP code
	 */

	public function test_php_code_is_highlighted(): void
	{
		$output = $this->format('highlight/php', '<?php $total = 1;');

		self::assertStringContainsString('PHP', $output);
		self::assertStringContainsString('$total', $output);
	}

	/*\f
	 * The highlighter of the syntax
	 */

	public function test_code_is_highlighted(): void
	{
		$output = $this->format('highlight/hl', '<?php $total = 1;', ['_default' => 'php']);

		self::assertStringContainsString('<figure class="hl-code">', $output);
		self::assertStringContainsString('<span class="hl-language">PHP</span>', $output);
		self::assertStringContainsString('class="phiki', $output);
		self::assertStringContainsString('>total<', $output);
	}

	public function test_unknown_language_is_text(): void
	{
		$output = $this->format('highlight/hl', 'the text', ['_default' => 'nosuchlanguage']);

		self::assertStringContainsString('the text', $output);
	}

	public function test_grammar_of_blocks_is_known(): void
	{
		// The names of the cases of the enumeration of the highlighter are
		// the names that the library uses: a name that the wiki guesses is
		// a name that does not exist.
		foreach (['cmake', 'makefile', 'regex'] as $language) {
			$output = $this->format('highlight/hl', 'the text of the block', ['_default' => $language]);

			self::assertStringContainsString('<figure class="hl-code">', $output);
			self::assertStringContainsString('class="phiki', $output);
			self::assertStringContainsString('the text of the block', $output);
		}
	}

	public function test_line_numbers_are_shown(): void
	{
		$output = $this->format('highlight/hl', 'the text', ['_default' => 'text', 'numbers' => true]);

		self::assertStringContainsString('class="line-number"', $output);
	}

	public function test_first_line_number_is_start(): void
	{
		$output = $this->format('highlight/hl', 'the text', ['_default' => 'text', 'numbers' => true, 'start' => 10]);

		self::assertStringContainsString('10', $output);
	}

	/**
	 * Run the formatter on the given source.
	 *
	 * @param array<string, mixed> $options The options of the formatter.
	 */
	private function format(string $formatter, string $source, array $options = []): string
	{
		$engine = $this->create_engine();
		$engine->page = ['page_id' => 42, 'tag' => 'TestPage', 'page_lang' => 'en'];
		$engine->method = 'show';
		$engine->user_lang = 'en';

		return $this->format_with($engine, $formatter, $source, $options);
	}
}
