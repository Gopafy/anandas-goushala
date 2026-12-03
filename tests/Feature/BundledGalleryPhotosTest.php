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

        $this->assertCount(23, $items);
        foreach ($items as $item) {
            $this->assertFileExists(public_path($item->file_path), "{$item->file_path} is not committed");
            $this->assertStringStartsWith(url('/assets/gallery/'), $item->media_url);
        }

        $this->get('/gallery')->assertOk()->assertSee('assets/gallery/goushala-', false);
        $this->get('/')->assertOk()->assertSee('assets/gallery/goushala-', false);
    }

    public function test_uploaded_files_still_resolve_through_storage(): void
    {
        $item = new GalleryItem(['file_path' => 'gallery/images/x.jpg']);

        $this->assertSame(asset('storage/gallery/images/x.jpg'), $item->media_url);
    }

    public function test_migration_is_idempotent(): void
    {
        (require database_path('migrations/2026_12_03_100000_add_bundled_goushala_gallery_photos.php'))->up();

        $this->assertSame(23, GalleryItem::where('file_path', 'like', 'assets/gallery/%')->count());
    }
}
