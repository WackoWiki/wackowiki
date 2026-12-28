<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	Messages settings									##
##########################################################

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['massemail'] = [
		'order'	=> 700,
		'cat'	=> 'messages',
		'status'=> !RECOVERY_MODE,
	];

##########################################################

function admin_massemail(Wacko $engine, string $module): void
{
	$prefix		= $engine->prefix;
?>
	<h1><?php echo Ut::text($engine->_t_set($module)['title'] ?? ''); ?></h1>
	<br>
	<p>
		<?php echo $engine->_t('MassemailInfo');?>
	</p>
	<br>
	<?php
	$action			= $_POST['_action'] ?? null;
	$mail_subject	= Ut::text($_POST['mail_subject'] ?? '');
	$mail_body		= Ut::text($_POST['mail_body'] ?? '');

	// send massmail
	if ($action == 'massemail')
	{
		$group_id		= Ut::integer($_POST['group_id'] ?? 0);
		$user_ids		= [];

		if (isset($_POST['user_id']))
		{
			foreach ((array) $_POST['user_id'] as $user_id)
			{
				$user_id = Ut::integer($user_id);

				// The list of the users holds a placeholder without a
				// user: the placeholder is not a recipient.
				if ($user_id > 0 && !in_array($user_id, $user_ids, true))
				{
					$user_ids[] = $user_id;
				}
			}
		}

		// The message goes to the users of a group and to the users that
		// the administrator has chosen: without a recipient there is
		// nobody to write to.
		if (!$group_id && !$user_ids)
		{
			$engine->set_message($engine->_t('NoEmailRecipient'), 'error');
			$engine->http->redirect($engine->href());
		}

		if (empty($mail_subject))
		{
			$engine->set_message($engine->_t('NoEmailSubject'), 'error');
			$engine->http->redirect($engine->href());
		}
		else if (empty($mail_body))
		{
			$engine->set_message($engine->_t('NoEmailMessage'), 'error');
			$engine->http->redirect($engine->href());
		}

		//  remove all markup before sending
		$mail_body = strip_tags ($mail_body);

		// The list of the recipients: the list must name only the group
		// and the users that the administrator has chosen. A user that
		// belongs to no group is a recipient too when the administrator
		// has chosen him.
		$conditions = [];

		if ($group_id)
		{
			$conditions[] = 'gm.group_id = ' . (int) $group_id;
		}

		if ($user_ids)
		{
			$conditions[] = 'u.user_id IN (' . $engine->ids_string($user_ids) . ')';
		}

		$members = $engine->db->load_all(
			'SELECT DISTINCT
				u.user_id,
				u.user_name,
				u.email,
				us.user_lang,
				u.enabled,
				u.email_confirm,
				us.allow_massemail
			FROM
				' . $prefix . 'user u
					INNER JOIN ' . $prefix . 'user_setting us
						ON (u.user_id = us.user_id)
					' . ($group_id
						? 'INNER JOIN ' . $prefix . 'usergroup_member gm
							ON (u.user_id = gm.user_id)
						'
						: '') .
			'WHERE
				u.account_type = 0
					AND (' . implode(' OR ', $conditions) . ')',
				true);

		if ($members)
		{
			$campaign_id = hash('sha256', $mail_subject . "\0" . $mail_body);

			foreach ($members as $user)
			{
				if ($engine->db->enable_email
					&& $engine->db->enable_email_notification
					&& $user['enabled']
					&& $user['email_confirm'] == ''
					&& $user['allow_massemail'])
				{
					$subject	= $mail_subject;
					$body		= $mail_body . "\n";

					$engine->send_user_message($user, $subject, $body, [], MailKind::MASS_MAIL, [
						'dedupe_key' => 'massemail:' . $campaign_id,
						'context' => ['producer' => 'admin_massemail', 'campaign_id' => $campaign_id],
					]);
				}
			}

			$engine->log(2, 'Massemail send: ' . $mail_subject . ' to group / user ' . $group_id);
			$engine->set_message($engine->_t($engine->db->mail_queue_enabled ? 'MassemailQueued' : 'MassemailSend') . ': ' . $mail_subject, 'success');

			$engine->http->redirect($engine->href());
		}
		else
		{
			// The recipients that the administrator has chosen match no
			// user of the wiki: the administrator has to know it.
			$engine->set_message($engine->_t('NoMatchingUser'), 'error');
			$engine->http->redirect($engine->href());
		}
	}

	$available_groups = $engine->db->load_all(
		'SELECT group_id, group_name ' .
		'FROM ' . $prefix . 'usergroup ' .
		'WHERE active = 1 ' .
		'ORDER BY group_name', true);

	# Ut::debug_print_r($available_users);

	echo $engine->form_open('massemail');
