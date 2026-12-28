<?php
/**
 * The installer hands the configuration of the wiki, the path of the wiki
 * and the database over to the files that it includes.
 *
 * @var array<string, mixed>	$config
 * @var array<string, mixed>	$config_parameters
 * @var string					$base_path
 * @var Settings				$db
 */
?>
<form action="<?php echo Ut::html((string) $base_path) ?>?installAction=config-site" method="post" name="version_check">
<?php
write_config_hidden_nodes($config_parameters);
?>
<p><?php echo _t('Requirements'); ?></p>
	<?php
	/*
		Check PHP Version
	*/

	$php_version_result = version_compare(PHP_MIN_VERSION, PHP_VERSION, '<');
	?>
<h2><?php echo _t('PhpVersion'); ?></h2>
<p class="notop"><?php echo _t('PhpDetected'); ?> <?php echo phpversion() . '   ' . output_image($php_version_result); ?></p>
	<?php
	/*
		Check if mod_rewrite is installed
	*/
	?>
<h2><?php echo _t('ModRewrite'); ?></h2>
<p class="notop"><?php echo _t('ModRewriteInstalled'); ?>
	<?php
	if (function_exists('apache_get_modules'))
	{
		echo output_image(in_array('mod_rewrite', apache_get_modules()));
	}
	else
	{
		echo _t('ModRewriteStatusUnknown');
	} ?>
</p>
	<?php
	// only available for update at this stage
	if ($config['is_update'])
	{
		if ($config['db_driver'] === 'pgsql')
		{
			// SHOW reports the numeric server version without the vendor
			// suffix that SELECT version() adds on PostgreSQL.
			$db_version		= Ut::text($db->load_single('SHOW server_version')['server_version'] ?? '');
			$db_type		= 'PostgreSQL';
			$min_db_version	= DB_MIN_VERSION['pgsql'];
		}
		else if (in_array($config['db_driver'], ['sqlite', 'sqlite_pdo']))
		{
			$db_version		= Ut::text($db->load_single('SELECT sqlite_version() AS version')['version'] ?? '');
			$db_type			= 'SQLite';
			$min_db_version		= DB_MIN_VERSION['sqlite'];
		}
		else
		{
			// get MariaDB / mysql version
			$_db_version		= Ut::text($db->load_single('SELECT version() AS version')['version'] ?? '');
			$db_version			= explode('-', $_db_version, 2)[0];
			[$db_type, $min_db_version] = installer_database_type($_db_version);
		}

		$valid_db_version	= (bool) version_compare($db_version, $min_db_version, '>=');
	}

	/*
	 Check which database extensions are installed and what versions of the db are there
	 */
	$database_result =
		    extension_loaded('mysqli')
		||  class_exists('SQLite3')
		|| (extension_loaded('pdo')
			&& (   extension_loaded('pdo_mysql')
				|| extension_loaded('pdo_sqlite')
				|| installer_pdo_driver_available('pgsql')));

	/*
		With PDO it is not enough that we can just say "ok we've detected PDO".
		We have to actually confirm that one of the specific database types is enabled.
		Later when we support all the PDO types this can be removed but for now we
		only support a subset of them.

		This is a copy of the array from database-config.php
	*/

	$accepted_pdo_drivers	= ['mysql', 'sqlite', 'pgsql'];

	$detected = 0;

	if (extension_loaded('pdo'))
	{
		// mssql mysql sqlite
		$drivers = PDO::getAvailableDrivers();

		for ($count = 0; $count < count($drivers); $count++)
		{
			// If you want to find the name out
			// echo $drivers[$count];

			if (in_array($drivers[$count], $accepted_pdo_drivers))
			{
				$detected++;
				break;
			}
		}
	}
	?>
<h2><?php echo _t('Database'); ?></h2>
<ul>
	<?php
	if ($config['is_update'])
	{
		echo '<li>Version: ' . $db_type . ' ' . $db_version . '   ' . output_image($valid_db_version) . "<br><br></li>\n";
	}
	?>

	<li>MySQLi	<?php echo output_image(extension_loaded('mysqli')); ?></li>
	<li>PDO		<?php echo output_image($detected > 0); ?></li>
	<li>PDO PostgreSQL	<?php echo output_image(installer_pdo_driver_available('pgsql')); ?></li>
	<li>SQLite	<?php echo output_image(class_exists('SQLite3')); ?></li>
</ul>
	<?php
	/*
	 Check for required PHP Extensions
	 */

	// check for bcmath, ctype, gd, iconv, intl, JSON, mb_string, openssl, pcre, SPL, zlib extension
	$php_extension = [
		'bcmath',
		'ctype',
		'fileinfo',
		'gd',
		'iconv',
		'intl',
		'json',
		'mbstring',
		'openssl',
		'pcre',
		'spl',
		'zlib',
	];

	$php_extension_result	= true;
	$missing_php_extension	= [];
	?>
