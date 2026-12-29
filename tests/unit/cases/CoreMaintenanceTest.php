<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The maintenance of the core of the wiki.
 *
 * The maintenance of the wiki is the work that the wiki does from time to
 * time: the sitemap of the wiki, the thumbnails of the pictures that are gone
 * and the leftovers of the files.
 */
final class CoreMaintenanceTest extends CoreTestCase
{
	public function test_sitemap_of_wiki_is_wanted(): void
	{
		$this->engine->update_sitemap();

		self::assertSame(1, (int) $this->engine->sess->xml_sitemap_update, 'The wiki does not want a new sitemap.');
	}

	public function test_sitemap_of_wiki_is_written(): void
	{
		$this->database->xml_sitemap = 1;
		$this->database->xml_sitemap_time = 0;

		// A page of the wiki has changed: the wiki wants a new sitemap.
		$this->engine->update_sitemap();

		$this->engine->write_sitemap();

		self::assertFileExists(
			XML_DIR . '/' . SITEMAP_XML,
			'The wiki did not write the sitemap of the wiki.'
		);

		$sitemap = (string) file_get_contents(XML_DIR . '/' . SITEMAP_XML);

		self::assertStringContainsString('<url>', $sitemap, 'The sitemap of the wiki holds no page.');
	}

	public function test_sitemap_of_wiki_is_not_written_when_it_is_not_wanted(): void
	{
		$this->database->xml_sitemap = 1;
		$this->database->xml_sitemap_time = 0;

		@unlink(XML_DIR . '/' . SITEMAP_XML);

		$this->engine->write_sitemap();

		self::assertFileDoesNotExist(
			XML_DIR . '/' . SITEMAP_XML,
			'The wiki wrote the sitemap of the wiki although nobody wanted it.'
		);
	}

	public function test_links_to_file_of_page_are_removed_with_file(): void
	{
		$file_id = $this->file_id();

		self::assertNotSame(0, $file_id, 'The fixture wiki has no file.');

		self::assertTrue($this->engine->remove_file_link($file_id), 'The links to the file were not removed.');

		self::assertSame(0, $this->links_to_file($file_id), 'The links to the file are still there.');
	}

	public function test_links_to_file_of_no_file_are_not_removed(): void
	{
		self::assertFalse($this->engine->remove_file_link(), 'The core removed the links to no file.');
	}

	public function test_links_to_files_of_page_are_removed_with_page(): void
	{
		$file_id = $this->file_id();

		self::assertNotSame(0, $file_id, 'The fixture wiki has no file.');

		self::assertSame(2, $this->links_to_file($file_id), 'The fixture wiki has no links to the file.');

		self::assertTrue(
			$this->engine->remove_file_link(null, 'TestPage'),
			'The links to the files of the page were not removed.'
		);

		// The page that uses the file is not the page that owns it: the
		// link of the other page is still there.
		self::assertSame(
			1,
			$this->links_to_file($file_id),
			'The links to the file of the other page were removed as well.'
		);
	}

	public function test_meta_data_of_file_is_removed_with_file(): void
	{
		$file = $this->database->load_single(
			'SELECT * FROM ' . $this->database->table_prefix . 'file ' .
			'WHERE file_id = ' . $this->file_id() . ' ' .
			'LIMIT 1'
		);

		self::assertNotNull($file, 'The fixture wiki has no file.');

		self::assertTrue($this->engine->remove_file_meta($file), 'The meta data of the file was not removed.');

		self::assertSame(0, $this->links_to_file((int) $file['file_id']), 'The links to the file are still there.');
	}

	public function test_thumbnails_of_picture_are_removed_with_file(): void
	{
		$directory = $this->temporary_directory('thumbnails');

		$name = 'the-picture.png';

		$thumbnails = [
			$directory . '/' . hash('sha1', $name) . '.thumb.100x50.png',
			$directory . '/' . hash('sha1', $name) . '.thumb.200x100.png',
		];

		foreach ($thumbnails as $thumbnail) {
			file_put_contents($thumbnail, 'the thumbnail of the picture');
		}

		// The thumbnails of the picture of the global space live in the
		// directory of the thumbnails of the wiki.
		$global = THUMB_DIR . '/' . hash('sha1', $name) . '.thumb.100x50.png';

		file_put_contents($global, 'the thumbnail of the picture');

		$removed = $this->engine->purge_thumbnails($name, 0, 'png');

		self::assertSame(1, $removed, 'The thumbnail of the picture was not removed.');

		self::assertFileDoesNotExist($global, 'The thumbnail of the picture is still there.');

		@unlink($global);
	}

	/**
	 * The id of the file of the fixture wiki.
	 */
	private function file_id(): int
	{
		$file = $this->database->load_single(
			'SELECT file_id FROM ' . $this->database->table_prefix . 'file ' .
			'LIMIT 1'
		);

		return (int) ($file['file_id'] ?? 0);
	}

	/**
	 * The number of the links to the file of the fixture wiki.
	 */
	private function links_to_file(int $file_id): int
	{
		$row = $this->database->load_single(
			'SELECT COUNT(file_id) AS n FROM ' . $this->database->table_prefix . 'file_link ' .
			'WHERE file_id = ' . $file_id . ' '
		);

		return (int) ($row['n'] ?? 0);
	}
}
