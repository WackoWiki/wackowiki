<?php

if (!defined('IN_WACKO'))
{
	exit('No direct script access allowed');
}

// WackoWiki-GPG INTEGRATION CLASS

// ToDo:
//	nothing currently

/*

########################################################
##          WackoWiki-GPG integration class           ##
########################################################

	NOTE: PHP 5.1.2 and GnuPG 1.4 or later required!

*/

class GPG
{
	// the name of the file of the status codes of gpg
	public const STATUS_NAME		= 'gpg_status';
	// the name of the file of the errors of gpg
	public const STDERR_NAME		= 'gpg_stderr';
	// the name of the temporary keyring of the session
	public const TEMP_RING_NAME	= 'gpg_temp_ring';
	// the beginning of the line of a status code of gpg
	public const STATUS_LINE		= '[GNUPG:]';
	// the message of the wiki when gpg fails without a message of its own
	public const GENERAL_ERROR	= 'WackoWiki-GPG: general error.';
	// the oldest version of gpg that the integration supports
	public const VERSION_MIN		= '1.4';

	// VARIABLES
	public Wacko $engine;
	public ?string $UID			= null;		// pubkey user ID
	public ?string $key_id		= null;		// pubkey ID
	public ?string $finger		= null;		// pubkey fingerprint
	public string $secret		= '';		// secret protection value
	public string $context		= '';		// keyring context
	public string $override		= '';		// override global command line and config parameters
	public string $baseurl		= '';		// server ip with a proper protocol
	public string $homedir		= '';		// gpg homedir
	public string $tempdir		= '';		// temporary data dir
	public string $sessdir		= '';		// user session dir
	public string $stfile		= '';		// gpg status file
	public string $srfile		= '';		// gpg stderr file
	public string $sid			= '';		// session id
	public string $wrapper		= '';		// the script of the CGI wrapper of gpg

	// CONSTRUCTOR
	public function __construct(Wacko &$engine)
	{
		// defining main object properties
		$this->engine	= $engine;
		$this->secret	= hash('sha1', (string) $this->engine->db->system_seed . 'GPG_SECRET');
		$this->baseurl	= "https://" . Ut::text($_SERVER['SERVER_NAME'] ?? '') . "/";
		$this->homedir	= rtrim($this->engine->db->get_string('gpg_home'), '/');
		$this->tempdir	= rtrim($this->engine->db->get_string('gpg_temp'), '/');
		$this->wrapper	= trim($this->engine->db->get_string('gpg_wrapper'), '/');
		$this->sid		= (string) $engine->sess->id();
		$this->sessdir	= $this->tempdir . '/' . $this->sid;
		$this->stfile	= $this->sessdir . '/' . self::STATUS_NAME;
		$this->srfile	= $this->sessdir . '/' . self::STDERR_NAME;

		// creating user session directory
		if (false === mkdir($this->sessdir))
		{
			die('WackoWiki-GPG: unable to create user session directory.');
		}
		else
		{
			// creating session files and setting appropriate privileges
			$file = @fopen($this->stfile, 'w');

			if ($file !== false)
			{
				fclose($file);
			}

			$file = @fopen($this->srfile, 'w');

			if ($file !== false)
			{
				fclose($file);
			}

			chmod($this->sessdir, 0777);
			chmod($this->stfile, 0777);
			chmod($this->srfile, 0777);
		}
	}

	########################################################
	##                   Common functions                 ##
	########################################################

