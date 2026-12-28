<?php
/**
 * The installer hands the configuration of the wiki over to the files that
 * it includes.
 *
 * @var array<string, mixed>	$config
 */

/*
 WackoWiki MySQL Table Creation Script

 see https://wackowiki.org/doc/Dev/Database
 TODO: add COMMENT 'field description'
 */

$mysql_table_prefix = $config['table_prefix'] ?? null;
if (!is_string($mysql_table_prefix))
{
	throw new UnexpectedValueException('The MySQL table prefix must be a string.');
}
$pref = $mysql_table_prefix;

$mysql_db_charset = $config['db_charset'] ?? null;
if (!is_string($mysql_db_charset))
{
	throw new UnexpectedValueException('The MySQL database charset must be a string.');
}
$charset = 'DEFAULT CHARSET=' . $mysql_db_charset;

$mysql_db_collation = $config['db_collation'] ?? null;
if (!is_string($mysql_db_collation))
{
	throw new UnexpectedValueException('The MySQL database collation must be a string.');
}
$collation = 'COLLATE ' . $mysql_db_collation;

$mysql_db_engine = $config['db_engine'] ?? null;
if (!is_string($mysql_db_engine))
{
	throw new UnexpectedValueException('The MySQL database engine must be a string.');
}
$engine = 'ENGINE=' . $mysql_db_engine;

