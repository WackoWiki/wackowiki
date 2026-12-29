<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the handlers of the files of a page.
 *
 * The group holds the handler that lists the attachments of a page, the
 * handler that sends a file, the handler that shows and changes the
 * properties of a file, the handler that uploads a file and the panel of the
 * files that the handler of the page shows.
 */
final class HandlerFileTest extends PageHandlerTestCase
{
	use SourceDirectory;

	public function test_attachments_handler_lists_file_of_page(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('attachments');

		self::assertStringContainsString('Attachments', $output);
		self::assertStringContainsString('photo.png', $output);
		self::assertStringContainsString('file_id=1', $output);
	}

	public function test_attachments_handler_of_a_visitor_without_right_refuses(): void
	{
		$output = $this->request('attachments');

		self::assertStringContainsString("You aren't allowed to read this page.", $output);
		self::assertContains(403, $this->http->statuses);
	}

	public function test_attachments_handler_of_global_files_lists_nothing(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('attachments', ['files' => 'global']);

		self::assertStringContainsString('Attachments', $output);
	}

	public function test_file_handler_sends_file_of_page(): void
	{
		$this->login_as('TestUser');

		$this->request('file', ['get' => 'photo.png']);

		self::assertCount(1, $this->http->sent_files);
		self::assertStringContainsString('photo.png', $this->http->sent_files[0]['path']);
		self::assertSame('photo.png', $this->http->sent_files[0]['filename']);
	}

	public function test_file_handler_of_a_file_that_is_not_there_answers_with_status404(): void
	{
		$this->login_as('TestUser');

		$this->request('file', ['get' => 'not-there.png']);

		self::assertContains(404, $this->http->statuses);
	}

	public function test_file_handler_of_an_invalid_name_answers_with_status404(): void
	{
		$this->login_as('TestUser');

		$this->request('file', ['get' => '../secret.txt']);

		self::assertContains(404, $this->http->statuses);
	}

	public function test_file_handler_without_a_name_redirects_to_page(): void
	{
		$this->login_as('TestUser');

		$this->request('file');

		self::assertNotSame([], $this->redirect_urls());
	}

	public function test_file_meta_handler_shows_properties_of_file(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('filemeta', ['file_id' => 1]);

		self::assertStringContainsString('photo.png', $output);
		self::assertStringContainsString('A photo of the test', $output);
	}

	public function test_file_meta_handler_shows_properties_of_a_file_without_a_caption(): void
	{
		// The caption of a file may be empty: the column of the database
		// holds nothing then. The handler must not fall over.
		$this->database->sql_query(
			'UPDATE ' . $this->database->table_prefix . 'file ' .
			'SET caption = NULL WHERE file_id = 1'
		);

		$this->login_as('TestUser');

		$output = $this->request('filemeta', ['file_id' => 1]);

		self::assertStringContainsString('photo.png', $output);
		self::assertStringContainsString('A photo of the test', $output);
	}

	public function test_file_meta_handler_shows_form_of_properties(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('filemeta', ['file_id' => 1, 'm' => 'edit']);

		self::assertStringContainsString('name="edit_file"', $output);
		self::assertStringContainsString('name="file_description"', $output);

		// The label of the template of the license points to the field
		// "license": the handler must ask the core for that name.
		self::assertStringContainsString('name="license"', $output);

		// The template of the editor closes the headline of the name of the
		// file: the handler must not close it a second time.
		self::assertStringNotContainsString('</h4></h4>', $output);
	}

	public function test_file_meta_handler_changes_properties_of_file(): void
	{
		$this->login_as('TestUser');

		$this->post('filemeta', [
			'_action'			=> 'edit_file',
			'file_id'			=> 1,
			'file_description'	=> 'Another description of the photo',
			'caption'			=> 'The caption of the photo',
			'author'			=> 'The author of the photo',
			'source'			=> '',
			'source_url'		=> '',
			'file_lang'			=> 'en',
		]);

		$file = $this->database->load_single(
			'SELECT file_description, caption, author FROM ' . $this->database->table_prefix . 'file ' .
			'WHERE file_id = 1 LIMIT 1'
		);

		self::assertNotNull($file);
		self::assertSame('Another description of the photo', $file['file_description']);
		self::assertSame('The caption of the photo', $file['caption']);
		self::assertSame('The author of the photo', $file['author']);
	}

