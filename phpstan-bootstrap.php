<?php

declare(strict_types=1);

/*
 * The bootstrap of the static analysis of the wiki.
 *
 * The wiki defines the start of the request in the bootstrap of the wiki
 * (src/class/init.php). The analyser has to know the constant: the code of
 * the wiki reads it to know how long the request takes.
 */

if (!defined('WACKO_STARTED'))
{
	define('WACKO_STARTED', microtime(true));
}
