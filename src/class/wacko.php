<?php

if (!defined('IN_WACKO'))
{
	exit;
}

use FreeCap\SessionAdapter;
use FreeCap\FreeCap;

// engine class
class Wacko
{
	/**
	 * The file extensions that the wiki knows.
	 *
	 * @var array<string, list<string>>
	 */
	public const EXT = [
		'audio'			=> ['m4a', 'mka', 'mp3', 'ogg', 'opus'],
		'bitmap'		=> ['avif', 'gif', 'jpeg', 'jpe', 'jpg', 'jxl', 'png', 'webp'],
		'drawing'		=> ['svg'],
		'video'			=> ['av1', 'mkv', 'mp4', 'ogv', 'webm'],
	];
	/**
	 * The regular expression fragments that the wiki knows.
	 *
	 * @var array<string, string>
	 */
	public const PATTERN = [
		'USER_NAME'		=> '[\p{L}\p{Nd}\.\-]+',
		'USER_NAME_P'	=> '\p{L}\p{Nd}\.\-',

		'TAG'			=> '[\p{L}\p{M}\p{Nd}\.\-\/]',
		'TAG_P'			=> '\p{L}\p{M}\p{Nd}\.\-\/',

		'ACTION'		=> '\p{Latin}\d\_\-',
		'FORMATTER'		=> '\p{Latin}\d\_\-\/',

		'ALPHA'			=> '[\p{L}\_\-\/]',
		'ALPHANUM'		=> '[\p{L}\p{M}\p{Nd}\_\-\/]',
		'ALPHANUM_P'	=> '\p{L}\p{M}\p{Nd}\_\-\/',
		'LOWER'			=> '[\p{Ll}\/]',
		'UPPER'			=> '[\p{Lu}]',
		'UPPERNUM'		=> '[\p{Lu}\p{Nd}]',

		'URI'			=> '[[:alnum:]\-\.\_\~\:\/\?\#\[\]\%\@\!\$\&\'\(\)\*\+\,\;\=]',

		'AUDIO'			=> 'm4a|mka|mp3|ogg|opus',
		'BITMAP'		=> 'avif|gif|jp(?:eg|e|g)|jxl|png|svg|webp',
		'DRAWING'		=> 'svg',
		'VIDEO'			=> 'av1|mkv|mp4|ogv|webm',
	];

	const PAGE_NEW		= 1;
	const PAGE_MODIFIED	= 2;

	/**
	 * SHA-256 of the canonical post_wacko formatter wrapper.
	 *
	 * A locally customized wrapper must retain the legacy include path; the
	 * direct class fast path is valid only for the packaged implementation.
	 */
	private const POST_WACKO_FORMATTER_SHA256 = 'cb5e17725561aeb851a9b74da295f3338629fab70e43e216c486aec7fe1e461e';

	/**
	 * The rights of the page of the request.
	 *
	 * @var array<string, mixed>
	 */
	private array $acl				= [];
	/**
	 * The rights of the pages that the core has read.
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private array $acl_cache		= [];
	/**
	 * The files of the pages that the core has read.
	 *
	 * @var array<int, array<string, array<string, mixed>|null>>
	 */
	private array $file_cache		= [];
	/**
	 * The pages that the core has read.
	 *
	 * @var array<int, array<string, mixed>>
	 */
	private array $page_cache		= [];
	private bool $format_safe		= true;		// for htmlspecialchars() in pre_link
	/**
	 * The search engines that the wiki knows.
	 *
	 * @var list<string>
	 */
	private array $search_engines	= ['aport', 'archiver', 'baidu', 'bing', 'bot', 'crawl', 'duckduckgo', 'google', 'rambler', 'search', 'slurp', 'spider', 'yandex'];

	public string $charset = '';

	/**
	 * The configuration of the wiki.
	 *
	 * @var Settings
	 */
	public $db;									// config

	/**
	 * The response layer of the wiki.
	 *
	 * @var Http
	 */
	public $http;

	/**
	 * The session of the visitor.
	 *
	 * The session of the visitor is always there when the core of the wiki
	 * runs: the wiki starts the session before it builds the engine.
	 *
	 * @var Session
	 */
	public $sess;

	public string $prefix = '';					// alias for table prefix
	/**
	 * The page of the request.
	 *
	 * The row of the page is empty when the request has no page: the
	 * core works outside of a page request as well (the menu of the wiki,
	 * the actions and the panel of the administration).
	 *
	 * @var array<string, mixed>
	 */
	public array $page = [];						// requested page
	/**
	 * The name of the page of the request.
	 *
	 * The core works outside of a page request as well (the menu of the wiki,
	 * the actions and the panel of the administration build their addresses
	 * there): the name of the page is empty then.
	 */
	public string $tag = '';
	/**
	 * The module of the panel of the administration.
	 *
	 * The empty string means that the core does not work in the panel of the
	 * administration.
	 */
	public string $module = '';
	public string $method			= '';

	public bool $forum				= false;
	public bool $canonical			= false;
	public bool $static_feed		= false;	// disables section edit link in post_wacko
	public bool $mathjax			= false;
	public bool $mermaid			= false;
	/**
	 * The categories of the page of the request.
	 *
	 * @var array<int, array<int, string>>|null
	 */
	public ?array $categories = null;
	/**
	 * The watch of the visitor on the page of the request.
	 *
	 * @var array<string, mixed>|null
	 */
	public ?array $watch = null;
	public bool $is_watched			= false;
	public bool $hide_revisions		= false;
	/**
	 * The context of the inclusions of the page of the request.
	 *
	 * @var array<int, string>
	 */
	public array $context			= [];		// page context, used for correct processing of inclusions
	public int $current_context			= 0;		// current context level

	/**
	 * Identity resolution state of the current request.
	 *
	 * $auth_user    cached user profile (array|false)
	 * $auth_done    authenticate() has already been executed
	 * $logout_done  the user has been logged out explicitly: never re-authenticate
	 */
	/**
	 * The profile of the visitor of the request.
	 *
	 * @var array<string, mixed>|false
	 */
	private $auth_user				= false;
	private bool $auth_done			= false;
	private bool $logout_done		= false;

	public int $header_count			= 0;
	public int $section_count			= 0;
	public ?string $section_tag				= null;
	public ?int $comment_id				= null;
	public bool $new_comment		= false;

	public string $page_meta		= 'page_id, owner_id, user_id, tag, created, modified, edit_note, minor_edit, latest, handler, comment_on_id, page_lang, title, keywords, description';
	public string $file_meta		= 'file_id, page_id, user_id, file_name, file_size, file_lang, file_description, caption, author, source, source_url, license_id, picture_w, picture_h, file_ext, mime_type';
	/**
	 * The pages and the files that the page of the request includes.
	 *
	 * @var array<int, array<int, int>>
	 */
	public array $first_inclusion	= [];		// for backlinks
	/**
	 * The sections of the table of contents that the core is building.
	 *
	 * @var list<string>
	 */
	public array $toc_context		= [];
	public ?string $body_toc				= null;

	/**
	 * The categories of the objects that the core has read.
	 *
	 * @var array<int, array<int, list<array<string, mixed>>>>
	 */
	public array $category_cache	= [];
	/**
	 * The owner of the pages that the core has read.
	 *
	 * @var array<int, int>
	 */
	public array $owner_id_cache	= [];
	/**
	 * The id of the pages that the core has read, by the name of the page.
	 *
	 * @var array<string, int>
	 */
	public array $page_id_cache		= [];
	/**
	 * The name of the pages that the core has read, by the id of the page.
	 *
	 * @var array<int, string>
	 */
	public array $page_tag_cache		= [];
	/**
	 * The pages that the visitor wanted to see.
	 *
	 * @var array<string, array<array-key, int>>
	 */
	public array $wanted_cache		= [];
	/**
	 * The page that a page comments, by the id of the page.
	 *
	 * @var array<int, int>
	 */
	public array $comment_on_cache	= [];		// the page that a page comments
	/**
	 * The id of the users that the core has read, by the name of the user.
	 *
	 * @var array<string, int>
	 */
	public array $user_id_cache		= [];		// the id of a user, by the name of the user

	/**
	 * Output-buffer levels for nested legacy includes.
	 *
	 * These are kept as object state rather than function locals because the
	 * legacy include scope exposes every extracted variable to the companion
	 * file. A local bookkeeping variable would therefore overwrite a plugin
	 * value with the same name.
	 */
	/**
	 * The levels of the output buffers of the inclusions.
	 *
	 * @var list<int>
	 */
	private array $include_buffer_levels = [];
	private ?bool $canonical_post_wacko_formatter_cache = null;

	/**
	 * The external JavaScript libraries of the wiki, from the config file.
	 *
	 * @var array<string, array{config: string, npm: string, version: string, format: string, path: string, local: string, chunks: string, mirrors: list<string>}>|null
	 */
	private ?array $external_js_libraries = null;

	/**
	 * The scheme of the language of the page of the request.
	 *
	 * @var array<string, string>|null
	 */
	public ?array $lang = null;
	/**
	 * The schemes of the languages of the wiki.
	 *
	 * @var array<string, array<string, string>>
	 */
	public array $languages = [];
	public ?string $notify_lang				= null;		// sets language in _t() function for notifications
	public string $page_lang				= '';
	public ?string $resync_page_lang		= null;		// the language of the page that is resynced
	/**
	 * The messages of the language of the page of the request.
	 *
	 * @var array<string, mixed>|null
	 */
	public ?array $resource = null;
	public ?bool $show_spaces				= null;
	/**
	 * The messages of the languages of the wiki.
	 *
	 * @var array<string, array<string, mixed>>
	 */
	public array $translations = [];
	public string $user_lang				= '';
	public string $user_lang_dir			= '';

	/**
	 * The links that the page of the request holds.
	 *
	 * @var array<int, array<array-key, string|int>>|null
	 */
	public ?array $linktable = null;
	public bool $linktracking		= false;
	public ?bool $noautolinks				= null;		// formatter
	/**
	 * The numbers of the links that the page of the request holds.
	 *
	 * @var array<string, string>|null
	 */
	public ?array $numerate_links = null;
	public ?int $formatter_page_id		= null;
	/**
	 * The tables of contents of the pages that the core has read.
	 *
	 * @var array<string, array<int, array<int, mixed>>>|null
	 */
	public ?array $tocs = null;
	/**
	 * The actions of the formatter of the page.
	 *
	 * @var array<string, mixed>|null
	 */
	public ?array $post_wacko_action		= null;
	public ?int $post_wacko_maxp			= null;
	/**
	 * The table of the contents that the formatter of the page has prepared.
	 *
	 * @var array<int, array<int, mixed>>|null
	 */
	public ?array $post_wacko_toc			= null;
	/**
	 * The table of the contents that the formatter of the page has prepared,
	 * by the name of its items.
	 *
	 * @var array<string, array<int, mixed>>|null
	 */
	public ?array $post_wacko_toc_hash		= null;

	/**
	 * The additions of the theme, by the section of the page.
	 *
	 * @var array<string, list<string>>
	 */
	public array $html_addition			= [];
	public bool $hide_article_header	= false;
	public bool $no_way_back			= false;	// set to true to prevent saving page as the goback-after-login
	/**
	 * The styles of the formatter of the paragraphs.
	 *
	 * @var array<string, array<string, string>>
	 */
	public array $paragrafica_styles	= [
		'before'	=> [
			'_before'	=> '',
			'_after'	=> '',
			'before'	=> '<span class="pmark">[##]</span><br>',
			'after'		=> ''],
		'after'		=> [
			'_before'	=> '',
			'_after'	=> '',
			'before'	=> '',
			'after'		=> '<span class="pmark">[##]</span>'],
		'right'		=> [
			'_before'	=> '<div class="pright"><div class="p-">' . NBSP . '<span class="pmark">[##]</span></div><div class="pbody-">',
			'_after'	=> '</div></div>',
			'before'	=> '',
			'after'		=> ''],
		'left'		=> [
			'_before'	=> '<div class="pleft"><div class="p-"><span class="pmark">[##]</span>' . NBSP . '</div><div class="pbody-">',
			'_after'	=> '</div></div>',
			'before'	=> '',
			'after'		=> ''],
	];
	/**
	 * The patches of the formatter of the paragraphs.
	 *
	 * @var array<string, list<string>>
	 */
	public array $paragrafica_patches = [
		'before'	=> ['before'],
		'after'		=> ['after'],
		'right'		=> ['_before'],
		'left'		=> ['_before'],
	];
	/**
	 * The intervals of the wiki, by their length in seconds.
	 *
	 * @var array<int, string>
	 */
	public array $time_intervals = [
		365*DAYSECS	=> 'Year',
		30*DAYSECS	=> 'Month',
		7*DAYSECS	=> 'Week',
		DAYSECS		=> 'Day',
		60*60		=> 'Hour',
		60			=> 'Minute',
	];

	/**
	 * The engine of the wiki.
	 *
	 * @param Settings	$config	The configuration of the wiki.
	 * @param Http		$http		The response layer of the wiki.
	 */
	function __construct(&$config, &$http)
	{
		$this->db		= & $config;
		$this->http		= & $http;

		if ($http->sess === null)
		{
			// The core of the wiki needs the session of the visitor: the wiki
			// starts the session before it builds the engine.
			throw new RuntimeException('The wiki must start the session before it builds the engine.');
		}

		$this->sess		= & $http->sess;

		$this->prefix	= $this->db->table_prefix;
	}

	// DATABASE

	// TODO: throw error for nested arrays
	/**
	 * The ids of the rows as a list for a SQL statement.
	 *
	 * @param array<array-key, int|string>	$ids	The ids of the rows.
	 *
	 * @return string	The ids, separated by commas.
	 */
	function ids_string(array $ids): string
	{
		// sanitize array allow only integer values
		$ids_string = array_map('intval', $ids);

		// The list of the ids is never empty: a query with an empty list
		// ("IN ()") is a syntax error in MySQL, the request of the wiki
		// would end with the error of the database. The id 0 does not
		// exist, the list of no id matches no row and excludes no row.
		if (!$ids_string)
		{
			return '0';
		}

		// implode the array to be used in a SQL statement
		return implode(', ', $ids_string);
	}

	// MISC
	function get_page_tag(int $page_id = 0): ?string
	{
		if (!$page_id)
		{
			return null;
		}
		else
		{
			if (!isset($this->page_tag_cache[$page_id]))
			{
				$page = $this->db->load_single(
					'SELECT tag ' .
					'FROM ' . $this->prefix . 'page ' .
					'WHERE page_id = ' . (int) $page_id . ' ' .
					'LIMIT 1', true);

				$tag = Ut::nullable_text($page['tag'] ?? null);

				// cache it
				if (isset($page['tag']))
				{
					$this->page_tag_cache[$page_id] = Ut::text($page['tag']);
				}
			}
			else
			{
				$tag = $this->page_tag_cache[$page_id];
			}

			return $tag;
		}
	}

	/**
	 * The id of a page of the wiki.
	 *
	 * @param string|null	$tag	The name of the page, the page of the request when it is empty.
	 *
	 * @return int				The id of the page, zero when there is no such page.
	 */
	function get_page_id(?string $tag = ''): int
	{
		if (!$tag)
		{
			// The core is asked for the id of the page of the request outside
			// of a page request as well (the menu of the wiki, the actions):
			// there is no page of the request then.
			return Ut::integer(($this->page['page_id'] ?? 0));
		}
		else
		{
			if (!isset($this->page_id_cache[$tag]))
			{
				$page = $this->db->load_single(
					'SELECT page_id ' .
					'FROM ' . $this->prefix . 'page ' .
					'WHERE tag = ' . $this->db->q($tag) . ' ' .
					'LIMIT 1');

				$page_id = Ut::integer($page['page_id'] ?? 0);

				// cache it
				if (isset($page['page_id']))
				{
					$this->page_id_cache[$tag] = $page_id;
				}
			}
			else
			{
				$page_id = $this->page_id_cache[$tag];
			}

			return Ut::integer($page_id);
		}
	}

	function get_page_depth(?string $tag = null): int
	{
		if (!$tag)
		{
			// The core may work outside of a page request: there is no
			// current page then.
			return Ut::integer(($this->page['depth'] ?? 0));
		}
		else
		{
			// determine the page depth
			$depth_array	= explode('/', $tag);

			return count($depth_array);
		}
	}

	function get_parent_id(?string $tag = null): int
	{
		if (!$tag)
		{
			// The core may work outside of a page request: there is no
			// current page then.
			return Ut::integer(($this->page['parent_id'] ?? 0));
		}
		else
		{
			// determine the page_id of the parent page
			if (mb_strstr($tag, '/'))
			{
				$parent_tag	= preg_replace('/^(.*)\\/([^\\/]+)$/u', '$1', $tag) ?? $tag;
				$parent_id	= $this->get_page_id($parent_tag);
			}
			else
			{
				$parent_id = 0;
			}

			return (int) $parent_id;
		}
	}

	/**
	 * The pages whose parent or depth is wrong.
	 *
	 * The parent of a page is the page whose name is the name of the page
	 * without its last part. The core stores that relation in the rows of
	 * the pages (the column `parent_id`) and the depth of a page is the
	 * number of the parts of its name (the column `depth`). The tree of
	 * the wiki reads both of them from there.
	 *
	 * @param string	$tag		The name of the root of the cluster, every
	 *							page of the wiki when it is empty.
	 *
	 * @return array<int, array<string, mixed>>	The rows of the pages that are wrong.
	 */
	function inconsistent_parents(string $tag = ''): array
	{
		$pages = $this->pages_of_cluster($tag);

		if (!$pages)
		{
			return [];
		}

		// The ids of the pages of the cluster: the parent of a page of the
		// cluster is a page of the cluster. Only the root of the cluster
		// may have a parent that is outside of it.
		$ids = [];

		foreach ($pages as $page)
		{
			$ids[Ut::text($page['tag'])] = Ut::integer($page['page_id']);
		}

		$wrong = [];

		foreach ($pages as $page)
		{
			$name		= Ut::text($page['tag']);
			$parent_id	= $this->parent_id_of_name($name, $ids);
			$depth		= $this->get_page_depth($name);

			if ($parent_id !== Ut::integer($page['parent_id']) || $depth !== Ut::integer($page['depth']))
			{
				$wrong[] = [
					'page_id'		=> Ut::integer($page['page_id']),
					'tag'			=> $name,
					'parent_id'		=> Ut::integer($page['parent_id']),
					'new_parent_id'	=> $parent_id,
					'depth'			=> Ut::integer($page['depth']),
					'new_depth'		=> $depth,
				];
			}
		}

		return $wrong;
	}

	/**
	 * Set the parents and the depths of the pages.
	 *
	 * The parent of a page is the page whose name is the name of the page
	 * without its last part. The core stores that relation in the rows of
	 * the pages (the column `parent_id`) and the depth of a page is the
	 * number of the parts of its name (the column `depth`). The tree of
	 * the wiki reads both of them from there.
	 *
	 * The routine sets the relation for the pages of the cluster of a name,
	 * for every page of the wiki when the name is empty. The core calls it
	 * when a page is created, when a page is renamed and when a page is
	 * removed for good: the relation of the pages around them changes then.
	 *
	 * @param string	$tag		The name of the root of the cluster, every
	 *							page of the wiki when it is empty.
	 *
	 * @return int		The number of the rows that the routine changed.
	 */
	function set_page_parents(string $tag = ''): int
	{
		$changed = 0;

		foreach ($this->inconsistent_parents($tag) as $page)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'page SET ' .
					'parent_id	= ' . Ut::integer($page['new_parent_id']) . ', ' .
					'depth		= ' . Ut::integer($page['new_depth']) . ' ' .
				'WHERE page_id = ' . Ut::integer($page['page_id']) . ' ' .
				$this->db->limit()
			);

			$changed += $this->db->affected_rows;

			// The copy of the page in the cache holds the old parent of the
			// page: the core must not serve it any more.
			$this->clear_page_cache(Ut::integer($page['page_id']), Ut::text($page['tag']));
		}

		return $changed;
	}

	/**
	 * The id of the parent of a name.
	 *
	 * The parent of a page is the page whose name is the name of the page
	 * without its last part. A page whose parent does not exist is a page
	 * of the root of the wiki: its parent is zero.
	 *
	 * @param string				$tag		The name of the page.
	 * @param array<string, int>	$ids		The ids of the pages that are known.
	 *
	 * @return int		The id of the parent of the page.
	 */
	private function parent_id_of_name(string $tag, array $ids = []): int
	{
		$position = mb_strrpos($tag, '/');

		if ($position === false)
		{
			// The page is a page of the root of the wiki.
			return 0;
		}

		$parent_tag = mb_substr($tag, 0, $position);

		if (isset($ids[$parent_tag]))
		{
			return $ids[$parent_tag];
		}

		return $this->get_page_id($parent_tag);
	}

	/**
	 * The pages of a cluster: the page of the name and the pages below it.
	 *
	 * The comments of the wiki are not a part of the tree of the wiki: they
	 * are not in the answer.
	 *
	 * @param string	$tag		The name of the root of the cluster, every
	 *							page of the wiki when it is empty.
	 *
	 * @return array<int, array<string, mixed>>	The rows of the pages.
	 */
	private function pages_of_cluster(string $tag): array
	{
		return $this->db->load_all(
			'SELECT page_id, tag, parent_id, depth ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE comment_on_id = 0 ' .
				($tag !== ''
					? 'AND (tag = ' . $this->db->q($tag) . ' ' .
						'OR tag LIKE ' . $this->db->q($tag . '/%') . ') '
					: '')
		);
	}

	/**
	 * Returns the 1-based comments page number on which the given comment appears.
	 *
	 * @param int    $comment_on_id  ID of the parent page
	 * @param string $created        Creation timestamp of the comment
	 *
	 * @return int
	 */
	function get_comment_page(int $comment_on_id, string $created, int $comment_id = 0): int
	{
		// The comments are sorted as the visitor wants to see them: the page
		// of the comment must be counted in the same order.
		$sort = Ut::integer(($this->get_user_setting('sorting_comments') ?? $this->db->sorting_comments));

		if ($sort)
		{
			// The newest comments come first.
			$condition = $comment_id
				? '(created > ' . $this->db->q($created) . ' ' .
					'OR (created = ' . $this->db->q($created) . ' ' .
						'AND page_id >= ' . (int) $comment_id . ') ) '
				: 'created >= ' . $this->db->q($created) . ' ';
		}
		else
		{
			// The oldest comments come first.
			$condition = $comment_id
				? '(created < ' . $this->db->q($created) . ' ' .
					'OR (created = ' . $this->db->q($created) . ' ' .
						'AND page_id <= ' . (int) $comment_id . ') ) '
				: 'created <= ' . $this->db->q($created) . ' ';
		}

		$count = $this->db->load_single(
			'SELECT COUNT(tag) AS n ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE comment_on_id = ' . (int) $comment_on_id . ' ' .
			'AND ' . $condition .
			'AND deleted <> 1 ' .
			'GROUP BY comment_on_id ' .
			'LIMIT 1', true);

		return (int) ceil(Ut::integer($count['n'] ?? 0) / $this->db->comments_count);
	}

	function get_wacko_version(): string
	{
		return WACKO_VERSION;
	}

	// FILE FUNCTIONS

	/**
	* Check if file with file name exists. Checks only DB entry,
	* not file in FS
	*
	* @param string		$file_name	File name
	* @param int		$page_id	Optional. If not set, then check if file exists in global space.
	* @param bool		$deleted
	*
	* @return array<string, mixed>|false	The description of the file, false when the file is not there
	*/
	function check_file_record(string $file_name, int $page_id = 0, bool $deleted = false): array|false
	{
		$file = &$this->file_cache[$page_id][$file_name];

		if (empty($file))
		{
			$file = $this->db->load_single(
				'SELECT ' . $this->file_meta . ' ' .
				'FROM ' . $this->prefix . 'file ' .
				'WHERE page_id = ' . (int) $page_id . ' ' .
				'AND file_name = ' . $this->db->q($file_name) . ' ' .
					($deleted
						? ''
						: 'AND deleted <> 1 ') .
				'LIMIT 1');
		}

		if (empty($file))
		{
			return false;
		}
		else
		{
			return $file;
		}
	}

	/**
	 * Saves the record of a file.
	 *
	 * The core owns the records of the files: it writes the row of a file that
	 * is new, it changes the row of a file that another file replaces, and it
	 * updates the counters of the page and of the users of the file.
	 *
	 * The fields of the file: page_id, user_id, file_name, file_lang,
	 * file_description, file_size, picture_w, picture_h, file_ext, mime_type
	 * and file_hash. The fields that the core does not need are left alone.
	 *
	 * @param array<string, mixed> $file The fields of the file.
	 *
	 * @return bool True if the core has saved the record of the file.
	 */
	function save_file(array $file): bool
	{
		$page_id	= Ut::integer(($file['page_id'] ?? 0));
		$user_id	= Ut::integer(($file['user_id'] ?? 0));
		$file_name	= Ut::text(($file['file_name'] ?? ''));

		if (!$file_name)
		{
			return false;
		}

		// The file that is there already: the core needs to know its owner,
		// the owner loses the file when another user replaces it.
		$old_file = $this->db->load_single(
			'SELECT file_id, page_id, user_id FROM ' . $this->prefix . 'file ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
				'AND file_name = ' . $this->db->q($file_name) . ' ' .
			'LIMIT 1'
		);

		$description	= Ut::text(($file['file_description'] ?? ''));
		$now			= $this->db->utc_dt();

		if ($old_file)
		{
			// The file is replaced: the description of the file stays as it is
			// when the uploader does not write another one.
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'file SET ' .
					'user_id			= ' . (int) $user_id . ',' .
					'file_lang			= ' . $this->db->q(Ut::text(($file['file_lang'] ?? ''))) . ', ' .
					(!empty($description)
						? 'file_description	= ' . $this->db->q($description) . ', '
						: '') .
					'file_size			= ' . Ut::integer(($file['file_size'] ?? 0)) . ',' .
					'picture_w			= ' . Ut::integer(($file['picture_w'] ?? 0)) . ',' .
					'picture_h			= ' . Ut::integer(($file['picture_h'] ?? 0)) . ',' .
					'file_ext			= ' . $this->db->q(Ut::text(($file['file_ext'] ?? ''))) . ',' .
					'mime_type			= ' . $this->db->q(Ut::text(($file['mime_type'] ?? ''))) . ', ' .
					'created			= ' . $now . ', ' .
					'modified			= ' . $now . ', ' .
					'file_hash			= ' . $this->db->q(Ut::text(($file['file_hash'] ?? ''))) . ' ' .
				'WHERE file_id = ' . Ut::integer($old_file['file_id']) . ' ' .
				$this->db->limit()
			);
		}
		else
		{
			$this->db->sql_query(
				'INSERT INTO ' . $this->prefix . 'file (' .
					'page_id, ' .
					'user_id, ' .
					'file_name, ' .
					'file_lang, ' .
					'file_description, ' .
					'file_size, ' .
					'picture_w, ' .
					'picture_h, ' .
					'file_ext, ' .
					'mime_type, ' .
					'created, ' .
					'modified, ' .
					'file_hash) ' .
				'VALUES (' .
					(int) $page_id . ', ' .
					(int) $user_id . ', ' .
					$this->db->q($file_name) . ', ' .
					$this->db->q(Ut::text(($file['file_lang'] ?? ''))) . ', ' .
					$this->db->q($description) . ', ' .
					Ut::integer(($file['file_size'] ?? 0)) . ', ' .
					Ut::integer(($file['picture_w'] ?? 0)) . ', ' .
					Ut::integer(($file['picture_h'] ?? 0)) . ', ' .
					$this->db->q(Ut::text(($file['file_ext'] ?? ''))) . ', ' .
					$this->db->q(Ut::text(($file['mime_type'] ?? ''))) . ', ' .
					$now . ', ' .
					$now . ', ' .
					$this->db->q(Ut::text(($file['file_hash'] ?? ''))) . ')'
			);
		}

		// The core has written the file: it must not serve the copy that it
		// has cached any more.
		$this->clear_file_cache($page_id, $file_name);

		// The counters of the page and of the user that has the file now.
		$this->update_files_count($page_id, $user_id);

		// The user that had the file before loses it.
		if ($old_file && Ut::integer($old_file['user_id']) !== $user_id)
		{
			$this->update_files_count(0, Ut::integer($old_file['user_id']));
		}

		return true;
	}

	static function get_file_extension(string $file_name): string
	{
		if (!str_contains($file_name, '.'))
		{
			return '';
		}

		$parts = explode('.', $file_name);

		return array_pop($parts);
	}

	/**
	 * File extension check
	 *
	 * @param string $file_name		File name.
	 *
	 * @return bool
	 */
	function file_extension_check(string $file_name): bool
	{
		$allowed_list	= $this->db->upload_allowed_exts;
		$banned_list	= $this->db->upload_banned_exts;

		// get extension
		$file_extension = pathinfo($file_name, PATHINFO_EXTENSION);

		// check against disallowed files
		if (!Ut::is_blank($banned_list))
		{
			$banned_exts = $this->get_filetype_list($banned_list);

			foreach ($banned_exts as $extension)
			{
				if (0 == strcasecmp($extension, $file_extension))
				{
					return false;
				}
			}
		}

		// if the allowed list is not populated then the file must be allowed
		if (Ut::is_blank($allowed_list))
		{
			return true;
		}

		// check against allowed files
		$allowed_exts = $this->get_filetype_list($allowed_list);

		foreach ($allowed_exts as $extension)
		{
			if (0 == strcasecmp($extension, $file_extension))
			{
				return true;
			}
		}

		return false;
	}

	/**
	 * The list of the file types of a list of the configuration.
	 *
	 * @param string	$filetyp_string	The list of the file types, separated by commas.
	 *
	 * @return list<string>	The file types, in lower case.
	 */
	function get_filetype_list(string $filetyp_string): array
	{
		return array_map(
			function($types) {
				return strtolower(trim($types));
			},
			explode(',', $filetyp_string));
	}

	/**
	 * The file extensions of a MIME type.
	 *
	 * @param string	$mime	The MIME type of a file.
	 *
	 * @return list<string>	The extensions of the files of that MIME type.
	 */
	function get_extensions_from_mime_type(string $mime): array
	{
		$mime	= strtolower($mime);
		$exts	= $this->http->mime_types();

		foreach($exts as $ext => $type)
		{
			if ($type == $mime)
			{
				$_exts[] = $ext;
			}
		}

		return $_exts ?? [];
	}

	/**
	 * Checks if the MIME type of the uploaded file matches the file extension.
	 *
	 * @param string $mime			The MIME type of the uploaded file
	 * @param string $extension		The filename extension that the file is to be served with
	 *
	 * @return bool
	 */
	function verify_extension(string $mime, string $extension): ?bool
	{
		$exts = $this->get_extensions_from_mime_type($mime);

		if (!$exts)
		{
			return null; // unknown MIME type
		}

		return in_array(strtolower($extension), $exts);
	}

	/**
	 * Checks if the file type is part of MIME map.
	 *
	 * @param string $extension
	 *
	 * @return bool
	 */
	function validate_extension(string $extension): bool
	{
		$exts	= array_keys($this->http->mime_types());

		if (in_array($extension, $exts))
		{
			return true;
		}

		return false; // unknown file type
	}

	/**
	 * The size of the biggest file that the visitor may upload.
	 *
	 * The limits are the limits of PHP and the limit of the wiki: the
	 * smallest of them is the limit of the upload. A setting of PHP that PHP
	 * does not know does not limit the size of the upload.
	 */
	function get_max_upload_size(): int
	{
		$limits = [];

		foreach (['upload_max_filesize', 'post_max_size'] as $name)
		{
			$value = ini_get($name);

			if ($value !== false)
			{
				$limits[] = Ut::shorthand_to_int($value);
			}
		}

		// If upload_max_size is 0,
		// the maximum uploadable filesize is only limited by the PHP configuration.
		if ($this->db->upload_max_size)
		{
			$limits[] = $this->db->upload_max_size;
		}

		return $limits ? min($limits) : PHP_INT_MAX;
	}

	function upload_quota(?int $user_id = null): int
	{
		// get used upload quota
		$files	= $this->db->load_single(
			'SELECT SUM(file_size) AS used_quota ' .
			'FROM ' . $this->prefix . 'file ' .
				($user_id
					? 'WHERE user_id = ' . (int) $user_id . ' '
					: '') .
			'LIMIT 1');

		return Ut::integer(($files['used_quota'] ?? 0));
	}

	/**
	 * The themes of the wiki.
	 *
	 * @return list<string>	The names of the themes.
	 */
	function available_themes(): array
	{
		$theme_list	= [];

		foreach (Ut::file_glob(THEME_DIR, '*/appearance/header.php') as $file)
		{
			$theme			= substr($file, strlen(THEME_DIR) + 1);
			$slash			= strpos($theme, '/');
			$theme			= $slash === false ? $theme : substr($theme, 0, $slash);
			$theme_list[]	= $theme;
		}

		sort($theme_list, SORT_STRING);

		if (($allow = preg_split('/[\s,]+/', (string) $this->db->allow_themes, -1, PREG_SPLIT_NO_EMPTY)) && $allow[0])
		{
			$theme_list = array_values(array_intersect($theme_list, $allow));
		}

		return $theme_list;
	}

	function validate_theme(string $theme): string
	{
		return in_array($theme, $this->available_themes()) ? $theme : $this->db->theme;
	}

	/**
	 * The toolbar of the wiki without the entries that the wiki does not know.
	 *
	 * @param array<array-key, string>	$custom_toolbar	The toolbar of the site.
	 *
	 * @return array{list<string>, bool}	The toolbar of the site and whether it
	 *									holds an entry that the wiki does not know.
	 */
	function validate_toolbar(array $custom_toolbar): array
	{
		$invalid_found = false;

		// Step 1: Remove values not present in the reference array
		$filtered = array_filter($custom_toolbar, function ($value) use (&$invalid_found)
		{
			if (! in_array($value, array_unique(TB_DEFAULT), true))
			{
				$invalid_found = true;

				return false; // discard invalid value
			}

			return true;
		});

		// Reset array keys after filtering
		$filtered = array_values($filtered);

		// Step 2: Remove duplicate non-separator values, keep separators as they are
		$seen			= [];
		$no_duplicates	= [];

		foreach ($filtered as $item)
		{
			if ($item === 'separator')
			{
				$no_duplicates[] = $item;
			}
			else
			{
				if (! isset($seen[$item]))
				{
					$seen[$item]		= true;
					$no_duplicates[]	= $item;
				}
			}
		}

		// Step 3: Collapse consecutive separators (remove a separator if it follows another)
		$collapsed = [];

		foreach ($no_duplicates as $item)
		{
			if ($item === 'separator' && end($collapsed) === 'separator')
			{
				continue; // skip duplicate separator
			}

			$collapsed[] = $item;
		}

		// Step 4: Remove leading and trailing separators
		// Remove from beginning
		while (! empty($collapsed) && $collapsed[0] === 'separator') {
			array_shift($collapsed);
		}
		// Remove from end
		while (! empty($collapsed) && end($collapsed) === 'separator') {
			array_pop($collapsed);
		}

		// Return the cleaned array and the flag
		return [
			$collapsed,
			$invalid_found
		];
	}

	// TIME FUNCTIONS
	function utc2time(string $utc): int|false
	{
		// strtotime requires UTC for IntlDateFormatter
		$tz = date_default_timezone_get();
		date_default_timezone_set('UTC');

		$time = strtotime($utc);

		date_default_timezone_set($tz);

		return $time;
	}

	function sql2time(string $text): int
	{
		return $this->db->is_null_date($text)? 0 : (int) $this->utc2time($text);
	}

	/**
	 * Split the timestamp of the database into its date and its time.
	 *
	 * @param string		$text	The timestamp of the database.
	 * @param string|null	$date	The date of the timestamp (by reference).
	 * @param string|null	$time	The time of the timestamp (by reference).
	 *
	 * @param-out string $date	The date of the timestamp.
	 * @param-out string $time	The time of the timestamp.
	 */
	function sql2datetime(string $text, ?string &$date, ?string &$time): void
	{
		$date	= $this->date_format($this->sql2time($text), $this->date_pattern());
		$time	= $this->date_format($this->sql2time($text), $this->db->time_format);
	}

	function sql2precisetime(string $text): string
	{
		return $this->date_format($this->sql2time($text), $this->date_pattern() . ' ' . $this->db->time_format_seconds);
	}

	function sql_time_format(string $text): string
	{
		return $this->date_format($this->sql2time($text), $this->date_pattern() . ' ' . $this->db->time_format);
	}

	// unix time formatted (must be passed as UTC time)
	function date_format(int $unix_time, string $pattern): string
	{
		$tz		= Ut::text($this->get_user()['timezone'] ?? $this->db->timezone);

		$fmt = new IntlDateFormatter(
			$this->user_lang,
			IntlDateFormatter::FULL,
			IntlDateFormatter::FULL,
			$tz,
			null,
			$pattern
		);

		$text = $fmt->format($unix_time);

		return $text === false ? '' : $text;
	}

	// e.g. <time datetime="2021-03-17T12:34:26+01:00" title="17 March 2021 12:34">3 hours ago</time>
	function get_time_interval(int $time, bool $strip = false): string
	{
		$ago = time() - $time;
		$out = 0 . $this->_t('MinutesAgo');

		foreach ($this->time_intervals as $val => $name)
		{
			if ($ago >= $val)
			{
				$interval	= ($ago - $ago % $val) / $val;
				$out		= Ut::perc_replace($this->_t($name . ($interval == 1 ? '' : 's') . 'Ago'), $interval);

				break;
			}
		}

		if ($strip)
		{
			// STS: hack! need to patch language files...
			$position = mb_strrpos($out, ' ');

			$out = mb_substr($out, 0, $position === false ? 0 : $position);
		}

		return $out;
	}

	/**
	 * The timezones of the wiki.
	 *
	 * @return array<string, string>	The names of the timezones and their offsets.
	 */
	function timezone_list(): array
	{
		static $timezones = [];

		if (!$timezones)
		{
			$timezones	= [];
			$offsets	= [];
			$now		= new DateTime('now', new DateTimeZone('UTC'));

			foreach (DateTimeZone::listIdentifiers() as $timezone)
			{
				$now->setTimezone(new DateTimeZone($timezone));
				$offsets[]				= $offset = $now->getOffset();
				$timezones[$timezone]	= '[' . $this->format_UTC_offset($offset) . '] ' . $this->format_timezone_name($timezone);
			}

			array_multisort($offsets, $timezones);
		}

		return Ut::string_array($timezones);
	}

	function format_UTC_offset(int $offset): string
	{
		$hours		= intval($offset / 3600);
		$minutes	= abs(intval($offset % 3600 / 60));

		return 'UTC ' . ($offset ? sprintf('%+03d:%02d', $hours, $minutes) : '');
	}

	function format_timezone_name(string $name): string
	{
		return str_replace(
			['/',	'_',	'St '],
			[', ',	' ',	'St. '],
			$name);
	}

	function validate_timezone(string $timezone): string
	{
		return in_array($timezone, DateTimeZone::listIdentifiers()) ? $timezone : 'UTC';
	}

	// check and validate YYYY-MM-DD date
	function validate_date(string $date): bool
	{
		return preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $date, $m)
			&& checkdate(intval($m[2]), intval($m[3]), intval($m[1]));
	}

	function date_pattern(): string
	{
		// The patterns of the dates are held by the language of the visitor.
		$lang	= $this->user_lang;

		if (isset($this->sess->date_pattern[$lang]))
		{
			return $this->sess->date_pattern[$lang];
		}
		else
		{
			// array may differ depending on language
			$preference					= $this->get_user()['date_preference'] ?? 'default';

			$patterns					= $this->available_date_formats();
			$date_pattern				= $patterns[Ut::text($preference)] ?? ($patterns['default'] ?? $this->db->date_format);
			$this->sess->date_pattern[$lang]	= $date_pattern;

			return $date_pattern;
		}
	}

	/**
	 * The formats of the dates of the wiki.
	 *
	 * @return array<string, string>	The names of the formats and their patterns.
	 */
	function available_date_formats(): array
	{
		// language defaults
		$date_formats				= Ut::string_array($this->_t_set('date_formats'));

		if ($this->user_lang === 'en' && $this->db->american_date)
		{
				$date_formats['default']	 = 'MM/dd/y';
		}

		// global defaults
		$date_formats['ISO 8601']	= 'y-MM-dd';
		$date_formats['system']		= $this->db->date_format;

		return $date_formats;
	}

	// converts a number to a locale-specific string
	function number_format(int|float $number, int $precision = 0): string
	{
		// The locale of the visitor, the default locale of the system when the
		// language of the visitor is not known yet.
		$numfmt = new NumberFormatter($this->user_lang ?: Locale::getDefault(), NumberFormatter::DECIMAL);
		$numfmt->setAttribute(NumberFormatter::ROUNDING_MODE, 0);
		$numfmt->setAttribute(NumberFormatter::MIN_FRACTION_DIGITS, $precision);
		$numfmt->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, $precision);

		$text = $numfmt->format($number);

		return $text === false ? '' : $text;
	}

	// LANG FUNCTIONS
	function set_translation(string $lang): void
	{
		$this->resource = & $this->translations[$lang];
	}

	/**
	 * sets language $this->lang
	 *
	 * @param string|null	$lang
	 * @param bool		$set_translation
	 * @param bool		$get_translation	sets $this->notify_lang
	 * @param bool		$update				reload for theme per page lang files
	 *
	 * @return string|null	previous language for reset
	 */
	function set_language(?string $lang, bool $set_translation = false, bool $get_translation = false, bool $update = false): ?string
	{
		$old_lang	= isset($this->lang['LANG']) ? $this->lang['LANG'] : null;

		if (($old_lang != $lang || $update) && $lang !== null && $this->known_language($lang))
		{
			$this->load_translation($lang, $update);
			$this->lang = &$this->languages[$lang];

				// 3rd party support for scripts not using intl based date&time formatting
			setlocale(LC_CTYPE, $this->lang['locale']);
			setlocale(LC_TIME, $this->lang['locale']);

			mb_internal_encoding('utf-8');
		}

		if ($set_translation && isset($this->lang['LANG']))
		{
			$this->set_translation($this->lang['LANG']);
		}

		// substitutes $this->user_lang in _t() function
		$this->notify_lang = $get_translation ? $lang : null;

		return $old_lang;
	}

	/**
	 * loads translation files
	 *
	 * 1. lang/wacko.<lang>.php
	 * 2. lang/wacko.all.php
	 * 3. lang/custom.<lang>.php
	 * 4. admin/lang/ap.<lang>.php
	 * 5. theme/<theme>/lang/theme.<lang>.php
	 * 6. theme/<theme>/lang/theme.all.php
	 *
	 * @param string	$lang
	 * @param bool		$update
	 *
	 * @return void
	 */
	function load_translation(string $lang, bool $update = false): void
	{
		if ($lang && (!isset($this->translations[$lang]) || $update))
		{
			// 1. wacko.<lang>.php $wacko_translation[]
			$wacko_translation = [];
			$lang_file = Ut::file_path(LANG_DIR, 'wacko.' . $lang . '.php');

			if (@file_exists($lang_file))
			{
				include $lang_file;
			}

			// 2. wacko.all.php $wacko_all_resource[]
			if (!isset($this->translations['all']))
			{
				$wacko_all_resource = [];
				$lang_file = Ut::file_path(LANG_DIR, 'wacko.all.php');

				if (@file_exists($lang_file))
				{
					include $lang_file;
				}

				// stored in object required for merge with all language files,
				// but not with multi-languages off
				$this->translations['all'] = & $wacko_all_resource;
			}

			// 3. custom.<lang>.php $custom_translation[]
			$custom_translation = [];
			$lang_file = Ut::file_path(LANG_DIR, 'custom.' . $lang . '.php');

			if (@file_exists($lang_file))
			{
				include $lang_file;
			}

			$ap_translation		= [];
			$theme_translation	= [];
			$theme_translation0	= [];

			if ($this->db->ap_mode)
			{
				// 4. ap.<lang>.php $ap_translation[]
				$lang_file = 'admin/lang/ap.' . $lang . '.php';
			}
			else
			{
				// 5. theme lang files $theme_translation[]
				$lang_file = Ut::file_path(THEME_DIR, $this->db->theme, 'lang/theme.' . $lang . '.php');

				if (@file_exists($lang_file))
				{
					include $lang_file;
				}

				$theme_translation0 = $theme_translation;

				// 6. theme.all
				$theme_translation = [];
				$lang_file = Ut::file_path(THEME_DIR, $this->db->theme, 'lang/theme.all.php');
			}

			if (@file_exists($lang_file))
			{
				include $lang_file;
			}

			$this->translations[$lang] = array_merge(
				$wacko_translation,
				$this->translations['all'],
				$custom_translation,
				$ap_translation,
				$theme_translation0,
				$theme_translation);

			$this->load_lang($lang);
		}
	}

	/**
	* Loads language scheme.
	*
	* @param string $lang Language code
	*/
	function load_lang(string $lang): void
	{
		if ($lang && !isset($this->languages[$lang]))
		{
			$scheme						= [];
			$scheme						= Ut::string_array($this->translations[$lang]['lang_scheme'] ?? []);
			$scheme['LANG']				= $lang;

			$this->languages[$lang]		= $scheme;
		}
	}

	function known_language(?string $lang, bool $subset = true): bool
	{
		$lang ??= '';

		return array_key_exists($lang, $this->http->available_languages($subset));
	}

	function validate_language(?string $lang, bool $subset = true): string
	{
		return ($lang !== null && $this->known_language($lang, $subset)) ? $lang : $this->db->language;
	}

	function get_user_language(): string
	{
		$lang = $this->get_user_setting('user_lang');

		if (!is_string($lang) || !$this->known_language($lang))
		{
			$lang = $this->http->user_agent_language();
		}

		return $lang;
	}

	/**
	 * Get translation of available message set
	 *
	 * @param string			$name	Name of message set
	 * @param string|int		$lang	Language code, SYSTEM_LANG for the language of the system
	 *
	 * @return mixed		The message set: a message is a text, a message set
	 *					is an array of texts.
	 */
	private function translation(string $name, string|int $lang = ''): mixed
	{
		if ($this->db->multilanguage)
		{
			if (is_int($lang))
			{
				// The language of the system (SYSTEM_LANG).
				$lang = $this->db->language;
			}

			if ($this->notify_lang)
			{
				# Diag::dbg('GOLD', 'Message set:', $lang, $name, @$this->user_lang, @$this->page_lang, @$this->notify_lang);
				$lang = $this->notify_lang;
			}

			if (!$lang
				&& ($this->user_lang != $this->page_lang))
			{
				$lang = $this->user_lang;
			}

			if ($lang)
			{
				$this->load_translation($lang);

				$text = $this->translations[$lang][$name] ?? null;

				if ($text)
				{
					return $text;
				}
			}
		}

		if (is_array($this->resource) && isset($this->resource[$name]))
		{
			return $this->resource[$name];
		}

		// fall back to English
		if ($lang != 'en')
		{
			$save		= $this->set_language('en');

			$text = $this->translations['en'][$name] ?? null;

			if ($text)
			{
				$this->set_language($save, true);

				return $text;
			}
		}

		// NB: must return NULL if no translation available, it's API
		return null;
	}

	/**
	 * The message of the wiki in the language of the visitor.
	 *
	 * The message sets of the wiki (the list of the licences, the list of
	 * the modes of the administration panel) are not messages: they are
	 * read with the method _t_set().
	 *
	 * @param string			$name	Name of the message
	 * @param string|int		$lang	Language code, SYSTEM_LANG for the language of the system
	 *
	 * @return string	The message of the wiki, an empty string when the
	 *					wiki knows no message of that name
	 */
	function _t(string $name, string|int $lang = ''): string
	{
		$text = $this->translation($name, $lang);

		return is_string($text) ? $text : '';
	}

	/**
	 * The message set of the wiki in the language of the visitor.
	 *
	 * @param string			$name	Name of the message set
	 * @param string|int		$lang	Language code, SYSTEM_LANG for the language of the system
	 *
	 * @return array<mixed>	The message set of the wiki, an empty array when the
	 *						wiki knows no message set of that name
	 */
	function _t_set(string $name, string|int $lang = ''): array
	{
		$text = $this->translation($name, $lang);

		return is_array($text) ? $text : [];
	}

	/**
	 * The name of a language in the language of the visitor.
	 *
	 * The catalogue of the language of the visitor does not know every language
	 * of the wiki: the names of English are the names that the catalogue of the
	 * visitor completes. The code of the language is the name that no catalogue
	 * knows.
	 *
	 * @param string	$language	The code of the language.
	 *
	 * @return string	The name of the language.
	 */
	function language_name(string $language): string
	{
		$names = Ut::string_array($this->_t_set('LanguageArray'));

		if (!isset($names[$language]))
		{
			$names = Ut::string_array($this->_t_set('LanguageArray', 'en'));
		}

		return Ut::text($names[$language] ?? $language);
	}

	// wrapper for get and format message set translation
	function format_t(string $name, string|int $lang = ''): string
	{
		$string				= $this->_t($name, $lang);
		$this->format_safe	= false;

		$string				= $this->format($string);
		$this->format_safe	= true;

		return $string;
	}

	function determine_lang(): string
	{
		if (@$this->method === 'edit' && @$_GET['add'] == 1)
		{
			$lang = Ut::text($_REQUEST['lang'] ?? '');
		}
		else
		{
			$lang = $this->page_lang;
		}

		if (!$this->known_language(Ut::nullable_text($lang)))
		{
			$lang = $this->get_user_language();
		}

		return Ut::text($lang);
	}

	function set_page_lang(string $lang): bool
	{
		if (!$lang)
		{
			return false;
		}

		$this->page_lang = $lang;
		$this->set_language($lang);
		return true;
	}

	// utf-8 it is
	function get_charset(): string
	{
		return 'utf-8';
	}

	// shortcut for getting 'dir'
	static function get_direction(string $lang = ''): string
	{
		return in_array($lang, ['ar', 'fa', 'he', 'ur']) ? 'rtl' : 'ltr';
	}

	function get_favicon(): string
	{
		return $this->db->site_favicon
			? $this->db->base_path . Ut::join_path(IMAGE_DIR, $this->db->site_favicon)
			: $this->db->theme_url . 'icon/favicon.ico';
	}

	function get_xml_file(string $name): string
	{
		return
			$this->db->base_path . XML_DIR . '/' .
			$name . '_' . preg_replace('/[^a-zA-Z\d]/', '', mb_strtolower($this->db->site_name)) . '.xml';
	}

	// PAGE FUNCTIONS

	function get_keywords(): string
	{
		$meta_keywords = '';

		if (isset($this->page['keywords']))
		{
			$meta_keywords = Ut::text($this->page['keywords']);
		}

		// add assigned categories
		if (isset($this->categories[OBJECT_PAGE]))
		{
			if (!empty($meta_keywords))
			{
				$meta_keywords .= ', ';
			}

			$meta_keywords .= mb_strtolower(implode(', ', $this->categories[OBJECT_PAGE]));
		}

		return $meta_keywords;
	}

	/**
	* Loads page-data from DB (wrapper)
	*
	* @param string		$tag			Page tag
	* @param int			$page_id
	* @param int			$revision_id
	* @param bool		$cache			If LOAD_CACHE then tries to load page from cache, if LOAD_NOCACHE - then doesn't.
	* @param bool		$metadata_only	If LOAD_ALL loads all page fields including page body, if LOAD_META - only page_meta fields.
	* @param bool		$deleted
	*
	* @return array<string, mixed>|null	Loaded page
	*/
	function load_page(string $tag, ?int $page_id = 0, ?int $revision_id = null, ?bool $cache = LOAD_CACHE, ?bool $metadata_only = LOAD_ALL, bool $deleted = false): ?array
	{
		$page = [];

		if ($deleted)
		{
			$cache = false;
		}
		else if ($page_id)
		{
			if ($this->get_cached_wanted_page('', $page_id) == 1)
			{
				return null;
			}
		}
		else
		{
			if ($this->get_cached_wanted_page($tag) == 1)
			{
				return null;
			}
		}

		// 1. search for page_id (... is preferred, $tag next)
		if ($page_id)
		{
			$page = $this->_load_page('', $page_id, $revision_id, $cache, $metadata_only, $deleted);
		}

		// 2. if not found, search for tag
		if (!$page)
		{
			$page = $this->_load_page($tag, 0, $revision_id, $cache, $metadata_only, $deleted);
		}

		// 3. still nothing? file under wanted
		if (!$page)
		{
			// The page itself may exist while the version that the caller
			// asks for does not: the core must not remember the page as
			// wanted, the page is there.
			if (!$revision_id || !$this->_load_page($tag, $page_id ?? 0, null, $cache, LOAD_META, $deleted))
			{
				($page_id
					? $this->cache_wanted_page('', $page_id)
					: $this->cache_wanted_page($tag)
				);
			}
		}

		return $page;
	}

	/**
	 * The row of a page of the wiki.
	 *
	 * @param string		$tag			The name of the page.
	 * @param int			$page_id		The id of the page.
	 * @param int			$revision_id	The id of the version of the page.
	 * @param bool			$cache			If LOAD_CACHE then tries to load page from cache, if LOAD_NOCACHE - then doesn't.
	 * @param bool			$metadata_only	If LOAD_ALL loads all page fields including page body, if LOAD_META - only page_meta fields.
	 * @param bool			$deleted		Whether the versions that are removed are loaded too.
	 *
	 * @return array<string, mixed>|null	The row of the page.
	 */
	function _load_page(string $tag, int $page_id = 0, ?int $revision_id = null, ?bool $cache = true, ?bool $metadata_only = false, bool $deleted = false): ?array
	{
		$cached_page	= [];
		$page			= [];

		if ($page_id == 0 && $tag == '')
		{
			return null;
		}

		// The page is loaded with its body or with its metadata only.
		$metadata_only = $metadata_only ?? false;

		// retrieve from cache
		if (!$revision_id && $cache && ($cached_page = $this->get_cached_page($tag, $page_id, $metadata_only)))
		{
			$page = $cached_page;
		}

		// load page
		if (!$page)
		{
			if ($metadata_only)
			{
				$what_p =	'p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.created, p.modified, p.version_id, ' .
							'p.formatting, p.edit_note, p.minor_edit, p.page_size, p.reviewed, p.latest, p.handler, p.comment_on_id, ' .
							'p.page_lang, p.keywords, p.description, p.allow_rawhtml, p.disable_safehtml, p.typografica, p.noindex, p.deleted, ' .
							'u.user_name, o.user_name AS owner_name';
				$what_r =	'p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.created, p.modified, p.version_id, ' .
							'p.formatting, p.edit_note, p.minor_edit, p.page_size, p.reviewed, p.latest, p.handler, p.comment_on_id, ' .
							'p.page_lang, p.keywords, p.description, s.allow_rawhtml, s.disable_safehtml, s.typografica, s.noindex, p.deleted, ' .
							'u.user_name, o.user_name AS owner_name';
			}
			else
			{
				$what_p =	'p.*, u.user_name, o.user_name AS owner_name';
				$what_r =	'p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.created, p.modified, p.version_id, ' .
							'p.body, p.body_r, p.formatting, p.edit_note, p.minor_edit, p.page_size, p.reviewed, p.reviewed_time, ' .
							'p.reviewer_id, p.ip, p.latest, p.deleted, p.handler, p.comment_on_id, p.page_lang, ' .
							'p.description, p.keywords, s.revisions , s.footer_comments, s.footer_files, s.hide_toc, ' .
							's.hide_index, s.tree_level, s.allow_rawhtml, s.disable_safehtml, s.typografica, s.noindex, s.theme, ' .
							'u.user_name, o.user_name AS owner_name';
			}

			if ($page_id || !preg_match('/[^' . self::PATTERN['TAG_P'] . ']/u', $tag))
			{
				$page = $this->db->load_single(
					'SELECT ' . $what_p . ' ' .
					'FROM ' . $this->prefix . 'page p ' .
					'LEFT JOIN ' . $this->prefix . 'user o ON (p.owner_id = o.user_id) ' .
					'LEFT JOIN ' . $this->prefix . 'user u ON (p.user_id = u.user_id) ' .
					'WHERE ' .
						($page_id
							? 'p.page_id  = ' . (int) $page_id . ' '
							: 'p.tag = ' . $this->db->q($tag) . ' ') .
						($deleted
							? ''
							: 'AND p.deleted <> 1 ') .
					'LIMIT 1');

				$owner_id = $page['owner_id'] ?? 0;

				if ($revision_id)
				{
					$this->cache_page($page ?? [], $metadata_only);

					$revision = $this->db->load_single(
						'SELECT p.revision_id, ' . $what_r . ' ' .
						'FROM ' . $this->prefix . 'revision p ' .
						'LEFT JOIN ' . $this->prefix . 'user o ON (p.owner_id = o.user_id) ' .
						'LEFT JOIN ' . $this->prefix . 'user u ON (p.user_id = u.user_id) ' .
						'LEFT JOIN ' . $this->prefix . 'page s ON (p.page_id = s.page_id) ' .
						'WHERE ' .
							($page_id
								? 'p.page_id	= ' . (int) $page_id . ' '
								: 'p.tag		= ' . $this->db->q($tag) . ' ') .
							($deleted
								? ''
								: 'AND p.deleted <> 1 ') .
						'AND p.revision_id = ' . (int) $revision_id . ' ' .
						'LIMIT 1');

					// The version does not exist (or it is deleted): the
					// caller gets nothing, not a half-built page.
					if ($revision)
					{
						$revision['owner_id'] = $owner_id;
					}

					$page = $revision;
				}
			}
		}

		// cache result
		if (!empty($page) && !$revision_id && !$cached_page)
		{
			$this->cache_page($page, $metadata_only);
		}

		return $page;
	}

	/**
	* Get page from cache
	*
	* @param string		$tag			Page tag
	* @param int		$page_id
	* @param bool		$metadata_only	Returns only page with equal metadata_only marker. Default value is false.
	*
	* @return array<string, mixed>|false|null	Page from cache or FALSE if not found
	*/
	function get_cached_page(string $tag, int $page_id = 0, bool $metadata_only = false): array|false|null
	{
		if ($page_id == 0)
		{
			$page_id = $this->page_id_cache[$tag] ?? 0;
		}

		if ($page_id)
		{
			if (isset($this->page_cache[$page_id]))
			{
				if (!$this->page_cache[$page_id]['mdonly']
					|| $this->page_cache[$page_id]['mdonly'] == $metadata_only)
				{
					return $this->page_cache[$page_id];
				}
			}
			else
			{
				return false;
			}
		}

		return null;
	}

	/**
	* Put page in page cache.
	*
	* @param array<string, mixed>	$page			Page data
	* @param bool	$metadata_only	Marks that page contains metadata only (all attributes, excepts page body)
	*/
	function cache_page(array $page, bool $metadata_only = false): void
	{
		// do not override current page
		if ((isset($this->page['page_id']) && isset($page['page_id'])
			&& $this->page['page_id'] == $page['page_id']
			&& $metadata_only)
			|| empty($page))
		{
			return;
		}

		// cache page
		$page_id = Ut::integer($page['page_id'] ?? 0);
		$this->page_cache[$page_id]				= $page;
		$this->page_cache[$page_id]['mdonly']	= $metadata_only;

		// cache page_id to avoid roundtrips
		if (isset($page['tag']))
		{
			$this->page_id_cache[Ut::text($page['tag'])] = $page_id;
		}
	}

	/**
	* Forget the cached copy of a page.
	*
	* The core keeps the pages that it has loaded in a cache. A page that
	* the core has changed must not be served from the cache any more.
	*
	* @param int		$page_id	The id of the page.
	* @param string	$tag		The name of the page. The name of a page
	*							changes when the page is renamed or removed.
	*/
	function clear_page_cache(int $page_id, string $tag = ''): void
	{
		unset($this->page_cache[$page_id]);

		// The name of the page is not known any more: the core must not
		// serve the name of a page that it has changed.
		$cached_tag = $this->page_tag_cache[$page_id] ?? '';

		unset($this->page_tag_cache[$page_id]);

		if ($tag === '')
		{
			$tag = $cached_tag;
		}

		if ($tag !== '')
		{
			unset($this->page_id_cache[$tag]);
		}
	}

	/**
	 * Invalidate the published cache of a page.
	 *
	 * The core publishes the pages of the wiki in the cache of the web
	 * server: a page that the core has changed must not be served from that
	 * cache any more.
	 *
	 * @param string $tag The name of the page.
	 *
	 * @return int The number of the files of the cache that are stale.
	 */
	function invalidate_published_cache(string $tag): int
	{
		if (!$tag || !$this->db->cache)
		{
			return 0;
		}

		$n = $this->http->invalidate_page($tag);

		$this->db->invalidate_sql_cache();

		return $n;
	}

	/**
	 * Invalidate the whole published cache of the wiki.
	 *
	 * The core publishes the pages of the wiki in the cache of the web
	 * server: a change of the look of the wiki (the theme, the color scheme,
	 * the panels of the sticky rail) is in every answer of that cache, the
	 * core invalidates all of them.
	 *
	 * @return int The number of the files of the cache that are stale.
	 */
	function invalidate_published_cache_all(): int
	{
		if (!$this->db->cache)
		{
			return 0;
		}

		return $this->http->invalidate_all();
	}

	/**
	 * Publish the validator of the page: the time of the last change.
	 *
	 * The time of the page is the time of the wiki (UTC): the server of the
	 * wiki may be in another timezone. The validator gets a grace period of
	 * two minutes, the answer of the server may come from its cache.
	 *
	 * @return int The time of the validator, 0 when the page has no time.
	 */
	function publish_page_validator(): int
	{
		if (!isset($this->page['modified']) || !$this->page['modified'])
		{
			return 0;
		}

		$timestamp = $this->sql2time(Ut::text($this->page['modified'])) + 120;

		$this->http->last_modified($timestamp);

		return $timestamp;
	}

	/**
	 * Remembers the record of a file in the cache of the core.
	 *
	 * The core keeps the files that it has read in a cache: the handlers
	 * and the actions that read the files themselves give their records to
	 * the core, so that the core does not read them again.
	 *
	 * @param array<string, mixed>	$file	The record of the file.
	 */
	function cache_file(array $file): void
	{
		if (!isset($file['page_id'], $file['file_name']))
		{
			return;
		}

		$this->file_cache[Ut::integer($file['page_id'])][Ut::text($file['file_name'])] = $file;
	}

	/**
	 * Forgets the copies of the files that the core has cached.
	 *
	 * @param int    $page_id   The id of the page. 0 means every page.
	 * @param string $file_name The name of the file. '' means every file.
	 */
	function clear_file_cache(int $page_id = 0, string $file_name = ''): void
	{
		if (!$page_id)
		{
			$this->file_cache = [];
		}
		else if ($file_name !== '')
		{
			unset($this->file_cache[$page_id][$file_name]);
		}
		else
		{
			unset($this->file_cache[$page_id]);
		}
	}

	function cache_wanted_page(string $tag, int $page_id = 0, bool $check = false): void
	{
		if (!$check)
		{
			($page_id
				? $this->wanted_cache['page_id'][$page_id] = 1
				: $this->wanted_cache['tag'][$tag] = 1
			);

		}
		else if ($this->_load_page($tag, $page_id, null, LOAD_CACHE, LOAD_META) == '')
		{
			($page_id
				? $this->wanted_cache['page_id'][$page_id] = 1
				: $this->wanted_cache['tag'][$tag] = 1
			);
		}
	}

	/**
	* Clear Wanted cache from tag
	*
	* @param string		$tag
	* @param int		$page_id
	*/
	function clear_cache_wanted_page(string $tag, int $page_id = 0): void
	{
		($page_id
			? $this->wanted_cache['page_id'][$page_id] = 0
			: $this->wanted_cache['tag'][$tag] = 0
		);
	}

	/**
	* Check if page is in cache
	*
	* @param string		$tag
	* @param int		$page_id
	*
	* @return int|string	Return TRUE if tag in Wanted cache and FALSE if not
	*/
	function get_cached_wanted_page(string $tag, int $page_id = 0): int|string
	{
		if ($page_id)
		{
			return $this->wanted_cache['page_id'][$page_id] ?? '';
		}
		else
		{
			return $this->wanted_cache['tag'][$tag] ?? '';
		}
	}

	/**
	 * The pages that use the files of the pages.
	 *
	 * @param list<int>	$page_ids	The ids of the pages.
	 *
	 * @return list<int>|null	The ids of the pages that use the files.
	 */
	function preload_file_links(array $page_ids): ?array
	{
		if (empty($page_ids))
		{
			return null;
		}

		$file_ids		= [];
		$file_page_ids	= [];

		// get file links
		if ($links = $this->db->load_all(
			'SELECT file_id ' .
			'FROM ' . $this->prefix . 'file_link ' .
			'WHERE page_id IN (' . $this->ids_string($page_ids) . ')'))
		{
			foreach ($links as $link)
			{
				$file_ids[] = Ut::integer($link['file_id']);
			}
		}

		if (!empty($file_ids))
		{
			// get and cache file data
			if ($files = $this->db->load_all(
				'SELECT ' . $this->file_meta . ' ' .
				'FROM ' . $this->prefix . 'file ' .
				'WHERE file_id IN (' . $this->ids_string($file_ids) . ') ' .
				'AND deleted <> 1 '
				, true))
			{
				foreach ($files as $file)
				{
					$file_page_id = Ut::integer($file['page_id']);
					$this->file_cache[$file_page_id][Ut::text($file['file_name'])] = $file;

					if ($file_page_id)
					{
						$file_page_ids[] = $file_page_id;
					}
				}

				return $file_page_ids;
			}
		}

		// No page uses the files: the core answers with nothing.
		return null;
	}

	/**
	 * The links of the pages of the request in the cache of the core.
	 *
	 * @param list<int>	$page_ids	The ids of the pages.
	 * @param bool		$default	Whether the links of the menu of the wiki are cached too.
	 */
	function preload_links(array $page_ids, bool $default = false): void
	{
		if (empty($page_ids) && !$default)
		{
			return;
		}

		$exists		= [];
		$pages		= [];
		$spages		= [];
		$q_spages	= [];
		$p_ids		= [];
		$user		= $this->get_user();
		$lang		= $this->get_user_language();

		if (!empty($page_ids))
		{
			// cache file links
			if ($file_page_ids = $this->preload_file_links($page_ids))
			{
				$p_ids	= array_merge($page_ids, $file_page_ids);
			}
			else
			{
				$p_ids	= $page_ids;
			}

			// get page links
			if ($links = $this->db->load_all(
				'SELECT to_page_id, to_tag ' .
				'FROM ' . $this->prefix . 'page_link ' .
				'WHERE from_page_id IN (' . $this->ids_string($page_ids) . ')'))
			{
				foreach ($links as $link)
				{
					$to_page_id = Ut::integer($link['to_page_id']);
					$p_ids[] = $to_page_id;

					if (!$to_page_id)
					{
						$pages[] = Ut::text($link['to_tag']);
					}
				}
			}
		}

		if ($default)
		{
			// get menu links
			if ($menu_items = $this->db->load_all(
				'SELECT DISTINCT page_id ' .
				'FROM ' . $this->prefix . 'menu ' .
				'WHERE (user_id = ' . (int) $this->db->system_user_id . ' ' .
					($lang
						? 'AND menu_lang = ' . $this->db->q($lang) . ' '
						: '') .
				') ' .
					($user
						? 'OR (user_id = ' . Ut::integer($user['user_id']) . ' ) '
						: '')
				, true))
			{
				foreach ($menu_items as $item)
				{
					$p_ids[] = Ut::integer($item['page_id']);
				}
			}

			// get default links
			// TODO: parse into link table, page_id we want
			if (isset($user['user_name']))
			{
				$pages[]	= Ut::text($this->db->users_page) . '/' . Ut::text($user['user_name']);
				$pages[]	= Ut::text($this->db->account_page);
			}
			else
			{
				$pages[]	= Ut::text($this->db->registration_page);
			}

			$pages[]	= Ut::text($this->db->category_page);
			$pages[]	= Ut::text($this->db->help_page);
			$pages[]	= Ut::text($this->db->privacy_page);
			$pages[]	= Ut::text($this->db->root_page);
			$pages[]	= Ut::text($this->db->users_page);
			$pages[]	= Ut::text($this->db->terms_page);

			$pages[]	= Ut::text($this->db->login_page);
			$pages[]	= Ut::text($this->db->search_page);
			$pages[]	= Ut::text($this->tag);

			$pages		= array_unique($pages);

			foreach ($pages as $page)
			{
				if ($page != '')
				{
					$spages[]		= $page;
					$q_spages[]		= $this->db->q(Ut::nullable_text($page));
				}
			}

			sort($q_spages);
		}

		$p_ids		= array_unique($p_ids);
		sort($p_ids);

		$_page_ids	= [];

		// cache page data
		if ($links = $this->db->load_all(
			'SELECT ' . $this->page_meta . ' ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE page_id IN (' . $this->ids_string($p_ids) . ') ' .
				($default
					? 'OR tag IN ( ' . implode(', ', $q_spages) . ' ) '
					: '')
			, true))
		{
			foreach ($links as $link)
			{
				$this->cache_page($link, true);
				$this->page_id_cache[Ut::text($link['tag'])]	= Ut::integer($link['page_id']);
				$exists[]							= Ut::text($link['tag']);
				$_page_ids[]						= Ut::integer($link['page_id']);
			}
		}

		// check for wanted pages
		$notexists = @array_values(@array_diff($spages, $exists));

		foreach ($notexists as $notexist)
		{
			$index = array_search($notexist, $spages, true);

			if ($index !== false && isset($pages[$index]))
			{
				$this->cache_wanted_page(Ut::text($pages[$index]), 0, true);
			}
		}

		// cache only read acl
		$this->preload_acl($_page_ids);

		// current page
		// The core may preload the links outside of a page of the request:
		// there is no name of the page then.
		if ($this->tag && isset($this->page_id_cache[$this->tag]))
		{
			// cache all acls to avoid multiple queries to get non-read privileges
			$this->preload_acl([$this->page_id_cache[$this->tag]], null);
		}
	}

	/**
	 * The page of the request.
	 *
	 * @param array<string, mixed>|null	$page	The row of the page, null when
	 * 															the page of the request does not exist.
	 */
	function set_page(?array $page): void
	{
		if (isset($page['deleted']) && $page['deleted'] && !$this->is_admin())
		{
			$page['body']			= '';
			$page['body_r']			= '';
			$page['title']			= '';
			$page['description']	= '';
			$page['keywords']		= '';
			$page['noindex']		= 1;
		}

		$this->page	= $page ?? [];

		if (isset($this->page['tag']))
		{
			$this->tag = Ut::text($this->page['tag']);
		}

		$lang	= $_REQUEST['lang']	?? '';
		$add	= $_REQUEST['add']	?? null;

		if (isset($page['page_lang']) && $this->known_language(Ut::nullable_text($page['page_lang'])))
		{
			$this->page_lang = Ut::text($page['page_lang']);
		}
		else if ($add && $this->known_language(Ut::nullable_text($lang)))
		{
			$this->page_lang = Ut::text($lang);
		}
		else if ($add)
		{
			$this->page_lang = $this->user_lang;
		}
		else
		{
			$this->page_lang = $this->db->language;
		}
	}

	// STANDARD QUERIES
	/**
	 * The versions of a page.
	 *
	 * @param int	$page_id		The id of the page.
	 * @param bool	$minor_edit	Whether the versions that are minor changes are read too.
	 * @param bool	$deleted		Whether the versions that are removed are read too.
	 * @param int	$limit		The number of the versions in a page of the list.
	 *
	 * @return array{list<array<string, mixed>>, array<string, mixed>}	The versions and the pagination.
	 */
	function load_revisions(int $page_id, bool $minor_edit = true, bool $deleted = false, int $limit = 100): array
	{
		$revisions	= [];
		$pagination	= [];

		$page_meta = 'p.page_id, p.version_id, p.owner_id, p.user_id, p.tag, p.modified, p.edit_note, p.minor_edit, ' .
					 'p.page_size, p.reviewed, p.latest, p.deleted, p.comment_on_id, p.title, u.user_name, o.user_name as reviewer ';

		$selector =
			'FROM ' . $this->prefix . 'revision p ' .
			'LEFT JOIN ' . $this->prefix . 'user u ON (p.user_id = u.user_id) ' .
			'LEFT JOIN ' . $this->prefix . 'user o ON (p.reviewer_id = o.user_id) ' .
			'WHERE p.page_id = ' . (int) $page_id . ' ' .
				(!$minor_edit
					? 'AND p.minor_edit = 0 '
					: '') .
				($deleted
					? ''
					: 'AND p.deleted <> 1 ');

		// count pages
		$count_revisions = $this->db->load_single(
			'SELECT COUNT(p.revision_id) AS n ' .
			$selector
			);

		$pagination = $this->pagination(Ut::integer($count_revisions['n'] ?? 0), $limit);

		$revisions = $this->db->load_all(
			'SELECT p.revision_id, ' . $page_meta . ' ' .
			$selector .
			'ORDER BY p.modified DESC ' .
			$pagination['limit'], true);

		if ($revisions && !$pagination['offset'])
		{
			if ($cur = $this->db->load_single(
				'SELECT 0 AS revision_id, ' . $page_meta . ' ' .
				'FROM ' . $this->prefix . 'page p ' .
				'LEFT JOIN ' . $this->prefix . 'user u ON (p.user_id = u.user_id) ' .
				'LEFT JOIN ' . $this->prefix . 'user o ON (p.reviewer_id = o.user_id) ' .
				'WHERE p.page_id = ' . (int) $page_id . ' ' .
					(!$minor_edit
						? 'AND p.minor_edit = 0 '
						: '') .
					($deleted
						? ''
						: 'AND p.deleted <> 1 ') .
				'ORDER BY p.modified DESC ' .
				'LIMIT 1'))
			{
				array_unshift($revisions, $cur);
			}
		}
		else if (!$revisions)
		{
			$revisions = $this->db->load_all(
				'SELECT 0 AS revision_id, ' . $page_meta . ' ' .
				'FROM ' . $this->prefix . 'page p ' .
				'LEFT JOIN ' . $this->prefix . 'user u ON (p.user_id = u.user_id) ' .
				'LEFT JOIN ' . $this->prefix . 'user o ON (p.reviewer_id = o.user_id) ' .
				'WHERE p.page_id = ' . (int) $page_id . ' ' .
					($deleted
						? ''
						: 'AND p.deleted <> 1 ') .
				'ORDER BY p.modified DESC ' .
				'LIMIT 1');
		}

		return [$revisions, $pagination];
	}

	/**
	 * The pages that link to a page.
	 *
	 * @param string	$to_tag	The name of the page that is linked to.
	 * @param string	$tag		The name of the cluster of the pages.
	 * @param int		$limit	The number of the pages in a page of the list.
	 *
	 * @return array{list<array<string, mixed>>, array<string, mixed>}|null	The pages and the pagination.
	 */
	function load_pages_linking(string $to_tag, string $tag = '', ?int $limit = 100): ?array
	{
		$selector =
			'FROM ' . $this->prefix . 'page_link l ' .
			'INNER JOIN ' . $this->prefix . 'page p ON (p.page_id = l.from_page_id) ' .
			'WHERE ' . ($tag
				? 'p.tag LIKE ' . $this->db->q($tag . '/%') . ' AND '
				: '') .
			'(l.to_tag = ' . $this->db->q($to_tag) . ') ';

		// count pages
		$count_pages = $this->db->load_single(
			'SELECT COUNT(p.page_id) AS n ' .
			$selector
			);

		$pagination = $this->pagination(Ut::integer($count_pages['n'] ?? 0), $limit);

		if ($pages = $this->db->load_all(
			'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.page_lang ' .
			$selector .
			'ORDER BY p.tag COLLATE ' . $this->db->collate() . ' ' .
			$pagination['limit'], true))
		{
			return [$pages, $pagination];
		}

		// No page links to the page: the core answers with nothing.
		return null;
	}

	/**
	 * The pages that a page links to.
	 *
	 * @param string	$to_tag	The name of the page that holds the links.
	 * @param string	$tag		The name of the cluster of the pages.
	 * @param int		$limit	The number of the pages in a page of the list.
	 *
	 * @return array{list<array<string, mixed>>, array<string, mixed>}|null	The pages and the pagination.
	 */
	function load_page_links(string $to_tag, string $tag = '', ?int $limit = 100): ?array
	{
		$selector =
			'FROM ' . $this->prefix . 'page_link l ' .
			'INNER JOIN ' . $this->prefix . 'page p ON (p.page_id = l.to_page_id) ' .
			'WHERE ' . ($tag
				? 'p.tag LIKE ' . $this->db->q($tag . '/%') . ' AND '
				: '') .
			'(l.from_page_id = ' . (int) $this->get_page_id($to_tag) . ') ';

		// count pages
		$count_pages = $this->db->load_single(
			'SELECT COUNT(p.page_id) AS n ' .
			$selector
			);

		$pagination = $this->pagination(Ut::integer($count_pages['n'] ?? 0), $limit);

		if ($pages = $this->db->load_all(
			'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.page_lang ' .
			$selector .
			'ORDER BY p.tag COLLATE ' . $this->db->collate() . ' ' .
			$pagination['limit'], true))
		{
			return [$pages, $pagination];
		}

		// The page links to no page: the core answers with nothing.
		return null;
	}

	/**
	 * The external links of the pages.
	 *
	 * @param list<int>|null	$page_ids	The ids of the pages, null for all of them.
	 *
	 * @return list<array<string, mixed>>|null	The links and their number.
	 */
	function load_external_links(?array $page_ids = null): ?array
	{
		return $this->db->load_all(
			'SELECT ' .
			(!is_null($page_ids)
				? 'page_id, link, COUNT(link) AS num '
				: 'link, COUNT(link) AS num ') .
			'FROM ' . $this->prefix . 'external_link ' .
			(!is_null($page_ids)
				? 'WHERE page_id IN (' . $this->ids_string($page_ids) . ') '
				: '') .
			'GROUP BY ' .
				(!is_null($page_ids)
				? 'page_id, link '
				: 'link ') .
			'ORDER BY num DESC');
	}

	/**
	 * The pages that use a file.
	 *
	 * @param int					$file_id	The id of the file.
	 * @param string|null			$tag		The name of the cluster of the pages.
	 * @param int|null			$limit		The number of the pages in a page of the list.
	 * @param array<string, mixed>|string|null	$params	The parameters of the pagination.
	 *
	 * @return array{list<array<string, mixed>>, array<string, mixed>}|null	The pages and the pagination.
	 */
	function load_file_links(int $file_id, ?string $tag = '', ?int $limit = 100, array|string|null $params = []): ?array
	{
		$selector =
			'FROM ' . $this->prefix . 'file_link l ' .
				'INNER JOIN ' . $this->prefix . 'page p ON (p.page_id = l.page_id) ' .
				'INNER JOIN ' . $this->prefix . 'file u ON (u.file_id = l.file_id) ' .
			'WHERE ' . ($tag
					? 'p.tag LIKE ' . $this->db->q($tag . '/%') . ' AND '
					: '') .
			'l.file_id = ' . (int) $file_id . ' ';

		// count pages
		$count_pages = $this->db->load_single(
			'SELECT COUNT(p.page_id) AS n ' .
			$selector
			);

		$pagination = $this->pagination(Ut::integer($count_pages['n'] ?? 0), $limit, 'f', $params);

		if ($pages = $this->db->load_all(
			'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.page_lang ' .
			$selector .
			'ORDER BY p.tag COLLATE ' . $this->db->collate() . ' ' .
			$pagination['limit'], true))
		{
			return [$pages, $pagination];
		}

		// No page uses the file: the core answers with nothing.
		return null;
	}

	/**
	 * The pages that have changed.
	 *
	 * @param int		$limit			The number of the pages in a page of the list.
	 * @param string	$tag			The name of the cluster of the pages.
	 * @param string	$from			The date of the oldest change.
	 * @param bool		$minor_edit		Whether the pages that are minor changes are read too.
	 * @param bool		$default_pages	Whether the pages of the users that are not confirmed are read too.
	 * @param bool		$deleted		Whether the pages that are removed are read too.
	 *
	 * @return array{list<array<string, mixed>>, array<string, mixed>}	The pages and the pagination.
	 */
	function load_changed(?int $limit = 100, string $tag = '', string $from = '', bool $minor_edit = true, bool $default_pages = false, bool $deleted = false): array
	{
		$pages		= [];
		$pagination	= [];

		$selector =
			'FROM ' . $this->prefix . 'page p ' .
				'LEFT JOIN ' . $this->prefix . 'user u ON (p.user_id = u.user_id) ' .
				'LEFT JOIN ' . $this->prefix . 'revision r1 ON (p.page_id = r1.page_id) ' .
				'LEFT JOIN ' . $this->prefix . 'revision r2 ON (p.page_id = r2.page_id AND r1.revision_id < r2.revision_id) ' .
			'WHERE p.comment_on_id = 0 ' .
				($from
					? 'AND p.modified <= ' . $this->db->q($from . ' 23:59:59') . ' '
					: '') .
				($tag
					? 'AND p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
					: '') .
				(!$minor_edit
					? 'AND p.minor_edit = 0 '
					: '') .
				($deleted
					? ''
					: 'AND p.deleted <> 1 ') .
				($default_pages
					? ''
					: 'AND (u.account_type = 0 OR p.user_id = 0) ') .
			'AND r2.revision_id IS NULL ';

		// count pages
		$count_pages = $this->db->load_single(
			'SELECT COUNT(p.page_id) AS n ' .
			$selector
			);

		$pagination = $this->pagination(Ut::integer($count_pages['n'] ?? 0), $limit);

		$pages = $this->db->load_all(
		'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.title, p.created, p.modified, p.edit_note, p.minor_edit,
				p.reviewed, p.latest, p.handler, p.comment_on_id, p.page_lang, p.page_size, r1.page_size as parent_size, r1.revision_id, u.user_name ' .
		$selector .
		'ORDER BY p.modified DESC ' .
		$pagination['limit'], true);

		if ($pages)
		{
			$page_ids = [];

			foreach ($pages as $page)
			{
				$this->cache_page($page, true);
				$page_ids[]	= Ut::integer($page['page_id']);
			}

			$this->preload_acl($page_ids);
		}

		// The core answers with the list of the pages that have changed and
		// with the pagination, also when the list is empty.
		return [$pages, $pagination];
	}

	// used for comment feed
	/**
	 * The comments of the wiki for the feed.
	 *
	 * @param int		$limit	The number of the comments.
	 * @param string	$tag		The name of the cluster of the pages.
	 * @param bool		$deleted	Whether the comments that are removed are read too.
	 *
	 * @return list<array<string, mixed>>|null	The comments.
	 */
	function load_comment_feed(int $limit = 100, string $tag = '', bool $deleted = false): ?array
	{
		$pages	= [];
		$limit	= $this->get_list_count($limit);

		if ($pages = $this->db->load_all(
		'SELECT c.page_id, c.owner_id, c.tag, c.title, c.created, c.modified, c.edit_note, c.minor_edit, c.latest,
				c.handler, c.comment_on_id, c.page_lang, c.body, c.body_r, u.user_name, p.title AS page_title, p.tag AS page_tag ' .
		'FROM ' . $this->prefix . 'page c ' .
			'LEFT JOIN ' . $this->prefix . 'user u ON (c.user_id = u.user_id) ' .
			'LEFT JOIN ' . $this->prefix . 'page p ON (c.comment_on_id = p.page_id) ' .
		'WHERE c.comment_on_id <> 0 ' .
			($tag
				? 'AND p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
				: '') .
			($deleted
				? ''
				: 'AND p.deleted <> 1 AND c.deleted <> 1 ') .
		'ORDER BY c.created DESC ' .
		'LIMIT ' . $limit))
		{
			$page_ids = [];

			foreach ($pages as $page)
			{
				$this->cache_page($page, true);
				$page_ids[]	= Ut::integer($page['comment_on_id']);
			}

			$this->preload_acl($page_ids);
		}

		return $pages;
	}

	/**
	 * Load comment-feed candidates without their body columns.
	 *
	 * The feed loads one body at a time after the access check. This keeps
	 * the public load_comment_feed() contract intact while avoiding the
	 * overfetch of every candidate body.
	 *
	 * @param int		$limit	The number of the comments.
	 * @param string	$tag		The name of the cluster of the pages.
	 * @param bool		$deleted	Whether the comments that are removed are read too.
	 *
	 * @return list<array<string, mixed>>|null	The comments.
	 */
	function load_comment_feed_candidates(int $limit = 100, string $tag = '', bool $deleted = false): ?array
	{
		$pages	= [];
		$limit	= $this->get_list_count($limit);

		if ($pages = $this->db->load_all(
		'SELECT c.page_id, c.owner_id, c.tag, c.title, c.created, c.modified, c.edit_note, c.minor_edit, c.latest,
				c.handler, c.comment_on_id, c.page_lang, u.user_name, p.title AS page_title, p.tag AS page_tag ' .
		'FROM ' . $this->prefix . 'page c ' .
			'LEFT JOIN ' . $this->prefix . 'user u ON (c.user_id = u.user_id) ' .
			'LEFT JOIN ' . $this->prefix . 'page p ON (c.comment_on_id = p.page_id) ' .
		'WHERE c.comment_on_id <> 0 ' .
			($tag
				? 'AND p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
				: '') .
			($deleted
				? ''
				: 'AND p.deleted <> 1 AND c.deleted <> 1 ') .
		'ORDER BY c.created DESC ' .
		'LIMIT ' . $limit))
		{
			$page_ids = [];

			foreach ($pages as $page)
			{
				$this->cache_page($page, true);
				$page_ids[]	= Ut::integer($page['comment_on_id']);
			}

			$this->preload_acl($page_ids);
		}

		return $pages;
	}

	/**
	 * Load one comment body.
	 *
	 * Comment lists are loaded without body columns first. This keeps a page
	 * of comments metadata-only; each body is fetched just before it is
	 * rendered and can then be discarded. The deletion flags close the race
	 * where a comment (or its parent page) is removed after the metadata
	 * query.
	 *
	 * @param int	$page_id	Comment page id.
	 *
	 * @return array<string, mixed>|null	Comment body, rendered body, table of contents and deletion state.
	 */
	function load_comment_body(int $page_id): ?array
	{
		return $this->db->load_single(
			'SELECT c.page_id, c.body, c.body_r, c.body_toc, c.deleted, p.deleted AS parent_deleted ' .
			'FROM ' . $this->prefix . 'page c ' .
				'LEFT JOIN ' . $this->prefix . 'page p ON (c.comment_on_id = p.page_id) ' .
			'WHERE c.page_id = ' . (int) $page_id . ' ' .
				'AND c.comment_on_id <> 0 ' .
			$this->db->limit()
		);
	}

	/**
	 * The files that are removed.
	 *
	 * @param int		$limit	The number of the files in a page of the list.
	 * @param bool	$cache	Whether the answer of the database may be kept in its cache.
	 *
	 * @return array{list<array<string, mixed>>, array<string, mixed>}	The files and the pagination.
	 */
	function load_deleted_files(int $limit = 50, bool $cache = true): array
	{
		$deleted	= [];
		$pagination	= [];

		$count_deleted = $this->db->load_single(
			'SELECT COUNT(file_id) AS n ' .
			'FROM ' . $this->prefix . 'file ' .
			'WHERE deleted = 1 LIMIT 1'
			, $cache);

		$total = $count_deleted !== null ? Ut::integer($count_deleted['n']) : 0;

		if ($total)
		{
			$pagination = $this->pagination($total, $limit);

			$deleted = $this->db->load_all(
				'SELECT f.file_id, f.page_id, f.user_id, f.file_name, f.created, f.modified, f.file_description,
						f.file_lang, f.caption, u.user_name ' .
				'FROM ' . $this->prefix . 'file f ' .
					'LEFT JOIN ' . $this->prefix . 'user u ON (f.user_id = u.user_id) ' .
				'WHERE f.deleted = 1 ' .
				'ORDER BY f.modified DESC, f.file_name ASC ' .
				$pagination['limit'], $cache);
		}

		return [$deleted, $pagination];
	}

	/**
	 * The pages that are removed.
	 *
	 * @param int		$limit	The number of the pages in a page of the list.
	 * @param bool	$cache	Whether the answer of the database may be kept in its cache.
	 *
	 * @return array{list<array<string, mixed>>, array<string, mixed>}	The pages and the pagination.
	 */
	function load_deleted_pages(int $limit = 50, bool $cache = true): array
	{
		$deleted	= [];
		$pagination	= [];

		$count_deleted = $this->db->load_single(
			'SELECT COUNT(page_id) AS n ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE deleted = 1 LIMIT 1'
			, $cache);

		$total = $count_deleted !== null ? Ut::integer($count_deleted['n']) : 0;

		if ($total)
		{
			$pagination = $this->pagination($total, $limit);

			$deleted = $this->db->load_all(
				'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.created, p.modified, p.edit_note,
						p.minor_edit, p.latest, p.handler, p.comment_on_id, p.page_lang, p.title, p.keywords,
						p.description, u.user_name ' .
				'FROM ' . $this->prefix . 'page p ' .
					'LEFT JOIN ' . $this->prefix . 'user u ON (p.user_id = u.user_id) ' .
				'WHERE p.deleted = 1 ' .
				'ORDER BY p.modified DESC, p.tag ASC ' .
				$pagination['limit'], $cache);
		}

		return [$deleted, $pagination];
	}

	/**
	 * The versions of the pages that are removed.
	 *
	 * @param int		$limit	The number of the versions in a page of the list.
	 * @param bool	$cache	Whether the answer of the database may be kept in its cache.
	 *
	 * @return array{list<array<string, mixed>>, array<string, mixed>}	The versions and the pagination.
	 */
	function load_deleted_revisions(int $limit = 50, bool $cache = true): array
	{
		$deleted	= [];
		$pagination	= [];

		$count_deleted = $this->db->load_single(
			"SELECT COUNT(revision_id) AS n " .
			"FROM " . $this->prefix . "revision " .
			"WHERE deleted = 1 LIMIT 1"
			, $cache);

		$total = $count_deleted !== null ? Ut::integer($count_deleted['n']) : 0;

		if ($total)
		{
			$pagination = $this->pagination($total, $limit);

			$deleted = $this->db->load_all(
				'SELECT r.revision_id, r.page_id, r.version_id, r.owner_id, r.user_id, r.tag, r.created, r.modified, r.edit_note,
						r.minor_edit, r.latest, r.handler, r.comment_on_id, r.page_lang, r.title, r.keywords,
						r.description, u.user_name ' .
				'FROM ' . $this->prefix . 'revision r ' .
					'LEFT JOIN ' . $this->prefix . 'user u ON (r.user_id = u.user_id) ' .
				'WHERE r.deleted = 1 ' .
				'ORDER BY r.modified DESC, r.tag ASC ' .
				$pagination['limit'], $cache);
		}

		return [$deleted, $pagination];
	}

	/**
	 * The categories of an object of the wiki.
	 *
	 * A type of 0 asks for the categories of the object, whatever the type
	 * of the object is.
	 *
	 * @param int  $object_id The id of the object.
	 * @param int  $type_id   The type of the object.
	 * @param bool $cache     Whether the answer of the database may be kept in its cache.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	function load_categories(int $object_id = 0, int $type_id = OBJECT_PAGE, bool $cache = false): array
	{
		return $this->category_cache[$object_id][$type_id] ?? $this->db->load_all(
			'SELECT c.category_id, c.category, c.category_lang ' .
			'FROM ' . $this->prefix . 'category c ' .
				'INNER JOIN ' . $this->prefix . 'category_assignment ca ON (c.category_id = ca.category_id) ' .
			'WHERE ca.object_id  = ' . (int) $object_id . ' ' .
			($type_id
				? 'AND ca.object_type_id = ' . (int) $type_id . ' '
				: ''),
			$cache);
	}

	/**
	 * Loads the categories of the objects at once and keeps them in the cache
	 * of the core.
	 *
	 * The cache of an object is replaced, not appended to: the core must not
	 * hold the categories of an object twice.
	 *
	 * @param array<int, int> $object_ids The ids of the objects.
	 * @param int             $type_id   The type of the objects.
	 * @param bool            $cache     Whether the answer of the database may be kept in its cache.
	 */
	function preload_categories(array $object_ids, int $type_id = OBJECT_PAGE, bool $cache = true): void
	{
		if (empty($object_ids))
		{
			return;
		}

		$cache_ids = [];
		sort($object_ids);

		if ($categories = $this->db->load_all(
			'SELECT ca.object_id, ca.object_type_id, c.category_id, c.category, c.category_lang ' .
			'FROM ' . $this->prefix . 'category c ' .
				'INNER JOIN ' . $this->prefix . 'category_assignment ca ON (c.category_id = ca.category_id) ' .
			'WHERE ca.object_id IN (' . $this->ids_string($object_ids) . ') ' .
			($type_id
				? 'AND ca.object_type_id = ' . (int) $type_id . ' '
				: ''),
			$cache))
		{
			$loaded = [];

			foreach ($categories as $category)
			{
				$object_id = Ut::integer($category['object_id']);
				$type_id = Ut::integer($category['object_type_id']);
				$cache_ids[] = $object_id;
				$loaded[$object_id][$type_id][] = $category;
			}

			foreach ($loaded as $object_id => $categories_of_object)
			{
				foreach ($categories_of_object as $type => $categories_of_type)
				{
					// The core must not keep the categories that it has
					// loaded before: the cache of the object is replaced,
					// not appended to.
					$this->category_cache[$object_id][$type] = $categories_of_type;
				}
			}
		}

		$empty_results = array_diff($object_ids, $cache_ids);

		foreach ($empty_results as $object_id)
		{
			// also add empty results
			$this->category_cache[$object_id][$type_id] = [];
		}
	}

	/**
	 * The notice of the spam filter, when the body holds a word of the list.
	 *
	 * @param string	$text	The body of the page.
	 *
	 * @return string|null	The notice, null when the body is clean.
	 */
	function bad_words(string $text): ?string
	{
		/*
		ANTISPAM

		We load in the external antispam.conf file and then search the entire body content for each of the
		words defined as spam.  If we find any then we return a notice.
		See bug#188 - Enhanced Spam filtering
		*/
		if ($this->db->spam_filter)
		{
			// TODO: read table word and cache it
			if ($spam = file(Ut::file_path(CONFIG_DIR, 'antispam.conf')))
			{
				foreach ($spam as $one)
				{
					if (mb_stripos($text, trim($one)) !== false)
					{
						return $this->_t('PotentialSpam') . ' : <code>' . $one . '</code>';
					}
				}
			}
		}

		// The body of the page holds no word of the list of the spam.
		return null;
	}

	/**
	 * Page saving routine
	 *
	 * @param string	$tag			page address
	 * @param string	$body			page body (plain text)
	 * @param string	$title			page name (metadata)
	 * @param string	$edit_note		edit summary
	 * @param bool		$minor_edit		minor edit
	 * @param int		$reviewed
	 * @param int		$comment_on_id	commented page_id
	 * @param int		$parent_id		page_id of related comment or parent page
	 * @param string	$lang			page language
	 * @param bool		$mute			suppress email reminders and xml rss recompilation
	 * @param string	$user_name		attach guest pseudonym
	 * @param bool		$user_page		user is page owner
	 *
	 * @return string|null				body_r - pre-rendered wikitext
	 */
	function save_page(
		string	$tag,
		string	$body,
		string	$title			= '',
		string	$edit_note		= '',
		bool	$minor_edit		= false,
		int		$reviewed		= 0,
		int		$comment_on_id	= 0,
		int		$parent_id		= 0,
		string	$lang			= '',
		bool	$mute			= false,
		string	$user_name		= '',
		bool	$user_page		= false
	): ?string
	{
		if (!$tag)
		{
			return null;
		}

		// Resolve user data
		$user		= $this->resolve_user($user_name);
		$user_id	= $user['user_id'];
		$owner_id	= $user['owner_id'];
		$user_name	= $user['user_name'];
		$ip			= $this->get_user_ip();

		$page_id	= $this->get_page_id($tag);

		// Access check
		//
		// The page that is written is not the page of the request: the right
		// to write a page that is there comes from that page, the right to
		// create a page comes from the cluster of its name.
		$can_write	= ($page_id && $this->has_access('write', $page_id))
			|| (!$page_id && $this->has_access('create', '', $user_name, true, $tag))
			|| ($comment_on_id && $this->has_access('comment', $comment_on_id))
			|| $user_page;

		if (!$can_write)
		{
			$this->log(2, Ut::perc_replace(
				$this->_t('LogSaveNoRights', SYSTEM_LANG),
				$tag . ' ' . $title
				));

			return null;
		}

		// Cache invalidation
		$invalidate_tag = $comment_on_id
			? (string) ($this->get_page_tag($comment_on_id) ?? '')
			: (string) $tag;

		$this->invalidate_published_cache($invalidate_tag);

		// Pre‑format body
		$body		= $this->format($body, 'pre_wacko');
		// Always build body_toc (pages and comments) so sticky ToC / {{toc}} work in comments
		$body_r		= $this->compile_body($body, $page_id, true) ?? '';
		$body_toc	= $this->body_toc ?? null;

		$title		= $this->sanitize_text_field($title, true);
		$edit_note	= $this->sanitize_text_field($edit_note, true);

		// Description (forum only)
		$desc = $this->generate_description($body, (bool)$comment_on_id);

		// Reviewer (if reviewed > 0)
		$reviewer_id = $reviewed ? $user_id : null;

		$old_page = $this->load_page('', $page_id, null, null, null, true);

		if (!$old_page)
		{
			// === NEW PAGE ===
			$lang		= $this->resolve_language($lang);
			$title		= $title ?: $this->get_default_title($tag, $comment_on_id);
			$depth		= $comment_on_id ? 1 : $this->get_page_depth($tag);
			$parent_id	= $comment_on_id ? $parent_id : $this->get_parent_id($tag);

			$this->insert_new_page(
				$page_id, $tag, $body, $body_r, $body_toc,
				$title, $edit_note, $desc,
				$comment_on_id, $parent_id, $depth,
				$owner_id, $user_id, $minor_edit,
				$reviewed, $reviewer_id, $ip, $lang
			);

			// Re‑fetch page_id after insert
			$page_id = $this->get_page_id($tag);

			// The pages that are below the new page: the core knows their
			// parent now. A page that was created before its parent was
			// waiting for it.
			if (!$comment_on_id)
			{
				$this->set_page_parents($tag);
			}

			// The page exists now: the core must not remember that the page
			// was wanted (that it did not exist).
			$this->clear_cache_wanted_page($tag);
			$this->clear_cache_wanted_page('', $page_id);

			// The links that point to the name of the page lead to the page
			// now: the core owns the tables of the links and must know the id
			// of the page that they point to.
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'page_link SET ' .
					'to_page_id	= ' . (int) $page_id . ' ' .
				'WHERE to_page_id = 0 ' .
					'AND to_tag		= ' . $this->db->q($tag)
			);

			// ACL defaults
			$acl = $this->get_acl_defaults($user_name, $comment_on_id, $tag);

			foreach (['read', 'write', 'comment', 'create', 'upload'] as $perm)
			{
				$this->save_acl($page_id, $perm, $acl[$perm]);
			}

			// Logging
			if (!$comment_on_id)
			{
				$this->log(
					4,
					Ut::perc_replace(
						$this->_t('LogPageCreated', SYSTEM_LANG),
						$tag . ' ' . $title
						)
					);
			}

			// Counters
			if ($comment_on_id)
			{
				$this->update_comments_count($comment_on_id, $owner_id);
			}
			else
			{
				$this->update_pages_count($owner_id);
			}

			// Watchers
			if ($this->db->autosubscribe && !$comment_on_id && $user['registered'])
			{
				$this->set_watch($user_id, $page_id);
			}

			if (!$mute)
			{
				if ($comment_on_id)
				{
					$this->notify_watcher(
						$page_id, $comment_on_id,
						$tag, $title, $body,
						$user_id, $user_name, $minor_edit
						);
				}
				else
				{
					$this->notify_new_page(
						$page_id, $tag, $title,
						$user_id, $user_name
						);
				}
			}
		}
		else
		{
			// === UPDATE EXISTING PAGE ===

			// The page was removed and is saved again: the page comes back.
			if (!empty($old_page['deleted']))
			{
				$this->restore_page((int) $page_id);
			}

			$this->set_language($this->page_lang);
			$title		= $title ?: $this->get_default_title($tag, $comment_on_id);
			$owner_id	= Ut::integer($old_page['owner_id'] ?? 0); // keep original owner

			// Only save if changed
			if ($old_page['body'] !== $body || $old_page['title'] !== $title)
			{
				if (!$old_page['comment_on_id'])
				{
					$this->save_revision($old_page);
				}

				$this->update_existing_page(
					$page_id, $old_page,
					$body, $body_r, $body_toc,
					$title, $edit_note, $desc,
					$comment_on_id, $owner_id, $user_id,
					$minor_edit, $reviewed, $reviewer_id
				);

				// The core has changed the page: the cached copy of the page
				// is stale.
				$this->clear_page_cache((int) $page_id);

				// Logging
				$log_msg = $old_page['comment_on_id']
					? 'LogCommentEdited'
					: 'LogPageEdited';

				$this->log(
					6,
					Ut::perc_replace(
						$this->_t($log_msg, SYSTEM_LANG),
						$tag . ' ' . $title
						)
					);

				// Notifications (only for non‑comments)
				if (!$comment_on_id && !$mute)
				{
					$this->notify_watcher(
						$page_id, $comment_on_id,
						$tag, $title, null,
						$user_id, $user_name, $minor_edit
					);
				}
			}
		}

		$this->write_feeds($mute, $comment_on_id, $tag);
		return $body_r;
	}

	/**
	 * Resolve user data (id, name, registered status)
	 *
	 * @param string	$user_name	The name of the user that the caller names.
	 *
	 * @return array{user_id: int, owner_id: int, registered: bool, user_name: string}	The data of the user.
	 */
	private function resolve_user(string $user_name = ''): array
	{
		$user_id	= 0;

		if ($user_name && $user_name != GUEST)
		{
			// The name of a user is not case-sensitive: the core finds the
			// user by their name in any case.
			$user_id	= $this->get_user_id_by_name($user_name);
		}

		if ($user_id)
		{
			// The page belongs to the user that the caller names.
			$user_name	= $this->get_user_name_by_id($user_id);
			$registered	= true;
		}
		else if ($this->get_user_name())
		{
			// The page belongs to the visitor: the name that the caller
			// names does not belong to a user of the wiki.
			$user_name	= $this->get_user_name();
			$user_id	= $this->get_user_id();
			$registered	= true;
		}
		else
		{
			// The page belongs to nobody: the visitor is a guest.
			$user_id	= 0;
			$registered	= false;
			$user_name	= GUEST;
		}

		return [
			'user_id'		=> $user_id,
			'owner_id'		=> $user_id,
			'registered'	=> $registered,
			'user_name'		=> $user_name,
		];
	}

	/**
	 * Generate page description for forum topics
	 */
	private function generate_description(string $body, bool $is_comment): string
	{
		if ($is_comment || !$this->forum)
		{
			return '';
		}

		$desc = $this->format(mb_substr($body, 0, 500), 'cleanwacko');

		if (mb_strlen($desc) > 240)
		{
			$desc = mb_substr($desc, 0, 240) . '[...]';
		}

		return $desc;
	}

	/**
	 * Resolve page language
	 */
	private function resolve_language(string $lang): string
	{
		if (empty($lang))
		{
			$requested	= $_REQUEST['lang'] ?? '';
			$lang		= is_string($requested) ? $requested : '';

			if (!$this->known_language($lang))
			{
				$lang = $this->user_lang;
			}
		}

		return $lang ?: $this->db->language;
	}

	/**
	 * Get default page title
	 */
	private function get_default_title(string $tag, int $comment_on_id): string
	{
		if ($comment_on_id)
		{
			return $this->_t('Comment') . ' ' . substr($tag, 7);
		}

		return $this->get_page_title($tag);
	}

	/**
	 * Insert a new page (SQL unchanged)
	 */
	private function insert_new_page(
		int		$page_id, string $tag, string $body, string $body_r, ?string $body_toc,
		string	$title, string $edit_note, string $desc,
		int		$comment_on_id, int $parent_id, int $depth,
		int		$owner_id, int $user_id, bool $minor_edit,
		int		$reviewed, ?int $reviewer_id, string $ip, string $lang
	): void
	{
		$this->db->sql_query(
			'INSERT INTO ' . $this->prefix . 'page (' .
				'version_id, ' .
				'comment_on_id, ' .
				(!$comment_on_id
					? 'description, '
					: '') .
				'parent_id, ' .
				'created, ' .
				'modified, ' .
				(!$comment_on_id
					? 'commented, '
					: '') .
				'depth, ' .
				'owner_id, ' .
				'user_id, ' .
				'title, ' .
				'tag, ' .
				'body, ' .
				'body_r, ' .
				'body_toc, ' .
				'edit_note, ' .
				'minor_edit, ' .
				'page_size, ' .
				($reviewed
					?	'reviewed, ' .
					'reviewed_time, ' .
					'reviewer_id, '
					:	'') .
				'latest, ' .
				'ip, ' .
				'page_lang)' .
			'VALUES (' .
				'1, ' .
				(int) $comment_on_id . ', ' .
				(!$comment_on_id
					? $this->db->q($desc) . ', '
					: '') .
				(int) $parent_id . ', ' .
				$this->db->utc_dt() . ', ' .
				$this->db->utc_dt() . ', ' .
				(!$comment_on_id
					? $this->db->utc_dt() . ', '
					: '') .
				(int) $depth . ', ' .
				(int) $owner_id . ', ' .
				(int) $user_id . ', ' .
				$this->db->q($title) . ', ' .
				$this->db->q($tag) . ', ' .
				$this->db->q($body) . ', ' .
				$this->db->q($body_r) . ', ' .
				$this->db->q($body_toc) . ', ' .
				$this->db->q($edit_note) . ', ' .
				(int) $minor_edit . ', ' .
				(int) strlen($body) . ', ' .
				($reviewed
					?	(int) $reviewed . ', ' .
					$this->db->utc_dt() . ', ' .
					(int) $reviewer_id . ', '
					:	'') .
				self::PAGE_NEW . ', ' .
				$this->db->q($ip) . ', ' .
				$this->db->q($lang) . ') '
		);
	}

	/**
	 * Update an existing page (SQL unchanged)
	 *
	 * @param int					$page_id		The id of the page.
	 * @param array<string, mixed>	$old_page		The row of the page before the change.
	 * @param string				$body			The body of the page.
	 * @param string				$body_r		The body of the page, rendered.
	 * @param string|null			$body_toc	The table of the contents of the page.
	 * @param string				$title		The title of the page.
	 * @param string				$edit_note	The note of the change.
	 * @param string				$desc			The description of the page.
	 * @param int					$comment_on_id	The page that the page comments.
	 * @param int					$owner_id		The id of the owner of the page.
	 * @param int					$user_id		The id of the user that wrote the page.
	 * @param bool					$minor_edit	Whether the change is a minor edit.
	 * @param int					$reviewed		Whether the page has been reviewed.
	 * @param int|null				$reviewer_id	The id of the reviewer of the page.
	 */
	private function update_existing_page(
		int		$page_id, array $old_page,
		string	$body, string $body_r, ?string $body_toc,
		string	$title, string $edit_note, string $desc,
		int		$comment_on_id, int $owner_id, int $user_id,
		bool	$minor_edit, int $reviewed, ?int $reviewer_id
	): void
	{
		$old_description = Ut::nullable_text($old_page['description'] ?? null);
		$description = (Ut::integer($old_page['comment_on_id'] ?? 0) || $old_description) ? $old_description : $desc;

		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'page SET ' .
				'version_id		= ' . (Ut::integer($old_page['version_id'] ?? 0) + 1) . ', ' .
				'comment_on_id	= ' . (int) $comment_on_id . ', ' .
				'modified		= ' . $this->db->utc_dt() . ', ' .
				'owner_id		= ' . (int) $owner_id . ', ' .
				'user_id		= ' . (int) $user_id . ', ' .
				'title			= ' . $this->db->q($title) . ', ' .
				'description	= ' . $this->db->q($description) . ', ' .
				'body			= ' . $this->db->q($body) . ', ' .
				'body_r			= ' . $this->db->q($body_r) . ', ' .
				'body_toc		= ' . $this->db->q($body_toc) . ', ' .
				'edit_note		= ' . $this->db->q($edit_note) . ', ' .
				'minor_edit		= ' . (int) $minor_edit . ', ' .
				'page_size		= ' . (int) strlen($body) . ', ' .
				($reviewed
					?	'reviewed		= ' . (int) $reviewed . ', ' .
					'reviewed_time	= ' . $this->db->utc_dt() . ', ' .
					'reviewer_id	= ' . (int) $reviewer_id . ', '
					:	'') .
				'latest			= ' . self::PAGE_MODIFIED . ' ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
				$this->db->limit()
		);
	}

	// create revision of a given page
	/**
	 * The version of a page that the core saves in the table of the versions.
	 *
	 * @param array<string, mixed>	$page	The row of the page.
	 */
	private function save_revision(array $page): void
	{
		// move revision
		$this->db->sql_query(
			'INSERT INTO ' . $this->prefix . 'revision (' .
				'page_id, ' .
				'version_id, ' .
				'owner_id, ' .
				'user_id, ' .
				'title, ' .
				'tag, ' .
				# "created, " .
				'modified, ' .
				'body, ' .
				'body_r, '.
				'formatting, ' .
				'edit_note, ' .
				'minor_edit, ' .
				'page_size, ' .
				($page['reviewed_time']
					?	'reviewed, ' .
						'reviewed_time, ' .
						'reviewer_id, '
					:	'') .
				'latest, ' .
				'ip, ' .
				'handler, ' .
				'comment_on_id, ' .
				'page_lang, ' .
				'keywords, ' .
				'description)' .
			'VALUES (' .
				Ut::integer($page['page_id']) . ', ' .
				Ut::integer($page['version_id']) . ', ' .
				Ut::integer($page['owner_id']) . ', ' .
				Ut::integer($page['user_id']) . ', ' .
				$this->db->q(Ut::nullable_text($page['title'])) . ', ' .
				$this->db->q(Ut::nullable_text($page['tag'])) . ', ' .
				# $this->db->q($page['created']) . ', ' .
				$this->db->q(Ut::nullable_text($page['modified'])) . ', ' .
				$this->db->q(Ut::nullable_text($page['body'])) . ', ' .
				"''" . ', ' . // specify value for columns that don't have defaults
				$this->db->q(Ut::nullable_text($page['formatting'])) . ', ' .
				$this->db->q(Ut::nullable_text($page['edit_note'])) . ', ' .
				Ut::integer($page['minor_edit']) . ', ' .
				Ut::integer($page['page_size']) . ', ' .
				($page['reviewed_time']
					?	Ut::integer($page['reviewed']) . ', ' .
						$this->db->q(Ut::nullable_text($page['reviewed_time'])) . ', ' .
						Ut::integer($page['reviewer_id']) . ', '
					:	'') .
				'0, ' . // 0 - old page
				$this->db->q(Ut::nullable_text($page['ip'])) . ', ' .
				$this->db->q(Ut::nullable_text($page['handler'])) . ', ' .
				Ut::integer($page['comment_on_id']) . ', ' .
				$this->db->q(Ut::nullable_text($page['page_lang'])) . ', ' .
				$this->db->q(Ut::nullable_text($page['keywords'])) . ', ' .
				$this->db->q(Ut::nullable_text($page['description'])) . ')'
			);

		// Update user statistics for revisions made: the version belongs to
		// the user that has written the page before, not to the user that
		// has changed it now.
		$this->update_revisions_count(Ut::integer($page['page_id']), Ut::integer(($page['user_id'] ?? 0)));
	}

	/**
	 * Write feeds and update sitemap
	 *
	 * @param bool	$mute
	 * @param int	$comment_on_id
	 * @param string	$tag		The name of the page that has been saved. The
	 *							core may save a page that is not the page of
	 *							the request.
	 *
	 * @return void
	 */
	function write_feeds(bool $mute, int $comment_on_id, string $tag = ''): void
	{
		if (!$mute)
		{
			if ($this->db->enable_feeds)
			{
				$xml = new Feed($this);

				// comment it is
				if ($comment_on_id)
				{
					$xml->comments();
				}
				else
				{
					$xml->changes();

					// write news feed
					if ($this->db->news_cluster)
					{
						if (mb_substr($tag, 0, mb_strlen($this->db->news_cluster . '/')) == $this->db->news_cluster . '/')
						{
							$xml->feed();
						}
					}
				}

				$this->update_sitemap();
			}
		}
	}

	function update_sitemap(): void
	{
		$this->sess->xml_sitemap_update = 1;
	}

	function write_sitemap(): void
	{
		if ((@$this->sess->xml_sitemap_update || $this->db->xml_sitemap_update) && $this->db->xml_sitemap)
		{
			if (($days = $this->db->xml_sitemap_time) <= 0)
			{
				// write
				$this->db->set('maint_last_xml_sitemap', time());
			}
			else if (time() > @$this->db->maint_last_xml_sitemap)
			{
				$this->db->set('xml_sitemap_update', 0, false);
				$this->db->set('maint_last_xml_sitemap', time() + $days * DAYSECS);
			}
			else
			{
				$this->db->set('xml_sitemap_update', 1);
				return;
			}

			$xml = new Feed($this);
			$xml->site_map();
			$this->log(7, $this->_t('LogXmlSitemapGenerated', SYSTEM_LANG));
			$this->sess->xml_sitemap_update = 0;
		}
	}

	// COUNTER
	// recount all comments for a given page
	function count_comments(?int $page_id, ?int $user_id = null, bool $deleted = false): int
	{
		$count = $this->db->load_single(
			'SELECT COUNT(page_id) AS n ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE comment_on_id <> 0 ' . // dummy for AND
				($page_id
					? 'AND comment_on_id = ' . (int) $page_id . ' '
					: '') .
				($user_id
					? 'AND owner_id = ' . (int) $user_id . ' '
					: '') .
				($deleted
					? ''
					: 'AND deleted <> 1 ') .
			'LIMIT 1');

		return $count? Ut::integer($count['n']) : 0;
	}

	function count_files(?int $page_id = null, ?int $user_id = null, bool $deleted = false): int
	{
		$count = $this->db->load_single(
			'SELECT COUNT(file_id) AS n ' .
			'FROM ' . $this->prefix . 'file ' .
			'WHERE 1=1 ' . // dummy for AND
				($page_id
					? 'AND page_id = ' . (int) $page_id . ' '
					: '') .
				($user_id
					? 'AND user_id = ' . (int) $user_id . ' '
					: '') .
				($deleted
					? ''
					: 'AND deleted <> 1 ') .
			'LIMIT 1');

		return $count? Ut::integer($count['n']) : 0;
	}

	function count_pages(?int $user_id = null, bool $deleted = false): int
	{
		$count = $this->db->load_single(
			'SELECT COUNT(page_id) AS n ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE comment_on_id = 0 ' .
				($user_id
					? 'AND owner_id = ' . (int) $user_id . ' '
					: '') .
				($deleted
					? ''
					: 'AND deleted <> 1 ') .
			'LIMIT 1');

		return $count? Ut::integer($count['n']) : 0;
	}

	function count_revisions(?int $page_id = null, ?int $user_id = null, bool $minor_edit = true, bool $deleted = false): int
	{
		$count = $this->db->load_single(
			'SELECT COUNT(revision_id) AS n ' .
			'FROM ' . $this->prefix . 'revision ' .
			'WHERE page_id <> 0 ' . // dummy for AND
				($page_id
					? 'AND page_id = ' . (int) $page_id . ' '
					: '') .
				($user_id
					? 'AND user_id = ' . (int) $user_id . ' '
					: '') .
				(!$minor_edit
					? 'AND minor_edit = 0 '
					: '') .
				($deleted
					? ''
					: 'AND deleted <> 1 ') .
			'LIMIT 1');

		return $count? Ut::integer($count['n']) : 0;
	}

	// COUNTER CACHES
	function update_comments_count(int $page_id, int $user_id, bool $last_created = false): void
	{
		if ($last_created)
		{
			// load latest comment
			$comment = $this->db->load_single(
				'SELECT created ' .
				'FROM ' . $this->prefix . 'page ' .
				'WHERE comment_on_id = ' . (int) $page_id . ' ' .
					'AND deleted <> 1 ' .
				'ORDER BY created DESC ' .
				'LIMIT 1');
		}

		// update comments count and date on commented page
		if ($page_id)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'page SET ' .
					'comments	= ' . (int) $this->count_comments($page_id) . ', ' .
					'commented	= ' . ($last_created
						? (isset($comment['created'])
							? $this->db->q(Ut::nullable_text($comment['created']))
							: 'NULL')
						: $this->db->utc_dt() ) . ' ' .
				'WHERE page_id = ' . (int) $page_id . ' ' .
				$this->db->limit());
		}

		// update user comments count
		if ($user_id)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'user SET ' .
					'total_comments = ' . (int) $this->count_comments(null, $user_id) . ' ' .
				'WHERE user_id = ' . (int) $user_id . ' ' .
				$this->db->limit());
		}
	}

	function update_files_count(int $page_id, int $user_id): void
	{
		// per page upload
		if ($page_id)
		{
			// update page uploads count
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'page SET ' .
					'files = ' . (int) $this->count_files($page_id) . ' ' .
				'WHERE page_id = ' . (int) $page_id . ' ' .
				$this->db->limit());
		}

		// update user uploads count
		//
		// The counter belongs to the user that has the files: the core must
		// not write the number of the files of the wiki into the counter of
		// every user of the wiki.
		if ($user_id)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'user SET ' .
					'total_uploads = ' . (int) $this->count_files(null, $user_id) . ' ' .
				'WHERE user_id = ' . (int) $user_id . ' ' .
				$this->db->limit());
		}
	}

	function update_pages_count(int $user_id): void
	{
		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'user SET ' .
				'total_pages = ' . (int) $this->count_pages($user_id) . ' ' .
			'WHERE user_id = ' . (int) $user_id . ' ' .
			$this->db->limit());
	}

	function update_revisions_count(int $page_id, ?int $user_id = null): void
	{
		// The counter of the versions of the page.
		if ($page_id)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'page SET ' .
					'revisions = ' . (int) $this->count_revisions($page_id) . ' ' .
				'WHERE page_id = ' . (int) $page_id . ' ' .
				$this->db->limit());
		}

		// The counter of the versions of the user.
		if ($user_id)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'user SET ' .
					'total_revisions = ' . (int) $this->count_revisions(null, $user_id) . ' ' .
				'WHERE user_id = ' . (int) $user_id . ' ' .
				$this->db->limit());
		}
	}

	/**
	* Update the counters of the users and of the pages that the life of a
	* page has changed.
	*
	* The core owns the counters of the wiki: the handlers and the modules of
	* the administration tell the core what has changed, the core counts
	* again.
	*
	* @param array<string, mixed> $page The row of the page.
	* @param int                  $comment_on_id The page that the page
	*                                              comments (0 if the page
	*                                              is not a comment).
	*
	* @return void
	*/
	private function update_counters_of_page(array $page, int $comment_on_id = 0): void
	{
		$owner_id = Ut::integer(($page['owner_id'] ?? 0));

		if (!$owner_id)
		{
			return;
		}

		if ($comment_on_id)
		{
			// The page is a comment: the counter of the comments of the page
			// that it comments and the counter of the comments of its author
			// must know about it.
			$this->update_comments_count($comment_on_id, $owner_id, true);
		}
		else
		{
			// The page is a page: the counter of the pages of its owner must
			// know about it.
			$this->update_pages_count($owner_id);
		}
	}

	function add_user_page(string $user_name, ?string $user_lang = null, bool $mute = true): void
	{
		$user_lang			??= $this->db->language;

		$tag				= $this->db->users_page . '/' . $user_name;
		// add your user page template here
		$user_page_template	= '**((user:' . $user_name . ' ' . $user_name . '))** (' . $this->format('::+::', 'pre_wacko') . ')';
		$change_summary		= $this->_t('NewUserAccount');

		// add user page
		if (!$this->load_page($tag, 0, null, LOAD_CACHE, LOAD_META))
		{
			// profile title = user_name
			$this->save_page($tag, $user_page_template, $user_name, $change_summary, false, 0, 0, 0, $user_lang, $mute, $user_name, true);
		}
	}

	function set_account_status(int $user_id, int|bool $account_status): void
	{
		// approved
		if ($account_status === false)
		{
			$enabled = 1;
		}
		else
		{
			$enabled = 0;
		}

		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'user SET ' .
				'enabled		= ' . (int) $enabled . ', ' .
				'account_status	= ' . (int) $account_status . ' ' .
			'WHERE user_id = ' . (int) $user_id . ' ' .
			$this->db->limit());
	}

	/**
	 * The account of a user is approved (or not).
	 *
	 * @param array<string, mixed>	$user		The row of the user.
	 * @param int|bool				$account_status	The status of the account.
	 */
	function approve_user(array $user, int|bool $account_status): void
	{
		$this->set_account_status(Ut::integer($user['user_id']), $account_status);

		if ($account_status === false)
		{
			// send email
			if ($this->db->enable_email)
			{
				$this->notify_approved_account($user);
			}
		}
	}

	// NOTIFICATIONS
	// TODO: move notification functions in own notification class

	/**
	 * The wiki sends a mail to a user.
	 *
	 * @param array<string, mixed>|string	$user		The row of the recipient, 'System'
	 * 												for the administrator of the wiki.
	 * @param string						$subject		The subject of the mail.
	 * @param string						$body			The text of the mail.
	 * @param array<string, mixed>	$xtra_headers	The other headers of the mail.
	 */
	// user email wrapper
	function send_user_email(array|string $user, string $subject, string $body, array $xtra_headers = []): void
	{
		$this->send_user_message($user, $subject, $body, $xtra_headers, MailKind::GENERIC);
	}

	/**
	 * Build and dispatch a mail with its producer and dispatch-time metadata.
	 * Existing callers of send_user_email() use the generic kind.
	 *
	 * @param array<string, mixed>|string	$user			The row of the recipient, 'System' for the administrator.
	 * @param string						$subject		The subject of the mail.
	 * @param string						$body			The text of the mail.
	 * @param array<string, mixed>			$xtra_headers	The other headers of the mail.
	 * @param MailKind						$kind			The producer's delivery policy.
	 * @param array<string, mixed>			$metadata		Recipient, object, dedupe, schedule and token context.
	 */
	function send_user_message(array|string $user, string $subject, string $body, array $xtra_headers, MailKind $kind, array $metadata = []): void
	{
		// The wiki does not send a mail when the mail of the wiki is off.
		if (!$this->db->enable_email)
		{
			return;
		}

		if ($user === 'System')
		{
			$user = [
				'user_name'		=> $this->db->admin_name,
				'email'			=> $this->db->admin_email,
				'user_lang'		=> $this->db->language
			];
		}

		// The profile of the recipient: the wiki sends the mail of the
		// account of the system to the address of the administrator.
		$profile	= is_array($user) ? $user : [];

		$save		= $this->set_language(Ut::nullable_text($profile['user_lang'] ?? $this->db->language), true, true);

		$email_to	= Ut::text(($profile['email'] ?? ''));
		$name_to	= Ut::text(($profile['user_name'] ?? ''));
		$prefix		= '[' . ($this->db->email_subject_prefix ?: $this->db->site_name) . '] ';

		$subject	= $prefix . $subject;
		$body		= $this->_t('EmailHello') . $name_to . ",\n\n" .

					Ut::amp_decode($body) . "\n\n" .

					$this->_t('EmailDoNotReply') . "\n\n" .
					$this->db->site_name . "\n" .
					$this->db->base_url;

		$this->set_language($save, true);

		// The wiki sends no mail when the address of the recipient is empty.
		// The subject and the body of the mail always hold a text.
		if (!$email_to)
		{
			return;
		}

		$raw_context = $metadata['context'] ?? [];

		if (!is_array($raw_context))
		{
			throw new InvalidArgumentException('The mail context must be an array.');
		}

		$context = [];

		foreach ($raw_context as $key => $value)
		{
			$context[Ut::text($key)] = $value;
		}

		$message = new MailMessage(
			kind: $kind,
			email_to: $email_to,
			name_to: $name_to,
			subject: $subject,
			body: $body,
			headers: $xtra_headers,
			email_from: isset($metadata['email_from']) ? Ut::text($metadata['email_from']) : null,
			name_from: isset($metadata['name_from']) ? Ut::text($metadata['name_from']) : null,
			recipient_user_id: isset($metadata['recipient_user_id'])
				? Ut::integer($metadata['recipient_user_id'])
				: (isset($profile['user_id']) ? Ut::integer($profile['user_id']) : null),
			page_id: Ut::integer(($metadata['page_id'] ?? 0)),
			object_id: Ut::integer(($metadata['object_id'] ?? 0)),
			revision_id: Ut::integer(($metadata['revision_id'] ?? 0)),
			locale: Ut::text(($profile['user_lang'] ?? $this->db->language)),
			dedupe_key: isset($metadata['dedupe_key']) ? Ut::text($metadata['dedupe_key']) : null,
			digest_key: isset($metadata['digest_key']) ? Ut::text($metadata['digest_key']) : null,
			available_at: isset($metadata['available_at']) ? Ut::integer($metadata['available_at']) : null,
			expires_at: isset($metadata['expires_at']) ? Ut::integer($metadata['expires_at']) : null,
			context: $context,
			event: ($metadata['event'] ?? null) instanceof MailEvent ? $metadata['event'] : null,
		);

		$this->send_mail_message($message);
	}

	/**
	 * Dispatch an immutable message without changing its content. Queue mode
	 * never constructs the synchronous mailer and never falls back to SMTP on
	 * an enqueue failure.
	 */
	function send_mail_message(MailMessage $message): void
	{
		if (!$this->db->enable_email)
		{
			return;
		}

		if ($this->db->get_int('mail_queue_enabled'))
		{
			$this->mail_dispatcher()->enqueue($message);
			return;
		}

		$this->deliver_mail(
			$message->email_to,
			$message->name_to,
			$message->subject,
			$message->body,
			$message->headers
		);
	}

	/**
	 * The queue dispatcher of the request. Tests replace its clock, production
	 * uses the current time and the configured general queue lifetime.
	 */
	protected function mail_dispatcher(): MailDispatcher
	{
		return new MailDispatcher(
			$this->db,
			fn (): int => $this->mail_time(),
			$this->db->get_int('mail_queue_max_age_days', 7),
			$this->db->get_int('mail_queue_digest_interval', 0)
		);
	}

	/**
	 * The clock of the mail subsystem. Tests replace it with a fixed value.
	 */
	function mail_time(): int
	{
		return time();
	}

	/**
	 * Hand the mail of the wiki to the mail server.
	 *
	 * The mail of the wiki is the boundary of the wiki: the tests of the
	 * core must not send a mail to the world outside, the engine of the tests
	 * remembers the mail instead.
	 *
	 * @param string               $email_to     The address of the recipient.
	 * @param string               $name_to      The name of the recipient.
	 * @param string               $subject      The subject of the mail.
	 * @param string               $body         The text of the mail.
	 * @param array<string, string> $xtra_headers The headers of the mail.
	 */
	protected function deliver_mail(string $email_to, string $name_to, string $subject, string $body, array $xtra_headers = []): void
	{
		$email = new Email($this);
		$email->send_mail($email_to, $name_to, $subject, $body, null, $xtra_headers);
	}

	/**
	 * The wiki tells a user that the account of the user is approved.
	 *
	 * @param array<string, mixed>	$user	The row of the user.
	 */
	function notify_approved_account(array $user): void
	{
		$save		= $this->set_language(Ut::nullable_text($user['user_lang']), true, true);

		$subject	=	$this->_t('RegistrationApproved');
		$body		=	Ut::perc_replace($this->_t('UserApprovedInfo'), $this->db->site_name) . "\n\n" .
						$this->_t('EmailRegisteredLogin') . "\n\n";

		$this->send_user_message($user, $subject, $body, [], MailKind::ACCOUNT, [
			'dedupe_key' => 'account:approved:' . Ut::integer($user['user_id']),
			'context' => ['producer' => 'notify_approved_account'],
		]);
		$this->set_language($save, true);
	}

	/**
	 * The wiki tells the administrator that a user has registered.
	 *
	 * @param array<string, mixed>	$user	The row of the user.
	 */
	function notify_new_account(array $user): void
	{
		$lang_admin	= $this->db->language;
		$save		= $this->set_language($lang_admin, true, true);

		$subject	=	$this->_t('NewAccountSubject');
		$body		=	$this->_t('NewAccountSignupInfo') . "\n\n" .
						Ut::text($this->_t('NewAccountUsername')) . ' ' .	Ut::text($user['user_name']) . "\n" .
						Ut::text($this->_t('AccountLanguage')) . ' ' .	Ut::text($user['user_lang']) . "\n" .
						Ut::text($this->_t('NewAccountEmail')) . ' ' .	Ut::text($user['email']) . "\n" .
						#$this->_t('NewAccountIP') . ' ' .		$user['user_ip'] .
						"\n\n";

		if ($this->db->approve_new_user)
		{
			$body .= Ut::perc_replace($this->_t('UserRequiresApproval'), $this->db->site_name);
		}

		$this->send_user_message('System', $subject, $body, [], MailKind::ACCOUNT, [
			'dedupe_key' => 'account:new:' . Ut::integer($user['user_id']),
			'context' => ['producer' => 'notify_new_account'],
		]);
		$this->set_language($save, true);
	}

	/**
	 * The wiki tells a user that the user owns a page now.
	 *
	 * @param array<string, mixed>	$user	The row of the user.
	 */
	function notify_new_owner(array $user): void
	{
		$save		= $this->set_language(Ut::nullable_text($user['user_lang']), true, true);

		$subject	=	$this->_t('NewPageOwnership');
		// STS TODO ou, pure shit message!
		$body		=	Ut::perc_replace($this->_t('YouAreNewOwner'), $this->get_user_name()) . "\n\n" .
						Ut::text($user['owned_page']) . "\n" .
						Ut::text($this->_t('PageOwnershipInfo')) . "\n";

		$this->send_user_message($user, $subject, $body, [], MailKind::ACCOUNT, [
			'dedupe_key' => 'account:owner:' . Ut::integer($user['user_id']) . ':' . hash('sha256', Ut::text($user['owned_page'])),
			'context' => ['producer' => 'notify_new_owner'],
		]);
		$this->set_language($save, true);
	}

	/**
	 * send signup email to user
	 *
	 * @param array<string, mixed>	$user		user data array
	 * @param bool		$verify		set email_confirm token and add link for email verification
	 */
	function notify_user_signup(array $user, bool $verify = true): void
	{
		$save		= $this->set_language(Ut::nullable_text($user['user_lang']), true, true);

		$subject	=	$this->_t('EmailWelcome') . ' ' . $this->db->base_url; // TODO: customize!
		$confirmation_url = $verify ? $this->user_email_confirm(Ut::integer($user['user_id'])) : '';
		$confirmation_hash = '';

		if ($verify)
		{
			$confirmation = $this->db->load_single(
				'SELECT email_confirm FROM ' . $this->prefix . 'user WHERE user_id = ' . Ut::integer($user['user_id']) . ' LIMIT 1'
			);
			$confirmation_hash = Ut::text(($confirmation['email_confirm'] ?? ''));
		}

		$body		=	Ut::perc_replace(
							$this->_t('EmailRegistered'),
							$this->db->site_name, $user['user_name']) .
						($verify
							? Ut::perc_replace($this->_t('EmailVerify'), $confirmation_url)
							: '') . "\n\n" .
						($this->db->approve_new_user
							? $this->_t('UserWaitingApproval')
							: $this->_t('EmailRegisteredLogin') ) . "\n\n" .
						$this->_t('EmailRegisteredIgnore') . "\n\n";

		$this->send_user_message($user, $subject, $body, [], $verify ? MailKind::EMAIL_CONFIRMATION : MailKind::ACCOUNT, [
			'dedupe_key' => $verify
				? 'email_confirmation:' . Ut::integer($user['user_id']) . ':' . $confirmation_hash
				: 'account:signup:' . Ut::integer($user['user_id']),
			'context' => [
				'producer' => 'notify_user_signup',
				'email_confirmation_hash' => $confirmation_hash,
			],
		]);
		$this->set_language($save, true);
	}

	/**
	 * The wiki tells a user that the password of the user is reset.
	 *
	 * @param array<string, mixed>	$user	The row of the user.
	 * @param string					$code	The code of the reset.
	 */
	function notify_password_reset(array $user, string $code): void
	{
		$save		= $this->set_language(Ut::nullable_text($user['user_lang']), true, true);

		$subject	=	$this->_t('EmailForgotSubject') . ' ' . Ut::text($user['user_name']);
		$body		=	Ut::perc_replace($this->_t('EmailForgotMessage'),
							$this->db->site_name,
							$user['user_name'],
							$this->href('', '', ['secret_code' => $code], false, '', true, true)) . "\n\n";

		$token_hash = hash_hmac('sha256', $code, $this->db->system_seed_hash);
		$this->send_user_message($user, $subject, $body, [], MailKind::PASSWORD_RESET, [
			'dedupe_key' => 'password_reset:' . Ut::integer($user['user_id']) . ':' . $token_hash,
			'context' => [
				'producer' => 'notify_password_reset',
				'password_reset_hash' => $token_hash,
			],
		]);
		$this->set_language($save, true);
	}

	/**
	 * The wiki sends a private message to a user.
	 *
	 * @param array<string, mixed>	$user		The row of the recipient.
	 * @param string					$subject		The subject of the message.
	 * @param string					$body			The text of the message.
	 * @param array<string, mixed>	$header		The headers of the mail.
	 * @param string					$msg_id		The id of the message.
	 */
	function notify_pm(array $user, string $subject, string $body, array $header, int|string $msg_id): void
	{
		$save		= $this->set_language(Ut::nullable_text($user['user_lang']), true, true);

		$body		=	Ut::perc_replace($this->_t('PMBody'),
							$this->get_user_name()) . "\n\n" .

						'----------------------------------------------------------------------' . "\n" .
						$body . "\n" .
						'----------------------------------------------------------------------' . "\n\n" .

						$this->_t('PMReply') . "\n\n" .
						Ut::amp_decode($this->href('', '',
							['profile'	=> $this->get_user_name(),
							'ref'		=> Ut::http64_encode(gzdeflate($msg_id . '@@' . $subject, 9)),
							'#'			=> 'contacts'],
							false, '', false, true, true)) . "\n\n";

		$this->send_user_message($user, $subject, $body, $header, MailKind::PRIVATE_MESSAGE, [
			'dedupe_key' => 'private_message:' . $msg_id,
			'context' => ['producer' => 'notify_pm', 'message_id' => $msg_id],
		]);
		$this->set_language($save, true);
	}

	/**
	 * The wiki sends a copy of a private message to a user.
	 *
	 * @param array<string, mixed>	$to		The row of the recipient.
	 * @param string					$subject		The subject of the message.
	 * @param string					$body			The text of the message.
	 * @param array<string, mixed>	$header		The headers of the mail.
	 * @param string					$msg_id		The id of the message.
	 */
	function notify_pm_cc(array $to, string $subject, string $body, array $header, int|string $msg_id): void
	{
		$user		= $this->get_user() ?? [];
		$save		= $this->set_language(Ut::nullable_text($user['user_lang'] ?? null), true, true);

		$body		=	Ut::perc_replace($this->_t('PMBodyCopy'),
							$to['user_name']) . "\n\n" .

						'----------------------------------------------------------------------' . "\n" .
						$body . "\n" .
						'----------------------------------------------------------------------' . "\n\n" .

						$this->_t('PMReply') . "\n\n" .
						Ut::amp_decode($this->href('', '',
							['profile'	=> $to['user_name'],
							'ref'		=> Ut::http64_encode(gzdeflate($msg_id . '@@' . $subject, 9)),
							'#'			=> 'contacts'],
							false, '', false, true, true)) . "\n\n";

		$this->send_user_message($user, $subject, $body, $header, MailKind::PRIVATE_MESSAGE, [
			'dedupe_key' => 'private_message_cc:' . $msg_id,
			'context' => ['producer' => 'notify_pm_cc', 'message_id' => $msg_id],
		]);
		$this->set_language($save, true);
	}

	function notify_new_page(int $page_id, string $tag, string $title, int $user_id, string $user_name): void
	{
		$subject[]	= 'NewPageCreatedSubj';
		$subject[]	= $title;

		$body[]		= 'NewPageCreatedBody';
		$body[]		= $user_name;
		$body[]		= $title;
		$body[]		= $this->href('', $tag, null, false, '', true, true);

		$this->notify_moderator($page_id, $user_id, $subject, $body, [
			'object_id' => $page_id,
			'dedupe_key' => 'moderator:new-page:' . $page_id,
			'context' => ['producer' => 'notify_new_page', 'object_type' => 'page'],
		]);
	}

	function notify_upload(int $page_id, int $file_id, string $tag, string $file_name, int $user_id, string $user_name, bool $replace): void
	{
		if (!$this->db->notify_upload)
		{
			return;
		}

		$subject[]	= 'FileUploadedSubj';
		$subject[]	= $file_name;

		$body[]		= $replace? 'FileReplacedBody' : 'FileUploadedBody';
		$body[]		= $user_name;
		// The name of the file belongs to the notification: the operator of the
		// ternary must not swallow it.
		$body[]		= $file_name . "\n" . ($page_id ? $tag : $this->_t('UploadGlobal'));
		$body[]		= $this->href('filemeta', '', ['m' => 'show', 'file_id' => (int) $file_id], false, '', true, true);

		$this->notify_moderator($page_id, $user_id, $subject, $body, [
			'object_id' => $file_id,
			'dedupe_key' => 'moderator:upload:' . $file_id,
			'context' => ['producer' => 'notify_upload', 'object_type' => 'file'],
		]);
	}

	/**
	 * The wiki tells the moderators of the wiki that a page or a file has changed.
	 *
	 * @param int			$page_id	The id of the page.
	 * @param int			$user_id	The id of the user that has changed the page.
	 * @param list<string>	$subject	The subject of the notification: the name of
	 * 													message and the name of the page.
	 * @param list<string>	$body		The text of the notification.
	 * @param array<string, mixed>	$mail_metadata	The object and dedupe context of the notification.
	 */
	function notify_moderator(int $page_id, int $user_id, array $subject, array $body, array $mail_metadata = []): void
	{
		$mail_metadata += [
			'page_id' => $page_id,
			'object_id' => $page_id,
			'dedupe_key' => 'moderator:' . hash('sha256', $page_id . "\0" . implode("\0", $subject) . "\0" . implode("\0", $body)),
			'context' => ['producer' => 'notify_moderator', 'object_type' => 'page'],
		];
		$digest_interval = $this->db->get_int('mail_queue_digest_interval', 0);

		if ($digest_interval > 0)
		{
			$mail_metadata['digest_key'] = 'moderator:' . intdiv($this->mail_time(), $digest_interval);
		}

		// subscribe & notify moderators
		if (isset($this->db->groups['Moderator']))
		{
			$members = $this->db->load_all(
				'SELECT m.user_id, u.user_name, u.email, s.user_lang, u.email_confirm, u.enabled, s.send_watchmail ' .
				'FROM ' . $this->prefix . 'usergroup g ' .
					'INNER JOIN ' . $this->prefix . 'usergroup_member m ON (g.group_id = m.group_id) ' .
					'INNER JOIN ' . $this->prefix . 'user u ON (m.user_id = u.user_id) ' .
					'LEFT JOIN ' . $this->prefix . 'user_setting s ON (u.user_id = s.user_id) ' .
				"WHERE g.group_name = 'Moderator'");

			foreach ($members as $user)
			{
				if ($user_id != $user['user_id'])
				{
					if ($this->db->enable_email && $this->db->enable_email_notification && $user['enabled'] && !$user['email_confirm'] && $user['send_watchmail'])
					{
						$save		= $this->set_language(Ut::nullable_text($user['user_lang']), true, true);

						$_subject	=	$this->_t($subject[0]) . " '$subject[1]'";

						$_body		=	Ut::perc_replace($this->_t($body[0]), ($body[1] == GUEST ? $this->_t('Guest') : $body[1])) . "\n\n" .
										"'" . $body[2] . "'" . "\n" .
										$body[3] . "\n\n";

						$mail_metadata['event'] = new MailEvent(
							template: $body[0],
							actor: $body[1] == GUEST ? $this->_t('Guest') : $body[1],
							title: $body[2],
							link: $body[3],
							details: '',
							occurred_at: $this->mail_time(),
							page_id: Ut::integer($mail_metadata['page_id']),
							object_id: Ut::integer($mail_metadata['object_id']),
							revision_id: Ut::integer(($mail_metadata['revision_id'] ?? 0)),
							arguments: in_array($body[0], ['NewPageCreatedBody', 'FileUploadedBody', 'FileReplacedBody'], true)
								? [$body[1]]
								: [],
						);
						$this->send_user_message($user, $_subject, $_body, [], MailKind::MODERATOR, $mail_metadata);

						$this->set_language($save, true);

						if ($page_id)
						{
							$this->set_watch(Ut::integer($user['user_id']), $page_id);
						}
					}
				}
			}
		}
	}

	/*
	 * notify watchers on new comment creation or existing page change
	 */
	function notify_watcher(int $page_id, int $comment_on_id, string $tag, string $title, ?string $page_body, int $user_id, string $user_name, bool $minor_edit): void
	{
		if (!$title)
		{
			$title = $tag;
		}

		if ($comment_on_id)
		{
			$object_id				= $comment_on_id;
			$page_title				= $this->get_page_title('', $comment_on_id);
		}
		else
		{
			$object_id				= $page_id;
			// revisions diff
			$page = $this->db->load_single(
				'SELECT revision_id ' .
				'FROM ' . $this->prefix . 'revision ' .
				'WHERE page_id = ' . (int) $page_id . ' ' .
				'ORDER BY modified DESC ' .
				'LIMIT 1');

			// a -> b (old -> new)
			$_GET['a']				= Ut::integer(($page['revision_id'] ?? 0));
			$_GET['b']				= -1;
			$_GET['diffmode']		= $this->db->notify_diff_mode;
			$_GET['notification']	= 1;

			// The diff of the notification belongs to the page that has
			// changed. The core may save a page that is not the page of the
			// request, so the context of the request is replaced while the
			// diff is built and restored afterwards.
			$current_page		= $this->page;
			$current_tag		= $this->tag;
			$current_hide		= $this->hide_revisions;
			$changed_page		= $this->load_page('', $page_id, null, LOAD_NOCACHE, LOAD_ALL, true);

			if ($changed_page)
			{
				$this->page = $changed_page;
				$this->tag = Ut::text($changed_page['tag']);
				$this->hide_revisions = false;
			}

			try {
				$diff = $this->method('diff');
				$diff = $this->format($diff, 'html2mail');
			}
			finally {
				$this->page = $current_page;
				$this->tag = $current_tag;
				$this->hide_revisions = $current_hide;
			}
		}

		$event_page = $this->db->load_single(
			'SELECT version_id FROM ' . $this->prefix . 'page WHERE page_id = ' . (int) $page_id . ' LIMIT 1'
		);
		$revision_id = Ut::integer(($event_page['version_id'] ?? 0));
		$mail_metadata = [
			'page_id' => $object_id,
			'object_id' => $page_id,
			'revision_id' => $revision_id,
			'dedupe_key' => 'watch:' . $object_id . ':' . $page_id . ':' . $revision_id,
			'context' => [
				'producer' => 'notify_watcher',
				'object_type' => 'page',
				'event' => $comment_on_id ? 'comment' : 'page',
			],
		];
		$digest_interval = $this->db->get_int('mail_queue_digest_interval', 0);

		if ($digest_interval > 0)
		{
			$mail_metadata['digest_key'] = 'watch:' . intdiv($this->mail_time(), $digest_interval);
		}

		// get watchers
		$watchers	= $this->db->load_all(
			'SELECT DISTINCT
				w.user_id, w.comment_id, w.pending,
				u.email, u.user_name, u.email_confirm, u.enabled,
				s.user_lang, s.send_watchmail, s.notify_minor_edit, s.notify_page, s.notify_comment ' .
			'FROM ' . $this->prefix . 'watch w ' .
				'LEFT JOIN ' . $this->prefix . 'user u ON (w.user_id = u.user_id) ' .
				'LEFT JOIN ' . $this->prefix . 'user_setting s ON (w.user_id = s.user_id) ' .
			'WHERE w.page_id = ' . (int) $object_id . ' ' .
				'AND w.user_id <> ' . (int) $user_id);

		foreach ($watchers as $user)
		{
			if ($comment_on_id)
			{
				// assert that user has no comments pending...
				if ($user['notify_comment'] > 1)
				{
					// ...and add one if so
					if (!$user['comment_id'])
					{
						$this->db->sql_query(
							'UPDATE ' . $this->prefix . 'watch SET ' .
								'comment_id	= ' . (int) $page_id . ' ' .
							'WHERE page_id = ' . (int) $comment_on_id . ' ' .
								'AND user_id = ' . Ut::integer($user['user_id']));
					}
					else
					{
						continue;	// skip watcher
					}
				}
				else if (!$user['notify_comment'])
				{
					continue;	// skip watcher
				}
			}
			else
			{
				if (($minor_edit && !$user['notify_minor_edit']) || !$user['notify_page'])
				{
					continue;	// skip watcher
				}

				// assert that user has no comments pending...
				if ($user['notify_page'] > 1)
				{
					// ...and add one if so
					if (!$user['pending'])
					{
						// The pending notification belongs to the watch of the page
						// that has changed: the watcher is not notified about the
						// next change until they visit the page.
						$this->set_watch_pending(Ut::integer($user['user_id']), $object_id);
					}
					else
					{
						continue;	// skip watcher
					}
				}
			}

			// removes user from subscription if access writes were revoked
			if (!$this->has_access('read', $object_id, Ut::nullable_text($user['user_name'])))
			{
				$this->clear_watch(Ut::integer($user['user_id']), $object_id);
				continue;
			}

			if ($this->db->enable_email
				&& $this->db->enable_email_notification
				&& $user['enabled']
				&& !$user['email_confirm']
				&& $user['send_watchmail'])
			{
				$lang = $user['user_lang'];
				$save = $this->set_language(Ut::nullable_text($lang), true, true);

				$body = ($user_name == GUEST ? $this->_t('Guest') : $user_name);

				if ($comment_on_id)
				{
					$subject = $this->_t('CommentForWatchedPage') . "'" . $page_title . "'";

					$body .=
							$this->_t('SomeoneCommented') . "\n" .
							$this->href('', $this->get_page_tag($comment_on_id), [], false, '', true, true, true) . "\n\n" .
							$title . "\n" .
							"----------------------------------------------------------------------\n\n" .
							$page_body . "\n\n" .
							"----------------------------------------------------------------------\n\n";

					if ($user['notify_comment'] == 2)
					{
						$this->set_language(Ut::nullable_text($lang), true, true);
						$body .= $this->_t('FurtherPending') . "\n\n";
					}
				}
				else
				{
					$subject		= $this->_t('WatchedPageChanged') . "'" . $title . "'";

					$patterns		= ['/%%SimpleDiffAdditions%%/u',		'/%%SimpleDiffDeletions%%/u'];
					$replacements	= [$this->_t('SimpleDiffAdditions'),	$this->_t('SimpleDiffDeletions')];
					$diff			= preg_replace($patterns, $replacements, $diff) ?? $diff;

					$body .=
							$this->_t('SomeoneChangedThisPage') . "\n" .
							$this->href('diff', $tag, ['a' => Ut::integer(($page['revision_id'] ?? 0)), 'b' => '', 'diffmode' => $this->db->default_diff_mode], false, '', true, true) . "\n\n" .
							$title . "\n" .
							"======================================================================\n\n" .
							$diff . "\n\n" .
							"======================================================================\n\n";

					if ($user['notify_page'] == 2)
					{
						$this->set_language(Ut::nullable_text($lang), true, true);
						$body .= $this->_t('FurtherPending') . "\n\n";
					}
				}

				$mail_metadata['event'] = new MailEvent(
					template: $comment_on_id ? 'SomeoneCommented' : 'SomeoneChangedThisPage',
					actor: $user_name == GUEST ? $this->_t('Guest') : $user_name,
					title: $comment_on_id ? $page_title : $title,
					link: $comment_on_id
						? $this->href('', $this->get_page_tag($comment_on_id), [], false, '', true, true, true)
						: $this->href('diff', $tag, ['a' => Ut::integer(($page['revision_id'] ?? 0)), 'b' => '', 'diffmode' => $this->db->default_diff_mode], false, '', true, true),
					details: $comment_on_id ? (string) $page_body : $diff,
					occurred_at: $this->mail_time(),
					page_id: $object_id,
					object_id: $page_id,
					revision_id: $revision_id,
				);
				$this->send_user_message($user, $subject, $body, [], MailKind::WATCH, $mail_metadata);
				$this->set_language($save, true);
			}
		}
	}

	/**
	 * The wiki sends the confirmation of an address of a user again.
	 *
	 * @param array<string, mixed>	$user	The row of the user.
	 */
	// re-send email confirmation code
	function notify_email_confirm(array $user): void
	{
		if ($this->db->enable_email)
		{
			if ($user['email'])
			{
				$save		=	$this->set_language(Ut::nullable_text($user['user_lang']), true);
				$subject	=	$this->_t('EmailConfirm');
				$confirmation_url = $this->user_email_confirm(Ut::integer($user['user_id']));
				$confirmation = $this->db->load_single(
					'SELECT email_confirm FROM ' . $this->prefix . 'user WHERE user_id = ' . Ut::integer($user['user_id']) . ' LIMIT 1'
				);
				$confirmation_hash = Ut::text(($confirmation['email_confirm'] ?? ''));
				$body		=	Ut::perc_replace($this->_t('EmailReverify'),
									$this->db->site_name,
									$user['user_name'],
									$confirmation_url) . "\n\n";

				$this->send_user_message($user, $subject, $body, [], MailKind::EMAIL_CONFIRMATION, [
					'dedupe_key' => 'email_confirmation:' . Ut::integer($user['user_id']) . ':' . $confirmation_hash,
					'context' => [
						'producer' => 'notify_email_confirm',
						'email_confirmation_hash' => $confirmation_hash,
					],
				]);
				$this->set_language($save, true);

				$message	= $this->_t($this->db->mail_queue_enabled ? 'EmailConfirmQueued' : 'EmailConfirmResent');
			}
			else
			{
				$message	= $this->_t('EmailConfirmNotSent');
			}

			$this->set_message($message, 'success');
		}
	}

	// generate url for email confirmation, used for registration and email change
	function user_email_confirm(int $user_id): string
	{
		$token = Ut::random_token(21);

		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'user SET ' .
				'email_confirm = ' . $this->db->q(hash_hmac('sha256', $token, $this->db->system_seed_hash)) . ' ' .
			'WHERE user_id = ' . (int) $user_id . ' ' .
			$this->db->limit());

		return $this->href('', $this->db->account_page, ['confirm' => $token], false, '', true, true);
	}

	function user_email_confirm_check(#[\SensitiveParameter] string $token): void
	{
		$hash = $this->db->q(hash_hmac('sha256', $token, $this->db->system_seed_hash));

		if ($user = $this->db->load_single(
			'SELECT user_name, email ' .
			'FROM ' . $this->prefix . 'user ' .
			'WHERE email_confirm = ' . $hash . ' ' .
			'LIMIT 1'))
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'user SET ' .
					"email_confirm = '' " .
				'WHERE email_confirm = ' . $hash . ' ' .
				$this->db->limit());

			if ($this->get_user_name() == $user['user_name'])
			{
				$this->set_user_setting('email_confirm', '');
			}

			$this->log(4, Ut::perc_replace($this->_t('LogUserEmailActivated', SYSTEM_LANG), $user['email'], $user['user_name']));
			$this->set_message($this->_t('EmailConfirmed'), 'success');
		}
		else
		{
			$this->set_message(Ut::perc_replace($this->_t('EmailNotConfirmed'),
				$this->compose_link_to_page($this->db->account_page, '', $this->_t('AccountText'))), 'error');
		}
	}

	// HTTP/REQUEST/LINK RELATED

	/**
	* set content for a popup message to be shown on opening the next Wacko page
	* (actually just stores the session-value 'message')
	*
	* @param string $message
	* @param string $type
	*/
	function set_message(string $message, string $type = 'note'): void
	{
		if ($message)
		{
			$this->sess->sticky_messages[] = [(string) $message, $type];
		}
	}

	// output all messages stored in session array
	// NB actual output is in theme/default due to templatest
	/**
	 * The messages of the wiki that the visitor has not seen yet.
	 *
	 * @param bool	$show	Whether the messages are shown.
	 *
	 * @return ($show is true ? null : list<array{string, string}>)	The messages, null when they are shown.
	 */
	function output_messages(bool $show = true): ?array
	{
		if (isset($this->sess->sticky_messages))
		{
			$messages = $this->sess->sticky_messages;
			unset($this->sess->sticky_messages);
		}
		else
		{
			$messages = [];
		}

		// get system message
		if ($message = $this->get_system_message())
		{
			array_unshift($messages, $message);
		}

		if ($show)
		{
			// TODO: maybe filter?
			// TODO: think about quoting....
			foreach ($messages as $message)
			{
				$this->show_message($message[0], $message[1]);
			}
		}
		else
		{
			// do not cache pages with notices!
			if ($messages)
			{
				$this->http->no_cache(false);
			}

			return $messages;
		}

		// The messages are shown: the core does not answer with them.
		return null;
	}

	function show_message(string $message, string $type = 'note', bool $show = true): ?string
	{
		if ($message)
		{
			$info_box = '<div class="msg ' . $type . '">' . $message . '</div>' . "\n";

			if ($show)
			{
				echo $info_box;
			}
			else
			{
				return $info_box;
			}
		}

		// The message is shown: the core does not answer with it.
		return null;
	}

	/**
	 * The message of the system of the wiki.
	 *
	 * @return array{string, string}|null	The message and its type.
	 */
	function get_system_message(): ?array
	{
		if (    $this->db->enable_system_message
			&& ($this->db->system_message)
			&& !$this->db->ap_mode
			&& $this->method == 'show')
		{
			$audience = match ((int) $this->db->system_message_audience) {
				1 => true,						// all
				2 => !$this->get_user_id(),		// guest
				3 => $this->get_user_id(),		// registered
				// The audience of the message is not known: the message is
				// shown to everybody, the request of the wiki must not end
				// with the error of the language of the wiki.
				default => true,
			};

			if ($audience)
			{
				return [
					$this->db->system_message,
					'sys-message ' . $this->db->system_message_type
				];
			}
		}

		// The wiki shows no message of the system.
		return null;
	}

	function msg_is_comment_on(string $tag, string $title, string $user_name, string $modified): string
	{
		return
			$this->_t('ThisIsCommentOn') . ' ' .
			$this->compose_link_to_page($tag, '', $title, $tag) . ', ' .
			$this->_t('PostedBy') . ' ' .
			$this->user_link($user_name) . ' ' .
			$this->_t('At') . ' ' . $this->sql_time_format($modified);
	}

	/**
	 * normalizes absolute or relative link
	 *
	 * a) absolute: strips leading slash from link
	 *
	 * 		/cluster/base	->	cluster/base
	 *
	 * b) relative: unwraps link based on $this->context
	 *
	 *		$this->context	=	'cluster/base'
	 *			'page'		->	'cluster/page'
	 *			'../page'	->	'page'
	 *			'!/page'	->	'cluster/base/page'
	 *
	 * @param string $tag
	 *
	 * @return string tag with full path and without leading slash
	 */
	function unwrap_link(string $tag): string
	{
		if ($tag == '/')											// '/'
		{
			return '';
		}

		if ($tag == '!')											// '!'
		{
			// The core is asked for a link outside of a page request as well:
			// there is no context of the page then.
			return $this->context[$this->current_context] ?? '';
		}

		$new_tag = $tag;

		// get root tag
		if (isset($this->context[$this->current_context]) && mb_strstr($this->context[$this->current_context], '/'))
		{
			$root		= preg_replace('/^(.*)\\/([^\\/]+)$/u', '$1', $this->context[$this->current_context]) ?? '';
		}
		else
		{
			$root		= '';
		}

		if (preg_match('/^\.\/(.*)$/u', $tag, $matches))			// './tag'
		{
			$root		= '';
			$new_tag	= $matches[1];
		}
		else if (preg_match('/^\/(.*)$/u', $tag, $matches))			// '/tag'
		{
			$root		= '';
			$new_tag	= $matches[1];
		}
		else if (preg_match('/^\!\/(.*)$/u', $tag, $matches))		// '!/tag'
		{
			$root		= $this->context[$this->current_context] ?? '';
			$new_tag	= $matches[1];
		}
		else if (preg_match('/^\.\.\/(.*)$/u', $tag, $matches))		// '../tag'
		{
			$new_tag	= $matches[1];

			if (mb_strstr($root, '/'))
			{
				$root	= preg_replace('/^(.*)\\/([^\\/]+)$/u', '$1', $root) ?? '';
			}
			else
			{
				$root	= '';
			}
		}

		// ensure there is no empty $new_tag
		if ($root != '' && $new_tag)
		{
			$new_tag	= '/' . $new_tag;
		}

		// tag equivalent to 'tag' in page table
		$tag	= $root . $new_tag;
		$tag	= str_replace('//', '/', $tag);

		return $tag;
	}

	/**
	* Returns the full URL for a page/method, including any additional URL-parameters and anchor
	*
	* @param string		$method		Optional Wacko method (default 'show' method added in run() function)
	* @param string|null		$tag		Optional tag. Returns current-page tag if empty
	* @param array<int|string, mixed>|string|null	$params	Optional URL parameters in HTTP name=value[&name=value][...] format
	* 								(or as list ['a=1', 'b=2'] or ['a' => 1, 'b' => 2])
	* @param bool		$addpage	Optional
	* @param string		$anchor		Optional HTTP anchor-fragment
	* @param bool		$alter		Optional uses underscore_url (turn off for e.g. addpage or hashid routing)
	* @param bool		$encode		Optional - percent-encode the non-ASCII bytes (rfc3986)
	* @param bool		$absolute	Optional - uses absolute URL
	*
	* @return string			HREF string adjusted for Apache rewrite_method setting (i.e. Wacko 'rewrite_method' config-parameter)
	*/
	function href(string $method = '', ?string $tag = '', array|string|null $params = [], bool $addpage = false, string $anchor = '', bool $alter = true, bool $encode = true, bool $absolute = false): string
	{
		if (!is_array($params))
		{
			$params = $params? [$params] : [];
		}

		if ($this->db->ap_mode)
		{
			if (!$tag)
			{
				$tag = 'admin.php';

				// sets current AP module
				if ($this->module !== '' && !isset($params['mode']))
				{
					$params['mode'] = $this->module;
				}
			}
		}

		if ($addpage)
		{
			$params['add']	= 1;
			$alter			= false;
		}

		$href = ($absolute || $this->canonical) ? $this->db->base_url : $this->db->base_path;

		if ($this->db->rewrite_mode)
		{
			$href .= $this->mini_href($method, $tag, $alter, $encode);
		}
		else
		{
			$params['page']	= $this->mini_href($method, $tag, $alter, $encode);

			// reverse order to have 'page' always as first parameter
			$params			= array_reverse($params);
		}

		if ($params)
		{
			if (isset($params['#']))
			{
				$anchor = $params['#'];
				unset($params['#']);
			}

			foreach ($params as $i => &$param)
			{
				if (is_string($i))
				{
					// skip rfc3986 encode for 'page' -> allows IRI format for tag (rewrite_mode off)
					if ($i == 'page')
					{
						$param = $i . '=' . Ut::text($param);
					}
					else
					{
						$param = Ut::qencode($i, $param);
					}
				}
				else if (($j = strpos(Ut::text($param), '#')) !== false)
				{
					// for some it is easier to bring in anchor in params
					$anchor	= substr(Ut::text($param), $j + 1);
					$param	= substr(Ut::text($param), 0, $j);
				}
			}

			$query = [];

			unset($param);

			foreach ($params as $param)
			{
				$query[] = Ut::text($param);
			}

			$href .= '?' . implode('&amp;', $query);
		}

		if ($anchor)
		{
			$href .= '#' . Ut::text($anchor);
		}

		return $href;
	}

	/**
	* Returns value for page 'wacko' parameter, in tag[/method][#anchor] format
	*
	* @param string		$method		Optional Wacko method (default 'show' method added in run() function)
	* @param string|null		$tag		Optional tag - returns current-page tag if empty
	* @param bool		$alter		Optional
	* @param bool		$encode		Optional - percent-encode the non-ASCII bytes (rfc3986)
	*
	* @return string tag[/method]
	*/
	function mini_href(string $method = '', ?string $tag = '', bool $alter = true, bool $encode = true): string
	{
		if (!($tag = trim($tag ?? '')))
		{
			// The core may work outside of a page request: there is no page
			// of the request then.
			$tag = (string) $this->tag;
		}

		// urls_underscores
		if ($alter && !$this->db->ap_mode)
		{
			$tag = $this->underscore_url($tag);
		}

		$tag = mb_trim($tag, '/.');

		// percent-encode the non-ASCII bytes (rfc3986)
		if ($encode)
		{
			$tag = str_replace(['%2F', '%3F', '%3D'], ['/', '?', '='], rawurlencode($tag));
		}

		if ($method && $method !== 'show')
		{
			$method = '_' . $method;   // e.g. _edit
		}

		return $tag . ($method ? '/' . $method : '');
	}

	/**
	* Convert WikiWord to Wiki_Word in URLs if config value urls_underscores is 1
	*
	* @param string|null $tag page tag
	*
	* @return string
	*/
	function underscore_url(?string $tag): string
	{
		// The core may work outside of a page request: there is no name of
		// the page then.
		$tag = (string) $tag;

		// - is now allowed in tag, but we do not want Wiki-_Word:
		// uses PATTERN['ALPHANUM'] without -
		if ($this->db->urls_underscores)
		{
			$patterns =[
				['([\p{L}\p{M}\p{Nd}\_\/])(' .             self::PATTERN['UPPERNUM'] . ')',									'\\1¶\\2'],
				['(' . self::PATTERN['UPPERNUM'] . ')(' .  self::PATTERN['UPPERNUM'] . ')',									'\\1¶\\2'],
				['(' . self::PATTERN['UPPER'] . ')¶(?=' .  self::PATTERN['UPPER'] . '¶' . self::PATTERN['UPPERNUM'] . ')',	'\\1'],
				['(' . self::PATTERN['UPPER'] . ')¶(?=' .  self::PATTERN['UPPER'] . '¶\/)',									'\\1'],
				['(' . self::PATTERN['UPPERNUM'] . ')¶(' . self::PATTERN['UPPERNUM'] . ')($|\b)',							'\\1\\2'],
				['\/¶(' . self::PATTERN['UPPERNUM'] . ')',																	'/\\1'],
				['¶',																										'_'],
			];

			foreach ($patterns as $pattern)
			{
				$tag = preg_replace('/' . $pattern[0] . '/u', $pattern[1], $tag) ?? $tag;
			}
		}

		return $tag;
	}

	/**
	* Add spaces and wraps page href into <a> </a>
	*
	* @param string|null		$tag		Page tag. Nothing names the root page of the wiki.
	* @param string		$method		Wacko method. Optional, default 'show' method added in run() function.
	* @param string		$text 		Href text. Optional, default is $tag value
	* @param bool		$track		Track this link. Optional, default is TRUE
	* @param string		$title		link title. Optional, default is ''
	* @param array<string, mixed>|string	$params	additional parameters. Optional, default is ''
	*
	* @return string
	*/
	function compose_link_to_page(?string $tag = '', string $method = '', string $text = '', string $title = '', bool $track = false, array|string $params = ''): string
	{
		// The page that is gone has no name: the link of the page is then
		// the link of the root page of the wiki.
		$tag = (string) $tag;

		if (!$text)
		{
			$text = $this->add_spaces($tag);
		}

		if ($title)
		{
			$title = Ut::html($title, false);
		}

		if ($track && $this->link_tracking())
		{
			$this->track_link($tag, LINK_PAGE);
		}

		return '<a href="' . $this->href($method, $tag, $params) . '"' . ($title ? ' title="' . $title . '"' : '') . '>' . $text . '</a>';
	}

	/**
	 * Check if the image can be scaled up
	 *
	 * @return array{int, int}	The width and the height of the picture.
	 */
	function check_max_img_size(int $max_width, int $max_height, int $width, int $height, bool $resize_up = false): array
	{
		if (!$resize_up)
		{
			$max_height	= ($max_height	> $height)	? $height	: $max_height;
			$max_width	= ($max_width	> $width)	? $width	: $max_width;
		}

		return [$max_width, $max_height];
	}

	/**
	 * Calculates a new width and height for the image based on $max_width and the provided dimensions
	 *
	 * @return array{int, int}	The width and the height of the picture.
	 */
	function calc_img_width(int $max_width, int $width, int $height): array
	{
		$new_width_percentage	= (100 * $max_width) / $width;
		$new_height				= ($height * $new_width_percentage) / 100;

		return [
			$max_width,
			intval($new_height)
		];
	}

	/**
	 * Calculates a new width and height for the image based on $max_height and the provided dimensions
	 *
	 * @return array{int, int}	The width and the height of the picture.
	 */
	function calc_img_height(int $max_height, int $width, int $height): array
	{
		$new_height_percentage	= (100 * $max_height) / $height;
		$new_width				= ($width * $new_height_percentage) / 100;

		return [
			intval(ceil($new_width)),
			$max_height
		];
	}

	/**
	 * Calculates the new image dimensions
	 *
	 * @return array{int, int}	The width and the height of the picture.
	 */
	function calc_img_size(int $max_width, int $max_height, int $width, int $height): array
	{
		$new_size = [
			$width,
			$height
		];

		if ($max_width > 0)
		{
			$new_size = $this->calc_img_width($max_width, $width, $height);

			if ($max_height > 0 && $new_size[1] > $max_height)
			{
				$new_size = $this->calc_img_height($max_height, $new_size[0], $new_size[1]);
			}
		}

		if ($max_height > 0)
		{
			$new_size = $this->calc_img_height($max_height, $width, $height);

			if ($max_width > 0 && $new_size[0] > $max_width)
			{
				$new_size = $this->calc_img_width($max_width, $new_size[0], $new_size[1]);
			}
		}

		return $new_size;
	}

	/**
	 * The width and the height that a picture is shown with.
	 *
	 * @param int|null	$max_width	The width that the picture is shown with.
	 * @param int|null	$max_height	The height that the picture is shown with.
	 * @param int		$width		The width of the picture.
	 * @param int		$height		The height of the picture.
	 *
	 * @return array{int, int}	The width and the height of the picture.
	 */
	// get the width and height to display image at
	function get_img_width_height(?int $max_width, ?int $max_height, int $width, int $height): array
	{
		if ($max_height && !$max_width && $height)
		{
			// calculate relative width, e.g. ?0x400
			$width	= intval(round(($max_height * $width) / $height));
			$height	= $max_height;
		}
		else if ($max_width && !$max_height && $height)
		{
			// calculate relative height, e.g. ?600
			$height	= intval(round(($max_width * $height) / $width));
			$width	= $max_width;
		}

		return [$width, $height];
	}

	/**
	 * The parameters of a picture that stand in the text of a link.
	 *
	 * @param string	$text	The text of the link.
	 *
	 * @return array{string, string, string}	The text without the parameters, the
	 * 										style of the picture and the class of the picture.
	 */
	// parse off <img> resizing tags from text: height= / width= / align=, e.g. ((https://example.com/image.png width=500))
	function parse_img_param(string $text): array
	{
		$media_class = '';
		$scale		= '';
		$align		= '';
		$height		= '';
		$width		= '';
		$trim		= 0;

		$text = preg_replace_callback(
			'/\s*\b([a-z]+)=([a-z\d%]+)/i',
			function ($mat) use (&$align, &$height, &$width, &$trim)
			{
				if ($mat[1] == 'height')
				{
					$height = $mat[2];
				}
				else if ($mat[1] == 'width')
				{
					$width = $mat[2];
				}
				else if ($mat[1] == 'align')
				{
					$align = $mat[2];
				}
				else
				{
					return $mat[0];
				}

				$trim = 1;
				return '';
			}, $text) ?? $text;

		if ($trim)
		{
			$text = trim($text);
		}

		if ($width || $height)
		{
			$_width = match(1){
				preg_match('/^\d+$/', $width)	=> $width . 'px',
				default							=> 'auto',
			};

			$_height = match(1){
				preg_match('/^\d+$/', $height)	=> $height . 'px',
				default							=> 'auto',
			};

			// uses style="..."
			$scale	= ' style=" width: ' . $_width . '; height: ' . $_height . ';"';
		}

		// get alignment type
		if ($align)
		{
			$e_align = match(1){
				preg_match('/center/i', $align)	=> 'center',
				preg_match('/left/i', $align)	=> 'left',
				preg_match('/right/i', $align)	=> 'right',
				default							=> 'default',
			};

			$media_class = 'media-' . $e_align;
		}

		return [$text, $scale, $media_class];
	}

	/**
	 * The parameters of a file that stand in the name of the file.
	 *
	 * @param string	$file_name	The name of the file with its parameters.
	 *
	 * @return array{align: string, caption: string|null, clear: string|null, height: string|null, linking: string, src: string, width: string|null}	The parameters of the file.
	 */
	// parse off [?|&][caption|clear|direct|nolink|linkonly|right|left|20x50] arguments from file:[/|!/|../]image.png?arg1&arg2=
	function parse_media_param(string $file_name): array
	{
		// split into src and parameters (using the questionmark)
		$pos = mb_strrpos($file_name, '?');

		if($pos !== false)
		{
			$src		= mb_substr($file_name, 0, $pos);
			$param		= mb_substr($file_name, $pos + 1);
		}
		else
		{
			$src		= $file_name;
			$param		= '';
		}

		// parse width and height
		if(preg_match('#(\d+)(x(\d+))?#i', $param, $size))
		{
			$w = $size[1];
			$h = isset($size[3]) ? $size[3] : null;
		}
		else
		{
			$w = null;
			$h = null;
		}

		// get alignment type
		$align = match(1){
			preg_match('/center/i', $param)		=> 'center',
			preg_match('/left/i', $param)		=> 'left',
			preg_match('/right/i', $param)		=> 'right',
			default								=> 'default',
		};

		// get linking type
		$linking = match(1){
			preg_match('/direct/i', $param)		=> 'direct',
			preg_match('/lightbox/i', $param)	=> 'lightbox',
			preg_match('/linkonly/i', $param)	=> 'linkonly',
			preg_match('/nolink/i', $param)		=> 'nolink',
			default								=> 'meta',
		};

		// get caption command
		if (preg_match('/(caption)/i', $param))
		{
			$caption = 'caption'; // true / caption + license
		}

		// get clear command
		if (preg_match('/(clear)/i', $param))
		{
			$clear = 'clear'; // true / clear float
		}

		return [
			'align'		=> $align,
			'caption'	=> $caption ?? null,
			'clear'		=> $clear ?? null,
			'height'	=> $h,
			'linking'	=> $linking,
			'src'		=> $src,
			'width'		=> $w,
		];
	}

	// preparing links to save them to body_r
	/**
	* Wraps links in special symbols <!--link:begin-->Link ==Text<!--link:end--> for
	* detection in future (invoking from WackoFormatter).
	*
	* @param string		$tag		Link
	* @param string		$text		Link text
	* @param bool		$track		Track this link. Optional, default is TRUE
	* @param int		$media_url
	*
	* @return string	Wrapped link
	*/
	function pre_link(string $tag, string $text = '', bool $track = true, int $media_url = 0): string
	{
		if (preg_match('/^[\!\.' . self::PATTERN['ALPHANUM_P'] . ']+$/u', $tag))
		{
			if ($track && $this->link_tracking())
			{
				// it's a Wiki link!
				$this->track_link($this->unwrap_link($tag), LINK_PAGE);
			}
		}

		$text	= str_replace('%20', ' ', $text);

		// ((/Page file:/image.webp?caption)) renders a <figure>. Mark it the same
		// way as a standalone captioned file so Paragrafica does not wrap it in <p>.
		if (!$media_url)
		{
			$label = htmlspecialchars_decode($text, ENT_QUOTES | ENT_HTML5);

			if ($label !== $tag
				&& preg_match('/^file:[^\\s\"<>\(\)]+\.(' . self::PATTERN['BITMAP'] . '|' . self::PATTERN['DRAWING'] . ')\?[^\\s]*caption/ui', $label))
			{
				$media_url = 2;
			}
		}

		$tag	= str_replace(' ', '%20', $tag);

		if ($media_url == 1)
		{
			return '<!--imglink:begin-->' . $tag . ' ==' . $text . '<!--imglink:end-->';
		}
		else if ($media_url == 2)
		{
			// figure loads dynamically: <ignore> is terminator for paragrafica
			return
				'<ignore><!--link:begin-->' .
				$tag . ' ==' . ($this->format_safe
					? str_replace('>', '&gt;', str_replace('<', '&lt;', $text))
					: $text) .
				'<!--link:end--></ignore>';
		}
		else
		{
			return
				'<!--link:begin-->' .
				$tag . ' ==' . ($this->format_safe
					? str_replace('>', '&gt;', str_replace('<', '&lt;', $text))
					: $text) .
				'<!--link:end-->';
		}
	}

	/**
	 * Detects if current request is a handler and returns clean tag + handler
	 *
	 * @param string	$tag	The name of the page with its handler.
	 *
	 * @return array{tag: string, handler: string|null, extra: string}	The name of the page, the handler and the rest of the name.
	 */
	function parse_page_handler(string $tag): array
	{
		$prefix = '_';
		$pattern = '/^(.*?)\/' . preg_quote($prefix, '/') . '(' . $this->db->standard_handlers . ')(?:\/(.*))?$/ui';

		if (preg_match($pattern, '/' . $tag . '/', $m)) {
			return [
				// the name of a page of the wiki never starts with a slash
				'tag'     => trim($m[1] ?? '', '/'),
				'handler' => $m[2] ?? null,
				'extra'   => trim($m[3] ?? '', '/')
			];
		}

		return ['tag' => trim($tag, '/'), 'handler' => null, 'extra' => ''];
	}

	/**
	 * Returns full <a href=".."> or <img ...> HTML for Tag
	 *
	 * @param string		$tag			Link content - may be Wacko tag, interwiki wikiname:page tag,
	 *									http/https/file/ftp/mailto/xmpp URL,
	 *									local or remote audio/image/video-file for <audio>/<img>/<video> link,
	 *									or local or remote doc-file;
	 *									if pagetag is for an external link but not protocol is specified, https:// is prepended
	 * @param string		$method			Optional Wacko method (default 'show' method added in run() function)
	 * @param string		$text			Optional text or image-file for HREF link (defaults to same as pagetag)
	 * @param string		$title
	 * @param bool		$track			Link-tracking used by Wacko's internal link-tracking (inter-page cross-references in LINK table).
	 *									Optional, default is TRUE
	 * @param bool		$safe			If false, then sanitize $text, else no.
	 * @param bool		$anchor_link	Optional sets <a id="a-154" ...> once for link at the first appearance
	 * @param bool		$meta_direct	Links attached files to filemeta handler if TRUE
	 *
	 * @return string full Href link
	 */
	function link(string $tag, string $method = '', string $text = '', string $title = '', bool $track = true, bool $safe = false, bool $anchor_link = true, bool $meta_direct = true): string
	{
		$aname			= '';
		$audio_link		= false;
		$caption		= '';
		$class			= '';
		$clear			= false;
		$href			= '';
		$icon			= '';
		$img_link		= false;
		$matches		= [];
		$media_class	= '';
		$rel			= '';
		$scale			= '';
		$tpl			= '';
		$video_link		= false;

		if ($text)
		{
			[$text, $scale, $media_class] = $this->parse_img_param($text);
		}

		if ($track)
		{
			$track = $this->link_tracking();

			// tracking external link
			if (preg_match('/^(https?|ftps?|file|git|nntp|sftp|ssh|telnet):\/\/([^\\s\"<>]+)$/u', $tag))
			{
				// base_url only counts as this wiki when it is the URL prefix
				// (e.g. an archive.org URL that embeds the wiki URL is still external)
				if (mb_stripos($tag, $this->db->base_url) !== 0)
				{
					$this->track_link($tag, LINK_EXTERNAL);
				}
			}
		}

		if (!$safe)
		{
			$text	= Ut::html($text);
			$title	= Ut::html($title);
		}

		// external media file
		if (preg_match('/^(https?|ftps?):\/\/([^\\s\"<>]+)\.((' . self::PATTERN['AUDIO'] . ')|(' . self::PATTERN['BITMAP'] . '|' . self::PATTERN['DRAWING'] . ')|(' . self::PATTERN['VIDEO'] . '))$/ui', preg_replace('/<\/?nobr>/u', '', $text) ?? $text, $matches))
		{
			// remove typografica glue
			$link = $text = preg_replace('/(<|\&lt\;)\/?span( class\=\"nobr\")?(>|\&gt\;)/u', '', $text) ?? '';

			// audio
			if (isset($matches[4]) && $matches[4])
			{
				$audio_link = $link;
			}
			// image
			else if (isset($matches[5]) && $matches[5])
			{
				$img_link = $link;
			}
			// video
			else
			{
				$video_link = $link;
			}
		}
		// local file as the link label, e.g. ((/Doc file:/wacko_logo.png))
		// rendered like a remote image URL: the <img> is the label, the target stays the page
		else
		{
			$file_label = preg_replace('/(<|\&lt\;)\/?span( class\=\"nobr\")?(>|\&gt\;)/u', '', preg_replace('/<\/?nobr>/u', '', $text) ?? '') ?? '';
			$file_label = htmlspecialchars_decode($file_label, ENT_QUOTES | ENT_HTML5);

			if ($file_label !== $tag
				&& preg_match('/^file:[^\\s\"<>\(\)]+\.(' . self::PATTERN['BITMAP'] . '|' . self::PATTERN['DRAWING'] . ')(\?[[:alnum:]\&]+)?$/ui', $file_label))
			{
				// meta_direct = false: media only, no nested <a>
				$numerated	= $this->numerate_links;
				$embedded	= $this->link($file_label, '', '', '', false, true, false, false);
				$this->numerate_links = $numerated;

				if (preg_match('/<(?:img|figure)\b/i', $embedded))
				{
					$text = $embedded;
				}
			}
		}

		// unified dispatch: determine link type by most specific patterns first
		if (preg_match('/^(mailto:)?[^\\s\"<>&\:]+\@[^\\s\"<>&\:]+\.[^\\s\"<>&\:]+$/u', $tag, $matches))
		{
			// Email -> mailto:info@example.com
			$href	= (isset($matches[1])? $tag : 'mailto:' . $tag);
			$title	= $this->_t('EmailLink');
			$icon	= $this->_t('Icon.Outer');
			$class	= '';
			$tpl	= 'outerlink';
		}
		else if (preg_match('/^(geo|tel):[^\\s\"<>&\:]+$/u', $tag, $matches))
		{
			// geo URI -> geo:-3.075833,37.353333
			// tel URI -> tel:+1-234-567-890
			$href	= $tag;
			$title	= match($matches[1])
			{
				'geo'		=> $this->_t('GeoLink'),
				default		=> $this->_t('TelLink'),
			};
			$icon	= $this->_t('Icon.Outer');
			$class	= '';
			$tpl	= 'outerlink';
		}
		else if (preg_match('/^xmpp:[^\\s\"<>&\:]+\@[^\\s\"<>&\:]+\.[^\\s\"<>&\:]+$/u', $tag))
		{
			// XMPP address -> xmpp:info@example.com
			$href	= $tag;
			$title	= $this->_t('JabberLink');
			$icon	= $this->_t('Icon.Outer');
			$class	= '';
			$tpl	= 'outerlink';
		}
		else if (str_starts_with($tag, '#'))
		{
			// HTML anchor #...
			// the ampersand of a text fragment directive has to be escaped for the href attribute
			$href	= str_replace('&', '&amp;', str_replace('&amp;', '&', $tag));
			$tpl	= 'anchor';
		}
		else if (preg_match('/^(https?|ftps?|file):\/\/([^\\s\"<>]+)\.(' . self::PATTERN['BITMAP'] . '|' . self::PATTERN['DRAWING'] . ')$/ui', $tag))
		{
			// external image
			// remove typografica glue
			$text	= preg_replace('/(<|\&lt\;)\/?span( class\=\"nobr\")?(>|\&gt\;)/u', '', $text) ?? '';

			if ($text == $tag || (!$text && ($scale || $media_class)))
			{
				return $this->image_link(str_replace('&', '&amp;', str_replace('&amp;', '&', $tag)), $media_class, null, $text, $text, $scale);
			}
			else
			{
				$href	= str_replace('&', '&amp;', str_replace('&amp;', '&', $tag));
				$title	= $this->_t('OuterLink2');
				$icon	= $this->_t('Icon.Outer');
				$tpl	= 'outerlink';
			}
		}
		else if (preg_match('/^(https?|ftps?|file):\/\/([^\\s\"<>]+)\.(7z|bz2|doc|exe|gz|odt|pdf|ppt|rar|rdf|rpm|tgz|xls|zip)$/u', $tag, $matches))
		{
			// file link -> https://example.com/file.zip
			$href	= str_replace('&', '&amp;', str_replace('&amp;', '&', $tag));
			$title	= match($matches[3])
			{
				'pdf'		=> $this->_t('PDFLink'),
				'rdf'		=> $this->_t('RDFLink'),
				default		=> $this->_t('FileLink'),
			};
			$icon	= $this->_t('Icon.Outer');
			$class	= '';
			$tpl	= 'outerlink';
		}
		else if (preg_match('/^(https?|ftps?|file|git|nntp|sftp|ssh|telnet):\/\/([^\\s\"<>]+)$/u', $tag))
		{
			// external URL
			$href	= str_replace('&', '&amp;', str_replace('&amp;', '&', $tag));
			$tpl	= 'outerlink';

			// external icon only when the URL does not start with this wiki's base_url
			if (mb_stripos($tag, $this->db->base_url) !== 0)
			{
				$title	= $this->_t('OuterLink2');
				$icon	= $this->_t('Icon.Outer');
			}
		}
		else if (preg_match('/^(_?)file:([^\\s\"<>\(\)]+)$/u', $tag, $matches))
		{
			// local file -> file:image.png
			$aname			= '';
			$nomedia		= $matches[1]; // files action: matches '_file:' - patched link to not render media in their tags when not needed
			$_file_name		= $matches[2];
			$param			= [];
			$page_tag		= '';
			$class			= 'file-link'; // generic file icon
			$global			= true;
			$file_access	= false;

			// Determine global vs local
			if (str_starts_with($_file_name, '/') && strpos($_file_name, '/', 1) === false)
			{
				// 1 -> file:/some.zip (global)
				// prevents that tag is set as 'admin.php' in href()
				$page_tag	= $this->db->ap_mode ? ($this->context[$this->current_context] ?? '') : '';
				$file_name	= substr($_file_name, 1);
				$param		= $this->parse_media_param($file_name);

				if ($file_data = $this->check_file_record($param['src']))
				{
					$href	= ($this->canonical ? $this->db->base_url : $this->db->base_path) . Ut::join_path(UPLOAD_GLOBAL_DIR, $file_name);

					// tracking file link
					if ($track && isset($file_data['file_id']))
					{
						$this->track_link(Ut::integer($file_data['file_id']), LINK_FILE);
					}
				}
			}
			else
			{
				// 2a -> file:some.zip				(local relative)
				// 2b -> file:/cluster/some.zip		(local absolute)
				$local_file	= explode('/', $_file_name);
				$global		= false;
				$file_name	= array_pop($local_file);
				$_page_tag	= implode('/', $local_file);

				if ($_page_tag == '')
				{
					$_page_tag = '!/';
				}

				// unwrap relative tag (check !/, ../ cases)
				$uw_tag			= $this->unwrap_link($_page_tag);
				$page_tag		= mb_rtrim($uw_tag, './');
				$page_id		= $this->get_page_id($page_tag);
				$param			= $this->parse_media_param($file_name);

				if ($file_data = $this->check_file_record($param['src'], $page_id))
				{
					$href = $this->href('file', mb_trim($page_tag, '/'), ['get' => $file_name]);

					// tracking file link
					if ($track && isset($file_data['file_id']))
					{
						$this->track_link(Ut::integer($file_data['file_id']), LINK_FILE);
					}

					// check permissions
					if ($this->is_admin()
						|| ($file_data['file_id'] && (($this->page['owner_id'] ?? 0) == $this->get_user_id()))
						|| ($this->has_access('read', $page_id))
						|| ($file_data['user_id'] == $this->get_user_id()))
					{
						$file_access = true;
					}
				}
			}

			// file in global or local namespace
			if (is_array($file_data))
			{
				// set an anchor once for file link at the first appearance
				$file_id = Ut::integer($file_data['file_id'] ?? 0);

				if ($anchor_link && !isset($this->first_inclusion[OBJECT_FILE][$file_id]))
				{
					$aname = ' id="a-' . $file_id . '"';
					$this->first_inclusion[OBJECT_FILE][$file_id] = 1;
				}

				// check 403 here!
				if ($global || $file_access)
				{
					$title		= Ut::html($file_data['file_description']) . ' (' . $this->factor_multiples(Ut::text($file_data['file_size']), 'binary', true, true) . ')';
					$alt		= Ut::html($file_data['file_description']);
					$src		= '';
					$width		= '';
					$height		= '';
					$img_link	= false;
					$icon		= $this->_t('Icon.Outer');
					$tpl		= 'localfile';

					// media it is
					if (in_array($file_data['file_ext'], array_merge(self::EXT['audio'], self::EXT['bitmap'], self::EXT['drawing'], self::EXT['video'])) && !$nomedia)
					{
						if ($file_data['file_ext'] == 'svg')
						{
							if ($param['width'])
							{
								$scale	= ' width="' . $param['width'] . '"';
							}
							else
							{
								$scale = '';
							}
						}
						else
						{
							if ($file_data['picture_w'])
							{
								[$param['width'], $param['height']] = $this->get_img_width_height(
									$param['width'] !== null ? (int) $param['width'] : null,
									$param['height'] !== null ? (int) $param['height'] : null,
									Ut::integer($file_data['picture_w']),
									Ut::integer($file_data['picture_h']));

								// takes user provided values else original size
								$width	= $param['width'];
								$height	= $param['height'];
							}

							if (in_array($file_data['file_ext'], self::EXT['video']))
							{
								$width	= $param['width'] ?? 800; // default width
								$height	= 0;
							}

							$scale	= ' width="' . $width . '" height="' . $height . '"';
						}

						// show image
						if(!$text)
						{
							$tpl	= 'localimage';
							$icon	= '';

							// $param gets updated via &$param for max_image_width
							$src	= $this->media_src($file_data, $param, $page_tag, $global);
							$href	= $this->href('filemeta', mb_trim($page_tag, '/'), ['m' => 'show', 'file_id' => $file_data['file_id']]);

							switch ($param['linking'])
							{
								case 'nolink':
									$href	= '';
									break;
								case 'direct':
									$href	= $src;
									break;
								case 'linkonly':
									$href	= $src; // assumes direct link
									$icon	= $this->_t('Icon.Outer');
									$tpl	= 'localfile';
									$text	= Ut::text($file_data['file_name']);
									break;
							}

							if ($src && !$text)
							{
								$media_class = 'media-' . Ut::text($param['align']);

								if ($file_data['picture_w'] || $file_data['file_ext'] == 'svg')
								{
									// set new width and height for max_image_width
									$scale	= ' width="' . Ut::text($param['width']) . '" height="' . Ut::text($param['height']) . '"';
									$text	= $this->image_link($src, $media_class, $aname, $title, $alt, $scale);
								}
								else if (in_array($file_data['file_ext'], self::EXT['video']))
								{
									$tpl	= '';
									$text	= $this->video_link($src, $media_class, $aname, $title, $scale);
								}
								else if (in_array($file_data['file_ext'], self::EXT['audio']))
								{
									$tpl	= '';
									$text	= $this->audio_link($src, $media_class, $aname, $title);
								}

								// add clearfix
								//		link		-> <a class="... clearfix" ...><img ...></a>
								//		nolink		-> <span class="clearfix"><img ...></span>
								//		caption		-> </figure><span class="clearfix"></span>
								if ($param['clear'])
								{
									$clear = true;

									if (!$param['caption'])
									{
										$class .= ' clearfix'; // add CSS clearfix class
									}
								}

								// add caption
								if (!empty($file_data['caption']) && $param['caption'])
								{
									$caption	=
									'<span class="caption-sub">' . Ut::html($file_data['caption']) . '</span>' . ' ' .
									($file_data['author']
										? '<br><span class="caption-license"><small>' .
										'(' . $this->_t('FileSource') . ': ' .
										($file_data['source_url']
											? '<a href="' . Ut::text($file_data['source_url']) . '" rel="nofollow" target="_blank">' . Ut::html($file_data['author']) . '</a>'
											: Ut::html($file_data['author'])) .
										($file_data['license_id']
											? ' /' .
											// FIXME; bad .tpl hack to remove line feed and indent stuff
											preg_replace('/[\r\n\t]+/u', '', $this->action('license', ['license_id' => $file_data['license_id'], 'intro' => 0]))
											: '') .
										')</small></span>'
										: '');
								}

								// disables linking also for print handler, first and foremost to prevent those links showing up in numerate_links
								if (!$meta_direct || $this->method == 'print')
								{
									if ($caption)
									{
										$text = $this->add_caption($text, $caption, $media_class, $clear);
									}

									return $text;
								}
							}
						}
					}
				}
				else // 403
				{
					$href		= $this->href('file', mb_trim($page_tag, '/'), ['get' => $file_name]);
					$icon		= $this->_t('Icon.Outer');
					$img_link	= false;
					$tpl		= 'localfile';
					$class		= 'acl-denied';
				}
			}
			else	// 404
			{
				$tpl	= 'wlocalfile';
				$href	= '404';

				if ($global)
				{
					$title	= '404: /' . Ut::join_path(UPLOAD_GLOBAL_DIR, $file_name);
				}
				else
				{
					$title	= '404: /' . mb_trim($page_tag, '/') . '/file' . ($this->db->rewrite_mode ? '?' : '&amp;') . 'get=' . $file_name;
				}
			} // forgot 'bout 403

			unset($file_data);
		}
		else if (preg_match('/^(user):(' . self::PATTERN['USER_NAME'] . ')?$/u', $tag, $matches))
		{
			// user link -> user:UserName
			$parts	= explode('/', $matches[2] ?? '');
			$parts	= array_map(function($p) { return str_replace('%23', '#', $p); }, $parts);
			$href	= $this->href('', $this->db->users_page . '/', ['profile' => implode('/', $parts)]);

			$class	= 'user-link';
			$icon	= $this->_t('Icon.Outer');
			$tpl	= 'userlink';
		}
		else if (preg_match('/^(group):(' . self::PATTERN['USER_NAME'] . ')?$/u', $tag, $matches))
		{
			// group link -> group:UserGroup
			$parts	= explode('/', $matches[2] ?? '');
			$parts	= array_map(function($p) { return str_replace('%23', '#', $p); }, $parts);
			$href	= $this->href('', $this->db->groups_page . '/', ['profile' => implode('/', $parts)]);

			$class	= 'group-link';
			$icon	= $this->_t('Icon.Outer');
			$tpl	= 'userlink';
		}
		else if (preg_match('/^([[:alnum:]]+):([' . self::PATTERN['ALPHANUM_P'] . '\.\~\!\$\&\'\(\)\*\+\,\;\=\:\@\?\#\%]*)$/u', $tag, $matches))
		{
			// interwiki -> wiki:page
			// the fragment ("#Section" or "#:~:text=from,to") is separated from the page
			// name, it must not be encoded - a text fragment directive is literal
			$fragment	= '';
			$page		= $matches[2];

			if (($pos = strpos($page, '#')) !== false)
			{
					$fragment	= substr($page, $pos);
					$page		= substr($page, 0, $pos);
			}

			$_parts		= explode('/', $page);
			$__parts	= [];
			foreach ($_parts as $part)
			{
				// decode before encoding, otherwise a percent encoded character would be
				// encoded twice ("%20" -> "%2520")
				$__parts[] = str_replace('%23', '#', rawurlencode(rawurldecode($part)));
			}

			$parts	= implode('/', $__parts);

			$href	= $this->get_inter_wiki_url($matches[1], $parts);

			// the fragment is appended as it is
			if ($href && $fragment !== '')
			{
				$href .= $fragment;
			}

			// escape the ampersand for the href attribute
			$href	= str_replace('&', '&amp;', str_replace('&amp;', '&', (string) $href));

			$class	= 'iw-' . mb_strtolower($matches[1]);
			$icon	= $this->_t('Icon.Outer');
			$tpl	= 'outerlink';
		}
		// wiki link, optionally with an anchor ("#TOC_1") or a text fragment ("#:~:text=hello")
		else if (preg_match('/^([\!\.' . self::PATTERN['ALPHANUM_P'] . ']+)(\#(?::~:text=[^\s#]*|[' . self::PATTERN['ALPHANUM_P'] . ']+))?$/u', $tag, $matches))
		{
			// wiki link
			$aname			= '';
			$match			= '';
			$tag			= $matches[1];
			$anchor			= $matches[2] ?? '';
			// the ampersand of a text fragment directive has to be escaped for the href attribute
			$anchor			= str_replace('&', '&amp;', str_replace('&amp;', '&', $anchor));
			$untag			= $unwrap_tag	= $this->unwrap_link($tag);

			// handler detection with virtual prefix support
			$result = $this->parse_page_handler($untag);

			$ptag    = $result['tag'];
			$handler = $result['handler'];

			// === Unwrap tag logic (for relative paths / breadcrumbs) ===
			$unwrap_tag = '/' . $untag . '/';

			if ($handler)
			{
				// Strip the handler part (works with leading _)
				$unwrap_tag = rtrim($unwrap_tag, '/');

				// Remove the handler suffix (/_edit)
				$suffix = $handler;
				if (str_ends_with($unwrap_tag, '/_' . $suffix))
				{
					$unwrap_tag = mb_substr($unwrap_tag, 0, - (mb_strlen($suffix) + 1));
				}
			}

			$unwrap_tag = mb_trim($unwrap_tag, '/.');

			if ($this->db->urls_underscores)
			{
				// Only replace underscores in the page tag part, never in the handler
				$unwrap_tag = str_replace('_', ' ', $unwrap_tag);
			}

			$this_page		= $this->load_page($unwrap_tag, 0, null, LOAD_CACHE, LOAD_META);

			if (mb_substr($tag, 0, 2) == '!/')
			{
				$icon		= $this->_t('Icon.Child');
				$page0		= mb_substr($tag, 2);
			}
			else if (mb_substr($tag, 0, 3) == '../')
			{
				$icon		= $this->_t('Icon.Parent');
				$page0		= mb_substr($tag, 3);
			}
			else if (mb_substr($tag, 0, 2) == './')
			{
				// the link to the root of the wiki, like the link that
				// starts with a slash
				$icon		= $this->_t('Icon.Root');
				$page0		= mb_substr($tag, 2);
			}
			else if (mb_substr($tag, 0, 1) == '/')
			{
				$icon		= $this->_t('Icon.Root');
				$page0		= mb_substr($tag, 1);
			}
			else
			{
				$icon		= $this->_t('Icon.Equal');
				$page0		= $tag;
			}

			$page		= $this->add_spaces($page0, true);
			$page_path	= mb_substr($untag, 0, mb_strlen($untag) - mb_strlen($page0));
			$page_path	= $this->add_spaces($page_path, true) . ($this->show_spaces ? ' ' : '');
			$tpl		= 'page';

			if ($img_link)
			{
				$text		= $this->image_link($img_link, $media_class, null, $text, $text, $scale);
			}

			if ($text)
			{
				// take page title instead of pagepath when only tag is provided, e.g. ((/Root/Page))
				if (!$title && $tag == $text)
				{
					$title = $this_page['title'] ?? '';
				}

				if ($title)
				{
					// title="{title}" - alternate title is provided
					$tpl		= 'descrpagealt';
				}
				else
				{
					// title="{pagepath}{page}"
					$tpl		= 'descrpage';
				}

				$icon		= '';
			}

			$tag		= $unwrap_tag;

			// track page link
			if ($track)
			{
				$this->track_link($tag, LINK_PAGE);
			}

			if ($this_page)
			{
				$page_link	= $this->href($handler ?: $method, Ut::nullable_text($this_page['tag'])) . ($anchor ?: '');
				$page_id	= Ut::integer($this_page['page_id']);

				// set an anchor once for page link at the first appearance
				if ($anchor_link && !isset($this->first_inclusion[OBJECT_PAGE][$page_id]))
				{
					$aname = ' id="a-' . $page_id . '"';
					$this->first_inclusion[OBJECT_PAGE][$page_id] = 1;
				}

				if ($this->db->hide_locked)
				{
					$access		= $this->has_access('read', $page_id);
				}
				else
				{
					$access		= true;

					if (!$this->has_access('read', $page_id))
					{
						$this->acl['list'] = '';
					}
				}

				# Ut::debug_print_r($this->acl['list']);
				$acl = explode("\n", Ut::text($this->acl['list']));

				if (!$access || $this->acl['list'] == '')
				{
					$class		= 'acl-denied';
					$rel		= 'nofollow';
					$accicon	= $this->_t('Icon.Outer');
				}
				else if (in_array('*', $acl))
				{
					$class		= '';
					$accicon	= '';
				}
				else
				{
					$class		= 'acl-customsec';
					$rel		= 'nofollow';
					$accicon	= $this->_t('Icon.Outer');
				}
			}
			else
			{
				$tpl		= (in_array($this->method, ['print', 'wordprocessor']) ? 'p' : '') . 'w' . $tpl;
				$page_link	= $this->href('edit', $tag, '', true);
				$accicon	= $this->_t('Icon.Wanted');
				$title		= $this->_t('CreatePage');
			}

			// load and parse link template (see lang/wacko.all.php)
			$res			= $this->_t('Tpl.' . $tpl);
			$text			= trim($text);

			// make HTML link
			if ($res)
			{
				// do not set empty class=""
				if ($class)
				{
					$class	= ' class="' . $class . '"';
				}

				// sets only 'nofollow' as link type to internal links for protected pages
				if ($rel)
				{
					$rel	= ' rel="' . $rel . '"';
				}

				if ($this->method == 'print')
				{
					$icon	= '';
				}

				// Use strtr for template substitution (single pass, less memory)
				$res = strtr($res, [
					'{aname}'		=> $aname,
					'{rel}'			=> $rel,
					'{icon}'		=> $icon,
					'{accicon}'		=> $accicon,
					'{class}'		=> $class,
					'{title}'		=> $title,
					'{pagelink}'	=> $page_link,
					'{pagepath}'	=> $page_path,
					'{page}'		=> $page,
					'{text}'		=> $text,
				]);

				if (!$text)
				{
					$text	= Ut::html($tag);
				}

				// disable and visualize self-referencing link
				if ($this->db->youarehere_text && !$handler)
				{
					if (isset($this->context[$this->current_context]) && ($tag == $this->context[$this->current_context]) )
					{
						$res	= str_replace('####', $text, $this->db->youarehere_text);
					}
				}

				// numerated wiki-links
				if ($page_link != $text && $title != $this->_t('CreatePage'))
				{
					$res .= $this->numerate_link($page_link);
				}

				return $res;
			}

			die ("ERROR: no link template '$tpl' found.");
		}

		if (!$text)
		{
			$text = Ut::html($tag);
		}

		// external link
		if ($href)
		{
			if ($img_link)
			{
				$text		= $this->image_link($img_link, $media_class, $aname, $text, $text, $scale);
				$tpl		= 'outerimg';
			}
			else if ($audio_link)
			{
				return		$this->audio_link($audio_link, $media_class, $aname, $text);
			}
			else if ($video_link)
			{
				return		$this->video_link($video_link, $media_class, $aname, $text, $scale);
			}

			$res			= $this->_t('Tpl.' . $tpl);

			if ($res)
			{
				if (!$class)
				{
					$class	= 'external-link';
				}

				// do not set empty class=""
				$class	= ' class="' . $class . '"';

				if ($this->db->link_target)
				{
					$target = ' target="_blank"';
				}
				else
				{
					$target = '';
				}

				// https://developer.mozilla.org/en-US/docs/Web/HTML/Link_types
				if ($this->db->noreferrer || $this->db->nofollow)
				{
					$_rel = [];

					if ($this->db->link_target)
					{
						$_rel[] = 'noopener';
					}

					if ($this->db->nofollow)
					{
						$_rel[] = 'nofollow';
					}

					if ($this->db->noreferrer)
					{
						$_rel[] = 'noreferrer';
					}

					$rel_separated	= implode(' ', $_rel);
					$rel			= ' rel="' . $rel_separated . '"';
				}
				else
				{
					$rel = '';
				}

				if ($this->method == 'print')
				{
					$icon	= '';
				}

				// Use strtr for template substitution
				$res = strtr($res, [
					'{aname}'		=> $aname,
					'{target}'		=> $target,
					'{rel}'			=> $rel,
					'{icon}'		=> $icon,
					'{class}'		=> $class,
					'{title}'		=> $title,
					'{href}'		=> $href,
					'{text}'		=> $text,
				]);

				// numerated outer links and file links
				if ($href != $text && $href != '404' && $href != '403')
				{
					$res .= $this->numerate_link($href);
				}

				if ($caption)
				{
					$res	= $this->add_caption($res, $caption, $media_class, $clear);
				}

				return $res;
			}
		}

		// file:image.png + ?nolink + &caption
		if ($caption)
		{
			return $this->add_caption($text, $caption, $media_class, $clear);
		}

		if ($clear)
		{
			$text = '<span class="clearfix">' . $text . '</span>';
		}

		return $text;
	}

	private function numerate_link(string $url, bool $decode = true): ?string
	{
		// numerated wiki-links, initialize property as an array to make it work
		if (is_array($this->numerate_links))
		{
			// for better readability in print output
			if ($decode)
			{
				$url = rawurldecode($url);
			}

			if (!isset($this->numerate_links[$url]))
			{
				// The first link of the page is the link 1: the number of the
				// link is the number of the links that the page holds before
				// it.
				$this->numerate_links[$url] = '[link' . (count($this->numerate_links) + 1) . ']';
			}

			return '<sup class="refnum">' . $this->numerate_links[$url] . '</sup>';
		}

		// the visitor does not want the numbers of the links
		return null;
	}

	function add_caption(string $text, string $caption, string $class, bool $clear = false): string
	{
		$figure =
			'<figure class="caption ' . $class . '">' . "\n" .
				$text . "\n" .
				'<figcaption>' . $caption . '</figcaption>' . "\n" .
			'</figure>';

		// center requires additional wrapper
		if ($class == 'media-center')
		{
			$figure = '<div class="figure-center-wrp">' . $figure . '</div>';
		}

		// add clearfix
		if ($clear)
		{
			$figure .= '<span class="clearfix"></span>';
		}

		return $figure;
	}

	/**
	 * The address of a file of the wiki.
	 *
	 * @param array<string, mixed>	$file		The row of the file.
	 * @param array<string, mixed>	$param		The parameters of the file, the
	 * 											width and the height of the picture are set here.
	 * @param string					$tag		The name of the page of the file.
	 * @param bool					$global	Whether the file is in the global space.
	 */
	function media_src(array $file, array &$param, string $tag, bool $global): string
	{
		$thumb = false;

		$picture_w = Ut::integer($file['picture_w']);
		$picture_h = Ut::integer($file['picture_h']);
		$param_width = Ut::integer($param['width']);

		// check for thumbnail
		if ($this->db->create_thumbnail
			&& $this->thumbnail_image_area($picture_w, $picture_h))
		{
			if ($picture_h && $param_width
				&& $picture_w - $this->db->min_thumbnail_distance > $param_width)
			{
				$thumb		= true;
				$thumb_name	= $this->thumb_name(Ut::text($file['file_name']), $param_width, Ut::integer($param['height']), Ut::text($file['file_ext']));
			}
			else if ($this->db->max_image_width && $picture_h
				&& $picture_w - $this->db->min_thumbnail_distance > $this->db->max_image_width)
			{
				$thumb		= true;
				[$param['width'], $param['height']]	= $this->get_img_width_height($this->db->max_image_width, 0, $picture_w, $picture_h);
				$thumb_name							= $this->thumb_name(Ut::text($file['file_name']), Ut::integer($param['width']), Ut::integer($param['height']), Ut::text($file['file_ext']));
			}
		}

		// [a] direct file access for global file
		if ($global)
		{
			if ($thumb)
			{
				$tbn_image	= Ut::file_path(THUMB_DIR, $thumb_name);
				$src_image	= Ut::file_path(UPLOAD_GLOBAL_DIR, Ut::text($file['file_name']));
				$src_name	= $tbn_image;
			}
			else
			{
				$src_name	= Ut::file_path(UPLOAD_GLOBAL_DIR, Ut::text($file['file_name']));
			}

			$src	= ($this->canonical ? $this->db->base_url : $this->db->base_path) . $src_name;
		}
		// [b] no direct file access for local file, the file handler checks the access right first
		else
		{
			if ($thumb)
			{
				$tbn_image	= Ut::file_path(THUMB_LOCAL_DIR, '@' . Ut::text($file['page_id']) . '@' . Ut::text($thumb_name));
				$src_image	= Ut::file_path(UPLOAD_LOCAL_DIR, '@' . Ut::text($file['page_id']) . '@' . Ut::text($file['file_name']));
				$src_thumb	= ['tbn' => Ut::text($param['width']) . 'x' . Ut::text($param['height'])];
			}
			else
			{
				$src_thumb		= [];
			}

			$src	= $this->href('file', mb_trim($tag, '/'), ['get' => $file['file_name']] + $src_thumb);
		}

		if ($thumb)
		{
			$this->create_thumbnail($tbn_image, $src_image, Ut::integer($param['width']), Ut::integer($param['height']));
		}

		return $src;
	}

	function thumb_name(string $name, int $width, int $height, string $ext): string
	{
		$suffix =
			'.thumb.' .
			$width . 'x' . $height .
			'.' . $ext;

		return hash('sha1', $name) . $suffix;
	}

	/**
	 * Check if the file is smaller than the maximum image area for thumbnailing.
	 *
	 * This provides a limit on memory usage for the decompression side of the image scaler.
	 */
	public function thumbnail_image_area(int $width, int $height): bool
	{
		$max_image_area = $this->db->max_image_area;

		// no image size check before attempting to scale it
		if ($max_image_area == -1)
		{
			return true;
		}

		// dynamic determination
		if (!$max_image_area)
		{
			$memory = Ut::shorthand_to_int(ini_get('memory_limit'));
			// cap memory usage, e.g. max 80%
			$memory *= 0.8;
			// factor to MiB
			$memory /= 1024 * 1024;
			// MiB if decompressed to RGBA form
			$max_image_area = $memory * 245000;

			// keep value
			$this->db->max_image_area = $max_image_area;
		}

		if ($width * $height > $max_image_area)
		{
			return false;
		}

		return true;
	}

	function create_thumbnail(string $tbn_image, string $src_image, int $width, int $height): void
	{
		if (file_exists($tbn_image))
		{
			return;
		}

		if (!file_exists($src_image))
		{
			$this->log(3, 'Thumbnail source missing: ' . $src_image);
			return;
		}

		@set_time_limit(0);
		@ignore_user_abort(true);

		$thumb = null;

		// Try the backends in order: GD first, Imagick as fallback
		$backends = ['PHPThumb\\GD'];

		if (extension_loaded('imagick'))
		{
			$backends[] = 'PHPThumb\\Imagick';
		}

		foreach ($backends as $backend)
		{
			try
			{
				$candidate = new $backend($src_image);

				$thumb = $candidate;
				break;
			}
			catch (Throwable $e)
			{
				$this->log(4, 'Thumbnail backend ' . $backend . ' failed for ' . $src_image . ': ' . $e->getMessage());
				$thumb = null;
			}
		}

		if (!is_object($thumb))
		{
			$this->log(3, 'Could not create thumbnail for ' . $src_image);

			return;
		}

		$quality = match ((int) $this->db->image_quality)
		{
			0		=> 'off',
			1		=> 'max',
			2		=> 'high',
			3		=> 'medium',
			4		=> 'low',
			default	=> 'high',
		};

		$start = microtime(true);

		try
		{
			$thumb->setOptions(['qualityPreset' => $quality]);
			$thumb->resize($width, $height);

			// PHPThumb answers with the thumbnail itself or throws: the
			// catch below logs the error of the thumbnail.
			$thumb->save($tbn_image);
		}
		catch (Throwable $e)
		{
			$this->log(3, 'Thumbnail error for ' . $src_image . ': ' . $e->getMessage());

			return;
		}

		$time = microtime(true) - $start;
		$this->log(5, Ut::perc_replace($this->_t('LogThumbnailGeneration'), $this->number_format($time, 3))
			. ' -> ' . $src_image . ' (' . $width . '×' . $height . ')');
	}

	function image_link(string $src, string $class, ?string $id, string $title, ?string $alt = null, ?string $scale = null): string
	{
		// inline element (paragrafica!)
		return
				'<img src="' . $src . '" loading="lazy"' . $id . ' class="' . $class . '" title="' . $title . '" alt="' . $alt . '" ' . $scale . '>';
	}

	function audio_link(string $src, string $class, ?string $id, string $title): string
	{
		// inline element (paragrafica!)
		$fallback	= '<span>Your browser doesn\'t support HTML5 audio. Here is a <a href="' . $src . '" title="' . $title . '">link to the audio</a> instead.</span>';

		return
				'<audio src="' . $src . '" loading="lazy"' . $id . ' class="' . $class . '" title="' . $title . '" controls>' . "\n" .
					$fallback . "\n" .
				'</audio>';
	}

	function video_link(string $src, string $class, ?string $id, string $title, ?string $scale = null): string
	{
		// inline element (paragrafica!)
		$fallback	= '<span>Your browser doesn\'t support HTML5 video. Here is a <a href="' . $src . '" title="' . $title . '">link to the video</a> instead.</span>';

		return
				'<video src="' . $src . '" loading="lazy"' . $id . ' class="' . $class . '" title="' . $title . '" ' . $scale . ' controls>' . "\n" .
					$fallback . "\n" .
				'</video>';
	}

	// creates a link to the user profile
	function user_link(?string $user_name, bool $linking = true, bool $add_icon = true): string
	{
		if (!$user_name)
		{
			$user_name	= $this->_t('Guest');
			$linking	= false;
		}

		$text = $user_name;
		$icon = $add_icon?  '<span class="icon"></span>' : '';

		if ($linking)
		{
			return '<a href="' . $this->href('', $this->db->users_page, ['profile' => $user_name]) . '" class="user-link">' . $icon . $text . '</a>';
		}
		else
		{
			return '<span class="user-link">' . $icon . $text . '</span>';
		}
	}

	// creates a link to the group profile
	function group_link(?string $group_name, bool $linking = true, bool $add_icon = true): string|false
	{
		if (!$group_name)
		{
			return false;
		}

		$text = $group_name;
		$icon = $add_icon?  '<span class="icon"></span>' : '';

		if ($linking)
		{
			return '<a href="' . $this->href('', $this->db->groups_page, ['profile' => $group_name]) . '" class="group-link">' . $icon . $text . '</a>';
		}
		else
		{
			return '<span class="group-link">' . $icon . $group_name . '</span>';
		}
	}

	/**
	* Add spaces to WikiWords (if config parameter show_spaces = 1) and replace
	* relative path (/ !/ ../) to icons Icon.RootLink, Icon.SubLink, Icon.UpLink
	*
	* @param	string		$text	Text with WikiWords
	* @param	bool		$icon	adds Link icon as prefix
	*
	* @return	string				Text with Wiki Words
	*/
	function add_spaces(?string $text, bool $icon = false): string
	{
		$text = (string) $text;

		if (!isset($this->show_spaces))
		{
			$this->show_spaces = ($user = $this->get_user()) ? Ut::flag($user['show_spaces'] ?? false) : Ut::flag($this->db->show_spaces);
		}

		if ($this->show_spaces)
		{
			$text = $this->add_nbsps($text);
		}

		if ($icon)
		{
			if (!strncmp($text, '/', 1))
			{
				$text = $this->_t('Icon.RootLink') . mb_substr($text, 1);
			}
			else if (!strncmp($text, '!/', 2))
			{
				$text = $this->_t('Icon.SubLink') . mb_substr($text, 2);
			}
			else if (!strncmp($text, '../', 3))
			{
				$text = $this->_t('Icon.UpLink') . mb_substr($text, 3);
			}
		}

		return $text;
	}

	function add_nbsps(string $text): string
	{
		// pattern without hyphen-minus (to keep Wiki-Word unchanged)
		$PATTERN = [
			'ALPHA'		=> '[\p{L}\_\/]',
			'ALPHANUM'	=> '[\p{L}\p{M}\p{Nd}\_\/]',
		];

		$patterns =[
			['(' . $PATTERN['ALPHANUM'] . ')(' . self::PATTERN['UPPERNUM'] . ')', 													'\\1' . NBSP . '\\2'],
			['(' . self::PATTERN['UPPERNUM'] . ')(' . self::PATTERN['UPPERNUM'] . ')',												'\\1' . NBSP . '\\2'],
			['(' . $PATTERN['ALPHANUM'] . ')\/',																					'\\1' . NBSP . '/'],
			['(' . self::PATTERN['UPPER'] . ')' . NBSP . '(?=' . self::PATTERN['UPPER'] . NBSP . self::PATTERN['UPPERNUM'] . ')',	'\\1'],
			['(' . self::PATTERN['UPPER'] . ')' . NBSP . '(?=' . self::PATTERN['UPPER'] . NBSP . '\/)',								'\\1'],
			['\/(' . $PATTERN['ALPHANUM'] . ')',																					'/' . NBSP . '\\1'],
			['(' . self::PATTERN['UPPERNUM'] . ')' . NBSP . '(' . self::PATTERN['UPPERNUM'] . ')($|\b)',							'\\1\\2'],
			['(\d)(' . $PATTERN['ALPHA'] . ')',																						'\\1' . NBSP . '\\2'],
			['(' . $PATTERN['ALPHA'] . ')(\d)',																						'\\1' . NBSP . '\\2'],
			# ['(\d)' . NBSP . '(?=\d)',																							'\\1'],
			['(\d)' . NBSP . '(?!' . self::PATTERN['ALPHA'] . ')',																	'\\1'],
		];

		foreach ($patterns as $pattern)
		{
			$text = preg_replace('/' . $pattern[0] . '/u', $pattern[1], $text) ?? $text;
		}

		return $text;
	}

	function add_spaces_title(string $text): string
	{
		return preg_replace('/' . NBSP . '/', ' ', $this->add_nbsps($text)) ?? $this->add_nbsps($text);
	}

	/**
	 * The notice of a name of a page that the wiki reserves.
	 *
	 * @param string	$data	The name of the page.
	 *
	 * @return string|false	The notice, false when the name is not reserved.
	 */
	function validate_reserved_words(string $data): string|false
	{
		$_data = '/' . $data . '/';

		// find reserved namespace (file, image, js, theme, xml)
		if ($result = $this->validate_namespace($data))
		{
			return $result;
		}

		if (isset($this->page['comment_on_id']) && !$this->page['comment_on_id'])
		{
			// disallow pages with Comment[0-9] and all sub-pages, we do not want sub-pages on a comment.
			if (preg_match('/\b(Comment(\d+))\b/ui', $_data, $match))
			{
				return Ut::perc_replace($this->_t('PageReservedWord'), '<code>Comment([0-9]+)</code>');
			}
		}

		return false;
	}

	// find reserved namespace (file, image, js, theme, xml)
	/**
	 * The notice of a name of a page that lies in a namespace of the wiki.
	 *
	 * @param string	$data	The name of the page.
	 *
	 * @return string|false	The notice, false when the name is not reserved.
	 */
	function validate_namespace(string $data): string|false
	{
		if ($this->db->reserved_namespaces
			&& preg_match('#^(' . $this->db->reserved_namespaces . ')/?#u', $data, $match))
		{
			return Ut::perc_replace($this->_t('PageReservedNamespace'), '<code>' . $match[0] .'</code>');
		}

		return false;
	}

	// checks for an accent and case-insensitive version of the tag
	/**
	 * The pages whose name is the name of a page in another case.
	 *
	 * @param string	$tag	The name of the page.
	 *
	 * @return list<array<string, mixed>>	The pages.
	 */
	function similar_page_exists(string $tag): array
	{
		return $this->db->load_all(
			'SELECT page_id, tag ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE tag = ' . $this->db->q($tag) . ' ' .
				'COLLATE ' . $this->db->collate() . ' ' .
			'ORDER BY tag COLLATE ' . $this->db->collate() );
	}

	function sanitize_page_tag(string &$tag): void
	{
		if (!$tag)
		{
			return;
		}

		// normalizing tag name
		$normalized	= Ut::normalize($tag);
		$tag			= $normalized === false ? '' : $normalized;

		// remove invalid characters
		$tag = preg_replace('/[^' . self::PATTERN['TAG_P'] . ']/u', '', $tag) ?? '';

		// remove starting/trailing slashes, spaces, and minimize multi-slashes
		$tag = preg_replace_callback('#^/+|/+$|(/{2,})|\s+#u',
			function ($x)
			{
				// The group of the match holds the slashes that are in the
				// middle of the name: they become one slash. The other
				// matches (the slashes at the beginning, at the end and
				// the spaces) disappear.
				return (isset($x[1])? '/' : '');
			}, $tag) ?? '';

		// allow full stop and hyphen-minus as part of the page tag,
		// but ONLY as single character AND only between alphanumeric characters
		// to not mess with the wiki syntax as well as the wiki link path
		// e.g. page/sub-page/6.1/details
		$cluster = [];

		// parent-tags (cluster recursive)
		foreach (explode('/', $tag) as $string)
		{
			// strip full stop and hyphen-minus from the beginning and end of the string
			$string = mb_trim($string, '.-');

			// remove multi full stop and hyphen-minus
			$string = preg_replace('/(-{2,})/u', '-', $string) ?? '';
			$string = preg_replace('/(\.{2,})/u', '.', $string) ?? '';

			// remove consecutive occurrences (.- / -.)
			$string = str_replace(['.-', '-.'], '', $string);

			if ($string)
			{
				$cluster[] = $string;
			}
		}

		$tag = implode('/', $cluster);
	}

	// returns error text, or null on OK
	// if old_tag specified - check also for already-namedness & already-existence
	function sanitize_new_page_tag(string &$tag, string|false $old_tag = false): ?string
	{
		$this->sanitize_page_tag($tag);

		// - / ' _ .
		if (!preg_match('/^([' . self::PATTERN['TAG_P'] . ']+)$/u', $tag))
		{
			return $this->_t('InvalidWikiName');
		}

		// The name of the page is too long: the page is not created.
		if ($error = $this->check_page_tag_length($tag))
		{
			return $error;
		}

		if ($result = $this->validate_reserved_words($tag))
		{
			return $result;
		}

		if ($old_tag)
		{
			if ($tag === $old_tag)
			{
				return Ut::perc_replace($this->_t('AlreadyNamed'), '<strong>' . $this->compose_link_to_page($tag) . '</strong>');
			}

			if ($this->tag != $tag && $this->load_page($tag, 0, null, LOAD_CACHE, LOAD_META))
			{
				return Ut::perc_replace($this->_t('AlreadyExists'), '<strong>' . $this->compose_link_to_page($tag) . '</strong>');
			}
		}

		return null; // it's ok :)
	}

	/**
	 * The error of a name of a page that is too long.
	 *
	 * The name of a page is the name of the address of the page: a name
	 * that is too long makes an address that the servers and the browsers
	 * cannot handle. The wiki refuses such a name, the page is not created.
	 *
	 * @param string	$tag		The name of the page.
	 *
	 * @return string|null	The text of the error, null when the name is short enough.
	 */
	function check_page_tag_length(string $tag): ?string
	{
		$length = mb_strlen($tag);
		$limit = $this->db->get_int('max_tag_length_hard', 800);

		if ($limit > 0 && $length > $limit)
		{
			return Ut::perc_replace($this->_t('PageTagTooLongError'), $limit, $length);
		}

		return null;
	}

	/**
	 * The warning about a name of a page that is too long.
	 *
	 * The wiki warns about a name that is longer than the wiki recommends:
	 * the page is created, but the name is hard to read. The wiki warns as
	 * well when the name of the page needs more space than the address of
	 * the page reserves for it: the address of the page becomes too long
	 * for some servers and browsers.
	 *
	 * @param string	$tag		The name of the page.
	 *
	 * @return string|null	The text of the warning, null when the name is short enough.
	 */
	function check_page_tag_length_warning(string $tag): ?string
	{
		$length = mb_strlen($tag);
		$limit = $this->db->get_int('max_tag_length', 400);

		if ($limit > 0 && $length > $limit)
		{
			return Ut::perc_replace($this->_t('PageTagTooLong'), $limit, $length);
		}

		// The space that the name of the page takes in the address of the
		// page: the special characters of the name are encoded there.
		$reserve = $this->db->get_int('max_url_reserve', 400);
		$url_length = strlen(rawurlencode($tag));

		if ($reserve > 0 && $url_length > $reserve)
		{
			return Ut::perc_replace($this->_t('PageTagUrlTooLong'), $reserve, $url_length);
		}

		return null;
	}

	/**
	 * Sanitize a string
	 *
	 * @param string	$string		String to sanitize.
	 * @param bool		$remove_nl	optional Whether to remove the newlines of
	 * 							the string. Default: false.
	 *
	 * @return string Sanitized string.
	 */
	function sanitize_text_field($string, $remove_nl = false): string
	{
		return Ut::strip_all_tags($string, $remove_nl);
	}

	function sanitize_username(string $user_name): string
	{
		$user_name = Ut::strip_spaces($user_name);
		// strip -_'./\
		$user_name = str_replace(['-', '.', '/', "'", '\\', '_'], '', $user_name);

		$normalized	= Ut::normalize($user_name);

		return $normalized === false ? '' : $normalized;
	}

	// returns error text, or null on OK
	function validate_username(string $user_name, bool $create = true): ?string
	{
		// check if name is WikiName style
		if (!$this->is_wiki_name($user_name) && !$this->db->disable_wikiname)
		{
			return $this->_t('MustBeWikiName') . ' ';
		}
		else if (mb_strlen($user_name) < $this->db->username_chars_min)
		{
			return Ut::perc_replace($this->_t('NameTooShort'), 0, $this->db->username_chars_min) . ' ';
		}
		else if (mb_strlen($user_name) > $this->db->username_chars_max)
		{
			return Ut::perc_replace($this->_t('NameTooLong'), 0, $this->db->username_chars_max) . ' ';
		}
		// check if valid username (and disallow '/')
		else if (!preg_match('/^(' . self::PATTERN['USER_NAME'] . ')$/u', $user_name))
		{
			return $this->_t('InvalidUserName') . ' ';
		}
		// check if reserved word
		else if ($result = $this->validate_reserved_words($user_name))
		{
			return $result;
		}
		// if username already exists
		else if ($this->user_name_exists($user_name) && $create)
		{
			$this->log(2, Ut::perc_replace($this->_t('LogUserSimilarName', SYSTEM_LANG), $user_name));

			return $this->_t('UserNameOwned');
		}

		return null; // it's ok :)
	}

	/**
	* Check if text is WikiName
	*
	* @param string $text Tested text
	*
	* @return bool
	*/
	function is_wiki_name(string $text): bool
	{
		return preg_match('/^' . self::PATTERN['UPPER'] . self::PATTERN['LOWER'] . '+' . self::PATTERN['UPPERNUM'] . self::PATTERN['ALPHANUM'] . '*$/u', $text) === 1;
	}

	// TRACK LINKS

	/**
	 * Link-tracking used to collect all links in processed text.
	 *
	 * @param string|int $tag       The name of the page or the id of the file.
	 * @param int       $link_type [LINK_PAGE|LINK_FILE|LINK_EXTERNAL]
	 */
	function track_link(string|int $tag, int $link_type): void
	{
		if (isset($this->linktable)) // no linktable? we are not tracking!
		{
			$this->linktable[$link_type][$tag] = $tag;
		}
	}

	function start_link_tracking(): void
	{
		$this->linktracking = true;
	}

	function stop_link_tracking(): void
	{
		$this->linktracking = false;
	}

	function link_tracking(): bool
	{
		return $this->linktracking;
	}

	/**
	 * Write link tables for //$from_page_id// to database
	 *
	 * @param int $from_page_id The id of the page whose links are written.
	 */
	function write_link_table(int $from_page_id): void
	{
		// delete related old links in table
		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'page_link ' .
			'WHERE from_page_id = ' . (int) $from_page_id);

		// page link
		$link_table = $this->linktable[LINK_PAGE] ?? [];

		if ($link_table)
		{
			$query = '';

			foreach ($link_table as $to_tag)
			{
				$query .= '(' .
						(int) $from_page_id . ', ' .
						(int) $this->get_page_id((string) $to_tag) . ', ' .
						$this->db->q((string) $to_tag) . '),';
			}

			$this->db->sql_query(
				'INSERT INTO ' . $this->prefix . 'page_link ' .
					'(	from_page_id,
						to_page_id,
						to_tag) ' .
				'VALUES ' . mb_rtrim($query, ','));
		}

		// delete page related old file links in table
		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'file_link ' .
			'WHERE page_id = ' . (int) $from_page_id);

		// file link
		$file_table = $this->linktable[LINK_FILE] ?? [];

		if ($file_table)
		{
			$query = '';

			foreach (array_keys($file_table) as $file_id) // index == value, BTW
			{
				$query .= '(	' . (int) $from_page_id . ',
								' . (int) $file_id . '),';
			}

			$this->db->sql_query(
				'INSERT INTO ' . $this->prefix . 'file_link ' .
					'(page_id, file_id) ' .
				'VALUES ' . mb_rtrim($query, ','));
		}

		// delete page related old external links in table
		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'external_link ' .
			'WHERE page_id = ' . (int) $from_page_id);

		// external link
		$external_table = $this->linktable[LINK_EXTERNAL] ?? [];

		if ($external_table)
		{
			$query = '';

			foreach ($external_table as $link)
			{
				if (filter_var($link, FILTER_VALIDATE_URL))
				{
					$query .= '(	' . (int) $from_page_id . ',
									' . $this->db->q((string) $link) . '),';
				}
			}

			if ($query)
			{
				$this->db->sql_query(
					'INSERT INTO ' . $this->prefix . 'external_link ' .
						'(page_id, link) ' .
					'VALUES ' . mb_rtrim($query, ','));
			}
		}
	}

	/**
	 * Write the links of a body into the tables of the links of a page.
	 *
	 * The core renders the body of the page again, so that it knows the
	 * links that the body holds. The tables of the links belong to the
	 * core: the caller only tells the core which body has changed.
	 *
	 * @param int         $page_id The id of the page whose links are written.
	 * @param string|null $body_r  The rendered body of the page.
	 */
	function update_link_table(int $page_id, ?string $body_r): void
	{
		if (!$page_id)
		{
			return;
		}

		// The body of the page was not rendered: the core does not know the
		// links of the page and must not forget the links that it knows.
		if ($body_r === null)
		{
			return;
		}

		// now we render it internally, so we can write the updated link tables.
		if (isset($this->linktable))
		{
			$this->format($body_r, 'post_wacko');
		}
		else
		{
			$this->linktable = [];
			$this->start_link_tracking();
			$this->track_breadcrumbs((string) $this->tag);
			$this->format($body_r, 'post_wacko');
			$this->stop_link_tracking();
			$this->write_link_table($page_id); // the only call!
			// The link table of the page is done: the core does not track
			// the links any more (the property is empty, not undefined:
			// a class that extends the core may hook it).
			$this->linktable = null;
		}
	}

	/**
	 * Track the parents of a page for the preload functions.
	 *
	 * @param string $tag The name of the page.
	 */
	function track_breadcrumbs(string $tag): void
	{
		if (!$tag)
		{
			return;
		}

		$page = '';

		foreach (explode('/', $tag) as $n => $step)
		{
			if ($n > 0)
			{
				$page .= '/';
			}

			$page .= $step;

			if ($page !== $tag)
			{
				$this->track_link($page, LINK_PAGE);
			}
		}
	}

	// INTERWIKI STUFF
	function get_inter_wiki_url(string $name, string $tag): ?string
	{
		// cache interwiki data in _SESSION
		$inter_wiki = &$this->sess->interwiki_conf;

		if (!isset($inter_wiki))
		{
			$inter_wiki = [];

			if ($lines = file(Ut::file_path(CONFIG_DIR, 'interwiki.conf')))
			{
				foreach ($lines as $line)
				{
					if (($line = trim($line)) && !ctype_punct($line[0]))
					{
						$parts = preg_split('/\s+/', $line) ?: [];

						if (count($parts) >= 2)
						{
							$inter_wiki[mb_strtolower($parts[0])] = $parts[1];
						}
					}
				}
			}
		}

		if ($url = @$inter_wiki[mb_strtolower($name)])
		{
			// xhtmlisation
			$url = str_replace('&', '&amp;', $url);

			// tls'ing internal links
			if ($this->db->tls)
			{
				if (isset($this->db->open_url) && str_contains($url, $this->db->open_url))
				{
					$url = str_replace($this->db->open_url, $this->db->base_url, $url);
				}
			}

			if (str_contains($url, $this->db->base_url))
			{
				$sub = mb_substr($url, mb_strlen($this->db->base_url));
				$url = $this->db->base_url . $sub;
			}

			// tagging
			if (str_contains($url, '%s'))
			{
				return str_replace('%s', $tag, $url);
			}
			else
			{
				return $url . $tag;
			}
		}

		// the wiki of the interwiki is not known
		return null;
	}

	// FORMS
	/**
	 * Open a form of the wiki.
	 *
	 * @param string		$form_name	The name of the form.
	 * @param array<string, mixed>	$parameter	The named parameters of the form: page_method,
	 *								form_method, form_token, tag, form_more,
	 *								href_param and persist_params.
	 *
	 * @return string		The opening tag of the form.
	 */
	function form_open(string $form_name = '', array $parameter = []): string
	{
		// The named parameters of the form: the caller names them, the
		// core does not guess them.
		$page_method	= Ut::text(($parameter['page_method'] ?? ''));
		$form_method	= Ut::text(($parameter['form_method'] ?? 'post'));
		$form_token		= $parameter['form_token'] ?? -1;
		$tag			= Ut::text(($parameter['tag'] ?? ''));
		$form_more		= Ut::text(($parameter['form_more'] ?? ''));
		$href_param		= is_array($parameter['href_param'] ?? null)
			? $parameter['href_param']
			: Ut::text(($parameter['href_param'] ?? ''));
		$persist_params	= (bool) ($parameter['persist_params'] ?? false);

		if ($form_token === -1)
		{
			$form_token = ($form_method == 'post');
		}

		// new page it is
		$add = (@$_GET['add'] || @$_POST['add']);

		$result	=
			'<form ' .
				'action="' .	$this->href($page_method, $tag, $href_param, $add) . '" ' .
				'method="' .	$form_method . '" ' .
				'name="' .		($form_name ?: '') . '" ' .
				$form_more .
			">\n";

		if ($form_method === 'get' && $persist_params && is_array($href_param))
		{
			foreach ($href_param as $key => $val)
			{
				$result .= '<input type="hidden" name="' . Ut::html($key) . '" value="' . Ut::html(Ut::text($val)) . '">' . "\n";
			}
		}

		if (!($this->db->rewrite_mode))
		{
			$result .= '<input type="hidden" name="page" value="' . $this->mini_href($page_method, $tag, $add) . '">' . "\n";
		}

		// add form token
		if ($form_token)
		{
			// do not cache pages with nonces!
			$this->http->no_cache(false);

			// we enforce a minimum value of 30 seconds
			$nonce = $this->sess->create_nonce($form_name, max(30, $this->db->form_token_time));

			$result .=
				'<input type="hidden" name="_nonce" value="' . $nonce . '">' . "\n" .
				'<input type="hidden" name="_action" value="' . $form_name . '">' . "\n";
		}

		return $result;
	}

	function form_close(): string
	{
		return "</form>\n";
	}

	function validate_post_token(?string $tag = null): bool
	{
		if ($_POST
			&& !$this->sess->verify_nonce(Ut::text(@$_POST['_action']), Ut::nullable_text(@$_POST['_nonce'])))
		{
			$form_name	= Ut::text(($_POST['_action'] ?? ''));
			$used_tag	= $tag ? ' -> <code>' . $tag . '</code>' : '';
			$_POST		= [];
			$_REQUEST	= $_GET;

			$this->set_message($this->_t('FormInvalid'), 'error');
			$this->log(1, Ut::perc_replace(
				$this->_t('LogInvalidFormToken', SYSTEM_LANG),
				'<code>' . $form_name . '</code>' . $used_tag));

			return false;
		}

		return true;
	}

	// REFERRERS
	function log_referrer(): void
	{
		$se = 'https://www.google.';
		$ref = Ut::text($_SERVER['HTTP_REFERER'] ?? '');

		if ($this->page
			&& $ref
			&& !$this->bad_words($ref)
			&& (stripos($ref, $se) === false) // cast away pointless www.google.[]
			&& filter_var($ref, FILTER_VALIDATE_URL))
		{
			$heads		= ['https://', 'http://'];
			$headless	= str_replace($heads, '', $ref);

			if ($ref !== $headless) // if protocol known..
			{
				$we = mb_rtrim(str_replace($heads, '', $this->db->base_url), '/');

				if (strncasecmp($headless, $we, strlen($we))) // if not from ourselves..
				{
					#$ua	= $_SERVER['HTTP_USER_AGENT'] ?? null;

					$this->db->sql_query(
						'INSERT INTO ' . $this->prefix . 'referrer (' .
							'page_id, ' .
							'referrer, ' .
							#"ip, " .
							#"user_agent, " .
							'referrer_time)' .
						'VALUES (' .
							Ut::integer($this->page['page_id']) . ', ' .
							$this->db->q(Ut::nullable_text($ref)) . ', ' .
							#$this->db->q($this->get_user_ip()) . ', ' .
							#$this->db->q($ua) . ', ' .
							$this->db->utc_dt() . ')'
						);
				}
			}
		}
	}

	/**
	* Loads all referrers to this page from DB
	* @param list<int>|null $page_ids
	*
	* @return list<array<string, mixed>>|null	Array of (referer, num)
	*/
	function load_referrers(?array $page_ids = null): ?array
	{
		return $this->db->load_all(
			'SELECT ' .
			(!is_null($page_ids)
				? 'page_id, referrer, count(referrer) AS num '
				: 'referrer, count(referrer) AS num ') .
			'FROM ' . $this->prefix . 'referrer ' .
			(!is_null($page_ids)
				? 'WHERE page_id IN (' . $this->ids_string($page_ids) . ') '
				: '') .
			'GROUP BY ' .
				(!is_null($page_ids)
				? 'page_id, referrer '
				: 'referrer ') .
			'ORDER BY num DESC');
	}

	// PLUGINS
	// variables prefixed by __ to not mess with argument extraction from $vars
	/**
	 * Include a file of the wiki and return its output.
	 *
	 * @param string						$__filename	The name of the file.
	 * @param string						$__notfound	The message that is shown when the file is not there.
	 * @param array<string, mixed>|string	$__vars		The variables of the file.
	 * @param string						$__path		The path of the file.
	 *
	 * @return string|false	The output of the file, false when the file is not there.
	 */
	function include_buffered(string $__filename, string $__notfound = '', array|string $__vars = '', string $__path = ''): string|false
	{
		foreach (($__path ? explode(':', $__path) : ['']) as $__dir)
		{
			$__pathname = Ut::file_path($__dir, $__filename);

			if ($__pathname !== '' && @file_exists($__pathname))
			{
				// Keep the prospective template path in the legacy include
				// scope. It intentionally blocks an extracted "__tpl" value,
				// while "__template" remains available to companion files.
				$__tpl = pathinfo($__pathname);
				$__tpl = Ut::file_path($__tpl['dirname'], 'template', $__tpl['filename'] . '.tpl'); // STS magic string

				if (@file_exists($__tpl))
				{
					$tpl = \Templatest\Templatest::read($__tpl, CACHE_TEMPLATE_DIR);

					// pull
					$tpl->pull('_t',		function ($block, $loc, $str)						{ return $this->_t(Ut::text($str)); });
					$tpl->pull('db',		function ($block, $loc, $str)						{ return $this->db[$str]; });
					$tpl->pull('format_t',	function ($block, $loc, $str)						{ return $this->format_t(Ut::text($str)); });
					$tpl->pull('href',		function ($block, $loc, $method = '', $param = '')	{ return $this->href(Ut::text($method), '', is_array($param) ? $param : Ut::nullable_text($param)); });
					$tpl->pull('csrf',
						function ($block, $loc, $action)
						{
							// do not cache pages with nonces!
							$this->http->no_cache(false);

							// we enforce a minimum value of 30 seconds
							$nonce = $this->sess->create_nonce(Ut::text($action), max(30, $this->db->form_token_time));

							return
								'<input type="hidden" name="_nonce" value="' . Ut::text($nonce) . '">' . "\n" .
								'<input type="hidden" name="_action" value="' . Ut::text($action) . '">' . "\n";
						});

					// filter
					$tpl->filter('_t',				function ($str)						{ return $this->_t(Ut::text($str)); });
					$tpl->filter('hide_page',
						function ($value)
						{
							// for generating method GET forms
							if (preg_match('#\?page=([^&]+)#', Ut::text($value), $match))
							{
								return '<input type="hidden" name="page" value="' . $match[1] . '">';
							}
						});
					$tpl->filter('number_format',	function ($value, $decimal = 0)		{
								$number = is_int($value) || is_float($value) ? $value : Ut::integer($value);
								return $this->number_format($number, Ut::integer($decimal));
							});
					$tpl->filter('time_format',		function ($value)					{ return $this->sql_time_format(Ut::text($value)); });
				}

				if (is_array($__vars))
				{
					extract($__vars, EXTR_SKIP);
				}

				// include_tail is for extensions to use for closing markup tags, i.e. if return'ing early
				$include_tail = '';
				$this->begin_include_buffer();
				ob_start();
				$buffer_level = ob_get_level();

				try {
					$returned = include $__pathname;

					if (isset($tpl) && $tpl instanceof \Stringable)
					{
						$output = $tpl->__toString();

						// PHP string truthiness is significant here: an empty
						// buffer and the complete string "0" are both dropped.
						if ($spare = ob_get_contents())
						{
							trigger_error('templated ' . $__pathname . ' also produce echo-output', E_USER_WARNING);
							$output .= $spare;
						}
					}
					else
					{
						echo $include_tail;

						// A script that returns its result does not need the
						// output buffer: the result is already in memory and
						// reading the buffer would copy it a second time. The
						// buffer is only read when the script wrote something
						// of its own or when it left a buffer behind.
						if (ob_get_level() === $buffer_level
							&& ob_get_length() === 0
							&& is_string($returned))
						{
							$output = $returned;
						}
						else
						{
							$output = ob_get_contents();
						}
					}

					return $output;
				}
				finally {
					// Never leave a formatter/action buffer behind when an
					// included file throws. Repeated leaked buffers otherwise
					// retain every partial response in memory.
					$this->end_include_buffer();
				}
			}
		}

		if ($__notfound)
		{
			return $this->show_message($__notfound, 'error', false) ?? '';
		}
		else
		{
			return false;
		}
	}

	/**
	 * Track a legacy include buffer without adding a local to its extraction
	 * scope.
	 */
	private function begin_include_buffer(): void
	{
		$this->include_buffer_levels[] = ob_get_level();
	}

	/**
	 * Close buffers leaked by an included file and restore the previous level.
	 */
	private function end_include_buffer(): void
	{
		if (!$this->include_buffer_levels)
		{
			return;
		}

		$buffer_level = array_pop($this->include_buffer_levels);

		while (ob_get_level() > $buffer_level)
		{
			@ob_end_clean();
		}
	}


	/**
	 * Return true when a subclass replaces one of the legacy public methods.
	 */
	private function legacy_method_overridden(string $__method): bool
	{
		return (new ReflectionMethod($this, $__method))->getDeclaringClass()->getName() !== self::class;
	}

	/**
	 * Return whether the packaged post_wacko wrapper is unchanged.
	 */
	private function canonical_post_wacko_formatter(): bool
	{
		if ($this->canonical_post_wacko_formatter_cache !== null)
		{
			return $this->canonical_post_wacko_formatter_cache;
		}

		$file = Ut::file_path(FORMATTER_DIR, 'post_wacko.php');

		if (!is_file($file))
		{
			return $this->canonical_post_wacko_formatter_cache = false;
		}

		$hash = hash_file('sha256', $file);

		return $this->canonical_post_wacko_formatter_cache =
			is_string($hash) && hash_equals(self::POST_WACKO_FORMATTER_SHA256, $hash);
	}

	function theme_template(string $section, string $mod = ''): string
	{
		$theme_path		= Ut::file_path(THEME_DIR, $this->db->theme, 'appearance');
		$error			= $this->_t('ThemeCorrupt') . ': ' . $this->db->theme;

		return $this->include_buffered($section . $mod . '.php', $error, '', $theme_path) ?: '';
	}

	// help action wrapper
	function help(string $info, string $action): string
	{
		return $this->action('help', ['info' => $info, 'action' => $action]);
	}

	/**
	* Invokes Action and returns its output.
	*
	* @param string		$action					Action name
	* @param array<string, mixed>	$params		Action parameters
	* @param bool		$link_tracking			If value is TRUE then all links in the action will be tracked in the links_* tables.
	* 											Optional, default value is FALSE.
	* @return string	Result of action
	*/
	function action(string $action, array $params = [], bool $link_tracking = false): string
	{
		// remove invalid characters
		$action		= preg_replace('/[^' . self::PATTERN['ACTION'] . ']/u', '', $action) ?? '';
		$action		= mb_strtolower(trim($action));
		$error		= '<em>' . $this->_t('UnknownAction') . ' <code>' . $action . '</code></em>';

		if (!$link_tracking)
		{
			$this->stop_link_tracking();
		}

		$result = $this->include_buffered($action . '.php', $error, $params, ACTION_DIR);

		$this->start_link_tracking();
		$this->http->no_cache();

		return $result === false ? '' : $result;
	}

	function method(string $method): string
	{
		$handler = Ut::text($this->page['handler'] ?? '');

		if (!$handler)
		{
			$handler = 'page';
		}

		$method_location	= Ut::file_path($handler, $method . '.php');
		$error				= '<em>' . $this->_t('UnknownMethod') . ' <code>' . $method_location . '</code></em>';

		$result				= $this->include_buffered($method_location, $error, '', HANDLER_DIR);

		if ($result === false)
		{
			$result = '';
		}

		return (!strncmp($result, ADD_NO_DIV, strlen(ADD_NO_DIV)))
			? mb_substr($result, strlen(ADD_NO_DIV))
			: '<div id="' . Ut::text($handler) . '">' . Ut::text($result) . "</div>\n";
	}

	/**
	 * Render one complete page response.
	 *
	 * The core uses PHP's conventional output buffer. Keep the established
	 * method -> header -> footer execution order while publishing the normal
	 * header -> method -> footer wire order.
	 */
	private function render_page_response(string $mode): void
	{
		$context_level = ++$this->current_context;
		$had_context = array_key_exists($context_level, $this->context);
		$previous_context = $had_context ? $this->context[$context_level] : null;
		$this->context[$context_level] = (string) $this->tag;

		try {
			$data = $this->method($this->method);
		}
		finally {
			if ($had_context)
			{
				$this->context[$context_level] = $previous_context;
			}
			else
			{
				unset($this->context[$context_level]);
			}

			$this->current_context--;
		}

		$header = $this->theme_template('header', $mode);
		$footer = $this->theme_template('footer', $mode);

		echo $header;
		echo $data;
		echo $footer;
	}
	/**
	 * Render a text with a formatter of the wiki.
	 *
	 * @param string					$text		The text that is rendered.
	 * @param string					$formatter	The name of the formatter.
	 * @param array<int|string, mixed>	$options	The options of the formatter.
	 *
	 * @return string				The rendered text.
	 */
	// wrapper for the next method
	function format(string $text, string $formatter = 'wiki', array $options = []): string
	{
		return $this->_format($text, $formatter, $options);
	}

	/**
	 * Render a text with a formatter of the wiki.
	 *
	 * @param string					$text		The text that is rendered.
	 * @param string					$formatter	The name of the formatter.
	 * @param array<int|string, mixed>	$options	The options of the formatter.
	 *
	 * @return string				The rendered text.
	 */
	function _format(string $text, string $formatter, array &$options): string
	{
		// remove invalid characters
		$formatter	= preg_replace('/[^' . self::PATTERN['FORMATTER'] . ']/u', '', $formatter) ?? '';
		$formatter	= mb_strtolower(trim($formatter));
		$error		= '<em>' . Ut::perc_replace($this->_t('FormatterNotFound'), '<code>' . $formatter . '</code>') . '</em>';

		// Post-processing is used for every stored page/comment body. Resolve
		// it directly so the formatter does not copy the complete result
		// through an output buffer and ob_get_contents().
		if ($formatter === 'post_wacko'
			&& !$this->legacy_method_overridden('include_buffered')
			&& $this->canonical_post_wacko_formatter())
		{
			$parser = new PostWacko(new WackoFormatterHost($this), $options);

			return $parser->format(
				$text,
				(bool) ($options['strip_marker'] ?? false)
			);
		}

		$text		= $this->include_buffered(Ut::file_path(FORMATTER_DIR, $formatter . '.php'), $error, compact('text', 'options'));

		if ($text === false)
		{
			$text = '';
		}

		if ($formatter == 'wacko' && $this->db->typografica)
		{
			$text = $this->include_buffered(Ut::file_path(FORMATTER_DIR, 'typografica.php'), $error, compact('text'));
		}

		return $text === false ? '' : $text;
	}

	/**
	 * compile body
	 *
	 * renders body with [wacko|...] formatter
	 *
	 * @param string	$body
	 * @param int		$page_id
	 * @param bool		$paragrafica	disable paragrafica for comments and include action
	 * @param bool		$store			stores rendered body in database
	 *
	 * @return string|null
	 */
	function compile_body(string $body, int $page_id = 0, bool $paragrafica = false, bool $store = false): ?string
	{
		if (!$body)
		{
			return null;
		}

		$restore_page_id = $this->set_formatter_context($page_id);

		// build html body
		$body_r		= $this->format($body, 'wacko');
		$body_toc	= '';

		// build toc
		if ($this->db->paragrafica && $paragrafica)
		{
			$body_r		= $this->format($body_r, 'paragrafica');
			$body_toc	= $this->body_toc;
		}
		else
		{
			// remove obsolete <ignore> tags
			$body_r = str_replace(['<ignore>', '</ignore>'], '', $body_r);
		}

		// store to DB ($this->page['latest'] != 0)
		if ($store && $page_id)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'page SET ' .
					'body_r		= ' . $this->db->q($body_r) . ', ' .
					'body_toc	= ' . $this->db->q($body_toc) . ' ' .
				'WHERE page_id = ' . (int) $page_id . ' ' .
				$this->db->limit());
		}

		$this->reset_formatter_context($restore_page_id);

		return $body_r;
	}

	/**
	 * Set formatter context
	 *
	 * When compiling a body for a specific page (e.g. a comment body,
	 * or during bulk resync), pass the actual page_id explicitly to
	 * the formatter so header anchors and TOC entries are scoped to
	 * that page, not to the currently active page (which would be the
	 * parent page for comments, or the admin page during resync).
	 *
	 * @param int|NULL $page_id
	 * @return int|NULL
	 */
	function set_formatter_context(?int $page_id): ?int
	{
		$previous_page_id = $this->formatter_page_id ?? null;

		if ($page_id)
		{
			$this->formatter_page_id = $page_id;
		}

		return $previous_page_id;
	}

	// restore previous formatter context
	function reset_formatter_context(?int $page_id): void
	{
		if ($page_id !== null)
		{
			$this->formatter_page_id = $page_id;
		}
		else
		{
			// The property is declared, it must not be removed: the action
			// of the table of contents reads it without a check.
			$this->formatter_page_id = null;
		}
	}

	// SECTIONS

	/**
	 * Parses wikitext into sections, and either pull or replace some particular section's text.
	 *
	 * External callers should use the get_section and replace_section methods.
	 *
	 * Extracts body sections and optionaly merges all nested sections with the selected section.
	 * The section number 0 pulls the text before the first heading; other numbers will
	 * pull the given section along with its lower-level subsections.
	 *
	 * Section 0 is always considered to exist, even if it only contains the empty
	 * string.
	 *
	 * @param string		$body			wikitext
	 * @param int			$section_id		section number
	 * @param string		$mode			'get' or 'replace'
	 * @param array<string, mixed>|false	$new_section	replacement array with [title, body] for section data
	 *
	 * @return array<string, mixed>|array<int, array<string, mixed>>|null	The section that the
	 * 																							caller asks for, or the sections
	 * 																							of the body.
	 */
	function extract_sections(string $body, int $section_id, string $mode, array|false $new_section = false): ?array
	{
		/**
		 * [0] start
		 * -----------------
		 * [1] === (header level)
		 * [2] title
		 * [3] === (closing delimiter)
		 * [4] body
		 * -----------------
		 * ...
		 */
		// h2 - h6, syntax accepts also only two == closing signs
		// adds dummy \n before $body for regex to ensure section 0 before the first heading, strips it afterwards;
		// \n? would break matches with the delimiter inside the text itself
		$_body = preg_split(
			'/\n[ \t]*(?<hdr_delim>={3,7})(?![=])(?<hdr_text>[^\n]*?)(?<![=])(?<hdr_close>={2,7})(?![=])(?=[ \t]*(?:\r?\n|$))/u',
			"\n" . $body,
			0,
			PREG_SPLIT_DELIM_CAPTURE
		) ?: [];

		# Ut::debug_print_r($_body);
		$s = 0;	// section_id
		$n = 0;
		$p = [];	// the sections of the body

		foreach ($_body as $i => $value)
		{
			if ($i == 0)
			{
				$p[] = [
					'h'		=> 0,
					'body'	=> preg_replace("/^\n/", '', $value),	// strip dummy \n
					'title'	=> '',
				];
			}
			else
			{
				// a new section after every fourth loop
				if ($n % 4 == 0)
				{
					$s++;
				}

				$name = match($n % 4){
					0 => 'h',
					1 => 'title',
					2 => 'close',
					3 => 'body',
				};

				$p[$s][$name]	= $value;

				$n++;
			}
		}

		unset($_body);

		// get body section with nested sections (smaller headers)
		$__body = [];

		// The level of the section of the caller: the level of a section that
		// is deeper than the section of the caller is compared with it.
		$h_level = 0;

		foreach ($p as $sec => $value)
		{
			if ($sec < $section_id)
			{
				continue;
			}

			if ($sec == $section_id)
			{
				// get section level (smaller value means bigger header)
				$h_level	= substr_count((string) $value['h'], '=');
				$__body[]	= $value['body'];
			}
			else if ($h_level < substr_count((string) $value['h'], '='))
			{
				// merge nested sections
				if (!$new_section)
				{
					// the original closing delimiter is restored, it need not be
					// as long as the opening one
					$__body[]	= "\n" . $value['h'] . $value['title'] . $value['close'];
					$__body[]	= $value['body'];
				}

				unset($p[$sec]);
			}
			else
			{
				break;
			}
		}

		// The body does not have the section that the caller asks for: the
		// core must not build a section that does not exist. The caller
		// (the handler of the edit) reads the level of the section, it would
		// read a field that is not there.
		if (!isset($p[$section_id]))
		{
			return null;
		}

		if ($mode === 'replace' && $new_section)
		{
			// replace section
			$p[$section_id] = [
				'h'		=> $p[$section_id]['h'],
				'title'	=> $new_section['title'],
				'close'	=> $p[$section_id]['close'] ?? '',
				'body'	=> "\n" . Ut::text($new_section['body']),
			];
		}
		else
		{
			// merge selected section with nested sections
			$p[$section_id]['body'] = implode('', $__body);
		}

		// pull section
		if ($mode === 'get')
		{
			return $p[$section_id];
		}

		return $p;
	}

	/**
	 * Merges sections to wikitext
	 *
	 * Section number 0 contains the text before the first heading.
	 *
	 * @param array<int, array<string, mixed>>	$sections	array with section data [level, title, body]
	 *
	 * @return string					wikitext body
	 */
	function merge_sections(array $sections): string
	{
		$body	= [];

		foreach ($sections as $i => $section)
		{
			// set original line break
			// for first header, if section 0 is empty, there is none
			$nl = ($i == 1 && $sections[0]['body'] == '' ? '' : "\n");

			if ($section['title'])
			{
				$body[] = $nl . Ut::text($section['h']) . Ut::text($section['title']) . Ut::text($section['h']);
			}

			$body[] = Ut::text($section['body']);
		}

		unset($sections);

		return implode('', $body);
	}

	/**
	 * Returns the text of a section, specified by a number ($section_id).
	 * A section is text under a heading like == Heading ==, or
	 * the first section before any such heading (section 0).
	 *
	 * If a section contains subsections, these are also returned.
	 *
	 * @param string	$body			Wikitext to look in
	 * @param int		$section_id		Section identifier
	 *
	 * @return array{h: int|string, title: string, close?: string, body: string}|null	The section with [level, title, body] of the requested section.
	 */
	function get_section(string $body, int $section_id): ?array
	{
		/**
		 * The mode 'get' answers with the section itself, not with the list of
		 * the sections of the body.
		 *
		 * @var array{h: int|string, title: string, close?: string, body: string}|null $section
		 */
		$section = $this->extract_sections($body, $section_id, 'get');

		return $section;
	}

	/**
	 * Replace a section of a body with a new one.
	 *
	 * @param string					$body		The body of the page.
	 * @param int					$section_id	The number of the section.
	 * @param array<string, mixed>|false	$new_section	The new section: the title and the body.
	 *
	 * @return string					The body with the new section.
	 */
	function replace_section(string $body, int $section_id, array|false $new_section): string
	{
		/**
		 * The mode 'replace' answers with the sections of the body.
		 *
		 * @var array<int, array<string, mixed>>|null $sections
		 */
		$sections = $this->extract_sections(
			$body,
			$section_id,
			'replace',
			$new_section);

		if ($sections === null)
		{
			// The body does not have the section: the body stays as it is.
			return $body;
		}

		return $this->merge_sections($sections);
	}

	// GROUPS
	/**
	 * The row of a group of the wiki.
	 *
	 * @param string	$group_name	The name of the group.
	 * @param int		$group_id	The id of the group.
	 *
	 * @return array<string, mixed>|null	The row of the group.
	 */
	function load_usergroup(string $group_name, int $group_id = 0): ?array
	{
		return $this->db->load_single(
			'SELECT g.group_id, g.group_name, g.description, g.moderator_id, g.created, g.is_system, g.open, g.active, u.user_name AS moderator ' .
			'FROM ' . $this->prefix . 'usergroup g ' .
				'LEFT JOIN ' . $this->prefix . 'user u ON (g.moderator_id = u.user_id) ' .
			'WHERE ' . ( $group_id
				? 'g.group_id		= ' . (int) $group_id . ' '
				: 'g.group_name		= ' . $this->db->q($group_name) . ' ') .
			'LIMIT 1');
	}

	// USERS
	// check whether defined username is already registered.
	function user_name_exists(string $user_name): bool
	{
		if ($user_name == '')
		{
			return false;
		}

		// checking for identical name (case-insensitive, not BINARY)
		if ($this->db->load_single(
			'SELECT user_id ' .
			'FROM ' . $this->prefix . 'user ' .
			'WHERE user_name = ' . $this->db->q($user_name) . ' ' .
			'LIMIT 1'))
		{
			return true;
		}
		else
		{
			return false;
		}
	}

	// check whether email is already registered as one of user's email
	function email_exists(string $email): bool
	{
		return (bool) $this->db->load_single(
			'SELECT user_id ' .
			'FROM ' . $this->prefix . 'user ' .
			'WHERE email = ' . $this->db->q($email) . ' ' .
			'LIMIT 1');
	}

	/**
	 * Loads user data
	 *
	 * @param string $user_name
	 * @param int $user_id
	 *
	 * @return array<string, mixed>|null
	 */
	function load_user(string $user_name, int $user_id = 0): ?array
	{
		return $this->db->load_single(
			'SELECT
				u.user_id, u.user_name, u.real_name, u.password, u.email, u.account_status, u.account_type,
				u.enabled, u.signup_time, u.change_password, u.user_ip, u.email_confirm, u.last_visit,
				u.last_mark, u.login_count, u.password_request_count, u.failed_login_count, u.total_pages,
				u.total_revisions, u.total_comments, u.total_uploads,
				s.doubleclick_edit, s.show_comments, s.list_count, s.menu_items, s.user_lang, s.show_spaces, s.theme,
				s.autocomplete, s.numerate_links, s.diff_mode, s.notify_minor_edit, s.notify_page, s.notify_comment, s.dont_redirect,
				s.send_watchmail, s.show_files, s.allow_intercom, s.allow_massemail, s.hide_lastsession, s.validate_ip, s.wikiedit_toolbar,
				s.editor_height, s.autosave_draft, s.color_scheme, s.syntax_highlighting, s.live_preview, s.zenmode, s.widescreen_mode,
				s.noid_pubs, s.session_length, s.timezone, s.date_preference, s.sorting_comments, s.comments_offset,
				s.sticky_rails, s.sticky_rail_mode, s.sticky_toc, s.sticky_tree, s.sticky_toc_neighbours, s.sticky_toc_comments,
				s.sticky_tree_parent, s.sticky_tree_siblings, s.sticky_tree_children, s.sticky_tree_ancestors ' .
			'FROM ' . $this->prefix . 'user u ' .
				'LEFT JOIN ' . $this->prefix . 'user_setting s ON (u.user_id = s.user_id) ' .
			'WHERE ' . ($user_id
					? 'u.user_id		= ' . (int) $user_id . ' '
					: 'u.user_name		= ' . $this->db->q($user_name) . ' ') .
				'AND u.account_type = 0 ' .
			'LIMIT 1');
	}

	function get_user_name(): ?string
	{
		$user_name = $this->get_user_setting('user_name');

		return is_string($user_name) ? $user_name : null;
	}

	// anonymize user IP address
	function get_user_ip(): string
	{
		if ($this->db->anonymize_ip)
		{
			return '0.0.0.0';
		}
		else
		{
			return $this->http->ip;
		}
	}

	// extract user data from the session array
	/**
	 * The row of the visitor of the request.
	 *
	 * @return array<string, mixed>|null	The row of the visitor, null when nobody is logged in.
	 */
	function get_user(): ?array
	{
		return $this->sess->user_profile ?? null;
	}

	// insert user data into the session array
	/**
	 * Remember the visitor of the request in the session.
	 *
	 * @param array<string, mixed>	$user	The row of the visitor.
	 */
	function set_user(array $user): void
	{
		$this->sess->user_profile = $user;

		$this->set_user_setting('ip', $this->http->ip);

		$this->user_lang		= $this->get_user_language();
		$this->user_lang_dir	= static::get_direction($this->user_lang);
		$this->set_language($this->user_lang, true);

		$this->set_menu(MENU_USER);
	}

	// extract specific element from user session array
	/**
	 * The setting of the visitor of the request.
	 *
	 * The profile of the visitor is not in the session when nobody is logged
	 * in: the read of the session must not warn then, the guest has no
	 * settings of their own.
	 *
	 * @param string	$setting	The name of the setting.
	 * @param bool		$guest		Whether the setting belongs to the guest of the wiki.
	 *
	 * @return mixed	The value of the setting, null when the visitor has none.
	 */
	function get_user_setting(string $setting, bool $guest = false): mixed
	{
		$profile = $guest ? ($this->sess->guest_profile ?? null) : ($this->sess->user_profile ?? null);

		return is_array($profile) ? ($profile[$setting] ?? null) : null;
	}

	/**
	 * The colour scheme of the visitor of the request.
	 *
	 * The setting of the visitor when the visitor has one, the setting of the
	 * wiki otherwise. The modes are the ones of the settings: 0 = automatic,
	 * 1 = light, 2 = dark.
	 *
	 * @return string	'auto', 'light' or 'dark'.
	 */
	function color_scheme(): string
	{
		$color_scheme = Ut::integer(($this->get_user_setting('color_scheme') ?? $this->db->color_scheme ?? 0));

		return match ($color_scheme) {
			1		=> 'light',
			2		=> 'dark',
			default	=> 'auto',
		};
	}

	// set/update specific element of user session array
	// !!! BE CAREFUL NOT TO SAVE GUEST VALUES UNDER REGISTERED USER ARRAY !!!
	// this poses a potential security threat
	function set_user_setting(string $setting, mixed $value, bool $guest = false): void
	{
		if ($guest)
		{
			$this->sess->guest_profile[$setting] = $value;
		}
		else if (@$this->sess->user_profile)
		{
			$this->sess->user_profile[$setting] = $value;
		}
	}

	/**
	 * Write the mark of the visitor into the row of the visitor.
	 *
	 * @param array<string, mixed>	$user	The row of the visitor.
	 *
	 * @return bool	Whether the mark was written.
	 */
	function update_last_mark(array $user): bool
	{
		if ($user['user_id'])
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'user SET ' .
					'last_mark = ' . $this->db->utc_dt() . ' ' .
				'WHERE user_id = ' . Ut::integer($user['user_id']) . ' ' .
				$this->db->limit());

			return true;
		}

		return false;
	}

	/**
	 * Mark the comments of the visitor as read.
	 *
	 * @param array<string, mixed>|null	$user	The row of the visitor.
	 */
	function mark_read(?array &$user): void
	{
		if (isset($_GET['markread']) && $user)
		{
			$this->update_last_mark($user);

			// requires UTC timestamps
			$tz = date_default_timezone_get();
			date_default_timezone_set('UTC');

			$this->set_user_setting('last_mark', date('Y-m-d H:i:s', time()));

			date_default_timezone_set($tz);

			// return updated user settings
			$user = $this->get_user();
		}
	}

	function get_list_count(int $max): int
	{
		$setting = $this->get_user_setting('list_count');
		$user_max = Ut::integer($setting ?? $this->db->list_count);

		$user_max = match(true)
		{
			$user_max <= 0		=> 10,
			$user_max > 100		=> 100,
			default				=> $user_max,
		};

		if ($max <= 0 || $max > $user_max)
		{
			$max = $user_max;
		}

		return $max;
	}

	/*
	 * auth token workshop
	 * https://paragonie.com/blog/2015/04/secure-authentication-php-with-long-term-persistence,
	 * re "Proactively Secure Long-Term User Authentication"
	 */
	/**
	 * Remember the visitor of the request with a token.
	 *
	 * @param array<string, mixed>	$user	The row of the visitor.
	 */
	function create_auth_token(array $user): void
	{
		// The row of the user may not hold the setting of the session (the
		// wiki reads it with a join that may find nothing): the core must
		// not warn about a key that is not there.
		$session_length	= Ut::integer($user['session_length'] ?? 0);
		$session_days	= $session_length > 0 ? $session_length : Ut::integer($this->db->session_length);
		$selector		= Ut::http64_encode(Ut::random_bytes(9));
		$authenticator	= Ut::random_bytes(33);
		$token_expires	= $this->db->date(time() + $session_days * DAYSECS);

		$this->sess->set_cookie(AUTH_TOKEN, $selector . Ut::http64_encode($authenticator), $session_days);

		$this->db->sql_query(
			'INSERT INTO ' . $this->prefix . 'auth_token (' .
				'selector, ' .
				'token, ' .
				'user_id, ' .
				'token_expires)' .
			'VALUES (' .
				$this->db->q($selector) . ', ' .
				$this->db->q(hash('sha256', $authenticator)) . ', ' .
				Ut::integer($user['user_id']) . ', ' .
				$this->db->q($token_expires) . ')'
			);
	}

	/**
	 * The visitor that has remembered the wiki with a token.
	 *
	 * @return array<string, mixed>|false	The row of the visitor, false when the token is not known.
	 */
	function check_auth_token(): array|false
	{
		if ($token = $this->sess->get_cookie(AUTH_TOKEN))
		{
			$selector		= substr($token, 0, 12);
			$authenticator	= substr($token, 12);

			$token = $this->db->load_single(
				'SELECT auth_token_id, token, user_id ' .
				'FROM ' . $this->prefix . 'auth_token ' .
				'WHERE selector = ' . $this->db->q($selector) . ' ' .
					'AND token_expires > ' . $this->db->utc_dt() . ' ' .
				'LIMIT 1');

			// STS check for expires also
			if ($token && $token['token'] === hash('sha256', Ut::http64_decode($authenticator) ?: ''))
			{
				$this->db->sql_query(
					'UPDATE ' . $this->prefix . 'user SET ' .
						'last_visit = ' . $this->db->utc_dt() . ' ' .
					'WHERE ' .
						'user_id = ' . Ut::integer($token['user_id']) . ' ' .
					$this->db->limit());

				// re-create auth token on successful use, effectively prolonging it expiration
				$this->db->sql_query(
					'DELETE
					FROM ' . $this->prefix . 'auth_token
					WHERE auth_token_id = ' . Ut::integer($token['auth_token_id']));

				if ($user = $this->load_user('', Ut::integer($token['user_id'])))
				{
					$this->create_auth_token($user);
					return $user;
				}
			}

			// just purge stale auth token
			$this->sess->delete_cookie(AUTH_TOKEN);
		}

		return false;
	}

	function delete_auth_token(int $user_id): void
	{
		// NB there can be many tokens for one user
		$this->db->sql_query(
			'DELETE
			FROM ' . $this->prefix . 'auth_token
			WHERE user_id = ' . (int) $user_id);
	}

	// user logs in by explicitly providing password
	/**
	 * Log a user in.
	 *
	 * @param array<string, mixed>	$user		The row of the user.
	 * @param bool					$remember_me	Whether the wiki remembers the user with a token.
	 */
	function login_user(array $user, bool $remember_me = false): void
	{
		$this->soft_login($user);

		if ($remember_me)
		{
			$this->create_auth_token($user);
		}

		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'user SET ' .
				'last_visit					= ' . $this->db->utc_dt() . ', ' .
				"change_password			= '', " .
				'login_count				= login_count + 1, ' .
				'failed_login_count			= 0, ' .
				'password_request_count		= 0 ' . // STS value unused
			'WHERE ' .
				'user_id					= ' . Ut::integer($user['user_id']) . ' ' .
			$this->db->limit());
	}

	/**
	 * Log a user in without asking for the password.
	 *
	 * @param array<string, mixed>	$user	The row of the user.
	 */
	function soft_login(array $user): void
	{
		$this->sess->restart();
		$this->sess->sticky_login = 1;
		$this->set_user($user);

		if ($this->db->login_notice)
		{
			$this->set_message(Ut::perc_replace($this->_t('WelcomeBack'), $user['user_name']), 'success');
		}
	}

	/**
	 * Resolve the identity of the current visitor.
	 *
	 * MUST run before the page cache is consulted, otherwise the anonymous
	 * cached page is served to visitors who are authenticated through the
	 * "remember me" token, or whose session was lost/expired.
	 *
	 * @return array<string, mixed>|false	The row of the visitor of the request.
	 */
	public function authenticate(): array|false
	{
		if ($this->logout_done)
		{
			return $this->auth_user;
		}

		if (!$this->auth_done)
		{
			$this->auth_done = true;

			if (!($this->auth_user = $this->get_user() ?: false))
			{
				if ($user = $this->check_auth_token())
				{
					$this->soft_login($user);
					$this->auth_user = $this->get_user() ?: $user;
				}
			}
		}

		return $this->auth_user;
	}

	/**
	 * The notice of the session of the visitor.
	 *
	 * The session of the visitor holds a message when the wiki has ended the
	 * session of the visitor before (the address of the visitor has changed,
	 * the session has expired, ...). There is no message when the session of
	 * the visitor is the same as the one of the request before: the notice
	 * of the wiki is then nothing.
	 *
	 * @param string|null	$message	The message of the session, nothing when the session has no message.
	 */
	function session_notice(?string $message): void
	{
		$lang			= !empty($this->user_lang) ? $this->user_lang : SYSTEM_LANG;
		$show_notice	=
				$this->db->session_notice == 1
			|| ($this->db->session_notice == 2 && $this->is_admin());

		if ($message == 'ip' & $show_notice)
		{
			$this->set_message(Ut::perc_replace(
				$this->_t('IPAddressChanged', $lang),
				$this->http->ip, implode(', ', array_keys($this->sess->sticky__ip))));
		}
		else if ($message && @$this->sess->sticky_login)
		{
			// Session terminated due to ...
			$tr = [
				'replay'		=> 'Replay',
				'obsolete'		=> 'Obsolete',
				'reg_expire'	=> 'Expired',
				'max_session'	=> 'Timeout',
				'max_idle'		=> 'Inactivity',
				'ua'			=> 'UaChange',
				'tls'			=> 'TLSChange',
				'ip'			=> 'IPChange',
			];

			if ($show_notice)
			{
				$this->set_message($this->_t('Session' . $tr[$message], $lang));
			}

			$this->sess->sticky_login = 0;
		}
	}

	// explicitly end user session and free session vars
	function logout_user(): void
	{
		if ($user = $this->get_user())
		{
			// we destroy ALL user's auth tokens - effectively enforce user to re-login thru password auth
			$this->delete_auth_token(Ut::integer($user['user_id']));

			$this->sess->delete_cookie(AUTH_TOKEN);

			// do not re-authenticate this visitor in the same request
			$this->logout_done = true;
			$this->sess->restart();
			$this->sess->sticky_login = 0;
			$this->set_menu(MENU_DEFAULT);
			$this->set_message($this->_t('LoggedOut'), 'success');
			$this->log(5, Ut::perc_replace($this->_t('LogUserLoggedOut', SYSTEM_LANG), $user['user_name']));
		}
	}

	// here we make all false login attempts last the same amount of time
	// to avoid timing attacks on valid usernames
	function login_delay(int|float $login_delay = 5): void // STS TODO configure
	{
		$exec_limit = ini_get('max_execution_time');
		set_time_limit(0);

		while (($sleep = round($login_delay - (microtime(true) - WACKO_STARTED))) > 0)
		{
			// Stall next login for a bit.
			// This will considerably slow down brute force attackers.
			usleep((int) ($sleep * 1000000));
		}

		set_time_limit((int) $exec_limit);
	}
	// end auth token stuff

	// Increment the failed login count by 1
	function set_failed_login_count(int $user_id): void
	{
		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'user SET ' .
				'failed_login_count = failed_login_count + 1 ' .
			'WHERE user_id = ' . (int) $user_id . ' ' .
			$this->db->limit());
	}

	/**
	 * The users of the wiki.
	 *
	 * @param bool	$enabled	Whether the core reads only the enabled users.
	 *
	 * @return list<array<string, mixed>>|null	The rows of the users.
	 */
	function load_users(bool $enabled = true): ?array
	{
		return $this->db->load_all(
			'SELECT user_id, user_name ' .
			'FROM ' . $this->prefix . 'user ' .
				($enabled
					? 'WHERE enabled = 1 '
					: '') .
			'ORDER BY user_name');
	}

	/**
	 * The id of a user of the wiki.
	 *
	 * @param string	$user_name	The name of the user, an empty text for the visitor of the request.
	 *
	 * @return int	The id of the user, zero when there is no such user.
	 */
	function get_user_id(string $user_name = ''): int
	{
		if ($user_name !== '')
		{
			$user = $this->db->load_single(
				'SELECT user_id ' .
				'FROM ' . $this->prefix . 'user ' .
				'WHERE user_name = ' . $this->db->q($user_name) . ' ' .
				'LIMIT 1', true);
		}
		else
		{
			$user = $this->get_user();
		}

		return is_array($user) ? Ut::integer(($user['user_id'] ?? 0)) : 0; // 0 if no such user
	}

	/**
	 * The id of a user of the wiki, by the name of the user.
	 *
	 * The name of a user is not case-sensitive: the wiki finds a user by
	 * the name in any case.
	 *
	 * @param string $user_name The name of the user.
	 *
	 * @return int The id of the user, zero when there is no such user.
	 */
	function get_user_id_by_name(string $user_name): int
	{
		$user_name = mb_strtolower(trim($user_name));

		if ($user_name === '')
		{
			return 0;
		}

		if (!isset($this->user_id_cache[$user_name]))
		{
			$user = $this->db->load_single(
				'SELECT user_id ' .
				'FROM ' . $this->prefix . 'user ' .
				'WHERE LOWER(user_name) = ' . $this->db->q($user_name) . ' ' .
				'LIMIT 1'
			);

			$this->user_id_cache[$user_name] = Ut::integer(($user['user_id'] ?? 0));
		}

		return $this->user_id_cache[$user_name];
	}

	/**
	 * Is a user the visitor of the request?
	 *
	 * The visitor of the request is the user of the session: their rights
	 * are known without a query.
	 *
	 * @param string $user_name The name of the user.
	 */
	function is_visitor(string $user_name): bool
	{
		$visitor_name = mb_strtolower($this->get_user_name() ?? '');

		return $visitor_name !== '' && $visitor_name === mb_strtolower($user_name);
	}

	/**
	 * Is a user an administrator of the wiki?
	 *
	 * The core asks about the rights of the other users too (the watchers
	 * of a page, the moderators): the administrator of the wiki does not
	 * lend their rights to them.
	 *
	 * @param string $user_name The name of the user.
	 */
	function is_admin_by_name(string $user_name): bool
	{
		if (!isset($this->db->groups['Admins']))
		{
			return false;
		}

		if ($this->is_visitor($user_name))
		{
			return $this->is_admin();
		}

		$user_id = $this->get_user_id_by_name($user_name);

		return $user_id > 0 && in_array($user_id, $this->db->groups['Admins']);
	}

	/**
	 * Is a user the owner of a page?
	 *
	 * @param int    $page_id   The id of the page.
	 * @param string $user_name The name of the user.
	 */
	function is_owner_by_name(int $page_id, string $user_name): bool
	{
		if (!$page_id || $user_name === '')
		{
			return false;
		}

		if ($this->is_visitor($user_name))
		{
			return $this->is_owner($page_id);
		}

		$owner_id = $this->get_page_owner_id($page_id);

		return $owner_id !== null && $owner_id === $this->get_user_id_by_name($user_name);
	}

	/**
	 * The name of a user of the wiki.
	 *
	 * The core needs the name of a user when it works with the rights of
	 * that user: the rights of a page are the rights of the names of the
	 * users, not of their numbers.
	 *
	 * @param int $user_id The id of the user.
	 *
	 * @return string The name of the user, an empty string when there is no
	 *                such user.
	 */
	function get_user_name_by_id(int $user_id): string
	{
		if (!$user_id)
		{
			return '';
		}

		$user = $this->db->load_single(
			'SELECT user_name ' .
			'FROM ' . $this->prefix . 'user ' .
			'WHERE user_id = ' . (int) $user_id . ' ' .
			'LIMIT 1'
		);

		return Ut::text(($user['user_name'] ?? ''));
	}

	// Returns boolean indicating if the current user is allowed to see comments at all
	function user_allowed_comments(): bool
	{
		return $this->db->enable_comments && ($this->db->enable_comments != 2 || $this->get_user());
	}

	/**
	 * Check whether a page request may be dispatched to the autocomplete endpoint.
	 *
	 * The show-page comment form historically reached the endpoint only after
	 * the page body and comments had been rendered. Keep the same access and
	 * UI conditions here so that the endpoint can be dispatched before that
	 * expensive rendering without broadening access. Comment visibility is
	 * deliberately not required: the comment form (and therefore the
	 * heartbeat) is also available while existing comments are hidden.
	 *
	 * @return bool
	 */
	function can_dispatch_page_autocomplete(): bool
	{
		if (!isset($_GET['_autocomplete']) || !$_GET['_autocomplete'])
		{
			return false;
		}

		if ($this->method !== 'show'
			|| !$this->page
			|| empty($this->page['latest'])
			|| !empty($this->page['deleted'])
			|| !empty($this->page['comment_on_id'])
			|| isset($this->db->footer_inside)
			|| !(   $this->db->footer_comments == 1
				|| ($this->db->footer_comments == 2 && $this->get_user()))
			|| !$this->user_allowed_comments()
			|| !$this->has_access('read'))
		{
			return false;
		}

		// Keep the show-comments session state in sync before dispatching.
		$show_comments = (bool) $this->get_user_setting('show_comments');

		if (isset($_GET['show_comments']))
		{
			$show_comments = (bool) $_GET['show_comments'];
		}

		$this->sess->show_comments[Ut::integer($this->page['page_id'])] = $show_comments;

		return $this->has_access('comment');
	}

	// COMMENTS AND COUNTS
	/**
	 * The comments of a page.
	 *
	 * @param int	$page_id		The id of the page.
	 * @param int	$limit		The number of the comments of a page of the list.
	 * @param int	$count		The number of the comments of the list.
	 * @param int	$sort		Whether the comments are shown from the newest one.
	 * @param bool	$metadata_only	Whether the core reads only the data of the comments, not their body.
	 * @param bool	$deleted		Whether the core reads the removed comments too.
	 *
	 * @return list<array<string, mixed>>|null	The comments of the page.
	 */
	function load_comments(int $page_id, int $limit = 0, int $count = 30, int $sort = 0, bool $metadata_only = false, bool $deleted = false): ?array
	{
		// The comments of a page that does not exist: there are none.
		if (!$page_id)
		{
			return null;
		}

		if ($metadata_only)
		{
			$what_p = 'p.page_id, parent_id, p.owner_id, p.user_id, p.tag, p.title, p.created, p.modified, p.page_lang, u.user_name, o.user_name as owner_name ';
		}
		else
		{
			$what_p = 'p.page_id, parent_id, p.owner_id, p.user_id, p.tag, p.title, p.created, p.modified, p.body, p.body_r, p.body_toc, p.page_lang, u.user_name, o.user_name as owner_name ';
		}

		// The comments of the same moment are ordered by their number: the
		// list of the comments must not change its order between two
		// requests, the pages of the list would show a comment twice.
		return $this->db->load_all(
			'SELECT ' . $what_p  . ' ' .
				'FROM ' . $this->prefix . 'page p ' .
					'LEFT JOIN ' . $this->prefix . 'user u ON (p.user_id = u.user_id) ' .
					'LEFT JOIN ' . $this->prefix . 'user o ON (p.owner_id = o.user_id) ' .
				'WHERE p.comment_on_id = ' . (int) $page_id . ' ' .
					($deleted
						? ''
						: 'AND p.deleted <> 1 ') .
				'ORDER BY p.created ' . ($sort ? 'DESC, p.page_id DESC' : ', p.page_id') . ' ' .
				"LIMIT $count OFFSET $limit");
	}

	// ACCESS CONTROL
	/**
	 * Whether the visitor of the request is an administrator of the wiki.
	 *
	 * @return bool	True when the visitor is an administrator of the wiki.
	 */
	function is_admin(): bool
	{
		if (isset($this->sess->admin_it_is))
		{
			return (bool) $this->sess->admin_it_is;
		}

		if (isset($this->db->groups['Admins']))
		{
			if (in_array($this->get_user_id(), $this->db->groups['Admins']))
			{
				$this->sess->admin_it_is = 1;

				return true;
			}
		}

		$this->sess->admin_it_is = 0;

		return false;
	}

	function is_moderator(): bool
	{
		if (!$this->get_user())
		{
			return false;
		}

		if (isset($this->db->groups['Moderator']))
		{
			if (in_array($this->get_user_id(), $this->db->groups['Moderator']))
			{
				return true;
			}
		}

		return false;
	}

	function is_reviewer(): bool
	{
		if (!$this->get_user())
		{
			return false;
		}

		if (isset($this->db->groups['Reviewer'])
			&& in_array($this->get_user_id(), $this->db->groups['Reviewer']))
		{
			return true;
		}

		return false;
	}

	/**
	 * checks if user is owner of the current page, or a page specified via $page_id
	 *
	 * @param int	$page_id
	 *
	 * @return bool	returns true
	 */
	function is_owner($page_id = null): bool
	{
		// check if user is logged in
		if (!$this->get_user())
		{
			return false;
		}

		$page_id = Ut::integer($page_id);

		// set default tag
		if (!$page_id)
		{
			$page_id = Ut::integer($this->page['page_id'] ?? 0);
		}

		// check if user is owner
		return ($this->get_page_owner_id($page_id) == $this->get_user_id());
	}

	/**
	 * The name of the owner of a page.
	 *
	 * @param string		$tag		The name of the page.
	 * @param int			$page_id	The id of the page.
	 * @param int|null		$revision_id	The id of the version of the page.
	 *
	 * @return string|false	The name of the owner, false when there is no such page.
	 */
	function get_page_owner(string $tag = '', int $page_id = 0, ?int $revision_id = null): string|false
	{
		if (!($tag = trim($tag)))
		{
			if (!$revision_id)
			{
				return isset($this->page['owner_name']) ? Ut::text($this->page['owner_name']) : false;
			}
			else
			{
				$tag = (string) $this->tag;
			}
		}

		if ($page = $this->load_page($tag, $page_id, $revision_id, LOAD_CACHE, LOAD_META))
		{
			return Ut::text(($page['owner_name'] ?? ''));
		}
		else
		{
			return false;
		}
	}

	function get_page_owner_id(?int $page_id = null, ?int $revision_id = null): ?int
	{
		if (!$page_id)
		{
			if (!$revision_id)
			{
				return isset($this->page['owner_id'])
					? Ut::integer($this->page['owner_id'])
					: null;
			}
			else
			{
				$page_id = Ut::integer(($this->page['page_id'] ?? 0));
			}
		}

		if (isset($this->owner_id_cache[$page_id]))
		{
			return (int) $this->owner_id_cache[$page_id];
		}
		else if ($page = $this->load_page('', $page_id, $revision_id, LOAD_CACHE, LOAD_META))
		{
			$owner_id = Ut::integer(($page['owner_id'] ?? 0));

			// The owner of the page is remembered: the core must not read it
			// from the database again. The owner of a version is not cached:
			// the version may belong to another owner.
			if ($page_id && !$revision_id)
			{
				$this->owner_id_cache[$page_id] = $owner_id;
			}

			return $owner_id;
		}

		return null;
	}

	function set_page_owner(int $page_id, int $user_id): void
	{
		// check if user exists
		if (!$this->load_user('', $user_id))
		{
			return;
		}

		// The page whose owner changes: the core must know its old owner,
		// the counters of the users must know about the change.
		$page = $this->load_page('', $page_id, null, LOAD_CACHE, LOAD_META);

		$old_owner_id = Ut::integer(($page['owner_id'] ?? 0));

		// updated the latest revision with new owner
		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'page SET ' .
				'owner_id = ' . (int) $user_id . ' ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
			$this->db->limit());

		// The core has changed the page: the cached copy of the page is
		// stale.
		$this->clear_page_cache((int) $page_id);

		// The owner of the page has changed: the core must not serve the old
		// owner of the page any more.
		unset($this->owner_id_cache[$page_id]);

		if (Ut::integer(($page['comment_on_id'] ?? 0)))
		{
			// The page is a comment: the counters of the comments of the old
			// owner and of the new owner must know about it.
			if ($old_owner_id)
			{
				$this->update_comments_count(0, $old_owner_id);
			}

			$this->update_comments_count(0, $user_id);
		}
		else
		{
			// The page is a page: the counters of the pages of the old owner
			// and of the new owner must know about it.
			if ($old_owner_id)
			{
				$this->update_pages_count($old_owner_id);
			}

			$this->update_pages_count($user_id);
		}
	}

	// ACLS

	/**
	 * The list of the rights of a page, without the invalid names.
	 *
	 * @param string	$list	The list of the rights.
	 *
	 * @return string	The list of the rights.
	 */
	function sanitize_acl_syntax(string $list): string
	{
		$lines	= explode("\n", $list);

		$_lines = array_map(
			function($lines) {
				return $this->sanitize_username($lines);
			},
			$lines
		);

		return implode("\n", $_lines);
	}

	// check for acl syntax errors
	/**
	 * The syntax of a list of the rights of a page.
	 *
	 * @param string	$list		The list of the rights.
	 * @param string	$privilege	The privilege that the list holds.
	 *
	 * @return bool	Whether the list of the rights is valid.
	 */
	function validate_acl_syntax(string $list, string $privilege): bool
	{
		$error	= null;
		$lines	= explode("\n", $list);

		foreach ($lines as $line)
		{
			if (!( preg_match('/^([(\!)?' . self::PATTERN['USER_NAME_P'] . ']*)$/u', $line)
				|| preg_match('/^((\!)?[(\*|\$)])$/u', $line) ))
			{
				$error	.= '<code>' . $line . '</code><br>';
			}
		}

		if ($error)
		{
			$this->set_message($this->_t('AclSyntaxError') . ': <code>' . $privilege . '</code><br>' . $error, 'error');
			return false;
		}
		else
		{
			return true;
		}
	}

	/**
	 * get default page permissions
	 *
	 * @param string|null	$user_name
	 * @param int			$comment_on_id
	 * @param string		$tag			The name of the page that is created.
	 *									The rights of a page of a cluster are
	 *									the rights of the root of the cluster,
	 *									not the rights of the page of the
	 *									request.
	 *
	 * @return array<string, string>	['read', 'write', 'comment', 'create', 'upload']
	 */
	function get_acl_defaults(?string $user_name, int $comment_on_id, string $tag = ''): array
	{
		$acl	= [];

		// The page that is created belongs to the cluster of its name.
		$cluster	= $tag !== ''
			? $tag
			: (string) ($this->context[$this->current_context] ?? '');

		if (mb_strstr($cluster, '/') && !$comment_on_id)
		{
			$root			= preg_replace('/^(.*)\\/([^\\/]+)$/u', '$1', $cluster) ?? '';
			$root_id		= $this->get_page_id($root);
			$write_acl		= $this->load_acl($root_id, 'write');

			while (!empty($write_acl['default']) && $write_acl['default'] == 1)
			{
				$_root		= $root;
				$root		= preg_replace('/^(.*)\\/([^\\/]+)$/u', '$1', $root) ?? '';

				if ($root == $_root)
				{
					break;
				}

				$root_id	= $this->get_page_id($root); // do we need this?
				$write_acl	= $this->load_acl($root_id, 'write');
			}

			$acl['write']	= Ut::text($write_acl['list'] ?? '');

			$read_acl		= $this->load_acl($root_id, 'read');
			$acl['read']	= Ut::text($read_acl['list'] ?? '');

			$comment_acl	= $this->load_acl($root_id, 'comment');
			$acl['comment']	= Ut::text($comment_acl['list'] ?? '');

			$create_acl		= $this->load_acl($root_id, 'create');
			$acl['create']	= Ut::text($create_acl['list'] ?? '');

			$upload_acl		= $this->load_acl($root_id, 'upload');
			$acl['upload']	= Ut::text($upload_acl['list'] ?? '');

			// forum topic privileges
			if ($this->forum)
			{
				$acl['write']	= Ut::text($user_name);
				$acl['comment']	= Ut::text($this->db->default_comment_acl);
				$acl['create']	= '';
				$acl['upload']	= '';
			}
		}
		else if ($comment_on_id)
		{
			// give comments the same read rights as their parent page
			$read_acl		= $this->load_acl($comment_on_id, 'read');
			$acl['read']	= Ut::text($read_acl['list'] ?? '');
			$acl['write']	= '';
			$acl['comment']	= '';
			$acl['create']	= '';
			$acl['upload']	= '';
		}
		else
		{
			$acl['read']	= Ut::text($this->db->default_read_acl);
			$acl['write']	= Ut::text($this->db->default_write_acl);
			$acl['comment']	= Ut::text($this->db->default_comment_acl);
			$acl['create']	= Ut::text($this->db->default_create_acl);
			$acl['upload']	= Ut::text($this->db->default_upload_acl);
		}

		return $acl;
	}

	/**
	 * Write the rights of a page.
	 *
	 * @param int		$page_id	The id of the page.
	 * @param string	$privilege	The privilege that the list holds.
	 * @param string	$list	The list of the rights.
	 */
	function save_acl(int $page_id, string $privilege, string $list): void
	{
		$list = trim(str_replace("\r", '', $list));
		$list = $this->sanitize_acl_syntax($list);

		// validate
		if (!$this->validate_acl_syntax($list, $privilege))
		{
			return;
		}

		$this->db->sql_query('
			INSERT INTO ' . $this->prefix . 'acl (
				page_id,
				privilege,
				list
			)
			VALUES (
				' . (int) $page_id . ',
				' . $this->db->q($privilege) . ',
				' . $this->db->q($list) . '
			)' .
			($this->db->is_sqlite || $this->db->db_driver === 'pgsql'
				? '	ON CONFLICT(page_id, privilege) DO UPDATE SET
						privilege		= excluded.privilege,
						list			= excluded.list'
				: '	ON DUPLICATE KEY UPDATE
						privilege	= VALUES(privilege),
						list		= VALUES(list)'
			)
		);

		// The rights of the page have changed: the core must not serve the
		// rights that it has read before the change.
		$this->clear_acl_cache((int) $page_id, (string) $privilege);
	}

	/**
	* Get ACL for tag from cache
	*
	* @param int		$page_id
	* @param string		$privilege		ACL privilege: read, write, comment, create, upload
	* @param bool		$use_defaults
	* @param bool		$use_parent		whether the rights of the parent page are the rights of the page
	*
	* @return array<string, mixed>	The rights of the page.
	*/
	function get_cached_acl(?int $page_id, string $privilege, bool $use_defaults, bool $use_parent = true): array
	{
		return $this->acl_cache[$page_id . '#' . $privilege . '#' . (int) $use_defaults . '#' . (int) $use_parent] ?? [];
	}

	/**
	* Add ACL to cache
	*
	* @param int		$page_id
	* @param string		$privilege		ACL privilege: read, write, comment, create, upload
	* @param bool		$use_defaults
	* @param array<string, mixed>	$acl		Access control list
	* @param bool		$use_parent		whether the rights of the parent page are the rights of the page
	*/
	function cache_acl(?int $page_id, string $privilege, bool $use_defaults, array $acl, bool $use_parent = true): void
	{
		// $acl array must reflect acls table row structure
		$this->acl_cache[$page_id . '#' . $privilege . '#' . (int) $use_defaults . '#' . (int) $use_parent] = $acl;
	}

	/**
	 * Forget the rights of a page that the core has cached.
	 *
	 * The rights of a page change while the wiki serves a request: the core
	 * must not serve the rights that it has read before the change.
	 *
	 * @param int		$page_id		the page whose rights changed
	 * @param string	$privilege	the privilege that changed, empty for all of them
	 */
	function clear_acl_cache($page_id, $privilege = ''): void
	{
		$prefix	= (int) $page_id . '#';

		if ($privilege)
		{
			$prefix .= $privilege . '#';
		}

		foreach (array_keys($this->acl_cache) as $key)
		{
			if (str_starts_with($key, $prefix))
			{
				unset($this->acl_cache[$key]);
			}
		}
	}

	/**
	 * loads related privileges at once in obj-cache
	 *
	 * @param list<int>		$page_ids
	 * @param list<string>|null	$privileges	The privileges to preload, null for all of them
	 */
	function preload_acl(array $page_ids, ?array $privileges = ['read']): void
	{
		if (empty($page_ids))
		{
			return;
		}

		if ($privileges)
		{
			$default_privileges	= ['read', 'write', 'create', 'upload', 'comment'];
			$q_privilege			= [];

			foreach ($privileges as $privilege)
			{
				if (in_array($privilege, $default_privileges))
				{
					$q_privilege[]	= $this->db->q($privilege);
				}
			}
		}

		$page_ids = array_unique($page_ids);
		sort($page_ids);

		if ($acls = $this->db->load_all(
			'SELECT page_id, privilege, list ' .
			'FROM ' . $this->prefix . 'acl ' .
			'WHERE page_id IN (' . $this->ids_string($page_ids) . ') ' .
				($privileges
					? 'AND privilege IN ( ' . implode(', ', $q_privilege) . ' ) '
					: '')
			, true))
		{
			foreach ($acls as $acl)
			{
				$this->cache_acl(Ut::integer($acl['page_id']), Ut::text($acl['privilege']), true, $acl);
			}
		}
	}

	/**
	* Load ACL
	*
	* @param int		$page_id		The page whose rights are loaded, null for a page
	* 								that is to be created.
	* @param string		$privilege		ACL privilege: read, write, comment, create, upload
	* @param bool		$use_defaults
	* @param bool		$use_cache
	* @param bool		$use_parent
	* @param string		$new_tag
	*
	* @return array<string, mixed>	$acl			Access control list
	*/
	function load_acl(?int $page_id, string $privilege, bool $use_defaults = true, bool $use_cache = true, bool $use_parent = true, string $new_tag = ''): array
	{
		$acl = [];

		if ($use_cache)
		{
			if ($cached_acl = $this->get_cached_acl($page_id, $privilege, $use_defaults, $use_parent))
			{
				$acl = $cached_acl;
			}
		}

		if (!$acl)
		{
			if (!$new_tag)
			{
				$acl = $this->db->load_single(
					'SELECT page_id, privilege, list ' .
					'FROM ' . $this->prefix . 'acl ' .
					'WHERE page_id = ' . (int) $page_id . ' ' .
						'AND privilege = ' . $this->db->q($privilege) . ' ' .
					'LIMIT 1') ?? [];
			}

			// if still no acl, use config defaults
			if (!$acl && $use_defaults)
			{
				// First look for parent ACL, so that clusters/subpages
				// work correctly.
				if (!empty($page_id))
				{
					$tag = $this->get_page_tag($page_id);
				}
				else
				{
					// new page which is to be created
					$tag = $new_tag;
				}

				if ($use_parent && ($parent_id = $this->get_parent_id($tag)))
				{
					// By letting it fetch defaults, it will automatically recurse
					// up the tree of parent pages... fetching the ACL on the root
					// page if necessary.
					$acl = $this->load_acl($parent_id, $privilege);
				}

				// if still no acl, use config defaults
				if (!$acl)
				{
					$acl = [
						'page_id'	=> $page_id,
						'privilege'	=> $privilege,
						'list'		=> $this->db->{'default_' . $privilege . '_acl'},
						'time'		=> date('YmdHis'),
						'default'	=> 1,
					];
				}
			}

			if ($use_cache)
			{
				$this->cache_acl($page_id, $privilege, $use_defaults, $acl, $use_parent);
			}
		}

		return $acl;
	}

	/**
	 * check access privilege
	 *
	 * @param string		$privilege
	 * @param int|string|null	$page_id
	 * @param string|null		$user_name
	 * @param bool		$use_parent
	 * @param string		$new_tag
	 * @param bool		$follow_comments	whether a comment follows the page it comments
	 *
	 * @return bool
	 */
	function has_access(string $privilege, int|string|null $page_id = null, ?string $user_name = '', bool $use_parent = true, string $new_tag = '', bool $follow_comments = true): bool
	{
		if (!$user_name)
		{
			$user_name = mb_strtolower(($this->get_user_name() ?? ''));
		}

		if (!($page_id = (int) $page_id))
		{
			// A page that is to be created has no page of its own yet: the
			// rights of the cluster of its name are its rights, not the
			// rights of the page of the request.
			if (!$new_tag && isset($this->page['page_id']))
			{
				$page_id = Ut::integer($this->page['page_id']);
			}
		}

		// if still no page_id, use tag
		if (empty($page_id) && !$new_tag)
		{
			// new page which is to be created
			$new_tag = (string) $this->tag;
		}

		if ($privilege == 'write')
		{
			$use_parent = false;
		}

		// A comment is never more readable than the page it comments: the
		// rights of a comment are a copy of the rights of the page at the
		// time the comment was written. A page that is made private takes
		// its comments with it.
		if ($follow_comments && $privilege == 'read' && $page_id && !$new_tag)
		{
			$comment_on_id = $this->get_parent_of_comment($page_id);

			if ($comment_on_id && !$this->has_access('read', $comment_on_id, $user_name, $use_parent, '', false))
			{
				return false;
			}
		}

		// load acl
		$acl		= $this->load_acl($page_id, $privilege, true, true, $use_parent, $new_tag);
		// cache
		$this->acl	= $acl;

		// locked down to read only
		if ($this->db->acl_lock && $privilege != 'read')
		{
			return false;
		}

		// if current user is owner or admin, return true. they can do anything!
		//
		// A page that is to be created has no owner yet: the owner of the
		// page of the request must not create every page of the wiki.
		//
		// The rights of another user are the rights of that user: the
		// administrator of the wiki does not lend their rights to the
		// watchers of a page, the owner of a page does not own the pages of
		// the other users.
		if (!in_array($user_name, ['', GUEST])
			&& ($this->is_admin_by_name($user_name)
				|| (!$new_tag && $this->is_owner_by_name($page_id, $user_name))))
		{
			$acl = explode("\n", Ut::text($this->acl['list']));

			if (!in_array('*', $acl) && !in_array('$', $acl))
			{
				// The names of the users are not case-sensitive: the list
				// of the rights of a page must not hold the name of the
				// visitor twice.
				$names = array_map('mb_strtolower', $acl);

				if (!in_array($user_name, $names))
				{
					$current_list = Ut::text($this->acl['list']);
					$this->acl['list'] = $current_list . (!empty($current_list) ? "\n" : '') . Ut::text($user_name);
				}
			}

			return true;
		}

		return isset($acl['list'])
			&& $this->check_acl($user_name, Ut::nullable_text($acl['list']), true);
	}

	/**
	 * The page that a page comments (0 when the page is not a comment).
	 *
	 * @param int	$page_id
	 *
	 * @return int
	 */
	function get_comment_on_id(int $page_id): int
	{
		if (!$page_id)
		{
			return 0;
		}

		if (isset($this->comment_on_cache[$page_id]))
		{
			return $this->comment_on_cache[$page_id];
		}

		// the copy of the page knows the page that it comments
		if (isset($this->page_cache[$page_id]))
		{
			$this->comment_on_cache[$page_id] = Ut::integer(($this->page_cache[$page_id]['comment_on_id'] ?? 0));

			return $this->comment_on_cache[$page_id];
		}

		$page = $this->db->load_single(
			'SELECT comment_on_id ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
			'LIMIT 1');

		$this->comment_on_cache[$page_id] = Ut::integer(($page['comment_on_id'] ?? 0));

		return $this->comment_on_cache[$page_id];
	}

	/**
	 * The page that holds the comment of a page (0 when the page is not a
	 * comment).
	 *
	 * The chain of the comments is walked here: a comment of a comment
	 * follows the page that holds the comment of the comment.
	 *
	 * @param int	$page_id
	 *
	 * @return int
	 */
	function get_parent_of_comment(int $page_id): int
	{
		$seen		= [];
		$parent_id	= 0;

		while ($page_id && !isset($seen[$page_id]))
		{
			$seen[$page_id] = true;

			$comment_on_id = $this->get_comment_on_id($page_id);

			if (!$comment_on_id)
			{
				// The page is not a comment: the chain of the comments ends
				// here.
				break;
			}

			$parent_id = $comment_on_id;
			$page_id = $comment_on_id;
		}

		return $parent_id;
	}

	/**
	 * Check whether the user has the right of a list of access.
	 *
	 * @param string|array<string, mixed>|null	$user_name	The name of the user or the row of the user.
	 * @param string|null			$acl_list		The list of the rights.
	 * @param bool				$copy_to_this_acl	Copy the list into the rights of the page of the request.
	 *
	 * @return bool
	 */
	function check_acl(string|array|null $user_name, ?string $acl_list, bool $copy_to_this_acl = false): bool
	{
		if (is_array($user_name))
		{
			$user_name = $user_name['user_name'];
		}

		if (!$user_name)
		{
			$user_name = GUEST;
		}

		$user_name = mb_strtolower(Ut::text($user_name));

		// replace groups
		$acl = str_replace(' ', '', mb_strtolower($this->replace_aliases($acl_list)));

		if ($copy_to_this_acl)
		{
			$this->acl['list'] = $acl;
		}

		$acls = "\n" . $acl . "\n";

		if ($user_name == GUEST)
		{
			if (($pos = mb_strpos($acls, '*')) === false)
			{
				return false;
			}

			if ($acls[$pos - 1] != '!')
			{
				return true;
			}

			return false;
		}

		$u_pos	= mb_strpos($acls, "\n" . $user_name . "\n");
		$au_pos	= mb_strpos($acls, "\n!" . $user_name . "\n");
		$s_pos	= mb_strpos($acls, '*');
		$b_pos	= mb_strpos($acls, '$');

		if ($au_pos !== false)
		{
			return false;
		}

		if ($u_pos !== false)
		{
			return true;
		}

		if ($s_pos !== false)
		{
			if ($acls[$s_pos - 1] == '!')
			{
				return false;
			}
		}

		if ($b_pos !== false)
		{
			if ($acls[$b_pos - 1] == '!')
			{
				return false;
			}
		}

		if ($s_pos !== false)
		{
			return true;
		}

		if ($b_pos !== false)
		{
			if ($user_name == GUEST)
			{
				return false;
			}
			else
			{
				return true;
			}
		}

		return false;
	}

	// aliases stuff
	/**
	 * The list of the rights with the aliases of the groups expanded.
	 *
	 * @param string|null	$acl	The list of the rights.
	 *
	 * @return string	The list of the rights.
	 */
	function replace_aliases(?string $acl): string
	{
		$aliases = [];

		if ($acl === null)
		{
			return '';
		}

		if (!isset($this->db->aliases))
		{
			return $acl;
		}

		foreach ($this->db->aliases as $key => $val)
		{
			$aliases[mb_strtolower($key)] = $val;
		}

		$list = [];

		foreach (explode("\n", $acl) as $line)
		{
			$list[] = $this->expand_alias($line, $aliases, []);
		}

		return implode("\n", $list);
	}

	/**
	 * Expand the alias of a group in one line of a list of rights.
	 *
	 * The alias of a group may hold the name of another group. The core
	 * expands the aliases of the groups as long as it can. A group that
	 * holds itself (directly or through another group) would keep the core
	 * busy for ever: the core stops at the alias that it has expanded
	 * already and keeps the name of the group.
	 *
	 * @param string				$line		The line of the list of rights.
	 * @param array<string, mixed>	$aliases	The aliases of the groups.
	 * @param array<string, bool>	$seen		The aliases that have been expanded already.
	 *
	 * @return string				The line with the names of the members of the group.
	 */
	private function expand_alias(string $line, array $aliases, array $seen): string
	{
		$negate	= 0;
		$name	= $line;

		// check for inversion character "!"
		if (preg_match('/^\!(.*)$/u', $line, $matches))
		{
			$negate	= 1;
			$name	= $matches[1];
		}

		$name = mb_strtolower(trim($name));

		// the line does not hold the name of a group: the core keeps it
		if (!isset($aliases[$name]))
		{
			return $line;
		}

		// the group holds itself: the core keeps the name of the group
		if (isset($seen[$name]))
		{
			return $line;
		}

		$seen[$name] = true;
		$members = [];

		foreach (explode("\\n", Ut::text($aliases[$name])) as $item)
		{
			$item = trim($item);

			$members[] = $this->expand_alias(($negate ? '!' : '') . $item, $aliases, $seen);
		}

		return implode("\n", $members);
	}

	// check if user has the right to upload files
	//
	// The core does not read the request of the visitor: the right to upload
	// comes from the rights of the wiki and from the rights of the page of the
	// request. The caller that uploads a file into the global space asks for
	// the right of the global space.
	/**
	 * The right to upload a file.
	 *
	 * @param bool	$global	Whether the file goes into the global space.
	 *
	 * @return bool	Whether the visitor may upload a file.
	 */
	function can_upload(bool $global = false): bool
	{
		$user_name		= GUEST;
		$registered		= false;

		if ($this->get_user())
		{
			$user_name		= mb_strtolower($this->get_user_name() ?? '');
			$registered		= true;
		}

		if ($registered)
		{
			if ($global)
			{
				return
					(  $this->db->upload == 1
					|| ($this->db->upload && $this->is_admin())
					|| $this->check_acl($user_name, $this->db->upload)
					);
			}
			else
			{
				return
					(  $this->db->upload == 1
					|| ($this->db->upload && $this->is_admin())
					|| $this->check_acl($user_name, $this->db->upload) )
					&& (   $this->has_access('upload')
						&& $this->has_access('write')
						&& $this->has_access('read')
						|| $this->is_owner()
						|| $this->is_admin() );
			}
		}
		else
		{
			return false;
		}
	}

	function show_access_mode(?int $page_id = null, ?string $tag = null, string $privilege = 'read'): string
	{
		$page_id	??= Ut::integer($this->page['page_id'] ?? 0);
		$tag		??= Ut::text($this->page['tag'] ?? '');

		$user		= $this->get_user();
		$can_manage	= $this->is_owner() || $this->is_admin();

		// populate $this->acl['list'] for the requested privilege
		$this->has_access($privilege, $page_id);
		$acl = explode("\n", Ut::text($this->acl['list']));

		$user_name		= $user['user_name'] ?? '';

		// The names of the users are not case-sensitive: the list of the
		// rights of a page holds the names as they were written, the
		// rights of a visitor are the rights of their name.
		$acl_lower		= array_map('mb_strtolower', $acl);

		$is_personal	= $user_name !== ''
			&& count($acl) === 1
			&& in_array(mb_strtolower(Ut::text($user_name)), $acl_lower);

		$mode = match (true) {
			in_array('', $acl)		=> 'denied',
			in_array('*', $acl)		=> 'public',
			in_array('$', $acl)		=> 'registered',
			$is_personal			=> 'private',
			default					=> 'custom',
		};

		$acl_modes = [
			'denied'		=> 'AccessDenied',
			'public'		=> 'AccessPublic',
			'registered'	=> 'AccessRegistered',
			'private'		=> 'AccessPrivate',
			'custom'		=> 'AccessCustom',
		];

		$label	= $this->_t($acl_modes[$mode]);
		$title	= $this->_t('AccessMode');
		$class	= "tag acl-{$mode}";
		$href	= $this->href('permissions', Ut::nullable_text($tag));

		return $can_manage
			? '<a href="' . $href . '" title="' . $title . '" class="' . $class . '">' . $label . '</a>'
			: '<span title="' . $title . '" class="' . $class . '">' . $label . '</span>';
	}

	// WATCHES

	/**
	 * The watch of a user for a page.
	 *
	 * @param int $user_id The id of the user.
	 * @param int $page_id The id of the page.
	 *
	 * @return array<string, mixed>|null The row of the watch or null.
	 */
	function is_watched(int $user_id, int $page_id): ?array
	{
		return $this->db->load_single(
			'SELECT watch_id, comment_id, pending ' .
			'FROM ' . $this->prefix . 'watch ' .
			'WHERE user_id		= ' . (int) $user_id . ' ' .
				'AND page_id	= ' . (int) $page_id . ' ' .
			'LIMIT 1');
	}

	/**
	 * Let a user watch a page.
	 *
	 * The watch belongs to a user: that user must be allowed to read the
	 * page, not the visitor of the request. The core subscribes the
	 * moderators of a new page, they are not the visitor.
	 *
	 * @param int $user_id The id of the user.
	 * @param int $page_id The id of the page.
	 */
	function set_watch(int $user_id, int $page_id): void
	{
		// remove old watch first to avoid double watches
		$this->clear_watch($user_id, $page_id);

		$user_name = $this->get_user_name_by_id($user_id);

		if (!$user_name)
		{
			return;
		}

		if ($this->has_access('read', $page_id, $user_name))
		{
			$this->db->sql_query(
				'INSERT INTO ' . $this->prefix . 'watch (user_id, page_id, watch_time) ' .
				'VALUES (	' . (int) $user_id . ',
							' . (int) $page_id . ',
							' . $this->db->utc_dt() . ')');
		}
	}

	/**
	 * Let a user stop watching a page.
	 *
	 * @param int $user_id The id of the user.
	 * @param int $page_id The id of the page.
	 */
	function clear_watch(int $user_id, int $page_id): void
	{
		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'watch ' .
			'WHERE user_id		= ' . (int) $user_id . ' ' .
				'AND page_id	= ' . (int) $page_id);
	}

	/**
	 * Clear the pending notification of a watch.
	 *
	 * @param int $user_id The id of the user.
	 * @param int $page_id The id of the page.
	 */
	function clear_watch_pending(int $user_id, int $page_id): void
	{
		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'watch SET ' .
				'pending = 0 ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
				'AND user_id = ' . (int) $user_id);
	}

	/**
	 * Set the pending notification of a watch.
	 *
	 * @param int $user_id The id of the user.
	 * @param int $page_id The id of the page.
	 */
	function set_watch_pending(int $user_id, int $page_id): void
	{
		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'watch SET ' .
				'pending	= 1 ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
				'AND user_id = ' . (int) $user_id);
	}

	/**
	 * Set a page as reviewed, or as not reviewed.
	 *
	 * @param int $reviewer_id The id of the reviewer.
	 * @param int $page_id     The id of the page.
	 *
	 * @return bool True when the page was changed.
	 */
	function set_review(int $reviewer_id, int $page_id): bool
	{
		// set / unset review
		if (!$this->has_access('read', $page_id))
		{
			return false;
		}

		// The page that is reviewed is the page of the call, not the page of
		// the request.
		$page = $this->load_page('', $page_id, null, LOAD_CACHE, LOAD_META);

		if (!$page)
		{
			return false;
		}

		$reviewed = !$page['reviewed'];

		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'page SET ' .
				'reviewed		= ' . (int) $reviewed . ', ' .
				'reviewed_time	= ' . $this->db->utc_dt() . ', ' .
				'reviewer_id	= ' . (int) $reviewer_id . ' ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
			$this->db->limit());

		// The copy of the page in the cache is old now.
		$this->clear_page_cache($page_id);

		return true;
	}

	// MENUS
	/**
	 * The default menu of the wiki.
	 *
	 * @param string	$lang	The language of the menu.
	 *
	 * @return list<list<mixed>>	The items of the menu.
	 */
	function get_default_menu(string $lang = ''): array
	{
		if (!$lang)
		{
			$lang = $this->get_user_language();
		}

		$user_id = $this->db->system_user_id;

		return $this->get_user_menu($user_id, $lang, true);
	}

	/**
	 * The menu of a user of the wiki.
	 *
	 * @param int		$user_id	The id of the user.
	 * @param string	$lang		The language of the menu.
	 * @param bool		$public	Whether the core reads only the items that everybody may read.
	 *
	 * @return list<list<mixed>>	The items of the menu.
	 */
	function get_user_menu(int $user_id, string $lang = '', bool $public = false): array
	{
		$user_menu_formatted = [];

		// avoid results if $user_id is 0 (user does not exist)
		if ($user_id)
		{
			$this->get_user_id() > 1		// can't use $user_id here as the function get_user_menu() called once for registered user, and if he has no menu, called again for system user id = 1. Registered users have id > 1, anonymous users have id = 1.
				? $rights = "(a.list = '*' OR a.list = '$')"		// registered users can see read * (public) and $ (for registered users) ACL pages in the default top menu
				: $rights = "a.list = '*'";							// anonymous users can see only read * (public) ACL pages in the default top menu

			$user_menu = $this->db->load_all(
				'SELECT p.page_id, p.tag, p.title, m.menu_title, m.menu_lang ' .
				'FROM ' . $this->prefix . 'menu m ' .
					($public
						? 'LEFT JOIN ' . $this->prefix . 'acl a ON (m.page_id = a.page_id) '
						: '') .
				'LEFT JOIN ' . $this->prefix . 'page p ON (m.page_id = p.page_id) ' .
				'WHERE m.user_id = ' . (int) $user_id . ' ' .
					($lang
						? 'AND m.menu_lang = ' . $this->db->q($lang) . ' '
						: '') .
					($public
						? "AND a.privilege = 'read' " .
						  "AND " . $rights . " " // assumes '*' for anonymous, '*' and '$' for registered users
						: '') .
				'ORDER BY m.menu_position', true);

			foreach ($user_menu as $menu_item)
			{
				$page_id = Ut::integer($menu_item['page_id']);
				$menu_title = Ut::text($menu_item['menu_title']);
				$tag = Ut::text($menu_item['tag']);
				$title = $menu_title !== '' ? $menu_title : Ut::text($menu_item['title']);
				$title = $title !== '' ? $title : $tag;

				// [0] - page_id
				// [1] - menu_title
				// [2] - menu_item formatted ((tag menu_title))
				// [3] - menu_lang
				$user_menu_formatted[] = [
					$page_id,
					$title,
					'((' . $tag . ($title !== '' && $title !== $tag ? ' ' . Ut::text($title) : '') . '))',
					Ut::nullable_text($menu_item['menu_lang']),
				];
			}
		}

		return $user_menu_formatted;
	}

	/**
	 * The menu of the visitor of the request.
	 *
	 * @param int	$set	The menu that the core builds.
	 * @param bool	$update	Whether the core updates the menu of the visitor.
	 */
	function set_menu(int $set = MENU_AUTO, bool $update = false): void
	{
		$menu_page_ids	= $this->sess->menu_page_id ?? [];
		$menu_formatted	= $this->sess->menu ?? [];

		$user			= $this->get_user();

		// update menu if guest client language has changed
		if (isset($this->sess->menu_lang) && $this->sess->menu_lang != $this->user_lang)
		{
			$menu_formatted = [];
		}

		// initial menu table construction
		if ($set != MENU_AUTO || !($menu_formatted || $update))
		{
			$menu = [];

			if (isset($user['user_id']) && $set != MENU_DEFAULT)
			{
				$menu = $this->get_user_menu(Ut::integer($user['user_id']));
				$this->sess->menu_default = false;
			}

			if (!$menu)
			{
				$menu = $this->get_default_menu();
				$this->sess->menu_default = true;
			}

			// parsing menu items into page_link table
			$menu_page_ids	= [];
			$menu_formatted	= [];

			foreach ($menu as $menu_item)
			{
				$menu_row = Ut::array($menu_item);
				$menu_id = Ut::integer($menu_row[0] ?? 0);
				$menu_page_ids[] = $menu_id;
				$menu_formatted[] = [
					$menu_id,
					Ut::nullable_text($menu_row[1] ?? null),
					$this->format(Ut::text($menu_row[2] ?? ''), 'wacko'),
					Ut::nullable_text($menu_row[3] ?? null),
				];
			}
		}

		// adding new menu item
		if (@$_GET['addbookmark'] && $user && !empty($this->page['page_id']))
		{
			unset($_GET['addbookmark']);

			// writing menu item
			$current_page_id = Ut::integer($this->page['page_id']);

			if (!in_array($current_page_id, $menu_page_ids))
			{
				$position = $this->db->load_single(
					'SELECT MAX(m.menu_position) AS max_position ' .
					'FROM ' . $this->prefix . 'menu m ' .
					'WHERE m.user_id = ' . Ut::integer($user['user_id']) . ' ', false);

				$position = is_array($position) ? Ut::integer(($position['max_position'] ?? 0)) : 0;

				if (!$position)
				{
					// prepopulate user menu with default menu items
					foreach ($menu_formatted as $menu_item)
					{
						$menu_id = Ut::integer($menu_item[0] ?? 0);
						$menu_title = Ut::nullable_text($menu_item[1] ?? null);
						$menu_lang = Ut::nullable_text($menu_item[3] ?? null);

						$this->db->sql_query(
							'INSERT INTO ' . $this->prefix . 'menu (' .
								'user_id, ' .
								'page_id, ' .
								'menu_lang, ' .
								'menu_title, ' .
								'menu_position) ' .
							'VALUES (' .
								Ut::integer($user['user_id']) . ', ' .
								$menu_id . ', ' .
								$this->db->q($menu_lang) . ', ' .
								$this->db->q($menu_title) . ', ' .
								++$position . ')'
							);
					}

					$this->sess->menu_default = false;
				}

				$title				= $this->get_page_title();
				$lang				= $this->page_lang; // TODO: case -> What if the page_lang of the page itself changes?
				$menu_page_ids[]	= $current_page_id;
				$menu_formatted[]	= [
										$current_page_id,
										($title ?: $this->tag),
										$this->format('((' . $this->tag . ($title? ' ' . $title : '') . '))', 'wacko'),
										$lang,
									];

				$this->db->sql_query(
					'INSERT INTO ' . Ut::text($this->prefix) . 'menu (' .
						'user_id, ' .
						'page_id, ' .
						'menu_lang, ' .
						#"menu_title, " .
						'menu_position)' .
					'VALUES (' .
						Ut::integer($user['user_id']) . ', ' .
						Ut::text($this->page['page_id']) . ', ' .
						Ut::text($this->db->q($lang)) . ', ' .
						#$this->db->q($title) . ", " .
						Ut::text(++$position) . ')'
					);
			}
		}

		// removing menu item
		if (@$_GET['removebookmark'] && $user && !$this->sess->menu_default)
		{
			unset($_GET['removebookmark']);

			// rewriting menu table except containing current page tag
			$prev			= $menu_formatted;
			$menu_page_ids	= [];
			$menu_formatted	= [];

			foreach ($prev as $menu_item)
			{
				$menu_id = Ut::integer($menu_item[0] ?? 0);

				if ($menu_id != Ut::integer($this->page['page_id'] ?? 0))
				{
					$menu_page_ids[]	= $menu_id;
					$menu_formatted[]	= $menu_item;
				}
			}

			$this->db->sql_query(
				'DELETE ' .
				'FROM ' . $this->prefix . 'menu ' .
				'WHERE user_id = ' . Ut::integer($user['user_id']) . ' ' .
					'AND page_id = ' . Ut::integer(($this->page['page_id'] ?? 0)));

			if (!$menu_formatted)
			{
				$this->set_menu(MENU_DEFAULT);
			}
		}

		$this->sess->menu			= $menu_formatted;
		$this->sess->menu_lang		= $this->user_lang;
		$this->sess->menu_page_id	= $menu_page_ids;
	}

	/**
	 * The menu of the visitor of the request.
	 *
	 * @return list<list<mixed>>|null	The items of the menu.
	 */
	function get_menu(): ?array
	{
		return @$this->sess->menu;
	}

	/**
	 * The ids of the pages of the menu of the visitor of the request.
	 *
	 * @return list<int>|null	The ids of the pages of the menu.
	 */
	function get_menu_links(): ?array
	{
		return @$this->sess->menu_page_id;
	}

	/**
	 * Whether the menu of the visitor of the request is the default menu.
	 *
	 * @return bool	Whether the menu of the visitor is the default menu.
	 */
	function get_menu_default(): bool
	{
		return (!isset($this->sess->menu_default)) || $this->sess->menu_default;
	}

	// TODO:
	//	- comments, system pages, methods (?)
	//	- url arguments ?profile= ['page_id', 'arguments']
	//	- add parameter for trail size in user settings ?
	// parse only once, without included pages (avoid call in run function!)
	//		$size	=
	/**
	 * Remember the page that the visitor visits in the trail of the visitor.
	 *
	 * @param int|null	$size	The number of the pages of the trail, null for
	 * 													the size that the wiki has chosen.
	 */
	function set_user_trail(?int $size = 5): void
	{
		// The trail of the visitor is the trail of the page of the request:
		// the core has no trail without a page.
		if (!$size || !isset($this->page['page_id']))
		{
			return;
		}

		$page_id = Ut::integer($this->page['page_id']);
		$page_tag = Ut::text($this->page['tag'] ?? '');
		$page_title = Ut::text($this->page['title'] ?? '');

		if (isset($this->sess->user_trail))
		{
			$count = count($this->sess->user_trail);

			if (!(isset($this->sess->user_trail[$count - 1][0])
				&&      $this->sess->user_trail[$count - 1][0] == $page_id))
			{
				// this is about navigation, remove double entries
				$trail = [];

				foreach ($this->sess->user_trail as $link)
				{
					if ($page_id != $link[0])
					{
						$trail[] = $link;
					}
				}

				if (count($trail) > $size)
				{
					$trail	= array_slice($trail, -$size);
				}

				// The page that the visitor visits now is the last page
				// of the trail: the trail is a list, the page is appended
				// to it.
				$trail[]					= [$page_id, $page_tag, $page_title];
				$this->sess->user_trail		= $trail;
			}
		}
		else
		{
			$this->sess->user_trail[] = [$page_id, $page_tag, $page_title];
		}
	}

	// user trail navigation
	//		call this function in your theme header or footer
	//		$separator	= &gt; »
	/**
	 * The trail of the visitor of the request.
	 *
	 * @param bool		$title		Whether the trail shows the titles of the pages.
	 * @param string		$separator	The text between the pages of the trail.
	 * @param bool		$linking	Whether the pages of the trail are links.
	 * @param int|null	$size		The number of the pages of the trail.
	 *
	 * @return string				The trail of the visitor.
	 */
	function get_user_trail(bool $title = false, string $separator = ' &gt; ', bool $linking = true, ?int $size = null): string
	{
		// don't call this inside the run function, it will also write all included pages
		// in the user trail because the engine parses them before it includes them
		$this->set_user_trail($size);

		if (isset($this->sess->user_trail))
		{
			$result		= [];
			$size		= (int) $size + 1;
			$i			= 0;

			// The page of the request is the last page of the trail: the
			// core may answer without a page of the request.
			$page_id	= Ut::integer(($this->page['page_id'] ?? 0));

			foreach ($this->sess->user_trail as $link)
			{
				if ($i < $size)
				{
					$item = $title ? $link[2] : $link[1];

					// The page of the request is not a link when the visitor
					// reads it: the trail shows the page of the request as
					// the text of the last entry.
					if ($linking
						&& (	$page_id != $link[0]
							|| $this->method != 'show'))
					{
						$item = $this->link($link[1], '', $item);
					}

					$result[] = '<bdi>' . $item . '</bdi>';
				}

				$i++;
			}

			return implode($separator, $result);
		}

		// The visitor has not visited a page yet: the trail is empty, not
		// missing.
		return '';
	}

	// MAINTENANCE
	function maintenance(): void
	{
		$now	= time();
		$update	= [];

		// purge referrers (once a day)
		if (($days = $this->db->referrers_purge_time) > 0
				&& $now > $this->db->maint_last_refs)
		{
			$this->db->sql_query(
				'DELETE ' .
				'FROM ' . $this->prefix . 'referrer ' .
				'WHERE referrer_time < ' . $this->db->date_sub($days, 'days'));

			$update['maint_last_refs'] = $now + 1 * DAYSECS;
			$this->log(7, $this->_t('LogReferrersPurged', SYSTEM_LANG));
		}

		// purge outdated pages revisions (once a week)
		if (($days = $this->db->pages_purge_time) > 0
				&& $now > $this->db->maint_last_oldpages)
		{
			$this->db->sql_query(
				'DELETE ' .
				'FROM ' . $this->prefix . 'revision ' .
				'WHERE modified < ' . $this->db->date_sub($days, 'days'));

			$update['maint_last_oldpages'] = $now + 7 * DAYSECS;
			$this->log(7, $this->_t('LogRevisionsPurged', SYSTEM_LANG));
		}

		// purge deleted pages (once per 3 days)
		if (($days = $this->db->keep_deleted_time) > 0
			&& $now > $this->db->maint_last_delpages)
		{
			[$pages, ] = $this->load_deleted_pages(1000, false);

			$remove	= [];
			$past	= $now - DAYSECS * $days;

			foreach ($pages as $page)
			{
				if (strtotime(Ut::text($page['modified'])) < $past)
				{
					$remove[] = Ut::integer($page['page_id']);
				}
			}

			if ($remove)
			{
				$this->delete_pages($remove);
				$this->log(7, $this->_t('LogDeletedPagesPurged', SYSTEM_LANG));
			}

			$update['maint_last_delpages'] = $now + 3 * DAYSECS;
		}

		// purge system log entries (once per 3 days)
		if (($days = $this->db->log_purge_time) > 0
			&& $now > $this->db->maint_last_log)
		{
			$this->db->sql_query(
				'DELETE ' .
				'FROM ' . $this->prefix . 'log ' .
				'WHERE log_time < ' . $this->db->date_sub($days, 'days'));

			$update['maint_last_log'] = $now + 3 * DAYSECS;

			$this->log(7, $this->_t('LogSystemLogPurged', SYSTEM_LANG));
		}

		// remove outdated pages cache, purge sql cache (once per hour)
		if ($now > $this->db->maint_last_cache)
		{
			// pages cache
			if (($ttl = $this->db->cache_ttl) > 0)
			{
				// clear from db
				$this->db->sql_query(
					'DELETE ' .
					'FROM ' . $this->prefix . 'cache ' .
					'WHERE cache_time < ' . $this->db->date_sub($ttl, 'seconds'));

				if (Ut::purge_directory(CACHE_PAGE_DIR, $ttl))
				{
					$this->log(7, $this->_t('LogCachedPagesPurged', SYSTEM_LANG));
				}
			}

			// sql query cache
			if (($ttl = $this->db->cache_sql_ttl) > 0)
			{
				if (Ut::purge_directory(CACHE_SQL_DIR, $ttl))
				{
					$this->log(7, $this->_t('LogSqlCachePurged', SYSTEM_LANG));
				}
			}

			$update['maint_last_cache'] = $now + 3600;
		}

		// purge expired cookie_tokens (once per 3 days)
		if ($now > $this->db->maint_last_session)
		{
			$this->db->sql_query(
				'DELETE ' .
				'FROM ' . $this->prefix . 'auth_token ' .
				'WHERE token_expires < ' . $this->db->utc_dt());

			$update['maint_last_session'] = $now + 3 * DAYSECS;
			$this->log(7, $this->_t('LogExpiredTokensPurged', SYSTEM_LANG));
		}

		$this->db->_set($update);
	}

	// MAIN EXECUTION ROUTINE
	/**
	 * The main execution routine of the wiki.
	 *
	 * @param string	$tag	The name of the page of the request.
	 * @param string	$method	The method of the request.
	 */
	function run(string $tag, string $method): void
	{
		// mandatory tls?
		if ($this->db->tls_implicit && !$this->http->tls_session)
		{
			$this->http->ensure_tls($this->href($method, $tag));
		}

		// clean _POST without csrf token
		$this->validate_post_token($tag);

		$user	= [];

		if (!$tag)
		{
			$tag = $this->db->root_page;
		}

		// autotasks
		if (Ut::rand(0, 99) < 5)
		{
			$this->maintenance();
		}

		// check IP validity
		if (   $this->get_user_setting('validate_ip')
			&& $this->get_user_setting('ip') != $this->http->ip)
		{
			// TODO: set and load lang??
			$this->log(1, '<strong><span class="cite">' .
				Ut::perc_replace(
					$this->_t('LogUserIPSwitched', SYSTEM_LANG),
					'<code>' . Ut::text($this->get_user_setting('user_name')) . '</code>',
					'<code>' . Ut::text($this->get_user_setting('ip')) . '</code>',
					'<code>' . $this->http->ip . '</code>'
				) . '</span></strong>');
			$this->logout_done = true;
			$this->logout_user();
			$this->login_page();
		}

		// start user session (usually already resolved by authenticate() in index.php)
		$user = $this->authenticate();

		// Cache policy after authenticate() / possible logout, so that the
		// directive matches the final identity (index.php already set it before
		// the cache lookup).
		$this->http->cache_policy();

 		// after get_user() checks -> $this->sess->user_profile
		// (security headers are also sent early in index.php, so that cache hits
		//  carry them as well; the guard inside http_security_headers() skips
		//  the second full send)
		$this->http->http_security_headers();

		// user settings
		// set user theme prior to user_lang to load theme lang files -> load_translation()
		if (!empty($user['theme']))
		{
			$this->db->theme		= Ut::text($user['theme']);
			$this->db->theme_url	= $this->db->base_path . Ut::file_path(THEME_DIR, $this->db->theme) . '/';
		}

		$this->user_lang		= $this->get_user_language();
		$this->user_lang_dir	= static::get_direction($this->user_lang);
		$this->set_language($this->user_lang, true);

		// SEO
		if (isset($_SERVER['HTTP_USER_AGENT']))
		{
			# preg_match('/robot|spider|crawler|curl|^$/i', $_SERVER['HTTP_USER_AGENT']));
			foreach ($this->search_engines as $engine)
			{
				if (stristr(Ut::text($_SERVER['HTTP_USER_AGENT']), $engine))
				{
					$this->resource['OuterLink2']	= '';
					$this->resource['Icon.Outer']	= '';
				}
			}
		}

		$page = $this->get_page($tag, $method);

		// create $this->page
		$this->set_page($page); // the only call

		if ($this->db->enable_referrers)
		{
			$this->log_referrer();
		}

		$this->set_menu();
		$this->set_page_settings();

		$this->charset = $this->get_charset();

		if (!$user)
		{
			// The visitor that is not logged in gets the validator of the page:
			// the answer of the server may come from the cache of the browser.
			$this->publish_page_validator();
		}

		if ($user && isset($this->page['page_id']))
		{
			$this->watch = $this->is_watched(Ut::integer($user['user_id']), Ut::integer($this->page['page_id']));
		}

		// check page watching
		$this->is_watched =
			($user
			&& $this->page
			&& (isset($this->watch['watch_id']) && $this->watch['watch_id']));

		// check revision hideing (1 - guests, 2 - registered users)
		$this->hide_revisions =
			($this->page
			&& !$this->is_admin()
			&& (   ($this->db->hide_revisions == 1 && !$this->get_user())
				|| ($this->db->hide_revisions == 2 && !$this->is_owner())));

		// forum page
		$this->forum =
			(bool) (preg_match('/' . $this->db->forum_cluster . '\/.+?\/.+/u', (string) $this->tag)
			|| (isset($this->page['comment_on_id']) && $this->page['comment_on_id']
				? preg_match('/' . $this->db->forum_cluster . '\/.+?\/.+/u', (string) $this->get_page_tag(Ut::integer($this->page['comment_on_id'])))
				: ''));

		// display page contents; machine representations publish their response
		// directly instead of rendering the HTML theme around it
		if (str_ends_with($this->method, '.xml') || $this->method === 'export.md')
		{
			echo $this->method($this->method);
		}
		else
		{
			$mode = match($this->method) {
				'print'				=> 'print',
				'wordprocessor'		=> 'wordprocessor',
				default				=> '',
			};

			// preload all links
			if (in_array($this->method, ['print', 'show', 'wordprocessor']))
			{
				$this->preload_links([Ut::integer($this->page['page_id'] ?? 0)], true);
			}
			// preload only default links
			else
			{
				$this->preload_links([], true);
			}

			$this->render_page_response($mode);
		}

		// goback feature
		$this->remember_go_back();

		// NB: never been here if redirect() called!
		$this->write_sitemap();
	}

	/**
	 * The page of the request.
	 *
	 * @param string	$tag	The name of the page of the request.
	 * @param string	$method	The method of the request.
	 *
	 * @return array<string, mixed>|null	The row of the page.
	 */
	function get_page(string $tag, string $method): ?array
	{
		$page = null;

		// permalink
		if ($method == 'hashid')
		{
			$method			= '';
			$ids			= explode('x', $tag);

			$revision_id	= $this->db->load_single(
				'SELECT revision_id ' .
				'FROM ' . $this->prefix . 'revision ' .
				'WHERE page_id = ' . (int) $ids[0] . ' ' .
					'AND version_id = ' . (int) $ids[1] . ' ' .
				'LIMIT 1');

			$revision_id	= $revision_id ? Ut::integer($revision_id['revision_id'] ?? 0) : 0;
			$page			= $this->load_page('', (int) $ids[0], $revision_id, null, null, $this->is_admin());

			if ($page)
			{
				$this->method			= 'show';
				$this->tag				= Ut::text($page['tag']);
				$_GET['revision_id']	= $revision_id;
			}
		}

		if (!$page)
		{
			if (!($this->method = trim($method)))
			{
				$this->method = 'show';
			}

			// normalize & sanitize page tag
			$this->sanitize_page_tag($tag);

			$revision_id	= Ut::integer(($_GET['revision_id'] ?? ''));
			$deleted		= $this->is_admin();

			// load page
			$page			= $this->load_page($tag, 0, $revision_id, null, null, $deleted);

			// no available revision
			if ($revision_id && empty($page['tag']))
			{
				$page		= $this->load_page($tag, 0, 0, null, null, $deleted);
			}

			// invalid namespace
			if (empty($page) && !$tag)
			{
				$this->http->status(404);
				$this->set_message($this->_t('InvalidNamespace'), 'error');
				$this->ensure_page();
			}

			$this->tag		= $tag;
		}

		return $page;
	}

	function set_page_settings(): void
	{
		if ($this->page)
		{
			// override with perpage settings
			$page_options = [
				'allow_rawhtml',
				'disable_safehtml',
				'footer_comments',
				'footer_files',
				'hide_index',
				'hide_toc',
				'theme',
				'tree_level',
				'typografica',
			];

			foreach ($page_options as $key)
			{
				// ignore perpage page settings with empty / null as value
				if (!Ut::is_empty($val = $this->page[$key]))
				{
					$this->db[$key] = $val;
				}
			}

			if ($this->page['theme'])
			{
				$this->db->theme_url = $this->db->base_path . Ut::file_path(THEME_DIR, $this->db->theme) . '/';
				// reload theme language files
				$this->set_language($this->user_lang, true, false, true);
			}

			// set page categories, this defines the $categories object property array
			$categories = $this->load_categories(Ut::integer($this->page['page_id']));

			// The categories of the page that the core has shown before are
			// stale: the core must not name them for the page that it shows
			// now.
			unset($this->categories[OBJECT_PAGE]);

			foreach ($categories as $word)
			{
				$this->categories[OBJECT_PAGE][Ut::integer($word['category_id'])] = Ut::text($word['category']);
			}

			unset($categories, $word);
		}
	}

	// TOC MANIPULATIONS
	/**
	 * The table of the contents of the page of the request.
	 *
	 * @param array<int, list<string>>	$toc	The items of the table of the contents.
	 */
	function set_toc_array(array $toc): void
	{
		$this->body_toc = '';

		foreach ($toc as $k => $v)
		{
			$toc[$k] = implode('<h-item>', $v);
		}

		// the last <h-end> ensures there is no empty body_toc in database
		$this->body_toc = implode('<h-end>' . "\n", $toc) . '<h-end>' . "\n";
	}

	/**
	 * The table of the contents of a page of the wiki.
	 *
	 * @param string		$tag	The name of the page.
	 * @param int			$from	The level of the first heading of the table.
	 * @param int			$to		The level of the last heading of the table.
	 * @param int|string	$link	The address of the page, -1 for the address of the core.
	 *
	 * @return array<int, array<int, mixed>>	The items of the table of the contents.
	 */
	function build_toc(string $tag, int $from, int $to, int|string $link = -1): array
	{
		$_toc = [];

		if (isset($this->tocs[$tag]))
		{
			return $this->tocs[$tag];
		}

		$page = $this->load_page($tag);

		if (!$page)
		{
			// The page of the table of the contents does not exist: the table
			// is empty. The core must not read the page that is not there.
			$this->tocs[$tag] = [];

			return [];
		}

		if ($link === -1)
		{
			// The core may build the table of the contents outside of a page
			// of the request: there is no name of the page then.
			$_link = (($this->page['tag'] ?? '') != $page['tag']) ? $this->href('', Ut::nullable_text($page['tag'])) : '';
		}
		else
		{
			$_link = (string) $link;
		}

		$page['body_toc']	= $page['body_toc'] ?? '';

		/**
		 * The items of the table of the contents of the page.
		 *
		 * @var list<array<int, string>> $toc
		 */
		$toc				= [];

		foreach (explode('<h-end>' . "\n", Ut::text($page['body_toc'])) as $toc_item)
		{
			$toc[] = explode('<h-item>', $toc_item);
		}

		foreach ($toc as $toc_item)
		{
			if (isset($toc_item[2]))
			{
				// '(include)' - included toc
				if ($toc_item[2] == IS_INCLUDE)
				{
					if (!in_array($toc_item[0], $this->toc_context))
					{
						if ($toc_item[0] != $this->tag)
						{
							$this->toc_context[] = $toc_item[0];
							$_toc = array_merge($_toc, $this->build_toc($toc_item[0], $from, $to, $link));
							array_pop($this->toc_context);
						}
					}
				}
				else
				{
					// '(p)' - paragraph
					if ($toc_item[2] == IS_PARAGRAPH)
					{
						$toc_item[3]	= $_link;
						$_toc[]		= $toc_item;
					}
					else
					{
						if (($toc_item[2] >= $from) && ($toc_item[2] <= $to))
						{
							$toc_item[3]	= $_link;
							$toc_item[1]	= $this->format($toc_item[1], 'post_wacko');
							$_toc[]		= $toc_item;
						}
					}
				}
			}
		}

		$this->tocs[$tag] = $_toc;
		return $_toc;
	}

	// numerating toc using prepared "$this->post_wacko_toc"
	/**
	 * The numbers of the table of the contents of the page of the request.
	 *
	 * @param string	$what	The text of the page.
	 *
	 * @return string	The text with the numbers of the table of the contents.
	 */
	function numerate_toc(string $what): string
	{
		if (!is_array($this->post_wacko_action))
		{
			return $what;
		}

		// #1. hash toc
		$hash = [];

		foreach ((array) $this->post_wacko_toc as $v)
		{
			$hash[Ut::text($v[0])] = $v;
		}

		$this->post_wacko_toc_hash = &$hash;

		if (isset($this->post_wacko_action['toc']))
		{
			// #2. find all <hX id="h1249-1" class="heading"></hX> & guide them in subroutine
			//	notice that complex regexp is copied & duplicated in formatter/paragrafica (subject to refactor)
			$what = preg_replace_callback(
				"!(<h(\d) id=\"(h\d+-\d+)\" class=\"heading\">(.*?)" .
					"<a class=\"self-link\" href=\"#h\d+-\d+\"></a>)!i",
				[&$this, 'numerate_toc_callback_toc'], $what) ?? $what;
		}

		if (isset($this->post_wacko_action['p']))
		{
			// #2. find all <p id="p1249-1" class="auto"> & guide them in subroutine
			//	notice that complex regexp is copied & duplicated in formatter/paragrafica (subject to refactor)
			$what = preg_replace_callback("!(<p id=\"(p\d+-\d+)\" class=\"auto\">(.+?)</p>)!is",
				[&$this, 'numerate_toc_callback_p'], $what) ?? $what;
		}

		return $what;
	}

	/**
	 * The number of a heading of the table of the contents.
	 *
	 * @param array<string>	$matches	The matches of the pattern of the heading.
	 *
	 * @return string					The heading with its number.
	 */
	function numerate_toc_callback_toc(array $matches): string
	{
		return
			'<h' . Ut::text($matches[2]) . ' id="' . Ut::text($matches[3]) . '" class="heading">' .
				(Ut::text($this->post_wacko_toc_hash[$matches[3]][1] ?? $matches[4])) .
				'<a class="self-link" href="#' . Ut::text($matches[3]) . '"></a>';
	}

	/**
	 * The number of a paragraph of the table of the contents.
	 *
	 * @param array<string>	$matches	The matches of the pattern of the paragraph.
	 *
	 * @return string					The paragraph with its number.
	 */
	function numerate_toc_callback_p(array $matches): string
	{
		$style_name = Ut::text(($this->post_wacko_action['p'] ?? 'before'));

		if (!isset($this->paragrafica_styles[$style_name]))
		{
			// The style of the paragraphs is the one of the wiki: the visitor
			// must not be able to break the page with a style that the wiki
			// does not know.
			$style_name	= 'before';

			if (is_array($this->post_wacko_action))
			{
				$this->post_wacko_action['p'] = $style_name;
			}
		}

		$style = $this->paragrafica_styles[$style_name];

		$len	= strlen((string) $this->post_wacko_maxp);

		// The paragraph that the table of the contents does not know has no
		// number: the core must not end the request with an error.
		$number	= $this->post_wacko_toc_hash[$matches[2]][66] ?? null;

		$link	= '<a href="#' . $matches[2] . '">' .
					($number === null
						? ''
						: mb_str_pad(Ut::text($number), $len, '0', STR_PAD_LEFT)
					) .
				  '</a>';

		foreach ($this->paragrafica_patches[$style_name] as $v)
		{
			$style[$v] = str_replace('##', $link, $style[$v]);
		}

		return
			$style['_before'] .
			'<p id=' . $matches[2] . ' class="auto">' .
				$style['before'] . $matches[3] . $style['after'] .
			'</p>' .
			$style['_after'];
	}

	// BREADCRUMBS -- navigation inside WackoClusters
	function get_page_path(?string $tag = null, bool $titles = false, string $separator = '/', bool $linking = true, bool $root_page = false): string
	{
		$tag		??= $this->tag;

		if (!$tag)
		{
			// The core may work outside of a page request: there is no
			// page then and the path of the page is empty.
			return '';
		}

		$result		= [];
		$is_root	= false;

		// check if the page is the home page
		if ($this->db->root_page == $tag)
		{
			$is_root = true;
		}

		// adds home page in front of breadcrumbs or the page is the home page
		if ($is_root || $root_page)
		{
			$result[] = $this->compose_link_to_page($this->db->root_page);
		}

		if (!$is_root)
		{
			$link = '';

			foreach (explode('/', $tag) as $n => $step)
			{
				if ($link)
				{
					$link .= '/';
				}

				$link .= $step;

				// skip the home page: it is already in front of the path
				if ($root_page && $n < 1 && !strcasecmp($this->db->root_page, $step))
				{
					continue;
				}

				$item = $titles? $this->get_page_title($link) : $this->add_spaces($step);

				// The page itself is not a link: the visitor is already
				// there. The page of the request is a link when the
				// visitor is not looking at it (the form of the edit,
				// for example).
				if ($linking
					&& (	$link != $tag
						|| ($tag === $this->tag && $this->method != 'show')))
				{
					// The name of the parent is the full name of the
					// page: a link without the leading slash would
					// point to the page below the cluster of the
					// visitor.
					$item = $this->link('/' . $link, '', $item);
				}
				else
				{
					$item = $this->add_spaces($item);
				}

				$result[] = '<bdi>' . $item . '</bdi>';
			}
		}

		return implode($separator, $result);
	}

	// $page_id is preferred, $tag next
	function get_page_title(string $tag = '', int $page_id = 0): string
	{
		$tag	= mb_trim($tag, '/');
		$title	= null;

		if ($tag || $page_id)
		{
			$page = $this->db->load_single(
				'SELECT title ' .
				'FROM ' . $this->prefix . 'page ' .
				'WHERE ' . ($page_id
					? 'page_id	= ' . (int) $page_id . ' '
					: 'tag		= ' . $this->db->q($tag) . ' ') .
				'LIMIT 1');

			$title = Ut::nullable_text($page['title'] ?? null);
		}
		else if ($this->page)
		{
			$title = Ut::nullable_text(@$this->page['title']);
		}

		// default page title is just page's WikiName
		return $title
				?: $this->create_title_from_tag(($tag ?: Ut::text($this->tag)));
	}

	// creates page title from tag: /Path/To/WikiName -> Wiki Name
	function create_title_from_tag(string $tag): string
	{
		// The name of the page is the last part of its name: the pages
		// of the wiki have no slash in their name.
		$position	= mb_strrpos($tag, '/');

		return $this->add_spaces_title(mb_trim(mb_substr($tag, $position === false ? 0 : $position), '/'));
	}

	// CLONE / RENAMING / MOVING

	/**
	 * Copy a page under a new name.
	 *
	 * @param string	$tag		The name of the page that is copied.
	 * @param string	$clone_tag	The name of the copy.
	 * @param string	$edit_note	The summary of the change.
	 *
	 * @return string|false|null		The body of the copy, false when the copy was not made.
	 */
	function clone_page(string $tag, string $clone_tag, string $edit_note = ''): string|false|null
	{
		if (!$tag || !$clone_tag)
		{
			return false;
		}

		// load page and site information
		$page		= $this->load_page($tag);
		$new_tag	= $clone_tag;

		$this->clear_cache_wanted_page($clone_tag);		// STS what's that wanted stuff?!

		if (!$page)
		{
			// The page that is to be cloned is not there.
			return false;
		}

		return
			// save
			$this->save_page($new_tag, Ut::text($page['body']), Ut::text($page['title']), $edit_note, false, 0, 0, 0, Ut::text($page['page_lang']), false, '');
	}

	function rename_page(string $tag, string $new_tag): bool
	{
		if (!$tag || !$new_tag)
		{
			return false;
		}

		// determine the page depth
		$new_depth = $this->get_page_depth($new_tag);

		// determine the page_id of the parent page
		$parent_id	= $this->get_parent_id($new_tag);

		// the id of the page that is renamed
		$page_id	= $this->get_page_id($tag);

		$renamed	=
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'revision SET ' .
					'tag		= ' . $this->db->q($new_tag) . ' ' .
				'WHERE tag		= ' . $this->db->q($tag) . ' ')
			&&
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'page SET ' .
					'tag		= ' . $this->db->q($new_tag) . ', ' .
					'parent_id	= ' . (int) $parent_id . ', ' .
					'depth		= ' . (int) $new_depth . ' ' .
				'WHERE tag		= ' . $this->db->q($tag) . ' ');

		if ($renamed && $page_id)
		{
			// The page has a new name: the cached copy of the page, the
			// cached name of the page and the cached id of the old name of the
			// page are stale.
			$this->clear_page_cache((int) $page_id, $tag);
			$this->page_tag_cache[(int) $page_id] = $new_tag;
			$this->page_id_cache[$new_tag] = (int) $page_id;

			// The page that was wanted under its new name is there now: the
			// core must not remember that the page did not exist.
			$this->clear_cache_wanted_page($new_tag);
			$this->clear_cache_wanted_page('', (int) $page_id);

			// The published cache of the old and of the new name of the page
			// is stale.
			$this->invalidate_published_cache($tag);
			$this->invalidate_published_cache($new_tag);

			// The links that point to the page must know the new name of the
			// page: the pages that link to the page are the referrers of the
			// page. The links that were written while the page did not exist
			// hold its old name only.
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'page_link SET ' .
					'to_tag		= ' . $this->db->q($new_tag) . ' ' .
				'WHERE to_page_id = ' . (int) $page_id . ' ' .
					'OR to_tag = ' . $this->db->q($tag)
			);

			// The pages of the old name and of the new name: the core knows
			// their parent now. The pages of a cluster that is renamed are
			// renamed one after the other: the parent of a page is not
			// always there when the page is renamed.
			$this->set_page_parents($tag);
			$this->set_page_parents($new_tag);
		}

		return $renamed;
	}

	/**
	 * Keep a page out of the index of the search engines.
	 *
	 * @param int $page_id The id of the page.
	 */
	function set_noindex(int $page_id): void
	{
		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'page SET ' .
				'noindex	= 1 ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
			$this->db->limit());

		// The core has changed the page: the cached copy of the page is
		// stale, the core must not serve it any more.
		$this->clear_page_cache($page_id);
	}

	// REMOVALS
	/**
	 * The rights of a page of the wiki are gone.
	 *
	 * @param string	$tag		The name of the page.
	 * @param bool	$cluster	Whether the pages below the page belong to the cluster as well.
	 */
	function remove_acls(string $tag, bool $cluster = false): bool
	{
		if (!$tag)
		{
			return false;
		}

		// The pages whose rights are gone: the core must not serve them.
		$pages = $this->db->load_all(
			'SELECT page_id ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE tag = ' . $this->db->q($tag) . ' ' .
				($cluster === true
					? 'OR tag LIKE ' . $this->db->q($tag . '/%') . ' '
					: '')
		);

		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'acl ' .
			'WHERE page_id IN (' .
				'SELECT a.page_id ' .
				'FROM ' . $this->prefix . 'acl a ' .
					'LEFT JOIN ' . $this->prefix . 'page p ' .
						'ON (a.page_id = p.page_id) ' .
				'WHERE p.tag = ' . $this->db->q($tag) . ' ' .
					($cluster === true
						? 'OR p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
						: '') .
			')');

		// The rights of the pages are gone: the core must not serve the
		// rights that it has read before the removal.
		foreach ($pages as $page)
		{
			$this->clear_acl_cache(Ut::integer($page['page_id']));
		}

		return true;
	}

	/**
	 * The rights of the pages of the wiki are gone.
	 *
	 * @param list<int>	$page_ids	The ids of the pages.
	 * @param bool		$dontkeep	Whether the rights are removed for good.
	 */
	function delete_acls(array $page_ids, bool $dontkeep = false): void
	{
		if ($dontkeep)
		{
			$this->db->sql_query(
				'DELETE ' .
				'FROM ' . $this->prefix . 'acl ' .
				'WHERE page_id IN (' . $this->ids_string($page_ids) . ')');

			// The rights of the pages are gone: the core must not serve the
			// rights that it has read before the removal.
			foreach ($page_ids as $page_id)
			{
				$this->clear_acl_cache((int) $page_id);
			}
		}
	}

	/**
	 * The pages of the wiki are gone for good.
	 *
	 * @param list<int>	$pages	The ids of the pages.
	 */
	function delete_pages(array $pages): void
	{
		if (!$pages)
		{
			return;
		}

		$rev        = array_flip($this->page_id_cache);
		$page_ids   = [];

		foreach ($pages as $page_id)
		{
			$page_ids[] = (int) $page_id;

			// The page is gone: the core must not serve it any more.
			$this->clear_page_cache((int) $page_id, (string) ($rev[$page_id] ?? ''));

			// The owner of the page is gone: the core must not serve it any
			// more.
			unset($this->owner_id_cache[(int) $page_id]);
		}

		// The pages that are gone: the counters of their owners must know
		// about them.
		$gone = $this->db->load_all(
			'SELECT page_id, tag, owner_id, comment_on_id ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE page_id IN (' . $this->ids_string($page_ids) . ')'
		);

		// The versions that are gone: the counters of the users who have
		// written them must know about them.
		$versions = $this->db->load_all(
			'SELECT DISTINCT user_id ' .
			'FROM ' . $this->prefix . 'revision ' .
			'WHERE page_id IN (' . $this->ids_string($page_ids) . ')'
		);

		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE page_id IN (' . $this->ids_string($page_ids) . ')');

		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'revision ' .
			'WHERE page_id IN (' . $this->ids_string($page_ids) . ')');

		// The watches of the pages that are gone: a watch of a page that
		// does not exist any more is a watch of nothing. The rows of the
		// watches would live on without the page that they watch, and the
		// list of the watched pages would show a page without a name.
		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'watch ' .
			'WHERE page_id IN (' . $this->ids_string($page_ids) . ')');

		foreach ($gone as $page)
		{
			$this->update_counters_of_page($page, Ut::integer(($page['comment_on_id'] ?? 0)));

			// The pages that are below the page that is gone: they know that
			// their parent is not there any more.
			$this->set_page_parents(Ut::text(($page['tag'] ?? '')));
		}

		foreach ($versions as $version)
		{
			$this->update_revisions_count(0, Ut::integer(($version['user_id'] ?? 0)));
		}
	}

	function remove_page(int $page_id, bool $dontkeep = false): bool
	{
		if (!$page_id || !($page = $this->load_page('', $page_id)))
		{
			return false;
		}

		// The page that is removed: the core must know what it is, the
		// caller does not have to tell it.
		$comment_on_id = Ut::integer(($page['comment_on_id'] ?? 0));

		// The page is gone: the core must not serve the copy that it has
		// cached, the name of the page or the owner of the page any more.
		$this->clear_page_cache((int) $page_id, Ut::text(($page['tag'] ?? '')));
		unset($this->owner_id_cache[$page_id]);

		// The published cache of the page is stale. A comment is shown on the
		// page that it comments: the cache of that page is stale too.
		$published_tag = $comment_on_id
			? (string) ($this->get_page_tag($comment_on_id) ?? '')
			: Ut::text(($page['tag'] ?? ''));

		$this->invalidate_published_cache($published_tag);

		// store a copy in revision
		if ($this->db->store_deleted_pages && !$dontkeep)
		{
			// unlink comment tag
			$page['comment_on_id']	= 0; // XXX: obsolete

			// saving original
			$this->save_revision($page);

			// saving updated for the current user and flag it as deleted
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'page SET ' .
					'modified	= ' . $this->db->utc_dt() . ', ' .
					'ip			= ' . $this->db->q($this->get_user_ip()) . ', ' .
					'deleted	= 1, ' .
					'user_id	= ' . (int) $this->get_user_id() . ' ' .
				'WHERE page_id	= ' . (int) $page_id . ' ' .
				$this->db->limit());

			// The counters of the page and of its owner must know that the
			// page is gone: the core owns the counters.
			$this->update_counters_of_page($page, $comment_on_id);
		}
		else
		{
			// The rows of the page are gone: the core updates the counters
			// of the pages and of the versions that vanish with them.
			$this->delete_pages([$page_id]);
		}

		return true;
	}

	/**
	 * A version of a page of the wiki is removed.
	 *
	 * @param int	$page_id		The id of the page.
	 * @param int	$revision_id	The id of the version.
	 * @param bool	$dontkeep	Whether the version is removed for good.
	 */
	function remove_revision(int $page_id, int $revision_id, bool $dontkeep = false): bool
	{
		if (!$page_id)
		{
			return false;
		}

		// The version that is removed: the core needs to know it to update
		// the counters of the page and of the user that wrote it.
		$revision = $this->db->load_single(
			'SELECT user_id FROM ' . $this->prefix . 'revision ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
				'AND revision_id = ' . (int) $revision_id . ' ' .
			'LIMIT 1'
		);

		if (!$revision)
		{
			return false;
		}

		if ($this->db->store_deleted_pages && !$dontkeep)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'revision SET ' .
					'deleted	= 1 ' .
				'WHERE page_id = ' . (int) $page_id . ' ' .
					'AND revision_id = ' . (int) $revision_id . ' ' .
				$this->db->limit());
		}
		else
		{
			$this->db->sql_query(
				'DELETE ' .
				'FROM ' . $this->prefix . 'revision ' .
				'WHERE page_id = ' . (int) $page_id . ' ' .
					'AND revision_id = ' . (int) $revision_id . ' ' .
				$this->db->limit());
		}

		// The counter of the versions must know that the version is gone.
		$this->update_revisions_count(Ut::integer($page_id), Ut::integer(($revision['user_id'] ?? 0)));

		return true;
	}

	/**
	 * The versions of the pages of the wiki are removed.
	 *
	 * @param string	$tag		The name of the page.
	 * @param bool	$cluster	Whether the pages below the page belong to the cluster as well.
	 * @param bool	$dontkeep	Whether the versions are removed for good.
	 */
	function remove_revisions(string $tag, bool $cluster = false, bool $dontkeep = false): bool
	{
		if (!$tag)
		{
			return false;
		}

		// The versions that are removed: the core needs to know them to
		// update the counters of their pages and of their users.
		$versions = $this->db->load_all(
			'SELECT DISTINCT page_id, user_id ' .
			'FROM ' . $this->prefix . 'revision ' .
			'WHERE tag = ' . $this->db->q($tag) . ' ' .
				($cluster === true
					? 'OR tag LIKE ' . $this->db->q($tag . '/%') . ' '
					: '')
		);

		if ($this->db->store_deleted_pages && !$dontkeep)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'revision SET ' .
					'deleted	= 1 ' .
				'WHERE tag = ' . $this->db->q($tag) . ' ' .
					($cluster === true
						? 'OR tag LIKE ' . $this->db->q($tag . '/%') . ' '
						: '') );
		}
		else
		{
			$this->db->sql_query(
				'DELETE ' .
				'FROM ' . $this->prefix . 'revision ' .
				'WHERE tag = ' . $this->db->q($tag) . ' ' .
					($cluster
						? 'OR tag LIKE ' . $this->db->q($tag . '/%') . ' '
						: ''));
		}

		// The counters of the versions must know that the versions are gone.
		foreach ($versions as $version)
		{
			$this->update_revisions_count(Ut::integer($version['page_id']), Ut::integer(($version['user_id'] ?? 0)));
		}

		return true;
	}

	/**
	 * The comments of the pages of the wiki are removed.
	 *
	 * @param string	$tag		The name of the page.
	 * @param bool	$cluster	Whether the pages below the page belong to the cluster as well.
	 * @param bool	$dontkeep	Whether the comments are removed for good.
	 */
	function remove_comments(string $tag, bool $cluster = false, bool $dontkeep = false): bool
	{
		if (!$tag)
		{
			return false;
		}

		if ($comments = $this->db->load_all(
			'SELECT a.page_id, a.owner_id ' .
			'FROM ' . $this->prefix . 'page a ' .
				'INNER JOIN ' . $this->prefix . 'page b ON (a.comment_on_id = b.page_id) ' .
			'WHERE b.tag = ' . $this->db->q($tag) . ' ' .
				($cluster === true
					? 'OR b.tag LIKE ' . $this->db->q($tag . '/%') . ' '
					: '') )
		)
		{
			// The users whose comments are removed: the counters of their
			// comments must know that the comments are gone.
			$owners = [];
			$page_ids = [];

			foreach ($comments as $comment)
			{
				$page_ids[] = Ut::integer($comment['page_id']);
				$owners[Ut::integer($comment['owner_id'])] = true;
				$this->remove_page(Ut::integer($comment['page_id']), $dontkeep);
			}

			$this->delete_acls($page_ids, $dontkeep);

			foreach (array_keys($owners) as $owner_id)
			{
				$this->update_comments_count(0, $owner_id);
			}
		}

		// reset comments count
		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'page SET ' .
				'comments	= 0, ' .
				'commented	= NULL ' .
			'WHERE tag = ' . $this->db->q($tag) . ' ' .
				($cluster === true
					? 'OR tag LIKE ' . $this->db->q($tag . '/%') . ' '
					: '') );

		return true;
	}

	/**
	 * The bookmarks of the pages of the wiki are removed.
	 *
	 * @param string	$tag		The name of the page.
	 * @param bool	$cluster	Whether the pages below the page belong to the cluster as well.
	 */
	function remove_menu_items(string $tag, bool $cluster = false): bool
	{
		if (!$tag)
		{
			return false;
		}

		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'menu ' .
			'WHERE page_id IN (' .
				'SELECT page_id ' .
				'FROM ' . $this->prefix . 'page ' .
				'WHERE tag = ' . $this->db->q($tag) . ' ' .
				($cluster === true
					? 'OR tag LIKE ' . $this->db->q($tag . '/%') . ' '
					: '') .
			')');

		return true;
	}

	/**
	 * The watches of the pages of the wiki are removed.
	 *
	 * @param string	$tag		The name of the page.
	 * @param bool	$cluster	Whether the pages below the page belong to the cluster as well.
	 */
	function remove_watches(string $tag, bool $cluster = false): bool
	{
		if (!$tag)
		{
			return false;
		}

		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'watch ' .
			'WHERE page_id IN (' .
				'SELECT w.page_id ' .
				'FROM ' . $this->prefix . 'watch w ' .
					'LEFT JOIN ' . $this->prefix . 'page p ' .
						'ON (w.page_id = p.page_id) ' .
				'WHERE p.tag = ' . $this->db->q($tag) . ' ' .
					($cluster === true
						? 'OR p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
						: '') .
			')');

		return true;
	}

	/**
	 * The links of the pages of the wiki are removed.
	 *
	 * @param string	$tag		The name of the page.
	 * @param bool	$cluster	Whether the pages below the page belong to the cluster as well.
	 */
	// removes all associated page links
	function remove_links(string $tag, bool $cluster = false): bool
	{
		if (!$tag)
		{
			return false;
		}

		// external links
		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'external_link ' .
			'WHERE page_id IN (' .
				'SELECT l.page_id ' .
				'FROM ' . $this->prefix . 'external_link l ' .
					'LEFT JOIN ' . $this->prefix . 'page p ' .
						'ON l.page_id = p.page_id  ' .
				'WHERE p.tag = ' . $this->db->q($tag) . ' ' .
				($cluster === true
					? 'OR p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
					: '') .
			')');

		// file links
		$this->remove_file_link(null, $tag, $cluster);

		// internal links
		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'page_link ' .
			'WHERE from_page_id IN (' .
				'SELECT l.from_page_id ' .
				'FROM ' . $this->prefix . 'page_link l ' .
					'LEFT JOIN ' . $this->prefix . 'page p ' .
						'ON l.from_page_id = p.page_id ' .
				'WHERE p.tag = ' . $this->db->q($tag) . ' ' .
				($cluster === true
					? 'OR p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
					: '') .
			')');

		return true;
	}

	/**
	 * The links to the files of the wiki are removed.
	 *
	 * @param int|null		$file_id	The id of the file.
	 * @param string|null	$tag		The name of the page.
	 * @param bool			$cluster	Whether the pages below the page belong to the cluster as well.
	 */
	function remove_file_link(?int $file_id = null, ?string $tag = null, bool $cluster = false): bool
	{
		if ($tag)
		{
			$this->db->sql_query(
				'DELETE ' .
				'FROM ' . $this->prefix . 'file_link ' .
				'WHERE page_id IN (' .
					'SELECT l.page_id ' .
					'FROM ' . $this->prefix . 'file_link l ' .
						'LEFT JOIN ' . $this->prefix . 'page p ' .
							'ON l.page_id = p.page_id ' .
					'WHERE p.tag = ' . $this->db->q($tag) . ' ' .
					($cluster === true
						? 'OR p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
						: '') .
				')');

			return true;
		}
		else if ($file_id)
		{
			$this->db->sql_query(
				'DELETE ' .
				'FROM ' . $this->prefix . 'file_link ' .
				'WHERE file_id = ' . (int) $file_id . ' ');

			return true;
		}
		else
		{
			return false;
		}
	}

	/**
	 * Removes the categories of a page of the wiki.
	 *
	 * The categories of the files are kept: a file and a page may have the
	 * same id.
	 *
	 * @param string $tag     The name of the page.
	 * @param bool   $cluster Whether the pages below the page belong to the cluster as well.
	 */
	function remove_page_categories(string $tag, bool $cluster = false): bool
	{
		if (!$tag)
		{
			return false;
		}

		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'category_assignment ' .
			'WHERE object_type_id = 1 ' .
				'AND object_id IN (' .
					'SELECT k.object_id ' .
					'FROM ' . $this->prefix . 'category_assignment k ' .
						'LEFT JOIN ' . $this->prefix . 'page p ' .
							'ON (k.object_id = p.page_id) ' .
					'WHERE (p.tag = ' . $this->db->q($tag) . ' ' .
						($cluster === true
							? 'OR p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
							: '') . ') ' .
						'AND k.object_type_id = 1' .
					')');

		return true;
	}

	/**
	 * Removes the categories of an object of the wiki.
	 *
	 * @param int $object_id The id of the object.
	 * @param int $type_id   The type of the object.
	 */
	function remove_category_assignments(int $object_id, int $type_id): bool
	{
		if (!$object_id && !$type_id)
		{
			return false;
		}

		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'category_assignment ' .
			'WHERE object_id = ' . (int) $object_id . ' ' .
				'AND object_type_id = ' . (int) $type_id);

		return true;
	}

	/**
	 * The referrers of the pages of the wiki are removed.
	 *
	 * @param string	$tag		The name of the page.
	 * @param bool	$cluster	Whether the pages below the page belong to the cluster as well.
	 */
	function remove_referrers(string $tag, bool $cluster = false): bool
	{
		if (!$tag)
		{
			return false;
		}

		$this->db->sql_query(
			'DELETE ' .
			'FROM ' . $this->prefix . 'referrer ' .
			'WHERE page_id IN (' .
				'SELECT r.page_id ' .
				'FROM ' . $this->prefix . 'referrer r ' .
					'INNER JOIN ' . $this->prefix . 'page p ' .
						'ON r.page_id = p.page_id ' .
				'WHERE p.tag = ' . $this->db->q($tag) . ' ' .
				($cluster === true
					? 'OR p.tag LIKE ' . $this->db->q($tag . '/%') . ' '
					: '') .
			')');

		return true;
	}

	/**
	 * The files of the pages of the wiki are removed.
	 *
	 * @param string	$tag		The name of the page.
	 * @param bool	$cluster	Whether the pages below the page belong to the cluster as well.
	 * @param bool	$dontkeep	Whether the files are removed for good.
	 */
	// removes all files attached to a page
	function remove_files_perpage(string $tag, bool $cluster = false, bool $dontkeep = false): bool
	{
		if (!$tag)
		{
			return false;
		}

		$pages = $this->db->load_all(
			'SELECT page_id ' .
			'FROM ' . $this->prefix . 'page ' .
			'WHERE tag = ' . $this->db->q($tag) . ' ' .
				($cluster === true
					? 'OR tag LIKE ' . $this->db->q($tag . '/%') . ' '
					: '') );

		foreach ($pages as $page)
		{
			// get filenames
			$files = $this->db->load_all(
				'SELECT file_id, page_id, user_id, file_name, file_ext ' .
				'FROM ' . $this->prefix . 'file ' .
				'WHERE page_id = ' . Ut::integer($page['page_id']));

			// The users whose files are removed: the core needs to know them
			// to update the counters of the files that they have.
			$user_ids = [];

			foreach ($files as $file)
			{
				$user_ids[Ut::integer($file['user_id'])] = Ut::integer($file['user_id']);
			}

			// store a copy in ...
			if ($this->db->store_deleted_pages && !$dontkeep)
			{
				// TODO: moved file to backup folder
				foreach ($files as $file)
				{
					// moved file to backup folder

					$this->remove_file_meta($file);
				}

				// flag record as deleted in DB
				$this->db->sql_query(
					'UPDATE ' . $this->prefix . 'file SET ' .
						'deleted	= 1 ' .
					'WHERE page_id = ' . Ut::integer($page['page_id']));
			}
			else
			{
				foreach ($files as $file)
				{
					// remove from FS
					$file_name = Ut::file_path(UPLOAD_LOCAL_DIR, '@' .
						Ut::text($page['page_id']) . '@' . Ut::text($file['file_name']));

					@unlink($file_name);

					$this->remove_file_meta($file);
				}

				clearstatcache();

				// remove from DB
				$this->db->sql_query(
					'DELETE ' .
					'FROM ' . $this->prefix . 'file ' .
					'WHERE page_id = ' . Ut::integer($page['page_id']));
			}

			// The counter of the files of the page.
			$this->update_files_count(Ut::integer($page['page_id']), 0);

			// The counters of the users whose files are gone.
			foreach ($user_ids as $user_id)
			{
				$this->update_files_count(0, $user_id);
			}

			// The files are gone: the core must not serve the copies that it
			// has cached any more.
			$this->clear_file_cache(Ut::integer($page['page_id']));
		}

		return true;
	}

	/**
	 * A file of the wiki is removed.
	 *
	 * @param int	$file_id		The id of the file.
	 * @param bool	$dontkeep	Whether the file is removed for good.
	 */
	function remove_file(int $file_id, bool $dontkeep = false): bool
	{
		$message = '';

		if (!$file_id)
		{
			return false;
		}

		// get filenames
		$file = $this->db->load_single(
			'SELECT file_id, page_id, user_id, file_name, file_ext ' .
			'FROM ' . $this->prefix . 'file ' .
			'WHERE file_id = ' . (int) $file_id . ' ' .
			'LIMIT 1');

		// The file is not there: the core must not remove what does not
		// exist.
		if (!$file)
		{
			return false;
		}

		if ($this->db->store_deleted_pages && !$dontkeep)
		{
			// TODO: moved file to backup folder

			// flag record as deleted in DB
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'file SET ' .
					'deleted	= 1 ' .
				'WHERE file_id = ' . Ut::integer($file['file_id']) . ' ' .
				$this->db->limit());
		}
		else
		{
			// remove from FS
			$file_name = ($file['page_id']
				? UPLOAD_LOCAL_DIR . '/@' . Ut::text($file['page_id']) . '@'
				: UPLOAD_GLOBAL_DIR . '/') .
				Ut::text($file['file_name']);

			if (@unlink($file_name))
			{
				clearstatcache();

				$message .= $this->_t('FileRemovedFromFS') . '<br>';
			}
			else
			{
				$this->set_message($this->_t('FileRemovedFromFSError'), 'error');
			}

			$message .= $this->_t('FileRemovedFromDB') . '<br>';

			// remove from DB
			$this->db->sql_query(
				'DELETE ' .
				'FROM ' . $this->prefix . 'file ' .
				'WHERE file_id = ' . Ut::integer($file['file_id']));

			// The file is gone: the visitor reads what the core has done.
			$this->set_message($message, 'success');
		}

		$this->remove_file_meta($file);

		// The file is gone: the core must not serve the copy that it has
		// cached any more.
		$this->clear_file_cache(Ut::integer($file['page_id']), Ut::text($file['file_name']));

		$this->update_files_count(Ut::integer($file['page_id']), Ut::integer($file['user_id']));

		return true;
	}

	/**
	 * The metadata of a file of the wiki is removed.
	 *
	 * @param array<string, mixed>	$file	The row of the file.
	 */
	function remove_file_meta(array $file): bool
	{
		if ($this->db->create_thumbnail && in_array($file['file_ext'], self::EXT['bitmap']))
		{
			$this->purge_thumbnails(Ut::text($file['file_name']), Ut::integer($file['page_id']), Ut::text($file['file_ext']));
		}

		$this->remove_file_link(Ut::integer($file['file_id']));
		$this->remove_category_assignments(Ut::integer($file['file_id']), OBJECT_FILE);

		return true;
	}

	/**
	 * The thumbnails of a picture of the wiki are removed.
	 *
	 * @param string	$name		The name of the picture.
	 * @param int		$page_id	The id of the page of the picture.
	 * @param string	$ext		The extension of the picture.
	 *
	 * @return int	The number of the thumbnails that were removed.
	 */
	function purge_thumbnails(string $name, int $page_id, string $ext): int
	{
		$n			= 0;
		$pattern	= hash('sha1', $name) . '.thumb.*.' . $ext;

		$list		= Ut::file_glob(
						($page_id
							? THUMB_LOCAL_DIR . '/@' . $page_id . '@'
							: THUMB_DIR . '/') .
						$pattern);

		foreach ($list as $file)
		{
			if (unlink($file))
			{
				++$n;
			}
		}

		return $n;
	}

	// RESTORE
	function restore_page(int $page_id): bool
	{
		if (!$page_id)
		{
			return false;
		}

		// The page that comes back: the core must know who owns it, the
		// counters of the owners must know about it.
		$page = $this->load_page('', $page_id, null, null, null, true);

		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'page SET ' .
				'deleted	= 0 ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
			$this->db->limit());

		// The name of the page that comes back: the core must forget that the
		// page was wanted (that it did not exist).
		$tag = (string) ($this->get_page_tag($page_id) ?? '');

		$this->clear_cache_wanted_page('', $page_id);

		if ($tag !== '')
		{
			$this->clear_cache_wanted_page($tag);
		}

		$this->clear_page_cache((int) $page_id);

		// The published cache of the page is stale.
		$this->invalidate_published_cache($tag);

		// The counters of the page and of its owner must know that the page
		// is back: the core owns the counters.
		if ($page)
		{
			$this->update_counters_of_page($page, Ut::integer(($page['comment_on_id'] ?? 0)));
		}

		return true;
	}

	/**
	 * A version of a page of the wiki comes back.
	 *
	 * @param int	$page_id		The id of the page.
	 * @param int	$revision_id	The id of the version.
	 */
	function restore_revision(int $page_id, int $revision_id): bool
	{
		if (!$page_id)
		{
			return false;
		}

		// The version that is restored: the core needs to know it to update
		// the counters of the page and of the user that wrote it.
		$revision = $this->db->load_single(
			'SELECT user_id FROM ' . $this->prefix . 'revision ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
				'AND revision_id = ' . (int) $revision_id . ' ' .
			'LIMIT 1'
		);

		if (!$revision)
		{
			return false;
		}

		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'revision SET ' .
				'deleted	= 0 ' .
			'WHERE page_id = ' . (int) $page_id . ' ' .
				'AND revision_id = ' . (int) $revision_id . ' ' .
			$this->db->limit());

		// The counter of the versions must know that the version is there.
		$this->update_revisions_count(Ut::integer($page_id), Ut::integer(($revision['user_id'] ?? 0)));

		return true;
	}

	/**
	 * A file of the wiki comes back.
	 *
	 * @param int	$file_id	The id of the file.
	 */
	function restore_file(int $file_id): bool
	{
		if (!$file_id)
		{
			return false;
		}

		// The file that is restored: the core needs to know it to update the
		// counters of the page and of the user that has it.
		$file = $this->db->load_single(
			'SELECT file_id, page_id, user_id, file_name ' .
			'FROM ' . $this->prefix . 'file ' .
			'WHERE file_id = ' . (int) $file_id . ' ' .
			'LIMIT 1'
		);

		// The file is not there: the core must not restore what does not
		// exist.
		if (!$file)
		{
			return false;
		}

		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'file SET ' .
				'deleted	= 0 ' .
			'WHERE file_id = ' . (int) $file_id . ' ' .
			$this->db->limit());

		// The file is back: the core must not serve the copy that it has
		// cached (the copy of a file that has been removed).
		$this->clear_file_cache(Ut::integer($file['page_id']), Ut::text($file['file_name']));

		// The counters of the page and of the user that has the file.
		$this->update_files_count(Ut::integer($file['page_id']), Ut::integer($file['user_id']));

		return true;
	}

	/**
	 * The files of a page of the wiki come back.
	 *
	 * @param int	$page_id	The id of the page.
	 */
	function restore_files_perpage(int $page_id): bool
	{
		if (!$page_id)
		{
			return false;
		}

		// The files of the page: the core needs to know them to update the
		// counters of the page and of the users that have them.
		$files = $this->db->load_all(
			'SELECT file_id, user_id, file_name ' .
			'FROM ' . $this->prefix . 'file ' .
			'WHERE page_id = ' . (int) $page_id
		);

		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'file SET ' .
				'deleted	= 0 ' .
			'WHERE page_id = ' . (int) $page_id);

		// The counter of the files of the page.
		$this->update_files_count((int) $page_id, 0);

		foreach ($files as $file)
		{
			// The counter of the files of the user that has the file.
			$this->update_files_count(0, Ut::integer($file['user_id']));

			// The file is back: the core must not serve the copy that it
			// has cached (the copy of a file that has been removed).
			$this->clear_file_cache((int) $page_id, Ut::text($file['file_name']));
		}

		return true;
	}

	// ADDITIONAL METHODS
	/**
	 * The hash of the password of a user.
	 *
	 * @param array<string, mixed>	$user		The row of the user.
	 * @param string					$password	The password of the user.
	 */
	function password_hash(array $user, #[\SensitiveParameter] string $password): string
	{
		return password_hash(base64_encode(hash('sha256', Ut::text($user['user_name']) . $password, true)), PASSWORD_DEFAULT);
	}

	/**
	 * Whether the password of a user is the password that is asked for.
	 *
	 * @param array<string, mixed>	$user		The row of the user.
	 * @param string					$password	The password that is asked for.
	 */
	function password_verify(array $user, #[\SensitiveParameter] string $password): bool
	{
		return password_verify(base64_encode(hash('sha256', Ut::text($user['user_name']) . $password, true)), Ut::text($user['password']));
	}

	/**
	 * Provides dummy fields as workaround to turn autocomplete off for password field
	 *
	 * <form autocomplete="off"> will turn off autocomplete for the form in most browsers
	 * except for username/email/password fields
	 *
	 * @return string dummy username/email/password fields
	 */
	function form_autocomplete_off(): string
	{
		/* REMARKS
		 *
		 * The situation regarding turning autocomplete off is very dissatisfying.
		 * Right now, the password manager autocomplete into fields with inappropriate values
		 * with all consequences like an unintentional leak of credentials.
		 *
		 * <input autocomplete="nope"> turns off autocomplete on many other browsers that don't respect
		 * the form's "off", but not for "password" inputs.
		 *
		 * <input type="password" autocomplete="new-password" will turn it off for passwords everywhere,
		 * but firefox don't respect that either.
		 *
		 * https://developer.mozilla.org/en-US/docs/Web/Security/Securing_your_site/Turning_off_form_autocompletion
		 **/

		// dummy fields for chrome/firefox/opera autofill getting the wrong fields
		return	'<!-- disables autocomplete -->' . "\n" .
				'<input type="text" class="verify">' . "\n" .
				'<input type="password" class="verify">' . "\n";
	}

	// run checks of password complexity under current
	// config settings; returned error diag, or '' if good
	/**
	 * The complaints of the wiki about the password of a user.
	 *
	 * @param string	$login	The name of the user.
	 * @param string	$pwd		The password of the user.
	 */
	function password_complexity(string $login, #[\SensitiveParameter] string $pwd): string
	{
		$unlike_login	= $this->db->pwd_unlike_login;
		$char_classes	= $this->db->pwd_char_classes;
		$min_chars		= $this->is_admin() ? $this->db->pwd_admin_min_chars : $this->db->pwd_min_chars;
		$out			= '';

		$l = mb_strlen($login);
		$p = mb_strlen($pwd);

		if ($l == 0 || $p == 0)
		{
			$r = 0;
		}
		else
		{
			$r = ($p > $l ? $p / $l : $l / $p);
		}

		// check if password is like a login or contains login string
		$error = 0;

		switch ($unlike_login)
		{
			case 2:	// don't run this check if login is much shorter than password or vice versa
				if (($l > 4 && $p > 4) && $r < 4)
				{
					$error += (mb_stristr($login, $pwd) !== false || mb_stristr($pwd, $login) !== false);
				}
			case 1:
				$error += (strcasecmp($login, $pwd) === 0);
		}

		if ($error)
		{
			$out .= $this->_t('PwdCplxEquals') . ' ';
		}

		// check password length
		if ($p < $min_chars)
		{
			$out .= $this->_t('PwdCplxShort') . ' ';
		}

		// check character classes requirements
		$error = 0;

		switch ($char_classes)
		{
			case 1:
				if (   !preg_match('/\p{N}+/',					$pwd)
					|| !preg_match('/\p{L}+/u',					$pwd))
				{
					++$error;
				}
				break;

			case 2:
				if (   !preg_match('/\pN+/',					$pwd)
					|| !preg_match('/\p{Lu}+/u',				$pwd)
					|| !preg_match('/\p{Ll}+/u',				$pwd))
				{
					++$error;
				}
				break;

			case 3:
				if (   !preg_match('/\p{N}+/',					$pwd)
					|| !preg_match('/\p{Lu}+/u',				$pwd)
					|| !preg_match('/\p{Ll}+/u',				$pwd)
					|| !preg_match('/[\p{Z}\p{S}\p{P}]+/',		$pwd))
				{
					++$error;
				}
				break;
		}

		if ($error)
		{
			$out .= $this->_t('PwdCplxWeak') . ' ';
		}

		return $out;
	}

	function show_password_complexity(): string
	{
		$min_chars = $this->is_admin()
						? $this->db->pwd_admin_min_chars
						: $this->db->pwd_min_chars;

		$text = '';

		if ($this->db->pwd_char_classes > 0)
		{
			$text = $this->_t('PwdCplxDesc4');

			if ($this->db->pwd_char_classes == 1)
			{
				$text .= $this->_t('PwdCplxDesc41');
			}
			else if ($this->db->pwd_char_classes == 2)
			{
				$text .= $this->_t('PwdCplxDesc42');
			}
			else if ($this->db->pwd_char_classes == 3)
			{
				$text .= $this->_t('PwdCplxDesc43');
			}

			$text .= '. ' . $this->_t('PwdCplxDesc5');
		}

		return
			$this->_t('PwdCplxDesc1') .
			Ut::perc_replace($this->_t('PwdCplxDesc2'), $min_chars) .
			($this->db->pwd_unlike_login > 0
				? ', ' . $this->_t('PwdCplxDesc3')
				: '') .
			($this->db->pwd_char_classes > 0
				? ', ' . $text
				: '');
	}

	/**
	 * pages listing/navigation for multipage lists.
	 *
	 * @param int|string|null	$total		total elements in the list
	 * @param int|null			$perpage	total elements on a page
	 * @param string			$_name		page number variable in $_GET
	 * @param array<string, mixed>|string|null	$params	$_GET parameters to be passed with the page link (as href-formatted array or string)
	 * @param string			$method
	 * @param string			$tag
	 *
	 * @return array{offset: int, text: string|false, limit: string, perpage: int}	array with 'text' (navigation) and 'offset' (offset value for SQL queries) elements.
	 */
	function pagination(int|string|null $total, ?int $perpage = 10, string $_name = 'p', array|string|null $params = '', string $method = '', string $tag = ''): array
	{
		$total		= (int) $total;
		$name		= $_name;
		$anchor		= '';

		$perpage = $this->get_list_count((int) $perpage);

		$pagination['offset']	= 0;
		$pagination['text']		= false;
		$pagination['limit']	= '';
		$pagination['perpage']	= $perpage;

		if ($total > $perpage)
		{
			if (!is_array($params))
			{
				$params = $params? [$params] : [];
			}

			// multipage with navigation
			$sep		= ', ';
			$span		= ' ... ' . $sep;
			$total		-= 1;
			$pages		= ($total - $total % $perpage) / $perpage + 1;
			$page		= $_GET[$name] ?? '';
			$page		= ($page == 'last')? $pages : Ut::integer($page);

			if ($page <= 0 || $page > $pages)
			{
				$page = 1;
			}

			$make_link = function (int $page, string $body = '', string $attrs = '') use ($method, $tag, $name, $params, $anchor)
			{
				$params[$name] = $page;

				if ($this->method && $this->method != 'show')
				{
					$method = $this->method;
				}

				return '<a href="' . Ut::text($this->href($method, $tag, $params, false, $anchor)) . '"' . Ut::text($attrs) . '>' .
						(Ut::text($body ?: $page)) . '</a>';
			};

			$make_list = function (int $from, int $to) use ($page, $pages, $make_link, $sep)
			{
				$list = '';

				for ($p = $from; $p <= $to; $p++)
				{
					$list .= ' ';

					// don't make link for the current page
					if ($p == $page)
					{
						$list .= '<strong>' . Ut::text($p) . '</strong>';
					}
					else
					{
						$list .= $make_link($p);
					}

					if ($p != $pages)
					{
						$list .= $sep;
					}
				}

				return $list;
			};

			$pagination['offset']	= $perpage * ($page - 1);
			$text					= $this->_t('ToThePage') . ' ';

			if ($page > 1)
			{
				$text .= $make_link($page - 1, ('« ' . $this->_t('PrevAcr')), ' rel="prev"') . ' ';
			}

			// pages range links
			if ($pages <= 10)	// not so many pages, list all
			{
				$text .= $make_list(1, $pages);
			}
			else if ($page <= 4 || $page > $pages - 4)	// current page is near the beginning or the end
			{
				$text .= $make_list(1, 5);
				$text .= $span;
				$text .= $make_list($pages - 4, $pages);
			}
			else	// current page is in the middle of the list
			{
				$text .= $make_list(1, 1);
				$text .= $span;
				$text .= $make_list($page - 2, $page + 2);
				$text .= $span;
				$text .= $make_list($pages, $pages);
			}

			// next page shortcut
			if ($page < $pages)
			{
				$text .= ' ' . $make_link($page + 1, ($this->_t('NextAcr') . ' »'), ' rel="next"');
			}

			$pagination['text']		= $text;
			$pagination['limit']	= "LIMIT $perpage OFFSET {$pagination['offset']}";
		}

		return $pagination;
	}

	/**
	 * The navigation of a list of the wiki is shown.
	 *
	 * @param array<string, mixed>	$pagination	The pagination of the list.
	 */
	function print_pagination(array $pagination): void
	{
		if (@$pagination['text'])
		{
			echo '<nav class="pagination">' . Ut::text($pagination['text']) . "</nav>\n";
		}
	}

	// show captcha form on a page. must be incorporated as an input
	// form component in every page that uses captcha testing
	//		$inline	= adds <br> between elements
	/**
	 * The captcha of the wiki is shown.
	 *
	 * @param bool	$inline	Whether the elements of the captcha stand in a row.
	 */
	function show_captcha(bool $inline = true): string
	{
		$out = '';

		// captcha is for guests only and if gd available
		if ($this->db->enable_captcha && !$this->get_user() && extension_loaded('gd'))
		{
			// disable server cache for page
			$this->http->no_cache(false);
			$this->add_html('footer', '<script src="' . $this->db->base_path . 'js/core/init-captcha.js" defer></script>');

			// Initialize the adapter to flag the CAPTCHA as shown in the current session
			$adapter = new SessionAdapter($this->sess);
			$adapter->set('freecap_shown', 1);

			$out .=
				($inline ? '' : "<br>\n") .
				'<label for="captcha">' . $this->_t('Captcha') . "</label>\n" .
				($inline ? '' : "<br>\n") .
				// href('', '.freecap') won't work, because mini_href() would strip the DOT
				'<img src="' . $this->db->base_path . ($this->db->rewrite_mode ? '' : '?page=') . '.freecap" id="freecap" alt="' . $this->_t('Captcha') . '">' . "\n" .
				'<a href="#" id="reload-captcha" title="' . $this->_t('CaptchaReload') . '">' .
					'<img src="' . $this->db->base_path . Ut::join_path(IMAGE_DIR, 'spacer.png') . '" ' . 'alt="' . $this->_t('CaptchaReload') . '" class="ico-reload ico-md">' .
				'</a>'. "<br>\n" .
				'<input type="text" id="captcha" name="captcha" maxlength="6" required>' .
				($inline ? '' : "<br>\n");
		}

		return $out;
	}

	// checks whether user's captcha solution was right. function
	// takes no arguments, instead it receives user input from
	// HTTP-POST variable 'captcha', submitted through webform.
	function validate_captcha(): bool
	{
		$adapter = new SessionAdapter($this->sess);
		$captcha = new FreeCap($adapter);

		// The FreeCap class handles the internal session checks,
		// hash comparison, and unsetting the shown/attempts flags.
		$input = $_POST['captcha'] ?? '';

		return $captcha->validate(Ut::text($input));
	}

	/**
	 * The complaint of the wiki about an address of a user.
	 *
	 * @param string	$email	The address of the user.
	 * @param bool	$create	Whether the address is the address of a new user.
	 *
	 * @return string|null	The complaint, null when the address is all right.
	 */
	// returns error text, or null on OK
	function validate_email(string $email, bool $create = true): ?string
	{
		// no email given
		if ($email == '')
		{
			return $this->_t('SpecifyEmail') . ' ';
		}
		// invalid email
		else if (!$this->validate_email_address($email))
		{
			return $this->_t('NotAEmail') . ' ';
		}
		// no email reuse allowed
		else if (!$this->db->allow_email_reuse && $this->email_exists($email) && $create)
		{
			return $this->_t('EmailTaken') . ' ';
		}
		else if (!empty($this->db->allowed_email_domains) && !$this->validate_email_domain($email, $this->db->allowed_email_domains))
		{
			return Ut::perc_replace($this->_t('EmailDomainNotAllowed'), '<code>' . $email . '</code>') . ' ';
		}
		else if (!empty($this->db->forbidden_email_domains) && $this->validate_email_domain($email, $this->db->forbidden_email_domains, false))
		{
			return Ut::perc_replace($this->_t('EmailDomainNotAllowed'), '<code>' . $email . '</code>') . ' ';
		}

		return null; // it's ok :)
	}

	/**
	 * Check for valid email address.
	 *
	 * @param string	$email_address = email address to check
	 *
	 * @return bool		email valid or invalid
	 */
	/**
	 * Whether an address of a user is an address.
	 *
	 * @param string	$email_address	The address of the user.
	 */
	function validate_email_address(string $email_address): bool
	{
		if ($this->db->email_pattern == 'html5')
		{
			// Use the pattern given by the HTML5 spec for 'email' type form input elements
			// http://www.w3.org/TR/html5/forms.html#valid-e-mail-address
			$pattern = '/^[a-zA-Z\d.!#$%&\'*+\/=?^_`{|}~-]+@[a-zA-Z\d](?:[a-zA-Z\d-]{0,61}' .
						'[a-zA-Z\d])?(?:\.[a-zA-Z\d](?:[a-zA-Z\d-]{0,61}[a-zA-Z\d])?)*$/sD';

			return (bool) preg_match($pattern, $email_address);
		}
		else
		{
			// Use PHP built-in FILTER_VALIDATE_EMAIL, does not allow 'dotless' domains;
			// https://www.php.net/manual/en/filter.constants.php#constant.filter-validate-email
			return (bool) filter_var($email_address, FILTER_VALIDATE_EMAIL);
		}
	}

	/**
	 * Whether the domain of an address of a user is in the list of the domains
	 * of the wiki.
	 *
	 * @param string	$email_address	The address of the user.
	 * @param string	$email_domains	The domains of the wiki, separated by spaces or commas.
	 * @param bool	$allowed		Whether the list holds the domains that the wiki allows.
	 *
	 * @return bool|null	Whether the domain is in the list, null when the wiki
	 * 					names no domain at all.
	 */
	// only allow and send email to addresses in the given domain(s)
	function validate_email_domain(string $email_address, string $email_domains, bool $allowed = true): ?bool
	{
		$domain = substr($email_address, strpos($email_address, '@') + 1);

		// see if we're limited to a set of known domains
		if(!empty($email_domains))
		{
			$allowed_domains = preg_split('/[\s,]+/', $email_domains, -1, PREG_SPLIT_NO_EMPTY) ?: [];

			foreach($allowed_domains as $email_domain)
			{
				if( 0 == strcasecmp($email_domain, $domain))
				{
					return true;
				}
			}

			if ($allowed)
			{
				$this->log(2, Ut::perc_replace($this->_t('LogUserEmailNotAllowed', SYSTEM_LANG), $email_address));
			}

			return false;
		}

		// The wiki names no domain: the domain of the address was not
		// checked, the core has no answer.
		return null;
	}

	/**
	 * log event into the system journal
	 *
	 * event classes are:
	 * 	1. critical		- admin action, object deletion, suspected hacking attempt
	 * 	2. highest		- locking, acl change, unsuccessful user login
	 * 	3. high			- page renaming/moving/splitting/merging,
	 * 					  user password change/reminder, successful user login
	 * 	4. medium		- page creation (settings change), file upload, pm sending,
	 * 					  user registration and email activation, page ownership claim
	 * 	5. low			- comment posting, user logout
	 * 	6. lowest		- page edit, user settings update
	 * 	7. debugging	- everything, where logging is necessary
	 *
	 * @param int		$level		denotes event priority with 1 = highest
	 * @param string	$message	may use wiki syntax, however if used before locale translations registration,
	 * 								will be saved in plain text only
	 *
	 * @return bool				whether the event was written into the journal
	 */
	function log(int $level, string $message): bool
	{
		// check event level: do we have to log it?
		if (	(int) $this->db->log_level === 0
			|| ((int) $this->db->log_level !== 7
					&& $level > (int) $this->db->log_level))
		{
			// The level of the site does not hold the event: the journal
			// of the wiki does not hold it either.
			return false;
		}

		// TODO: set default lang if !isset($this->lang) -> forced logout -> missing format()
		//		##value## -> <code>value</code>

		$html			= $this->db->allow_rawhtml;
		$this->db->allow_rawhtml = 0;
		$message		= (isset($this->lang) ? $this->format($message, 'wacko') : $message);
		$user_id		= $this->get_user_id();
		$this->db->allow_rawhtml = $html;

		// The journal of the wiki knows the event: the answer of the
		// database says whether it was written.
		return (bool) $this->db->sql_query(
			'INSERT INTO ' . $this->prefix . 'log (' .
				'log_time, ' .
				'level, ' .
				'user_id, ' .
				'ip, ' .
				'message)' .
			'VALUES (' .
				$this->db->utc_dt() . ', ' .
				(int) $level . ', ' .
				(int) ($user_id ?: 0) . ', ' .
				$this->db->q($this->http->ip) . ', ' .
				$this->db->q($message) . ')'
			);
	}

	/**
	 * creates tab menu
	 *
	 * @param array<int|string, string>	$tabs		The tabs of the menu: the key is
	 * 																	the mode and the value the name of the
	 * 																	message of the tab.
	 * @param string				$active		The mode of the tab that is active.
	 * @param string				$handler		The handler of the page of the tabs.
	 * @param array<string, mixed>	$params	The other parameters of the address.
	 * @param string				$mod_selector	The name of the parameter of the mode.
	 *
	 * @return bool|string						The menu of the tabs.
	 */
	function tab_menu(array $tabs, int|string $active, string $handler = '', array $params = [], string $mod_selector = 'm')
	{
		if ($tabs)
		{
			$out = '<ul class="menu">' . "\n";

			foreach ($tabs as $i => $text)
			{
				if ($active != $i)
				{
					$out .= '<li><a href="' . $this->href($handler, '', $params + ($i? [$mod_selector => $i] : [])) . '">';
				}
				else
				{
					$out .= '<li class="active">';
				}

				$out .= $this->_t($text);

				if ($active != $i)
				{
					$out .= '</a>';
				}

				$out .= "</li>\n";
			}

			$out .= "</ul>\n";

			return $out;
		}
		else
		{
			return false;
		}
	}

	/**
	 * The names of the categories of an object of the wiki.
	 *
	 * The category that the visitor has chosen is not a link.
	 *
	 * @param int                  $object_id The id of the object.
	 * @param int|null             $type_id   The type of the object, null for every type.
	 * @param string               $method    The method of the link.
	 * @param string               $tag       The name of the page of the link.
	 * @param array<string, mixed> $params    The other parameters of the link.
	 * @param bool                 $cache     Whether the answer of the database may be kept in its cache.
	 *
	 * @return string|false The names of the categories.
	 */
	function get_categories(int $object_id, ?int $type_id = null, string $method = '', string $tag = '', array $params = [], bool $cache = true): string|false
	{
		$out			= '';
		$category_id	= Ut::integer(@$_GET['category_id']);

		if ($categories = $this->load_categories($object_id, (int) $type_id, $cache))
		{
			foreach ($categories as $n => $category)
			{
				if ($n > 0)
				{
					$out .= ', ';
				}

				if ($category_id == $category['category_id']) // TODO: might be an array!
				{
					$out .= '<span class="tag" rel="tag">' . Ut::text($category['category']) . '</span>';
				}
				else
				{
					$out .= '<a href="' . Ut::text($this->href($method, $tag, ['category_id' => $category['category_id']] + $params)) . '" class="tag" rel="tag">' . Ut::text($category['category']) . '</a>';
				}
			}

			return $out;
		}
		else
		{
			return false;
		}
	}

	/**
	 * The categories of a language of the wiki.
	 *
	 * A root that is not false asks for the number of the pages of every
	 * category: the pages that have been removed are not counted.
	 *
	 * @param string       $lang  The language of the categories.
	 * @param bool         $cache Whether the answer of the database may be kept in its cache.
	 * @param string|false $root  The root of the cluster of the pages, false for no number at all.
	 * @param bool         $empty Whether the categories without pages belong to the list.
	 *
	 * @return array<int, array<string, mixed>>|false The categories of the language.
	 */
	function get_categories_list(string $lang, bool $cache = true, string|false $root = false, bool $empty = true): array|false
	{
		$categories = [];
		$counts = [];

		if ($_categories = $this->db->load_all(
			'SELECT category_id, parent_id, category_lang, category ' .
			'FROM ' . $this->prefix . 'category ' .
			'WHERE category_lang = ' . $this->db->q($lang) . ' ' .
			'ORDER BY parent_id ASC, category ASC', $cache))
		{
			// process pages count (if have to)
			if ($root !== false)
			{
				if ($_counts = $this->db->load_all(
				'SELECT kp.category_id, COUNT(kp.object_id) AS n ' .
				'FROM ' . $this->prefix . 'category k , ' .
					$this->prefix . 'category_assignment kp ' .
					'INNER JOIN ' . $this->prefix . 'page p ON (kp.object_id = p.page_id) ' .
				'WHERE k.category_lang = ' . $this->db->q($lang) . ' ' .
					'AND	kp.category_id		= k.category_id ' .
					'AND	kp.object_type_id	= 1 ' .
					'AND p.deleted <> 1 ' .
					($root != ''
						? 'AND (p.tag = ' . $this->db->q($root) . ' OR p.tag LIKE ' . $this->db->q($root . '/%') . ' ) '
						: '') .
				'GROUP BY kp.category_id', true))
				{
					foreach ($_counts as $count)
					{
						$counts[Ut::integer($count['category_id'])] = Ut::integer($count['n']);
					}
				}
			}

			// process categories names
			foreach ($_categories as $word)
			{
				$category_id = Ut::integer($word['category_id']);

				if ($empty || !empty($counts[$category_id]))
				{
					$categories[$category_id] = [
						'parent_id'	=> Ut::integer($word['parent_id']),
						'lang'		=> Ut::text($word['category_lang']),
						'category'	=> Ut::text($word['category']),
						'n'			=> ($counts[$category_id] ?? ''),
					];
				}
			}

			foreach ($categories as $id => $word)
			{
				$parent_id = Ut::integer($word['parent_id']);

				if (isset($categories[$parent_id]))
				{
					$categories[$parent_id]['child'][$id] = $word;
					unset($categories[$id]);
				}
			}

			return $categories;
		}
		else
		{
			return false;
		}
	}

	/**
	 * The form of the categories of a language of the wiki.
	 *
	 * @param string          $lang         The language of the categories.
	 * @param int|null        $object_id    The id of the object of the categories.
	 * @param int|null        $type_id      The type of the object.
	 * @param bool            $can_edit     Whether the visitor may change the categories themselves.
	 * @param bool            $buttons      Whether the form holds the buttons of the assignment.
	 * @param array<int, int> $pre_selected The categories that are checked in the form.
	 */
	function show_category_form(string $lang, ?int $object_id = null, ?int $type_id = null, bool $can_edit = false, bool $buttons = true, array $pre_selected = []): string
	{
		$assigned	= [];
		$selected	= [];
		$out		= '';

		// load categories for the page's particular language
		$categories = $this->get_categories_list($lang, false);

		// get currently assigned category_ids
		if ($object_id && $type_id)
		{
			$assigned = $this->db->load_all(
				'SELECT category_id ' .
				'FROM ' . $this->prefix . 'category_assignment ' .
				'WHERE object_id = ' . (int) $object_id . ' ' .
					'AND object_type_id = ' . (int) $type_id);
		}

		// assigned categories
		foreach ($assigned as $key => $val)
		{
			$selected[$key] = $val['category_id'];
		}

		// pre-selected categories
		foreach ($pre_selected as $key => $val)
		{
			$selected[$key] = $val;
		}

		$checked = function ($category_id) use ($selected)
		{
			return in_array($category_id, $selected) ? ' checked' : '';
		};

		// print categories list
		if (is_array($categories))
		{
			$total	= ceil(count($categories) / 4);
			$i		= 0;
			$n		= 1;

			$out = '<div class="set-category">' . "\n";
			$out .= '<table class="category-browser">' . "\n";
			$out .= "\t<tr>\n" . "\t\t<td>\n";
			$out .= '<ul class="ul-list hl-line">' . "\n"; // hide-radio

			foreach ($categories as $category_id => $word)
			{
				$out .= '<li>' . "\n\t";
				$out .= ($can_edit
							? '<input type="radio" id="category' . $category_id . '" name="category_id" value="' . $category_id . '">'
							: '<input type="checkbox" id="category' . $category_id . '" name="category' . $category_id . '" value="set"' . $checked($category_id) . '> ' . "\n\t") .
						'<label for="category' . $category_id . '"><strong>' . Ut::html($word['category']) . '</strong></label>' . "\n";

				if (isset($word['child']) && $word['child'])
				{
					$children = Ut::array($word['child']);

					foreach ($children as $category_id => $child)
					{
						$child = Ut::array($child);

						if ($i++ < 1)
						{
							$out .= "\t<ul>\n";
						}

						$out .= "\t\t" .
							'<li>' . "\n\t\t\t" . // TODO: CSS white-space: nowrap;
								($can_edit
									? '<input type="radio" id="category' . Ut::text($category_id) . '" name="category_id" value="' . Ut::text($category_id) . '">' . "\n\t\t\t"
									: '<input type="checkbox" id="category' . Ut::text($category_id) . '" name="category' . Ut::text($category_id) . '" value="set"' . Ut::text($checked($category_id)) . '>' . "\n\t\t\t") .
								'<label for="category' . Ut::text($category_id) . '">' . Ut::html($child['category'] ?? '') . '</label>' . "\n\t\t" .
							'</li>' . "\n";
					}
				}

				if ($i > 0)
				{
					$out .= "\t</ul>\n</li>\n";
				}
				else
				{
					$out .= "</li>\n";
				}

				// modulus operator: every n loop add a break
				if ($n % $total == 0)
				{
					$out .= "</ul>\n";
					$out .= "\t\t</td>\n\t\t<td>\n";
					$out .= '<ul class="ul-list hl-line">' . "\n"; // hide-radio
				}

				$i = 0;
				$n++;
			}

			$out .= "</ul>\n";
			$out .= "\t\t</td>\n\t</tr>\n</table>\n";
			$out .= "</div>\n";

			// control buttons
			if (!($can_edit || !$buttons))
			{
				$out .= '<button type="submit" class="btn btn-primary" id="submit" name="save">' . $this->_t('CategoriesStoreButton') . '</button> ' .
						'<a href="' . $this->href() . '" class="btn-link">' .
							'<button type="button" class="btn btn-cancel">' . $this->_t('CancelButton') . '</button>' .
						'</a>' . "<br>\n" .
						'<small>' . $this->_t('CategoriesStoreInfo') . '</small>' . "\n";
			}
		}
		else
		{
			// availability depends on the page language and your access rights
			// additionally you need also the right to create new categories
			$out .= $this->_t('NoCategoriesForThisLang') . "<br><br><br>\n";

			if ($buttons)
			{
				$out .=
					'<a href="' . $this->href() . '" class="btn-link">' .
						'<button type="button" class="btn btn-cancel">' . $this->_t('CancelButton') . '</button>' .
					'</a>' . "\n";
			}
		}

		// edit control buttons
		if ($can_edit && $buttons)
		{
			$out .= '<button type="submit" class="btn btn-primary" id="add-button" name="create">' . $this->_t('AddButton') . '</button> ' .
					'<button type="submit" class="btn" id="rename-button" name="rename">' . $this->_t('RenameButton') . '</button> ' .
					'<button type="submit" class="btn" id="group-button" name="ungroup">' . $this->_t('CategoriesGroupButton') . '</button> ' .
					'<button type="submit" class="btn btn-danger" id="remove-button" name="delete">' . $this->_t('RemoveButton') . '</button> ' .
					'<small><br>' . $this->_t('CategoriesEditInfo') . '</small>';
		}

		return $out;
	}

	// save categories selected in webform. ids are
	// passed through POST global array. returns:
	//	true	- if something was saved
	//	false	- if list was empty
	/**
	 * Saves the categories that the visitor has chosen in the form.
	 *
	 * @param int  $object_id The id of the object of the categories.
	 * @param int  $type_id   The type of the object.
	 * @param bool $dryrun    Whether the categories may be written.
	 */
	function save_categories_list(int $object_id, int $type_id, bool $dryrun = false): bool
	{
		$set	= [];
		$ids	= [];
		$values	= [];

		// what's selected
		foreach ($_POST as $key => $val)
		{
			if (preg_match('/^category(\d+)$/', $key, $ids) && $val == 'set')
			{
				$set[] = $ids[1];
			}
		}

		// update list if any
		if ($set)
		{
			if (!$dryrun)
			{
				foreach ($set as $category_id)
				{
					$values[] = '(' . (int) $category_id . ', ' . (int) $object_id . ', ' . (int) $type_id . ')';
				}

				$this->db->sql_query(
					'INSERT INTO ' . $this->prefix . 'category_assignment ' .
						'(category_id, object_id, object_type_id) ' .
					'VALUES ' . implode(', ', $values));
			}

			return true;
		}
		else
		{
			return false;
		}
	}

	/**
	 * The list of the licenses of the wiki.
	 *
	 * @param string	$name		The name of the field of the form.
	 * @param string	$license	The license that is selected.
	 * @param bool		$label		Whether the core shows the label of the field.
	 *
	 * @return string				The list of the licenses.
	 */
	function show_select_license(string $name, int|string $license, bool $label = false): string
	{
		$out		= '';
		$licenses	= [];

		// The id of the license is a number in the database and in the
		// configuration of the wiki: the list of the licenses knows it as a
		// text.
		$license	= (string) $license;

		if ($label)
		{
			$out .= '<label for="' . $name . '">' . $this->_t('DefaultLicense') . ' </label>';
		}

		$out .= '<select id="' . $name . '" name="' . $name . '">' . "\n";
		$out .= '<option value="">--</option>' . "\n";
		$licenses = Ut::string_array($this->_t_set('LicenseArray'));
		$license_ids = Ut::array($this->_t_set('LicenseIds'));

		foreach ($licenses as $offset => $text)
		{
			if (mb_strlen($text) > 50)
			{
				$text = mb_substr($text, 0, 45 ) . '...';
			}

			$license_id = Ut::array($license_ids[$offset] ?? []);
			$license_label = Ut::text($license_id[0] ?? '');

			$out .= '<option value="' . Ut::text($offset) . '" ' .
				(Ut::text($license == $offset
					? 'selected '
					: '')) .
				'>' . '[ ' . $license_label . ' ] ' . Ut::text($text) . "</option>\n";
		}

		$out .= "</select>\n";

		return $out;
	}

	/**
	 * show select for available languages
	 *
	 * @param string	$name	name for select
	 * @param string	$lang	current language
	 * @param bool		$label	display label
	 */
	function show_select_lang($name, $lang, $label = false): string
	{
		$out		= '';
		$langs		= [];

		if ($label)
		{
			$out .= '<label for="' . $name . '">' . $this->_t('YourLanguage') . ' </label>';
		}

		$out .= '<select id="' . $name . '" name="' . $name . '">' . "\n";

		$langs		= $this->db->multilanguage
						? $this->http->available_languages()
						: [$this->db->language];

		foreach ($langs as $_lang)
		{
			$out .= '<option value="' . $_lang . '" ' . ($lang == $_lang ? 'selected ' : '') . '>' . $this->language_name($_lang) . ' (' . $_lang . ")</option>\n";
		}

		$out .= "</select>\n";

		return $out;
	}

	/**
	 * Add the script of the wiki that copies a text into the clipboard.
	 */
	function copy_to_clipboard(): void
	{
		$this->add_html('footer', '<script src="' . $this->db->base_path . 'js/utils/clipboard.js" defer></script>');
	}

	/**
	 * The size of a file in a form that a visitor can read.
	 *
	 * @param int|string	$size		The size of the file in bytes.
	 * @param string		$prefix		'decimal' or 'binary'
	 * @param bool		$short
	 * @param bool		$rounded
	 * @param bool		$suffix
	 * @param string		$norm		'bytes' or 'pixel'
	 *
	 * @return string		The size in a form that a visitor can read, the size
	 *						itself when the size is not a number.
	 */
	function factor_multiples(int|string $size, string $prefix = 'decimal', bool $short = true, bool $rounded = false, bool $suffix = true, string $norm = 'bytes'): string
	{
		if (!is_numeric($size))
		{
			// The size is not a number: the core has no size to show, it
			// answers with the size itself.
			return (string) $size;
		}

		if ($prefix == 'decimal')
		{
			// decimal prefix
			$factor	= 1000;
			$norm	= match($norm) {
				'pixel' => $this->_t_set('PixelDecimal' . ($short ? 'Short' : 'Long')),
				default => $this->_t_set('ByteDecimal'  . ($short ? 'Short' : 'Long')),
			};
		}
		else
		{
			// binary prefix
			$factor	= 1024;
			$norm	= $this->_t_set('ByteBinary' . ($short ? 'Short' : 'Long'));
		}

		$count	= 8;
		$x		= 0;

		while ($size >= $factor && $x < $count)
		{
			$size /= $factor;
			$x++;
		}

		if ($rounded)
		{
			// for MiB and bigger use two decimal places
			# $precision	= $x > 1 ? 2 : 0;
			$precision	= 1;
			$size		= $this->number_format((float) $size, $precision);
		}
		else
		{
			$size		= $this->number_format((float) $size, 2); #sprintf('%01.2f', $size);
		}

		if ($suffix)
		{
			$size		= $size . NBSP . Ut::text($norm[$x]);
		}

		return $size;
	}

	/**
	 * The factor of a size.
	 *
	 * @param int|string	$size		The size in bytes.
	 * @param string		$prefix		'decimal' or 'binary'
	 *
	 * @return int					The factor of the size, zero when the size is not
	 * 									a number.
	 */
	function multiples_factor(int|string $size, string $prefix = 'decimal'): int
	{
		if (!is_numeric($size))
		{
			// The size is not a number: the core has no factor for it (the
			// sibling factor_multiples() answers with the size itself).
			return 0;
		}

		$count	= 9;
		$x		= 0;

		$factor = match($prefix) {
			'binary'	=> 1024,
			default		=> 1000,
		};

		while ($size >= $factor && $x < $count)
		{
			$size /= $factor;
			$x++;
		}

		return $x;
	}

	/**
	 * The difference of the size of every version of a page to the size of
	 * the version that came before it.
	 *
	 * @param list<array<string, mixed>>	$revisions	The versions of the page, the newest one first.
	 *
	 * @return array<int, int>							The difference of the size of every version.
	 */
	function revision_deltas(array $revisions): array
	{
		$parent_size	= 0;
		$deltas			= [];

		foreach (array_reverse($revisions) as $revision)
		{
			$deltas[Ut::integer($revision['revision_id'])]	= Ut::integer($revision['page_size']) - $parent_size;
			$parent_size								= Ut::integer($revision['page_size']);
		}

		return $deltas;
	}

	/**
	 * The difference of the sizes of two versions of a page.
	 *
	 * @param int|float	$size_delta	The difference of the sizes.
	 *
	 * @return string					The difference in a form that a visitor can read.
	 */
	function delta_formatted(int|float $size_delta): string
	{
		if ($size_delta > 0)
		{
			$diff_class = 'diff-pos';
			$size_delta = '+' . $this->number_format((float) $size_delta);
		}
		else if ($size_delta < 0)
		{
			$diff_class = 'diff-neg';
			$size_delta = $this->number_format((float) $size_delta);
		}
		else
		{
			$diff_class = 'diff-zero';
			$size_delta = '±' . $size_delta;
		}

		return '<span class="' . $diff_class . '">' . $size_delta . '</span>';
	}

	/**
	 * One external JavaScript library of the wiki.
	 *
	 * The config file of the libraries (config/external_js.json) names
	 * them: the key of the configuration that chooses their source, the
	 * path of the local copy, the package of the library, its version, the
	 * path of the file inside the package and the mirrors of the CDN. The
	 * release builder reads the same file: it bundles the copies named
	 * here into the release package. One place names the versions, the
	 * mirrors and the paths of the libraries.
	 *
	 * A wiki whose config file is not there or not valid loads no external
	 * script: the warning goes into the log of the server and not into the
	 * page of the visitor.
	 *
	 * @param string	$name	The name of the library ('mathjax' or 'mermaid')
	 *
	 * @return array{config: string, npm: string, version: string, format: string, path: string, local: string, chunks: string, mirrors: list<string>}|null
	 * 							The entry of the library, null when the library is not valid
	 */
	function external_js_library(string $name): ?array
	{
		if ($this->external_js_libraries === null)
		{
			$this->external_js_libraries = $this->read_external_js_libraries();
		}

		return $this->external_js_libraries[$name] ?? null;
	}

	/**
	 * The config file of the external JavaScript libraries of the wiki.
	 *
	 * @return array<string, array{config: string, npm: string, version: string, format: string, path: string, local: string, chunks: string, mirrors: list<string>}>
	 */
	private function read_external_js_libraries(): array
	{
		$file = Ut::file_path(CONFIG_DIR, 'external_js.json');

		if (!is_file($file))
		{
			error_log('[WackoWiki] The config of the external JavaScript libraries is not there: ' . $file);

			return [];
		}

		$config = json_decode((string) file_get_contents($file), true);

		if (!is_array($config))
		{
			error_log('[WackoWiki] The config of the external JavaScript libraries holds no JSON: ' . $file);

			return [];
		}

		$libraries = [];

		foreach ($config as $name => $library)
		{
			$entry = $this->external_js_entry($name, $library);

			if ($entry !== null)
			{
				$libraries[(string) $name] = $entry;
			}
		}

		return $libraries;
	}

	/**
	 * One entry of the config file of the external JavaScript libraries.
	 *
	 * The values arrive from a decoded document: every field is normalized
	 * at the boundary, an entry that misses a field is not valid. The
	 * formats of a library name the file of the package and the local copy:
	 * the format of the entry chooses the profile - 'classic' (the default)
	 * is a single file, 'module' is the ESM build of the library, whose
	 * chunk files are served alongside it. The mirrors are shared: the
	 * placeholder {path} names the file of the chosen profile.
	 *
	 * @param string|int	$name	The name of the library
	 * @param mixed		$library	The entry of the config file
	 *
	 * @return array{config: string, npm: string, version: string, format: string, path: string, local: string, chunks: string, mirrors: list<string>}|null
	 */
	private function external_js_entry(string|int $name, mixed $library): ?array
	{
		if (!is_array($library))
		{
			error_log('[WackoWiki] The config of the external JavaScript library ' . $name . ' holds no entry.');

			return null;
		}

		$fields = [];

		foreach (['config', 'npm', 'version'] as $field)
		{
			$value = $library[$field] ?? null;

			if (!is_string($value) || $value === '')
			{
				error_log('[WackoWiki] The config of the external JavaScript library ' . $name . ' misses the field "' . $field . '".');

				return null;
			}

			$fields[$field] = $value;
		}

		$format = $library['format'] ?? 'classic';

		if (!is_string($format) || !in_array($format, ['classic', 'module'], true))
		{
			error_log('[WackoWiki] The config of the external JavaScript library ' . $name . ' holds an unknown format.');

			return null;
		}

		$formats = $library['formats'] ?? null;

		if (!is_array($formats) || !isset($formats[$format]) || !is_array($formats[$format]))
		{
			error_log('[WackoWiki] The config of the external JavaScript library ' . $name . ' holds no "' . $format . '" format.');

			return null;
		}

		$profile	= $formats[$format];
		$path		= $profile['path'] ?? null;
		$local		= $profile['local'] ?? null;

		if (!is_string($path) || $path === '' || !is_string($local) || $local === '')
		{
			error_log('[WackoWiki] The config of the external JavaScript library ' . $name . ' misses the path or the local copy of its format.');

			return null;
		}

		$chunks = $profile['chunks'] ?? null;

		if ($chunks === null)
		{
			// the profile holds no chunk files
			$chunks = '';
		}
		elseif (!is_string($chunks))
		{
			error_log('[WackoWiki] The config of the external JavaScript library ' . $name . ' holds chunk files that are not a text.');

			return null;
		}

		$mirrors = $library['mirrors'] ?? null;

		if (!is_array($mirrors) || $mirrors === [])
		{
			error_log('[WackoWiki] The config of the external JavaScript library ' . $name . ' holds no mirror.');

			return null;
		}

		$list = [];

		foreach ($mirrors as $mirror)
		{
			if (!is_string($mirror) || $mirror === '')
			{
				error_log('[WackoWiki] The config of the external JavaScript library ' . $name . ' holds a mirror that is not a text.');

				return null;
			}

			$list[] = $mirror;
		}

		return [
			'config'	=> $fields['config'],
			'npm'		=> $fields['npm'],
			'version'	=> $fields['version'],
			'format'	=> $format,
			'path'		=> $path,
			'local'		=> $local,
			'chunks'	=> $chunks,
			'mirrors'	=> $list,
		];
	}

	/**
	 * The URL of the local copy of an external JavaScript library.
	 *
	 * The wiki serves the library from its own server when it holds a local
	 * copy of it (the release builder bundles the offline copies with
	 * --external-libs, a wiki in a local network or a wiki without internet
	 * access serves them from its own server), the CDN copies otherwise.
	 * The source of the library is a key of the configuration: 'auto'
	 * chooses the local copy when the wiki holds one and the CDN copies
	 * otherwise, 'local' and 'cdn' force one of them; a forced local copy
	 * that is not there falls back to the CDN copies, the warning goes
	 * into the log of the server and not into the page of the visitor.
	 *
	 * @param string	$source		The source of the library ('auto', 'local' or 'cdn')
	 * @param string	$local_path	The path of the local copy, relative to the wiki
	 *
	 * @return string				The URL of the local copy, empty when the CDN copies take over
	 */
	function external_js_local_url(string $source, string $local_path): string
	{
		$source		= mb_strtolower(Ut::text($source));
		$local_path	= Ut::file_path($local_path);

		if ($source !== 'cdn' && $local_path !== '' && file_exists($local_path))
		{
			return $this->db->base_path . $local_path;
		}

		if ($source === 'local')
		{
			error_log('[WackoWiki] The local copy of an external JavaScript library is not there: ' . $local_path);
		}

		return '';
	}

	/**
	 * The loader of an external JavaScript library from the CDN copies.
	 *
	 * The mirrors of the config file name the URLs of the library: the
	 * browser loads the library from the first mirror that answers, a
	 * mirror that does not answer (an edge that refuses the request, a
	 * network that blocks it) falls through to the next mirror. The
	 * placeholders of the mirrors ({pkg}, {version}, {path}) are replaced
	 * with the package, the version and the path of the config file. The
	 * loader is a script of the wiki: the content security policy trusts
	 * the scripts that it inserts (strict-dynamic), the events are bound
	 * as listeners and not as attributes of the tag. When no mirror
	 * answers, the warning goes into the console of the browser.
	 *
	 * The format of the library chooses the loader: 'classic' injects the
	 * script tags in order, 'module' imports the ESM build of the library
	 * - the browser loads its chunk files alongside it. The callback of
	 * the module loader runs with the library bound to 'library'.
	 *
	 * @param array{config: string, npm: string, version: string, format: string, path: string, local: string, chunks: string, mirrors: list<string>}	$library	The entry of the library
	 * @param string																																		$on_load	The JavaScript that runs when the library is loaded
	 *
	 * @return string				The loader in a script tag
	 */
	function external_js_loader(array $library, string $on_load = ''): string
	{
		$lines	= [];

		foreach ($library['mirrors'] as $mirror)
		{
			$source	= str_replace(
				['{pkg}', '{version}', '{path}'],
				[$library['npm'], $library['version'], $library['path']],
				$mirror);

			$lines[]	= "\t\t'" . addcslashes($source, "'\\") . "'";
		}

		$urls	= implode(",\n", $lines);

		if ($library['format'] === 'module')
		{
			return <<<EOD
<script type="module">
(async function ()
{
	var mirrors	= [
{$urls}
	];

	for (var i = 0; i < mirrors.length; i++)
	{
		try
		{
			var ns			= await import(mirrors[i]);
			var library		= ns.default ?? ns;

			{$on_load}

			return;
		}
		catch (e)
		{
			// the next mirror
		}
	}

	console.warn('[WackoWiki] None of the sources of an external JavaScript library answered.');
} ());
</script>
EOD;
		}

		return <<<EOD
<script>
(function ()
{
	var sources	= [
{$urls}
	];

	var i		= 0;

	function ready ()
	{
		{$on_load}
	}

	function load ()
	{
		if (i >= sources.length)
		{
			console.warn('[WackoWiki] None of the sources of an external JavaScript library answered.');

			return;
		}

		var script	= document.createElement('script');

		script.src	= sources[i++];
		script.addEventListener('load', ready);
		script.addEventListener('error', load);

		document.head.appendChild(script);
	}

	load ();
} ());
</script>
EOD;
	}

	// to use by actions to add some inside <head> or above </body>
	//	e.g. to adding custom CSS or JS
	function add_html(string $section, string $text): void
	{
		if (! in_array($text, $this->html_addition[$section] ?? []))
		{
			$this->html_addition[$section][] = $text;
		}
	}

	function get_html_addition(string $section): string
	{
		if (empty($this->html_addition[$section]))
		{
			return '';
		}

		$out = implode("\n", $this->html_addition[$section]);

		// Apply nonce late (after possible no_cache() calls)
		return $this->apply_csp_nonce($out);
	}

	// helper to apply nonce retroactively
	private function apply_csp_nonce(string $html): string
	{
		if (empty($this->db->csp_nonce) || !str_contains($html, '<script')) {
			return $html;
		}

		// Simple regex to inject nonce into <script> tags that don't have one yet
		// (handles src= and inline)
		return preg_replace_callback(
			'#<script\b(?![^>]*nonce=)([^>]*?)>#i',
			function ($matches) {
				return '<script' . $matches[1] . $this->db->csp_nonce . '>';
			},
			$html
		) ?? $html;
	}

	// HANDLER HELPERS
	function ensure_page(bool $forums = false): void
	{
		if (!($p = $this->page))
		{
			$this->show_must_go_on();
		}
		else if ($p['comment_on_id'])
		{
			// The comment is shown on the page that it comments: the visitor
			// is sent there, to the page of the comments that holds the
			// comment.
			$parent_tag = $this->get_page_tag(Ut::integer($p['comment_on_id']));

			if ($parent_tag)
			{
				$comment_page = $this->get_comment_page(Ut::integer($p['comment_on_id']), Ut::text($p['created']), Ut::integer($p['page_id']));

				$this->http->redirect(
					$this->href('', $parent_tag, ['show_comments' => 1, 'p' => $comment_page], false, Ut::text($p['tag']))
				);
			}
			else
			{
				// The page that the comment comments is gone: the visitor must
				// not be sent back to the comment.
				$this->show_must_go_on();
			}
		}
		else if ($this->forum && !$this->is_admin() && !$forums)
		{
			$this->show_must_go_on();
		}
	}

	function reload_me(): void
	{
		$this->http->redirect($this->href($this->method));
	}

	/**
	 * Send the visitor away from a page that it may not see.
	 *
	 * @param array<string, mixed>	$param	The parameters of the address.
	 */
	function show_must_go_on(array $param = []): void
	{
		$this->http->redirect($this->href('', '', $param));
	}

	function login_page(): void
	{
		$this->http->redirect($this->href('', $this->db->login_page, Ut::random_token(4)));
	}

	/**
	 * Remember the page that the visitor goes back to after the login.
	 *
	 * The session holds the name of the page: the address of the page is
	 * built when the visitor goes back. The name of the page must not be
	 * changed twice, the address of a page with an underscore in its name
	 * would not be found any more.
	 */
	function remember_go_back(): void
	{
		if ($this->page && !$this->no_way_back && $this->tag != $this->db->root_page)
		{
			$this->sess->sticky_goback = (string) $this->tag;
		}
	}

	function go_back(string $to): void
	{
		if (isset($this->sess->sticky_goback) && $this->sess->sticky_goback)
		{
			$to = (string) $this->sess->sticky_goback;
			unset($this->sess->sticky_goback);
		}

		$this->http->redirect($this->href('', $to, Ut::random_token(4)));
		// NEVER BEEN HERE
	}
}
