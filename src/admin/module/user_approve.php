<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	Approve Users										##
##########################################################

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['user_approve'] = [
		'order'	=> 400,
		'cat'	=> 'users',
		'status'=> !RECOVERY_MODE,
	];

##########################################################

/**
 * Normalize the selected account identifiers of a request.
 *
 * @return list<int>
 */
function admin_user_approve_ids(mixed $values): array
{
	if (!is_array($values))
	{
		return [];
	}

	$ids = [];

	foreach ($values as $value)
	{
		$id = Ut::integer($value);

		if ($id > 0 && !in_array($id, $ids, true))
		{
			$ids[] = $id;
		}
	}

	return $ids;
}

function admin_user_approve(Wacko $engine, string $module): void
{
	$where			= '';
	$order			= '';
	$signup_time	= '';
	$error			= '';
	$prefix			= $engine->prefix;
?>
	<h1><?php echo Ut::text($engine->_t_set($module)['title'] ?? ''); ?></h1>
	<br>
	<p>
		<?php echo $engine->_t('UserApproveInfo'); ?>
	</p>
	<br>
<?php

	// IDs PROCESSING (COMMON PROCEDURES)
	$set = [];

	// pass previously selected items
	$request_ids = $_REQUEST['ids'] ?? null;

	if (is_string($request_ids))
	{
		$set = admin_user_approve_ids(explode('-', $request_ids));
	}

	// keep currently selected list items
	$post_ids = $_POST['id'] ?? null;

	if (is_array($post_ids))
	{
		foreach (admin_user_approve_ids($post_ids) as $id)
		{
			if (!in_array($id, $set, true))
			{
				$set[] = $id;
			}
		}
	}

	// save user ids for later operations (correct if needed)
	if (isset($_POST['set']))
	{
		$set = is_array($post_ids) ? admin_user_approve_ids($post_ids) : [];
	}
	// reset user ids
	else if (isset($_POST['reset']))
	{
		$set = [];
	}

	/////////////////////////////////////////////
	//   list change/update
	/////////////////////////////////////////////

	$user_id		= Ut::integer($_REQUEST['user_id'] ?? '');
	$account_status	= Ut::integer($_GET['account_status'] ?? -1);
	$_order			= Ut::text($_GET['order'] ?? '');

	// get user
	if (isset($_GET['user_id']) || isset($_POST['user_id']))
	{
		$user = $engine->db->load_single(
			'SELECT u.user_name, u.real_name, u.email, s.theme, s.user_lang, u.enabled, u.account_status ' .
			'FROM ' . $prefix . 'user u ' .
				'LEFT JOIN ' . $prefix . 'user_setting s ON (u.user_id = s.user_id) ' .
			'WHERE u.user_id = ' . (int) $user_id . ' ' .
				'AND u.account_type = 0 ' .
			'LIMIT 1');
	}

	// approve user
	// The account of the request is the account that the administrator
	// has chosen in the list of the pending registrations.
	$approve_id = isset($_GET['approve']) ? Ut::integer($_GET['user_id'] ?? '') : 0;
	$approve_action = Ut::integer($_GET['approve'] ?? 0);

	if ($approve_id)
	{
		$user = $engine->db->load_single(
			'SELECT u.user_id, u.user_name, u.real_name, u.email, s.theme, s.user_lang, u.enabled, u.account_status ' .
			'FROM ' . $prefix . 'user u ' .
				'LEFT JOIN ' . $prefix . 'user_setting s ON (u.user_id = s.user_id) ' .
			'WHERE u.user_id = ' . (int) $approve_id . ' ' .
				'AND u.account_type = 0 ' .
			'LIMIT 1');

		// The account may be gone: the request of the administrator may
		// name an account that the wiki does not know.
		if (!$user)
		{
			$engine->show_message($engine->_t('NoMatchingUser'), 'error');
		}
		else if ($approve_action == 1)
		{
			// approved registration
			$engine->approve_user($user, false);
			$user_name = Ut::text($user['user_name'] ?? '');
			$user_lang = Ut::text($user['user_lang'] ?? '');
			$engine->add_user_page($user_name, $user_lang);

			$engine->show_message($engine->_t('RegistrationApproved'));
			$engine->log(4, Ut::perc_replace($engine->_t('LogUserApproved', SYSTEM_LANG), $user_name));
		}
		else if ($approve_action == 2)
		{
			// deny registration
			$engine->set_account_status($approve_id, 2);

			$engine->show_message($engine->_t('RegistrationDenied'));
			$engine->log(4, Ut::perc_replace($engine->_t('LogUserBlocked', SYSTEM_LANG), $user['user_name']));
		}
	}
	// approve or deny the selected users
	else if (isset($_POST['approve']))
	{
		// The administrator has to choose the accounts: without a choice
		// there is nothing to approve.
		// The list of the chosen accounts holds the ids of the accounts
		// that the administrator has marked: the list is empty when the
		// choice is empty.
		$chosen_accounts	= array_filter($set);

		if (!$chosen_accounts)
		{
			if (!$user_id)
			{
				$error = $engine->_t('ApproveNotExists');
				$engine->show_message($error);
			}
		}

		if (!$error)
		{
			if ($user_id)
			{
				$set[]	= (int) $user_id;
				$set	= array_unique($set);
			}

			foreach ($set as $user_id)
			{
				if ((int) $user_id)
				{
					$user = $engine->db->load_single(
						'SELECT u.user_id, u.user_name, u.real_name, u.email, s.theme, s.user_lang, u.enabled, u.account_status ' .
						'FROM ' . $prefix . 'user u ' .
							'LEFT JOIN ' . $prefix . 'user_setting s ON (u.user_id = s.user_id) ' .
						'WHERE u.user_id = ' . (int) $user_id . ' ' .
							'AND u.account_type = 0 ' .
						'LIMIT 1');

					if (!$user)
					{
						continue;
					}

					if ($_POST['approve'] == 2)
					{
						// deny registration
						$engine->set_account_status($user_id, 2);

						$engine->show_message($engine->_t('RegistrationDenied'));
						$engine->log(4, Ut::perc_replace($engine->_t('LogUserBlocked', SYSTEM_LANG), $user['user_name']));
					}
					else
					{
						// approved registration
						$engine->approve_user($user, false);
						$user_name = Ut::text($user['user_name'] ?? '');
						$user_lang = Ut::text($user['user_lang'] ?? '');
						$engine->add_user_page($user_name, $user_lang);

						$engine->show_message($engine->_t('RegistrationApproved'));
						$engine->log(4, Ut::perc_replace($engine->_t('LogUserApproved', SYSTEM_LANG), $user_name));
					}
				}
			}

			$set = [];
		}
	}

	// manage, approving or denying users

	// defining WHERE and ORDER clauses
	$order = match($_order) {
		'signup_asc'			=> 'u.signup_time ASC ',
		'signup_desc'			=> 'u.signup_time DESC ',
		'user_asc'				=> 'u.user_name ASC ',
		'user_desc'				=> 'u.user_name DESC ',
		default					=> 'u.user_id DESC ',
	};

	// set signuptime ordering
	$signup_time = match($_order) {
		'signup_asc'			=> 'signup_desc',
		default					=> 'signup_asc',
	};

	// set user_name ordering
	$order_user = match($_order) {
		'user_asc'				=> 'user_desc',
		default					=> 'user_asc',
	};

	// filter by account_status
	if ($account_status != -1)
	{
		$where			= 'WHERE u.account_status = ' . (int) $account_status . ' ';
	}
	else
	{
		$where			= 'WHERE u.account_status = 1 ';
	}

	$user_search = Ut::text($_GET['user'] ?? '');

	if ($user_search !== '' && mb_strlen($user_search) > 2)
	{
		$where			.= 'AND u.user_name LIKE ' . $engine->db->q('%' . $user_search . '%') . ' ';
	}

	// filter by lang
	$user_lang = Ut::text($_GET['user_lang'] ?? '');

	if ($user_lang !== '')
	{
		$where			.= 'AND s.user_lang = ' . $engine->db->q($user_lang) . ' ';
	}

	// entries to display
	$limit = 100;

	$status = $engine->_t_set('AccountStatusArray');

	// collecting data
	// The count has to see the same rows as the list below it: the
	// accounts of the system are not users of the wiki.
	$count = $engine->db->load_single(
		'SELECT COUNT(user_name) AS n ' .
		'FROM ' . $prefix . 'user u ' .
			'LEFT JOIN ' . $prefix . 'user_setting s ON (u.user_id = s.user_id) ' .
		$where .
			'AND u.account_type = 0 ' .
			'AND u.user_name <> ' . $engine->db->q($engine->db->admin_name) . ' '
		);

	$order_pagination	= !empty($_order) ? ['order' => Ut::html($_order)] : [];

	$pagination			= $engine->pagination(Ut::integer($count['n'] ?? 0), $limit, 'p', ['mode' => $module] + $order_pagination  + ['account_status' => $account_status], '', 'admin.php');

	$users = $engine->db->load_all(
		'SELECT u.user_id, u.user_name, u.email, u.user_ip, u.signup_time, u.enabled, u.account_status, s.user_lang ' .
		'FROM ' . $prefix . 'user u ' .
			'LEFT JOIN ' . $prefix . 'user_setting s ON (u.user_id = s.user_id) ' .
		$where .
			'AND u.account_type = 0 ' .
			'AND u.user_name <> ' . $engine->db->q($engine->db->admin_name) . ' ' .
		'ORDER BY ' . $order .
		$pagination['limit']);

	// count records by status
	$account_stati = $engine->db->load_all(
		'SELECT account_status, COUNT(account_status) AS n
		FROM ' . $prefix . 'user
		WHERE account_type = 0
			AND user_name <> ' . $engine->db->q($engine->db->admin_name) . '
		GROUP BY account_status');

	// set default status count
	$status_count['0'] = 0; // approved
	$status_count['1'] = 0; // pending
	$status_count['2'] = 0; // denied

	foreach ($account_stati as $_status)
	{
		$status_id = Ut::integer($_status['account_status'] ?? -1);

		if ($status_id >= 0 && $status_id < 3)
		{
			$status_count[$status_id] = Ut::integer($_status['n'] ?? 0);
		}
	}

	// user filter form
	$search =			$engine->form_open('search_user', ['form_method' => 'get']) .
						'<input type="hidden" name="mode" value="' . $module . '">' .  // required to pass mode module via GET
						'<input type="hidden" name="account_status" value="' . $account_status . '">' .
						$engine->_t('UsersSearch') . ': </td><td>' .
						'<input type="search" name="user" maxchars="40" size="30" value="' . Ut::html($user_search) . '"> ' .
						'<button type="submit" id="submit">' . $engine->_t('SearchButton') . '</button> ' .
						$engine->form_close();
	$filter_status =	'<p class="right">' .
						(($account_status == 1 || $account_status == -1)
							? '<span class="active">' . $engine->_t('Pending') . '</span>'
							: '<a href="' . $engine->href('', '', ['account_status' => 1]) . '">' . $engine->_t('Pending') . '</a>' ) . ' (' . $status_count['1'] . ')' .
						($account_status === 0
							? ' | <span class="active">' . $engine->_t('Approved') . '</span>'
							: ' | <a href="' . $engine->href('', '', ['account_status' => 0]) . '">' . $engine->_t('Approved') . '</a>') . ' (' . $status_count['0'] . ')' .
						($account_status == 2
							? ' | <span class="active">' . $engine->_t('Denied') . '</span>'
							: ' | <a href="' . $engine->href('', '', ['account_status' => 2]) . '">' . $engine->_t('Denied') . '</a>') . ' (' . $status_count['2'] . ')' .
						'</p>';

	echo '<span class="right">' . $search . '</span><br>';
	echo $filter_status;

	$approve_icon	= '<img src="' . $engine->db->base_path . Ut::file_path(IMAGE_DIR, 'spacer.png') . '" title="' . $engine->_t('Approve') . '" alt="' . $engine->_t('Approve') . '" class="btn-approve">';
	$deny_icon		= '<img src="' . $engine->db->base_path . Ut::file_path(IMAGE_DIR, 'spacer.png') . '" title="' . $engine->_t('Deny') . '" alt="' . $engine->_t('Deny') . '" class="btn-deny">';

	# echo $control_buttons;
	echo '<br>';

	$engine->print_pagination($pagination);
?>
	<table class="approve formation listcenter lined">
		<colgroup>
			<col span="1">
			<col span="1">
			<col span="1">
			<col span="1">
			<col span="1">
			<col span="1">
			<col span="1">
			<col span="1">
			<col span="1">
		</colgroup>
		<thead>
			<tr>
				<th>ID</th>
				<th><a href="<?php echo $engine->href('', '', ['order' => $order_user, 'account_status' => $account_status]); ?>"><?php echo $engine->_t('UserName'); ?></a></th>
				<th><?php echo $engine->_t('Email'); ?></th>
				<th><?php echo $engine->_t('UserIP'); ?></th>
				<th><?php echo $engine->_t('Language'); ?></th>
				<th><a href="<?php echo $engine->href('', '', ['order' => $signup_time, 'account_status' => $account_status]); ?>"><?php echo $engine->_t('UserSignuptime'); ?></a></th>
				<th><?php echo $engine->_t('Enabled'); ?></th>
				<th><?php echo $engine->_t('AccountStatus'); ?></th>
				<th><?php echo $engine->_t('UserActions'); ?></th>
			</tr>
		</thead>
		<tbody>
<?php
	if ($users)
	{
		foreach ($users as $row)
		{
			$row_user_id = Ut::integer($row['user_id'] ?? 0);
			$row_user_name = Ut::text($row['user_name'] ?? '');
			$row_email = Ut::text($row['email'] ?? '');
			$row_user_ip = Ut::text($row['user_ip'] ?? '');
			$row_user_lang = Ut::text($row['user_lang'] ?? '');
			$row_signup_time = Ut::text($row['signup_time'] ?? '');
			$row_enabled = Ut::integer($row['enabled'] ?? 0);
			$row_account_status = Ut::integer($row['account_status'] ?? 0);
			$row_status = Ut::text($status[$row_account_status] ?? '');

			echo
			'<tr>' . "\n" .
				'<td>' . $row_user_id . '</td>' .
				'<td><strong><a href="' . $engine->href('', '', ['mode' => 'user_users', 'user_id' => $row_user_id]) . '">' . $row_user_name . '</a></strong></td>' .
				'<td>' . $row_email . '</td>' .
				'<td>' . $row_user_ip . '</td>' .
				'<td><small><a href="' . $engine->href('', '', ['user_lang' => $row_user_lang, 'account_status' => $account_status]) . '">' . $row_user_lang . '</a></small></td>' .
				'<td><small>' . $engine->sql_time_format($row_signup_time) . '</small></td>' .
				'<td>' . $row_enabled . '</td>' .
				'<td><a href="' . $engine->href('', '', ['account_status' => $row_account_status]) . '">' . $row_status . '</a></td>' .
				'<td>' .
					(($account_status > 0) || $account_status == -1
						? '<a href="' . $engine->href('', '', ['approve' => 1, 'user_id' => $row_user_id]) . '">' . $approve_icon . $engine->_t('Approve') . '</a>'
						: '') .
					(($account_status < 2)
						? '<a href="' . $engine->href('', '', ['approve' => 2, 'user_id' => $row_user_id]) . '">' . $deny_icon . $engine->_t('Deny') . '</a>'
						: '') .
				'</td>' .
			'</tr>';
		}
	}
	else
	{
		echo '<tr><td colspan="9"><br><em>' . $engine->_t('NoMatchingUser') . '</em></td></tr>';
	}
?>
		</tbody>
	</table>
<?php
	$engine->print_pagination($pagination);
}