$tbl_acl =
	"CREATE TABLE {$pref}acl (
		acl_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		page_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		privilege VARCHAR(10) NOT NULL DEFAULT '',
		list TEXT NOT NULL,
		PRIMARY KEY (acl_id),
		UNIQUE KEY idx_page_id (page_id, privilege)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_auth_token =
	"CREATE TABLE {$pref}auth_token (
		auth_token_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		selector CHAR(12) NOT NULL DEFAULT '',
		token CHAR(64) NOT NULL DEFAULT '',
		user_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		token_expires DATETIME NULL DEFAULT NULL,
		PRIMARY KEY (auth_token_id),
		UNIQUE KEY idx_selector (selector),
		KEY idx_user_id (user_id)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_cache =
	"CREATE TABLE {$pref}cache (
		cache_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		hash CHAR(40) NOT NULL DEFAULT '',
		method VARCHAR(20) NOT NULL DEFAULT '',
		query VARCHAR(255) NOT NULL DEFAULT '',
		cache_lang VARCHAR(5) NOT NULL DEFAULT '',
		cache_time DATETIME NULL DEFAULT NULL,
		PRIMARY KEY (cache_id),
		INDEX idx_hash (hash),
		KEY idx_cache_time (cache_time)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_category =
	"CREATE TABLE {$pref}category (
		category_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		parent_id INT(10) UNSIGNED NOT NULL DEFAULT 0,
		category_lang VARCHAR(5) NOT NULL DEFAULT '',
		category VARCHAR(255) NOT NULL DEFAULT '',
		category_description TEXT NOT NULL,
		PRIMARY KEY (category_id),
		UNIQUE KEY idx_category (category_lang, category)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_category_assignment =
	"CREATE TABLE {$pref}category_assignment (
		assignment_id INTEGER(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		category_id INT(10) unsigned NOT NULL DEFAULT 0,
		object_type_id INT(10) unsigned NOT NULL DEFAULT 0,
		object_id INT(10) unsigned NOT NULL DEFAULT 0,
		PRIMARY KEY (assignment_id),
		KEY idx_category_id (category_id),
		KEY idx_object_id (object_id),
		KEY idx_object_type_id (object_type_id),
		UNIQUE KEY idx_assignment (category_id, object_type_id, object_id)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_config =
	"CREATE TABLE {$pref}config (
		config_id INTEGER(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		config_name VARCHAR(100) NOT NULL DEFAULT '',
		config_value TEXT,
		PRIMARY KEY (config_id),
		UNIQUE KEY idx_config_name (config_name)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_external_link =
	"CREATE TABLE {$pref}external_link (
		link_id INT(10) UNSIGNED NOT NULL  AUTO_INCREMENT,
		page_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		link TEXT NOT NULL,
		PRIMARY KEY (link_id),
		KEY idx_page_id (page_id)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_file =
	"CREATE TABLE {$pref}file (
		file_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		page_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		user_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		file_name VARCHAR(255) NOT NULL DEFAULT '',
		file_lang VARCHAR(5) NOT NULL DEFAULT '',
		file_description VARCHAR(255) NOT NULL DEFAULT '',
		caption TEXT DEFAULT NULL,
		author VARCHAR(255) NOT NULL DEFAULT '',
		source VARCHAR(255) NOT NULL DEFAULT '',
		source_url VARCHAR(255) NOT NULL DEFAULT '',
		license_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		created DATETIME NULL DEFAULT NULL,
		modified DATETIME NULL DEFAULT NULL,
		file_size INT(10) UNSIGNED NOT NULL DEFAULT '0',
		picture_w INT(10) UNSIGNED NOT NULL DEFAULT '0',
		picture_h INT(10) UNSIGNED NOT NULL DEFAULT '0',
		file_ext VARCHAR(10) NOT NULL DEFAULT '',
		mime_type VARCHAR(255) NOT NULL DEFAULT '',
		file_hash CHAR(40) NOT NULL DEFAULT '',
		deleted TINYINT(1) UNSIGNED NULL DEFAULT '0',
		PRIMARY KEY (file_id),
		UNIQUE idx_page_id (page_id, file_name),
		KEY idx_page_id_2 (page_id, created),
		KEY idx_user_id (user_id),
		KEY idx_file_name (file_name),
		KEY idx_file_hash (file_hash),
		KEY idx_deleted (deleted)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_file_link =
	"CREATE TABLE {$pref}file_link (
		file_link_id INT(10) UNSIGNED NOT NULL  AUTO_INCREMENT,
		page_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		file_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		PRIMARY KEY (file_link_id),
		KEY idx_page_id (page_id),
		KEY idx_file_id (file_id)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_log =
	"CREATE TABLE {$pref}log (
		log_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		log_time DATETIME NULL DEFAULT NULL,
		level TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		user_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		ip VARCHAR(45) NOT NULL DEFAULT '',
		message TEXT NOT NULL,
		PRIMARY KEY (log_id),
		KEY idx_level (level),
		KEY idx_user_id (user_id),
		KEY idx_ip (ip),
		KEY idx_time (log_time)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_machine_event =
	"CREATE TABLE {$pref}machine_event (
		event_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		page_id INT(10) UNSIGNED NOT NULL DEFAULT 0,
		kind VARCHAR(8) NOT NULL,
		tag VARCHAR(255) BINARY NOT NULL DEFAULT '',
		version_id INT(10) UNSIGNED NOT NULL DEFAULT 0,
		comment_on_id INT(10) UNSIGNED NOT NULL DEFAULT 0,
		created DATETIME NULL DEFAULT NULL,
		PRIMARY KEY (event_id),
		KEY idx_page (page_id),
		KEY idx_created (created)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_mail_queue =
	"CREATE TABLE {$pref}mail_queue (
		queue_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		message_uuid CHAR(36) NOT NULL,
		dedupe_hash CHAR(64) NULL,
		kind VARCHAR(40) NOT NULL,
		priority INTEGER NOT NULL DEFAULT 50,
		status SMALLINT(6) NOT NULL DEFAULT 0,
		digest_key VARCHAR(255) NULL,
		recipient_email VARCHAR(254) NOT NULL,
		recipient_name VARCHAR(255) NOT NULL DEFAULT '',
		recipient_user_id INT(10) UNSIGNED NOT NULL DEFAULT 0,
		sender_email VARCHAR(254) NULL,
		sender_name VARCHAR(255) NULL,
		subject TEXT NOT NULL,
		body MEDIUMTEXT NOT NULL,
		headers_json TEXT NOT NULL,
		context_json TEXT NOT NULL,
		locale VARCHAR(5) NULL,
		page_id INT(10) UNSIGNED NOT NULL DEFAULT 0,
		object_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
		revision_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
		created DATETIME NULL DEFAULT NULL,
		available_at DATETIME NULL DEFAULT NULL,
		expires_at DATETIME NULL DEFAULT NULL,
		sent_at DATETIME NULL DEFAULT NULL,
		lease_token CHAR(64) NULL,
		lease_owner VARCHAR(100) NULL,
		lease_expires DATETIME NULL DEFAULT NULL,
		attempts SMALLINT(6) NOT NULL DEFAULT 0,
		last_error TEXT NULL,
		last_error_class VARCHAR(100) NULL,
		last_attempt_at DATETIME NULL DEFAULT NULL,
		PRIMARY KEY (queue_id),
		UNIQUE KEY idx_message_uuid (message_uuid),
		UNIQUE KEY idx_dedupe_hash (dedupe_hash),
		KEY idx_due (status, available_at, priority, created),
		KEY idx_lease (status, lease_expires),
		KEY idx_recipient_user (recipient_user_id),
		KEY idx_page (page_id)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_mail_worker =
	"CREATE TABLE {$pref}mail_worker (
		worker_id VARCHAR(128) NOT NULL,
		host VARCHAR(255) NOT NULL DEFAULT '',
		pid INT(10) UNSIGNED NOT NULL DEFAULT 0,
		started DATETIME NULL DEFAULT NULL,
		heartbeat DATETIME NULL DEFAULT NULL,
		stopped DATETIME NULL DEFAULT NULL,
		last_result TEXT NOT NULL,
		PRIMARY KEY (worker_id),
		KEY idx_heartbeat (heartbeat)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_menu =
	"CREATE TABLE {$pref}menu (
		menu_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		user_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		page_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		menu_lang VARCHAR(5) NOT NULL DEFAULT '',
		menu_title VARCHAR(255) NOT NULL DEFAULT '',
		menu_position SMALLINT(2) UNSIGNED NOT NULL DEFAULT '0',
		PRIMARY KEY (menu_id),
		KEY idx_user_id (user_id),
		KEY idx_page_id (page_id),
		KEY idx_lang (menu_lang),
		UNIQUE KEY idx_menu (user_id, page_id, menu_lang)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_page =
	"CREATE TABLE {$pref}page (
		page_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		version_id INT(10) UNSIGNED NOT NULL DEFAULT '1',
		owner_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		user_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		tag VARCHAR(255) BINARY NOT NULL DEFAULT '',
		title VARCHAR(255) NOT NULL DEFAULT '',
		menu_tag VARCHAR(255) NOT NULL DEFAULT '',
		depth INT(10) UNSIGNED NOT NULL DEFAULT '0',
		parent_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		created DATETIME NULL DEFAULT NULL,
		modified DATETIME NULL DEFAULT NULL,
		body MEDIUMTEXT NOT NULL,
		body_r MEDIUMTEXT NOT NULL,
		body_toc TEXT NOT NULL,
		formatting VARCHAR(20) NOT NULL DEFAULT 'wacko',
		edit_note VARCHAR(255) NOT NULL DEFAULT '',
		minor_edit TINYINT(1) UNSIGNED DEFAULT '0',
		page_size INT(10) UNSIGNED NOT NULL DEFAULT '0',
		license_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		reviewed TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		reviewed_time DATETIME NULL DEFAULT NULL,
		reviewer_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		ip VARCHAR(45) NOT NULL DEFAULT '',
		latest TINYINT(1) UNSIGNED DEFAULT '1',
		handler VARCHAR(30) NOT NULL DEFAULT 'page',
		comment_on_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		comments INT(4) UNSIGNED NOT NULL DEFAULT '0',
		files INT(4) UNSIGNED NOT NULL DEFAULT '0',
		revisions INT(10) UNSIGNED NOT NULL DEFAULT '0',
		hits INT(10) UNSIGNED NOT NULL DEFAULT '0',
		theme VARCHAR(20) DEFAULT NULL,
		page_lang VARCHAR(5) NOT NULL DEFAULT '',
		commented DATETIME NULL DEFAULT NULL,
		description VARCHAR(255) NOT NULL DEFAULT '',
		keywords VARCHAR(255) BINARY NOT NULL DEFAULT '',
		footer_comments TINYINT(1) UNSIGNED NULL DEFAULT NULL,
		footer_files TINYINT(1) UNSIGNED NULL DEFAULT NULL,
		hide_toc TINYINT(1) UNSIGNED NULL DEFAULT NULL,
		hide_index TINYINT(1) UNSIGNED NULL DEFAULT NULL,
		tree_level TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		show_menu_tag TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		allow_rawhtml TINYINT(1) UNSIGNED NULL DEFAULT NULL,
		disable_safehtml TINYINT(1) UNSIGNED NULL DEFAULT NULL,
		typografica TINYINT(1) UNSIGNED NULL DEFAULT NULL,
		noindex TINYINT(1) UNSIGNED NULL DEFAULT '0',
		deleted TINYINT(1) UNSIGNED NULL DEFAULT '0',
		PRIMARY KEY (page_id),
		KEY idx_user_id (user_id),
		KEY idx_owner_id (owner_id),
		FULLTEXT KEY idx_body (body),
		UNIQUE KEY idx_tag (tag),
		KEY idx_depth(depth),
		KEY idx_parent_id (parent_id),
		KEY idx_created (created),
		KEY idx_modified (modified),
		KEY idx_minor_edit (minor_edit),
		KEY idx_deleted (deleted),
		KEY idx_reviewed (reviewed),
		KEY idx_comment_on_id (comment_on_id),
		KEY idx_commented (commented),
		KEY idx_title (title)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_page_link =
	"CREATE TABLE {$pref}page_link (
		link_id INT(10) UNSIGNED NOT NULL  AUTO_INCREMENT,
		from_page_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		to_page_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		to_tag VARCHAR(255) BINARY NOT NULL DEFAULT '',
		PRIMARY KEY (link_id),
		KEY idx_from_tag (from_page_id, to_tag),
		KEY idx_from_page_id (from_page_id),
		KEY idx_to (to_tag)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_referrer =
	"CREATE TABLE {$pref}referrer (
		referrer_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		page_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		referrer VARCHAR(2083) NOT NULL DEFAULT '',
		referrer_time DATETIME DEFAULT NULL,
		ip VARCHAR(45) NOT NULL DEFAULT '',
		user_agent TEXT DEFAULT NULL,
		PRIMARY KEY (referrer_id),
		KEY idx_page_id (page_id),
		KEY idx_referrer_time (referrer_time)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_revision =
	"CREATE TABLE {$pref}revision (
		revision_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		page_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		version_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		owner_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		user_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		tag VARCHAR(255) BINARY NOT NULL DEFAULT '',
		title VARCHAR(255) NOT NULL DEFAULT '',
		menu_tag VARCHAR(255) NOT NULL DEFAULT '',
		created DATETIME NULL DEFAULT NULL,
		modified DATETIME NULL DEFAULT NULL,
		body MEDIUMTEXT NOT NULL,
		body_r MEDIUMTEXT NOT NULL,
		formatting VARCHAR(20) NOT NULL DEFAULT '',
		edit_note VARCHAR(255) NOT NULL DEFAULT '',
		minor_edit TINYINT(1) UNSIGNED DEFAULT '0',
		page_size INT(10) UNSIGNED NOT NULL DEFAULT '0',
		reviewed TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		reviewed_time DATETIME NULL DEFAULT NULL,
		reviewer_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		latest TINYINT(1) UNSIGNED DEFAULT '0',
		ip VARCHAR(45) NOT NULL DEFAULT '',
		handler VARCHAR(30) NOT NULL DEFAULT 'page',
		comment_on_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		page_lang VARCHAR(5) NOT NULL DEFAULT '',
		description VARCHAR(255) NOT NULL DEFAULT '',
		keywords VARCHAR(255) BINARY NOT NULL DEFAULT '',
		deleted TINYINT(1) UNSIGNED NULL DEFAULT '0',
		PRIMARY KEY (revision_id),
		KEY idx_page_id (page_id),
		KEY idx_version_id (version_id),
		KEY idx_owner_id (owner_id),
		KEY idx_user_id (user_id),
		KEY idx_tag (tag),
		KEY idx_modified (modified),
		KEY idx_minor_edit (minor_edit),
		KEY idx_deleted (deleted),
		KEY idx_reviewed (reviewed),
		KEY idx_comment_on_id (comment_on_id)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_user =
	"CREATE TABLE {$pref}user (
		user_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		user_name VARCHAR(80) NOT NULL DEFAULT '',
		real_name VARCHAR(80) NOT NULL DEFAULT '',
		password VARCHAR(255) NOT NULL DEFAULT '',
		email VARCHAR(254) NOT NULL DEFAULT '',
		account_status TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		account_type TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		enabled TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		signup_time DATETIME NULL DEFAULT NULL,
		change_password VARCHAR(64) NOT NULL DEFAULT '',
		user_ip VARCHAR(45) NOT NULL DEFAULT '',
		email_confirm VARCHAR(64) NOT NULL DEFAULT '',
		last_visit DATETIME NULL DEFAULT NULL,
		last_mark DATETIME NULL DEFAULT NULL,
		login_count INT(10) UNSIGNED NOT NULL DEFAULT '0',
		password_request_count SMALLINT(6) UNSIGNED NOT NULL DEFAULT '0',
		failed_login_count SMALLINT(6) UNSIGNED NOT NULL DEFAULT '0',
		total_pages INT(10) UNSIGNED NOT NULL DEFAULT '0',
		total_revisions INT(10) UNSIGNED NOT NULL DEFAULT '0',
		total_comments INT(10) UNSIGNED NOT NULL DEFAULT '0',
		total_uploads INT(10) UNSIGNED NOT NULL DEFAULT '0',
		PRIMARY KEY (user_id),
		UNIQUE KEY idx_user_name (user_name),
		KEY idx_account_type (account_type),
		KEY idx_enabled (enabled),
		KEY idx_signup_time (signup_time)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_user_setting =
	"CREATE TABLE {$pref}user_setting (
		setting_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		user_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		theme VARCHAR(20) DEFAULT NULL,
		user_lang VARCHAR(5) NOT NULL DEFAULT '',
		list_count INT(10) UNSIGNED NOT NULL DEFAULT '50',
		menu_items INT(2) UNSIGNED NOT NULL DEFAULT '5',
		dont_redirect TINYINT(1) UNSIGNED DEFAULT NULL,
		send_watchmail TINYINT(1) UNSIGNED DEFAULT NULL,
		show_files TINYINT(1) UNSIGNED DEFAULT NULL,
		show_comments TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		doubleclick_edit TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		show_spaces TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		autocomplete TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		numerate_links TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		diff_mode TINYINT(1) UNSIGNED NOT NULL DEFAULT '3',
		notify_minor_edit TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		notify_page TINYINT(1) UNSIGNED NOT NULL DEFAULT '2',
		notify_comment TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		allow_intercom TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		allow_massemail TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		hide_lastsession TINYINT(1) UNSIGNED DEFAULT NULL,
		validate_ip TINYINT(1) UNSIGNED DEFAULT NULL,
		wikiedit_toolbar VARCHAR(2048) NOT NULL DEFAULT '',
		editor_height INT(10) UNSIGNED NOT NULL DEFAULT '400',
		autosave_draft TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		color_scheme TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		syntax_highlighting TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		live_preview TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		zenmode TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		widescreen_mode TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		noid_pubs TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		session_length TINYINT(3) UNSIGNED DEFAULT NULL,
		timezone VARCHAR(100) NOT NULL DEFAULT 'UTC',
		date_preference VARCHAR(10) DEFAULT 'default',
		sorting_comments TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		comments_offset TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		sticky_rails TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		sticky_rail_mode TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		sticky_toc TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		sticky_tree TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		sticky_toc_neighbours TINYINT(3) UNSIGNED NOT NULL DEFAULT '5',
		sticky_toc_comments TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		sticky_tree_parent TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		sticky_tree_siblings TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		sticky_tree_children TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
		sticky_tree_ancestors TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		PRIMARY KEY (setting_id),
		UNIQUE KEY idx_user_id (user_id),
		KEY idx_send_watchmail (send_watchmail)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_usergroup =
	"CREATE TABLE {$pref}usergroup (
		group_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		group_name VARCHAR(100) NOT NULL DEFAULT '',
		description VARCHAR(255) NOT NULL DEFAULT '',
		moderator_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		created DATETIME NULL DEFAULT NULL,
		is_system TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		open TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		active TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		PRIMARY KEY (group_id),
		UNIQUE KEY idx_name (group_name)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_usergroup_member =
	"CREATE TABLE {$pref}usergroup_member (
		group_member_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		group_id INTEGER(10) UNSIGNED NOT NULL DEFAULT '0',
		user_id INTEGER(10) UNSIGNED NOT NULL DEFAULT '0',
		PRIMARY KEY (group_member_id),
		UNIQUE KEY idx_group_id (group_id, user_id)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_watch =
	"CREATE TABLE {$pref}watch (
		watch_id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
		user_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		page_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		comment_id INT(10) UNSIGNED NOT NULL DEFAULT '0',
		pending TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
		watch_time DATETIME NULL DEFAULT NULL,
		PRIMARY KEY (watch_id),
		KEY idx_user_id (user_id),
		KEY idx_page_id (page_id)
	) {$engine} COMMENT='' {$charset} {$collation}";

$tbl_word =
	"CREATE TABLE {$pref}word (
		word_id MEDIUMINT(8) UNSIGNED NOT NULL AUTO_INCREMENT,
		word VARCHAR(255) NOT NULL DEFAULT '',
		replacement VARCHAR(255) NOT NULL DEFAULT '',
		PRIMARY KEY (word_id)
	) {$engine} COMMENT='' {$charset} {$collation}";

