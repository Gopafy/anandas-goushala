<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryPageLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_gallery_shows_20_items_per_page_in_a_row_wise_grid(): void
    {
        GalleryItem::query()->delete();
        foreach (range(1, 45) as $i) {
            GalleryItem::create(['title' => sprintf('Photo %02d', $i), 'type' => 'image', 'file_path' => "gallery/images/p{$i}.jpg", 'is_visible' => true, 'sort_order' => $i]);
        }

        $page1 = $this->get('/gallery')->assertOk();
        $this->assertSame(20, substr_count($page1->getContent(), 'class="gallery-card'));
        $page1->assertSee('Photo 01')->assertSee('Photo 20')->assertDontSee('Photo 21');
        // CSS grid (row-wise), not CSS columns (column-wise)
        $page1->assertSee('grid grid-cols-2 lg:grid-cols-4', false)->assertDontSee('columns-2', false);

        $this->get('/gallery?page=2')->assertSee('Photo 21')->assertSee('Photo 40')->assertDontSee('Photo 41');
        $this->get('/gallery?page=3')->assertSee('Photo 41')->assertSee('Photo 45');
    }

    public function test_short_gallery_pages_do_not_force_a_full_screen_empty_section(): void
    {
        GalleryItem::query()->delete();
        foreach (range(1, 22) as $i) {
            GalleryItem::create(['title' => "P{$i}", 'type' => 'image', 'file_path' => "gallery/images/p{$i}.jpg", 'is_visible' => true, 'sort_order' => $i]);
        }

        // Page 2 only has 2 photos; the section must size to its content.
        $this->get('/gallery?page=2')->assertOk()->assertDontSee('bg-cream min-h-screen', false)->assertSee('py-16 md:py-24 bg-cream relative overflow-hidden', false);
    }
}
