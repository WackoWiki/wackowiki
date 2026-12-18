<?php

if (!defined('IN_WACKO'))
{
	exit('No direct script access allowed');
}

/*

########################################################
##              Feed Channels Constructor             ##
########################################################

*/

class Feed
{
	// VARIABLES

	/**
	 * The engine of the wiki.
	 *
	 * The engine is not typed natively: the feed accepts every engine that
	 * answers like the engine of the wiki. The analyser knows the engine
	 * of the wiki.
	 *
	 * @var Wacko
	 */
	public $engine;

	/**
	 * The language of the feed.
	 */
	public string $lang;

	/**
	 * The prefix of the tables of the database.
	 */
	public string $prefix;

	// CONSTRUCTOR

	/**
	 * @param Wacko	$engine	The engine of the wiki.
	 */
	function __construct(&$engine)
	{
		$this->engine	= & $engine;
		$this->lang		= $this->engine->db->language;
		$this->engine->set_language($this->lang, true, true);
		$this->prefix	= $this->engine->db->table_prefix;
	}

	/**
	 * Write a feed into the directory of the feeds.
	 *
	 * A temporary file in the destination directory keeps the previous feed
	 * intact until the complete new document can be published by one rename.
	 *
	 * @param string	$name	The name of the file of the feed.
	 * @param string	$body	The text of the feed.
	 */
	function write_file(string $name, string $body): void
	{
		$file_name	= Ut::file_path(XML_DIR, $name);
		$temp_name	= '';
		$file		= null;
		$published	= false;

		try
		{
			$temp_name = $file_name . '.tmp.' . getmypid() . '.' . bin2hex(random_bytes(6));
			$file = @fopen($temp_name, 'xb');

			if ($file === false)
			{
				throw new RuntimeException('Unable to create a temporary feed');
			}

			$this->write_chunk($file, $body);

			if (!fflush($file))
			{
				throw new RuntimeException('Unable to flush the temporary feed');
			}

			if (!fclose($file))
			{
				$file = null;
				throw new RuntimeException('Unable to close the temporary feed');
			}

			$file = null;
			@chmod($temp_name, CHMOD_FILE);

			if (!@rename($temp_name, $file_name))
			{
				throw new RuntimeException('Unable to publish the feed');
			}

			$published = true;
		}
		catch (Throwable $e)
		{
			error_log('[Feed] Unable to publish ' . $name . ': ' . $e->getMessage());
		}
		finally
		{
			if (is_resource($file))
			{
				fclose($file);
			}

			if (!$published && $temp_name !== '')
			{
				@unlink($temp_name);
			}
		}
	}

	/**
	 * Write a complete chunk or fail without publishing a partial feed.
	 *
	 * @param resource	$file	The file of the feed.
	 * @param string		$data	The text of the chunk.
	 */
	protected function write_chunk($file, string $data): void
	{
		if ($data === '')
		{
			return;
		}

		$written = fwrite($file, $data);

		if ($written !== strlen($data))
		{
			throw new RuntimeException('Unable to write the complete feed');
		}
	}

	/**
	 * Keep only characters that an XML 1.0 document may contain.
	 */
	private function xml_characters(string $text): string
	{
		$text = mb_scrub($text, 'UTF-8');

		return preg_replace(
			'/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u',
			'',
			$text
		) ?? '';
	}

