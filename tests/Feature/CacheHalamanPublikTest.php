<?php

namespace Tests\Feature;

use App\Http\Middleware\CacheHalamanPublik;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CacheHalamanPublikTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
        config(['cache.publik_aktif' => true]);
        CacheHalamanPublik::bersihkanSemua();
    }

    protected function tearDown(): void
    {
        CacheHalamanPublik::bersihkanSemua();
        config(['cache.publik_aktif' => false]);

        parent::tearDown();
    }

    public function test_cache_halaman_publik_memisahkan_locale_dan_query_string(): void
    {
        $this->get('/id')->assertHeader('X-Public-Cache', 'MISS');
        $this->get('/id')->assertHeader('X-Public-Cache', 'HIT');

        // Locale berbeda tidak boleh memakai cache /id
        $this->get('/en')->assertHeader('X-Public-Cache', 'MISS');
        $this->get('/en')->assertHeader('X-Public-Cache', 'HIT');

        // Query string ?periode= berbeda harus memiliki kunci cache terpisah
        $this->get('/id/tentang')->assertHeader('X-Public-Cache', 'MISS');
        $this->get('/id/tentang?periode=2025-2026')->assertHeader('X-Public-Cache', 'MISS');
        $this->get('/id/tentang?periode=2025-2026')->assertHeader('X-Public-Cache', 'HIT');

        CacheHalamanPublik::bersihkanSemua();
        $this->get('/id')->assertHeader('X-Public-Cache', 'MISS');
    }
}
