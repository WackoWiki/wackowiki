<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 */

if (!isset($_GET['get']) || (!isset($_GET['global']) && !$this->page))
{
	$this->show_must_go_on();
}

$file_path		= '';
$directory		= '';
$file_name		= Ut::text($_GET['get'] ?? '');
$page_id		= isset($_GET['global']) ? 0 : Ut::integer($this->page['page_id'] ?? 0);
$thumbnail		= Ut::text($_GET['tbn'] ?? '');

if (!preg_match('/^([' . Wacko::PATTERN['ALPHANUM_P'] . '\.]+)$/u', $file_name))
{
	// invalid file name
	$this->http->sendfile(404);
	$this->http->terminate();
}

// 1. check existence
$file = $this->db->load_single(
	'SELECT file_id, user_id, file_name, file_ext ' .
	'FROM ' . $this->prefix . 'file ' .
	'WHERE page_id = ' . $page_id . ' ' .
		'AND file_name = ' . $this->db->q($file_name) . ' ' .
		'AND deleted <> 1 ' .
	'LIMIT 1') ?? [];

if (!$file)
{
	$this->http->sendfile(404);
	$this->http->terminate();
}

// 2. check access rights
$age	= 0;

if (   $this->is_admin()
	|| (isset($file['file_id']) && ($this->page['owner_id'] == $this->get_user_id()))
	|| ($this->has_access('read'))
	|| ($file['user_id'] == $this->get_user_id()) )
{
	// set Cache-Control: max-age (days)
	$age	= $this->has_access('read', $page_id, GUEST) === false ? 0 : 30;

	if ($thumbnail)
	{
		$dimensions = explode('x', $thumbnail);

		if (count($dimensions) !== 2)
		{
			$this->http->sendfile(404);
			$this->http->terminate();
		}

		$width = Ut::integer($dimensions[0]);
		$height = Ut::integer($dimensions[1]);
		$file_name = $this->thumb_name(
			Ut::text($file['file_name']),
			$width,
			$height,
			Ut::text($file['file_ext'])
		);
		$directory = $page_id ? THUMB_LOCAL_DIR : THUMB_DIR;
	}
	else
	{
		$file_name = Ut::text($file['file_name']);
		$directory			= $page_id ? UPLOAD_LOCAL_DIR : UPLOAD_GLOBAL_DIR;
	}

	$file_path = Ut::file_path(
		$directory,
		($page_id ? '@' . $page_id . '@' : '') .
		$file_name);
}
else
{
	// no access rights
	$this->http->sendfile(403);
	$this->http->terminate();
}

// 3. passthru
$this->http->sendfile($file_path, $file_name, $age, $directory);
$this->http->terminate();
