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
		wrapper="shade"
		[wrapper_title="Title"]
		[wrapper_type="default | error | example | important | note | question | quote | success | warning"]
		[col=2|3|4|5])
	content
	%%
*/

$type_class		= '';
$types			= ['default', 'error', 'example', 'important', 'note', 'question', 'quote', 'success', 'warning'];

// defaults
$options['wrapper_type']	??= 'default';
$options['wrapper_title']	??= null;
$options['col']				??= false;

$type	= Ut::text($options['wrapper_type']);
$col	= Ut::integer($options['col']);

if (in_array($type, $types, true))
{
	// wrapper type-* in wacko.css
	$type_class = ' type-' . $type;
}

$col_class	= $col ? ' wrapper-col' . $col : '';

// output wrapper
$tpl->type		= $type_class;
$tpl->col		= $col_class;
$tpl->t_title	= Ut::nullable_text($options['wrapper_title'] ?? null);
$tpl->text		= $text;