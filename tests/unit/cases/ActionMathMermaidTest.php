<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Tests of the mathematics and of the diagrams of the wiki.
 *
 * The formatter of the mathematics (%%(math) ... %%) protects the math
 * syntax from the formatter of the wiki and it sets the call of the math
 * action once per request; the action loads MathJax into the footer of the
 * page. The formatter of the diagrams (%%(mermaid) ... %%) renders the
 * source of the diagram into a block that Mermaid reads and it sets the
 * call of the mermaid action once per request; the action loads Mermaid
 * into the footer of the page.
 *
 * The wiki serves the local copy of a library when it holds one and the
 * CDN copies otherwise - the browser tries the mirrors in order. The
 * config file of the libraries (config/external_js.json) names the
 * libraries, their versions, the mirrors and the local paths; the keys of
 * the configuration (mathjax_source, mermaid_source) choose the source:
 * auto, local or cdn.
 *
 * The core reads the config file once per request
 * (`read_external_js_libraries()`), it normalizes every entry at the
 * boundary (`external_js_entry()`) and it serves the entries through
 * `external_js_library()`: a missing config file, a config that holds no
 * JSON and an entry that is not valid are skipped, the warning goes into
 * the log of the server.
 */
final class ActionMathMermaidTest extends ActionTestCase
{
	/**
	 * The directory of the sources of the wiki.
	 */
	private const SOURCE_DIR = __DIR__ . '/../../../src';

	/*\f
	 * The actions of the libraries
	 */

	public function test_the_math_action_reaches_the_wiki_as_a_request(): void
	{
		// The CDN copies: the browser tries the mirrors in order, the
		// settings of MathJax come before its script.
		$this->database->mathjax_source = 'cdn';

		$this->request('math');

		$footer = $this->engine->get_html_addition('footer');

		self::assertStringContainsString('MathJax = {', $footer);

		foreach ([
			'https://cdn.jsdelivr.net/npm/mathjax@4.1.3/tex-svg.js',
			'https://fastly.jsdelivr.net/npm/mathjax@4.1.3/tex-svg.js',
			'https://gcore.jsdelivr.net/npm/mathjax@4.1.3/tex-svg.js',
			'https://unpkg.com/mathjax@4.1.3/tex-svg.js',
		] as $source) {
			self::assertStringContainsString($source, $footer);
		}

		$settings	= mb_strpos($footer, 'MathJax = {');
		$script		= mb_strpos($footer, 'tex-svg.js');

		self::assertIsInt($settings);
		self::assertIsInt($script);
		self::assertLessThan($script, $settings, 'The settings of MathJax must come before its script.');
	}

	public function test_the_math_action_emits_the_settings_of_mathjax(): void
	{
		$this->request('math');

		$footer = $this->engine->get_html_addition('footer');

		// The settings of MathJax are JavaScript: a stray brace would make
		// them a syntax error, window.MathJax would never be set and the
		// delimiters of the wiki would fall back to the defaults of MathJax.
		$settings = <<<'EOD'
MathJax = {
	options: {
		enableMenu: false
	},
	tex: {
		inlineMath: [ ["$","$"], ["\\(","\\)"] ],
		displayMath: [ ["$$","$$"], ["\\[","\\]"] ],
		processEscapes: true
	},
	svg: {
		fontCache: "global"
	}
};
EOD;

		self::assertStringContainsString($settings, $footer);
	}

	public function test_the_mermaid_action_reaches_the_wiki_as_a_request(): void
	{
		// The CDN copies: the browser tries the mirrors in order and the
		// initialization runs when the library is loaded.
		$this->database->mermaid_source = 'cdn';

		$this->request('mermaid');

		$footer = $this->engine->get_html_addition('footer');

		foreach ([
			'https://cdn.jsdelivr.net/npm/mermaid@13.0.0/dist/mermaid.min.js',
			'https://fastly.jsdelivr.net/npm/mermaid@13.0.0/dist/mermaid.min.js',
			'https://gcore.jsdelivr.net/npm/mermaid@13.0.0/dist/mermaid.min.js',
			'https://unpkg.com/mermaid@13.0.0/dist/mermaid.min.js',
		] as $source) {
			self::assertStringContainsString($source, $footer);
		}

		self::assertStringContainsString('mermaid.initialize({ startOnLoad: true })', $footer);
	}

