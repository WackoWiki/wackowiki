<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the rendering of the body.
 *
 * The core renders the body of a page with a formatter (`_format()`), it
 * splits the body into the sections that the visitor may edit
 * (`extract_sections()`, `get_section()`, `replace_section()` and
 * `merge_sections()`) and it includes the files of the wiki (the formatters,
 * the templates, the plugins) into a buffer that it must always close again
 * (`begin_include_buffer()` and `end_include_buffer()`).
 *
 * The core has a fast way to run the post processor of the pages: it does not
 * copy the answer of the formatter through a buffer of the output. The fast
 * way is only allowed when the formatter of the wiki is the one that the core
 * knows (`canonical_post_wacko_formatter()`) and when the wiki does not
 * replace the include of the core (`legacy_method_overridden()`).
 *
 * The sections of the body are the headings of the second level and of the
 * deeper levels: the wiki counts the headings of the first level apart, they
 * belong to the text that comes before the first section.
 */
final class CoreFormatTest extends CoreTestCase
{
	/**
	 * A body with two sections.
	 */
	private const BODY = "intro\n\n== First ==\ntext one\n\n=== Nested ===\ntext two\n\n== Second ==\ntext three";

	/*
	 * The formatter of the core
	 */

	public function test_body_is_rendered_by_formatter_of_wiki(): void
	{
		$this->show_page('TestPage');

		$html = $this->engine->format('**bold**', 'wacko');

		self::assertStringContainsString('<strong>bold</strong>', $html);
	}

