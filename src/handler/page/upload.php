<?php
// === AJAX UPLOAD SUPPORT FOR WIKIEDIT DRAG & DROP / PASTE ===
// This small block makes the official upload handler return JSON
// when called via AJAX (detected by Accept header).
if (isset($_POST['upload']) && !empty($_SERVER['HTTP_ACCEPT']) && str_contains(Ut::text($_SERVER['HTTP_ACCEPT']), 'application/json'))
{
	header('Content-Type: application/json; charset=utf-8');

	// Run the normal upload logic (the rest of this file)
	// We let the original code run, then catch the result at the end.

	ob_start(); // buffer any output the original handler might produce
}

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

// Import the svgSanitize class into the global namespace
use enshrined\svgSanitize\Sanitizer;

// TODO:
// - thumbnails


// The upload into the global space does not belong to a page: the right to
// upload into the global space is the right of the wiki, not the right of the
// page of the request.
$is_global_upload	= isset($_POST['upload_to']) && $_POST['upload_to'] == 'global';
$can_upload		= $is_global_upload
	? $this->can_upload(true)
	: $this->can_upload();
$error			= '';
$is_duplicate	= false;
$is_global		= null;
$is_image		= false;
$prefix			= $this->prefix;
$ajax			= isset($_POST['ajax']);
$file			= [];
$file_size		= 0;

$this->ensure_page(true);

// functions
$can_replace = function($file_name, $page_id, array $user)
{
	$result = false;

	if ($file_record = $this->check_file_record(Ut::text($file_name), Ut::integer($page_id)))
	{
		if ($file_record['user_id'] == $user['user_id'] || $this->is_admin())
		{
			$result = true;
		}
		else
		{
			$result = false;
			$this->set_message(
				Ut::perc_replace(
					$this->_t('UploadOverwriteDenied'),
					'<code>' . Ut::text($file_record['file_name']) . '</code>'),
				'error');
		}
	}

	return $result;
};

$sanitize_filename = function (string $name): string
{
	// prepare for translit
	$name	= str_replace(['@', '%20', '+'], '_', $name);
	$name	= preg_replace('/[\r\n\t ]+/u', '_', $name) ?? $name;

	// remove multi full stop, spacing underscore and hyphen-minus
	$name	= preg_replace('/(-{2,})/u', '-', $name) ?? $name;
	$name	= preg_replace('/(_{2,})/u', '_', $name) ?? $name;
	$name	= preg_replace('/(\.{2,})/u', '.', $name) ?? $name;

	// remove consecutive occurrences (.- / -.)
	$name	= str_replace(['.-', '-.'], '', $name);
	$name	= mb_trim($name, ' .-_');

	// The normalizer does not answer when the name is not a text: the name
	// of the file is empty then.
	$normalized	= Ut::normalize($name);
	$name		= $normalized === false ? '' : $normalized;
	$name		= preg_replace('/[^' . Wacko::PATTERN['ALPHANUM_P'] . '\.]/u', '', $name) ?? '';

	// file name transliteration
	if ($this->db->upload_translit)
	{
		$t_name	= Ut::translit($name, (bool) $this->db->upload_translit_lower);

		if ($t_name === false)
		{
			// the transliteration did not work: the name stays as it is
			$t_name = $name;
		}

		$t_name	= preg_replace('/[^' . Wacko::PATTERN['ALPHANUM_P'] . '\.]/u', '', $t_name) ?? '';
	}
	else
	{
		$t_name	= $name;
	}

	return $t_name;
};

$duplicate_file = function($file, $file_hash)
{
	$file_hash_exists	= sha1_file(Ut::text($file));

	if ($file_hash_exists === $file_hash)
	{
		$this->set_message($this->_t('FileIsDuplicate'), 'hint');

		return true;
	}

	return false;
};

$duplicate_files = function($file_hash) use ($prefix)
{
	$files	= $this->db->load_all(
		'SELECT file_id ' .
		'FROM ' . $prefix . 'file ' .
		'WHERE file_hash = ' . $this->db->q(Ut::nullable_text($file_hash)) . ' ');

	$file_ids = [];

	foreach($files as $file)
	{
		$file_ids[] = $file['file_id'];
	}

	return $file_ids;
};


$sanitize_svg = function($svg_file)
{
	$sanitizer = new Sanitizer();

	// set options
	$sanitizer->removeRemoteReferences(true);
	$sanitizer->minify(true);

	$dirty_svg = file_get_contents(Ut::text($svg_file));

	if ($dirty_svg === false)
	{
		// The file is not there: there is nothing to clean.
		return '';
	}

	return $sanitizer->sanitize($dirty_svg);
};

