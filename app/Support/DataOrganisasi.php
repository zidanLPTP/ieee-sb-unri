<?php

namespace App\Support;

/**
 * Sumber data statis resmi IEEE SB UNRI (Visi, 5 Misi, dan 5 Core Pillars)
 * sesuai dokumen data.md.
 */
class DataOrganisasi
{
    public static function visi(string $locale): string
    {
        return $locale === 'en'
            ? 'To strengthen IEEE SB UNRI as a professional, inclusive, and impactful organization.'
            : 'Memperkuat IEEE SB UNRI sebagai organisasi yang profesional, inklusif, dan memberi dampak nyata.';
    }

    /**
     * @return array<int, array{nomor: string, teks: string}>
     */
    public static function misi(string $locale): array
    {
        if ($locale === 'en') {
            return [
                ['nomor' => '01', 'teks' => 'Enhance internal performance through structured management.'],
                ['nomor' => '02', 'teks' => 'Foster active involvement by creating meaningful programs.'],
                ['nomor' => '03', 'teks' => 'Strengthen internal and external partnerships.'],
                ['nomor' => '04', 'teks' => 'Support the growth of technical and leadership skills.'],
                ['nomor' => '05', 'teks' => 'Ensure sustainable and well-managed programs.'],
            ];
        }

        return [
            ['nomor' => '01', 'teks' => 'Meningkatkan kinerja internal melalui tata kelola yang terstruktur.'],
            ['nomor' => '02', 'teks' => 'Mendorong keterlibatan aktif anggota lewat program kerja yang bermakna.'],
            ['nomor' => '03', 'teks' => 'Memperkuat jejaring kemitraan, baik di dalam maupun di luar kampus.'],
            ['nomor' => '04', 'teks' => 'Mendukung pengembangan kemampuan teknis dan kepemimpinan mahasiswa.'],
            ['nomor' => '05', 'teks' => 'Memastikan setiap program berjalan terukur dan berkelanjutan.'],
        ];
    }

    /**
     * @return array<int, array{nomor: string, judul_utama: string, judul_sekunder: string, deskripsi: string}>
     */
    public static function pilar(string $locale): array
    {
        $daftar = [
            [
                'nomor' => '01',
                'en' => 'Skill Development',
                'id' => 'Pengembangan Kompetensi',
                'desk_en' => 'Support the growth of technical, leadership, and professional skills among all members.',
                'desk_id' => 'Mendorong tumbuhnya kemampuan teknis, kepemimpinan, dan kesiapan profesional bagi seluruh anggota.',
            ],
            [
                'nomor' => '02',
                'en' => 'Sustainability',
                'id' => 'Keberlanjutan',
                'desk_en' => 'Ensure sustainable and well-managed programs aligned with IEEE global values.',
                'desk_id' => 'Menjaga kesinambungan program kerja yang tertata rapi dan selaras dengan nilai global IEEE.',
            ],
            [
                'nomor' => '03',
                'en' => 'Organizational Excellence',
                'id' => 'Tata Kelola Unggul',
                'desk_en' => 'Enhance internal performance through structured management and transparent coordination.',
                'desk_id' => 'Memperkuat kinerja organisasi lewat sistem kerja yang terstruktur dan koordinasi yang transparan.',
            ],
            [
                'nomor' => '04',
                'en' => 'Member Engagement',
                'id' => 'Keterlibatan Anggota',
                'desk_en' => 'Foster active involvement by creating meaningful, collaborative, and student-centered programs.',
                'desk_id' => 'Menghidupkan partisipasi aktif anggota melalui kegiatan kolaboratif yang relevan dengan kebutuhan mahasiswa.',
            ],
            [
                'nomor' => '05',
                'en' => 'Strategic Collaboration',
                'id' => 'Kolaborasi Strategis',
                'desk_en' => 'Strengthen internal and external partnerships with academic and industrial communities.',
                'desk_id' => 'Membangun kemitraan strategis yang erat bersama kalangan akademisi maupun pelaku industri.',
            ],
        ];

        return array_map(function (array $item) use ($locale): array {
            $isEn = $locale === 'en';

            return [
                'nomor' => $item['nomor'],
                'judul_utama' => $isEn ? $item['en'] : $item['id'],
                'judul_sekunder' => $isEn ? $item['id'] : $item['en'],
                'deskripsi' => $isEn ? $item['desk_en'] : $item['desk_id'],
            ];
        }, $daftar);
    }
}
