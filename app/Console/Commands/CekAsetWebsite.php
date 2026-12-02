<?php

namespace App\Console\Commands;

use App\Models\Acara;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Mitra;
use App\Models\Pengurus;
use App\Models\PostinganInstagram;
use App\Support\AsetStatis;
use Illuminate\Console\Command;

class CekAsetWebsite extends Command
{
    protected $signature = 'ieeesb:cek-aset';

    protected $description = 'Menampilkan checklist kelengkapan aset visual statis dan gambar database IEEE SB UNRI';

    public function handle(): int
    {
        $this->info('1. Aset Statis Merek & Ikon');

        $barisStatis = array_map(function (array $aset): array {
            return [
                $aset['nama'],
                $aset['lokasi'],
                $aset['format'],
                $aset['dimensi'],
                $aset['tersedia'] ? '[TERSEDIA]' : '[BELUM ADA]',
            ];
        }, AsetStatis::laporanStatus());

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