	public function test_the_mermaid_action_loads_the_module_format_from_the_cdn(): void
	{
		$file		= Ut::file_path(CONFIG_DIR, 'external_js.json');
		$original	= (string) file_get_contents($file);

		try {
			// The config chooses the module format of Mermaid: the wiki
			// holds no local module copy, so the browser imports the ESM
			// build from the mirrors in order.
			$config					= json_decode($original, true, flags: JSON_THROW_ON_ERROR);
			$config['mermaid']['format'] = 'module';

			file_put_contents($file, json_encode($config, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));

			$this->database->mermaid_source = 'cdn';

			$this->request('mermaid');

			$footer = $this->engine->get_html_addition('footer');

			self::assertStringContainsString('<script type="module">', $footer);
			self::assertStringContainsString('await import(mirrors[i])', $footer);
			self::assertStringContainsString('https://cdn.jsdelivr.net/npm/mermaid@13.0.0/dist/mermaid.esm.min.mjs', $footer);
			self::assertStringContainsString('https://unpkg.com/mermaid@13.0.0/dist/mermaid.esm.min.mjs', $footer);
			self::assertStringContainsString('library.initialize({ startOnLoad: true })', $footer);

			// The classic build is not loaded in the module format.
			self::assertStringNotContainsString('mermaid@13.0.0/dist/mermaid.min.js', $footer);
		}
		finally {
			file_put_contents($file, $original);
		}
	}

	public function test_the_actions_follow_the_source_of_the_configuration(): void
	{
		// auto: the wiki serves its local copy when it holds one, the CDN
		// copies otherwise - the test reads the same decision the action
		// reads, so the assertion holds with and without the local copies.
		$local_mathjax = $this->in_source_directory(
			fn () => $this->engine->external_js_local_url(
				$this->database->get_string('mathjax_source', 'auto'),
				'js/external/mathjax/tex-svg.js'
			)
		);

		$this->request('math');
		$this->request('mermaid');

		$footer = $this->engine->get_html_addition('footer');

		if ($local_mathjax !== '')
		{
			self::assertStringContainsString($local_mathjax, $footer);
		}
		else
		{
			self::assertStringContainsString('https://cdn.jsdelivr.net/npm/mathjax@4.1.3/tex-svg.js', $footer);
		}

		// Both libraries are in the footer of the page, in whichever mode.
		self::assertStringContainsString('tex-svg.js', $footer);
		self::assertStringContainsString('mermaid.min.js', $footer);
	}

	public function test_the_actions_load_their_scripts_once_per_request(): void
	{
		$this->database->mathjax_source = 'cdn';
		$this->database->mermaid_source = 'cdn';

		$this->request('math');
		$this->request('math');
		$this->request('mermaid');
		$this->request('mermaid');

		$footer = $this->engine->get_html_addition('footer');

		// The loader of each library holds its four mirrors: the version of
		// a library names them all, so it names the loader once.
		self::assertSame(
			4,
			substr_count($footer, 'mathjax@4.1.3'),
			'The math action loaded its loader more than once.'
		);

		self::assertSame(
			4,
			substr_count($footer, 'mermaid@13.0.0'),
			'The mermaid action loaded its loader more than once.'
		);
	}

	public function test_a_page_with_math_and_diagrams_loads_the_scripts_on_render(): void
	{
		$body = $this->engine->format(
			"Before\n\n%%(math)\n\\(a^2 + b^2 = c^2\\)\n%%\n\n%%(mermaid)\ngraph TD\n\tA --> B\n%%\n\nAfter",
			'wacko'
		);

		$html = $this->in_source_directory(
			fn () => $this->engine->format($body, 'post_wacko')
		);

		// The body holds the protected math and the diagram block.
		self::assertStringContainsString('\\(a^2 + b^2 = c^2\\)', $html);
		self::assertStringContainsString('class="mermaid"', $html);

		// The scripts of both libraries are in the footer of the page.
		$footer = $this->engine->get_html_addition('footer');

		self::assertStringContainsString('tex-svg.js', $footer);
		self::assertStringContainsString('mermaid.min.js', $footer);
	}

	public function test_a_page_without_math_and_diagrams_loads_no_script(): void
	{
		$body = $this->engine->format('plain **text**', 'wacko');
		$html = $this->in_source_directory(
			fn () => $this->engine->format($body, 'post_wacko')
		);

		self::assertStringContainsString('<strong>text</strong>', $html);

		$footer = $this->engine->get_html_addition('footer');

		self::assertStringNotContainsString('mathjax', mb_strtolower($footer));
		self::assertStringNotContainsString('mermaid', mb_strtolower($footer));
	}

