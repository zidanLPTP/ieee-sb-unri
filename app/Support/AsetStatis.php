<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Sumber tunggal daftar aset statis website (logo, ikon, favicon, hero, sekretariat, ilustrasi departemen)
 * agar tampilan dan perintah artisan ieeesb:cek-aset selalu sinkron.
 */
class AsetStatis
{
    private const EKSTENSI_FLEKSIBEL = ['svg', 'webp', 'png', 'jpg', 'jpeg', 'ico'];

    /**
     * @return array<string, array{nama: string, path: string, format: string, dimensi: string}>
     */
    public static function daftar(): array
    {
        return [
            'logo_gelap' => [
                'nama' => 'Logo IEEE SB UNRI (Gelap)',
                'path' => 'images/merek/logo-ieeesb-gelap.svg',
                'format' => 'SVG / PNG',
                'dimensi' => 'Tinggi ~48px',
            ],
            'logo_terang' => [
                'nama' => 'Logo IEEE SB UNRI (Terang)',
                'path' => 'images/merek/logo-ieeesb-terang.svg',
                'format' => 'SVG / PNG',
                'dimensi' => 'Tinggi ~48px',
            ],
            'logo_ieee_indonesia' => [
                'nama' => 'Logo IEEE Indonesia Section',
                'path' => 'images/merek/logo-ieee-indonesia.svg',
                'format' => 'SVG / PNG',
                'dimensi' => 'Proporsional',
            ],
            'logo_unri' => [
                'nama' => 'Logo Universitas Riau',
                'path' => 'images/merek/logo-unri.png',
                'format' => 'PNG / SVG',
                'dimensi' => '1:1 (512x512px)',
            ],
            'logo_ieee' => [
                'nama' => 'Logo IEEE',
                'path' => 'images/merek/ieee-logo.png',
                'format' => 'PNG / SVG',
                'dimensi' => 'Proporsional',
            ],
            'favicon_svg' => [
                'nama' => 'Favicon SVG Utama',
                'path' => 'favicon.svg',
                'format' => 'SVG',
                'dimensi' => 'Vektor 1:1',
            ],
            'favicon_ico' => [
                'nama' => 'Favicon Cadangan ICO',
                'path' => 'favicon.ico',
                'format' => 'ICO / PNG',
                'dimensi' => '1:1 (48x48px)',
            ],
            'og_cover' => [
                'nama' => 'OpenGraph Cover',
                'path' => 'images/merek/og-cover.webp',
                'format' => 'WebP / JPG',
                'dimensi' => '16:9 (1200x630px)',
            ],
            'hero_utama' => [
                'nama' => 'Foto Hero Beranda',
                'path' => 'images/beranda/hero-utama.webp',
                'format' => 'WebP',
                'dimensi' => '4:3 (1600x1200px)',
            ],
            'sekretariat' => [
                'nama' => 'Foto Sekretariat FT UNRI',
                'path' => 'images/beranda/sekretariat.webp',
                'format' => 'WebP',
                'dimensi' => '3:4 (900x1200px)',
            ],
            'dept_membership' => [
                'nama' => 'Ilustrasi Dept: Membership & Internal Relations',
                'path' => 'images/departemen/membership-internal-relations.svg',
                'format' => 'SVG',
                'dimensi' => 'Vektor 4:3',
            ],
            'dept_pr' => [
                'nama' => 'Ilustrasi Dept: Public Relations & Partnership',
                'path' => 'images/departemen/public-relations-partnership.svg',
                'format' => 'SVG',
                'dimensi' => 'Vektor 4:3',
            ],
            'dept_secretariat' => [
                'nama' => 'Ilustrasi Dept: Secretariat',
                'path' => 'images/departemen/secretariat.svg',
                'format' => 'SVG',
                'dimensi' => 'Vektor 4:3',
            ],
            'dept_media' => [
                'nama' => 'Ilustrasi Dept: Information & Creative Media',
                'path' => 'images/departemen/information-creative-media.svg',
                'format' => 'SVG',
                'dimensi' => 'Vektor 4:3',
            ],
            'dept_business' => [
                'nama' => 'Ilustrasi Dept: Business Affairs',
                'path' => 'images/departemen/business-affairs.svg',
                'format' => 'SVG',
                'dimensi' => 'Vektor 4:3',
            ],
            'dept_education' => [
                'nama' => 'Ilustrasi Dept: Education',
                'path' => 'images/departemen/education.svg',
                'format' => 'SVG',
                'dimensi' => 'Vektor 4:3',
            ],
        ];
    }

    /**
     * Mencari path relatif di bawah `public/` untuk key aset statis,
     * mendukung pencocokan ekstensi alternatif pada basename yang sama.
     */
    public static function cariPath(string $kunci): ?string
    {
        $daftar = self::daftar();
        if (! isset($daftar[$kunci])) {
            return null;
        }

        $pathUtama = ltrim($daftar[$kunci]['path'], '/');
        if (is_file(public_path($pathUtama))) {
            return $pathUtama;
        }

        $info = pathinfo($pathUtama);
        $dir = ($info['dirname'] ?? '.') === '.' ? '' : $info['dirname'].'/';
        $namaDasar = $info['filename'] ?? '';

        if ($namaDasar === '') {
            return null;
        }

        foreach (self::EKSTENSI_FLEKSIBEL as $ekstensi) {
            $kandidat = $dir.$namaDasar.'.'.$ekstensi;
            if (is_file(public_path($kandidat))) {
                return $kandidat;
            }
        }

        return null;
    }

    public static function url(string $kunci): ?string
    {
        $path = self::cariPath($kunci);

        return $path !== null ? asset($path) : null;
    }

    /**
     * @return array<int, array{nama: string, lokasi: string, format: string, dimensi: string, tersedia: bool}>
     */
    public static function laporanStatus(): array
    {
        $hasil = [];

        foreach (self::daftar() as $kunci => $meta) {
            $pathAktif = self::cariPath($kunci);
            $lokasi = $pathAktif !== null ? 'public/'.$pathAktif : 'public/'.ltrim($meta['path'], '/');

            $hasil[] = [
                'nama' => $meta['nama'],
                'lokasi' => Str::start($lokasi, ''),
                'format' => $meta['format'],
                'dimensi' => $meta['dimensi'],
                'tersedia' => $pathAktif !== null,
            ];
        }

        return $hasil;
    }
}
