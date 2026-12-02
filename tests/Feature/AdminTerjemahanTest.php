<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminTerjemahanTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->admin = Pengguna::where('email', '4dm1nIEEE@ieeesb.unri.ac.id')->firstOrFail();
    }

    public function test_endpoint_terjemahan_menggunakan_layanan_gratis_jika_api_key_kosong(): void
    {
        config(['services.gemini.api_key' => '']);

        Http::fake([
            'translate.googleapis.com/*' => Http::response([
                [
                    ['IoT Workshop', 'Lokakarya IoT', null, null, 1],
                ],
            ], 200),
        ]);

        $this->actingAs($this->admin)
            ->postJson('/admin/api/terjemahkan', [
                'arah' => 'id_ke_en',
                'fields' => ['judul' => 'Lokakarya IoT'],
            ])
            ->assertStatus(200)
            ->assertJson([
                'hasil' => [
                    'judul' => 'IoT Workshop',
                ],
            ]);
    }

    public function test_endpoint_terjemahan_fallback_ke_mymemory_dan_mengembalikan_422_jika_semua_gagal(): void
    {
        config(['services.gemini.api_key' => '']);

        Http::fake([
            'translate.googleapis.com/*' => Http::response([], 503),
            'api.mymemory.translated.net/*' => Http::response([], 503),
        ]);

        $this->actingAs($this->admin)
            ->postJson('/admin/api/terjemahkan', [
                'arah' => 'id_ke_en',
                'fields' => ['judul' => 'Lokakarya IoT'],
            ])
            ->assertStatus(422)
            ->assertJsonStructure(['pesan']);
    }

    public function test_endpoint_terjemahan_berhasil_memanggil_gemini_api(): void
    {
        config([
            'services.gemini.api_key' => 'kunci-uji-rahasia',
            'services.gemini.model' => 'gemini-2.5-flash',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode(['judul' => 'IoT Workshop for Student Branch']),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $this->actingAs($this->admin)
            ->postJson('/admin/api/terjemahkan', [
                'arah' => 'id_ke_en',
                'fields' => ['judul' => 'Lokakarya IoT untuk Student Branch'],
            ])
            ->assertStatus(200)
            ->assertJson([
                'hasil' => [
                    'judul' => 'IoT Workshop for Student Branch',
                ],
            ]);
    }
}
