<?php

echo '|companion';
echo '|plugin=' . ($plugin_value ?? 'missing');
echo '|spool=' . ($spool ?? 'missing');
echo '|segments=' . ($segments ?? 'missing');
echo '|template=' . ($template ?? 'missing');
echo '|tpl=' . (is_object($tpl) ? 'object' : 'missing');