	// call wackowiki-gpg wrapper: executes gpg with passed
	// command line parameters and returns STDOUT. status codes
	// and STDERR are written into the out files and can be
	// processed later.
	//	$request	- additional gpg command line parameters
	//				  (except homedir and status-file)
	//	$method		- passing method: post or get (default)
	//	$input		- any data that is needed to be passed to
	//				  gpg in STDIN for processing (with
	//				  $method = 'post' only)
	public function call(string $request, string $method = 'get', string $input = ''): string
	{
		// defining http method
		if ($method != 'get' && $method != 'post')
		{
			$method = 'get';
		}

		// preparing stdin data
		if ($method != 'post')
		{
			$input = '';
		}
		else
		{
			$input = base64_encode($input);
		}

		// preparing http request
		$request = [
			'http' => [
				'method'	=> $method,
				'header'	=> ( $method == 'post' ? 'Content-type: application/x-www-form-urlencoded' : '' ),
				'content'	=> http_build_query([
					'pv' => $this->secret,		// protection value
					'hd' => $this->homedir,		// homedir
					'sf' => $this->stfile,		// status-file
					'sr' => $this->srfile,		// stderr
					'cl' => $this->override . ' ' . $request,	// command line params
					'st' => $input				// stdin data
				]) // end of content array
			] // end of http array
		]; // end of request array

		$context	= stream_context_create($request);
		$script		= fopen("{$this->baseurl}{$this->wrapper}", 'r', false, $context);

		if (!$script)
		{
			die('WackoWiki-GPG: unable to open CGI wrapper.');
		}
		else
		{
			$result = '';

			// reading output till the end
			while (false === feof($script))
			{
				$result .= (string) fgets($script, 1024);
			}

			fclose($script);

			// here is what gpg has returned
			return str_replace("\r", '', trim($result));
		}
	}

	// sanitize user input string and prepare it for
	// use in gpg command line variables. we don't want
	// to allow arbitrary commands execution, right?
	public function prepare_input(string $str, int $len = 255): string
	{
		$str = trim(html_entity_decode($str, ENT_COMPAT | ENT_HTML5, HTML_ENTITIES_CHARSET), ' -');

		if (!$str)
		{
			return '';
		}
		else if (strpos($str, "\n"))
		{
			return '';
		}
		else if ($sp = strpos($str, ' '))
		{
			$str = substr($str, 0, $sp);
		}

		return substr($str, 0, $len);
	}

	// define keyring context. empty value means default keyring.
	// special 'temp' value means temporary ring being cleared
	// out by the object destructor. anything else is a keyring
	// filename under gpg_home dir (be careful not to point out
	// to any existing file)
	public function set_context(string $new = ''): string
	{
		if ($new == '')
		{
			$this->context = '';
		}
		else if ($new == 'temp')
		{
			$this->context = "--no-default-keyring --keyring {$this->sessdir}/" . self::TEMP_RING_NAME;
		}
		else
		{
			$this->context = "--no-default-keyring --keyring {$this->homedir}/" . $new;
		}

		return $this->context;
	}

	// generate a unique challenge token C as follows:
	//	C = T,P,H(S,U,T,P)
	// where T - unix timestamp, P - procedure ID (see below),
	// S - system secret value, U - user session ID. because
	// we use SID value in MAC calculation, an attacker wishing
	// to replay signed user token needs to somehow intercept
	// a whole user session (not only session vars) and present
	// it along with the other HTTP-POST data. this always poses
	// some risk, so we are putting timestamp in, too (this
	// measure narrows potential vulnerability to replay attack
	// to a more restricted window: see $expiry argument of the
	// next method).
	//
	// $procedure specifies exact operation where challenge-
	// response protocol is utilised. this needs to be some
	// simple identification string. currently defined are:
	//	'upload_pk'		- uploading a key into the user profile
	//	'delete_pk'		- removing a key from the profile
	//	'changepwd'		- changing password for logged-in user
	//	'changemail'	- changing email address
	public function create_token(string $procedure): string
	{
		$time = time();
		// in the clear part we use value separator for better
		// handling in the token validation method (see below).
		// hash context goes as single concatenated string
		return $token = "$time|$procedure\n" . hash('sha1', (string) $this->engine->db->system_seed . $this->sid . $time . $procedure);
	}

	// check whether challenge token is correct and did not
	// expired ($expiry argument in minutes). expiration
	// parameter is used to prevent replay attacks in case
	// user session still didn't expired or an attacker has
	// managed to intercept user session.
	// NB: $token must be passed in the same form as it was
	// produced by create_token() method (e.g. without any pgp
	// boilerplates). signature verification is beyond the
	// scope of this function
	public function validate_token(string $token, string $procedure, int $expiry = 5): bool
	{
		// parsing passed token, checking proper syntax
		$strings = explode("\n", $token);

		if (!isset($strings[1]))
		{
			return false;
		}

		[$token_time, $token_proc] = explode('|', $strings[0]);
		$token_mac = $strings[1];

		// something's wrong with the input
		if (!$token_time || !$token_proc || !$token_mac)
		{
			return false;
		}

		// recalculating MAC
		$new_mac = hash('sha1', (string) $this->engine->db->system_seed . $this->sid . $token_time . $token_proc);

		// validating conditions. exact order is crucial!
		if ($token_mac !== $new_mac)
		{
			// MAC mismatch
			return false;
		}
		else if ($token_proc !== $procedure)
		{
			// procedure mismatch
			return false;
		}
		else if (time() > ($expiry * 60 + (int) $token_time))
		{
			// token expired
			return false;
		}
		else
		{
			return true;
		}
	}