	public function test_file_meta_handler_drops_an_invalid_address_of_source(): void
	{
		$this->login_as('TestUser');

		$this->post('filemeta', [
			'_action'			=> 'edit_file',
			'file_id'			=> 1,
			'file_description'	=> 'Another description of the photo',
			'caption'			=> 'The caption of the photo',
			'author'			=> 'The author of the photo',
			'source'			=> 'The source of the photo',
			'source_url'		=> 'not an address',
			'file_lang'			=> 'en',
		]);

		$file = $this->database->load_single(
			'SELECT source, source_url FROM ' . $this->database->table_prefix . 'file ' .
			'WHERE file_id = 1 LIMIT 1'
		);

		self::assertNotNull($file);
		self::assertSame('The source of the photo', $file['source']);
		self::assertSame('', $file['source_url'], 'The address that is not an address was stored.');
	}

	public function test_file_meta_handler_of_another_user_refuses(): void
	{
		$this->login_as('SecondUser');

		$output = $this->request('filemeta', ['file_id' => 1, 'm' => 'edit']);

		// The user that may not change the file gets the page of the file,
		// the handler does not offer the form and the tab of the form.
		self::assertStringContainsString('photo.png', $output);
		self::assertStringNotContainsString('name="edit_file"', $output);
		self::assertStringNotContainsString('m=edit', $output);
	}

	public function test_file_meta_handler_of_a_file_that_is_not_there_says_so(): void
	{
		$this->login_as('TestUser');

		$this->request('filemeta', ['file_id' => 99]);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('File not found.', $messages[0][0]);
	}

	public function test_upload_handler_shows_form_to_administrator(): void
	{
		$this->login_as('Admin');

		$output = $this->request('upload');

		self::assertStringContainsString('Upload files', $output);
		self::assertStringContainsString('name="upload"', $output);
	}

	public function test_upload_handler_of_a_user_without_right_shows_no_form(): void
	{
		$this->login_as('TestUser');

		$output = $this->request('upload');

		self::assertStringContainsString('Upload files', $output);
		self::assertStringNotContainsString('name="upload"', $output);
	}

	public function test_upload_handler_offers_overwrite_option_in_tab_of_java_script(): void
	{
		$this->login_as('Admin');

		$output = $this->request('upload');

		// The tab of JavaScript has an option of its own to overwrite a file:
		// the visitor may not see it otherwise.
		self::assertStringContainsString('name="file_overwrite" id="upload_overwrite_ajax"', $output);

		$ajax = strpos($output, 'id="tab-ajax"');
		$overwrite = strpos($output, 'id="upload_overwrite_ajax"');
		$classic = strpos($output, 'id="tab-classic"');

		self::assertIsInt($ajax);
		self::assertIsInt($overwrite);
		self::assertIsInt($classic);
		self::assertLessThan($overwrite, $ajax, 'The option to overwrite is not in the tab of JavaScript.');
		self::assertLessThan($classic, $overwrite, 'The option to overwrite is not in the tab of JavaScript.');
	}

	public function test_upload_handler_shows_place_of_file_in_tab_of_java_script(): void
	{
		$this->login_as('Admin');

		$output = $this->request('upload');

		// The two tabs of the form have a radio of their own for the place
		// of the file: the radio of the tab of JavaScript is selected, the
		// visitor sees the choice of the tab that he looks at.
		self::assertStringContainsString('name="upload_to_ajax" id="upload_global_ajax"', $output);
		self::assertMatchesRegularExpression(
			'/name="upload_to_ajax"[^>]*value="local"[^>]*checked/',
			$output
		);
		self::assertStringContainsString('name="upload_to" id="upload_global" value="global"', $output);

		// The places of the file are in the same order in the two tabs: the
		// global space first, the space of the page then.
		$ajax = strpos($output, 'id="upload_global_ajax"');
		$local = strpos($output, 'id="upload_local_ajax"');
		$classic_global = strpos($output, 'id="upload_global"');
		$classic_local = strpos($output, 'id="upload_local"');

		self::assertIsInt($ajax);
		self::assertIsInt($local);
		self::assertIsInt($classic_global);
		self::assertIsInt($classic_local);
		self::assertLessThan($local, $ajax, 'The places of the file are not in the order of the classic tab.');
		self::assertLessThan($classic_local, $classic_global, 'The places of the file are not in the order of the classic tab.');
	}

