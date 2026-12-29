<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

final class early_dispatch_spool
{
	public function discard_captured_output(): void
	{
	}
}

final class early_dispatch_http
{
	public function response_spool(): early_dispatch_spool
	{
		return new early_dispatch_spool();
	}

	public function json_response(mixed $data, int $status = 200, int $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES): void
	{
		echo json_encode($data, $flags);
	}
}

final class early_dispatch_database
{
	public string $table_prefix = 'w_';
	public int $footer_comments = 1;
	public int $enable_comments = 1;
	public bool $hide_locked = false;
}

final class early_dispatch_engine extends Wacko
{
	public function __construct()
	{
		$this->db = new early_dispatch_database();
		$this->prefix = $this->db->table_prefix;
		$this->http = new early_dispatch_http();
		$this->sess = new regression_session();
		$this->page = [
			'page_id' => 7,
			'latest' => 1,
			'deleted' => 0,
			'comment_on_id' => 0,
			'tag' => 'Parent',
		];
		$this->method = 'show';
	}

	public function get_user_setting(string $setting, bool $guest = false): mixed
	{
		return false;
	}

	public function get_user(): ?array
	{
		return ['user_id' => 1, 'user_name' => 'tester'];
	}

	public function user_allowed_comments(): bool
	{
		return true;
	}

	public function has_access(string $privilege, int|string|null $page_id = null, ?string $user_name = '', bool $use_parent = true, string $new_tag = '', bool $follow_comments = true): bool
	{
		return true;
	}

	public function compile_body(string $body, int $page_id = 0, bool $paragrafica = false, bool $store = false): ?string
	{
		fwrite(STDERR, "EARLY_DISPATCH_REACHED:compile\n");

		return 'compiled';
	}

	public function format(string $text, string $formatter = 'wiki', array $options = []): string
	{
		fwrite(STDERR, "EARLY_DISPATCH_REACHED:format\n");

		return 'formatted';
	}

	public function load_comments(int $page_id, int $limit = 0, int $count = 30, int $sort = 0, bool $metadata_only = false, bool $deleted = false): ?array
	{
		fwrite(STDERR, "EARLY_DISPATCH_REACHED:comments\n");

		return [];
	}

	public function run_handler(): void
	{
		require dirname(__DIR__, 3) . '/src/handler/page/show.php';
	}
}

$_GET['_autocomplete'] = '1';

$engine = new early_dispatch_engine();
$engine->run_handler();
