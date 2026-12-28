<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	Users												##
##########################################################

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['user_users'] = [
	'order'	=> 401,
	'cat'	=> 'users',
	'status'=> !RECOVERY_MODE,
];

##########################################################

/**
 * Admin module: manage non-system user accounts.
 *
 * Responsibilities:
 *  - list users with pagination, search and sort
 *  - create, edit and delete users (single + bulk)
 *  - reset user passwords
 *  - confirm / re-confirm email addresses
 *  - approve pending signups
 */
final class UserUsersAdmin
{
	/* ----------------------------- constants ------------------------------ */

	// POST "_action" identifiers
	private const string ACTION_ADD       = 'add_user';
	private const string ACTION_EDIT      = 'edit_user';
	private const string ACTION_DELETE    = 'delete_user';
	private const string ACTION_RESET_PWD = 'reset_password';

	// submit-button names that select a form / action
	private const string MODE_CREATE     = 'create';
	private const string MODE_EDIT       = 'edit';
	private const string MODE_RESET_PWD  = 'reset_password';
	private const string MODE_REMOVE     = 'remove';
	private const string MODE_CONFIRM    = 'confirm';
	private const string MODE_APPROVE    = 'approve';

	private const int    ACCOUNT_TYPE_USER = 0;
	private const int    PAGE_LIMIT        = 100;
	private const string DEFAULT_SORT      = 'u.user_id DESC';

	/**
	 * Whitelisted sort keys => SQL ORDER BY fragments.
	 * Using a whitelist (rather than concatenating $_GET) prevents SQL injection.
	 */
	private const array SORT_CLAUSES = [
		'signup_asc'           => 'u.signup_time ASC',
		'signup_desc'          => 'u.signup_time DESC',
		'last_visit_asc'       => 'u.last_visit ASC',
		'last_visit_desc'      => 'u.last_visit DESC',
		'total_pages_asc'      => 'u.total_pages ASC',
		'total_pages_desc'     => 'u.total_pages DESC',
		'total_comments_asc'   => 'u.total_comments ASC',
		'total_comments_desc'  => 'u.total_comments DESC',
		'total_revisions_asc'  => 'u.total_revisions ASC',
		'total_revisions_desc' => 'u.total_revisions DESC',
		'total_uploads_asc'    => 'u.total_uploads ASC',
		'total_uploads_desc'   => 'u.total_uploads DESC',
		'user_asc'             => 'u.user_name ASC',
		'user_desc'            => 'u.user_name DESC',
	];

	/**
	 * Column header -> sort key that flips its current direction.
	 */
	private const array SORT_TOGGLES = [
		'signup_asc'          => 'signup_desc',
		'last_visit_asc'      => 'last_visit_desc',
		'total_pages_asc'     => 'total_pages_desc',
		'total_comments_asc'  => 'total_comments_desc',
		'total_revisions_asc' => 'total_revisions_desc',
		'total_uploads_asc'   => 'total_uploads_desc',
		'user_asc'            => 'user_desc',
	];

	/* ============================== entry =============================== */

	public static function handle(Wacko $engine, string $module): void
	{
		$selected_ids = self::collect_selected_ids();

		$user_id = Ut::integer(($_REQUEST['user_id'] ?? 0));
		$user    = $user_id > 0 ? self::load_user($engine, $user_id) : null;

		// 1. process pending POST action (may redirect / repaint)
		self::dispatch_action($engine, $user, $user_id, $selected_ids);

		// 2. render header
		echo '<h1>' . Ut::text($engine->_t_set($module)['title']) . '</h1>' . "\n";
		echo '<br>' . "\n";
		echo '<p>' . $engine->_t('UsersInfo') . '</p>' . "\n";
		echo '<br>' . "\n";

		// 3. render the appropriate view
		self::dispatch_view($engine, $module, $user, $user_id, $selected_ids);
	}

	/* ============================ dispatchers ============================ */

	/**
	 * The action that the administrator has asked for.
	 *
	 * @param Wacko	$engine
	 * @param array<string, mixed>|null	$user
	 * @param int	$user_id
	 * @param array<int, string>	$selected_ids
	 *
	 * @return void
	 */
	private static function dispatch_action(
		Wacko $engine,
		?array $user,
		int    $user_id,
		array  &$selected_ids
		): void {
			$action = Ut::text(($_POST['_action'] ?? ''));

			match (true) {
				$action === self::ACTION_ADD       => self::process_add($engine),
				$action === self::ACTION_EDIT      => self::process_edit($engine, $user, $user_id),
				$action === self::ACTION_RESET_PWD => self::process_reset_password($engine, $user, $user_id),
				$action === self::ACTION_DELETE    => self::process_delete($engine, $selected_ids),
				isset($_POST[self::MODE_CONFIRM])  => self::process_confirm_email($engine, $user),
				isset($_POST[self::MODE_APPROVE])  => self::process_approve($engine, $user),
				default                            => null,
			};
	}

	/**
	 * The screen of the users of the wiki.
	 *
	 * @param Wacko	$engine
	 * @param string	$module
	 * @param array<string, mixed>|null	$user
	 * @param int	$user_id
	 * @param array<int, string>	$selected_ids
	 *
	 * @return void
	 */
	private static function dispatch_view(
		Wacko $engine,
		string $module,
		?array $user,
		int    $user_id,
		array  $selected_ids
		): void {
			match (true) {
				isset($_POST[self::MODE_CREATE])             => self::render_create_form($engine),
				isset($_POST[self::MODE_EDIT]) && $user      => self::render_edit_form($engine, $user),
				isset($_POST[self::MODE_RESET_PWD]) && $user => self::render_reset_password_form($engine, $user),
				isset($_POST[self::MODE_REMOVE])             => self::render_delete_form($engine, $user, $selected_ids),
				$user_id > 0 && $user                        => self::render_user_view($engine, $user),
				default                                      => self::render_user_list($engine, $module, $selected_ids),
			};
	}

