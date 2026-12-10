<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GallerySeeder extends Seeder
{
    /**
     * Registers the (WebP) photos that ship with the code (public/assets/gallery).
     *
     * Idempotent and non-destructive: existing gallery items are never deleted,
     * and a photo that is already registered is skipped. There is no fake demo
     * content (no placeholder images or sample videos).
     */
    public function run(): void
    {
        $files = collect(glob(public_path('assets/gallery/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [])
            ->map(fn ($path) => basename($path))
            ->sort()
            ->values();

        $sort = (int) DB::table('gallery_items')->max('sort_order');
        $added = 0;

        foreach ($files as $file) {
            $path = 'assets/gallery/'.$file;

            // Match on the file name without its extension: a row that still says
            // goushala-01.jpg (before the WebP migration) already counts as registered.
            $stem = 'assets/gallery/'.pathinfo($file, PATHINFO_FILENAME);

            if (DB::table('gallery_items')->where(function ($q) use ($path, $stem) {
                $q->where('file_path', $path)->orWhere('file_path', 'like', $stem.'.%');
            })->exists()) {
                continue;
            }

            DB::table('gallery_items')->insert([
                'title' => null,
                'type' => 'image',
                'file_path' => $path,
                'album' => 'Goushala',
                'is_visible' => true,
                'sort_order' => ++$sort,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $added++;
        }

        $this->command?->info("✓ Gallery: {$added} bundled photo(s) added, ".($files->count() - $added).' already present.');
    }
}
