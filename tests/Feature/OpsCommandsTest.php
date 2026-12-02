<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OpsCommandsTest extends TestCase
{
    use RefreshDatabase;

    public function test_expire_pending_only_fails_old_unpaid_gateway_checkouts(): void
    {
        $base = ['donor_name' => 'A', 'donor_email' => 'a@example.test', 'donor_phone' => '1', 'amount' => 100];
        $old = Donation::create($base + ['gateway' => 'razorpay', 'payment_status' => 'pending']);
        $old->forceFill(['created_at' => now()->subDays(2)])->save();
        $fresh = Donation::create($base + ['gateway' => 'razorpay', 'payment_status' => 'pending']);
        $manual = Donation::create($base + ['gateway' => 'manual', 'payment_status' => 'pending']);
        $manual->forceFill(['created_at' => now()->subDays(5)])->save();

        $this->artisan('payments:expire-pending')->assertSuccessful();

        $this->assertSame('failed', $old->fresh()->payment_status);
        $this->assertSame('pending', $fresh->fresh()->payment_status);
        $this->assertSame('pending', $manual->fresh()->payment_status);
    }

    public function test_preflight_flags_default_admin_passwords(): void
    {
        User::create(['name' => 'x', 'email' => 'x@example.test', 'password' => Hash::make('Anandas@2025'), 'role' => 'admin']);

        $this->artisan('app:preflight')->assertFailed();
    }

    public function test_preflight_passes_on_a_clean_install(): void
    {
        $this->artisan('app:preflight')->assertSuccessful();
    }

    public function test_backup_command_creates_a_zip(): void
    {
        $this->artisan('backup:run', ['--keep' => 1])->assertSuccessful();

        $zips = glob(storage_path('backups/backup-*.zip'));
        $this->assertNotEmpty($zips);
        array_map('unlink', $zips);
    }

    public function test_webhook_payment_failed_never_downgrades_a_paid_donation(): void
    {
        config(['services.razorpay.webhook_secret' => 'whsec']);
        $base = ['donor_name' => 'A', 'donor_email' => 'a@example.test', 'donor_phone' => '1', 'amount' => 100, 'gateway' => 'razorpay'];
        $paid = Donation::create($base + ['payment_status' => 'paid', 'gateway_order_id' => 'o_paid']);
        $pending = Donation::create($base + ['payment_status' => 'pending', 'gateway_order_id' => 'o_pend']);

        foreach (['o_paid', 'o_pend'] as $order) {
            $body = json_encode(['event' => 'payment.failed', 'payload' => ['payment' => ['entity' => ['id' => 'p', 'order_id' => $order]]]]);
            $sig = hash_hmac('sha256', $body, 'whsec');
            $this->call('POST', '/razorpay/webhook', [], [], [], ['HTTP_X-Razorpay-Signature' => $sig, 'CONTENT_TYPE' => 'application/json'], $body)->assertOk();
        }

        $this->assertSame('paid', $paid->fresh()->payment_status);
        $this->assertSame('failed', $pending->fresh()->payment_status);
    }
}
