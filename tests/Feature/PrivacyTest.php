<?php

namespace Tests\Feature;

use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrivacyTest extends TestCase
{
    use RefreshDatabase;

    private function make(array $over = []): Donation
    {
        return Donation::create(array_merge([
            'donor_name' => 'A', 'donor_email' => 'a@example.test', 'donor_phone' => '1', 'amount' => 100,
            'donor_pan' => 'ABCDE1234F',
        ], $over));
    }

    public function test_pan_is_encrypted_at_rest_and_readable_through_the_model(): void
    {
        $d = $this->make();

        $raw = DB::table('donations')->where('id', $d->id)->value('donor_pan');
        $this->assertNotSame('ABCDE1234F', $raw);
        $this->assertSame('ABCDE1234F', $d->fresh()->donor_pan);
    }

    public function test_legacy_plaintext_pan_still_reads(): void
    {
        $d = $this->make(['donor_pan' => null]);
        DB::table('donations')->where('id', $d->id)->update(['donor_pan' => 'ZZZZZ9999Z']);

        $this->assertSame('ZZZZZ9999Z', $d->fresh()->donor_pan);
    }

    public function test_privatize_command_moves_proofs_off_the_public_disk(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        Storage::disk('public')->put('screenshots/donations/old.png', 'x');
        Storage::disk('public')->put('gallery/images/keep.jpg', 'y');

        $this->artisan('files:privatize')->assertSuccessful();

        Storage::disk('local')->assertExists('screenshots/donations/old.png');
        Storage::disk('public')->assertMissing('screenshots/donations/old.png');
        Storage::disk('public')->assertExists('gallery/images/keep.jpg');
    }
}
