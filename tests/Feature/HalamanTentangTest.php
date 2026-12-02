<?php

namespace Tests\Feature;

use App\Models\Pengurus;
use App\Models\PeriodeKepengurusan;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanTentangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_tentang_menampilkan_visi_misi_pilar_dan_hierarki_empat_tingkat_periode_aktif(): void
    {
        $respons = $this->get('/id/tentang');
        $respons->assertStatus(200);

        $respons->assertSee('Memperkuat IEEE SB UNRI sebagai organisasi yang profesional');
        $respons->assertSee('2026/2027');
        $respons->assertSee('2025/2026');
        $respons->assertSee('Assoc. Prof. Dr. Yusnita Rahayu, S.T., M.Eng., SMIEEE');
        $respons->assertSee('Ika Mayla Sari, S.T., M.T, MIEEE');
        $respons->assertSee('Rangga Byian Tri Putra');
        $respons->assertSee('Hasby Fakhrezi Kamal');
        $respons->assertSee('Sofa Dwi Putra');
        $respons->assertSee('Muhammad Erwa Sandyka');
        $respons->assertSee('Jessyca Hayfa');

        $responsEn = $this->get('/en/about');
        $responsEn->assertStatus(200);
        $responsEn->assertSee('To strengthen IEEE SB UNRI as a professional, inclusive, and impactful organization.');
    }

    public function test_perpindahan_periode_arsip_dan_fallback_parameter_tidak_valid(): void
    {
        $periodeBerikutnya = PeriodeKepengurusan::where('nama_periode', '2026/2027')->firstOrFail();

        Pengurus::create([
            'periode_id' => $periodeBerikutnya->id,
            'nama' => 'Dr. Next Counselor',
            'jabatan' => 'counselor_1',
            'label_jabatan_id' => 'Branch Counselor I',
            'label_jabatan_en' => 'Branch Counselor I',
            'urutan' => 1,
        ]);

        $responsBerikutnya = $this->get('/id/tentang?periode=2026-2027');
        $responsBerikutnya->assertStatus(200);
        $responsBerikutnya->assertSee('Dr. Next Counselor');
        $responsBerikutnya->assertDontSee('Rangga Byian Tri Putra');

        // Parameter tidak valid harus aman dan fallback ke periode aktif 2025/2026
        $responsInvalid = $this->get('/id/tentang?periode=tidak-valid-999');
        $responsInvalid->assertStatus(200);
        $responsInvalid->assertSee('Rangga Byian Tri Putra');
    }
}
