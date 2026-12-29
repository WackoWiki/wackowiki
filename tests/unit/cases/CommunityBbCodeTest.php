<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the formatter of the BBCode of the community.
 *
 * The community folder holds the extensions of the wiki: the formatter of
 * the BBCode is one of them. The class of the formatter is loaded by the
 * site itself, the test loads it the same way the formatter of the
 * community does.
 *
 * The class rewrites the markup of the BBCode into the markup of the wiki.
 * The test holds the markup of the wiki that every piece of the BBCode
 * becomes: the markup of the wiki is the contract between the formatter
 * and the pages that it renders.
 */
final class CommunityBbCodeTest extends UnitTestCase
{
	/**
	 * The class of the formatter of the BBCode.
	 */
	private BbCode $parser;

	protected function setUp(): void
	{
		parent::setUp();

		require_once dirname(__DIR__, 3) . '/community/formatter/class/bbcode.php';

		$this->parser = new BbCode();
	}

	public function test_bold_markup_of_bbcode_becomes_bold_markup_of_wiki(): void
	{
		self::assertSame('**bold**', $this->parser->rewrite('[b]bold[/b]'));
	}

	public function test_italic_markup_of_bbcode_becomes_italic_markup_of_wiki(): void
	{
		self::assertSame('//italic//', $this->parser->rewrite('[i]italic[/i]'));
	}

	public function test_underline_markup_of_bbcode_becomes_underline_markup_of_wiki(): void
	{
		self::assertSame('__underline__', $this->parser->rewrite('[u]underline[/u]'));
	}

	public function test_code_of_bbcode_is_not_rewritten(): void
	{
		self::assertSame("%%\nx < y\n%%", $this->parser->rewrite('[code]x < y[/code]'));
	}

	public function test_quote_of_bbcode_becomes_quote_of_wiki(): void
	{
		self::assertSame("<[ quoted\n ]>\n", $this->parser->rewrite('[quote]quoted[/quote]'));
	}

	public function test_url_of_bbcode_becomes_link_of_wiki(): void
	{
		self::assertSame('[[http://example.com link]]', $this->parser->rewrite('[url=http://example.com]link[/url]'));
	}

	public function test_colour_of_bbcode_becomes_colour_of_wiki(): void
	{
		// The colour of the markup is a number of the hexadecimal system: the
		// pattern of the class of the bbcode knew the POSIX class of the
		// hexadecimal digits, that PCRE does not know — the colour of the
		// markup was lost.
		self::assertSame('!!red!!', $this->parser->rewrite('[color=#ff0000]red[/color]'));
		self::assertSame('!!(grey)black!!', $this->parser->rewrite('[color=#000000]black[/color]'));
	}

	public function test_name_of_colour_of_bbcode_becomes_colour_of_wiki(): void
	{
		self::assertSame('!!(green)green!!', $this->parser->rewrite('[color=green]green[/color]'));
	}

	public function test_list_of_bbcode_becomes_list_of_wiki(): void
	{
		self::assertSame("  * one\n  * two\n\n", $this->parser->rewrite("[list]\n[*]one\n[*]two\n[/list]"));
	}

	public function test_text_without_markup_is_not_changed(): void
	{
		self::assertSame('plain text', $this->parser->rewrite('plain text'));
	}
}
