<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the WackoWiki name model.
 *
 * The page tag and the user name are the two names of the wiki: the page tag
 * appears in every URL and in every file name, the user name identifies an
 * account. Both are sanitized before they are stored, so the rules below
 * decide which URLs exist and which names an account may have.
 *
 * The expected messages mirror src/lang/wacko.en.php, the engine loads the
 * real message set instead of a stub.
 */
final class PageNameTest extends UnitTestCase
{
	use CreatesWackoEngine;

	private const MESSAGE_INVALID_WIKI_NAME = 'Chosen name is invalid';

	private const MESSAGE_RESERVED_NAMESPACE =
		'You can\'t use <code>%s</code> as the start of the address as it\'s a reserved namespace.';

	private const MESSAGE_MUST_BE_WIKINAME =
		'User name must be <a href="https://wackowiki.org/doc/Doc/English/WikiName" target="_blank">WikiName</a> formatted! ';

	public static function page_tag_cases(): iterable
	{
		yield 'plain tag' => ['Simple', 'Simple'];
		yield 'lower case is kept' => ['simple', 'simple'];
		yield 'cluster is kept' => ['Wiki/Sub/Page', 'Wiki/Sub/Page'];
		yield 'spaces are removed' => ['Page With Spaces', 'PageWithSpaces'];
		yield 'tabs and newlines are removed' => ["tab\tand\nnewline", 'tabandnewline'];
		yield 'leading slash is removed' => ['/leading', 'leading'];
		yield 'trailing slash is removed' => ['trailing/', 'trailing'];
		yield 'repeated slashes are collapsed' => ['multi//slash', 'multi/slash'];
		yield 'invalid characters are removed' => ['bad!@#$%^&*()chars', 'badchars'];
		yield 'single dot is kept' => ['dot.tag', 'dot.tag'];
		yield 'single hyphen is kept' => ['hy-phen', 'hy-phen'];
		yield 'version like segment is kept' => ['6.1/details', '6.1/details'];
		yield 'leading dot is removed' => ['.leading', 'leading'];
		yield 'trailing dot is removed' => ['trailing.', 'trailing'];
		yield 'leading hyphen is removed' => ['-leading', 'leading'];
		yield 'trailing hyphen is removed' => ['trailing-', 'trailing'];
		yield 'repeated dots are collapsed' => ['..double..dot..', 'double.dot'];
		yield 'repeated hyphens are collapsed' => ['--double--hyphen--', 'double-hyphen'];
		yield 'dot hyphen combination is removed' => ['a.-b', 'ab'];
		yield 'hyphen dot combination is removed' => ['a-.b', 'ab'];
		yield 'parent directory is removed' => ['../etc/passwd', 'etc/passwd'];
		yield 'only dots is empty' => ['....', ''];
		yield 'only slashes is empty' => ['///', ''];
		yield 'only a dot is empty' => ['.', ''];
		yield 'empty stays empty' => ['', ''];
	}

	#[DataProvider('page_tag_cases')]
	public function test_sanitize_page_tag(string $input, string $expected): void
	{
		$engine = $this->create_engine();
		$tag = $input;

		$engine->sanitize_page_tag($tag);

		self::assertSame($expected, $tag);
	}

	public function test_sanitize_page_tag_normalizes_unicode(): void
	{
		$engine = $this->create_engine();
		$tag = "Cafe\xCC\x81";

		$engine->sanitize_page_tag($tag);

		self::assertSame("Caf\xC3\xA9", $tag);
	}

	public function test_sanitize_new_page_tag_accepts_a_valid_tag(): void
	{
		$engine = $this->create_engine();
		$tag = 'Wiki/Sub Page';

		self::assertNull($engine->sanitize_new_page_tag($tag));
		self::assertSame('Wiki/SubPage', $tag);
	}

	public function test_sanitize_new_page_tag_rejects_an_empty_tag(): void
	{
		$engine = $this->create_engine();
		$tag = '';

		self::assertSame(self::MESSAGE_INVALID_WIKI_NAME, $engine->sanitize_new_page_tag($tag));
	}

