<?php

declare(strict_types=1);

define('IN_WACKO', 'wacko-regression-early-json');

require_once dirname(__DIR__, 3) . '/src/class/ut.php';
require_once dirname(__DIR__, 3) . '/src/class/response_layer.php';
require_once dirname(__DIR__, 3) . '/src/class/http.php';

final class early_json_database
{
	public string $cookie_prefix = 'test_';
	public bool $tls = false;
	public string $base_url = 'https://example.test/';
	public string $reverse_proxy_addresses = '';
	public string $reverse_proxy_header = 'X-Forwarded-For';
	public string $csp_nonce = '';
}

final class early_json_session
{
	public ?array $user_profile = null;

	public function write_close(): void
	{
	}
}

$_SERVER['REQUEST_URI'] = '/Page';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SERVER_PORT'] = '443';
$_SERVER['REMOTE_ADDR'] = '192.0.2.1';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';

$db = new early_json_database();

// Match the core bootstrap: the request response is held in one conventional
// PHP output buffer.
ob_start();
$http = new Http($db);
$http->sess = new early_json_session();

echo 'stale top-level output';
ob_start();
echo 'stale nested output';

$http->json_response(['ok' => true]);
exit;