// check who u are, can u upload?
if (isset($_POST['upload']) & $can_upload)
{
	// PROCESS FILE UPLOAD

	$user		= $this->get_user() ?? [];

	// TODO: set user used_quota in user table (?)
	$user_files	= $this->db->load_single(
		'SELECT SUM(file_size) AS used_user_quota ' .
		'FROM ' . $prefix . 'file ' .
		'WHERE user_id = ' . Ut::integer($user['user_id']) . ' ' .
		'LIMIT 1') ?? [];

	// TODO: set used_quota in config table (?)
	$files		= $this->db->load_single(
		'SELECT SUM(file_size) AS used_quota ' .
		'FROM ' . $prefix . 'file ' .
		'LIMIT 1') ?? [];

	$file_input	= Ut::array($_FILES['file'] ?? []);
	$used_user_quota	= Ut::integer($user_files['used_user_quota'] ?? 0);
	$used_quota		= Ut::integer($files['used_quota'] ?? 0);

	// Checks

	// A. upload quota
	if ((!$this->db->upload_quota_per_user
			|| ($used_user_quota < $this->db->upload_quota_per_user))
		&& (!$this->db->upload_quota
			|| ($used_quota < $this->db->upload_quota)))
	{
		// B. file there is
		if (isset($file_input['tmp_name']) && is_uploaded_file(Ut::text($file_input['tmp_name'])))
		{
			// check out $data
			$orig_name	= basename(Ut::text($file_input['name']));
			$tmp_name	= Ut::text($file_input['tmp_name']);
			$mime_type	= mime_content_type($tmp_name) ?: '';

			// check file extension
			$_data		= explode('.', $orig_name);
			$ext		= $_data[count($_data) - 1];
			unset($_data[count($_data) - 1]);

			$ext		= mb_strtolower($ext);

			if (in_array($ext, Wacko::EXT['bitmap']))
			{
				$is_image = true;
			}

			// user given file name
			$dest_name	= Ut::text(($_POST['file_dest_name'] ?? null));

			if ($dest_name)
			{
				$name	= basename($dest_name);
			}
			else
			{
				$name	= implode('.', $_data);
			}

			// sanitize & translit file name
			$t_name	= $sanitize_filename($name);

			// C. the file name and also the extension should not be empty at all
			if ($t_name && preg_match('/[a-zA-Z0-9]{1,10}/u', $ext))
			{
				// write @page_id@ to file name
				if (isset($_POST['upload_to']) && $_POST['upload_to'] != 'global')
				{
					$is_global	= false;
					$fs_name	= '@' . Ut::text($this->page['page_id']) . '@' . Ut::text($t_name);
					$page_id	= $this->page['page_id'];
					$dir		= UPLOAD_LOCAL_DIR;
				}
				else
				{
					$is_global	= true;
					$fs_name	= $t_name;
					$page_id	= 0;
					$dir		= UPLOAD_GLOBAL_DIR;
				}

				// overwrite file
				// + file must be in file table
				// + allow only file owner or admin
				$replace	= isset($_POST['file_overwrite']) && $can_replace($t_name . '.' . $ext, $page_id, $user);
				$file_hash	= sha1_file(Ut::text($tmp_name));

				// D. check if folder is writable
				if (is_writable($dir . '/'))
				{
					$new_fs_name	= $fs_name;
					$count			= 1;

					if ($file_ids = $duplicate_files($file_hash))
					{
						$this->set_message(
							$this->_t('FileHasDuplicate') . '<br>' .
							$this->action('files', ['file_ids' => $file_ids, 'media' => 0, 'nomark' => 1]),
							'hint');
					}

					// replace exising file
					if (file_exists($dir . '/' . $fs_name . '.' . $ext)
						&& $replace)
					{
						// do nothing
						$is_duplicate = $duplicate_file($dir . '/' . $fs_name . '.' . $ext, $file_hash);

						// TODO:
						// + do file revision (add config option)
					}
					// check for already existing files and add denominator to file name via counter
					// e.g. file.txt -> file3.txt
					else
					{
						while (file_exists($dir . '/' . $fs_name . '.' . $ext))
						{
							if ($is_duplicate = $duplicate_file($dir . '/' . $fs_name . '.' . $ext, $file_hash))
							{
								break;
							}

							if ($fs_name === $new_fs_name)
							{
								$fs_name = $new_fs_name . $count;
							}
							else
							{
								$fs_name = $new_fs_name . (++$count);
							}
						}
					}

					// join again file name and extension
					$result_name	= $fs_name . '.' . $ext;

					// get filesize
					$file_size		= Ut::integer($file_input['size']);
					$maxsize		= Ut::integer(($_POST['maxsize'] ?? null));
					$max_filesize	= (int) $this->get_max_upload_size();

					// form allows only a smaller files size than upload_max_size
					if ($maxsize && ($max_filesize > $maxsize))
					{
						$max_filesize = $maxsize;
					}

					// E. check filesize (Admins can upload unlimited)
					if (($file_size < $max_filesize) || $this->is_admin())
					{
						// check is image, if asked
						$forbid		= false;
						$size		= ['width' => 0, 'height' => 0];

						if ($is_image)
						{
							$dimensions	= Ut::get_image_dimensions(Ut::text($tmp_name));

							// The file is not a picture that the wiki knows:
							// the picture has no size then.
							$size	= $dimensions === false
								? ['width' => 0, 'height' => 0]
								: $dimensions;
						}

						if ($this->db->upload_images_only
							&& !$this->is_admin()
							&& $size['width'] == 0)
						{
							$forbid	= true;
							$error	= $this->_t('UploadNotAPicture');
						}
						// file_name is max 255 bytes, restrict file name to 240 bytes.
						else if (strlen($result_name) > 240)
						{
							$forbid	= true;
							$error	= $this->_t('FilenameTooLong');
						}
						else if (!$this->file_extension_check($result_name))
						{
							$forbid	= true;
							$error	= Ut::perc_replace($this->_t('BannedFiletype'), '<code>.' . $ext . '</code>');
						}
						else if ($this->db->check_mimetype)
						{
							if (in_array($mime_type, $this->db->mime_type_exclusions))
							{
								$forbid	= true;
								$error	= Ut::perc_replace($this->_t('UploadBadMime'), '<code>' . $mime_type . '</code>');
							}
							else if (!$this->verify_extension($mime_type, $ext))
							{
								$forbid	= true;
								$error	= Ut::perc_replace(
									$this->_t('UploadMimeMismatch'),
									'<code>' . $ext . '</code>',
									'<code>' . $mime_type . '</code>');
							}
						}

						// F. check for upload only images and forbidden MIME types
						if (!$forbid)
						{
							$safe_file	= Ut::file_path($dir, $result_name);

							if ($this->db->svg_sanitizer
								&& ($ext == 'svg' || $mime_type == 'image/svg+xml'))
							{
								if ($clean_svg = $sanitize_svg($tmp_name))
								{
									// save clean SVG/XML data
									@file_put_contents($safe_file, $clean_svg);
								}
							}
							else if (!$is_duplicate)
							{
								// save to permanent location
								move_uploaded_file(Ut::text($tmp_name), $safe_file);
							}

							chmod($safe_file, CHMOD_FILE);

							// replace
							# clearstatcache();

							if ($is_global)
							{
								$file_name		= $result_name;
							}
							else
							{
								$small_name		= explode('@', $result_name);
								$file_name		= $small_name[count($small_name) - 1];
							}

							$file_size_ft	= $this->factor_multiples($file_size, 'binary', true, true);
							$page_id		= $is_global ? 0 : $this->page['page_id'];

							// replace option: keep old data if new entry is empty
							$description	= mb_substr(Ut::text(($_POST['file_description'] ?? '')), 0, 250);
							$description	= $this->sanitize_text_field((string) $description, true);

							if ($replace)
							{
								// The core owns the record of the file and the counters of
								// the page and of the user that has it.
								$this->save_file([
									'page_id'			=> Ut::integer($page_id),
									'user_id'			=> Ut::integer($user['user_id']),
									'file_name'			=> $file_name,
									'file_lang'			=> $this->page['file_lang'],
									'file_description'	=> $description,
									'file_size'			=> (int) $file_size,
									'picture_w'			=> (int) $size['width'],
									'picture_h'			=> (int) $size['height'],
									'file_ext'			=> $ext,
									'mime_type'			=> $mime_type,
									'file_hash'			=> $file_hash,
								]);

								if ($this->db->create_thumbnail && $is_image)
								{
									$this->purge_thumbnails($file_name, Ut::integer($page_id), $ext);
								}
							}
							else if (!$is_duplicate)
							{
								// The core owns the record of the file and the counters of
								// the page and of the user that has it.
								$this->save_file([
									'page_id'			=> Ut::integer($page_id),
									'user_id'			=> Ut::integer($user['user_id']),
									'file_name'			=> $file_name,
									'file_lang'			=> $this->page['file_lang'],
									'file_description'	=> $description,
									'file_size'			=> (int) $file_size,
									'picture_w'			=> (int) $size['width'],
									'picture_h'			=> (int) $size['height'],
									'file_ext'			=> $ext,
									'mime_type'			=> $mime_type,
									'file_hash'			=> $file_hash,
								]);
							}

							// get file_id of uploaded file
							$file = $this->db->load_single(
								'SELECT file_id ' .
								'FROM ' . $prefix . 'file ' .
								'WHERE ' .
									'file_name		= ' . $this->db->q($file_name) . ' AND ' .
									'page_id		= ' . Ut::integer($page_id) . ' ' .
								'LIMIT 1') ?? [];

							if (!$is_duplicate && !$ajax)
							{
								$this->set_message($this->_t('UploadDone'), 'success');
							}

							$this->notify_upload(Ut::integer($page_id), Ut::integer($file['file_id']), Ut::text($this->page['tag']), $file_name, Ut::integer($user['user_id']), Ut::text($user['user_name']), $replace);

							// log event
							if ($is_global)
							{
								$this->log(4, Ut::perc_replace($this->_t('LogFileUploadedGlobal', SYSTEM_LANG), '', $file_name, $file_size_ft));
							}
							else
							{
								$this->log(4, Ut::perc_replace($this->_t('LogFileUploadedLocal', SYSTEM_LANG), Ut::text($this->page['tag']) . ' ' . Ut::text($this->page['title']), $file_name, $file_size_ft));
							}

							if (!$ajax)
							{
								$this->http->redirect($this->href('filemeta', '', ['m' => 'show', 'file_id' => Ut::integer($file['file_id'])]));
							}
						} // [F] forbid
					}
					else // [E] maxsize
					{
						$error = $this->_t('UploadMaxSizeReached');
					}
				}
				else //[D] is_writable
				{
					$error = $this->_t('UploadDirNotWritable');
				}
			}
			else // [C] empty file extension
			{
				$error = $this->_t('UploadEmptyExtension');
			}
		}
		else // [B] !is_uploaded_file
		{
			if (isset($file_input['error'])
				&& (   $file_input['error'] == UPLOAD_ERR_INI_SIZE
					|| $file_input['error'] == UPLOAD_ERR_FORM_SIZE))
			{
				$error = $this->_t('UploadMaxSizeReached');
			}
			else if (isset($file_input['error'])
				&& (   $file_input['error'] == UPLOAD_ERR_PARTIAL
					|| $file_input['error'] == UPLOAD_ERR_NO_FILE))
			{
				$error = $this->_t('UploadNoFile');
			}
		}
	}
	else // [A] upload quota
	{
		if ($this->db->upload_quota_per_user > 0)
		{
			$error =
				$this->_t('UploadMaxFileQuota') . '. <br>' .
				$this->_t('UploadUsedStorage') . ' ' . $this->factor_multiples($used_user_quota, 'binary', true, true) .
				' (' . round(($used_user_quota / ($this->db->upload_quota_per_user) * 100), 2) . '%) of ' . $this->factor_multiples((int) $this->db->upload_quota_per_user, 'binary', true, true);
		}

		if ($this->db->upload_quota > 0)
		{
			$error .=
				'<br>' . $this->_t('UploadMaxFileQuota') . '. <br>' .
				$this->_t('UploadUsedStorage') . ' ' . $this->factor_multiples($used_quota, 'binary', true, true) .
				' (' . round(($used_quota / ($this->db->upload_quota) * 100), 2) . '%) of ' . $this->factor_multiples((int) $this->db->upload_quota, 'binary', true, true);
		}
	}

	// set error message and reload
	if ($error && !$ajax)
	{
		$this->set_message($error, 'error');
		$this->reload_me();
	}
}
else
{
	// UPLOAD FILES

	// show navigation for attachments handler
	if ((  $this->db->attachments_handler == 2 && $this->get_user())
		|| $this->db->attachments_handler == 1)
	{
		$tpl->handler = true;
	}

	if ($can_upload)
	{
		$tpl->upload = $this->action('upload', []);
	}
	else
	{
		$this->set_message($this->_t('UploadForbidden'));
	}
}

// === AJAX JSON RESPONSE FOR WIKIEDIT DRAG & DROP + PASTE ===
if (isset($_POST['upload']) && $ajax)
{
	// Keep only the JSON response; do not end the surrounding handler buffer.

	if (isset($file_name) && $file_name !== '')
	{
		// Regenerate a fresh nonce for the next upload (fixes multi-file CSRF)
		$new_nonce = $this->sess->create_nonce('upload', max(30, $this->db->form_token_time));

		$result = [
			'filename'   => $file_name,   // adjust variable names to your code
			'file_size'  => $file_size,
			'file_id'    => Ut::integer($file['file_id']),
			'new_nonce'  => $new_nonce,   // if you regenerate nonce
			'success'    => true,
			#'message'    => $message
			// you can also add 'message' => $this->get_message() if you collect them
		];

		$this->http->json_response($result);
	}
	else
	{
		// Debug output so we can see exactly what failed
		$this->http->json_response([
			'error'     => $error,
			'fs_name'   => $fs_name ?? 'undefined',
			'ext'       => $ext ?? 'undefined',
			'post'      => $_POST,
			'files'     => $_FILES
		]);
	}
	exit;
}