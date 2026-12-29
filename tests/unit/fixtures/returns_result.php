<?php

declare(strict_types=1);

/*
 * A script that returns its result.
 *
 * The helper of the wiki reads the result of a script that returns a string
 * and that writes nothing into the output buffer of the engine: the string
 * is already in memory and the buffer would only copy it a second time.
 */

if (!defined('IN_WACKO'))
{
	exit;
}

return 'the result of the script';
