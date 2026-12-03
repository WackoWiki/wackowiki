<?php

if (!defined('IN_WACKO'))
{
	exit;
}

// <p id="p1249-1" class="auto">
// <hX id="h1249-1" class="heading">

// this formatter WISELY replace <br>s with paragraphs.

// we got pure HTML on input.
if ($text === '' || $text === null)
{
	return;
}

$para	= new Paragrafica($this);
$result	= $para->correct($text);
$this->set_toc_array($para->toc);

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return $result;
