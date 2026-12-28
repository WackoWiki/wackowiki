<?php

if (!defined('IN_WACKO'))
{
	exit;
}

/**
 * The fragment runs in the scope of the engine of the wiki.
 *
 * @var Wacko                      $this
 * @var \Templatest\TemplatestUser $tpl
 */

$info = <<<EOD
Description:
	Creates a permalink to the current version of the page or simply to the page itself.

Usage:
	{{hashid}}

Options:
	[version=0|1]
		0 - link to the page
		1 - link to the current page version (default)
EOD;

// set defaults
$help		??= 0;
$version	??= 1;

if ($help)
{
	$tpl->help	= $this->help($info, 'hashid');
	return;
}

// import the Hashids class into the global namespace
use Hashids\Hashids;

if (    $this->db->show_permalink == 1
	|| ($this->db->show_permalink == 2 && $this->get_user()) )
{
	$hashids = new Hashids($this->db->hashid_seed);

	if (!$version)
	{
		$version_id = 0;
	}
	else if (isset($this->page['version_id']))
	{
		$version_id = Ut::integer($this->page['version_id']);
	}
	else
	{
		$old_version = $this->db->load_single(
			'SELECT version_id ' .
			'FROM ' . $this->prefix . 'revision ' .
			'WHERE page_id = ' . Ut::integer($this->page['page_id'] ?? 0) . ' ' .
			'ORDER BY version_id DESC ' .
			'LIMIT 1') ?? [];
		$version_id = Ut::integer($old_version['version_id'] ?? 0) + 1;
	}

	$page_id	= Ut::integer($this->page['page_id'] ?? 0);
	$version_id	= Ut::integer($version_id);
	$hash		= 0;

	sscanf(hash('sha1', $page_id . $this->db->hashid_seed . $version_id), '%7x', $hash);

	$id = $hashids->encode([$page_id, $version_id, (int) $hash]);

	// dbg('hashiding', $ids, '=>', $id);

	$tpl->a_title	= $this->_t($version ? 'PermaLinkTip' : 'PermaLink0Tip');
	$tpl->a_url		= $this->href('', $id, '', false, '', false);
}
