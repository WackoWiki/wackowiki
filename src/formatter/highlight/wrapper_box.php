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
		wrapper="box"
		[wrapper_align="left | center | right"]
		[wrapper_width="px|%|em|rem"]
		[wrapper_title="Title"]
		[wrapper_type="default | error | example | important | note | question | quote | success | warning"]
		[col=2|3|4|5]
		[clear])
	content
	%%
*/

$align_class	= '';
$type_class		= '';
$types			= ['default', 'error', 'example', 'important', 'note', 'question', 'quote', 'success', 'warning'];

// defaults
$options['wrapper_type']	??= 'default';
$options['wrapper_title']	??= null;
$options['wrapper_align']	??= 'right';
$options['wrapper_width']	??= '250px';
$options['clear']			??= false;
$options['col']				??= false;

$align	= Ut::text($options['wrapper_align']);
$type	= Ut::text($options['wrapper_type']);
$width	= Ut::text($options['wrapper_width']);
$col	= Ut::integer($options['col']);

if (in_array($align, ['center', 'left', 'right'], true))
{
	// wrapper-* align in wacko.css
	$align_class = ' wrapper-' . $align;
}

if (in_array($type, $types, true))
{
	// wrapper type-* in wacko.css
	$type_class = ' type-' . $type;
}

if (!preg_match('/^(?:\d+|0\.\d+)(?:px|%|em|rem)$/', $width))
{
	// legacy fallback
	$width = Ut::integer($width) . 'px';
}

$col_class	= $col ? ' wrapper-col' . $col : '';

// output wrapper
$tpl->type		= $type_class;
$tpl->align		= $align_class;
$tpl->col		= $col_class;
$tpl->width		= $width;
$tpl->t_title	= Ut::nullable_text($options['wrapper_title'] ?? null);
$tpl->text		= $text;

if ($options['clear'])
{
	$tpl->clear = true;
}