<?php

declare(strict_types=1);

/**
 * Prepare and boot an isolated wiki against the integration database.
 */
final class PostgresRuntimeProcess
{
	private const SOURCE_DIR = __DIR__ . '/../../../src';
	private const HARNESS = 'postgresql-runtime-harness.php';

	public static function prepare(string $site): void
	{
		InstallerProcess::prepare($site);

		foreach (scandir(self::SOURCE_DIR . '/config') ?: [] as $entry)
		{
			$path = self::SOURCE_DIR . '/config/' . $entry;

			if (is_file($path))
			{
				copy($path, $site . '/config/' . $entry);
			}
		}

		foreach (['action', 'handler', 'formatter', 'theme', 'admin'] as $directory)
		{
			if (!@symlink(self::SOURCE_DIR . '/' . $directory, $site . '/' . $directory))
			{
				throw new RuntimeException('Unable to link the runtime directory ' . $directory . '.');
			}
		}

		foreach ([
			'_cache/config', '_cache/template', '_cache/page', '_cache/query',
			'_cache/feed', '_cache/session', 'xml', 'file/global', 'file/perpage',
			'file/thumb', 'file/thumb_local', 'file/backup',
		] as $directory)
		{
			if (!is_dir($site . '/' . $directory)
				&& !mkdir($site . '/' . $directory, 0700, true)
				&& !is_dir($site . '/' . $directory))
			{
				throw new RuntimeException('Unable to create the runtime directory ' . $directory . '.');
			}
		}

		copy(self::SOURCE_DIR . '/file/global/wacko_logo.png', $site . '/file/global/wacko_logo.png');
	}

	/**
	 * @return array{result: array<string, mixed>, stdout: string, stderr: string, code: int}
	 */
	public static function run(string $site): array
	{
		file_put_contents($site . '/' . self::HARNESS, self::harness());
		$command = [PHP_BINARY, '-d', 'display_errors=stderr', '-d', 'error_reporting=E_ALL', self::HARNESS];
		$descriptors = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
		$process = proc_open($command, $descriptors, $pipes, $site, getenv());

		if (!is_resource($process))
		{
			throw new RuntimeException('Unable to start the PostgreSQL runtime.');
		}

		fclose($pipes[0]);
		$stdout = (string) stream_get_contents($pipes[1]);
		$stderr = (string) stream_get_contents($pipes[2]);
		fclose($pipes[1]);
		fclose($pipes[2]);
		$code = proc_close($process);
		$result = json_decode($stdout, true);

		return [
			'result'	=> is_array($result) ? $result : [],
			'stdout'	=> $stdout,
			'stderr'	=> $stderr,
			'code'		=> $code,
		];
	}

	private static function harness(): string
	{
		return <<<'PHP'
		<?php

		define('IN_WACKO', 'wacko');

		require 'lib/mb_extends/mb_extends.php';
		require 'class/init.php';

		error_reporting(E_ALL);
		ini_set('display_errors', 'stderr');

		$_SERVER['SERVER_PORT'] = 443;
		$_SERVER['SERVER_NAME'] = 'example.org';
		$_SERVER['SCRIPT_NAME'] = '/index.php';
		$_SERVER['REQUEST_URI'] = '/Integration/Runtime';
		$_SERVER['REMOTE_ADDR'] = '192.0.2.10';

		$settings = new Settings();
		$http = new Http($settings);
		$http->session(0);
		$engine = new Wacko($settings, $http);
		$engine->user_lang = 'en';
		$engine->page_lang = 'en';
		$engine->set_language('en', true);

		$user = $engine->load_user('Admin');

		if (!$user)
		{
			throw new RuntimeException('The installed administrator cannot be loaded.');
		}

		$engine->sess->user_profile = $user;
		$engine->sess->admin_it_is = null;

		$check = static function (bool $condition, string $message): void {
			if (!$condition)
			{
				throw new RuntimeException($message);
			}
		};

		$tag = 'Integration/Runtime';
		$check($engine->save_page($tag, 'runtime_marker_one', 'Integration Runtime', 'first save') !== null, 'The first page save failed.');
		$page_id = (int) $engine->get_page_id($tag);
		$check($page_id > 0, 'The first page has no identity.');
		$check($engine->save_page($tag, 'runtime_marker_two', 'Integration Runtime', 'second save') !== null, 'The second page save failed.');

		[$revisions] = $engine->load_revisions($page_id);
		$check(count($revisions) >= 2, 'The page did not retain its versions.');

		$check($engine->save_page('Comment1', 'runtime_comment', '', 'a comment', false, 0, $page_id) !== null, 'The comment could not be written.');
		$check((int) $settings->load_single('SELECT comments FROM wacko_page WHERE page_id = ' . $page_id)['comments'] === 1, 'The comment counter was not updated.');

		$old_revision = $revisions[count($revisions) - 1];
		$check($engine->remove_revision($page_id, (int) $old_revision['revision_id']), 'The first version could not be removed.');
		$check($engine->restore_revision($page_id, (int) $old_revision['revision_id']), 'The first version could not be restored.');
		$revision_state = $settings->load_single(
			'SELECT deleted FROM wacko_revision WHERE page_id = ' . $page_id
				. ' AND revision_id = ' . (int) $old_revision['revision_id']
		);
		$check((int) $revision_state['deleted'] === 0, 'The restored version is still marked as removed.');
		$page = $engine->load_page($tag);
		$check($page['body'] === 'runtime_marker_two', 'Restoring a revision changed the current body unexpectedly.');

		$check($engine->rename_page($tag, 'Integration/Renamed'), 'The page could not be renamed.');
		$page = $engine->load_page('Integration/Renamed');
		$engine->set_page($page);
		$search = $engine->action('search', ['phrase' => 'runtime_marker_two']);
		$check(str_contains($search, 'Integration/Renamed'), 'The native search action did not find the renamed page.');

		$check($engine->remove_page($page_id), 'The page could not be removed.');
		$check((int) $settings->load_single('SELECT deleted FROM wacko_page WHERE page_id = ' . $page_id)['deleted'] === 1, 'The page was not marked as removed.');
		$check($engine->restore_page($page_id), 'The page could not be restored.');
		$check((int) $settings->load_single('SELECT deleted FROM wacko_page WHERE page_id = ' . $page_id)['deleted'] === 0, 'The restored page is still marked as removed.');

		echo json_encode([
			'page_id' => $page_id,
			'revisions' => count($revisions),
			'comments' => 1,
			'search_found' => true,
			'restored' => true,
		], JSON_UNESCAPED_SLASHES);
		PHP;
	}
}