<h2><?php echo _t('PhpExtensions'); ?></h2>
<ul class="column-3">
	<?php
	foreach ($php_extension as $extension)
	{
		$result = extension_loaded($extension);

		if (!$result)
		{
			$php_extension_result		= false;
			$missing_php_extension[]	= $extension;
		}

		echo "\t<li>" . $extension . ' ' . output_image($result) . "</li>\n";
	}

	// Check whether PCRE has been compiled with UTF-8 support
	$UTF8_ar = [];

	if (1 != preg_match('/^.$/u', "ñ", $UTF8_ar))
	{
		echo "\t<li>" . _t('PcreWithoutUtf8') . ' ' . output_image(false) . "</li>\n";
	}

	unset($UTF8_ar);
	?>
</ul>
	<?php
	/*
	 Check file permissions
	 */

	// [0] - directory, file
	// [1] - write permissions (octal integer, precede the number with a 0 [zero]!)
	$file_permission = [
		[CACHE_CONFIG_DIR,		CHMOD_DIR],
		[CACHE_FEED_DIR,		CHMOD_DIR],
		[CACHE_PAGE_DIR,		CHMOD_DIR],
		[CACHE_SESSION_DIR,		CHMOD_DIR],
		[CACHE_SQL_DIR,			CHMOD_DIR],
		[CACHE_TEMPLATE_DIR,	CHMOD_DIR],
		[CONFIG_FILE,			CHMOD_FILE],
		[SITE_LOCK,				CHMOD_FILE],
		[AP_LOCK,				CHMOD_FILE],
		[BACKUP_DIR,			CHMOD_DIR],
		[DATA_DIR,				CHMOD_DIR],
		[UPLOAD_GLOBAL_DIR,		CHMOD_DIR],
		[UPLOAD_LOCAL_DIR,		CHMOD_DIR],
		[THUMB_DIR,				CHMOD_DIR],
		[THUMB_LOCAL_DIR,		CHMOD_DIR],
		[XML_DIR,				CHMOD_DIR],
	];

	$file_permissions_result = true;

	// If the cache directory is writable then we can enable caching as default
	echo '<input type="hidden" name="config[cache]" value="' . Ut::html(Ut::text(is_writable(CACHE_PAGE_DIR) ? '1' : ($config['cache'] ?? ''))) . '">' . "\n";
	?>
<h2><?php echo _t('Permissions'); ?></h2>
<ul class="column-3">
	<?php
	// Try applying the correct permissions now and then display whether it worked or not, if they fail then the user will have to manually set the permissions
	foreach ($file_permission as $permission)
	{
		@chmod($permission[0], $permission[1]);
		$result = is_writable($permission[0]);

		if (!$result)
		{
			$file_permissions_result = false;
		}

		echo "\t<li>" . Ut::html((string) $permission[0]) . '   ' . output_image($result) . "</li>\n";
	}
	?>
</ul>
	<?php
	/*
		End of checks, are we ready to install?
	*/

	$permissions_notice	= '<p class="msg warning">' . Ut::perc_replace(_t('NotePermissions'), '<code>' . CONFIG_FILE . '</code>') . '</p>';
	$btn_try_again		= '<button type="button" class="next" data-action="reload">' . _t('TryAgain') . '</button>';
	$btn_continue		= '<button type="submit" class="next">' . _t('Continue') . '</button>';
	?>
<h2><?php echo _t('ReadyToInstall'); ?></h2>
<?php
	if (   $php_version_result
		&& $database_result
		&& $php_extension_result
		&& $file_permissions_result)
	{
		echo '<p>' . _t('Ready') . '</p>';
		echo $permissions_notice;
		echo $btn_continue;
	}
	else if (!$php_version_result)
	{
		echo '<p class="msg security">' . Ut::perc_replace(_t('ErrorMinPhpVersion'), '<strong>' . PHP_MIN_VERSION . '</strong>') . '</p>';
		echo $btn_try_again;
	}
	else if (!$database_result)
	{
		echo '<p class="msg security">' . _t('ErrorNoDbDriverDetected') . '</p>';
		echo $btn_try_again;
	}
	else if (!$php_extension_result)
	{
		echo '<div class="msg security">' . _t('ErrorPhpExtensions');
		echo '<ul>';

		foreach ($missing_php_extension as $php_extension)
		{
			echo '<li><code>' . $php_extension . "</code></li>\n";
		}

		echo '</ul></div>';
		echo $btn_try_again;
	}
	else if (!$file_permissions_result)
	{
		echo $permissions_notice;
		echo '<p class="msg security">' . _t('ErrorPermissions') . '</p>';
		echo '<p class="msg notice">
					<strong>' . _t('Example') . '</strong><br><br>
					<code>
						chmod 0755 _cache/config/ _cache/feed/ _cache/page/ _cache/query/ _cache/session/ _cache/template/ file/backup/ file/global/ file/perpage/ file/thumb/ file/thumb_local/ xml/
						<br><br>
						chmod 0660 config/config.php config/lock config/lock_ap
					</code>
				</p>';
		echo $btn_try_again;
		echo $btn_continue;
	}
?>
</form>
