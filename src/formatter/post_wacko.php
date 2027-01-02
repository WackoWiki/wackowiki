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

$options['strip_marker'] ??= false;

$parser = new PostWacko(new WackoFormatterHost($this), $options);

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return $parser->format(
	$text,
	(bool) $options['strip_marker']
);
