<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\GalleryItem;
use App\Models\Pooja;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DonationSeeder;
use Database\Seeders\GallerySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_gallery_seeder_is_idempotent_and_never_deletes_existing_items(): void
    {
        $mine = GalleryItem::create(['title' => 'Mine', 'type' => 'image', 'file_path' => 'gallery/images/mine.jpg', 'is_visible' => true]);
        $before = GalleryItem::where('file_path', 'like', 'assets/gallery/%')->count();

        $this->seed(GallerySeeder::class);
        $this->seed(GallerySeeder::class);

        $this->assertNotNull(GalleryItem::find($mine->id));
        $this->assertSame($before, GalleryItem::where('file_path', 'like', 'assets/gallery/%')->count());
        $this->assertSame(0, GalleryItem::where('type', 'youtube')->count());
    }

    public function test_demo_seeders_never_wipe_existing_donations(): void
    {
        Donation::create(['donor_name' => 'Real Donor', 'donor_email' => 'r@example.test', 'donor_phone' => '1', 'amount' => 500]);

        $this->seed(DonationSeeder::class);

        $this->assertSame(['Real Donor'], Donation::pluck('donor_name')->all());
    }

    public function test_production_seeding_skips_demo_data(): void
    {
        $this->app['env'] = 'production';

        $this->artisan('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true])->assertSuccessful();

        $this->assertSame(0, Donation::count());
        $this->assertGreaterThan(0, Pooja::count());
    }

    public function test_gallery_seeder_registers_every_photo_in_the_bundled_folder(): void
    {
        GalleryItem::withTrashed()->forceDelete();

        $this->seed(GallerySeeder::class);

        $files = collect(glob(public_path('assets/gallery/*.webp')))->map(fn ($f) => 'assets/gallery/'.basename($f))->sort()->values()->all();
        $this->assertCount(69, $files);
        $this->assertSame($files, GalleryItem::orderBy('file_path')->pluck('file_path')->all());
    }

    public function test_gallery_seeder_does_not_duplicate_a_photo_still_registered_as_jpg(): void
    {
        GalleryItem::withTrashed()->forceDelete();
        GalleryItem::create(['type' => 'image', 'file_path' => 'assets/gallery/goushala-01.jpg', 'is_visible' => true]);

        $this->seed(GallerySeeder::class);

        $this->assertSame(1, GalleryItem::where('file_path', 'like', 'assets/gallery/goushala-01.%')->count());
        $this->assertSame(69, GalleryItem::where('file_path', 'like', 'assets/gallery/%')->count());
    }
}
