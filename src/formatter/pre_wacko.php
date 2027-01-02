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

$parser	= new PreFormatter(new WackoFormatterHost($this));
$text	= preg_replace_callback($parser->PRE_REGEX, [&$parser, 'precallback'], $text);

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return $text;