// The machine stream captures row mutations in the same database statement.
$mysql_db_driver = $config['db_driver'] ?? 'mysqli';
if (!is_string($mysql_db_driver))
{
	throw new UnexpectedValueException('The MySQL database driver must be a string.');
}
$config['db_driver'] = $mysql_db_driver;

$machine_event = require __DIR__ . '/machine_events.php';
if (!is_array($machine_event))
{
	throw new UnexpectedValueException('The machine event definitions must be an array.');
}

$machine_event_statement_validator = static function (mixed $statements): array
{
	if (!is_array($statements))
	{
		throw new UnexpectedValueException('Machine event statements must be an array.');
	}

	$validated_statements = [];
	foreach ($statements as $name => $statement)
	{
		if (!is_string($name) || !is_string($statement))
		{
			throw new UnexpectedValueException('Machine event names and statements must be strings.');
		}

		$validated_statements[$name] = $statement;
	}

	return $validated_statements;
};

$machine_event_triggers = $machine_event_statement_validator($machine_event['triggers'] ?? null);
$machine_event_trigger_drops = $machine_event_statement_validator($machine_event['drops'] ?? null);
$create_trigger = $machine_event_statement_validator($machine_event['create_trigger'] ?? null);
unset($machine_event_statement_validator);

/*
 Wacko Wiki MySQL Table Deletion Script
*/

