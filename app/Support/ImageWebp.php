<?php

namespace App\Support;

use RuntimeException;

/**
 * Re-encodes a photo as compressed WebP (EXIF-rotated, metadata stripped,
 * longest side limited) so gallery images stay small and fast.
 */
class ImageWebp
{
    public const FULL_MAX = 1920;

    public const FULL_QUALITY = 78;

    public const THUMB_MAX = 720;

    public const THUMB_QUALITY = 70;

    /** @return string WebP bytes */
    public static function encode(string $path, int $maxSide = self::FULL_MAX, int $quality = self::FULL_QUALITY): string
    {
        // Full-size camera photos decode to hundreds of MB of pixels.
        @ini_set('memory_limit', '1536M');

        if (! function_exists('imagewebp')) {
            throw new RuntimeException('PHP GD with WebP support is required.');
        }

        $info = @getimagesize($path);
        $src = match ($info[2] ?? null) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            IMAGETYPE_GIF => @imagecreatefromgif($path),
            default => false,
        };

        if (! $src) {
            throw new RuntimeException('Unsupported or unreadable image.');
        }

        if (($info[2] ?? null) === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $orientation = @exif_read_data($path)['Orientation'] ?? 1;
            $src = match ($orientation) {
                3 => imagerotate($src, 180, 0),
                6 => imagerotate($src, -90, 0),
                8 => imagerotate($src, 90, 0),
                default => $src,
            };
        }

        [$w, $h] = [imagesx($src), imagesy($src)];
        $scale = min(1, $maxSide / max($w, $h));
        $dst = imagecreatetruecolor((int) round($w * $scale), (int) round($h * $scale));
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, imagesx($dst), imagesy($dst), $w, $h);

        ob_start();
        imagewebp($dst, null, $quality);
        $bytes = ob_get_clean();
        imagedestroy($src);
        imagedestroy($dst);

        if (! $bytes) {
            throw new RuntimeException('WebP encoding failed.');
        }

        return $bytes;
    }

    /** @return string small WebP for grids and carousels */
    public static function thumbnail(string $path): string
    {
        return self::encode($path, self::THUMB_MAX, self::THUMB_QUALITY);
    }
}