	/* ============================== helpers ============================= */

	/**
	 * Merge checkbox-selected IDs from POST with the persisted set in $_REQUEST['ids'].
	 *
	 * @return array<int, string>	The ids of the users that the administrator has chosen.
	 */
	private static function collect_selected_ids(): array
	{
		$set = [];

		// pass-through from previous step
		if (!empty($_REQUEST['ids']))
		{
			foreach (explode('-', Ut::text($_REQUEST['ids'])) as $id)
			{
				$id = trim($id);

				if ($id !== '' && !in_array($id, $set, true))
				{
					$set[] = $id;
				}
			}
		}

		// current checkbox selection
		if (isset($_POST['id']) && is_array($_POST['id']))
		{
			foreach ($_POST['id'] as $val)
			{
				$val = Ut::text($val);

				if ($val !== '' && !in_array($val, $set, true))
				{
					$set[] = $val;
				}
			}
		}

		// explicit "Set" freezes the current selection
		if (isset($_POST['set']))
		{
			$set = [];

			foreach (Ut::array($_POST['id'] ?? []) as $val)
			{
				$val = Ut::text($val);

				if ($val !== '')
				{
					$set[] = $val;
				}
			}
		}
		// "Reset" clears it
		elseif (isset($_POST['reset']))
		{
			$set = [];
		}

		return $set;
	}

	/**
	 * The row of the user of the wiki.
	 *
	 * @param Wacko	$engine
	 * @param int	$user_id
	 *
	 * @return array<string, mixed>|null
	 */
	private static function load_user(Wacko $engine, int $user_id): ?array
	{
		if ($user_id <= 0)
		{
			return null;
		}

		$prefix = $engine->prefix;

		return $engine->db->load_single(
			'SELECT u.user_id, u.user_name, u.real_name, u.email, '
			. 's.theme, s.user_lang, u.enabled, u.account_status, u.email_confirm '
			. 'FROM ' . $prefix . 'user u '
			. 'LEFT JOIN ' . $prefix . 'user_setting s ON (u.user_id = s.user_id) '
			. 'WHERE u.user_id = ' . $user_id . ' '
			. 'AND u.account_type = ' . self::ACCOUNT_TYPE_USER . ' '
			. 'LIMIT 1'
			) ?: null;
	}

	/**
	 * Validate credentials used by both create and reset_password flows.
	 */
	private static function validate_new_credentials(
		Wacko $engine,
		string $user_name,
		string $email,
		string $password,
		string $conf_password,
		bool   $check_username = true,
		bool   $check_email    = true,
		bool   $check_password = true
		): string {
			$error = '';

			if ($check_username && ($msg = $engine->validate_username($user_name)))
			{
				$error .= $msg;
			}

			if ($check_email && ($msg = $engine->validate_email($email)))
			{
				$error .= $msg;
			}

			if ($check_password)
			{
				if ($conf_password !== $password)
				{
					$error .= $engine->_t('PasswordsDidntMatch') . ' ';
				}
				elseif ($msg = $engine->password_complexity($user_name, $password))
				{
					$error .= $msg;
				}
			}

			return $error;
	}

	private static function get_sort_clause(string $order): string
	{
		return self::SORT_CLAUSES[$order] ?? self::DEFAULT_SORT;
	}

	private static function get_sort_toggle(string $column): string
	{
		return self::SORT_TOGGLES[$column] ?? $column . '_desc';
	}

	/* ========================== action handlers ========================= */

	private static function process_add(Wacko $engine): void
	{
		$user_name     = $engine->sanitize_username(Ut::text($_POST['user_name'] ?? ''));
		$real_name     = (string) $engine->sanitize_text_field(Ut::text($_POST['realname'] ?? ''), true);
		$email         = Ut::strip_spaces($_POST['email'] ?? '');
		$password      = Ut::text(($_POST['password'] ?? ''));
		$conf_password = Ut::text(($_POST['conf_password'] ?? ''));
		$user_lang     = $engine->validate_language(Ut::nullable_text($_POST['user_lang'] ?? ''));
		$notify_signup = Ut::integer(($_POST['notify_signup'] ?? 0));
		$verify_email  = (bool) ($_POST['verify_email'] ?? 0);
		$enabled       = Ut::integer(($_POST['enabled'] ?? 0));

		$error = self::validate_new_credentials(
			$engine, $user_name, $email, $password, $conf_password,
			check_username: true,
			check_email:    true,
			check_password: true
			);

		if ($error !== '')
		{
			$engine->show_message($error, 'error');
			$_POST[self::MODE_CREATE] = 1;
			return;
		}

		$prefix = $engine->prefix;
		$db     = $engine->db;

		$db->sql_query(
			'INSERT INTO ' . $prefix . 'user (user_name, email, password, enabled, signup_time) '
			. 'VALUES ('
			. $db->q($user_name) . ', '
			. $db->q($email) . ', '
			. $db->q($engine->password_hash(['user_name' => $user_name], $password)) . ', '
			. $enabled . ', '
			. $db->utc_dt() . ')'
			);

		$new_row = $db->load_single(
			'SELECT user_id FROM ' . $prefix . 'user '
			. 'WHERE user_name = ' . $db->q($user_name) . ' LIMIT 1'
			);
		$new_id  = Ut::integer(($new_row['user_id'] ?? 0));

		$db->sql_query(
			'INSERT INTO ' . $prefix . 'user_setting ('
			. 'user_id, user_lang, list_count, theme, diff_mode, notify_minor_edit, '
			. 'notify_page, notify_comment, sorting_comments, comments_offset, '
			. 'allow_intercom, allow_massemail, send_watchmail, '
			. 'sticky_rails, sticky_rail_mode, sticky_toc, sticky_tree, '
			. 'sticky_toc_neighbours, sticky_toc_comments, sticky_tree_parent, '
			. 'sticky_tree_siblings, sticky_tree_children, sticky_tree_ancestors, '
			. 'color_scheme) '
			. 'VALUES ('
			. $new_id . ', '
			. $db->q($user_lang) . ', '
			. (int) $db->list_count . ', '
			. $db->q($db->theme) . ', '
			. (int) $db->default_diff_mode . ', '
			. (int) $db->notify_minor_edit . ', '
			. (int) $db->notify_page . ', '
			. (int) $db->notify_comment . ', '
			. (int) $db->sorting_comments . ', '
			. (int) $db->comments_offset . ', '
			. (int) $db->allow_intercom . ', '
			. (int) $db->allow_massemail . ', '
			. '1, '
			// The settings of the panels of the user: the settings of the
			// wiki, the user changes them in the tab of the navigation of
			// their settings.
			. (int) $db->sticky_rails . ', '
			. (int) $db->sticky_rail_mode . ', '
			. (int) $db->sticky_toc . ', '
			. (int) $db->sticky_tree . ', '
			. (int) $db->sticky_toc_neighbours . ', '
			. (int) $db->sticky_toc_comments . ', '
			. (int) $db->sticky_tree_parent . ', '
			. (int) $db->sticky_tree_siblings . ', '
			. (int) $db->sticky_tree_children . ', '
			. (int) $db->sticky_tree_ancestors . ', '
			// The color scheme of the wiki: the user changes it in the tab
			// of the general settings of their account.
			. (int) $db->color_scheme . ')'
			);

		$engine->add_user_page($user_name, $user_lang);

		if ($db->enable_email && $notify_signup)
		{
			$engine->notify_user_signup(
				[
					'user_id'   => $new_id,
					'user_name' => $user_name,
					'email'     => $email,
					'user_lang' => $user_lang ?: $db->language,
				],
				$verify_email
				);
		}

		$engine->set_message($engine->_t('UsersAdded'), 'success');
		$engine->log(4, Ut::perc_replace($engine->_t('LogUserCreated', SYSTEM_LANG), $user_name));
		$engine->http->redirect($engine->href('', '', ['user_id' => $new_id]));
	}

