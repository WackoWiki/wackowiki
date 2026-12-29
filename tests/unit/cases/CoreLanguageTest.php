<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The language and the dates of the core of the wiki.
 *
 * The wiki speaks many languages: the message sets, the languages of the
 * pages and of the visitors, the themes and the toolbar. The times of the
 * wiki are the times of the server of the wiki: the core reads them in the
 * time zone of the wiki and writes them in the time zone of the visitor.
 *
 * The cluster holds the helpers that the other methods of the core use: the
 * names of the themes, the patterns of the dates, the direction of a language
 * and the files of the feeds.
 */
final class CoreLanguageTest extends CoreTestCase
{
	/*
	 * The languages of the wiki
	 */

	public function test_wiki_speaks_language_of_visitor(): void
	{
		self::assertTrue($this->engine->known_language('en'), 'The wiki does not know its own language.');
		self::assertFalse($this->engine->known_language('xx'), 'The wiki knows a language that it does not have.');
		self::assertFalse($this->engine->known_language(''), 'The wiki knows the empty language.');
	}

	public function test_language_of_visitor_is_validated_against_languages_of_wiki(): void
	{
		self::assertSame('en', $this->engine->validate_language('en'));
		self::assertSame('en', $this->engine->validate_language('xx'), 'The wiki kept a language that it does not have.');
	}

	public function test_language_of_visitor_is_language_of_their_profile(): void
	{
		$this->login_as('TestUser');

		self::assertSame('en', $this->engine->get_user_language());
	}

	public function test_language_of_visitor_falls_back_to_language_of_browser(): void
	{
		// The visitor has no language of their own: the language of the
		// browser of the visitor is the language of the wiki.
		$this->engine->sess->user_profile = ['user_name' => 'TestUser'];

		self::assertSame('en', $this->engine->get_user_language());
	}

	public function test_language_of_page_is_language_of_request(): void
	{
		$this->engine->page_lang = 'en';

		self::assertSame('en', $this->engine->determine_lang());
	}

	public function test_language_of_page_falls_back_to_language_of_visitor(): void
	{
		// The page has no language: the language of the visitor is the
		// language of the page.
		$this->engine->page_lang = 'xx';

		self::assertSame('en', $this->engine->determine_lang());
	}

	public function test_language_of_page_is_set(): void
	{
		self::assertTrue($this->engine->set_page_lang('en'));
		self::assertSame('en', $this->engine->page_lang);
	}

	public function test_language_of_page_is_not_set_without_a_language(): void
	{
		self::assertFalse($this->engine->set_page_lang(''), 'The core set a language that it does not have.');
	}

	public function test_language_of_request_is_resolved_for_page(): void
	{
		// The language of the request is the language of the visitor when
		// the request asks for no language.
		$this->engine->user_lang = 'en';

		$_REQUEST['lang'] = 'xx';

		$this->login_as('TestUser');

		$this->engine->save_page('TestPage', 'the body of the page', 'Test Page');

		self::assertSame(
			'en',
			$this->page_row('TestPage')['page_lang'],
			'The page took the language of the request.'
		);
	}

	public function test_message_set_of_language_is_loaded(): void
	{
		$this->engine->load_translation('en');

		self::assertArrayHasKey('en', $this->engine->translations);
		self::assertNotEmpty($this->engine->translations['en'], 'The message set of the language is empty.');
	}

	public function test_scheme_of_language_is_loaded(): void
	{
		$this->engine->load_translation('en');
		$this->engine->load_lang('en');

		self::assertArrayHasKey('en', $this->engine->languages);
		self::assertSame('en', $this->engine->languages['en']['LANG']);
	}

	public function test_a_message_is_translated(): void
	{
		self::assertSame(
			'Search',
			(string) $this->engine->_t('SearchButton'),
			'The wiki does not translate the message of the search.'
		);
	}

	public function test_an_unknown_message_is_empty(): void
	{
		self::assertSame(
			'',
			$this->engine->_t('ThisKeyDoesNotExist'),
			'The wiki answered with a message that it does not have.'
		);
	}

	public function test_a_message_set_is_translated(): void
	{
		$licenses = $this->engine->_t_set('LicenseIds');

		self::assertNotEmpty($licenses, 'The wiki does not know the licences of the wiki.');
	}

