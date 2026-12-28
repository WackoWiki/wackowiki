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
	WackoWiki PostgreSQL Table Updates Script

	Every statement is idempotent: an upgrade can be resumed after an
	interrupted request without applying the same schema change twice.
*/

$pref = Ut::text($config['table_prefix'] ?? '');

// ACL


// AUTH TOKEN


// BAD BEHAVIOUR
$delete_bb_r6_2_0 = "DROP TABLE IF EXISTS \"{$pref}bad_behaviour\"";

// CACHE


// CATEGORY


// CATEGORY ASSIGNMENT

// CONFIG
$update_config_r6_3_0 = "DELETE FROM \"{$pref}config\" WHERE config_name IN ('jpeg_quality', 'session_prefix')";

// EXTERNAL LINK

// FILE


// FILE LINK

// LOG

// MENU


// PAGE
$create_index_page_fts_r6_3_10 = <<<STR
	CREATE INDEX IF NOT EXISTS "{$pref}page_idx_fts" ON "{$pref}page" USING GIN (
		to_tsvector('simple', coalesce(title, '') || ' ' || coalesce(body, ''))
	)
	STR;

// The tree of the pages: the parent of a page is the id of the page that
// holds its name. The index of the column serves the tree of the sticky
// rail, it looks for the children of a page.
$create_index_page_parent_id_r6_3_10 = "CREATE INDEX IF NOT EXISTS \"{$pref}page_idx_parent_id\" ON \"{$pref}page\" (\"parent_id\")";

// PAGE LINK


// REFERRER


// REVISION


// USER


// USER SETTING
$alter_user_setting_r6_2_1 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS editor_height BIGINT NOT NULL DEFAULT 400";
$alter_user_setting_r6_2_2 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS autosave_draft SMALLINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_2_3 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS color_scheme SMALLINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_2_4 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS syntax_highlighting SMALLINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_2_5 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS live_preview SMALLINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_2_6 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS wikiedit_toolbar VARCHAR(2048) NOT NULL DEFAULT ''";
$alter_user_setting_r6_2_7 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS zenmode SMALLINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_2_8 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS widescreen_mode SMALLINT NOT NULL DEFAULT 0";

// [6.3.0] dark_mode -> color_scheme. PostgreSQL has no IF EXISTS form for
// the source column of a rename, so inspect the catalogue first.
$alter_user_setting_r6_2_9 = str_replace('{{prefix}}', $pref, <<<'STR'
	DO $wacko$
	BEGIN
		IF EXISTS (
			SELECT 1 FROM information_schema.columns
			WHERE table_schema = current_schema()
				AND table_name = '{{prefix}}user_setting'
				AND column_name = 'dark_mode'
		)
		AND NOT EXISTS (
			SELECT 1 FROM information_schema.columns
			WHERE table_schema = current_schema()
				AND table_name = '{{prefix}}user_setting'
				AND column_name = 'color_scheme'
		)
		THEN
			ALTER TABLE "{{prefix}}user_setting" RENAME COLUMN dark_mode TO color_scheme;
		END IF;
	END;
	$wacko$
	STR);

$alter_user_setting_r6_3_0 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS sticky_rails SMALLINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_3_1 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS sticky_rail_mode SMALLINT NOT NULL DEFAULT 0";
$alter_user_setting_r6_3_2 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS sticky_toc SMALLINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_3 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS sticky_tree SMALLINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_4 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS sticky_toc_neighbours SMALLINT NOT NULL DEFAULT 5";
$alter_user_setting_r6_3_5 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS sticky_toc_comments SMALLINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_6 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS sticky_tree_parent SMALLINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_7 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS sticky_tree_siblings SMALLINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_8 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS sticky_tree_children SMALLINT NOT NULL DEFAULT 1";
$alter_user_setting_r6_3_9 = "ALTER TABLE \"{$pref}user_setting\" ADD COLUMN IF NOT EXISTS sticky_tree_ancestors SMALLINT NOT NULL DEFAULT 0";

// USERGROUP

// USERGROUP MEMBER


// WATCH

// The durable mail queue. The statement is derived from the production schema
// so the new installation and the upgrade cannot drift apart. The update file
// is also loaded on its own by the schema checks and by upgrade tooling.
require __DIR__ . '/pgsql.php';

$create_machine_event_r6_3_5 = str_replace(
	['CREATE TABLE', 'CREATE INDEX'],
	['CREATE TABLE IF NOT EXISTS', 'CREATE INDEX IF NOT EXISTS'],
	$tbl_machine_event
);
$create_machine_sync_stream_r6_3_5 =
	"INSERT INTO \"{$pref}config\" (config_name, config_value) " .
	"SELECT 'machine_sync_stream', md5(random()::text || clock_timestamp()::text) " .
	"WHERE NOT EXISTS (SELECT 1 FROM \"{$pref}config\" WHERE config_name = 'machine_sync_stream')";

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
