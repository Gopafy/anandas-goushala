<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /** Stock photos with a visible shutterstock watermark that were used as placeholders. */
    private const STOCK_FILES = [
        'gallery/images/mLzwJMJTHgNIKMpPkjpvnDGEUCtu7gODAmkUWqrY.webp',
        'gallery/images/zSiY2lPgilO6cm23DbEaVUNqZRAImsjWhPN9UMUS.webp',
    ];

    /** The demo YouTube embeds all pointed at the same unrelated music video. */
    private const DEMO_YOUTUBE_ID = 'dQw4w9WgXcQ';

    /**
     * Permanently remove the placeholder gallery media (idempotent): rows,
     * including soft-deleted ones, and the stock image files.
     */
    public function up(): void
    {
        DB::table('gallery_items')
            ->where('youtube_id', self::DEMO_YOUTUBE_ID)
            ->orWhereIn('file_path', self::STOCK_FILES)
            ->delete();

        Storage::disk('public')->delete(self::STOCK_FILES);
    }

    public function down(): void
    {
        // Deleted content is intentionally not restorable.
    }
};
