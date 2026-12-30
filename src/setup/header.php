<?php
/**
 * The installer hands the configuration of the wiki, the path of the wiki
 * and the action of the installer over to the files that it includes.
 *
 * @var array<string, mixed>	$config
 * @var string					$base_path
 * @var string					$install_action
 */

// run in tls mode?
if ($config['tls'] && (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == '443'))
{
	$config['base_url']	= str_replace('http://', 'https://', Ut::text($config['base_url'] ?? ''));
}

global $translation;

// If we have any config data in the _POST then it means they have somehow navigated backwards,
// so we should preserve their updated values.
// $config_parameters is also the source for the hidden form nodes, so it has to
// be an array on every request - even on the very first GET.
$config_parameters = Ut::string_array($_POST['config'] ?? null);

if (!empty($config_parameters))
{
	$config = array_merge($config, $config_parameters);
}

$language = Ut::text($config['language'] ?? '');

if (   $language === ''
	|| !preg_match('/^([a-z]{2}(-[a-z]{2})?)$/', $language)
	|| !@file_exists('setup/lang/installer.' . $language . '.php'))
{
	$language = 'en';
	$config['language'] = $language;
}

// the only call
$translation = set_language($language);

$separator	= '<div class="fake_hr_separator"><hr></div>';
$title		= !empty($config['wacko_version']) ? _t('TitleUpdate') : _t('TitleInstallation');

// HTTP header with right Charset settings
header('Content-Type: text/html; charset=utf-8');

// The installer has no session and no setting of the wiki: it is always in
// the automatic colour scheme and follows the browser (the query
// prefers-color-scheme), like the theme and the panel of the administration.
?>
<!DOCTYPE html>
<html dir="<?php echo _t('LangDir'); ?>" lang="<?php echo Ut::html($language); ?>" data-theme="auto">
	<head>
		<meta charset="utf-8">
		<title><?php echo $title . ': ' . WACKO_VERSION . ' - ' . _t($install_action); ?></title>
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="robots" content="noindex, nofollow, noarchive">
		<link rel="stylesheet" href="<?php echo Ut::html((string) $base_path) ?>setup/css/installer.css">
		<link rel="shortcut icon" href="<?php echo Ut::html((string) $base_path) ?>setup/image/favicon.ico" type="image/x-icon">
		<script src="<?php echo Ut::html((string) $base_path) ?>setup/js/installer.js" defer></script>
	</head>
	<body>
		<div class="installer">
			<h1>
				<?php echo $title;?>
				<span class="white"> : </span><?php echo _t($install_action); ?>
			</h1>
			<ul class="menu">
			<?php
				$next = '';

				foreach (ACTIONS as $i => $action)
				{
					if ($i > 0)
					{
						$next = '<span>&gt; </span>';
					}

					echo
						'<li class="' . ($install_action == $action ? 'current' : 'item') . '">' .
						$next . _t($action) .
						'</li>' . "\n";
				}
			?>
			</ul>
			<div class="fake_hr">
				<hr>
			</div>
