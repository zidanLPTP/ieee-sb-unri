<?php

namespace Tests\Feature;

use App\Models\Acara;
use App\Models\Berita;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoutingBilingualTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_akar_mengarahkan_ke_beranda_bahasa_indonesia(): void
    {
        $respons = $this->get('/');

        $respons->assertStatus(302);
        $respons->assertRedirect('/id');
    }

    public function test_rute_beranda_id_dan_en_merender_komponen_layout_editorial(): void
    {
        $responsId = $this->get('/id');
        $responsId->assertStatus(200);
        $this->assertSame('id', app()->getLocale());
        $responsId->assertSee('data-scrollspy-nav', false);
        $responsId->assertSee('data-lang-switch="en"', false);
        $responsId->assertSee('Sinergi Kolaborasi untuk Teknologi Berkelanjutan');

        $responsEn = $this->get('/en');
        $responsEn->assertStatus(200);
        $this->assertSame('en', app()->getLocale());
        $responsEn->assertSee('Synergy Collaboration for Sustainable Technology');
    }

    public function test_seluruh_rute_publik_id_dan_en_merender_tanpa_error(): void
    {
        Acara::create([
            'slug' => 'ieee-tech-talk-embedded-systems-iot-smart-campus',
            'judul_id' => 'IEEE Tech Talk: Embedded Systems & IoT untuk Smart Campus',
            'judul_en' => 'IEEE Tech Talk: Embedded Systems & IoT for Smart Campus',
            'kategori' => 'Workshop',
            'waktu_mulai' => now()->addDays(5),
            'tipe_lokasi' => 'offline',
            'status' => 'terbit',
        ]);

        Berita::create([
            'slug' => 'pelantikan-pengurus-ieee-sb-unri-periode-2026-2027',
            'judul_id' => 'Pelantikan Pengurus IEEE SB UNRI Periode 2026/2027',
            'judul_en' => '2026/2027 IEEE SB UNRI Board Inauguration',
            'penulis' => 'Tim Redaksi',
            'diterbitkan_pada' => now()->subDays(1),
            'status' => 'terbit',
        ]);

        $daftarUrl = [
            '/id/tentang',
            '/en/about',
            '/id/acara',
            '/en/events',
            '/id/acara/ieee-tech-talk-embedded-systems-iot-smart-campus',
            '/en/events/ieee-tech-talk-embedded-systems-iot-smart-campus',
            '/id/berita',
            '/en/news',
            '/id/berita/pelantikan-pengurus-ieee-sb-unri-periode-2026-2027',
            '/en/news/pelantikan-pengurus-ieee-sb-unri-periode-2026-2027',
            '/id/galeri',
            '/en/gallery',
            '/id/pendaftaran',
            '/en/registration',
        ];

        foreach ($daftarUrl as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_pengalih_bahasa_memetakan_rute_aktif_ke_padanan_bahasa_lain(): void
    {
        $this->get('/id/tentang')->assertSee(route('en.tentang'), false);
        $this->get('/en/about')->assertSee(route('id.tentang'), false);
        $this->get('/id/acara')->assertSee(route('en.acara.indeks'), false);
        $slugBerita = 'pelantikan-pengurus-ieee-sb-unri-periode-2026-2027';
        Berita::create([
            'slug' => $slugBerita,
            'judul_id' => 'Pelantikan Pengurus IEEE SB UNRI Periode 2026/2027',
            'judul_en' => '2026/2027 IEEE SB UNRI Board Inauguration',
            'penulis' => 'Tim Redaksi',
            'diterbitkan_pada' => now()->subDays(1),
            'status' => 'terbit',
        ]);
        $this->get("/id/berita/{$slugBerita}")->assertSee(route('en.berita.detail', ['slug' => $slugBerita]), false);
    }
}
