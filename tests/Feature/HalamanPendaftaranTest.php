<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanPendaftaranTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_pendaftaran_id_dan_en_menampilkan_alur_faq_dan_cta_ieee_pusat(): void
    {
        $responsId = $this->get('/id/pendaftaran');
        $responsId->assertStatus(200);
        $responsId->assertSee('https://www.ieee.org/membership/join/index.html', false);
        $responsId->assertSee('data-scrollspy-nav', false);
        $responsId->assertSee('data-faq-accordion', false);

        $responsEn = $this->get('/en/registration');
        $responsEn->assertStatus(200);
        $responsEn->assertSee('https://www.ieee.org/membership/join/index.html', false);
        $responsEn->assertSee('Register on Official IEEE Portal');
    }
}
