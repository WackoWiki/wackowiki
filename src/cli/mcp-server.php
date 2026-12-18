<?php

/**
 * Read-only Model Context Protocol sidecar over newline-delimited stdio.
 */

require_once __DIR__ . '/../class/cli_bootstrap.php';
$source_directory = getenv('WACKO_MCP_SOURCE') ?: dirname(__DIR__);
CliBootstrap::initialize($source_directory);

$usage = static function (): string {
	return "Usage: php src/cli/mcp-server.php --user=WikiUser\n" .
		"  --user=NAME  Bind read access to this enabled wiki user (required).\n" .
		"  --help, -h   Show this help without opening the database.\n";
};

$arguments = $_SERVER['argv'] ?? [];

if (!is_array($arguments))
{
	throw new RuntimeException('The command-line arguments are not readable.');
}

$user = '';

for ($i = 1, $count = count($arguments); $i < $count; $i++)
{
	$argument = Ut::text($arguments[$i]);

	if ($argument === '--help' || $argument === '-h')
	{
		echo $usage();
		exit(0);
	}

	if ($argument === '--user')
	{
		$i++;

		if (!array_key_exists($i, $arguments))
		{
			fwrite(STDERR, "The --user option needs a value.\n" . $usage());
			exit(2);
		}

		$user = Ut::text($arguments[$i]);
		continue;
	}

	if (str_starts_with($argument, '--user='))
	{
		$user = substr($argument, 7);
		continue;
	}

	fwrite(STDERR, "Unknown option: " . $argument . "\n" . $usage());
	exit(2);
}

if ($user === '')
{
	fwrite(STDERR, "The --user option is required.\n" . $usage());
	exit(2);
}

$db = new Settings();
$http = new Http($db);
$session_db = $db;
$session = new SessionDbalStore($session_db);
$session->cf_dbal_table_name = $db->table_prefix . 'session';
$http->sess = $session;
$engine = new Wacko($db, $http);
$profile = $engine->load_user($user);

if (!$profile)
{
	fwrite(STDERR, "The MCP user cannot be loaded.\n");
	exit(2);
}

$engine->sess->user_profile = $profile;
unset($engine->sess->admin_it_is);
$engine->user_lang = Ut::text($profile['user_lang'] ?? null) ?: Ut::text($db->language);
$engine->page_lang = $engine->user_lang;
$server = new McpServer(new MachineExport($engine), Ut::text($db->root_page));

while (($line = fgets(STDIN)) !== false)
{
	if (trim($line) === '')
	{
		continue;
	}

	try
	{
		$message = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
	}
	catch (JsonException)
	{
		$message = null;
	}

	if (!is_array($message))
	{
		$response = [
			'jsonrpc' => '2.0',
			'id' => null,
			'error' => ['code' => -32700, 'message' => 'Parse error'],
		];
	}
	else
	{
		$normalized = [];

		foreach ($message as $key => $value)
		{
			if (is_string($key))
			{
				$normalized[$key] = $value;
			}
		}

		$response = $server->handle($normalized);
	}

	if ($response !== null)
	{
		echo json_encode(
			$response,
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
		) . "\n";
	}
}