	/**
	 * The change of the row of the user.
	 *
	 * @param Wacko	$engine
	 * @param array<string, mixed>|null	$user
	 * @param int	$user_id
	 *
	 * @return void
	 */
	private static function process_edit(Wacko $engine, ?array $user, int $user_id): void
	{
		if (!$user || $user_id <= 0)
		{
			return;
		}

		$user_name     = $engine->sanitize_username(Ut::text($_POST['user_name'] ?? ''));
		$real_name     = (string) $engine->sanitize_text_field(Ut::text($_POST['realname'] ?? ''), true);
		$email         = Ut::strip_spaces($_POST['email'] ?? '');
		$user_lang     = $engine->validate_language(Ut::nullable_text($_POST['user_lang'] ?? ''));
		$theme         = $engine->validate_theme(Ut::text($_POST['theme'] ?? ''));
		$enabled       = Ut::integer(($_POST['enabled'] ?? 0));
		$account_status= Ut::integer(($_POST['account_status'] ?? 0));

		$error = self::validate_new_credentials(
			$engine, $user_name, $email, '', '',
			check_username: true,
			check_email:    true,
			check_password: false
			);

		if ($error !== '')
		{
			$engine->show_message($error, 'error');
			$_POST[self::MODE_EDIT] = 1;
			return;
		}

		if ($engine->db->enable_email && $user['email'] !== $email)
		{
			$user['email'] = $email;
			$engine->notify_email_confirm($user);
		}

		$prefix = $engine->prefix;
		$db     = $engine->db;

		$db->sql_query(
			'UPDATE ' . $prefix . 'user SET '
			. 'user_name = ' . $db->q($user_name) . ', '
			. 'email = ' . $db->q($email) . ', '
			. 'real_name = ' . $db->q($real_name) . ', '
			. 'enabled = ' . $enabled . ', '
			. 'account_status = ' . $account_status . ' '
			. 'WHERE user_id = ' . $user_id . ' '
			. $db->limit()
			);

		$db->sql_query(
			'UPDATE ' . $prefix . 'user_setting SET '
			. 'user_lang = ' . $db->q($user_lang) . ', '
			. 'theme = ' . $db->q($theme) . ' '
			. 'WHERE user_id = ' . $user_id . ' '
			. $db->limit()
			);

		$engine->set_message($engine->_t('UsersUpdated'), 'success');
		$engine->log(4, Ut::perc_replace($engine->_t('LogUserUpdated', SYSTEM_LANG), $user['user_name']));
		$engine->http->redirect($engine->href('', '', ['user_id' => $user_id]));
	}

	/**
	 * The new password of the user.
	 *
	 * @param Wacko	$engine
	 * @param array<string, mixed>|null	$user
	 * @param int	$user_id
	 *
	 * @return void
	 */
	private static function process_reset_password(Wacko $engine, ?array $user, int $user_id): void
	{
		if (!$user || $user_id <= 0)
		{
			return;
		}

		$password      = Ut::text(($_POST['password'] ?? ''));
		$conf_password = Ut::text(($_POST['conf_password'] ?? ''));

		$error = self::validate_new_credentials(
			$engine,
			user_name: Ut::text($user['user_name']),
			email: Ut::text($user['email']),
			password: $password,
			conf_password: $conf_password,
			check_username: false,
			check_email:    false,
			check_password: true
			);

		if ($error !== '')
		{
			$engine->show_message($error, 'error');
			$_POST[self::MODE_RESET_PWD] = 1;
			return;
		}

		$db = $engine->db;

		$db->sql_query(
			'UPDATE ' . $engine->prefix . 'user SET '
			. "change_password = '', "
			. 'password = ' . $db->q($engine->password_hash(['user_name' => $user['user_name']], $password)) . ' '
			. 'WHERE user_id = ' . $user_id . ' '
			. $db->limit()
			);

		$engine->set_message($engine->_t('PasswordChanged'), 'success');
		$engine->log(3, Ut::perc_replace($engine->_t('LogUserPasswordReset', SYSTEM_LANG), $user['user_name']));
		$engine->http->redirect($engine->href('', '', ['user_id' => $user_id]));
	}

