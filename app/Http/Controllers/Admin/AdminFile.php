<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Storage;

/** Streams a stored payment proof to an authenticated admin. */
class AdminFile
{
    public static function stream(?string $path)
    {
        abort_if(!$path || str_contains($path, '..'), 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path, null, [
                    'X-Content-Type-Options' => 'nosniff',
                    'Cache-Control'          => 'private, no-store',
                ]);
            }
        }

        abort(404);
    }
}
