<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the core of the wiki: the additions of the answer.
 *
 * The actions and the modules of the administration add their own style and
 * their own script to the answer of the wiki (`add_html()`). The theme of the
 * wiki reads the additions of the head and of the foot
 * (`get_html_addition()`), the core gives every script of the answer the
 * nonce of the wiki (`apply_csp_nonce()`).
 */
final class CoreHtmlTest extends CoreTestCase
{
	public function test_addition_of_head_is_empty_at_beginning(): void
	{
		self::assertSame('', $this->engine->get_html_addition('header'));
	}

	public function test_text_is_added_to_section(): void
	{
		$this->engine->add_html('header', '<style>p { color: red; }</style>');

		self::assertSame(
			'<style>p { color: red; }</style>',
			$this->engine->get_html_addition('header')
		);
	}

	public function test_same_text_is_not_added_twice(): void
	{
		$this->engine->add_html('header', '<style>p { color: red; }</style>');
		$this->engine->add_html('header', '<style>p { color: red; }</style>');

		self::assertSame(
			'<style>p { color: red; }</style>',
			$this->engine->get_html_addition('header'),
			'The core added the same text twice.'
		);
	}

	public function test_sections_of_addition_are_kept_apart(): void
	{
		$this->engine->add_html('header', '<style>p { color: red; }</style>');
		$this->engine->add_html('footer', '<script src="/js/utils/clipboard.js" defer></script>');

		self::assertSame(
			'<style>p { color: red; }</style>',
			$this->engine->get_html_addition('header')
		);
		self::assertSame(
			'<script src="/js/utils/clipboard.js" defer></script>',
			$this->engine->get_html_addition('footer')
		);
	}

	public function test_script_of_addition_gets_nonce_of_wiki(): void
	{
		$this->engine->db->csp_nonce = ' nonce="the-nonce"';
		$this->engine->add_html('footer', '<script src="/js/utils/clipboard.js" defer></script>');

		self::assertSame(
			'<script src="/js/utils/clipboard.js" defer nonce="the-nonce"></script>',
			$this->engine->get_html_addition('footer')
		);
	}

	public function test_script_that_has_a_nonce_keeps_it(): void
	{
		$this->engine->db->csp_nonce = ' nonce="the-nonce"';
		$this->engine->add_html(
			'footer',
			'<script src="/js/utils/clipboard.js" nonce="the-other-nonce" defer></script>'
		);

		self::assertSame(
			'<script src="/js/utils/clipboard.js" nonce="the-other-nonce" defer></script>',
			$this->engine->get_html_addition('footer')
		);
	}

	public function test_text_without_a_script_has_no_nonce(): void
	{
		$this->engine->db->csp_nonce = ' nonce="the-nonce"';
		$this->engine->add_html('header', '<style>p { color: red; }</style>');

		self::assertSame(
			'<style>p { color: red; }</style>',
			$this->engine->get_html_addition('header')
		);
	}

	public function test_script_of_clipboard_is_added_to_foot(): void
	{
		$this->engine->copy_to_clipboard();

		self::assertSame(
			'<script src="/js/utils/clipboard.js" defer></script>',
			$this->engine->get_html_addition('footer')
		);
	}
}
