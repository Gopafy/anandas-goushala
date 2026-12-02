<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login')->with('error', 'Please login to access the admin panel.');
        }

        if (Auth::user()->role !== 'super_admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Unauthorized! Only Super Admin can manage Poojas.');
        }

        return $next($request);
    }
}
