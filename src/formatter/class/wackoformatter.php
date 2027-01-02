<?php

/*
* WackoFormatter.
*
* Formats text with wacko-formatting.
* Links and actions aren't processed. It's processed by PostWacko formatter
*/

class WackoFormatter
{
	/**
	 * The host of the formatter.
	 */
	private FormatterHost $host;

	/**
	 * The explicit configuration and render context.
	 */
	private FormatterContext $context;

	/**
	 * The syntax patterns of the host.
	 *
	 * @var array<string, string>
	 */
	private array $patterns;

	/**
	 * The id of the page that is rendered (or the hash of a page that does
	 * not exist yet).
	 */
	public int|string|null $page_id = null;

	/**
	 * Whether the formatter reads a table.
	 */
	public bool $table_scope = false;
	public int $old_indent_level	= 0;

	/**
	 * The tags that close the lists that are open.
	 *
	 * @var list<string>
	 */
	public array $indent_closers	= [];
	public int $tdold_indent_level	= 0;

	/**
	 * The automatic footnotes of the page.
	 *
	 * @var array{count: int, content: array<array-key, string>|null}
	 */
	public array $auto_fn			= ['count' => 0, 'content' => null];

	/**
	 * The tags that close the lists that are open in a table.
	 *
	 * @var list<string>
	 */
	public array $tdindent_closers	= [];
	public bool $br					= true;
	public bool $caption			= false;
	public bool $intable			= false;
	public bool $intable_br			= false;
	public int $cols				= 0;
	public string $LONG_REGEX;
	public string $MIDDLE_REGEX;
	public string $PRE_REGEX;
	public string $INTERWIKI_PATTERN;
	private string|int|null $tdold_indent_type = null;
	private string|int|null $old_indent_type = null;

	/**
	 * The rendering state of the quotations that are open.
	 *
	 * @var list<array{
	 *	closers: list<string>,
	 *	level: int,
	 *	type: string|int|null,
	 *	td_closers: list<string>,
	 *	td_level: int,
	 *	td_type: string|int|null,
	 *	br: bool
	 * }>
	 */
	private array $blockquote_stack = [];

	private const MAX_BLOCKQUOTE_DEPTH = 16;
	private const BLOCKQUOTE_OPEN = '<!--blockquote:open-->';
	private const BLOCKQUOTE_CLOSE = '<!--blockquote:close-->';

	/** Block-level HTML tags used to classify <# #> content. */
	private const BLOCK_TAGS =
		'div|table|pre|p|ul|ol|dl|form|section|article|blockquote|h[1-6]|fieldset|figure|details|summary|nav|main|aside|header|footer';

	private const HEADER_REGEX =
		'\n[ \t]*(?<hdr_delim>={2,7})(?![=])(?<hdr_text>[^\n]*?)(?<![=])(?<hdr_close>={2,7})(?![=])(?=[ \t]*(?:\r?\n|$))';

	/**
	 * The mark that stands in for an escaped region while the parser works.
	 *
	 * The regions that the first pass escapes leave the text and the mark
	 * stands in for them (src/formatter/wacko.php): the parser runs on the
	 * text without the regions and the regions are put back at the place of
	 * their mark afterwards. The mark is a single Private Use Area code
	 * point: every branch of LONG_REGEX builds its characters of \p{L},
	 * \p{M}, \p{Nd}, [[:alnum:]] or explicit ASCII punctuation, therefore no
	 * branch matches the mark, and the mark is a single character, therefore
	 * no match can consume part of it and split the pair.
	 */
	public const ESCAPED_REGION_MARK = "\u{E000}";

	/**
	 * @var list<string>
	 */
	public array $colors			= [
		'blue',
		'green',
		'red',
		'yellow',
	];
	/**
	 * @var list<string>
	 */
	public array $x11_colors		= [
		'aliceblue', 'antiquewhite', 'aqua', 'aquamarine', 'azure', 'beige', 'bisque',
		'black', 'blanchedalmond', 'blue', 'blueviolet', 'brown', 'burlywood', 'cadetblue',
		'chartreuse', 'chocolate', 'coral', 'cornflowerblue', 'cornsilk', 'crimson', 'cyan',
		'darkblue', 'darkcyan', 'darkgoldenrod', 'darkgray', 'darkgreen', 'darkkhaki',
		'darkmagenta', 'darkolivegreen', 'darkorange', 'darkorchid', 'darkred', 'darksalmon',
		'darkseagreen', 'darkslateblue', 'darkslategray', 'darkturquoise', 'darkviolet',
		'deeppink', 'deepskyblue', 'dimgray', 'dodgerblue', 'firebrick', 'floralwhite',
		'forestgreen', 'fuchsia', 'gainsboro', 'ghostwhite', 'gold', 'goldenrod', 'gray',
		'green', 'greenyellow', 'honeydew', 'hotpink', 'indianred', 'indigo', 'ivory',
		'khaki', 'lavender', 'lavenderblush', 'lawngreen', 'lemonchiffon', 'lightblue',
		'lightcoral', 'lightcyan', 'lightgoldenrodyellow', 'lightgreen', 'lightgrey',
		'lightpink', 'lightsalmon', 'lightseagreen', 'lightskyblue', 'lightslategray',
		'lightsteelblue', 'lightyellow', 'lime', 'limegreen', 'linen', 'magenta', 'maroon',
		'mediumaquamarine', 'mediumblue', 'mediumorchid', 'mediumpurple', 'mediumseagreen',
		'mediumslateblue', 'mediumspringgreen', 'mediumturquoise', 'mediumvioletred',
		'midnightblue', 'mintcream', 'mistyrose', 'moccasin', 'navajowhite', 'navy',
		'oldlace', 'olive', 'olivedrab', 'orange', 'orangered', 'orchid', 'palegoldenrod',
		'palegreen', 'paleturquoise', 'palevioletred', 'papayawhip', 'peachpuff', 'peru',
		'pink', 'plum', 'powderblue', 'purple', 'red', 'rosybrown', 'royalblue', 'saddlebrown',
		'salmon', 'sandybrown', 'seagreen', 'seashell', 'sienna', 'silver', 'skyblue',
		'slateblue', 'slategray', 'snow', 'springgreen', 'steelblue', 'tan', 'teal', 'thistle',
		'tomato', 'turquoise', 'violet', 'wheat', 'white', 'whitesmoke', 'yellow', 'yellowgreen',
		'xblue', 'xgreen', 'xred', // x-replacement for X11 colors to highlight text
	];