	/**
	 * The confirmation of the address of the user.
	 *
	 * @param Wacko	$engine
	 * @param array<string, mixed>|null	$user
	 *
	 * @return void
	 */
	private static function process_confirm_email(Wacko $engine, ?array $user): void
	{
		if ($user)
		{
			$engine->notify_email_confirm($user);
		}
	}

	/**
	 * The approval of the account of the user.
	 *
	 * @param Wacko	$engine
	 * @param array<string, mixed>|null	$user
	 *
	 * @return void
	 */
	private static function process_approve(Wacko $engine, ?array $user): void
	{
		if ($user)
		{
			$engine->approve_user($user, Ut::integer($user['account_status']));
			$engine->add_user_page(Ut::text($user['user_name']), Ut::nullable_text($user['user_lang']));
		}
	}

	/**
	 * The removal of the users that the administrator has chosen.
	 *
	 * @param Wacko	$engine
	 * @param array<int, string>	$selected_ids
	 *
	 * @return void
	 */
	private static function process_delete(Wacko $engine, array &$selected_ids): void
	{
		if (!$selected_ids)
		{
			$engine->show_message($engine->_t('ModerateNoItemChosen'), 'error');
			return;
		}

		$prefix = $engine->prefix;
		$db     = $engine->db;
		$set    = array_unique(array_filter(array_map('intval', $selected_ids)));

		foreach ($set as $uid)
		{
			$row = $db->load_single(
				'SELECT user_name FROM ' . $prefix . 'user '
				. 'WHERE user_id = ' . $uid . ' '
				. 'AND account_type = ' . self::ACCOUNT_TYPE_USER . ' '
				. 'LIMIT 1'
				);

			if (!$row)
			{
				continue;
			}

			$user_name = $row['user_name'];

			foreach (['user', 'user_setting', 'usergroup_member', 'menu', 'watch', 'auth_token'] as $table)
			{
				$db->sql_query(
					'DELETE FROM ' . $prefix . $table . ' WHERE user_id = ' . $uid
					);
			}

			$user_space = $db->users_page . '/' . Ut::text($user_name);

			$engine->remove_referrers				($user_space, true);
			$engine->remove_links					($user_space, true);
			$engine->remove_page_categories			($user_space, true);
			$engine->remove_acls					($user_space, true);
			$engine->remove_menu_items				($user_space, true);
			$engine->remove_watches					($user_space, true);
			$engine->remove_comments				($user_space, true, true);
			$engine->remove_files_perpage			($user_space, true);
			$engine->remove_revisions				($user_space, true);

			$db->sql_query(
				'DELETE FROM ' . $prefix . 'page '
				. 'WHERE tag = ' . $db->q($user_space) . ' '
				. 'OR tag LIKE ' . $db->q($user_space . '/%')
				);

			$db->invalidate_config_cache();

			$engine->show_message(
				Ut::perc_replace(
					$engine->_t('UsersDeleted'),
					' <code>' . Ut::html($user_name) . '</code>'
					),
				'success'
				);
			$engine->log(4, Ut::perc_replace($engine->_t('LogUserDeleted', SYSTEM_LANG), $user_name));
		}

		$selected_ids = [];
	}

	/* ============================== views =============================== */