	public function test_name_of_formatter_is_cleaned(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			$this->engine->format('**bold**', 'wacko'),
			$this->engine->format('**bold**', 'wacko!!'),
			'The core did not clean the name of the formatter.'
		);
	}

	public function test_name_of_formatter_is_not_case_sensitive(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			$this->engine->format('**bold**', 'wacko'),
			$this->engine->format('**bold**', 'WACKO'),
			'The core did not lower the name of the formatter.'
		);
	}

	public function test_formatter_that_does_not_exist_is_an_error(): void
	{
		$this->show_page('TestPage');

		$html = $this->engine->format('the text', 'nosuchformatter');

		self::assertStringContainsString('nosuchformatter', $html);
		self::assertStringContainsString('not found', $html);
	}

	public function test_post_processor_resolves_links_of_body(): void
	{
		$this->show_page('TestPage');

		$html = $this->engine->format('<!--link:begin-->TestPage ==TestPage<!--link:end-->', 'post_wacko');

		self::assertStringContainsString('href="/?page=TestPage"', $html);
		self::assertStringNotContainsString('<!--link:begin-->', $html);
	}

	public function test_core_and_legacy_include_render_body_same_way(): void
	{
		$this->show_page('TestPage');

		$text = '<!--link:begin-->TestPage ==TestPage<!--link:end-->';

		$wiki = $this->legacy_wiki();

		try {
			self::assertSame(
				$this->engine->format($text, 'post_wacko'),
				$wiki->engine->format($text, 'post_wacko'),
				'The fast way of the core and the include of the wiki do not agree.'
			);
		}
		finally {
			$wiki->dispose();
		}
	}

	public function test_core_uses_include_of_wiki_when_wiki_replaces_it(): void
	{
		$wiki = $this->legacy_wiki();

		try {
			$wiki->engine->format('the text', 'post_wacko');

			self::assertNotEmpty(
				$wiki->engine->included,
				'The core did not use the include of the wiki.'
			);
		}
		finally {
			$wiki->dispose();
		}
	}

	/*
	 * The sections of the body
	 */

	public function test_text_before_first_section_is_first_section(): void
	{
		$section = $this->engine->get_section(self::BODY, 0);

		self::assertNotNull($section, 'The core did not find the first section.');
		self::assertSame('', $section['title']);
		self::assertStringContainsString('intro', $section['body']);
	}

	public function test_section_holds_its_title_and_its_body(): void
	{
		$section = $this->engine->get_section(self::BODY, 1);

		self::assertNotNull($section, 'The core did not find the section.');
		self::assertSame('===', $section['h']);
		self::assertSame(' Nested ', $section['title']);
		self::assertStringContainsString('text two', $section['body']);
	}

	public function test_sections_of_body_are_extracted(): void
	{
		$sections = $this->engine->extract_sections(
			self::BODY,
			1,
			'replace',
			['title' => ' Replaced ', 'body' => 'the new body']
		);

		self::assertIsArray($sections, 'The core did not extract the sections of the body.');
		self::assertArrayHasKey(0, $sections);
		self::assertArrayHasKey(1, $sections);
		self::assertSame(' Replaced ', $sections[1]['title']);
		self::assertSame("\nthe new body", $sections[1]['body']);
	}

	public function test_section_that_does_not_exist_is_nothing(): void
	{
		self::assertNull(
			$this->engine->get_section(self::BODY, 99),
			'The core returned a section that the body does not have.'
		);
	}

	public function test_section_is_replaced(): void
	{
		$body = $this->engine->replace_section(
			self::BODY,
			1,
			['title' => ' Replaced ', 'body' => 'the new body']
		);

		self::assertStringContainsString('=== Replaced ===', $body);
		self::assertStringContainsString('the new body', $body);
		self::assertStringNotContainsString('text two', $body);
	}

	public function test_section_that_does_not_exist_is_not_replaced(): void
	{
		self::assertSame(
			self::BODY,
			$this->engine->replace_section(
				self::BODY,
				99,
				['title' => ' Replaced ', 'body' => 'the new body']
			),
			'The core changed the body of a section that does not exist.'
		);
	}

	public function test_sections_are_merged_into_body(): void
	{
		$body = $this->engine->merge_sections([
			['h' => 0, 'title' => '', 'body' => 'the text'],
			['h' => '===', 'title' => ' Title ', 'body' => "\nthe body"],
		]);

		self::assertSame("the text\n=== Title ===\nthe body", $body);
	}

	public function test_first_section_is_not_separated_when_it_is_empty(): void
	{
		$body = $this->engine->merge_sections([
			['h' => 0, 'title' => '', 'body' => ''],
			['h' => '===', 'title' => ' Title ', 'body' => "\nthe body"],
		]);

		self::assertSame("=== Title ===\nthe body", $body);
	}

	/*
	 * The include of the files of the wiki
	 */

	public function test_file_of_wiki_is_included_into_a_buffer(): void
	{
		$directory = $this->temporary_directory('include');

		file_put_contents($directory . '/hello.php', "<?php\necho 'hello';\n");

		self::assertSame(
			'hello',
			$this->engine->include_buffered('hello.php', '', '', $directory)
		);
	}

	public function test_file_that_does_not_exist_is_an_error(): void
	{
		$message = $this->engine->include_buffered(
			'nosuchfile.php',
			'the file of the wiki is not there',
			'',
			$this->temporary_directory('include')
		);

		self::assertStringContainsString('the file of the wiki is not there', (string) $message);
	}

	public function test_buffer_of_file_is_closed_when_file_fails(): void
	{
		$directory = $this->temporary_directory('include');

		file_put_contents(
			$directory . '/leaky.php',
			"<?php\nob_start();\necho 'the half of the answer';\n" .
			"throw new RuntimeException('the file of the plugin fails');\n"
		);

		$level = ob_get_level();

		try {
			$this->engine->include_buffered('leaky.php', '', '', $directory);

			self::fail('The file of the plugin did not fail.');
		}
		catch (RuntimeException $exception) {
			self::assertSame('the file of the plugin fails', $exception->getMessage());
		}

		self::assertSame(
			$level,
			ob_get_level(),
			'The core left the buffer of the file of the plugin behind.'
		);
	}

	/*
	 * The helpers of the tests
	 */

	/**
	 * A wiki whose engine replaces the include of the core.
	 */
	private function legacy_wiki(): TestWiki
	{
		$wiki = new TestWiki(LegacyIncludeEngine::class);

		$wiki->engine->method = 'show';
		$wiki->engine->set_language('en', true);

		return $wiki;
	}
}
