<?php

if (!defined('IN_WACKO'))
{
	exit;
}

require_once __DIR__ . '/mailconfiguration.php';

/**
 * The configuration of the wiki.
 *
 * The configuration lives in the array of the class, the magic accessors of
 * the class hand the keys of the configuration over as the properties of the
 * class. The keys that the class reads itself are the properties below.
 *
 * @property string	$abuse_email                   The value of the configuration.
 * @property string	$account_page                  The value of the configuration.
 * @property string	$admin_email                   The value of the configuration.
 * @property string	$admin_name                    The value of the configuration.
 * @property string	$allowed_email_domains         The value of the configuration.
 * @property int|string	$allowed_languages             The value of the configuration.
 * @property string	$base_path                     The path of the wiki, relative to the address of the server.
 * @property string	$base_url                      The address of the wiki.
 * @property string	$category_page                 The value of the configuration.
 * @property string	$changes_page                  The value of the configuration.
 * @property int		$color_scheme                  The value of the configuration.
 * @property string	$comments_page                 The value of the configuration.
 * @property string	$cookie_path                   The path of the cookies of the wiki.
 * @property string	$cookie_prefix                 The prefix of the cookies of the wiki.
 * @property string	$csp_nonce                     The nonce of the content security policy of the answer.
 * @property string	$date_format                   The value of the configuration.
 * @property string	$db_charset                    The value of the configuration.
 * @property string	$db_collation                  The value of the configuration.
 * @property string	$db_driver                     The value of the configuration.
 * @property string	$db_engine                     The value of the configuration.
 * @property string	$db_host                       The value of the configuration.
 * @property string	$db_name                       The value of the configuration.
 * @property string	$db_password                   The value of the configuration.
 * @property string	$db_port                       The value of the configuration.
 * @property string	$db_user                       The value of the configuration.
 * @property string	$db_vendor                     The value of the configuration.
 * @property string	$default_comment_acl           The value of the configuration.
 * @property string	$default_create_acl            The value of the configuration.
 * @property string	$default_read_acl              The value of the configuration.
 * @property string	$default_upload_acl            The value of the configuration.
 * @property string	$default_write_acl             The value of the configuration.
 * @property string	$diff_modes                    The value of the configuration.
 * @property string	$email_from                    The value of the configuration.
 * @property string	$email_pattern                 The value of the configuration.
 * @property string	$email_subject_prefix          The value of the configuration.
 * @property string	$forbidden_email_domains       The value of the configuration.
 * @property string	$forum_cluster                 The value of the configuration.
 * @property string	$groups_page                   The value of the configuration.
 * @property string	$hashid_seed                   The value of the configuration.
 * @property string	$help_page                     The value of the configuration.
 * @property string	$index_page                    The value of the configuration.
 * @property string	$language                      The value of the configuration.
 * @property string	$license                       The value of the configuration.
 * @property string	$login_page                    The value of the configuration.
 * @property string	$maint_last_update             The value of the configuration.
 * @property string	$name_date_macro               The value of the configuration.
 * @property string	$news_cluster                  The value of the configuration.
 * @property string	$news_levels                   The value of the configuration.
 * @property string	$news_structure                The value of the configuration.
 * @property string	$noreply_email                 The value of the configuration.
 * @property string	$open_url                      The value of the configuration.
 * @property string	$orphaned_page                 The value of the configuration.
 * @property string	$password_page                 The value of the configuration.
 * @property string	$phpmailer_method              The value of the configuration.
 * @property string	$privacy_page                  The value of the configuration.
 * @property string	$random_page                   The value of the configuration.
 * @property string	$recovery_password             The value of the configuration.
 * @property string	$registration_page             The value of the configuration.
 * @property string	$removals_page                 The value of the configuration.
 * @property string	$rename_global_acl             The value of the configuration.
 * @property string	$reserved_namespaces           The value of the configuration.
 * @property string	$reverse_proxy_addresses       The value of the configuration.
 * @property string	$reverse_proxy_header          The value of the configuration.
 * @property string	$root_page                     The value of the configuration.
 * @property string	$sandbox                       The value of the configuration.
 * @property string	$search_page                   The value of the configuration.
 * @property string	$site_desc                     The value of the configuration.
 * @property string	$site_favicon                  The value of the configuration.
 * @property string	$site_logo                     The value of the configuration.
 * @property string	$site_name                     The value of the configuration.
 * @property string	$smtp_connection_mode          The value of the configuration.
 * @property string	$smtp_host                     The value of the configuration.
 * @property string	$smtp_password                 The value of the configuration.
 * @property string	$smtp_username                 The value of the configuration.
 * @property string	$standard_handlers             The value of the configuration.
 * @property string	$system_message                The value of the configuration.
 * @property string	$system_message_type           The value of the configuration.
 * @property string	$system_seed                   The seed of the wiki: the codes of the wiki are built with it.
 * @property string	$system_seed_hash              The hash of the seed of the system.
 * @property string	$table_prefix                  The prefix of the tables of the database.
 * @property string	$terms_page                    The value of the configuration.
 * @property string	$theme                         The theme of the wiki.
 * @property string	$theme_color                   The value of the configuration.
 * @property string	$theme_url                     The address of the theme of the wiki.
 * @property string	$time_format                   The value of the configuration.
 * @property string	$time_format_seconds           The value of the configuration.
 * @property string	$timezone                      The value of the configuration.
 * @property string	$tools_page                    The value of the configuration.
 * @property string	$trusted_domains               The value of the configuration.
 * @property string	$upload                        The value of the configuration.
 * @property string	$upload_allowed_exts           The value of the configuration.
 * @property string	$upload_banned_exts            The value of the configuration.
 * @property string	$users_page                    The value of the configuration.
 * @property string	$wacko_version                 The version of the wiki.
 * @property string	$wanted_page                   The value of the configuration.
 * @property string	$whatsnew_page                 The value of the configuration.
 * @property array<mixed>|string	$wikiedit_toolbar              The value of the configuration.
 * @property string	$youarehere_text               The value of the configuration.
 * @property int	$acl_lock                      The value of the configuration.
 * @property int	$allow_email_reuse             The value of the configuration.
 * @property int	$allow_intercom                The value of the configuration.
 * @property int	$allow_license_per_page        The value of the configuration.
 * @property int	$allow_massemail               The value of the configuration.
 * @property int	$allow_persistent_cookie       The value of the configuration.
 * @property int	$allow_rawhtml                 The value of the configuration.
 * @property int	$allow_registration            The value of the configuration.
 * @property int	$allow_themes                  The value of the configuration.
 * @property int	$allow_themes_per_page         The value of the configuration.
 * @property int	$allow_x11colors               The value of the configuration.
 * @property int	$american_date                 The value of the configuration.
 * @property int	$anonymize_ip                  The value of the configuration.
 * @property int	$ap_failed_login_count         The value of the configuration.
 * @property int	$ap_max_login_attempts         The value of the configuration.
 * @property int	$approve_new_user              The value of the configuration.
 * @property int	$attachments_handler           The value of the configuration.
 * @property int	$autosubscribe                 The value of the configuration.
 * @property int	$cache                         The value of the configuration.
 * @property int	$cache_sql                     The value of the configuration.
 * @property int	$cache_sql_ttl                 The value of the configuration.
 * @property int	$cache_ttl                     The value of the configuration.
 * @property int	$captcha_edit_page             The value of the configuration.
 * @property int	$captcha_new_comment           The value of the configuration.
 * @property int	$captcha_new_page              The value of the configuration.
 * @property int	$captcha_registration          The value of the configuration.
 * @property int	$categories_handler            The value of the configuration.
 * @property int	$check_mimetype                The value of the configuration.
 * @property int	$check_mx_record               The value of the configuration.
 * @property int	$comment_delay                 The value of the configuration.
 * @property int	$comments_count                The value of the configuration.
 * @property int	$comments_offset               The value of the configuration.
 * @property int	$create_thumbnail              The value of the configuration.
 * @property int	$csp                           The value of the configuration.
 * @property int	$custom_menus                  The value of the configuration.
 * @property int	$debug                         The value of the configuration.
 * @property int	$debug_admin_only              The value of the configuration.
 * @property int	$debug_sql_threshold           The value of the configuration.
 * @property int	$default_diff_mode             The value of the configuration.
 * @property int	$default_rename_redirect       The value of the configuration.
 * @property int	$disable_bracketslinks         The value of the configuration.
 * @property int	$disable_formatters            The value of the configuration.
 * @property int	$disable_safehtml              The value of the configuration.
 * @property int	$disable_wikilinks             The value of the configuration.
 * @property int	$disable_wikiname              The value of the configuration.
 * @property int	$edit_summary                  The value of the configuration.
 * @property int	$email_confirmation            The value of the configuration.
 * @property int	$email_priority                The value of the configuration.
 * @property int	$enable_captcha                The value of the configuration.
 * @property int	$enable_comments               The value of the configuration.
 * @property int	$enable_counters               The value of the configuration.
 * @property int	$enable_email                  The value of the configuration.
 * @property int	$enable_email_notification     The value of the configuration.
 * @property int	$enable_feeds                  The value of the configuration.
 * @property int	$enable_license                The value of the configuration.
 * @property int	$enable_referrers              The value of the configuration.
 * @property int	$enable_security_headers       The value of the configuration.
 * @property int	$enable_system_message         The value of the configuration.
 * @property int	$export_handler                The value of the configuration.
 * @property int	$ext_bad_behaviour             The value of the configuration.
 * @property int	$footer_comments               The value of the configuration.
 * @property int	$footer_files                  The value of the configuration.
 * @property int	$footer_inside                 The value of the configuration.
 * @property int	$footer_tags                   The value of the configuration.
 * @property int	$form_token_time               The value of the configuration.
 * @property int	$forum_topics                  The value of the configuration.
 * @property int	$hide_index                    The value of the configuration.
 * @property int	$hide_locked                   The value of the configuration.
 * @property int	$hide_revisions                The value of the configuration.
 * @property int	$hide_toc                      The value of the configuration.
 * @property int	$image_quality                 The value of the configuration.
 * @property int	$intercom_delay                The value of the configuration.
 * @property int	$invalidate_config_cache       The value of the configuration.
 * @property int	$ip_login_limit_max            The value of the configuration.
 * @property int	$keep_deleted_time             The value of the configuration.
 * @property int	$legacy_inline_code            The value of the configuration.
 * @property int	$link_target                   The value of the configuration.
 * @property int	$list_count                    The value of the configuration.
 * @property int	$log_default_show              The value of the configuration.
 * @property int	$log_level                     The value of the configuration.
 * @property int	$log_purge_time                The value of the configuration.
 * @property int	$login_notice                  The value of the configuration.
 * @property int	$logo_display                  The value of the configuration.
 * @property int	$logo_height                   The value of the configuration.
 * @property int	$logo_width                    The value of the configuration.
 * @property int	$maint_last_cache              The value of the configuration.
 * @property int	$maint_last_delpages           The value of the configuration.
 * @property int	$maint_last_log                The value of the configuration.
 * @property int	$maint_last_oldpages           The value of the configuration.
 * @property int	$maint_last_refs               The value of the configuration.
 * @property int	$maint_last_session            The value of the configuration.
 * @property int	$maint_last_xml_sitemap        The value of the configuration.
 * @property float|int	$max_image_area                The value of the configuration.
 * @property int	$max_image_width               The value of the configuration.
 * @property int	$max_login_attempts            The value of the configuration.
 * @property int	$max_page_size                 The value of the configuration.
 * @property int	$max_tag_length                The value of the configuration.
 * @property int	$max_tag_length_hard           The value of the configuration.
 * @property int	$max_thumb_width               The value of the configuration.
 * @property int	$max_url_reserve               The value of the configuration.
 * @property int	$menu_items                    The value of the configuration.
 * @property int	$min_thumbnail_distance        The value of the configuration.
 * @property int	$minor_edit                    The value of the configuration.
 * @property int	$moders_can_edit               The value of the configuration.
 * @property int	$multilanguage                 The value of the configuration.
 * @property int	$nofollow                      The value of the configuration.
 * @property int	$noindex                       The value of the configuration.
 * @property int	$noreferrer                    The value of the configuration.
 * @property int	$notify_comment                The value of the configuration.
 * @property int	$notify_diff_mode              The value of the configuration.
 * @property int	$notify_minor_edit             The value of the configuration.
 * @property int	$notify_new_user_account       The value of the configuration.
 * @property int	$notify_page                   The value of the configuration.
 * @property int	$notify_upload                 The value of the configuration.
 * @property int	$numerate_links                The value of the configuration.
 * @property int	$opensearch                    The value of the configuration.
 * @property int	$owners_can_remove_comments    The value of the configuration.
 * @property int	$pages_purge_time              The value of the configuration.
 * @property int	$paragrafica                   The value of the configuration.
 * @property int	$permissions_policy            The value of the configuration.
 * @property int	$publish_anonymously           The value of the configuration.
 * @property int	$pwd_admin_min_chars           The value of the configuration.
 * @property int	$pwd_char_classes              The value of the configuration.
 * @property int	$pwd_min_chars                 The value of the configuration.
 * @property int	$pwd_unlike_login              The value of the configuration.
 * @property list<array{string, float, int, string}>	$query_log	The trace of the queries of the request.
 * @property int	$referrer_policy               The value of the configuration.
 * @property int	$referrers_purge_time          The value of the configuration.
 * @property int	$registration_delay            The value of the configuration.
 * @property int	$remove_onlyadmins             The value of the configuration.
 * @property int	$reverse_proxy                 The value of the configuration.
 * @property int	$review                        The value of the configuration.
 * @property int	$section_edit                  The value of the configuration.
 * @property int	$session_length                The value of the configuration.
 * @property int	$session_notice                The value of the configuration.
 * @property int	$session_store                 The value of the configuration.
 * @property int	$show_permalink                The value of the configuration.
 * @property int	$show_spaces                   The value of the configuration.
 * @property int	$smtp_auto_tls                 The value of the configuration.
 * @property int	$smtp_port                     The value of the configuration.
 * @property int	$sorting_comments              The value of the configuration.
 * @property int	$source_handler                The value of the configuration.
 * @property int	$spam_filter                   The value of the configuration.
 * @property int	$sql_mode                      The value of the configuration.
 * @property int	$sticky_rail_mode               The value of the configuration.
 * @property int	$sticky_rail_width              The value of the configuration.
 * @property int	$sticky_rails                   The value of the configuration.
 * @property int	$sticky_toc                    The value of the configuration.
 * @property int	$sticky_toc_comments           The value of the configuration.
 * @property int	$sticky_toc_min                The value of the configuration.
 * @property int	$sticky_toc_neighbours         The value of the configuration.
 * @property int	$sticky_tree                    The value of the configuration.
 * @property int	$sticky_tree_ancestors          The value of the configuration.
 * @property int	$sticky_tree_children           The value of the configuration.
 * @property int	$sticky_tree_depth              The value of the configuration.
 * @property int	$sticky_tree_parent             The value of the configuration.
 * @property int	$sticky_tree_siblings           The value of the configuration.
 * @property int	$store_deleted_pages           The value of the configuration.
 * @property int	$svg_sanitizer                 The value of the configuration.
 * @property int	$system_message_audience       The value of the configuration.
 * @property int	$system_user_id                The id of the user "System".
 * @property int	$tls                           The value of the configuration.
 * @property int	$tls_implicit                  The value of the configuration.
 * @property int	$tree_level                    The value of the configuration.
 * @property int	$typografica                   The value of the configuration.
 * @property int	$upload_images_only            The value of the configuration.
 * @property int	$upload_max_size               The value of the configuration.
 * @property int	$upload_quota                  The value of the configuration.
 * @property int	$upload_quota_per_user         The value of the configuration.
 * @property int	$upload_translit               The value of the configuration.
 * @property int	$upload_translit_lower         The value of the configuration.
 * @property int	$urls_underscores              The value of the configuration.
 * @property int	$user_can_delete_account       The value of the configuration.
 * @property int	$username_chars_max            The value of the configuration.
 * @property int	$username_chars_min            The value of the configuration.
 * @property int	$validate_email                The value of the configuration.
 * @property int	$xml_changes_link              The value of the configuration.
 * @property int	$xml_sitemap                   The value of the configuration.
 * @property int	$xml_sitemap_gz                The value of the configuration.
 * @property int	$xml_sitemap_time              The value of the configuration.
 * @property int	$xml_sitemap_update            The value of the configuration.
 * @property array<string, string>	$aliases                       The aliases of the groups of the wiki: the name of the group and the names of its members.
 * @property array<string, list<int>>	$groups                        The groups of the wiki: the name of the group and the ids of its members.
 * @property string	$machine_sync_stream            The generation of the machine synchronization stream.
 * @property int	$mail_queue_enabled             Whether outgoing mail is queued for the CLI worker.
 * @property int	$mail_queue_batch_size          The default size of a worker batch.
 * @property int	$mail_queue_lease_seconds       The duration of a worker lease.
 * @property int	$mail_queue_max_attempts        The maximum delivery attempts of a message.
 * @property int	$mail_queue_max_age_days        The general queue lifetime in days.
 * @property int	$mail_queue_retention_days      The retention of terminal metadata in days.
 * @property int	$mail_queue_digest_interval     The optional watcher digest interval in seconds, zero for immediate delivery.
 * @property int	$mail_queue_loop_interval       The pause between supervised worker batches in seconds.
 * @property list<string>	$mime_type_exclusions          The value of the configuration.
 * @property bool	$ap_mode                       The administration panel of the wiki is in use.
 * @property bool	$canonical                     The addresses of the wiki are the canonical ones.
 * @property bool	$is_sqlite                     The value of the configuration.
 * @property bool	$rewrite_mode                  The server rewrites the addresses of the wiki.
 * @property mixed	$wacko_patchlevel              The value of the configuration.
 * @implements ArrayAccess<string, mixed>
 */
