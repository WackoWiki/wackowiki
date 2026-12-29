<?php

declare(strict_types=1);

/*
 * A script that writes into the output buffer of the engine and that returns
 * a string as well.
 *
 * The helper of the wiki reads the output buffer: the script that writes
 * something of its own is in charge of its output.
 */

if (!defined('IN_WACKO'))
{
	exit;
}

echo 'the output of the script';

return 'the result of the script';
