<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // ─── Login ────────────────────────────────────────────────────────────────

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
        }

        session(['admin_logged_in' => true, 'admin_user' => $user->only('id', 'name', 'email', 'role')]);

        return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    // ─── Forgot Password / OTP ────────────────────────────────────────────────

    public function showForgotPassword()
    {
        return view('admin.auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $otp = AdminOtp::generateFor($request->email);

        // TODO: Send OTP email
        // Mail::to($request->email)->send(new OtpMail($otp->otp));

        // For development — log OTP
        logger("OTP for {$request->email}: {$otp->otp}");

        return redirect()->route('admin.verify-otp', ['email' => $request->email])
                         ->with('info', 'OTP sent to your email. Check logs in development.');
    }

    public function showVerifyOtp(Request $request)
    {
        return view('admin.auth.verify-otp', ['email' => $request->query('email')]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ]);

        $record = AdminOtp::where('email', $request->email)
                          ->where('otp', $request->otp)
                          ->where('is_used', false)
                          ->where('expires_at', '>', now())
                          ->latest()
                          ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        $record->update(['is_used' => true]);
        session(['otp_verified_email' => $request->email]);

        return redirect()->route('admin.reset-password');
    }

    public function showResetPassword()
    {
        if (!session('otp_verified_email')) {
            return redirect()->route('admin.forgot-password');
        }
        return view('admin.auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        $email = session('otp_verified_email');
        if (!$email) {
            return redirect()->route('admin.forgot-password');
        }

        User::where('email', $email)->update([
            'password' => Hash::make($request->password),
        ]);

        session()->forget('otp_verified_email');
        return redirect()->route('admin.login')->with('success', 'Password reset successfully. Please login.');
    }
}
