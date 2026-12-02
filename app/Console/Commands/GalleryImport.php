<?php

namespace App\Console\Commands;

use App\Models\GalleryItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryImport extends Command
{
    protected $signature = 'gallery:import
        {dir : Folder containing the photos (jpg, jpeg, png, webp)}
        {--album= : Album name to file the photos under}
        {--title= : Title for every photo (default: none, album is shown instead)}
        {--max=1920 : Longest side in pixels after resizing}
        {--dry-run : Show what would be imported}';

    protected $description = 'Resize photos for the web and add them to the public gallery';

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

            $bytes = $this->resize($file, $max);
            if ($bytes === null) {
                $this->warn('  skipped (unreadable image)');

                continue;
            }

            $path = 'gallery/images/'.Str::random(40).'.jpg';
            Storage::disk('public')->put($path, $bytes);

            GalleryItem::create([
                'title' => $this->option('title') ?: null,
                'type' => 'image',
                'file_path' => $path,
                'album' => $this->option('album') ?: null,
                'is_visible' => true,
                'sort_order' => ++$sort,
            ]);
            $done++;
        }

        $this->info($this->option('dry-run') ? "{$files->count()} photo(s) would be imported." : "{$done} photo(s) added to the gallery.");

        return self::SUCCESS;
    }

    /** Returns web-sized JPEG bytes (EXIF-rotated, metadata stripped), or null. */
    private function resize(string $file, int $max): ?string
    {
        $info = @getimagesize($file);
        if (! $info) {
            return null;
        }

        $src = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($file),
            IMAGETYPE_PNG => @imagecreatefrompng($file),
            IMAGETYPE_WEBP => @imagecreatefromwebp($file),
            default => false,
        };
        if (! $src) {
            return null;
        }

        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = @exif_read_data($file)['Orientation'] ?? 1;
            $src = match ($orientation) {
                3 => imagerotate($src, 180, 0),
                6 => imagerotate($src, -90, 0),
                8 => imagerotate($src, 90, 0),
                default => $src,
            };
        }

        [$w, $h] = [imagesx($src), imagesy($src)];
        $scale = min(1, $max / max($w, $h));
        $dst = imagecreatetruecolor((int) round($w * $scale), (int) round($h * $scale));
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, imagesx($dst), imagesy($dst), $w, $h);

        ob_start();
        imagejpeg($dst, null, 82);
        $bytes = ob_get_clean();
        imagedestroy($src);
        imagedestroy($dst);

        return $bytes ?: null;
    }
}
