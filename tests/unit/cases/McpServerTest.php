<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Read-only MCP tools, resources and protocol errors.
 */
final class McpServerTest extends PageHandlerTestCase
{
	private McpServer $server;

	protected function setUp(): void
	{
		parent::setUp();
		$this->database->export_handler = 1;
		$this->server = new McpServer(new MachineExport($this->engine), 'HomePage');
	}

	public function test_initialize_and_tool_discovery_expose_only_read_tools(): void
	{
		$response = $this->server->handle(['jsonrpc' => '2.0', 'id' => 1, 'method' => 'initialize']);

		self::assertSame('2025-06-18', $response['result']['protocolVersion']);
		self::assertSame('wackowiki', $response['result']['serverInfo']['name']);
		self::assertFalse($response['result']['capabilities']['tools']['listChanged']);

		$response = $this->server->handle(['jsonrpc' => '2.0', 'id' => 2, 'method' => 'tools/list']);
		$tools = $response['result']['tools'];

		self::assertSame(['get_page', 'search', 'list_cluster'], array_column($tools, 'name'));
		self::assertNotContains('sync', array_column($tools, 'name'));
	}

	public function test_get_page_returns_current_and_historical_documents(): void
	{
		$current = $this->server->handle([
			'jsonrpc' => '2.0', 'id' => 3, 'method' => 'tools/call',
			'params' => ['name' => 'get_page', 'arguments' => ['tag' => 'TestPage']],
		]);

		self::assertFalse($current['result']['isError']);
		self::assertSame('TestPage', $current['result']['structuredContent']['page']['tag']);
		self::assertTrue($current['result']['structuredContent']['page']['latest']);
		self::assertStringContainsString('The body of the page Test Page.', $current['result']['content'][0]['text']);

		$historical = $this->server->handle([
			'jsonrpc' => '2.0', 'id' => 4, 'method' => 'tools/call',
			'params' => ['name' => 'get_page', 'arguments' => ['tag' => 'TestPage', 'revision_id' => 2]],
		]);

		self::assertSame(2, $historical['result']['structuredContent']['page']['revision_id']);
		self::assertFalse($historical['result']['structuredContent']['page']['latest']);
		self::assertStringContainsString('The first version of the page Test Page.', $historical['result']['content'][0]['text']);
	}

	public function test_search_and_cluster_preserve_acl_filtered_cursors(): void
	{
		$this->engine->save_acl(2, 'read', 'TestUser');
		$response = $this->server->handle([
			'jsonrpc' => '2.0', 'id' => 5, 'method' => 'tools/call',
			'params' => ['name' => 'search', 'arguments' => ['query' => 'body', 'limit' => 1, 'after' => 1]],
		]);

		self::assertSame([], $response['result']['structuredContent']['items']);
		self::assertSame(2, $response['result']['structuredContent']['pagination']['next_after']);

		$response = $this->server->handle([
			'jsonrpc' => '2.0', 'id' => 6, 'method' => 'tools/call',
			'params' => ['name' => 'list_cluster', 'arguments' => ['tag' => 'TestPage', 'limit' => 1, 'after' => 2]],
		]);

		self::assertSame(3, $response['result']['structuredContent']['items'][0]['page']['page_id']);
	}

	public function test_resource_templates_and_reads_use_same_documents(): void
	{
		$templates = $this->server->handle(['jsonrpc' => '2.0', 'id' => 7, 'method' => 'resources/templates']);

		self::assertCount(2, $templates['result']['resourceTemplates']);

		$response = $this->server->handle([
			'jsonrpc' => '2.0', 'id' => 8, 'method' => 'resources/read',
			'params' => ['uri' => 'wacko://page/TestPage'],
		]);

		self::assertSame('application/json', $response['result']['contents'][0]['mimeType']);
		self::assertStringContainsString('TestPage', $response['result']['contents'][0]['text']);
		self::assertFalse($response['result']['isError']);

		$response = $this->server->handle(['jsonrpc' => '2.0', 'id' => 9, 'method' => 'resources/list']);
		self::assertSame([], $response['result']['resources']);
	}

	public function test_private_content_is_an_mcp_error_not_a_document(): void
	{
		$this->engine->save_acl(2, 'read', 'TestUser');
		$response = $this->server->handle([
			'jsonrpc' => '2.0', 'id' => 10, 'method' => 'tools/call',
			'params' => ['name' => 'get_page', 'arguments' => ['tag' => 'TestPage']],
		]);

		self::assertTrue($response['result']['isError']);
		self::assertSame('not_found', $response['result']['structuredContent']['error']);
		self::assertArrayNotHasKey('markdown', $response['result']['structuredContent']);
	}

	public function test_protocol_errors_and_notifications(): void
	{
		$unknown = $this->server->handle(['jsonrpc' => '2.0', 'id' => 11, 'method' => 'unknown']);
		self::assertSame(-32601, $unknown['error']['code']);

		$invalid = $this->server->handle([
			'jsonrpc' => '2.0', 'id' => 12, 'method' => 'tools/call',
			'params' => ['name' => 'search', 'arguments' => ['query' => []]],
		]);
		self::assertSame(-32602, $invalid['error']['code']);

		$invalid_resource = $this->server->handle([
			'jsonrpc' => '2.0', 'id' => 13, 'method' => 'resources/read',
			'params' => ['uri' => 'https://example.test/TestPage'],
		]);
		self::assertSame(-32602, $invalid_resource['error']['code']);

		self::assertNull($this->server->handle(['jsonrpc' => '2.0', 'method' => 'notifications/initialized']));
		self::assertNull($this->server->handle(['jsonrpc' => '2.0', 'method' => 'unknown']));
	}
}
