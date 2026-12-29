<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

use BadBehaviour\Core\ResultCode;

/**
 * Contract tests of the tool of the bad behaviour of the administration
 * panel.
 *
 * The tool blocks the unwanted accesses to the wiki. The administrator
 * switches it on, changes its settings, reads the log of the blocked
 * requests and makes a list of the addresses that the tool must not block.
 */
final class AdminBadBehaviourTest extends AdminModuleTestCase
{
	/*
	 * The switch of the tool
	 */

	public function test_module_shows_switch_of_bad_behaviour(): void
	{
		$output = $this->request('tool_badbehaviour');

		self::assertStringContainsString('Enable Bad Behaviour', $output);
		self::assertStringContainsString('name="ext_bad_behaviour"', $output);
	}

	public function test_form_of_switch_has_no_parameter_in_its_tag(): void
	{
		$output = $this->request('tool_badbehaviour');

		// The parameter of the screen is a field of the form: a tag of the
		// form with a parameter in it is not a tag of HTML. The parameter
		// of the address of the form does not count: it is the value of
		// the attribute "action".
		self::assertStringNotContainsString(' setting=bb_options_enable', $output);
		self::assertStringContainsString('name="setting" value="bb_options_enable"', $output);
	}

	public function test_bad_behaviour_is_switched_on(): void
	{
		$this->post('tool_badbehaviour', [
			'_action'			=> 'bb_options_enable',
			'ext_bad_behaviour'	=> '1',
		]);

		self::assertSame(1, (int) $this->database->ext_bad_behaviour);
		self::assertNotSame([], $this->redirect_urls());
	}

	public function test_bad_behaviour_is_switched_off(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$this->post('tool_badbehaviour', [
			'_action'			=> 'bb_options_enable',
			'ext_bad_behaviour'	=> '0',
		]);

		self::assertSame(0, (int) $this->database->ext_bad_behaviour);
	}

	/*
	 * The screen of the summary
	 */

	public function test_summary_of_bad_behaviour_works_without_a_log(): void
	{
		// The wiki does not create the table of the log: the library of the
		// bad behaviour creates it when it logs the first request. A wiki
		// that has blocked nobody has no table.
		$this->database->ext_bad_behaviour = 1;

		$output = $this->request('tool_badbehaviour');

		self::assertStringContainsString('has blocked', $output);
		self::assertStringContainsString('No data for the selected window', $output);
	}

	public function test_summary_of_bad_behaviour_counts_blocked_requests(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$this->write_log_row('203.0.113.7', 'attack-patterns.sql');

		$output = $this->request('tool_badbehaviour');

		self::assertStringContainsString('has blocked <strong>1</strong>', $output);
		self::assertStringContainsString('203.0.113.7', $output);
	}

	/*
	 * The log of the blocked requests
	 */

	public function test_log_of_bad_behaviour_is_shown(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$this->write_log_row('203.0.113.7', 'attack-patterns.sql');

		$output = $this->request('tool_badbehaviour', ['setting' => 'bb_manage']);

		self::assertStringContainsString('203.0.113.7', $output);
		self::assertStringContainsString('attack-patterns.sql', $output);
	}

	public function test_log_of_bad_behaviour_is_filtered_by_address(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$this->write_log_row('203.0.113.7', 'attack-patterns.sql');
		$this->write_log_row('198.51.100.9', 'attack-patterns.sql');

		$output = $this->request('tool_badbehaviour', [
			'setting'	=> 'bb_manage',
			'ip'		=> '203.0.113.7',
		]);

		self::assertStringContainsString('203.0.113.7', $output);
		self::assertStringNotContainsString('198.51.100.9', $output);
	}

	public function test_rows_of_log_are_deleted(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$this->write_log_row('203.0.113.7', 'attack-patterns.sql');

		$this->post('tool_badbehaviour', [
			'submit_action'	=> 'bb_bulk_delete',
			'submit'		=> ['1'],
		]);

		self::assertSame(0, $this->count_log_rows(), 'The row of the log is still there.');
		self::assertNotSame([], $this->redirect_urls());
	}

