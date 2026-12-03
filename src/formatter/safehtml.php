<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$safehtml = new SafeHTML\SafeHTML();
// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return $safehtml->parse($text);
