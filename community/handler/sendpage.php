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

if (!$this->page)
{
	$this->http->redirect($this->href());
}

if ($this->has_access('write'))
{
	if (!empty($_POST['email']))
	{
		$email_to = is_string($_POST['email']) ? $_POST['email'] : '';

		if (!$this->validate_email_address($email_to))
		{
			$tpl->message = $this->show_message($this->_t('NotAEmail'), 'error', false);
		}
		else
		{
			$subject	= Ut::text($this->page['title'] ?? '');
			$user		= $this->get_user();
			$message	=
							$this->_t('EmailSubject') . Ut::text($user['user_name'] ?? '') . ' - ' . /* $user['email']  .*/ "\n\n" .

							$this->href('', $this->tag, [], false, '', true, true, true) . "\n\n" .
							$subject . "\n" .
							"----------------------------------------------------------------------\n\n" .
							Ut::amp_decode(Ut::text($this->page['body'] ?? '')) . "\n\n" .
							"----------------------------------------------------------------------\n\n" .

							$this->_t('EmailDoNotReply') . "\n\n" .
							$this->db->site_name . "\n" .
							$this->db->base_url;

			$mail = new MailMessage(
				kind: MailKind::GENERIC,
				email_to: $email_to,
				name_to: $email_to,
				subject: $subject,
				body: $message,
				page_id: Ut::integer($this->page['page_id'] ?? 0),
				object_id: Ut::integer($this->page['page_id'] ?? 0),
				revision_id: Ut::integer($this->page['version_id'] ?? 0),
				context: ['producer' => 'community_sendpage'],
			);
			$this->send_mail_message($mail);

			$this->set_message($this->_t('SendPage'));

			$this->http->redirect($this->href());
		}
	}
	else
	{
		#$tpl->data = $this->format($this->page['body'], 'wiki');
		$tpl->data = $this->format(Ut::text($this->page['body'] ?? ''), 'source'); // -> [ ' data | pre ' ]
	}
}
else
{
	$this->http->redirect($this->href());
}
