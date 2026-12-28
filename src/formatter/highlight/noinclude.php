<?php

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var string                    $text
 * @var array<string, mixed>      $options
 */

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * Suppressed wacko text on included page
 */

$result = include Ut::file_path(FORMATTER_DIR, 'wiki.php');

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return '<!--noinclude-->' . Ut::text($result) . '<!--/noinclude-->';
