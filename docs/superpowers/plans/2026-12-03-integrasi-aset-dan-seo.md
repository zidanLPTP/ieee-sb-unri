# Rencana Implementasi Integrasi Aset Statis, Pengaturan Akun Admin, & SEO Bilingual

**Goal:** Menghubungkan seluruh aset statis `public/images/` lewat helper terpusat `AsetStatis`, mengaktifkan mode terjemahan gratis otomatis, membangun halaman `/admin/akun` sesuai standar OWASP, dan melengkapi SEO bilingual + `sitemap.xml` + `robots.txt`.

## Langkah Eksekusi
1. Buat `app/Support/AsetStatis.php` sebagai sumber tunggal daftar aset statis (pencocokan ekstensi fleksibel) dan sinkronkan `app/Console/Commands/CekAsetWebsite.php`.
2. Hubungkan `AsetStatis` pada `header-publik.blade.php` (lockup logo penuh tanpa teks duplikat), `tata-letak/admin.blade.php`, `kaki-halaman.blade.php`, `beranda.blade.php`, dan `tentang.blade.php`.
3. Perbarui `app/Services/LayananTerjemahan.php` agar otomatis memakai Google Translate gratis / MyMemory saat `GEMINI_API_KEY` kosong.
4. Bangun `/admin/akun` (`PerbaruiAkunAdminRequest.php`, `AkunAdminController.php`, `resources/views/admin/akun/edit.blade.php`) dengan verifikasi `current_password`, password minimal 10 karakter huruf+angka, dan `session()->regenerate()`.
5. Lengkapi `<head>` SEO (`canonical`, `hreflang`, `og:*`, `twitter:card`) di `publik.blade.php`, `noindex, nofollow` di Admin & Error, rute `/sitemap.xml` ter-cache, dan `public/robots.txt`.
6. Tulis & jalankan suite tes PHPUnit (`AsetStatisTest`, `AkunAdminTest`, `SitemapTest`, `AdminTerjemahanTest`), `php artisan ieeesb:cek-aset`, `npm run build`, grep em-dash, dan Playwright E2E.
