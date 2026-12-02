<?php

namespace Tests\Feature;

use App\Support\AsetStatis;
use Tests\TestCase;

class AsetStatisTest extends TestCase
{
    public function test_mengembalikan_url_valid_untuk_aset_yang_ada_di_public_images(): void
    {
        $this->assertNotNull(AsetStatis::url('logo_gelap'));
        $this->assertStringContainsString('/images/merek/logo-ieeesb-gelap.svg', (string) AsetStatis::url('logo_gelap'));
        $this->assertNotNull(AsetStatis::url('logo_ieee_indonesia'));
        $this->assertNotNull(AsetStatis::url('logo_unri'));
        $this->assertNotNull(AsetStatis::url('logo_ieee'));
        $this->assertNotNull(AsetStatis::url('og_cover'));
        $this->assertNotNull(AsetStatis::url('sekretariat'));
        $this->assertNotNull(AsetStatis::url('hero_utama'));
    }

    public function test_mengembalikan_null_untuk_aset_yang_belum_ada(): void
    {
        $this->assertNull(AsetStatis::url('logo_terang'));
        $this->assertNull(AsetStatis::url('kunci_tidak_terdaftar'));
    }

    public function test_laporan_status_mencakup_seluruh_kunci_terdaftar(): void
    {
        $laporan = collect(AsetStatis::laporanStatus())->keyBy('nama');

        $this->assertNotEmpty($laporan);
        $this->assertTrue($laporan->has('Logo IEEE SB UNRI (Gelap)'));
        $this->assertTrue($laporan->get('Logo IEEE SB UNRI (Gelap)')['tersedia']);
        $this->assertTrue($laporan->has('Foto Hero Beranda'));
        $this->assertTrue($laporan->get('Foto Hero Beranda')['tersedia']);
        $this->assertTrue($laporan->has('Logo IEEE SB UNRI (Terang)'));
        $this->assertFalse($laporan->get('Logo IEEE SB UNRI (Terang)')['tersedia']);
    }
}
