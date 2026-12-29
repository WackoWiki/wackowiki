<?php

declare(strict_types=1);

/**
 * Runs the handlers of the pages of the wiki in the unit tests.
 *
 * A handler of a page is a procedural script: it expects the engine as
 * `$this` and reads the parameters of the request from the superglobals of
 * PHP. The engine includes the script and returns the body of the answer.
 *
 * The wiki runs its handlers with the directory of the sources as the working
 * directory: the handler includes its language files and its template by a
 * relative path. The helper changes the working directory for the time of
 * the call and restores it afterwards.
 */
trait RunsHandlers
{
	use SourceDirectory;

	/**
	 * Run a handler of a page and return the body of its answer.
	 *
	 * @param Wacko  $engine  The engine of the wiki.
	 * @param string $handler The name of the handler.
	 */
	protected function run_handler(Wacko $engine, string $handler): string
	{
		$directory = self::source_directory();
		$current = getcwd();

		if ($current === false)
		{
			throw new RuntimeException('Unable to read the working directory.');
		}

		chdir($directory);

		try {
			return $engine->method($handler);
		}
		catch (ActionRedirect $redirect) {
			// The production ends the request with the redirect: the
			// answer of the request has no body.
			return '';
		}
		catch (ActionJsonResponse $response) {
			// The production ends the request with the JSON answer: the
			// answer of the request has no body.
			return '';
		}
		catch (ActionTerminate $termination) {
			// The production stops the request: the answer of the request
			// has no body.
			return '';
		}
		finally {
			chdir($current);
		}
	}
}