	public function test_rows_of_log_are_marked(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$this->write_log_row('203.0.113.7', 'attack-patterns.sql');

		$this->post('tool_badbehaviour', [
			'submit_action'	=> 'bb_bulk_check',
			'submit'		=> ['1'],
		]);

		$row = $this->database->load_single(
			'SELECT "check" FROM ' . $this->database->table_prefix . 'bad_behaviour LIMIT 1'
		);

		self::assertNotNull($row);
		self::assertSame(1, (int) $row['check'], 'The row of the log is not marked.');
	}

	public function test_log_of_bad_behaviour_is_purged(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$this->write_log_row('203.0.113.7', 'attack-patterns.sql');

		$this->post('tool_badbehaviour', [
			'_action'	=> 'purge_badbehaviour',
		]);

		self::assertSame(0, $this->count_log_rows(), 'The log of the bad behaviour is not empty.');
	}

	/*
	 * The settings of the tool
	 */

	public function test_screen_of_settings_is_shown_when_bad_behaviour_is_on(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$output = $this->request('tool_badbehaviour', ['setting' => 'bb_options']);

		self::assertStringContainsString('name="preset"', $output);
		self::assertStringContainsString('name="strictness"', $output);
	}

	public function test_settings_of_bad_behaviour_are_saved(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$screen = $this->request('tool_badbehaviour', ['setting' => 'bb_options']);

		$this->post('tool_badbehaviour', $this->form_values($screen, 'bb_options', [
			'preset'		=> 'full',
			'strictness'	=> 'strict',
		]));

		// The settings live in the file of the configuration of the wiki.
		$file = CONFIG_DIR . '/bb_config.php';

		self::assertFileExists($file, 'The file of the settings of the bad behaviour is not there.');

		$settings = require $file;

		self::assertSame('full', $settings['preset'] ?? null, 'The preset has not been saved.');
		self::assertSame('strict', $settings['strictness'] ?? null, 'The strictness has not been saved.');
	}

	/*
	 * The list of the addresses that the tool must not block
	 */

	public function test_whitelist_of_bad_behaviour_is_shown(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$output = $this->request('tool_badbehaviour', ['setting' => 'bb_whitelist']);

		self::assertStringContainsString('name="ip"', $output);
		self::assertStringContainsString('name="url"', $output);
		self::assertStringContainsString('name="useragent"', $output);
	}

	public function test_addresses_are_written_into_whitelist(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$this->post('tool_badbehaviour', [
			'_action'	=> 'bb_whitelist',
			'ip'		=> '203.0.113.7' . "\n" . '198.51.100.9',
			'url'		=> '/health',
			'useragent'	=> 'InternalMonitor/1.0',
		], ['setting' => 'bb_whitelist']);

		$file = CONFIG_DIR . '/bb_whitelist.conf';

		self::assertFileExists($file, 'The file of the whitelist of the bad behaviour is not there.');

		$whitelist = parse_ini_file($file, true, INI_SCANNER_TYPED);

		self::assertSame(
			['203.0.113.7', '198.51.100.9'],
			array_values($whitelist['ip'] ?? []),
			'The addresses of the whitelist are wrong.'
		);
		self::assertSame(['/health'], array_values($whitelist['url'] ?? []));
		self::assertSame(['InternalMonitor/1.0'], array_values($whitelist['useragent'] ?? []));
	}

	public function test_addresses_of_whitelist_are_shown_again(): void
	{
		$this->database->ext_bad_behaviour = 1;

		$this->post('tool_badbehaviour', [
			'_action'	=> 'bb_whitelist',
			'ip'		=> '203.0.113.7',
		], ['setting' => 'bb_whitelist']);

		// The screen of the whitelist reads the file of the configuration:
		// the addresses of the administrator must be there.
		$output = $this->request('tool_badbehaviour', ['setting' => 'bb_whitelist']);

		self::assertStringContainsString('203.0.113.7', $output);
	}