	public function test_sanitize_new_page_tag_rejects_a_reserved_namespace(): void
	{
		$engine = $this->create_engine();

		foreach (['file', 'image', 'js', 'theme', 'xml'] as $reserved)
		{
			$tag = $reserved . '/Page';

			self::assertSame(
				sprintf(self::MESSAGE_RESERVED_NAMESPACE, $reserved . '/'),
				$engine->sanitize_new_page_tag($tag)
			);
		}
	}

	public function test_sanitize_new_page_tag_rejects_reserved_namespace_itself(): void
	{
		$engine = $this->create_engine();
		$tag = 'xml';

		self::assertSame(
			sprintf(self::MESSAGE_RESERVED_NAMESPACE, 'xml'),
			$engine->sanitize_new_page_tag($tag)
		);
	}

	/*
	 * The length of the name of a page
	 */

	public function test_sanitize_new_page_tag_rejects_a_name_that_is_too_long(): void
	{
		// The name of a page is the name of the address of the page: a
		// name that is too long makes an address that the servers and the
		// browsers cannot handle.
		$engine = $this->create_engine(['max_tag_length_hard' => 10]);
		$tag = 'WikiNameThatIsTooLong';

		self::assertSame(
			'The name of the page is too long: it has 21 characters, the wiki allows at most 10. ' .
				'The wiki did not accept the name.',
			$engine->sanitize_new_page_tag($tag)
		);
	}

	public function test_sanitize_new_page_tag_accepts_a_name_at_hard_limit(): void
	{
		$engine = $this->create_engine(['max_tag_length_hard' => 10]);
		$tag = 'WikiNameOf';

		self::assertNull($engine->sanitize_new_page_tag($tag));
	}

	public function test_name_of_a_page_that_is_too_long_is_warned_about(): void
	{
		$engine = $this->create_engine(['max_tag_length' => 10]);

		self::assertNull($engine->check_page_tag_length_warning('ShortName'));
		self::assertSame(
			'The name of the page is long: it has 21 characters, the wiki recommends at most 10. ' .
				'The address of the page may be too long for some servers and browsers.',
			$engine->check_page_tag_length_warning('WikiNameThatIsTooLong')
		);
	}

	public function test_address_of_a_page_that_is_too_long_is_warned_about(): void
	{
		// The name of the page is short, but it needs more space in the
		// address of the page than the wiki reserves for it.
		$engine = $this->create_engine(['max_url_reserve' => 10]);

		self::assertNull($engine->check_page_tag_length_warning('WikiName'));
		self::assertSame(
			'The name of the page is long: it takes 18 characters of the address of the page, ' .
				'the wiki reserves 10. The address of the page may be too long for some servers and browsers.',
			$engine->check_page_tag_length_warning('Wiki Page Name')
		);
	}

	public function test_name_of_a_page_is_not_warned_about_when_wiki_has_no_limit(): void
	{
		$engine = $this->create_engine([
			'max_tag_length'		=> 0,
			'max_tag_length_hard'	=> 0,
			'max_url_reserve'		=> 0,
		]);

		self::assertNull($engine->check_page_tag_length('WikiNameThatIsTooLong'));
		self::assertNull($engine->check_page_tag_length_warning('WikiNameThatIsTooLong'));
	}

	public function test_sanitize_username_removes_whitespace_and_forbidden_characters(): void
	{
		$engine = $this->create_engine();

		self::assertSame('JohnDoe', $engine->sanitize_username('John Doe'));
		self::assertSame('OBrien', $engine->sanitize_username("O'Brien"));
		self::assertSame('abcd', $engine->sanitize_username('a.b-c_d'));
		self::assertSame('user', $engine->sanitize_username(' user '));
		self::assertSame('JohnDoe', $engine->sanitize_username('John/Doe'));
		self::assertSame('JohnDoe', $engine->sanitize_username('John\\Doe'));
	}

	public function test_sanitize_username_keeps_unicode_letters(): void
	{
		$engine = $this->create_engine();

		self::assertSame('Ünïcode', $engine->sanitize_username('Ünïcode'));
	}

	public function test_sanitize_username_normalizes_unicode(): void
	{
		$engine = $this->create_engine();

		self::assertSame("Caf\xC3\xA9", $engine->sanitize_username("Cafe\xCC\x81"));
	}

