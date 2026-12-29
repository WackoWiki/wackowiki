<?php

declare(strict_types=1);

/**
 * An engine of the wiki that replaces the legacy include.
 *
 * The core of the wiki has a fast way to run the post processor of the pages:
 * it does not copy the answer of the formatter through a buffer of the output.
 * A wiki that replaces the include of the core may do something else with the
 * files of the wiki: the core must then use the include of the wiki and not
 * its own fast way.
 */
final class LegacyIncludeEngine extends Wacko
{
	/**
	 * The files that the wiki has included.
	 *
	 * @var array<int, string>
	 */
	public array $included = [];

	/**
	 * Include a file of the wiki into a buffer.
	 *
	 * The signature of the method is the signature of the core.
	 *
	 * @param string          $__filename The name of the file.
	 * @param string          $__notfound The message that the wiki shows when the file is not there.
	 * @param array|string    $__vars     The variables of the file.
	 * @param string          $__path     The directories of the file.
	 *
	 * @return string|false The answer of the file.
	 */
	public function include_buffered(string $__filename, string $__notfound = '', array|string $__vars = '', string $__path = ''): string|false
	{
		$this->included[] = $__filename;

		return parent::include_buffered($__filename, $__notfound, $__vars, $__path);
	}
}
