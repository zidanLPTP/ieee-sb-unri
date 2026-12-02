<?php

namespace Tests\Feature;

use App\Models\Galeri;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanGaleriTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_galeri_menampilkan_foto_dan_filter_album(): void
    {
        Galeri::create([
            'judul_id' => 'Pelantikan Pengurus 2026/2027',
            'judul_en' => '2026/2027 Board Inauguration',
            'nama_album' => 'organisasi',
            'tanggal_kegiatan' => now()->subDays(10)->toDateString(),
            'urutan' => 1,
        ]);

        Galeri::create([
            'judul_id' => 'Sesi Praktik Lokakarya IoT',
            'judul_en' => 'IoT Workshop Hands-on Session',
            'nama_album' => 'acara',
            'tanggal_kegiatan' => now()->subDays(7)->toDateString(),
            'urutan' => 2,
        ]);

        Galeri::create([
            'judul_id' => 'Momen Kebersamaan Tim Studio',
            'judul_en' => 'Studio Team Candid Moments',
            'nama_album' => 'momen-acak',
            'tanggal_kegiatan' => now()->subDays(2)->toDateString(),
            'urutan' => 3,
        ]);

        $respons = $this->get('/id/galeri');
        $respons->assertStatus(200);
        $respons->assertSee('Pelantikan Pengurus 2026/2027');
        $respons->assertSee('Sesi Praktik Lokakarya IoT');
        $respons->assertSee('Acara');
        $respons->assertSee('Momen Acak');
        $respons->assertSee('data-galeri-lightbox', false);
        $respons->assertSee('Panel Admin');

        $responsAlbum = $this->get('/id/galeri?album=organisasi');
        $responsAlbum->assertStatus(200);
        $responsAlbum->assertSee('Pelantikan Pengurus 2026/2027');
        $responsAlbum->assertDontSee('Sesi Praktik Lokakarya IoT');

        $responsEn = $this->get('/en/gallery');
        $responsEn->assertStatus(200);
        $responsEn->assertSee('Events');
        $responsEn->assertSee('Random Moments');
        $responsEn->assertSee('Admin Panel');
        $responsEn->assertDontSee('Panel Admin');
        $responsEn->assertDontSee('Momen Acak');
        $responsEn->assertDontSee('Kunjungan Industri');
    }
}
