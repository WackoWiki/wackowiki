<?php

declare(strict_types=1);

/**
 * Runs the actions of the wiki in the unit tests.
 *
 * An action is a procedural script: it expects the engine as `$this` and the
 * parameters of the action in variables of their own name. The engine runs
 * it and returns the body of the answer.
 *
 * The wiki runs its actions with the directory of the sources as the working
 * directory: the action includes its language files and its template by a
 * relative path. The helper changes the working directory for the time of
 * the call and restores it afterwards.
 */
trait RunsActions
{
	use SourceDirectory;

	/**
	 * Run an action and return the body of its answer.
	 *
	 * @param Wacko                  $engine The engine of the wiki.
	 * @param string                 $action The name of the action.
	 * @param array<string, mixed>   $params The parameters of the action.
	 */
	protected function run_action(Wacko $engine, string $action, array $params = []): string
	{
		$directory = self::source_directory();
		$current = getcwd();

		if ($current === false)
		{
			throw new RuntimeException('Unable to read the working directory.');
		}

		chdir($directory);

		try {
			return $engine->action($action, $params);
		}
		catch (ActionRedirect $redirect) {
			// The production ends the request with the redirect: the
			// answer of the request has no body.
			return '';
		}
		finally {
			chdir($current);
		}
	}
}
