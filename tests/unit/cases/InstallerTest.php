<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Unit tests for the helpers of the installer.
 *
 * The installer of src/setup/ runs before the wiki exists. Its helpers are
 * the only code of the wiki that a user meets before anything works, so a
 * defect in them leaves a broken installation behind.
 */
final class InstallerTest extends SetupTestCase
{
	/*
	 * The configuration file
	 */

	public function test_configuration_file_is_valid_php(): void
	{
		$code = array_to_str([
			'base_url' => 'https://example.org/wiki/',
			'db_driver' => 'sqlite',
			'sql_mode' => 0,
		]);

		$file = $this->temporary_directory('config') . '/config.php';

		self::assertNotFalse(file_put_contents($file, "<?php\n" . $code));

		$wacko_config = [];

		require $file;

		self::assertSame([
			'base_url' => 'https://example.org/wiki/',
			'db_driver' => 'sqlite',
			'sql_mode' => 0,
		], $wacko_config);
	}

	public function test_configuration_file_holds_nested_arrays(): void
	{
		// The nested arrays are written as a second assignment. A nested
		// array of a nested array has to keep its path, otherwise the
		// value ends up in the wrong place of the configuration.
		$code = array_to_str([
			'base_url' => 'https://example.org/wiki/',
			'groups' => [
				'Administrators' => [1, 2],
			],
			'pages' => [
				'defaults' => [
					'read' => true,
				],
			],
		]);

		$file = $this->temporary_directory('config') . '/config.php';

		self::assertNotFalse(file_put_contents($file, "<?php\n" . $code));

		$wacko_config = [];

		require $file;

		self::assertSame([
			'base_url' => 'https://example.org/wiki/',
			'groups' => [
				'Administrators' => [1, 2],
			],
			'pages' => [
				'defaults' => [
					'read' => true,
				],
			],
		], $wacko_config);
	}

	public function test_configuration_file_keeps_type_of_value(): void
	{
		$code = array_to_str([
			'number' => 42,
			'float' => 1.5,
			'true' => true,
			'false' => false,
			'null' => null,
			'text' => "a 'quote' and a \\backslash",
		]);

		$file = $this->temporary_directory('config') . '/config.php';

		self::assertNotFalse(file_put_contents($file, "<?php\n" . $code));

		$wacko_config = [];

		require $file;

		self::assertSame([
			'number' => 42,
			'float' => 1.5,
			'true' => true,
			'false' => false,
			'null' => null,
			'text' => "a 'quote' and a \\backslash",
		], $wacko_config);
	}

	public function test_configuration_file_refuses_an_object(): void
	{
		$this->expectException(InvalidArgumentException::class);

		array_to_str(['broken' => new stdClass()]);
	}

	/*
	 * The name of the SQLite database
	 */

	public function test_name_of_database_is_checked(): void
	{
		self::assertTrue(check_sqlite_name('wiki.db'));
		self::assertTrue(check_sqlite_name('wiki.sdb'));
		self::assertTrue(check_sqlite_name('wiki.sqlite'));
		self::assertTrue(check_sqlite_name('a.b.c.sqlite'));

		// The helper checks the extension of the file, the path itself is
		// checked by check_data_dir().
		self::assertTrue(check_sqlite_name('/var/lib/wackowiki/wiki.sqlite'));

		self::assertFalse(check_sqlite_name('wiki.txt'));
		self::assertFalse(check_sqlite_name('wiki'));
		self::assertFalse(check_sqlite_name('wiki.db.php'));
		self::assertFalse(check_sqlite_name(''));
		self::assertFalse(check_sqlite_name(null));
	}

	/*
	 * The text of the installer
	 */

	public function test_text_is_escaped(): void
	{
		// The text of the installer is written into the page of the
		// installer, it has to be escaped.
		self::assertSame('&lt;b&gt;bold&lt;/b&gt;', install_escape('<b>bold</b>'));
		self::assertSame('&quot;quoted&quot;', install_escape('"quoted"'));
		self::assertSame('a &amp; b', install_escape('a & b'));
	}

	public function test_excerpt_of_a_query_is_shortened(): void
	{
		$query = "SELECT *\n\tFROM page\n\tWHERE tag = 'Home'";

		$excerpt = install_sql_excerpt($query);

		self::assertSame('SELECT * FROM page WHERE tag = &apos;Home&apos;', $excerpt);
		self::assertLessThanOrEqual(303, strlen($excerpt));
	}

	public function test_excerpt_of_a_long_query_is_cut(): void
	{
		$excerpt = install_sql_excerpt('SELECT ' . str_repeat('x', 500));

		self::assertStringEndsWith('...', $excerpt);
		self::assertSame(303, strlen($excerpt));
	}

