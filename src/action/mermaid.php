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
	mermaid action: loads Mermaid <https://mermaid.js.org/> into the footer
	of the page, once per request.

	The mermaid formatter (%%(mermaid) ... %%) sets this action call, the
	action can be used as {{mermaid}} as well.

	The config of the libraries (config/external_js.json) names the version,
	the mirrors, the local path and the format of Mermaid - one place for
	the whole wiki, the release builder reads it as well. The wiki serves
	the local copy when it holds one, the CDN mirrors otherwise; the key
	of the configuration "mermaid_source" chooses: auto (the default),
	local or cdn.

	The format of the config chooses the build: "classic" (the default) is
	the single-file build, "module" is the ESM build whose chunk files are
	served alongside it. The release builder bundles both
	(./build-release.sh --external-libs).
*/

$library = $this->external_js_library('mermaid');

if ($library !== null)
{
	$mermaid = $this->external_js_local_url(
		$this->db->get_string($library['config'], 'auto'),
		$library['local']);

	// Mermaid renders the diagrams in the event of the load of the window
	// (startOnLoad) and shows the errors of the diagrams as diagrams
	$on_load = $library['format'] === 'module'
		? 'if (library && library.initialize) { library.initialize({ startOnLoad: true }); }'
		: 'if (window.mermaid) { window.mermaid.initialize({ startOnLoad: true }); }';

	if ($mermaid !== '')
	{
		if ($library['format'] === 'module')
		{
			// the local copy of the wiki: the ESM build of the library, its
			// chunk files are served alongside it; the module script runs
			// after the page is parsed, Mermaid renders the diagrams in the
			// event of the load of the window
			$script = <<<EOD
<script type="module">
import mermaid from '{$mermaid}';
mermaid.initialize({ startOnLoad: true });
</script>
EOD;
		}
		else
		{
			// the local copy of the wiki: a script of the wiki itself, the
			// initialization runs in the event of the DOM content (the
			// deferred scripts run before that event)
			$script = <<<EOD
<script src="{$mermaid}" defer></script>
<script>
addEventListener('DOMContentLoaded', function ()
{
	{$on_load}
});
</script>
EOD;
		}

		$this->add_html('footer', $script);
	}
	else
	{
		// the CDN mirrors: the browser tries them in order, the
		// initialization runs when the library is loaded
		$this->add_html('footer', $this->external_js_loader($library, $on_load));
	}
}
