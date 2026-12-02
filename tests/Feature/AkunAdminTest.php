<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AkunAdminTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->admin = Pengguna::where('email', '4dm1nIEEE@ieeesb.unri.ac.id')->firstOrFail();
    }

    public function test_tamu_tidak_dapat_mengakses_halaman_akun_admin(): void
    {
        $this->get('/admin/akun')->assertRedirect('/admin/masuk');
    }

    public function test_admin_dapat_membuka_halaman_pengaturan_akun(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/akun')
            ->assertOk()
            ->assertSee('Pengaturan Akun')
            ->assertSee($this->admin->email);
    }

    public function test_menolak_pembaruan_jika_password_saat_ini_salah(): void
    {
        $this->actingAs($this->admin)
            ->from('/admin/akun')
            ->put('/admin/akun', [
                'nama' => $this->admin->nama,
                'email' => 'baru@ieeesb.unri.ac.id',
                'password_saat_ini' => 'SalahBanget123',
            ])
            ->assertRedirect('/admin/akun')
            ->assertSessionHasErrors('password_saat_ini');
    }

    public function test_menolak_password_baru_lemah_kurang_dari_10_karakter(): void
    {
        $this->actingAs($this->admin)
            ->from('/admin/akun')
            ->put('/admin/akun', [
                'nama' => $this->admin->nama,
                'email' => $this->admin->email,
                'password_saat_ini' => 'Password-Nya-Apa',
                'password_baru' => 'Pendek12',
                'password_baru_confirmation' => 'Pendek12',
            ])
            ->assertRedirect('/admin/akun')
            ->assertSessionHasErrors('password_baru');
    }

    public function test_berhasil_mengubah_email_dan_password_lalu_login_ulang(): void
    {
        $this->actingAs($this->admin)
            ->put('/admin/akun', [
                'nama' => 'Admin Baru IEEE',
                'email' => 'admin.baru@ieeesb.unri.ac.id',
                'password_saat_ini' => 'Password-Nya-Apa',
                'password_baru' => 'SandiBaruIEEE2026',
                'password_baru_confirmation' => 'SandiBaruIEEE2026',
            ])
            ->assertRedirect('/admin/akun')
            ->assertSessionHas('sukses');

        $this->post('/admin/keluar')->assertRedirect('/admin/masuk');

        $this->post('/admin/masuk', [
            'email' => 'admin.baru@ieeesb.unri.ac.id',
            'password' => 'SandiBaruIEEE2026',
        ])->assertRedirect('/admin');
    }
}
