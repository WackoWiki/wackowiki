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
	Displays the settings page for registered users and the registration page for guests.

Usage:
	{{usersettings}}
EOD;

// set defaults
$help		??= 0;

if ($help)
{
	$tpl->help	= $this->help($info, 'usersettings');
	return;
}

$mod_selector	= 'o';
$tabs			= [
					''				=> 'UserSettingsGeneral',
					'menu'			=> 'Bookmarks',
					'notification'	=> 'UserSettingsNotifications',
					'editor'		=> 'UserSettingsEditor',
					'navigation'	=> 'UserSettingsNavigation',
					'extended'		=> 'UserSettingsExtended',
				];
$mode			= Ut::text($_GET[$mod_selector] ?? (@$_POST['_user_menu'] ? 'menu' : ''));

if (!array_key_exists($mode, $tabs))
{
	$mode = '';
}

// reconnect securely in tls mode
$this->http->ensure_tls($this->href());

// hide article H1 header
$this->hide_article_header	= true;

// email confirmation
if (isset($_GET['confirm']))
{
	$this->user_email_confirm_check(Ut::text($_GET['confirm']));
}
else if (@$_GET['action'] === 'logout')
{
	$this->logout_user();
	$this->show_must_go_on();
}
else if ($user = $this->get_user())
{
	$email_changed	= false;
	$user			= $this->load_user('', Ut::integer($user['user_id'])) ?? [];
	$action			= $_POST['_action'] ?? null;
	$real_name		= $this->sanitize_text_field(Ut::text(($_POST['real_name'] ?? '')), true);
	$email			= $_POST['email'] ?? '';
	$resend_code	= Ut::integer(($_GET['resend_code'] ?? null));
	$sql			= '';

	$this->set_page_lang($this->user_lang);

	// is user trying to update?
	if ($action == 'user_settings_general')
	{
		$error = '';

		if ($message = $this->validate_email(Ut::text($email), false))
		{
			$error .= $message;
		}

		// check for errors and store
		if ($error)
		{
			$this->set_message($error, 'error');
		}
		else
		{
			$email_changed = ($user['email'] != $email);

			// store if email hasn't been changed otherwise request authorization
			if ($email_changed || $real_name)
			{
				// update users table
				$this->db->sql_query(
					'UPDATE ' . $this->prefix . 'user SET ' .
						'real_name		= ' . $this->db->q(trim($real_name)) . ', ' .
						'email			= ' . $this->db->q(Ut::nullable_text($email)) . ' ' .
					'WHERE user_id = ' . Ut::integer($user['user_id']) . ' ' .
					$this->db->limit());

				// log event
				# $this->log(6, Ut::perc_replace($this->_t('LogUserSettingsUpdate', SYSTEM_LANG), $user['user_name']));
			}
		}
	}

	// update changed user settings
	if ($action == 'user_settings_extended')
	{
		$sql =
		'show_comments		= ' . (int) isset($_POST['show_comments']) . ', ' .
		'show_spaces		= ' . (int) isset($_POST['show_spaces']) . ', ' .
		'numerate_links		= ' . (int) isset($_POST['numerate_links']) . ', ' .
		'diff_mode			= ' . Ut::integer($_POST['diff_mode']) . ', ' .
		'dont_redirect		= ' . (int) isset($_POST['dont_redirect']) . ', ' .
		'show_files			= ' . (int) isset($_POST['show_files']) . ', ' .
		'hide_lastsession	= ' . (int) isset($_POST['hide_lastsession']) . ', ' .
		'validate_ip		= ' . (int) isset($_POST['validate_ip']) . ', ' .
		'noid_pubs			= ' . (int) isset($_POST['noid_pubs']) . ', ' .
		'session_length		= ' . Ut::integer(@$_POST['session_length']) . ' '; // @ to normalize possible discrepancy
	}
	else if ($action == 'user_settings_navigation')
	{
		// the mode of the rails: 0 = automatic, 1 = outside, 2 = inside
		$mode_map = ['auto' => 0, 'outside' => 1, 'inside' => 2];
		$rail_mode = $_POST['sticky_rail_mode'] ?? 0;
		$rail_mode = $mode_map[Ut::text($rail_mode)] ?? Ut::integer($rail_mode);
		$rail_mode = max(0, min(2, (int) $rail_mode));

		$neighbours = Ut::integer(($_POST['sticky_toc_neighbours'] ?? 5));
		$neighbours = max(0, min(50, $neighbours));

		$sql =
		'sticky_rails			= ' . (int) isset($_POST['sticky_rails']) . ', ' .
		'sticky_rail_mode		= ' . $rail_mode . ', ' .
		'sticky_toc				= ' . (int) isset($_POST['sticky_toc']) . ', ' .
		'sticky_tree			= ' . (int) isset($_POST['sticky_tree']) . ', ' .
		'sticky_toc_neighbours	= ' . $neighbours . ', ' .
		'sticky_toc_comments	= ' . (int) isset($_POST['sticky_toc_comments']) . ', ' .
		'sticky_tree_parent		= ' . (int) isset($_POST['sticky_tree_parent']) . ', ' .
		'sticky_tree_siblings	= ' . (int) isset($_POST['sticky_tree_siblings']) . ', ' .
		'sticky_tree_children	= ' . (int) isset($_POST['sticky_tree_children']) . ', ' .
		'sticky_tree_ancestors	= ' . (int) isset($_POST['sticky_tree_ancestors']) . ' ';
	}
	else if ($action == 'user_settings_editor')
	{
		// the data is passed as a JSON string
		$toolbar_data	= json_decode(Ut::text(($_POST['wikiedit_toolbar'] ?? '')), true);
		$toolbar_input	= [];

		if (is_array($toolbar_data))
		{
			foreach ($toolbar_data as $toolbar_item)
			{
				if (is_string($toolbar_item))
				{
					$toolbar_input[] = $toolbar_item;
				}
			}
		}

		[$toolbar, ]	= $this->validate_toolbar($toolbar_input);
		$toolbar		= json_encode($toolbar) ?: '';

		$sql =
		'doubleclick_edit	= ' . (int) isset($_POST['doubleclick_edit']) . ', ' .
		'autocomplete		= ' . (int) isset($_POST['autocomplete']) . ', ' .
		'wikiedit_toolbar	= ' . $this->db->q($toolbar) . ', ' .
		'autosave_draft		= ' . (int) isset($_POST['autosave_draft']) . ', ' .
		'editor_height		= ' . Ut::integer(($_POST['editor_height'] ?? 400)) . ', ' .
		'syntax_highlighting = ' . (int) isset($_POST['syntax_highlighting']) . ', ' .
		'zenmode			= ' . (int) isset($_POST['zenmode']) . ', ' .
		'widescreen_mode 	= ' . (int) isset($_POST['widescreen_mode']) . ', ' .
		'live_preview		= ' . (int) isset($_POST['live_preview']) . ' ';
	}
	else if ($action == 'user_settings_notifications')
	{
		$sql =
		'send_watchmail		= ' . (int) isset($_POST['send_watchmail']) . ', ' .
		'allow_intercom		= ' . (int) isset($_POST['allow_intercom']) . ', ' .
		'notify_minor_edit	= ' . (int) isset($_POST['notify_minor_edit']) . ', ' .
		'notify_page		= ' . Ut::integer(@$_POST['notify_page']) . ', ' .		// @ to notify possible discrepancy
		'notify_comment		= ' . Ut::integer(@$_POST['notify_comment']) . ', ' .	// @ to notify possible discrepancy
		'allow_massemail	= ' . (int) isset($_POST['allow_massemail']) . ' ';
	}
	else if ($action == 'user_settings_general')
	{
		$user_lang	= $this->validate_language(Ut::nullable_text($_POST['user_lang']));
		$theme		= $this->validate_theme(Ut::text($_POST['theme']));
		$timezone	= $this->validate_timezone(Ut::text($_POST['timezone']));
		$preference = $_POST['date_preference'];

		$sql =
		'user_lang			= ' . $this->db->q($user_lang) . ', ' .
		'theme				= ' . $this->db->q($theme) . ', ' .
		'color_scheme		= ' . Ut::integer($_POST['color_scheme']) . ', ' .
		'timezone			= ' . $this->db->q($timezone) . ', ' .
		'date_preference	= ' . $this->db->q(Ut::nullable_text($preference)) . ', ' .
		'sorting_comments	= ' . Ut::integer($_POST['sorting_comments']) . ', ' .
		'comments_offset	= ' . Ut::integer($_POST['comments_offset']) . ', ' .
		'menu_items			= ' . Ut::integer($_POST['menu_items']) . ', ' .
		'list_count			= ' . Ut::integer($_POST['list_count']) . ' ';
	}

	if ($sql)
	{
		// update user_setting table
		$this->db->sql_query(
			'UPDATE ' . $this->prefix . 'user_setting SET ' .
				$sql .
			'WHERE user_id = ' . Ut::integer($user['user_id']) . ' ' .
			$this->db->limit());

		// log event
		$this->log(6, Ut::perc_replace($this->_t('LogUserSettingsUpdate', SYSTEM_LANG), $user['user_name']));
	}

	// (re)send email confirmation code
	if ($this->db->enable_email && ($resend_code || $email_changed))
	{
		if ($email_changed)
		{
			$user['email'] = $email;
		}

		$this->notify_email_confirm($user);
	}

	// reload user data
	if ($sql || $resend_code)
	{
		$user = $this->load_user('', Ut::integer($user['user_id'])) ?? [];
		$this->set_user($user);
		// the date pattern of the visitor follows the preference that the
		// visitor has stored (the form of the general tab may change it)
		$preference = Ut::text(($user['date_preference'] ?? ''));
		$this->sess->date_pattern[$this->user_lang] = $this->available_date_formats()[$preference] ?? $this->db->date_format;

		// The language of the visitor: the form of the general tab carries it,
		// the other tabs do not. The message is shown in the language of the
		// visitor when the form does not carry one.
		$this->set_message($this->_t('UserSettingsStored', Ut::text(($_POST['user_lang'] ?? ''))), 'success');

		// forward
		if ($action == 'user_settings_extended')
		{
			$tab = 'extended';
		}
		else if ($action == 'user_settings_navigation')
		{
			$tab = 'navigation';
		}
		else if ($action == 'user_settings_editor')
		{
			$tab = 'editor';
		}
		else if ($action == 'user_settings_notifications')
		{
			$tab = 'notification';
		}
		else
		{
			$tab = '';
		}

		$this->http->redirect($this->href('', '', [$mod_selector => $tab]));
	}

	// print navigation
	$tpl->h_header	= $this->_t($tabs[$mode]);
	$tpl->h_tabs	= $this->tab_menu($tabs, $mode, '', [], $mod_selector);

	// MENU
	if ($mode == 'menu' || isset($_POST['_user_menu']))
	{
		$tpl->menu_action	= $this->action('menu');
	}
	// NOTIFICATIONS
	else if ($mode == 'notification' || $action == 'user_settings_notifications')
	{
		$tpl->enter('n_');

		$tpl->massemail		= $user['allow_massemail'];

		if ($this->db->enable_email && $this->db->enable_email_notification)
		{
			$tpl->enter('e_');

			$tpl->watchmail		= $user['send_watchmail'];
			$tpl->notifypage	= $user['notify_page'];
			$tpl->notifycomment	= $user['notify_comment'];
			$tpl->intercom		= $user['allow_intercom'];

			// minor edit
			if ($this->page && $this->db->minor_edit)
			{
				$tpl->m_minor	= $user['notify_minor_edit'];
			}

			$tpl->leave();
		}

		$tpl->leave();
	}
	// EDITOR
	else if ($mode == 'editor' || $action == 'user_settings_editor')
	{
		$this->add_html('footer', '<script src="' . $this->db->base_path . 'js/editor/toolbar/toolbar-customizer.js" defer></script>');
		$this->add_html('footer', '<script src="' . $this->db->base_path . 'js/core/init-usersettings.js" type="module"></script>');

		$tpl->enter('w_');

		$tpl->userlang			= $this->user_lang;
		$tpl->doubleclick		= $user['doubleclick_edit'];
		$tpl->autocomplete		= $user['autocomplete'];
		$tpl->autosave			= $user['autosave_draft'];
		$tpl->height			= $user['editor_height'];
		$tpl->syntax			= $user['syntax_highlighting'];
		$tpl->preview			= $user['live_preview'];
		$tpl->zenmode			= $user['zenmode'];
		$tpl->widescreen		= $user['widescreen_mode'];
		$tpl->toolbar			= $user['wikiedit_toolbar'];

		$tpl->leave();
	}
	else if ($mode == 'navigation' || $action == 'user_settings_navigation')
	{
		$tpl->enter('nav_');

		// the settings of the visitor, the settings of the wiki when the
		// visitor has none of them
		$tpl->rails			= Ut::integer(($user['sticky_rails'] ?? $this->db->sticky_rails ?? 0));
		$tpl->railmode		= Ut::integer(($user['sticky_rail_mode'] ?? $this->db->sticky_rail_mode ?? 0));
		$tpl->toc			= Ut::integer(($user['sticky_toc'] ?? $this->db->sticky_toc ?? 1));
		$tpl->tree			= Ut::integer(($user['sticky_tree'] ?? $this->db->sticky_tree ?? 1));
		$tpl->neighbours	= Ut::integer(($user['sticky_toc_neighbours'] ?? $this->db->sticky_toc_neighbours ?? 5));
		$tpl->toccomments	= Ut::integer(($user['sticky_toc_comments'] ?? $this->db->sticky_toc_comments ?? 1));
		$tpl->parent		= Ut::integer(($user['sticky_tree_parent'] ?? $this->db->sticky_tree_parent ?? 1));
		$tpl->siblings		= Ut::integer(($user['sticky_tree_siblings'] ?? $this->db->sticky_tree_siblings ?? 1));
		$tpl->children		= Ut::integer(($user['sticky_tree_children'] ?? $this->db->sticky_tree_children ?? 1));
		$tpl->ancestors		= Ut::integer(($user['sticky_tree_ancestors'] ?? $this->db->sticky_tree_ancestors ?? 0));

		$tpl->leave(); // nav_
	}
	// EXTENDED
	else if ($mode == 'extended' || $action == 'user_settings_extended')
	{
		$tpl->enter('e_');

		$tpl->numerate			= $user['numerate_links'];
		$tpl->showcomments		= $user['show_comments'];
		$tpl->showfiles			= $user['show_files'];
		$tpl->showspaces		= $user['show_spaces'];
		$tpl->noredirect		= $user['dont_redirect'];
		$tpl->validateip		= $user['validate_ip'];
		$tpl->hidesession		= $user['hide_lastsession'];
		$tpl->sessionlength		= $user['session_length'];

		if ($this->db->publish_anonymously)
		{
			$tpl->anon_noid	= $user['noid_pubs'];
		}

		$default_mode		= $user['diff_mode'] ?: $this->db->default_diff_mode;
		$diff_modes			= $this->_t_set('DiffMode');
		$diff_mode_list		= explode(',', $this->db->diff_modes);

		foreach($diff_mode_list as $mode)
		{
			$tpl->o_id		= $mode;
			$tpl->o_mode	= $diff_modes[$mode];
			$tpl->o_sel		= (int) ($default_mode == $mode);
		}

		$tpl->leave();
	}
	// GENERAL
	else
	{
		// user is logged in, display config form
		$tpl->enter('g_');

		$code = $this->db->load_single(
			'SELECT email_confirm ' .
			'FROM ' . $this->prefix . 'user ' .
			'WHERE user_id = ' . Ut::integer($user['user_id']) . ' ' .
			'LIMIT 1') ?? [];

		$tpl->user			= $user; // array
		$tpl->userlink		= $this->user_link(Ut::nullable_text($user['user_name']), true, false);
		$tpl->realname		= $user['real_name'];
		$tpl->href			= $this->href('', $this->db->password_page);
		$tpl->email			= $user['email'];

		if (!$user['email_confirm'])
		{
			$tpl->confirm	= $this->_t('EmailConfirmed');
			$tpl->icon		= 'ico-tick ico-sm';
		}
		else
		{
			$tpl->confirm	= $this->_t('EmailConfirm');
			$tpl->icon		= 'ico-warning ico-sm';
		}

		if (!$user['email'] || $code['email_confirm'])
		{
			$tpl->verify_href	= $this->href('', '', ['resend_code' => 1]);
		}

		$user_lang			= $user['user_lang'] ?: $this->db->language;
		$tpl->lang			= $this->show_select_lang('user_lang', Ut::text($user_lang), false);

		$a_theme		= $user['theme'] ?: $this->db->theme;
		$themes			= $this->available_themes();

		foreach ($themes as $theme)
		{
			$tpl->t_theme	= $theme;
			$tpl->t_sel		= (int) ($a_theme == $theme);
		}

		$tpl->modeoffset	= $user['color_scheme'];

		$a_zone			= $user['timezone'] ?: $this->db->timezone;

		foreach ($this->timezone_list() as $offset => $timezone)
		{
			$tpl->z_timezone	= $timezone;
			$tpl->z_sel			= (int) ($a_zone == $offset);
			$tpl->z_offset		= $offset;
		}

		$a_date_preference		= $user['date_preference'] ?: 'default';
		$date_formats			= $this->available_date_formats();

		foreach ($date_formats as $offset => $date_format)
		{
			$tpl->df_format		= '[' . $date_format . '] ' . $offset;
			$tpl->df_sel		= (int) ($a_date_preference == $offset);
			$tpl->df_offset		= $offset;
		}

		$tpl->sortcomments	= $user['sorting_comments'];
		$tpl->commentsoffset	= $user['comments_offset'];
		$tpl->menuitems		= $user['menu_items'];
		$tpl->listcount		= $user['list_count'];

		$tpl->logout		= $this->href('', '', ['action' => 'logout']);

		$percentage			= 0 . '%';
		$upload_quota		= $this->upload_quota(Ut::integer($user['user_id']));

		if ($this->db->upload_quota_per_user)
		{
			$tpl->percentage = ' (' . round(($upload_quota / (($this->db->upload_quota_per_user) / 100)) ) . '%)';
		}

		$tpl->userpage		= $this->href('', ($this->db->users_page . '/' . Ut::text($user['user_name'])));
		$tpl->quota			= $this->factor_multiples($upload_quota, 'binary', true, true);
		$tpl->pages			= $this->href('', $this->db->users_page, 'profile=' . Ut::text($user['user_name']), false, 'pages');
		$tpl->comments		= $this->href('', $this->db->users_page, 'profile=' . Ut::text($user['user_name']), false, 'comments');
		$tpl->uploads		= $this->href('', $this->db->users_page, 'profile=' . Ut::text($user['user_name']), false, 'uploads');

		$tpl->leave();
	}
}
else
{
	// user is not logged in
	$this->login_page();
}
