<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderKeamananTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_respons_publik_menyertakan_header_keamanan_http(): void
    {
        $respons = $this->get('/id');

        $respons->assertStatus(200);
        $respons->assertHeader('X-Content-Type-Options', 'nosniff');
        $respons->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $respons->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $respons->assertHeader('Permissions-Policy');
    }

    public function test_rute_admin_tidak_di_cache_dan_memiliki_header_no_store(): void
    {
        config(['cache.publik_aktif' => true]);

        $admin = Pengguna::where('email', '4dm1nIEEE@ieeesb.unri.ac.id')->firstOrFail();

        $respons = $this->actingAs($admin)->get('/admin');

        $respons->assertStatus(200);
        $respons->assertHeaderMissing('X-Public-Cache');
        $cacheControl = (string) $respons->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('private', $cacheControl);

        config(['cache.publik_aktif' => false]);
    }
}