	public function test_an_unknown_message_set_is_empty(): void
	{
		self::assertSame(
			[],
			$this->engine->_t_set('ThisKeyDoesNotExist'),
			'The wiki answered with a message set that it does not have.'
		);
	}

	public function test_a_message_set_is_not_a_message(): void
	{
		// The message sets hold lists, they are no messages: the wiki
		// answers with an empty text when a message set is asked for as
		// a message.
		self::assertSame('', $this->engine->_t('LicenseIds'));
	}

	public function test_a_message_is_formatted(): void
	{
		// The message of the wiki goes through the formatter of the wiki.
		self::assertStringContainsString(
			'Change password',
			$this->engine->format_t('YouWantChangePassword'),
			'The formatted message is not the message of the wiki.'
		);
	}

	public function test_direction_of_a_language_is_known(): void
	{
		self::assertSame('ltr', Wacko::get_direction('en'));
		self::assertSame('rtl', Wacko::get_direction('ar'));
		self::assertSame('ltr', Wacko::get_direction(''));
	}

	public function test_charset_of_wiki_is_utf8(): void
	{
		self::assertSame('utf-8', $this->engine->get_charset());
	}

	public function test_favicon_of_wiki_is_icon_of_theme(): void
	{
		// The wiki has no icon of its own: the icon of the theme is the
		// icon of the wiki.
		self::assertStringEndsWith(
			'icon/favicon.ico',
			$this->engine->get_favicon(),
			'The icon of the wiki is not the icon of the theme.'
		);
	}

	public function test_favicon_of_wiki_is_icon_of_wiki(): void
	{
		$this->database->site_favicon = 'favicon.png';

		self::assertStringEndsWith(
			'image/favicon.png',
			$this->engine->get_favicon(),
			'The icon of the wiki is not the icon of the wiki.'
		);
	}

	public function test_file_of_feed_of_wiki_has_name_of_wiki(): void
	{
		self::assertStringEndsWith(
			'changes_mywikisite.xml',
			$this->engine->get_xml_file('changes'),
			'The file of the feed does not have the name of the wiki.'
		);
	}

	public function test_list_of_languages_of_wiki_is_shown(): void
	{
		$html = $this->engine->show_select_lang('user_lang', 'en', true);

		self::assertStringContainsString('<select id="user_lang" name="user_lang">', $html);
		self::assertStringContainsString('<option value="en" selected >', $html);
		self::assertStringContainsString('<label for="user_lang">', $html);
	}

	/*
	 * The names of the languages
	 */

	public function test_name_of_a_language_is_known(): void
	{
		self::assertSame('English', $this->engine->language_name('en'));
	}

	public function test_name_of_a_language_that_catalogue_of_visitor_does_not_know_is_name_of_english(): void
	{
		// The catalogue of the language of the visitor knows every language
		// of the wiki: the names of English complete it when a catalogue
		// does not know a language.
		$this->database->multilanguage = 1;
		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'en';

		// The catalogue of the visitor does not know the language.
		$this->engine->load_translation('de');
		unset($this->engine->translations['de']['LanguageArray']['bn']);

		self::assertSame('Bengali', $this->engine->language_name('bn'));
	}

	public function test_name_of_a_language_is_name_of_catalogue_of_visitor(): void
	{
		// The catalogue of the language of the visitor knows every language
		// of the wiki: the name of the language is the name of the visitor.
		$this->database->multilanguage = 1;
		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'en';

		self::assertSame('Bengalisch', $this->engine->language_name('bn'));
	}

	public function test_name_of_a_language_that_no_catalogue_knows_is_code_of_language(): void
	{
		self::assertSame('xx', $this->engine->language_name('xx'));
	}

	public function test_list_of_languages_of_wiki_shows_name_of_every_language(): void
	{
		// The list of the languages holds the name of every language of the
		// wiki: the name comes from the catalogue of the visitor.
		$this->database->multilanguage = 1;
		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'en';
		$this->http->languages = ['en' => 'en', 'bn' => 'bn'];

		$html = $this->engine->show_select_lang('user_lang', 'en', true);

		self::assertStringContainsString('<option value="bn" >Bengalisch (bn)</option>', $html);
	}

