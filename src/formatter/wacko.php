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

$host	= new WackoFormatterHost($this);
$parser	= new WackoFormatter($host, $host->context());

$this->header_count		= 0;
$this->section_count	= 0;

return $parser->format($text);
