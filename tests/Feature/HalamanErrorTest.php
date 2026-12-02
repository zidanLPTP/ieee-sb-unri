<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanErrorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_404_kustom_tampil_untuk_rute_tidak_ditemukan(): void
    {
        $respons = $this->get('/id/halaman-tidak-ada-xyz');

        $respons->assertStatus(404);
        $respons->assertSee('404');
        $respons->assertSee('IEEE SB UNRI');
        $respons->assertSee('Halaman Tidak Ditemukan');
    }
}