	// get gpg status codes of the last operation. returns
	// multidimensional array with [GNUPG:] string thrown out
	/**
	 * @return list<list<string>>|false	The status codes of gpg.
	 */
	public function get_status(): array|false
	{
		$statusfile = @fopen($this->stfile, 'r');

		// read status file
		if (!$statusfile)
		{
			return false;
		}
		else
		{
			$statuscodes = '';

			while (false === feof($statusfile))
			{
				$statuscodes .= (string) fread($statusfile, 1024);
			}

			fclose($statusfile);
		}

		if ($statuscodes)
		{
			$len	= strlen(self::STATUS_LINE);
			$rows	= explode("\n", str_replace("\r", '', $statuscodes));
			$matrix	= [];

			foreach ($rows as $row)
			{
				if (substr($row, 0, $len) == self::STATUS_LINE)
				{
					$matrix[] = explode(' ', substr($row, $len));
				}
			}

			return $matrix;
		}
		else
		{
			return false;
		}
	}

	// in debug mode returns gpg STDERR contents (stub string
	// otherwise) of false if no gpg error
	public function get_error(): string|false
	{
		$errorfile = @fopen($this->srfile, 'r');

		// read status file
		if (!$errorfile)
		{
			return false;
		}
		else
		{
			$errorcodes = '';

			while (false === feof($errorfile))
			{
				$errorcodes .= (string) fread($errorfile, 1024);
			}

			fclose($errorfile);
		}

		if ($errorcodes)
		{
			if ($this->engine->db->get_int('gpg_debug'))
			{
				return nl2br("WackoWiki-GPG terminated, error output follows:\n------\n" .
				str_replace("\r", '', $errorcodes));
			}
			else
			{
				return self::GENERAL_ERROR;
			}
		}
		else
		{
			return false;
		}
	}

	// get parseable key details listing. returns multidimensional
	// array with 'tru' (trustdb) values excepted (empty array if
	// selected key is absent).
	/**
	 * @return list<list<string>>|false	The listing of the key.
	 */
	public function get_list(string $key_id = ''): array|false
	{
		$key_id = $this->prepare_input($key_id, 42);

		if (!$key_id)
		{
			$key_id = $this->finger ? '0x' . $this->finger : (string) $this->key_id;
		}

		if (!$key_id)
		{
			return false;
		}

		if ($list = $this->call("{$this->context} --list-public-keys $key_id"))
		{
			$rows = explode("\n", $list);
			$matrix = [];

			foreach ($rows as $row)
			{
				if ($row && !str_starts_with($row, 'tru'))
				{
					$matrix[] = explode(':', $row);
				}
			}

			return $matrix;
		}
		else
		{
			return false;
		}
	}

	// define pubkey-related object properties from gpg status
	// codes ('status') or key listing ('list').
	// $key_id is required only for $source = 'list'
	public function define_key(string $source, string $key_id = ''): bool
	{
		if ($source == 'status')
		{
			$status = $this->get_status();

			if ($status === false)
			{
				return false;
			}

			foreach ($status as $code)
			{
				if ($code[0] == 'IMPORTED')
				{
					$this->key_id = $code[1];
					// recompose primary user ID into a single string
					$temp = $code;
					unset($temp[0], $temp[1]);
					$this->UID = implode(' ', $temp);
				}
				else if ($code[0] == 'IMPORT_OK')
				{
					$this->key_id	= '0x' . substr($code[2], -16);
					$this->finger	= $code[2];
				}
			}

			return true;
		}
		else if ($source == 'list')
		{
			$list = $this->get_list($key_id);

			if ($list === false)
			{
				return false;
			}

			$definedUID = false;

			foreach ($list as $row)
			{
				if ($row[0] == 'pub')
				{
					$this->key_id = '0x' . $row[4];
				}
				else if ($row[0] == 'fpr')
				{
					$this->finger = $row[9];
				}
				else if ($row[0] == 'uid' && !$definedUID)
				{
					$this->UID	= str_replace('\x3a', ':', $row[9]);
					$definedUID	= true;
				}
			}

			return true;
		}

		return false;
	}