class Settings extends Dbal implements ArrayAccess, DiagnosticsConfiguration, MailConfiguration
{
	/**
	 * The keys of the configuration that the wiki has changed.
	 *
	 * @var array<string, int>
	 */
	private array $changed = [];

	/**
	 * The file of the cache of the configuration.
	 */
	private string $cachefile;

	public function __construct()
	{
		$cachefile = Ut::join_path(CACHE_CONFIG_DIR, 'config.php');

		// The path of the cache is a constant of the wiki: it never leaves
		// the root of the cache.
		$this->cachefile = $cachefile === false ? CACHE_CONFIG_DIR . '/config.php' : $cachefile;

		// retrieve and unserialize cached settings data
		clearstatcache();

		$cached = null;

		// do not read invalidated (by x-bits) or non-writable cachefile
		if ((@fileperms($this->cachefile) & 0111)
			&& is_writable($this->cachefile)
			&& ($text = file_get_contents($this->cachefile))
			&& is_array($cached = Ut::unserialize($text)))
		{
			$config = [];

			foreach ($cached as $name => $value)
			{
				$config[(string) $name] = $value;
			}

			$this->config = $config;
		}
		else
		{
			// for config_defaults
			$found_rewrite_extension = ((function_exists('apache_get_modules') && in_array('mod_rewrite', apache_get_modules()))
										|| ((getenv('HTTP_MOD_ENV') === 'on') && (getenv('HTTP_MOD_REWRITE') === 'on')));

			require CONFIG_DEFAULTS;

			// A wiki that is not installed yet has no configuration file.
			if (!file_exists(CONFIG_FILE) || filesize(CONFIG_FILE) <= 0)
			{
				// The file of the defaults of the wiki sets the variable of
				// the defaults of the configuration.
				/** @var array<string, mixed> $wacko_config_defaults */
				$this->config = $wacko_config_defaults;
				return; // ready for installer
			}

			require CONFIG_FILE; // TODO: check for array

			// The file of the defaults of the wiki sets the variable of the
			// defaults of the configuration, the file of the site sets the
			// variable of the configuration of the site.
			/** @var array<string, mixed> $wacko_config_defaults */
			/** @var array<string, mixed> $wacko_config */
			$this->config = array_merge($wacko_config_defaults, $wacko_config);

			if (!isset($this->config['wacko_version']))
			{
				return; // ready for installer
			}

			if ($this->wacko_version != WACKO_VERSION && (!$this->system_seed || strlen($this->system_seed) < 20))
			{
				die('WackoWiki fatal error: system_seed in config.php is empty or too short. Please, use 20+ *random* characters to define this variable.');
			}

			$this->system_seed_hash	= hash('sha1', $this->system_seed);
			$this->is_sqlite		= in_array($this->db_driver, ['sqlite', 'sqlite_pdo']);

			if (!RECOVERY_MODE)
			{
				// connecting to db
				parent::__construct();

				// retrieving configuration data from db
				if (!($result = $this->load_all(
					"SELECT config_name, config_value FROM {$this->table_prefix}config")))
				{
					die('Error loading WackoWiki config data: database `config` table is empty.');
				}

				foreach ($result as $row)
				{
					$name = Ut::text($row['config_name'] ?? null);

					if ($name !== '')
					{
						$this->config[$name] = $row['config_value'] ?? null;
					}
				}

				// retrieving system user ID from db
				if (!($result = $this->load_single(
					"SELECT user_id FROM {$this->table_prefix}user WHERE user_name = 'System' LIMIT 1")))
				{
					die("Error loading WackoWiki config data: User 'System' is missing in `user` table.");
				}

				$this->config['system_user_id'] = $result['user_id'];

				// retrieving usergroups data from db
				if (!($result = $this->load_all(
						"SELECT
							g.group_name,
							u.user_id,
							u.user_name
						FROM
							{$this->table_prefix}usergroup_member gm
								INNER JOIN {$this->table_prefix}user u ON (gm.user_id = u.user_id)
								INNER JOIN {$this->table_prefix}usergroup g ON (gm.group_id = g.group_id)")))
				{
					die('Error loading WackoWiki usergroups data: database `usergroup` table is empty.');
				}

				$this->groups	= [];
				$ug				= [];
				$groups			= [];

				foreach ($result as $row)
				{
					$group = Ut::text($row['group_name'] ?? null);

					if ($group === '')
					{
						continue;
					}

					$groups[$group][]	= Ut::integer($row['user_id'] ?? null);
					$ug[$group][]		= Ut::text($row['user_name'] ?? null);
				}

				$this->config['groups'] = $groups;

				// legacy for ACL list
				$this->aliases = [];
				$aliases = [];

				foreach ($ug as $group => $members)
				{
					$aliases[$group] = implode('\n', $members);
				}

				$this->config['aliases'] = $aliases;

				$prefix = '';

				// The url of the site can be empty or malformed, the host
				// of it is then unknown.
				$host = (string) parse_url((string) $this->base_url, PHP_URL_HOST);

				foreach (explode('.', $host) as $part)
				{
					$prefix .= ucfirst(strtolower($part));
				}

				$prefix .= substr(base64_encode(hash('sha1', $this->base_url . $this->system_seed_hash, true)), 1, 6);

				$this->cookie_prefix		= (string) preg_replace('/[^a-z\d]+/i', '', $prefix);
				$this->config['base_path']	= $this->get_base_url($this->canonical);

				// cache to file
				if ($this->wacko_version == WACKO_VERSION)
				{
					uksort($this->config, static fn (string $left, string $right): int => strcmp($left, $right));
					$text = Ut::serialize($this->config, JSON_PRETTY_PRINT);
					// unable to write cache file considered are 'turn config caching off' feature
					@file_put_contents($this->cachefile, $text);
					// mark cache as valid - set x-bits by copying r-bits in them, see fileperms() above
					@chmod($this->cachefile, CHMOD_SAFE | ((CHMOD_SAFE >> 2) & 0111));
				}
			}
		}

		parent::__construct(); // open db

		$this->rebase_url();

		// if .htaccess tell us actual info on mod_rewrite status - use it
		if (getenv('HTTP_MOD_ENV') === 'on' && AUTO_REWRITE)
		{
			$this->rewrite_mode = (getenv('HTTP_MOD_REWRITE') === 'on');
		}
	}

	// for setup/ only
	/**
	 * The configuration of the wiki.
	 *
	 * @return array<string, mixed>
	 */
	public function steal_config(): array
	{
		return $this->config;
	}

	#[\Override]
	public function diagnostic_query_time(): float
	{
		return $this->query_time;
	}

	#[\Override]
	public function diagnostic_query_log(): array
	{
		return $this->query_log;
	}

	#[\Override]
	public function clear_diagnostic_query_log(): void
	{
		$this->query_log = [];
	}

	public function rebase_url(): void
	{
		$this->theme_url	= $this->base_path . Ut::join_path(THEME_DIR, $this->theme) . '/';
		$this->cookie_path	= (string) preg_replace('|https?://[^/]+|i', '', $this->base_url);
	}

	// { $config['ttt'] = 1; } === { $config->ttt = 1; }
	// furthermore: all [] and -> accesses - get/set/isset/unset - are identical

	#[\Override]
	public function offsetSet($i, $value): void
	{
		// The keys of the configuration are the names of the keys, an
		// offset that is nothing is the empty name.
		$this->__set((string) $i, $value);
	}

	#[\Override]
	public function offsetExists($i): bool
	{
		return $this->__isset($i);
	}

	#[\Override]
	public function offsetUnset($i): void
	{
		$this->__unset($i);
	}

	#[\Override]
	public function offsetGet($i): mixed
	{
		return $this->__get($i);
	}

	public function __set(string $i, mixed $value): void
	{
		if (!isset($this->config[$i]) || $this->config[$i] !== $value)
		{
			$this->changed[$i] = 1;
		}

		$this->config[$i] = $value;
	}

	/**
	 * A text of the configuration of the wiki.
	 *
	 * The values of the configuration live in a text column of the
	 * database: a key of the configuration that the site has changed holds
	 * a text there. The helper gives the text of the key, the value of the
	 * default of the wiki when the key holds no text.
	 *
	 * @param string	$key		The name of the key of the configuration.
	 * @param string	$default	The value when the key holds no text.
	 *
	 * @return string	The text of the key.
	 */
	public function get_string(string $key, string $default = ''): string
	{
		$value = $this->config[$key] ?? $default;

		return is_string($value)? $value : $default;
	}

	/**
	 * A number of the configuration of the wiki.
	 *
	 * The values of the configuration live in a text column of the
	 * database: a number is a text there. The helper gives the number of
	 * the key, the value of the default of the wiki when the key holds no
	 * number.
	 *
	 * @param string	$key		The name of the key of the configuration.
	 * @param int		$default	The value when the key holds no number.
	 *
	 * @return int	The number of the key.
	 */
	public function get_int(string $key, int $default = 0): int
	{
		$value = $this->config[$key] ?? $default;

		return is_numeric($value)? (int) $value : $default;
	}

	public function __isset(string $i): bool
	{
		//return array_key_exists($i, $this->config);
		return isset($this->config[$i]);
	}

	public function __unset(string $i): void
	{
		unset($this->config[$i]);
	}

	function invalidate_config_cache(): void
	{
		// we load cache only if x bits set, so clearing 0111 bits will invalidate
		// cachefile may be missing, it's perfectly normal
		@chmod($this->cachefile, CHMOD_SAFE);
	}

	function set(string $name, mixed $value, bool $delete_cache = true): void
	{
		$config[$name] = $value;
		$this->_set($config, $delete_cache);
	}

	/**
	 * Write the values of the configuration into the database.
	 *
	 * @param array<string, mixed>	$config		The keys of the configuration and their values.
	 * @param bool					$delete_cache	Whether the cache of the configuration is invalidated.
	 */
	function _set(array $config, bool $delete_cache = true): void
	{
		$values = [];

		foreach ($config as $name => $value)
		{
			if (!isset($this->config[$name]) || $this->config[$name] != $value || isset($this->changed[$name]))
			{
				// The id of the row is given by the database. SQLite keeps
				// the id that is written, a row of the configuration with
				// the id 0 would break the next row with a new key.
				$values[]				= "(" . $this->q($name) . ", " . $this->q(Ut::text($value)) . ")";
				$this->config[$name]	= $value;

				unset($this->changed[$name]);
			}
		}

		// to update existing values we use INSERT ... ON DUPLICATE KEY UPDATE
		// https://dev.mysql.com/doc/refman/8.0/en/insert-on-duplicate.html
		if ($values)
		{
			$this->sql_query(
				"INSERT INTO {$this->table_prefix}config (config_name, config_value)
					VALUES " .
						implode(', ', $values) . " " .
					($this->is_sqlite || $this->db_driver === 'pgsql'
						? "ON CONFLICT(config_name) DO UPDATE SET
							config_name		= excluded.config_name,
							config_value	= excluded.config_value"
						: "ON DUPLICATE KEY UPDATE
							config_name		= VALUES(config_name),
							config_value	= VALUES(config_value)"
					)
				);

			if ($delete_cache)
			{
				$this->invalidate_config_cache();
			}
		}
	}

	// CHECK WEBSITE LOCKING
	function is_locked(string $file = SITE_LOCK): bool
	{
		return str_starts_with((string) @file_get_contents($file), '1');
	}

	// lock the site
	// writes value to lock file
	//		file	= lock file in config folder
	function lock(string $file = SITE_LOCK): void
	{
		$this->set_locked($file, true);
	}

	// unlock the site
	// writes value to lock file
	//		file	= lock file in config folder
	function unlock(string $file = SITE_LOCK): void
	{
		$this->set_locked($file, false);
	}

	// lock or unlock the site
	// the state of the lock is written, it is not toggled
	function set_locked(string $file = SITE_LOCK, bool $locked = true): void
	{
		@file_put_contents($file, ($locked? '1' : '0'));
	}

	// lock or unlock the site, the state of the lock is toggled
	function toggle_lock(string $file = SITE_LOCK): void
	{
		$this->set_locked($file, !$this->is_locked($file));
	}

	// returns the full absolute or relative URL to the directory where WackoWiki is installed
	function get_base_url(?bool $absolute = null): string
	{
		// The webserver of a wiki always has these values. The wiki runs
		// outside a web request too (the tools of the administrator), the
		// values are optional there.
		$server_port	= Ut::text($_SERVER['SERVER_PORT'] ?? null);
		$server_name	= Ut::text($_SERVER['SERVER_NAME'] ?? null);
		$script_name	= Ut::text($_SERVER['SCRIPT_NAME'] ?? null);

		$base_url = ($server_port == 443
				? 'https'
				: 'http'
			) . '://' .
			$server_name .
			($server_port !== '' && !in_array($server_port, [80, 443])
				? ':' . $server_port
				: ''
			);
		$base_path = (($path = str_replace('//', '/', trim(strtr(dirname($script_name), '\\', '/'), '/')))
				? '/' . $path
				: ''
			) . '/';

		return ($absolute ? $base_url : '') . $base_path;
	}

}
