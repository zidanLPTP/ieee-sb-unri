<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Menyuntikkan header keamanan HTTP standar OWASP pada seluruh respons,
 * serta melarang caching browser/proxy pada rute Admin Panel.
 */
class HeaderKeamananHttp
{
    public function handle(Request $request, Closure $next): Response
    {
        $respons = $next($request);

        $respons->headers->set('X-Content-Type-Options', 'nosniff');
        $respons->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $respons->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $respons->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if ($request->is('admin', 'admin/*')) {
            $respons->headers->set('Cache-Control', 'no-store, private, must-revalidate');
        }

        return $respons;
    }
}
