<?php

declare(strict_types=1);

/**
 * Runs the modules of the administration panel in the unit tests.
 *
 * A module of the administration panel is a procedural script: it declares
 * the function `admin_<mode>()` and the wiki calls it with the engine of
 * the wiki. The script reads the parameters of the request from the
 * superglobals of PHP and writes the screen of the module into the answer.
 *
 * The wiki runs the modules with the directory of the sources as the working
 * directory: the module includes its language files and the common files of
 * the panel by a relative path. The helper changes the working directory for
 * the time of the call and restores it afterwards.
 *
 * The file of a module declares its functions in the global scope: a process
 * that includes the same file twice dies with "Cannot redeclare function".
 * The helper includes every file of the module only once.
 */
trait RunsAdminModules
{
	use SourceDirectory;

	/**
	 * The modules that the process has already included.
	 *
	 * @var array<string, bool>
	 */
	private static array $admin_modules = [];

	/**
	 * The tables and the directories of the backup of the database.
	 *
	 * The common file of the panel declares them, the modules of the
	 * database need them.
	 *
	 * @var array{0: array<string, mixed>, 1: array<string, mixed>}|null
	 */
	private static ?array $admin_database = null;

	/**
	 * Run a module of the administration panel and return the screen of it.
	 *
	 * @param Wacko                $engine The engine of the wiki.
	 * @param string               $mode   The name of the module.
	 * @param array<string, mixed> $get    The parameters of the query.
	 * @param array<string, mixed> $post   The parameters of the form.
	 */
	protected function run_module(Wacko $engine, string $mode, array $get = [], array $post = []): string
	{
		$_GET = $get;
		$_POST = $post;
		$_REQUEST = $get + $post;

		$directory = self::source_directory();
		$current = getcwd();

		if ($current === false)
		{
			throw new RuntimeException('Unable to read the working directory.');
		}

		chdir($directory);

		try {
			$this->include_module($mode);

			[$tables, $directories] = $this->include_database_common($engine);

			$function = 'admin_' . $mode;

			if (!function_exists($function))
			{
				throw new RuntimeException('The module has no function: ' . $function);
			}

			// The panel of the administration sets the context of the
			// page before it calls the module.
			$engine->module = $mode;
			$engine->tag = 'admin.php&mode=' . $mode;
			$engine->context[++$engine->current_context] = $engine->tag;

			ob_start();

			try {
				$function($engine, $mode, $tables, $directories);

				return (string) ob_get_clean();
			}
			catch (ActionRedirect $redirect) {
				// The production ends the request with the redirect: the
				// answer of the request has no body.
				ob_end_clean();

				return '';
			}
			catch (ActionJsonResponse $response) {
				// The production ends the request with the JSON answer: the
				// answer of the request has no body.
				ob_end_clean();

				return '';
			}
			catch (ActionTerminate $termination) {
				// The production stops the request: the answer of the
				// request has no body.
				ob_end_clean();

				return '';
			}
			catch (Throwable $error) {
				ob_end_clean();

				throw $error;
			}
			finally {
				$engine->current_context--;
			}
		}
		finally {
			chdir($current);
		}
	}

	/**
	 * Include the common file of the panel that holds the tables of the
	 * backup of the database.
	 *
	 * The file declares its functions in the global scope, the process
	 * includes it only once.
	 *
	 * @param Wacko $engine The engine of the wiki.
	 *
	 * @return array{0: array<string, mixed>, 1: array<string, mixed>}
	 */
	private function include_database_common(Wacko $engine): array
	{
		if (self::$admin_database !== null)
		{
			return self::$admin_database;
		}

		$tables = [];
		$directories = [];

		unset($tables, $directories);

		include self::source_directory() . '/admin/common/database.php';

		self::$admin_database = [$tables, $directories];

		return self::$admin_database;
	}

	/**
	 * Include the file of a module of the administration panel.
	 *
	 * The file of a module declares its functions in the global scope, the
	 * process includes it only once.
	 *
	 * @param string $mode The name of the module.
	 */
	private function include_module(string $mode): void
	{
		if (isset(self::$admin_modules[$mode]))
		{
			return;
		}

		self::$admin_modules[$mode] = true;

		$file = self::source_directory() . '/admin/module/' . $mode . '.php';

		if (!is_file($file))
		{
			throw new RuntimeException('The module of the wiki is not there: ' . $mode);
		}

		include $file;
	}
}
