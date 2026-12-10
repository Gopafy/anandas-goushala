<?php

namespace App\Console\Commands;

use App\Models\GalleryItem;
use App\Support\ImageWebp;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryImport extends Command
{
    protected $signature = 'gallery:import
        {dir : Folder containing the photos (jpg, jpeg, png, webp); they are stored as compressed WebP}
        {--album= : Album name to file the photos under}
        {--title= : Title for every photo (default: none, album is shown instead)}
        {--max=1920 : Longest side in pixels after resizing}
        {--dry-run : Show what would be imported}';

    protected $description = 'Convert photos to compressed WebP and add them to the public gallery';

    public function handle(): int
    {
        // Full-size camera photos decode to hundreds of MB of pixels.
        @ini_set('memory_limit', '1536M');

        $dir = rtrim((string) $this->argument('dir'), '/\\');
        if (! is_dir($dir)) {
            $this->error("Folder not found: {$dir}");

            return self::FAILURE;
        }

        $files = collect(glob($dir.'/*.{jpg,jpeg,JPG,JPEG,png,PNG,webp,WEBP}', GLOB_BRACE) ?: [])->sort()->values();
        if ($files->isEmpty()) {
            $this->warn('No images found.');

            return self::SUCCESS;
        }

        $max = max(400, (int) $this->option('max'));
        $sort = (int) GalleryItem::max('sort_order');
        $done = 0;

        foreach ($files as $file) {
            $this->line(basename($file));
            if ($this->option('dry-run')) {
                continue;
            }

            try {
                $full = ImageWebp::encode($file, $max);
                $thumb = ImageWebp::thumbnail($file);
            } catch (\Throwable) {
                $this->warn('  skipped (unreadable image)');

                continue;
            }

            $name = Str::random(40).'.webp';
            $path = 'gallery/images/'.$name;
            Storage::disk('public')->put($path, $full);
            Storage::disk('public')->put('gallery/thumbs/'.$name, $thumb);

            GalleryItem::create([
                'title' => $this->option('title') ?: null,
                'type' => 'image',
                'file_path' => $path,
                'thumbnail' => 'gallery/thumbs/'.$name,
                'album' => $this->option('album') ?: null,
                'is_visible' => true,
                'sort_order' => ++$sort,
            ]);
            $done++;
        }

        $this->info($this->option('dry-run') ? "{$files->count()} photo(s) would be imported." : "{$done} photo(s) added to the gallery.");

        return self::SUCCESS;
    }
}