	public function test_the_configuration_keys_choose_the_source_of_the_libraries(): void
	{
		// The keys of the configuration have a default of their own: the
		// sentinel is not the default, so the assertion tells whether the
		// defaults of the configuration know the keys.
		self::assertSame(
			'auto',
			$this->database->get_string('mathjax_source', 'no-such-default'),
			'The defaults of the configuration do not know the key mathjax_source.'
		);

		self::assertSame(
			'auto',
			$this->database->get_string('mermaid_source', 'no-such-default'),
			'The defaults of the configuration do not know the key mermaid_source.'
		);

		// The actions read the keys of the configuration: a wiki that
		// forces the CDN keeps the CDN copies.
		$this->database->mathjax_source = 'cdn';
		$this->database->mermaid_source = 'cdn';

		$this->request('math');
		$this->request('mermaid');

		$footer = $this->engine->get_html_addition('footer');

		self::assertStringContainsString('https://cdn.jsdelivr.net/npm/mathjax@4.1.3/tex-svg.js', $footer);
		self::assertStringContainsString('https://cdn.jsdelivr.net/npm/mermaid@13.0.0/dist/mermaid.min.js', $footer);
	}

	/*\f
	 * The formatter of the mathematics
	 */

	public function test_math_protects_the_source_and_calls_the_action_once(): void
	{
		$first	  = $this->engine->format('\\(a^2 + b^2 = c^2\\)', 'highlight/math');
		$second = $this->engine->format('\\(e^{i\\pi} + 1 = 0\\)', 'highlight/math');

		// The math syntax is escaped: the formatter of the wiki may not
		// touch it.
		self::assertStringContainsString('<!--notypo-->', $first);
		self::assertStringContainsString('\\(a^2 + b^2 = c^2\\)', $first);

		// The action call is set once per request: two blocks of the same
		// page load the script once.
		self::assertSame(
			1,
			substr_count($first . $second, '<!--action:begin-->math<!--action:end-->'),
			'The math formatter did not set the action call once.'
		);

		self::assertTrue($this->engine->mathjax, 'The math formatter did not set the flag of the request.');
	}

	public function test_math_escapes_the_source_of_the_visitor(): void
	{
		$html = $this->engine->format('a < b & c > d', 'highlight/math');

		self::assertStringNotContainsString('a < b', $html);
		self::assertStringContainsString('a &lt; b &amp; c &gt; d', $html);
	}

	/*\f
	 * The formatter of the diagrams
	 */

	public function test_mermaid_renders_the_diagram_and_calls_the_action_once(): void
	{
		$first	 = $this->engine->format("graph TD\n\tA --> B", 'highlight/mermaid');
		$second = $this->engine->format('graph TD', 'highlight/mermaid', ['id' => 'second-diagram']);

		// The diagram is a block that Mermaid reads: the source is the text
		// content of the block, the id names the block.
		self::assertStringContainsString('class="mermaid"', $first);
		self::assertStringContainsString('graph TD', $first);
		self::assertStringContainsString('id="second-diagram"', $second);
		self::assertStringNotContainsString('id="second-diagram"', $first);

		// The action call is set once per request.
		self::assertSame(
			1,
			substr_count($first . $second, '<!--action:begin-->mermaid<!--action:end-->'),
			'The mermaid formatter did not set the action call once.'
		);

		self::assertTrue($this->engine->mermaid, 'The mermaid formatter did not set the flag of the request.');
	}

	public function test_mermaid_escapes_the_id_of_the_visitor(): void
	{
		$html = $this->engine->format('graph TD', 'highlight/mermaid', ['id' => 'a"id']);

		// The id is written into an attribute of the tag: the quotes of the
		// visitor may not end the attribute.
		self::assertStringNotContainsString('id="a"id"', $html);
		self::assertStringContainsString('id="a&quot;id"', $html);
	}

	public function test_the_flags_of_the_request_are_declared_properties(): void
	{
		// The flags of the request are declared properties of the core: an
		// undeclared property would deprecate the request of PHP 8.2 and
		// newer.
		self::assertTrue(property_exists(Wacko::class, 'mathjax'));
		self::assertTrue(property_exists(Wacko::class, 'mermaid'));
	}

	/*\f
	 * The source of the libraries
	 */

