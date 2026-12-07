<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

/**
 * Fallback for /storage/* URLs. When the web server finds the file in
 * public/storage it serves it directly and never reaches this code. If the
 * storage symlink/folder is missing or points elsewhere (common on shared
 * hosting), admin uploads are still served from the public disk so the public
 * site always shows what the admin uploaded.
 */
class MediaController extends Controller
{
    public function __invoke(string $path)
    {
        if (str_contains($path, '..') || str_contains($path, "\0")) {
            abort(404);
        }

        // Payment proofs are private even if they exist on the public disk (legacy uploads).
        if (str_starts_with($path, 'screenshots/') || str_starts_with($path, 'receipts/')) {
            abort(404);
        }

        $disk = Storage::disk('public');

        // Older uploads may still sit in storage/app/public (before the public
        // disk was pointed at public/storage), so look there as a fallback.
        if (! $disk->exists($path)) {
            $disk = Storage::build(['driver' => 'local', 'root' => storage_path('app/public')]);
        }

        abort_unless($disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
