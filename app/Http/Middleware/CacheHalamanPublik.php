<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Kerangka middleware file-based response cache untuk halaman publik.
 * Melindungi batas 8 Entry Processes pada shared hosting cPanel.
 */
class CacheHalamanPublik
{
    private const DAFTAR_KUNCI_CACHE = 'ieee_sb_unri_kunci_cache_publik';

    public function handle(Request $request, Closure $next): Response
    {
        $cacheAktif = config('cache.publik_aktif', ! app()->environment('local', 'testing'));

        if (! $request->isMethod('GET') || ! $cacheAktif) {
            return $next($request);
        }

        $query = $request->query();
        ksort($query);
        $queryString = http_build_query($query);
        $kunci = 'halaman_publik:'.sha1(app()->getLocale().'|'.$request->path().'|'.$queryString);
        $store = Cache::store('file');

        if ($store->has($kunci)) {
            /** @var array{content: string, status: int, content_type: string} $tersimpan */
            $tersimpan = $store->get($kunci);

            return response($tersimpan['content'], $tersimpan['status'])
                ->header('Content-Type', $tersimpan['content_type'])
                ->header('X-Public-Cache', 'HIT');
        }

        $respons = $next($request);

        if ($respons->getStatusCode() === 200 && ! $respons->headers->has('Set-Cookie')) {
            $store->put($kunci, [
                'content' => (string) $respons->getContent(),
                'status' => $respons->getStatusCode(),
                'content_type' => (string) $respons->headers->get('Content-Type', 'text/html; charset=UTF-8'),
            ], now()->addMinutes(30));

            $daftarKunci = $store->get(self::DAFTAR_KUNCI_CACHE, []);
            $daftarKunci[$kunci] = true;
            $store->put(self::DAFTAR_KUNCI_CACHE, $daftarKunci, now()->addDay());
        }

        return $respons->header('X-Public-Cache', 'MISS');
    }

    public static function bersihkanSemua(): void
    {
        $store = Cache::store('file');
        $daftarKunci = $store->get(self::DAFTAR_KUNCI_CACHE, []);

        foreach (array_keys($daftarKunci) as $kunci) {
            $store->forget($kunci);
        }

        $store->forget(self::DAFTAR_KUNCI_CACHE);
    }
}
