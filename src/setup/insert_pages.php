<?php

// Default Pages Inserts

/**
 * The pages of the language of the wiki.
 *
 * @param array<string, string>	$insert	The texts of the pages of the language.
 * @param array<string, mixed>	$config	The configuration of the installer.
 */
function insert_pages(array $insert, array $config): void
{
	$language = Ut::text($config['language'] ?? '');
	$admin_name = Ut::text($config['admin_name'] ?? '');
	$users_page = Ut::text($config['users_page'] ?? '');
	$tools_page = Ut::text($config['tools_page'] ?? '');
	$root_page = Ut::text($config['root_page'] ?? '');
	$is_update = Ut::flag($config['is_update'] ?? false);
	$page_names = [
		'category_page'		=> Ut::text($config['category_page'] ?? ''),
		'groups_page'			=> Ut::text($config['groups_page'] ?? ''),
		'users_page'			=> $users_page,
		'registration_page'	=> Ut::text($config['registration_page'] ?? ''),
		'password_page'		=> Ut::text($config['password_page'] ?? ''),
		'search_page'			=> Ut::text($config['search_page'] ?? ''),
		'login_page'			=> Ut::text($config['login_page'] ?? ''),
		'account_page'			=> Ut::text($config['account_page'] ?? ''),
		'changes_page'			=> Ut::text($config['changes_page'] ?? ''),
		'comments_page'		=> Ut::text($config['comments_page'] ?? ''),
		'whatsnew_page'		=> Ut::text($config['whatsnew_page'] ?? ''),
		'index_page'			=> Ut::text($config['index_page'] ?? ''),
		'random_page'			=> Ut::text($config['random_page'] ?? ''),
	];
	$critical_pages = [];

	// insert these pages only for default language
	if ($language == $insert['lang'])
	{
		if (!$is_update)
		{
			$home_page_body		= $insert['home_page_body'] . "\n\n";
			$admin_page_body	= '((user:' . $admin_name . ' ' . $admin_name . '))' . "\n\n" .
			#	'{{tree}}'	.
			"\n\n";
			$admin_tools_body	= '' . "\n\n" .
				'%%(wacko wrapper="shade" wrapper_type="warning")'	. "\n\n" .
				'{{admincache}}'	. "\n\n" .
				'{{admin_recovery}}' . "\n\n" .
				'%%' . "\n\n";
			$admin_page			= $users_page . '/' . $admin_name;
			$admin_tools		= $users_page . '/' . $admin_name . '/' . $tools_page;

			$critical_pages = [
				$root_page				=> [$insert['root_page'],			$home_page_body,		true, 0, null, 0],
				$admin_page				=> [$admin_name,				$admin_page_body,		true, 0, null, 0],
				$admin_tools				=> [$insert['tools_page'],			$admin_tools_body,		true, SET_MENU_ADMIN, [$insert['tools_page_bm'], 4], 0],
			];
		}

		$pages = [
			$page_names['category_page']		=> [$insert['category_page'],		'{{category}}',			false, 0, null, 1],
			$page_names['groups_page']			=> [$insert['groups_page'],			'{{groups}}',			false, 0, null, 1],
			$page_names['users_page']			=> [$insert['users_page'],			'{{users}}',			false, 0, null, 1],

			# $page_names['help_page']			=> [$insert['help_page'],			'',						false, 0, null, 1],
			# $page_names['terms_page']			=> [$insert['terms_page'],			'',						false, 0, null, 1],
			# $page_names['privacy_page']		=> [$insert['privacy_page'],		'',						false, 0, null, 1],

			$page_names['registration_page']	=> [$insert['registration_page'],	'{{registration}}',		false, 0, null, 1],
			$page_names['password_page']		=> [$insert['password_page'],		'{{changepassword}}',	false, 0, null, 1],
			$page_names['search_page']			=> [$insert['search_page'],			'{{search}}',			false, 0, null, 1],
			$page_names['login_page']			=> [$insert['login_page'],			'{{login}}',			false, 0, null, 1],
			$page_names['account_page']			=> [$insert['account_page'],		'{{usersettings}}',		false, 0, null, 1],

			$page_names['changes_page']			=> [$insert['changes_page'],		'{{changes}}',			false, 0, null, 1],
			$page_names['comments_page']		=> [$insert['comments_page'],		'{{commented}}',		false, 0, null, 1],
			$page_names['whatsnew_page']		=> [$insert['whatsnew_page'],		'{{whatsnew}}',			false, SET_MENU, [$insert['whatsnew_page_bm'], 1], 1],
			$page_names['index_page']			=> [$insert['index_page'],			'{{pageindex}}',		false, SET_MENU, [$insert['index_page_bm'], 2], 1],
			$page_names['random_page']			=> [$insert['random_page'],			'{{randompage}}',		false, SET_MENU, [$insert['random_page_bm'], 3], 1],
		];
	}
	else
	{
		// set only bookmarks
		$pages = [
			# $page_names['changes_page']		=> ['',		'',		false, SET_MENU_ONLY, [$insert['changes_page_bm'], 1], 1],
			# $page_names['comments_page']		=> ['',		'',		false, SET_MENU_ONLY, [$insert['comments_page_bm'], 1], 1],
			$page_names['whatsnew_page']		=> ['',		'',		false, SET_MENU_ONLY, [$insert['whatsnew_page_bm'], 1], 1],
			$page_names['index_page']			=> ['',		'',		false, SET_MENU_ONLY, [$insert['index_page_bm'], 2], 1],
			$page_names['random_page']			=> ['',		'',		false, SET_MENU_ONLY, [$insert['random_page_bm'], 3], 1],
		];
	}

	if (!empty($critical_pages))
	{
		$pages = array_merge($critical_pages, $pages);
	}

	// insert pages
	foreach ($pages as $tag => $page)
	{
		insert_page($tag, $page, $insert['lang'], $config);
	}
}