	public function test_the_local_copy_is_served_when_the_wiki_holds_one(): void
	{
		$url = $this->in_source_directory(
			fn () => $this->engine->external_js_local_url(
				'auto',
				'js/core/init-captcha.js'	// a copy the wiki holds
			)
		);

		self::assertStringEndsWith('js/core/init-captcha.js', $url);
	}

	public function test_no_local_copy_is_served_when_the_wiki_holds_none(): void
	{
		$url = $this->in_source_directory(
			fn () => $this->engine->external_js_local_url(
				'auto',
				'js/external/nosuchlibrary/library.js'
			)
		);

		self::assertSame('', $url, 'The helper named a local copy the wiki does not hold.');
	}

	public function test_the_forced_sources_of_the_configuration_are_honoured(): void
	{
		// 'cdn' serves the CDN copies even when the wiki holds a local one.
		$url = $this->in_source_directory(
			fn () => $this->engine->external_js_local_url(
				'cdn',
				'js/core/init-captcha.js'
			)
		);

		self::assertSame('', $url);

		// 'local' serves the local copy when the wiki holds one.
		$url = $this->in_source_directory(
			fn () => $this->engine->external_js_local_url(
				'local',
				'js/core/init-captcha.js'
			)
		);

		self::assertStringEndsWith('js/core/init-captcha.js', $url);

		// A forced local copy that is not there falls back to the CDN copies:
		// a misconfigured wiki still renders. The warning about the missing
		// copy goes into the log of the server and not into the page of the
		// visitor: the test reads it from a log of its own.
		$previous_error_log		= ini_get('error_log');
		$error_log				= XML_DIR . '/mathmermaid-errors-' . getmypid() . '.log';

		ini_set('error_log', $error_log);

		try {
			$url = $this->in_source_directory(
				fn () => $this->engine->external_js_local_url(
					'local',
					'js/external/nosuchlibrary/library.js'
				)
			);
		}
		finally {
			ini_set('error_log', $previous_error_log === false ? '' : $previous_error_log);
		}

		self::assertSame('', $url);
		self::assertStringContainsString(
			'js/external/nosuchlibrary/library.js',
			(string) file_get_contents($error_log),
			'The warning about the missing copy did not go into the log of the server.'
		);

		@unlink($error_log);
	}

	public function test_the_loader_tries_its_mirrors_in_order(): void
	{
		$loader = $this->engine->external_js_loader(
			[
				'config'	=> 'example_source',
				'npm'		=> 'example',
				'version'	=> '1.2.3',
				'format'	=> 'classic',
				'path'		=> 'dist/example.min.js',
				'local'		=> 'js/external/example/example.min.js',
				'chunks'	=> '',
				'mirrors'	=> [
					'https://cdn.example.test/{pkg}@{version}/{path}',
					"https://other.example.test/{pkg}@{version}/{path}'",
				],
			],
			'window.example && window.example.init();'
		);

		self::assertStringStartsWith('<script>', $loader);
		self::assertStringContainsString('</script>', $loader);

		// The placeholders of the mirrors are replaced with the package,
		// the version and the path of the config.
		$first	= mb_strpos($loader, 'https://cdn.example.test/example@1.2.3/dist/example.min.js');
		$second	= mb_strpos($loader, "https://other.example.test/example@1.2.3/dist/example.min.js\\'");

		self::assertIsInt($first);
		self::assertIsInt($second);
		self::assertLessThan($second, $first, 'The loader does not try its mirrors in order.');

		// The quote of a mirror is escaped for the JavaScript string: the
		// raw quote may not end the string of the loader.
		self::assertStringContainsString("example.min.js\\'", $loader);

		// The events are bound as listeners (not as attributes of the tag:
		// the content security policy of the wiki refuses them) and the
		// retry walks to the next mirror.
		self::assertStringContainsString("script.addEventListener('load', ready);", $loader);
		self::assertStringContainsString("script.addEventListener('error', load);", $loader);
		self::assertStringContainsString('console.warn(', $loader);

		// The callback runs when the library is loaded.
		self::assertStringContainsString('window.example && window.example.init();', $loader);

		// A loader without a callback is valid, too.
		$loader = $this->engine->external_js_loader([
			'config'	=> 'example_source',
			'npm'		=> 'example',
			'version'	=> '1.2.3',
			'format'	=> 'classic',
			'path'		=> 'dist/example.min.js',
			'local'		=> 'js/external/example/example.min.js',
			'chunks'	=> '',
			'mirrors'	=> ['https://cdn.example.test/{pkg}@{version}/{path}'],
		]);

		self::assertStringContainsString('function ready ()', $loader);
		self::assertStringContainsString('https://cdn.example.test/example@1.2.3/dist/example.min.js', $loader);
	}