	private static function render_create_form(Wacko $engine): void
	{
		$user_name     = Ut::text(($_POST['user_name']     ?? ''));
		$real_name     = Ut::text(($_POST['realname']      ?? ''));
		$email         = Ut::text(($_POST['email']         ?? ''));
		$password      = Ut::text(($_POST['password']      ?? ''));
		$conf_password = Ut::text(($_POST['conf_password'] ?? ''));
		$user_lang     = Ut::text(($_POST['user_lang']     ?? $engine->db->language));
		$enabled       = isset($_POST['enabled']);
		$notify_signup = isset($_POST['notify_signup']);
		$verify_email  = isset($_POST['verify_email']);

		$min        = (int) $engine->db->username_chars_min;
		$max        = (int) $engine->db->username_chars_max;
		$pwd        = (int) $engine->db->pwd_min_chars;
		$pattern    = $engine::PATTERN['USER_NAME'];
		$name_help_key = $engine->db->disable_wikiname ? 'NameAlphanumOnly' : 'NameCamelCaseOnly';

		echo $engine->form_open(self::ACTION_ADD);
		?>
		<h2><?php echo $engine->_t('UsersAddNew'); ?></h2>
		<table class="formation lined">
			<tr>
				<th class="label">
					<label for="user_name"><?php echo $engine->_t('UserName'); ?></label>
				</th>
				<td>
					<input type="text" id="user_name" name="user_name"
						value="<?php echo Ut::html($user_name); ?>"
						pattern="<?php echo $pattern; ?>" size="20"
						minlength="<?php echo $min; ?>" maxlength="<?php echo $max; ?>"
						required autofocus>
					<p><?php echo Ut::perc_replace($engine->_t($name_help_key), $min, $max); ?></p>
				</td>
			</tr>
			<tr>
				<th class="label">
					<label for="password"><?php echo $engine->_t('Password'); ?></label>
				</th>
				<td>
					<input type="password" id="password" name="password"
						size="24" minlength="<?php echo $pwd; ?>"
						value="<?php echo Ut::html($password); ?>"
						autocomplete="new-password" required>
				</td>
			</tr>
			<tr>
				<th class="label">
					<label for="conf_password"><?php echo $engine->_t('ConfirmPassword'); ?></label>
				</th>
				<td>
					<input type="password" id="conf_password" name="conf_password"
						size="24" minlength="<?php echo $pwd; ?>"
						value="<?php echo Ut::html($conf_password); ?>"
						autocomplete="new-password" required>
					<p><?php echo $engine->show_password_complexity(); ?></p>
				</td>
			</tr>
			<tr>
				<th class="label">
					<label for="email"><?php echo $engine->_t('Email'); ?></label>
				</th>
				<td>
					<input type="email" id="email" name="email"
						value="<?php echo Ut::html($email); ?>" size="50" maxlength="100">
				</td>
			</tr>
			<tr>
				<th class="label">
				<label for="user_lang"><?php echo $engine->_t('YourLanguage'); ?></label>
				</th>
				<td>
					<select id="user_lang" name="user_lang">
						<?php self::render_language_options($engine, $user_lang); ?>
					</select>
				</td>
			</tr>
			<tr>
				<th class="label">
					<label for="enabled"><?php echo $engine->_t('Enabled'); ?></label>
				</th>
				<td>
					<input type="checkbox" id="enabled" name="enabled" value="1"<?php echo $enabled ? ' checked' : ''; ?>>
				</td>
			</tr>
			<tr>
				<th class="label"><?php echo $engine->_t('UserAccountNotify'); ?></th>
				<td>
					<input type="checkbox" id="notify_signup" name="notify_signup" value="1"<?php echo $notify_signup ? ' checked' : ''; ?>>
					<label for="notify_signup"><?php echo $engine->_t('UserNotifySignup'); ?></label><br>
					<input type="checkbox" id="verify_email" name="verify_email" value="1"<?php echo $verify_email ? ' checked' : ''; ?>>
					<label for="verify_email"><?php echo $engine->_t('UserVerifyEmail'); ?></label>
				</td>
			</tr>
			<tr>
				<td colspan="2">
					<br>
					<button type="submit" name="<?php echo self::MODE_CREATE; ?>"><?php echo $engine->_t('SubmitButton'); ?></button>
					<a href="<?php echo $engine->href(); ?>" class="btn-link">
						<button type="button" class="btn btn-cancel"><?php echo $engine->_t('CancelButton'); ?></button>
					</a>
				</td>
			</tr>
		</table><br>
		<?php
		echo $engine->form_close();
	}

	/**
	 * The form of the change of the user.
	 *
	 * @param Wacko	$engine
	 * @param array<string, mixed>	$user
	 *
	 * @return void
	 */
	private static function render_edit_form(Wacko $engine, array $user): void
	{
		$min        = (int) $engine->db->username_chars_min;
		$max        = (int) $engine->db->username_chars_max;
		$pattern    = $engine::PATTERN['USER_NAME'];

		$user_name  = Ut::text(($_POST['user_name']      ?? $user['user_name']));
		$real_name  = Ut::text(($_POST['realname']       ?? $user['real_name']));
		$email      = Ut::text(($_POST['email']          ?? $user['email']));
		$user_lang  = Ut::text(($_POST['user_lang']      ?? $user['user_lang']));
		$theme      = Ut::text(($_POST['theme']          ?? $user['theme']));
		$enabled    = array_key_exists('enabled', $_POST)
			? (bool) ($_POST['enabled'] ?? 0)
			: (bool) $user['enabled'];
		$acc_status = Ut::integer(($_POST['account_status']    ?? $user['account_status']));

		echo $engine->form_open(self::ACTION_EDIT);
		?>
		<input type="hidden" name="user_id" value="<?php echo Ut::integer($user['user_id']); ?>">
		<table class="formation lined">
			<tr>
				<th class="label">
					<label for="user_name">
						<?php echo Ut::perc_replace(
							$engine->_t('UsersRename'),
							' <code>' . Ut::html($user['user_name']) . '</code>'
				); ?> *
					</label>
				</th>
				<td>
					<input type="text" id="user_name" name="user_name"
						value="<?php echo Ut::html($user_name); ?>"
						pattern="<?php echo $pattern; ?>" size="20"
						minlength="<?php echo $min; ?>" maxlength="<?php echo $max; ?>" required>
				</td>
			</tr>
			<tr>
				<th class="label">
					<label for="realname"><?php echo $engine->_t('RealName');?></label>
				</th>
				<td>
					<input type="text" id="realname" name="realname"
						value="<?php echo Ut::html($real_name); ?>" size="50" maxlength="100">
				</td>
			</tr>
			<tr>
				<th class="label">
					<label for="email"><?php echo $engine->_t('Email'); ?></label>
				</th>
				<td>
					<input type="email" id="email" name="email"
						value="<?php echo Ut::html($email); ?>" size="50" maxlength="100">
				</td>
			</tr>
			<tr>
				<th class="label">
					<label for="user_lang"><?php echo $engine->_t('YourLanguage'); ?></label>
				</th>
				<td>
					<select id="user_lang" name="user_lang">
						<?php self::render_language_options($engine, $user_lang); ?>
					</select>
				</td>
			</tr>
			<tr>
				<th class="label">
					<label for="theme"><?php echo $engine->_t('ChooseTheme'); ?></label>
				</th>
				<td>
					<select id="theme" name="theme">
						<?php foreach ($engine->available_themes() as $t): ?>
							<option value="<?php echo Ut::html($t); ?>"<?php echo $theme === $t ? ' selected' : ''; ?>>
								<?php echo Ut::html($t); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr>
				<th class="label">
					<label for="enabled"><?php echo $engine->_t('Enabled'); ?></label>
				</th>
				<td>
					<input type="checkbox" id="enabled" name="enabled" value="1"<?php echo $enabled ? ' checked' : ''; ?>>
				</td>
			</tr>
			<tr>
				<th class="label">
					<label for="account_status"><?php echo $engine->_t('AccountStatus'); ?></label>
				</th>
				<td>
					<select id="account_status" name="account_status">
						<?php foreach ($engine->_t_set('AccountStatusArray') as $offset => $status): ?>
							<option value="<?php echo (int) $offset; ?>"<?php echo $acc_status === (int) $offset ? ' selected' : ''; ?>>
								<?php echo Ut::html($status); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr>
				<td colspan="2">
					<br>
					<small><?php echo $engine->_t('UsersRenameInfo'); ?></small>
					<br><br>
					<button type="submit" name="<?php echo self::MODE_EDIT; ?>"><?php echo $engine->_t('SubmitButton'); ?></button>
					<a href="<?php echo $engine->href(); ?>" class="btn-link">
						<button type="button" class="btn btn-cancel"><?php echo $engine->_t('CancelButton'); ?></button>
					</a>
				</td>
			</tr>
		</table><br>
		<?php
		echo $engine->form_close();
	}