$tbl_acl_drop					= "DROP TABLE IF EXISTS {$pref}acl";
$tbl_auth_token_drop			= "DROP TABLE IF EXISTS {$pref}auth_token";
$tbl_menu_drop					= "DROP TABLE IF EXISTS {$pref}menu";
$tbl_cache_drop					= "DROP TABLE IF EXISTS {$pref}cache";
$tbl_config_drop				= "DROP TABLE IF EXISTS {$pref}config";
$tbl_category_drop				= "DROP TABLE IF EXISTS {$pref}category";
$tbl_category_assignment_drop	= "DROP TABLE IF EXISTS {$pref}category_assignment";
$tbl_external_link_drop			= "DROP TABLE IF EXISTS {$pref}external_link";
$tbl_file_drop					= "DROP TABLE IF EXISTS {$pref}file";
$tbl_file_link_drop				= "DROP TABLE IF EXISTS {$pref}file_link";
$tbl_log_drop					= "DROP TABLE IF EXISTS {$pref}log";
$tbl_machine_event_drop		= "DROP TABLE IF EXISTS {$pref}machine_event";
$tbl_mail_queue_drop			= "DROP TABLE IF EXISTS {$pref}mail_queue";
$tbl_mail_worker_drop			= "DROP TABLE IF EXISTS {$pref}mail_worker";
$tbl_page_drop					= "DROP TABLE IF EXISTS {$pref}page";
$tbl_page_fts_drop				= "DROP TABLE IF EXISTS {$pref}page_fts"; // dummy SQLite only
$tbl_page_link_drop				= "DROP TABLE IF EXISTS {$pref}page_link";
$tbl_referrer_drop				= "DROP TABLE IF EXISTS {$pref}referrer";
$tbl_revision_drop				= "DROP TABLE IF EXISTS {$pref}revision";
$tbl_user_drop					= "DROP TABLE IF EXISTS {$pref}user";
$tbl_user_setting_drop			= "DROP TABLE IF EXISTS {$pref}user_setting";
$tbl_usergroup_drop				= "DROP TABLE IF EXISTS {$pref}usergroup";
$tbl_usergroup_member_drop		= "DROP TABLE IF EXISTS {$pref}usergroup_member";
$tbl_watch_drop					= "DROP TABLE IF EXISTS {$pref}watch";
$tbl_word_drop					= "DROP TABLE IF EXISTS {$pref}word";
