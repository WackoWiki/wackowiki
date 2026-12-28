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
 * Suppressed typografica in formatted text.
 */

$typo = $this->db->typografica;
$this->db->typografica = 0;

$result = include Ut::file_path(FORMATTER_DIR, 'wiki.php');

$this->db->typografica = $typo;

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return '<!--notypo-->' . Ut::text($result) . '<!--/notypo-->';
