<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mengatur locale aplikasi berdasarkan prefix bahasa pada URL (/id atau /en).
 */
class AturBahasa
{
    public function handle(Request $request, Closure $next, string $locale = 'id'): Response
    {
        $bahasa = in_array($locale, ['id', 'en'], true) ? $locale : 'id';

        app()->setLocale($bahasa);

        return $next($request);
    }
}
