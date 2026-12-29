<?php

declare(strict_types=1);

/**
 * Runs the fragments of the themes of the wiki in the unit tests.
 *
 * A fragment of a theme is a procedural script: it expects the engine as
 * `$this` and the template of the page as `$tpl`. The engine includes the
 * fragment and renders the template of the theme.
 *
 * The wiki runs its fragments with the directory of the sources as the
 * working directory: the fragment asks the engine for an action and the
 * action includes its language files and its template by a relative path.
 * The helper changes the working directory for the time of the call and
 * restores it afterwards.
 */
trait RunsThemes
{
	use SourceDirectory;

	/**
	 * Render a fragment of a theme and return the body of its answer.
	 *
	 * @param Wacko  $engine  The engine of the wiki.
	 * @param string $section The name of the fragment: header, footer, ...
	 */
	protected function run_theme(Wacko $engine, string $section): string
	{
		$directory = self::source_directory();
		$current = getcwd();

		if ($current === false)
		{
			throw new RuntimeException('Unable to read the working directory.');
		}

		chdir($directory);

		try {
			return $engine->theme_template($section);
		}
		finally {
			chdir($current);
		}
	}
}