	/**
	 * Escape text for an XML text node. Existing entities are data, not markup.
	 */
	private function xml_text(string $text): string
	{
		return htmlspecialchars($this->xml_characters($text), ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');
	}

	/**
	 * Escape text for a quoted XML attribute.
	 */
	private function xml_attribute(string $text): string
	{
		return htmlspecialchars($this->xml_characters($text), ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}

	/**
	 * href() speaks HTML and therefore writes query separators as &amp;.
	 * Convert those separators back before escaping the URL exactly once as XML.
	 */
	private function xml_url(string $url, bool $attribute = false): string
	{
		$url = str_replace('&amp;', '&', $url);

		return $attribute
			? $this->xml_attribute($url)
			: $this->xml_text($url);
	}

	/**
	 * Split a CDATA closing delimiter without changing the text that a reader
	 * receives. Invalid Unicode and XML-forbidden controls cannot enter it.
	 */
	private function xml_cdata(string $text): string
	{
		return str_replace(']]>', ']]]]><![CDATA[>', $this->xml_characters($text));
	}

	/**
	 * The name of the file of a feed.
	 *
	 * @param string	$name	The name of the feed.
	 */
	function xml_name(string $name): string
	{
		$site_name = preg_replace('/[^a-zA-Z\d]/', '', mb_strtolower($this->engine->db->site_name));

		return $name . '_' . ($site_name ?? '') . '.xml';
	}

	/**
	 * The head of a feed.
	 *
	 * @param string		$name	The name of the message of the head of the feed.
	 * @param string		$title	The name of the message of the title of the feed.
	 * @param string|null	$link	The address of the feed.
	 */
	function feed_header(string $name, string $title, ?string $link = null): string
	{
		$link ??= $this->engine->db->base_url;

		$site_logo	= $this->engine->db->get_string('site_logo');
		$logo_width	= $this->engine->db->get_int('logo_width');
		$logo_height	= $this->engine->db->get_int('logo_height');
		$logo_url	= Ut::file_path(IMAGE_DIR, $site_logo);

		#xmlns:dc="http://purl.org/dc/elements/1.1/"					-> <dc:creator>
		#xmlns:content="http://purl.org/rss/1.0/modules/content/"
		#xmlns:slash="http://purl.org/rss/1.0/modules/slash/"			-> <slash:comments>

		return
			'<?xml version="1.0" encoding="utf-8"?>' . "\n" .
			'<?xml-stylesheet type="text/css" href="' . $this->xml_url($this->engine->db->theme_url . 'css/wacko.css', true) . '" media="screen"?>' . "\n" .
			'<rss version="2.0" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:slash="http://purl.org/rss/1.0/modules/slash/">' . "\n" .
			'<channel>' . "\n" .
				'<title>' . $this->xml_text($this->engine->db->site_name . $this->engine->_t($title)) . '</title>' . "\n" .
				'<link>' . $this->xml_url($link) . '</link>' . "\n" .
				'<description>' . $this->xml_text($this->engine->_t($name) . $this->engine->db->site_name) . '</description>' . "\n" .
				($this->engine->db->terms_page
					? '<copyright>' . $this->xml_url($this->engine->href('', $this->engine->db->terms_page)) . '</copyright>' . "\n"
					: '') .
				'<language>' . $this->xml_text($this->lang) . '</language>' . "\n" .
				'<lastBuildDate>' . $this->xml_text(date('r')) . '</lastBuildDate>' . "\n" .
				($site_logo
					?	'<image>' . "\n" .
							'<title>' . $this->xml_text($this->engine->db->site_name . $this->engine->_t($title)) . '</title>' . "\n" .
							'<link>' . $this->xml_url($link) . '</link>' . "\n" .
							'<url>' . $this->xml_url($this->engine->db->base_url . $logo_url) . '</url>' . "\n" .
							'<width>' . $this->xml_text((string) $logo_width) . '</width>' . "\n" .
							'<height>' . $this->xml_text((string) $logo_height) . '</height>' . "\n" .
						'</image>' . "\n"
					:	'');
	}

	function changes(): void
	{
		$limit	= 30;
		$name	= $this->xml_name('changes');
		$count	= 0;

		$reset_canonical = $this->engine->canonical;
		$this->engine->canonical = true;

		try
		{
			$xml = $this->feed_header('ChangesXML', 'ChangesXMLTitle');

			[$pages, ] = $this->engine->load_changed();

			foreach ($pages as $page)
			{
				if ($this->engine->db->hide_locked)
				{
					$access = $this->engine->has_access('read', Ut::integer($page['page_id']), GUEST);
				}
				else
				{
					$access = true;
				}

				if ($access && ($count < $limit))
				{
					$changes_link = $this->engine->db->get_string('xml_changes_link');

					$link = match ($changes_link) {
						'1'			=> $this->engine->href('diff', Ut::nullable_text($page['tag']), ['a' => $page['revision_id'], 'b' => '', 'diffmode' => $this->engine->db->default_diff_mode]),
						'2'			=> $this->engine->href('show', Ut::nullable_text($page['tag']), ['revision_id' => $page['revision_id']]),
						'3'			=> $this->engine->href('revisions', Ut::nullable_text($page['tag'])),
						default		=> $this->engine->href('', Ut::nullable_text($page['tag'])),
					};

					$description =
						Ut::text($page['modified']) . ' ' . Ut::text($this->engine->_t('By')) . ' ' .
						Ut::text($page['user_name'] ?: $this->engine->_t('Guest')) .
						($page['edit_note'] ? ' [' . Ut::text($page['edit_note']) . ']' : '');

					$count++;
					$xml .=
						'<item>' . "\n" .
							'<title>' . $this->xml_text(Ut::text($page['tag'])) . '</title>' . "\n" .
							'<link>' . $this->xml_url($link) . '</link>' . "\n" .
							'<guid>' . $this->xml_url($this->engine->href('', Ut::nullable_text($page['tag']))) . '</guid>' . "\n" .
							'<pubDate>' . $this->xml_text(date('r', $this->engine->sql2time(Ut::text($page['modified'])))) . '</pubDate>' . "\n" .
							'<description>' . $this->xml_text($description) . '</description>' . "\n" .
						'</item>' . "\n";
				}
			}

			$xml .= '</channel>' . "\n";
			$xml .= '</rss>';

			$this->write_file($name, $xml);
		}
		catch (Throwable $e)
		{
			error_log('[Feed] Unable to publish the changes feed: ' . $e->getMessage());
		}
		finally
		{
			$this->engine->canonical = $reset_canonical;
		}
	}

	/**
	 * The feed of the news of the wiki.
	 *
	 * @param string	$feed_cluster	The name of the cluster of the news.
	 */
	function feed(string $feed_cluster = ''): void
	{
		$limit			= 10;
		$name			= $this->xml_name('news');
		$news_cluster	= empty($feed_cluster) ? $this->engine->db->news_cluster : $feed_cluster;
		$news_levels	= $this->engine->db->get_string('news_levels');

		$reset_canonical	= $this->engine->canonical;
		$reset_static_feed	= $this->engine->static_feed;
		$reset_context		= $this->engine->current_context;

		$this->engine->canonical	= true;
		$this->engine->static_feed	= true;

		try
		{
			// collect data
			$pages = $this->engine->db->load_all(
				'SELECT p.page_id, p.tag, p.title, p.created, p.body, p.body_r, p.comments, p.page_lang ' .
				"FROM {$this->prefix}page p, " .
					"{$this->prefix}acl AS a " .
				'WHERE p.page_id = a.page_id ' .
					"AND a.privilege = 'read' AND a.list = '*' " .
					'AND p.comment_on_id = 0 ' .
					'AND p.noindex <> 1 ' .
					'AND p.deleted <> 1 ' .
					'AND ' . $this->engine->db->regexp('p.tag', '^' . $news_cluster . $news_levels . '$') . ' ' .
				'ORDER BY p.created DESC ' .
				'LIMIT ' . (int) $limit);

			if ($pages)
			{
				// build an array
				$object_ids = [];

				foreach ($pages as $page)
				{
					$object_ids[] = Ut::integer($page['page_id']);
				}

				$this->engine->preload_categories($object_ids, OBJECT_PAGE);
				$this->engine->preload_file_links($object_ids);
			}

			// build output
			$xml = $this->feed_header('NewsXML', 'NewsXMLTitle', $this->engine->href('', $news_cluster));

			$i = 0;

			if ($pages)
			{
				foreach ($pages as $page)
				{
					$i++;

					$categories	= $this->engine->load_categories(Ut::integer($page['page_id']), OBJECT_PAGE, false);

					// this is a news article
					$title	= $page['title'];
					$link	= $this->engine->href('', Ut::nullable_text($page['tag']));
					$pdate	= date('r', $this->engine->sql2time(Ut::text($page['created'])));
					$coms	= $page['comments'];

					// recompile if necessary
					if ($page['body_r'] == '')
					{
						$page['body_r'] = $this->engine->compile_body(Ut::text($page['body']), Ut::integer($page['page_id']), true, true);
					}

					// TODO: format -> add ['feed' => true]
					$this->engine->context[++$this->engine->current_context] = Ut::text($page['tag']);
					$text	= $this->engine->format(Ut::text($page['body_r']), 'post_wacko', ['strip_marker' => true]);
					$this->engine->current_context--;

					$xml .=
						'<item>' . "\n" .
							'<title>' . $this->xml_text(Ut::text($title)) . '</title>' . "\n" .
							'<link>' . $this->xml_url($link) . '</link>' . "\n" .
							'<guid isPermaLink="true">' . $this->xml_url($link) . '</guid>' . "\n" .
							'<description><![CDATA[' . $this->xml_cdata($text) . ']]></description>' . "\n" .
							'<pubDate>' . $this->xml_text($pdate) . '</pubDate>' . "\n";

					foreach ($categories as $category)
					{
						$xml .= '<category>' . $this->xml_text(Ut::text($category['category'])) . '</category>' . "\n";
					}

					if ($coms)
					{
						$xml .=	'<comments>' . $this->xml_url($this->engine->href('', Ut::nullable_text($page['tag']), ['show_comments' => 1, '#' => 'header-comments'])) . '</comments>' . "\n";
						$xml .=	'<slash:comments>' . $this->xml_text(Ut::text($page['comments'])) . '</slash:comments>' . "\n";
					}

					$xml .=  '</item>' . "\n";

					if ($i >= $limit)
					{
						break;
					}
				}
			}

			$xml .=		'</channel>' . "\n";
			$xml .= '</rss>';

			$this->write_file($name, $xml);
		}
		catch (Throwable $e)
		{
			error_log('[Feed] Unable to publish the news feed: ' . $e->getMessage());
		}
		finally
		{
			for ($i = $reset_context + 1; $i <= $this->engine->current_context; ++$i)
			{
				unset($this->engine->context[$i]);
			}

			$this->engine->current_context	= $reset_context;
			$this->engine->canonical	= $reset_canonical;
			$this->engine->static_feed	= $reset_static_feed;
		}
	}

	function comments(): void
	{
		$limit	= 20;
		$name	= $this->xml_name('comments');
		$count	= 0;
		$attempts	= 0;

		$reset_canonical	= $this->engine->canonical;
		$reset_static_feed	= $this->engine->static_feed;
		$reset_tag			= $this->engine->tag;
		$reset_context		= $this->engine->current_context;

		$this->engine->canonical	= true;
		$this->engine->static_feed	= true;

		$file_name	= Ut::file_path(XML_DIR, $name);
		$temp_name	= '';
		$file		= null;
		$published	= false;

		try {
			// Write in the destination directory so that the final rename is
			// atomic. A failed generation leaves the previous feed untouched.
			$temp_name = $file_name . '.tmp.' . getmypid() . '.' . bin2hex(random_bytes(6));
			$file = @fopen($temp_name, 'xb');

			if ($file === false)
			{
				throw new RuntimeException('Unable to create a temporary comment feed');
			}

			$this->write_chunk($file, $this->feed_header('CommentsXML', 'CommentsXMLTitle'));

			if ($comments = $this->engine->load_comment_feed_candidates())
			{
				foreach ($comments as $comment)
				{
					$access = $this->engine->has_access('read', Ut::integer($comment['comment_on_id']), GUEST);

					if (!$access)
					{
						continue;
					}

					// At most 20 body queries are made, even if a candidate is
					// deleted concurrently and does not produce an item.
					if ($attempts >= $limit)
					{
						break;
					}

					$attempts++;

					// Fetch the body only for an accessible comment that may be
					// emitted. Candidate comments are intentionally metadata-only.
					$body = $this->engine->load_comment_body(Ut::integer($comment['page_id']));

					if ($body === null)
					{
						throw new RuntimeException('A comment disappeared while the feed was generated');
					}

					if (!empty($body['deleted']) || !empty($body['parent_deleted']))
					{
						unset($body);
						continue;
					}

					$count++;
					$comment['body']	= $body['body'];
					$comment['body_r']	= $body['body_r'];

					// recompile if necessary
					if ($comment['body_r'] == '')
					{
						$comment['body_r'] = $this->engine->compile_body(Ut::text($comment['body']), Ut::integer($comment['page_id']), false, true);
					}

					// set page context
					$this->engine->tag = Ut::text($comment['page_tag']);
					$this->engine->context[++$this->engine->current_context] = Ut::text($comment['page_tag']);
					$text = $this->engine->format(Ut::text($comment['body_r']), 'post_wacko', ['strip_marker' => true]);
					$this->engine->current_context--;

					$title =
						Ut::text($comment['title']) . ' ' . Ut::text($this->engine->_t('From')) . ' ' .
						Ut::text($comment['user_name'] ?: $this->engine->_t('Guest'));

					$item =
						'<item>' . "\n" .
							'<title>' . $this->xml_text($title) . '</title>' . "\n" .
							'<link>' . $this->xml_url($this->engine->href('', Ut::nullable_text($comment['tag']))) . '</link>' . "\n" .
							'<guid>' . $this->xml_url($this->engine->href('', Ut::nullable_text($comment['tag']))) . '</guid>' . "\n" .
							'<pubDate>' . $this->xml_text(date('r', $this->engine->sql2time(Ut::text($comment['created'])))) . '</pubDate>' . "\n" .
							'<dc:creator>' . $this->xml_text(Ut::text($comment['user_name'])) . '</dc:creator>' . "\n" .
							'<description><![CDATA[' . $this->xml_cdata($text) . ']]></description>' . "\n" .
						'</item>' . "\n";

					$this->write_chunk($file, $item);
					unset($body, $comment['body'], $comment['body_r'], $title, $text, $item);
				}
			}

			$this->write_chunk($file, '</channel>' . "\n");
			$this->write_chunk($file, '</rss>');

			if (!fflush($file))
			{
				throw new RuntimeException('Unable to flush the temporary comment feed');
			}

			if (!fclose($file))
			{
				$file = null;
				throw new RuntimeException('Unable to close the temporary comment feed');
			}

			$file = null;
			@chmod($temp_name, CHMOD_FILE);

			if (!@rename($temp_name, $file_name))
			{
				throw new RuntimeException('Unable to publish the comment feed');
			}

			$published = true;
		}
		catch (Throwable $e) {
			error_log('[Feed] Unable to publish the comments feed: ' . $e->getMessage());
		}
		finally {
			if (is_resource($file))
			{
				fclose($file);
			}

			if (!$published && $temp_name !== '')
			{
				@unlink($temp_name);
			}

			for ($i = $reset_context + 1; $i <= $this->engine->current_context; ++$i)
			{
				unset($this->engine->context[$i]);
			}

			$this->engine->current_context	= $reset_context;
			$this->engine->tag			= $reset_tag;
			$this->engine->canonical	= $reset_canonical;
			$this->engine->static_feed	= $reset_static_feed;
		}
	}

	// Sitemaps XML file: http://www.sitemaps.org
	function site_map(): void
	{
		// collect data
		$pages = $this->engine->db->load_all(
			'SELECT p.page_id, p.owner_id, p.user_id, p.tag, p.modified, p.page_lang ' .
			"FROM {$this->prefix}page p, " .
				"{$this->prefix}acl AS a " .
			'WHERE p.page_id = a.page_id ' .
				"AND a.privilege = 'read' AND a.list = '*' " .
				'AND p.comment_on_id = 0 ' .
				'AND p.noindex <> 1 ' .
				'AND p.deleted <> 1 ' .
			'ORDER BY p.modified DESC, ' .
			($this->engine->db->db_driver === 'pgsql'
				? 'p.tag COLLATE "C"'
				: 'CAST(p.tag AS ' . $this->engine->db->binary() . ')'));

		$sitemap_gz		= $this->engine->db->get_int('xml_sitemap_gz');
		$stylesheet		= Ut::file_path(THEME_DIR, '_common/sitemap.xsl');

		$xml  = '<?xml version="1.0" encoding="utf-8"?>' . "\n";
		$xml .= $sitemap_gz
				? ''
				: '<?xml-stylesheet type="text/xsl" href="' . $this->xml_url($this->engine->db->base_path . $stylesheet, true) . '"?>' . "\n";
		$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

		if ($pages)
		{
			foreach ($pages as $page)
			{
				// for href()
				$this->engine->cache_page($page, true);

				// days since last change
				$days_last_change = (time() - $this->engine->sql2time(Ut::text($page['modified']))) / DAYSECS;

				$freq = match (true) {
					$days_last_change < 15	=> 'daily',
					$days_last_change < 30	=> 'weekly',
					$days_last_change < 60	=> 'monthly',
					default					=> 'yearly',
				};

				$xml .=
					'<url>' . "\n" .
						'<loc>' . $this->xml_url($this->engine->href('', Ut::nullable_text($page['tag']), null, false, '', false, true)) . '</loc>' . "\n" .
						'<lastmod>' . $this->xml_text(substr(Ut::text($page['modified']), 0, 10)) . '</lastmod>' . "\n" .
						'<changefreq>' . $this->xml_text($freq) . '</changefreq>' . "\n" .
					'</url>' . "\n";
			}
		}

		$xml .= '</urlset>';

		if ($sitemap_gz)
		{
			$file_name	= Ut::file_path(XML_DIR, SITEMAP_XML . '.gz');
			$file		= gzopen($file_name, 'wb' . BACKUP_COMPRESSION_RATE);

			if ($file === false)
			{
				throw new RuntimeException('Unable to create the sitemap of the wiki');
			}

			gzwrite($file, $xml);
			gzclose($file);
			@chmod($file_name, CHMOD_FILE);
		}
		else
		{
			$this->write_file(SITEMAP_XML, $xml);
		}
	}

	// OpenSearch XML description file
	function open_search(): void
	{
		$reset_canonical = $this->engine->canonical;
		$this->engine->canonical = true;

		try
		{
			$template = $this->engine->href('', $this->engine->db->search_page) . '?phrase={searchTerms}';
			$xml =
				'<?xml version="1.0"?>' . "\n" .
				'<OpenSearchDescription xmlns="http://a9.com/-/spec/opensearch/1.1/">' . "\n" .
					'<ShortName>' . $this->xml_text($this->engine->db->site_name) . '</ShortName>' . "\n" .
					'<Description>' . $this->xml_text($this->engine->db->site_name) . '</Description>' . "\n" .
					'<InputEncoding>UTF-8</InputEncoding>' . "\n" .
					'<Image height="16" width="16" type="image/x-icon">' . $this->xml_url($this->engine->get_favicon()) . '</Image>' . "\n" .
					'<Url type="text/html" method="get" template="' . $this->xml_url($template, true) . '" />' . "\n" .
				'</OpenSearchDescription>';

			$this->write_file('opensearch.xml', $xml);
		}
		catch (Throwable $e)
		{
			error_log('[Feed] Unable to publish the OpenSearch description: ' . $e->getMessage());
		}
		finally
		{
			$this->engine->canonical = $reset_canonical;
		}
	}

}