	/*
	 * The themes and the toolbar
	 */

	public function test_wiki_has_themes(): void
	{
		$themes = $this->engine->available_themes();

		self::assertNotSame([], $themes, 'The wiki has no theme.');
		self::assertContains('default', $themes);
	}

	public function test_theme_of_wiki_is_validated_against_themes_of_wiki(): void
	{
		self::assertSame('default', $this->engine->validate_theme('default'));
		self::assertSame('default', $this->engine->validate_theme('no-such-theme'), 'The wiki kept a theme that it does not have.');
	}

	public function test_toolbar_of_visitor_is_validated_against_toolbar_of_wiki(): void
	{
		[$toolbar, $invalid] = $this->engine->validate_toolbar(['bold', 'italic', 'bold']);

		self::assertSame(['bold', 'italic'], $toolbar, 'The toolbar of the visitor holds a tool twice.');
		self::assertFalse($invalid, 'The toolbar of the visitor holds a tool that the wiki does not know.');
	}

	public function test_toolbar_of_visitor_has_no_tool_that_wiki_does_not_know(): void
	{
		[$toolbar, $invalid] = $this->engine->validate_toolbar(['bold', 'no-such-tool']);

		self::assertSame(['bold'], $toolbar, 'The toolbar of the visitor holds a tool that the wiki does not know.');
		self::assertTrue($invalid, 'The toolbar of the visitor holds a tool that the wiki does not know.');
	}

	public function test_version_of_wiki_is_known(): void
	{
		self::assertSame(WACKO_VERSION, $this->engine->get_wacko_version());
	}

	public function test_ids_of_wiki_are_sanitized(): void
	{
		self::assertSame('1, 2, 3', $this->engine->ids_string([1, 2, 3]));
		self::assertSame('1, 2', $this->engine->ids_string(['1', '2']));

		// The list of no id is never empty: a query with an empty list
		// ("IN ()") is a syntax error in MySQL.
		self::assertSame('0', $this->engine->ids_string([]));
	}

	/*
	 * The language of a page
	 */

	public function test_language_of_a_new_page_is_language_of_visitor(): void
	{
		// The core resolves the language of a new page (resolve_language):
		// the language of the visitor is the language of the page when the
		// visitor does not ask for another one.
		$this->login_as('TestUser');

		$this->engine->save_page('TheNewPage', 'The body of the new page.');

		$page = $this->page_row('TheNewPage');

		self::assertNotNull($page, 'The page was not written.');
		self::assertSame('en', $page['page_lang'], 'The language of the new page is not the language of the visitor.');
	}

	public function test_language_of_a_new_page_is_language_of_request(): void
	{
		$this->login_as('TestUser');

		$_REQUEST['lang'] = 'en';

		$this->engine->save_page('TheNewPage', 'The body of the new page.');

		unset($_REQUEST['lang']);

		$page = $this->page_row('TheNewPage');

		self::assertNotNull($page, 'The page was not written.');
		self::assertSame('en', $page['page_lang'], 'The language of the new page is not the language of the request.');
	}

	public function test_language_of_a_new_page_falls_back_to_language_of_visitor(): void
	{
		$this->login_as('TestUser');

		// The visitor asks for a language that the wiki does not know: the
		// language of the visitor is the language of the new page.
		$_REQUEST['lang'] = 'xx';

		$this->engine->save_page('TheNewPage', 'The body of the new page.');

		unset($_REQUEST['lang']);

		$page = $this->page_row('TheNewPage');

		self::assertNotNull($page, 'The page was not written.');
		self::assertSame('en', $page['page_lang'], 'The language of the new page is not the language of the visitor.');
	}

	public function test_language_of_a_new_page_is_language_that_core_is_given(): void
	{
		$this->login_as('TestUser');

		$this->engine->save_page('TheNewPage', 'The body of the new page.', '', '', false, 0, 0, 0, 'en');

		$page = $this->page_row('TheNewPage');

		self::assertNotNull($page, 'The page was not written.');
		self::assertSame('en', $page['page_lang'], 'The language of the new page is not the language that the core was given.');
	}

	/*
	 * The dates and the numbers
	 */

