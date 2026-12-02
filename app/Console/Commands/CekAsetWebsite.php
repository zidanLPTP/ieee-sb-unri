<?php

namespace App\Console\Commands;

use App\Models\Acara;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Mitra;
use App\Models\Pengurus;
use App\Models\PostinganInstagram;
use Illuminate\Console\Command;

class CekAsetWebsite extends Command
{
    protected $signature = 'ieeesb:cek-aset';

    protected $description = 'Menampilkan checklist kelengkapan aset visual statis dan gambar database IEEE SB UNRI';

    public function handle(): int
    {
        $this->info('1. Aset Statis Merek & Ikon');

        $daftarStatis = [
            ['Logo IEEE SB UNRI (Gelap)', 'public/images/merek/logo-ieeesb-gelap.svg', 'SVG / PNG', 'Tinggi ~48px'],
            ['Logo IEEE Indonesia Section', 'public/images/merek/logo-ieee-indonesia.svg', 'SVG / PNG', 'Proporsional'],
            ['Logo Universitas Riau', 'public/images/merek/logo-unri.png', 'PNG / SVG', '1:1 (512x512px)'],
            ['Logo IEEE', 'public/images/merek/ieee-logo.jpg', 'JPG / PNG', 'Proporsional'],
            ['Favicon SVG Utama', 'public/favicon.svg', 'SVG', 'Vektor 1:1'],
            ['Favicon Cadangan ICO', 'public/favicon.ico', 'ICO / PNG', '1:1 (48x48px)'],
            ['OpenGraph Cover', 'public/images/merek/og-cover.webp', 'WebP / JPG', '16:9 (1200x630px)'],
            ['Foto Hero Beranda', 'public/images/beranda/hero-utama.webp', 'WebP', '4:3 (1600x1200px)'],
            ['Foto Sekretariat FT UNRI', 'public/images/beranda/sekretariat.webp', 'WebP', '3:4 (900x1200px)'],
            ['Ilustrasi Dept: Membership & Internal Relations', 'public/images/departemen/membership-internal-relations.svg', 'SVG', 'Vektor 4:3'],
            ['Ilustrasi Dept: Public Relations & Partnership', 'public/images/departemen/public-relations-partnership.svg', 'SVG', 'Vektor 4:3'],
            ['Ilustrasi Dept: Secretariat', 'public/images/departemen/secretariat.svg', 'SVG', 'Vektor 4:3'],
            ['Ilustrasi Dept: Information & Creative Media', 'public/images/departemen/information-creative-media.svg', 'SVG', 'Vektor 4:3'],
            ['Ilustrasi Dept: Business Affairs', 'public/images/departemen/business-affairs.svg', 'SVG', 'Vektor 4:3'],
            ['Ilustrasi Dept: Education', 'public/images/departemen/education.svg', 'SVG', 'Vektor 4:3'],
        ];

        $barisStatis = array_map(function (array $aset): array {
            $ada = file_exists(base_path($aset[1]));

            return [
                $aset[0],
                $aset[1],
                $aset[2],
                $aset[3],
                $ada ? '[TERSEDIA]' : '[BELUM ADA]',
            ];
        }, $daftarStatis);

        $this->table(
            ['Nama Aset', 'Lokasi File', 'Format', 'Rasio / Dimensi', 'Status'],
            $barisStatis
        );

        $this->newLine();
        $this->info('2. Aset Dinamis Database (Konten & Pengurus)');

        $daftarDinamis = [
            ['Pengurus', Pengurus::class, 'foto_path', '3:4 (maks 800px)', '/admin/kepengurusan'],
            ['Mitra / Partner PT', Mitra::class, 'logo_path', '4:3 (maks 800px)', '/admin/mitra'],
            ['Acara', Acara::class, 'poster_path', '16:9 / 3:4 (maks 1600px)', '/admin/acara'],
            ['Berita', Berita::class, 'gambar_path', '16:9 (maks 1600px)', '/admin/berita'],
            ['Galeri', Galeri::class, 'gambar_path', '4:3 (maks 1600px)', '/admin/galeri'],
            ['Postingan Instagram', PostinganInstagram::class, 'gambar_path', '1:1 (maks 1200px)', '/admin/instagram'],
        ];

        $barisDinamis = array_map(function (array $item): array {
            /** @var class-string<\Illuminate\Database\Eloquent\Model> $model */
            $model = $item[1];
            $kolom = $item[2];

            $total = $model::count();
            $terisi = $model::query()->whereNotNull($kolom)->where($kolom, '!=', '')->count();
            $kosong = $total - $terisi;

            return [
                $item[0],
                $total,
                $terisi,
                $kosong,
                $item[3],
                $item[4],
            ];
        }, $daftarDinamis);

        $this->table(
            ['Modul', 'Total', 'Ada Gambar', 'Placeholder', 'Rasio Rekomendasi', 'Menu Admin'],
            $barisDinamis
        );

        return self::SUCCESS;
    }
}
