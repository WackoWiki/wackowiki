<?php

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var \Templatest\TemplatestUser $tpl
 * @var string                    $text
 * @var array<string, mixed>      $options
 */

if (!defined('IN_WACKO'))
{
	exit;
}

$tpl->language	= 'PHP';
$tpl->token		= 'cb-' . Ut::random_token(7);
$tpl->text = highlight_string($text, true);
