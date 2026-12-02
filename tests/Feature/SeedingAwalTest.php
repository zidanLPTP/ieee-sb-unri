<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeedingAwalTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_awal_mengisi_seluruh_tabel_inti_sesuai_data_md(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('pengguna', 1);
        $this->assertDatabaseCount('periode_kepengurusan', 2);
        $this->assertDatabaseHas('periode_kepengurusan', [
            'nama_periode' => '2026/2027',
            'is_aktif' => true,
        ]);
        $this->assertDatabaseHas('periode_kepengurusan', [
            'nama_periode' => '2025/2026',
            'is_aktif' => false,
        ]);

        $this->assertDatabaseCount('departemen', 6);
        $this->assertDatabaseCount('relasi_periode_departemen', 6);

        // Periode aktif 2026/2027: 2 Counselor + 1 Director + 3 Vice Director + 6 Kepala Departemen + 3 Anggota contoh = 15 pengurus
        $this->assertDatabaseCount('pengurus', 15);
        $this->assertDatabaseCount('acara', 4);
        $this->assertDatabaseCount('berita', 3);
        $this->assertDatabaseCount('galeri', 6);
        $this->assertDatabaseCount('mitra', 3);
        $this->assertDatabaseCount('postingan_instagram', 4);
    }
}
