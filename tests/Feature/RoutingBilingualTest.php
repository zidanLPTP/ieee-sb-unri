<?php

namespace Tests\Feature;

use Tests\TestCase;

class RoutingBilingualTest extends TestCase
{
    public function test_halaman_akar_mengarahkan_ke_beranda_bahasa_indonesia(): void
    {
        $respons = $this->get('/');

        $respons->assertStatus(302);
        $respons->assertRedirect('/id');
    }

    public function test_rute_beranda_id_mengatur_locale_indonesia(): void
    {
        $respons = $this->get('/id');

        $respons->assertStatus(200);
        $this->assertSame('id', app()->getLocale());
    }

    public function test_rute_beranda_en_mengatur_locale_inggris(): void
    {
        $respons = $this->get('/en');

        $respons->assertStatus(200);
        $this->assertSame('en', app()->getLocale());
    }

    public function test_peralihan_rute_halaman_publik_id_dan_en_aktif(): void
    {
        $this->get('/id/tentang')->assertStatus(200);
        $this->assertSame('id', app()->getLocale());

        $this->get('/en/about')->assertStatus(200);
        $this->assertSame('en', app()->getLocale());

        $this->get('/id/acara')->assertStatus(200);
        $this->get('/en/events')->assertStatus(200);
        $this->get('/id/berita')->assertStatus(200);
        $this->get('/en/news')->assertStatus(200);
        $this->get('/id/galeri')->assertStatus(200);
        $this->get('/en/gallery')->assertStatus(200);
        $this->get('/id/pendaftaran')->assertStatus(200);
        $this->get('/en/registration')->assertStatus(200);
    }
}
