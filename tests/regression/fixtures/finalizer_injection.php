<?php

declare(strict_types=1);

define('IN_WACKO', 'wacko-regression-finalizer-injection');

if (!function_exists('mem_trace'))
{
	function mem_trace(string $label, string $stage = ''): void
	{
	}
}

final class Diag
{
	public static function full_disclosure($config, $http, $engine, $cwd): void
	{
	}

	public static function get_debug_console_html(): string
	{
		return '';
	}
}

require dirname(__DIR__, 3) . '/src/class/response_layer.php';

/**
 * The response layer of the request.
 *
 * The worker of the end of the request must use this layer: it is the one
 * that the caller hands over.
 */
final class finalizer_injection_http implements ResponseLayer
{
	public string $method = 'show';

	public function document_end(): string
	{
		return "\n</body>\n</html>";
	}

	public function store_cache(): void
	{
		$marker = getenv('WACKO_FINALIZER_MARKER');

		if ($marker)
		{
			file_put_contents($marker . '.cache', (string) ob_get_contents());
		}
	}

	public function finalize_response(): void
	{
		$marker = getenv('WACKO_FINALIZER_MARKER');

		if ($marker)
		{
			file_put_contents($marker . '.final', (string) ob_get_contents());
		}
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

/**
 * Another response layer, the one of the global scope of the process.
 *
 * The worker of the end of the request must not use this layer: it does not
 * belong to the request that the caller hands over.
 */
final class finalizer_injection_global_http implements ResponseLayer
{
	public string $method = 'show';

	public function document_end(): string
	{
		return "\nGLOBAL\n";
	}

	public function store_cache(): void
	{
		$marker = getenv('WACKO_FINALIZER_MARKER');

		if ($marker)
		{
			file_put_contents($marker . '.global', (string) ob_get_contents());
		}
	}

	public function finalize_response(): void
	{
		$marker = getenv('WACKO_FINALIZER_MARKER');

		if ($marker)
		{
			file_put_contents($marker . '.global-final', (string) ob_get_contents());
		}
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

/**
 * The objects of the request live in the scope of the function, not in the
 * global scope of the process.
 */
function finalizer_injection_build(): void
{
	$db = [];
	$http = new finalizer_injection_http();
	$engine = new stdClass();

	require dirname(__DIR__, 3) . '/src/class/response_finalizer.php';

	$finalizer = new ResponseFinalizer($db, $http, $engine, (string) getcwd());

	register_shutdown_function([$finalizer, 'finalize']);
}

// The global scope of the process holds another response layer.
$http = new finalizer_injection_global_http();
$engine = new stdClass();

ob_start();
echo 'response body';

finalizer_injection_build();