// Insert default page, all related acls and menu items
// We flag some pages as critical in the insert.<lang>.php file, if these don't get inserted
// then we have a serious problem and should indicate that to the user.

/**
 * The page of the installer, its rights and its entries of the menu.
 *
 * @param string	$tag		The name of the page.
 * @param array{0: string, 1: string, 2: bool, 3: int, 4: ?array{0: string, 1: int}, 5: int}	$page		The texts and the flags of the page.
 * @param string	$lang	The language of the page.
 * @param array<string, mixed>	$config	The configuration of the installer.
 */
function insert_page(string $tag, array $page, string $lang, array $config): void
{
	global $config_global, $dblink_global;

	$title			= $page[0];
	$body			= $page[1];
	$critical		= $page[2];
	$set_menu		= $page[3];
	$menu_title		= $page[4][0] ?? '';
	$menu_position	= $page[4][1] ?? 0;
	$noindex		= $page[5];

	$public_pages	= [
		Ut::text($config['login_page'] ?? ''),
		Ut::text($config['password_page'] ?? ''),
		Ut::text($config['registration_page'] ?? ''),
	];

	$admin_pages	= [
		Ut::text($config['users_page'] ?? '') . '/' . Ut::text($config['admin_name'] ?? '') . '/' . 'Tools'
	];

	// set rights
	$read_rights	= match (true)
	{
		in_array($tag, $public_pages)	=> '*',
		in_array($tag, $admin_pages)	=> 'Admins',
		default							=> Ut::text($config['default_read_acl'] ?? '')
	};

	$write_rights	= 'Admins';

	sanitize_page_tag($tag);

	// PATCH: bail out early on empty tag (avoids orphan menu rows downstream).
	if ($tag === '')
	{
		if ($critical)
		{
			output_error(Ut::perc_replace(_t('ErrorInsertPage'), '(empty tag)'));
		}
		return;
	}

	$global_config		= Ut::array($config_global);
	$prefix				= Ut::text($global_config['table_prefix'] ?? '');
	$db_driver			= Ut::text($global_config['db_driver'] ?? '');
	$q_owner_id			= "SELECT user_id FROM " . $prefix . "user WHERE user_name = 'System' LIMIT 1";
	$q_admin_id			= "SELECT user_id FROM " . $prefix . "user WHERE user_name = '" . _q(Ut::text($config['admin_name'] ?? '')) . "' LIMIT 1";
	$q_page_id			= "SELECT page_id FROM " . $prefix . "page WHERE tag = '" . _q($tag) . "' LIMIT 1";
	$page_select		= $q_page_id;

	// The statements of the page: they are written when the page is there.
	$insert_data		= [];

	if ($set_menu != SET_MENU_ONLY)
	{
		// user_id for user 'System'
		// we specify values for columns body_r (MEDIUMTEXT) and body_toc (TEXT) that don't have defaults
		// the additional parentheses around $owner_id and $page_id are necessary for the sub-select queries
		$page_insert	=
			"INSERT INTO " . $prefix . "page (
				tag,
				title,
				body,
				body_r,
				body_toc,
				user_id,
				owner_id,
				created,
				modified,
				latest,
				page_size,
				page_lang,
				footer_comments,
				footer_files,
				noindex
			)
			VALUES (
				'" . _q($tag) . "',
				'" . _q($title) . "' ,
				'" . _q($body) . "',
				'',
				'',
				(" . $q_owner_id . "),
				(" . $q_owner_id . "),
				" . utc_dt() . ",
				" . utc_dt() . ",
				1,
				" . strlen($body) . ",
				'" . _q($lang) . "',
				0,
				0,
				" . (int) $noindex . "
			)";

		$perm_insert	=
			"INSERT INTO " . $prefix . "acl (
				page_id, privilege, list
			)
			VALUES
				((" . $q_page_id . "), 'read',		'" . _q($read_rights) . "'),
				((" . $q_page_id . "), 'write',		'" . _q($write_rights) . "'),
				((" . $q_page_id . "), 'comment',		'$'),
				((" . $q_page_id . "), 'create',		'" . _q($write_rights) . "'),
				((" . $q_page_id . "), 'upload',		'')";

		$insert_data[]	= [$page_insert,	_t('ErrorInsertPage')];
		$insert_data[]	= [$perm_insert,	_t('ErrorInsertPagePermission')];

		$admin_menu_item	=
			"INSERT INTO " . $prefix . "menu (
				user_id,
				page_id,
				menu_lang,
				menu_title,
				menu_position
			)
			VALUES (
				(" . $q_admin_id . "),
				(" . $q_page_id . "),
				'" . _q($lang) . "',
				'" . _q($menu_title) . "',
				'" . (int) $menu_position . "'
			)" .
			(in_array($db_driver, ['sqlite', 'sqlite_pdo', 'pgsql'], true)
				? "ON CONFLICT(user_id, page_id, menu_lang) DO UPDATE SET
					menu_title = excluded.menu_title;"
				: "ON DUPLICATE KEY UPDATE
					menu_title = '" . _q($menu_title) . "'"
				);

		if ($set_menu)
		{
			$insert_data[]	= [$admin_menu_item,	_t('ErrorInsertDefaultMenuItem')];
		}
	}

	$default_menu_item	=
		"INSERT INTO " . $prefix . "menu (
			user_id,
			page_id,
			menu_lang,
			menu_title,
			menu_position
		)
		VALUES (
			(" . $q_owner_id . "),
			(" . $q_page_id . "),
			'" . _q($lang) . "',
			'" . _q($menu_title) . "',
			'" . (int) $menu_position . "'
		)" .
		(in_array($db_driver, ['sqlite', 'sqlite_pdo', 'pgsql'], true)
			? "ON CONFLICT(user_id, page_id, menu_lang) DO UPDATE SET
				menu_title = excluded.menu_title;"
			: "ON DUPLICATE KEY UPDATE
				menu_title = '" . _q($menu_title) . "'"
		);

	if ($set_menu && $set_menu != SET_MENU_ADMIN)
	{
		$insert_data[]	= [$default_menu_item,	_t('ErrorInsertDefaultMenuItem')];
	}

	// PATCH: helper closure that re-resolves page_id for menu inserts.
	// Mirrors the existing $add_page / $page_exists check style below
	// (no try/catch — keeps parity with the legacy installer).
	$menu_guard	= function (string $query) use ($prefix, $page_select, $db_driver, $dblink_global): bool
	{
		// Only guard INSERTs into the menu table.
		if (stripos($query, 'INSERT INTO ' . $prefix . 'menu') !== 0)
		{
			return true;
		}

		switch ($db_driver)
		{
			case 'mysqli':
				if (!$dblink_global instanceof mysqli)
				{
					throw new RuntimeException('The MySQLi connection of the installer is not available.');
				}

				$result = mysqli_query($dblink_global, $page_select);

				return ($result instanceof mysqli_result && mysqli_num_rows($result) > 0);

			case 'sqlite':
				if (!$dblink_global instanceof SQLite3)
				{
					throw new RuntimeException('The SQLite connection of the installer is not available.');
				}

				$result	= $dblink_global->query($page_select);
				$rows	= [];

				if ($result)
				{
					while ($r = $result->fetchArray(SQLITE3_ASSOC))
					{
						$rows[] = $r;
					}
				}

				return (count($rows) > 0);

			default: // PDO (mysql_pdo, sqlite_pdo)
				if (!$dblink_global instanceof PDO)
				{
					throw new RuntimeException('The PDO connection of the installer is not available.');
				}

				$result = @$dblink_global->query($page_select);
				return ($result && $result->fetchColumn() > 0);
		}
	};

	switch ($db_driver)
	{
		case 'mysqli':
			if (!$dblink_global instanceof mysqli)
			{
				throw new RuntimeException('The MySQLi connection of the installer is not available.');
			}

			$add_page = false;

			$result = mysqli_query($dblink_global, $page_select);

			if ($result instanceof mysqli_result)
			{
				$add_page = (0 == mysqli_num_rows($result));
			}

			if ($add_page || $set_menu == SET_MENU_ONLY)
			{
				foreach ($insert_data as $data)
				{
					// PATCH: skip menu INSERTs when the page doesn't (yet) exist.
					// Prevents orphan menu rows with page_id = 0/NULL.
					if (!$menu_guard($data[0]))
					{
						continue;
					}

					mysqli_query($dblink_global, $data[0]);

					if ($critical)
					{
						if (mysqli_errno($dblink_global) != 0)
						{
							output_error(Ut::perc_replace($data[1], Ut::html((string) $tag)) . ' - ' . Ut::html(mysqli_error($dblink_global)));
						}
					}
				}
			}
			else if ($critical)
			{
				output_error(Ut::perc_replace(_t('ErrorPageAlreadyExists'), Ut::html((string) $tag)));
			}

			break;

		case 'sqlite':
			if (!$dblink_global instanceof SQLite3)
			{
				throw new RuntimeException('The SQLite connection of the installer is not available.');
			}

			$add_page = false;

			if ($result = $dblink_global->query($page_select))
			{
				$rows = [];

				while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
					$rows[] = $row;
				}

				$add_page = (0 == count($rows));
			}

			if ($add_page || $set_menu == SET_MENU_ONLY)
			{
				foreach ($insert_data as $data)
				{
					// PATCH: skip menu INSERTs when the page doesn't (yet) exist.
					if (!$menu_guard($data[0]))
					{
						continue;
					}

					$dblink_global->query($data[0]);

					if ($critical)
					{
						if ($dblink_global->lastErrorCode() != 0)
						{
							output_error(Ut::perc_replace($data[1], Ut::html((string) $tag)) . ' - ' . Ut::html($dblink_global->lastErrorMsg()));
						}
					}
				}
			}
			else if ($critical)
			{
				output_error(Ut::perc_replace(_t('ErrorPageAlreadyExists'), Ut::html((string) $tag)));
			}

			break;

		default:
			if (!$dblink_global instanceof PDO)
			{
				throw new RuntimeException('The PDO connection of the installer is not available.');
			}

			$page_exists = false;

			if ($result = @$dblink_global->query($page_select))
			{
				if ($result->fetchColumn() > 0)
				{
					$page_exists = true;

					if ($critical)
					{
						output_error(Ut::perc_replace(_t('ErrorPageAlreadyExists'), Ut::html((string) $tag)));
					}
				}

				$result->closeCursor();
			}

			if (!$page_exists || $set_menu == SET_MENU_ONLY)
			{
				foreach ($insert_data as $data)
				{
					// PATCH: skip menu INSERTs when the page doesn't (yet) exist.
					if (!$menu_guard($data[0]))
					{
						continue;
					}

					$dblink_global->query($data[0]);

					if ($critical)
					{
						$error = $dblink_global->errorInfo();

						if ($error[0] != '00000')
						{
							output_error(Ut::perc_replace($data[1], Ut::html($tag)) . ' - ' . Ut::html(Ut::text($error[2] ?? '')));
						}
					}
				}
			}

			break;
	}
}