	########################################################
	##                  Special functions                 ##
	########################################################

	// check gpg operation and version number. returns one of
	// these error code values:
	//	0 - everything's okay
	//	1 - no output from the cgi backend
	//	2 - no gpg version string returned
	//	3 - gpg detected but of an older version than is required
	public function self_check(): int
	{
		if ($gpg = $this->call('--list-config'))
		{
			$gpg = explode("\n", $gpg);
			$sub = explode(':', $gpg[0]);

			// no gpg version string in the wrapper output
			if ($sub[0] == 'cfg' && $sub[1] == 'version')
			{
				// version number requirement is not met
				if (version_compare($sub[2], self::VERSION_MIN, '<'))
				{
					return 3;
				}
			}
			else
			{
				return 2;
			}
		}
		else
		{
			// no output from the backend wrapper
			return 1;
		}
		// everything's okay
		return 0;
	}

	// make sure an imported key is suitable for encryption.
	// checks the following conditions are met:
	//	- at least one encryption subkey is present, not expired,
	//	  and not revoked
	//	- base key is not expired, and not revoked
	// returns these error code values:
	//	0 - everything's okey
	//	1 - not suitable for encryption (encryption subkey is
	//	    absent, expired or revoked)
	//	2 - pubkey is unusable (expired or revoked)
	//	3 - no key found in get_list() output
	public function check_pk(string $key_id): int
	{
		$pubkey = false;
		$subkey = false;
		$list = $this->get_list($key_id);

		if ($list === false)
		{
			// no key found
			return 3;
		}

		foreach ($list as $row)
		{
			// check for base key usability
			if ($row[0] == 'pub')
			{
				if ( ($row[1] != 'r' && $row[1] != 'e') &&					// check for revocation/expiry status
				($row[5] < time() && ($row[6] == '' || $row[6] > time())) )	// check creation and expiration dates
				{
					$pubkey = true;
				}
			}
			// check for subkey presence and usability
			else if ($row[0] == 'sub')
			{
				if ( ($row[1] != 'r' && $row[1] != 'e') &&					// check for revocation/expiry status
				(str_contains($row[11], 'e')) &&						// check that subkey is intended for encryption
				($row[5] < time() && ($row[6] == '' || $row[6] > time())) )	// check creation and expiration dates
				{
					$subkey = true;
				}
			}
		}

		// return codes
		if ($pubkey === false) return 2;	// public key is unusable
		if ($subkey === false) return 1;	// key is not suitable for encryption
		// key is okay
		return 0;
	}

	// import key onto the temp keyring through webform for
	// later processing. be warned that imported key must
	// be processed in the current cycle before object destructor
	// cleans things up
	public function upload_pk(string $keyblock): bool
	{
		// import key
		$_context = $this->context;
		$this->call($this->set_context('temp') . " --import", 'post', $keyblock);
		$this->context = $_context;

		$error = $this->get_error();

		if ($error === false)
		{
			return true;
		}
		else
		{
			die($error);
		}
	}

