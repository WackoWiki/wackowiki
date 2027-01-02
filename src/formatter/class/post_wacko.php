<?php

/**
 * This formatter resolves links and executes actions.
 */

class PostWacko
{
	/**
	 * The host of the formatter.
	 */
	private PostWackoHost $host;

	/**
	 * The actions that are allowed in the diff view.
	 *
	 * @var array<string, int>
	 */
	private array $action;

	/**
	 * The options of the formatter.
	 *
	 * @var array<int|string, mixed>
	 */
	private array $options;

	/**
	 * The pattern of the markers of the wiki.
	 */
	private static string $markerPattern = '/<!--markup:1:[\w]+-->|__|\[\[|\(\(/u';

	/**
	 * Resolve WackoWiki's post-processing markers.
	 *
	 * Resolution and generic marker removal intentionally remain separate
	 * passes. Sequential str_replace() semantics differ from a single-pass
	 * regular expression when one marker exposes another or a marker is split
	 * between original and generated text.
	 *
	 * @param string|null	$text			The text that is resolved.
	 * @param bool		$strip_marker	Whether the markers of the wiki are removed.
	 *
	 * @return string					The text with the resolved markers.
	 */
	public function format(?string $text, bool $strip_marker = false): string
	{
		$text = preg_replace_callback(
			'/(<!--link:begin-->(\S+?)([^\n]*?)==([^\n]*?)<!--link:end-->|' .
			  '<!--imglink:begin-->([^\n]+)==(file:[^\n]+)<!--imglink:end-->|' .
			  '<!--action:begin-->[^\n]+?<!--action:end-->)/usm',
			[$this, 'postcallback'],
			($text ?? ''));

		// preg_replace_callback() returns null for invalid UTF-8 or another
		// regex failure. The legacy echo path emitted an empty string.
		$text ??= '';

		if ($strip_marker)
		{
			// remove formatter marker tags
			$text = str_replace(
				[
					'<!--noinclude-->',
					'<!--/noinclude-->',
					'<!--notypo-->',
					'<!--/notypo-->',
					'<ignore>',
					'</ignore>',
				],
				'',
				$text);
		}

		return $text;
	}

	/**
	 * @param PostWackoHost				$host		The host of the formatter.
	 * @param array<int|string, mixed>	$options	The options of the formatter.
	 */
	function __construct(PostWackoHost $host, array &$options)
	{
		$this->host		= $host;
		$this->options	= &$options;
		$this->action	= array_flip($this->host->diff_actions()); // O(1) lookup
	}

	/**
	 * Resolve the markers of the wiki.
	 *
	 * @param array<string>	$things	The matches of the pattern.
	 *
	 * @return string				The text with the resolved markers.
	 */
	function postcallback(array $things): string
	{
		$matches	= [];
		$thing		= $things[1];

		// forced links ((link link == desc desc))
		if (preg_match('/^<!--link:begin-->([^\n]+)==([^\n]*)<!--link:end-->$/u', $thing, $matches))
		{
			[, $url, $text] = $matches;

			if ($url)
			{
				$url	= str_replace(' ', '%20', trim($url));
				$text	= trim(preg_replace(self::$markerPattern, '', $text) ?? '');

				return $this->host->link($url, '', $text, '', true, true);
			}
			else
			{
				return '';
			}
		}
		// image links
		else if (preg_match('/^<!--imglink:begin-->([^\n]+)==(file:[^\n]+)<!--imglink:end-->$/u', $thing, $matches))
		{
			[, $url, $img] = $matches;

			// The pattern of the image link always holds a name of the file.
			if ($url)
			{
				$url	= str_replace(' ', '', $url);
				$href	= $this->host->link($url, '', '', '', true, true);

				// Extract href from the generated anchor
				if (preg_match('/href="([^"]+)"/', $href, $m))
				{
					$href = $m[1];
				}
				else
				{
					return $href; // fallback
				}

				$img	= str_replace(' ', '', $img);
				$img	= trim(preg_replace(self::$markerPattern, '', $img) ?? '');
				$img	= $this->host->link($img, '', '', '', true, true);

				return '<a href="' . $href . '">' . $img . '</a>';
			}
			else
			{
				return '';
			}
		}
		// actions
		else if (preg_match('/^<!--action:begin-->\s*(.*?)<!--action:end-->$/us', $thing, $matches))
		{
			// check for action parameters
			$sep = strpos($matches[1], ' '); // action names are ASCII

			if ($sep === false)
			{
				$action	= $matches[1];
				$params	= [];
			}
			else
			{
				$action		= substr($matches[1], 0, $sep);
				$p			= ' ' . substr($matches[1], $sep) . ' ';
				$params		= [];

				preg_match_all('/(([^\s=]+)(\s*=\s*((\"(.*?)\")|([^\"\s]+)))?)\s/u', $p, $_matches, PREG_SET_ORDER);

				foreach ($_matches as $m)
				{
					// The parameters of an action are addressed by their name.
					$value			= isset($m[3]) && $m[3] ? (($m[5] ?? '') ? ($m[6] ?? '') : ($m[7] ?? '')) : 1;
					$params[$m[2]]	= $value;
				}
			}

			if ($action && (!isset($this->options['diff']) || isset($this->action[mb_strtolower($action)])))
			{
				return $this->host->action($action, $params);
			}
			else if (isset($this->options['diff']))
			{
				// the action is not allowed in the diff view, show it as text
				return '{{' . FormatterText::html($matches[1]) . '}}';
			}
			else
			{
				return '{{}}';
			}
		}

		// if we reach this point, it must have been an accident.
		return $thing;
	}
}
