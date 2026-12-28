<?php

if (!defined('IN_WACKO'))
{
	exit;
}

// Default configuration values

// DO NOT EDIT HERE; instead make changes in config.php or config table.
// These default settings are used when config.php is not present.

// The webserver of a wiki always has these values. The wiki runs outside a
// web request too (the tools of the administrator), the values are optional
// there.
$server_port	= Ut::text($_SERVER['SERVER_PORT'] ?? '');
$server_name	= Ut::text($_SERVER['SERVER_NAME'] ?? '');
$script_name	= Ut::text($_SERVER['SCRIPT_NAME'] ?? '');

$wacko_config_defaults = [
	'db_driver'						=> '',	// mysqli, mysql_pdo, sqlite, sqlite_pdo, pgsql
	'db_host'						=> 'localhost',
	'db_port'						=> '',
	'db_name'						=> 'wacko',
	'db_user'						=> '',
	'db_password'					=> '',
	'db_sslmode'					=> '',
	'db_collation'					=> 'utf8mb4_unicode_520_ci',
	'db_charset'					=> 'utf8mb4',
	'db_engine'						=> 'InnoDB',
	'db_vendor'						=> 'mysql',

	'session_store'					=> 1,
	'sql_mode'						=> 0,

	'table_prefix'					=> 'wacko_',

	'root_page'						=> 'HomePage',
	'site_name'						=> 'MyWikiSite',
	'site_desc'						=> 'Cover what you do best. Link to the rest.',
	'base_url'						=> ($server_port == 443
											? 'https'
											: 'http'
										) . '://' .
										$server_name .
										($server_port !== '' && !in_array($server_port, [80, 443])
											? ':' . $server_port
											: ''
										) .
										(($path = str_replace('//', '/', trim(strtr(dirname($script_name), '\\', '/'), '/')))
											? '/' . $path
											: ''
										) . '/' ,
	'canonical'						=> 0,
	// The caller of this file knows whether the webserver has the rewrite
	// module, the file can also be read without that knowledge.
	'rewrite_mode'					=> (($found_rewrite_extension ?? false) ? 1 : 0),
	'tls'							=> 0,
	'tls_implicit'					=> 0,
	'cookie_prefix'					=> '',

	'reverse_proxy'					=> 0,
	'reverse_proxy_header'			=> '',
	'reverse_proxy_addresses'		=> '',	// 'a.b.c.d', ...'

	'phpmailer_method'				=> 'mail',

	'smtp_host'						=> 'localhost',
	'smtp_username'					=> '',
	'smtp_password'					=> '',
	'smtp_port'						=> 587,
	'smtp_connection_mode'			=> '',
	'smtp_auto_tls'					=> 0,
	'email_priority'				=> 3,

	'email_from'					=> 'WackoWiki',
	'email_subject_prefix'			=> '',	// uses site_name if not defined
	'enable_email'					=> 1,
	'enable_email_notification'		=> 1,
	'mail_queue_enabled'			=> 0,
	'mail_queue_max_age_days'		=> 7,
	'mail_queue_batch_size'			=> 50,
	'mail_queue_lease_seconds'		=> 120,
	'mail_queue_max_attempts'		=> 8,
	'mail_queue_retention_days'		=> 30,
	'mail_queue_digest_interval'	=> 0,
	'mail_queue_loop_interval'		=> 60,

	// the addresses of the wiki, the installer fills them in
	'admin_name'					=> '',	// the name of the administrator of the wiki
	'admin_email'					=> '',	// the address of the administrator of the wiki
	'noreply_email'					=> '',	// the address that the mail of the wiki comes from
	'abuse_email'					=> '',	// the address that the reports about abuse go to

	'notify_minor_edit'				=> 1,
	'notify_page'					=> 2,
	'notify_comment'				=> 1,
	'notify_new_user_account'		=> 1,
	'notify_upload'					=> 1,

	'allow_massemail'				=> 0,
	'allow_intercom'				=> 0,

	'email_confirmation'			=> 0,
	'allowed_email_domains'			=> '',
	'forbidden_email_domains'		=> '',
	'check_mx_record'				=> 0,
	'validate_email'				=> 1,
	'email_pattern'					=> '',

	'approve_new_user'				=> 0,
	'allow_email_reuse'				=> 0,

	'language'						=> 'en',
	'multilanguage'					=> 0,
	'allowed_languages'				=> 0,

	'theme'							=> 'default',
	'allow_themes'					=> 0,
	'allow_themes_per_page'			=> 0,
	'theme_color'					=> '',

	// The color scheme of the wiki: 0 = automatic, 1 = light, 2 = dark.
	// It is the scheme of the guests and the scheme that a new user gets.
	'color_scheme'					=> 0,

	'site_logo'						=> 'wacko_logo.png',
	'logo_display'					=> 0,
	'logo_height'					=> 50,
	'logo_width'					=> 108,
	'site_favicon'					=> '',

	'max_page_size'					=> 2048 * 1024,

	// The name of a page is the name of the address of the page.
	// A name that is longer than the limit that the wiki recommends warns
	// the visitor, a name that is longer than the hard limit is refused.
	// The reserve is the space of the address that the wiki keeps for the
	// name of the page: a name that needs more space makes an address that
	// the servers and the browsers cannot handle.
	'max_tag_length'				=> 400,
	'max_tag_length_hard'			=> 800,
	'max_url_reserve'				=> 400,
	'machine_sync_stream'			=> '',

	// The source of the external JavaScript libraries of the wiki (the
	// MathJax of the math formatter, the Mermaid of the mermaid formatter):
	// 'auto' serves the local copy of the wiki when it holds one and the
	// CDN copy otherwise, 'local' and 'cdn' force one of them. The release
	// builder bundles the local copies with --external-libs.
	'mathjax_source'				=> 'auto',
	'mermaid_source'				=> 'auto',

	'edit_summary'					=> 0,
	'minor_edit'					=> 0,
	'section_edit'					=> 1,
	'review'						=> 0,

	'enable_comments'				=> 1,
	'hide_revisions'				=> 0,
	'show_permalink'				=> 0,
	'diff_modes'					=> '0,1,2,3,4,5',
	'default_diff_mode'				=> 3,
	'notify_diff_mode'				=> 2,

	'hide_toc'						=> 0,
	'hide_index'					=> 0,
	'tree_level'					=> 1,

	// Master switch for left tree + right toc rails
	'sticky_rails'					=> 0,

	// 0 = auto, 1 = gutter, 2 = squeeze  (match user_setting TINYINT)
	'sticky_rail_mode'				=> 0,
	'sticky_rail_width'				=> 220,		// site only — not a user column

	'sticky_toc'					=> 1,
	'sticky_tree'					=> 1,

	// stickytree options
	'sticky_tree_parent'			=> 1,
	'sticky_tree_siblings'			=> 1,
	'sticky_tree_children'			=> 1,
	'sticky_tree_ancestors'			=> 0,
	'sticky_tree_depth'				=> 1,		// site only

	// sticky toc knobs (optional)
	'sticky_toc_neighbours'			=> 5,
	'sticky_toc_min'				=> 2,		// site only
	'sticky_toc_comments'			=> 1,

	'footer_comments'				=> 1,
	'footer_files'					=> 1,
	'footer_tags'					=> 1,

	'show_spaces'					=> 1,
	'numerate_links'				=> 0,

	'allow_x11colors'				=> 0,
	'typografica'					=> 0,
	'paragrafica'					=> 1,

	'disable_bracketslinks'			=> 0,
	'disable_wikilinks'				=> 1,
	'disable_formatters'			=> 0,
	'legacy_inline_code'			=> 0,

	'youarehere_text'				=> '',
	'hide_locked'					=> 1,
	'allow_rawhtml'					=> 1,
	'disable_safehtml'				=> 0,
	'urls_underscores'				=> 0,
	'link_target'					=> 0,
	'noreferrer'					=> 0,
	'nofollow'						=> 0,

	'license'						=> '',
	'enable_license'				=> 0,
	'allow_license_per_page'		=> 0,

	// default pages (replaced by lang value in installer.<lang>.php)
	'groups_page'					=> 'Groups',
	'users_page'					=> 'Users',
	'category_page'					=> 'Category',

	'help_page'						=> '',	// Help
	'terms_page'					=> '',	// Terms
	'privacy_page'					=> '',	// Privacy

	'sandbox'						=> '',
	'comments_page'					=> '',
	'changes_page'					=> '',
	'whatsnew_page'					=> 'WhatsNew',
	'index_page'					=> 'Index',
	'random_page'					=> 'Random',
	'removals_page'					=> '',
	'wanted_page'					=> '',
	'orphaned_page'					=> '',
	'search_page'					=> 'Search',
	'login_page'					=> 'Login',
	'tools_page'					=> 'Tools',
	'account_page'					=> 'Account',
	'registration_page'				=> 'Registration',
	'password_page'					=> 'Password',

	// special namespaces (clusters)
	'forum_cluster'					=> 'Forum',
	'forum_topics'					=> 10,
	'comments_count'				=> 10,
	'list_count'					=> 50,
	'menu_items'					=> 5,

	'news_cluster'					=> 'News',
	'news_levels'					=> '',
	'news_structure'				=> '',

	'default_write_acl'				=> '$',
	'default_read_acl'				=> '*',
	'default_comment_acl'			=> '$',
	'default_create_acl'			=> '$',
	'default_upload_acl'			=> 'Admins',

	'rename_global_acl'				=> 'Admins',
	'acl_lock'						=> 0,
	'categories_handler'			=> 1,
	'remove_onlyadmins'				=> 0,
	'owners_can_remove_comments'	=> 1,
	'user_can_delete_account'		=> 0,
	'store_deleted_pages'			=> 1,
	'default_rename_redirect'		=> 0,

	'publish_anonymously'			=> 0,

	'allow_registration'			=> 0,
	'autosubscribe'					=> 1,
	'disable_wikiname'				=> 1,
	'username_chars_min'			=> 3,
	'username_chars_max'			=> 20,

	'standard_handlers'				=> 'addcomment|attachments|categories|claim|clone|csrf|diff|edit|export\.md|export\.xml|filemeta|file|latex|moderate|new|permissions|purge|print|properties|referrers|referrers_sites|remove|rename|restore|review|revisions|revisions\.xml|show|source|upload|watch|watchers|wordprocessor',
	'reserved_namespaces'			=> 'admin|file|image|js|robots\.txt|theme|xml',

	'upload'						=> 'admins',
	'upload_images_only'			=> 1,
	'upload_max_size'				=> 512000,
	'upload_quota'					=> 0,
	'upload_quota_per_user'			=> 104857600,
	'upload_translit'				=> 1,
	'upload_translit_lower'			=> 0,
	'upload_allowed_exts'			=> '',
	'upload_banned_exts'			=> 'asa, asax, ascx, ashx, asmx, asp, aspx, axd, bat, cdx, cer, cgi, cmd, com, config, cpl, csproj, cs, dll, exe, htm, html, htr, htw, ida, idc, idq, jhtml, js, jsb, jsp, licx, mht, mhtml, msi, phar, php, pht, phtm, phtml, pif, pl, printer, py, rem, resources, resx, scr, shtm, shtml, soap, ssi, stm, vb, vbproj, vbs, vdisco, vxd, webinfo, xap, xht, xhtm, xhtml',

	'check_mimetype'				=> 1,
	'mime_type_exclusions'			=> [
											// HTML may contain cookie-stealing JavaScript and web bugs
											'text/html',
											// similarly with JavaScript itself
											'application/javascript', 'text/javascript', 'text/x-javascript', 'application/x-shellscript',
											// PHP scripts may execute arbitrary code on the server
											'application/x-php', 'text/x-php',
											// other types that may be interpreted by some servers
											'text/x-python', 'text/x-perl', 'text/x-bash', 'text/x-sh', 'text/x-csh',
											// client-side hazards on Internet Explorer
											'text/scriptlet', 'application/x-msdownload',
											// Windows metafile, client-side vulnerability on some systems
											'application/x-msmetafile',
										],

	'svg_sanitizer'					=> 1,

	'create_thumbnail'				=> 0,
	'max_thumb_width'				=> 150,
	'max_image_area'				=> 0,		// -1, 0, 1.25e7 (off, auto, custom [e.g. 3500x3500: 12.5 million pixels])
	'max_image_width'				=> 0,		// 320, 640, 800, 1024, 1280, 2560
	'min_thumbnail_distance'		=> 50,
	'image_quality'					=> 2,		// 0 'off', 1 'max', 2 'high', 3 'medium', 4 'low'

	'enable_feeds'					=> 1,
	'xml_changes_link'				=> 1,

	'noindex'						=> 0,
	'opensearch'					=> 0,

	'xml_sitemap'					=> 0,
	'xml_sitemap_gz'				=> 0,
	'xml_sitemap_time'				=> 1,
	'xml_sitemap_update'			=> 0,

	'cache'							=> 0,
	'cache_ttl'						=> 600,

	'cache_sql'						=> 0,
	'cache_sql_ttl'					=> 600,

	'spam_filter'					=> 1,
	'comments_offset'				=> 0,		// 0 - first page, 1 - last page
	'sorting_comments'				=> 0,

	'registration_delay'			=> 10,
	'comment_delay'					=> 30,
	'intercom_delay'				=> 30,
	'moders_can_edit'				=> 3,

	'pwd_unlike_login'				=> 1,
	'pwd_char_classes'				=> 0,
	'pwd_min_chars'					=> 10,
	'pwd_admin_min_chars'			=> 15,

	'system_message'				=> '',
	'system_message_type'			=> '',
	'system_message_audience'		=> 1,
	'enable_system_message'			=> 1,

	'wikiedit_toolbar'				=> [
											'h2','h3','h4','separator',
											'bold','strike','code','separator',
											'ul','ol','separator',
											'outdent','indent','separator',
											'quote','source','action','textred','highlight','separator',
											'hr','createlink','createtable',
											'upload-media',
											'separator',
											'md2wacko',
											'separator',
											'syntax','livepreview','zenmode','fullscreen',
											'separator',
											'shrink','enlarge',
											'separator',
											'undo','redo',
											'separator', 'search', 'about'
										],

	'enable_captcha'				=> 1,
	'captcha_new_comment'			=> 1,
	'captcha_new_page'				=> 1,
	'captcha_edit_page'				=> 1,
	'captcha_registration'			=> 1,

	'max_login_attempts'			=> 3,
	'ip_login_limit_max'			=> 50,	// not in use
	'anonymize_ip'					=> 0,

	'ap_failed_login_count'			=> 0,
	'ap_max_login_attempts'			=> 4,

	'session_length'				=> 30,	// cookie_expire_days
	'session_notice'				=> 0,	// session termination notice
	'login_notice'					=> 0,	// welcome back notice
	'allow_persistent_cookie'		=> 1,

	'enable_security_headers'		=> 1,
	'csp'							=> 1,
	'permissions_policy'			=> 1,
	'referrer_policy'				=> 7,

	'form_token_time'				=> 7200,

	'system_seed'					=> '',	// installer autogenerates random one
	'hashid_seed'					=> '',	// installer autogenerates random one
	'recovery_password'				=> '',
	'trusted_domains'				=> '',	// not in use

	'date_format'					=> 'dd.MM.y',
	'time_format'					=> 'HH:mm',
	'time_format_seconds'			=> 'HH:mm:ss',
	'name_date_macro'				=> '%s (%s)',
	'timezone'						=> 'UTC',
	'american_date'					=> 1,

	'debug'							=> 0,
	'debug_admin_only'				=> 0,
	'debug_sql_threshold'			=> 0,

	'log_default_show'				=> 1,
	'log_level'						=> 0,
	'log_purge_time'				=> 0,

	'enable_referrers'				=> 0,
	'attachments_handler'			=> 2,
	'export_handler'				=> 2,
	'source_handler'				=> 1,

	'referrers_purge_time'			=> 1,
	'pages_purge_time'				=> 0,
	'keep_deleted_time'				=> 0,
	'enable_counters'				=> 1,

	// the state of the maintenance of the wiki, the wiki keeps it in the
	// table of the configuration
	'maint_last_refs'				=> 1,
	'maint_last_oldpages'			=> 1,
	'maint_last_delpages'			=> 1,
	'maint_last_log'					=> 1,
	'maint_last_cache'				=> 1,
	'maint_last_session'				=> 1,
	'maint_last_xml_sitemap'			=> 1,
	'maint_last_update'				=> '',	// the moment of the last update of the wiki

	// enable extensions
	'ext_bad_behaviour'				=> 0,
];
