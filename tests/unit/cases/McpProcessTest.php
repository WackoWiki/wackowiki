<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The real stdio MCP sidecar in a disposable wiki.
 */
final class McpProcessTest extends UnitTestCase
{
	private string $site = '';

	protected function setUp(): void
	{
		parent::setUp();
		$this->site = $this->temporary_directory('mcp-sidecar');
		McpProcess::prepare($this->site);
	}

	public function test_sidecar_speaks_json_rpc_over_stdio(): void
	{
		$input = implode("\n", [
			json_encode(['jsonrpc' => '2.0', 'id' => 1, 'method' => 'initialize']),
			json_encode(['jsonrpc' => '2.0', 'method' => 'notifications/initialized']),
			json_encode(['jsonrpc' => '2.0', 'id' => 2, 'method' => 'tools/list']),
			json_encode(['jsonrpc' => '2.0', 'id' => 3, 'method' => 'tools/call', 'params' => ['name' => 'get_page', 'arguments' => ['tag' => 'TestPage']]]),
			json_encode(['jsonrpc' => '2.0', 'id' => 4, 'method' => 'resources/read', 'params' => ['uri' => 'wacko://page/TestPage']]),
			'{not json',
		]) . "\n";
		$result = McpProcess::command($this->site, ['--user=TestUser'], $input);
		$messages = McpProcess::messages($result['stdout']);

		self::assertSame(0, $result['code'], $result['stderr']);
		self::assertSame('', $result['stderr']);
		self::assertCount(5, $messages);
		self::assertSame([1, 2, 3, 4, null], array_column($messages, 'id'));
		self::assertSame(['get_page', 'search', 'list_cluster'], array_column($messages[1]['result']['tools'], 'name'));
		self::assertSame('TestPage', $messages[2]['result']['structuredContent']['page']['tag']);
		self::assertSame('application/json', $messages[3]['result']['contents'][0]['mimeType']);
		self::assertSame(-32700, $messages[4]['error']['code']);
	}

	public function test_help_does_not_open_configuration_or_database(): void
	{
		rename($this->site . '/config/config.php', $this->site . '/config/config.php.disabled');
		$result = McpProcess::command($this->site, ['--help']);

		self::assertSame(0, $result['code'], $result['stderr']);
		self::assertSame('', $result['stderr']);
		self::assertStringContainsString('--user=NAME', $result['stdout']);
	}

	public function test_user_option_is_required(): void
	{
		$result = McpProcess::command($this->site, [], "{not json\n");

		self::assertSame(2, $result['code']);
		self::assertSame('', $result['stdout']);
		self::assertStringContainsString('The --user option is required.', $result['stderr']);
	}

	public function test_unknown_user_is_rejected_before_protocol_input(): void
	{
		$result = McpProcess::command($this->site, ['--user=MissingUser'], "{not json\n");

		self::assertSame(2, $result['code']);
		self::assertSame('', $result['stdout']);
		self::assertStringContainsString('The MCP user cannot be loaded.', $result['stderr']);
	}
}
