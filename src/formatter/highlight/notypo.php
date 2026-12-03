<?php

/**
 * Suppressed typografica in formatted text.
 */

$typo = $this->db->typografica;
$this->db->typografica = false;

$result = include Ut::join_path(FORMATTER_DIR, 'wiki.php');

$this->db->typografica = $typo;

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return '<!--notypo-->' . $result . '<!--/notypo-->';
