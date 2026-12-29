<?php

declare(strict_types=1);

/*
 * A stub of the library of the feeds.
 *
 * The action of the feed tells the library where its cache lives. The
 * library writes the cache only when the address of the feed has a scheme:
 * the tests of the suite read a file of the local disk, the cache stays
 * empty and the directory cannot be seen in the answer of the action.
 *
 * The stub records the calls that the action makes, so that a test can see
 * what the action tells the library. It lives in the namespace of the
 * library itself: it must be loaded before the autoloader of the composer
 * can load the real library, so the test that uses it runs in a process of
 * its own.
 */

namespace SimplePie;

class SimplePie
{
	/**
	 * The calls that the action made to the library.
	 *
	 * @var array<string, array<int, array<int, mixed>>>
	 */
	public static array $calls = [];

	/**
	 * Record a call of the action and answer what the library would answer.
	 */
	public function __call(string $name, array $arguments): mixed
	{
		self::$calls[$name][] = $arguments;

		return match ($name)
		{
			'get_items'			=> [],
			'get_item_quantity'	=> 0,
			default				=> null,
		};
	}
}
