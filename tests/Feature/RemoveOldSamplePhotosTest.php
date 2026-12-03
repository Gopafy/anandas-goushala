<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RemoveOldSamplePhotosTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_removes_the_old_sample_photos_only(): void
    {
        GalleryItem::query()->delete(); // ignore the bundled photos added by migration
        Storage::fake('public');
        $old = 'gallery/images/8zNi81oEocQLXiY2bWOYasxOUIDlzA6lF50eEEpx.jpg';
        Storage::disk('public')->put($old, 'x');
        Storage::disk('public')->put('gallery/images/new.jpg', 'y');
        GalleryItem::create(['title' => 'Old', 'type' => 'image', 'file_path' => $old, 'is_visible' => true]);
        GalleryItem::create(['title' => 'New', 'type' => 'image', 'file_path' => 'gallery/images/new.jpg', 'is_visible' => true]);

        (require database_path('migrations/2026_12_02_110000_remove_old_sample_gallery_photos.php'))->up();

        $this->assertSame(['New'], GalleryItem::pluck('title')->all());
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists('gallery/images/new.jpg');
    }
}
