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
	%%(math)
	content
	%%

	MathJax <https://www.mathjax.org/> renders the mathematics of the
	content in the browser.

	The math script is loaded once per request: this formatter sets the
	call of the math action, the action of the wiki loads the script into
	the footer of the page (the local copy of the wiki when it holds one,
	the CDN copies otherwise). The script can be loaded once via the
	{{math}} action or the theme header as well - the formatter then only
	protects the math syntax from the formatter of the wiki.
*/

// defaults
$options['tpl'] = true;

// set the math action call once
if (!$this->mathjax)
{
	$this->mathjax = true;
	$tpl->action_name = 'math';
}

// escape the math source for safe HTML embedding
// MathJax reads the text content of the page
$tpl->text = Ut::html($text);
