<?php

const IN_WACKO = 'wacko';
include 'lib/mb_extends/mb_extends.php';
include 'class/init.php';

use BadBehaviour\Adapter\WackoWikiAdapter;
use BadBehaviour\Core\BadBehaviour;

$db = new Settings();

if ($db->ext_bad_behaviour)
{
	// The maintained upstream adapter owns the SQL of every supported database:
	// MySQL, MariaDB, SQLite and PostgreSQL.
	$adapter = new WackoWikiAdapter($db);
	$bb = BadBehaviour::with_adapter($adapter);

	$result = $bb->run();

	if ($result->is_actionable())
	{
		$bb->handle_result($result);
	}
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

if (isset($route['session']) && (is_int($route['session']) || is_string($route['session'])))
{
	$http->session($route['session']);
}

$engine = null;

if (isset($route['engine']))
{
	$engine = new Wacko($db, $http);
	$http->sess && $engine->session_notice($http->sess->message());
}

// The boot of the wiki is done: the configuration, the database and the
// classes of the engine are loaded. The memory that the request of the
// visitor needs above this point is the memory of the request. The panel
// of the diagnostics shows it next to the memory of the allocator.
Diag::mark_boot();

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
		$static_path = $route['static'] ?? false;
		$static_age = $route['age'] ?? null;
		$http->sendfile(
			is_int($static_path) || is_string($static_path) ? $static_path : false,
			null,
			is_int($static_age) ? $static_age : null,
			Ut::nullable_text($route['static_dir'] ?? '')
		);
		$http->terminate();

	case 'freecap':
		$http->no_cache();
		$sess = $http->sess;

		if (!$sess instanceof Session)
		{
			// The captcha of the wiki needs the session of the visitor.
			$http->terminate();

			// The request ends here.
			exit;
		}

		$adapter = new \FreeCap\SessionAdapter($sess);

		$custom_config = [];
		$captcha = new \FreeCap\FreeCap($adapter, $custom_config);

		// The captcha of the wiki ends the request.
		$captcha->render();

	case 'admin':
		// admin pages are personalized: never cache them
		$http->no_cache(false);
		$http->http_security_headers();
		include 'admin/admin.php';
		break;

	case 'wacko':
		if (!$engine instanceof Wacko)
		{
			// The route of the wiki always builds the engine of the wiki.
			$http->terminate();

			// The request ends here.
			exit;
		}

		// Resolve the identity BEFORE the cache lookup, so that "remember me" /
		// soft-login can never receive an anonymous cached page.
		$engine->authenticate();
		// Security headers must also be present on cache hits (which skip
		// Wacko::run()).
		$http->http_security_headers();
		// Cache policy: private/no-store for logged in users, revalidate for
		// anonymous ones.
		$http->cache_policy();
		// Enforce the mandatory transport before the cache lookup. A cache hit
		// skips Wacko::run(), so the transport check must not live only in the
		// rendering path.
		if ($db->tls_implicit && !$http->tls_session)
		{
			$http->ensure_tls(
				$engine->href(Ut::text($route['method']), Ut::nullable_text($route['page']))
			);
		}
		$http->check_cache(Ut::text($route['page']), Ut::text($route['method']));

		// A cache HIT (including a bodyless conditional 304) skips rendering.
		if (!$http->is_cache_hit())
		{
			$engine->run(Ut::text($route['page']), Ut::text($route['method']));
		}

		break;
}

// The worker of the end of the request publishes the answer: it gets the
// objects of the request from here, it does not reach into the scope of the
// wiki. The worker owns the engine now, the request must not keep it alive:
// the worker releases it before it measures the answer.
$finalizer = new ResponseFinalizer($db, $http, $engine, (string) getcwd());

$engine = null;

register_shutdown_function([$finalizer, 'finalize']);
