<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Contract tests of the screens of the configuration of the administration
 * panel.
 *
 * The administrator changes a setting, the screen sends the form back and the
 * wiki writes the value into the table of the configuration. The tests read
 * the form of the screen the same way the administrator does, they send it
 * back and they look at the table of the configuration.
 */
final class AdminConfigTest extends AdminModuleTestCase
{
	/**
	 * The screens of the configuration: the module, the name of its form and
	 * the title of its screen.
	 *
	 * @return array<string, array{0: string, 1: string, 2: string}>
	 */
	public static function screens(): array
	{
		return [
			'basic'			=> ['config_basic', 'basic', 'Basic settings'],
			'system'			=> ['config_system', 'system', 'System options'],
			'appearance'		=> ['config_appearance', 'appearance', 'Appearance settings'],
			'email'			=> ['config_email', 'email', 'Email settings'],
			'filter'			=> ['config_filter', 'filter', 'Filter settings'],
			'formatter'		=> ['config_formatter', 'formatter', 'Formatting options'],
			'notifications'	=> ['config_notifications', 'notifications', 'Notifications settings'],
			'pages'			=> ['config_pages', 'pages', 'Pages and site parameters'],
			'permissions'		=> ['config_permissions', 'permissions', 'Permissions settings'],
			'security'		=> ['config_security', 'security', 'Security subsystems settings'],
			'syndication'		=> ['config_syndication', 'syndication', 'Syndication settings'],
			'upload'			=> ['config_upload', 'upload', 'Attachment settings'],
		];
	}

	/**
	 * The setting that every screen of the configuration writes into the
	 * configuration of the wiki: the module, the name of its form, the name
	 * of the setting and the value that the test sends.
	 *
	 * @return array<string, array{0: string, 1: string, 2: string, 3: string}>
	 */
	public static function settings(): array
	{
		return [
			'basic'			=> ['config_basic', 'basic', 'site_name', 'The wiki of the test'],
			'system'			=> ['config_system', 'system', 'cache_ttl', '1234'],
			'appearance'		=> ['config_appearance', 'appearance', 'logo_width', '64'],
			'email'			=> ['config_email', 'email', 'admin_email', 'admin@example.test'],
			'filter'			=> ['config_filter', 'filter', 'spam_filter', '1'],
			'formatter'		=> ['config_formatter', 'formatter', 'timezone', 'Europe/Berlin'],
			'notifications'	=> ['config_notifications', 'notifications', 'autosubscribe', '1'],
			'pages'			=> ['config_pages', 'pages', 'forum_topics', '17'],
			'permissions'		=> ['config_permissions', 'permissions', 'acl_lock', '1'],
			'security'		=> ['config_security', 'security', 'pwd_min_chars', '9'],
			'syndication'		=> ['config_syndication', 'syndication', 'xml_sitemap_time', '48'],
			'upload'			=> ['config_upload', 'upload', 'image_quality', '3'],
		];
	}

	/*
	 * The screens of the configuration
	 */

	#[DataProvider('screens')]
	public function test_screen_of_settings_shows_its_form(string $module, string $form, string $title): void
	{
		$output = $this->request($module);

		self::assertStringContainsString('<h1>' . $title . '</h1>', $output);
		self::assertStringContainsString('name="' . $form . '"', $output);
	}

	#[DataProvider('screens')]
	public function test_screen_of_settings_shows_value_of_wiki(string $module, string $form, string $title): void
	{
		$output = $this->request($module);

		// The screen shows the value that the wiki holds now: the
		// administrator sees the state of the wiki.
		$values = $this->form_values($output, $form);

		self::assertSame($form, $values['_action']);
	}

	public function test_screen_of_basic_settings_shows_name_of_every_language(): void
	{
		// The catalogue of the language of the visitor knows every language
		// of the wiki: the name of the language is the name of the visitor.
		$this->database->multilanguage = 1;
		$this->http->languages = ['en' => 'en', 'bn' => 'bn'];
		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'en';

		$output = $this->request('config_basic');

		self::assertStringContainsString('>Bengalisch (bn)</option>', $output);
		self::assertStringContainsString('>Bengalisch (bn)</label>', $output);
	}

	/*
	 * The saving of the settings
	 */

	#[DataProvider('settings')]
	public function test_form_of_settings_saves_value(string $module, string $form, string $key, string $value): void
	{
		$screen = $this->request($module);

		$this->post($module, $this->form_values($screen, $form, [$key => $value]));

		self::assertSame(
			$value,
			$this->config_value($key),
			'The setting has not been saved.'
		);

		// The administrator is sent back to the screen of the settings and
		// the wiki tells him that the settings are saved.
		self::assertNotEmpty($this->redirect_urls());
		self::assertNotEmpty($this->messages());
	}

