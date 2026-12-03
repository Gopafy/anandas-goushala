<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_gallery_hides_items_without_a_file_but_keeps_youtube(): void
    {
        GalleryItem::query()->delete(); // ignore the bundled photos added by migration
        GalleryItem::create(['title' => 'HasFile', 'type' => 'image', 'file_path' => 'gallery/images/a.jpg', 'is_visible' => true]);
        GalleryItem::create(['title' => 'NoFileBlank', 'type' => 'image', 'file_path' => null, 'is_visible' => true]);
        GalleryItem::create(['title' => 'Tube', 'type' => 'youtube', 'youtube_id' => 'abcdefghijk', 'is_visible' => true]);

        $titles = GalleryItem::visible()->pluck('title')->all();

        $this->assertContains('HasFile', $titles);
        $this->assertContains('Tube', $titles);
        $this->assertNotContains('NoFileBlank', $titles);
        $this->get('/gallery')->assertOk()->assertDontSee('NoFileBlank');
    }
}
