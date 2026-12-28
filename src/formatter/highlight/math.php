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

/*
	%%(math)
	content
	%%

	MathJax <https://www.mathjax.org/> renders the mathematics of the
	content in the browser.

	The math script is loaded once per request: this formatter sets the
	call of the math action, the action of the wiki loads the script into
	the footer of the page (the local copy of the wiki when it holds one,
	the CDN copy otherwise). The script can be loaded once via the {{math}}
	action or the theme header as well - the formatter then only protects
	the math syntax from the formatter of the wiki.
*/

// set the math action call once
if (!$this->mathjax)
{
	$this->mathjax = true;

	echo
		'<ignore><!--notypo--><!--action:begin-->' .
			'math' .
		'<!--action:end--><!--/notypo--></ignore>';
}

echo	'<ignore><!--notypo-->' . "\n" .
		Ut::html($text) .
		'<!--/notypo--></ignore>' . "\n";
