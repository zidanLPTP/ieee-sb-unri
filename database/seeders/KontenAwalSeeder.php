<?php

namespace Database\Seeders;

use App\Models\Mitra;
use Illuminate\Database\Seeder;

class KontenAwalSeeder extends Seeder
{
    public function run(): void
    {
        $daftarMitra = [
            [
                'nama' => 'PT Pertamina Hulu Rokan (PHR)',
                'logo_path' => 'images/mitra/phr.png',
                'tautan_website' => 'https://phr.pertamina.com',
                'urutan' => 1,
            ],
            [
                'nama' => 'PT Riau Andalan Pulp & Paper (RAPP)',
                'logo_path' => 'images/mitra/rapp.png',
                'tautan_website' => 'https://www.aprilasia.com',
                'urutan' => 2,
            ],
            [
                'nama' => 'Rohde & Schwarz',
                'logo_path' => 'images/mitra/rs.png',
                'tautan_website' => 'https://www.rohde-schwarz.com',
                'urutan' => 3,
            ],
        ];

        foreach ($daftarMitra as $mitra) {
            Mitra::updateOrCreate(
                ['nama' => $mitra['nama']],
                [
                    'logo_path' => $mitra['logo_path'],
                    'tautan_website' => $mitra['tautan_website'],
                    'urutan' => $mitra['urutan'],
                    'is_aktif' => true,
                ]
            );
        }
    }
}
