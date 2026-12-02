<?php

namespace Database\Seeders;

use App\Models\Acara;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Mitra;
use App\Models\PostinganInstagram;
use Illuminate\Database\Seeder;

class KontenAwalSeeder extends Seeder
{
    public function run(): void
    {
        $sekarang = now();

        $daftarAcara = [
            [
                'slug' => 'ieee-tech-talk-embedded-systems-iot-smart-campus',
                'judul_id' => 'IEEE Tech Talk: Embedded Systems & IoT untuk Smart Campus',
                'judul_en' => 'IEEE Tech Talk: Embedded Systems & IoT for Smart Campus',
                'kategori' => 'Workshop',
                'deskripsi_id' => 'Sesi praktik merancang simpul sensor berbasis mikrokontroler dan protokol MQTT untuk pemantauan energi di lingkungan kampus Fakultas Teknik UNRI.',
                'deskripsi_en' => 'Hands-on session on designing microcontroller sensor nodes and MQTT protocols for campus energy monitoring at the Faculty of Engineering, UNRI.',
                'waktu_mulai' => $sekarang->copy()->addDays(5)->setTime(9, 0),
                'waktu_selesai' => $sekarang->copy()->addDays(5)->setTime(12, 30),
                'tipe_lokasi' => 'offline',
                'lokasi_detail' => 'Aula Gedung Dekanat Fakultas Teknik UNRI',
                'tautan_pendaftaran' => 'https://ieeesb.unri.ac.id',
                'status' => 'terbit',
            ],
            [
                'slug' => 'seminar-nasional-energi-terbarukan-dan-grid-cerdas',
                'judul_id' => 'Seminar Nasional Energi Terbarukan & Grid Cerdas',
                'judul_en' => 'National Seminar on Renewable Energy & Smart Grids',
                'kategori' => 'Seminar',
                'deskripsi_id' => 'Diskusi bersama akademisi dan praktisi kelistrikan mengenai integrasi pembangkit surya dan manajemen beban jaringan distribusi di Sumatra.',
                'deskripsi_en' => 'A discussion with academics and power engineers on solar generation integration and distribution load management across Sumatra.',
                'waktu_mulai' => $sekarang->copy()->addDays(14)->setTime(13, 0),
                'waktu_selesai' => $sekarang->copy()->addDays(14)->setTime(16, 0),
                'tipe_lokasi' => 'hybrid',
                'lokasi_detail' => 'Auditorium Fakultas Teknik UNRI & Zoom Meeting',
                'tautan_pendaftaran' => 'https://ieeesb.unri.ac.id',
                'status' => 'terbit',
            ],
            [
                'slug' => 'webinar-persiapan-publikasi-paper-ieee-xplore',
                'judul_id' => 'Webinar Persiapan Publikasi Paper IEEE Xplore',
                'judul_en' => 'Webinar on Preparing Manuscripts for IEEE Xplore',
                'kategori' => 'Webinar',
                'deskripsi_id' => 'Panduan menyusun struktur naskah ilmiah, sitasi format IEEE, dan menanggapi catatan reviewer untuk konferensi internasional.',
                'deskripsi_en' => 'Practical guide on structuring technical papers, formatting IEEE citations, and addressing reviewer feedback for international conferences.',
                'waktu_mulai' => $sekarang->copy()->addMonth()->startOfMonth()->addDays(7)->setTime(19, 30),
                'waktu_selesai' => $sekarang->copy()->addMonth()->startOfMonth()->addDays(7)->setTime(21, 0),
                'tipe_lokasi' => 'online',
                'lokasi_detail' => 'Zoom Meeting',
                'tautan_pendaftaran' => 'https://ieeesb.unri.ac.id',
                'status' => 'terbit',
            ],
            [
                'slug' => 'unri-engineering-and-robotics-innovation-challenge',
                'judul_id' => 'UNRI Engineering & Robotics Innovation Challenge',
                'judul_en' => 'UNRI Engineering & Robotics Innovation Challenge',
                'kategori' => 'Competition',
                'deskripsi_id' => 'Kompetisi prototipe rekayasa dan robotika tingkat mahasiswa untuk menyelesaikan tantangan otomasi industri dan pemantauan lingkungan.',
                'deskripsi_en' => 'Student engineering and robotics prototype competition addressing industrial automation and environmental monitoring challenges.',
                'waktu_mulai' => $sekarang->copy()->addMonth()->startOfMonth()->addDays(20)->setTime(8, 30),
                'waktu_selesai' => $sekarang->copy()->addMonth()->startOfMonth()->addDays(20)->setTime(17, 0),
                'tipe_lokasi' => 'offline',
                'lokasi_detail' => 'Kampus Bina Widya, Universitas Riau',
                'tautan_pendaftaran' => 'https://ieeesb.unri.ac.id',
                'status' => 'terbit',
            ],
        ];

        foreach ($daftarAcara as $acara) {
            Acara::updateOrCreate(['slug' => $acara['slug']], $acara);
        }

        $daftarBerita = [
            [
                'slug' => 'pelantikan-pengurus-ieee-sb-unri-periode-2026-2027',
                'judul_id' => 'Pelantikan Pengurus IEEE SB UNRI Periode 2026/2027',
                'judul_en' => 'Inauguration of IEEE SB UNRI Officers for 2026/2027',
                'ringkasan_id' => 'Pengurus baru IEEE Student Branch Universitas Riau resmi dilantik untuk menjalankan program kerja teknis dan kolaborasi mahasiswa selama satu periode ke depan.',
                'ringkasan_en' => 'The new executive board of IEEE Student Branch Universitas Riau has been inaugurated to lead technical programs and student collaborations for the coming term.',
                'isi_id' => 'Pelantikan pengurus IEEE Student Branch Universitas Riau periode 2026/2027 berlangsung di Gedung Dekanat Fakultas Teknik UNRI. Kegiatan ini dihadiri oleh Branch Counselor, dosen pembina, serta perwakilan mahasiswa dari berbagai program studi teknik.',
                'isi_en' => 'The inauguration of the 2026/2027 IEEE Student Branch Universitas Riau board took place at the Faculty of Engineering Dean\'s Building. Branch Counselors, faculty advisors, and engineering student representatives attended the ceremony.',
                'penulis' => 'Information & Creative Media',
                'diterbitkan_pada' => $sekarang->copy()->subDays(10),
                'status' => 'terbit',
            ],
            [
                'slug' => 'kolaborasi-riset-mahasiswa-teknik-unri-bersama-mitra-industri-riau',
                'judul_id' => 'Kolaborasi Riset Mahasiswa Teknik UNRI Bersama Mitra Industri Riau',
                'judul_en' => 'UNRI Engineering Student Research Collaboration with Riau Industry Partners',
                'ringkasan_id' => 'Tim mahasiswa binaan IEEE SB UNRI menjajaki proyek terapan pemantauan kualitas udara dan efisiensi energi bersama mitra industri lokal di Pekanbaru.',
                'ringkasan_en' => 'Student teams under IEEE SB UNRI initiated applied projects on air quality monitoring and energy efficiency with local industry partners in Pekanbaru.',
                'isi_id' => 'Melalui departemen Public Relations & Partnership, IEEE SB UNRI mempertemukan mahasiswa tingkat akhir dengan praktisi lapangan untuk merumuskan topik riset terapan yang relevan dengan kebutuhan industri di Riau.',
                'isi_en' => 'Through the Public Relations & Partnership department, IEEE SB UNRI connected senior students with field engineers to define applied research topics relevant to industry needs in Riau.',
                'penulis' => 'Public Relations & Partnership',
                'diterbitkan_pada' => $sekarang->copy()->subDays(5),
                'status' => 'terbit',
            ],
            [
                'slug' => 'rangkuman-lokakarya-pengenalan-ai-dan-pemrosesan-citra-digital',
                'judul_id' => 'Rangkuman Lokakarya Pengenalan AI dan Pemrosesan Citra Digital',
                'judul_en' => 'Recap: Introductory Workshop on AI and Digital Image Processing',
                'ringkasan_id' => 'Lebih dari 60 peserta mengikuti lokakarya dasar computer vision menggunakan Python dan OpenCV yang diselenggarakan oleh Departemen Education.',
                'ringkasan_en' => 'Over 60 participants joined the introductory computer vision workshop using Python and OpenCV organized by the Education Department.',
                'isi_id' => 'Lokakarya ini membahas pra-pemrosesan citra, deteksi tepi, hingga pengenalan objek sederhana. Materi disusun agar mahasiswa semester awal dapat langsung mempraktikkan kode di laptop masing-masing.',
                'isi_en' => 'The workshop covered image preprocessing, edge detection, and basic object recognition. The curriculum was structured so first-year and second-year students could run every exercise on their own laptops.',
                'penulis' => 'Education Department',
                'diterbitkan_pada' => $sekarang->copy()->subDays(2),
                'status' => 'terbit',
            ],
        ];

        foreach ($daftarBerita as $berita) {
            Berita::updateOrCreate(['slug' => $berita['slug']], $berita);
        }

        $daftarGaleri = [
            ['judul_id' => 'Pelantikan Pengurus 2026/2027', 'judul_en' => '2026/2027 Board Inauguration', 'nama_album' => 'organisasi', 'tanggal_kegiatan' => $sekarang->copy()->subDays(10)->toDateString(), 'urutan' => 1],
            ['judul_id' => 'Foto Bersama Counselor dan Pengurus', 'judul_en' => 'Group Photo with Counselors', 'nama_album' => 'organisasi', 'tanggal_kegiatan' => $sekarang->copy()->subDays(10)->toDateString(), 'urutan' => 2],
            ['judul_id' => 'Sesi Praktik Lokakarya IoT', 'judul_en' => 'IoT Workshop Hands-on Session', 'nama_album' => 'acara', 'tanggal_kegiatan' => $sekarang->copy()->subDays(7)->toDateString(), 'urutan' => 3],
            ['judul_id' => 'Diskusi Kelompok Pemrosesan Citra', 'judul_en' => 'Image Processing Group Discussion', 'nama_album' => 'komunitas', 'tanggal_kegiatan' => $sekarang->copy()->subDays(2)->toDateString(), 'urutan' => 4],
            ['judul_id' => 'Kunjungan Fasilitas Mitra Industri', 'judul_en' => 'Industry Partner Facility Visit', 'nama_album' => 'dokumentasi', 'tanggal_kegiatan' => $sekarang->copy()->subDays(14)->toDateString(), 'urutan' => 5],
            ['judul_id' => 'Momen Kebersamaan Tim Studio', 'judul_en' => 'Studio Team Candid Moments', 'nama_album' => 'momen-acak', 'tanggal_kegiatan' => $sekarang->copy()->subDays(14)->toDateString(), 'urutan' => 6],
        ];

        foreach ($daftarGaleri as $item) {
            Galeri::updateOrCreate(
                ['judul_id' => $item['judul_id'], 'nama_album' => $item['nama_album']],
                [
                    'judul_en' => $item['judul_en'],
                    'keterangan_id' => $item['judul_id'].': dokumentasi kegiatan IEEE SB UNRI.',
                    'keterangan_en' => $item['judul_en'].': IEEE SB UNRI activity documentation.',
                    'tanggal_kegiatan' => $item['tanggal_kegiatan'],
                    'gambar_path' => null,
                    'urutan' => $item['urutan'],
                ]
            );
        }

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
