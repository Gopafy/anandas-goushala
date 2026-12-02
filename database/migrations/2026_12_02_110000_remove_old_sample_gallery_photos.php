<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /** Old sample photos (two calves, white bull, calf being fed) removed at the owner's request. */
    private const FILES = [
        'gallery/images/8zNi81oEocQLXiY2bWOYasxOUIDlzA6lF50eEEpx.jpg',
        'gallery/images/Q78YycYOAAMs4eSjGE1x885YghmlOXpcFlyt7s7M.jpg',
        'gallery/images/YY8RtNMZxUqzzgN6r3FgrKxBq9aVkDASO1AeVSqt.png',
    ];

    /** Idempotent: deletes the gallery rows (including soft-deleted) and the files. */
    public function up(): void
    {
        DB::table('gallery_items')->whereIn('file_path', self::FILES)->delete();

        Storage::disk('public')->delete(self::FILES);
    }

    public function down(): void
    {
        // Deleted content is intentionally not restorable.
    }
};
