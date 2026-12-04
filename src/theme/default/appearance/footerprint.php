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

$tpl->year = date('Y');
$this->db->terms_page && $tpl->terms_url = $this->href('', $this->db->terms_page);