	// download selected key from the public keyserver. keyserver
	// name may be passed along the key ID. returns one of the
	// following:
	//	true	- defined key (and defined key *only*) was
	//			  downloaded successfully.
	//	false	- defined key wasn't found on server.
	//	[]		- indexed array (if more than one key was
	//			  found; of no use currently :-(
	//			[0] - username
	//			[1] - fingerprint
	/**
	 * @return array<int, array<int, string>>|bool	The keys of the keyserver.
	 */
	public function recieve_pk(string $key_id, string $keyserver = ''): array|bool
	{
		// sanitizing user input
		$keyserver = $this->prepare_input($keyserver);

		if (!$keyserver)
		{
			$keyserver = $this->engine->db->get_string('gpg_server');
		}

		$key_id = $this->prepare_input($key_id, 42);

		// requesting key from the keyserver
		$_context = $this->context;
		$this->call($this->set_context('temp') . " --keyserver $keyserver --recv-key $key_id");
		$this->context = $_context;

		// loading gpg status codes
		$status = $this->get_status();

		if ($status === false)
		{
			return false;
		}

		$i = 0;
		$output = [];
		$result = false;

		foreach ($status as $index => $code)
		{
			if ($code[0] == 'IMPORTED')
			{
				$i++;

				// defining first output array element: UID
				$temp = $code;
				unset($temp[0], $temp[1]);
				$output[$i][0] = implode(' ', $temp);

				// defining second output array element: fingerprint.
				// however in case of import error we need to clear
				// output set in the current cycle.
				if (isset($status[$index + 1]) && $status[$index + 1][0] == 'IMPORT_OK')
				{
					$output[$i][1] = $status[$index + 1][2];
				}
				else
				{
					unset($output[$i]);
					$i--;
				}
			}
			else if ($code[0] == 'IMPORT_RES')
			{
				// check how many keys was imported to determine
				// function's resulting output
				if		((int) $code[1] === 0)	$result = false;
				else if	((int) $code[1] === 1)	$result = true;
				else if	((int) $code[1]  >  1)	$result = $output;
			}
		}

		return $result;
	}

	// move selected key from a temp keyring to the main keyring.
	// $key_id variable is necessary to not allow passing of multiple
	// uploaded keys
	public function accept_pk(string $key_id): bool
	{
		$_context		= $this->context;
		$key_id			= $this->prepare_input($key_id, 42);
		$pack			= $this->call($this->set_context('temp') . " --export $key_id");
		$this->context	= $_context;
		$this->call("{$this->context} --import", 'post', $pack);

		$error = $this->get_error();

		if ($error === false)
		{
			return true;
		}
		else
		{
			die($error);
		}
	}

	// remove selected public key from the main keyring.
	// in order to avoid ambiguity passing key fingerprint
	// is needed.
	public function delete_pk(string $fingerprint): bool
	{
		$fingerprint = $this->prepare_input($fingerprint, 42);

		if (strlen($fingerprint) < 42)
		{
			return false;
		}

		$this->call("{$this->context} --delete-key $fingerprint");

		$error = $this->get_error();

		if ($error === false)
		{
			return true;
		}
		else
		{
			die($error);
		}
	}

	// extract selected public key from the keyring
	public function get_pk(string $key_id): string
	{
		$key_id	= $this->prepare_input($key_id, 42);
		$key	= $this->call("{$this->context} --export $key_id");
		$error	= $this->get_error();

		if ($error === false)
		{
			return $key;
		}
		else
		{
			die($error);
		}
	}

	// encrypt passed plaintext data with selected public key
	public function encrypt_msg(string $plaintext, string $key_id): string
	{
		$key_id		= $this->prepare_input($key_id, 42);
		$ciphertext	= $this->call("{$this->context} --recipient $key_id --encrypt", 'post', $plaintext);
		$error		= $this->get_error();

		if ($error === false)
		{
			return $ciphertext;
		}
		else
		{
			die($error);
		}
	}

	// verify passed data. returns indexed array with the following elements:
	//	[0] - status: true, false or null (in case of error)
	//	[1] - primary key FPR
	//	[2] - signature creation unix timestamp
	//	[3] - signature ID
	//	[4] - signed message body
	//	[5] - additional status:
	//			0 = not relevant
	//			1 = expired key
	//			2 = expired signature
	//			3 = revoked key
	// elements [1]-[3] may be null if input error encountered
	/**
	 * @return array<int, bool|int|string|null>	The result of the verification.
	 */
	public function verify_msg(string $data): array
	{
		// we are using '-v' specifically to catch clear message
		// after signature verification is complete
		$body = $this->call("{$this->context} -v -d", 'post', $data);

		$results = [
			false,	// [0]
			null,	// [1]
			null,	// [2]
			null,	// [3]
			$body,	// [4], always defined
			0,		// [5]
		];

		// checking status codes of the verification operation
		$status = $this->get_status();

		if ($status === false)
		{
			// something's wrong, aborting
			$results[0] = null;
			return $results;
		}

		foreach ($status as $code)
		{
			if ($code[0] == 'VALIDSIG')
			{
				// defining output elements for good sig
				$results[0] = true;
				$results[1] = $code[10];
				$results[2] = $code[3];
			}
			else if ($code[0] == 'BADSIG')
			{
				// in case of bad signature we return
				// long key_id, not a full FPR!
				$results[1] = $code[1];
			}
			else if ($code[0] == 'ERRSIG')
			{
				// signature verification error (no pubkey?).
				// only long key_id is returned!
				$results[0] = null;
				$results[1] = $code[1];
				$results[2] = $code[5];
			}
			else if ($code[0] == 'EXPKEYSIG')
			{
				// signature with expired key
				$results[5] = 1;
			}
			else if ($code[0] == 'EXPSIG')
			{
				// signature itself is expired
				$results[5] = 2;
			}
			else if ($code[0] == 'REVKEYSIG')
			{
				// signing key is revoked
				$results[5] = 3;
			}
			else if ($code[0] == 'SIG_ID')
			{
				// defining remaining output element: sigID
				// (if applicable)
				$results[3] = $code[1];
			}
			else if ($code[0] == 'ERROR' || $code[0] == 'NODATA')
			{
				// input error encountered, aborting
				$results[0] = null;
				return $results;
			}
		}

		return $results;
	}

