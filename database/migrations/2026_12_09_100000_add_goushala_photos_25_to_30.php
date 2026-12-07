<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Photos shipped inside the repository (public/assets/gallery): the goushala buildings and grounds. */
    private const PHOTOS = [
        'goushala-25.jpg',
        'goushala-26.jpg',
        'goushala-27.jpg',
        'goushala-28.jpg',
        'goushala-29.jpg',
        'goushala-30.jpg',
    ];

    /** Idempotent: registers each photo in the gallery once. */
    public function up(): void
    {
        $sort = (int) DB::table('gallery_items')->max('sort_order');

        foreach (self::PHOTOS as $file) {
            $path = 'assets/gallery/'.$file;

            if (DB::table('gallery_items')->where('file_path', $path)->exists()) {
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
        }
    }

    public function down(): void
    {
        $paths = array_map(fn ($file) => 'assets/gallery/'.$file, self::PHOTOS);

        DB::table('gallery_items')->whereIn('file_path', $paths)->delete();
    }
};