	/**
	 * The constructor of the formatter.
	 *
	 * @param FormatterHost		$host		The host of the formatter.
	 * @param FormatterContext	$context	The configuration and render context.
	 */
	function __construct(FormatterHost $host, FormatterContext $context)
	{
		$this->host		= $host;
		$this->context	= $context;
		$this->patterns	= $host->patterns();

		// interwiki link: "prefix:target"
		// the target may contain a percent encoded text fragment ("#:~:text=hello%20world"),
		// therefore the percent sign has to be allowed as well; the target contains no
		// exclamation mark - "!!" is the delimiter of a cite and a literal exclamation
		// mark in a target is written "%21"
		$this->INTERWIKI_PATTERN = '[[:alnum:]]+:[' . $this->patterns['ALPHANUM_P'] . '\.][' . $this->patterns['ALPHANUM_P'] . '\.\~\$\&\'\(\)\*\+\,\;\=\:\@\?\#\%]';

		$this->LONG_REGEX =
			'/(' .
			// escaped text
			"<!--escaped-->.*?<!--escaped-->|" .
			// html comments
			#"<!--.*-->|" .
			// definition  (?...?)
			"\(\?(\S+?)([ \t]+([^\n]+?))?\?\)|" .
			// bracket links [[tag description]] or ((tag description))
			($this->context->disable_bracketslinks
				? ''
				: "\[\[(\S+?)([ \t]+([^\n]+?))?\]\]|" .
				  "\(\((\S+?)([ \t]+([^\n]+?))?\)\)|") .
			// citated  > ... or  >> ...
			"\n[ \t]*>+[^\n]*|" .
			// blockquote delimiters (balanced by prepare_blockquotes())
			"<\[|\]>|" .
			// small text ++...++
			"\+\+\S\+\+|" .
			"\+\+(\S[^\n]*?\S)\+\+|" .
			// link ...://... or [mailto|xmpp]:...@...
			"\b[[:alpha:]]+:\/\/" . $this->patterns['URI'] . "+|(mailto|xmpp)\:[[:alnum:]\-\_\.]+\@[[:alnum:]\-\_\.]+|" .
			// geo: | tel:
			"(geo|tel)\:[" . $this->patterns['ALPHANUM_P'] . "\.\~\!\$\&\'\(\)\*\+\,\;\=\:\@\?\#]+|" .
			// highlighting  ??...??
			"\?\?\S\?\?|" .
			"\?\?(\S.*?\S)\?\?|" .
			// \\\\...
			"\\\\\\\\[" . $this->patterns['ALPHANUM_P'] . "\-\_\\\!\.]+|" .
			// bold text **...**
			"\*\*[^\n]*?\*\*|" .
			// code ##...##
			($this->context->legacy_inline_code
				? "\#\#[^\n]*?\#\#|"
				: '') .
			// note !!...!!
			"\!\!\S\!\!|" .
			"\!\!(\S.*?\S)\!\!|" .
			// underline __...__
			"__[^\n]*?__|" .
			// superscript ^^...^^
			"\^\^\S*?\^\^|" .
			// subscript ,,...,,
			",,\S*?,,|" .
			// deleted text for diff
			// inserted text for diff
			"<!--markup:1:begin-->\S<!--markup:1:end-->|" .
			"<!--markup:2:begin-->\S<!--markup:2:end-->|" .
			"<!--markup:1:begin-->(\S.*?\S)<!--markup:1:end-->|" .
			"<!--markup:2:begin-->(\S.*?\S)<!--markup:2:end-->|" .
			// tables #|| #| ||...|| ||# |#
			"\#\|\||" .
			"\#\|(?:\((?:\s*\w+\s*=\s*(?:\"([^)\"]+)\"|([^)\s]+))\s*)+\))?|" .
			"\|\|\#|" .
			"\|\#|" .
			"\|\|.*?\|\||" .
			"\*\|.*?\|\*|" .
			// colgroup
			"\!\|.*?\|\!|" .
			"\^\|.*?\|\||" .
			// caption
			"\?\|.*?\|\?|" .
			// symbols < or >
			"<|>|" .
			// italic //...//
			"\/\/[^\n]*?(?<!http:|https:|ftp:|file:|nntp:)\/\/|" .
			// headers
			self::HEADER_REGEX . '|' .
			// separator
			"-{4,}|" .
			// line break
			"---[ \t]*(?=(?<eol>\n))|---[ \t]*|" .
			// strikethrough
			"--\S--|" .
			"--(\S.*?[^- \t\n\r])--|" .
			// list including multilevel
			"\n(\t+|([ ]{2})+)(-|\*|([a-zA-Z]{1,3}|[ivIV]+|(\d{1,3}))[\.\)](\#\d{1,3})?)?|" .
			// media links
			"file:((\.\.|!)?\/)?[\p{L}\p{Nd}][\p{L}\p{Nd}\/\-\_\.]+\.(" . $this->patterns['AUDIO'] . '|' . $this->patterns['BITMAP'] . '|' . $this->patterns['DRAWING'] . '|' . $this->patterns['VIDEO'] . ")(\?[[:alnum:]\&]+)?|" .
			// interwiki links
			"\b" . $this->INTERWIKI_PATTERN . "+|" .
			// disabled WikiNames
			"~([^ \t\n]+)|" .
			// wiki links (beside actions)
			($this->context->disable_wikilinks
				? ''
				: "(~?)(?<=[^\." . $this->patterns['ALPHANUM_P'] . "]|^)(((\.\.|!)?\/)?" . $this->patterns['UPPER'] . $this->patterns['LOWER'] . "+" . $this->patterns['UPPERNUM'] . $this->patterns['ALPHANUM'] . "*)\b|") .
			"\n)/usm";

		$this->PRE_REGEX =
			"/(" .
			// raw HTML <#...#> — MUST be before ""..."" so empty
			// attributes like class="" are not taken as escaped quotes
			($this->context->allow_rawhtml
				? '\<#.*?\#>|'
				: '') .
			// inline code ##...##
			// The delimiter is a *run* of '#', not a fixed pair of characters:
			// the opening run has a length of N (N >= 2), the closing run must
			// be a maximal run of exactly N characters. Runs with fewer '#' are
			// content, therefore a literal '##' is written '### ## ###'.
			($this->context->legacy_inline_code
				? ''
				: '(?<!#)(?<code_delim>\#{2,})(?!#)[^\n]*?(?<!#)(?P=code_delim)(?!#)|') .
			// formatter  %%...%% and ``...``
			// The delimiter is a maximal run of the delimiter character, the
			// closing run must have the same length. A run of a different
			// length is content ("%%% ... %% ... %%%" shows the inner "%%").
			($this->context->disable_formatters
				? ''
				: '(?<!`)(?<bt_fence>`{2,})(?!`).*?(?<!`)(?P=bt_fence)(?!`)|' .
				  '(?<!%)(?<pct_fence>%{2,})(?!%).*?(?<!%)(?P=pct_fence)(?!%)|') .
			// escaped ~...
			"~([^ \t\n]+)|" .
			// escaped  ""...""
			"\"\".*?\"\"|" .
			// action  {{...}}
			"\{\{.*?\}\}|" .
			// escaped text
			"<!--escaped-->.*?<!--escaped-->" .
			")/usm";

		$this->MIDDLE_REGEX =
			"/(" .
			// escaped  ~...
			"~([^ \t\n]+)|" .
			// escaped text
			"<!--escaped-->.*?<!--escaped-->" .
			")/usm";
	}

	/**
	 * Format a text with the multi-pass pipeline of the wiki.
	 *
	 * The parser state lives on this object, the host supplies links,
	 * highlighting, safe HTML, section counters and the footnote label.
	 */
	public function format(string $text): string
	{
		$text	= str_replace("\r", '', $text);
		$text	= "\u{2592}\n" . $text . "\n";

		$text	= preg_replace_callback($this->PRE_REGEX, [&$this, 'wacko_preprocess'], $text) ?? $text;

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
			$wtext = $wtext . self::ESCAPED_REGION_MARK . $texts[$i];
		}

		$wtext	= preg_replace_callback($this->MIDDLE_REGEX, [&$this, 'wacko_middleprocess'], $wtext) ?? $wtext;
		$wtext	= $this->prepare_blockquotes($wtext);
		$wtext	= preg_replace_callback($this->LONG_REGEX,   [&$this, 'wacko_callback'],      $wtext) ?? $wtext;
		$wtext	= $this->normalize_blockquotes($wtext);
		$wtexts	= explode(self::ESCAPED_REGION_MARK, $wtext);
		$text	= '';

		for ($i = 0; $i < count($wtexts); $i++)
		{
			$text = $text .
					$wtexts[$i] .
					($texts[2 * $i + 1]		?? '');
		}

		$text	= str_replace("\u{2592}" . "<br>\n", '', $text);
		$text	= str_replace("\u{2592}", '', $text);

		// we're cutting the last <br>
		$text	= preg_replace('/<br>$/u', '', $text) ?? $text;

		// close all open tables
		$opens	= preg_match_all('/<table/u', $text, $matches);
		$closes	= preg_match_all('/<\/table/u', $text, $matches);

		if (1 * $closes < 1 * $opens)
		{
			$text .= str_repeat('</table>', (1 * $opens - 1 * $closes));
		}

		// format footnote content
		if (!empty($this->auto_fn['content']))
		{
			$footnotes = '';

			foreach ($this->auto_fn['content'] as $fn_no => $fn)
			{
				// the content is wiki markup and is parsed again, it must therefore not be
				// escaped here - the escaping is done by the parser (wacko_callback)
				$footnote	 =	preg_replace_callback($this->LONG_REGEX, [&$this, 'wacko_callback'], $fn) ?? '';

				// the number is used as attribute value and as text (it is restricted to
				// "[\p{L}\d*†‡§‖¶]", the escaping is only a safety net)
				$fn_no		=	FormatterText::html((string) $fn_no);

				$footnotes	.=	'<dt>[<a title="footnote ' . $fn_no . ' ref" href="#footnote-' . $fn_no . '-ref">' . $fn_no . "</a>]</dt>\n" .
									'<dd id="footnote-' . $fn_no . '">' . $footnote . "</dd>\n";
			}

			// write the footnotes
			$text .=	'<br><br>' .
						'<div class="layout-box" id="footnotes">
						<p><span>' . $this->host->translate('Footnotes') . "</span></p>\n" .
						"<dl>\n" .
							$footnotes.
						"</dl>\n" .
					'</div>' .
					'<br>';

			$this->auto_fn['content'] = null;
		}

