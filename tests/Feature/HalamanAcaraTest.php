<?php

namespace Tests\Feature;

use App\Models\Acara;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanAcaraTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_daftar_acara_menampilkan_acara_terbit_dan_filter_kategori(): void
    {
        Acara::create([
            'slug' => 'acara-draf-tersembunyi',
            'judul_id' => 'Acara Draf Tidak Tampil',
            'kategori' => 'Workshop',
            'waktu_mulai' => now()->addDays(2),
            'tipe_lokasi' => 'offline',
            'status' => 'draf',
        ]);

        Acara::create([
            'slug' => 'ieee-tech-talk-embedded-systems-iot-smart-campus',
            'judul_id' => 'IEEE Tech Talk: Embedded Systems & IoT untuk Smart Campus',
            'judul_en' => 'IEEE Tech Talk: Embedded Systems & IoT for Smart Campus',
            'kategori' => 'Workshop',
            'waktu_mulai' => now()->addDays(5),
            'tipe_lokasi' => 'offline',
            'status' => 'terbit',
        ]);

        Acara::create([
            'slug' => 'acara-arsip-lampau',
            'judul_id' => 'Acara Arsip Tahun Lalu',
            'kategori' => 'Seminar',
            'waktu_mulai' => now()->subDays(20),
            'tipe_lokasi' => 'offline',
            'status' => 'terbit',
        ]);

        $respons = $this->get('/id/acara');
        $respons->assertStatus(200);
        $respons->assertSee('IEEE Tech Talk: Embedded Systems');
        $respons->assertSee('Acara Arsip Tahun Lalu');
        $respons->assertDontSee('Acara Draf Tidak Tampil');

        $responsFilter = $this->get('/id/acara?kategori=Workshop');
        $responsFilter->assertStatus(200);
        $responsFilter->assertSee('IEEE Tech Talk: Embedded Systems');
        $responsFilter->assertDontSee('Acara Arsip Tahun Lalu');

        // Parameter tidak valid tidak boleh memicu error
        $this->get('/id/acara?kategori=<script>alert(1)</script>')->assertStatus(200);
    }

    public function test_detail_acara_mengembalikan_404_untuk_draf_dan_memetakan_rute_bahasa(): void
    {
        Acara::create([
            'slug' => 'acara-draf-404',
            'judul_id' => 'Acara Draf Rahasia',
            'kategori' => 'Workshop',
            'waktu_mulai' => now()->addDays(2),
            'tipe_lokasi' => 'offline',
            'status' => 'draf',
        ]);

        $this->get('/id/acara/acara-draf-404')->assertStatus(404);
        $this->get('/id/acara/tidak-ditemukan-sama-sekali')->assertStatus(404);

        $slugTerbit = 'ieee-tech-talk-embedded-systems-iot-smart-campus';
        Acara::create([
            'slug' => $slugTerbit,
            'judul_id' => 'IEEE Tech Talk: Embedded Systems & IoT untuk Smart Campus',
            'judul_en' => 'IEEE Tech Talk: Embedded Systems & IoT for Smart Campus',
            'kategori' => 'Workshop',
            'waktu_mulai' => now()->addDays(5),
            'tipe_lokasi' => 'offline',
            'status' => 'terbit',
        ]);

        $respons = $this->get("/id/acara/{$slugTerbit}");
        $respons->assertStatus(200);
        $respons->assertSee('IEEE Tech Talk: Embedded Systems');
        $respons->assertSee(route('en.acara.detail', ['slug' => $slugTerbit]), false);
    }
}
