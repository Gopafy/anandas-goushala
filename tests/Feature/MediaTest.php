<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_uploads_are_served_publicly_without_storage_link(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('gallery/images/a.jpg', 'x');

        $this->get('/storage/gallery/images/a.jpg')->assertOk();
        $this->get('/storage/gallery/images/missing.jpg')->assertNotFound();
    }

    public function test_private_proofs_are_never_served_publicly(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('screenshots/donations/p.png', 'x');

        $this->get('/storage/screenshots/donations/p.png')->assertNotFound();
    }

    public function test_legacy_uploads_in_storage_app_public_are_still_served(): void
    {
        Storage::fake('public');
        $dir = storage_path('app/public/articles');
        @mkdir($dir, 0777, true);
        $file = $dir.'/legacy-test.jpg';
        file_put_contents($file, 'x');

        try {
            $this->get('/storage/articles/legacy-test.jpg')->assertOk();
        } finally {
            @unlink($file);
        }
    }
}
