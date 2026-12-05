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

// WackoWiki Wrapper for Highlight.js
// https://wackowiki.org/doc/Dev/PatchesHacks/Highlight.js

/*
	%%(hljs [language])
	content
	%%

	requires Highlight.js script <https://highlightjs.org/>
	The Highlight.js script must be loaded once either via the {{hljs}} action or the theme header.
*/

// comment this out when you've set the script statically in the theme header
$tpl->action_name	= 'hljs';

// the language of the code block
$language = $options['_default'] ?? '';

if (is_string($language) && $language !== '')
{
	$class = match ($language)
	{
		'nohighlight'		=> 'nohighlight',
		default				=> 'language-' . $language
	};

	$tpl->class = ' class="' . $class . '"';
}

$tpl->text = Ut::html($text);
