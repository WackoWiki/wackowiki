<?php

echo 'plugin=' . ($plugin_value ?? 'missing');
echo '|spool=' . ($spool ?? 'missing');
echo '|segments=' . ($segments ?? 'missing');
echo '|template=' . ($template ?? 'missing');
echo '|output=' . ($output ?? 'missing');
echo '|spare=' . ($spare ?? 'missing');
echo '|tpl=' . (is_object($tpl) ? 'object' : ($tpl ?? 'missing'));
echo '|filename=' . ($__filename ?? 'missing');
echo '|tail=' . ($include_tail ?? 'missing');

$include_tail = '|tail';