	public function test_label_falls_back_to_english_text(): void
	{
		$this->installer_translation('en');

		self::assertSame('Your server must meet the requirements listed below.', install_label('Requirements', 'fallback'));
		self::assertSame('fallback', install_label('ThisKeyDoesNotExist', 'fallback'));
	}

	/*
	 * The message set of the installer
	 */

	public function test_installer_falls_back_to_english(): void
	{
		$this->installer_translation('de');

		// The German file holds every key, the value differs from English.
		self::assertSame('Dein Server muss den folgenden Anforderungen entsprechen.', _t('Requirements'));
	}

	public function test_installer_returns_an_empty_text_for_an_unknown_key(): void
	{
		$this->installer_translation('en');

		self::assertSame('', _t('ThisKeyDoesNotExist'));
	}

	public function test_installer_reads_a_message_set(): void
	{
		$this->installer_translation('en');

		$defaults = _t_set('ConfigDefaults');

		self::assertArrayHasKey('category_page', $defaults);
	}

	public function test_installer_returns_an_empty_message_set_for_an_unknown_key(): void
	{
		$this->installer_translation('en');

		self::assertSame([], _t_set('ThisKeyDoesNotExist'));
	}

	public function test_a_message_set_is_not_a_message(): void
	{
		// The message sets hold lists, they are no messages: the installer
		// answers with an empty text when a message set is asked for as
		// a message.
		$this->installer_translation('en');

		self::assertSame('', _t('ConfigDefaults'));
	}

	public function test_language_can_be_selected_more_than_once(): void
	{
		// The helper reads the message files with require_once(). A second
		// call has to return the messages of the language that was asked
		// for and not the ones of the previous call.
		$english = set_language('en');
		$german = set_language('de');

		self::assertSame('Your server must meet the requirements listed below.', $english['en']['Requirements']);
		self::assertSame('Dein Server muss den folgenden Anforderungen entsprechen.', $german['de']['Requirements']);
		self::assertSame('Your server must meet the requirements listed below.', $german['en']['Requirements']);
	}

	public function test_language_of_an_invalid_code_is_english(): void
	{
		$translation = set_language('../../etc/passwd');

		self::assertArrayHasKey('en', $translation);
		self::assertSame('Your server must meet the requirements listed below.', $translation['en']['Requirements']);
	}

	public function test_available_languages_are_listed(): void
	{
		$languages = available_languages();

		self::assertContains('en', $languages);
		self::assertContains('de', $languages);
		self::assertNotContains('all', $languages, 'The shared message file is not a language.');
		self::assertSame($languages, array_values(array_unique($languages)));
		self::assertSame($languages, array_values(array_unique($languages)));

		// The list is sorted, the menu of the installer relies on it.
		$sorted = $languages;
		sort($sorted, SORT_STRING);

		self::assertSame($sorted, $languages);
	}

	public function test_language_of_browser_is_used(): void
	{
		$this->installer_translation('en');

		$_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'de-DE,de;q=0.9,en;q=0.8';

		self::assertSame('de', user_agent_language());
	}

	public function test_language_of_browser_is_not_used_when_it_is_unknown(): void
	{
		$this->installer_translation('en');

		$_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'xx-XX,xx;q=0.9';

		self::assertSame('en', user_agent_language());
	}

	public function test_language_of_browser_is_not_used_when_it_is_not_set(): void
	{
		$this->installer_translation('fr');

		unset($_SERVER['HTTP_ACCEPT_LANGUAGE']);

		self::assertSame('fr', user_agent_language());
	}

	/*
	 * The tag of a page
	 */

	public function test_tag_of_a_page_is_cleaned(): void
	{
		$tag = '  /Some//Page/  ';

		sanitize_page_tag($tag);

		self::assertSame('Some/Page', $tag);
	}

	public function test_tag_of_a_page_loses_invalid_characters(): void
	{
		$tag = 'Some*Page?';

		sanitize_page_tag($tag);

		self::assertSame('SomePage', $tag);
	}

	public function test_tag_of_a_page_loses_repeated_dots_and_hyphens(): void
	{
		$tag = 'Some--Page..Name';

		sanitize_page_tag($tag);

		self::assertSame('Some-Page.Name', $tag);
	}

	public function test_an_empty_tag_stays_empty(): void
	{
		$tag = '';

		sanitize_page_tag($tag);

		self::assertSame('', $tag);
	}

	/*
	 * The token of the lock file
	 */

	public function test_token_is_verified(): void
	{
		$token = generate_secure_token('the secret');

		$verified = validate_token($token, 'the secret');

		self::assertIsArray($verified);
		self::assertArrayHasKey('expires_at', $verified);
		self::assertArrayHasKey('token', $verified);
		self::assertGreaterThan(time(), $verified['expires_at']);
	}

