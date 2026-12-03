<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Safe everywhere: creates missing admin users, poojas and bundled gallery photos.
        $this->call([
            AdminUserSeeder::class,
            PoojaSeeder::class,
            GallerySeeder::class,
        ]);

        // Sample articles, donations and enquiries are for local/demo databases only.
        if (! app()->environment('production')) {
            $this->call([
                ArticleSeeder::class,
                DonationSeeder::class,
                ContactEnquirySeeder::class,
            ]);
        }
    }
}
