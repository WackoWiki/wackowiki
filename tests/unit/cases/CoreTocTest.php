<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the table of the contents.
 *
 * The wiki knows the headings and the paragraphs of a page: it keeps them in
 * the table of the contents of the page (`set_toc_array()`), it reads the
 * table of a page (`build_toc()`) and it puts the numbers of the table into
 * the body of the page (`numerate_toc()` and its two callbacks
 * `numerate_toc_callback_toc()` and `numerate_toc_callback_p()`).
 *
 * The core must not end the request with an error: the table of the contents
 * may name a page that does not exist, the visitor may ask for a style of the
 * paragraphs that the wiki does not know and the body of the page may hold a
 * paragraph that the table does not know.
 */
final class CoreTocTest extends CoreTestCase
{
	/*
	 * The table of the contents of the body
	 */

	public function test_entries_of_table_are_written_into_body(): void
	{
		$this->engine->set_toc_array([
			['h2-1', 'First heading', 2],
			['h2-2', 'Second heading', 3],
		]);

		self::assertSame(
			'h2-1<h-item>First heading<h-item>2<h-end>' . "\n" .
			'h2-2<h-item>Second heading<h-item>3<h-end>' . "\n",
			$this->engine->body_toc
		);
	}

	public function test_table_of_page_holds_its_headings_and_its_paragraphs(): void
	{
		$this->show_page('TestPage');

		$toc = $this->engine->build_toc('TestPage', 2, 6, '');

		self::assertCount(3, $toc);
		self::assertSame('first-heading', $toc[0][0]);
		self::assertSame('First heading', $toc[0][1]);
		self::assertSame('2', $toc[0][2]);
		self::assertSame('second-heading', $toc[1][0]);
		self::assertSame('first-paragraph', $toc[2][0]);
		self::assertSame(IS_PARAGRAPH, (int) $toc[2][2]);
	}

	public function test_headings_that_are_not_in_range_are_not_in_table(): void
	{
		$this->show_page('TestPage');

		$toc = $this->engine->build_toc('TestPage', 3, 6, '');

		self::assertCount(2, $toc);
		self::assertSame('second-heading', $toc[0][0]);
		self::assertSame('first-paragraph', $toc[1][0]);
	}

	public function test_table_of_page_is_built_only_once(): void
	{
		$this->show_page('TestPage');

		$first = $this->engine->build_toc('TestPage', 2, 6, '');
		$second = $this->engine->build_toc('TestPage', 2, 6, '');

		self::assertSame($first, $second);
	}

	public function test_table_of_page_that_does_not_exist_is_empty(): void
	{
		$this->show_page('TestPage');

		self::assertSame(
			[],
			$this->engine->build_toc('NoSuchPage', 2, 6),
			'The core built a table of the contents of a page that does not exist.'
		);
	}

	public function test_table_of_page_is_built_outside_of_a_page_of_request(): void
	{
		// The core may build the table of the contents outside of a page of
		// the request: there is no name of the page then.
		$this->engine->page = [];
		$this->engine->tag = '';

		$toc = $this->engine->build_toc('TestPage', 2, 6);

		self::assertCount(3, $toc);
	}

	/*
	 * The numbers of the body
	 */

	public function test_body_is_not_changed_without_action_of_table(): void
	{
		$html = '<h1 id="h2-1" class="heading">Title<a class="self-link" href="#h2-1"></a></h1>';

		self::assertSame(
			$html,
			$this->engine->numerate_toc($html),
			'The core numbered the body without the action of the table.'
		);
	}

	public function test_headings_of_body_are_numbered_with_table_of_contents(): void
	{
		$this->engine->post_wacko_toc = [
			['h2-1', 'First heading', 2, '', '', '', 1],
		];
		$this->engine->post_wacko_action = ['toc' => 1];

		$html = $this->engine->numerate_toc(
			'<h1 id="h2-1" class="heading">Old title<a class="self-link" href="#h2-1"></a></h1>'
		);

		self::assertSame(
			'<h1 id="h2-1" class="heading">First heading<a class="self-link" href="#h2-1"></a></h1>',
			$html
		);
	}

	public function test_paragraphs_of_body_are_numbered(): void
	{
		$this->number_paragraphs('before');

		$html = $this->engine->numerate_toc('<p id="p2-1" class="auto">the text</p>');

		self::assertSame(
			'<p id=p2-1 class="auto"><span class="pmark">[<a href="#p2-1">03</a>]</span><br>the text</p>',
			$html
		);
	}

	public function test_style_of_paragraphs_that_wiki_does_not_know_is_style_of_wiki(): void
	{
		$this->number_paragraphs('nosuchstyle');

		$html = $this->engine->numerate_toc('<p id="p2-1" class="auto">the text</p>');

		self::assertSame(
			'<p id=p2-1 class="auto"><span class="pmark">[<a href="#p2-1">03</a>]</span><br>the text</p>',
			$html,
			'The core did not use the style of the wiki.'
		);
	}

	public function test_paragraph_that_table_does_not_know_has_no_number(): void
	{
		$this->number_paragraphs('before');

		// The table of the contents does not know the paragraph: the core
		// must not end the request with an error.
		$this->engine->post_wacko_toc = [];

		$html = $this->engine->numerate_toc('<p id="p2-1" class="auto">the text</p>');

		self::assertStringContainsString('the text', $html);
		self::assertStringContainsString('href="#p2-1"', $html);
		self::assertStringNotContainsString('03', $html);
	}

	public function test_body_is_not_changed_when_table_is_not_there(): void
	{
		// The action of the table is set, the table itself is not there: the
		// core must not read the table that is not there.
		$this->engine->post_wacko_action = ['toc' => 1];
		$this->engine->post_wacko_toc = null;

		$html = '<h1 id="h2-1" class="heading">Title<a class="self-link" href="#h2-1"></a></h1>';

		self::assertSame($html, $this->engine->numerate_toc($html));
	}

	/*
	 * The helpers of the tests
	 */

	/**
	 * Prepare the table of the contents of a page with one paragraph.
	 *
	 * @param string $style The style of the paragraphs.
	 */
	private function number_paragraphs(string $style): void
	{
		$this->engine->post_wacko_toc = [
			['p2-1', '(p)', IS_PARAGRAPH, '', '', '', 1],
		];

		// The number of the paragraph is the field 66 of the entry of the
		// table: the action of the paragraphs writes it there.
		$this->engine->post_wacko_toc[0][66] = 3;

		$this->engine->post_wacko_action = ['p' => $style];
		$this->engine->post_wacko_maxp = 12;
	}
}
