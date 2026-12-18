<?php

/**
 * Read-only Model Context Protocol adapter for the machine export.
 */
final class McpServer
{
	private const PROTOCOL_VERSION = '2025-06-18';

	public function __construct(private MachineExport $export, private string $root_tag)
	{
	}

	/**
	 * Handle one decoded JSON-RPC message.
	 *
	 * @param array<string, mixed> $message
	 * @return array<string, mixed>|null A response, or null for a notification.
	 */
	public function handle(array $message): ?array
	{
		$id = $message['id'] ?? null;
		$has_id = array_key_exists('id', $message);

		if (($message['jsonrpc'] ?? null) !== '2.0' || !is_string($message['method'] ?? null))
		{
			return $has_id ? $this->error($id, -32600, 'Invalid Request') : null;
		}

		$method = $message['method'];

		if (str_starts_with($method, 'notifications/'))
		{
			return null;
		}

		if (!$has_id)
		{
			return null;
		}

		if ($method === 'initialize')
		{
			return [
				'jsonrpc' => '2.0',
				'id' => $id,
				'result' => [
					'protocolVersion' => self::PROTOCOL_VERSION,
					'capabilities' => [
						'tools' => ['listChanged' => false],
						'resources' => ['subscribe' => false, 'listChanged' => false],
					],
					'serverInfo' => [
						'name' => 'wackowiki',
						'title' => 'WackoWiki read-only MCP sidecar',
						'version' => WACKO_VERSION,
					],
					'instructions' => 'Read-only page, search and cluster access. No synchronization or write tools are exposed.',
				],
			];
		}

		if ($method === 'ping')
		{
			return ['jsonrpc' => '2.0', 'id' => $id, 'result' => (object) []];
		}

		if ($method === 'tools/list')
		{
			return ['jsonrpc' => '2.0', 'id' => $id, 'result' => ['tools' => $this->tools()]];
		}

		if ($method === 'tools/call')
		{
			$params = $message['params'] ?? [];

			if (!is_array($params) || !is_string($params['name'] ?? null))
			{
				return $this->error($id, -32602, 'Invalid params');
			}

			$arguments = $params['arguments'] ?? [];

			if (!is_array($arguments))
			{
				return $this->error($id, -32602, 'Invalid params');
			}

			$named_arguments = [];

			foreach ($arguments as $key => $value)
			{
				if (is_string($key))
				{
					$named_arguments[$key] = $value;
				}
			}

			try
			{
				$result = $this->call_tool($params['name'], $named_arguments);
			}
			catch (InvalidArgumentException $error)
			{
				return $this->error($id, -32602, $error->getMessage());
			}

			$json = $this->json($result['document']);

			return [
				'jsonrpc' => '2.0',
				'id' => $id,
				'result' => [
					'content' => [['type' => 'text', 'text' => $json]],
					'structuredContent' => $result['document'],
					'isError' => $result['status'] !== 200,
				],
			];
		}

		if ($method === 'resources/list')
		{
			return ['jsonrpc' => '2.0', 'id' => $id, 'result' => ['resources' => []]];
		}

		if ($method === 'resources/templates')
		{
			return [
				'jsonrpc' => '2.0',
				'id' => $id,
				'result' => [
					'resourceTemplates' => [
						[
							'uriTemplate' => 'wacko://page/{tag}{?revision_id}',
							'name' => 'Page document',
							'description' => 'Current or historical clean-Markdown page with diagnostics and attachments.',
							'mimeType' => 'application/json',
						],
						[
							'uriTemplate' => 'wacko://cluster/{tag}{?limit,after}',
							'name' => 'Cluster documents',
							'description' => 'Bounded clean-Markdown documents of a cluster.',
							'mimeType' => 'application/json',
						],
					],
				],
			];
		}

		if ($method === 'resources/read')
		{
			$params = $message['params'] ?? [];

			if (!is_array($params) || !is_string($params['uri'] ?? null))
			{
				return $this->error($id, -32602, 'Invalid params');
			}

			try
			{
				$result = $this->read_resource($params['uri']);
			}
			catch (InvalidArgumentException $error)
			{
				return $this->error($id, -32602, $error->getMessage());
			}

			return [
				'jsonrpc' => '2.0',
				'id' => $id,
				'result' => [
					'contents' => [[
						'uri' => $params['uri'],
						'mimeType' => 'application/json',
						'text' => $this->json($result['document']),
					]],
					'isError' => $result['status'] !== 200,
				],
			];
		}

		return $this->error($id, -32601, 'Method not found');
	}

	/**
	 * @param array<string, mixed> $arguments
	 * @return array{status: int, document: array<string, mixed>}
	 */
	private function call_tool(string $name, array $arguments): array
	{
		return match ($name)
		{
			'get_page' => $this->export->page(
				$this->string_argument($arguments, 'tag'),
				0,
				$this->optional_revision($arguments)
			),
			'search' => $this->export->search(
				$this->string_argument($arguments, 'query'),
				$this->scope_argument($arguments),
				$this->string_argument($arguments, 'tag', false) ?: $this->root_tag,
				$this->int_argument($arguments, 'limit', 50, 1, 100),
				$this->int_argument($arguments, 'after', 0, 0, PHP_INT_MAX)
			),
			'list_cluster' => $this->export->cluster(
				$this->string_argument($arguments, 'tag'),
				$this->int_argument($arguments, 'limit', 50, 1, 100),
				$this->int_argument($arguments, 'after', 0, 0, PHP_INT_MAX)
			),
			default => throw new InvalidArgumentException('Unknown tool: ' . $name),
		};
	}

