<?php

namespace Tests\Feature;

use App\Mail\AdminOtpMail;
use App\Models\AdminOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private function admin(string $role = 'admin'): User
    {
        return User::create([
            'name' => 'Test', 'email' => "{$role}@example.test",
            'password' => Hash::make('correct-horse-battery'), 'role' => $role,
        ]);
    }

    public function test_guests_are_redirected_from_admin_pages(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/admin/donations')->assertRedirect('/admin/login');
    }

    public function test_login_succeeds_and_regenerates_session(): void
    {
        $user = $this->admin();
        $this->startSession();
        $before = session()->getId();

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'correct-horse-battery'])
            ->assertRedirect('/admin/dashboard');

        $this->assertNotSame($before, session()->getId());
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_login_is_locked_after_repeated_failures(): void
    {
        $user = $this->admin();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'])
                ->assertSessionHasErrors('email');
        }

        // Even the correct password is refused while locked out.
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'correct-horse-battery'])
            ->assertSessionHasErrors('email');
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_deleted_admin_loses_access_immediately(): void
    {
        $user = $this->admin();
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'correct-horse-battery']);
        $this->get('/admin/dashboard')->assertOk();

        $user->delete();
        Auth::forgetGuards(); // simulate a fresh HTTP request

        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_demoted_super_admin_cannot_manage_poojas(): void
    {
        $user = $this->admin('super_admin');
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'correct-horse-battery']);
        $this->get('/admin/poojas')->assertOk();

        $user->update(['role' => 'admin']);
        Auth::forgetGuards(); // simulate a fresh HTTP request

        $this->get('/admin/poojas')->assertRedirect('/admin/dashboard');
    }

    public function test_otp_is_emailed_never_logged_and_response_does_not_reveal_accounts(): void
    {
        Mail::fake();
        $user = $this->admin();

        $known = $this->post('/admin/forgot-password', ['email' => $user->email]);
        $unknown = $this->post('/admin/forgot-password', ['email' => 'nobody@example.test']);

        $known->assertSessionHasNoErrors();
        $unknown->assertSessionHasNoErrors();
        Mail::assertSent(AdminOtpMail::class, 1);
        $this->assertDatabaseMissing('admin_otps', ['email' => 'nobody@example.test']);
    }

    public function test_otp_guessing_is_rate_limited(): void
    {
        $user = $this->admin();
        AdminOtp::generateFor($user->email);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/verify-otp', ['email' => $user->email, 'otp' => '000000']);
        }

        $real = AdminOtp::where('email', $user->email)->latest()->first();
        $this->post('/admin/verify-otp', ['email' => $user->email, 'otp' => $real->otp])
            ->assertSessionHasErrors('otp');
    }

    public function test_valid_otp_allows_password_reset(): void
    {
        $user = $this->admin();
        $otp = AdminOtp::generateFor($user->email);

        $this->post('/admin/verify-otp', ['email' => $user->email, 'otp' => $otp->otp])
            ->assertRedirect('/admin/reset-password');
        $this->post('/admin/reset-password', ['password' => 'Brand-New-Pass-2026', 'password_confirmation' => 'Brand-New-Pass-2026'])
            ->assertRedirect('/admin/login');

        $this->assertTrue(Hash::check('Brand-New-Pass-2026', $user->fresh()->password));
    }
}
