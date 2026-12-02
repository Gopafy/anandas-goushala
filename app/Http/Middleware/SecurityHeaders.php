<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(self "https://checkout.razorpay.com")');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');

        // Vite dev server (public/hot) needs looser rules; never ship that to production.
        if (! is_file(public_path('hot'))) {
            $response->headers->set('Content-Security-Policy', $this->csp());
        }

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // Admin pages and sensitive flows must never be cached by browsers/proxies.
        if ($request->is('admin*')) {
            $response->headers->set('Cache-Control', 'no-store, private');
        }

        return $response;
    }

    private function csp(): string
    {
        // Alpine.js (standard build) evaluates expressions, hence 'unsafe-eval';
        // inline scripts are used by several Blade views.
        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://checkout.razorpay.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net",
            "font-src 'self' data: https://fonts.gstatic.com",
            "img-src 'self' data: blob: https:",
            "media-src 'self' blob:",
            'frame-src https://www.youtube.com https://www.youtube-nocookie.com https://api.razorpay.com https://checkout.razorpay.com',
            "connect-src 'self' https://api.razorpay.com https://lumberjack.razorpay.com https://cdn.jsdelivr.net",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self' https://api.razorpay.com",
            "frame-ancestors 'self'",
        ]);
    }
}
