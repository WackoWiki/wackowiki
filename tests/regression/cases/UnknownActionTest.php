<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

if (!defined('ACTION_DIR'))
{
	define('ACTION_DIR', 'action');
}

final class unknown_action_database
{
	public string $table_prefix = 'w_';
	public bool $multilanguage = false;
}

final class unknown_action_http
{
	public regression_session $sess;

	public function __construct()
	{
		$this->sess = new regression_session();
	}

	public function no_cache($cache = true): void
	{
	}
}

final class unknown_action_engine extends Wacko
{
	public array $includes = [];

	public function include_buffered(string $__filename, string $__notfound = '', array|string $__vars = '', string $__path = ''): string|false
	{
		$this->includes[] = [$__filename, $__notfound, $__vars, $__path];

		return $__notfound;
	}
}

final class UnknownActionTest extends RegressionTestCase
{
	public function test_unknown_action_uses_established_include_path(): void
	{
		$database = new unknown_action_database();
		$http = new unknown_action_http();
		$engine = new unknown_action_engine($database, $http);
		$engine->resource = ['UnknownAction' => 'Unknown action'];

		$output = $engine->action('MissingAction');

		self::assertSame(
			'<em>Unknown action <code>missingaction</code></em>',
			$output
		);
		self::assertSame(
			[[
				'missingaction.php',
				'<em>Unknown action <code>missingaction</code></em>',
				[],
				'action',
			]],
			$engine->includes
		);
	}
}
