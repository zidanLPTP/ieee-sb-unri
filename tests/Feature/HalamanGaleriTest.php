<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanGaleriTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_galeri_menampilkan_foto_dan_filter_album(): void
    {
        $respons = $this->get('/id/galeri');
        $respons->assertStatus(200);
        $respons->assertSee('Pelantikan Pengurus 2026/2027');
        $respons->assertSee('Sesi Praktik Lokakarya IoT');
        $respons->assertSee('data-galeri-lightbox', false);

        $responsAlbum = $this->get('/id/galeri?album=Pelantikan');
        $responsAlbum->assertStatus(200);
        $responsAlbum->assertSee('Pelantikan Pengurus 2026/2027');
        $responsAlbum->assertDontSee('Sesi Praktik Lokakarya IoT');

        $this->get('/en/gallery')->assertStatus(200);
    }
}
