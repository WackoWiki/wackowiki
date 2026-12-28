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

// redirect to show method if hide_revisions is true
if ($this->hide_revisions)
{
	$this->http->redirect($this->href());
}

$this->ensure_page(true);

header('Content-type: text/xml; charset=utf-8');

$tpl->tag		= $this->tag;
$tpl->date		= date('r');
$tpl->lang		= $this->page_lang;
$tpl->logo		= Ut::file_path(IMAGE_DIR, $this->db->site_logo);

if ($this->has_access('read'))
{
	// load revisions for this page except minor edits
	[$revisions, $pagination] = $this->load_revisions(Ut::integer($this->page['page_id'] ?? 0), true);

	if ($revisions)
	{
		$max				= 10;
		$c					= 0;
		$_GET['diffmode']	= 2; // 2 - source diff

		$tpl->enter('p_');

		foreach ($revisions as $page)
		{
			$c++;

			if (($c <= $max) && $c > 1)
			{
				$_GET['b']		= $_GET['a'] ?? -1;			// subsequent	(-1 recent -> or previous)
				$_GET['a']		= Ut::integer($page['revision_id'] ?? 0); 	// previous

				$etag			= str_replace('%2F', '/', rawurlencode(Ut::text($page['tag'] ?? '')));
				$modified		= Ut::text($page['modified'] ?? '');
				$date			= ($modified === '' ? Ut::text($this->page['modified'] ?? '') : $modified);

				$tpl->user		= Ut::integer($page['user_id'] ?? 0) ? Ut::text($page['user_name'] ?? '') : $this->_t('Guest');
				$tpl->note		= Ut::text($page['edit_note'] ?? '');
				$tpl->link		= $this->href('', '', ['revision_id' => Ut::integer($_GET['a'] ?? 0)]);
				$tpl->perma		= $this->href('', $etag);

				// get diff
				$diff			= (string) $this->include_buffered('page/diff.php', 'oops', '', HANDLER_DIR);

				// remove diff type navigation
				$diff			= preg_replace('/(<!--nomail-->.*?<!--\/nomail-->)/us', '', $diff) ?? '';

				$tpl->diff		= str_replace(']]>', ']]&gt;', $diff);
				$timestamp		= strtotime($date);
				$tpl->date		= date('r', $timestamp === false ? null : $timestamp);
			}
		}

		$tpl->leave();
	}
}
else
{
	$tpl->denied = true;
}
