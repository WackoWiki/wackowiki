<?php

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var string                    $text
 * @var array<string, mixed>      $options
 * @var string                    $default
 * @var string                    $source
 * @var bool                      $copy_button
 */

if (!defined('IN_WACKO'))
{
	exit;
}

extract(array_merge(['default' => 'wacko', 'source' => $this->tag, 'copy_button' => false], $options));

$div_id = 'cb-' . Ut::random_token(7);
$output = '<!--notypo-->';

if ($copy_button)
{
	$this->copy_to_clipboard();

	$output .= '<button type="button" class="clipb" data-clipboard-target="#' . $div_id . '">' .
		$this->_t('SourceCopyToClipboard') .
		'</button>';
}

$output .= '<pre id="' . $div_id . '" class="code source-handler">';

switch ($default)
{
	case 'wacko':
		// strip comments
		$text = preg_replace('/\n?(%%\(comment\).*?%%|``\(comment\).*?``)([\n\r]*)/uims', '', $text);
		$text = Ut::html($text, false);

		// prepare a text to the conclusion
		$text = preg_replace_callback('/^ +/um',
			function ($matches)
			{
				$m = mb_strlen($matches[0]);
				return str_repeat('&nbsp; ', $m >> 1) . (($m & 1)? '&nbsp;' : '');
			},
			$text);

		$output .= $text;
		break;

	case 'rawhtml':
		$output .= str_replace("\n", '<br>', Ut::html($text));
		break;
}

$output .= '</pre>';
$output .= '<!--/notypo-->';

// The result is returned, it is not written into the output buffer of the
// engine: a string that is already in memory must not be copied a second
// time through the buffer.
return $output;
