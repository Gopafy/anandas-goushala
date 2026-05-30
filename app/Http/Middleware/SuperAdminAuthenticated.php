<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('admin_logged_in') || !session('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Please login to access the admin panel.');
        }

        $user = session('admin_user');
        if (($user['role'] ?? 'admin') !== 'super_admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Unauthorized! Only Super Admin can manage Poojas.');
        }

        return $next($request);
    }
}