	// print packets listing for the given data
	// which may be passed as a plain text or a
	// binary object
	public function decode_packets(string $data): string
	{
		return $this->call('--list-packets', 'post', $data);
	}

	// send the given key to the keyserver
	public function send_pk(string $key_id, string $keyserver = ''): bool
	{
		// defining keyserver
		if (!$keyserver)
		{
			$keyserver = $this->engine->db->get_string('gpg_server');
		}
		else
		{
			$keyserver = $this->prepare_input($keyserver);
		}

		$key_id = $this->prepare_input($key_id, 42);
		$this->call("{$this->context} --keyserver $keyserver --send-keys $key_id");
		return true;
	}

	// search $string on a public $keyserver.
	// returns associative array with key_ids as keys
	// and indexed arrays as values. subarrays' values
	// are as follows:
	//	[0] - (str) primary key type
	//	[1] - (int) key length
	//	[2] - (int) key creation timestamp
	//	[3] - (str) status:
	//			'r' - revoked
	//	[4] - (array):
	//			(str) UID => (int) UID creation timestamp
	/**
	 * @return array<string, array<int, mixed>>|false	The keys of the keyserver.
	 */
	public function search_pk(string $string, string $keyserver = ''): array|false
	{
		// matches limit
		$max = 50;

		// defining keyserver
		$keyserver = $this->prepare_input($keyserver);

		if (!$keyserver)
		{
			$keyserver = $this->engine->db->get_string('gpg_server');
		}

		// correcting search string
		$string = trim($string);

		if (str_starts_with($string, '0x'))
		{
			$string = '=' . $string;
		}

		// requesting key search
		if ($list = $this->call("--keyserver $keyserver --search-key $string"))
		{
			$n = 0;
			$results = [];
			$key_id = '';

			// filling results array
			foreach (explode("\n", $list) as $row)
			{
				$cells = explode(':', $row);

				// new pubkey element
				if ($cells[0] == 'pub')
				{
					if (++$n > $max) break;		// break flooding searches

					$type = match ($cells[2])
					{
						'1'		=> 'RSA',
						'3'		=> 'RSA-S',
						'17'		=> 'DSA',
						default	=> 'Undefined',
					};

					$key_id = $cells[1];
					$results[$key_id] = [
						0 => $type,
						1 => (int) $cells[3],
						2 => (int) $cells[4],
						3 => trim($cells[6]),
						4 => []
					];
				}
				// uid for the current pubkey element
				else if ($cells[0] == 'uid' && isset($results[$key_id]))
				{
					$results[$key_id][4][$cells[1]] = (int) $cells[2];
				}
			}
			return $results;
		}
		else
		{
			return false;
		}
	}

	// DESTRUCTOR
	public function __destruct()
	{
		// flush session dir in the end of script execution
		if ($dh = opendir($this->sessdir))
		{
			while (false !== ($filename = readdir($dh)))
			{
				if (is_dir($file = $this->sessdir . '/' . $filename) !== true)
				{
					unlink($file);
				}
			}

			closedir($dh);
			rmdir($this->sessdir);
		}
	}
}
