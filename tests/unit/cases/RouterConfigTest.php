<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests of the configuration file of the router.
 *
 * The router reads its rules from `src/config/router.conf`. The rules hold
 * macros: `{page=**}` is a name that the file defines, `{method}` is a name
 * that the router builds from the handlers of the wiki. A macro that nobody
 * defines stays in the rule as it is: the rule then matches a text that
 * never occurs and the wiki does not find the page any more.
 */
final class RouterConfigTest extends UnitTestCase
{
	/**
	 * The directory of the sources of the wiki.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	/**
	 * The file with the rules of the router.
	 */
	private const CONFIG_FILE = self::SOURCE_DIR . '/config/router.conf';

	/*\f
	 * The macros of the rules
	 */

	public function test_every_macro_of_rules_is_defined(): void
	{
		$missing = array_values(array_diff($this->used_macros(), $this->defined_macros()));

		self::assertSame([], $missing, 'These macros of the rules of the router are not defined.');
	}

	public function test_method_of_wiki_is_a_macro_of_rules(): void
	{
		// The router builds the macro of the method from the handlers of
		// the wiki, the rules of the router use it.
		self::assertContains('method', $this->used_macros());
		self::assertContains('method', $this->defined_macros());
	}

	/*\f
	 * The rules of the router
	 */

	public function test_first_rule_of_router_has_a_regex(): void
	{
		$rules = $this->rules();

		self::assertNotSame('', $rules[0][0] ?? '', 'The first rule of the router must have a regex.');
	}

	/*\f
	 * The helpers
	 */

	/**
	 * The rules of the router: the regex, the actions and the line.
	 *
	 * @return array<int, array{0: string, 1: array<int, string>, 2: int}>
	 */
	private function rules(): array
	{
		$rules = [];
		$line_number = 0;

		foreach (file(self::CONFIG_FILE) ?: [] as $line)
		{
			$line_number++;

			// The comments of the file are not rules.
			$line = preg_replace('#//.*$#', '', $line);
			$line = trim($line);

			if ($line === '' || str_starts_with($line, 'define'))
			{
				continue;
			}

			// The rule continues on the next line when it begins with a
			// whitespace, the lines of the file are read one by one here,
			// the continuation is a rule of its own.
			$parts = preg_split('/\s+/', $line);

			$rules[] = [$parts[0] ?? '', $parts, $line_number];
		}

		return $rules;
	}

	/**
	 * The macros that the rules of the router define.
	 *
	 * @return array<int, string>
	 */
	private function defined_macros(): array
	{
		$macros = [];

		foreach (file(self::CONFIG_FILE) ?: [] as $line)
		{
			if (preg_match('/^\s*define\s*\{([^}\s]*)\}/', $line, $matches))
			{
				$macros[] = $matches[1];
			}
		}

		// The router builds the macro of the method from the handlers of
		// the wiki.
		$macros[] = 'method';

		sort($macros);

		return $macros;
	}

	/**
	 * The macros that the rules of the router use.
	 *
	 * @return array<int, string>
	 */
	private function used_macros(): array
	{
		$macros = [];

		foreach ($this->rules() as $rule)
		{
			if (!preg_match_all('/\{((\w+?)[:=])?([^}\d]*)\}/', $rule[0], $matches))
			{
				continue;
			}

			foreach ($matches[3] as $macro)
			{
				$macros[] = $macro;
			}
		}

		$macros = array_values(array_unique($macros));

		sort($macros);

		return $macros;
	}
}
