<?php

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko	$this
 */

if (!defined('IN_WACKO'))
{
	exit;
}

/*
	math action: loads MathJax <https://www.mathjax.org/> into the footer
	of the page, once per request.

	The math formatter (%%(math) ... %%) sets this action call, the action
	can be used as {{math}} as well.

	The config of the libraries (config/external_js.json) names the version,
	the mirrors and the local path of MathJax - one place for the whole
	wiki, the release builder reads it as well. The wiki serves the local
	copy when it holds one, the CDN mirrors otherwise; the key of the
	configuration "mathjax_source" chooses: auto (the default), local or
	cdn.

	Self-hosting: put the single-file build of MathJax 4 (the version of
	the config) into js/external/mathjax/tex-svg.js - the release builder
	bundles it with ./build-release.sh --external-libs.
*/

$library = $this->external_js_library('mathjax');

if ($library !== null)
{
	$mathjax = $this->external_js_local_url(
		$this->db->get_string($library['config'], 'auto'),
		$library['local']);

	// the settings of MathJax must be there before the script runs: the
	// inline script of the settings runs while the page is parsed, the
	// script of MathJax runs after the page is parsed (deferred, or loaded
	// by the loader of the CDN mirrors)
	$script = <<<EOD
<script>
MathJax = {
	options: {
		enableMenu: false
	},
	tex: {
		inlineMath: [ ["\$","\$"], ["\\\\(","\\\\)"] ],
		displayMath: [ ["\$\$","\$\$"], ["\\\\[","\\\\]"] ],
		processEscapes: true
	},
	svg: {
		fontCache: "global"
	}
};
</script>
EOD;

	$this->add_html('footer', $script);

	if ($mathjax !== '')
	{
		// the local copy of the wiki: a script of the wiki itself
		$this->add_html('footer', '<script src="' . $mathjax . '" defer></script>');
	}
	else
	{
		// the CDN mirrors: the browser tries them in order
		$this->add_html('footer', $this->external_js_loader($library));
	}
}
