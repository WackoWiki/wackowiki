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

$edit_note		= '';
$error			= '';
$minor_edit		= false;
$reviewed		= 0;
$title			= '';
$_body			= '';
$section_id		= 0;
$is_comment		= isset($this->page['comment_on_id']) && $this->page['comment_on_id'];

if ($this->has_access('read')
	&& (($this->page && $this->has_access('write'))
	|| ($is_comment && ($this->is_owner() || $this->is_admin()))
	|| (!$this->page && $this->has_access('create'))))
{
	// check for reserved word
	if ($result = $this->validate_reserved_words($this->tag))
	{
		$this->set_message($result);
		$this->http->redirect($this->href('new', $this->db->root_page));
	}

	// invoke autocomplete if needed
	if ((isset($_GET['_autocomplete'])) && $_GET['_autocomplete'])
	{
		include __DIR__ . '/_autocomplete.php';
		return;
	}

	$user			= $this->get_user();
	$upload_nonce	= '';
	$preview_nonce	= '';

	if ($can_upload = $this->can_upload())
	{
		$upload_nonce	= $this->sess->create_nonce('upload', max(30, $this->db->form_token_time));
	}

	if ($user)
	{
		$preview_nonce	= $this->sess->create_nonce('edit_page_preview', max(30, $this->db->form_token_time));
	}

	// is comment?
	if ($is_comment)
	{
		$comment_on = $this->load_page('', Ut::integer($this->page['comment_on_id']), null, null, LOAD_META) ?? [];

		// formatter needs these values from parent page
		$this->db->allow_rawhtml	= Ut::integer($comment_on['allow_rawhtml']);
		$this->db->disable_safehtml	= Ut::integer($comment_on['disable_safehtml']);

		// comment header
		$message = $this->msg_is_comment_on(
			Ut::text($comment_on['tag']),
			Ut::text($comment_on['title']),
			Ut::text($this->page['user_name']),
			Ut::text($this->page['modified']));
		$tpl->message = $this->show_message($message, 'comment-info', false);
	}

	// revision header
	if (isset($this->page['latest']) && $this->page['latest'] == 0)
	{
		$message = Ut::perc_replace(
			$this->_t('RevisionHint'),
			$this->href(),
			$this->tag,
			$this->sql_time_format(Ut::text($this->page['modified'])),
			$this->user_link(Ut::nullable_text($this->page['user_name']), true, false));
		$tpl->message = $this->show_message($message, 'revision-info', false);
		$tpl->warning = $this->show_message($this->_t('EditingRevisionWarning'), 'warning', false);
	}

	// has similar pages
	if (!$this->page && $results = $this->similar_page_exists($this->tag))
	{
		$log	= $tpl->similarTags();

		if (!$log instanceof \Templatest\TemplatestUser)
		{
			throw new RuntimeException('The similar pages template is not available.');
		}

		foreach ($results as $result)
		{
			if ($result['tag'] != $this->tag)
			{
				$log->l_page	= $this->link('/' . Ut::text($result['tag']));
			}
		}

		$message = Ut::perc_replace(
			$this->_t('SimilarPagesExists'),
			'<code>' . $this->tag . '</code>') .
			'<br>' . (string) $log;
		$tpl->message = $this->show_message($message, 'notice', false);
	}

	if ($_POST)
	{
		// === AJAX LIVE PREVIEW (for WikiEdit side-by-side pane) ===
		if (isset($_POST['ajax_preview']) && $_POST['ajax_preview'] === '1')
		{
			$_body		= $_POST['body'] ?? '';
			$title		= $_POST['title'] ?? ($this->page['title'] ?? $this->get_page_title($this->tag));
			$section_id	= Ut::integer(($_POST['section'] ?? 0));

			$preview = '';
			$text_chars = '0';

			if ($_body !== '')
			{
				$text_chars = $this->number_format(mb_strlen(Ut::text($_body)));

				$preview = $this->format(Ut::text($_body), 'pre_wacko');
				$preview = $this->format($preview, 'wacko');
				$preview = $this->format($preview, 'post_wacko', ['strip_marker' => true]);
			}

			$new_preview_nonce = $this->sess->create_nonce('edit_page_preview', max(30, $this->db->form_token_time));

			$this->http->json_response([
				'preview_html'      => $preview,
				'new_preview_nonce' => $new_preview_nonce,
				'chars'             => $text_chars
			]);

			exit;   // important – do not continue with normal form rendering
		}

		// === AJAX FILE UPLOAD (for WikiEdit drag & drop + paste) ===
		// Triggered when JS sends FormData with action=upload + $_FILES['file']
		if (isset($_POST['action']) && $_POST['action'] === 'upload' && isset($_FILES['file']))
		{
			// The file belongs to the handler of the upload: the handler knows
			// the rights of the visitor, the types of the files and the quotas
			// of the wiki. The handler answers with JSON when the request asks
			// for it.
			$_POST['upload'] = 1;
			$_POST['ajax'] = 1;

			$this->method('upload');

			exit;
		}

		$anchor		= [];
		$_body		= $_POST['body'] ?? '';
		$section_id	= Ut::integer(($_POST['section'] ?? 0));

		// watch page
		if ($this->page
			&& isset($_POST['watchpage'])
			&& !isset($_POST['noid_publication'])
			&& $user
			&& !$this->is_watched)
		{
			$this->set_watch(Ut::integer($user['user_id']), Ut::integer($this->page['page_id']));
			$this->is_watched = true;
		}

		// only if saving:
		if (isset($_POST['save']) && $_body)
		{
			$edit_note	= trim(		Ut::text(($_POST['edit_note']	?? '')));
			$minor_edit	= (bool)	($_POST['minor_edit']	?? false);
			$reviewed	= Ut::integer(($_POST['reviewed']		?? 0));
			$text_size	= strlen(Ut::text($_body));
			$_title		= trim(		Ut::text(($_POST['title']		?? $this->page['title'])));

			if ($section_id)
			{
				$title		= trim(Ut::text($this->page['title']));
				$sec_title	= $_title;
			}
			else
			{
				$title		= $_title;
			}

			// check for reserved word
			if ($result = $this->validate_reserved_words($this->tag))
			{
				$this->set_message($result, 'error');
				$error = true;
			}

			// check for overwriting
			if ($this->page && $this->page['modified'] != $_POST['previous'])
			{
				$this->http->status(409);
				$this->set_message($this->_t('OverwriteAlert'), 'error');
				$error = true;
			}

			// check text length
			if ($this->db->max_page_size && $text_size > $this->db->max_page_size)
			{
				$message = Ut::perc_replace(
					$this->_t('TextDbOversize'),
					'<code>' . $this->number_format($text_size - $this->db->max_page_size) . '</code>');
				$this->set_message($message , 'error');
				$error = true;
			}

			// check for edit note
			if (($this->db->edit_summary == 2) && $_POST['edit_note'] == '' && $this->page['comment_on_id'] == 0)
			{
				$this->set_message($this->_t('EditNoteMissing'), 'error');
				$error = true;
			}

			// captcha validation
			if (($this->page? $this->db->captcha_edit_page : $this->db->captcha_new_page)
				&& !$this->validate_captcha())
			{
				$this->set_message($this->_t('CaptchaFailed'), 'error');
				$error = true;
			}

			$body = str_replace("\r", '', Ut::text($_body));

			// You're not allowed to have empty comments as they would be kinda pointless.
			if (!$body && $this->page['comment_on_id'])
			{
				$this->set_message($this->_t('EmptyComment'), 'error');
				$error = true;
			}

			if ($bad_words = $this->bad_words($body))
			{
				$message = $bad_words;
				$this->set_message($message , 'error');
				$error = true;
			}

			// store
			if (!$error)
			{
				$anonymous = isset($_POST['noid_publication']) && $_POST['noid_publication'] == $this->page['page_id'];

				// publish anonymously
				if ($anonymous)
				{
					// undefine username
					$remember_name = $this->get_user_name();
					$this->set_user_setting('user_name', null);
				}

				// update section
				if ($this->db->section_edit && $section_id)
				{
					$body	= $this->replace_section(Ut::text($this->page['body']), $section_id, ['title' => $sec_title, 'body' => $body]);
					$anchor	= ['#' => 'h' . Ut::text($this->page['page_id']) . '-' . Ut::text($section_id)];
				}

				// add page (revisions)
				$body_r = $this->save_page($this->tag, $body, $title, $edit_note, $minor_edit, $reviewed, Ut::integer(($this->page['comment_on_id'] ?? 0)));

				// new page created
				if (!$this->page)
				{
					// this is a new page, get page_id via tag for the new created page
					$this->page['page_id'] = $this->get_page_id($this->tag);

					// save categories
					$this->save_categories_list($this->page['page_id'], OBJECT_PAGE);
				}

				// restore username after anonymous publication
				if ($anonymous)
				{
					$this->set_user_setting('user_name', $remember_name);
					unset($remember_name);

					if ($body_r)
					{
						$this->set_user_setting('noid_protect', true);
					}
				}

				// now we render it internally to the update the link tables.
				$this->update_link_table(Ut::integer($this->page['page_id']), $body_r);

				// forward to show handler
				if ($is_comment && $this->db->section_edit && $section_id)
				{
					// comment section edit → jump straight to parent page + section anchor
					$p = $this->get_comment_page(Ut::integer($this->page['comment_on_id']), Ut::text($this->page['created']), Ut::integer($this->page['page_id']));

					if ($parent_tag = $this->get_page_tag(Ut::integer($this->page['comment_on_id'])))
					{
						$this->http->redirect($this->href('', $parent_tag, [
							'show_comments'	=> 1,
							'p'				=> $p,
							'#'				=> 'h' . Ut::text($this->page['page_id']) . '-' . Ut::text($section_id)
						]));
					}
				}

				$this->http->redirect($this->href('', '' , $anchor));
			}
		}
		// saving blank document
		else if (isset($_POST['body']) && $_body == '')
		{
			$this->set_message($this->_t('EmptyPage'), 'error');
			$this->http->redirect($this->href());
		}
	}

	// is section?
	if ($this->db->section_edit && isset($_GET['section']))
	{
		$section_id = Ut::integer($_GET['section']);
	}

	// section header
	if ($this->db->section_edit && $section_id)
	{
		$this->set_message(
			Ut::perc_replace(
				$this->_t('EditSectionHint'),
				$section_id,
				$this->compose_link_to_page($this->tag, '', Ut::text($this->page['title']), $this->tag)
			), 'section-info');
	}

	// section edit
	if ($this->db->section_edit && isset($_GET['section']))
	{
		$section = $this->get_section(Ut::text($this->page['body']), $section_id);

		if ($section)
		{
			$s_level = substr_count((string) $section['h'], '=') - 1;

			// assign section as page body
			$this->page['body']		= $section['body'];
			$this->page['title']	= $section['title'];
		}
	}

	// fetch fields
	$previous	= $_POST['previous']	?? ($this->page['modified']	?? null);
	$body		= isset($_POST['body'])
					? "\n" . Ut::text($_POST['body'])					// hack! : adds \n again, it strips the first empty line feed from body
					: ($this->page['body']		?? null);
	$title		= $_POST['title']
					?? $this->page['title']
						?? (!empty($this->sess->title)
							? $this->sess->title
							: $this->get_page_title($this->tag)
						);

	$section_id	= Ut::integer(($_POST['section']		?? $section_id));
	$edit_note	= Ut::text(($_POST['edit_note']	?? ''));
	$minor_edit	= Ut::integer(($_POST['minor_edit']	?? 0));
	$level		= Ut::integer(($_POST['h_level']		?? ($s_level ?? 1)));

	// page h1, sections h2 - h6
	$h_level	= in_array($level, range(1, 6)) ? $level : 1;

	// display form
	$tpl->enter('f_');

	if ((isset($_GET['add']) && $_GET['add'] == 1) || (isset($_POST['add']) && $_POST['add'] == 1))
	{
		$tpl->new_tag		= $this->tag;
		$tpl->new_lang		= $this->page_lang;
	}

	if ($this->db->multilanguage)
	{
		$tpl->l_language	= $this->language_name($this->page_lang);
		$tpl->l_lang		= $this->page_lang;
	}

	$tpl->l_accessmode		= $this->show_access_mode();

	$preview		=	'';

	// preview?
	if (isset($_POST['preview']))
	{
		$text_chars			= $this->number_format(mb_strlen(Ut::text($_body)));
		$preview			= $this->format(Ut::text($_body),		'pre_wacko');
		$preview			= $this->format($preview,	'wacko');
		$preview			= $this->format($preview,	'post_wacko', ['strip_marker' => true]);

		$tpl->p_chars		= $text_chars;
		$tpl->p_level		= $h_level;
		$tpl->p_title		= $title;
		$tpl->p_preview		= $preview;
		$tpl->p_buttons		= true;
	}

	if (!empty($this->sess->body))
	{
		$body				= $this->sess->body;
		$this->sess->body	= '';
	}

	if (!empty($this->sess->title))
	{
		$title				= $this->sess->title;
		$this->sess->title	= '';
	}
	else if (isset($_POST['title']) && $_POST['title'])
	{
		$title				= $_POST['title'];
	}
	else if (isset($this->page['title']))
	{
		$title				= $this->page['title'];
	}

	$tpl->buttons = true;

	if ($is_comment)
	{
		// comment title
		$tpl->e_title = $title;
		$tpl->e_label = $this->_t('AddCommentTitle');
	}
	else if (!$this->page || $this->is_owner() || $this->is_admin() || $section_id)
	{
		// edit page title
		$tpl->e_title = $title;
		$tpl->e_label = $section_id
			? $this->_t('SectionHeadline') . ' <span class="section-level">(h' . $h_level . ')</span>'
			: $this->_t('MetaTitle');
	}
	else
	{
		// show page title
		$tpl->r_title = $this->page['title'];
	}

	// there is no native operator that combines isset + !empty
	$toolbar = (!empty($user['wikiedit_toolbar'] ?? null))
		? $user['wikiedit_toolbar']
		: (
			(!empty($this->db->wikiedit_toolbar ?? null))
				? $this->db->wikiedit_toolbar
				: TB_DEFAULT
		);

	// The editor of the browser reads the list of the buttons of the
	// toolbar as JSON: the default of the toolbar is a list, the toolbar of
	// the user and the toolbar of the wiki are already a JSON text.
	$toolbar = is_string($toolbar) ? $toolbar : json_encode($toolbar);

	$tpl->sectionid	= $section_id;
	$tpl->hlevel	= $h_level;
	$tpl->upnonce	= $upload_nonce;
	$tpl->pvnonce	= $preview_nonce;
	$tpl->upload	= (int) $can_upload;
	$tpl->toolbar	= $toolbar;
	$tpl->autosave	= $user['autosave_draft'] ?? 0;;
	$tpl->height	= $user['editor_height'] ?? 400;
	$tpl->syntax	= $user['syntax_highlighting'] ?? 1;
	$tpl->preview	= $user['live_preview'] ?? 0;
	$tpl->previous	= $previous;		// -> [ ' previous | e attr ' ]
	$tpl->body		= Ut::html($body);	// -> [ ' body | pre ' ]

	if (isset($this->page['comment_on_id']) && !$this->page['comment_on_id'])
	{
		// edit note
		if ($this->db->edit_summary)
		{
			// briefly describe your changes (corrected spelling, fixed grammar, improved formatting)
			$tpl->n_note = $edit_note;
		}

		if ($user)
		{
			// minor edit
			if ($this->db->minor_edit)
			{
				$tpl->minor = true;
			}

			// reviewed
			if ($this->db->review && $this->is_reviewer())
			{
				$tpl->reviewed = true;
			}

			// publish anonymously
			if ($this->db->publish_anonymously
				&& $this->has_access('write', '', GUEST))
			{
				$tpl->a_pageid	= $this->page['page_id'];
				$tpl->a_checked	= $this->get_user_setting('noid_pubs') ? ' checked' : '';
			}

			// watch a page
			if (!$this->is_watched)
			{
				$tpl->w_checked = $this->get_user_setting('send_watchmail') ? ' checked' : '';
			}
		}
	}

	if (!$this->page && $words = $this->get_categories_list($this->page_lang, true))
	{
		$tpl->c_categories = $this->show_category_form($this->page_lang, null, OBJECT_PAGE, false, false);
	}

	if ($this->page? $this->db->captcha_edit_page : $this->db->captcha_new_page)
	{
		$tpl->captcha = $this->show_captcha(false);
	}

	// WikiEdit
	if ($user)
	{
		$tpl->autocomplete = $user['autocomplete'] ? 1 : 0;

		// session heartbeat timeout = wiki session timeout - 40 second to let the request heartbeat and response go without fuss
		$tpl->user_heartbeat = $this->sess->cf_gc_maxlifetime - 40;
	}

	$tpl->isRegisteredUser = $user ? 1 : 0;
	$tpl->wikiedit = $this->db->base_path . Ut::file_path(IMAGE_DIR, 'wikiedit') . '/';

	$tpl->leave();
}
else
{
	$this->http->status(403);

	$tpl->message = $this->show_message($this->_t('WriteAccessDenied'), 'error', false);
}