// Inserting default pages

/**
 * Insert the default pages of the wiki.
 *
 * A wiki with more than one language gets the pages of its own language
 * and the entries of the menu of the other languages.
 *
 * @param array<string, mixed>	$config	The configuration of the installer.
 */
function insert_all_pages(array $config): void
{
	$language = Ut::text($config['language'] ?? '');

	if (isset($config['multilanguage']) && Ut::integer($config['multilanguage']) == 1)
	{
		if (!empty($config['allowed_languages']))
		{
			$lang_list = explode(',', Ut::text($config['allowed_languages']));
		}
		else
		{
			$lang_list = [];

			if ($handle = opendir('setup/lang'))
			{
				while (false !== ($file = readdir($handle)))
				{
					if (1 == preg_match('/^inserts\.([a-z]{2}(-[a-z]{2})?)\.php$/', $file, $match))
					{
						$lang_list[] = $match[1];
					}
				}

				closedir($handle);
			}
		}

		$lang_list = array_diff($lang_list, [$language]);

		// system language is mandatory and must be the first include
		array_unshift($lang_list, $language);
	}
	else
	{
		$lang_list = [$language];
	}

	foreach ($lang_list as $_lang)
	{
		// The file of the language sets the texts of its pages.
		$insert		= [];
		$languages	= [];

		$inserts_file = 'setup/lang/inserts.' . $_lang . '.php';

		if (@file_exists($inserts_file))
		{
			// The file is read again and not only once: the pages of a
			// language are inserted every time this function is called.
			require $inserts_file;

			insert_pages($insert, $config);
		}
	}
}

/**
 * The configuration of the installer.
 *
 * @var array<string, mixed> $config
 */
insert_all_pages($config);
