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

//comment
# echo '<!--notypo--><!-- ' . str_replace('-->', '--&gt;', $text) . ' --><!--/notypo-->';
