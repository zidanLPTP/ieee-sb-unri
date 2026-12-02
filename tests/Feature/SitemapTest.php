<?php

namespace Tests\Feature;

use App\Models\Acara;
use App\Models\Berita;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        Cache::forget('sitemap.xml');
    }

    public function test_sitemap_mengembalikan_xml_valid_dan_hanya_memuat_rute_publik_terbit(): void
    {
        Acara::create([
            'slug' => 'seminar-terbit-2026',
            'judul_id' => 'Seminar Terbit',
            'judul_en' => 'Published Seminar',
            'kategori' => 'Seminar',
            'waktu_mulai' => now()->addDays(7),
            'tipe_lokasi' => 'offline',
            'lokasi_detail' => 'Auditorium FT',
            'deskripsi_id' => 'Konten',
            'deskripsi_en' => 'Content',
            'status' => 'terbit',
        ]);

        Acara::create([
            'slug' => 'seminar-draf-rahasia',
            'judul_id' => 'Seminar Draf',
            'judul_en' => 'Draft Seminar',
            'kategori' => 'Seminar',
            'waktu_mulai' => now()->addDays(14),
            'tipe_lokasi' => 'offline',
            'lokasi_detail' => 'Auditorium FT',
            'deskripsi_id' => 'Konten',
            'deskripsi_en' => 'Content',
            'status' => 'draf',
        ]);

        Berita::create([
            'slug' => 'berita-terbit-2026',
            'judul_id' => 'Berita Terbit',
            'judul_en' => 'Published News',
            'ringkasan_id' => 'Ringkasan',
            'ringkasan_en' => 'Summary',
            'isi_id' => 'Konten',
            'isi_en' => 'Content',
            'penulis' => 'Tim Redaksi',
            'status' => 'terbit',
            'diterbitkan_pada' => now(),
        ]);

        Berita::create([
            'slug' => 'berita-draf-internal',
            'judul_id' => 'Berita Draf',
            'judul_en' => 'Draft News',
            'ringkasan_id' => 'Ringkasan',
            'ringkasan_en' => 'Summary',
            'isi_id' => 'Konten',
            'isi_en' => 'Content',
            'penulis' => 'Tim Redaksi',
            'status' => 'draf',
        ]);

        $respons = $this->get('/sitemap.xml');
        $respons->assertOk();
        $this->assertStringContainsString('xml', (string) $respons->headers->get('Content-Type'));

        $isi = $respons->getContent();
        $xml = simplexml_load_string((string) $isi);
        $this->assertNotFalse($xml);

        $this->assertStringContainsString('/id</loc>', (string) $isi);
        $this->assertStringContainsString('/en</loc>', (string) $isi);
        $this->assertStringContainsString('/id/acara/seminar-terbit-2026', (string) $isi);
        $this->assertStringContainsString('/en/events/seminar-terbit-2026', (string) $isi);
        $this->assertStringContainsString('/id/berita/berita-terbit-2026', (string) $isi);
        $this->assertStringContainsString('/en/news/berita-terbit-2026', (string) $isi);

        $this->assertStringNotContainsString('seminar-draf-rahasia', (string) $isi);
        $this->assertStringNotContainsString('berita-draf-internal', (string) $isi);
        $this->assertStringNotContainsString('/admin', (string) $isi);
    }
}
