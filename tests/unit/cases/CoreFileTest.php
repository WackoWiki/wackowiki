<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the files of a page.
 *
 * A file is a row of its own: it has its own id, its own rights and its own
 * place in the disk. The core reads the files of a page, counts them for the
 * counters of the page and of the user, writes them, removes them and restores
 * them.
 *
 * The group holds the record of a file, the writing of a file, the names of the
 * files, the counters of the files, the removal and the restoring of the
 * files, the list of the removed files, the links of the files, the right to
 * upload, the quota of a user and the notification of an upload.
 */
final class CoreFileTest extends CoreTestCase
{
	/**
	 * The row of a file of the fixture wiki.
	 *
	 * @param int $file_id The id of the file.
	 *
	 * @return array<string, mixed>|null The row of the file or null.
	 */
	private function file_row(int $file_id): ?array
	{
		return $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'file ' .
			'WHERE file_id = ' . $file_id . ' ' .
			'LIMIT 1'
		);
	}

	/**
	 * The rows of the files of the fixture wiki.
	 *
	 * @param int $page_id The id of the page.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function files(int $page_id): array
	{
		return $this->database->load_all(
			'SELECT * FROM ' . $this->database->table_prefix . 'file ' .
			'WHERE page_id = ' . $page_id . ' ' .
			'ORDER BY file_id'
		);
	}

	/**
	 * The rows of the links of the files of the fixture wiki.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function file_links(): array
	{
		return $this->database->load_all(
			'SELECT * FROM ' . $this->database->table_prefix . 'file_link ' .
			'ORDER BY file_link_id'
		);
	}

	/**
	 * The counter of the files of a page of the fixture wiki.
	 *
	 * @param string $tag The name of the page.
	 */
	private function page_files(string $tag): int
	{
		$page = $this->page_row($tag);

		return (int) ($page['files'] ?? -1);
	}

	/**
	 * The counter of the files of a user of the fixture wiki.
	 *
	 * @param int $user_id The id of the user.
	 */
	private function user_uploads(int $user_id): int
	{
		$user = $this->database->load_single(
			'SELECT total_uploads FROM ' . $this->database->table_prefix . 'user ' .
			'WHERE user_id = ' . $user_id . ' ' .
			'LIMIT 1'
		);

		return (int) ($user['total_uploads'] ?? -1);
	}

	// THE RECORD OF A FILE

	public function test_record_of_file_is_read(): void
	{
		$file = $this->engine->check_file_record('photo.png', 2);

		self::assertIsArray($file, 'The core did not read the record of the file.');
		self::assertSame('photo.png', $file['file_name'], 'The record is of another file.');
		self::assertSame(2, (int) $file['page_id'], 'The record is of another page.');
		self::assertSame(2, (int) $file['user_id'], 'The record is of another user.');
	}

	public function test_record_of_a_file_that_is_not_there_is_empty(): void
	{
		self::assertFalse(
			$this->engine->check_file_record('not-there.png', 2),
			'The core found the record of a file that is not there.'
		);
	}

	public function test_record_of_file_is_not_found_in_global_space(): void
	{
		// The file of the fixture belongs to the page 2, the global space
		// holds the files that have no page.
		self::assertFalse(
			$this->engine->check_file_record('photo.png', 0),
			'The core found the file of a page in the global space.'
		);
	}

	public function test_removed_file_is_not_in_record_any_more(): void
	{
		// The core reads the record of the file and remembers it.
		$file = $this->engine->check_file_record('photo.png', 2);

		self::assertIsArray($file, 'The core did not read the record of the file.');

		$this->engine->remove_file(1, true);

		self::assertFalse(
			$this->engine->check_file_record('photo.png', 2),
			'The core serves the record of a file that it has removed.'
		);
	}

	public function test_removed_file_is_not_in_record_when_wiki_keeps_it(): void
	{
		$this->database->store_deleted_pages = 1;

		// The core reads the record of the file and remembers it.
		$file = $this->engine->check_file_record('photo.png', 2);

		self::assertIsArray($file, 'The core did not read the record of the file.');

		$this->engine->remove_file(1);

		self::assertFalse(
			$this->engine->check_file_record('photo.png', 2),
			'The core serves the record of a file that it has removed.'
		);
	}

	// THE WRITING OF A FILE

	public function test_file_is_written(): void
	{
		self::assertTrue(
			$this->engine->save_file([
				'page_id'			=> 2,
				'user_id'			=> 2,
				'file_name'			=> 'notes.txt',
				'file_lang'			=> 'en',
				'file_description'	=> 'The notes of the test',
				'file_size'			=> 128,
				'file_ext'			=> 'txt',
				'mime_type'			=> 'text/plain',
				'file_hash'			=> '1234567890abcdef1234567890abcdef12345678',
			]),
			'The core did not write the record of the file.'
		);

		$file = $this->file_row(2);

		self::assertNotNull($file, 'The file is not in the wiki.');
		self::assertSame('notes.txt', $file['file_name'], 'The record is of another file.');
		self::assertSame(2, (int) $file['page_id'], 'The record is of another page.');
		self::assertSame(128, (int) $file['file_size'], 'The size of the file is wrong.');
	}

	public function test_file_without_a_name_is_not_written(): void
	{
		self::assertFalse(
			$this->engine->save_file(['page_id' => 2, 'user_id' => 2, 'file_name' => '']),
			'The core wrote a file without a name.'
		);

		self::assertCount(1, $this->files(2), 'The wiki has another file.');
	}

	public function test_counter_of_files_is_updated_when_file_is_written(): void
	{
		$this->engine->save_file([
			'page_id'			=> 2,
			'user_id'			=> 2,
			'file_name'			=> 'notes.txt',
			'file_lang'			=> 'en',
			'file_description'	=> '',
			'file_size'			=> 128,
			'file_ext'			=> 'txt',
			'mime_type'			=> 'text/plain',
			'file_hash'			=> '1234567890abcdef1234567890abcdef12345678',
		]);

		self::assertSame(2, $this->page_files('TestPage'), 'The counter of the files of the page is wrong.');
		self::assertSame(2, $this->user_uploads(2), 'The counter of the files of the user is wrong.');
	}

	public function test_file_that_is_written_again_is_not_written_twice(): void
	{
		$this->engine->save_file([
			'page_id'			=> 2,
			'user_id'			=> 2,
			'file_name'			=> 'photo.png',
			'file_lang'			=> 'en',
			'file_description'	=> 'Another photo of the test',
			'file_size'			=> 2048,
			'file_ext'			=> 'png',
			'mime_type'			=> 'image/png',
			'file_hash'			=> '1234567890abcdef1234567890abcdef12345678',
		]);

		self::assertCount(1, $this->files(2), 'The wiki has the file twice.');

		$file = $this->file_row(1);

		self::assertNotNull($file, 'The file is gone.');
		self::assertSame(2048, (int) $file['file_size'], 'The size of the file is wrong.');
		self::assertSame('Another photo of the test', $file['file_description'], 'The description of the file is wrong.');
	}

	public function test_description_of_file_stays_when_uploader_writes_none(): void
	{
		$this->engine->save_file([
			'page_id'			=> 2,
			'user_id'			=> 2,
			'file_name'			=> 'photo.png',
			'file_lang'			=> 'en',
			'file_description'	=> '',
			'file_size'			=> 2048,
			'file_ext'			=> 'png',
			'mime_type'			=> 'image/png',
			'file_hash'			=> '1234567890abcdef1234567890abcdef12345678',
		]);

		$file = $this->file_row(1);

		self::assertNotNull($file, 'The file is gone.');
		self::assertSame('A photo of the test', $file['file_description'], 'The description of the file is gone.');
	}

	public function test_counter_of_owner_of_file_is_updated_when_another_user_replaces_it(): void
	{
		// The owner of the file has it: the counters know it.
		$this->engine->update_files_count(2, 2);

		self::assertSame(1, $this->user_uploads(2), 'The counter of the files of the user is wrong.');

		// Another user replaces the file: the file is now the file of the
		// other user.
		$this->engine->save_file([
			'page_id'			=> 2,
			'user_id'			=> 3,
			'file_name'			=> 'photo.png',
			'file_lang'			=> 'en',
			'file_description'	=> 'Another photo of the test',
			'file_size'			=> 2048,
			'file_ext'			=> 'png',
			'mime_type'			=> 'image/png',
			'file_hash'			=> '1234567890abcdef1234567890abcdef12345678',
		]);

		self::assertSame(0, $this->user_uploads(2), 'The owner of the file has it still.');
		self::assertSame(1, $this->user_uploads(3), 'The counter of the files of the user is wrong.');
	}

	// THE NAMES OF THE FILES

	public function test_extension_of_name_is_known(): void
	{
		self::assertSame('png', Wacko::get_file_extension('photo.png'), 'The extension of the name is wrong.');
	}

	public function test_name_without_an_extension_has_no_extension(): void
	{
		self::assertSame('', Wacko::get_file_extension('photo'), 'The name without a dot has an extension.');
	}

	public function test_extension_of_name_is_last_one(): void
	{
		self::assertSame('gz', Wacko::get_file_extension('photo.tar.gz'), 'The extension of the name is wrong.');
	}

	public function test_list_of_extensions_is_lower_case(): void
	{
		self::assertSame(
			['png', 'jpg'],
			$this->engine->get_filetype_list(' PNG , JPG '),
			'The list of the extensions is wrong.'
		);
	}

	public function test_allowed_extension_is_accepted(): void
	{
		$this->database->upload_allowed_exts = 'png,jpg';

		self::assertTrue(
			$this->engine->file_extension_check('photo.png'),
			'The core refused a file with an allowed extension.'
		);
	}

	public function test_forbidden_extension_is_refused(): void
	{
		$this->database->upload_allowed_exts = '';
		$this->database->upload_banned_exts = 'php';

		self::assertFalse(
			$this->engine->file_extension_check('script.php'),
			'The core accepted a file with a forbidden extension.'
		);
	}

	public function test_extension_that_is_not_allowed_is_refused(): void
	{
		$this->database->upload_allowed_exts = 'png';
		$this->database->upload_banned_exts = '';

		self::assertFalse(
			$this->engine->file_extension_check('photo.jpg'),
			'The core accepted a file with an extension that is not allowed.'
		);
	}

	public function test_extensions_of_mime_type_are_known(): void
	{
		self::assertContains(
			'png',
			$this->engine->get_extensions_from_mime_type('image/png'),
			'The extensions of the type of the file are wrong.'
		);
	}

	public function test_mime_type_that_is_not_known_has_no_extension(): void
	{
		self::assertSame(
			[],
			$this->engine->get_extensions_from_mime_type('image/not-a-type'),
			'The type of the file that is not known has an extension.'
		);
	}

	public function test_extension_of_mime_type_is_verified(): void
	{
		self::assertTrue(
			$this->engine->verify_extension('image/png', 'png'),
			'The extension of the type of the file was refused.'
		);

		self::assertFalse(
			$this->engine->verify_extension('image/png', 'jpg'),
			'The extension of another type of the file was accepted.'
		);
	}

	public function test_mime_type_that_is_not_known_is_not_verified(): void
	{
		self::assertNull(
			$this->engine->verify_extension('image/not-a-type', 'png'),
			'The type of the file that is not known was verified.'
		);
	}

	public function test_extension_that_is_known_is_valid(): void
	{
		self::assertTrue($this->engine->validate_extension('png'), 'The extension of the file is not valid.');
		self::assertFalse($this->engine->validate_extension('not-an-extension'), 'The extension of the file is valid.');
	}

	public function test_size_of_upload_is_limited_by_wiki(): void
	{
		$this->database->upload_max_size = 1024;

		// The wiki limits the size of the upload, the configuration of PHP
		// may limit it further.
		$expected = min(
			1024,
			(int) Ut::shorthand_to_int(ini_get('upload_max_filesize')),
			(int) Ut::shorthand_to_int(ini_get('post_max_size'))
		);

		self::assertSame(
			$expected,
			(int) $this->engine->get_max_upload_size(),
			'The size of the upload is not limited by the wiki.'
		);
	}

	// THE COUNTERS OF THE FILES

	public function test_number_of_files_of_page_is_counted(): void
	{
		self::assertSame(1, $this->engine->count_files(2), 'The number of the files of the page is wrong.');
	}

	public function test_number_of_files_of_user_is_counted(): void
	{
		self::assertSame(1, $this->engine->count_files(null, 2), 'The number of the files of the user is wrong.');
	}

	public function test_removed_files_are_not_counted(): void
	{
		$this->database->store_deleted_pages = 1;

		$this->engine->remove_file(1);

		self::assertSame(0, $this->engine->count_files(2), 'The removed file is counted.');
	}

	public function test_removed_files_are_counted_when_they_are_asked_for(): void
	{
		$this->database->store_deleted_pages = 1;

		$this->engine->remove_file(1);

		self::assertSame(
			1,
			$this->engine->count_files(2, null, true),
			'The removed file is not counted when the caller asks for it.'
		);
	}

	public function test_counter_of_files_of_page_is_updated(): void
	{
		$this->engine->update_files_count(2, 2);

		self::assertSame(1, $this->page_files('TestPage'), 'The counter of the files of the page is wrong.');
	}

	public function test_counter_of_files_of_user_is_updated(): void
	{
		$this->engine->update_files_count(2, 2);

		self::assertSame(1, $this->user_uploads(2), 'The counter of the files of the user is wrong.');
	}

	public function test_core_does_not_count_files_of_wiki_for_every_user(): void
	{
		$this->engine->update_files_count(2, 2);

		self::assertSame(1, $this->user_uploads(2), 'The counter of the files of the user is wrong.');

		// The counter of the user without a number must not touch the
		// counters of the users of the wiki.
		$this->engine->update_files_count(2, 0);

		self::assertSame(1, $this->user_uploads(2), 'The core counted the files of the wiki for every user.');
		self::assertSame(0, $this->user_uploads(3), 'The core counted the files of the wiki for every user.');
	}

	// THE REMOVAL OF A FILE

	public function test_removed_file_is_gone(): void
	{
		self::assertTrue($this->engine->remove_file(1, true), 'The core did not remove the file.');

		self::assertNull($this->file_row(1), 'The file is still in the wiki.');
	}

	public function test_removed_file_is_kept_when_wiki_keeps_deleted_files(): void
	{
		$this->database->store_deleted_pages = 1;

		self::assertTrue($this->engine->remove_file(1), 'The core did not remove the file.');

		$file = $this->file_row(1);

		self::assertNotNull($file, 'The file is gone although the wiki keeps the deleted files.');
		self::assertSame(1, (int) $file['deleted'], 'The file is not marked as deleted.');
	}

	public function test_removed_file_is_not_counted_any_more(): void
	{
		// The counters know that the user has the file.
		$this->engine->update_files_count(2, 2);

		self::assertSame(1, $this->page_files('TestPage'), 'The counter of the files of the page is wrong.');
		self::assertSame(1, $this->user_uploads(2), 'The counter of the files of the user is wrong.');

		$this->engine->remove_file(1, true);

		self::assertSame(0, $this->page_files('TestPage'), 'The counter of the files of the page is wrong.');
		self::assertSame(0, $this->user_uploads(2), 'The counter of the files of the user is wrong.');
	}

	public function test_core_knows_that_a_file_that_does_not_exist_is_not_removed(): void
	{
		self::assertFalse(
			$this->engine->remove_file(999),
			'The core removed a file that does not exist.'
		);
	}

	public function test_removed_file_has_no_links_any_more(): void
	{
		$this->engine->remove_file(1, true);

		self::assertSame([], $this->file_links(), 'The links of the removed file are still in the wiki.');
	}

	public function test_files_of_page_are_removed(): void
	{
		self::assertTrue(
			$this->engine->remove_files_perpage('TestPage', false, true),
			'The core did not remove the files of the page.'
		);

		self::assertSame([], $this->files(2), 'The files of the page are still in the wiki.');
	}

	public function test_files_of_cluster_are_removed(): void
	{
		// The page "TestPage/SubPage" has no file of its own, the file of
		// the cluster is the file of the page "TestPage".
		self::assertTrue(
			$this->engine->remove_files_perpage('TestPage', true, true),
			'The core did not remove the files of the cluster.'
		);

		self::assertSame([], $this->files(2), 'The files of the cluster are still in the wiki.');
	}

	public function test_counter_of_files_of_user_is_updated_when_files_of_page_are_removed(): void
	{
		// The counters know that the user has the file.
		$this->engine->update_files_count(2, 2);

		$this->engine->remove_files_perpage('TestPage', false, true);

		self::assertSame(0, $this->page_files('TestPage'), 'The counter of the files of the page is wrong.');
		self::assertSame(0, $this->user_uploads(2), 'The counter of the files of the user is wrong.');
	}

	public function test_files_without_a_name_are_not_removed(): void
	{
		self::assertFalse(
			$this->engine->remove_files_perpage(''),
			'The core removed the files of a page without a name.'
		);

		self::assertCount(1, $this->files(2), 'The file of the page is gone.');
	}

	// THE RESTORING OF A FILE

	public function test_restored_file_is_there_again(): void
	{
		$this->database->store_deleted_pages = 1;

		$this->engine->remove_file(1);

		$file = $this->file_row(1);

		self::assertNotNull($file, 'The file is gone.');
		self::assertSame(1, (int) $file['deleted'], 'The file is not marked as deleted.');

		self::assertTrue($this->engine->restore_file(1), 'The core did not restore the file.');

		$file = $this->file_row(1);

		self::assertNotNull($file, 'The file is gone.');
		self::assertSame(0, (int) $file['deleted'], 'The file is still marked as deleted.');
	}

	public function test_counter_of_files_is_updated_when_file_is_restored(): void
	{
		$this->database->store_deleted_pages = 1;

		$this->engine->remove_file(1);

		self::assertSame(0, $this->page_files('TestPage'), 'The counter of the files of the page is wrong.');
		self::assertSame(0, $this->user_uploads(2), 'The counter of the files of the user is wrong.');

		$this->engine->restore_file(1);

		self::assertSame(1, $this->page_files('TestPage'), 'The counter of the files of the page is wrong.');
		self::assertSame(1, $this->user_uploads(2), 'The counter of the files of the user is wrong.');
	}

	public function test_core_knows_that_a_file_that_does_not_exist_is_not_restored(): void
	{
		self::assertFalse(
			$this->engine->restore_file(999),
			'The core restored a file that does not exist.'
		);
	}

	public function test_files_of_page_are_restored(): void
	{
		$this->database->store_deleted_pages = 1;

		$this->engine->remove_files_perpage('TestPage');

		self::assertTrue(
			$this->engine->restore_files_perpage(2),
			'The core did not restore the files of the page.'
		);

		$file = $this->file_row(1);

		self::assertNotNull($file, 'The file of the page is gone.');
		self::assertSame(0, (int) $file['deleted'], 'The file of the page is still marked as deleted.');
	}

	public function test_counter_of_files_is_updated_when_files_of_page_are_restored(): void
	{
		$this->database->store_deleted_pages = 1;

		$this->engine->remove_files_perpage('TestPage');

		$this->engine->restore_files_perpage(2);

		self::assertSame(1, $this->page_files('TestPage'), 'The counter of the files of the page is wrong.');
		self::assertSame(1, $this->user_uploads(2), 'The counter of the files of the user is wrong.');
	}

	// THE LIST OF THE REMOVED FILES

	public function test_list_of_removed_files_is_empty(): void
	{
		[$files, $pagination] = $this->engine->load_deleted_files();

		self::assertSame([], $files, 'The list of the removed files is not empty.');
	}

	public function test_removed_file_is_in_list_of_removed_files(): void
	{
		$this->database->store_deleted_pages = 1;

		$this->engine->remove_file(1);

		[$files, $pagination] = $this->engine->load_deleted_files();

		self::assertCount(1, $files, 'The removed file is not in the list of the removed files.');
		self::assertSame('photo.png', $files[0]['file_name'], 'The list holds another file.');
	}

	// THE LINKS OF THE FILES

	public function test_pages_that_use_file_are_listed(): void
	{
		[$pages, $pagination] = $this->engine->load_file_links(1);

		self::assertCount(2, $pages, 'The list of the pages that use the file is wrong.');
		self::assertSame('TestPage', $pages[0]['tag'], 'The list holds another page.');
		self::assertSame('TestPage/SubPage', $pages[1]['tag'], 'The list holds another page.');
	}

	public function test_pages_that_use_file_in_cluster_are_listed(): void
	{
		// The cluster of the file is the page "TestPage": the page itself
		// and the pages below it use the file.
		[$pages, $pagination] = $this->engine->load_file_links(1, 'TestPage');

		self::assertCount(1, $pages, 'The list of the pages that use the file is wrong.');
		self::assertSame('TestPage/SubPage', $pages[0]['tag'], 'The list holds another page.');
	}

	public function test_links_of_file_are_preloaded(): void
	{
		$page_ids = $this->engine->preload_file_links([2]);

		self::assertSame([2], $page_ids, 'The preloading of the links of the file is wrong.');

		// The file is in the cache of the core now: the record of the file
		// is the one of the cache.
		$file = $this->engine->check_file_record('photo.png', 2);

		self::assertIsArray($file, 'The core did not read the record of the file.');
		self::assertSame('photo.png', $file['file_name'], 'The record is of another file.');
	}

	public function test_preloading_of_no_page_does_nothing(): void
	{
		self::assertNull($this->engine->preload_file_links([]), 'The core preloaded the links of no page.');
	}

	// THE RIGHT TO UPLOAD

	public function test_visitor_may_not_upload(): void
	{
		self::assertFalse($this->engine->can_upload(), 'The visitor may upload.');
	}

	public function test_user_may_not_upload_when_wiki_only_allows_administrators(): void
	{
		$this->login_as('TestUser');

		self::assertFalse($this->engine->can_upload(), 'The user may upload although only the administrators may.');
	}

	public function test_administrator_may_upload(): void
	{
		$this->login_as('Admin');

		self::assertTrue($this->engine->can_upload(), 'The administrator may not upload.');
	}

	public function test_administrator_may_upload_to_global_space(): void
	{
		$this->login_as('Admin');

		self::assertTrue($this->engine->can_upload(true), 'The administrator may not upload to the global space.');
	}

	public function test_user_may_not_upload_to_global_space(): void
	{
		$this->login_as('TestUser');

		self::assertFalse($this->engine->can_upload(true), 'The user may upload to the global space.');
	}

	public function test_request_does_not_grant_right_to_upload(): void
	{
		// The parameter of the request must not give the visitor the right
		// to upload: the right comes from the rights of the wiki.
		$_POST['upload_to'] = 'global';

		$this->login_as('TestUser');

		self::assertFalse($this->engine->can_upload(), 'The request gave the visitor the right to upload.');
	}

	// THE QUOTA OF THE FILES

	public function test_quota_of_user_is_sum_of_sizes_of_their_files(): void
	{
		self::assertSame(
			1024,
			(int) $this->engine->upload_quota(2),
			'The quota of the user is wrong.'
		);
	}

	public function test_quota_of_wiki_is_sum_of_sizes_of_all_files(): void
	{
		self::assertSame(
			1024,
			(int) $this->engine->upload_quota(),
			'The quota of the wiki is wrong.'
		);
	}

	// THE NOTIFICATION OF AN UPLOAD

	public function test_notification_of_upload_names_file(): void
	{
		$this->database->enable_email = 1;
		$this->database->enable_email_notification = 1;

		// The moderator of the wiki wants to receive the mails.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user_setting ' .
			'SET send_watchmail = 1 ' .
			'WHERE user_id = 1'
		);

		$this->engine->notify_upload(2, 1, 'TestPage', 'photo.png', 2, 'TestUser', false);

		self::assertCount(1, $this->engine->sent_mails, 'The moderator of the wiki was not told about the upload.');

		$mail = $this->engine->sent_mails[0];

		self::assertStringContainsString('photo.png', $mail['body'], 'The notification does not name the file.');
		self::assertStringContainsString('TestPage', $mail['body'], 'The notification does not name the page.');
	}

	public function test_notification_of_a_global_upload_names_global_space(): void
	{
		$this->database->enable_email = 1;
		$this->database->enable_email_notification = 1;

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user_setting ' .
			'SET send_watchmail = 1 ' .
			'WHERE user_id = 1'
		);

		$this->engine->notify_upload(0, 1, '', 'photo.png', 2, 'TestUser', false);

		self::assertCount(1, $this->engine->sent_mails, 'The moderator of the wiki was not told about the upload.');

		$mail = $this->engine->sent_mails[0];

		self::assertStringContainsString('photo.png', $mail['body'], 'The notification does not name the file.');
		self::assertStringContainsString(
			$this->engine->_t('UploadGlobal'),
			$mail['body'],
			'The notification does not name the global space.'
		);
	}

	public function test_uploader_is_not_told_about_their_upload(): void
	{
		$this->database->enable_email = 1;
		$this->database->enable_email_notification = 1;

		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'user_setting ' .
			'SET send_watchmail = 1 ' .
			'WHERE user_id = 1'
		);

		// The administrator uploads the file: the administrator is the
		// moderator of the wiki and must not be told about their upload.
		$this->engine->notify_upload(2, 1, 'TestPage', 'photo.png', 1, 'Admin', false);

		self::assertSame([], $this->engine->sent_mails, 'The uploader was told about their own upload.');
	}
}
