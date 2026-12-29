<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/support/bootstrap.php';

/**
 * The thumbnails of the core of the wiki.
 *
 * The wiki shows the pictures of the pages in the size that the visitor asks
 * for: the core calculates the size of the picture and creates the thumbnail
 * of it.
 */
final class CoreThumbnailTest extends CoreTestCase
{
	public function test_size_of_picture_is_not_bigger_than_picture(): void
	{
		self::assertSame(
			[200, 100],
			$this->engine->check_max_img_size(300, 300, 200, 100),
			'The size of the picture is bigger than the picture.'
		);
	}

	public function test_size_of_picture_may_be_bigger_than_picture(): void
	{
		self::assertSame(
			[300, 300],
			$this->engine->check_max_img_size(300, 300, 200, 100, true),
			'The size of the picture may not be bigger than the picture.'
		);
	}

	public function test_width_of_thumbnail_is_calculated(): void
	{
		self::assertSame([100, 50], $this->engine->calc_img_width(100, 200, 100));
	}

	public function test_height_of_thumbnail_is_calculated(): void
	{
		self::assertSame([100, 50], $this->engine->calc_img_height(50, 200, 100));
	}

	public function test_size_of_thumbnail_is_calculated(): void
	{
		// The picture is 200x100, the thumbnail must not be bigger than
		// 100x100.
		self::assertSame([100, 50], $this->engine->calc_img_size(100, 100, 200, 100));
	}

	public function test_size_of_a_picture_that_is_not_scaled_is_kept(): void
	{
		self::assertSame([200, 100], $this->engine->calc_img_size(0, 0, 200, 100));
	}

	public function test_size_of_picture_is_calculated_from_width(): void
	{
		self::assertSame([100, 50], $this->engine->get_img_width_height(100, 0, 200, 100));
	}

	public function test_size_of_picture_is_calculated_from_height(): void
	{
		self::assertSame([100, 50], $this->engine->get_img_width_height(0, 50, 200, 100));
	}

	public function test_size_of_picture_is_kept_when_visitor_asks_for_no_size(): void
	{
		self::assertSame([200, 100], $this->engine->get_img_width_height(null, null, 200, 100));
	}

	public function test_name_of_thumbnail_of_picture_is_known(): void
	{
		$name = $this->engine->thumb_name('the-picture.png', 100, 50, 'png');

		self::assertStringEndsWith('.thumb.100x50.png', $name);
		self::assertSame(hash('sha1', 'the-picture.png'), substr($name, 0, 40));
	}

	public function test_name_of_thumbnail_of_picture_is_not_name_of_picture(): void
	{
		self::assertNotSame(
			'the-picture.png',
			$this->engine->thumb_name('the-picture.png', 100, 50, 'png')
		);
	}

	public function test_area_of_picture_is_checked(): void
	{
		$this->database->max_image_area = 1000;

		self::assertTrue($this->engine->thumbnail_image_area(10, 10), 'The picture is too big for the wiki.');
		self::assertFalse($this->engine->thumbnail_image_area(100, 100), 'The picture is small enough for the wiki.');
	}

	public function test_area_of_picture_is_not_checked_when_wiki_does_not_limit_it(): void
	{
		$this->database->max_image_area = -1;

		self::assertTrue($this->engine->thumbnail_image_area(10000, 10000));
	}

	public function test_thumbnail_of_picture_is_created(): void
	{
		if (!extension_loaded('gd')) {
			self::markTestSkipped('The wiki needs the library of the images for the thumbnails.');
		}

		$directory = $this->temporary_directory('thumbnails');

		$source = $directory . '/the-picture.png';
		$thumbnail = $directory . '/the-thumb.png';

		$image = imagecreatetruecolor(200, 100);

		imagefill($image, 0, 0, imagecolorallocate($image, 200, 200, 200));

		imagepng($image, $source);

		self::assertFileExists($source);

		$this->engine->create_thumbnail($thumbnail, $source, 100, 50);

		self::assertFileExists($thumbnail, 'The wiki did not create the thumbnail of the picture.');

		$size = getimagesize($thumbnail);

		self::assertSame(100, $size[0], 'The thumbnail of the picture has the wrong width.');
		self::assertSame(50, $size[1], 'The thumbnail of the picture has the wrong height.');
	}

	public function test_thumbnail_of_a_picture_that_is_not_there_is_not_created(): void
	{
		$directory = $this->temporary_directory('thumbnails');

		$this->engine->create_thumbnail($directory . '/the-thumb.png', $directory . '/no-picture.png', 100, 50);

		self::assertFileDoesNotExist($directory . '/the-thumb.png', 'The wiki created a thumbnail of a picture that is not there.');
	}

	public function test_thumbnail_of_picture_is_not_created_twice(): void
	{
		$directory = $this->temporary_directory('thumbnails');

		$thumbnail = $directory . '/the-thumb.png';

		file_put_contents($thumbnail, 'the thumbnail of the picture');

		$this->engine->create_thumbnail($thumbnail, $directory . '/no-picture.png', 100, 50);

		self::assertSame(
			'the thumbnail of the picture',
			(string) file_get_contents($thumbnail),
			'The wiki wrote the thumbnail of the picture again.'
		);
	}
}
