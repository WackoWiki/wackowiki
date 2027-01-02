<?php

/**
 * The operations of the host that PostWacko calls.
 *
 * Resolving links and executing actions require the wiki; the post processor
 * reaches both through this host.
 */
interface PostWackoHost
{
	/**
	 * Build a link of the wiki.
	 */
	public function link(
		string $tag,
		string $method = '',
		string $text = '',
		string $title = '',
		bool $track = true,
		bool $safe = false,
		bool $anchor_link = true,
		bool $meta_direct = true
	): string;

	/**
	 * Execute an action of the wiki.
	 *
	 * @param array<string, mixed>	$params			The parameters of the action.
	 * @param bool					$link_tracking	Whether the links of the action are tracked.
	 */
	public function action(string $action, array $params = [], bool $link_tracking = false): string;

	/**
	 * The actions that are allowed in the diff view.
	 *
	 * @return list<string>
	 */
	public function diff_actions(): array;
}