	public function test_script_of_browser_reads_options_of_tab_of_java_script(): void
	{
		$script = file_get_contents(self::source_directory() . '/js/components/upload.js');

		self::assertIsString($script);

		// The script reads the place of the file and the option to overwrite
		// from the tab of JavaScript: the tab that the visitor sees.
		self::assertStringContainsString(
			"const uploadTo = tabAjax.querySelector('input[name=\"upload_to_ajax\"]:checked')",
			$script
		);
		self::assertStringContainsString(
			"const overwrite = tabAjax.querySelector('input[name=\"file_overwrite\"]')",
			$script
		);
	}

	public function test_upload_handler_of_a_user_without_right_to_global_space_refuses(): void
	{
		$this->login_as('TestUser');

		// The right to upload into the global space is the right of the wiki:
		// the request of the visitor does not give it.
		$this->post('upload', ['upload' => '1', 'upload_to' => 'global']);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('You are not allowed to upload files here.', $messages[0][0]);
	}

	public function test_upload_handler_of_global_space_of_a_user_with_right_accepts_request(): void
	{
		$this->login_as('SecondUser');

		// The wiki allows the user to upload into the global space. The
		// user may not upload into the page of the request: the right of the
		// global space is the right of the wiki.
		$this->database->upload = 'SecondUser';

		$_FILES['file'] = [
			'name'		=> '',
			'type'		=> '',
			'tmp_name'	=> '',
			'error'		=> UPLOAD_ERR_NO_FILE,
			'size'		=> 0,
		];

		$this->post('upload', ['upload' => '1', 'upload_to' => 'global']);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('There was no file in form', $messages[0][0]);
	}

	public function test_upload_handler_of_a_form_without_a_file_says_so(): void
	{
		$this->login_as('Admin');

		$_FILES['file'] = [
			'name'		=> '',
			'type'		=> '',
			'tmp_name'	=> '',
			'error'		=> UPLOAD_ERR_NO_FILE,
			'size'		=> 0,
		];

		$this->post('upload', ['upload' => '1']);

		$messages = $this->messages();

		self::assertNotSame([], $messages);
		self::assertStringContainsString('There was no file in form', $messages[0][0]);
	}

	public function test_upload_handler_of_an_ajax_request_answers_with_json(): void
	{
		$this->login_as('Admin');

		$accept = $_SERVER['HTTP_ACCEPT'] ?? null;

		$_SERVER['HTTP_ACCEPT'] = 'application/json';

		try {
			$this->post('upload', ['upload' => '1', 'ajax' => '1']);
		}
		finally {
			if ($accept === null) {
				unset($_SERVER['HTTP_ACCEPT']);
			} else {
				$_SERVER['HTTP_ACCEPT'] = $accept;
			}
		}

		self::assertCount(1, $this->http->json_responses);
		self::assertArrayHasKey('error', $this->http->json_responses[0]['data']);
	}

	public function test_panel_of_files_shows_file_of_page(): void
	{
		$output = $this->request('show', ['show_files' => 1]);

		self::assertStringContainsString('<section id="section-files">', $output);
		self::assertStringContainsString('photo.png', $output);
	}

	public function test_panel_of_files_is_shown_on_every_page(): void
	{
		// The panel of the files is a part of every page: a request that
		// shows a page after another one must show the panel again.
		$first = $this->request('show', ['show_files' => 1]);
		$second = $this->request('show', ['show_files' => 1]);

		self::assertStringContainsString('<section id="section-files">', $first);
		self::assertStringContainsString('<section id="section-files">', $second);
	}

	public function test_panel_of_files_of_a_page_without_files_offers_form(): void
	{
		$this->login_as('Admin');
		$this->show_page('LinkingPage');

		$output = $this->request('show', ['show_files' => 0]);

		self::assertStringContainsString('<section id="section-files">', $output);
		self::assertStringContainsString('show_files=1', $output);
	}
}
