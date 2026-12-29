<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

final class autocomplete_predicate_database
{
	public string $table_prefix = 'w_';
	public int $footer_comments = 1;
	public int $enable_comments = 1;
	public ?int $footer_inside = null;
}

final class autocomplete_predicate_engine extends Wacko
{
	public bool $read_access = true;
	public bool $comment_access = true;
	public bool $registered = true;
	public bool $default_show_comments = false;

	public function __construct()
	{
		$this->db = new autocomplete_predicate_database();
		$this->prefix = $this->db->table_prefix;
		$this->sess = new regression_session();
		$this->page = [
			'page_id' => 7,
			'latest' => 1,
			'deleted' => 0,
			'comment_on_id' => 0,
		];
		$this->method = 'show';
	}

	public function get_user_setting(string $setting, bool $guest = false): mixed
	{
		return $setting === 'show_comments' ? $this->default_show_comments : null;
	}

	public function get_user(): ?array
	{
		return $this->registered ? ['user_id' => 1, 'user_name' => 'tester'] : null;
	}

	public function user_allowed_comments(): bool
	{
		return $this->db->enable_comments != 0;
	}

	public function has_access(string $privilege, int|string|null $page_id = null, ?string $user_name = '', bool $use_parent = true, string $new_tag = '', bool $follow_comments = true): bool
	{
		return $privilege === 'read' ? $this->read_access : $this->comment_access;
	}
}

final class AutocompleteDispatchTest extends RegressionTestCase
{
	private autocomplete_predicate_engine $engine;

	protected function setUp(): void
	{
		parent::setUp();

		$this->engine = new autocomplete_predicate_engine();
		$this->reset_engine();
	}

	private function reset_engine(): void
	{
		$_GET = [];
		$this->engine->read_access = true;
		$this->engine->comment_access = true;
		$this->engine->registered = true;
		$this->engine->default_show_comments = false;
		$this->engine->forum = false;
		$this->engine->method = 'show';
		$this->engine->db->footer_comments = 1;
		$this->engine->db->enable_comments = 1;
		$this->engine->page = [
			'page_id' => 7,
			'latest' => 1,
			'deleted' => 0,
			'comment_on_id' => 0,
		];
		$this->engine->sess->show_comments = [];
		$this->engine->db->footer_inside = null;
	}

	public function test_visible_comment_form_allows_early_dispatch(): void
	{
		$_GET['_autocomplete'] = '1';
		$_GET['show_comments'] = '1';

		self::assertTrue($this->engine->can_dispatch_page_autocomplete());
	}

	public function test_forum_allows_early_dispatch(): void
	{
		$_GET['_autocomplete'] = '1';
		$this->engine->forum = true;

		self::assertTrue($this->engine->can_dispatch_page_autocomplete());
	}

	public function test_comment_access_is_enforced(): void
	{
		$_GET['_autocomplete'] = '1';
		$this->engine->comment_access = false;

		self::assertFalse($this->engine->can_dispatch_page_autocomplete());
	}

	public function test_hidden_existing_comments_do_not_block_heartbeat(): void
	{
		$_GET['_autocomplete'] = '1';

		self::assertTrue($this->engine->can_dispatch_page_autocomplete());
	}

	public function test_show_comments_zero_overrides_session_state(): void
	{
		$_GET['_autocomplete'] = '1';
		$_GET['show_comments'] = '0';
		$this->engine->sess->show_comments[7] = true;

		self::assertTrue($this->engine->can_dispatch_page_autocomplete());
		self::assertFalse($this->engine->sess->show_comments[7]);
	}

	public function test_footer_configuration_gates_dispatch(): void
	{
		$_GET['_autocomplete'] = '1';
		$_GET['show_comments'] = '1';
		$this->engine->db->footer_inside = 0;

		self::assertFalse($this->engine->can_dispatch_page_autocomplete());

		$this->reset_engine();
		$_GET['_autocomplete'] = '1';
		$_GET['show_comments'] = '1';
		$this->engine->db->footer_comments = 0;

		self::assertFalse($this->engine->can_dispatch_page_autocomplete());
	}

	public function test_registered_only_comments_require_registration(): void
	{
		$_GET['_autocomplete'] = '1';
		$_GET['show_comments'] = '1';
		$this->engine->db->footer_comments = 2;
		$this->engine->registered = false;

		self::assertFalse($this->engine->can_dispatch_page_autocomplete());

		$this->reset_engine();
		$_GET['_autocomplete'] = '1';
		$_GET['show_comments'] = '1';
		$this->engine->db->footer_comments = 2;

		self::assertTrue($this->engine->can_dispatch_page_autocomplete());
	}

	public function test_page_and_global_state_gate_dispatch(): void
	{
		$_GET['_autocomplete'] = '1';
		$_GET['show_comments'] = '1';
		$this->engine->db->enable_comments = 0;

		self::assertFalse($this->engine->can_dispatch_page_autocomplete());

		$this->reset_engine();
		$_GET['_autocomplete'] = '1';
		$_GET['show_comments'] = '1';
		$this->engine->page['latest'] = 0;

		self::assertFalse($this->engine->can_dispatch_page_autocomplete());

		$this->reset_engine();
		$_GET['_autocomplete'] = '1';
		$_GET['show_comments'] = '1';
		$this->engine->page['deleted'] = 1;

		self::assertFalse($this->engine->can_dispatch_page_autocomplete());

		$this->reset_engine();
		$_GET['_autocomplete'] = '1';
		$_GET['show_comments'] = '1';
		$this->engine->page['comment_on_id'] = 8;

		self::assertFalse($this->engine->can_dispatch_page_autocomplete());
	}

	public function test_endpoint_parameter_is_required(): void
	{
		$_GET['show_comments'] = '1';

		self::assertFalse($this->engine->can_dispatch_page_autocomplete());
	}

	public function test_early_endpoint_returns_json_before_rendering(): void
	{
		$result = $this->run_php_fixture(dirname(__DIR__) . '/fixtures/autocomplete_child.php');

		self::assertSame(0, $result['status'], $result['stderr']);
		$json = json_decode($result['stdout'], true);

		self::assertIsArray($json, $result['stdout']);
		self::assertTrue($json['ok'] ?? null);
		self::assertStringNotContainsString('EARLY_DISPATCH_REACHED', $result['stderr']);
		self::assertStringNotContainsString('<html', $result['stdout']);
	}
}
