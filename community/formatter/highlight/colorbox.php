<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var \Templatest\TemplatestUser $tpl
 * @var string                    $text
 * @var array<string, mixed>      $options
 */

/*

visualize color sets as boxes

%%(colorbox bg_color="#FDFEB8" border_color="#FFBB00") %%
	bg_color			- background color
	border_color		- border color
	text				- description
	text_color			- text color
	border_width		- border width
	width				- width
	spec				- show color values
*/

// set defaults
$options['border_width']	??= '1px';
$options['bg_color']		??= '#ffa';
$options['border_color']	??= '#000000';
$options['text_color']		??= '#000000';
$options['width']			??= '200px';
$options['spec']			??= 1;

$sanitize = function (mixed $value, string $filter): ?string
{
	if (!is_string($value))
	{
		return null;
	}

	switch ($filter)
	{
		case 'color':
			if (preg_match('/^(
				(\#([0-9a-fA-F]{3}|[0-9a-fA-F]{6}))|		# color value
				(rgb\(([0-9]{1,3}%?,){2}[0-9]{1,3}%?\))		# rgb triplet
				)$/x', $value))
			{
				return $value;
			}
			break;
		case 'width':
			if (preg_match('/^\d*\.?\d+(%|px|em|ex|pt|cm|mm|pi|in)$/', $value))
			{
				return $value;
			}
			break;
		case 'class':
			if (preg_match('/[^A-Za-z0-9_-]/', $value))
			{
				return $value;
			}
			break;
	}

	return null;
};

$bgcolor			= $sanitize((string) $options['bg_color'], 'color');
$bdcolor			= $sanitize((string) $options['border_color'], 'color');
$bdwidth			= $sanitize((string) $options['border_width'], 'width');
$width				= $sanitize((string) $options['width'], 'width');
$color				= $sanitize((string) $options['text_color'], 'color');

$tpl->s_bgcolor		= $bgcolor;
$tpl->s_bdwidth		= $bdwidth;
$tpl->s_bdcolor		= $bdcolor;
$tpl->s_width		= $width;
$tpl->s_color		= $color;
$tpl->text			= $this->format($text);

if ($options['spec'])
{
	$css['background']	= $bgcolor;
	$css['border']		= $bdcolor;
	$css['color']		= $color;

	foreach ($css as $style => $value)
	{
		$tpl->spec_n_style		= $style;
		$tpl->spec_n_value		= $value;
	}
}
