<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Photo shipped in the repository (public/assets/gallery) so every deployment shows it. */
    private const FILE = 'goushala-24.jpg';

    /** Idempotent: registers the photo in the gallery once. */
    public function up(): void
    {
        $path = 'assets/gallery/'.self::FILE;

        if (DB::table('gallery_items')->where('file_path', $path)->exists()) {
            return;
        }

        DB::table('gallery_items')->insert([
            'title' => null,
            'type' => 'image',
            'file_path' => $path,
            'album' => 'Goushala',
            'is_visible' => true,
            'sort_order' => (int) DB::table('gallery_items')->max('sort_order') + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('gallery_items')->where('file_path', 'assets/gallery/'.self::FILE)->delete();
    }
};
