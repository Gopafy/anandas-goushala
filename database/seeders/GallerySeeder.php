<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('gallery_items')->delete();

        $items = [
            // ── Images ──────────────────────────────────────────────────────────
            [
                'title' => 'Morning Prayers at the Goushala',
                'description' => 'Sevaks begin each day with traditional prayers and worship of Gau Mata before the first feeding.',
                'type' => 'image',
                'file_path' => null,
                'thumbnail' => null,
                'youtube_url' => null,
                'youtube_id' => null,
                'album' => 'Daily Seva',
                'category' => 'Gau Seva',
                'is_visible' => true,
                'sort_order' => 1,
                'created_at' => Carbon::now()->subDays(45),
                'updated_at' => Carbon::now()->subDays(45),
            ],
            [
                'title' => 'Daily Feeding – Green Fodder Distribution',
                'description' => 'Fresh green fodder — grass, banana stems, and hay — distributed twice daily to all 60+ cows.',
                'type' => 'image',
                'file_path' => null,
                'thumbnail' => null,
                'youtube_url' => null,
                'youtube_id' => null,
                'album' => 'Daily Seva',
                'category' => 'Gau Seva',
                'is_visible' => true,
                'sort_order' => 2,
                'created_at' => Carbon::now()->subDays(40),
                'updated_at' => Carbon::now()->subDays(40),
            ],
            [
                'title' => 'The New Calf — Life Begins at the Goushala',
                'description' => 'A beautiful newborn calf takes her first steps, welcomed with joy by our entire sevak team.',
                'type' => 'image',
                'file_path' => null,
                'thumbnail' => null,
                'youtube_url' => null,
                'youtube_id' => null,
                'album' => 'Precious Moments',
                'category' => 'Gau Seva',
                'is_visible' => true,
                'sort_order' => 3,
                'created_at' => Carbon::now()->subDays(35),
                'updated_at' => Carbon::now()->subDays(35),
            ],
            [
                'title' => 'Saswatha Pooja Ceremony – Gow Aarti',
                'description' => 'Priests perform the sacred Gow Aarti during an annual Saswatha Pooja, with incense and lamps lit before Gau Mata.',
                'type' => 'image',
                'file_path' => null,
                'thumbnail' => null,
                'youtube_url' => null,
                'youtube_id' => null,
                'album' => 'Poojas & Rituals',
                'category' => 'Poojas',
                'is_visible' => true,
                'sort_order' => 4,
                'created_at' => Carbon::now()->subDays(30),
                'updated_at' => Carbon::now()->subDays(30),
            ],
            [
                'title' => 'Fruit Tree Plantation Drive',
                'description' => 'Volunteers and donors participate in our 150 Trees Green Mission, planting mango saplings in the Goushala grounds.',
                'type' => 'image',
                'file_path' => null,
                'thumbnail' => null,
                'youtube_url' => null,
                'youtube_id' => null,
                'album' => 'Green Mission',
                'category' => 'Events',
                'is_visible' => true,
                'sort_order' => 5,
                'created_at' => Carbon::now()->subDays(28),
                'updated_at' => Carbon::now()->subDays(28),
            ],
            [
                'title' => 'Veterinary Medical Camp',
                'description' => 'Our visiting veterinary team conducting quarterly health check-ups and vaccinations for all cows.',
                'type' => 'image',
                'file_path' => null,
                'thumbnail' => null,
                'youtube_url' => null,
                'youtube_id' => null,
                'album' => 'Medical Care',
                'category' => 'Gau Seva',
                'is_visible' => true,
                'sort_order' => 6,
                'created_at' => Carbon::now()->subDays(22),
                'updated_at' => Carbon::now()->subDays(22),
            ],
            [
                'title' => 'Donor Visit – Gau Seva Experience',
                'description' => 'A generous family from Bengaluru visits the Goushala, feeds Gau Mata, and participates in morning seva.',
                'type' => 'image',
                'file_path' => null,
                'thumbnail' => null,
                'youtube_url' => null,
                'youtube_id' => null,
                'album' => 'Donor Visits',
                'category' => 'Events',
                'is_visible' => true,
                'sort_order' => 7,
                'created_at' => Carbon::now()->subDays(18),
                'updated_at' => Carbon::now()->subDays(18),
            ],
            [
                'title' => 'Open Grazing – Cows in the Fields',
                'description' => 'Our cows enjoy free-range grazing in the lush green fields surrounding the Goushala during the monsoon season.',
                'type' => 'image',
                'file_path' => null,
                'thumbnail' => null,
                'youtube_url' => null,
                'youtube_id' => null,
                'album' => 'Daily Seva',
                'category' => 'Gau Seva',
                'is_visible' => true,
                'sort_order' => 8,
                'created_at' => Carbon::now()->subDays(15),
                'updated_at' => Carbon::now()->subDays(15),
            ],
            [
                'title' => 'Rescued Cow – Healing Journey',
                'description' => 'This cow was rescued from the streets of Mandya, malnourished and injured. Three months later, she is healthy and thriving.',
                'type' => 'image',
                'file_path' => null,
                'thumbnail' => null,
                'youtube_url' => null,
                'youtube_id' => null,
                'album' => 'Rescue Stories',
                'category' => 'Gau Seva',
                'is_visible' => true,
                'sort_order' => 9,
                'created_at' => Carbon::now()->subDays(12),
                'updated_at' => Carbon::now()->subDays(12),
            ],
            [
                'title' => 'Cow Bathing Day – Monthly Ritual',
                'description' => 'Every full moon, our sevaks give each cow a ceremonial bath with turmeric water — a traditional practice of reverence and hygiene.',
                'type' => 'image',
                'file_path' => null,
                'thumbnail' => null,
                'youtube_url' => null,
                'youtube_id' => null,
                'album' => 'Poojas & Rituals',
                'category' => 'Poojas',
                'is_visible' => true,
                'sort_order' => 10,
                'created_at' => Carbon::now()->subDays(8),
                'updated_at' => Carbon::now()->subDays(8),
            ],
        ];

        foreach ($items as $item) {
            DB::table('gallery_items')->insert($item);
        }

        $this->command->info('✓ '.count($items).' gallery items seeded (10 image placeholders).');
    }
}
