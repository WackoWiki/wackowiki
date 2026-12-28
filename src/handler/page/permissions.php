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

// allow only sane page - not comment or forum - in
$this->ensure_page();

if (!($this->is_owner() || $this->is_admin()))
{
	$this->set_message($this->_t('AclAccessDenied'), 'error');
	$this->show_must_go_on();
}

$action			= $_POST['_action'] ?? null;
// check if upload is allowed for user
$upload_allowed	= (    $this->db->upload == 1
					|| ($this->db->upload && $this->is_admin())
					|| $this->check_acl($this->get_user_name(), $this->db->upload));
$prefix			= $this->prefix;

if ($action === 'set_permissions')
{
	if ($user_id = $_POST['new_owner_id'])
	{
		if ($this->is_admin())
		{
			// admin can benefit to any possible user
			$new_owner = $this->db->load_single(
				'SELECT u.user_id, u.user_name, u.email, u.email_confirm, u.enabled, s.user_lang ' .
				'FROM ' . $prefix . 'user u ' .
					'LEFT JOIN ' . $prefix . 'user_setting s ON (u.user_id = s.user_id) ' .
				'WHERE u.user_id = ' . Ut::integer($user_id) . ' ' .
				'LIMIT 1');
		}
		else
		{
			$new_owner = $this->load_user('', Ut::integer($user_id)) ?? [];
		}

		if (!$new_owner)
		{
			$this->set_message(Ut::perc_replace($this->_t('AclNoNewOwner'), '<code>' . Ut::text($user_id) . '</code>'), 'error');
			$this->reload_me();
		}
		else
		{
			// assigned as system page, forward message to Admin
			if ($new_owner['user_name'] === 'System')
			{
				$new_owner['email']		= $this->db->admin_email;
				$new_owner['user_lang']	= $this->db->language;
			}

			// where we collect new pages for emailing to user
			$new_owner['owned_page'] = '';
		}
	}
	else
	{
		$new_owner = false;
	}

	$user_id = $this->get_user_id();

	$update_page_acls = function (array $page) use (&$new_owner, $prefix, $upload_allowed)
	{
		$page_id = $page['page_id'];

		// store lists
		$this->save_acl(Ut::integer($page_id), 'read',		Ut::text($_POST['read_acl']));
		$this->save_acl(Ut::integer($page_id), 'write',		Ut::text($_POST['write_acl']));
		$this->save_acl(Ut::integer($page_id), 'comment',	Ut::text($_POST['comment_acl']));
		$this->save_acl(Ut::integer($page_id), 'create',		Ut::text($_POST['create_acl']));

		if ($upload_allowed)
		{
			$this->save_acl(Ut::integer($page_id), 'upload', Ut::text($_POST['upload_acl']));
		}

		// log event
		$this->log(2, Ut::perc_replace($this->_t('LogAclUpdated', SYSTEM_LANG), Ut::text($page['tag']) . ' ' . Ut::text($page['title'])));

		// Change permissions for all comments on this page
		// TODO: need to rethink/redo
		//
		// The comments of the page follow the page: the rights of a comment
		// are a copy of the rights of the page at the time the comment was
		// written. Every comment of the page gets the new right to read,
		// also the comments that other users have written.
		$comments = $this->db->load_all(
			'SELECT page_id ' .
			'FROM ' . $prefix . 'page ' .
			'WHERE comment_on_id = ' . Ut::integer($page_id));

		foreach ($comments as $comment)
		{
			$this->save_acl(Ut::integer($comment['page_id']), 'read', Ut::text($_POST['read_acl']));

			// change owner?
			// TODO: set optional new owner but only if the comment belongs to selected old user
			# if ($new_owner = $_new_owner)
			# {
			# 	$new_owner_id = $this->get_user_id($new_owner);
			#	$this->set_page_owner($comment['page_id'], $new_owner_id);
			# }
		}

		// change owner?
		if ($new_owner
			&& ($new_owner_id = Ut::integer($new_owner['user_id'])) != ($old_owner_id = Ut::integer($page['owner_id'])))
		{
			// The core changes the owner of the page and counts the pages of
			// the old owner and of the new owner again.
			$this->set_page_owner(Ut::integer($page_id), Ut::integer($new_owner_id));

			$new_owner['owned_page'] = Ut::text($new_owner['owned_page']) . $this->href('', Ut::nullable_text($page['tag']), null, false, '', true, true) . "\n";

			// log event
			$this->log(2, Ut::perc_replace(
				$this->_t('LogOwnershipChanged', SYSTEM_LANG),
				Ut::text($page['tag']) . ' ' . Ut::text($page['title']),
				$new_owner['user_name']));
		}
	};

	if (!isset($_POST['massacls']))
	{
		$update_page_acls($this->page);
	}
	else
	{
		$pages = $this->db->load_all(
			'SELECT page_id, tag, title, owner_id ' .
			'FROM ' . $prefix . 'page ' .
			'WHERE (tag = ' . $this->db->q($this->tag) .
				' OR tag LIKE ' . $this->db->q($this->tag . '/%') .
			') ' .
			($this->is_admin()
				? ''
				: 'AND owner_id = ' . (int) $user_id));

		foreach ($pages as $page)
		{
			$update_page_acls($page);
		}
	}

	$message = $this->_t('AclUpdated');

	if ($new_owner && $new_owner['owned_page'])
	{
		if ($this->db->enable_email
			&& $this->db->enable_email_notification
			&& $new_owner['enabled']
			&& !$new_owner['email_confirm'])
		{
			$this->notify_new_owner($new_owner);
		}

		$message .= Ut::perc_replace($this->_t('AclGaveOwnership'), '<code>' . Ut::text($new_owner['user_name']) . '</code>');
	}

	// purge SQL queries cache
	$this->db->invalidate_sql_cache();

	$this->set_message($message, 'success');
	$this->show_must_go_on();
}

$page_id = Ut::integer($this->page['page_id'] ?? 0);

// load acls
$read_acl		= $this->load_acl($page_id, 'read',		true, false);
$write_acl		= $this->load_acl($page_id, 'write',	true, false);
$comment_acl	= $this->load_acl($page_id, 'comment',	true, false);
$create_acl		= $this->load_acl($page_id, 'create',	true, false);

if ($upload_allowed)
{
	$upload_acl	= $this->load_acl($page_id, 'upload',	true, false);
}

// show form
$tpl->title		= Ut::perc_replace(
					$this->_t('AclFor'),
					$this->compose_link_to_page($this->tag, '', ''));

$tpl->read		= Ut::html($read_acl['list']);
$tpl->write		= Ut::html($write_acl['list']);
$tpl->comment	= Ut::html($comment_acl['list']);
$tpl->create	= Ut::html($create_acl['list']);

// check if upload is available for user
if ($upload_allowed)
{
	$tpl->u_upload = $upload_acl['list'];
}

if ($users = $this->load_users())
{
	$tpl->owner = $this->get_page_owner();

	// TODO and if there're TONS of users? maybe simple text entry, not menu?
	foreach ($users as $user)
	{
		if ($user['user_id'] == $this->page['owner_id'])
		{
			continue;
		}

		$tpl->l_user = $user;
	}
}
