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

    /**
     * @return array<int, array{nomor: string, judul: string, deskripsi: string}>
     */
    public static function manfaatKeanggotaan(string $locale): array
    {
        if ($locale === 'en') {
            return [
                ['nomor' => '01', 'judul' => 'Global IEEE Network', 'deskripsi' => 'Connect with engineering students, researchers, and IEEE professionals across Indonesia and worldwide.'],
                ['nomor' => '02', 'judul' => 'Research & Competitions', 'deskripsi' => 'Access technical resources, IEEE Spectrum, and international student competitions such as IEEEXtreme.'],
                ['nomor' => '03', 'judul' => 'Technical & Leadership Growth', 'deskripsi' => 'Take part in hands-on workshops, committee work, and project leadership inside the Student Branch.'],
                ['nomor' => '04', 'judul' => 'Campus Community', 'deskripsi' => 'Collaborate with peers across departments at the Faculty of Engineering, Universitas Riau.'],
            ];
        }

        return [
            ['nomor' => '01', 'judul' => 'Jejaring Global IEEE', 'deskripsi' => 'Terhubung langsung dengan mahasiswa teknik, peneliti, dan praktisi IEEE di Indonesia maupun tingkat internasional.'],
            ['nomor' => '02', 'judul' => 'Akses Riset & Kompetisi', 'deskripsi' => 'Mendapat akses publikasi IEEE Spectrum serta peluang mengikuti kompetisi teknis global seperti IEEEXtreme.'],
            ['nomor' => '03', 'judul' => 'Pengembangan Teknis & Kepemimpinan', 'deskripsi' => 'Belajar langsung melalui lokakarya praktik, kepanitiaan program, dan pengelolaan proyek organisasi.'],
            ['nomor' => '04', 'judul' => 'Komunitas Lintas Jurusan', 'deskripsi' => 'Berkolaborasi dengan sesama mahasiswa Fakultas Teknik Universitas Riau di lingkungan yang terbuka dan suportif.'],
        ];
    }

    /**
     * @return array<int, array{nomor: string, judul: string, deskripsi: string}>
     */
    public static function alurPendaftaran(string $locale): array
    {
        if ($locale === 'en') {
            return [
                ['nomor' => '01', 'judul' => 'Create an IEEE Account', 'deskripsi' => 'Visit the official IEEE membership portal and register with your active university or personal email address.'],
                ['nomor' => '02', 'judul' => 'Select Student Membership', 'deskripsi' => 'Choose Student Member status and select Universitas Riau as your affiliated institution.'],
                ['nomor' => '03', 'judul' => 'Complete Verification & Payment', 'deskripsi' => 'Fill out your academic details and complete the annual student membership fee via the IEEE portal.'],
                ['nomor' => '04', 'judul' => 'Confirm with IEEE SB UNRI', 'deskripsi' => 'Send your IEEE Member Number to our secretariat via WhatsApp or email so we can add you to branch activities.'],
            ];
        }

        return [
            ['nomor' => '01', 'judul' => 'Buat Akun di Portal IEEE', 'deskripsi' => 'Buka situs resmi pendaftaran IEEE dan buat akun menggunakan alamat email aktif Anda.'],
            ['nomor' => '02', 'judul' => 'Pilih Keanggotaan Student Member', 'deskripsi' => 'Tentukan tipe keanggotaan mahasiswa dan pilih Universitas Riau sebagai institusi afiliasi.'],
            ['nomor' => '03', 'judul' => 'Lengkapi Data & Pembayaran', 'deskripsi' => 'Isi informasi program studi lalu selesaikan pembayaran iuran tahunan mahasiswa melalui portal IEEE.'],
            ['nomor' => '04', 'judul' => 'Konfirmasi ke Sekretariat UNRI', 'deskripsi' => 'Kirimkan nomor keanggotaan IEEE Anda melalui WhatsApp atau email resmi agar kami daftarkan ke grup kegiatan cabang.'],
        ];
    }

    /**
     * @return array<int, array{tanya: string, jawab: string}>
     */
    public static function faqPendaftaran(string $locale): array
    {
        if ($locale === 'en') {
            return [
                ['tanya' => 'Who can join IEEE SB UNRI?', 'jawab' => 'Active undergraduate and graduate students at Universitas Riau with an interest in electrical engineering, informatics, computing, or related engineering fields may join.'],
                ['tanya' => 'Do I register through this website or the IEEE global portal?', 'jawab' => 'Official registration and membership numbers are issued directly by IEEE headquarters at ieee.org. After registering there, confirm your member ID with our secretariat.'],
                ['tanya' => 'How much is the student membership fee?', 'jawab' => 'IEEE sets an annual student rate in USD, often with regional discounts for Indonesia Section. Check the latest rate directly on the official IEEE join page.'],
                ['tanya' => 'Can first-year students participate in branch programs?', 'jawab' => 'Yes. First-year students are welcome to join workshops, committees, and technical study groups once registered.'],
            ];
        }

        return [
            ['tanya' => 'Siapa saja yang dapat bergabung dengan IEEE SB UNRI?', 'jawab' => 'Seluruh mahasiswa aktif Universitas Riau, terutama dari bidang teknik elektro, informatika, komputer, dan disiplin rekayasa terkait, dapat mendaftar sebagai anggota.'],
            ['tanya' => 'Apakah pendaftaran dilakukan di website ini atau di situs IEEE pusat?', 'jawab' => 'Pendaftaran resmi dan penerbitan nomor anggota dilakukan langsung melalui portal IEEE pusat di ieee.org. Setelah selesai, Anda cukup mengonfirmasi nomor anggota ke sekretariat kami.'],
            ['tanya' => 'Berapa biaya keanggotaan mahasiswa IEEE?', 'jawab' => 'Biaya iuran tahunan mahasiswa ditetapkan oleh IEEE pusat dalam dolar AS dan biasanya tersedia tarif khusus wilayah Asia-Pasifik. Tarif terbaru dapat dilihat langsung pada halaman pendaftaran resmi IEEE.'],
            ['tanya' => 'Apakah mahasiswa baru semester awal boleh ikut program kerja?', 'jawab' => 'Boleh. Mahasiswa semester awal dapat langsung mengikuti lokakarya teknis, kepanitiaan, maupun kelompok riset setelah terdaftar.'],
        ];
    }

    /**
     * Daftar 5 kategori galeri umum dwibahasa.
     *
     * @return array<string, array{id: string, en: string}>
     */
    public static function kategoriGaleri(): array
    {
        return [
            'acara' => ['id' => 'Acara', 'en' => 'Events'],
            'organisasi' => ['id' => 'Organisasi', 'en' => 'Organization'],
            'komunitas' => ['id' => 'Komunitas', 'en' => 'Community'],
            'dokumentasi' => ['id' => 'Dokumentasi', 'en' => 'Documentation'],
            'momen-acak' => ['id' => 'Momen Acak', 'en' => 'Random Moments'],
        ];
    }

    public static function labelKategoriGaleri(string $kode, string $locale): string
    {
        $daftar = self::kategoriGaleri();
        $kunci = strtolower(trim($kode));

        if (isset($daftar[$kunci])) {
            return $daftar[$kunci][$locale === 'en' ? 'en' : 'id'];
        }

        return $kode;
    }

    public static function labelKategoriAcara(string $kategori, string $locale): string
    {
        if ($locale === 'en' && strcasecmp(trim($kategori), 'Lainnya') === 0) {
            return 'Others';
        }

        return $kategori;
    }
}
