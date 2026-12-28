<?php
/**
 * The tables of the database and the queries of the installation live in the
 * files of the database: the installer hands them over to this file.
 *
 * @var string	$tbl_acl_drop
 * @var string	$tbl_auth_token_drop
 * @var string	$tbl_cache_drop
 * @var string	$tbl_category_drop
 * @var string	$tbl_category_assignment_drop
 * @var string	$tbl_config_drop
 * @var string	$tbl_external_link_drop
 * @var string	$tbl_file_drop
 * @var string	$tbl_file_link_drop
 * @var string	$tbl_log_drop
 * @var string	$tbl_machine_event_drop
 * @var string	$tbl_mail_queue_drop
 * @var string	$tbl_mail_worker_drop
 * @var string	$tbl_menu_drop
 * @var string	$tbl_page_drop
 * @var string	$tbl_page_fts_drop
 * @var string	$tbl_page_link_drop
 * @var string	$tbl_referrer_drop
 * @var string	$tbl_revision_drop
 * @var string	$tbl_user_drop
 * @var string	$tbl_user_setting_drop
 * @var string	$tbl_usergroup_drop
 * @var string	$tbl_usergroup_member_drop
 * @var string	$tbl_watch_drop
 * @var string	$tbl_word_drop
 * @var string	$tbl_acl
 * @var string	$tbl_auth_token
 * @var string	$tbl_cache
 * @var string	$tbl_category
 * @var string	$tbl_category_assignment
 * @var string	$tbl_config
 * @var string	$tbl_external_link
 * @var string	$tbl_file
 * @var string	$tbl_file_link
 * @var string	$tbl_log
 * @var string	$tbl_machine_event
 * @var string	$tbl_mail_queue
 * @var string	$tbl_mail_worker
 * @var string	$tbl_menu
 * @var string	$tbl_page
 * @var string	$tbl_page_link
 * @var string	$tbl_referrer
 * @var string	$tbl_revision
 * @var string	$tbl_user
 * @var string	$tbl_user_setting
 * @var string	$tbl_usergroup
 * @var string	$tbl_usergroup_member
 * @var string	$tbl_watch
 * @var string	$tbl_word
 * @var string	$insert_user_system
 * @var string	$insert_user_deleted
 * @var string	$insert_admin
 * @var string	$insert_admin_setting
 * @var string	$insert_admin_group
 * @var string	$insert_admin_group_member
 * @var string	$insert_moderator_group
 * @var string	$insert_reviewer_group
 * @var string	$delete_bb_r6_2_0
 * @var string	$update_config_r6_3_0
 * @var string	$update_page_r6_x_0
 * @var string	$alter_user_setting_r6_2_1
 * @var string	$alter_user_setting_r6_2_2
 * @var string	$alter_user_setting_r6_2_3
 * @var string	$alter_user_setting_r6_2_4
 * @var string	$alter_user_setting_r6_2_5
 * @var string	$alter_user_setting_r6_2_6
 * @var string	$alter_user_setting_r6_2_7
 * @var string	$alter_user_setting_r6_2_8
 * @var string	$alter_user_setting_r6_2_9
 * @var string	$alter_user_setting_r6_3_0
 * @var string	$alter_user_setting_r6_3_1
 * @var string	$alter_user_setting_r6_3_2
 * @var string	$alter_user_setting_r6_3_3
 * @var string	$alter_user_setting_r6_3_4
 * @var string	$alter_user_setting_r6_3_5
 * @var string	$alter_user_setting_r6_3_6
 * @var string	$alter_user_setting_r6_3_7
 * @var string	$alter_user_setting_r6_3_8
 * @var string	$alter_user_setting_r6_3_9
 * @var string	$create_index_page_parent_id_r6_3_10
 * @var string	$create_index_page_fts_r6_3_10
 * @var string	$create_machine_event_r6_3_5
 * @var string	$create_machine_sync_stream_r6_3_5
 * @var array<string, string>	$machine_event_triggers
 * @var array<string, string>	$machine_event_trigger_drops
 * @var string	$create_mail_queue_r6_3_3
 * @var string	$create_mail_worker_r6_3_3
 * @var array<string, mixed>	$config
 * @var list<array{string, string}>	$delete_table
 * @var list<array{string, string}>	$create_table
 * @var list<array{string, string, string}>	$insert_records
 * @var array<string, list<array{string, string, string}>>	$upgrade
 */

