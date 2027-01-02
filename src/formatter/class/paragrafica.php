<?php

/*

Typografica library: Paragrafica class.

https://wackowiki.org/doc/Dev/Projects/Typografica

*/

class Paragrafica
{
	/**
	 * The legacy numeric markers of an included page and a paragraph in the
	 * table of contents.
	 *
	 * The values are the contract shared with the WackoWiki table of contents;
	 * the package owns them because it must not read the constants of a host.
	 */
	public const TOC_INCLUDE	= '99999';
	public const TOC_PARAGRAPH	= '77777';

	public string $ignore		= '/(<!--notypo-->.*?<!--\/notypo-->|<blockquote\b[^>]*>.*?<\/blockquote>)/usi'; // regex to be ignored
	// paragpaph is a chicken-feed like this: <t->text, text, just text<-t>
	/**
	 * The host of the formatter.
	 */
	private ParagraficaHost $host;

	/**
	 * The table of the contents of the page.
	 *
	 * @var array<int, list<string>>
	 */
	public array $toc	= [];

	/**
	 * The terminators of the paragraphs, like <-t>$1<t->
	 *
	 * @var list<string>
	 */
	public array $t0			= [ // terminators like <-t>$1<t->
		'/(<br[^>]*>)(\s*<br[^>]*>)+/usi',
		'/(<hr[^>]*>)/usi',
	];

	/**
	 * The terminators of the paragraphs, like <-t>$1.
	 *
	 * @var array{list<string>, list<string>, list<string>}
	 */
	public array $t1			= [ // terminators like <-t>$1
		[
			// rightinators
			'!(<(d|o|u)l)!si',
			'!(<address)!si',
			'!(<article)!si',
			'!(<aside)!si',
			'!(<blockquote)!si',
			'!(<details)!si',
			'!(<div)!si',
			'!(<fieldset)!si',
			'!(<figcaption)!si',
			'!(<figure)!si',
			'!(<footer)!si',
			'!(<form)!si',
			'!(<h[1-9][^>]*>)!si',
			'!(<header)!si',
			'!(<hgroup)!si',
			'!(<hr)!si',
			'!(<ignore>)!si',
			'!(<menu)!si',
			'!(<nav)!si',
			'!(<p)!si',
			'!(<pre)!si',
			'!(<section)!si',
			'!(<table)!si',
			'!(<textarea)!si',
		],
		[
			// wronginators
			'!(</td>)!si',
		],
		[
			// wronginators-2
			'!(</dd>)!si',
			'!(</dt>)!si',
			'!(</li>)!si',
		],
	];
	/**
	 * The terminators of the paragraphs, like $1<t->
	 *
	 * @var array{list<string>, list<string>, list<string>}
	 */
	public array $t2			= [ // terminators like $1<t->
		[
			// rightinators
			'!(</(d|o|u)l>)!si',
			'!(</address>)!si',
			'!(</article>)!si',
			'!(</aside>)!si',
			'!(</blockquote>)!si',
			'!(</details>)!si',
			'!(</div>)!si',
			'!(</fieldset>)!si',
			'!(</figcaption>)!si',
			'!(</figure>)!si',
			'!(</footer>)!si',
			'!(</form>)!si',
			'!(</h[1-9]>)!si',
			'!(</header>)!si',
			'!(</hgroup>)!si',
			'!(</hr>)!si',
			'!(</ignore>)!si',
			'!(</menu>)!si',
			'!(</nav>)!si',
			'!(</p>)!si',
			'!(</pre>)!si',
			'!(</section>)!si',
			'!(</table>)!si',
			'!(</textarea>)!si',
		],
		[
			// wronginators
			'!(<td[^>]*>)!si',
		],
		[
			// wronginators-2
			'!(<dd[^>]*>)!si',
			'!(<dt[^>]*>)!si',
			'!(<li[^>]*>)!si',
		],
	];

	/**
	 * The mark that opens and closes a region of a paragraph.
	 *
	 * @var non-empty-string
	 */
	public string $mark_prefix	= '{:typo:markup:1:}';

	/**
	 * The mark that opens a region of a paragraph.
	 *
	 * @var non-empty-string
	 */
	public string $mark1		= '{:typo:markup:1:}<:-t>'; // <-t>

	/**
	 * The mark that opens and closes a region of a paragraph.
	 *
	 * @var non-empty-string
	 */
	public string $mark2		= '{:typo:markup:1:}<:t->'; // <t->

