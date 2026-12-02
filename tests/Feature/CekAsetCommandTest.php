<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CekAsetCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_perintah_cek_aset_menampilkan_daftar_aset_statis_dan_dinamis(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->artisan('ieeesb:cek-aset')
            ->expectsOutputToContain('Aset Statis Merek & Ikon')
            ->expectsOutputToContain('Aset Dinamis Database')
            ->expectsOutputToContain('public/images/merek/logo-ieeesb-gelap.svg')
            ->expectsOutputToContain('public/favicon.svg')
            ->expectsOutputToContain('/admin/kepengurusan')
            ->assertExitCode(0);
    }
}
