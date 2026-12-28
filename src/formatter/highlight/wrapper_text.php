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
		wrapper="text"
		[wrapper_align="left | center | right | justify"]
		[col=2|3|4|5]
		[clear])
	content
	%%
*/

$align_class = '';
$text_align	= '';

// defaults
$options['wrapper_align']	??= 'left';
$options['clear']			??= false;
$options['col']				??= false;

$align	= Ut::text($options['wrapper_align']);
$col	= Ut::integer($options['col']);

if (in_array($align, ['center', 'justify', 'left', 'right'], true))
{
	if ($align !== 'justify')
	{
		// wrapper-* align in wacko.css
		$align_class = 'wrapper-' . $align;
	}

	$text_align		= ' style="text-align: ' . $align . ';"';
}

$col_class	= $col ? ' wrapper-col' . $col : '';

// output wrapper
$tpl->align		= $align_class;
$tpl->txtalign	= $text_align;
$tpl->col		= $col_class;
$tpl->text		= $text;

if ($options['clear'])
{
	$tpl->clear = true;
}