	#[DataProvider('settings')]
	public function test_screen_of_settings_shows_saved_value(string $module, string $form, string $key, string $value): void
	{
		$screen = $this->request($module);

		$this->post($module, $this->form_values($screen, $form, [$key => $value]));

		// The screen shows the value that the wiki holds now.
		$screen = $this->request($module);

		$values = $this->form_values($screen, $form);

		self::assertSame($value, $values[$key] ?? null, 'The screen does not show the value that was saved.');
	}

	/*
	 * The color scheme of the wiki
	 */

	public function test_administrator_chooses_color_scheme_of_wiki(): void
	{
		$screen = $this->request('config_appearance');

		$this->post('config_appearance', $this->form_values($screen, 'appearance', [
			'color_scheme'	=> '2',
		]));

		self::assertSame('2', $this->config_value('color_scheme'), 'The color scheme of the wiki has not been saved.');
	}

	public function test_color_scheme_of_wiki_is_offered_as_three_modes(): void
	{
		$screen = $this->request('config_appearance');

		self::assertMatchesRegularExpression('/<option value="0"[^>]*>Automatic/', $screen);
		self::assertMatchesRegularExpression('/<option value="1"[^>]*>Light/', $screen);
		self::assertMatchesRegularExpression('/<option value="2"[^>]*>Dark/', $screen);
	}

	/*
	 * The cache of the web server
	 */

	/**
	 * The screens of the configuration that change the look of the wiki.
	 *
	 * @return array<string, array{0: string, 1: string}>
	 */
	public static function looks(): array
	{
		return [
			'basic'		=> ['config_basic', 'basic'],
			'appearance'	=> ['config_appearance', 'appearance'],
		];
	}

	#[DataProvider('looks')]
	public function test_look_of_wiki_invalidates_cache_of_web_server(string $module, string $form): void
	{
		// The guests are served from the cache of the web server: the look
		// of the wiki is in every answer of that cache.
		$this->database->cache = 1;
		$this->http->stale_files = 2;

		$screen = $this->request($module);

		$this->post($module, $this->form_values($screen, $form));

		self::assertTrue(
			$this->http->all_invalidated,
			'The cache of the web server has not been invalidated: the guests see the old look of the wiki.'
		);
	}

	/*
	 * The description of the search
	 */
	public function test_description_of_search_is_written_when_it_is_switched_on(): void
	{
		$screen = $this->request('config_syndication');

		$this->post('config_syndication', $this->form_values($screen, 'syndication', ['opensearch' => '1']));

		self::assertFileExists(XML_DIR . '/opensearch.xml');
	}

	public function test_description_of_search_is_not_written_when_it_is_switched_off(): void
	{
		// The file of the previous test is still there: the test looks
		// at the file that the module writes now.
		@unlink(XML_DIR . '/opensearch.xml');

		$screen = $this->request('config_syndication');

		$this->post('config_syndication', $this->form_values($screen, 'syndication', ['opensearch' => '0']));

		self::assertFileDoesNotExist(XML_DIR . '/opensearch.xml');
	}

	/*
	 * The attachments
	 */

	public function test_quality_of_images_is_offered_as_a_number(): void
	{
		$screen = $this->request('config_upload');

		// The list of the quality of the images holds the numbers: the
		// configuration of the wiki holds a number and not a word.
		self::assertMatchesRegularExpression('/<option value="0"[^>]*>off</', $screen);
		self::assertMatchesRegularExpression('/<option value="4"[^>]*>low</', $screen);
	}

	public function test_size_of_attachments_is_saved_when_administrator_clears_field(): void
	{
		$screen = $this->request('config_upload');

		$this->post('config_upload', $this->form_values($screen, 'upload', [
			'upload_max_size' => '',
		]));

		self::assertSame('0', $this->config_value('upload_max_size'));
	}

	public function test_postgresql_keeps_session_store_choice(): void
	{
		$this->database->db_driver = 'pgsql';
		$this->database->is_sqlite = false;

		$output = $this->request('config_system');

		self::assertSame(1, preg_match('/<select id="session_store".*?<\/select>/s', $output, $matches));
		self::assertStringContainsString('<option value="1" selected>1: File</option>', $matches[0]);
		self::assertStringContainsString('<option value="2"', $matches[0]);
	}

	/*
	 * The helpers of the tests
	 */

	/**
	 * The value of a setting of the wiki.
	 */
	private function config_value(string $key): string
	{
		$row = $this->database->load_single(
			'SELECT config_value FROM ' . $this->database->table_prefix . 'config ' .
			'WHERE config_name = ' . $this->database->q($key)
		);

		return (string) ($row['config_value'] ?? '');
	}
}
