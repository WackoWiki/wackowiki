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

/*
	%%(Formatter
		wrapper="page"
		[wrapper_width=px|%|em|rem]
		[col=2|3|4|5])
	content
	%%
*/

// defaults
$options['wrapper_width']	??= '800px';
$options['col']				??= false;

$width	= Ut::text($options['wrapper_width']);
$col	= Ut::integer($options['col']);

if (!preg_match('/^(?:\d+|0\.\d+)(?:px|%|em|rem)$/', $width))
{
	// legacy fallback
	$width = Ut::integer($width) . 'px';
}

$col_class	= $col ? 'wrapper-col' . $col : '';

// output wrapper
$tpl->width		= $width;
$tpl->class_col	= $col_class;
$tpl->text		= $text;