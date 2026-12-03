<?php

// The result of the formatter is returned, it is not written into the output
// buffer of the engine: a string that is already in memory must not be
// copied a second time through the buffer.
return include Ut::join_path(FORMATTER_DIR, 'typografica.php');