	/**
	 * The form of the new password of the user.
	 *
	 * @param Wacko	$engine
	 * @param array<string, mixed>	$user
	 *
	 * @return void
	 */
	private static function render_reset_password_form(Wacko $engine, array $user): void
	{
		$pwd          = (int) $engine->db->pwd_min_chars;
		$password     = Ut::text(($_POST['password']      ?? ''));
		$conf_password= Ut::text(($_POST['conf_password'] ?? ''));

		echo '<h2>' . $engine->_t('YouWantChangePassword') . '</h2>';
		echo $engine->form_open(self::ACTION_RESET_PWD);
		?>
		<input type="hidden" name="user_id" value="<?php echo Ut::integer($user['user_id']); ?>">
		<table class="formation lined">
			<tr>
				<th class="label">
					<label for="user_name"><?php echo $engine->_t('UsersName'); ?></label>
				</th>
				<td><span><?php echo Ut::html($user['user_name']); ?></span></td>
			</tr>
			<tr>
				<th class="label">
					<label for="password"><?php echo $engine->_t('Password'); ?></label>
				</th>
				<td>
					<input type="password" id="password" name="password"
						size="24" minlength="<?php echo $pwd; ?>"
						value="<?php echo Ut::html($password); ?>"
						autocomplete="new-password" required>
				</td>
			</tr>
			<tr>
				<th class="label">
					<label for="conf_password"><?php echo $engine->_t('ConfirmPassword'); ?></label>
				</th>
				<td>
					<input type="password" id="conf_password" name="conf_password"
						size="24" minlength="<?php echo $pwd; ?>"
						value="<?php echo Ut::html($conf_password); ?>"
						autocomplete="new-password" required>
					<p><?php echo $engine->show_password_complexity(); ?></p>
				</td>
			</tr>
			<tr>
				<td colspan="2">
					<br><br>
					<button type="submit" name="<?php echo self::MODE_RESET_PWD; ?>"><?php echo $engine->_t('ChangePasswordButton'); ?></button>
					<a href="<?php echo $engine->href(); ?>" class="btn-link">
						<button type="button" class="btn btn-cancel"><?php echo $engine->_t('CancelButton'); ?></button>
					</a>
				</td>
			</tr>
		</table><br>
		<?php
		echo $engine->form_close();
	}

	/**
	 * The form of the removal of the users.
	 *
	 * @param Wacko	$engine
	 * @param array<string, mixed>|null	$user
	 * @param array<int, string>	$selected_ids
	 *
	 * @return void
	 */
	private static function render_delete_form(Wacko $engine, ?array $user, array $selected_ids): void
	{
		$ids = $selected_ids;

		if ($user && !in_array(Ut::text($user['user_id']), $ids, true))
		{
			$ids[] = Ut::text($user['user_id']);
		}

		$names = [];
		$db    = $engine->db;
		$last  = 0;

		foreach ($ids as $id)
		{
			$id = (int) $id;

			if ($id <= 0)
			{
				continue;
			}

			$row = $db->load_single(
				'SELECT user_name FROM ' . $engine->prefix . 'user WHERE user_id = ' . $id . ' LIMIT 1'
			);

			if ($row)
			{
				$names[] = '<code>' . Ut::html($row['user_name']) . '</code>';
				$last    = $id;
			}
		}

		echo $engine->form_open(self::ACTION_DELETE);
		?>
		<input type="hidden" name="user_id" value="<?php echo $last; ?>">
		<input type="hidden" name="ids"     value="<?php echo Ut::html(implode('-', $ids)); ?>">
		<table class="formation">
			<tr>
				<td>
					<?php echo Ut::perc_replace($engine->_t('UsersDelete'), ' ' . implode(', ', $names)); ?>
					<button type="submit" name="<?php echo self::MODE_REMOVE; ?>" class="btn btn-danger"><?php echo $engine->_t('Remove'); ?></button>
					<a href="<?php echo $engine->href(); ?>" class="btn-link">
						<button type="button"><?php echo $engine->_t('Cancel'); ?></button>
					</a><br>
					<small><?php echo $engine->_t('UsersDeleteInfo'); ?></small>
				</td>
			</tr>
		</table><br>
		<?php
		echo $engine->form_close();
	}

