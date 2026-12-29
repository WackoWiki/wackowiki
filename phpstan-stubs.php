<?php

declare(strict_types=1);

/**
 * The signature of the adapter of the library of the bad behaviour.
 *
 * The library names the surface of the database of the wiki that it needs:
 * the interface of the library documents that surface, the data layer of the
 * wiki does not implement it (the layer knows nothing of the library, the
 * names of its methods are the names of the wiki).
 *
 * The constructor of the adapter of the library takes any object: the wiki
 * hands its own data layer over to the library, the library narrows it with
 * the type of its own interface. The analyser reads this file instead of the
 * file of the library: the signature of the constructor is the one of the
 * library itself, the type of its documentation is the interface of the
 * library.
 */

namespace BadBehaviour\Adapter;

class WackoWikiAdapter
{
	/**
	 * @param object $db	The data layer of the wiki.
	 */
	public function __construct(object $db)
	{
	}
}
