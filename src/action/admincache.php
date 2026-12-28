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
	Clears cache.

Usage:
	{{admincache}}
EOD;

// set defaults
$help			??= 0;

if ($help)
{
	$tpl->help	= $this->help($info, 'admincache');
	return;
}

if ($this->is_admin())
{
	$action = $_POST['_action'] ?? null;

	if ($action === 'purge_cache')
	{
		@set_time_limit(0);

		if (isset($_POST['pages_cache']) && ($n = Ut::purge_directory(CACHE_PAGE_DIR)))
		{
			$sql_truncate = ($this->db->is_sqlite
				? 'DELETE FROM '
				: 'TRUNCATE ');

			// Empty the cache table and reset its identity value.
			$this->db->sql_query($sql_truncate . $this->prefix . 'cache' .
				($this->db->db_driver === 'pgsql' ? ' RESTART IDENTITY' : ''));
			$tpl->set('post', 'page', 'n', $n);
		}

		if (isset($_POST['sql_cache']) && ($n = Ut::purge_directory(CACHE_SQL_DIR)))
		{
			$tpl->set('post', 'sql', 'n', $n);
		}

		if (isset($_POST['config_cache']) && ($n = Ut::purge_directory(CACHE_CONFIG_DIR)))
		{
			$tpl->set('post', 'config', 'n', $n);
		}

		if (isset($_POST['feed_cache']) && ($n = Ut::purge_directory(CACHE_FEED_DIR)))
		{
			$tpl->set('post', 'feed', 'n', $n);
		}

		if (isset($_POST['template_cache']) && ($n = Ut::purge_directory(CACHE_TEMPLATE_DIR)))
		{
			$tpl->set('post', 'template', 'n', $n);
		}

		if (isset($_POST['thumb_cache']) && ($n = Ut::purge_directory(THUMB_DIR)))
		{
			$tpl->set('post', 'thumbglobal', 'n', $n);
		}

		if (isset($_POST['thumb_cache']) && ($n = Ut::purge_directory(THUMB_LOCAL_DIR)))
		{
			$tpl->set('post', 'thumblocal', 'n', $n);
		}

		$this->set_message($this->_t('CacheCleared'), 'success');

		$this->show_must_go_on();
	}

	// STS $add = (@$_GET['add'] || @$_POST['add']);
	$tpl->form_href = $this->href();
}
