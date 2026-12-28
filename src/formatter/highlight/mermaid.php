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

/**
 * Mermaid diagram formatter for WackoWiki
 *
 * Renders Mermaid diagrams client-side via the Mermaid JS library
 * <https://mermaid.js.org/>.
 *
 * Usage:
 *   %%(mermaid)
 *   graph TD
 *     A[Start] --> B{Decision}
 *     B -->|Yes| C[OK]
 *     B -->|No| D[End]
 *   %%
 *
 * Optional parameters:
 *   id = custom element id (auto-generated if omitted)
 *
 * The mermaid script is loaded once per request: this formatter sets the
 * call of the mermaid action, the action of the wiki loads the script into
 * the footer of the page (the local copy of the wiki when it holds one,
 * the CDN copy otherwise). The script can be loaded once via the
 * {{mermaid}} action or the theme header as well.
 *
 * Self-hosting: put the single-file build of Mermaid 13
 * (https://cdn.jsdelivr.net/npm/mermaid@13.0.0/dist/mermaid.min.js) into
 * js/external/mermaid/mermaid.min.js - the release builder bundles it with
 * ./build-release.sh --external-libs. The ESM build of Mermaid needs its
 * chunk files served alongside it, the single-file build does not.
 *
 * @see https://wackowiki.org/doc/Dev/PatchesHacks/MermaidFormatter
 */

// defaults
$options['id'] ??= null;

$options['tpl'] = true;

// set the mermaid action call once
if (!$this->mermaid)
{
	$this->mermaid = true;
	$tpl->action_name = 'mermaid';
}

// unique id for the diagram container, the id of the visitor is escaped:
// it is written into an attribute of the tag
$token = Ut::text($options['id'] ?? '') !== ''
	? Ut::text($options['id'])
	: ('mermaid-' . Ut::random_token(8));

// escape the diagram source for safe HTML embedding
// Mermaid reads the text content of the element
$diagram = Ut::html(trim($text));

$tpl->token		= Ut::html($token);
$tpl->text		= $diagram;
