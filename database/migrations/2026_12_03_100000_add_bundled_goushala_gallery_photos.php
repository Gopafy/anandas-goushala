<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Photos shipped inside the repository (public/assets/gallery) so every deployment has them. */
    private const PHOTOS = [
        'goushala-01.jpg',
        'goushala-02.jpg',
        'goushala-03.jpg',
        'goushala-04.jpg',
        'goushala-05.jpg',
        'goushala-06.jpg',
        'goushala-07.jpg',
        'goushala-08.jpg',
        'goushala-09.jpg',
        'goushala-10.jpg',
        'goushala-11.jpg',
        'goushala-12.jpg',
        'goushala-13.jpg',
        'goushala-14.jpg',
        'goushala-15.jpg',
        'goushala-16.jpg',
        'goushala-17.jpg',
        'goushala-18.jpg',
        'goushala-19.jpg',
        'goushala-20.jpg',
        'goushala-21.jpg',
        'goushala-22.jpg',
        'goushala-23.jpg',
    ];

    /** Idempotent: adds each bundled photo to the gallery once. */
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
        DB::table('gallery_items')->where('file_path', 'like', 'assets/gallery/goushala-%')->delete();
    }
};
