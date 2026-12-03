<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$options['strip_marker'] ??= false;

$parser = new PostWacko($this, $options);

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return $parser->format(
	$text ?? '',
	(bool) $options['strip_marker']
);