	/**
	 * @return array{status: int, document: array<string, mixed>}
	 */
	private function read_resource(string $uri): array
	{
		$parts = parse_url($uri);

		if ($parts === false || ($parts['scheme'] ?? null) !== 'wacko' || !isset($parts['host']))
		{
			throw new InvalidArgumentException('Invalid Wacko resource URI');
		}

		$tag = trim($parts['path'] ?? '', '/');
		$query = [];
		parse_str($parts['query'] ?? '', $query);

		return match ($parts['host']) {
			'page' => $this->export->page($tag, 0, $this->optional_revision($query)),
			'cluster' => $this->export->cluster(
				$tag,
				$this->int_argument($query, 'limit', 50, 1, 100),
				$this->int_argument($query, 'after', 0, 0, PHP_INT_MAX)
			),
			default => throw new InvalidArgumentException('Invalid Wacko resource URI'),
		};
	}

	/**
	 * @return list<array<string, mixed>>
	 */
	private function tools(): array
	{
		$page_id = ['type' => 'integer', 'minimum' => 0];
		$limit = ['type' => 'integer', 'minimum' => 1, 'maximum' => 100, 'default' => 50];

		return [
			[
				'name' => 'get_page',
				'description' => 'Read one current or historical clean-Markdown page with diagnostics and attachments.',
				'inputSchema' => [
					'type' => 'object',
					'properties' => [
						'tag' => ['type' => 'string', 'minLength' => 1],
						'revision_id' => ['type' => 'integer', 'minimum' => 1],
					],
					'required' => ['tag'],
					'additionalProperties' => false,
				],
			],
			[
				'name' => 'search',
				'description' => 'Search current pages and comments with stable page-id pagination.',
				'inputSchema' => [
					'type' => 'object',
					'properties' => [
						'query' => ['type' => 'string', 'minLength' => 1, 'maxLength' => 200],
						'scope' => ['type' => 'string', 'enum' => ['all', 'cluster'], 'default' => 'all'],
						'tag' => ['type' => 'string'],
						'limit' => $limit,
						'after' => $page_id,
					],
					'required' => ['query'],
					'additionalProperties' => false,
				],
			],
			[
				'name' => 'list_cluster',
				'description' => 'List a page and its descendants with stable page-id pagination.',
				'inputSchema' => [
					'type' => 'object',
					'properties' => [
						'tag' => ['type' => 'string', 'minLength' => 1],
						'limit' => $limit,
						'after' => $page_id,
					],
					'required' => ['tag'],
					'additionalProperties' => false,
				],
			],
		];
	}

	/**
	 * @param array<string, mixed> $arguments
	 */
	private function string_argument(array $arguments, string $name, bool $required = true): string
	{
		$value = $arguments[$name] ?? null;

		if ($value === null && !$required)
		{
			return '';
		}

		if (!is_string($value) || ($required && trim($value) === ''))
		{
			throw new InvalidArgumentException('Invalid string parameter: ' . $name);
		}

		return $value;
	}

	/**
	 * @param array<string, mixed> $arguments
	 */
	private function scope_argument(array $arguments): string
	{
		$scope = $arguments['scope'] ?? 'all';

		if (!is_string($scope) || !in_array($scope, ['all', 'cluster'], true))
		{
			throw new InvalidArgumentException('Invalid search scope');
		}

		return $scope;
	}

	/**
	 * @param array<array-key, mixed> $arguments
	 */
	private function optional_revision(array $arguments): ?int
	{
		if (!array_key_exists('revision_id', $arguments))
		{
			return null;
		}

		return $this->int_argument($arguments, 'revision_id', 1, 1, PHP_INT_MAX);
	}

	/**
	 * @param array<array-key, mixed> $arguments
	 */
	private function int_argument(array $arguments, string $name, int $default, int $minimum, int $maximum): int
	{
		$value = $arguments[$name] ?? $default;

		if (is_string($value) && ctype_digit($value))
		{
			$value = (int) $value;
		}

		if (!is_int($value) || $value < $minimum || $value > $maximum)
		{
			throw new InvalidArgumentException('Invalid integer parameter: ' . $name);
		}

		return $value;
	}

	/**
	 * @param array<string, mixed> $document
	 */
	private function json(array $document): string
	{
		return json_encode(
			$document,
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR
		);
	}

	/**
	 * @return array<string, mixed>
	 */
	private function error(mixed $id, int $code, string $message): array
	{
		return [
			'jsonrpc' => '2.0',
			'id' => $id,
			'error' => ['code' => $code, 'message' => $message],
		];
	}
}
