<?php

const IN_WACKO = 'wacko';
include 'lib/mb_extends/mb_extends.php';
include 'class/init.php';

$db = new Settings();

if ($db->ext_bad_behaviour)
{
	include 'lib/bad_behaviour/bad-behaviour-wackowiki.php'; // uses $db
}

$http	= new Http($db);

$router	= new UriRouter($db, $http);
$route	= $router->run(['_install' => (int)(!isset($db->wacko_version) || version_compare($db->wacko_version, WACKO_VERSION, '<'))]);

$db->ap_mode = ($route['route'] === 'admin');

if (   ($db->is_locked($db->ap_mode? AP_LOCK : SITE_LOCK) && !isset($route['unlock']))
	|| (!$db->ap_mode && RECOVERY_MODE && !isset($route['unlock'])))
{
	$http->status(503);
	echo 'The site is temporarily unavailable due to system maintenance. Please try again later.';
	exit;
}

if (isset($route['session']))
{
	$http->http_security_headers();
	$http->session($route['session']);
}

if (isset($route['engine']))
{
	$engine = new Wacko($db, $http);
	$http->sess && $engine->session_notice($http->sess->message());
}

switch ($route['route'])
{
	case 'install':
		$http->ensure_tls($db->base_url);
		$http->http_security_headers();
		Installer::run($db);
		// NEVER BEEN HERE

	case 'static':
		// A static path comes from the request. It may only be read below
		// the public directory declared by the matching router rule.
		$http->sendfile($route['static'], null, $route['age'], $route['static_dir'] ?? '');
		$http->terminate();

	case 'freecap':
		$http->no_cache();
		$sess = & $http->sess;
		include 'lib/captcha/freecap.php';
		$http->terminate();

	case 'admin':
		include 'admin/admin.php';
		break;

	case 'wacko':
		// The identity of the visitor must be known before the cache of the web
		// server is asked: a visitor who is logged in must not receive the
		// cached page of a guest.
		isset($engine) && $engine->authenticate();
		// The policy of the cache: the answer of a visitor is not stored
		// anywhere, the answer of a guest is validated by the server.
		$http->cache_policy();
		$http->check_cache($route['page'], $route['method']);
		$engine->run($route['page'], $route['method']);
		$http->store_cache();
		break;
}

include 'class/final.php';