	public function test_the_loader_of_a_module_library_imports_its_mirrors(): void
	{
		$loader = $this->engine->external_js_loader([
			'config'	=> 'example_source',
			'npm'		=> 'example',
			'version'	=> '1.2.3',
			'format'	=> 'module',
			'path'		=> 'dist/example.esm.min.mjs',
			'local'		=> 'js/external/example/example.esm.min.mjs',
			'chunks'	=> 'dist/chunks',
			'mirrors'	=> [
				'https://cdn.example.test/{pkg}@{version}/{path}',
				'https://other.example.test/{pkg}@{version}/{path}',
			],
		], 'if (library && library.initialize) { library.initialize(); }');

		// The module loader is a module script: it imports the mirrors in
		// order and the callback runs with the library bound.
		self::assertStringStartsWith('<script type="module">', $loader);

		$first	= mb_strpos($loader, 'https://cdn.example.test/example@1.2.3/dist/example.esm.min.mjs');
		$second	= mb_strpos($loader, 'https://other.example.test/example@1.2.3/dist/example.esm.min.mjs');

		self::assertIsInt($first);
		self::assertIsInt($second);
		self::assertLessThan($second, $first, 'The loader does not try its mirrors in order.');

		self::assertStringContainsString('await import(mirrors[i])', $loader);
		self::assertStringContainsString('if (library && library.initialize) { library.initialize(); }', $loader);
		self::assertStringContainsString('console.warn(', $loader);

		// The classic loader injects script tags, the module loader imports.
		self::assertStringNotContainsString('document.createElement', $loader);
	}

	/*\f
	 * The config of the libraries
	 */

	public function test_the_config_names_the_libraries_of_the_wiki(): void
	{
		$mathjax = $this->engine->external_js_library('mathjax');
		$mermaid = $this->engine->external_js_library('mermaid');

		self::assertNotNull($mathjax, 'The config of the wiki does not name MathJax.');
		self::assertNotNull($mermaid, 'The config of the wiki does not name Mermaid.');

		self::assertSame('mathjax_source', $mathjax['config']);
		self::assertSame('js/external/mathjax/tex-svg.js', $mathjax['local']);
		self::assertSame('mathjax', $mathjax['npm']);
		self::assertSame('4.1.3', $mathjax['version']);
		self::assertSame('tex-svg.js', $mathjax['path']);
		self::assertSame('classic', $mathjax['format']);
		self::assertSame('', $mathjax['chunks']);

		self::assertSame('mermaid_source', $mermaid['config']);
		self::assertSame('js/external/mermaid/mermaid.min.js', $mermaid['local']);
		self::assertSame('mermaid', $mermaid['npm']);
		self::assertSame('13.0.0', $mermaid['version']);
		self::assertSame('dist/mermaid.min.js', $mermaid['path']);
		self::assertSame('classic', $mermaid['format']);
		self::assertSame('', $mermaid['chunks']);

		// The mirrors name the URLs with the placeholders of the config.
		foreach ([$mathjax, $mermaid] as $library) {
			self::assertCount(4, $library['mirrors']);
			self::assertStringContainsString('{pkg}@{version}/{path}', $library['mirrors'][0]);
		}

		// A library that the config does not name is not there.
		self::assertNull($this->engine->external_js_library('nosuchlibrary'));
	}

	public function test_the_module_format_of_a_library_is_resolved(): void
	{
		$file		= Ut::file_path(CONFIG_DIR, 'external_js.json');
		$original	= (string) file_get_contents($file);

		try {
			// The mermaid entry chooses the module format: the entry of the
			// config resolves the module profile of the library.
			$config			= json_decode($original, true, flags: JSON_THROW_ON_ERROR);
			$config['mermaid']['format'] = 'module';

			file_put_contents($file, json_encode($config, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));

			$library = $this->engine->external_js_library('mermaid');

			self::assertNotNull($library);
			self::assertSame('module', $library['format']);
			self::assertSame('dist/mermaid.esm.min.mjs', $library['path']);
			self::assertSame('js/external/mermaid/mermaid.esm.min.mjs', $library['local']);
			self::assertSame('dist/chunks', $library['chunks']);
		}
		finally {
			file_put_contents($file, $original);
		}
	}