?>
	<table class="setting formation">
		<colgroup>
			<col span="1">
			<col span="1">
		</colgroup>
		<tr>
			<th colspan="2"><?php echo $engine->_t('SysMsgSection');?></th>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<label for="user_id"><strong><?php echo $engine->_t('SendToUser'); ?></strong><br>
					<small><?php echo $engine->_t('SendToUserInfo');?></small></label>
			</td>
			<td>
				<select id="user_id" name="user_id[]" multiple size="8">
					<option value="">[<?php echo $engine->_t('NoUser');?>]</option>
<?php
			$users = $engine->db->load_all(
				'SELECT u.user_id, u.user_name, u.email_confirm, us.user_lang, us.allow_massemail ' .
				'FROM ' . $prefix . 'user u ' .
					'INNER JOIN ' . $prefix . 'user_setting us ON (u.user_id = us.user_id) ' .
				'WHERE u.enabled = 1 ' .
					"AND u.email_confirm = '' " .
					'AND us.allow_massemail <> 0 ' .
				'ORDER BY u.user_name');

			if ($users)
			{
				foreach ($users as $user)
				{
					echo '<option value="' . Ut::integer($user['user_id'] ?? 0) . '">' . Ut::html(Ut::text($user['user_name'] ?? '')) . "</option>\n";
				}
			}
?>
				</select>
			</td>
		</tr>
		<tr class="lined">
			<td colspan="2"></td>
		</tr>
<?php
	echo '<tr class="hl-setting">
			<td class="label">
				<label for="group_id"><strong>' . $engine->_t('SendToGroup') . '</strong></label>
			</td>' .
			'<td>
				<select id="group_id" name="group_id">
					<option value="">[' . $engine->_t('NoUserGroup') . ']</option>';

			if ($available_groups)
			{
				foreach ($available_groups as $group)
				{
					echo '<option value="' . Ut::integer($group['group_id'] ?? 0) . '">' . Ut::html(Ut::text($group['group_name'] ?? '')) . "</option>\n";
				}
			}

			echo '</select>';
			?>
				</td>
			</tr>
			<tr class="lined">
				<td colspan="2"></td>
			</tr>
			<tr class="hl-setting">
				<td class="label">
					<label for="mail_subject"><strong><?php echo $engine->_t('MessageSubject'); ?></strong><br>
					<small><?php echo $engine->_t('MessageSubjectInfo');?></small></label></td>
				</td>
				<td>
					<input type="text" id="mail_subject" name="mail_subject" value="<?php echo Ut::html($mail_subject); ?>" size="60" maxlength="200"  required>
				</td>
			</tr>
			<tr class="lined">
				<td colspan="2"></td>
			</tr>
			<tr class="hl-setting">
				<td class="label"><label for="mail_body"><strong><?php echo $engine->_t('YourMessage');?></strong><br>
					<small><?php echo $engine->_t('YourMessageInfo');?></small></label></td>
				<td><textarea style="width:500px; height:200px;" id="mail_body" name="mail_body" required><?php echo Ut::html($mail_body);?></textarea></td>
			</tr>
		</table>
		<br>
		<div class="center">
			<button type="submit" id="submit"><?php echo $engine->_t('SendButton');?></button>
			<button type="reset" id="button"><?php echo $engine->_t('ResetButton');?></button>
		</div>
<?php
	echo $engine->form_close();
}
