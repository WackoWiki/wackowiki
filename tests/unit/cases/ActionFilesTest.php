<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * Contract tests of the actions of the files.
 *
 * The group holds the actions that show the files of a page: the list of
 * the files, the gallery of the images, the form of the upload and the
 * image that the wiki picks at random.
 */
final class ActionFilesTest extends ActionTestCase
{
	public function test_files_of_page_are_listed(): void
	{
		$output = $this->request('files');

		self::assertStringContainsString('1 of 1 Files accessible from this page', $output);
		self::assertStringContainsString('photo.png', $output);
		self::assertStringContainsString('title="A photo of the test', $output);

		// The size of the file is written with a no-break space.
		self::assertStringContainsString('1.0' . NBSP . 'KiB', $output);
	}

	public function test_page_without_files_says_so(): void
	{
		$this->show_page('HomePage');

		$output = $this->request('files');

		self::assertStringContainsString('0 of 0 Files accessible from this page', $output);
		self::assertStringContainsString('There are no attached files to display.', $output);
	}

	public function test_files_of_page_show_name_of_every_language(): void
	{
		// The catalogue of the language of the visitor knows every language
		// of the wiki: the name of the language is the name of the visitor.
		$this->database->multilanguage = 1;
		$this->http->languages = ['en' => 'en', 'bn' => 'bn'];
		$this->engine->user_lang = 'de';
		$this->engine->page_lang = 'en';

		$output = $this->request('files', ['form' => 1, 'options' => 1]);

		self::assertStringContainsString('>Bengalisch (bn)</option>', $output);
	}

	public function test_gallery_shows_images_of_page(): void
	{
		$output = $this->request('gallery');

		self::assertStringContainsString('<table class="gallery"', $output);
		self::assertStringContainsString('get=photo.png', $output);

		// The description of the file is written with no-break spaces.
		self::assertStringContainsString('A' . NBSP . 'photo of' . NBSP . 'the' . NBSP . 'test', $output);
	}

	public function test_random_image_shows_an_image_of_page(): void
	{
		$output = $this->request('randomimage');

		self::assertStringContainsString('get=photo.png', $output);
		self::assertStringContainsString('file_id=1', $output);
	}

	public function test_random_image_says_so_when_there_is_none(): void
	{
		$this->show_page('HomePage');

		$output = $this->request('randomimage');

		self::assertStringContainsString('There are no attached files to display.', $output);
	}

	public function test_upload_is_denied_to_visitor(): void
	{
		$output = $this->request('upload');

		self::assertStringContainsString('You are not allowed to upload files here.', $output);
	}

	public function test_upload_form_is_shown_to_administrator(): void
	{
		$this->login_as('Admin');

		$output = $this->request('upload');

		self::assertStringContainsString('enctype="multipart/form-data"', $output);
		self::assertStringContainsString('name="file"', $output);
		self::assertStringContainsString('name="MAX_FILE_SIZE" value="512000"', $output);
	}

	public function test_global_upload_offers_public_namespace(): void
	{
		$this->login_as('Admin');

		$output = $this->request('upload', ['global' => 1]);

		self::assertStringContainsString('enctype="multipart/form-data"', $output);
		self::assertStringContainsString('name="upload_to" value="global"', $output);
		self::assertStringContainsString('id="upload_global_disabled"', $output);
	}
}
