<?php

/**
 * Preformat text before saving page: resolves macros and some more
 */

class PreFormatter
{
	/**
	 * The host of the formatter.
	 */
	private PreFormatterHost $host;
	public string $PRE_REGEX;

	/**
	 * @param PreFormatterHost	$host	The host of the formatter.
	 */
	function __construct(PreFormatterHost $host)
	{
		$this->host		= $host;
		$this->PRE_REGEX	=
		'/(' .
		// formatter  %%...%% and ``...``  (atomic groups to avoid backtracking)
		'(?<!`)(?>(?<bt_fence>`{2,}))(?!`).*?(?<!`)(?P=bt_fence)(?!`)|' .
		'(?<!%)(?>(?<pct_fence>%{2,}))(?!%).*?(?<!%)(?P=pct_fence)(?!%)|' .
		// escaped  ""...""
		'(?>\"\".*?\"\")|' .
		// inline code ##...##
		($host->legacy_inline_code()
			? '(?>\#\#[^\n]*?\#\#)|'
			: '(?<!#)(?<code_delim>\#{2,})(?!#)[^\n]*?(?<!#)(?P=code_delim)(?!#)|') .
		// macro  ::...::
		'(?>::(\S)?::)' .
		')/usm';
	}

	/**
	 * Resolve the macros of the wiki.
	 *
	 * @param array<string>	$things	The matches of the pattern.
	 *
	 * @return string				The text with the resolved macros.
	 */
	function precallback(array $things): string
	{
		$thing = $things[1];
		$first = $thing[0] ?? '';

		switch ($first)
		{
			case '`':
				// ``...``
				if (isset($thing[1]) && $thing[1] === '`')
				{
					// Keep exactly as matched
					return $thing;
				}
				break;
			case '%':
				// %%...%%
				if (isset($thing[1]) && $thing[1] === '%')
				{
					return $thing;
				}
				break;
			case '"':
				// ""...""
				if (isset($thing[1]) && $thing[1] === '"')
				{
					return $thing;
				}
				break;
			case '#':
				// ##...## (inline code)
				if (isset($thing[1]) && $thing[1] === '#')
				{
					return $thing;
				}
				break;
			case ':':
				// ::...::
				if (isset($thing[1]) && $thing[1] === ':')
				{
					$len = strlen($thing);
					if ($len === 5 && $thing === ':::::')
					{
						$user_name = $this->host->user_name();
						return '((user:' . $user_name . ' ' . $user_name . ')):';
					}
					if ($len === 4 && $thing === '::::')
					{
						$user_name = $this->host->user_name();
						return '((user:' . $user_name . ' ' . $user_name . '))';
					}
					if ($thing === '::@::')
					{
						$user_name = $this->host->user_name();
						return sprintf(
							$this->host->name_date_macro(),
							'((user:' . $user_name . ' ' . $user_name . '))',
							$this->host->format_date($this->host->current_time(), $this->host->date_time_pattern())
							);
					}
					if ($thing === '::+::')
					{
						return $this->host->format_date($this->host->current_time(), $this->host->date_time_pattern());
					}
				}
				break;
		}

		// fallback – should never happen, but keep original
		return $thing;
	}
}