	public function test_time_of_wiki_is_read_as_utc(): void
	{
		self::assertSame(
			strtotime('2024-01-02 03:04:05 UTC'),
			$this->engine->utc2time('2024-01-02 03:04:05 UTC')
		);
	}

	public function test_time_of_wiki_is_read(): void
	{
		self::assertSame(
			strtotime('2024-01-02 03:04:05 UTC'),
			$this->engine->sql2time('2024-01-02 03:04:05')
		);
	}

	public function test_time_of_wiki_that_is_not_there_is_zero(): void
	{
		self::assertSame(0, $this->engine->sql2time('0000-00-00 00:00:00'));
	}

	public function test_date_and_time_of_wiki_are_read(): void
	{
		$date = '';
		$time = '';

		$this->engine->sql2datetime('2024-01-02 03:04:05', $date, $time);

		self::assertNotSame('', $date, 'The date of the wiki is empty.');
		self::assertStringContainsString('2024', $date);
		self::assertStringContainsString('03:04', $time);
	}

	public function test_precise_time_of_wiki_is_read(): void
	{
		self::assertStringContainsString(
			'03:04:05',
			$this->engine->sql2precisetime('2024-01-02 03:04:05'),
			'The precise time of the wiki does not hold the seconds.'
		);
	}

	public function test_time_of_wiki_is_written(): void
	{
		self::assertStringContainsString(
			'03:04',
			$this->engine->sql_time_format('2024-01-02 03:04:05'),
			'The time of the wiki is wrong.'
		);
	}

	public function test_time_zone_of_wiki_is_validated(): void
	{
		self::assertSame('Europe/Berlin', $this->engine->validate_timezone('Europe/Berlin'));
		self::assertSame('UTC', $this->engine->validate_timezone('No/Such_Zone'), 'The wiki kept a time zone that it does not know.');
	}

	public function test_list_of_time_zones_of_wiki_is_known(): void
	{
		$zones = $this->engine->timezone_list();

		self::assertArrayHasKey('UTC', $zones);
		self::assertStringContainsString('UTC', $zones['UTC']);
	}

	public function test_offset_of_a_time_zone_is_written(): void
	{
		self::assertSame('UTC +01:00', $this->engine->format_UTC_offset(3600));
		self::assertSame('UTC -05:00', $this->engine->format_UTC_offset(-18000));
		self::assertSame('UTC ', $this->engine->format_UTC_offset(0));
	}

	public function test_name_of_a_time_zone_is_written(): void
	{
		self::assertSame(
			'Europe, Berlin',
			$this->engine->format_timezone_name('Europe/Berlin'),
			'The name of the time zone is not the name that the visitor knows.'
		);
	}

	public function test_date_of_wiki_is_validated(): void
	{
		self::assertTrue($this->engine->validate_date('2024-01-02'));
		self::assertFalse($this->engine->validate_date('2024-02-30'), 'The wiki accepted a day that does not exist.');
		self::assertFalse($this->engine->validate_date('the first of January'), 'The wiki accepted a date that is not a date.');
	}

	public function test_pattern_of_date_of_wiki_is_known(): void
	{
		self::assertNotSame('', $this->engine->date_pattern(), 'The wiki has no pattern for its dates.');
	}

	public function test_patterns_of_dates_of_wiki_are_known(): void
	{
		$formats = $this->engine->available_date_formats();

		self::assertArrayHasKey('default', $formats);
		self::assertArrayHasKey('ISO 8601', $formats);
		self::assertSame('y-MM-dd', $formats['ISO 8601']);
	}

	public function test_number_of_wiki_is_written(): void
	{
		self::assertSame('1,234', $this->engine->number_format(1234));
		self::assertSame('1,234.57', $this->engine->number_format(1234.567, 2));
	}

	public function test_time_that_has_passed_is_written(): void
	{
		// The core reads the time of the server: the test pins the message,
		// not the moment.
		$interval = $this->engine->get_time_interval(time() - 7200);

		self::assertNotSame('', $interval);
		self::assertStringContainsString('2', $interval);
	}

	public function test_time_that_has_passed_is_written_without_word_ago(): void
	{
		$interval = $this->engine->get_time_interval(time() - 7200, true);

		self::assertStringNotContainsString('ago', $interval, 'The time that has passed still holds the word ago.');
		self::assertStringContainsString('2', $interval);
	}
}