		return $text;
	}

	/**
	 * Classify raw HTML as block or inline for Paragrafica handling.
	 * Block content is wrapped in <ignore> so it acts as a paragraph boundary.
	 */
	private function classify_raw_html(string $html): string
	{
		$clean = (string) preg_replace('/<!--.*?-->/s', '', $html);

		if (preg_match('/<(' . self::BLOCK_TAGS . ')(\s|>|\/)/i', $clean))
		{
			return 'block';
		}

		if (preg_match('/\n\s*\n/', $clean))
		{
			return 'block';
		}

		return 'inline';
	}

	function indent_close(): string
	{
		$result = '';

		if ($this->intable)
		{
			$closers = &$this->tdindent_closers;
		}
		else
		{
			$closers = &$this->indent_closers;
		}

		$c = count($closers);

		for ($i = 0; $i < $c; $i++)
		{
			$result .= (string) array_pop($closers);
		}

		if ($this->intable)
		{
			$this->tdold_indent_level	= 0;
		}
		else
		{
			$this->old_indent_level		= 0;
		}

		return $result;
	}

	/**
	 * The first pass of the formatter of the wiki.
	 *
	 * @param array<int|string, string|null>	$things	The matches of the formatter.
	 */
	function wacko_preprocess(array $things): string
	{
		$formatter	= '';
		$output		= '';
		$thing		= (string) ($things[1] ?? '');
		$callback	= [&$this, 'wacko_preprocess'];

		// escaped ~...
		if (!empty($thing[0]) && $thing[0] == '~')
		{
			if ($thing[1] == '~')
			{
				return '~~' . $this->wacko_preprocess(['', mb_substr($thing, 2)]);
			}
		}

		// escaped text
		if (preg_match('/^<!--escaped-->(.*)<!--escaped-->$/us', $thing, $matches))
		{
			return $matches[1];
		}
		// raw HTML <#...#>
		// Matched in PRE_REGEX before ""..."" so class="" stays intact.
		// Returned as <!--escaped--> so LONG_REGEX never sees the payload
		// (no strikethrough on --notypo--, no wiki parse of inner **).
		else if ($this->context->allow_rawhtml
			&& preg_match('/^<#(.*?)#>$/us', $thing, $matches))
		{
			$html = $matches[1];
			$type = $this->classify_raw_html($html);

			if (!$this->context->disable_safehtml)
			{
				$html = $this->host->format($html, 'safehtml');
			}

			if ($type === 'block')
			{
				$wrapped = '<ignore><!--notypo-->' . $html . '<!--/notypo--></ignore>';
			}
			else
			{
				$wrapped = '<!--notypo-->' . $html . '<!--/notypo-->';
			}

			return '<!--escaped-->' . $wrapped . '<!--escaped-->';
		}
		// escaped  ""...""
		else if (preg_match('/^\"\"(.*)\"\"$/us', $thing, $matches))
		{
			return
				'<!--escaped--><!--notypo-->' .
					str_replace("\n", '<br>', FormatterText::html($matches[1])) .
				'<!--/notypo--><!--escaped-->';
		}
		// inline code ##...##
		else if (!$this->context->legacy_inline_code
			&& preg_match('/^(?<!#)(?<code_delim>\#{2,})(?!#)(?<code_content>[^\n]*?)(?<!#)(?P=code_delim)(?!#)$/us', $thing, $matches))
		{
			$content = $matches['code_content'];

			// strip one leading and trailing space if both are present and the content is not all spaces
			if (strlen($content) > 1
				&& $content[0] === ' '
				&& substr($content, -1) === ' '
				&& trim($content) !== '')
			{
				$content = substr($content, 1, -1);
			}

			return
				'<!--escaped-->' .
				'<code><!--notypo-->' . FormatterText::html($content) . '<!--/notypo--></code>' .
				'<!--escaped-->';
		}
		// formatter text  %%...%% and ``...``
		else if (  preg_match('/^(`{2,})(.*)(?<!`)\1(?!`)$/us',		$thing, $matches1)
				|| preg_match('/^(\%{2,})(.*)(?<!\%)\1(?!%)$/us',	$thing, $matches2))
		{
			// check if a formatter has been specified
			$code = $matches1[2] ?? $matches2[2];

			// The formatter of the code always knows its parameters: the
			// formatter of the wiki asks for a list.
			$params = [];

			if (preg_match('/^\(\s*(.*?)\)(.*)$/us', $code, $matches))
			{
				$code = $matches[2];

				if ($matches[1])
				{
					// check for formatter parameters
					$sep = mb_strpos($matches[1], ' ');

					if ($sep === false)
					{
						$formatter	= $matches[1];
					}
					else
					{
						$formatter	= mb_substr($matches[1], 0, $sep);
						$p			= ' ' . mb_substr($matches[1], $sep) . ' ';
						$c			= 0;

						preg_match_all('/(([^\s=]+)(\s*=\s*((\"(.*?)\")|([^\"\s]+)))?)\s/u', $p, $matches, PREG_SET_ORDER);

						foreach ($matches as $m)
						{
							// The value of the parameter is either quoted ("...")
							// or plain, the group of the plain value is not there
							// when the quoted value is there.
							$value			= isset($m[3]) && $m[3]
								? (!empty($m[5]) ? ($m[6] ?? '') : ($m[7] ?? '1'))
								: '1';
							$params[$c]		= $value;
							$params[$m[2]]	= $value;

							if ($c == 0)
							{
								$params['_default'] = $m[2];
							}

							$c++;
						}
					}
				}
			}

			// no formatter specified, use default
			if ($formatter == '')
			{
				$formatter = 'code';
			}

			// TODO: Trim empty, whitespace only lines at the beginning
			// disabled trim($code), whitespace (or other characters) might be intentional in code examples
			$code = ltrim($code, "\n\r\0");
			$code = rtrim($code);

			$result = $this->host->format($code, 'highlight/' . $formatter, $params);

			// add wrapper
			$wrapper_name = FormatterText::text($params['wrapper'] ?? '');

			if ($wrapper_name !== '' && $wrapper_name != 'none')
			{
				$wrapper			= 'wrapper_' . $wrapper_name;
				$params['wrapper']	= ''; // no recursion
				$result				= $this->host->format(trim($result), 'highlight/' . $wrapper, $params);
			}

			$output .= $result;

			return '<!--escaped-->' . $output . '<!--escaped-->';
		}
		// action  {{...}}
		else if (preg_match('/^\{\{(.*?)\}\}$/us', $thing, $matches))
		{
			// used in paragrafica, too
			// the action is placed inside an HTML comment and is delimited by markers,
			// it must neither terminate the comment ("-->") nor contain the markers
			// themselves, otherwise the rest of the action would end up as raw HTML
			$action	= str_replace('-->', '--&gt;', str_replace("\n", ' ', $matches[1]));

			return
				'<!--escaped--><ignore><!--notypo--><!--action:begin-->' .
					$action .
				'<!--action:end--><!--/notypo--></ignore><!--escaped-->';
		}

		// if we reach this point, it must have been an accident
		return $thing;
	}

	/**
	 * The second pass of the formatter of the wiki.
	 *
	 * @param array<int|string, string|null>	$things	The matches of the formatter.
	 */
	function wacko_middleprocess(array $things): string
	{
		$thing		= (string) ($things[1] ?? '');
		$callback	= [&$this, 'wacko_callback'];

		if (!empty($thing[0]) && $thing[0] == '~')
		{
			if ($thing[1] == '~')
			{
				return '~~' . $this->wacko_middleprocess( ['', mb_substr($thing, 2)] );
			}
		}

		// escaped text
		if (preg_match('/^<!--escaped-->(.*)<!--escaped-->$/us', $thing, $matches))
		{
			return $matches[1];
		}

		return $thing;
	}

	/**
	 * The third pass of the formatter of the wiki.
	 *
	 * @param array<int|string, string|null>	$things	The matches of the formatter.
	 */
	function wacko_callback(array $things): string
	{
		$result		= '';
		$li			= '';
		$thing		= (string) ($things[1] ?? '');
		$callback	= [&$this, 'wacko_callback'];

		// Resolve page_id for header anchors with explicit priority:
		// 1. formatter_page_id: explicit override for compilation context
		//    (comments being rendered outside the active page context, bulk resync)
		// 2. page['page_id']: the currently active page (normal rendering)
		if ($this->context->page_id !== null)
		{
			$this->page_id = $this->context->page_id;
		}

		if (!$this->page_id || $this->context->new_comment)
		{
			// for new page or comment with not yet created db record
			// temporary random hashid for paragrafica (toc, p)
			$this->page_id = substr((string) hash('crc32', (string) $this->host->current_time()), 0, 5);
		}

		// convert HTML thingies
		if ($thing == '<')
		{
			return '&lt;';
		}
		else if ($thing == '>')
		{
			return '&gt;';
		}
		// escaped text
		else if (preg_match('/^<!--escaped-->(.*)<!--escaped-->$/us', $thing, $matches))
		{
			return $matches[1];
		}
		// table begin
		else if ($thing == '#||')
		{
			$this->br			= false;
			$this->cols			= 0;
			$this->intable_br	= true;
			$this->table_scope	= true;

			return '<table class="dtable">';
		}
		else if (preg_match('/^\#\|((?:\((?:\s*\w+\s*=\s*(?:\"([^)\"]+)\"|([^)\s]+))\s*)+\)))?$/us', $thing, $matches))
		{
			$this->br			= false;
			$this->cols			= 0;
			$this->intable_br	= true;
			$this->table_scope	= true;

			$attr[] = 'class="usertable"';

			if (isset($matches[1]))
			{
				$table_attr	= $this->table_attr($matches[1], 'table');
				$attr		= $table_attr[0] ?? [];
			}

			return '<table ' . implode('', $attr) . '>';
		}
		// table end
		else if (($thing == '|#' || $thing == '||#') && $this->table_scope)
		{
			$this->br			= false;
			$this->caption		= false;
			$this->intable_br	= false;
			$this->table_scope	= false;

			return '</table>';
		}
		// table colgroup
		else if (preg_match('/^\!\|(.*?)\|\!$/us', $thing, $matches) && $this->table_scope)
		{
			return $this->table_cols($matches[1]);
		}
		// table caption
		else if (preg_match('/^\?\|(.*?)\|\?$/us', $thing, $matches) && $this->table_scope)
		{
			if ($this->caption)
			{
				return ''; // there can be only one caption
			}

			$this->caption	= true;
			$attr			= [];
			$table_attr		= $this->table_attr($matches[1], 'caption');
			$attr			= $table_attr[0] ?? [];
			$data			= $table_attr[1] ?? $matches[1];

			return "\t" . '<caption ' . implode('', $attr) . '>' . preg_replace_callback($this->LONG_REGEX, $callback, $data) . '</caption>';
		}
		// table head columns
		else if (preg_match('/^\*\|(.*?)\|\*$/us', $thing, $matches) && $this->table_scope)
		{
			return $this->table_rows($matches[1], $callback, 1);
		}
		// table head column or head row
		else if (preg_match('/^\^\|(.*?)\|\|$/us', $thing, $matches) && $this->table_scope)
		{
			return $this->table_rows($matches[1], $callback, 2);
		}
		// table row and cells
		else if (preg_match('/^\|\|(.*?)\|\|$/us', $thing, $matches) && $this->table_scope)
		{
			return $this->table_rows($matches[1], $callback);
		}
		// deleted
		else if (preg_match('/^<!--markup:1:begin-->((\S.*?\S)|(\S))<!--markup:1:end-->$/us', $thing, $matches))
		{
			$this->br = false;

			return '<del class="diff">' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</del>';
		}
		// inserted
		else if (preg_match('/^<!--markup:2:begin-->((\S.*?\S)|(\S))<!--markup:2:end-->$/us', $thing, $matches))
		{
			$this->br = false;

			return '<ins class="diff">' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</ins>';
		}
		// bold
		else if (preg_match('/^\*\*(.*?)\*\*$/u', $thing, $matches))
		{
			return '<strong>' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</strong>';
		}
		// italic
		else if (preg_match('/^\/\/(.*?)\/\/$/u', $thing, $matches))
		{
			return '<em>' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</em>';
		}
		// underline
		else if (preg_match('/^__(.*?)__$/u', $thing, $matches))
		{
			return '<span class="underline">' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</span>';
		}
		// code
		else if ($this->context->legacy_inline_code
			&& preg_match('/^\#\#(.*?)\#\#$/u', $thing, $matches))
		{
			// DEPRECATED - remove together with the compatibility flag:
			// the content of the inline code was parsed as wiki markup.
			return '<code>' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</code>';
		}
		// small
		else if (preg_match('/^\+\+(.*?)\+\+$/u', $thing, $matches))
		{
			return '<small>' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</small>';
		}
		// cite
		else if (preg_match('/^\!\!((\((\S*?)\)(.*?\S))|(\S.*?\S)|(\S))\!\!$/us', $thing, $matches))
		{
			$this->br = true;

			if (isset($matches[3])
				&& $color = in_array($matches[3], ($this->context->allow_x11colors ? $this->x11_colors : $this->colors)) ? $matches[3] : '')
			{
				return '<span class="cl-' . $color . '">' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[4] ?? '') . '</span>';
			}

			return '<span class="cite">' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</span>';
		}
		// mark
		else if (preg_match('/^\?\?((\((\S*?)\)(.*?\S))|(\S.*?\S)|(\S))\?\?$/us', $thing, $matches))
		{
			$this->br = true;

			if (isset($matches[3])
				&& $color = in_array($matches[3], ($this->context->allow_x11colors ? $this->x11_colors : $this->colors)) ? $matches[3] : '')
			{
				return '<mark class="mark-' . $color . '">' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[4] ?? '') . '</mark>';
			}

			return '<mark>' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</mark>';
		}
		// urls
		else if (  preg_match('/^([[:alpha:]]+:\/\/' . $this->patterns['URI'] . '+?)([^[:alnum:]^\/\(\)\-\_\=]?)$/u', $thing, $matches)
				|| preg_match('/^(mailto\:[[:alnum:]\-\_\.]+\@[[:alnum:]\-\.\_]+?|xmpp\:[[:alnum:]\-\_\.]+\@[[:alnum:]\-\.\_]+?)([^[:alnum:]^\/\-\_\=]?)$/u', $thing, $matches))
		{
			// trailing punctuation ("http://example.com...", "http://example.com).'") belongs
			// to the text and must not be swallowed by the link, therefore the complete
			// token is split and not only the part which the regex has separated
			[$link, $punctuation] = $this->split_url_punctuation($thing);

			// an URL with an invalid host (e.g. "http://example..com") is no link at all
			if (!$this->is_valid_url($link))
			{
					return FormatterText::html($thing);
			}

			$url = mb_strtolower($link);

			if (preg_match('/^(https?|ftps?):\/\/([^\\s\"<>]+)\.((' . $this->patterns['AUDIO'] . ')|(' . $this->patterns['BITMAP'] . '|' . $this->patterns['DRAWING'] . ')|(' . $this->patterns['VIDEO'] . '))$/u', $url, $media))
			{
				// audio
				if ($media[4])
				{
					return '<audio src="' . FormatterText::html($link) . '" controls></audio>' . $punctuation;
				}
				// image
				if ($media[5])
				{
					return '<img src="' . FormatterText::html($link) . '">' . $punctuation;
				}
				// video
				if ($media[6])
				{
					return '<video src="' . FormatterText::html($link) . '" controls></video>' . $punctuation;
				}
			}
			// shorten url name if too long
			else if (mb_strlen($url) > 55)
			{
				$short = mb_substr($link, 0, 30) . '[...]' . mb_substr($link, -20);

				// the label is escaped here, because link() is called with $safe = true
				// by PostWacko and does not escape it
				return $this->host->pre_link($link, FormatterText::html($short)) . $punctuation;
			}
			else
			{
				return $this->host->pre_link($link, FormatterText::html($link)) . $punctuation;
			}
		}
		else if (preg_match('/^((geo|tel)\:[' . $this->patterns['URI'] . '+?)([^[:alnum:]^\/\(\)\-\_\=]?)$/us', $thing, $matches))
		{
			[$link, $punctuation] = $this->split_url_punctuation($thing);

			return $this->host->pre_link($link, FormatterText::html($link)) . $punctuation;
		}
		// lan path
		else if (preg_match('/^\\\\\\\\([' . $this->patterns['ALPHANUM_P'] . '\\\!\.\-\_]+)$/u', $thing, $matches))
		{
			return '<a href="file://///' . str_replace('\\', '/', $matches[1]) . '">\\\\' . $matches[1] . '</a>';
		}
		// citated
		else if (preg_match('/^\n[ \t]*(>+)(.*)$/us', $thing, $matches))
		{
			return
				'<div class="email' . strlen($matches[1]) . ' email-' . (strlen($matches[1]) % 2 ? 'odd' : 'even') . '">' .
					FormatterText::html($matches[1]) . preg_replace_callback($this->LONG_REGEX, $callback, $matches[2]) .
				'</div>';
		}
		// blockquote
		else if ($thing === '<[')
		{
			return $this->open_blockquote();
		}
		else if ($thing === ']>')
		{
			return $this->close_blockquote();
		}
		// super
		else if (preg_match('/^\^\^(.*)\^\^$/u', $thing, $matches))
		{
			return '<sup>' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</sup>';
		}
		// sub
		else if (preg_match('/^,,(.*),,$/u', $thing, $matches))
		{
			return '<sub>' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</sub>';
		}
		// headers (h1 - h6)
		else if (preg_match('/^' . self::HEADER_REGEX . '/', $thing, $matches))
		{
			// headers() expects the delimiter in $matches[1] and the text in $matches[2]
			$matches[1] = $matches['hdr_delim'];
			$matches[2] = $matches['hdr_text'];
			
			return $this->headers($matches, $callback);
		}
		// separators
		else if (preg_match('/^-{4,}$/u', $thing))
		{
			$this->br = false;

			return "<hr>\n";
		}
		// forced line breaks
		else if (preg_match('/^---[ \t]*$/u', $thing))
		{
			if (!empty($things['eol']))
			{
				// the marker ends the line: the newline which follows is matched
				// separately and must not produce a second break
				$this->br = false;

				return '<br>';
			}

			// the marker is used inside a line
			return "<br>\n";
		}
		// strike
		else if (preg_match('/^--((\S.*?\S)|(\S))--$/us', $thing, $matches))    //NB: wrong
		{
			return '<del>' . preg_replace_callback($this->LONG_REGEX, $callback, $matches[1]) . '</del>';
		}
		// definitions
		else if (  preg_match('/^\(\?(.+?)(==|\|\|)(.*)\?\)$/u', $thing, $matches)
				|| preg_match('/^\(\?(\S+)(\s+(.+))?\?\)$/u', $thing, $matches))
		{
			$def	= $matches[1];
			$text	= $matches[3] ?? '';

			if ($def)
			{
				if ($text == '')
				{
					$text = $def;
				}

				$text = preg_replace('/<!--markup:1:[\w]+-->|__|\[\[|\(\(/u', '', $text);

				// the defined term is user input and must not be interpreted as HTML
				return '<dfn title="' . FormatterText::html($text) . '">' . FormatterText::html($def) . '</dfn>';
			}

			return '';
		}
		// forced links & footnotes
		else if (  preg_match('/^\[\[(.+)(==|\|)(.*)\]\]$/u', $thing, $matches)
				|| preg_match('/^\(\((.+)(==|\|)(.*)\)\)$/u', $thing, $matches)
				|| preg_match('/^\[\[(\S+)(\s+(.+))?\]\]$/u', $thing, $matches)
				|| preg_match('/^\(\((\S+)(\s+(.+))?\)\)$/u', $thing, $matches))
		{
			$url	= $matches[1];
			$text	= $matches[3] ?? '';

			if ($url)
			{
				// footnote [[*]], [[**]], [[*1]], [[*2]]
				if ($url[0] == '*')
				{
					$sup = 1;

					if (preg_match('/^\*+$/u', $url))
					{
						$aname	= 'ftn' . mb_strlen($url);

						if (!$text)
						{
							$text = $url;
						}
					}
					else if (preg_match('/^\*\d+$/u', $url))
					{
						$aname	= 'ftnd' . mb_substr($url, 1);
					}
					else
					{
						$aname	= FormatterText::html(mb_substr($url, 1));
						$sup	= 0;
					}

					if (!$text)
					{
						$text = mb_substr($url, 1);
					}

					return
						($sup ? '<sup>' : '') .
							// the link text is user input and must not be interpreted as HTML
							'<a href="#o' . $aname . '" id="' . $aname . '">' . FormatterText::html($text) . '</a>' .
						($sup ? '</sup>' : '');
				}
				// footnote [[#*]], [[#**]], [[#1]], [[#2]]
				else if ($url[0] == '#')
				{
					$anchor	= mb_substr($url, 1);
					$sup	= 1;

					if (preg_match('/^\*+$/u', $anchor))
					{
						$ahref	= 'ftn' . mb_strlen($anchor);
					}
					else if (preg_match('/^\d+$/u', $anchor))
					{
						$ahref	= 'ftnd' . $anchor;
					}
					else
					{
						$ahref	= FormatterText::html($anchor);
						$sup	= 0;
					}

					if (!$text)
					{
						$text = mb_substr($url, 1);
					}

					return
						($sup ? '<sup>' : '') .
							// the link text is user input and must not be interpreted as HTML
							'<a href="#' . $ahref . '" id="o' . $ahref . '">' . FormatterText::html($text) . '</a>' .
						($sup ? '</sup>' : '');
				}
				// auto-generated footnote [[^ footnote here]]
				else if ($url[0] == '^')
				{
					return $this->auto_footnotes($url, $text);
				}
				// forced links
				else
				{
					$clean_url = (string) preg_replace('/<!--markup:1:[\w]+-->|<!--markup:2:[\w]+-->|\[\[|\(\(/u', '', $url);

					if ($url != $clean_url)
					{
						$result	= '</span>';
					}

					$url	= $clean_url;

					if ($url[0] == '(')
					{
						$url	= mb_substr($url, 1);
						$result	.= '(';
					}

					if ($url[0] == '[')
					{
						$url	= mb_substr($url, 1);
						$result	.= '[';
					}

					if (!$text)
					{
						$text = $url;
					}

					$url	= str_replace(' ', '', $url);
					$text	= (string) preg_replace('/<!--markup:1:[\w]+-->|<!--markup:2:[\w]+-->|\[\[|\(\(/u', '', $text);

					#Diag::dbg('GOLD', ' ::forced:: ' . $thing . ' => ' . $url . ' -> ' . $text);
					// the link text is user input and must not be interpreted as HTML
					// (the link handler is called with $safe = true and does not escape it)
					return $result . $this->host->pre_link($url, FormatterText::html($text));
				}
			}

			return '';
		}
		// indented text
		else if (preg_match('/(\n)(\t+|(?:[ ]{2})+)(-|\*|([a-zA-Z]{1,3}|[ivIV]+|\d{1,3})[\.\)](\#\d{1,3})?)?(\n|$)/us', $thing, $matches))
		{
			// While a table is being read, indentation belonging to its source
			// rows is table syntax, not nested list markup. Processing it with
			// the outer list stack closes the containing <li>/<ul> before the
			// table rows are emitted.
			//
			// Cell contents are parsed separately by table_rows() with
			// $this->intable = true and retain their normal indentation handling.
			if ($this->table_scope && !$this->intable)
			{
				return "\n";
			}

			// new line
			$result .= ($this->br ? "<br>\n" : "\n");

			// intable or not?
			if ($this->intable)
			{
				$closers	= &$this->tdindent_closers;
				$old_level	= &$this->tdold_indent_level;
				$old_type	= &$this->tdold_indent_type;
			}
			else
			{
				$closers	= &$this->indent_closers;
				$old_level	= &$this->old_indent_level;
				$old_type	= &$this->old_indent_type;
			}

			// we definitely want no line break in this one.
			$this->br = false;

			// #18 syntax support
			if ($matches[5])
			{
				$start = mb_substr($matches[5], 1);
			}
			else
			{
				$start = '';
			}

			// find out which indent type we want
			$indent_type = $matches[3][0] ?? '';

			// TODO: set list-style-type via predefined CSS class, e.g. for 'lower-greek'

			// the order matters for Roman numerals
			$new_indent_type = match(1){
				preg_match('/[*-]/',	$indent_type)	=> '*',
				preg_match('/\d/',		$indent_type)	=> '1',	// numbers
				preg_match('/[iv]/',	$indent_type)	=> 'i',	// lowercase Roman numerals
				preg_match('/[IV]/',	$indent_type)	=> 'I',	// uppercase Roman numerals
				preg_match('/[a-z]/',	$indent_type)	=> 'a',	// lowercase letters
				preg_match('/[A-Z]/',	$indent_type)	=> 'A',	// uppercase letters
				default									=> '',
			};

			if (!$new_indent_type)
			{
				$opener		= '<div class="indent">';
				$closer		= '</div>';
				$this->br	= true;
				$new_type	= 'i';
			}
			else if ($new_indent_type == '*')
			{
				$opener		= '<ul class="text-secondary"><li>';
				$closer		= '</li></ul>' . "\n";
				$new_type	= '*';
				$li			= 1;
			}
			else
			{
				$opener		= '<ol type="' . $new_indent_type . '" class="text-secondary">' .
							  '<li' . ($start ? ' value="' . $start . '"' : '') . '>';
				$closer		= '</li></ol>' . "\n";
				$new_type	= 1;
				$li			= 1;
			}

			// get new indent level
			if ($matches[2][0] == ' ')
			{
				$new_indent_level = (int) (mb_strlen($matches[2]) / 2);
			}
			else
			{
				$new_indent_level = mb_strlen($matches[2]);
			}

			if ($new_indent_level > $old_level)
			{
				for ($i = 0; $i < $new_indent_level - $old_level; $i++)
				{
					$result .= $opener;
					$closers[] = $closer;
				}
			}
			else if ($new_indent_level < $old_level)
			{
				for ($i = 0; $i < $old_level - $new_indent_level; $i++)
				{
					$result .= (string) array_pop($closers);
				}
			}
			else if ($new_indent_level == $old_level && $old_type != $new_type)
			{
				$result .= (string) array_pop($closers);
				$result .= $opener;
				$closers[] = $closer;
			}

			$old_level	= $new_indent_level;
			$old_type	= $new_type;

			if ($li && !preg_match('/' . str_replace(')', '\)', $opener) . '$/u', $result))
			{
				$result .= '</li>' . "\n" . '<li' . ($start ? ' value="' . $start . '"' : '') . '>';
			}

			return $result;
		}
		// new lines
		else if ($thing == "\n" && !$this->intable_br)
		{
			// if we got here, there was no tab in the next line;
			// this means that we can close all open indents.
			$result = $this->indent_close();

			if ($result)
			{
				$this->br = false;
			}

			$result .= $this->br ? "<br>\n" : "\n";

			$this->br = true;

			return $result;
		}
		// media file links
		else if (preg_match('/^file:((\.\.|!)?\/)?[\p{L}\p{Nd}][\p{L}\p{Nd}\/\-\_\.]+\.(' . $this->patterns['AUDIO'] . '|' . $this->patterns['BITMAP'] . '|' . $this->patterns['DRAWING'] . '|' . $this->patterns['VIDEO'] . ')(\?[[:alnum:]\&]+)?$/us', $thing, $matches))
		{
			$caption = 0;

			if(!empty($matches[4]) && preg_match('/caption/ui', $matches[4]))
			{
				$caption = 2;
			}

			#Diag::dbg('GOLD', ' ::fileimg:: ' . $thing . ' => ' . $matches[1] . ' -> ' . $matches[2]);
			return $this->host->pre_link($thing, '', true, $caption);
		}
		// interwiki links
		else if (preg_match('/^(' . $this->INTERWIKI_PATTERN . '+?)([^[:alnum:]^\/\(\)\-\_\=]?)$/us', $thing, $matches))
		{
			#Diag::dbg('GOLD', ' ::iw:: ' . $thing . ' => ' . $matches[1] . ' -> ' . $matches[2]);
			// trailing punctuation belongs to the text and must not become part of the link
			[$link, $punctuation] = $this->split_url_punctuation($thing);

			// the text fragment directive ("#:~:text=from,to") is not part of the label
			$label = $link;

			if (preg_match('/^(.*?)(#:~:.*)$/us', $link, $fragment_matches))
			{
					$label = $fragment_matches[1];
			}

			// the target is passed unchanged, the link handler builds the URL from it
			return $this->host->pre_link($link, FormatterText::html($label)) . $punctuation;
		}
		// wacko links!
		else if ((!$this->context->noautolinks)
			&& (preg_match('/^(((\.\.)|!)?\/?|~)?(' . $this->patterns['UPPER'] . $this->patterns['LOWER'] . '+' . $this->patterns['UPPERNUM'] . $this->patterns['ALPHANUM'] . '*)$/us', $thing, $matches)))
		{
			if ($matches[1] == '~')
			{
				return $matches[4];
			}

			return $this->host->pre_link($thing);
		}

		if (($thing[0] == '~') && ($thing[1] != '~'))
		{
			$thing = ltrim($thing, '~');
		}

		if (($thing[0] == '~') && ($thing[1] == '~'))
		{
			return '~' . preg_replace_callback($this->LONG_REGEX, $callback, mb_substr($thing, 2));
		}

		// if we reach this point, it must have been an accident.
		return FormatterText::html($thing);
	}

	/**
	 * Mark the balanced quotation delimiters and escape every other one.
	 *
	 * The formatter recognizes `<[` and `]>` as separate tokens. This scan
	 * decides which of them form a bounded pair before the callback pass runs.
	 * Protected code regions have already left the text at this point, so quote
	 * delimiters inside code cannot affect the stack.
	 */
	public function prepare_blockquotes(string $text): string
	{
		if (!str_contains($text, '<[') && !str_contains($text, ']>'))
		{
			return $text;
		}

		preg_match_all('/<\[|\]>/', $text, $matches, PREG_OFFSET_CAPTURE);

		/** @var list<array{delimiter: string, position: int, valid: bool}> $events */
		$events = [];
		/** @var list<int> $stack */
		$stack = [];

		foreach ($matches[0] as $match)
		{
			$delimiter = $match[0];
			$position = $match[1];
			$valid = false;

			if ($delimiter === '<[')
			{
				$valid = count($stack) < self::MAX_BLOCKQUOTE_DEPTH
					&& ($stack === [] || $events[$stack[count($stack) - 1]]['valid']);
				$stack[] = count($events);
			}
			else if ($stack)
			{
				$open = array_pop($stack);
				$valid = $events[$open]['valid'];
			}

			$events[] = [
				'delimiter'	=> $delimiter,
				'position'	=> $position,
				'valid'		=> $valid,
			];
		}

		// An opening delimiter without its closing delimiter is ordinary text.
		$unclosed = $stack;
		$output = '';
		$offset = 0;

		foreach ($events as $index => $event)
		{
			$valid = $event['valid'] && !in_array($index, $unclosed, true);
			$output .= substr($text, $offset, $event['position'] - $offset);
			$output .= $valid
				? $event['delimiter']
				: ($event['delimiter'] === '<[' ? '&lt;[' : ']&gt;');
			$offset = $event['position'] + strlen($event['delimiter']);
		}

		return $output . substr($text, $offset);
	}

	/**
	 * Trim boundary breaks from generated quotations and remove their markers.
	 */
	public function normalize_blockquotes(string $text): string
	{
		$text = preg_replace(
			'/' . self::BLOCKQUOTE_OPEN . '<blockquote>(?:<br>\s*)+/i',
			self::BLOCKQUOTE_OPEN . '<blockquote>',
			$text
		) ?? $text;
		$text = preg_replace(
			'/(?:<br>\s*)+<\/blockquote>' . self::BLOCKQUOTE_CLOSE . '/i',
			'</blockquote>' . self::BLOCKQUOTE_CLOSE,
			$text
		) ?? $text;

		return str_replace([self::BLOCKQUOTE_OPEN, self::BLOCKQUOTE_CLOSE], '', $text);
	}

	/**
	 * Open a quotation with an independent indentation scope.
	 */
	private function open_blockquote(): string
	{
		$this->blockquote_stack[] = [
			'closers'		=> $this->indent_closers,
			'level'			=> $this->old_indent_level,
			'type'			=> $this->old_indent_type,
			'td_closers'	=> $this->tdindent_closers,
			'td_level'		=> $this->tdold_indent_level,
			'td_type'		=> $this->tdold_indent_type,
			'br'			=> $this->br,
		];

		$this->indent_closers = [];
		$this->old_indent_level = 0;
		$this->old_indent_type = null;
		$this->tdindent_closers = [];
		$this->tdold_indent_level = 0;
		$this->tdold_indent_type = null;

		return self::BLOCKQUOTE_OPEN . '<blockquote>';
	}

	/**
	 * Close the innermost quotation and restore its caller's scope.
	 */
	private function close_blockquote(): string
	{
		if ($this->blockquote_stack === [])
		{
			return ']&gt;';
		}

		$result = $this->indent_close();
		$state = array_pop($this->blockquote_stack);

		$this->indent_closers = $state['closers'];
		$this->old_indent_level = $state['level'];
		$this->old_indent_type = $state['type'];
		$this->tdindent_closers = $state['td_closers'];
		$this->tdold_indent_level = $state['td_level'];
		$this->tdold_indent_type = $state['td_type'];
		$this->br = $state['br'];

		return $result . '</blockquote>' . self::BLOCKQUOTE_CLOSE;
	}

	/**
	 * The columns of a table.
	 *
	 * @param string	$string	The text of the columns.
	 */
	public function table_cols(string $string): string
	{
		$tag		= 'col';
		$output		= "\t" . '<colgroup>' . "\n";

		$pattern	= '/\|/';
		$result		= preg_split($pattern, $string, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];

		// remove empty values if any
		$result		= array_filter($result, static fn (string $value): bool => strlen($value) > 0);

		// rebuild into [key][delimiter, result]
		$cols		= [];
		$delimiter	= null;

		foreach ($result as $token)
		{
			if ($token === '|')
			{
				$delimiter	= $token;
			}
			else
			{
				$cols[]		= [$delimiter, $token];
				$delimiter	= null;
			}
		}

		foreach ($cols as $col)
		{
			$attr		= [];
			$table_attr	= $this->table_attr($col[1], $tag);
			$attr		= $table_attr[0] ?? [];

			if ($col[1][0] == "\n")
			{
				$col[1] = substr($col[1], 1);
			}

			$output .=
			"\t\t" .
			'<' .
				$tag .
				implode('', $attr) .
			'>' .
			"\n";
		}

		$output .= "\t" . '</colgroup>';

		return $output;
	}

	/**
	 * The rows of a table.
	 *
	 * @param string											$string	The text of the rows.
	 * @param callable(array<int|string, string|null>): string	$callback	The callback of the formatter.
	 * @param int												$header	The kind of the row.
	 */
	public function table_rows(string $string, callable $callback, int $header = 0): string
	{
		$strip_delimiter = function (string $string): string
		{
			return str_replace("\u{2592}", '',
				str_replace("\u{2592}" . "<br>\n", '',
					$string));
		};

		// auto footnotes (e.g. [[^ footnote]] or ((^ footnote))) contain a caret which
		// must not be taken for a cell delimiter - mask them while the row is split
		// into cells and restore them in every cell afterwards
		$auto_fn_mask	= [];
		$mask_auto_fn	= function (string $string) use (&$auto_fn_mask): string
		{
			return (string) preg_replace_callback(
				'/\[\[\^.*?\]\]|\(\(\^.*?\)\)/us',
				function (array $matches) use (&$auto_fn_mask): string
				{
					$mask				= "\u{E000}" . count($auto_fn_mask) . "\u{E001}";
					$auto_fn_mask[$mask]	= $matches[0];

					return $mask;
				},
				$string
			);
		};

		$this->br			= true;
		$this->intable		= true;
		$this->intable_br	= false;

		$tag		= $header === 1 ? 'th' : 'td';
		$output		= "\t" . '<tr>' . "\n";

		// hide the auto footnotes from the cell splitting
		$string	= $mask_auto_fn($string);

		// ensures the ^ is not preceded or followed by another ^, matches only isolated ^ characters
		$pattern	= '/((?<!\^)\^(?!\^)|\|)/';
		$result		= preg_split($pattern, $string, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];

		// remove empty values if any
		$result		= array_filter($result, static fn (string $value): bool => strlen($value) > 0);

		// rebuild into [key][delimiter, result]
		$cells		= [];
		$delimiter	= null;

		foreach ($result as $token)
		{
			if (in_array($token, ['^', '|']))
			{
				$delimiter	= $token;
			}
			else
			{
				$cells[]	= [$delimiter, $token];
				$delimiter	= null;
			}
		}

		$count		= count($cells);
		$count--;

		foreach ($cells as $i => $cell)
		{
			$this->tdold_indent_level	= 0;
			$this->tdindent_closers		= [];

			// restore the auto footnotes hidden above
			$cell[1]	= strtr($cell[1], $auto_fn_mask);

			$attr		= [];

			if (!$header)
			{
				$tag = match($cell[0])
				{
					'^'			=> 'th',
					default		=> 'td'
				};
			}
			else if ($header === 2)
			{
				$tag = $i === 0 ? 'th' : 'td';
			}

			$table_attr	= $this->table_attr($cell[1], $tag);

			if ($table_attr !== null)
			{
				$attr		= $table_attr[0];
				$cell[1]	= $table_attr[1];
			}

			if ($cell[1][0] == "\n")
			{
				$cell[1] = substr($cell[1], 1);
			}

			$output .=
				"\t\t" .
				'<' .
					$tag .
					implode('', $attr) .
				'>' .
				$strip_delimiter(
					(string) preg_replace_callback($this->LONG_REGEX, $callback, "\u{2592}\n" . $cell[1]));

			if ($i != $count)
			{
				$output .= $this->indent_close();
				$output .= '</' . $tag . '>' . "\n";
			}
		}

		$output .= $this->indent_close();
		$output .= '</' . $tag . '>' . "\n";
		$output .= "\t" . '</tr>';

		if ($this->cols == 0)
		{
			$this->cols = $count;
		}

		$this->intable		= false;
		$this->intable_br	= true;

		return $output;
	}

	/**
	 * The attributes of an element of a table.
	 *
	 * @param string	$string	The text of the attributes.
	 * @param string	$tag		The kind of the element.
	 *
	 * @return array{0: list<string>, 1: string}|null	The attributes and the rest of the text.
	 */
	public function table_attr(string $string, string $tag = 'row'): ?array
	{

		$attr		= [];
		$class		= [];
		$params		= [];
		$pattern	= '/^\(((?:\s*(\w+)\s*=\s*(?:\"([^)\"]+)\"|([^)\s]+))\s*)+)\)(.*)/usm';

		if (preg_match($pattern, $string, $matches))
		{
			$params_str		= $matches[1];
			$param_pattern	= '/(\w+)\s*=\s*(?:\"([^)\"]+)\"|([^)\s]+))/';

			preg_match_all($param_pattern, $params_str, $param_matches, PREG_SET_ORDER);

			foreach ($param_matches as $pair)
			{
				// The value of the parameter is either quoted ("...") or plain,
				// the group of the plain value is not there when the quoted
				// value is there.
				$params[$pair[1]] = ($pair[2] ?? '') ?: ($pair[3] ?? '');
			}

			// assign attributes
			if ($tag === 'table')
			{
				if (isset($params['type'], $params['class'])
					&& preg_match('/^[\w-]+$/', $params['class']))
				{
					$class[] = ' ' . $params['class'];
				}
				else
				{
					$class[] = ' usertable';
				}
			}

			// [1] align
			if (isset($params['align']))
			{
				if (in_array($tag, ['table'])
					&& in_array($params['align'], ['center', 'left', 'right']))
				{
					$class[] = ' table-' . $params['align'];
				}
				else if (in_array($tag, ['th', 'td', 'caption'])
					&& in_array($params['align'], ['center', 'left', 'right', 'justify']))
				{
					$class[] = ' text-' . $params['align'];
				}
			}

			// [2] bgcolor
			if (isset($params['bgcolor'])
				&& in_array($params['bgcolor'], ($this->context->allow_x11colors ? $this->x11_colors : $this->colors)))
			{
				$class[] = ' mark-' . $params['bgcolor'];
			}

			// [3] class
			if (isset($params['class'])
				&& preg_match('/^(?:[\w_-]*)(?:\s+[\w_-]*)*$/', $params['class']))
			{
				$class[] = ' ' . $params['class'];
			}

			// [4] colspan
			if (isset($params['colspan'])
				&& in_array($tag, ['th', 'td']))
			{
				$attr[] = ' colspan="' . (int)	$params['colspan'] . '"';
			}

			// [5] id
			if (isset($params['id'])
				&& preg_match('/^[\w-]+$/', $params['id']))
			{
				$attr[] = ' id="' . $params['id'] . '"';
			}

			// [6] rowspan
			if (isset($params['rowspan'])
				&& in_array($tag, ['th', 'td']))
			{
				$attr[] = ' rowspan="' . (int)	$params['rowspan'] . '"';
			}

			// [7] scope
			if (isset($params['scope'])
				&& in_array($tag, ['th'])
				&& in_array($params['scope'], ['row', 'col', 'rowgroup', 'colgroup']))
			{
				$attr[] = ' scope="' . $params['scope'] . '"';
			}

			// [8] side
			if (isset($params['side'])
				&& in_array($tag, ['caption'])
				&& in_array($params['side'], ['top', 'bottom']))
			{
				$class[] = ' side-' . $params['side'];
			}

			// [9] span
			if (isset($params['span'])
				&& in_array($tag, ['col']))
			{
				$attr[] = ' span="' . (int)	$params['span'] . '"';
			}

			// [10] valign
			if (isset($params['valign'])
				&& in_array($tag, ['td', 'th'])
				&& in_array($params['valign'], ['top', 'middle', 'bottom']))
			{
				$class[] = ' vertical-' . $params['valign'];
			}

			// [11] width
			if (isset($params['width'])
				&& preg_match('/^(?:\d+|0\.\d+)(?:px|%|em|rem)$/', $params['width']))
			{
				$attr[] = ' style="width: ' . $params['width'] . ';"';
			}

			// compile class
			if ($class)
			{
				$attr[] = ' class="' . trim(implode('', $class)) . '"';
			}

			return [$attr, $matches[5]];
		}

		return null;
	}

	public function auto_footnotes(string $url, string $text): string
	{
		$anchor = mb_substr($url, 1);

		// #18 syntax support
		if (preg_match('/^\#\d{1,3}$/u', $anchor))
		{
			$this->auto_fn['count'] = (int) mb_substr($anchor, 1) - 1;
		}

		// validate and sanitize $anchor
		if (!preg_match('/^([\p{L}\d*†‡§‖¶])*$/u', $anchor))
		{
			$anchor = '';
		}
		// discard already set denominators, simple and neat
		else if (isset($this->auto_fn['content'][$anchor]) && $text)
		{
			$anchor = '';
		}

		// set denominator
		if ($anchor)
		{
			$fn_count = $anchor;
		}
		else
		{
			$this->auto_fn['count']++;

			$fn_count = $this->auto_fn['count'];
		}

		if ($text)
		{
			$this->auto_fn['content']	= $this->auto_fn['content'] ?? [];
			$this->auto_fn['content'][$fn_count]	= trim($text);
		}

		// the denominator is restricted to "[\p{L}\d*†‡§‖¶]" (see above), escape it
		// nevertheless for the HTML output
		$fn	= FormatterText::html((string) $fn_count);

		return
			'<sup class="footnote">' .
				'<a href="#footnote-' . $fn . '" id="footnote-' . $fn . '-ref" title="footnote ' . $fn . '">' .
					'[' . $fn . ']' .
				'</a>' .
			'</sup>';
	}

	/**
	 * The headers of a page.
	 *
	 * @param array<int|string, string>						$matches	The matches of the header.
	 * @param callable(array<int|string, string|null>): string	$callback	The callback of the formatter.
	 */
	public function headers(array $matches, callable $callback): string
	{
		$h_level	= substr_count($matches[1], '=') - 1;
		$result		= $this->indent_close();
		$this->br	= false;
		$header_id	= 'h' . (string) $this->page_id . '-' . $this->host->next_header_number();
		$section_edit = '';

		if ($this->context->section_edit
			&& $h_level > 1
			&& !$this->context->preview
			&& (in_array($this->context->method, ['addcomment', 'edit', 'show'], true) || $this->context->ap_mode))
		{
			$section_count	= $this->host->next_section_number();
			$section_tag	= FormatterText::text($this->context->section_tag ?? '');

			// non-static section edit link via action
			$section_edit =
				'<!--notypo--><!--action:begin-->' .
					'editsection ' .
					($section_tag
						? 'page=' . '/' . $section_tag . ' '
						: '') .
						'section=' . $section_count .
				'<!--action:end--><!--/notypo-->';
		}

		return $result .
			'<h' . $h_level . ' id="' . $header_id . '" class="heading">' .
				preg_replace_callback($this->LONG_REGEX, $callback, $matches[2]) .
				'<a class="self-link" href="#' . $header_id . '"></a>' .

				$section_edit .

			'</h' . $h_level . '>';
	}

	/**
	 * Split trailing punctuation off an URL.
	 *
	 * Punctuation at the end of an URL belongs to the surrounding text and must
	 * not become part of the link ("http://example.com...", "http://example.com).'").
	 *
	 * The rules follow CommonMark: the characters "?!.,:*" and the quotes are
	 * never part of the link, a closing bracket is only part of the link when
	 * the brackets are balanced.
	 *
	 * The fragment is never touched - a text fragment directive
	 * ("#:~:text=from,to") may legitimately end with such characters.
	 *
	 * @param string $url
	 * @return array{0: string, 1: string} [string $url, string $trailing]
	 */
	private function split_url_punctuation(string $url): array
	{
		// a text fragment directive ("#:~:text=from,to") is opaque, its content may
		// legitimately end with punctuation which is part of the selection,
		// every other fragment ("#Section") is ordinary text
		$pos		= strpos($url, '#');
		$fragment	= '';

		if ($pos !== false && str_starts_with(substr($url, $pos), '#:~:'))
		{
			$fragment	= substr($url, $pos);
			$url		= substr($url, 0, $pos);
		}

		$trailing	= '';

		while ($url !== '')
		{
			$last = mb_substr($url, -1);

			// brackets are only part of the URL when they are balanced
			if (str_contains('()[]{}', $last))
			{
				$pairs		= ['(' => ')', '[' => ']', '{' => '}'];
				$reverse	= array_flip($pairs);

				$balance	= isset($pairs[$last])
					? mb_substr_count($url, $last) - mb_substr_count($url, $pairs[$last])
					: mb_substr_count($url, $reverse[$last]) - mb_substr_count($url, $last);

				if ($balance == 0)
				{
					break;		// balanced -> it belongs to the URL
				}

				$trailing	= $last . $trailing;
				$url		= mb_substr($url, 0, -1);
				continue;
			}

			// punctuation which is never the ending of an URL
			if (!str_contains('?!.,:*\'"', $last))
			{
				break;
			}

			$trailing	= $last . $trailing;
			$url		= mb_substr($url, 0, -1);
		}

		return [$url . $fragment, $trailing];
	}

	/**
	 * Split an URL into its components.
	 *
	 * @param string $url
	 * @return array{scheme?: string, host?: string, port?: int}|null
	 */
	private function url_parts(string $url): ?array
	{
		$parts = parse_url($url);

		return $parts === false ? null : $parts;
	}

	/**
	 * Check whether an URL may be turned into a link.
	 *
	 * The syntax of the URL is checked with parse_url() (or the URI extension),
	 * the host name with filter_var(FILTER_VALIDATE_DOMAIN), which enforces the
	 * label rules of RFC 1034: a host like "example..com" contains an empty
	 * label, can never be resolved and must therefore not be linked.
	 *
	 * @param string $url
	 * @return bool
	 */
	private function is_valid_url(string $url): bool
	{
		$parts = $this->url_parts($url);

		if ($parts === null || empty($parts['scheme']))
		{
			return false;
		}

		// port
		if (isset($parts['port']) && ($parts['port'] < 1 || $parts['port'] > 65535))
		{
			return false;
		}

		// schemes with an authority component need a host
		if (in_array(mb_strtolower($parts['scheme']), ['http', 'https', 'ftp', 'ftps', 'ws', 'wss'], true)
			&& !isset($parts['host']))
		{
			return false;
		}

		// no authority component (mailto:, tel:, geo:) - nothing to check
		if (!isset($parts['host']))
		{
			return true;
		}

		return $this->is_valid_host($parts['host']);
	}

	/**
	 * Check a host name.
	 *
	 * The labels are checked according to RFC 1034: a host with an empty label
	 * ("example..com") can never be resolved and must not be linked.
	 *
	 * @param string $host
	 * @return bool
	 */
	private function is_valid_host(string $host): bool
	{
		// IPv6 literal
		if (str_starts_with($host, '['))
		{
			return (bool) preg_match('/^\[[0-9a-f:.]+](?::\d{1,5})?$/i', $host);
		}

		// a fully qualified domain name may end with the root label
		$host = rtrim($host, '.');

		if ($host === '')
		{
			return false;
		}

		// internationalized domain names have to be converted to punycode first,
		// because filter_var(FILTER_VALIDATE_DOMAIN) only accepts ASCII
		if (preg_match('/[^\x00-\x7f]/', $host))
		{
			if (!function_exists('idn_to_ascii'))
			{
				// no intl extension available: check the unicode labels ourselves
				return $this->is_valid_unicode_host($host);
			}

			$variant	= defined('INTL_IDNA_VARIANT_UTS46') ? INTL_IDNA_VARIANT_UTS46 : 0;
			$ascii		= idn_to_ascii($host, IDNA_DEFAULT, $variant);

			if ($ascii === false || $ascii === '')
			{
				return false;
			}

			$host = $ascii;
		}

		// every label of the host must be valid (RFC 1034)
		// FILTER_FLAG_HOSTNAME additionally allows the underscore ("_dmarc.example.com")
		return filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false;
	}

	/**
	 * Check the labels of an internationalized host name without the intl extension.
	 *
	 * @param string $host
	 * @return bool
	 */
	private function is_valid_unicode_host(string $host): bool
	{
		if (mb_strlen($host) > 253)
		{
			return false;
		}

		foreach (explode('.', $host) as $label)
		{
			// a label must not be empty, must not exceed 63 octets and must not
			// start or end with a hyphen
			if ($label === ''
				|| strlen($label) > 63
				|| !preg_match('/^[\p{L}\p{Nd}]([\p{L}\p{Nd}\-]*[\p{L}\p{Nd}])?$/u', $label))
			{
				return false;
			}
		}

		return true;
	}

}
