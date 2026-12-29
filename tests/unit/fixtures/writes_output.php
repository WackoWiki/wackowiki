<?php

declare(strict_types=1);

/*
 * A script that writes into the output buffer of the engine.
 *
 * The helper of the wiki reads the output buffer when the script writes
 * something of its own: a script that a site has written may not return its
 * result and the output of the script must not be lost.
 */

if (!defined('IN_WACKO'))
{
	exit;
}

echo 'the output of the script';
