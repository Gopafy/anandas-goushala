<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RemoveDemoGalleryMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_removes_placeholder_youtube_and_stock_photos_but_keeps_real_content(): void
    {
        GalleryItem::query()->delete(); // ignore the bundled photos added by migration
        Storage::fake('public');
        $stock = 'gallery/images/mLzwJMJTHgNIKMpPkjpvnDGEUCtu7gODAmkUWqrY.webp';
        Storage::disk('public')->put($stock, 'x');
        Storage::disk('public')->put('gallery/images/real.jpg', 'y');

        GalleryItem::create(['title' => 'Stock', 'type' => 'image', 'file_path' => $stock, 'is_visible' => true]);
        GalleryItem::create(['title' => 'Rick', 'type' => 'youtube', 'youtube_id' => 'dQw4w9WgXcQ', 'is_visible' => true]);
        GalleryItem::create(['title' => 'Real photo', 'type' => 'image', 'file_path' => 'gallery/images/real.jpg', 'is_visible' => true]);
        GalleryItem::create(['title' => 'Real video', 'type' => 'youtube', 'youtube_id' => 'abcdefghijk', 'is_visible' => true]);

        (require database_path('migrations/2026_12_02_100000_remove_demo_gallery_media.php'))->up();

        $this->assertEqualsCanonicalizing(['Real photo', 'Real video'], GalleryItem::pluck('title')->all());
        Storage::disk('public')->assertMissing($stock);
        Storage::disk('public')->assertExists('gallery/images/real.jpg');
    }
}
