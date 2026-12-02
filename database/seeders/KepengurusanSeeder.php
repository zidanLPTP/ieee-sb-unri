<?php

namespace Database\Seeders;

use App\Models\Departemen;
use App\Models\Pengurus;
use App\Models\PeriodeKepengurusan;
use App\Models\RelasiPeriodeDepartemen;
use Illuminate\Database\Seeder;

class KepengurusanSeeder extends Seeder
{
    public function run(): void
    {
        $periodeAktif = PeriodeKepengurusan::updateOrCreate(
            ['nama_periode' => '2025/2026'],
            ['is_aktif' => true, 'urutan' => 1]
        );

        PeriodeKepengurusan::updateOrCreate(
            ['nama_periode' => '2026/2027'],
            ['is_aktif' => false, 'urutan' => 2]
        );

        $daftarDepartemen = [
            [
                'kode' => 'membership-internal-relations',
                'nama_id' => 'Keanggotaan & Hubungan Internal',
                'nama_en' => 'Membership & Internal Relations',
                'deskripsi_id' => 'Mengelola data keanggotaan sekaligus menjaga kekompakan internal organisasi. Departemen ini menangani proses rekrutmen, memantau keaktifan anggota, dan membangun ruang berorganisasi yang solid serta inklusif melalui berbagai program penguatan kapasitas.',
                'deskripsi_en' => 'Responsible for managing membership databases and fostering internal cohesion. This department oversees recruitment processes, monitors member engagement, and builds a solid, inclusive organizational environment through capacity-building programs.',
                'vice_director' => 'vice_director_1',
                'urutan' => 1,
            ],
            [
                'kode' => 'public-relations-partnership',
                'nama_id' => 'Hubungan Masyarakat & Kemitraan',
                'nama_en' => 'Public Relations & Partnership',
                'deskripsi_id' => 'Menjadi penghubung utama dengan pihak eksternal dalam membangun kerja sama strategis bersama institusi akademik maupun mitra profesional. Fokus utamanya adalah menjaga citra organisasi serta merawat jalur komunikasi resmi.',
                'deskripsi_en' => 'Serves as the primary liaison for external affairs, establishing strategic collaborations with academic institutions and professional partners. Focuses on strengthening the institutional image and maintaining formal communication channels.',
                'vice_director' => 'vice_director_2',
                'urutan' => 2,
            ],
            [
                'kode' => 'secretariat',
                'nama_id' => 'Kesekretariatan',
                'nama_en' => 'Secretariat',
                'deskripsi_id' => 'Mengawal seluruh urusan administrasi organisasi, mulai dari persuratan, pengarsipan, hingga pelaporan kegiatan. Departemen ini memastikan alur kerja berjalan rapi, terdokumentasi dengan akurat, dan dapat dipertanggungjawabkan.',
                'deskripsi_en' => 'Oversees the organization\'s administrative backbone, including correspondence, archival management, and reporting. Ensures procedural efficiency, documentation accuracy, and organizational accountability.',
                'vice_director' => 'vice_director_3',
                'urutan' => 3,
            ],
            [
                'kode' => 'information-creative-media',
                'nama_id' => 'Informasi & Media Kreatif',
                'nama_en' => 'Information & Creative Media',
                'deskripsi_id' => 'Menggerakkan identitas visual dan penyebaran informasi organisasi. Departemen ini mengelola kanal media digital, memproduksi konten kreatif, serta mendokumentasikan setiap kegiatan untuk memperkuat jangkauan publik dan kredibilitas IEEE SB UNRI.',
                'deskripsi_en' => 'Spearheads visual branding and information dissemination. Manages digital media channels, produces creative content, and documents activities to enhance public engagement and organizational credibility.',
                'vice_director' => 'vice_director_2',
                'urutan' => 4,
            ],
            [
                'kode' => 'business-affairs',
                'nama_id' => 'Urusan Bisnis & Pendanaan',
                'nama_en' => 'Business Affairs',
                'deskripsi_id' => 'Mengatur strategi keuangan dan inisiatif penggalangan dana organisasi. Departemen ini mengelola anggaran, menjalin sponsorship, serta menjalankan unit usaha mahasiswa agar roda operasional tetap sehat dalam jangka panjang.',
                'deskripsi_en' => 'Directs financial strategy and fundraising initiatives. Manages budgets, secures sponsorships, and oversees entrepreneurial ventures to ensure the organization\'s long-term economic sustainability and operational feasibility.',
                'vice_director' => 'vice_director_3',
                'urutan' => 5,
            ],
            [
                'kode' => 'education',
                'nama_id' => 'Pendidikan & Pengembangan Teknis',
                'nama_en' => 'Education',
                'deskripsi_id' => 'Memfasilitasi pengembangan akademik dan kompetensi teknis melalui lokakarya, seminar, serta inisiatif riset. Departemen ini hadir untuk menumbuhkan budaya inovasi dan memperdalam keahlian rekayasa para anggota.',
                'deskripsi_en' => 'Facilitates academic and professional development through technical workshops, seminars, and research initiatives. Dedicated to fostering a culture of innovation and enhancing members\' technical competencies.',
                'vice_director' => 'vice_director_1',
                'urutan' => 6,
            ],
        ];

        $modelDepartemen = [];

        foreach ($daftarDepartemen as $item) {
            $departemen = Departemen::updateOrCreate(
                ['kode' => $item['kode']],
                [
                    'nama_id' => $item['nama_id'],
                    'nama_en' => $item['nama_en'],
                    'deskripsi_id' => $item['deskripsi_id'],
                    'deskripsi_en' => $item['deskripsi_en'],
                    'urutan' => $item['urutan'],
                ]
            );

            RelasiPeriodeDepartemen::updateOrCreate(
                [
                    'periode_id' => $periodeAktif->id,
                    'departemen_id' => $departemen->id,
                ],
                [
                    'jabatan_vice_director' => $item['vice_director'],
                    'urutan' => $item['urutan'],
                ]
            );

            $modelDepartemen[$item['kode']] = $departemen;
        }

        $pengurusInti = [
            [
                'departemen_id' => null,
                'nama' => 'Assoc. Prof. Dr. Yusnita Rahayu, S.T., M.Eng., SMIEEE',
                'jabatan' => 'counselor_1',
                'label_jabatan_id' => 'Branch Counselor I',
                'label_jabatan_en' => 'Branch Counselor I',
                'foto_path' => 'images/pengurus/counselor-1.webp',
                'urutan' => 1,
            ],
            [
                'departemen_id' => null,
                'nama' => 'Ika Mayla Sari, S.T., M.T, MIEEE',
                'jabatan' => 'counselor_2',
                'label_jabatan_id' => 'Branch Counselor II',
                'label_jabatan_en' => 'Branch Counselor II',
                'foto_path' => 'images/pengurus/counselor-2.webp',
                'urutan' => 2,
            ],
            [
                'departemen_id' => null,
                'nama' => 'Rangga Byian Tri Putra',
                'jabatan' => 'director',
                'label_jabatan_id' => 'Branch Director',
                'label_jabatan_en' => 'Branch Director',
                'foto_path' => 'images/pengurus/director.webp',
                'urutan' => 3,
            ],
            [
                'departemen_id' => null,
                'nama' => 'Hasby Fakhrezi Kamal',
                'jabatan' => 'vice_director_1',
                'label_jabatan_id' => 'Vice Director I',
                'label_jabatan_en' => 'Vice Director I',
                'foto_path' => 'images/pengurus/vice-director-1.webp',
                'urutan' => 4,
            ],
            [
                'departemen_id' => null,
                'nama' => 'Sofa Dwi Putra',
                'jabatan' => 'vice_director_2',
                'label_jabatan_id' => 'Vice Director II',
                'label_jabatan_en' => 'Vice Director II',
                'foto_path' => 'images/pengurus/vice-director-2.webp',
                'urutan' => 5,
            ],
            [
                'departemen_id' => null,
                'nama' => 'Muhammad Erwa Sandyka',
                'jabatan' => 'vice_director_3',
                'label_jabatan_id' => 'Vice Director III',
                'label_jabatan_en' => 'Vice Director III',
                'foto_path' => 'images/pengurus/vice-director-3.webp',
                'urutan' => 6,
            ],
        ];

        $namaKepalaDepartemen = [
            'membership-internal-relations' => 'Wenfey Estefan',
            'public-relations-partnership' => 'Naufal Labib Ramadhani',
            'secretariat' => 'Laila Karunia',
            'information-creative-media' => 'Diva Septiana Devani',
            'business-affairs' => 'Aida Fitri Rahman',
            'education' => 'Jessyca Hayfa',
        ];

        $urutanKepala = 7;
        foreach ($modelDepartemen as $kodeDept => $departemen) {
            $pengurusInti[] = [
                'departemen_id' => $departemen->id,
                'nama' => $namaKepalaDepartemen[$kodeDept],
                'jabatan' => 'kepala_departemen',
                'label_jabatan_id' => 'Kepala Departemen '.$departemen->nama_id,
                'label_jabatan_en' => 'Head of '.$departemen->nama_en,
                'foto_path' => "images/pengurus/kepala-{$kodeDept}.webp",
                'urutan' => $urutanKepala++,
            ];
        }

        foreach ($pengurusInti as $data) {
            Pengurus::updateOrCreate(
                [
                    'periode_id' => $periodeAktif->id,
                    'jabatan' => $data['jabatan'],
                    'departemen_id' => $data['departemen_id'],
                ],
                [
                    'nama' => $data['nama'],
                    'label_jabatan_id' => $data['label_jabatan_id'],
                    'label_jabatan_en' => $data['label_jabatan_en'],
                    'foto_path' => $data['foto_path'] ?? null,
                    'linkedin_url' => null,
                    'urutan' => $data['urutan'],
                ]
            );
        }

        $daftarAnggotaPerDept = [
            'membership-internal-relations' => [
                'Deval Athaya Saputra',
                'Aditya Irawan',
                'Muhammad Juliansyah',
            ],
            'public-relations-partnership' => [
                'Muhammad Fathir Zharif',
                'Rexsya Dwi Prayogi',
                'Afif Affandi Hazwan',
            ],
            'secretariat' => [
                'Yoga Eka Saputra',
                'Rama Nuzul Ihsan',
                'Aris Tri Cahya Wardhana',
            ],
            'information-creative-media' => [
                'Monalisa Ester Pratika',
                'Zhidan Iannov Saaba',
                'Aqeela Nadya Syafwa',
                'Muhammad Reza Afwan',
                'Fathin Ahmad Zidan',
            ],
            'business-affairs' => [
                'Rizki Wahyudi',
                'Christian Dofarel',
            ],
            'education' => [
                'Farel Dezal Rivano',
                'Hafizhahtul Fitri',
                'Dini Khoirunnisa Purba',
                'Reina Gusti Nanda',
                'Jhonatan Napitupulu',
            ],
        ];

        $anggotaContoh = [];
        $urutanAnggota = 20;
        foreach ($daftarAnggotaPerDept as $kodeDept => $daftarNama) {
            $departemen = $modelDepartemen[$kodeDept];
            foreach ($daftarNama as $namaAnggota) {
                $anggotaContoh[] = [
                    'departemen_id' => $departemen->id,
                    'nama' => $namaAnggota,
                    'jabatan' => 'anggota',
                    'label_jabatan_id' => 'Staf '.$departemen->nama_id,
                    'label_jabatan_en' => $departemen->nama_en.' Staff',
                    'urutan' => $urutanAnggota++,
                ];
            }
        }

        foreach ($anggotaContoh as $anggota) {
            Pengurus::updateOrCreate(
                [
                    'periode_id' => $periodeAktif->id,
                    'jabatan' => $anggota['jabatan'],
                    'departemen_id' => $anggota['departemen_id'],
                    'nama' => $anggota['nama'],
                ],
                [
                    'label_jabatan_id' => $anggota['label_jabatan_id'],
                    'label_jabatan_en' => $anggota['label_jabatan_en'],
                    'foto_path' => null,
                    'linkedin_url' => null,
                    'urutan' => $anggota['urutan'],
                ]
            );
        }
    }
}