	/*
	 * The status codes of the library
	 */

	public function test_every_status_code_of_library_has_an_explanation(): void
	{
		$this->database->ext_bad_behaviour = 1;

		// The module of the panel declares the function that answers the
		// codes of the library: the screen of the panel runs it.
		$this->request('tool_badbehaviour');

		$responses = bb_get_responses($this->engine);

		foreach (ResultCode::cases() as $code)
		{
			$response = $responses[$code->value] ?? null;

			self::assertNotNull($response, 'The status code has no answer: ' . $code->value);
			self::assertNotSame('', $response['explanation'], 'The status code has no explanation: ' . $code->value);
		}
	}

	/*
	 * The SQL seams of PostgreSQL
	 */

	public function test_panel_uses_upstream_adapter(): void
	{
		$this->request('tool_badbehaviour');

		self::assertInstanceOf(\BadBehaviour\Adapter\WackoWikiAdapter::class, bb_adapter($this->engine));
	}

	public function test_panel_quotes_reserved_identifiers_and_aggregates_for_postgresql(): void
	{
		$this->request('tool_badbehaviour');
		$this->database->db_driver = 'pgsql';

		self::assertSame('"check"', bb_identifier($this->engine, 'check'));
		self::assertSame('"status_code"', bb_identifier($this->engine, 'status_code'));
		self::assertSame("string_agg(DISTINCT status_code, ',')", bb_string_agg($this->engine, 'status_code'));
		self::assertSame(
			"SELECT to_regclass('w_bad_behaviour') AS name",
			bb_adapter($this->engine)->build_table_discovery_sql('w_bad_behaviour')
		);
	}

	public function test_panel_keeps_mysql_identifier_and_aggregate(): void
	{
		$this->request('tool_badbehaviour');
		$this->database->db_driver = 'mysqli';
		$this->database->is_sqlite = false;

		self::assertSame('`check`', bb_identifier($this->engine, 'check'));
		self::assertSame('GROUP_CONCAT(DISTINCT status_code)', bb_string_agg($this->engine, 'status_code'));
	}

	/*
	 * The helpers of the tests
	 */

	/**
	 * Write a row into the log of the bad behaviour.
	 *
	 * @param string $ip          The address of the visitor.
	 * @param string $status_code The code of the answer of the tool.
	 */
	private function write_log_row(string $ip, string $status_code): void
	{
		// The table of the log does not exist in a wiki that has blocked
		// nobody: the module creates it.
		$this->request('tool_badbehaviour');

		$this->database->sql_query(
			'INSERT INTO ' . $this->database->table_prefix . 'bad_behaviour ' .
			'(ip, host, date, request_method, request_uri, request_uri_hash, server_protocol, ' .
			'http_headers, user_agent, user_agent_hash, status_code, enforcement_action) ' .
			'VALUES (' .
			$this->database->q($ip) . ', ' .
			$this->database->q('example.test') . ', ' .
			$this->database->q(gmdate('Y-m-d H:i:s')) . ', ' .
			$this->database->q('GET') . ', ' .
			$this->database->q('/wiki/TestPage') . ', ' .
			$this->database->q('hash-of-the-uri') . ', ' .
			$this->database->q('HTTP/1.1') . ', ' .
			$this->database->q('') . ', ' .
			$this->database->q('Mozilla/5.0') . ', ' .
			$this->database->q('hash-of-the-agent') . ', ' .
			$this->database->q($status_code) . ', ' .
			$this->database->q('enforced') . ')'
		);
	}

	/**
	 * The number of the rows of the log of the bad behaviour.
	 */
	private function count_log_rows(): int
	{
		$row = $this->database->load_single(
			'SELECT COUNT(log_id) AS n FROM ' . $this->database->table_prefix . 'bad_behaviour'
		);

		return (int) ($row['n'] ?? 0);
	}
}
