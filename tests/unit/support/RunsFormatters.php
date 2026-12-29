<?php

declare(strict_types=1);

/**
 * Runs the formatters of the wiki in the unit tests.
 *
 * A formatter is a script that expects the engine as `$this`, the text in
 * `$text` and the options in `$options`. The helper runs such a script the
 * same way `Wacko::include_buffered()` does and returns its output.
 */
trait RunsFormatters
{
	/**
	 * Run a formatter script and return its output.
	 *
	 * @param Wacko             $engine    The engine of the wiki.
	 * @param string            $formatter The name of the formatter, without the path.
	 * @param string            $text      The text that the formatter formats.
	 * @param array<string, mixed> $options The options of the formatter.
	 */
	protected function run_formatter(
		Wacko $engine,
		string $formatter,
		string $text,
		array $options = []
	): string {
		$file = Ut::join_path(FORMATTER_DIR, $formatter . '.php');

		self::assertFileExists($file, 'The formatter ' . $formatter . ' of the wiki does not exist.');

		$runner = function (string $text, array $options) use ($file): string {
			ob_start();
			$buffer_level = ob_get_level();

			try {
				$returned = include $file;

				// The same rule as Wacko::include_buffered(): a formatter that
				// returns its result does not need the output buffer, the
				// buffer is only read when the formatter wrote something of
				// its own.
				if (ob_get_level() === $buffer_level
					&& ob_get_length() === 0
					&& is_string($returned))
				{
					$output = $returned;
				}
				else
				{
					$output = (string) ob_get_contents();
				}
			}
			finally {
				ob_end_clean();
			}

			return $output;
		};

		return $runner->call($engine, $text, $options);
	}

	/**
	 * Run a formatter through the engine of the wiki.
	 *
	 * The engine reads the formatter from its directory, it applies the
	 * typografica to the result of the wacko formatter and it resolves the
	 * templates of the formatters.
	 *
	 * @param array<string, mixed> $options The options of the formatter.
	 */
	protected function format_with(Wacko $engine, string $formatter, string $text, array $options = []): string
	{
		return $engine->format($text, $formatter, $options);
	}
}