	public function test_a_library_without_its_format_is_not_valid(): void
	{
		$file		= Ut::file_path(CONFIG_DIR, 'external_js.json');
		$original	= (string) file_get_contents($file);

		$previous_error_log		= ini_get('error_log');
		$error_log				= XML_DIR . '/mathmermaid-nofmt-' . getmypid() . '.log';

		ini_set('error_log', $error_log);

		try {
			// The mermaid entry chooses the module format but the config
			// holds no module profile: the library is not valid.
			$config					= json_decode($original, true, flags: JSON_THROW_ON_ERROR);
			$config['mermaid']['format'] = 'module';
			unset($config['mermaid']['formats']['module']);

			file_put_contents($file, json_encode($config, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));

			$this->database->mermaid_source = 'cdn';

			$this->request('mermaid');

			$footer = $this->engine->get_html_addition('footer');

			self::assertStringNotContainsString('mermaid', mb_strtolower($footer));

			self::assertStringContainsString(
				'holds no "module" format',
				(string) file_get_contents($error_log),
				'The missing format did not go into the log of the server.'
			);
		}
		finally {
			ini_set('error_log', $previous_error_log === false ? '' : $previous_error_log);
			file_put_contents($file, $original);
			@unlink($error_log);
		}
	}

	public function test_a_missing_config_of_the_libraries_loads_no_script(): void
	{
		$file		= Ut::file_path(CONFIG_DIR, 'external_js.json');
		$original	= (string) file_get_contents($file);

		$previous_error_log		= ini_get('error_log');
		$error_log				= XML_DIR . '/mathmermaid-missing-' . getmypid() . '.log';

		ini_set('error_log', $error_log);

		try {
			unlink($file);

			$this->request('math');
			$this->request('mermaid');

			$footer = mb_strtolower($this->engine->get_html_addition('footer'));

			self::assertStringNotContainsString('mathjax', $footer);
			self::assertStringNotContainsString('mermaid', $footer);

			self::assertStringContainsString(
				'is not there',
				(string) file_get_contents($error_log),
				'The missing config of the libraries did not go into the log of the server.'
			);
		}
		finally {
			ini_set('error_log', $previous_error_log === false ? '' : $previous_error_log);
			file_put_contents($file, $original);
			@unlink($error_log);
		}
	}

	public function test_an_invalid_entry_of_the_config_is_skipped(): void
	{
		$file		= Ut::file_path(CONFIG_DIR, 'external_js.json');
		$original	= (string) file_get_contents($file);

		$previous_error_log		= ini_get('error_log');
		$error_log				= XML_DIR . '/mathmermaid-broken-' . getmypid() . '.log';

		ini_set('error_log', $error_log);

		try {
			// The mathjax entry is not valid, the mermaid entry is: the
			// first library is skipped, the second one still loads.
			file_put_contents($file, '{"mathjax": "not-an-entry", "mermaid": {"config": "mermaid_source", "npm": "mermaid", "version": "13.0.0", "format": "classic", "formats": {"classic": {"path": "dist/mermaid.min.js", "local": "js/external/mermaid/mermaid.min.js"}}, "mirrors": ["https://cdn.example.test/{pkg}@{version}/{path}"]}}');

			$this->database->mermaid_source = 'cdn';

			$this->request('math');
			$this->request('mermaid');

			$footer = $this->engine->get_html_addition('footer');

			self::assertStringNotContainsString('mathjax', mb_strtolower($footer));
			self::assertStringContainsString('https://cdn.example.test/mermaid@13.0.0/dist/mermaid.min.js', $footer);

			$log = (string) file_get_contents($error_log);

			self::assertStringContainsString('mathjax', $log);
			self::assertStringContainsString('holds no entry', $log);
		}
		finally {
			ini_set('error_log', $previous_error_log === false ? '' : $previous_error_log);
			file_put_contents($file, $original);
			@unlink($error_log);
		}
	}

	/*\f
	 * The helper of the tests
	 */

	/**
	 * Run a callback with the directory of the sources as the working
	 * directory: the core resolves the paths of the wiki (the formatters,
	 * the actions, the local copies of the libraries) relatively.
	 *
	 * @param callable $callback The callback to run.
	 *
	 * @return mixed			The value of the callback.
	 */
	private function in_source_directory(callable $callback): mixed
	{
		$directory = self::SOURCE_DIR;
		$current	= getcwd();

		self::assertIsString($current, 'The working directory is not readable.');

		chdir($directory);

		try {
			return $callback();
		}
		finally {
			chdir($current);
		}
	}
}
