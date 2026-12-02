<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Must run after AdminAuthenticated (it refreshes the role from the database).
 */
class SuperAdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = session('admin_user');

        if (!session('admin_logged_in') || empty($user)) {
            return redirect()->route('admin.login')->with('error', 'Please login to access the admin panel.');
        }

        if (($user['role'] ?? 'admin') !== 'super_admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Unauthorized! Only Super Admin can manage Poojas.');
        }

        return $next($request);
    }
}
