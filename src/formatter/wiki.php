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

$text = $this->format($text, 'wacko');

// by default links and actions are parsed dynamically via 'show' handler
if (isset($options['post_wacko']))
{
	$options['strip_marker'] = true;

	// parsing links and actions
	return include Ut::file_path(FORMATTER_DIR, 'post_wacko.php');
}
else if (isset($options['tpl']))
{
	return $text;
}

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return $text;