// Install Query Arrays

// adds install arrays for all e.g. mysqli, mysql_pdo, etc.

// delete_tables
//		$value[0] - table name
//		$value[1] - SQL query
$delete_table[]			= ['acl',					$tbl_acl_drop];
$delete_table[]			= ['auth_token',			$tbl_auth_token_drop];
$delete_table[]			= ['cache',					$tbl_cache_drop];
$delete_table[]			= ['category',				$tbl_category_drop];
$delete_table[]			= ['category_assignment',	$tbl_category_assignment_drop];
$delete_table[]			= ['config',				$tbl_config_drop];
$delete_table[]			= ['external_link',			$tbl_external_link_drop];
$delete_table[]			= ['file',					$tbl_file_drop];
$delete_table[]			= ['file_link',				$tbl_file_link_drop];
$delete_table[]			= ['log',					$tbl_log_drop];
$delete_table[]			= ['machine_event',			$tbl_machine_event_drop];
$delete_table[]			= ['mail_queue',			$tbl_mail_queue_drop];
$delete_table[]			= ['mail_worker',			$tbl_mail_worker_drop];
$delete_table[]			= ['menu',					$tbl_menu_drop];
$delete_table[]			= ['page',					$tbl_page_drop];
$delete_table[]			= ['page_fts',				$tbl_page_fts_drop];
$delete_table[]			= ['page_link',				$tbl_page_link_drop];
$delete_table[]			= ['referrer',				$tbl_referrer_drop];
$delete_table[]			= ['revision',				$tbl_revision_drop];
$delete_table[]			= ['user',					$tbl_user_drop];
$delete_table[]			= ['user_setting',			$tbl_user_setting_drop];
$delete_table[]			= ['usergroup',				$tbl_usergroup_drop];
$delete_table[]			= ['usergroup_member',		$tbl_usergroup_member_drop];
$delete_table[]			= ['watch',					$tbl_watch_drop];
$delete_table[]			= ['word',					$tbl_word_drop];

// INSTALL
// create tables
//		$value[0] - table name
//		$value[1] - SQL query
$create_table[]			= ['acl',					$tbl_acl];
$create_table[]			= ['auth_token',			$tbl_auth_token];
$create_table[]			= ['cache',					$tbl_cache];
$create_table[]			= ['category',				$tbl_category];
$create_table[]			= ['category_assignment',	$tbl_category_assignment];
$create_table[]			= ['config',				$tbl_config];
$create_table[]			= ['external_link',			$tbl_external_link];
$create_table[]			= ['file',					$tbl_file];
$create_table[]			= ['file_link',				$tbl_file_link];
$create_table[]			= ['log',					$tbl_log];
$create_table[]			= ['machine_event',			$tbl_machine_event];
$create_table[]			= ['mail_queue',			$tbl_mail_queue];
$create_table[]			= ['mail_worker',			$tbl_mail_worker];
$create_table[]			= ['menu',					$tbl_menu];
$create_table[]			= ['page',					$tbl_page];
$create_table[]			= ['page_link',				$tbl_page_link];
$create_table[]			= ['referrer',				$tbl_referrer];
$create_table[]			= ['revision',				$tbl_revision];
$create_table[]			= ['user',					$tbl_user];
$create_table[]			= ['user_setting',			$tbl_user_setting];
$create_table[]			= ['usergroup',				$tbl_usergroup];
$create_table[]			= ['usergroup_member',		$tbl_usergroup_member];
$create_table[]			= ['watch',					$tbl_watch];
$create_table[]			= ['word',					$tbl_word];

