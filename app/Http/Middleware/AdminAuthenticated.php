<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $sessionUser = session('admin_user');

        if (!session('admin_logged_in') || empty($sessionUser['id'])) {
            return $this->deny($request, 'Please login to access the admin panel.');
        }

        // Re-check against the database every request so deleted or demoted
        // admins lose access immediately instead of at session expiry.
        $user = User::find($sessionUser['id']);
        if (!$user) {
            return $this->deny($request, 'Your account is no longer active.');
        }

        session(['admin_user' => $user->only('id', 'name', 'email', 'role')]);

        return $next($request);
    }

    private function deny(Request $request, string $message): Response
    {
        $request->session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login')->with('error', $message);
    }
}
