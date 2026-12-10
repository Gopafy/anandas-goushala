<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** First and last number of the new photos shipped as WebP in public/assets/gallery. */
    private const FIRST_NEW = 31;

    private const LAST_NEW = 69;

    /**
     * 1) Point the bundled photos at their compressed WebP versions (.jpg -> .webp).
     * 2) Register the newly added photos. Idempotent: safe to run more than once.
     */
    public function up(): void
    {
        DB::table('gallery_items')
            ->where('file_path', 'like', 'assets/gallery/goushala-%')
            ->where(function ($q) {
                $q->where('file_path', 'like', '%.jpg')->orWhere('file_path', 'like', '%.jpeg')->orWhere('file_path', 'like', '%.png');
            })
            ->orderBy('id')
            ->each(function ($row) {
                DB::table('gallery_items')->where('id', $row->id)->update([
                    'file_path' => preg_replace('/\.(jpe?g|png)$/i', '.webp', $row->file_path),
                ]);
            });

        $sort = (int) DB::table('gallery_items')->max('sort_order');

        foreach (range(self::FIRST_NEW, self::LAST_NEW) as $n) {
            $path = sprintf('assets/gallery/goushala-%02d.webp', $n);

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
        // Content change; the original JPEG files are not kept, so this is not reversible.
    }
};
