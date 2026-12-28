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

// set default comments page (0 - first | 1 - last)
$comments_offset	= $this->get_user_setting('comments_offset') ?? $this->db->comments_offset;;

if ($comments_offset && !isset($_GET['p']))
{
	$_GET['p'] = 'last';
}

// pagination
$pagination = $this->pagination(Ut::integer($this->page['comments']), $this->db->comments_count, 'p', ['show_comments' => 1, '#' => 'header-comments']);

// comments form output begins
if ($this->has_access('read'))
{
	// 'show comments' status are stored in session
	$show_comments		= &$this->sess->show_comments[Ut::text($this->page['page_id'])];
	$show_comments		??= (bool) $this->get_user_setting('show_comments');

	if (isset($_GET['show_comments']))
	{
		$show_comments = (bool)$_GET['show_comments'];
	}

	// sorting comments ASC / DESC
	$sort_comment	= $this->get_user_setting('sorting_comments') ?? $this->db->sorting_comments;

	$tpl->enter('cp_s_');

	// display comments
	if ($this->page && $this->sess->show_comments[Ut::text($this->page['page_id'])] || $this->forum)
	{
		$user			= $this->get_user();
		$noid_protect	= $this->get_user_setting('noid_protect');

		// Load comment metadata first. Bodies are fetched one at a time below so
		// that a page of comments does not retain every raw and rendered body.
		$comments		= $this->load_comments(Ut::integer($this->page['page_id']), $pagination['offset'], $this->db->comments_count, Ut::integer($sort_comment), true);

		// clear new comments for watched page
		if ($user && $comments && isset($this->watch['comment_id']) && $this->watch['comment_id'] && !$noid_protect)
		{
			$this->db->sql_query(
				'UPDATE ' . $this->prefix . 'watch SET ' .
					'comment_id = 0 ' .
				'WHERE page_id = ' . Ut::integer($this->page['page_id']) . ' ' .
					'AND user_id = ' . Ut::integer($user['user_id']));
		}

		// clear anonymous publication uncorrelator
		if ($noid_protect === true)
		{
			$this->set_user_setting('noid_protect', false);
		}

		$tpl->pagination_text = $pagination['text'];

		$tpl->href		= $this->href('', '', ['show_comments' => 0]);
		$tpl->title		= $this->_t('HideComments');
		$tpl->text		= $this->_t('Comments');

		// display comments themselves
		if ($comments)
		{
			$tpl->enter('ol_l_');

			foreach ($comments as $comment)
			{
				$this->cache_page($comment, true);

				// Fetch and render one comment body at a time. The metadata-only
				// comment list remains small even when rendered bodies are large.
				$body = $this->load_comment_body(Ut::integer($comment['page_id']));

				if ($body === null
					|| !empty($body['deleted'])
					|| !empty($body['parent_deleted']))
				{
					continue;
				}

				// recompile if necessary
				if (!$body['body_r']
					|| ($this->db->paragrafica && ($body['body_toc'] ?? '') === ''))
				{
					$body['body_r'] = $this->compile_body(Ut::text($body['body']), Ut::integer($comment['page_id']), true, true);
				}

				$restore_page_id = $this->set_formatter_context(Ut::integer($comment['page_id']));

				try {
					$formatted_comment = $this->format(Ut::text($body['body_r']), 'post_wacko', ['strip_marker' => true]);
				}
				finally {
					$this->reset_formatter_context($restore_page_id);
				}

				// Do not populate the repeated template item until the body is
				// known to exist. A comment removed after the metadata query
				// must not leave stale fields in the next rendered item.
				$tpl->href	= $this->href('', Ut::nullable_text($comment['tag']));
				$tpl->tag	= $comment['tag'];
				$tpl->title	= $comment['title'];

				// show remove comment button
				if ($this->is_admin()
					|| (!$this->db->remove_onlyadmins
						&& ($this->is_owner(Ut::integer($comment['page_id']))
						|| ($this->db->owners_can_remove_comments && $this->is_owner(Ut::integer($this->page['page_id'])))
				)))
				{
					$tpl->b_remove_href = $this->href('remove', Ut::nullable_text($comment['tag']));
				}

				// show edit comment button
				if ($this->is_admin() || $this->is_owner(Ut::integer($comment['page_id'])))
				{
					$tpl->b_edit_href = $this->href('edit', Ut::nullable_text($comment['tag']));
				}
				else if ((	$this->db->source_handler == 2 && $this->get_user())
					||		$this->db->source_handler == 1)
				{
					$tpl->b_source_href = $this->href('source', Ut::nullable_text($comment['tag']));
				}

				// for access validation in editsection action
				if ($this->db->section_edit)
				{
					$this->comment_id = Ut::integer($comment['page_id']);
				}

				$tpl->comment	= $formatted_comment;

				unset($body['body'], $body['body_r'], $body['body_toc'], $body['deleted'], $body['parent_deleted'], $body, $formatted_comment);

				// The formatter creates temporary parser graphs. Collect them
				// after each comment so one large comment cannot leave cycles
				// resident while the remaining comments are rendered.
				gc_collect_cycles();

				$tpl->owner		= $this->user_link(Ut::nullable_text($comment['owner_name']));
				$tpl->created	= $comment['created'];

				($comment['modified'] != $comment['created']
					? $tpl->m_modified = $comment['modified']
					: '');
			}

			$tpl->leave(); // ol_l_
		}

		// display comment form
		if ($this->has_access('comment'))
		{
			// invoke autocomplete for Heartbeat
			if ((isset($_GET['_autocomplete'])) && $_GET['_autocomplete'])
			{
				include __DIR__ . '/_autocomplete.php';
				return;
			}

			$tpl->enter('f_');

			$this->add_html('header', '<link rel="stylesheet" href="' . $this->db->theme_url . 'css/wikiedit.css">');

			$upload_nonce	= '';
			$preview_nonce	= '';

			if ($can_upload = $this->can_upload())
			{
				$upload_nonce	= $this->sess->create_nonce('upload', max(30, $this->db->form_token_time));
			}

			if ($user)
			{
				$preview_nonce	= $this->sess->create_nonce('add_comment_preview', max(30, $this->db->form_token_time));
			}

			$title			= $this->forum && empty($title)
								? $this->_t('CommentTitleRe') . ' ' . Ut::text($this->page['title'])
								: ($title ?? '');
			$parent_id		= Ut::integer(($_GET['parent_id'] ?? 0));

			$tpl->parent	= $parent_id;

			// preview
			if (!empty($preview))
			{
				$preview = $this->format(Ut::text($preview), 'pre_wacko');
				$preview = $this->format($preview, 'wacko');
				$preview = $this->format($preview, 'post_wacko', ['strip_marker' => true]);

				$tpl->p_title		= $title ?? '';
				$tpl->p_preview		= $preview;
			}

			$tpl->userlang	= $this->user_lang;
			$tpl->title		= $this->sess->freecap_old_title
								?? ($title
									?? '');

			// there is no native operator that combines isset + !empty
			$toolbar = (!empty($user['wikiedit_toolbar'] ?? null))
				? $user['wikiedit_toolbar']
				: (
					(!empty($this->db->wikiedit_toolbar ?? null))
						? $this->db->wikiedit_toolbar
						: TB_DEFAULT
				);

			// The editor of the browser reads the list of the buttons of the
			// toolbar as JSON: the default of the toolbar is a list, the
			// toolbar of the user and the toolbar of the wiki are already a
			// JSON text.
			$toolbar = is_string($toolbar) ? $toolbar : json_encode($toolbar);

			$tpl->upnonce	= $upload_nonce;
			$tpl->pvnonce	= $preview_nonce;
			$tpl->upload	= (int) $can_upload;
			$tpl->toolbar	= $toolbar;
			$tpl->autosave	= $user['autosave_draft'] ?? 0;;
			$tpl->height	= $user['editor_height'] ?? 400;
			$tpl->syntax	= $user['syntax_highlighting'] ?? 1;
			$tpl->preview	= $user['live_preview'] ?? 0;

			$tpl->payload	= Ut::html(
								$this->sess->freecap_old_comment
									?? ($payload
										?? '')
							); // -> [ ' payload | pre ' ]

			if ($user)
			{
				// publish anonymously
				if (($this->page
						&& $this->db->publish_anonymously
						&& $this->has_access('comment', '', GUEST))
					|| (!$this->page && $this->has_access('create', '', GUEST)))
				{
					$tpl->a_pageid	= $this->page['page_id'];
					$tpl->a_checked	= $this->get_user_setting('noid_pubs') ? 'checked' : '';
				}

				// watch a page
				if ($this->page && !$this->is_watched)
				{
					$tpl->w_checked	= $this->get_user_setting('send_watchmail') ? 'checked' : '';
				}
			}

			if ($this->db->captcha_new_comment)
			{
				$tpl->captcha = $this->show_captcha(false);
			}

			// WikiEdit
			if ($user)
			{
				$tpl->autocomplete = $user['autocomplete'] ? 1 : 0;

				// session heartbeat timeout = wiki session timeout - 40 second
				$tpl->user_heartbeat = $this->sess->cf_gc_maxlifetime - 40;
			}

			$tpl->isRegisteredUser = $user ? 1 : 0;
			$tpl->wikiedit = $this->db->base_path . Ut::file_path(IMAGE_DIR, 'wikiedit') . '/';

			$tpl->leave(); // end comment form
		}
		else if ($this->forum && !$user)
		{
			$message = Ut::perc_replace($this->_t('CommentHint'),
				$this->href('', $this->db->login_page),
				$this->href('', $this->db->registration_page)
			);
			$tpl->h_hint = $this->show_message($message, 'disabled', false);
		}
	}
	else
	{
		$c = $this->page['comments'];

		if (($c < 1) && $this->has_access('comment'))
		{
			$have_comments = $this->_t('Comments0');
		}
		else if	($c == 1)
		{
			$have_comments = $this->_t('Comments1');
		}
		else if ($c > 1)
		{
			$have_comments = Ut::perc_replace($this->_t('CommentsN'), $c);
		}

		// show link to show comment only if there is one or/and user has the right to add a new one
		if (!empty($have_comments))
		{
			$tpl->href		= $this->href('', '', ['show_comments' => 1, '#' => 'header-comments']);
			$tpl->title		= $this->_t('ShowComments');
			$tpl->text		= $have_comments;
		}
	}

	$tpl->leave();
}
