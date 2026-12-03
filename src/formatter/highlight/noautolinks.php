<?php

/**
 * noautolinks formatter suppressed links detection in wacko text
 */

$this->noautolinks = true;

$result = include Ut::join_path(FORMATTER_DIR, 'wiki.php');

$this->noautolinks = false;

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return $result;