	public function test_a_foreign_token_is_rejected(): void
	{
		$token = generate_secure_token('the secret');

		self::assertFalse(validate_token($token, 'another secret'));
	}

	public function test_a_tampered_token_is_rejected(): void
	{
		$token = generate_secure_token('the secret');

		$parts = explode('|', (string) base64_decode($token, true));

		// the timestamp of the token
		$parts[0] = (string) ((int) $parts[0] + 1);

		self::assertFalse(validate_token(base64_encode(implode('|', $parts)), 'the secret'));
	}

	public function test_an_empty_token_is_rejected(): void
	{
		self::assertFalse(validate_token('', 'the secret'));
		self::assertFalse(validate_token('not base 64 at all!', 'the secret'));
	}

	/*
	 * The files of the installation
	 */

	public function test_an_empty_file_is_recognized(): void
	{
		$directory = $this->temporary_directory('files');

		$empty = $directory . '/empty';
		self::assertNotFalse(file_put_contents($empty, "  \n"));

		$filled = $directory . '/filled';
		self::assertNotFalse(file_put_contents($filled, 'content'));

		self::assertTrue(empty_file($empty));
		self::assertFalse(empty_file($filled));
		self::assertTrue(empty_file($directory . '/missing'));
	}

	public function test_data_directory_is_checked(): void
	{
		$directory = $this->temporary_directory('data') . '/database';

		$result = check_data_dir($directory);

		self::assertTrue($result[0]);
		self::assertSame('', $result[1]);
	}

	public function test_database_file_is_created(): void
	{
		$directory = $this->temporary_directory('database');
		$file = $directory . '/wiki.sqlite';

		$result = create_db_file($file);

		self::assertTrue($result[0]);
		self::assertSame('', $result[1]);
		self::assertFileExists($file);
	}

	public function test_data_directory_is_created(): void
	{
		$directory = $this->temporary_directory('created') . '/database';

		$result = create_data_dir($directory);

		self::assertTrue($result[0]);
		self::assertSame('', $result[1]);
		self::assertDirectoryExists($directory);
		self::assertFileExists($directory . '/.htaccess');
	}

	public function test_paths_of_database_are_suggested(): void
	{
		$_SERVER['DOCUMENT_ROOT'] = '/var/www/html';

		$paths = select_sqlite_db_path();

		self::assertContains(DATA_DIR . '/' . SQLITE_DB_FILE, $paths);
		self::assertContains('/var/www/data/' . SQLITE_DB_FILE, $paths);
		self::assertNotEmpty($paths);
	}

	/*
	 * The SQL of the installer
	 */

	public function test_timestamp_of_database_depends_on_driver(): void
	{
		$GLOBALS['config_global']['db_driver'] = 'sqlite';

		self::assertSame("datetime('now')", utc_dt());

		$GLOBALS['config_global']['db_driver'] = 'sqlite_pdo';

		self::assertSame("datetime('now')", utc_dt());

		$GLOBALS['config_global']['db_driver'] = 'mysqli';

		self::assertSame('UTC_TIMESTAMP()', utc_dt());
	}

	public function test_value_is_escaped_for_driver(): void
	{
		$GLOBALS['config_global']['db_driver'] = 'sqlite';

		$link = new SQLite3(':memory:');
		$GLOBALS['dblink_global'] = $link;

		// SQLite escapes the single quote by doubling it.
		self::assertSame("O''Brien", _q("O'Brien"));
		self::assertSame('', _q(null));
	}

	public function test_value_is_escaped_for_mysql(): void
	{
		$GLOBALS['config_global']['db_driver'] = 'mysql_pdo';

		// The rules of MySQL are the rules of
		// mysqli_real_escape_string(): the null byte is a "\0", the end
		// of the file is a "\Z".
		self::assertSame("O\\'Brien", _q("O'Brien"));
		self::assertSame('back\\\\slash', _q('back\\slash'));
		self::assertSame('\\0', _q("\0"));
		self::assertSame('\\Z', _q("\x1a"));
	}

	/*
	 * PostgreSQL
	 */

	public function test_postgres_uses_an_explicit_utc_timestamp(): void
	{
		$GLOBALS['config_global']['db_driver'] = 'pgsql';

		self::assertSame("(CURRENT_TIMESTAMP AT TIME ZONE 'UTC')", utc_dt());
	}

	public function test_value_is_escaped_for_postgres(): void
	{
		$GLOBALS['config_global']['db_driver'] = 'pgsql';

		self::assertSame("O''Brien", _q("O'Brien"));
		self::assertSame('back\\slash', _q('back\\slash'));
		self::assertSame('', _q(null));
	}

