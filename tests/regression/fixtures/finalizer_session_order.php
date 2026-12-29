<?php

declare(strict_types=1);

define('IN_WACKO', 'wacko-regression-finalizer-session-order');
define('COOKIE_SAMESITE', 'Lax');

if (!function_exists('mem_trace'))
{
	function mem_trace(string $label, string $stage = ''): void
	{
	}
}

final class Ut
{
	public static function rand(int $min, int $max): int
	{
		return $max;
	}
}

require_once dirname(__DIR__, 3) . '/src/class/session.php';

final class finalizer_real_session extends Session
{
	public function write_close()
	{
		finalizer_session_order_record('session');
		parent::write_close();
	}

	protected function store_gc(): int
	{
		return 0;
	}
}

function finalizer_session_order_record(string $event): void
{
	$marker = getenv('WACKO_FINALIZER_MARKER');

	if ($marker)
	{
		file_put_contents($marker, $event . "\n", FILE_APPEND | LOCK_EX);
	}
}

final class Diag
{
	public static function full_disclosure($config, $http, $engine, $cwd): void
	{
		finalizer_session_order_record('diagnostic');
	}

	public static function get_debug_console_html(): string
	{
		finalizer_session_order_record('console');
		return '';
	}
}

require dirname(__DIR__, 3) . '/src/class/response_layer.php';

final class finalizer_session_order_http implements ResponseLayer
{
	public string $method = 'show';

	public function document_end(): string
	{
		return "\n</body>\n</html>";
	}

	public function store_cache(): void
	{
		finalizer_session_order_record('cache');
	}

	public function finalize_response(): void
	{
		finalizer_session_order_record('final');
	}

	public function is_xml_response(): bool
	{
		return str_contains($this->method, '.xml');
	}

	public function is_cacheable_response(): bool
	{
		return false;
	}

	public function user_agent_language(): string
	{
		return 'en';
	}

	public function request_method(): ?string
	{
		return $this->method;
	}

	public function client_ip(): string
	{
		return '192.0.2.1';
	}
}

$session = new finalizer_real_session();
$db = [];
$http = new finalizer_session_order_http();
$engine = new stdClass();

ob_start();
echo 'response body';

require dirname(__DIR__, 3) . '/src/class/response_finalizer.php';

$finalizer = new ResponseFinalizer($db, $http, $engine, (string) getcwd());

register_shutdown_function([$finalizer, 'finalize']);
