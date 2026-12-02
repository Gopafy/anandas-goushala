<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminOtpMail;
use App\Models\AdminOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // ─── Login ────────────────────────────────────────────────────────────────

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $key = 'admin-login:'.Str::lower($request->email).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $wait = RateLimiter::availableIn($key);

            return back()->withErrors(['email' => "Too many attempts. Try again in {$wait} seconds."])->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            RateLimiter::hit($key, 300);

            return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        Auth::login($user);

        return redirect()->route('admin.dashboard')->with('success', 'Welcome back, '.$user->name.'!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    // ─── Forgot Password / OTP ────────────────────────────────────────────────

    public function showForgotPassword()
    {
        return view('admin.auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Same response whether or not the account exists (no user enumeration).
        if (User::where('email', $request->email)->exists()) {
            $otp = AdminOtp::generateFor($request->email);
            try {
                Mail::to($request->email)->send(new AdminOtpMail($otp->otp));
            } catch (\Throwable $e) {
                Log::error('Admin OTP email failed: '.$e->getMessage());
            }
        }

        return redirect()->route('admin.verify-otp', ['email' => $request->email])
            ->with('info', 'If that account exists, a code has been emailed to it.');
    }

    public function showVerifyOtp(Request $request)
    {
        return view('admin.auth.verify-otp', ['email' => $request->query('email')]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $key = 'admin-otp:'.Str::lower($request->email).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['otp' => 'Too many attempts. Request a new code later.']);
        }

        $record = AdminOtp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $record) {
            RateLimiter::hit($key, 600);

            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $record->update(['is_used' => true]);
        session(['otp_verified_email' => $request->email]);

        return redirect()->route('admin.reset-password');
    }

    public function showResetPassword()
    {
        if (! session('otp_verified_email')) {
            return redirect()->route('admin.forgot-password');
        }

        return view('admin.auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'confirmed', Password::min(12)->letters()->mixedCase()->numbers()],
        ]);

        $email = session('otp_verified_email');
        if (! $email) {
            return redirect()->route('admin.forgot-password');
        }

        User::where('email', $email)->update([
            'password' => Hash::make($request->password),
        ]);

        // Password changed: drop every other active session for this account.
        if (config('session.driver') === 'database') {
            DB::table('sessions')->where('user_id', optional(User::where('email', $email)->first())->id)->delete();
        }

        session()->forget('otp_verified_email');

        return redirect()->route('admin.login')->with('success', 'Password reset successfully. Please login.');
    }
}