	/**
	 * The screen of the user.
	 *
	 * @param Wacko	$engine
	 * @param array<string, mixed>	$user
	 *
	 * @return void
	 */
	private static function render_user_view(Wacko $engine, array $user): void
	{
		$status = $engine->_t_set('AccountStatusArray');

		echo '<h2>' . Ut::html($user['user_name']) . '</h2>';
		echo $engine->form_open('get_user');
		?>
		<input type="hidden" name="user_id" value="<?php echo Ut::integer($user['user_id']); ?>">
		<table class="formation lined">
			<tr>
				<th class="label"><?php echo $engine->_t('UserName'); ?></th>
				<td><strong><?php echo Ut::html($user['user_name']); ?></strong></td>
			</tr>
			<tr>
				<th class="label"><?php echo $engine->_t('RealName'); ?></th>
				<td><?php echo Ut::html($user['real_name']); ?></td>
			</tr>
			<tr>
				<th class="label"><?php echo $engine->_t('EmailAddress'); ?></th>
				<td><?php echo Ut::html($user['email']); ?></td>
			</tr>
			<tr>
				<th class="label"><?php echo $engine->_t('YourLanguage'); ?></th>
				<td><?php echo Ut::html($user['user_lang']); ?></td>
			</tr>
			<tr>
			<th class="label"><?php echo $engine->_t('Theme'); ?></th>
				<td><?php echo Ut::html($user['theme']); ?></td>
			</tr>
			<tr>
				<th class="label"><?php echo $engine->_t('Enabled'); ?></th>
				<td><?php echo Ut::integer($user['enabled']); ?></td>
			</tr>
			<tr>
				<th class="label"><?php echo $engine->_t('AccountStatus'); ?></th>
				<td><?php echo Ut::html($status[Ut::text($user['account_status'])] ?? ''); ?></td>
			</tr>
			<?php if (!empty($user['email_confirm'])): ?>
				<tr>
					<th class="label"><?php echo $engine->_t('EmailNotVerified'); ?></th>
					<td>
						<button type="submit" name="<?php echo self::MODE_CONFIRM; ?>"><?php echo $engine->_t('UserReVerifyEmail'); ?></button>
					</td>
				</tr>
			<?php endif; ?>
		</table>
		<?php
		echo '<br>' . "\n";
		echo '<button type="submit" name="' . self::MODE_EDIT      . '">' . $engine->_t('EditButton')           . '</button> ' . "\n";
		echo '<button type="submit" name="' . self::MODE_RESET_PWD . '">' . $engine->_t('ChangePasswordButton')  . '</button> ' . "\n";
		echo '<button type="submit" name="' . self::MODE_REMOVE    . '" class="btn btn-danger">' . $engine->_t('RemoveButton') . '</button> ' . "\n";
		echo '<a href="' . $engine->href() . '" class="cancel">' . "\n";
		echo '  <button type="button" class="btn btn-cancel">' . $engine->_t('CancelButton') . '</button>' . "\n";
		echo '</a>' . "\n";
		echo $engine->form_close();
	}

	/**
	 * The list of the users of the wiki.
	 *
	 * @param Wacko	$engine
	 * @param string	$module
	 * @param array<int, string>	$selected_ids
	 *
	 * @return void
	 */
	private static function render_user_list(Wacko $engine, string $module, array $selected_ids): void
	{
		$order = Ut::text(($_GET['order'] ?? ''));

		// ---- WHERE clause ----
		// The filters of the list work together: a search for a name and
		// a state of the account narrow the same list down.
		$conditions = [];

		if (!empty($_GET['user']) && mb_strlen(Ut::text($_GET['user'])) > 2)
		{
			$conditions[] = 'u.user_name LIKE ' . $engine->db->q('%' . trim(Ut::text($_GET['user'])) . '%');
		}

		if (isset($_GET['account_status']))
		{
			$conditions[] = 'u.account_status = ' . Ut::integer($_GET['account_status']);
		}

		if (isset($_GET['user_lang']))
		{
			$conditions[] = 's.user_lang = ' . $engine->db->q(Ut::text($_GET['user_lang']));
		}

		$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) . ' ' : '';

		$sort = self::get_sort_clause($order);

		// ---- count ----
		// The count has to see the same rows as the list below it: the
		// accounts of the system are not users of the wiki.
		$count = $engine->db->load_single(
			'SELECT COUNT(u.user_name) AS n '
			. 'FROM ' . $engine->prefix . 'user u '
			. 'LEFT JOIN ' . $engine->prefix . 'user_setting s ON (u.user_id = s.user_id) '
			. ($where !== '' ? $where . 'AND ' : 'WHERE ')
			. 'u.account_type = ' . self::ACCOUNT_TYPE_USER . ' '
		);

		// ---- pagination ----
		$order_pagination = $order !== '' ? ['order' => $order] : [];
		$pagination       = $engine->pagination(
			Ut::integer(($count['n'] ?? 0)),
			self::PAGE_LIMIT,
			'p',
			['mode' => $module] + $order_pagination,
			'',
			'admin.php'
		);

		// ---- rows ----
		$users = $engine->db->load_all(
			'SELECT u.user_id, u.user_name, u.email, u.total_pages, u.total_comments, '
			. 'u.total_revisions, u.total_uploads, u.enabled, u.account_status, '
			. 'u.signup_time, u.last_visit, s.user_lang '
			. 'FROM ' . $engine->prefix . 'user u '
			. 'LEFT JOIN ' . $engine->prefix . 'user_setting s ON (u.user_id = s.user_id) '
			. $where
			. ($where !== '' ? 'AND ' : 'WHERE ')
			. 'u.account_type = ' . self::ACCOUNT_TYPE_USER . ' '
			. 'ORDER BY ' . $sort . ' '
			. $pagination['limit']
		);

		$status_array = $engine->_t_set('AccountStatusArray');

		// ---- search form ----
		echo $engine->form_open('search_user', ['form_method' => 'get']);
		?>
		<input type="hidden" name="mode" value="<?php echo $module; ?>">
		<span class="search-box-right">
			<?php echo $engine->_t('UsersSearch'); ?>:
			<input type="search" name="user" maxlength="40" size="30"
				value="<?php echo Ut::html(trim(Ut::text(($_GET['user'] ?? '')))); ?>">
			<button type="submit"><?php echo $engine->_t('SearchButton'); ?></button>
		</span>
		<?php
		echo $engine->form_close();

		echo $engine->form_open('users');

