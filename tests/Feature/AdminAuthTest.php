<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_akses_admin_tanpa_login_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/admin')->assertRedirect('/admin/masuk');
        $this->get('/admin/acara')->assertRedirect('/admin/masuk');
        $this->post('/admin/cache/segarkan')->assertRedirect('/admin/masuk');
    }

    public function test_login_valid_dan_logout_berhasil(): void
    {
        $this->get('/admin/masuk')->assertStatus(200);

        $respons = $this->post('/admin/masuk', [
            'email' => '4dm1nIEEE@ieeesb.unri.ac.id',
            'password' => 'Password-Nya-Apa',
        ]);

        $respons->assertRedirect('/admin');
        $this->assertAuthenticatedAs(Pengguna::where('email', '4dm1nIEEE@ieeesb.unri.ac.id')->first());

        $this->get('/admin')->assertStatus(200);

        $logout = $this->post('/admin/keluar');
        $logout->assertRedirect('/admin/masuk');
        $this->assertGuest();
    }

    public function test_login_gagal_berulang_terkena_rate_limit(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/masuk', [
                'email' => '4dm1nIEEE@ieeesb.unri.ac.id',
                'password' => 'salah-terus',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/admin/masuk', [
            'email' => '4dm1nIEEE@ieeesb.unri.ac.id',
            'password' => 'salah-terus',
        ])->assertStatus(429);
    }
}