	public function test_postgres_table_prefix_is_validated(): void
	{
		foreach (['wacko_', 'wiki2_', '_', str_repeat('p', 24) . '_'] as $prefix)
		{
			self::assertTrue(check_pgsql_table_prefix($prefix), $prefix);
		}

		foreach (['', 'Wacko_', 'wacko-', 'wacko ', 'wäcko_', 'wacko/', str_repeat('p', 25) . '_'] as $prefix)
		{
			self::assertFalse(check_pgsql_table_prefix($prefix), $prefix);
		}

		self::assertFalse(check_pgsql_table_prefix(null));
		self::assertFalse(check_pgsql_table_prefix(42));
	}

	public function test_postgres_pdo_dsn_uses_its_own_port_and_no_mysql_charset(): void
	{
		$config = [
			'db_driver' => 'pgsql',
			'db_host' => 'localhost',
			'db_port' => '',
			'db_name' => 'wacko',
			'db_charset' => 'utf8mb4',
		];

		self::assertSame('pgsql:host=localhost;port=5432;dbname=wacko', installer_database_dsn($config));

		$config['db_port'] = '5544';
		self::assertSame('pgsql:host=localhost;port=5544;dbname=wacko', installer_database_dsn($config));
	}

	public function test_postgres_session_has_explicit_guarantees(): void
	{
		self::assertSame([
			"SET client_encoding = 'UTF8'",
			"SET TIME ZONE 'UTC'",
			'SET standard_conforming_strings = on',
		], installer_session_statements('pgsql'));
		self::assertSame([], installer_session_statements('mysql_pdo'));
	}

	public function test_postgres_configuration_is_normalized(): void
	{
		$config = normalize_pgsql_config([
			'db_port' => '',
			'db_charset' => 'utf8mb4',
			'db_collation' => 'utf8mb4_unicode_520_ci',
			'db_engine' => 'InnoDB',
			'db_vendor' => 'mysql',
			'sql_mode' => 2,
		]);

		self::assertSame('5432', $config['db_port']);
		self::assertSame('', $config['db_charset']);
		self::assertSame('', $config['db_collation']);
		self::assertSame('PostgreSQL', $config['db_engine']);
		self::assertSame('postgresql', $config['db_vendor']);
		self::assertSame(0, $config['sql_mode']);
	}

	public function test_an_upgrade_cannot_leave_postgres_family(): void
	{
		$new = installer_database_drivers(['is_update' => false]);
		self::assertContains('pgsql', array_column($new, 1));

		$pgsql = installer_database_drivers([
			'is_update' => true,
			'db_driver' => 'pgsql',
			'db_vendor' => 'postgresql',
			'is_sqlite' => false,
		]);
		self::assertSame(['pgsql'], array_column($pgsql, 1));

		$mysql = installer_database_drivers([
			'is_update' => true,
			'db_driver' => 'mysqli',
			'db_vendor' => 'mysql',
			'is_sqlite' => false,
		]);
		self::assertNotContains('pgsql', array_column($mysql, 1));
		self::assertNotContains('sqlite', array_column($mysql, 1));
	}

	public function test_a_failed_postgres_statement_does_not_advance_upgrade(): void
	{
		$GLOBALS['config']['db_driver'] = 'pgsql';
		$GLOBALS['fatal_error'] = false;

		ob_start();
		install_run_statement('Broken update', 'BROKEN SQL', 'The update failed', static fn () => false);
		$output = (string) ob_get_clean();

		self::assertTrue($GLOBALS['fatal_error']);
		self::assertStringContainsString('The update failed', $output);
		self::assertStringContainsString('BROKEN SQL', $output);
	}

	public function test_postgres_configuration_seed_uses_an_upsert(): void
	{
		$wacko_config_defaults = [];
		require 'config/config_defaults.php';

		$config = $wacko_config_defaults;
		$config['db_driver'] = 'pgsql';
		$config['table_prefix'] = 'wacko_';
		$dblink = null;

		include 'setup/_insert_config.php';

		self::assertStringContainsString('ON CONFLICT(config_name) DO UPDATE SET', $insert_config);
		self::assertStringNotContainsString('ON DUPLICATE KEY UPDATE', $insert_config);
		self::assertStringContainsString("CURRENT_TIMESTAMP AT TIME ZONE 'UTC'", $insert_config);
	}

	public function test_postgres_menu_seeds_use_upserts(): void
	{
		$source = (string) file_get_contents('setup/insert_pages.php');
		$count = substr_count($source, "['sqlite', 'sqlite_pdo', 'pgsql']");

		self::assertSame(2, $count, 'Both menu inserts must select the portable upsert for PostgreSQL.');
	}
}
