<?php

namespace Tests\Feature;

use App\Models\Berita;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanBeritaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_daftar_berita_hanya_menampilkan_status_terbit_dan_mendukung_paginasi(): void
    {
        Berita::create([
            'slug' => 'berita-draf-rahasia',
            'judul_id' => 'Berita Draf Tidak Tampil',
            'penulis' => 'Admin',
            'status' => 'draf',
        ]);

        Berita::create([
            'slug' => 'pelantikan-pengurus-ieee-sb-unri-periode-2026-2027',
            'judul_id' => 'Pelantikan Pengurus IEEE SB UNRI Periode 2026/2027',
            'judul_en' => '2026/2027 IEEE SB UNRI Board Inauguration',
            'ringkasan_id' => 'Ringkasan pelantikan.',
            'isi_id' => 'Isi pelantikan.',
            'penulis' => 'Tim Redaksi',
            'diterbitkan_pada' => now()->subDays(1),
            'status' => 'terbit',
        ]);

        for ($i = 1; $i <= 8; $i++) {
            Berita::create([
                'slug' => "berita-tambahan-{$i}",
                'judul_id' => "Berita Tambahan {$i}",
                'ringkasan_id' => "Ringkasan {$i}",
                'isi_id' => "Isi artikel {$i}",
                'penulis' => 'Tim Redaksi',
                'diterbitkan_pada' => now()->subDays(20 + $i),
                'status' => 'terbit',
            ]);
        }

        $respons = $this->get('/id/berita');
        $respons->assertStatus(200);
        $respons->assertSee('Pelantikan Pengurus IEEE SB UNRI Periode 2026/2027');
        $respons->assertDontSee('Berita Draf Tidak Tampil');

        $responsHal2 = $this->get('/id/berita?page=2');
        $responsHal2->assertStatus(200);
    }

    public function test_detail_berita_mengembalikan_404_untuk_draf_dan_memetakan_rute_bahasa(): void
    {
        Berita::create([
            'slug' => 'berita-draf-404',
            'judul_id' => 'Berita Draf Rahasia',
            'penulis' => 'Admin',
            'status' => 'draf',
        ]);

        $this->get('/id/berita/berita-draf-404')->assertStatus(404);
        $this->get('/id/berita/tidak-ada')->assertStatus(404);

        $slugTerbit = 'pelantikan-pengurus-ieee-sb-unri-periode-2026-2027';
        Berita::create([
            'slug' => $slugTerbit,
            'judul_id' => 'Pelantikan Pengurus IEEE SB UNRI Periode 2026/2027',
            'judul_en' => '2026/2027 IEEE SB UNRI Board Inauguration',
            'ringkasan_id' => 'Ringkasan pelantikan.',
            'isi_id' => 'Isi pelantikan.',
            'penulis' => 'Tim Redaksi',
            'diterbitkan_pada' => now()->subDays(1),
            'status' => 'terbit',
        ]);

        $respons = $this->get("/id/berita/{$slugTerbit}");
        $respons->assertStatus(200);
        $respons->assertSee('Pelantikan Pengurus IEEE SB UNRI Periode 2026/2027');
        $respons->assertSee(route('en.berita.detail', ['slug' => $slugTerbit]), false);
    }
}
