<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the context of the formatter of the engine.
 *
 * The engine compiles the body of a page with the context of that page: the
 * anchors of the headings and the entries of the table of contents belong to
 * the page they were built for. The context is restored when the body is
 * compiled.
 */
final class FormatterContextTest extends UnitTestCase
{
	use CreatesWackoEngine;

	public function test_context_of_formatter_is_set(): void
	{
		$engine = $this->create_engine();

		self::assertNull($engine->set_formatter_context(42));
		self::assertSame(42, $engine->formatter_page_id);
	}

	public function test_previous_context_is_returned(): void
	{
		$engine = $this->create_engine();

		$engine->set_formatter_context(42);
		$previous = $engine->set_formatter_context(43);

		self::assertSame(42, $previous);
	}

	public function test_context_of_formatter_is_restored(): void
	{
		$engine = $this->create_engine();

		$engine->set_formatter_context(42);
		$previous = $engine->set_formatter_context(43);

		$engine->reset_formatter_context($previous);

		self::assertSame(42, $engine->formatter_page_id);
	}

	public function test_context_of_formatter_is_not_removed(): void
	{
		// The action of the table of contents reads the property without
		// a check: the property must stay, it must not disappear.
		$engine = $this->create_engine();

		$engine->set_formatter_context(42);
		$engine->reset_formatter_context(null);

		self::assertNull($engine->formatter_page_id);
	}
}
