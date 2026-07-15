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
        $response->headers->set('Permissions-Policy', 'camera=(self), geolocation=(self), microphone=()');
        $response->headers->set('Content-Security-Policy', implode(' ', [
            "default-src 'self';",
            "base-uri 'self';",
            "frame-ancestors 'self';",
            "object-src 'none';",
            "img-src 'self' data: blob: https:;",
            "font-src 'self' data: https:;",
            "style-src 'self' 'unsafe-inline' https:;",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https:;",
            "connect-src 'self' https:;",
            "frame-src 'self' https://www.openstreetmap.org;",
        ]));

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
