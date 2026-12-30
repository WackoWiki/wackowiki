<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__) . '/support/CssStyleSheet.php';

/**
 * The colour scheme of the stylesheets of the wiki.
 *
 * The wiki has two faces for the colour scheme: the visitor who has chosen a
 * scheme sees the rules of the attribute `data-theme`, the visitor who has
 * chosen the automatic mode sees the rules of the query of the browser. Every
 * rule of the query of the browser needs a twin in the attribute `data-theme`.
 *
 * The stylesheets must also tell the browser which scheme they use: the
 * native widgets of the browser (the scrollbars, the selection, the fields of
 * a form) follow the property `color-scheme`.
 */
final class ThemeColorSchemeTest extends UnitTestCase
{
	/**
	 * The stylesheets of the wiki.
	 *
	 * The stylesheet of the installer speaks of the scheme as well: it is
	 * always in the automatic mode, but it keeps the two faces of the wiki.
	 *
	 * @return list<string>
	 */
	private function stylesheets(): array
	{
		$files = glob(dirname(__DIR__, 3) . '/src/theme/default/css/*.css') ?: [];
		$files = array_merge($files, glob(dirname(__DIR__, 3) . '/src/admin/style/*.css') ?: []);
		$files = array_merge($files, glob(dirname(__DIR__, 3) . '/src/setup/css/*.css') ?: []);

		sort($files);

		return $files;
	}

	public function test_every_rule_of_browser_has_its_twin_in_attribute(): void
	{
		foreach ($this->stylesheets() as $file) {
			$sheet = CssStyleSheet::read($file);
			$missing = $sheet->rules_without_twin();

			self::assertSame(
				[],
				$missing,
				basename($file) . ': the rules of the browser have no twin in the attribute data-theme: '
					. implode(', ', $missing)
			);
		}
	}

	public function test_stylesheets_tell_browser_their_scheme(): void
	{
		// The palette of the wiki, the palette of the panel and the palette
		// of the installer tell the browser their scheme: the native widgets
		// of the browser follow it.
		$palettes = [
			dirname(__DIR__, 3) . '/src/theme/default/css/default.css',
			dirname(__DIR__, 3) . '/src/admin/style/backend.css',
			dirname(__DIR__, 3) . '/src/setup/css/installer.css',
		];

		foreach ($palettes as $file) {
			$text = (string) file_get_contents($file);

			self::assertStringContainsString(
				'color-scheme',
				$text,
				basename($file) . ': the stylesheet does not tell the browser its colour scheme.'
			);
		}
	}

	public function test_the_dark_scheme_rethemes_the_mermaid_diagrams(): void
	{
		// Mermaid 13 reads its colours from the --mermaid-* custom properties
		// (output.cssVariables): the dark scheme of the wiki re-themes the
		// diagrams by setting them. Only the parts that sit on the transparent
		// page background turn light - the message text, the titles, the
		// arrows, the lifelines and the edges; the boxes keep their light
		// colours.
		$sheet = (string) file_get_contents(dirname(__DIR__, 3) . '/src/theme/default/css/default.css');

		// The two faces of the colour scheme: the attribute of the visitor
		// who chose a scheme and the query of the browser for the automatic
		// mode. The twin of the query is guarded by the twin test of this
		// class.
		self::assertStringContainsString(
			':root[data-theme="dark"] .mermaid-wrapper {',
			$sheet,
			'The dark attribute rule of the mermaid diagrams is not in the stylesheet.'
		);

		self::assertStringContainsString(
			':root:not([data-theme="light"]) .mermaid-wrapper {',
			$sheet,
			'The dark query rule of the mermaid diagrams is not in the stylesheet.'
		);

		foreach ([
			'--mermaid-textColor',
			'--mermaid-signalTextColor',
			'--mermaid-titleColor',
			'--mermaid-signalColor',
			'--mermaid-actorLineColor',
			'--mermaid-lineColor',
			'--mermaid-arrowheadColor',
			'--mermaid-transitionColor',
			'--mermaid-transitionLabelColor',
		] as $hook) {
			self::assertStringContainsString(
				$hook . ':',
				$sheet,
				'The dark scheme does not set ' . $hook . ' of Mermaid.'
			);
		}
	}

	public function test_palette_of_panel_knows_every_colour_it_uses(): void
	{
		$backend = (string) file_get_contents(dirname(__DIR__, 3) . '/src/admin/style/backend.css');
		$wiki = (string) file_get_contents(dirname(__DIR__, 3) . '/src/admin/style/wiki.css');

		// the palette of the panel
		preg_match('/:root\s*\{(.*?)\n\}/s', $backend, $match);

		self::assertNotEmpty($match, 'The panel of the administration has no palette.');

		preg_match_all('/(--ap-[a-z0-9-]+)\s*:/', $match[1], $names);

		$declared = array_unique($names[1]);

		preg_match_all('/var\((--ap-[a-z0-9-]+)\)/', $backend . $wiki, $used);

		foreach (array_unique($used[1]) as $name) {
			self::assertContains(
				$name,
				$declared,
				'The panel of the administration uses a colour that its palette does not know: ' . $name
			);
		}
	}
}
