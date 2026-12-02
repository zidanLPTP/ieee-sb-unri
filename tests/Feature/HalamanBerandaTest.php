<?php

namespace Tests\Feature;

use App\Models\Acara;
use App\Models\Berita;
use App\Models\Mitra;
use App\Models\PostinganInstagram;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanBerandaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_beranda_menampilkan_delapan_seksi_scrollspy_id_dan_en(): void
    {
        $responsId = $this->get('/id');
        $responsId->assertStatus(200);

        foreach (['hero', 'tentang', 'visi-misi', 'departemen', 'mitra', 'instagram', 'berita', 'acara'] as $idSeksi) {
            $responsId->assertSee("data-scrollspy-id=\"{$idSeksi}\"", false);
        }

        $responsEn = $this->get('/en');
        $responsEn->assertStatus(200);
        $responsEn->assertSee('Membership & Internal Relations');
    }

    public function test_beranda_hanya_menampilkan_berita_acara_terbit_serta_mitra_ig_aktif(): void
    {
        Berita::create([
            'slug' => 'berita-draf-rahasia',
            'judul_id' => 'Berita Draf Tidak Boleh Tampil',
            'judul_en' => 'Draft News Hidden',
            'penulis' => 'Admin',
            'status' => 'draf',
        ]);

        Acara::create([
            'slug' => 'acara-draf-rahasia',
            'judul_id' => 'Acara Draf Tersembunyi',
            'judul_en' => 'Hidden Draft Event',
            'kategori' => 'Workshop',
            'waktu_mulai' => now()->addDays(3),
            'tipe_lokasi' => 'offline',
            'status' => 'draf',
        ]);

        Mitra::create([
            'nama' => 'Mitra Nonaktif Rahasia',
            'urutan' => 99,
            'is_aktif' => false,
        ]);

        PostinganInstagram::create([
            'tautan_post' => 'https://www.instagram.com/ieee.sb.unri',
            'caption_id' => 'Caption IG Nonaktif Rahasia',
            'tanggal_posting' => now()->toDateString(),
            'urutan' => 99,
            'is_aktif' => false,
        ]);

        Berita::create([
            'slug' => 'berita-terbit-beranda-uji',
            'judul_id' => 'Berita Terbit Beranda Uji',
            'judul_en' => 'Published Home Test News',
            'penulis' => 'Media Team',
            'diterbitkan_pada' => now(),
            'status' => 'terbit',
        ]);

        Acara::create([
            'slug' => 'acara-terbit-beranda-uji',
            'judul_id' => 'Acara Terbit Beranda Uji',
            'judul_en' => 'Published Home Test Event',
            'kategori' => 'Workshop',
            'waktu_mulai' => now()->addDays(2),
            'tipe_lokasi' => 'offline',
            'status' => 'terbit',
        ]);

        $respons = $this->get('/id');
        $respons->assertStatus(200);

        $respons->assertSee('Berita Terbit Beranda Uji');
        $respons->assertSee('Acara Terbit Beranda Uji');
        $respons->assertSee('PT Pertamina Hulu Rokan (PHR)');
        $respons->assertSee('PT Riau Andalan Pulp & Paper (RAPP)');
        $respons->assertSee('Rohde & Schwarz');
        $respons->assertSee('data-kalender-acara', false);

        $respons->assertDontSee('Berita Draf Tidak Boleh Tampil');
        $respons->assertDontSee('Acara Draf Tersembunyi');
        $respons->assertDontSee('Mitra Nonaktif Rahasia');
        $respons->assertDontSee('Caption IG Nonaktif Rahasia');
    }
}
