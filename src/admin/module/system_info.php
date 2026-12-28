<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	System Information									##
##########################################################

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['system_info'] = [
		'order'	=> 102,
		'cat'	=> 'basics',
		'status'=> true,
	];

##########################################################

function admin_system_info(Wacko $engine, string $module): void
{
?>
	<h1><?php echo Ut::text($engine->_t_set($module)['title']); ?></h1>
	<br>
	<?php echo $engine->_t('SysInfo');?><br>
	<br>
	<table class="sysinfo formation lined">
		<tr>
			<th><?php echo $engine->_t('SysParameter');?></th>
			<th><?php echo $engine->_t('SysValues');?></th>
		</tr>
<?php

	// The value of a setting of PHP is a string, a list of strings or
	// false: the panel of the administration shows it as a string.
	$cfg_value = static function (string|false|array $value): string
	{
		if (is_array($value))
		{
			return implode(', ', array_map(static fn(mixed $item): string => Ut::text($item), $value));
		}

		return $value === false ? '' : $value;
	};

	// get TLS mode			-> https://httpd.apache.org/docs/2.4/mod/mod_ssl.html#envvars
	$tls_mode				= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on'
									? $engine->_t('On') .
										(isset($_SERVER['SSL_PROTOCOL'])
											? ', '. Ut::text($_SERVER['SSL_PROTOCOL']) . ' (' . (Ut::text($_SERVER['SSL_CIPHER'] ?? '')) . ')'
											: '')
									: $engine->_t('Off')
								);


	$sql_mode_global = '';
	$sql_mode_session = '';

	if ($engine->db->is_sqlite)
	{
		$_db_version			= $engine->db->load_single('SELECT sqlite_version() AS version');
		$db_version				= 'SQLite ' . Ut::text(($_db_version['version'] ?? ''));
	}
	else if (admin_database_is_postgresql($engine))
	{
		$_db_version = $engine->db->load_single('SELECT version() AS version');
		$version_text = Ut::text(($_db_version['version'] ?? ''));
		$db_version = 'PostgreSQL';

		if (preg_match('/^PostgreSQL\s+(\S+)/', $version_text, $matches))
		{
			$db_version .= ' ' . $matches[1];
		}
		else if ($version_text !== '')
		{
			$db_version = $version_text;
		}
	}
	else if (admin_database_is_mysql($engine))
	{
		// get MariaDB / mysql version
		$_db_version			= $engine->db->load_single('SELECT version() AS version');
		$db_version				= Ut::text(($_db_version['version'] ?? ''));
		$db_version				= (preg_match('/MariaDB/', $db_version, $matches)
									? 'MariaDB '
									: 'MySQL '
								) . explode('-', $db_version, 2)[0];

		// get SQL mode
		$_sql_mode				= $engine->db->load_single('SELECT @@GLOBAL.sql_mode, @@SESSION.sql_mode');
		$sql_mode_global		= Ut::text(($_sql_mode['@@GLOBAL.sql_mode'] ?? ''));
		$sql_mode_session		= Ut::text(($_sql_mode['@@SESSION.sql_mode'] ?? ''));
	}
	else
	{
		throw new RuntimeException('The database engine is not supported by the system information module.');
	}

	$unicode_version		= implode('.', array_map(
		static fn(mixed $part): string => Ut::text($part),
		array_slice(IntlChar::getUnicodeVersion(), 0, 2)
	));

	// get_cfg_var()		-> returns whatever is in php.ini
	// ini_get()			-> returns runtime settings
	$upload_max_filesize	= Ut::shorthand_to_int($cfg_value(get_cfg_var('upload_max_filesize')));
	$post_max_size			= Ut::shorthand_to_int($cfg_value(get_cfg_var('post_max_size')));

	// PHP session.save_path
	$session_save_path		= current(array_reverse(explode(';', (string) ini_get('session.save_path'))));

	// check if gzip compression is enabled // @extension_loaded('zlib')
	$gzip_compression		= (function_exists('ob_gzhandler') || ini_get('zlib.output_compression') ? $engine->_t('On') : $engine->_t('Off'));

	$memory					= Ut::shorthand_to_int((string) ini_get('memory_limit'));

	// fallback if ini_get doesn't work
	if (intval($memory) == 0)
	{
		$memory = Ut::shorthand_to_int($cfg_value(get_cfg_var('memory_limit')));
	}

	$php_extensions = get_loaded_extensions();
	natcasesort($php_extensions);

	// Sysinfo in array
	$sysinfo['app_version']			= [$engine->_t('WackoVersion'), $engine->db->wacko_version];
	$sysinfo['app_updated']			= [$engine->_t('LastWackoUpdate'), $engine->sql2precisetime($engine->db->maint_last_update)];
	$sysinfo['os']					= [$engine->_t('ServerOS'), PHP_OS . ' (' . @php_uname() . ')'];
	$sysinfo['server_name']			= [$engine->_t('ServerName'), $_SERVER['SERVER_NAME']];
	$sysinfo['server_software']		= [$engine->_t('WebServer'), $_SERVER['SERVER_SOFTWARE']];
	$sysinfo['server_protocol']		= [$engine->_t('HttpProtocol'), $_SERVER['SERVER_PROTOCOL']];
	$sysinfo['tls_mode']			= [$engine->_t('TrafficProtection'), $tls_mode];
	$sysinfo['db_version']			= [$engine->_t('DbVersion'), $db_version];

	if (admin_database_is_mysql($engine))
	{
		$sysinfo['sql_mode_global']		= [$engine->_t('SqlModesGlobal'), wordwrap($sql_mode_global, 80, "\n", true)];
		$sysinfo['sql_mode_session']	= [$engine->_t('SqlModesSession'), wordwrap($sql_mode_session, 80, "\n", true)];
	}

	$sysinfo['icu_version']			= [$engine->_t('IcuVersion'), INTL_ICU_VERSION . ' (Unicode: ' . $unicode_version . ')'];
	$sysinfo['php_version']			= [$engine->_t('PhpVersion'), PHP_VERSION];
	$sysinfo['memory']				= [$engine->_t('MemoryLimit'), $engine->factor_multiples($memory, 'binary', true, true)];
	$sysinfo['upload_max_filesize']	= [$engine->_t('UploadFilesizeMax'), $engine->factor_multiples($upload_max_filesize, 'binary', true, true)];
	$sysinfo['post_max_size']		= [$engine->_t('PostMaxSize'), $engine->factor_multiples($post_max_size, 'binary', true, true)];
	$sysinfo['max_execution_time']	= [$engine->_t('MaxExecutionTime'), $cfg_value(get_cfg_var('max_execution_time')) . ' seconds'];
	$sysinfo['session_save_path']	= [$engine->_t('SessionPath'), CACHE_SESSION_DIR . ' (PHP default: ' . $session_save_path . ')'];
	$sysinfo['default_charset']		= [$engine->_t('PhpDefaultCharset'), ini_get('default_charset')];
	$sysinfo['gzip_compression']	= [$engine->_t('GZipCompression'), $gzip_compression];
	$sysinfo['php_extensions']		= [$engine->_t('PhpExtensions'), implode(', ', $php_extensions)];

	if (extension_loaded('gd'))
	{
		$sysinfo['gd_version']			= ['GD', gd_info()['GD Version']];
	}

	if (extension_loaded('imagick'))
	{
		$sysinfo['imagick_version']		= ['Imagick', Imagick::getVersion()['versionString']];
	}

	if ( function_exists( 'apache_get_modules' ) )
	{
		$sysinfo['apache_modules']		= [$engine->_t('ApacheModules'), implode(', ', array_map(
			static fn(mixed $module): string => Ut::text($module),
			apache_get_modules() ?: []
		))];
	}

	foreach ($sysinfo as $value)
	{
		echo
			'<tr>' .
				'<td class="label"><strong>' . Ut::text($value[0]) . '</strong></td>' .
				'<td>' . Ut::text($value[1]) . '</td>' .
			'</tr>' . "\n";
	}
?>
	</table>

<?php

	# Ut::debug_print_r(ini_get_all());

	/* if ($action == 'phpinfo')
	{
		// output phpinfo

		phpinfo();

		exit();
	} */
}
