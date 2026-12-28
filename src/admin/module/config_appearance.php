<?php

if (!defined('IN_WACKO'))
{
	exit;
}

##########################################################
##	Appearance settings									##
##########################################################

if (!isset($module) || !is_array($module))
{
	$module = [];
}

$module['config_appearance'] = [
		'order'	=> 201,
		'cat'	=> 'preferences',
		'status'=> !RECOVERY_MODE,
	];

##########################################################

/**
 * Read and validate the description of an uploaded file.
 *
 * @return array{name: string, tmp_name: string, size: int}|null
 */
function admin_config_appearance_upload(mixed $upload): ?array
{
	if (!is_array($upload))
	{
		return null;
	}

	$name = $upload['name'] ?? null;
	$tmp_name = $upload['tmp_name'] ?? null;
	$size = $upload['size'] ?? null;

	if (!is_string($name) || !is_string($tmp_name))
	{
		return null;
	}

	return [
		'name' => $name,
		'tmp_name' => $tmp_name,
		'size' => is_int($size) ? $size : Ut::integer($size),
	];
}

function admin_config_appearance(Wacko $engine, string $module): void
{
?>
	<h1><?php echo Ut::text($engine->_t_set($module)['title'] ?? ''); ?></h1>
	<br>
	<p>
		<?php echo $engine->_t('AppearanceSettingsInfo');?>
	</p>
	<br>
	<?php
	$action = $_POST['_action'] ?? null;

	// functions
	$valid_color = function (mixed $color): string
	{
		$color = Ut::text($color);

		if (preg_match('/^(
			(\#([a-fA-F\d]{3}|[a-fA-F\d]{6}))|        # color value
				(rgb\((\d{1,3}%?,){2}\d{1,3}%?\))        # rgb triplet
			)$/x', $color))
		{
			return $color;
		}

		return '';
	};

	$remove_file = function (string $file) use ($engine): void
	{
		if (!in_array($file, ['favicon', 'logo']))
		{
			return;
		}

		$yeah['favicon']	= Ut::text($engine->db->site_favicon);
		$yeah['logo']		= Ut::text($engine->db->site_logo);

		$file_name = Ut::file_path(IMAGE_DIR, $yeah[$file]);

		clearstatcache();

		if (unlink($file_name))
		{
			$engine->set_message($engine->_t('FileRemovedFromFS'), 'success');

			$config['site_' . $file]		= '';

			if ($file == 'logo')
			{
				$config['logo_display']		= 0;
				$config['logo_height']		= '';
				$config['logo_width']		= '';
			}

			$engine->db->_set($config);

			// The look of the wiki has changed: the answers that the cache
			// of the web server holds are stale.
			$engine->invalidate_published_cache_all();
		}
		else
		{
			$permissions = substr(sprintf('%o', fileperms($file_name)), -4);
			$engine->set_message('File permissions <code>' . $file_name . '</code> ' . $permissions, 'error');

			$engine->set_message($engine->_t('FileRemovedFromFSError'), 'error');
		}
	};

	$upload_file = function (string $file) use ($engine, $remove_file): void
	{
		if (!in_array($file, ['favicon', 'logo'], true))
		{
			return;
		}

		$upload = admin_config_appearance_upload($_FILES[$file] ?? null);

		if ($upload === null)
		{
			$engine->set_message($engine->_t('UploadNotAPicture'), 'error');
			return;
		}

		$error		= '';
		$orig_name	= basename($upload['name']);
		$tmp_name	= $upload['tmp_name'];

		// 1. check out $data
		$_data	= explode('.', $orig_name);
		$ext	= $_data[count($_data) - 1];
		unset($_data[count($_data) - 1]);

		// 3. extensions
		$ext					= strtolower($ext);

		$engine_extensions = $engine::EXT;
		$image['favicon']		= ['gif', 'ico' , 'jpeg', 'jpe', 'jpg', 'png', 'svg'];
		$image['logo']			= array_values(array_map(
			static fn(mixed $extension): string => Ut::text($extension),
			Ut::array($engine_extensions['bitmap'] ?? [])
		));
		// calculate reasonable filesize: Pixels * Bit Depth
		// - GIF/PNG palette-based images (up to 8-bit)
		// - Non-palette images (JPEG/PNG/TIFF/SVG) are 0, 8, or 16.
		$max_size['favicon']	= 64 * 64 * 8;
		$max_size['logo']		= 1024 * 1024 * 2;

		if (in_array($ext, $image[$file]))
		{
			if (is_writable(IMAGE_DIR . '/'))
			{
				if ($upload['size'] > ($max_size[$file]))
				{
					$error = $engine->_t('UploadMaxSizeReached');
				}

				$size			= Ut::get_image_dimensions($tmp_name);

				// The file is not a picture that the wiki knows:
				// the picture has no size then.
				if ($size === false)
				{
					$size	= ['width' => 0, 'height' => 0];
					$error	= $engine->_t('UploadNotAPicture');
				}

				if ($file === 'favicon')
				{
					if ($size['width'] > 64 || $size['height'] > 64)
					{
						$error = $engine->_t('SiteFaviconTooBig') . ' <code>' . $size['width'] . ' × ' . $size['height'] . $engine->_t('UnitPixel') . '</code>';
					}
				}
				else
				{
					$config['logo_width']			= $size['width'];
					$config['logo_height']			= $size['height'];
				}

				if (!$error)
				{
					// remove old image from FS, extension of new file may differ
					$yeah['favicon']	= Ut::text($engine->db->site_favicon);
					$yeah['logo']		= Ut::text($engine->db->site_logo);

					if ($yeah[$file])
					{
						$remove_file($file);
					}

					$result_name	= $file . '.' . $ext;

					move_uploaded_file($tmp_name, Ut::file_path(IMAGE_DIR, $result_name));
					chmod(Ut::file_path(IMAGE_DIR, $result_name), CHMOD_FILE);

					$config['site_' . $file]		= $result_name;

					$engine->db->_set($config);

					// The look of the wiki has changed: the answers that
					// the cache of the web server holds are stale.
					$engine->invalidate_published_cache_all();

					$engine->set_message($engine->_t('UploadDone'), 'success');
				}
				else
				{
					$engine->set_message($error, 'error');
				}
			}
			else
			{
				$engine->set_message(Ut::perc_replace($engine->_t('DirNotWritable'), '<code>' . IMAGE_DIR . '/' . '</code>'), 'error');
			}
		}
		else
		{
			$engine->set_message($engine->_t('UploadNotAPicture'), 'error');
		}
	};

	// remove logo
	if (isset($_POST['remove_logo']))
	{
		$remove_file('logo');

		$engine->http->redirect($engine->href());
	}

	// remove favicon
	if (isset($_POST['remove_favicon']))
	{
		$remove_file('favicon');

		$engine->http->redirect($engine->href());
	}

	// update settings
	if ($action == 'appearance')
	{
		$logo_upload = admin_config_appearance_upload($_FILES['logo'] ?? null);
		$logo_tmp_name = $logo_upload['tmp_name'] ?? null;

		if (is_string($logo_tmp_name) && is_uploaded_file($logo_tmp_name))
		{
			$upload_file('logo');
		}
		else
		{
			$config['logo_height']			= Ut::integer($_POST['logo_height'] ?? null);
			$config['logo_width']			= Ut::integer($_POST['logo_width'] ?? null);
		}

		$favicon_upload = admin_config_appearance_upload($_FILES['favicon'] ?? null);
		$favicon_tmp_name = $favicon_upload['tmp_name'] ?? null;

		if (is_string($favicon_tmp_name) && is_uploaded_file($favicon_tmp_name))
		{
			$upload_file('favicon');
		}

		$config['logo_display']				= Ut::integer($_POST['logo_display'] ?? null);
		$config['theme_color']				= $valid_color($_POST['theme_color'] ?? null);
		$config['theme']					= $engine->validate_theme(Ut::text($_POST['theme'] ?? null));
		$config['color_scheme']				= max(0, min(2, Ut::integer($_POST['color_scheme'] ?? 0)));

		$config['sticky_rails']				= (int) isset($_POST['sticky_rails']);
		$config['sticky_rail_mode']			= max(0, min(2, Ut::integer($_POST['sticky_rail_mode'] ?? 0)));
		$config['sticky_rail_width']		= max(120, min(400, Ut::integer($_POST['sticky_rail_width'] ?? 220)));
		$config['sticky_toc']				= (int) isset($_POST['sticky_toc']);
		$config['sticky_tree']				= (int) isset($_POST['sticky_tree']);
		$config['sticky_toc_neighbours']	= max(0, min(50, Ut::integer($_POST['sticky_toc_neighbours'] ?? 5)));
		$config['sticky_toc_min']			= max(1, min(20, Ut::integer($_POST['sticky_toc_min'] ?? 2)));
		$config['sticky_toc_comments']		= (int) isset($_POST['sticky_toc_comments']);
		$config['sticky_tree_parent']		= (int) isset($_POST['sticky_tree_parent']);
		$config['sticky_tree_siblings']		= (int) isset($_POST['sticky_tree_siblings']);
		$config['sticky_tree_children']		= (int) isset($_POST['sticky_tree_children']);
		$config['sticky_tree_ancestors']	= (int) isset($_POST['sticky_tree_ancestors']);
		$config['sticky_tree_depth']		= max(1, min(5, Ut::integer($_POST['sticky_tree_depth'] ?? 1)));

		if (isset($_POST['allow_themes']) && is_array($_POST['allow_themes']))
		{
			$allow_themes = array_map(
				static fn(string $theme): string => $engine->validate_theme($theme),
				array_values(array_map(
					static fn(mixed $theme): string => Ut::text($theme),
					Ut::array($_POST['allow_themes'])
				))
			);
			$allow_themes = array_unique($allow_themes);

			$config['allow_themes'] = implode(',', $allow_themes);
		}
		else
		{
			$config['allow_themes'] = '0';
		}

		$config['allow_themes_per_page']	= Ut::integer($_POST['themes_per_page'] ?? null);

		$engine->db->_set($config);

		// The look of the wiki has changed: the answers that the cache of
		// the web server holds are stale.
		$engine->invalidate_published_cache_all();

		$engine->log(1, $engine->_t('AppearanceSettingsUpdated', SYSTEM_LANG));
		$engine->set_message($engine->_t('AppearanceSettingsUpdated'), 'success');
		$engine->http->redirect($engine->href());
	}

	echo $engine->form_open('appearance', ['form_more' => ' enctype="multipart/form-data" ']);

	?>
	<table class="setting formation">
		<colgroup>
			<col span="1">
			<col span="1">
		</colgroup>
		<tr>
			<th colspan="2">
				<br>
				<?php echo $engine->_t('LogoSection');?>
			</th>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<label for="logo"><strong><?php echo $engine->_t('SiteLogo');?></strong><br>
				<small><?php echo $engine->_t('SiteLogoInfo');?></small></label>
			</td>
			<td>
			<?php if (file_exists(Ut::file_path(IMAGE_DIR, $engine->db->site_logo)) && $engine->db->site_logo)
			{?>
				<img src="<?php echo Ut::file_path(IMAGE_DIR, $engine->db->site_logo); ?>" alt="" height="<?php echo $engine->db->logo_height; ?>" width="<?php echo $engine->db->logo_width; ?>"><br>
				<button type="submit" id="remove_logo" name="remove_logo"><?php echo $engine->_t('Remove'); ?></button>
			<?php }
				// SVG format is intentionally excluded ?>
				<input type="file" name="logo" id="logo_upload" accept=".avif, .gif, .jpg, .jxl, .png, .webp, image/avif, image/gif, image/jpeg, image/jxl, image/png, image/svg+xml, image/webp">
			</td>
		</tr>
		<?php
		if ($engine->db->site_logo)
		{
		?>
		<tr class="lined">
			<td colspan="2"></td>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<label for="logo_width"><strong><?php echo $engine->_t('LogoDimensions');?></strong><br>
				<small><?php echo $engine->_t('LogoDimensionsInfo');?></small></label>
			</td>
			<td>
			<?php	// TODO: add option to reset dimensions to default image size
					// + option to 'readonly / disable' input fields
			?>
				<input type="number" min="16" maxlength="3" style="width: 50px;" id="logo_width" name="logo_width" value="<?php echo (int) $engine->db->logo_width;?>"> × <input type="number" min="16" maxlength="3" style="width:50px;" id="logo_height" name="logo_height" value="<?php echo (int) $engine->db->logo_height; ?>"> <?php echo $engine->_t('UnitPixel'); ?>
			</td>
		</tr>
		<?php } ?>
		<tr class="lined">
			<td colspan="2"></td>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<label for="logo_display"><strong><?php echo $engine->_t('LogoDisplayMode');?></strong><br>
				<small><?php echo $engine->_t('LogoDisplayModeInfo');?></small></label>
			</td>
			<td>
				<select id="logo_display" name="logo_display" style="width: 200px;">
					<option value="0" <?php echo ($engine->db->logo_display  == 0  ? ' selected' : ''); ?>><?php echo $engine->_t('LogoOff');?></option>
					<option value="1" <?php echo ($engine->db->logo_display  == 1  ? ' selected' : ''); ?>><?php echo $engine->_t('LogoOnly');?></option>
					<option value="2" <?php echo ($engine->db->logo_display  == 2  ? ' selected' : ''); ?>><?php echo $engine->_t('LogoAndTitle');?></option>
				</select>
			</td>
		</tr>
		<tr>
			<th colspan="2">
				<br>
				<?php echo $engine->_t('FaviconSection');?>
			</th>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<label for="logo"><strong><?php echo $engine->_t('SiteFavicon');?></strong><br>
				<small><?php echo $engine->_t('SiteFaviconInfo');?></small></label>
			</td>
			<td>
			<?php if (file_exists(Ut::file_path(IMAGE_DIR, $engine->db->site_favicon)) && $engine->db->site_favicon)
			{?>
				<img src="<?php echo Ut::file_path(IMAGE_DIR, $engine->db->site_favicon); ?>" alt="Site Favicon" class="favicon"><br>
				<button type="submit" id="remove_favicon" name="remove_favicon"><?php echo $engine->_t('Remove'); ?></button>
			<?php }?>
				<input type="file" name="favicon" id="favicon_upload" accept=".gif, .ico, .jpg, .png, .svg, .webp, image/gif, image/x-icon, image/jpeg, image/png, image/svg+xml, image/webp">
			</td>
		</tr>
		<tr class="lined">
			<td colspan="2"></td>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<label for="theme_color"><strong><?php echo $engine->_t('ThemeColor');?></strong><br>
				<small><?php echo $engine->_t('ThemeColorInfo');?></small></label>
			</td>
			<td>
				<input type="color" id="theme_color" name="theme_color" value="<?php echo Ut::html($engine->db->theme_color);?>">
			</td>
		</tr>
		<tr class="lined">
			<td colspan="2"></td>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<label for="color_scheme"><strong><?php echo $engine->_t('ColorScheme');?></strong><br>
				<small><?php echo $engine->_t('ColorSchemeInfo');?></small></label>
			</td>
			<td>
				<select id="color_scheme" name="color_scheme" style="width: 200px;">
					<option value="0"<?php echo ((int) ($engine->db->color_scheme ?? 0) === 0 ? ' selected' : '');?>><?php echo $engine->_t('ColorSchemeAuto');?></option>
					<option value="1"<?php echo ((int) ($engine->db->color_scheme ?? 0) === 1 ? ' selected' : '');?>><?php echo $engine->_t('ColorSchemeLight');?></option>
					<option value="2"<?php echo ((int) ($engine->db->color_scheme ?? 0) === 2 ? ' selected' : '');?>><?php echo $engine->_t('ColorSchemeDark');?></option>
				</select>
			</td>
		</tr>
		<tr>
			<th colspan="2">
				<br>
				<?php echo $engine->_t('LayoutSection');?>
			</th>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<label for="theme"><strong><?php echo $engine->_t('Theme');?></strong><br>
				<small><?php echo $engine->_t('ThemeInfo');?></small></label>
			</td>
			<td>
				<select id="theme" name="theme">
				<?php
					$themes = $engine->available_themes();

					foreach ($themes as $theme)
					{
						echo '<option value="' . $theme . '" ' . ($engine->db->theme == $theme ? 'selected' : '') . '>' . $theme . '</option>';
					}
				?>
				</select>
			</td>
		</tr>
		<tr class="lined">
			<td colspan="2"></td>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<label for=""><strong><?php echo $engine->_t('ThemesAllowed');?></strong><br>
				<small><?php echo $engine->_t('ThemesAllowedInfo');?></small></label>
			</td>
			<td>
			<?php
				if (isset($engine->db->allow_themes))
				{
					$theme_list = explode(',', (string) $engine->db->allow_themes);
				}
				else
				{
					$theme_list= [];
				}

				$themes = $engine->available_themes();

				echo "<table>\n\t<tr>\n";

				foreach ($themes as $n => $theme)
				{
					echo	"\t\t<td>\n\t\t\t" . '<input type="checkbox" name="allow_themes[' . $n . ']" id="theme_' . $n . '" value="' . $theme . '" ' . (in_array($theme, $theme_list) ? ' checked' : ''). '>' . "\n\t\t\t" .
							'<label for="theme_' . $n . '">' . $theme . '</label>' . "\n\t\t</td>\n";

					// modulus operator: every third loop add a break
					if ($n % 3 == 0)
					{
						echo "\t</tr>\n\t<tr>\n";
					}
				}

				echo "\t</tr>\n</table>";
				?>
			</td>
		</tr>
		<tr class="lined">
			<td colspan="2"></td>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<strong><?php echo $engine->_t('ThemesPerPage');?></strong><br>
				<small><?php echo $engine->_t('ThemesPerPageInfo');?></small>
			</td>
			<td>
				<input type="radio" id="themes_per_page_on" name="themes_per_page" value="1"<?php echo ($engine->db->allow_themes_per_page == 1 ? ' checked' : '');?>>
				<label for="themes_per_page_on"><?php echo $engine->_t('On');?></label>
				<input type="radio" id="themes_per_page_off" name="themes_per_page" value="0"<?php echo ($engine->db->allow_themes_per_page == 0 ? ' checked' : '');?>>
				<label for="themes_per_page_off"><?php echo $engine->_t('Off');?></label>
			</td>
		</tr>
		<tr>
			<th colspan="2">
				<br>
				<?php echo $engine->_t('NavigationSection');?>
			</th>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<strong><?php echo $engine->_t('StickyRails');?></strong><br>
				<small><?php echo $engine->_t('StickyRailsInfo');?></small>
			</td>
			<td>
				<input type="checkbox" id="sticky_rails" name="sticky_rails" value="1"<?php echo (!empty($engine->db->sticky_rails) ? ' checked' : '');?>>
				<label for="sticky_rails"><?php echo $engine->_t('On');?></label>
			</td>
		</tr>
		<tr class="lined">
			<td colspan="2"></td>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<label for="sticky_rail_mode"><strong><?php echo $engine->_t('StickyRailMode');?></strong><br>
				<small><?php echo $engine->_t('StickyRailModeInfo');?></small></label>
			</td>
			<td>
				<select id="sticky_rail_mode" name="sticky_rail_mode" style="width: 280px;">
					<option value="0"<?php echo ((int) ($engine->db->sticky_rail_mode ?? 0) === 0 ? ' selected' : '');?>><?php echo $engine->_t('StickyRailModeAuto');?></option>
					<option value="1"<?php echo ((int) ($engine->db->sticky_rail_mode ?? 0) === 1 ? ' selected' : '');?>><?php echo $engine->_t('StickyRailModeOutside');?></option>
					<option value="2"<?php echo ((int) ($engine->db->sticky_rail_mode ?? 0) === 2 ? ' selected' : '');?>><?php echo $engine->_t('StickyRailModeInside');?></option>
				</select>
			</td>
		</tr>
		<tr class="lined">
			<td colspan="2"></td>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<label for="sticky_rail_width"><strong><?php echo $engine->_t('StickyRailWidth');?></strong><br>
				<small><?php echo $engine->_t('StickyRailWidthInfo');?></small></label>
			</td>
			<td>
				<input type="number" id="sticky_rail_width" name="sticky_rail_width" min="120" max="400" value="<?php echo (int) ($engine->db->sticky_rail_width ?? 220);?>" size="4">
				<?php echo $engine->_t('UnitPixel');?>
			</td>
		</tr>
		<tr class="lined">
			<td colspan="2"></td>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<strong><?php echo $engine->_t('StickyToc');?></strong><br>
				<small><?php echo $engine->_t('StickyTocInfo');?></small>
			</td>
			<td>
				<input type="checkbox" id="sticky_toc" name="sticky_toc" value="1"<?php echo (!empty($engine->db->sticky_toc) ? ' checked' : '');?>>
				<label for="sticky_toc"><?php echo $engine->_t('StickyTocEnable');?></label>
				<br>
				<input type="checkbox" id="sticky_toc_comments" name="sticky_toc_comments" value="1"<?php echo (!empty($engine->db->sticky_toc_comments) ? ' checked' : '');?>>
				<label for="sticky_toc_comments"><?php echo $engine->_t('StickyTocComments');?></label>
				<br>
				<label for="sticky_toc_neighbours"><?php echo $engine->_t('StickyTocNeighbours');?></label>
				<input type="number" id="sticky_toc_neighbours" name="sticky_toc_neighbours" min="0" max="50" value="<?php echo (int) ($engine->db->sticky_toc_neighbours ?? 5);?>" size="3">
				<small><?php echo $engine->_t('StickyTocNeighboursTip');?></small>
				<br>
				<label for="sticky_toc_min"><?php echo $engine->_t('StickyTocMin');?></label>
				<input type="number" id="sticky_toc_min" name="sticky_toc_min" min="1" max="20" value="<?php echo (int) ($engine->db->sticky_toc_min ?? 2);?>" size="3">
			</td>
		</tr>
		<tr class="lined">
			<td colspan="2"></td>
		</tr>
		<tr class="hl-setting">
			<td class="label">
				<strong><?php echo $engine->_t('StickyTree');?></strong><br>
				<small><?php echo $engine->_t('StickyTreeInfo');?></small>
			</td>
			<td>
				<input type="checkbox" id="sticky_tree" name="sticky_tree" value="1"<?php echo (!empty($engine->db->sticky_tree) ? ' checked' : '');?>>
				<label for="sticky_tree"><?php echo $engine->_t('StickyTreeEnable');?></label>
				<br>
				<input type="checkbox" id="sticky_tree_parent" name="sticky_tree_parent" value="1"<?php echo (!empty($engine->db->sticky_tree_parent) ? ' checked' : '');?>>
				<label for="sticky_tree_parent"><?php echo $engine->_t('StickyTreeParent');?></label>
				<br>
				<input type="checkbox" id="sticky_tree_siblings" name="sticky_tree_siblings" value="1"<?php echo (!empty($engine->db->sticky_tree_siblings) ? ' checked' : '');?>>
				<label for="sticky_tree_siblings"><?php echo $engine->_t('StickyTreeSiblings');?></label>
				<br>
				<input type="checkbox" id="sticky_tree_children" name="sticky_tree_children" value="1"<?php echo (!empty($engine->db->sticky_tree_children) ? ' checked' : '');?>>
				<label for="sticky_tree_children"><?php echo $engine->_t('StickyTreeChildren');?></label>
				<br>
				<input type="checkbox" id="sticky_tree_ancestors" name="sticky_tree_ancestors" value="1"<?php echo (!empty($engine->db->sticky_tree_ancestors) ? ' checked' : '');?>>
				<label for="sticky_tree_ancestors"><?php echo $engine->_t('StickyTreeAncestors');?></label>
				<br>
				<label for="sticky_tree_depth"><?php echo $engine->_t('StickyTreeDepth');?></label>
				<input type="number" id="sticky_tree_depth" name="sticky_tree_depth" min="1" max="5" value="<?php echo (int) ($engine->db->sticky_tree_depth ?? 1);?>" size="3">
			</td>
		</tr>
	</table>
	<br>
	<div class="center">
		<button type="submit" id="submit"><?php echo $engine->_t('SaveButton');?></button>
		<button type="reset" id="button"><?php echo $engine->_t('ResetButton');?></button>
	</div>
<?php
	echo $engine->form_close();
}

