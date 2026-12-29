<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

if (!defined('CACHE_TEMPLATE_DIR'))
{
	define('CACHE_TEMPLATE_DIR', XML_DIR . '/template-cache-' . getmypid());
}

if (!defined('THEME_DIR'))
{
	define('THEME_DIR', XML_DIR . '/themes');
}

if (!defined('HANDLER_DIR'))
{
	define('HANDLER_DIR', XML_DIR . '/handlers');
}

if (!defined('ADD_NO_DIV'))
{
	define('ADD_NO_DIV', '*');
}

if (!is_dir(CACHE_TEMPLATE_DIR))
{
	mkdir(CACHE_TEMPLATE_DIR, 0700, true);
}

final class legacy_scope_database
{
	public string $table_prefix = 'w_';
}

final class legacy_scope_http
{
	public regression_session $sess;

	public function __construct()
	{
		$this->sess = new regression_session();
	}
}

final class legacy_scope_engine extends Wacko
{
	public function __construct(legacy_scope_database $database, legacy_scope_http $http)
	{
		$this->db = $database;
		$this->http = $http;
		$this->sess = $http->sess;
		$this->prefix = $database->table_prefix;
	}
}

final class legacy_override_engine extends Wacko
{
	public array $calls = [];

	public function __construct(legacy_scope_database $database, legacy_scope_http $http)
	{
		$this->db = $database;
		$this->http = $http;
		$this->sess = $http->sess;
		$this->prefix = $database->table_prefix;
		$this->method = 'show';
		$this->tag = 'Page';
	}

	public function method(string $method): string
	{
		$this->calls[] = 'method';
		echo 'method-direct;';

		return 'METHOD';
	}

	public function theme_template(string $section, string $mod = ''): string
	{
		$this->calls[] = 'theme:' . $section;
		echo $section . '-direct;';

		return strtoupper($section);
	}
}

final class throwing_method_engine extends Wacko
{
	public function __construct(legacy_scope_database $database, legacy_scope_http $http)
	{
		$this->db = $database;
		$this->http = $http;
		$this->sess = $http->sess;
		$this->prefix = $database->table_prefix;
		$this->method = 'show';
		$this->tag = 'Page';
		$this->current_context = 2;
		$this->context[2] = 'previous';
	}

	public function method(string $method): string
	{
		throw new RuntimeException('method failure');
	}
}

final class LegacyResponseTest extends RegressionTestCase
{
	private function invoke_protected(Wacko $engine, string $method, array $arguments = []): mixed
	{
		$reflection = new ReflectionMethod(Wacko::class, $method);

		return $reflection->invokeArgs($engine, $arguments);
	}

	private function include_fixture(legacy_scope_engine $engine, string $fixture, array $variables): string
	{
		set_error_handler(static fn (): bool => true);

		try {
			return (string) $engine->include_buffered(
				$fixture,
				'',
				$variables,
				dirname(__DIR__) . '/fixtures/include_scope'
			);
		}
		finally {
			restore_error_handler();
		}
	}

	public function test_include_buffered_preserves_legacy_variable_scope(): void
	{
		$database = new legacy_scope_database();
		$http = new legacy_scope_http();
		$engine = new legacy_scope_engine($database, $http);
		$variables = [
			'plugin_value' => 'visible',
			'spool' => 'visible',
			'segments' => 'visible',
			'template' => 'visible',
			'output' => 'visible',
			'spare' => 'visible',
			'__filename' => 'plugin-filename',
		];

		$output = $this->include_fixture($engine, 'no_template.php', $variables);

		self::assertStringContainsString('plugin=visible', $output);
		self::assertStringContainsString('spool=visible', $output);
		self::assertStringContainsString('segments=visible', $output);
		self::assertStringContainsString('template=visible', $output);
		self::assertStringContainsString('output=visible', $output);
		self::assertStringContainsString('spare=visible', $output);
		self::assertStringContainsString('filename=no_template.php', $output);
		self::assertStringContainsString('|tail=', $output);
	}

	public function test_extracted_template_does_not_replace_real_companion_template(): void
	{
		$database = new legacy_scope_database();
		$http = new legacy_scope_http();
		$engine = new legacy_scope_engine($database, $http);
		$variables = ['tpl' => 'plugin-template'];

		$missing_output = $this->include_fixture($engine, 'no_template.php', $variables);
		self::assertStringContainsString('plugin-template', $missing_output);

		$output = $this->include_fixture($engine, 'templated.php', $variables);

		self::assertStringContainsString('TEMPLATE', $output);
		self::assertStringNotContainsString('plugin-template', $output);
		self::assertStringContainsString('tpl=object', $output);
	}

	public function test_response_path_preserves_call_and_byte_order(): void
	{
		$database = new legacy_scope_database();
		$http = new legacy_scope_http();
		$engine = new legacy_override_engine($database, $http);
		$base_output_level = ob_get_level();
		ob_start();

		try {
			$this->invoke_protected($engine, 'render_page_response', ['']);
			$output = ob_get_contents();
		}
		finally {
			while (ob_get_level() > $base_output_level)
			{
				@ob_end_clean();
			}
		}

		self::assertSame(
			['method', 'theme:header', 'theme:footer'],
			$engine->calls
		);
		self::assertSame(
			'method-direct;header-direct;footer-direct;HEADERMETHODFOOTER',
			$output === false ? '' : $output
		);
		self::assertSame(0, $engine->current_context);
	}

	public function test_method_failure_restores_page_context(): void
	{
		$database = new legacy_scope_database();
		$http = new legacy_scope_http();
		$engine = new throwing_method_engine($database, $http);

		try {
			$this->invoke_protected($engine, 'render_page_response', ['']);
			self::fail('The method failure was not propagated.');
		}
		catch (RuntimeException $exception) {
			self::assertSame('method failure', $exception->getMessage());
		}

		self::assertSame(2, $engine->current_context);
		self::assertSame('previous', $engine->context[2] ?? null);
	}
}
