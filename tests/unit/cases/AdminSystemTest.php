<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';
require_once dirname(__DIR__) . '/support/AdminPostgresDatabase.php';

/**
 * The response layer needed by the diagnostics panel.
 */
final class AdminSystemDiagHttp implements ResponseLayer
{
	public string $method = 'show';
	public string $ip = '192.0.2.1';

	public function is_cacheable_response(): bool
	{
		return false;
	}

	public function user_agent_language(): string
	{
		return 'en';
	}

	public function request_method(): ?string
	{
		return $this->method;
	}

	public function client_ip(): string
	{
		return $this->ip;
	}

	public function document_end(): string
	{
		return '';
	}

	public function store_cache(): void
	{
	}

	public function finalize_response(): void
	{
	}

	public function is_xml_response(): bool
	{
		return false;
	}
}

/**
 * Contract tests of the modules of the administration panel that show what
 * the wiki knows about itself: the log of the system, the information about
 * the system, the statistics of the database and the messages of the panel.
 */
final class AdminSystemTest extends AdminModuleTestCase
{
	/*
	 * The log of the system
	 */

	public function test_module_shows_log_of_wiki(): void
	{
		$output = $this->request('system_log');

		self::assertStringContainsString('Log of system events', $output);
		self::assertStringContainsString('The page TestPage was created.', $output);
	}

	public function test_form_of_filter_is_a_form_of_query(): void
	{
		$output = $this->request('system_log');

		// The filter of the log belongs to the address of the page: the
		// form sends it with the query and not with the body.
		$form = $this->form_tag($output, 'logfilter');

		self::assertNotNull($form, 'The form of the filter is missing.');
		self::assertStringContainsString('method="get"', $form);
	}

	public function test_form_of_log_has_its_name(): void
	{
		$output = $this->request('system_log');

		// The link that marks all the rows of the log points to the form
		// of the log: the form has to carry that name.
		self::assertStringContainsString('#system-log-form', $output);

		$form = $this->form_tag($output, 'systemlog');

		self::assertNotNull($form, 'The form of the log is missing.');
		self::assertStringContainsString('id="system-log-form"', $form);
		self::assertStringContainsString('method="post"', $form);
	}

	public function test_form_of_purge_has_its_name(): void
	{
		$output = $this->request('system_log');

		$form = $this->form_tag($output, 'logpurge');

		self::assertNotNull($form, 'The form of the purge is missing.');
		self::assertStringContainsString('id="log-purge-form"', $form);
		self::assertStringContainsString('method="post"', $form);
	}

	public function test_form_of_filter_has_its_name(): void
	{
		$output = $this->request('system_log');

		$form = $this->form_tag($output, 'logfilter');

		self::assertNotNull($form, 'The form of the filter is missing.');
		self::assertStringContainsString('id="log-filter-form"', $form);
	}

	public function test_filter_of_log_narrows_list_down(): void
	{
		$output = $this->request('system_log', ['q' => 'TestPage']);

		self::assertStringContainsString('The page TestPage was created.', $output);

		$output = $this->request('system_log', ['q' => 'nothing-matches-this']);

		self::assertStringNotContainsString('The page TestPage was created.', $output);
		self::assertStringContainsString('No log entries match the current filter.', $output);
	}

	public function test_filter_of_log_shows_what_it_filtered(): void
	{
		$output = $this->request('system_log', ['q' => 'TestPage']);

		self::assertStringContainsString('Filtered by', $output);
		self::assertStringContainsString('TestPage', $output);
	}

	public function test_a_log_entry_is_deleted(): void
	{
		$this->post('system_log', [
			'action'	=> 'delete_log',
			'log_id'	=> '1',
		]);

		self::assertSame(0, $this->number_of_log_entries());
	}

	public function test_selected_log_entries_are_deleted(): void
	{
		$this->post('system_log', [
			'action'	=> 'delete_selected',
			'selected'	=> ['1'],
		]);

		self::assertSame(0, $this->number_of_log_entries());
	}

	public function test_log_is_purged(): void
	{
		$this->post('system_log', [
			'action'	=> 'purge_log',
		]);

		self::assertSame(0, $this->number_of_log_entries());
	}

	public function test_entries_that_match_filter_are_purged(): void
	{
		$this->post('system_log', [
			'action'		=> 'purge_filtered',
			'confirm_purge'	=> '1',
			'q'		=> 'nothing-matches-this',
		]);

		// The filter does not match any entry: the log is still there.
		self::assertSame(1, $this->number_of_log_entries());
	}

	public function test_log_is_exported_as_csv(): void
	{
		$result = AdminModuleProcess::run('system_log', ['action' => 'export', 'format' => 'csv']);

		self::assertSame(0, $result['code'], $result['stderr']);
		self::assertStringContainsString('log_id,log_time,level,level_label,user_id,user_name,ip,message', $result['stdout']);
		self::assertStringContainsString('The page TestPage was created.', $result['stdout']);
	}

