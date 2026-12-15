<?php

if (!defined('IN_WACKO'))
{
	exit('No direct script access allowed');
}

// Import the PHPMailer class into the global namespace
use PHPMailer\ {
	PHPMailer\PHPMailer,
	PHPMailer\Exception
};

class Email
{
	// VARIABLES

	/**
	 * The engine of the wiki, when the mailer runs inside a web request.
	 */
	public ?Wacko $engine = null;

	/**
	 * The configuration of the mailer. A CLI worker has no engine or session.
	 */
	private MailConfiguration $settings;

	/**
	 * The time in seconds that the mail server has to answer.
	 *
	 * The mail of the wiki is sent while the request of the visitor runs:
	 * a mail server that does not answer must not stall the wiki. The
	 * default of the mailer is five minutes, the wiki gives the server a
	 * few seconds only.
	 */
	public int $timeout = 10;

	// CONSTRUCTOR

	/**
	 * @param Wacko|Settings	$engine	The engine of the wiki or its configuration.
	 */
	function __construct(Wacko|Settings &$engine)
	{
		if ($engine instanceof Wacko)
		{
			$this->engine = & $engine;
			$this->settings = & $engine->db;
			$this->engine->load_translation($this->settings->language);
		}
		else
		{
			$this->settings = & $engine;
		}
	}

	// MAILER
	//
	// $email_to			- recipient address
	// $name_to				- recipient name
	// $subject, $message	- self-explaining
	// $email_from			- place specific address into the 'From:' field
	// $xtra_headers		- (array) insert additional mail headers

	/**
	 * Send a mail to a recipient.
	 *
	 * @param string				$email_to		The address of the recipient.
	 * @param string				$name_to		The name of the recipient.
	 * @param string				$subject		The subject of the mail.
	 * @param string				$body			The text of the mail.
	 * @param string|null			$email_from	The address that the mail comes from.
	 * @param array<string, string>	$xtra_headers	The headers of the mail.
	 */
	function send_mail(string $email_to, string $name_to, string $subject, string $body, ?string $email_from = '', array $xtra_headers = []): void
	{
		if (!$this->settings->enable_email || ( !$email_to || !$subject || !$body) )
		{
			return;
		}

		if (!$email_from)
		{
			$email_from = $this->settings->get_string('noreply_email');
		}

		$name_from		= $this->settings->get_string('email_from');

		// use PHPMailer class
		$this->php_mailer($email_to, $name_to, $email_from, $name_from, $subject, $body, $xtra_headers);
	}

	/**
	 * Set the mailer up for the way the wiki sends its mail.
	 *
	 * @param PHPMailer	$mail	The mailer of the wiki.
	 */
	protected function setup_mailer(PHPMailer $mail): void
	{
		$mail->setLanguage($this->settings->language, 'language/');

		// Select the method to send mail
		switch ($this->settings->get_string('phpmailer_method'))
		{
			case 'mail':
				$mail->isMail();
				break;

			case 'sendmail':
				$mail->isSendmail();
				break;

			case 'smtp':
				$mail->isSMTP();

				// SMTP collection is always kept alive
				# $mail->SMTPKeepAlive = true;

				// Enable SMTP debugging
				// 0 = off (for production use)
				// 1 = client messages
				// 2 = client and server messages
				# $mail->SMTPDebug	= 2;	// enables SMTP debug information (for testing)

				// The mail server must not hold the request of the visitor:
				// the connection to the server is given a short time to
				// answer. A server that does not answer must not stall the
				// page of the visitor.
				$mail->Timeout = $this->timeout;

				$smtp_username = $this->settings->get_string('smtp_username');

				if (!Ut::is_blank($smtp_username))
				{
					// Use SMTP Authentication
					$mail->SMTPAuth = true;
					$mail->Username = $smtp_username;
					$mail->Password = $this->settings->get_string('smtp_password');
				}

				$smtp_connection_mode = $this->settings->get_string('smtp_connection_mode');

				if (!Ut::is_blank($smtp_connection_mode))
				{
					$mail->SMTPSecure = $smtp_connection_mode;
				}

				if ($this->settings->get_int('smtp_auto_tls'))
				{
					$mail->SMTPAutoTLS = true;
				}

				$mail->Port = $this->settings->get_int('smtp_port');
				$mail->Host = $this->settings->get_string('smtp_host');		// SMTP server

				break;
		}
	}

	/**
	 * Hand the mail to the mail server.
	 *
	 * The method is a seam: the tests of the wiki do not send a mail, they
	 * make the mailer fail and look at what the wiki does with the failure.
	 *
	 * @param PHPMailer	$mail	The mailer of the wiki.
	 */
	protected function deliver_to_server(PHPMailer $mail): void
	{
		$mail->send();
	}

	/**
	 * Hand the mail to the mail server.
	 *
	 * @param string						$email_to		The address of the recipient.
	 * @param string						$name_to		The name of the recipient.
	 * @param string						$email_from	The address that the mail comes from.
	 * @param string						$name_from	The name that the mail comes from.
	 * @param string						$subject		The subject of the mail.
	 * @param string						$body			The text of the mail.
	 * @param array<string, string>|string	$xtra_headers	The headers of the mail.
	 */
	function php_mailer(string $email_to, string $name_to, string $email_from, string $name_from, string $subject, string $body, array|string $xtra_headers = ''): bool
	{
		$mail = new PHPMailer(true); // the true param means it will throw exceptions on errors, which we need to catch

		$this->setup_mailer($mail);

		try
		{
			$mail->addCustomHeader('X-Wacko: ' . $this->settings->base_url);
			$mail->addCustomHeader('Auto-Submitted: auto-generated');	// RFC3834
			$mail->addCustomHeader('X-Auto-Response-Suppress: All');	// Microsoft Exchange

			$abuse_email = $this->settings->get_string('abuse_email');

			if (!empty($abuse_email))
			{
				$mail->Sender		= $abuse_email;	// 'return-path' header
			}

			# $mail->addReplyTo('name@example.com', 'First Last');		//
			$mail->setFrom($email_from, $name_from);
			$mail->addAddress($email_to, $name_to);
			# $mail->addBCC($email_to, $name_to);

			$mail->isHTML(false);										// set email format to plain
			$mail->ContentType	= 'text/plain';
			$mail->WordWrap		= 80;
			$mail->Priority		= $this->settings->get_int('email_priority');	// Urgent = 1, Not Urgent = 5, Disable = 0
			$mail->CharSet		= 'utf-8';

			$mail->Subject		= $subject;
			$mail->Body			= $body;

			if (is_array($xtra_headers))
			{
				foreach ($xtra_headers as $key => $value)
				{
					if (!strcasecmp($key, 'Message-ID'))
					{
						$mail->MessageID = $value;
					}
					else
					{
						$mail->addCustomHeader( "$key: $value" );
					}
				}
			}

			$this->deliver_to_server($mail);

			$send_ok = true;
		}

		catch (Exception $e)
		{
			// The mail server could not be reached: the request of the visitor
			// goes on, the error goes into the log of the server. The error
			// message of the mailer must not become a part of the page.
			error_log('[Mail] Unable to send the mail: ' . $e->getMessage());
			$send_ok = false;
		}

		return $send_ok;
	}

}
