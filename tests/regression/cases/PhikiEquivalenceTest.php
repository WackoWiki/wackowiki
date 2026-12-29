<?php

declare(strict_types=1);

use Phiki\Grammar\Grammar;
use Phiki\Phiki;
use Phiki\Theme\Theme;

require_once dirname(__DIR__) . '/support/bootstrap.php';

final class phiki_formatter_fixture
{
	public function render(string $text, array $options): string
	{
		$tpl = new regression_template();
		require dirname(__DIR__, 3) . '/src/formatter/highlight/hl.php';

		return (string) $tpl->values['text'];
	}
}

function render_phiki_reference(string $text, bool $line_numbers = false, int $start_line = 1): string
{
	$phiki = new Phiki();
	$result = $phiki->codeToHtml(
		code: $text,
		grammar: Grammar::Php,
		theme: [
			'light' => Theme::GithubLight,
			'dark' => Theme::GithubDark,
		]
	);

	if ($line_numbers)
	{
		$result = $result
			->withGutter()
			->startingLine($start_line);
	}

	return $result->toString();
}

final class PhikiEquivalenceTest extends RegressionTestCase
{
	private const MULTILINE = <<<'PHP'
<?php
function greet(string $name): string
{
    /* This block comment
       deliberately spans multiple lines. */
    return "hello {$name}";
}
PHP;

	private const PLAIN = <<<'PHP'
<?php
$total = 0;
foreach ($items as $item) {
    $total += $item['price'];
}
PHP;

	protected function setUp(): void
	{
		parent::setUp();

		$vendor_autoload = getenv('WACKO_VENDOR_DIR');

		if ($vendor_autoload)
		{
			$vendor_autoload = rtrim($vendor_autoload, '/') . '/autoload.php';
		}
		else
		{
			$vendor_autoload = dirname(__DIR__, 3) . '/src/vendor/autoload.php';
		}

		if (!is_file($vendor_autoload))
		{
			self::markTestSkipped('The Phiki runtime dependency is not installed.');
		}

		require_once $vendor_autoload;
	}

	public function test_formatter_matches_phiki_for_multiline_block(): void
	{
		$fixture = new phiki_formatter_fixture();

		self::assertSame(
			render_phiki_reference(self::MULTILINE),
			$fixture->render(self::MULTILINE, ['_default' => 'php'])
		);
	}

	public function test_formatter_matches_phiki_for_regular_block(): void
	{
		$fixture = new phiki_formatter_fixture();

		self::assertSame(
			render_phiki_reference(self::PLAIN),
			$fixture->render(self::PLAIN, ['_default' => 'php'])
		);
	}

	public function test_rendering_another_block_does_not_change_next_output(): void
	{
		$fixture = new phiki_formatter_fixture();
		$expected = render_phiki_reference(self::MULTILINE);

		$fixture->render(self::PLAIN, ['_default' => 'php']);

		self::assertSame($expected, $fixture->render(self::MULTILINE, ['_default' => 'php']));
	}

	public function test_formatter_matches_phiki_with_line_numbers(): void
	{
		$fixture = new phiki_formatter_fixture();

		self::assertSame(
			render_phiki_reference(self::MULTILINE, true, 7),
			$fixture->render(self::MULTILINE, ['_default' => 'php', 'numbers' => true, 'start' => 7])
		);
	}
}
