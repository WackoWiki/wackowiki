<?php

if (!defined('IN_WACKO'))
{
	exit;
}

$text	= str_replace("\r", '', $text);
$text	= "\u{2592}\n" . $text . "\n";

$parser	= new WackoFormatter($this);

$this->header_count		= 0;
$this->section_count	= 0;

$text	= preg_replace_callback($parser->PRE_REGEX, [&$parser, 'wacko_preprocess'], $text);

// The escaped regions leave the text and a single mark stands in for them:
// the parser runs on the text without the regions and the regions are put
// back at the place of their mark afterwards (the rejoin below). The mark
// is WackoFormatter::ESCAPED_REGION_MARK, a single Private Use Area code
// point that no branch of the regex of the parser matches, therefore no
// parse can split the mark and displace a region.
$texts	= explode('<!--escaped-->', $text);
$wtext	= $texts[0];

for ($i = 2; $i < count($texts); $i = $i + 2)
{
	$wtext = $wtext . WackoFormatter::ESCAPED_REGION_MARK . $texts[$i];
}

$wtext	= preg_replace_callback($parser->MIDDLE_REGEX, [&$parser, 'wacko_middleprocess'], $wtext);
$wtext	= $parser->prepare_blockquotes($wtext);
$wtext	= preg_replace_callback($parser->LONG_REGEX,   [&$parser, 'wacko_callback'],      $wtext);
$wtext	= $parser->normalize_blockquotes($wtext);
$wtexts	= explode(WackoFormatter::ESCAPED_REGION_MARK, $wtext);
$text	= '';

for ($i = 0; $i < count($wtexts); $i++)
{
	$text = $text .
			($wtexts[$i]			?? '') .
			($texts[2 * $i + 1]		?? '');
}

$text	= str_replace("\u{2592}" . "<br>\n", '', $text);
$text	= str_replace("\u{2592}", '', $text);

// we're cutting the last <br>
$text	= preg_replace('/<br>$/u', '', $text);

// close all open tables
$opens	= preg_match_all('/<table/u', $text, $matches);
$closes	= preg_match_all('/<\/table/u', $text, $matches);

if (1 * $closes < 1 * $opens)
{
	$text .= str_repeat('</table>', (1 * $opens - 1 * $closes));
}

// format footnote content
if (!empty($parser->auto_fn['content']))
{
	$footnotes = '';

	foreach ($parser->auto_fn['content'] as $fn_no => $fn)
	{
		// the content is wiki markup and is parsed again, it must therefore not be
		// escaped here - the escaping is done by the parser (wacko_callback)
		$footnote	 =	preg_replace_callback($parser->LONG_REGEX, [&$parser, 'wacko_callback'], $fn);

		// the number of the footnote is used as the value of an attribute and as
		// the text of the link, it is escaped here
		$fn_no		=	Ut::html((string) $fn_no);

		$footnotes	.=	'<dt>[<a title="footnote ' . $fn_no . ' ref" href="#footnote-' . $fn_no . '-ref">' . $fn_no . "</a>]</dt>\n" .
							'<dd id="footnote-' . $fn_no . '">' . $footnote . "</dd>\n";
	}

	// write the footnotes
	$text .=	'<br><br>' .
				'<div class="layout-box" id="footnotes">
					<p><span>' . $this->_t('Footnotes') . "</span></p>\n" .
					"<dl>\n" .
						$footnotes.
					"</dl>\n" .
				'</div>' .
				'<br>';

	$parser->auto_fn['content'] = null;
}

echo $text;
