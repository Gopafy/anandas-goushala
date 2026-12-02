<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DonationFlowTest extends TestCase
{
    use RefreshDatabase;

    private function login(): void
    {
        $u = User::create(['name' => 'A', 'email' => 'a@example.test', 'password' => Hash::make('secret-pass-123'), 'role' => 'admin']);
        $this->post('/admin/login', ['email' => $u->email, 'password' => 'secret-pass-123']);
    }

    private function donation(array $over = []): Donation
    {
        return Donation::create(array_merge([
            'donor_name' => 'Ravi', 'donor_email' => 'ravi@example.test', 'donor_phone' => '9999999999',
            'amount' => 500, 'gateway' => 'razorpay', 'payment_status' => 'paid', 'approval_status' => 'pending',
            'donor_visibility' => 'public', 'is_anonymous' => false,
        ], $over));
    }

    public function test_manual_donation_stores_proof_on_private_disk_and_shows_in_admin(): void
    {
        config(['services.payment_flow' => 'manual']);
        Storage::fake('local');
        Storage::fake('public');

        $this->post('/donate', ['name' => 'Sita', 'email' => 's@example.test', 'phone' => '9876543210', 'amount' => 1000, 'pan' => 'abcde1234f'])
            ->assertOk();
        $this->post('/donate/manual-submit', ['payment_screenshot' => UploadedFile::fake()->image('p.png')])
            ->assertRedirect('/donate/success');

        $d = Donation::firstOrFail();
        Storage::disk('local')->assertExists($d->payment_screenshot);
        Storage::disk('public')->assertMissing($d->payment_screenshot);
        $this->assertSame('ABCDE1234F', $d->donor_pan);
        $this->assertSame('anonymous', $d->donor_visibility);

        $this->login();
        $this->get('/admin/donations')->assertOk()->assertSee('Sita');
        $this->get("/admin/donations/{$d->id}/screenshot")->assertOk();
    }

    public function test_screenshot_requires_admin(): void
    {
        $d = $this->donation(['payment_screenshot' => 'screenshots/donations/x.png']);
        $this->get("/admin/donations/{$d->id}/screenshot")->assertRedirect('/admin/login');
    }

    public function test_amount_limits_are_enforced(): void
    {
        $base = ['name' => 'X', 'email' => 'x@example.test', 'phone' => '1'];
        $this->post('/donate', $base + ['amount' => 50])->assertSessionHasErrors('amount');
        $this->post('/donate', $base + ['amount' => 999999999])->assertSessionHasErrors('amount');
    }

    public function test_approval_issues_unique_sequential_private_receipts(): void
    {
        Mail::fake();
        Storage::fake('local');
        $this->login();

        $a = $this->donation();
        $b = $this->donation(['donor_email' => 'b@example.test']);

        $this->post("/admin/donations/{$a->id}/approve")->assertSessionHas('success');
        $this->post("/admin/donations/{$b->id}/approve")->assertSessionHas('success');
        // Approving twice must not issue a second number.
        $this->post("/admin/donations/{$a->id}/approve");

        $year = now()->format('Y');
        $this->assertSame("AG-{$year}-00001", $a->fresh()->receipt_number);
        $this->assertSame("AG-{$year}-00002", $b->fresh()->receipt_number);
        Storage::disk('local')->assertExists($a->fresh()->receipt_path);
    }

    public function test_approved_donation_cannot_be_rejected(): void
    {
        Mail::fake();
        Storage::fake('local');
        $this->login();
        $d = $this->donation();
        $this->post("/admin/donations/{$d->id}/approve");

        $this->post("/admin/donations/{$d->id}/reject", ['reason' => 'x'])->assertSessionHas('error');
        $this->assertSame('approved', $d->fresh()->approval_status);
    }

    public function test_unpaid_gateway_donation_cannot_be_approved(): void
    {
        $this->login();
        $d = $this->donation(['payment_status' => 'pending']);
        $this->post("/admin/donations/{$d->id}/approve")->assertSessionHas('error');
        $this->assertSame('pending', $d->fresh()->approval_status);
    }

    public function test_home_page_hides_anonymous_and_unpaid_donors(): void
    {
        $this->donation(['donor_name' => 'PublicPerson']);
        $this->donation(['donor_name' => 'SecretPerson', 'donor_visibility' => 'anonymous', 'is_anonymous' => true]);
        $this->donation(['donor_name' => 'UnpaidPerson', 'payment_status' => 'pending']);

        $this->get('/')->assertOk()->assertSee('PublicPerson')->assertDontSee('SecretPerson')->assertDontSee('UnpaidPerson');
    }

    public function test_webhook_requires_valid_signature_and_is_idempotent(): void
    {
        config(['services.razorpay.webhook_secret' => 'whsec']);
        $d = $this->donation(['payment_status' => 'pending', 'gateway_order_id' => 'order_1']);
        $body = json_encode(['event' => 'payment.captured', 'payload' => ['payment' => ['entity' => ['id' => 'pay_1', 'order_id' => 'order_1']]]]);

        $this->call('POST', '/razorpay/webhook', [], [], [], ['HTTP_X-Razorpay-Signature' => 'bad', 'CONTENT_TYPE' => 'application/json'], $body)->assertStatus(400);
        $this->assertSame('pending', $d->fresh()->payment_status);

        $sig = hash_hmac('sha256', $body, 'whsec');
        for ($i = 0; $i < 2; $i++) {
            $this->call('POST', '/razorpay/webhook', [], [], [], ['HTTP_X-Razorpay-Signature' => $sig, 'CONTENT_TYPE' => 'application/json'], $body)->assertOk();
        }
        $this->assertSame('paid', $d->fresh()->payment_status);
        $this->assertSame('pay_1', $d->fresh()->gateway_payment_id);
    }

    public function test_callback_with_bad_signature_does_not_mark_paid(): void
    {
        config(['services.razorpay.key_id' => 'k', 'services.razorpay.key_secret' => 's']);
        $d = $this->donation(['payment_status' => 'pending', 'gateway_order_id' => 'order_2']);

        $this->post('/donate/callback', ['razorpay_order_id' => 'order_2', 'razorpay_payment_id' => 'pay_2', 'razorpay_signature' => 'forged'])
            ->assertRedirect('/donate/failed');
        $this->assertSame('pending', $d->fresh()->payment_status);
    }
}
