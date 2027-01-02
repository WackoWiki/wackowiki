<?php

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var string                    $text
 * @var array<string, mixed>      $options
 */

if (!defined('IN_WACKO'))
{
	exit;
}

if ($text === '')
{
	return;
}

$typo = new Typografica(Ut::text($this->db->base_path), $options);

$options['lang'] ??= $this->page['page_lang'] ?? ($this->resync_page_lang ?? $this->user_lang);

// kuso: since dashglued cause rendering bugs in Firefox, this option is now turned off.
$typo->settings['dashglue'] = false;

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return $typo->correct($text);