	public function test_is_wiki_name_requires_an_upper_case_lower_case_upper_case_sequence(): void
	{
		$engine = $this->create_engine();

		self::assertTrue((bool) $engine->is_wiki_name('WikiName'));
		self::assertTrue((bool) $engine->is_wiki_name('Wiki1'));
		self::assertTrue((bool) $engine->is_wiki_name('Wikiped1a'));
		self::assertFalse((bool) $engine->is_wiki_name('wikiName'));
		self::assertFalse((bool) $engine->is_wiki_name('Wiki'));
		self::assertFalse((bool) $engine->is_wiki_name('1Wiki'));
		self::assertFalse((bool) $engine->is_wiki_name('Wiki Name'));
	}

	public function test_validate_username_accepts_a_valid_name(): void
	{
		$engine = $this->create_engine();

		self::assertNull($engine->validate_username('WikiName'));
	}

	public function test_validate_username_rejects_a_name_that_is_no_wiki_name(): void
	{
		$engine = $this->create_engine();

		self::assertSame(self::MESSAGE_MUST_BE_WIKINAME, $engine->validate_username('wikiName'));
		self::assertSame(self::MESSAGE_MUST_BE_WIKINAME, $engine->validate_username('Wiki'));
		self::assertSame(self::MESSAGE_MUST_BE_WIKINAME, $engine->validate_username('Wiki Name'));
	}

	public function test_validate_username_rejects_a_name_that_is_too_short(): void
	{
		$engine = $this->create_engine(['username_chars_min' => 5]);

		self::assertSame(
			'The Username is too short, a minimum of 5 characters is required. ',
			$engine->validate_username('Ab1')
		);
	}

	public function test_validate_username_rejects_a_name_that_is_too_long(): void
	{
		$engine = $this->create_engine(['username_chars_max' => 10]);

		self::assertSame(
			'The Username is too long, a maximum of 10 characters is allowed. ',
			$engine->validate_username('AbcdefGhijK')
		);
	}

	public function test_validate_username_accepts_a_name_at_length_limits(): void
	{
		$engine = $this->create_engine(['username_chars_min' => 3, 'username_chars_max' => 10]);

		self::assertNull($engine->validate_username('Ab1'));
		self::assertNull($engine->validate_username('AbcdefGhij'));
	}

	public function test_validate_username_rejects_an_already_used_name(): void
	{
		$engine = $this->create_engine();
		$this->database->existing_users = ['TakenName'];

		self::assertSame(
			'This username is already registered. Please choose another.',
			$engine->validate_username('TakenName')
		);
	}

	public function test_validate_username_accepts_an_already_used_name_when_it_is_not_created(): void
	{
		$engine = $this->create_engine();
		$this->database->existing_users = ['TakenName'];

		self::assertNull($engine->validate_username('TakenName', false));
	}

	public function test_no_break_space_constant_is_a_no_break_space(): void
	{
		self::assertSame("\u{00A0}", NBSP);
	}

	public function test_add_nbsps_separates_wiki_words(): void
	{
		$engine = $this->create_engine();

		self::assertSame('Wiki' . NBSP . 'Name', $engine->add_nbsps('WikiName'));
		self::assertSame('Wiki' . NBSP . 'Name' . NBSP . '2', $engine->add_nbsps('WikiName2'));
		self::assertSame('ABC', $engine->add_nbsps('ABC'));
	}

	public function test_add_nbsps_inserts_a_no_break_space(): void
	{
		$engine = $this->create_engine();

		// The separator must not break the word across two lines.
		self::assertStringNotContainsString(' ', $engine->add_nbsps('WikiName'));
		self::assertStringContainsString("\u{00A0}", $engine->add_nbsps('WikiName'));
	}

	public function test_add_nbsps_keeps_spaces_of_text(): void
	{
		$engine = $this->create_engine();

		// Only the separators that the function inserts itself are cleaned up.
		self::assertSame('A B C', $engine->add_nbsps('A B C'));
		self::assertSame('Wiki Name', $engine->add_nbsps('Wiki Name'));
	}

	public function test_add_spaces_title_converts_separators_back_to_spaces(): void
	{
		$engine = $this->create_engine();

		self::assertSame('Wiki Name', $engine->add_spaces_title('WikiName'));
		self::assertSame('Wiki Name 2', $engine->add_spaces_title('WikiName2'));
		self::assertSame('A B C', $engine->add_spaces_title('A B C'));
	}
}