	/**
	 * The mark of a wronginator.
	 *
	 * @var non-empty-string
	 */
	public string $mark3		= '{:typo:markup:1:}<:::>'; // (*) wronginator mark:

	// within constructions like <t->(*).....<-t>
	// & vice versa -- paragraphs should be placed
	// but within <t->(*)....(*)<-t> -- shouldn't
	/**
	 * The mark of an ultimate wronginator.
	 *
	 * @var non-empty-string
	 */
	public string $mark4		= '{:typo:markup:1:}<:-:>'; // (!) ultimate wronginator mark:
	// paragraphs shouldn't be placed regardless to <t->(!).....<-t>

	public string $prefix1		= '<p id="p';
	public string $prefix2		= '" class="auto">';
	public string $postfix		= '</p>' . "\n";

	/**
	 * @param ParagraficaHost	$host	The host of the formatter.
	 */
	function __construct(ParagraficaHost $host)
	{
		$this->host = $host;
	}

	/**
	 * Replace the line breaks of a text with the paragraphs of the wiki.
	 *
	 * @param string|null	$what	The text that the paragraphs are built in.
	 *
	 * @return string				The text with the paragraphs of the wiki.
	 */
	function correct(?string $what): string
	{
		if ($what === '' || $what === null)
		{
			return '';
		}

		// -2. ignoring a regexp (or ignoring next regexp)
		$ignored = [];
		{
			// preg_match_all() answers false when the pattern fails: the text
			// holds no match then.
			$total	= preg_match_all($this->ignore, $what, $matches) ?: 0;
			$what	= preg_replace($this->ignore, '{:typo:markup:3:}', $what) ?? '';

			for ($i = 0; $i < $total; $i++)
			{
				$ignored[] = $matches[0][$i];
			}
		}

		// -1. remove t-prefix;
		$what = str_replace($this->mark_prefix, '', $what);

		$page_id = $this->host->page_id();

		if ($page_id === '')
		{
			$page_id = substr(hash('crc32', (string) $this->host->current_time()), 0, 5);
		}

		// 1. insert terminators appropriately
		foreach ($this->t0 as $t)
		{
			$what = preg_replace($t, $this->mark1 . '$1' . $this->mark2, $what) ?? '';
		}

		foreach ($this->t1[0] as $t)
		{
			$what = preg_replace($t, $this->mark1 . '$1', $what) ?? '';
		}

		foreach ($this->t2[0] as $t)
		{
			// A closing block tag must terminate the preceding region as well as
			// start a new one after it. Otherwise the preceding candidate region
			// can swallow the closing tag. If that region is auto-paragraphed,
			// structural markup such as </div> ends up inside <p class="auto">,
			// producing invalid HTML for indented quotes and code blocks.
			$what = preg_replace($t, $this->mark1 . '$1' . $this->mark2, $what) ?? '';
		}

		foreach ($this->t1[1] as $t)
		{
			$what = preg_replace($t, $this->mark3 . $this->mark1 . '$1', $what) ?? '';
		}

		foreach ($this->t2[1] as $t)
		{
			$what = preg_replace($t, '$1' . $this->mark2 . $this->mark3, $what) ?? '';
		}

		foreach ($this->t1[2] as $t)
		{
			$what = preg_replace($t, $this->mark4 . $this->mark1 . '$1', $what) ?? '';
		}

		foreach ($this->t2[2] as $t)
		{
			$what = preg_replace($t, '$1' . $this->mark2 . $this->mark4, $what) ?? '';
		}

		// wrap whole text in terminator pair
		$what = $this->mark2 . $what . $this->mark1;

		// 2bis. swap <t-><br> -> <br><t->
		$what = preg_replace('!(' . $this->mark2 . ')((\s*<br[^>]*>)+)!si', '$2$1', $what) ?? '';
		// noneedin: > eliminating multiple breaks
		$what = preg_replace('!((<br[^>]*>\s*)+)(' . $this->mark1 . ')!s', '$3', $what) ?? '';

		// 2. cleanup <t->\s<-t>
		do
		{
			$_w		= $what;
			$what	= preg_replace('!(' . $this->mark2 . ')((\s|(<br[^>]*>|' . $this->mark3 . '|' . $this->mark4 . '))*)(' . $this->mark1 . ')!si', '$2', $what) ?? '';
		}

		while ($_w != $what);

		// 3. replace each <t->...<-t> with <p class="auto">...</p>
		$pcount			= 0;
		$quote_depth	= 0;
		$pieces = explode($this->mark2, $what);

		foreach ($pieces as $k => $v)
		{
			// Regions originating inside a blockquote belong to that quote.
			// They must not be turned into independent automatic paragraphs.
			$in_quote = $quote_depth > 0;

			if ($k > 0 && !$in_quote)
			{
				$pos	= strpos($v, $this->mark1);
				$pos2	= strpos($v, $this->mark3);
				$pos_u	= strpos($v, $this->mark4);

				if (($pos !== false) && ($pos_u === false))
				{
					$insert_p = false;

					if ($pos2 === false)
					{
						$insert_p = true;
					}
					else
					{
						$pieces_inside = explode($this->mark3, $v);

						if (count($pieces_inside) < 3)
						{
							$insert_p = true;
						}
					}

					if ($insert_p)
					{
						$inside = substr($v, 0, $pos);
						$inside = str_replace($this->mark3, '', $inside);

						if (strlen($inside))
						{
							$pcount++;
							$pieces[$k] = "\n" .
								$this->prefix1 .
								$page_id . '-' . $pcount .
								$this->prefix2 .
								$inside .
								$this->postfix . substr($v, $pos);
						}
					}
				}
			}

			// Update the quote context only after processing this piece: a quote
			// opened or closed in this piece affects subsequent pieces, not the
			// region at its beginning.
			$quote_depth += preg_match_all('!<blockquote\b[^>]*>!i', $v);
			$quote_depth -= preg_match_all('!</blockquote>!i', $v);
			$quote_depth = max(0, $quote_depth);
		}

		$what = implode('', $pieces);

		// 4. remove unused <t-> & <-t> and <ignore> tags
		$what = str_replace(
			[
				$this->mark1,
				$this->mark2,
				$this->mark3,
				$this->mark4,
				'<ignore>',
				'</ignore>'
			],
			'',
			$what);

		// -. done with P

		// INFINITY-2. inserting a (or next?) ignored regexp
		{
			$what	.= ' ';
			$a		 = explode('{:typo:markup:3:}', $what);

			// explode() always answers at least one piece: the text itself.
			$what = $a[0];
			$size = count($a);

			for ($i = 1; $i < $size; $i++)
			{
				$what = $what . $ignored[$i - 1] . $a[$i];
			}
		}

		// ==================================================================
		// Forming body_toc
		//  * in wacko formatter we have done "#h1249-1"
		//  * right here we have done         "#p1249-1"
		// 1. get all ^^ of this
		$this->toc = [];

		return preg_replace_callback( '!' .
			// [2] = depth,
			// [3] = h-id,
			// [4] = name
			"(<h(\d) id=\"(h[0-9a-f]+-\d+)\" class=\"heading\">(.*?)<a class=\"self-link\" href=\"#h[0-9a-f]+-\d+\"></a>.*?</h\\2>)" .
			"|" .
			// [6] = p-id
			"(<p id=\"(p[0-9a-f]+-\d+)\" class=\"auto\">)" .
			"|" .
			// [7] = tag,
			// [8] = notoc
			"<\!--action:begin-->include\s+.*?page=\"([^\ ]+)\".*?(\s+notoc=\"?[^0]\"?)?.*?<\!--action:end-->" .
			// {{include page="tag" notoc=1}}
			"!ui", [&$this, 'add_toc_entry'], $what) ?? '';
	}

	/**
	 * Add an entry to the table of the contents of the page.
	 *
	 * @param array<string>	$matches	The matches of the pattern.
	 *
	 * @return string				The text of the entry.
	 */
	function add_toc_entry(array $matches): string
	{
		$matches[6] ??= '';
		$matches[8] ??= '';

		// included page
		if ((isset($matches[7])) && $matches[7] != '')
		{
			// notoc=0 (default)
			if ($matches[8] == '')
			{
				$this->toc[] = [
					$this->host->unwrap_link(trim($matches[7], '"')),
					'(include)',
					self::TOC_INCLUDE
				];
			}
		}
		else
		{
			// id, text, depth
			if ($matches[6] != '')
			{
				$this->toc[] = [
					$matches[6],
					'(p)',
					self::TOC_PARAGRAPH
				];
			}
			else
			{
				$this->toc[] = [
					$matches[3],
					$matches[4],		// strip_tags()
					$matches[2]
				];
			}
		}

		return $matches[0];
	}
}