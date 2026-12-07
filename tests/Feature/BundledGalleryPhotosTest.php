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

        $this->assertCount(30, $items);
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
        (require database_path('migrations/2026_12_03_100000_add_bundled_goushala_gallery_photos.php'))->up();
        (require database_path('migrations/2026_12_08_100000_add_goushala_photo_24.php'))->up();
        (require database_path('migrations/2026_12_09_100000_add_goushala_photos_25_to_30.php'))->up();

        $this->assertSame(30, GalleryItem::where('file_path', 'like', 'assets/gallery/%')->count());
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
}