// insert_records
//		$value[0] - record type
//		$value[1] - SQL query
//		$value[2] - record
$insert_records[]		= [_t('InstallSystemAccount'),		$insert_user_system,			'system account'];
$insert_records[]		= [_t('InstallDeletedAccount'),		$insert_user_deleted,			'deleted account'];
$insert_records[]		= [_t('InstallAdmin'),				$insert_admin,					'admin user'];
$insert_records[]		= [_t('InstallAdminSetting'),		$insert_admin_setting,			'admin user settings'];
$insert_records[]		= [_t('InstallAdminGroup'),			$insert_admin_group,			'admin group'];
$insert_records[]		= [_t('InstallAdminGroupMember'),	$insert_admin_group_member,		'admin group member'];
$insert_records[]		= [_t('InstallModeratorGroup'),		$insert_moderator_group,		'moderator group'];
$insert_records[]		= [_t('InstallReviewerGroup'),		$insert_reviewer_group,			'reviewer group'];

// UPGRADE
// update tables
//		$value[0] - query type
//		$value[1] - table name
//		$value[2] - SQL query


// 6.1 ############

// acl


// bad behaviour
$upgrade['6.3.0'][]	= ['delete',	'bad_behaviour',	$delete_bb_r6_2_0];

// cache


// category


// config
$upgrade['6.3.0'][]	= ['update',	'config',			$update_config_r6_3_0];

// file


// log

// machine event ledger
$upgrade['6.3.5'][]		= ['create',	'machine_event',	$create_machine_event_r6_3_5];
$upgrade['6.3.5'][]		= ['update',	'config',			$create_machine_sync_stream_r6_3_5];

// MySQL has no CREATE OR REPLACE TRIGGER form. Drop a partially installed
// trigger before creating it again; SQLite and PostgreSQL are idempotent here.
if (!in_array($config['db_driver'] ?? '', ['sqlite', 'sqlite_pdo', 'pgsql'], true))
{
	foreach ($machine_event_trigger_drops as $machine_trigger_name => $machine_trigger_drop)
	{
		$upgrade['6.3.5'][]	= ['delete',	$machine_trigger_name,	$machine_trigger_drop];
	}
}

foreach ($machine_event_triggers as $machine_trigger_name => $machine_trigger_create)
{
	$upgrade['6.3.5'][]	= ['create',	$machine_trigger_name,	$machine_trigger_create];
}

// mail queue
$upgrade['6.3.3'][]		= ['create',	'mail_queue',		$create_mail_queue_r6_3_3];
$upgrade['6.3.3'][]		= ['create',	'mail_worker',		$create_mail_worker_r6_3_3];

// menu


// page
$upgrade['6.3.2'][]		= ['create',	'page',				$create_index_page_parent_id_r6_3_10];

if (($config['db_driver'] ?? '') === 'pgsql')
{
	$upgrade['6.3.2'][]	= ['create',	'page',				$create_index_page_fts_r6_3_10];
}


#$upgrade['6.2.0'][]	= ['update',	'page',				$update_page_r6_x_0];

// page link


// referrer


// revision

// user


// user setting
$upgrade['6.2.1'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_2_1];
$upgrade['6.2.1'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_2_2];
$upgrade['6.2.1'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_2_3];
$upgrade['6.2.1'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_2_4];
$upgrade['6.2.1'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_2_5];
$upgrade['6.2.1'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_2_6];
$upgrade['6.2.1'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_2_7];
$upgrade['6.2.1'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_2_8];
$upgrade['6.3.0'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_2_9];

$upgrade['6.3.2'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_3_0];
$upgrade['6.3.2'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_3_1];
$upgrade['6.3.2'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_3_2];
$upgrade['6.3.2'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_3_3];
$upgrade['6.3.2'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_3_4];
$upgrade['6.3.2'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_3_5];
$upgrade['6.3.2'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_3_6];
$upgrade['6.3.2'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_3_7];
$upgrade['6.3.2'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_3_8];
$upgrade['6.3.2'][]		= ['alter',		'user_setting',		$alter_user_setting_r6_3_9];


// usergroup

// usergroup member


// watch