		$control_buttons =
			'<br>' .
			'<button type="submit" name="' . self::MODE_CREATE . '">' . $engine->_t('AddButton')     . '</button> ' .
			'<button type="submit" name="' . self::MODE_EDIT   . '">' . $engine->_t('EditButton')    . '</button> ' .
			'<button type="submit" name="' . self::MODE_REMOVE  . '" class="btn btn-danger">' . $engine->_t('RemoveButton') . '</button> ' .
			'<input type="hidden" name="ids" value="' . Ut::html(implode('-', $selected_ids)) . '">' .
			'<br>' . "\n" .
			'<button type="submit" name="set"   id="submit">' . $engine->_t('SetButton')   . '</button> ' .
			($selected_ids
				? '<button type="submit" name="reset" id="submit">' . $engine->_t('ResetButton') . '</button> '
					. '<small>ids: ' . implode(', ', array_map('intval', $selected_ids)) . '</small>'
				: '');

		echo $control_buttons;
		$engine->print_pagination($pagination);
		?>
		<table class="users formation listcenter lined">
			<thead>
				<tr>
					<th></th>
					<th></th>
					<th>ID</th>
					<th>
						<a href="<?php echo $engine->href('', '', ['order' => self::get_sort_toggle('user_asc')]); ?>">
							<?php echo $engine->_t('UsersName'); ?>
						</a>
					</th>
					<th><?php echo $engine->_t('Email'); ?></th>
					<th>
						<a href="<?php echo $engine->href('', '', ['order' => self::get_sort_toggle('total_pages_asc')]); ?>">
							<?php echo $engine->_t('UsersPages'); ?>
						</a>
					</th>
					<th>
						<a href="<?php echo $engine->href('', '', ['order' => self::get_sort_toggle('total_comments_asc')]); ?>">
							<?php echo $engine->_t('UsersComments'); ?>
						</a>
					</th>
					<th>
						<a href="<?php echo $engine->href('', '', ['order' => self::get_sort_toggle('total_revisions_asc')]); ?>">
							<?php echo $engine->_t('UsersRevisions'); ?>
						</a>
					</th>
					<th>
						<a href="<?php echo $engine->href('', '', ['order' => self::get_sort_toggle('total_uploads_asc')]); ?>">
							<?php echo $engine->_t('UsersUploads'); ?>
						</a>
					</th>
					<th><?php echo $engine->_t('Language'); ?></th>
					<th><?php echo $engine->_t('Enabled'); ?></th>
					<th><?php echo $engine->_t('AccountStatus'); ?></th>
					<th>
						<a href="<?php echo $engine->href('', '', ['order' => self::get_sort_toggle('signup_asc')]); ?>">
							<?php echo $engine->_t('UsersSignup'); ?>
						</a>
					</th>
					<th>
						<a href="<?php echo $engine->href('', '', ['order' => self::get_sort_toggle('last_visit_asc')]); ?>">
							<?php echo $engine->_t('UsersLastSession'); ?>
						</a>
					</th>
				</tr>
			</thead>
			<tbody>
			<?php if ($users): ?>
				<?php foreach ($users as $n => $row): ?>
					<?php $checked = in_array(Ut::text($row['user_id']), $selected_ids, true) ? ' checked' : ''; ?>
					<tr>
						<td class="label">
							<input type="checkbox" name="id[<?php echo $n; ?>]" value="<?php echo Ut::integer($row['user_id']); ?>"<?php echo $checked; ?>>
						</td>
						<td>
							<input type="radio" name="user_id" value="<?php echo Ut::integer($row['user_id']); ?>">
						</td>
						<td><?php echo Ut::integer($row['user_id']); ?></td>
						<td>
							<a href="<?php echo $engine->href('', '', ['user_id' => $row['user_id']]); ?>">
								<?php echo Ut::html($row['user_name']); ?>
							</a>
						</td>
						<td><?php echo Ut::html($row['email']); ?></td>
						<td><?php echo Ut::integer($row['total_pages']); ?></td>
						<td><?php echo Ut::integer($row['total_comments']); ?></td>
						<td><?php echo Ut::integer($row['total_revisions']); ?></td>
						<td><?php echo Ut::integer($row['total_uploads']); ?></td>
						<td>
							<small>
								<a href="<?php echo $engine->href('', '', ['user_lang' => $row['user_lang']]); ?>">
									<?php echo Ut::html($row['user_lang']); ?>
								</a>
							</small>
						</td>
						<td><?php echo Ut::integer($row['enabled']); ?></td>
						<td>
							<a href="<?php echo $engine->href('', '', ['account_status' => $row['account_status']]); ?>">
								<?php echo Ut::html($status_array[Ut::text($row['account_status'])] ?? ''); ?>
							</a>
						</td>
						<td><small><?php echo Ut::html($engine->sql_time_format(Ut::text($row['signup_time']))); ?></small></td>
						<td><small><?php echo Ut::html($engine->sql_time_format(Ut::text($row['last_visit']))); ?></small></td>
					</tr>
				<?php endforeach; ?>
			<?php else: ?>
				<tr><td colspan="14"><br><em><?php echo $engine->_t('UsersNoMatching'); ?></em></td></tr>
			<?php endif; ?>
			</tbody>
		</table>
		<?php
		$engine->print_pagination($pagination);
		echo $control_buttons;
		echo $engine->form_close();
	}

	/* ============================ UI fragments ========================== */

	private static function render_language_options(Wacko $engine, string $current): void
	{
		$langs     = (array) $engine->http->available_languages();
		$default   = (string) $engine->db->language;

		foreach ($langs as $lang)
		{
			$selected = ($current !== '' ? $current : $default) === $lang ? ' selected' : '';
			echo '<option value="' . Ut::html($lang) . '"' . $selected . '>'
				. Ut::html($engine->language_name($lang))
				. ' (' . Ut::html($lang) . ')'
				. '</option>' . "\n";
		}
	}
}

/* ============================== dispatcher ============================ */

function admin_user_users(Wacko $engine, string $module): void
{
	UserUsersAdmin::handle($engine, $module);
}
