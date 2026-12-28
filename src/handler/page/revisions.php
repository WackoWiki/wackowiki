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

// show minor edits
if ($this->db->minor_edit)
{
	$minor_edit = (bool) ($_GET['minor_edit'] ?? true);
}
else
{
	$minor_edit = true;
}

// show deleted pages
$show_deleted = $this->is_admin();

// get page_id for deleted but stored page
if ($this->page['deleted'])
{
	$tpl->message = $this->show_message($this->_t('PageDeletedInfo'), 'note', false);
}

$tpl->head = Ut::perc_replace($this->_t('RevisionsFor'), $this->compose_link_to_page($this->tag, '', ''));

if ($this->has_access('read'))
{
	// purge link (shows only for page owner if allowed or Admin)
	if (($this->is_owner() && !$this->db->remove_onlyadmins) || $this->is_admin())
	{
		$tpl->remove = true;
	}

	// load revisions for this page
	[$revisions, $pagination] = $this->load_revisions(Ut::integer($this->page['page_id'] ?? 0), $minor_edit, $show_deleted);

	if ($revisions)
	{
		$this->context[++$this->current_context] = '';

		$user			= $this->get_user();
		$default_mode	= $user['diff_mode'] ?? $this->db->default_diff_mode;
		$diff_modes		= $this->_t_set('DiffMode');
		$diff_mode_list	= explode(',', Ut::text($this->db->diff_modes));

		foreach($diff_mode_list as $mode)
		{
			$tpl->r_d_mode		= $mode;
			$tpl->r_d_diffmode	= Ut::text($diff_modes[$mode] ?? '');
			$tpl->r_d_checked	= $mode == $default_mode ? ' checked' : '';
		}

		if ($this->db->minor_edit)
		{
			// STS: ?!..
			// filter minor edits
			$tpl->r_m_minor		= $minor_edit;
			$tpl->r_m_href		= $this->href('revisions', '', ['minor_edit' => ($minor_edit ? 0 : 1)]);
			$tpl->r_m_text		= $minor_edit ? $this->_t('MinorEditHide') : $this->_t('MinorEditShow');
		}

		$tpl->r_pagination_text = $pagination['text'];

		// get size diff to parent version
		$rev_delta	= $this->revision_deltas($revisions);

		$tpl->enter('r_l_');

		foreach ($revisions as $num => $page)
		{
			$revision_id	= Ut::integer($page['revision_id'] ?? 0);
			$page_size		= Ut::integer($page['page_size'] ?? 0);
			$version_id		= Ut::integer($page['version_id'] ?? 0);
			$user_name		= Ut::nullable_text($page['user_name'] ?? null);
			$edit_note		= Ut::text($page['edit_note'] ?? '');
			$minor_edit		= Ut::flag($page['minor_edit'] ?? false);
			$reviewed		= Ut::flag($page['reviewed'] ?? false);
			$deleted		= Ut::flag($page['deleted'] ?? false);

			$tpl->value			= (!$num && !$pagination['offset'] ? '-1' : $revision_id);
			$tpl->checkedA		= $num == 1 ? 'checked' : '';
			$tpl->checkedB		= $num == 0 ? 'checked' : '';

			// page_size change
			$tpl->delta			= $this->delta_formatted($rev_delta[$revision_id] ?? 0);
			$tpl->size			= $this->factor_multiples($page_size, 'binary', true, true);
			$tpl->version		= $version_id;
			$tpl->href			= $this->href('', '', ['revision_id' => $revision_id]);
			$tpl->modified		= Ut::text($page['modified'] ?? '');

			$tpl->user			= $this->user_link($user_name, true, false);

			if ($edit_note !== '')
			{
				$tpl->n_note	= $edit_note;
			}

			$tpl->m_minor		= ($minor_edit ? 'm' : null);

			// review
			if ($this->db->review)
			{
				if ($reviewed)
				{
					$tpl->r_x_user = $this->user_link(Ut::nullable_text($page['reviewer'] ?? null), true, false);
				}
				else if ($this->is_reviewer())
				{
					if (!$num && !$pagination['offset'])
					{
						$tpl->r_review = true;
					}
				}
			}

			if ($deleted)
			{
				$tpl->del	= true;
				$tpl->edel	= true;
			}
		}

		$tpl->leave(); // r_l_
	}

	$this->current_context--;
}
else
{
	$this->http->status(403);

	$tpl->message = $this->show_message($this->_t('ReadAccessDenied'), 'error', false);
}
