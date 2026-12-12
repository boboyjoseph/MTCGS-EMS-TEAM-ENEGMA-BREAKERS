<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicy
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $connectSource = "connect-src 'self'";
        if ($request->is('admin/devices/create')) {
            $connectSource .= ' http://127.0.0.1:18942';
        }
        $geolocationPolicy = $request->is('admin/devices/create')
            ? 'camera=(), microphone=(), geolocation=(self)'
            : 'camera=(), microphone=(), geolocation=()';

        $response->headers->set('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'none'",
            "form-action 'self'",
            "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net",
            "style-src 'self' 'unsafe-inline'",
            "font-src 'self' data:",
            "img-src 'self' data: blob: https:",
            $connectSource,
            "frame-src 'none'",
            "upgrade-insecure-requests",
        ]));

        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Permissions-Policy', $geolocationPolicy);

        return $response;
    }
}