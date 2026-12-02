<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanDepartemenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_detail_departemen_menampilkan_kepala_dan_anggota_serta_peta_bahasa(): void
    {
        $responsId = $this->get('/id/departemen/education');
        $responsId->assertStatus(200);
        $responsId->assertSee('Pendidikan & Pengembangan Teknis');
        $responsId->assertSee('[Placeholder] Kepala Education');
        $responsId->assertSee('[Placeholder] Anggota Education 01');
        $responsId->assertSee('[Placeholder] Anggota Education 02');
        $responsId->assertSee(route('en.departemen.detail', ['kode' => 'education']), false);

        $responsEn = $this->get('/en/departments/education');
        $responsEn->assertStatus(200);
        $responsEn->assertSee('Education');
        $responsEn->assertSee(route('id.departemen.detail', ['kode' => 'education']), false);
    }

    public function test_kode_departemen_tidak_ditemukan_mengembalikan_404(): void
    {
        $this->get('/id/departemen/departemen-tidak-ada')->assertStatus(404);
        $this->get('/en/departments/unknown-department')->assertStatus(404);
    }
}
