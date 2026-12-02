<?php

namespace App\Services;

use App\Http\Middleware\CacheHalamanPublik;

/**
 * Layanan terpusat untuk membersihkan file-based cache halaman publik
 * setiap kali admin melakukan mutasi data atau menekan tombol Segarkan Cache.
 */
class LayananCachePublik
{
    public function bersihkan(): void
    {
        CacheHalamanPublik::bersihkanSemua();
    }
}
