<?php

namespace Database\Seeders;

use App\Models\Mitra;
use App\Models\PostinganInstagram;
use Illuminate\Database\Seeder;

class KontenAwalSeeder extends Seeder
{
    public function run(): void
    {
        $sekarang = now();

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

        $daftarInstagram = [
            [
                'tautan_post' => 'https://www.instagram.com/ieee.sb.unri',
                'caption_id' => 'Pengurus baru IEEE SB UNRI periode 2026/2027 siap memulai program kerja kolaboratif di Fakultas Teknik.',
                'caption_en' => 'The 2026/2027 IEEE SB UNRI executive board is ready to launch collaborative programs at the Faculty of Engineering.',
                'tanggal_posting' => $sekarang->copy()->subDays(9)->toDateString(),
                'urutan' => 1,
            ],
            [
                'tautan_post' => 'https://www.instagram.com/ieee.sb.unri',
                'caption_id' => 'Rangkuman keseruan lokakarya Computer Vision bersama Departemen Education pekan lalu.',
                'caption_en' => 'Highlights from last week\'s Computer Vision workshop hosted by the Education Department.',
                'tanggal_posting' => $sekarang->copy()->subDays(6)->toDateString(),
                'urutan' => 2,
            ],
            [
                'tautan_post' => 'https://www.instagram.com/ieee.sb.unri',
                'caption_id' => 'Pendaftaran IEEE Tech Talk: Embedded Systems & IoT telah dibuka untuk mahasiswa UNRI.',
                'caption_en' => 'Registration for IEEE Tech Talk: Embedded Systems & IoT is now open for UNRI students.',
                'tanggal_posting' => $sekarang->copy()->subDays(3)->toDateString(),
                'urutan' => 3,
            ],
            [
                'tautan_post' => 'https://www.instagram.com/ieee.sb.unri',
                'caption_id' => 'Mengenal lima pilar utama IEEE SB UNRI dalam mendorong kompetensi teknis dan kepemimpinan mahasiswa.',
                'caption_en' => 'A closer look at the five core pillars guiding technical and leadership growth at IEEE SB UNRI.',
                'tanggal_posting' => $sekarang->copy()->subDays(1)->toDateString(),
                'urutan' => 4,
            ],
        ];

        foreach ($daftarInstagram as $post) {
            PostinganInstagram::updateOrCreate(
                ['urutan' => $post['urutan']],
                array_merge($post, ['gambar_path' => null, 'is_aktif' => true])
            );
        }
    }
}
