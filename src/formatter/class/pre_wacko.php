<?php

/**
 * Preformat text before saving page: resolves macros and some more
 */

class PreFormatter
{
	/**
	 * The engine of the wiki.
	 *
	 * @var Wacko
	 */
	public $object;
	public string $PRE_REGEX;

	/**
	 * @param Wacko	$object	The engine of the wiki.
	 */
	function __construct(&$object)
	{
		$this->object		= &$object;
		$this->PRE_REGEX	=
		'/(' .
		// formatter  %%...%% and ``...``  (atomic groups to avoid backtracking)
		'(?<!`)(?>(?<bt_fence>`{2,}))(?!`).*?(?<!`)(?P=bt_fence)(?!`)|' .
		'(?<!%)(?>(?<pct_fence>%{2,}))(?!%).*?(?<!%)(?P=pct_fence)(?!%)|' .
		// escaped  ""...""
		'(?>\"\".*?\"\")|' .
		// inline code ##...##
		($this->config('legacy_inline_code')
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
		$wacko = &$this->object;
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
						return '((user:' . $wacko->get_user_name() . ' ' . $wacko->get_user_name() . ')):';
					}
					if ($len === 4 && $thing === '::::')
					{
						return '((user:' . $wacko->get_user_name() . ' ' . $wacko->get_user_name() . '))';
					}
					if ($thing === '::@::')
					{
						return sprintf(
							Ut::text($this->config('name_date_macro')),
							'((user:' . $wacko->get_user_name() . ' ' . $wacko->get_user_name() . '))',
							$wacko->date_format(time(), $wacko->db->date_format . ' ' . $wacko->db->time_format)
							);
					}
					if ($thing === '::+::')
					{
						return $wacko->date_format(time(), $wacko->db->date_format . ' ' . $wacko->db->time_format);
					}
				}
				break;
		}

		// fallback – should never happen, but keep original
		return $thing;
	}

	/**
	 * The value of a key of the configuration of the wiki.
	 *
	 * The keys of the configuration that the list of the properties of the
	 * settings of the wiki does not hold are read by their name.
	 *
	 * @param string	$key	The name of the key.
	 *
	 * @return mixed		The value of the key.
	 */
	private function config(string $key): mixed
	{
		return $this->object->db->{$key};
	}
}

