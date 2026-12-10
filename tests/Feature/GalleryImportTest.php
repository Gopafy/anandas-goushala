<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_resizes_photos_and_adds_visible_gallery_items(): void
    {
        GalleryItem::query()->delete(); // ignore the bundled photos added by migration
        Storage::fake('public');
        $dir = sys_get_temp_dir().'/gal_'.uniqid();
        mkdir($dir);
        $img = imagecreatetruecolor(2400, 1800);
        imagejpeg($img, $dir.'/DSC_0001.JPG', 90);
        file_put_contents($dir.'/notes.txt', 'ignore me');

        $this->artisan('gallery:import', ['dir' => $dir, '--album' => 'Goushala', '--max' => 1000])->assertSuccessful();

        $item = GalleryItem::firstOrFail();
        $this->assertSame('Goushala', $item->album);
        $this->assertTrue($item->is_visible);
        Storage::disk('public')->assertExists($item->file_path);
        $this->assertStringEndsWith('.webp', $item->file_path);
        Storage::disk('public')->assertExists($item->thumbnail);
        [$w, $h, $type] = getimagesizefromstring(Storage::disk('public')->get($item->file_path));
        $this->assertSame(IMAGETYPE_WEBP, $type);
        $this->assertSame(1000, max($w, $h));
        $this->get('/gallery')->assertOk();

        array_map('unlink', glob($dir.'/*'));
        rmdir($dir);
    }

    public function test_import_reports_missing_folder(): void
    {
        $this->artisan('gallery:import', ['dir' => '/no/such/folder'])->assertFailed();
    }
}
