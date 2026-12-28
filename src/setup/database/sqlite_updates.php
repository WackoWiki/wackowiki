<?php
/**
 * The installer hands the configuration of the wiki over to the files that
 * it includes.
 *
 * @var array<string, mixed>	$config
 * @var string	$tbl_machine_event
 * @var array<string, string>	$machine_event_triggers
 * @var string	$tbl_mail_queue
 * @var string	$tbl_mail_worker
 */

/*
	WackoWiki SQLite Table Updates Script

	These are all the updates that need to applied to earlier Wacko version to bring them up to 6.1 specs
*/

$sqlite_table_prefix = $config['table_prefix'] ?? null;
if (!is_string($sqlite_table_prefix))
{
	throw new UnexpectedValueException('The SQLite table prefix must be a string.');
}
$pref = $sqlite_table_prefix;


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
$alter_user_setting_r6_2_1 = "ALTER TABLE {$pref}user_setting ADD COLUMN editor_height INTEGER NOT NULL DEFAULT 400";
$alter_user_setting_r6_2_2 = "ALTER TABLE {$pref}user_setting ADD COLUMN autosave_draft TINYINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_2_3 = "ALTER TABLE {$pref}user_setting ADD COLUMN color_scheme TINYINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_2_4 = "ALTER TABLE {$pref}user_setting ADD COLUMN syntax_highlighting TINYINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_2_5 = "ALTER TABLE {$pref}user_setting ADD COLUMN live_preview TINYINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_2_6 = "ALTER TABLE {$pref}user_setting ADD COLUMN wikiedit_toolbar VARCHAR(2048) NOT NULL DEFAULT ''";
$alter_user_setting_r6_2_7 = "ALTER TABLE {$pref}user_setting ADD COLUMN zenmode TINYINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_2_8 = "ALTER TABLE {$pref}user_setting ADD COLUMN widescreen_mode TINYINT NOT NULL DEFAULT 0";

// [6.3.0] dark_mode -> color_scheme
$alter_user_setting_r6_2_9 = "ALTER TABLE {$pref}user_setting RENAME COLUMN dark_mode TO color_scheme";

$alter_user_setting_r6_3_0 = "ALTER TABLE {$pref}user_setting ADD COLUMN sticky_rails TINYINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_3_1 = "ALTER TABLE {$pref}user_setting ADD COLUMN sticky_rail_mode TINYINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_3_2 = "ALTER TABLE {$pref}user_setting ADD COLUMN sticky_toc TINYINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_3 = "ALTER TABLE {$pref}user_setting ADD COLUMN sticky_tree TINYINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_4 = "ALTER TABLE {$pref}user_setting ADD COLUMN sticky_toc_neighbours TINYINT NOT NULL DEFAULT 5";
$alter_user_setting_r6_3_5 = "ALTER TABLE {$pref}user_setting ADD COLUMN sticky_toc_comments TINYINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_6 = "ALTER TABLE {$pref}user_setting ADD COLUMN sticky_tree_parent TINYINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_7 = "ALTER TABLE {$pref}user_setting ADD COLUMN sticky_tree_siblings TINYINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_8 = "ALTER TABLE {$pref}user_setting ADD COLUMN sticky_tree_children TINYINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_9 = "ALTER TABLE {$pref}user_setting ADD COLUMN sticky_tree_ancestors TINYINT NOT NULL DEFAULT 0";

// The tree of the pages: the parent of a page is the id of the page that
// holds its name. The index of the column serves the tree of the sticky
// rail, it looks for the children of a page.
$create_index_page_parent_id_r6_3_10 = "CREATE INDEX IF NOT EXISTS \"{$pref}page_idx_parent_id\" ON \"{$pref}page\" (\"parent_id\")";

// USERGROUP

// USERGROUP MEMBER


// WATCH

// The durable mail queue. The statement is derived from the production schema
// so the new installation and the upgrade cannot drift apart. The update file
// is also loaded on its own by the schema checks and by upgrade tooling.
require __DIR__ . '/sqlite.php';

$create_machine_event_r6_3_5 = str_replace(
	['CREATE TABLE', 'CREATE INDEX'],
	['CREATE TABLE IF NOT EXISTS', 'CREATE INDEX IF NOT EXISTS'],
	$tbl_machine_event
);
$create_machine_sync_stream_r6_3_5 =
	"INSERT INTO {$pref}config (config_name, config_value) " .
	"SELECT 'machine_sync_stream', lower(hex(randomblob(16))) " .
	"WHERE NOT EXISTS (SELECT 1 FROM {$pref}config WHERE config_name = 'machine_sync_stream')";
$machine_event_triggers = array_map(
	static fn (string $statement): string => str_replace('CREATE TRIGGER', 'CREATE TRIGGER IF NOT EXISTS', $statement),
	$machine_event_triggers
);

$create_mail_queue_r6_3_3 = str_replace(
	['CREATE TABLE', 'CREATE UNIQUE INDEX', 'CREATE INDEX'],
	['CREATE TABLE IF NOT EXISTS', 'CREATE UNIQUE INDEX IF NOT EXISTS', 'CREATE INDEX IF NOT EXISTS'],
	$tbl_mail_queue
);
$create_mail_worker_r6_3_3 = str_replace(
	['CREATE TABLE', 'CREATE INDEX'],
	['CREATE TABLE IF NOT EXISTS', 'CREATE INDEX IF NOT EXISTS'],
	$tbl_mail_worker
);

// WORD