	public function test_log_is_exported_as_json(): void
	{
		$result = AdminModuleProcess::run('system_log', ['action' => 'export', 'format' => 'json']);

		self::assertSame(0, $result['code'], $result['stderr']);

		$data = json_decode($result['stdout'], true);

		self::assertIsArray($data);
		self::assertSame(1, $data['count']);
		self::assertSame('The page TestPage was created.', $data['rows'][0]['message']);
		self::assertArrayHasKey('level_label', $data['rows'][0]);
	}

	/*
	 * The information about the system
	 */

	public function test_module_shows_information_about_system(): void
	{
		$output = $this->request('system_info');

		self::assertStringContainsString('System Information', $output);
		self::assertStringContainsString('<strong>WackoWiki</strong>', $output);
		self::assertStringContainsString('6.3.2', $output);
		self::assertStringContainsString('example.test', $output);
		self::assertStringContainsString('HTTP/1.1', $output);
	}

	public function test_module_shows_statistics_of_database(): void
	{
		$output = $this->request('system_statistics');

		self::assertStringContainsString('Total', $output);
		self::assertStringContainsString('user', $output);
	}

	/*
	 * PostgreSQL system information and maintenance
	 */

	public function test_postgres_version_comes_from_server_not_mysql_settings(): void
	{
		$database = new AdminPostgresDatabase();
		$database->respond('/SELECT version\(\) AS version/', [[
			'version' => 'PostgreSQL 15.4 (Debian 15.4-1) on x86_64-pc-linux-gnu',
		]]);
		$engine = $database->make_engine();

		$output = $this->run_module($engine, 'system_info');

		self::assertStringContainsString('PostgreSQL 15.4', $output);
		self::assertStringNotContainsString('SQL modes', $output);
		self::assertStringNotContainsString('@@GLOBAL', implode("\n", $database->reads));
	}

	public function test_postgres_statistics_use_catalog_relation_sizes(): void
	{
		$database = new AdminPostgresDatabase();
		$database->respond('/pg_catalog\.pg_class/', [[
			'name'			=> 'w_page',
			'rows'			=> 42,
			'data_size'		=> 1024,
			'index_size'	=> 2048,
		]]);
		$engine = $database->make_engine();

		$output = $this->run_module($engine, 'system_statistics');

		self::assertStringContainsString('w_page', $output);
		self::assertStringContainsString('42', $output);
		self::assertStringContainsString('pg_table_size', $database->reads[0]);
		self::assertStringContainsString('pg_indexes_size', $database->reads[0]);
		self::assertStringNotContainsString('SHOW TABLE STATUS', implode("\n", $database->reads));
	}

	public function test_postgres_log_purge_restarts_its_identity_sequence(): void
	{
		$database = new AdminPostgresDatabase();
		$engine = $database->make_engine();

		$this->run_module($engine, 'system_log', [], ['action' => 'purge_log']);

		self::assertContains('TRUNCATE TABLE w_log RESTART IDENTITY', $database->writes);
		self::assertStringNotContainsString('AUTO_INCREMENT', implode("\n", $database->writes));
	}

	public function test_postgres_diagnostics_do_not_run_mysql_session_queries(): void
	{
		$database = new AdminPostgresDatabase([
			'debug'					=> 3,
			'debug_admin_only'		=> false,
			'debug_sql_threshold'	=> 0,
		]);
		$database->respond('/current_setting/', [[
			'server_encoding'	=> 'UTF8',
			'lc_collate'		=> 'C.UTF-8',
			'timezone'			=> 'UTC',
		]]);
		$engine = $database->make_engine();

		ob_start();

		try {
			Diag::full_disclosure($database, new AdminSystemDiagHttp(), $engine, (string) getcwd());
			$output = (string) ob_get_clean();
		}
		catch (Throwable $error) {
			ob_end_clean();

			throw $error;
		}

		self::assertStringContainsString('PostgreSQL session', $output);
		self::assertStringContainsString('UTF8', $output);
		self::assertStringNotContainsString('SHOW VARIABLES', implode("\n", $database->reads));
		self::assertStringNotContainsString('@@SESSION.sql_mode', implode("\n", $database->reads));
	}

	/*
	 * The messages of the panel
	 */

	public function test_module_shows_messages_of_panel(): void
	{
		$output = $this->request('messages');

		self::assertStringContainsString('System messages', $output);
		self::assertStringContainsString('name="system_message"', $output);
	}

	/*
	 * The helpers of the tests
	 */

	/**
	 * The tag of the form with the given name.
	 */
	private function form_tag(string $output, string $name): ?string
	{
		preg_match('#<form[^>]*name="' . preg_quote($name, '#') . '"[^>]*>#', $output, $matches);

		return $matches[0] ?? null;
	}

	/**
	 * The number of the entries of the log of the wiki.
	 */
	private function number_of_log_entries(): int
	{
		$row = $this->database->load_single(
			'SELECT COUNT(log_id) AS n FROM ' . $this->database->table_prefix . 'log'
		);

		return (int) ($row['n'] ?? 0);
	}
}
