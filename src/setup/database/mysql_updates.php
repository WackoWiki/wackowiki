<?php
/**
 * The installer hands the configuration of the wiki over to the files that
 * it includes.
 *
 * @var array<string, mixed>	$config
 * @var string	$tbl_machine_event
 * @var string	$tbl_mail_queue
 * @var string	$tbl_mail_worker
 */

/*
	WackoWiki MySQL Table Updates Script

	These are all the updates that need to applied to earlier Wacko version to bring them up to 6.1 specs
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

// ACL


// AUTH TOKEN


// BAD BEHAVIOUR
$delete_bb_r6_2_0 = "DROP TABLE IF EXISTS {$pref}bad_behaviour";

// CACHE


// CATEGORY


// CATEGORY ASSIGNMENT

// CONFIG
$update_config_r6_3_0 = "DELETE FROM {$pref}config WHERE config_name IN ('jpeg_quality', 'session_prefix')";

// EXTERNAL LINK

// FILE


// FILE LINK

// LOG

// MENU


// PAGE


#$update_page_r6_x_0 = "UPDATE {$pref}page SET body_toc = ''";
#$update_page_r6_x_1 = "UPDATE {$pref}page SET body_r = ''";


// PAGE LINK


// REFERRER


// REVISION


// USER


// USER SETTING
$alter_user_setting_r6_2_1 = "ALTER TABLE {$pref}user_setting ADD editor_height INT(10) UNSIGNED NOT NULL DEFAULT '400' AFTER validate_ip";
$alter_user_setting_r6_2_2 = "ALTER TABLE {$pref}user_setting ADD autosave_draft TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER editor_height";
$alter_user_setting_r6_2_3 = "ALTER TABLE {$pref}user_setting ADD color_scheme TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER autosave_draft";
$alter_user_setting_r6_2_4 = "ALTER TABLE {$pref}user_setting ADD syntax_highlighting TINYINT(1) UNSIGNED NOT NULL DEFAULT '1' AFTER color_scheme";
$alter_user_setting_r6_2_5 = "ALTER TABLE {$pref}user_setting ADD live_preview TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER syntax_highlighting";
$alter_user_setting_r6_2_6 = "ALTER TABLE {$pref}user_setting ADD wikiedit_toolbar VARCHAR(2048) NOT NULL DEFAULT '' AFTER validate_ip";
$alter_user_setting_r6_2_7 = "ALTER TABLE {$pref}user_setting ADD zenmode TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER live_preview";
$alter_user_setting_r6_2_8 = "ALTER TABLE {$pref}user_setting ADD widescreen_mode TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER zenmode";

// [6.3.0] dark_mode -> color_scheme
$alter_user_setting_r6_2_9 = "ALTER TABLE {$pref}user_setting CHANGE dark_mode color_scheme TINYINT UNSIGNED NOT NULL DEFAULT '0'";

$alter_user_setting_r6_3_0 = "ALTER TABLE {$pref}user_setting ADD sticky_rails TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER comments_offset";
$alter_user_setting_r6_3_1 = "ALTER TABLE {$pref}user_setting ADD sticky_rail_mode TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER sticky_rails";
$alter_user_setting_r6_3_2 = "ALTER TABLE {$pref}user_setting ADD sticky_toc TINYINT(1) UNSIGNED NOT NULL DEFAULT '1' AFTER sticky_rail_mode";
$alter_user_setting_r6_3_3 = "ALTER TABLE {$pref}user_setting ADD sticky_tree TINYINT(1) UNSIGNED NOT NULL DEFAULT '1' AFTER sticky_toc";
$alter_user_setting_r6_3_4 = "ALTER TABLE {$pref}user_setting ADD sticky_toc_neighbours TINYINT(3) UNSIGNED NOT NULL DEFAULT '5' AFTER sticky_tree";
$alter_user_setting_r6_3_5 = "ALTER TABLE {$pref}user_setting ADD sticky_toc_comments TINYINT(1) UNSIGNED NOT NULL DEFAULT '1' AFTER sticky_toc_neighbours";
$alter_user_setting_r6_3_6 = "ALTER TABLE {$pref}user_setting ADD sticky_tree_parent TINYINT(1) UNSIGNED NOT NULL DEFAULT '1' AFTER sticky_toc_comments";
$alter_user_setting_r6_3_7 = "ALTER TABLE {$pref}user_setting ADD sticky_tree_siblings TINYINT(1) UNSIGNED NOT NULL DEFAULT '1' AFTER sticky_tree_parent";
$alter_user_setting_r6_3_8 = "ALTER TABLE {$pref}user_setting ADD sticky_tree_children TINYINT(1) UNSIGNED NOT NULL DEFAULT '1' AFTER sticky_tree_siblings";
$alter_user_setting_r6_3_9 = "ALTER TABLE {$pref}user_setting ADD sticky_tree_ancestors TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER sticky_tree_children";

// The tree of the pages: the parent of a page is the id of the page that
// holds its name. The index of the column serves the tree of the sticky
// rail, it looks for the children of a page.
$create_index_page_parent_id_r6_3_10 = "CREATE INDEX idx_parent_id ON {$pref}page (parent_id)";


// USERGROUP

// USERGROUP MEMBER


// WATCH

// The durable mail queue. The statement is derived from the production schema
// so the new installation and the upgrade cannot drift apart. The update file
// is also loaded on its own by the schema checks and by upgrade tooling.
require __DIR__ . '/mysql.php';

$create_machine_event_r6_3_5 = str_replace('CREATE TABLE', 'CREATE TABLE IF NOT EXISTS', $tbl_machine_event);
$create_machine_sync_stream_r6_3_5 =
	"INSERT INTO {$pref}config (config_name, config_value) " .
	"SELECT 'machine_sync_stream', REPLACE(UUID(), '-', '') " .
	"WHERE NOT EXISTS (SELECT 1 FROM {$pref}config WHERE config_name = 'machine_sync_stream')";

$create_mail_queue_r6_3_3 = str_replace('CREATE TABLE', 'CREATE TABLE IF NOT EXISTS', $tbl_mail_queue);
$create_mail_worker_r6_3_3 = str_replace('CREATE TABLE', 'CREATE TABLE IF NOT EXISTS', $tbl_mail_worker);

// WORD

