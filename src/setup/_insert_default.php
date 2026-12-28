<?php
/**
 * The installer hands the configuration of the wiki and the version of the
 * installation over to the files that it includes.
 *
 * @var array<string, mixed>	$config
 * @var int|string				$version
 */

// Generic Default Inserts
$pref					= Ut::text($config['table_prefix']);

$password_hashed		= Ut::text($config['admin_name']) . Ut::text(($_POST['password'] ?? ''));
$password_hashed		= password_hash(
								base64_encode(
										hash('sha256', $password_hashed, true)
										),
								PASSWORD_DEFAULT
								);

// sub-select query for user_id
$q_user_id	= "SELECT user_id FROM {$pref}user WHERE user_name = '" . _q(Ut::nullable_text($config['admin_name'])) . "' LIMIT 1";

// user 'system' holds all default pages
$insert_user_system =
	"INSERT INTO {$pref}user (
		user_name,
		password,
		email,
		account_type,
		signup_time
	)
	VALUES (
		'System',
		'',
		'',
		1,
		" . utc_dt() . "
	)";

// user 'deleted' holds all pages and attachments from deleted users
$insert_user_deleted =
	"INSERT INTO {$pref}user (
		user_name,
		password,
		email,
		account_type,
		signup_time
	)
	VALUES (
		'Deleted',
		'',
		'',
		1,
		" . utc_dt() . "
	)";

// user 'admin'
$insert_admin =
	"INSERT INTO {$pref}user (
		user_name,
		password,
		email,
		signup_time
	)
	VALUES (
		'" . _q(Ut::nullable_text($config['admin_name'])) . "',
		'" . _q($password_hashed) . "',
		'" . _q(Ut::nullable_text($config['admin_email'])) . "',
		" . utc_dt() . "
	)";

$insert_admin_setting =
	"INSERT INTO {$pref}user_setting (
		user_id,
		theme,
		user_lang
	)
	VALUES (
		(" . $q_user_id . "),
		'" . _q(Ut::nullable_text($config['theme'])) . "',
		'" . _q(Ut::nullable_text($config['language'])) . "'
	)";

// default groups
$insert_admin_group =
	"INSERT INTO {$pref}usergroup (
		group_name,
		description,
		moderator_id,
		created,
		is_system,
		active
	)
	VALUES (
		'Admins',
		'',
		(" . $q_user_id . "),
		" . utc_dt() . ",
		1,
		1
	)";

$insert_admin_group_member =
	"INSERT INTO {$pref}usergroup_member (
		group_id,
		user_id
	)
	VALUES (
		(SELECT group_id FROM {$pref}usergroup WHERE group_name = 'Admins' LIMIT 1),
		(" . $q_user_id . ")
	)";

$insert_moderator_group =
	"INSERT INTO {$pref}usergroup (
		group_name,
		description,
		moderator_id,
		created,
		is_system,
		active
	)
	VALUES (
		'Moderator',
		'',
		(" . $q_user_id . "),
		" . utc_dt() . ",
		1,
		1
	)";

$insert_reviewer_group =
	"INSERT INTO {$pref}usergroup (
		group_name,
		description,
		moderator_id,
		created,
		is_system,
		active
	)
	VALUES (
		'Reviewer',
		'',
		(" . $q_user_id . "),
		" . utc_dt() . ",
		1,
		1
	)";

// ──────────────────────────────────────────────
// Logo image — ONLY for new installation (version 0)
// ──────────────────────────────────────────────
if ($version == '0')
{
	$file_path	= Ut::file_path(UPLOAD_GLOBAL_DIR, Ut::text($config['site_logo']));
	$image_size	= Ut::get_image_dimensions($file_path);
	$file_size	= @filesize($file_path);
	$file_hash	= @sha1_file($file_path);

	if (!is_array($image_size) || $file_size === false || !is_string($file_hash))
	{
		output_error(Ut::perc_replace(
			_t('ErrorLogoFile') !== ''
			? _t('ErrorLogoFile')
			: 'Could not read the logo file %1. Check that the file exists and is readable by the web server. Database installation will continue without image dimensions.',
			'<code>' . Ut::html((string) $file_path) . '</code>'
			));
		install_flush();
	}

	$image_size	= is_array($image_size) ? $image_size : ['width' => 0, 'height' => 0];
	$file_size	= (int) $file_size;
	$file_hash	= is_string($file_hash) ? $file_hash : '';


	$insert_logo_image =
		"INSERT INTO {$pref}file (
			page_id,
			user_id,
			file_name,
			file_lang,
			file_description,
			created,
			modified,
			file_size,
			picture_w,
			picture_h,
			file_ext,
			mime_type,
			file_hash
		)
		VALUES (
			0,
			(" . $q_user_id . "),
			'" . _q(Ut::nullable_text($config['site_logo'])) . "',
			'" . _q(Ut::nullable_text($config['language'])) . "',
			'WackoWiki',
			" . utc_dt() . ",
			" . utc_dt() . ",
			'" . (int) $file_size . "',
			'" . (int) $image_size['width'] . "',
			'" . (int) $image_size['height'] . "',
			'png',
			'image/png',
			'" . _q($file_hash) . "'
		)";
}
