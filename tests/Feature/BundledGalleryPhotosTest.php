<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BundledGalleryPhotosTest extends TestCase
{
    use RefreshDatabase;

    public function test_bundled_photos_exist_in_the_repo_and_show_on_the_public_pages(): void
    {
        $items = GalleryItem::where('file_path', 'like', 'assets/gallery/%')->get();

        $this->assertCount(69, $items);
        foreach ($items as $item) {
            $this->assertFileExists(public_path($item->file_path), "{$item->file_path} is not committed");
            $this->assertStringStartsWith(url('/assets/gallery/'), $item->media_url);
        }

        $this->get('/gallery')->assertOk()->assertSee('assets/gallery/thumbs/goushala-', false);
        $this->get('/')->assertOk()->assertSee('assets/gallery/thumbs/goushala-', false);
    }

    public function test_uploaded_files_still_resolve_through_storage(): void
    {
        $item = new GalleryItem(['file_path' => 'gallery/images/x.jpg']);

        $this->assertSame(asset('storage/gallery/images/x.jpg'), $item->media_url);
    }

    public function test_migration_is_idempotent(): void
    {
        (require database_path('migrations/2026_12_10_100000_convert_gallery_to_webp_and_add_photos_31_to_69.php'))->up();

        $this->assertSame(69, GalleryItem::where('file_path', 'like', 'assets/gallery/%')->count());
    }

    public function test_every_bundled_photo_has_a_small_thumbnail_used_by_grids(): void
    {
        foreach (GalleryItem::where('file_path', 'like', 'assets/gallery/%')->get() as $item) {
            $thumb = public_path('assets/gallery/thumbs/'.basename($item->file_path));

            $this->assertFileExists($thumb);
            $this->assertLessThan(filesize(public_path($item->file_path)), filesize($thumb));
            $this->assertStringContainsString('/thumbs/', $item->thumb_url);
        }

        $this->get('/gallery')->assertSee('assets/gallery/thumbs/', false);
        $this->get('/')->assertSee('assets/gallery/thumbs/', false);
    }

    public function test_every_bundled_gallery_image_is_a_compressed_webp(): void
    {
        $files = array_merge(glob(public_path('assets/gallery/*.*')), glob(public_path('assets/gallery/thumbs/*.*')));

        $this->assertCount(138, $files); // 69 photos + 69 thumbnails
        foreach ($files as $file) {
            $this->assertSame('webp', pathinfo($file, PATHINFO_EXTENSION), basename($file).' must be WebP');
            $this->assertSame(IMAGETYPE_WEBP, getimagesize($file)[2], basename($file).' is not real WebP data');
            $this->assertLessThan(450 * 1024, filesize($file), basename($file).' is not compressed enough');
        }

        foreach (GalleryItem::where('file_path', 'like', 'assets/gallery/%')->get() as $item) {
            $this->assertStringEndsWith('.webp', $item->file_path);
            $this->assertFileExists(public_path($item->file_path));
        }
    }

    public function test_legacy_jpg_rows_resolve_to_their_webp_twins_before_the_migration_runs(): void
    {
        $item = new GalleryItem(['type' => 'image', 'file_path' => 'assets/gallery/goushala-01.jpg']);

        $this->assertStringEndsWith('/assets/gallery/goushala-01.webp', $item->media_url);
        $this->assertStringEndsWith('/assets/gallery/thumbs/goushala-01.webp', $item->thumb_url);
    }

    public function test_the_migration_renames_old_jpg_rows_to_webp(): void
    {
        GalleryItem::query()->forceDelete();
        GalleryItem::create(['type' => 'image', 'file_path' => 'assets/gallery/goushala-02.jpg', 'is_visible' => true]);

        (require database_path('migrations/2026_12_10_100000_convert_gallery_to_webp_and_add_photos_31_to_69.php'))->up();

        $this->assertSame(1, GalleryItem::where('file_path', 'assets/gallery/goushala-02.webp')->count());
        $this->assertSame(0, GalleryItem::where('file_path', 'like', '%.jpg')->count());
    }
}
